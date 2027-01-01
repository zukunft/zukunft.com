<?php

/*

    model/formula/figure_list.php - a list of figures, so either a value of a formula result object
    -----------------------------

    The main sections of this object are
    - object vars:       the variables of this word object
    - construct and map: including the mapping of the db row to this word object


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

    Copyright (c) 1995-2025 zukunft.com AG, Zurich
    Heang Lor <heang@zukunft.com>

    http://zukunft.com
  
*/

namespace Zukunft\ZukunftCom\main\php\cfg\formula;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;

include_once paths::DB . 'sql_creator.php';
include_once paths::DB . 'sql_par.php';
include_once paths::MODEL_PHRASE . 'term_list.php';
include_once paths::MODEL_RESULT . 'result.php';
include_once paths::MODEL_SANDBOX . 'sandbox_list.php';
include_once paths::MODEL_USER . 'user.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::MODEL_VALUE . 'value.php';
include_once paths::MODEL_VALUE . 'value_base.php';
include_once paths::SHARED_TYPES . 'api_type_list.php';
include_once paths::SHARED . 'library.php';

use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par;
use Zukunft\ZukunftCom\main\php\cfg\phrase\term_list;
use Zukunft\ZukunftCom\main\php\cfg\result\result;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\shared\library;

class figure_list extends sandbox_list
{

    /*
     * object vars
     */

    // array $lst is the list of figures
    public ?bool $fig_missing = false; // true if at least one of the results is not set which means is NULL (but zero is a value)


    /*
     * construct and map
     */

    // the rows_mapper is not needed, because the figures are not saved in the database

    /**
     * map a figure list api json to this model figure list object
     * @param array $api_json the api array with the figures that should be mapped
     * @param user_message $msg if the mapping is incomplete the human-readable message what happened and how to solve it
     * @return bool true if the mapping has been completed successfully
     */
    function api_mapper(array $api_json, user_message $msg): bool
    {
        foreach ($api_json as $json_phr) {
            $fig = new figure($this->get_user());
            if ($fig->api_mapper($json_phr, $msg)) {
                $this->add($fig, $msg);
            }
        }

        return $msg->is_ok();
    }


    /*
     * load
     */

    /**
     * load the figures including the related value or result object by the given id list from the database
     *
     * @param fig_ids $ids figure ids that should be loaded
     * @return bool true if at least one phrase has been loaded
     */
    function load_by_ids(fig_ids $ids, user_message $msg): bool
    {
        global $db_con;
        $qp = $this->load_sql_by_ids($db_con->sql_creator(), $ids);
        return $this->load($qp, $msg);
    }

    /**
     * load this list of figures
     * @param sql_par $qp the SQL statement, the unique name of the SQL statement and the parameter list
     * @param bool $load_all force to include also the excluded figures e.g. for admins
     * @return bool true if at least one phrase has been loaded
     */
    function load(sql_par $qp, user_message $msg, bool $load_all = false): bool
    {
        global $db_con;
        $result = false;

        if ($qp->name == '') {
            log_err_msg('The query name cannot be created to load a ' . self::class, $msg);
        } else {
            $db_rows = $db_con->get($qp, $msg, 'figure list');
            if ($db_rows != null) {
                foreach ($db_rows as $db_row) {
                    if ($db_row[figure::FLD_ID] > 0) {
                        $val = new value($this->get_user());
                        $fig = new figure($val);
                    } else {
                        $res = new result($this->get_user());
                        $fig = new figure($res);
                    }
                    $row_msg = new user_message($msg->usr); // a buffer per row, merged below, see docs/llm/dependent-errors.md
                    if ($fig->row_mapper($db_row, $row_msg, $qp->ext)) {
                        $this->add_obj($fig);
                        $result = true;
                    }
                    $msg->merge($row_msg);
                }
            }
        }

        return $result;
    }

    /**
     * create an SQL statement to retrieve a list of phrase objects by the id from the database
     *
     * @param sql_creator $sc with the target db_type set
     * @param fig_ids $ids figure ids that should be loaded
     * @param int $limit the number of rows to return
     * @param int $offset jump over these number of pages
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_by_ids(
        sql_creator $sc,
        fig_ids     $ids,
        int         $limit = 0,
        int         $offset = 0
    ): sql_par
    {
        $qp = $this->load_sql($sc, 'ids');
        $sc->add_where(figure::FLD_ID, $ids->lst);
        $qp->sql = $sc->sql();
        $qp->par = $sc->get_par();

        return $qp;
    }

    /**
     * set the SQL query parameters to load a list of figure objects
     * @param sql_creator $sc with the target db_type set
     * @param string $query_name the name extension to make the query name unique
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql(sql_creator $sc, string $query_name): sql_par
    {
        $qp = new sql_par(self::class);
        $qp->name .= $query_name;

        $sc->set_class(figure::class);
        $sc->set_name($qp->name);

        $sc->set_usr($this->get_user()->id);
        $sc->set_fields(figure::FLD_NAMES);
        //$db_con->set_usr_fields(figure::FLD_NAMES_USR_NO_NAME);
        //$db_con->set_usr_num_fields(figure::FLD_NAMES_NUM_USR);
        //$db_con->set_order_text(sql_db::STD_TBL . '.' . $db_con->name_sql_esc(figure::FLD_VALUES) . ' DESC, ' . figure::FLD_NAME);
        return $qp;
    }

    // TODO Prio 2 use cache to improve speed
    function load_phrases(user_message $msg): void
    {
        foreach ($this->lst() as $fig) {
            $fig->obj()->grp()->load_phrases($msg);
        }
    }


    /*
     * modify
     */

    /**
     * add one figure to the figure list, but only if it is not yet part of the figure list
     * @param figure|null $fig_to_add the figure that should be added to this list (if it does not yet exist)
     * @param user_message $msg to collect errors during adding
     * @returns bool true the term has been added
     */
    function add(?figure $fig_to_add, user_message $msg): bool
    {
        // a local buffer, because this list add reports only the ok flag as its return value
        // check parameters
        if ($fig_to_add != null) {
            log_debug($fig_to_add->dsp_id());
            if ($fig_to_add->id() <> 0) {
                parent::add_obj($fig_to_add, false, $msg);
            } elseif ($fig_to_add->name() != '') {
                // a number that is not stored has no id e.g. the 0 of the row before the first row of a walk,
                // which the add of a sandbox list would skip
                $this->add_direct($fig_to_add);
            }
        }
        return $msg->is_ok();
    }

    /**
     * drop the figures the requesting user may not read, so a figure list returned by the api never
     * discloses another user's non-public value/result (see figure::is_readable_by)
     *
     * @param user|null $usr the user who has requested to read the list
     * @param user_message $msg to report a failed read of an own number, because its figure is missing in the list
     * @return figure_list this list with only the figures readable by the given user
     */
    function filter_readable_by(?user $usr, user_message $msg): figure_list
    {
        $result = array();
        foreach ($this->lst() as $fig) {
            if ($fig->reduce_to_readable($usr, $msg)) {
                $result[] = $fig;
            }
        }
        $this->set_lst($result);
        return $this;
    }


    /*
     * display
     */

    /*
     * TODO Prio 2 review
     */
    function get_first_id(user_message $msg): int|string
    {
        $result = 0;
        if ($this != null) {
            if (count($this->lst()) > 0) {
                $fig = $this->get_by_key(0, $msg);
                if ($fig != null) {
                    $result = $fig->id();
                }
            }
        }
        return $result;
    }


    /*
     * debug
     */

    /**
     * create a text that describes the figures for unique identification
     *
     * @param term_list|null $trm_lst a cached list of terms
     * @return string to display the unique id fields
     */
    function dsp_id(?term_list $trm_lst = null): string
    {
        $id = $this->ids_txt();
        $name = $this->name();
        if ($name <> '""') {
            $result = $name . ' (' . $id . ')';
        } else {
            $result = $id;
        }

        return $result;
    }

    function name(?int $limit = null): string
    {
        $result = '';

        foreach ($this->lst() as $fig) {
            $result .= $fig->name() . ' ';
        }

        return $result;
    }

    /**
     * return a list of the figure list ids as sql compatible text
     */
    function ids_txt(): string
    {
        $lib = new library();
        return $lib->dsp_array($this->ids());
    }

}