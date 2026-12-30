<?php

/*

    test/unit/change_log.php - unit testing of the user log functions
    ------------------------
  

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

namespace Zukunft\ZukunftCom\test\php\unit;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\web\const\paths as html_paths;

include_once paths::DB . 'sql.php';
include_once paths::DB . 'sql_type.php';
include_once paths::DB . 'sql_type_list.php';
include_once paths::MODEL_GROUP . 'group_db.php';
include_once paths::MODEL_LOG . 'change.php';
include_once paths::MODEL_LOG . 'changes_norm.php';
include_once paths::MODEL_LOG . 'changes_big.php';
include_once paths::MODEL_LOG . 'change_link.php';
include_once paths::MODEL_LOG . 'change_log_link_list.php';
// the value change classes of VALUE_CHANGE_CASES, one per value and group id type case
include_once paths::MODEL_LOG . 'change_values_prime.php';
include_once paths::MODEL_LOG . 'change_values_time_norm.php';
include_once paths::MODEL_LOG . 'change_values_text_big.php';
include_once paths::MODEL_LOG . 'change_values_geo_prime.php';
include_once paths::MODEL_RESULT . 'result.php';
include_once paths::MODEL_SYSTEM . 'sys_log_function.php';
include_once paths::MODEL_USER . 'user.php';
include_once paths::SHARED_CONST . 'triples.php';
include_once paths::SHARED_CONST . 'users.php';
include_once paths::SHARED_ENUM . 'change_actions.php';
include_once paths::SHARED_ENUM . 'change_tables.php';
include_once paths::SHARED_ENUM . 'languages.php';
include_once paths::MODEL_LANGUAGE . 'language.php';
include_once paths::MODEL_USER . 'user_db.php';
include_once paths::MODEL_WORD . 'triple_db.php';
include_once html_paths::LOG . 'user_log_display.php';
include_once paths::SHARED_CONST_FIELDS . 'word_fields.php';
include_once paths::SHARED_CONST_FIELDS . 'triple_fields.php';
include_once paths::SHARED_CONST_FIELDS . 'group_fields.php';

use Zukunft\ZukunftCom\main\php\cfg\db\sql;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type;
use Zukunft\ZukunftCom\main\php\cfg\group\group;
use Zukunft\ZukunftCom\main\php\cfg\group\group_db;
use Zukunft\ZukunftCom\main\php\cfg\component\component;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula;
use Zukunft\ZukunftCom\main\php\cfg\language\language;
use Zukunft\ZukunftCom\main\php\cfg\log\change;
use Zukunft\ZukunftCom\main\php\cfg\log\change_action;
use Zukunft\ZukunftCom\main\php\cfg\log\change_field;
use Zukunft\ZukunftCom\main\php\cfg\log\change_link;
use Zukunft\ZukunftCom\main\php\cfg\log\change_log;
use Zukunft\ZukunftCom\main\php\cfg\log\change_log_link_list;
use Zukunft\ZukunftCom\main\php\cfg\log\change_log_list;
use Zukunft\ZukunftCom\main\php\cfg\log\change_table;
use Zukunft\ZukunftCom\main\php\cfg\log\change_table_field;
use Zukunft\ZukunftCom\main\php\cfg\log\change_value;
use Zukunft\ZukunftCom\main\php\cfg\log\change_values_big;
use Zukunft\ZukunftCom\main\php\cfg\log\change_values_geo_big;
use Zukunft\ZukunftCom\main\php\cfg\log\change_values_geo_norm;
use Zukunft\ZukunftCom\main\php\cfg\log\change_values_geo_prime;
use Zukunft\ZukunftCom\main\php\cfg\log\change_values_norm;
use Zukunft\ZukunftCom\main\php\cfg\log\change_values_prime;
use Zukunft\ZukunftCom\main\php\cfg\log\change_values_text_big;
use Zukunft\ZukunftCom\main\php\cfg\log\change_values_text_norm;
use Zukunft\ZukunftCom\main\php\cfg\log\change_values_text_prime;
use Zukunft\ZukunftCom\main\php\cfg\log\change_values_time_big;
use Zukunft\ZukunftCom\main\php\cfg\log\changes_big;
use Zukunft\ZukunftCom\main\php\cfg\log\changes_norm;
use Zukunft\ZukunftCom\main\php\cfg\log\change_values_time_norm;
use Zukunft\ZukunftCom\main\php\cfg\log\change_values_time_prime;
use Zukunft\ZukunftCom\main\php\cfg\result\result;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_multi;
use Zukunft\ZukunftCom\main\php\cfg\system\sys_log_function;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_db;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\cfg\view\view;
use Zukunft\ZukunftCom\main\php\cfg\word\triple;
use Zukunft\ZukunftCom\main\php\cfg\word\triple_db;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\cfg\word\word_db;
use Zukunft\ZukunftCom\main\php\shared\const\components;
use Zukunft\ZukunftCom\main\php\shared\const\sources;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\const\values;
use Zukunft\ZukunftCom\main\php\shared\enum\change_actions;
use Zukunft\ZukunftCom\main\php\shared\enum\change_tables;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\test\php\const\word_names;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\types\api_type_list;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\create\test_groups;
use Zukunft\ZukunftCom\test\php\create\test_log;
use Zukunft\ZukunftCom\test\php\create\test_values;
use Zukunft\ZukunftCom\test\php\create\test_words;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;
use Zukunft\ZukunftCom\main\php\shared\const\fields\word_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\triple_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\group_fields;

class change_log_tests
{

    // the twelve classes of change_value::CHANGE_CLASSES are the value types crossed with the
    // group id types and their queries differ only in the table name, so the sql is checked with
    // one class per case instead of one per combination to keep the number of sql files low
    const array VALUE_CHANGE_CASES = [
        change_values_prime::class,     // the numeric value type and the prime group id
        change_values_time_norm::class, // the time value type and the standard group id
        change_values_text_big::class,  // the text value type and the big group id
        change_values_geo_prime::class, // the geo value type
    ];

    function run(test_cleanup $t): void
    {

        // init
        $lib = new library();
        $db_con = new sql_db();
        $sc = new sql_creator();
        $t_log = new test_log($t);
        $t_grp = new test_groups($t);
        $t_val = new test_values($t);
        $t_wrd = new test_words($t);
        $msg = new user_message();
        $t->name = 'change_log->';
        $t->resource_path = 'db/log/';


        $ts = 'unit log ';
        $t->header($ts);

        $t->subheader($ts . 'action sql setup');
        $act = new change_action('');
        $t->assert_sql_table_create($act);
        $t->assert_sql_index_create($act);

        $t->subheader($ts . 'table sql setup');
        $tbl = new change_table('');
        $t->assert_sql_table_create($tbl);
        $t->assert_sql_index_create($tbl);

        $t->subheader($ts . 'field sql setup');
        $fld = new change_field('');
        $t->assert_sql_table_create($fld);
        $t->assert_sql_index_create($fld);
        $t->assert_sql_foreign_key_create($fld);

        $t->subheader($ts . 'table field view sql setup');
        $tbl_fld = new change_table_field();
        $t->assert_sql_view_link_create($tbl_fld);

        $t->subheader($ts . 'named sql setup');
        $log = $t_log->log_word_add();
        $t->assert_sql_table_create($log);
        $t->assert_sql_index_create($log);
        $t->assert_sql_foreign_key_create($log);
        // TODO Prio 2 add auto increment test for all mysql tables

        $t->subheader($ts . 'group name sql setup for values related to up to 16 phrases');
        $log = $t_log->log_norm();
        $t->assert_sql_table_create($log);
        $t->assert_sql_index_create($log);
        $t->assert_sql_foreign_key_create($log);

        $t->subheader($ts . 'group name sql setup for values related to more than 16 phrases');
        $log = $t_log->log_big();
        $t->assert_sql_table_create($log);
        $t->assert_sql_index_create($log);
        $t->assert_sql_foreign_key_create($log);

        foreach (change_log::LOG_CLASSES as $class) {
            $t->subheader($ts . '' . $lib->class_to_name($class) . ' sql setup');
            $log = $t_log->log_obj_from_class($class);
            $t->assert_sql_table_create($log);
            $t->assert_sql_index_create($log);
            $t->assert_sql_foreign_key_create($log);
        }

        $t->subheader($ts . 'link sql setup');
        $log_lnk = $t_log->log_link();
        $t->assert_sql_table_create($log_lnk);
        $t->assert_sql_index_create($log_lnk);
        $t->assert_sql_foreign_key_create($log_lnk);

        $t->subheader($ts . 'table and field sql write');
        $tbl = $t_log->log_table();
        $t->assert_sql_insert($sc, $tbl);
        $fld = $t_log->log_field();
        $t->assert_sql_insert($sc, $fld);

        $t->subheader($ts . 'named sql write');
        $log = $t_log->log_word_add();
        $t->assert_sql_insert($sc, $log);
        $t->assert_sql_insert($sc, $log, [sql_type::SUB]);
        $log = $t_log->log_word_update();
        $t->assert_sql_insert($sc, $log);
        $log = $t_log->log_word_delete();
        $t->assert_sql_insert($sc, $log);
        $log = $t_log->log_word_add_type();
        $t->assert_sql_insert($sc, $log);
        $log = $t_log->log_word_update_type();
        $t->assert_sql_insert($sc, $log);
        $log = $t_log->log_word_delete_type();
        $t->assert_sql_insert($sc, $log);
        $log = $t_log->log_norm();
        $t->assert_sql_insert($sc, $log);
        $log = $t_log->log_big();
        $t->assert_sql_insert($sc, $log);

        // the change of a translation names its language (docs/llm/dev-log/2026-12-07_language_L2a.md)
        $t->subheader($ts . 'translation sql read');
        $log = new change($t->usr1);
        $test_name = 'the last change of a field of a row in a language';
        $db_con->db_type = sql_db::POSTGRES;
        $qp = $log->load_sql_by_field_row_and_language($db_con->sql_creator(), 1, 2, languages::TRANSLATE_ID);
        $t->assert_qp($qp, $db_con->db_type, $test_name);
        $db_con->db_type = sql_db::MYSQL;
        $qp = $log->load_sql_by_field_row_and_language($db_con->sql_creator(), 1, 2, languages::TRANSLATE_ID);
        $t->assert_qp($qp, $db_con->db_type, $test_name);
        $test_name = '... is mapped with the language';
        $log->row_mapper($this->translation_log_row($t), $msg, '', $t->usr1);
        $t->assert($test_name, $log->language_id, languages::TRANSLATE_ID);
        $msg->reset();
        // the user id of a change row is its author, which can differ from the user who reads the change log
        $test_name = 'a change of another author is mapped without a warning that the user ids do not match';
        $log_other = new change($t->usr2);
        $msg->log_test_only = true;
        $msg->log_test_txt = '';
        $log_other->row_mapper($this->translation_log_row($t), $msg);
        $msg->log_test_only = false;
        $t->assert($test_name, $msg->log_test_txt, '');
        $test_name = '... with the author of the row';
        $t->assert($test_name, $log_other->get_user_id(), $t->usr1->id());
        $msg->reset();

        $t->subheader($ts . 'value sql write');
        $log_val = $t_log->log_value();
        $t->assert_sql_insert($sc, $log_val);
        $t->assert_sql_insert($sc, $log_val, [sql_type::SUB]);
        $log_val = $t_log->log_value_update();
        $t->assert_sql_insert($sc, $log_val);
        $log_val = $t_log->log_value_delete();
        $t->assert_sql_insert($sc, $log_val);
        $log_val = $t_log->log_value_prime();
        $t->assert_sql_insert($sc, $log_val);
        $t->assert_sql_insert($sc, $log_val, [sql_type::SUB]);
        $log_val = $t_log->log_value_big();
        $t->assert_sql_insert($sc, $log_val);
        $t->assert_sql_insert($sc, $log_val, [sql_type::SUB]);

        $t->subheader($ts . 'link sql write');
        $log_lnk = $t_log->log_link();
        $t->assert_sql_insert($sc, $log_lnk);
        $t->assert_sql_insert($sc, $log_lnk, [sql_type::SUB]);
        // the from phrase is a triple, whose phrase id is negative
        $log_add = $t_log->log_link();
        $log_add->new_from_id = triple_names::PI_ID * -1;
        $log_del = new change_link($t->usr1);
        $log_del->set_action(change_actions::DELETE, $msg);
        $log_del->set_table(change_tables::TRIPLE, $msg);
        $log_del->old_from_id = $log_add->new_from_id;
        $log_del->old_link_id = $log_add->new_link_id;
        $log_del->old_to_id = $log_add->new_to_id;
        $log_del->row_id = $log_add->row_id;
        $sc->reset(sql_db::POSTGRES);
        $qp_add = $log_add->sql_insert_log($sc, $msg);
        $sc->reset(sql_db::POSTGRES);
        $qp_del = $log_del->sql_insert_log($sc, $msg);
        $test_name = 'the delete of a link is not logged with the prepared statement of an add';
        $t->assert_false($test_name, $qp_del->name == $qp_add->name);
        $test_name = '... because it fills the old instead of the new ids';
        $t->assert_text_contains($test_name, $qp_del->sql, change_link::FLD_OLD_FROM_ID);
        $test_name = '... which the add does not use';
        $t->assert_text_not_contains($test_name, $qp_add->sql, change_link::FLD_OLD_FROM_ID);

        $t->subheader($ts . 'load by user');
        $log = new change($t->usr1);
        $t->assert_sql_by_user($sc, $log);
        $log = new change_link($t->usr1);
        $t->assert_sql_by_user($sc, $log);

        // a value change is never logged to the changes table of the named objects, so the
        // overwrites of a user are read with one query per value change table
        $t->subheader($ts . 'load value changes by user');
        $log_lst = new change_log_list();
        foreach (self::VALUE_CHANGE_CASES as $class) {
            $this->assert_sql_by_user_value($t, $sc, $log_lst, new $class($t->usr1));
        }

        // the query name is the only part that differs per class, so it is checked for all of
        // them, which needs no sql file
        $test_name = 'every value change table has its own query name';
        $names = [];
        foreach (change_value::CHANGE_CLASSES as $class) {
            $sc->reset(sql_db::POSTGRES);
            $names[] = $log_lst->load_sql_by_user_value($sc, $t->usr1, new $class($t->usr1))->name;
        }
        $t->assert($test_name, count(array_unique($names)), count(change_value::CHANGE_CLASSES));

        $t->subheader($ts . 'load list');
        $log_lst = new change_log_list();
        // with the language of each change, which the undo of the user page needs
        $t->assert_sql_by_user($sc, $log_lst);
        // the last-change query must use its own prepared name (change_by_wrd_last), because the
        // all-changes query of a word (change_by_wrd) selects with one more parameter
        $this->assert_sql_list_last(word::class, 1, $log_lst, $db_con, $t);
        // a result change is logged like a value change, so the changes tab of the result page
        // reads the value change tables by the group id (see change_log_list::load_sql_obj_last)
        $this->assert_sql_list_last(result::class, 1, $log_lst, $db_con, $t);
        // every change of one save has the same change time, because the time is the transaction
        // time of the database, so without a second order field the row limit of the query would
        // return a different set of changes each time (see change::load_sql)
        $test_name = 'the changes of one save are ordered by the change id';
        $sc->reset(sql_db::POSTGRES);
        $qp_order = $log_lst->load_sql_obj_last($sc, word::class, 1, $t->usr1);
        $t->assert_text_contains($test_name, $qp_order->sql,
            change_log::FLD_TIME . ' ' . sql::ORDER_DESC
            . ', ' . sql_db::STD_TBL . '.' . change_log::FLD_ID);
        // only a value or result change is selected by the group id, a word by its row id
        $test_name = 'the last changes of a word are not selected by a group id';
        $sc->reset(sql_db::POSTGRES);
        $qp_wrd = $log_lst->load_sql_obj_last($sc, word::class, 1, $t->usr1);
        $t->assert_text_not_contains($test_name, $qp_wrd->sql, group_fields::FLD_ID);
        // the changes on the page of an object are the changes of the language of the page, because a translation
        // is no change of the object; a change in the default language is logged without a language
        $this->assert_sql_list_last(word::class, 1, $log_lst, $db_con, $t, languages::DEFAULT_ID);
        $test_name = 'the last changes of a word in a language select the language';
        $sc->reset(sql_db::POSTGRES);
        $qp_lan = $log_lst->load_sql_obj_last($sc, word::class, 1, $t->usr1, languages::DEFAULT_ID);
        $t->assert_text_contains($test_name, $qp_lan->sql, language::FLD_ID);
        // the language is the last where parameter before the limit and the offset of the page;
        // the postgres parameters are keyed by their placeholder, so they are read by their position
        $test_name = '... which is null for the default language, because its changes are logged without a language';
        $par_lan = array_values($qp_lan->par);
        $t->assert_null($test_name, $par_lan[count($par_lan) - 3]);
        $test_name = '... and the language id for a translation';
        $sc->reset(sql_db::POSTGRES);
        $qp_trl = $log_lst->load_sql_obj_last($sc, word::class, 1, $t->usr1, languages::TRANSLATE_ID);
        $par_trl = array_values($qp_trl->par);
        $t->assert($test_name, $par_trl[count($par_trl) - 3], (string)languages::TRANSLATE_ID);
        $test_name = '... with one statement for every language';
        $t->assert($test_name, $qp_trl->name, $qp_lan->name);
        // negative: the cleanup of a test row reads the changes of every language
        $test_name = 'the last changes of a word of every language do not select a language';
        $t->assert_text_not_contains($test_name, $qp_wrd->sql, language::FLD_ID);
        // negative: the value change tables have no language
        $test_name = 'the last changes of a value do not select a language, because its change table has none';
        $sc->reset(sql_db::POSTGRES);
        $qp_val = $log_lst->load_sql_obj_last($sc, value::class, $t_val->value($msg)->id(), $t->usr1, languages::DEFAULT_ID);
        $t->assert_text_not_contains($test_name, $qp_val->sql, language::FLD_ID);
        $test_name = 'get the latest changes of an user';
        $test_name = 'get the latest 5 changes of an user';
        $test_name = 'get the second last change of an user';
        $test_name = 'get the first changes of an user';
        $test_name = 'get the latest changes related to a word';
        $this->assert_sql_list_by_field(word::class, '', 1, $log_lst, $db_con, $t, $test_name);
        $test_name = 'get the name changes of a word';
        $this->assert_sql_list_by_field(word::class, word_fields::FLD_NAME, 1, $log_lst, $db_con, $t, $test_name);
        $this->assert_sql_list_by_field(triple::class, triple_fields::FLD_NAME_GIVEN, 1, $log_lst, $db_con, $t);
        $test_name = 'get the name changes of a triple in the language of the page';
        $this->assert_sql_list_by_field(
            triple::class, triple_fields::FLD_NAME_GIVEN, 1, $log_lst, $db_con, $t, $test_name, languages::DEFAULT_ID);
        $this->assert_sql_list_by_field(group::class, group_fields::FLD_NAME, $t_grp->group()->id(), $log_lst, $db_con, $t);
        $this->assert_sql_list_by_field(group::class, group_fields::FLD_NAME, $t_grp->group_16()->id(), $log_lst, $db_con, $t);
        $this->assert_sql_list_by_field(group::class, group_fields::FLD_NAME, $t_grp->group_17_plus()->id(), $log_lst, $db_con, $t);
        $this->assert_sql_list_by_field(value::class, sandbox_multi::FLD_VALUE, $t_val->value($msg)->id(), $log_lst, $db_con, $t);
        $this->assert_sql_list_by_field(value::class, sandbox_multi::FLD_VALUE, $t_val->value_16()->id(), $log_lst, $db_con, $t);
        $this->assert_sql_list_by_field(value::class, sandbox_multi::FLD_VALUE, $t_val->value_17_plus()->id(), $log_lst, $db_con, $t);
        // the owner changes are selected by the row id, because they are in the change tables of the groups
        $this->assert_sql_list_by_field(value::class, user_db::FLD_ID, $t_val->value($msg)->id(), $log_lst, $db_con, $t);
        $this->assert_sql_list_by_field(value::class, user_db::FLD_ID, $t_val->value_16()->id(), $log_lst, $db_con, $t);
        $this->assert_sql_list_by_field(value::class, user_db::FLD_ID, $t_val->value_17_plus()->id(), $log_lst, $db_con, $t);
        $this->assert_sql_list_by_field(result::class, user_db::FLD_ID, $t_grp->group_16()->id(), $log_lst, $db_con, $t);
        // a result change is logged like a value change, so a result is also selected by its group id
        $this->assert_sql_list_by_field(result::class, '', 1, $log_lst, $db_con, $t);
        $this->assert_sql_list_by_field(result::class, '', $t_grp->group_16()->id(), $log_lst, $db_con, $t);
        // a type row e.g. a sys log function logs to the changes table like the named objects,
        // so the test cleanup can remove the change log of a type test row via the same list load
        $this->assert_sql_list_by_field(sys_log_function::class, '', 1, $log_lst, $db_con, $t);
        // the changes of a user row e.g. of a signed up test user, which the test cleanup removes
        $test_name = 'get the changes of a user';
        $this->assert_sql_list_by_field(user::class, '', users::SYSTEM_TEST_ID, $log_lst, $db_con, $t, $test_name);

        // the list loads every entry as a change, so the cleanup takes the table of the entries from
        // change_class; a delete from the changes table by the ids of value changes has removed the
        // name change of the component with the same id (change_log_read_tests 'view component name change')
        $test_name = 'the changes of a component are in the changes table';
        $t->assert($test_name, $log_lst->change_class(component::class, 1), change::class);
        $test_name = 'the changes of a prime value are in its value change table';
        $grp_id = $t_val->value($msg)->id();
        $t->assert($test_name, $log_lst->change_class(value::class, $grp_id), change_values_prime::class);
        $test_name = '... of a value with 16 phrases in the norm table';
        $grp_id = $t_val->value_16()->id();
        $t->assert($test_name, $log_lst->change_class(value::class, $grp_id), change_values_norm::class);
        $test_name = '... of a value with more phrases in the big table';
        $grp_id = $t_val->value_17_plus()->id();
        $t->assert($test_name, $log_lst->change_class(value::class, $grp_id), change_values_big::class);
        $test_name = '... and of a result like a value';
        $t->assert($test_name, $log_lst->change_class(result::class, 1), change_values_prime::class);
        // the name of an owner is a text, so it does not fit into a value change table
        $test_name = 'the owner changes of a prime value are in the changes table';
        $chg_class = $log_lst->change_class(value::class, $t_val->value($msg)->id(), user_db::FLD_ID);
        $t->assert($test_name, $chg_class, change::class);
        $test_name = '... of a value with 16 phrases in the norm table of the groups';
        $chg_class = $log_lst->change_class(value::class, $t_val->value_16()->id(), user_db::FLD_ID);
        $t->assert($test_name, $chg_class, changes_norm::class);
        $test_name = '... of a value with more phrases in the big table of the groups';
        $chg_class = $log_lst->change_class(value::class, $t_val->value_17_plus()->id(), user_db::FLD_ID);
        $t->assert($test_name, $chg_class, changes_big::class);
        $test_name = '... and of a result like a value';
        $t->assert($test_name, $log_lst->change_class(result::class, 1, user_db::FLD_ID), change::class);
        // negative: only the linked names are logged like a group
        $test_name = '... but the number changes of a value stay in its value change table';
        $chg_class = $log_lst->change_class(value::class, $t_val->value($msg)->id(), sandbox_multi::FLD_VALUE);
        $t->assert($test_name, $chg_class, change_values_prime::class);
        $test_name = 'the changes of a prime group are in the changes table';
        $grp_id = $t_grp->group()->id();
        $t->assert($test_name, $log_lst->change_class(group::class, $grp_id), change::class);
        $test_name = '... of a group with 16 phrases in the norm table';
        $grp_id = $t_grp->group_16()->id();
        $t->assert($test_name, $log_lst->change_class(group::class, $grp_id), changes_norm::class);
        $test_name = '... of a group with more phrases in the big table';
        $grp_id = $t_grp->group_17_plus()->id();
        $t->assert($test_name, $log_lst->change_class(group::class, $grp_id), changes_big::class);

        // sql to load the link change history of an object (used by the default word/formula/view page)
        $t->subheader($ts . 'link change list by object');
        $cl_lst = new change_log_link_list();
        // the changes of the user itself, selected by the user and not by the id
        $this->assert_sql_link_list_by_obj(user::class, 1, $cl_lst, $db_con, $t);
        // a word is selected by the from and to id of the link
        $this->assert_sql_link_list_by_obj(word::class, 1, $cl_lst, $db_con, $t);
        $this->assert_sql_link_list_by_obj(value::class, 1, $cl_lst, $db_con, $t);
        $this->assert_sql_link_list_by_obj(formula::class, 1, $cl_lst, $db_con, $t);
        $this->assert_sql_link_list_by_obj(view::class, 1, $cl_lst, $db_con, $t);
        // a component is selected by the to id only
        $this->assert_sql_link_list_by_obj(component::class, 1, $cl_lst, $db_con, $t);
        $test_name = 'an unknown object class creates no link change sql';
        $qp_unknown = $cl_lst->load_sql_by_obj($db_con->sql_creator(), change_table::class, 1, $t->usr1);
        $t->assert($test_name, $qp_unknown->name, '');

        // a link change is sent to the frontend with the relevant side as old/new value
        $t->subheader($ts . 'link change api');
        $test_name = 'the new link target is sent as the new value';
        $log_lnk = $t_log->log_link();
        $log_lnk->new_text_to = word_names::MATH;
        $api = $log_lnk->api_json_array(new api_type_list([]), $msg);
        $t->assert($test_name, $api[json_fields::NEW_VALUE] ?? '', word_names::MATH);
        $test_name = 'a link change without a display text sends no new value';
        $log_empty = new change_link($t->usr1);
        $api = $log_empty->api_json_array(new api_type_list([]), $msg);
        $t->assert_true($test_name, ($api[json_fields::NEW_VALUE] ?? null) === null);

        // the change id is sent to the frontend so that same-second changes
        // can be sorted in the write order (see change_log_list::sort_by_time_and_what)
        $test_name = 'the change id is part of the api json';
        $log_add = $t_log->log_word_add();
        $api = $log_add->api_json_array(new api_type_list([]), $msg);
        $t->assert($test_name, $api[json_fields::ID] ?? 0, $log_add->id());
        $test_name = 'a change that is not yet saved sends the change id 0';
        $log_new = new change($t->usr1);
        $api = $log_new->api_json_array(new api_type_list([]), $msg);
        $t->assert($test_name, $api[json_fields::ID] ?? null, 0);

        $t->subheader($ts . 'api json array');

        // the name of the changed object is sent if it has been set
        $test_name = 'row name of a named change';
        $log = $t_log->log_source_overwrite();
        $vars = $log->api_json_array([], $msg);
        $t->assert($test_name, $vars[json_fields::ROW_NAME] ?? '', sources::SIB);
        $msg->reset();

        // negative: a change without an object name sends no row name
        $test_name = 'no row name without name';
        $log = $t_log->log_word_add();
        $vars = $log->api_json_array([], $msg);
        $t->assert_key_not_exists($test_name, json_fields::ROW_NAME, $vars);
        $msg->reset();

        // the values of the other users are sent if another user has changed the field
        $test_name = 'other values of a change';
        $log = $t_log->log_word_add_view();
        $log->other_values = test_log::OTHER_VALUES;
        $vars = $log->api_json_array([], $msg);
        $t->assert($test_name, $vars[json_fields::OTHER_VALUES] ?? [], test_log::OTHER_VALUES);
        $msg->reset();

        // negative: a change that no other user has touched sends no other values
        $test_name = 'no other values without others';
        $log = $t_log->log_word_add_view();
        $vars = $log->api_json_array([], $msg);
        $t->assert_key_not_exists($test_name, json_fields::OTHER_VALUES, $vars);
        $msg->reset();

        // the language of a translation is sent, so that the undo changes the text of this language
        $test_name = 'language of a changed translation';
        $log = $t_log->log_word_add_description();
        $log->language_id = languages::TRANSLATE_ID;
        $vars = $log->api_json_array([], $msg);
        $t->assert($test_name, $vars[json_fields::LANGUAGE] ?? 0, languages::TRANSLATE_ID);
        $msg->reset();

        // negative: a change in the default language sends no language
        $test_name = 'no language of a change in the default language';
        $log->language_id = null;
        $vars = $log->api_json_array([], $msg);
        $t->assert_key_not_exists($test_name, json_fields::LANGUAGE, $vars);
        $test_name = '... also if the default language is set';
        $log->language_id = languages::DEFAULT_ID;
        $vars = $log->api_json_array([], $msg);
        $t->assert_key_not_exists($test_name, json_fields::LANGUAGE, $vars);
        $msg->reset();

        // the old value of an updated named object field
        $test_name = 'old value of a change';
        $log = $t_log->log_word_update();
        $vars = $log->api_json_array([], $msg);
        $t->assert($test_name, $vars[json_fields::OLD_VALUE] ?? '', word_names::TEST_RENAMED);
        $msg->reset();

        // negative: an added field has no old value
        $test_name = 'no old value of an add';
        $log = $t_log->log_word_add();
        $vars = $log->api_json_array([], $msg);
        $t->assert_null($test_name, $vars[json_fields::OLD_VALUE]);
        $msg->reset();

        // the standard value of a user overwrite
        $test_name = 'std value of an overwrite';
        $log = $t_log->log_component_overwrite();
        $log->std_value = components::WORD_COM;
        $vars = $log->api_json_array([], $msg);
        $t->assert($test_name, $vars[json_fields::STD_VALUE] ?? '', components::WORD_COM);
        $msg->reset();

        // negative: an overwrite without a known standard value
        $test_name = 'no std value';
        $log = $t_log->log_component_overwrite();
        $vars = $log->api_json_array([], $msg);
        $t->assert_null($test_name, $vars[json_fields::STD_VALUE]);
        $msg->reset();

        // the old value of an updated value
        $test_name = 'old value of a value change';
        $log = $t_log->log_value_update();
        $vars = $log->api_json_array([], $msg);
        $t->assert($test_name, $vars[json_fields::OLD_VALUE] ?? 0, values::SAMPLE_INT);
        $msg->reset();

        // negative: an added value has no old value
        $test_name = 'no old value of a value add';
        $log = $t_log->log_value();
        $vars = $log->api_json_array([], $msg);
        $t->assert_null($test_name, $vars[json_fields::OLD_VALUE]);
        $msg->reset();

        // the new value of an added value
        $test_name = 'new value of a value change';
        $log = $t_log->log_value();
        $vars = $log->api_json_array([], $msg);
        $t->assert($test_name, $vars[json_fields::NEW_VALUE] ?? 0, values::PI_SHORT);
        $msg->reset();

        // negative: a deleted value has no new value
        $test_name = 'no new value of a value delete';
        $log = $t_log->log_value_delete();
        $vars = $log->api_json_array([], $msg);
        $t->assert_null($test_name, $vars[json_fields::NEW_VALUE]);
        $msg->reset();

        // one json entry per change of the list
        $test_name = 'one entry per change';
        $log_lst = $t_log->log_list_user_overwrites();
        $vars = $log_lst->api_json_array([], $msg);
        $first = $vars[0];
        $t->assert($test_name, $first[json_fields::ROW_NAME], word_names::MATH);
        $msg->reset();

        // negative: an empty list results in an empty array
        $test_name = 'empty list';
        $log_lst = new change_log_list();
        $vars = $log_lst->api_json_array([], $msg);
        $t->assert($test_name, $vars, []);
        $msg->reset();

        // sql to load a log entry by field and row id
        // TODO Prio 2 check that user-specific changes are included in the list of changes
        $log = new change($t->usr1);
        $this->assert_sql_by_field_row($t, $db_con, $log);

        // sql to load a log entry by field and row id
        // TODO Prio 2 check that user-specific changes are included in the list of changes
        // each value change table has its own query name, and a norm or big group has a text id
        $grp_id = 'system_test_group_id';
        $this->assert_sql_by_field_row($t, $db_con, new change_values_prime($t->usr1));
        $this->assert_sql_by_field_row($t, $db_con, new change_values_norm($t->usr1), $grp_id);
        $this->assert_sql_by_field_row($t, $db_con, new change_values_big($t->usr1), $grp_id);
        $this->assert_sql_by_field_row($t, $db_con, new change_values_time_prime($t->usr1));
        $this->assert_sql_by_field_row($t, $db_con, new change_values_time_norm($t->usr1), $grp_id);
        $this->assert_sql_by_field_row($t, $db_con, new change_values_time_big($t->usr1), $grp_id);
        $this->assert_sql_by_field_row($t, $db_con, new change_values_text_prime($t->usr1));
        $this->assert_sql_by_field_row($t, $db_con, new change_values_text_norm($t->usr1), $grp_id);
        $this->assert_sql_by_field_row($t, $db_con, new change_values_text_big($t->usr1), $grp_id);
        $this->assert_sql_by_field_row($t, $db_con, new change_values_geo_prime($t->usr1));
        $this->assert_sql_by_field_row($t, $db_con, new change_values_geo_norm($t->usr1), $grp_id);
        $this->assert_sql_by_field_row($t, $db_con, new change_values_geo_big($t->usr1), $grp_id);

        // sql to load a field by field name and table id
        $tbl = new change_table();
        $t->assert_sql_by_name($sc, $tbl);
        $t->assert_sql_by_code_id($sc, $tbl);

        // sql to load a field by field name and table id
        $fld = new change_field();
        $this->assert_sql_field_by_name_and_id($t, $db_con, $fld);

        // sql to load a log entry by field and row id
        $log = new change_link($t->usr1);
        $this->assert_sql_link_by_table($t, $db_con, $log);

        // sql to delete the value change log of a value during the test cleanup
        $this->assert_value_change_log_del_qp($t, $db_con);

        // sql to delete the change log of already deleted test rows during the test cleanup
        $this->assert_change_log_deleted_qp($t, $db_con);

        // sql to delete the change log of a time series value during the test cleanup
        $this->assert_value_time_series_change_log_del_qp($t, $db_con);

        $t->subheader($ts . 'add');

        // a change is added to the change list
        $test_name = 'add a change';
        $log_lst = new change_log_list();
        $added = $log_lst->add($t_log->log_word_add());
        $t->assert_true($test_name, $added);

        // negative: a missing change is not added
        $test_name = 'add no change for null';
        $log_lst = new change_log_list();
        $added = $log_lst->add(null);
        $t->assert_false($test_name, $added);

        // a link change is added to the link change list
        $test_name = 'add a link change';
        $cl_lst = new change_log_link_list();
        $added = $cl_lst->add($t_log->log_link());
        $t->assert_true($test_name, $added);

        // negative: a missing link change is not added
        $test_name = 'add no link change for null';
        $cl_lst = new change_log_link_list();
        $added = $cl_lst->add(null);
        $t->assert_false($test_name, $added);

        $t->subheader($ts . 'sql list statement');

        // prepare the objects for the tests
        $wrd = $t_wrd->word();
        $trp = new triple($t->usr1);
        $trp->set(triple_names::PI_ID, triple_names::PI_NAME);


        $t->subheader($ts . 'api');

        $log_lst = $t_log->log_list_named();
        $t->assert_api($log_lst);


        $t->subheader($ts . 'debug id');

        // change_log: the debug id of the base log entry shows the changed table
        $test_name = 'base log with table';
        $chg = $t_log->log_base_word_add();
        $dsp = $chg->dsp_id();
        $t->assert_text_contains($test_name, $dsp, change_tables::WORD);

        // negative: a base log entry without table shows no table
        $test_name = 'base log without table';
        $chg = $t_log->log_base();
        $dsp = $chg->dsp_id();
        $t->assert_text_not_contains($test_name, $dsp, change_tables::WORD);

        // change: the debug id of an update shows the value before the change
        $test_name = 'named log with old value';
        $chg = $t_log->log_word_update();
        $dsp = $chg->dsp_id();
        $t->assert_text_contains($test_name, $dsp, word_names::TEST_RENAMED);

        // negative: an add has no value before the change
        $test_name = 'named log without old value';
        $chg = $t_log->log_word_add();
        $dsp = $chg->dsp_id();
        $t->assert_text_not_contains($test_name, $dsp, word_names::TEST_RENAMED);

        // change_value: the debug id of a value update shows the value before the change
        $test_name = 'value log with old value';
        $chg = $t_log->log_value_update();
        $dsp = $chg->dsp_id();
        $old_txt = (string)values::SAMPLE_INT;
        $t->assert_text_contains($test_name, $dsp, $old_txt);

        // negative: a value add has no value before the change
        $test_name = 'value log without old value';
        $chg = $t_log->log_value();
        $dsp = $chg->dsp_id();
        $old_txt = (string)values::SAMPLE_INT;
        $t->assert_text_not_contains($test_name, $dsp, $old_txt);

        // change_link: the debug id shows the linked from object
        $test_name = 'link log with from object';
        $chg = $t_log->log_link_named();
        $dsp = $chg->dsp_id();
        $t->assert_text_contains($test_name, $dsp, word_names::CONST_NAME);

        // negative: a link log with only the ids shows no from object
        $test_name = 'link log without from object';
        $chg = $t_log->log_link();
        $dsp = $chg->dsp_id();
        $t->assert_text_not_contains($test_name, $dsp, word_names::CONST_NAME);

    }

    /**
     * @param test_cleanup $t the test environment
     * @return array a database row of the changes table with the language of a removed translation
     */
    private function translation_log_row(test_cleanup $t): array
    {
        return [
            change_log::FLD_ID => 1,
            change_log::FLD_TIME => '2026-12-07 12:00:00',
            user_db::FLD_ID => $t->usr1->id(),
            user_db::FLD_NAME => $t->usr1->name(),
            change_log::FLD_ACTION => 3,
            change::FLD_FIELD_ID => 1,
            change_log::FLD_ROW_ID => 2,
            change::FLD_OLD_VALUE => word_names::MATH,
            change::FLD_NEW_VALUE => null,
            language::FLD_ID => languages::TRANSLATE_ID
        ];
    }

    /**
     * check the load SQL statements to get a named log entry by field row
     * for all allowed SQL database dialects
     *
     * @param test_cleanup $t the test environment
     * @param sql_db $db_con does not need to be connected to a real database
     * @param change|change_value $log the user sandbox object e.g. a word
     * @param int|string $row_id the row id for the query, a text group id for a norm value
     */
    private function assert_sql_by_field_row(
        test_cleanup $t,
        sql_db       $db_con,
        change|change_value $log,
        int|string   $row_id = 2
    ): void
    {
        // check the Postgres query syntax
        $db_con->db_type = sql_db::POSTGRES;
        $qp = $log->load_sql_by_field_row($db_con->sql_creator(), 1, $row_id);
        $result = $t->assert_qp($qp, $db_con->db_type);

        // ... and check the MySQL query syntax
        if ($result) {
            $db_con->db_type = sql_db::MYSQL;
            $qp = $log->load_sql_by_field_row($db_con->sql_creator(), 1, $row_id);
            $t->assert_qp($qp, $db_con->db_type);
        }
    }

    /**
     * TODO Prio 2 use sql files instead of fixed text to use the ide syntax check
     * check the sql statement creation of test_base::value_change_log_del_qp, which the test cleanup
     * uses to delete the change log of a value from one value change table
     *
     * @param test_cleanup $t the test environment
     * @param sql_db $db_con does not need to be connected to a real database
     */
    private function assert_value_change_log_del_qp(test_cleanup $t, sql_db $db_con): void
    {
        // a norm value group has a text group id, so the delete of the change_values_norm change log
        // declares a text parameter (the change table name is resolved via the sql creator like the
        // test cleanup does in test_base::delete_value_change_log)
        $db_con->db_type = sql_db::POSTGRES;
        $sc = $db_con->sql_creator();
        $sc->set_class(change_values_norm::class);
        $tbl_norm = $sc->get_table();
        $qp = $t->value_change_log_del_qp($sc, change_values_norm::class, $tbl_norm, 'system_test_group_id');
        $test_name = 'delete value change log of a norm group (postgres)';
        $t->assert_sql($test_name, $qp->sql,
            'PREPARE change_values_norm_del_by_grp (text) AS DELETE FROM change_values_norm WHERE group_id = $1;');

        $test_name = 'delete value change log query name';
        $t->assert($test_name, $qp->name, 'change_values_norm_del_by_grp');

        $test_name = 'delete value change log passes the group id as the parameter';
        $t->assert($test_name, implode(',', $qp->par), 'system_test_group_id');

        // the same delete for mysql uses the question mark parameter (fresh creator per statement)
        $db_con->db_type = sql_db::MYSQL;
        $sc = $db_con->sql_creator();
        $sc->set_class(change_values_norm::class);
        $qp = $t->value_change_log_del_qp($sc, change_values_norm::class, $tbl_norm, 'system_test_group_id');
        $test_name = 'delete value change log of a norm group (mysql)';
        $t->assert_sql($test_name, $qp->sql,
            "PREPARE change_values_norm_del_by_grp FROM 'DELETE FROM change_values_norm WHERE group_id = ?';");

        // a prime value group has an integer group id, so the delete declares a bigint parameter and
        // targets the change_values_prime table
        $db_con->db_type = sql_db::POSTGRES;
        $sc = $db_con->sql_creator();
        $sc->set_class(change_values_prime::class);
        $tbl_prime = $sc->get_table();
        $qp = $t->value_change_log_del_qp($sc, change_values_prime::class, $tbl_prime, 1);
        $test_name = 'delete value change log of a prime group (postgres)';
        $t->assert_sql($test_name, $qp->sql,
            'PREPARE change_values_prime_del_by_grp (bigint) AS DELETE FROM change_values_prime WHERE group_id = $1;');

        // the prime delete declares a bigint parameter, not the text parameter of a norm group
        $test_name = 'the prime value change log delete declares a bigint not a text parameter';
        $t->assert_text_not_contains($test_name, $qp->sql, '(text)');
    }

    /**
     * check the sql statement creation of test_base::change_log_deleted_qp, which the test cleanup
     * uses to delete the change log of already deleted test rows by the reserved test name part
     *
     * @param test_cleanup $t the test environment
     * @param sql_db $db_con does not need to be connected to a real database
     */
    private function assert_change_log_deleted_qp(test_cleanup $t, sql_db $db_con): void
    {
        // an already deleted test row is detected by the reserved test name part in the old or new
        // value, so the delete of the changes table declares two text like parameters
        $db_con->db_type = sql_db::POSTGRES;
        $qp = $t->change_log_deleted_qp($db_con->sql_creator());
        $test_name = 'delete change log of deleted test rows (postgres)';
        $t->assert_sql($test_name, $qp->sql,
            'PREPARE change_del_by_test_name (text, text) AS DELETE FROM changes WHERE old_value LIKE $1 OR new_value LIKE $2;');

        $test_name = 'delete change log of deleted test rows query name';
        $t->assert($test_name, $qp->name, 'change_del_by_test_name');

        // both parameters are the reserved test name part followed by a wildcard
        $like = test_cleanup::TEST_ROW_NAME_PART . '%';
        $test_name = 'delete change log of deleted test rows passes the test name pattern as both parameters';
        $t->assert($test_name, implode(',', $qp->par), $like . ',' . $like);

        // the postgres statement uses numbered parameters, not the mysql question mark
        $test_name = 'the postgres deleted test row delete has no mysql question mark parameter';
        $t->assert_text_not_contains($test_name, $qp->sql, '?');

        // the same delete for mysql uses the question mark parameters
        $db_con->db_type = sql_db::MYSQL;
        $qp = $t->change_log_deleted_qp($db_con->sql_creator());
        $test_name = 'delete change log of deleted test rows (mysql)';
        $t->assert_sql($test_name, $qp->sql,
            "PREPARE change_del_by_test_name FROM 'DELETE FROM changes WHERE old_value LIKE ? OR new_value LIKE ?';");
    }

    /**
     * check the sql statement creation of test_base::value_time_series_change_log_del_qp, which the
     * test cleanup uses to delete the change log of a time series value from the changes table
     *
     * @param test_cleanup $t the test environment
     * @param sql_db $db_con does not need to be connected to a real database
     */
    private function assert_value_time_series_change_log_del_qp(test_cleanup $t, sql_db $db_con): void
    {
        // a time series value logs to the changes table keyed by its value_time_series_id, so the
        // delete removes the changes of that row whose field belongs to one of the time series tables;
        // the sample table ids must be inlined into the subquery (see resources/db/log/changes_del_by_ts_id.sql)
        $tbl_ids = [1, 2];

        // check the Postgres query syntax
        $db_con->db_type = sql_db::POSTGRES;
        $qp = $t->value_time_series_change_log_del_qp($db_con->sql_creator(), 1, $tbl_ids);
        $result = $t->assert_qp($qp, $db_con->db_type);

        $test_name = 'delete time series change log passes the value time series id as the parameter';
        $t->assert($test_name, implode(',', $qp->par), '1');

        // ... and check the MySQL query syntax
        if ($result) {
            $db_con->db_type = sql_db::MYSQL;
            $qp = $t->value_time_series_change_log_del_qp($db_con->sql_creator(), 1, $tbl_ids);
            $t->assert_qp($qp, $db_con->db_type);
        }
    }

    /**
     * check the load SQL statements to get a link log entry by table
     * for all allowed SQL database dialects
     *
     * @param test_cleanup $t the test environment
     * @param sql_db $db_con does not need to be connected to a real database
     * @param change_field $fld the user sandbox object e.g. a word
     */
    private function assert_sql_field_by_name_and_id(test_cleanup $t, sql_db $db_con, change_field $fld): void
    {
        // check the Postgres query syntax
        $db_con->db_type = sql_db::POSTGRES;
        $qp = $fld->load_sql_by_name_and_table_id($db_con->sql_creator(), 'system_test_field_name', 1);
        $result = $t->assert_qp($qp, $db_con->db_type);

        // ... and check the MySQL query syntax
        if ($result) {
            $db_con->db_type = sql_db::MYSQL;
            $qp = $fld->load_sql_by_name_and_table_id($db_con->sql_creator(), 'system_test_field_name', 1);
            $t->assert_qp($qp, $db_con->db_type);
        }
    }

    /**
     * check the load SQL statements to get a link log entry by table
     * for all allowed SQL database dialects
     *
     * @param test_cleanup $t the test environment
     * @param sql_db $db_con does not need to be connected to a real database
     * @param change_link $log the user sandbox object e.g. a word
     */
    private function assert_sql_link_by_table(test_cleanup $t, sql_db $db_con, change_link $log): void
    {
        // check the Postgres query syntax
        $db_con->db_type = sql_db::POSTGRES;
        $qp = $log->load_sql_by_table($db_con, 1);
        $result = $t->assert_qp($qp, $db_con->db_type);

        // ... and check the MySQL query syntax
        if ($result) {
            $db_con->db_type = sql_db::MYSQL;
            $qp = $log->load_sql_by_table($db_con, 1);
            $t->assert_qp($qp, $db_con->db_type);
        }
    }

    /**
     * check the load SQL statements to get a list of log entries by object field
     * for all allowed SQL database dialects
     *
     * @param test_cleanup $t the test environment
     * @param sql_db $db_con does not need to be connected to a real database
     * @param change_log_list $log_lst the user sandbox object e.g. a word
     * @param int|null $lan_id the language of the changes or null for the changes of every language
     */
    private function assert_sql_list_by_field(
        string          $class,
        string          $field_name,
        int|string      $id,
        change_log_list $log_lst,
        sql_db          $db_con,
        test_cleanup    $t,
        string          $test_name = '',
        ?int            $lan_id = null
    ): void
    {
        $sc = $db_con->sql_creator();

        // check the Postgres query syntax
        $sc->db_type = sql_db::POSTGRES;
        $qp = $log_lst->load_sql_obj_fld(
            $sc,
            $class,
            $field_name,
            $id,
            $t->usr1,
            $lan_id);
        $result = $t->assert_qp($qp, $sc->db_type, $test_name);

        // ... and check the MySQL query syntax
        if ($result) {
            $sc->db_type = sql_db::MYSQL;
            $qp = $log_lst->load_sql_obj_fld(
                $sc,
                $class,
                $field_name,
                $id,
                $t->usr1,
                $lan_id);
            $t->assert_qp($qp, $sc->db_type, $test_name);
        }
    }

    /**
     * check the sql to load the link changes of one object for Postgres and MySQL
     *
     * @param string $class the class of the object whose link changes are loaded
     * @param int|string $id the database id of the object
     * @param change_log_link_list $cl_lst the link change list that creates the sql
     * @param sql_db $db_con the unit test db connection that creates the sql creator
     * @param test_cleanup $t the test environment
     * @return void
     */
    private function assert_sql_link_list_by_obj(
        string               $class,
        int|string           $id,
        change_log_link_list $cl_lst,
        sql_db               $db_con,
        test_cleanup         $t): void
    {
        $sc = $db_con->sql_creator();

        // check the Postgres query syntax
        $sc->db_type = sql_db::POSTGRES;
        $qp = $cl_lst->load_sql_by_obj($sc, $class, $id, $t->usr1);
        $result = $t->assert_qp($qp, $sc->db_type);

        // ... and check the MySQL query syntax
        if ($result) {
            $sc->db_type = sql_db::MYSQL;
            $qp = $cl_lst->load_sql_by_obj($sc, $class, $id, $t->usr1);
            $t->assert_qp($qp, $sc->db_type);
        }
    }

    /**
     * check the load SQL statements to get the last log entries of an object
     *
     * @param string $class the class of the object whose changes are loaded
     * @param int|string $id the database id of the object
     * @param change_log_list $log_lst the change log list that creates the sql
     * @param sql_db $db_con does not need to be connected to a real database
     * @param test_cleanup $t the test environment
     * @param int|null $lan_id the language of the changes or null for the changes of every language
     */
    private function assert_sql_list_last(
        string          $class,
        int|string      $id,
        change_log_list $log_lst,
        sql_db          $db_con,
        test_cleanup    $t,
        ?int            $lan_id = null): void
    {
        $sc = $db_con->sql_creator();

        // check the Postgres query syntax
        $sc->db_type = sql_db::POSTGRES;
        $qp = $log_lst->load_sql_obj_last(
            $sc,
            $class,
            $id,
            $t->usr1,
            $lan_id);
        $result = $t->assert_qp($qp, $sc->db_type);

        // ... and check the MySQL query syntax
        if ($result) {
            $sc->db_type = sql_db::MYSQL;
            $qp = $log_lst->load_sql_obj_last(
                $sc,
                $class,
                $id,
                $t->usr1,
                $lan_id);
            $t->assert_qp($qp, $sc->db_type);
        }
    }

    /**
     * check the load SQL statements to get the value overwrites of a user from one value change
     * table for all allowed SQL database dialects
     *
     * @param test_cleanup $t the test environment
     * @param sql_creator $sc a sql creator object that can be empty
     * @param change_log_list $log_lst the change log list object for the sql creation
     * @param change_value $log_val an empty log object of the value change class to read
     * @return void
     */
    private function assert_sql_by_user_value(
        test_cleanup    $t,
        sql_creator     $sc,
        change_log_list $log_lst,
        change_value    $log_val
    ): void
    {
        // check the Postgres query syntax
        $sc->reset(sql_db::POSTGRES);
        $qp = $log_lst->load_sql_by_user_value($sc, $t->usr1, $log_val);
        $result = $t->assert_qp($qp, $sc->db_type);

        // ... and check the MySQL query syntax
        if ($result) {
            $sc->reset(sql_db::MYSQL);
            $qp = $log_lst->load_sql_by_user_value($sc, $t->usr1, $log_val);
            $t->assert_qp($qp, $sc->db_type);
        }
    }

}
