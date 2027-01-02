<?php

/*

    test/unit/value_list.php - unit testing of the VALUE LIST functions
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

include_once html_paths::VALUE . 'value_list.php';
include_once paths::MODEL_VALUE . 'value_list.php';
include_once paths::SHARED . 'group_id_url.php';

use Zukunft\ZukunftCom\main\php\cfg\db\sql;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type;
use Zukunft\ZukunftCom\main\php\cfg\group\group_id;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\cfg\value\value_list;
use Zukunft\ZukunftCom\main\php\web\value\value_list as value_list_ui;
use Zukunft\ZukunftCom\main\php\shared\const\groups;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\const\values;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\enum\value_types;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\group_id_url;
use Zukunft\ZukunftCom\main\php\shared\const\impacts;
use Zukunft\ZukunftCom\test\php\const\word_names;
use Zukunft\ZukunftCom\test\php\create\test_groups;
use Zukunft\ZukunftCom\test\php\create\test_phrases;
use Zukunft\ZukunftCom\test\php\create\test_sources;
use Zukunft\ZukunftCom\test\php\create\test_users;
use Zukunft\ZukunftCom\test\php\create\test_values;
use Zukunft\ZukunftCom\test\php\create\test_words;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;

class value_list_tests
{
    // the names of the selects of one table of the union of a value list by phrases
    const string TV_SQL_BIG_BY_PHR = 'value_list_big_by_phr';
    const string TV_SQL_BY_PHR = 'value_list_by_phr';
    // the value tables that are selected by a pattern of the group id: values_standard, values and values_big
    const int TV_GROUP_TABLES = 3;

    public test_cleanup $test;
    public value_list $lst;
    public sql_db $db_con;

    function run(test_cleanup $t): void
    {


        // init
        $msg = new user_message();
        $db_con = new sql_db();
        $sc = new sql_creator();
        $t_val = new test_values($t);
        $t_phr = new test_phrases($t);
        $t_wrd = new test_words($t);
        $t_src = new test_sources($t);
        $t->name = 'value_list->';
        $t->resource_path = 'db/value/';

        // start the test section (ts)
        $ts = 'unit value list ';
        $t->header($ts);

        $t->subheader($ts . 'info value list');
        $test_name = 'test the grp_ids function';
        $val_ids = $t_val->value_list($msg)->grp_ids()->dsp_id();
        $t->assert($test_name, $val_ids, 'π (unit symbol) / Zurich city inhabitants (2019)');
        // negative: an empty list has no group
        $test_name = 'an empty value list has no group';
        $t->assert($test_name, new value_list($t->usr1)->grp_ids()->count(), 0);
        // the import sets the description and the given name on the group of a value, so the
        // group that set_grp_ids builds from the phrases must keep them for the save
        $test_name = 'setting the group ids keeps the description of the group';
        $desc_lst = new value_list($t->usr1);
        $desc_lst->add($t_val->value_with_description());
        $desc_lst->set_grp_ids($msg);
        $desc_txt = $desc_lst->lst()[0]->get_description() ?? '';
        $t->assert($test_name, $desc_txt, groups::TN_READ_COM);
        $test_name = '... and the given name of the group';
        $name_given = $desc_lst->lst()[0]->grp()->name_given();
        $t->assert($test_name, $name_given, groups::TN_READ);
        // else the block save of an import would drop the translations, which the save of a single value writes
        $test_name = '... and the translations of the group';
        $trl_lst = new value_list($t->usr1);
        $trl_lst->add($t_val->value_translated());
        $trl_lst->set_grp_ids($msg);
        $trl = $trl_lst->lst()[0]->grp()->trl_lst?->get(languages::TRANSLATE_ID);
        $t->assert($test_name, $trl?->description, groups::TN_READ_COM . ' ' . languages::TRANSLATE);
        // negative: a value without a description and name gets none from the new group
        $test_name = '... but adds no description to a group without one';
        $plain_lst = new value_list($t->usr1);
        $plain_lst->add($t_val->value_pi());
        $plain_lst->set_grp_ids($msg);
        $plain_desc = $plain_lst->lst()[0]->get_description() ?? '';
        $t->assert($test_name, $plain_desc, '');
        $test_name = '... and no translations';
        $t->assert_null($test_name, $plain_lst->lst()[0]->grp()->trl_lst);

        $t->subheader($ts . 'modify value list');
        $time_val_lst = $t_val->value_list($msg)->filter_by_time($msg, $t_phr->phrase_list());

        // a value with a group is added
        $test_name = 'add a value';
        $val_lst = new value_list($t->usr1);
        $added = $val_lst->add($t_val->value_pi());
        $t->assert_true($test_name, $added);

        // negative: a missing value is not added
        $test_name = 'add no value for null';
        $val_lst = new value_list($t->usr1);
        $added = $val_lst->add(null);
        $t->assert_false($test_name, $added);

        // one recalc job for all values of an import of a user (value_list::save)
        $t->subheader($ts . 'import recalc job');
        $t_usr = new test_users($t);
        $test_name = 'the import of a normal user needs a recalc job';
        $imp_lst = new value_list($t_usr->user_sys_normal());
        $val_pi = $t_val->value_pi();
        $imp_lst->add($val_pi);
        $t->assert_true($test_name, $imp_lst->is_import_recalc_needed());
        $test_name = '... for the group id of each saved value';
        $t->assert($test_name, $imp_lst->recalc_ids(), [$val_pi->id()]);
        // negative: the setup of the system user brings the results with its files
        $test_name = '... but not the import of the system user';
        $sys_lst = new value_list($t_usr->system_user());
        $sys_lst->add($t_val->value_pi());
        $t->assert_false($test_name, $sys_lst->is_import_recalc_needed());
        // negative: a value without a number is not saved, so it needs no recalc
        $test_name = '... and not an import of only a value without a number';
        $null_lst = new value_list($t_usr->user_sys_normal());
        $val_null = $t_val->value_pi();
        $val_null->set_value(null);
        $null_lst->add($val_null);
        $t->assert_false($test_name, $null_lst->is_import_recalc_needed());

        $t->subheader($ts . 'sort value list');
        // the factory adds the low impact value first and the high impact value second
        $test_name = 'sort by impact descending puts the high impact value first';
        $impact_lst = $t_val->value_list_zh_impact();
        $impact_lst->sort();
        $t->assert($test_name, $impact_lst->lst()[0]->impact(), impacts::HIGH);
        $test_name = 'sort by impact descending keeps the low impact value last';
        $t->assert($test_name, $impact_lst->lst()[1]->impact(), impacts::LOW);

        // two values of the same (zero) impact are sorted by the numeric value descending
        $num_lst = new value_list($t->usr1);
        $num_lst->add($t_val->value_for_phrases([$t_wrd->word_zh()->phrase()], 2));
        $num_lst->add($t_val->value_for_phrases([$t_wrd->word_city()->phrase()], 8));
        $num_lst->sort();
        $test_name = 'sort by number descending puts the higher value first when the impact is equal';
        $t->assert($test_name, $num_lst->lst()[0]->number(), 8);
        $test_name = 'sort by number descending puts the lower value last when the impact is equal';
        $t->assert($test_name, $num_lst->lst()[1]->number(), 2);

        // two values with the same impact and number are sorted by the group name, not by the
        // volatile group id (packed from the seed-assigned word ids), so the order is stable across
        // test database rebuilds; "city" is added first but "Zurich" must sort ahead of it by name
        $tie_lst = new value_list($t->usr1);
        $tie_lst->add($t_val->value_for_phrases([$t_wrd->word_city()->phrase()], 5));
        $tie_lst->add($t_val->value_for_phrases([$t_wrd->word_zh()->phrase()], 5));
        $tie_lst->sort();
        $test_name = 'sort breaks an impact and number tie by the group name';
        $t->assert($test_name, $tie_lst->lst()[0]->name(), word_names::ZH);
        $test_name = 'the tie break keeps the later group name last';
        $t->assert($test_name, $tie_lst->lst()[1]->name(), word_names::CITY);

        $test_name = 'sort of an empty value list keeps it empty';
        $empty_lst = new value_list($t->usr1);
        $empty_lst->sort();
        $t->assert($test_name, $empty_lst->count(), 0);

        $t->subheader($ts . 'numbers');
        $test_name = 'the numbers of a value list are in the order of the list';
        $t->assert($test_name, implode(',', $num_lst->numbers()), '8,2');
        $test_name = '... and an empty value list has no number';
        $t->assert($test_name, $empty_lst->numbers(), []);

        $t->subheader($ts . 'keep most relevant');
        // the factory adds the low impact value first and the high impact value second
        $keep_lst = $t_val->value_list_zh_impact();
        $keep_lst->keep_most_relevant(1);
        $test_name = 'keep most relevant cuts the list to the requested size';
        $t->assert($test_name, $keep_lst->count(), 1);
        $test_name = 'keep most relevant keeps the value with the highest impact';
        $t->assert($test_name, $keep_lst->lst()[0]->impact(), impacts::HIGH);

        $test_name = 'a max above the list size keeps every value';
        $all_lst = $t_val->value_list_zh_impact();
        $all_lst->keep_most_relevant(10);
        $t->assert($test_name, $all_lst->count(), 2);
        $test_name = 'a max of zero means no limit and keeps every value';
        $no_max_lst = $t_val->value_list_zh_impact();
        $no_max_lst->keep_most_relevant(0);
        $t->assert($test_name, $no_max_lst->count(), 2);
        $test_name = 'keep most relevant of an empty value list keeps it empty';
        $empty_keep_lst = new value_list($t->usr1);
        $empty_keep_lst->keep_most_relevant(5);
        $t->assert($test_name, $empty_keep_lst->count(), 0);

        $t->subheader($ts . 'remove');
        // the list is keyed by the value id, so remove must resolve the id to the position in the
        // list (see value_list::remove), else the value stays e.g. in its own related values
        $test_name = 'removing a value of the list drops it';
        $math_lst = $t_val->value_list_math();
        $t->assert($test_name, $math_lst->remove($t_val->value_pi()), true);
        $test_name = '... so only the other math constant is left';
        $t->assert($test_name, $math_lst->count(), 1);
        $test_name = 'removing a value that is not in the list reports false and keeps the list';
        $t->assert($test_name, $math_lst->remove($t_val->value_pi()), false);
        $t->assert($test_name . ' size', $math_lst->count(), 1);

        $t->subheader($ts . 'api value list');
        $test_name = 'test the api_json';
        $api_json = $t_val->value_list($msg)->api_json();
        $val_lst_ui = new value_list_ui($api_json);
        $t->assert_json_string($test_name, $val_lst_ui->api_json(), $api_json);
        $test_name = 'the api mapper adds every value of the api json';
        $val_lst = new value_list($t->usr1);
        $val_lst->api_mapper($t_val->value_list($msg)->api_json_array([], $msg), $msg);
        $t->assert($test_name, $val_lst->count(), $t_val->value_list($msg)->count());
        $msg->reset();
        $test_name = 'the api mapper refuses a value with a text as the number';
        $val_lst = new value_list($t->usr1);
        $api_json = [[json_fields::ID => values::PI_SYMBOL_ID, json_fields::NUMBER => values::TEXT]];
        $t->assert_false($test_name, $val_lst->api_mapper($api_json, $msg));
        $msg->reset();

        $t->subheader($ts . 'sql creation value list');
        $test_names = 'sql to load a list of value by ... ';
        $val_lst = new value_list($t->usr1);
        $test_name = $test_names . 'a related to a phrase e.g. all value related to the city of Zurich';
        $phr = $t_phr->phrase_zh_city();
        $this->assert_sql_by_phr($test_name, $t, $db_con, $val_lst, $phr);
        $test_name = $test_names . 'a related to a phrase e.g. all value related to the city of Zurich but only text values';
        $phr = $t_phr->phrase_zh_city();
        $this->assert_sql_by_phr($test_name, $t, $db_con, $val_lst, $phr, value_types::TEXT);
        $test_name = $test_names . 'a related to a phrase whose id matches the user id '
            . 'still binds all three query parameters';
        $this->assert_sql_by_phr_same_id($test_name, $t, $db_con);
        // the source of a value is user-specific, so the union has one source parameter for the
        // user tables and one for the standard tables (see value_list::load_sql_by_source)
        $test_name = $test_names . 'the source that they name e.g. all values of the SI brochure';
        $src = $t_src->source();
        $sc->reset(sql_db::POSTGRES);
        $t->assert_qp($val_lst->load_sql_by_source($sc, $src), sql_db::POSTGRES);
        $sc->reset(sql_db::MYSQL);
        $t->assert_qp($val_lst->load_sql_by_source($sc, $src), sql_db::MYSQL);
        $test_name = $test_names . 'the source that they name, but only the text values';
        $sc->reset(sql_db::POSTGRES);
        $t->assert_qp($val_lst->load_sql_by_source($sc, $src, 0, 0, value_types::TEXT), sql_db::POSTGRES);
        $sc->reset(sql_db::MYSQL);
        $t->assert_qp($val_lst->load_sql_by_source($sc, $src, 0, 0, value_types::TEXT), sql_db::MYSQL);
        $test_name = $test_names . 'a list of ids';
        $val_ids = $t_val->value_list($msg)->id_lst();
        $t->assert_sql_by_ids($test_name, $sc, $val_lst, $val_ids);
        $test_name = 'a list of ids including text values';
        $t->assert_sql_by_ids($test_name, $sc, $val_lst, $val_ids, value_types::TEXT);
        $test_name = 'a list of ids including time values';
        $t->assert_sql_by_ids($test_name, $sc, $val_lst, $val_ids, value_types::TIME);
        $test_name = 'a list of ids including geo values';
        $t->assert_sql_by_ids($test_name, $sc, $val_lst, $val_ids, value_types::GEO);
        $test_name = $test_names . 'a list of groups';
        $grp_lst = $t_phr->phrase_list_small();
        $this->assert_sql_by_grp_lst($test_name, $t, $db_con, $val_lst, $grp_lst);
        $test_name = 'load values related to all phrases of a list '
            . 'e.g. the inhabitants of canton Zurich over time';
        $t->assert_sql_by_phr_lst($test_name, $val_lst, $t_phr->canton_zh_phrase_list());
        $test_name = 'load values related to all phrases of a two phrase list '
            . 'e.g. the inhabitants of Switzerland over time';
        $t->assert_sql_by_phr_lst($test_name, $val_lst, $t_phr->ch_inhabitant_phrase_list());
        $test_name = 'load values related to any phrase of a list '
            . 'e.g. the match const pi and e';
        // temp line until the function usage is checked correctly by the ide
        $sql = $t_val->value_list($msg)->load_sql_by_phr_lst($sc, $t_phr->phrase_list_math_const());
        $t->assert_sql_by_phr_lst($test_name, $val_lst, $t_phr->phrase_list_math_const(), true);
        $test_name = 'load values related to any phrase of a longer word and triple list '
            . 'e.g. all phrase related to the math number pi';
        $t->assert_sql_by_phr_lst($test_name, $val_lst, $t_phr->phrase_list(), true);
        // the status line of a slow read names the select of one table of the union
        $test_name = 'the select of the big table of a value list by phrases names its table once';
        $qp = $val_lst->load_sql_by_phr_lst_single($sc, value::class, false, [sql_type::BIG], [1], [2], 3);
        $t->assert($test_name, $qp->name, self::TV_SQL_BIG_BY_PHR);
        // negative: the table of the default values has no extension
        $test_name = '... and the select of the default table names no table';
        $qp = $val_lst->load_sql_by_phr_lst_single($sc, value::class, false, [sql_type::MOST], [1], [2], 3);
        $t->assert($test_name, $qp->name, self::TV_SQL_BY_PHR);
        // e.g. the 538 phrases of the NPP page took 9.7 s with one pattern per phrase and 0.1 s with one per table
        $test_name = 'the values of any phrase of a list are selected by one pattern per group table';
        $any_phr_lst = $t_phr->phrase_list();
        // the postgres pattern match, because e.g. the sql by ids above has left the creator in the MySQL dialect
        $sc->reset(sql_db::POSTGRES);
        $qp = $val_lst->load_sql_by_phr_lst($sc, $any_phr_lst, false, true);
        $key_match = 'group_id ' . sql::REGEXP_PG;
        $t->assert($test_name, substr_count($qp->sql, $key_match), self::TV_GROUP_TABLES);
        // negative: a value of all phrases needs the pattern of each phrase
        $test_name = '... but the values of all phrases by one pattern per phrase';
        $qp = $val_lst->load_sql_by_phr_lst($sc, $any_phr_lst);
        $t->assert($test_name, substr_count($qp->sql, $key_match), self::TV_GROUP_TABLES * $any_phr_lst->count());


        $t->subheader($ts . 'im- and export');
        $json_file = 'unit/value/travel_scoring_value_list.json';
        $t->assert_json_file(new value_list($t->usr1), $json_file);

        // a list of more than one value exports each value by its phrase that is not part of the context
        $test_name = 'export the values of a list';
        $val_lst = $t_val->value_list_math();
        $exp = $val_lst->export_json($msg, [], false);
        $exp_values = $exp[json_fields::VALUES];
        $first = $exp_values[0];
        $t->assert($test_name, $first[word_names::PI_SYMBOL], values::PI);
        $msg->reset();

        // negative: a list with only one value exports no values
        $test_name = 'export no values of a single value list';
        $val_lst = $t_val->list_pi();
        $exp = $val_lst->export_json($msg, [], false);
        $t->assert_key_not_exists($test_name, json_fields::VALUES, $exp);
        $msg->reset();


        $t->subheader($ts . 'html frontend');

        $trp_lst = $t_val->value_list($msg);
        $t->assert_api_to_ui($trp_lst, new value_list_ui());

    }

    /**
     * test the SQL statement creation for a value list
     * similar to assert_load_sql but for a phrase list
     *
     * @param test_cleanup $t the forwarded testing object
     * @param sql_db $db_con does not need to be connected to a real database
     * @param object $usr_obj the user sandbox object e.g. a word
     * @param phrase_list $phr_lst the phrase list that should be used for the sql creation
     * @param bool $or if true all values are returned that are linked to any phrase of the list
     */
    private function assert_sql_by_phr_lst(
        test_cleanup $t,
        sql_db       $db_con,
        object       $usr_obj,
        phrase_list  $phr_lst,
        bool         $or = false
    ): void
    {
        // check the Postgres query syntax
        $sc = $db_con->sql_creator();
        $sc->reset(sql_db::POSTGRES);
        $qp = $usr_obj->load_sql_by_phr_lst($sc, $phr_lst, false, $or);
        $result = $t->assert_qp($qp, $sc->db_type);

        // ... and check the MySQL query syntax
        if ($result) {
            $sc->reset(sql_db::MYSQL);
            $qp = $usr_obj->load_sql_by_phr_lst($sc, $phr_lst, false, $or);
            $t->assert_qp($qp, $sc->db_type);
        }
    }

    /**
     * test the SQL statement creation for a value list
     * similar to assert_load_sql but for a group list
     *
     * @param string $test_name the description of the test
     * @param test_cleanup $t the forwarded testing object
     * @param sql_db $db_con does not need to be connected to a real database
     * @param object $usr_obj the user sandbox object e.g. a word
     * @param phrase_list $phr_lst the phrase list that should be used for the sql creation
     */
    private function assert_sql_by_grp_lst(
        string       $test_name,
        test_cleanup $t,
        sql_db       $db_con,
        object       $usr_obj,
        phrase_list  $phr_lst
    ): void
    {
        // check the Postgres query syntax
        $sc = $db_con->sql_creator();
        $sc->reset(sql_db::POSTGRES);
        $qp = $usr_obj->load_sql_by_grp_lst($sc, $phr_lst);
        $result = $t->assert_qp($qp, $sc->db_type, $test_name);

        // ... and check the MySQL query syntax
        if ($result) {
            $sc->reset(sql_db::MYSQL);
            $qp = $usr_obj->load_sql_by_grp_lst($sc, $phr_lst);
            $t->assert_qp($qp, $sc->db_type, $test_name);
        }
    }

    /**
     * test the SQL statement creation for a value list of a phrase whose id is
     * the same as the loading user id
     * SQL statement creation edge case test
     *
     * the prepared statement has three placeholders ($1 phrase, $2 group, $3 user),
     * so all three must keep a bound parameter even when the phrase id and the user
     * id are identical and the union merge deduplicates the parameter values
     *
     * @param string $test_name the description of the test
     * @param test_cleanup $t the forwarded testing object
     * @param sql_db $db_con does not need to be connected to a real database
     * @return void
     */
    private function assert_sql_by_phr_same_id(
        string       $test_name,
        test_cleanup $t,
        sql_db       $db_con
    ): void
    {
        // create a phrase and a loading user that share the same id
        $usr = new user();
        $usr->id = users::SYSTEM_ID;
        $phr = new phrase($usr, word_names::MATH_ID);
        $val_lst = new value_list($usr);

        // check the Postgres query syntax and that all three query parameters survive
        $sc = $db_con->sql_creator();
        $sc->reset(sql_db::POSTGRES);
        $qp = $val_lst->load_sql_by_phr($sc, $phr);
        $grp_id = new group_id();
        $expected = [
            word_names::MATH_ID,
            group_id_url::phrase_pattern($grp_id->int2alpha_num(word_names::MATH_ID)),
            users::SYSTEM_ID
        ];
        $t->assert($test_name, array_values($qp->par), $expected);
        $result = $t->assert_qp($qp, $sc->db_type, $test_name, '_same_id');

        // ... and check the MySQL query syntax
        if ($result) {
            $sc->reset(sql_db::MYSQL);
            $qp = $val_lst->load_sql_by_phr($sc, $phr);
            $t->assert_qp($qp, $sc->db_type, $test_name, '_same_id');
        }
    }

    /**
     * test the SQL statement creation for a value list
     *
     * @param string $test_name the description of the test
     * @param test_cleanup $t the forwarded testing object
     * @param sql_db $db_con does not need to be connected to a real database
     * @param value_list $val_lst the value list object that should ve filled
     * @param phrase $phr filled with an id to be able to load
     * @param value_types|null $val_types if not null load only the types of this list
     * @return void
     */
    private function assert_sql_by_phr(
        string           $test_name,
        test_cleanup     $t,
        sql_db           $db_con,
        value_list       $val_lst,
        phrase           $phr,
        value_types|null $val_types = null
    ): void
    {
        // check the Postgres query syntax
        $sc = $db_con->sql_creator();
        $sc->reset(sql_db::POSTGRES);
        $qp = $val_lst->load_sql_by_phr($sc, $phr, 0, 0, $val_types);
        $result = $t->assert_qp($qp, $sc->db_type, $test_name);

        // ... and check the MySQL query syntax
        if ($result) {
            $sc->reset(sql_db::MYSQL);
            $qp = $val_lst->load_sql_by_phr($sc, $phr, 0, 0, $val_types);
            $t->assert_qp($qp, $sc->db_type, $test_name);
        }
    }

}