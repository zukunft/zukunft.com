<?php

/*

    model/db/db_check.php - test if the database exists and start the creation or upgrade process
    ---------------------
  
    The main sections of this object are
    - upgrade:        perform a version upgrade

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

namespace Zukunft\ZukunftCom\main\php\cfg\db;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;

include_once paths::DB . 'sql_field_type.php';
include_once paths::MODEL_COMPONENT . 'component.php';
include_once paths::MODEL_CONST . 'def.php';
include_once paths::MODEL_GROUP . 'group_db.php';
include_once paths::SERVICE . 'config.php';
include_once paths::MODEL_CONST . 'files.php';
include_once paths::MODEL_FORMULA . 'formula_list.php';
include_once paths::MODEL_GROUP . 'group.php';
include_once paths::MODEL_PHRASE . 'phrase.php';
include_once paths::MODEL_PHRASE . 'term.php';
include_once paths::MODEL_REF . 'source_type.php';
include_once paths::MODEL_RESULT . 'result_two.php';
include_once paths::MODEL_SYSTEM . 'sys_log_function.php';
include_once paths::MODEL_USER . 'user.php';
include_once paths::MODEL_USER . 'user_log.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::MODEL_USER . 'user_profile_list.php';
include_once paths::MODEL_USER . 'user_type_list.php';
include_once paths::MODEL_USER . 'user_status_list.php';
include_once paths::MODEL_VALUE . 'value.php';
include_once paths::MODEL_HELPER . 'type_object.php';
include_once paths::MODEL_VERB . 'verb.php';
include_once paths::MODEL_VERB . 'verb_db.php';
include_once paths::MODEL_VIEW . 'term_view.php';
//include_once paths::MODEL_VALUE . 'value_db.php';
include_once paths::SHARED_CONST . 'users.php';
include_once paths::MODEL_USER . 'user_db.php';
include_once paths::SHARED_ENUM . 'messages.php';
include_once paths::SHARED_ENUM . 'user_profiles.php';
include_once paths::SHARED_TYPES . 'system_time_type.php';
include_once paths::SHARED . 'library.php';
include_once paths::SHARED_CONST_FIELDS . 'fields.php';
include_once paths::SHARED_CONST_FIELDS . 'value_fields.php';
include_once paths::SHARED_CONST_FIELDS . 'group_fields.php';

use Zukunft\ZukunftCom\main\php\cfg\component\component;
use Zukunft\ZukunftCom\main\php\cfg\const\def;
use Zukunft\ZukunftCom\main\php\cfg\group\group_db;
use Zukunft\ZukunftCom\main\php\cfg\user\user_status_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user_type_list;
use Zukunft\ZukunftCom\main\php\service\config;
use Zukunft\ZukunftCom\main\php\cfg\const\files;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_list;
use Zukunft\ZukunftCom\main\php\cfg\group\group;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase;
use Zukunft\ZukunftCom\main\php\cfg\phrase\term;
use Zukunft\ZukunftCom\main\php\cfg\ref\source_type;
use Zukunft\ZukunftCom\main\php\cfg\result\result_two;
use Zukunft\ZukunftCom\main\php\cfg\system\sys_log_function;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_db;
use Zukunft\ZukunftCom\main\php\cfg\user\user_log;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\cfg\user\user_profile_list;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\cfg\value\value_db;
use Zukunft\ZukunftCom\main\php\cfg\helper\type_object;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb_db;
use Zukunft\ZukunftCom\main\php\cfg\view\term_view;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\enum\user_profiles;
use Zukunft\ZukunftCom\main\php\shared\types\system_time_type;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\value_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\group_fields;

class db_check
{

    // the start of the name of the new environment file before it replaces the old one (see switch_setup_off)
    const string ENV_TMP_PREFIX = '.env_setup_';
    // the age from which a script start repeats the consistency check: more than a day, because the daily check is part
    // of the status report (job_status_report), which names the repaired rows
    const string CHECK_MAX_AGE = '-25 hours';

    /*
     * upgrade
     */

    /**
     * read the version number from the database and compare it with the backend version
     * if the database has a lower version than the backend program start the upgrade process
     * @param sql_db $db_con the database connection object to the database that should be tested
     * @param user_message $msg to collect the messages that should be shown to the user immediately
     *                          with the user who has requested the check,
     *                          which is the virtual system user (user::system) for a system call e.g. on the program start
     * @return bool true if the database is ready to use
     */
    function db_check(sql_db $db_con, user_message $msg): bool
    {
        // the config and the version of an empty database cannot be read, so they are checked only if it has its tables
        if ($this->setup_if_empty($db_con, $msg)) {
            $this->check_version($db_con, $msg);
        }
        return $msg->is_ok();
    }

    /**
     * public, because it decides which line of the environment file is changed, so it is unit tested
     * @param array $env_lines the lines of the environment file with their line ends
     * @return array the same lines, but the line that sets DB_SETUP replaced by DB_SETUP=false
     */
    function env_lines_setup_off(array $env_lines): array
    {
        $result = [];
        foreach ($env_lines as $line) {
            // a commented line e.g. "# DB_SETUP=true" starts with the # and is kept
            if (str_starts_with(trim($line), ENV_DB_SETUP . '=')) {
                $line = ENV_DB_SETUP . '=' . ENV_DB_SETUP_OFF . PHP_EOL;
            }
            $result[] = $line;
        }
        return $result;
    }

    /**
     * public, because it decides if an empty database is filled, so it is unit tested
     * @param string $env the deployment level from the environment file (ENV_PROD, ENV_UA or ENV_DEV), empty if not set
     * @param string $setup_flag the value of DB_SETUP from the environment file, ENV_DB_SETUP_ON to allow the setup
     * @return bool true if an empty database may be set up: always in dev, in prod, test and an unknown level only if
     *              the flag is on, so that e.g. a wrong connection of a prod pod never creates a new database
     */
    function setup_allowed(string $env, string $setup_flag): bool
    {
        return ($env == ENV_DEV or $setup_flag == ENV_DB_SETUP_ON);
    }

    /**
     * public, because it decides if all data may be deleted, so it is unit tested
     * @param string $env the deployment level from the environment file (ENV_PROD, ENV_UA or ENV_DEV), empty if not set
     * @param string $db_env the deployment level that the setup has written to the config table of the database
     * @return bool true only if both are dev, so that a wrong environment file of a prod pod never allows a reset
     */
    function reset_allowed(string $env, string $db_env): bool
    {
        return ($env == ENV_DEV and $db_env == ENV_DEV);
    }

    /**
     * the check before each reset of a database, to be called before the first table is dropped or truncated
     * @param sql_db $db_con the open connection to the database that should be reset
     * @param user_message $msg to tell the user why the reset has been refused
     * @return bool true if the database may be reset
     */
    function check_reset(sql_db $db_con, user_message $msg): bool
    {
        $env = (string)getenv(ENVIRONMENT);
        $sys_msg = new user_message(user::system()); // merged below: the system user adds a missing config row
        $db_env = (string)new config()->get_db(config::ENVIRONMENT, $db_con, $sys_msg, 'get database environment');
        $msg->merge($sys_msg);
        // after a failed read get_db returns the default, which is the value of the .env, so it proves nothing
        $result = ($sys_msg->is_ok() and $this->reset_allowed($env, $db_env));
        if (!$result) {
            $msg->add(msg_id::DB_RESET_REFUSED, []);
        }
        return $result;
    }

    /**
     * upgrade the database from any version prior of 0.0.3
     * the version 0.0.3 is the first version, which has a build in upgrade process
     * @param sql_db $db_con the database connection object to the database that should be upgraded
     * @param user_message $msg to collect the messages with the user who has requested the upgrade
     */
    function db_upgrade_0_0_3(sql_db $db_con, user_message $msg): string
    {
        global $sys;

        $cfg = new config();
        $lib = new library();
        $sys->times->switch(system_time_type::DB_UPGRADE);

        // prepare to remove the time word from the values
        if ($this->db_move_time_phrase_to_group($msg)) {
            //
            $db_con->del_field($lib->class_to_name(value::class), 'time_word_id', $msg);
            $db_con->del_field('result', 'time_word_id', $msg);
        }

        $result = ''; // if empty everything has been fine; if not the message that should be shown to the user
        $process_name = 'db_upgrade_0_0_3'; // the info text that is written to the database execution log
        // TODO Prio 1 check if change has been successful
        // rename word_link to triple
        $result .= $db_con->change_table_name('word_link', 'triple', $msg);
        $result .= $db_con->change_column_name('triple', 'word_link_id', 'triple_id', $msg);
        $result .= $db_con->change_column_name('triple', 'word_link_condition_id', 'triple_condition_id', $msg);
        $result .= $db_con->change_column_name('triple', 'word_link_condition_type_id', 'triple_condition_type_id', $msg);
        $result .= $db_con->change_table_name('user_' . 'word_link', 'user_' . 'triple', $msg);
        $result .= $db_con->change_column_name('user_' . 'triple', 'word_link_id', 'user_' . 'triple_id', $msg);
        $result .= $db_con->change_table_name('view_word_link', 'view_term_link', $msg);
        $result .= $db_con->change_table_name('formula_value', 'result', $msg);
        $result .= $db_con->change_column_name('result', 'formula_group_id', 'group_id', $msg);
        $result .= $db_con->change_column_name('result', 'formula_value', 'result', $msg);
        $result .= $db_con->change_table_name('view_component', 'component', $msg);
        $result .= $db_con->change_column_name('component', 'view_component_id', component::FLD_ID, $msg);
        $result .= $db_con->change_column_name('component', 'view_component_name', 'component_name', $msg);
        $result .= $db_con->change_column_name('component', 'linked_view_component_id', 'linked_component_id', $msg);
        $result .= $db_con->change_column_name('component', 'view_component_link_type_id', 'component_link_type_id', $msg);
        $result .= $db_con->change_table_name('user_' . 'view_components', 'user_' . 'component', $msg);
        $result .= $db_con->change_column_name('user_' . 'component', 'view_component_id', component::FLD_ID, $msg);
        $result .= $db_con->change_column_name('user_' . 'component', 'view_component_name', 'component_name', $msg);
        $result .= $db_con->change_table_name('view_component_link', 'component_link', $msg);
        $result .= $db_con->change_column_name('component_link', 'view_component_id', component::FLD_ID, $msg);
        $result .= $db_con->change_table_name('user_' . 'view_component_links', 'user_' . 'component_link', $msg);
        $result .= $db_con->change_column_name('user_' . 'component_link', 'view_component_id', component::FLD_ID, $msg);
        $result .= $db_con->change_table_name('view_component_link_type', 'component_link_type', $msg);
        $result .= $db_con->change_column_name('component_link_type', 'view_component_link_id', 'component_link_id', $msg);
        $result .= $db_con->change_column_name('component_link_type', 'view_component_id', component::FLD_ID, $msg);
        $result .= $db_con->change_table_name('view_component_position_type', 'position_type', $msg);
        $result .= $db_con->change_column_name('position_type', 'view_component_position_type_id', 'position_type_id', $msg);
        //
        $result .= $db_con->change_table_name('languages_form', 'language_form', $msg);
        $result .= $db_con->add_column('user_profile', 'right_level', 'smallint', $msg);
        $result .= $db_con->add_column('user_' . 'word', 'share_type_id', 'smallint', $msg);
        $result .= $db_con->add_column('user_' . 'word', 'protect_id', 'smallint', $msg);
        $result .= $db_con->add_column('user_' . 'word', 'values', 'bigint', $msg);
        $result .= $db_con->add_column('word', 'protect_id', 'smallint', $msg);
        $result .= $db_con->add_column('user_' . 'triple', 'values', 'bigint', $msg);
        $result .= $db_con->add_column('user_' . 'triple', 'share_type_id', 'smallint', $msg);
        $result .= $db_con->add_column('user_' . 'triple', 'protect_id', 'smallint', $msg);
        $result .= $db_con->add_column('triple', 'protect_id', 'smallint', $msg);
        $result .= $db_con->add_column('triple', 'word_type_id', 'bigint', $msg);
        $result .= $db_con->add_column('user_' . 'triple', 'word_type_id', 'bigint', $msg);
        $result .= $db_con->add_column('formula', 'share_type_id', 'smallint', $msg);
        $result .= $db_con->add_column('formula', 'protect_id', 'smallint', $msg);
        $result .= $db_con->add_column('user_' . 'formula', 'protect_id', 'smallint', $msg);
        $result .= $db_con->add_column('formula', 'usage', 'bigint', $msg);
        $result .= $db_con->add_column('user_' . 'formula', 'usage', 'bigint', $msg);
        $result .= $db_con->add_column('formula_link', 'order_nbr', 'smallint', $msg);
        $result .= $db_con->add_column('formula_link', 'share_type_id', 'smallint', $msg);
        $result .= $db_con->add_column('formula_link', 'protect_id', 'smallint', $msg);
        $result .= $db_con->add_column('user_' . 'formula_link', 'share_type_id', 'smallint', $msg);
        $result .= $db_con->add_column('user_' . 'formula_link', 'protect_id', 'smallint', $msg);
        $result .= $db_con->add_column('view', 'share_type_id', 'smallint', $msg);
        $result .= $db_con->add_column('view', 'protect_id', 'smallint', $msg);
        $result .= $db_con->add_column('user_' . 'view', 'share_type_id', 'smallint', $msg);
        $result .= $db_con->add_column('user_' . 'view', 'protect_id', 'smallint', $msg);
        $result .= $db_con->add_column('component', 'share_type_id', 'smallint', $msg);
        $result .= $db_con->add_column('component', 'protect_id', 'smallint', $msg);
        $result .= $db_con->add_column('user_' . 'component', 'share_type_id', 'smallint', $msg);
        $result .= $db_con->add_column('user_' . 'component', 'protect_id', 'smallint', $msg);
        $result .= $db_con->add_column('component_link', 'share_type_id', 'smallint', $msg);
        $result .= $db_con->add_column('component_link', 'protect_id', 'smallint', $msg);
        $result .= $db_con->add_column('user_' . 'component_link', 'share_type_id', 'smallint', $msg);
        $result .= $db_con->add_column('user_' . 'component_link', 'protect_id', 'smallint', $msg);
        $result .= $db_con->add_column('values_time_series', 'share_type_id', 'smallint', $msg);
        $result .= $db_con->add_column('values_time_series', 'protect_id', 'smallint', $msg);
        $result .= $db_con->add_column('user_' . 'values_time_series', 'share_type_id', 'smallint', $msg);
        $result .= $db_con->add_column('user_' . 'values_time_series', 'protect_id', 'smallint', $msg);
        $result .= $db_con->add_column('position_type', 'code_id', 'varchar(50)', $msg);
        $result .= $db_con->add_column('source_type', 'description', 'text', $msg);
        $result .= $db_con->add_column('ref', user_db::FLD_ID, 'bigint', $msg);
        $result .= $db_con->add_column('ref', 'source_id', 'bigint', $msg);
        $result .= $db_con->add_column('ref', 'url', 'text', $msg);
        $result .= $db_con->add_column('ref', 'description', 'text', $msg);
        $result .= $db_con->add_column('user', 'description', 'text', $msg);
        $result .= $db_con->add_column('change_action', 'description', 'text', $msg);
        $result .= $db_con->add_column('language_form', 'description', 'text', $msg);
        $result .= $db_con->change_column_name('language_form', 'lanuages_id', 'language_id', $msg);
        $result .= $db_con->change_column_name('language_form', 'lanuages_form_id', 'language_form_id', $msg);
        $result .= $db_con->change_column_name('language_form', 'lanuages_form_name', 'language_form_name', $msg);
        $result .= $db_con->change_column_name('user_' . $lib->class_to_name(value::class), 'user_value', 'word_value', $msg);
        $result .= $db_con->change_column_name('values_time_series', 'value_time_serie_id', 'value_time_series_id', $msg);
        $result .= $db_con->change_column_name('ip_range', 'isactive', 'is_active', $msg);
        $result .= $db_con->change_column_name('user', 'isactive', 'is_active', $msg);
        $result .= $db_con->change_column_name('user', 'email_alternativ', 'email_alternative', $msg);
        $result .= $db_con->change_column_name('element_type', 'formula_element_type_name', 'type_name', $msg);
        $result .= $db_con->change_column_name('view', 'comment', fields::FLD_DESCRIPTION, $msg);
        $result .= $db_con->change_column_name('user_' . 'view', 'comment', fields::FLD_DESCRIPTION, $msg);
        $result .= $db_con->change_column_name('component', 'comment', fields::FLD_DESCRIPTION, $msg);
        $result .= $db_con->change_column_name('user_' . 'component', 'comment', fields::FLD_DESCRIPTION, $msg);
        $result .= $db_con->change_column_name('component_type', 'component_type_name', 'type_name', $msg);
        $result .= $db_con->change_column_name('formula_type', 'name', 'type_name', $msg);
        $result .= $db_con->change_column_name('ref_type', 'ref_type_name', 'type_name', $msg);
        $result .= $db_con->change_column_name('ref_type', 'source_type_name', 'type_name', $msg);
        $result .= $db_con->change_column_name('source', 'comment', fields::FLD_DESCRIPTION, $msg);
        $result .= $db_con->change_column_name('user_' . 'source', 'comment', fields::FLD_DESCRIPTION, $msg);
        $result .= $db_con->change_column_name('share_type', 'share_type_name', 'type_name', $msg);
        $result .= $db_con->change_column_name('protection_type', 'protection_type_name', 'type_name', $msg);
        $result .= $db_con->change_column_name('user_profile', 'user_profile_name', 'type_name', $msg);
        $result .= $db_con->change_column_name('user_profile', 'commen', fields::FLD_DESCRIPTION, $msg);
        $result .= $db_con->change_column_name('sys_log_status', 'comment', fields::FLD_DESCRIPTION, $msg);
        $result .= $db_con->change_column_name('sys_log_status', 'sys_log_status_name', 'type_name', $msg);
        $result .= $db_con->change_column_name('job_type', 'calc_and_cleanup_task_type_name', 'type_name', $msg);
        $result .= $db_con->change_column_name('user_profile', 'comment', fields::FLD_DESCRIPTION, $msg);
        $result .= $db_con->change_column_name('formula', 'protection_type_id', 'protect_id', $msg);
        $result .= $db_con->change_column_name($lib->class_to_name(value::class), 'protection_type_id', 'protect_id', $msg);
        $result .= $db_con->change_column_name('user_' . $lib->class_to_name(value::class), 'protection_type_id', 'protect_id', $msg);
        $result .= $db_con->change_column_name('values_time_series', 'protection_type_id', 'protect_id', $msg);
        $result .= $db_con->change_column_name('user_' . 'values_time_series', 'protection_type_id', 'protect_id', $msg);
        $result .= $db_con->change_column_name('result', 'source_time_word_id', 'source_time_id', $msg);
        if (!$db_con->has_column($db_con->get_table_name('triple'), 'name_generated', $msg)) {
            $result .= $db_con->change_column_name('triple', 'name', 'triple_name', $msg);
            $result .= $db_con->change_column_name('triple', 'description', 'name_given', $msg);
            $result .= $db_con->add_column('triple', 'name_generated', 'text', $msg);
            $result .= $db_con->add_column('triple', 'description', 'text', $msg);
        }
        $result .= $db_con->add_column('triple', 'values', 'bigint', $msg);
        if (!$db_con->has_column($db_con->get_table_name('user_' . 'triple'), 'name_generated', $msg)) {
            $result .= $db_con->change_column_name('user_' . 'triple', 'name', 'triple_name', $msg);
            $result .= $db_con->change_column_name('user_' . 'triple', 'description', 'name_given', $msg);
            $result .= $db_con->add_column('user_' . 'triple', 'name_generated', 'text', $msg);
            $result .= $db_con->add_column('user_' . 'triple', 'description', 'text', $msg);
        }
        $result .= $db_con->add_column('user_' . 'triple', 'values', 'bigint', $msg);
        $result .= $db_con->add_column('user_' . 'word', 'values', 'bigint', $msg);
        $result .= $db_con->add_column('view_term_link', user_db::FLD_ID, 'bigint', $msg);
        $result .= $db_con->add_column('view_term_link', 'description', 'text', $msg);
        $result .= $db_con->add_column('view_term_link', 'excluded', 'smallint', $msg);
        $result .= $db_con->add_column('view_term_link', 'share_type_id', 'smallint', $msg);
        $result .= $db_con->add_column('view_term_link', 'protect_id', 'smallint', $msg);
        $result .= $db_con->add_column('component', 'code_id', 'varchar(100)', $msg);
        $result .= $db_con->add_column('component', 'ui_msg_code_id', 'varchar(100)', $msg);
        $result .= $db_con->remove_prefix('user_profile', 'code_id', 'usr_role_');
        $result .= $db_con->remove_prefix('sys_log_status', 'code_id', 'log_status_');
        $result .= $db_con->remove_prefix('job_type', 'code_id', 'job_');
        $result .= $db_con->remove_prefix('view', 'code_id', 'dsp_');
        $result .= $db_con->remove_prefix('component_type', 'code_id', 'dsp_comp_type_');
        $result .= $db_con->remove_prefix('verb', 'code_id', 'vrb_');
        $result .= $db_con->change_code_id('verb', 'vrb_contains', 'is_part_of');
        $result .= $db_con->column_allow_null('word', 'plural', $msg);
        $result .= $db_con->column_allow_null('phrase_type', 'word_symbol', $msg);
        $result .= $db_con->column_allow_null('change_table', 'description', $msg);
        $result .= $db_con->column_allow_null('change_field', 'code_id', $msg);
        $result .= $db_con->column_allow_null('view', fields::FLD_DESCRIPTION, $msg);
        $result .= $db_con->column_allow_null('component_type', 'description', $msg);
        $result .= $db_con->column_allow_null($lib->class_to_name(value::class), fields::FLD_EXCLUDED, $msg);
        $result .= $db_con->column_allow_null($lib->class_to_name(value::class), 'protect_id', $msg);
        $result .= $db_con->column_allow_null('formula_link', 'link_type_id', $msg);
        $result .= $db_con->column_allow_null('user_' . $lib->class_to_name(value::class), 'protect_id', $msg);
        $result .= $db_con->column_allow_null('values_time_series', 'protect_id', $msg);
        $result .= $db_con->column_allow_null('user_' . 'source', 'source_name', $msg);
        $result .= $db_con->column_allow_null('user_' . 'source', 'url', $msg);
        $result .= $db_con->column_allow_null(sys_log_function::class, 'sys_log_function_name', $msg);
        $result .= $db_con->column_allow_null('job', 'start_time', $msg);
        $result .= $db_con->column_allow_null('job', 'end_time', $msg);
        $result .= $db_con->column_allow_null('job', 'row_id', $msg);
        $result .= $db_con->column_force_not_null('user_' . 'source', user_db::FLD_ID, $msg);
        $result .= $db_con->change_column_name($lib->class_to_name(value::class), 'word_value', value_fields::FLD_VALUE, $msg);
        $result .= $db_con->change_column_name('user_' . $lib->class_to_name(value::class), 'word_value', value_fields::FLD_VALUE, $msg);
        $result .= $db_con->change_table_name('word_types', 'phrase_type', $msg);
        $result .= $db_con->change_column_name('phrase_type', 'word_type_id', phrase::FLD_TYPE, $msg);
        $result .= $db_con->change_column_name('word', 'word_type_id', phrase::FLD_TYPE, $msg);
        $result .= $db_con->change_column_name('triple', 'word_type_id', phrase::FLD_TYPE, $msg);
        $result .= $db_con->change_column_name('user_' . 'word', 'word_type_id', phrase::FLD_TYPE, $msg);
        $result .= $db_con->change_column_name('user_' . 'triple', 'word_type_id', phrase::FLD_TYPE, $msg);
        $result .= $db_con->change_column_name('formula_link_type', 'word_type_id', phrase::FLD_TYPE, $msg);

        $result .= $db_con->change_table_name('results', result_two::class, $msg);
        $result .= $db_con->change_table_name('user_phrase_groups', 'user_' . group::class, $msg);
        $result .= $db_con->change_column_name($lib->class_to_name(value::class), 'phrase_group_id', group_fields::FLD_ID, $msg);

        // TODO Prio 2 set default profile_id in users to 1
        if ($db_con->db_type == sql_db::MYSQL) {
            $sql = 'UPDATE' . ' `users` SET `user_profile_id` = 1 WHERE `user_profile_id`= NULL';
            $result .= $db_con->exe_try('Setting missing user profiles', $sql);
            $sql = 'UPDATE' . ' `users` SET `dt` = CURRENT_TIMESTAMP WHERE `users`.`dt` = 0';
            $result .= $db_con->exe_try('Filling missing timestamps for users', $sql);
            $sql = 'UPDATE' . ' `users` SET `last_logoff` = CURRENT_TIMESTAMP WHERE `users`.`last_logoff` = 0';
            $result .= $db_con->exe_try('Filling missing logoff timestamps for users', $sql);
            $sql = 'UPDATE' . ' `users` SET `activation_timeout` = CURRENT_TIMESTAMP WHERE `users`.`activation_timeout` = 0';
            $result .= $db_con->exe_try('Filling missing activation timestamps for users', $sql);

            $sql = file_get_contents(files::DB_UPGRADE_V003_PATH . files::DB_UPGRADE_MYSQL);
            $result .= $db_con->exe_try('Finally add the new views', $sql);
        }
        if ($db_con->db_type == sql_db::POSTGRES) {
            $sc = $db_con->sql_creator();
            $usr = new user();
            $phr = new phrase($usr);
            $tbl_name = $lib->class_to_name(phrase::class);
            foreach (phrase::TBL_LIST as $sc_par_lst) {
                $sql = $phr->sql_create_view($sc, $tbl_name, $sc_par_lst);
                $result .= $db_con->exe_try('Finally add the new views', $sql);
            }
            $trm = new term($usr);
            $tbl_name = $lib->class_to_name(term::class);
            foreach (term::TBL_LIST as $sc_par_lst) {
                $sql = $trm->sql_create_view($sc, $tbl_name, $sc_par_lst);
                $result .= $db_con->exe_try('Finally add the new views', $sql);
            }
        }
        $result .= $db_con->add_foreign_key('users_fk_2', 'user', 'user_profile_id', 'user_profile', 'user_profile_id', $msg);
        // TODO Prio 2 change prime key for postgres user_sources, user_values, user_view, user_components and user_component_links

        if ($db_con->db_type == sql_db::MYSQL) {

            global $sys;
            $sys->typ_lst->usr_pro = new user_profile_list();
            $sys->typ_lst->usr_pro->load($db_con, $msg);
            $sys->typ_lst->usr_typ = new user_type_list();
            $sys->typ_lst->usr_typ->load($db_con, $msg);
            $sys->typ_lst->usr_sta = new user_status_list();
            $sys->typ_lst->usr_sta->load($db_con, $msg);

            // add missing system users if needed
            $sys_usr = new user();
            if (!$sys_usr->has_any_user_this_profile(user_profiles::SYSTEM, $msg)) {
                $sys_usr->load_by_name(users::SYSTEM_NAME, $msg);
                $sys_usr->set_profile(user_profiles::SYSTEM, $msg);
                $sys_usr->save_user($msg, $sys_usr);
            }
            // add missing system users if needed
            $usr_admin = new user();
            if (!$usr_admin->has_any_user_this_profile(user_profiles::ADMIN, $msg)) {
                $usr_admin->load_by_name(users::SYSTEM_ADMIN_NAME, $msg);
                $usr_admin->set_profile(user_profiles::ADMIN, $msg);
                $usr_admin->save_user($msg, $sys_usr);
            }

            // add missing system test users if needed
            $test_usr = new user();
            if (!$test_usr->has_any_user_this_profile(user_profiles::TEST, $msg)) {
                $test_usr->load_by_name(users::SYSTEM_TEST_NAME, $msg);
                $test_usr->set_profile(user_profiles::TEST, $msg);
                $test_usr->save_user($msg, $sys_usr);
                $test_usr2 = new user();
                $test_usr2->load_by_name(users::SYSTEM_TEST_PARTNER_NAME, $msg);
                $test_usr2->set_profile(user_profiles::TEST, $msg);
                $test_usr2->save_user($msg, $sys_usr);
            }

            $test_usr_normal = new user();
            if (!$test_usr_normal->has_any_user_this_profile(user_profiles::NORMAL, $msg)) {
                $test_usr_normal = new user();
                $test_usr_normal->load_by_name(users::SYSTEM_TEST_NORMAL_NAME, $msg);
                $test_usr_normal->set_profile(user_profiles::NORMAL, $msg);
                $test_usr_normal->save_user($msg, $sys_usr);
            }
        }

        // prepare the high level upgrade
        $sys_usr = new user();
        $sys_usr->load_by_name(users::SYSTEM_NAME, $msg);

        // refresh the formula ref_text, because the coding has changed (use "{w" instead of "{t")
        $frm_lst = new formula_list($sys_usr);
        $frm_lst->db_ref_refresh($db_con, $msg);

        // Change code_id in verbs from contains to is_part_of

        // update the database version number in the config
        $cfg->set(config::VERSION_DB, def::PRG_VERSION, $db_con, $msg);


        // TODO Prio 2 create table user_value_time_series
        // check if the config save has been successful
        $db_version = $cfg->get_db(config::VERSION_DB, $db_con, $msg, 'get database version');
        if ($db_version != def::PRG_VERSION) {
            $result = 'Database upgrade to 0.0.3 has failed';
        }
        $sys->times->switch();

        return $result;
    }

    // TODO Prio 2 finish
    function db_move_time_phrase_to_group(user_message $msg): bool
    {
        // get all values where the time word is used
        $qp = new sql_par(value::class);

        // loop over values that needs to be adjusted
        // create the new group including the time
        // update the value
        return $msg->is_ok();
    }

    /**
     * upgrade the database from any version prior of 0.0.4
     * prepared but not yet in the upgrade path, because the version 0.0.3 has not yet been launched,
     * so the fields added to 0.0.3 after the last database reset are collected here
     * until the next launch (see docs/llm/versions.md)
     * @param sql_db $db_con the database connection object to the database that should be upgraded
     * @param user_message $msg to collect the messages with the user who has requested the upgrade
     */
    function db_upgrade_0_0_4(sql_db $db_con, user_message $msg): string
    {
        $cfg = new config();
        $lib = new library();
        $result = ''; // if empty everything has been fine; if not the message that should be shown to the user

        // the last used verb of a user as the default of the next triple
        $usr_tbl = $lib->class_to_name(user::class);
        $vrb_tbl = $lib->class_to_name(verb::class);
        $result .= $db_con->add_column($usr_tbl, user_db::FLD_VERB, type_object::FLD_ID_SQL_TYP->value, $msg);
        $result .= $db_con->add_foreign_key(user_db::FK_VERB, $usr_tbl, user_db::FLD_VERB, $vrb_tbl, verb_db::FLD_ID, $msg);

        // the priority and the style added to the view link
        $trm_msk = $lib->class_to_name(term_view::class);
        $trm_msk_usr = sql_db::USER_PREFIX . $trm_msk;
        $result .= $db_con->add_column($trm_msk, term_view::FLD_ORDER, sql_field_type::INT->value, $msg);
        $result .= $db_con->add_column($trm_msk_usr, term_view::FLD_ORDER, sql_field_type::INT->value, $msg);
        $result .= $db_con->add_column($trm_msk, fields::FLD_STYLE, sql_field_type::INT_SMALL->value, $msg);
        $result .= $db_con->add_column($trm_msk_usr, fields::FLD_STYLE, sql_field_type::INT_SMALL->value, $msg);

        // the user log added to count the api requests of each user session
        $usr_log = new user_log();
        $usr_log_tbl = $db_con->get_table_name(user_log::class);
        if (!$db_con->has_table($usr_log_tbl, $msg, 'check if db has table ' . $usr_log_tbl)) {
            $sc = $db_con->sql_creator();
            $sql = $usr_log->sql_table($sc) . $usr_log->sql_index($sc) . $usr_log->sql_foreign_key($sc);
            $result .= $db_con->exe_try('add the user log table', $sql);
        }

        // refresh the phrase and term views from sql_create_view() so existing databases pick up UNION ALL
        // and the PostgreSQL v.verb_id::bigint cast without duplicating the view SQL
        $sc = $db_con->sql_creator();
        $usr = new user();
        $phr = new phrase($usr);
        $tbl_name = $lib->class_to_name(phrase::class);
        foreach (phrase::TBL_LIST as $sc_par_lst) {
            $sql = $phr->sql_create_view($sc, $tbl_name, $sc_par_lst);
            $result .= $db_con->exe_try('Refresh phrase views', $sql);
        }
        $trm = new term($usr);
        $tbl_name = $lib->class_to_name(term::class);
        foreach (term::TBL_LIST as $sc_par_lst) {
            $sql = $trm->sql_create_view($sc, $tbl_name, $sc_par_lst);
            $result .= $db_con->exe_try('Refresh term views', $sql);
        }

        $db_version = $cfg->get_db(config::VERSION_DB, $db_con, $msg, 'get database version');
        if ($db_version != def::PRG_VERSION) {
            $result = 'Database upgrade to 0.0.4 has failed';
        }

        return $result;
    }

    /**
     * set up the database if its essential config table is missing, because then it is assumed that the database
     * structure has not yet been created, but only where it is allowed (see setup_allowed)
     * @param sql_db $db_con the database connection object to the database that should be tested
     * @param user_message $msg to collect the messages of the setup for the user who has requested the check
     * @return bool false if the database has no config table, because the setup is switched off or has been refused,
     *              else true also after a failed setup
     */
    private function setup_if_empty(sql_db $db_con, user_message $msg): bool
    {
        global $sys;
        $lib = new library();
        $result = true;

        // TODO Prio 2 remove rewrite before moved to PROD
        $main_tbl_name = $lib->class_to_name(config::class);
        $has_main_tbl = $db_con->has_table($main_tbl_name, $msg, 'check if db has table ' . $main_tbl_name);
        $setup_flag = (string)getenv(ENV_DB_SETUP);
        $setup_allowed = $this->setup_allowed((string)getenv(ENVIRONMENT), $setup_flag);
        if (!$has_main_tbl and !$setup_allowed) {
            // e.g. if the connection of a prod pod points to a wrong database, which must never be filled with a setup
            $msg->add(msg_id::DB_SETUP_OFF, []);
            $result = false;
        } elseif (!$has_main_tbl) {
            // if tbe database needs to be created it is a system task independent of the calling user
            $sys_msg = new user_message(user::system());
            // because no log yet exists here echo instead of log_echo() is used
            $sys->log_txt->echo_text_log('zukunft.com: empty database detected');
            $db_con->setup_db($sys_msg);
            if ($sys_msg->is_ok()) {
                $this->consistency_check($db_con, $sys_msg);
            }
            // the flag allows one setup only, so that a later empty database e.g. of a wrong connection is not filled
            if ($sys_msg->is_ok() and $setup_flag == ENV_DB_SETUP_ON) {
                $this->switch_setup_off($sys_msg);
            }
            // e.g. a refused setup leaves the database without the config table, which the version check reads
            $result = $db_con->has_table($main_tbl_name, $msg, 'check if the setup has created ' . $main_tbl_name);
            // report tbe system setup errors to the calling user
            $msg->merge($sys_msg);
        }
        return $result;
    }

    /**
     * check the version of the database, start the upgrade process if needed and the consistency check once a day
     * @param sql_db $db_con the database connection object to the database with its tables
     * @param user_message $msg to collect the messages of the upgrade for the user who has requested the check
     * @return void
     */
    private function check_version(sql_db $db_con, user_message $msg): void
    {
        $do_consistency_check = false;
        $lib = new library();

        $cfg = new config();
        $cfg->check_cfg(config::SITE_NAME, POD_NAME,
            $db_con, $msg, '', 'check pod name in config');

        // get the db version and start the upgrade process if needed
        $db_version = $cfg->get_db(config::VERSION_DB, $db_con, $msg, 'get database version');
        if ($db_version == '') {
            $cfg->set(config::VERSION_DB, def::FIRST_VERSION, $db_con, $msg);
        } elseif ($db_version != def::PRG_VERSION) {
            if ($lib->prg_version_is_newer($db_version)) {
                $do_consistency_check = true;
                // tell the admin to upgrade (and log it) without aborting the startup check
                $msg->add_warning_with_vars(msg_id::BACKEND_OLDER_THAN_DB, []);
            } elseif (!$this->upgrade_allowed((string)getenv(ENV_DB_UPGRADE))) {
                log_err('The database version ' . $db_version . ' is older than the program version '
                    . def::PRG_VERSION . ', please run as root: script/server_admin.sh upgrade-database');
            } else {
                $do_consistency_check = true;
                $diff_txt = match ($db_version) {
                    def::NEXT_VERSION => $this->db_upgrade_0_0_4($db_con, $msg),
                    def::FIRST_VERSION => $this->db_upgrade_0_0_3($db_con, $msg),
                    default => '',
                };
                if ($diff_txt == '' and $db_version != def::NEXT_VERSION and $db_version != def::FIRST_VERSION) {
                    log_err('Unsupported database upgrade version ' . $db_version);
                }
                $msg->add_message_text($diff_txt);
            }
        } else {
            $last_consistency_check = $cfg->get_db(config::LAST_CONSISTENCY_CHECK, $db_con, $msg, 'get last consistency check');
            // run a database consistency check if the status report has not done it e.g. on a pod without job runner
            $last_check = strtotime((string)$last_consistency_check);
            $check_limit = strtotime(self::CHECK_MAX_AGE);
            // by a script e.g. the job runner and never by a page request, which would wait for it
            if (($last_check === false or $last_check < $check_limit) and PHP_SAPI == sql_db::SAPI_CLI) {
                // TODO Prio 2 open a simple db connection just to write the log entry
                /*
                log_info('Last database consistency check has been at ' . date('Y-m-d H:i:s', $last_check)
                    . ' which is more than one day ago at ' . date('Y-m-d H:i:s', $check_limit)
                    . ' so start the database consistency check');
                */
                $do_consistency_check = true;
            } else {
                log_debug('Last database consistency check has been at ' . date('Y-m-d H:i:s', $last_check)
                    . ' which is less than one day ago at ' . date('Y-m-d H:i:s', $check_limit));
            }
        }

        // run a database consistency check now and remember the time
        if ($do_consistency_check) {
            // if tbe database needs to be check it is a system task independent of the calling user
            $sys_msg = new user_message(user::system());
            $this->consistency_check($db_con, $sys_msg);
            $msg->merge($sys_msg);
        }

        // also without a new version, because e.g. the copy of a database has no rights
        if ($this->upgrade_allowed((string)getenv(ENV_DB_UPGRADE))) {
            $db_con->grant_app_user($msg);
        }
    }

    /**
     * add or correct the rows of the code links and set the missing owners
     * only for a database of the program version, because it writes the code links and the version of the program
     * @param sql_db $db_con the database connection object to the database with its tables
     * @param user_message $msg with the virtual system user to report a failed repair
     * @return int the number of rows that the consistency checks of this connection have repaired
     */
    function consistency_check(sql_db $db_con, user_message $msg): int
    {
        $db_con->db_fill_code_links($msg);
        $db_con->db_check_missing_owner($msg);
        // only a complete check is remembered, so that a failed one is repeated at the next start
        // instead of leaving e.g. the missing phrase types of a failed code link fill for a day
        if ($msg->is_ok()) {
            $cfg = new config();
            $cfg->set(config::LAST_CONSISTENCY_CHECK, gmdate(DATE_ATOM), $db_con, $msg);
        }
        return $db_con->repaired_rows;
    }

    /**
     * public, because it protects the tables, so it is unit tested
     * @param string $flag the DB_UPGRADE flag of the process
     * @return bool true only in the process of server_admin/db_upgrade.php, because the user of the pod may not change
     *              a table
     */
    function upgrade_allowed(string $flag): bool
    {
        return $flag == ENV_DB_UPGRADE_ON;
    }

    /**
     * switch the setup flag of the environment file off after the setup, so that DB_SETUP=true allows one setup only
     * the new file is written next to the old one and then renamed, so that a failed write never leaves a half-written
     * environment file without e.g. the database password, and a parallel request reads either the old or the new file
     * @param user_message $msg to tell the admin that the flag has to be switched off by hand
     *                          if the web server user cannot write the folder of the environment file
     * @return void
     */
    private function switch_setup_off(user_message $msg): void
    {
        $env_dir = dirname(ENV_FILE_PATH);
        $env_lines = file(ENV_FILE_PATH);
        // nothing to switch off if only the process has allowed the setup e.g. test/reset_db.php
        $written = ($env_lines !== false and $env_lines === $this->env_lines_setup_off($env_lines));
        if (!$written and is_writable($env_dir)) {
            $env_perms = fileperms(ENV_FILE_PATH);
            $tmp_path = tempnam($env_dir, self::ENV_TMP_PREFIX);
            if ($env_lines !== false and $env_perms !== false and $tmp_path !== false) {
                $new_txt = implode('', $this->env_lines_setup_off($env_lines));
                // tempnam creates a file that only the web server user can read, so it gets the rights of the old file
                if (file_put_contents($tmp_path, $new_txt) !== false and chmod($tmp_path, $env_perms & 0777)) {
                    $written = rename($tmp_path, ENV_FILE_PATH);
                }
            }
            if ($tmp_path !== false and !$written and file_exists($tmp_path)) {
                unlink($tmp_path);
            }
        }
        if ($written) {
            // also for the rest of this request, which has read the flag before
            putenv(ENV_DB_SETUP . '=' . ENV_DB_SETUP_OFF);
        } else {
            $msg->add_warning_with_vars(msg_id::DB_SETUP_NOT_SWITCHED_OFF, []);
        }
    }

}