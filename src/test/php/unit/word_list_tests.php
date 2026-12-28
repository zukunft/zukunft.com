<?php

/*

  test/unit/word_list.php - TESTing of the WORD LIST functions
  -----------------------
  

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
use Zukunft\ZukunftCom\test\php\const\paths as test_paths;

include_once paths::DB . 'sql_par_list.php';
include_once paths::MODEL_WORD . 'word_list.php';
include_once html_paths::WORD . 'word_list.php';
include_once paths::SHARED_TYPES . 'phrase_types.php';
include_once paths::SHARED_TYPES . 'verbs.php';
include_once paths::SHARED_CONST . 'users.php';
include_once paths::SHARED_CONST . 'words.php';
include_once paths::SHARED_ENUM . 'languages.php';
include_once test_paths::CONST . 'word_names.php';
include_once test_paths::CONST . 'files.php';
include_once test_paths::CREATE . 'test_users.php';

use Zukunft\ZukunftCom\main\php\cfg\db\sql;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par_list;
use Zukunft\ZukunftCom\main\php\shared\const\fields\word_fields;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\cfg\word\word_list;
use Zukunft\ZukunftCom\main\php\web\word\word_list as word_list_ui;
use Zukunft\ZukunftCom\main\php\shared\enum\foaf_direction;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types as phrase_type_shared;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\test\php\const\word_names;
use Zukunft\ZukunftCom\test\php\create\test_users;
use Zukunft\ZukunftCom\test\php\create\test_words;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;
use Zukunft\ZukunftCom\test\php\const\files as test_files;

class word_list_tests
{
    function run(test_cleanup $t): void
    {

        global $sys;
        global $sys;

        // init
        $db_con = new sql_db();
        $sc = new sql_creator();
        $t_wrd = new test_words($t);
        $t_usr = new test_users();
        $msg = new user_message();
        $t->name = 'word_list->';
        $t->resource_path = 'db/word/';

        // start the test section (ts)
        $ts = 'unit word list ';
        $t->header($ts);

        $t->subheader($ts . 'database query creation');

        // load only the names
        $wrd_lst = new word_list($t->usr1);
        $t->assert_sql_names($sc, $wrd_lst, new word($t->usr1));
        $t->assert_sql_names($sc, $wrd_lst, new word($t->usr1), word_names::MATH);

        // load by word ids
        $test_name = 'load words by ids';
        $wrd_lst = new word_list($t->usr1);
        $t->assert_sql_by_ids($test_name, $sc, $wrd_lst, array(3, 2, 4));

        // load by word names
        $wrd_lst = new word_list($t->usr1);
        $wrd_names = array(word_names::MATH, word_names::TEST_ADD);
        $this->assert_sql_by_names($t, $db_con, $wrd_lst, $wrd_names);

        // the same loads with the texts in the language of the request
        $sc_lan = new sql_creator();
        $sc_lan->set_language(languages::TRANSLATE_ID);
        $test_name = 'load words by ids in a language';
        $wrd_lst = new word_list($t->usr1);
        $t->assert_sql_by_ids($test_name, $sc_lan, $wrd_lst, array(3, 2, 4));
        $wrd_lst = new word_list($t->usr1);
        $t->assert_sql_by_names($sc_lan, $wrd_lst, $wrd_names);
        // the names in the language first like a word by name (docs/llm/dev-log/2026-12-09_language_L4d.md)
        $test_name = 'the names of a list in a language are searched in the language';
        $lan_match = sql_creator::LAN_USR_TBL . '.' . word_fields::FLD_NAME . ' ' . sql::ANY;
        $sc_lan->reset(sql_db::POSTGRES);
        $qp = $wrd_lst->load_sql_by_names($sc_lan, $wrd_names);
        $t->assert_text_contains($test_name, $qp->sql, $lan_match);
        $test_name = '... then in the standard translation';
        $own_match = sql_creator::LAN_OWN_TBL . '.' . word_fields::FLD_NAME . ' ' . sql::ANY;
        $t->assert_text_contains($test_name, $qp->sql, $own_match);
        // each name selects the word with a translation of this name and only if there is none the word with this
        // name in the default language (docs/llm/dev-log/2026-12-09_language_L4d.md, follow-up)
        $test_name = '... and per name in the default language if no word has a translation with this name';
        $default_name = sql::COALESCE . '(' . sql_db::USR_TBL . '.' . word_fields::FLD_NAME . ', '
            . sql_db::STD_TBL . '.' . word_fields::FLD_NAME . ')';
        $chk_match = sql_creator::LAN_CHK_USR_TBL . '.' . word_fields::FLD_NAME . ' = ' . $default_name;
        $t->assert_text_contains($test_name, $qp->sql, $chk_match);
        $test_name = '... which is a check of each row';
        $t->assert_text_contains($test_name, $qp->sql, sql::AND . ' ' . sql::NOT_EXISTS . ' (');
        // negative: the default language searches the standard name as before, e.g. for the import
        $test_name = 'the names of a list in the default language are searched in the standard row only';
        $usr_match = sql_db::USR_TBL . '.' . word_fields::FLD_NAME . ' ' . sql::ANY;
        $sc_def = new sql_creator();
        $sc_def->reset(sql_db::POSTGRES);
        $qp = $wrd_lst->load_sql_by_names($sc_def, $wrd_names);
        $t->assert_text_not_contains($test_name, $qp->sql, $usr_match);
        $test_name = '... without a check of the translations';
        $t->assert_text_not_contains($test_name, $qp->sql, sql::NOT_EXISTS);

        // load by type
        $wrd_lst = new word_list($t->usr1);
        $type_id = 1;
        $this->assert_sql_by_type_id($t, $db_con, $wrd_lst, $type_id);

        // load by pattern
        $wrd_lst = new word_list($t->usr1);
        $name_pattern = 'M';
        $this->assert_sql_by_pattern($t, $db_con, $wrd_lst, $name_pattern);

        // the parent words
        $wrd_lst = new word_list($t->usr1);
        $wrd = new word($t->usr1);
        $wrd->id = 6;
        $wrd_lst->add($wrd);
        $vrb = null;
        $direction = foaf_direction::UP;
        $this->assert_sql_by_linked_words($t, $db_con, $wrd_lst, $vrb, $direction);

        // the parent words filtered by verb
        $wrd_lst = new word_list($t->usr1);
        $wrd = new word($t->usr1);
        $wrd->id = 7;
        $wrd_lst->add($wrd);
        $vrb = $sys->verb(verbs::IS);
        $this->assert_sql_by_linked_words($t, $db_con, $wrd_lst, $vrb, $direction);

        // the child words
        $wrd_lst = new word_list($t->usr1);
        $wrd = new word($t->usr1);
        $wrd->id = 8;
        $wrd_lst->add($wrd);
        $vrb = null;
        $direction = foaf_direction::DOWN;
        $this->assert_sql_by_linked_words($t, $db_con, $wrd_lst, $vrb, $direction);

        // the child words filtered by verb
        $wrd_lst = new word_list($t->usr1);
        $wrd = new word($t->usr1);
        $wrd->id = 9;
        $wrd_lst->add($wrd);
        $vrb = $sys->verb(verbs::IS);
        $this->assert_sql_by_linked_words($t, $db_con, $wrd_lst, $vrb, $direction);

        $t->subheader($ts . 'modify and filter word lists');

        // create words for unit testing
        // TODO Prio 2 used create dummy functions
        $wrd1 = new word($t->usr1);
        $wrd1->id = 1;
        $wrd1->set_name('word1');
        $wrd2 = new word($t->usr1);
        $wrd2->id = 2;
        $wrd2->set_name('word2');
        $wrd3 = new word($t->usr1);
        $wrd3->id = 3;
        $wrd3->set_name('word3');
        $wrd_time = new word($t->usr1);
        $wrd_time->id = 4;
        $wrd_time->set_name('time_word');
        $wrd_time->type_id = $sys->typ_lst->phr_typ->id(phrase_type_shared::TIME);
        $wrd_time2 = new word($t->usr1);
        $wrd_time2->id = 5;
        $wrd_time2->set_name('time_word2');
        $wrd_time2->type_id = $sys->typ_lst->phr_typ->id(phrase_type_shared::TIME);
        $wrd_scale = new word($t->usr1);
        $wrd_scale->id = 6;
        $wrd_scale->set_name('scale_word');
        $wrd_scale->type_id = $sys->typ_lst->phr_typ->id(phrase_type_shared::SCALING);
        $wrd_percent = new word($t->usr1);
        $wrd_percent->id = 7;
        $wrd_percent->set_name('percent_word');
        $wrd_percent->type_id = $sys->typ_lst->phr_typ->id(phrase_type_shared::PERCENT);
        $wrd_measure = new word($t->usr1);
        $wrd_measure->id = 8;
        $wrd_measure->set_name('measure_word');
        $wrd_measure->type_id = $sys->typ_lst->phr_typ->id(phrase_type_shared::MEASURE);

        // merge two lists
        $wrd_lst = new word_list($t->usr1);
        $wrd_lst->add($wrd1);
        $wrd_lst->add($wrd3);
        $wrd_lst2 = new word_list($t->usr1);
        $wrd_lst2->add($wrd2);
        $wrd_lst2->add($wrd3);
        $wrd_lst->merge($wrd_lst2);
        $t->assert($t->name . '->merge and check by ids', $wrd_lst->ids(), array(1, 2, 3));

        // diff of two lists
        $wrd_lst->remove($wrd_lst2);
        $t->assert($t->name . '->diff and check by ids', $wrd_lst->ids(), array(1));

        // diff by ids
        $wrd_lst->merge($wrd_lst2);
        $wrd_lst->diff_by_ids(array(2), $msg);
        $t->assert($t->name . '->diff by id and check by ids', $wrd_lst->ids(), array(1, 3));

        // with time
        $wrd_lst_time = new word_list($t->usr1);
        $wrd_lst_time->add($wrd1);
        $wrd_lst_time->add($wrd3);
        $wrd_lst_time->add($wrd_time);
        $t->assert($t->name . '->with time by ids', $wrd_lst_time->ids(), array(1, 3, 4));

        // ex time
        $wrd_lst_time->ex_time($msg);
        $t->assert($t->name . '->ex_time by ids', $wrd_lst_time->ids(), array(1, 3));

        // with scale
        $wrd_lst_scale = new word_list($t->usr1);
        $wrd_lst_scale->add($wrd2);
        $wrd_lst_scale->add($wrd_scale);
        $wrd_lst_scale->add($wrd3);
        $t->assert($t->name . '->with scale', $wrd_lst_scale->name(), '"word2","scale_word","word3"');

        // ex scale
        $wrd_lst_scale->ex_scaling();
        $t->assert($t->name . '->ex_time', $wrd_lst_scale->name(), '"word2","word3"');

        // with percent
        $wrd_lst_percent = new word_list($t->usr1);
        $wrd_lst_percent->add($wrd1);
        $wrd_lst_percent->add($wrd2);
        $wrd_lst_percent->add($wrd_percent);
        $t->assert($t->name . '->with percent', $wrd_lst_percent->name(), '"word1","word2","percent_word"');

        // ex percent
        $wrd_lst_percent->ex_percent();
        $t->assert($t->name . '->ex_percent', $wrd_lst_percent->name(), '"word1","word2"');

        // unsorted
        $wrd_lst = new word_list($t->usr1);
        $wrd_lst->add($wrd3);
        $wrd_lst->add($wrd1);
        $wrd_lst->add($wrd2);
        $t->assert($t->name . '->unsorted', $wrd_lst->name(), '"word3","word1","word2"');

        // sorted
        $wrd_lst->wlsort($msg);
        $t->assert($t->name . '->sorted', $wrd_lst->name(), '"word1","word2","word3"');

        // unfiltered
        $wrd_lst = new word_list($t->usr1);
        $wrd_lst->add($wrd3);
        $wrd_lst->add($wrd1);
        $wrd_lst->add($wrd2);
        $wrd_lst->add($wrd_time);
        $t->assert($t->name . '->unsorted', $wrd_lst->name(), '"word3","word1","word2","time_word"');

        // filtered
        $wrd_lst_filter = new word_list($t->usr1);
        $wrd_lst_filter->add($wrd3);
        $wrd_lst_filter->add($wrd2);
        $wrd_lst_filter->add($wrd_percent);
        $wrd_lst_filtered = $wrd_lst->filter($wrd_lst_filter);
        $t->assert($t->name . '->sorted', $wrd_lst_filtered->name(), '"word3","word2"');

        // filter by name
        $test_name = 'filtered word list by name does not contain ' . word_names::E_SYMBOL . ' any more';
        $wrd_lst = $t_wrd->word_list();
        $filtered = $wrd_lst->filter_by_name([word_names::E_SYMBOL]);
        $t->assert_contains_not($test_name, $filtered->names(), word_names::E_SYMBOL);
        $test_name = 'filtered word list by name still contains ' . word_names::PI_SYMBOL;
        $t->assert_contains($test_name, $filtered->names(), word_names::PI_SYMBOL);
        // negative: a name that is not in the list removes no word
        $test_name = 'filter by a name not in the list keeps all words';
        $filtered_none = $wrd_lst->filter_by_name([word_names::PI]);
        $t->assert($test_name, $filtered_none->names(), $wrd_lst->names());

        // time list
        $wrd_lst = new word_list($t->usr1);
        $wrd_lst->add($wrd_time);
        $wrd_lst->add($wrd2);
        $wrd_lst->add($wrd_time2);
        $wrd_lst_time = $wrd_lst->time_lst($msg);
        $t->assert($t->name . '->time list', $wrd_lst_time->name(), '"time_word","time_word2"');

        // scaling list
        $wrd_lst = new word_list($t->usr1);
        $wrd_lst->add($wrd_time);
        $wrd_lst->add($wrd_measure);
        $wrd_lst->add($wrd_scale);
        $wrd_lst_measure = $wrd_lst->measure_lst();
        $t->assert($t->name . '->measure list', $wrd_lst_measure->name(), '"measure_word"');

        // measure list
        $wrd_lst = new word_list($t->usr1);
        $wrd_lst->add($wrd_scale);
        $wrd_lst_scaling = $wrd_lst->scaling_lst();
        $t->assert($t->name . '->scaling list', $wrd_lst_scaling->name(), '"scale_word"');

        // percent list
        $wrd_lst = new word_list($t->usr1);
        $wrd_lst->add($wrd_scale);
        $wrd_lst_percent = $wrd_lst->percent_lst();
        $t->assert($t->name . '->percent list', $wrd_lst_percent->name(), '""');

        // JSON export list
        $lib = new library();
        $wrd_lst = new word_list($t->usr1);
        $wrd_lst->add($wrd_time);
        $wrd_lst->add($wrd_measure);
        $wrd_lst->add($wrd_scale);
        // without the database load, so that the unit test reads the translations only from memory
        $json = $wrd_lst->export_json($msg, [], false);
        $json_expected = json_decode(file_get_contents(test_files::WORD_LIST));
        $result = $lib->json_is_similar($json, $json_expected);
        // TODO Prio 2 remove, for faster debugging only
        $json_expected_txt = json_encode($json_expected);
        $json_actual_txt = json_encode($json);
        $t->assert('JSON export word list', $result, true);


        $t->subheader($ts . 'add to the list');

        // the key of a list entry is the id of the object if it has one
        $test_name = 'a word with a db id is added';
        $wrd_lst = new word_list($t->usr1);
        $added = $wrd_lst->add_obj($t_wrd->word(), false, $msg);
        $t->assert_true($test_name, $added);

        $test_name = 'the same word again is reported as double';
        $added = $wrd_lst->add_obj($t_wrd->word(), false, $msg);
        $t->assert_false($test_name, $added);

        $test_name = 'the double entry message names the word';
        $t->assert_text_contains($test_name, $msg->text(), word_names::MATH);
        $msg->reset();

        // an import adds the words before they have an id, so there the name is the key
        $test_name = 'a word without a db id is added';
        $added = $wrd_lst->add_obj($t_wrd->by_name(word_names::PI), false, $msg);
        $t->assert_true($test_name, $added);

        $test_name = 'a second word without a db id is added';
        $added = $wrd_lst->add_obj($t_wrd->by_name(word_names::E_SYMBOL), false, $msg);
        $t->assert_true($test_name, $added);

        $test_name = 'the same word without a db id is reported as double';
        $added = $wrd_lst->add_obj($t_wrd->by_name(word_names::PI), false, $msg);
        $t->assert_false($test_name, $added);
        $msg->reset();

        // an object with neither an id nor a name has no key, so it cannot be a list entry
        $test_name = 'a word without a name is reported';
        $added = $wrd_lst->add_obj($t_wrd->word_incomplete(), false, $msg);
        $t->assert_false($test_name, $added);
        $msg->reset();

        // the named list add accepts a word with a db id
        $test_name = 'add a word with a db id';
        $wrd_lst = new word_list($t->usr1);
        $added = $wrd_lst->add($t_wrd->word(), false, $msg);
        $t->assert_true($test_name, $added);
        $msg->reset();
        // negative: the same word is not added twice, so add reports that nothing has been added
        $test_name = '... but not a second time';
        $added = $wrd_lst->add($t_wrd->word(), false, $msg);
        $t->assert_false($test_name, $added);
        $msg->reset();

        // negative: the named list add refuses a word without id and name
        $test_name = 'add refuses a word without a key';
        $wrd_lst = new word_list($t->usr1);
        $added = $wrd_lst->add($t_wrd->word_incomplete(), false, $msg);
        $t->assert_false($test_name, $added);
        $msg->reset();

        // a load creates its own object of the same user, so the user of an entry is compared by the database id
        $test_name = 'a word of the list user as another object has the same user';
        $wrd_lst = new word_list($t->usr1);
        $wrd = $t_wrd->word();
        $wrd->set_user(test_users::user_sys_test());
        $same = $wrd_lst->same_user($wrd);
        $t->assert_true($test_name, $same);

        $test_name = '... but a word of another user not';
        $wrd->set_user($t->usr2);
        $same = $wrd_lst->same_user($wrd);
        $t->assert_false($test_name, $same);

        $test_name = '... and two users without a database id are not the same';
        $wrd_lst = new word_list($t_usr->user_ip());
        $wrd->set_user($t_usr->user_ip());
        $same = $wrd_lst->same_user($wrd);
        $t->assert_false($test_name, $same);

        $test_name = 'add reports no other user for the list user as another object';
        $wrd_lst = new word_list($t->usr1);
        $wrd->set_user(test_users::user_sys_test());
        $wrd_lst->add_obj($wrd, false, $msg);
        $t->assert_msg($test_name, $msg);
        $msg->reset();

        $test_name = '... but reports a word of another user';
        $wrd_lst = new word_list($t->usr1);
        $wrd->set_user($t->usr2);
        $wrd_lst->add_obj($wrd, false, $msg);
        $t->assert_msg_false($test_name, $msg, users::SYSTEM_TEST_PARTNER_NAME);
        $msg->reset();

        $t->subheader($ts . 'update of the database');
        $test_name = 'an update due to another field keeps the description that the import does not name';
        $wrd_db = $t_wrd->word();
        $wrd_db->description = word_names::MATH_COM;
        $db_lst = new word_list($t->usr1);
        $db_lst->add($wrd_db);
        $wrd_imp = $t_wrd->word();
        $wrd_imp->description = null;
        $imp_lst = new word_list($t->usr1);
        $imp_lst->add($wrd_imp);
        $imp_lst->sql_update($sc, $db_lst, $msg);
        $t->assert($test_name, $wrd_imp->description, word_names::MATH_COM);
        // negative: a description that the import names is still the update
        $test_name = '... but the description of the import replaces the description of the database';
        $wrd_new = $t_wrd->word();
        $wrd_new->description = word_names::TEST_RENAMED;
        $new_lst = new word_list($t->usr1);
        $new_lst->add($wrd_new);
        $new_lst->sql_update($sc, $db_lst, $msg);
        $t->assert($test_name, $wrd_new->description, word_names::TEST_RENAMED);

        // e.g. a new pod updated the first object of a new sql function twice and logged the change twice, because the
        // update executed the statement that creates the function before the calls of all words
        $test_name = 'each changed word of an update is written once by its call in the order of the list';
        $db_lst = new word_list($t->usr1);
        $db_lst->add($t_wrd->word_cf());
        $db_lst->add($t_wrd->word_diameter());
        // the same changed field, so that both words use the same sql function
        $upd_lst = new word_list($t->usr1);
        $wrd_cf = $t_wrd->word_cf();
        $wrd_cf->description = word_names::TEST_RENAMED;
        $upd_lst->add($wrd_cf);
        $wrd_dia = $t_wrd->word_diameter();
        $wrd_dia->description = word_names::TEST_RENAMED;
        $upd_lst->add($wrd_dia);
        $upd_names = [word_names::CIRCUMFERENCE, word_names::DIAMETER];
        $sc->reset(sql_db::POSTGRES);
        $upd_calls = $upd_lst->sql_update_call_with_par($sc, $db_lst, $t->usr1);
        $t->assert($test_name, $this->obj_names($upd_calls), $upd_names);
        // so the update needs no separate create step, unlike the insert, whose call only calls its function
        // (view_list_tests "... and the Calculator only calls its function")
        $test_name = '... and the call of the first word creates the missing sql function';
        $upd_sql = $upd_calls->lst[0]->sql;
        $t->assert_text_contains($test_name, $upd_sql, sql::CREATE);
        // negative: e.g. a word that another import file only repeats
        $test_name = '... but a word without a change gets no call';
        $upd_lst = new word_list($t->usr1);
        $upd_lst->add($wrd_cf);
        $upd_lst->add($t_wrd->word_diameter());
        $upd_calls = $upd_lst->sql_update_call_with_par($sc, $db_lst, $t->usr1);
        $t->assert($test_name, $this->obj_names($upd_calls), [word_names::CIRCUMFERENCE]);

        $t->subheader($ts . 'im- and export');
        $json_file = 'unit/word/word_list.json';
        $t->assert_json_file(new word_list($t->usr1), $json_file);

        // the list exports one entry per word that has a configuration
        $test_name = 'export includes the configured word';
        $wrd_lst = $t_wrd->word_list();
        $exp = $wrd_lst->export_json($msg, [], false);
        $first = $exp[0];
        $t->assert($test_name, $first[json_fields::NAME], word_names::MATH);
        $msg->reset();

        // negative: a word without any configuration is left out of the export
        $test_name = 'export leaves out a word without configuration';
        $wrd_lst = $t_wrd->word_list_without_cfg();
        $exp = $wrd_lst->export_json($msg, [], false);
        $t->assert($test_name, $exp, []);
        $msg->reset();


        $t->subheader($ts . 'html frontend');

        $wrd_lst = $t_wrd->word_list();
        $t->assert_api_to_ui($wrd_lst, new word_list_ui());

    }

    /**
     * @param sql_par_list $lst the statements e.g. of an update in the order of the list
     * @return array the object name of each statement, also twice for an object written twice, which object_names hides
     */
    private function obj_names(sql_par_list $lst): array
    {
        $result = [];
        foreach ($lst->lst as $qp) {
            $result[] = $qp->obj_name;
        }
        return $result;
    }

    /**
     * similar to assert_sql_by_ids, but for word names
     *
     * @param test_cleanup $t the test environment
     * @param sql_db $db_con the test database connection
     * @param word_list $lst the empty word list object
     * @param array $words filled with a list of word names to be used for the query creation
     * @return void
     */
    private function assert_sql_by_names(test_cleanup $t, sql_db $db_con, word_list $lst, array $words): void
    {
        // check the Postgres query syntax
        $db_con->db_type = sql_db::POSTGRES;
        $qp = $lst->load_sql_by_names($db_con->sql_creator(), $words);
        $t->assert_qp($qp, $db_con->db_type);

        // check the MySQL query syntax
        $db_con->db_type = sql_db::MYSQL;
        $qp = $lst->load_sql_by_names($db_con->sql_creator(), $words);
        $t->assert_qp($qp, $db_con->db_type);
    }

    /**
     * similar to assert_sql_by_ids, but for a type
     *
     * @param test_cleanup $t the test environment
     * @param sql_db $db_con the test database connection
     * @param word_list $lst the empty word list object
     * @param int $type_id the phrase group id that should be used for selecting the words
     * @return void
     */
    private function assert_sql_by_type_id(test_cleanup $t, sql_db $db_con, word_list $lst, int $type_id): void
    {
        // check the Postgres query syntax
        $db_con->db_type = sql_db::POSTGRES;
        $qp = $lst->load_sql_by_type($db_con->sql_creator(), $type_id);
        $t->assert_qp($qp, $db_con->db_type);

        // check the MySQL query syntax
        $db_con->db_type = sql_db::MYSQL;
        $qp = $lst->load_sql_by_type($db_con->sql_creator(), $type_id);
        $t->assert_qp($qp, $db_con->db_type);
    }

    /**
     * similar to assert_sql_by_ids, but for a type
     *
     * @param test_cleanup $t the test environment
     * @param sql_db $db_con the test database connection
     * @param word_list $lst the empty word list object
     * @param string $pattern the text pattern to select the words
     * @return void
     */
    private function assert_sql_by_pattern(test_cleanup $t, sql_db $db_con, word_list $lst, string $pattern): void
    {
        // check the Postgres query syntax
        $db_con->db_type = sql_db::POSTGRES;
        $qp = $lst->load_sql_like($db_con->sql_creator(), $pattern);
        $t->assert_qp($qp, $db_con->db_type);

        // check the MySQL query syntax
        $db_con->db_type = sql_db::MYSQL;
        $qp = $lst->load_sql_like($db_con->sql_creator(), $pattern);
        $t->assert_qp($qp, $db_con->db_type);
    }

    /**
     * similar to assert_sql_by_ids, but for a linked words
     *
     * @param test_cleanup $t the test environment
     * @param sql_db $db_con the test database connection
     * @param word_list $lst the empty word list object
     * @param verb|null $vrb to select only words linked with this verb
     * @param foaf_direction $direction to define the link direction
     * @return void
     */
    private function assert_sql_by_linked_words(
        test_cleanup $t, sql_db $db_con, word_list $lst, ?verb $vrb, foaf_direction $direction): void
    {
        // check the Postgres query syntax
        $db_con->db_type = sql_db::POSTGRES;
        $qp = $lst->load_sql_linked_words($db_con->sql_creator(), $vrb, $direction);
        $t->assert_qp($qp, $db_con->db_type);

        // check the MySQL query syntax
        $db_con->db_type = sql_db::MYSQL;
        $qp = $lst->load_sql_linked_words($db_con->sql_creator(), $vrb, $direction);
        $t->assert_qp($qp, $db_con->db_type);
    }

}