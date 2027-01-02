<?php

/*

    model/value/value_list.php - to show or modify a list of values
    --------------------------

    For the value selection use a list of phrases with the
    pods that can be in memory an all devices
    to select the pod from where the values should be loaded

    for the table selection use a list of phrases with the
    table that can be in memory for the pod
    to select the tables where the value might be stored

    The main sections of this object are
    - info:              functions to make code easier to read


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

namespace Zukunft\ZukunftCom\main\php\cfg\value;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;

include_once paths::MODEL_SANDBOX . 'sandbox_value_list.php';
include_once paths::DB . 'sql.php';
include_once paths::DB . 'sql_creator.php';
include_once paths::DB . 'sql_db.php';
include_once paths::DB . 'sql_field_list.php';
include_once paths::DB . 'sql_par.php';
include_once paths::DB . 'sql_par_type.php';
include_once paths::DB . 'sql_type.php';
include_once paths::DB . 'sql_type_list.php';
include_once paths::MODEL_IMPORT . 'import.php';
include_once paths::EXPORT . 'export_type_list.php';
include_once paths::MODEL_GROUP . 'group.php';
include_once paths::MODEL_GROUP . 'group_db.php';
include_once paths::MODEL_GROUP . 'group_id.php';
include_once paths::MODEL_GROUP . 'group_list.php';
include_once paths::MODEL_HELPER . 'data_object.php';
include_once paths::MODEL_HELPER . 'value_type_list.php';
include_once paths::MODEL_PHRASE . 'phrase.php';
include_once paths::MODEL_PHRASE . 'phrase_list.php';
include_once paths::MODEL_REF . 'source.php';
include_once paths::MODEL_REF . 'source_list.php';
include_once paths::MODEL_RESULT . 'result.php';
include_once paths::MODEL_SANDBOX . 'sandbox.php';
include_once paths::MODEL_SANDBOX . 'sandbox_translation.php';
include_once paths::MODEL_SYSTEM . 'job.php';
include_once paths::MODEL_USER . 'user.php';
include_once paths::MODEL_USER . 'user_db.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::MODEL_WORD . 'word.php';
include_once paths::MODEL_WORD . 'word_list.php';
include_once paths::SHARED_ENUM . 'messages.php';
include_once paths::SHARED_ENUM . 'value_types.php';
include_once paths::SHARED_TYPES . 'api_type_list.php';
include_once paths::SHARED_TYPES . 'job_types.php';
include_once paths::SHARED_TYPES . 'protection_types.php';
include_once paths::SHARED_TYPES . 'share_types.php';
//include_once paths::SHARED_TYPES . 'system_time_type.php';
include_once paths::SHARED . 'json_fields.php';
include_once paths::SHARED . 'library.php';
include_once paths::SHARED_CONST . 'def.php';
include_once paths::SHARED_CONST . 'words.php';
include_once paths::SHARED_CONST_FIELDS . 'fields.php';
include_once paths::SHARED_CONST_FIELDS . 'word_fields.php';
include_once paths::SHARED_CONST_FIELDS . 'value_fields.php';
include_once paths::SHARED_CONST_FIELDS . 'group_fields.php';
include_once paths::SHARED_CONST_FIELDS . 'source_fields.php';

use Zukunft\ZukunftCom\main\php\cfg\db\sql;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_field_list;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type_list;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type;
use Zukunft\ZukunftCom\main\php\cfg\export\export_type_list;
use Zukunft\ZukunftCom\main\php\cfg\group\group;
use Zukunft\ZukunftCom\main\php\cfg\group\group_db;
use Zukunft\ZukunftCom\main\php\cfg\group\group_id;
use Zukunft\ZukunftCom\main\php\cfg\group\group_list;
use Zukunft\ZukunftCom\main\php\cfg\helper\data_object;
use Zukunft\ZukunftCom\main\php\cfg\helper\value_type_list;
use Zukunft\ZukunftCom\main\php\cfg\import\import;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\cfg\ref\source;
use Zukunft\ZukunftCom\main\php\cfg\ref\source_list;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_translation;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_value_list;
use Zukunft\ZukunftCom\main\php\cfg\system\job;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_db;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\cfg\word\word_list;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\enum\value_types;
use Zukunft\ZukunftCom\main\php\shared\types\api_type_list;
use Zukunft\ZukunftCom\main\php\shared\types\job_types;
use Zukunft\ZukunftCom\main\php\shared\types\protection_types as protect_type_shared;
use Zukunft\ZukunftCom\main\php\shared\types\share_types as share_type_shared;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\const\def as def_shared;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\word_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\value_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\group_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\source_fields;
use Zukunft\ZukunftCom\main\php\shared\types\system_time_type;

class value_list extends sandbox_value_list
{

    // the log text of a value without phrase, which has no group (see set_grp_ids)
    const string MSG_NO_PHRASE = 'phrase list is empty for value ';

    /*
     * construct and map
     */

    /**
     * fill the value list based on a database records
     * TODO Prio 2 replace $ext with sql_tbl_typ
     *
     * @param array $db_rows is an array of an array with the database values
     * @param user_message $msg to enrich with problems and suggested solutions
     * @param bool $load_all force to include also the excluded values e.g. for admins
     * @return bool true if at least one value has been loaded
     */
    protected function rows_mapper_multi(array $db_rows, string $ext, user_message $msg, bool $load_all = false): bool
    {
        global $sys;
        $result = false;
        if ($db_rows != null) {
            $total = count($db_rows);
            $done = 0;
            foreach ($db_rows as $db_row) {
                // like sandbox_list::rows_mapper_obj the status line names how far the mapping is
                $sys->times->progress_rows($done, $total);
                $done++;
                $excluded = null;
                if (array_key_exists(fields::FLD_EXCLUDED, $db_row)) {
                    $excluded = $db_row[fields::FLD_EXCLUDED];
                }
                if (is_null($excluded) or $excluded == 0 or $load_all) {
                    if (array_key_exists(value_fields::FLD_VALUE, $db_row)) {
                        $obj_to_add = new value($this->get_user());
                    } elseif (array_key_exists(value_text::FLD_VALUE, $db_row)) {
                        $obj_to_add = new value_text($this->get_user());
                    } elseif (array_key_exists(value_time::FLD_VALUE, $db_row)) {
                        $obj_to_add = new value_time($this->get_user());
                    } elseif (array_key_exists(value_geo::FLD_VALUE, $db_row)) {
                        $obj_to_add = new value_geo($this->get_user());
                    } else {
                        $obj_to_add = new value($this->get_user());
                        log_err('Value type of value db_row cannot be detected');
                    }
                    $row_msg = new user_message($msg->usr); // a buffer per row, merged below, see docs/llm/dependent-errors.md
                    $mapped = $obj_to_add->row_mapper_sandbox_multi($db_row, $row_msg, $ext);
                    // a value row that maps to no phrase group can never be changed or deleted
                    // by a user, so skip the corrupted row and report it to the admin for manual
                    // cleanup instead of e.g. blocking the deletion of a linked word
                    if ($obj_to_add->id() == 0 or $obj_to_add->id() == '') {
                        log_err('value db row without a phrase group skipped'
                            . ' (table type "' . $ext . '"): ' . implode(',', $db_row));
                    } elseif ($mapped) {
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
     * set the group id of every value of this list based on its phrase list
     * a value without a phrase is an internal inconsistency that the user cannot fix,
     * so the user is only told that the admin has been informed
     * the given name, the description and the translations of the group are kept, because e.g. the import sets
     * them on the group of the value (see value_base::import_mapper) and the save writes them
     * @param user_message $msg to report a value without phrase or a problem of the creation of a group
     * @return void
     */
    function set_grp_ids(user_message $msg): void
    {
        foreach ($this->lst() as $val) {
            $phr_lst = $val->phrase_list();
            if ($phr_lst->is_empty()) {
                log_err_msg(self::MSG_NO_PHRASE . $val->dsp_id(), $msg);
            } else {
                $grp = $phr_lst->get_grp_id($msg, false);
                $this->keep_group_texts($val->grp(), $grp);
                $val->set_grp($grp);
            }
        }
    }

    /**
     * @param group $old_grp the group of the value e.g. with the name and the description of the import
     * @param group $grp the group with the id of the phrases, which replaces the old group
     * @return void
     */
    private function keep_group_texts(group $old_grp, group $grp): void
    {
        if ($old_grp->name_given() != '') {
            $grp->set_name($old_grp->name_given());
        }
        if ($old_grp->has_description()) {
            $grp->set_description($old_grp->get_description());
        }
        $grp->trl_lst = $old_grp->trl_lst;
    }

    function grp_ids(): group_list
    {
        $grp_lst = new group_list($this->get_user());

        foreach ($this->lst() as $val) {
            $grp_lst->add($val->grp());
        }
        return $grp_lst;

    }


    /*
     * select
     */

    /**
     * get the first value of the list that is related to all given phrase names
     * TODO Prio 3 use a memory db
     * @param array $names list of phrase names
     * @return value_base|null this first matching value or null if no value is found
     */
    function get_by_names(array $names): ?value_base
    {
        $result = null;
        foreach ($this->lst() as $val) {
            if ($result == null) {
                if ($val->match_all($names)) {
                    $result = $val;
                }
            }
        }
        return $result;
    }



    /*
     * load
     */

    /**
     * if $or is false or null
     * load a list of values that are linked to each phrase of the given list
     * e.g. for "city" and "inhabitants" the city inhabitants for all years are returned
     *      to get the inhabitants of the cities itself first get a phrase list of all cities
     *
     * if $or is true
     * load a list of values that are related to at least one phrase of the given list
     *  e.g. for "Zurich (city)" and "Geneva (city)" all values related to the two cities are returned
     *
     *  TODO Prio 2 use order by in query, because without an order a page can repeat a row
     *
     * @param phrase_list $phr_lst phrase list to which all related values should be loaded
     * @param bool $or if true all values are returned that are linked to any phrase of the list
     * @param int $limit the number of values that should be loaded at once
     * @param int $page the offset for the limit
     * @param bool $paged true if the caller loads the next page while has_next_page is set (see load_by_phr_lst_multi)
     * @return bool true if at least one value found
     */
    function load_by_phr_lst(
        phrase_list  $phr_lst,
        user_message $msg, bool $or = false,
        int          $limit = sql_db::ROW_MAX,
        int          $page = 0,
        bool         $paged = false
    ): bool
    {
        return parent::load_by_phr_lst_multi($phr_lst, $msg, value::class, $or, $limit, $page, $paged);
    }

    /**
     * load a list of values that are related to the given phrase
     * e.g. for "city" all values directly related to the phrase city are returned
     *
     * TODO Prio 2 use order by in query
     * TODO Prio 2 use limit and page in query
     *
     * @param phrase $phr phrase list to which all related values should be loaded
     * @param user_message $msg to report a problem of the load
     * @param int $limit the max number of values to read
     * @param int $page the page to read
     * @param bool $load_all to include also the values that the user has excluded e.g. for the usage check of a delete
     * @return bool true if at least one value has been loaded
     */
    function load_by_phr(
        phrase       $phr,
        user_message $msg,
        int          $limit = sql_db::ROW_LIMIT,
        int          $page = 0,
        bool         $load_all = false
    ): bool
    {
        global $db_con;
        // a main or big value is selected by the alpha_num key of the phrase within its group id,
        // so a phrase without an id would select values by the key '.+' of the phrase id zero,
        // which no value has, e.g. for the deletion of the linked values
        if ($phr->id() == 0) {
            log_err('the values of ' . $phr->dsp_id()
                . ' cannot be loaded, because the phrase has no id');
            return false;
        }
        $sc = $db_con->sql_creator();
        $qp = $this->load_sql_by_phr($sc, $phr, $limit, $page);
        $this->load($qp, $msg, $load_all);
        // a phrase can be used only by a text value e.g. for the usage check of a delete,
        // so like load_by_source the text values are loaded independent of the number query
        $sc->reset();
        $qp = $this->load_sql_by_phr($sc, $phr, $limit, $page, value_types::TEXT);
        $this->load($qp, $msg, $load_all);
        return !$this->is_empty();
    }

    /**
     * the configured number of the most relevant values read at once for one object
     * (config.yaml "user > frontend > lists > limit > values > read")
     *
     * shared by the phrase and the source page, because both read the values of one object and
     * one setting decides how many values a page may read (see word::load_values_related and
     * source::load_values_related)
     *
     * @return int the maximal number of values to read
     */
    static function read_limit(): int
    {
        global $cfg;

        $limit = $cfg?->get_by(
            [words::READ, words::VALUES, words::LIMIT, words::LISTS, words::FRONTEND, words::USER],
            def_shared::FALLBACK_PHRASE_VALUES_READ);
        return (int)($limit ?? def_shared::FALLBACK_PHRASE_VALUES_READ);
    }

    /**
     * load a list of values that name the given source, e.g. for the source page all values that
     * the user has taken from this publication
     *
     * @param source $src the source that the loaded values should name
     * @param user_message $msg to collect any problem while loading the values
     * @param int $limit the number of rows to return
     * @param int $page jump over these number of pages
     * @return bool true if at least one value has been loaded
     */
    function load_by_source(source $src, user_message $msg, int $limit = sql_db::ROW_LIMIT, int $page = 0): bool
    {
        global $db_con;

        $sc = $db_con->sql_creator();
        $qp = $this->load_sql_by_source($sc, $src, $limit, $page);
        $this->load($qp, $msg);
        // a source can name a text value without naming a number value, so unlike load_by_phr the
        // text values are loaded independent of the result of the number query
        $sc->reset();
        $qp = $this->load_sql_by_source($sc, $src, $limit, $page, value_types::TEXT);
        $this->load($qp, $msg);
        return !$this->is_empty();
    }

    /**
     * load a list of values by the given value ids
     *
     * @param array $val_ids an array of value ids which should be loaded
     * @param value_types|null $val_typ if not null load only the values of this type
     * @return bool true if at least one value found
     */
    function load_by_ids(array $val_ids, user_message $msg, value_types|null $val_typ = null): bool
    {
        global $db_con;
        if (count($val_ids) === 0) {
            $val_ids = $this->ids();
        }
        // PRIME and MOST/BIG values cannot be UNION-ed in a single query:
        // PRIME selects the four phrase_id_* columns and MOST/BIG selects a
        // single group_id column, so the column counts differ. Split the id
        // list by table type and run one query per type, merging the rows
        // into this list.
        $grp_id_helper = new group_id();
        $ids_by_type = [];
        foreach ($val_ids as $id) {
            $tt = $grp_id_helper->table_type($id)->value;
            $ids_by_type[$tt][] = $id;
        }
        $loaded = false;
        foreach ($ids_by_type as $type_ids) {
            if (empty($type_ids)) {
                continue;
            }
            $sc = $db_con->sql_creator();
            $qp = $this->load_sql_by_ids($sc, $type_ids, 0, 0, false, $val_typ);
            if ($this->load($qp, $msg)) {
                $loaded = true;
            }
        }
        return $loaded;
    }

    // interface load

    /**
     * load a list of values by the given value ids
     *
     * @param string|int $id the value / group id
     * @param value_types|null $val_typ if not null load only the types of this list
     * @return bool true if at least one value found
     */
    function load_by_id(string|int $id, user_message $msg, value_types|null $val_typ = null): bool
    {
        return $this->load_by_ids([$id], $msg, $val_typ);
    }

    // internal load

    /**
     * load a list of sandbox objects (e.g. phrases or values) based on the given query parameters
     * @param sql_par $qp the SQL statement, the unique name of the SQL statement and the parameter list
     * @param bool $load_all force to include also the excluded phrases e.g. for admins
     * @param sql_db|null $db_con_given the database connection as a parameter for the initial load of the system views
     * @return bool true if at least one object has been loaded
     */
    protected function load(
        sql_par      $qp,
        user_message $msg,
        bool         $load_all = false,
        ?sql_db      $db_con_given = null
    ): bool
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
            $this->rows_read = is_array($db_lst) ? count($db_lst) : 0;
            // get() returns false only when the sql query itself failed (an empty result is []),
            // so guard it like sandbox_list::load_sys: log the failed load and report 'nothing
            // loaded' instead of passing false into rows_mapper_multi(array), which would abort
            // the whole request with a TypeError
            if ($db_lst === false) {
                log_err('loading a ' . self::class . ' failed for the query ' . $qp->name, self::class . '->load');
            } else {
                $sys->times->switch(system_time_type::DB_MAP);
                $result = $this->rows_mapper_multi($db_lst, $qp->ext, $msg, $load_all);
                $sys->times->switch();
            }
        }
        return $result;
    }

    /**
     * create an SQL statement to retrieve a list of values by a list of phrases from the database
     * return all values that match at least one phrase of the list
     * TODO Prio 2 add ORDER BY (relevance of value)
     *
     * @param sql_creator $sc with the target db_type set
     * @param phrase_list $phr_lst phrase list to which all related values should be loaded
     * @param bool $usr_tbl true if only the user overwrites should be loaded
     * @param bool $or true if all values related to any phrase of the list should be loaded
     * @param int $limit the number of values that should be loaded at once
     * @param int $page the offset for the limit
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_by_phr_lst(
        sql_creator $sc,
        phrase_list $phr_lst,
        bool        $usr_tbl = false,
        bool        $or = false,
        int         $limit = 0,
        int         $page = 0
    ): sql_par
    {
        return parent::load_sql_by_phr_lst_multi($sc, $phr_lst, value::class, $usr_tbl, $or, $limit, $page);
    }

    /**
     * create an SQL statement to retrieve a list of values linked to the given phrase from the database
     *
     * @param sql_creator $sc with the target db_type set
     * @param phrase $phr if set to get all values for this phrase
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_by_phr(
        sql_creator      $sc,
        phrase           $phr,
        int              $limit = 0,
        int              $page = 0,
        value_types|null $val_typ = null
    ): sql_par
    {
        $lib = new library();

        // set the default value type
        if ($val_typ === null) {
            $val_typ = value_types::NUMBER;
        }
        $sc_par_lst = new sql_type_list();
        $sc_par_lst->add($val_typ->sql_type());
        $val = $sc_par_lst->value_object($this->get_user());
        $val_typ_lst = new value_type_list([$val_typ]);
        $val_ext = $val_typ_lst->query_extension();

        $qp = new sql_par($val::class);
        $qp->name = $lib->class_to_name(value_list::class) . $val_ext . '_by_phr';
        $par_types = array();

        // prepare adding the parameters in order of expected usage
        $par_pos = $sc->par_count();

        // add the single phrase parameter
        $pos_phr = $par_pos;
        $par_pos++;
        $par_name = $sc->par_name($par_pos);
        $sc->add_where_par(phrase::FLD_ID, $phr->id(), sql_par_type::INT_SAME_OR, '', $par_name);

        // add the phrase group parameter
        $pos_grp = $par_pos;
        $par_pos++;
        $par_name = $sc->par_name($par_pos);
        $grp_id = new group_id();
        $sc->add_where_par(group_fields::FLD_ID, $grp_id->int2alpha_num($phr->id()), sql_par_type::LIKE_KEY, '', $par_name);

        // add the user parameter
        $pos_usr = $par_pos;
        $par_pos++;
        $par_name = $sc->par_name($par_pos);
        $sc->add_where_par(user_db::FLD_ID, $this->get_user()->id, sql_par_type::INT, '', $par_name);

        // remember the parameters
        $par_lst = clone $sc->par_list();

        // loop over the possible tables where the value might be stored in this pod
        foreach (value_db::TBL_LIST as $tbl_typ) {
            // reset but keep the parameter list
            $sc->reset();
            $qp_tbl = $this->load_sql_by_phr_single($sc, $pos_phr, $pos_grp, $pos_usr, $tbl_typ, $par_lst, $sc_par_lst);
            if ($sc->db_type() != sql_db::MYSQL) {
                $qp->merge($qp_tbl, true);
            } else {
                $qp->merge($qp_tbl);
            }
        }
        // for the union take the parameters from the creator, which keeps one entry
        // per placeholder ($1 phrase, $2 group, $3 user) reused across the branches;
        // value-merging the per-branch lists would drop a parameter when the phrase id
        // and the user id are equal
        if ($sc->db_type() != sql_db::MYSQL) {
            $lib = new library();
            $qp->par = $lib->key_num_sort($sc->get_par());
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
     * create an SQL statement to retrieve a list of values that name the given source
     *
     * a value is stored in the table that matches its value type and the size of its group id, so
     * like load_sql_by_phr the statement is a union over all these tables
     *
     * @param sql_creator $sc with the target db_type set
     * @param source $src the source that the loaded values should name
     * @param int $limit the number of rows to return
     * @param int $page jump over these number of pages
     * @param value_types|null $val_typ if not null load only the values of this type
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_by_source(
        sql_creator      $sc,
        source           $src,
        int              $limit = 0,
        int              $page = 0,
        value_types|null $val_typ = null
    ): sql_par
    {
        $lib = new library();

        // set the default value type
        if ($val_typ === null) {
            $val_typ = value_types::NUMBER;
        }
        $sc_par_lst = new sql_type_list();
        $sc_par_lst->add($val_typ->sql_type());
        $val = $sc_par_lst->value_object($this->get_user());
        $val_typ_lst = new value_type_list([$val_typ]);
        $val_ext = $val_typ_lst->query_extension();

        $qp = new sql_par($val::class);
        $qp->name = $lib->class_to_name(value_list::class) . $val_ext . '_by_source';
        $par_types = array();

        // prepare adding the parameters in order of expected usage
        $par_pos = $sc->par_count();

        // the parameter type decides how the where is created, so the source needs two parameters
        // with the same id: the user tables resolve the source with a CASE and match it with the
        // INT_USR where, whereas the standard tables have no user row and match the plain id
        // (the same reason why load_sql_by_phr has a phrase and a group parameter)
        $pos_src_usr = $par_pos;
        $par_pos++;
        $par_name = $sc->par_name($par_pos);
        $sc->add_where_par(source_fields::FLD_ID, $src->id(), sql_par_type::INT_USR, '', $par_name);

        $pos_src_std = $par_pos;
        $par_pos++;
        $par_name = $sc->par_name($par_pos);
        $sc->add_where_par(source_fields::FLD_ID, $src->id(), sql_par_type::INT, '', $par_name);

        // add the user parameter
        $pos_usr = $par_pos;
        $par_pos++;
        $par_name = $sc->par_name($par_pos);
        $sc->add_where_par(user_db::FLD_ID, $this->get_user()->id, sql_par_type::INT, '', $par_name);

        // remember the parameters
        $par_lst = clone $sc->par_list();

        // loop over the possible tables where the value might be stored in this pod
        foreach (value_db::TBL_LIST as $tbl_typ) {
            // reset but keep the parameter list
            $sc->reset();
            $qp_tbl = $this->load_sql_by_source_single(
                $sc, $pos_src_usr, $pos_src_std, $pos_usr, $tbl_typ, $par_lst, $sc_par_lst);
            if ($sc->db_type() != sql_db::MYSQL) {
                $qp->merge($qp_tbl, true);
            } else {
                $qp->merge($qp_tbl);
            }
        }
        // the limit belongs to the union and not to one of its branches, so it is added after the
        // loop and its two parameters are the last ones, which is what get_page() assumes
        $sc->set_page($limit, $page);

        // for the union take the parameters from the creator, which keeps one entry per
        // placeholder ($1 source, $2 user) reused across the branches (see load_sql_by_phr)
        if ($sc->db_type() != sql_db::MYSQL) {
            $qp->par = $lib->key_num_sort($sc->get_par());
        }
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
     * set the SQL query parameters to load the values of one source from one value table
     *
     * the source of a value is user-specific (see value_db::FLD_NAMES_NUM_USR), so the where uses
     * INT_USR, which matches the user row if the user has one and the standard row otherwise
     *
     * @param sql_creator $sc with the target db_type set
     * @param int $src_usr_pos the position of the source parameter of the user tables
     * @param int $src_std_pos the position of the source parameter of the standard tables
     * @param int $usr_pos the position of the user parameter
     * @param array $sc_par_lst the table types of the value table to select from
     * @param sql_field_list $par_lst the parameters of the complete union query
     * @param sql_type_list $sc_typ_lst the parameters for the sql statement creation
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    private function load_sql_by_source_single(
        sql_creator    $sc,
        int            $src_usr_pos,
        int            $src_std_pos,
        int            $usr_pos,
        array          $sc_par_lst,
        sql_field_list $par_lst,
        sql_type_list  $sc_typ_lst
    ): sql_par
    {
        $val = $sc_typ_lst->value_object($this->get_user());

        $qp = $this->load_sql_init(
            $sc,
            $val::class,
            'source',
            $sc_par_lst,
            $par_lst,
            $sc_typ_lst,
            $usr_pos);
        // a standard table has no user row that could overwrite the source, so there the plain
        // id matches, whereas the user tables need the CASE where of INT_USR
        if ($this->is_std($sc_par_lst)) {
            $sc->add_where_no_par('', source_fields::FLD_ID, sql_par_type::INT, $src_std_pos);
        } else {
            $sc->add_where_no_par('', source_fields::FLD_ID, sql_par_type::INT_USR, $src_usr_pos);
        }
        $qp->sql = $sc->sql(0, true, false);
        $qp->par = $sc->get_par();

        return $qp;
    }

    /**
     * set the SQL query parameters to load a list of values
     * @param sql_creator $sc with the target db_type set
     * @param string $query_name the name extension to make the query name unique
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_multi(
        sql_creator   $sc,
        string        $query_name,
        sql_type_list $sc_par_lst
    ): sql_par
    {
        $val = $sc_par_lst->value_object($this->get_user());

        $qp = new sql_par($val::class, new sql_type_list(), $sc_par_lst->ext_ex_user());
        $qp->name .= $query_name;

        $sc->set_class($val::class, $sc_par_lst);
        // overwrite the standard id field name (value_id) with the main database id field for values "group_id"
        $sc->set_id_field($val->id_field());
        $sc->set_name($qp->name);

        $sc->set_usr($this->get_user()->id);
        $sc->set_fields(value_db::FLD_NAMES);
        //$sc->set_usr_only_fields(value_db::FLD_NAMES_USR_ONLY);
        //$sc->set_usr_num_fields(value_db::FLD_NAMES_NUM_USR);
        //$db_con->set_order_text(sql_db::STD_TBL . '.' . $db_con->name_sql_esc(word_db::FLD_VALUES) . ' DESC, ' . word_fields::FLD_NAME);
        return $qp;
    }

    /**
     * collect the potential source tables
     * selected by the given group ids
     * all tables where the selected values might be found
     * to fix the rows of the matrix
     *
     * @param array $ids value ids that should be selected
     * @return array with the unique table extension where the values of the given id list may be found of the group ids
     */
    private function table_type_list_unique(array $ids): array
    {
        $grp_id = new group_id();
        $sc_par_lst = array();
        foreach ($ids as $id) {
            $sc_par_lst[] = $grp_id->table_type($id);
        }

        return $this->array_unique_type($sc_par_lst);
    }

    private function array_unique_type(array $typ_lst): array
    {
        $result = array();
        $val_lst = array();
        foreach ($typ_lst as $typ) {
            if (!in_array($typ->value, $val_lst)) {
                $result[] = $typ;
                $val_lst[] = $typ->value;
            }
        }
        return $result;
    }

    /**
     * collect all phrase ids that are needed for the selection
     * to fix the columns of the matrix
     *
     * @param array $ids value ids that should be selected
     * @return array with the unique phrase ids of the group ids
     */
    private function phrase_id_list_unique(array $ids): array
    {
        $grp_id = new group_id();
        $phr_id_set = array();
        foreach ($ids as $id) {
            foreach ($grp_id->get_array($id) as $phr_id) {
                $phr_id_set[$phr_id] = true;
            }
        }

        return array_keys($phr_id_set);
    }

    /**
     * TODO Prio 1 the second row should be 4, 0 not 0,4
     * @param array $ids
     * @return array
     */
    private function extension_id_matrix(array $ids): array
    {
        $grp_id = new group_id();
        $tbl_typ_uni = $this->table_type_list_unique($ids);
        $tbl_id_matrix = array();
        // loop over the tables where the values might be
        foreach ($tbl_typ_uni as $tbl_typ) {
            // loop over the given ids to select each value
            foreach ($ids as $id) {
                // fill the matrix row with the ids of corresponding table type
                $id_tbl_typ = $grp_id->table_type($id);
                if ($id_tbl_typ == $tbl_typ) {
                    $matrix_row = array();
                    $matrix_row[] = $tbl_typ;
                    $matrix_row[] = $grp_id->max_number_of_phrase($id);
                    $row_id_lst = $grp_id->get_array($id);
                    foreach ($row_id_lst as $phr_id) {
                        $matrix_row[] = $phr_id;
                    }
                    $tbl_id_matrix[] = $matrix_row;
                }
            }
        }
        return $tbl_id_matrix;
    }

    /**
     * create a query parameter object with a unique name
     *
     * @param array $ids array with the ids used to select the result
     * @param string $select_ext the "by" name extension to make the query name unique e.g. phr_lst
     * @param string $type_ext the value type list name extension to make the query name unique e.g. phr_lst
     * @param bool $count_phrases true if the number of phrases are relevant for the query name
     * @return sql_par
     */
    private function load_sql_init_query_par(
        array  $ids,
        string $select_ext,
        string $type_ext = '',
        bool   $count_phrases = true
    ): sql_par
    {
        $qp = new sql_par(value::class);
        $lib = new library();
        $tbl_typ_uni = $this->table_type_list_unique($ids);
        $tbl_ext_uni = array();
        foreach ($tbl_typ_uni as $tbl_typ) {
            $tbl_ext_uni[] = $tbl_typ->extension();
        }
        $phr_id_uni = $this->phrase_id_list_unique($ids);
        $count_ext = sql::NAME_SEP . sql::NAME_PHRASE_COUNT;
        if ($count_phrases) {
            $count_ext .= count($phr_id_uni);
        } else {
            $count_ext .= count($ids);
        }
        $qp->name = $lib->class_to_name(value_list::class)
            . $type_ext . sql::NAME_SEP
            . sql::NAME_BY . sql::NAME_SEP
            . $select_ext . implode("", $tbl_ext_uni)
            . $count_ext;
        return $qp;
    }

    /**
     * create an SQL statement to retrieve a list of values by the id from the database
     * TODO Prio 2 links and select all phrase ids
     *
     * @param sql_creator $sc with the target db_type set
     * @param array $ids value ids that should be loaded
     * @param int $limit the number of rows to return
     * @param int $offset jump over these number of pages
     * @param value_types|null $val_typ if not null load only the types of this list
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_by_ids(
        sql_creator      $sc,
        array            $ids,
        int              $limit = 0,
        int              $offset = 0,
        bool             $usr_tbl = false,
        value_types|null $val_typ = null
    ): sql_par
    {
        /*
         * 1. collect the potential source tables (maybe all)
         * 2. set the names based on the tables and
         */

        // set the default value type
        if ($val_typ === null) {
            $val_typ = value_types::NUMBER;
        }

        // get the matrix of the potential tables, the number of phrases of the table and the phrase id list
        $tbl_id_matrix = $this->extension_id_matrix($ids);
        $val_typ_lst = new value_type_list([$val_typ]);
        $val_ext = $val_typ_lst->query_extension();
        $qp = $this->load_sql_init_query_par($ids, 'ids', $val_ext, false);

        $par_offset = 0;
        $par_types = array();
        foreach ($tbl_id_matrix as $matrix_row) {
            $sc_par_lst = new sql_type_list();
            $tbl_typ = array_shift($matrix_row);
            $sc_par_lst->add($tbl_typ);
            $sc_par_lst->add($val_typ->sql_type());
            // PRIME values are addressed by their 1..4 phrase id columns,
            // so one sub-query per matrix row is built here; MOST and BIG
            // values are addressed by group_id and batched per table type
            // outside this loop.
            if ($tbl_typ == sql_type::PRIME) {
                $max_row_ids = array_shift($matrix_row);
                $phr_id_lst = $matrix_row;

                // TODO Prio 2 move to the calling function
                if ($usr_tbl) {
                    $sc_par_lst->add(sql_type::USER);
                }
                $qp_tbl = $this->load_sql_multi($sc, '', $sc_par_lst);
                $txt_fld_lst = $sc_par_lst->txt_user_fields();
                $num_fld_lst = $sc_par_lst->num_user_fields();
                $geo_fld_lst = $sc_par_lst->geo_user_fields();
                if ($par_offset == 0) {
                    $sc->set_usr_fields($txt_fld_lst);
                    $sc->set_usr_num_fields($num_fld_lst);
                    $sc->set_usr_geo_fields($geo_fld_lst);
                } else {
                    $sc->set_usr_fields($txt_fld_lst, false);
                    $sc->set_usr_num_fields($num_fld_lst, false);
                    $sc->set_usr_geo_fields($geo_fld_lst, false);
                }
                $sc->set_usr_only_fields(value_db::FLD_NAMES_USR_ONLY);
                for ($pos = 1; $pos <= $max_row_ids; $pos++) {
                    // the array of the phrase ids starts with 0 whereas the phrase id fields start with 1
                    $id_pos = $pos - 1;
                    if (array_key_exists($id_pos, $phr_id_lst)) {
                        if ($phr_id_lst[$id_pos] == '') {
                            $sc->add_where(phrase::FLD_ID . '_' . $pos, '0', sql_par_type::INT, null, '', $par_offset);
                        } else {
                            $sc->add_where(phrase::FLD_ID . '_' . $pos, $phr_id_lst[$id_pos], sql_par_type::INT, null, '', $par_offset);
                        }
                    } else {
                        $sc->add_where(phrase::FLD_ID . '_' . $pos, '0', sql_par_type::INT, null, '', $par_offset);
                    }
                }

                $qp_tbl->sql = $sc->sql($par_offset, true, false);
                $qp_tbl->par = $sc->get_par();
                $par_offset = $par_offset + count($qp_tbl->par);
                array_push($par_types, ...$sc->get_par_types());

                $qp->merge($qp_tbl, false, $sc_par_lst);
            }
        }

        // MOST and BIG values key by group_id (char(112) / text), so the
        // whole batch for one table type can be served with a single
        // `group_id = ANY (...)` clause that gets UNION-merged with the
        // PRIME sub-queries above.
        $grp_id_helper = new group_id();
        foreach ([sql_type::MOST, sql_type::BIG] as $tbl_typ) {
            $type_ids = array();
            foreach ($ids as $id) {
                if ($grp_id_helper->table_type($id) == $tbl_typ) {
                    $type_ids[] = $id;
                }
            }
            if (empty($type_ids)) {
                continue;
            }

            $sc_par_lst = new sql_type_list();
            $sc_par_lst->add($tbl_typ);
            $sc_par_lst->add($val_typ->sql_type());
            if ($usr_tbl) {
                $sc_par_lst->add(sql_type::USER);
            }
            $qp_tbl = $this->load_sql_multi($sc, '', $sc_par_lst);
            // load_sql_multi defaults the id field to the PRIME phrase_id_1..4
            // columns (fresh value()->is_prime() is true because its empty
            // group has id 0). MOST/BIG values key on group_id, so the
            // user-join must use group_id; otherwise the JOIN references
            // s.phrase_id_1 on a values/values_big table that has no such
            // column. Override before generating the SQL.
            $sc->set_id_field(value_fields::FLD_ID);
            $txt_fld_lst = $sc_par_lst->txt_user_fields();
            $num_fld_lst = $sc_par_lst->num_user_fields();
            $geo_fld_lst = $sc_par_lst->geo_user_fields();
            if ($par_offset == 0) {
                $sc->set_usr_fields($txt_fld_lst);
                $sc->set_usr_num_fields($num_fld_lst);
                $sc->set_usr_geo_fields($geo_fld_lst);
            } else {
                $sc->set_usr_fields($txt_fld_lst, false);
                $sc->set_usr_num_fields($num_fld_lst, false);
                $sc->set_usr_geo_fields($geo_fld_lst, false);
            }
            $sc->set_usr_only_fields(value_db::FLD_NAMES_USR_ONLY);
            $sc->add_where(value_fields::FLD_ID, $type_ids, sql_par_type::TEXT_LIST, null, '', $par_offset);

            $qp_tbl->sql = $sc->sql($par_offset, true, false);
            $qp_tbl->par = $sc->get_par();
            $par_offset = $par_offset + count($qp_tbl->par);
            array_push($par_types, ...$sc->get_par_types());

            $qp->merge($qp_tbl, false, $sc_par_lst);
        }

        $qp->sql = $sc->prepare_sql($qp->sql, $qp->name, $par_types);

        return $qp;
    }

    /**
     * create an SQL statement to retrieve a list of values by a list of group ids from the database
     * TODO Prio 2 check if this not the same as the load_sql_by_ids function
     *
     * @param sql_creator $sc with the target db_type set
     * @param phrase_list $phr_lst phrase list to which all related values should be loaded
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_by_grp_lst(sql_creator $sc, phrase_list $phr_lst, bool $usr_tbl = false): sql_par
    {
        // get the matrix of the potential tables, the number of phrases of the table and the phrase id list
        $tbl_id_matrix = $this->extension_id_matrix($phr_lst->ids());
        $qp = $this->load_sql_init_query_par($phr_lst->ids(), 'grp_lst');

        // loop over the tables where the value might be stored
        $par_offset = 0;
        $par_types = array();
        foreach ($tbl_id_matrix as $matrix_row) {
            $sc_par_lst = new sql_type_list();
            $tbl_typ = array_shift($matrix_row);
            $sc_par_lst->add($tbl_typ);
            if ($tbl_typ == sql_type::PRIME) {
                $max_row_ids = array_shift($matrix_row);
                $phr_id_lst = $matrix_row;

                // TODO Prio 2 move to the calling function
                if ($usr_tbl) {
                    $sc_par_lst->add(sql_type::USER);
                }
                $qp_tbl = $this->load_sql_multi($sc, 'grp_lst', $sc_par_lst);
                if ($par_offset == 0) {
                    $sc->set_usr_num_fields(value_db::FLD_NAMES_NUM_USR);
                } else {
                    $sc->set_usr_num_fields(value_db::FLD_NAMES_NUM_USR, false);
                }
                $sc->set_usr_only_fields(value_db::FLD_NAMES_USR_ONLY);
                for ($pos = 1; $pos <= $max_row_ids; $pos++) {
                    // the array of the phrase ids starts with o whereas the phrase id fields start with 1
                    $id_pos = $pos - 1;
                    if (array_key_exists($id_pos, $phr_id_lst)) {
                        $sc->add_where(phrase::FLD_ID . '_' . $pos, $phr_id_lst[$id_pos], sql_par_type::INT, null, '', $par_offset);
                    } else {
                        $sc->add_where(phrase::FLD_ID . '_' . $pos, '', sql_par_type::INT, null, '', $par_offset);
                    }
                }

                $qp_tbl->sql = $sc->sql($par_offset, true, false);
                $qp_tbl->par = $sc->get_par();
                $par_offset = $par_offset + count($qp_tbl->par);
                array_push($par_types, ...$sc->get_par_types());

                $qp->merge($qp_tbl);
            }
        }

        $qp->sql = $sc->prepare_sql($qp->sql, $qp->name, $par_types);

        return $qp;
    }

    /**
     * create an SQL statement to retrieve a list of values linked to a phrase from the database
     * from a single table
     *     *
     * @param sql_creator $sc with the target db_type set
     * @param int $phr_pos the array key of the query parameter for the phrase id
     * @param int $grp_pos the array key of the query parameter for the phrase id as group id
     * @param int $usr_pos the array key of the query parameter for the user id
     * @param array $sc_par_lst the parameters for the sql statement creation
     * @param sql_field_list $par_lst list of parameters use for all table types
     * @param sql_type_list $sc_typ_lst
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_by_phr_single(
        sql_creator    $sc,
        int            $phr_pos,
        int            $grp_pos,
        int            $usr_pos,
        array          $sc_par_lst,
        sql_field_list $par_lst,
        sql_type_list  $sc_typ_lst
    ): sql_par
    {
        $val = $sc_typ_lst->value_object($this->get_user());

        $qp = $this->load_sql_init(
            $sc,
            $val::class,
            'phr',
            $sc_par_lst,
            $par_lst,
            $sc_typ_lst,
            $usr_pos);
        if ($this->is_prime($sc_par_lst)) {
            for ($i = 1; $i <= group_id::PRIME_PHRASES_STD; $i++) {
                $sc->add_where_no_par('',
                    phrase::FLD_ID . '_' . $i, sql_par_type::INT_SAME_OR, $phr_pos);
            }
        } else {
            $sc->add_where_no_par('', group_fields::FLD_ID, sql_par_type::LIKE_KEY, $grp_pos);
        }
        $qp->sql = $sc->sql(0, true, false);
        $qp->par = $sc->get_par();

        return $qp;
    }

    /**
     * a value has no name of its own: value_base::name() uses the group name, which falls back to
     * the phrase names of the group, so the phrases are what the name of a value needs
     *
     * @param user_message $msg to collect any problem while loading the phrases
     * @return void
     */
    function load_names_related(user_message $msg): void
    {
        $this->load_phrases($msg);
    }

    /**
     * set the source of each value that knows its source only by the id with one query for all
     * sources, because a query per value makes the api message of a long list slow
     *
     * @param user_message $msg to collect any problem while loading the sources
     * @return void
     */
    function load_sources(user_message $msg): void
    {
        $ids = [];
        foreach ($this->lst() as $val) {
            if ($val->get_source_id() > 0 and $val->get_source()->name() == '') {
                $ids[$val->get_source_id()] = $val->get_source_id();
            }
        }
        $src_lst = new source_list($this->get_user());
        if ($ids != [] and $src_lst->load_by_ids(array_values($ids), $msg)) {
            // a source the requesting user may not read keeps only its id (idor), like a value
            $src_lst->filter_readable_by($this->get_user());
            foreach ($this->lst() as $val) {
                if ($src_lst->has_id($val->get_source_id())) {
                    $val->set_source($src_lst->get($val->get_source_id()));
                }
            }
        }
    }

    /**
     * the api message of the list with the sources of all values loaded upfront with one query,
     * so that the api message of a single value never loads its source on its own
     *
     * @param api_type_list|array $typ_lst configuration for the api message e.g. if the sources should be included
     * @param user_message $msg to collect the mapping problems for the requesting user
     * @param user|null $usr the user for whom the api message should be created which can differ from the session user
     * @return array with the json fields to create an api message
     */
    function api_json_array(api_type_list|array $typ_lst, user_message $msg, user|null $usr = null): array
    {
        if (is_array($typ_lst)) {
            $typ_lst = new api_type_list($typ_lst);
        }
        if ($typ_lst->include_sources() and !$typ_lst->test_mode()) {
            $this->load_sources($msg);
        }
        return parent::api_json_array($typ_lst, $msg, $usr);
    }


    /*
     * modify
     */

    /**
     * add a value to the list without checking for duplicates
     * @param value_base|null $val_to_add the value object to be added to the list
     */
    function add_value_direct(?value_base $val_to_add): void
    {
        // check parameters
        if ($val_to_add != null) {
            $lst = $this->lst();
            $lst[] = $val_to_add;
            $this->set_lst($lst);
        }
    }

    /**
     * remove a value from the list
     * @param value|null $val the value that should be removed from this list
     * @return bool true if the value has been removed
     */
    function remove(?value $val): bool
    {
        $result = false;
        // unset() takes the position within the list and not the id, so the id is resolved by
        // unset_by_id; handing the id to unset() removed nothing and left e.g. a value in its
        // own related values (see value::load_values_similar for a caller)
        if ($val != null) {
            $result = $this->unset_by_id($val->id());
        }
        return $result;
    }


    /*
     * im- and export
     */

    /**
     * import a value from an external object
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
        global $sys;
        global $db_con;

        $lib = new library();

        $val = new value($this->get_user());
        $phr_lst = new phrase_list($this->get_user());

        if ($db_con->is_open()) {
            $do_save = true;
        } else {
            $do_save = false;
        }

        foreach ($json_obj as $key => $value) {

            if ($key == json_fields::CONTEXT) {
                $phr_lst = new phrase_list($this->get_user());
                if ($phr_lst->import_lst($value, $msg)) {
                    $val->set_grp($phr_lst->get_grp_id($msg, $do_save));
                }
            }

            if ($key == json_fields::TIMESTAMP) {
                if (strtotime($value)) {
                    $val->time_stamp = $lib->get_datetime($value, $val->dsp_id(), 'JSON import');
                } else {
                    $msg->add(msg_id::CANNOT_ADD_TIMESTAMP, [
                        msg_id::VAR_VALUE => $value,
                        msg_id::VAR_ID => $val->dsp_id()
                    ]);
                }
            }

            if ($key == json_fields::SHARE) {
                $val->set_share_id($sys->typ_lst->shr_typ->id($value));
            }

            if ($key == json_fields::PROTECTION) {
                $val->set_protection_id($sys->typ_lst->ptc_typ->id($value));
            }

            if ($key == json_fields::SOURCE_NAME) {
                $src = new source($this->get_user());
                $src->set_name($value);
                if ($do_save) {
                    if ($msg->is_ok()) {
                        $src->load_by_name($value, $msg);
                        if ($src->id() == 0) {
                            $src->save($msg);
                        }
                    }
                }
                $val->source = $src;
            }

            // the values depend on the context, the time and the source of the list, so an error there stops them
            if ($key == json_fields::VALUES and !$msg->is_ok()) {
                $msg->add(msg_id::IMPORT_STEP_SKIPPED, [
                    msg_id::VAR_NAME => $lib->class_to_word(value::class)
                ], true);
            } elseif ($key == json_fields::VALUES) {
                foreach ($value as $val_entry_key => $val_entry) {
                    if (is_array($val_entry)) {
                        foreach ($val_entry as $val_key => $val_number) {
                            $msg = $this->add_value(
                                $val_key,
                                $val_number,
                                $val,
                                $phr_lst,
                                $do_save,
                                $msg);
                        }
                    } else {
                        $msg = $this->add_value(
                            $val_entry_key,
                            $val_entry,
                            $val,
                            $phr_lst,
                            $do_save,
                            $msg);
                    }
                }
            }
        }

        return $msg->is_ok();
    }

    private function add_value(
        $val_key,
        $val_number,
        value $val,
        phrase_list $phr_lst,
        bool $do_save,
        user_message $msg
    ): user_message
    {
        global $db_con;
        $val_to_add = clone $val;
        $phr_lst_to_add = clone $phr_lst;
        $val_phr = new phrase($this->get_user());
        // a message per value, because the values of a list are independent, like in save
        $val_msg = $msg->clone_reset();
        $val_phr_found = true;
        if ($db_con->is_open()) {
            // a name that is not in the database would else save the number without this phrase
            $val_phr_found = ($val_phr->load_by_name($val_key, $val_msg) != 0);
            if ($val_phr_found) {
                $phr_lst_to_add->add($val_phr);
            }
        } else {
            $val_phr->set_name($val_key, word::class);
            $phr_lst_to_add->add_by_key($val_phr);
        }
        $val_to_add->set_number($val_number);
        $grp = $phr_lst_to_add->get_grp_id($msg, $do_save);
        if ($val_phr_found and $grp != null) {
            $val_to_add->set_grp($phr_lst_to_add->get_grp_id($msg, $do_save));
            if ($db_con->is_open()) {
                $val_to_add->save($val_msg);
                $this->add_obj($val_to_add);
            } else {
                // TODO Prio 2 maybe use add_by_phr_names
                $this->add_direct($val_to_add);
            }
        } else {
            $val_msg->add(msg_id::VALUE_PHRASE_NOT_FOUND, [msg_id::VAR_NAME => $val_key]);
        }
        $msg->merge($val_msg);
        return $msg;
    }

    /**
     * create an array with the export json fields
     * @param user_message $msg to collect the export errors
     * @param export_type_list|array $exp_typ define the export format
     * @param bool $do_load to switch off the database load for unit tests
     * @return array the filled array used to create the user export json
     */
    function export_json(user_message $msg, export_type_list|array $exp_typ = [], bool $do_load = true): array
    {
        global $sys;

        $vars = [];

        // reload the value parameters
        if ($do_load) {
            log_debug();
            $this->load_by_ids($this->id_lst(), $msg);
        }

        if ($this->count() > 1) {

            // use the first value to get the context parameter
            $val0 = $this->get_by_key(0, $msg);
            // use the second value to detect the context phrases
            $val1 = $this->get_by_key(1, $msg);

            // get phrase names of the first value
            $phr_lst1 = $val0->phr_names();
            // get phrase names of the second value
            $phr_lst2 = $val1->phr_names();
            // add common phrase of the first and second value
            $phr_lst = array();
            if (count($phr_lst1) > 0 and count($phr_lst2) > 0) {
                $phr_lst = array_intersect($phr_lst1, $phr_lst2);
                ksort($phr_lst);
                $vars[json_fields::CONTEXT] = $phr_lst;
            }

            // add the share type
            if ($val0->share_id() > 0 and $val0->share_id() <> $sys->typ_lst->shr_typ->id(share_type_shared::PUBLIC)) {
                $vars[json_fields::SHARE] = $val0->share_type_code_id();
            }

            // add the protection type
            if ($val0->protection_id() > 0 and $val0->protection_id() <> $sys->typ_lst->ptc_typ->id(protect_type_shared::NO_PROTECT)) {
                $vars[json_fields::PROTECTION] = $val0->protection_type_code_id();
            }

            // add the source
            if ($val0->get_source() != null) {
                $vars[json_fields::SOURCE_NAME] = $val0->get_source()->name();
            }

            if (count($this->lst()) > 0) {
                $val_lst = [];
                foreach ($this->lst() as $val) {
                    $phr_name = array_diff($val->phr_names(), $phr_lst);
                    if (count($phr_name) > 0) {
                        $val_entry = array();
                        $key_name = array_values($phr_name)[0];
                        $val_entry[$key_name] = $val->number();
                        $val_lst[] = $val_entry;
                    }
                }
                $vars[json_fields::VALUES] = $val_lst;
            }
        }

        return $vars;
    }


    /*
     * data retrieval functions
     */

    /**
     * get a list with all time phrase used in the complete value list
     * @return phrase_list with the time phrases of this value list
     */
    function time_list(user_message $msg): phrase_list
    {
        log_debug();
        $lst = new phrase_list($this->get_user());
        foreach ($this->lst() as $val) {
            $lst->merge($val->phrase_list($msg)->time_list($msg));
        }
        return $lst;
    }

    /**
     * @return phrase_list list with all unique phrase used in the complete value list
     */
    function phr_lst(user_message $msg): phrase_list
    {
        log_debug('by ids (needs review)');
        $phr_lst = new phrase_list($this->get_user());
        $lib = new library();

        $this->load_phrases($msg);
        foreach ($this->lst() as $val) {
            $phr_lst->merge($val->phr_lst());
        }

        log_debug($lib->dsp_count($phr_lst->lst()));
        return $phr_lst;
    }

    /**
     * @return phrase_list list with all unique phrase including the time phrase
     */
    function phr_lst_all(user_message $msg): phrase_list
    {
        log_debug();

        $phr_lst = $this->phr_lst($msg);
        $phr_lst->merge($this->time_list($msg));

        log_debug('done');
        return $phr_lst;
    }

    /**
     * @return word_list list of all words used for the value list
     */
    function wrd_lst(user_message $msg): word_list
    {
        log_debug();

        $phr_lst = $this->phr_lst_all($msg);
        $wrd_lst = $phr_lst->wrd_lst_all($msg);

        log_debug('done');
        return $wrd_lst;
    }

    /**
     * get a list of all words used for the value list
     */
    function source_lst(user_message $msg): array
    {
        log_debug();
        $result = array();
        $src_ids = array();

        foreach ($this->lst() as $val) {
            if ($val->source != null) {
                if ($val->source->id() > 0) {
                    log_debug('test id ' . $val->source->id());
                    if (!in_array($val->source->id(), $src_ids)) {
                        log_debug('add id ' . $val->source->id());
                        // load the source by its id if only the id is known so that the export
                        // gets the source name, description and references, not just the id
                        if ($val->source->name() == '') {
                            log_debug('load id ' . $val->source->id());
                            $val->load_source($msg);
                            log_debug('loaded ' . $val->source->name());
                        }
                        $result[] = $val->source;
                        $src_ids[] = $val->source->id();
                        log_debug('added ' . $val->source->name());
                    }
                }
            }
        }

        log_debug('done');
        return $result;
    }

    /**
     * @return array a list of all numbers of this value list
     */
    function numbers(): array
    {
        $result = array();
        foreach ($this->lst() as $val) {
            $result[] = $val->number();
        }
        return $result;
    }

    /**
     * set the group id of every value of this list from the given phrase list
     * @param phrase_list $phr_lst the phrases with the database id to fill the values
     * @param user_message $msg to report a phrase that is missing in the given list
     * @return bool true if every value could be filled
     */
    function fill_phrase_ids_by_names(phrase_list $phr_lst, user_message $msg): bool
    {
        foreach ($this->lst() as $val) {
            $msg->merge($val->set_group_id_by_phrase_list($phr_lst));
        }
        return $msg->is_ok();
    }


    /*
     * filter and select functions
    */

    /**
     * sort this value list in place so that the value with the highest impact is first
     * the impact of a value is the highest impact of the phrases it is assigned to
     * values with the same impact are sorted by the numeric value descending
     * and values with the same impact and number by the group name for a stable order
     * (not by the id: a value's id is its phrase group key, packed from the word/triple db ids,
     * which the seed assigns serially and shift between test database rebuilds, so an id tiebreak
     * reorders the list per rebuild; the group name is built from the stable phrase names)
     * @return void
     */
    function sort(): void
    {
        $lst = $this->lst();
        usort($lst, fn(value_base $a, value_base $b) => $b->impact() <=> $a->impact()
            ?: $b->number() <=> $a->number()
                ?: strcmp($a->name(), $b->name()));
        $this->set_lst($lst);
    }

    /**
     * reduce this value list in place to the given number of the most relevant values
     * a max of zero or less keeps the complete list, because a limit of zero means "no limit"
     * like in sql_creator::set_page
     *
     * @param int $max the number of values to keep
     * @return void
     */
    function keep_most_relevant(int $max): void
    {
        $this->sort();
        if ($max > 0 and $this->count() > $max) {
            $this->set_lst(array_slice($this->lst(), 0, $max));
        }
    }

    /**
     * @param phrase_list|null $time_lst list of time phrases to filter only by these times
     * @returns value_list that contains only values that match the time word list
     */
    function filter_by_time(user_message $msg, ?phrase_list $time_lst): value_list
    {
        log_debug();
        $lib = new library();
        $val_lst = array();
        if ($time_lst != null) {
            foreach ($this->lst() as $val) {
                // only include time specific value
                $time_list = $val->phrase_list()->time_list($msg);
                if ($time_list->count() > 0) {
                    $matched = false;
                    foreach ($time_list->lst() as $phr) {
                        // only include values within the specific time periods
                        if ($time_lst->has_id((string)$phr->id())) {
                            $matched = true;
                            log_debug('include ' . $val->name());
                        } else {
                            log_debug('excluded ' . $val->name() . ' because outside the specified time periods');
                        }
                    }
                    if ($matched) {
                        $val_lst[] = $val;
                    }
                } else {
                    log_debug('excluded ' . $val->name() . ' because this is not time specific');
                }
            }
        }
        $result = clone $this;
        $result->set_lst($val_lst);

        log_debug($lib->dsp_count($result->lst()));
        return $result;
    }

    /**
     * @returns value_list that contains only values that match at least one phrase from the phrase list
     */
    function filter_by_phrase_lst(phrase_list $phr_lst): value_list
    {
        $lib = new library();
        log_debug($lib->dsp_count($this->lst()) . ' values by ' . $phr_lst->name());
        $result = array();
        foreach ($this->lst() as $val) {
            //$val->load_phrases();
            $val_phr_lst = $val->phr_lst();
            if (isset($val_phr_lst)) {
                log_debug('val phrase list ' . $val_phr_lst->name());
            } else {
                log_debug('val no value phrase list');
            }
            $found = false;
            foreach ($val_phr_lst->lst() as $phr) {
                //zu_debug('value_list->filter_by_phrase_lst val is '.$phr->name().' in '.$phr_lst->name());
                if ($phr_lst->has_name($phr->name())) {
                    if (isset($val_phr_lst)) {
                        log_debug('val phrase list ' . $val_phr_lst->name() . ' is found in ' . $phr_lst->name());
                    } else {
                        log_debug('val found, but no value phrase list');
                    }
                    $found = true; // to make sure that each value is only added once; an improvement could be to stop searching after a phrase is found
                }
            }
            if ($found) {
                $result[] = $val;
            }
        }
        $this->set_lst($result);

        log_debug($lib->dsp_count($this->lst()));
        return $this;
    }

    /**
     * select only the values
     *
     * @param phrase $phr
     * @return $this
     */
    function filter_by_phrase(phrase $phr): value_list
    {
        $phr_lst = new phrase_list($this->get_user());
        $phr_lst->add($phr);
        return $this->filter_by_phrase_lst($phr_lst);
    }

    /**
     * selects from a val_lst_phr the best matching value
     * best matching means that all words from word_ids must be matching and the least additional words, because this would be a more specific value
     * used by value_list_dsp->dsp_table
     */
    function get_from_lst($word_ids)
    {
        asort($word_ids);
        log_debug("ids " . implode(",", $word_ids) . ".");
        $lib = new library();

        $found = false;
        $result = null;
        foreach ($this->lst() as $val) {
            if (!$found) {
                log_debug("check " . implode(",", $word_ids) . " with (" . implode(",", $val->ids) . ")");
                $wrd_missing = $lib->lst_not_in($word_ids, $val->ids);
                if (empty($wrd_missing)) {
                    // potential result candidate, because the value has all needed words
                    log_debug("can (" . $val->number() . ")");
                    $wrd_extra = $lib->lst_not_in($val->ids, $word_ids);
                    if (empty($wrd_extra)) {
                        // if there is no extra word, it is the correct value
                        log_debug("is (" . $val->number() . ")");
                        $found = true;
                        $result = $val;
                    } else {
                        log_debug("is not, because (" . implode(",", $wrd_extra) . ")");
                    }
                }
            }
        }

        log_debug("done " . $result->number);
        return $result;
    }

    /**
     * selects from a val_lst_wrd the best matching value
     * best matching means that all words from word_ids must be matching and the least additional words, because this would be a more specific value
     * used by value_list_dsp->dsp_table
     */
    function get_by_grp(group $grp)
    {
        $result = null;
        if ($grp->is_id_set() and $this->has_id((string)$grp->id())) {
            $result = $this->get($grp->id());
        } elseif (!$grp->is_id_set()) {
            $found = false;
            foreach ($this->lst() as $val) {
                if (!$found and $val->grp()->id() == $grp->id()) {
                    $found = true;
                    $result = $val;
                }
            }
        }
        return $result;
    }

    /**
     * @return bool true if the list contains at least one value
     */
    function has_values(): bool
    {
        $result = false;
        if ($this->count() > 0) {
            $result = true;
        }
        return $result;
    }

    /**
     * get the values missing in the given list
     * @param value_list $val_lst
     * @return value_list
     */
    function remove_list(value_list $val_lst): value_list
    {
        $result = new value_list($this->get_user());
        foreach ($this->lst() as $val) {
            if ($val_lst->get_by_grp($val->grp()) == null) {
                $result->add($val);
            }
        }
        return $result;
    }


    /*
     * convert
     */

    /**
     * return a list of phrase groups for all values of this list
     */
    function phrase_groups(): group_list
    {
        log_debug();
        $lib = new library();
        $grp_lst = new group_list($this->get_user());
        foreach ($this->lst() as $val) {
            if (!isset($val->grp)) {
                $val->load_grp_by_id();
            }
            if (isset($val->grp)) {
                $grp_lst->add_obj($val->grp);
            } else {
                log_err("The phrase group for value " . $val->id() . " cannot be loaded.", "value_list->phrase_groups");
            }
        }

        log_debug($lib->dsp_count($grp_lst->lst()));
        return $grp_lst;
    }


    /**
     * return a list of phrases used for each value
     */
    function common_phrases(): phrase_list
    {
        $lib = new library();
        $grp_lst = $this->phrase_groups();
        $phr_lst = $grp_lst->common_phrases();
        log_debug($lib->dsp_count($phr_lst->lst()));
        return $phr_lst;
    }

    /*
     * check / database consistency functions
     */

    /**
     * check the consistency for all values
     * so get the words and triples linked from the word group
     * TODO Prio 2 split into smaller sections by adding LIMIT to the query and start a loop
     */
    function check_all(): bool
    {

        global $db_con;
        $lib = new library();
        $result = true;

        // the id and the user must be set
        $db_con->set_class(value::class);
        $db_con->set_usr($this->get_user()->id);
        // TODO Prio 1 review
        /* $sql = $db_con->select_by_set_id();
        $db_val_lst = $db_con->get_old($sql);
        foreach ($db_val_lst as $db_val) {
            $val = new value($this->get_user());
            $val->load_by_id($db_val[value_fields::FLD_ID]);
            if (!$val->check()) {
                $result = false;
            }
            log_debug($lib->dsp_count($this->lst()));
        } */
        log_debug($lib->dsp_count($this->lst()));
        return $result;
    }

    /*
    private function common_phrases(): phrase_list
    {

    }
    */

    /*
     * save
     */

    function save(user_message $msg, import $imp, float $est_per_sec = 0.0): bool
    {
        $lib = new library();
        $name = $lib->class_to_table(value::class);

        if ($this->is_empty()) {
            log_info('no values to save');
        } else {
            // if the group id is not yet set
            $imp->step_start(msg_id::PREPARE, value::class);
            $this->set_grp_ids($msg);

            // no query if no value has a translation
            $trl_grp_lst = array_map(fn(value_base $val) => $val->grp(), $this->lst());
            new sandbox_translation()->load_for_save($trl_grp_lst, $msg);

            // load the values already in the database
            $grp_lst = $this->grp_ids();
            $db_lst = new value_list($this->get_user());
            foreach (value_types::cases() as $val_typ) {
                $db_lst->load_by_ids($grp_lst->ids(), $msg, $val_typ);
            }
            $imp->step_end($db_lst->count());

            // insert the new values
            $i = 0;
            $imp->step_start(msg_id::SAVE, value::class);
            foreach ($this->lst() as $val) {
                if ($val->get_value() === null) {
                    $msg->add(msg_id::NULL_VALUE_NOT_SAVED, [msg_id::VAR_ID => $val->dsp_id()]);
                } else {
                    if ($val->id() == 0) {
                        $msg->add(msg_id::CANNOT_SAVE_ZERO_ID, [
                            msg_id::VAR_ID => $val->dsp_id(),
                            msg_id::VAR_NAME_LIST => $this->undefined_phrase_names($val)
                        ]);
                    } else {
                        // a message per value, so that an issue of one value does not prevent the next one from being saved
                        $val_usr_msg = $msg->clone_reset();
                        // one job for all values of the import below instead of one per value
                        $val->recalc_on_save = false;
                        $val->save($val_usr_msg);
                        $msg->merge($val_usr_msg);
                    }
                }
                $i++;
                $imp->display_progress($i, $est_per_sec, $val->dsp_id());
            }
            $imp->step_end($i);
            if ($this->is_import_recalc_needed()) {
                $this->save_recalc_job($msg);
            }

            // update the existing values

            // TODO Prio 2 loop over the values and check if all needed functions exist
            //      create the missing functions
            //      create blocks of update function calls
        }

        return $msg->is_ok();
    }

    /**
     * @return bool true if the import of this list needs a job that calculates the results of its values again; not
     *              for a system or test user, whose setup or full load brings the results with its files and saves
     *              thousands of values (sql_db::setup, test_full_load)
     */
    function is_import_recalc_needed(): bool
    {
        return (!$this->get_user()->is_system() and $this->recalc_ids() != []);
    }

    /**
     * @return array the group ids of the values of the list that the import saves, which are those with a number and an id
     */
    function recalc_ids(): array
    {
        $saved = array_filter($this->lst(), fn(value_base $val) => $val->get_value() !== null and $val->id() != 0);
        return array_values(array_map(fn(value_base $val) => $val->id(), $saved));
    }

    /**
     * request one job of the job runner that calculates again the results that use the values of the import, as the
     * importing user, instead of one job per value (value_base::recalc_on_save)
     *
     * @param user_message $msg to report why the job cannot be requested
     * @return void
     */
    private function save_recalc_job(user_message $msg): void
    {
        $usr = $this->get_user();
        $job = new job($usr);
        $job->set_type(job_types::VALUE_UPDATE, $usr);
        $job->row_ids = $this->recalc_ids();
        $job->save($msg);
    }


    /**
     * the names of the phrases of a value that have no database id, which is why the phrase group
     * id of the value is zero; used to tell the user which phrase is missing in the import file
     *
     * @param value_base $val the value that cannot be saved because its group id is zero
     * @return string the names of the phrases without a database id or all phrase names if the
     *                phrase list of the value is empty
     */
    private function undefined_phrase_names(value_base $val): string
    {
        $names = [];
        foreach ($val->phrase_list()->lst() as $phr) {
            if ($phr->id() == 0) {
                $names[] = $phr->name();
            }
        }
        // a value without any phrase cannot name the missing phrase, so report what it has
        if ($names == []) {
            $names = $val->phrase_list()->names();
        }
        return implode(', ', $names);
    }

    /**
     * delete all loaded values e.g. to delete all the values linked to a phrase
     * @param user_message $msg the message for the user why deleting the values has failed and a suggested solution
     * @param sql_type_list $sc_par_lst with sql_type::NO_USER_SANDBOX if the values are deleted
     *                                  together with a phrase of their group, so that a value that
     *                                  is still used by another user is refused and reported
     * @return bool true if all values has been deleted
     */
    function del(user_message $msg, sql_type_list $sc_par_lst = new sql_type_list()): bool
    {
        foreach ($this->lst() as $val) {
            $val->del($msg, true, $sc_par_lst);
        }
        return $msg->is_ok();
    }

}
