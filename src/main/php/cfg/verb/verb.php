<?php

/*

    model/verb/verb.php - predicate object to link two words
    -------------------

    $vrb is the suggested var name

    TODO Prio 3 maybe move the reverse to a linked predicate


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

namespace Zukunft\ZukunftCom\main\php\cfg\verb;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;

include_once paths::MODEL_CONST . 'def.php';
include_once paths::MODEL_HELPER . 'type_object.php';
include_once paths::SHARED_ENUM . 'messages.php';
include_once paths::DB . 'sql.php';
include_once paths::DB . 'sql_creator.php';
include_once paths::DB . 'sql_db.php';
include_once paths::DB . 'sql_field_type.php';
include_once paths::DB . 'sql_par.php';
include_once paths::DB . 'sql_par_field_list.php';
include_once paths::DB . 'sql_par_type.php';
include_once paths::DB . 'sql_type.php';
include_once paths::DB . 'sql_type_list.php';
include_once paths::EXPORT . 'export_type_list.php';
include_once paths::MODEL_HELPER . 'data_object.php';
include_once paths::MODEL_HELPER . 'db_object.php';
include_once paths::MODEL_HELPER . 'db_object_seq_id.php';
include_once paths::MODEL_LOG . 'change.php';
include_once paths::MODEL_LOG . 'change_action.php';
//include_once paths::MODEL_LOG . 'change_table_list.php';
include_once paths::MODEL_LOG . 'changes_norm.php';
include_once paths::MODEL_LOG . 'changes_big.php';
//include_once paths::MODEL_PHRASE . 'term.php';
include_once paths::MODEL_SANDBOX . 'sandbox.php';
include_once paths::MODEL_SANDBOX . 'sandbox_named.php';
include_once paths::MODEL_USER . 'user.php';
include_once paths::MODEL_USER . 'user_db.php';
include_once paths::MODEL_USER . 'user_message.php';
//include_once paths::MODEL_WORD . 'word.php';
// cannot be included here, because type_list.php includes this file before it defines type_list,
// and triple_list.php pulls in change_table_list.php, which extends type_list (see load_triples_related)
//include_once paths::MODEL_WORD . 'triple_list.php';
// only triple::class is used, so the class need not be loaded
//include_once paths::MODEL_WORD . 'triple.php';
include_once paths::SHARED_ENUM . 'change_actions.php';
include_once paths::SHARED_ENUM . 'change_tables.php';
include_once paths::SHARED_HELPER . 'CombineObject.php';
include_once paths::SHARED_HELPER . 'Message.php';
include_once paths::SHARED_HELPER . 'Translator.php';
include_once paths::SHARED_TYPES . 'api_type_list.php';
include_once paths::SHARED_TYPES . 'verbs.php';
include_once paths::SHARED . 'json_fields.php';
include_once paths::SHARED . 'library.php';
include_once paths::SHARED_CONST . 'def.php';
include_once paths::SHARED_CONST . 'words.php';
include_once paths::SHARED_CONST_FIELDS . 'fields.php';

use Zukunft\ZukunftCom\main\php\cfg\const\def;
use Zukunft\ZukunftCom\main\php\cfg\db\sql;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_field_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par_field_list;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type_list;
use Zukunft\ZukunftCom\main\php\cfg\export\export_type_list;
use Zukunft\ZukunftCom\main\php\cfg\helper\data_object;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_object_seq_id;
use Zukunft\ZukunftCom\main\php\cfg\helper\type_object;
use Zukunft\ZukunftCom\main\php\cfg\log\change;
use Zukunft\ZukunftCom\main\php\cfg\log\change_action;
use Zukunft\ZukunftCom\main\php\cfg\phrase\term;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_named;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_db;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\word\triple;
use Zukunft\ZukunftCom\main\php\cfg\word\triple_list;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\shared\enum\change_actions;
use Zukunft\ZukunftCom\main\php\shared\enum\change_tables;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\helper\CombineObject;
use Zukunft\ZukunftCom\main\php\shared\helper\Message;
use Zukunft\ZukunftCom\main\php\shared\helper\Translator;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\types\api_type_list;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\main\php\shared\const\def as def_shared;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\const\words;

class verb extends type_object
{

    // TODO Prio 3 MAYBE base verb on named sandbox object like suggested in the frontend or change the frontend object
    // TODO Prio 2 add an easy way to get the name from the code id


    /*
     * database link
     */

    // object specific database and JSON object field names and comments
    const string TBL_COMMENT = 'for verbs / triple predicates to use predefined behavior';

    // forward the const to enable usage of $this::CONST_NAME
    const string FLD_ID = verb_db::FLD_ID;
    const array FLD_NAMES = verb_db::FLD_NAMES;
    const array FLD_LST_NAME = verb_db::FLD_LST_NAME;
    const array FLD_LST_ALL = verb_db::FLD_LST_ALL;
    // the names of a verb in a language are the texts of the translation file with the key
    // verb_<field>_<code_id> e.g. verb_name_reverse_contains, because a verb has no user rows
    const string TRANSLATION_PREFIX = 'verb_';
    // the field of the name in the key, because the database field is verb_name; the other fields as in the database
    const string TRANSLATION_NAME = 'name';


    /*
     * object vars
     */

    // the user is used only to allow adding the code id on import
    // but there should not be any user-specific verbs
    // otherwise if id is 0 (not NULL) the standard word link type,
    // otherwise the user-specific verb
    private ?user $usr = null;
    // name used if more than one word is shown
    // e.g. instead of "ABB" "is a" "company"
    // use "ABB", Nestlé" "are" "companies"
    // TODO Prio 2 move to language forms
    public ?string $plural = null;
    // name used if displayed the other way round
    // e.g. for "country" "has a" "Human Development Index"
    // the reverse would be "Human Development Index" "is used for" "country"
    public ?string $reverse = null;
    // the reverse name for many words
    public ?string $rev_plural = null;
    // short name of the verb for the use in formulas
    // because there both sides are combined
    public ?string $frm_name = null;
    // how often this current used has used the verb
    // (until now just the usage of all users)
    public ?int $usage = null {
        /**
         * @return int|null a higher number indicates a higher usage
         */
        get {
            // TODO Prio 2 calculate usage from criteria if useful or requested
            return $this->usage;
        }
        /**
         * set the value to rank the verbs by usage
         * @param int|null $usage the new value for the usage
         */
        set(int|null $usage) {
            // TODO Prio 2 remember refresh timestamp to avoid too many updates
            $this->usage = $usage;
        }
    }
    // the triples that use this verb, filled only for the verb page (see load_triples_related)
    // and sent to the frontend under the incl_related api flag
    public ?triple_list $triples_related = null;
    // the importance of the word based on the value defined for each word by the words "impact" and "criteria"
    public ?float $impact = null {
        get {
            // TODO Prio 2 calculate impact from criteria if useful or requested
            return $this->impact;
        }
        set {
            // TODO Prio 2 remember refresh timestamp to avoid too many updates
            $this->impact = $value;
        }
    }


    /*
     * construct and map
     */

    /**
     * set the main mandatory vars of this verb object
     * @param int $id the id can be null for new verbs
     * @param string $name the name of the verb must be unique
     * @param string|null $code_id the code id can be null for new verbs that does not yet have any fixed assigned code
     */
    function __construct(int $id = 0, string $name = '', ?string $code_id = null)
    {
        parent::__construct($code_id);
        if ($id > 0) {
            $this->id = $id;
        }
        if ($name != '') {
            $this->set_name($name);
        }
        if ($code_id != '') {
            $this->code_id = $code_id;
        }
    }

    /**
     * set the vars of this verb object to the default values
     * @param bool $keep_user set to true to keep the original user
     * @return void
     */
    function reset(bool $keep_user = false): void
    {
        $usr = null;
        if ($keep_user) {
            $usr = $this->usr;
        }
        parent::reset();
        $this->set_user($usr);
        $this->plural = null;
        $this->reverse = null;
        $this->rev_plural = null;
        $this->frm_name = null;
        $this->usage = null;
        $this->impact = null;
    }

    /**
     * map a verb api json to this model verb object
     * @param array $api_json the api array with the word values that should be mapped
     * @param user_message $msg the message for the user why the action has failed and a suggested solution
     * @return bool true if the mapping has been completed successfully
     */
    function api_mapper(array $api_json, user_message $msg, bool $trusted = false): bool
    {
        parent::api_mapper($api_json, $msg, $trusted);

        // TODO Prio 2 add user to request new verbs via api

        $this->common_mapper($api_json, $msg);

        // the usage and impact var is not expected to be changed via api
        // but is restored from a trusted source e.g. the db cached types json
        if ($trusted) {
            $this->usage = $api_json[json_fields::USAGE] ?? null;
            $this->impact = $api_json[json_fields::IMPACT] ?? null;
        }

        return $msg->is_ok();
    }

    /**
     * function to import the core user sandbox object values from a json string
     * e.g. the share and protection settings
     *
     * @param array $in_ex_json an array with the data of the json object
     * @param user_message $msg to enrich with warnings, problems and solutions including the user who has initiated the import mainly used to add tge code id to the database
     * @param data_object|null $dto cache of the objects imported until now for the primary references
     * @return bool true if everything was fine
     */
    function import_mapper(
        array        $in_ex_json,
        user_message $msg,
        ?data_object $dto = null
    ): bool
    {
        parent::import_mapper($in_ex_json, $msg, $dto);

        $this->common_mapper($in_ex_json, $msg);

        if (key_exists(json_fields::CODE_ID, $in_ex_json)) {
            if ($msg->usr === null) {
                log_err_reported('user not set in user_message', 'import_mapper');
                $msg->add(msg_id::USER_MISSING, [msg_id::VAR_NAME => $this->dsp_id()]);
            } elseif ($msg->usr->is_admin() or $msg->usr->is_system()) {
                if ($in_ex_json[json_fields::CODE_ID] <> '') {
                    $this->set_code_id($in_ex_json[json_fields::CODE_ID], $msg);
                }
            }
        }

        // the usage and impact var is not expected to be changed via import

        return $msg->is_ok();
    }

    function common_mapper(array $json, user_message $msg): bool
    {
        // TODO Prio 2 move plural to language forms

        if (array_key_exists(json_fields::PLURAL, $json)) {
            if ($json[json_fields::PLURAL] <> '') {
                $this->plural = $json[json_fields::PLURAL];
            }
        }
        if (array_key_exists(json_fields::REVERSE, $json)) {
            if ($json[json_fields::REVERSE] <> '') {
                $this->reverse = $json[json_fields::REVERSE];
            }
        }
        if (array_key_exists(json_fields::REV_PLURAL, $json)) {
            if ($json[json_fields::REV_PLURAL] <> '') {
                $this->rev_plural = $json[json_fields::REV_PLURAL];
            }
        }
        if (array_key_exists(json_fields::NAME_IN_FORMULA, $json)) {
            if ($json[json_fields::NAME_IN_FORMULA] <> '') {
                $this->frm_name = $json[json_fields::NAME_IN_FORMULA];
            }
        }
        return $msg->is_ok();
    }

    /**
     * interface function for initial csv import
     * @param array $db_row with the data from the database
     * @param string $class the type class name that should be filled
     * @return bool true if all expected object vars have been set
     */
    function row_mapper_typ_obj(array $db_row, user_message $msg, string $class): bool
    {
        return $this->row_mapper_verb($db_row, $msg);
    }

    /**
     * set the class vars based on a database record
     *
     * @param array|null $db_row is an array with the database values
     * @param string $id_fld the name of the id field
     * @param string $name_fld the name of the name field
     * @return bool true if the verb is loaded and valid
     */
    function row_mapper_verb(
        ?array       $db_row,
        user_message $msg,
        string       $id_fld = verb_db::FLD_ID,
        string       $name_fld = verb_db::FLD_NAME): bool
    {
        $result = parent::row_mapper($db_row, $msg, $id_fld);
        if ($result) {
            if (array_key_exists(fields::FLD_CODE_ID, $db_row)) {
                if ($db_row[fields::FLD_CODE_ID] != null) {
                    $this->set_code_id_db($db_row[fields::FLD_CODE_ID]);
                }
            }
            $this->set_name($db_row[$name_fld]);
            if (array_key_exists(verb_db::FLD_PLURAL, $db_row)) {
                $this->plural = $db_row[verb_db::FLD_PLURAL];
            }
            if (array_key_exists(verb_db::FLD_REVERSE, $db_row)) {
                $this->reverse = $db_row[verb_db::FLD_REVERSE];
            }
            if (array_key_exists(verb_db::FLD_PLURAL_REVERSE, $db_row)) {
                $this->rev_plural = $db_row[verb_db::FLD_PLURAL_REVERSE];
            }
            if (array_key_exists(verb_db::FLD_NAME_FORMULA, $db_row)) {
                $this->frm_name = $db_row[verb_db::FLD_NAME_FORMULA];
            }
            if (array_key_exists(fields::FLD_DESCRIPTION, $db_row)) {
                $this->description = $db_row[fields::FLD_DESCRIPTION];
            }
            if (array_key_exists(fields::FLD_USAGE, $db_row)) {
                if ($db_row[fields::FLD_USAGE] == null) {
                    $this->usage = null;
                } else {
                    $this->usage = $db_row[fields::FLD_USAGE];
                }
            }
            if (array_key_exists(fields::FLD_IMPACT, $db_row)) {
                if ($db_row[fields::FLD_IMPACT] == null) {
                    $this->impact = null;
                } else {
                    $this->impact = $db_row[fields::FLD_IMPACT];
                }
            }
        }
        return $msg->is_ok();
    }


    /*
     * set and get
     */

    /**
     * set the most used object vars with one set statement
     * @param int $id mainly for test creation the database id of the verb
     * @param string $name mainly for test creation the name of the verb
     */
    function set(int $id = 0, string $name = ''): void
    {
        $this->id = $id;
        $this->set_name($name);
    }

    /**
     * @param string|null $name the unique name of the verb
     */
    function set_name(?string $name): void
    {
        $this->name = $name;
    }

    /**
     * set the user of the verb
     *
     * @param user|null $usr the person who wants to access the verb
     * @return void
     */
    function set_user(?user $usr): void
    {
        $this->usr = $usr;
    }

    /**
     * @return string a unique name for the verb that is also used in the code
     */
    function get_code_id(): string
    {
        if ($this->code_id == null) {
            return '';
        } else {
            return $this->code_id;
        }
    }

    /**
     * @return string the description of the verb
     */
    function get_description(): string
    {
        if ($this->description == null) {
            return '';
        } else {
            return $this->description;
        }
    }

    /**
     * @return user|null the person who wants to see this verb
     */
    function get_user(): ?user
    {
        return $this->usr;
    }

    /**
     * the name of this verb in the language of the translator
     * from the translation file, because a verb has no user rows (docs/llm/dev-log/2026-12-08_language_L3b.md)
     *
     * @param Translator $mtr_lan the texts of one language e.g. new Translator('de')
     * @param bool $reverse true for the reverse name e.g. "enthält" instead of "ist Teil von"
     * @return string|null the name in the language or null if the translation file of the language has none
     *                     e.g. for a verb without code id, so that the caller shows the default name
     */
    function name_translated(Translator $mtr_lan, bool $reverse = false): ?string
    {
        $result = null;
        $code_id = $this->get_code_id();
        if ($code_id != '') {
            $fld = self::TRANSLATION_NAME;
            if ($reverse) {
                $fld = verb_db::FLD_REVERSE;
            }
            $trl_id = msg_id::tryFrom(self::TRANSLATION_PREFIX . $fld . '_' . $code_id);
            if ($trl_id != null and $mtr_lan->has($trl_id)) {
                $result = $mtr_lan->txt($trl_id);
            }
        }
        return $result;
    }


    /*
     * load
     */

    /**
     * load a verb by the verb name
     * @param string $name the name of the verb
     * @return int the id of the verb found and zero if nothing is found
     */
    function load_by_name(string $name, user_message $msg): int
    {
        global $db_con;

        log_debug($name);
        $qp = $this->load_sql_by_name($db_con->sql_creator(), $name);
        return $this->load($qp, $msg);
    }

    /**
     * load a verb by the verb name
     * @param string $code_id the code id of the verb
     * @return int the id of the verb found and zero if nothing is found
     */
    function load_by_code_id(string $code_id, user_message $msg): int
    {
        global $db_con;

        log_debug($code_id);
        $qp = $this->load_sql_by_code_id($db_con->sql_creator(), $code_id);
        return $this->load($qp, $msg);
    }

    /**
     * load a verb from the database
     * @param sql_par $qp the query parameters created by the calling function
     * @return int the id of the object found and zero if nothing is found
     */
    protected function load(sql_par $qp, user_message $msg): int
    {
        global $db_con;

        // reset the id first so that a missing database row is reported with id 0
        // also within the object and never with a stale id (see db_object_seq_id::load)
        $this->id = 0;
        $db_row = $db_con->get1($qp, $msg);
        if ($db_row !== false and $db_row !== null and $db_row !== []) {
            $this->row_mapper_verb($db_row, $msg);
            return $this->id();
        } else {
            return 0;
        }
    }


    /*
     * load sql
     */

    /**
     * create an SQL statement to retrieve a verb by id from the database
     *
     * @param sql_creator $sc with the target db_type set
     * @param int $id the id of the user sandbox object
     * @param string $class the name of this class from where the call has been triggered
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_by_id(sql_creator $sc, int $id, string $class = self::class): sql_par
    {
        $lib = new library();
        $class = $lib->class_to_name($class);
        return parent::load_sql_by_id_fwd($sc, $id, $class);
    }

    /**
     * create an SQL statement to retrieve a verb by name from the database
     *
     * @param sql_creator $sc with the target db_type set
     * @param string $name the name of the verb
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_by_name(sql_creator $sc, string $name, string $class = self::class): sql_par
    {
        $qp = $this->load_sql($sc, sql_db::FLD_NAME, $class);
        $sc->add_where(verb_db::FLD_NAME, $name, sql_par_type::TEXT_OR);
        $sc->add_where(verb_db::FLD_NAME_FORMULA, $name, sql_par_type::TEXT_OR);
        $qp->sql = $sc->sql();
        $qp->par = $sc->get_par();

        return $qp;
    }

    /**
     * create an SQL statement to retrieve a verb by code id from the database
     *
     * @param sql_creator $sc with the target db_type set
     * @param string $code_id the code id of the verb
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_by_code_id(sql_creator $sc, string $code_id, string $class = self::class): sql_par
    {
        $qp = $this->load_sql($sc, 'code_id', $class);
        $sc->add_where(fields::FLD_CODE_ID, $code_id);
        $qp->sql = $sc->sql();
        $qp->par = $sc->get_par();

        return $qp;
    }

    /**
     * create the common part of an SQL statement to retrieve the parameters of a verb from the database
     *
     * @param sql_creator $sc with the target db_type set
     * @param string $query_name the name of the query use to prepare and call the query
     * @param string $class the name of this class from where the call has been triggered
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql(sql_creator $sc, string $query_name, string $class = self::class): sql_par
    {
        $qp = parent::load_sql($sc, $query_name, $class);

        $sc->set_class(self::class);
        $sc->set_name($qp->name);
        $sc->set_fields(verb_db::FLD_NAMES);

        return $qp;
    }


    /*
     * api
     */

    /**
     * create an array for the api json creation
     * differs from the export array by using the internal id instead of the names
     * @param api_type_list|array $typ_lst configuration for the api message e.g. if phrases should be included
     * @param user_message $msg to collect the mapping problems for the requesting user
     * @param user|null $usr the user for whom the api message should be created which can differ from the session user
     * @return array the filled array used to create the api json message to the frontend
     */
    function api_json_array(api_type_list|array $typ_lst, user_message $msg, user|null $usr = null): array
    {
        $vars = [];
        if (is_array($typ_lst)) {
            $typ_lst = new api_type_list($typ_lst);
        }

        $vars[json_fields::NAME] = $this->name();
        $vars[json_fields::CODE_ID] = $this->get_code_id();
        $vars[json_fields::DESCRIPTION] = $this->get_description();
        $vars[json_fields::PLURAL] = $this->plural;
        $vars[json_fields::REVERSE] = $this->reverse;
        $vars[json_fields::REV_PLURAL] = $this->rev_plural;
        $vars[json_fields::NAME_IN_FORMULA] = $this->frm_name;
        $vars[json_fields::USAGE] = $this->usage;
        $vars[json_fields::IMPACT] = $this->impact;
        $vars[json_fields::ID] = $this->id();

        // the triples of the verb page, which a verb selector or a phrase does not need;
        // a triple names the verb by its id, so a fresh verb (id 0, e.g. the add form) has none
        if ($typ_lst->incl_related() and $this->id() != 0) {
            $trp_usr = $usr ?? $this->get_user();
            if ($this->triples_related == null and !$typ_lst->test_mode()) {
                $this->load_triples_related($trp_usr, $msg);
            }
            if ($this->triples_related != null) {
                $this->triples_related->filter_readable_by($usr ?? $trp_usr);
                $vars[json_fields::TRIPLES] = $this->triples_related->api_json_array(
                    [], $msg, $usr);
            }
        }

        return $vars;
    }

    /**
     * load the triples that use this verb into the in-memory list so that api_json_array() can
     * emit them under the INCL_RELATED flag, which the 'verb triples' component of the verb
     * default page shows (see web/component/execute/ui_list::triple_list)
     *
     * @param user|null $usr the user who wants to see the triples of this verb
     * @param user_message $msg to collect any problem while loading the triples
     * @return void
     */
    function load_triples_related(?user $usr, user_message $msg): void
    {
        // a triple list is always user specific, so without the user the list cannot be loaded
        // and an empty list would tell the user that the verb is unused, which is not known here
        if ($usr == null) {
            log_err_msg('the user is missing to load the triples of the verb ' . $this->dsp_id(), $msg);
        } else {
            $trp_lst = new triple_list($usr);
            $trp_lst->load_by_verb($this, $msg, false, $this->triples_read_limit());
            $this->triples_related = $trp_lst;
        }
    }

    /**
     * the number of triples read for one verb and sent to the verb page
     * (config.yaml "user > frontend > lists > limit > triples > read")
     *
     * @return int the maximal number of triples to read for this verb
     */
    private function triples_read_limit(): int
    {
        global $cfg;

        $limit = $cfg?->get_by(
            [words::READ, words::TRIPLES, words::LIMIT, words::LISTS, words::FRONTEND, words::USER],
            def_shared::FALLBACK_VERB_TRIPLES_READ);
        return (int)($limit ?? def_shared::FALLBACK_VERB_TRIPLES_READ);
    }
    // TODO Prio 2 test set_by_api_json


    /*
     * im- and export
     */

    /**
     * add a verb in the database from an imported json object of external database from
     *
     * @param array $in_ex_json an array with the data of the json object
     * @param user_message $msg to enrich with warnings, problems and solutions
     * @param data_object|null $dto cache of the objects imported until now for the primary references
     * @return bool true if everything was fine
     */
    function import_obj(
        array        $in_ex_json,
        user_message $msg,
        ?data_object $dto = null
    ): bool
    {
        global $db_con;
        global $sys;

        // reset all parameters of this verb object but keep the user
        $this->reset(true);

        $this->import_mapper($in_ex_json, $msg, $dto);

        // the verb file uses the db field names e.g. "name_reverse", which the mapper does not read
        if (array_key_exists(json_fields::NAME, $in_ex_json)) {
            $this->name = $in_ex_json[json_fields::NAME];
        }
        if (($in_ex_json[json_fields::CODE_ID] ?? '') != '') {
            if ($msg->usr === null) {
                log_err_reported('user not set in user_message', 'import_obj');
                $msg->add(msg_id::USER_MISSING, [msg_id::VAR_NAME => $this->dsp_id()]);
            } elseif ($msg->usr->is_admin() or $msg->usr->is_system()) {
                $this->code_id = $in_ex_json[json_fields::CODE_ID];
            }
        }
        if (array_key_exists(json_fields::DESCRIPTION, $in_ex_json)) {
            $this->description = $in_ex_json[json_fields::DESCRIPTION];
        }
        if (array_key_exists(verb_db::FLD_REVERSE, $in_ex_json)) {
            $this->reverse = $in_ex_json[verb_db::FLD_REVERSE];
        }
        if (array_key_exists(verb_db::FLD_PLURAL, $in_ex_json)) {
            $this->plural = $in_ex_json[verb_db::FLD_PLURAL];
        }
        if (array_key_exists(verb_db::FLD_PLURAL_REVERSE, $in_ex_json)) {
            $this->rev_plural = $in_ex_json[verb_db::FLD_PLURAL_REVERSE];
        }
        if (array_key_exists(verb_db::FLD_NAME_FORMULA, $in_ex_json)) {
            $this->frm_name = $in_ex_json[verb_db::FLD_NAME_FORMULA];
        }

        // save the verb in the database
        if ($db_con->is_open()) {
            if ($msg->is_ok()) {
                $this->save($msg);
            } else {
                $lib = new library();
                $msg->add(msg_id::IMPORT_NOT_SAVED, [
                    msg_id::VAR_CLASS_NAME => $lib->class_to_name($this::class),
                    msg_id::VAR_ID => $this->dsp_id()
                ]);
            }
        }

        return $msg->is_ok();
    }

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

        if ($this->description <> '') {
            $vars[json_fields::DESCRIPTION] = $this->description;
        }
        if ($this->plural <> '') {
            $vars[json_fields::NAME_PLURAL] = $this->plural;
        }
        if ($this->reverse <> '') {
            $vars[json_fields::NAME_REVERSE] = $this->reverse;
        }
        if ($this->rev_plural <> '') {
            $vars[json_fields::NAME_PLURAL_REVERSE] = $this->rev_plural;
        }
        if ($this->frm_name <> '') {
            $vars[json_fields::NAME_IN_FORMULA] = $this->frm_name;
        }

        // TODO Prio 2 add the protection type
        /*
        if ($this->protection_id > 0 and $this->protection_id <> $sys->typ_lst->ptc_typ->id(protection_type::NO_PROTECT)) {
            $vars[json_fields::PROTECTION] = $this->protection_type_code_id();
        }
        */

        return $vars;
    }


    /*
     * check
     */

    /**
     * check if this might be added to the database
     * which is for named objects without dependencies the same as db_ready
     * @param user_message|Message $msg to fill with the suggested solutions if something is missing e.g. a linked object
     * @return bool true if the verb can be added to the database
     */
    function can_be_ready(user_message|Message $msg): bool
    {
        return $this->db_ready($msg);
    }

    /**
     * check if the named sandbox object can be added to the database
     * @param user_message|Message $msg empty if all vars of the verb are set and the verb can be stored in the database
     * @return bool true if the verb can be added to the database
     */
    function db_ready(user_message|Message $msg): bool
    {
        if ($this->id() == 0) {
            if ($this->name() == '') {
                $msg->add_id(msg_id::ID_AND_NAME_MISSING);
            }
        }
        return $msg->is_ok();
    }


    /*
     * related
     */

    /**
     * get the term corresponding to this verb name,
     * so in this case, if a word or formula with the same name already exists, get it
     */
    private function reload_term(user_message $msg): term
    {
        $trm = new term($this);
        $trm->load_by_name($this->name, $msg);
        return $trm;
    }


    /*
     * cast
     */

    /**
     * @returns term the formula object cast into a term object
     */
    function term(): term
    {
        $trm = new term($this);
        $trm->set_id_from_obj($this->id(), self::class);
        $trm->set_name($this->name);
        $trm->set_obj($this);
        return $trm;
    }


    /*
     * info
     */

    /**
     * Create an object where only the vars are set
     * where the var of this object differs from the var of the given object.
     *
     * @param verb|CombineObject|db_object_seq_id $std_obj the norm object as saved in the database
     * @param verb|CombineObject|db_object_seq_id $result empty clone of the target user object
     * @return verb|CombineObject|db_object_seq_id the object where only the vars are set that are changed compared to the given $obj
     */
    function delta(
        verb|CombineObject|db_object_seq_id $std_obj,
        verb|CombineObject|db_object_seq_id $result
    ): verb|CombineObject|db_object_seq_id
    {
        parent::delta($std_obj, $result);
        if ($std_obj->plural !== $this->plural) {
            $result->plural = $this->plural;
        }
        if ($std_obj->reverse !== $this->reverse) {
            $result->reverse = $this->reverse;
        }
        if ($std_obj->rev_plural !== $this->rev_plural) {
            $result->rev_plural = $this->rev_plural;
        }
        if ($std_obj->frm_name !== $this->frm_name) {
            $result->frm_name = $this->frm_name;
        }
        if ($std_obj->usage !== $this->usage) {
            $result->usage = $this->usage;
        }
        if ($std_obj->impact !== $this->impact) {
            $result->impact = $this->impact;
        }
        return $result;
    }


    /*
     * modify
     */

    /**
     * fill this verb based on the given verb
     * if the id is set in the given verb loaded from the database, but this import verb does not yet have the db id, set the id.
     * if the given description is not set (null), the description is not removed.
     * if the given description is an empty string, the description is removed.
     *
     * @param verb|CombineObject|db_object_seq_id $obj verb with the values that should have been updated e.g. based on the import
     * @param user $usr_req the user who has requested the fill
     * @return user_message a warning in case of a conflict e.g. due to a missing change time
     */
    function fill(verb|CombineObject|db_object_seq_id $obj, user $usr_req): user_message
    {
        $msg = parent::fill($obj, $usr_req);
        if ($this->plural == null and $obj->plural != null) {
            $this->plural = $obj->plural;
        }
        if ($this->reverse == null and $obj->reverse != null) {
            $this->reverse = $obj->reverse;
        }
        if ($this->rev_plural == null and $obj->rev_plural != null) {
            $this->rev_plural = $obj->rev_plural;
        }
        if ($this->frm_name == null and $obj->frm_name != null) {
            $this->frm_name = $obj->frm_name;
        }
        if ($this->usage == null and $obj->usage != null) {
            $this->usage = $obj->usage;
        }
        if ($this->impact == null and $obj->impact != null) {
            $this->impact = $obj->impact;
        }
        return $msg;
    }


    /*
     * sandbox
     */

    /**
     * @param user_message $msg to report that the verb is still used or that the read has failed
     * @returns bool true if no triple of any user uses this verb
     */
    private function not_used(user_message $msg): bool
    {
        log_debug('verb->not_used (' . $this->id() . ')');

        global $db_con;
        $result = false;

        $qp = $this->not_used_sql($db_con->sql_creator());
        $db_row = $db_con->get1($qp, $msg);
        // no row is an empty array; a failed read (false) is reported on $msg and refuses the delete as well
        if ($db_row === null or $db_row === []) {
            $result = true;
        } elseif ($db_row !== false) {
            $msg->add(msg_id::DELETE_IN_USE, [
                msg_id::VAR_CLASS_NAME => library::class_to_name_translated($this::class),
                msg_id::VAR_NAME => $this->name()
            ]);
        }

        return $result;
    }

    /**
     * the triples of every user count, also the excluded ones, because their rows keep the foreign key to the verb
     * @param sql_creator $sc with the target db_type set
     * @return sql_par the SQL statement to select a triple that uses this verb
     */
    function not_used_sql(sql_creator $sc): sql_par
    {
        $qp = new sql_par(verb::class);

        $qp->name .= 'usage';
        $sc->set_class(triple::class);
        $sc->set_name($qp->name);
        $sc->set_fields([]);
        $sc->add_where(verb_db::FLD_ID, $this->id());
        $qp->sql = $sc->sql();
        $qp->par = $sc->get_par();

        return $qp;
    }

    /**
     * true if no other user has modified the verb
     * @param user_message $msg to enrich with problems and suggested solutions
     */
    private function not_changed(user_message $msg): bool
    {
        log_debug('verb->not_changed (' . $this->id() . ') by someone else than the owner (' . $this->get_user()->id . ')');

        global $db_con;
        $result = true;

        $lib = new library();
        /*
        $change_user_id = 0;
        $sql = "SELECT user_id
                  FROM user_verbs
                 WHERE verb_id = ".$this->id."
                   AND user_id <> ".$this->owner_id."
                   AND (excluded <> 1 OR excluded is NULL)";
        //$db_con = new mysql;
        $db_con->usr_id = $this->get_user()->id();
        $change_user_id = $db_con->get1($sql, $msg);
        if ($change_user_id > 0) {
          $result = false;
        }
        */

        log_debug('verb->not_changed for ' . $this->id() . ' is ' . $lib->dsp_bool($result));
        return $result;
    }

    // true if no one else has used the verb
    function can_change(): bool
    {
        log_debug('verb->can_change ' . $this->id());
        $lib = new library();
        $can_change = false;
        if ($this->usage == null or $this->usage == 0) {
            $can_change = true;
        }

        log_debug($lib->dsp_bool($can_change));
        return $can_change;
    }


    /*
     * log
     */

    /**
     * set the log entry parameter to delete a verb
     * TODO Prio 2 this function has no caller yet; it takes the message like its sandbox siblings
     *      so a failed change log write is reported once it is wired up
     * @param user_message $msg to report a failed change log write to the requesting user
     */
    private function log_del(user_message $msg): change
    {
        log_debug('verb->log_del ' . $this->dsp_id() . ' for user ' . $this->get_user()->name);
        $log = new change($this->usr);
        $log->set_action(change_actions::DELETE, $msg);
        $log->set_table(change_tables::VERB, $msg);
        $log->set_field(verb_db::FLD_NAME, $msg);
        $log->old_value = $this->name;
        $log->new_value = null;
        $log->row_id = $this->id();
        $log->add($msg);

        return $log;
    }


    /*
     * save
     */

    /**
     * create a new verb
     * @param user_message $msg the message object that is enriched in case something went wrong to show the user the problem and the suggested solutions
     * @param sql_type_list|array $sc_par_lst the parameters for the sql statement creation
     * @return bool true if the verb has been added
     */
    private function add(
        user_message        $msg,
        sql_type_list|array $sc_par_lst = []
    ): bool
    {
        log_debug($this->dsp_id());

        global $db_con;

        $sc = $db_con->sql_creator();
        $qp = $this->sql_insert($sc, $msg, $sc_par_lst);
        if ($msg->is_ok()) {
            $msg_txt = 'add and log ' . $this->dsp_id();
            if ($db_con->insert($qp, $msg_txt, $msg)) {
                $this->id = $msg->get_row_id();
                if ($this->id() <= 0) {
                    $msg->add(msg_id::VERB_ADD_FAILED, [
                            msg_id::VAR_NAME => $this->name]
                    );
                }
            }
        }

        if (!$msg->is_ok()) {
            log_err_msg('verb not saved', $msg);
        }

        return $msg->is_ok();
    }

    /**
     * check if the requesting user of the message has requested a verb with a preserved name
     * and if yes return a message to the user
     *
     * @param user_message $msg with the requesting user and enriched in case something went wrong to show the user the problem and the suggested solutions
     * @return bool true if everything has been fine
     */
    protected function check_preserved(user_message $msg): bool
    {
        // a verb is no user sandbox object, so the requesting user is the user of the message
        $usr = $msg->usr;

        // init
        $lib = new library();
        $class_name = $lib->class_to_name($this::class);

        if ($usr === null) {
            $msg->add(msg_id::USER_MISSING, [msg_id::VAR_NAME => $this->dsp_id()]);
        } elseif (!$usr->is_system()) {
            if (in_array($this->name, verbs::RESERVED_WORDS)) {
                // the admin user needs to add the read test word during initial load
                if (!$usr->is_admin()) {
                    $msg->add(msg_id::NAME_IS_RESERVED_FOR_CLASS, [
                        msg_id::VAR_NAME => $this->name(),
                        msg_id::VAR_CLASS_NAME => $class_name
                    ]);
                }
            }
        }
        return $msg->is_ok();
    }

    /**
     * @return bool true if the verb object probably has been added to the database
     *              false e.g. if some parameters ar missing
     */
    function is_valid(): bool
    {
        if ($this->id != 0 and $this->name() != '') {
            return true;
        } else {
            return false;
        }
    }

    /**
     * TODO Prio 2 return a user message object, so that messages to the user like "use another name" does not case a error log entry
     * add or update a verb in the database (or create a user verb if the program settings allow this)
     *
     * @param user_message $msg the message object that is enriched in case something went wrong to show the user the problem and the suggested solutions
     * @param sql_type_list|array $sc_par_lst the parameters for the sql statement creation
     * @return bool true if everything has been fine
     */
    function save(
        user_message        $msg,
        sql_type_list|array $sc_par_lst = []
    ): bool
    {
        // saving to database is always time consuming so a log entry might help to detect duplicate save calls
        log_debug($this->dsp_id());

        global $db_con;

        // by default all verb changes are logged
        if (is_array($sc_par_lst)) {
            if ($sc_par_lst == []) {
                $sc_par_lst = new sql_type_list([sql_type::LOG]);
            } else {
                $sc_par_lst = new sql_type_list($sc_par_lst);
            }
        }

        // the triples of every user use the verb, so the right comes before e.g. the reserved name check;
        // a verb that exists already unchanged e.g. in the verb list of an import of a normal user is taken as it is
        $unchanged = false;
        $rights_msg = $msg->clone_reset();
        if ($this->can_be_changed_by($rights_msg)) {
            $this->check_preserved($msg);
        } else {
            $unchanged = $this->is_existing_unchanged();
            if (!$unchanged) {
                $msg->merge($rights_msg);
            }
        }

        // read the database row
        $db_rec = $this->clone_reset(true);
        if ($msg->is_ok() and !$unchanged) {
            if ($this->has_id()) {
                $db_rec = $this->load_db($msg);
            }
        }

        // the privilege comes first, because a user who cannot rename the verb cannot solve a duplicate name either
        if ($msg->is_ok() and !$unchanged and $this->has_id()) {
            $this->can_be_renamed_by($db_rec, $msg);
        }

        // check possible duplicates
        $sim = null;
        $sim_msg = new user_message(); // the duplicate messages only steer the branch below
        if ($msg->is_ok() and !$unchanged) {
            if (!$this->has_id() or $this->is_key_updated($db_rec)) {
                // get similar database row but ignore the duplicate messages for the moment
                $sim = $this->get_similar($sim_msg);
                $this->similar_message($sim, $sim_msg);
                // without a similar verb the buffer holds e.g. the name used by a word, which stops the add
                if ($sim == null) {
                    $msg->merge($sim_msg);
                }
            }
        }

        if ($msg->is_ok() and !$unchanged) {

            // check if a new verb is supposed to be added
            if ($this->id() <= 0 and $sim == null) {
                // create a new verb
                if (!$this->add($msg, $sc_par_lst)) {
                    $msg->add(msg_id::VERB_ADD_FAILED, [msg_id::VAR_NAME => $this->name]);
                }
            } else {
                if ($sim != null) {
                    if ($this->is_same($sim)) {
                        // reload the similar database row to update it
                        if ($sim->has_id()) {
                            $this->id = $sim->id();
                        }
                    } else {
                        // suggest to use a different name
                        $msg->merge($sim_msg);
                    }
                }

                // update the existing object
                if ($msg->is_ok()) {
                    log_debug('update ' . $this->dsp_id());
                    parent::db_update($msg, $db_con, $sc_par_lst);
                }
            }
        }

        // TODO Prio 2 log internal errors as errors but user warnings as info
        if (!$msg->is_ok()) {
            log_info($msg->text());
        }

        return $msg->is_ok();
    }

    /**
     * the triples of every user show the verb name, so only an admin or the system can rename a verb
     * (def::ONLY_ADMIN_CAN_RENAME_CLASSES)
     *
     * @param verb|db_object_seq_id $db_rec the verb as it is in the database before the change
     * @param user_message $msg with the requesting user and to report the refused rename
     * @return bool true if the name is unchanged or the requesting user may rename the verb
     */
    private function can_be_renamed_by(verb|db_object_seq_id $db_rec, user_message $msg): bool
    {
        // the user is only checked for a rename, because a message may have no user, and an
        // unchanged name e.g. of a description change needs no privilege
        if ($db_rec->name() == $this->name()) {
            return true;
        }
        $usr = $msg->usr;
        // the test profile passes is_system e.g. to use the reserved names, but renames a verb like a
        // normal user, so that the test user can check the refused rename (horizontal_write_tests)
        $result = ($usr?->is_admin() or ($usr?->is_system() and !$usr?->is_system_test()));
        if (!$result) {
            $lib = new library();
            $msg->add(msg_id::NO_UPDATE_PRIVILEGES, [
                msg_id::VAR_CLASS_NAME => $lib->class_to_name($this::class),
                msg_id::VAR_NAME => $db_rec->name(),
                msg_id::VAR_USER_NAME => $usr?->name() ?? '',
                msg_id::VAR_USER_PROFILE => $usr?->profile_name() ?? ''
            ]);
        }
        return $result;
    }

    /**
     * e.g. a triple import of a normal user may list a verb that exists already in its verb list
     * the code id is not compared, because the import sets it only for an admin or the system
     * and a value that is not set e.g. a missing plural of the import json changes nothing
     *
     * @return bool true if a verb with this name exists already and this verb changes none of its values,
     *              in which case the id of the existing verb is set
     */
    private function is_existing_unchanged(): bool
    {
        global $sys;

        $result = false;
        $vrb = $sys->typ_lst->vrb->get_by_name($this->name() ?? '');
        if ($vrb != null and $vrb->id() > 0) {
            $result = (($this->id() <= 0 or $this->id() == $vrb->id())
                and $this->is_unset_or_same($this->description, $vrb->description)
                and $this->is_unset_or_same($this->plural, $vrb->plural)
                and $this->is_unset_or_same($this->reverse, $vrb->reverse)
                and $this->is_unset_or_same($this->rev_plural, $vrb->rev_plural)
                and $this->is_unset_or_same($this->frm_name, $vrb->frm_name));
        }
        if ($result) {
            $this->id = $vrb->id();
        }
        return $result;
    }

    /**
     * @param string|null $new the value of the save e.g. the plural of the import json
     * @param string|null $old the value of the existing verb
     * @return bool true if the new value is not set or the same, where empty and null are the same
     */
    private function is_unset_or_same(?string $new, ?string $old): bool
    {
        return ($new === null or $new == ($old ?? ''));
    }

    /**
     * public, because it decides who may change the verbs that the triples of every user use, so it is unit tested
     * @param user_message $msg with the requesting user and to report why the verb change is refused
     * @return bool true if the requesting user may add, change or delete a verb, which only an admin or the system may
     */
    function can_be_changed_by(user_message $msg): bool
    {
        $can_change = false;
        if ($msg->usr === null) {
            log_err_reported('user not set in user_message', 'can_be_changed_by');
            $msg->add(msg_id::USER_MISSING, [msg_id::VAR_NAME => $this->dsp_id()]);
        } elseif ($msg->usr->is_admin() or $msg->usr->is_system()) {
            $can_change = true;
        } else {
            $lib = new library();
            $msg->add(msg_id::NOT_ALLOWED_TO, [
                msg_id::VAR_USER_NAME => $msg->usr->name(),
                msg_id::VAR_USER_PROFILE => $msg->usr->profile_code_id(),
                msg_id::VAR_NAME => $this->dsp_id(),
                msg_id::VAR_CLASS_NAME => $lib->class_to_name($this::class)
            ]);
        }
        return $can_change;
    }


    /*
     * similar
     */

    /**
     * check if a verb is already in the database that have at least one common unique key with this verb
     *
     * @param user_message $msg to collect the issue messages for the user
     * @return type_object|null a filled object that has the same name or code id
     *                          or null if no similar verb has been found
     */
    function get_similar(user_message $msg): ?type_object
    {
        $sim = parent::get_similar($msg);

        // check potential duplicate by term name
        if ($sim == null) {
            $trm = $this->reload_term($msg);
            if ($trm->id_obj() > 0 and $trm->type() <> verb::class) {
                $msg->merge($trm->id_used_msg($this));
            }
        }

        return $sim;
    }


    /*
     * del
     */

    /**
     * exclude or delete a verb
     * @param user_message $msg the message that should be shown to the user if something went wrong or an empty string if everything is fine
     * @return bool true if everything has been fine
     */
    function del(user_message $msg): bool
    {
        log_debug('verb->del');

        // before the load and before the last used verb of every user is cleared
        $can_del = $this->can_be_changed_by($msg);

        global $db_con;

        // reload only if needed and permitted
        if (!$can_del) {
            log_debug('verb->del refused for ' . $this->dsp_id());
        } elseif ($this->name == '') {
            if ($this->id() > 0) {
                $this->load_by_id($this->id(), $msg);
            } else {
                log_err_msg('Cannot delete verb, because neither the id or name is given', $msg);
            }
        } else {
            if ($this->id() == 0) {
                $this->load_by_name($this->name, $msg);
            }
        }

        if ($can_del and $this->id() > 0) {
            log_debug('verb->del ' . $this->dsp_id());
            // a used verb is refused before the last used verb of every user is cleared
            if ($this->not_used($msg)) {
                // the default of a user would else block the delete by the foreign key of the users table
                $usr = new user();
                if ($usr->clear_last_used(user_db::FLD_VERB, $this->id(), $msg)) {
                    $sc = $db_con->sql_creator();
                    // TODO Prio 1 include deleting of user excludes in the sql function
                    $qp = $this->sql_delete($sc, $msg, new sql_type_list([sql_type::LOG]));
                    $db_con->delete($qp, 'del and log ' . $this->dsp_id(), $msg);
                    // the verb cache of the process is loaded once, so without this a later triple of
                    // the same process would still find the deleted verb by its name and its id
                    if ($msg->is_ok()) {
                        global $sys;
                        $sys->typ_lst->vrb->unset_by_id($this->id());
                    }
                }
            }
        }

        return $msg->is_ok();
    }


    /*
     * db helper
     */

    /**
     * check if the verb exists and is valid or if the user can add this object to the database
     * e.g. reject if a reserved name is used and the user is not a system test user or an admin user
     *
     * @param user_message $msg the message object that is enriched in case something went wrong to show the user the problem and the suggested solutions
     * @param string $con description of the context already translated
     * @return bool true if everything has been fine
     */
    function check(user_message $msg, string $con = ''): bool
    {
        if ($this->id() == 0) {
            if ($this->name() != '') {
                global $sys;
                $vrb = $sys->typ_lst->vrb->get_by_name($this->name());
                if ($vrb == null) {
                    $msg->add(msg_id::VERB_MISSING, [
                        msg_id::VAR_TYPE => $this->name(),
                        msg_id::VAR_NAME => $con
                    ]);
                }
            }
        }
        // all types must have a code_id or a name
        // TODO Prio 3 review
        /*
        if ($this->code_id != '') {
            if ($this->name != '') {
                $msg->add_err(msg_id::TYPE_CODE_ID_MISSING, [
                    msg_id::VAR_NAME => $this->dsp_id(),
                    msg_id::VAR_CLASS_NAME => $this::class
                ]);
            }
        }
        */
        return $msg->is_ok();
    }


    /*
     * sql write fields
     */

    /**
     * TODO Prio 2 maybe move to type object to allow at least admin users to add a type
     * get a list of all database fields that might be changed
     * excluding the internal fields e.g. the database id
     * field list must be corresponding to the db_fields_changed fields
     *
     * @param sql_type_list $sc_par_lst only used for link objects
     * @return array list of all database field names that have been updated
     */
    function db_fields_all(sql_type_list $sc_par_lst = new sql_type_list()): array
    {
        return array_merge(
            parent::db_fields_all(),
            [
                verb_db::FLD_PLURAL,
                verb_db::FLD_REVERSE,
                verb_db::FLD_PLURAL_REVERSE,
                verb_db::FLD_NAME_FORMULA,
                fields::FLD_USAGE,
                fields::FLD_IMPACT
            ]
        );
    }

    /**
     * get a list of database field names, values and types that have been updated
     *
     * @param verb|db_object_seq_id $obj the compare value to detect the changed fields
     * @param user_message $msg the user message object that collects any issues during the sql creation
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @return sql_par_field_list list 3 entry arrays with the database field name, the value and the sql type that have been updated
     */
    function db_fields_changed(
        verb|db_object_seq_id $obj,
        user_message          $msg,
        sql_type_list         $sc_par_lst = new sql_type_list()
    ): sql_par_field_list
    {
        global $sys;

        $sc = new sql_creator();
        $do_log = $sc_par_lst->incl_log();
        $table_id = $sc->table_id($this::class);

        $lst = parent::db_fields_changed($obj, $msg, $sc_par_lst);
        // TODO Prio 2 move to language forms
        if ($obj->plural !== $this->plural) {
            if ($do_log) {
                $lst->add_field(
                    sql::FLD_LOG_FIELD_PREFIX . verb_db::FLD_PLURAL,
                    $sys->typ_lst->cng_fld->id($table_id . verb_db::FLD_PLURAL),
                    change::FLD_FIELD_ID_SQL_TYP
                );
            }
            $lst->add_field(
                verb_db::FLD_PLURAL,
                $this->plural,
                sql_field_type::NAME,
                $obj->plural
            );
        }
        if ($obj->reverse !== $this->reverse) {
            if ($do_log) {
                $lst->add_field(
                    sql::FLD_LOG_FIELD_PREFIX . verb_db::FLD_REVERSE,
                    $sys->typ_lst->cng_fld->id($table_id . verb_db::FLD_REVERSE),
                    change::FLD_FIELD_ID_SQL_TYP
                );
            }
            $lst->add_field(
                verb_db::FLD_REVERSE,
                $this->reverse,
                sql_field_type::NAME,
                $obj->reverse
            );
        }
        if ($obj->rev_plural !== $this->rev_plural) {
            if ($do_log) {
                $lst->add_field(
                    sql::FLD_LOG_FIELD_PREFIX . verb_db::FLD_PLURAL_REVERSE,
                    $sys->typ_lst->cng_fld->id($table_id . verb_db::FLD_PLURAL_REVERSE),
                    change::FLD_FIELD_ID_SQL_TYP
                );
            }
            $lst->add_field(
                verb_db::FLD_PLURAL_REVERSE,
                $this->rev_plural,
                sql_field_type::NAME,
                $obj->rev_plural
            );
        }
        if ($obj->frm_name !== $this->frm_name) {
            if ($do_log) {
                $lst->add_field(
                    sql::FLD_LOG_FIELD_PREFIX . verb_db::FLD_NAME_FORMULA,
                    $sys->typ_lst->cng_fld->id($table_id . verb_db::FLD_NAME_FORMULA),
                    change::FLD_FIELD_ID_SQL_TYP
                );
            }
            $lst->add_field(
                verb_db::FLD_NAME_FORMULA,
                $this->frm_name,
                sql_field_type::NAME,
                $obj->frm_name
            );
        }
        if ($obj->usage !== $this->usage) {
            if ($do_log) {
                $lst->add_field(
                    sql::FLD_LOG_FIELD_PREFIX . fields::FLD_USAGE,
                    $sys->typ_lst->cng_fld->id($table_id . fields::FLD_USAGE),
                    change::FLD_FIELD_ID_SQL_TYP
                );
            }
            $lst->add_field(
                fields::FLD_USAGE,
                $this->usage,
                sql_db::FLD_USAGE_SQL_TYP,
                $obj->usage
            );
        }
        if ($obj->impact !== $this->impact) {
            if ($do_log) {
                $lst->add_field(
                    sql::FLD_LOG_FIELD_PREFIX . fields::FLD_IMPACT,
                    $sys->typ_lst->cng_fld->id($table_id . fields::FLD_IMPACT),
                    change::FLD_FIELD_ID_SQL_TYP
                );
            }
            $lst->add_field(
                fields::FLD_IMPACT,
                $this->impact,
                sql_db::FLD_IMPACT_SQL_TYP,
                $obj->impact
            );
        }
        return $lst;
    }


    /*
     * sql fields
     */

    private function id_field_typ(string $class): string
    {
        return verb_db::FLD_ID;
    }

    function name_field(): string
    {
        return verb_db::FLD_NAME;
    }

    function all_fields(): array
    {
        return verb_db::FLD_NAMES;
    }


    /*
     * debug
     */

    /**
     * @return string display the unique id fields (used also for debugging)
     */
    function dsp_id(): string
    {
        global $debug;
        $result = parent::dsp_id();
        if ($debug > def::DEBUG_SHOW_USER or $debug == 0) {
            if ($this->get_user() != null) {
                $result .= ' for user ' . $this->get_user()->id . ' (' . $this->get_user()->name . ')';
            }
        }
        return $result;
    }

    function name(): string|null
    {
        return $this->name;
    }

}
