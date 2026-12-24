<?php

/*

    model/sandbox/sandbox_list.php - a base object for a list of user sandbox objects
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

namespace Zukunft\ZukunftCom\main\php\cfg\sandbox;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;

include_once paths::MODEL_SANDBOX . 'sandbox_list.php';
include_once paths::MODEL_SANDBOX . 'sandbox_translation.php';
include_once paths::MODEL_CONST . 'def.php';
include_once paths::DB . 'sql_creator.php';
include_once paths::DB . 'sql_db.php';
include_once paths::DB . 'sql_par.php';
include_once paths::DB . 'sql_par_list.php';
include_once paths::DB . 'sql_par_type.php';
include_once paths::DB . 'sql_type.php';
include_once paths::DB . 'sql_type_list.php';
//include_once paths::MODEL_COMPONENT . 'component.php';
//include_once paths::MODEL_COMPONENT . 'component_list.php';
//include_once paths::MODEL_GROUP . 'group.php';
//include_once paths::MODEL_HELPER . 'data_object.php';
//include_once paths::MODEL_HELPER . 'db_object_seq_id.php';
//include_once paths::MODEL_IMPORT . 'import.php';
//include_once paths::MODEL_PHRASE . 'phrase.php';
//include_once paths::MODEL_PHRASE . 'phrase_list.php';
//include_once paths::MODEL_PHRASE . 'term.php';
//include_once paths::MODEL_PHRASE . 'term_list.php';
//include_once paths::MODEL_REF . 'source_list.php';
//include_once paths::MODEL_WORD . 'triple_list.php';
//include_once paths::MODEL_USER . 'user.php';
//include_once paths::MODEL_USER . 'user_message.php';
//include_once paths::MODEL_VIEW . 'view.php';
//include_once paths::MODEL_VIEW . 'view_list.php';
//include_once paths::MODEL_WORD . 'triple.php';
//include_once paths::MODEL_WORD . 'word.php';
//include_once paths::MODEL_WORD . 'word_list.php';
include_once paths::SHARED_CONST . 'triples.php';
include_once paths::SHARED_CONST . 'words.php';
include_once paths::SHARED_ENUM . 'messages.php';
include_once paths::SHARED_ENUM . 'value_types.php';
include_once paths::SHARED_HELPER . 'CombineObject.php';
include_once paths::SHARED_HELPER . 'IdObject.php';
include_once paths::SHARED_HELPER . 'Message.php';
include_once paths::SHARED_HELPER . 'TextIdObject.php';
include_once paths::SHARED . 'library.php';
include_once paths::SHARED_CONST_FIELDS . 'fields.php';

use Zukunft\ZukunftCom\main\php\cfg\component\component;
use Zukunft\ZukunftCom\main\php\cfg\component\component_list;
use Zukunft\ZukunftCom\main\php\cfg\const\def;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par_list;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type_list;
use Zukunft\ZukunftCom\main\php\cfg\group\group;
use Zukunft\ZukunftCom\main\php\cfg\helper\data_object;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_object_seq_id;
use Zukunft\ZukunftCom\main\php\cfg\import\import;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\cfg\phrase\term;
use Zukunft\ZukunftCom\main\php\cfg\phrase\term_list;
use Zukunft\ZukunftCom\main\php\cfg\ref\source_list;
use Zukunft\ZukunftCom\main\php\cfg\view\view;
use Zukunft\ZukunftCom\main\php\cfg\view\view_list;
use Zukunft\ZukunftCom\main\php\cfg\word\triple_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\word\triple;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\cfg\word\word_list;
use Zukunft\ZukunftCom\main\php\shared\const\triples;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\enum\value_types;
use Zukunft\ZukunftCom\main\php\shared\helper\CombineObject;
use Zukunft\ZukunftCom\main\php\shared\helper\IdObject;
use Zukunft\ZukunftCom\main\php\shared\helper\Message;
use Zukunft\ZukunftCom\main\php\shared\helper\TextIdObject;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;

class sandbox_list_named extends sandbox_list
{

    // memory vs speed optimize vars for faster finding the list position by the object name
    private array $name_pos_lst;
    private bool $lst_name_dirty;
    private array $name_pos_lst_all;
    private bool $lst_name_dirty_all;
    // the objects by their names before the names have been set in the language of the request (keep_default_names)
    private array $dft_name_lst = [];

    /*
     * construct and map
     */

    /**
     * @param array $lst object array that could be set with the construction
     * the parent constructor is called after the reset of lst_name_dirty to enable setting by adding the list
     */
    function __construct(user $usr, array $lst = [])
    {
        $this->name_pos_lst = [];
        $this->name_pos_lst_all = [];
        $this->set_hash_dirty();

        parent::__construct($usr, $lst);
    }


    /*
     * set and get
     */

    /**
     * to be called after the lists have been updated
     * but the index list have not yet been updated
     */
    protected function set_hash_dirty(): void
    {
        parent::set_hash_dirty();
        $this->lst_name_dirty = true;
        $this->lst_name_dirty_all = true;
    }

    function set_name_pos_list(array $lst): void
    {
        $this->name_pos_lst = $lst;
        $this->lst_name_dirty = false;
    }

    /**
     * @return true if the name hash table is updated
     */
    protected function is_name_list_dirty(): bool
    {
        return $this->lst_name_dirty;
    }

    /**
     * @return true if the name hash table including the excluded is updated
     */
    protected function is_all_name_list_dirty(): bool
    {
        return $this->lst_name_dirty_all;
    }

    /**
     * @returns array with all unique names of this list with the keys within this list
     */
    function name_pos_lst(): array
    {
        $result = array();
        if ($this->is_name_list_dirty()) {
            $result = $this->name_index(fn(object $obj) => $this->name_index_keys($obj));
            $this->set_name_pos_list($result);
        } else {
            $result = $this->name_pos_lst;
        }
        return $result;
    }

    /**
     * @param callable $names_of gives the names by which one entry is found e.g. ["Zurich"]
     * @return array the keys within this list by the names of the entries
     */
    private function name_index(callable $names_of): array
    {
        $result = [];
        // the names that an object has got by the language of the request, which win over the same default name
        // of another object like the load by name in a language (sql_creator::where_language)
        $lan_names = [];
        foreach ($this->lst() as $key => $obj) {
            foreach ($names_of($obj) as $name) {
                $is_lan_name = $this->is_name_of_language($name, $obj);
                if ($is_lan_name or !array_key_exists($name ?? '', $lan_names)) {
                    $result[$name] = $key;
                }
                if ($is_lan_name) {
                    $lan_names[$name] = true;
                }
            }
        }
        return $result;
    }

    /**
     * the names by which an entry is found in the name hash table, used by the rebuild of the
     * table and by the add of one entry, so that both give the same table
     * overwritten e.g. by the phrase list, which finds a word also by its plural
     *
     * @param object $obj an entry of this list e.g. a word
     * @return array the names of the entry e.g. ["Zurich"]
     */
    protected function name_index_keys(object $obj): array
    {
        return [$obj->name()];
    }

    /**
     * keep the objects of this list by their names, which are the names of the default language, before the names
     * are set in the language of the request e.g. by term_list::translate, so that get_by_name finds an object
     * also by its default name, but only if no object has the name in the language
     * (docs/llm/dev-log/2026-12-09_language_L4e.md, follow-up 2)
     * only the first call keeps the names, because a later call would keep names of the language
     */
    protected function keep_default_names(): void
    {
        if ($this->dft_name_lst == []) {
            foreach ($this->lst() as $obj) {
                foreach ($this->name_index_keys($obj) as $name) {
                    if (($name ?? '') != '') {
                        $this->dft_name_lst[$name] ??= $obj;
                    }
                }
            }
        }
    }

    /**
     * @param string|null $name one name of the object e.g. "von"
     * @param object $obj an object of this list e.g. the term of the verb "of"
     * @return bool true if the object has got the name by the language of the request,
     *              false if the name is its default name or the names of this list have not been set in a language
     */
    private function is_name_of_language(?string $name, object $obj): bool
    {
        $result = false;
        if ($this->dft_name_lst != [] and ($name ?? '') != '') {
            // an excluded object shows no name, so its default name has not been kept (keep_default_names)
            $is_shown = ($obj->name() ?? '') != '';
            $result = ($is_shown and ($this->dft_name_lst[$name] ?? null) !== $obj);
        }
        return $result;
    }

    /**
     * @param string $name the default name of an object e.g. "of" in a list named in German
     * @return word|phrase|term|CombineObject|IdObject|TextIdObject|null the object of this list that had the name
     *         before the names have been set in the language of the request or null
     */
    private function get_by_default_name(string $name): word|phrase|term|CombineObject|IdObject|TextIdObject|null
    {
        $obj = $this->dft_name_lst[$name] ?? null;
        if ($obj !== null and !in_array($obj, $this->lst(), true)) {
            // e.g. the object has been removed from the list after its name has been set in the language
            $obj = null;
        }
        return $obj;
    }

    /**
     * like name_pos_lst but include also the excluded names e.g. for import
     * @returns array with all unique names of this list with the keys within this list
     */
    function name_pos_lst_all(): array
    {
        $result = array();
        if ($this->is_all_name_list_dirty()) {
            $result = $this->name_index(fn(object $obj) => [$obj->name(true)]);
            $this->name_pos_lst_all = $result;
            $this->lst_name_dirty_all = false;
        } else {
            $result = $this->name_pos_lst_all;
        }
        return $result;
    }


    /*
     * load
     */

    /**
     * load a list by the names
     * @param array $names a named object used for selection e.g. a word type
     * @param bool $load_all force to include also the excluded triples e.g. for admins
     * @return bool true if at least one found
     */
    function load_by_names(array $names, user_message $msg, bool $load_all = false): bool
    {
        global $db_con;
        if (count($names) > 0) {
            $sc = $db_con->sql_creator();
            $qp = $this->load_sql_by_names($sc, $names);
            return $this->load($qp, $msg, $load_all);
        } else {
            return false;
        }
    }

    /**
     * load a list by the code_id
     * @param array $code_id_lst a named object used for selection e.g. a word type
     * @param bool $load_all force to include also the excluded triples e.g. for admins
     * @return bool true if at least one found
     */
    function load_by_code_ids(array $code_id_lst, user_message $msg, bool $load_all = false): bool
    {
        global $db_con;
        if (count($code_id_lst) > 0) {
            $sc = $db_con->sql_creator();
            $qp = $this->load_sql_by_code_id_list($sc, $code_id_lst);
            return $this->load($qp, $msg, $load_all);
        } else {
            return false;
        }
    }

    /**
     * set the SQL query parameters to load a list by the names
     * @param sql_creator $sc with the target db_type set
     * @param array $names a list of strings with the names
     * @param string $fld the name of the name field
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_by_names(
        sql_creator $sc,
        array       $names,
        string      $fld = ''
    ): sql_par
    {
        $qp = $this->load_sql($sc, 'names');
        if (count($names) > 0) {
            // a statement in a language searches the names in the language first like the load of one object by
            // name, the default language only the standard names, e.g. for the import that compares these names
            $spt = sql_par_type::TEXT_LIST;
            if ($sc->reads_language()) {
                $spt = sql_par_type::TEXT_USR_LIST;
            }
            $sc->add_where($fld, $names, $spt);
            $qp->sql = $sc->sql();
        } else {
            $qp->name = '';
        }
        $qp->par = $sc->get_par();
        return $qp;
    }

    /**
     * set the SQL query parameters to load a list by a list of code id
     * @param sql_creator $sc with the target db_type set
     * @param array $code_id_lst a list of strings with the names
     * @param string $fld the name of the name field
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_by_code_id_list(
        sql_creator $sc,
        array       $code_id_lst,
        string      $fld = fields::FLD_CODE_ID
    ): sql_par
    {
        $qp = $this->load_sql($sc, 'code_ids');
        if (count($code_id_lst) > 0) {
            $sc->add_where($fld, $code_id_lst, sql_par_type::TEXT_LIST);
            $qp->sql = $sc->sql();
        } else {
            $qp->name = '';
        }
        $qp->par = $sc->get_par();
        return $qp;
    }

    /**
     * create the common part of an SQL statement to retrieve a list from the database
     * expected to be overwritten by the child objects to set the specific vars
     *
     * @param sql_creator $sc with the target db_type set
     * @param string $query_name the name of the query use to prepare and call the query
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    protected function load_sql(sql_creator $sc, string $query_name): sql_par
    {
        $qp = new sql_par($this::class);
        $qp->name .= $query_name;

        $sc->set_name($qp->name);

        return $qp;
    }


    /*
     * im- and export
     */

    /**
     * import a list of views from a JSON array object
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
        return $msg->is_ok();
    }


    /*
     * info
     */

    /**
     * reports the difference to the given word list as a human-readable messages
     * @param sandbox_list_named $sbx_lst the list of the object to compare with
     * @param msg_id $msg_missing the message id for a missing sandbox object
     * @param msg_id $msg_id_missing the message id for a missing sandbox object id
     * @param msg_id $msg_additional the message id for an additional sandbox object
     * @param msg_id $msg_id_additional the message id for an additional sandbox object id
     * @return user_message
     */
    function diff_msg(
        sandbox_list_named $sbx_lst,
        msg_id             $msg_missing = msg_id::WORD_MISSING,
        msg_id             $msg_id_missing = msg_id::WORD_ID_MISSING,
        msg_id             $msg_additional = msg_id::WORD_ADDITIONAL,
        msg_id             $msg_id_additional = msg_id::WORD_ID_ADDITIONAL
    ): user_message
    {
        $msg = new user_message(); // the message IS the return value, so the caller merges it
        foreach ($this->lst() as $sbx) {
            $sbx_to_chk = $sbx_lst->get($sbx->id());
            if ($sbx_to_chk == null) {
                $sbx_to_chk = $sbx_lst->get_by_name($sbx->name(), $msg);
                if ($sbx_to_chk == null) {
                    $vars = [msg_id::VAR_NAME => $sbx->dsp_id()];
                    $msg->add($msg_missing, $vars);
                } else {
                    $vars = [msg_id::VAR_ID => $sbx->dsp_id()];
                    $msg->add($msg_id_missing, $vars);
                }
            }
            if ($sbx_to_chk != null) {
                $msg->merge($sbx->diff_msg($sbx_to_chk));
            }
        }
        foreach ($sbx_lst->lst() as $sbx) {
            $sbx_to_chk = $this->get($sbx->id());
            if ($sbx_to_chk == null) {
                $sbx_to_chk = $sbx_lst->get_by_name($sbx->name(), $msg);
                if ($sbx_to_chk == null) {
                    $vars = [msg_id::VAR_NAME => $sbx->dsp_id()];
                    $msg->add($msg_additional, $vars);
                } else {
                    $vars = [msg_id::VAR_ID => $sbx->$sbx->dsp_id()];
                    $msg->add($msg_id_additional, $vars);
                }
            }
        }
        return $msg;
    }

    /**
     * the objects of this list that can be added to the database, the others are reported
     *
     * the last check before the sql is created: an object that is not db ready would be
     * inserted with the id 0 of the linked object, and the database rejects the second object
     * with a zero key with a duplicate key error that names only the ids, so the reason is
     * reported here while the name of the object is still known
     *
     * @param user_message $msg to report the object that cannot be added and why
     * @param string $class the class of the objects e.g. to name it in the message
     * @return sandbox_list_named the objects that can be added to the database
     */
    private function db_ready_only(user_message $msg, string $class): sandbox_list_named
    {
        $lib = new library();
        $lst = clone $this;
        $lst->reset();
        foreach ($this->lst() as $sbx) {
            // a per object buffer, because db_ready returns the state of the given message,
            // so one object that is not ready must not exclude every object after it
            $rdy_msg = new user_message($msg->usr); // the verdict of this object
            if ($sbx->db_ready($rdy_msg)) {
                $lst->add_by_name_direct($sbx, $msg);
            } else {
                $msg->add(msg_id::DB_INSERT_NOT_READY, [
                    msg_id::VAR_CLASS_NAME => $lib->class_to_name($class),
                    msg_id::VAR_NAME => $sbx->dsp_id(),
                ]);
                $msg->merge($rdy_msg);
            }
        }
        return $lst;
    }

    /**
     * get the words, formulas, components that needs to be saved to the database
     * TODO Prio 2 review overwrites and e.g. check word list usage
     * @param user_message $msg to report an object that is in the list twice
     * @return sandbox_list_named with all named sandbox object that does not yet have a database id
     */
    function missing_ids(user_message $msg): sandbox_list_named
    {
        $lst = clone $this;
        $lst->reset();
        foreach ($this->lst() as $sbx) {
            if ($sbx->id() == 0) {
                $lst->add_by_name_direct($sbx, $msg);
            }
        }
        return $lst;
    }


    /*
     * modify
     */

    /**
     * add one named object e.g. a word to the list, but only if it is not yet part of the list
     * @param sandbox_named|triple|phrase|term|null $to_add the named object e.g. a word object that should be added
     * @param bool $allow_duplicates true if the list can contain the same entry twice e.g. for the components
     * @param Message $msg to report which entry is double
     * @returns bool true if the object has been added, false e.g. if it is already in the list
     */
    function add(
        sandbox_named|triple|phrase|term|null $to_add,
        bool                                  $allow_duplicates = false,
        Message                               $msg = new Message()
    ): bool
    {
        // second line of defence
        // TODO Prio 2 review
        if ($this::class == triple_list::class and $to_add::class != triple::class) {
            log_err('trying to add a none triple to a triple list');
        }
        if ($this::class == view_list::class and $to_add::class != view::class) {
            log_err('trying to add a none view to a view list');
        }
        if ($this::class == component_list::class and $to_add::class != component::class) {
            log_err('trying to add a none component to a component list');
        }

        $added = false;
        if ($to_add != null) {
            if ($this->is_empty()) {
                $added = $this->add_obj($to_add, $allow_duplicates, $msg);
            } else {
                if (!array_key_exists($to_add->id(), $this->id_pos_lst())) {
                    if ($to_add->id() != 0) {
                        $added = $this->add_obj($to_add, $allow_duplicates, $msg);
                    }
                } else {
                    log_debug($to_add->dsp_id() . ' not added, because it is already in the list');
                }
            }
        }
        return $added;
    }

    /**
     * add a named object to the list that does not yet have an id but has a name
     * @param sandbox_named|triple|phrase|term|group|db_object_seq_id|TextIdObject|null $to_add the named user sandbox object that should be added
     * @param bool $allow_duplicates true if the list can contain the same entry twice e.g. for the components
     * @param Message $msg to report why an object has not been added e.g. a mandatory value is missing
     * @returns bool true if the object has been added
     */
    function add_by_key(
        sandbox_named|triple|phrase|term|group|db_object_seq_id|TextIdObject|null $to_add,
        bool                                                                      $allow_duplicates = false,
        Message                                                                   $msg = new Message()
    ): bool
    {
        $added = false;
        if ($to_add != null) {
            // if a sandbox object has a name, but not (yet) an id, add it nevertheless to the list
            $name = $to_add->name();
            if ($name != '') {
                // a hash lookup, and add_direct updates the hashes, so that the next add does not
                // rebuild them from all names (see add_by_name_direct)
                if (!isset($this->name_pos_lst()[$name]) or $allow_duplicates) {
                    // add only objects that have all mandatory values, judged by a local message,
                    // because can_be_ready returns the state of the given message, so a shared
                    // message with an earlier error would block an object that is fine
                    $rdy_msg = new user_message(); // the verdict of this object, merged on rejection
                    if ($to_add->can_be_ready($rdy_msg)) {
                        $this->add_direct($to_add);
                        $added = true;
                    } else {
                        $msg->merge($rdy_msg);
                    }
                } else {
                    // the parent and not the own add_obj, because an entry with the same name but
                    // another id is a different object that belongs in the list; only the name
                    // keyed entries above are deduplicated by the name
                    // TODO Prio 2 report a double that is dropped here without a message
                    $added = parent::add_obj($to_add, $allow_duplicates, $msg);
                }
            }
        }
        return $added;
    }

    /**
     * add a named object to the list that does not yet have an id but has a name
     * without checking if the object is db ready.
     * used e.g. for the triple import to update triple fields
     * without repeating the links in the import json message
     * a repeated name of an object without id is skipped without a message, because e.g. the import
     * adds the same from or to triple once for each triple that links to it (see triples_to_add_to_db)
     * @param sandbox_named|triple|phrase|term|null $obj_to_add the named user sandbox object that should be added
     * @param user_message $msg to report e.g. a repeated object with an id or an object of another user
     * @param bool $allow_duplicates true if the list can contain the same entry twice e.g. for the components
     * @returns bool true if the object has been added
     */
    function add_by_name_direct(
        sandbox_named|triple|phrase|term|null $obj_to_add,
        user_message                          $msg,
        bool                                  $allow_duplicates = false
    ): bool
    {
        $added = false;
        if ($obj_to_add != null) {
            // if a sandbox object has a name, but not (yet) an id, add it nevertheless to the list
            $name = $obj_to_add->name(true);
            if ($name != '') {
                // a hash lookup, and add_direct updates the hashes, so that the next add does not
                // rebuild them from all names, which made e.g. the triple selection of a large import
                // quadratic; the hash of all names, because its key is the name incl. the excluded
                if (!isset($this->name_pos_lst_all()[$name]) or $allow_duplicates) {
                    $this->add_direct($obj_to_add);
                    $added = true;
                } else {
                    $added = parent::add_obj($obj_to_add, $allow_duplicates, $msg);
                }
            }
        }
        return $added;
    }

    /**
     * add the object to the list without duplicate check
     * and add the id to the id hash
     *
     * @param IdObject|TextIdObject|CombineObject|value_types|sandbox_named|triple|phrase|term|null $obj_to_add
     * @return void
     */
    protected function add_direct(IdObject|TextIdObject|CombineObject|value_types|sandbox_named|triple|phrase|term|null $obj_to_add): void
    {
        parent::add_direct($obj_to_add);
        // the key of the appended entry and not the count, which is lower after an unset left a gap
        $pos = array_key_last($this->lst());
        if (!$this->is_name_list_dirty()) {
            foreach ($this->name_index_keys($obj_to_add) as $name) {
                $this->name_pos_lst[$name] = $pos;
            }
        }
        if (!$this->is_all_name_list_dirty()) {
            // TODO Prio 2 add handling of excluded named objects
            $this->name_pos_lst_all[$obj_to_add->name(true)] = $pos;
        }
    }

    /**
     * add the names and other variables from the given list and add missing words, triples, ...
     * select the related object by the id
     *
     * @param sandbox_list_named $lst_new a list of sandbox object e.g. that might have more vars set e.g. the name
     * @return user_message a warning in case of a conflict e.g. due to a missing change time
     */
    function fill_by_id(sandbox_list_named $lst_new): user_message
    {
        $usr = $this->get_user();
        $msg = new user_message(); // the message IS the return value, so the caller merges it
        foreach ($lst_new->lst() as $sbx_new) {
            if ($sbx_new->id() != 0 and $sbx_new->name() != '') {
                if ($this::class == term_list::class) {
                    $sbx_old = $this->get($sbx_new->term()->id());
                } else {
                    $sbx_old = $this->get($sbx_new->id());
                }
                if ($sbx_old != null) {
                    $sbx_old->fill($sbx_new, $usr);
                } else {
                    $this->add($sbx_new);
                }
            } else {
                $lib = new library();
                $msg->add(msg_id::FILL_OBJECT_ID_MISSING, [
                    msg_id::VAR_CLASS_NAME => $lib->class_to_name($sbx_new::class),
                    msg_id::VAR_NAME => $sbx_new->dsp_id()
                ]);
            }
        }
        return $msg;
    }

    /**
     * add the ids and other variables from the given list and add missing words, triples, ...
     * select the related object by the name
     *
     * @param sandbox_list_named $db_lst a list of sandbox objects that might have more vars set e.g. the db id
     * @param user_message $msg to report an object that can neither be filled nor identified
     * @param bool $fill_all force to include also the excluded names e.g. for import
     * @return bool true if every object of this list could be filled
     */
    function fill_by_name(
        sandbox_list_named $db_lst,
        user_message       $msg,
        bool               $fill_all = false
    ): bool
    {
        $usr = $this->get_user();

        // loop over the objects of this list because it is expected to be smaller than tha cache list
        foreach ($this->lst() as $obj_to_fill) {
            // an object that already has a database id needs no fill, so only an object without
            // an id is looked up and only one without a name too cannot be identified at all
            if ($obj_to_fill->id() == 0) {
                if ($obj_to_fill->name($fill_all) != '') {
                    $db_obj = $db_lst->get_by_name($obj_to_fill->name($fill_all), $msg, $fill_all);
                    if ($db_obj != null) {
                        $obj_to_fill->fill($db_obj, $usr);
                    }
                } else {
                    $lib = new library();
                    $msg->add(msg_id::USED_OBJECT_ID_AND_NAME_MISSING, [
                        msg_id::VAR_CLASS_NAME => $lib->class_to_name($obj_to_fill::class),
                        msg_id::VAR_PHRASE_NAME => $obj_to_fill->dsp_id(),
                        msg_id::VAR_NAME => $this->name()
                    ]);
                }
            }
        }
        return $msg->is_ok();
    }

    function add_id_by_name(array $id_lst, string $class): user_message
    {
        $msg = new user_message(); // the message IS the return value, so the caller merges it
        foreach ($id_lst as $name => $id) {
            if ($id != 0 and $name != '') {
                $sbx_old = $this->get_by_name($name, $msg);
                if ($sbx_old != null) {
                    $sbx_old->id = $id;
                } else {
                    $lib = new library();
                    $msg->add(msg_id::ADDED_OBJECT_NOT_FOUND, [
                        msg_id::VAR_CLASS_NAME => $lib->class_to_name($class),
                        msg_id::VAR_NAME => $name
                    ]);
                }
            } else {
                $lib = new library();
                $msg->add(msg_id::ADDED_OBJECT_ID_MISSING, [
                    msg_id::VAR_CLASS_NAME => $lib->class_to_name($class),
                    msg_id::VAR_NAME => $name
                ]);
            }
        }
        return $msg;
    }

    /**
     * add the named sandbox objects of the given list to this list but avoid duplicates
     * merge as a function, because the array_merge does not create an object
     * @param sandbox_list_named $lst_to_add with the terms to be added
     * @return sandbox_list_named with all terms of this list and the given list
     */
    function merge(sandbox_list_named $lst_to_add): sandbox_list_named
    {
        if (!$lst_to_add->is_empty()) {
            $is_in_language = ($lst_to_add->dft_name_lst != []);
            if ($is_in_language) {
                // the names of this list before the objects with a name in the language are added
                $this->keep_default_names();
            }
            foreach ($lst_to_add->lst() as $obj_to_add) {
                $this->add($obj_to_add);
            }
            if ($is_in_language) {
                // so that get_by_name finds also the added objects by their default name
                $this->dft_name_lst += $lst_to_add->dft_name_lst;
                $this->set_hash_dirty();
            }
        }
        return $this;
    }


    /*
     * search
     */

    /**
     * find an object from the loaded list by name using the hash
     * should be cast by the child function get_by_name
     *
     * @param string|null $name the unique name of the object that should be returned
     * @param bool $use_all force to include also the excluded names e.g. for import
     * @return word|phrase|term|CombineObject|IdObject|TextIdObject|null the found user sandbox object or null if no name is found
     */
    function get_by_name(
        string|null  $name,
        user_message $msg,
        bool         $use_all = false
    ): word|phrase|term|CombineObject|IdObject|TextIdObject|null
    {
        if ($name !== null) {
            if ($use_all) {
                $key_lst = $this->name_pos_lst_all();
            } else {
                $key_lst = $this->name_pos_lst();
            }
            $pos = null;
            if (key_exists($name, $key_lst)) {
                $pos = $key_lst[$name];
            }
            if ($pos !== null) {
                return $this->get_by_key($pos, $msg);
            } else {
                // the default name only if no object has the name in the language of the request
                return $this->get_by_default_name($name);
            }
        } else {
            return null;
        }
    }

    /**
     * filters a word list by names
     *
     * e.g. out of "2014", "2015", "2016", "2017"
     * with the filter "2016", "2017","2018"
     * the result is "2014", "2015"
     *
     * @param array $names with the words that should be removed
     * @returns sandbox_list_named with only the remaining words
     */
    function filter_by_name(array $names): sandbox_list_named
    {
        log_debug('->filter_by_name ' . $this->dsp_id());
        $result = clone $this;
        $result->reset();

        // check and adjust the parameters
        if (count($names) <= 0) {
            log_warning('Phrases to delete are missing.', 'word_list->filter');
        }

        foreach ($this->lst() as $wrd) {
            if (!in_array($wrd->name(), $names)) {
                $result->add_by_key($wrd);
            }
        }

        return $result;
    }

    /**
     * select a word list by names
     *
     * e.g. out of "2014", "2015", "2016", "2017"
     * with the filter "2016", "2017","2018"
     * the result is "2016", "2017"
     *
     * @param array $names with the words that should be removed
     * @param user_message $msg to report an object that is already in the selection
     * @returns sandbox_list_named with only the remaining words
     */
    function select_by_name(array $names, user_message $msg): sandbox_list_named
    {
        log_debug('->filter_by_name ' . $this->dsp_id());
        $result = clone $this;
        $result->reset();

        // check and adjust the parameters
        if (count($names) <= 0) {
            log_warning('Phrases to delete are missing.', 'word_list->filter');
        }

        foreach ($this->lst() as $wrd) {
            if (in_array($wrd->name(), $names)) {
                $result->add_by_key($wrd, false, $msg);
            }
        }

        return $result;
    }


    /*
     * modify
     */

    /**
     * add one object to the list of user sandbox objects, but only if it is not yet part of the list
     * @param IdObject|TextIdObject|CombineObject|db_object_seq_id|sandbox $obj_to_add the backend object that should be added
     * @param bool $allow_duplicates true if the list can contain the same entry twice e.g. for the components
     * @param user_message|Message $msg to report which entry is double or names nothing
     * @returns bool true if the object has been added to this list
     */
    function add_obj(
        IdObject|TextIdObject|CombineObject|db_object_seq_id|sandbox $obj_to_add,
        bool                                                         $allow_duplicates = false,
        user_message|Message                                         $msg = new Message()
    ): bool
    {
        $added = false;

        // add only object with the same user
        // TODO Prio 2 report a user mismatch to the user as add_user_check does; today it is only
        //      logged, because a not ok message here would change what this function returns
        $this->same_user($obj_to_add);

        // the db readiness is not checked here, because the list is also the place where an object
        // waits for its insert (docs/llm/architecture.md); only an object that names nothing at all
        // cannot be an entry of this list
        if ($obj_to_add->id() == 0 and $obj_to_add->name() == '') {
            $msg->add(msg_id::ID_AND_NAME_MISSING, []);
        } elseif (!$allow_duplicates and $this->has_key($obj_to_add)) {
            $msg->add(msg_id::LIST_DOUBLE_ENTRY, [
                msg_id::VAR_NAME => $obj_to_add->name(),
                msg_id::VAR_CLASS_NAME => library::class_to_name($obj_to_add::class)
            ]);
        } elseif ($obj_to_add->id() != 0) {
            // the parent adds by the id and reports its own findings e.g. a missing user
            $added = parent::add_obj($obj_to_add, $allow_duplicates, $msg);
        } else {
            $msg->merge($this->add_user_check($obj_to_add));
            parent::add_direct($obj_to_add);
            $added = true;
        }

        return $added;
    }

    /**
     * @param IdObject|TextIdObject|CombineObject|db_object_seq_id|sandbox $obj_to_add the object to check
     * @return bool true if this list has already an entry with the key of the given object,
     *              which is the id if the object has one and the name otherwise
     */
    private function has_key(
        IdObject|TextIdObject|CombineObject|db_object_seq_id|sandbox $obj_to_add
    ): bool
    {
        if ($obj_to_add->id() != 0) {
            $result = array_key_exists($obj_to_add->id(), $this->id_pos_lst());
        } else {
            $result = in_array($obj_to_add->name(), $this->names());
        }
        return $result;
    }

    /**
     * sort this list by name
     * @return void
     */
    function sort_by_name(): void
    {
        $result = [];
        $pos_lst = $this->names();
        natcasesort($pos_lst);
        foreach ($pos_lst as $key => $value) {
            $result[] = $this->lst()[$key];
        }
        $this->set_lst($result);
    }

    function name_id_list(): array
    {
        $result = array();
        foreach ($this->lst() as $obj) {
            $result[$obj->id()] = $obj->name();
        }
        return $result;
    }

    function code_id_list(): array
    {
        $result = array();
        foreach ($this->lst() as $obj) {
            $result[$obj->id()] = $obj->get_code_id();
        }
        return $result;
    }


    /*
     * select
     */

    /**
     * select the sandbox objects that needs to be updated in the database
     * @param sandbox_list_named $db_lst list of sandbox objects as loaded from the database
     * @param user_message $msg to report e.g. a denied protection reduction to the user
     * @return sandbox_list_named with the sandbox objects that needs to be updated
     */
    function update_list(sandbox_list_named $db_lst, user_message $msg): sandbox_list_named
    {
        $upd_lst = clone $this;
        $upd_lst->reset();
        foreach ($this->lst() as $sbx) {
            // TODO Prio 3 test if get_by_obj_id is faster
            $db_sbx = $db_lst->get_by_name($sbx->name(), $msg);
            if ($db_sbx != null) {
                // make sure that only an admin user reduces the protection level
                $sbx->check_protection_change($db_sbx, $msg);
                if ($sbx->needs_db_update($db_sbx, $msg)) {
                    $upd_lst->add($sbx);
                }
            }
        }
        return $upd_lst;
    }

    /**
     * select the sandbox objects that can be deleted from the database because they are not used
     * @param sandbox_list_named $db_lst list of sandbox objects as loaded from the database
     * @return sandbox_list_named with the sandbox objects that can be deleted
     */
    function delete_list(sandbox_list_named $db_lst, user_message $msg): sandbox_list_named
    {
        $del_lst = clone $this;
        $del_lst->reset();
        foreach ($this->lst() as $sbx) {
            // TODO Prio 3 test if get_by_obj_id is faster
            $db_sbx = $db_lst->get_by_name($sbx->name(true), $msg, true);
            if ($db_sbx != null) {
                // TODO Prio 2 review not_used so that e.g. words are "not_used" that have an owner but are not used for other object like values
                // if ($sbx->is_excluded() and $sbx->not_used()) {
                if ($sbx->is_excluded()) {
                    $del_lst->add($sbx);
                }
            }
        }
        return $del_lst;
    }


    /*
     * save
     */

    /**
     * store all named sandbox objects from this list in the database using grouped calls of predefined sql functions
     *
     * @param import $imp the import object with the estimate of the total save time
     * @param string $cfg_wrd the word related to the class to select the config values
     * @param string $class the class name of the list entries that should be saved e.g. word or formula
     * @param sandbox_list_named $db_lst
     * @param user_message $msg the problem description what has failed and a suggested solution
     * @return bool true if everything has been fine
     */
    function save_block_wise(
        import             $imp,
        string             $cfg_wrd,
        string             $class,
        sandbox_list_named $db_lst,
        user_message       $msg
    ): bool
    {
        global $cfg;

        $load_per_sec = $cfg->get_by([$cfg_wrd, words::LOAD, triples::OBJECTS_PER_SECOND, triples::EXPECTED_TIME, words::IMPORT], def::FALLBACK_IMPORT_PER_SEC);
        $upd_per_sec = $cfg->get_by([$cfg_wrd, words::UPDATE, triples::OBJECTS_PER_SECOND, triples::EXPECTED_TIME, words::IMPORT], def::FALLBACK_IMPORT_PER_SEC);
        $del_per_sec = $cfg->get_by([$cfg_wrd, words::DELETE, triples::OBJECTS_PER_SECOND, triples::EXPECTED_TIME, words::IMPORT], def::FALLBACK_IMPORT_PER_SEC);

        if ($this->is_empty()) {
            $msg->add_info_text('no ' . $cfg_wrd . ' to save');
        } else {
            // load the sandbox objects that are already in the database
            $step_time = $this->count() / $load_per_sec;
            $imp->step_start(msg_id::LOAD, $class, $this->count(), $step_time);
            $db_lst->load_by_names($this->names(), $msg);
            $imp->step_end($db_lst->count(), $load_per_sec);

            // create any missing sql functions and insert the missing sandbox objects
            if ($msg->is_ok()) {
                $this->insert($db_lst, $msg, $imp, $class);
            }
            // create any missing sql update functions and update the sandbox objects
            // TODO Prio 2 create a test that fields not included in the import message are not updated, but e.g. an empty description is updated
            // TODO Prio 2 create blocks of update function calls
            if ($msg->is_ok()) {
                $this->update($db_lst, $msg, $imp, $class, $upd_per_sec);
            }
            // create any missing sql delete functions and delete unused sandbox objects
            if ($msg->is_ok()) {
                $this->delete($db_lst, $msg, $imp, $class, $del_per_sec);
            }

            // the sql calls above write no translation, so the translations are saved here once for every list that
            // is saved block-wise e.g. the words, sources and views of an import, after the objects themselves,
            // because a translation needs the id of its object (docs/llm/dev-log/2026-12-09_language_L4d.md)
            $this->save_translations($msg);
        }

        return $msg->is_ok();
    }

    /**
     * save the translations of the objects of this list e.g. of the import (sandbox::save_translations)
     * after the objects themselves, because a translation needs the id of its object
     * nothing for an object without translations or without texts to translate
     *
     * @param user_message $msg to collect the problems of the translations of all objects
     * @return bool true if all translations have been saved
     */
    function save_translations(user_message $msg): bool
    {
        global $cfg;
        global $db_con;

        // the translations and the translated names of a block are read with a few queries instead of some per object
        // and written in one transaction instead of one per row
        $block_size = $cfg->get_by([words::DATABASE, triples::BLOCK_SIZE, words::UPDATE], def::FALLBACK_DB_BLOCK_UPDATE);
        foreach (array_chunk($this->lst(), max(1, (int)$block_size)) as $block) {
            // a new reader per block, because the database has the names of the blocks before
            new sandbox_translation()->load_for_save($block, $msg);
            $db_con->exe_block(function () use ($block, $msg) {
                foreach ($block as $sbx) {
                    // the translations of each object are independent of the other objects, see docs/llm/dependent-errors.md
                    $sbx_msg = $msg->clone_reset(); // merged below
                    $sbx->save_translations($sbx_msg);
                    $msg->merge($sbx_msg);
                }
            }, $msg);
        }
        return $msg->is_ok();
    }

    /**
     * create any missing sql functions and queries to save the list objects
     * TODO Prio 2 create blocks of insert function calls
     * *
     * @param word_list|triple_list|phrase_list|source_list|sandbox_list_named $db_lst filled with the words or triples that are already in the db so a kind of cache
     * @param user_message $msg to collect the error messages
     * @param import|null $imp the import object e.g. with the ETA
     * @param string $class the object class that should be stored in the database
     * @return bool true if the objects have been inserted without error ($msg is enriched with any problem)
     */
    function insert(
        word_list|triple_list|phrase_list|source_list|sandbox_list_named $db_lst,
        user_message                                                     $msg,
        ?import                                                          $imp = null,
        string                                                           $class = ''
    ): bool
    {
        global $db_con;
        global $cfg;

        // prepare
        $sc = $db_con->sql_creator();
        $lib = new library();
        if ($msg->usr == null) {
            log_err('message  user missing');
        }

        // get the configuration values
        $cfg_wrd = $lib->class_to_word($class);
        $save_per_sec = $cfg->get_by([$cfg_wrd, words::STORE, triples::OBJECTS_PER_SECOND, triples::EXPECTED_TIME, words::IMPORT], def::FALLBACK_IMPORT_PER_SEC);

        // get the db id from the loaded objects
        $this->fill_by_name($db_lst, $msg, true, false);

        // get the objects that need to be added
        $db_names = $db_lst->names();
        $imp->step_start(msg_id::CHECK, $class, count($db_names));
        $add_lst = clone $this;
        // e.g. at the first import none of the objects is in the database yet, so all are added
        if (count($db_names) > 0) {
            $add_lst = $add_lst->filter_by_name($db_names);
        }
        // make sure that only an admin user sets the admin protection also on new objects,
        // because this mass insert does not use the single object save
        // TODO Prio 1 review and check where the message is dropped and if and how the object is inserted and create some test cases
        foreach ($add_lst->lst() as $sbx) {
            $sbx->check_protection_change(null, $msg);
        }
        $add_lst = $add_lst->db_ready_only($msg, $class);
        $imp->step_end(count($db_names));

        if (!$add_lst->is_empty()) {

            // get the sql call to add the missing objects
            // TODO Prio 2 use sql_insert ?
            $ins_calls = $add_lst->sql_insert_call_with_par($sc, $msg);
            $imp->step_start(msg_id::PREPARE, $class, $ins_calls->count());

            // get the functions that are already in the database
            $db_func_lst = $this->db_functions($msg, $imp, $class);
            if ($db_func_lst !== null) {

                // the first object of a missing sql function creates it at its own place, so that the database
                // ids do not depend on the functions that the database already has (log 2026-12-12_insert_order.md)
                $ins_lst = $add_lst->sql_insert_in_order($sc, $ins_calls, $db_func_lst, $msg);
                $imp->step_end($ins_lst->count());

                // add the missing words or triples
                $step_time = $this->count() / $save_per_sec;
                $imp->step_start(msg_id::ADD, $class, $add_lst->count(), $step_time);
                // the sql_message returned by exe carries the name to database id map of the inserted objects
                $sql_msg = $ins_lst->exe($msg, $class);

                // TODO Prio 1 create a loop to add depending triples
                // set the just added database id in this list by the object name
                // and report if an inserted object could not be matched back to the list
                $msg->merge($this->add_id_by_name($sql_msg->db_row_id_lst(), $class));

                $imp->step_end($add_lst->count(), $save_per_sec);
            }

        }

        return $msg->is_ok();
    }

    /**
     * create any missing sql functions and queries to update the list objects
     * TODO Prio 2 create blocks of update function calls
     *
     * @param word_list|triple_list|phrase_list|source_list|sandbox_list_named $db_lst filled with the objects that are already in the db
     * @param user_message $msg enriched with the reason why the action has failed
     * @param import|null $imp the import object e.g. with the ETA
     * @param string $class the object class that should be stored in the database
     * @param float $upd_per_sec the expected updates per second used for the progress bar calculation
     * @return bool true if the objects have been updated without error ($msg is enriched with any problem)
     */
    function update(
        word_list|triple_list|phrase_list|source_list|sandbox_list_named $db_lst,
        user_message                                                     $msg,
        ?import                                                          $imp = null,
        string                                                           $class = '',
        float                                                            $upd_per_sec = 0.1
    ): bool
    {
        global $db_con;

        // prepare
        $sc = $db_con->sql_creator();
        if ($msg->usr == null) {
            log_err('message  user missing');
        }

        // TODO Prio 2 move this also to the non named objects
        // on a no update import keep the not empty database fields so that only empty fields are filled up
        if ($imp?->no_upd) {
            foreach ($this->lst() as $sbx) {
                $dbo = $db_lst->get_by_name($sbx->name(), $msg);
                if ($dbo != null) {
                    // the import object with its empty fields filled up from the database
                    $sbc = $sbx->clone_all();
                    $sbc->fill($dbo, $imp->usr);
                    // the database object with its empty fields filled up from the import
                    $dbc = $dbo->clone_all();
                    $dbc->fill($sbx, $imp->usr);
                    // the two filled up objects differ exactly where the import and the database
                    // have set the same field to a different value, which is the overwrite that a
                    // no update import must not do; a field that only one of the two has set is a
                    // fill up (e.g. a component that gets its row phrase from a later import file)
                    // and no overwrite, so comparing the database object directly would report it
                    $diff = $dbc->diff_msg($sbc, true);
                    if (!$diff->is_ok()) {
                        // report the overwrite and import the database object with the filled up
                        // empty fields instead, so that the database values are kept
                        $msg->merge($diff);
                        $this->update_object($dbc);
                    }
                }
            }
        }

        // get the objects that need to be added
        $imp->step_start(msg_id::CHECK, $class, $db_lst->count());
        $upd_lst = $this->update_list($db_lst, $msg);
        $imp->step_end($db_lst->count());

        // e.g. the change of a word of the base data by the import of a user is only for this user
        $upd_lst = $upd_lst->save_for_user_only($db_lst, $msg);

        if (!$upd_lst->is_empty()) {

            // one statement per sql function for the progress of the preparation and to report an object that
            // cannot be updated
            $upd_funcs = $upd_lst->sql_update($sc, $db_lst, $msg);
            $imp->step_start(msg_id::PREPARE, $class, $upd_funcs->count());
            // unlike the insert, each update call creates its sql function if it is missing, so no object is updated
            // before its call and none twice (log 2026-12-12_insert_order.md)
            $upd_calls = $upd_lst->sql_update_call_with_par($sc, $db_lst, $imp->usr);
            $imp->step_end($upd_funcs->count());

            // update the words or triples
            $step_time = $db_lst->count() / $upd_per_sec;
            $imp->step_start(msg_id::SAVE, $class, $db_lst->count(), $step_time);
            $upd_calls->exe_update($msg, $class);

            $imp->step_end($db_lst->count(), $upd_per_sec);
        }

        return $msg->is_ok();
    }

    /**
     * save each object of this list whose standard row the user may not change e.g. a word of the base data by the
     * normal save, which writes the change to the row of the user, so that the other users keep the standard; an
     * object that the import adds is not in the database list, so its insert makes the user the owner
     *
     * @param sandbox_list_named $db_lst the objects as loaded from the database with their id and owner
     * @param user_message $msg to collect the problems of all objects
     * @return sandbox_list_named the objects whose standard row the user may change e.g. because the user is the owner
     */
    private function save_for_user_only(sandbox_list_named $db_lst, user_message $msg): sandbox_list_named
    {
        $std_lst = clone $this;
        $std_lst->reset();
        foreach ($this->lst() as $sbx) {
            $db_sbx = $db_lst->get_by_name($sbx->name(), $msg);
            if ($db_sbx == null or $db_sbx->can_change($msg)) {
                $std_lst->add($sbx);
            } else {
                $sbx_msg = $msg->clone_reset(); // merged below, so that the problem of one object does not stop the next
                // e.g. the id, which the save needs to find the row of the user
                $sbx_msg->merge($sbx->fill($db_sbx, $this->get_user()));
                $sbx->save($sbx_msg);
                $msg->merge($sbx_msg);
            }
        }
        return $std_lst;
    }

    /**
     * delete or exclude the objects of the list that the import marks as excluded, each via its
     * del() and so by the rules of docs/llm/delete.md
     *
     * @param word_list|triple_list|phrase_list|source_list|sandbox_list_named $db_lst filled with the objects that are already in the db
     * @param user_message $msg enriched with the reason why the action has failed
     * @param import|null $imp the import object e.g. with the ETA
     * @param string $class the object class that should be stored in the database
     * @param float $del_per_sec the expected deletes per second used for the progress bar calculation
     * @return bool true if the objects have been deleted without error ($msg is enriched with any problem)
     */
    function delete(
        word_list|triple_list|phrase_list|source_list|sandbox_list_named $db_lst,
        user_message                                                     $msg,
        ?import                                                          $imp = null,
        string                                                           $class = '',
        float                                                            $del_per_sec = 0.1
    ): bool
    {
        if ($msg->usr == null) {
            log_err('message  user missing');
        }

        // get the objects that need to be added
        $imp->step_start(msg_id::CHECK, $class, $db_lst->count());
        $del_lst = $this->delete_list($db_lst, $msg);
        $imp->step_end($db_lst->count());

        if (!$del_lst->is_empty()) {
            // each object via its del(), which is the single entry point of every delete
            // (docs/llm/delete.md): it deletes the object with its depending rows if nobody else
            // uses it and else only excludes it for the requesting user; a direct sql delete would
            // skip these checks and e.g. fail on the user row that the update above has written
            $step_time = $del_lst->count() / $del_per_sec;
            $imp->step_start(msg_id::DEL, $class, $del_lst->count(), $step_time);
            foreach ($del_lst->lst() as $sbx) {
                $db_sbx = $db_lst->get_by_name($sbx->name(true), $msg, true);
                if ($db_sbx != null) {
                    $db_sbx->del($msg);
                }
            }
            $imp->step_end($del_lst->count(), $del_per_sec);
        }

        return $msg->is_ok();
    }

    /**
     * read the sql functions that are already in the database
     * and if the read fails, close the prepare step and say that the steps of the caller are skipped,
     * because without the list each function create and each statement would fail as a follow-up error
     *
     * @param user_message $msg gets the error of the read and the notice of the skipped steps
     * @param import|null $imp the import object with the prepare step that is closed on a failure
     * @param string $class the object class whose save steps are skipped on a failure
     * @return array|null the function names or null if the read has failed
     */
    private function db_functions(user_message $msg, ?import $imp, string $class): ?array
    {
        global $db_con;

        $func_msg = new user_message(); // scoped, so that only a failed read skips the steps of the caller; merged below
        $db_func_lst = $db_con->get_functions($func_msg);
        $msg->merge($func_msg);
        if ($func_msg->is_ok()) {
            return $db_func_lst;
        }
        $imp?->step_end();
        $lib = new library();
        $msg->add(msg_id::IMPORT_STEP_SKIPPED, [
            msg_id::VAR_NAME => $lib->class_to_word($class)
        ], true); // ok = true: inform, but do not suppress the steps after this one
        return null;
    }

    /**
     * get a list of all sql functions that are needed to add all triples of this list to the database
     * @return sql_par_list with the sql function names
     */
    function sql_insert(sql_creator $sc): sql_par_list
    {
        $sql_list = new sql_par_list();
        foreach ($this->lst() as $sbx) {
            // check always user sandbox and normal name, because reading from database for check would take longer
            $sc_par_lst = new sql_type_list();
            $sc_par_lst->add(sql_type::LOG);
            // a per item buffer, because one object that cannot be written must not stop the list
            $msg = new user_message();
            $qp = $sbx->sql_insert($sc, $msg, $sc_par_lst);
            if ($msg->is_ok()) {
                $qp->obj_name = $sbx->name();
                $sql_list->add($qp);
            } else {
                log_err('sql insert of ' . $sbx->dsp_id() . ' skipped because ' . $msg->all_message_text());
            }
        }
        return $sql_list;
    }

    /**
     * the statements to insert the objects of this list in its order, so that the database ids follow the order of
     * the list also in a new database, which has no sql function yet: the call of each object, but for the first
     * object of a function that the database does not have the statement that creates the function and inserts it
     *
     * @param sql_creator $sc with the target db_type set
     * @param sql_par_list $ins_calls the calls with the parameters that insert the objects of this list
     * @param array $db_func_lst the names of the sql functions that the database has
     * @param user_message $msg to collect the problems of the selection of the objects that create a function
     * @return sql_par_list the statements in the order of the objects of this list
     */
    function sql_insert_in_order(
        sql_creator  $sc,
        sql_par_list $ins_calls,
        array        $db_func_lst,
        user_message $msg
    ): sql_par_list
    {
        $result = $ins_calls;
        $func_to_create = $ins_calls->sql_functions_missing($db_func_lst);
        if (!$func_to_create->is_empty()) {
            // the statements that create the missing functions, each with the insert of its first object
            $func_create_obj = $this->select_by_name($func_to_create->object_names(), $msg);
            $result = $ins_calls->with_functions_created($func_create_obj->sql_insert($sc));
        }
        return $result;
    }

    /**
     * get a list of all sql functions that are needed to update all objects of this list to the database
     * @return sql_par_list with the sql function names
     */
    function sql_update(
        sql_creator        $sc,
        sandbox_list_named $db_lst,
        user_message       $msg
    ): sql_par_list
    {
        $sql_list = new sql_par_list();
        foreach ($this->lst() as $sbx) {
            $db_row = $db_lst->get_by_name($sbx->name(), $msg);
            // another validation check as a second line of defence
            if ($db_row !== false and $db_row !== null and $db_row !== []) {
                // do not overwrite db values not set by the import e.g. the description of a phrase
                // that another file only names, when the update is due to another field
                $sbx->fill($db_row, $this->get_user());
                // check always user sandbox and normal name, because reading from database for check would take longer
                $sc_par_lst = new sql_type_list();
                $sc_par_lst->add(sql_type::LOG);
                // a per item buffer, because one object that cannot be written must not stop the list
                $msg_upd = new user_message();
                $qp = $sbx->sql_update($sc, $db_row, $msg_upd, $sc_par_lst);
                if ($msg_upd->is_ok() and $qp != null) {
                    $qp->obj_name = $sbx->name();
                    $sql_list->add_by_name($qp);
                } elseif (!$msg_upd->is_ok()) {
                    log_err('sql update of ' . $sbx->dsp_id() . ' skipped because ' . $msg_upd->all_message_text());
                }
                $msg->merge($msg_upd);
            }
        }

        return $sql_list;
    }

    /**
     * get a list of all sql function names that are needed to update all loader of this list to the database
     * @param sql_creator $sc
     * @param sandbox_list_named $db_lst
     * @param user $usr_req the user who has requested the database update of the users
     * @return sql_par_list with the sql function names
     */
    function sql_update_call_with_par(
        sql_creator        $sc,
        sandbox_list_named $db_lst,
        user               $usr_req
    ): sql_par_list
    {
        // TODO Prio 1 add $usr_msg as parameter
        $msg = new user_message();

        $sql_list = new sql_par_list();
        foreach ($this->lst() as $sbx) {
            $db_row = $db_lst->get_by_name($sbx->name(), $msg);
            // another validation check as a second line of defence
            if ($db_row !== false and $db_row !== null and $db_row !== []) {
                // do not overwrite db values not set by the import
                $sbx->fill($db_row, $usr_req);

                // a per item buffer like for the update below, because the check returns the state of
                // the message, so one object that is not ready would block all later objects of the list
                $rdy_msg = new user_message();
                if (!$sbx->db_ready($rdy_msg)) {
                    log_err($sbx->dsp_id() . ' is not filled in sql_update_call_with_par because '
                        . $rdy_msg->all_message_text());
                } else {
                    if (!$sbx->needs_db_update($db_row, $msg)) {
                        log_info($sbx->dsp_id() . ' has no database relevant difference so db update is skipped');
                    } else {
                        // check always user sandbox and normal name, because reading from database for check would take longer
                        $sc_par_lst = new sql_type_list([sql_type::CALL_AND_PAR_ONLY]);
                        $sc_par_lst->add(sql_type::LOG);
                        // a per item buffer, because one failing object must not stop the list
                        $upd_usr_msg = new user_message();
                        $qp = $sbx->sql_update($sc, $db_row, $upd_usr_msg, $sc_par_lst);
                        if (!$upd_usr_msg->is_ok()) {
                            log_err('Internal import error: ' . $upd_usr_msg->all_message_text());
                        } elseif ($qp != null) {
                            $qp->obj_name = $sbx->name();
                            $sql_list->add($qp);
                        }
                    }
                }
            }
        }
        return $sql_list;
    }

    /*
     * overwrite
     */

    function save(user_message $msg, ?import $imp = null): bool
    {
        $msg_txt = 'sandbox_list_named function save not overwritten';
        log_err_reported($msg_txt);
        $msg->add_warning_text($msg_txt);
        return $msg->is_ok();
    }


    /*
     * debug
     */

    /**
     * TODO Prio 1 review and move away from debug section because it is used in the import
     * @param bool $ignore_excluded if true also the excluded names are included
     * @param ?int $limit the max number of ids to show
     * @return array with all names of the list
     */
    function names(bool $ignore_excluded = false, ?int $limit = null): array
    {
        // always from the objects and never from the keys of the name hash, because the hash is keyed
        // by the name without the excluded objects, so it ignores $ignore_excluded e.g. for the import
        // of an excluded triple, and the hash of a phrase list also has the plural forms as keys
        $result = [];
        $pos = 0;
        foreach ($this->lst() as $sbx_obj) {
            if ($pos <= $limit or $limit == null) {
                $name = $sbx_obj->name($ignore_excluded);
                // do not add excluded names
                if ($name != null and $name != '') {
                    $result[] = $sbx_obj->name($ignore_excluded);
                }
                $pos++;
            }
        }
        return $result;
    }

    /**
     * drop the named objects the requesting user may not read, so a list returned by the api never
     * discloses another user's non-public word/triple/formula/source/ref/view/component
     * (see sandbox::is_readable_by); used at the api read boundary against id-list enumeration
     *
     * @param user|null $usr the user who has requested to read the list
     * @return sandbox_list_named this list with only the entries readable by the given user
     */
    function filter_readable_by(?user $usr): sandbox_list_named
    {
        $result = array();
        foreach ($this->lst() as $sbx_obj) {
            if ($sbx_obj->is_readable_by($usr)) {
                $result[] = $sbx_obj;
            }
        }
        $this->set_lst($result);
        return $this;
    }

}
