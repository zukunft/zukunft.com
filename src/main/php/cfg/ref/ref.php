<?php

/*

    model/ref/ref.php - a link between a phrase and another system such as wikidata
    -----------------

    $ref is the suggested var name

    The reference is a concrete link between one phrase and an object in an external system
    the external system is defined by the reference type

    a reference type is potentially a bidirectional interface to another system
    that includes specific coding for the external system
    a user can never add a reference type but can rename it or change the description

    reference types are preloaded in the frontend whereas source are loaded on demand

    a source is always unidirectional and based on standard data format

    ref types can be bidirectional

    The main sections of this object are
    - db const:          const for the database link
    - object vars:       the variables of this word object
    - construct and map: including the mapping of the db row to this word object
    - api:               create an api array for the frontend and set the vars based on a frontend api message
    - im- and export:    create an export object and set the vars from an import object
    - set and get:       to capsule the vars from unexpected changes
    - cast:              create an api object and set the vars from an api json
    - preloaded:         select e.g. types from cache
    - load:              database access object (DAO) functions
    - log:               write the changes to the log
    - save:              manage to update the database
    - del:               manage to remove from the database
    - debug:             internal support functions for debugging

    TODO Prio 2 add to UI; add unit tests
    TODO Prio 2 allow to reference terms instead of phrases so that also formulas can be referenced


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

namespace Zukunft\ZukunftCom\main\php\cfg\ref;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;

// include should also contain the files not shown by use to enable automatic java and rust translation
// the order is first the extends and then in alphabetic order except word before triple
// the order should in any case match the use order but with the additional files which does not need to be used
include_once paths::MODEL_SANDBOX . 'sandbox_link.php';
include_once paths::DB . 'sql.php';
include_once paths::DB . 'sql_creator.php';
include_once paths::DB . 'sql_db.php';
include_once paths::DB . 'sql_field_default.php';
include_once paths::DB . 'sql_field_type.php';
include_once paths::DB . 'sql_par.php';
include_once paths::DB . 'sql_par_field_list.php';
include_once paths::DB . 'sql_par_type.php';
include_once paths::DB . 'sql_type.php';
include_once paths::DB . 'sql_type_list.php';
include_once paths::EXPORT . 'export_type_list.php';
include_once paths::MODEL_HELPER . 'combine_named.php';
include_once paths::MODEL_HELPER . 'data_object.php';
include_once paths::MODEL_HELPER . 'db_object_seq_id.php';
include_once paths::MODEL_HELPER . 'type_object.php';
include_once paths::MODEL_LOG . 'change.php';
include_once paths::MODEL_LOG . 'change_action.php';
include_once paths::MODEL_LOG . 'change_link.php';
include_once paths::MODEL_LOG . 'change_table_list.php';
include_once paths::MODEL_PHRASE . 'phrase.php';
include_once paths::MODEL_PHRASE . 'phrase_list.php';
include_once paths::MODEL_SANDBOX . 'sandbox.php';
include_once paths::MODEL_SANDBOX . 'sandbox_link.php';
include_once paths::MODEL_SANDBOX . 'sandbox_named.php';
include_once paths::MODEL_USER . 'user.php';
include_once paths::MODEL_USER . 'user_db.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::MODEL_REF . 'ref_type.php';
include_once paths::MODEL_REF . 'ref_type_list.php';
include_once paths::MODEL_REF . 'source.php';
include_once paths::MODEL_WORD . 'triple.php';
include_once paths::SHARED_ENUM . 'change_actions.php';
include_once paths::SHARED_ENUM . 'change_tables.php';
include_once paths::SHARED_ENUM . 'messages.php';
include_once paths::SHARED_HELPER . 'CombineObject.php';
include_once paths::SHARED_HELPER . 'IdObject.php';
include_once paths::SHARED_TYPES . 'api_type_list.php';
include_once paths::SHARED . 'json_fields.php';
include_once paths::SHARED . 'library.php';
include_once paths::SHARED_CONST_FIELDS . 'fields.php';
include_once paths::SHARED_CONST_FIELDS . 'source_fields.php';
include_once paths::SHARED_CONST_FIELDS . 'ref_fields.php';


use Zukunft\ZukunftCom\main\php\cfg\db\sql;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par_field_list;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type_list;
use Zukunft\ZukunftCom\main\php\cfg\export\export_type_list;
use Zukunft\ZukunftCom\main\php\cfg\helper\combine_named;
use Zukunft\ZukunftCom\main\php\cfg\helper\data_object;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_object_seq_id;
use Zukunft\ZukunftCom\main\php\cfg\helper\type_object;
use Zukunft\ZukunftCom\main\php\cfg\log\change;
use Zukunft\ZukunftCom\main\php\cfg\log\change_link;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_link;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_named;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_db;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\enum\change_actions;
use Zukunft\ZukunftCom\main\php\shared\enum\change_tables;
use Zukunft\ZukunftCom\main\php\shared\helper\CombineObject;
use Zukunft\ZukunftCom\main\php\shared\helper\IdObject;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\types\api_type_list;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\source_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\ref_fields;
use DateTime;
use DateTimeInterface;

class ref extends sandbox_link
{

    /*
     * db const
     */

    // object specific database and JSON object field names
    // *_COM: the description of the field
    // *_SQL_TYP is the sql data type used for the field
    const string TBL_COMMENT = 'to link external data to internal for synchronisation';

    // forward the const to enable usage of $this::CONST_NAME
    const string FLD_ID = ref_fields::FLD_ID;
    const array FLD_NAMES = ref_db::FLD_NAMES;
    const array FLD_NAMES_USR = ref_db::FLD_NAMES_USR;
    const array FLD_NAMES_NUM_USR = ref_db::FLD_NAMES_NUM_USR;
    const array FLD_LST_MUST_BUT_STD_ONLY = ref_db::FLD_LST_MUST_BUT_STD_ONLY;
    const array FLD_LST_MUST_BUT_USER_CAN_CHANGE = ref_db::FLD_LST_MUST_BUT_USER_CAN_CHANGE;
    const array FLD_LST_USER_CAN_CHANGE = ref_db::FLD_LST_USER_CAN_CHANGE;
    const array FLD_LST_NON_CHANGEABLE = ref_db::FLD_LST_NON_CHANGEABLE;

    // overwrite the parent link const
    const string FLD_FROM = phrase::FLD_ID;
    const string FLD_PREDICATE = ref_fields::FLD_TYPE;
    const string FLD_TO = ref_fields::FLD_EX_KEY;


    // char used to create one unique key string for the reference
    private const string SEP = '|';
    private const string ESC_CHR = '|';


    // persevered reference names for unit and integration tests
    const string TEST_REF_NAME = 'System Test Reference Name';


    /*
     * object vars
     */

    // database fields
    public ?string $external_key = null;  // the unique key in the external system
    private ?source $source = null;        // if the reference does not allow a full automatic bidirectional update
    //                                       use the source to define an as good as possible import
    //                                       or at least a check if the reference is still valid
    public ?string $url;
    public ?string $code_id = null;
    public ?string $description = null;
    public ?float $impact = null;          // a cached number used for the default sorting and as an importance indicator
    private ?DateTime $last_update = null; // timestamp of the last successful update used to trigger the next refresh job

    // not stored: the time of the last change of the external page, which a refresh has read e.g. from wikipedia
    private ?DateTime $page_time = null;

    // TODO Prio 2 deprecate
    public ?string $name = null;


    /*
     * construct and map
     */

    /**
     * set the user and fix the setting of this reference object
     * @param user $usr the user who requested to see the reference
     */
    function __construct(user $usr)
    {
        parent::__construct($usr);
        $this->reset(true);
    }

    /**
     * set the vars of this reference object to the default values
     * @param bool $keep_user set to true to keep the original user
     * @return void
     */
    function reset(bool $keep_user = false): void
    {
        if ($keep_user) {
            $usr = $this->get_user();
        } else {
            $usr = new user();
        }
        parent::reset($keep_user);
        $this->create_objects($usr);
        $this->external_key = null;
        $this->source = null;
        $this->url = null;
        $this->description = null;
        $this->page_time = null;
    }

    private function create_objects(user $usr): void
    {
        $this->set_phrase(new phrase($usr));
    }

    /**
     * set the class vars based on a database record
     *
     * @param array|null $db_row is an array with the database values
     * @param bool $load_std true if only the standard user sandbox object is loaded
     * @param bool $allow_usr_protect false for using the standard protection settings for the default object used for all users
     * @param string $id_fld the name of the id field as defined in this child and given to the parent
     * @return bool true if the reference is loaded and valid
     */
    function row_mapper_sandbox(
        ?array       $db_row,
        user_message $msg,
        bool         $load_std = false,
        bool         $allow_usr_protect = false,
        string       $id_fld = ''
    ): bool
    {
        $result = parent::row_mapper_sandbox($db_row, $msg, $load_std, $allow_usr_protect, $id_fld);
        if ($result) {
            // the user row has only the fields of ref_fields::ALL_NAMES (sandbox::load_user_changes)
            if (array_key_exists(phrase::FLD_ID, $db_row)) {
                $this->set_phrase_by_id($db_row[phrase::FLD_ID], $msg);
            }
            $this->set_external_key($db_row[ref_fields::FLD_EX_KEY]);
            if (array_key_exists(ref_fields::FLD_TYPE, $db_row)) {
                $this->set_predicate_id($db_row[ref_fields::FLD_TYPE]);
            }
            $this->set_url($db_row[fields::FLD_URL]);
            $this->description = $db_row[fields::FLD_DESCRIPTION];
            if (array_key_exists(source_fields::FLD_ID, $db_row)) {
                $this->set_source_by_id($db_row[source_fields::FLD_ID], $msg);
            }
            if (array_key_exists(fields::FLD_IMPACT, $db_row)) {
                $this->impact = $db_row[fields::FLD_IMPACT];
            }
            if (array_key_exists(fields::FLD_LAST_UPDATE, $db_row)
                and $db_row[fields::FLD_LAST_UPDATE] != null) {
                try {
                    $this->set_last_update(new DateTime((string)$db_row[fields::FLD_LAST_UPDATE]));
                } catch (\Throwable $exc) {
                    log_err_msg('Invalid last_update "' . $db_row[fields::FLD_LAST_UPDATE] . '" for ' . $this->dsp_id() . ': ' . $exc->getMessage(), $msg);
                }
            }
            if ($this->reload_objects($msg)) {
                $result = true;
                log_debug('done ' . $this->dsp_id());
            }
        }
        return $msg->is_ok();
    }

    /**
     * map a ref api json to this model ref object
     * similar to the import_obj function but using the database id instead of names as the unique key
     * @param array $api_json the api array with the triple values that should be mapped
     * @param user_message $msg the message for the user why the action has failed and a suggested solution
     * @return bool true if the mapping has been completed successfully
     */
    function api_mapper(array $api_json, user_message $msg): bool
    {
        parent::api_mapper($api_json, $msg);

        if (array_key_exists(json_fields::PHRASE_ID, $api_json)) {
            if ($api_json[json_fields::PHRASE_ID] != '' and $api_json[json_fields::PHRASE_ID] != 0) {
                $phr = new phrase($this->get_user());
                // with the sign, because a negative phrase id is a triple and phrase::set_id keeps
                // only the absolute id, which would link the reference to the word with that id
                $phr->set_obj_from_id((int)$api_json[json_fields::PHRASE_ID]);
                $this->set_phrase($phr);
            }
        }
        if (array_key_exists(json_fields::SOURCE_ID, $api_json)) {
            // TODO Prio 2 get from cache if possible
            if ($api_json[json_fields::SOURCE_ID] != '' and $api_json[json_fields::SOURCE_ID] != 0) {
                $src = new source($this->get_user());
                $src->id = $api_json[json_fields::SOURCE_ID];
                $this->set_source($src);
            }
        }
        if (array_key_exists(json_fields::EXTERNAL_KEY, $api_json)) {
            if ($api_json[json_fields::EXTERNAL_KEY] != '') {
                $this->set_external_key($api_json[json_fields::EXTERNAL_KEY]);
            }
        }
        if (array_key_exists(json_fields::URL, $api_json)) {
            if ($api_json[json_fields::URL] != '') {
                $this->set_url($api_json[json_fields::URL]);
            }
        }
        // also an empty description, which a user sends to clear the description, like sandbox_named::api_mapper
        if (array_key_exists(json_fields::DESCRIPTION, $api_json)) {
            if ($api_json[json_fields::DESCRIPTION] !== null) {
                $this->description = $api_json[json_fields::DESCRIPTION];
            }
        }
        if (array_key_exists(json_fields::IMPACT, $api_json)) {
            $this->impact = $api_json[json_fields::IMPACT];
        }
        if (array_key_exists(json_fields::LAST_UPDATE, $api_json)) {
            $last_upd = $api_json[json_fields::LAST_UPDATE];
            if ($last_upd !== null and $last_upd != '') {
                try {
                    $this->set_last_update(new DateTime((string)$last_upd));
                } catch (\Throwable $exc) {
                    log_err_msg('Invalid last_update "' . $last_upd . '" for ' . $this->dsp_id() . ': ' . $exc->getMessage(), $msg);
                }
            }
        }

        return $msg->is_ok();
    }

    /**
     * true if the "refs" part of a word or triple import json is a list of json objects, which is
     * the only format that import_mapper can map e.g. [{"name": "Zurich", "type": "wikipedia"}]
     *
     * the compact form that names the type as the key and the external key as the value
     * e.g. {"wikipedia": "Zurich"} is not supported, and it must be detected before the mapper,
     * because the mapper expects an array and a string would end the whole import with a fatal
     *
     * @param mixed $ref_json the "refs" value of a word or triple import json
     * @return bool true if every entry of the list can be mapped by import_mapper
     */
    static function import_list_valid(mixed $ref_json): bool
    {
        $result = is_array($ref_json);
        if ($result) {
            foreach ($ref_json as $ref_data) {
                if (!is_array($ref_data)) {
                    $result = false;
                }
            }
        }
        return $result;
    }

    /**
     * set the vars of this reference object based on the given json without writing to the database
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
        parent::import_mapper($in_ex_json, $msg, $dto);

        global $sys;
        global $db_con;

        // reset of object not needed, because the calling function has just created the object
        if (key_exists(json_fields::SOURCE_NAME, $in_ex_json)) {
            $src_name = $in_ex_json[json_fields::SOURCE_NAME];
            $src = $dto?->get_source_by_name($src_name, $msg);
            if ($src == null) {
                $src = new source($this->get_user());
                if ($db_con->is_open()) {
                    $src->load_by_name($src_name, $msg);
                    if ($src->id() == 0) {
                        $msg->add(msg_id::IMPORT_SOURCE_NOT_FOUND, [
                            msg_id::VAR_NAME => $src_name,
                            msg_id::VAR_ID => $this->dsp_id()
                        ]);
                    }
                } else {
                    $src->set_name($src_name);
                }
            }
            $this->set_source($src);
        }
        if (key_exists(json_fields::TYPE_NAME, $in_ex_json)) {
            $this->set_predicate_id($sys->typ_lst->ref_typ->id($in_ex_json[json_fields::TYPE_NAME]));

            if ($this->predicate_id() == null or $this->predicate_id() <= 0) {
                $msg->add(msg_id::REFERENCE_TYPE_NOT_FOUND, [
                    msg_id::VAR_TYPE_NAME->value => $in_ex_json[json_fields::TYPE_NAME],
                ]);

            }
        }
        if (key_exists(json_fields::NAME, $in_ex_json)) {
            $this->set_external_key($in_ex_json[json_fields::NAME]);
        }
        if (key_exists(json_fields::DESCRIPTION, $in_ex_json)) {
            $this->description = $in_ex_json[json_fields::DESCRIPTION];
        }
        if (key_exists(json_fields::URL, $in_ex_json)) {
            $this->set_url($in_ex_json[json_fields::URL]);
        }
        if (key_exists(json_fields::FROM_PHRASE, $in_ex_json)) {
            $phr_name = $in_ex_json[json_fields::FROM_PHRASE];
            $phr = $dto?->get_phrase_by_name($phr_name, $msg);
            if ($phr == null) {
                $phr = new phrase($this->get_user());
                if ($db_con->is_open()) {
                    $phr->load_by_name($phr_name, $msg);
                    if ($phr->id() == 0) {
                        $msg->add(msg_id::IMPORT_PHRASE_NOT_FOUND, [
                            msg_id::VAR_NAME => $phr_name,
                            msg_id::VAR_ID => $this->dsp_id()
                        ]);
                    }
                } else {
                    $phr->set_name($phr_name);
                }
            }
            $this->set_phrase($phr);
        }
        // after the phrase, because the messages of the translations name the reference
        if (key_exists(json_fields::TRANSLATIONS, $in_ex_json)) {
            $this->import_translations($in_ex_json[json_fields::TRANSLATIONS], $msg);
        }

        return $msg->is_ok();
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
        if (!$this->is_excluded() or $typ_lst->test_mode() or $typ_lst->with_excluded()) {
            $vars = parent::api_json_array($typ_lst, $msg, $usr);
            $vars[json_fields::URL] = $this->get_url();
            $vars[json_fields::EXTERNAL_KEY] = $this->external_key;
            // the phrase name is included for a page request (incl_related), so the ref
            // default page can link the phrase this reference belongs to;
            // a phrase that the user may not read is sent only by its id like the source below
            $phr = $this->phrase();
            if ($phr->id() != 0) {
                if (($typ_lst->include_phrases() or $typ_lst->incl_related()) and $phr->is_readable_by($usr)) {
                    $vars[json_fields::PHRASES] = [$phr->api_json_array($typ_lst, $msg)];
                } else {
                    $vars[json_fields::PHRASE_ID] = $phr->id();
                }
            }
            if ($this->get_source()?->id() != null) {
                $vars[json_fields::SOURCE_ID] = $this->get_source()?->id();
                // the source is nested with its name for a page request, so the ref default
                // page can link the source without an extra api call; unlike the value the
                // source needs no load here, because set_source_by_id already loads it fully;
                // a source that the user may not read is sent only by its id (see value::api_json_array)
                $src = $this->get_source();
                if ($typ_lst->incl_related() and $src->name() != '' and $src->is_readable_by($usr)) {
                    $vars[json_fields::SOURCE] = $src->api_json_array([], $msg, $usr);
                }
            }
            $vars[json_fields::DESCRIPTION] = $this->description;
            if ($this->impact !== null) {
                $vars[json_fields::IMPACT] = $this->impact;
            }
            if ($this->last_update() != null) {
                $vars[json_fields::LAST_UPDATE] = $this->last_update()->format(DateTimeInterface::ATOM);
            }
            // with the time zone, because the frontend shows the utc time of wikipedia in the time zone of the pod
            if ($this->page_time() != null) {
                $vars[json_fields::PAGE_TIME] = $this->page_time()->format(DateTimeInterface::ATOM);
            }
        } elseif ($this->is_excluded() and $typ_lst->with_excluded_id()) {
            $vars[json_fields::ID] = $this->id();
            $vars[json_fields::EXCLUDED] = true;
        }

        return $vars;
    }


    /*
     * im- and export
     */

    /**
     * create an array with the export json fields of this reference excluding e.g. the database id
     * @param user_message $msg to collect the export errors
     * @param export_type_list|array $exp_typ define the export format
     * @param bool $do_load true if any missing data should be loaded while creating the array
     * @return array with the json fields
     */
    function export_json(user_message $msg, export_type_list|array $exp_typ = [], bool $do_load = true): array
    {
        $vars = parent::export_json($msg, $exp_typ, $do_load);

        if ($this->get_source() != null) {
            $vars[json_fields::SOURCE_NAME] = $this->get_source()->name();
        }
        if ($this->predicate_id > 0) {
            unset($vars[json_fields::PREDICATE]);
            $vars[json_fields::TYPE_NAME] = $this->get_predicate_code_id();
        }
        if ($this->get_external_key() <> '') {
            $vars[json_fields::NAME] = $this->get_external_key();
        }
        if ($this->description <> '') {
            $vars[json_fields::DESCRIPTION] = $this->description;
        }
        if ($this->get_url() <> '') {
            $vars[json_fields::URL] = $this->get_url();
        }
        // TODO Prio 2 on export check always by the name not the id
        if ($this->phrase_name() != '' and $this->phrase_name() != null) {
            $vars[json_fields::FROM_PHRASE] = $this->phrase_name();
        }
        return $vars;
    }


    /*
     * set and get
     */

    /**
     * set the most often used reference vars with one set statement
     * @param int $id the database id of the reference mainly for unit testing
     * @param phrase|null $phr the phrase that should be linked to an external source for data exchange
     */
    function set(int $id = 0, ?phrase $phr = null, int $predicate_id = 0, string|null $external_key = null): void
    {
        $this->id = $id;
        if ($phr != null) {
            $this->set_phrase($phr);
        }
        if ($predicate_id != 0) {
            $this->set_predicate_id($predicate_id);
        }
        if ($external_key != null) {
            $this->set_to_id($external_key);
        }
    }

    /**
     * set the phrase and the fob at once because it is not yet known how to cast to a custom type like phrase
     * @param phrase $phr the phrase that should be linked to an external source for data exchange
     * @return void
     */
    function set_phrase(phrase $phr): void
    {
        $this->set_fob($phr);
    }

    /**
     * set the phrase by the id
     * TODO Prio 2 use a cache to reduce db requests
     *
     * @param int|null $id
     * @param phrase_list|null $phr_lst cache of phrases
     * @return void
     */
    function set_phrase_by_id(?int $id, user_message $msg, ?phrase_list $phr_lst = null): void
    {
        if ($id != null) {
            if ($id != 0) {
                $phr = new phrase($this->get_user());
                $phr->load_by_id($id, $msg);
                $this->set_phrase($phr);
            }
        }
    }

    function phrase(): phrase|sandbox_named|combine_named|null
    {
        return $this->fob();
    }

    /**
     * @return int the phrase id and null if the phrase is not set
     */
    function phrase_id(): int
    {
        $result = 0;
        $phr = $this->phrase();
        if ($phr != null) {
            $id = $phr->id();
            if ($id != 0) {
                $result = $id;
            }
        }
        return $result;
    }

    /**
     * @return string the phrase name or an empty string phrase name is not set
     */
    function phrase_name(): string|null
    {
        $name = null;
        $phr = $this->phrase();
        if ($phr != null) {
            $name = $phr->name();
        }
        return $name;
    }

    /**
     * interface function to overwrite the corresponding parent function
     * @return int the id of the linked object with is in this case the phrase id (or maybe later the group_id)
     */
    function from_id(): int
    {
        return $this->phrase_id();
    }

    /**
     * interface function to overwrite the corresponding parent function
     * @param string $external_key the unique id of the external object
     */
    function set_to_id(string $external_key): void
    {
        $this->external_key = $external_key;
    }

    /**
     * @return int|string|null the unique id of the external object
     */
    function to_id(): int|string|null
    {
        return $this->get_external_key();
    }

    /**
     * @return string the unique external key of the linked object
     */
    function to_name(): string
    {
        return $this->get_external_key();
    }

    /**
     * @param string|null $name the name of the reference
     */
    function set_name(?string $name): void
    {
        $this->name = $name;
    }

    // TODO Prio 1 check why >= and not >
    function has_type(): bool
    {
        if ($this->predicate_id() >= 0) {
            return true;
        } else {
            return false;
        }
    }

    function type_name(): string
    {
        // only a set type id has a code id; a null type id would pass ">= 0" in php
        if ($this->predicate_id() > 0) {
            return $this->get_predicate_code_id();
        } else {
            return '';
        }
    }

    function set_external_key(?string $external_key): void
    {
        $this->external_key = $external_key;
    }

    function get_external_key(): ?string
    {
        return $this->external_key;
    }

    function set_source(?source $source): void
    {
        $this->source = $source;
    }

    function get_source(): ?source
    {
        return $this->source;
    }

    function set_code_id(?string $code_id, user_message $msg): bool
    {
        $result = false;
        if ($msg->usr->can_set_code_id()) {
            $this->code_id = $code_id;
            $result = true;
        } else {
            $lib = new library();
            $msg->add(msg_id::NOT_ALLOWED_TO, [
                msg_id::VAR_USER_NAME => $msg->usr->name(),
                msg_id::VAR_USER_PROFILE => $msg->usr->profile_code_id(),
                msg_id::VAR_NAME => fields::FLD_CODE_ID,
                msg_id::VAR_CLASS_NAME => $lib->class_to_name($this::class)
            ]);
        }
        return $result;
    }

    /**
     * set the code id without check
     * should only be called by the database mapper function
     */
    function set_code_id_db(?string $code_id): void
    {
        $this->code_id = $code_id;
    }

    function get_code_id(): ?string
    {
        return $this->code_id;
    }

    function set_url(?string $url): void
    {
        $this->url = $url;
    }

    function get_url(): ?string
    {
        return $this->url;
    }

    /**
     * @param DateTime|null $last_update the timestamp when this reference has last been updated from the source
     */
    function set_last_update(?DateTime $last_update): void
    {
        $this->last_update = $last_update;
    }

    /**
     * @return DateTime|null the timestamp when this reference has last been updated from the source
     */
    function last_update(): ?DateTime
    {
        return $this->last_update;
    }

    /**
     * @param DateTime|null $page_time the time of the last change of the external page e.g. of the wikipedia page
     */
    function set_page_time(?DateTime $page_time): void
    {
        $this->page_time = $page_time;
    }

    /**
     * @return DateTime|null the time of the last change of the external page, null if no refresh has read it
     */
    function page_time(): ?DateTime
    {
        return $this->page_time;
    }

    /**
     * set the description of this reference which explains the object for the user
     *
     * @param string|null $description the name of this reference set in the related object
     * @return void
     */
    function set_description(?string $description): void
    {
        $this->description = $description;
    }

    /**
     * get the description of the reference
     *
     * @return string|null the description from the object e.g. word using the same function as the phrase and term
     */
    function get_description(): ?string
    {
        return $this->description;
    }

    /**
     * TODO Prio 2 use always a function like this to set an object
     * TODO Prio 2 use a cache to reduce database access because an id will never change and due to that no database refresh is needed
     * @param int|null $id
     * @return void
     */
    function set_source_by_id(?int $id, user_message $msg): void
    {
        if ($id != null) {
            if ($id != 0) {
                $src = new source($this->get_user());
                $src->load_by_id($id, $msg);
                $this->set_source($src);
            }
        }
    }

    /**
     * @return int the id of the source or zero if no source is defined
     */
    function source_id(): int
    {
        $result = 0;
        if ($this->get_source() != null) {
            $result = $this->get_source()->id();
        }
        return $result;
    }

    /**
     * @return string the name of the source or an empty string if no source is defined
     */
    function source_name(): string
    {
        $result = '';
        if ($this->get_source() != null) {
            $result = $this->get_source()->name();
        }
        return $result;
    }

    /**
     * create a clone but change the external link
     *
     * @param string $external_key the target name
     * @return $this a clone with the name changed
     */
    function cloned_linked(string $external_key): ref
    {

        $obj_cpy = $this->clone_all();
        $obj_cpy->set_predicate_id($this->predicate_id());
        $obj_cpy->set_external_key($external_key);
        return $obj_cpy;
    }

    /**
     * @return string with the unique key of this reference
     */
    function get_key(): string
    {
        return
            $this->escape_key_part($this->phrase_name() ?? '') .
            $this->escape_key_part($this->type_name()) .
            $this->escape_key_part($this->get_external_key() ?? '');
    }

    /**
     * @param string $key the original key part
     * @return string the key with the separator char escaped
     */
    private function escape_key_part(string $key): string
    {
        $lib = new library();
        return $lib->escape($key, self::SEP, self::ESC_CHR);
    }


    /*
     * preloaded
     */

    /**
     * overwrite the link type function
     * @return string|null the name of the verb
     */
    function predicate_name(): ?string
    {
        global $sys;
        return $sys->typ_lst->ref_typ->name($this->predicate_id());
    }

    /**
     * get the code_id of the reference type
     * @return string the code_id of the reference type
     */
    function get_predicate_code_id(): string
    {
        global $sys;
        return $sys->typ_lst->ref_typ->code_id($this->predicate_id);
    }

    /**
     * @return type_object|null the reference type
     */
    function type(): ?type_object
    {
        global $sys;
        return $sys->typ_lst->ref_typ->get($this->predicate_id);
    }


    /*
     * load
     */

    /**
     * a reference has no name, so the external key takes its place e.g. for the generic test
     * cleanup by name (test_base::write_named_cleanup), which the parent otherwise never finds
     * @param string $name the external key of the reference e.g. Q167 for pi in wikidata
     * @param user_message $msg to collect the error messages and suggested solutions for the calling user
     * @return int the id of the reference found and zero if nothing is found
     */
    function load_by_name(string $name, user_message $msg): int
    {
        return $this->load_by_ex_key($name, $msg);
    }

    /**
     * load a reference by its external key
     * @param string $external_key_name the external key of the reference e.g. Q167 for pi in wikidata
     * @param user_message $msg to collect the error messages and suggested solutions for the calling user
     * @return int the id of the reference found and zero if nothing is found
     */
    function load_by_ex_key(string $external_key_name, user_message $msg): int
    {
        global $db_con;

        log_debug($external_key_name);
        $qp = $this->load_sql_by_ex_key($db_con->sql_creator(), $external_key_name);
        return $this->load($qp, $msg);
    }

    /**
     * load a reference by the id, predicate and the external key
     * @param int $from the id of the phrase that is linked
     * @param int $predicate_id the type id of the link
     * @param int|string $to the unique external key to which is the link directed
     * @param string $class the name of the child class from where the call has been triggered
     * @return int the id of the object found and zero if nothing is found
     */
    function load_by_link_id(int $from, user_message $msg, int $predicate_id = 0, int|string $to = 0, string $class = self::class): int
    {
        global $db_con;

        log_debug($from . ' ' . $predicate_id . ' ' . $to);
        $qp = $this->load_sql_by_link($db_con->sql_creator(), $from, $predicate_id, $to, $class);
        return $this->load($qp, $msg);
    }

    /**
     * just set the class name for the user sandbox function
     * load a reference object by database id
     * @param int $phr_id the id of the phrase that is referenced
     * @param int $type_id the id of the reference type
     * @return int the id of the object found and zero if nothing is found
     */
    function load_by_link_ids(int $phr_id, int $type_id, user_message $msg): int
    {
        global $db_con;

        log_debug();
        $sc = $db_con->sql_creator();
        $qp = $this->load_sql_by_link_ids($sc, $phr_id, $type_id);
        return $this->load($qp, $msg);
    }

    /**
     * load the object parameters for all users by the link id
     *
     * @param int $from_id the id of the from link object
     * @param int $typ_id the id of the link type
     * @param user_message $msg to collect the error messages and suggested solutions for the calling user
     * @return bool true if the standard object has been loaded
     */
    function load_standard_by_type_link(
        int          $from_id,
        int          $typ_id,
        int|string   $to_id,
        user_message $msg
    ): bool
    {
        return parent::load_standard_by_type_link_parent(
            phrase::FLD_ID, $from_id,
            ref_fields::FLD_TYPE, $typ_id,
            '', 0, $msg
        );
    }

    /**
     * create the common part of an SQL statement to retrieve the parameters of a ref from the database
     *
     * @param sql_creator $sc with the target db_type set
     * @param string $query_name the name extension to make the query name unique
     * @param string $class the name of the child class from where the call has been triggered
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql(sql_creator $sc, string $query_name, string $class = self::class): sql_par
    {
        return parent::load_sql_usr_num($sc, $this, $query_name);
    }

    /**
     * create an SQL statement to retrieve a ref by id from the database
     *
     * @param sql_creator $sc with the target db_type set
     * @param int $phr_id the id of the phrase that is referenced
     * @param int $type_id the id of the reference type
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_by_link_ids(sql_creator $sc, int $phr_id, int $type_id): sql_par
    {
        $qp = $this->load_sql($sc, 'link_ids');
        $sc->add_where(phrase::FLD_ID, $phr_id);
        $sc->add_where(ref_fields::FLD_TYPE, $type_id);
        $qp->sql = $sc->sql();
        $qp->par = $sc->get_par();

        return $qp;
    }

    /**
     * create an SQL statement to retrieve a ref by its external key from the database;
     * the external key can be changed by a user, so the user overlay is compared too
     *
     * @param sql_creator $sc with the target db_type set
     * @param string $external_key the unique key of the reference in the external system
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_by_ex_key(sql_creator $sc, string $external_key): sql_par
    {
        $qp = $this->load_sql($sc, 'ex_key');
        $sc->add_where(ref_fields::FLD_EX_KEY, $external_key, sql_par_type::TEXT_USR);
        $qp->sql = $sc->sql();
        $qp->par = $sc->get_par();

        return $qp;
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
            $this->row_mapper_sandbox($db_row, $msg, false, true);
        }
        return $this->id();
    }

    function all_sandbox_fields(): array
    {
        return ref_fields::ALL_NAMES;
    }

    /**
     * TODO Prio 2 add the missing objects like the source
     * @param user_message $msg to collect the message due to missing links
     * @return bool true if all the related objects have been loaded
     */
    function reload_objects(user_message $msg): bool
    {
        if ($this->phrase()?->name() == null or $this->phrase()?->name() == '') {
            if ($this->phrase_id() <> 0) {
                $phr = new phrase($this->get_user());
                if ($phr->load_by_id($this->phrase_id(), $msg)) {
                    $this->set_phrase($phr);
                    log_debug('phrase ' . $phr->dsp_id() . ' loaded');
                } else {
                    $msg->add(msg_id::LOAD_PHRASE_BY_ID_FAILED, [
                        msg_id::VAR_PHRASE => $this->phrase()->dsp_id()
                    ]);
                }
            }
        }
        return parent::reload_objects($msg);
    }

    /**
     * TODO Prio 2 check if it should be changed to group_id
     * @return string with the field name of the internal object that is linked
     */
    function from_field(): string
    {
        return phrase::FLD_ID;
    }

    /**
     * @return string with the field name of the external object that is linked
     * together with the ref_type and from_field this is the unique link for references
     */
    function to_field(): string
    {
        return ref_fields::FLD_EX_KEY;
    }

    /**
     * @return array only the phrase, because the external key is the to of a reference, but a value
     *               that a user can overwrite in the user_refs overlay row like the url or the description
     */
    function link_key_fields(): array
    {
        return [$this->from_field()];
    }

    function to_value(): string|null
    {
        return $this->get_external_key();
    }

    function type_field(): string
    {
        return ref_type::FLD_ID;
    }

    /**
     * @return string the field name of the name db field as a function for complex overwrites
     */
    function name_field(): string
    {
        return '';
    }


    /*
     * info
     */

    /**
     * create human-readable messages of the differences between the reference objects
     * is expected to be similar to the needs_db_update function
     *
     * @param ref|CombineObject|db_object_seq_id $obj which might be different to this reference
     * @param bool $ex_def if true excluding differences in fields with a default value like the type
     * @return user_message the human-readable messages of the differences between the reference objects
     */
    function diff_msg(ref|CombineObject|db_object_seq_id $obj, bool $ex_def = false): user_message
    {
        $msg = parent::diff_msg($obj, $ex_def);
        $this->diff_field_msg($msg, ref_fields::FLD_EX_KEY, $this->get_external_key(), $obj->get_external_key());
        $this->diff_field_msg($msg, ref_fields::FLD_SOURCE, $this->source_id(), $obj->source_id());
        $this->diff_field_msg($msg, fields::FLD_URL, $this->get_url(), $obj->get_url());
        $this->diff_field_msg($msg, fields::FLD_CODE_ID, $this->get_code_id(), $obj->get_code_id());
        $this->diff_field_msg($msg, fields::FLD_DESCRIPTION, $this->description, $obj->description);
        return $msg;
    }

    /**
     * check if the reference in the database needs to be updated
     * e.g. for import  if this reference has only the name set, the protection should not be updated in the database
     *
     * @param ref|CombineObject|IdObject $db_obj the reference as saved in the database
     * @param user_message $msg to collect the messages
     * @return bool true if this reference has infos that should be saved in the database
     */
    function needs_db_update(ref|CombineObject|IdObject $db_obj, user_message $msg): bool
    {
        $result = parent::needs_db_update($db_obj, $msg);
        if ($this->get_external_key() != null) {
            if ($this->get_external_key() != $db_obj->get_external_key()) {
                $result = true;
            }
        }
        if ($this->get_source() != null) {
            if ($this->source_id() != $db_obj->source_id()) {
                $result = true;
            }
            if ($this->source_name() != $db_obj->source_name()) {
                $result = true;
            }
        }
        if ($this->get_url() != null) {
            if ($this->get_url() != $db_obj->get_url()) {
                $result = true;
            }
        }
        if ($this->get_code_id() != null) {
            if ($this->get_code_id() != $db_obj->get_code_id()) {
                $result = true;
            }
        }
        if ($this->description != null) {
            if ($this->description != $db_obj->description) {
                $result = true;
            }
        }
        return $result;
    }

    function needs_to(): bool
    {
        return false;
    }

    /*
     * log
     */

    /**
     * set the log entry parameter for a new reference
     * @param user_message $msg to report a failed change log write to the requesting user
     */
    function log_link_add(user_message $msg): change_link
    {
        log_debug('ref->log_add ' . $this->dsp_id());

        // check that the minimal parameters are set
        if ($this->phrase() == null) {
            log_err('The phrase object must be set to log adding an external reference.', 'ref->log_add');
        }
        if ($this->predicate_id() <= 0) {
            log_err('The reference type object must be set to log adding an external reference.', 'ref->log_add');
        }

        $log = new change_link($this->get_user());
        $log->set_action(change_actions::ADD, $msg);
        $log->set_table(change_tables::REF, $msg);
        // TODO Prio 2 review in log_link
        // TODO Prio 1 object must be loaded before it can be logged
        $log->new_from = $this->phrase();
        $log->new_link = $this->type();
        $log->new_to = $this;
        $log->row_id = 0;
        $log->add($msg);

        return $log;
    }

    /**
     * set the main log entry parameters for updating one reference field
     * @param user_message $msg to report a failed change log write to the requesting user
     */
    function log_link_upd($db_rec, user_message $msg): change_link
    {
        log_debug('ref->log_upd ' . $this->dsp_id());
        $log = new change_link($this->get_user());
        $log->set_action(change_actions::UPDATE, $msg);
        $log->set_table(change_tables::REF, $msg);
        $log->old_from = $db_rec->phrase();
        $log->old_link = $db_rec->type();
        $log->old_to = $db_rec;
        $log->new_from = $this->phrase();
        $log->new_link = $this->type();
        $log->new_to = $this;
        $log->row_id = $this->id();
        $log->add($msg);

        return $log;
    }

    /**
     * set the log entry parameter to delete a reference
     * @param user_message $msg to report a failed change log write to the requesting user
     */
    function log_link_del(user_message $msg): change_link
    {
        log_debug('ref->log_del ' . $this->dsp_id());

        // check that the minimal parameters are set
        if ($this->phrase() == null) {
            log_err('The phrase object must be set to log deletion of an external reference.', 'ref->log_del');
        }
        if ($this->predicate_id() <= 0) {
            log_err('The reference type object must be set to log deletion of an external reference.', 'ref->log_del');
        }

        $log = new change_link($this->get_user());
        $log->set_action(change_actions::DELETE, $msg);
        $log->set_table(change_tables::REF, $msg);
        $log->old_from = $this->phrase();
        $log->old_link = $this->type();
        $log->old_to = $this;
        $log->row_id = $this->id();
        $log->add($msg);

        return $log;
    }


    /*
     * info
     */

    /**
     * Create an object where only the vars are set
     * where the var of this object differs from the var of the given object.
     *
     * @param ref|CombineObject|db_object_seq_id $std_obj the norm object as saved in the database
     * @param ref|CombineObject|db_object_seq_id $result empty clone of the target user object
     * @return ref|CombineObject|db_object_seq_id the object where only the vars are set that are changed compared to the given $obj
     */
    function delta(
        ref|CombineObject|db_object_seq_id $std_obj,
        ref|CombineObject|db_object_seq_id $result
    ): ref|CombineObject|db_object_seq_id
    {
        parent::delta($std_obj, $result);
        if ($std_obj->url !== $this->url) {
            $result->url = $this->url;
        }
        if ($std_obj->external_key !== $this->external_key) {
            $result->external_key = $this->external_key;
        }
        if ($std_obj->phrase_id() !== $this->phrase_id()) {
            $result->set_phrase($this->phrase());
        }
        if ($std_obj->source_id() !== $this->source_id()) {
            $result->set_source($this->get_source());
        }
        if ($std_obj->predicate_id() !== $this->predicate_id()) {
            $result->set_predicate_id($this->predicate_id());
        }
        // null and '' both mean no description, like sandbox_named::delta
        if (($std_obj->description ?? '') !== ($this->description ?? '')) {
            $result->description = $this->description;
        }
        return $result;
    }


    /*
     * modify
     */

    /**
     * fill this reference based on the given reference
     *
     * @param ref|CombineObject|db_object_seq_id $obj word with the values that should have been updated e.g. based on the import
     * @param user $usr_req the user who has requested the fill
     * @return user_message a warning in case of a conflict e.g. due to a missing change time
     */
    function fill(ref|CombineObject|db_object_seq_id $obj, user $usr_req): user_message
    {
        $msg = parent::fill($obj, $usr_req);
        if ($this->get_url() === null and $obj->get_url() != null) {
            $this->set_url($obj->get_url());
        }
        if ($this->get_external_key() === null and $obj->get_external_key() != null) {
            $this->set_external_key($obj->get_external_key());
        }
        if ($obj->phrase() != null) {
            if ($this->phrase()->id() == 0 and $obj->phrase()->id() != 0) {
                $this->set_phrase($obj->phrase());
            }
        }
        if ($this->get_source() === null and $obj->get_source() != null) {
            $this->set_source($obj->get_source());
        }
        if ($this->predicate_id() === null and $obj->predicate_id() != 0) {
            $this->set_predicate_id($obj->predicate_id());
        }
        // also an empty description, because it can be the overwrite of a user that clears the standard description
        if ($this->description === null and $obj->description !== null) {
            $this->description = $obj->description;
        }
        return $msg;
    }


    /*
     * save
     */

    /**
     * update a ref in the database or update the existing
     * @param user_message $msg with status ok
     *                              or if something went wrong
     *                              the message that should be shown to the user
     *                              including suggested solutions
     * @return bool true if everything has been fine
     */
    function add(user_message $msg): bool
    {
        log_debug('ref->add ' . $this->dsp_id());

        global $db_con;

        $sc = $db_con->sql_creator();
        $qp = $this->sql_insert($sc, $msg, new sql_type_list([sql_type::LOG]));
        if ($msg->is_ok()) {
            if ($db_con->insert($qp, 'add and log ' . $this->dsp_id(), $msg)) {
                $this->id = $msg->get_row_id();
            }
        }

        return $msg->is_ok();
    }

    /**
     * get a similar reference
     * @param user_message $msg the user who has requested the update and the object to collect the potential reject messages
     * @return ref|null a filled reference that links the same objects
     *                  or null if nothing similar has been found
     */
    function get_similar(user_message $msg): ?ref
    {
        $sim = null;
        log_debug('ref->get_similar ' . $this->dsp_id());

        $db_chk = $this->clone_reset(true);
        $db_chk->load_by_link_ids($this->phrase_id(), $this->predicate_id(), $msg);
        if ($db_chk->id() > 0) {
            $msg->add(msg_id::REF_ALREADY_EXISTS, [
                msg_id::VAR_TYPE => $this->predicate_name(),
                msg_id::VAR_PHRASE => $this->phrase_name(),
                msg_id::VAR_URL_KEY => $this->get_external_key(),
            ]);
            $sim = $db_chk;
        }

        return $sim;
    }

    /**
     * add or update a ref in the database
     * the type is checked upfront, because it is part of the prime index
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
        // the type is part of the prime index, so a reference without a type can neither be checked
        // for duplicates nor written; refuse it here instead of failing in the duplicate check
        if ($this->predicate_id() == null) {
            $msg->add(msg_id::REFERENCE_TYPE_MISSING, [
                msg_id::VAR_TYPE => $this->predicate_id(),
                msg_id::VAR_NAME => $this->dsp_id()
            ]);
            return false;
        }

        return parent::save($msg, $sc_par_lst);
    }


    /*
     * sql write fields
     */

    /**
     * get a list of all database fields that might be changed
     * excluding the internal fields e.g. the database id
     * field list must be corresponding to the db_fields_changed fields
     *
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @return array list of all database field names that have been updated
     */
    function db_fields_all(sql_type_list $sc_par_lst = new sql_type_list()): array
    {
        return array_merge(
            parent::db_all_fields_link($sc_par_lst),
            [
                ref_fields::FLD_TYPE,
                phrase::FLD_ID,
                ref_fields::FLD_EX_KEY,
                fields::FLD_URL,
                source_fields::FLD_ID,
                fields::FLD_DESCRIPTION,
            ],
            parent::db_fields_all_sandbox()
        );
    }

    /**
     * get a list of database field names, values and types that have been updated
     *
     * @param ref|db_object_seq_id $obj the compare value to detect the changed fields
     * @param user_message $msg the user message object that collects any issues during the sql creation
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @return sql_par_field_list list 3 entry arrays with the database field name, the value and the sql type that have been updated
     */
    function db_fields_changed(
        ref|db_object_seq_id $obj,
        user_message         $msg,
        sql_type_list        $sc_par_lst = new sql_type_list()
    ): sql_par_field_list
    {
        global $sys;

        $sc = new sql_creator();
        $do_log = $sc_par_lst->incl_log();
        $usr_tbl = $sc_par_lst->is_usr_tbl();
        $table_id = $sc->table_id($this::class, $sc_par_lst);

        $lst = parent::db_fields_changed($obj, $msg, $sc_par_lst);
        // the link type cannot be changed by the user, because this would be another link
        if (!$usr_tbl) {
            // for insert into the standard table the type field should always be included
            // because it is part of the prime index
            if ($obj->predicate_id() !== $this->predicate_id() or $sc_par_lst->is_insert()) {
                if ($do_log) {
                    $lst->add_field(
                        sql::FLD_LOG_FIELD_PREFIX . ref_type::FLD_ID,
                        $sys->typ_lst->cng_fld->id($table_id . ref_type::FLD_ID),
                        change::FLD_FIELD_ID_SQL_TYP
                    );
                }
                global $sys;
                if ($this->predicate_id() < 0) {
                    $msg->add(msg_id::REFERENCE_TYPE_MISSING, [
                        msg_id::VAR_TYPE => $this->predicate_id(),
                        msg_id::VAR_NAME => $this->dsp_id()
                    ]);
                }
                $lst->add_type_field(
                    ref_type::FLD_ID,
                    type_object::FLD_NAME,
                    $this->predicate_id(),
                    $obj->predicate_id(),
                    $sys->typ_lst->ref_typ
                );
            }
        }
        if ($sc_par_lst->is_insert()) {
            if ($obj->phrase_id() !== $this->phrase_id()) {
                if ($do_log) {
                    $lst->add_field(
                        sql::FLD_LOG_FIELD_PREFIX . phrase::FLD_ID,
                        $sys->typ_lst->cng_fld->id($table_id . phrase::FLD_ID),
                        change::FLD_FIELD_ID_SQL_TYP
                    );
                }
                $lst->add_link_field(
                    phrase::FLD_ID,
                    phrase::FLD_NAME,
                    $this->phrase(),
                    $obj->phrase()
                );
            }
        }
        if ($obj->get_external_key() !== $this->get_external_key()) {
            if ($do_log) {
                $lst->add_field(
                    sql::FLD_LOG_FIELD_PREFIX . ref_fields::FLD_EX_KEY,
                    $sys->typ_lst->cng_fld->id($table_id . ref_fields::FLD_EX_KEY),
                    change::FLD_FIELD_ID_SQL_TYP
                );
            }
            $old_key = $obj->get_external_key();
            if ($sc_par_lst->is_insert() and $old_key == '') {
                $old_key = null;
            }
            $lst->add_field(
                ref_fields::FLD_EX_KEY,
                $this->get_external_key(),
                ref_db::FLD_EX_KEY_SQL_TYP,
                $old_key
            );
        }
        if ($obj->get_url() !== $this->get_url()) {
            if ($do_log) {
                $lst->add_field(
                    sql::FLD_LOG_FIELD_PREFIX . fields::FLD_URL,
                    $sys->typ_lst->cng_fld->id($table_id . fields::FLD_URL),
                    change::FLD_FIELD_ID_SQL_TYP
                );
            }
            $lst->add_field(
                fields::FLD_URL,
                $this->get_url(),
                ref_db::FLD_URL_SQL_TYP,
                $obj->get_url()
            );
        }
        if ($obj->get_source()?->id() !== $this->get_source()?->id()) {
            if ($do_log) {
                $lst->add_field(
                    sql::FLD_LOG_FIELD_PREFIX . source_fields::FLD_ID,
                    $sys->typ_lst->cng_fld->id($table_id . source_fields::FLD_ID),
                    change::FLD_FIELD_ID_SQL_TYP
                );
            }
            $lst->add_link_field(
                source_fields::FLD_ID,
                source_fields::FLD_NAME,
                $this->get_source(),
                $obj->get_source()
            );
        }
        if ($lst->description_changed($this->description, $obj->description, $usr_tbl and $sc_par_lst->is_update())) {
            if ($do_log) {
                $lst->add_field(
                    sql::FLD_LOG_FIELD_PREFIX . fields::FLD_DESCRIPTION,
                    $sys->typ_lst->cng_fld->id($table_id . fields::FLD_DESCRIPTION),
                    change::FLD_FIELD_ID_SQL_TYP
                );
            }
            $lst->add_field(
                fields::FLD_DESCRIPTION,
                $this->description,
                sql_db::FLD_DESCRIPTION_SQL_TYP,
                $obj->description
            );
        }
        return $lst->merge($this->db_changed_sandbox_list($obj, $sc_par_lst));
    }


    /*
     * sql fields
     */

    /**
     * @return array with all fields names of this formula object
     */
    protected function all_fields(): array
    {
        return array_merge(
            ref_db::FLD_NAMES,
            ref_db::FLD_NAMES_USR,
            ref_db::FLD_NAMES_NUM_USR,
            array(user_db::FLD_ID));
    }


    /*
      * debug
      */

    /**
     * @return string with the unique id fields
     */
    function dsp_id(): string
    {
        $result = $this->name();
        if ($result <> '') {
            if ($this->id() > 0) {
                $result .= ' (' . $this->id() . ')';
            }
        } else {
            $result .= $this->id();
        }
        return $result;
    }

    /**
     * @return string with the unique name
     */
    function name(): string|null
    {
        $result = null;

        if ($this->phrase() != null) {
            $result .= 'ref of "' . $this->phrase()->name() . '"';
        } else {
            if ($this->phrase_id() != 0) {
                $result .= 'ref of phrase id ' . $this->phrase_id() . ' ';
            }
        }
        if ($this->has_type()) {
            $result .= ' to "' . $this->predicate_name() . '"';
        } else {
            if ($this->predicate_id != null) {
                if ($this->predicate_id > 0) {
                    $result .= 'to type id ' . $this->predicate_id() . ' ';
                }
            }
        }
        return $result;
    }

}