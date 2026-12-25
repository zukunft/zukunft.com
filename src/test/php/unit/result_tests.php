<?php

/*

    test/unit/result.php - unit testing of the FORMULA VALUE functions
    ---------------------------
  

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
use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_field_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type_list;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula;
use Zukunft\ZukunftCom\main\php\cfg\group\group;
use Zukunft\ZukunftCom\main\php\cfg\group\group_id;
use Zukunft\ZukunftCom\main\php\cfg\group\group_list;
use Zukunft\ZukunftCom\main\php\cfg\group\result_id;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_list;
use Zukunft\ZukunftCom\main\php\cfg\result\result;
use Zukunft\ZukunftCom\main\php\cfg\result\result_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user_db;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\value\value_list;
use Zukunft\ZukunftCom\main\php\shared\const\fields\result_fields;
use Zukunft\ZukunftCom\main\php\shared\const\results;
use Zukunft\ZukunftCom\main\php\shared\const\values;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\types\api_type_list;
use Zukunft\ZukunftCom\main\php\shared\types\api_types;
use Zukunft\ZukunftCom\main\php\shared\types\share_types;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\component\execute\system_form;
use Zukunft\ZukunftCom\main\php\web\formula\formula as formula_ui;
use Zukunft\ZukunftCom\main\php\web\result\result as result_ui;
use Zukunft\ZukunftCom\main\php\web\result\result_list as result_list_ui;
use Zukunft\ZukunftCom\main\php\web\user\user_message as user_message_ui;
use Zukunft\ZukunftCom\test\php\const\formula_names;
use Zukunft\ZukunftCom\test\php\const\word_names;
use Zukunft\ZukunftCom\test\php\create\test_const;
use Zukunft\ZukunftCom\test\php\create\test_figures;
use Zukunft\ZukunftCom\test\php\create\test_formulas;
use Zukunft\ZukunftCom\test\php\create\test_groups;
use Zukunft\ZukunftCom\test\php\create\test_results;
use Zukunft\ZukunftCom\test\php\create\test_words;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;
use DateTime;

include_once paths::MODEL_FORMULA . 'formula_list.php';
include_once paths::MODEL_GROUP . 'result_id.php';
include_once paths::MODEL_RESULT . 'result_list.php';
include_once paths::MODEL_VALUE . 'value_list.php';
include_once paths::SHARED . 'json_fields.php';
include_once paths::SHARED_CONST . 'values.php';
include_once paths::SHARED_CONST . 'words.php';
include_once paths::SHARED_CONST_FIELDS . 'result_fields.php';
include_once paths::SHARED_ENUM . 'messages.php';

class result_tests
{

    // the fixture file extension of a statement for a result that its source group has moved
    const string SQL_EXT_MOVED = '_moved';
    // the walk target of SCHP as stored, cut just below the tie, its calculated number and a real change of it
    const float TIE_TARGET_STORED = 420.499999;
    const float TIE_TARGET = 420.5;
    const float TIE_TARGET_CHANGED = 420.49998;
    // the biggest stored result of the test data and the same number with the noise of a float calculation
    const float BIG_NUMBER = 25304725793026;
    const float BIG_NUMBER_NOISE = 25304725793026.004;

    function run(test_cleanup $t): void
    {
        global $sys;

        // init
        $msg = new user_message();
        $msg_ui = new user_message_ui(); // a buffer for the frontend calls of this test
        $db_con = new sql_db();
        $sc = new sql_creator();
        $t_res = new test_results($t);
        $t_frm = new test_formulas($t);
        $t_grp = new test_groups($t);
        $t_wrd = new test_words($t);
        $t_fig = new test_figures($t);
        $t->name = 'result->';
        $t->resource_path = 'db/result/';

        // start the test section (ts)
        $ts = 'unit result ';
        $t->header($ts);

        $t->subheader($ts . 'sql creation');
        $res = $t_res->result_simple_1();
        $t->assert_sql_table_create($res);
        $t->assert_sql_index_create($res);
        $t->assert_sql_foreign_key_create($res);

        // check the sql to load a result by the id
        $res_prime = $t_res->result_prime();
        $res = $t_res->result();
        $res_main = $t_res->result_main();
        $res_big = $t_res->result_big();
        $t->assert_sql_by_id($sc, $res_prime);
        $t->assert_sql_by_id($sc, $res);
        $t->assert_sql_by_id($sc, $res_main);
        $t->assert_sql_by_id($sc, $res_big);
        // the load by group is checked for each result table, because the table name and its key
        // fields must always match e.g. the main table has no phrase_id_1 field
        $this->assert_sql_by_group($t, $db_con, $res_prime);
        $this->assert_sql_by_group($t, $db_con, $res);
        $this->assert_sql_by_group($t, $db_con, $res_main);
        $this->assert_sql_by_group($t, $db_con, $res_big);
        // a result of a calculation or an export has only the phrase list of its group, so the
        // table and its key fields must follow the phrase list and must not report the result as
        // prime with zero phrases (see sandbox_value::grp_key_id)
        $test_name = 'the query to load a result by a group without an id '
            . 'is the same as by the group with the id';
        $db_con->db_type = sql_db::POSTGRES;
        // the same phrases on both sides, but once without the group id
        $grp_no_id = $t_grp->group_16();
        $grp_no_id->set_id('');
        $qp_no_id = $t_res->result()->load_sql_by_grp($db_con->sql_creator(), $grp_no_id);
        $qp_id = $t_res->result()->load_sql_by_grp($db_con->sql_creator(), $t_grp->group_16());
        $t->assert($test_name, $qp_no_id->sql, $qp_id->sql);
        $this->assert_sql_by_formula_and_group($t, $db_con, $res);
        $this->assert_sql_by_formula_and_group_list($t, $db_con, $res);
        $this->assert_sql_load_std_by_group_id($t, $db_con, $res);


        $t->subheader($ts . 'sql load default statement');

        // sql to load the standard result by id
        $t->assert_sql_standard($sc, $res_prime);
        $t->assert_sql_user_changes($sc, $res_prime);

        $t->subheader($ts . 'result sql write');
        // result changes are not logged because potentially they can be reproduced
        // TODO Prio 2 check the move from prime and main if the source group does not fit the prime or main criterias (same for the formula id)
        $res_prime = $t_res->result_prime();
        $res_prime_max = $t_res->result_prime_max();
        $res_main = $t_res->result_main();
        $res_main_max = $t_res->result_main_max();
        $res_filled = $t_res->result_main_filled();
        $res = $t_res->result();
        $res_big = $t_res->result_big();
        $t->assert_sql_insert($sc, $res_prime, [sql_type::STANDARD]);
        $t->assert_sql_insert($sc, $res_prime);
        $t->assert_sql_insert($sc, $res_prime, [sql_type::USER]);
        $t->assert_sql_insert($sc, $res_prime_max);
        $t->assert_sql_insert($sc, $res_main);
        $t->assert_sql_insert($sc, $res_main_max);
        $t->assert_sql_insert($sc, $res_filled);
        $t->assert_sql_insert($sc, $res_filled, [sql_type::USER]);
        $t->assert_sql_insert($sc, $res, [sql_type::USER]);
        $t->assert_sql_insert($sc, $res_big);
        $res = $t_res->result_incomplete();
        $t->assert_sql_insert_fail($sc, $res);
        // TODO Prio 2 add tests for text, time and geo values
        $res = $t_res->result();
        $db_res_prime = $res_prime->cloned(results::TV_FLOAT);
        $db_res_prime_max = $res_prime_max->cloned(results::TV_FLOAT);
        $db_res_main = $res_main->cloned(results::TV_FLOAT);
        $db_res_filled = $res_filled->cloned(results::TV_FLOAT);
        $db_res = $res->cloned(results::TV_FLOAT);
        $db_res_big = $res_big->cloned(results::TV_FLOAT);
        $t->assert_sql_update($sc, $res_prime, $db_res_prime, [sql_type::STANDARD]);
        $t->assert_sql_update($sc, $res_prime, $db_res_prime);
        $t->assert_sql_update($sc, $res_prime, $db_res_prime, [sql_type::USER]);
        $t->assert_sql_update($sc, $res_prime_max, $db_res_prime_max);
        $t->assert_sql_update($sc, $res_main, $db_res_main);
        $t->assert_sql_update($sc, $res_main, $db_res_main, [sql_type::STANDARD]);
        $t->assert_sql_update($sc, $res_filled, $db_res_filled);
        $t->assert_sql_update($sc, $res, $db_res);
        $t->assert_sql_update($sc, $res_big, $db_res_big);
        $t->assert_sql_update($sc, $res_big, $db_res_big, [sql_type::USER]);
        // the user row of a prime, a main, a most and a big result table without log like the writes above;
        // the big result as the exclusion that the delete writes, because its number change is tested above
        $usr_res_big_ex = $t_res->result_big();
        $usr_res_big_ex->exclude();
        $usr_db_res_big = $t_res->result_big();
        $t->assert_sql_update_user($sc, $res_prime_max, $db_res_prime_max, []);
        $t->assert_sql_update_user($sc, $res_main, $db_res_main, []);
        $t->assert_sql_update_user($sc, $res, $db_res, []);
        $t->assert_sql_update_user($sc, $usr_res_big_ex, $usr_db_res_big, []);
        foreach ([$res_prime, $res_main, $res, $res_big] as $res_mark) {
            $this->assert_sql_mark_of_all($t, $sc, $res_mark);
        }
        $test_name = 'the mark of a main result selects the row by the formula and not by the first phrase';
        $sc->reset(sql_db::POSTGRES);
        $mark_par = $t_res->result_main_max()->sql_mark_of_all($sc, true, false)->par;
        $mark_frm_id = $mark_par[1] ?? 0;
        $t->assert($test_name, $mark_frm_id, formula_names::SCALE_TO_SEC_ID);
        // the owner cannot be calculated again, so only this change of a result is logged
        foreach ([$t_res->result_prime(), $t_res->result_main(), $t_res->result(), $t_res->result_big()] as $res_own) {
            $res_own->set_last_update(new DateTime(values::TIME));
            $t->assert_sql_update_owner($sc, $t->usr2, $res_own);
            // negative: no statement if the owner stays the same
            $test_name = 'no statement for the same owner of ' . $res_own->dsp_id();
            $msg_adm = new user_message($t->usr_admin);
            $qp_name = $res_own->clone_all()->sql_update_owner($sc, $res_own, $msg_adm)?->name;
            $t->assert_null($test_name, $qp_name);
            // negative: no right, so the owner is not changed without any read or write
            $test_name = '... and a user who is no admin cannot take it over';
            $t->assert_false($test_name, $res_own->take_ownership(new user_message($t->usr1)));
        }
        // a result that its source group has moved to the standard table is selected and logged by its text key
        $test_name = 'the owner change of a moved result selects and logs the row by its text key';
        $db_moved = $t_res->result_src_grp_big();
        $res_moved = $t_res->result_src_grp_big();
        $res_moved->set_user($t->usr2);
        $moved_par = $res_moved->sql_update_owner($sc, $db_moved, new user_message($t->usr_admin))?->par ?? [];
        $t->assert_true($test_name, in_array($db_moved->id(), $moved_par, true));
        // negative: the id of its prime group is no key of the standard table
        $test_name = '... and not by the id of its prime group';
        $t->assert_false($test_name, in_array($db_moved->grp()->id(), $moved_par, true));
        $test_name = 'no user row update of a result if the user row has already all overwrites';
        $qp = $usr_db_res_big->sql_update_user($sc, $usr_db_res_big, $msg, new sql_type_list());
        $qp_name = $qp?->name;
        $t->assert_null($test_name, $qp_name);
        // the insert of the user row with the fields that differ from the standard row; the most table
        // is covered by the insert of the user row above, which is the same prepared statement
        $t->assert_sql_save_fields($sc, $res_prime_max, $db_res_prime_max);
        $t->assert_sql_save_fields($sc, $res_main, $db_res_main);
        $t->assert_sql_save_fields($sc, $res_big, $db_res_big);
        $t->assert_sql_delete($sc, $res_prime);
        $t->assert_sql_delete($sc, $res_prime, [sql_type::USER]);
        // is covered already by the horizontal tests
        //$t->assert_sql_delete($sc, $res);
        $t->assert_sql_delete($sc, $res, [sql_type::USER]);
        // the named delete without change log of a row of a user is the user delete above (docs/llm/architecture.md),
        // so it is compared with that statement and not with its fixture again, which would repeat the unique sql name
        $test_name = 'the delete of a row of a user without change log is the user delete';
        foreach ([sql_db::POSTGRES, sql_db::MYSQL] as $db_type) {
            $sc->reset($db_type);
            $usr_del_qp = $res->sql_delete_user_no_log($sc, $msg);
            $sc->reset($db_type);
            $usr_del_qp_expected = $res->sql_delete($sc, $msg, new sql_type_list([sql_type::USER]));
            $t->assert($test_name . ' (' . $db_type . ')',
                $usr_del_qp->name . ' ' . $usr_del_qp->sql,
                $usr_del_qp_expected->name . ' ' . $usr_del_qp_expected->sql);
        }
        $sc->reset(sql_db::POSTGRES);

        $t->subheader($ts . 'result base object handling');
        $res = $t_res->result_main_filled();
        $t->assert_reset($res);

        // the job saves a result again only for a real difference, so that it keeps e.g. a stored tie target
        $t->subheader($ts . 'difference to the stored number');
        $test_name = 'a number cut at the sixth decimal is no difference';
        $res = new result($t->usr1);
        $res->set_number(self::TIE_TARGET_STORED);
        $t->assert_false($test_name, $res->differs_from_stored(self::TIE_TARGET));
        $test_name = '... nor the float noise of a big number';
        $res->set_number(self::BIG_NUMBER);
        $t->assert_false($test_name, $res->differs_from_stored(self::BIG_NUMBER_NOISE));
        $test_name = 'but a change in the fifth decimal is';
        $res->set_number(self::TIE_TARGET_STORED);
        $t->assert_true($test_name, $res->differs_from_stored(self::TIE_TARGET_CHANGED));
        $test_name = '... and a number without a stored one';
        $res->set_number(null);
        $t->assert_true($test_name, $res->differs_from_stored(self::TIE_TARGET));

        // the job calculates a result again if its source group has all phrases of the changed number
        $t->subheader($ts . 'source phrases');
        $t_grp = new test_groups($t);
        $res_src = $t_res->result_src_grp_big();
        $src_ids = $t_grp->group_16()->phrase_list()->id_lst();
        $test_name = 'a result is calculated of the phrases of its source group';
        $t->assert_true($test_name, $res_src->has_source_phrases($src_ids));
        $test_name = '... and of a part of them';
        $t->assert_true($test_name, $res_src->has_source_phrases([$src_ids[0]]));
        // negative: one phrase outside the source group is enough
        $test_name = '... but not of a phrase that is not in the source group';
        $t->assert_false($test_name, $res_src->has_source_phrases([$src_ids[0], word_names::POVERTY_ID]));
        $test_name = '... also not of the phrases of the source group that it had before';
        $res_src->set_src_grp($t_grp->group_prime_3());
        $t->assert_false($test_name, $res_src->has_source_phrases($src_ids));

        // the job of a deleted value ends without a number and without an error for a result that has lost its input
        $t->subheader($ts . 'lost input');
        $test_name = 'a result that misses a needed value has lost its input';
        $res_missing = $t_res->result_simple();
        $res_missing->val_missing = true;
        $t->assert_true($test_name, result::lost_input([$res_missing]));
        // negative: a result with all its values is no lost input, so a recalculation without one number is reported
        $test_name = '... but not a result with all its values';
        $t->assert_false($test_name, result::lost_input([$res_missing, $t_res->result_simple()]));
        $test_name = '... and not a row without any result';
        $t->assert_false($test_name, result::lost_input([]));

        // the number of a result that has lost its input is kept in the user row marked as outdated
        $t->subheader($ts . 'outdated');
        $test_name = 'the update of the user row of an outdated result sets the mark';
        $res_old = $t_res->result_simple();
        $res_old->outdated = true;
        $usr_tbl = new sql_type_list([sql_type::USER]);
        $fld_lst = $res_old->db_fields_changed($t_res->result_simple(), $msg, $usr_tbl);
        $t->assert($test_name, $fld_lst->get_value(result_fields::FLD_OUTDATED), 1);
        $test_name = '... and a number calculated again sets the user row to current';
        $fld_lst = $t_res->result_simple()->db_fields_changed($res_old, $msg, $usr_tbl);
        $t->assert($test_name, $fld_lst->get_value(result_fields::FLD_OUTDATED), 0);
        $test_name = '... also for a new user row, so that it does not get the mark of the standard result';
        $usr_ins = new sql_type_list([sql_type::USER, sql_type::INSERT]);
        $fld_lst = $t_res->result_simple()->db_fields_changed($t_res->result_simple(), $msg, $usr_ins);
        $t->assert($test_name, $fld_lst->get_value(result_fields::FLD_OUTDATED), 0);
        $test_name = 'the standard result of all users gets the mark';
        $fld_lst = $res_old->db_fields_changed($t_res->result_simple(), $msg);
        $t->assert($test_name, $fld_lst->get_value(result_fields::FLD_OUTDATED), 1);
        $test_name = '... and a number calculated again clears it';
        $fld_lst = $t_res->result_simple()->db_fields_changed($res_old, $msg);
        $t->assert_true($test_name, $fld_lst->has_name(result_fields::FLD_OUTDATED));
        $t->assert_null($test_name, $fld_lst->get_value(result_fields::FLD_OUTDATED));
        // negative: the pure key value table has no mark and an unchanged mark is not written
        $test_name = '... but the key value table of the standard results has no mark';
        $fld_lst = $res_old->db_fields_changed($t_res->result_simple(), $msg, new sql_type_list([sql_type::STANDARD]));
        $t->assert_false($test_name, $fld_lst->has_name(result_fields::FLD_OUTDATED));
        $test_name = '... and an update of a current result writes none';
        $fld_lst = $t_res->result_simple()->db_fields_changed($t_res->result_simple(), $msg, $usr_tbl);
        $t->assert_false($test_name, $fld_lst->has_name(result_fields::FLD_OUTDATED));
        // one update for the standard result and one for the rows of all users (result::save_mark_of_all)
        $test_name = 'the mark of the rows of all users is set without selecting a user';
        $sql_all = $res_old->sql_mark_of_all(new sql_creator(), true, true)->sql;
        $t->assert_text_contains($test_name, $sql_all, 'user_results');
        $t->assert_text_not_contains($test_name, $sql_all, user_db::FLD_ID);
        $test_name = '... and the mark of the standard result in the main table';
        $sql_std = $res_old->sql_mark_of_all(new sql_creator(), true, false)->sql;
        $t->assert_text_contains($test_name, $sql_std, result_fields::FLD_OUTDATED);
        $t->assert_text_not_contains($test_name, $sql_std, 'user_results');
        $test_name = 'each save of a standard number clears the mark of all, also after the job of another user';
        $t->assert_false($test_name, result::mark_of_all(true, true, true));
        $test_name = '... also if the job may not change the standard result';
        $t->assert_false($test_name, result::mark_of_all(true, true, false));
        $test_name = 'a lost input of the standard result marks all instead of clearing';
        $t->assert_true($test_name, result::mark_of_all(false, true, true));
        // negative: the number of a user and the lost input of a user change only the row of the user
        $test_name = '... but the number of a user changes only the row of the user';
        $t->assert_null($test_name, result::mark_of_all(true, false, true));
        $test_name = '... and a lost input of a user marks only the row of the user';
        $t->assert_null($test_name, result::mark_of_all(false, false, false));
        $test_name = 'a user without an own row sees the mark of the standard result';
        $t->assert_true($test_name, result::outdated_of_rows(true, null));
        $test_name = '... and a user with an own outdated row its own mark';
        $t->assert_true($test_name, result::outdated_of_rows(false, 1));
        // negative: an own current row wins over the standard mark and a current result has none
        $test_name = '... but not a user whose own row is current';
        $t->assert_false($test_name, result::outdated_of_rows(true, 0));
        $test_name = '... and not a user of a current standard result';
        $t->assert_false($test_name, result::outdated_of_rows(false, null));
        $test_name = 'the api json of an outdated result has the mark';
        $t->assert_true($test_name, $res_old->api_json_array([], $msg)[json_fields::OUTDATED] ?? false);
        $test_name = '... but not the api json of a current result';
        $t->assert_false($test_name, array_key_exists(json_fields::OUTDATED, $t_res->result_simple()->api_json_array([], $msg)));
        $msg->reset();

        $t->subheader($ts . 'api mapper');
        $test_name = 'the number of the api json is the number of the result';
        $res = new result($t->usr1);
        $res->api_mapper($t_res->result_simple()->api_json_array([], $msg), $msg);
        $t->assert($test_name, $res->number(), results::TV_INT);
        $msg->reset();
        $test_name = 'a text as the number of a result is refused';
        $res_json = $t_res->result_simple_1()->api_json_array([], $msg);
        $res_json[json_fields::NUMBER] = word_names::MATH;
        $res = new result($t->usr1);
        $t->assert_false($test_name, $res->api_mapper($res_json, $msg));
        $msg->reset();
        // the sandbox part maps the share type that all values and results have
        $test_name = 'the sandbox value part of the mapper sets the share type of the result';
        $shr_id = $sys->typ_lst->shr_typ->id(share_types::GROUP);
        $res_json = $t_res->result_simple_1()->api_json_array([], $msg);
        $res_json[json_fields::SHARE] = $shr_id;
        $res = new result($t->usr1);
        $res->api_mapper($res_json, $msg);
        $t->assert($test_name, $res->share_id(), $shr_id);
        $msg->reset();
        $test_name = 'the sandbox value part of the mapper clears the share type of a former mapping';
        $res->api_mapper($t_res->result_simple_1()->api_json_array([], $msg), $msg);
        $t->assert_null($test_name, $res->share_id());
        $msg->reset();

        $t->subheader($ts . 'api json array');
        // the phrases of the source group are sent as the context if the phrases are requested
        $test_name = 'the context phrases of a result';
        $res = $t_res->result_main_max();
        $vars = $res->api_json_array([api_types::INCL_PHRASES, api_types::TEST_MODE], $msg);
        $t->assert($test_name, $vars[json_fields::CONTEXT][0][json_fields::NAME] ?? '', word_names::CONST_NAME);
        $msg->reset();

        // negative: without the phrase flag the result has no context
        $test_name = 'no context phrases without the phrase flag';
        $res = $t_res->result_main_max();
        $vars = $res->api_json_array([api_types::TEST_MODE], $msg);
        $t->assert_key_not_exists($test_name, json_fields::CONTEXT, $vars);
        $msg->reset();

        // the formula that has created the result is sent by its id
        $test_name = 'the formula id of a result';
        $res = $t_res->result_main_max();
        $vars = $res->api_json_array([], $msg);
        $t->assert($test_name, $vars[json_fields::FORMULA_ID] ?? 0, formula_names::SCALE_TO_SEC_ID);
        $msg->reset();

        // negative: a result without a formula sends no formula id
        $test_name = 'no formula id of a result without formula';
        $res = $t_res->result_simple();
        $vars = $res->api_json_array([], $msg);
        $t->assert_key_not_exists($test_name, json_fields::FORMULA_ID, $vars);
        $msg->reset();

        // the result table must always fit the source group, because the source_group_id column
        // of the prime and main tables is a bigint, of the standard table char(112) and of the
        // big table text, so a bigger source group moves the result to a bigger table
        $t->subheader($ts . 'table selection by the source group');
        $test_name = 'a source group of 16 phrases moves a prime result to the standard table';
        $res_src_16 = $t_res->result_src_grp_big();
        $t->assert($test_name, $res_src_16->table_type()->value, sql_type::MOST->value);
        $test_name = '... which is not the prime table';
        $t->assert_false($test_name, $res_src_16->is_prime());
        $test_name = '... and has no table extension';
        $t->assert($test_name, $res_src_16->table_extension(), '');
        $test_name = '... where the result is selected by the text key of its phrases';
        $grp_id = new group_id();
        $t->assert($test_name, $res_src_16->id(), $grp_id->int2key($res_src_16->grp()->id()));
        $test_name = '... and the source group is written as a text key';
        $t->assert($test_name, $res_src_16->src_grp_field_type()->value, sql_field_type::KEY_512->value);
        $test_name = 'a source group of more than 16 phrases moves a prime result to the big table';
        $res_src_17 = $t_res->result_src_grp_17_plus();
        $t->assert($test_name, $res_src_17->table_type()->value, sql_type::BIG->value);
        $test_name = '... and the source group is written as text';
        $t->assert($test_name, $res_src_17->src_grp_field_type()->value, sql_field_type::TEXT->value);
        // negative: a prime source group keeps the result in the table of its own phrases
        $test_name = 'a prime source group keeps a prime result in the prime table';
        $res_src_prime = $t_res->result_prime();
        $t->assert($test_name, $res_src_prime->table_type()->value, sql_type::PRIME->value);
        $test_name = '... with its integer id';
        $t->assert_true($test_name, is_int($res_src_prime->id()));
        $test_name = '... and the source group is written as an integer';
        $t->assert($test_name, $res_src_prime->src_grp_field_type()->value, sql_field_type::INT->value);

        // a result moved by its source group is not found in the table of its own phrases, so the
        // load looks in the standard and in the big table with the text key (see load_moved); the
        // fallback is the same statement as the load of a result of that table, whose fixture is
        // checked above, so it is compared with that statement and not registered a second time
        $t->subheader($ts . 'load of a moved result');
        $res_moved = $t_res->result_prime();
        $prime_id = $res_moved->id();
        $test_name = 'the fallback load by id reads the standard table';
        $sc->reset(sql_db::POSTGRES);
        $qp = $res_moved->load_sql_by_id_moved($sc, $prime_id, sql_type::MOST);
        $sc->reset(sql_db::POSTGRES);
        $res_most = $t_res->result();
        $t->assert($test_name, $qp->sql, $res_most->load_sql_by_id($sc, $res_most->id())->sql);
        $test_name = '... with the text key of the prime group';
        // the parameters are keyed by name for Postgres, so the first and only one is taken
        $t->assert($test_name, array_values($qp->par)[0] ?? null, $grp_id->int2key($prime_id));
        // the reload by id() e.g. of the export resets the source group, so the text key alone
        // must select the standard table and not the prime phrase id columns
        $test_name = 'the reload by the text key of a moved result reads the standard table';
        $sc->reset(sql_db::POSTGRES);
        $res_reload = $t_res->result_prime();
        $qp_reload = $res_reload->load_sql_by_id($sc, $grp_id->int2key($prime_id));
        $t->assert($test_name, $qp_reload->sql, $qp->sql);
        $test_name = '... and then the big table';
        $sc->reset(sql_db::POSTGRES);
        $qp_big = $t_res->result_prime()->load_sql_by_id_moved($sc, $prime_id, sql_type::BIG);
        $sc->reset(sql_db::POSTGRES);
        $res_big_tbl = $t_res->result_big();
        $t->assert($test_name, $qp_big->sql, $res_big_tbl->load_sql_by_id($sc, $res_big_tbl->id())->sql);
        $test_name = 'the fallback load by group reads the standard table';
        $sc->reset(sql_db::POSTGRES);
        $res_grp = $t_res->result_prime();
        $qp_grp = $res_grp->load_sql_by_grp_moved($sc, $res_grp->grp(), sql_type::MOST);
        $sc->reset(sql_db::POSTGRES);
        $res_most_grp = $t_res->result();
        $t->assert($test_name, $qp_grp->sql, $res_most_grp->load_sql_by_grp($sc, $res_most_grp->grp())->sql);
        // negative: the fallback load by group in the big table is not the one of the standard table
        $test_name = '... but the fallback load by group in the big table reads another table';
        $sc->reset(sql_db::POSTGRES);
        $res_prime = $t_res->result_prime();
        $grp_moved = $res_grp->grp();
        $qp_grp_big = $res_prime->load_sql_by_grp_moved($sc, $grp_moved, sql_type::BIG);
        $t->assert_not($test_name, $qp_grp_big->sql, $qp_grp->sql);
        // negative: without the fallback the load reads the table of the own phrases
        $test_name = 'the normal load by id does not read the standard table';
        $sc->reset(sql_db::POSTGRES);
        $qp_prime = $t_res->result_prime()->load_sql_by_id($sc, $prime_id);
        $t->assert_true($test_name, $qp_prime->name != $qp->name);
        $test_name = 'a prime result can be moved to the standard and the big table';
        $moved_types = array_map(fn($typ) => $typ->value, $t_res->result_prime()->moved_table_types());
        $t->assert($test_name, $moved_types, [sql_type::MOST->value, sql_type::BIG->value]);
        $test_name = '... but a big result cannot be moved';
        $t->assert($test_name, $t_res->result_src_grp_17_plus()->moved_table_types(), []);

        // a moved result is inserted with the text key of the table it has been moved to and
        // without the phrase id columns of the prime table
        $t->subheader($ts . 'insert of a moved result');
        $this->assert_sql_insert_moved($t, $sc, $t_res->result_src_grp_big());
        $this->assert_sql_insert_moved($t, $sc, $t_res->result_src_grp_17_plus());
        $sc->reset(sql_db::POSTGRES);
        $res_ins = $t_res->result_src_grp_big();
        $qp_ins = $res_ins->sql_insert($sc, $msg);
        $test_name = 'the insert of a moved result writes the text key';
        // the group id is the first field of the insert and the parameters are keyed by name
        $t->assert($test_name, array_values($qp_ins->par)[0] ?? null, $res_ins->id());
        // negative: the moved result has no phrase id columns, so writing them would fail
        $test_name = '... and no phrase id column';
        $t->assert_text_not_contains($test_name, $qp_ins->sql, phrase::FLD_ID . '_1');
        $test_name = 'the source group follows the table, so a prime source group of the standard table is text';
        $t->assert($test_name, $t_res->result()->src_grp_field_type()->value, sql_field_type::KEY_512->value);
        $msg->reset();

        // a new source group can move a saved result to another table, so the save removes the
        // row of the old table instead of leaving a second row for the same result
        $t->subheader($ts . 'save of a moved result');
        $test_name = 'a row in the prime table must move if the source group needs the standard table';
        $t->assert_true($test_name, $t_res->result_src_grp_big()->row_in_other_table($t_res->result_prime()));
        // negative: a row in the table that fits the source group stays where it is
        $test_name = 'a row in the table that fits the source group is updated in place';
        $t->assert_false($test_name, $t_res->result_prime()->row_in_other_table($t_res->result_prime()));

        // a result is removed without change log by result_list::db_delete_no_log,
        // so the delete of a single result is refused instead of reporting a delete that has not been done
        $t->subheader($ts . 'delete of a single result');
        $del_msg = new user_message();
        $del_ok = true;
        $del_call = function () use ($t_res, $del_msg, &$del_ok) {
            $del_ok = $t_res->result_prime()->del($del_msg);
        };
        $test_name = 'the delete of a single result reports that it is refused';
        $t->assert_log_err($test_name, $del_call, 'result_list::db_delete_no_log', $del_msg);
        $test_name = '... and returns false';
        $t->assert_false($test_name, $del_ok);
        $test_name = '... and the message is not ok';
        $t->assert_false($test_name, $del_msg->is_ok());

        // the text key of a prime group names the same phrases in the order of the text keys
        $t->subheader($ts . 'text key of a prime group');
        $prime_id = $t_res->result_prime()->grp()->id();
        $prime_phr_ids = $grp_id->get_array($prime_id);
        sort($prime_phr_ids);
        $test_name = 'the text key of a prime group of one phrase is the compact key of the phrase without padding';
        $t->assert($test_name, $grp_id->int2key($prime_id), $grp_id->int2alpha_num($prime_phr_ids[0]));
        $test_name = '... and names the same phrases';
        $t->assert($test_name, $grp_id->get_array($grp_id->int2key($prime_id)), $prime_phr_ids);
        // negative: a triple keeps its sign, so the text key never names a word instead
        $test_name = 'the text key of a group with a triple keeps the triple';
        $trp_id = $t_grp->group_e()->id();
        $trp_phr_ids = $grp_id->get_array($trp_id);
        sort($trp_phr_ids);
        $t->assert($test_name, $grp_id->get_array($grp_id->int2key($trp_id)), $trp_phr_ids);
        // the result page shows the values, formulas and results used for the calculation; the
        // saved source phrases name these numbers exactly, so a number must carry all of them
        $test_name = 'the used numbers are selected by the source phrases of the calculation';
        $res_src = $t_res->result_main_max();
        [$phr_lst, $any_phrase] = $res_src->used_phrase_selection($msg);
        $t->assert($test_name, $phr_lst->name(), $res_src->source_group()->phrase_list()->name());
        $test_name = '... and only a number with all of them is used';
        $t->assert_false($test_name, $any_phrase);
        // the page asks for the selection for each used list, so it is decided once per result
        $test_name = '... and a second call returns the same selection without deciding again';
        [$phr_lst_again] = $res_src->used_phrase_selection($msg);
        $t->assert_true($test_name, $phr_lst_again === $phr_lst);
        // negative: a new source group selects other numbers, so the remembered selection is dropped
        $test_name = '... but a new source group is used for the selection';
        $res_src->set_src_grp(new group($t->usr1));
        [, $any_after] = $res_src->used_phrase_selection($msg);
        $t->assert_true($test_name, $any_after);
        $msg->reset();
        // negative: an empty source group replaces the phrases of the old one
        $test_name = '... and the phrases of the old source group are dropped';
        $res_drop = $t_res->result_main_max();
        $res_drop->set_src_grp(new group($t->usr1));
        $t->assert($test_name, $res_drop->source_group()->phrase_list()->names(), []);

        // negative: a result saved without the source group (e.g. imported without a context) falls
        // back to its own phrases, where any match makes a number related, so that the page of
        // such a result is not empty
        $test_name = 'without a source group the used numbers are selected by the result phrases';
        $res_no_src = $t_res->result_simple();
        [$phr_lst_fb, $any_fallback] = $res_no_src->used_phrase_selection($msg);
        $t->assert($test_name, $phr_lst_fb->name(), $res_no_src->grp()->phrase_list()->name());
        $test_name = '... where a number with any of them is related';
        $t->assert_true($test_name, $any_fallback);
        $msg->reset();
        // negative: the source group of such a result names no phrase
        $test_name = '... because its source group is empty';
        $src_names = $res_no_src->source_group()->phrase_list()->names();
        $t->assert($test_name, $src_names, []);

        // a calculation that has used nothing sends the empty lists, because only an empty list
        // tells the page that nothing has been used, whereas a missing list says that the result
        // has not been asked for it (see ui_list::values_used)
        $test_name = 'a result that has used nothing sends an empty list of used values';
        $res_none = $t_res->result_main_max();
        $res_none->values_used = new value_list($t->usr1);
        $res_none->formulas_used = new formula_list($t->usr1);
        $res_none->results_used = new result_list($t->usr1);
        $none_json = json_decode($res_none->api_json(
            [api_types::TEST_MODE, api_types::INCL_RELATED, api_types::INCL_USED], $msg), true);
        $t->assert_key_exists($test_name, json_fields::VALUES, $none_json);
        $test_name = '... and of used formulas and results';
        $t->assert_key_exists($test_name, json_fields::FORMULAS, $none_json);
        $t->assert_key_exists($test_name . ' results', json_fields::RESULTS, $none_json);
        $msg->reset();

        // negative: a result that has not been asked for the used numbers sends no list at all,
        // so that the page shows no column instead of a wrong "nothing used"
        $test_name = 'a result without the used lists sends no used values';
        $plain_json = json_decode($t_res->result_main_max()->api_json(
            [api_types::TEST_MODE, api_types::INCL_RELATED, api_types::INCL_USED], $msg), true);
        $t->assert_key_not_exists($test_name, json_fields::VALUES, $plain_json);
        $msg->reset();

        // a row of a result table carries either the text group key or the phrase id columns
        // of a prime or main table, and a union of both kinds shows an empty key for the latter,
        // so the mapper must build the same group from both (see sandbox_value::set_grp_by_row)
        $test_name = 'a row with the group key sets the group of the result';
        $res = $t_res->result();
        $grp = $t_grp->group_16();
        $phr_id_flds = $res->id_fields_main(1, result_id::MAIN_PHRASES_ALL);
        // without the phrase names, because they are read from the database and only the group id is checked
        $t->assert_true($test_name, $res->set_grp_by_row(
            [result_fields::FLD_ID => $grp->id()], $msg, result_fields::FLD_ID, $phr_id_flds, false));
        $t->assert($test_name . ' id', $res->grp()->id(), $grp->id());
        // negative: a range that ends before it starts names no id column
        $test_name = 'an empty range of phrase positions has no id field';
        $t->assert($test_name, $res->id_fields_main(2, 1), []);
        $test_name = 'a row with the phrase id columns sets the same group as the key would';
        $grp = $t_grp->group_prime_3();
        $db_row = [result_fields::FLD_ID => ''];
        foreach ($grp->phrase_list()->ids() as $pos => $phr_id) {
            $db_row[$phr_id_flds[$pos]] = $phr_id;
        }
        $t->assert_false($test_name, $res->set_grp_by_row($db_row, $msg, result_fields::FLD_ID, $phr_id_flds));
        $t->assert($test_name . ' id', $res->grp()->id(), $grp->id());
        // negative: a row without the key and without a phrase id gives an empty group
        $test_name = 'a row without the key and without phrase ids gives an empty group';
        $res->set_grp_by_row([result_fields::FLD_ID => ''], $msg, result_fields::FLD_ID, $phr_id_flds);
        $t->assert_true($test_name, $res->grp()->phrase_list()->is_empty());
        $msg->reset();


        $t->subheader($ts . 'display');

        // test phrase based default formatter
        // ... for big values
        $wrd_const = $t_wrd->word_math();
        $phr_lst = new phrase_list($t->usr1);
        $phr_lst->add($wrd_const->phrase());
        $res->grp()->set_phrase_list($phr_lst);
        $res->set_number(results::TV_INT);
        $t->assert('result->val_formatted test big numbers', $res->val_formatted($msg), "123'456");

        // ... for small values 12.35 instead of 12.34 due to rounding
        $res->set_number(results::TV_FLOAT);
        $t->assert('result->val_formatted test small numbers', $res->val_formatted($msg), "12.35");

        // ... for percent values
        $res = $t_res->result_pct();
        $t->assert('result->val_formatted test percent formatting', $res->val_formatted($msg), '1.23 %');


        $t->subheader($ts . 'im- and export');
        $t->assert_ex_and_import($t_res->result(), $t->usr_system);
        $t->assert_ex_and_import($t_res->result_main_filled(), $t->usr_system);
        $json_file = 'unit/result/result_import_part.json';
        $t->assert_json_file(new result($t->usr1), $json_file);

        // the formula that has created the result is exported by its name
        $test_name = 'export the formula name';
        $res = $t_res->result_main_max();
        $exp = $res->export_json($msg, [], false);
        $t->assert($test_name, $exp[json_fields::FORMULA_NAME], formula_names::SCALE_TO_SEC);
        $msg->reset();

        // negative: a result without a formula exports an empty formula name
        $test_name = 'export no formula name without formula';
        $res = $t_res->result_simple();
        $exp = $res->export_json($msg, [], false);
        $t->assert($test_name, $exp[json_fields::FORMULA_NAME], '');
        $msg->reset();

        // the context is exported by the phrase names as the import reads them
        $test_name = 'export the context of the result';
        $res = $t_res->result_main_max();
        $exp = $res->export_json($msg, [], false);
        $t->assert($test_name, $exp[json_fields::CONTEXT] ?? [], [word_names::CONST_NAME]);
        $msg->reset();

        // negative: a result without a source group exports no context
        $test_name = 'export no context without source group';
        $res = $t_res->result_simple();
        $exp = $res->export_json($msg, [], false);
        $t->assert_false($test_name, key_exists(json_fields::CONTEXT, $exp));
        $msg->reset();


        // the result page shows the formula with the numbers that the calculation has used, so the
        // right side of the formula is split at each element group symbol into texts and figures
        $t->subheader($ts . 'expression parts');
        $test_name = 'the formula is split into the figure and the operator text';
        $res = $t_res->result_main_max();
        $fig = $t_fig->figure_value($msg);
        $grp_parts = [formula_names::SCALE_TO_SEC_MINUTE_SYMBOL => [word_names::MINUTE, $fig]];
        $parts = $res->expression_parts(formula_names::SCALE_TO_SEC_EXP_REF_R, $grp_parts);
        $t->assert($test_name, count($parts), 2);
        $test_name = '... starting with the figure of the element group';
        $t->assert($test_name, $parts[0][1]->id(), $fig->id());
        $test_name = '... followed by the operator text';
        $t->assert($test_name, $parts[1][0], formula_names::SCALE_TO_SEC_EXP_REF_R_REST);
        $test_name = '... which has no figure';
        $t->assert_true($test_name, $parts[1][1] === null);
        // negative: a text without the symbol of a group stays one text without a figure
        $test_name = 'a formula without the group symbol stays one text';
        $parts = $res->expression_parts(formula_names::SCALE_TO_SEC_EXP_REF_R_REST, $grp_parts);
        $t->assert($test_name, $parts, [[formula_names::SCALE_TO_SEC_EXP_REF_R_REST, null]]);
        $test_name = 'an empty formula has no part';
        $t->assert($test_name, $res->expression_parts('', $grp_parts), []);
        $test_name = 'the result page api message contains the formula with the numbers';
        $res = $t_res->result_page_related();
        $api_json = $res->api_json_array([api_types::INCL_RELATED, api_types::TEST_MODE], $msg);
        $t->assert_key_exists($test_name, json_fields::EXPRESSION_PARTS, $api_json);
        $test_name = '... with the figure as a value';
        $t->assert($test_name, $api_json[json_fields::EXPRESSION_PARTS][0][json_fields::OBJECT_CLASS],
            json_fields::CLASS_VALUE);
        $test_name = '... and the operator as a text';
        $t->assert($test_name, $api_json[json_fields::EXPRESSION_PARTS][1][json_fields::TEXT],
            formula_names::SCALE_TO_SEC_EXP_REF_R_REST);
        $test_name = '... and the formula with the terms to link its latex';
        $frm_json = $api_json[json_fields::FORMULA];
        $t->assert_key_exists($test_name, json_fields::LATEX_TERMS, $frm_json);
        // negative: a formula without known terms sends no term list
        $test_name = 'a result formula without latex terms sends no term list';
        $api_json = $t_res->result_main_max()->api_json_array([api_types::INCL_RELATED, api_types::TEST_MODE], $msg);
        $frm_json = $api_json[json_fields::FORMULA];
        $t->assert_key_not_exists($test_name, json_fields::LATEX_TERMS, $frm_json);
        // negative: only the page asks for the formula with the numbers
        $test_name = 'a result api message without the page flag has no formula with numbers';
        $api_json = $res->api_json_array([api_types::TEST_MODE], $msg);
        $t->assert_key_not_exists($test_name, json_fields::EXPRESSION_PARTS, $api_json);
        // negative: a number that the requester may not read is shown by its phrase names (idor)
        $test_name = 'a figure that the user may not read is sent as the group name';
        $res->expression_parts = $res->expression_parts(formula_names::SCALE_TO_SEC_EXP_REF_R,
            [formula_names::SCALE_TO_SEC_MINUTE_SYMBOL => [word_names::MINUTE, $t_fig->figure_value_not_public($msg)]]);
        $api_json = $res->api_json_array([api_types::INCL_RELATED, api_types::TEST_MODE], $msg, $t->usr2);
        $t->assert($test_name, $api_json[json_fields::EXPRESSION_PARTS][0], [json_fields::TEXT => word_names::MINUTE]);
        $msg->reset();

        // the used lists are slow to build, so a page asks for them only if its view shows them
        $t->subheader($ts . 'used lists');
        $test_name = 'the api reads the used lists flag from the url';
        $t->assert_true($test_name, api_type_list::from_url_array([url_var::INCL_USED => url_var::TRUE])->incl_used());
        $test_name = '... and without it the flag is not set';
        $t->assert_false($test_name, api_type_list::from_url_array([])->incl_used());
        $test_name = 'a page with the used lists flag gets the values used';
        $res = $t_res->result_page_related();
        $typ_lst = [api_types::INCL_RELATED, api_types::INCL_USED, api_types::TEST_MODE];
        $vars = $res->api_json_array($typ_lst, $msg);
        $t->assert_key_exists($test_name, json_fields::VALUES, $vars);
        // negative: the default page shows no used list, so it does not wait for them
        $test_name = 'a page without the used lists flag gets no values used';
        $typ_lst = [api_types::INCL_RELATED, api_types::TEST_MODE];
        $vars = $res->api_json_array($typ_lst, $msg);
        $t->assert_key_not_exists($test_name, json_fields::VALUES, $vars);
        $msg->reset();


        $t->subheader($ts . 'html frontend');

        $res = $t_res->result_simple_1();
        $t->assert_api_to_ui($res, new result_ui());

        // the result default page shows the calculated number with its phrase group, a link
        // to the formula that calculated it and the time of the last calculation
        global $ui_sys;
        $form = new system_form();
        $res_page = $t_res->result_page_ui();
        $test_name = 'the result page shows the number behind the linked result phrases';
        $t->assert_text_contains($test_name, $form->show_result_value($res_page), ' = ');
        // negative: a result that has not been calculated yet shows no lonely equal sign
        $test_name = 'a result without a number shows nothing';
        $t->assert($test_name, $form->show_result_value(new result_ui()), '');
        $test_name = 'the result page links the formula that calculated the result';
        $t->assert_text_contains($test_name, $form->show_result_formula($res_page), formula_names::SCALE_TO_SEC);
        $test_name = 'the result page shows the time of the last calculation';
        $t->assert_text_contains($test_name, $form->show_last_update($res_page),
            date_format(new DateTime(test_const::DUMMY_DATETIME), $ui_sys->cfg->date_time_format()));
        // in a table a calculated number links to the result page and not to the value page,
        // so that the reader gets to the formula that has calculated it
        $test_name = 'the number of a result links to the result page';
        $t->assert_text_contains($test_name, $res_page->value_edit($msg_ui),
            url_var::MASK . '=' . views::RESULT_ID);
        $test_name = '... and not to the value page';
        $t->assert_text_not_contains($test_name, $res_page->value_edit($msg_ui),
            url_var::MASK . '=' . views::VALUE_DEFAULT_ID);

        // the formula page lists its results, so a result must know which formula has
        // calculated it, and a phrase page its results, so a result must know its phrases
        $test_name = 'a result knows the formula that has calculated it';
        $frm_ui = new formula_ui($t_frm->formula()->api_json());
        $t->assert_true($test_name, $res_page->calculated_by_formula($frm_ui));
        $test_name = '... and not another formula';
        $t->assert_false($test_name, $res_page->calculated_by_formula($t_frm->formula_joule_ui()));
        $test_name = 'a result knows a phrase of its group';
        $t->assert_true($test_name, $res_page->has_phrase($res_page->grp->phr_lst()->lst()[0], $msg_ui));
        $test_name = '... and not a phrase outside its group';
        $t->assert_false($test_name, $res_page->has_phrase($t_wrd->zh_ui()->phrase(), $msg_ui));
        $test_name = 'the result list keeps the results of the given formula';
        $res_lst_ui = new result_list_ui();
        $res_lst_ui->add_result($res_page);
        $t->assert($test_name, $res_lst_ui->filter($msg_ui, $frm_ui)->count(), 1);
        $test_name = '... and drops the results of another formula';
        $t->assert($test_name, $res_lst_ui->filter($msg_ui, $t_frm->formula_joule_ui())->count(), 0);
        $msg_ui->reset();

        // a result that is not yet calculated shows the labels of the empty fields
        $res_plain = new result_ui($t_res->result_incomplete()->api_json([api_types::TEST_MODE]));
        $test_name = 'a result without a formula shows only the formula label';
        $t->assert($test_name, $form->show_result_formula($res_plain),
            $t->labeled(msg_id::FORM_SELECT_FORMULA, ''));
        // the last update is written by the system, so it shows no lonely label
        $test_name = 'a never calculated result shows no last update line';
        $t->assert($test_name, $form->show_last_update($res_plain), '');

    }

    /**
     * check the SQL statements creation to get the results by the phrase group
     *
     * @param test_cleanup $t the testing object with the error counter
     * @param sql_db $db_con does not need to be connected to a real database
     * @param result $res the user sandbox object e.g. a result
     * @return void true if all tests are fine
     */
    private function assert_sql_by_group(test_cleanup $t, sql_db $db_con, result $res): void
    {
        // prepare
        $grp = $res->grp();

        // check the Postgres query syntax
        $db_con->db_type = sql_db::POSTGRES;
        $qp = $res->load_sql_by_grp($db_con->sql_creator(), $grp);
        $result = $t->assert_qp($qp, $db_con->db_type);

        // ... and check the MySQL query syntax
        if ($result) {
            $db_con->db_type = sql_db::MYSQL;
            $qp = $res->load_sql_by_grp($db_con->sql_creator(), $grp);
            $t->assert_qp($qp, $db_con->db_type);
        }
    }

    /**
     * check the SQL statements creation to get the results
     * by the formula and phrase group
     *
     * @param test_cleanup $t the testing object with the error counter
     * @param sql_db $db_con does not need to be connected to a real database
     * @param result $res the user sandbox object e.g. a result
     * @return void true if all tests are fine
     */
    private function assert_sql_by_formula_and_group(test_cleanup $t, sql_db $db_con, result $res): void
    {
        // prepare
        $frm = new formula($t->usr1);
        $frm->id = 2;
        $grp = new group($t->usr1);
        $grp->set_id(3);

        // check the Postgres query syntax
        $db_con->db_type = sql_db::POSTGRES;
        $qp = $res->load_sql_by_frm_grp($db_con->sql_creator(), $frm, $grp);
        $result = $t->assert_qp($qp, $db_con->db_type);

        // ... and check the MySQL query syntax
        if ($result) {
            $db_con->db_type = sql_db::MYSQL;
            $qp = $res->load_sql_by_frm_grp($db_con->sql_creator(), $frm, $grp);
            $t->assert_qp($qp, $db_con->db_type);
        }
    }

    /**
     * check the SQL statements creation to get the results
     * by the formula and phrase group
     *
     * @param test_cleanup $t the testing object with the error counter
     * @param sql_db $db_con does not need to be connected to a real database
     * @param result $res the user sandbox object e.g. a result
     * @return void true if all tests are fine
     */
    private function assert_sql_by_formula_and_group_list(test_cleanup $t, sql_db $db_con, result $res): void
    {
        // prepare
        $frm = new formula($t->usr1);
        $frm->id = 2;
        $grp1 = new group($t->usr1);
        $grp1->set_id(3);
        $grp2 = new group($t->usr1);
        $grp2->set_id(4);
        $lst = new group_list($t->usr1);
        $lst->add($grp1);
        $lst->add($grp2);

        // check the Postgres query syntax
        $db_con->db_type = sql_db::POSTGRES;
        $qp = $res->load_sql_by_frm_grp_lst($db_con->sql_creator(), $frm, $lst);
        $result = $t->assert_qp($qp, $db_con->db_type);

        // ... and check the MySQL query syntax
        if ($result) {
            $db_con->db_type = sql_db::MYSQL;
            $qp = $res->load_sql_by_frm_grp_lst($db_con->sql_creator(), $frm, $lst);
            $t->assert_qp($qp, $db_con->db_type);
        }
    }

    /**
     * check the insert of a result that its source group has moved to a bigger table; the
     * fixture has the extension "_moved", because the insert may share its name with the insert of
     * a result of that table, which is checked by assert_sql_insert and must not be registered twice
     *
     * @param test_cleanup $t the testing object with the error counter
     * @param sql_creator $sc the sql creator that does not need a real database
     * @param result $res the result with a source group that moves it to a bigger table
     */
    private function assert_sql_insert_moved(test_cleanup $t, sql_creator $sc, result $res): void
    {
        $msg = new user_message($t->usr1);
        $sc->reset(sql_db::POSTGRES);
        $result = $t->assert_qp($res->sql_insert($sc, $msg), $sc->db_type, '', self::SQL_EXT_MOVED);
        if ($result) {
            $sc->reset(sql_db::MYSQL);
            $t->assert_qp($res->sql_insert($sc, $msg), $sc->db_type, '', self::SQL_EXT_MOVED);
        }
    }

    /**
     * check the update of the outdated mark of the standard result and of the rows of all users
     *
     * @param test_cleanup $t the testing object with the error counter
     * @param sql_creator $sc the sql creator that does not need a real database
     * @param result $res the result whose table type is checked
     */
    private function assert_sql_mark_of_all(test_cleanup $t, sql_creator $sc, result $res): void
    {
        foreach ([false, true] as $usr_rows) {
            foreach ([sql_db::POSTGRES, sql_db::MYSQL] as $db_type) {
                $sc->reset($db_type);
                $t->assert_qp($res->sql_mark_of_all($sc, true, $usr_rows), $db_type);
            }
        }
    }

    /**
     * similar to $t->assert_sql_all but calling load_by_group_id_sql instead of load_sql
     *
     * @param test_cleanup $t the forwarded testing object
     * @param sql_db $db_con does not need to be connected to a real database
     * @param result $res the user sandbox object e.g. a result
     */
    private function assert_sql_load_std_by_group_id(
        test_cleanup $t,
        sql_db $db_con,
        result $res): void
    {
        $grp = new group($t->usr1);
        $grp->set_id(7);

        // check the Postgres query syntax
        $db_con->db_type = sql_db::POSTGRES;
        $qp = $res->load_sql_std_by_grp($db_con->sql_creator(), $grp);
        $result = $t->assert_qp($qp, $db_con->db_type);

        // ... and check the MySQL query syntax
        if ($result) {
            $db_con->db_type = sql_db::MYSQL;
            $qp = $res->load_sql_std_by_grp($db_con->sql_creator(), $grp);
            $t->assert_qp($qp, $db_con->db_type);
        }
    }

}