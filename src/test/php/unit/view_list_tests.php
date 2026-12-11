<?php

/*

    test/unit/view_list.php - TESTing of the VIEW LIST functions
    -----------------------
  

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
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\view\view;
use Zukunft\ZukunftCom\main\php\cfg\view\view_list;
use Zukunft\ZukunftCom\main\php\cfg\view\view_sys_list;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;

class view_list_tests
{
    function run(test_cleanup $t): void
    {


        // init
        $sc = new sql_creator();
        $t->name = 'view_list->';
        $t->resource_path = 'db/view/';

        // start the test section (ts)
        $ts = 'unit view list ';
        $t->header($ts);

        $t->subheader($ts . 'database query creation');

        // load the system views
        $sys_msk_lst = new view_sys_list($t->usr1);
        $this->assert_sql_sys_views($t, $sc, $sys_msk_lst);

        // load of non system view
        $msk_lst = new view_list($t->usr1);
        $t->assert_sql_names($sc, $msk_lst, new view($t->usr1));
        $t->assert_sql_names($sc, $msk_lst, new view($t->usr1), views::START_NAME);

        $msk_lst = new view_list($t->usr1);
        $this->assert_sql_by_component_id($t, $sc, $msk_lst);

        // load the views of one type e.g. the views that can show a value
        $msk_lst = new view_list($t->usr1);
        $this->assert_sql_by_type($t, $sc, $msk_lst);

        // without a type the query has no name, so that the caller does not send it to the database
        $test_name = 'the view list query of a missing view type is not prepared';
        $sc->reset(sql_db::POSTGRES);
        $t->assert($test_name, $msk_lst->load_sql_by_type($sc, 0)->name, '');

        // load the views by id e.g. to name the views that a user has changed
        $msk_lst = new view_list($t->usr1);
        $this->assert_sql_by_ids($t, $sc, $msk_lst);

        // without an id the query has no name, so that the caller does not send it to the database
        $test_name = 'the view list query of an empty id list is not prepared';
        $sc->reset(sql_db::POSTGRES);
        $t->assert($test_name, $msk_lst->load_sql_by_ids($sc, [])->name, '');

        // the views of a page in the language of the request (docs/llm/log/2026-12-08_language_L3b.md)
        $sc_lan = new sql_creator();
        $sc_lan->set_language(languages::TRANSLATE_ID);
        $lan_ext = sql_creator::SEP . sql_creator::LAN;
        $this->assert_sql_by_ids($t, $sc_lan, $msk_lst);
        $test_name = 'the view list in a language has an own statement';
        $sc_lan->reset(sql_db::POSTGRES);
        $qp = $msk_lst->load_sql_by_ids($sc_lan, [1, 2]);
        $t->assert($test_name, $qp->name, 'view_list_by_ids' . $lan_ext);
        $test_name = '... also the one of a name pattern';
        $qp = $msk_lst->load_sql_by_pattern($sc_lan, views::START_NAME);
        $t->assert($test_name, $qp->name, 'view_list_by_pattern_like' . $lan_ext);
        // negative: the default language keeps the name of today
        $test_name = 'the view list in the default language has the name of today';
        $sc->reset(sql_db::POSTGRES);
        $qp = $msk_lst->load_sql_by_ids($sc, [1, 2]);
        $t->assert($test_name, $qp->name, 'view_list_by_ids');
        $test_name = '... also the one of a name pattern';
        $qp = $msk_lst->load_sql_by_pattern($sc, views::START_NAME);
        $t->assert($test_name, $qp->name, 'view_list_by_pattern_like');


        $t->subheader($ts . 'im- and export');
        $json_file = 'unit/view/view_list.json';
        $t->assert_json_file(new view_list($t->usr1), $json_file);

    }

    /**
     * test the SQL statement creation for the system view list in all SQL dialect
     * and check if the statement name is unique
     *
     * @param test_cleanup $t the test environment
     * @param sql_creator $sc the test database connection
     * @param view_sys_list $lst
     * @return void
     */
    private function assert_sql_sys_views(test_cleanup $t, sql_creator $sc, view_sys_list $lst): void
    {
        // check the Postgres query syntax
        $sc->db_type = sql_db::POSTGRES;
        $qp = $lst->load_sql_list($sc);
        $t->assert_qp($qp, $sc->db_type);

        // check the MySQL query syntax
        $sc->db_type = sql_db::MYSQL;
        $qp = $lst->load_sql_list($sc);
        $t->assert_qp($qp, $sc->db_type);
    }

    /**
     * test the SQL statement creation for a view list in all SQL dialect
     * and check if the statement name is unique
     *
     * @param test_cleanup $t the test environment
     * @param sql_creator $sc the test database connection
     * @param view_list $lst the view list object for the sql creation
     * @return void
     */
    private function assert_sql_by_component_id(test_cleanup $t, sql_creator $sc, view_list $lst): void
    {
        // check the Postgres query syntax
        $sc->db_type = sql_db::POSTGRES;
        $qp = $lst->load_sql_by_component_id($sc, 1);
        $t->assert_qp($qp, $sc->db_type);

        // check the MySQL query syntax
        $sc->db_type = sql_db::MYSQL;
        $qp = $lst->load_sql_by_component_id($sc, 1);
        $t->assert_qp($qp, $sc->db_type);
    }

    /**
     * test the SQL statement creation to load the views of one view type in all SQL dialect
     * and check if the statement name is unique
     *
     * @param test_cleanup $t the test environment
     * @param sql_creator $sc the test database connection
     * @param view_list $lst the view list object for the sql creation
     * @return void
     */
    private function assert_sql_by_type(test_cleanup $t, sql_creator $sc, view_list $lst): void
    {
        // check the Postgres query syntax
        $sc->reset(sql_db::POSTGRES);
        $qp = $lst->load_sql_by_type($sc, 1);
        $t->assert_qp($qp, $sc->db_type);

        // check the MySQL query syntax
        $sc->reset(sql_db::MYSQL);
        $qp = $lst->load_sql_by_type($sc, 1);
        $t->assert_qp($qp, $sc->db_type);
    }

    /**
     * test the SQL statement creation to load the views by their ids in all SQL dialect
     * and check if the statement name is unique
     *
     * @param test_cleanup $t the test environment
     * @param sql_creator $sc the test database connection
     * @param view_list $lst the view list object for the sql creation
     * @return void
     */
    private function assert_sql_by_ids(test_cleanup $t, sql_creator $sc, view_list $lst): void
    {
        // check the Postgres query syntax
        $sc->reset(sql_db::POSTGRES);
        $qp = $lst->load_sql_by_ids($sc, [1, 2]);
        $t->assert_qp($qp, $sc->db_type);

        // check the MySQL query syntax
        $sc->reset(sql_db::MYSQL);
        $qp = $lst->load_sql_by_ids($sc, [1, 2]);
        $t->assert_qp($qp, $sc->db_type);
    }

}