<?php

/*

    test/unit/term_view_tests.php - unit testing of the term views
    -----------------------------
  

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
use Zukunft\ZukunftCom\test\php\const\paths as test_paths;

include_once paths::DB . 'sql_creator.php';
include_once paths::DB . 'sql_type.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::MODEL_VIEW . 'term_view.php';
include_once paths::SHARED . 'json_fields.php';
include_once paths::SHARED_CONST . 'views.php';
include_once paths::SHARED_CONST . 'words.php';
include_once paths::SHARED_TYPES . 'view_styles.php';
include_once test_paths::CREATE . 'test_links.php';
include_once test_paths::CREATE . 'test_terms.php';
include_once test_paths::UTILS . 'test_cleanup.php';

use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type_list;
use Zukunft\ZukunftCom\main\php\cfg\helper\data_object;
use Zukunft\ZukunftCom\main\php\cfg\language\language;
use Zukunft\ZukunftCom\main\php\cfg\language\translation;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\view\term_view;
use Zukunft\ZukunftCom\main\php\cfg\view\term_view_list;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\types\api_types;
use Zukunft\ZukunftCom\main\php\shared\types\view_link_types;
use Zukunft\ZukunftCom\main\php\shared\types\view_styles;
use Zukunft\ZukunftCom\test\php\create\test_const;
use Zukunft\ZukunftCom\test\php\create\test_links;
use Zukunft\ZukunftCom\test\php\create\test_terms;
use Zukunft\ZukunftCom\test\php\create\test_views;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;

class term_view_tests
{
    function run(test_cleanup $t): void
    {


        // init
        $sc = new sql_creator();
        $t_lnk = new test_links($t);
        $t_msk = new test_views($t);
        $t_trm = new test_terms($t);
        $t->name = 'view->';
        $t->resource_path = 'db/view/';

        // start the test section (ts)
        $ts = 'unit view term link ';
        $t->header($ts);

        $t->subheader($ts . 'setup link');

        // the database setup links the word mathematics to the start view with the shared consts only
        $test_name = 'the setup link names the word mathematics';
        $math_lnk = new term_view($t->usr1);
        $math_lnk->set_math_start();
        $trm_name = $math_lnk->term()->name();
        $t->assert($test_name, $trm_name, words::MATH);
        $test_name = '... and the start view';
        $msk_id = $math_lnk->get_view()->id();
        $t->assert($test_name, $msk_id, views::START_ID);
        $test_name = '... with the default link type';
        $t->assert($test_name, $math_lnk->get_predicate_code_id(), view_link_types::DEFAULT);
        // negative: the link is new, so that the save of the setup inserts it
        $test_name = '... and without a database id';
        $t->assert($test_name, $math_lnk->id(), 0);

        // the term of the link is created for the user of the link and not e.g. for the system user
        $test_name = 'the setup link of another user names the term for that user';
        $usr2_lnk = new term_view($t->usr2);
        $usr2_lnk->set_math_start();
        $t->assert($test_name, $usr2_lnk->term()->get_user()->id(), $t->usr2->id());

        $t->subheader($ts . 'term_view sql setup');
        $trm_lnk_ui = new term_view($t->usr1);
        $t->assert_sql_table_create($trm_lnk_ui);
        $t->assert_sql_index_create($trm_lnk_ui);
        $t->assert_sql_foreign_key_create($trm_lnk_ui);

        $t->subheader($ts . 'term_view sql read');
        $lnk = new term_view($t->usr1);
        $t->assert_sql_by_id($sc, $lnk);
        $lnk = $t_lnk->term_view();
        $t->assert_sql_standard($sc, $lnk);
        // the same two queries for many objects at once, which the user page uses to read the
        // standard values and the other users of all changed objects of one type with one query
        $t->assert_sql_standard_by_ids($sc, $lnk);
        // the term views of one view are the terms that use the view, which the used by column
        // of the view pages lists (see view::load_terms_related); the names of the term and the
        // view are joined like for the load by ids, so the terms can be linked without a reload
        $test_name = 'load the terms that use a view';
        $lnk_lst = new term_view_list($t->usr1);
        $sc->reset(sql_db::POSTGRES);
        $qp = $lnk_lst->load_sql_by_view($sc, $t_msk->view());
        $t->assert_qp($qp, $sc->db_type, $test_name);
        $sc->reset(sql_db::MYSQL);
        $qp = $lnk_lst->load_sql_by_view($sc, $t_msk->view());
        $t->assert_qp($qp, $sc->db_type, $test_name);
        // the term views of one term are the views assigned to the term, which the edit menu of
        // the navbar offers first (see word::load_views_assigned)
        $test_name = 'load the views assigned to a term';
        $lnk_lst = new term_view_list($t->usr1);
        $sc->reset(sql_db::POSTGRES);
        $qp = $lnk_lst->load_sql_by_term($sc, $t_trm->term());
        $t->assert_qp($qp, $sc->db_type, $test_name);
        $sc->reset(sql_db::MYSQL);
        $qp = $lnk_lst->load_sql_by_term($sc, $t_trm->term());
        $t->assert_qp($qp, $sc->db_type, $test_name);
        $t->assert_sql_changing_users_by_ids($sc, $lnk);
        // TODO Prio 2 check if all links have the check
        $t->assert_sql_by_link($sc, $lnk);
        $t->assert_sql_user_changes($sc, $lnk);

        // the user table of a term view can hold one row per language, so the existing reads and the delete
        // of a user row use only the row of the default language (pending.md "language 1" and "language 7")
        $t->subheader($ts . 'term_view default language');
        $sc->reset(sql_db::POSTGRES);
        $lnk = $t_lnk->term_view();
        $msg_lan = new user_message($t->usr1);
        $lan_cond = language::FLD_ID . ' = ' . languages::DEFAULT_ID;
        $test_name = 'the user table of a term view has the language in its key';
        $t->assert_true($test_name, $sc->has_language_key(term_view::class));
        $test_name = 'the user join of a term view reads the default language';
        $qp = $lnk->load_sql_by_id($sc, $lnk->id());
        $t->assert_text_contains($test_name, $qp->sql, sql_db::USR_TBL . '.' . $lan_cond);
        $test_name = 'the user row check of a term view reads the default language';
        $qp = $lnk->load_sql_user_changes($sc);
        $t->assert_text_contains($test_name, $qp->sql, $lan_cond);
        $test_name = 'the delete of the user row of a term view deletes the default language';
        $qp = $lnk->sql_delete($sc, $msg_lan, new sql_type_list([sql_type::USER]));
        $t->assert_text_contains($test_name, $qp->sql, $lan_cond);
        $t->assert_true($test_name . ' without problems', $msg_lan->is_ok());
        // negative: the standard row is the same for all languages
        $test_name = '... but the standard row of a term view has no language';
        $qp = $lnk->load_sql_standard($lnk->id(), $sc);
        $t->assert_text_not_contains($test_name, $qp->sql, language::FLD_ID);

        $t->subheader($ts . 'term_view list sql read');
        $lnk_lst = new term_view_list($t->usr1);
        // the list query joins the names of the linked view and term (see change_log_list)
        $sc->reset(sql_db::POSTGRES);
        $t->assert_qp($lnk_lst->load_sql_by_ids($sc, [1, 2]), sql_db::POSTGRES);
        $sc->reset(sql_db::MYSQL);
        $t->assert_qp($lnk_lst->load_sql_by_ids($sc, [1, 2]), sql_db::MYSQL);

        // without an id the query has no name, so that the caller does not send it to the database
        $test_name = 'the term view list query of an empty id list is not prepared';
        $sc->reset(sql_db::POSTGRES);
        $t->assert($test_name, $lnk_lst->load_sql_by_ids($sc, [])->name, '');

        $t->subheader($ts . 'term_view sql write insert');
        $lnk = $t_lnk->term_view();
        $t->assert_sql_insert($sc, $lnk);
        $lnk->description = views::LINK_COM;
        $t->assert_sql_insert($sc, $lnk, [sql_type::LOG]);
        $t->assert_sql_insert($sc, $lnk, [sql_type::USER]);
        $t->assert_sql_insert($sc, $lnk, [sql_type::LOG, sql_type::USER]);
        $lnk = $t_lnk->term_view_incomplete();
        $t->assert_sql_insert_fail($sc, $lnk, [sql_type::LOG]);

        $t->subheader($ts . 'term_view sql write update');
        $lnk = $t_lnk->term_view();
        $lnk_described = $lnk->clone_all();
        $lnk_described->description = views::LINK_COM;
        $t->assert_sql_update($sc, $lnk_described, $lnk);
        $t->assert_sql_update($sc, $lnk_described, $lnk, [sql_type::USER]);
        $t->assert_sql_update($sc, $lnk_described, $lnk, [sql_type::LOG]);
        $t->assert_sql_update($sc, $lnk_described, $lnk, [sql_type::LOG, sql_type::USER]);
        // the order number sets the priority of the views linked to one term
        $lnk_reordered = $lnk->clone_all();
        $lnk_reordered->order_nbr = 1;
        $t->assert_sql_update($sc, $lnk_reordered, $lnk);
        $t->assert_sql_update($sc, $lnk_reordered, $lnk, [sql_type::LOG, sql_type::USER]);
        // the style overwrites the style of the linked view
        $lnk_styled = $lnk->clone_all();
        $lnk_styled->set_style_by_id(view_styles::COL_SM_8_ID);
        $t->assert_sql_update($sc, $lnk_styled, $lnk);
        $t->assert_sql_update($sc, $lnk_styled, $lnk, [sql_type::LOG, sql_type::USER]);

        $t->subheader($ts . 'term_view do not update a link guard');
        // the guard is only for a link that is in the database; the link type of a term view is a
        // normal field, so only the view and the term identify the link
        $lnk_db = $t_lnk->term_view();
        $lnk_db->id = 1;
        $lnk_from = $lnk_db->clone_all();
        $lnk_from->set_fob($t_msk->view_word_log());
        $lnk_to = $lnk_db->clone_all();
        $lnk_to->set_tob($t_trm->term_formula());
        $t->assert_link_guard($sc, $lnk_db, ['view' => $lnk_from, 'term' => $lnk_to]);

        $t->subheader($ts . 'term_view sql delete');
        $t->assert_sql_delete($sc, $lnk, [sql_type::USER]);
        // is covered already by the horizontal tests, also without log, because an object with translations is always
        // deleted with log (sandbox::sql_delete), so a second test object would write another version of the fixture
        //$t->assert_sql_delete($sc, $lnk, [sql_type::LOG]);
        $t->assert_sql_delete($sc, $lnk, [sql_type::LOG, sql_type::USER]);
        $t->assert_sql_delete($sc, $lnk, [sql_type::EXCLUDE]);
        $t->assert_sql_delete($sc, $lnk, [sql_type::USER, sql_type::EXCLUDE]);

        // the description of a term view in the language of the request (docs/llm/dev-log/2026-12-09_language_L4a.md)
        $t->subheader($ts . 'term_view sql read in a language');
        $sc_lan = new sql_creator();
        $sc_lan->set_language(languages::TRANSLATE_ID);
        $t->assert_sql_by_id($sc_lan, new term_view($t->usr1));
        $test_name = 'a term view in a language has an own statement';
        $sc_lan->reset(sql_db::POSTGRES);
        $qp = $lnk->load_sql_by_id($sc_lan, $lnk->id());
        $t->assert_text_contains($test_name, $qp->name, sql_creator::SEP . sql_creator::LAN);
        // negative: the default language builds the statement of today
        $test_name = 'a term view in the default language reads as before';
        $sc->reset(sql_db::POSTGRES);
        $qp = $lnk->load_sql_by_id($sc, $lnk->id());
        $t->assert_text_not_contains($test_name, $qp->name, sql_creator::SEP . sql_creator::LAN);

        $t->subheader($ts . 'term_view sql write of a translation');
        $msg_trl = new user_message($t->usr1);
        $trl = new translation(languages::TRANSLATE_ID);
        $trl->description = views::LINK_COM . ' ' . languages::TRANSLATE;
        $trl_chg = clone $trl;
        $trl_chg->description .= ' 2';
        $t->assert_sql_translation($lnk->translation_object($trl), $lnk->translation_object($trl_chg));
        $test_name = 'a term view has a description to translate';
        $t->assert_true($test_name, $lnk->is_translatable());
        $test_name = 'the delete of a term view removes its translations';
        $sc->reset(sql_db::POSTGRES);
        $qp = $lnk->sql_delete($sc, $msg_trl, new sql_type_list([sql_type::LOG]));
        $t->assert_text_contains($test_name, $qp->sql, language::FLD_ID . ' <> ' . languages::DEFAULT_ID);
        $t->assert_msg($test_name . ' without message', $msg_trl);

        $t->subheader($ts . 'term_view row mapper');
        $t->assert_row_mapper_guard($t_msk->term_view(), $t_msk->term_view_row());

        $t->subheader($ts . 'term_view api mapping');
        // a page url and an api message carry only the term id, which encodes the class of the
        // term, so a term view of a triple must not be mapped back to the word of the same id
        $msg = new user_message($t->usr1);
        $test_name = 'the term of a term view of a triple survives the api mapping';
        $trm_msk = $t_msk->term_view();
        $lnk = new term_view($t->usr1);
        $lnk->api_mapper([json_fields::TERM_ID => $trm_msk->term()->id()], $msg);
        $t->assert($test_name, $lnk->term()->id(), $trm_msk->term()->id());
        $test_name = '... and the mapped term is the triple';
        $t->assert_true($test_name, $lnk->term()->is_triple());
        // negative: the dummy word that the term creation uses must not remain the term object
        $test_name = '... and not the word of the same object id';
        $t->assert_false($test_name, $lnk->term()->is_word());
        // a term view of a word keeps the word, so that the sign is not simply inverted
        $test_name = 'the term of a term view of a word survives the api mapping';
        $trm_msk = $t_msk->term_view_add();
        $lnk = new term_view($t->usr1);
        $lnk->api_mapper([json_fields::TERM_ID => $trm_msk->term()->id()], $msg);
        $t->assert($test_name, $lnk->term()->id(), $trm_msk->term()->id());
        $test_name = '... and the mapped term is the word';
        $t->assert_true($test_name, $lnk->term()->is_word());

        // a term view json without the term id must not keep the term of the previous mapping
        $test_name = 'a term view json without a term id leaves the term empty';
        $lnk->api_mapper([json_fields::ID => $trm_msk->id()], $msg);
        $t->assert_null($test_name, $lnk->term()?->dsp_id());
        $msg->reset();

        $t->subheader($ts . 'term_view api json array');

        // a term view sends only the id of the view by default
        $test_name = 'view id';
        $trm_msk = $t_msk->term_view();
        $vars = $trm_msk->api_json_array([], $msg);
        $t->assert($test_name, $vars[json_fields::VIEW_ID] ?? null, views::MATH_CONST_ID);
        $msg->reset();

        // negative: with the views included the view is nested instead of its id
        $test_name = 'nested view';
        $trm_msk = $t_msk->term_view();
        $vars = $trm_msk->api_json_array([api_types::INCL_VIEWS], $msg);
        $t->assert($test_name, $vars[json_fields::VIEW][json_fields::ID] ?? null, views::MATH_CONST_ID);
        $t->assert_key_not_exists($test_name . ' without id', json_fields::VIEW_ID, $vars);
        $msg->reset();

        // the description, the priority and the style of a term view are sent if they are set
        $test_name = 'description';
        $trm_msk = $t_msk->term_view_filled_included();
        $vars = $trm_msk->api_json_array([], $msg);
        $t->assert($test_name, $vars[json_fields::DESCRIPTION], test_const::TERM_VIEW_COM);
        $t->assert($test_name . ' priority', $vars[json_fields::PRIORITY] ?? null, test_const::TERM_VIEW_ORDER_NBR);
        $t->assert($test_name . ' style', $vars[json_fields::STYLE] ?? null, view_styles::COL_SM_8_ID);
        $msg->reset();

        // negative: a term view without them sends no description, priority and style
        $test_name = 'no description';
        $trm_msk = $t_msk->term_view();
        $vars = $trm_msk->api_json_array([], $msg);
        $t->assert_key_not_exists($test_name, json_fields::DESCRIPTION, $vars);
        $t->assert_key_not_exists($test_name . ' priority', json_fields::PRIORITY, $vars);
        $t->assert_key_not_exists($test_name . ' style', json_fields::STYLE, $vars);
        $msg->reset();

        $t->subheader($ts . 'term_view export');

        // the view and the term of a term view are exported as objects
        $test_name = 'export view';
        $trm_msk = $t_msk->term_view();
        $exp = $trm_msk->export_json($msg, [], false);
        $msk_exp = $exp[json_fields::VIEW];
        $t->assert($test_name, $msk_exp[json_fields::NAME], views::MATH_CONST_NAME);
        $test_name = 'export term';
        $trm_exp = $exp[json_fields::TERM];
        $t->assert($test_name, $trm_exp[json_fields::OBJECT_CLASS], json_fields::CLASS_TRIPLE);
        $msg->reset();

        // negative: a term view with a term without a name exports no term
        $test_name = 'export no term';
        $trm_msk = $t_lnk->term_view_incomplete();
        $exp = $trm_msk->export_json($msg, [], false);
        $t->assert_key_not_exists($test_name, json_fields::TERM, $exp);
        $msg->reset();

        // the link type of a term view is exported if it is not the default type
        $test_name = 'export link type';
        $trm_msk = $t_msk->term_view();
        $trm_msk->set_predicate(view_link_types::SELECTED_WORD);
        $exp = $trm_msk->export_json($msg, [], false);
        $t->assert($test_name, $exp[json_fields::PREDICATE], view_link_types::SELECTED_WORD);
        $msg->reset();

        // negative: the default link type of a term view is left out of the export
        $test_name = 'export default link type';
        $trm_msk = $t_msk->term_view();
        $exp = $trm_msk->export_json($msg, [], false);
        $t->assert_key_not_exists($test_name, json_fields::PREDICATE, $exp);
        $msg->reset();

        // the description, the priority and the style of a term view are exported if they are set
        $test_name = 'export description';
        $trm_msk = $t_msk->term_view_filled_included();
        $exp = $trm_msk->export_json($msg, [], false);
        $t->assert($test_name, $exp[json_fields::DESCRIPTION], test_const::TERM_VIEW_COM);
        $test_name = 'export priority';
        $t->assert($test_name, $exp[json_fields::PRIORITY], test_const::TERM_VIEW_ORDER_NBR);
        $test_name = 'export style';
        $t->assert($test_name, $exp[json_fields::STYLE], view_styles::COL_SM_8);
        $msg->reset();

        // negative: a term view without them exports no description, priority and style
        $test_name = 'export no description';
        $trm_msk = $t_msk->term_view();
        $exp = $trm_msk->export_json($msg, [], false);
        $t->assert_key_not_exists($test_name, json_fields::DESCRIPTION, $exp);
        $test_name = 'export no priority';
        $t->assert_key_not_exists($test_name, json_fields::PRIORITY, $exp);
        $test_name = 'export no style';
        $t->assert_key_not_exists($test_name, json_fields::STYLE, $exp);
        $msg->reset();

        // the translations of the description like the ones of a word (docs/llm/dev-log/2026-12-09_language_L4a.md)
        $test_name = 'the import reads the translation of a term view';
        $trm_msk = $t_msk->term_view();
        $dto = new data_object($t->usr1);
        $dto->add_view($trm_msk->get_view(), $msg);
        $dto->add_term($trm_msk->term(), $msg);
        $trl_txt = test_const::TERM_VIEW_COM . ' ' . languages::TRANSLATE;
        $trl_json = [languages::TRANSLATE => [json_fields::DESCRIPTION => $trl_txt]];
        $lnk_json = [
            json_fields::VIEW => $trm_msk->get_view()->name(),
            json_fields::TERM => $trm_msk->term()->name(),
            json_fields::TRANSLATIONS => $trl_json
        ];
        $lnk_in = new term_view($t->usr1);
        $lnk_in->import_mapper($lnk_json, $msg, $dto);
        $t->assert($test_name, $lnk_in->trl_lst?->get(languages::TRANSLATE_ID)?->description, $trl_txt);
        $test_name = '... which the export writes';
        $exp = $lnk_in->export_json($msg, [], false);
        $t->assert($test_name, $exp[json_fields::TRANSLATIONS] ?? [], $trl_json);
        $t->assert_msg($test_name . ' without message', $msg);
        // negative: a term view without translations in the import keeps the translations of the database
        $test_name = 'a term view imported without translations keeps the ones of the database';
        unset($lnk_json[json_fields::TRANSLATIONS]);
        $lnk_in = new term_view($t->usr1);
        $lnk_in->import_mapper($lnk_json, $msg, $dto);
        $t->assert_null($test_name, $lnk_in->trl_lst);
        $test_name = '... and the export writes none';
        $exp = $lnk_in->export_json($msg, [], false);
        $t->assert_key_not_exists($test_name, json_fields::TRANSLATIONS, $exp);
        $msg->reset();

        $t->subheader($ts . 'triple api');
        $lnk = $t_lnk->term_view();
        //$t->assert_api_json($lnk);
    }

}