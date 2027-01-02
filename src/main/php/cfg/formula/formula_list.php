<?php

/*

    model/formula/formula_list.php - a simple list of formulas
    ------------------------------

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

namespace Zukunft\ZukunftCom\main\php\cfg\formula;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;

include_once paths::SERVICE . 'config.php';
include_once paths::MODEL_CONST . 'def.php';
include_once paths::DB . 'sql_creator.php';
include_once paths::DB . 'sql_db.php';
include_once paths::DB . 'sql_par.php';
include_once paths::DB . 'sql_par_type.php';
include_once paths::MODEL_ELEMENT . 'element.php';
include_once paths::MODEL_ELEMENT . 'element_db.php';
include_once paths::EXPORT . 'export_type_list.php';
include_once paths::MODEL_IMPORT . 'import.php';
include_once paths::MODEL_HELPER . 'data_object.php';
include_once paths::MODEL_PHRASE . 'phrase.php';
include_once paths::MODEL_PHRASE . 'phrase_list.php';
include_once paths::MODEL_PHRASE . 'term.php';
include_once paths::MODEL_PHRASE . 'term_list.php';
include_once paths::MODEL_SANDBOX . 'sandbox.php';
include_once paths::MODEL_SANDBOX . 'sandbox_named.php';
include_once paths::MODEL_SANDBOX . 'sandbox_list_named.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::MODEL_VERB . 'verb.php';
include_once paths::MODEL_WORD . 'word.php';
include_once paths::MODEL_WORD . 'word_list.php';
include_once paths::MODEL_WORD . 'triple.php';
include_once paths::SHARED_CONST . 'triples.php';
include_once paths::SHARED_CONST . 'words.php';
include_once paths::SHARED_ENUM . 'messages.php';
include_once paths::SHARED_HELPER . 'Message.php';
include_once paths::SHARED_TYPES . 'element_types.php';
include_once paths::SHARED . 'library.php';
include_once paths::SHARED_CONST_FIELDS . 'fields.php';
include_once paths::SHARED_CONST_FIELDS . 'formula_fields.php';

use Zukunft\ZukunftCom\main\php\cfg\const\def;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par_type;
use Zukunft\ZukunftCom\main\php\cfg\element\element;
use Zukunft\ZukunftCom\main\php\cfg\element\element_db;
use Zukunft\ZukunftCom\main\php\cfg\export\export_type_list;
use Zukunft\ZukunftCom\main\php\cfg\helper\data_object;
use Zukunft\ZukunftCom\main\php\cfg\import\import;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\cfg\phrase\term;
use Zukunft\ZukunftCom\main\php\cfg\phrase\term_list;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_list_named;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_named;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb;
use Zukunft\ZukunftCom\main\php\cfg\word\triple;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\cfg\word\word_list;
use Zukunft\ZukunftCom\main\php\shared\const\triples;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\helper\Message;
use Zukunft\ZukunftCom\main\php\shared\types\element_types;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\formula_fields;

class formula_list extends sandbox_list_named
{
    // the number of formulas that should be updated with one commit if no dependency calculations are expected
    const int UPDATE_BLOCK_SIZE = 100;

    // array $lst are the loaded formula objects
    // if user $usr->id is 0 (not NULL) for standard formulas, otherwise for a user-specific formulas


    /*
     * construct and map
     */

    /**
     * fill the formula list based on a database records
     * @param array $db_rows is an array of an array with the database values
     * @param user_message $msg to enrich with problems and suggested solutions
     * @param bool $load_all force to include also the excluded phrases e.g. for admins
     * @return bool true if at least one formula has been loaded
     */
    protected function rows_mapper(array $db_rows, user_message $msg, bool $load_all = false): bool
    {
        $result = false;
        if ($db_rows != null) {
            foreach ($db_rows as $db_row) {
                $excluded = null;
                if (array_key_exists(fields::FLD_EXCLUDED, $db_row)) {
                    $excluded = $db_row[fields::FLD_EXCLUDED];
                }
                if (is_null($excluded) or $excluded == 0 or $load_all) {
                    $frm_id = $db_row[formula_fields::FLD_ID];
                    if ($frm_id > 0 and !in_array($frm_id, $this->ids())) {
                        $frm = new formula($this->get_user());
                        $row_msg = $msg->clone_reset(); // a buffer per row in the language of the request, merged below, see docs/llm/dependent-errors.md
                        if ($frm->row_mapper_sandbox($db_row, $row_msg)) {
                            // TODO Prio 2 check if this is really needed
                            if ($frm->name() <> '') {
                                $name_wrd = new word($this->get_user());
                                $name_wrd->load_by_name($frm->name(), $row_msg);
                            }
                            $this->add_obj($frm);
                            $result = true;
                        }
                        $msg->merge($row_msg);
                    }
                }
            }
        }
        /*
        $result = parent::rows_mapper_obj(new formula_link($this->get_user()), $db_rows, $load_all);
        // TODO Prio 2 check if this is really needed
        if ($db_rows != null) {
            foreach ($this->lst() as $frm) {
                if ($frm->name() <> '') {
                    $name_wrd = new word($this->get_user());
                    $name_wrd->load_by_name($frm->name());
                    $frm->name_wrd = $name_wrd;
                }
            }
        }
        */
        return $result;
    }


    /*
     * load
     */

    /**
     * set the SQL query parameters to load a list of formulas
     * @param sql_creator $sc with the target db_type set
     * @param string $query_name the name extension to make the query name unique
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql(sql_creator $sc, string $query_name = ''): sql_par
    {
        $sc->set_class(formula::class);
        $qp = new sql_par(self::class);
        $qp->name .= $query_name;
        $sc->set_name($qp->name);
        $qp->name .= $sc->add_language();
        $sc->set_usr($this->get_user()->id);
        $sc->set_usr_fields(formula_db::FLD_NAMES_USR);
        $sc->set_usr_num_fields(formula_db::FLD_NAMES_NUM_USR);
        return $qp;
    }

    /**
     * set the SQL query parameters to load a list of formulas by an array of formula ids
     * @param sql_creator $sc with the target db_type set
     * @param array $frm_ids an array of formula ids which should be loaded
     * @param int $limit the number of rows to return
     * @param int $offset jump over these number of pages
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_by_ids(
        sql_creator $sc,
        array       $frm_ids,
        int         $limit = 0,
        int         $offset = 0
    ): sql_par
    {
        $qp = $this->load_sql($sc, 'frm_ids');
        if (count($frm_ids) > 0) {
            $sc->add_where(formula_fields::FLD_ID, $frm_ids, sql_par_type::INT_LIST);
            $qp->sql = $sc->sql();
        } else {
            $qp->name = '';
        }
        $qp->par = $sc->get_par();
        return $qp;
    }

    /**
     * set the SQL query parameters to load a list of formulas by an array of formula names
     * @param sql_creator $sc with the target db_type set
     * @param array $names an array of formula names which should be loaded
     * @param string $fld the name of the name field
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_by_names(
        sql_creator $sc,
        array       $names,
        string      $fld = formula_fields::FLD_NAME
    ): sql_par
    {
        return parent::load_sql_by_names($sc, $names, $fld);
    }

    /**
     * set the SQL query parameters to load a list of formulas by a pattern
     * @param sql_creator $sc with the target db_type set
     * @param string $pattern the text part that should be used to select the formulas
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_like(sql_creator $sc, string $pattern = ''): sql_par
    {
        $qp = $this->load_sql($sc, 'name_like');
        $sc->add_where(formula_fields::FLD_NAME, $pattern, sql_par_type::LIKE_R);
        $qp->sql = $sc->sql();
        $qp->par = $sc->get_par();
        return $qp;
    }

    /**
     * set the SQL query parameters to load a list of formulas linked to one of the phrases from the given list
     * @param sql_creator $sc with the target db_type set
     * @param phrase $phr a phrase used to select the formulas
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_by_phr(sql_creator $sc, phrase $phr): sql_par
    {
        $qp = $this->load_sql($sc, 'phr');
        if ($phr->id() <> 0) {
            $sc->set_join_fields(
                array(phrase::FLD_ID),
                formula_link::class,
                formula_fields::FLD_ID,
                formula_fields::FLD_ID
            );
            $sc->add_where(phrase::FLD_ID, $phr->id(), null, sql_db::LNK_TBL);
            $sc->set_order(formula_fields::FLD_ID);
            $qp->sql = $sc->sql();
        } else {
            $qp->name = '';
        }
        $qp->par = $sc->get_par();
        return $qp;
    }

    /**
     * set the SQL query parameters to load a list of formulas linked to one of the phrases from the given list
     * @param sql_creator $sc with the target db_type set
     * @param phrase_list $phr_lst a phrase list used to select the formulas
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_by_phr_lst(sql_creator $sc, phrase_list $phr_lst): sql_par
    {
        $qp = $this->load_sql($sc, 'phr_lst');
        if ($phr_lst->count() > 0) {
            $sc->set_join_fields(
                array(phrase::FLD_ID),
                formula_link::class,
                formula_fields::FLD_ID,
                formula_fields::FLD_ID
            );
            $sc->add_where(phrase::FLD_ID, $phr_lst->id_lst(), null, sql_db::LNK_TBL);
            // by id, so that e.g. the system formulas of api/typeLists are in the same order in each call
            $sc->set_order(formula_fields::FLD_ID);
            $qp->sql = $sc->sql();
        } else {
            $qp->name = '';
        }
        $qp->par = $sc->get_par();
        return $qp;
    }

    /**
     * set the SQL query parameters to load a list of formulas that
     * use the results of the given word, triple, verb or formula
     * @param sql_creator $sc with the target db_type set
     * @param int $ref_id the id of the used object
     * @param int $par_type_id the id of the parameter type
     * @param string $type_query_name the short name of the parameter type to make the query name unique
     * @param int $res_par_typ_id the id of the parameter type for the result phrase
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_by_ref(
        sql_creator $sc,
        int         $ref_id,
        int         $par_type_id,
        string      $type_query_name,
        int         $res_par_typ_id = 0): sql_par
    {
        $qp = $this->load_sql($sc, $type_query_name . '_ref');
        if ($ref_id > 0) {
            $sc->set_join_fields(
                array(formula_fields::FLD_ID),
                element::class,
                formula_fields::FLD_ID,
                formula_fields::FLD_ID
            );
            $sc->add_where(element_db::FLD_REF_ID, $ref_id, null, sql_db::LNK_TBL);
            $sc->add_where(element_db::FLD_TYPE, $par_type_id, null, sql_db::LNK_TBL);
            if ($res_par_typ_id != 0) {
                $sc->add_where(element_db::FLD_TYPE, $res_par_typ_id, sql_par_type::INT_OR, sql_db::LNK_TBL);
            }
            $qp->sql = $sc->sql();
        } else {
            $qp->name = '';
        }
        $qp->par = $sc->get_par();
        return $qp;
    }

    /**
     * set the SQL query parameters to load a list of formulas that
     * use the results of the given word
     * @param sql_creator $sc with the target db_type set
     * @param word $wrd the word to which the depending on formulas should be loaded
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_by_word_ref(sql_creator $sc, word $wrd): sql_par
    {
        global $sys;

        $typ_lst = $sys->typ_lst->elm_typ;
        $typ_id = $typ_lst->id(element_types::WORD_SELECTOR);
        $res_typ_id = $typ_lst->id(element_types::WORD_RESULT);

        return $this->load_sql_by_ref(
            $sc,
            $wrd->id(),
            $typ_id,
            'wrd',
            $res_typ_id
        );
    }

    /**
     * set the SQL query parameters to load a list of formulas that
     * use the results of the given triple
     * @param sql_creator $sc with the target db_type set
     * @param triple $trp the triple to which the depending on formulas should be loaded
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_by_triple_ref(sql_creator $sc, triple $trp): sql_par
    {
        global $sys;

        $typ_lst = $sys->typ_lst->elm_typ;
        $typ_id = $typ_lst->id(element_types::TRIPLE_SELECTOR);
        $res_typ_id = $typ_lst->id(element_types::TRIPLE_RESULT);

        return $this->load_sql_by_ref(
            $sc,
            $trp->id(),
            $typ_id,
            'trp',
            $res_typ_id
        );
    }

    /**
     * set the SQL query parameters to load a list of formulas that
     * use the results of the given verb
     * @param sql_creator $sc with the target db_type set
     * @param verb $vrb the verb to which the depending on formulas should be loaded
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_by_verb_ref(sql_creator $sc, verb $vrb): sql_par
    {
        global $sys;

        $typ_lst = $sys->typ_lst->elm_typ;
        $typ_id = $typ_lst->id(element_types::VERB_SELECTOR);

        return $this->load_sql_by_ref(
            $sc,
            $vrb->id(),
            $typ_id,
            'vrb');
    }

    /**
     * set the SQL query parameters to load a list of formulas that
     * use the results of the given formula
     * @param sql_creator $sc with the target db_type set
     * @param formula $frm the formula
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_by_formula_ref(sql_creator $sc, formula $frm): sql_par
    {
        global $sys;

        $typ_lst = $sys->typ_lst->elm_typ;
        $typ_id = $typ_lst->id(element_types::FORMULA_SELECTOR);

        return $this->load_sql_by_ref(
            $sc,
            $frm->id(),
            $typ_id,
            'frm');
    }

    /**
     * set the SQL query parameters to load a set of all formulas
     * @param sql_db $db_con the db connection object as a function parameter for unit testing
     * @param int $limit the number of formulas that should be loaded
     * @param int $page the offset
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_all(sql_db $db_con, int $limit, int $page): sql_par
    {
        $lib = new library();
        $class = $lib->class_to_name(self::class);
        $db_con->set_class(formula::class);
        $qp = new sql_par($class);
        $db_con->set_usr($this->get_user()->id);
        $db_con->set_all();
        $qp->name = $class . '_all';
        $db_con->set_name($qp->name);
        $db_con->set_usr_fields(formula_db::FLD_NAMES_USR);
        $db_con->set_usr_num_fields(formula_db::FLD_NAMES_NUM_USR);
        if ($limit > 0) {
            $db_con->set_order(formula_fields::FLD_ID);
            $db_con->set_page_par($limit, $page);
            $qp->sql = $db_con->select_all();
        } else {
            $qp->name = '';
        }
        $qp->par = $db_con->get_par();
        return $qp;
    }

    /**
     * load a list of formula names
     * @param string $pattern the pattern to filter the formulas
     * @param int $limit the number of rows to return
     * @param int $offset jump over these number of pages
     * @return bool true if at least one formula found
     */
    function load_names(string $pattern, user_message $msg, int $limit = 0, int $offset = 0): bool
    {
        return parent::load_sbx_names(new formula($this->get_user()), $pattern, $msg, $limit, $offset);
    }

    /**
     * load a list of formulas by the given formula id with the names in the language of the request
     * e.g. for the formulas of a term list (docs/llm/dev-log/2026-12-09_language_L4e.md)
     * @param array $frm_ids an array of formula ids which should be loaded
     * @param user_message $msg with the language of the request and to collect the load problems
     * @return bool true if at least one formula found
     */
    function load_by_ids(array $frm_ids, user_message $msg): bool
    {
        global $db_con;
        $sc = $db_con->sql_creator();
        $sc->set_language($msg->lan_id);
        $qp = $this->load_sql_by_ids($sc, $frm_ids);
        return $this->load($qp, $msg);
    }

    /**
     * load formulas with the given pattern
     *
     * @param string $pattern the text part that should be used to select the formulas
     * @return bool true if at least one formula has been loaded
     */
    function load_like(string $pattern, user_message $msg): bool
    {
        global $db_con;
        $qp = $this->load_sql_like($db_con->sql_creator(), $pattern);
        return $this->load($qp, $msg);
    }

    /**
     * load a list of formulas with are linked to one of the gives phrases
     * @param phrase $phr a phrase used to select the formulas
     * @param user_message $msg to report a problem of the load
     * @param bool $load_all to include also the formulas that the user has excluded e.g. for the usage check of a delete
     * @return bool true if at least one formula found
     */
    function load_by_phr(phrase $phr, user_message $msg, bool $load_all = false): bool
    {
        global $db_con;
        $qp = $this->load_sql_by_phr($db_con->sql_creator(), $phr);
        return $this->load($qp, $msg, $load_all);
    }

    /**
     * load a list of formulas with are linked to one of the gives phrases
     * @param phrase_list $phr_lst a phrase list used to select the formulas
     * @return bool true if at least one formula found
     */
    function load_by_phr_lst(phrase_list $phr_lst, user_message $msg): bool
    {
        global $db_con;
        $qp = $this->load_sql_by_phr_lst($db_con->sql_creator(), $phr_lst);
        return $this->load($qp, $msg);
    }

    /**
     * load all formulas that use the given word
     * @param word $wrd the word that
     * @param user_message $msg to report a problem of the load
     * @param bool $load_all to include also the formulas that the user has excluded e.g. for the usage check of a delete
     * @return bool true if at least one formula has been loaded
     */
    function load_by_word_ref(word $wrd, user_message $msg, bool $load_all = false): bool
    {
        global $db_con;
        $qp = $this->load_sql_by_word_ref($db_con->sql_creator(), $wrd);
        return $this->load($qp, $msg, $load_all);
    }

    /**
     * load all formulas that use the given triple
     * @param triple $trp the triple that
     * @param user_message $msg to report a problem of the load
     * @param bool $load_all to include also the formulas that the user has excluded e.g. for the usage check of a delete
     * @return bool true if at least one formula has been loaded
     */
    function load_by_triple_ref(triple $trp, user_message $msg, bool $load_all = false): bool
    {
        global $db_con;
        $qp = $this->load_sql_by_triple_ref($db_con->sql_creator(), $trp);
        return $this->load($qp, $msg, $load_all);
    }

    /**
     * load all formulas that use the given phrase e.g. the formula stock holding value for the phrase stock price
     * @param phrase $phr the word or triple that the formulas use, with its object loaded
     * @param user_message $msg to report a problem of the load
     * @return bool true if at least one formula has been loaded
     */
    function load_by_phrase_ref(phrase $phr, user_message $msg): bool
    {
        $result = false;
        if ($phr->obj() === null) {
            log_err_msg('the formulas that use the phrase ' . $phr->dsp_id() . ' are not loaded, because its word or triple is missing', $msg);
        } elseif ($phr->is_word()) {
            $result = $this->load_by_word_ref($phr->word(), $msg);
        } else {
            $result = $this->load_by_triple_ref($phr->triple(), $msg);
        }
        return $result;
    }

    /**
     * load all formulas that use the given verb
     * @param verb $vrb the verb that
     * @return bool true if at least one formula has been loaded
     */
    function load_by_verb_ref(verb $vrb, user_message $msg): bool
    {
        global $db_con;
        $qp = $this->load_sql_by_verb_ref($db_con->sql_creator(), $vrb);
        return $this->load($qp, $msg);
    }

    /**
     * load all formulas that use the given formula
     * @param formula $frm the formula that
     * @return bool true if at least one formula has been loaded
     */
    function load_by_formula_ref(formula $frm, user_message $msg): bool
    {
        global $db_con;
        $qp = $this->load_sql_by_formula_ref($db_con->sql_creator(), $frm);
        return $this->load($qp, $msg);
    }

    /**
     * load a snap of all formulas
     * @param int $limit the number of formulas that should be loaded
     * @param int $page the offset
     * @return bool true if at least one word found
     */
    function load_all(int $limit, int $page, user_message $msg): bool
    {
        global $db_con;
        $qp = $this->load_sql_all($db_con, $limit, $page);
        return $this->load($qp, $msg);
    }


    /*
     * im- and export
     */

    /**
     * import a list of formulas from a JSON array object
     *
     * @param array $json_obj an array with the data of the json object
     * @param data_object|null $dto cache of the objects imported until now for the primary references
     * @return bool true if everything was fine
     */
    function import_obj(
        array        $json_obj,
        user_message $msg,
        ?data_object $dto = null
    ): bool
    {
        foreach ($json_obj as $value) {
            $frm = new formula($this->get_user());
            if ($frm->import_obj($value, $msg, $dto)) {
                $this->add($frm);
            }
        }

        return $msg->is_ok();
    }

    /**
     * create an array with the export json fields of this formula
     * @param user_message $msg to collect the export errors
     * @param export_type_list|array $exp_typ define the export format
     * @param bool $do_load to switch off the database load for unit tests
     * @return array the filled array used to create the user export json
     */
    function export_json(user_message $msg, export_type_list|array $exp_typ = [], bool $do_load = true): array
    {
        $frm_lst = [];
        foreach ($this->lst() as $frm) {
            if (get_class($frm) == formula::class) {
                $frm_lst[] = $frm->export_json($msg, $exp_typ, $do_load);
            } else {
                log_err('The function formula_list->export_json returns ' . $frm->dsp_id()
                    . ', which is ' . get_class($frm) . ', but not a formula.', 'export->get');
            }
        }
        return $frm_lst;
    }


    /*
     * modify
     */

    /**
     * add one formula to the formula list, but only if it is not yet part of the list
     * @param formula|sandbox_named|triple|phrase|term|null $to_add the formula backend object that should be added
     * @param bool $allow_duplicates true if the list can contain the same entry twice e.g. for the components
     * @param Message $msg to report which entry is double
     * @returns bool true the formula has been added
     */
    function add(
        formula|sandbox_named|triple|phrase|term|null $to_add,
        bool                                          $allow_duplicates = false,
        Message                                       $msg = new Message()
    ): bool
    {
        return parent::add_obj($to_add, $allow_duplicates, $msg);
    }


    /*
     * select
     */

    /**
     * @param string $type the ENUM string of the fixed type
     * @return formula_list with the all formulas of the give type
     */
    private function filter(string $type): formula_list
    {
        $result = new formula_list($this->get_user());
        foreach ($this->lst() as $frm) {
            if ($frm->is_type($type)) {
                $result->add($frm);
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
     * @param formula_list $del_lst is the list of phrases that should be removed from this list object
     */
    function remove(formula_list $del_lst): void
    {
        if (!$this->is_empty()) {
            $result = array();
            $lst_ids = $del_lst->ids();
            foreach ($this->lst() as $frm) {
                if (!in_array($frm->id(), $lst_ids)) {
                    $result[] = $frm;
                }
            }
            $this->set_lst($result);
        }
    }


    /*
     * info
     */

    /**
     * @param sql_db $db_con the active database connection
     * @return int|null the total number of formulas (without user-specific changes)
     */
    function count_db(sql_db $db_con, user_message $msg): ?int
    {
        return $db_con->count(formula::class, $msg);
    }

    /**
     * convert this formula list object into a term list object
     * and use the name as the unique key instead of the database id
     * used for the data_object based import
     * @return term_list with all formulas of this list as a term
     */
    function term_lst_of_names(): term_list
    {
        $trm_lst = new term_list($this->get_user());
        foreach ($this->lst() as $frm) {
            if ($frm::class != formula::class) {
                log_err('unexpected class ' . $frm::class . ' in formula list');
            } else {
                $trm_lst->add_by_key($frm->term());
            }
        }
        return $trm_lst;
    }


    /*
     * upgrade functions
     */

    function db_ref_refresh(sql_db $db_con, user_message $msg): bool
    {
        $result = true;

        $total = $this->count_db($db_con, $msg);
        $page = 1;
        $pages = ceil($total / self::UPDATE_BLOCK_SIZE);
        while ($page <= $pages and $result) {
            $this->load_all(self::UPDATE_BLOCK_SIZE, $page, $msg);
            foreach ($this->lst() as $frm) {
                $frm->set_ref_text();
            }
            // TODO Prio 2 review
            $cache = new term_list($this->get_user());
            $imp = new import();
            $msg = $this->save_with_cache_slow($imp, $cache)->get_last_message();
            if ($msg != '') {
                $result = false;
            }
        }

        return $result;
    }


    /*
     * display
     */

    function name(?int $limit = null): string
    {
        $lib = new library();
        return $lib->dsp_array($this->names());
    }

    /**
     * this function is called from dsp_id, so no other call is allowed
     * @param bool $ignore_excluded if true also the excluded names are included
     * @param ?int $limit the max number of ids to show
     * @return array with all names of the list
     */
    function names(bool $ignore_excluded = false, ?int $limit = null): array
    {
        $result = array();
        if ($this->lst() != null) {
            foreach ($this->lst() as $frm) {
                $result[] = $frm->name($ignore_excluded);
            }
        }
        return $result;
    }

    /**
     * @return int the number of suggested calculation blocks to update all formulas
     */
    function calc_blocks(sql_db $db_con, user_message $msg, int $total_formulas = 0): int
    {
        global $cfg;

        // get the configuration
        $avg_calc_time = $cfg->get_by([words::CALCULATION, triples::BLOCK_SIZE, triples::AVERAGE_DELAY], def::FALLBACK_PERCENT_STEP);
        $ui_response_time = $cfg->get_by([triples::RESPONSE_TIME, words::MIN, words::FRONTEND, words::BEHAVIOUR], def::FALLBACK_RESPONSE_TIME);

        if ($total_formulas == 0) {
            $total_formulas = $db_con->count(formula::class, $msg);
        }
        $total_expected_time = $total_formulas * $avg_calc_time;
        return max(1, round($total_expected_time / ($ui_response_time * 1000)));
    }

    /**
     * add or update all formulas to the database
     * starting with the $cache that contains the words, triples, verbs
     * add the formulas that does not yet have a database id
     * similar to triple_list->save_with_cache but using the term_list
     *
     * @param import $imp the import object with the filename and the estimated time of arrival
     * @param term_list $trm_lst the cached phrases that does not need to be loaded from the db again
     * @return user_message the message shown to the user why the action has failed or an empty string if everything is fine
     */
    function save_with_cache(import $imp, term_list $trm_lst, user_message $msg): user_message
    {
        global $cfg;

        $load_per_sec = $cfg->get_by([words::FORMULAS, words::LOAD, triples::OBJECTS_PER_SECOND, triples::EXPECTED_TIME, words::IMPORT], def::FALLBACK_IMPORT_PER_SEC);
        $save_per_sec = $cfg->get_by([words::FORMULAS, words::STORE, triples::OBJECTS_PER_SECOND, triples::EXPECTED_TIME, words::IMPORT], def::FALLBACK_IMPORT_PER_SEC);
        $upd_per_sec = $cfg->get_by([words::FORMULAS, words::UPDATE, triples::OBJECTS_PER_SECOND, triples::EXPECTED_TIME, words::IMPORT], def::FALLBACK_IMPORT_PER_SEC);
        $del_per_sec = $cfg->get_by([words::FORMULAS, words::DELETE, triples::OBJECTS_PER_SECOND, triples::EXPECTED_TIME, words::IMPORT], def::FALLBACK_IMPORT_PER_SEC);
        $max_frm_levels = $cfg->get_by([words::FORMULAS, triples::MAX_LEVELS], def::FALLBACK_RECURSIVE_MAX);

        if ($this->is_empty()) {
            log_info('no formulas to save');
        } else {

            // repeat filling the database id to the formula list
            // and adding missing formulas to the database
            // until it is clear that a formula is missing
            $frm_added = true;
            $level = 0;
            $db_lst_all = new formula_list($this->get_user());
            $add_lst = new formula_list($this->get_user());

            // create a new user message object for each try
            // to get only the user messages of the last try
            // and to report only the remaining messages
            // TODO Prio 2 check that other list also have independent check messages
            $msg_load = new user_message($msg->usr);
            $msg_chk = new user_message($msg->usr);
            $lst_ins = new user_message($msg->usr);
            $ref_usr_msg = new user_message($msg->usr);
            $trm_usr_msg = new user_message($msg->usr);

            while ($frm_added and $level < $max_frm_levels) {

                // recreate a new user message object for each try to get only the user messages of the last try to get only the remaining messages
                $msg_load = new user_message($msg->usr);
                $msg_chk = new user_message($msg->usr);
                $lst_ins = new user_message($msg->usr);
                $ref_usr_msg = new user_message($msg->usr);
                $trm_usr_msg = new user_message($msg->usr);

                $frm_added = false;
                $lst_ins->unset_added_depending();

                // collect the formulas used in the expressions
                $chk_lst = clone $this;
                foreach ($this->lst() as $frm) {
                    // try to reload missing terms
                    // only for the formulas that are not yet in the database
                    if ($frm->id == 0) {
                        // load missing terms even if loading of previous terms failed
                        // to show to the user all terms missing in the import file at once
                        $frm_usr_msg = new user_message();
                        $trm_lst = $frm->load_missing_terms($frm_usr_msg, $trm_lst, $chk_lst);
                        $trm_usr_msg->merge($frm_usr_msg);
                    }
                }

                // add the database id to the formula list of words and formulas used until now
                $chk_lst->fill_by_name($trm_lst, $msg_chk, true, false);

                // get the formulas that needs to be added
                // TODO Prio 2 check if other list save function are using the cache instead of this here
                $load_lst = $chk_lst->missing_ids($msg_chk);

                // load the formulas by name from the database that does not yet have a database id
                $step_time = $load_lst->count() / $load_per_sec;
                $imp->step_start(msg_id::LOAD, formula::class, $load_lst->count(), $step_time);
                $db_lst = new formula_list($this->get_user());
                // force to load all names including the formulas excluded by the user to potential include the formulas due to the import
                // TODO Prio 2 add load_all = true also to the other objects
                $db_lst->load_by_names( $load_lst->names(true), $msg_load, true );
                $imp->step_end($load_lst->count(), $load_per_sec);

                // fill up the cache to prevent loading the same formula again in the next level
                // TODO Prio 2 increase speed!
                $trm_lst = $trm_lst->merge($db_lst->term_list());

                // fill up the overall db list with db value for later detection of the formulas that needs to be updated
                $db_lst_all->merge($db_lst);

                // fill up the loaded list with db value to select only the formulas that really needs to be inserted
                $load_lst->fill_by_name($db_lst, $msg_chk, true, false);

                // refresh reference text
                $load_lst->refresh_ref_text($trm_lst, $ref_usr_msg);

                // select the formulas that are ready to be added to the database
                $load_lst = $load_lst->get_ready($msg_chk, $imp->file_name);

                // get the formulas that still needs to be added
                // TODO Prio 2 check if other list save function are using the cache instead of this here
                $add_lst = $load_lst->missing_ids($msg_chk);

                // create any missing sql insert functions and insert the missing formulas
                if (!$add_lst->is_empty()) {

                    // TODO Prio 2
                    //   loop over the ist of items
                    //     add to the item with an issues a message, what the problem is
                    //     add only the item that don't habe an issue and can be saved
                    //     try to fix the issue by adding the related items
                    //     report the remaining issues to the user

                    $step_time = $add_lst->count() / $save_per_sec;
                    $imp->step_start(msg_id::SAVE, formula::class, $add_lst->count(), $step_time);
                    $add_lst->insert($trm_lst, $lst_ins, $imp, formula::class);
                    if ($add_lst->count() > 0) {
                        $lst_ins->set_added_depending();
                        $frm_added = true;
                    }
                    $imp->step_end($add_lst->count(), $save_per_sec);
                }

                // create the related words
                $this->save_formulas_words($imp, $lst_ins);

                // fill up the cache to prevent loading the same formula again in the next level
                // TODO Prio 2 increase speed!
                $trm_lst = $trm_lst->merge($db_lst->term_list());

                // fill up the overall db list with db value for later detection of the formulas that needs to be updated
                $db_lst_all->merge($db_lst);

                $trm_lst->filter_valid();

                $level++;
            }

            // add the user_messages to the last try
            if (!$msg_load->is_ok()) {
                $msg->merge($msg_load);
            }
            if (!$msg_chk->is_ok()) {
                $msg->merge($msg_chk);
            }
            if (!$ref_usr_msg->is_ok()) {
                $msg->merge($ref_usr_msg);
            }
            if (!$lst_ins->is_ok()) {
                $msg->merge($lst_ins);
            }
            if (!$trm_usr_msg->is_ok()) {
                $msg->merge($trm_usr_msg);
            }

            // create any missing sql update functions and update the formulas
            $this->update($db_lst_all, $msg, $imp, formula::class, $upd_per_sec);


            // fill up the main list with the words
            $this->fill_by_name($trm_lst, $msg, true, false);
            // fill up the main list with the formulas to check if anything is missing
            $this->fill_by_name($db_lst_all, $msg, true, false);

            // report missing formulas
            $this->report_missing($msg, $trm_lst, $imp->file_name);


            // create any missing sql delete functions and delete unused sandbox objects
            $this->delete($db_lst_all, $msg, $imp, formula::class, $del_per_sec);

            // the translations after the formulas themselves, because they need the formula id
            $this->save_translations($msg);
        }

        return $msg;
    }


    /**
     * convert the expression of each formula to the database reference text and create the latex
     * format of a formula that the import file does not give, so that every imported formula
     * has a latex to show on its page; a latex given by the import file is kept as it is written,
     * because it may use a math layout that the generator cannot create e.g. a root or a bar
     * @param term_list $trm_lst the terms loaded until now to avoid database access where possible
     * @param user_message $msg to collect the conversion problems
     */
    private function refresh_ref_text(term_list $trm_lst, user_message $msg): void
    {
        foreach ($this->lst() as $frm) {
            // a local message, because the latex is created only if the terms of this formula
            // have been resolved, which must not depend on a formula converted earlier
            $frm_msg = new user_message($msg->usr); // merged into the caller message below
            $frm->generate_ref_text($trm_lst, $frm_msg);
            if ($frm_msg->is_ok() and ($frm->get_latex() == null or $frm->get_latex() == '')) {
                $frm->update_latex($trm_lst);
            }
            $msg->merge($frm_msg);
        }
    }

    private function save_formulas_words(import $imp, user_message $msg): void
    {
        $wrd_lst = new word_list($this->get_user());
        foreach ($this->lst() as $frm) {
            $wrd = $frm->formula_word();
            $wrd_lst->add_by_key($wrd);
        }
        $wrd_lst->save($msg, $imp);
        foreach ($this->lst() as $frm) {
            $name_wrd = $wrd_lst->get_by_name($frm->name(), $msg);
            if ($name_wrd->id() > 0) {
                $frm->name_wrd = $name_wrd;
            } else {
                $msg->add(msg_id::IMPORT_FORMULA_NOT_READY, [
                    msg_id::VAR_WORD_NAME => $frm->name(),
                    msg_id::VAR_FORMULA => $frm->id(),
                ]);
            }
        }
    }

    /*
     * convert
     */

    /**
     * convert this formula list object into a phrase list object
     * @return term_list with all formulas of this list as a phrase
     */
    function term_list(): term_list
    {
        $trm_lst = new term_list($this->get_user());
        foreach ($this->lst() as $frm) {
            $trm_lst->add($frm->term());
        }
        return $trm_lst;
    }

    /**
     * @param user_message $msg to report a formula that is in the list twice
     * @return formula_list with all formulas that does not yet have a database id
     */
    function missing_ids(user_message $msg): formula_list
    {
        $frm_lst = new formula_list($this->get_user());
        foreach ($this->lst() as $frm) {
            if ($frm->id() == 0) {
                $frm_lst->add_by_name_direct($frm, $msg);
            }
        }
        return $frm_lst;
    }

    /**
     * save all formulas of this list
     * TODO Prio 2 create one SQL and commit statement for faster execution
     *
     * @param import $imp the import object with the filename and the estimated time of arrival
     * @param term_list $cache the cached phrases that does not need to be loaded from the db again
     * @return user_message the message shown to the user why the action has failed or an empty string if everything is fine
     */
    function save_with_cache_slow(import $imp, term_list $cache): user_message
    {
        $msg = new user_message(); // the message IS the return value, so the caller merges it
        foreach ($this->lst() as $frm) {
            $frm->save($msg);
            $cache->add($frm->term());
        }
        return $msg;
    }

    /**
     * get a list of formulas that are ready to be added to the database
     * @return formula_list list of the formulas that have an id or a name
     */
    function get_ready(user_message $msg, string $file_name = ''): formula_list
    {
        $frm_lst = new formula_list($this->get_user());
        foreach ($this->lst() as $frm) {
            // db_ready returns the state of the given message, so each formula is judged by its
            // own message - with the shared message one formula that waits for a term of a later
            // import level would block every formula after it in the list
            $rdy_msg = new user_message($msg->usr); // the verdict of this formula, merged on rejection
            if ($frm->db_ready($rdy_msg)) {
                $frm_lst->add_by_key($frm);
            } else {
                $msg->merge($rdy_msg);
                $msg->add(msg_id::IMPORT_FORMULA_NOT_READY, [
                    msg_id::VAR_FILE_NAME => $file_name,
                    msg_id::VAR_FORMULA => $frm->dsp_id(),
                ]);
            }
        }
        return $frm_lst;
    }

    /**
     * add the ids and other variables from the given list and add missing words, triples, ...
     * select the related object by the name
     *
     * @param formula_list|sandbox_list_named $db_lst a list of sandbox objects that might have more vars set e.g. the db id
     * @param user_message $msg to report a formula of this list that is missing in the given list
     * @param bool $fill_all force to include also the excluded names e.g. for import
     * @param bool $report_missing if true it is expected that all triples are in the given $db_lst
     * @return bool true if every formula of this list could be filled
     */
    function fill_by_name(
        formula_list|sandbox_list_named $db_lst,
        user_message                    $msg,
        bool                            $fill_all = false,
        bool                            $report_missing = true
    ): bool
    {
        // loop over the objects of theis list because it is expected to be smaller than tha cache list
        foreach ($this->lst() as $frm) {
            $this->fill_triple_by_name($db_lst, $frm, $msg, $fill_all, $report_missing);

        }
        return $msg->is_ok();
    }

    private function fill_triple_by_name(
        formula_list|sandbox_list_named $db_lst,
        formula                         $frm,
        user_message                    $msg,
        bool                            $fill_all = false,
        bool                            $report_missing = true
    ): void
    {
        $usr = $this->get_user();
        if ($frm->id() == 0 and $frm->name($fill_all) != '') {
            $db_obj = $db_lst->get_by_name($frm->name($fill_all), $msg, $fill_all);
            // a word, triple or verb may share its name with a formula; only a matching formula
            // may fill the id here, otherwise the formula would receive a non-formula id and the
            // later element insert would violate the elements_formula_fk foreign key
            if ($db_obj instanceof term) {
                $db_obj = $db_obj->is_formula() ? $db_obj->get_formula() : null;
            }
            if ($db_obj != null) {
                $frm->fill($db_obj, $usr);
            } else {
                if ($report_missing and !$frm->is_excluded()) {
                    $lib = new library();
                    $msg->add(msg_id::ADDED_OBJECT_NOT_FOUND, [
                        msg_id::VAR_CLASS_NAME => $lib->class_to_name($frm::class),
                        msg_id::VAR_NAME => $frm->dsp_id()
                    ]);
                }
            }
        }
    }

    private function report_missing(user_message $msg, term_list $cache, string $file_name): void
    {
        foreach ($this->lst() as $frm) {
            // only a formula that could not be saved (still without a database id)
            // needs its missing terms reported; a formula already in the database
            // keeps its already validated expression, so a metadata-only change
            // (e.g. adding a description or excluding the formula) must not
            // re-check its terms and raise a spurious missing term warning
            if ($frm->id() == 0) {
                $msg->add(msg_id::IMPORT_FORMULA_FAILED, [
                    msg_id::VAR_FORMULA => $frm->name(),
                    msg_id::VAR_FILE_NAME => $file_name
                ]);
                $exp = $frm->expression($msg, $cache);
                // TODO Prio 3 try to avoid reloading of the terms
                $trm_lst = $frm->load_terms($msg, $cache, $exp);
                $frm_trm_lst = $exp->terms($msg, $trm_lst);
                foreach ($frm_trm_lst->lst() as $trm) {
                    if ($trm->id() == 0) {
                        $frm_trm = $trm_lst->get_by_name($trm->name());
                        if ($frm_trm == null) {
                            $msg->add(msg_id::IMPORT_TERM_NOT_FOUND, [
                                msg_id::VAR_NAME => $trm->name(),
                                msg_id::VAR_ID => $frm->dsp_id()
                            ]);
                        }
                    }
                }
            }
        }
    }

}