<?php

/*

    model/language/translation.php - the texts of a named object in one other language
    ------------------------------

    $trl is the suggested var name

    a translation holds only the text fields of the object (name, plural, description), because all other
    fields e.g. the type or the protection are the same in every language; it is saved as the row of the
    language in the user table of the object (e.g. user_words), and the row of the owner of the object is
    the standard translation (docs/llm/pending.md "the standard translation", docs/llm/json_structure.md
    "Translations")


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

include_once paths::DB . 'sql_creator.php';
include_once paths::DB . 'sql_db.php';
include_once paths::DB . 'sql_par.php';
include_once paths::DB . 'sql_par_type.php';
// sys_log.php includes sandbox.php, which includes this file via sandbox_named.php, so only its class name is used
//include_once paths::MODEL_SYSTEM . 'sys_log.php';
include_once paths::MODEL_SYSTEM . 'sys_log_db.php';
// sys_log_status.php extends type_object, which may still be in the include chain here, like language.php
//include_once paths::MODEL_SYSTEM . 'sys_log_status.php';
// user.php includes user_profile.php, which extends type_object, so like sys_log_status.php only its class name is used
//include_once paths::MODEL_USER . 'user.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::SHARED_ENUM . 'messages.php';
include_once paths::SHARED_ENUM . 'sys_log_levels.php';
include_once paths::SHARED_ENUM . 'sys_log_statuum.php';
include_once paths::SHARED . 'json_fields.php';
include_once paths::SHARED . 'library.php';

use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par_type;
use Zukunft\ZukunftCom\main\php\cfg\system\sys_log;
use Zukunft\ZukunftCom\main\php\cfg\system\sys_log_db;
use Zukunft\ZukunftCom\main\php\cfg\system\sys_log_status;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\enum\sys_log_levels;
use Zukunft\ZukunftCom\main\php\shared\enum\sys_log_statuum;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\library;

class translation
{

    // the json fields that every named object can translate; a word and a triple add the plural (word::translation_fields)
    const array JSON_FIELDS = [json_fields::NAME, json_fields::DESCRIPTION];
    // a warning of the system log with one of these statuses is done, so a new warning of the same text is written
    const array LOG_DONE_STATUS_IDS = [sys_log_statuum::RESOLVED_ID, sys_log_statuum::CLOSED_ID];
    // the name extension of the statement that finds an open warning by its text
    const string QUERY_OPEN_TEXT = 'open_text';
    // the function of the system log that writes the warning of a missing translation, e.g. to close them in a test
    const string LOG_MISSING_FUNCTION = self::class . '->log_missing';


    /*
     * object vars
     */

    // the database id of the language of the texts
    public int $lan_id;
    // the texts in the language; null if this translation does not set the field
    public ?string $name = null;
    public ?string $plural = null;
    public ?string $description = null;


    /*
     * construct and map
     */

    /**
     * @param int $lan_id the database id of the language of the texts
     */
    function __construct(int $lan_id)
    {
        $this->lan_id = $lan_id;
    }

    /**
     * set the texts of this translation from one entry of the json "translations" object
     *
     * @param array $json the texts of one language e.g. ["name" => "Problem", "description" => "..."]
     * @param array $fields the json fields that the object can translate e.g. translation::JSON_FIELDS
     * @param string $obj_name the name of the translated object to name it in a message
     * @param string $code_id the code of the language as given in the json e.g. "de"
     * @param user_message $msg to report a field that cannot be translated
     * @return bool true if every field of the entry has been mapped
     */
    function import_mapper(
        array        $json,
        array        $fields,
        string       $obj_name,
        string       $code_id,
        user_message $msg
    ): bool
    {
        foreach ($json as $fld => $txt) {
            if (!in_array($fld, $fields, true) or !is_string($txt)) {
                $msg->add(msg_id::IMPORT_TRANSLATION_FIELD_NOT_ALLOWED, [
                    msg_id::VAR_FIELD_NAME => (string)$fld,
                    msg_id::VAR_NAME => $obj_name,
                    msg_id::VAR_LANGUAGE => $code_id,
                    msg_id::VAR_NAME_LIST => implode(', ', $fields)
                ]);
            } else {
                $this->set_text($fld, $txt);
            }
        }
        return $msg->is_ok();
    }

    /**
     * remove the text of one field, so that the text in the default language is shown again;
     * null, because mysql would show an empty text as the text in the language
     *
     * @param string $fld the json field e.g. json_fields::DESCRIPTION
     */
    function clear_text(string $fld): void
    {
        $this->set_text($fld, null);
    }

    /**
     * @param string $fld the json field e.g. json_fields::NAME
     * @param string|null $txt the text in the language or null if this translation does not set the field
     */
    private function set_text(string $fld, ?string $txt): void
    {
        if ($fld == json_fields::NAME) {
            $this->name = $txt;
        } elseif ($fld == json_fields::PLURAL) {
            $this->plural = $txt;
        } elseif ($fld == json_fields::DESCRIPTION) {
            $this->description = $txt;
        } else {
            log_err('the translation field ' . $fld . ' has passed the field check, but has no object var');
        }
    }


    /*
     * info
     */

    /**
     * @return bool true if no text is set, which removes the translation of the user
     */
    function is_empty(): bool
    {
        $all_texts = implode('', [$this->name, $this->plural, $this->description]);
        return $all_texts == '';
    }

    /**
     * @param translation|null $trl the translation to compare with e.g. the standard translation of the owner
     * @return bool true if both have the same texts, so the given one makes this translation unneeded
     */
    function is_same(?translation $trl): bool
    {
        $result = false;
        if ($trl != null) {
            $result = ($this->name === $trl->name
                and $this->plural === $trl->plural
                and $this->description === $trl->description);
        }
        return $result;
    }

    /**
     * @param translation|null $std the standard translation, whose text is shown for a field that this one does not set
     * @return bool true if the user sees the same texts without this translation, so it is not needed
     */
    function is_covered_by(?translation $std): bool
    {
        $name_covered = $this->is_text_covered($this->name, $std?->name);
        $plural_covered = $this->is_text_covered($this->plural, $std?->plural);
        $description_covered = $this->is_text_covered($this->description, $std?->description);
        return ($name_covered and $plural_covered and $description_covered);
    }

    /**
     * @param string|null $own the text of this translation for one field
     * @param string|null $std the text of the standard translation for the same field
     * @return bool true if this translation does not set the field or sets the same text as the standard
     */
    private function is_text_covered(?string $own, ?string $std): bool
    {
        return (($own ?? '') == '' or $own === $std);
    }


    /*
     * missing translation
     */

    /**
     * write a name that is shown in the default language, because it has no translation, once to the system log,
     * so that the missing translations can be listed and fixed; once also over many requests, because the
     * dedup of log_msg holds only for one request: no new entry while an open entry of the same text exists
     *
     * @param string $class the class of the object e.g. word::class
     * @param string $name the name of the object in the default language
     * @param user_message $msg with the language of the request and to report a failed read of the system log
     */
    function log_missing(string $class, string $name, user_message $msg): void
    {
        global $db_con;
        global $mtr;
        global $sys;

        $lib = new library();
        $txt = $lib->msg_var_text([[msg_id::TRANSLATION_MISSING, [
            msg_id::VAR_CLASS_NAME => $lib->class_to_name($class),
            msg_id::VAR_NAME => $name,
            msg_id::VAR_LANGUAGE => $sys->typ_lst->lan->code_id($this->lan_id)
        ]]], $mtr);
        $qp = $this->load_sql_open_log($db_con->sql_creator(), $txt);
        $db_row = $db_con->get1($qp, $msg);
        if ($db_row === null or $db_row === []) {
            // forced, so that the gap in the data is written also if the log level is raised (text_log::LOG_LEVEL);
            // with the system user, because the gap is in the data and not caused by the user of the request, who
            // would be referenced by the log entry, so that e.g. the guest user of an ip could not be removed
            // the virtual system user, because it needs no database read (log 2026-12-12_log_function_user.md)
            log_msg($txt, '', sys_log_levels::WARNING_ID, self::LOG_MISSING_FUNCTION, '', user::system(), true);
        }
    }

    /**
     * create the sql statement to find a warning of the system log that is not yet resolved by its text
     *
     * @param sql_creator $sc with the target db_type set
     * @param string $txt the complete text of the warning
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_open_log(sql_creator $sc, string $txt): sql_par
    {
        $qp = new sql_par(sys_log::class);
        $qp->name .= self::QUERY_OPEN_TEXT;
        $sc->set_class(sys_log::class);
        $sc->set_name($qp->name);
        $sc->set_fields([]);
        $sc->add_where(sys_log_db::FLD_TEXT, $txt);
        $sc->add_where(sys_log_status::FLD_ID, implode(',', self::LOG_DONE_STATUS_IDS), sql_par_type::CONST_NOT_IN);
        $qp->sql = $sc->sql();
        $qp->par = $sc->get_par();
        return $qp;
    }


    /*
     * export
     */

    /**
     * the texts of this translation as one entry of the json "translations" object, which import_mapper reads back:
     * each field that the object can translate and that this translation sets, also an empty text like the import
     *
     * @param user_message $msg to report a field without object var, which is a program error
     * @param array $fields the json fields that the object can translate e.g. translation::JSON_FIELDS
     * @return array the texts by the json field e.g. ["name" => "Problem"]
     */
    function export_json(user_message $msg, array $fields): array
    {
        $vars = [];
        foreach ($fields as $fld) {
            $txt = $this->text($fld, $msg);
            if (is_string($txt)) {
                $vars[$fld] = $txt;
            }
        }
        return $vars;
    }

    /**
     * @param string $fld the json field e.g. json_fields::NAME
     * @param user_message $msg to report a field without object var
     * @return string|null the text of the field in the language or null if this translation does not set it
     */
    private function text(string $fld, user_message $msg): ?string
    {
        $txt = null;
        if ($fld == json_fields::NAME) {
            $txt = $this->name;
        } elseif ($fld == json_fields::PLURAL) {
            $txt = $this->plural;
        } elseif ($fld == json_fields::DESCRIPTION) {
            $txt = $this->description;
        } else {
            log_err_msg('the translation field ' . $fld . ' has no object var to export', $msg);
        }
        return $txt;
    }

}
