<?php

/*

    model/word/triple_list.php - a list of word links, mainly used to build a RDF graph
    --------------------------

    example:
    for company the list of linked words should contain "... has a balance sheet" and "... has a cash flow statement"

    related objects
    word list   - load a list of words that
                    are parents or children of a given word or linked to a group
                    or based on given ids or names
    phrase list - load a list of words or triples based on


    The main sections of this object are
    - construct and map: including the mapping of the db row to this triple object
    - cast:              create an api object and set the vars from an api json
    - load:              database access object (DAO) functions
    - sql:               to create sql statements e.g. for load word from the sql database
    - im- and export:    create an export object and set the vars from an import object
    - info:              functions to make code easier to read
    - convert:           more complex cast
    - parts:             get a list of the triple parts
    - save:              block wise insert or update of all triples in the database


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

namespace Zukunft\ZukunftCom\main\php\cfg\word;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;

include_once paths::MODEL_SANDBOX . 'sandbox_list_named.php';
include_once paths::MODEL_CONST . 'def.php';
include_once paths::DB . 'sql_creator.php';
include_once paths::DB . 'sql_db.php';
include_once paths::DB . 'sql_par.php';
include_once paths::DB . 'sql_par_type.php';
include_once paths::EXPORT . 'export_type_list.php';
include_once paths::MODEL_HELPER . 'combine_named.php';
include_once paths::MODEL_HELPER . 'data_object.php';
include_once paths::MODEL_IMPORT . 'import.php';
include_once paths::MODEL_PHRASE . 'phrase.php';
include_once paths::MODEL_PHRASE . 'phrase_list.php';
include_once paths::MODEL_SANDBOX . 'sandbox_link_named.php';
include_once paths::MODEL_SANDBOX . 'sandbox_named.php';
include_once paths::MODEL_USER . 'user.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::MODEL_VERB . 'verb.php';
include_once paths::MODEL_VERB . 'verb_db.php';
include_once paths::MODEL_WORD . 'triple.php';
include_once paths::MODEL_WORD . 'word.php';
include_once paths::MODEL_WORD . 'word_list.php';
include_once paths::SHARED_CONST . 'triples.php';
include_once paths::SHARED_CONST . 'words.php';
include_once paths::SHARED_ENUM . 'foaf_direction.php';
include_once paths::SHARED_ENUM . 'languages.php';
include_once paths::SHARED_ENUM . 'messages.php';
include_once paths::SHARED_TYPES . 'verbs.php';
include_once paths::SHARED . 'json_fields.php';
include_once paths::SHARED . 'library.php';
include_once paths::SHARED_CONST_FIELDS . 'triple_fields.php';

use Zukunft\ZukunftCom\main\php\cfg\const\def;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par_type;
use Zukunft\ZukunftCom\main\php\cfg\export\export_type_list;
use Zukunft\ZukunftCom\main\php\cfg\helper\combine_named;
use Zukunft\ZukunftCom\main\php\cfg\helper\data_object;
use Zukunft\ZukunftCom\main\php\cfg\import\import;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_link_named;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_list_named;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_named;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb_db;
use Zukunft\ZukunftCom\main\php\shared\const\triples;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\foaf_direction;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\main\php\shared\const\fields\triple_fields;

class triple_list extends sandbox_list_named
{

    public array $lst; // the list of triples

    // fields to select a part of the graph (TODO Prio 2 deprecated)
    public array $ids = array();  // list of link ids
    public ?word $wrd = null;          // show the graph elements related to this word
    public ?word_list $wrd_lst = null; // show the graph elements related to these words
    public ?verb $vrb = null;     // show the graph elements related to this verb
    public foaf_direction $direction = foaf_direction::DOWN;  // either up, down or both

    // the triples of this list by their link key for get_link_conflict
    private array $link_lst = [];
    // the number of triples of this list that are already in $link_lst
    private int $link_count = 0;


    /*
     * construct and map
     */

    /**
     * reset also the link index, e.g. if a triple is removed from this list
     */
    protected function set_hash_dirty(): void
    {
        parent::set_hash_dirty();
        $this->link_lst = [];
        $this->link_count = 0;
    }

    /**
     * fill the triple list based on a database records
     * actually just add the single triple object to the parent function
     * TODO Prio 2 check that a similar function is used for all lists
     *
     * @param array $db_rows is an array of an array with the database values
     * @param user_message $msg to enrich with problems and suggested solutions
     * @param bool $load_all force to include also the excluded phrases e.g. for admins
     * @return bool true if at least one formula link has been added
     */
    protected function rows_mapper(array $db_rows, user_message $msg, bool $load_all = false): bool
    {
        return parent::rows_mapper_obj(new triple($this->get_user()), $db_rows, $msg, $load_all);
    }



    /*
     * load
     */

    /**
     * load a list of triple names
     * @param string $pattern the pattern to filter the triples
     * @param int $limit the number of rows to return
     * @param int $offset jump over these number of pages
     * @return bool true if at least one triple found
     */
    function load_names(string $pattern, user_message $msg, int $limit = 0, int $offset = 0): bool
    {
        return parent::load_sbx_names(new triple($this->get_user()), $pattern, $msg, $limit, $offset);
    }

    /**
     * load a list of triples by the ids
     * @param array $trp_ids a list of int values with the triple ids
     * @return bool true if at least one triple found
     */
    function load_by_ids(array $trp_ids, user_message $msg): bool
    {
        $qp = $this->load_sql_by_ids($this->sql_creator_in_language($msg), $trp_ids);
        return $this->load($qp, $msg);
    }

    /**
     * set the names and descriptions of the triples of a phrase or term list in the language of the request like
     * word_list::translate_words, e.g. of a from or to of a triple that is a triple; the triples are loaded with
     * load_by_ids, which sets the name in the language also of a triple whose from or to is a triple, which ends,
     * because a triple can only link triples that have been added before it
     *
     * @param array $cmb_lst the phrases or terms of a list; only the triples are translated
     * @param user_message $msg with the language of the request
     */
    function translate_triples(array $cmb_lst, user_message $msg): void
    {
        if ($msg->lan_id != languages::DEFAULT_ID) {
            $cmb_by_trp_id = [];
            foreach ($cmb_lst as $cmb) {
                if ($cmb->is_triple() and $cmb->obj_id() > 0) {
                    $cmb_by_trp_id[$cmb->obj_id()][] = $cmb;
                }
            }
            if ($cmb_by_trp_id != [] and $this->load_by_ids(array_keys($cmb_by_trp_id), $msg)) {
                foreach ($this->lst() as $trp) {
                    foreach ($cmb_by_trp_id[$trp->id()] ?? [] as $cmb) {
                        $cmb->set_name($trp->name());
                        $cmb->set_description($trp->description);
                    }
                }
            }
        }
    }

    /**
     * @param user_message $msg with the language of the request
     * @return sql_creator for the statements that read the triples in the language of the request
     */
    private function sql_creator_in_language(user_message $msg): sql_creator
    {
        global $db_con;
        $sc = $db_con->sql_creator();
        $sc->set_language($msg->lan_id);
        return $sc;
    }

    /**
     * load a list of triples by a phrase, verb and direction
     * @param phrase $phr the phrase which should be used for selecting the words or triples
     * @param verb|null $vrb if set to filter the selection
     * @param foaf_direction $direction to select either the parents, children or all related words ana triples
     * @param bool $load_all to include also the triples that the user has excluded e.g. for the usage check of a delete
     * @return bool true if at least one triple found
     */
    function load_by_phr(
        phrase         $phr,
        user_message   $msg,
        ?verb          $vrb = null,
        foaf_direction $direction = foaf_direction::BOTH,
        bool           $load_all = false
    ): bool
    {
        $qp = $this->load_sql_by_phr($this->sql_creator_in_language($msg), $phr, $vrb, $direction);
        return $this->load($qp, $msg, $load_all);
    }

    /**
     * load a list of triples by a list of phrases, verb and direction
     * @param phrase_list $phr_lst the phrase which should be used for selecting the words or triples
     * @param verb|null $vrb if set to filter the selection
     * @param foaf_direction $direction to select either the parents, children or all related words ana triples
     * @return bool true if at least one triple found
     */
    function load_by_phr_lst(
        phrase_list $phr_lst, user_message $msg, ?verb $vrb = null, foaf_direction $direction = foaf_direction::BOTH): bool
    {
        global $sys;
        $qp = $this->load_sql_by_phr_lst($this->sql_creator_in_language($msg), $phr_lst, $vrb, $direction);
        // the status line of a slow read names its phrases e.g. '"PV capacity" ... and 306 more'
        $sys->times->start_read($phr_lst->names());
        $result = $this->load($qp, $msg);
        $sys->times->end_read();
        return $result;
    }

    /**
     * load the triples that use the given verb
     * @param verb $vrb if set to filter the selection
     * @param bool $load_all force to include also the excluded triples e.g. for admins
     * @param int $limit the max number of triples to read, zero for the database default
     * @param int $page the page to read, so that a caller can read all triples of a much used verb
     * @return bool true if at least one triple found
     */
    function load_by_verb(
        verb         $vrb,
        user_message $msg,
        bool         $load_all = false,
        int          $limit = 0,
        int          $page = 0
    ): bool
    {
        $qp = $this->load_sql_by_verb($this->sql_creator_in_language($msg), $vrb, $limit, $page);
        return $this->load($qp, $msg, $load_all);
    }

    /**
     * load this list of triples
     * @param sql_par $qp the SQL statement, the unique name of the SQL statement and the parameter list
     * @param bool $load_all force to include also the excluded triples e.g. for admins
     * @return bool true if at least one triple found
     */
    protected function load(
        sql_par $qp,
        user_message $msg,
        bool $load_all = false
    ): bool
    {
        global $db_con;

        $result = false;

        if ($qp->name == '') {
            log_err('The query name cannot be created to load a ' . self::class, self::class . '->load');
        } else {
            $this->reset();
            $db_rows = $db_con->get($qp, $msg, 'triple list');
            $result = $this->add_db_rows($db_rows, $msg, $load_all);
        }

        return $result;
    }

    /**
     * add the triples of the rows of a triple list query to this list
     * separate from load(), so that the unit tests can check which rows are kept without database
     *
     * @param array|false $db_rows the rows of a triple list query or false if the query has failed
     * @param user_message $msg with the language of the request
     * @param bool $load_all to include also the excluded triples e.g. for admins or for the usage check of a delete
     * @return bool true if at least one triple has been added
     */
    function add_db_rows(array|false $db_rows, user_message $msg, bool $load_all = false): bool
    {
        $result = false;
        // the triples of a statement in a language without a given name, whose name is generated in the language
        // (also if the row of the language translates only the description, see triple::set_name_in_language)
        $gen_lst = [];
        $lan_fld = triple_fields::FLD_NAME . sql_creator::FLD_EXT_TRANSLATED;
        if ($db_rows != null) {
            foreach ($db_rows as $db_row) {
                $db_trp = new triple($this->get_user());
                $row_msg = new user_message($msg->usr); // a buffer per row, merged below, see docs/llm/dependent-errors.md
                // the language of the request for the report of a missing translation of a given name
                $row_msg->lan_id = $msg->lan_id;
                $mapped = $db_trp->row_mapper_sandbox($db_row, $row_msg);
                // the simple object row mapper allows mapping excluded objects to remove the exclusion
                // but an object list should not have excluded objects
                $keep = (!$db_trp->is_excluded() or $load_all);
                if ($mapped and $keep) {
                    $this->add_obj($db_trp);
                    $result = true;
                    if (array_key_exists($lan_fld, $db_row) and $db_trp->name_given() == null) {
                        $gen_lst[] = $db_trp->id();
                    }
                    // fill verb
                    $db_trp->set_verb_id($db_row[verb_db::FLD_ID]);
                    // fill from, which is null for a valid triple e.g. if a symbol is assigned to a triple
                    $db_trp->set_fob(new phrase($this->get_user()));
                    if ($db_row[triple_fields::FLD_FROM] != 0) {
                        $db_trp->fob()->row_mapper_sandbox($db_row, $row_msg, triple_fields::FLD_FROM, '1');
                    }
                    // fill to
                    $db_trp->set_tob(new phrase($this->get_user()));
                    $db_trp->tob()->row_mapper_sandbox($db_row, $row_msg, triple_fields::FLD_TO, '2');
                    $trp = $this->get($db_trp->id());
                    if ($trp == null) {
                        $this->add_obj($db_trp);
                    } else {
                        $trp->fill($db_trp, $this->get_user());
                    }
                } elseif ($mapped) {
                    log_info($db_trp->dsp_id() . ' is excluded');
                }
                $msg->merge($row_msg);
            }
        }
        $this->set_names_in_language($gen_lst, $msg);
        return $result;
    }

    /**
     * set the generated name in the language of the request of the triples without an own name in the language
     * and without a given name, like triple::set_name_in_language does for a single triple, but with the words of
     * all triples translated by one statement (docs/llm/dev-log/2026-12-08_language_L3b.md) and the from or to that is
     * a triple by one statement of a triple list (docs/llm/dev-log/2026-12-09_language_L4d.md)
     *
     * @param array $trp_ids the ids of the triples of this list whose name is generated in the language
     * @param user_message $msg with the language of the request
     */
    private function set_names_in_language(array $trp_ids, user_message $msg): void
    {
        if ($trp_ids != [] and $msg->lan_id != languages::DEFAULT_ID) {
            $trp_lst = [];
            $phr_lst = [];
            foreach ($trp_ids as $id) {
                $trp = $this->get($id);
                if ($trp != null) {
                    $trp_lst[] = $trp;
                    // the from is null e.g. if a symbol is assigned to a triple
                    if ($trp->get_from() != null) {
                        $phr_lst[] = $trp->get_from();
                    }
                    if ($trp->get_to() != null) {
                        $phr_lst[] = $trp->get_to();
                    }
                }
            }
            $wrd_lst = new word_list($this->get_user());
            $wrd_lst->translate_words($phr_lst, $msg);
            $lnk_lst = new triple_list($this->get_user());
            $lnk_lst->translate_triples($phr_lst, $msg);
            foreach ($trp_lst as $trp) {
                $name_lan = $trp->generate_name_in_language($msg->lan_id, $msg);
                if ($name_lan != '') {
                    $trp->set_name($name_lan);
                }
            }
        }
    }


    /*
     * sql
     */

    /**
     * add the triple name field to
     * the SQL statement to load only the triple id and name
     *
     * @param sql_creator $sc with the target db_type set
     * @param sandbox_named|sandbox_link_named|combine_named $sbx the single child object
     * @param string $pattern the pattern to filter the triples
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

        $sc->set_usr_fields(array($sbx->name_field()));

        $qp->sql = $sc->sql();
        $qp->par = $sc->get_par();

        return $qp;
    }

    /**
     * set the SQL query parameters to load a list of triples by the names
     * @param sql_creator $sc with the target db_type set
     * @param array $names a list of strings with the word names
     * @param string $fld the name of the name field
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_by_names(
        sql_creator $sc,
        array       $names,
        string      $fld = triple_fields::FLD_NAME
    ): sql_par
    {
        return parent::load_sql_by_names($sc, $names, $fld);
    }

    /**
     * set the SQL query parameters to load a list of triples by the ids
     * @param sql_creator $sc with the target db_type set
     * @param array $trp_ids a list of int values with the triple ids
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_by_ids(
        sql_creator $sc,
        array       $trp_ids
    ): sql_par
    {
        // the complete name before load_sql, which adds the extension of the language at the end
        if (count($trp_ids) > 0) {
            $qp = $this->load_sql($sc, 'ids');
            $sc->add_where(triple_fields::FLD_ID, $trp_ids, sql_par_type::INT_LIST);
            $qp->sql = $sc->sql();
        } else {
            $qp = $this->load_sql($sc);
            $qp->name = '';
        }
        $qp->par = $sc->get_par();
        return $qp;
    }

    /**
     * set the SQL query parameters to load a list of triples by a phrase, verb and direction
     * @param sql_creator $sc with the target db_type set
     * @param phrase $phr the phrase which should be used for selecting the words or triples
     * @param verb|null $vrb if set to filter the selection
     * @param foaf_direction $direction to select either the parents, children or all related words ana triples
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_by_phr(
        sql_creator    $sc,
        phrase         $phr,
        ?verb          $vrb = null,
        foaf_direction $direction = foaf_direction::BOTH
    ): sql_par
    {
        if ($phr->id() <> 0) {
            // the complete name before load_sql, which adds the extension of the language at the end
            $with_vrb = ($vrb != null and $vrb->id() > 0);
            $query_name = 'phr';
            if ($with_vrb) {
                $query_name .= '_and_vrb';
            }
            if ($direction == foaf_direction::UP) {
                $query_name .= '_up';
            } elseif ($direction == foaf_direction::DOWN) {
                $query_name .= '_down';
            }
            $qp = $this->load_sql($sc, $query_name);
            if ($direction == foaf_direction::UP) {
                $sc->add_where(triple_fields::FLD_FROM, $phr->id());
            } elseif ($direction == foaf_direction::DOWN) {
                $sc->add_where(triple_fields::FLD_TO, $phr->id());
            } elseif ($direction == foaf_direction::BOTH) {
                $sc->add_where(triple_fields::FLD_FROM, $phr->id(), sql_par_type::INT_OR);
                $sc->add_where(triple_fields::FLD_TO, $phr->id(), sql_par_type::INT_OR);
            }
            if ($with_vrb) {
                $sc->add_where(verb_db::FLD_ID, $vrb->id());
            }
            $qp->sql = $sc->sql();
        } else {
            $qp = $this->load_sql($sc);
            $qp->name = '';
            log_err('At least the phrase must be set to load a triple list by phrase');
        }
        $qp->par = $sc->get_par();
        return $qp;
    }

    /**
     * set the SQL query parameters to load the triples that use the given verb
     * @param sql_creator $sc with the target db_type set
     * @param verb $vrb if set to filter the selection
     * @param int $limit the max number of triples to read, zero for the database default
     * @param int $page the page to read, so that a caller can read all triples of a much used verb
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_by_verb(
        sql_creator $sc,
        verb        $vrb,
        int         $limit = 0,
        int         $page = 0
    ): sql_par
    {
        if ($vrb->id() <> 0) {
            // the complete name before load_sql, which adds the extension of the language at the end
            $qp = $this->load_sql($sc, 'vrb');
            $sc->add_where(verb_db::FLD_ID, $vrb->id());
            // a much used verb has thousands of triples, so the read is limited to the number
            // that the verb page can show (see cfg/verb/verb::load_triples_related) and a caller
            // that needs all of them reads page by page (see data_object::load_system_phrases)
            $sc->set_page($limit, $page);
            $qp->sql = $sc->sql();
        } else {
            $qp = $this->load_sql($sc);
            $qp->name = '';
            log_err('The verb must be valid to load a triple list');
        }
        $qp->par = $sc->get_par();
        return $qp;
    }

    /**
     * set the SQL query parameters to load a list of triples by a phrase, verb and direction
     * @param sql_creator $sc with the target db_type set
     * @param phrase_list $phr_lst a list of phrase which should be used for selecting the words or triples
     * @param verb|null $vrb if set to filter the selection
     * @param foaf_direction $direction to select either the parents, children or all related words ana triples
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_by_phr_lst(
        sql_creator    $sc,
        phrase_list    $phr_lst,
        ?verb          $vrb = null,
        foaf_direction $direction = foaf_direction::BOTH): sql_par
    {
        if (!$phr_lst->empty()) {
            // the complete name before load_sql, which adds the extension of the language at the end
            $with_vrb = ($vrb != null and $vrb->id() > 0);
            $query_name = 'phr_lst';
            if ($direction == foaf_direction::UP or $direction == foaf_direction::DOWN) {
                $query_name .= '_' . $direction->value;
            }
            if ($with_vrb) {
                $query_name .= '_and_vrb';
            }
            $qp = $this->load_sql($sc, $query_name);
            if ($direction == foaf_direction::UP) {
                $sc->add_where(triple_fields::FLD_FROM, $phr_lst->ids());
            } elseif ($direction == foaf_direction::DOWN) {
                $sc->add_where(triple_fields::FLD_TO, $phr_lst->ids());
            } elseif ($direction == foaf_direction::BOTH) {
                $sc->add_where(triple_fields::FLD_FROM, $phr_lst->ids(), sql_par_type::INT_LIST_OR);
                $sc->add_where(triple_fields::FLD_TO, $phr_lst->ids(), sql_par_type::INT_LIST_OR);
            }
            if ($with_vrb) {
                $sc->add_where(verb_db::FLD_ID, $vrb->id());
            }
            $qp->sql = $sc->sql();
        } else {
            $qp = $this->load_sql($sc);
            $qp->name = '';
            log_err('At least the phrase must be set to load a triple list by phrase');
        }
        $qp->par = $sc->get_par();
        return $qp;
    }

    /**
     * set the SQL query parameters to load a list of triples
     * @param sql_creator $sc with the target db_type set
     * @param string $query_name the name extension to make the query name unique
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql(sql_creator $sc, string $query_name = ''): sql_par
    {
        $sc->set_class(triple::class);
        $qp = new sql_par(self::class);
        if ($query_name != '') {
            $qp->name .= $query_name;
        }
        $sc->set_name($qp->name); // assign incomplete name to force the usage of the user as a parameter
        // the texts in the language of the request; the caller gives the complete name, because this adds "_lan"
        // at the end, and before the user fields, which create the joins of the language
        $qp->name .= $sc->add_language();
        $sc->set_usr($this->get_user()->id);
        $sc->set_fields(array_merge(triple_db::FLD_NAMES_LINK, triple_db::FLD_NAMES));
        $sc->set_usr_fields(triple_db::FLD_NAMES_USR);
        $sc->set_usr_num_fields(triple_db::FLD_NAMES_NUM_USR);
        // also load the linked user-specific phrase with the same SQL statement (word until now)
        $sc->set_join_fields(
            phrase::FLD_NAMES,
            phrase::class,
            triple_fields::FLD_FROM,
            phrase::FLD_ID
        );
        $sc->set_join_usr_fields(
            phrase::FLD_NAMES_USR,
            phrase::class,
            triple_fields::FLD_FROM,
            phrase::FLD_ID
        );
        $sc->set_join_usr_num_fields(
            phrase::FLD_NAMES_NUM_USR,
            phrase::class,
            triple_fields::FLD_FROM,
            phrase::FLD_ID,
            true
        );
        $sc->set_join_fields(
            phrase::FLD_NAMES,
            phrase::class,
            triple_fields::FLD_TO,
            phrase::FLD_ID
        );
        $sc->set_join_usr_fields(
            phrase::FLD_NAMES_USR,
            phrase::class,
            triple_fields::FLD_TO,
            phrase::FLD_ID
        );
        $sc->set_join_usr_num_fields(
            phrase::FLD_NAMES_NUM_USR,
            phrase::class,
            triple_fields::FLD_TO,
            phrase::FLD_ID,
            true
        );
        // sort by the shown name, which is the user-specific triple name of the field list above,
        // because the given name is null for every triple that uses the generated name and so
        // would leave the rows of one verb tied; the triple id is the last sort key, so that the
        // order is deterministic even if two triples have the same name
        $order = sql_db::STD_TBL . '.' . $sc->name_sql_esc(verb_db::FLD_ID)
            . ', ' . triple_fields::FLD_NAME
            . ', ' . sql_db::STD_TBL . '.' . $sc->name_sql_esc(triple_fields::FLD_ID);
        $sc->set_order_text($order);
        return $qp;
    }


    /*
     * im- and export
     */

    /**
     * import a triple list object from a JSON array object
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
        foreach ($json_obj as $value) {
            $trp = new triple($this->get_user());
            if ($trp->import_obj($value, $msg, $dto)) {
                $this->add_by_key($trp);
            }
        }

        return $msg->is_ok();
    }

    /**
     * create an array with the export json triples
     * @param user_message $msg to collect the export errors
     * @param export_type_list|array $exp_typ define the export format
     * @param bool $do_load to switch off the database load for unit tests
     * @return array the filled array used to create the user export json
     */
    function export_json(user_message $msg, export_type_list|array $exp_typ = [], bool $do_load = true): array
    {
        $trp_lst = [];

        foreach ($this->lst() as $trp) {
            if (get_class($trp) == triple::class) {
                $trp_lst[] = $trp->export_json($msg, $exp_typ, $do_load);
            } else {
                log_err('The function triple_list->export_json returns ' . $trp->dsp_id() . ', which is ' . get_class($trp) . ', but not a word.', 'export->get');
            }
        }

        return $trp_lst;
    }


    /*
     *  information
     */

    /**
     * @return bool true if the list contains at least one triple
     */
    function has_values(): bool
    {
        if ($this->count() > 0) {
            return true;
        } else {
            return false;
        }
    }

    /**
     * @return bool true if at least one triple has a verb of verbs::PRELOAD_VERBS e.g. "is symbol for",
     *              so that the system phrases of the cached types api message change by saving the list
     */
    function has_preload_verb(): bool
    {
        foreach ($this->lst() as $trp) {
            if ($trp->has_preload_verb()) {
                return true;
            }
        }
        return false;
    }

    /**
     * delete all loaded triples e.g. to delete all the triples linked to a word
     * @param user_message $msg the message for the user why deleting the triples has failed and a suggested solution
     * @return bool true if all triples has been deleted
     */
    function del(user_message $msg): bool
    {
        foreach ($this->lst() as $trp) {
            $trp->del($msg);
        }
        return $msg->is_ok();
    }

    /**
     * reports the difference to the given triple list as a human-readable messages
     * @param sandbox_list_named $sbx_lst the list of the object to compare with
     * @param msg_id $msg_missing the message id for a missing sandbox object
     * @param msg_id $msg_id_missing the message id for a missing sandbox object id
     * @param msg_id $msg_additional the message id for an additional sandbox object
     * @param msg_id $msg_id_additional the message id for an additional sandbox object id
     * @return user_message
     */
    function diff_msg(
        sandbox_list_named $sbx_lst,
        msg_id             $msg_missing = msg_id::TRIPLE_MISSING,
        msg_id             $msg_id_missing = msg_id::TRIPLE_ID_MISSING,
        msg_id             $msg_additional = msg_id::TRIPLE_ADDITIONAL,
        msg_id             $msg_id_additional = msg_id::TRIPLE_ID_ADDITIONAL
    ): user_message
    {
        return parent::diff_msg($sbx_lst,
            msg_id::TRIPLE_MISSING,
            msg_id::TRIPLE_ID_MISSING,
            msg_id::TRIPLE_ADDITIONAL,
            msg_id::TRIPLE_ID_ADDITIONAL);
    }


    /*
     * sort
     */

    /**
     * sort this triple list in place so that the triple with the highest impact is first
     * the impact is the system calculated relevance e.g. the market capitalisation of a stock
     * triples with the same impact are sorted by the database id for a stable order
     * @return void
     */
    function sort_by_impact(): void
    {
        $lst = $this->lst();
        usort($lst, fn(triple $a, triple $b)
            => (($b->get_impact() ?? 0) <=> ($a->get_impact() ?? 0)) ?: $a->id() <=> $b->id());
        $this->set_lst($lst);
    }


    /*
     * convert
     */

    /**
     * convert this triple list object into a phrase list object
     * @return phrase_list with all triples of this list as a phrase
     */
    function phrase_list(): phrase_list
    {
        $phr_lst = new phrase_list($this->get_user());
        foreach ($this->lst() as $lnk) {
            $phr_lst->add($lnk->phrase());
        }
        return $phr_lst;
    }

    /**
     * convert this triple list object into a phrase list object
     * and use the name as the unique key instead of the database id
     * used for the data_object based import
     * @param user_message $msg to report a triple name that is in the list twice
     * @return phrase_list with all triples of this list as a phrase
     */
    function phrase_lst_of_names(user_message $msg): phrase_list
    {
        $phr_lst = new phrase_list($this->get_user());
        foreach ($this->lst() as $lnk) {
            if ($lnk::class == phrase::class) {
                log_err('unexpected phrase instead of triple in triple list');
                $phr_lst->add_by_key($lnk);
            } else {
                $phr_lst->add_by_name_direct($lnk->phrase(), $msg);
            }
        }
        return $phr_lst;
    }

    /**
     * get the triples that does not yet have a database id, but have a name
     * including the linked triples
     * @param user_message $msg to report a triple name that is in the list twice
     * @param import|null $imp the import to show the throttled progress of a long import, null for none
     * @param string $lvl_txt the level of the triple save for the progress e.g. "level 0: "
     * @return triple_list with all triples potentially missing in the database
     */
    function triples_to_add_to_db(user_message $msg, ?import $imp = null, string $lvl_txt = ''): triple_list
    {
        $trp_lst = new triple_list($this->get_user());
        $nbr = 0;
        foreach ($this->lst() as $trp) {
            // the throttled progress shows if the selection slows down with the size of the selected list
            $nbr++;
            $imp?->step_note($lvl_txt . 'select the triples to add, done ' . $nbr
                . ' with ' . $trp_lst->count() . ' selected of', triple::class, $this->count());
            if ($trp->no_id_but_name()) {
                $trp_lst->add_by_name_direct($trp, $msg);
            }
            $from = $trp->get_from();
            if ($from->is_triple()) {
                if ($from->no_id_but_name()) {
                    $trp_lst->add_by_name_direct($from, $msg);
                }
            }
            $to = $trp->get_to();
            if ($to->is_triple()) {
                if ($to->no_id_but_name()) {
                    $trp_lst->add_by_name_direct($to, $msg);
                }
            }
        }
        return $trp_lst;
    }


    /*
     * parts
     */

    /**
     * get a list of the phrase parts
     * @return phrase_list with all triples of this list as a phrase
     */
    function phrase_parts(): phrase_list
    {
        $phr_lst = new phrase_list($this->get_user());
        foreach ($this->lst() as $lnk) {
            $phr_lst->add($lnk->get_from());
            $phr_lst->add($lnk->get_to());
        }
        return $phr_lst;
    }

    /**
     * @param user_message $msg to report a triple that is in the list twice
     * @return triple_list with all phrases that does not yet have a database id
     */
    function missing_ids(user_message $msg): triple_list
    {
        $trp_lst = new triple_list($this->get_user());
        foreach ($this->lst() as $trp) {
            if ($trp->id() == 0) {
                $trp_lst->add_by_name_direct($trp, $msg);
            }
        }
        return $trp_lst;
    }

    /**
     * find a triple in the list that links the same from/verb/to as the given triple but carries
     * a different name; used by the import to reject an ambiguous duplicate link key within a file
     * (see docs/llm/json_structure.md - a from/verb/to key must be unique within an import)
     * @param triple $trp the just mapped triple whose from/verb/to link is checked
     * @return triple|null the already added triple with the same link but a different name, or null
     */
    function get_link_conflict(triple $trp): ?triple
    {
        // only the triples added since the last call, because all keys at each call make a long import slow
        foreach (array_slice($this->lst(), $this->link_count) as $chk) {
            $this->link_lst[$chk->link_key()][] = $chk;
        }
        $this->link_count = $this->count();

        $result = null;
        $key = $trp->link_key();
        if ($key != '') {
            foreach ($this->link_lst[$key] ?? [] as $chk) {
                if ($result == null and $chk->name() != $trp->name()) {
                    $result = $chk;
                }
            }
        }
        return $result;
    }

    /**
     * rename each triple in the list that re-declares an existing from/verb/to link under a new
     * name by updating the original database triple; without this an import that reuses a link
     * with a different name would drop a duplicate-link insert and keep the old name
     * (see docs/llm/json_structure.md - a from/verb/to key is unique within the graph)
     * the id of a renamed triple is set from the original so it is excluded from the insert step
     * @param user_message $msg to collect the messages of the triggered rename
     * @param triple_list $db_lst filled with the found database triples, because a triple with an id is not loaded again, but the other fields of the import e.g. the description must still be updated
     * @param import|null $imp the import to show the throttled progress of a long import, null for none
     * @param string $lvl_txt the level of the triple save for the progress e.g. "level 0: ", empty before the levels
     * @param triple_list|null $nam_lst the database triples with the names of this list, which need no read by the link
     * @return void
     */
    function rename_link_conflicts(
        user_message $msg,
        triple_list  $db_lst,
        ?import      $imp = null,
        string       $lvl_txt = '',
        ?triple_list $nam_lst = null
    ): void
    {
        $nbr = 0;
        foreach ($this->lst() as $trp) {
            // the throttled progress shows if the one load per triple or the add to the found list is slow
            $nbr++;
            $imp?->step_note($lvl_txt . 'rename the link conflicts, done ' . $nbr
                . ' with ' . $db_lst->count() . ' found of', triple::class, $this->count());
            if ($trp->id() == 0 and $trp->from_id() != 0 and $trp->to_id() != 0) {
                $db_trp = $nam_lst?->get_by_name($trp->name(true), $msg, true);
                // a row with another name or link is searched by the link e.g. to rename it
                if ($db_trp == null
                    or $db_trp->name() != $trp->name()
                    or $db_trp->from_id() != $trp->from_id()
                    or $db_trp->predicate_id() != $trp->predicate_id()
                    or $db_trp->to_id() != $trp->to_id()) {
                    $db_trp = new triple($this->get_user());
                    $db_trp->load_by_link_id( $trp->from_id(), $msg, $trp->predicate_id(), $trp->to_id() );
                }
                if ($db_trp->id() > 0) {
                    if ($db_trp->name() != $trp->name()) {
                        $db_trp->set_name($trp->name());
                        $db_trp->save($msg);
                    }
                    // also with the same name, because then a load by name has missed the row and an insert would fail
                    $trp->id = $db_trp->id();
                    $db_lst->add($db_trp);
                }
            }
        }
    }


    /*
     * save
     */

    /**
     * add or update all triples to the database
     * starting with the $cache that contains the words
     * add the triples that does not yet have a database id
     *
     * @param user_message $msg the message object that is enriched in case something went wrong to show the user the problem and the suggested solutions
     * @param import $imp the import object with the filename and the estimated time of arrival
     * @param phrase_list $cache the cached phrases that does not need to be loaded from the db again
     * @return bool true if everything has been fine
     */
    function save_with_cache(user_message $msg, import $imp, phrase_list $cache): bool
    {
        global $cfg;

        $load_per_sec = $cfg->get_by([words::TRIPLES, words::LOAD, triples::OBJECTS_PER_SECOND, triples::EXPECTED_TIME, words::IMPORT], def::FALLBACK_IMPORT_PER_SEC);
        $save_per_sec = $cfg->get_by([words::TRIPLES, words::STORE, triples::OBJECTS_PER_SECOND, triples::EXPECTED_TIME, words::IMPORT], def::FALLBACK_IMPORT_PER_SEC);
        $upd_per_sec = $cfg->get_by([words::TRIPLES, words::UPDATE, triples::OBJECTS_PER_SECOND, triples::EXPECTED_TIME, words::IMPORT], def::FALLBACK_IMPORT_PER_SEC);
        $del_per_sec = $cfg->get_by([words::TRIPLES, words::DELETE, triples::OBJECTS_PER_SECOND, triples::EXPECTED_TIME, words::IMPORT], def::FALLBACK_IMPORT_PER_SEC);
        $max_trp_levels = $cfg->get_by([words::TRIPLES, triples::MAX_LEVELS], def::FALLBACK_RECURSIVE_MAX);

        if ($this->is_empty()) {
            log_info('no triples to save');
        } else {

            // rename any triple that re-declares an existing from/verb/to link under a different
            // name so the original triple is updated instead of dropping a duplicate-link insert
            // (see docs/llm/json_structure.md - a from/verb/to key is unique within the graph)
            // the notes of the work between the load and save steps are throttled like the
            // progress, so that a long import shows where it is without filling the log
            $db_lst_all = new triple_list($this->get_user());
            $imp->step_note('fill the ids from the cache of', triple::class, $this->count());
            $this->fill_by_name($cache, $msg, true, false);
            $imp->step_note('rename the link conflicts of', triple::class, $this->count());
            // one read by name instead of one read by link per triple, e.g. if a file is imported again
            $nam_lst = new triple_list($this->get_user());
            $nam_lst->load_by_names($this->missing_ids($msg)->names(true), $msg, true);
            $this->rename_link_conflicts($msg, $db_lst_all, $imp, '', $nam_lst);

            // repeat filling the database id to the triple list
            // and adding missing triples to the database
            // until it is clear that a triple is missing
            $trp_added = true;
            $level = 0;
            $add_lst = new triple_list($this->get_user());

            // only for the case that there is no try create the message lists once that are recreated on each try
            $msg_load = new user_message($msg->usr);
            $msg_chk = new user_message($msg->usr);
            $msg_ins = new user_message($msg->usr);
            $msg_reload = new user_message($msg->usr);

            while ($trp_added and $level < $max_trp_levels) {

                // recreate a new user message object for each try
                // to get only the user messages of the last try
                // to get only the remaining messages
                $msg_load = new user_message($msg->usr);
                $msg_chk = new user_message($msg->usr);
                $msg_ins = new user_message($msg->usr);
                $msg_reload = new user_message($msg->usr);

                $trp_added = false;
                $msg_ins->unset_added_depending();

                // collect all triples with names that does not yet have a database id and needs to be added
                $lvl_txt = 'level ' . $level . ': ';
                $imp->step_note($lvl_txt . 'select the triples to add of', triple::class, $this->count());
                $chk_lst = $this->triples_to_add_to_db($msg_chk, $imp, $lvl_txt);

                // add the database id to the triple list of words and triples used until now
                $imp->step_note($lvl_txt . 'fill the ids from the cache of', triple::class, $chk_lst->count());
                $chk_lst->fill_by_name($cache, $msg_chk, true, false);

                // get the triples that needs to be added
                // TODO Prio 2 check if other list save function are using the cache instead of this here
                $imp->step_note($lvl_txt . 'find the missing ids of', triple::class, $chk_lst->count());
                $load_lst = $chk_lst->missing_ids($msg_chk);

                // load the triples by name from the database that does not yet have a database id
                $step_time = $load_lst->count() / $load_per_sec;
                $imp->step_start(msg_id::LOAD, triple::class, $load_lst->count(), $step_time);
                $db_lst = new triple_list($this->get_user());
                // force to load all names including the triples excluded by the user to potential include the triples due to the import
                // TODO Prio 2 add load_all = true also to the other objects
                $db_lst->load_by_names( $load_lst->names(true), $msg_load, true );
                $imp->step_end($load_lst->count(), $load_per_sec);

                // fill up the cache to prevent loading the same triple again in the next level
                // TODO Prio 2 increase speed!
                $imp->step_note($lvl_txt . 'add the loaded to the cache of', triple::class, $cache->count());
                $cache = $cache->merge($db_lst->phrase_list());

                // fill up the overall db list with db value for later detection of the triples that needs to be updated
                $db_lst_all->merge($db_lst);

                // fill up the loaded list with db value to select only the triples that really needs to be inserted
                $imp->step_note($lvl_txt . 'fill the loaded ids of', triple::class, $load_lst->count());
                $load_lst->fill_by_name($db_lst, $msg_chk, true, false);

                // only a new triple gets the not set verb, because a triple that the import only names
                // keeps the verb of the database row and another verb would be refused as a link change
                $chk_lst->fill_missing_verbs();

                // select the triples that are ready to be added to the database
                // pass the buffer (merged into $msg below) and file name so a triple that cannot be
                // added surfaces to the user instead of being dropped, like formula_list::save_with_cache
                $imp->step_note($lvl_txt . 'select the ready of', triple::class, $load_lst->count());
                $load_lst = $load_lst->get_ready($msg_chk, $imp->file_name);

                // get the triples that still needs to be added
                // TODO Prio 2 check if other list save function are using the cache instead of this here
                $new_lst = $load_lst->missing_ids($msg_chk);

                // the from side of a triple can be a triple whose id is known only since this level,
                // so a link that exists under another name is renamed here instead of a failing insert
                $imp->step_note($lvl_txt . 'rename the link conflicts of', triple::class, $new_lst->count());
                $new_lst->rename_link_conflicts($msg_ins, $db_lst_all, $imp, $lvl_txt);
                $add_lst = $new_lst->missing_ids($msg_chk);
                if ($add_lst->count() < $new_lst->count()) {
                    // the triples that use a renamed triple are ready for the next level
                    $trp_added = true;
                }

                // create any missing sql insert functions and insert the missing triples
                if (!$add_lst->is_empty()) {
                    $step_time = $add_lst->count() / $save_per_sec;
                    $imp->step_start(msg_id::SAVE, triple::class, $add_lst->count(), $step_time);
                    $add_lst->insert($cache, $msg_ins, $imp, triple::class);
                    if ($add_lst->count() > 0) {
                        $msg_ins->set_added_depending();
                        $trp_added = true;
                    }
                    $imp->step_end($add_lst->count(), $save_per_sec);
                }

                // reload the id of the triples added with the last run
                // TODO Prio 2 use the insert message instead to increase speed
                // use a fresh message here too so the reloaded triples keep their name (see above)
                $db_lst = new triple_list($this->get_user());
                if (!$new_lst->is_empty()) {
                    $imp->step_note($lvl_txt . 'reload the added', triple::class, $new_lst->count());
                    $db_lst->load_by_names( $new_lst->names(true), $msg_reload, true );
                }

                // fill up the cache to prevent loading the same triple again in the next level
                // TODO Prio 2 increase speed!
                $imp->step_note($lvl_txt . 'add the reloaded to the cache of', triple::class, $cache->count());
                $cache = $cache->merge($db_lst->phrase_list());

                // fill up the overall db list with db value for later detection of the triples that needs to be updated
                $db_lst_all->merge($db_lst);

                $imp->step_note($lvl_txt . 'filter the valid cache of', triple::class, $cache->count());
                $cache->filter_valid();

                $level++;
            }

            // add the user_messages to the last try
            $msg->merge($msg_load);
            $msg->merge($msg_chk);
            $msg->merge($msg_ins);
            $msg->merge($msg_reload);

            // create any missing sql update functions and update the triples
            $imp->step_note('update the changed of', triple::class, $db_lst_all->count());
            $this->update($db_lst_all, $msg, $imp, triple::class, $upd_per_sec);


            // fill up the main list with the words
            $imp->step_note('fill the final ids of', triple::class, $this->count());
            $this->fill_by_name($cache, $msg, true, false);
            // fill up the main list with the triples to check if anything is missing
            $this->fill_by_name($db_lst_all, $msg, true, false);

            // report missing triples
            $imp->step_note('report the missing of', triple::class, $this->count());
            $this->report_missing($msg);

            $imp->step_note('delete the unused of', triple::class, $db_lst_all->count());


            // create any missing sql delete functions and delete unused sandbox objects
            $this->delete($db_lst_all, $msg, $imp, triple::class, $del_per_sec);

            // the translations after the triples themselves, because they need the triple id
            $this->save_translations($msg);
        }

        return $msg->is_ok();
    }

    /**
     * add the ids and other variables from the given list and add missing words, triples, ...
     * select the related object by the name
     *
     * @param triple_list|sandbox_list_named $db_lst a list of sandbox objects that might have more vars set e.g. the db id
     * @param user_message $msg to report a triple of this list that is missing in the given list
     * @param bool $fill_all force to include also the excluded names e.g. for import
     * @param bool $report_missing if true it is expected that all triples are in the given $db_lst
     * @return bool true if every triple of this list could be filled
     */
    function fill_by_name(
        triple_list|sandbox_list_named $db_lst,
        user_message                   $msg,
        bool                           $fill_all = false,
        bool                           $report_missing = true
    ): bool
    {
        // loop over the objects of this list because it is expected to be smaller than tha cache list
        foreach ($this->lst() as $trp) {
            $this->fill_triple_by_name($db_lst, $trp, $msg, $fill_all, $report_missing);
            if ($trp->needs_from()) {
                $this->fill_triple_by_name($db_lst, $trp->get_from(), $msg, $fill_all, $report_missing);
            }
            $this->fill_triple_by_name($db_lst, $trp->get_to(), $msg, $fill_all, $report_missing);
        }
        return $msg->is_ok();
    }

    private function report_missing(user_message $msg): void
    {
        foreach ($this->lst() as $trp) {
            if (!$trp->excluded) {
                if ($trp->needs_from()) {
                    $phr = $trp->get_from();
                    if (!$phr->is_valid()) {
                        $msg->add(msg_id::IMPORT_PHRASE_NOT_FOUND, [
                            msg_id::VAR_NAME => $phr->name(),
                            msg_id::VAR_ID => $trp->dsp_id()
                        ]);
                    }
                }
                $phr = $trp->get_to();
                if (!$phr->is_valid()) {
                    $msg->add(msg_id::IMPORT_PHRASE_NOT_FOUND, [
                        msg_id::VAR_NAME => $phr->name(),
                        msg_id::VAR_ID => $trp->dsp_id()
                    ]);
                }
            }
        }
    }

    private function fill_triple_by_name(
        triple_list|sandbox_list_named $db_lst,
        triple|phrase                  $phr,
        user_message                   $msg,
        bool                           $fill_all = false,
        bool                           $report_missing = true
    ): void
    {
        $usr = $this->get_user();
        if ($phr->id() == 0 and $phr->name($fill_all) != '') {
            $db_obj = $db_lst->get_by_name($phr->name($fill_all), $msg, $fill_all);
            if ($db_obj != null) {
                $phr->fill($db_obj, $usr);
            } else {
                if ($report_missing and !$phr->is_excluded()) {
                    $lib = new library();
                    $msg->add(msg_id::ADDED_OBJECT_NOT_FOUND, [
                        msg_id::VAR_CLASS_NAME => $lib->class_to_name($phr::class),
                        msg_id::VAR_NAME => $phr->dsp_id()
                    ]);
                }
            }
        }
    }

    /**
     * take the from, verb and to of the database triple with the same name,
     * because e.g. a yaml key such as "system configuration" only names the triple
     * and its link is what the triple is (docs/llm/architecture.md)
     *
     * @param user_message $msg with the requesting user to report a load problem
     * @return void
     */
    function set_links_by_db_name(user_message $msg): void
    {
        $db_lst = new triple_list($this->get_user());
        $db_lst->load_by_names($this->names(), $msg, true);
        foreach ($this->lst() as $trp) {
            $db_trp = $db_lst->get_by_name($trp->name(), $msg, true);
            if ($db_trp != null) {
                $trp->set_fob($db_trp->fob());
                $trp->set_predicate_id($db_trp->predicate_id());
                $trp->set_tob($db_trp->tob());
            }
        }
    }

    function fill_missing_verbs(): user_message
    {
        global $sys;

        $msg = new user_message(); // the message built here IS the return value of this function, so the caller merges it
        foreach ($this->lst() as $phr) {
            if ($phr::class == triple::class) {
                // a verb that the import has created is saved before the triples (see data_object::save)
                $phr->fill_new_verb();
                // a triple with a database id has its verb in the database, which the update fill takes,
                // e.g. if only the name and the id are taken from the phrase cache
                if ($phr->get_verb() == null and $phr->id() == 0) {
                    $phr->set_verb($sys->verb(verbs::NOT_SET));
                    $msg->add(msg_id::TRIPLE_VERB_SET, [
                        msg_id::VAR_ID => $phr->dsp_id(),
                        msg_id::VAR_VALUE => verbs::NOT_SET
                    ]);
                }
            }
        }
        return $msg;
    }

    /**
     * get a list of triples that are ready to be added to the database
     * @return triple_list list of the triples that have an id or a name
     */
    function get_ready(user_message $msg, string $file_name = ''): triple_list
    {
        $trp_lst = new triple_list($this->get_user());
        foreach ($this->lst() as $trp) {
            $msg_chk = new user_message($msg->usr); // a per item buffer, because one triple that is not ready must not stop the list; it is merged into the request message at the end of the loop
            if ($trp->db_ready($msg_chk)) {
                $trp_lst->add_by_key($trp);
            } else {
                $msg->add(msg_id::IMPORT_TRIPLE_NOT_READY, [
                    msg_id::VAR_FILE_NAME => $file_name,
                    msg_id::VAR_TRIPLE_NAME => $trp->dsp_id(),
                ]);
            }
            $msg->merge($msg_chk);
        }
        return $trp_lst;
    }

}