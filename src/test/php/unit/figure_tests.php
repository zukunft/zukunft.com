<?php

/*

    test/unit/figure.php - unit testing of the figure functions
    --------------------
  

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

use DateTime;
use Zukunft\ZukunftCom\main\php\cfg\const\paths;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\formula\figure;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\const\groups;
use Zukunft\ZukunftCom\main\php\shared\const\results;
use Zukunft\ZukunftCom\main\php\shared\const\values;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\types\api_types;
use Zukunft\ZukunftCom\main\php\shared\types\share_types;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\const\paths as html_paths;
use Zukunft\ZukunftCom\main\php\web\figure\figure as figure_ui;
use Zukunft\ZukunftCom\main\php\web\user\user_message as user_message_ui;
use Zukunft\ZukunftCom\test\php\create\test_const;
use Zukunft\ZukunftCom\test\php\create\test_figures;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;
use Zukunft\ZukunftCom\test\php\utils\test_lib;

include_once html_paths::FIGURE . 'figure.php';
include_once paths::SHARED_CONST . 'groups.php';
include_once paths::SHARED_CONST . 'views.php';
include_once paths::SHARED . 'json_fields.php';
include_once paths::SHARED . 'url_var.php';

class figure_tests
{
    function run(test_cleanup $t): void
    {

        // init
        $msg = new user_message();
        $msg_ui = new user_message_ui();
        $tl = new test_lib();
        $t_fig = new test_figures($t);

        // start the test section (ts)
        $ts = 'unit figure ';
        $t->header($ts);

        $t->subheader($ts . 'sql statement');

        $t->subheader($ts . 'standard');

        // a number without a row of its user gives a standard result (result::save)
        $test_name = 'a value without a row of the user is the standard number';
        $std_fig = $t_fig->figure_value($msg);
        $std_is_std = $std_fig->is_std();
        $t->assert_true($test_name, $std_is_std);
        // negative: a value of the user gives a result of the user
        $test_name = '... but not a value of the user';
        $usr_fig = $t_fig->figure_value($msg);
        $usr_fig->obj()->usr_cfg_id = $t->usr1->id();
        $usr_is_std = $usr_fig->is_std();
        $t->assert_false($test_name, $usr_is_std);


        $t->subheader($ts . 'set and get');

        $fig = $t_fig->figure_value($msg);
        $t->assert('figure value id', $fig->id(), values::PI_SYMBOL_ID);
        $t->assert('figure value obj id', $fig->obj_id(), values::PI_SYMBOL_ID);
        $t->assert('figure value number', $fig->number(), values::PI_SHORT);
        $fig = $t_fig->figure_result();
        $t->assert('figure result id', $fig->id(), -1);
        $t->assert('figure result obj id', $fig->obj_id(), 1);
        $t->assert('figure result number', $fig->number(), results::TV_INT);

        $fig = $t_fig->figure_value($msg);
        $t->assert('figure value symbol', $fig->get_symbol(), "");
        $fig = $t_fig->figure_result();
        // TODO Prio 2 review
        //$t->assert('figure result symbol', $fig->get_symbol(), "{f1}");


        $t->subheader($ts . 'read access (share)');
        // a figure must not disclose the underlying value/result if it is not readable by the user
        // (idor); figure::is_readable_by delegates to the value/result share scope
        global $sys;
        $private_id = $sys->typ_lst->shr_typ->id(share_types::PRIVATE);
        $fig = $t_fig->figure_value($msg);
        $fig->obj()->set_owner_id($t->usr1->id);
        $fig->obj()->set_share_id($private_id);
        $t->assert_true('the owner may read a private value figure', $fig->is_readable_by($t->usr1));
        $t->assert_false('another user may not read a private value figure', $fig->is_readable_by($t->usr2));
        $t->assert_true('an admin may read a private value figure', $fig->is_readable_by($t->usr_admin));

        $t->subheader($ts . 'api');

        $fig = $t_fig->figure_value($msg);
        $t->assert_api($fig, 'figure_value_without_phrases');
        $t->assert_api($fig, 'figure_value_with_phrases', [api_types::INCL_PHRASES]);

        $fig = $t_fig->figure_result();
        $t->assert_api($fig, 'figure_result_without_phrases');
        $t->assert_api($fig, 'figure_result_with_phrases', [api_types::INCL_PHRASES]);

        $t->subheader($ts . 'api mapper');
        // a positive id is the id of a value
        $test_name = 'the api json of a value figure is mapped to the value';
        $fig = new figure($t->usr1);
        $fig->api_mapper($t_fig->figure_value($msg)->api_json_array([], $msg), $msg);
        $t->assert($test_name, $fig->obj_id(), values::PI_SYMBOL_ID);
        $msg->reset();
        $test_name = 'a value figure with a text as the number is refused';
        $fig_json = $t_fig->figure_value($msg)->api_json_array([], $msg);
        $fig_json[json_fields::NUMBER] = values::TEXT;
        $fig = new figure($t->usr1);
        $t->assert_false($test_name, $fig->api_mapper($fig_json, $msg));
        $msg->reset();

        $t->subheader($ts . 'debug id');

        // the debug id shows when the number of the figure has been updated
        $test_name = 'debug id with the last update';
        $upd = new DateTime(test_const::DUMMY_DATETIME);
        $upd_txt = $upd->format(sql_db::DATE_FORMAT);
        $fig = $t_fig->figure_value($msg);
        $dsp = $fig->dsp_id();
        $t->assert_text_contains($test_name, $dsp, $upd_txt);
        $msg->reset();

        // negative: a figure without last update shows no update time
        $test_name = 'debug id without the last update';
        $fig = $t_fig->figure_value($msg);
        $fig->obj()->set_last_update(null);
        $dsp = $fig->dsp_id();
        $t->assert_text_not_contains($test_name, $dsp, $upd_txt);
        $msg->reset();


        $t->subheader($ts . 'html frontend');

        $fig = $t_fig->figure_value($msg);
        $t->assert_api_to_ui($fig, new figure_ui());
        $fig = $t_fig->figure_result();
        $t->assert_api_to_ui($fig, new figure_ui());

        // the name given to the group of a value is sent back as the name like the backend sends it
        $test_name = 'the figure of a value with a named group sends the given name';
        $fig_ui = $tl->ui_obj($t_fig->figure_value($msg), new figure_ui());
        $fig_json = $fig_ui->api_array([], $msg_ui);
        $t->assert($test_name, $fig_json[json_fields::NAME] ?? '', groups::TN_READ);
        $test_name = '... and no phrases, because the group of the api fixture carries none';
        $t->assert_key_not_exists($test_name, json_fields::PHRASES, $fig_json);
        $test_name = 'the figure of a value sends the description of the group like the value';
        $fig_ui->obj->grp->set_description(groups::TN_READ_COM);
        $t->assert($test_name, $fig_ui->api_array([], $msg_ui)[json_fields::DESCRIPTION] ?? '', groups::TN_READ_COM);
        $test_name = 'the figure of a result without a given name sends no name';
        $fig_ui = $tl->ui_obj($t_fig->figure_result(), new figure_ui());
        $fig_arr = $fig_ui->api_array([], $msg_ui);
        $t->assert_key_not_exists($test_name, json_fields::NAME, $fig_arr);

        $fig = $t_fig->figure_value($msg);
        $dsp = $tl->ui_obj($fig, new figure_ui());
        $html_link = $dsp->display_linked($msg_ui);
        $t->assert_text_contains('the figure of a value links to the value edit view', $html_link, url_var::MASK . '=' . views::VALUE_EDIT_ID);
        // negative: a result figure opens the result edit view and not the value edit view
        $res_link = $tl->ui_obj($t_fig->figure_result(), new figure_ui())->display_linked($msg_ui);
        $t->assert_text_contains('... and the figure of a result to the result edit view', $res_link, url_var::MASK . '=' . views::RESULT_EDIT_ID);

    }

}