<?php

/*

    model/language/translation_list.php - the texts of a named object in the other languages
    -----------------------------------

    $trl_lst is the suggested var name

    a member of every named sandbox object, because every named object can be translated;
    at most one translation per language, because the json "translations" object is keyed by the
    language code_id (docs/llm/json_structure.md "Translations")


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

namespace Zukunft\ZukunftCom\main\php\cfg\language;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;

include_once paths::MODEL_LANGUAGE . 'translation.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::SHARED_ENUM . 'languages.php';
include_once paths::SHARED_ENUM . 'messages.php';

use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;

class translation_list
{

    // the translations by the database id of their language
    private array $lst = [];


    /*
     * construct and map
     */

    /**
     * set the translations from the json "translations" object of an import, which is keyed by the language code
     * a translation that cannot be mapped is reported and not added, so that the other languages are still imported
     *
     * @param mixed $json the value of the json field "translations" e.g. ["de" => ["name" => "Problem"]]
     * @param array $fields the json fields that the object can translate e.g. translation::JSON_FIELDS
     * @param string $obj_name the name of the translated object to name it in a message
     * @param user_message $msg to report an unknown language, the default language or a field that cannot be translated
     * @return bool true if every translation has been mapped
     */
    function import_mapper(mixed $json, array $fields, string $obj_name, user_message $msg): bool
    {
        // an empty json object decodes to an empty array, a json list to a non-empty list
        if (!is_array($json) or (array_is_list($json) and $json != [])) {
            $msg->add(msg_id::IMPORT_TRANSLATIONS_NOT_AN_OBJECT, [
                msg_id::VAR_NAME => $obj_name,
                msg_id::VAR_JSON_TEXT => json_encode($json)
            ]);
        } else {
            foreach ($json as $code_id => $trl_json) {
                $this->import_entry((string)$code_id, $trl_json, $fields, $obj_name, $msg);
            }
        }
        return $msg->is_ok();
    }

    /**
     * map the texts of one language of the json "translations" object
     *
     * @param string $code_id the key of the entry, which is the code of the language e.g. "de"
     * @param mixed $trl_json the texts of the language e.g. ["name" => "Problem"]
     * @param array $fields the json fields that the object can translate
     * @param string $obj_name the name of the translated object to name it in a message
     * @param user_message $msg to report the problem of the entry
     */
    private function import_entry(
        string       $code_id,
        mixed        $trl_json,
        array        $fields,
        string       $obj_name,
        user_message $msg
    ): void
    {
        global $sys;

        $lan_lst = $sys->typ_lst->lan;
        // each entry has its own message, because the languages of one object are independent of each other
        $trl_msg = $msg->clone_reset(); // merged below
        if (!$lan_lst->has_code_id($code_id)) {
            $trl_msg->add(msg_id::IMPORT_TRANSLATION_LANGUAGE_UNKNOWN, [
                msg_id::VAR_NAME => $obj_name,
                msg_id::VAR_LANGUAGE => $code_id,
                msg_id::VAR_NAME_LIST => implode(', ', $lan_lst->code_ids())
            ]);
        } elseif ($code_id == languages::DEFAULT) {
            $trl_msg->add(msg_id::IMPORT_TRANSLATION_DEFAULT_LANGUAGE, [
                msg_id::VAR_NAME => $obj_name,
                msg_id::VAR_LANGUAGE => $code_id
            ]);
        } elseif (!is_array($trl_json)) {
            $trl_msg->add(msg_id::IMPORT_TRANSLATIONS_NOT_AN_OBJECT, [
                msg_id::VAR_NAME => $obj_name,
                msg_id::VAR_JSON_TEXT => json_encode($trl_json)
            ]);
        } else {
            $trl = new translation($lan_lst->id_by_code_id($code_id));
            if ($trl->import_mapper($trl_json, $fields, $obj_name, $code_id, $trl_msg)) {
                $this->add($trl);
            }
        }
        $msg->merge($trl_msg);
    }


    /*
     * modify
     */

    /**
     * add or replace the translation of its language
     * @param translation $trl the texts of one language
     */
    function add(translation $trl): void
    {
        $this->lst[$trl->lan_id] = $trl;
    }


    /*
     * info
     */

    /**
     * @return array with the translations of this list by the language id
     */
    function lst(): array
    {
        return $this->lst;
    }

    /**
     * @param int $lan_id the database id of the language
     * @return translation|null the translation of the language or null if the list has none
     */
    function get(int $lan_id): ?translation
    {
        return $this->lst[$lan_id] ?? null;
    }

    /**
     * @return bool true if the list has no translation
     */
    function is_empty(): bool
    {
        return $this->lst == [];
    }


    /*
     * export
     */

    /**
     * add the translation of each language that a user sees: the own row of the user, else the standard
     * translation, which is the row of the owner of the object, but never the own row of another user
     *
     * @param array $db_trl_lst the translations of all users of the object by the user id and the language id
     * @param int $usr_id the id of the user who sees the translations e.g. the exporting user
     * @param int $owner_id the id of the owner of the object, whose rows are the standard translations
     */
    function add_seen_by_user(array $db_trl_lst, int $usr_id, int $owner_id): void
    {
        foreach ($db_trl_lst[$owner_id] ?? [] as $trl) {
            $this->add($trl);
        }
        // the own row of the user replaces the standard of its language
        foreach ($db_trl_lst[$usr_id] ?? [] as $trl) {
            $this->add($trl);
        }
    }

    /**
     * the json "translations" object in the format that import_mapper reads back, keyed by the code of the language
     * and sorted by the language id, so that the same translations always give the same export
     *
     * @param user_message $msg to report a field without object var, which is a program error
     * @param array $fields the json fields that the object can translate e.g. translation::JSON_FIELDS
     * @return array the texts by the language code e.g. ["de" => ["name" => "Problem"]]
     */
    function export_json(user_message $msg, array $fields): array
    {
        global $sys;

        $vars = [];
        $lst = $this->lst;
        ksort($lst);
        foreach ($lst as $lan_id => $trl) {
            $code_id = $sys->typ_lst->lan->code_id($lan_id);
            $vars[$code_id] = $trl->export_json($msg, $fields);
        }
        return $vars;
    }

}
