<?php

/*

    model/phrase/phrase_list.php - a list of phrase (word or triple) objects
    --------------------------

    Compared to groups a phrase list is a memory only object that cannot be saved to the database

    TODO Prio 2
        add function to
             selects out of a word list the most important word
             e.g. given the word list "Turnover, Nestlé, 2014, GAAP", "Turnover" and "Nestlé" is selected,
             because "2014" is the default time word for a company
             and "GAAP" is the default Accounting word for a company
        add function to
             returns an array of the missing word types
             e.g. ("Nestlé", "turnover") with formula "increase" returns "time_jump" is missing

    The main sections of this object are
    - construct and map: including the mapping of the db row to this word object
    - set and get:       to capsule the vars from unexpected changes
    - cast:              create an api object and set the vars from an api json
    - load:              database access object (DAO) functions
    - sql:               to create sql statements e.g. for load
    - tree building      create foaf trees
    - im- and export:    create an export object and set the vars from an import object
    - info:              functions to make code easier to read
    - check:             validate the list
    - modify:            change potentially all object and all variables of this list with one function call
    - save:              manage to update the database
    - debug:             internal support functions for debugging
    - display:           to be moved to the frontend
    - review:            functions that should be reviewed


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

namespace Zukunft\ZukunftCom\main\php\cfg\phrase;

use DateTime;
use Zukunft\ZukunftCom\main\php\cfg\const\paths;

include_once paths::MODEL_CONST . 'def.php';
include_once paths::MODEL_SANDBOX . 'sandbox_list_named.php';
include_once paths::DB . 'sql_creator.php';
include_once paths::DB . 'sql_db.php';
include_once paths::DB . 'sql_par.php';
include_once paths::DB . 'sql_par_type.php';
include_once paths::EXPORT . 'export_type_list.php';
include_once paths::MODEL_FORMULA . 'formula_list.php';
include_once paths::MODEL_GROUP . 'group.php';
include_once paths::MODEL_GROUP . 'group_id.php';
include_once paths::MODEL_HELPER . 'data_object.php';
include_once paths::MODEL_IMPORT . 'import.php';
include_once paths::MODEL_SANDBOX . 'sandbox.php';
include_once paths::MODEL_SANDBOX . 'sandbox_list_named.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::MODEL_VALUE . 'value.php';
include_once paths::MODEL_VALUE . 'value_base.php';
include_once paths::MODEL_VALUE . 'value_list.php';
include_once paths::MODEL_VERB . 'verb.php';
include_once paths::MODEL_VERB . 'verb_db.php';
include_once paths::MODEL_WORD . 'word.php';
include_once paths::MODEL_WORD . 'word_list.php';
include_once paths::MODEL_WORD . 'triple.php';
include_once paths::MODEL_WORD . 'triple_db.php';
include_once paths::MODEL_WORD . 'triple_list.php';
include_once paths::MODEL_PHRASE . 'phrase.php';
include_once paths::MODEL_PHRASE . 'trm_ids.php';
include_once paths::MODEL_PHRASE . 'term_list.php';
include_once paths::SHARED_ENUM . 'foaf_direction.php';
include_once paths::SHARED_ENUM . 'languages.php';
include_once paths::SHARED_ENUM . 'messages.php';
include_once paths::SHARED_TYPES . 'phrase_types.php';
include_once paths::SHARED_TYPES . 'verbs.php';
include_once paths::SHARED . 'json_fields.php';
include_once paths::SHARED . 'library.php';
include_once paths::SHARED_CONST_FIELDS . 'fields.php';
include_once paths::SHARED_CONST_FIELDS . 'triple_fields.php';

use Zukunft\ZukunftCom\main\php\cfg\const\def;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par_type;
use Zukunft\ZukunftCom\main\php\cfg\export\export_type_list;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_list;
use Zukunft\ZukunftCom\main\php\cfg\group\group;
use Zukunft\ZukunftCom\main\php\cfg\group\group_id;
use Zukunft\ZukunftCom\main\php\cfg\helper\data_object;
use Zukunft\ZukunftCom\main\php\cfg\import\import;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_list_named;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\cfg\value\value_list;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb_db;
use Zukunft\ZukunftCom\main\php\cfg\word\triple_db;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\cfg\word\word_list;
use Zukunft\ZukunftCom\main\php\cfg\word\triple;
use Zukunft\ZukunftCom\main\php\cfg\word\triple_list;
use Zukunft\ZukunftCom\main\php\shared\enum\foaf_direction;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\enum\messages;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types as phrase_type_shared;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\triple_fields;

class phrase_list extends sandbox_list_named
{

    // $lst of base_list is used as array of the loaded phrase objects
    // (key is at the moment the database id, but it looks like this has no advantages,
    // so a normal 0 to n order could have more advantages)
    // $usr of sandbox list is the user object of the person for whom the phrase list is loaded, so to say the viewer

    // the maximum number of link levels that load_by_phr_levels follows, because the level is
    // requested by the url and each level multiplies the number of database reads
    const int MAX_LINK_LEVELS = 3;
    // the internal error of a caller that asks for the group of an empty list, followed by the callers
    const string MSG_EMPTY_GROUP = 'Cannot create phrase group for an empty list called by ';


    /*
     * construct and map
     */

    /**
     * fill the phrase list based on a database records
     * actually just set the phrase object for the parent function
     *
     * @param array|null $db_rows is an array of an array with the database values
     * @param user_message $msg to enrich with problems and suggested solutions
     * @param bool $load_all force to include also the excluded phrases e.g. for admins
     * @return bool true if at least one phrase has been added
     */
    protected function rows_mapper(?array $db_rows, user_message $msg, bool $load_all = false): bool
    {
        return parent::rows_mapper_obj(new phrase($this->get_user()), $db_rows, $msg, $load_all);
    }

    /**
     * map a phrase list api json to this model phrase list object
     * @param array $api_json the api array with the phrases that should be mapped
     * @param user_message $msg if the mapping is incomplete, the human-readable message what happened and how to solve it
     * @return bool true if the mapping has been completed successfully
     */
    function api_mapper(array $api_json, user_message $msg): bool
    {
        foreach ($api_json as $json_phr) {
            $phr = new phrase($this->get_user());
            if ($phr->api_mapper($json_phr, $msg)) {
                $this->add($phr);
            }
        }

        return $msg->is_ok();
    }

    /**
     * import a phrase list from an inner part of a JSON array object
     *
     * @param array $json_obj an array with the data of the json object
     * @param user_message $msg to enrich with warnings, problems and solutions
     * @param data_object|null $dto cache of the objects imported until now for the primary references
     * @return bool true if everything was fine
     */
    function import_mapper(
        array        $json_obj,
        user_message $msg,
        ?data_object $dto = null
    ): bool
    {
        if ($dto != null) {
            $phr_lst = $dto->phrase_list();
        } else {
            $phr_lst = new phrase_list($this->get_user());
        }

        foreach ($json_obj as $phr_name) {
            if ($phr_name == '') {
                $msg->add(msg_id::PHRASE_NAME_EMPTY, [msg_id::VAR_VALUE_LIST => implode(',', $json_obj)]);
            } else {
                if ($msg->is_ok()) {
                    $phr = $phr_lst->get_by_name($phr_name, $msg);
                    if ($phr == null) {
                        // TODO Prio 3 check if in some cases a warning message might be useful
                        // $usr_msg->add_type_message($phr_name, msg_id::PHRASE_MISSING->value);
                        $phr = new phrase($this->get_user());
                        $phr->set_name($phr_name);
                        $phr_lst->add_by_key($phr);
                        $this->add_by_key($phr);
                    } else {
                        if ($phr->id() != 0) {
                            $this->add($phr);
                        } elseif ($phr->name() != '') {
                            $this->add_by_key($phr);
                        }
                    }
                }
            }
        }

        return $msg->is_ok();
    }


    /*
     * load
     */

    /**
     * load a list of phrase names based on the given pattern
     *
     * @param string $pattern to select the phrases
     * @return bool true if at least one phrase has been loaded
     */
    function load_like(string $pattern, user_message $msg): bool
    {
        global $db_con;

        $sc = $db_con->sql_creator();
        $qp = $this->load_sql_like($sc, $pattern);
        return $this->load($qp, $msg);
    }

    /**
     * load the phrases including the related word or triple object
     * by the given id list from the database
     * TODO Prio 2 make it optional to include excluded phrases
     *
     * @param phr_ids $ids phrase ids that should be loaded
     * @param phrase_list|null $phr_lst a list of preloaded phrase that should not be loaded again
     * @return bool true if at least one phrase has been loaded
     */
    function load_by_ids(phr_ids $ids, user_message $msg, ?phrase_list $phr_lst = null): bool
    {
        global $db_con;

        // exclude the id that have been in the cache
        if ($phr_lst != null) {
            $ids_lst_to_load = array_diff($ids->lst, $phr_lst->ids());
            $ids_to_load = new phr_ids($ids_lst_to_load);
        } else {
            $ids_to_load = $ids;
        }

        // create the sql and load, but only the phrases that are not in the cache
        $result = false;
        if ($ids_to_load->count() > 0) {
            $sc = $db_con->sql_creator();
            $qp = $this->load_sql_by_ids($sc, $ids_to_load);
            $result = $this->load($qp, $msg);
            $this->translate($msg);
        }
        if ($phr_lst != null) {
            $phr_lst_to_add = $phr_lst->filter_by_ids($ids);
            if (!$phr_lst_to_add->is_empty()) {
                $this->merge($phr_lst_to_add);
                $result = true;
            }
        }
        return $result;
    }

    /**
     * the names and descriptions of the phrases of this list in the language of the request, e.g. "Populismus" for
     * "populism" with q=de, e.g. for the phrases of the numbers of a table, which api/valueList sends in the default
     * language
     *
     * @param user_message $msg with the language of the request
     * @return void
     */
    function translate(user_message $msg): void
    {
        if ($msg->lan_id != languages::DEFAULT_ID) {
            // so that get_by_name finds a phrase also by its default name like term_list::translate
            $this->keep_default_names();
            new word_list($this->get_user())->translate_words($this->lst(), $msg);
            new triple_list($this->get_user())->translate_triples($this->lst(), $msg);
            // the name index of the list has been built with the names of the default language
            $this->set_hash_dirty();
        }
    }

    /**
     * load the phrases on one side of the not excluded triples of a verb, each phrase once,
     * e.g. the parents of the verb "is a" to offer the categories a word can be defined as
     *
     * @param verb $vrb the verb of the triples e.g. "is a"
     * @param foaf_direction $direction up for the to side (the parents), down for the from side (the children)
     * @param user_message $msg to report a problem of the load
     * @return bool true if at least one phrase has been loaded
     */
    function load_by_verb(verb $vrb, foaf_direction $direction, user_message $msg): bool
    {
        global $db_con;
        $qp = $this->load_sql_by_verb($db_con->sql_creator(), $vrb, $direction);
        return $this->load($qp, $msg);
    }


    /*
     * sql
     */

    /**
     * create the sql statement to load the phrases on one side of the not excluded triples of a verb,
     * each phrase once, e.g. the parents of the verb "is a" as the categories a word can be defined as
     *
     * @param sql_creator $sc with the target db_type set
     * @param verb $vrb the verb of the triples e.g. "is a"
     * @param foaf_direction $direction up for the to side (the parents), down for the from side (the children)
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_by_verb(sql_creator $sc, verb $vrb, foaf_direction $direction): sql_par
    {
        $side_fld = match ($direction) {
            foaf_direction::UP => triple_fields::FLD_TO,
            foaf_direction::DOWN => triple_fields::FLD_FROM,
            default => '',
        };
        $qp = $this->load_sql($sc, 'verb_' . $direction->value);
        if ($vrb->id() == 0 or $side_fld == '') {
            log_err('a verb with an id and the direction up or down are needed to load the phrases of a verb');
            $qp->name = '';
        } else {
            $sc->add_where_in_sub(phrase::FLD_ID, triple::class, $side_fld, verb_db::FLD_ID, $vrb->id());
            $qp->sql = $sc->sql();
            $qp->par = $sc->get_par();
        }
        return $qp;
    }

    /**
     * create an SQL statement to retrieve a list of phrase objects
     * by the name pattern from the database
     * TODO Prio 2 add limit and page
     * TODO Prio 2 add read test that formula link words are excluded
     *
     * @param sql_creator $sc with the target db_type set
     * @param string $pattern phrase names that should be loaded
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_like(sql_creator $sc, string $pattern): sql_par
    {
        $qp = $this->load_sql($sc, 'name_like');
        $sc->add_where(phrase::FLD_NAME, $pattern, sql_par_type::LIKE_R);
        $qp->sql = $sc->sql();
        $qp->par = $sc->get_par();

        return $qp;
    }

    /**
     * create an SQL statement to retrieve a list of phrase objects by the name from the database
     *
     * @param sql_creator $sc with the target db_type set
     * @param array $names phrase names that should be loaded
     * @param string $fld the name of the name field
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_by_names(
        sql_creator $sc,
        array       $names,
        string      $fld = phrase::FLD_NAME
    ): sql_par
    {
        return parent::load_sql_by_names($sc, $names, $fld);
    }

    /**
     * create an SQL statement to retrieve a list of phrase objects by the id from the database
     *
     * @param sql_creator $sc with the target db_type set
     * @param phr_ids $ids phrase ids that should be loaded
     * @param int $limit the number of rows to return
     * @param int $offset jump over these number of pages
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_by_ids(
        sql_creator $sc,
        phr_ids     $ids,
        int         $limit = 0,
        int         $offset = 0
    ): sql_par
    {
        $qp = $this->load_sql($sc, 'ids');
        $sc->add_where(phrase::FLD_ID, $ids->lst, sql_par_type::INT_LIST);
        $qp->sql = $sc->sql();
        $qp->par = $sc->get_par();

        return $qp;
    }

    /**
     * set the SQL query parameters to load a list of phrase objects
     * with all parameters and the related phrase
     *
     * @param sql_creator $sc with the target db_type set
     * @param string $query_name the name extension to make the query name unique
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql(sql_creator $sc, string $query_name): sql_par
    {
        $sc->set_class(phrase::class);
        $qp = new sql_par(self::class);
        $qp->name .= $query_name;

        $sc->set_name($qp->name); // assign incomplete name to force the usage of the user as a parameter
        $sc->set_usr($this->get_user()->id);
        $sc->set_fields(phrase::FLD_NAMES);
        $sc->set_usr_fields(phrase::FLD_NAMES_USR_NO_NAME);
        $sc->set_usr_num_fields(phrase::FLD_NAMES_NUM_USR);
        $sc->set_order_text(sql_db::STD_TBL . '.' . $sc->name_sql_esc(fields::FLD_USAGE) . ' DESC, ' . phrase::FLD_NAME);
        return $qp;
    }

    // to review

    /**
     * create an SQL statement to retrieve a list of phrase names by the id from the database
     * compared to load_sql_by_ids this reads only the phrase names and not the related phrase to save time and memory
     *
     * @param sql_creator $sc with the target db_type set
     * @param phr_ids $ids phrase ids that should be loaded
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_names_sql_by_ids(sql_creator $sc, phr_ids $ids): sql_par
    {
        $qp = $this->load_sql($sc, 'ids_fast');
        $sc->add_where(phrase::FLD_ID, $ids->lst, sql_par_type::INT_LIST);
        $qp->sql = $sc->sql();
        $qp->par = $sc->get_par();

        return $qp;
    }

    /**
     * set the SQL query parameters to load a list of phrase by a phrase list, verb and direction
     * @param sql_creator $sc with the target db_type set
     * @param verb|null $vrb if set to filter the selection
     * @param foaf_direction $direction to select either the parents, children or all related words ana triples
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_by_phr_lst(
        sql_creator $sc, ?verb $vrb = null, foaf_direction $direction = foaf_direction::BOTH): sql_par
    {
        $qp = $this->load_sql($sc, 'sc_phr_lst');
        if (!$this->empty()) {
            if ($direction == foaf_direction::UP) {
                $sc->add_where(triple_fields::FLD_FROM, $this->ids());
                $qp->name .= '_' . $direction->value;
            } elseif ($direction == foaf_direction::DOWN) {
                $sc->add_where(triple_fields::FLD_TO, $this->ids());
                $qp->name .= '_' . $direction->value;;
            } elseif ($direction == foaf_direction::BOTH) {
                $sc->add_where(triple_fields::FLD_FROM, $this->ids(), sql_par_type::INT_LIST_OR);
                $sc->add_where(triple_fields::FLD_TO, $this->ids(), sql_par_type::INT_LIST_OR);
            }
            if ($vrb != null) {
                if ($vrb->id() > 0) {
                    $sc->add_where(verb_db::FLD_ID, $vrb->id());
                    $qp->name .= '_and_vrb';
                }
            }
            $sc->set_name($qp->name);
            $qp->sql = $sc->sql();
        } else {
            $qp->name = '';
            log_err('At least the phrase must be set to load a triple list by phrase');
        }
        $qp->par = $sc->get_par();
        return $qp;
    }

    /**
     * load the phrase names by the given id list from the database
     *
     * @param phr_ids $ids phrase ids that should be loaded
     * @param phrase_list|null $phr_lst list of the phrases already loaded to reduce traffic
     * @return bool true if at least one phrase has been loaded
     */
    function load_names_by_ids(phr_ids $ids, user_message $msg, ?phrase_list $phr_lst = null): bool
    {
        global $db_con;
        if ($phr_lst != null) {
            $ids_lst_to_load = array_diff($ids->lst, $phr_lst->ids());
            $ids_to_load = new phr_ids($ids_lst_to_load);
        } else {
            $ids_to_load = $ids;
        }
        $qp = $this->load_names_sql_by_ids($db_con->sql_creator(), $ids_to_load);
        $result = $this->load($qp, $msg);
        if ($phr_lst != null) {
            $phr_lst_to_add = $phr_lst->filter_by_ids($ids);
            if (!$phr_lst_to_add->is_empty()) {
                $this->merge($phr_lst_to_add);
                $result = true;
            }
        }
        return $result;
    }

    /**
     * load a list of phrase names
     * @param string $pattern the pattern to filter the phrases
     * @param int $limit the number of rows to return
     * @param int $offset jump over these number of pages
     * @return bool true if at least one phrase found
     */
    function load_names(string $pattern, user_message $msg, int $limit = 0, int $offset = 0): bool
    {
        return parent::load_sbx_names(new phrase($this->get_user()), $pattern, $msg, $limit, $offset);
    }


    /*
     * cast
     */

    /**
     * @return term_list filled with all phrases from this phrase list
     */
    function term_list(): term_list
    {
        $trm_lst = new term_list($this->get_user());
        foreach ($this->lst() as $phr) {
            $trm_lst->add($phr->term());
        }
        return $trm_lst;
    }


    /*
     * set and get
     */

    function fill_missing_verbs(): user_message
    {
        $trp_lst = $this->triples();
        return $trp_lst->fill_missing_verbs();
    }

    /**
     * a phrase is found by the name and the plural of its word or triple, a triple
     * also by its generated name; used by the rebuild and the add of the name hash table
     *
     * @param object $obj a phrase of this list
     * @return array the names of the phrase e.g. ["city", "cities"]
     */
    protected function name_index_keys(object $obj): array
    {
        $phr_obj = $obj->obj();
        if ($phr_obj == null) {
            // e.g. a phrase that is only named by the import yet
            $result = [$obj->name()];
        } else {
            $result = [$phr_obj->name()];
            // TODO Prio 2 add the language forms of words and triples
            if ($phr_obj::class == word::class) {
                $result[] = $phr_obj->plural;
            }
            if ($phr_obj::class == triple::class) {
                $result[] = $phr_obj->plural;
                $result[] = $phr_obj->name_generated();
            }
        }
        return $result;
    }

    /**
     * the highest impact of the phrases of this list used to sort the related objects by relevance
     * a phrase without an impact is treated as impact zero
     * @return float the highest phrase impact or zero if no phrase of this list has an impact
     */
    function max_impact(): float
    {
        $max = 0.0;
        foreach ($this->lst() as $phr) {
            $impact = $phr->get_impact() ?? 0.0;
            if ($impact > $max) {
                $max = $impact;
            }
        }
        return $max;
    }



    /*
     * im- and export
     */

    /**
     * import a phrase list from an inner part of a JSON array object
     * TODO Prio 2 replace it with the phrase list save function
     *
     * @param array $json_obj an array with the data of the json object
     * @param user_message $msg to enrich with warnings, problems and solutions
     * @return bool true if everything was fine
     */
    function import_lst(
        array        $json_obj,
        user_message $msg
    ): bool
    {
        global $sys;
        global $db_con;

        foreach ($json_obj as $phr_name) {
            if ($phr_name != '') {
                $phr = new phrase($this->get_user());
                if ($msg->is_ok()) {
                    if ($db_con->is_open()) {
                        // TODO Prio 2 prevent that this happens at all
                        if (is_array($phr_name)) {
                            $lib = new library();
                            log_err_msg($lib->dsp_array($phr_name) . ' is expected to be a string', $msg);
                            // TODO Prio 2 remove this fallback solution
                            if (count($phr_name) == 1) {
                                $phr_name = $phr_name[0];
                            }
                        }
                        if (!is_array($phr_name)) {
                            $phr->load_by_name($phr_name, $msg);
                            if ($phr->id() == 0) {
                                // for new phrase use the word object
                                // TODO Prio 2 add a test case if a triple with the name exists but the triple is based on other phrases than the given phrase
                                //      e.g. 1. create triple with "1967 "is a" "(year of definition)" but has the name "2019 (year of definition)" and a value with the phrase "1967 (year of definition)" is supposed to be added
                                $wrd = new word($this->get_user());
                                $wrd->load_by_name($phr_name, $msg);
                                if ($wrd->id() == 0) {
                                    $wrd->set_name($phr_name);
                                    $wrd->type_id = $sys->typ_lst->phr_typ->default_id();
                                    $wrd->save($msg);
                                }
                                if ($wrd->id() == 0) {
                                    log_err_msg('Cannot add word "' . $phr_name . '" when importing ' . $this->dsp_id(), $msg);
                                } else {
                                    $phr = $wrd->phrase();
                                }
                            }
                        }
                        $this->add($phr);
                    } else {
                        // fallback for unit tests
                        $phr->set_name($phr_name, word::class);
                        $this->add_by_key($phr);
                    }
                }
            }
        }

        // save the word in the database
        // TODO Prio 2 check why this is needed
        if ($msg->is_ok() and $db_con->is_open()) {
            $this->save($msg);
        }

        return $msg->is_ok();
    }

    /**
     * import a word list object from a JSON array object
     *
     * @param array $json_obj an array with the data of the json object
     * @param user_message $msg to report an entry of the json array that names no phrase
     * @param data_object|null $dto cache of the objects imported until now for the primary references
     * @return bool true if every entry of the json array names a phrase
     */
    function import_map_names(array $json_obj, user_message $msg, ?data_object $dto = null): bool
    {
        $result = true;
        foreach ($json_obj as $word_name) {
            $phr = $dto?->get_phrase_by_name($word_name, $msg);
            if ($phr == null and $word_name != '') {
                $wrd = new word($this->get_user());
                $wrd->set_name($word_name);
                $phr = $wrd->phrase();
            }
            if ($phr == null) {
                $msg->add(msg_id::IMPORT_PHRASE_NAME_EMPTY, [
                    msg_id::VAR_JSON_PART => library::dsp_array($json_obj)
                ]);
                $result = false;
            } else {
                // by name, because an import assigns phrases before they have an id and the id
                // keyed add would keep only the first of them (docs/llm/architecture.md)
                $this->add_by_name_direct($phr, $msg);
            }
        }
        return $result;
    }

    /**
     * import a word list object from a JSON array object and save it to the database
     *
     * @param array $json_obj an array with the data of the json object
     * @param user_message $msg to report an entry that names no phrase or a phrase that cannot be saved
     * @param data_object|null $dto cache of the objects imported until now for the primary references
     * @return bool true if every entry of the json array names a phrase and the list has been saved
     */
    function import_names(array $json_obj, user_message $msg, ?data_object $dto = null): bool
    {
        $mapped = $this->import_map_names($json_obj, $msg, $dto);
        $saved = $this->save($msg);

        return $mapped and $saved;
    }

    /**
     * fill this list with the phrases of the given json without writing to the database
     * @param array $json_array
     * @param user_message $msg to collect the message and including the requesting user
     * @return bool true if the import context has been mapped
     */
    function import_context(array $json_array, user_message $msg): bool
    {
        foreach ($json_array as $key => $json_obj) {
            if ($key == json_fields::WORDS) {
                foreach ($json_obj as $word) {
                    $wrd = new word($msg->usr);
                    if ($wrd->import_mapper($word, $msg)) {
                        $this->add_context_phrase($wrd->phrase(), $word, $msg);
                    }
                }
            } elseif ($key == json_fields::TRIPLES) {
                foreach ($json_obj as $triple) {
                    $trp = new triple($msg->usr);
                    if ($trp->import_mapper($triple, $msg)) {
                        $this->add_context_phrase($trp->phrase(), $triple, $msg);
                    }
                }
            }
        }
        return $msg->is_ok();
    }

    /**
     * create an array with the export json phrases
     * @param user_message $msg to collect the export errors
     * @param export_type_list|array $exp_typ define the export format
     * @param bool $do_load to switch off the database load for unit tests
     * @return array the filled array used to create the user export json
     */
    function export_json(user_message $msg, export_type_list|array $exp_typ = [], bool $do_load = true): array
    {
        $phr_lst = [];

        foreach ($this->lst() as $phr) {
            if (get_class($phr) == word::class or get_class($phr) == triple::class) {
                $phr_lst[] = $phr->export_json($msg, $exp_typ, $do_load);
            } else {
                log_err('The function phrase_list->export_json returns ' . $phr->dsp_id() . ', which is ' . get_class($phr) . ', but not a word.', 'export->get');
            }
        }
        return $phr_lst;
    }

    /**
     * add a phrase of an import context; the context is used by the phrase names,
     * so a phrase without name is reported instead of dropped
     *
     * @param phrase $phr the mapped word or triple of the context
     * @param array $json the json part of the phrase, which the message shows to find it
     * @param user_message $msg to report a phrase without name
     * @return void
     */
    private function add_context_phrase(phrase $phr, array $json, user_message $msg): void
    {
        // incl. the excluded, because only a missing name is reported here
        $name = $phr->name(true);
        if ($name == '') {
            $msg->add(msg_id::IMPORT_PHRASE_NAME_EMPTY, [
                msg_id::VAR_JSON_PART => library::dsp_array($json, true)
            ]);
        } else {
            $this->add_by_key($phr, false, $msg);
        }
    }


    /*
      tree building function
      ----------------------

      Overview for words, triples and phrases and it's lists

               children and            parents return the direct parents and children   without the original phrase(s)
          foaf_children and       foaf_parents return the    all parents and children   without the original phrase(s)
                    are and                 is return the    all parents and children including the original phrase(s) for the specific verb "is a"
               contains                        return the    all             children including the original phrase(s) for the specific verb "contains"
                                    is part of return the    all parents              without the original phrase(s) for the specific verb "contains"
                   next and              prior return the direct parents and children   without the original phrase(s) for the specific verb "follows"
            followed_by and        follower_of return the    all parents and children   without the original phrase(s) for the specific verb "follows"
      differentiated_by and differentiator_for return the    all parents and children   without the original phrase(s) for the specific verb "can_contain"


    user samples
        1. "Zurich is a" -> "city or canton"
        2. "city of Zurich is part of" -> "canton of Zurich"
        3. "city of Zurich is part of and ..." -> "canton of Zurich"
        ...
        7. "Switzerland has the cities" -> "Zurich (city)" and "Bern (city)"

    technical samples

        1.       parents of  "Zurich"        and the verb "is"                  includes "city" and "canton"
        2.       parents of  "Zurich (city)" and the verb "is part of"          includes "canton of Zurich"
        3.  foaf_parents of  "Zurich (city)" and the verb "is part of"          includes "canton of Zurich" and "Switzerland"
        4.  foaf_parents of  "Zurich"        and the verb "is" and "is part of" includes "canton", "city" and "Switzerland"
        5.      children for "Switzerland"   and the verb "contains"            includes "canton of Zurich"
        6. foaf_children for "Switzerland"   and the verb "contains"            includes "canton of Zurich" and "Zurich (city)"
        7. foaf_children for "Switzerland"   and the verb "contains"
                                            and the direct children of "city"  includes "Zurich (city)" and "Bern (city)"


            "contains" for "balance sheet" is "assets" and "liabilities" and "company" and "balance sheet" (used to get all related values)
          "is part of" for "assets" is "balance sheet" but not "assets"

                "next" for "2016" is "2017"
               "prior" for "2017" is "2016"
      "is followed by" for "2016" is "2017" and "2018"
      "is follower of" for "2016" is "2015" and "2014"

      "wind energy" and "energy" "can be differentiator for" "sector"
                        "sector" "can be differentiated_by"  "wind energy" and "energy"

      if "wind energy" "is part of" "energy"

      if only the word Zurich is given as base $phr, the selection should include city and canton as optional preselection
      by selection the preselection e.g. canton the selection should be modified so that the 20 most often used cantons are on the top
      with "more canton" the user can increase to list of cantons
      at the end of the preselection list alternative groups such as city should be shown

    */

    /**
     * build one level of a phrase tree
     * @param int $level 1 if the parents of the original phrases are added
     * @param phrase_list $added_phr_lst list of the added phrase during the foaf selection process
     * @param verb|null $vrb if set to filter the related phrases by the relation type
     * @param foaf_direction $direction to select if the parents or children should be selected - "up" to select the parents
     * @param int $max_level the max level that should be used for the selection; if 0 the technical max level ist used
     * @return phrase_list the accumulated list of added phrases
     */
    private function foaf_level(
        int            $level,
        phrase_list    $added_phr_lst,
        ?verb          $vrb,
        foaf_direction $direction,
        int            $max_level,
        user_message   $msg
    ): phrase_list
    {
        // use the default max search level if nothing is given
        if ($max_level > 0) {
            $max_loops = $max_level;
        } else {
            $max_loops = def::MAX_RECURSIVE;
        }
        $loops = $level;

        // set the list if phrases used to get the related phrases
        $accumulated_list = clone $this;

        $additional_added_triples = new phrase_list($this->get_user());
        $additional_added_phrases = new phrase_list($this->get_user());
        // per level the added phrases, so that a walk that reaches the loop limit can be followed
        $walk_trace = [];

        do {
            $loops = $loops + 1;

            if (!$accumulated_list->is_empty()) {

                // TODO Prio 2 review this temp fix
                // to not include the direct linked "parents" because they are not real parents
                if ($direction == foaf_direction::DOWN) {
                    // load the linking triples but only if the verb suggest it
                    $additional_added_triples = $accumulated_list->load_linking_triples($vrb, $direction, $msg);
                    // get the phrases not added before
                    $additional_added_triples->remove($added_phr_lst);
                    // remember the added phrases
                    $added_phr_lst->merge($additional_added_triples);
                }

                if ($direction == foaf_direction::BOTH) {
                    // load all linked up phrases
                    $additional_added_phrases = $accumulated_list->load_linked_phrases(
                        $vrb, foaf_direction::UP, $msg);
                    // get the phrases not added before
                    $additional_added_phrases->remove($added_phr_lst);
                    // remember the added phrases
                    $added_phr_lst->merge($additional_added_phrases);

                    // load all linked down phrases
                    $additional_added_phrases = $accumulated_list->load_linked_phrases(
                        $vrb, foaf_direction::DOWN, $msg);
                    // get the phrases not added before
                    $additional_added_phrases->remove($added_phr_lst);
                    // remember the added phrases
                    $added_phr_lst->merge($additional_added_phrases);
                } else {
                    // load all linked phrases
                    $additional_added_phrases = $accumulated_list->load_linked_phrases(
                        $vrb, $direction, $msg);
                    // get the phrases not added before
                    $additional_added_phrases->remove($added_phr_lst);
                    // remember the added phrases
                    $added_phr_lst->merge($additional_added_phrases);
                }
            }

            // accumulate the list used as a base for the search
            $accumulated_list->merge($added_phr_lst);
            $walk_trace[] = $this->foaf_trace_level($loops, $additional_added_triples, $additional_added_phrases);

            if ($loops >= def::MAX_RECURSIVE) {
                log_fatal($this->foaf_loop_text($loops, $vrb, $direction, $walk_trace), self::class . '->foaf_level');
            }
        } while ((
            !empty($additional_added_triples->lst()) or
            !empty($additional_added_phrases->lst())
        ) and $loops < $max_loops);
        log_debug('->foaf_level done');
        return $added_phr_lst;
    }

    /**
     * @param int $level the number of the walk step
     * @param phrase_list $trp_lst the linking triples added in this step
     * @param phrase_list $phr_lst the linked phrases added in this step
     * @return string one line of the walk trace e.g. to find the phrase that keeps the walk going
     */
    private function foaf_trace_level(int $level, phrase_list $trp_lst, phrase_list $phr_lst): string
    {
        return 'level ' . $level . ' added the triples ' . $trp_lst->name()
            . ' and the phrases ' . $phr_lst->name();
    }

    /**
     * @param int $loops the number of walk steps done
     * @param verb|null $vrb the verb that the walk follows or null if it follows every verb
     * @param foaf_direction $direction the direction of the walk
     * @param array $walk_trace one line per walk step (foaf_trace_level)
     * @return string the error text with the start of the walk and each step; never the php call trace,
     *                because log_fatal shows the text to the user and writes the call trace only to the error log
     */
    private function foaf_loop_text(int $loops, ?verb $vrb, foaf_direction $direction, array $walk_trace): string
    {
        $vrb_name = 'every verb';
        if ($vrb != null) {
            $vrb_name = $vrb->name();
        }
        $walk = 'max number (' . $loops . ') of loops for phrase reached walking '
            . $direction->value . ' by ' . $vrb_name . ' from ' . $this->name();
        return $walk . "\n" . implode("\n", $walk_trace);
    }

    /**
     * add the direct linked phrases to the list
     * and remember which phrases have be added
     *
     * @param verb|null $vrb if set to filter the children by the relation type
     * @param foaf_direction $direction to define the link direction
     * @param user_message $msg to collect the load warnings for the user
     * @return phrase_list with only the new added phrases
     */
    function load_linked_phrases(?verb $vrb, foaf_direction $direction, user_message $msg): phrase_list
    {

        global $db_con;
        $lib = new library();
        $additional_added = new phrase_list($this->get_user()); // list of the added phrases with this call

        $qp = $this->load_sql_linked_phrases($db_con->sql_creator(), $vrb, $direction);
        if ($qp->name == '') {
            log_warning('The phrase list is empty, so nothing could be found', self::class . '->load_linked_phrases');
        } else {
            $db_con->usr_id = $this->get_user()->id;
            $db_phr_lst = $db_con->get($qp, $msg, 'phrase list');
            if ($db_phr_lst) {
                log_debug('got ' . $lib->dsp_count($db_phr_lst));
                foreach ($db_phr_lst as $db_phr) {
                    if (is_null($db_phr[fields::FLD_EXCLUDED]) or $db_phr[fields::FLD_EXCLUDED] == 0) {
                        // add the phrase linked by the triple
                        if ($db_phr[phrase::FLD_ID] != 0 and !in_array($db_phr[phrase::FLD_ID], $this->ids())) {
                            $new_phrase = new phrase($this->get_user());
                            $row_msg = new user_message($msg->usr); // a buffer per row, merged below, see docs/llm/dependent-errors.md
                            if ($new_phrase->row_mapper_sandbox($db_phr, $row_msg)) {
                                $additional_added->add($new_phrase);
                                log_debug('added "' . $new_phrase->dsp_id() . '" for verb (' . $db_phr[verb_db::FLD_ID] . ')');
                            }
                            $msg->merge($row_msg);
                        }
                    }
                }
                log_debug('added (' . $additional_added->dsp_id() . ')');
            }
        }
        return $additional_added;
    }

    /**
     * add the direct linking triples to the list
     * and remember which phrases have be added
     *
     * @param verb|null $vrb if set to filter the children by the relation type
     * @param foaf_direction $direction to define the link direction
     * @return phrase_list with only the new added phrases
     */
    function load_linking_triples(?verb $vrb, foaf_direction $direction, user_message $msg): phrase_list
    {
        $trp_lst = new triple_list($this->get_user());
        $trp_lst->load_by_phr_lst($this, $msg, $vrb, $direction);
        return $trp_lst->phrase_list();
    }


    /**
     * similar to foaf_parents, but for only one level
     * ex foaf_parent_step
     * @param verb|null $vrb if not null the verbs to filter the parents
     * @param int $level is the number of levels that should be looked into and 0 (zero) loads unlimited levels
     */
    function parents(user_message $msg, ?verb $vrb = null, int $level = 0): phrase_list
    {
        log_debug($vrb->dsp_id());
        $wrd_lst = $this->wrd_lst_all($msg);
        $added_wrd_lst = $wrd_lst->parents($vrb, $msg, $level);
        $added_phr_lst = $added_wrd_lst->phrase_list();

        log_debug($added_phr_lst->name());
        return $added_phr_lst;
    }

    /**
     * get all children
     * e.g. for country it will return Switzerland and also Zurich because Zurich is part of Switzerland
     * similar to all_parents, but the other way round
     * @param verb|null $vrb if set to filter the children by the relation type
     * @returns phrase_list the accumulated list of added words
     */
    function all_children(?verb $vrb, user_message $msg): phrase_list
    {
        $wrd_lst = $this->wrd_lst_all($msg);
        $added_wrd_lst = $wrd_lst->children($vrb, $msg);
        $added_phr_lst = $added_wrd_lst->phrase_list();

        log_debug($added_phr_lst->name());
        return $added_phr_lst;
    }

    /**
     * get the words and triples "below" the given phrases
     * e.g. for "Switzerland" it will return "canton of Zurich"
     *
     * @param verb|null $vrb if set to filter the children by the relation type
     *                       if not set the children are not filtered by the verb
     * @param int $max_level to limit the search depth
     * @return phrase_list with all phrases "below" the original list
     */
    function foaf_children(
        user_message $msg,
        ?verb $vrb = null,
        int $max_level = 0
    ): phrase_list
    {
        return $this->foaf(foaf_direction::DOWN, $msg, $vrb, $max_level);
    }

    /**
     * get the words and triples "below" the given phrases
     * e.g. for "Zurich" it will return "canton of Zurich"
     *
     * @param verb|null $vrb if not null the verbs to filter the parents
     * @param int $max_level to limit the search depth
     * @returns array a list of phrases, that characterises the given phrase
     */
    function foaf_parents(
        user_message $msg,
        ?verb $vrb = null,
        int $max_level = 0
    ): phrase_list
    {
        return $this->foaf(foaf_direction::UP, $msg, $vrb, $max_level);
    }

    /**
     * get the words and triples related the given phrases
     * e.g. for "canton of Zurich" it will return "Zurich" and "Switzerland"
     *
     * @param verb|null $vrb if not null the verbs to filter the parents
     * @param int $max_level to limit the search depth
     * @returns array a list of phrases, that characterises the given phrase
     */
    function foaf_related(
        user_message $msg,
        ?verb $vrb = null,
        int $max_level = 1
    ): phrase_list
    {
        return $this->foaf(foaf_direction::BOTH, $msg, $vrb, $max_level);
    }

    /**
     * get the related words and triples
     * if requested filtered by the verb and number of levels
     * e.g. for "Switzerland" and "DOWN" it will return "canton of Zurich"
     * e.g. for "Zurich" and "UP" it will return "canton of Zurich"
     *
     * @param foaf_direction $direction to select either the parents, children or all related words ana triples
     * @param verb|null $vrb if set to filter the children by the relation type
     *                       if not set the children are not filtered by the verb
     * @param int $max_level to limit the search depth
     * @return phrase_list with all phrases "below" the original list
     */
    private function foaf(
        foaf_direction $direction,
        user_message   $msg,
        ?verb          $vrb = null,
        int            $max_level = 0
    ): phrase_list
    {
        $level = 0;
        $added_phr_lst = new phrase_list($this->get_user()); // list of the added phrases
        $added_phr_lst = $this->foaf_level(
            $level, $added_phr_lst, $vrb, $direction, $max_level, $msg
        );

        log_debug($added_phr_lst->name());
        return $added_phr_lst;
    }

    /**
     * get the direct children
     * e.g. for country it will return Switzerland, but not Zurich
     * similar to foaf_children, but for only one level so ex the foaf_child_step
     * @param verb|null $vrb if set to filter the children by the relation type
     * @return phrase_list the phrase list of the direct children without th original list
     */
    function direct_children(user_message $msg, ?verb $vrb = null): phrase_list
    {
        $wrd_lst = $this->wrd_lst_all($msg);
        $added_wrd_lst = $wrd_lst->direct_children($vrb, $msg);
        $added_phr_lst = $added_wrd_lst->phrase_list();

        log_debug($added_phr_lst->dsp_id());
        return $added_phr_lst;
    }

    /**
     * @return phrase_list list of phrases that are related to this phrase list
     * e.g. for "ABB" and "Daimler" it will return "company" (but not "ABB"???)
     */
    function is(user_message $msg): phrase_list
    {
        global $sys;
        $phr_lst = $this->foaf_parents($msg, $sys->verb(verbs::IS));
        log_debug($this->dsp_id() . ' is ' . $phr_lst->dsp_name());
        return $phr_lst;
    }

    /**
     * the categories of the phrases of this list e.g. "mathematical constant" for "Pi (math)"
     *
     * a word is linked to its category by an 'is a' triple, so is() finds the category by
     * following the links up from the word; a triple with the verb 'is a' is itself that link,
     * and nothing links away from it, so its category is the phrase it points to: "Pi (math)"
     * is "Pi is a mathematical constant" and is() alone returns nothing for it
     *
     * the phrase of a group carries the object id only, so the verb and the target of a triple
     * are read from the database here before they can be used
     *
     * @param user_message $msg to collect the problems while reading the triples
     * @return phrase_list the categories of the phrases of this list without duplicates
     */
    function categories(user_message $msg): phrase_list
    {
        $cat_lst = $this->is($msg);
        foreach ($this->lst() as $phr) {
            if ($phr->is_triple()) {
                // is_triple() answers by the class of the object or by the sign of the phrase id,
                // whereas id_obj() needs the object, so without it the triple with the id zero
                // would be read here and the category would be missing without any message
                $trp_id = $phr->id_obj();
                if ($trp_id == 0) {
                    log_err_msg('the triple of ' . $phr->dsp_id()
                        . ' is not loaded, so its category cannot be read', $msg);
                } else {
                    $trp = new triple($this->get_user());
                    $trp->load_by_id($trp_id, $msg);
                    if ($trp->get_verb_code_id() == verbs::IS) {
                        $cat_lst->add($trp->get_to());
                    }
                }
            }
        }
        log_debug($this->dsp_id() . ' is a ' . $cat_lst->dsp_name());
        return $cat_lst;
    }

    /**
     * the members of the categories of this list e.g. "Pi (math)" and "𝑒 (math)" for
     * "mathematical constant", so the counterpart of categories()
     *
     * a member is linked to its category by an 'is a' triple and a value of the member is keyed
     * by that triple (the pi value by "Pi (math)"), so the linking triples are returned and not
     * the linked words: are() dissolves a category triple into its words first (see wrd_lst_all)
     * and returns the words below them, so it can never return the phrases that carry the values
     *
     * the list itself is kept, so a value assigned to the category is a member too
     *
     * @param user_message $msg to collect the problems while reading the triples
     * @return phrase_list the linking triples of the categories and the categories themselves
     */
    function category_members(user_message $msg): phrase_list
    {
        global $sys;

        $mbr_lst = $this->load_linking_triples($sys->verb(verbs::IS), foaf_direction::DOWN, $msg);
        $mbr_lst->merge($this);
        log_debug($this->dsp_id() . ' are ' . $mbr_lst->dsp_name());
        return $mbr_lst;
    }

    /**
     * get the related phrase
     * e.g. for "city" it will return "Zurich", "Bern" and "Geneva"
     *
     * @return phrase_list a list of phrases that are related to this phrase list
     */
    function are(user_message $msg): phrase_list
    {
        global $sys;
        log_debug($this->dsp_id());
        $phr_lst = $this->all_children($sys->verb(verbs::IS), $msg);
        log_debug($this->dsp_id() . ' are ' . $phr_lst->dsp_id());
        $phr_lst->merge($this);
        log_debug($this->dsp_id() . ' merged into ' . $phr_lst->dsp_id());
        return $phr_lst;
    }

    /**
     * @returns phrase_list a list of phrases that are related to this phrase list
     */
    function contains(user_message $msg): phrase_list
    {
        global $sys;
        $phr_lst = $this->all_children($sys->verb(verbs::PART_NAME), $msg);
        $phr_lst->merge($this);
        log_debug($this->dsp_id() . ' contains ' . $phr_lst->name());
        return $phr_lst;
    }


    /*
     * info
     */

    /**
     * @returns bool true if the phrase list is empty
     */
    function empty(): bool
    {
        if ($this->count() <= 0) {
            return true;
        } else {
            return false;
        }
    }

    /**
     * @return string a unique id of the phrase list
     */
    function id(): string
    {
        $result = 'null';
        $id_lst = $this->id_lst();
        if ($this->count() > 0) {
            asort($id_lst);
            $result = implode(",", $id_lst);
        }
        return $result;
    }

    /**
     * @param user_message $msg to report a phrase that is in the list twice
     * @return phrase_list with all phrases that does not yet have a database id
     */
    function missing_ids(user_message $msg): phrase_list
    {
        $phr_lst = new phrase_list($this->get_user());
        foreach ($this->lst() as $phr) {
            if ($phr->id() == 0) {
                $phr_lst->add_by_key($phr, false, $msg);
            }
        }
        return $phr_lst;
    }


    /**
     * @returns bool true if none of the phrase list id needs more than 16 bit
     *          the most often used phrases should have an id below 2^16 / 2 - 1 = 32767
     */
    function prime_only(): bool
    {
        $result = true;
        foreach ($this->lst() as $phr) {
            if ($phr->id() > 32767 or $phr->id() < -32767) {
                $result = false;
            }
        }
        return $result;
    }

    /**
     * @returns bool true if at least one id is positive or not used to avoid exceeding PHP_INT_MAX
     */
    function one_positiv(): bool
    {
        $result = false;
        foreach ($this->lst() as $phr) {
            if ($phr->id() > 0) {
                $result = true;
            }
        }
        return $result;
    }

    /**
     * get the phrase ids as an array
     * switch to ids() if possible
     * @return array with the ids of theis phrase list
     */
    function id_lst(): array
    {
        return $this->phrase_ids()->lst;
    }

    /**
     * get the phrase ids as an array
     * switch to ids() if possible
     * @return array with the ids of theis phrase list
     */
    function obj_id_lst(): array
    {
        $result = array();
        if (count($this->lst()) > 0) {
            foreach ($this->lst() as $phr) {
                $result[] = $phr->id();
            }
        }
        return $result;
    }

    /**
     * @return phr_ids with the sorted phrase ids where a triple has a negative id
     */
    function phrase_ids(): phr_ids
    {
        $lst = array();
        // the ids already added as keys, because the keys of $lst are only the positions
        $used = array();
        if (count($this->lst()) > 0) {
            foreach ($this->lst() as $phr) {
                // use only valid ids
                if ($phr->id() <> 0) {
                    if (!array_key_exists($phr->id(), $used)) {
                        $used[$phr->id()] = true;
                        $lst[] = $phr->id();
                    }
                }
            }
        }
        asort($lst);
        return (new phr_ids($lst));
    }

    /**
     * @return array with the word ids
     */
    function wrd_ids(): array
    {
        $result = array();
        if (count($this->lst()) > 0) {
            foreach ($this->lst() as $phr) {
                // use only valid word ids
                if ($phr->is_word()) {
                    $result[] = $phr->obj_id();
                }
            }
        }
        asort($result);
        return $result;
    }

    /**
     * @return array with the triple ids (converted from the negative phrase ids)
     */
    function trp_ids(): array
    {
        $result = array();
        if (count($this->lst()) > 0) {
            foreach ($this->lst() as $phr) {
                // use only valid triple ids
                if (!$phr->is_word()) {
                    $result[] = $phr->obj_id();
                }
            }
        }
        asort($result);
        return $result;
    }

    /**
     * return an url with the phrase ids
     * the order of the ids is used to sort the phrases for the user
     */
    function id_url(): string
    {
        $result = '';
        if (count($this->lst()) > 0) {
            $result = '&phrases=' . implode(",", $this->id_lst());
        }
        return $result;
    }

    /**
     * the old long form to encode
     */
    function id_url_long(): string
    {
        $lib = new library();
        return $lib->ids_to_url($this->id_lst(), "phrase");
    }

    /**
     * @returns bool true if all phrases of the list have a name and an id
     */
    function loaded(?phr_ids $ids = null): bool
    {
        $result = true;
        if ($ids != null) {
            $ids_to_load = $ids->lst;
            $ids_loaded = $this->id_lst();
            $ids_to_load = array_diff($ids_to_load, $ids_loaded);
            if (count($ids_to_load) > 0) {
                $result = false;

            }
        }
        foreach ($this->lst() as $phr) {
            if ($phr->id() == 0 or $phr->name() == '') {
                $result = false;
            }
        }
        return $result;
    }


    /*
     * select
     */

    /**
     * makes sure that all combinations of "are" and "contains" are included
     * @return phrase_list with the additional are and contains phrases
     */
    function are_and_contains(user_message $msg): phrase_list
    {
        log_debug('phrase_list->are_and_contains for ' . $this->dsp_id());

        // this first time get all related items
        $phr_lst = clone $this;
        $phr_lst = $phr_lst->are($msg);
        $phr_lst = $phr_lst->contains($msg);
        $added_lst = clone $phr_lst;
        $added_lst->remove($this);
        // ... and after that get only for the new
        if ($added_lst->count() > 0) {
            $loops = 0;
            log_debug('added ' . $added_lst->dsp_id() . ' to ' . $phr_lst->name());
            do {
                $next_lst = clone $added_lst;
                $next_lst = $next_lst->are($msg);
                $added_lst = $next_lst->contains($msg);
                $added_lst->remove($phr_lst);
                if ($added_lst->count() > 0) {
                    log_debug('add ' . $added_lst->dsp_id() . ' to ' . $phr_lst->name());
                }
                $phr_lst->merge($added_lst);
                $loops++;
            } while ($added_lst->count() > 0 and $loops < def::MAX_LOOP);
        }
        log_debug($this->dsp_id() . ' are_and_contains ' . $phr_lst->name());
        return $phr_lst;
    }

    /**
     * add all potential differentiator phrases of the phrase lst e.g. get "energy" for "sector"
     */
    function differentiators(user_message $msg): phrase_list
    {
        global $sys;
        log_debug('for ' . $this->dsp_id());
        $phr_lst = $this->all_children($sys->verb(verbs::CAN_CONTAIN), $msg);
        log_debug('merge ' . $this->dsp_id());
        $this->merge($phr_lst);
        log_debug($phr_lst->dsp_id() . ' for ' . $this->dsp_id());
        return $phr_lst;
    }

    /**
     * same as differentiators, but including the subtypes e.g. get "energy" and "wind energy" for "sector" if "wind energy" is part of "energy"
     */
    function differentiators_all(user_message $msg): phrase_list
    {
        global $sys;
        log_debug('for ' . $this->dsp_id());
        // this first time get all related items
        $phr_lst = $this->all_children($sys->verb(verbs::CAN_CONTAIN), $msg);
        $phr_lst = $phr_lst->are($msg);
        $added_lst = $phr_lst->contains($msg);
        $added_lst->remove($this);
        // ... and after that get only for the new
        if ($added_lst->count() > 0) {
            $loops = 0;
            log_debug('added ' . $added_lst->dsp_id() . ' to ' . $phr_lst->name());
            do {
                $next_lst = $added_lst->all_children($sys->verb(verbs::CAN_CONTAIN), $msg);
                $next_lst = $next_lst->are($msg);
                $added_lst = $next_lst->contains($msg);
                $added_lst->remove($phr_lst);
                if ($added_lst->count() > 0) {
                    log_debug('add ' . $added_lst->name() . ' to ' . $phr_lst->name());
                }
                $phr_lst->merge($added_lst);
                $loops++;
            } while ($added_lst->count() > 0 and $loops < def::MAX_LOOP);
        }
        log_debug($phr_lst->name() . ' for ' . $this->dsp_id());
        return $phr_lst;
    }

    /**
     * similar to differentiators, but only a filtered list of differentiators is viewed to increase speed
     */
    function differentiators_filtered(phrase_list $filter_lst, user_message $msg): phrase_list
    {
        log_debug('for ' . $this->dsp_id());
        $result = $this->differentiators_all($msg);
        $result = $result->del_list($filter_lst);
        log_debug($result->dsp_id());
        return $result;
    }

    /**
     * to get the best matching time phrase from the list based on the given point in time,
     * a fixed definition is used instead of a LLM KI-based guess to have consist results
     * e.g. if the date ist 2022-08-26, the year 2022 is returned
     *
     * if this phrase list is empty, it should loaded from the database
     *
     * @param phrase $typ the time period description that should be preferred selected
     * @param user_message $msg to collect the problems and suggested solutions for the user
     * @param DateTime|null $time the point in time that should be used for matching
     * @param phrase_list|null $phr_lst use this phrase list for the selection if not null
     * @return phrase|null the phrase that matches best the phrase from the list and the $typ
     */
    function best_matching_time(
        phrase       $typ,
        user_message $msg,
        ?DateTime    $time = null,
        ?phrase_list $phr_lst = null
    ): ?phrase
    {
        $phr = null;
        if ($typ->is_year()) {
            $phr = $this->get_year($time->format('Y'));
        } else {
            $msg->add(msg_id::PHRASE_TYPE_UNEXPECTED, [
                msg_id::VAR_PHRASE_NAME => $typ->dsp_id(),
                msg_id::VAR_FUNCTION_NAME => 'get a time word representing now',
            ]);
        }
        return $phr;
    }

    /**
     * @param string $name the year e.g. "2022"
     * @return phrase|null the time phrase of this list with the year in its name e.g. the word "2022",
     *                     but not a phrase without the time type e.g. the triple "2022 (year)"
     */
    function get_year(string $name): ?phrase
    {
        $year = null;
        foreach ($this->lst() as $phr) {
            // a year has the time type, because there is no phrase type for a year
            if ($phr->is_type(phrase_type_shared::TIME) and str_contains($phr->name(), $name)) {
                $year = $phr;
            }
        }
        return $year;
    }


    /*
     * check
     */

    /**
     * @return bool true if this phrase list has at least one entry
     */
    function is_valid(): bool
    {
        $result = true;
        if ($this->count() <= 0) {
            $result = false;
        }
        return $result;
    }


    /*
     * modify
     */

    /**
     * add a list of words to the phrase list, but only if it is not yet part of the phrase list
     *
     * @param word_list|null $wrd_lst_to_add the list of words to add as a word list object
     * @returns bool true is at least one word has been added
     */
    function add_wrd_lst(?word_list $wrd_lst_to_add): bool
    {
        $result = false;
        // check parameters
        if ($wrd_lst_to_add != null) {
            if ($wrd_lst_to_add->lst() != null) {
                foreach ($wrd_lst_to_add->lst() as $wrd) {
                    if ($this->add($wrd->phrase())) {
                        $result = true;
                    }
                }
            }
        }
        return $result;
    }

    /**
     * add a list of triples to the phrase list, but only if it is not yet part of the phrase list
     *
     * @param word_list|null $trp_lst_to_add the list of words to add as a word list object
     * @returns bool true is at least one word has been added
     */
    function add_trp_lst(?triple_list $trp_lst_to_add): bool
    {
        $result = false;
        // check parameters
        if ($trp_lst_to_add != null) {
            if ($trp_lst_to_add->lst() != null) {
                foreach ($trp_lst_to_add->lst() as $trp) {
                    if ($this->add($trp->phrase())) {
                        $result = true;
                    }
                }
            }
        }
        return $result;
    }

    /**
     * add one phrase by the id to the phrase list, but only if it is not yet part of the phrase list
     * the new phrases are not loaded from the database, which should be done later if required
     * @param int $phr_id_to_add the id that should be added
     */
    function add_id(int $phr_id_to_add): void
    {
        log_debug('phrase_list->add_id (' . $phr_id_to_add . ')');
        if ($phr_id_to_add <> 0) {
            if (!in_array($phr_id_to_add, $this->id_lst())) {
                $phr_to_add = new phrase($this->get_user());
                $phr_to_add->set_id($phr_id_to_add);

                $this->add($phr_to_add);
            }
        }
    }

    /**
     * add one phrase to the phrase list defined by the phrase name
     */
    function add_name(string $phr_name_to_add, user_message $msg): void
    {
        log_debug('phrase_list->add_name "' . $phr_name_to_add . '"');
        if (is_null($this->get_user()->id)) {
            log_err("The user must be set.", "phrase_list->add_name");
        } else {
            $phr_to_add = new phrase($this->get_user());
            $phr_to_add->load_by_name($phr_name_to_add, $msg);

            if ($phr_to_add->id() <> 0) {
                $this->add($phr_to_add);
            } else {
                log_err('"' . $phr_name_to_add . '" not found.', "phrase_list->add_name");
            }
        }
        log_debug('added "' . $phr_name_to_add . '" to ' . $this->dsp_id() . ')');
    }

    /**
     * del one phrase to the phrase list, but only if it is not yet part of the phrase list
     * @param phrase $phr_to_del the phrase that should be removed from the list
     */
    function del(phrase $phr_to_del, user_message $msg): void
    {
        log_debug($phr_to_del->dsp_id());
        $phr_ids = $this->id_lst();
        if (count($phr_ids) > 0) {
            if (in_array($phr_to_del->id(), $phr_ids)) {
                $del_pos = array_search($phr_to_del->id(), $phr_ids);
                if ($this->get_by_key($del_pos, $msg)->id() == $phr_to_del->id()) {
                    unset($this->lst()[$del_pos]);
                } else {
                    log_err('Remove of ' . $phr_to_del->dsp_id() . ' failed');
                }
            }
        }
    }

    /**
     * add the phrases of the given list to this list
     * but avoid duplicates by the name
     * merge as a function, because the array_merge does not create an object
     * @param phrase_list $lst_to_add with the phrases to be added by the name
     * @return phrase_list this all phrases of this and the given list
     */
    function merge_by_name(phrase_list $lst_to_add): phrase_list
    {
        if (!$lst_to_add->is_empty()) {
            foreach ($lst_to_add->lst() as $phr_to_add) {
                $this->add_by_key($phr_to_add);
            }
        }
        return $this;
    }

    /**
     * keep only the phrases of this list that are also in the filter list
     * e.g. out of "2014", "2015", "2016", "2017"
     *      with the filter "2016", "2017","2018"
     *      the result is "2016", "2017"
     * @param phrase_list $filter_lst a phrase list with the phrases that should be kept
     * @returns phrase_list a copy of this list with only the phrases that are also in the filter list
     */
    function del_list(phrase_list $filter_lst): phrase_list
    {
        $result = clone $this;

        // check and adjust the parameters
        if (get_class($filter_lst) == word_list::class) {
            $filter_phr_lst = $filter_lst->phrase_list();
        } else {
            $filter_phr_lst = $filter_lst;
        }
        if (!isset($filter_phr_lst)) {
            log_err('Phrases to delete are missing.', 'phrase_list->diff');
        }
        if (get_class($filter_phr_lst) <> phrase_list::class) {
            log_err(get_class($filter_phr_lst) . ' cannot be used to delete phrases.', 'phrase_list->diff');
        }

        if (!$result->is_empty()) {
            $phr_lst = array();
            $lst_ids = $filter_phr_lst->id_lst();
            foreach ($result->lst() as $phr) {
                if (in_array($phr->id(), $lst_ids)) {
                    $phr_lst[] = $phr;
                }
            }
            $result->set_lst($phr_lst);
            log_debug($result->dsp_id());
        }
        return $result;
    }

    /**
     * filters a phrase list by an id list
     * e.g. out of "2014 (1)", "2015 (2)", "2016 (3)", "2017 (4)"
     *      with the filter 2, 3
     *      the result is "2015 (2)", "2016 (3)"
     * @param phr_ids $id_lst a list with the phrase ids that should be used from this list
     * @returns phrase_list a copy of this list with only the phrases of the given ids
     */
    function filter_by_ids(phr_ids $id_lst): phrase_list
    {
        $result = clone $this;

        if (empty($id_lst->lst)) {
            // return an empty list
            $result = new phrase_list($this->get_user());
        } else {
            $result = clone $this;
            $phr_lst = array();
            $lst_ids = $id_lst->lst;
            foreach ($result->lst() as $phr) {
                if (in_array($phr->id(), $lst_ids)) {
                    $phr_lst[] = $phr;
                }
            }
            $result->set_lst($phr_lst);
            log_debug($result->dsp_id());
        }
        return $result;
    }

    /**
     * leave only the valid words and triples in this list
     * @return void
     */
    function filter_valid(): void
    {
        $lst = [];
        foreach ($this->lst() as $phr) {
            if ($phr->is_valid()) {
                $lst[] = $phr;
            }
        }
        $this->set_lst($lst);
    }

    /**
     * diff as a function, because the array_diff does not seem to work for an object list
     *
     * e.g. for "2014", "2015", "2016", "2017"
     * and delete list of "2016", "2017","2018"
     * the result is "2014", "2015"
     *
     * @param phrase_list $del_lst is the list of phrases that should be removed from this list object
     */
    function get_diff(phrase_list $del_lst): phrase_list
    {
        log_debug('phrase_list->diff of ' . $del_lst->dsp_id() . ' and ' . $this->dsp_id());

        $result = clone new phrase_list($this->get_user());
        if (!$this->is_empty()) {
            $lst_ids = $del_lst->id_lst();
            foreach ($this->lst() as $phr) {
                if (!in_array($phr->id(), $lst_ids)) {
                    $result->add($phr);
                }
            }
        }
        return $result;
    }

    /**
     * diff as a function, because the array_diff does not seem to work for an object list
     *
     * e.g. for "2014", "2015", "2016", "2017"
     * and delete list of "2016", "2017","2018"
     * the result is "2014", "2015"
     *
     * @param phrase_list $del_lst is the list of phrases that should be removed from this list object
     */
    function remove(phrase_list $del_lst): void
    {
        log_debug('phrase_list->diff of ' . $del_lst->dsp_id() . ' and ' . $this->dsp_id());

        if (!$this->is_empty()) {
            $result = array();
            $lst_ids = $del_lst->id_lst();
            foreach ($this->lst() as $phr) {
                if (!in_array($phr->id(), $lst_ids)) {
                    $result[] = $phr;
                }
            }
            $this->set_lst($result);
        }

        log_debug($this->dsp_id());
    }

    /**
     * remove the phrases of the given term list from this list object
     *
     * e.g. for "2014", "2015", "2016", "2017"
     * and delete list of "2016", "2017","2018"
     * the result is "2014", "2015"
     *
     * the term ids cannot be compared directly with the phrase ids, because a term
     * uses a different id encoding than a phrase (e.g. word id 2 is term id 3 but
     * phrase id 2), so the term list is cast to a phrase list before the diff
     *
     * @param term_list $del_lst is the list of terms whose phrases should be removed from this list object
     */
    function remove_terms(term_list $del_lst): void
    {
        $this->remove($del_lst->phrase_list());
    }

    /**
     * same as diff but sometimes this name looks better
     */
    function not_in(phrase_list $del_phr_lst): void
    {
        log_debug('phrase_list->not_in get out of ' . $this->dsp_name() . ' not in ' . $del_phr_lst->name() . ')');
        $this->remove($del_phr_lst);
    }
    /*
    // keep only those phrases in the list that are not in the list to delete
    // e.g. for "2014", "2015", "2016", "2017" and the exclude list of "2016", "2017","2018" the result is "2014", "2015"
    function not_in($del_phr_lst) {
      zu_debug('phrase_list->not_in');
      foreach ($this->lst() AS $phr) {
        if ($phr->id() != 0) {
          if (in_array($phr->id, $del_phr_lst->ids)) {
            $del_pos = array_search($phr->id, $this->ids);
            zu_debug('phrase_list->not_in -> to exclude ('.$this->get($del_pos(->name.')');
            unset ($this->lst[$del_pos]);
            unset ($this->ids[$del_pos]);
          }
        }
      }
      zu_debug('phrase_list->not_in -> '.$this->dsp_id());
    }
    */

    /**
     * similar to diff, but using an id array to exclude instead of a phrase list object
     */
    function diff_by_ids($del_phr_ids): void
    {
        $this->id_lst();
        foreach ($del_phr_ids as $del_phr_id) {
            if ($del_phr_id > 0) {
                log_debug('phrase_list->diff_by_ids ' . $del_phr_id);
                if ($del_phr_id > 0 and in_array($del_phr_id, $this->id_lst())) {
                    $del_pos = array_search($del_phr_id, $this->id_lst());
                    unset($this->lst()[$del_pos]);
                }
            }
        }
        //$this->ids = array_diff($this->ids, $del_phr_ids);
        log_debug($this->dsp_id());
    }

    /**
     * look at a phrase list and remove the general phrase, if there is a more specific phrase also part of the list e.g. remove "country", but keep "Switzerland"
     */
    function keep_only_specific(): array
    {
        log_debug('phrase_list->keep_only_specific (' . $this->dsp_id());
        $lib = new library();

        $result = $this->id_lst();
        foreach ($this->lst() as $phr) {
            // temp workaround utils the reason is found, why the user is sometimes not set
            if (!isset($phr->usr)) {
                $phr->set_user($this->get_user());
            }
            $phr_lst_is = $phr->is();
            if (isset($phr_lst_is)) {
                if (!empty($phr_lst_is->ids)) {
                    $result = $lib->lst_not_in($result, $phr_lst_is->ids);
                    log_debug($phr->name() . ' is of type ' . $phr_lst_is->dsp_id());
                }
            }
        }

        log_debug(implode(",", $result));
        return $result;
    }

    /**
     * @return bool true if a phrase lst contains a time phrase
     */
    function has_time(user_message $msg): bool
    {
        $result = false;
        $lib = new library();
        // loop over the phrase ids and add only the time ids to the result array
        foreach ($this->lst() as $phr) {
            log_debug('check (' . $phr->name() . ')');
            if ($result == false) {
                if ($phr->is_time($msg)) {
                    $result = true;
                }
            }
        }
        log_debug($lib->dsp_bool($result));
        return $result;
    }

    /**
     * @return bool true if a phrase lst contains a measure phrase
     */
    function has_measure(user_message $msg): bool
    {
        log_debug('for ' . $this->dsp_id());
        $result = false;
        $lib = new library();
        // loop over the phrase ids and add only the time ids to the result array
        foreach ($this->lst() as $phr) {
            log_debug('check ' . $phr->dsp_id());
            if ($result == false) {
                if ($phr->is_measure($msg)) {
                    $result = true;
                }
            }
        }
        log_debug($lib->dsp_bool($result));
        return $result;
    }

    /**
     * @return bool true if a phrase lst contains a scaling phrase
     */
    function has_scaling(): bool
    {
        $result = false;
        $lib = new library();
        // loop over the phrase ids and add only the time ids to the result array
        foreach ($this->lst() as $phr) {
            log_debug('check ' . $phr->dsp_id());
            if ($result == false) {
                if ($phr->is_scaling()) {
                    $result = true;
                }
            }
        }
        log_debug($lib->dsp_bool($result));
        return $result;
    }

    /**
     * @return bool true if a phrase lst contains a percent scaling phrase, which is used for a predefined formatting of the value
     */
    function has_percent(user_message $msg): bool
    {
        $result = false;
        $lib = new library();
        // loop over the phrase ids and add only the time ids to the result array
        foreach ($this->lst() as $phr) {
            // temp solution for testing
            $phr->set_user($this->get_user());
            log_debug('check ' . $phr->dsp_id());
            if ($result == false) {
                if ($phr->is_percent($msg)) {
                    $result = true;
                }
            }
        }
        log_debug($lib->dsp_bool($result));
        return $result;
    }

    /**
     * get all words of this phrase list that have at least one time term
     * TODO Prio 2 use a phrase list instead of a word list because the same word can be of type time and id
     * @return word_list the list object of the time words (not the time phrases!)
     */
    function time_word_list(user_message $msg): word_list
    {
        $wrd_lst = $this->wrd_lst_all($msg);
        $result = $wrd_lst->time_lst($msg);
        $result->set_user($this->get_user());
        return $result;
    }

    function time_list(user_message $msg): phrase_list
    {
        $lst = new phrase_list($this->get_user());
        foreach ($this->lst() as $phr) {
            if ($phr->is_time($msg)) {
                $lst->add($phr);
            }
        }
        return $lst;
    }

    /**
     * the phrases of this list with the given type, added without a new ready check, because they are in this list
     * already and a triple of the system phrases is often known by its id, name and type only e.g. "megawatt hour"
     * as the to of a symbol triple, whose formula would otherwise not be preloaded
     *
     * @param string $phr_typ code_id of the type that should be selected
     * @return phrase_list the phrases of this list with the type
     */
    function get_by_type(string $phr_typ): phrase_list
    {
        $lst = new phrase_list($this->get_user());
        foreach ($this->lst() as $phr) {
            if ($phr->is_type($phr_typ)) {
                $lst->add_direct($phr);
            }
        }
        return $lst;
    }

    /**
     * @param string $phr_typ code_id of the type that should be selected
     * @return array
     */
    function get_names_by_type(string $phr_typ): array
    {
        return $this->get_by_type($phr_typ)->names();
    }

    /**
     * @return phrase with the most useful time phrase
     */
    function time_useful(user_message $msg): ?phrase
    {
        log_debug('phrase_list->time_useful for ' . $this->dsp_name());

        $result = null;

        $wrd_lst = $this->wrd_lst_all($msg);
        $time_wrds = $wrd_lst->time_lst($msg);
        log_debug('phrase_list->time_useful times ');
        log_debug('phrase_list->time_useful times ' . implode(",", $time_wrds->ids()));
        foreach ($time_wrds->ids() as $time_id) {
            if (is_null($result)) {
                $time_wrd = new word($this->get_user());
                $time_wrd->load_by_id($time_id, $msg);
                // return a phrase not a word because "Q1" can be also a wikidata Qualifier and to differentiate this, "Q1 (Quarter)" should be returned
                $result = $time_wrd->phrase();
            } else {
                log_warning("The word list contains more time word than supported by the program.", "phrase_list->time_useful");
            }
        }
        //$result = zu_lst_to_flat_lst($phrase_lst);
        //$result = clone $this;
        //$result->wlsort();
        //$result = $phrase_lst;
        //asort($result);
        // sort
        //print_r($phrase_lst);

        // get the most often time type e.g. years if the list contains more than 5 years
        //$type_most_used = zut_time_type_most_used ($phrase_lst);

        // if nothing special is defined try to select 20 % outlook to the future
        // get the latest time without estimate
        // check the number of none estimate results
        // if the hist is longer than it should be, define the start phrase
        // fill from the start phrase the default number of phrases


        //zu_debug('phrase_list->time_useful -> '.$result->name());
        return $result;
    }

    /**
     * get the most useful time for the given words
     * TODO Prio 2 review
     * @param term_list|null $trm_lst a list of preloaded terms that should be used for the transformation
     * @return phrase|null with the most useful time phrase
     */
    function assume_time(user_message $msg, ?term_list $trm_lst = null): ?phrase
    {
        $time_phr = null;
        $wrd_lst = $this->wrd_lst_all($msg);
        $time_wrd = $wrd_lst->assume_time($msg, $trm_lst);
        if ($time_wrd != null) {
            $time_phr = $time_wrd;
        }
        return $time_phr;
    }

    /**
     * filter the measure phrases out of the list of phrases
     * @return phrase_list with the measure phrases
     */
    function measure_lst(user_message $msg): phrase_list
    {
        global $sys;
        log_debug('phrase_list->measure_lst(' . $this->dsp_id());
        $lib = new library();

        $result = new phrase_list($this->get_user());
        $measure_type = $sys->typ_lst->phr_typ->id(phrase_type_shared::MEASURE);
        // loop over the phrase ids and add only the time ids to the result array
        foreach ($this->lst() as $phr) {
            if (get_class($phr) <> phrase::class and get_class($phr) <> word::class) {
                log_warning('The phrase list contains ' . $this->dsp_id() . ' of type ' . get_class($phr) . ', which is not supposed to be in the list.', 'phrase_list->measure_lst');
                log_debug('phrase_list->measure_lst contains object ' . get_class($phr) . ', which is not a phrase');
            } else {
                if ($phr->type_id($msg) == $measure_type) {
                    $result->add($phr);
                    log_debug('found (' . $phr->name() . ')');
                } else {
                    log_debug($phr->name() . ' has type id ' . $phr->type_id($msg) . ', which is not the measure type id ' . $measure_type);
                }
            }
        }
        log_debug($lib->dsp_count($result->lst()));
        return $result;
    }

    /**
     * filter the scaling phrases out of the list of phrases
     * @return phrase_list with the scaling phrases
     */
    function scaling_lst(): phrase_list
    {
        log_debug('phrase_list->scaling_lst(' . $this->dsp_id());
        $lib = new library();

        $result = new phrase_list($this->get_user());
        // loop over the phrases and add only the scaling phrases to the result list
        foreach ($this->lst() as $phr) {
            if ($phr->is_scaling()) {
                $result->add($phr);
                log_debug('found (' . $phr->name() . ')');
            } else {
                log_debug('not found (' . $phr->name() . ')');
            }
        }
        log_debug($lib->dsp_count($result->lst()));
        return $result;
    }

    /**
     * Exclude all time phrases out of the list of phrases
     */
    function ex_time(user_message $msg): void
    {
        log_debug($this->dsp_id());
        $del_wrd_lst = $this->time_word_list($msg);
        $del_phr_lst = $del_wrd_lst->phrase_list();
        $this->remove($del_phr_lst);
    }

    /**
     * Exclude all measure phrases out of the list of phrases
     */
    function ex_measure(user_message $msg): void
    {
        $del_phr_lst = $this->measure_lst($msg);
        $this->remove($del_phr_lst);
        log_debug($this->dsp_name() . ' (exclude measure ' . $del_phr_lst->dsp_name() . ')');
    }

    /**
     * Exclude all scaling phrases out of the list of phrases
     */
    function ex_scaling(): void
    {
        $del_phr_lst = $this->scaling_lst();
        $this->remove($del_phr_lst);
        log_debug($this->dsp_name() . ' (exclude scaling ' . $del_phr_lst->dsp_name() . ')');
    }

    /**
     * sort the phrase object list by name
     * TODO Prio 2 use the sort function of the named list
     * TODO Prio 1 check if a unit test exists
     * @return array list with the phrases (not a phrase list object!) sorted by name
     */
    function name_sort(user_message $msg): array
    {
        log_debug($this->dsp_id() . ' and user ' . $this->get_user()->name);
        $lib = new library();

        $name_lst = array();
        $result = array();
        $pos = 0;
        foreach ($this->lst() as $phr) {
            $name_lst[$pos] = $phr->name();
            $pos++;
        }
        asort($name_lst);
        log_debug('sorted "' . implode('","', $name_lst) . '" (' . $lib->dsp_array(array_keys($name_lst)) . ')');
        foreach (array_keys($name_lst) as $sorted_key) {
            log_debug('get ' . $sorted_key);
            $phr_to_add = $this->get_by_key($sorted_key, $msg);
            log_debug('got ' . $phr_to_add->name());
            $result[] = $phr_to_add;
        }
        // check
        if ($this->count() <> count($result)) {
            log_err("Sorting changed the number of phrases from " . $lib->dsp_count($this->lst()) . " to " . $lib->dsp_count($result) . ".", "phrase_list->wlsort");
        } else {
            $this->set_lst($result);
            $this->id_lst();
        }
        log_debug('sorted ' . $this->dsp_id());
        return $result;
    }

    /**
     * sort the phrase object list by id
     * @param user_message $msg to report a phrase that is missing in the list
     * @return phrase_list a new list with the phrases sorted by the phrase id, so the triples with the negative id first
     */
    function sort_by_id(user_message $msg): phrase_list
    {
        $result = clone $this;
        $id_lst = $this->id_lst();
        asort($id_lst);
        $result->set_lst(array());
        foreach (array_keys($id_lst) as $sorted_key) {
            $phr_to_add = $this->get_by_key($sorted_key, $msg);
            $result->add($phr_to_add);
        }
        return $result;
    }

    /**
     * sort the phrase object list by id in reverse order
     * @param user_message $msg to report a phrase that is missing in the list
     * @return phrase_list a new list with the phrases sorted by the phrase id descending, so the words first
     */
    function sort_rev_by_id(user_message $msg): phrase_list
    {
        $result = clone $this;
        $id_lst = $this->id_lst();
        arsort($id_lst);
        $result->set_lst(array());
        foreach (array_keys($id_lst) as $sorted_key) {
            $phr_to_add = $this->get_by_key($sorted_key, $msg);
            $result->add($phr_to_add);
        }
        return $result;
    }

    /**
     * get the last time phrase of the phrase list
     * @return phrase with the last phrase of the type time
     */
    function max_time(): phrase
    {
        log_debug($this->dsp_id() . ' and user ' . $this->get_user()->name);
        $max_phr = new phrase($this->get_user());
        if (!$this->is_empty()) {
            foreach ($this->lst() as $phr) {
                // to be replaced by "is following"
                if ($phr->name() > $max_phr->name()) {
                    log_debug('select (' . $phr->name() . ' instead of ' . $max_phr->name() . ')');
                    $max_phr = clone $phr;
                }
            }
        }
        return $max_phr;
    }

    /**
     * @param user_message $msg to tell the user and the admin that a caller has asked for the group of an empty list
     * @param bool $do_save not used yet, because the group is only created in memory
     * @return group|null the group with only the id set based to this list or null if no group matches
     */
    function get_grp_id(user_message $msg, bool $do_save = true): ?group
    {
        $grp = null;
        if ($this->is_empty()) {
            // an error of the caller, so the text names the callers, which the trace of the log entry does not
            log_err_msg(self::MSG_EMPTY_GROUP . library::caller_chain(), $msg);
        } else {
            $grp = new group($this->get_user());
            $grp_id = new group_id();
            $grp->set_id($grp_id->get_id($this));
            $grp->set_phrase_list(clone $this);
        }
        return $grp;
    }

    /**
     * @return array all phrases that are part of each phrase group of the list
     */
    function common(phrase_list $filter_lst): array
    {
        $result = array();
        $lib = new library();
        log_debug('of ' . $this->dsp_name() . ' and ' . $filter_lst->name());
        if (count($this->lst()) > 0) {
            foreach ($this->lst() as $phr) {
                if (isset($phr)) {
                    log_debug('check if "' . $phr->name() . '" is in ' . $filter_lst->name());
                    if (in_array($phr, $filter_lst->lst())) {
                        $result[] = $phr;
                    }
                }
            }
            $this->set_lst($result);
            $this->id_lst();
        }
        log_debug($lib->dsp_count($this->lst()));
        return $result;
    }

    /**
     * @return phrase_list the combined list of this list and the given list without changing this phrase list
     */
    function concat_unique($join_phr_lst): phrase_list
    {
        log_debug();
        $lib = new library();
        $result = clone $this;
        foreach ($join_phr_lst->lst() as $phr) {
            if (!in_array($phr, $result->lst())) {
                $result->add_by_key($phr);
            }
        }
        log_debug($lib->dsp_count($result->lst()));
        return $result;
    }


    /*
     * data request function
     */

    /**
     * @return value_list all values related to this phrase list
     */
    function val_lst(user_message $msg): value_list
    {
        $val_lst = new value_list($this->get_user());
        $val_lst->load_by_phr_lst($this, $msg, true);
        $val_lst->sort();

        return $val_lst;
    }

    /**
     * @return formula_list all formulas related to this phrase list
     */
    function frm_lst(user_message $msg): formula_list
    {
        $frm_lst = new formula_list($this->get_user());
        $frm_lst->load_by_phr_lst($this, $msg);

        return $frm_lst;
    }


    /**
     * get the best matching value or value list for this phrase list
     * e.g. if for "ABB", "sales" no direct number is found,
     *   1) try to get a formula result, if also no formula result,
     *   2) assume an additional phrase by getting the phrase with the most values for the phrase list
     *      which could be in this case "millions"
     *   3) repeat with 2)
     *
     * e.g. if many numbers matches the phrase list e.g. Nestlé sales million, CHF (and Water, and Coffee)
     *      the value with the least additional phrases is selected
     *
     * @return value the best matching value
     */
    function value(user_message $msg): value
    {
        $val = new value($this->get_user());
        $val->load_by_grp($this->get_grp_id($msg), $msg);

        return $val;
    }

    /**
     * @param user_message $msg to collect the warnings and errors that might be shown to the user or admin
     * @return value the best matching value scaled to one
     */
    function value_scaled(user_message $msg): value
    {
        $val = $this->value($msg);
        $wrd_lst = $this->wrd_lst_all($msg);
        $val->set_number($val->scale($wrd_lst, $msg));

        return $val;
    }


    /*
     * save
     */

    /**
     * save all changes of the phrase list to the database
     * TODO Prio 2 speed up by creation one SQL statement
     *
     * @param user_message $msg the message that should be shown to the user if something went wrong
     * @param import|null $imp the import object with the estimate of the total save time
     * @return bool true if everything has been fine
     */
    function save(user_message $msg, ?import $imp = null): bool
    {
        // get the phrase names that are already in the database
        $db_lst = clone $this;
        $db_lst->reset();
        $db_lst->load_by_names($this->names(), $msg);

        // create a list of phrase that needs to be added and that needs to be updated
        $add_lst = clone $this;
        $add_lst->reset();
        $chg_lst = clone $this;
        $chg_lst->reset();
        foreach ($this->lst() as $phr) {
            $db_phr = $db_lst->get_by_name($phr->name(), $msg);
            if ($db_phr == null) {
                $add_lst->add_by_key($phr);
            } else {
                if ($phr->needs_db_update($db_phr, $msg)) {
                    $chg_lst->add_by_key($phr);
                }
            }
        }

        // add the missing phrase
        foreach ($add_lst->lst() as $phr) {
            // for each item of a list an empty user_message statement should be used
            // so that an issue in one item does not prevent other item from being saved
            $phr_usr_msg = $msg->clone_reset();
            // actual save the phrase to the database
            $phr->save($phr_usr_msg);
            // collect the user message for a consolidated list for the user
            $msg->merge($phr_usr_msg);
        }
        // update the phrase that are needed
        foreach ($chg_lst->lst() as $phr) {
            // for each item of a list an empty user_message statement should be used
            // so that an issue in one item does not prevent other item from being saved
            $phr_usr_msg = $msg->clone_reset();
            // actual save the phrase to the database
            $phr->save($msg);
            // collect the user message for a consolidated list for the user
            $msg->merge($phr_usr_msg);
        }

        return $msg->is_ok();
    }


    /*
     * display
     */

    /**
     * return one string with all names of the list with the link
     */
    function name_linked(): string
    {
        $result = '';
        foreach ($this->lst() as $phr) {
            if ($phr != null) {
                if ($result != '') {
                    $result .= ', ';
                }
                $result .= $phr->name_linked();
            }
        }
        return $result;
    }

    /**
     * @return string one string with all names of the list and reduced in size mainly for debugging
     * this function is called from dsp_id, so no other call is allowed
     */
    function dsp_name(): string
    {
        global $debug;
        $lib = new library();

        $name_lst = $this->names();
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
     * @return string one string with all names of the list
     */
    function name(?int $limit = null): string
    {
        $result = '';
        if ($limit == null) {
            $limit = def::LIST_MIN_NAMES;
        }
        $lib = new library();
        $name_lst = $this->names();
        if (count($name_lst) <= $limit) {
            $result .= '"' . implode('","', $name_lst) . '"';
        } else {
            $result .= '"' . implode('","', array_slice($name_lst, 0, $limit - 1)) . '"';
            $result .= ' ... total ' . $lib->dsp_count($name_lst);
        }
        return $result;
    }

    /**
     * @return array with all phrase names in alphabetic order
     * this function is called from dsp_id, so no call of another function is allowed
     * TODO Prio 2 move to a parent object for phrase list and term list
     */
    function names(bool $ignore_excluded = false, ?int $limit = null): array
    {
        $name_lst = array();
        foreach ($this->lst() as $phr) {
            if ($phr != null) {
                $name_lst[] = $phr->name($ignore_excluded);
            }
        }
        return $name_lst;
    }

    /**
     * @return bool true if the phrase is part of the phrase list
     */
    function does_contain($phr_to_check): bool
    {
        $result = false;

        foreach ($this->lst() as $phr) {
            if ($phr->id() == $phr_to_check->id()) {
                $result = true;
            }
        }

        return $result;
    }

    /**
     * get the phrases of the list selected by the given ids
     * @param phr_ids $ids list of phrase ids to select the terms of this list
     * @return phrase_list the phrases that have been found
     */
    function get_by_ids(phr_ids $ids): phrase_list
    {
        $phr_lst = new phrase_list($this->get_user());
        foreach ($ids->lst as $id) {
            $phr = $this->get($id);
            if ($phr != null) {
                $phr_lst->add($phr);
            }
        }
        return $phr_lst;
    }


    /*
     * review - to be moved to the sql creator
     */

    /**
     * load a list of phrases by a given phrase, verb and direction
     * e.g. for "Zurich" "is a" and "UP" the result is "canton", "city" and "company"
     *
     * @param phrase $phr the phrase which should be used for selecting the words or triples
     * @param verb|null $vrb if set to filter the selection
     * @param foaf_direction $direction to select either the parents, children or all related words ana triples
     * @return bool true if at least one triple found
     */
    function load_by_phr(
        phrase         $phr,
        user_message   $msg,
        ?verb          $vrb = null,
        foaf_direction $direction = foaf_direction::BOTH
    ): bool
    {
        $this->reset();

        // TODO Prio 2 add the linked words e.g. "canton" for "Zurich" "is a" "UP" (also for the direction both)
        //      until then only the triples that use the phrase are added
        $trp_lst = new triple_list($this->get_user());
        $trp_lst->load_by_phr($phr, $msg, $vrb, $direction);
        return $this->add_trp_lst($trp_lst);
    }

    /**
     * load a list of phrases by a given phrase and direction following more than one link level
     *
     * a second level also loads the phrases related to the phrases that the first level has
     * found, e.g. for "column (system)" and "both" the first level gives the column tiers, which
     * "column (system)" can be, and the second level the column definitions, which point to a
     * tier, so that the frontend can fill its cache with one api call instead of one per tier
     *
     * @param phrase $phr the phrase which should be used for selecting the words or triples
     * @param user_message $msg to report a load problem to the caller
     * @param foaf_direction $direction to select either the parents, children or all related phrases
     * @param int $levels the number of link levels to follow, one for the direct links only
     * @return bool true if at least one phrase has been found
     */
    function load_by_phr_levels(
        phrase         $phr,
        user_message   $msg,
        foaf_direction $direction = foaf_direction::BOTH,
        int            $levels = 1
    ): bool
    {
        // the level is user input from the url, so it is bounded here to protect the backend
        if ($levels > self::MAX_LINK_LEVELS) {
            $levels = self::MAX_LINK_LEVELS;
        }
        $result = $this->load_by_phr($phr, $msg, null, $direction);
        // the start phrase is already expanded, so the walk never follows it again
        $done = [$phr->id()];
        for ($i = 1; $i < $levels; $i++) {
            // the phrases of the level before are taken before the load, because the load adds
            // to this list and a phrase already expanded must not be followed a second time,
            // which also ends a circular link chain
            $next = [];
            foreach ($this->lst() as $lst_phr) {
                if (!in_array($lst_phr->id(), $done)) {
                    $done[] = $lst_phr->id();
                    $next[] = $lst_phr;
                }
            }
            foreach ($next as $lst_phr) {
                // only the triples, because a phrase is linked to another phrase by a triple and
                // the word part of load_by_phr would only add a warning for the still empty list
                $trp_lst = new triple_list($this->get_user());
                $trp_lst->load_by_phr($lst_phr, $msg, null, $direction);
                if ($this->add_trp_lst($trp_lst)) {
                    $result = true;
                }
            }
        }
        return $result;
    }

    /**
     * load the from and to of the triples that the links of this list point to
     *
     * a list load fills the from and to of each link with the id and the name only, so a triple
     * nested in a link carries no from and to of its own; the frontend needs them e.g. to head a
     * table by the phrase that the page phrase is built from ("problem" of "global problem") or
     * to match the parts of a column phrase ("potential" and "loss" of "potential loss"), so the
     * nested triples are loaded with one read per nesting level and put back into their links,
     * because a side of a loaded triple can be a triple again, e.g. the pair "potential gain and
     * initial effort" of the chart "scatter plot of potential gain and initial effort"; a nested
     * word is loaded too, because the triple read names it without the code id, which the
     * frontend reads e.g. to select the chart type "range bars"
     *
     * @param user_message $msg to report a load problem to the caller
     * @return void
     */
    function load_linked_sides(user_message $msg): void
    {
        // a nested triple that a read has not delivered (e.g. excluded) is not asked again
        $done = [];
        $sides = $this->linked_sides(triple::class, $done);
        while ($sides != []) {
            $ids = $this->load_sides($sides, new triple_list($this->get_user()), $msg);
            $done = array_merge($done, $ids);
            $sides = $this->linked_sides(triple::class, $done);
        }
        $sides = $this->linked_sides(word::class);
        if ($sides != []) {
            $this->load_sides($sides, new word_list($this->get_user()), $msg);
        }
    }

    /**
     * load the objects of nested sides with one read and put them back into their links
     *
     * @param array $sides the nested phrases of one class
     * @param triple_list|word_list $lst an empty list of the class of the sides that the read fills
     * @param user_message $msg to report a load problem to the caller
     * @return array the ids asked for
     */
    private function load_sides(array $sides, triple_list|word_list $lst, user_message $msg): array
    {
        $ids = array_map(fn($side) => $side->obj()->id(), $sides);
        $ids = array_values(array_unique($ids));
        $lst->load_by_ids($ids, $msg);
        foreach ($sides as $side) {
            $obj = $lst->get($side->obj()->id());
            if ($obj != null) {
                $side->set_obj($obj);
            }
        }
        return $ids;
    }

    /**
     * load the from and to of the triples of this list that carry only their id and name
     *
     * a group loads its phrases with the id and the name only, so a triple of a value group has
     * no from and to; the frontend needs them e.g. to head a table column by one part of the triple
     * ("loss" of "potential loss"), so the sides of these triples are loaded with one read and
     * added to the triples of this list
     *
     * @param user_message $msg to report a load problem to the caller
     * @return void
     */
    function load_triple_sides(user_message $msg): void
    {
        $ids = [];
        foreach ($this->lst() as $phr) {
            if ($phr->is_triple() and $phr->obj()->get_from()?->name() == ''
                and !in_array($phr->obj()->id(), $ids)) {
                $ids[] = $phr->obj()->id();
            }
        }
        if ($ids != []) {
            $trp_lst = new triple_list($this->get_user());
            $trp_lst->load_by_ids($ids, $msg);
            foreach ($this->lst() as $phr) {
                $trp = $phr->is_triple() ? $trp_lst->get($phr->obj()->id()) : null;
                // only the sides are added, so that every other field of the phrase stays as it
                // has been loaded, e.g. the impact that sorts the values of a page
                if ($trp != null) {
                    $phr->obj()->set_fob($trp->get_from());
                    $phr->obj()->set_tob($trp->get_to());
                    if ($phr->obj()->get_verb() == null and $trp->get_verb() != null) {
                        $phr->obj()->set_verb($trp->get_verb());
                    }
                }
            }
        }
    }

    /**
     * the from and to phrases of one class nested in the links of this list at any depth
     *
     * @param string $class triple::class or word::class
     * @param array $done the ids of the nested objects already loaded, which are left out
     * @param array|null $phr_lst the triples to look into, the links of this list if not set
     * @return array the nested phrases, a deeper one after the triple that carries it
     */
    private function linked_sides(string $class, array $done = [], ?array $phr_lst = null): array
    {
        $result = [];
        foreach ($phr_lst ?? $this->lst() as $phr) {
            if ($phr->is_triple()) {
                foreach ([$phr->obj()->get_from(), $phr->obj()->get_to()] as $side) {
                    // a side that only a triple name has created carries no object
                    if ($side?->obj() != null) {
                        if ($side->obj()::class == $class and !in_array($side->obj()->id(), $done)) {
                            $result[] = $side;
                        }
                        if ($side->is_triple()) {
                            $result = array_merge($result, $this->linked_sides($class, $done, [$side]));
                        }
                    }
                }
            }
        }
        return $result;
    }

    /**
     * load the related phrases of a given type
     *
     * used to create a selector that contains the time words
     * @param phrase $phr the base phrase used for the selection
     *         e.g. "year" to show the years first
     *         or "next years" to show the future years
     *         or "past years" to show the last years
     */
    function load_by_phr_vrb_and_type(
        phrase         $phr,
        phrase_types   $wrd_types,
        user_message   $msg, ?verb $vrb = null,
        foaf_direction $direction = foaf_direction::BOTH): phrase_list
    {
        $result = new phrase_list($this->get_user());
        /*
         * if ($pos > 0) {
            $field_name = "phrase" . $pos;
            //$field_name = "time".$pos;
        } else {
            $field_name = "phrase";
            //$field_name = "time";
        }
        //
        if ($type->id() > 0) {
            $sql_from = "triples l, words w";
            $sql_where_and = "AND w.word_id = l.from_phrase_id
                        AND l.verb_id = " . $sys->typ_lst->vrb->id(verbs::IS_A) . "
                        AND l.to_phrase_id = " . $type->id();
        } else {
            $sql_from = "words w";
            $sql_where_and = "";
        }
        $sql_avoid_code_check_prefix = "SELECT";
        $sql = $sql_avoid_code_check_prefix . " id, name
              FROM ( SELECT w.word_id AS id,
                            " . $db_con->get_usr_field("word_name", "w", "u", sql_db::FLD_FORMAT_TEXT, "name") . ",
                            " . $db_con->get_usr_field("excluded", "w", "u", sql_db::FLD_FORMAT_BOOL) . "
                       FROM " . $sql_from . "
                  LEFT JOIN user_words u ON u.word_id = w.word_id
                                        AND u.user_id = " . $this->get_user()->id() . "
                      WHERE w.phrase_type_id = " . cl(db_cl::WORD_TYPE, phrase_type_list::DBL_TIME) . "
                        " . $sql_where_and . "
                   GROUP BY name) AS s
            WHERE (excluded <> 1 OR excluded is NULL)
          ORDER BY name;";
        $sel = new html_selector;
        $sel->form = $form_name;
        $sel->name = $field_name;
        $sel->sql = $sql;
        $sel->selected = $this->id();
        $sel->dummy_text = '... please select';
        $result .= $sel->display();
         */
        return $result;
    }

    /**
     * create the sql statement to select the related phrases
     * the relation can be narrowed with a verb id
     *
     * @param sql_creator $sc the db connection object as a function parameter for unit testing
     * @param verb|null $vrb if set to select only phrases linked with this verb
     * @param foaf_direction $direction to define the link direction
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_linked_phrases(sql_creator $sc, ?verb $vrb, foaf_direction $direction): sql_par
    {
        $qp = $this->load_sql($sc, '');
        $join_field = '';
        if (count($this->lst()) <= 0) {
            log_warning('The phrase list is empty, so nothing could be found', self::class . "->load_sql_by_linked_type");
            $qp->name = '';
        } else {
            if ($direction == foaf_direction::UP) {
                $qp->name .= 'parents';
                $sc->add_where(triple_fields::FLD_FROM, $this->ids(), sql_par_type::INT_LIST, sql_db::LNK_TBL);
                $join_field = triple_fields::FLD_TO;
            } elseif ($direction == foaf_direction::DOWN) {
                $qp->name .= 'children';
                $sc->add_where(triple_fields::FLD_TO, $this->ids(), sql_par_type::INT_LIST, sql_db::LNK_TBL);
                //$sql_where = sql_db::LNK_TBL . '.' . triple_fields::FLD_TO . $sql_in . $db_con->par_name() . ')';
                $join_field = triple_fields::FLD_FROM;
            } else {
                log_err('Unknown direction ' . $direction->value);
            }
            // verbs can have a negative id for the reverse selection
            if ($vrb != null) {
                $sc->add_where(verb_db::FLD_ID, $vrb->id(), null, sql_db::LNK_TBL);
                $qp->name .= '_verb_select';
            }
            $sc->set_join_fields(
                array(verb_db::FLD_ID),
                triple::class,
                phrase::FLD_ID,
                $join_field);
            $sc->set_name($qp->name);
            $qp->sql = $sc->sql();
            $qp->par = $sc->get_par();
        }

        return $qp;
    }

    /**
     * build a word list including the triple words or in other words flatten the list e.g. for parent inclusions
     * @return word_list with all words of the phrases split into single words
     */
    function wrd_lst_all(user_message $msg): word_list
    {
        log_debug('phrase_list->wrd_lst_all for ' . $this->dsp_id());

        $wrd_lst = new word_list($this->get_user());

        // check the basic settings
        if ($this->get_user() == null) {
            log_err('User for phrase list ' . $this->dsp_id() . ' missing', 'phrase_list->wrd_lst_all');
        }

        // fill the word list
        foreach ($this->lst() as $phr) {
            if ($phr->obj() == null) {
                log_err('Phrase ' . $phr->dsp_id() . ' could not be loaded', 'phrase_list->wrd_lst_all');
            } else {
                if ($phr->obj()->id() == 0) {
                    log_err('Phrase ' . $phr->dsp_id() . ' could not be loaded', 'phrase_list->wrd_lst_all');
                } else {
                    if ($phr->name() == '') {
                        $phr->load_by_name($phr->name(), $msg);
                        log_warning('Phrase ' . $phr->dsp_id() . ' needs unexpected reload', 'phrase_list->wrd_lst_all');
                    }
                    // TODO Prio 2 check if old can ge removed: if ($phr->id() > 0) {
                    if (get_class($phr->obj()) == word::class) {
                        $wrd_lst->add($phr->obj());
                    } elseif (get_class($phr->obj()) == triple::class) {
                        // use the recursive triple function to include the foaf words
                        $sub_wrd_lst = $phr->obj()->wrd_lst($msg);
                        foreach ($sub_wrd_lst->lst() as $wrd) {
                            if ($wrd->name() == '') {
                                $wrd->load($msg);
                                log_warning('Word ' . $wrd->dsp_id() . ' needs unexpected reload', 'phrase_list->wrd_lst_all');
                            }
                            $wrd_lst->add($wrd);
                        }
                    } else {
                        log_err('The phrase list ' . $this->dsp_id() . ' contains ' . $phr->obj()->dsp_id() . ', which is neither a word nor a phrase, but it is a ' . get_class($phr->obj), 'phrase_list->wrd_lst_all');
                    }
                }
            }
        }

        log_debug($wrd_lst->dsp_id());
        return $wrd_lst;
    }

    /**
     * get a word list from the phrase list
     * @return word_list list of the words from the phrase list
     */
    function words(): word_list
    {
        $wrd_lst = new word_list($this->get_user());
        foreach ($this->lst() as $phr) {
            if ($phr->is_word()) {
                $wrd = $phr->obj();
                if ($wrd->id() == 0 and $wrd->name() != '') {
                    $wrd_lst->add_by_key($wrd);
                } else {
                    $wrd_lst->add($wrd);
                }
            }
        }
        return $wrd_lst;
    }

    /**
     * get a triple list from the phrase list
     * @return triple_list list of the triples from the phrase list
     */
    function triples(): triple_list
    {
        $trp_lst = new triple_list($this->get_user());
        foreach ($this->lst() as $phr) {
            if ($phr->is_triple()) {
                $trp = $phr->obj();
                if ($trp->id() == 0 and $trp->name() != '') {
                    $trp_lst->add_by_key($trp);
                } else {
                    $trp_lst->add($trp);
                }
            }
        }
        return $trp_lst;
    }

    /**
     * get a triple list from the phrase list
     * @return triple_list list of the triples from the phrase list
     */
    function triples_by_name(): triple_list
    {
        $trp_lst = new triple_list($this->get_user());
        foreach ($this->lst() as $phr) {
            if ($phr->is_triple()) {
                $trp_lst->add_by_key($phr->obj());
            }
        }
        return $trp_lst;
    }

}


