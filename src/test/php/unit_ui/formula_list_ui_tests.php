<?php

/*

    test/unit/html/formula_list.php - testing of the html frontend functions for formula lists
    -------------------------------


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
use Zukunft\ZukunftCom\main\php\web\const\paths as html_paths;

include_once html_paths::FORMULA . 'formula_list.php';
include_once paths::SHARED_ENUM . 'messages.php';

use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\formula\formula_list as formula_list_ui;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\test\php\const\formula_names;
use Zukunft\ZukunftCom\test\php\create\test_formulas;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;

class formula_list_ui_tests
{
    function run(test_cleanup $t): void
    {

        $html = new html_base();
        $t_frm = new test_formulas($t);
        $msg = new user_message();

        // start the test section (ts)
        $ts = 'unit ui html formula list ';
        $t->header($ts);

        // test the formula list display functions
        $form = 'formula_list_ui_test';
        $lst = new formula_list_ui($t_frm->formula_list_short()->api_json());
        $test_page = $html->text_h2('formula list display test');
        $test_page .= 'formula list with tooltip: ' . $lst->name_tip() . '<br>';
        $test_page .= 'formula list with link: ' . $lst->name_link() . '<br>';

        $from_rows = '<br>' . $html->text_h2('Selector tests');
        $from_rows .= $lst->selector($form, 0, url_var::FORMULA, msg_id::FORM_SELECT_FORMULA) . '<br>';
        $test_page .= $html->form($form, $from_rows);

        $t->html_page_test($test_page, 'formula_list', 'formula_list', $msg);

        $t->subheader($ts . 'api mapper');
        $test_name = 'the api mapper adds every formula of the api json';
        $lst = new formula_list_ui();
        $lst->api_mapper(json_decode($t_frm->formula_list_short()->api_json(), true));
        $t->assert($test_name, $lst->count(), $t_frm->formula_list_short()->count());
        $test_name = 'the api mapper reports a formula without id';
        $lst = new formula_list_ui();
        $api_json = [[json_fields::NAME => formula_names::SCALE_TO_SEC]];
        $t->assert_false($test_name, $lst->api_mapper($api_json)->is_ok());

        $t->subheader($ts . 'load by ids');
        $msg->reset();
        $test_name = 'a load without ids keeps the formulas of the list';
        $lst = new formula_list_ui($t_frm->formula_list_short()->api_json());
        $t->assert_true($test_name, $lst->load_by_ids([], $msg));
        $test_name = '... and loads nothing into an empty list';
        $lst = new formula_list_ui();
        $t->assert_false($test_name, $lst->load_by_ids([], $msg));
        $test_name = '... without a message, because the api is not called';
        $t->assert_true($test_name, $msg->is_ok());

        $t->subheader($ts . 'order');
        // the name of the later formula starts with a capital letter, so by name it would be the first
        $test_name = 'a base formula is shown before a similar formula that a user has added later';
        $base = [json_fields::ID => 1, json_fields::NAME => formula_names::SCALE_TO_SEC];
        $added = [json_fields::ID => 2, json_fields::NAME => ucfirst(formula_names::SCALE_TO_SEC)];
        $lst = new formula_list_ui();
        $lst->api_mapper([$added, $base]);
        $lst->sort_by_impact();
        $t->assert($test_name, $lst->ids(), [$base[json_fields::ID], $added[json_fields::ID]]);
        // negative: the id is used only for the same impact
        $test_name = '... but not before a formula with a higher impact';
        $added[json_fields::IMPACT] = 1;
        $lst = new formula_list_ui();
        $lst->api_mapper([$base, $added]);
        $lst->sort_by_impact();
        $t->assert($test_name, $lst->ids(), [$added[json_fields::ID], $base[json_fields::ID]]);
    }

}