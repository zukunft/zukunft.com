<?php

/*

    test/unit/verb.php - unit testing of the verb or phrase link functions
    ------------------
  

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

namespace Zukunft\ZukunftCom\test\php\unit;

use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb_list;
use Zukunft\ZukunftCom\main\php\cfg\word\triple;
use Zukunft\ZukunftCom\main\php\web\verb\verb as verb_ui;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\enum\foaf_direction;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\helper\Translator;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\types\api_types;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;
use Zukunft\ZukunftCom\test\php\create\test_triples;
use Zukunft\ZukunftCom\test\php\create\test_users;
use Zukunft\ZukunftCom\test\php\create\test_verbs;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;

class verb_tests
{
    // a description that differs from the one of the preloaded verb "not set"
    const string VERB_CHANGED_DESCRIPTION = 'changed by a normal user';

    function run(test_cleanup $t): void
    {


        // init
        $db_con = new sql_db();
        $sc = new sql_creator();
        $t_vrb = new test_verbs($t);
        $t_trp = new test_triples($t);
        $msg = new user_message();
        $t->name = 'verb->';
        $t->resource_path = 'db/verb/';

        // start the test section (ts)
        $ts = 'unit verb ';
        $t->header($ts);
        
        $t->subheader($ts . 'sql setup');
        $vrb = new verb();
        $t->assert_sql_table_create($vrb);
        $t->assert_sql_index_create($vrb);

        $t->subheader($ts . 'sql read');
        $t->assert_sql_by_id($sc, $vrb);
        $t->assert_sql_by_name($sc, $vrb);
        $t->assert_sql_by_code_id($sc, $vrb);
        // the usage check of a delete, which comes before the last used verb of every user is cleared
        $vrb = $t_vrb->verb();
        $sc->reset(sql_db::POSTGRES);
        $qp = $vrb->not_used_sql($sc);
        $t->assert_qp($qp, $sc->db_type);
        // negative: the triples of every user count, so the user rows are not joined
        $test_name = 'the usage check reads the triples of every user';
        $t->assert_text_not_contains($test_name, $qp->sql, sql_db::TBL_USER_PREFIX);
        $sc->reset(sql_db::MYSQL);
        $qp = $vrb->not_used_sql($sc);
        $t->assert_qp($qp, $sc->db_type);

        $t->subheader($ts . 'sql write');
        $vrb = $t_vrb->verb_name_only();
        $t->assert_sql_insert($sc, $vrb, [sql_type::LOG]);
        $vrb = $t_vrb->verb_is_filled();
        $vrb_db = $vrb->clone_reset();
        $t->assert_sql_update($sc, $vrb, $vrb_db, [sql_type::LOG]);


        $t->subheader($ts . 'im- and export');

        $vrb = new verb();
        // set the admin user if this is needed for the import e.g. for verbs
        $vrb->set_user($t->usr_system);
        $json_file = 'unit/verb/is_a.json';
        $t->assert_json_file($vrb, $json_file);

        // the plural is an own field of the verb export
        $test_name = 'export includes the plural';
        $vrb = $t_vrb->verb_is_filled();
        $exp = $vrb->export_json($msg, [], false);
        $t->assert($test_name, $exp[json_fields::NAME_PLURAL], verbs::IS_PLURAL);
        $msg->reset();

        // negative: a verb without plural exports no plural
        $test_name = 'export without plural';
        $vrb = $t_vrb->verb_is();
        $exp = $vrb->export_json($msg, [], false);
        $t->assert_key_not_exists($test_name, json_fields::NAME_PLURAL, $exp);
        $msg->reset();

        // the reverse name is exported
        $test_name = 'export includes the reverse';
        $vrb = $t_vrb->verb_is_filled();
        $exp = $vrb->export_json($msg, [], false);
        $t->assert($test_name, $exp[json_fields::NAME_REVERSE], verbs::IS_REVERSE);
        $msg->reset();

        // negative: a verb without reverse name exports no reverse
        $test_name = 'export without reverse';
        $vrb = $t_vrb->verb_is();
        $exp = $vrb->export_json($msg, [], false);
        $t->assert_key_not_exists($test_name, json_fields::NAME_REVERSE, $exp);
        $msg->reset();

        // the plural of the reverse name is exported
        $test_name = 'export includes the reverse plural';
        $vrb = $t_vrb->verb_is_filled();
        $exp = $vrb->export_json($msg, [], false);
        $t->assert($test_name, $exp[json_fields::NAME_PLURAL_REVERSE], verbs::IS_REV_PLURAL);
        $msg->reset();

        // negative: a verb without reverse plural exports no reverse plural
        $test_name = 'export without reverse plural';
        $vrb = $t_vrb->verb_is();
        $exp = $vrb->export_json($msg, [], false);
        $t->assert_key_not_exists($test_name, json_fields::NAME_PLURAL_REVERSE, $exp);
        $msg->reset();

        // the name used in formulas is exported
        $test_name = 'export includes the formula name';
        $vrb = $t_vrb->verb_is_filled();
        $exp = $vrb->export_json($msg, [], false);
        $t->assert($test_name, $exp[json_fields::NAME_IN_FORMULA], verbs::IS_NAME_FORMULA);
        $msg->reset();

        // negative: a verb without formula name exports no formula name
        $test_name = 'export without formula name';
        $vrb = $t_vrb->verb_is();
        $exp = $vrb->export_json($msg, [], false);
        $t->assert_key_not_exists($test_name, json_fields::NAME_IN_FORMULA, $exp);
        $msg->reset();


        $t->subheader($ts . 'html frontend');

        $vrb = $t_vrb->verb();
        $t->assert_api_to_ui($vrb, new verb_ui());


        $t->subheader($ts . 'api mapper');

        // the reverse name is a language form of the verb, so the api json of the filled verb sets it
        $test_name = 'the api mapper sets the reverse name of the verb';
        $vrb_map = new verb();
        $vrb_map->api_mapper($t_vrb->verb_is_filled()->api_json_array([], $msg), $msg);
        $t->assert($test_name, $vrb_map->reverse, verbs::IS_REVERSE);
        $msg->reset();

        // the code id links the verb to the program code, so an untrusted api json cannot set it
        $test_name = 'the api mapper ignores the code id of an untrusted api json';
        $vrb_map = new verb();
        $vrb_map->api_mapper($t_vrb->verb()->api_json_array([], $msg), $msg);
        $t->assert($test_name, $vrb_map->get_code_id(), '');
        $msg->reset();

        $t->subheader($ts . 'api json array');

        // the reverse name is a language form of the verb
        $test_name = 'the reverse name is sent';
        $vrb = $t_vrb->verb_is_filled();
        $vars = $vrb->api_json_array([], $msg);
        $t->assert($test_name, $vars[json_fields::REVERSE], verbs::IS_REVERSE);
        $msg->reset();

        // negative: a verb without reverse name sends none
        $test_name = 'no reverse name is sent if not set';
        $vrb = $t_vrb->verb_measure();
        $vars = $vrb->api_json_array([], $msg);
        $t->assert_null($test_name, $vars[json_fields::REVERSE]);
        $msg->reset();

        // the triples that use the verb are sent for the verb page
        $test_name = 'the triples are sent for a page request';
        $vrb = $t_vrb->verb_part();
        $vrb->triples_related = $t_trp->triple_list_one();
        $vars = $vrb->api_json_array([api_types::INCL_RELATED, api_types::TEST_MODE], $msg);
        $t->assert($test_name, $vars[json_fields::TRIPLES][0][json_fields::ID], triple_names::PI_SYMBOL_ID);
        $msg->reset();

        // negative: without the page request the triples are not sent
        $test_name = 'the triples are not sent without a page request';
        $vrb = $t_vrb->verb_part();
        $vrb->triples_related = $t_trp->triple_list_one();
        $vars = $vrb->api_json_array([api_types::TEST_MODE], $msg);
        $t->assert_key_not_exists($test_name, json_fields::TRIPLES, $vars);
        $msg->reset();

        // negative: a verb without id is not yet used by any triple
        $test_name = 'the triples are not sent for a verb without id';
        $vrb = $t_vrb->verb_name_only();
        $vrb->triples_related = $t_trp->triple_list_one();
        $vars = $vrb->api_json_array([api_types::INCL_RELATED, api_types::TEST_MODE], $msg);
        $t->assert_key_not_exists($test_name, json_fields::TRIPLES, $vars);
        $msg->reset();


        $t->subheader($ts . 'triple usage');

        $this->assert_verb($t, verbs::IS, $t_trp->triple_pi_name(), word_names::PI . ' (' . triple_names::MATH_CONST . ')');
        $this->assert_verb($t, verbs::PART, $t_trp->triple(), word_names::CONST_NAME . ' ' . verbs::PART_NAME . ' ' . word_names::MATH);
        // negative: without the linked phrases and a given name no name is generated
        $test_name = 'a triple without linked phrases has no generated name';
        $trp_name_only = $t_trp->triple_name_only();
        $name_generated = $trp_name_only->generate_name();
        $t->assert($test_name, $name_generated, '');

        // the verb names in a language are the texts of the translation file, because verbs have no user rows
        // (docs/llm/dev-log/2026-12-08_language_L3b.md)
        $t->subheader($ts . 'name in a language');
        global $sys;
        $mtr_de = new Translator(languages::TRANSLATE);
        $msg_de = new user_message($t->usr1);
        $msg_de->lan_id = languages::TRANSLATE_ID;
        $test_name = 'a verb has its German name from the translation file';
        $vrb = $t_vrb->verb_is();
        $t->assert($test_name, $vrb->name_translated($mtr_de), $mtr_de->txt(msg_id::VERB_NAME_IS));
        $test_name = '... and its German reverse name';
        $vrb = $t_vrb->verb_part();
        $t->assert($test_name, $vrb->name_translated($mtr_de, true), $mtr_de->txt(msg_id::VERB_NAME_REVERSE_CONTAINS));
        $test_name = 'the verb list gives the German name of a verb by its id';
        $vrb_name = $sys->typ_lst->vrb->name_in_language(verbs::PART_ID, languages::TRANSLATE_ID, $msg_de);
        $t->assert($test_name, $vrb_name, $mtr_de->txt(msg_id::VERB_NAME_CONTAINS));
        $test_name = '... and the German reverse name by the negative id';
        $vrb_name = $sys->typ_lst->vrb->name_in_language(verbs::PART_ID * -1, languages::TRANSLATE_ID, $msg_de);
        $t->assert($test_name, $vrb_name, $mtr_de->txt(msg_id::VERB_NAME_REVERSE_CONTAINS));
        // negative: the default language and a verb that the translation file does not have
        $test_name = 'the verb list gives the name of the verb in the default language';
        $vrb_name = $sys->typ_lst->vrb->name_in_language(verbs::PART_ID, languages::DEFAULT_ID, $msg);
        $t->assert($test_name, $vrb_name, verbs::PART_NAME);
        $test_name = 'a verb without text in the translation file has no German name, so its default name is shown';
        $vrb = $t_vrb->verb_add();
        $t->assert_true($test_name, $vrb->name_translated($mtr_de) === null);
        $test_name = '... also a verb without code id';
        $vrb = $t_vrb->verb_name_only();
        $t->assert_true($test_name, $vrb->name_translated($mtr_de) === null);
        $test_name = 'an unknown verb id has no name in a language';
        $vrb_name = $sys->typ_lst->vrb->name_in_language(0, languages::TRANSLATE_ID, $msg_de);
        $t->assert($test_name, $vrb_name, '');
        $msg_de->reset();
        // the names of all verbs in a language for the search of a generated triple name, which reports nothing,
        // because a search shows no verb (docs/llm/dev-log/2026-12-09_language_L4d.md)
        $test_name = 'the verb list gives the German names of all verbs';
        $vrb_names = $sys->typ_lst->vrb->names_in_language(languages::TRANSLATE_ID);
        $vrb_name = $vrb_names[verbs::PART_ID] ?? '';
        $t->assert($test_name, $vrb_name, $mtr_de->txt(msg_id::VERB_NAME_CONTAINS));
        // negative: the default language gives the names of the verbs
        $test_name = '... and the names in the default language';
        $vrb_names = $sys->typ_lst->vrb->names_in_language(languages::DEFAULT_ID);
        $vrb_name = $vrb_names[verbs::PART_ID] ?? '';
        $t->assert($test_name, $vrb_name, verbs::PART_NAME);

        $t->subheader($ts . 'debug id');

        // the debug id names the user of the verb
        $test_name = 'the debug id shows the user';
        $vrb = $t_vrb->verb();
        $dsp = $vrb->dsp_id();
        $t->assert_text_contains($test_name, $dsp, users::SYSTEM_TEST_NAME);

        // negative: a verb without user shows no user
        $test_name = 'the debug id of a verb without user';
        $vrb = $t_vrb->verb_is();
        $dsp = $vrb->dsp_id();
        $t->assert_text_not_contains($test_name, $dsp, users::SYSTEM_TEST_NAME);

        // the triples of every user use the verbs, so only an admin or the system may add, change or delete one
        $t->subheader($ts . 'rights');
        $msg_nrm = new user_message($t->usr_normal);
        $test_name = 'an admin may change a verb';
        $vrb = $t_vrb->verb();
        $t->assert_true($test_name, $vrb->can_be_changed_by(new user_message($t->usr_admin)));
        $test_name = '... and the system e.g. for the import of the verbs at the setup';
        $t->assert_true($test_name, $vrb->can_be_changed_by(new user_message($t->usr_system)));
        // the system test user with its test profile, because the profile of usr1 depends on the test run
        $test_name = '... and the test user, which imports the test data';
        $t->assert_true($test_name, $vrb->can_be_changed_by(new user_message(test_users::user_sys_test())));
        // negative: e.g. the api call of a normal user
        $test_name = '... but not a normal user';
        $t->assert_false($test_name, $vrb->can_be_changed_by($msg_nrm));
        $test_name = '... who is told';
        $t->assert_text_contains($test_name, $msg_nrm->text(), users::SYSTEM_TEST_NORMAL_NAME);
        $msg_nrm->reset();
        // the save is refused before the database is read
        $test_name = 'a normal user cannot add a verb';
        $vrb = $t_vrb->verb_name_only();
        $t->assert_false($test_name, $vrb->save($msg_nrm));
        $test_name = '... and is told';
        $t->assert_text_contains($test_name, $msg_nrm->text(), users::SYSTEM_TEST_NORMAL_NAME);
        $msg_nrm->reset();
        $test_name = 'a normal user cannot change a verb';
        $vrb = clone $sys->verb(verbs::NOT_SET);
        $vrb->set_description(self::VERB_CHANGED_DESCRIPTION);
        $t->assert_false($test_name, $vrb->save($msg_nrm));
        $test_name = '... and is told';
        $t->assert_text_contains($test_name, $msg_nrm->text(), users::SYSTEM_TEST_NORMAL_NAME);
        $msg_nrm->reset();
        // e.g. the verb list of a triple import of a normal user names the verbs of its triples
        $test_name = '... but may import a verb that exists already unchanged without a change of the database';
        $vrb = clone $sys->verb(verbs::NOT_SET);
        $saved = $vrb->save($msg_nrm);
        $t->assert($test_name, $saved, true, $t::TIMEOUT_LIMIT, $msg_nrm->text());
        $msg_nrm->reset();
        // the delete is refused before the load and before the last used verb of every user is cleared
        $test_name = 'a normal user cannot delete a verb';
        $vrb = $t_vrb->verb_name_only();
        $t->assert_false($test_name, $vrb->del($msg_nrm));
        $test_name = '... and is told';
        $t->assert_text_contains($test_name, $msg_nrm->text(), users::SYSTEM_TEST_NORMAL_NAME);
        $msg_nrm->reset();

        $t->subheader($ts . 'preloaded verb');

        global $sys;
        $test_name = 'a preloaded verb is selected by its code id';
        $vrb_id = $sys->verb(verbs::IS)->id();
        $t->assert($test_name, $vrb_id, verbs::IS_ID);
        // e.g. a pod whose verbs are not yet imported, which the caller reports instead of a php fatal
        $test_name = '... and a verb that the pod does not have is an empty verb';
        $vrb_id = $sys->verb(verbs::TEST_ADD_CODE_ID, false)->id();
        $t->assert($test_name, $vrb_id, 0);


        // start the test section (ts)
        $ts = 'unit verb list ';
        $t->header($ts);

        $t->subheader($ts . 'sql statement');

        // sql to load a list with all verbs
        $vrb_lst = new verb_list($t->usr1);
        $t->assert_sql_all($sc, $vrb_lst);

        // sql to load a verb list by phrase id and direction up
        $vrb_lst = new verb_list($t->usr1);
        $phr = new phrase($t->usr1);
        $phr->set_id(5);
        $this->assert_sql_by_linked_phrases($t, $db_con, $vrb_lst, $phr, foaf_direction::UP);

        // ... same for direction down
        $this->assert_sql_by_linked_phrases($t, $db_con, $vrb_lst, $phr, foaf_direction::DOWN);

    }

    private function assert_verb(
        test_cleanup $t,
        string $code_id,
        triple $trp,
        string $name_generated
    ): void
    {
        global $sys;
        $test_name = 'the sample triple generated name for verb ';
        $vrb = $sys->verb($code_id);
        $t->assert($test_name . $vrb->name(), $trp->generate_name(), $name_generated);
    }

    /**
     * similar to $t->assert_load_sql but calling load_by_linked_phrases_sql instead of load_sql
     *
     * @param test_cleanup $t the forwarded testing object
     * @param sql_db $db_con does not need to be connected to a real database
     * @param verb_list $vrb_lst the verb list object used for testing
     * @param phrase $phr the phrase used for testing
     * @param foaf_direction $direction
     */
    private function assert_sql_by_linked_phrases(
        test_cleanup $t, sql_db $db_con, verb_list $vrb_lst, phrase $phr, foaf_direction $direction
    ): void
    {
        $msg = new user_message();
        // check the Postgres query syntax
        $db_con->db_type = sql_db::POSTGRES;
        $qp = $vrb_lst->load_by_linked_phrases_sql($db_con, $phr, $direction, $msg);
        $result = $t->assert_qp($qp, $db_con->db_type);

        // ... and check the MySQL query syntax
        if ($result) {
            $db_con->db_type = sql_db::MYSQL;
            $qp = $vrb_lst->load_by_linked_phrases_sql($db_con, $phr, $direction, $msg);
            $t->assert_qp($qp, $db_con->db_type);
        }
    }

}

