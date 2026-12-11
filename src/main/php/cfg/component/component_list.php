<?php

/*

    model/component/component_list.php - list of predefined system components
    ----------------------------------

    The main sections of this object are
    - construct and map: including the mapping of the db row to this component link list object
    - load:              database access object (DAO) functions
    - load sql:          create the sql statements for loading from the db
    - api:               create an api array for the frontend and set the vars based on a frontend api message
    - im- and export:    create an export object and set the vars from an import object
    - modify:            change potentially all variables of this list object
    - save:              manage to update the database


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

namespace Zukunft\ZukunftCom\main\php\cfg\component;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;

include_once paths::MODEL_SANDBOX . 'sandbox_list.php';
include_once paths::MODEL_CONST . 'def.php';
include_once paths::DB . 'sql.php';
include_once paths::DB . 'sql_creator.php';
include_once paths::DB . 'sql_db.php';
include_once paths::DB . 'sql_par.php';
include_once paths::DB . 'sql_par_type.php';
include_once paths::EXPORT . 'export_type_list.php';
include_once paths::MODEL_SANDBOX . 'sandbox_list_named.php';
include_once paths::MODEL_SANDBOX . 'sandbox_named.php';
include_once paths::MODEL_SANDBOX . 'sandbox_link_named.php';
include_once paths::MODEL_HELPER . 'data_object.php';
include_once paths::MODEL_HELPER . 'combine_named.php';
include_once paths::MODEL_HELPER . 'type_list.php';
include_once paths::MODEL_IMPORT . 'import.php';
include_once paths::MODEL_USER . 'user.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::MODEL_VIEW . 'view.php';
include_once paths::MODEL_VIEW . 'view_db.php';
include_once paths::SHARED_CONST . 'triples.php';
include_once paths::SHARED_CONST . 'words.php';
include_once paths::SHARED_ENUM . 'messages.php';
include_once paths::SHARED_HELPER . 'CombineObject.php';
include_once paths::SHARED_HELPER . 'IdObject.php';
include_once paths::SHARED_HELPER . 'TextIdObject.php';
include_once paths::SHARED_TYPES . 'component_types.php';
include_once paths::SHARED_CONST_FIELDS . 'component_fields.php';
include_once paths::SHARED_CONST_FIELDS . 'view_fields.php';

use Zukunft\ZukunftCom\main\php\cfg\const\def;
use Zukunft\ZukunftCom\main\php\cfg\db\sql;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par_type;
use Zukunft\ZukunftCom\main\php\cfg\export\export_type_list;
use Zukunft\ZukunftCom\main\php\cfg\helper\data_object;
use Zukunft\ZukunftCom\main\php\cfg\import\import;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_list_named;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_named;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_link_named;
use Zukunft\ZukunftCom\main\php\cfg\helper\combine_named;
use Zukunft\ZukunftCom\main\php\cfg\helper\type_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\view\view_db;
use Zukunft\ZukunftCom\main\php\shared\const\triples;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\types\component_types as comp_type_shared;
use Zukunft\ZukunftCom\main\php\shared\const\fields\component_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\view_fields;

class component_list extends sandbox_list_named
{

    /*
     * construct and map
     */

    /**
     * fill the component list based on a database records
     * @param array $db_rows is an array of an array with the database values
     * @param user_message $msg to enrich with problems and suggested solutions
     * @param bool $load_all force to include also the excluded phrases e.g. for admins
     * @return bool true if at least one component has been loaded
     */
    protected function rows_mapper(array $db_rows, user_message $msg, bool $load_all = false): bool
    {
        return parent::rows_mapper_obj(new component($this->get_user()), $db_rows, $msg, $load_all);
    }


    /*
     * load
     */

    /**
     * load a list of component names
     * @param string $pattern the pattern to filter the components
     * @param int $limit the number of rows to return
     * @param int $offset jump over these number of pages
     * @return bool true if at least one component found
     */
    function load_names(string $pattern, user_message $msg, int $limit = 0, int $offset = 0): bool
    {
        return parent::load_sbx_names(new component($this->get_user()), $pattern, $msg, $limit, $offset);
    }

    /**
     * load the components selected by the id
     *
     * @param array $ids of components ids that should be loaded
     * @param sql_db|null $db_con_given the database connection as a parameter for the initial load of the system views
     * @return bool true if at least one component has been loaded
     */
    function load_by_ids(array $ids, user_message $msg, ?sql_db $db_con_given = null): bool
    {
        global $db_con;

        $db_con_used = $db_con_given;
        if ($db_con_used == null) {
            $db_con_used = $db_con;
        }

        $qp = $this->load_sql_by_ids($db_con_used->sql_creator(), $ids);
        return $this->load_sys($qp, $msg, false, $db_con_used);
    }

    /**
     * load the components of a view from the database selected by id
     * @param int $id the id of the view
     * @return bool true if at least one component has been loaded
     */
    function load_by_view_id(int $id, user_message $msg): bool
    {
        global $db_con;

        log_debug($id);
        $qp = $this->load_sql_by_view_id($db_con->sql_creator(), $id);
        return parent::load($qp, $msg);
    }


    /*
     * load sql
     */

    /**
     * add system component filter to
     * the SQL statement to load only the view id and name
     * to exclude the system component from the user selection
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
            component_fields::FLD_TYPE,
            implode(',', $typ_lst->component_id_list(comp_type_shared::SYSTEM_TYPES)),
            sql_par_type::CONST_NOT_IN);

        $qp->sql = $sc->sql();
        $qp->par = $sc->get_par();

        return $qp;
    }

    /**
     * set the SQL query parameters to load a list of components by the names
     * TODO Prio 2 use name_field() function to avoid overwrites
     * @param sql_creator $sc with the target db_type set
     * @param array $names a list of strings with the word names
     * @param string $fld the name of the name field
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_by_names(
        sql_creator $sc,
        array $names,
        string $fld = component_fields::FLD_NAME
    ): sql_par
    {
        return parent::load_sql_by_names($sc, $names, $fld);
    }

    /**
     * create an SQL statement to retrieve a list of components from the database
     *
     * @param sql_creator $sc with the target db_type set
     * @param array $ids component ids that should be loaded
     * @param int $limit the number of rows to return
     * @param int $offset jump over these number of pages
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_by_ids(
        sql_creator $sc,
        array       $ids,
        int         $limit = 0,
        int         $offset = 0
    ): sql_par
    {
        // TODO Prio 1 move the query name to a const
        $qp = $this->load_sql($sc, 'ids');
        $sc->add_where(component::FLD_ID, $ids);
        $sc->set_order(component::FLD_ID, sql::ORDER_ASC);
        $qp->sql = $sc->sql();
        $qp->par = $sc->get_par();

        return $qp;
    }

    /**
     * set the SQL query parameters to load a list of components by the view id
     * @param sql_creator $sc the db connection object as a function parameter for unit testing
     * @param int $id the id of the view to which the components should be loaded
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_by_view_id(sql_creator $sc, int $id): sql_par
    {
        $qp = $this->load_sql($sc, 'view_id');
        $sc->set_name($qp->name);
        $sc->set_join_fields(
            component_link::FLD_NAMES,
            component_link::class,
            component::FLD_ID,
            component::FLD_ID);
        $sc->add_where(view_fields::FLD_ID, $id, null, sql_db::LNK_TBL);
        $sc->set_order(component_link::FLD_ORDER_NBR, '', sql_db::LNK_TBL);
        $qp->sql = $sc->sql();
        $qp->par = $sc->get_par();

        return $qp;
    }

    /**
     * set the common SQL query parameters to load a list of components
     * @param sql_creator $sc with the target db_type set
     * @param string $query_name the name of the query use to prepare and call the query
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql(sql_creator $sc, string $query_name): sql_par
    {
        $sc->set_class(component::class);
        $qp = new sql_par(self::class);
        $qp->name .= $query_name;
        $sc->set_name($qp->name); // assign incomplete name to force the usage of the user as a parameter
        $sc->set_usr($this->get_user()->id);
        $sc->set_fields(component::FLD_NAMES);
        $sc->set_usr_fields(component::FLD_NAMES_USR);
        $sc->set_usr_num_fields(component::FLD_NAMES_NUM_USR);
        return $qp;
    }


    /*
     * im- and export
     */

    /**
     * import a list of components from a JSON array object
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
            $cmp = new component($this->get_user());
            if ($cmp->import_obj($dsp_json, $msg, $dto)) {
                $this->add($cmp);
            }
        }

        return $msg->is_ok();
    }

    /**
     * create an array with the export json fields
     * @param user_message $msg to collect the export errors
     * @param export_type_list|array $exp_typ define the export format
     * @param bool $do_load true if any missing data should be loaded while creating the array
     * @return array with the json fields
     */
    function export_json(user_message $msg, export_type_list|array $exp_typ = [], bool $do_load = true): array
    {
        $cmp_lst = [];
        foreach ($this->lst() as $cmp) {
            $cmp_lst[] = $cmp->export_json($msg, $exp_typ, $do_load);
        }
        return $cmp_lst;
    }


    /*
     * save
     */

    /**
     * add or update all components to the database
     * starting with the $cache that contains the words, triples, verbs
     * add the components that does not yet have a database id
     * similar to triple_list->save_with_cache but using the term_list
     *
     * @param import|null $imp the import object with the filename and the estimated time of arrival
     * @param user_message $msg the message shown to the user why the action has failed or an empty string if everything is fine
     * @return bool true if everything has been fine
     */
    function save(user_message $msg, ?import $imp = null): bool
    {
        global $cfg;

        $load_per_sec = $cfg->get_by([words::COMPONENTS, words::LOAD, triples::OBJECTS_PER_SECOND, triples::EXPECTED_TIME, words::IMPORT], def::FALLBACK_IMPORT_PER_SEC);
        $save_per_sec = $cfg->get_by([words::COMPONENTS, words::STORE, triples::OBJECTS_PER_SECOND, triples::EXPECTED_TIME, words::IMPORT], def::FALLBACK_IMPORT_PER_SEC);
        $upd_per_sec = $cfg->get_by([words::COMPONENTS, words::UPDATE, triples::OBJECTS_PER_SECOND, triples::EXPECTED_TIME, words::IMPORT], def::FALLBACK_IMPORT_PER_SEC);
        $del_per_sec = $cfg->get_by([words::COMPONENTS, words::DELETE, triples::OBJECTS_PER_SECOND, triples::EXPECTED_TIME, words::IMPORT], def::FALLBACK_IMPORT_PER_SEC);
        $max_frm_levels = $cfg->get_by([words::COMPONENTS, triples::MAX_LEVELS, words::IMPORT], def::FALLBACK_RECURSIVE_MAX);

        if ($this->is_empty()) {
            log_info('no components to save');
        } else {

            // repeat filling the database id to the component list
            // and adding missing components to the database
            // until it is clear that a component is missing
            $frm_added = true;
            $level = 0;
            $db_lst_all = new component_list($this->get_user());
            $add_lst = new component_list($this->get_user());
            $db_lst = new component_list($this->get_user());
            while ($frm_added and $level < $max_frm_levels) {
                $frm_added = false;
                $msg->unset_added_depending();

                // get the components that needs to be added
                // TODO Prio 2 check if other list save function are using the cache instead of this here
                $chk_lst = clone $this;
                $load_lst = $chk_lst->missing_ids($msg);

                // load the components by name from the database that does not yet have a database id
                $step_time = $load_lst->count() / $load_per_sec;
                $imp->step_start(msg_id::LOAD, component::class, $load_lst->count(), $step_time);
                // force to load all names including the components excluded by the user to potential include the components due to the import
                // TODO Prio 2 add load_all = true also to the other objects
                $db_lst->load_by_names( $load_lst->names(true), $msg, true );
                $imp->step_end($load_lst->count(), $load_per_sec);

                // fill up the overall db list with db value for later detection of the components that needs to be updated
                $db_lst_all->merge($db_lst);

                // fill up the loaded list with db value to select only the components that really needs to be inserted
                $load_lst->fill_by_name($db_lst, $msg, true);

                // select the components that are ready to be added to the database
                $load_lst = $load_lst->get_ready($msg, $imp->file_name);

                // get the components that still needs to be added
                // TODO Prio 2 check if other list save function are using the cache instead of this here
                $add_lst = $load_lst->missing_ids($msg);

                // create any missing sql insert functions and insert the missing components
                if (!$add_lst->is_empty()) {

                    $step_time = $add_lst->count() / $save_per_sec;
                    $imp->step_start(msg_id::SAVE, component::class, $add_lst->count(), $step_time);
                    $add_lst->insert($db_lst_all, $msg, $imp, component::class);
                    if ($add_lst->count() > 0) {
                        $msg->set_added_depending();
                        $frm_added = true;
                    }
                    $imp->step_end($add_lst->count(), $save_per_sec);
                }

                $level++;
            }

            // fill up the overall db list with db value for later detection of the components that needs to be updated
            $db_lst_all->merge($db_lst);


            // create any missing sql update functions and update the components
            $this->update($db_lst_all, $msg, $imp, component::class, $upd_per_sec);


            // fill up the main list with the components to check if anything is missing
            $this->fill_by_name($db_lst_all, $msg, true);


            // create any missing sql delete functions and delete unused sandbox objects
            $this->delete($db_lst_all, $msg, $imp, component::class, $del_per_sec);

            // the translations after the components themselves, because they need the component id, like the
            // triples and formulas, which are also saved level by level (docs/llm/log/2026-12-09_language_L4d.md)
            $this->save_translations($msg);
        }

        return $msg->is_ok();
    }


    /*
     * save helper
     */

    /**
     * get a list of components that are ready to be added to the database
     * TODO Prio 2 move to parent?
     *
     * @param user_message $msg to collect the error messages for the user and the suggested solutions
     * @param string $file_name the name of the import file which has delevered the data
     * @return component_list list of the components that have an id or a name
     */
    function get_ready(user_message $msg, string $file_name = ''): component_list
    {
        $cmp_lst = new component_list($this->get_user());
        foreach ($this->lst() as $cmp) {
            if ($cmp->db_ready($msg)) {
                $cmp_lst->add_by_key($cmp);
            } else {
                $msg->add(msg_id::IMPORT_COMPONENT_NOT_READY, [
                    msg_id::VAR_FILE_NAME => $file_name,
                    msg_id::VAR_FORMULA => $cmp->dsp_id(),
                ]);
            }
        }
        return $cmp_lst;
    }

}

