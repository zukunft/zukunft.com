<?php

/*

    model/db/sql_par_list.php - a list of sql parameters and calls
    -----------------------

    The list of sql calls with the related parameters are used for block writes to the database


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

    Copyright (c) 1995-2024 zukunft.com AG, Zurich
    Heang Lor <heang@zukunft.com>

    http://zukunft.com

*/

namespace Zukunft\ZukunftCom\main\php\cfg\db;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;

include_once paths::MODEL_CONST . 'def.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::SHARED_CONST . 'triples.php';
include_once paths::SHARED_CONST . 'words.php';

use Zukunft\ZukunftCom\main\php\cfg\const\def;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\const\triples;
use Zukunft\ZukunftCom\main\php\shared\const\words;

class sql_par_list
{

    public array $lst = [];  // a list of sql parameters and calls

    /**
     * add a sql call with the parameters to the list
     *
     * @param sql_par|null $par the sql call with the parameters for the sql function call
     * @return void
     */
    function add(?sql_par $par): void
    {
        $this->lst[] = $par;
    }

    /**
     * add a sql call with the parameters to the list if the call name is not yet in the list
     *
     * @param sql_par|null $par the sql call with the parameters for the sql function call
     * @return void
     */
    function add_by_name(?sql_par $par): void
    {
        if ($par != null and !in_array($par->name, $this->names(), true)) {
            $this->lst[] = $par;
        }
    }

    /**
     * @return array with the field names of the list
     */
    function names(): array
    {
        $seen = [];
        foreach ($this->lst as $sql_par) {
            if (!isset($seen[$sql_par->name])) {
                $seen[$sql_par->name] = true;
            }
        }
        // array_keys returns a numeric name e.g. "2019" as int
        return array_map('strval', array_keys($seen));
    }

    /**
     * @return array with the names of the objects that have first requested the sql parameters
     */
    function object_names(): array
    {
        $seen = [];
        foreach ($this->lst as $sql_par) {
            if (!isset($seen[$sql_par->obj_name])) {
                $seen[$sql_par->obj_name] = true;
            }
        }
        return array_map('strval', array_keys($seen));
    }

    /**
     * @return int get the number of named parameters (excluding the const like Now())
     */
    function count(): int
    {
        return count($this->names());
    }

    function is_empty(): bool
    {
        return count($this->lst) == 0;
    }

    /**
     * create a list of missing sql function
     *
     * @param user_message $msg to collect the execution errors
     * @param string $class the object class for which the statements are created e.g. word, formula, ...
     * @return sql_message with the parameter names formatted for sql
     */
    function exe(user_message $msg, string $class = ''): sql_message
    {
        global $db_con;

        $sql_msg = new sql_message();

        foreach ($this->blocks(words::INSERT, def::FALLBACK_DB_BLOCK_INSERT) as $block) {
            $db_con->exe_block(function () use ($db_con, $block, $msg, $sql_msg, $class) {
                foreach ($block as $qp) {
                    $db_con->insert($qp, 'add ' . $class . ' from list', $msg, $sql_msg);
                    $sql_msg->add_list_name_id($sql_msg, $qp->obj_name);
                }
            }, $msg);
        }
        return $sql_msg;
    }

    /**
     * public only so that a unit test can check it without database
     * @param string $action the write action of the block size in the config e.g. words::INSERT
     * @param int $fallback the block size if the config has none e.g. def::FALLBACK_DB_BLOCK_INSERT
     * @return array the statements of this list in blocks, each written in one transaction (sql_db::exe_block)
     */
    function blocks(string $action, int $fallback): array
    {
        global $cfg;

        $block_size = $cfg?->get_by([words::DATABASE, triples::BLOCK_SIZE, $action], $fallback) ?? $fallback;
        return array_chunk($this->lst, max(1, (int)$block_size));
    }

    /**
     * insert a list of sql objects without
     *
     * @param user_message $msg to collect the execution errors
     * @return bool with the parameter names formatted for sql
     */
    function exe_direct(user_message $msg): bool
    {
        global $db_con;

        // TODO Prio 2 execute block wise
        foreach ($this->lst as $qp) {
            $db_con->exe_direct($qp, $msg);
        }
        return $msg->is_ok();
    }

    /**
     * @param user_message $msg to collect the update errors
     * @param string $class the object class for which the statements are created e.g. word, formula, ...
     * @return bool true if the rows has been updated
     */
    function exe_update(user_message $msg, string $class = ''): bool
    {
        global $db_con;

        foreach ($this->blocks(words::UPDATE, def::FALLBACK_DB_BLOCK_UPDATE) as $block) {
            $db_con->exe_block(function () use ($db_con, $block, $msg, $class) {
                foreach ($block as $qp) {
                    $db_con->update($qp, 'update ' . $class . ' from list', $msg);
                }
            }, $msg);
        }
        return $msg->is_ok();
    }

    /**
     * @param user_message $msg to collect the delete errors
     * @param string $class the object class for which the statements are created e.g. word, formula, ...
     * @return bool true if the rows has been deleted
     */
    function exe_delete(user_message $msg, string $class = ''): bool
    {
        global $db_con;

        foreach ($this->blocks(words::DELETE, def::FALLBACK_DB_BLOCK_DELETE) as $block) {
            $db_con->exe_block(function () use ($db_con, $block, $msg, $class) {
                foreach ($block as $qp) {
                    $db_con->delete($qp, 'delete ' . $class . ' from list', $msg);
                }
            }, $msg);
        }
        return $msg->is_ok();
    }


    /*
     * filter
     */

    /**
     * get the sql parameters that are not yet in the database
     *
     * @param array $db_func_names with the function names that are in the database
     * @return sql_par_list with the missing sql function names
     */
    function sql_functions_missing(array $db_func_names): sql_par_list
    {
        $result = new sql_par_list();
        $added_names = [];
        foreach ($this->lst as $qp) {
            if (!in_array($qp->name, $db_func_names)) {
                if (!in_array($qp->name, $added_names)) {
                    $result->add($qp);
                    $added_names[] = $qp->name;
                }
            }
        }
        return $result;
    }

    /**
     * this list of calls, but for the first call of each function in $creates the statement that creates the
     * function and writes the same object, so that each object is written once and in the order of this list
     * (docs/llm/dev-log/2026-12-12_insert_order.md)
     *
     * @param sql_par_list $creates the statements that create the missing functions, each with the write of an object
     * @return sql_par_list the statements in the order of this list
     */
    function with_functions_created(sql_par_list $creates): sql_par_list
    {
        $create_by_func = [];
        foreach ($creates->lst as $qp) {
            $create_by_func[$qp->name] = $qp;
        }
        $result = new sql_par_list();
        foreach ($this->lst as $qp) {
            $is_func_missing = array_key_exists($qp->name, $create_by_func);
            // only the statement of the same object, because the parameters of another object would be written
            if ($is_func_missing and $create_by_func[$qp->name]->obj_name == $qp->obj_name) {
                $result->add($create_by_func[$qp->name]);
                unset($create_by_func[$qp->name]);
            } else {
                $result->add($qp);
            }
        }
        return $result;
    }


    /*
     * debug
     */

    function dsp_id(): string
    {
        $result = '';
        foreach ($this->lst as $qp) {
            if ($result != '') {
                $result .= ', ';
            }
            if (strlen($result) < def::DEBUG_SQL_LIST_TEXT) {
                $result .= $qp->dsp_id();
            }
        }
        return $result;
    }

}

