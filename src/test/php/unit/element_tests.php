<?php

/*

    test/unit/element.php - TESTing of the FORMULA ELEMENT and formula element list functions
    ---------------------
  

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

include_once paths::MODEL_ELEMENT . 'element_list.php';
include_once html_paths::ELEMENT . 'element.php';

use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type;
use Zukunft\ZukunftCom\main\php\cfg\element\element;
use Zukunft\ZukunftCom\main\php\cfg\element\element_list;
use Zukunft\ZukunftCom\main\php\cfg\element\element_type;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\main\php\web\element\element as element_ui;
use Zukunft\ZukunftCom\main\php\web\user\user_message as user_message_ui;
use Zukunft\ZukunftCom\main\php\web\verb\verb as verb_ui;
use Zukunft\ZukunftCom\test\php\const\formula_names;
use Zukunft\ZukunftCom\test\php\const\word_names;
use Zukunft\ZukunftCom\test\php\create\test_formulas;
use Zukunft\ZukunftCom\test\php\create\test_triples;
use Zukunft\ZukunftCom\test\php\create\test_verbs;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;

class element_tests
{
    function run(test_cleanup $t): void
    {

        // init
        $msg = new user_message();
        $msg_ui = new user_message_ui();
        $sc = new sql_creator();
        $t_frm = new test_formulas($t);
        $t_trp = new test_triples($t);
        $t_vrb = new test_verbs($t);
        $t->name = 'element->';
        $t->resource_path = 'db/element/';

        // start the test section (ts)
        $ts = 'unit element ';
        $t->header($ts);

        $t->subheader($ts . 'element sql setup');
        $elm_typ = new element_type('');
        $t->assert_sql_table_create($elm_typ);
        $t->assert_sql_index_create($elm_typ);
        $elm = $t_frm->element();
        $t->assert_sql_table_create($elm);
        $t->assert_sql_index_create($elm);
        $t->assert_sql_foreign_key_create($elm);

        $t->subheader($ts . 'formula sql read');

        $elm = $t_frm->element();
        $t->assert_sql_by_id($sc, $elm);

        $t->subheader($ts . 'element sql write (no log needed because log is done by the formula)');
        $t->assert_sql_insert($sc, $elm);
        $elm_db = $elm->clone_all();
        $elm_db->obj = $t_frm->formula_prior();
        $elm_db->set_type();
        $t->assert_sql_update($sc, $elm, $elm_db);
        $t->assert_sql_delete($sc, $elm);


        $t->subheader($ts . 'element api');
        $elm = $t_frm->element();
        $elm->id = 1;
        $t->assert_api_json($elm);

        $t->subheader($ts . 'api mapper');
        $test_name = 'the api mapper sets the formula of the element';
        $elm_map = new element($t->usr1);
        $elm_map->api_mapper($t_frm->element()->api_json_array([], $msg), $msg);
        $t->assert($test_name, $elm_map->frm->id(), formula_names::SCALE_TO_SEC_ID);
        $msg->reset();
        $test_name = 'the frontend api mapper sets the id of the element';
        $elm_ui = new element_ui();
        $elm_ui->api_mapper(json_decode($t_frm->element()->api_json([], $msg), true), $msg_ui);
        $t->assert($test_name, $elm_ui->id(), $t_frm->element()->id());
        $msg_ui->reset();
        $test_name = 'the frontend api mapper refuses an element without id';
        $elm_json = json_decode($t_frm->element()->api_json([], $msg), true);
        unset($elm_json[json_fields::ID]);
        $elm_ui = new element_ui();
        $t->assert_false($test_name, $elm_ui->api_mapper($elm_json, $msg_ui));
        $msg_ui->reset();

        $t->subheader($ts . 'html');
        $test_name = 'a verb element is shown with its name';
        $elm_ui = new element_ui();
        $elm_ui->obj = new verb_ui(test_verbs::verb_part()->api_json());
        $t->assert($test_name, $elm_ui->link(), verbs::PART_NAME);
        // negative: a verb name is shown without a link, so no link escapes a tag in it
        $test_name = '... but a tag in the name is escaped';
        $tag = '<script>alert(1)</script>';
        $elm_ui->obj->name = $tag;
        $t->assert($test_name, $elm_ui->link(), htmlspecialchars($tag, ENT_NOQUOTES));

        $t->subheader($ts . 'api json array');

        // the object class tells the frontend which term the element links
        $test_name = 'the object class of a word element';
        $elm = $t_frm->element();
        $vars = $elm->api_json_array([], $msg);
        $t->assert($test_name, $vars[json_fields::OBJECT_CLASS], json_fields::CLASS_WORD);
        $msg->reset();

        $test_name = 'the object class of a triple element';
        $elm = $t_frm->element();
        $elm->obj = $t_trp->triple();
        $vars = $elm->api_json_array([], $msg);
        $t->assert($test_name, $vars[json_fields::OBJECT_CLASS], json_fields::CLASS_TRIPLE);
        $msg->reset();

        $test_name = 'the object class of a verb element';
        $elm = $t_frm->element();
        $elm->obj = $t_vrb->verb_part();
        $vars = $elm->api_json_array([], $msg);
        $t->assert($test_name, $vars[json_fields::OBJECT_CLASS], json_fields::CLASS_VERB);
        $msg->reset();

        $test_name = 'the object class of a formula element';
        $elm = $t_frm->element();
        $elm->obj = $t_frm->formula_scale_mio();
        $vars = $elm->api_json_array([], $msg);
        $t->assert($test_name, $vars[json_fields::OBJECT_CLASS], json_fields::CLASS_FORMULA);
        $msg->reset();

        // negative: an element without object has an empty object class
        $test_name = 'the object class of an element without object';
        $elm = $t_frm->element();
        $elm->obj = null;
        $vars = $elm->api_json_array([], $msg);
        $t->assert($test_name, $vars[json_fields::OBJECT_CLASS], '');
        $msg->reset();

        $t->subheader($ts . 'debug id');

        // the debug id names the linked object
        $test_name = 'debug id with the object name';
        $elm = $t_frm->element();
        $dsp = $elm->dsp_id();
        $t->assert_text_contains($test_name, $dsp, word_names::MINUTE);

        // the debug id shows the id of the linked object
        $test_name = 'debug id with the object id';
        $id_txt = (string)word_names::MINUTE_ID;
        $elm = $t_frm->element();
        $dsp = $elm->dsp_id();
        $t->assert_text_contains($test_name, $dsp, $id_txt);

        // negative: an element without object shows no object name
        $test_name = 'debug id without object';
        $elm = $t_frm->element();
        $elm->obj = null;
        $dsp = $elm->dsp_id();
        $t->assert_text_not_contains($test_name, $dsp, word_names::MINUTE);

        // JSON export list
        // TODO Prio 1 activate or deprecate
        /*
        $wrd_lst = new word_list($usr);
        $wrd_lst->add($wrd_time);
        $wrd_lst->add($wrd_measure);
        $wrd_lst->add($wrd_scale);
        $json = json_encode($wrd_lst->export_json($msg, []));
        $t->assert($t->name . '->measure list', $json, '[{"plural":"","description":"","type":"time","view":"","refs":[],"name":"time_word","share":"","protection":""},{"plural":"","description":"","type":"measure","view":"","refs":[],"name":"measure_word","share":"","protection":""},{"plural":"","description":"","type":"scaling","view":"","refs":[],"name":"scale_word","share":"","protection":""}]');
        */

    }

    /**
     * test the SQL statement creation for a formula element list in all SQL dialect
     * and check if the statement name is unique
     *
     * @param test_cleanup $t the test environment
     * @param sql_db $db_con the test database connection
     * @param element_list $lst the empty formula element list object
     * @param int $frm_id id of the formula to be used for the query creation
     * @return void
     */
    private function assert_sql_by_frm_id(test_cleanup $t, sql_db $db_con, element_list $lst, int $frm_id): void
    {
        // check the Postgres query syntax
        $db_con->db_type = sql_db::POSTGRES;
        $qp = $lst->load_sql_by_frm_id($db_con->sql_creator(), $frm_id);
        $t->assert_qp($qp, $db_con->db_type);

        // check the MySQL query syntax
        $db_con->db_type = sql_db::MYSQL;
        $qp = $lst->load_sql_by_frm_id($db_con->sql_creator(), $frm_id);
        $t->assert_qp($qp, $db_con->db_type);
    }

}