<?php

/*

    model/result/result_list.php - a list of formula results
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

namespace Zukunft\ZukunftCom\main\php\cfg\result;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;

include_once paths::MODEL_SANDBOX . 'sandbox_value_list.php';
include_once paths::DB . 'sql_creator.php';
include_once paths::DB . 'sql_db.php';
include_once paths::DB . 'sql_field_list.php';
include_once paths::DB . 'sql_par.php';
include_once paths::DB . 'sql_par_type.php';
include_once paths::DB . 'sql_type.php';
include_once paths::DB . 'sql_type_list.php';
include_once paths::MODEL_FORMULA . 'formula.php';
include_once paths::MODEL_FORMULA . 'formula_db.php';
// formula_map.php always includes result_list.php, so including it here would create a circular dependency
//include_once paths::MODEL_FORMULA . 'formula_map.php';
include_once paths::MODEL_GROUP . 'group.php';
include_once paths::MODEL_GROUP . 'group_db.php';
include_once paths::MODEL_GROUP . 'group_id.php';
include_once paths::MODEL_GROUP . 'group_list.php';
include_once paths::MODEL_HELPER . 'data_object.php';
// after data_object, which formula_list includes too, so that the include does not start a new chain of includes
include_once paths::MODEL_FORMULA . 'formula_list.php';
// after formula_list, which it includes, for the same reason
include_once paths::MODEL_FORMULA . 'formula_cache.php';
include_once paths::MODEL_IMPORT . 'import.php';
include_once paths::MODEL_PHRASE . 'phrase.php';
include_once paths::MODEL_PHRASE . 'phrase_list.php';
include_once paths::MODEL_PHRASE . 'term.php';
include_once paths::MODEL_PHRASE . 'term_list.php';
include_once paths::MODEL_SYSTEM . 'job.php';
include_once paths::MODEL_SYSTEM . 'job_list.php';
include_once paths::MODEL_WORD . 'triple.php';
include_once paths::MODEL_WORD . 'triple_db.php';
include_once paths::MODEL_USER . 'user_db.php';
include_once paths::MODEL_USER . 'user_list.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::MODEL_VALUE . 'value_base.php';
include_once paths::MODEL_WORD . 'word.php';
include_once paths::MODEL_WORD . 'word_db.php';
include_once paths::SHARED_ENUM . 'messages.php';
include_once paths::SHARED_TYPES . 'api_type_list.php';
include_once paths::SHARED . 'library.php';
include_once paths::SHARED . 'json_fields.php';
include_once paths::SHARED_CONST_FIELDS . 'word_fields.php';
include_once paths::SHARED_CONST_FIELDS . 'triple_fields.php';
include_once paths::SHARED_CONST_FIELDS . 'formula_fields.php';
include_once paths::SHARED_CONST_FIELDS . 'group_fields.php';
include_once paths::SHARED_CONST_FIELDS . 'result_fields.php';

use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_field_list;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type_list;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_cache;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_db;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_list;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_map;
use Zukunft\ZukunftCom\main\php\cfg\group\group;
use Zukunft\ZukunftCom\main\php\cfg\group\group_db;
use Zukunft\ZukunftCom\main\php\cfg\group\group_id;
use Zukunft\ZukunftCom\main\php\cfg\group\group_list;
use Zukunft\ZukunftCom\main\php\cfg\helper\data_object;
use Zukunft\ZukunftCom\main\php\cfg\import\import;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_value_list;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\cfg\phrase\term;
use Zukunft\ZukunftCom\main\php\cfg\phrase\term_list;
use Zukunft\ZukunftCom\main\php\cfg\system\job;
use Zukunft\ZukunftCom\main\php\cfg\system\job_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user_db;
use Zukunft\ZukunftCom\main\php\cfg\word\triple;
use Zukunft\ZukunftCom\main\php\cfg\user\user_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\value\value_base;
use Zukunft\ZukunftCom\main\php\cfg\word\triple_db;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\cfg\word\word_db;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\word_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\triple_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\formula_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\group_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\result_fields;
use Exception;

class result_list extends sandbox_value_list
{

    // between a result and the result that it uses in the message of a loop
    const string LOOP_SEP = ' -> ';

    /*
     * load
     */

    /**
     * if $or is false or null
     * load a list of result that are linked to each phrase of the given list
     * e.g. for "city", "inhabitants" and "increase" the yearly increase of the city inhabitants are returned
     *      to get the inhabitants of the cities itself first get a phrase list of all cities
     *
     * if $or is true
     * load a list of result that are related to at least one phrase of the given list
     *  e.g. for "Zurich (city)" and "Geneva (city)" all calculated values related to the two cities are returned
     *
     *  TODO Prio 2 use order by in query, because without an order a page can repeat a row
     *
     * @param phrase_list $phr_lst phrase list to which all related results should be loaded
     * @param bool $or if true all results are returned that are linked to any phrase of the list
     * @param int $limit the number of results that should be loaded at once
     * @param int $page the offset for the limit
     * @param bool $paged true if the caller loads the next page while has_next_page is set (see load_by_phr_lst_multi)
     * @return bool true if at least one value found
     */
    function load_by_phrase_list(
        phrase_list $phr_lst,
        user_message $msg, bool        $or = false,
        int         $limit = sql_db::ROW_MAX,
        int         $page = 0,
        bool        $paged = false
    ): bool
    {
        return parent::load_by_phr_lst_multi( $phr_lst, $msg, result::class, $or, $limit, $page, $paged );
    }

    /**
     * load a list of results linked to a formula
     * used to detect which results needs to be updated in case of a formula change
     * TODO Prio 2 check if needed that the standard results can also be searched by formula
     *      advantage is the higher speed in case of a formula update
     *      disadvantage is that it is not possible to use a pure key value table
     *      -> measure it based on real life data
     *      -> a solution could be to include the source group and the formula in the result group id
     *
     * @param formula|formula_map $frm a named object used for selection e.g. a formula
     * @return bool true if loading has been successful
     */
    function load_by_frm(formula|formula_map $frm, user_message $msg): bool
    {
        global $db_con;

        $sc = $db_con->sql_creator();
        $qp = $this->load_sql_by_frm($sc, $frm);
        return $this->load($qp, $msg);
    }

    /**
     * add the stored results whose source group has all given phrases e.g. the holding value of LISP for the stock
     * price of LISP: the results of every formula that reads one of the phrases, because the source group of a result
     * is the context of its calculation; a result without a source group, e.g. of a standard table, is not found,
     * because nothing says what it is calculated of
     *
     * @param phrase_list $phr_lst the phrases of the changed value or result, with their words and triples loaded
     * @param bool $prior true for the results of the follower row, whose formula reads a phrase in the row before,
     *                    false for those that read it in their own row (formula::operand_names)
     * @param formula_cache $frm_cac the formulas and their results read once per value update job
     * @param user_message $msg to report a problem of the load
     * @return bool true if at least one result has been added
     */
    function load_depending(phrase_list $phr_lst, bool $prior, formula_cache $frm_cac, user_message $msg): bool
    {
        $added = false;
        // with a negative id for a triple, as group_id::get_array decodes the source group
        $phr_ids = $phr_lst->id_lst();
        foreach ($frm_cac->formulas_using($phr_lst, $prior, $msg) as $frm) {
            foreach ($frm_cac->results_of_formula($frm, $msg) as $res) {
                if ($res->has_source_phrases($phr_ids) and $this->add($res)) {
                    $added = true;
                }
            }
        }
        return $added;
    }

    /**
     * set this list to all results that depend on the number directly or by other results, each once and after all
     * results that it uses, so that one update of each in the list order gives the right numbers, e.g. the deviation
     * of LISP after the unit value and the split count of LISP; results that use each other e.g. by a loop of the
     * "is follower of" chain have no order, so they are reported and left out (job::exe_val_upd)
     *
     * @param value_base|result $num the changed value or result
     * @param formula_cache $frm_cac the formulas and their results read once per value update job
     * @param user_message $msg to report a loop and a problem of the load
     * @return void
     */
    function load_chain(value_base|result $num, formula_cache $frm_cac, user_message $msg): void
    {
        [$by_key, $uses] = $this->dependency_graph($num, $frm_cac, $msg);
        $order = self::dependency_order($uses);
        $lst = [];
        foreach ($order as $key) {
            $lst[] = $by_key[$key];
        }
        $this->set_lst($lst);
        $loop_keys = array_diff(array_keys($by_key), $order);
        if ($loop_keys != []) {
            // the loop itself first with the formulas, because most of the other results only depend on it
            $loop = self::dependency_loop($uses, $loop_keys);
            $loop_names = [];
            foreach ($loop as $key) {
                $frm = $frm_cac->formula($by_key[$key]->frm->id(), $msg);
                $loop_names[] = $by_key[$key]->name() . ' (' . $frm->name() . ')';
            }
            $names = [implode(self::LOOP_SEP, $loop_names)];
            foreach (array_diff($loop_keys, $loop) as $key) {
                $names[] = $by_key[$key]->name();
            }
            $msg->add(msg_id::RESULT_CHAIN_CYCLE, [msg_id::VAR_NAME => implode('; ', array_filter($names))]);
        }
    }

    /**
     * public and static like dependency_order
     *
     * @param array $uses per result key the keys of the results of the chain that it uses as the keys of a set
     * @param array $open_keys the keys that dependency_order has left out
     * @return array the keys of one loop, each followed by a result that it uses and the last one by the first,
     *               or an empty array if no results use each other
     */
    static function dependency_loop(array $uses, array $open_keys): array
    {
        $open = array_flip($open_keys);
        $path = [];
        $key = array_key_first($open);
        while ($key !== null and !in_array($key, $path, true)) {
            $path[] = $key;
            // a result that uses only itself is no loop (dependency_order)
            $next = array_diff_key(array_intersect_key($uses[$key], $open), [$key => $key]);
            $key = array_key_first($next);
        }
        $result = [];
        if ($key !== null) {
            $result = array_slice($path, array_search($key, $path, true));
        }
        return $result;
    }

    /**
     * public and static, because the order is the base of the value update job, so it is unit tested
     *
     * @param array $uses per result key the keys of the results of the chain that it uses as the keys of a set
     * @return array the keys in an order in which every result comes after the results that it uses; the keys of
     *               results that use each other are missing, because they have no such order; a result that uses
     *               only itself is no loop, because one update gives its number e.g. a variance bound, whose formula
     *               reads "assumed", which is one of its own phrases
     */
    static function dependency_order(array $uses): array
    {
        $done = [];
        $open = $uses;
        $progress = true;
        while ($progress and $open != []) {
            $progress = false;
            foreach ($open as $key => $used) {
                $is_ready = (array_diff_key($used, $done, [$key => $key]) == []);
                if ($is_ready) {
                    $done[$key] = $key;
                    unset($open[$key]);
                    $progress = true;
                }
            }
        }
        return array_values($done);
    }

    /**
     * load the list of results that have been calculated by the given formula
     *
     * @param formula $frm the formula whose results should be loaded
     * @return bool true if at least one result has been loaded
     */
    function load_by_formula(formula $frm, user_message $msg): bool
    {
        global $db_con;

        $qp = $this->load_sql_by_formula($db_con, $frm);
        return $this->load($qp, $msg);
    }

    /**
     * load the list of results that are linked to the given phrase (a word or a triple)
     *
     * @param phrase $phr the phrase whose results should be loaded
     * @return bool true if at least one result has been loaded
     */
    function load_by_phrase(phrase $phr, user_message $msg): bool
    {
        if ($phr->id() == 0) {
            log_err('The word or triple id must be set to load the results of a ' . self::class,
                self::class . '->load_by_phrase');
            return false;
        }
        // the results have no word or triple id field, the phrase is part of the group id in every result table
        // TODO Prio 1 check if the results are still correct if the user has excluded the word or triple
        $phr_lst = new phrase_list($this->get_user());
        $phr_lst->add($phr);
        return $this->load_by_phrase_list($phr_lst, $msg);
    }

    /**
     * load a list of results based on the given phrases
     *
     * @param phrase_list $phr_lst to select the results that are based on any or all of these phase values
     * @param bool $or if true all results are returned that are based on any phrase of the list
     * @param int $limit the number of results that should be loaded at once
     * @param int $page the offset for the limit
     * @return bool true if loading has been successful
     */
    function load_by_src(
        phrase_list $phr_lst,
        user_message $msg, bool        $or = false,
        int         $limit = sql_db::ROW_LIMIT,
        int         $page = 0
    ): bool
    {
        global $db_con;

        if ($phr_lst->is_empty()) {
            log_warning("At lease one phrase should be given to load a value list");
        }
        $sc = $db_con->sql_creator();
        $qp = $this->load_sql_by_src($sc, $phr_lst, $or, $limit, $page);
        return $this->load($qp, $msg);
    }

    /**
     * load the result objects by the given complete id list from the database
     *
     * @param array $ids result ids that should be loaded
     * @return bool true if at least one phrase has been loaded
     */
    function load_by_ids(array $ids, user_message $msg): bool
    {
        global $db_con;
        $qp = $this->load_sql_by_ids($db_con->sql_creator(), $ids);
        return $this->load($qp, $msg);
    }

    // internal load

    /**
     * load a result list base on the given query parameters
     *
     * @param sql_par $qp the query parameters that should be used to get the data from the database
     * @param bool $load_all
     * @return bool
     */
    function load(sql_par $qp, user_message $msg, bool $load_all = false): bool
    {
        global $db_con;
        global $sys;
        $result = false;
        if ($qp->name != '') {
            $db_rows = $db_con->get($qp, $msg, 'result list');
            $this->rows_read = is_array($db_rows) ? count($db_rows) : 0;
            // get() returns false only when the query itself failed, an empty result is []
            if ($db_rows === false) {
                log_err('loading a ' . self::class . ' failed for the query ' . $qp->name, self::class . '->load');
            } else {
                $mapped = [];
                $total = count($db_rows);
                $done = 0;
                foreach ($db_rows as $db_row) {
                    // like sandbox_list::rows_mapper_obj the status line names how far the mapping is
                    $sys->times->progress_rows($done, $total);
                    $done++;
                    $res = new result($this->get_user());
                    // the result mapper, because the inherited row_mapper of the key object is
                    // a stub that maps nothing; a row of any result table maps to a group
                    $row_msg = new user_message($msg->usr); // a buffer per row, merged below, see docs/llm/dependent-errors.md
                    $row_ok = $res->row_mapper_multi($db_row, $row_msg, $qp->ext);
                    // a result row that maps to no phrase group can never be shown or changed,
                    // so the corrupted row is skipped and reported like in value_list
                    if ($res->id() == 0 or $res->id() == '') {
                        log_err('result db row without a phrase group skipped'
                            . ' (table type "' . $qp->ext . '"): ' . implode(',', $db_row));
                    } elseif ($row_ok) {
                        $mapped[] = $res;
                    }
                    $msg->merge($row_msg);
                }
                $sys->times->end_rows();
                // the phrases of all results with one query instead of some queries per result,
                // set before the results are added, because the phrases may complete the group id
                $this->set_phrases($mapped, $msg, true);
                foreach ($mapped as $res) {
                    $this->add_obj($res);
                    $result = true;
                }
            }
        }
        return $result;
    }

    /**
     * @param value_base|result $val a result of the list
     * @return array the result and the source group, whose phrases are loaded with the list
     */
    protected function groups_of(value_base|result $val): array
    {
        return [$val->grp(), $val->src_grp];
    }

    /**
     * load a list of results that are linked to each phrase of the given list
     * e.g. for "city", "inhabitants" and "increase" all yearly increases of city inhabitants are returned
     *      to get the inhabitants of the cities itself first get a phrase list of all cities
     *
     * if $or is true
     * load a list of results that are related to at least one phrase of the given list
     *  e.g. for "Zurich (city)" and "Geneva (city)" all results related to the two cities are returned
     *
     *  TODO Prio 2 use order by in query
     *  TODO Prio 2 use limit and page in query
     *
     * @param sql_creator $sc with the target db_type set
     * @param phrase_list $phr_lst phrase list to which all related results should be loaded
     * @param bool $usr_tbl true if only the user overwrites should be loaded
     * @param bool $or if true all results are returned that are linked to any phrase of the list
     * @param int $limit the number of results that should be loaded at once
     * @param int $page the offset for the limit
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_by_phr_lst(
        sql_creator $sc,
        phrase_list $phr_lst,
        bool        $usr_tbl = false,
        bool        $or = false,
        int         $limit = sql_db::ROW_LIMIT,
        int         $page = 0
    ): sql_par
    {
        return parent::load_sql_by_phr_lst_multi($sc, $phr_lst, result::class, $usr_tbl, $or, $limit, $page);
    }

    /**
     * create an SQL statement to retrieve a list of results linked to a formula from the database
     * @param sql_creator $sc
     * @param formula $frm
     * @return sql_par
     */
    function load_sql_by_frm(sql_creator $sc, formula $frm): sql_par
    {
        $qp = new sql_par(result_list::class);
        $qp->name .= 'frm';
        $par_types = array();
        foreach (result_db::TBL_LIST_EX_STD as $tbl_typ) {
            $qp_tbl = $this->load_sql_by_frm_single($sc, $frm, $tbl_typ);
            $qp->merge($qp_tbl, true);
        }
        // take the parameters from the creator, which keeps one entry per placeholder
        // ($1 user, $2 formula) reused across the union branches; merging the per-branch
        // value lists instead would drop a parameter when the user and formula id are equal
        $qp->par = $sc->get_par();
        $qp->sql = $sc->prepare_sql($qp->sql, $qp->name, $par_types);
        return $qp;
    }

    /**
     * create the SQL statement to load the list of results calculated by the given formula
     *
     * @param sql_db $db_con the db connection object as a function parameter for unit testing
     * @param formula $frm the formula whose results should be loaded
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_by_formula(sql_db $db_con, formula $frm): sql_par
    {
        $qp = new sql_par(self::class);
        if ($frm->id() <= 0) {
            log_err('The formula id must be set to load the results of a ' . self::class,
                self::class . '->load_sql_by_formula');
            $qp->name = '';
        } else {
            $db_con->set_class(result::class);
            // overwrite the standard id field name (result_id) with the main database id field for results "group_id"
            $res = new result($this->get_user());
            $db_con->set_id_field($res->id_field());
            $qp->name .= formula_fields::FLD_ID;
            $db_con->set_name($qp->name);
            $db_con->set_fields(result_db::FLD_NAMES);
            $db_con->set_usr($this->get_user()->id);
            $db_con->add_par(sql_par_type::INT, $frm->id());
            $qp->sql = $db_con->select_by_field_list(array(formula_fields::FLD_ID));
            $qp->par = $db_con->get_par();
        }
        return $qp;
    }

    /**
     * create an SQL statement to retrieve a list of results based one of the given phrases from the database
     * similar to load_sql_by_phr_lst_multi of sandbox_value_list
     * TODO Prio 2 use a mixed id with a formula id, 2 or 6 phrase ids for the source and result value and 2 for the result only
     * TODO Prio 2 add ORDER BY (relevance of value)
     * TODO Prio 2 use LIMIT and PAGE
     *
     * @param sql_creator $sc with the target db_type set
     * @param phrase_list $phr_lst phrase list to which all related results should be loaded
     * @param bool $usr_tbl true if only the user overwrites should be loaded
     * @param bool $or true if all results related to any phrase of the list should be loaded
     * @param int $limit the number of results that should be loaded at once
     * @param int $page the offset for the limit
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_by_src(
        sql_creator $sc,
        phrase_list $phr_lst,
        bool        $usr_tbl = false,
        bool        $or = false,
        int         $limit = sql_db::ROW_LIMIT,
        int         $page = 0
    ): sql_par
    {
        $lib = new library();
        $qp = new sql_par(result::class);
        $name_ext = 'src_phr_lst';
        if ($usr_tbl) {
            $name_ext .= '_usr';
        }
        if ($or) {
            $name_ext .= '_all';
        }
        $name_count = '_p' . $phr_lst->count();
        $qp->name = $lib->class_to_name(result_list::class) . '_by_' . $name_ext . $name_count;
        $par_types = array();


        // prepare adding the parameters in order of expected usage
        $par_pos = $sc->par_count();
        $pos_phr_lst = [];
        $pos_grp_lst = [];

        // add the single phrase parameter
        foreach ($phr_lst->lst() as $phr) {
            $pos_phr_lst[] = $par_pos;
            $par_pos++;
            $par_name = $sc->par_name($par_pos);
            $spt = sql_par_type::INT_SAME;
            if ($or) {
                $spt = sql_par_type::INT_SAME_OR;
            }
            $sc->add_where_par(phrase::FLD_ID, $phr->id(), $spt, '', $par_name);
        }

        // add the phrase group parameter
        foreach ($phr_lst->lst() as $phr) {
            $pos_grp_lst[] = $par_pos;
            $par_pos++;
            $par_name = $sc->par_name($par_pos);
            $spt = sql_par_type::LIKE_KEY;
            if ($or) {
                $spt = sql_par_type::LIKE_KEY_OR;
            }
            $grp_id = new group_id();
            $sc->add_where_par(group_fields::FLD_ID, $grp_id->int2alpha_num($phr->id()), $spt, '', $par_name);
        }

        // add the user parameter
        $pos_usr = $par_pos;
        $par_pos++;
        $par_name = $sc->par_name($par_pos);
        $sc->add_where_par(user_db::FLD_ID, $this->get_user()->id, sql_par_type::INT, '', $par_name);

        // remember the parameters
        $par_lst = clone $sc->par_list();

        // loop over the possible tables where the value might be stored in this pod
        foreach (result_db::TBL_LIST as $tbl_typ) {
            $sc->reset();
            $sc->set_par_list($par_lst);
            $qp_tbl = $this->load_sql_by_phr_lst_single(
                $sc, result::class, $or, $tbl_typ,
                $pos_phr_lst, $pos_grp_lst, $pos_usr);
            $qp->merge($qp_tbl);
        }

        foreach ($qp->par as $par) {
            if (is_numeric($par)) {
                $par_types[] = sql_par_type::INT;
            } else {
                $par_types[] = sql_par_type::TEXT;
            }
        }
        $qp->sql = $sc->prepare_sql($qp->sql, $qp->name, $par_types);

        return $qp;
    }

    /**
     * create an SQL statement to retrieve a list of results linked to a phrase from the database
     * from a single table
     *     *
     * @param sql_creator $sc with the target db_type set
     * @param formula $frm if set to get all results for this phrase
     * @param array $sc_par_arr the parameters for the sql statement creation
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_by_frm_single(
        sql_creator $sc,
        formula $frm,
        array $sc_par_arr
    ): sql_par
    {
        $qp = $this->load_sql_init(
            $sc,
            result::class,
            'frm',
            $sc_par_arr,
            new sql_field_list(),
            new sql_type_list()
        );
        $sc->add_where(formula_fields::FLD_ID, $frm->id());
        // detect if the group id is numeric and if yes force the conversion to text
        $num_id = false;
        $sc_par_lst = new sql_type_list($sc_par_arr);
        if ($sc_par_lst->is_prime() or $sc_par_lst->is_main()) {
            $num_id = true;
        }
        $qp->sql = $sc->sql(0, true, false, true, $num_id);
        $qp->par = $sc->get_par();

        return $qp;
    }

    /**
     * create an SQL statement to retrieve a list of result objects by the complete id from the database
     * TODO Prio 1 load also from prime and big tables
     *
     * @param sql_creator $sc with the target db_type set
     * @param array $ids result ids that should be loaded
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
        $sc->add_where(result_fields::FLD_ID, $ids);
        $qp->sql = $sc->sql();
        $qp->par = $sc->get_par();

        return $qp;
    }


    /*
     * to review
     */

    /**
     * the common query parameter to get a list of results
     *
     * @param sql_creator $sc the sql creator instance with the target db_type already set
     * @param string $query_name the name extension to make the query name unique
     * @param sql_type $tbl_typ the table extension to force the sub table selection
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    private function load_sql(sql_creator $sc, string $query_name, sql_type $tbl_typ = sql_type::MOST): sql_par
    {
        $qp = new sql_par(self::class, new sql_type_list([$tbl_typ]));
        $qp->name .= $query_name;

        $sc->set_class(result::class, new sql_type_list(), $tbl_typ->extension());
        // overwrite the standard id field name (result_id) with the main database id field for results "group_id"
        $res = new result($this->get_user());
        $sc->set_id_field($res->id_field_list($tbl_typ));
        $sc->set_name($qp->name);

        $sc->set_usr($this->get_user()->id);
        $sc->set_fields(result_db::FLD_NAMES);
        return $qp;
    }

    /**
     * load a list of results by the phrase group e.g. the results of other users
     *
     * @param sql_creator $sc the sql creator instance with the target db_type already set
     * @param group $grp the group of phrases to select the results
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_by_grp(sql_creator $sc, group $grp): sql_par
    {
        $ext = $grp->table_type();
        $qp = $this->load_sql($sc, 'grp', $ext);
        if ($grp->is_prime()) {
            $fields = $grp->id_names();
            $values = $grp->id_lst();
            $pos = 0;
            foreach ($fields as $field) {
                $sc->add_where($field, $values[$pos], sql_par_type::INT_SMALL);
                $pos++;
            }
        } elseif ($grp->is_big()) {
            $sc->add_where(group_fields::FLD_ID, $grp->id(), sql_par_type::TEXT);
        } else {
            $sc->add_where(group_fields::FLD_ID, $grp->id());
        }
        $qp->sql = $sc->sql();
        $qp->par = $sc->get_par();
        return $qp;
    }

    /**
     * load a list of results by the source group e.g. to get the dependent results
     *
     * @param sql_creator $sc the sql creator instance with the target db_type already set
     * @param group $grp the group of phrases to select the results
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_by_src_grp(sql_creator $sc, group $grp): sql_par
    {
        $qp = $this->load_sql($sc, 'src_grp');
        if ($grp->is_prime()) {
            $sc->add_where(result_fields::FLD_SOURCE_GRP, $grp->id(), sql_par_type::TEXT);
        } elseif ($grp->is_big()) {
            $sc->add_where(result_fields::FLD_SOURCE_GRP, $grp->id(), sql_par_type::TEXT);
        } else {
            $sc->add_where(result_fields::FLD_SOURCE_GRP, $grp->id());
        }
        $qp->sql = $sc->sql();
        $qp->par = $sc->get_par();
        return $qp;
    }

    /**
     * create the SQL statement to load the results created by the given formula
     *
     * @param string $query_name symbol by what the results are selected e.g. frm
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */

    private function load_sql_init_query_par(string $query_name): sql_par
    {
        $qp = new sql_par(result::class);
        $lib = new library();
        // TODO Prio 2 shorten the code
        $ext_lst = array();
        foreach (result_db::TBL_EXT_LST as $ext) {
            $ext_lst[] = $ext->extension();
        }
        $qp->name =
            $lib->class_to_name(self::class) .
            implode("", $ext_lst) .
            '_by_' . $query_name;
        return $qp;
    }

    /**
     * list of potential table extensions where a result may be saved
     *
     * @param array $ids value ids that should be selected
     * @return array with the unique table extension where the results of the given id list may be found of the group ids
     */
    private function table_extension_list(array $ids): array
    {
        $grp_id = new group_id();
        $tbl_ext_lst = array();
        foreach ($ids as $id) {
            $tbl_ext_lst[] = $grp_id->table_extension($id, true);
        }

        return array_unique($tbl_ext_lst);
    }

    /**
     * load a list of results linked to a phrase group
     *   either of the source or the result
     *   and with or without time selection
     *
     * @param group $grp the phrase group to select the results
     * @param bool $by_source set to true to force the selection e.g. by source phrase group id
     * @return bool true if value or phrases are found
     */
    function load_by_grp(group $grp, user_message $msg, bool $by_source = false): bool
    {
        global $db_con;

        if (!$by_source) {
            $qp = $this->load_sql_by_grp($db_con->sql_creator(), $grp);
        } else {
            $qp = $this->load_sql_by_src_grp($db_con->sql_creator(), $grp);
        }
        return $this->load($qp, $msg);
    }

    /**
     * the results that depend on the number directly or by other results, each read once
     *
     * @param value_base|result $num the changed value or result (load_chain)
     * @param formula_cache $frm_cac the formulas and their results read once per value update job
     * @param user_message $msg to report a problem of the load
     * @return array the results by their key and per result key the keys of the results of the chain that it uses as
     *               the keys of a set (dependency_order)
     */
    private function dependency_graph(value_base|result $num, formula_cache $frm_cac, user_message $msg): array
    {
        $by_key = [];
        $uses = [];
        $queue = $num->res_lst_depending($frm_cac, $msg)->lst();
        foreach ($queue as $res) {
            $by_key[(string)$res->id()] = $res;
            $uses[(string)$res->id()] = [];
        }
        $head = 0;
        while ($head < count($queue)) {
            $res = $queue[$head];
            $head++;
            $key = (string)$res->id();
            foreach ($res->res_lst_depending($frm_cac, $msg)->lst() as $dep) {
                $dep_key = (string)$dep->id();
                if (!array_key_exists($dep_key, $by_key)) {
                    $by_key[$dep_key] = $dep;
                    $uses[$dep_key] = [];
                    $queue[] = $dep;
                }
                $uses[$dep_key][$key] = $key;
            }
        }
        return [$by_key, $uses];
    }


    /*
     * api
     */

    /**
     * @return string the field of the results in the list answer with each phrase once
     */
    protected function api_items_key(): string
    {
        return json_fields::RESULTS;
    }


    /*
     * im- and export
     */

    /**
     * import a list of results from a JSON array object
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
        foreach ($json_obj as $res_json) {
            $res = new result($this->get_user());
            if ($res->import_obj($res_json, $msg, $dto)) {
                $this->add($res);
            }
        }

        return $msg->is_ok();
    }


    /*
     * modify
     */

    /**
     * keep only the results whose phrases are all part of the given context, because the calculation
     * of a result uses only a number whose phrases are all part of its context, so that a page
     * gets the results of a missing operand without the results of every other phrase of the operand
     *
     * @param array $ctx_ids the phrase ids that a kept result may have e.g. the context of the results of a table
     * @return void
     */
    function filter_within_phrases(array $ctx_ids): void
    {
        $ctx_set = array_flip($ctx_ids);
        $result = [];
        foreach ($this->lst() as $res) {
            if (array_diff_key(array_flip($res->id_lst()), $ctx_set) == []) {
                $result[] = $res;
            }
        }
        $this->set_lst($result);
    }


    /*
     * info
     */

    /**
     * reports the difference to the given result list as a human-readable messages
     * @param sandbox_value_list $val_lst the list of the object to compare with
     * @param msg_id $msg_missing the message id for a missing result
     * @param msg_id $msg_additional the message id for an additional result
     * @return user_message
     */
    function diff_msg(
        sandbox_value_list $val_lst,
        msg_id             $msg_missing = msg_id::RESULT_MISSING,
        msg_id             $msg_additional = msg_id::RESULT_ADDITIONAL,
    ): user_message
    {
        return parent::diff_msg($val_lst,
            msg_id::RESULT_MISSING,
            msg_id::RESULT_ADDITIONAL);
    }


    /*
     * display
     */

    /**
     * @param ?int $limit the max number of ids to show
     * @return string one string with all names of the list
     */
    function name(?int $limit = null): string
    {
        global $debug;
        $lib = new library();

        $name_lst = array();
        if (!$this->is_empty()) {
            foreach ($this->lst() as $res) {
                $name_lst[] = $res->name();
            }
        }

        if ($debug > 10) {
            $result = '"' . implode('","', $name_lst) . '"';
        } else {
            $result = '"' . implode('","', array_slice($name_lst, 0, 7));
            if (count($name_lst) > 8) {
                $result .= ' ... total ' . $lib->dsp_count($this->lst());
            }
            $result .= '"';
        }
        return $result;
    }

    /**
     * return a list of the formula result names
     */
    function names(bool $ignore_excluded = false, ?int $limit = null): array
    {
        $result = array();
        $lib = new library();
        if (!$this->is_empty()) {
            foreach ($this->lst() as $res) {
                $result[] = $res->name($ignore_excluded);

                // check user consistency (can be switched off once the program ist stable)
                if (!isset($res->usr)) {
                    log_err('The user of a formula result list element differs from the list user.', 'res_lst->names', 'The user of "' . $res->name() . '" is missing, but the list user is "' . $this->get_user()->name . '".', (new Exception)->getTraceAsString(), $this->get_user());
                } elseif ($res->usr <> $this->get_user()) {
                    log_err('The user of a formula result list element differs from the list user.', 'res_lst->names', 'The user "' . $res->usr->name . '" of "' . $res->name() . '" does not match the list user "' . $this->get_user()->name . '".', (new Exception)->getTraceAsString(), $this->get_user());
                }
            }
        }
        log_debug('res_lst->names (' . $lib->dsp_array($result) . ')');
        return $result;
    }


    /*
     * create functions - build new results
     */

    /*
     * TODO Prio 2 check
     * add all formula results to the list for ONE formula based on
     * - the word assigned to the formula ($phr_id)
     * - the word that are used in the formula ($frm_phr_ids)
     * - the formula ($frm_row) to provide parameters, but not for selection
     * - the user ($this->get_user()->id) to filter the results
     * and request on formula result for each word group
     * e.g. the formula is assigned to company ($phr_id) and the "operating income" formula result should be calculated
     *      so sales and Cost are words of the formula
     *      if sales and Cost for 2016 and 2017 and EUR and CHF are in the database for one company (e.g. ABB)
     *      the "ABB" "operating income" for "2016" and "2017" should be calculated in "EUR" and "CHF"
     *      so the result would be to add 4 results to the list:
     *      1. calculate "operating income" for "ABB", "EUR" and "2016"
     *      2. calculate "operating income" for "ABB", "CHF" and "2016"
     *      3. calculate "operating income" for "ABB", "EUR" and "2017"
     *      4. calculate "operating income" for "ABB", "CHF" and "2017"
     * TODO Prio 2 check if a value is used in the formula
     *       exclude the time word and if needed loop over the time words
     *       if the value has been update, create a calculation request
     * ex zuc_upd_lst_val
    function add_frm_val(int $phr_id, $frm_phr_ids, $frm_row, $usr_id)
    {
        $lib = new library();
        log_debug($phr_id . ',' . $lib->dsp_array($frm_phr_ids) . ',u' . $this->get_user()->id() . ')');

        global $debug;

        $result = array();

        // temp utils the call is reviewed
        $phr = new phrase($this->usr);
        $phr->load_by_id($phr_id);

        $val_lst = new value_list($this->usr);
        $value_lst = $val_lst->load_frm_related_grp_phrases($phr_id, $frm_phr_ids, $this->get_user()->id());

        foreach (array_keys($value_lst) as $val_id) {
            // maybe use for debugging
            if ($debug > 0) {
                $debug_txt = "";
                $debug_phr_ids = $value_lst[$val_id][1];
                foreach ($debug_phr_ids as $debug_phr_id) {
                    $debug_phr = new phrase($this->usr);
                    $debug_phr->load_by_id($debug_phr_id);
                    $debug_txt .= ", " . $debug_phr->name();
                }
            }
            log_debug('calc ' . $frm_row['formula_name'] . ' for ' . $phr->name() . ' (' . $phr_id . ')' . $debug_txt);

            // get the group words
            $phr_ids = $value_lst[$val_id][1];
            // add the formula assigned word if needed
            if (!in_array($phr_id, $phr_ids)) {
                $phr_ids[] = $phr_id;
            }

            // build the single calculation request
            $calc_row = array();
            $calc_row[url_var::SESSION_USER_ID] = $this->get_user()->id();
            $calc_row['frm_id'] = $frm_row[formula_fields::FLD_ID];
            $calc_row['frm_name'] = $frm_row[formula_fields::FLD_NAME];
            $calc_row['frm_text'] = $frm_row[formula_fields::FLD_FORMULA_TEXT];
            $calc_row['trm_ids'] = $phr_ids;
            $result[] = $calc_row;
        }

        log_debug('number of results added (' . $lib->dsp_count($result) . ')');
        return $result;
    }
*/

    /**
     * add all formula results to the list that may needs to be updated if a formula is updated for one user
     * TODO Prio 2 only request the user-specific calculation if needed
     */
    function frm_upd_lst_usr(
        formula $frm,
                $phr_lst_frm_assigned,
                $phr_lst_frm_used,
                $phr_grp_lst_used,
                $usr,
                $last_msg_time,
                $collect_pos): job_list
    {
        $lib = new library();
        log_debug('res_lst->frm_upd_lst_usr(' . $frm->name() . ',fat' . $phr_lst_frm_assigned->name() . ',ft' . $phr_lst_frm_used->name() . ',' . $usr->name . ')');
        $result = new job_list($usr);
        $added = 0;

        // TODO Prio 2 check if the assigned words are different for the user

        // TODO Prio 2 check if the formula words are different for the user

        // TODO Prio 2 check if the assigned words, formula words OR the user has different values or results

        // TODO Prio 2 filter the words if just a value has been updated
        /*    if (!empty($val_wrd_lst)) {
              zu_debug('res_lst->frm_upd_lst_usr -> update related words ('.implode(",",$val_wrd_lst).')');
              $used_word_ids = array_intersect($is_word_ids, array_keys($val_wrd_lst));
              zu_debug('res_lst->frm_upd_lst_usr -> needed words ('.implode(",",$used_word_ids).' instead of '.implode(",",$is_word_ids).')');
            } else {
              $used_word_ids = $is_word_ids;
            } */

        // create the calc request
        foreach ($phr_grp_lst_used->phr_lst_lst as $phr_lst) {
            // remove the formula words from the word group list
            log_debug('remove the formula words "' . $phr_lst->name() . '" from the request word list ' . $phr_lst->name());
            //$phr_lst->remove_wrd_lst($phr_lst_frm_used);
            $phr_lst->diff($phr_lst_frm_used);
            log_debug('removed ' . $phr_lst->name() . ')');

            // remove double requests

            if (!$phr_lst->is_empty()) {
                $calc_request = new job($usr);
                $calc_request->frm = $frm;
                $calc_request->phr_lst = $phr_lst;
                $result->add($calc_request);
                log_debug('request "' . $frm->name() . '" for "' . $phr_lst->name() . '"');
                $added++;
            }
        }

        // loop over the word categories assigned to the formulas
        // get the words where the formula is used including the based on the assigned word e.g. company or year
        //$sql_result = zuf_wrd_lst ($frm_lst->ids, $this->get_user()->id());
        //zu_debug('res_lst->frm_upd_lst_usr -> number of formula assigned words '. mysqli_num_rows ($sql_result));
        //while ($frm_row = mysqli_fetch_array($sql_result, MySQLi_ASSOC)) {
        //zu_debug('res_lst->frm_upd_lst_usr -> formula '.$frm_row['formula_name'].' ('.$frm_row['resolved_text'].') linked to '.zut_name($frm_row['word_id'], $this->get_user()->id()));

        // also use the formula for all related words e.g. if the formula should be used for "company" use it also for "ABB"
        //$is_word_ids = zut_ids_are($frm_row['word_id'], $this->get_user()->id()); // should later be taken from the original array to increase speed

        // include also the main word in the testing
        //$is_word_ids[] = $frm_row['word_id'];

        /*
        $used_word_lst = New word_list;
        $used_word_lst->ids    = $used_word_ids;
        $used_word_lst->usr_id = $this->get_user()->id();
        $used_word_lst->load ();

        // loop over the words assigned to the formulas
        zu_debug('the formula "'.$frm_row['formula_name'].'" is assigned to "'.zut_name($frm_row['word_id'], $this->get_user()->id).'", which are '.implode(",",$used_word_lst->names_linked()));
        foreach ($used_word_ids AS $phr_id) {
          $special_frm_phr_ids = array();

          if (zuf_has_verb($frm_row[url_var::USER_EXPRESSION], $this->get_user()->id)) {
            // special case
            zu_debug('res_lst->frm_upd_lst_usr -> formula has verb ('.$frm_row[url_var::USER_EXPRESSION].')');
          } else {

            // include all results of the underlying formulas
            $all_frm_ids = zuf_frm_ids ($frm_row[url_var::USER_EXPRESSION], $this->get_user()->id);

            // get fixed / special formulas
            $frm_ids = array();
            foreach ($all_frm_ids as $chk_frm_id) {
              if (zuf_is_special ($chk_frm_id, $this->get_user()->id)) {
                $special_frm_phr_ids = $frm_upd_lst_frm_special ($chk_frm_id, $frm_row[url_var::USER_EXPRESSION], $this->get_user()->id, $phr_id);

                //get all values related to the words
              } else {
                $frm_ids[] = $chk_frm_id;
              }
            }

            // include the results of the underlying formulas, but only the once related to one of the words assigned to the formula
            $result_res = zuc_upd_lst_res($val_wrd_lst, $phr_id, $frm_ids, $frm_row, $this->get_user()->id);
            $result = array_merge($result, $result_res);

            // get all values related to assigned word and to the formula words
            // and based on this value get the unique word list
            // e.g. if the formula text contains the word "sales" all values that are related to sales should be taken into account
            //      $frm_phr_ids is the list of words for the value selection, so in this case it would contain "sales"
            $frm_phr_ids = zuf_phr_ids ($frm_row[url_var::USER_EXPRESSION], $this->get_user()->id);
            zu_debug('res_lst->frm_upd_lst_usr -> frm_phr_ids1 ('.implode(",",$frm_phr_ids).')');

            // add word words for the special formulas
            // e.g. if the formula text contains the special word "prior" and the formula is linked to "year" and "2016" is a "year"
            //      than the "prior" of "2016" is "2015", so the word "2015" should be included in the value selection
            $frm_phr_ids = array_unique (array_merge ($frm_phr_ids, $special_frm_phr_ids));
            $frm_phr_ids = array_filter($frm_phr_ids);
            zu_debug('res_lst->frm_upd_lst_usr -> frm_phr_ids2 ('.implode(",",$frm_phr_ids).')');

            $result_val = $this->add_frm_val($phr_id, $frm_phr_ids, $frm_row, $this->get_user()->id);
            // $result_val = zuc_upd_lst_val($phr_id, $frm_phr_ids, $frm_row, $this->get_user()->id);
            $result = array_merge($result, $result_val);

            // show the user the progress every two seconds
            $last_msg_time = zuc_upd_lst_msg($last_msg_time, $collect_pos, mysqli_num_rows($sql_result));
            $collect_pos++;

            Sample:
            update "sales" "water" "annual growth rate"
            -> get the formulas where any of the value words is used (zuv_frm_lst )
            -> formula "yearly forecast "estimate" "next" = "this" * (1 + "annual growth rate")" because "water" OR "annual growth rate" used
            -> get the list of words of the updated value not used in the formula e.g. "sales" "Water" ($val_wrd_ids_ex_frm_wrd)
            -> get all values linked to the word list e.g. "sales" AND "Water" (zuv_lst_of_wrd_ids -> $val_lst_of_wrd_ids)
            -> get the word list for each value excluding the word used in the formula e.g. "Nestlé" "sales" "Water" "2016" and  "Nestlé" "sales" "Water" "2017" ($val_wrd_lst_ex_frm_wrd)
            -> calculate the formula result for each word list (zuc_frm)
            -> return the list of formula results e.g. "Nestlé" "sales" "Water" "2018" "estimate" that have been updated or created ($frm_result_upd_lst)
            -> r) check in which formula the formula results are used
            -> formula "yearly forecast "estimate" "next" = "this" * (1 + "annual growth rate"), because the formula is linked to year and 2018 is a year
            -> calculate the formula result for each word list of the formula result
            -> return the list of formula results e.g. "Nestlé" "sales" "Water" "2019" "estimate"
            -> repeat at r)

          }
        }  */
        //}

        //print_r($result);
        log_debug($lib->dsp_count($result->lst()));
        return $result;
    }

    /**
     * get the result that needs to be recalculated if one formula has been updated
     * TODO Prio 2 should returns a job_list with all formula results that may need to be updated if a formula is updated
     * @param formula $frm - the formula that has been updated
     * @param int $trm_id the id of the term from which the update has been triggered; it seeds the
     *                    list of the "following" terms like "prior" or "next" of the formula
     * $usr - to define which user view should be updated
     */
    function frm_upd_lst(formula $frm, user_message $msg, int $trm_id): job_list
    {
        log_debug('add ' . $frm->dsp_id() . ' to queue ...');

        // to inform the user about the progress
        $last_msg_time = microtime(true); // the start time
        $collect_pos = 0;        // to calculate the progress in percent

        $result = null;

        // get a list of all words and triples where the formula should be used (assigned words)
        // including all child phrases that should also be included in the assignment e.g. for "year" include "2018"
        // e.g. if the formula is assigned to "company" and "ABB is a company" include ABB in the phrase list
        // check in frm_upd_lst_usr only if the user has done any modifications that may influence the word list
        $phr_lst_frm_assigned = $frm->assign_phr_lst();
        log_debug('formula "' . $frm->name() . '" is assigned to ' . $phr_lst_frm_assigned->dsp_name() . ' for user ' . $phr_lst_frm_assigned->get_user()->name . '');

        // get a list of all words, triples, formulas and verbs used in the formula
        // e.g. for the formula "net profit" the word "sales" & "cost of sales" is used
        // for formulas the formula word is used
        $exp = $frm->expression($msg);
        $phr_lst_frm_used = $exp->phr_verb_lst($msg);
        log_debug('formula "' . $frm->name() . '" uses ' . $phr_lst_frm_used->name_linked() . ' (taken from ' . $frm->usr_text . ')');

        // get the list of predefined "following" phrases/formulas like "prior" or "next"
        // starting from the term from which the update has been triggered
        $trm_lst_start = new term_list($this->get_user());
        $trm_start = new term($this->get_user());
        $trm_start->load_by_id($trm_id, $msg);
        $trm_lst_start->add($trm_start);
        $trm_lst_start = $frm->load_exp_terms($msg, $trm_lst_start, $exp);
        $phr_lst_preset_following = $exp->terms_following($msg, $trm_lst_start);
        $frm_lst_preset_following = $exp->element_special_following_frm($msg, $trm_lst_start);

        // combine all used predefined phrases/formulas
        $phr_lst_preset = $phr_lst_preset_following;
        $frm_lst_preset = $frm_lst_preset_following;
        if (!empty($phr_lst_preset->lst())) {
            log_debug('predefined are ' . $phr_lst_preset->dsp_name());
        }

        // exclude the special elements from the phrase list to avoid double usage
        $phr_lst_frm_used->remove_terms($phr_lst_preset);
        if ($phr_lst_preset->dsp_name() <> '""') {
            log_debug('Excluding the predefined phrases ' . $phr_lst_preset->dsp_name() . ' the formula uses ' . $phr_lst_frm_used->dsp_name());
        }

        // convert the special formulas to normal phrases e.g. use "2018" instead of "this" if the formula is assigned to "year"
        foreach ($frm_lst_preset_following->lst() as $frm_special) {
            $frm_special->load($msg);
            log_debug('get preset phrases for formula ' . $frm_special->dsp_id() . ' and phrases ' . $phr_lst_frm_assigned->dsp_name());
            $phr_lst_preset = $frm_special->special_phr_lst($phr_lst_frm_assigned);
            log_debug('got phrases ' . $phr_lst_preset->dsp_id());
        }
        log_debug('the used ' . $phr_lst_frm_used->name_linked() . ' are taken from ' . $frm->usr_text);
        if ($phr_lst_preset->dsp_name() <> '""') {
            log_debug('the used predefined formulas ' . $frm_lst_preset->name() . ' leading to ' . $phr_lst_preset->dsp_name());
        }

        // get the formula phrase name and the formula result phrases to exclude them already in the result phrase selection to avoid loops
        // e.g. to calculate the "increase" of "ABB,sales" the formula results for "ABB,sales,increase" should not be used
        //      because the "increase" of an "increase" is a gradient not an "increase"

        /*
        // get the phrase name of the formula e.g. "increase"
        if (!isset($frm->name_wrd)) {
            $frm->load_wrd();
        }
        */
        $phr_frm = $frm->name_phr;
        log_debug('For ' . $frm->usr_text . ' formula results with the name ' . $phr_frm->name() . ' should not be used for calculation to avoid loops');

        // get the phrase name of the formula e.g. "percent"
        $exp = $frm->expression($msg);
        $phr_lst_res = $exp->load_result_phrases($msg);
        if (isset($phr_lst_res)) {
            log_debug('For ' . $frm->usr_text . ' formula results with the result phrases ' . $phr_lst_res->dsp_name() . ' should not be used for calculation to avoid loops');
        }

        // depending on the formula setting (all words or at least one word)
        // create a result list with all needed word combinations
        // TODO Prio 2 this get all results that
        // 1. have at least one assigned word and one formula word (one of each)
        // 2. remove all assigned words and formula words from the value word list
        // 3. aggregate the word list for all results
        // this is a kind of word group list, where for each word group list several results are possible,
        // because there may be one value and several results for the same word group
        log_debug('get all results used in the formula ' . $frm->usr_text . ' that are related to one of the phrases assigned ' . $phr_lst_frm_assigned->dsp_name());
        $phr_grp_lst_val = new group_list($this->get_user()); // by default the calling user is used, but if needed the value for other users also needs to be updated
        $phr_lst = new phrase_list($this->get_user());
        $phr_lst->add($phr_frm);
        $phr_grp_lst_val->get_by_val_with_one_phr_each($phr_lst_frm_assigned, $phr_lst_frm_used, $phr_lst, $phr_lst_res, $msg);
        $phr_grp_lst_val->get_by_res_with_one_phr_each($phr_lst_frm_assigned, $phr_lst_frm_used, $phr_lst, $phr_lst_res, $msg);
        $phr_grp_lst_val->get_by_val_special($phr_lst_frm_assigned, $phr_lst_preset, $phr_lst, $phr_lst_res, $msg); // for predefined formulas ...
        $phr_grp_lst_val->get_by_res_special($phr_lst_frm_assigned, $phr_lst_preset, $phr_lst, $phr_lst_res, $msg); // ... such as "this"
        $phr_grp_lst_used = clone $phr_grp_lst_val;

        // first calculate the standard results for all user and then the user-specific results
        // than loop over the users and check if the user has changed any value, formula or formula assignment
        $usr_lst = new user_list($this->get_user());
        $usr_lst->load_active($msg);

        $lib = new library();
        log_debug('active users (' . $lib->dsp_array($usr_lst->names()) . ')');
        foreach ($usr_lst->lst() as $usr) {
            // check
            $usr_calc_needed = False;
            if ($usr->id == $this->get_user()->id) {
                $usr_calc_needed = true;
            }
            if ($this->get_user()->id == 0 or $usr_calc_needed) {
                log_debug('update results for user: ' . $usr->name . ' and formula ' . $frm->name());

                $result = $this->frm_upd_lst_usr($frm, $phr_lst_frm_assigned, $phr_lst_frm_used, $phr_grp_lst_used, $usr, $last_msg_time, $collect_pos);
            }
        }

        //flush();
        log_debug($lib->dsp_count($result->lst()));
        return $result;
    }

    function get_first(user_message $msg): result
    {
        $result = new result($this->get_user());
        if (!$this->is_empty()) {
            $result = $this->get_by_key(0, $msg);
        }
        return $result;
    }

    /**
     * create a list of all formula results that needs to be updated if a value is updated
     */
    function val_upd_lst($val, $usr)
    {
        // check if the default value has been updated and if yes, update the default value
        // get all results
    }

    /**
     * load all results related to one value, i.e. the results that use the phrases of the value
     * e.g. the results shown in the results column of the value default page
     * (see value::load_results_related)
     * TODO Prio 2 review: split the backend and frontend part
     *              target is: if a value is changed, what needs to be updated?
     *
     * @param value_base $val the value whose results should be loaded
     * @param user_message $msg to collect the loading problems for the requesting user
     * @return bool true if loading has been successful
     */
    function load_by_val(value_base $val, user_message $msg): bool
    {
        $phr_lst = $val->phr_lst();
        return $this->load_by_phrase_list($phr_lst, $msg);
    }

    /**
     * add one result to the result list, but only if it is not yet part of the phrase list
     * @param result|value_base|null $val_to_add the calculation result that should be added to the list
     * @param bool $allow_duplicates true if e.g. the group id is not yet set but the value should nevertheless be added
     * @returns bool true the result has been added
     */
    function add(result|value_base|null $val_to_add, bool $allow_duplicates = false): bool
    {
        $result = false;
        log_debug($val_to_add->dsp_id());
        if (!in_array($val_to_add->id(), $this->ids())) {
            if ($val_to_add->id() <> 0) {
                $this->add_obj($val_to_add);
                $result = true;
            }
        } else {
            log_debug($val_to_add->dsp_id() . ' not added, because it is already in the list');
        }
        return $result;
    }

    /**
     * add a result to the list without checking for duplicates
     * used by the json import where the result has no db id yet
     * @param result|null $res_to_add the result object to be added to the list
     */
    function add_result_direct(?result $res_to_add): void
    {
        if ($res_to_add != null) {
            $lst = $this->lst();
            $lst[] = $res_to_add;
            $this->set_lst($lst);
        }
    }

    /**
     * save all pre-calculated results of this list to the database
     * the formulas and the phrase groups must already exist in the database
     * so this function is called after the formula save in data_object::save
     *
     * @param user_message $msg the message that should be shown to the user in case something went wrong
     * @param import $imp the import object that holds the progress display
     * @param float $est_per_sec the expected number of results that can be saved per second
     * @return bool true if every result has been saved without error
     */
    function save(user_message $msg, import $imp, float $est_per_sec = 0.0): bool
    {
        if ($this->is_empty()) {
            log_info('no results to save');
        } else {
            $i = 0;
            $imp->step_start(msg_id::SAVE, result::class);
            foreach ($this->lst() as $res) {
                if ($res->grp()->id() == 0) {
                    $res->set_grp($res->grp()->phrase_list()->get_grp_id($msg, false));
                }
                // a message per result, so that an issue of one result does not prevent the next one from being saved
                $res_usr_msg = $msg->clone_reset();
                $res->save($res_usr_msg);
                $msg->merge($res_usr_msg);
                $i++;
                $imp->display_progress($i, $est_per_sec, $res->dsp_id());
            }
            $imp->step_end($i);
        }
        return $msg->is_ok();
    }

    /**
     * combine two calculation queues
     */
    function merge(result_list $lst_to_merge): result_list
    {
        log_debug($lst_to_merge->dsp_id() . ' to ' . $this->dsp_id());
        if (!$lst_to_merge->is_empty()) {
            foreach ($lst_to_merge->lst() as $new_res) {
                log_debug('add ' . $new_res->dsp_id());
                $this->add($new_res);
            }
        }
        log_debug('to ' . $this->dsp_id());
        return $this;
    }

}