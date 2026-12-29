<?php

/*

    model/sandbox/sandbox_translation.php - the translations of a sandbox object
    -------------------------------------

    the texts of an object in another language than the default are the rows of that language in the user
    table of the object: the row of the owner is the standard translation and the row of another user
    exists only if it differs from the standard (docs/llm/dev-log/2026-12-09_language_L4a.md)

    zukunft.com has two sandbox hierarchies without a common parent: sandbox (one database id
    per row e.g. a word) and sandbox_multi (a group id per row e.g. a group), so the shared
    code of both cannot live in a parent class and lives here instead like sandbox_related
    (docs/llm/dev-log/2026-12-14_group_translation.md)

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

    Copyright (c) 1995-2026 zukunft.com AG, Zurich
    Heang Lor <heang@zukunft.com>

    http://zukunft.com

*/

namespace Zukunft\ZukunftCom\main\php\cfg\sandbox;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;

include_once paths::MODEL_CONST . 'def.php';
include_once paths::DB . 'sql_creator.php';
include_once paths::DB . 'sql_db.php';
include_once paths::DB . 'sql_message.php';
include_once paths::DB . 'sql_par.php';
include_once paths::DB . 'sql_par_type.php';
include_once paths::DB . 'sql_type.php';
include_once paths::DB . 'sql_type_list.php';
include_once paths::EXPORT . 'export_type_list.php';
// loaded via word_db.php; language.php extends type_object, which may still be in the include chain here
//include_once paths::MODEL_LANGUAGE . 'language.php';
include_once paths::MODEL_LANGUAGE . 'translation.php';
include_once paths::MODEL_LANGUAGE . 'translation_list.php';
// both sandbox classes include this file, so including them here would be a cycle; a caller
// always holds an instance of one of them, so both are loaded before any function below is used
//include_once paths::MODEL_SANDBOX . 'sandbox.php';
//include_once paths::MODEL_SANDBOX . 'sandbox_multi.php';
include_once paths::MODEL_USER . 'user.php';
include_once paths::MODEL_USER . 'user_db.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::SHARED_ENUM . 'languages.php';
include_once paths::SHARED_ENUM . 'messages.php';

use Zukunft\ZukunftCom\main\php\cfg\const\def;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_message;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type_list;
use Zukunft\ZukunftCom\main\php\cfg\export\export_type_list;
use Zukunft\ZukunftCom\main\php\cfg\language\language;
use Zukunft\ZukunftCom\main\php\cfg\language\translation;
use Zukunft\ZukunftCom\main\php\cfg\language\translation_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_db;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;

/**
 * @var sandbox_translation $sbx_trl the suggested var name of this class
 */
class sandbox_translation
{

    // the ids of the sandbox_multi objects e.g. of the groups by each name that they have for any user and in any
    // language, read with one query for all names that are saved (load_names), null if not yet read
    private ?array $name_ids = null;
    // the ids of the sandbox objects e.g. of the words by each name and class that they have for any user and in any
    // language, read with one query per class for all names that are saved (load_names), null if not yet read
    private ?array $class_name_ids = null;


    /*
     * im- and export
     */

    /**
     * set the translations of the object from the json of an import
     * called by the import mapper of an object with texts to translate after its name is set,
     * because the messages name the object; the mapper itself names the json field,
     * so that the import check of the json fields finds it (json_validation::mapper_fields)
     *
     * @param sandbox|sandbox_multi $sbx the object whose translations are imported
     * @param mixed $trl_json the json of json_fields::TRANSLATIONS with the texts by the language code
     * @param user_message $msg to report an unknown language or a translation to the default language
     */
    function import(sandbox|sandbox_multi $sbx, mixed $trl_json, user_message $msg): void
    {
        $sbx->trl_lst = new translation_list();
        $obj_name = $sbx->name() ?? '';
        $sbx->trl_lst->import_mapper($trl_json, $sbx->translation_fields(), $obj_name, $msg);
    }

    /**
     * the translations of the export: from the database per language the row that the user sees, because the
     * database has every language, while the list in memory e.g. of an import has only the languages of the file
     *
     * @param sandbox|sandbox_multi $sbx the object whose translations are exported
     * @param user_message $msg to report a failed read
     * @param export_type_list|array $exp_typ with export_type::EXCL_TRANSLATIONS for an export without translations
     * @param bool $do_load false to export the translations in memory e.g. in a unit test without database
     * @return translation_list the translations to export, empty if the object has none
     */
    function export_list(
        sandbox|sandbox_multi  $sbx,
        user_message           $msg,
        export_type_list|array $exp_typ,
        bool                   $do_load
    ): translation_list
    {
        if (is_array($exp_typ)) {
            $exp_typ = new export_type_list($exp_typ);
        }
        $trl_lst = new translation_list();
        // excluded translations are also not loaded, which spares e.g. the phrase data of a page one query per object
        if (!$exp_typ->excl_translations()) {
            // an object without id has no row yet, and an object without texts to translate has no translation
            if ($do_load and $sbx->id() != 0 and $sbx->is_translatable()) {
                $db_trl_lst = $this->load_rows($sbx, $msg);
                if ($db_trl_lst != []) {
                    $owner_id = $this->owner_id_loaded($sbx, $msg);
                    $trl_lst->add_seen_by_user($db_trl_lst, $sbx->get_user()->id, $owner_id);
                }
            } elseif ($sbx->trl_lst != null) {
                $trl_lst = $sbx->trl_lst;
            }
        }
        return $trl_lst;
    }


    /*
     * info
     */

    /**
     * @param sandbox|sandbox_multi $sbx the object that is checked
     * @return bool true if the object has texts to translate and its user table has a row per language
     *              e.g. false for a component link, whose user table has no language in its key
     *              (docs/llm/dev-log/2026-12-09_language_L4a.md)
     */
    function is_translatable(sandbox|sandbox_multi $sbx): bool
    {
        $sc = new sql_creator();
        return ($sbx->translation_fields() != [] and $sc->has_language_key($sbx::class));
    }


    /*
     * load
     */

    /**
     * create the sql statement to load the translations of the object of all users,
     * which are the rows of the user table in another language than the default
     *
     * @param sandbox|sandbox_multi $sbx the object whose translations are loaded
     * @param sql_creator $sc with the target db_type set
     * @param sql_type_list $sc_par_lst the table type e.g. sql_type::PRIME for a group or empty for a word
     * @param array $ids the ids of many objects of the same table to load them with one query, empty for the object only
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql(
        sandbox|sandbox_multi $sbx,
        sql_creator           $sc,
        sql_type_list         $sc_par_lst,
        array                 $ids = []
    ): sql_par
    {
        $qp = new sql_par($sbx::class, $sc_par_lst);
        $qp->name .= $ids == [] ? sandbox::QUERY_TRANSLATIONS : sandbox::QUERY_TRANSLATIONS_IDS;
        // cloned, because the given list also names the statement
        $usr_par_lst = clone $sc_par_lst;
        $usr_par_lst->add(sql_type::USER);
        $sc->set_class($sbx::class, $usr_par_lst);
        $sc->set_name($qp->name);
        $sc->set_fields(array_merge([user_db::FLD_ID, language::FLD_ID], $sbx->translation_db_fields()));
        if ($ids == []) {
            $sc->add_where($sbx->id_field(), $sbx->id());
        } else {
            // the key of a prime group is a number and the one of a bigger group a text
            $ids_typ = is_int(reset($ids)) ? sql_par_type::INT_LIST : sql_par_type::TEXT_LIST;
            $sc->add_where($sbx->id_field(), $ids, $ids_typ);
        }
        $sc->add_where(language::FLD_ID, languages::DEFAULT_ID, sql_par_type::CONST_NOT);
        $qp->sql = $sc->sql();
        $qp->par = $sc->get_par();
        return $qp;
    }

    /**
     * the translations of all users of the object as they are in the database
     * @param sandbox|sandbox_multi $sbx the object whose translations are loaded
     * @param user_message $msg to report a failed read
     * @return array the translations by the user id and the language id
     */
    function load_rows(sandbox|sandbox_multi $sbx, user_message $msg): array
    {
        global $db_con;

        $result = [];
        $qp = $sbx->load_sql_translations($db_con->sql_creator());
        $db_rows = $db_con->get($qp, $msg, 'translations of ' . $sbx->dsp_id());
        // a failed read is reported on $msg by the db layer
        if (is_array($db_rows)) {
            foreach ($db_rows as $db_row) {
                $trl = $sbx->translation_from_row($db_row);
                $result[$db_row[user_db::FLD_ID]][$db_row[language::FLD_ID]] = $trl;
            }
        }
        return $result;
    }

    /**
     * read the translations that are in the database for many objects with one query per table before the objects
     * are saved one by one e.g. the groups of the values or the words of an import, so that the save needs no read
     * per object; after a failed read each object reads its own translations
     *
     * @param sandbox[]|sandbox_multi[] $sbx_lst the objects to save, of which only the ones with translations are read
     * @param user_message $msg to report a failed read
     */
    function load_for_save(array $sbx_lst, user_message $msg): void
    {
        global $db_con;

        foreach ($this->by_table($sbx_lst) as $tbl_lst) {
            $first = reset($tbl_lst);
            $qp = $first->load_sql_translations($db_con->sql_creator(), array_keys($tbl_lst));
            $db_rows = $db_con->get($qp, $msg, 'translations of ' . count($tbl_lst) . ' objects');
            if (is_array($db_rows)) {
                $this->set_db_rows($tbl_lst, $db_rows, $msg);
            }
        }
        $this->load_names($sbx_lst, $msg);
        foreach ($sbx_lst as $sbx) {
            // each object knows the names of the list, so that the save of the next one needs no read
            $sbx->sbx_trl = $this;
            // also the default name of an object that this list adds is used, which is checked when it is saved
            $name = ($sbx instanceof sandbox_multi) ? $sbx->name_given() : $sbx->name();
            $this->add_object_name($sbx, $name ?? '');
        }
    }

    /**
     * create the sql statement to load the objects that have one of the names for any user and in any language
     * from the standard and the user tables of all table types e.g. of the prime, the main and the big groups
     * or of the one table of a word
     *
     * @param sandbox|sandbox_multi $sbx an object of the class whose names are selected
     * @param sql_creator $sc with the target db_type set
     * @param array $names the names to select, given as one list parameter
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_by_names(sandbox|sandbox_multi $sbx, sql_creator $sc, array $names): sql_par
    {
        $qp = new sql_par($sbx::class);
        $qp->name .= sandbox::QUERY_TRANSLATED_NAMES;
        $is_mysql = $sc->db_type() == sql_db::MYSQL;
        // a sandbox_multi object has a table per table type e.g. a group, a sandbox object one table e.g. a word
        $tbl_types = ($sbx instanceof sandbox_multi) ? [sql_type::MOST, sql_type::PRIME, sql_type::BIG] : [null];
        foreach ($tbl_types as $tbl_typ) {
            $std_typ_lst = ($tbl_typ === null) ? [] : [$tbl_typ];
            foreach ([$std_typ_lst, array_merge($std_typ_lst, [sql_type::USER])] as $tbl_typ_lst) {
                $qp_tbl = new sql_par($sbx::class);
                $sc->set_class($sbx::class, new sql_type_list($tbl_typ_lst));
                $sc->set_name($qp->name);
                // a union of postgres needs the same type of the key in all tables
                if ($tbl_typ == sql_type::PRIME and !$is_mysql) {
                    $sc->set_id_field($sbx->id_field() . '::text');
                }
                $sc->set_fields([$sbx->name_field()]);
                $sc->add_where($sbx->name_field(), $names, sql_par_type::TEXT_LIST);
                $qp_tbl->sql = $sc->sql(0, true, false);
                $qp_tbl->par = $sc->get_par();
                $qp->merge($qp_tbl, !$is_mysql);
            }
        }
        $par_types = array_fill(0, count($qp->par), sql_par_type::TEXT_LIST);
        $qp->sql = $sc->prepare_sql($qp->sql, $qp->name, $par_types);
        return $qp;
    }

    /**
     * read which objects have one of the translated names of the given objects, with no query if none has a name
     * and one query per class whose names are checked e.g. for a word also the triples and formulas
     *
     * @param sandbox[]|sandbox_multi[] $sbx_lst the objects whose translated names are checked
     * @param user_message $msg to report a failed read
     */
    private function load_names(array $sbx_lst, user_message $msg): void
    {
        global $db_con;

        $names = [];
        foreach ($sbx_lst as $sbx) {
            foreach ($sbx->trl_lst?->lst() ?? [] as $trl) {
                if (($trl->name ?? '') != '') {
                    $names[] = $trl->name;
                }
            }
        }
        $this->name_ids = [];
        $this->class_name_ids = [];
        $read_ok = true;
        if ($names != []) {
            $names = array_values(array_unique($names));
            foreach ($this->name_check_objects($sbx_lst) as $chk) {
                $qp = $this->load_sql_by_names($chk, $db_con->sql_creator(), $names);
                $db_rows = $db_con->get($qp, $msg, $chk::class . ' with one of ' . count($names) . ' translated names');
                // a failed read is reported on $msg by the db layer
                if (is_array($db_rows)) {
                    $this->set_name_rows($chk, $db_rows);
                } else {
                    $read_ok = false;
                }
            }
        }
        // after a failed read each translated name of a sandbox object is read from the database again
        if (!$read_ok) {
            $this->class_name_ids = null;
        }
    }

    /**
     * public only so that a unit test can check the classes without database
     * @param sandbox[]|sandbox_multi[] $sbx_lst the objects whose translated names are checked
     * @return array one empty object of each class whose names are read e.g. a word, a triple and a formula for words
     *               or the first group for groups, because a group checks only the groups
     */
    function name_check_objects(array $sbx_lst): array
    {
        $result = [];
        foreach ($sbx_lst as $sbx) {
            if ($sbx instanceof sandbox_multi) {
                $result[$sbx::class] ??= $sbx;
            } elseif ($sbx->has_translations()) {
                foreach ($sbx->translated_name_check_objects() as $chk) {
                    $result[$chk::class] ??= $chk;
                }
            }
        }
        return array_values($result);
    }

    /**
     * public only so that a unit test can check the names without database
     * @param sandbox|sandbox_multi $sbx an object of the class of the rows
     * @param array $db_rows the rows of load_sql_by_names
     */
    function set_name_rows(sandbox|sandbox_multi $sbx, array $db_rows): void
    {
        if ($sbx instanceof sandbox_multi) {
            $this->name_ids = [];
        } else {
            $this->class_name_ids ??= [];
            $this->class_name_ids[$sbx::class] = [];
        }
        foreach ($db_rows as $db_row) {
            $this->add_class_name($sbx, $db_row[$sbx->name_field()] ?? '', $db_row[$sbx->id_field()]);
        }
    }

    /**
     * remember a name that the object has e.g. a translated name that is saved, so that the next object of the list
     * does not get it; nothing for a sandbox object if the names have not been read in one block, because then each
     * name is read from the database
     *
     * @param sandbox|sandbox_multi $sbx the object that has the name
     * @param string $name a name of the object for any user and in any language
     */
    private function add_object_name(sandbox|sandbox_multi $sbx, string $name): void
    {
        if ($sbx instanceof sandbox_multi or $this->class_name_ids !== null) {
            $this->add_class_name($sbx, $name, $sbx->id());
        }
    }

    /**
     * @param sandbox|sandbox_multi $sbx an object of the class that has the name
     * @param string $name a name of the object for any user and in any language
     * @param int|string $id the id of the object, which postgres and mysql may return as a text
     */
    private function add_class_name(sandbox|sandbox_multi $sbx, string $name, int|string $id): void
    {
        if ($sbx instanceof sandbox_multi) {
            $this->add_name($name, $id);
        } elseif ($name != '') {
            $this->class_name_ids[$sbx::class][$name][] = (string)$id;
        }
    }

    /**
     * public only so that a unit test can check the names without database
     * @param sandbox $sbx the object whose translated name is checked
     * @param string $name the translated name
     * @return bool true if the name has to be checked in the database, because another object of a checked class
     *              has it for any user and in any language or because the names have not been read in one block
     */
    function may_have_other_with_name(sandbox $sbx, string $name): bool
    {
        $result = ($this->class_name_ids === null);
        foreach ($this->class_name_ids ?? [] as $class => $names) {
            $ids = $names[$name] ?? [];
            if ($class == $sbx::class) {
                $ids = array_diff($ids, [(string)$sbx->id()]);
            }
            $result = ($result or $ids != []);
        }
        return $result;
    }

    /**
     * @param string $name a name of the object for any user and in any language
     * @param int|string $id the id of the object, which postgres and mysql may return as a text
     */
    private function add_name(string $name, int|string $id): void
    {
        if ($name != '') {
            $this->name_ids[$name][] = (string)$id;
        }
    }

    /**
     * public only so that a unit test can check the names without database
     * @param sandbox_multi $sbx the object whose translated name is checked
     * @param string $name the translated name
     * @return array the ids of the other objects that have the name for any user and in any language
     */
    function others_with_name(sandbox_multi $sbx, string $name): array
    {
        $ids = array_unique($this->name_ids[$name] ?? []);
        return array_values(array_diff($ids, [(string)$sbx->id()]));
    }

    /**
     * @param sandbox[]|sandbox_multi[] $sbx_lst the objects to save
     * @return array per table type or class and id the first object with translations; an object that is given twice reads its
     *               rows again for the second save, because the first save has changed them
     */
    function by_table(array $sbx_lst): array
    {
        $result = [];
        foreach ($sbx_lst as $sbx) {
            // a sandbox object e.g. a word has one table, which needs no table type
            $is_multi = ($sbx instanceof sandbox_multi);
            $id_set = $is_multi ? $sbx->is_id_set() : $sbx->id() != 0;
            if ($sbx->has_translations() and $id_set) {
                $tbl = $is_multi ? $sbx->table_type()->value : $sbx::class;
                $result[$tbl][$sbx->id()] ??= $sbx;
            }
        }
        return $result;
    }

    /**
     * @param sandbox[]|sandbox_multi[] $tbl_lst the objects of one table by their id
     * @param array $db_rows the rows of load_sql for these ids; an object without row has no translation yet
     * @param user_message $msg to report a row of an object that has not been requested
     */
    function set_db_rows(array $tbl_lst, array $db_rows, user_message $msg): void
    {
        foreach ($tbl_lst as $sbx) {
            $sbx->db_trl_lst = [];
        }
        if ($tbl_lst != []) {
            $id_fld = reset($tbl_lst)->id_field();
            foreach ($db_rows as $db_row) {
                $sbx = $tbl_lst[$db_row[$id_fld]] ?? null;
                if ($sbx == null) {
                    log_err_msg('translation of ' . $db_row[$id_fld] . ' has not been requested', $msg);
                } else {
                    $trl = $sbx->translation_from_row($db_row);
                    $sbx->db_trl_lst[$db_row[user_db::FLD_ID]][$trl->lan_id] = $trl;
                }
            }
        }
    }

    /**
     * @param sandbox|sandbox_multi $sbx the object whose owner is needed
     * @param user_message $msg to report a failed read of the standard row
     * @return int the user id of the owner, read from the standard row if the object does not have it yet
     */
    function owner_id_loaded(sandbox|sandbox_multi $sbx, user_message $msg): int
    {
        $owner_id = $sbx->owner_id() ?? 0;
        if ($owner_id == 0) {
            $std = $sbx->clone_reset(true);
            if ($std->load_standard($sbx->id(), $msg)) {
                $owner_id = $std->owner_id() ?? 0;
            }
        }
        return $owner_id;
    }


    /*
     * save
     */

    /**
     * save the translations of the object e.g. of the import: the owner writes the standard translation,
     * another user an own row only if it differs from the standard, and an empty translation removes the
     * row of the user; a language that the list does not name is kept
     * nothing for an object without texts to translate or without translations in the list
     * and an object without id has not been saved, which its save has already reported
     *
     * @param sandbox|sandbox_multi $sbx the object whose translations are saved
     * @param user_message $msg to report a failed write or a translated name that is already used
     * @param array|null $db_trl_lst the rows in the database if already read (load_for_save), null to read them
     * @return bool true if all translations have been saved
     */
    function save(sandbox|sandbox_multi $sbx, user_message $msg, ?array $db_trl_lst = null): bool
    {
        $has_trl = ($sbx->trl_lst != null and !$sbx->trl_lst->is_empty());
        if ($has_trl and $sbx->id() != 0 and $sbx->is_translatable()) {
            $db_trl_lst ??= $this->load_rows($sbx, $msg);
            $owner_id = $this->owner_id_loaded($sbx, $msg);
            $usr_id = $sbx->get_user()->id;
            if ($sbx instanceof sandbox_multi and $this->name_ids === null) {
                $this->load_names([$sbx], $msg);
            }
            foreach ($sbx->trl_lst->lst() as $trl) {
                // the languages of one object are independent of each other
                $trl_msg = $msg->clone_reset(); // merged below
                $db_trl = $db_trl_lst[$usr_id][$trl->lan_id] ?? null;
                $std_trl = $db_trl_lst[$owner_id][$trl->lan_id] ?? null;
                $this->save_one($sbx, $trl, $db_trl, $std_trl, $usr_id == $owner_id, $trl_msg);
                $msg->merge($trl_msg);
            }
        }
        return $msg->is_ok();
    }

    /**
     * write the translation of one language of the user of the object
     *
     * @param sandbox|sandbox_multi $sbx the object whose translation is saved
     * @param translation $trl the texts that the user wants
     * @param translation|null $db_trl the row of the user in the language as it is in the database
     * @param translation|null $std_trl the standard translation, which is the row of the owner in the language
     * @param bool $is_owner true if the user is the owner, whose row is the standard and never removed as unneeded
     * @param user_message $msg to report a failed write or a translated name that is already used
     */
    private function save_one(
        sandbox|sandbox_multi $sbx,
        translation           $trl,
        ?translation          $db_trl,
        ?translation          $std_trl,
        bool                  $is_owner,
        user_message          $msg
    ): void
    {
        global $db_con;

        $sc = $db_con->sql_creator();
        $obj = $sbx->translation_object($trl);
        // the row of another user that adds no text to the standard is not needed, but the standard itself always is
        $not_needed = ($trl->is_empty() or (!$is_owner and $trl->is_covered_by($std_trl)));
        if ($not_needed) {
            if ($db_trl != null) {
                $this->del_one($sbx, $db_trl, $msg);
            }
        } elseif ($this->name_is_free($sbx, $trl, $msg)) {
            if ($db_trl == null) {
                $empty = $sbx->translation_object(new translation($trl->lan_id));
                $qp = $obj->sql_insert_user($sc, $empty, $msg);
                $desc = 'add translation of ' . $sbx->dsp_id();
                if ($db_con->insert($qp, $desc, $msg, new sql_message(), true)) {
                    // the pages of the user are created from the sandbox, because the user has a row of own texts
                    $sbx->get_user()->set_uses_sandbox($msg);
                }
            } elseif (!$trl->is_same($db_trl)) {
                $db_obj = $sbx->translation_object($db_trl);
                $qp = $obj->sql_update_user($sc, $db_obj, $msg);
                if ($qp != null) {
                    $db_con->update($qp, 'update translation of ' . $sbx->dsp_id(), $msg);
                }
            }
            // the next object of a list must not get the name that is written here
            $this->add_object_name($sbx, $trl->name ?? '');
        }
    }

    /**
     * remove the translation of one language of the user of the object with its change log entry
     * @param sandbox|sandbox_multi $sbx the object whose translation is removed
     * @param translation $db_trl the row of the user as it is in the database
     * @param user_message $msg to report a failed delete
     */
    private function del_one(sandbox|sandbox_multi $sbx, translation $db_trl, user_message $msg): void
    {
        global $db_con;
        $db_obj = $sbx->translation_object($db_trl);
        $sc_par_lst = new sql_type_list([sql_type::LOG, sql_type::USER]);
        $qp = $db_obj->sql_delete($db_con->sql_creator(), $msg, $sc_par_lst);
        $db_con->delete($qp, 'remove translation of ' . $sbx->dsp_id(), $msg);
    }

    /**
     * remove all translations of the user before the object itself is deleted, which would leave them without object
     * @param sandbox|sandbox_multi $sbx the object that is deleted
     * @param array $db_trl_lst the translations of all users by the user id and the language id (load_rows)
     * @param user_message $msg to report a failed delete
     */
    function del(sandbox|sandbox_multi $sbx, array $db_trl_lst, user_message $msg): void
    {
        foreach ($db_trl_lst[$sbx->get_user()->id] ?? [] as $db_trl) {
            $this->del_one($sbx, $db_trl, $msg);
        }
    }

    /**
     * a translated name is unique within its language like the name in the default language:
     * a word, triple or formula within the terms of the language, which are also the verbs of the translation file,
     * any other object within the objects of its class e.g. a group within the groups of all tables
     * the default name of another object without a translation counts too, because it is shown as the fallback,
     * so a German page never shows two objects with the same name (decided 2026-12-09, docs/llm/pending.md wave 4)
     *
     * @param sandbox|sandbox_multi $sbx the object whose translation is saved
     * @param translation $trl the texts in the language
     * @param user_message $msg to report that the name is already used by another object
     * @return bool true if no other object has this name in the language
     */
    private function name_is_free(sandbox|sandbox_multi $sbx, translation $trl, user_message $msg): bool
    {
        $result = true;
        if (($trl->name ?? '') != '' and $sbx instanceof sandbox_multi) {
            $result = $this->multi_name_is_free($sbx, $trl, $msg);
        } elseif (($trl->name ?? '') != '') {
            foreach ($sbx->translated_name_check_objects() as $chk) {
                // the first object that has the name is reported, and only a name that the block read of the list
                // has found for another object is read again in the language
                if ($result and $this->may_have_other_with_name($sbx, $trl->name)) {
                    $chk->load_by_name_in_language($trl->name, $trl->lan_id, $msg);
                    if ($sbx->is_other_object_with_name($chk, $trl->name)) {
                        $this->add_name_used($trl, $chk->dsp_id(), $msg);
                        $result = false;
                    }
                }
            }
            // a verb has no user rows, so its name in a language is the one of the translation file
            if ($result and in_array($sbx::class, def::TERM_CLASSES)) {
                $vrb = $sbx->verb_of_translated_name($trl);
                if ($vrb != null) {
                    $this->add_name_used($trl, $vrb->dsp_id(), $msg);
                    $result = false;
                }
            }
        }
        return $result;
    }

    /**
     * check a translated name with the names read before (load_names), so only an object that has the name for any
     * user and in any language is read, to check if the user sees the name in this language
     *
     * @param sandbox_multi $sbx the object whose translation is saved
     * @param translation $trl the texts in the language with a name
     * @param user_message $msg to report that the name is already used by another object
     * @return bool true if no other object has this name in the language
     */
    private function multi_name_is_free(sandbox_multi $sbx, translation $trl, user_message $msg): bool
    {
        $result = true;
        $lan_msg = $msg->clone_reset(); // the load is done in the language of the translation, merged below
        $lan_msg->lan_id = $trl->lan_id;
        foreach ($this->others_with_name($sbx, $trl->name) as $id) {
            // the first object that has the name is reported
            if ($result) {
                $chk = $sbx->clone_reset(true);
                $chk->load_by_id($id, $lan_msg);
                if ($chk->name_given() === $trl->name) {
                    $this->add_name_used($trl, $chk->dsp_id(), $msg);
                    $result = false;
                }
            }
        }
        $msg->merge($lan_msg);
        return $result;
    }

    /**
     * @param translation $trl the texts in the language
     * @param string $chk_name the object that has the name already e.g. as of dsp_id
     * @param user_message $msg to report that the name is already used
     */
    private function add_name_used(translation $trl, string $chk_name, user_message $msg): void
    {
        global $sys;
        $msg->add(msg_id::TRANSLATION_NAME_USED, [
            msg_id::VAR_NAME => $trl->name,
            msg_id::VAR_LANGUAGE => $sys->typ_lst->lan->code_id($trl->lan_id),
            msg_id::VAR_NAME_CHK => $chk_name
        ]);
    }


    /*
     * owner
     */

    /**
     * move the standard translations to the new owner: a language of the old owner that the new owner has not
     * translated becomes a row of the new owner; if the new owner has an own row of the language, that row is
     * the standard from now on and the row of the old owner stays as a normal user row
     *
     * @param sandbox|sandbox_multi $sbx the object whose owner has changed
     * @param int $old_owner_id the user id of the old owner
     * @param user $new_owner the new owner
     * @param user_message $msg with the user who has requested the new owner for the change log
     *                          and to report a failed write or that this user is missing
     * @return bool true if the translations have been moved
     */
    function move(sandbox|sandbox_multi $sbx, int $old_owner_id, user $new_owner, user_message $msg): bool
    {
        if ($msg->has_user_for($sbx->dsp_id())) {
            $db_trl_lst = $this->load_rows($sbx, $msg);
            foreach ($db_trl_lst[$old_owner_id] ?? [] as $lan_id => $trl) {
                if (!array_key_exists($lan_id, $db_trl_lst[$new_owner->id] ?? [])) {
                    $this->move_one($sbx, $trl, $old_owner_id, $new_owner, $msg);
                }
            }
        }
        return $msg->is_ok();
    }

    /**
     * write the standard translation of the old owner as the row of the new owner and remove the old one,
     * each with its change log entry, which names the user of the message, e.g. the admin, and not the old or new owner
     * @param sandbox|sandbox_multi $sbx the object whose owner has changed
     * @param translation $trl the standard translation of one language
     * @param int $old_owner_id the user id of the old owner
     * @param user $new_owner the new owner
     * @param user_message $msg with the requesting user and to report a failed write
     */
    private function move_one(
        sandbox|sandbox_multi $sbx,
        translation           $trl,
        int                   $old_owner_id,
        user                  $new_owner,
        user_message          $msg
    ): void
    {
        global $db_con;

        $sc = $db_con->sql_creator();
        $old_usr = new user();
        $old_usr->id = $old_owner_id;
        $qp = $this->sql_move_add($sbx, $trl, $new_owner, $sc, $msg);
        $desc = 'move translation to the owner of ' . $sbx->dsp_id();
        if ($db_con->insert($qp, $desc, $msg, new sql_message(), true)) {
            $qp = $this->sql_move_del($sbx, $trl, $old_usr, $sc, $msg);
            $db_con->delete($qp, 'move translation from the old owner of ' . $sbx->dsp_id(), $msg);
        }
    }

    /**
     * @param sandbox|sandbox_multi $sbx the object whose owner has changed
     * @param translation $trl the standard translation of one language
     * @param user $new_owner the new owner, who gets the row
     * @param sql_creator $sc with the target db_type set
     * @param user_message $msg with the requesting user for the change log
     * @return sql_par the sql function that adds the moved translation and logs it with the requesting user
     */
    function sql_move_add(
        sandbox|sandbox_multi $sbx,
        translation           $trl,
        user                  $new_owner,
        sql_creator           $sc,
        user_message          $msg
    ): sql_par
    {
        $obj = $sbx->translation_object($trl);
        $obj->set_user($new_owner);
        $empty = $obj->translation_object(new translation($trl->lan_id));
        $sc_par_lst = new sql_type_list([sql_type::LOG, sql_type::REQUESTING_USER]);
        return $obj->sql_insert_user($sc, $empty, $msg, $sc_par_lst);
    }

    /**
     * @param sandbox|sandbox_multi $sbx the object whose owner has changed
     * @param translation $trl the standard translation of one language
     * @param user $old_owner the old owner, whose row is removed
     * @param sql_creator $sc with the target db_type set
     * @param user_message $msg with the requesting user for the change log
     * @return sql_par the sql function that removes the moved translation and logs it with the requesting user
     */
    function sql_move_del(
        sandbox|sandbox_multi $sbx,
        translation           $trl,
        user                  $old_owner,
        sql_creator           $sc,
        user_message          $msg
    ): sql_par
    {
        $obj = $sbx->translation_object($trl);
        $obj->set_user($old_owner);
        $sc_par_lst = new sql_type_list([sql_type::LOG, sql_type::USER, sql_type::REQUESTING_USER]);
        return $obj->sql_delete($sc, $msg, $sc_par_lst);
    }


    /*
     * object
     */

    /**
     * @param sandbox|sandbox_multi $sbx the object that is translated
     * @param translation $trl the texts of one language
     * @return sandbox|sandbox_multi a copy of the object with only the id, the user, the language and the texts
     *                               set, which writes the user row of the language (is_translation)
     */
    function translation_object(sandbox|sandbox_multi $sbx, translation $trl): sandbox|sandbox_multi
    {
        $obj = $sbx->clone_reset(true);
        $obj->id = $sbx->id();
        $obj->lan_id = $trl->lan_id;
        $obj->set_translation($trl);
        return $obj;
    }

}
