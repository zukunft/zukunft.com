<?php

/*

    model/view/view_sys_list.php - list of predefined system views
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

    Copyright (c) 1995-2023 zukunft.com AG, Zurich
    Heang Lor <heang@zukunft.com>

    http://zukunft.com

*/

namespace Zukunft\ZukunftCom\main\php\cfg\view;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;

include_once paths::MODEL_COMPONENT . 'component_link_list.php';
include_once paths::MODEL_HELPER . 'type_list.php';
include_once paths::DB . 'sql.php';
include_once paths::DB . 'sql_creator.php';
include_once paths::DB . 'sql_db.php';
include_once paths::DB . 'sql_par.php';
include_once paths::DB . 'sql_par_type.php';
include_once paths::MODEL_USER . 'user.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::MODEL_VIEW . 'view.php';
include_once paths::MODEL_VIEW . 'view_list.php';
include_once paths::MODEL_VIEW . 'view_relation_list.php';
include_once paths::SHARED_CONST . 'views.php';
include_once paths::SHARED_CONST_FIELDS . 'fields.php';
include_once paths::SHARED_CONST_FIELDS . 'view_fields.php';
include_once paths::SHARED_TYPES . 'view_relation_types.php';
include_once paths::SHARED . 'url_var.php';

use Zukunft\ZukunftCom\main\php\cfg\component\component_link_list;
use Zukunft\ZukunftCom\main\php\cfg\db\sql;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par_type;
use Zukunft\ZukunftCom\main\php\cfg\helper\type_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\const\views as view_shared;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\view_fields;
use Zukunft\ZukunftCom\main\php\shared\types\view_relation_types;
use Zukunft\ZukunftCom\main\php\shared\url_var;

class view_sys_list extends type_list
{

    public user $usr;   // the user object of the person for whom the verb list is loaded, so to say the viewer

    function __construct(user $usr)
    {
        parent::__construct();
        $this->set_user($usr);
    }


    /*
     * set and get
     */

    /**
     * set the user of the phrase list
     *
     * @param user $usr the person who wants to access the phrases
     * @return void
     */
    function set_user(user $usr): void
    {
        $this->usr = $usr;
    }

    /**
     * @return user the person who wants to see the phrases
     */
    function get_user(): user
    {
        return $this->usr;
    }


    /*
     * load
     */

    /**
     * force to reload the list of views from the database that have a used code id
     * @param sql_db $db_con the database connection that can be either the real database connection or a simulation used for testing
     * @param user_message $msg to collect the load warnings for the user
     * @param string $class the database name in this case view just for compatibility reasons
     * @return array the list of views used by the system
     */
    protected function load_list(sql_db $db_con, user_message $msg, string $class): array
    {
        $this->reset();
        $sc = $db_con->sql_creator();
        $qp = $this->load_sql_list($sc);
        $db_lst = $db_con->get($qp, $msg, 'system view list');
        $msk_lst = [];
        if ($db_lst != null) {
            foreach ($db_lst as $db_row) {
                $msk = new view($this->usr);
                $row_msg = new user_message($msg->usr); // a buffer per row, merged below, see docs/llm/dependent-errors.md
                if ($msk->row_mapper_sandbox($db_row, $row_msg)) {
                    $msk_lst[] = $msk;
                }
                $msg->merge($row_msg);
            }
        }
        // the component links and the components of all system views are loaded with one query each
        // instead of two queries per view and then split into the list of each view
        $all_lnk = new component_link_list($this->usr);
        $ids = array_map(fn(view $msk) => $msk->id(), $msk_lst);
        if ($ids != [] and $all_lnk->load_by_view_ids($ids, $msg, $db_con)) {
            $all_lnk->load_components($msg, $db_con);
        }
        // the same for the view relations, which name e.g. the editor of a view
        $all_mrl = new view_relation_list($this->usr);
        if ($ids != []) {
            $all_mrl->load_by_parent_ids($ids, $msg, $db_con);
        }
        $links_by_view = $this->links_by_view_id($all_lnk);
        $editors_by_view = $this->editor_ids_by_view($all_mrl);
        foreach ($msk_lst as $msk) {
            $msk->cmp_lnk_lst = $links_by_view[$msk->id()] ?? new component_link_list($this->usr);
            $msk->editor_id = $editors_by_view[$msk->id()] ?? null;
            $this->add($msk);
        }
        // the time of this message is the component load of all system views
        log_debug('components of ' . count($this->lst()) . ' system views loaded', url_var::DEBUG_LEVEL_DB_READ);
        return $this->lst();
    }

    /**
     * set the SQL query parameters to load a list of views from the database that have a used code id
     * @param sql_creator $sc with the target db_type set
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_list(sql_creator $sc): sql_par
    {
        $this->reset();
        $msk_lst = new view_list($this->usr);
        $qp = $msk_lst->load_sql($sc, 'sys_views');
        $sc->set_name($qp->name);
        $msk = new view($this->get_user());
        $sc->set_id_field($msk->id_field());
        $sc->add_where(fields::FLD_CODE_ID, '', sql_par_type::NOT_NULL);
        $sc->set_order(view_fields::FLD_ID);
        $qp->sql = $sc->sql();
        $qp->par = $sc->get_par();
        return $qp;
    }

    /**
     * read only the code ids of the system views, i.e. without the components that load_list adds to each view
     * @param sql_db $db_con the open database connection
     * @param user_message $msg to report a problem of the load
     * @return array the code id of each system view by its database id
     */
    function load_code_ids(sql_db $db_con, user_message $msg): array
    {
        $qp = $this->load_sql_code_ids($db_con->sql_creator());
        $db_rows = $db_con->get($qp, $msg, 'system view code ids');
        return array_column($db_rows === false ? [] : $db_rows, fields::FLD_CODE_ID, view_fields::FLD_ID);
    }

    /**
     * set the SQL query parameters to load only the id and the code id of the system views,
     * which are the only fields of a view that the cache user of the database can read
     * @param sql_creator $sc with the target db_type set
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_code_ids(sql_creator $sc): sql_par
    {
        $sc->set_class(view::class);
        $qp = new sql_par(self::class);
        $qp->name .= 'code_ids';
        $sc->set_name($qp->name);
        $sc->set_fields([view_fields::FLD_ID, fields::FLD_CODE_ID]);
        $sc->add_where(fields::FLD_CODE_ID, '', sql_par_type::NOT_NULL);
        $sc->set_order(view_fields::FLD_ID);
        // the view name would be added with the id
        $qp->sql = $sc->sql(has_id: false);
        $qp->par = $sc->get_par();
        return $qp;
    }

    /**
     * overwrite the general user sys list load function to keep the link to the table sys capsuled
     * @param sql_db $db_con the database connection that can be either the real database connection or a simulation used for testing
     * @return bool true if a load was successful
     */
    function load(sql_db $db_con, user_message $msg, string $class = view::class): bool
    {
        $result = false;
        $this->set_lst($this->load_list($db_con, $msg, $class));
        if ($this->count() > 0) {
            $result = true;
        }
        return $result;
    }

    /**
     * adding the system views used for unit tests to the dummy list
     */
    function load_dummy(): void
    {
        parent::load_dummy();
        $msk = new view($this->usr);
        $msk->id = 2;
        $msk->set_name(view_shared::WORD_NAME);
        $msk->set_code_id_db(view_shared::WORD);
        $this->add($msk);
    }

    /**
     * group the loaded component links by their view id in one pass
     * @param component_link_list $all_lnk all component links of the system views
     * @return array<int, component_link_list> component links keyed by view id
     */
    private function links_by_view_id(component_link_list $all_lnk): array
    {
        $result = [];
        foreach ($all_lnk->lst() as $lnk) {
            $view_id = $lnk->get_view()?->id();
            if ($view_id !== null) {
                if (!array_key_exists($view_id, $result)) {
                    $result[$view_id] = new component_link_list($this->usr);
                }
                $result[$view_id]->add_obj($lnk);
            }
        }
        return $result;
    }

    /**
     * map each parent view id to the editor view id of its lowest-id editor relation in one pass
     * @param view_relation_list $all_mrl all view relations of the system views
     * @return array<int, ?int> editor view id keyed by parent view id
     */
    private function editor_ids_by_view(view_relation_list $all_mrl): array
    {
        $result = [];
        $mrl_ids = [];
        foreach ($all_mrl->lst() as $mrl) {
            $prt_id = $mrl->parent()?->id();
            $is_editor = ($prt_id !== null
                and $mrl->get_predicate_code_id() == view_relation_types::EDITOR);
            if ($is_editor and (!array_key_exists($prt_id, $mrl_ids) or $mrl->id() < $mrl_ids[$prt_id])) {
                $mrl_ids[$prt_id] = $mrl->id();
                $result[$prt_id] = $mrl->child()?->id();
            }
        }
        return $result;
    }

    /**
     * return the database id of the default view sys
     */
    function default_id(): int
    {
        return parent::id(view_shared::WORD);
    }

}

