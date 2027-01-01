<?php

/*

    model/sandbox/sandbox_value.php - the superclass for handling user-specific link objects including the database saving
    -------------------------------

    This superclass should be used by the class word links, formula links and view link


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

include_once paths::MODEL_SANDBOX . 'sandbox_multi.php';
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
include_once paths::MODEL_FORMULA . 'formula_db.php';
include_once paths::MODEL_GROUP . 'group.php';
include_once paths::MODEL_GROUP . 'group_db.php';
include_once paths::MODEL_GROUP . 'group_id.php';
include_once paths::MODEL_GROUP . 'result_id.php';
include_once paths::MODEL_HELPER . 'db_object_seq_id.php';
include_once paths::MODEL_HELPER . 'db_object_multi.php';
include_once paths::MODEL_HELPER . 'type_object.php';
include_once paths::MODEL_LOG . 'change.php';
include_once paths::MODEL_LOG . 'change_action.php';
include_once paths::MODEL_LOG . 'change_field_list.php';
include_once paths::MODEL_LOG . 'change_link.php';
include_once paths::MODEL_LOG . 'change_value.php';
include_once paths::MODEL_PHRASE . 'phrase.php';
include_once paths::MODEL_PHRASE . 'phrase_list.php';
include_once paths::MODEL_REF . 'source.php';
include_once paths::MODEL_REF . 'source_db.php';
include_once paths::MODEL_RESULT . 'result.php';
include_once paths::MODEL_RESULT . 'result_db.php';
include_once paths::MODEL_WORD . 'triple_list.php';
include_once paths::MODEL_USER . 'user.php';
include_once paths::MODEL_USER . 'user_db.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::MODEL_VALUE . 'value_base.php';
//include_once paths::MODEL_VALUE . 'value.php';
include_once paths::MODEL_VALUE . 'value_db.php';
//include_once paths::MODEL_VALUE . 'value_time.php';
//include_once paths::MODEL_VALUE . 'value_text.php';
//include_once paths::MODEL_VALUE . 'value_geo.php';
//include_once paths::MODEL_VALUE . 'value_time_series.php';
include_once paths::MODEL_WORD . 'word_list.php';
include_once paths::SHARED_ENUM . 'change_actions.php';
include_once paths::SHARED_ENUM . 'change_fields.php';
include_once paths::SHARED_ENUM . 'messages.php';
include_once paths::SHARED_HELPER . 'TextIdObject.php';
include_once paths::SHARED_TYPES . 'api_type_list.php';
include_once paths::SHARED_TYPES . 'api_types.php';
include_once paths::SHARED . 'json_fields.php';
include_once paths::SHARED . 'library.php';
include_once paths::SHARED_CONST_FIELDS . 'fields.php';
include_once paths::SHARED_CONST_FIELDS . 'source_fields.php';
include_once paths::SHARED_CONST_FIELDS . 'formula_fields.php';
include_once paths::SHARED_CONST_FIELDS . 'value_fields.php';
include_once paths::SHARED_CONST_FIELDS . 'group_fields.php';

use Zukunft\ZukunftCom\main\php\cfg\db\sql;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_field_default;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_field_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par_field_list;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type_list;
use Zukunft\ZukunftCom\main\php\cfg\export\export_type_list;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_db;
use Zukunft\ZukunftCom\main\php\cfg\group\group;
use Zukunft\ZukunftCom\main\php\cfg\group\group_db;
use Zukunft\ZukunftCom\main\php\cfg\group\group_id;
use Zukunft\ZukunftCom\main\php\cfg\group\result_id;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_object_multi;
use Zukunft\ZukunftCom\main\php\cfg\helper\type_object;
use Zukunft\ZukunftCom\main\php\cfg\log\change;
use Zukunft\ZukunftCom\main\php\cfg\log\change_action;
use Zukunft\ZukunftCom\main\php\cfg\log\change_link;
use Zukunft\ZukunftCom\main\php\cfg\log\change_value;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\cfg\ref\source;
use Zukunft\ZukunftCom\main\php\cfg\result\result;
use Zukunft\ZukunftCom\main\php\cfg\result\result_db;
use Zukunft\ZukunftCom\main\php\cfg\ref\source_db;
use Zukunft\ZukunftCom\main\php\cfg\user\user_db;
use Zukunft\ZukunftCom\main\php\cfg\value\value_db;
use Zukunft\ZukunftCom\main\php\cfg\value\value_geo;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\cfg\value\value_text;
use Zukunft\ZukunftCom\main\php\cfg\value\value_time;
use Zukunft\ZukunftCom\main\php\cfg\value\value_time_series;
use Zukunft\ZukunftCom\main\php\cfg\word\triple_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\word\word_list;
use Zukunft\ZukunftCom\main\php\shared\enum\change_actions;
use Zukunft\ZukunftCom\main\php\shared\enum\change_fields;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\helper\TextIdObject;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\library;
use DateTime;
use DateTimeInterface;
use Exception;
use Zukunft\ZukunftCom\main\php\shared\types\api_type_list;
use Zukunft\ZukunftCom\main\php\shared\types\api_types;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\source_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\formula_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\value_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\group_fields;

class sandbox_value extends sandbox_multi
{

    // the table name extension for public unprotected values related up to four prime phrase
    const string TBL_EXT_STD = '_standard';
    const string TBL_COMMENT_STD = 'for public unprotected ';
    const string TBL_COMMENT_STD_PRIME_CONT = 's related up to four prime phrase that have never changed the owner, does not have a description and are rarely updated';
    const string TBL_COMMENT_STD_MAIN_CONT = 's related up to eight prime phrase that have never changed the owner, does not have a description and are rarely updated';
    const string TBL_COMMENT_STD_CONT = 's that have never changed the owner, does not have a description and are rarely updated';
    const string TBL_COMMENT = 'for ';
    const string TBL_COMMENT_CONT = 's related to up to 16 phrases';
    const string TBL_COMMENT_USER = 'for user-specific changes of ';
    const string TBL_COMMENT_PRIME = 'for the most often requested ';
    const string TBL_COMMENT_PRIME_CONT = 's related up to four prime phrase';
    const string TBL_COMMENT_PRIME_USER = 'to store the user-specific changes for the most often requested ';
    const string TBL_COMMENT_PRIME_USER_CONT = 's related up to four prime phrase';
    const string TBL_COMMENT_MAIN = 'to cache the formula second most often requested ';
    const string TBL_COMMENT_MAIN_CONT = 's related up to eight prime phrase';
    const string TBL_COMMENT_MAIN_USER = 'to store the user-specific changes to cache the formula second most often requested ';
    const string TBL_COMMENT_MAIN_USER_CONT = 's related up to eight prime phrase';
    const string TBL_COMMENT_BIG_CONT = 's related to more than 16 phrases';
    const string TBL_COMMENT_BIG_USER = 'to store the user-specific changes of ';
    const string TBL_COMMENT_BIG_USER_CONT = 's related to more than 16 phrases';
    // TODO Prio 3 review the time series comments
    const string TBL_COMMENT_TS = 'for the common parameters for a list of numbers that differ only by the timestamp';
    const string TYPE_NUMBER = 'numeric';
    const string TYPE_TEXT = 'text';
    const string TYPE_TIME = 'time';
    const string TYPE_GEO = 'geo';
    const string TYPE_TIME_SERIES = 'time_series';
    const string FLD_USER_SOURCE_COM = 'one user can add different values from different sources, that have the same group, but a different value, so the source should be included in the unique key';

    // the database field names used for all value tables e.g. also for results
    const string FLD_ID_PREFIX = 'phrase_id_';


    // field lists for the table creation
    // the group is not a foreign key, because if the name is not changed by the user an entry in the group table is not needed
    const array FLD_KEY = array(
        [group_fields::FLD_ID, sql_field_type::KEY_512, sql_field_default::NOT_NULL, '', '', 'the 512-bit prime index to find the -=class=-'],
    );
    const array FLD_KEY_USER = array(
        [group_fields::FLD_ID, sql_field_type::KEY_PART_512, sql_field_default::NOT_NULL, '', '', 'the 512-bit prime index to find the user -=class=-'],
    );
    // TODO Prio 2 use not null for all keys if a separate table for each number of phrase is implemented
    // TODO Prio 2 FLD_KEY_PRIME and FLD_KEY_PRIME_USER are not the same only if just one phrase is the key
    const array FLD_KEY_PRIME = array(
        [sandbox_value::FLD_ID_PREFIX . '1', sql_field_type::KEY_PART_INT_SMALL, sql_field_default::NOT_NULL, sql::INDEX, '', 'phrase id that is part of the prime key for a'],
        [sandbox_value::FLD_ID_PREFIX . '2', sql_field_type::KEY_PART_INT_SMALL, sql_field_default::ZERO, sql::INDEX, '', 'phrase id that is part of the prime key for a'],
        [sandbox_value::FLD_ID_PREFIX . '3', sql_field_type::KEY_PART_INT_SMALL, sql_field_default::ZERO, sql::INDEX, '', 'phrase id that is part of the prime key for a'],
        [sandbox_value::FLD_ID_PREFIX . '4', sql_field_type::KEY_PART_INT_SMALL, sql_field_default::ZERO, sql::INDEX, '', 'phrase id that is part of the prime key for a'],
    );
    const array FLD_KEY_PRIME_USER = array(
        [sandbox_value::FLD_ID_PREFIX . '1', sql_field_type::KEY_PART_INT_SMALL, sql_field_default::NOT_NULL, sql::INDEX, '', 'phrase id that is with the user id part of the prime key for a'],
        [sandbox_value::FLD_ID_PREFIX . '2', sql_field_type::KEY_PART_INT_SMALL, sql_field_default::ZERO, sql::INDEX, '', 'phrase id that is with the user id part of the prime key for a'],
        [sandbox_value::FLD_ID_PREFIX . '3', sql_field_type::KEY_PART_INT_SMALL, sql_field_default::ZERO, sql::INDEX, '', 'phrase id that is with the user id part of the prime key for a'],
        [sandbox_value::FLD_ID_PREFIX . '4', sql_field_type::KEY_PART_INT_SMALL, sql_field_default::ZERO, sql::INDEX, '', 'phrase id that is with the user id part of the prime key for a'],
    );
    const array FLD_KEY_BIG = array(
        [group_fields::FLD_ID, sql_field_type::KEY_TEXT, sql_field_default::NOT_NULL, '', '', 'the variable text index to find -=class=-'],
    );
    const array FLD_KEY_BIG_USER = array(
        [group_fields::FLD_ID, sql_field_type::KEY_PART_TEXT, sql_field_default::NOT_NULL, '', '', 'the text index for more than 16 phrases to find the -=class=-'],
    );
    const array FLD_ALL_VALUE = array(
        [self::FLD_VALUE, sql_field_type::NUMERIC_FLOAT, sql_field_default::NOT_NULL, '', '', 'the numeric value given by the user'],
    );
    const array FLD_ALL_VALUE_NUM = array(
        [self::FLD_VALUE, sql_field_type::NUMERIC_FLOAT, sql_field_default::NOT_NULL, '', '', 'the numeric value given by the user'],
    );
    const array FLD_ALL_VALUE_USER = array(
        [self::FLD_VALUE, sql_field_type::NUMERIC_FLOAT, sql_field_default::NULL, '', '', 'the user-specific numeric value change'],
    );
    const array FLD_ALL_VALUE_NUM_USER = array(
        [self::FLD_VALUE, sql_field_type::NUMERIC_FLOAT, sql_field_default::NULL, '', '', 'the user-specific numeric value change'],
    );
    const array FLD_ALL_VALUE_TEXT = array(
        [value_fields::FLD_VALUE_TEXT, sql_field_type::TEXT, sql_field_default::NOT_NULL, '', '', 'the text value given by the user'],
    );
    const array FLD_ALL_VALUE_TIME = array(
        [value_fields::FLD_VALUE_TIME, sql_field_type::TIME, sql_field_default::NOT_NULL, '', '', 'the timestamp given by the user'],
    );
    const array FLD_ALL_VALUE_GEO = array(
        [value_fields::FLD_VALUE_GEO, sql_field_type::GEO, sql_field_default::NOT_NULL, '', '', 'the geolocation given by the user'],
    );
    const array FLD_ALL_VALUE_TEXT_USER = array(
        [value_fields::FLD_VALUE_TEXT, sql_field_type::TEXT, sql_field_default::NULL, '', '', 'the user-specific text value change'],
    );
    const array FLD_ALL_VALUE_TIME_USER = array(
        [value_fields::FLD_VALUE_TIME, sql_field_type::TIME, sql_field_default::NULL, '', '', 'the user-specific timestamp change'],
    );
    const array FLD_ALL_VALUE_GEO_USER = array(
        [value_fields::FLD_VALUE_GEO, sql_field_type::GEO, sql_field_default::NULL, '', '', 'the user-specific geolocation change'],
    );
    const array FLD_ALL_SOURCE = array(
        [source_fields::FLD_ID, sql_field_type::INT, sql_field_default::NULL, sql::INDEX, source::class, 'the source of the value as given by the user'],
    );
    // TODO Prio 2 use this for the user tables
    const array FLD_USER_SOURCE = array(
        [source_fields::FLD_ID, sql_field_type::KEY_PART_INT, sql_field_default::NULL, sql::INDEX, source::class, self::FLD_USER_SOURCE_COM],
    );
    const array FLD_ALL_CHANGED = array(
        [fields::FLD_LAST_UPDATE, sql_field_type::TIME, sql_field_default::NULL, '', '', 'timestamp of the last update used also to trigger updates of depending values for fast recalculation for fast recalculation'],
    );
    // dummy list which is always overwritten by either the value or result object
    const array FLD_ALL_TIME_SERIES = array();
    const array FLD_ALL_TIME_SERIES_USER = array();
    const array FLD_ALL_SOURCE_GROUP = array();
    const array FLD_ALL_SOURCE_GROUP_PRIME = array();
    const array FLD_ALL_SOURCE_GROUP_BIG = array();
    const array FLD_ALL_OWNER = array(
        [user_db::FLD_ID, sql_field_type::INT, sql_field_default::NULL, sql::INDEX, user::class, 'the owner / creator of the -=class=-'],
    );
    const array FLD_ALL_CHANGER = array(
        [user_db::FLD_ID, sql_field_type::KEY_PART_INT, sql_field_default::NOT_NULL, sql::INDEX, user::class, 'the changer of the -=class=-'],
    );
    // database fields that should only be taken from the user sandbox table
    const array FLD_NAMES_USR_ONLY = array(
        sandbox::FLD_CHANGE_USER
    );


    /*
     * object vars
     */

    // database fields only used for the value object
    // phrases (word or triple) group object for this value
    public group $grp;

    // the time of the database last update of any field
    // that may influence the calculated results
    // also used to detect if a check of the database is needed
    // if no relevant var of this object has been changed
    // since to last db load or db save
    // calling the save function does not need to check
    private ?DateTime $last_update = null;


    /*
     * construct and map
     */

    /**
     * all value user-specific, that's why the user is always set
     */
    function __construct(user $usr)
    {
        $this->grp = new group($usr);
        parent::__construct($usr);
        $this->reset();
    }

    function reset(bool $keep_user = false): void
    {
        parent::reset($keep_user);
        $this->set_grp(new group($this->get_user()));
        $this->set_value(null);
        $this->set_last_update(null);
    }

    /**
     * clone this object and all linked objects
     * @return $this a complete clone including a clone of all child objects
     */
    function clone_all(): TextIdObject
    {
        $clone = parent::clone_all();
        $clone->grp = clone $clone->grp;
        return clone $clone;
    }

    /**
     * map the database fields to the object fields
     * to be extended by the child functions
     *
     * @param array|null $db_row with the data directly from the database
     * @param string $ext the table type e.g. to indicate if the id is int
     * @param string $id_fld the name of the id field as set in the child class
     * @param bool $one_id_fld false if the unique database id is based on more than one field and due to that the database id should not be used for the object id
     * @return bool true if the user sandbox object is loaded and valid
     */
    /**
     * set the phrase group of a value or result from a database row
     *
     * a row of the group keyed tables carries the text group key, which encodes the phrase
     * ids, whereas a row of a prime or main table carries one column per phrase id, so there
     * the group is built from those columns; a row of a union of both kinds shows an empty
     * key for the prime and main rows, which is why the key decides and not the table
     *
     * @param array $db_row the database row
     * @param user_message $msg to report a key that cannot be decoded
     * @param string $id_fld the name of the text group key field
     * @param array $phr_id_flds the names of the phrase id fields of the prime and main tables
     * @param bool $with_names false if the caller loads the phrase names of many rows with one query
     * @return bool true if the row carries the text group key
     */
    function set_grp_by_row(
        array        $db_row,
        user_message $msg,
        string       $id_fld,
        array        $phr_id_flds,
        bool         $with_names = true
    ): bool
    {
        $key = $db_row[$id_fld] ?? null;
        $has_key = ($key !== null and $key !== '' and $key !== 'null');
        $grp = new group($this->get_user());
        if ($has_key) {
            if ($with_names) {
                $grp->set_phrase_list_by_id($key, $msg);
            }
            $grp->set_id($key);
        } else {
            $phr_lst = new phrase_list($this->get_user());
            foreach ($phr_id_flds as $fld_name) {
                $id = $db_row[$fld_name] ?? 0;
                if ($id != 0) {
                    $phr_lst->add(new phrase($this->get_user(), $id));
                }
            }
            $grp->set_id(new group_id()->get_id($phr_lst));
            $grp->set_phrase_list($phr_lst);
        }
        $this->set_grp($grp);
        return $has_key;
    }

    function row_mapper_multi(?array $db_row, user_message $msg, string $ext, string $id_fld = '', bool $one_id_fld = true): bool
    {
        $this->set_last_update(null);
        return parent::row_mapper_multi($db_row, $msg, $ext, $id_fld, $one_id_fld);
    }

    /**
     * map a value api json to this model value object
     * @param array $api_json the api array with the values that should be mapped
     * @param user_message $msg if the mapping is incomplete the human-readable message what happened and how to solve it
     * @return bool true if the mapping has been completed successfully
     */
    function api_mapper(array $api_json, user_message $msg): bool
    {
        if (array_key_exists(json_fields::LAST_UPDATE, $api_json)) {
            $val = $api_json[json_fields::LAST_UPDATE];
            if ($val instanceof DateTime or $val === null) {
                $this->set_last_update($val);
            } elseif (is_string($val) and $val !== '') {
                try {
                    $this->set_last_update(new DateTime($val));
                } catch (\Throwable) {
                    $msg->add(msg_id::IMPORT_VALUE_NOT_DATETIME, [
                        msg_id::VAR_VALUE => $val,
                        msg_id::VAR_GROUP => $this->grp()->dsp_id()
                    ]);
                }
            } else {
                $msg->add(msg_id::IMPORT_VALUE_NOT_DATETIME, [
                    msg_id::VAR_VALUE => is_scalar($val) ? (string)$val : gettype($val),
                    msg_id::VAR_GROUP => $this->grp()->dsp_id()
                ]);
            }
        }
        return parent::api_mapper($api_json, $msg);
    }


    /*
     * set and get
     */

    function set_grp(?group $grp): void
    {
        if ($grp != null) {
            $this->grp = $grp;
            $this->id = $grp->id();
        }
    }

    /**
     * set the unique database id and the group id of a value or result
     * e.g. so that the standard row can be loaded by the id into a fresh object
     * @param int|string $id used in the row mapper and to set a dummy database id for unit tests
     */
    function set_id(int|string $id): void
    {
        $this->id = $id;
        $this->grp()->set_id($id);
    }

    function grp(): group
    {
        return $this->grp;
    }

    function grp_id(): int|string
    {
        return $this->grp()->id();
    }

    /**
     * @return phrase_list the phrase list of the value
     */
    function phrase_list(): phrase_list
    {
        return $this->grp()->phrase_list();
    }

    /**
     * @return array with the ids of the phrases
     */
    function ids(): array
    {
        return $this->phrase_list()->ids();
    }

    /**
     * remember the description of the value in the related phrase group object
     * TODO Prio 2 check if the null value should be used to avoid overwriting the db value
     * @param string $txt the description of the value or null if
     */
    function set_description(string $txt): void
    {
        $this->grp()->set_description($txt);
    }

    /**
     * @return string|null the description of the value, which is the description of the phrase group
     */
    function get_description(): ?string
    {
        return $this->grp()->get_description();
    }

    /**
     * interface function to set either the numeric, time, text or geolocation value
     *
     * @param float|DateTime|string|null $val the number, time, text or point that should be set
     * @return void
     */
    function set_value(float|DateTime|string|null $val): void
    {
        log_missing_overwrite_warning('set_value', $this::class);
    }

    /**
     * interface function to get the numeric, time, text or geolocation value
     * @return float|DateTime|string|null the geolocation string
     */
    function get_value(): float|DateTime|string|null
    {
        log_missing_overwrite('get_value', $this::class);
        return null;
    }


    function is_id_set(): bool
    {
        return $this->grp()->is_id_set();
    }

    /**
     * add a list of phrase names to the value object
     * that should be converted to a group id once all words and triples are added to the database
     *
     * @param phrase_list $phr_lst a phrase list with the word a triple names but that might not yet have a database id
     * @return void
     */
    function set_phrase_lst(phrase_list $phr_lst): void
    {
        $this->grp()->set_phrase_list($phr_lst);
    }

    /**
     * set the numeric value of the user sandbox object
     *
     * @param float|null $number the numeric value that should be saved in the database
     * @return void
     */
    function set_number(?float $number): void
    {
        $this->set_value($number);
    }

    /**
     * @return float|string|null the numeric value
     */
    function number(): float|string|null
    {
        return $this->get_value();
    }

    /**
     * the impact of a value is the highest impact of the phrases it is assigned to
     * @return float the system calculated impact used to sort the values by relevance
     */
    function impact(): float
    {
        return $this->grp()->phrase_list()->max_impact();
    }

    /**
     * to be overwritten by the child object
     * @return source|null the source of the value
     */
    function get_source(): source|null
    {
        return null;
    }


    /**
     * set the timestamp of the last update of this value
     *
     * @param DateTime|null $last_update the timestamp when this value has been updated eiter by the user or a calculation job
     * @return void
     */
    function set_last_update(?DateTime $last_update): void
    {
        $this->last_update = $last_update;
    }

    /**
     * @return DateTime|null the timestamp when the user has last updated the value
     */
    function last_update(): ?DateTime
    {
        return $this->last_update;
    }

    function table_type(): sql_type
    {
        if ($this::class == value::class) {
            return $this->grp()->table_type();
        } else {
            if ($this->is_main()) {
                return sql_type::MAIN;
            } else {
                return $this->grp()->table_type();
            }
        }
    }

    function value_type(): sql_type
    {
        // set the value type based table selection
        if ($this::class == value::class) {
            return sql_type::NUMERIC;
        } elseif ($this::class == value_time::class) {
            return sql_type::TIME;
        } elseif ($this::class == value_text::class) {
            return sql_type::TEXT;
        } elseif ($this::class == value_geo::class) {
            return sql_type::GEO;
        } else {
            return sql_type::NUMERIC;
        }
    }

    function is_numeric(): bool
    {
        if ($this::class == value::class) {
            return true;
        } else {
            return false;
        }
    }

    function is_time_value(): bool
    {
        if ($this::class == value_time::class) {
            return true;
        } else {
            return false;
        }
    }

    function is_text_value(): bool
    {
        if ($this::class == value_text::class) {
            return true;
        } else {
            return false;
        }
    }

    function is_geo_value(): bool
    {
        if ($this::class == value_geo::class) {
            return true;
        } else {
            return false;
        }
    }

    function table_extension(): string
    {
        if ($this::class == value::class) {
            return $this->grp()->table_extension();
        } else {
            if ($this->is_main()) {
                $grp_id = new group_id();
                return group_id::TBL_EXT_PHRASE_ID . $grp_id->count($this->grp_key_id());
            } else {
                return $this->grp()->table_extension();
            }
        }
    }

    /**
     * always returns zero, but overwritten by the result object
     * @return int the formula id of the result
     */
    function formula_id(): int
    {
        return 0;
    }


    /*
     * forward group get
     */

    function is_prime(): bool
    {
        if ($this->is_value_class($this::class)) {
            return $this->grp()->is_prime();
        } else {
            $grp_id = new group_id();
            $nbr_of_ids = $grp_id->count($this->grp_key_id());
            if ($nbr_of_ids <= result_id::PRIME_PHRASES_STD) {
                return true;
            } else {
                return false;
            }
        }
    }

    function is_main(): bool
    {
        if ($this->is_value_class($this::class)) {
            return false;
        } else {
            $grp_id = new group_id();
            $nbr_of_ids = $grp_id->count($this->grp_key_id());
            if ($nbr_of_ids > result_id::PRIME_PHRASES_STD
                and $nbr_of_ids <= group_id::MAIN_PHRASES_STD) {
                return true;
            } else {
                return false;
            }
        }
    }

    /**
     * @return bool true if the class is one of the value classes and not a result class
     */
    private function is_value_class(string $class): bool
    {
        if ($class == value::class
            or $class == value_time::class
            or $class == value_text::class
            or $class == value_geo::class
            or $class == value_time_series::class) {
            return true;
        } else {
            return false;
        }

    }

    function is_big(): bool
    {
        return $this->grp()->is_big();
    }

    function is_text(): bool
    {
        if ($this::class == value_text::class) {
            return true;
        } else {
            return false;
        }
    }

    function is_time(): bool
    {
        if ($this::class == value_time::class) {
            return true;
        } else {
            return false;
        }
    }

    function is_geo(): bool
    {
        if ($this::class == value_geo::class) {
            return true;
        } else {
            return false;
        }
    }

    function id_lst(): array
    {
        return $this->grp()->id_lst();
    }


    /*
     * sql create
     */

    /**
     * the sql statements to create all tables used to store values in the database
     *
     * @param sql_creator $sc with the target db_type set
     * @return string the sql statement to create the table
     */
    function sql_table(sql_creator $sc): string
    {
        return $this->sql_table_creator($sc, 0);
    }

    /**
     * the sql statements to create all indices for the tables used to store values in the database
     *
     * @param sql_creator $sc with the target db_type set
     * @return string the sql statement to create the indices of the value tables
     */
    function sql_index(sql_creator $sc): string
    {
        return $this->sql_table_creator($sc, 1);
    }

    /**
     * the sql statements to create all foreign keys for the tables
     *
     * @param sql_creator $sc with the target db_type set
     * @return string the sql statement to create the foreign keys of a value table
     */
    function sql_foreign_key(sql_creator $sc): string
    {
        return $this->sql_table_creator($sc, 2);
    }

    /**
     * the sql statements to create either all tables ($pos = 0), the indices ($pos = 1) or the foreign keys ($pos = 2)
     * used to store values in the database
     *
     * @param sql_creator $sc with the target db_type set
     * @return string the sql statement to create the table
     */
    private function sql_table_creator(sql_creator $sc, int $pos): string
    {

        $sql_array = $this->sql_one_type(
            $sc,
            self::FLD_ALL_VALUE_NUM,
            self::FLD_ALL_VALUE_NUM_USER,
            '', $this::TYPE_NUMBER
        );
        $sql = $sql_array[$pos];
        $sql_array = $this->sql_one_type(
            $sc,
            self::FLD_ALL_VALUE_TEXT,
            self::FLD_ALL_VALUE_TEXT_USER,
            '_' . $this::TYPE_TEXT, $this::TYPE_TEXT
        );
        $sql .= $sql_array[$pos];
        $sql_array = $this->sql_one_type(
            $sc,
            self::FLD_ALL_VALUE_TIME,
            self::FLD_ALL_VALUE_TIME_USER,
            '_' . $this::TYPE_TIME, $this::TYPE_TIME
        );
        $sql .= $sql_array[$pos];
        $sql_array = $this->sql_one_type(
            $sc,
            self::FLD_ALL_VALUE_GEO,
            self::FLD_ALL_VALUE_GEO_USER,
            '_' . $this::TYPE_GEO, $this::TYPE_GEO
        );
        $sql .= $sql_array[$pos];
        $sql_array = $this->sql_one_type(
            $sc,
            $this::FLD_ALL_TIME_SERIES,
            $this::FLD_ALL_TIME_SERIES_USER,
            '_' . $this::TYPE_TIME_SERIES, $this::TYPE_TIME_SERIES,
            self::TBL_COMMENT_TS
        );
        $sql .= $sql_array[$pos];
        return $sql;
    }

    /**
     * create the sql statements for a set (standard, prime and big) tables
     * for one field type e.g. numeric value, text values
     * TODO Prio 2 move the table types to an const array
     *
     * @param sql_creator $sc
     * @param array $fld_par the parameters for the value field e.g. for a numeric field, text, time or geo
     * @param array $fld_par_usr the user-specific parameters for the value field
     * @param string $ext_type the additional table extension for the field type
     * @param string $type_name the name of the value type
     * @param string $comment_overwrite
     * @return array the sql statements to create the tables, indices and foreign keys
     */
    protected function sql_one_type(
        sql_creator $sc,
        array       $fld_par,
        array       $fld_par_usr,
        string      $ext_type = '',
        string      $type_name = '',
        string      $comment_overwrite = ''): array
    {
        $lib = new library();
        $type_class_name = $type_name . ' ' . $lib->class_to_name($this::class);

        $sql = $sc->sql_separator();
        $sql_index = $sc->sql_separator();
        $sql_foreign = $sc->sql_separator();

        if ($type_name != $this::TYPE_TIME_SERIES) {
            // standard prime: for values or results without user-specific changes and for up to four prime phrases
            $sc->set_class($this::class, new sql_type_list(), $ext_type . self::TBL_EXT_STD . sql_type::PRIME->extension());
            $fields = array_merge($this::FLD_KEY_PRIME, $fld_par, $this::FLD_ALL_SOURCE);
            $tbl_comment = $this::TBL_COMMENT_STD . $type_class_name . $this::TBL_COMMENT_STD_PRIME_CONT;
            $sql .= $sc->table_create($fields, $type_class_name, $tbl_comment, $this::class);
            $sql_index .= $sc->index_create($fields, true);
            $sql_foreign .= $sc->foreign_key_create($fields);

            // standard main: for results without user-specific changes and for up to e prime phrases
            if ($this::class == result::class) {
                $sc->set_class($this::class, new sql_type_list(), $ext_type . self::TBL_EXT_STD . sql_type::MAIN->extension());
                $fields = array_merge(result_db::FLD_KEY_MAIN_STD, $fld_par, $this::FLD_ALL_SOURCE);
                $tbl_comment = $this::TBL_COMMENT_STD . $type_class_name . $this::TBL_COMMENT_STD_MAIN_CONT;
                $sql .= $sc->table_create($fields, $type_class_name, $tbl_comment, $this::class);
                $sql_index .= $sc->index_create($fields, true);
                $sql_foreign .= $sc->foreign_key_create($fields);
            }

            // standard: for values or results without user-specific changes and for up to 16 phrases
            $sc->set_class($this::class, new sql_type_list(), $ext_type . self::TBL_EXT_STD);
            $fields = array_merge(self::FLD_KEY, $fld_par, $this::FLD_ALL_SOURCE);
            $tbl_comment = $this::TBL_COMMENT_STD . $type_class_name . $this::TBL_COMMENT_STD_CONT;
            if ($comment_overwrite != '') {
                $tbl_comment = $comment_overwrite;
            }
            $sql .= $sc->table_create($fields, $type_class_name, $tbl_comment, $this::class);
            $sql_index .= $sc->index_create($fields);
            $sql_foreign .= $sc->foreign_key_create($fields);
            $sql .= $sc->sql_separator();
        }

        $std_fields = array_merge(
            $fld_par,
            $this::FLD_ALL_SOURCE,
            $this::FLD_ALL_CHANGED,
            $this::FLD_ALL_OWNER,
            sandbox::FLD_LST_ALL);
        if ($this::class == result::class) {
            // not in the pure key value tables, whose results are never saved by a job (result::save_outdated)
            $std_fields = array_merge($std_fields, result_db::FLD_ALL_OUTDATED);
            $std_usr_fields = array_merge(
                $this::FLD_ALL_CHANGER,
                $fld_par_usr,
                $this::FLD_ALL_SOURCE,
                $this::FLD_ALL_CHANGED,
                sandbox::FLD_LST_ALL,
                result_db::FLD_ALL_OUTDATED);
        } else {
            $std_usr_fields = array_merge(
                $this::FLD_ALL_CHANGER,
                $fld_par_usr,
                $this::FLD_USER_SOURCE,
                $this::FLD_ALL_CHANGED,
                sandbox::FLD_LST_ALL);
        }
        $fields = array_merge(self::FLD_KEY, $this::FLD_ALL_SOURCE_GROUP, $std_fields);

        // most: for values or results based on up to 16 phrases
        $sc->set_class($this::class, new sql_type_list(), $ext_type);
        $tbl_comment = $this::TBL_COMMENT . $type_class_name . $this::TBL_COMMENT_CONT;
        if ($comment_overwrite != '') {
            $tbl_comment = $comment_overwrite;
        }
        $sql .= $sc->table_create($fields, $type_class_name, $tbl_comment, $this::class);
        $sql_index .= $sc->index_create($fields);
        $sql_foreign .= $sc->foreign_key_create($fields);
        $fields = array_merge(self::FLD_KEY_USER, $this::FLD_ALL_SOURCE_GROUP, $std_usr_fields);
        // most user: for user changes in values based on up to 16 phrases
        $sc->set_class($this::class, new sql_type_list([sql_type::USER]), $ext_type);
        $tbl_comment = $this::TBL_COMMENT_USER . $type_class_name . $this::TBL_COMMENT_CONT;
        if ($comment_overwrite != '') {
            $tbl_comment = $comment_overwrite;
        }
        $sql .= $sc->table_create($fields, $type_class_name, $tbl_comment, $this::class);
        $sql_index .= $sc->index_create($fields);
        $sql_foreign .= $sc->foreign_key_create($fields);

        // most: for values or results based on up to four prime phrases
        $sql .= $sc->sql_separator();
        $fields = array_merge(self::FLD_KEY_PRIME, $this::FLD_ALL_SOURCE_GROUP_PRIME, $std_fields);
        $sc->set_class($this::class, new sql_type_list(), $ext_type . sql_type::PRIME->extension());
        $tbl_comment = $this::TBL_COMMENT_PRIME . $type_class_name . $this::TBL_COMMENT_PRIME_CONT;
        if ($comment_overwrite != '') {
            $tbl_comment = $comment_overwrite;
        }
        $sql .= $sc->table_create($fields, $type_class_name, $tbl_comment, $this::class);
        $sql_index .= $sc->index_create($fields, true);
        $sql_foreign .= $sc->foreign_key_create($fields);
        $fields = array_merge(self::FLD_KEY_PRIME_USER, $this::FLD_ALL_SOURCE_GROUP_PRIME, $std_usr_fields);
        // most user: for user changes in values based on up to four prime phrases
        $sc->set_class($this::class, new sql_type_list([sql_type::USER]), $ext_type . sql_type::PRIME->extension());
        $tbl_comment = $this::TBL_COMMENT_PRIME_USER . $type_class_name . $this::TBL_COMMENT_PRIME_USER_CONT;
        if ($comment_overwrite != '') {
            $tbl_comment = $comment_overwrite;
        }
        $sql .= $sc->table_create($fields, $type_class_name, $tbl_comment, $this::class);
        $sql_index .= $sc->index_create($fields, true);
        $sql_foreign .= $sc->foreign_key_create($fields);

        // main: for results based on up to eight prime phrases
        if ($this::class == result::class and $type_name != $this::TYPE_TIME_SERIES) {
            $sql .= $sc->sql_separator();
            $fields = array_merge(result_db::FLD_KEY_MAIN, $this::FLD_ALL_SOURCE_GROUP_PRIME, $std_fields);
            $sc->set_class($this::class, new sql_type_list(), $ext_type . sql_type::MAIN->extension());
            $tbl_comment = $this::TBL_COMMENT_MAIN . $type_class_name . $this::TBL_COMMENT_MAIN_CONT;
            if ($comment_overwrite != '') {
                $tbl_comment = $comment_overwrite;
            }
            $sql .= $sc->table_create($fields, $type_class_name, $tbl_comment, $this::class);
            $sql_index .= $sc->index_create($fields, true);
            $sql_foreign .= $sc->foreign_key_create($fields);
            $fields = array_merge(result_db::FLD_KEY_MAIN_USER, $this::FLD_ALL_SOURCE_GROUP_PRIME, $std_usr_fields);
            // most user: for user changes in values based on up to four prime phrases
            $sc->set_class($this::class, new sql_type_list([sql_type::USER]), $ext_type . sql_type::MAIN->extension());
            $tbl_comment = $this::TBL_COMMENT_MAIN_USER . $type_class_name . $this::TBL_COMMENT_MAIN_USER_CONT;
            if ($comment_overwrite != '') {
                $tbl_comment = $comment_overwrite;
            }
            $sql .= $sc->table_create($fields, $type_class_name, $tbl_comment, $this::class);
            $sql_index .= $sc->index_create($fields, true);
            $sql_foreign .= $sc->foreign_key_create($fields);
        }

        // big: for values based on more than 16 phrases
        $sql .= $sc->sql_separator();
        $fields = array_merge(self::FLD_KEY_BIG, $this::FLD_ALL_SOURCE_GROUP_BIG, $std_fields);
        $sc->set_class($this::class, new sql_type_list(), $ext_type . sql_type::BIG->extension());
        $tbl_comment = $this::TBL_COMMENT . $type_class_name . $this::TBL_COMMENT_BIG_CONT;
        if ($comment_overwrite != '') {
            $tbl_comment = $comment_overwrite;
        }
        $sql .= $sc->table_create($fields, $type_class_name, $tbl_comment, $this::class);
        $sql_index .= $sc->index_create($fields);
        $sql_foreign .= $sc->foreign_key_create($fields);
        $fields = array_merge(self::FLD_KEY_BIG_USER, $this::FLD_ALL_SOURCE_GROUP_BIG, $std_usr_fields);
        // most user: for user changes in values based on more than 16 phrases
        $sc->set_class($this::class, new sql_type_list([sql_type::USER]), $ext_type . sql_type::BIG->extension());
        $tbl_comment = $this::TBL_COMMENT_BIG_USER . $type_class_name . $this::TBL_COMMENT_BIG_USER_CONT;
        if ($comment_overwrite != '') {
            $tbl_comment = $comment_overwrite;
        }
        $sql .= $sc->table_create($fields, $type_class_name, $tbl_comment, $this::class);
        $sql_index .= $sc->index_create($fields);
        $sql_foreign .= $sc->foreign_key_create($fields);

        return [$sql, $sql_index, $sql_foreign];
    }


    /*
     * load
     */

    /**
     * create an SQL statement to retrieve a value or result by id from the database
     *
     * @param sql_creator $sc with the target db_type set
     * @param int|string $id the id of the value
     * @param ?sql_type $typ if known the value data type to preselect the table
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_by_id(
        sql_creator $sc,
        int|string  $id,
        ?sql_type   $typ = null
    ): sql_par
    {
        $this->grp()->set_id($id);
        return $this->load_sql_by_grp_id($sc, 'id');
    }

    /**
     * create an SQL statement to retrieve a value by phrase group from the database
     *
     * @param sql_creator $sc with the target db_type set
     * @param group $grp the id of the phrase group
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_by_grp(sql_creator $sc, group $grp): sql_par
    {
        $this->set_grp($grp);
        return $this->load_sql_by_grp_id($sc, 'grp');
    }

    /**
     * create an SQL statement to retrieve the user changes of the current value or result
     *
     * @param sql_creator $sc with the target db_type set
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation e.g. standard
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_user_changes(
        sql_creator   $sc,
        sql_type_list $sc_par_lst = new sql_type_list()
    ): sql_par
    {
        $sc_par_lst->add(sql_type::USER);
        $sc_par_lst->add($this->table_type());
        $sc_par_lst->add($this->value_type());
        $sc->set_class($this::class, $sc_par_lst);
        // overwrite the standard id field name (value_id or result_id) with the main database id field for results "group_id"
        $sc->set_id_field($this->id_field($sc_par_lst));

        // remove user parameter before the query name creation because by_usr_cfg id enough
        $qp = new sql_par($this::class, $sc_par_lst->remove(sql_type::USER), '', $this->table_extension());
        $qp->name .= sql::NAME_EXT_USER_CONFIG;
        $sc->set_name($qp->name);
        $sc->set_usr($this->get_user()->id);
        $sc->set_fields($this->all_sandbox_fields());

        // get and set the prime db key list for this sandbox object
        $fvt_lst_id = $this->id_fvt_lst($sc_par_lst);
        $sc->add_where_fvt($fvt_lst_id);

        $qp->sql = $sc->sql();
        $qp->par = $sc->get_par();
        return $qp;
    }

    /**
     * create an SQL statement to get all the users that have changed this value
     * TODO Prio 3 overwrites the sandbox function
     *
     * @param sql_creator $sc with the target db_type set
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_changer(sql_creator $sc): sql_par
    {
        $ext = 'changer';
        if ($this->owner_id() > 0) {
            $ext .= sql::NAME_SEP . sql::NAME_EXT_EX_OWNER;
        }
        $sc_par_lst = [sql_type::COMPLETE, sql_type::USER];
        $sc_par_lst[] = $this->table_type();
        $sc_par_lst[] = $this->value_type();
        $qp = new sql_par($this::class, new sql_type_list($sc_par_lst), $ext);
        $sc->set_class($this::class, new sql_type_list($sc_par_lst));
        $sc->set_name($qp->name);
        $sc->set_usr($this->get_user()->id);
        // overwrite the standard id field because e.g. prime values have a combined id field
        $sc->set_id_field($this->id_field());
        $sc->set_fields(array(user_db::FLD_ID));
        $this->load_sql_where_id($qp, $sc, true);
        if ($this->owner_id() > 0) {
            $sc->add_where(user_db::FLD_ID, $this->owner_id(), sql_par_type::INT_NOT);
        }
        $sc->add_where(fields::FLD_EXCLUDED, 1, sql_par_type::INT_NOT_OR_NULL);
        $qp->sql = $sc->sql();
        $qp->par = $sc->get_par();

        return $qp;
    }

    /**
     * if the object has been changed by someone else than the owner the user id is returned
     * but only return the user id if the user has not also excluded it
     * @param user_message $msg to enrich with problems and suggested solutions
     * @returns int the user id of someone who has changed the object, but is not owner
     */
    function changer(user_message $msg): int
    {
        log_debug($this->dsp_id());

        global $db_con;

        $user_id = 0;
        $db_con->set_class($this::class);
        $db_con->set_usr($this->get_user()->id);
        $qp = $this->load_sql_changer($db_con->sql_creator());
        $db_row = $db_con->get1($qp, $msg);
        if ($db_row) {
            $user_id = $db_row[user_db::FLD_ID];
        }

        log_debug('is ' . $user_id);
        return $user_id;
    }

    /**
     * create an SQL statement to retrieve a value or result by already set phrase group
     *
     * @param sql_creator $sc with the target db_type set
     * @param string $query_name the unique name of the query e.g. id or name
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    protected function load_sql_by_grp_id(sql_creator $sc, string $query_name): sql_par
    {
        $sc_par_lst = new sql_type_list();
        $sc_par_lst->add($this->table_type());
        $sc_par_lst->add($this->value_type());
        $id_ext = $this->table_extension();
        $qp = $this->load_sql_multi($sc, $query_name, $this::class, $sc_par_lst, '', $id_ext);
        // the overlay row to load is the one of the user of this value, so set the user after
        // load_sql_multi, because set_class takes the requesting user of the database connection,
        // which would join the overlay row of another user and hide an existing user row
        // (e.g. the exclude of a value would add a second user row, see sandbox_multi::save_user_row)
        $sc->set_usr($this->get_user()->id());
        return $this->load_sql_set_where($qp, $sc, $id_ext);
    }

    /**
     * create the SQL to load the single default value or result always by the id
     * the $sc fields must be set by the child function
     *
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
        $sc_par_lst = new sql_type_list();
        $sc_par_lst->add($this->table_type());
        $sc_par_lst->add($this->value_type());
        $sc_par_lst->add(sql_type::NORM);
        $id_ext = $this->table_extension();
        $qp = new sql_par($this::class, $sc_par_lst, '', $id_ext);
        $qp->name .= sql_db::FLD_ID;
        $sc->set_class($this::class, $sc_par_lst);
        $sc->set_name($qp->name);
        $sc->set_id_field($this->id_field());
        $sc->set_fields($fld_lst);

        return $this->load_sql_set_where($qp, $sc, $id_ext);
    }

    /**
     * sql statement to get the user that has created the most often used value
     * @param sql_creator $sc
     * @return sql_par sql parameter
     */
    function load_sql_median_user(sql_creator $sc): sql_par
    {
        $sc_par_lst = new sql_type_list();
        $sc_par_lst->add($this->table_type());
        $sc_par_lst->add($this->value_type());
        $sc_par_lst->add(sql_type::USER);
        $ext = sql::NAME_EXT_MEDIAN_USER;
        if ($this->owner_id() > 0) {
            $ext .= sql::NAME_SEP . sql::NAME_EXT_EX_OWNER;
        }
        $id_ext = $this->table_extension();
        $qp = new sql_par($this::class, $sc_par_lst, $ext, $id_ext);
        $sc->set_class($this::class, $sc_par_lst);
        $sc->set_name($qp->name);
        $sc->set_usr($this->get_user()->id);
        $sc->set_id_field($this->id_field());
        $sc->set_fields(array(user_db::FLD_ID));

        return $this->load_sql_set_where($qp, $sc, $id_ext);
    }


    /*
     * select
     */

    /**
     * to select the value or result if it matches all given phrase names
     * @param array $names the phrase names for the selection
     * @return bool true if this value is related to all phrase names
     */
    function match_all(array $names): bool
    {
        $result = true;
        $phr_names = $this->grp()->phrase_list()->names();
        foreach ($names as $name) {
            if ($result) {
                if (!in_array($name, $phr_names)) {
                    $result = false;
                }
            }
        }
        return $result;
    }


    /*
     * info
     */

    /**
     * Create an object where only the vars are set
     * where the var of this object differs from the var of the given object.
     *
     * @param sandbox_value|sandbox_multi|db_object_multi $std_obj the norm object as saved in the database
     * @param sandbox_value|sandbox_multi|db_object_multi $result empty clone of the target user object
     * @return sandbox_value|sandbox_multi|db_object_multi the object where only the vars are set that are changed compared to the given $obj
     */
    function delta(
        sandbox_value|sandbox_multi|db_object_multi $std_obj,
        sandbox_value|sandbox_multi|db_object_multi $result
    ): sandbox_value|sandbox_multi|db_object_multi
    {
        parent::delta($std_obj, $result);
        if ($std_obj->last_update !== $this->last_update) {
            $result->last_update = $this->last_update;
        }
        return $result;
    }


    /*
     * modify
     */

    /**
     * fill this sandbox object based on the given object
     *
     * @param sandbox_value|db_object_multi $obj sandbox object with the values that should be updated e.g. based on the import
     * @param user $usr_req the user who has requested the fill
     * @return user_message a warning in case of a conflict e.g. due to a missing change time
     */
    function fill(sandbox_value|db_object_multi $obj, user $usr_req): user_message
    {
        $msg = parent::fill($obj, $usr_req);
        if ($this->grp() === null and $obj->grp() != null) {
            $this->set_grp($obj->grp());
        }
        // the group is never null after a reset, so the name given to the group is filled by the group;
        // skipped after a conflict, because the id of the group is the id of the value reported above
        if ($msg->is_ok()) {
            $msg->merge($this->grp()->fill($obj->grp(), $usr_req));
        }
        if ($this->last_update() === null and $obj->last_update() != null) {
            $this->set_last_update($obj->last_update());
        }
        return $msg;
    }


    /*
     * info
     */

    /**
     * @return bool true if the value has been at least once saved to the database
     */
    function is_saved(): bool
    {
        if ($this->last_update() == null) {
            return false;
        } else {
            return true;
        }
    }

    /**
     * create human-readable messages of the differences between the db id objects
     * @param sandbox_value|db_object_multi $obj which might be different to this db id object
     * @param bool $ex_def if true exluding differences in fields with a defualt value like the type
     * @return user_message the human-readable messages of the differences between the db id objects
     */
    function diff_msg(sandbox_value|db_object_multi $obj, bool $ex_def = false): user_message
    {
        $msg = parent::diff_msg($obj, $ex_def);
        if ($this->grp_id() != $obj->grp_id()) {
            $msg->add(msg_id::DIFF_GROUP, [
                msg_id::VAR_GROUP => $obj->grp()->dsp_id(),
                msg_id::VAR_GROUP_CHK => $this->grp()->dsp_id(),
                msg_id::VAR_VAL_ID => $this->dsp_id(),
            ]);
        }
        if ($this->get_value() != $obj->get_value()) {
            $msg->add(msg_id::DIFF_VALUE, [
                msg_id::VAR_VALUE => $obj->get_value(),
                msg_id::VAR_VALUE_CHK => $this->get_value(),
                msg_id::VAR_VAL_ID => $this->dsp_id(),
            ]);
        }
        if ($this->value_type() != $obj->value_type()) {
            $msg->add(msg_id::DIFF_VALUE_TYPE, [
                msg_id::VAR_TYPE => $obj->value_type(),
                msg_id::VAR_TYPE_CHK => $this->value_type(),
                msg_id::VAR_VAL_ID => $this->dsp_id(),
            ]);
        }
        return $msg;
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
            if ($this::class == result::class) {
                // results are always depending on a formula
                $lst->add_field(
                    formula_fields::FLD_ID,
                    $this->formula_id(),
                    sql_field_type::INT_SMALL
                );
            }
            if ($this::class == result::class and $sc_par_lst->is_standard()) {
                $fld_lst = $this->id_fields_prime(1, result_id::PRIME_PHRASES_STD);
            } else {
                $fld_lst = $this->id_fields_prime();
            }
            $id_lst = $this->grp()->id_lst(true);
            if (count($fld_lst) < count($id_lst)) {
                log_err('the number if id fields and id values differ for ' . $this->dsp_id());
            } else {
                foreach ($fld_lst as $key => $fld) {
                    $id = 0;
                    if (array_key_exists($key, $id_lst)) {
                        $id = $id_lst[$key];
                        $lst->add_field($fld, $id, sql_field_type::INT_SMALL);
                    } elseif (!$sc_par_lst->is_insert() or $sc_par_lst->incl_log()) {
                        $lst->add_field($fld, $id, sql_field_type::INT_SMALL);
                    }
                }
            }
        } elseif ($this::class == result::class and $this->is_main()) {
            $lst->add_field(
                formula_fields::FLD_ID,
                $this->formula_id(),
                sql_field_type::INT_SMALL
            );
            if ($sc_par_lst->is_standard()) {
                $fld_lst = $this->id_fields_prime(1,
                    result_id::MAIN_SOURCE_PHRASES
                    + result_id::MAIN_PHRASES_STD
                    + result_id::MAIN_RESULT_PHRASES);
            } else {
                $fld_lst = $this->id_fields_main();
            }
            $id_lst = $this->grp()->id_lst();
            if (count($fld_lst) < count($id_lst)) {
                log_err('the number if id fields and id values differ for ' . $this->dsp_id());
            } else {
                foreach ($fld_lst as $key => $fld) {
                    // zero like the prime branch, because an unused phrase column of the row is 0
                    // and "= null" would never select the row e.g. for the delete of the result
                    $id = 0;
                    if (array_key_exists($key, $id_lst)) {
                        $id = $id_lst[$key];
                        $lst->add_field($fld, $id, sql_field_type::INT_SMALL);
                    } elseif (!$sc_par_lst->is_insert()) {
                        $lst->add_field($fld, $id, sql_field_type::INT_SMALL);
                    }
                }
            }
        } else {
            // the group is the key of a value, so use the same id as the prime branch above and as
            // the table selection, never the object id, which can have lost the group id e.g. by a
            // row mapper that has written the text group id to the int object id (see group::id_or_phrase_list_id)
            // and the text key of a result that its source group has moved to a bigger table
            $grp_key = $this->grp_key_id();
            // a read without a key simply finds no row, but a write would add or change a row with
            // the key 0, which no user can ever select again, so report the missing key
            if (($grp_key === 0 or $grp_key === '')
                and ($sc_par_lst->is_insert() or $sc_par_lst->is_update() or $sc_par_lst->is_delete())) {
                log_err('the group id of ' . $this->dsp_id() . ' is missing, so the row cannot be written');
            }
            if ($this->is_big()) {
                $lst->add_field(
                    $this->id_field_group(),
                    $grp_key,
                    sql_field_type::TEXT
                );
            } else {
                $lst->add_field(
                    $this->id_field_group(),
                    $grp_key,
                    sql_field_type::KEY_512
                );
            }
        }
        // for standard values the user id of the creator is taken from the change log
        // and the delete of the excluded user rows is for all users and sources, because else the exclusion of another
        // user is used again if a value with the same phrases is added later
        if (!$sc_par_lst->is_standard() and !$sc_par_lst->exclude_sql()) {
            // TODO Prio 2 add the test case to change the user of a normal value
            if ($sc_par_lst->is_insert() or $sc_par_lst->is_usr_tbl()) {
                $lst->add_field(
                    user_db::FLD_ID,
                    $this->get_user()->id,
                    user_db::FLD_ID_SQL_TYP
                );
            }
            if ($sc_par_lst->is_usr_tbl()
                and ($this::class == value::class
                    or $this::class == value_time::class
                    or $this::class == value_text::class
                    or $this::class == value_geo::class)) {
                // a user value without source has a null source id, which must still match its row
                $lst->add_field(
                    source_fields::FLD_ID,
                    $this->get_source()?->id(),
                    sql_par_type::INT_NULL_SAFE
                );
            }
        }
        return $lst;
    }

    /**
     * overwrites the standard db_object function because
     * the main id field of value is not value_id, but group_id
     *
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @return string|array the field name(s) of the prime database index of the object
     */
    function id_field(sql_type_list $sc_par_lst = new sql_type_list()): string|array
    {
        $result = $this->id_field_group();
        if ($this->is_prime()) {
            if ($this::class == result::class and $sc_par_lst->is_standard()) {
                // TODO Prio 2 merge with result_db::FLD_KEY_PRIME ?
                $id_fields = $this->id_fields_prime(1, result_id::PRIME_PHRASES_STD);
                $result = array_merge([formula_fields::FLD_ID], $id_fields);
            } else {
                if ($this::class == result::class) {
                    $result = array_merge([formula_fields::FLD_ID], $this->id_fields_prime());
                } else {
                    $result = $this->id_fields_prime();
                }
            }
        } elseif ($this->is_main()) {
            if ($this::class == result::class and $sc_par_lst->is_standard()) {
                // TODO Prio 2 merge with result_db::FLD_KEY_PRIME ?
                $id_fields = $this->id_fields_main(1, group_id::MAIN_PHRASES_STD);
                $result = array_merge([formula_fields::FLD_ID], $id_fields);
            } else {
                $result = array_merge([formula_fields::FLD_ID], $this->id_fields_main());
            }
        }
        return $result;
    }

    /**
     * @return array with the id fields for none prime and prime values
     */
    function id_fields_both(): array
    {
        $id_fields = array();
        $id_fields[] = $this->id_field_group();
        return array_merge($id_fields, $this->id_fields_prime());
    }

    /**
     * @return array with the id fields for a prime value
     */
    function id_fields_prime(int $start = 1, int $end = group_id::PRIME_PHRASES_STD): array
    {
        $lib = new library();
        $id_fields = array();
        $base_name = $lib->class_to_name(phrase::class) . sql_db::FLD_EXT_ID . sql_db::FLD_SEP;
        for ($i = $start; $i <= $end; $i++) {
            $id_fields[] = $base_name . $i;
        }
        return $id_fields;
    }

    /**
     * @return array with the id fields for a main value
     */
    function id_fields_main(int $start = 1, int $end = group_id::MAIN_PHRASES_STD): array
    {
        $lib = new library();
        $id_fields = array();
        $base_name = $lib->class_to_name(phrase::class) . sql_db::FLD_EXT_ID . sql_db::FLD_SEP;
        for ($i = $start; $i <= $end; $i++) {
            $id_fields[] = $base_name . $i;
        }
        return $id_fields;
    }

    /**
     * set the id field based on the given table type
     * used for list load queries where the id if not yet set
     * @param sql_type $tbl_typ the table type that should be used for the id field selection
     * @return string|array the field name(s) of the prime database index of the object
     */
    function id_field_list(sql_type $tbl_typ = sql_type::MOST): string|array
    {
        $lib = new library();
        if ($tbl_typ == sql_type::PRIME) {
            $id_fields = array();
            $base_name = $lib->class_to_name(phrase::class) . sql_db::FLD_EXT_ID . '_';
            for ($i = 1; $i <= group_id::PRIME_PHRASES_STD; $i++) {
                $id_fields[] = $base_name . $i;
            }
            return $id_fields;
        } else {
            return $lib->class_to_name(group::class) . sql_db::FLD_EXT_ID;
        }
    }


    /*
     * load
     */

    /**
     * dummy function to be overwritten by the child value or result objects
     * @param group $grp the group to select the values
     * @param user_message $msg to collect any errors during load to present them to the user
     * @param bool $by_source set to true to force the selection e.g. by source phrase group id
     * @return bool true if the value or result has been loaded
     */
    function load_by_grp(group $grp, user_message $msg, bool $by_source = false): bool
    {
        $msg->add_err(msg_id::MISSING_FUNCTION_OVERWRITE, [
            msg_id::VAR_FUNCTION_NAME => 'load_by_grp',
            msg_id::VAR_CLASS_NAME => $this::class
        ]);
        return false;
    }

    function load_phrases(user_message $msg): void
    {
        log_err('the load_phrases function is expected to be overwritten by the child class');
    }

    function wrd_lst(): word_list
    {
        return $this->phrase_list()->words();
    }

    function trp_lst(): triple_list
    {
        return $this->phrase_list()->triples();
    }

    /**
     * load a value by the phrase ids
     * @param array $names with the word of triple names
     * @param phrase_list|null $phr_lst with the cache of the phrases already loaded
     * @return int the id of the object found and zero if nothing is found
     */
    function load_by_names(array $names, user_message $msg, ?phrase_list $phr_lst = null): int
    {
        $load_lst = new phrase_list($this->get_user());
        if ($phr_lst == null) {
            $load_lst->load_by_names($names, $msg);
        } else {
            foreach ($names as $name) {
                $phr = $phr_lst->get_by_name($name, $msg);
                if ($phr == null) {
                    $phr = new phrase($this->get_user());
                    $phr->load_by_name($name, $msg);
                }
                $load_lst->add($phr);
            }
        }
        // a value without phrases has no group, so the user is told which names are not found
        if ($load_lst->is_empty()) {
            $msg->add(msg_id::PHRASE_NAME_NOT_FOUND, [msg_id::VAR_NAME => implode(', ', $names)]);
            $result = 0;
        } else {
            $result = $this->load_by_grp($load_lst->get_grp_id($msg), $msg);
        }
        return $result;
    }


    /*
     * api
     */

    /**
     * create the array for the api message
     * which is on this level the same as the export json array
     * @param api_type_list|array $typ_lst configuration for the api message e.g. if phrases should be included
     * @param user_message $msg to collect the mapping problems for the requesting user
     * @param user|null $usr the user for whom the api message should be created which can differ from the session user
     * @return array the filled array used to create the api json message to the frontend
     */
    function api_json_array(api_type_list|array $typ_lst, user_message $msg, user|null $usr = null): array
    {
        $vars = parent::api_json_array($typ_lst, $msg, $usr);

        if (is_array($typ_lst)) {
            $typ_lst = new api_type_list($typ_lst);
        }

        $vars[json_fields::ID] = $this->grp()->id();
        if ($this->get_description() != null) {
            $vars[json_fields::DESCRIPTION] = $this->get_description();
        }

        // a page request (incl_related) needs them too, because the page title links the phrases
        if ($typ_lst->include_phrases() or $typ_lst->phrase_names() or $typ_lst->incl_related()) {
            // prime and main values carry only the phrase ids, so load the names
            // from the group id before serializing them e.g. for the value page title
            if (!$this->grp()->phrase_list()->loaded()) {
                $this->grp()->load_phrase_names($msg);
                // with the from and to of its triples e.g. to head a column by one part
                $this->grp()->phrase_list()->load_triple_sides($msg);
            }
            $phr_lst = $this->grp()->phrase_list();
            $vars[json_fields::PHRASES] = $phr_lst->api_json_array($this->phrase_typ_lst($typ_lst), $msg);
        }

        return $vars;

    }

    /**
     * the api message configuration for the phrases of this value: a page request (incl_related)
     * is for this value and not for its phrases, so the phrases are sent with their names and
     * the names of the triple sides, but without e.g. the related values of each phrase, which
     * for a common phrase like EUR are a big part of all values of the pod
     *
     * @param api_type_list $typ_lst the configuration of the api message of this value
     * @return api_type_list the configuration for the phrases of this value
     */
    protected function phrase_typ_lst(api_type_list $typ_lst): api_type_list
    {
        $phr_typ_lst = clone $typ_lst;
        if ($phr_typ_lst->remove(api_types::INCL_RELATED)) {
            // the page shows the phrase names and the sides of the triples like a phrase request
            $phr_typ_lst->add(api_types::INCL_PHRASES);
        }
        return $phr_typ_lst;
    }


    /*
     * im- and export
     */

    /**
     * @return bool true if only the own fields of the user are left, which only a value can have (see value_base)
     */
    function is_own_only(): bool
    {
        return false;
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

        // reload the value parameters by the own id, which is the group id of a value, but not of a
        // result: a result is one of the results of its group and has its own key and table
        if ($do_load) {
            $own_only = $this->is_own_only();
            $this->load_by_id($this->id(), $msg);
            // the reload has read the private fields of the owner again
            if ($own_only) {
                $this->reduce_to_readable($this->get_user(), $msg);
            }
            $this->load_phrases($msg);
        }

        // add all phrases (words and triples) under "words" so that the export matches the
        // import format, where a value lists its whole phrase group in a single "words" array
        $phr_names = array();
        if (!$this->phrase_list()->is_empty()) {
            foreach ($this->wrd_lst()->lst() as $wrd) {
                $phr_names[] = $wrd->name();
            }
            foreach ($this->trp_lst()->lst() as $trp) {
                $phr_names[] = $trp->name();
            }
            if (count($phr_names) > 0) {
                $vars[json_fields::WORDS] = $phr_names;
            }
        }

        return $vars;
    }


    /*
     * save
     */

    /**
     * set the log entry parameter for a new value object
     * for all not named objects like links, this function is overwritten
     * e.g. that the user can see "added formula 'scale millions' to word 'mio'"
     * @param change|change_value $log with the target table set
     * @param user_message $msg to report a failed change log write to the requesting user
     * @return change|change_value with the log id set
     */
    protected function log_add_common(change|change_value $log, user_message $msg): change|change_value
    {
        log_debug($this->dsp_id());
        $log->set_action(change_actions::ADD, $msg);
        $log->set_field(change_fields::FLD_NUMERIC_VALUE, $msg);
        // the log names the row by the same group id as the write (see grp_key_id)
        $log->group_id = $this->grp_key_id();
        $log->old_value = null;
        $log->new_value = $this->get_value();

        $log->row_id = 0;
        $log->add($msg);

        return $log;
    }

    /**
     * TODO Prio 2 create and use change_log_value
     * @return change
     */
    function log_add_value(): change
    {
        return new change($this->get_user());
    }

    /**
     * the common part of the sql statement creation for insert and update statements
     * @param sql_creator $sc with the target db_type set
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @param string $ext the change field base name extension that cannot be taken from the $sc_par_lst
     * @return sql_par the common part for insert and update sql statements
     */
    protected function sql_common(
        sql_creator   $sc,
        sql_type_list $sc_par_lst,
        string        $ext = '',
        string        $id_ext = ''
    ): sql_par
    {
        $qp = new sql_par($this::class, $sc_par_lst, $ext, $id_ext);

        // the value table name is not yet using the number of phrase keys as extension
        $sc->set_class($this::class, $sc_par_lst);
        $sc->set_name($qp->name);

        return $qp;
    }

    /**
     * create the sql statement to update a value in the database
     * @param sql_creator $sc with the target db_type set
     * @param sandbox_value $db_obj the value object with the database values before the update
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @return sql_par the SQL insert statement, the name of the SQL statement, and the parameter list
     */
    function sql_update_value(sql_creator $sc, sandbox_value $db_obj, sql_type_list $sc_par_lst): sql_par
    {
        $qp = $this->sql_common($sc, $sc_par_lst);
        $qp->name .= sql::NAME_SEP . sql_creator::FILE_UPDATE;
        $sc->set_name($qp->name);
        // get the fields and values that have been changed and needs to be updated in the database
        // TODO Prio 1 fix it
        $fld_val_typ_lst = $this->db_changed($db_obj);
        $fvt_lst = new sql_par_field_list();
        $fvt_lst->set($fld_val_typ_lst);
        $qp->sql = $sc->create_sql_update($this->id_field(), $this->id(), $fvt_lst);
        $values = $sc->get_values($fld_val_typ_lst);
        $qp->par = $values;
        return $qp;
    }


    /*
     * sql write
     */

    /**
     * create the sql statement to add a new value or result to the database
     *
     * @param sql_creator $sc with the target db_type set
     * @param user_message $msg collect the messages for the user
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @return sql_par the SQL insert statement, the name of the SQL statement, and the parameter list
     */
    function sql_insert(
        sql_creator   $sc,
        user_message  $msg,
        sql_type_list $sc_par_lst = new sql_type_list()
    ): sql_par
    {
        // clone the parameter list to avoid changing the given list
        $sc_par_lst_used = clone $sc_par_lst;
        // set the sql query type
        $sc_par_lst_used->add(sql_type::INSERT);
        // create an empty sandbox object but of the same type and with the same user to detect the fields that should be written
        $db_row = $this->cloned(null);
        // get a list of all fields that could potentially be updated
        $all_fields = $this->db_fields_all();
        return $this->sql_write($sc, $db_row, $all_fields, $msg, $sc_par_lst_used);
    }

    /**
     * create the sql statement to update a value or result in the database
     * TODO Prio 2 move the code to an object used by sandbox and sandbox_value
     *
     * @param sql_creator $sc with the target db_type set
     * @param sandbox_value $db_row the sandbox object with the database values before the update
     * @param user_message $msg collect the messages for the user
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @return sql_par|null the SQL insert statement, the name of the SQL statement, and the parameter list
     */
    function sql_update(
        sql_creator   $sc,
        sandbox_value $db_row,
        user_message  $msg,
        sql_type_list $sc_par_lst = new sql_type_list()
    ): sql_par|null
    {
        // clone the parameter list to avoid changing the given list
        $sc_par_lst_used = clone $sc_par_lst;
        // set the sql query type
        $sc_par_lst_used->add(sql_type::UPDATE);
        // get a list of all fields that could potentially be updated
        $all_fields = $this->db_fields_all();
        return $this->sql_write($sc, $db_row, $all_fields, $msg, $sc_par_lst_used);
    }

    /**
     * create the sql statement to update a value in the database
     * based on the given list of fields and values
     *
     * @param sql_creator $sc with the target db_type set
     * @param sql_par_field_list $fvt_lst list of field names, values and sql types additional to the standard id and name fields
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @return sql_par the SQL insert statement, the name of the SQL statement, and the parameter list
     */
    function sql_update_fields(
        sql_creator        $sc,
        sql_par_field_list $fvt_lst,
        sql_type_list      $sc_par_lst = new sql_type_list()
    ): sql_par
    {
        // set the sql query type
        $sc_par_lst->add(sql_type::UPDATE);
        // set the target sql table type for this value e.g. add prime
        $sc_par_lst->add($this->table_type());
        // set the target sql table type for numeric, text or geo values
        $sc_par_lst->add($this->value_type());
        // get the name indicator how many id fields are user
        $id_ext = $this->table_extension();

        // get the sql name extension to make the name unique based on the fields that should be updated
        // TODO Prio 2 replace with the number base notation
        $lib = new library();
        $ext = implode(sql::NAME_SEP, $lib->sql_name_shorten($fvt_lst->names()));
        if ($ext != '') {
            $ext = sql::NAME_SEP . $ext;
        }
        // set the name of the query parameters
        $qp = $this->sql_common($sc, $sc_par_lst, $ext, $id_ext);
        // use the query name for the sql creation
        $sc->set_name($qp->name);
        // the key has the user id if a user-specific value should be saved, but not for the rows of all users (USER_TBL)
        $key_par_lst = new sql_type_list([sql_type::UPDATE]);
        if ($sc_par_lst->is_usr_tbl_and_select()) {
            $key_par_lst->add(sql_type::USER);
        }
        // finally actually create the sql
        $qp->sql = $sc->create_sql_update_fvt($this->id_fvt_lst($key_par_lst), $fvt_lst);
        // and remember the parameters used
        $qp->par = $sc->par_values();
        return $qp;
    }

    /**
     * create the sql statement to delete a value in the database
     * TODO Prio 2 check if user-specific overwrites can be deleted
     *
     * @param sql_creator $sc with the target db_type set
     * @param user_message $msg the user message object that collects any issues during the sql creation
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @return sql_par the SQL insert statement, the name of the SQL statement, and the parameter list
     */
    function sql_delete(
        sql_creator   $sc,
        user_message  $msg,
        sql_type_list $sc_par_lst = new sql_type_list()
    ): sql_par
    {
        // clone the parameter list to avoid changing the given list
        $sc_par_lst_used = clone $sc_par_lst;
        // set the sql query type
        $sc_par_lst_used->add(sql_type::DELETE);
        // set the target sql table type for this value e.g. add prime
        $sc_par_lst_used->add($this->table_type());
        // set the target sql table type for numeric, text or geo values
        $sc_par_lst_used->add($this->value_type());
        // get the name indicator how many id fields are user
        $id_ext = $this->grp()->table_extension();
        // get the prime db key list for this sandbox object
        $fvt_lst_id = $this->id_fvt_lst($sc_par_lst_used);
        // a logged delete of a value without a number logs no old value (sql_creator::sql_func_log_value), so its
        // function has a parameter less and needs a name of its own, because a connection creates a function only
        // once by its name (sql_db::has_query)
        $is_no_value = ($sc_par_lst_used->incl_log() and $this->get_value() === null);
        $ext = $is_no_value ? sql::NAME_EXT_NO_VALUE : '';

        // create the main query parameter object and set the query name
        $qp = $this->sql_common($sc, $sc_par_lst_used, $ext, $id_ext);
        $sc->set_name($qp->name);
        if ($sc_par_lst_used->incl_log()) {
            // log functions must always use named parameters
            $sc_par_lst_used->add(sql_type::NAMED_PAR);
            $qp = $this->sql_delete_and_log($sc, $qp, $fvt_lst_id, $msg, $sc_par_lst_used);
        } else {
            // TODO Prio 2 add test fpr !$sc_par_lst_used->exclude_sql()
            $qp->sql = $sc->create_sql_delete_fvt($fvt_lst_id, $sc_par_lst_used);
            // and remember the parameters used
            $qp->par = $sc->par_values();
        }
        return $qp;
    }

    /**
     * create a sql statement to delete or exclude a value
     *
     * @param sql_creator $sc the sql creator object with the db type set
     * @param sql_par $qp the query parameter with the name already set
     * @param sql_par_field_list $fvt_lst_id name, value and type of the id field (or list of field names)
     * @param sql_type_list $sc_par_lst
     * @param user_message $msg to report a change log entry that cannot be written
     * @return sql_par
     */
    private function sql_delete_and_log(
        sql_creator        $sc,
        sql_par            $qp,
        sql_par_field_list $fvt_lst_id,
        user_message       $msg,
        sql_type_list      $sc_par_lst = new sql_type_list()
    ): sql_par
    {

        // overwrite the standard auto increase id field name
        $sc->set_id_field($this->id_field($sc_par_lst));
        // use the query name for the sql creation
        $sc->set_name($qp->name);

        // init the function body
        $sql = $sc->sql_func_start('', $sc_par_lst);

        // don't use the log parameter for the sub queries
        $sc_par_lst->add(sql_type::NO_ID_RETURN);
        $sc_par_lst_sub = $sc_par_lst->remove(sql_type::LOG);
        $sc_par_lst_sub->add(sql_type::SUB);
        $sc_par_lst_sub->add(sql_type::DELETE_PART);
        $sc_par_lst_sub->add(sql_type::SELECT_FOR_INSERT);
        $sc_par_lst_log = $sc_par_lst_sub->remove(sql_type::STANDARD);

        // list of parameters actually used in order of the function usage
        $fvt_lst_log = new sql_par_field_list();

        // add the change action field to the field list for the log entries
        global $sys;
        $fvt_lst_log->add_field(
            change_action::FLD_ID,
            $sys->typ_lst->cng_act->id(change_actions::DELETE),
            type_object::FLD_ID_SQL_TYP
        );

        // get the fields for the value log entry
        $fvt_lst_log->add_field(group_fields::FLD_ID, $this->grp()->id);
        // the removed value is logged as the old value
        $fvt_lst_log->add_field($this::FLD_VALUE, $this->get_value(), $this->sql_field_type());

        // for standard prime values add the user only for the log
        if ($sc_par_lst->is_standard() and $sc_par_lst->is_prime()) {
            $fvt_lst_log->add_field(user_db::FLD_ID, $this->get_user_id(), sql_par_type::INT);
        }

        // create the log entry for the value
        $qp_log = $sc->sql_func_log_value($this, $this->get_user(), $fvt_lst_log, $sc_par_lst_log, $msg);
        $sql .= ' ' . $qp_log->sql;

        // list of parameters actually used in order of the function usage
        $par_lst_out = new sql_par_field_list();
        $par_lst_out->add_list($qp_log->par_fld_lst);

        // set missing par names
        foreach ($fvt_lst_id->lst as $fvt) {
            if ($fvt->par_name == '') {
                $fvt->par_name = '_' . $fvt->name;
            }
        }

        // create the actual delete or exclude statement
        $sc_delete = clone $sc;
        $qp_delete = $this->sql_common($sc_delete, $sc_par_lst_log);
        $qp_delete->sql = $sc_delete->create_sql_delete_fvt_new($fvt_lst_id, $sc_par_lst_sub);
        // add the insert row to the function body
        $sql .= ' ' . $qp_delete->sql . ' ';

        $sql .= $sc->sql_func_end();

        // create the query parameters for the call
        $qp_func = clone $qp;
        $sc_par_lst_func = clone $sc_par_lst;
        $sc_par_lst_func->add(sql_type::FUNCTION);
        $sc_par_lst_func->add(sql_type::DELETE);
        $sc_par_lst_func->add(sql_type::NO_ID_RETURN);
        if ($sc_par_lst->exclude_sql()) {
            $sc_par_lst_func->add(sql_type::EXCLUDE);
        }
        $qp_func = $this->sql_common($sc_delete, $sc_par_lst_func);

        $par_lst_out->add_list($fvt_lst_id);
        $qp_func->sql = $sc->create_sql_delete_fvt_new($fvt_lst_id, $sc_par_lst_func, $par_lst_out);

        // merge all together and create the function
        $qp->sql = $qp_func->sql . ' ' . $sql . ';';

        $qp->par = $par_lst_out->values();

        // create the prepared function call
        // the values are given by pg_execute and never become part of the sql (sql injection)
        return $sc->sql_call($qp, $qp->name, $par_lst_out);
    }


    /*
     * sql write fields
     */

    /**
     * list of all fields that can be changed by the user in this object.
     * the last_update field is excluded here because this is an internal only field
     *
     * @param sql_type_list $sc_par_lst only used for link objects
     * @return array with the field names of the object and any child object
     */
    function db_fields_all(sql_type_list $sc_par_lst = new sql_type_list()): array
    {
        $fields = parent::db_fields_all($sc_par_lst);
        if ($this->is_prime() or $this->is_main()) {
            $fields = array_merge($fields, $this->grp()->id_names());
        } else {
            $fields[] = group_fields::FLD_ID;
        }
        if ($this->is_numeric()) {
            $fields[] = self::FLD_VALUE;
        } elseif ($this->is_time_value()) {
            $fields[] = value_fields::FLD_VALUE_TIME;
        } elseif ($this->is_text_value()) {
            $fields[] = value_fields::FLD_VALUE_TEXT;
        } elseif ($this->is_geo_value()) {
            $fields[] = value_fields::FLD_VALUE_GEO;
        } else {
            $fields[] = self::FLD_VALUE;
        }
        if (!$sc_par_lst->is_standard()) {
            $fields[] = fields::FLD_LAST_UPDATE;
        }
        return $fields;
    }

    /**
     * get a list of database field names, values and types that have been updated
     * the last_update field is excluded here because this is an internal only field
     *
     * @param sandbox_multi|sandbox_value $sbx the same value sandbox as this to compare which fields have been changed
     * @param user_message $msg the user message object that collects any issues during the sql creation
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @return sql_par_field_list with the field names of the object and any child object
     */
    /**
     * the key fields of an insert as the group of this value or result gives them
     * @param user_message $msg to collect the problems of the key creation
     * @return sql_par_field_list the key fields of the insert statement
     */
    protected function id_fvt_insert(user_message $msg): sql_par_field_list
    {
        if ($this::class == result::class and $this->is_main()) {
            $lst = $this->grp()->id_fvt_main($msg);
        } else {
            $lst = $this->grp()->id_fvt($msg);
        }
        return $lst;
    }

    function db_fields_changed(
        sandbox_multi|sandbox_value $sbx,
        user_message                $msg,
        sql_type_list               $sc_par_lst = new sql_type_list()
    ): sql_par_field_list
    {
        global $sys;

        $sc = new sql_creator();
        $do_log = $sc_par_lst->incl_log();
        $usr_tbl = $sc_par_lst->is_usr_tbl();
        $is_insert = $sc_par_lst->is_insert();
        $is_update = $sc_par_lst->is_update();
        $table_id = $sc->table_id($this::class, $sc_par_lst);

        /*
         * TODO Prio 2 check if sandbox named function match this logic
         * if insert always add user as long as not standard
         * on update the user is only used for the where condition
         */

        $lst = new sql_par_field_list();

        if ($is_insert) {
            $lst = $this->id_fvt_insert($msg);
        }
        $lst->merge(parent::db_fields_changed($sbx, $msg, $sc_par_lst));
        if (!$sc_par_lst->is_standard()) {
            if ($is_insert) {
                $lst->add_user($this, $sbx, $do_log, $table_id);
            }
        }
        // TODO Prio 1 check that all numeric fields are checked with !== to force writing the value zero
        if ($this->is_numeric()) {
            if ($sbx->get_value() !== $this->get_value()) {
                if ($do_log) {
                    $lst->add_field(
                        sql::FLD_LOG_FIELD_PREFIX . self::FLD_VALUE,
                        $sys->typ_lst->cng_fld->id($table_id . self::FLD_VALUE),
                        change::FLD_FIELD_ID_SQL_TYP
                    );
                }
                if ($is_update) {
                    $lst->add_field(
                        self::FLD_VALUE,
                        $this->get_value(),
                        sql_field_type::NUMERIC_FLOAT,
                        $sbx->get_value()
                    );
                } else {
                    $lst->add_field(
                        self::FLD_VALUE,
                        $this->get_value(),
                        sql_field_type::NUMERIC_FLOAT
                    );
                }
            }
        } elseif ($this->is_time_value()) {
            if ($sbx->get_value() !== $this->get_value()) {
                if ($do_log) {
                    $lst->add_field(
                        sql::FLD_LOG_FIELD_PREFIX . value_fields::FLD_VALUE_TIME,
                        $sys->typ_lst->cng_fld->id($table_id . value_fields::FLD_VALUE_TIME),
                        change::FLD_FIELD_ID_SQL_TYP
                    );
                }
                if ($is_update) {
                    $lst->add_field(
                        value_fields::FLD_VALUE_TIME,
                        $this->get_value(),
                        sql_field_type::TIME,
                        $sbx->get_value()
                    );
                } else {
                    $lst->add_field(
                        value_fields::FLD_VALUE_TIME,
                        $this->get_value(),
                        sql_field_type::TIME
                    );
                }
            }
        } elseif ($this->is_text_value()) {
            if ($sbx->get_value() !== $this->get_value()) {
                if ($do_log) {
                    $lst->add_field(
                        sql::FLD_LOG_FIELD_PREFIX . value_fields::FLD_VALUE_TEXT,
                        $sys->typ_lst->cng_fld->id($table_id . value_fields::FLD_VALUE_TEXT),
                        change::FLD_FIELD_ID_SQL_TYP
                    );
                }
                if ($is_update) {
                    $lst->add_field(
                        value_fields::FLD_VALUE_TEXT,
                        $this->get_value(),
                        sql_field_type::TEXT,
                        $sbx->get_value()
                    );
                } else {
                    $lst->add_field(
                        value_fields::FLD_VALUE_TEXT,
                        $this->get_value(),
                        sql_field_type::TEXT
                    );
                }
            }
        } elseif ($this->is_geo_value()) {
            if ($sbx->get_value() !== $this->get_value()) {
                if ($do_log) {
                    $lst->add_field(
                        sql::FLD_LOG_FIELD_PREFIX . value_fields::FLD_VALUE_GEO,
                        $sys->typ_lst->cng_fld->id($table_id . value_fields::FLD_VALUE_GEO),
                        change::FLD_FIELD_ID_SQL_TYP
                    );
                }
                if ($is_update) {
                    $lst->add_field(
                        value_fields::FLD_VALUE_GEO,
                        $this->get_value(),
                        sql_field_type::GEO,
                        $sbx->get_value()
                    );
                } else {
                    $lst->add_field(
                        value_fields::FLD_VALUE_GEO,
                        $this->get_value(),
                        sql_field_type::GEO
                    );
                }
            }
        } else {
            if ($sbx->number() !== $this->number()) {
                if ($do_log) {
                    $lst->add_field(
                        sql::FLD_LOG_FIELD_PREFIX . self::FLD_VALUE,
                        $sys->typ_lst->cng_fld->id($table_id . self::FLD_VALUE),
                        change::FLD_FIELD_ID_SQL_TYP
                    );
                }
                if ($is_update) {
                    $lst->add_field(
                        self::FLD_VALUE,
                        $this->number(),
                        sql_field_type::NUMERIC_FLOAT,
                        $sbx->number()
                    );
                } else {
                    $lst->add_field(
                        self::FLD_VALUE,
                        $this->number(),
                        sql_field_type::NUMERIC_FLOAT
                    );
                }
            }
        }
        if (!$sc_par_lst->is_standard()) {
            // if any field has been updated, update the last_update field also
            if (!$lst->is_empty_except_internal_fields() or $this->last_update() == null) {
                $lst->add_field(
                    fields::FLD_LAST_UPDATE,
                    sql::NOW,
                    sql_field_type::TIME
                );
            }
        }
        return $lst;
    }

    /**
     * dummy function to be overwritten by the child object
     * get a list of database fields that have been updated
     * excluding the internal only last_update and is_std fields
     *
     * @param sandbox_value $sbv the compare value to detect the changed fields
     * @return array list of the database field names that have been updated
     */
    function db_changed(sandbox_value $sbv): array
    {
        log_missing_overwrite('db_changed', $this::class);
        return [];
    }

    /**
     * list of fields that have been changed compared to a given object
     * the last_update field is excluded here because this is an internal only field
     *
     * @param sandbox_value $sbx the same value sandbox as this to compare which fields have been changed
     * @return array with the field names of the object and any child object
     */
    function db_fields_changed_value(sandbox_value $sbx): array
    {
        $result = [];
        if ($sbx->grp_id() <> $this->grp_id()) {
            $result[] = group_fields::FLD_ID;
        }
        if ($sbx->number() !== $this->number()) {
            $result[] = value_fields::FLD_VALUE;
        }
        return $result;
    }

    /**
     * list of fields that have been changed compared to a given object
     * the last_update field is excluded here because this is an internal only field
     *
     * @param sandbox_value $sbx_val the same value sandbox as this to compare which fields have been changed
     * @return array with the field names of the object and any child object
     */
    function db_values_changed_value(sandbox_value $sbx_val): array
    {
        $result = [];
        if ($sbx_val->grp_id() <> $this->grp_id()) {
            $result[] = $this->grp_id();
        }
        if ($sbx_val->number() !== $this->number()) {
            $result[] = $this->number();
        }
        return $result;
    }


    /*
     * clone
     */

    /**
     * create a clone and update the number (mainly used for unit testing)
     *
     * @param float|string|null $value the target value
     * @return $this a clone with the number changed
     */
    function cloned(float|string|null $value): sandbox_value
    {
        $obj_cpy = $this->clone_all();
        $obj_cpy->reset();
        $obj_cpy->set_value($value);
        return $obj_cpy;
    }

    /**
     * create a clone and reset the timestamp to trigger the updating the dependent results
     * @return $this a clone with the last update set to null
     */
    function updated(): sandbox_value
    {
        $obj_cpy = clone $this;
        $obj_cpy->last_update = null;
        return $obj_cpy;
    }


    /*
     * internal
     */

    /**
     * @return bool true if this sandbox object is a value or result (final function)
     */
    function is_value_obj(): bool
    {
        return true;
    }

    /**
     * @return bool true if this sandbox object has a name as unique key (final function)
     */
    function is_named_obj(): bool
    {
        return false;
    }


    /*
     * debug
     */

    /**
     * @return string with the best possible identification for this value mainly used for debugging
     */
    function dsp_id(): string
    {
        $result = $this->dsp_id_short();
        $result .= $this->dsp_id_user();
        return $result;
    }

    /**
     * @return string with the short identification for links
     */
    function dsp_id_short(): string
    {
        $result = $this->dsp();
        if ($this->id() != 0) {
            $sc_par_lst = new sql_type_list();
            $sc_par_lst->add($this->table_type());
            $sc_par_lst->add($this->value_type());
            $id_fields = $this->id_field($sc_par_lst);
            if (is_array($id_fields)) {
                $fld_ui = ' (' . implode(', ', $id_fields);
                $fld_ui .= ' = ' . $this->grp()->dsp_id_short() . ')';
                $result .= $fld_ui;
            } else {
                $result .= ' (' . $id_fields . ' ' . $this->id() . ')';
            }
        } else {
            $id_fld = $this->id_field();
            if (is_array($id_fld)) {
                $lib = new library();
                $result .= ' (' . $lib->dsp_array($id_fld) . ' no set)';
            } else {
                $result .= ' (' . $id_fld . ' no set)';
            }
        }
        return $result;
    }

    /**
     * @return string with the short identification for lists
     */
    function dsp(): string
    {
        $result = '';
        if ($this->grp()->name() != '') {
            $result .= $this->grp()->name() . ': ';
        }
        $result .= $this->dsp_value();
        return $result;
    }

    /**
     * @return string the value for the debug id, also of a time value, whose value is an object and no number
     */
    private function dsp_value(): string
    {
        $val = $this->get_value();
        if ($val instanceof DateTime) {
            $val = $val->format(DateTimeInterface::ATOM);
        }
        return $val != null ? (string)$val : 'null';
    }

    /**
     * @return string with the short identification for lists
     */
    function dsp_db(): string
    {
        $result = '';
        if ($this->grp()->name() != '') {
            $result .= $this->grp()->name() . ': ';
        }
        $result .= $this->dsp_value();
        if ($this->grp()->id() != '') {
            $result .= ' (db id ' . $this->grp()->id() . ')';
        }
        return $result;
    }

}


