<?php

/*

    model/group/group.php - a combination of a word list and a triple_list
    ---------------------

    $grp is the suggested var name

    the prime group is designed to be useful for normal values e.g. the number of inhabitants in Zurich 2023
    the index group is designed to be useful for structured values e.g.
    the index big group is designed to be useful for highly structured values e.g. the ISIN as a 48-bit value with up to 65k fields (because each field can be a triple a multi dimensional tables can be store with index big)

    TODO Prio 2 add index and index big tables
    TODO Prio 2 remove the fields word_ids, triple_ids and id_order
    TODO Prio 2 rename to group (and element_group to combination)
    TODO Prio 2 move name and description to user_groups
    TODO Prio 3 use 32 bit key for the phrase_id (and prepare a 64 bit key in needed)
    TODO Prio 3 use 512 bit key for phrase groups for up to 16 phrases
    TODO Prio 3 prepare a 4096 key for long phrase groups up to 64 phrases

    a kind of phrase list, but separated into two different lists

    a phrase group is always an unsorted list of phrases and is used to select a value
    for the selection the phrases are always connected with AND
    for an OR selection a parent phrase should be use (or a temp phrase is created)
    if the order of phrases is relevant, they should be ordered by creating new phrases


    phrase groups are not part of the user sandbox, because this is a kind of hidden layer
    The main intention for word groups is to save space and execution time

    The main sections of this object are
    - db const:          const for the database link
    - object vars:       the variables of this word object
    - construct and map: including the mapping of the db row to this word object
    - api:               create an api array for the frontend and set the vars based on a frontend api message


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

namespace Zukunft\ZukunftCom\main\php\cfg\group;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;

include_once paths::MODEL_CONST . 'def.php';
include_once paths::SHARED_ENUM . 'messages.php';
include_once paths::DB . 'sql.php';
include_once paths::DB . 'sql_creator.php';
include_once paths::DB . 'sql_db.php';
include_once paths::DB . 'sql_field_default.php';
include_once paths::DB . 'sql_field_type.php';
include_once paths::DB . 'sql_message.php';
include_once paths::DB . 'sql_par.php';
include_once paths::DB . 'sql_par_field_list.php';
include_once paths::DB . 'sql_par_type.php';
include_once paths::DB . 'sql_type.php';
include_once paths::DB . 'sql_type_list.php';
include_once paths::EXPORT . 'export_type_list.php';
include_once paths::MODEL_HELPER . 'data_object.php';
include_once paths::MODEL_HELPER . 'db_object_multi.php';
// loaded via word_db.php; language.php extends type_object, which may still be in the include chain here
//include_once paths::MODEL_LANGUAGE . 'language.php';
include_once paths::MODEL_LANGUAGE . 'translation.php';
include_once paths::MODEL_LOG . 'change.php';
include_once paths::MODEL_PHRASE . 'phr_ids.php';
include_once paths::MODEL_PHRASE . 'phrase.php';
include_once paths::MODEL_PHRASE . 'phrase_list.php';
include_once paths::MODEL_RESULT . 'result.php';
include_once paths::MODEL_SANDBOX . 'sandbox_multi.php';
include_once paths::MODEL_SANDBOX . 'sandbox_translation.php';
include_once paths::MODEL_SANDBOX . 'sandbox_value.php';
include_once paths::MODEL_USER . 'user.php';
include_once paths::MODEL_USER . 'user_db.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::MODEL_VALUE . 'value.php';
include_once paths::MODEL_VALUE . 'value_base.php';
include_once paths::MODEL_WORD . 'word.php';
include_once paths::SHARED_CONST . 'groups.php';
include_once paths::SHARED_ENUM . 'languages.php';
include_once paths::SHARED_HELPER . 'Message.php';
include_once paths::SHARED_TYPES . 'api_type_list.php';
include_once paths::SHARED . 'json_fields.php';
include_once paths::SHARED . 'library.php';
include_once paths::SHARED_CONST_FIELDS . 'fields.php';
include_once paths::SHARED_CONST_FIELDS . 'group_fields.php';

use Zukunft\ZukunftCom\main\php\cfg\const\def;
use Zukunft\ZukunftCom\main\php\cfg\db\sql;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_field_default;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_field_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_message;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par_field_list;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type_list;
use Zukunft\ZukunftCom\main\php\cfg\export\export_type_list;
use Zukunft\ZukunftCom\main\php\cfg\helper\data_object;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_object_multi;
use Zukunft\ZukunftCom\main\php\cfg\language\language;
use Zukunft\ZukunftCom\main\php\cfg\language\translation;
use Zukunft\ZukunftCom\main\php\cfg\log\change;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phr_ids;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\cfg\result\result;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_multi;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_translation;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_value;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_db;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\shared\const\groups;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\helper\Message;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\types\api_type_list;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\group_fields;

class group extends sandbox_multi
{

    /*
     * db const
     */

    // forward the const to enable usage of $this::CONST_NAME
    const array FLD_NAMES = group_db::FLD_NAMES;
    // the language in the key of the user tables (see sql_creator::has_language_key)
    const array FLD_LST_MUST_BUT_USER_CAN_CHANGE = group_db::FLD_LST_MUST_BUT_USER_CAN_CHANGE;


    /*
     * object vars
     */

    // database fields
    private phrase_list $phr_lst; // the phrase list object
    public ?string $name;         // maybe later the user should have the possibility to overwrite the generic name, but this is not user at the moment
    public ?string $description;  // the automatically created generic name for the word group, used for a quick display of values

    // true if the object has been saved in the database
    // needed for groups because neither last_update like for values and results can be used
    // nor can the database sequence id be used that indicates the status e.g. for named objects
    private bool $is_saved;


    /*
     * construct and map
     */

    /**
     * set the user which is needed in all cases
     * @param user $usr the user who requested to see this phrase group
     */
    function __construct(user $usr, int|string $id = 0, array $prh_names = [])
    {
        parent::__construct($usr);

        $this->reset();

        // the id is an integer or a text key, so it is checked for being given and not by a number compare
        if ($id != 0 and $id != '') {
            $this->set_id($id);
        }
        $this->add_phrase_names($prh_names);
    }

    function reset(bool $keep_user = false): void
    {
        $this->set_id(0);
        $this->name = null;
        $this->description = null;
        $this->phr_lst = new phrase_list($this->get_user());
        $this->is_saved = false;
        // like sandbox_multi::reset, which this reset does not call
        $this->usr_cfg_id = null;
        $this->lan_id = languages::DEFAULT_ID;
        $this->trl_lst = null;
        $this->db_trl_lst = null;
        $this->sbx_trl = null;
    }

    /**
     * map the database fields to one db row to this phrase group object
     *
     * @param array|null $db_row with the data directly from the database
     * @param string $id_fld the name of the id field
     * @return bool true if one phrase group is found
     */
    function row_mapper(?array $db_row, user_message $msg, string $id_fld = ''): bool
    {
        $result = false;
        if ($db_row !== false and $db_row !== null and $db_row !== []) {
            $this->set_id(0);
            if (array_key_exists(group_fields::FLD_ID, $db_row)) {
                $this->set_id($db_row[group_fields::FLD_ID]);
                $grp_id = new group_id();
                $phr_ids = new phr_ids($grp_id->get_array($db_row[group_fields::FLD_ID]));
                $this->load_lst($msg, $phr_ids);
                $result = true;
            }
        }
        if ($result) {
            $this->name = $db_row[group_fields::FLD_NAME];
            $this->description = $db_row[fields::FLD_DESCRIPTION];
            $this->is_saved = true;
            // a load by name selects neither the owner nor the user row
            if (array_key_exists(user_db::FLD_ID, $db_row)) {
                $this->set_owner_id($db_row[user_db::FLD_ID]);
            }
            $this->usr_cfg_id = null;
            if (($db_row[sql_db::USER_PREFIX . group_fields::FLD_ID] ?? null) !== null) {
                $this->usr_cfg_id = $this->get_user()->id();
            }
        }
        // report if the database row has been found and mapped and not the message state,
        // because e.g. load() decides based on this return value if the phrase list needs
        // to be filled from the id (a group has a database row only if e.g. a user has
        // named the group, so a missing row is a normal case and not an error)
        return $result;
    }

    /**
     * map the standard row of a group (load_standard) with the name and the description that its query selects,
     * so that the save compares a request with the stored texts and not with none, e.g. to remove the
     * own name of a user that matches the standard name again
     *
     * @param array|null $db_row with the data directly from the database
     * @param user_message $msg an earlier error stops the mapping
     * @param string $ext the table type e.g. to indicate if the id is int
     * @param bool $load_std true if only the standard row is loaded
     * @param bool $allow_usr_protect false for the standard protection settings of the default object
     * @param string $id_fld the name of the id field
     * @param bool $one_id_fld false if the database id is based on more than one field
     * @return bool true if the row has been mapped
     */
    function row_mapper_sandbox_multi(
        ?array       $db_row,
        user_message $msg,
        string       $ext,
        bool         $load_std = false,
        bool         $allow_usr_protect = true,
        string       $id_fld = '',
        bool         $one_id_fld = true
    ): bool
    {
        $result = parent::row_mapper_sandbox_multi($db_row, $msg, $ext, $load_std, $allow_usr_protect, $id_fld, $one_id_fld);
        if ($result and array_key_exists(group_fields::FLD_NAME, $db_row)) {
            $this->name = $db_row[group_fields::FLD_NAME];
        }
        if ($result and array_key_exists(fields::FLD_DESCRIPTION, $db_row)) {
            $this->description = $db_row[fields::FLD_DESCRIPTION];
        }
        return $result;
    }

    /**
     * map a group api json to this model group object
     * similar to the import_obj function but using the database id instead of names as the unique key
     * @param array $api_json the api array with the group values that should be mapped
     * @param user_message $msg the message for the user why the action has failed and a suggested solution
     * @return bool true if the mapping has been completed successfully
     */
    function api_mapper(array $api_json, user_message $msg): bool
    {
        parent::api_mapper($api_json, $msg);

        if (array_key_exists(json_fields::ID, $api_json)) {
            $this->set_id($api_json[json_fields::ID]);
        }
        if (array_key_exists(json_fields::NAME, $api_json)) {
            $this->set_name($api_json[json_fields::NAME]);
        }
        if (array_key_exists(json_fields::DESCRIPTION, $api_json)) {
            $this->set_description($api_json[json_fields::DESCRIPTION]);
        }

        return $msg->is_ok();
    }


    /*
     * api
     */

    /**
     * create an array for the api json message
     * differs from the export array by using the internal id instead of the names
     * @param api_type_list|array $typ_lst configuration for the api message e.g. if phrases should be included
     * @param user_message $msg to collect the mapping problems for the requesting user
     * @param user|null $usr the user for whom the api message should be created which can differ from the session user
     * @return array the filled array used to create the api json message to the frontend
     */
    function api_json_array(api_type_list|array $typ_lst, user_message $msg, user|null $usr = null): array
    {
        if (is_array($typ_lst)) {
            $typ_lst = new api_type_list($typ_lst);
        }
        if ($this->is_excluded() and !$typ_lst->test_mode()) {
            $vars = [];
            $vars[json_fields::ID] = $this->id();
            $vars[json_fields::EXCLUDED] = true;
        } else {
            $vars = parent::api_json_array($typ_lst, $msg, $usr);
            $vars[json_fields::ID] = $this->id();
            if ($this->name != null or !$typ_lst->include_phrases() or $typ_lst->phrase_names()) {
                $vars[json_fields::NAME] = $this->name();
            }
            if ($this->get_description() != null) {
                $vars[json_fields::DESCRIPTION] = $this->get_description();
            }
            if ($typ_lst->include_phrases() or $typ_lst->phrase_names()) {
                $phr_lst = $this->phrase_list();
                $vars[json_fields::PHRASES] = $phr_lst->api_json_array($typ_lst, $msg);
            }

        }

        return $vars;
    }


    /*
     * set and get
     */

    /**
     * set the phrase list of this group
     * and return the unique database id of this group
     * @param phrase_list $phr_lst sorted list of phrases for this group
     * @return int|string $id either a 62-bit int, a 512-bit id with 16 phrase ids or a text with more than 16 +/- separated 6 char alpha_num coded phrase ids using the compact text key e.g. "0U+0X+3-" (see docs/llm/group_id.md)
     */
    function set_phrase_list(phrase_list $phr_lst): int|string
    {
        $this->phr_lst = $phr_lst;
        return $this->set_id_from_phrase_list($phr_lst);
    }

    /**
     * set the phrases and the id that has already been computed from their ids, e.g. by a list load
     * for many groups at once (sandbox_value_list::set_phrases), which saves the sort of the phrase objects
     *
     * @param phrase_list $phr_lst the phrases of this group
     * @param int|string $id the group id of these phrases from group_id::get_id_by_ids
     * @return void
     */
    function set_phrase_list_with_id(phrase_list $phr_lst, int|string $id): void
    {
        $this->phr_lst = $phr_lst;
        $this->set_id($id);
    }

    /**
     * set the phrase list based in the group id
     * @param int|string $id the group id that should be used to set the phrase list
     * @param phrase_list|null $phr_lst_in list of the phrases already loaded to reduce traffic
     * @return bool true if the list has be set successfully
     */
    function set_phrase_list_by_id(int|string $id, user_message $msg, ?phrase_list $phr_lst_in = null): bool
    {
        $grp_id = new group_id();
        $phr_ids = new phr_ids($grp_id->get_array($id));
        $phr_lst = new phrase_list($this->get_user());
        if ($phr_lst->load_names_by_ids($phr_ids, $msg, $phr_lst_in)) {
            $this->set_phrase_list($phr_lst);
            return true;
        } else {
            return false;
        }

    }

    /**
     * set the unique database id of this group
     * @param int|string $id either a 62-bit int, a 512-bit id with 16 phrase ids or a text with more than 16 +/- separated 6 char alpha_num coded phrase ids
     */
    function set_id(int|string $id): void
    {
        $this->id = $id;
    }

    /**
     * set the user given name for this group
     * @param string $name the name as given by the user
     * @return void
     */
    function set_name(string $name = ''): void
    {
        if ($name != '') {
            $this->name = $name;
        } else {
            if ($this->has_phrase_list()) {
                $this->name = implode(',', $this->phr_lst->names());
            } else {
                log_warning('name of phrase group ' . $this->dsp_id() . ' missing');
            }
        }
    }

    function set_description(string $description): void
    {
        $this->description = $description;
        $this->is_saved = false;
    }

    /**
     * @return string|null the description of the value, which is the description of the phrase group
     */
    function get_description(): ?string
    {
        return $this->description;
    }

    /**
     * @return bool true if the group has a description that is not empty
     */
    function has_description(): bool
    {
        return ($this->description !== null and $this->description !== '');
    }

    function phrase_list(): phrase_list
    {
        return $this->phr_lst;
    }

    /**
     * @return bool true if the phrase list matches the id and updated
     */
    function has_phrase_list(): bool
    {
        if ($this->phr_lst->count() > 0) {
            return true;
        } else {
            return false;
        }
    }


    /**
     * @return int|string either a 62-bit int or the compact text key e.g. "0U+0X+3-" (see docs/llm/group_id.md)
     * the internal null value is used to detect if database saving has been tried
     */
    function id(): int|string
    {
        if (is_numeric($this->id)) {
            return (int)$this->id;
        } else {
            return $this->id;
        }
    }

    /**
     * @return array with the ids of this group
     */
    function id_lst(): array
    {
        $grp_id = new group_id();
        // the same id as for the table selection, because these ids are the key fields
        // of the table that table_type() selects (see id_or_phrase_list_id)
        return $grp_id->get_array($this->id_or_phrase_list_id());
    }

    /**
     * @return array with the numbered names of this group
     */
    function id_names(bool $all = false, int $max = group_id::PRIME_PHRASES_STD): array
    {
        $name_lst = array();
        $grp_id = new group_id();
        if ($all) {
            for ($pos = 1; $pos <= $max; $pos++) {
                $name_lst[] = phrase::FLD_ID . '_' . $pos;
            }
        } else {
            $pos = 1;
            foreach ($grp_id->get_array($this->id()) as $id) {
                $name_lst[] = phrase::FLD_ID . '_' . $pos;
                $pos++;
            }
        }
        return $name_lst;
    }

    /**
     * @return sql_par_field_list with the id field or fields of this group
     */
    function id_fvt(user_message $msg): sql_par_field_list
    {
        $fvt_lst = new sql_par_field_list();
        if ($this->is_prime()) {
            $grp_id = new group_id();
            $pos = 1;
            // TODO Prio 2 set the id in the group id once to reduce the number of array creation calls
            if ($grp_id->is_valid($this->id())) {
                foreach ($grp_id->get_array($this->id()) as $id) {
                    $name = phrase::FLD_ID . '_' . $pos;
                    $fvt_lst->add_field($name, $id, sql_field_type::INT_SMALL);
                    $pos++;
                }
            } else {
                $msg->add(msg_id::MANDATORY_GROUP_ID_MISSING, [
                    msg_id::VAR_VALUE => $this->dsp_id_and_phrases()
                ]);
            }
        } else {
            if ($this->is_big()) {
                $fvt_lst->add_field(group_fields::FLD_ID, $this->id(), sql_field_type::TEXT);
            } else {
                $fvt_lst->add_field(group_fields::FLD_ID, $this->id(), sql_field_type::KEY_512);
            }
        }
        return $fvt_lst;
    }

    function id_fvt_main(user_message $msg): sql_par_field_list
    {
        $fvt_lst = new sql_par_field_list();
        $grp_id = new group_id();
        $pos = 1;
        // TODO Prio 2 set the id in the group id once to reduce the number of array creation calls
        if ($grp_id->is_valid($this->id())) {
            foreach ($grp_id->get_array($this->id()) as $id) {
                $name = phrase::FLD_ID . '_' . $pos;
                $fvt_lst->add_field($name, $id, sql_field_type::INT_SMALL);
                $pos++;
            }
        } else {
            $msg->add(msg_id::MANDATORY_GROUP_ID_MISSING, [
                msg_id::VAR_VALUE => $this->dsp_id_and_phrases()
            ]);
        }
        return $fvt_lst;
    }

    /**
     * @return string the group identification plus the phrase ids for the missing group id
     *                message, because dsp_id() hides the phrases if the group name is set
     */
    private function dsp_id_and_phrases(): string
    {
        return $this->dsp_id() . ' with phrase ids ' . implode(',', $this->phrase_list()->id_lst());
    }

    /**
     * get the table name extension for value, result and group tables
     * depending on the number of phrases a different table for value and results is used
     * for faster searching
     *
     * @param bool $with_phrase_count false if the number of phrases are not relevant e.g. even for prime tables
     * @return string the extension for the table name based on the id
     */
    function table_extension(bool $with_phrase_count = true): string
    {
        $grp_id = new group_id();
        return $grp_id->table_extension($this->id_or_phrase_list_id(), $with_phrase_count);
    }

    /**
     *
     * @return sql_type the table type based on the id e.g. "MOST" for a group with 5 to 16 phrases
     */
    function table_type(): sql_type
    {
        $grp_id = new group_id();
        return $grp_id->table_type($this->id_or_phrase_list_id());
    }

    /**
     * set the unique database id of this group
     * @param phrase_list $phr_lst sorted list of phrases for this group
     * @return int|string $id either a 62-bit int, a 512-bit id with 16 phrase ids or a text with more than 16 +/- separated 6 char alpha_num coded phrase ids using the compact text key e.g. "0U+0X+3-" (see docs/llm/group_id.md)
     */
    function set_id_from_phrase_list(phrase_list $phr_lst): int|string
    {
        $grp_id = new group_id();
        $this->set_id($grp_id->get_id($phr_lst));
        return $this->id();
    }

    /**
     * @return bool if the id of the group is valid: the 64-bit integer of a prime group or a not empty text key,
     *              which is never compared with a number (see db_object_multi::is_id_set)
     */
    function is_id_set(): bool
    {
        return ($this->id() != 0 and $this->id() != '');
    }

    /**
     * create a clone and update the name (mainly used for unit testing)
     *
     * @param string $name the target name
     * @return $this a clone with the name changed
     */
    function renamed(string $name): group
    {
        $obj_cpy = clone $this;
        $obj_cpy->set_name($name);
        return $obj_cpy;
    }

    /**
     * @return string the field name of the name db field as a function for complex overwrites
     */
    function name_field(): string
    {
        return group_fields::FLD_NAME;
    }

    /**
     * @return group this object to match the related value and result functions
     */
    function grp(): group
    {
        return $this;
    }


    /*
     * translation
     */

    // the load, save and ownership change of the translations are in sandbox_translation,
    // which uses the name and the description of a group given here
    // (docs/llm/dev-log/2026-12-14_group_translation.md)

    /**
     * @return array the json fields of the texts of a group that can be translated: the name and the description
     */
    function translation_fields(): array
    {
        return translation::JSON_FIELDS;
    }

    /**
     * set the name and the description of this group from a translation
     * @param translation $trl the texts of one language
     */
    function set_translation(translation $trl): void
    {
        $this->name = $trl->name;
        $this->description = $trl->description;
    }

    /**
     * @param array $db_row a row of load_sql_translations
     * @return translation the name and the description of the row
     */
    function translation_from_row(array $db_row): translation
    {
        $trl = new translation($db_row[language::FLD_ID]);
        $trl->name = $db_row[group_fields::FLD_NAME];
        $trl->description = $db_row[fields::FLD_DESCRIPTION];
        return $trl;
    }

    /**
     * @return array the database fields of the texts of a group that can be translated
     */
    function translation_db_fields(): array
    {
        return [group_fields::FLD_NAME, fields::FLD_DESCRIPTION];
    }

    /**
     * @return string the field whose change log entry names a removed row: the name,
     *                but the description of a translation without name
     */
    function translation_log_field(): string
    {
        $fld = group_fields::FLD_NAME;
        if ($this->is_translation() and $this->name_given() == '' and $this->has_description()) {
            $fld = fields::FLD_DESCRIPTION;
        }
        return $fld;
    }

    /**
     * @return string|null the text that the change log entry of a removed row shows: for a translation the
     *                     given name, because the name generated from the phrases is not part of its row
     */
    function translation_log_text(): ?string
    {
        $txt = $this->name();
        if ($this->translation_log_field() == fields::FLD_DESCRIPTION) {
            $txt = $this->description;
        } elseif ($this->is_translation()) {
            $txt = $this->name_given();
        }
        return $txt;
    }


    /*
     * info
     */

    /**
     * @return bool true if the group has been at least once saved to the database
     */
    function is_saved(): bool
    {
        return $this->is_saved;
    }

    /**
     * mark that the group has been saved and that the object matches the db entry
     */
    function set_saved(): void
    {
        $this->is_saved = true;
    }

    /**
     * @return bool true if the group has more than its phrases, so that the save of its value must save the group too:
     *              a name given by a user, a description, also an empty one that clears it, or a translation
     */
    function has_texts(): bool
    {
        return ($this->name_given() != '' or $this->description !== null or $this->has_translations());
    }

    /**
     * check if the group can be held in a list e.g. of an import: the key of a group in a list is its name,
     * given by a user or generated from the phrases, because the id needs the database ids of all phrases,
     * which are not yet known in an import (db_ready checks the id)
     * @param user_message|Message $msg including suggested solutions if something is missing e.g. the user
     * @return bool true if the group has a name and a user
     */
    function can_be_ready(user_message|Message $msg): bool
    {
        if ($this->name() == '') {
            $msg->add_id(msg_id::ID_AND_NAME_MISSING);
        }
        if ($this->get_user() == null) {
            $msg->add(msg_id::USER_MISSING, [msg_id::VAR_NAME => $this->dsp_id()]);
        }
        return $msg->is_ok();
    }

    /**
     * Create an object where only the vars are set
     * where the var of this object differs from the var of the given object.
     *
     * @param group|sandbox_multi|db_object_multi $std_obj the norm object as saved in the database
     * @param group|sandbox_multi|db_object_multi $result empty clone of the target user object
     * @return group|sandbox_multi|db_object_multi the object where only the vars are set that are changed compared to the given $obj
     */
    function delta(
        group|sandbox_multi|db_object_multi $std_obj,
        group|sandbox_multi|db_object_multi $result
    ): group|sandbox_multi|db_object_multi
    {
        parent::delta($std_obj, $result);
        if ($std_obj->name !== $this->name) {
            $result->name = $this->name;
        }
        if ($std_obj->description !== $this->description) {
            $result->description = $this->description;
        }
        return $result;
    }


    /*
     * sql create
     */

    /**
     * the sql statement to create the group tables
     *
     * @param sql_creator $sc with the target db_type set
     * @return string the sql statement to create the table
     */
    function sql_table(sql_creator $sc): string
    {
        return $this->sql_creator($sc)[0];
    }

    /**
     * the sql statements to create all indices for the group tables used to store the group name changes of a user
     *
     * @param sql_creator $sc with the target db_type set
     * @return string the sql statement to create the indices
     */
    function sql_index(sql_creator $sc): string
    {
        return $this->sql_creator($sc)[1];
    }

    /**
     * the sql statements to create all foreign keys for the group tables used to store the group name changes of a user
     *
     * @param sql_creator $sc with the target db_type set
     * @return string the sql statement to create the foreign keys
     */
    function sql_foreign_key(sql_creator $sc): string
    {
        return $this->sql_creator($sc)[2];
    }

    /**
     * the sql statements to truncate the group tables
     *
     * @param sql_creator $sc with the target db_type set
     * @return string the sql statement to create the table
     */
    function sql_truncate(sql_creator $sc): string
    {
        return $this->sql_creator($sc)[3];
    }

    /**
     * the sql statements to create:
     * 0 => the group tables
     * 1 => all indices for the group tables used to store the group name changes of a user
     * 1 => all foreign keys for the group tables used to store the group name changes of a user
     *
     * @param sql_creator $sc with the target db_type set
     * @return array the sql statement to create the table
     */
    private function sql_creator(sql_creator $sc): array
    {
        $sql = $sc->sql_separator();
        $sql_index = $sc->sql_separator();
        $sql_foreign = $sc->sql_separator();
        $sql_truncate = '';
        $sql_lst = [$sql, $sql_index, $sql_foreign, $sql_truncate];
        $sql_lst = $this->sql_one_tbl($sc, new sql_type_list([sql_type::MOST]), sandbox_value::FLD_KEY, group_db::TBL_COMMENT, $sql_lst);
        $sql_lst = $this->sql_one_tbl($sc, new sql_type_list([sql_type::MOST, sql_type::USER]), sandbox_value::FLD_KEY_USER, group_db::TBL_COMMENT, $sql_lst);
        $sql_lst = $this->sql_one_tbl($sc, new sql_type_list([sql_type::PRIME]), group_db::FLD_KEY_PRIME, group_db::TBL_COMMENT_PRIME, $sql_lst);
        $sql_lst = $this->sql_one_tbl($sc, new sql_type_list([sql_type::PRIME, sql_type::USER]), group_db::FLD_KEY_PRIME_USER, group_db::TBL_COMMENT_PRIME, $sql_lst);
        $sql_lst = $this->sql_one_tbl($sc, new sql_type_list([sql_type::BIG]), sandbox_value::FLD_KEY_BIG, group_db::TBL_COMMENT_BIG, $sql_lst);
        return $this->sql_one_tbl($sc, new sql_type_list([sql_type::BIG, sql_type::USER]), sandbox_value::FLD_KEY_BIG_USER, group_db::TBL_COMMENT_BIG, $sql_lst);
    }

    /**
     * add the sql statements for one table to the given array of sql statements
     * @param sql_creator $sc the sql creator object with the target db_type set
     * @param sql_type_list $sc_par_lst of parameters for the sql creation
     * @param array $key_fld with the parameter for the table primary key field
     * @param string $tbl_comment the comment for the table in the sql statement
     * @param array $sql_lst the list with the sql statements created until now
     * @return array the list of sql statements including the statements created by this function call
     */
    private function sql_one_tbl(
        sql_creator   $sc,
        sql_type_list $sc_par_lst,
        array         $key_fld,
        string        $tbl_comment,
        array         $sql_lst
    ): array
    {
        $sc->set_class($this::class, $sc_par_lst);
        $fields = array_merge($key_fld, sandbox_value::FLD_ALL_OWNER, group_db::FLD_LST_USER_CAN_CHANGE);
        $usr_tbl = $sc_par_lst->is_usr_tbl();
        if ($usr_tbl) {
            $fields = array_merge(
                $key_fld,
                sandbox_value::FLD_ALL_CHANGER,
                group_db::FLD_LST_MUST_BUT_USER_CAN_CHANGE,
                group_db::FLD_LST_USER_CAN_CHANGE);
        }
        $sql_lst[0] .= parent::sql_table_create($sc, $sc_par_lst, $fields, $tbl_comment);
        $sql_lst[1] .= parent::sql_index_create($sc, $sc_par_lst, $fields);
        $sql_lst[2] .= parent::sql_foreign_key_create($sc, $sc_par_lst, $fields);
        $sql_lst[3] .= parent::sql_truncate_create($sc, $sc_par_lst);
        return $sql_lst;
    }


    /*
     * load
     */

    /**
     * TODO Prio 2 move (and other functions) to db_object and rename the existing db_object to db_id_object
     * just set the class name for the user sandbox function
     * load a word object by database id
     * @param int|string $id the id of the group
     * @param ?sql_type $typ for group this field is not used
     * @return int|string the id of the object found and zero if nothing is found
     */
    function load_by_id(
        int|string   $id,
        user_message $msg, ?sql_type $typ = null
    ): int|string
    {
        global $db_con;

        log_debug($id);
        // remember the requested id, because a group id encodes the phrase ids, so even
        // without a database row (a group row is only saved if e.g. a user has named the
        // group) the load fills the phrase list decoded from the requested id
        $this->set_id($id);
        // the name and the description in the language of the request like sandbox::load_by_id
        $sc = $db_con->sql_creator();
        $sc->set_language($msg->lan_id);
        $qp = $this->load_sql_by_id($sc, $id);
        return $this->load($qp, $msg);
    }

    /**
     * load a group object from the database selected by the group name
     * @param string $name the id of the group
     * @return int|string the id of the object found and zero if nothing is found
     */
    function load_by_name(string $name, user_message $msg): int|string
    {
        global $db_con;

        log_debug($name);
        // reset the id first, so that on a reused group object a name miss is reported with
        // id 0 and not with the stale id of the previous load (a found row sets the id again
        // in the row mapper; unlike load_by_id no requested id is known for a name load)
        $this->set_id(0);
        $qp = $this->load_sql_by_name($db_con->sql_creator(), $name);
        return $this->load($qp, $msg);
    }

    /**
     * function to load group based on a phrase list
     * if no user hase change the group name simply the generated name may be returned
     * because not all groups have a database entry
     *
     * @param phrase_list $phr_lst list of phrases
     * @return bool
     */
    function load_by_phr_lst(phrase_list $phr_lst, user_message $msg): bool
    {
        global $db_con;
        $qp = $this->load_sql_by_phrase_list($db_con->sql_creator(), $phr_lst);
        if ($this->load($qp, $msg)) {
            return true;
        } else {
            $this->set_phrase_list($phr_lst);
            return $this->is_id_set();
        }
    }

    /**
     * shortcut function to create the phrase list and load the group with one call
     * @param phr_ids $ids list of phrase ids where triples have a negative id
     * @return bool
     */
    function load_by_ids(phr_ids $ids, user_message $msg): bool
    {
        $phr_lst = new phrase_list($this->get_user());
        $phr_lst->load_names_by_ids($ids, $msg);
        return $this->load_by_phr_lst($phr_lst, $msg);
    }

    /**
     * load the word and triple objects based on the ids load from the database if needed
     * TODO Prio 2 review
     */
    private function load_lst(user_message $msg, phr_ids|null $ids = null): void
    {
        if (!$this->phrase_list()->loaded($ids)) {
            if ($ids == null) {
                $ids = $this->phrase_list()->phrase_ids();
            }
            $this->phrase_list()->load_by_ids($ids, $msg);
        }
    }

    /**
     * load the standard group use by most users for the given phrase group and time
     * @param string $name the name given by the user for the group
     * @return bool true if the standard value has been loaded
     */
    function load_standard_by_name(string $name, user_message $msg): bool
    {
        global $db_con;
        $qp = $this->load_sql_standard_by_name($name, $db_con->sql_creator());
        return $this->load_standard_qp($qp, $msg);
    }

    /**
     * load the value parameters for all users
     * @param sql_par $qp
     * @param user_message $msg to collect the user messages
     * @return bool true if the standard object has been loaded
     */
    function load_standard_qp(sql_par $qp, user_message $msg): bool
    {
        global $db_con;

        $db_row = $db_con->get1($qp, $msg);
        if ($db_row !== false and $db_row !== null and $db_row !== []) {
            if (!$this->row_mapper_sandbox_multi(
                $db_row, $msg, $qp->ext, true, false)) {
                $lib = new library();
                $msg->add(msg_id::LOAD_STANDARD_MAPPING_FAILED, [
                    msg_id::VAR_CLASS_NAME => $lib->class_to_name($this::class),
                    msg_id::VAR_NAME => $this->dsp_id(),
                ]);
            }
        }
        return $msg->is_ok();
    }

    /**
     * load one database row e.g. word, triple, value, formula, result, view, component or log entry from the database
     * @param sql_par $qp the query parameters created by the calling function
     * @return int|string the id of the object found and zero if nothing is found
     */
    protected function load(sql_par $qp, user_message $msg): int|string
    {
        if (!parent::load_without_id_return($qp, $msg)) {
            // a group has a database row only if e.g. a user has named the group, so for a
            // group without a database row fill the phrase list from the id encoding, which
            // is only possible if the id is known e.g. not after a load by name miss
            if ($this->id() != 0 and $this->id() != '') {
                $this->set_phrase_list_by_id($this->id(), $msg);
            }
        }
        return $this->id();
    }

    /**
     * create an SQL statement to retrieve a user sandbox object by id from the database
     *
     * @param sql_creator $sc with the target db_type set
     * @param int|string $id the id of the phrase group, which can also be a string representing a 512-bit key
     * @param string $class the name of the child class from where the call has been triggered
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_by_id(
        sql_creator $sc,
        int|string  $id,
        ?sql_type   $typ = null,
        string      $class = self::class
    ): sql_par
    {
        $this->set_id($id);
        // for the group the number of phrases are not relevant for the queries
        $sc_par_lst = new sql_type_list([$this->table_type()]);
        $qp = $this->load_sql_multi($sc, sql_db::FLD_ID, $class, $sc_par_lst);
        // in another language the texts of the row of the user or of the owner in the language like for a word,
        // which are joined to the user row (sql_creator::add_language)
        $qp->name .= $sc->add_language();
        // the own name and description of the user instead of the standard ones
        $sc->set_usr($this->get_user()->id);
        $sc->set_fields([]);
        $sc->set_usr_fields(group_db::FLD_NAMES);
        $sc->add_where($this->id_field(), $id);
        $qp->sql = $sc->sql();
        $qp->par = $sc->get_par();

        return $qp;
    }

    /**
     * create an SQL statement to retrieve a phrase groups by name from the database
     * only selects groups where the default name has been overwritten by the user
     * TODO Prio 1 check that the user does not use a group name that matches the generated name of another group
     * TODO Prio 2 include the prime and big tables into the search
     *
     * @param sql_creator $sc with the target db_type set
     * @param string $name the name of the phrase group
     * @return sql_par the SQL statement base on the parameters set in $this
     */
    function load_sql_by_name(sql_creator $sc, string $name): sql_par
    {
        $qp = $this->load_sql($sc, sql_db::FLD_NAME);
        foreach (group_db::TBL_LIST as $tbl_typ) {
            $qp_tbl = $this->load_sql_by_name_single($sc, $name, $tbl_typ);
            if ($sc->db_type() != sql_db::MYSQL) {
                $qp->merge($qp_tbl, true);
            } else {
                $qp->merge($qp_tbl);
            }
        }
        $par_types = array();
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
     * create an SQL statement to retrieve a phrase groups by name from the database
     * from a single table so either from the table with an int, 512bit or text key
     *
     * @param sql_creator $sc with the target db_type set
     * @param string $name the name of the phrase group
     * @param array $sc_par_arr the parameters for the sql statement creation
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_by_name_single(sql_creator $sc, string $name, array $sc_par_arr): sql_par
    {
        $sc_par_lst = new sql_type_list($sc_par_arr);
        $qp = $this->load_sql_multi($sc, sql_db::FLD_NAME, $this::class, $sc_par_lst);
        $sc->add_where(group_fields::FLD_NAME, $name);
        $qp->sql = $sc->sql(0, true, false);
        $qp->par = $sc->get_par();

        return $qp;
    }

    /**
     * create an SQL statement to retrieve a phrase groups from the database
     *
     * @param sql_creator $sc with the target db_type set
     * @param phrase_list $phr_lst list of phrases that should all be used to create the group id
     * @return sql_par the SQL statement base on the parameters set in $this
     */
    function load_sql_by_phrase_list(sql_creator $sc, phrase_list $phr_lst): sql_par
    {
        $grp_id = new group_id();
        return $this->load_sql_by_id($sc, $grp_id->get_id($phr_lst));
    }

    /**
     * create the SQL to load the default group always by the id
     * @param int|string $id the unique group id
     * @param sql_creator $sc with the target db_type set
     * @param array $fld_lst list of fields either for the value or the result
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_standard(
        int|string  $id,
        sql_creator $sc,
        array       $fld_lst = []
    ): sql_par
    {
        $fld_lst = array_merge(
            group_db::FLD_NAMES,
            array(user_db::FLD_ID)
        );
        return parent::load_sql_standard($id, $sc, $fld_lst);
    }

    /**
     * create the SQL to load the single default value always by the name
     *
     * @param string $name the unique name of the object
     * @param sql_creator $sc with the target db_type set
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_standard_by_name(string $name, sql_creator $sc): sql_par
    {
        $sc_par_lst = new sql_type_list();
        $sc_par_lst->add($this->table_type());
        $sc_par_lst->add(sql_type::NORM);
        $qp = new sql_par($this::class, $sc_par_lst);
        $qp->name .= sql_db::FLD_NAME;

        $fld_lst = array_merge(
            group_db::FLD_NAMES,
            array(user_db::FLD_ID)
        );

        $sc->set_class($this::class, $sc_par_lst);
        $sc->set_name($qp->name);
        $sc->set_id_field($this->id_field());
        $sc->set_fields($fld_lst);
        $sc->set_usr($this->get_user()->id);
        $sc->add_where($this->name_field(), $name);
        $qp->sql = $sc->sql();
        $qp->par = $sc->get_par();

        return $qp;
    }

    /**
     * create an SQL statement to retrieve the user changes of the current group
     * e.g. the group name that the user has overwritten
     *
     * @param sql_creator $sc with the target db_type set
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_user_changes(
        sql_creator   $sc,
        sql_type_list $sc_par_lst = new sql_type_list()
    ): sql_par
    {
        $sc_par_lst->add(sql_type::USER);
        $sc_par_lst->add($this->table_type());
        $sc->set_class($this::class, $sc_par_lst);

        // remove the user parameter before the query name creation because usr_cfg is enough
        $qp = new sql_par($this::class, $sc_par_lst->remove(sql_type::USER));
        $qp->name .= sql::NAME_EXT_USER_CONFIG;
        $sc->set_name($qp->name);
        $sc->set_usr($this->get_user()->id);
        $sc->set_fields($this->all_sandbox_fields());
        $sc->add_where($this->id_field(), $this->id());
        // the user table select needs the user as an explicit where condition
        // like the id_fvt_lst based queries of the values and results
        $sc->add_where(user_db::FLD_ID, $this->get_user()->id);
        // the other rows of the user are the translations of the group name
        $sc->add_where_default_language();

        $qp->sql = $sc->sql();
        $qp->par = $sc->get_par();
        return $qp;
    }

    /**
     * @return array with the field names of the group that a user can change
     */
    function all_sandbox_fields(): array
    {
        return group_db::ALL_SANDBOX_FLD_NAMES;
    }


    /*
     * load (to be deprecated)
     */

    /**
     * create an SQL statement to retrieve a phrase groups from the database
     *
     * @param sql_creator $sc with the target db_type set
     * @param string $class the name of this class to overwrite the parent class
     * @return sql_par the SQL statement base on the parameters set in $this
     */
    function load_sql_obj_vars(sql_creator $sc, string $class = self::class): sql_par
    {
        $sc->set_class($class);
        $qp = new sql_par($class);
        $qp->name .= $this->load_sql_name_ext();
        $sc->set_name($qp->name);
        $sc->set_usr($this->get_user()->id);
        $sc->set_fields(group_db::FLD_NAMES);

        return $this->load_sql_select_qp($sc, $qp);
    }

    /**
     * load the object parameters for all users
     * @return bool true if the phrase group object has been loaded
     */
    function load_by_obj_vars(user_message $msg): bool
    {
        global $db_con;
        $result = false;

        $qp = $this->load_sql_obj_vars($db_con->sql_creator());

        if ($qp->sql == '') {
            log_err('Some ids for a ' . self::class . ' must be set to load a ' . self::class, self::class . '->load');
        } else {
            $db_row = $db_con->get1($qp, $msg);
            $result = $this->row_mapper($db_row, $msg);
            if ($result and $this->phrase_list()->empty()) {
                $this->load_lst($msg);
            }
        }
        return $result;
    }

    /**
     * @return string the name of the SQL statement name extension based on the filled fields
     */
    private function load_sql_name_ext(): string
    {
        if ($this->id() != 0) {
            return sql_db::FLD_ID;
        } elseif (!$this->phrase_list()->is_empty()) {
            $msg = 'ERROR: phr_ids are empty in load_sql_name_ext';
            log_err($msg);
            return $msg;
        } elseif ($this->name != '') {
            return sql_db::FLD_NAME;
        } else {
            $msg = 'Either the database ID (' . $this->id() . ') or the ' .
                self::class . ' link objects (' . $this->dsp_id() . ') and the user (' . $this->get_user()->id() . ') must be set to load a ' .
                self::class;
            log_err($msg, self::class . '->load');
            return $msg;
        }
    }

    /**
     * add the select parameters to the query parameters
     *
     * @param sql_creator $sc the db connection object with the SQL name and others parameter already set
     * @param sql_par $qp the query parameters with the name already set
     * @return sql_par the query parameters with the select parameters added
     */
    private function load_sql_select_qp(sql_creator $sc, sql_par $qp): sql_par
    {
        if ($this->id() != 0) {
            $sc->add_where(group_fields::FLD_ID, $this->id());
        } elseif (!$this->phrase_list()->is_empty()) {
            $this->set_id_from_phrase_list($this->phrase_list());
            $sc->add_where(group_fields::FLD_ID, $this->id());
        } elseif ($this->name != '') {
            $sc->add_where(group_fields::FLD_NAME, $this->name, sql_par_type::TEXT);
        }
        $qp->sql = $sc->sql();
        $qp->par = $sc->get_par();
        return $qp;
    }

    /**
     * load the phrase names based on the group id
     */
    function load_phrase_names(user_message $msg): void
    {
        $grp_id = new group_id();
        $ids = $grp_id->get_array($this->id());
        $phr_ids = (new phr_ids($ids));
        $phr_lst = new phrase_list($this->get_user());
        $phr_lst->load_names_by_ids($phr_ids, $msg);
        $this->set_phrase_list($phr_lst);
    }

    /**
     * load the phrases with all parameters based on the group id
     */
    function load_phrases(user_message $msg): void
    {
        $grp_id = new group_id();
        $ids = $grp_id->get_array($this->id());
        $phr_ids = (new phr_ids($ids));
        $phr_lst = new phrase_list($this->get_user());
        $phr_lst->load_by_ids($phr_ids, $msg);
        $this->set_phrase_list($phr_lst);
    }


    /*
     * get functions - to load or create with one call
     */

    /**
     * set the id of this group based on the given phrase list
     * and save the given group name or description if needed
     *
     * @param phrase_list $phr_lst the list of phrase that should be used to set the group id
     * @param user_message $msg to collect issue on data retrivial
     * @param string $name the given name as a replacement for the generated name
     * @param string $description a user defined description of the group
     * @param bool $do_save set it to false for unit testing
     * @return user_message
     */
    function get_by_phrase_list(
        phrase_list  $phr_lst,
        user_message $msg,
        string       $name = '',
        string       $description = '',
        bool         $do_save = true): user_message
    {
        $db_entry_needed = false;
        $this->set_phrase_list($phr_lst);
        if ($name != '' and $name != $this->generic_name($msg)) {
            $this->name = $name;
            $db_entry_needed = true;
        }
        if ($description != '') {
            $this->description = $description;
            $db_entry_needed = true;
        }
        // only save the group in the database if the name or description is given by the user
        if ($do_save and $db_entry_needed) {
            // check if there is already a db entry
            $db_rec = new group($this->get_user());
            $db_rec->load_by_id($this->id(), $msg);
            if ($db_rec->name() != $this->name() or $db_rec->description != $this->description) {
                // TODO Prio 2 call insert or update sql statement
                //$result .= $this->save_id();
                log_warning('save of group description not yet implemented');
            }
        }
        return $msg;
    }

    /**
     * get the word/triple group name (and create a new group if needed)
     * @param bool $do_save can be set to false for unit testing
     * based on a string with the word and triple ids
     */
    function get(user_message $msg, bool $do_save = true): string
    {
        log_debug($this->dsp_id());
        $result = '';

        // get the id based on the given parameters
        $test_load = clone $this;
        if ($do_save) {
            $result .= $test_load->load_by_obj_vars($msg);
            log_debug('loaded ' . $this->dsp_id());
        } else {
            // TODO Prio 2 use a unit test seq builder
            $test_load->set_id(1);
        }

        // use the loaded group or create the word group if it is missing; the id is an integer or a text key,
        // so the group checks it and not a number compare
        if ($test_load->is_id_set()) {
            $this->id = $test_load->id();
        } else {
            log_debug('save ' . $this->dsp_id());
            $this->load_by_obj_vars($msg);
            $result .= $this->save_id($msg);
        }

        // update the database for correct selection references
        if ($this->is_id_set()) {
            $result .= $this->generic_name($msg, $do_save); // update the generic name if needed
        }

        log_debug('got ' . $this->dsp_id());
        return $result;
    }

    /**
     * @return int|string|null the group id generated from the previous set phrase list: the 64-bit integer of a
     *                         prime group or the text key e.g. "0U+0X+3-" (see docs/llm/group_id.md)
     */
    function get_id(user_message $msg): int|string|null
    {
        if (!$this->is_id_set()) {
            // if the id has not yet been set, try to create it, but actually this should never happen
            log_warning('Unexpected creation of the group id triggered for ' . $this->dsp_id());
            $this->get($msg);
        }
        return $this->id;
    }

    /**
     * create the sql statement
     */
    function get_by_wrd_lst_sql(bool $get_name = false): string
    {
        $wrd_lst = $this->phrase_list()->words();

        $sql_name = 'group_by_';
        if ($this->id() != 0) {
            $sql_name .= sql_db::FLD_ID;
        } elseif (!$wrd_lst->is_empty()) {
            $sql_name .= count($wrd_lst->lst()) . 'word_id';
        } else {
            log_err("Either the database ID (" . $this->id() . ") or a word list and the user (" . $this->get_user()->id . ") must be set to load a phrase list.", "phrase_list->load");
        }

        $sql_from = '';
        $sql_from_prefix = '';
        $sql_where = '';
        if ($this->id() != 0) {
            $sql_from .= 'groups ';
            $grp_id = $this->id();
            $grp_id_sql = (is_int($grp_id) or ctype_digit((string)$grp_id))
                ? (string)(int)$grp_id
                : "'" . str_replace("'", "''", (string)$grp_id) . "'";
            $sql_where .= 'group_id = ' . $grp_id_sql;
        } else {
            $pos = 1;
            $prev_pos = 1;
            $sql_from_prefix = 'l1.';
            foreach ($wrd_lst->lst() as $wrd) {
                if ($wrd != null) {
                    if ($wrd->id() <> 0) {
                        if ($sql_from == '') {
                            $sql_from .= 'group_word_links l' . $pos;
                        } else {
                            $sql_from .= ', group_word_links l' . $pos;
                        }
                        if ($sql_where == '') {
                            $sql_where .= 'l' . $pos . '.word_id = ' . (int)$wrd->id();
                        } else {
                            $sql_where .= ' AND l' . $pos . '.group_id = l' . $prev_pos . '.group_id AND l' . $pos . '.word_id = ' . (int)$wrd->id();
                        }
                    }
                }
                $prev_pos = $pos;
                $pos++;
            }
        }
        $sql = "SELECT " . $sql_from_prefix . "group_id 
                  FROM " . $sql_from . "
                 WHERE " . $sql_where . "
              GROUP BY " . $sql_from_prefix . "group_id;";
        log_debug('sql ' . $sql);

        if ($get_name) {
            $result = $sql_name;
        } else {
            $result = $sql;
        }
        return $result;
    }

    /**
     * check if the user has requested a group with a preserved name
     * and yes if return a message to the user
     *
     * @param user_message $msg the message object that is enriched in case something went wrong to show the user the problem and the suggested solutions
     * @return bool true if everything has been fine
     */
    protected function check_preserved(user_message $msg): bool
    {
        global $mtr;
        $usr = $this->get_user();

        // init
        $msg_res = $mtr->txt(msg_id::IS_RESERVED);
        $msg_for = $mtr->txt(msg_id::RESERVED_NAME);
        $lib = new library();
        $class_name = $lib->class_to_name($this::class);

        if (in_array($this->name, $this->reserved_names())) {
            // the admin user needs to add the read test group name during initial load
            // so for admin do not create a message
            if (!$usr->is_admin() and !$usr->is_system()) {
                $msg->add(msg_id::GROUP_IS_RESERVED, [
                    msg_id::VAR_NAME => $this->name(),
                    msg_id::VAR_JSON_TEXT => $msg_res . ' ' . $class_name . ' ' . $msg_for
                ]);
            }
        }
        return $msg->is_ok();
    }

    /**
     * @return array with the reserved triple names
     */
    protected function reserved_names(): array
    {
        return groups::RESERVED_GROUP_NAMES;
    }

    /*
    // get the best matching group for a word list
    // at the moment "best matching" is defined as the highest number of results
    private function get_by_wrd_lst(): group
    {

        global $db_con;
        $result = null;

        $wrd_lst = $this->phrase_list()->wrd_lst($msg);

        if (isset($wrd_lst)) {
            if ($wrd_lst->lst > 0) {

                $pos = 1;
                $prev_pos = 1;
                $sql_from = '';
                $sql_where = '';
                foreach ($wrd_lst->ids as $wrd_id) {
                    if ($sql_from == '') {
                        $sql_from .= 'group_word_links l' . $pos;
                    } else {
                        $sql_from .= ', group_word_links l' . $pos;
                    }
                    if ($sql_where == '') {
                        $sql_where .= 'l' . $pos . '.word_id = ' . $wrd_id;
                    } else {
                        $sql_where .= ' AND l' . $pos . '.word_id = l' . $prev_pos . '.word_id AND l' . $pos . '.word_id = ' . $wrd_id;
                    }
                    $prev_pos = $pos;
                    $pos++;
                }
                $sql = "SELECT" . " l1.group_id
                  FROM " . $sql_from . "
                 WHERE " . $sql_where . "
              GROUP BY l1.group_id;";
                log_debug('group->get_by_wrd_lst sql ' . $sql);
                //$db_con = New mysql;
                $db_con->usr_id = $this->get_user()->id();
                $db_grp = $db_con->get1_old($sql);
                if ($db_grp != null) {
                    $this->id = $db_grp[group_fields::FLD_ID];
                    if ($this->id() > 0) {
                        log_debug('group->get_by_wrd_lst got id ' . $this->id());
                        $result = $this->load();
                        log_debug('group->get_by_wrd_lst ' . $result . ' found <' . $this->id() . '> for ' . $wrd_lst->name() . ' and user ' . $this->get_user()->name);
                    } else {
                        log_warning('No group found for words ' . $wrd_lst->name() . '.', "group->get_by_wrd_lst");
                    }
                }
            } else {
                log_warning("Word list is empty.", "group->get_by_wrd_lst");
            }
        } else {
            log_warning("Word list is missing.", "group->get_by_wrd_lst");
        }

        return $this;
    }
    */


    /*
     * im- and export
     */

    /**
     * create an array with the export json fields
     * @param user_message $msg to collect the export errors
     * @param export_type_list|array $exp_typ define the export format
     * @param bool $do_load to switch off the database load for unit tests
     * @return array the filled array used to create the user export json
     */
    function export_json(user_message $msg, export_type_list|array $exp_typ = [], bool $do_load = true): array
    {
        $vars = parent::export_json($msg, $exp_typ, $do_load);

        if ($do_load) {
            $this->load_phrases($msg);
        }

        // add the words
        $wrd_lst = array();
        if (!$this->phrase_list()->is_empty()) {
            if (!$this->phrase_list()->words()->is_empty()) {
                foreach ($this->phrase_list()->words()->lst() as $wrd) {
                    $wrd_lst[] = $wrd->name();
                }
                if (count($wrd_lst) > 0) {
                    $vars[json_fields::WORDS] = $wrd_lst;
                }
            }
        }

        // add the triples
        $triples_lst = array();
        if (!$this->phrase_list()->is_empty()) {
            if (!$this->phrase_list()->triples()->is_empty()) {
                foreach ($this->phrase_list()->triples()->lst() as $trp) {
                    $triples_lst[] = $trp->name();
                }
                if (count($triples_lst) > 0) {
                    $vars[json_fields::TRIPLES] = $triples_lst;
                }
            }
        }

        $vars[json_fields::NAME] = $this->name;
        $vars[json_fields::DESCRIPTION] = $this->description;

        // the name and the description in other languages like the translations of a word
        $trl_json = $this->export_translations($msg, $exp_typ, $do_load);
        if ($trl_json != []) {
            $vars[json_fields::TRANSLATIONS] = $trl_json;
        }

        return $vars;
    }

    /**
     * the name and the description in other languages, also for the export of the value of this group
     * @param user_message $msg to collect the export errors
     * @param export_type_list|array $exp_typ define the export format
     * @param bool $do_load false to export the translations in memory e.g. in a unit test without database
     * @return array the texts by the language code, empty if the group has no translation
     */
    function export_translations(user_message $msg, export_type_list|array $exp_typ, bool $do_load): array
    {
        $trl_lst = $this->export_translation_list($msg, $exp_typ, $do_load);
        return $trl_lst->export_json($msg, $this->translation_fields());
    }

    /**
     * set the vars of this value object based on the given json without writing to the database
     *
     * @param array $in_ex_json an array with the data of the json object
     * @param user_message $msg to enrich with warnings, problems and solutions
     * @param data_object|null $dto cache of the objects imported until now for the primary references
     * @return bool true if everything was fine
     */
    function import_mapper(
        array        $in_ex_json,
        user_message $msg,
        ?data_object $dto = null
    ): bool
    {
        if ($dto == null) {
            $dto = new data_object($this->get_user());
        }

        parent::import_mapper($in_ex_json, $msg, $dto);;

        $phr_lst = new phrase_list($this->get_user());

        if (key_exists(json_fields::WORDS, $in_ex_json)) {
            $phr_lst->import_mapper($in_ex_json[json_fields::WORDS], $msg, $dto);
        }

        if (key_exists(json_fields::TRIPLES, $in_ex_json)) {
            $phr_lst->import_mapper($in_ex_json[json_fields::TRIPLES], $msg, $dto);
        }

        if ($msg->is_ok()) {
            $phr_grp = $phr_lst->get_grp_id($msg, false);
            $this->set_id($phr_grp->id());
            $this->set_phrase_list($phr_lst);
        }

        if (key_exists(json_fields::NAME, $in_ex_json)) {
            $this->name = $in_ex_json[json_fields::NAME];
        }
        if (key_exists(json_fields::DESCRIPTION, $in_ex_json)) {
            $this->description = $in_ex_json[json_fields::DESCRIPTION];
        }

        // the name and the description in other languages after the name, which the messages show
        if (key_exists(json_fields::TRANSLATIONS, $in_ex_json)) {
            $this->import_translations($in_ex_json[json_fields::TRANSLATIONS], $msg);
        }

        return $msg->is_ok();
    }


    /*
     * modify
     */

    /**
     * @param word $wrd the word that should be added to this phrase group
     * @return bool true if the word has been added and false if the word already is part of the group
     */
    function add_word(word $wrd): bool
    {
        return $this->phr_lst->add($wrd->phrase());
    }

    /**
     * add a list of phrases based on the name WITHOUT loading the database id
     * used mainly for testing
     * @param array $prh_names
     * @return bool
     */
    function add_phrase_names(array $prh_names = []): bool
    {
        $result = false;
        if (count($prh_names) > 0) {
            $wrd_id = 1;
            foreach ($prh_names as $prh_name) {
                if (!in_array($prh_name, $this->phrase_list()->names())) {
                    // if only the name is know, add a simple word
                    $wrd = new word($this->get_user());
                    $wrd->set($wrd_id, $prh_name);
                    $this->add_word($wrd);
                    $result = true;
                }
                $wrd_id++;
            }
            $this->set_name();
        }
        return $result;
    }


    /*
     * info
     */

    /**
     * @return bool true if this group has less than 5 phrase ids
     *              and all have a low id number which means that they are often used and classified as prime phrases
     */
    function is_prime(): bool
    {
        $grp_id = new group_id();
        return $grp_id->is_prime($this->id_or_phrase_list_id());
    }

    /**
     * @return bool always false because there is no need for main groups
     */
    function is_main(): bool
    {
        return false;
    }

    function is_big(): bool
    {
        $grp_id = new group_id();
        return $grp_id->is_big($this->id_or_phrase_list_id());
    }

    /**
     * the id that selects the table of the group like table_type(): the database id if it is set, because the
     * phrase list of a loaded group can be incomplete, and else the id created from the phrase list
     *
     * used by table_type(), table_extension(), id_lst(), is_prime() and is_big() and by the value key
     * (see sandbox_value::id_fvt_lst), because a table name, its key fields and the matching change log
     * table must always be derived from the same id: with the database id alone a group with an unset id
     * but a set phrase list is a prime group with zero phrases (e.g. the sql function name
     * value_prime_p0_insert_log), while is_prime() reports it as a main group, which creates an sql
     * statement for a table that does not exist
     *
     * @return int|string the database id of this group or the id of its phrase list
     */
    function id_or_phrase_list_id(): int|string
    {
        $result = $this->id();
        // an empty phrase list has no id, so keep the unset id of e.g. a just reset group
        // instead of replacing it with the prime id of zero phrases
        if (($result === 0 or $result === '') and $this->has_phrase_list()) {
            $grp_id = new group_id();
            $result = $grp_id->get_id($this->phr_lst);
        }
        return $result;
    }

    /**
     * check if the given group is by the unique database key the same as this group
     * the group id encodes the phrase list, so two groups with the same id are the same
     *
     * @param object $obj_to_check the group used for the comparison
     * @return bool true if the given group has the same phrase list
     */
    function is_same_std(object $obj_to_check): bool
    {
        return $this->id() == $obj_to_check->id();
    }

    /**
     * check if the given group prevents adding this group to the database
     *
     * @param null|object $obj_to_check the group used for the comparison
     * @return bool true if the given group has the same phrase list or the same user given name
     */
    function is_similar(?object $obj_to_check): bool
    {
        $similar = false;
        if ($obj_to_check != null) {
            if ($this::class == $obj_to_check::class) {
                if ($this->is_same_std($obj_to_check)) {
                    $similar = true;
                } elseif ($this->name() != '' and $this->name() == $obj_to_check->name()) {
                    $similar = true;
                }
            }
        }
        return $similar;
    }


    /*
     * modify
     */

    /**
     * fill this sandbox object based on the given object
     *
     * @param group|db_object_multi $obj sandbox object with the values that should be updated e.g. based on the import
     * @param user $usr_req the user who has requested the fill
     * @return user_message a warning in case of a conflict e.g. due to a missing change time
     */
    function fill(group|db_object_multi $obj, user $usr_req): user_message
    {
        $msg = parent::fill($obj, $usr_req);
        // only a name given by a user, because name() falls back to the name generated from the phrases
        if ($this->name_given() == '' and $obj->name_given() != '') {
            $this->set_name($obj->name_given());
        }
        if ($this->get_description() === null and $obj->get_description() != null) {
            $this->set_description($obj->get_description());
        }
        return $msg;
    }


    /*
     * save
     */

    /**
     * @return bool true if a similar group must be checked before the database insert even if the
     *              id is set, because the group id is given by the phrase list, so a database row
     *              with the same id can exist e.g. if another user has already named the group
     */
    function needs_similar_check(): bool
    {
        return !$this->is_saved();
    }

    /**
     * check if a group with the unique key already exists
     * returns null if no similar group is found
     * or returns the group with the same unique key that is not the actual object
     *
     * @param user_message $msg the user who has requested the update and the object to collect the potential reject messages
     * @return group|null a filled object that has the same phrase list or name
     *                    or null if nothing similar has been found
     */
    function get_similar(user_message $msg): group|null
    {
        $sim = null;

        $db_chk = clone $this;
        $db_chk->reset(true);
        // check by the id first, because the group id encodes the phrase list,
        // which is the unique key of a group, so a database row with the same id
        // can exist even if this group object has never been saved
        if ($this->is_id_set()) {
            $db_chk->load_by_id($this->id(), $msg);
            // the load fills the phrase list even without a database row, so use the saved state
            if ($db_chk->is_saved()) {
                log_debug($this->dsp_id() . ' has the same phrase list as the already named "' . $db_chk->dsp_id() . '"');
                $sim = $db_chk;
            }
        }

        // check potential duplicate by name: only a name given by a user must be unique, a group without
        // one (e.g. saved only for the description of its value) is identified by the phrases checked above
        if ($sim == null and $this->name_given() != '') {
            // check with the standard namespace
            if ($db_chk->load_standard_by_name($this->name_given(), $msg)) {
                // the id is an integer or a text key, so the group checks it and not a number compare
                if ($db_chk->is_id_set()) {
                    log_debug($this->dsp_id() . ' has the same name is the already existing "' . $db_chk->dsp_id() . '" of the standard namespace');
                    $sim = $db_chk;
                }
            }
            // check with the user namespace
            $db_chk->set_user($this->get_user());
            if ($db_chk->load_by_name($this->name_given(), $msg)) {
                if ($db_chk->is_id_set()) {
                    log_debug($this->dsp_id() . ' has the same name is the already existing "' . $db_chk->dsp_id() . '" of the user namespace');
                    $sim = $db_chk;
                }
            }
        }

        return $sim;
    }

    /**
     * add a new group to the database
     *
     * @param user_message $msg with status OK
     *                              or if something went wrong
     *                              the message that should be shown to the user
     *                              including suggested solutions
     * @return bool true if everything has been fine
     */
    function add(user_message $msg): bool
    {
        log_debug($this->dsp_id());

        global $db_con;

        $sc = $db_con->sql_creator();
        $qp = $this->sql_insert($sc, $msg, new sql_type_list([sql_type::LOG]));
        // TODO Prio 1 set the user table based on the exiting db rows link the sandbox add
        $usr_tbl = false;
        // the id is kept, because the group id is given by the phrases and the insert function returns no row id
        if ($db_con->insert($qp, 'add and log ' . $this->dsp_id(), $msg, new sql_message(), $usr_tbl, true)) {
            $this->set_saved();
            // so that the save of the translations does not have to read the owner
            $this->set_owner_id($this->get_user()->id());
        }

        return $msg->is_ok();
    }


    /*
     * display
     */

    /**
     * return the first value related to the word lst
     * or an array with the value and the user_id if the result is user-specific
     */
    function value(user_message $msg): value
    {
        $val = new value($this->get_user());
        $val->load_by_grp($this, $msg);

        log_debug($val->grp()->dsp_id() . ' for "' . $this->get_user()->name . '" is ' . $val->number());
        return $val;
    }

    /**
     * TODO Prio 2 add a unit test
     * @return phrase|null of the most relevant time
     */
    function time(user_message $msg): ?phrase
    {
        $phr = new phrase($this->get_user());
        $phr_lst = $this->phrase_list()->time_word_list($msg);
        if (!$phr_lst->is_empty()) {
            // TODO Prio 2 use a new "most relevant" function
            $phr = $phr_lst->lst()[0];
        } else {
            $phr = $phr_lst->assume_time($msg);
        }
        return $phr;
    }

    /**
     * TODO Prio 2 add a db read test
     * @param $time_wrd_id
     * @return result the best matching result of the group
     */
    function result(int $time_wrd_id, user_message $msg): result
    {
        log_debug($this->id() . ",time" . $time_wrd_id . ",u" . $this->get_user()->name);

        global $db_con;

        $res = new result($this->get_user());
        $result = $res->load_by_grp($this, $msg);

        // if no user-specific result is found, get the standard result
        if ($result === false) {
            $result = $res->load_std_by_grp($this, $msg);

            // get any time value: to be adjusted to: use the latest
            if ($result === false) {
                $grp_ex_time = $this->get_ex_time($msg);
                if ($grp_ex_time !== null) {
                    $result = $res->load_std_by_grp($grp_ex_time, $msg);
                }
                if ($result === false) {
                    log_info('no result found for ' . $this->dsp_id());
                } else {
                    log_debug($res->dsp_id());
                }
            } else {
                log_debug($res->dsp_id());
            }
        } else {
            log_debug($res->dsp_id() . " for " . $this->get_user()->dsp_id());
        }

        return $res;
    }

    /**
     * create the generic group name
     * TODO Prio 3 check if saving the generic name in the database is needed for faster search (most likely not)
     *
     * @returns string the generic name if it has been saved to the database
     */
    private function generic_name(user_message $msg, bool $do_save = true): string
    {
        log_debug();

        $result = '';

        // if not yet done, load, the words and triple list
        if ($do_save) {
            $this->load_lst($msg);
        }

        // TODO Prio 2 take the order into account
        $group_name = $this->phrase_list()->dsp_name();

        // update the name if possible and needed
        /*
        if ($this->description <> $group_name and $do_save) {
            if ($this->id() > 0) {
                // update the generic name in the database
                $db_con->usr_id = $this->get_user()->id();
                $db_con->set_class(group::class);
                // TODO Prio 2 activate
                /*
                if ($db_con->update_old($this->id(), fields::FLD_DESCRIPTION, $group_name)) {
                    $result = $group_name;
                }
                log_debug('updated to ' . $group_name);
            }
            $this->description = $group_name;
        }
        log_debug('group name ' . $group_name);
        */

        return $result;
    }


    /**
     * @param user_message $msg to collect the problems of the selection of the time phrases
     * @return group|null the group of the phrases without the time phrases or null if the group has only time phrases
     */
    function get_ex_time(user_message $msg): ?group
    {
        $grp = null;
        $phr_lst = clone $this->phrase_list();
        $phr_lst->ex_time($msg);
        // e.g. the group of only the year 2020 has no group without time, which is no error of the caller
        if (!$phr_lst->is_empty()) {
            $grp = $phr_lst->get_grp_id($msg);
        }
        return $grp;
    }

    /*
     * create the HTML code to select a phrase group be selecting a combination of words and triples
    private function selector()
    {
        $result = '';
        log_debug('group->selector for ' . $this->id() . ' and user "' . $this->get_user()->name . '"');

        new function: load_main_type to load all word and phrase types with one query

        Allow to remember the view order of words and phrases

        the form should create a url with the ids in the view order
        -> this is converted by this class to word ids, triple ids for selecting the group and saving the view order and the time for the value selection

        Create a new group if needed without asking the user
    Create a new value if needed, but ask the user: abb sales of 46000, is still used by other users. Do you want to suggest the users to switch to abb revenues 4600? If yes, a request is created. If no, do you want to additional save abb revenues 4600 (and keep abb sales of 46000)? If no, nothing is saved and the form is shown again with a highlighted cancel or back button.

      update the link tables for fast selection


        return $result;
    }
    */


    /**
     * TODO Prio 2 review
     * set the phrase group object vars based on an api json array
     * similar to import_obj but using the database id instead of the names and code id
     * @param array $api_json the api array
     * @return user_message false if a value could not be set
     */
    function save_from_api_msg(array $api_json, bool $do_save = true): user_message
    {
        log_debug();
        $msg = new user_message(); // the message IS the return value, so the caller merges it

        if (array_key_exists(json_fields::NAME, $api_json)) {
            $this->name = $api_json[json_fields::NAME];
        }

        if ($msg->is_ok() and $do_save) {
            $this->save_id($msg);
        }

        return $msg;
    }


    /**
     * create a new phrase group
     * @param user_message $msg to report the problem of the generic name
     * @return int|string|null the group id: the 64-bit integer of a prime group or the text key
     */
    private function save_id(user_message $msg): int|string|null
    {
        log_debug($this->dsp_id());

        // the id is an integer or a text key, so the group checks it and not a number compare
        if (!$this->is_id_set()) {
            $this->generic_name($msg);

            // write new group
            if (!$this->phrase_list()->is_empty()) {
                $grp_id = new group_id();
                $this->set_id($grp_id->get_id($this->phrase_list()));
            } else {
                log_err('The phrase list must be set to create a group for ' . $this->dsp_id() . '.', 'phrase_group->save_id');
            }
        }

        return $this->id;
    }

    /**
     * delete a phrase group that is supposed not to be used anymore including the own name and the translations
     * of the user; a group that another user owns, has named or has translated is not deleted, because this
     * would remove the texts of the other user, and it cannot be excluded, because it has no excluded field
     * the removal if the linked values must be done before calling this function
     * the word and triple links related to this phrase group are also removed
     * TODO Prio 3 maybe move this to del_exe
     *
     * @param user_message $msg to tell the user why the group is not deleted
     * @param bool $must_exist if false no error message is created if the group has already been deleted
     * @param sql_type_list $sc_par_lst not used, because a group is never excluded for one user
     *                                  (see sandbox_multi::del)
     * @return bool true if the group has been deleted
     */
    function del(
        user_message  $msg,
        bool          $must_exist = true,
        sql_type_list $sc_par_lst = new sql_type_list()
    ): bool
    {
        global $db_con;

        $result = false;
        // the owner and the user row as they are in the database now
        $del_msg = new user_message($msg->usr); // the verdict of this delete in the default language, merged below
        $db_grp = $this->clone_reset(true);
        $db_grp->load_by_id($this->id(), $del_msg);
        $sbx_trl = new sandbox_translation();
        $db_trl_lst = $sbx_trl->load_rows($this, $del_msg);
        $other_trl_lst = array_diff_key($db_trl_lst, [$this->get_user()->id() => true]);
        if ($other_trl_lst != [] or $db_grp->used_by_someone_else($del_msg)) {
            $msg->merge($del_msg);
            $msg->add_finding_with_vars(msg_id::DELETE_IN_USE, [
                msg_id::VAR_CLASS_NAME => library::class_to_name_translated($this::class),
                msg_id::VAR_NAME => $this->name()
            ]);
        } else {
            // the user rows first, so that a failed delete leaves no user row without its group
            $sbx_trl->del($this, $db_trl_lst, $del_msg);
            if ($db_grp->has_usr_cfg()) {
                $db_grp->del_usr_cfg($del_msg);
            }
            if ($del_msg->is_ok()) {
                $qp = $this->sql_delete($db_con->sql_creator(), $del_msg, new sql_type_list([sql_type::LOG]));
                $db_con->delete($qp, 'del and log ' . $this->dsp_id(), $del_msg);
            }
            $msg->merge($del_msg);
            $result = $del_msg->is_ok();
        }
        return $result;
    }


    /*
     * sql write
     */

    /**
     * create the sql statement to add a new group name to the database
     *
     * @param sql_creator $sc with the target db_type set
     * @param user_message $msg the user message object that collects any issues during the sql creation
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @return sql_par|null the SQL insert statement, the name of the SQL statement, and the parameter list
     */
    function sql_insert(
        sql_creator   $sc,
        user_message  $msg,
        sql_type_list $sc_par_lst = new sql_type_list()
    ): sql_par|null
    {
        // clone the sql parameter list to avoid changing the given list
        $sc_par_lst_used = clone $sc_par_lst;
        // set the sql query type
        $sc_par_lst_used->add(sql_type::INSERT);
        // fields and values that the word has additional to the standard named user sandbox object
        $grp_empty = $this->clone_reset();
        // for a new sandbox object the owner should be set, so remove the user id to force writing the user
        $grp_empty->set_user($this->get_user()->clone_reset());
        // get the list of all fields that can be changed by the user
        $all_fields = $this->db_fields_all();
        return $this->sql_write($sc, $grp_empty, $all_fields, $msg, $sc_par_lst_used);
    }

    /**
     * create the sql statement to update a group name in the database
     *
     * @param sql_creator $sc with the target db_type set
     * @param group $db_grp
     * @param user_message $msg the user message object that collects any issues during the sql creation
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @return sql_par|null the SQL insert statement, the name of the SQL statement, and the parameter list
     */
    function sql_update(
        sql_creator   $sc,
        group         $db_grp,
        user_message  $msg,
        sql_type_list $sc_par_lst
    ): sql_par|null
    {
        // clone the sql parameter list to avoid changing the given list
        $sc_par_lst_used = clone $sc_par_lst;
        // set the sql query type
        $sc_par_lst_used->add(sql_type::UPDATE);
        // TODO Prio 1 move db_fields_all to sql_write
        // get the list of all fields that can be changed by the user
        $all_fields = $this->db_fields_all();
        return $this->sql_write($sc, $db_grp, $all_fields, $msg, $sc_par_lst_used);
    }

    /**
     * the common part of the sql statement creation for insert and update statements
     * @param sql_creator $sc with the target db_type set
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @param string $ext query name extension to make the query name unique based on the changed fields
     * @param string $id_ext query name extension to make the query name unique based on the table type
     * @return sql_par the common part for insert and update sql statements
     */
    protected function sql_common(
        sql_creator   $sc,
        sql_type_list $sc_par_lst,
        string        $ext = '',
        string        $id_ext = ''
    ): sql_par
    {
        $sc_par_lst->add($this->table_type());
        // a translation has an own statement name and writes only the user row of its language
        // with the language in the change log like sandbox::sql_common
        if ($this->is_translation()) {
            $lan_ext = $sc_par_lst->has_requesting_user() ? sql_creator::LAN_REQ : sql_creator::LAN;
            $ext .= sql_creator::SEP . $lan_ext;
        }
        $qp = new sql_par($this::class, $sc_par_lst);
        $qp->name .= $ext;
        $sc->set_class($this::class, $sc_par_lst);
        $sc->set_name($qp->name);
        $sc->set_language($this->lan_id);
        return $qp;
    }


    /*
     * sql write fields
     */

    /**
     * get a list of all database fields that might be changed excluding the internal database id
     *
     * @return array list of all database field names that have been updated
     */
    function db_fields_all(sql_type_list $sc_par_lst = new sql_type_list()): array
    {
        return array_merge([group_fields::FLD_NAME, user_db::FLD_ID, fields::FLD_DESCRIPTION]);
    }

    /**
     * get a list of database fields that have been updated
     *
     * @param group|sandbox_multi $sbx the compare value to detect the changed fields
     * @param user_message $msg the user message object that collects any issues during the sql creation
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @return sql_par_field_list list of the database fields with the parameters that have been updated
     */
    function db_fields_changed(
        group|sandbox_multi $sbx,
        user_message        $msg,
        sql_type_list       $sc_par_lst = new sql_type_list()
    ): sql_par_field_list
    {
        global $sys;

        $sc = new sql_creator();
        $table_id = $sc->table_id($this::class, $sc_par_lst);

        $lst = new sql_par_field_list();

        // only a name given by a user is written, because name() falls back to the name generated from the
        // phrases, which would be loaded as a given name; that a request keeps the stored name is done by fill
        if ($sbx->name_given() <> $this->name_given()) {
            if ($sc_par_lst->incl_log()) {
                $lst->add_field(
                    sql::FLD_LOG_FIELD_PREFIX . group_fields::FLD_NAME,
                    $sys->typ_lst->cng_fld->id($table_id . group_fields::FLD_NAME),
                    change::FLD_FIELD_ID_SQL_TYP
                );
            }
            $lst->add_field(
                group_fields::FLD_NAME,
                $this->name_given(),
                group_db::FLD_NAME_SQL_TYP
            );
        }

        if ($sc_par_lst->is_insert()) {
            $lst->add_user($this, $sbx, $sc_par_lst->incl_log(), $table_id);
        } elseif ($sc_par_lst->is_update() and $sc_par_lst->has_requesting_user() and !$sc_par_lst->is_usr_tbl()) {
            // the new owner of the standard row (sql_update_owner), never by a save of another user
            $lst->add_list(parent::db_fields_changed($sbx, $msg, $sc_par_lst));
        }

        if ($sbx->description <> $this->description) {
            if ($sc_par_lst->incl_log()) {
                $lst->add_field(
                    sql::FLD_LOG_FIELD_PREFIX . fields::FLD_DESCRIPTION,
                    $sys->typ_lst->cng_fld->id($table_id . fields::FLD_DESCRIPTION),
                    change::FLD_FIELD_ID_SQL_TYP
                );
            }
            $lst->add_field(
                fields::FLD_DESCRIPTION,
                $this->description,
                sql_db::FLD_DESCRIPTION_SQL_TYP
            );
        }
        return $lst;
    }


    /*
     * sql helper
     */

    /**
     * the value type is irrelevant for the group so that function returns the default type
     * this might be replaced be an if statement in the calling function
     * @return sql_type
     */
    function value_type(): sql_type
    {
        return sql_type::NUMERIC;
    }

    /**
     * get the id fields, values and types for this value or result object
     *
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @return sql_par_field_list with the id fields, values and types for this value or result object
     */
    function id_fvt_lst(sql_type_list $sc_par_lst = new sql_type_list()): sql_par_field_list
    {
        $lst = new sql_par_field_list();
        if ($this->is_prime()) {
            $lst->add_field(
                $this->id_field_group(),
                $this->id(),
                sql_field_type::KEY_INT
            );
        } elseif ($this->is_big()) {
            $lst->add_field(
                $this->id_field_group(),
                $this->id(),
                sql_field_type::TEXT
            );
        } else {
            $lst->add_field(
                $this->id_field_group(),
                $this->id(),
                sql_field_type::KEY_512
            );
        }
        // the user table has one row per user, so the update of a user row selects the row of the user like
        // sandbox_value::id_fvt_lst; the delete adds it itself (sandbox_multi::sql_delete); the insert with log of an own
        // name or a translation (sandbox_multi::sql_insert_user) is compared with the row as the same user sees it, which
        // has no changed user id, so the user is a key of the new row; the insert without log is compared with an empty
        // group and gets the user id from the changed fields (db_fields_all)
        if ($sc_par_lst->is_usr_tbl() and (!$sc_par_lst->is_insert() or $sc_par_lst->incl_log())) {
            $lst->add_field(
                user_db::FLD_ID,
                $this->get_user()->id,
                user_db::FLD_ID_SQL_TYP
            );
        }
        return $lst;
    }


    /*
     * testing only
     */

    /**
     * internal function for testing the link for fast search
     * load_link_ids_for_testing is not needed any more because the group id includes the
     */
    function load_link_ids_for_testing(): array
    {

        /*
        global $db_con;
        $result = array();

        $db_con->set_class(sql_db::VT_PHRASE_GROUP_LINK);
        $db_con->usr_id = $this->get_user()->id();
        $qp = new sql_par(self::class);
        $qp->name .= 'test_link_ids';
        $db_con->set_name($qp->name);
        $db_con->set_fields(array(phrase::FLD_ID));
        $db_con->add_par(sql_par_type::INT, $this->id());
        $qp->sql = $db_con->select_by_field(group_fields::FLD_ID);
        $qp->par = $db_con->get_par();
        $lnk_id_lst = $db_con->get($qp, 'group link list');
        foreach ($lnk_id_lst as $db_row) {
            $result[] = $db_row[phrase::FLD_ID];
        }
        */

        $grp_id_obj = new group_id();
        $result = $grp_id_obj->get_array($this->id());

        asort($result);
        return $result;
    }


    /*
     * debug
     */

    /**
     * @return string with the best possible id for this element mainly used for debugging
     */
    function dsp_id(): string
    {
        $result = '';

        if ($this->name() <> '') {
            $result .= '"' . $this->name() . '" (group_id ' . $this->id() . ')';
        } else {
            $result .= 'group_id ' . $this->id();
        }
        if ($this->name <> '') {
            $result .= ' as "' . $this->name . '"';
        }
        if ($result == '') {
            if (!$this->phrase_list()->is_empty()) {
                $result .= ' for phrases ' . $this->phrase_list()->dsp_id();
            }
        }
        global $debug;
        if ($debug > def::DEBUG_SHOW_USER or $debug == 0) {
            if ($this->get_user() != null) {
                $result .= ' for user ' . $this->get_user()->id . ' (' . $this->get_user()->name . ')';
            }
        }

        return $result;
    }

    /**
     * @return string with the best possible id for this element mainly used for debugging
     */
    function dsp_id_medium(): string
    {
        return $this->name() . '(' . $this->dsp_id_short() . ')';
    }

    /**
     * @return string with the best possible id for this element mainly used for debugging
     */
    function dsp_id_short(): string
    {
        $grp_id_obj = new group_id();
        return implode(',', $grp_id_obj->get_array($this->id(), true));
    }

    /**
     * @return string the name given by a user, '' if the group is only named by its phrases
     */
    function name_given(): string
    {
        return $this->name ?? '';
    }

    /**
     * @return string with the group name
     */
    function name(): string
    {
        if ($this->name <> '') {
            // use the user defined description
            $result = $this->name;
        } else {
            // or use the standard generic description
            $result = $this->name_generated();
        }

        return $result;
    }

    /**
     * @return string with the generated name based on the phrase list
     */
    function name_generated(): string
    {
        $name_lst = $this->phrase_list()->names();
        return implode(",", $name_lst);
    }

    /**
     * @return array a list of the word and triple names
     */
    function names(user_message $msg): array
    {
        log_debug();

        // if not yet done, load, the words and triple list
        $this->load_lst($msg);

        return $this->phrase_list()->names();
    }

}