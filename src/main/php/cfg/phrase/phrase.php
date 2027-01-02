<?php

/*

    model/phrase/phrase.php - either a word or a triple
    ---------------------

    $phr is the suggested var name

    this object is not stored in the database in a separate table
    e.g. to build a selector the entries are caught either from the words or triples table

    If the user wants to overwrite a formula result, there are two possibilities for the technical realisation

    1. for each formula automatically a word with the special type "formula link" is created
        advantages:
            user value handling is in one table (values)
            formulas can be part of a triple
        disadvantages:
            the formula name is saved twice

    2. The result can directly be overwritten by the user
        advantages:
            the formula name is only saved once
        disadvantages:
            the probably huge result table needs an extra field to indicate user overwrites which makes the use of key/value databases more complicated

    There is a word increase and a formula that calculates the increase, so the solution 1. with formula link words is implemented

    The main sections of this object are
    - db const:          const for the database link
    - construct and map: including the mapping of the db row to this word object
    - set and get:       to capsule the vars from unexpected changes
    - modify:            change potentially all variables of this word object
    - cast:              create an api object and set the vars from an api json
    - load:              database access object (DAO) functions
    - sql fields:        field names for sql
    - load related:      load related objects from the database
    - data retrieval:    load related lists from the database
    - classification:    information what
    - info:              functions to make code easier to read
    - save:              manage to update the database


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

include_once paths::MODEL_HELPER . 'combine_named.php';
include_once paths::EXPORT . 'export_type_list.php';
include_once paths::DB . 'sql.php';
include_once paths::DB . 'sql_creator.php';
include_once paths::DB . 'sql_db.php';
include_once paths::DB . 'sql_field_type.php';
include_once paths::DB . 'sql_par.php';
include_once paths::DB . 'sql_par_type.php';
include_once paths::DB . 'sql_type.php';
include_once paths::MODEL_HELPER . 'data_object.php';
include_once paths::MODEL_HELPER . 'db_object_seq_id.php';
include_once paths::SHARED_HELPER . 'IdObject.php';
include_once paths::SHARED_HELPER . 'TextIdObject.php';
//include_once paths::MODEL_FORMULA . 'formula.php';
include_once paths::MODEL_FORMULA . 'formula_link.php';
include_once paths::MODEL_GROUP . 'group_list.php';
include_once paths::MODEL_HELPER . 'type_object.php';
include_once paths::MODEL_SANDBOX . 'sandbox.php';
include_once paths::MODEL_SANDBOX . 'sandbox_named.php';
include_once paths::MODEL_VALUE . 'value_list.php';
include_once paths::MODEL_VERB . 'verb_db.php';
include_once paths::MODEL_VERB . 'verb_list.php';
// loaded via word_db.php; language.php extends type_object, which may still be in the include chain here
//include_once paths::MODEL_LANGUAGE . 'language.php';
include_once paths::MODEL_USER . 'user.php';
include_once paths::MODEL_USER . 'user_db.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::MODEL_VALUE . 'value_base.php';
include_once paths::MODEL_WORD . 'word.php';
include_once paths::MODEL_WORD . 'word_list.php';
include_once paths::MODEL_WORD . 'triple.php';
include_once paths::MODEL_PHRASE . 'phrase.php';
include_once paths::SHARED . 'api.php';
include_once paths::SHARED_CONST . 'words.php';
include_once paths::SHARED_ENUM . 'foaf_direction.php';
include_once paths::SHARED_ENUM . 'languages.php';
include_once paths::SHARED_ENUM . 'messages.php';
include_once paths::SHARED_HELPER . 'Message.php';
include_once paths::SHARED_TYPES . 'api_type_list.php';
include_once paths::SHARED_TYPES . 'phrase_types.php';
include_once paths::SHARED_TYPES . 'verbs.php';
include_once paths::SHARED . 'json_fields.php';
include_once paths::SHARED . 'library.php';
include_once paths::SHARED_CONST_FIELDS . 'fields.php';
include_once paths::SHARED_CONST_FIELDS . 'phrase_fields.php';
include_once paths::SHARED_CONST_FIELDS . 'word_fields.php';
include_once paths::SHARED_CONST_FIELDS . 'triple_fields.php';
include_once paths::SHARED_CONST_FIELDS . 'formula_fields.php';

use Zukunft\ZukunftCom\main\php\cfg\db\sql;
use Zukunft\ZukunftCom\main\php\cfg\export\export_type_list;
use Zukunft\ZukunftCom\main\php\cfg\helper\combine_named;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_field_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type;
use Zukunft\ZukunftCom\main\php\cfg\helper\data_object;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_object_seq_id;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_link;
use Zukunft\ZukunftCom\main\php\cfg\group\group_list;
use Zukunft\ZukunftCom\main\php\cfg\helper\type_object;
use Zukunft\ZukunftCom\main\php\cfg\language\language;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_named;
use Zukunft\ZukunftCom\main\php\cfg\user\user_db;
use Zukunft\ZukunftCom\main\php\cfg\value\value_base;
use Zukunft\ZukunftCom\main\php\cfg\value\value_list;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb_db;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\cfg\word\word_list;
use Zukunft\ZukunftCom\main\php\cfg\word\triple;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\foaf_direction;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\helper\IdObject;
use Zukunft\ZukunftCom\main\php\shared\helper\Message;
use Zukunft\ZukunftCom\main\php\shared\helper\TextIdObject;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types as phrase_type_shared;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\phrase_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\word_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\triple_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\formula_fields;

class phrase extends combine_named
{

    /*
     * db const
     */

    // the database and JSON object duplicate field names for combined word and triples mainly to link phrases
    // *_SQL_TYP is the sql data type used for the field
    const string FLD_ID = 'phrase_id';
    const sql_field_type FLD_ID_SQL_TYP = sql_field_type::INT;
    const string FLD_NAME = 'phrase_name';
    // forward the const to enable usage of $this::CONST_NAME (the field name lives in phrase_fields)
    const string FLD_TYPE = phrase_fields::FLD_TYPE;
    const string FLD_TYPE_NAME = 'phrase_type_name'; // used for the log parameter only
    const sql_field_type FLD_TYPE_SQL_TYP = sql_field_type::INT_SMALL;

    // the common phrase database field names excluding the id and excluding the user-specific fields
    const array FLD_NAMES = array(
        phrase::FLD_TYPE
    );
    // list of the common user-specific database field names of phrases excluding the standard name field
    const array FLD_NAMES_USR_EX = array(
        fields::FLD_DESCRIPTION
    );
    // list of the common user-specific database field names of phrases
    const array FLD_NAMES_USR = array(
        phrase::FLD_NAME,
        fields::FLD_DESCRIPTION
    );
    // list of the common user-specific database field names of phrases
    const array FLD_NAMES_USR_NO_NAME = array(
        fields::FLD_DESCRIPTION
    );
    // list of the common user-specific numeric database field names of phrases
    const array FLD_NAMES_NUM_USR = array(
        fields::FLD_USAGE,
        fields::FLD_IMPACT,
        fields::FLD_EXCLUDED,
        fields::FLD_SHARE,
        fields::FLD_PROTECT
    );
    // list of phrase types used for the database views
    // using one array of sql table types per view
    const string TBL_PRIME_COM = 'phrases with an id less than 2^16 so that 4 phrase id fit in a 64 bit db key';
    const string TBL_PRIME_WHERE = '< 32767';
    const string TBL_COM = 'phrases with an id that is not prime';
    const array TBL_LIST = [
        [sql_type::PRIME, self::TBL_PRIME_WHERE, self::TBL_PRIME_COM],
        [sql_type::MOST, '', self::TBL_COM],
        [sql_type::PRIME, self::TBL_PRIME_WHERE, self::TBL_PRIME_COM, sql_type::USER],
        [sql_type::MOST, '', self::TBL_COM, sql_type::USER],
    ];
    // list of original tables that should be connoted with union
    // with fields used in the view
    const array TBL_FLD_LST_VIEW = [
        [word::class, [
            [word_fields::FLD_ID, phrase::FLD_ID],
            [user_db::FLD_ID],
            [word_fields::FLD_NAME, phrase::FLD_NAME],
            [fields::FLD_DESCRIPTION],
            [fields::FLD_USAGE],
            [fields::FLD_IMPACT],
            [phrase::FLD_TYPE],
            [fields::FLD_EXCLUDED],
            [fields::FLD_SHARE],
            [fields::FLD_PROTECT]
        ], word_fields::FLD_ID],
        [triple::class, [
            [triple_fields::FLD_ID, phrase::FLD_ID, '* -1'],
            [user_db::FLD_ID],
            [[triple_fields::FLD_NAME, triple_fields::FLD_NAME_GIVEN, triple_fields::FLD_NAME_AUTO], phrase::FLD_NAME],
            [fields::FLD_DESCRIPTION],
            [fields::FLD_USAGE],
            [fields::FLD_IMPACT],
            [phrase::FLD_TYPE],
            [fields::FLD_EXCLUDED],
            [fields::FLD_SHARE],
            [fields::FLD_PROTECT]
        ], triple_fields::FLD_ID]
    ];


    /*
     * construct and map
     */

    /**
     * always set the user because a phrase is always user-specific
     * @param user|word|triple|null $obj the word or triple that should be covered by the phrase
     * @param int|null $id the database id of the phrase (not the object!)
     */
    function __construct(user|word|triple|null $obj = null, int|null $id = null)
    {
        if ($obj == null) {
            // create a dummy word object to remember the user
            parent::__construct(new word(new user()));
        } else {
            if ($obj::class == user::class) {
                // create a dummy word object to remember the user
                parent::__construct(new word($obj));
            } else {
                parent::__construct($obj);
            }
        }
        if ($id != null) {
            $this->set_obj_from_id($id);
        }

    }

    function clone_reset(bool $keep_user): word|triple|phrase|TextIdObject
    {
        $obj = $this->obj->clone_reset($keep_user);
        if ($obj::class == word::class or $obj::class == triple::class) {
            $obj = $obj->phrase();
        }
        return $obj;
    }

    /**
     * map the common word and triple database fields to the phrase fields
     *
     * @param array|null $db_row with the data directly from the database
     * @param user_message $msg an earlier error stops the mapping before the id is set (docs/llm/dependent-errors.md)
     * @param string $id_fld the name of the id field as defined in this child and given to the parent
     * @return bool $msg->is_ok(); a missing row or a row without id is reported
     */
    function row_mapper_sandbox(?array $db_row, user_message $msg, string $id_fld = self::FLD_ID, string $fld_ext = ''): bool
    {
        $this->set_obj_id(0);
        if ($msg->is_ok()) {
            $result = false;
            if ($db_row !== false and $db_row !== null and $db_row !== []) {
                /* TODO Prio 2 try to used the object mapper
                if (array_key_exists(phrase::FLD_ID, $db_row)) {
                    $this->set_obj_from_id($db_row[phrase::FLD_ID]);
                    if ($this->type() == word::class) {
                        $result = $this->get_word()->row_mapper_sandbox($db_row, $load_std, $allow_usr_protect, $id_fld, $name_fld, $type_fld);
                    } elseif ($this->type() == triple::class) {
                        $result = $this->get_triple()->row_mapper_sandbox($db_row, $load_std, $allow_usr_protect, $id_fld, $name_fld, $type_fld);
                    } else {
                        log_warning('Term ' . $this->dsp_id() . ' is of unknown type');
                    }
                    // overwrite the phrase id in the object with the real object id
                    $this->set_id($db_row[$id_fld]);
                    $this->set_name($db_row[phrase::FLD_NAME . $fld_ext]);
                }
                */

                if ($db_row[$id_fld] > 0) {
                    // map a word
                    $wrd = new word($this->get_user());
                    $wrd->id = $db_row[$id_fld];
                    $wrd->set_name($db_row[phrase::FLD_NAME . $fld_ext]);
                    if (array_key_exists(fields::FLD_DESCRIPTION . $fld_ext, $db_row)) {
                        $wrd->description = $db_row[fields::FLD_DESCRIPTION . $fld_ext];
                    }
                    if (array_key_exists(phrase::FLD_TYPE . $fld_ext, $db_row)) {
                        $wrd->type_id = $db_row[phrase::FLD_TYPE . $fld_ext];
                    }
                    if (array_key_exists(fields::FLD_EXCLUDED . $fld_ext, $db_row)) {
                        $wrd->excluded = $db_row[fields::FLD_EXCLUDED . $fld_ext];
                    }
                    if (array_key_exists(fields::FLD_SHARE . $fld_ext, $db_row)) {
                        $wrd->set_share_id($db_row[fields::FLD_SHARE . $fld_ext]);
                    }
                    if (array_key_exists(fields::FLD_PROTECT . $fld_ext, $db_row)) {
                        $wrd->set_protection_id($db_row[fields::FLD_PROTECT . $fld_ext]);
                    }
                    // without the owner is_readable_by would hide a private word from its owner
                    if (array_key_exists(user_db::FLD_ID . $fld_ext, $db_row)) {
                        $wrd->set_owner_id($db_row[user_db::FLD_ID . $fld_ext]);
                    }
                    $this->obj = $wrd;
                    $result = true;
                } elseif ($db_row[$id_fld] < 0) {
                    // map a triple
                    $trp = new triple($this->get_user());
                    $trp->id = $db_row[$id_fld] * -1;
                    $name = $db_row[phrase::FLD_NAME . $fld_ext];
                    if ($name != null) {
                        $trp->set_name($db_row[phrase::FLD_NAME . $fld_ext]);
                    }
                    if (array_key_exists(fields::FLD_DESCRIPTION . $fld_ext, $db_row)) {
                        $trp->description = $db_row[fields::FLD_DESCRIPTION . $fld_ext];
                    }
                    if (array_key_exists(phrase::FLD_TYPE . $fld_ext, $db_row)) {
                        $trp->type_id = $db_row[phrase::FLD_TYPE . $fld_ext];
                    }
                    if (array_key_exists(fields::FLD_EXCLUDED . $fld_ext, $db_row)) {
                        $trp->excluded = $db_row[fields::FLD_EXCLUDED . $fld_ext];
                    }
                    if (array_key_exists(fields::FLD_SHARE . $fld_ext, $db_row)) {
                        $trp->set_share_id($db_row[fields::FLD_SHARE . $fld_ext]);
                    }
                    if (array_key_exists(fields::FLD_PROTECT . $fld_ext, $db_row)) {
                        $trp->set_protection_id($db_row[fields::FLD_PROTECT . $fld_ext]);
                    }
                    if (array_key_exists(user_db::FLD_ID . $fld_ext, $db_row)) {
                        $trp->set_owner_id($db_row[user_db::FLD_ID . $fld_ext]);
                    }
                    // not yet loaded with initial load
                    // $trp->name = $db_row[triple_fields::FLD_NAME_GIVEN . $fld_ext];
                    // $trp->from->set_id($db_row[triple_fields::FLD_FROM]);
                    // $trp->to->set_id($db_row[triple_fields::FLD_TO]);
                    // $trp->verb->set_id($db_row[verb_db::FLD_ID]);
                    $this->obj = $trp;
                    $result = true;
                }
            }
            // reported like in db_object_seq_id::row_mapper, so that a list does not add an empty phrase
            if (!$result) {
                $msg->add(msg_id::DB_ROW_ID_MISSING, [
                    msg_id::VAR_CLASS_NAME => library::class_to_name_translated($this::class),
                    msg_id::VAR_NAME => $id_fld,
                ]);
            }
        }
        return $msg->is_ok();
    }

    /**
     * map a phrase api json to this model phrase object
     * @param array $api_json the api array with the phrase values that should be mapped
     * @param user_message $msg if the mapping is incomplete the human-readable message what happened and how to solve it
     * @return bool true if the mapping has been completed successfully
     */
    function api_mapper(array $api_json, user_message $msg): bool
    {
        if (!array_key_exists(json_fields::ID, $api_json)) {
            log_warning('Missing id in api_json');
        } else {
            if ($api_json[json_fields::ID] > 0) {
                $wrd = new word($this->get_user());
                if ($wrd->api_mapper($api_json, $msg)) {
                    $this->obj = $wrd;
                }
            } else {
                $trp = new triple($this->get_user());
                $api_json[json_fields::ID] = $api_json[json_fields::ID] * -1;
                if ($trp->api_mapper($api_json, $msg)) {
                    $this->obj = $trp;
                }
            }
        }
        return $msg->is_ok();
    }


    /*
     * set and get
     */

    function obj(): IdObject|TextIdObject|word|triple|value_base|null
    {
        return $this->obj;
    }

    /**
     * check if the requesting user may read this phrase by delegating to its underlying word or
     * triple (both carry the sandbox read scope); used at the api read boundary so a phrase cannot
     * disclose another user's non-public word/triple (see sandbox::is_readable_by)
     *
     * @param user|null $usr the user who has requested to read this phrase
     * @return bool true if the phrase may be disclosed to the given user
     */
    function is_readable_by(?user $usr): bool
    {
        $obj = $this->obj();
        if ($obj instanceof sandbox) {
            $result = $obj->is_readable_by($usr);
        } else {
            // a phrase not backed by a word or triple is public
            $result = true;
        }
        return $result;
    }

    /**
     * set the object id based on the given term id
     * must have the same logic as the api and the frontend
     *
     * @param int $id the term (not the object!) id
     * @return void
     */
    function set_id(int $id): void
    {
        // TODO Prio 2 check if not set_id should be used
        $this->set_obj_id(abs($id));
    }

    function set_obj_from_id(int $id): void
    {
        if ($id > 0) {
            $wrd = new word($this->get_user());
            $wrd->id = $id;
            $this->obj = $wrd;
        } elseif ($id < 0) {
            $trp = new triple($this->get_user());
            $trp->id = $id * -1;
            $this->obj = $trp;
        } else {
            log_warning('id of a phrase is not expected to be zero');
        }
    }

    /**
     * set the phrase id based id the word or triple id
     * must have the same logic as the database view and the frontend
     *
     * @param int $id the object id that is converted to the phrase id
     * @param string $class the class of the phrase object
     * @return void
     */
    function set_id_from_obj(int $id, string $class): void
    {
        if ($class == word::class) {
            $this->obj = new word($this->get_user());
            $this->set_obj_id($id);
        } elseif ($class == triple::class) {
            $this->obj = new triple($this->get_user());
            $this->set_obj_id($id);
        }
        $this->obj()->id = $id;
    }

    /**
     * create the expected object based on the given class
     * @param string $class the calling class name
     * @return void
     */
    private function set_obj_from_class(string $class): void
    {
        if ($class == word::class) {
            $this->obj = new word($this->get_user());
        } elseif ($class == triple::class) {
            $this->obj = new triple($this->get_user());
        } else {
            log_err('Unexpected class ' . $class . ' when creating phrase ' . $this->dsp_id());
        }
    }

    /**
     * set the name of the phrase object, which is also the name of the phrase
     *
     * @param string|null $name the name of the phrase set in the related object
     * @param string $class the class of the phrase object can be set to force the creation of the related object
     * @return void
     */
    function set_name(string|null $name, string $class = ''): void
    {
        if ($class != '' and $this->obj == null) {
            $this->set_obj_from_class($class);
        }
        $this->obj()->set_name($name);
    }

    /**
     * set the user of the phrase
     *
     * @param user $usr the person who wants to access the phrase
     * @return void
     */
    function set_user(user $usr): void
    {
        $this->obj()->set_user($usr);
    }

    /**
     * @return int the id of the user or 0 if the user is not set
     */
    function get_user_id(): int
    {
        return $this->obj()->get_user_id();
    }

    /**
     * @return int|null the id of the owner if the user is not set
     */
    function owner_id(): ?int
    {
        return $this->obj()->owner_id();
    }

    /**
     * @return string|null the description of this phrase or term object based on the word, verb, triple or formula
     */
    function get_description(): ?string
    {
        return $this->obj()->description;
    }

    /**
     * @return string|null the code id of the word or triple e.g. "font" or null if it has none
     */
    function code_id(): ?string
    {
        return $this->obj()->get_code_id();
    }

    function share_id(): ?int
    {
        return $this->obj()->share_id();
    }

    function protection_id(): ?int
    {
        return $this->obj()->protection_id();
    }

    function from_id(): int
    {
        if ($this->is_word()) {
            return 0;
        } else {
            return $this->obj()->from_id();
        }
    }

    function get_verb_id(): int
    {
        if ($this->is_word()) {
            return 0;
        } else {
            return $this->obj()->get_verb_id();
        }
    }

    /**
     * @return string the name the user has given to the triple of this phrase or an empty
     *                string for a word and for a triple that only has its generated name
     */
    function name_given(): string
    {
        if ($this->is_word()) {
            return '';
        } else {
            return $this->obj()->name_given() ?? '';
        }
    }

    function to_id(): int
    {
        if ($this->is_word()) {
            return 0;
        } else {
            return $this->obj()->to_id();
        }
    }

    function get_view_id(): int
    {
        return $this->obj()->get_view_id();
    }

    /**
     * @return int how often the word or triple of this phrase is used, 0 if not yet counted
     */
    function usage(): int
    {
        return $this->obj()->usage ?? 0;
    }

    /**
     * @return float the impact of the word or triple of this phrase, 0 if not yet rated
     */
    function impact(): float
    {
        return $this->obj()->impact ?? 0.0;
    }

    function is_similar(phrase|term|type_object|sandbox|null $obj_to_check): bool
    {
        $result = false;
        if ($obj_to_check !== null) {
            if ($obj_to_check::class == phrase::class or $obj_to_check::class == term::class) {
                $result = $this->obj()->is_similar($obj_to_check->obj());
            } else {
                $result = $this->obj()->is_similar($obj_to_check);
            }
        }
        return $result;
    }

    function is_same(phrase|term|type_object|sandbox|null $obj_to_check): bool
    {
        $result = false;
        if ($obj_to_check !== null) {
            if ($obj_to_check::class == phrase::class or $obj_to_check::class == term::class) {
                $result = $this->obj()->is_same($obj_to_check->obj());
            } else {
                $result = $this->obj()->is_same($obj_to_check);
            }
        }
        return $result;
    }

    /**
     * set the value to rank the words by usage
     *
     * @param int|null $usage a higher value moves the word to the top of the selection list
     * @return void
     */
    function set_usage(?int $usage): void
    {
        $this->obj()->usage = $usage;
    }

    /**
     * set the value to rank the words by impact
     *
     * @param float|null $impact a higher value moves the word to the top of the selection list
     * @return void
     */
    function set_impact(?float $impact): void
    {
        $this->obj()->impact = $impact;
    }

    /**
     * @return int the id of the phrase witch is (corresponding to id_obj())
     * e.g 1 for a word, -1 for a triple
     */
    function id(): int
    {
        if ($this->is_word()) {
            return $this->obj_id();
        } else {
            return $this->obj_id() * -1;
        }
    }

    /**
     * @return int the id of the containing object
     * e.g. if the phrase id is  1 and the object is a word   with id 1 simply 1 is returned
     * but  if the phrase id is -1 and the object is a triple with id 1   also 1 is returned
     */
    function id_obj(): int
    {
        if ($this->obj == null) {
            return 0;
        } else {
            return $this->obj()->id();
        }
    }

    /**
     * @param bool $ignore_excluded force to include also the excluded names e.g. for import
     * @return string the name of the phrase
     */
    function name(bool $ignore_excluded = false): string|null
    {
        if ($this->obj == null) {
            return '';
        } else {
            return $this->obj()->name($ignore_excluded);
        }
    }

    /**
     * @return string the name of the word or triple type
     */
    function type_name(): string
    {
        if ($this->obj == null) {
            return '';
        } else {
            return $this->obj()->type_name();
        }
    }

    /**
     * @return user the person who wants to see the phrase
     */
    function get_user(): user
    {
        return $this->obj()->get_user();
    }

    /**
     * @return int|null a higher number indicates a higher usage
     */
    function get_usage(): ?int
    {
        return $this->obj()->usage;
    }

    /**
     * @return float|null a higher number indicates a higher impact
     */
    function get_impact(): ?float
    {
        return $this->obj()->impact;
    }

    /**
     * check if the word or triple can be added to the database
     * if all related words or triples are added
     * the differentiation to the db_ready is relevant to save a list of triples to the database
     * where some triples are part of other triples that have to be added with another save list attempt
     * @param user_message|Message $msg fill up with the message if this word or triple might be read to be added to the database
     * @return bool true if another save list attempt is expected to add more words or triples to the database
     */
    function can_be_ready(user_message|Message $msg): bool
    {
        return $this->obj()->can_be_ready($msg);
    }

    /**
     * checks if the word or triple object can be added to the database
     *
     * @param user_message|Message $msg the explanation for the user why the underlying word or triple cannot yet be added to the database
     * @return true if all mandatory vars of the underlying object are set and the phrase can be stored in the database
     */
    function db_ready(user_message|Message $msg): bool
    {
        return $this->obj()->db_ready($msg);
    }

    /**
     * @return bool true if it has a valid id and name and the phrase is expected to be stored in the database
     */
    function is_valid(): bool
    {
        return $this->obj()->is_valid();
    }

    function fob(): sandbox_named|combine_named|null
    {
        if ($this->is_triple()) {
            return $this->obj()?->fob();
        } else {
            return null;
        }
    }

    function tob(): sandbox_named|combine_named|null
    {
        if ($this->is_triple()) {
            return $this->obj()?->tob();
        } else {
            return null;
        }
    }

    function from_empty(): bool
    {
        if ($this->is_triple()) {
            return $this->obj()->from_empty();
        } else {
            return true;
        }
    }

    function to_empty(): bool
    {
        if ($this->is_triple()) {
            return $this->obj()->to_empty();
        } else {
            return true;
        }
    }


    /*
     * modify
     */

    /**
     * fill this word or triple based on the given phrase
     *
     * @param phrase|db_object_seq_id $phr word with the values that should be updated e.g. based on the import
     * @param user $usr_req the user who has requested the fill
     * @return user_message a warning in case of a conflict e.g. due to a missing change time
     */
    function fill(phrase|db_object_seq_id $phr, user $usr_req): user_message
    {
        // a step of the recursive fill chain whose caller merges the result; see the evaluated
        // decision in pending_prio_2.md not to thread the ~35 fill definitions through 47 callers
        $msg = new user_message();
        if ($this->is_word()) {
            if ($phr::class == phrase::class) {
                if ($phr->is_word()) {
                    $msg->merge($this->obj()->fill($phr->word(), $usr_req));
                } else {
                    $msg->add(msg_id::FILL_WORD_WITH_OTHER,
                        [
                            msg_id::VAR_WORD_NAME => $this->dsp_id(),
                            msg_id::VAR_NAME => $phr->dsp_id(),
                        ]);
                }
            } elseif ($phr::class == word::class) {
                $msg->merge($this->obj()->fill($phr, $usr_req));
            } else {
                $msg->add(msg_id::FILL_WORD_WITH_OTHER,
                    [
                        msg_id::VAR_WORD_NAME => $this->dsp_id(),
                        msg_id::VAR_NAME => $phr->dsp_id(),
                    ]);
            }
        } else {
            if ($phr::class == phrase::class) {
                if ($phr->is_triple()) {
                    $msg->merge($this->obj()->fill($phr->triple(), $usr_req));
                } else {
                    $msg->add(msg_id::FILL_TRIPLE_WITH_OTHER,
                        [
                            msg_id::VAR_TRIPLE_NAME => $this->dsp_id(),
                            msg_id::VAR_NAME => $phr->dsp_id(),
                        ]);
                }
            } elseif ($phr::class == triple::class) {
                $msg->merge($this->obj()->fill($phr, $usr_req));
            } else {
                $msg->add(msg_id::FILL_WORD_WITH_OTHER,
                    [
                        msg_id::VAR_TRIPLE_NAME => $this->dsp_id(),
                        msg_id::VAR_NAME => $phr->dsp_id(),
                    ]);
            }
        }
        return $msg;
    }


    /*
     * cast
     */

    /**
     * @return word|IdObject|TextIdObject|null the word object or null
     */
    function word(): word|IdObject|TextIdObject|null
    {
        if ($this->is_word()) {
            return $this->obj();
        } else {
            return null;
        }
    }

    /**
     * @return triple|IdObject|TextIdObject|null the triple object or null
     */
    function triple(): triple|IdObject|TextIdObject|null
    {
        if ($this->is_word()) {
            return null;
        } else {
            return $this->obj();
        }
    }

    function term(): term
    {
        $trm = new term($this->get_user());
        if ($this->obj != null) {
            $trm->obj = $this->obj;
            $trm->set_id_from_obj($this->id_obj(), $this->obj::class);
        }
        return $trm;
    }


    /*
     * im- and export
     */

    /**
     * set the vars of this phrase object based on the given json without writing to the database
     *
     * @param array $in_ex_json an array with the data of the json object
     * @param user_message $msg to enrich with warnings, problems and solutions
     * @param data_object|null $dto the data object that contains the already imported formulas
     * @return bool true if everything was fine
     */
    function import_mapper(
        array        $in_ex_json,
        user_message $msg,
        ?data_object $dto = null
    ): bool
    {
        // reset the all parameters for these formula link object but keep the user
        $this->reset(true);

        if (array_key_exists(json_fields::OBJECT_CLASS, $in_ex_json)) {
            $class = $in_ex_json[json_fields::OBJECT_CLASS];
            if ($class == json_fields::CLASS_WORD) {
                $wrd = new word($this->get_user());
                $wrd->import_mapper($in_ex_json, $msg, $dto);
                $this->set_obj($wrd);
            } elseif ($class == json_fields::CLASS_TRIPLE) {
                $trp = new triple($this->get_user());
                $trp->import_mapper($in_ex_json, $msg, $dto);
                $this->set_obj($trp);
            } else {
                $msg->add_err(msg_id::IMPORT_FAILED, [
                    msg_id::VAR_SUMMARY => 'the class "' . $class . '" of a phrase is neither a word nor a triple'
                ]);
            }
        }

        return $msg->is_ok();
    }

    function export_json(user_message $msg, export_type_list|array $exp_typ = [], bool $do_load = true): array
    {
        return $this->obj()->export_json($msg, $exp_typ, $do_load);
    }


    /*
     * load
     */

    /**
     * test if the name is used already via view table and just load the main parameters
     * @param string $name the name of the phrase and the related word, triple, formula or verb
     * @return int the id of the object found and zero if nothing is found
     */
    function load_by_name(string $name, user_message $msg): int
    {
        global $db_con;

        log_debug($name);
        $qp = $this->load_sql_by_name($db_con->sql_creator(), $name);
        return $this->load($qp, $msg);
    }

    /**
     * load the word or, if no word has the name, the triple with the name in the language of the request,
     * which the phrase view cannot find, because it has only the names of the default language
     * e.g. a phrase that the calculator editor on a page in German names or a part of a generated triple name
     *
     * @param string $name the name of the word or triple in the language of the request e.g. "Mathematik"
     * @param user_message $msg with the language of the request
     * @return int the phrase id of the word or triple found and zero if nothing is found
     */
    function load_by_name_in_language(string $name, user_message $msg): int
    {
        $wrd = new word($this->get_user());
        if ($wrd->load_by_name($name, $msg) != 0) {
            $this->set_obj($wrd);
        } else {
            // the search of a triple by its generated name in a language ends, because each part is shorter
            $trp = new triple($this->get_user());
            $trp->load_by_name($name, $msg);
            $this->set_obj($trp);
        }
        return $this->id();
    }

    /**
     * load the word or, if no word has the code id, the triple with the code id like load_by_name_in_language,
     * e.g. the system triple "global problem", which the frontend selects by its code id, because its name depends on
     * the language of the request
     *
     * @param string $code_id the code id of the word or triple e.g. triples::GLOBAL_PROBLEM_CODE_ID
     * @param user_message $msg to report a problem of the database
     * @return int the phrase id of the word or triple found and zero if nothing is found
     */
    function load_by_code_id(string $code_id, user_message $msg): int
    {
        $wrd = new word($this->get_user());
        if ($wrd->load_by_code_id($code_id, $msg) != 0) {
            $this->set_obj($wrd);
        } else {
            $trp = new triple($this->get_user());
            $trp->load_by_code_id($code_id, $msg);
            $this->set_obj($trp);
        }
        return $this->id();
    }

    /**
     * load the main phrase parameters by id from the database phrase view
     * @param int $id the id of the phrase as defined in the database phrase view
     *                must be a negative id for triples
     * @return int the id of the object found and zero if nothing is found
     */
    function load_by_id(int $id, user_message $msg): int
    {
        global $db_con;

        log_debug($id);
        $qp = $this->load_sql_by_id($db_con->sql_creator(), $id);
        return $this->load($qp, $msg);
    }

    /**
     * load a phrase from the database view
     * @param sql_par $qp the query parameters created by the calling function
     * @return int the id of the object found and zero if nothing is found
     */
    private
    function load(sql_par $qp, user_message $msg): int
    {
        global $db_con;

        // reset the id first so that a missing database row is reported with id 0
        // also within the object and never with a stale id (see db_object_seq_id::load)
        $this->set_id(0);
        $db_row = $db_con->get1($qp, $msg);
        if ($db_row !== false and $db_row !== null and $db_row !== []) {
            $this->row_mapper_sandbox($db_row, $msg);
        }
        return $this->id();
    }

    /**
     * create an SQL statement to retrieve a phrase by name from the database
     *
     * @param sql_creator $sc with the target db_type set
     * @param string $name the name of the phrase and the related word, triple, formula or verb
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_by_name(sql_creator $sc, string $name): sql_par
    {
        $qp = $this->load_sql($sc, sql_db::FLD_NAME);
        // the name that the user has given the phrase, like word and triple (sandbox_named::load_sql_by_name)
        $sc->add_where(phrase::FLD_NAME, $name, sql_par_type::TEXT_USR);
        $qp->sql = $sc->sql();
        $qp->par = $sc->get_par();

        return $qp;
    }

    /**
     * create an SQL statement to retrieve a phrase by phrase id (not the object id) from the database
     *
     * @param sql_creator $sc with the target db_type set
     * @param int $id the id of the phrase as defined in the database phrase view
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_by_id(sql_creator $sc, int $id): sql_par
    {
        $qp = $this->load_sql($sc, sql_db::FLD_ID);
        $sc->add_where(phrase::FLD_ID, $id);
        $qp->sql = $sc->sql();
        $qp->par = $sc->get_par();

        return $qp;
    }

    /**
     * create the common part of an SQL statement to retrieve a phrase from the database view
     * uses the phrase view which includes only the most relevant fields of words or triples
     *
     * @param sql_creator $sc with the target db_type set
     * @param string $query_name the name of the query use to prepare and call the query
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    private
    function load_sql(sql_creator $sc, string $query_name): sql_par
    {
        $qp = new sql_par(self::class);
        $qp->name .= $query_name;

        $sc->set_class(self::class);
        $sc->set_name($qp->name);
        // the user row of the requesting user e.g. with the name that the user has given the phrase
        $sc->set_usr($this->get_user_id());

        $sc->set_fields(self::FLD_NAMES);
        $sc->set_usr_fields(self::FLD_NAMES_USR_EX);
        $sc->set_usr_num_fields(self::FLD_NAMES_NUM_USR);

        return $qp;
    }


    /*
     * sql fields
     */

    function name_field(): string
    {
        return self::FLD_NAME;
    }


    /*
     * load related
     */

    function load_obj(user_message $msg): bool
    {
        $result = 0;
        if ($this->is_triple()) {
            $trp = new triple($this->get_user());
            $result = $trp->load_by_id($this->obj_id(), $msg);
            $this->obj = $trp;
            // TODO Prio 3 check: $this->set_name($trp->name()); // is this really useful? better save execution time and have longer code using ->obj()->name
            log_debug('triple ' . $this->dsp_id());
        } elseif ($this->is_word()) {
            $wrd = new word($this->get_user());
            $result = $wrd->load_by_id($this->obj_id(), $msg);
            $this->obj = $wrd;
            $this->set_name($wrd->name());
            log_debug('word ' . $this->dsp_id());
        }
        if ($result != 0) {
            return true;
        } else {
            return false;
        }
    }

    /**
     * get the main word object
     * e.g. ???
     * assumes that the phrase has already been loaded
     *
     * @return object|null
     */
    function main_word(user_message $msg): ?object
    {
        log_debug($this->dsp_id());
        $result = null;

        if ($this->id() != 0 and $this->name() == '') {
            $this->load_by_id($this->id(), $msg);
        }
        if ($this->id() == 0 and $this->name() != '') {
            $this->load_by_name($this->name(), $msg);
        }
        if ($this->id() < 0) {
            $lnk = $this->obj();
            $lnk->reload_objects($msg); // try to be on the save side, and it is anyway checked if loading is really needed
            $result = $lnk->fob();
        } elseif ($this->id() > 0) {
            $result = $this->obj;
        } else {
            log_err('"' . $this->name() . '" has unknown type which is not expected for a phrase.', "phrase->main_word");
        }
        if ($result != null) {
            log_debug('done ' . $result->dsp_id());
        }
        return $result;
    }

    /**
     * select the best definition of "now" related to this word or triple
     * e.g. if this word is "year" and now is 18. Dez 2025 09:05, the triple "2025 (year)" is returned if in the list
     * @return phrase that best matches the definition of now bases on this word
     */
    function related_now(phrase_list $phr_lst): phrase
    {
        $phr = new phrase();
        return $phr;
    }

    /**
     * to enable the recursive function in work_link
     * TODO Prio 1 add a list of triple already split to detect endless loops
     */
    function wrd_lst(user_message $msg): word_list
    {
        $wrd_lst = new word_list($this->get_user());
        if ($this->is_triple()) {
            // load the triple if only its id is known, e.g. when it is the from/to of
            // another triple, where the row mapper sets the linked phrase by id only;
            // without this the recursive word collection would miss the from/to and type
            if ($this->obj()->name() == '') {
                $this->load_obj($msg);
            }
            $trp = $this->obj();
            $sub_wrd_lst = $trp->wrd_lst($msg);
            foreach ($sub_wrd_lst->lst() as $wrd) {
                $wrd_lst->add($wrd);
            }
        } else {
            $wrd = $this->obj();
            $wrd_lst->add($wrd);
        }
        return $wrd_lst;
    }

    /**
     * return either the word type id or the word link type id
     * e.g. 2020 can be a year but also any other identification number e.g. a valor number,
     * so if there is both in the database, the type must be saved on the word link instead of the word
     */
    function type_id(user_message $msg): ?int
    {
        $result = null;
        $result = $this->obj()?->type_id($msg);
        if ($result == null or $result == 0) {
            $wrd = $this->main_word($msg);
            if ($wrd != null) {
                $result = $wrd->type_id($msg);
            }
        }

        log_debug('for ' . $this->dsp_id() . ' is ' . $result);
        return $result;
    }

    function type_code_id(user_message $msg): string|null
    {
        global $sys;
        return $sys->typ_lst->phr_typ->code_id($this->type_id($msg));
    }

    /**
     * if there is just one formula linked to the phrase, get it
     * TODO Prio 2 separate the query parameter creation and add a unit test
     * TODO Prio 2 allow also to retrieve a list of formulas
     * TODO Prio 2 get the user-specific list of formulas
     * @param user_message $msg to enrich with problems and suggested solutions
     */
    function formula(user_message $msg): formula
    {
        global $db_con;

        $db_con->set_class(formula_link::class);
        $qp = new sql_par(self::class);
        $qp->name = 'phrase_formula_by_id';
        $db_con->set_name($qp->name);
        $db_con->set_link_fields(formula_fields::FLD_ID, phrase::FLD_ID);
        $db_con->set_where_link_no_fld(0, 0, $this->id());
        $qp->sql = $db_con->select_by_set_id();
        $qp->par = $db_con->get_par();
        $db_row = $db_con->get1($qp, $msg);
        $frm = new formula($this->get_user());
        if ($db_row !== false and $db_row !== null and $db_row !== []) {
            if ($db_row[formula_fields::FLD_ID] > 0) {
                $frm->load_by_id($db_row[formula_fields::FLD_ID], $msg);
            }
        }

        return $frm;
    }

    /*
     * data retrieval
     */

    /**
     * get a list of all values related to this phrase
     */
    function val_lst(user_message $msg): value_list
    {
        $lib = new library();
        log_debug('for ' . $this->dsp_id() . ' and user "' . $this->get_user()->name . '"');
        $val_lst = new value_list($this->get_user());
        $val_lst->load_by_phr($this, $msg);
        log_debug('got ' . $lib->dsp_count($val_lst->lst()));
        return $val_lst;
    }

    /**
     * get a list of verbs either pointing to or from this phrase
     * e.g. for Zurich and direction up the list contains at least the verb "is", because Zurich is a canton is default triple
     *
     * @param foaf_direction $direction UP or DOWN to select the direction
     * @returns verb_list with all used verbs in the given direction
     */
    function vrb_lst(foaf_direction $direction, user_message $msg): verb_list
    {
        global $db_con;
        $lib = new library();

        log_debug('for ' . $this->dsp_id());
        $vrb_lst = new verb_list($this->get_user());
        $vrb_lst->load_by_linked_phrases($db_con, $this, $direction, $msg);
        log_debug('got ' . $lib->dsp_count($vrb_lst->lst()));
        return $vrb_lst;
    }

    /**
     * @return phrase_list with all phrases where this phrase is used
     */
    function all_parents(user_message $msg): phrase_list
    {
        $phr_lst = new phrase_list($this->get_user());
        $phr_lst->add($this);
        return $phr_lst->foaf_parents($msg);
    }

    /**
     * @return phrase_list with all phrases "below" this phrase
     */
    function all_children(user_message $msg): phrase_list
    {
        log_debug($this->dsp_id());
        $phr_lst = new phrase_list($this->get_user());
        $phr_lst->add($this);
        return $phr_lst->foaf_children($msg);
    }

    /**
     * @return phrase_list with all related phrases of this phrase
     */
    function all_related(user_message $msg): phrase_list
    {
        $phr_lst = new phrase_list($this->get_user());
        $phr_lst->add($this);
        return $phr_lst->foaf_related($msg);
    }

    function groups(user_message $msg): group_list
    {
        $lst = new group_list($this->get_user());
        $lst->load_by_phr($this, $msg);
        return $lst;
    }

    /**
     * helper function that returns a phrase list object just with this phrase object
     * @return phrase_list
     */
    function lst(): phrase_list
    {
        $phr_lst = new phrase_list($this->get_user());
        $phr_lst->add($this);
        return $phr_lst;
    }

    /**
     * helper function that returns the direct children of this phrase without this phrase
     * @return phrase_list
     */
    function direct_children(user_message $msg): phrase_list
    {
        return $this->lst()->direct_children($msg);
    }


    /**
     * returns a list of phrase that are related to this word e.g. for "ABB" it will return "company" (but not "ABB"???)
     */
    function is(user_message $msg): phrase_list
    {
        $this_lst = $this->lst();
        $phr_lst = $this_lst->is($msg);
        // in case of a triple use at least the initial parent phrase,
        if ($this->is_triple()) {
            $phr_lst->add($this->obj()->get_to());
        }
        //$phr_lst->add($this,);
        log_debug($this->dsp_id() . ' is a ' . $phr_lst->dsp_name());
        return $phr_lst;
    }


    /*
     * classification
     */

    /**
     * @return bool true if this phrase is a word or supposed to be a word
     */
    function is_word(): bool
    {
        $result = false;
        if ($this->obj() !== null) {
            if ($this->obj()::class == word::class) {
                $result = true;
            }
        }
        return $result;
    }

    /**
     * @return bool true if this phrase is a triple or supposed to be a triple
     */
    function is_triple(): bool
    {
        $result = false;
        if (isset($this->obj)) {
            if (get_class($this->obj) == triple::class) {
                $result = true;
            }
        }
        return $result;
    }

    /**
     * @return bool true if this phrase is a formula or supposed to be a formula
     */
    private
    function is_formula(): bool
    {
        $result = false;
        if (isset($this->obj)) {
            if (get_class($this->obj) == formula::class) {
                $result = true;
            }
        }
        return $result;
    }


    /*
     * info
     */

    /**
     * check if the word or triple in the database needs to be updated
     * e.g. for import if this word has only the name set, the protection should not be updated in the database
     *
     * @param phrase $db_phr the word or triple as saved in the database
     * @param user_message $msg to collect the messages
     * @return bool true if this word has infos that should be saved in the database
     */
    function needs_db_update(phrase $db_phr, user_message $msg): bool
    {
        if ($this->is_word() and $db_phr->is_word()) {
            $wrd = $this->obj();
            $db_wrd = $db_phr->obj();
            return $wrd->needs_db_update($db_wrd, $msg);
        } elseif ($this->is_triple() and $db_phr->is_triple()) {
            $trp = $this->obj();
            $db_trp = $db_phr->obj();
            return $trp->needs_db_update($db_trp, $msg);
        } else {
            return true;
        }
    }

    /**
     * @param string $type the ENUM string of the fixed type
     * @returns bool true if the word has the given type
     */
    function is_type(string $type): bool
    {
        if ($this->is_word()) {
            $wrd = $this->obj();
            return $wrd->is_type($type);
        } elseif ($this->is_triple()) {
            $trp = $this->obj();
            return $trp->is_type($type);
        } else {
            return false;
        }
    }

    function no_id_but_name(): bool
    {
        if ($this->is_word()) {
            $wrd = $this->obj();
            return $wrd->no_id_but_name();
        } elseif ($this->is_triple()) {
            $trp = $this->obj();
            return $trp->no_id_but_name();
        } else {
            return false;
        }
    }

    function is_excluded(): bool
    {
        if ($this->is_word()) {
            $wrd = $this->obj();
            return $wrd->is_excluded();
        } elseif ($this->is_triple()) {
            $trp = $this->obj();
            return $trp->is_excluded();
        } else {
            return false;
        }
    }


    public static function cmp($a, $b): string
    {
        return strcmp($a->name(), $b->name());
    }

    // returns a list of words that are related to this word e.g. for "ABB" it will return "company" (but not "ABB"???)
    /*  function is () {
        if ($this->id() > 0) {
          $wrd_lst = $this->parents();
        } else {
        }

        zu_debug('phrase->is -> '.$this->dsp_id().' is a '.$wrd_lst->name());
        return $wrd_lst;
      } */

    // true if the word id has an "is a" relation to the related word
    // e.g.for the given word string
    function is_a(phrase $related_phrase, user_message $msg): bool
    {
        log_debug($this->dsp_id() . ',' . $related_phrase->name());

        $result = false;
        $lib = new library();
        $is_phrases = $this->is($msg); // should be taken from the original array to increase speed
        if (in_array($related_phrase->id(), $is_phrases->id_lst())) {
            $result = true;
        }

        log_debug($lib->dsp_bool($result) . $this->id());
        return $result;
    }

    // TODO Prio 2 deprecate and replace by phase list functions
    // SQL to list the user phrases (related to a type if needed)
    function sql_list($type): string
    {
        log_debug();
        global $db_con;
        global $sys;

        $sql_type_from = '';
        $sql_type_where = '';
        // a user row of another language is a translation, so only the user row of the default language is used
        $usr_lan = ' ' . sql::AND . ' u.' . language::FLD_ID . ' = ' . languages::DEFAULT_ID . ' ';

        // if no phrase type is define, list all words and triples
        // TODO Prio 2 but if word has several types don't offer to the user to select the simple word
        //                                                      ^
        $sql_words = 'SELECT DISTINCT w.word_id AS id,
                             ' . $db_con->get_usr_field("word_name", "w", "u", sql_db::FLD_FORMAT_TEXT, "name") . ',
                             ' . $db_con->get_usr_field("excluded", "w", "u", sql_db::FLD_FORMAT_BOOL) . '
                        FROM words w
                   LEFT JOIN user_words u ON u.word_id = w.word_id
                                         AND u.user_id = ' . $this->get_user()->id . $usr_lan;
        $sql_triples = 'SELECT DISTINCT l.triple_id * -1 AS id,
                               ' . $db_con->get_usr_field("name_given", "l", "u", sql_db::FLD_FORMAT_TEXT, "name") . ',
                               ' . $db_con->get_usr_field("excluded", "l", "u", sql_db::FLD_FORMAT_BOOL) . '
                          FROM triples l
                     LEFT JOIN user_triples u ON u.triple_id = l.triple_id
                                                AND u.user_id = ' . $this->get_user()->id . $usr_lan;

        if (isset($type)) {
            if ($type->id > 0) {

                // select all phrase ids of the given type e.g. ABB, DANONE, Zurich
                $sql_where_exclude = 'excluded = 0';
                $sql_field_names = 'id, name, excluded';
                $sql_wrd_all = 'SELECT from_phrase_id AS id FROM (
                                        SELECT DISTINCT
                                               l.from_phrase_id,    
                                               ' . $db_con->get_usr_field("excluded", "l", "u", sql_db::FLD_FORMAT_BOOL) . '
                                          FROM triples l
                                     LEFT JOIN user_triples u ON u.triple_id = l.triple_id
                                                                AND u.user_id = ' . $this->get_user()->id() . $usr_lan . '
                                         WHERE l.to_phrase_id = ' . $type->id() . '
                                           AND l.verb_id = ' . $sys->typ_lst->vrb->id(verbs::IS) . ' ) AS a 
                                         WHERE ' . $sql_where_exclude . ' ';

                // ... out of all those get the phrase ids that have also other types e.g. Zurich (canton)
                $sql_wrd_other = 'SELECT from_phrase_id FROM (
                                        SELECT DISTINCT
                                               l.from_phrase_id,    
                                               ' . $db_con->get_usr_field("excluded", "l", "u", sql_db::FLD_FORMAT_BOOL) . '
                                          FROM triples l
                                     LEFT JOIN user_triples u ON u.triple_id = l.triple_id
                                                                AND u.user_id = ' . $this->get_user()->id() . $usr_lan . '
                                         WHERE l.to_phrase_id <> ' . $type->id() . '
                                           AND l.verb_id = ' . $sys->typ_lst->vrb->id(verbs::IS) . '
                                           AND l.from_phrase_id IN (' . $sql_wrd_all . ') ) AS o 
                                         WHERE ' . $sql_where_exclude . ' ';

                // if a word has no other type, use the word
                $sql_words = 'SELECT DISTINCT ' . $sql_field_names . ' FROM (
                      SELECT DISTINCT
                             w.word_id AS id, 
                             ' . $db_con->get_usr_field("word_name", "w", "u", sql_db::FLD_FORMAT_TEXT, "name") . ',
                             ' . $db_con->get_usr_field("excluded", "w", "u", sql_db::FLD_FORMAT_BOOL) . '
                        FROM ( ' . $sql_wrd_all . ' ) a, words w
                   LEFT JOIN user_words u ON u.word_id = w.word_id
                                         AND u.user_id = ' . $this->get_user()->id . $usr_lan . '
                       WHERE w.word_id NOT IN ( ' . $sql_wrd_other . ' )                                      
                         AND w.word_id = a.id ) AS w 
                       WHERE ' . $sql_where_exclude . ' ';

                // if a word has another type, use the triple
                $sql_triples = 'SELECT DISTINCT ' . $sql_field_names . ' FROM (
                        SELECT DISTINCT
                               l.triple_id * -1 AS id, 
                               ' . $db_con->get_usr_field("name_given", "l", "u", sql_db::FLD_FORMAT_TEXT, "name") . ',
                               ' . $db_con->get_usr_field("excluded", "l", "u", sql_db::FLD_FORMAT_BOOL) . '
                          FROM triples l
                     LEFT JOIN user_triples u ON u.triple_id = l.triple_id
                                                AND u.user_id = ' . $this->get_user()->id . $usr_lan . '
                         WHERE l.from_phrase_id IN ( ' . $sql_wrd_other . ')                                      
                           AND l.verb_id = ' . $sys->typ_lst->vrb->id(verbs::IS) . '
                           AND l.to_phrase_id = ' . $type->id . ' ) AS t 
                         WHERE ' . $sql_where_exclude . ' ';
                /*
                $sql_type_from = ', triples t LEFT JOIN user_triples ut ON ut.triple_id = t.triple_id
                                                                             AND ut.user_id = '.$this->get_user()->id.'';
                $sql_type_where_words   = 'WHERE w.word_id = t.from_phrase_id
                                             AND t.verb_id = '.cl(SQL_LINK_TYPE_IS).'
                                             AND t.to_phrase_id = '.$type->id.' ';
                $sql_type_where_triples = 'WHERE l.to_phrase_id = t.from_phrase_id
                                             AND t.verb_id = '.cl(SQL_LINK_TYPE_IS).'
                                             AND t.to_phrase_id = '.$type->id.' ';
                $sql_words   = 'SELECT w.word_id AS id,
                                      IF(u.word_name IS NULL, w.word_name, u.word_name) AS name,
                                      IF(u.excluded IS NULL, COALESCE(w.excluded, 0), COALESCE(u.excluded, 0)) AS excluded
                                  FROM words w
                            LEFT JOIN user_words u ON u.word_id = w.word_id
                                                  AND u.user_id = '.$this->get_user()->id.'
                                      '.$sql_type_from.'
                                      '.$sql_type_where_words.'
                              GROUP BY name';
                $sql_triples = 'SELECT l.triple_id * -1 AS id,
                                      IF(u.name IS NULL, l.name, u.name) AS name,
                                      IF(u.excluded IS NULL, COALESCE(l.excluded, 0), COALESCE(u.excluded, 0)) AS excluded
                                  FROM triples l
                            LEFT JOIN user_triples u ON u.triple_id = l.triple_id
                                                        AND u.user_id = '.$this->get_user()->id.'
                                      '.$sql_type_from.'
                                      '.$sql_type_where_triples.'
                              'GROUP BY name';
                              */
            }
        }
        $sql_avoid_code_check_prefix = "SELECT";
        $sql = $sql_avoid_code_check_prefix . ' DISTINCT id, name
              FROM ( ' . $sql_words . ' ' . sql::UNION . ' ' . $sql_triples . ' ) AS p
             WHERE excluded = 0
          ORDER BY p.name;';
        log_debug($sql);
        return $sql;
    }


    /*
     * fixed
     */

    /**
     *
     */
    function is_year(): bool
    {
        if ($this->name() == words::YEAR) {
            return true;
        } else {
            return false;
        }
    }

    /*
     * display functions
     */


    // returns the best guess category for a word  e.g. for "ABB" it will return only "company"
    function is_mainly(user_message $msg)
    {
        $result = null;
        $is_wrd_lst = $this->is($msg);
        if (!$is_wrd_lst->is_empty()) {
            $result = $is_wrd_lst->lst()[0];
            log_debug($this->dsp_id() . ' is a ' . $result->name());
        }
        return $result;
    }

    /*
     * forwards
     */

    function is_time(user_message $msg): bool
    {
        return $this->obj()->is_time();
    }

    /**
     * @return bool true if the word has the type "measure unit" (e.g. "metre" or "CHF")
     * in case of a division, these words are excluded from the result
     * in case of add, it is checked that the added value does not have a different measure
     */
    function is_measure(user_message $msg): bool
    {
        $wrd = $this->main_word($msg);
        return $wrd->is_measure();
    }

    /**
     * @return bool true if the word or triple of this phrase has one of the scaling types
     *              (e.g. "million" or "one"; "one" is a hidden scaling type)
     */
    function is_scaling(): bool
    {
        $result = false;
        if ($this->obj() instanceof word or $this->obj() instanceof triple) {
            $result = $this->obj()->is_scaling();
        }
        return $result;
    }

    /**
     * @returns true if the phrase type is set to "percent" (e.g. "percent")
     */
    function is_percent(user_message $msg): bool
    {
        global $sys;

        $result = false;
        if ($this->obj != null) {
            if ($this->obj()->type_id == $sys->typ_lst->phr_typ->id(phrase_type_shared::PERCENT)) {
                $result = true;
            }
        } else {
            $wrd = $this->main_word($msg);
            $result = $wrd->is_percent($msg);
        }
        return $result;
    }

    /**
     * @return phrase the following phrase based on the predefined verb following
     * e.g. the year 2020 if the given year phrase is 2019
     * TODO Prio 2 add to triple and review
     * TODO Prio 2 create unit tests
     */
    function next(user_message $msg): phrase
    {
        log_debug($this->dsp_id());

        global $db_con;
        global $sys;

        $result = new phrase($this->get_user());

        $link_id = $sys->typ_lst->vrb->id(verbs::FOLLOW);
        //$link_id = cl(db_cl::VERB, verbs::FOLLOW);
        //$db_con = new mysql;
        $db_con->usr_id = $this->get_user()->id;
        $db_con->set_class(triple::class);
        $key_result = $db_con->get_value_2key(triple_fields::FLD_FROM, triple_fields::FLD_TO, $this->id(), verb_db::FLD_ID, $link_id);
        if (is_numeric($key_result)) {
            $id = intval($key_result);
            if ($id > 0) {
                $result->load_by_id($id, $msg);
            }
        }
        return $result;
    }

    /**
     * return the follow word id based on the predefined verb following
     * TODO Prio 2 add to triple and review
     * TODO Prio 2 create unit tests
     */
    function prior(user_message $msg): word
    {
        log_debug($this->dsp_id());

        global $db_con;
        global $sys;

        $result = new word($this->get_user());

        $link_id = $sys->typ_lst->vrb->id(verbs::FOLLOW);
        //$link_id = cl(db_cl::VERB, verbs::FOLLOW);
        //$db_con = new mysql;
        $db_con->usr_id = $this->get_user()->id();
        $db_con->set_class(triple::class);
        $key_result = $db_con->get_value_2key(triple_fields::FLD_TO, triple_fields::FLD_FROM, $this->id(), verb_db::FLD_ID, $link_id);
        if (is_numeric($key_result)) {
            $id = intval($key_result);
            if ($id > 0) {
                $result->load_by_id($id, $msg);
            }
        }
        return $result;
    }


    /*
     * save
     */

    /**
     * @param user_message $msg the message object that is enriched in case something went wrong to show the user the problem and the suggested solutions
     * @return bool true if everything has been fine
     */
    function save(user_message $msg): bool
    {
        global $sys;

        /*
        if (isset($this->obj)) {
            $this->obj()->save($usr_msg);
        }
        */

        // try if the word exists
        $wrd = new word($this->get_user());
        $wrd->load_by_name($this->name(), $msg);
        if ($wrd->id() > 0) {
            $this->set_obj($wrd);
        } else {
            // try if the triple exists
            $trp = new triple($this->get_user());
            $trp->load_by_name($this->name(), $msg);
            if ($trp->id() > 0) {
                $this->set_obj($trp);
            } else {
                // create a word if neither the word nor the triple exists
                $wrd = new word($this->get_user());
                $wrd->set_name($this->name());
                $wrd->type_id = $sys->typ_lst->phr_typ->default_id();
                $wrd->save($msg);
                if ($wrd->id() == 0) {
                    log_err('Cannot add from word ' . $this->dsp_id(), 'phrase->save');
                } else {
                    $this->set_obj($wrd);
                }
            }
        }

        return $msg->is_ok();
    }

    /**
     * delete either a word or triple
     * @param user_message $msg an empty string if deleting has been successful
     * @return bool true if the phrase has been deleted
     */
    function del(user_message $msg): bool
    {
        log_debug($this->dsp_id());

        // direct delete if the object is loaded
        if ($this->is_triple()) {
            $lnk = $this->triple();
            $lnk?->del($msg);
        } elseif ($this->is_word()) {
            $wrd = $this->word();
            $wrd?->del($msg);
        } else {
            log_err_msg('Unknown object type of ' . $this->dsp_id(), $msg);
        }
        return $msg->is_ok();
    }

    /**
     * @param string $name the name of the phrase
     * @param user_message $msg if something fails the explanation for the user what has happened
     *                              and the possible solutions with a suggestion
     * @return bool true if the phrase has been added
     */
    function get_or_add(string $name, user_message $msg): bool
    {
        // load the word or triple if it exists
        $this->load_by_name($name, $msg);
        if ($this->id() == 0) {
            // add a simple word if it does not yet exist
            $wrd = new word($this->get_user());
            $wrd->set_name($name);
            $wrd->save($msg);
            if ($wrd->id() > 0) {
                $this->set_obj($wrd);
            }
        }
        return $msg->is_ok();
    }


    /*
     * debug
     */

    /**
     * @param bool $full false if a short version e.g. for lists should be returned
     * @return string the unique id fields
     */
    function dsp_id(bool $full = true): string
    {
        if ($this->obj() != null) {
            return $this->obj()->dsp_id($full) . ' as phrase';
        } else {
            $msg = 'ERROR: phrase with null object';
            log_err($msg);
            return $msg;
        }
    }

    /*
     * display functions
     */

    // return the name (just because all objects should have a name function)
    function dsp_name(): string
    {
        //$result = $this->name();
        return '"' . $this->name() . '"';
    }

    /**
     * the phrases that select the values of this phrase: this phrase and, as far as the pod
     * includes them (config.yaml select > value > symbol|alias > include), its symbols and its
     * aliases and the phrase a symbol or alias stands for, e.g. "EUR" and "€" for "Euro" and
     * "Euro" for "EUR"
     *
     * @param user_message $msg to collect the problems while loading the linked phrases
     * @return phrase_list the phrases whose values belong to the page of this phrase
     */
    function value_selection(user_message $msg): phrase_list
    {
        global $cfg;
        return $this->selection($msg,
            $cfg?->symbol_values_included() ?? true, $cfg?->alias_values_included() ?? true);
    }

    /**
     * the phrases that select the formulas of this phrase: this phrase and, as far as the pod
     * includes them (config.yaml select > formula > symbol|alias > include), its symbols and its
     * aliases and the phrase a symbol or alias stands for
     *
     * @param user_message $msg to collect the problems while loading the linked phrases
     * @return phrase_list the phrases whose formulas belong to the page of this phrase
     */
    function formula_selection(user_message $msg): phrase_list
    {
        global $cfg;
        return $this->selection($msg,
            $cfg?->symbol_formulas_included() ?? true, $cfg?->alias_formulas_included() ?? true);
    }

    /**
     * the phrases whose formulas are the parent formulas of this phrase: the 'is a' ancestors of
     * this phrase and of its symbols and aliases, nearest first; never the phrases linked by any
     * other verb, because over all verbs a phrase is linked to most of the graph and the walk
     * reaches the loop limit e.g. from "column" to "calculator (system)"
     *
     * @param user_message $msg to collect the problems while loading the linked phrases
     * @return phrase_list the ancestors without this phrase
     */
    function formula_ancestors(user_message $msg): phrase_list
    {
        return $this->formula_selection($msg)->is($msg);
    }

    /**
     * @param user_message $msg to collect the problems while loading the linked phrases
     * @param bool $with_symbols true to add the symbols of this phrase and, for a symbol, the phrase it stands for
     * @param bool $with_aliases true to add the aliases of this phrase and, for an alias, the phrase it stands for
     * @return phrase_list this phrase with the included symbols and aliases
     */
    private function selection(user_message $msg, bool $with_symbols, bool $with_aliases): phrase_list
    {
        global $sys;
        $result = $this->lst();
        $vrb_lst = new verb_list($this->get_user());
        if ($with_symbols) {
            $vrb_lst->add($sys->verb(verbs::SYMBOL));
        }
        if ($with_aliases) {
            $vrb_lst->add($sys->verb(verbs::ALIAS));
        }
        // the phrases at the other end of the links are needed, not the linking triples,
        // and a symbol or alias links up to the phrase it stands for, so both directions are read
        $self = $this->lst();
        foreach ($vrb_lst->lst() as $vrb) {
            $result->merge($self->load_linked_phrases($vrb, foaf_direction::UP, $msg));
            $result->merge($self->load_linked_phrases($vrb, foaf_direction::DOWN, $msg));
        }
        return $result;
    }

    /**
     * get the related phrases
     * @param foaf_direction $direction up to select the parent phrases and dow for the children
     * @param verb_list|null $link_types to filter predicates on database level
     * @return phrase_list with the related phrases
     */
    function phrases(foaf_direction $direction, user_message $msg, ?verb_list $link_types = null): phrase_list
    {
        $phr_lst = new phrase_list($this->get_user());
        if ($link_types == null) {
            $link_types = $this->vrb_lst($direction, $msg);
        }
        if ($link_types != null) {
            foreach ($link_types->lst() as $vrb) {
                $add_lst = new phrase_list($this->get_user());
                $add_lst->load_by_phr($this, $msg, $vrb, $direction);
                $phr_lst->merge($add_lst);
            }
        }
        return $phr_lst;
    }

    function predicate_id(): ?int
    {
        $id = null;
        if ($this->is_triple()) {
            $id = $this->triple()->predicate_id();
        }
        return $id;
    }

}
