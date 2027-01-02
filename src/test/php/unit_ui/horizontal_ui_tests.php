<?php

/*

    test/unit/horizontal_ui_tests.php - testing of the user interface functions that all main classes have
    ---------------------------------

    to tests all user interface objects including these tests
    - url add: if the url can reproduce the filled backend object

    additional tests for sandbox objects
    -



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

use Zukunft\ZukunftCom\main\php\cfg\component\component_link;
use Zukunft\ZukunftCom\main\php\cfg\const\paths;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\const\paths as html_paths;
use Zukunft\ZukunftCom\test\php\const\paths as test_paths;

include_once paths::MODEL_CONST . 'def.php';
include_once paths::MODEL_FORMULA . 'formula.php';
include_once paths::MODEL_RESULT . 'result.php';
include_once paths::MODEL_VERB . 'verb.php';
include_once paths::SHARED . 'library.php';
include_once html_paths::HTML . 'button.php';
include_once test_paths::CREATE . 'test_admin_dashboard.php';
include_once test_paths::CREATE . 'test_mappers.php';
include_once test_paths::UTILS . 'test_cleanup.php';

use Zukunft\ZukunftCom\main\php\cfg\component\component;
use Zukunft\ZukunftCom\main\php\cfg\const\def;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_link;
use Zukunft\ZukunftCom\main\php\cfg\group\group;
use Zukunft\ZukunftCom\main\php\cfg\result\result;
use Zukunft\ZukunftCom\main\php\cfg\ref\ref;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb;
use Zukunft\ZukunftCom\main\php\cfg\word\triple;
use Zukunft\ZukunftCom\main\php\web\frontend;
use Zukunft\ZukunftCom\main\php\web\component\component_exe;
use Zukunft\ZukunftCom\main\php\web\helper\data_object;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\html\button;
use Zukunft\ZukunftCom\main\php\web\helper\url_mapper;
use Zukunft\ZukunftCom\main\php\cfg\view\term_view;
use Zukunft\ZukunftCom\main\php\cfg\view\view_relation;
use Zukunft\ZukunftCom\main\php\web\user\user_message as user_message_ui;
use Zukunft\ZukunftCom\main\php\web\sandbox\db_object as db_object_ui;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\helper\MapObject;
use Zukunft\ZukunftCom\main\php\shared\types\api_type_list;
use Zukunft\ZukunftCom\main\php\shared\types\component_types;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;
use Zukunft\ZukunftCom\test\php\create\test_admin_dashboard;
use Zukunft\ZukunftCom\test\php\create\test_phrases;
use Zukunft\ZukunftCom\test\php\create\test_values;
use Zukunft\ZukunftCom\test\php\create\test_mappers;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;
use DateTime;

class horizontal_ui_tests
{
    function run(test_cleanup $t, frontend $ui): void
    {

        // init
        $lib = new library();
        $map = new MapObject();
        $t_map = new test_mappers($t);
        $usr_msg_ui = new user_message_ui();
        $msg = new user_message($t->usr1);
        $msg_ui = $map->convertMsgToUi($msg);
        $url_test = new test_mappers($t);
        $url_map = new url_mapper();

        $base_url = THIS_URL;
        $url_arr = [url_var::MASK => views::WORD_ID, url_var::ID => word_names::ZH_ID];

        // start the test section (ts)
        $ts = 'unit ui horizontal ';
        $t->header($ts);

        $t->subheader($ts . 'button');
        foreach (def::MAIN_CLASSES as $class) {
            $ui_obj = $t_map->class_to_ui_object($class);
            $test_name = 'add ' . $lib->class_to_name($class) . ' html code';
            if ($class != result::class) {
                // it should not be possible to add result via an ui button
                $t->assert_text_contains($test_name, $ui_obj->btn_add($url_arr, $base_url), button::IMG_ADD_FA);
            }
            $test_name = 'edit ' . $lib->class_to_name($class) . ' html code';
            $t->assert_text_contains($test_name, $ui_obj->btn_edit($url_arr, $base_url), button::IMG_EDIT_FA);
            $test_name = 'del ' . $lib->class_to_name($class) . ' html code';
            $t->assert_text_contains($test_name, $ui_obj->btn_del($url_arr, $base_url), button::IMG_DEL_FA);
        }

        $t->subheader($ts . 'url');
        foreach (def::MAIN_CLASSES as $class) {
            $test_name = 'add url of ' . $lib->class_to_name($class) . ' can reproduce the same backend object';
            $url = $url_test->test_url($t_map->class_to_url_add($class, 1));
            $url_part = parse_url($url);
            parse_str($url_part["query"], $url_array);
            $url_array = $url_map->url_to_standard($url_array, $usr_msg_ui);
            $ui_obj = $t_map->class_to_ui_object($class);
            $filled_obj = $t_map->class_to_filled_object($class);
            $ui_obj->url_mapper($url_array, $usr_msg_ui);
            $api_msg = $ui_obj->api_array([], $msg_ui);
            $refilled_obj = clone $filled_obj;
            $refilled_obj->reset(true);
            $refilled_obj->api_mapper($api_msg, $msg);
            // fill the id that is not set by the add url
            $refilled_obj->id = $filled_obj->id();
            // fill the exclude field that is set by the crud action
            if ($filled_obj::class != verb::class) {
                if ($filled_obj->is_excluded()) {
                    $refilled_obj->excluded = $filled_obj->excluded;
                }
            }
            // fill the code id field that should not be set via url
            if (in_array($filled_obj::class, def::CODE_ID_CLASSES)) {
                $refilled_obj->set_code_id($filled_obj->get_code_id(), new user_message($t->usr_system));
            }
            // fill the unidirectional fields for test
            // TODO Prio 1 remove exception
            if ($filled_obj::class != user::class
                and $filled_obj::class != ref::class
                and $filled_obj::class != group::class
                and $filled_obj::class != value::class
                and $filled_obj::class != formula_link::class
                and $filled_obj::class != result::class
                and $filled_obj::class != view_relation::class
                and $filled_obj::class != component_link::class
                and $filled_obj::class != term_view::class) {
                $refilled_obj->usage = $filled_obj->usage;
            }
            // the impact is a system calculated value that the frontend api json never carries
            // (see e.g. the word api_array), so it is backfilled like the usage;
            // only a null is filled so the diff still catches a wrongly mapped real value
            if (property_exists($refilled_obj, 'impact') and property_exists($filled_obj, 'impact')) {
                if ($refilled_obj->impact === null) {
                    $refilled_obj->impact = $filled_obj->impact;
                }
            }
            // TODO Prio 1 remove exception
            if ($filled_obj::class == triple::class) {
                $refilled_obj->name_given = $filled_obj->name_given;
            }
            // the reference text of a formula is converted from the expression by the backend and no form transports
            // it, so it is backfilled like the impact; only a null is filled so the diff still catches a wrong value
            if ($filled_obj::class == formula::class and $refilled_obj->ref_text === null) {
                $refilled_obj->ref_text = $filled_obj->ref_text;
            }
            // TODO Prio 1 remove exception
            if ($filled_obj::class == component::class and $refilled_obj::class == component::class) {
                $refilled_obj->ui_msg_code_id = $filled_obj->ui_msg_code_id;
                $refilled_obj->ui_msg_code_id_vars = $filled_obj->ui_msg_code_id_vars;
                $refilled_obj->ui_msg_code_id_exception = $filled_obj->ui_msg_code_id_exception;
            }
            // TODO Prio 1 remove exception
            // fill the user fields that no user form transports, because e.g. the ip address
            // comes from the request and the login times from the login process
            if ($filled_obj::class == user::class and $refilled_obj::class == user::class) {
                $refilled_obj->ip_addr = $filled_obj->ip_addr;
                $refilled_obj->last_login = $filled_obj->last_login;
                $refilled_obj->last_logoff = $filled_obj->last_logoff;
                $refilled_obj->right_level = $filled_obj->right_level;
                // the profile, the type and the status are set by the verification and admin processes, not by
                // a form, and api_mapper keeps a missing field null instead of fabricating the
                // default (see docs/llm/constants.md), so the refilled user cannot know them;
                // only a null is filled so the diff still catches a wrongly mapped real value
                if ($refilled_obj->profile_id === null) {
                    $refilled_obj->profile_id = $filled_obj->profile_id;
                }
                if ($refilled_obj->type_id === null) {
                    $refilled_obj->type_id = $filled_obj->type_id;
                }
                if ($refilled_obj->status_id === null) {
                    $refilled_obj->status_id = $filled_obj->status_id;
                }
                // the sandbox usage checkbox is only part of the admin user edit mask
                $refilled_obj->uses_sandbox = $filled_obj->uses_sandbox;
                $refilled_obj->created = $filled_obj->created;
                $refilled_obj->description = $filled_obj->description;
                $refilled_obj->trm = $filled_obj->trm;
                $refilled_obj->msk = $filled_obj->msk;
                $refilled_obj->src = $filled_obj->src;
            }
            // check the diff
            $diff = $filled_obj->diff_msg($refilled_obj);
            if (!$diff->is_ok()) {
                log_err($diff->all_message_text());
            }
            $t->assert_true($test_name, $diff->is_ok());
        }

        $t->subheader($ts . 'map');
        // the frontend builds the component_exe renderer for the component masks (see
        // frontend::view_id_to_dbo_ui), so a confirmed add converts that subclass, which must
        // reach the backend component and not the base object whose save has no name field
        $map = new MapObject();
        $test_name = 'a component_exe converts to the backend component';
        $db_obj = $map->dbObject(new component_exe(), $t->usr1);
        $t->assert($test_name, $db_obj::class, component::class);
        $test_name = 'an unrelated frontend object is not caught by the component branch';
        $db_obj = $map->dbObject($t_map->class_to_ui_object(user::class), $t->usr1);
        $t->assert($test_name, $db_obj::class, user::class);
        // a confirmed link add converts the frontend link, which must reach its backend link and
        // not the base object, whose save reports the not overwritten check function
        foreach ([formula_link::class, component_link::class, term_view::class] as $class) {
            $ui_obj = $t_map->class_to_ui_object($class);
            $test_name = 'the frontend ' . $class . ' converts to its backend class';
            $db_obj = $map->dbObject($ui_obj, $t->usr1);
            $t->assert($test_name, $db_obj::class, $class);
            $test_name = 'the backend ' . $class . ' converts back to its frontend class';
            $t->assert($test_name, $map->uiObject($db_obj)::class, $ui_obj::class);
        }

        $test_name = 'a backend class without a frontend class converts to the base object';
        $grp = $t_map->class_to_object(group::class, $t->usr1);
        $grp_ui = $map->uiObject($grp);
        $t->assert($test_name, $grp_ui::class, db_object_ui::class);

        $t->subheader($ts . 'component types');
        $html = new html_base();
        $test_page = $html->text_h1('Component display test');
        // this catalog page stacks one form part per component type; count the parts up so
        // each part's field names/ids stay unique (production passes no counter -> name="k")
        $test_form_unique_id = 1;
        // the spreadsheet component shows the global problems as a table, which the frontend
        // fills from the api; the catalog has no api, so that one type gets its cache from the
        // factories, and only that type, so the parts of the other types stay unchanged
        $t_phr = new test_phrases($t);
        $t_val = new test_values($t);
        $dto_start = new data_object();
        $dto_start->online = false;
        $dto_start->typ_lst_cache = $ui->dto->typ_lst_cache;
        $dto_start->msk_lst = $ui->dto->msk_lst;
        $dto_start->cfg = $ui->dto->cfg;
        $dto_start->add_phrases($t_phr->list_global_problems_ui(), $msg_ui);
        $dto_start->val_lst = $t_val->value_list_solution_prio_ui();
        // the triple list of the table editor lists the column tiers, which it also loads from the api
        $dto_tiers = clone $dto_start;
        $dto_tiers->phr_lst = $t_phr->list_column_tiers_ui();
        foreach ($ui->dto->typ_lst_cache->cmp_typ->lst() as $typ) {
            $test_page .= '<br><br>' . $html->dsp_text_h2($typ->name . ' (' . $typ->code_id . ')') . '<br><br><br>';
            $obj = $t_map->component_type_to_object($typ);
            if ($obj !== null) {
                $ui_obj = $t_map->class_to_ui_object($obj::class);
                $ui_obj->api_mapper($obj->api_json_array([], $msg), $msg_ui);
                $cmp = new component_exe();
                $cmp->set_type_id($typ->id(), new user_message($t->usr1));
                $cmp->code_id = $typ->code_id;
                // a valid, unique form name per part (no spaces) so the field 'form=' and the
                // form id stay valid and unique on this multi-part catalog page
                $form_name = 'component_type_test_' . $test_form_unique_id;
                // render in test mode so that no component triggers a backend call
                // TODO Prio 2 review and move the calls to the backend 'outside'
                $cmp_dto = $ui->dto;
                if ($typ->code_id == component_types::CALC_SHEET) {
                    $cmp_dto = $dto_start;
                } elseif ($typ->code_id == component_types::SYSTEM_ADMIN_SUBTITLE) {
                    // the admin subtitle shows the creation time, so the snapshot uses a fixed one
                    $cmp_dto = clone $ui->dto;
                    $cmp_dto->snap_time = new DateTime(test_admin_dashboard::SNAP_TIME);
                } elseif ($typ->code_id == component_types::TRIPLE_LIST) {
                    $cmp_dto = $dto_tiers;
                    $cmp->col_phrase = $dto_tiers->phr_lst->get_by_name(triple_names::SYSTEM_COLUMN, $msg_ui)->id();
                }
                $part = $cmp->dsp_entries($ui_obj, $msg_ui, $form_name, views::WORD_EDIT_ID, $cmp_dto,
                    null, '', true, [], $test_form_unique_id);
                // wrap a field part that references its form by id so the reference resolves
                if (str_contains($part, ' form="') and !str_contains($part, '<form')) {
                    $part = $html->form_start($form_name) . $part . $html->form_end();
                }
                // some component types render only layout scaffolding (a lone <div>/<form> open
                // or close that a sibling type balances on a real page); standalone here they
                // would leave a tag unclosed, so balance them to keep the catalog valid html
                $part = $this->balance_tags($part);
                $test_page .= $part;
                $test_form_unique_id++;
            } else {
                $test_page .= 'no object mapped for type ' .  $typ->name;
            }
        }
        $t->html_page_test($test_page, 'all component types', 'all_component_types', $msg_ui);
    }

    /**
     * balance the div and form tags of one catalog part so it is valid standalone html;
     * a layout-scaffolding component type renders only a lone open or close tag that a
     * sibling type balances on a real page, but in this catalog each part stands on its own
     * @param string $html the rendered catalog part
     * @return string the part with any unclosed div/form closed and any lone close opened
     */
    private function balance_tags(string $html): string
    {
        foreach (['div', 'form'] as $tag) {
            $open = substr_count($html, '<' . $tag);
            $close = substr_count($html, '</' . $tag . '>');
            if ($open > $close) {
                $html .= str_repeat('</' . $tag . '>', $open - $close);
            } elseif ($close > $open) {
                $html = str_repeat('<' . $tag . '>', $close - $open) . $html;
            }
        }
        return $html;
    }

}