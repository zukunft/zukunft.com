<?php

/*

    model/phrase/term_list.php - a list of word, triple, verb or formula objects
    --------------------------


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

use Zukunft\ZukunftCom\main\php\cfg\const\paths;

include_once paths::MODEL_SANDBOX . 'sandbox_list_named.php';
include_once paths::DB . 'sql.php';
include_once paths::DB . 'sql_creator.php';
include_once paths::DB . 'sql_par.php';
include_once paths::DB . 'sql_par_type.php';
include_once paths::MODEL_FORMULA . 'formula.php';
include_once paths::MODEL_FORMULA . 'formula_list.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::MODEL_VERB . 'verb.php';
include_once paths::MODEL_VERB . 'verb_list.php';
include_once paths::MODEL_WORD . 'word.php';
include_once paths::MODEL_WORD . 'triple.php';
include_once paths::MODEL_WORD . 'triple_list.php';
// loaded via phrase_list.php, because word_list.php includes this file
//include_once paths::MODEL_WORD . 'word_list.php';
include_once paths::MODEL_PHRASE . 'phr_ids.php';
include_once paths::MODEL_PHRASE . 'phrase_list.php';
include_once paths::MODEL_PHRASE . 'term.php';
include_once paths::SHARED_ENUM . 'languages.php';
include_once paths::SHARED . 'library.php';

use Zukunft\ZukunftCom\main\php\cfg\db\sql;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par_type;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_list;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_list_named;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb_list;
use Zukunft\ZukunftCom\main\php\cfg\word\triple;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb;
use Zukunft\ZukunftCom\main\php\cfg\word\triple_list;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\cfg\word\word_list;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\library;

class term_list extends sandbox_list_named
{

    // array $lst is the array of the loaded term objects
    // (key is at the moment the database id, but it looks like this has no advantages,
    // so a normal 0 to n order could have more advantages)

    /*
     * construct and map
     */

    /**
     * fill the term list based on the given database records
     * actually set the term object for the parent function
     *
     * @param array|null $db_rows is an array of an array with the database values
     * @param user_message $msg to enrich with problems and suggested solutions
     * @param bool $load_all force to include also the excluded terms e.g. for admins
     * @return bool true if at least one term has been added
     */
    protected function rows_mapper(?array $db_rows, user_message $msg, bool $load_all = false): bool
    {
        return parent::rows_mapper_obj(new term($this->get_user()), $db_rows, $msg, $load_all);
    }


    /*
     * set and get
     */

    /**
     * a term is found by the name of its object, a word and a triple also by the plural, a triple also by
     * its generated name and a verb also by its other forms; used by the rebuild and the add of the
     * name hash table
     *
     * @param object $obj a term of this list
     * @return array the names of the term e.g. ["is a", "are"]
     */
    protected function name_index_keys(object $obj): array
    {
        $trm_obj = $obj->obj();
        if ($trm_obj == null) {
            // e.g. a term that is only named yet
            $names = [$obj->name()];
        } else {
            $names = [$trm_obj->name()];
            // TODO Prio 2 add the language forms of words and triples
            if ($trm_obj::class == word::class) {
                $names[] = $trm_obj->plural;
            }
            if ($trm_obj::class == triple::class) {
                $names[] = $trm_obj->plural;
                $names[] = $trm_obj->name_generated();
            }
            if ($trm_obj::class == verb::class) {
                $names[] = $trm_obj->plural;
                $names[] = $trm_obj->reverse;
                $names[] = $trm_obj->rev_plural;
                $names[] = $trm_obj->frm_name;
            }
        }
        // the first name is the key even if empty like in the parent, the other forms only if set
        $result = [$names[0]];
        foreach (array_slice($names, 1) as $name) {
            if ($name != '') {
                $result[] = $name;
            }
        }
        return $result;
    }


    /*
     * load
     */

    /**
     * load the terms selected by the id
     *
     * @param trm_ids $ids of term ids that should be loaded
     * @param bool $load_all force to include also the excluded terms e.g. for admins
     *                       and the details of each term e.g. the triple from and to objects
     * @return bool true if at least one term has been loaded
     */
    function load_by_ids(trm_ids $ids, user_message $msg, bool $load_all = false): bool
    {
        global $db_con;

        $qp = $this->load_sql_by_ids($db_con->sql_creator(), $ids);
        $result = $this->load($qp, $msg);
        if ($load_all) {
            // reload the missing triple and formula parameters
            // TODO Prio 1 reload including excluded terms
            if ($result) {
                $trp_lst = $this->triple_list();
                $result = $trp_lst->load_by_ids($trp_lst->ids(), $msg);
                $this->fill_by_id($trp_lst);
            }
            if ($result) {
                global $sys;
                if ($sys?->typ_lst?->vrb != null) {
                    $vrb_lst = $this->verb_list();
                    foreach ($vrb_lst->lst() as $vrb) {
                        $vrb_db = $sys->typ_lst->vrb->get($vrb->id());
                        if ($vrb_db != null) {
                            $vrb->fill($vrb_db, $this->get_user());
                        }
                    }
                }
            }
            if ($result) {
                $frm_lst = $this->formula_list();
                $result = $frm_lst->load_by_ids($frm_lst->ids(), $msg);
                $this->fill_by_id($frm_lst);
            }
        }
        // after the reload of the details, because the verbs are filled again with their default names
        $this->translate($msg);
        return $result;
    }

    /**
     * set the names and descriptions of the terms of this list in the language of the request, because the term
     * view holds the default language only: the words, triples and formulas are read by their list in the
     * language, which also writes a missing translation to the system log, and a verb, which has no user rows,
     * is named by the translation file (docs/llm/dev-log/2026-12-09_language_L4e.md);
     * the default names are kept before, so that get_by_name finds a term also by its default name
     *
     * @param user_message $msg with the language of the request
     */
    private function translate(user_message $msg): void
    {
        if ($msg->lan_id != languages::DEFAULT_ID) {
            $this->keep_default_names();
            new word_list($this->get_user())->translate_words($this->lst(), $msg);
            $this->translate_by_list(new triple_list($this->get_user()), triple::class, $msg);
            $this->translate_by_list(new formula_list($this->get_user()), formula::class, $msg);
            $this->translate_verbs($msg);
            // the name index of the list has been built with the names of the default language
            $this->set_hash_dirty();
        }
    }

    /**
     * set the names and descriptions of the terms of one class from the list of this class read in the language
     *
     * @param triple_list|formula_list $lst an empty list of the class, which reads the terms in the language
     * @param string $class the class of the terms e.g. triple::class
     * @param user_message $msg with the language of the request
     */
    private function translate_by_list(triple_list|formula_list $lst, string $class, user_message $msg): void
    {
        $trm_by_id = [];
        foreach ($this->lst() as $trm) {
            if ($trm->obj() != null and $trm->obj()::class == $class) {
                $trm_by_id[$trm->obj_id()][] = $trm;
            }
        }
        if ($trm_by_id != [] and $lst->load_by_ids(array_keys($trm_by_id), $msg)) {
            foreach ($lst->lst() as $obj) {
                foreach ($trm_by_id[$obj->id()] ?? [] as $trm) {
                    $trm->set_name($obj->name());
                    $trm->set_description($obj->get_description());
                }
            }
        }
    }

    /**
     * set the names of the verbs of this list in the language of the request from the translation file, because a
     * verb has no user rows; a verb without text in the translation file keeps its default name, which is written to
     * the system log; public, because it reads no term from the database e.g. for the terms of a unit test;
     * the default names are kept before like in translate, which has kept them already if it calls this function
     *
     * @param user_message $msg with the language of the request
     */
    function translate_verbs(user_message $msg): void
    {
        global $sys;
        if ($msg->lan_id != languages::DEFAULT_ID and $sys?->typ_lst?->vrb != null) {
            $this->keep_default_names();
            foreach ($this->lst() as $trm) {
                if ($trm->is_verb()) {
                    $name_lan = $sys->typ_lst->vrb->name_in_language($trm->obj_id(), $msg->lan_id, $msg);
                    if ($name_lan != '') {
                        $trm->set_name($name_lan);
                    }
                }
            }
            // the name index of the list has been built with the default names
            $this->set_hash_dirty();
        }
    }

    /**
     * load a list of term names
     * @param string $pattern the pattern to filter the terms
     * @param int $limit the number of rows to return
     * @param int $offset jump over these numbers of pages
     * @return bool true if at least one term found
     */
    function load_names(string $pattern, user_message $msg, int $limit = 0, int $offset = 0): bool
    {
        return parent::load_sbx_names(new term($this->get_user()), $pattern, $msg, $limit, $offset);
    }

    /**
     * load the terms that match the given pattern
     * @param string $pattern part of the name that should be used to select the terms
     */
    function load_like(string $pattern, user_message $msg): bool
    {
        global $db_con;

        $qp = $this->load_sql_like($db_con->sql_creator(), $pattern);
        return $this->load($qp, $msg);
    }

    /**
     * load the terms that based on the given query parameters
     * @param sql_par $qp the query parameters created by the calling function
     * @param user_message $msg to collect the load warnings for the user
     * @param bool $load_all force to include also the excluded terms e.g. for admins
     * @return bool true if at least one term has been loaded
     */
    protected function load(sql_par $qp, user_message $msg, bool $load_all = false): bool
    {
        global $db_con;
        $result = false;

        $trm_lst = $db_con->get($qp, $msg, 'term list');
        if (is_array($trm_lst)) {
            foreach ($trm_lst as $db_row) {
                $trm = new term($this->get_user());
                $row_msg = new user_message($msg->usr); // a buffer per row, merged below, see docs/llm/dependent-errors.md
                if ($trm->row_mapper_sandbox($db_row, $row_msg)) {
                    $this->add($trm);
                    $result = true;
                }
                $msg->merge($row_msg);
            }
        }

        return $result;
    }

    /**
     * add the terms based on the given list of term id to this list
     * @param trm_ids $id_lst the term ids that should be added to this list
     * @return bool true if at least one term has been added
     */
    function load_additional_by_id(trm_ids $id_lst, user_message $msg): bool
    {
        $result = false;
        if (!$id_lst->is_empty()) {
            $trm_lst = new term_list($this->get_user());
            $trm_lst->load_by_ids($id_lst, $msg);
            if (!$trm_lst->is_empty()) {
                $result = true;
                $this->merge($trm_lst);
            }
        }
        return $result;
    }


    /*
     * load sql
     */

    /**
     * create an SQL statement to retrieve a list of terms from the database
     *
     * @param sql_creator $sc with the target db_type set
     * @param trm_ids $ids term ids that should be loaded
     * @param int $limit the number of rows to return
     * @param int $offset jump over these numbers of pages
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_by_ids(
        sql_creator $sc,
        trm_ids     $ids,
        int         $limit = 0,
        int         $offset = 0
    ): sql_par
    {
        $qp = $this->load_sql($sc, 'ids');
        $sc->add_where(term::FLD_ID, $ids->lst);
        $sc->set_order(term::FLD_ID, sql::ORDER_ASC);
        $qp->sql = $sc->sql();
        $qp->par = $sc->get_par();

        return $qp;
    }

    /**
     * create an SQL statement to retrieve a list of terms from the database
     * uses the erm view which includes only the main fields
     *
     * @param sql_creator $sc with the target db_type set
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_like(sql_creator $sc, string $pattern = ''): sql_par
    {
        $qp = $this->load_sql($sc, 'name_like');
        $sc->add_where(term::FLD_NAME, $pattern, sql_par_type::LIKE_R);
        $qp->sql = $sc->sql();
        $qp->par = $sc->get_par();

        return $qp;
    }

    /**
     * create the common part of an SQL statement to retrieve a list of terms from the database
     * uses the term view which includes only the main fields
     *
     * @param sql_creator $sc with the target db_type set
     * @param string $query_name the name of the query use to prepare and call the query
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    protected function load_sql(sql_creator $sc, string $query_name): sql_par
    {
        $qp = new sql_par(self::class);
        $qp->name .= $query_name;

        $sc->set_class(term::class);
        $sc->set_name($qp->name);

        $sc->set_usr($this->get_user()->id);
        $sc->set_fields(term::FLD_NAMES);
        $sc->set_usr_fields(term::FLD_NAMES_USR);
        $sc->set_usr_num_fields(term::FLD_NAMES_NUM_USR);

        return $qp;
    }


    /*
     * get function
     */

    /**
     * @returns array the phrase ids as an array
     * switch to ids() if possible
     */
    function id_lst(): array
    {
        return $this->term_ids()->lst;
    }

    /**
     * return a list of the term list ids as sql compatible text
     */
    function ids_txt(): string
    {
        $lib = new library();
        return $lib->dsp_array($this->id_lst());
    }

    /**
     * @return trm_ids with the sorted term ids where a triple has a negative id
     */
    function term_ids(): trm_ids
    {
        $lst = array();
        if (count($this->lst()) > 0) {
            foreach ($this->lst() as $trm) {
                // use only valid ids
                if ($trm->id_obj() <> 0) {
                    $lst[] = $trm->id();
                }
            }
        }
        asort($lst);
        return (new trm_ids($lst));
    }

    /**
     * get a term from the term list selected by the word, triple, formula or verb id
     *
     * @param int $id the word, triple, formula or verb id (not the term id!)
     * @param string $class the word, triple, formula or verb class name
     * @return term|null the word object from the list or null
     */
    function term_by_obj_id(int $id, string $class): ?term
    {
        $trm = new term($this->get_user());
        $trm->set_obj_from_class($class);
        $trm->set_obj_id($id);
        $trm_id = $trm->id();
        if ($trm_id != 0) {
            $trm = $this->get($trm_id);
        }
        return $trm;
    }

    /**
     * get the terms of the list selected by the given ids
     * @param trm_ids $ids list of term ids to select the terms of this list
     * @return term_list the terms that have been found
     */
    function get_by_ids(trm_ids $ids): term_list
    {
        $trm_lst = new term_list($this->get_user());
        foreach ($ids->lst as $id) {
            $trm = $this->get($id);
            if ($trm != null) {
                $trm_lst->add($trm);
            }
        }
        return $trm_lst;
    }

    /**
     * get a word from the term list selected by the word id
     *
     * @param int $id the word id (not the term id!)
     * @return word|null the word object from the list or null
     */
    function word_by_id(int $id): ?word
    {
        $wrd = null;
        $trm = new term(new word($this->get_user()));
        $trm->set_id_from_obj($id, word::class);
        $trm_id = $trm->id();
        if ($trm_id != 0) {
            $trm = $this->get($trm_id);
            if ($trm != null) {
                $wrd = $trm->get_word();
            }
        }
        return $wrd;
    }

    /**
     * get a triple from the term list selected by the triple id
     *
     * @param int $id the triple id (not the term id!)
     * @return triple|null the triple object from the list or null
     */
    function triple_by_id(int $id): ?triple
    {
        $trp = null;
        $trm = new term(new triple($this->get_user()));
        $trm->set_id_from_obj($id, triple::class);
        $trm_id = $trm->id();
        if ($trm_id != 0) {
            $trm = $this->get($trm_id);
            if ($trm != null) {
                $trp = $trm->get_triple();
            }
        }
        return $trp;
    }

    /**
     * get a formula from the term list selected by the formula id
     *
     * @param int $id the formula id (not the term id!)
     * @return formula|null the formula object from the list or null
     */
    function formula_by_id(int $id): ?formula
    {
        $frm = null;
        $trm = new term(new formula($this->get_user()));
        $trm->set_id_from_obj($id, formula::class);
        $trm_id = $trm->id();
        if ($trm_id != 0) {
            $trm = $this->get($trm_id);
            if ($trm != null) {
                $frm = $trm->get_formula();
            }
        }
        return $frm;
    }

    /**
     * get a verb from the term list selected by the verb id
     *
     * @param int $id the verb id (not the term id!)
     * @return verb|null the verb object from the list or null
     */
    function verb_by_id(int $id): ?verb
    {
        $vrb = null;
        $trm = new term(new verb());
        $trm->set_id_from_obj($id, verb::class);
        $trm_id = $trm->id();
        if ($trm_id != 0) {
            $trm = $this->get($trm_id);
            if ($trm != null) {
                $vrb = $trm->get_verb();
            }
        }
        return $vrb;
    }


    /*
     * cast
     */

    /**
     * get the phrases out of a term list
     * @return phrase_list the list of phrases picked from the term list
     */
    function phrase_list(): phrase_list
    {
        $phr_lst = new phrase_list($this->get_user());
        foreach ($this->lst() as $trm) {
            if ($trm->is_word() or $trm->is_triple()) {
                $phr_lst->add($trm->phrase());
            }
        }
        return $phr_lst;
    }

    /**
     * get the triples out of a term list
     * @return triple_list the list of triples picked from the term list
     */
    function triple_list(): triple_list
    {
        $trp_lst = new triple_list($this->get_user());
        foreach ($this->lst() as $trm) {
            if ($trm->is_triple()) {
                $trp_lst->add($trm->obj());
            }
        }
        return $trp_lst;
    }

    /**
     * get the verbs out of a term list
     * @return verb_list the list of verbs picked from the term list
     */
    function verb_list(): verb_list
    {
        $vrb_lst = new verb_list($this->get_user());
        foreach ($this->lst() as $trm) {
            if ($trm->is_verb()) {
                $vrb_lst->add($trm->obj());
            }
        }
        return $vrb_lst;
    }

    /**
     * get the formulas out of a term list
     * @return formula_list the list of formulas picked from the term list
     */
    function formula_list(): formula_list
    {
        $trp_lst = new formula_list($this->get_user());
        foreach ($this->lst() as $trm) {
            if ($trm->is_formula()) {
                $trp_lst->add($trm->obj());
            }
        }
        return $trp_lst;
    }


    /*
     * modify
     */

    /**
     * removes all terms from this list that are not in the given list
     * @param term_list $new_lst the terms that should remain in this list
     * @returns term_list with the terms of this list and the new list
     */
    function intersect(term_list $new_lst): term_list
    {
        if (!$new_lst->is_empty()) {
            if ($this->is_empty()) {
                $this->set_lst($new_lst->lst());
            } else {
                // next line would work if array_intersect could handle objects
                // $this->lst() = array_intersect($this->lst(), $new_lst->lst());
                $own_ids = array_flip($this->id_lst());
                $found_lst = new term_list($this->get_user());
                foreach ($new_lst->lst() as $trm) {
                    if (isset($own_ids[$trm->id()])) {
                        $found_lst->add($trm);
                    }
                }
                $this->set_lst($found_lst->lst());
            }
        }
        return $this;
    }

    /**
     * remove all terms from the given list from this list
     * @param term_list $del_lst the terms that should be removed
     * @return term_list this
     */
    function remove(term_list $del_lst): term_list
    {
        if (!$del_lst->is_empty()) {
            // next line would work if array_intersect could handle objects
            // $this->lst() = array_intersect($this->lst(), $new_lst->lst());
            $del_ids = array_flip($del_lst->id_lst());
            $remain_lst = new term_list($this->get_user());
            foreach ($this->lst() as $trm) {
                if (!isset($del_ids[$trm->id()])) {
                    $remain_lst->add($trm);
                }
            }
            $this->set_lst($remain_lst->lst());
        }
        return $this;
    }

    /**
     * add the terms of the given list to this list
     * but avoid duplicates by the name
     * merge as a function, because the array_merge does not create an object
     * @param term_list $lst_to_add with the terms to be added by the name
     * @return term_list with all terms of this list and the given list
     */
    function merge_by_name(term_list $lst_to_add): term_list
    {
        if (!$lst_to_add->is_empty()) {
            foreach ($lst_to_add->lst() as $trm_to_add) {
                $this->add_by_key($trm_to_add);
            }
        }
        return $this;
    }

    /**
     * leave only the valid words, triples, verbs and formulas in this list
     * @return void
     */
    function filter_valid(): void
    {
        $lst = [];
        foreach ($this->lst() as $trm) {
            if ($trm->is_valid()) {
                $lst[] = $trm;
            }
        }
        $this->set_lst($lst);
    }



    /*
     * display functions
     */

    /**
     * @param term_list|null $trm_lst a cached list of terms
     * @return string with the best possible id for this element mainly used for debugging
     */
    function dsp_id(?term_list $trm_lst = null): string
    {
        $id = $this->ids_txt();
        if ($this->name() <> '""') {
            $result = $this->name() . ' (' . $id . ')';
        } else {
            $result = $id;
        }
        return $result;
    }

    /**
     * @return string with all names of the list
     * this function is called from dsp_id, so no call of another function is allowed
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
     * @return string with all names of the list
     */
    function name(?int $limit = null): string
    {
        $name_lst = $this->names();
        return '"' . implode('","', $name_lst) . '"';
    }

    /**
     * @return array a sorted list of the term names
     * this function is called from dsp_id, so no call of another function is allowed
     * TODO Prio 2 move to a parent object for phrase list and term list
     */
    function names(bool $ignore_excluded = false, ?int $limit = null): array
    {
        $name_lst = array();
        foreach ($this->lst() as $trm) {
            if (isset($trm)) {
                $name_lst[] = $trm->name();
            }
        }
        // TODO Prio 3 allow to fix the order
        asort($name_lst);
        return $name_lst;
    }

}
