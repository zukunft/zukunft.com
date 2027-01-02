<?php

/*

    model/sandbox/sandbox_value_list.php - the superclass for the value and result lists
    ------------------------------------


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

namespace Zukunft\ZukunftCom\main\php\cfg\sandbox;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;

include_once paths::MODEL_SANDBOX . 'sandbox_list.php';

include_once paths::DB . 'sql.php';
include_once paths::DB . 'sql_creator.php';
include_once paths::DB . 'sql_db.php';
include_once paths::DB . 'sql_field_list.php';
include_once paths::DB . 'sql_par.php';
include_once paths::DB . 'sql_par_type.php';
include_once paths::DB . 'sql_type_list.php';
//include_once paths::MODEL_FORMULA . 'formula.php';
//include_once paths::MODEL_FORMULA . 'formula_db.php';
//include_once paths::MODEL_GROUP . 'group_db.php';
//include_once paths::MODEL_GROUP . 'group_id.php';
//include_once paths::MODEL_GROUP . 'result_id.php';
include_once paths::MODEL_PHRASE . 'phr_ids.php';
//include_once paths::MODEL_PHRASE . 'phrase.php';
//include_once paths::MODEL_PHRASE . 'phrase_list.php';
//include_once paths::MODEL_RESULT . 'result.php';
//include_once paths::MODEL_RESULT . 'result_db.php';
//include_once paths::MODEL_RESULT . 'result_list.php';
//include_once paths::MODEL_USER . 'user.php';
//include_once paths::MODEL_USER . 'user_db.php';
//include_once paths::MODEL_USER . 'user_message.php';
//include_once paths::MODEL_VALUE . 'value.php';
//include_once paths::MODEL_VALUE . 'value_db.php';
//include_once paths::MODEL_VALUE . 'value_base.php';
//include_once paths::MODEL_VALUE . 'value_list.php';
//include_once paths::MODEL_VALUE . 'value_text.php';
//include_once paths::MODEL_VALUE . 'value_time.php';
//include_once paths::MODEL_VALUE . 'value_geo.php';
include_once paths::SHARED_ENUM . 'messages.php';
include_once paths::SHARED . 'group_id_url.php';
include_once paths::SHARED . 'json_fields.php';
include_once paths::SHARED . 'library.php';
include_once paths::SHARED_CONST_FIELDS . 'formula_fields.php';
include_once paths::SHARED_CONST_FIELDS . 'group_fields.php';
include_once paths::SHARED_TYPES . 'api_type_list.php';

use Zukunft\ZukunftCom\main\php\cfg\db\sql;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_field_list;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type_list;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_db;
use Zukunft\ZukunftCom\main\php\cfg\group\group_db;
use Zukunft\ZukunftCom\main\php\cfg\group\group_id;
use Zukunft\ZukunftCom\main\php\cfg\group\result_id;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phr_ids;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\cfg\result\result;
use Zukunft\ZukunftCom\main\php\cfg\result\result_db;
use Zukunft\ZukunftCom\main\php\cfg\result\result_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_db;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\cfg\value\value_base;
use Zukunft\ZukunftCom\main\php\cfg\value\value_db;
use Zukunft\ZukunftCom\main\php\cfg\value\value_geo;
use Zukunft\ZukunftCom\main\php\cfg\value\value_list;
use Zukunft\ZukunftCom\main\php\cfg\value\value_text;
use Zukunft\ZukunftCom\main\php\cfg\value\value_time;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\group_id_url;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\const\fields\formula_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\group_fields;
use Zukunft\ZukunftCom\main\php\shared\types\api_type_list;

class sandbox_value_list extends sandbox_list
{

    /*
     * object vars
     */

    // speed versus memory var for fast getting a value of the list
    private array $name_hash = [];
    private bool $name_hash_dirty = true;
    // true if a paged load has filled its page, so that the caller asks for the next page (see load_by_phr_lst_multi)
    public bool $has_next_page = false;
    // the number of rows of the last load, also of the excluded rows and the rows that could not be mapped, which the
    // list does not keep, so that a page with such a row still counts as full
    protected int $rows_read = 0;


    /*
     * construct and map
     */

    function __construct(user $usr, array $lst = [])
    {
        parent::__construct($usr, $lst);
    }

    /**
     * map a figure list api json to this model figure list object
     * @param array $api_json the api array with the figures that should be mapped
     * @param user_message $msg if the mapping is incomplete, the human-readable message what happened and how to solve it
     * @return bool true if the mapping has been completed successfully
     */
    function api_mapper(array $api_json, user_message $msg): bool
    {
        foreach ($api_json as $json_val) {
            if (array_key_exists(json_fields::NUMBER, $json_val)) {
                $val = new value($this->get_user());
            } elseif (array_key_exists(json_fields::TIME_VALUE, $json_val)) {
                $val = new value_time($this->get_user());
            } elseif (array_key_exists(json_fields::TEXT_VALUE, $json_val)) {
                $val = new value_text($this->get_user());
            } elseif (array_key_exists(json_fields::GEO_VALUE, $json_val)) {
                $val = new value_geo($this->get_user());
            } else {
                $val = new value($this->get_user());
                // as text, because a message var is a string
                $msg->add(msg_id::IMPORT_VALUE_FORMAT_NOT_KNOWN, [
                    msg_id::VAR_JSON_TEXT => json_encode($json_val)
                ]);
            }
            if ($val->api_mapper($json_val, $msg)) {
                $this->add($val);
            }
        }

        return $msg->is_ok();
    }


    /*
     * set and get
     */

    /**
     * @return array with the value group names
     */
    function name_lst(): array
    {
        $lst = array();
        if ($this->name_hash_dirty) {
            if ($this->count() > 0) {
                foreach ($this->lst() as $val) {
                    // use only valid ids
                    $name = $val->grp()->name();
                    if ($name <> '') {
                        $lst[] = $val->grp()->name();
                    }
                }
            }
            asort($lst);
            $this->name_hash = $lst;
            $this->name_hash_dirty = false;
        }
        return $this->name_hash;
    }

    /**
     * to be called after the lists have been updated
     * but the index list have not yet been updated
     */
    protected function set_hash_dirty(): void
    {
        $this->name_hash_dirty = true;
        parent::set_hash_dirty();
    }


    /*
     * load
     */

    /**
     * if $or is false or null
     * load a list of values or results that are linked to each phrase of the given list
     * e.g. for "city", "inhabitants" and "increase" all yearly increases of city inhabitants are returned
     *      to get the inhabitants of the cities itself first get a phrase list of all cities
     *
     * if $or is true
     * load a list of values that are related to at least one phrase of the given list
     *  e.g. for "Zurich (city)" and "Geneva (city)" all values related to the two cities are returned
     *
     *  TODO Prio 2 replace return bool with user message e.g. to be able to return to the user
     *       "no values found, click here to search for values linked to any word of the list"
     *       or "... click here for related words"
     *
     * @param phrase_list $phr_lst phrase list to which all related values should be loaded
     * @param string $class the value or result class name
     * @param bool $or if true all values are returned that are linked to any phrase of the list
     * @param int $limit the number of values that should be loaded at once
     * @param int $page the offset for the limit
     * @param bool $paged true if the caller loads the next page while has_next_page is set, e.g. the api of a list
     *                    answer; false to report a list that fills the limit to the user, because it misses rows
     * @return bool true if at least one result have been loaded
     */
    function load_by_phr_lst_multi(
        phrase_list $phr_lst,
        user_message $msg, string      $class = value::class,
        bool        $or = false,
        int         $limit = sql_db::ROW_MAX,
        int         $page = 0,
        bool        $paged = false
    ): bool
    {
        global $db_con;
        global $sys;

        if ($phr_lst->is_empty()) {
            log_warning("At lease one phrase should be given to load a value list");
        } else {
            log_debug($phr_lst->dsp_id());
        }
        $sc = $db_con->sql_creator();
        $qp = $this->load_sql_by_phr_lst_multi($sc, $phr_lst, $class, false, $or, $limit, $page);
        // the status line of a slow read names its phrases e.g. '"PV capacity" ... and 306 more'
        $sys->times->start_read($phr_lst->names());
        // a load that stops before the read counts no row
        $this->rows_read = 0;
        $result = $this->load($qp, $msg);
        $sys->times->end_read();
        // the rows of the database and not the kept objects, because e.g. an excluded row makes the page short
        // although a next page exists
        $is_full = ($limit > 0 and $this->rows_read >= $limit);
        $this->has_next_page = ($paged and $is_full);
        // the rows after the limit are only missing if nobody loads the next page
        if ($is_full and !$paged) {
            $msg->add_finding_with_vars(msg_id::LIST_ROW_LIMIT_REACHED, [
                msg_id::VAR_CLASS_NAME => library::class_to_name_translated($class),
                msg_id::VAR_COUNTER => $limit
            ]);
        }
        return $result;
    }

    /**
     * create an SQL statement to retrieve a list of values by a list of phrases from the database
     * return all values that match at least one phrase of the list, sorted by the key of the row
     * TODO Prio 2 sort by the relevance of the value
     *
     * @param sql_creator $sc with the target db_type set
     * @param phrase_list $phr_lst phrase list to which all related values should be loaded
     * @param string $class the value or result class name
     * @param bool $usr_tbl true if only the user overwrites should be loaded
     * @param bool $or true if all values related to any phrase of the list should be loaded
     * @param int $limit the number of values that should be loaded at once
     * @param int $page the offset for the limit
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_by_phr_lst_multi(
        sql_creator $sc,
        phrase_list $phr_lst,
        string      $class = value::class,
        bool        $usr_tbl = false,
        bool        $or = false,
        int         $limit = sql_db::ROW_LIMIT,
        int         $page = 0
    ): sql_par
    {
        // differences between value and result list
        $list_class = value_list::class;
        $tbl_lst = value_db::TBL_LIST;
        if ($class !== value::class) {
            $list_class = result_list::class;
            $tbl_lst = result_db::TBL_LIST;
        }

        $lib = new library();
        $qp = new sql_par($class);
        $name_ext = 'phr_lst';
        if ($usr_tbl) {
            $name_ext .= '_usr';
        }
        if ($or) {
            $name_ext .= '_all';
        }
        $name_count = '_p' . $phr_lst->count();
        $qp->name = $lib->class_to_name($list_class) . '_by_' . $name_ext . $name_count;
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

        // add the phrase group parameter: a value of any phrase by one pattern of all keys, because the database
        // matches each pattern with each row e.g. 538 patterns took 9.7 s and one 0.1 s on 6400 rows
        $grp_id = new group_id();
        $keys = array_map(fn($phr) => $grp_id->int2alpha_num($phr->id()), $phr_lst->lst());
        if ($or and $keys != []) {
            $keys = [implode(group_id_url::KEY_OR, $keys)];
        }
        foreach ($keys as $key) {
            $pos_grp_lst[] = $par_pos;
            $par_pos++;
            $par_name = $sc->par_name($par_pos);
            $spt = sql_par_type::LIKE_KEY;
            if ($or) {
                $spt = sql_par_type::LIKE_KEY_OR;
            }
            $sc->add_where_par(group_fields::FLD_ID, $key, $spt, '', $par_name);
        }

        // add the user parameter
        $pos_usr = $par_pos;
        $par_pos++;
        $par_name = $sc->par_name($par_pos);
        $sc->add_where_par(user_db::FLD_ID, $this->get_user()->id, sql_par_type::INT, '', $par_name);

        // remember the parameters
        $par_lst = clone $sc->par_list();

        // loop over the possible tables where the value might be stored in this pod
        foreach ($tbl_lst as $tbl_typ) {
            $sc->reset();
            $sc->set_par_list($par_lst);
            $qp_tbl = $this->load_sql_by_phr_lst_single(
                $sc, $class, $or, $tbl_typ,
                $pos_phr_lst, $pos_grp_lst, $pos_usr);
            $qp->merge($qp_tbl);
        }
        // the union is sorted by its key, so that a list that fills the limit is cut the same in every run
        $qp->sql .= ' ' . sql::ORDER_BY . ' ' . implode(', ', $this->union_order_fields($class));
        // the limit belongs to the union and not to one of its branches, so it is added after the
        // loop and its two parameters are the last ones, which is what get_page() assumes
        $sc->set_page($limit, $page);
        $qp->par = array_merge($qp->par, array_slice($sc->get_par(), -2));
        $qp->sql .= $sc->get_page();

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
     * the key of a row of the union of all value or result tables: the group id of a row of a
     * group table, the phrase ids of a row of a prime or main table and for a result the formula
     *
     * @param string $class the value or result class name
     * @return array the field names that sort the union in a unique order
     */
    private function union_order_fields(string $class): array
    {
        $max_phr = group_id::PRIME_PHRASES_STD;
        $frm_flds = [];
        if ($class !== value::class) {
            $max_phr = result_id::MAIN_PHRASES_ALL;
            $frm_flds = [formula_fields::FLD_ID];
        }
        $result = [group_fields::FLD_ID];
        for ($i = 1; $i <= $max_phr; $i++) {
            $result[] = phrase::FLD_ID . '_' . $i;
        }
        return [...$result, ...$frm_flds];
    }

    /**
     * create an SQL statement to retrieve a list of values linked to a phrase from the database
     * from a single table
     *     *
     * @param sql_creator $sc with the target db_type set
     * @param string $class the value or result class name
     * @param bool $or true if all values related to any phrase of the list should be loaded
     * @param array $sc_par_lst the parameters for the sql statement creation
     * @param array $phr_pos_lst list of array keys of the query parameter for the phrase id
     * @param array $grp_pos_lst list of array keys of the query parameter for the phrase id as group id
     * @param int $usr_pos the array key of the query parameter for the user id
     * @param int $frm_pos the array key of the query parameter for the user id
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_by_phr_lst_single(
        sql_creator $sc,
        string      $class,
        bool        $or,
        array       $sc_par_lst,
        array       $phr_pos_lst,
        array       $grp_pos_lst,
        int         $usr_pos,
        int         $frm_pos = 0
    ): sql_par
    {
        $qp = $this->load_sql_init(
            $sc,
            $class,
            'phr',
            $sc_par_lst,
            $sc->par_list(),
            new sql_type_list(),
            $usr_pos);
        if ($this->is_prime($sc_par_lst)) {
            $max_phr = group_id::PRIME_PHRASES_STD;
            if (($class == result::class
                    or $class == result_list::class) and $this->is_std($sc_par_lst)) {
                $max_phr = result_id::PRIME_PHRASES_STD;
                if ($frm_pos != 0) {
                    $sc->add_where_no_par(
                        '', formula_fields::FLD_ID, sql_par_type::INT_SAME, $frm_pos);
                }
            }
            $this->load_sql_set_phrase_fields($sc, $phr_pos_lst, $or, $max_phr);
        } elseif ($this->is_main($sc_par_lst)) {
            // only for results
            $max_phr = result_id::MAIN_SOURCE_PHRASES + result_id::MAIN_RESULT_PHRASES;
            if ($this->is_std($sc_par_lst)) {
                $max_phr += result_id::MAIN_PHRASES_STD;
            } else {
                $max_phr += result_id::MAIN_PHRASES;
            }
            if ($frm_pos != 0) {
                $sc->add_where_no_par(
                    '', formula_fields::FLD_ID, sql_par_type::INT_SAME, $frm_pos);
            }
            $this->load_sql_set_phrase_fields($sc, $phr_pos_lst, $or, $max_phr);
        } else {
            foreach ($grp_pos_lst as $grp_pos) {
                $spt = sql_par_type::LIKE_KEY;
                if ($or) {
                    $spt = sql_par_type::LIKE_KEY_OR;
                }
                $sc->add_where_no_par('', group_fields::FLD_ID, $spt, $grp_pos);
            }
        }
        // this is one select of a union, and the source group id is a bigint in the prime and the
        // main tables but a text in the group keyed tables, so the numeric ones are cast to text -
        // else postgres refuses the union with "UNION types text and bigint do not match"
        // (see def::MIXED_ID_FIELDS and sql_creator::dummy_value for the tables without the field)
        $num_id = ($this->is_prime($sc_par_lst) or $this->is_main($sc_par_lst));
        $qp->sql = $sc->sql(0, true, false, true, $num_id);
        $qp->par = $sc->get_par();

        return $qp;
    }

    /**
     * add the single phrase fields to the sql creator object
     * TODO Prio 2 make $par_pos unnecessary
     *
     * @param sql_creator $sc with the target db_type set
     * @param array $phr_pos_lst to set a fixed name for the parameter
     * @param bool $or true if all values related to any phrase of the list should be loaded
     * @param int $max_phr the maximal number of phrases allowed for this table
     */
    private function load_sql_set_phrase_fields(
        sql_creator $sc,
        array       $phr_pos_lst,
        bool        $or,
        int         $max_phr
    ): void
    {
        $used_or = true; // the first phrase is always or to force staring with brackets
        foreach ($phr_pos_lst as $phr_pos) {
            $spt = sql_par_type::INT_SAME;
            if ($used_or) {
                $spt = sql_par_type::INT_SAME_OR;
            }
            for ($i = 1; $i <= $max_phr; $i++) {
                $sc->add_where_no_par('', phrase::FLD_ID . '_' . $i,
                    $spt, $phr_pos);
                $spt = sql_par_type::INT_SAME_OR;
            }
            $used_or = $or; // the following where connection should use the user selected logical connection
        }
    }

    /**
     * set the SQL query parameters to load a list of values or results
     * set the fields for a union select of all possible tables
     *
     * @param sql_creator $sc with the target db_type set
     * @param string $class the value or result class name
     * @param string $query_name the name extension to make the query name unique
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_init(
        sql_creator    $sc,
        string         $class,
        string         $query_name,
        array          $tbl_types,
        sql_field_list $par_lst,
        sql_type_list  $sc_typ_lst,
        ?int           $usr_pos = null
    ): sql_par
    {
        $lib = new library();

        $is_std = $this->is_std($tbl_types);
        $is_prime = $this->is_prime($tbl_types);
        $is_main = $this->is_main($tbl_types);

        // differences between value and result list
        // set the default settings for values
        $val = $sc_typ_lst->value_object($this->get_user());
        $list_class = value_list::class;
        $fld_lst = value_db::FLD_NAMES;
        $fld_lst_std = $val::FLD_NAMES_STD;
        $fld_lst_dummy = value_db::FLD_NAMES_STD_DUMMY;
        $fld_lst_usr_ex_std = value_db::FLD_NAMES_DATE_USR_EX_STD;
        $fld_lst_usr_num_ex_std = value_db::FLD_NAMES_NUM_USR_EX_STD;
        $fld_lst_usr_txt = $val::FLD_NAMES_USR;
        $fld_lst_usr_num = $val::FLD_NAMES_NUM_USR;
        $fld_lst_usr_only = value_db::FLD_NAMES_USR_ONLY;

        // overwrite the value settings for results
        if (!$lib->is_value($class)) {
            $list_class = result_list::class;
            $fld_lst_std = result_db::FLD_NAMES_STD;
            if ($is_std) {
                $fld_lst = result_db::FLD_NAMES_ALL;
                if ($is_prime or $is_main) {
                    $fld_lst_dummy = result_db::FLD_NAMES_STD_DUMMY;
                } else {
                    $fld_lst_dummy = result_db::FLD_NAMES_DUMMY;
                }
            } else {
                $fld_lst = result_db::FLD_NAMES_NON_STD;
                $fld_lst_dummy = result_db::FLD_NAMES_DUMMY;
            }
            $fld_lst_usr_ex_std = result_db::FLD_NAMES_DATE_USR_EX_STD;
            $fld_lst_usr_num_ex_std = result_db::FLD_NAMES_NUM_USR_EX_STD;
            // TODO Prio 2 use const overwrites for the result types a.g. for geo location results
            $fld_lst_usr_txt = [];
            $fld_lst_usr_num = result_db::FLD_NAMES_NUM_USR;
            $fld_lst_usr_only = result_db::FLD_NAMES_USR_ONLY;
        }

        $tbl_ext = $this->table_extension($tbl_types);
        // the table types name the table before "_by_" e.g. value_list_big_by_phr, so the extension is not added again
        $qp = new sql_par($list_class, new sql_type_list($tbl_types));
        $qp->name .= $query_name;

        $sc->set_class($class, new sql_type_list(), $tbl_ext);
        if ($par_lst->count() > 0) {
            $sc->set_par_list($par_lst);
        }
        // overwrite the standard id field name (value_id) with the main database id field for values "group_id"
        if ($is_prime) {
            $sc->set_id_field_dummy($val->id_field_group(true));
            if ($lib->is_value($class)) {
                $sc->set_id_field($val->id_fields_prime());
            } else {
                $num_of_main_phrases = result_id::PRIME_SOURCE_PHRASES + result_id::PRIME_RESULT_PHRASES;
                if ($this->is_std($tbl_types)) {
                    $num_of_main_phrases += result_id::PRIME_PHRASES_STD;
                } else {
                    $num_of_main_phrases += result_id::PRIME_PHRASES;
                }
                $sc->set_id_field($val->id_fields_prime(1, $num_of_main_phrases));
                $sc->set_id_field_num_dummy($val->id_fields_prime($num_of_main_phrases + 1, result_id::MAIN_PHRASES_ALL));
            }
        } elseif ($is_main) {
            $sc->set_id_field_dummy($val->id_field_group(true));
            $num_of_main_phrases = result_id::MAIN_SOURCE_PHRASES + result_id::MAIN_RESULT_PHRASES;
            if ($this->is_std($tbl_types)) {
                $num_of_main_phrases += result_id::MAIN_PHRASES_STD;
            } else {
                $num_of_main_phrases += result_id::MAIN_PHRASES;
            }
            $sc->set_id_field($val->id_fields_prime(1, $num_of_main_phrases));
            $sc->set_id_field_num_dummy($val->id_fields_prime($num_of_main_phrases + 1, result_id::MAIN_PHRASES_ALL));
        } else {
            $sc->set_id_field($val->id_field_group());
            if ($is_std) {
                $sc->set_id_field_usr_dummy($val->id_field_group(false, true));
            }
            if ($lib->is_value($class)) {
                $sc->set_id_field_num_dummy($val->id_fields_prime());
            } else {
                $sc->set_id_field_num_dummy($val->id_fields_prime(1, result_id::MAIN_PHRASES_ALL));
            }
        }
        $sc->set_name($qp->name);

        $sc->set_usr($this->get_user()->id);
        if ($is_std) {
            // TODO Prio 2 replace next line with union select field name synchronisation
            $sc->set_fields_num_dummy($fld_lst_dummy);
            if ($lib->is_value($class)) {
                $sc->set_fields($fld_lst_std);
            } else {
                if ($is_prime or $is_main) {
                    $sc->set_fields(array_merge(result_db::FLD_NAMES_STD_NON_DUMMY, $fld_lst_std));
                } else {
                    $sc->set_fields($fld_lst_std);
                }
            }
            $sc->set_fields_date_dummy($fld_lst_usr_ex_std);
            $sc->set_fields_dummy(array_merge($fld_lst_usr_num_ex_std, $fld_lst_usr_only));
        } else {
            $sc->set_fields($fld_lst);
            $usr_par_name = $sc->par_name(1);
            if ($usr_pos != null) {
                $usr_par = $par_lst->get($usr_pos);
                $usr_par_name = $usr_par->name;
            }
            if ($fld_lst_usr_txt != []) {
                $sc->set_usr_fields($fld_lst_usr_txt, true, $usr_par_name);
            }
            $sc->set_usr_num_fields($fld_lst_usr_num, true, $usr_par_name);
            $sc->set_usr_only_fields($fld_lst_usr_only);
        }
        return $qp;
    }

    /**
     * set the phrases of all values or results in the list and the from and to of their
     * triples, each with one query for the whole list;
     * not included in load, because sometimes loading of the phrases is not needed
     *
     * @param user_message $msg to collect the loading problems
     * @return void
     */
    function load_phrases(user_message $msg): void
    {
        // the names that the list load has already set are not read again
        $this->set_phrases($this->lst(), $msg, false);
        // the from and to of the triples of all values with one read, e.g. to head a column by one part;
        // each phrase object of each group, because a group that has been loaded before may hold its own objects
        $phr_objects = [];
        foreach ($this->lst() as $val) {
            foreach ($this->groups_of($val) as $grp) {
                if ($grp != null) {
                    $phr_objects = array_merge($phr_objects, $grp->phrase_list()->lst());
                }
            }
        }
        $all_phr = new phrase_list($this->get_user());
        $all_phr->set_lst($phr_objects);
        $all_phr->load_triple_sides($msg);
    }

    /**
     * the api message of the list with the phrases of all entries loaded upfront with one query,
     * so that the api message of a single value never loads its phrases on its own
     *
     * @param api_type_list|array $typ_lst configuration for the api message e.g. if phrases should be included
     * @param user_message $msg to collect the mapping problems for the requesting user
     * @param user|null $usr the user for whom the api message should be created which can differ from the session user
     * @return array with the json fields to create an api message
     */
    function api_json_array(api_type_list|array $typ_lst, user_message $msg, user|null $usr = null): array
    {
        if (is_array($typ_lst)) {
            $typ_lst = new api_type_list($typ_lst);
        }
        // the same condition as in sandbox_value::api_json_array, which loads the phrases of one value
        if ($typ_lst->include_phrases() or $typ_lst->phrase_names() or $typ_lst->incl_related()) {
            $all_phr = $this->set_phrases($this->lst(), $msg, false);
            $all_phr->load_triple_sides($msg);
        }
        $result = parent::api_json_array($typ_lst, $msg, $usr);
        if ($typ_lst->phrases_once()) {
            $result = $this->with_phrases_once($result);
            // only the object of the answer with each phrase once has a field beside its items
            if ($this->has_next_page) {
                $result[json_fields::NEXT_PAGE] = true;
            }
        }
        return $result;
    }

    /**
     * @return string the field of the items in the list answer with each phrase once e.g. json_fields::VALUES
     */
    protected function api_items_key(): string
    {
        return json_fields::VALUES;
    }

    /**
     * the list answer with each phrase once: the phrases of the items, of the context of a result and
     * of the from and to of each triple are named once in the phrase list, the items and the triples
     * name them only by the phrase id and the verb only by its id, which the frontend has preloaded
     *
     * @param array $items the json of the items with the phrases in each item
     * @return array the json object with the phrase list sorted by id and the items
     */
    private function with_phrases_once(array $items): array
    {
        $phr_by_id = [];
        $once_items = [];
        foreach ($items as $item) {
            foreach ([json_fields::PHRASES, json_fields::CONTEXT] as $fld) {
                if (is_array($item[$fld] ?? null)) {
                    $ids = [];
                    foreach ($item[$fld] as $phr_json) {
                        $ids[] = $this->add_phrase_once($phr_json, $phr_by_id);
                    }
                    $item[$fld] = $ids;
                }
            }
            $once_items[] = $item;
        }
        ksort($phr_by_id);
        return [json_fields::PHRASES => array_values($phr_by_id), $this->api_items_key() => $once_items];
    }

    /**
     * @param array $phr_json the json of a word or a triple with the details of its from, verb and to
     * @param array $phr_by_id the phrases of the answer so far by phrase id
     * @return int the phrase id of the phrase that has been added
     */
    private function add_phrase_once(array $phr_json, array &$phr_by_id): int
    {
        foreach ([json_fields::FROM_PHRASE, json_fields::TO_PHRASE] as $side) {
            if (is_array($phr_json[$side] ?? null)) {
                $this->add_phrase_once($phr_json[$side], $phr_by_id);
                unset($phr_json[$side]);
            }
        }
        if (is_array($phr_json[json_fields::VERB] ?? null)) {
            $phr_json[json_fields::VERB] = $phr_json[json_fields::VERB][json_fields::ID] ?? 0;
        }
        $phr_id = library::phrase_id_of_json($phr_json);
        // a phrase can come more than once, e.g. as the phrase of a value and as the side of a triple,
        // and a side may come without its name, so the json with the name is kept
        if (($phr_by_id[$phr_id][json_fields::NAME] ?? null) === null) {
            $phr_by_id[$phr_id] = $phr_json;
        }
        return $phr_id;
    }

    /**
     * set the phrases of the groups of the given values or results with one query for the names
     * of all phrases, because a query per value makes the load of a long list slow
     *
     * @param array $val_lst the values or results whose groups should get their phrases
     * @param user_message $msg to collect the loading problems
     * @param bool $reload true to reload also a group whose phrases are already loaded
     * @return phrase_list the phrases that have been set
     */
    protected function set_phrases(array $val_lst, user_message $msg, bool $reload): phrase_list
    {
        $grp_id = new group_id();
        $grp_lst = [];
        $ids = [];
        foreach ($val_lst as $val) {
            foreach ($this->groups_of($val) as $grp) {
                if ($grp != null and $grp->is_id_set()) {
                    if ($reload or !$grp->phrase_list()->loaded()) {
                        $grp_ids = $grp_id->get_array($grp->id());
                        $grp_lst[] = [$grp, $grp_ids];
                        // keyed by the id, so that each id is added once without copying the list per group
                        foreach ($grp_ids as $id) {
                            $ids[$id] = $id;
                        }
                    }
                }
            }
        }
        $all_phr = new phrase_list($this->get_user());
        $ids = array_values($ids);
        if ($ids != []) {
            $all_phr->load_names_by_ids(new phr_ids($ids), $msg);
        }
        // each phrase looked up once by its id and its position, so that a group takes its phrases
        // without a walk through all phrases of the list, which costs most of a list with many results;
        // the position keeps the order of the loaded list like a filter of it
        $phr_by_id = [];
        $pos_by_id = [];
        foreach ($all_phr->lst() as $pos => $phr) {
            $phr_by_id[$phr->id()] = $phr;
            $pos_by_id[$phr->id()] = $pos;
        }
        foreach ($grp_lst as [$grp, $grp_ids]) {
            $grp_phr = [];
            $found_ids = [];
            foreach ($grp_ids as $id) {
                if (isset($phr_by_id[$id])) {
                    $grp_phr[$pos_by_id[$id]] = $phr_by_id[$id];
                    $found_ids[$pos_by_id[$id]] = $id;
                }
            }
            ksort($grp_phr);
            $phr_lst = new phrase_list($this->get_user());
            $phr_lst->set_lst(array_values($grp_phr));
            if ($phr_lst->is_empty()) {
                // a number without phrases can never be shown, so report it like the single load
                log_warning('Missing phrases for the group id ' . $grp->dsp_id(), $this::class . '->set_phrases');
            } else {
                // the id again from the ids of the phrases found, because e.g. a prime group stored with
                // the text key gets its prime id; computed from the plain ids without sorting the phrase objects
                $grp->set_phrase_list_with_id($phr_lst, $grp_id->get_id_by_ids(array_values($found_ids)));
            }
        }
        return $all_phr;
    }

    /**
     * @param value_base|result $val a value or result of the list
     * @return array the groups of the entry whose phrases are loaded with the list
     */
    protected function groups_of(value_base|result $val): array
    {
        return [$val->grp()];
    }


    /*
     * info
     */

    /**
     * reports the difference to the given value list as a human-readable messages
     * @param sandbox_value_list $val_lst the list of the object to compare with
     * @param msg_id $msg_missing the message id for a missing value object
     * @param msg_id $msg_additional the message id for an additional value object
     * @return user_message
     */
    function diff_msg(
        sandbox_value_list $val_lst,
        msg_id             $msg_missing = msg_id::VALUE_MISSING,
        msg_id             $msg_additional = msg_id::VALUE_ADDITIONAL,
    ): user_message
    {
        $msg = new user_message(); // the message IS the return value, so the caller merges it
        foreach ($this->lst() as $val) {
            $val_to_chk = $val_lst->get($val->id());
            if ($val_to_chk == null) {
                $vars = [msg_id::VAR_VAL_ID => $val->dsp_db()];
                $msg->add($msg_missing, $vars);
            }
            if ($val_to_chk != null) {
                $msg->merge($val->diff_msg($val_to_chk));
            }
        }
        foreach ($val_lst->lst() as $val) {
            $val_to_chk = $this->get($val->id());
            if ($val_to_chk == null) {
                $vars = [msg_id::VAR_VAL_ID => $val->dsp_db()];
                $msg->add($msg_additional, $vars);
            }
        }
        return $msg;
    }

    /**
     * @return array with the sorted value ids
     */
    function id_lst(): array
    {
        return $this->id_pos_lst();
    }


    /*
     * modify
     */

    /**
     * add one value to the value list, but only if it is not yet part of the list
     * @param value_base|null $val_to_add the value object to be added to the list
     * @returns bool true the value has been added
     */
    function add_by_group(?value_base $val_to_add): bool
    {
        $result = false;
        // check parameters
        if ($val_to_add != null) {
            $name = $val_to_add->grp()->name();
            if ($name != '') {
                if (count($this->name_lst()) > 0) {
                    if (!in_array($name, $this->name_lst())) {
                        parent::add_obj($val_to_add);
                        $this->add_hash_name($name);
                        $result = true;
                    }
                } else {
                    parent::add_obj($val_to_add);
                    $this->add_hash_name($name);
                    $result = true;
                }
            }
        }
        return $result;
    }

    private function add_hash_name(string $name): void
    {
        if ($this->count() != count($this->name_hash)) {
            $this->name_lst();
        } else {
            $this->name_hash[] = $name;
            // assuming that in most cases either the id or the names has is needed for building up the list but not both
            $this->set_hash_dirty();
        }
    }

    /**
     * add one value to the value list, but only if it is not yet part of the list
     * @param value_base|null $val_to_add the value object to be added to the list
     * @param bool $allow_duplicates true if e.g. the group id is not yet set but the value should nevertheless be added
     * @returns bool true the value has been added
     */
    function add(?value_base $val_to_add, bool $allow_duplicates = false): bool
    {
        $result = false;
        // check parameters
        if ($val_to_add != null) {
            if ($allow_duplicates) {
                parent::add_obj($val_to_add, $allow_duplicates);
            } else {
                if ($val_to_add->is_id_set() or $val_to_add->grp()->name() != '') {
                    $id = $val_to_add->id();
                    if (count($this->id_lst()) > 0) {
                        if (!in_array($id, $this->id_lst())) {
                            parent::add_obj($val_to_add);
                            $result = true;
                        }
                    } else {
                        parent::add_obj($val_to_add);
                        $result = true;
                    }
                }
            }
        }
        return $result;
    }

    /**
     * drop the values or results the requesting user may not read, so a list returned by the api
     * never discloses another user's non-public value/result (see sandbox_multi::is_readable_by);
     * the standard row of a private/personal value belongs to its owner, so without this filter a
     * user could read it by listing the id. shared by value_list and result_list
     *
     * @param user|null $usr the user who has requested to read the list
     * @param user_message $msg to report a failed read of an own number, because its value is missing in the list
     * @return sandbox_value_list this list with only the entries readable by the given user
     */
    function filter_readable_by(?user $usr, user_message $msg): sandbox_value_list
    {
        $result = array();
        foreach ($this->lst() as $val) {
            if ($val->reduce_to_readable($usr, $msg)) {
                $result[] = $val;
            }
        }
        $this->set_lst($result);
        return $this;
    }

}


