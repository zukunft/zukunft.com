<?php

/*

    model/ref/source_list.php - al list of source objects
    -------------------------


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

namespace Zukunft\ZukunftCom\main\php\cfg\ref;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;

include_once paths::MODEL_SANDBOX . 'sandbox_list_named.php';
include_once paths::DB . 'sql.php';
include_once paths::DB . 'sql_creator.php';
include_once paths::DB . 'sql_par.php';
include_once paths::DB . 'sql_par_type.php';
include_once paths::MODEL_IMPORT . 'import.php';
include_once paths::MODEL_REF . 'source.php';
include_once paths::MODEL_REF . 'source_db.php';
include_once paths::SHARED_CONST_FIELDS . 'source_fields.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::SHARED_CONST . 'triples.php';
include_once paths::SHARED_CONST . 'words.php';
include_once paths::SHARED_ENUM . 'messages.php';

use Zukunft\ZukunftCom\main\php\cfg\db\sql;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par_type;
use Zukunft\ZukunftCom\main\php\cfg\import\import;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_list_named;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\const\fields\source_fields;

class source_list extends sandbox_list_named
{


    /*
     * construct and map
     */

    /**
     * fill the source list based on a database records
     * actually just set the source object for the parent function
     *
     * @param array|null $db_rows is an array of an array with the database values
     * @param user_message $msg to enrich with problems and suggested solutions
     * @param bool $load_all force to include also the excluded sources e.g. for admins
     * @return bool true if at least one source has been added
     */
    protected function rows_mapper(?array $db_rows, user_message $msg, bool $load_all = false): bool
    {
        return parent::rows_mapper_obj(new source($this->get_user()), $db_rows, $msg, $load_all);
    }


    /*
     * load
     */

    /**
     * create the common part of an SQL statement to retrieve a list of sources from the database
     * uses the source view which includes only the main fields
     *
     * @param sql_creator $sc with the target db_type set
     * @param string $query_name the name of the query use to prepare and call the query
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    protected function load_sql(sql_creator $sc, string $query_name): sql_par
    {
        $qp = new sql_par(self::class);
        $qp->name .= $query_name;

        $sc->set_class(source::class);
        $sc->set_name($qp->name);
        $sc->set_usr($this->get_user()->id);
        // before the user fields, because the joins of the language are created with them
        $qp->name .= $sc->add_language();

        $sc->set_fields(source_db::FLD_NAMES);
        $sc->set_usr_fields(source_db::FLD_NAMES_USR);
        $sc->set_usr_num_fields(source_db::FLD_NAMES_NUM_USR);

        return $qp;
    }

    /**
     * create an SQL statement to retrieve a list of sources from the database
     *
     * @param sql_creator $sc with the target db_type set
     * @param array $ids an array of source ids which should be loaded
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
        $qp = $this->load_sql($sc, 'ids');
        $sc->add_where(source_fields::FLD_ID, $ids);
        $sc->set_order(source_fields::FLD_ID, sql::ORDER_ASC);
        $qp->sql = $sc->sql();
        $qp->par = $sc->get_par();

        return $qp;
    }

    /**
     * create an SQL statement to retrieve a list of sources from the database
     * uses the erm view which includes only the main fields
     *
     * @param sql_creator $sc with the target db_type set
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_like(sql_creator $sc, string $pattern = ''): sql_par
    {
        $qp = $this->load_sql($sc, 'name_like');
        $sc->add_where(source_fields::FLD_NAME, $pattern, sql_par_type::LIKE_R);
        $qp->sql = $sc->sql();
        $qp->par = $sc->get_par();

        return $qp;
    }

    /**
     * load the sources that based on the given query parameters
     * @param sql_par $qp the query parameters created by the calling function
     * @param bool $load_all force to include also the excluded sources e.g. for admins
     * @return bool true if at least one source has been loaded
     */
    protected function load(sql_par $qp, user_message $msg, bool $load_all = false): bool
    {
        global $db_con;
        $result = false;

        $src_lst = $db_con->get($qp, $msg, 'source list');
        if (is_array($src_lst)) {
            foreach ($src_lst as $db_row) {
                $src = new source($this->get_user());
                $row_msg = new user_message($msg->usr); // a buffer per row, merged below, see docs/llm/dependent-errors.md
                if ($src->row_mapper_sandbox($db_row, $row_msg)) {
                    if ($this->add($src)) {
                        $result = true;
                    }
                }
                $msg->merge($row_msg);
            }
        }

        return $result;
    }

    /**
     * load the sources selected by the id with the texts in the language of the request like word_list::load_by_ids
     *
     * @param array $ids of source ids that should be loaded
     * @param user_message $msg with the language of the request and to collect the problems
     * @return bool true if at least one source has been loaded
     */
    function load_by_ids(array $ids, user_message $msg): bool
    {
        global $db_con;

        $sc = $db_con->sql_creator();
        $sc->set_language($msg->lan_id);
        $qp = $this->load_sql_by_ids($sc, $ids);
        return $this->load($qp, $msg);
    }

    /**
     * set the SQL query parameters to load a list of sources by the names
     * @param sql_creator $sc with the target db_type set
     * @param array $names a list of strings with the word names
     * @param string $fld the name of the name field
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_by_names(
        sql_creator $sc,
        array $names,
        string $fld = source_fields::FLD_NAME
    ): sql_par
    {
        return parent::load_sql_by_names($sc, $names, $fld);
    }

    /**
     * load the sources that matches the given pattern
     * @param string $pattern part of the name that should be used to select the sources
     */
    function load_like(string $pattern, user_message $msg): bool
    {
        global $db_con;

        $qp = $this->load_sql_like($db_con->sql_creator(), $pattern);
        return $this->load($qp, $msg);
    }


    /*
     * save
     */

    /**
     * store all sources from this list in the database using grouped calls of predefined sql functions
     *
     * @param user_message in case of an issue the problem description what has failed and a suggested solution
     * @param import|null $imp the import object with the estimate of the total save time
     * @return bool true if everything has been fine
     */
    function save(user_message $msg, ?import $imp = null): bool
    {
        // TODO Prio 2 create a test that fields not included in the import message are not updated, but e.g. an empty description is updated
        // including the translations after the sources themselves
        return parent::save_block_wise(
            $imp,
            words::SOURCES,
            source::class,
            new source_list($this->get_user()),
            $msg
        );
    }

}