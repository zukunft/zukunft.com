<?php

/*

    model/sandbox/sandbox_translation.php - the translations of a sandbox object
    -------------------------------------

    the texts of an object in another language than the default are the rows of that language in the user
    table of the object: the row of the owner is the standard translation and the row of another user
    exists only if it differs from the standard (docs/llm/log/2026-12-09_language_L4a.md)

    zukunft.com has two sandbox hierarchies without a common parent: sandbox (one database id
    per row e.g. a word) and sandbox_multi (a group id per row e.g. a group), so the shared
    code of both cannot live in a parent class and lives here instead like sandbox_related
    (docs/llm/log/2026-12-14_group_translation.md)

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
     *              (docs/llm/log/2026-12-09_language_L4a.md)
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
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql(sandbox|sandbox_multi $sbx, sql_creator $sc, sql_type_list $sc_par_lst): sql_par
    {
        $qp = new sql_par($sbx::class, $sc_par_lst);
        $qp->name .= sandbox::QUERY_TRANSLATIONS;
        // cloned, because the given list also names the statement
        $usr_par_lst = clone $sc_par_lst;
        $usr_par_lst->add(sql_type::USER);
        $sc->set_class($sbx::class, $usr_par_lst);
        $sc->set_name($qp->name);
        $sc->set_fields(array_merge([user_db::FLD_ID, language::FLD_ID], $sbx->translation_db_fields()));
        $sc->add_where($sbx->id_field(), $sbx->id());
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
     * @return bool true if all translations have been saved
     */
    function save(sandbox|sandbox_multi $sbx, user_message $msg): bool
    {
        $has_trl = ($sbx->trl_lst != null and !$sbx->trl_lst->is_empty());
        if ($has_trl and $sbx->id() != 0 and $sbx->is_translatable()) {
            $db_trl_lst = $this->load_rows($sbx, $msg);
            $owner_id = $this->owner_id_loaded($sbx, $msg);
            $usr_id = $sbx->get_user()->id;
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
        // the row of another user that is the same as the standard is not needed, but the standard itself always is
        $not_needed = ($trl->is_empty() or (!$is_owner and $trl->is_same($std_trl)));
        if ($not_needed) {
            if ($db_trl != null) {
                $db_obj = $sbx->translation_object($db_trl);
                $qp = $db_obj->sql_delete($sc, $msg, new sql_type_list([sql_type::LOG, sql_type::USER]));
                $db_con->delete($qp, 'remove translation of ' . $sbx->dsp_id(), $msg);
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
        }
    }

    /**
     * a translated name is unique within its language like the name in the default language:
     * a word, triple or formula within the terms of the language, which are also the verbs of the translation file,
     * any other object within the objects of its class
     * the default name of another object counts too, because a load by name in a language finds it as the fallback,
     * so a German page never shows two objects with the same name (decided 2026-12-09, docs/llm/pending.md wave 4)
     * a sandbox_multi object e.g. a group has no load by name in a language, so its translated name is not checked
     * (open question of docs/llm/log/2026-12-14_group_translation.md)
     *
     * @param sandbox|sandbox_multi $sbx the object whose translation is saved
     * @param translation $trl the texts in the language
     * @param user_message $msg to report that the name is already used by another object
     * @return bool true if no other object has this name in the language
     */
    private function name_is_free(sandbox|sandbox_multi $sbx, translation $trl, user_message $msg): bool
    {
        $result = true;
        if (($trl->name ?? '') != '' and $sbx instanceof sandbox) {
            foreach ($sbx->translated_name_check_objects() as $chk) {
                // the first object that has the name is reported
                if ($result) {
                    $chk->load_by_name_in_language($trl->name, $trl->lan_id, $msg);
                    if ($sbx->is_other_object_with_name($chk)) {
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
     * @param user_message $msg to report a failed write
     * @return bool true if the translations have been moved
     */
    function move(sandbox|sandbox_multi $sbx, int $old_owner_id, user $new_owner, user_message $msg): bool
    {
        $db_trl_lst = $this->load_rows($sbx, $msg);
        foreach ($db_trl_lst[$old_owner_id] ?? [] as $lan_id => $trl) {
            if (!array_key_exists($lan_id, $db_trl_lst[$new_owner->id] ?? [])) {
                $this->move_one($sbx, $trl, $old_owner_id, $new_owner, $msg);
            }
        }
        return $msg->is_ok();
    }

    /**
     * write the standard translation of the old owner as the row of the new owner and remove the old one,
     * each with its change log entry
     * @param sandbox|sandbox_multi $sbx the object whose owner has changed
     * @param translation $trl the standard translation of one language
     * @param int $old_owner_id the user id of the old owner
     * @param user $new_owner the new owner
     * @param user_message $msg to report a failed write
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
        $old_obj = $sbx->translation_object($trl);
        $old_obj->set_user($old_usr);
        $new_obj = $sbx->translation_object($trl);
        $new_obj->set_user($new_owner);
        $empty = $new_obj->translation_object(new translation($trl->lan_id));
        $qp = $new_obj->sql_insert_user($sc, $empty, $msg);
        $desc = 'move translation to the owner of ' . $sbx->dsp_id();
        if ($db_con->insert($qp, $desc, $msg, new sql_message(), true)) {
            $qp = $old_obj->sql_delete($sc, $msg, new sql_type_list([sql_type::LOG, sql_type::USER]));
            $db_con->delete($qp, 'move translation from the old owner of ' . $sbx->dsp_id(), $msg);
        }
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
