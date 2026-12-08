<?php

/*

    model/view/view_list.php - list of predefined system views
    ------------------------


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

include_once paths::MODEL_SANDBOX . 'sandbox_list_named.php';
include_once paths::DB . 'sql_creator.php';
include_once paths::DB . 'sql_db.php';
include_once paths::DB . 'sql_par.php';
include_once paths::DB . 'sql_par_type.php';
include_once paths::MODEL_COMPONENT . 'component.php';
include_once paths::MODEL_COMPONENT . 'component_link.php';
include_once paths::MODEL_HELPER . 'combine_named.php';
include_once paths::MODEL_HELPER . 'data_object.php';
include_once paths::MODEL_HELPER . 'type_list.php';
include_once paths::MODEL_IMPORT . 'import.php';
include_once paths::MODEL_SANDBOX . 'sandbox_link_named.php';
include_once paths::MODEL_SANDBOX . 'sandbox_named.php';
include_once paths::MODEL_USER . 'user.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::MODEL_VIEW . 'view.php';
include_once paths::MODEL_VIEW . 'view_db.php';
include_once paths::SHARED_CONST_FIELDS . 'view_fields.php';
include_once paths::MODEL_VIEW . 'view_type.php';
include_once paths::SHARED_CONST . 'words.php';

use Zukunft\ZukunftCom\main\php\cfg\component\component;
use Zukunft\ZukunftCom\main\php\cfg\component\component_link;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par_type;
use Zukunft\ZukunftCom\main\php\cfg\helper\combine_named;
use Zukunft\ZukunftCom\main\php\cfg\helper\data_object;
use Zukunft\ZukunftCom\main\php\cfg\helper\type_list;
use Zukunft\ZukunftCom\main\php\cfg\import\import;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_link_named;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_list_named;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_named;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\const\fields\view_fields;
use Zukunft\ZukunftCom\main\php\shared\const\words;

class view_list extends sandbox_list_named
{

    public user $usr;   // the user object of the person for whom the verb list is loaded, so to say the viewer

    /*
     * construct and map
     */

    /**
     * fill the view list based on a database records
     * actually just add the single view object to the parent function
     * TODO Prio 2 check that a similar function is used for all lists
     *
     * @param array $db_rows is an array of an array with the database values
     * @param user_message $msg to enrich with problems and suggested solutions
     * @param bool $load_all force to include also the excluded phrases e.g. for admins
     * @return bool true if at least one formula link has been added
     */
    protected function rows_mapper(array $db_rows, user_message $msg, bool $load_all = false): bool
    {
        return parent::rows_mapper_obj(new view($this->get_user()), $db_rows, $msg, $load_all);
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
     * add system view filter to
     * the SQL statement to load only the view id and name
     *
     * @param sql_creator $sc with the target db_type set
     * @param sandbox_named|sandbox_link_named|combine_named $sbx the single child object
     * @param string $pattern the pattern to filter the views
     * @param int $limit the number of rows to return
     * @param int $offset jump over these number of pages
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_names(
        sql_creator                                    $sc,
        sandbox_named|sandbox_link_named|combine_named $sbx,
        string                                         $pattern = '',
        int                                            $limit = 0,
        int                                            $offset = 0
    ): sql_par
    {
        $qp = $this->load_sql_names_pre($sc, $sbx, $pattern, $limit, $offset);

        $typ_lst = new type_list();
        $sc->add_where(
            view_fields::FLD_TYPE,
            implode(',', $typ_lst->view_id_list(view_type::SYSTEM_TYPES)),
            sql_par_type::CONST_NOT_IN);

        $qp->sql = $sc->sql();
        $qp->par = $sc->get_par();

        return $qp;
    }

    /**
     * set the SQL query parameters to load a list of views by the names
     * TODO Prio 2 use name_field() function to avoid overwrites
     * @param sql_creator $sc with the target db_type set
     * @param array $names a list of strings with the word names
     * @param string $fld the name of the name field
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_by_names(
        sql_creator $sc,
        array       $names,
        string      $fld = view_fields::FLD_NAME
    ): sql_par
    {
        return parent::load_sql_by_names($sc, $names, $fld);
    }

    /**
     * set the SQL query parameters to load a list of views
     * @param sql_creator $sc with the target db_type set
     * @param string $query_name the name extension to make the query name unique
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql(sql_creator $sc, string $query_name = ''): sql_par
    {
        $sc->set_class(view::class);
        $qp = new sql_par(self::class);
        $qp->name .= $query_name;
        $sc->set_name($qp->name); // assign incomplete name to force the usage of the user as a parameter
        // the texts in the language of the request; the caller gives the complete name, because this adds "_lan"
        // at the end, and before the user fields, which create the joins of the language
        $qp->name .= $sc->add_language();
        $sc->set_usr($this->get_user()->id);
        $sc->set_fields(view_db::FLD_NAMES);
        $sc->set_usr_fields(view_db::FLD_NAMES_USR);
        $sc->set_usr_num_fields(view_db::FLD_NAMES_NUM_USR);
        return $qp;
    }

    /**
     * set the SQL query parameters to load a list of views by the component id
     * @param sql_creator $sc with the target db_type set
     * @param int $id the id of the component to which the views should be loaded
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_by_component_id(sql_creator $sc, int $id): sql_par
    {
        $qp = $this->load_sql($sc, 'component_id');
        $sc->set_join_fields(
            component_link::FLD_NAMES,
            component_link::class,
            view_fields::FLD_ID,
            view_fields::FLD_ID);
        $sc->set_order(component_link::FLD_ORDER_NBR, '', sql_db::LNK_TBL);
        $sc->add_where(component::FLD_ID, $id, sql_par_type::INT, sql_db::LNK_TBL);
        $qp->sql = $sc->sql();
        $qp->par = $sc->get_par();

        return $qp;
    }

    /**
     * load a list of view names
     * @param string $pattern the pattern to filter the views
     * @param int $limit the number of rows to return
     * @param int $offset jump over these number of pages
     * @return bool true if at least one view found
     */
    function load_names(string $pattern, user_message $msg, int $limit = 0, int $offset = 0): bool
    {
        return parent::load_sbx_names(new view($this->get_user()), $pattern, $msg, $limit, $offset);
    }

    /**
     * set the SQL query parameters to load a list of views by a name pattern
     * unlike load_sql_names this uses the full field set so the loaded views carry
     * their type, which the frontend needs to filter the views assignable to a word
     * @param sql_creator $sc with the target db_type set
     * @param string $pattern the pattern to filter the views by the name
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_by_pattern(sql_creator $sc, string $pattern = ''): sql_par
    {
        // the complete name before load_sql, which adds the extension of the language at the end
        $query_name = 'pattern';
        if ($pattern != '') {
            $query_name .= '_like';
        }
        $qp = $this->load_sql($sc, $query_name);
        if ($pattern != '') {
            $sc->add_where(view_fields::FLD_NAME, $pattern, sql_par_type::LIKE_R);
        }
        $sc->set_order(view_fields::FLD_NAME);
        $qp->sql = $sc->sql();
        $qp->par = $sc->get_par();

        return $qp;
    }

    /**
     * set the SQL query parameters to load a list of views by the view type
     * @param sql_creator $sc with the target db_type set
     * @param int $type_id the id of the view type e.g. of the views that can show a value
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_by_type(sql_creator $sc, int $type_id): sql_par
    {
        $qp = $this->load_sql($sc, 'type');
        if ($type_id > 0) {
            $sc->add_where(view_fields::FLD_TYPE, $type_id, sql_par_type::INT);
            $sc->set_order(view_fields::FLD_NAME);
            $qp->sql = $sc->sql();
        } else {
            $qp->name = '';
        }
        $qp->par = $sc->get_par();

        return $qp;
    }

    /**
     * set the SQL query parameters to load a list of views by the view ids
     * @param sql_creator $sc with the target db_type set
     * @param array $ids an array of view ids which should be loaded
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_by_ids(sql_creator $sc, array $ids): sql_par
    {
        $qp = $this->load_sql($sc, 'ids');
        if (count($ids) > 0) {
            $sc->add_where(view_fields::FLD_ID, $ids);
            $qp->sql = $sc->sql();
        } else {
            $qp->name = '';
        }
        $qp->par = $sc->get_par();

        return $qp;
    }

    /**
     * load the views that have a component linked from the database selected by id
     * @param int $id the id of the component
     * @return bool true if at least one component has been loaded
     */
    function load_by_component_id(int $id, user_message $msg): bool
    {
        log_debug($id);
        $qp = $this->load_sql_by_component_id($this->sql_creator_in_language($msg), $id);
        return parent::load($qp, $msg);
    }

    /**
     * @param user_message $msg with the language of the request
     * @return sql_creator for the statements that read the views in the language of the request
     */
    private function sql_creator_in_language(user_message $msg): sql_creator
    {
        global $db_con;
        $sc = $db_con->sql_creator();
        $sc->set_language($msg->lan_id);
        return $sc;
    }

    /**
     * load a list of views by a name pattern including the view type
     * @param string $pattern the pattern to filter the views by the name
     * @return bool true if at least one view has been loaded
     */
    function load_by_pattern(string $pattern, user_message $msg): bool
    {
        $qp = $this->load_sql_by_pattern($this->sql_creator_in_language($msg), $pattern);
        return parent::load($qp, $msg);
    }

    /**
     * load the views of one view type e.g. the views that can show a value
     * @param int $type_id the id of the view type
     * @return bool true if at least one view has been loaded
     */
    function load_by_type(int $type_id, user_message $msg): bool
    {
        $qp = $this->load_sql_by_type($this->sql_creator_in_language($msg), $type_id);
        return parent::load($qp, $msg);
    }

    /**
     * load a list of views by the given view ids e.g. to name the changed views of a user
     * @param array $ids an array of view ids which should be loaded
     * @return bool true if at least one view has been loaded
     */
    function load_by_ids(array $ids, user_message $msg): bool
    {
        $qp = $this->load_sql_by_ids($this->sql_creator_in_language($msg), $ids);
        return parent::load($qp, $msg);
    }

    /**
     * add the view of the id e.g. the default view of a phrase to the related views, but only once
     * and only if the view can be loaded, because a list holding an unloaded entry is not empty
     * and would suppress the system default view fallback
     *
     * @param int|null $id the id of the view e.g. the default view of a word, null or 0 if none is set
     * @param user_message $msg to report a problem of the view load
     * @return bool true if the view has been added
     */
    function add_by_id(?int $id, user_message $msg): bool
    {
        $result = false;
        // checked before the load, so that a view already in the list is not read again
        if ($id > 0 and !$this->has_id($id)) {
            $msk = new view($this->get_user());
            $msk->load_by_id($id, $msg);
            if ($msk->id() > 0) {
                $result = $this->add($msk);
            }
        }
        return $result;
    }


    /*
     * im- and export
     */

    /**
     * import a list of views from a JSON array object
     *
     * @param array $json_obj an array with the data of the json object
     * @param user_message $msg to enrich with warnings, problems and solutions
     * @param data_object|null $dto cache of the objects imported until now for the primary references
     * @return bool true if everything was fine
     */
    function import_obj(
        array        $json_obj,
        user_message $msg,
        ?data_object $dto = null
    ): bool
    {
        foreach ($json_obj as $dsp_json) {
            $msk = new view($this->get_user());
            if ($msk->import_obj($dsp_json, $msg, $dto)) {
                $this->add($msk);
            }
        }

        return $msg->is_ok();
    }

    /**
     * take the database term of each term that a view of this list is assigned to only by its name,
     * e.g. after an import, whose mapper takes the terms only from the import
     * @param user_message $msg with the requesting user to report a load problem
     * @return void
     */
    function set_term_links_by_db_name(user_message $msg): void
    {
        foreach ($this->lst() as $msk) {
            $msk->set_term_links_by_db_name($msg);
        }
    }

    /**
     * save all views of this list
     * TODO Prio 2 create one SQL and commit statement for faster execution
     *
     * @param import|null $imp the import object with the estimate of the total save time
     * @param user_message $msg the message shown to the user why the action has failed or an empty string if everything is fine
     * @return bool true if everything has been fine
     */
    function save(user_message $msg, ?import $imp = null): bool
    {
        parent::save_block_wise($imp, words::VIEWS, view::class, new view_list($this->get_user()), $msg);
        // TODO Prio 2 use list based saving of the component links
        foreach ($this->lst() as $msk) {
            if ($msk->has_components()) {
                // for each item of a list an empty user_message statement should be used
                // so that an issue in one item does not prevent other item from being saved
                $cmp_lnk_usr_msg = $msg->clone_reset();
                // actual save the component link to the database
                $msk->save_component_links($cmp_lnk_usr_msg);
                // collect the user message for a consolidated list for the user
                $msg->merge($cmp_lnk_usr_msg);
            }
            // the terms of the "assigned" list e.g. "Pi" of "Mathematical constant", like the component links
            $trm_lnk_usr_msg = $msg->clone_reset();
            $msk->save_term_links($trm_lnk_usr_msg);
            $msg->merge($trm_lnk_usr_msg);
            // the translations after the view itself, because they need the view id, like word_list::save
            // TODO Prio 2 move to sandbox_list_named for all lists of translated objects (docs/llm/log/2026-12-08_language_L3b.md)
            $trl_usr_msg = $msg->clone_reset();
            $msk->save_translations($trl_usr_msg);
            $msg->merge($trl_usr_msg);
        }
        return $msg->is_ok();
    }

}

