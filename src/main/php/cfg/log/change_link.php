<?php

/*

    model/log/change_link.php - object to save updates of references (links) by the user in the database in a format, so that it can fast be displayed to the user
    -----------------------

    A requirement for the expected behaviour of this setup is the strict adherence of these rules in all classes:

    1. never change a database ID
    2. never delete a word


    Other assumptions are:

    Every user has its sandbox, means a list of all his changes

    The normal word table contain the value, word, formula, verb or links that is used by most users
    for each normal table there is an overwrite table with the user changes/overwrites
    maybe for each huge table is also a log table with the hist of the user changes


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

    Copyright (c) 1995-2024 zukunft.com AG, Zurich
    Heang Lor <heang@zukunft.com>

    http://zukunft.com
  
*/

namespace Zukunft\ZukunftCom\main\php\cfg\log;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;

include_once paths::MODEL_HELPER . 'type_object.php';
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
include_once paths::MODEL_SANDBOX . 'sandbox_link.php';
//include_once paths::MODEL_REF . 'source.php';
include_once paths::MODEL_USER . 'user.php';
include_once paths::MODEL_USER . 'user_message.php';
//include_once paths::MODEL_WORD . 'word.php';
include_once paths::MODEL_LOG . 'change_log.php';
include_once paths::MODEL_USER . 'user.php';
include_once paths::MODEL_USER . 'user_db.php';
include_once paths::SHARED_ENUM . 'change_actions.php';
include_once paths::SHARED_ENUM . 'change_tables.php';
include_once paths::SHARED . 'json_fields.php';
include_once paths::SHARED . 'library.php';
include_once paths::SHARED_TYPES . 'api_type_list.php';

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
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_link;
use Zukunft\ZukunftCom\main\php\cfg\ref\source;
use Zukunft\ZukunftCom\main\php\cfg\helper\type_object;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_db;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Exception;
use Zukunft\ZukunftCom\main\php\shared\enum\change_actions;
use Zukunft\ZukunftCom\main\php\shared\enum\change_tables;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\types\api_type_list;

class change_link extends change_log
{

    /*
     * database link
     */

    // user log database and JSON object field names for link user sandbox objects
    const string TBL_COMMENT = 'to log the link changes done by the users';
    const string FLD_ID = 'change_link_id';
    const string FLD_TABLE_ID = 'change_table_id';
    const string FLD_OLD_FROM_TEXT = 'old_text_from';
    const string FLD_OLD_FROM_ID = 'old_from_id';
    const string FLD_OLD_LINK_TEXT = 'old_text_link';
    const string FLD_OLD_LINK_ID = 'old_link_id';
    const string FLD_OLD_TO_TEXT = 'old_text_to';
    const string FLD_OLD_TO_ID = 'old_to_id';
    const string FLD_NEW_FROM_TEXT = 'new_text_from';
    const string FLD_NEW_FROM_ID = 'new_from_id';
    const string FLD_NEW_LINK_TEXT = 'new_text_link';
    const string FLD_NEW_LINK_ID = 'new_link_id';
    const string FLD_NEW_TO_TEXT_COM = 'the fixed text to display to the user or the external reference id e.g. Q1 (for universe) in case of wikidata';
    const string FLD_NEW_TO_TEXT = 'new_text_to';
    const string FLD_NEW_TO_ID_COM = 'either internal row id or the ref type id of the external system e.g. 2 for wikidata';
    const string FLD_NEW_TO_ID = 'new_to_id';

    // all database field names
    const array FLD_NAMES = array(
        user_db::FLD_ID,
        self::FLD_TABLE_ID,
        self::FLD_TIME,
        self::FLD_OLD_FROM_TEXT,
        self::FLD_OLD_FROM_ID,
        self::FLD_OLD_LINK_TEXT,
        self::FLD_OLD_LINK_ID,
        self::FLD_OLD_TO_TEXT,
        self::FLD_OLD_TO_ID,
        self::FLD_NEW_FROM_TEXT,
        self::FLD_NEW_FROM_ID,
        self::FLD_NEW_LINK_TEXT,
        self::FLD_NEW_LINK_ID,
        self::FLD_NEW_TO_TEXT,
        self::FLD_NEW_TO_ID
    );

    // field lists for the sql table creation that are used for all change logs (incl. value and link changes)
    const array FLD_LST_KEY = array(
        [self::FLD_ID, sql_field_type::KEY_INT, sql_field_default::NOT_NULL, sql::INDEX, '', self::FLD_ID_COM],
        [self::FLD_TIME, sql_field_type::TIME, sql_field_default::TIME_NOT_NULL, sql::INDEX, '', self::FLD_TIME_COM],
        [user_db::FLD_ID, sql_field_type::INT, sql_field_default::NOT_NULL, sql::INDEX, user::class, self::FLD_USER_COM],
        [self::FLD_ACTION, sql_field_type::INT_SMALL, sql_field_default::NOT_NULL, '', change_action::class, self::FLD_ACTION_COM],
    );
    // field list to log the actual change of the value with a standard group id
    const array FLD_LST_CHANGE = array(
        [self::FLD_TABLE_ID, sql_field_type::INT_SMALL, sql_field_default::NOT_NULL, '', change_table::class, ''],
        [self::FLD_OLD_FROM_ID, sql_field_type::INT, sql_field_default::NULL, '', '', ''],
        [self::FLD_OLD_LINK_ID, sql_field_type::INT, sql_field_default::NULL, '', '', ''],
        [self::FLD_OLD_TO_ID, sql_field_type::INT, sql_field_default::NULL, '', '', ''],
        [self::FLD_OLD_FROM_TEXT, sql_field_type::TEXT, sql_field_default::NULL, '', '', ''],
        [self::FLD_OLD_LINK_TEXT, sql_field_type::TEXT, sql_field_default::NULL, '', '', ''],
        [self::FLD_OLD_TO_TEXT, sql_field_type::TEXT, sql_field_default::NULL, '', '', ''],
        [self::FLD_NEW_FROM_ID, sql_field_type::INT, sql_field_default::NULL, '', '', ''],
        [self::FLD_NEW_LINK_ID, sql_field_type::INT, sql_field_default::NULL, '', '', ''],
        [self::FLD_NEW_TO_ID, sql_field_type::INT, sql_field_default::NULL, '', '', self::FLD_NEW_TO_ID_COM],
        [self::FLD_NEW_FROM_TEXT, sql_field_type::TEXT, sql_field_default::NULL, '', '', ''],
        [self::FLD_NEW_LINK_TEXT, sql_field_type::TEXT, sql_field_default::NULL, '', '', ''],
        [self::FLD_NEW_TO_TEXT, sql_field_type::TEXT, sql_field_default::NULL, '', '', self::FLD_NEW_TO_TEXT_COM],
    );


    // object set by the calling function
    public ?object $old_from = null;       // the from reference before the user change; should be the object, but is sometimes still the id
    public ?object $old_link = null;       // the reference type before the user change
    public ?object $old_to = null;         // the to reference before the user change
    public ?object $new_from = null;       // the from reference after the user change
    public ?object $new_link = null;       // the reference type after the user change
    public ?object $new_to = null;         // the to reference after the user change
    public ?object $std_from = null;       // the standard from reference for all users that does not have changed it
    public ?object $std_link = null;       // the standard reference type for all users that does not have changed it
    public ?object $std_to = null;         // the standard to reference for all users that does not have changed it
    public int|string|null $row_id = null; // the reference id of the row in the database table
    // fields to save the database row that are filled here based on the object
    public ?int $old_from_id = null;       // old id ref to the from record
    public ?int $old_link_id = null;       // old id ref to the link record
    public ?int $old_to_id = null;         // old id ref to the to record
    public ?string $old_text_from = null;     // fixed description for old_from
    public ?string $old_text_link = null;  // fixed description for old_link
    public ?string $old_text_to = null;    // fixed description for old_to
    public ?int $new_from_id = null;       // new id ref to the from record
    public ?int $new_link_id = null;       // new id ref to the link record
    public ?int $new_to_id = null;         // new id ref to the to record
    public ?string $new_text_from = null;  // fixed description for new_from
    public ?string $new_text_link = null;  // fixed description for new_link
    public ?string $new_text_to = null;    // fixed description for new_to
    // to be replaced with new_text_link
    public ?string $link_text = null;      // is used for fixed links such as the source for values

    /**
     * map the database fields to one change log entry to this log object
     *
     * @param array|null $db_row with the data directly from the database
     * @param string $id_fld the name of the id field as set in the child class
     * @return bool true if a change log entry is found
     */
    function row_mapper(?array $db_row, user_message $msg, string $id_fld = ''): bool
    {
        $result = parent::row_mapper($db_row, $msg, self::FLD_ID);
        if ($result) {
            $this->table_id = $db_row[self::FLD_TABLE_ID];
            $this->set_time_str($db_row[self::FLD_TIME]);
            $this->old_text_from = $db_row[self::FLD_OLD_FROM_TEXT];
            $this->old_from_id = $db_row[self::FLD_OLD_FROM_ID];
            $this->old_text_link = $db_row[self::FLD_OLD_LINK_TEXT];
            $this->old_link_id = $db_row[self::FLD_OLD_LINK_ID];
            $this->old_text_to = $db_row[self::FLD_OLD_TO_TEXT];
            $this->old_to_id = $db_row[self::FLD_OLD_TO_ID];
            $this->new_text_from = $db_row[self::FLD_NEW_FROM_TEXT];
            $this->new_from_id = $db_row[self::FLD_NEW_FROM_ID];
            $this->new_text_link = $db_row[self::FLD_NEW_LINK_TEXT];
            $this->new_link_id = $db_row[self::FLD_NEW_LINK_ID];
            $this->new_text_to = $db_row[self::FLD_NEW_TO_TEXT];
            $this->new_to_id = $db_row[self::FLD_NEW_TO_ID];
            if (array_key_exists(self::FLD_ROW_ID, $db_row)) {
                $this->row_id = $db_row[self::FLD_ROW_ID];
            }
            // TODO Prio 3 check if not the complete user should be loaded
            $usr = new user();
            $usr->id = $db_row[user_db::FLD_ID];
            $usr->name = $db_row[user_db::FLD_NAME];
            $this->set_user($usr);
        }
        return $msg->is_ok();
    }


    /*
     * api
     */

    /**
     * add the link change fields to the api json message of one change log entry
     * the relevant link side is sent as old/new value so the frontend can show it without the db ids
     *
     * @param api_type_list|array $typ_lst configuration for the api message
     * @param user_message $msg to collect the mapping problems for the requesting user
     * @param user|null $usr the user for whom the api message should be created
     * @return array with the json fields of one link change
     */
    function api_json_array(api_type_list|array $typ_lst, user_message $msg, user|null $usr = null): array
    {
        if (is_array($typ_lst)) {
            $typ_lst = new api_type_list($typ_lst);
        }
        $vars = parent::api_json_array($typ_lst, $msg, $usr);
        $vars[json_fields::ID] = $this->id();
        $vars[json_fields::OLD_VALUE] = $this->old_text_to;
        $vars[json_fields::NEW_VALUE] = $this->new_text_to;
        return $vars;
    }

    /**
     * TODO Prio 2 make sure that always a order is defined to allow page views
     * TODO Prio 2 use always limit queries to avoid long runners
     * create an SQL statement to retrieve a change long entry for links by the changing user
     *
     * @param sql_creator $sc with the target db_type set
     * @param user $usr the id of the user sandbox object
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_by_user(sql_creator $sc, user $usr): sql_par
    {
        $qp = new sql_par(self::class);
        $qp->name .= 'user_last';
        $sc->set_class(change_link::class);

        $sc->set_name($qp->name);
        $sc->set_usr($usr->id);
        $sc->set_fields(self::FLD_NAMES);
        $sc->set_join_fields(array(user_db::FLD_NAME), user::class);

        $sc->add_where(user_db::FLD_ID, $usr->id);
        $sc->set_order(self::FLD_ID, sql::ORDER_DESC);
        $qp->sql = $sc->sql();
        $qp->par = $sc->get_par();
        return $qp;
    }

    function load_sql_by_table(sql_db $db_con, int $table_id): sql_par
    {
        $qp = new sql_par(self::class);
        $qp->name .= 'table';
        $db_con->set_class(change_link::class);

        $fields = [];
        $values = [];
        $fields[] = self::FLD_TABLE_ID;
        $values[] = $table_id;

        if ($this->old_from_id > 0) {
            $qp->name .= '_old_from';
            $fields[] = self::FLD_OLD_FROM_ID;
            $values[] = $this->old_from_id;
        }
        if ($this->old_to_id > 0) {
            $qp->name .= '_old_to';
            $fields[] = self::FLD_OLD_TO_ID;
            $values[] = $this->old_to_id;
        }
        if ($this->new_from_id > 0) {
            $qp->name .= '_new_from';
            $fields[] = self::FLD_NEW_FROM_ID;
            $values[] = $this->new_from_id;
        }
        if ($this->new_to_id > 0) {
            $qp->name .= '_new_to';
            $fields[] = self::FLD_NEW_TO_ID;
            $values[] = $this->new_to_id;
        }

        $db_con->set_name($qp->name);
        $db_con->set_usr($this->get_user()->id);
        $db_con->set_fields(self::FLD_NAMES);
        $db_con->set_join_fields(array(user_db::FLD_NAME), user::class);

        $db_con->set_where_text($db_con->where_par($fields, $values));
        $db_con->set_order(self::FLD_ID, sql::ORDER_DESC);
        $qp->sql = $db_con->select_by_set_id();
        $qp->par = $db_con->get_par();

        return $qp;
    }

    /**
     * get the last link changed by a user
     * TODO Prio 1 check the permission of the view user
     * @param user $usr the user
     * @param user_message $msg
     * @return int
     */
    function load_last_by_user(user $usr, user_message $msg): int
    {
        global $db_con;
        $qp = $this->load_sql_by_user($db_con->sql_creator(), $usr);
        return $this->load($qp, $msg);
    }

    // functions used utils each call is done with the object instead of the id

    /**
     * reload the full user object of this change log link from the database based on the user id
     * @param user_message $msg to collect any problem that happens while loading the user
     * @return void
     */
    private function set_usr(user_message $msg): void
    {
        log_debug('user_log_link->set_usr for ' . $this->get_user()->dsp_id());
        if ($this->get_user() != null) {
            $usr = new user;
            $usr->load_by_id($this->get_user()->id, $msg);
            $this->set_user($usr);
            log_debug('user_log_link->set_usr got ' . $this->get_user()->name);
        }
    }

    /**
     * load the name of the changed word to show it in the change log
     * @param int $id the database id of the word that has been changed
     * @param user_message $msg to collect any problem while loading the user and the word
     * @return string the name of the word or an empty string if the id is not set
     */
    private function word_name(int $id, user_message $msg): string
    {
        log_debug('user_log_link->word_name for ' . $id);
        $result = '';
        if ($id > 0) {
            $this->set_usr($msg);
            $wrd = new word($this->get_user());
            $wrd->load_by_id($id, $msg);
            $result = $wrd->name();
            log_debug('user_log_link->word_name got ' . $result);
        }
        return $result;
    }


    /**
     * display the last change related to one object (word, formula, value, verb, ...)
     * mainly used for testing
     * @param user_message $msg to collect any problem while loading and mapping the last change
     * @param bool $ex_time true to exclude the change time from the returned text
     * @return string the human-readable text of the last change
     */
    function dsp_last(user_message $msg, bool $ex_time = false): string
    {

        global $db_con;
        $result = '';

        //$this->add_table();

        $db_type = $db_con->get_class();
        $qp = $this->load_sql_by_table($db_con, $this->table_id);
        $db_row = $db_con->get1($qp, $msg);
        if ($db_row !== false and $db_row !== null and $db_row !== []) {
            $this->row_mapper($db_row, $msg);
            if (!$ex_time) {
                $result .= $db_row[self::FLD_TIME] . ' ';
            }
            if ($db_row[user_db::FLD_NAME] <> '') {
                $result .= $db_row[user_db::FLD_NAME] . ' ';
            }
            if ($db_row[self::FLD_NEW_FROM_TEXT] <> '' and $db_row[self::FLD_NEW_TO_TEXT] <> '') {
                $result .= 'linked ' . $db_row[self::FLD_NEW_FROM_TEXT] . ' to ' . $db_row[self::FLD_NEW_TO_TEXT];
            } elseif ($db_row[self::FLD_OLD_FROM_TEXT] <> '' and $db_row[self::FLD_OLD_TO_TEXT] <> '') {
                $result .= 'unlinked ' . $db_row[self::FLD_OLD_FROM_TEXT] . ' from ' . $db_row[self::FLD_OLD_TO_TEXT];
            }
        }
        // restore the type before saving the log
        $db_con->set_class($db_type);
        return $result;
    }

    /**
     * similar to add_link, but additional fix the references as a text for fast displaying
     * @param user_message $msg ok or the error message for the user with the suggested solution
     * $link_text is used for fixed links such as the source for values
     */
    function add(user_message $msg): bool
    {
        log_debug('do "' . $this->action() . '" of "' . $this->table() . '" for user ' . $this->get_user()->dsp_id());

        global $db_con;
        $lib = new library();

        // set the table specific references
        log_debug('set fields');
        if ($this->table() == change_tables::WORD
            or $this->table() == change_tables::TRIPLE) {
            if ($this->action() == change_actions::ADD or $this->action() == change_actions::UPDATE) {
                if ($this->new_from != null and $this->new_link != null and $this->new_to != null) {
                    $this->new_text_from = $this->new_from->name();
                    $this->new_text_link = $this->new_link->name();
                    $this->new_text_to = $this->new_to->name();
                    $this->new_from_id = $this->new_from->id();
                    $this->new_link_id = $this->new_link->id();
                    $this->new_to_id = $this->new_to->id();
                } else {
                    log_err_msg('Object(s) missing when trying to log a triple add action', $msg);
                }
            }
            if ($this->action() == change_actions::DELETE or $this->action() == change_actions::UPDATE) {
                if ($this->old_from != null and $this->old_link != null and $this->old_to != null) {
                    $this->old_text_from = $this->old_from->name();
                    $this->old_text_link = $this->old_link->name();
                    $this->old_text_to = $this->old_to->name();
                    $this->old_from_id = $this->old_from->id();
                    $this->old_link_id = $this->old_link->id();
                    $this->old_to_id = $this->old_to->id();
                } else {
                    log_err_msg('Object(s) missing when trying to log a triple del action', $msg);
                }
            }
        }
        if ($this->table() == change_tables::REF) {
            if ($this->action() == change_actions::ADD or $this->action() == change_actions::UPDATE) {
                if ($this->new_from != null and $this->new_link != null and $this->new_to != null) {
                    $this->new_text_from = $this->new_from->name();
                    $this->new_text_link = $this->new_link->name();
                    $this->new_text_to = $this->new_to->get_external_key();
                    $this->new_from_id = $this->new_from->id();
                    $this->new_link_id = $this->new_link->id();
                    $this->new_to_id = $this->new_to->id();
                } else {
                    log_err_msg('Object(s) missing when trying to log a ref add action', $msg);
                }
            }
            if ($this->action() == change_actions::DELETE or $this->action() == change_actions::UPDATE) {
                if ($this->old_from != null and $this->old_link != null and $this->old_to != null) {
                    $this->old_text_from = $this->old_from->name();
                    $this->old_text_link = $this->old_link->name();
                    $this->old_text_to = $this->old_to->get_external_key();
                    $this->old_from_id = $this->old_from->id();
                    $this->old_link_id = $this->old_link->id();
                    $this->old_to_id = $this->old_to->id();
                } else {
                    log_err_msg('Object(s) missing when trying to log a ref del action', $msg);
                }
            }
        }
        if ($this->table() == change_tables::VIEW_LINK
            or $this->table() == change_tables::FORMULA_LINK) {
            if ($this->action() == change_actions::ADD or $this->action() == change_actions::UPDATE) {
                if ($this->new_from != null and $this->new_to != null) {
                    $this->new_text_from = $this->new_from->name();
                    $this->new_text_to = $this->new_to->name();
                    $this->new_from_id = $this->new_from->id();
                    $this->new_to_id = $this->new_to->id();
                } else {
                    log_err_msg('Object(s) missing when trying to log an add action', $msg);
                }
            }
            if ($this->action() == change_actions::DELETE or $this->action() == change_actions::UPDATE) {
                if ($this->old_from != null and $this->old_to != null) {
                    $this->old_text_from = $this->old_from->name();
                    $this->old_text_to = $this->old_to->name();
                    $this->old_from_id = $this->old_from->id();
                    $this->old_to_id = $this->old_to->id();
                } else {
                    log_err_msg('Object(s) missing when trying to log an del action', $msg);
                }
            }
        }
        log_debug('set fields done');

        $db_type = $db_con->get_class();
        $db_con->set_class(change_link::class);
        $db_con->set_usr($this->get_user()->id);
        $sc = $db_con->sql_creator();
        $qp = $this->sql_insert_log($sc, $msg);
        $log_id = 0;
        if ($db_con->insert($qp, 'insert log link ' . $this->dsp_id(), $msg)) {
            $log_id = $msg->get_row_id();
        }

        if ($log_id <= 0) {
            // write the error message in steps to get at least some message if the parameters causes an additional the error
            $func_name = 'user_log_link->add';
            $msg_text = 'Insert to change log failed';
            $traceback = (new Exception)->getTraceAsString();
            log_fatal($msg_text, $func_name, '', $traceback, $this->get_user());
            $msg_description = $msg_text . ' with ' . $this->dsp_id();
            log_fatal($msg_text, $func_name, $msg_description, $traceback, $this->get_user());
            $result = False;
        } else {
            $this->id = $log_id;
            $result = True;
        }
        // restore the type before saving the log
        $db_con->set_class($db_type);

        log_debug($lib->dsp_bool($result));
        return $result;
    }


    /*
     * debug
     */

    /**
     * @return string with the unique log entry description for debugging
     */
    function dsp_id(): string
    {
        $result = '';

        if ($this->get_user() != null) {
            $result .= 'user_log_link for user ' . $this->get_user()->dsp_id();
        }
        $result .= ' action ' . $this->action() . ' (' . $this->action_id . ')';
        $result .= ' table ' . $this->table() . ' (' . $this->table_id . ')';
        if (isset($this->old_from)) {
            $result .= ' from old ' . $this->old_from->dsp_id();
        }
        if (isset($this->old_link)) {
            $result .= ' link old ' . $this->old_link->dsp_id();
        }
        if (isset($this->old_to)) {
            $result .= ' to old ' . $this->old_to->dsp_id();
        }
        if (isset($this->new_from)) {
            $result .= ' from new ' . $this->new_from->dsp_id();
        }
        if (isset($this->new_link)) {
            $result .= ' link new ' . $this->new_link->dsp_id();
        }
        if (isset($this->new_to)) {
            $result .= ' to new ' . $this->new_to->dsp_id();
        }

        return $result;
    }


    /*
     * sql write
     */

    /**
     * create the sql statement to add a log link entry to the database
     *
     * @param sql_creator $sc with the target db_type set
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @param sandbox_link|null $sbx the sandbox link object used to get the sql parameter names e.g. "_from_phrase_id" instead of "_new_from_id"
     * @return sql_par the SQL insert statement, the name of the SQL statement, and the parameter list
     */
    function sql_insert_link(
        sql_creator   $sc,
        sql_type_list $sc_par_lst,
        user_message  $msg,
        ?sandbox_link $sbx = null
    ): sql_par
    {
        $lib = new library();

        $fvt_lst = $this->db_field_values_link_types($sc, $sc_par_lst, $sbx);
        $fld_lst_all = $this->db_fields();
        $ext = sql::NAME_SEP . $lib->sql_field_ext($fvt_lst, $fld_lst_all, $msg);

        $sc_par_lst->add(sql_type::INSERT);
        // do not use the user extension for the change table name
        $sc_par_lst_chg = $sc_par_lst->remove(sql_type::USER);
        $qp = $sc->sql_par($this::class, $sc_par_lst_chg);
        $sc->set_class($this::class, $sc_par_lst_chg);
        if ($sc_par_lst->is_list_tbl()) {
            $lib = new library();
            $qp->name = $lib->class_to_name($this::class);
        }
        $qp->name .= $ext;
        // the old and the new ids use the same number of fields, so without the extension
        // the prepared statement of an add would be used for a delete;
        // the to id, because the from can be missing, and not only > 0, because the id of a triple is negative
        if ($sbx == null and $this->old_to_id != 0) {
            $qp->name .= sql::NAME_SEP . self::FLD_OLD_TO_ID;
        }
        $sc->set_name($qp->name);
        $qp->sql = $sc->create_sql_insert($fvt_lst, $sc_par_lst);
        $qp->par = $fvt_lst->values();

        return $qp;
    }


    /*
     * sql write fields
     */

    /**
     * get a list of all database fields to log am link
     * list must be corresponding to the db_values fields
     *
     * @param sql_creator $sc with the target db_type set
     * @param sql_type_list $sc_par_lst the parameters for the sql statement creation
     * @param sandbox_link|null $sbx the sandbox link object used to get the sql parameter names e.g. "_from_phrase_id" instead of "_new_from_id"
     * @return sql_par_field_list list of the database field names
     */
    function db_field_values_link_types(
        sql_creator   $sc,
        sql_type_list $sc_par_lst,
        ?sandbox_link $sbx
    ): sql_par_field_list
    {
        $fvt_lst = new sql_par_field_list();
        $fvt_lst->add_field(user_db::FLD_ID, $this->get_user()->id, user_db::FLD_ID_SQL_TYP);
        $fvt_lst->add_field(change_action::FLD_ID, $this->action_id, type_object::FLD_ID_SQL_TYP);
        $fvt_lst->add_field(change_table::FLD_ID, $this->table_id, type_object::FLD_ID_SQL_TYP);

        // old text
        if ($this->old_text_from !== null) {
            $fvt_lst->add_field(self::FLD_OLD_FROM_TEXT, $this->old_text_from, $sc->get_sql_par_type($this->old_text_from));
        }
        if ($this->old_text_link !== null) {
            $fvt_lst->add_field(self::FLD_OLD_LINK_TEXT, $this->old_text_link, $sc->get_sql_par_type($this->old_text_link));
        }
        if ($this->old_text_to !== null) {
            $fvt_lst->add_field(self::FLD_OLD_TO_TEXT, $this->old_text_to, $sc->get_sql_par_type($this->old_text_to));
        }

        // new text
        if ($this->new_text_from !== null) {
            $fvt_lst->add_field(self::FLD_NEW_FROM_TEXT, $this->new_text_from, $sc->get_sql_par_type($this->new_text_from));
        }
        if ($this->new_text_link !== null) {
            $fvt_lst->add_field(self::FLD_NEW_LINK_TEXT, $this->new_text_link, $sc->get_sql_par_type($this->new_text_link));
        }
        if ($this->new_text_to !== null) {
            $fvt_lst->add_field(self::FLD_NEW_TO_TEXT, $this->new_text_to, $sc->get_sql_par_type($this->new_text_to));
        }

        // old id
        if ($this->old_from_id != 0) {
            $fvt_lst->add_field(self::FLD_OLD_FROM_ID, $this->old_from_id, sql_par_type::INT);
        }
        if ($this->old_link_id != 0) {
            $fvt_lst->add_field(self::FLD_OLD_LINK_ID, $this->old_link_id, sql_par_type::INT);
        }
        if ($this->old_to_id != 0) {
            $fvt_lst->add_field(self::FLD_OLD_TO_ID, $this->old_to_id, sql_par_type::INT);
        }

        // new id
        if ($this->new_from_id != 0) {
            $par_name = '';
            if ($sbx != null) {
                $par_name = sql::PAR_PREFIX . $sbx->from_field();
            }
            $fvt_lst->add_field(self::FLD_NEW_FROM_ID, $this->new_from_id, sql_par_type::INT, null, $par_name);
        } else {
            if ($sbx != null and $sbx->is_excluded() and !$sc_par_lst->is_delete()) {
                $par_name = '_' . $sbx->from_field();
                $fvt_lst->add_field(self::FLD_NEW_FROM_ID, $this->new_from_id, sql_par_type::INT, null, $par_name);
            }
        }
        if ($this->new_link_id != 0) {
            $par_name = '';
            if ($sbx != null) {
                $par_name = sql::PAR_PREFIX . $sbx->type_field();
            }
            $fvt_lst->add_field(self::FLD_NEW_LINK_ID, $this->new_link_id, sql_par_type::INT, null, $par_name);
        } else {
            if ($sbx != null and $sbx->is_excluded() and !$sc_par_lst->is_delete()) {
                $par_name = '_' . $sbx->type_field();
                $fvt_lst->add_field(self::FLD_NEW_LINK_ID, $this->new_link_id, sql_par_type::INT, null, $par_name);
            }
        }
        if ($this->new_to_id != 0) {
            $par_name = '';
            if ($sbx != null) {
                $par_name = sql::PAR_PREFIX . $sbx->to_field();
            }
            $fvt_lst->add_field(self::FLD_NEW_TO_ID, $this->new_to_id, sql_par_type::INT, null, $par_name);
        } else {
            if ($sbx != null and $sbx->is_excluded() and !$sc_par_lst->is_delete()) {
                $par_name = '_' . $sbx->to_field();
                $fvt_lst->add_field(self::FLD_NEW_TO_ID, $this->new_to_id, sql_par_type::INT, null, $par_name);
            }
        }

        $par_name = '';
        if ($sbx != null) {
            if ($sc_par_lst->is_insert_part() and !$sc_par_lst->is_usr_tbl()) {
                $par_name = sql::PAR_NEW_ID_PREFIX . $sbx->id_field();
            } else {
                $par_name = '_' . $sbx->id_field();
            }
        }
        $fvt_lst->add_field(self::FLD_ROW_ID, $this->row_id, sql_par_type::INT, null, $par_name);
        return $fvt_lst;
    }

    /**
     * get a list of all database fields
     * list must be corresponding to the db_values fields
     *
     * @return array list of the database field names
     */
    function db_fields(): array
    {
        $sql_fields = array();
        $sql_fields[] = user_db::FLD_ID;
        $sql_fields[] = change_action::FLD_ID;
        $sql_fields[] = change_table::FLD_ID;

        if ($this->old_text_from !== null) {
            $sql_fields[] = self::FLD_OLD_FROM_TEXT;
        }
        if ($this->old_text_link !== null) {
            $sql_fields[] = self::FLD_OLD_LINK_TEXT;
        }
        if ($this->old_text_to !== null) {
            $sql_fields[] = self::FLD_OLD_TO_TEXT;
        }

        if ($this->new_text_from !== null) {
            $sql_fields[] = self::FLD_NEW_FROM_TEXT;
        }
        if ($this->new_text_link !== null) {
            $sql_fields[] = self::FLD_NEW_LINK_TEXT;
        }
        if ($this->new_text_to !== null) {
            $sql_fields[] = self::FLD_NEW_TO_TEXT;
        }

        if ($this->old_from_id > 0) {
            $sql_fields[] = self::FLD_OLD_FROM_ID;
        }
        if ($this->old_link_id > 0) {
            $sql_fields[] = self::FLD_OLD_LINK_ID;
        }
        if ($this->old_to_id > 0) {
            $sql_fields[] = self::FLD_OLD_TO_ID;
        }

        if ($this->new_from_id > 0) {
            $sql_fields[] = self::FLD_NEW_FROM_ID;
        }
        if ($this->new_link_id > 0) {
            $sql_fields[] = self::FLD_NEW_LINK_ID;
        }
        if ($this->new_to_id > 0) {
            $sql_fields[] = self::FLD_NEW_TO_ID;
        }

        $sql_fields[] = self::FLD_ROW_ID;
        return $sql_fields;
    }

    /**
     * get a list of database field values that have been updated
     *
     * @return array list of the database field values
     */
    function db_values(): array
    {
        $sql_values = array();
        $sql_values[] = $this->get_user()->id;
        $sql_values[] = $this->action_id;
        $sql_values[] = $this->table_id;

        if ($this->old_text_from !== null) {
            $sql_values[] = $this->old_text_from;
        }
        if ($this->old_text_link !== null) {
            $sql_values[] = $this->old_text_link;
        }
        if ($this->old_text_to !== null) {
            $sql_values[] = $this->old_text_to;
        }

        if ($this->new_text_from !== null) {
            $sql_values[] = $this->new_text_from;
        }
        if ($this->new_text_link !== null) {
            $sql_values[] = $this->new_text_link;
        }
        if ($this->new_text_to !== null) {
            $sql_values[] = $this->new_text_to;
        }

        if ($this->old_from_id > 0) {
            $sql_values[] = $this->old_from_id;
        }
        if ($this->old_link_id > 0) {
            $sql_values[] = $this->old_link_id;
        }
        if ($this->old_to_id > 0) {
            $sql_values[] = $this->old_to_id;
        }

        if ($this->new_from_id > 0) {
            $sql_values[] = $this->new_from_id;
        }
        if ($this->new_link_id > 0) {
            $sql_values[] = $this->new_link_id;
        }
        if ($this->new_to_id > 0) {
            $sql_values[] = $this->new_to_id;
        }

        $sql_values[] = $this->row_id;
        return $sql_values;
    }


}