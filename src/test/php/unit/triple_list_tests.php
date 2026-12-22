<?php

/*

  test/unit/triple_list.php - TESTing of the WORD LINK LIST functions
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

namespace Zukunft\ZukunftCom\test\php\unit;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;
use Zukunft\ZukunftCom\main\php\web\const\paths as html_paths;

include_once paths::MODEL_WORD . 'triple_list.php';
include_once html_paths::WORD . 'triple_list.php';

use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb_db;
use Zukunft\ZukunftCom\main\php\cfg\word\triple;
use Zukunft\ZukunftCom\main\php\cfg\word\triple_list;
use Zukunft\ZukunftCom\main\php\web\word\triple_list as triple_list_ui;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\triple_fields;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\foaf_direction;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\types\api_types;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\create\test_triples;
use Zukunft\ZukunftCom\test\php\create\test_verbs;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;

class triple_list_tests
{
    function run(test_cleanup $t): void
    {


        // init
        $db_con = new sql_db();
        $sc = new sql_creator();
        $t_trp = new test_triples($t);
        $t_vrb = new test_verbs($t);
        $msg = new user_message();
        $t->name = 'triple_list->';
        $t->resource_path = 'db/triple/';

        // start the test section (ts)
        $ts = 'unit triple list ';
        $t->header($ts);

        $t->subheader($ts . 'database query creation');

        // load only the names
        $trp_lst = new triple_list($t->usr1);
        $t->assert_sql_names($sc, $trp_lst, new triple($t->usr1));
        $t->assert_sql_names($sc, $trp_lst, new triple($t->usr1), triple_names::MATH_CONST_COM);

        // load by triple ids
        $test_name = 'load triples by ids';
        $trp_lst = new triple_list($t->usr1);
        $t->assert_sql_by_ids($test_name, $sc, $trp_lst, array(3, 2, 4));

        // the triples of a page in the language of the request (docs/llm/dev-log/2026-12-08_language_L3b.md)
        $test_name = 'load triples by ids in a language';
        $sc_lan = new sql_creator();
        $sc_lan->set_language(languages::TRANSLATE_ID);
        $t->assert_sql_by_ids($test_name, $sc_lan, $trp_lst, array(3, 2, 4));
        $test_name = 'the triple list in a language has an own statement';
        $sc_lan->reset(sql_db::POSTGRES);
        $qp = $trp_lst->load_sql_by_ids($sc_lan, [3, 2, 4]);
        $t->assert($test_name, $qp->name, 'triple_list_by_ids' . sql_creator::SEP . sql_creator::LAN);
        $test_name = '... also the one of the triples of a phrase';
        $phr_lan = new phrase($t->usr1);
        $phr_lan->set_id(5);
        $qp = $trp_lst->load_sql_by_phr($sc_lan, $phr_lan, null, foaf_direction::UP);
        $t->assert_text_contains($test_name, $qp->name, sql_creator::SEP . sql_creator::LAN);
        // negative: the default language keeps the name of today
        $test_name = 'the triple list in the default language has the name of today';
        $sc->reset(sql_db::POSTGRES);
        $qp = $trp_lst->load_sql_by_ids($sc, [3, 2, 4]);
        $t->assert($test_name, $qp->name, 'triple_list_by_ids');
        $test_name = '... also the one of the triples of a phrase';
        $qp = $trp_lst->load_sql_by_phr($sc, $phr_lan, null, foaf_direction::UP);
        $t->assert($test_name, $qp->name, 'triple_list_by_phr_up');

        // load by phr
        $trp_lst = new triple_list($t->usr1);
        $phr = new phrase($t->usr1);
        $phr->set_id(5);
        $this->assert_sql_by_phr($t, $db_con, $trp_lst, $phr);
        $vrb = new verb(1);
        $this->assert_sql_by_phr($t, $db_con, $trp_lst, $phr, $vrb, foaf_direction::UP);
        $this->assert_sql_by_phr($t, $db_con, $trp_lst, $phr, $vrb, foaf_direction::DOWN);
        // the usage check of a delete (word::used_by_data) also counts the triples that the deleting user has
        // excluded, because another user may still use them, so the sql selects the excluded flag of the user
        $test_name = 'the triples of a phrase are selected with the excluded flag of the user';
        $sc->reset(sql_db::POSTGRES);
        $qp = $trp_lst->load_sql_by_phr($sc, $phr);
        $t->assert_text_contains($test_name, $qp->sql, ' AS ' . fields::FLD_EXCLUDED . ',');
        // negative: the sql never filters by it
        $test_name = '... but does not filter by it';
        $where = substr($qp->sql, strpos($qp->sql, ' WHERE '));
        $t->assert_text_not_contains($test_name, $where, fields::FLD_EXCLUDED);

        // load by phrase list
        $trp_lst = new triple_list($t->usr1);
        $phr = new phrase($t->usr1);
        $phr->set_id(6);
        $phr2 = new phrase($t->usr1);
        $phr2->set_id(7);
        $phr_lst = new phrase_list($t->usr1);
        $phr_lst->add($phr);
        $phr_lst->add($phr2);
        $this->assert_sql_by_phr_lst($t, $db_con, $trp_lst, $phr_lst, null, foaf_direction::UP);
        $this->assert_sql_by_phr_lst($t, $db_con, $trp_lst, $phr_lst);
        $vrb = new verb(1);
        $this->assert_sql_by_phr_lst($t, $db_con, $trp_lst, $phr_lst, $vrb, foaf_direction::UP);
        $this->assert_sql_by_phr_lst($t, $db_con, $trp_lst, $phr_lst, $vrb, foaf_direction::DOWN);
        // TODO Prio 1 activate
        // $this->assert_sql_by_phr_lst($t, $db_con, $trp_lst, $phr_lst, $vrb);
        $vrb = $t_vrb->verb();
        $this->assert_sql_by_vrb_lst($t, $db_con, $trp_lst, $vrb);


        $t->subheader($ts . 'usage check of a delete');

        // the row of a triple of another user that the deleting user has excluded for themself
        $db_row = [
            triple_fields::FLD_ID => triple_names::MATH_CONST_ID,
            triple_fields::FLD_FROM => words::MATH_ID,
            verb_db::FLD_ID => verbs::IS_ID,
            triple_fields::FLD_TO => words::SECOND_ID,
            triple_fields::FLD_NAME => triple_names::MATH_CONST,
            fields::FLD_EXCLUDED => 1,
            phrase::FLD_NAME . '1' => words::MATH,
            phrase::FLD_NAME . '2' => words::SECOND
        ];
        // the word must not be deleted, because the triple of the other user would lose its word
        $test_name = 'the usage check of a delete counts a triple that the user has excluded';
        $trp_lst = new triple_list($t->usr1);
        $trp_lst->add_db_rows([$db_row], $msg, true);
        $t->assert($test_name, $trp_lst->count(), 1);
        $msg->reset();
        // negative: the list of the user does not show the triple that the user has excluded
        $test_name = '... but the list of the user does not show it';
        $trp_lst = new triple_list($t->usr1);
        $trp_lst->add_db_rows([$db_row], $msg);
        $t->assert($test_name, $trp_lst->count(), 0);
        $msg->reset();
        $test_name = '... and shows a triple that the user has not excluded';
        $db_row[fields::FLD_EXCLUDED] = null;
        $trp_lst = new triple_list($t->usr1);
        $trp_lst->add_db_rows([$db_row], $msg);
        $t->assert($test_name, $trp_lst->count(), 1);
        $msg->reset();


        $t->subheader($ts . 'im- and export');
        $json_file = 'unit/triple/triple_list.json';
        $t->assert_json_file(new triple_list($t->usr1), $json_file);

        // the list exports one entry per triple
        $test_name = 'export includes the triple';
        $trp_lst = $t_trp->triple_list_one();
        $exp = $trp_lst->export_json($msg, [], false);
        $first = $exp[0];
        $t->assert($test_name, $first[json_fields::NAME], triple_names::PI_SYMBOL_NAME);
        $msg->reset();

        // negative: an empty list exports no entry
        $test_name = 'export of an empty list';
        $trp_lst = $t_trp->list_empty();
        $exp = $trp_lst->export_json($msg, [], false);
        $t->assert($test_name, $exp, []);
        $msg->reset();


        $t->subheader($ts . 'add by name');

        // the import selects the triples without id by their name (see triples_to_add_to_db)
        $test_name = 'triples without id are added by their name';
        $trp_lst = $t_trp->list_empty();
        $trp_lst->add_by_name_direct($t_trp->triple_name_only(), $msg);
        $trp_lst->add_by_name_direct($t_trp->triple_filled_add_name(), $msg);
        $t->assert($test_name, $trp_lst->names(true), [triple_names::MATH_CONST, triple_names::SYSTEM_TEST_ADD]);
        $t->assert_msg($test_name, $msg);

        // negative: the name hash is updated by the add, so a second triple with the same name is found without a rebuild
        $test_name = '... but a second triple with the same name is not added';
        $added = $trp_lst->add_by_name_direct($t_trp->triple_name_only(), $msg);
        $t->assert($test_name, $added, false);
        $t->assert($test_name, $trp_lst->count(), 2);
        // a triple without id is skipped silently, because the import adds the same from or to triple
        // once for each triple that links to it (see triples_to_add_to_db), so a repeat is no error
        $test_name = '... and the repeat is no error';
        $t->assert_msg($test_name, $msg);
        $msg->reset();

        // the import loads an excluded triple by its name to delete it (see save_with_cache),
        // so the names incl. the excluded come from the triples and not from the name hash of the add
        $test_name = 'the names incl. the excluded contain a triple that the import excludes';
        $trp_lst = $t_trp->list_empty();
        $trp_exc = $t_trp->triple_name_only();
        $trp_exc->exclude();
        $trp_lst->add_by_name_direct($trp_exc, $msg);
        $t->assert($test_name, $trp_lst->names(true), [triple_names::MATH_CONST]);
        // negative: the names without the excluded do not show it
        $test_name = '... but the names without the excluded do not';
        $t->assert($test_name, $trp_lst->names(), []);
        $msg->reset();


        $t->subheader($ts . 'link conflict');

        // the import checks each triple before it is added, so the list grows between the calls
        $trp_lst = $t_trp->list_empty();
        $trp_renamed = $t_trp->triple();
        $trp_renamed->set_name(triple_names::SYSTEM_TEST_RENAMED);
        $test_name = 'an empty list has no triple with the same link';
        $t->assert_null($test_name, $trp_lst->get_link_conflict($trp_renamed));
        $test_name = 'a triple added after the first check with the same link and another name is a conflict';
        $trp_lst->add_by_name_direct($t_trp->triple(), $msg);
        $t->assert($test_name, $trp_lst->get_link_conflict($trp_renamed)?->name(), triple_names::MATH_CONST);
        // negative: only the same link with another name is a conflict
        $test_name = '... but not the same link with the same name';
        $t->assert_null($test_name, $trp_lst->get_link_conflict($t_trp->triple()));
        $test_name = '... and not another link';
        $t->assert_null($test_name, $trp_lst->get_link_conflict($t_trp->triple_pi_name()));
        $test_name = '... and not a triple that has been removed from the list';
        $trp_lst->unset_by_id(triple_names::MATH_CONST_ID);
        $t->assert_null($test_name, $trp_lst->get_link_conflict($trp_renamed));
        $msg->reset();

        // the database rows loaded by name with one read, so a repeated import reads no triple by its link
        $nam_lst = $t_trp->list_empty();
        $nam_lst->add($t_trp->triple());
        $test_name = 'a triple with the name and the link of a loaded row gets its id without a read by the link';
        $trp_lst = $t_trp->list_empty();
        $db_lst = $t_trp->list_empty();
        $trp_import = $t_trp->triple();
        $trp_import->id = 0;
        $trp_lst->add_by_name_direct($trp_import, $msg);
        $trp_lst->rename_link_conflicts($msg, $db_lst, null, '', $nam_lst);
        $t->assert($test_name, $trp_import->id(), triple_names::MATH_CONST_ID);
        $test_name = '... and the row is used for the update of the other fields';
        $t->assert($test_name, $db_lst->ids(), [triple_names::MATH_CONST_ID]);
        // negative: the same name is not enough
        $test_name = '... but a triple with the same name and no link keeps no id';
        $trp_lst = $t_trp->list_empty();
        $db_lst = $t_trp->list_empty();
        $trp_import = $t_trp->triple_name_only();
        $trp_lst->add_by_name_direct($trp_import, $msg);
        $trp_lst->rename_link_conflicts($msg, $db_lst, null, '', $nam_lst);
        $t->assert($test_name, $trp_import->id(), 0);
        $t->assert($test_name, $db_lst->count(), 0);
        $t->assert_msg($test_name, $msg);
        $msg->reset();


        $t->subheader($ts . 'html frontend');

        $trp_lst = $t_trp->triple_list_short();
        $t->assert_api_to_ui($trp_lst, new triple_list_ui());

        $trp_lst = $t_trp->triple_list_short();
        $t->assert_api_to_ui($trp_lst, new triple_list_ui(), [api_types::WITH_EXCLUDED]);

    }

    /**
     * test the SQL statement creation for a triple list in all SQL dialect
     * and check if the statement name is unique
     *
     * @param test_cleanup $t the test environment
     * @param sql_db $db_con the test database connection
     * @param triple_list $lst the empty triple list object
     * @param phrase $phr the phrase which should be used for selecting the words or triples
     * @param verb|null $vrb if set to filter the selection
     * @param foaf_direction $direction to select either the parents, children or all related words ana triples
     * @return void
     */
    private function assert_sql_by_phr(
        test_cleanup   $t,
        sql_db         $db_con,
        triple_list    $lst,
        phrase         $phr,
        ?verb          $vrb = null,
        foaf_direction $direction = foaf_direction::BOTH): void
    {
        // check the Postgres query syntax
        $db_con->db_type = sql_db::POSTGRES;
        $qp = $lst->load_sql_by_phr($db_con->sql_creator(), $phr, $vrb, $direction);
        $t->assert_qp($qp, $db_con->db_type);

        // check the MySQL query syntax
        $db_con->db_type = sql_db::MYSQL;
        $qp = $lst->load_sql_by_phr($db_con->sql_creator(), $phr, $vrb, $direction);
        $t->assert_qp($qp, $db_con->db_type);
    }

    /**
     * test the SQL statement creation for a triple list in all SQL dialect
     * and check if the statement name is unique
     *
     * @param test_cleanup $t the test environment
     * @param sql_db $db_con the test database connection
     * @param triple_list $lst the empty triple list object
     * @param phrase_list $phr_lst a list of phrases which should be used for selecting the words or triples
     * @param verb|null $vrb if set to filter the selection
     * @param foaf_direction $direction to select either the parents, children or all related words ana triples
     * @return void
     */
    private function assert_sql_by_phr_lst(
        test_cleanup   $t,
        sql_db         $db_con,
        triple_list    $lst,
        phrase_list    $phr_lst,
        ?verb          $vrb = null,
        foaf_direction $direction = foaf_direction::BOTH): void
    {
        // check the Postgres query syntax
        $db_con->db_type = sql_db::POSTGRES;
        $qp = $lst->load_sql_by_phr_lst($db_con->sql_creator(), $phr_lst, $vrb, $direction);
        $t->assert_qp($qp, $db_con->db_type);

        // check the MySQL query syntax
        $db_con->db_type = sql_db::MYSQL;
        $qp = $lst->load_sql_by_phr_lst($db_con->sql_creator(), $phr_lst, $vrb, $direction);
        $t->assert_qp($qp, $db_con->db_type);
    }

    /**
     * test the SQL statement creation for all triples list in all SQL dialect
     * and check if the statement name is unique
     *
     * @param test_cleanup $t the test environment
     * @param sql_db $db_con the test database connection
     * @param triple_list $lst the empty triple list object
     * @param verb $vrb if set to filter the selection
     * @return void
     */
    private function assert_sql_by_vrb_lst(
        test_cleanup $t,
        sql_db       $db_con,
        triple_list  $lst,
        verb         $vrb): void
    {
        // check the Postgres query syntax
        $db_con->db_type = sql_db::POSTGRES;
        $qp = $lst->load_sql_by_verb($db_con->sql_creator(), $vrb);
        $t->assert_qp($qp, $db_con->db_type);

        // check the MySQL query syntax
        $db_con->db_type = sql_db::MYSQL;
        $qp = $lst->load_sql_by_verb($db_con->sql_creator(), $vrb);
        $t->assert_qp($qp, $db_con->db_type);
    }

}