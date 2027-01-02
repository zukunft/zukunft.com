<?php

/*

    model/sandbox/sandbox_list.php - a base object for a list of user sandbox objects
    ------------------------------

    The main sections of this object are
    - object vars:       the variables of this list object
    - construct and map: including the mapping of the db rows to this list
    - set and get:       to capsule the vars from unexpected changes
    - load:              database access object (DAO) functions
    - im- and export:    create an export object and set the vars from an import object
    - modify:            change potentially all items of this list object
    - debug:             internal support functions for debugging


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

namespace Zukunft\ZukunftCom\main\php\cfg\sandbox;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;

include_once paths::MODEL_CONST . 'def.php';
//include_once paths::MODEL_ELEMENT . 'element.php';
include_once paths::MODEL_SYSTEM . 'list_db_write.php';
include_once paths::MODEL_SYSTEM . 'list_db_write.php';
//include_once paths::MODEL_HELPER . 'combine_named.php';
//include_once paths::MODEL_HELPER . 'db_object_seq_id.php';
include_once paths::DB . 'sql_creator.php';
include_once paths::DB . 'sql_db.php';
include_once paths::DB . 'sql_par.php';
include_once paths::DB . 'sql_par_type.php';
include_once paths::DB . 'sql_type.php';
include_once paths::DB . 'sql_type_list.php';
//include_once paths::EXPORT . 'export_type_list.php';
//include_once paths::MODEL_PHRASE . 'term_list.php';
//include_once paths::MODEL_RESULT . 'result_list.php';
//include_once paths::MODEL_USER . 'user.php';
//include_once paths::MODEL_USER . 'user_message.php';
//include_once paths::MODEL_VALUE . 'value_list.php';
include_once paths::SHARED_ENUM . 'messages.php';
include_once paths::SHARED_HELPER . 'CombineObject.php';
include_once paths::SHARED_HELPER . 'IdObject.php';
include_once paths::SHARED_HELPER . 'Message.php';
include_once paths::SHARED_HELPER . 'TextIdObject.php';
include_once paths::SHARED_TYPES . 'api_type_list.php';
//include_once paths::SHARED_TYPES . 'system_time_type.php';
include_once paths::SHARED . 'library.php';
include_once paths::SHARED_CONST_FIELDS . 'fields.php';

use Zukunft\ZukunftCom\main\php\cfg\const\def;
use Zukunft\ZukunftCom\main\php\cfg\element\element;
use Zukunft\ZukunftCom\main\php\cfg\export\export_type_list;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_object_seq_id;
use Zukunft\ZukunftCom\main\php\cfg\system\list_db_write;
use Zukunft\ZukunftCom\main\php\cfg\helper\combine_named;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type_list;
use Zukunft\ZukunftCom\main\php\cfg\phrase\term_list;
use Zukunft\ZukunftCom\main\php\cfg\result\result_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\value\value_list;
use Zukunft\ZukunftCom\main\php\shared\enum\messages;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\helper\CombineObject;
use Zukunft\ZukunftCom\main\php\shared\helper\IdObject;
use Zukunft\ZukunftCom\main\php\shared\helper\Message;
use Zukunft\ZukunftCom\main\php\shared\helper\TextIdObject;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\types\system_time_type;

class sandbox_list extends list_db_write
{

    /*
     *  object vars
     */

    private user $usr; // the person for whom the list has been created


    /*
     * construct and map
     */

    /**
     * always set the user because a link list is always user-specific
     * @param user $usr the user who requested to see e.g. the formula links
     */
    function __construct(user $usr, array $lst = array())
    {
        parent::__construct($lst);
        $this->set_user($usr);
    }

    /**
     * dummy function to be overwritten by the child class
     * @param array $db_rows is an array of an array with the database values
     * @param user_message $msg to enrich with problems and suggested solutions
     * @param bool $load_all force to include also the excluded phrases e.g. for admins
     * @return bool true if at least one object has been loaded
     */
    protected function rows_mapper(array $db_rows, user_message $msg, bool $load_all = false): bool
    {
        $msg->add_warning_with_vars(msg_id::MISSING_FUNCTION_OVERWRITE, [
            msg_id::VAR_FUNCTION_NAME => 'rows_mapper',
            msg_id::VAR_CLASS_NAME => $this::class
        ]);
        return false;
    }

    /**
     * add the user sandbox object to the list
     *
     * @param IdObject|TextIdObject|CombineObject|db_object_seq_id|sandbox $db_obj the user sandbox object that should be added to the list
     * @param array|null $db_rows is an array of an array with the database values
     * @param user_message $msg to collect the mapping errors of all rows; each row is mapped with its own message
     * @param bool $load_all force to include also the excluded phrases e.g. for admins
     * @return bool true if at least one object has been loaded
     */
    protected function rows_mapper_obj(
        IdObject|TextIdObject|CombineObject|db_object_seq_id|sandbox $db_obj,
        ?array                                                       $db_rows,
        user_message                                                 $msg,
        bool                                                         $load_all = false
    ): bool
    {
        global $sys;
        $result = false;
        if ($db_rows != null) {
            $total = count($db_rows);
            $done = 0;
            foreach ($db_rows as $db_row) {
                // the mapping of many rows takes seconds, so the status line names how far it is
                $sys->times->progress_rows($done, $total);
                $done++;
                $excluded = null;
                if (array_key_exists(fields::FLD_EXCLUDED, $db_row)) {
                    $excluded = $db_row[fields::FLD_EXCLUDED];
                }
                if (is_null($excluded) or $excluded == 0 or $load_all) {
                    $obj_to_add = $db_obj->clone_reset(true);
                    $row_msg = new user_message($msg->usr); // a buffer per row, merged below, see docs/llm/dependent-errors.md
                    // TODO Prio 3 check if object direct should be used to save time
                    if ($obj_to_add->row_mapper_sandbox($db_row, $row_msg)) {
                        $this->add_obj($obj_to_add);
                        $result = true;
                    }
                    $msg->merge($row_msg);
                }
            }
            $sys->times->end_rows();
        }
        return $result;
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
     * load whatever the name() of the loaded objects needs beyond the object row itself, so that
     * a caller that only wants the names can load any list the same way (see
     * change_log_list::load_changed_objects); a named object carries its name in its own row, so this
     * is a no-op for every list except the values, which name themselves by their group phrases
     *
     * @param user_message $msg to collect any problem while loading
     * @return void
     */
    function load_names_related(user_message $msg): void
    {
    }

    /**
     * set the SQL query parameters to load only the id and name to save time and memory
     * without the final building of the sql statement to allow adding a filter
     * e.g. for words to exclude formula words
     *   or for view to exclude system views
     *
     * @param sql_creator $sc with the target db_type set
     * @param sandbox_named|sandbox_link_named|combine_named $sbx the single child object
     * @param string $pattern the pattern to filter the words
     * @param int $limit the number of rows to return
     * @param int $offset jump over these number of pages
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    protected function load_sql_names_pre(
        sql_creator                                    $sc,
        sandbox_named|sandbox_link_named|combine_named $sbx,
        string                                         $pattern = '',
        int                                            $limit = 0,
        int                                            $offset = 0
    ): sql_par
    {
        $qp = new sql_par($sbx::class, new sql_type_list([sql_type::COMPLETE]));
        $qp->name .= 'names';

        //$sc->set_class($lib->class_to_name($sbx::class));
        $sc->set_class($sbx::class);
        $sc->set_name($qp->name);  // assign incomplete name to force the usage of the user as a parameter
        $sc->set_usr($this->get_user()->id);
        $sc->set_fields(array($sbx->id_field()));
        $sc->set_usr_query();
        if ($pattern != '') {
            $qp->name .= '_like';
            $sc->set_name($qp->name);
            $sc->add_where($sbx->name_field(), $pattern, sql_par_type::LIKE_R);
        }
        $sc->set_page($limit, $offset);
        $sc->set_order($sbx->name_field());

        return $qp;
    }

    /**
     * build the SQL statement to load only the id and name to save time and memory
     * without further filter
     *
     * @param sql_creator $sc with the target db_type set
     * @param sandbox_named|sandbox_link_named|combine_named $sbx the single child object
     * @param string $pattern the pattern to filter the words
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

        $qp->sql = $sc->sql();
        $qp->par = $sc->get_par();

        return $qp;
    }

    /**
     * load only the id and name of sandbox objects (e.g. phrases or values) based on the given query parameters
     *
     * @param sandbox_named|sandbox_link_named|combine_named $sbx the single child object
     * @param string $pattern the pattern to filter the words
     * @param int $limit the number of rows to return
     * @param int $offset jump over these number of pages
     * @return bool true if at least one object has been loaded
     */
    function load_sbx_names(
        sandbox_named|sandbox_link_named|combine_named $sbx,
        string                                         $pattern,
        user_message                                   $msg,
        int                                            $limit = 0,
        int                                            $offset = 0
    ): bool
    {

        global $db_con;
        $result = false;

        // check the all minimal input parameters are set
        if ($this->get_user()->id <= 0) {
            log_err('The user must be set to load ' . self::class, self::class . '->load');
        } else {
            $qp = $this->load_sql_names($db_con->sql_creator(), $sbx, $pattern, $limit, $offset);
            $db_lst = $db_con->get($qp, $msg, 'sandbox list');
            if ($db_lst !== false) {
                $result = $this->rows_mapper($db_lst, $msg);
            }
        }
        return $result;
    }

    /**
     * load the changes that the given user has done compared to the standard
     *
     * @param sandbox_named|sandbox_link_named|combine_named $sbx the single child object
     * @param user $usr the user whose changes should be loaded
     * @param int $limit the number of rows to return
     * @param int $offset jump over these number of pages
     * @return bool true if at least one object has been loaded
     */
    function load_user_changes(
        sandbox_named|sandbox_link_named|combine_named $sbx,
        user                                           $usr,
        user_message                                   $msg,
        int                                            $limit = 0,
        int                                            $offset = 0
    ): bool
    {

        global $db_con;
        $result = false;

        // check the all minimal input parameters are set
        if ($this->get_user()->id <= 0) {
            log_err('The user must be set to load ' . self::class, self::class . '->load');
        } else {
            $qp = $this->load_sql_user_changes($db_con->sql_creator(), $sbx, $usr, $msg, $limit, $offset);
            $db_lst = $db_con->get($qp, $msg, 'sandbox list');
            if ($db_lst !== false) {
                $result = $this->rows_mapper($db_lst, $msg);
            }
        }
        return $result;
    }

    /**
     * create the sql to load the changes that the given user has done compared to the standard
     *
     * @param sql_creator $sc with the target db_type set
     * @param sandbox_named|sandbox_link_named|combine_named $sbx the single child object
     * @param user $usr the user whose changes should be loaded (the subject of the load, not the requesting user)
     * @param user_message $msg to report the problems of the sql creation
     * @param int $limit the number of rows to return
     * @param int $offset jump over these number of pages
     * @return sql_par the query parameters to load the user changes
     */
    protected function load_sql_user_changes(
        sql_creator                                    $sc,
        sandbox_named|sandbox_link_named|combine_named $sbx,
        user                                           $usr,
        user_message                                   $msg,
        int                                            $limit = 0,
        int                                            $offset = 0
    ): sql_par
    {
        $qp = new sql_par($sbx::class);
        // TODO Prio 2 fill, so create the prepared sql functions to save the user data and use them to update the user data,
        //      once load_user_changes has a caller, because until then this empty statement is never executed
        /* $sql = "SELECT u.formula_name,
                 u.resolved_text AS usr_formula_text,
                 f.resolved_text AS formula_text,
                 f.formula_id
            FROM user_formulas u,
                 formulas f
           WHERE u.user_id = " . $user_id . "
             AND u.formula_id = f.formula_id;";
        */
        return $qp;
    }

    /**
     * load a list of sandbox objects (e.g. phrases or values) based on the given query parameters
     * @param sql_par $qp the SQL statement, the unique name of the SQL statement and the parameter list
     * @param bool $load_all force to include also the excluded phrases e.g. for admins
     * @return bool true if at least one object has been loaded
     */
    protected function load(sql_par $qp, user_message $msg, bool $load_all = false): bool
    {
        return $this->load_sys($qp, $msg, $load_all);
    }

    /**
     * load a list of sandbox objects (e.g. phrases or values) based on the given query parameters
     * @param sql_par $qp the SQL statement, the unique name of the SQL statement and the parameter list
     * @param user_message $msg to enrich with problems and suggested solutions
     * @param bool $load_all force to include also the excluded phrases e.g. for admins
     * @param sql_db|null $db_con_given the database connection as a parameter for the initial load of the system views
     * @return bool true if at least one object has been loaded
     */
    protected function load_sys(sql_par $qp, user_message $msg, bool $load_all = false, ?sql_db $db_con_given = null): bool
    {

        global $db_con;
        global $sys;
        $result = false;

        $db_con_used = $db_con_given;
        if ($db_con_used == null) {
            $db_con_used = $db_con;
        }

        // check the all minimal input parameters are set
        if ($this->get_user()->id <= 0) {
            log_err('The user must be set to load ' . self::class, self::class . '->load');
        } elseif ($qp->name == '') {
            log_err('The query name cannot be created to load a ' . self::class, self::class . '->load');
        } else {
            $db_lst = $db_con_used->get($qp, $msg);
            // get() returns false only when the sql query itself failed (an empty
            // result is []), so guard it here: log the failed load and report
            // 'nothing loaded' instead of passing false into rows_mapper(?array),
            // which would abort the whole request with a TypeError
            if ($db_lst === false) {
                log_err('loading a ' . self::class . ' failed for the query ' . $qp->name, self::class . '->load');
            } else {
                $sys->times->switch(system_time_type::DB_MAP);
                $result = $this->rows_mapper($db_lst, $msg, $load_all);
                $sys->times->switch();
            }
        }
        return $result;
    }


    /*
     * im- and export
     */

    /**
     * create an array with one export json array for each list item
     * @param user_message $msg to collect the export errors
     * @param export_type_list|array $exp_typ define the export format
     * @param bool $do_load to switch off the database load for unit tests
     * @return array of export json arrays
     */
    function export_json(user_message $msg, export_type_list|array $exp_typ = [], bool $do_load = true): array
    {
        $exp_lst = [];
        foreach ($this->lst() as $sbx) {
            $exp_lst[] = $sbx->export_json($msg, $exp_typ, $do_load);
        }
        return $exp_lst;
    }


    /*
     * modify
     */

    /**
     * add one object to the list of user sandbox objects, but only if it is not yet part of the list
     * @param IdObject|TextIdObject|CombineObject|db_object_seq_id|sandbox $obj_to_add the backend object that should be added
     * @param bool $allow_duplicates true if the list can contain the same entry twice e.g. for the components
     * @param user_message|Message $msg to report which entry is double
     * @returns bool true if the object has been added to this list
     */
    function add_obj(
        IdObject|TextIdObject|CombineObject|db_object_seq_id|sandbox $obj_to_add,
        bool                                                         $allow_duplicates = false,
        user_message|Message                                         $msg = new Message()
    ): bool
    {
        $added = false;

        // add a missing user to the object
        // or check if the object user matches the list user
        // and allow exceptions only for admin users
        $msg->merge($this->add_user_check($obj_to_add));

        // the db readiness is not checked here, because a list is also the place where an object
        // waits for its insert (docs/llm/architecture.md); the id is the key of this list, so an
        // object without an id is added by the name in the named list resp. by the linked objects
        // in the link list
        // TODO Prio 2 report an object that has no key at all instead of ignoring it here
        if ($obj_to_add->id() != 0) {
            $added = parent::add_obj($obj_to_add, $allow_duplicates, $msg);
        }

        return $added;
    }

    /**
     * add a missing user to the object
     * or check if the object user matches the list user
     * and allow exceptions only for admin users
     * @param IdObject|TextIdObject|CombineObject|db_object_seq_id|sandbox $obj_to_add the backend object that should be added
     * @return user_message the warning or error message if the user
     */
    protected function add_user_check(
        IdObject|TextIdObject|CombineObject|db_object_seq_id|sandbox $obj_to_add
    ): user_message
    {
        $msg = new user_message(); // the message IS the return value, so the caller merges it
        if ($obj_to_add->get_user() == null) {
            $obj_to_add->set_user($this->get_user());
            $msg->add(msg_id::USER_MISSING,
                [msg_id::VAR_NAME => $this->dsp_id()]);
        }
        if (!$this->is_list_user($obj_to_add->get_user())) {
            if (!$this->get_user()->is_admin() and !$this->get_user()->is_system()) {
                $msg->add(msg_id::LIST_USER_NO_MATCH,
                    [
                        msg_id::VAR_NAME => $obj_to_add->dsp_id(),
                        msg_id::VAR_USER_NAME => $obj_to_add->get_user()->name(),
                        msg_id::VAR_USER_LIST_NAME => $this->get_user()->name(),
                    ]);
            }
        }
        return $msg;
    }


    /*
     * check
     */

    /**
     * check if the user of the object to add matches the user of the list
     * and take the list user for an object that has none
     * @param IdObject|TextIdObject|CombineObject|db_object_seq_id|sandbox $obj_to_add
     * @return bool true if the object has the user of this list
     */
    function same_user(
        IdObject|TextIdObject|CombineObject|db_object_seq_id|sandbox $obj_to_add
    ): bool
    {
        $same = true;
        if (!$this->is_list_user($obj_to_add->get_user())) {
            if ($obj_to_add->get_user() == null) {
                $obj_to_add->set_user($this->get_user());
            } else {
                $same = false;
                if (!$this->get_user()->is_admin() and !$this->get_user()->is_system()) {
                    log_warning('Trying to add ' . $obj_to_add->dsp_id()
                        . ' of user ' . $obj_to_add->get_user()->name()
                        . ' to list of ' . $this->get_user()->name()
                    );
                }
            }
        }
        return $same;
    }

    /**
     * @param user|null $usr the user of an object to add to this list
     * @return bool true if it is the user of this list, also as another object of the same database row, because a
     *              load creates its own user object; a user without a database id only as the same object
     */
    private function is_list_user(?user $usr): bool
    {
        $is_same_obj = ($usr === $this->get_user());
        $is_same_row = ($usr != null and $usr->id() > 0 and $usr->id() == $this->get_user()->id());
        $result = ($is_same_obj or $is_same_row);
        return $result;
    }


    /*
     * debug
     */

    /**
     * create a text that describes the list for unique identification
     *
     * @param term_list|null $trm_lst a cached list of terms
     * @return string with a unique description of at least some entries of this list for debugging
     */
    function dsp_id(?term_list $trm_lst = null): string
    {
        global $debug;

        $result = '';

        // show at least 4 elements by name
        $min_names = $debug;
        $min_num = $debug;
        if ($min_names < def::LIST_MIN_NAMES) {
            $min_names = def::LIST_MIN_NAMES;
        }
        if ($min_num < def::LIST_MIN_NUM) {
            $min_num = def::LIST_MIN_NUM;
        }

        $id = $this->ids_txt($min_num);
        if ($this->lst() != null) {
            $id_field = $this::class . '_id';
            if ($this->count() > 0) {
                $first_obj = $this->lst()[array_key_first($this->lst())];
                $id_field = $first_obj->id_field();
            }
            if ($this::class == value_list::class or $this::class == result_list::class) {
                foreach ($this->lst() as $val) {
                    if ($result != '') {
                        $result .= ' / ';
                    }
                    $result .= $val->dsp();
                }
                if (is_array($id_field)) {
                    $fld_ui = ' (' . implode(', ', $id_field);
                    $fld_ui .= ' = ' . $id . ')';
                    $result .= $fld_ui;
                } else {
                    $result .= ' (' . $id_field . ' ' . $id . ')';
                }
            } else {
                $name = $this->name($min_names);
                if ($name <> '""') {
                    $result .= $name . ' (' . $id_field . ' ' . $id . ')';
                } else {
                    $result .= $id_field . ' ' . $id;
                }
            }
            $pos = min($this->count(), $min_names);
            $result .= $this->dsp_id_remaining($pos);
        }
        return $result;
    }

    /**
     * @param int $pos the first list id that has not yet been shown
     * @return string a short summary of the remaining ids
     */
    protected function dsp_id_remaining(int $pos): string
    {
        global $debug;
        $lib = new library();
        $result = '';

        if (count($this->lst()) > $pos) {
            $result .= ' ... total ' . $lib->dsp_count($this->lst());
        }
        if ($debug > def::DEBUG_SHOW_USER or $debug == 0) {
            if ($this->get_user() != null) {
                $result .= ' for user ' . $this->get_user()->id . ' (' . $this->get_user()->name . ')';
            }
        }
        return $result;
    }


    /**
     * to show the list name to the user in the most simple form (without any ids)
     * this function is called from dsp_id, so no other call is allowed
     *
     * @param ?int $limit the max number of ids to show
     * @return string a simple name of the list
     */
    function name(?int $limit = null): string
    {
        return '"' . implode('","', $this->names(false, $limit)) . '"';
    }

    /**
     * @param bool $ignore_excluded if true also the excluded names are included
     * @param ?int $limit the max number of ids to show
     * @return array with all names of the list
     */
    function names(bool $ignore_excluded = false, ?int $limit = null): array
    {
        $result = [];
        $pos = 0;
        foreach ($this->lst() as $sbx_obj) {
            if ($limit === null or $pos < $limit) {
                $result[] = $sbx_obj->name($ignore_excluded);
                $pos++;
            }
        }
        return $result;
    }

    /**
     * @param ?int $limit the max number of ids to show
     * @return string with the list of the sandbox object ids as a SQL compatible text,
     * but actually used onl< for debugging?
     */
    private function ids_txt(?int $limit = null): string
    {
        $lib = new library();
        if ($this::class == value_list::class or $this::class == result_list::class) {
            $result = '';
            foreach ($this->lst() as $val) {
                if ($result != '') {
                    $result .= ' / ';
                }
                $result .= $val->grp()->dsp_id_short();
            }
            return $result;
        } else {
            return $lib->sql_array($this->ids($limit));
        }
    }


    /*
     * sql_type_list
     */

    /**
     * @param array $tbl_types list of sql table types that specifies the current case
     * @return bool true if the list of types specifies that the value or result has e.g. no protection and is public
     */
    protected function is_std(array $tbl_types): bool
    {
        if (in_array(sql_type::STANDARD, $tbl_types)) {
            return true;
        } else {
            return false;
        }
    }

    /**
     * @param array $tbl_types list of sql table types that specifies the current case
     * @return bool true if the list of types specifies that the value or result has max 4 prime phrases
     */
    protected function is_prime(array $tbl_types): bool
    {
        if (in_array(sql_type::PRIME, $tbl_types)) {
            return true;
        } else {
            return false;
        }
    }

    /**
     * @param array $tbl_types list of sql table types that specifies the current case
     * @return bool true if the list of types specifies that the result has max 7 prime phrases plus the formula id
     *              or 8 prime phrases if the table is not standard
     */
    protected function is_main(array $tbl_types): bool
    {
        if (in_array(sql_type::MAIN, $tbl_types)) {
            return true;
        } else {
            return false;
        }
    }

    /**
     * @param array $tbl_types list of sql table types that specifies the current case
     * @return bool true if the list of types specifies that the value has max 4 prime phrases
     */
    protected function is_big(array $tbl_types): bool
    {
        if (in_array(sql_type::BIG, $tbl_types)) {
            return true;
        } else {
            return false;
        }
    }

    /**
     * @param array $tbl_types list of sql table types that specifies the current case
     * @return string with the table extension in the defined order
     */
    function table_extension(array $tbl_types): string
    {
        $result = '';
        if ($this->is_std($tbl_types)) {
            $result .= sql_type::STANDARD->extension();
        }
        if ($this->is_prime($tbl_types)) {
            $result .= sql_type::PRIME->extension();
        }
        if ($this->is_main($tbl_types)) {
            $result .= sql_type::MAIN->extension();
        }
        if ($this->is_big($tbl_types)) {
            $result .= sql_type::BIG->extension();
        }
        return $result;
    }

}
