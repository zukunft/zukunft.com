<?php

/*

    model/user/user_list.php - a list of users
    ------------------------

    TODO Prio 2 base this list on ListOfIdObjects to avoid repeating e.g. of the is_empty function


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

namespace Zukunft\ZukunftCom\main\php\cfg\user;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;

include_once paths::DB . 'sql.php';
include_once paths::DB . 'sql_creator.php';
include_once paths::DB . 'sql_db.php';
include_once paths::DB . 'sql_par.php';
include_once paths::DB . 'sql_par_type.php';
include_once paths::MODEL_CONST . 'def.php';
//include_once paths::MODEL_FORMULA . 'formula.php';
//include_once paths::MODEL_REF . 'ref.php';
//include_once paths::MODEL_REF . 'source.php';
include_once paths::MODEL_USER . 'user.php';
include_once paths::MODEL_USER . 'user_profile.php';
//include_once paths::MODEL_VALUE . 'value_base.php';
//include_once paths::MODEL_VALUE . 'value.php';
//include_once paths::MODEL_VALUE . 'value_time.php';
//include_once paths::MODEL_VALUE . 'value_text.php';
//include_once paths::MODEL_VALUE . 'value_geo.php';
//include_once paths::MODEL_VIEW . 'view.php';
//include_once paths::MODEL_WORD . 'triple.php';
//include_once paths::MODEL_WORD . 'word.php';
include_once paths::SHARED_CONST . 'users.php';
include_once paths::SHARED_ENUM . 'messages.php';
include_once paths::SHARED_ENUM . 'user_profiles.php';
include_once paths::SHARED_TYPES . 'api_type_list.php';
include_once paths::SHARED . 'library.php';
include_once paths::SHARED_CONST_FIELDS . 'fields.php';

use Zukunft\ZukunftCom\main\php\cfg\const\def;
use Zukunft\ZukunftCom\main\php\cfg\db\sql;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par_type;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\enum\user_profiles;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\types\api_type_list;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;

// TODO Prio 2 base it on the base_list object or ListOfIdNamedCodeObjects
class user_list
{
    // internal db field name to count the changes by on user
    const string FLD_CHANGES = 'changes';

    public ?array $lst = null;  // the list of users
    public array $code_id_hash = [];
    private user $usr;          // the person who wants to see the user list e.g. an admin user


    /*
     * construct and map
     */

    /**
     * always set the user because a link list is always user-specific
     * @param user|null $usr the user who requested to see e.g. the formula links
     */
    function __construct(?user $usr = null)
    {
        if ($usr != null) {
            $this->set_user($usr);
        }
    }


    /*
     * set and get
     */

    function lst(): ?array
    {
        return $this->lst;
    }

    /*
     * load
     */

    /**
     * set the SQL query parameters to load a list of figure objects
     * @param sql_creator $sc with the target db_type set
     * @param string $query_name the name extension to make the query name unique
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    private function load_sql(sql_creator $sc, string $query_name): sql_par
    {
        $qp = new sql_par(self::class);
        $qp->name .= $query_name;

        $sc->set_class(user::class);
        $sc->set_name($qp->name);

        $sc->set_usr($this->get_user()->id);
        $sc->set_fields(user_db::FLD_NAMES_LIST);
        return $qp;
    }

    /**
     * create an SQL statement to retrieve a user list by the id from the database
     *
     * @param sql_creator $sc with the target db_type set
     * @param array $ids list of user ids that should be loaded
     * @param int $limit the number of rows to return
     * @param int $offset jump over these numbers of pages
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_by_ids(
        sql_creator $sc,
        array       $ids,
        int         $limit = 0,
        int         $offset = 0
    ): sql_par
    {
        $qp = $this->load_sql($sc, 'ids');
        $sc->add_where(user_db::FLD_ID, $ids);
        $qp->sql = $sc->sql();
        $qp->par = $sc->get_par();

        return $qp;
    }

    /**
     * create an SQL statement to retrieve a user the code id from the database
     *
     * @param sql_creator $sc with the target db_type set
     * @param string $code_id all users with this code id should be loaded
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_by_code_id(sql_creator $sc, string $code_id): sql_par
    {
        $qp = $this->load_sql($sc, 'code_id');
        $sc->add_where(fields::FLD_CODE_ID, $code_id);
        $qp->sql = $sc->sql();
        $qp->par = $sc->get_par();

        return $qp;
    }

    /**
     * create an SQL statement to retrieve all users that
     * have the given profile level or higher
     * e.g. loading the admin includes the system user
     *
     * @param sql_creator $sc with the target db_type set
     * @param int $profile_id list of user that has at least this profile level
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_by_profile_and_higher(sql_creator $sc, int $profile_id): sql_par
    {
        $qp = $this->load_sql($sc, 'profiles');
        $sc->set_join_fields(
            array(user_profile::FLD_LEVEL),
            user_profile::class,
            user_db::FLD_PROFILE,
            user_profile::FLD_ID);
        $sc->add_where(user_profile::FLD_LEVEL, $profile_id, sql_par_type::INT_HIGHER, sql_db::LNK_TBL);
        $qp->sql = $sc->sql();
        $qp->par = $sc->get_par();

        return $qp;
    }

    /**
     * create an SQL statement to retrieve all users that have changed something,
     * each with the total number of sandbox rows, ordered by the most active first
     * i.e. this answers "who has changed the most" and returns a list of users
     * the row count is the same one used by load_sql_count_user_rows, only the
     * where and order differ: here all users with at least one change are kept
     *
     * @param sql_creator $sc with the target db_type set
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_count_changes(sql_creator $sc): sql_par
    {
        $sub_sql = '(' . $this->load_sql_count_sum($this->load_sql_count_all_rows()) . ')';
        $qp = $this->load_sql($sc, 'count_changes');
        $sc->set_join_sql($sub_sql, array(self::FLD_CHANGES), user_db::FLD_ID);
        $sc->add_where(self::FLD_CHANGES, '', sql_par_type::NOT_NULL, sql_db::LNK_TBL);
        $sc->set_order(self::FLD_CHANGES, sql::ORDER_DESC, sql_db::LNK_TBL);
        $qp->sql = $sc->sql();
        $qp->par = $sc->get_par();

        return $qp;
    }

    /**
     * create an SQL statement to count all sandbox rows one given user has,
     * i.e. this answers "does this user still have any sandbox rows" for a single user
     * a count of zero means the uses_sandbox flag can be switched off again
     * the row count is the same one used by load_sql_count_changes, only the
     * where and order differ: here the result is limited to the passed user id
     *
     * @param sql_creator $sc with the target db_type set
     * @param int $user_id the id of the user whose sandbox rows should be counted
     * @return sql_par the SQL statement, the name of the SQL statement, and the parameter list
     */
    function load_sql_count_user_rows(sql_creator $sc, int $user_id): sql_par
    {
        $sub_sql = '(' . $this->load_sql_count_sum($this->load_sql_count_all_rows()) . ')';
        $qp = $this->load_sql($sc, 'count_user_rows');
        $sc->set_join_sql($sub_sql, array(self::FLD_CHANGES), user_db::FLD_ID);
        $sc->add_where(user_db::FLD_ID, $user_id);
        $qp->sql = $sc->sql();
        $qp->par = $sc->get_par();

        return $qp;
    }

    /**
     * count the user sandbox rows the given user has across all user_* overlay tables
     * e.g. to check if the uses_sandbox flag can be switched off after a row has been removed
     *
     * @param sql_db $db_con the database connection used to count the rows
     * @param int $user_id the id of the user whose sandbox rows should be counted
     * @param user_message $msg to enrich with problems and suggested solutions
     * @return int the number of user sandbox rows the user has, zero if none is left
     */
    function count_user_rows(sql_db $db_con, int $user_id, user_message $msg): int
    {
        $qp = $this->load_sql_count_user_rows($db_con->sql_creator(), $user_id);
        $db_row = $db_con->get1($qp, $msg);
        $count = 0;
        if (is_array($db_row)) {
            $count = (int)($db_row[self::FLD_CHANGES] ?? 0);
        }
        return $count;
    }

    /**
     * count the sandbox rows a user has per user across all user_* overlay tables
     * the tables are taken from the def::SANDBOX_CLASSES list of classes that use the
     * user sandbox, so a new sandbox table is included automatically once it is added
     * there (unlike DB_TABLE_CLASSES_DESC_DEPENDING, which also holds the non-sandbox
     * type tables and only marks the user overlay for the truncate order)
     * TODO Prio 1 add the prime, big and geo sub-tables of the value and result overlays
     *
     * @return string the union of the per-table user row counts across all user_* tables
     */
    private function load_sql_count_all_rows(): string
    {
        $sql_lst = [];
        foreach (def::SANDBOX_CLASSES as $class) {
            $sql_lst[] = $this->load_sql_count_rows($class);
        }
        $sql = implode(' ' . sql::UNION . ' ', $sql_lst);
        return $sql;
    }

    /**
     * count the sandbox rows of one user_* overlay table per user
     * uses COUNT(*) so only the table name is needed and no object must be created
     *
     * @param string $class the class of a sandbox object with a user overlay table
     * @return string the SQL to count the sandbox rows per user of one user_* table
     */
    private function load_sql_count_rows(string $class): string
    {
        $tbl = sql_db::TBL_USER_PREFIX . library::class_to_name($class) . sql_db::TABLE_EXTENSION;
        $sql = sql::SELECT . ' ' . user_db::FLD_ID . ',';
        $sql .= ' ' . sql::FUNCTION_COUNT . ' (*) ' . sql::AS . ' ' . self::FLD_CHANGES;
        $sql .= ' ' . sql::FROM . ' ' . $tbl;
        $sql .= ' ' . sql::GROUP_BY . ' ' . user_db::FLD_ID;
        return $sql;
    }

    /**
     * wrap the per-table union of user row counts into one sum per user
     * shared by load_sql_count_changes and load_sql_count_user_rows
     *
     * @param string $count_all_sql the union of the per-table user row counts
     * @return string the SQL that sums the row counts per user
     */
    private function load_sql_count_sum(string $count_all_sql): string
    {
        $sql = sql::SELECT . ' ' . sql_db::GRP_TBL . '.' . user_db::FLD_ID . ',';
        $sql .= ' ' . sql::FUNCTION_SUM . ' (' . sql_db::GRP_TBL . '.' . self::FLD_CHANGES . ') ' . sql::AS . ' ' . self::FLD_CHANGES;
        $sql .= ' ' . sql::FROM . ' ( ' . $count_all_sql . ') ' . sql_db::GRP_TBL;
        $sql .= ' ' . sql::GROUP_BY . ' ' . user_db::FLD_ID;
        return $sql;
    }

    /**
     * load this list of user
     * @param sql_db $db_con the database link as a parameter to load the system users at program start
     * @param sql_par $qp the SQL statement, the unique name of the SQL statement and the parameter list
     * @param user_message $msg to collect the load warnings for the user
     * @return bool true if at least one user has been loaded
     */
    private function load(sql_db $db_con, sql_par $qp, user_message $msg): bool
    {
        $result = false;

        // the list has the ip and the email, which the read user cannot read
        $db_con->use_role(sql_db::ROLE_WRITE);
        $db_rows = $db_con->get($qp, $msg, 'user list');
        if ($db_rows != null) {
            foreach ($db_rows as $db_row) {
                $usr = new user();
                $row_msg = new user_message($msg->usr); // a buffer per row, merged below, see docs/llm/dependent-errors.md
                if ($usr->row_mapper($db_row, $row_msg)) {
                    $this->lst[] = $usr;
                    $result = true;
                }
                $msg->merge($row_msg);
            }
            $this->set_hash();
        }

        return $result;
    }

    /**
     * load a list of users by the id
     *
     * @param sql_db $db_con the database link as a parameter to load the system users at program start
     * @param array $ids list of user ids that should be loaded
     * @return bool true if at least one user found
     */
    function load_by_ids(sql_db $db_con, array $ids, user_message $msg): bool
    {
        $qp = $this->load_sql_by_ids($db_con->sql_creator(), $ids);
        return $this->load($db_con, $qp, $msg);
    }

    /**
     * load a list of users by the id
     *
     * @param sql_db $db_con the database link as a parameter to load the system users at program start
     * @param string $code_id list of user ids that should be loaded
     * @return bool true if at least one user found
     */
    function load_by_code_id(sql_db $db_con, string $code_id, user_message $msg): bool
    {
        $qp = $this->load_sql_by_code_id($db_con->sql_creator(), $code_id);
        return $this->load($db_con, $qp, $msg);
    }

    /**
     * load all users that have the given profile level or higher
     * e.g. loading the admin includes the system user
     *
     * @param sql_db $db_con the database link as a parameter to load the system users at program start
     * @param int $profile_id list of user that has at least this profile level
     * @return bool true if at least one user found
     */
    function load_by_profile_and_higher(sql_db $db_con, int $profile_id, user_message $msg): bool
    {
        $qp = $this->load_sql_by_profile_and_higher($db_con->sql_creator(), $profile_id);
        return $this->load($db_con, $qp, $msg);
    }


    /*
     * set and get
     */

    /**
     * set the user of the user sandbox object
     *
     * @param user $usr the person who wants to access the user list
     * @return void
     */
    function set_user(user $usr): void
    {
        $this->usr = $usr;
    }

    /**
     * @return user the person who wants to see the user list
     */
    function get_user(): user
    {
        return $this->usr;
    }


    // return a list of all users that have done at least one modification compared to the standard
    function load_active(user_message $msg): array
    {
        log_debug('user_list->load_active');
        $lib = new library();

        global $db_con;

        // add a dummy user to calculate the standard results within the same loop
        $usr = new user;
        $usr->dummy_all();
        $this->lst[] = $usr;

        $qp = $this->load_sql_count_changes($db_con->sql_creator());
        $this->load($db_con, $qp, $msg);

        log_debug($lib->dsp_count($this->lst));
        return $this->lst;
    }

    function name_lst(): string
    {
        $lib = new library();
        return $lib->dsp_array($this->names());
    }

    function id_lst(): array
    {
        $result = array();
        if ($this->lst != null) {
            foreach ($this->lst as $usr) {
                $result[] = $usr->id;
            }
        }
        return $result;
    }

    function names(): array
    {
        $result = array();
        if ($this->lst != null) {
            foreach ($this->lst as $usr) {
                $result[] = $usr->name;
            }
        }
        return $result;
    }

    function emails(): array
    {
        $result = array();
        if ($this->lst != null) {
            foreach ($this->lst as $usr) {
                $result[] = $usr->email;
            }
        }
        return $result;
    }

    /**
     * fill the hash based on the code id
     */
    function set_hash(): void
    {
        $this->code_id_hash = [];
        if ($this->lst != null) {
            foreach ($this->lst as $key => $usr) {
                $this->code_id_hash[$usr->code_id] = $key;
            }
        }
    }

    /**
     * return the database row id based on the code_id
     *
     * @param string $code_id
     * @return int
     */
    function id(string $code_id): int
    {
        $result = 0;
        if ($code_id != '' and $code_id != null) {
            if (array_key_exists($code_id, $this->code_id_hash)) {
                $result = $this->code_id_hash[$code_id];
            } else {
                $lib = new library();
                log_err('User id not found for ' . $code_id . ' in ' . $lib->dsp_array($this->code_id_hash));
            }
        } else {
            log_debug('Type code id not not set');
        }
        return $result;
    }

    /**
     * return the user based on the code_id
     *
     * @param string $code_id the code id of the user
     * @return user|null
     */
    function get(string $code_id, bool $log_err = true): user|null
    {
        $result = null;
        if ($code_id != '' and $code_id != null) {
            if (array_key_exists($code_id, $this->code_id_hash)) {
                $id = $this->code_id_hash[$code_id];
                $key_lst = $this->id_pos_lst();
                $pos = $key_lst[$id];
                $result = $this->lst()[$pos];
            } else {
                if ($log_err) {
                    $lib = new library();
                    log_err('User id not found for ' . $code_id . ' in ' . $lib->dsp_array($this->code_id_hash));
                }
            }
        } else {
            log_debug('Type code id not not set');
        }
        return $result;
    }

    /**
     * create a dummy system user list for the unit tests without database connection that matches the core system user list
     */
    function load_dummy(): void
    {
        global $sys;

        $this->lst = array();
        $this->code_id_hash = array();

        $usr = new user(users::SYSTEM_NAME, users::SYSTEM_EMAIL);
        $usr->code_id = users::SYSTEM_CODE_ID;
        $usr->profile_id = $sys->typ_lst->usr_pro->id(user_profiles::SYSTEM);
        $this->lst[users::SYSTEM_ID] = $usr;
        $this->code_id_hash[users::SYSTEM_CODE_ID] = users::SYSTEM_ID;

        $usr = new user(users::SYSTEM_ADMIN_NAME, users::SYSTEM_ADMIN_EMAIL);
        $usr->code_id = users::SYSTEM_ADMIN_CODE_ID;
        $usr->profile_id = $sys->typ_lst->usr_pro->id(user_profiles::ADMIN);
        $this->lst[users::SYSTEM_ADMIN_ID] = $usr;
        $this->code_id_hash[users::SYSTEM_ADMIN_CODE_ID] = users::SYSTEM_ADMIN_ID;

        $usr = new user(users::SYSTEM_TEST_NAME, users::SYSTEM_TEST_EMAIL);
        $usr->code_id = users::SYSTEM_TEST_CODE_ID;
        $usr->profile_id = $sys->typ_lst->usr_pro->id(user_profiles::TEST);
        $this->lst[users::SYSTEM_TEST_ID] = $usr;
        $this->code_id_hash[users::SYSTEM_TEST_CODE_ID] = users::SYSTEM_TEST_ID;

        $usr = new user(users::SYSTEM_TEST_PARTNER_NAME, users::SYSTEM_TEST_PARTNER_EMAIL);
        $usr->code_id = users::SYSTEM_TEST_PARTNER_CODE_ID;
        $usr->profile_id = $sys->typ_lst->usr_pro->id(user_profiles::TEST);
        $this->lst[users::SYSTEM_TEST_PARTNER_ID] = $usr;
        $this->code_id_hash[users::SYSTEM_TEST_PARTNER_CODE_ID] = users::SYSTEM_TEST_PARTNER_ID;

        $usr = new user(users::SYSTEM_TEST_ADMIN_NAME, users::SYSTEM_TEST_ADMIN_EMAIL);
        $usr->code_id = users::SYSTEM_TEST_ADMIN_CODE_ID;
        $usr->profile_id = $sys->typ_lst->usr_pro->id(user_profiles::ADMIN);
        $this->lst[users::SYSTEM_TEST_ADMIN_ID] = $usr;
        $this->code_id_hash[users::SYSTEM_TEST_ADMIN_CODE_ID] = users::SYSTEM_TEST_ADMIN_ID;

        $usr = new user(users::SYSTEM_TEST_NORMAL_NAME, users::SYSTEM_TEST_NORMAL_EMAIL);
        $usr->code_id = users::SYSTEM_TEST_NORMAL_CODE_ID;
        $usr->profile_id = $sys->typ_lst->usr_pro->id(user_profiles::NORMAL);
        $this->lst[users::SYSTEM_TEST_NORMAL_ID] = $usr;
        $this->code_id_hash[users::SYSTEM_TEST_NORMAL_CODE_ID] = users::SYSTEM_TEST_NORMAL_ID;

    }

    /**
     * create a system user list for the
     */
    function load_fallback(): void
    {
        global $sys;

        $this->lst = array();
        $this->code_id_hash = array();

        $usr = new user(users::SYSTEM_NAME, users::SYSTEM_EMAIL);
        $usr->id = users::SYSTEM_ID;
        $usr->code_id = users::SYSTEM_CODE_ID;
        $usr->profile_id = $sys->typ_lst->usr_pro->id(user_profiles::SYSTEM);
        $this->lst[users::SYSTEM_ID] = $usr;
        $this->code_id_hash[users::SYSTEM_CODE_ID] = users::SYSTEM_ID;

        $usr = new user(users::SYSTEM_ADMIN_NAME, users::SYSTEM_ADMIN_EMAIL);
        $usr->id = users::SYSTEM_ADMIN_ID;
        $usr->code_id = users::SYSTEM_ADMIN_CODE_ID;
        $usr->profile_id = $sys->typ_lst->usr_pro->id(user_profiles::ADMIN);
        $this->lst[users::SYSTEM_ADMIN_ID] = $usr;
        $this->code_id_hash[users::SYSTEM_ADMIN_CODE_ID] = users::SYSTEM_ADMIN_ID;

    }


    /*
     * info
     */

    /**
     * @returns int the number of elements in the list
     */
    function count(): int
    {
        if ($this->lst() == null) {
            return 0;
        } else {
            return count($this->lst);
        }
    }

    /**
     * @return bool true if the list is already empty
     */
    function is_empty(): bool
    {
        $result = true;
        if ($this->lst() != null) {
            if (count($this->lst) > 0) {
                $result = false;
            }
        }
        return $result;
    }


    /*
     * modify
     */

    /**
     * add a user to the list
     *
     * @param user $usr_to_add an object with a unique database id that should be added to the list
     * @param bool $allow_duplicates set it to true if duplicate db id should be allowed
     * @returns user_message if adding failed or something is strange, the messages for the user with the suggested solutions
     */
    function add(
        user $usr_to_add,
        bool $allow_duplicates = false
    ): user_message
    {
        $msg = new user_message(); // the message IS the return value, so the caller merges it

        // check boolean first because in_array might take longer
        if ($allow_duplicates) {
            $this->add_direct($usr_to_add);
        } else {
            if ($usr_to_add->id != 0) {
                if (!in_array($usr_to_add->id, $this->id_lst())) {
                    if (!in_array($usr_to_add->name(), $this->names())) {
                        $this->add_direct($usr_to_add);
                    } else {
                        $this->report_double($usr_to_add, $msg);
                    }
                } else {
                    $this->report_double($usr_to_add, $msg);
                }
            } elseif ($usr_to_add->name() != '') {
                if (!in_array($usr_to_add->name(), $this->names())) {
                    $this->add_direct($usr_to_add);
                } else {
                    $this->report_double($usr_to_add, $msg);
                }
            } elseif ($usr_to_add->email != '') {
                if (!in_array($usr_to_add->email, $this->emails())) {
                    $this->add_direct($usr_to_add);
                } else {
                    $this->report_double($usr_to_add, $msg);
                }
            } else {
                $msg->add(msg_id::LIST_USER_INVALID,
                    [
                        msg_id::VAR_USER_NAME => $usr_to_add->dsp_id(),
                        msg_id::VAR_USER_LIST_NAME => $this->names(),
                    ]);
            }
        }
        return $msg;
    }

    /**
     * @param user $usr_to_add the user that is already an entry of this list
     * @param user_message $msg to name the double entry for the requesting user
     * @return void
     */
    private function report_double(user $usr_to_add, user_message $msg): void
    {
        $msg->add(msg_id::LIST_DOUBLE_ENTRY, [
            msg_id::VAR_NAME => $usr_to_add->name(),
            msg_id::VAR_CLASS_NAME => library::class_to_name(user::class)
        ]);
    }

    /**
     * add the user to the list without duplicate check
     * and later add the id to the id hash
     *
     * @param user $usr_to_add
     * @return void
     */
    protected function add_direct(user $usr_to_add): void
    {
        $this->lst[] = $usr_to_add;
    }


    /*
     * api
     */

    /**
     * create an array for the api json message
     *
     * @param api_type_list|array $typ_lst configuration for the api message e.g. if phrases should be included
     * @param user_message $msg to collect the mapping problems for the requesting user
     * @param user|null $usr_req the user for whom the api message should be created which can differ from the session user
     * @returns array with the json fields to create an api message
     */
    function api_json_array(api_type_list|array $typ_lst, user_message $msg, user|null $usr_req = null): array
    {
        $lst = [];
        foreach ($this->lst() ?? [] as $usr) {
            $vars = $usr->api_json_array($typ_lst, $msg, $usr_req);
            $lst[] = array_filter($vars, fn($value) => !is_null($value) && $value !== '');
        }
        return $lst;
    }


    /*
     * search
     */

    /**
     * select an item by id
     * TODO Prio 1 make the child of ListOfIdObjects and use the parent function
     *
     * @param int|string $id the unique database id of the object that should be returned
     * @return object|null the found user sandbox object or null if no id is found
     */
    function get_by_id(int|string $id): object|null
    {
        $key_lst = $this->id_pos_lst();
        if (array_key_exists($id, $key_lst)) {
            $pos = $key_lst[$id];
            return $this->lst()[$pos];
        } else {
            $lib = new library();
            log_info($id . ' not found in ' . $lib->dsp_array_keys($key_lst));
            return null;
        }
    }

    /**
     * select a user by the code id
     * TODO Prio 1 make the child of ListOfIdObjects and use the parent function
     *
     * @param string $code_id the unique database id of the object that should be returned
     * @param bool $log by default true so that missing user request are logged; switch off to get the log user
     * @return object|null the found user sandbox object or null if no id is found
     */
    function get_by_code_id(string $code_id, bool $log = true): object|null
    {
        $key_lst = $this->id_pos_lst();
        if (array_key_exists($code_id, $this->code_id_hash)) {
            $pos = $this->code_id_hash[$code_id];
            return $this->lst()[$pos];
        } else {
            if ($log) {
                $lib = new library();
                log_info($code_id . ' not found in ' . $lib->dsp_array_keys($key_lst));
            }
            return null;
        }
    }

    /**
     * TODO Prio 1 make the child of ListOfIdObjects and use the parent function
     * @returns array with all unique ids of this list with the keys within this list
     */
    protected function id_pos_lst(): array
    {
        $id_pos_lst = [];
        if (!$this->is_empty()) {
            foreach ($this->lst() as $key => $obj) {
                if (!array_key_exists($obj->id(), $id_pos_lst)) {
                    $id_pos_lst[$obj->id()] = $key;
                }
            }
        }
        return $id_pos_lst;
    }



    /*
     * save
     */

    /**
     * simple loop to save all users of the list
     * because there are probably few users to save at once
     *
     * @param user|null $usr_req the user who has request the user adding or update
     * @param user_message $msg in case of an issue the problem description what has failed and a suggested solution
     */
    function save(user_message $msg, user|null $usr_req = null): void
    {
        if ($this->is_empty()) {
            $msg->add_info_text('no users to save');
        } else {
            foreach ($this->lst() as $usr) {
                // for each item of a list an empty user_message statement should be used
                // so that an issue in one item does not prevent other item from being saved
                $msg_one = $msg->clone_reset();
                // e.g. the import of a normal user without the api, which checks the same (import::put_permitted)
                if (!$usr->import_permitted($usr_req ?? $msg->usr, $msg_one)) {
                    log_debug('save of ' . $usr->dsp_id() . ' refused');
                } elseif ($usr->excluded === true) {
                    if ($usr->id == 0 and $usr->name() != '') {
                        $usr->load_by_name($usr->name(), $msg_one);
                    }
                    $usr->del($msg, $usr_req);
                } else {
                    $usr->save_user($msg_one, $usr_req);
                }
                // collect the user message for a consolidated list for the user
                $msg->merge($msg_one);
            }
        }
    }

}