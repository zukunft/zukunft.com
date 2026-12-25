<?php

/*

    test/unit/html/triple_list.php - testing of the html frontend functions for triples
    ------------------------------
  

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

namespace Zukunft\ZukunftCom\test\php\unit_ui;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;

include_once paths::SHARED_TYPES . 'verbs.php';
include_once paths::SHARED_ENUM . 'messages.php';

use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\word\triple;
use Zukunft\ZukunftCom\main\php\web\word\triple_list;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\create\test_triples;
use Zukunft\ZukunftCom\test\php\create\test_verbs;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;

class triple_list_ui_tests
{
    function run(test_cleanup $t): void
    {

        $html = new html_base();
        $t_trp = new test_triples($t);
        $msg = new user_message();

        // start the test section (ts)
        $ts = 'unit ui html triple list ';
        $t->header($ts);

        // fill the triple list based on the api message
        $db_lst = $t_trp->triple_list_short();
        $lst = new triple_list($db_lst->api_json());
        $t->assert('HTML triple list names match backend names', $lst->names(), $db_lst->names());

        $t->subheader($ts . 'api mapper');

        // each triple of the api json is added to the list
        $test_name = 'the api mapper adds the triples of the api json';
        $trp_lst_map = new triple_list();
        $trp_lst_map->api_mapper(json_decode($db_lst->api_json(), true));
        $t->assert($test_name, $trp_lst_map->names(), $db_lst->names());

        // the id is mandatory, so a triple of the api json without the id is reported
        $test_name = 'the api mapper reports a triple without the id';
        $trp_lst_map = new triple_list();
        $api_json = [[json_fields::NAME => triple_names::MATH_CONST]];
        $t->assert_false($test_name, $trp_lst_map->api_mapper($api_json)->is_ok());

        // create the triple list test set
        $lst = new triple_list();
        $phr_city = $t_trp->zh_city();
        $phr_canton = $t_trp->zh_canton();
        $phr_city_ui = new triple($phr_city->api_json());
        $phr_canton_ui = new triple($phr_canton->api_json());
        $lst->add($phr_city_ui, $msg);
        $lst->add($phr_canton_ui, $msg);

        // test the triple list display functions
        $form = 'formula_list_ui_test';
        $test_page = $html->text_h2('triple list display test');
        /*
        $test_page .= 'names with links: ' . $lst->display() . '<br>';
        $test_page .= 'table cells<br>';
        $test_page .= $lst->tbl($msg);
        */

        $from_rows = 'selector: ' . '<br>';
        $from_rows .= $lst->selector($form, 0, url_var::TRIPLE, msg_id::FORM_SELECT_FORMULA) . '<br>';
        $test_page .= $html->form($form, $from_rows);

        $t->html_page_test($test_page, 'triple_list', 'triple_list', $msg);

        // the triple list uses the add function of ListBase
        $t->subheader($ts . 'add');

        // a triple is added to the list
        $test_name = 'a triple is added';
        $add_lst = new triple_list();
        $added = $add_lst->add($phr_city_ui, $msg);
        $t->assert_true($test_name, $added);
        $msg->reset();

        // negative: an empty entry is not added
        $test_name = 'an empty entry is not added';
        $add_lst = new triple_list();
        $added = $add_lst->add(null, $msg);
        $t->assert_false($test_name, $added);
        $msg->reset();

        // a long loop over the triples e.g. of the verb page names itself to the test log while it runs
        $t->subheader($ts . 'progress');
        global $ui_sys;
        $named = [];
        $collect = function (string $step) use (&$named): void {
            $named[] = $step;
        };
        // set before each call, because each assert gives the listener back to the test log (attach_progress)
        $ui_sys->on_step = $collect;
        $test_name = 'the names of the triples name their loop per triple to the test log';
        $lst->names_linked($msg);
        $t->assert($test_name, $named, [triple_list::STEP_NAMES, triple_list::STEP_NAMES]);
        // negative: an empty list has no loop to name
        $test_name = '... but an empty list names nothing';
        $named = [];
        $ui_sys->on_step = $collect;
        new triple_list()->names_linked($msg);
        $t->assert($test_name, $named, []);
        $test_name = 'the selection of the triples of a verb names its loop per triple to the test log';
        $named = [];
        $ui_sys->on_step = $collect;
        $lst->get_by_verb(test_verbs::verb_ui(), $msg);
        $t->assert($test_name, $named, [triple_list::STEP_BY_VERB, triple_list::STEP_BY_VERB]);
        // negative: without a verb nothing is selected, so no loop runs
        $test_name = '... but without a verb nothing is named';
        $named = [];
        $ui_sys->on_step = $collect;
        $lst->get_by_verb(null, $msg);
        $t->assert($test_name, $named, []);
        $t->attach_progress();
        $msg->reset();
    }

}