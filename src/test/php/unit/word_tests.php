<?php

/*

    test/unit/word_tests.php - word unit tests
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

    Copyright (c) 1995-2024 zukunft.com AG, Zurich
    Heang Lor <heang@zukunft.com>

    http://zukunft.com

*/

namespace Zukunft\ZukunftCom\test\php\unit;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\test\php\const\paths as test_paths;
use Zukunft\ZukunftCom\main\php\web\const\paths as html_paths;

include_once paths::DB . 'sql_db.php';
include_once paths::MODEL_LANGUAGE . 'language.php';
include_once paths::MODEL_LANGUAGE . 'translation.php';
include_once paths::MODEL_LANGUAGE . 'translation_list.php';
include_once paths::MODEL_SANDBOX . 'sandbox.php';
include_once paths::MODEL_SANDBOX . 'sandbox_translation.php';
include_once paths::MODEL_WORD . 'word.php';
include_once paths::MODEL_WORD . 'word_db.php';
include_once paths::MODEL_WORD . 'triple_list.php';
include_once html_paths::WORD . 'word.php';
include_once html_paths::USER . 'user.php';
include_once paths::SHARED_TYPES . 'phrase_types.php';
include_once paths::SHARED_CONST . 'triples.php';
include_once paths::SHARED_CONST . 'users.php';
include_once paths::SHARED_CONST . 'words.php';
include_once paths::SHARED_ENUM . 'languages.php';
include_once test_paths::CONST . 'word_names.php';
include_once test_paths::CREATE . 'test_const.php';
include_once test_paths::CREATE . 'test_users.php';
include_once paths::SHARED_CONST_FIELDS . 'fields.php';

use Zukunft\ZukunftCom\main\php\cfg\component\component_link;
use Zukunft\ZukunftCom\main\php\cfg\db\sql;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type_list;
use Zukunft\ZukunftCom\main\php\cfg\language\language;
use Zukunft\ZukunftCom\main\php\cfg\language\translation;
use Zukunft\ZukunftCom\main\php\cfg\language\translation_list;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_translation;
use Zukunft\ZukunftCom\main\php\cfg\user\user_db;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\word\triple_list;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\web\component\component_exe;
use Zukunft\ZukunftCom\main\php\web\component\execute\system_form;
use Zukunft\ZukunftCom\main\php\web\const\icons;
use Zukunft\ZukunftCom\main\php\web\formula\formula;
use Zukunft\ZukunftCom\main\php\web\helper\data_object as data_object_ui;
use Zukunft\ZukunftCom\main\php\web\html\styles;
use Zukunft\ZukunftCom\main\php\web\types\type_lists;
use Zukunft\ZukunftCom\main\php\web\user\user as user_ui;
use Zukunft\ZukunftCom\main\php\web\user\user_message as user_message_ui;
use Zukunft\ZukunftCom\main\php\web\word\word as word_ui;
use Zukunft\ZukunftCom\main\php\shared\const\refs;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\shared\types\api_type_list;
use Zukunft\ZukunftCom\main\php\shared\types\api_types;
use Zukunft\ZukunftCom\main\php\shared\types\share_types;
use Zukunft\ZukunftCom\main\php\shared\types\protection_types;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types as phrase_type_shared;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\test\php\const\formula_names;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;
use Zukunft\ZukunftCom\test\php\create\test_const;
use Zukunft\ZukunftCom\test\php\create\test_phrases;
use Zukunft\ZukunftCom\test\php\create\test_triples;
use Zukunft\ZukunftCom\test\php\create\test_users;
use Zukunft\ZukunftCom\test\php\create\test_words;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;

class word_tests
{

    function run(test_cleanup $t, type_lists $cfg): void
    {

        global $sys;

        // init
        $sc = new sql_creator();
        $t_wrd = new test_words($t);
        $t_phr = new test_phrases($t);
        $lib = new library();
        $sfm = new system_form();
        $msg_ui = new user_message_ui();
        $t->name = 'word->';
        $t->resource_path = 'db/word/';

        // start the test section (ts)
        $ts = 'unit word ';
        $t->header($ts);

        $t->subheader($ts . 'sql setup');
        $wrd = $t_wrd->word();
        $t->assert_sql_table_create($wrd);
        $t->assert_sql_index_create($wrd);
        $t->assert_sql_foreign_key_create($wrd);

        $t->subheader($ts . 'sql read');
        $wrd = new word($t->usr1);
        $t->assert_sql_by_id($sc, $wrd);
        $t->assert_sql_by_name($sc, $wrd);
        // e.g. the phrase of a system word by its code id in every language
        $t->assert_sql_by_code_id($sc, $wrd);
        $this->assert_sql_formula_name($t, $sc, $wrd);

        // the texts in the language of the request (docs/llm/dev-log/2026-12-07_language_L2a.md)
        $t->subheader($ts . 'sql read in a language');
        $sc_lan = new sql_creator();
        $sc_lan->set_language(languages::TRANSLATE_ID);
        $wrd = new word($t->usr1);
        $t->assert_sql_by_id($sc_lan, $wrd);
        $t->assert_sql_by_name($sc_lan, $wrd);

        $t->subheader($ts . 'sql read default and user changes');
        $wrd = new word($t->usr1);
        $wrd->id = word_names::CONST_ID;
        $t->assert_sql_standard($sc, $wrd);
        $t->assert_sql_not_changed($sc, $wrd);
        $t->assert_sql_user_changes($sc, $wrd);
        $t->assert_sql_changing_users($sc, $wrd);
        // the same two queries for many objects at once, which the user page uses to read the
        // standard values and the other users of all changed objects of one type with one query
        $t->assert_sql_standard_by_ids($sc, $wrd);
        $t->assert_sql_changing_users_by_ids($sc, $wrd);
        $this->assert_sql_view($t, $wrd);
        // a user has one row per language, so the most used view counts the rows of the default language only
        // (docs/llm/dev-log/2026-12-09_language_L4d.md)
        $test_name = 'the most used view of a word counts the user rows of the default language';
        $lan_cond = sql_db::LNK_TBL . '.' . language::FLD_ID . ' = ' . languages::DEFAULT_ID;
        $db_con = new sql_db();
        $db_con->db_type = sql_db::POSTGRES;
        $qp = $wrd->view_sql($db_con);
        $t->assert_text_contains($test_name, $qp->sql, $lan_cond);
        $test_name = '... and selects the word by its id';
        $wrd_zh = $t_wrd->word_zh();
        $par_txt = implode(',', $wrd_zh->view_sql($db_con)->par);
        $t->assert($test_name, $par_txt, (string)$wrd_zh->id());
        // negative: the query is the same for each user, so not by the id of the user
        $test_name = '... and not by the id of the user';
        $wrd_zh_usr2 = $t_wrd->word_zh();
        $wrd_zh_usr2->set_user($t->usr2);
        $par_usr2_txt = implode(',', $wrd_zh_usr2->view_sql($db_con)->par);
        $t->assert($test_name, $par_usr2_txt, $par_txt);
        // negative: the count of a user table without a row per language has no language
        $test_name = '... but the count of the user rows of a component link has no language';
        $db_con = new sql_db();
        $db_con->db_type = sql_db::POSTGRES;
        $db_con->set_class(component_link::class);
        $db_con->set_usr($t->usr1->id());
        $db_con->set_fields([component_link::FLD_ORDER_NBR]);
        $db_con->set_join_usr_count_fields([user_db::FLD_ID], component_link::class, 1);
        $db_con->set_name('component_link_count_test');
        $cnt_sql = $db_con->select_by_set_id();
        $t->assert_text_not_contains($test_name, $cnt_sql, language::FLD_ID);

        $t->subheader($ts . 'sql write insert');
        $wrd = new word($t->usr1);
        $wrd->set_name(word_names::TEST_ADD);
        $t->assert_sql_insert($sc, $wrd, [sql_type::LOG]);
        $wrd = $t_wrd->word();
        $t->assert_sql_insert($sc, $wrd);
        $t->assert_sql_insert($sc, $wrd, [sql_type::USER]);
        $t->assert_sql_insert($sc, $wrd, [sql_type::LOG, sql_type::USER]);
        $wrd_view = $t_wrd->word_view_set();
        $t->assert_sql_insert($sc, $wrd_view, [sql_type::LOG, sql_type::USER]);
        $wrd_no_view = $t_wrd->word_view_not_4_user();
        $t->assert_sql_save_fields($sc, $wrd_no_view, $wrd_view, [sql_type::LOG, sql_type::USER]);
        $wrd_view = $t_wrd->word_excluded();
        $t->assert_sql_insert($sc, $wrd_view, [sql_type::LOG, sql_type::USER]);
        // the insert log test is already tested by the horizontal test so check if an incomplete word object returns a user message
        $wrd = $t_wrd->word_incomplete();
        $t->assert_sql_insert_fail($sc, $wrd, [sql_type::LOG]);

        $t->subheader($ts . 'sql write update');
        $wrd = $t_wrd->word();
        $wrd_renamed = $wrd->cloned(word_names::TEST_RENAMED);
        $t->assert_sql_update($sc, $wrd_renamed, $wrd);
        $t->assert_sql_update($sc, $wrd_renamed, $wrd, [sql_type::USER]);
        $t->assert_sql_update($sc, $wrd_renamed, $wrd, [sql_type::LOG, sql_type::USER]);
        // the changed protection level is part of the update statement
        $wrd_renamed_user_protected = $wrd->cloned(word_names::TEST_RENAMED);
        $wrd_renamed_user_protected->set_protection_by_code_id(protection_types::USER);
        $t->assert_sql_update($sc, $wrd_renamed_user_protected, $wrd, [sql_type::LOG]);

        $test_name = 'no update statement is created if no field has changed';
        $msg = new user_message();
        $wrd_same = clone $wrd;
        $qp = $wrd_same->sql_update($sc, $wrd, $msg);
        $t->assert_true($t->name . $test_name, $qp === null);
        $test_name = '... also for the update statement with logging';
        $qp = $wrd_same->sql_update($sc, $wrd, $msg, new sql_type_list([sql_type::LOG]));
        $t->assert_true($t->name . $test_name, $qp === null);

        $t->subheader($ts . 'sql write update of the user row');
        // the user row has the rename of the user, who now changes also the description
        $wrd_usr_chg = clone $wrd_renamed;
        $wrd_usr_chg->description = word_names::MATH_COM;
        $t->assert_sql_update_user($sc, $wrd_usr_chg, $wrd_renamed);
        $test_name = 'no user row update if the user row has already all overwrites';
        $qp = $wrd_renamed->sql_update_user($sc, $wrd_renamed, $msg);
        $qp_name = $qp?->name;
        $t->assert_null($test_name, $qp_name);

        $t->subheader($ts . 'sql write update failed cases e.g. description update');
        $wrd = $t_wrd->word();
        $wrd->description = word_names::MATH_COM;
        $wrd_updated = $t_wrd->word();
        $wrd_updated->set_user($t->usr_system);
        $wrd_updated->plural = word_names::TEST_RENAMED;
        $wrd_updated->description = word_names::TEST_RENAMED;
        $wrd_updated->type_id = $sys->typ_lst->phr_typ->id(phrase_type_shared::TIME);
        $t->assert_sql_update($sc, $wrd_updated, $wrd, [sql_type::LOG, sql_type::USER]);

        $t->subheader($ts . 'sql write update of all fields changed');
        $wrd_filled = $t_wrd->word_filled();
        $wrd_renamed->id = $wrd->id();
        $t->assert_sql_update($sc, $wrd_renamed, $wrd_filled, [sql_type::LOG]);

        $t->subheader($ts . 'protection');
        $test_name = 'a re-import without protection keeps the database protection';
        $msg = new user_message();
        $wrd_db = $t_wrd->word();
        $wrd_imp = $t_wrd->word();
        $wrd_imp->description = word_names::TEST_RENAMED;
        $wrd_imp->set_protection_id(null);
        $t->assert_false($test_name, in_array(fields::FLD_PROTECT, $wrd_imp->db_fields_changed($wrd_db, $msg)->names()));
        $test_name = 'an explicit lower protection is part of the update fields';
        $wrd_imp->set_protection_by_code_id(protection_types::NO_PROTECT);
        $t->assert_true($test_name, in_array(fields::FLD_PROTECT, $wrd_imp->db_fields_changed($wrd_db, $msg)->names()));
        $test_name = 'a normal user cannot reduce the protection level';
        $msg = new user_message($t->usr_normal);
        $wrd_imp->check_protection_change($wrd_db, $msg);
        $t->assert($test_name, $wrd_imp->protection_id(), $wrd_db->protection_id());
        $test_name = 'the denied reduction is reported to the user';
        $t->assert_text_contains($test_name, $msg->all_message_text(), word_names::MATH);
        $test_name = 'an admin user can reduce the protection level';
        $msg = new user_message($t->usr_admin);
        $wrd_imp = $t_wrd->word();
        $wrd_imp->set_protection_by_code_id(protection_types::NO_PROTECT);
        $wrd_imp->check_protection_change($wrd_db, $msg);
        $t->assert($test_name, $wrd_imp->protection_id(), $sys->typ_lst->ptc_typ->id(protection_types::NO_PROTECT));
        $test_name = 'the admin reduction is not reported';
        $t->assert($test_name, $msg->all_message_text(), '');
        $test_name = 'a normal user cannot raise the protection to no change';
        $msg = new user_message($t->usr_normal);
        $wrd_imp = $t_wrd->word();
        $wrd_imp->set_protection_by_code_id(protection_types::NO_CHANGE);
        $wrd_imp->check_protection_change($wrd_db, $msg);
        $t->assert($test_name, $wrd_imp->protection_id(), $wrd_db->protection_id());
        $test_name = 'the denied raise is reported to the user';
        $t->assert_text_contains($test_name, $msg->all_message_text(), word_names::MATH);
        $test_name = 'a normal user keeping the admin protection unchanged is not reported';
        $msg = new user_message($t->usr_normal);
        $wrd_imp = $t_wrd->word();
        $wrd_imp->check_protection_change($wrd_db, $msg);
        $t->assert($test_name, $msg->all_message_text(), '');
        $test_name = 'a normal user cannot set the admin protection on a new object';
        $msg = new user_message($t->usr_normal);
        $wrd_new = $t_wrd->word();
        $wrd_new->check_protection_change(null, $msg);
        $t->assert($test_name, $wrd_new->protection_id(), $sys->typ_lst->ptc_typ->id(protection_types::USER));
        $test_name = 'the denied protection of the new object is reported to the user';
        $t->assert_text_contains($test_name, $msg->all_message_text(), word_names::MATH);
        $test_name = 'an admin user can set the admin protection on a new object';
        $msg = new user_message($t->usr_admin);
        $wrd_new = $t_wrd->word();
        $wrd_new->check_protection_change(null, $msg);
        $t->assert($test_name, $wrd_new->protection_id(), $sys->typ_lst->ptc_typ->id(protection_types::ADMIN));
        $test_name = 'the admin protection of the new object is not reported';
        $t->assert($test_name, $msg->all_message_text(), '');

        $t->subheader($ts . 'read access (share)');
        // a non-public named object must not be disclosed to another user by id (idor);
        // see sandbox::is_readable_by, enforced at the api/word (and sibling) read endpoints
        $private_id = $sys->typ_lst->shr_typ->id(share_types::PRIVATE);
        $wrd_priv = $t_wrd->word();
        $wrd_priv->set_owner_id($t->usr1->id);
        $wrd_priv->set_share_id($private_id);
        $test_name = 'the owner may read their own private word';
        $t->assert_true($test_name, $wrd_priv->is_readable_by($t->usr1));
        $test_name = 'another user may not read a private word';
        $t->assert_false($test_name, $wrd_priv->is_readable_by($t->usr2));
        $test_name = 'an admin may read another user private word';
        $t->assert_true($test_name, $wrd_priv->is_readable_by($t->usr_admin));
        $wrd_pub = $t_wrd->word();
        $wrd_pub->set_owner_id($t->usr1->id);
        $test_name = 'a public word is readable by another user';
        $t->assert_true($test_name, $wrd_pub->is_readable_by($t->usr2));

        $t->subheader($ts . 'sql write delete');
        $t->assert_sql_delete($sc, $wrd, [sql_type::USER]);
        // is covered already by the horizontal tests, also without log, because an object with translations is always
        // deleted with log (sandbox::sql_delete), so a second test object would write another version of the fixture
        //$t->assert_sql_delete($sc, $wrd, [sql_type::LOG]);
        $t->assert_sql_delete($sc, $wrd, [sql_type::LOG, sql_type::USER]);
        $t->assert_sql_delete($sc, $wrd, [sql_type::EXCLUDE]);
        $t->assert_sql_delete($sc, $wrd, [sql_type::USER, sql_type::EXCLUDE]);
        $this->delete_quoted_name_tests($t, $t_wrd->word());
        // the exclusion of a word that is still used, which keeps the word for the other users
        $t->assert_sql_exclude($sc, $wrd);

        // a translation is the user row of its language with the language in the change log
        // an own sql creator, because a write sets the language of the creator to the one of the object
        $t->subheader($ts . 'sql write of a translation');
        $sc_trl = new sql_creator();
        $msg_trl = new user_message($t->usr1);
        $wrd = $t_wrd->word();
        $wrd_renamed = $wrd->cloned(word_names::TEST_RENAMED);
        $trl = new translation(languages::TRANSLATE_ID);
        $trl->name = $wrd->name() . ' ' . languages::TRANSLATE;
        $wrd_de = $wrd->translation_object($trl);
        $t->assert_sql_insert($sc_trl, $wrd_de, [sql_type::LOG, sql_type::USER]);
        $trl_chg = clone $trl;
        $trl_chg->plural = $trl->name . languages::DEFAULT_PLURAL_SUFFIX;
        $wrd_de_chg = $wrd->translation_object($trl_chg);
        $t->assert_sql_update($sc_trl, $wrd_de_chg, $wrd_de, [sql_type::LOG, sql_type::USER]);
        $t->assert_sql_delete($sc_trl, $wrd_de, [sql_type::LOG, sql_type::USER]);
        $t->assert_sql_translation_moved($wrd, $trl);
        // negative: a translation that the user saves is logged with the user of the row
        $test_name = 'the save of an own translation has no separate requesting user';
        $sc_trl->reset(sql_db::POSTGRES);
        $qp = $wrd_de->sql_insert($sc_trl, $msg_trl, new sql_type_list([sql_type::LOG, sql_type::USER]));
        $t->assert_text_not_contains($test_name, $qp->sql, sql::FLD_LOG_REQ_USER);
        $test_name = 'the translations of all users of a word are loaded together';
        $sc_trl->reset(sql_db::POSTGRES);
        $t->assert_qp($wrd->load_sql_translations($sc_trl), $sc_trl->db_type, $test_name);
        $sc_trl->reset(sql_db::MYSQL);
        $t->assert_qp($wrd->load_sql_translations($sc_trl), $sc_trl->db_type, $test_name);
        $this->translation_block_read_tests($t, $wrd, $trl);
        // negative: the update of the user row of the default language does not change a translation
        $test_name = 'the user row update of the default language selects the default language';
        $sc_trl->reset(sql_db::POSTGRES);
        $qp = $wrd_renamed->sql_update($sc_trl, $wrd, $msg_trl, new sql_type_list([sql_type::USER]));
        $sql = $qp?->sql ?? '';
        $t->assert_text_contains($test_name, $sql, language::FLD_ID . ' = ' . languages::DEFAULT_ID);
        $test_name = '... and the one of a translation its language as parameter';
        $qp = $wrd_de_chg->sql_update($sc_trl, $wrd_de, $msg_trl, new sql_type_list([sql_type::USER]));
        $sql = $qp?->sql ?? '';
        $t->assert_text_contains($test_name, $sql, language::FLD_ID . ' = $');
        $msg_trl->reset();
        // a word that is not in the database is used by no data, so the check needs no database;
        // the words that data uses are checked in word_write_tests
        $test_name = 'a word without id is used by no data';
        $wrd_new = $t_wrd->word_filled_add();
        $is_used = $wrd_new->used_by_data($msg);
        $t->assert_false($test_name, $is_used);

        $t->subheader($ts . 'base object handling');
        $wrd = $t_wrd->word_filled();
        $t->assert_reset($wrd);

        // the name of a word that the user has not excluded is shown
        $test_name = 'name_dsp shows the name';
        $wrd = $t_wrd->word();
        $name = $wrd->name_dsp();
        $t->assert($test_name, $name, word_names::MATH);

        // negative: an excluded word shows no name
        $test_name = 'name_dsp of an excluded word is empty';
        $wrd = $t_wrd->word_excluded();
        $name = $wrd->name_dsp();
        $t->assert($test_name, $name, '');

        $t->subheader($ts . 'type check');
        $test_name = 'a word with the scaling type is a scaling word';
        $t->assert_true($test_name, $t_wrd->word_mio()->is_scaling());
        $test_name = 'a word with the hidden scaling type is a scaling word';
        $t->assert_true($test_name, $t_wrd->word_one()->is_scaling());
        $test_name = 'a word without a type is not a scaling word';
        $t->assert_false($test_name, $t_wrd->word_mio_unscaled()->is_scaling());
        $test_name = 'the phrase of a scaling word is a scaling phrase';
        $t->assert_true($test_name, $t_wrd->word_mio()->phrase()->is_scaling());
        $test_name = 'the phrase of a word without a type is not a scaling phrase';
        $t->assert_false($test_name, $t_wrd->word_mio_unscaled()->phrase()->is_scaling());

        $t->subheader($ts . 'api');
        $wrd = $t_wrd->word();
        $t->assert_api_json($wrd);
        $wrd = $t_wrd->word_filled();
        $wrd->set_user($t->usr_dev); // use the dev user to check the mapping including the code id
        $t->assert_api_json($wrd);
        $wrd->include();
        $t->assert_api($wrd, 'word_full');
        $wrd = $t_wrd->word();
        $t->assert_api($wrd, 'word_body');

        $t->subheader($ts . 'api mapper');
        $msg = new user_message($t->usr1);

        // the plural is the own field of the word mapper, so the api json of the filled word sets it
        $test_name = 'the api mapper sets the plural of the word';
        $wrd_map = new word($t->usr1);
        $wrd_map->api_mapper($t_wrd->word_filled()->api_json_array([api_types::TEST_MODE], $msg), $msg);
        $t->assert($test_name, $wrd_map->plural, word_names::MATH_PLURAL);
        $msg->reset();

        // an empty plural of the api json is not a plural, so it leaves the plural unset
        $test_name = 'the api mapper ignores an empty plural';
        $wrd_map = new word($t->usr1);
        $wrd_map->api_mapper([json_fields::ID => word_names::MATH_ID, json_fields::PLURAL => ''], $msg);
        $t->assert_null($test_name, $wrd_map->plural);
        $msg->reset();

        // an api message with only the id is completed from the request cache before the mapping
        $test_name = 'an api message with only the id gets the name of the cached word';
        $dto_ui = new data_object_ui();
        $dto_ui->wrd_lst->add($t_wrd->zh_ui(), $msg_ui);
        $wrd_ui = new word_ui();
        $wrd_json = $dto_ui->api_json_with_cache($wrd_ui, [json_fields::ID => word_names::ZH_ID], $msg_ui);
        $wrd_ui->api_mapper($wrd_json, $msg_ui);
        $wrd_ui_name = $wrd_ui->name();
        $t->assert($test_name, $wrd_ui_name, word_names::ZH);
        $msg_ui->reset();
        // the newer fields of the api message win over the cached ones
        $test_name = '... but a name of the api message wins over the cached name';
        $wrd_json = $dto_ui->api_json_with_cache($wrd_ui, [json_fields::ID => word_names::ZH_ID, json_fields::NAME => word_names::MATH], $msg_ui);
        $wrd_json_name = $wrd_json[json_fields::NAME];
        $t->assert($test_name, $wrd_json_name, word_names::MATH);
        $msg_ui->reset();
        // negative: a word that the cache does not hold keeps the api message as it is
        $test_name = '... and a word that is not cached keeps the api message';
        $no_cac_json = [json_fields::ID => word_names::MATH_ID];
        $wrd_json = $dto_ui->api_json_with_cache($wrd_ui, $no_cac_json, $msg_ui);
        $t->assert($test_name, $wrd_json, $no_cac_json);
        $msg_ui->reset();

        $t->subheader($ts . 'api json array');

        // the plural is an own field of the word
        $test_name = 'the plural of the word is sent';
        $wrd = $t_wrd->word_filled();
        $vars = $wrd->api_json_array([api_types::TEST_MODE], $msg);
        $t->assert($test_name, $vars[json_fields::PLURAL], word_names::MATH_PLURAL);
        $msg->reset();

        // negative: a request of the phrase names sends only the id and the name
        $test_name = 'the phrase names request sends no plural';
        $wrd = $t_wrd->word_filled();
        $vars = $wrd->api_json_array([api_types::TEST_MODE, api_types::PHRASE_NAMES], $msg);
        $t->assert_key_not_exists($test_name, json_fields::PLURAL, $vars);
        $msg->reset();

        // the default view is sent so that the edit form can preselect it
        $test_name = 'the view of the word is sent';
        $wrd = $t_wrd->word_view_set();
        $vars = $wrd->api_json_array([], $msg);
        $t->assert($test_name, $vars[json_fields::VIEW], views::HISTORIC_ID);
        $msg->reset();

        // negative: a word without a default view sends no view
        $test_name = 'a word without view sends no view';
        $wrd = $t_wrd->word();
        $vars = $wrd->api_json_array([], $msg);
        $t->assert_key_not_exists($test_name, json_fields::VIEW, $vars);
        $msg->reset();

        // an excluded word is sent with its id and the excluded flag if requested
        $test_name = 'an excluded word is sent with the excluded flag';
        $wrd = $t_wrd->word_excluded();
        $vars = $wrd->api_json_array([api_types::WITH_EXCLUDED_ID], $msg);
        $t->assert_true($test_name, $vars[json_fields::EXCLUDED]);
        $msg->reset();

        // negative: without the request an excluded word is not sent at all
        $test_name = 'an excluded word is not sent';
        $wrd = $t_wrd->word_excluded();
        $vars = $wrd->api_json_array([], $msg);
        $t->assert_key_not_exists($test_name, json_fields::ID, $vars);
        $msg->reset();

        $t->subheader($ts . 'api/word handler reads the ?incl_related URL param into the api_type_list');
        // the api/word/index.php GET handler now opts into api_types::INCL_RELATED only when
        // ?incl_related is truthy on the URL — this keeps single-word fetches cheap by default
        // and lets callers (e.g. the default word view) ask for the related list explicitly.
        // these tests cover the url_array -> api_type_list translation (api_type_list::from_url_array)
        // since reading $_GET inside a function is forbidden by the unit-testability rule
        $base = [api_types::HEADER];
        $with = api_type_list::from_url_array([url_var::INCL_RELATED => url_var::TRUE], $base);
        $without = api_type_list::from_url_array([], $base);
        $test_name = 'api/word ?incl_related=1 enables api_types::INCL_RELATED';
        $t->assert_true($t->name . $test_name, $with->incl_related());
        $test_name = 'api/word without ?incl_related does NOT enable api_types::INCL_RELATED';
        $t->assert_true($t->name . $test_name, !$without->incl_related());
        $test_name = 'api/word HEADER base flag is preserved in both cases';
        $t->assert_true($t->name . $test_name, $with->use_header() and $without->use_header());

        $t->subheader($ts . 'backend api_json_array emits phrases_related only when INCL_RELATED is set');
        // assign a related phrase list manually so the test stays DB-free; one entry is enough
        // to verify the gating + serialisation (the per-verb load logic is covered separately
        // by the load_phrases_related unit test against the triple_list fixture)
        $wrd = $t_wrd->word_chf();
        $related = new phrase_list($t->usr1);
        $related->add((new test_phrases($t))->phrase_pi());
        $wrd->phrases_related = $related;
        $with_related = new api_type_list([api_types::INCL_RELATED, api_types::TEST_MODE]);
        $without_related = new api_type_list([api_types::TEST_MODE]);
        $vars_with = $wrd->api_json_array($with_related, $msg);
        $vars_without = $wrd->api_json_array($without_related, $msg);
        $test_name = 'word api_json_array includes phrases_related when INCL_RELATED is set';
        $t->assert_key_exists($test_name, json_fields::PHRASES_RELATED, $vars_with);
        $test_name = 'word api_json_array omits phrases_related without INCL_RELATED';
        $t->assert_key_not_exists($test_name, json_fields::PHRASES_RELATED, $vars_without);
        // negative: a word with an empty phrases_related list does not emit the key
        $bare_wrd = $t_wrd->word_chf();
        $bare_wrd->phrases_related = new phrase_list($t->usr1);
        $vars_bare = $bare_wrd->api_json_array($with_related, $msg);
        $test_name = 'word api_json_array omits phrases_related when the list is empty';
        $t->assert_key_not_exists($test_name, json_fields::PHRASES_RELATED, $vars_bare);

        $t->subheader($ts . 'related phrase selection by impact');
        // the most relevant related phrases e.g. the stocks with the highest
        // market capitalisation are kept within the per verb limit and shown first
        $t_trp = new test_triples($t);
        $wrd = $t_wrd->word();
        $trp_lst = new triple_list($t->usr1);
        $trp_lst->add($t_trp->vestas_company());
        $trp_lst->add($t_trp->company_zurich_market_cap());
        $trp_lst->add($t_trp->abb_company());
        $test_name = 'the stocks are kept with the highest market capitalisation first';
        $phr_lst = $wrd->select_phrases_related($trp_lst, 2);
        $target = implode(', ', [triple_names::COMPANY_ABB, triple_names::COMPANY_ZURICH, triple_names::COMPANY_VESTAS]);
        $t->assert($test_name, implode(', ', $phr_lst->names()), $target);
        $test_name = 'the per verb limit keeps the most relevant stocks plus one to indicate the overflow';
        $phr_lst = $wrd->select_phrases_related($trp_lst, 1);
        $t->assert($test_name, implode(', ', $phr_lst->names()), triple_names::COMPANY_ABB . ', ' . triple_names::COMPANY_ZURICH);
        $test_name = 'triples without an impact are kept in the order of the database id';
        $trp_lst = new triple_list($t->usr1);
        $trp_lst->add($t_trp->triple_ge());
        $trp_lst->add($t_trp->triple_bern());
        $phr_lst = $wrd->select_phrases_related($trp_lst, 2);
        $t->assert($test_name, implode(', ', $phr_lst->names()), triple_names::CITY_BE . ', ' . triple_names::CITY_GE);

        $t->subheader($ts . 'html frontend');
        $wrd = $t_wrd->word();
        $t->assert_api_to_ui($wrd, new word_ui());

        // the url array is the inverse of url_mapper: it carries the fields of the word and of its
        // parent classes that the edit form posts and leaves out the fields that are not set, so
        // that a union with a posted url never masks a posted value with an empty one
        $test_name = 'the url array of a word contains the id, name and description';
        $wrd_ui = $t_wrd->word_dsp();
        $url_arr = $wrd_ui->to_url_array($msg_ui);
        $t->assert($test_name, $url_arr[url_var::ID], word_names::MATH_ID);
        $t->assert($test_name . ' and the name', $url_arr[url_var::NAME], word_names::MATH);
        $t->assert($test_name . ' and the description', $url_arr[url_var::DESCRIPTION], word_names::MATH_COM);

        $test_name = 'the url array of a word contains the type, share, protection and owner';
        $wrd_ui->set_type_id(phrase_types::MEASURE_ID);
        $wrd_ui->share_id = share_types::PUBLIC_ID;
        $wrd_ui->protection_id = protection_types::ADMIN_ID;
        $wrd_ui->set_owner_name(users::SYSTEM_TEST_NAME);
        $url_arr = $wrd_ui->to_url_array($msg_ui);
        $t->assert($test_name, $url_arr[url_var::TYPE], phrase_types::MEASURE_ID);
        $t->assert($test_name . ' and the share', $url_arr[url_var::SHARE], share_types::PUBLIC_ID);
        $t->assert($test_name . ' and the protection', $url_arr[url_var::PROTECTION], protection_types::ADMIN_ID);
        $t->assert($test_name . ' and the owner', $url_arr[url_var::OWNER], users::SYSTEM_TEST_NAME);

        // negative: an empty owner name e.g. of a page url without owner leaves the owner unknown
        $test_name = 'an empty owner name leaves the owner unknown';
        $wrd_no_owner = $t_wrd->word_dsp();
        $wrd_no_owner->set_owner_name('');
        $t->assert($test_name, $wrd_no_owner->owner_name(), '');

        $test_name = 'the url array of a word contains the plural, usage, impact and default view';
        $wrd_ui->plural = word_names::MATH_PLURAL;
        $wrd_ui->usage = test_const::DUMMY_USAGE_WORD;
        $wrd_ui->impact = test_const::DUMMY_IMPACT;
        $wrd_ui->view_id = views::WORD_ID;
        $url_arr = $wrd_ui->to_url_array($msg_ui);
        $t->assert($test_name, $url_arr[url_var::PLURAL], word_names::MATH_PLURAL);
        $t->assert($test_name . ' and the usage', $url_arr[url_var::USAGE], test_const::DUMMY_USAGE_WORD);
        $t->assert($test_name . ' and the impact', $url_arr[url_var::IMPACT], test_const::DUMMY_IMPACT);
        $t->assert($test_name . ' and the view', $url_arr[url_var::VIEW], views::WORD_ID);

        // the url mappers read the code id and the exclusion, so the url array carries them too,
        // the code id only for a user who may see it, because a link url is part of the page
        $test_name = 'the url array of a word contains the code id for an admin';
        $wrd_ui->code_id = word_names::MATH;
        $wrd_ui->excluded = true;
        $msg_admin = new user_message_ui(new user_ui($t->usr_admin->api_json()));
        $url_arr = $wrd_ui->to_url_array($msg_admin);
        $code_id = $url_arr[url_var::CODE_ID] ?? '';
        $t->assert($test_name, $code_id, word_names::MATH);
        $test_name = '... and the exclusion';
        $excluded = $url_arr[url_var::EXCLUDED] ?? '';
        $t->assert($test_name, $excluded, url_var::TRUE);

        // negative: a normal user never gets the code id in a url
        $test_name = 'the url array of a word contains no code id for a normal user';
        $msg_normal = new user_message_ui(new user_ui($t->usr_normal->api_json()));
        $url_arr = $wrd_ui->to_url_array($msg_normal);
        $t->assert_key_not_exists($test_name, url_var::CODE_ID, $url_arr);

        // negative: a word that is not excluded leaves the exclusion out instead of posting false
        $test_name = 'the url array of a word that is not excluded has no exclusion';
        $wrd_ui->excluded = false;
        $url_arr = $wrd_ui->to_url_array($msg_ui);
        $t->assert_key_not_exists($test_name, url_var::EXCLUDED, $url_arr);

        // the add form starts with a word where no field is set, so its url array carries only the
        // id, which is still zero because the word is created by the confirm submit
        $test_name = 'the url array of a new word contains only the id';
        $url_arr = new word_ui()->to_url_array($msg_ui);
        $t->assert($test_name, $url_arr[url_var::ID], 0);
        $t->assert_contains_not($test_name . ' and no unset field', array_keys($url_arr), [
            url_var::NAME, url_var::DESCRIPTION, url_var::TYPE, url_var::SHARE, url_var::PROTECTION,
            url_var::OWNER, url_var::PLURAL, url_var::USAGE, url_var::IMPACT, url_var::VIEW,
            url_var::CODE_ID, url_var::EXCLUDED]);


        $t->subheader($ts . 'subtitle with phrase limit');

        $test_name = '"Zurich" subtitle has city when limit is at 2';
        $form = new system_form();
        $wrd = $t_wrd->zh_ui();
        $wrd->phr_lst = $t_phr->list_ui();
        $txt = $form->title_named($wrd, $msg_ui, 2);
        $lnk = triple_names::CITY_ZH_ID . '" ' . html_base::TITLE . '="' . triple_names::CITY_ZH_COM . '">' . word_names::CITY . '</a>';
        $t->assert_text_contains($test_name, $txt, $lnk);
        $test_name = '... and canton with its description as tooltip';
        $lnk = triple_names::CANTON_ZURICH_ID . '" ' . html_base::TITLE . '="' . triple_names::CANTON_ZURICH_COM . '">' . word_names::CANTON . '</a>';
        $t->assert_text_contains($test_name, $txt, $lnk);
        $test_name = '... and "..." for more';
        $lnk = views::WORD_RELATED_ID . '&amp;id=' . word_names::ZH_ID . '">...</a>';
        $t->assert_text_contains($test_name, $txt, $lnk);
        $test_name = '... but company is NOT';
        $t->assert_text_not_contains($test_name, $txt, word_names::COMPANY);

        $test_name = 'company is part if limit is higher';
        $txt = $form->title_named($wrd, $msg_ui, 4);
        $t->assert_text_contains($test_name, $txt, word_names::COMPANY);
        $test_name = '... and "..." for more is goner';
        $t->assert_text_not_contains($test_name, $txt, '>...</a>');

        $test_name = 'verb of "CHF is symbol for Swiss Frank"';
        $wrd = $t_wrd->chf_ui();
        $wrd->phr_lst = $t_phr->list_ui();
        $txt = $form->title_named($wrd, $msg_ui);
        $t->assert_text_contains($test_name, $txt, verbs::SYMBOL_NAME);
        $test_name = 'link of "CHF is symbol for Swiss Frank" with the description as tooltip';
        // the tooltip is an html attribute, so the renderer escapes the quotes of the
        // description (e.g. the apostrophe of "Campione d'Italia") the same way here
        $lnk = '<a href="/http/view.php?m=' . views::TRIPLE_ID
            . '&amp;id=' . triple_names::CHF_SYMBOL_ID . '" ' . html_base::TITLE_HTML
            . '="' . htmlspecialchars(triple_names::SWISS_FRANC_COM, ENT_QUOTES) . '">'
            . triple_names::SWISS_FRANC . '</a>';
        $t->assert_text_contains($test_name, $txt, $lnk);
        $test_name = 'name of "CHF is symbol for Swiss Frank';
        $t->assert_text_contains($test_name, $txt, '>CHF</h4>');

        $test_name = 'moves the edit icon onto the subtitle line';
        $t->assert_text_order($test_name, $txt, '</h4>', icons::EDIT);

        $test_name = 'reverse priority "Zurich is" subtitle has company when company is relevant';
        $wrd = $t_wrd->zh_ui();
        $wrd->phr_lst = $t_phr->list_zh_impact_ui();
        $txt = $form->title_named($wrd, $msg_ui);
        $t->assert_text_contains($test_name, $txt, '>' . word_names::COMPANY . '</a>');
        $test_name = '... and still canton';
        $t->assert_text_contains($test_name, $txt, '>' . word_names::CANTON . '</a>');
        $test_name = '... linking to the canton triple with its description as tooltip';
        $t->assert_text_contains($test_name, $txt, '&amp;id=' . triple_names::CANTON_ZURICH_ID . '" ' . html_base::TITLE . '="' . triple_names::CANTON_ZURICH_COM . '">' . word_names::CANTON . '</a>');
        $test_name = '... but city NOT';
        $t->assert_text_not_contains($test_name, $txt, '>' . word_names::CITY . '</a>');

        $test_name = 'if there is no subtitle the edit icon is in the same line';
        $wrd = $t_wrd->chf_ui();
        $wrd->phr_lst = $t_phr->list_zh_ui();
        $txt = $form->title_named($wrd, $msg_ui);
        $t->assert_text_contains($test_name, $txt, 'fas fa-edit');

        $test_name = 'category_html for CHF emits the "is symbol for" verb verbatim';
        $trp = $t_trp->swiss_franc_ui();
        $trp->phr_lst = $t_phr->list_ui();
        $txt = $form->title_phrase($trp, $msg_ui);
        $t->assert_text_not_contains($test_name, $txt, words::CHF);


        $t->subheader($ts . 'class to type list');

        $test_name = 'word returns the phrase type list';
        $t->assert_true($test_name, $cfg->class_to_type_list(word_ui::class) === $cfg->phr_typ);
        $test_name = 'formula returns the formula type list';
        $t->assert_true($test_name, $cfg->class_to_type_list(formula::class) === $cfg->frm_typ);
        // the page class of an object extends the object class, so it must find the same type
        // list, e.g. so that the component page can show the component type in its subtitle
        $test_name = 'the component page class returns the component type list';
        $t->assert_true($test_name, $cfg->class_to_type_list(component_exe::class) === $cfg->cmp_typ);
        // a class without a type list returns null, which is the normal case e.g. for a link
        $test_name = 'type_lists->class_to_type_list returns null for a class without a type list';
        $t->assert_true($test_name, $cfg->class_to_type_list('class_without_a_type_list') === null);


        $t->subheader($ts . 'title with subtitle');

        $test_name = 'shows the non-default type';
        $measure_word = new word_ui($t_wrd->hz()->api_json());
        $type_name = $cfg->phr_typ->name($measure_word->type_id($msg_ui));
        $t->assert_text_contains($test_name, $t->dsp_title_named_edit($measure_word, $msg_ui), $type_name);
        $test_name = '.. but the type name of a measure word is not shown for an unrelated word';
        $t->assert_text_not_contains($test_name, $t->dsp_title_named_edit($wrd, $msg_ui), $type_name);
        $test_name = 'shows the object name';
        $title = $t->dsp_title_named_edit($wrd, $msg_ui);
        $t->assert_text_contains($test_name, $title, $wrd->name());
        $test_name = 'wraps the heading in the heading-line div';
        $t->assert_text_contains($test_name, $title, styles::HEADING_LINE);
        $test_name = 'adds a rename edit link';
        $t->assert_text_contains($test_name, $title, icons::EDIT);
        $test_name = 'wraps a non-default type in a subtitle';
        $t->assert_text_contains($test_name, $t->dsp_title_named_edit($measure_word, $msg_ui), styles::SUBTITLE);
        $test_name = 'all optional subtiles';
        $title = $sfm->title_named($t_wrd->zh_full_ui(), $msg_ui);
        $target = word_names::ZH . ' <' . icons::EDIT
            . '> (' . verbs::IS_NAME . ' ' . word_names::CITY . ', ' . word_names::CANTON . ', ... / '
            . phrase_types::MEASURE_NAME . ' / '
            . share_types::PERSONAL_NAME . ', ' . protection_types::ADMIN_NAME . ')';
        $t->assert($test_name, $lib->html_to_text($title), $target);


        $t->subheader($ts . 'im- and export');

        // TODO Prio 2 check that all objects have a im and export test
        $t->assert_ex_and_import($t_wrd->word(), $t->usr_system);
        $t->assert_ex_and_import($t_wrd->word_filled(), $t->usr_system);
        $json_file = 'unit/word/second.json';
        $t->assert_json_file(new word($t->usr1), $json_file);

        // the plural is an own field of the word export
        $test_name = 'export includes the plural';
        $wrd = $t_wrd->word_filled();
        $exp = $wrd->export_json($msg, [], false);
        $t->assert($test_name, $exp[json_fields::PLURAL], word_names::MATH_PLURAL);
        $msg->reset();

        // negative: a word without plural exports no plural
        $test_name = 'export without plural';
        $wrd = $t_wrd->word();
        $exp = $wrd->export_json($msg, [], false);
        $t->assert_key_not_exists($test_name, json_fields::PLURAL, $exp);
        $msg->reset();

        // the default phrase type is left out of the export
        $test_name = 'export leaves out the default type';
        $wrd = $t_wrd->word();
        $exp = $wrd->export_json($msg, [], false);
        $t->assert_key_not_exists($test_name, json_fields::TYPE_NAME, $exp);
        $msg->reset();

        // negative: a not default phrase type is exported
        $test_name = 'export includes a not default type';
        $wrd = $t_wrd->word_filled();
        $exp = $wrd->export_json($msg, [], false);
        $t->assert($test_name, $exp[json_fields::TYPE_NAME], phrase_types::SCALING_NAME);
        $msg->reset();

        // the view is exported by its name
        $test_name = 'export includes the view name';
        $wrd = $t_wrd->word_filled();
        $exp = $wrd->export_json($msg, [], false);
        $t->assert($test_name, $exp[json_fields::VIEW], views::MATH_CONST_NAME);
        $msg->reset();

        // negative: a view with only the id is not loaded without database, so no view is exported
        $test_name = 'export without view name';
        $wrd = $t_wrd->word_view_set();
        $exp = $wrd->export_json($msg, [], false);
        $t->assert_key_not_exists($test_name, json_fields::VIEW, $exp);
        $msg->reset();

        // the references are exported with their external key
        $test_name = 'export includes the references';
        $wrd = $t_wrd->word_with_ref();
        $exp = $wrd->export_json($msg, [], false);
        $refs = $exp[json_fields::REFS];
        $ref = $refs[0];
        $t->assert($test_name, $ref[json_fields::NAME], refs::MATH_KEY);
        $msg->reset();

        // negative: a word without references exports no references
        $test_name = 'export without references';
        $wrd = $t_wrd->word();
        $exp = $wrd->export_json($msg, [], false);
        $t->assert_key_not_exists($test_name, json_fields::REFS, $exp);
        $msg->reset();

        // the impact is part of the export so that it round-trips
        $test_name = 'export includes the impact';
        $wrd = $t_wrd->word_filled();
        $exp = $wrd->export_json($msg, [], false);
        $t->assert($test_name, $exp[json_fields::IMPACT], test_const::DUMMY_IMPACT);
        $msg->reset();

        // negative: a word without impact exports no impact
        $test_name = 'export without impact';
        $wrd = $t_wrd->word();
        $exp = $wrd->export_json($msg, [], false);
        $t->assert_key_not_exists($test_name, json_fields::IMPACT, $exp);
        $msg->reset();

        // a word with a not default type gets a full entry in the export
        $test_name = 'a word with a type has a configuration';
        $wrd = $t_wrd->word_mio();
        $has_cfg = $wrd->has_cfg();
        $t->assert_true($test_name, $has_cfg);

        // negative: a word with only a name goes into the compact word list of the export
        $test_name = 'a word with only a name has no configuration';
        $wrd = $t_wrd->word_mio_unscaled();
        $has_cfg = $wrd->has_cfg();
        $t->assert_false($test_name, $has_cfg);

        // the impact is part of the export, so a word with only an impact gets a full entry
        $test_name = 'a word with only an impact has a configuration';
        $wrd = $t_wrd->word_mio_unscaled();
        $wrd->impact = test_const::DUMMY_IMPACT;
        $has_cfg = $wrd->has_cfg();
        $t->assert_true($test_name, $has_cfg);

        // the refs are part of the export, so a word with only a reference gets a full entry
        $test_name = 'a word with only a reference has a configuration';
        $wrd = $t_wrd->word_mio_unscaled();
        $wrd->ref_lst = $t_wrd->word_with_ref()->ref_lst;
        $has_cfg = $wrd->has_cfg();
        $t->assert_true($test_name, $has_cfg);

        $t->subheader($ts . 'sync and fill');
        $test_name = 'check if the word fill function set all database fields';
        $msg = new user_message();
        $wrd_imp = $t_wrd->word_filled();
        $wrd_db = new word($wrd_imp->get_user());
        $wrd_db->fill($wrd_imp, $t->usr_dev);
        $non_db_fld_names = $wrd_db->db_fields_changed($wrd_imp, $msg)->names();
        $t->assert($t->name . 'fill: ' . $test_name, $non_db_fld_names, []);
        $test_name = 'check if importing of just the admin protection does overwrite the protection in the database';
        $wrd_db = $t_wrd->word_filled();
        $wrd_imp = $t_wrd->word();
        $wrd_db_after = clone $wrd_db;
        $wrd_db_after->fill($wrd_imp, $t->usr1);
        $non_db_fld_names = $wrd_db->db_fields_changed($wrd_db_after, $msg)->names();
        $t->assert($t->name . 'fill: ' . $test_name, $non_db_fld_names, []);
        $test_name = 'check if importing just the word name does not overwrite any database fields';
        $wrd_db = $t_wrd->word_filled();
        $wrd_imp = $t_wrd->word_name_only();
        $wrd_db_after = clone $wrd_db;
        $wrd_db_after->fill($wrd_imp, $t->usr1);
        $non_db_fld_names = $wrd_db->db_fields_changed($wrd_db_after, $msg)->names();
        $t->assert($t->name . 'fill: ' . $test_name, $non_db_fld_names, []);
        $test_name = 'check if the word id is filled up';
        $wrd_imp = $t_wrd->word();
        $wrd_imp->id = 0;
        $wrd_db = $t_wrd->word();
        $wrd_imp->fill($wrd_db, $t->usr1);
        $non_db_fld_names = $wrd_db->db_fields_changed($wrd_imp, $msg)->names();
        $t->assert($t->name . 'fill id: ' . $test_name, $non_db_fld_names, []);
        // e.g. the use case "companies" only names the word "prior", which is the word of the formula "prior"
        $test_name = 'an imported word without type gets the type of the formula word in the database';
        $msg_typ = new user_message($t->usr1);
        $wrd_imp = new word($t->usr1);
        $wrd_imp->import_mapper([json_fields::NAME => word_names::PRIOR_NAME], $msg_typ);
        $wrd_db = $t_wrd->word_prior();
        $wrd_db->set_type(phrase_types::FORMULA_LINK, $msg_typ);
        $wrd_imp->fill($wrd_db, $t->usr1);
        $t->assert($test_name, $wrd_imp->type_id($msg_typ), phrase_types::FORMULA_LINK_ID);
        $test_name = '... so that the database does not need to be updated';
        $t->assert_false($test_name, $wrd_imp->needs_db_update($wrd_db, $msg_typ));
        // negative: the type of the import is kept
        $test_name = '... but an imported type is not overwritten by the type of the formula word';
        $wrd_imp = $t_wrd->word_prior();
        $typ_id = $wrd_imp->type_id($msg_typ);
        $wrd_imp->fill($wrd_db, $t->usr1);
        $t->assert($test_name, $wrd_imp->type_id($msg_typ), $typ_id);
        $test_name = 'check if description can be set to an empty string';
        $wrd_imp = $t_wrd->word();
        $wrd_imp->set_description('');
        $wrd_db = $t_wrd->word();
        $wrd_db->fill($wrd_imp, $t->usr1);
        $non_db_fld_names = $wrd_db->db_fields_changed($wrd_imp, $msg)->names();
        $t->assert($t->name . 'fill id: ' . $test_name, $non_db_fld_names, [fields::FLD_DESCRIPTION]);
        // the fill does not take over the code id for a normal user and an object without a code id
        // never clears the code id of the database, so nothing is saved
        $test_name = 'check if the code id cannot be set by normal user';
        $wrd_imp = $t_wrd->word();
        $wrd_imp->set_code_id('test code id', new user_message(test_users::user_sys_test()));
        $wrd_db = $t_wrd->word();
        $wrd_db->fill($wrd_imp, $t->usr_normal);
        $non_db_fld_names = $wrd_db->db_fields_changed($wrd_imp, $msg)->names();
        $t->assert($t->name . 'fill id: ' . $test_name, $non_db_fld_names, []);
        $test_name = 'a system test user can overwrite the code id of a word';
        $wrd_db = $t_wrd->word();
        $wrd_db->set_code_id_db('old code id');
        $wrd_new = $t_wrd->word();
        $wrd_new->set_code_id_db('new code id');
        $names = $wrd_new->db_fields_changed($wrd_db, new user_message(test_users::user_sys_test()))->names();
        $t->assert($test_name, in_array(fields::FLD_CODE_ID, $names), true);
        // negative: the code id links a row to program code
        $test_name = 'a normal user cannot overwrite the code id of a word';
        $names = $wrd_new->db_fields_changed($wrd_db, new user_message($t->usr_normal))->names();
        $t->assert($test_name, in_array(fields::FLD_CODE_ID, $names), false);

        // the api write path maps the code id from the client json; a normal user must not be able
        // to plant a system code_id (see sandbox_code_id::api_mapper -> the privilege-checked setter)
        $test_name = 'the api mapper refuses the code id for a normal user';
        $usr_msg_map = new user_message($t->usr_normal);
        $wrd_map = $t_wrd->word();
        $wrd_map->set_code_id_db(null);
        $wrd_map->api_mapper([json_fields::CODE_ID => 'planted code id'], $usr_msg_map);
        $t->assert_null($test_name, $wrd_map->get_code_id());
        $test_name = 'the api mapper reports the refused code id to the normal user';
        $t->assert_false($test_name, $usr_msg_map->is_ok());
        $test_name = 'the api mapper sets the code id for a system user';
        $usr_msg_map = new user_message(test_users::user_sys_test());
        $wrd_map = $t_wrd->word();
        $wrd_map->set_code_id_db(null);
        $wrd_map->api_mapper([json_fields::CODE_ID => 'allowed code id'], $usr_msg_map);
        $t->assert($test_name, $wrd_map->get_code_id(), 'allowed code id');

        $test_name = 'check if database would not be updated if only the name is given in import';
        $in_wrd = $t_wrd->word_name_only();
        $db_wrd = $t_wrd->word_filled();
        $t->assert($t->name . 'needs_db_update ' . $test_name, $in_wrd->needs_db_update($db_wrd, $msg), false);

        $test_name = 'an import that adds a default view to a word updates the database';
        $in_wrd = $t_wrd->word_name_only();
        $in_wrd->set_view_id(views::MATH_CONST_ID);
        $db_wrd = $t_wrd->word();
        $needs_upd = $in_wrd->needs_db_update($db_wrd, $msg);
        $t->assert_true($test_name, $needs_upd);
        $test_name = '... but not if the word has this default view already';
        $db_wrd->set_view_id(views::MATH_CONST_ID);
        $needs_upd = $in_wrd->needs_db_update($db_wrd, $msg);
        $t->assert_false($test_name, $needs_upd);

        // TODO Prio 1 review
        /*
        $test_name = 'a word json without the phrase type keeps the type empty';
        $wrd_new = new word($t->usr1);
        $wrd_new->import_mapper([json_fields::NAME => word_names::MATH], $usr_msg);
        $t->assert_true($t->name . $test_name, $wrd_new->type_id($msg) === null);

        $test_name = 'a word without phrase type never overwrites the type in the database';
        $db_wrd = $t_wrd->word_filled();
        $in_wrd = clone $db_wrd;
        $in_wrd->type_id = null;
        $non_db_fld_names = $in_wrd->db_fields_changed($db_wrd, $usr_msg)->names();
        $t->assert($t->name . $test_name, $non_db_fld_names, []);

        $test_name = '... but a changed phrase type is written to the database';
        $in_wrd->set_type(phrase_type_shared::SCALING_HIDDEN, new user_message($t->usr_system));
        $non_db_fld_names = $in_wrd->db_fields_changed($db_wrd, $usr_msg)->names();
        $t->assert($t->name . $test_name, $non_db_fld_names, [phrase::FLD_TYPE]);

        $test_name = '... and a null phrase type resets a user specific type to the standard';
        $in_wrd->type_id = null;
        $non_db_fld_names = $in_wrd->db_fields_changed(
            $db_wrd, $usr_msg, new sql_type_list([sql_type::USER]))->names();
        $t->assert($t->name . $test_name, $non_db_fld_names, [phrase::FLD_TYPE]);
        */
    }

    /**
     * check the load SQL statements creation to get the word corresponding to the formula name
     *
     * @param test_cleanup $t the testing object with the error counter
     * @param sql_creator $sc does not need to be connected to a real database
     * @param word $wrd the user sandbox object e.g. a word
     * @return void true if all tests are fine
     */
    private function assert_sql_formula_name(test_cleanup $t, sql_creator $sc, word $wrd): void
    {
        // check the Postgres query syntax
        $sc->reset(sql_db::POSTGRES);
        $qp = $wrd->load_sql_by_formula_name($sc, formula_names::SCALE_TO_SEC);
        $result = $t->assert_qp($qp, $sc->db_type);

        // ... and check the MySQL query syntax
        if ($result) {
            $sc->reset(sql_db::MYSQL);
            $qp = $wrd->load_sql_by_formula_name($sc, formula_names::SCALE_TO_SEC);
            $t->assert_qp($qp, $sc->db_type);
        }
    }

    /**
     * the translations of a word list are read in blocks before the words are saved one by one e.g. by the import
     * (sandbox_list_named::save_translations), so that a translated name is read again only if another object has it
     *
     * @param test_cleanup $t the testing object with the error counter
     * @param word $wrd a word of the test words with an id
     * @param translation $trl a translation of the word with a name
     */
    private function translation_block_read_tests(test_cleanup $t, word $wrd, translation $trl): void
    {
        $t_wrd = new test_words($t);
        $t_trp = new test_triples($t);
        $sc_trl = new sql_creator();
        $sbx_trl = new sandbox_translation();
        $test_name = 'the translations of many words are read with one query before a list is saved';
        foreach ([sql_db::POSTGRES, sql_db::MYSQL] as $db_type) {
            $sc_trl->reset($db_type);
            $t->assert_qp($wrd->load_sql_translations($sc_trl, [$wrd->id()]), $sc_trl->db_type, $test_name);
        }
        $test_name = 'the words that have a translated name in any language are read with one query for all names';
        foreach ([sql_db::POSTGRES, sql_db::MYSQL] as $db_type) {
            $sc_trl->reset($db_type);
            $qp = $sbx_trl->load_sql_by_names($wrd, $sc_trl, [$trl->name, word_names::TEST_RENAMED]);
            $t->assert_qp($qp, $sc_trl->db_type, $test_name);
        }
        $test_name = 'the names of a word with translations are read for all term classes with user rows';
        $wrd_trl = $t_wrd->word();
        $wrd_trl->trl_lst = new translation_list();
        $wrd_trl->trl_lst->add($trl);
        $classes = fn(array $objs) => array_map(fn($obj) => $obj::class, $objs);
        $chk_classes = $classes($wrd_trl->translated_name_check_objects());
        $t->assert($test_name, $classes($sbx_trl->name_check_objects([$wrd_trl, clone $wrd_trl])), $chk_classes);
        // negative: e.g. an import without translations reads no names
        $test_name = '... and of a word without translations none';
        $t->assert($test_name, $sbx_trl->name_check_objects([$t_wrd->word()]), []);
        $test_name = 'the read for the save of a word list takes a word with translations only once';
        $tbl_ids = array_map('array_keys', $sbx_trl->by_table([$wrd_trl, clone $wrd_trl]));
        $t->assert($test_name, $tbl_ids, [word::class => [$wrd_trl->id()]]);
        // negative: a word that has not been saved has no row to read
        $test_name = '... but not a word without id';
        $wrd_new = $t_wrd->word_filled_add();
        $wrd_new->trl_lst = $wrd_trl->trl_lst;
        $t->assert($test_name, $sbx_trl->by_table([$wrd_new]), []);
        $test_name = 'a translated name that a triple has is read again in the language before the save';
        $trp = $t_trp->triple();
        $sbx_trl->set_name_rows($wrd, [[$wrd->id_field() => $wrd->id(), $wrd->name_field() => $trl->name]]);
        $sbx_trl->set_name_rows($trp, [[$trp->id_field() => $trp->id(), $trp->name_field() => $trl->name]]);
        $t->assert_true($test_name, $sbx_trl->may_have_other_with_name($wrd, $trl->name));
        // negative: e.g. the second import of the same file, where only the word itself has the name
        $test_name = '... but not if only the word itself has it';
        $sbx_trl->set_name_rows($trp, []);
        $t->assert_false($test_name, $sbx_trl->may_have_other_with_name($wrd, $trl->name));
        $test_name = '... and not a name that no object has';
        $t->assert_false($test_name, $sbx_trl->may_have_other_with_name($wrd, word_names::TEST_RENAMED));
        $test_name = '... but always if the names have not been read in one block e.g. for the save of one word';
        $t->assert_true($test_name, new sandbox_translation()->may_have_other_with_name($wrd, word_names::TEST_RENAMED));
    }

    /**
     * check the load SQL statements creation to get the view
     *
     * @param test_cleanup $t the testing object with the error counter
     * @param word $wrd the user sandbox object e.g. a word
     * @return void true if all tests are fine
     */
    /**
     * the stored name of a deleted word is given to the prepared call as a parameter and never becomes part of the sql,
     * so that a word name with a quote can be deleted and a name with sql cannot run its sql (sql injection)
     *
     * @param test_cleanup $t the testing object with the error counter
     * @param word $wrd a word of the test words, whose name is replaced
     */
    private function delete_quoted_name_tests(test_cleanup $t, word $wrd): void
    {
        $sc = new sql_creator();
        $sc->reset(sql_db::POSTGRES);
        $msg = new user_message($t->usr_system);
        $sql_name = "x'||(SELECT string_agg(password,',') FROM users)||'";
        $wrd->set_name($sql_name);
        $qp = $wrd->sql_delete($sc, $msg, new sql_type_list([sql_type::LOG]));
        $test_name = 'the delete of a word is called as a prepared query';
        $t->assert_text_contains($test_name, $qp->call_sql, sql::PREPARE . ' ' . $qp->call_name);
        $test_name = '... with the name as a parameter';
        $t->assert_contains($test_name, $qp->par, [$sql_name]);
        // negative: the stored name is never part of the executed sql
        $test_name = '... but not as part of the call';
        $t->assert_text_not_contains($test_name, $qp->call_sql, $sql_name);
        $test_name = '... nor of the function';
        $t->assert_text_not_contains($test_name, $qp->sql, $sql_name);
        $test_name = 'the sample call of a name with a quote doubles the quote';
        $wrd->set_name("O'Brien");
        $qp = $wrd->sql_delete($sc, $msg, new sql_type_list([sql_type::LOG]));
        $t->assert_text_contains($test_name, $qp->call, "'O''Brien'");
        // negative: a single quote would end the text in the sql
        $test_name = '... and never keeps it single';
        $t->assert_text_not_contains($test_name, $qp->call, "'O'Brien'");
    }

    private function assert_sql_view(test_cleanup $t, word $wrd): void
    {
        $db_con = new sql_db();

        // check the Postgres query syntax
        $db_con->db_type = sql_db::POSTGRES;
        $qp = $wrd->view_sql($db_con);
        $result = $t->assert_qp($qp, $db_con->db_type);

        // ... and check the MySQL query syntax
        if ($result) {
            $db_con->db_type = sql_db::MYSQL;
            $qp = $wrd->view_sql($db_con);
            $t->assert_qp($qp, $db_con->db_type);
        }
    }

}