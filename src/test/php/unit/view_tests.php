<?php

/*

    test/unit/view_tests.php - unit testing of the view functions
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

use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type_list;
use Zukunft\ZukunftCom\main\php\cfg\export\export_type;
use Zukunft\ZukunftCom\main\php\cfg\helper\data_object;
use Zukunft\ZukunftCom\main\php\cfg\language\language;
use Zukunft\ZukunftCom\main\php\cfg\language\translation;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\view\view;
use Zukunft\ZukunftCom\main\php\cfg\view\view_list;
use Zukunft\ZukunftCom\main\php\cfg\view\view_relation;
use Zukunft\ZukunftCom\main\php\cfg\view\view_relation_list;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\types\api_types;
use Zukunft\ZukunftCom\main\php\shared\types\protection_types;
use Zukunft\ZukunftCom\main\php\shared\types\view_relation_types;
use Zukunft\ZukunftCom\main\php\shared\types\view_styles;
use Zukunft\ZukunftCom\main\php\shared\types\view_types;
use Zukunft\ZukunftCom\main\php\web\component\execute\system_form;
use Zukunft\ZukunftCom\main\php\web\user\user as user_ui;
use Zukunft\ZukunftCom\main\php\web\user\user_message as user_message_ui;
use Zukunft\ZukunftCom\main\php\web\view\view as view_ui;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\shared\const\components;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\const\fields\view_fields;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;
use Zukunft\ZukunftCom\test\php\create\test_components;
use Zukunft\ZukunftCom\test\php\create\test_const;
use Zukunft\ZukunftCom\test\php\create\test_figures;
use Zukunft\ZukunftCom\test\php\create\test_terms;
use Zukunft\ZukunftCom\test\php\create\test_users;
use Zukunft\ZukunftCom\test\php\create\test_values;
use Zukunft\ZukunftCom\test\php\create\test_views;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;

class view_tests
{
    function run(test_cleanup $t): void
    {


        // init
        $sc = new sql_creator();
        $t_msk = new test_views($t);
        $t_trm = new test_terms($t);
        $t->name = 'view->';
        $t->resource_path = 'db/view/';

        // start the test section (ts)
        $ts = 'unit view ';
        $t->header($ts);

        $t->subheader($ts . 'sql setup');
        $msk = $t_msk->view();
        $t->assert_sql_table_create($msk);
        $t->assert_sql_index_create($msk);
        $t->assert_sql_foreign_key_create($msk);

        $t->subheader($ts . 'sql read');
        $msk = new view($t->usr1);
        $t->assert_sql_by_id($sc, $msk);
        $t->assert_sql_by_name($sc, $msk);
        $t->assert_sql_by_code_id($sc, $msk);
        $t->assert_sql_by_term($sc, $msk, $t_trm->term());

        // the texts in the language of the request (docs/llm/dev-log/2026-12-08_language_L3b.md)
        $t->subheader($ts . 'sql read in a language');
        $sc_lan = new sql_creator();
        $sc_lan->set_language(languages::TRANSLATE_ID);
        $lan_ext = sql_creator::SEP . sql_creator::LAN;
        $msk = new view($t->usr1);
        $t->assert_sql_by_id($sc_lan, $msk);
        $t->assert_sql_by_name($sc_lan, $msk);
        $test_name = 'a view in a language has an own statement';
        $sc_lan->reset(sql_db::POSTGRES);
        $qp = $msk->load_sql_by_id($sc_lan, $msk->id());
        $t->assert_text_contains($test_name, $qp->name, $lan_ext);
        $test_name = '... that says if the name has been found in the language';
        $t->assert_text_contains($test_name, $qp->sql, view_fields::FLD_NAME . sql_creator::FLD_EXT_TRANSLATED);
        // negative: the default language builds the statement of today
        $test_name = 'a view in the default language reads as before';
        $sc_def = new sql_creator();
        $sc_def->set_language(languages::DEFAULT_ID);
        $qp_def = $msk->load_sql_by_id($sc_def, $msk->id());
        $sc->reset(sql_db::POSTGRES);
        $qp = $msk->load_sql_by_id($sc, $msk->id());
        $t->assert($test_name, $qp_def->sql, $qp->sql);
        $test_name = '... with the name of today';
        $t->assert($test_name, $qp_def->name, $qp->name);
        // the user that most users follow, which is the next owner, is chosen by the rows of the default language,
        // because a translation alone does not use the view (docs/llm/dev-log/2026-12-08_language_L3c.md "Open")
        $msk = $t_msk->view_added();
        $t->assert_sql_median_user($sc, $msk);
        $test_name = 'the next owner of a view is chosen by the rows of the default language';
        $sc->reset(sql_db::POSTGRES);
        $qp = $msk->load_sql_median_user($sc);
        $t->assert_text_contains($test_name, $qp->sql, language::FLD_ID . ' = ' . languages::DEFAULT_ID);
        // negative: a class whose user table has no language reads every row
        $test_name = '... but the next owner of a value by all rows';
        $sc->reset(sql_db::POSTGRES);
        $qp = new test_values($t)->value_pi()->load_sql_median_user($sc);
        $t->assert_text_not_contains($test_name, $qp->sql, language::FLD_ID);

        $t->subheader($ts . 'sql read standard and user changes by id');
        $msk = new view($t->usr1);
        $msk->id = 2;
        //$t->assert_load_sql($db_con, $msk);
        $t->assert_sql_standard($sc, $msk);
        $t->assert_sql_user_changes($sc, $msk);
        // the same two queries for many objects at once, which the user page uses to read the
        // standard values and the other users of all changed objects of one type with one query
        $t->assert_sql_standard_by_ids($sc, $msk);
        $t->assert_sql_changing_users_by_ids($sc, $msk);

        $t->subheader($ts . 'sql read standard and user changes by name');
        $msk = new view($t->usr1);
        $msk->set_name(views::START_NAME);
        //$t->assert_load_sql($db_con, $msk);
        $t->assert_sql_standard_by_name($sc, $msk);

        $t->subheader($ts . 'sql write insert');
        $msk = $t_msk->view_added();
        $t->assert_sql_insert($sc, $msk);
        $t->assert_sql_insert($sc, $msk, [sql_type::USER]);
        $t->assert_sql_insert($sc, $msk, [sql_type::LOG, sql_type::USER]);
        $msk = $t_msk->view_code_id(); // a view with a code_id as it might be imported
        $t->assert_sql_insert($sc, $msk, [sql_type::LOG]);
        $msk = $t_msk->view_filled();
        $t->assert_sql_insert($sc, $msk, [sql_type::LOG]);
        $msk = $t_msk->view_incomplete();
        $t->assert_sql_insert_fail($sc, $msk, [sql_type::LOG]);

        $t->subheader($ts . 'sql write update');
        $msk = $t_msk->view_added();
        $msk_renamed = $msk->cloned(views::TEST_RENAMED_NAME);
        $t->assert_sql_update($sc, $msk_renamed, $msk);
        $t->assert_sql_update($sc, $msk_renamed, $msk, [sql_type::USER]);
        $msk_renamed_admin = $msk->cloned(views::TEST_RENAMED_NAME);
        $msk_renamed_admin->set_protection_by_code_id(protection_types::ADMIN);
        $t->assert_sql_update($sc, $msk_renamed_admin, $msk, [sql_type::LOG]);
        $t->assert_sql_update($sc, $msk_renamed, $msk, [sql_type::LOG, sql_type::USER]);

        $t->subheader($ts . 'sql write delete');
        $t->assert_sql_delete($sc, $msk, [sql_type::USER]);
        // is covered already by the horizontal tests, also without log, because an object with translations is always
        // deleted with log (sandbox::sql_delete), so a second test object would write another version of the fixture
        //$t->assert_sql_delete($sc, $msk, [sql_type::LOG]);
        $t->assert_sql_delete($sc, $msk, [sql_type::LOG, sql_type::USER]);
        $t->assert_sql_delete($sc, $msk, [sql_type::EXCLUDE]);
        $t->assert_sql_delete($sc, $msk, [sql_type::USER, sql_type::EXCLUDE]);

        // a translation is the user row of its language with the language in the change log, written by the
        // code that all translated objects share (docs/llm/dev-log/2026-12-08_language_L3b.md)
        // an own sql creator, because a write sets the language of the creator to the one of the object
        $t->subheader($ts . 'sql write of a translation');
        $sc_trl = new sql_creator();
        $msg_trl = new user_message($t->usr1);
        $msk = $t_msk->view_added();
        $name_de = $msk->name() . ' ' . languages::TRANSLATE;
        $trl = new translation(languages::TRANSLATE_ID);
        $trl->name = $name_de;
        $msk_de = $msk->translation_object($trl);
        $t->assert_sql_insert($sc_trl, $msk_de, [sql_type::LOG, sql_type::USER]);
        $trl_chg = clone $trl;
        $trl_chg->description = views::TEST_ADD_COM . ' ' . languages::TRANSLATE;
        $msk_de_chg = $msk->translation_object($trl_chg);
        $t->assert_sql_update($sc_trl, $msk_de_chg, $msk_de, [sql_type::LOG, sql_type::USER]);
        $t->assert_sql_delete($sc_trl, $msk_de, [sql_type::LOG, sql_type::USER]);
        $test_name = 'the translations of all users of a view are loaded together';
        $sc_trl->reset(sql_db::POSTGRES);
        $t->assert_qp($msk->load_sql_translations($sc_trl), $sc_trl->db_type, $test_name);
        $sc_trl->reset(sql_db::MYSQL);
        $t->assert_qp($msk->load_sql_translations($sc_trl), $sc_trl->db_type, $test_name);
        $test_name = 'the delete of a view removes its translations';
        $sc_trl->reset(sql_db::POSTGRES);
        $qp = $msk->sql_delete($sc_trl, $msg_trl, new sql_type_list([sql_type::LOG]));
        $t->assert_text_contains($test_name, $qp->sql, language::FLD_ID . ' <> ' . languages::DEFAULT_ID);
        $test_name = 'a view has texts to translate';
        $t->assert_true($test_name, $msk->is_translatable());
        // a view relation has the description as its text to translate (docs/llm/dev-log/2026-12-09_language_L4a.md)
        $test_name = 'a view relation has a description to translate';
        $mrl = $t_msk->view_relation();
        $t->assert_true($test_name, $mrl->is_translatable());
        $test_name = '... so its delete removes its translations';
        $sc_trl->reset(sql_db::POSTGRES);
        $qp = $mrl->sql_delete($sc_trl, $msg_trl, new sql_type_list([sql_type::LOG]));
        $t->assert_text_contains($test_name, $qp->sql, language::FLD_ID . ' <> ' . languages::DEFAULT_ID);
        $trl_mrl = new translation(languages::TRANSLATE_ID);
        $trl_mrl->description = views::TEST_ADD_COM . ' ' . languages::TRANSLATE;
        $trl_mrl_chg = clone $trl_mrl;
        $trl_mrl_chg->description .= ' 2';
        $t->assert_sql_translation($mrl->translation_object($trl_mrl), $mrl->translation_object($trl_mrl_chg));
        $sc_lan->reset(sql_db::POSTGRES);
        $t->assert_sql_by_id($sc_lan, new view_relation($t->usr1));
        // negative: a link without the language in the key of its user table has no translation
        $test_name = 'a component link has no texts to translate';
        $cmp_lnk = new test_components($t)->component_link();
        $t->assert_false($test_name, $cmp_lnk->is_translatable());
        $test_name = '... so its delete removes no translation';
        $sc_trl->reset(sql_db::POSTGRES);
        $qp = $cmp_lnk->sql_delete($sc_trl, $msg_trl, new sql_type_list([sql_type::LOG]));
        $t->assert_text_not_contains($test_name, $qp->sql, language::FLD_ID . ' <> ' . languages::DEFAULT_ID);
        $msg_trl->reset();

        $test_name = 'the import reads the translation of a view';
        $msk_in = new view($t->usr1);
        $msk_in->import_mapper([
            json_fields::NAME => views::TEST_ADD_NAME,
            json_fields::TRANSLATIONS => [languages::TRANSLATE => [json_fields::NAME => $name_de]]
        ], $msg_trl);
        $t->assert($test_name, $msk_in->trl_lst?->get(languages::TRANSLATE_ID)?->name, $name_de);
        $msg_trl->reset();
        // negative: a view without translations in the import keeps the translations of the database
        $test_name = 'a view imported without translations keeps the ones of the database';
        $msk_in = new view($t->usr1);
        $msk_in->import_mapper([json_fields::NAME => views::TEST_ADD_NAME], $msg_trl);
        $t->assert_true($test_name, $msk_in->trl_lst === null);
        $msg_trl->reset();

        $t->subheader($ts . 'base object handling');
        $msk = $t_msk->view_filled();
        $t->assert_reset($msk);

        $t->subheader($ts . 'api');
        $msk = $t_msk->view_filled();
        // remove the code id for the api compare test because the code id should not be updated over the api
        $msk->set_code_id_db(null);
        $t->assert_api_json($msk);
        $msk = $t_msk->view_protected();
        $t->assert_api($msk);
        $t->assert_api_to_ui($msk, new view_ui());

        // the edit menu of the navbar offers the editor of a view, so the api sends its id
        $test_name = 'the api of a view with an editor sends the editor id';
        $msg = new user_message($t->usr1);
        $msk = $t_msk->view_table();
        $msk->editor_id = views::TABLE_EDITOR_ID;
        $t->assert($test_name, $msk->api_json_array([], $msg)[json_fields::EDITOR_ID] ?? null, views::TABLE_EDITOR_ID);
        $test_name = '... which the frontend view gets';
        $t->assert($test_name, new view_ui($msk->api_json())->editor_id, views::TABLE_EDITOR_ID);
        $test_name = 'a view without an editor sends no editor id';
        $msk = $t_msk->view_table();
        $msk_json = $msk->api_json_array([], $msg);
        $t->assert_key_not_exists($test_name, json_fields::EDITOR_ID, $msk_json);
        $test_name = '... so the frontend view has none';
        $t->assert_null($test_name, new view_ui($msk->api_json())->editor_id);

        // the view add and edit form has a code id field like the source and the component form,
        // but a code id is only shown to an admin or a developer and only a developer gets the
        // input field, because only a profile that passes the backend can_set_code_id may change it
        global $ui_sys;
        $form = new system_form();
        $t_usr = new test_users($t);
        // view_filled_included carries the code id, because a view without one renders an empty field
        $msk_ui = new view_ui($t_msk->view_filled_included()->api_json());
        // remember the session user so the changed global can be restored after the checks
        $usr_keep = $ui_sys->usr ?? null;
        $test_name = 'a developer sees the code id input field of a view';
        $ui_sys->usr = new user_ui($t->usr_dev->api_json());
        $t->assert_text_contains($test_name, $form->form_field_code_id($msk_ui),
            'name="' . url_var::CODE_ID . '"');
        $test_name = 'an admin sees the code id of a view as read only text';
        $ui_sys->usr = new user_ui($t->usr_admin->api_json());
        $admin_html = $form->form_field_code_id($msk_ui);
        $t->assert_text_contains($test_name, $admin_html, views::START_CODE);
        $test_name = 'an admin gets no code id input field';
        $t->assert_false($test_name, str_contains($admin_html, 'name="' . url_var::CODE_ID . '"'));
        $test_name = 'a normal user does not see the code id of a view';
        $ui_sys->usr = new user_ui($t_usr->user_sys_normal()->api_json());
        $t->assert($test_name, $form->form_field_code_id($msk_ui), '');
        $test_name = 'a test profile user does not see the code id, so the view snapshots stay clean';
        $ui_sys->usr = new user_ui($t->usr1->api_json());
        $t->assert($test_name, $form->form_field_code_id($msk_ui), '');
        $ui_sys->usr = $usr_keep;

        // the posted code id is mapped by web/sandbox/sandbox_code_id, so the view needs no
        // mapper of its own, unlike the code id of the source and the component before
        $test_name = 'the code id posted by the view form is mapped onto the view';
        $msk_posted = new view_ui();
        $msk_posted->url_mapper([url_var::CODE_ID => views::START_CODE], new user_message_ui());
        $t->assert($test_name, $msk_posted->code_id, views::START_CODE);
        $test_name = 'an emptied code id field of the view form clears the code id';
        $msk_posted->url_mapper([url_var::CODE_ID => ''], new user_message_ui());
        $t->assert_true($test_name, $msk_posted->code_id === null);

        $t->subheader($ts . 'api mapper');

        // the frontend sends the view as api json, so the mapper must take the name of it
        $test_name = 'the api mapper sets the name of a view';
        $msg = new user_message($t->usr1);
        $msk_map = new view($t->usr1);
        $msk_map->api_mapper($t_msk->view_filled_included()->api_json_array([], $msg), $msg);
        $t->assert($test_name, $msk_map->name(), views::START_NAME);
        $msg->reset();

        // a normal user must not plant a system code id via the api
        $test_name = 'the api mapper refuses the view code id of a normal user';
        $usr_msg_map = new user_message($t->usr_normal);
        $api_json = [json_fields::ID => views::START_ID, json_fields::CODE_ID => views::START_CODE];
        $t->assert_false($test_name, $msk_map->api_mapper($api_json, $usr_msg_map));
        $usr_msg_map->reset();

        $t->subheader($ts . 'base view of a change mask');
        $test_name = 'the word edit mask shows the word view';
        $t->assert($test_name, new views()->system_to_base(views::WORD_EDIT), views::WORD);
        $test_name = 'a view that is no change mask has no base view';
        $t->assert($test_name, new views()->system_to_base(views::WORD), '');

        // the edit view of an object is selected by its class
        $test_name = 'class_to_edit of a view';
        $result = new views()->class_to_edit(view::class);
        $t->assert($test_name, $result, views::VIEW_EDIT);

        // negative: a list has no edit view
        $test_name = 'class_to_edit of a view list';
        $result = new views()->class_to_edit(view_list::class);
        $t->assert($test_name, $result, '');

        $t->subheader($ts . 'with components api');
        $msk = $t_msk->view_with_components();
        $t->assert_api($msk, 'view_with_component_id');
        $msk = $t_msk->view_with_components();
        $t->assert_api($msk, 'view_with_components', [api_types::INCL_COMPONENTS]);
        $msk = $t_msk->view_with_components();
        $t->assert_api($msk, 'view_with_component_details', [api_types::INCL_COMPONENTS, api_types::LINK_DETAILS]);
        $t->assert_api_to_ui($msk, new view_ui());

        $t->subheader($ts . 'api json array');

        // the style of a view is sent if it is set
        $test_name = 'style';
        $msk = $t_msk->view_filled_included();
        $vars = $msk->api_json_array([], $msg);
        $t->assert($test_name, $vars[json_fields::STYLE] ?? null, view_styles::COL_SM_4_ID);
        $msg->reset();

        // negative: a view without a style sends no style
        $test_name = 'no style';
        $msk = $t_msk->view();
        $vars = $msk->api_json_array([], $msg);
        $t->assert_key_not_exists($test_name, json_fields::STYLE, $vars);
        $msg->reset();

        // the component links of a view are sent if the view has them
        $test_name = 'components';
        $msk = $t_msk->view_with_components();
        $vars = $msk->api_json_array([], $msg);
        $first_lnk = $vars[json_fields::COMPONENTS][0];
        $t->assert($test_name, $first_lnk[json_fields::ID], components::WORD_ID);
        $msg->reset();

        // negative: a view without component links sends no components
        $test_name = 'no components';
        $msk = $t_msk->view();
        $vars = $msk->api_json_array([], $msg);
        $t->assert_key_not_exists($test_name, json_fields::COMPONENTS, $vars);
        $msg->reset();

        // an excluded view is sent only with its id and the excluded flag if the ids are requested
        $test_name = 'excluded with id';
        $msk = $t_msk->view_filled();
        $vars = $msk->api_json_array([api_types::WITH_EXCLUDED_ID], $msg);
        $t->assert($test_name, $vars, [json_fields::ID => views::START_ID, json_fields::EXCLUDED => true]);
        $msg->reset();

        // negative: an excluded view is not sent at all without the excluded id request
        $test_name = 'excluded';
        $msk = $t_msk->view_filled();
        $vars = $msk->api_json_array([], $msg);
        $t->assert($test_name, $vars, []);
        $msg->reset();

        $t->subheader($ts . 'export');

        // the type of a view is exported by its code id if it is not the default type
        $test_name = 'export type';
        $msk = $t_msk->view_filled_included();
        $exp = $msk->export_json($msg, [], false);
        $t->assert($test_name, $exp[json_fields::TYPE_NAME], view_types::ENTRY);
        $msg->reset();

        // negative: the default type of a view is left out of the export
        $test_name = 'export default type';
        $msk = $t_msk->view();
        $msk->set_type(view_types::DEFAULT, $msg);
        $exp = $msk->export_json($msg, [], false);
        $t->assert_key_not_exists($test_name, json_fields::TYPE_NAME, $exp);
        $msg->reset();

        // the style of a view is exported by its code id if it is not the default style
        $test_name = 'export style';
        $msk = $t_msk->view_filled_included();
        $exp = $msk->export_json($msg, [], false);
        $t->assert($test_name, $exp[json_fields::STYLE], view_styles::COL_SM_4);
        $msg->reset();

        // negative: the default style of the view style list is left out of the export
        $test_name = 'export default style';
        $msk = $t_msk->view();
        $msk->set_style(view_styles::COL_SM_8, $msg);
        $exp = $msk->export_json($msg, [], false);
        $t->assert_key_not_exists($test_name, json_fields::STYLE, $exp);
        $msg->reset();

        // the components of a view are exported by their name without the view of the link
        $test_name = 'export components';
        $msk = $t_msk->view_with_components();
        $exp = $msk->export_json($msg, [], false);
        $cmp_lst = $exp[json_fields::COMPONENTS];
        $first_cmp = $cmp_lst[0];
        $t->assert($test_name, $first_cmp[json_fields::NAME], components::WORD_NAME);
        $test_name = 'export components without the view';
        $t->assert_key_not_exists($test_name, json_fields::VIEW, $first_cmp);
        $msg->reset();

        // negative: a view without component links exports no components
        $test_name = 'export no components';
        $msk = $t_msk->view();
        $exp = $msk->export_json($msg, [], false);
        $t->assert_key_not_exists($test_name, json_fields::COMPONENTS, $exp);
        $msg->reset();

        $t->subheader($ts . 'term assignment');

        // a term that is assigned twice, e.g. by an import file, is reported to the caller,
        // because the second assignment is dropped
        $test_name = 'a term assigned twice to a view is reported';
        $msg = new user_message($t->usr1);
        $msk = $t_msk->view();
        $trm = $t_trm->term();
        $msk->add_term($trm, $msg);
        $added = $msk->add_term($trm, $msg);
        $t->assert_false($test_name, $added);

        $test_name = 'the double assignment message names the term';
        $t->assert_text_contains($test_name, $msg->text(), $trm->name());
        $msg->reset();

        // a view can be shown for more than one term, so a second, different term is assigned
        $test_name = 'a second, different term is assigned to the view';
        $added = $msk->add_term($t_trm->term_triple(), $msg);
        $t->assert_true($test_name, $added);

        // an import assigns terms that are not yet in the database, so they are told apart by
        // their name; without that every unknown term of a view looks like the same term twice
        $test_name = 'two terms without a db id are assigned to a view';
        $msk = $t_msk->view();
        $msk->add_term($t_trm->by_name(word_names::PI), $msg);
        $added = $msk->add_term($t_trm->by_name(triple_names::EULER_NUMBER), $msg);
        $t->assert_true($test_name, $added);

        $test_name = 'the same term without a db id is reported as double';
        $added = $msk->add_term($t_trm->by_name(word_names::PI), $msg);
        $t->assert_false($test_name, $added);
        $msg->reset();

        // an assigned term that is still not in the database when the view is saved is reported,
        // but does not stop the import e.g. a term of a later import file
        $test_name = 'an assigned term that is not in the database is reported when the view is saved';
        $msk = $t_msk->view();
        $msk->add_term($t_trm->by_name(word_names::PI), $msg);
        $msk->save_term_links($msg);
        $t->assert_text_contains($test_name, $msg->text(), word_names::PI);
        $test_name = '... as an information that does not stop the import';
        $is_ok = $msg->is_ok();
        $t->assert_true($test_name, $is_ok);
        $msg->reset();

        // the import mapper takes an assigned term only from the import and never reads the database, because e.g.
        // a term of another file gets its database id before the save (view_list::set_term_links_by_db_name)
        $test_name = 'an assigned term of the import is taken from the import';
        $msk = new view($t->usr1);
        $msk_json = [json_fields::NAME => views::TEST_ADD_NAME, json_fields::ASSIGNED => [word_names::MINUTE]];
        $msk->import_mapper($msk_json, $msg, $t_trm->dto_minute_and_second());
        $lnk = $msk->trm_msk_lst->lst()[0];
        $t->assert($test_name, $lnk->term()->id_obj(), word_names::MINUTE_ID);
        // negative: a term that the import does not know keeps only its name until the save
        $test_name = '... but a term of another file keeps only its name';
        $msk_json = [json_fields::NAME => views::TEST_ADD_NAME, json_fields::ASSIGNED => [word_names::PI]];
        $msk->import_mapper($msk_json, $msg, $t_trm->dto_minute_and_second());
        $lnk = $msk->trm_msk_lst->lst()[0];
        $t->assert($test_name, $lnk->term()->name(), word_names::PI);
        $test_name = '... and no database id';
        $t->assert($test_name, $lnk->term()->id(), 0);
        $msg->reset();

        // before the save the terms of the term links get their database id by name, but a term with an id is kept
        $test_name = 'a term link with a database id keeps its term';
        $read_msg = new user_message($t->usr1);
        $read_msg->log_test_only = true;
        $msk = $t_msk->view();
        $msk->add_term($t_trm->term(), $read_msg);
        $msk->set_term_links_by_db_name($read_msg);
        $lnk = $msk->trm_msk_lst->lst()[0];
        $t->assert($test_name, $lnk->term()->id(), $t_trm->term()->id());
        // negative: no database read for a term that is complete already
        $test_name = '... without a database read';
        $t->assert($test_name, $read_msg->log_test_txt, '');
        $test_name = '... also as a view of a list';
        $msk_lst = new view_list($t->usr1);
        $msk_lst->add($msk);
        $msk_lst->set_term_links_by_db_name($read_msg);
        $t->assert($test_name, $read_msg->log_test_txt, '');


        $t->subheader($ts . 'im- and export');
        $t->assert_ex_and_import($t_msk->view(), $t->usr_system);
        $t->assert_ex_and_import($t_msk->view_filled(), $t->usr_system);
        $json_file = 'unit/view/car_costs.json';
        $t->assert_json_file(new view($t->usr1), $json_file);


        $test_name = 'view create from json string';
        $json = '{"id":1,"name":"Word","description":"the default view for words","code_id":"word"}';
        $msk_ui = new view_ui($json);
        $dsp_text = $msk_ui->name_tip();
        $target = '<span title="the default view for words" data-toggle="tooltip">Word</span>';
        $t->assert($test_name, $dsp_text, $target);

        // sql to load the view components; asserted via assert_qp like every other sql test, so
        // that the fixture is named after the prepared statement and follows the component field
        // list on its own - the hand-read file before did not and fell behind the field list
        // it is kept next to the other component queries of a view
        // (component_list_by_view_id, component_link_list_by_view_id)
        $t->resource_path = 'db/component/';
        $msk = new view($t->usr1);
        $msk->id = 2;

        // assert_qp also checks that the prepared sql name is unique
        $db_con = new sql_db();
        $db_con->db_type = sql_db::POSTGRES;
        $t->assert_qp($msk->load_components_sql($db_con), $db_con->db_type);

        // ... and the same for MySQL by replication the SQL builder statements
        $db_con->db_type = sql_db::MYSQL;
        $t->assert_qp($msk->load_components_sql($db_con), $db_con->db_type);

        // the user table of the components has one row per language since L3c, so the join reads the default one
        $test_name = 'the components of a view are joined in the default language';
        $db_con->db_type = sql_db::POSTGRES;
        $qp = $msk->load_components_sql($db_con);
        $t->assert_text_contains($test_name, $qp->sql, language::FLD_ID . ' = ' . languages::DEFAULT_ID);
        // negative: the link rows of a view have no language
        $test_name = '... but the links of the components have no language';
        $t->assert_text_not_contains($test_name, $qp->sql, sql_db::USR_TBL . '.' . language::FLD_ID);


        /*
         * view relation
         */

        // init
        $t->name = 'view_relation->';
        $t->resource_path = 'db/view_relation/';

        // start the test section (ts)
        $ts = 'unit view relation ';
        $t->header($ts);

        $t->subheader($ts . 'sql setup');
        $mrl = $t_msk->view_relation();
        $t->assert_sql_table_create($mrl);
        $t->assert_sql_index_create($mrl);
        $t->assert_sql_foreign_key_create($mrl);

        $t->subheader($ts . 'sql read');
        $mrl = new view_relation($t->usr1);
        $t->assert_sql_by_id($sc, $mrl);
        // the two queries that read many objects at once, which the user page uses to read the
        // standard values and the other users of all changed objects of one type with one query
        $t->assert_sql_standard_by_ids($sc, $mrl);
        $t->assert_sql_changing_users_by_ids($sc, $mrl);

        $t->subheader($ts . 'sql write insert');
        $mrl = $t_msk->view_relation_filled_add();
        $t->assert_sql_insert($sc, $mrl, [sql_type::LOG]);
        $t->assert_sql_insert($sc, $mrl, [sql_type::LOG, sql_type::USER]);

        $t->subheader($ts . 'sql write update');
        $mrl = $t_msk->view_relation_filled();
        $mrl_moved = clone $mrl;
        $mrl_moved->start_pos = $mrl->start_pos + 1;
        $t->assert_sql_update($sc, $mrl_moved, $mrl, [sql_type::LOG]);

        $t->subheader($ts . 'do not update a link guard');
        // the relation type of a view relation is a normal field, so only the parent and the child view identify the link
        $mrl = $t_msk->view_relation();
        $mrl_from = clone $mrl;
        $mrl_from->set_fob($t_msk->view_table());
        $mrl_to = clone $mrl;
        $mrl_to->set_tob($t_msk->view_table_editor());
        $t->assert_link_guard($sc, $mrl, ['parent view' => $mrl_from, 'child view' => $mrl_to]);

        // sql write delete is already tested in the horizontal tests
        // ... but not the logged removal of a user overwrite (sandbox::del_usr_cfg_exe)
        $t->subheader($ts . 'sql write delete');
        $mrl = $t_msk->view_relation_filled();
        $t->assert_sql_delete($sc, $mrl, [sql_type::LOG, sql_type::USER]);

        $t->subheader($ts . 'api mapper');

        // the api json of a view relation carries only the id of the parent view
        $test_name = 'the api mapper sets the parent view of a view relation';
        $mrl_map = new view_relation($t->usr1);
        $mrl_map->api_mapper($t_msk->view_relation_filled_included()->api_json_array([], $msg), $msg);
        $t->assert($test_name, $mrl_map->parent()?->id(), views::WORD_EDIT_ID);
        $msg->reset();

        // a view relation json without the parent id must not keep the parent of the previous mapping
        $test_name = 'a view relation json without a parent id leaves the parent view empty';
        $mrl_map->api_mapper([json_fields::ID => $mrl->id()], $msg);
        $t->assert_null($test_name, $mrl_map->parent()?->dsp_id());
        $msg->reset();

        $t->subheader($ts . 'api json array');

        // a view relation sends only the id of the parent and the child view by default
        $test_name = 'parent id';
        $mrl = $t_msk->view_relation();
        $vars = $mrl->api_json_array([], $msg);
        $t->assert($test_name, $vars[json_fields::PARENT_ID] ?? null, views::WORD_EDIT_ID);
        $t->assert($test_name . ' child', $vars[json_fields::CHILD_ID] ?? null, views::WORD_LOG_ID);
        $msg->reset();

        // negative: with the views included the parent view is nested instead of its id
        $test_name = 'nested parent';
        $mrl = $t_msk->view_relation();
        $vars = $mrl->api_json_array([api_types::INCL_VIEWS], $msg);
        $t->assert($test_name, $vars[json_fields::PARENT][json_fields::ID] ?? null, views::WORD_EDIT_ID);
        $t->assert_key_not_exists($test_name . ' without id', json_fields::PARENT_ID, $vars);
        $msg->reset();

        // the start position of a view relation is sent if it is set
        $test_name = 'position';
        $mrl = $t_msk->view_relation();
        $vars = $mrl->api_json_array([], $msg);
        $t->assert($test_name, $vars[json_fields::POSITION], test_const::VIEW_RELATION_POS);
        $msg->reset();

        // negative: a view relation without a start position sends no position
        $test_name = 'no position';
        $mrl = $t_msk->view_relation_add();
        $vars = $mrl->api_json_array([], $msg);
        $t->assert_key_not_exists($test_name, json_fields::POSITION, $vars);
        $msg->reset();

        // the description of a view relation is sent if it is set
        $test_name = 'description';
        $mrl = $t_msk->view_relation_filled_included();
        $vars = $mrl->api_json_array([], $msg);
        $t->assert($test_name, $vars[json_fields::DESCRIPTION], test_const::VIEW_RELATION_COM);
        $msg->reset();

        // negative: a view relation without a description sends no description
        $test_name = 'no description';
        $mrl = $t_msk->view_relation();
        $vars = $mrl->api_json_array([], $msg);
        $t->assert_key_not_exists($test_name, json_fields::DESCRIPTION, $vars);
        $msg->reset();

        $t->subheader($ts . 'export');

        // if requested the parent and the child view are exported as objects
        $test_name = 'export parent';
        $mrl = $t_msk->view_relation();
        $exp = $mrl->export_json($msg, [export_type::INCL_LINKED], false);
        $parent = $exp[json_fields::PARENT];
        $t->assert($test_name, $parent[json_fields::NAME], views::WORD_EDIT);
        $test_name = 'export child';
        $child = $exp[json_fields::CHILD];
        $t->assert($test_name, $child[json_fields::NAME], views::WORD_LOG);
        $msg->reset();
        // negative: without the request, also without the database load, only their names are exported
        $test_name = '... but only the name of the parent if the objects are not requested';
        $exp = $mrl->export_json($msg, [], false);
        $t->assert($test_name, $exp[json_fields::PARENT], views::WORD_EDIT);
        $test_name = '... and of the child';
        $t->assert($test_name, $exp[json_fields::CHILD], views::WORD_LOG);
        $msg->reset();

        // negative: a view relation without a child view exports no child view
        $test_name = 'export no child';
        $mrl = $t_msk->view_relation_incomplete();
        $exp = $mrl->export_json($msg, [export_type::INCL_LINKED], false);
        $t->assert_null($test_name, $exp[json_fields::CHILD]);
        $msg->reset();

        // the type of a view relation is exported by its code id
        $test_name = 'export type';
        $mrl = $t_msk->view_relation_editor();
        $exp = $mrl->export_json($msg, [], false);
        $t->assert($test_name, $exp[json_fields::TYPE_NAME], view_relation_types::EDITOR);
        $msg->reset();

        // the description of a view relation is exported if it is set
        $test_name = 'export description';
        $mrl = $t_msk->view_relation_filled_included();
        $exp = $mrl->export_json($msg, [], false);
        $t->assert($test_name, $exp[json_fields::DESCRIPTION], test_const::VIEW_RELATION_COM);
        $msg->reset();

        // negative: a view relation without a description exports no description
        $test_name = 'export no description';
        $mrl = $t_msk->view_relation();
        $exp = $mrl->export_json($msg, [], false);
        $t->assert_key_not_exists($test_name, json_fields::DESCRIPTION, $exp);
        $msg->reset();

        // the translations of the description like the ones of a word (docs/llm/dev-log/2026-12-09_language_L4a.md)
        $test_name = 'the import reads the translation of a view relation';
        $dto = new data_object($t->usr1);
        $dto->add_view($mrl->parent(), $msg);
        $dto->add_view($mrl->child(), $msg);
        $trl_txt = test_const::VIEW_RELATION_COM . ' ' . languages::TRANSLATE;
        $trl_json = [languages::TRANSLATE => [json_fields::DESCRIPTION => $trl_txt]];
        $mrl_json = $mrl->export_json($msg, [], false);
        $mrl_json[json_fields::TRANSLATIONS] = $trl_json;
        $mrl_in = new view_relation($t->usr1);
        $mrl_in->import_mapper($mrl_json, $msg, $dto);
        $t->assert($test_name, $mrl_in->trl_lst?->get(languages::TRANSLATE_ID)?->description, $trl_txt);
        $test_name = '... which the export writes';
        $exp = $mrl_in->export_json($msg, [], false);
        $t->assert($test_name, $exp[json_fields::TRANSLATIONS] ?? [], $trl_json);
        $t->assert_msg($test_name . ' without message', $msg);
        // negative: a view relation without translations in the import keeps the translations of the database
        $test_name = 'a view relation imported without translations keeps the ones of the database';
        unset($mrl_json[json_fields::TRANSLATIONS]);
        $mrl_in = new view_relation($t->usr1);
        $mrl_in->import_mapper($mrl_json, $msg, $dto);
        $t->assert_null($test_name, $mrl_in->trl_lst);
        $msg->reset();

        // the start position of a view relation is exported if it is set
        $test_name = 'export position';
        $mrl = $t_msk->view_relation();
        $exp = $mrl->export_json($msg, [], false);
        $t->assert($test_name, $exp[json_fields::POSITION], test_const::VIEW_RELATION_POS);
        $msg->reset();


        /*
         * view relation list
         */

        // start the test section (ts)
        $ts = 'unit view relation list ';
        $t->header($ts);

        $t->subheader($ts . 'sql');
        $mrl_lst = new view_relation_list($t->usr1);
        $this->assert_sql_by_view($t, $sc, $mrl_lst, $t_msk->view());
        $this->assert_sql_by_ids($t, $sc, $mrl_lst);
        $this->assert_sql_by_parent_ids($t, $sc, $mrl_lst);

        // without an id the query has no name, so that the caller does not send it to the database
        $test_name = 'the view relation list query of an empty id list is not prepared';
        $sc->reset(sql_db::POSTGRES);
        $t->assert($test_name, $mrl_lst->load_sql_by_ids($sc, [])->name, '');
        $test_name = '... nor of an empty parent view id list';
        $t->assert($test_name, $mrl_lst->load_sql_by_parent_ids($sc, [])->name, '');

        $test_name = 'the view relation list query of a parent view id is prepared';
        $sc->reset(sql_db::POSTGRES);
        $parent_ids = [views::TABLE_ID];
        $qp = $mrl_lst->load_sql_by_parent_ids($sc, $parent_ids);
        $t->assert_not($test_name, $qp->name, '');

        // the relations of all system views are loaded at once and each view gets its editor
        $t->subheader($ts . 'editor');
        $msg = new user_message($t->usr1);
        $mrl_lst = new view_relation_list($t->usr1);
        $mrl_lst->add_by_key($t_msk->view_relation(), false, $msg);
        $mrl_lst->add_by_key($t_msk->view_relation_editor(), false, $msg);
        $test_name = 'the editor of a view is the child of its editor relation';
        $t->assert($test_name, $mrl_lst->editor_id(views::TABLE_ID), views::TABLE_EDITOR_ID);
        $test_name = '... but a relation that adds components names no editor';
        $t->assert_null($test_name, $mrl_lst->editor_id(views::WORD_EDIT_ID));
        $test_name = '... and a view without a relation has no editor';
        $t->assert_null($test_name, $mrl_lst->editor_id(views::START_ID));

        $t->subheader($ts . 'export');

        // a view relation list exports one entry per view relation
        $test_name = 'export second relation';
        $mrl_lst = $t_msk->view_relation_list();
        $exp = $mrl_lst->export_json($msg, [], false);
        $second = $exp[1];
        $t->assert($test_name, $second[json_fields::TYPE_NAME], view_relation_types::EDITOR);
        $msg->reset();

        // negative: a view relation list exports no entry beyond its view relations
        $test_name = 'export no third relation';
        $mrl_lst = $t_msk->view_relation_list();
        $exp = $mrl_lst->export_json($msg, [], false);
        $t->assert_key_not_exists($test_name, 2, $exp);
        $msg->reset();


        /*
         * Display tests
         */

        $t->subheader($ts . 'display');

        /*
         * needs database connection
        $msk = new view_ui;
        $msk->id = 1;
        $msk->code_id = null;
        $msk->name = view::TEST_NAME_ADD;
        $msk->usr = $t->usr1;
        $wrd = new word($t->usr1);
        $wrd->set_name(word::TEST_NAME);
        $result = $msk->display($wrd, 1);
        $target = '';
        $t->assert('view->display', $result, $target);
        */

    }

    /**
     * check the SQL statement to load a db object by id
     * for all allowed SQL database dialects
     *
     * @param test_cleanup $t the test environment
     * @param sql_creator $sc a sql creator object that can be empty
     * @param view_relation_list $mrl the view relation object
     * @param view $msk the view to which the related view should be loaded
     * @return bool true if all tests are fine
     */
    function assert_sql_by_view(
        test_cleanup  $t,
        sql_creator   $sc,
        view_relation_list $mrl,
        view $msk
    ): bool
    {
        // check the Postgres query syntax
        $sc->reset(sql_db::POSTGRES);
        $qp = $mrl->load_sql_by_view($sc, $msk);
        $result = $t->assert_qp($qp, $sc->db_type);

        // ... and check the MySQL query syntax
        if ($result) {
            $sc->reset(sql_db::MYSQL);
            $qp = $mrl->load_sql_by_view($sc, $msk);
            $result = $t->assert_qp($qp, $sc->db_type);
        }
        return $result;
    }

    /**
     * check the SQL statement to load the view relations by their ids
     * for all allowed SQL database dialects
     *
     * @param test_cleanup $t the test environment
     * @param sql_creator $sc a sql creator object that can be empty
     * @param view_relation_list $mrl the view relation list object
     * @return bool true if all tests are fine
     */
    function assert_sql_by_ids(
        test_cleanup       $t,
        sql_creator        $sc,
        view_relation_list $mrl
    ): bool
    {
        // check the Postgres query syntax
        $sc->reset(sql_db::POSTGRES);
        $qp = $mrl->load_sql_by_ids($sc, [1, 2]);
        $result = $t->assert_qp($qp, $sc->db_type);

        // ... and check the MySQL query syntax
        if ($result) {
            $sc->reset(sql_db::MYSQL);
            $qp = $mrl->load_sql_by_ids($sc, [1, 2]);
            $result = $t->assert_qp($qp, $sc->db_type);
        }
        return $result;
    }

    /**
     * check the SQL statement to load the view relations of several parent views at once
     * e.g. of all system views for all allowed SQL database dialects
     *
     * @param test_cleanup $t the test environment
     * @param sql_creator $sc a sql creator object that can be empty
     * @param view_relation_list $mrl the view relation list object
     * @return bool true if all tests are fine
     */
    function assert_sql_by_parent_ids(
        test_cleanup       $t,
        sql_creator        $sc,
        view_relation_list $mrl
    ): bool
    {
        $ids = [views::TABLE_ID, views::WORD_EDIT_ID];

        // check the Postgres query syntax
        $sc->reset(sql_db::POSTGRES);
        $qp = $mrl->load_sql_by_parent_ids($sc, $ids);
        $result = $t->assert_qp($qp, $sc->db_type);

        // ... and check the MySQL query syntax
        if ($result) {
            $sc->reset(sql_db::MYSQL);
            $qp = $mrl->load_sql_by_parent_ids($sc, $ids);
            $result = $t->assert_qp($qp, $sc->db_type);
        }
        return $result;
    }

}