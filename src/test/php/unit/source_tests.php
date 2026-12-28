<?php

/*

    test/unit/source.php - unit testing for external sources
    --------------------
  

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

use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type_list;
use Zukunft\ZukunftCom\main\php\cfg\language\language;
use Zukunft\ZukunftCom\main\php\cfg\language\translation;
use Zukunft\ZukunftCom\main\php\cfg\ref\source;
use Zukunft\ZukunftCom\main\php\cfg\ref\source_type_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user_db;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\const\def;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\source_fields;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\types\api_types;
use Zukunft\ZukunftCom\main\php\shared\types\protection_types;
use Zukunft\ZukunftCom\main\php\web\component\execute\system_form;
use Zukunft\ZukunftCom\main\php\web\component\execute\ui_base;
use Zukunft\ZukunftCom\main\php\web\ref\source as source_ui;
use Zukunft\ZukunftCom\main\php\web\user\user as user_ui;
use Zukunft\ZukunftCom\main\php\web\user\user_message as user_message_ui;
use Zukunft\ZukunftCom\main\php\shared\const\sources;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\test\php\create\test_sources;
use Zukunft\ZukunftCom\test\php\create\test_terms;
use Zukunft\ZukunftCom\test\php\create\test_users;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;

class source_tests
{
    function run(test_cleanup $t): void
    {


        // init for source
        $sc = new sql_creator();
        $t_src = new test_sources($t);
        $msg = new user_message();
        $t->name = 'source->';
        $t->resource_path = 'db/ref/';

        // start the test section (ts)
        $ts = 'unit source ';
        $t->header($ts);

        $t->subheader($ts . 'sql setup');
        $src = new source($t->usr1);
        $t->assert_sql_table_create($src);
        $t->assert_sql_index_create($src);
        $t->assert_sql_foreign_key_create($src);

        $t->subheader($ts . 'sql read');
        $t->assert_sql_by_id($sc, $src);
        $t->assert_sql_by_name($sc, $src);
        $t->assert_sql_by_code_id($sc, $src);

        $t->subheader($ts . 'sql read standard and user changes by id');
        $src = new source($t->usr1);
        $src->id = 4;
        $t->assert_sql_standard($sc, $src);
        // the same two queries for many objects at once, which the user page uses to read the
        // standard values and the other users of all changed objects of one type with one query
        $t->assert_sql_standard_by_ids($sc, $src);
        $t->assert_sql_changing_users_by_ids($sc, $src);
        $src->id = 5;
        $t->assert_sql_not_changed($sc, $src);
        $t->assert_sql_user_changes($sc, $src);

        $t->subheader($ts . 'sql read standard by name');
        $src = new source($t->usr1);
        $src->set_name(sources::WIKIDATA);
        $t->assert_sql_standard_by_name($sc, $src);

        // the user table of a source can hold one row per language, so the existing reads and the delete
        // of a user row use only the row of the default language (pending.md "language 1" and "language 7")
        $t->subheader($ts . 'default language');
        $sc->reset(sql_db::POSTGRES);
        $src = $t_src->source();
        $lan_cond = language::FLD_ID . ' = ' . languages::DEFAULT_ID;
        $test_name = 'the user table of a source has the language in its key';
        $t->assert_true($test_name, $sc->has_language_key(source::class));
        $test_name = 'the user join of a source reads the default language';
        $qp = $src->load_sql_by_id($sc, $src->id());
        $t->assert_text_contains($test_name, $qp->sql, sql_db::USR_TBL . '.' . $lan_cond);
        $test_name = 'the user row check of a source reads the default language';
        $qp = $src->load_sql_user_changes($sc);
        $t->assert_text_contains($test_name, $qp->sql, $lan_cond);
        $test_name = 'the delete of the user row of a source deletes the default language';
        $qp = $src->sql_delete($sc, $msg, new sql_type_list([sql_type::USER]));
        $t->assert_text_contains($test_name, $qp->sql, $lan_cond);
        $msg->reset();
        // negative: the standard row is the same for all languages
        $test_name = '... but the standard row of a source has no language';
        $qp = $src->load_sql_standard($src->id(), $sc);
        $t->assert_text_not_contains($test_name, $qp->sql, language::FLD_ID);

        $t->subheader($ts . 'sql write insert');
        // TODO Prio 2 test the log version for db write
        $src = $t_src->source_reserved();
        $t->assert_sql_insert($sc, $src);
        $t->assert_sql_insert($sc, $src, [sql_type::USER]);
        $t->assert_sql_insert($sc, $src, [sql_type::LOG, sql_type::USER]);
        $src = $t_src->source_incomplete();
        $t->assert_sql_insert_fail($sc, $src, [sql_type::LOG]);

        $t->subheader($ts . 'sql write update');
        $src = $t_src->source_reserved();
        $src_renamed = $src->cloned(sources::SYSTEM_TEST_RENAMED);
        $t->assert_sql_update($sc, $src_renamed, $src);
        $t->assert_sql_update($sc, $src_renamed, $src, [sql_type::USER]);
        $src_renamed_admin = $src->cloned(sources::SYSTEM_TEST_RENAMED);
        $src_renamed_admin->set_protection_by_code_id(protection_types::ADMIN);
        $t->assert_sql_update($sc, $src_renamed_admin, $src, [sql_type::LOG]);
        $t->assert_sql_update($sc, $src_renamed, $src, [sql_type::LOG, sql_type::USER]);
        $src_renamed->exclude();
        $t->assert_sql_update($sc, $src_renamed, $src, [sql_type::LOG, sql_type::EXCLUDE]);
        $t->assert_sql_update($sc, $src_renamed, $src, [sql_type::LOG, sql_type::USER, sql_type::EXCLUDE]);
        $src_only_excluded = clone $src;
        $src_only_excluded->exclude();
        $t->assert_sql_update($sc, $src_only_excluded, $src, [sql_type::LOG, sql_type::EXCLUDE]);
        $t->assert_sql_update($sc, $src_only_excluded, $src, [sql_type::LOG, sql_type::USER, sql_type::EXCLUDE]);
        // the default view is the mask shown when the user opens the source
        $src_viewed = clone $src;
        $src_viewed->set_view_id(views::SOURCE_ID);
        $t->assert_sql_update($sc, $src_viewed, $src);
        $t->assert_sql_update($sc, $src_viewed, $src, [sql_type::USER]);
        $t->assert_sql_update($sc, $src_viewed, $src, [sql_type::LOG, sql_type::USER]);

        $t->subheader($ts . 'sql delete');
        $t->assert_sql_delete($sc, $src, [sql_type::USER]);
        // is covered already by the horizontal tests, also without log, because an object with translations is always
        // deleted with log (sandbox::sql_delete), so a second test object would write another version of the fixture
        //$t->assert_sql_delete($sc, $src, [sql_type::LOG]);
        $t->assert_sql_delete($sc, $src, [sql_type::LOG, sql_type::USER]);
        $t->assert_sql_delete($sc, $src, [sql_type::USER, sql_type::EXCLUDE]);
        $t->assert_sql_delete($sc, $src, [sql_type::LOG, sql_type::USER, sql_type::EXCLUDE]);

        // the texts of a source in the language of the request like a word (docs/llm/dev-log/2026-12-09_language_L4a.md)
        $t->subheader($ts . 'sql read in a language');
        $sc_lan = new sql_creator();
        $sc_lan->set_language(languages::TRANSLATE_ID);
        $src = new source($t->usr1);
        $t->assert_sql_by_id($sc_lan, $src);
        $t->assert_sql_by_name($sc_lan, $src);
        $test_name = 'a source in a language has an own statement';
        $sc_lan->reset(sql_db::POSTGRES);
        $qp = $src->load_sql_by_id($sc_lan, $src->id());
        $t->assert_text_contains($test_name, $qp->name, sql_creator::SEP . sql_creator::LAN);
        // negative: the default language builds the statement of today
        $test_name = 'a source in the default language reads as before';
        $sc->reset(sql_db::POSTGRES);
        $qp = $src->load_sql_by_id($sc, $src->id());
        $t->assert_text_not_contains($test_name, $qp->name, sql_creator::SEP . sql_creator::LAN);

        $t->subheader($ts . 'sql write of a translation');
        $src = $t_src->source_reserved();
        $trl = new translation(languages::TRANSLATE_ID);
        $trl->name = sources::SYSTEM_TEST_ADD . ' ' . languages::TRANSLATE;
        $trl_chg = clone $trl;
        $trl_chg->description = sources::SYSTEM_TEST_ADD_COM . ' ' . languages::TRANSLATE;
        $t->assert_sql_translation($src->translation_object($trl), $src->translation_object($trl_chg));
        $test_name = 'a source has texts to translate';
        $t->assert_true($test_name, $src->is_translatable());
        $test_name = 'the delete of a source removes its translations';
        $sc->reset(sql_db::POSTGRES);
        $qp = $src->sql_delete($sc, $msg, new sql_type_list([sql_type::LOG]));
        $t->assert_text_contains($test_name, $qp->sql, language::FLD_ID . ' <> ' . languages::DEFAULT_ID);
        $msg->reset();

        $t->subheader($ts . 'im- and export of a translation');
        $imp_msg = new user_message($t->usr1);
        $trl_json = [languages::TRANSLATE => [json_fields::DESCRIPTION => $trl_chg->description]];
        $test_name = 'the import reads the translation of a source';
        $src_in = new source($t->usr1);
        $src_in->import_mapper([json_fields::NAME => sources::SYSTEM_TEST_ADD, json_fields::TRANSLATIONS => $trl_json], $imp_msg);
        $t->assert($test_name, $src_in->trl_lst?->get(languages::TRANSLATE_ID)?->description, $trl_chg->description);
        $test_name = '... which the export writes';
        $exp = $src_in->export_json($imp_msg, [], false);
        $t->assert($test_name, $exp[json_fields::TRANSLATIONS] ?? [], $trl_json);
        // negative: a source without translations in the import keeps the translations of the database
        $test_name = 'a source imported without translations keeps the ones of the database';
        $src_in = new source($t->usr1);
        $src_in->import_mapper([json_fields::NAME => sources::SYSTEM_TEST_ADD], $imp_msg);
        $t->assert_null($test_name, $src_in->trl_lst);
        $test_name = '... and the export writes none';
        $exp = $src_in->export_json($imp_msg, [], false);
        $t->assert_key_not_exists($test_name, json_fields::TRANSLATIONS, $exp);
        $t->assert_msg($ts . 'the im- and export of a translation has no message', $imp_msg);

        $t->subheader($ts . 'row mapper');

        $test_name = 'the default view of a row is mapped';
        // TODO Prio 1 use test_sources function and row mapper function
        $db_row = [
            source_fields::FLD_ID => sources::BFS_ID,
            sql_db::TBL_USER_PREFIX . source_fields::FLD_ID => null,
            user_db::FLD_ID => $t->usr1->id(),
            source_fields::FLD_NAME => sources::BFS,
            fields::FLD_DESCRIPTION => sources::BFS_COM,
            source_fields::FLD_TYPE => null,
            fields::FLD_VIEW => views::SOURCE_ID,
            fields::FLD_URL => sources::BFS_ULR,
            fields::FLD_DOI => null,
            fields::FLD_CODE_ID => null,
            fields::FLD_USAGE => null,
            fields::FLD_EXCLUDED => null,
            fields::FLD_SHARE => null,
            fields::FLD_PROTECT => null,
        ];
        $src = new source($t->usr1);
        $src->row_mapper_sandbox($db_row, $msg);
        $t->assert($test_name, $src->get_view_id(), views::SOURCE_ID);
        $test_name = 'a row without a default view leaves the view empty';
        $db_row[fields::FLD_VIEW] = null;
        $src = new source($t->usr1);
        $src->row_mapper_sandbox($db_row, $msg);
        $t->assert($test_name, $src->get_view_id(), 0);
        // the chain of the typed and code id mappers returns $msg->is_ok(), so a found row is mapped
        $test_name = 'a found row is mapped';
        $src = new source($t->usr1);
        $mapped = $src->row_mapper_sandbox($db_row, $msg);
        $t->assert_true($test_name, $mapped);
        $test_name = 'a missing row is not mapped';
        $src = new source($t->usr1);
        $mapped = $src->row_mapper_sandbox(null, $msg);
        $t->assert_false($test_name, $mapped);
        // the caller maps only a found row, so a missing row is a problem of the program
        $test_name = '... and is reported';
        $exp_msg = new user_message();
        $exp_msg->add(msg_id::DB_ROW_ID_MISSING, [
            msg_id::VAR_CLASS_NAME => library::class_to_name_translated(source::class),
            msg_id::VAR_NAME => source_fields::FLD_ID,
        ]);
        $t->assert_msg_false($test_name, $msg, $exp_msg->text());

        $t->subheader($ts . 'base object handling');
        $src = $t_src->source_filled();
        $t->assert_reset($src);

        $t->subheader($ts . 'same name with another link');
        $test_name = 'a new source with the name and url of an existing one is the same';
        $src = $t_src->source_reserved();
        $src_new = $t_src->source_reserved();
        $src_new->id = 0;
        $t->assert($test_name, $src_new->is_same($src), true);
        $test_name = 'a new source with the name but another url is similar';
        $src_new = $t_src->source_reserved_other_url();
        $t->assert($test_name, $src_new->is_similar($src), true);
        $test_name = '... but not the same, so the save must not merge it';
        $t->assert($test_name, $src_new->is_same($src), false);
        $test_name = 'a new source with the name but without a url is the same, because the url is filled up';
        $src_new->url = null;
        $t->assert($test_name, $src_new->is_same($src), true);
        $test_name = 'a new source with the name but another doi is not the same';
        $src = $t_src->source_filled_included();
        $src_new = $t_src->source_filled_other_doi();
        $t->assert($test_name, $src_new->is_same($src), false);
        $test_name = 'a doi that differs only in the letter case is the same, because a doi is case-insensitive';
        $src_new->doi = strtoupper(sources::TEST_DOI);
        $t->assert($test_name, $src_new->is_same($src), true);

        $t->subheader($ts . 'api');
        $src = $t_src->source_reserved();
        $t->assert_api_json($src);
        $db_con = new sql_db();
        $src->set_code_id_db(sources::SIB_CODE);
        $t->assert_api_msg($db_con, $src, $msg);

        $t->subheader($ts . 'api mapper');

        // the frontend sends the source as api json, so the mapper must take the url of it
        $test_name = 'the api mapper sets the url of a source';
        $src_map = new source($t->usr1);
        $src_map->api_mapper($t_src->source_filled_included()->api_json_array([], $msg), $msg);
        $t->assert($test_name, $src_map->url, sources::BFS_ULR);
        $msg->reset();

        // the api sends a zero view id if no default view is selected, which must not set a view
        $test_name = 'the api mapper ignores a default view id of zero';
        $src_map->api_mapper([json_fields::ID => sources::BFS_ID, json_fields::VIEW => 0], $msg);
        $t->assert($test_name, $src_map->get_view_id(), 0);
        $msg->reset();

        $t->subheader($ts . 'api json array');
        // a source sends the url and the doi
        $test_name = 'the url of a source';
        $src = $t_src->source_filled_included();
        $vars = $src->api_json_array([], $msg);
        $t->assert($test_name, $vars[json_fields::URL] ?? '', sources::BFS_ULR);
        $t->assert($test_name, $vars[json_fields::DOI] ?? '', sources::TEST_DOI);
        $msg->reset();

        // the default view is sent by its id, so that the edit form can preselect it
        $test_name = 'the default view of a source';
        $src = $t_src->source_filled_included();
        $vars = $src->api_json_array([], $msg);
        $t->assert($test_name, $vars[json_fields::VIEW] ?? 0, views::SOURCE_ID);
        $msg->reset();

        // negative: a source without a default view sends no view
        $test_name = 'no default view of a source without view';
        $src = $t_src->source_reserved();
        $vars = $src->api_json_array([], $msg);
        $t->assert_key_not_exists($test_name, json_fields::VIEW, $vars);
        $msg->reset();

        // with the test mode an excluded source sends all fields
        $test_name = 'the url of an excluded source in test mode';
        $src = $t_src->source_filled();
        $vars = $src->api_json_array([api_types::TEST_MODE], $msg);
        $t->assert($test_name, $vars[json_fields::URL] ?? '', sources::BFS_ULR);
        $msg->reset();

        // negative: an excluded source sends only the id and the excluded flag
        $test_name = 'an excluded source sends only the id';
        $src = $t_src->source_filled();
        $vars = $src->api_json_array([api_types::WITH_EXCLUDED_ID], $msg);
        $t->assert($test_name, $vars, [json_fields::ID => sources::BFS_ID, json_fields::EXCLUDED => true]);
        $msg->reset();

        // negative: without any flag an excluded source sends nothing
        $test_name = 'an excluded source sends nothing';
        $src = $t_src->source_filled();
        $vars = $src->api_json_array([], $msg);
        $t->assert($test_name, $vars, []);
        $msg->reset();

        $t->subheader($ts . 'frontend');
        $src = $t_src->source_reserved();
        $t->assert_api_to_ui($src, new source_ui());

        $test_name = 'the doi of a source creates the url to doi.org';
        $src_ui = new source_ui($t_src->source_filled_included()->api_json());
        $t->assert($test_name, $src_ui->doi_url(), def::LINK_DOI . sources::TEST_DOI);

        $test_name = 'a source without doi has no doi url';
        $src_ui = new source_ui($t_src->source_reserved()->api_json());
        $t->assert_null($test_name, $src_ui->doi_url());

        $ui = new ui_base();
        $test_name = 'the doi of a source is shown as a link to doi.org';
        $src_ui = new source_ui($t_src->source_filled_included()->api_json());
        $t->assert($test_name, $ui->source_doi_link($src_ui),
            '<a href="' . def::LINK_DOI . sources::TEST_DOI . '">' . sources::TEST_DOI . '</a>');

        $test_name = 'a source without doi shows no doi link';
        $src_ui = new source_ui($t_src->source_reserved()->api_json());
        $t->assert($test_name, $ui->source_doi_link($src_ui), '');

        // for sources the code id is a user changeable field, but a code id is only shown to
        // an admin or a developer and only a developer gets the input field, because only a
        // profile that passes the backend can_set_code_id may change it
        global $ui_sys;
        $form = new system_form();
        $t_usr = new test_users($t);
        // source_admin carries the code id, because a source without one renders an empty field
        $src_ui = new source_ui($t_src->source_admin()->api_json());
        // remember the session user so the changed global can be restored after the checks
        $usr_keep = $ui_sys->usr ?? null;
        $test_name = 'a developer sees the code id input field of a source';
        $ui_sys->usr = new user_ui($t->usr_dev->api_json());
        $t->assert_text_contains($test_name, $form->form_field_code_id($src_ui), url_var::CODE_ID);
        $test_name = 'an admin sees the code id of a source as read only text';
        $ui_sys->usr = new user_ui($t->usr_admin->api_json());
        $admin_html = $form->form_field_code_id($src_ui);
        $t->assert_text_contains($test_name, $admin_html, sources::SIB_CODE);
        $test_name = 'an admin gets no code id input field';
        $t->assert_false($test_name, str_contains($admin_html, 'name="' . url_var::CODE_ID . '"'));
        $test_name = 'a normal user does not see the code id of a source';
        $ui_sys->usr = new user_ui($t_usr->user_sys_normal()->api_json());
        $t->assert($test_name, $form->form_field_code_id($src_ui), '');
        $test_name = 'a test profile user does not see the code id, so the view snapshots stay clean';
        $ui_sys->usr = new user_ui($t->usr1->api_json());
        $t->assert($test_name, $form->form_field_code_id($src_ui), '');
        $ui_sys->usr = $usr_keep;
        // the confirm check mirrors the backend permission, so an orange warning is
        // shown on the edit view instead of a refused save
        $test_name = 'a code id change of a normal user is refused at the confirm check';
        $chk_msg = new user_message_ui();
        $chk_msg->usr = new user_ui($t_usr->user_sys_normal()->api_json());
        $t->assert_false($test_name, $src_ui->input_valid($chk_msg, url_var::CRUD_UPDATE,
            [url_var::CODE_ID => 'changed', url_var::PRE . url_var::CODE_ID => sources::SIB_CODE]));
        $test_name = 'a code id change of a developer passes the confirm check';
        $chk_msg = new user_message_ui();
        $chk_msg->usr = new user_ui($t->usr_dev->api_json());
        $t->assert_true($test_name, $src_ui->input_valid($chk_msg, url_var::CRUD_UPDATE,
            [url_var::CODE_ID => 'changed', url_var::PRE . url_var::CODE_ID => sources::SIB_CODE]));

        $t->subheader($ts . 'import and export');
        $t->assert_ex_and_import($t_src->source(), $t->usr_system);
        $t->assert_ex_and_import($t_src->source_filled(), $t->usr_system);
        $json_file = 'unit/ref/bipm.json';
        $t->assert_json_file(new source($t->usr1), $json_file);

        // the url of a source is exported
        $test_name = 'export url';
        $src = $t_src->source();
        $exp = $src->export_json($msg, [], false);
        $t->assert($test_name, $exp[json_fields::URL], sources::BFS_ULR);
        $msg->reset();

        // negative: a source without url exports no url
        $test_name = 'export no url';
        $src = $t_src->source_ref();
        $exp = $src->export_json($msg, [], false);
        $t->assert_key_not_exists($test_name, json_fields::URL, $exp);
        $msg->reset();

        // the doi of a source is exported
        $test_name = 'export doi';
        $src = $t_src->source_filled_included();
        $exp = $src->export_json($msg, [], false);
        $t->assert($test_name, $exp[json_fields::DOI], sources::TEST_DOI);
        $msg->reset();

        // negative: a source without doi exports no doi
        $test_name = 'export no doi';
        $src = $t_src->source();
        $exp = $src->export_json($msg, [], false);
        $t->assert_key_not_exists($test_name, json_fields::DOI, $exp);
        $msg->reset();

        // the default view is exported by its name, because the id differs between pods
        $test_name = 'export view name';
        $src = $t_src->source_filled_included();
        $exp = $src->export_json($msg, [], false);
        $t->assert($test_name, $exp[json_fields::VIEW], views::SOURCE_NAME);
        $msg->reset();

        // negative: a source without default view exports no view
        $test_name = 'export no view';
        $src = $t_src->source_reserved();
        $exp = $src->export_json($msg, [], false);
        $t->assert_key_not_exists($test_name, json_fields::VIEW, $exp);
        $msg->reset();


        // start the test section (ts)
        $ts = 'unit source type ';
        $t->header($ts);

        $t->subheader($ts . 'type sql read');
        $source_type_list = new source_type_list();
        $t->assert_sql_all($sc, $source_type_list);

    }

}

