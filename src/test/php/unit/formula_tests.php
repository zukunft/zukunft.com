<?php

/*

    test/unit/formula.php - unit testing of the formula database and map functions
    ---------------------

    TODO Prio 2 move the sql tests to a separate class
  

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
use Zukunft\ZukunftCom\main\php\web\const\paths as html_paths;

include_once paths::MODEL_FORMULA . 'expression.php';
include_once paths::MODEL_LANGUAGE . 'translation.php';
include_once paths::MODEL_PHRASE . 'phrase_list.php';
include_once paths::MODEL_PHRASE . 'term.php';
include_once paths::MODEL_RESULT . 'result.php';
include_once paths::MODEL_RESULT . 'result_list.php';
include_once paths::MODEL_VALUE . 'value_list.php';
include_once paths::SHARED_CONST . 'chars.php';
include_once paths::SHARED_TYPES . 'verbs.php';
include_once html_paths::ELEMENT . 'element_group.php';

use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type_list;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_type;
use Zukunft\ZukunftCom\main\php\cfg\language\language;
use Zukunft\ZukunftCom\main\php\cfg\language\translation;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\cfg\phrase\term;
use Zukunft\ZukunftCom\main\php\cfg\result\result;
use Zukunft\ZukunftCom\main\php\cfg\result\result_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\value\value_list;
use Zukunft\ZukunftCom\main\php\shared\calc\phrase_kinds;
use Zukunft\ZukunftCom\main\php\shared\const\chars;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\formula_fields;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\helper\Translator;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\types\api_types;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\component\execute\system_form;
use Zukunft\ZukunftCom\main\php\web\formula\formula as formula_ui;
use Zukunft\ZukunftCom\main\php\web\user\user_message as user_message_ui;
use DateTime;
use Zukunft\ZukunftCom\test\php\const\formula_names;
use Zukunft\ZukunftCom\test\php\const\word_names;
use Zukunft\ZukunftCom\test\php\create\test_const;
use Zukunft\ZukunftCom\test\php\create\test_figures;
use Zukunft\ZukunftCom\test\php\create\test_formulas;
use Zukunft\ZukunftCom\test\php\create\test_phrases;
use Zukunft\ZukunftCom\test\php\create\test_results;
use Zukunft\ZukunftCom\test\php\create\test_terms;
use Zukunft\ZukunftCom\test\php\create\test_values;
use Zukunft\ZukunftCom\test\php\create\test_words;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;

class formula_tests
{
    function run(test_cleanup $t): void
    {


        // init
        $msg = new user_message();
        $msg_ui = new user_message_ui();
        $sc = new sql_creator();
        $t_frm = new test_formulas($t);
        $t_trm = new test_terms($t);
        $t_phr = new test_phrases($t);
        $t_wrd = new test_words($t);
        $t->name = 'formula->';
        $t->resource_path = 'db/formula/';

        // start the test section (ts)
        $ts = 'unit formula map ';
        $t->header($ts);

        $t->subheader($ts . 'sql setup');
        $frm = $t_frm->formula();
        $t->assert_sql_table_create($frm);
        $t->assert_sql_index_create($frm);
        $t->assert_sql_foreign_key_create($frm);

        $t->subheader($ts . 'sql read');
        $frm = new formula($t->usr1);
        $t->assert_sql_by_id($sc, $frm);
        $t->assert_sql_by_name($sc, $frm);

        $t->subheader($ts . 'sql read default and user changes by id');
        $frm = new formula($t->usr1);
        $frm->id = formula_names::SCALE_HOUR_ID;
        $t->assert_sql_standard($sc, $frm);
        $t->assert_sql_not_changed($sc, $frm);
        $t->assert_sql_user_changes($sc, $frm);
        // the same two queries for many objects at once, which the user page uses to read the
        // standard values and the other users of all changed objects of one type with one query
        $t->assert_sql_standard_by_ids($sc, $frm);
        $t->assert_sql_changing_users_by_ids($sc, $frm);
        $this->assert_sql_user_changes_frm($t, $frm);

        $t->subheader($ts . 'sql read default by name');
        $frm = new formula($t->usr1);
        $frm->set_name(formula_names::SCALE_MIO_EXP);
        $t->assert_sql_standard_by_name($sc, $frm);

        // the user table of a formula can hold one row per language, so the existing reads and the delete
        // of a user row use only the row of the default language (pending.md "language 1" and "language 7")
        $t->subheader($ts . 'default language');
        $sc->reset(sql_db::POSTGRES);
        $frm = $t_frm->formula();
        $lan_cond = language::FLD_ID . ' = ' . languages::DEFAULT_ID;
        $test_name = 'the user table of a formula has the language in its key';
        $t->assert_true($test_name, $sc->has_language_key(formula::class));
        $test_name = 'the user join of a formula reads the default language';
        $qp = $frm->load_sql_by_id($sc, $frm->id());
        $t->assert_text_contains($test_name, $qp->sql, sql_db::USR_TBL . '.' . $lan_cond);
        $test_name = 'the user row check of a formula reads the default language';
        $qp = $frm->load_sql_user_changes($sc);
        $t->assert_text_contains($test_name, $qp->sql, $lan_cond);
        $test_name = '... also the user sandbox read of a formula';
        $qp = $frm->load_sql_user_changes_frm($sc);
        $t->assert_text_contains($test_name, $qp->sql, $lan_cond);
        $test_name = 'the delete of the user row of a formula deletes the default language';
        $qp = $frm->sql_delete($sc, $msg, new sql_type_list([sql_type::USER]));
        $t->assert_text_contains($test_name, $qp->sql, $lan_cond);
        $msg->reset();
        // the db views of the terms of a user show a formula in the default language only
        $test_name = 'the user terms read the formula of the default language';
        $sql_view = new term($t->usr1)->sql_view($sc, new library()->class_to_name(term::class));
        $t->assert_text_contains($test_name, $sql_view, 'f.' . $lan_cond);
        // negative: the standard row is the same for all languages
        $test_name = '... but the standard row of a formula has no language';
        $qp = $frm->load_sql_standard($frm->id(), $sc);
        $t->assert_text_not_contains($test_name, $qp->sql, language::FLD_ID);

        // the texts of a formula in the language of the request with the fallback to the default language;
        // a translation row holds only the name and the description, so the formula text, the user text and the
        // latex are read from the row of the default language (docs/llm/dev-log/2026-12-09_language_L4e.md)
        $t->subheader($ts . 'sql read in a language');
        $sc_lan = new sql_creator();
        $sc_lan->set_language(languages::TRANSLATE_ID);
        $frm = new formula($t->usr1);
        $t->assert_sql_by_id($sc_lan, $frm);
        $t->assert_sql_by_name($sc_lan, $frm);
        $test_name = 'the formula text in a language is read with the fallback to the default language';
        $sc_lan->reset(sql_db::POSTGRES);
        $qp = $frm->load_sql_by_id($sc_lan, formula_names::SCALE_HOUR_ID);
        $t->assert_text_contains($test_name, $qp->sql, 'lu.' . formula_fields::FLD_FORMULA_TEXT);
        // negative: the read in the default language has no join of the rows of a language
        $test_name = '... but the read in the default language has no row of a language';
        $sc->reset(sql_db::POSTGRES);
        $qp = $frm->load_sql_by_id($sc, formula_names::SCALE_HOUR_ID);
        $t->assert_text_not_contains($test_name, $qp->sql, 'lu.' . formula_fields::FLD_FORMULA_TEXT);

        $t->subheader($ts . 'sql write insert');
        $frm = $t_frm->formula();
        $t->assert_sql_insert($sc, $frm);
        $t->assert_sql_insert($sc, $frm, [sql_type::USER]);
        $t->assert_sql_insert($sc, $frm, [sql_type::LOG, sql_type::USER]);
        $frm = $t_frm->formula_name_only();
        $t->assert_sql_insert($sc, $frm);
        $frm = $t_frm->formula_filled();
        $t->assert_sql_insert($sc, $frm, [sql_type::LOG]);
        $frm = $t_frm->formula_incomplete();
        $t->assert_sql_insert_fail($sc, $frm, [sql_type::LOG]);

        $t->subheader($ts . 'sql write update');
        $frm = $t_frm->formula_name_only();
        $frm_renamed = $frm->cloned(formula_names::SYSTEM_TEST_RENAMED);
        $t->assert_sql_update($sc, $frm_renamed, $frm);
        $t->assert_sql_update($sc, $frm_renamed, $frm, [sql_type::USER]);
        $t->assert_sql_update($sc, $frm_renamed, $frm, [sql_type::LOG]);
        $t->assert_sql_update($sc, $frm_renamed, $frm, [sql_type::LOG, sql_type::USER]);

        $t->subheader($ts . 'sql write delete');
        $t->assert_sql_delete($sc, $frm, [sql_type::USER]);
        // is covered already by the horizontal tests, also without log, because an object with translations is always
        // deleted with log (sandbox::sql_delete), so a second test object would write another version of the fixture
        //$t->assert_sql_delete($sc, $frm, [sql_type::LOG]);
        $t->assert_sql_delete($sc, $frm, [sql_type::LOG, sql_type::USER]);

        // a translation is the user row of its language with the language in the change log, written by the
        // code that all translated objects share; it holds only the name and the description of the formula
        // an own sql creator, because a write sets the language of the creator to the one of the object
        $t->subheader($ts . 'sql write of a translation');
        $sc_trl = new sql_creator();
        $msg_trl = new user_message($t->usr1);
        $frm = $t_frm->formula();
        $trl = new translation(languages::TRANSLATE_ID);
        $trl->name = $frm->name() . ' ' . languages::TRANSLATE;
        $frm_de = $frm->translation_object($trl);
        $t->assert_sql_insert($sc_trl, $frm_de, [sql_type::LOG, sql_type::USER]);
        $trl_chg = clone $trl;
        $trl_chg->description = formula_names::SCALE_TO_SEC_COM . ' ' . languages::TRANSLATE;
        $frm_de_chg = $frm->translation_object($trl_chg);
        $t->assert_sql_update($sc_trl, $frm_de_chg, $frm_de, [sql_type::LOG, sql_type::USER]);
        $t->assert_sql_delete($sc_trl, $frm_de, [sql_type::LOG, sql_type::USER]);
        $test_name = 'the translations of all users of a formula are loaded together';
        $sc_trl->reset(sql_db::POSTGRES);
        $t->assert_qp($frm->load_sql_translations($sc_trl), $sc_trl->db_type, $test_name);
        $sc_trl->reset(sql_db::MYSQL);
        $t->assert_qp($frm->load_sql_translations($sc_trl), $sc_trl->db_type, $test_name);
        $test_name = 'a translation does not change the last update of the formula';
        $sc_trl->reset(sql_db::POSTGRES);
        $qp = $frm_de->sql_insert($sc_trl, $msg_trl, new sql_type_list([sql_type::LOG, sql_type::USER]));
        $t->assert_text_not_contains($test_name, $qp->sql, fields::FLD_LAST_UPDATE);
        // negative: the user row of the default language is a change of the formula
        $test_name = '... but the user row of the default language does';
        $sc_def = new sql_creator();
        $qp = $frm->sql_insert($sc_def, $msg_trl, new sql_type_list([sql_type::LOG, sql_type::USER]));
        $t->assert_text_contains($test_name, $qp->sql, fields::FLD_LAST_UPDATE);
        $test_name = 'the delete of a formula removes its translations';
        $sc_trl->reset(sql_db::POSTGRES);
        $qp = $frm->sql_delete($sc_trl, $msg_trl, new sql_type_list([sql_type::LOG]));
        $t->assert_text_contains($test_name, $qp->sql, language::FLD_ID . ' <> ' . languages::DEFAULT_ID);
        $test_name = 'a formula has texts to translate';
        $t->assert_true($test_name, $frm->is_translatable());
        $t->assert_msg($ts . 'the sql write of a translation has no message', $msg_trl);

        $t->subheader($ts . 'base object handling');
        $frm = $t_frm->formula_filled();
        $t->assert_reset($frm);
        $frm = $t_frm->formula_filled();
        $t->assert_db_ready($frm);
        $frm = $t_frm->formula_filled_not_db_ready();
        $t->assert_not_db_ready($frm);
        // the diff of a reloaded formula reads the user text also if the reload has found no row
        $test_name = 'a formula gives its user text';
        $frm = $t_frm->formula();
        $t->assert($test_name, $frm->get_usr_text(), formula_names::SCALE_TO_SEC_EXP);
        // negative: e.g. a formula that the reload has not found
        $test_name = '... but a reset formula none and no type error';
        $frm->reset();
        $t->assert_null($test_name, $frm->get_usr_text());

        $t->subheader($ts . 'row mapper');
        $t->assert_row_mapper_guard($t_frm->formula(), $t_frm->formula_row());

        $t->subheader($ts . 'api');
        $frm = $t_frm->formula_filled();
        $t->assert_api_json($frm);
        $frm->include();
        $t->assert_api($frm, 'formula_body');
        $test_name = 'the latex of the api json is the latex of the formula';
        $frm = new formula($t->usr1);
        $frm->api_mapper([json_fields::ID => formula_names::SCALE_TO_SEC_ID, json_fields::LATEX => formula_names::SCALE_TO_SEC_LATEX], $msg);
        $t->assert($test_name, $frm->get_latex(), formula_names::SCALE_TO_SEC_LATEX);
        $msg->reset();
        // the frontend sends 0 if no view is selected
        $test_name = 'the view id 0 of the api json links no view to the formula';
        $frm = new formula($t->usr1);
        $frm->api_mapper([json_fields::ID => formula_names::SCALE_TO_SEC_ID, json_fields::VIEW => 0], $msg);
        $t->assert($test_name, $frm->get_view_id(), 0);
        $msg->reset();
        // a mapper reads no database, so it takes the user text and the save converts the reference text later
        $test_name = 'the api mapper takes the user text of a formula';
        $api_msg = new user_message($t->usr1);
        $api_msg->log_test_only = true;
        $frm = new formula($t->usr1);
        $frm->api_mapper([json_fields::ID => formula_names::SCALE_TO_SEC_ID, json_fields::USR_TEXT => formula_names::SCALE_TO_SEC_EXP], $api_msg);
        $t->assert($test_name, $frm->usr_text, formula_names::SCALE_TO_SEC_EXP);
        // negative: no conversion with the terms of the database, which would keep its internal error on the message
        $test_name = '... without a database read';
        $t->assert($test_name, $api_msg->log_test_txt, '');

        $t->subheader($ts . 'api json array');

        // the latex is sent for the formula display
        $test_name = 'the latex is sent';
        $frm = $t_frm->formula();
        $vars = $frm->api_json_array([], $msg);
        $t->assert($test_name, $vars[json_fields::LATEX], formula_names::SCALE_TO_SEC_LATEX);
        $msg->reset();

        // negative: a formula without latex sends no latex
        $test_name = 'no latex is sent if not set';
        $frm = $t_frm->formula_scale_mio();
        $vars = $frm->api_json_array([], $msg);
        $t->assert_null($test_name, $vars[json_fields::LATEX]);
        $msg->reset();

        // the need all values flag is only sent if set
        $test_name = 'the need all values flag is sent if set';
        $frm = $t_frm->formula_filled();
        $vars = $frm->api_json_array([api_types::TEST_MODE], $msg);
        $t->assert_true($test_name, $vars[json_fields::NEED_ALL_VAL]);
        $msg->reset();

        // negative: a formula without the flag sends no flag
        $test_name = 'the need all values flag is not sent if not set';
        $frm = $t_frm->formula();
        $vars = $frm->api_json_array([], $msg);
        $t->assert_key_not_exists($test_name, json_fields::NEED_ALL_VAL, $vars);
        $msg->reset();

        // the last update is sent for a page request
        $test_name = 'the last update is sent for a page request';
        $frm = $t_frm->formula_filled();
        $upd = new DateTime(sys_log_tests::TV_TIME)->format(DateTime::ATOM);
        $vars = $frm->api_json_array([api_types::INCL_RELATED, api_types::TEST_MODE], $msg);
        $t->assert($test_name, $vars[json_fields::LAST_UPDATE], $upd);
        $msg->reset();

        // negative: the volatile last update is not sent without a page request
        $test_name = 'the last update is not sent without a page request';
        $frm = $t_frm->formula_filled();
        $vars = $frm->api_json_array([api_types::TEST_MODE], $msg);
        $t->assert_key_not_exists($test_name, json_fields::LAST_UPDATE, $vars);
        $msg->reset();

        // an excluded formula is sent with its id and the excluded flag if requested
        $test_name = 'an excluded formula is sent with the excluded flag';
        $frm = $t_frm->formula_filled();
        $vars = $frm->api_json_array([api_types::WITH_EXCLUDED_ID], $msg);
        $t->assert_true($test_name, $vars[json_fields::EXCLUDED]);
        $msg->reset();

        // negative: without the request an excluded formula is not sent at all
        $test_name = 'an excluded formula is not sent';
        $frm = $t_frm->formula_filled();
        $vars = $frm->api_json_array([], $msg);
        $t->assert_key_not_exists($test_name, json_fields::ID, $vars);
        $msg->reset();

        // the assigned phrases are sent for the formula page
        $test_name = 'the related phrases are sent for a page request';
        $frm = $t_frm->formula();
        $frm->phrases_related = $t_phr->phrase_list_pi();
        $vars = $frm->api_json_array([api_types::INCL_RELATED, api_types::TEST_MODE], $msg);
        $t->assert($test_name, $vars[json_fields::PHRASES_RELATED][0][json_fields::NAME], word_names::PI_SYMBOL);
        $msg->reset();

        // negative: the plain call sends no related data and needs no database
        $test_name = 'no related phrases are sent without a page request';
        $frm = $t_frm->formula();
        $frm->phrases_related = $t_phr->phrase_list_pi();
        $vars = $frm->api_json_array([], $msg);
        $t->assert_key_not_exists($test_name, json_fields::PHRASES_RELATED, $vars);
        $msg->reset();

        // negative: a formula without id has no related data yet
        $test_name = 'no related phrases are sent for a formula without id';
        $frm = $t_frm->formula_add();
        $frm->phrases_related = $t_phr->phrase_list_pi();
        $vars = $frm->api_json_array([api_types::INCL_RELATED, api_types::TEST_MODE], $msg);
        $t->assert_key_not_exists($test_name, json_fields::PHRASES_RELATED, $vars);
        $msg->reset();

        $t->subheader($ts . 'frontend');
        $frm = $t_frm->formula();
        $t->assert_api_to_ui($frm, new formula_ui());

        // the formula default page shows the all values needed flag and the last update time
        // as display only info; both only if set, so a default formula shows no extra lines
        global $ui_sys;
        global $mtr;
        $form = new system_form();
        $frm_page = new formula_ui(
            $t_frm->formula_filled()->api_json([api_types::INCL_RELATED, api_types::TEST_MODE], $msg));
        $test_name = 'the formula page shows the all values needed flag';
        $t->assert($test_name, $form->show_all_values_needed($frm_page),
            $mtr->txt(msg_id::FORM_FIELD_FORMULA_ALL_VARS));
        $test_name = 'the formula page shows the time of the last update';
        $t->assert_text_contains($test_name, $form->show_last_update($frm_page),
            date_format(new DateTime(sys_log_tests::TV_TIME), $ui_sys->cfg->date_time_format()));
        $frm_plain = new formula_ui($t_frm->formula()->api_json([api_types::TEST_MODE], $msg));
        $test_name = 'a formula that also calculates with missing values shows no flag line';
        $t->assert($test_name, $form->show_all_values_needed($frm_plain), '');
        // the last update is written by the system, so it shows no lonely label
        $test_name = 'a never updated formula shows no last update line';
        $t->assert($test_name, $form->show_last_update($frm_plain), '');

        $test_name = 'the url array contains the expression and the latex of the formula';
        $frm_ui = new formula_ui($frm->api_json());
        $url_arr = $frm_ui->to_url_array($msg_ui);
        $t->assert($test_name, $url_arr[url_var::USER_EXPRESSION], formula_names::SCALE_TO_SEC_EXP);
        $t->assert($test_name, $url_arr[url_var::LATEX], formula_names::SCALE_TO_SEC_LATEX);
        $test_name = 'the url array contains the set need all values flag and impact';
        $frm_ui->need_all_val = true;
        $frm_ui->impact = test_const::DUMMY_IMPACT;
        $url_arr = $frm_ui->to_url_array($msg_ui);
        $t->assert($test_name, $url_arr[url_var::NEED_ALL], '1');
        $t->assert($test_name, $url_arr[url_var::IMPACT], test_const::DUMMY_IMPACT);
        $test_name = 'the unset formula fields are excluded from the url array';
        $url_arr = new formula_ui()->to_url_array($msg_ui);
        $t->assert_contains_not($test_name, array_keys($url_arr), url_var::USER_EXPRESSION);
        $t->assert_contains_not($test_name, array_keys($url_arr), url_var::LATEX);
        $t->assert_contains_not($test_name, array_keys($url_arr), url_var::NEED_ALL);
        $t->assert_contains_not($test_name, array_keys($url_arr), url_var::IMPACT);

        // the confirm change preview labels a pending change with the changed db field, which
        // needs a complete db field to url var map (see db_fld_to_url)
        $test_name = 'every user-editable formula db field is mapped to its url var';
        $fld_to_url = $frm_ui->db_fld_to_url();
        $unmapped = array_diff($frm_ui->sandbox_fld_order(), array_keys($fld_to_url));
        $t->assert($test_name, array_values($unmapped), [fields::FLD_LAST_UPDATE]);
        $test_name = '... e.g. a pending latex change is labeled with the latex db field';
        $t->assert($test_name, $fld_to_url[formula_fields::FLD_LATEX] ?? '', url_var::LATEX);
        $test_name = 'the system-set last update time has no url var, because no form may post it';
        $t->assert_key_not_exists($test_name, fields::FLD_LAST_UPDATE, $fld_to_url);

        // a unit that the formula names on the left side e.g. "annual production" "TWh" is the unit of its result
        $t->subheader($ts . 'result phrases');
        $test_name = 'the unit that a formula names stays the unit of its result after a division';
        $frm_div = $t_frm->formula();
        $frm_div->ref_text_r = chars::CHAR_CALC . '{w' . word_names::GRAM_ID . '}' . chars::DIV . '{w' . word_names::KWH_ID . '}';
        $res_unit = new result($t->usr1);
        $src_lst = new phrase_list($t->usr1);
        $src_lst->add($t_wrd->word_gram()->phrase());
        $res_unit->grp()->set_phrase_list($src_lst);
        $unit_lst = new phrase_list($t->usr1);
        $unit_lst->add($t_wrd->word_kwh()->phrase());
        $frm_div->apply_result_phrases($res_unit, $unit_lst, $msg);
        $res_names = $res_unit->grp()->phrase_list()->names();
        $t->assert_contains($test_name, $res_names, [word_names::KWH]);
        $test_name = '... and replaces the unit of the operands';
        $t->assert_contains_not($test_name, $res_names, [word_names::GRAM]);
        $msg->reset();
        // negative: a division without a named unit removes the unit of the operands and adds none
        $test_name = 'a division without a named unit gives a result without unit';
        $res_ratio = new result($t->usr1);
        $res_ratio->grp()->set_phrase_list(clone $src_lst);
        $frm_div->apply_result_phrases($res_ratio, new phrase_list($t->usr1), $msg);
        $ratio_names = $res_ratio->grp()->phrase_list()->names();
        $t->assert_contains_not($test_name, $ratio_names, [word_names::GRAM]);
        $msg->reset();

        // a list function also sums the results of its operand e.g. the value that a beneficiary receives per row of a walk
        $t->subheader($ts . 'list numbers');
        $test_name = 'a list function takes the values and the results of its operand';
        $t_val = new test_values($t);
        $t_res = new test_results($t);
        $frm_sum = $t_frm->formula();
        $frm_other = new formula($t->usr1);
        $frm_other->set(formula_names::CITY_POPULATION_ID, formula_names::CITY_POPULATION);
        $zh = $t_wrd->word_zh()->phrase();
        $inh = $t_wrd->word_inhabitant()->phrase();
        // the value and the result differ by a phrase each, so that neither includes all phrases of the other
        $y19 = $t_wrd->word_2019()->phrase();
        $val_lst = new value_list($t->usr1);
        $val_lst->add($t_val->value_for_phrases([$zh, $inh, $y19], 10));
        $res_lst = new result_list($t->usr1);
        $res_other = $t_res->result_for_phrases([$zh, $inh, $t_wrd->word_major()->phrase()], 20);
        $res_other->set_formula($frm_other);
        $res_lst->add($res_other);
        $no_kinds = new phrase_kinds();
        $wanted = array_map('strval', [$zh->id(), $inh->id()]);
        $nums = array_map(fn($num) => $num->number(), $frm_sum->list_numbers($val_lst, $res_lst, $no_kinds, $wanted));
        $t->assert($test_name, $nums, [10.0, 20.0]);
        // negative: a result of the phrases of a value is the same fact, and the value wins like for one operand
        $test_name = '... but not a result of the same phrases as a value';
        $res_lst->add($t_res->result_for_phrases([$zh, $inh, $y19], 30));
        $nums_fact = array_map(fn($num) => $num->number(), $frm_sum->list_numbers($val_lst, $res_lst, $no_kinds, $wanted));
        $t->assert($test_name, $nums_fact, [10.0, 20.0]);
        // negative: a number with all phrases of another and more is the same fact with a qualifier e.g. the expected count
        $test_name = '... and not a number that includes all phrases of another number';
        $res_lst->add($t_res->result_for_phrases([$zh, $inh, $t_wrd->word_major()->phrase(), $t_wrd->word_canton()->phrase()], 50));
        $nums_more = array_map(fn($num) => $num->number(), $frm_sum->list_numbers($val_lst, $res_lst, $no_kinds, $wanted));
        $t->assert($test_name, $nums_more, [10.0, 20.0]);
        // negative: the stored number of the formula that is calculated is its result before this calculation
        $test_name = '... and never a result of the formula that is calculated';
        $res_own = $t_res->result_for_phrases([$zh, $inh, $t_wrd->word_minor()->phrase()], 40);
        $res_own->set_formula($frm_sum);
        $res_lst->add($res_own);
        $nums_own = array_map(fn($num) => $num->number(), $frm_sum->list_numbers($val_lst, $res_lst, $no_kinds, $wanted));
        $t->assert($test_name, $nums_own, [10.0, 20.0]);
        // a number of a kind of a wanted phrase e.g. the walk row of LISP for the stocks, here Zurich for the cities
        $test_name = 'a list function takes the numbers of a kind of a wanted phrase';
        $city_id = (string)$t_wrd->word_city()->phrase()->id();
        $knd = new phrase_kinds(phrase_kinds::with_link([], (string)$zh->id(), $city_id));
        $wanted_city = [$city_id, (string)$inh->id()];
        $nums_kind = array_map(fn($num) => $num->number(), $frm_sum->list_numbers($val_lst, $res_lst, $knd, $wanted_city));
        $t->assert($test_name, $nums_kind, [10.0, 20.0]);
        // negative: without the is a link no number names the city
        $test_name = '... but only by an is a link';
        $nums_no_kind = array_map(fn($num) => $num->number(), $frm_sum->list_numbers($val_lst, $res_lst, $no_kinds, $wanted_city));
        $t->assert($test_name, $nums_no_kind, []);

        // a number of the user makes the result one of the user, without a standard result of the same number
        $t->subheader($ts . 'several figures');
        $test_name = 'the first figure of a user value makes the result one of the user';
        $t_fig = new test_figures($t);
        $fig_usr = $t_fig->figure_value($msg);
        $fig_usr->obj()->set_symbol(formula_names::SCALE_TO_SEC_MINUTE_SYMBOL);
        $fig_usr->obj()->usr_cfg_id = $t->usr1->id();
        $res_first = $t_res->result_simple();
        $res_first->num_text = formula_names::SCALE_TO_SEC_EXP_REF_R;
        $frm_sum->fill_first_figure($res_first, $fig_usr);
        $t->assert_false($test_name, $res_first->is_std());
        $test_name = '... but a standard value keeps it standard';
        $fig_std = $t_fig->figure_value($msg);
        $fig_std->obj()->set_symbol(formula_names::SCALE_TO_SEC_MINUTE_SYMBOL);
        $res_first_std = $t_res->result_simple();
        $res_first_std->num_text = formula_names::SCALE_TO_SEC_EXP_REF_R;
        $frm_sum->fill_first_figure($res_first_std, $fig_std);
        $t->assert_true($test_name, $res_first_std->is_std());
        $test_name = 'a next figure of a user value adds only the result of the user';
        $res_lst_next = new result_list($t->usr1);
        $res_master = $t_res->result_simple();
        $res_master->num_text = formula_names::SCALE_TO_SEC_EXP_REF_R;
        $frm_sum->fill_next_figure($res_lst_next, clone $res_master, $res_master, $fig_usr);
        $next_count = count($res_lst_next->lst());
        $t->assert($test_name, $next_count, 1);
        $test_name = '... which is not standard';
        $res_next = $res_lst_next->lst()[0];
        $t->assert_false($test_name, $res_next->is_std());
        $test_name = '... and the next result of a standard value is standard';
        $res_lst_std = new result_list($t->usr1);
        $frm_sum->fill_next_figure($res_lst_std, clone $res_master, $res_master, $fig_std);
        $res_next_std = $res_lst_std->lst()[0];
        $t->assert_true($test_name, $res_next_std->is_std());

        $t->subheader($ts . 'stored expression check');
        // both texts of a formula are stored, so a reference text that the expression does not give any more is reported
        $test_name = 'a stored reference text that the expression gives is not reported';
        $frm_chk = $t_frm->formula();
        $chk_msg = new user_message($t->usr1);
        $frm_chk->expression($chk_msg, $t_trm->term_list_time());
        $t->assert_true($test_name, $chk_msg->is_ok());
        $test_name = '... but a stored reference text that differs is reported with the formula name';
        $frm_chk->ref_text = formula_names::SCALE_TO_SEC_EXP_REF_SHORT_SYMBOL;
        $frm_chk->expression($chk_msg, $t_trm->term_list_time());
        $t->assert_msg_false($test_name, $chk_msg, formula_names::SCALE_TO_SEC);

        $t->subheader($ts . 'partial update expression handling');
        // the stored formula as loaded from the database, carrying its expression
        $frm_db = $t_frm->formula();
        $frm_db->ref_text = '{w1}=1';
        // a frontend partial update (e.g. a description-only edit of a predefined formula whose
        // expression field is not shown): convertToDb builds a fresh object from the api json that
        // carries the name but no expression, so ref_text and usr_text stay null
        $frm_upd = new formula($t->usr1);
        $frm_upd->set($frm_db->id(), $frm_db->name());
        $frm_upd->set_type_id($frm_db->type_id($msg), new user_message($t->usr1));
        $frm_upd->description = 'a new formula description';
        $msg = new user_message();
        $chg_lst = $frm_upd->db_fields_changed($frm_db, $msg);
        $test_name = 'a formula update without an expression is not blocked';
        $t->assert_true($test_name, $msg->is_ok());
        $test_name = 'a formula update without an expression keeps the stored expression';
        $t->assert_false($test_name, $chg_lst->has_name(formula_fields::FLD_FORMULA_TEXT));
        $test_name = 'a formula update still applies the changed description';
        $t->assert_true($test_name, $chg_lst->has_name(fields::FLD_DESCRIPTION));
        // a real expression change (the update carries a new expression) is still detected and written
        $frm_upd->ref_text = '{w1}=2';
        $chg_lst = $frm_upd->db_fields_changed($frm_db, $msg);
        $test_name = 'a changed formula expression is written';
        $t->assert_true($test_name, $chg_lst->has_name(formula_fields::FLD_FORMULA_TEXT));

        $t->subheader($ts . 'expression update based on the latex changes');
        // the refresh icon beside the expression field of the formula form takes the change that
        // the user has done in the latex field over into the expression; the latex shows a term by
        // its symbol, so only the changed tokens are applied by their position (see update_usr_text)
        $exp = '"second (time)" = "minute" * 60';
        $latex = '\text{s} = 60 \cdot \text{min}';

        $test_name = 'a changed number of the latex is taken over into the expression';
        $t->assert($test_name,
            $this->usr_text_updated($t, $exp, $latex, '\text{s} = 3600 \cdot \text{min}'),
            '"second (time)" = "minute" * 3600');

        $test_name = 'a changed term of the latex is taken over into the expression';
        $t->assert($test_name,
            $this->usr_text_updated($t, $exp, $latex, '\text{s} = 60 \cdot \text{h}'),
            '"second (time)" = "h" * 60');

        $test_name = 'a changed term and number of the latex are both taken over';
        $t->assert($test_name,
            $this->usr_text_updated($t, $exp, $latex, '\text{ms} = 3600 \cdot \text{h}'),
            '"ms" = "h" * 3600');

        $test_name = 'an unchanged latex keeps the expression';
        $t->assert($test_name, $this->usr_text_updated($t, $exp, $latex, $latex), $exp);

        $test_name = 'a term of a fraction is taken over into the expression';
        $t->assert($test_name,
            $this->usr_text_updated($t,
                '"percent" = "this" / "prior"',
                '\text{percent} = \frac{\text{this}}{\text{prior}}',
                '\text{percent} = \frac{\text{this}}{\text{next}}'),
            '"percent" = "this" / "next"');

        $test_name = 'a number within a term name is not changed by a latex number';
        $t->assert($test_name,
            $this->usr_text_updated($t, '"CO2" = "kg" * 44', '\text{CO2} = 44 \cdot \text{kg}',
                '\text{CO2} = 12 \cdot \text{kg}'),
            '"CO2" = "kg" * 12');

        // a latex change that cannot be assigned to an expression token must never guess, so the
        // expression stays unchanged and the user is told to change the expression itself
        $frm_ltx = new formula($t->usr1);
        $frm_ltx->usr_text = $exp;
        $msg = new user_message();
        $test_name = 'an added latex term keeps the expression';
        $t->assert($test_name,
            $frm_ltx->update_usr_text($latex, $latex . ' \cdot \text{h}', $msg), $exp);
        $test_name = 'an added latex term is reported to the user';
        $t->assert_true($test_name, $msg->all_message_text() != '');

        $frm_ltx = new formula($t->usr1);
        $frm_ltx->usr_text = '"a" = "b" * "c" * 2';
        $msg = new user_message();
        $test_name = 'a latex that does not match the expression keeps the expression';
        $t->assert($test_name,
            $frm_ltx->update_usr_text($latex, '\text{s} = 61 \cdot \text{min}', $msg),
            '"a" = "b" * "c" * 2');
        $test_name = 'a latex that does not match the expression is reported to the user';
        $t->assert_true($test_name, $msg->all_message_text() != '');

        $t->subheader($ts . 'user overlay log for a boolean change');
        // when a user turns on all_values_needed for a base formula that has it set to false, the
        // change log function must declare the _all_values_needed_old parameter it references; a
        // boolean false old value must not be dropped by a loose null check (reproduces the crash
        // "Spalte _all_values_needed_old existiert nicht")
        $frm_on = $t_frm->formula_filled();
        $frm_on->ref_text = '{w1}=1';
        $frm_base = $t_frm->formula_filled();
        $frm_base->ref_text = '{w1}=1';
        $frm_base->need_all_val = false;
        $msg = new user_message();
        $par_lst = new sql_type_list([sql_type::INSERT, sql_type::LOG, sql_type::USER]);
        $sc->reset(sql_db::POSTGRES);
        $chg_lst = $frm_on->db_fields_changed($frm_base, $msg, $par_lst);
        $qp = $frm_on->sql_insert_switch($sc, $chg_lst, $frm_on->db_fields_all(), $msg, $par_lst);
        $test_name = 'the change log function declares the all_values_needed old parameter it uses';
        $t->assert_text_contains($test_name, $qp->sql, '_all_values_needed_old smallint');

        $t->subheader($ts . 'import assignment');

        // "assigned" names the input phrases of a formula (docs/llm/json_structure.md) and the
        // mapper links each of them, so that save_links can write them once they have an id
        // TODO Prio 2 assert the created links as soon as the in-memory link list has an accessor
        $test_name = 'a formula import with assigned phrases reports no problem';
        $msg = new user_message($t->usr1);
        $frm = new formula($t->usr1);
        $dto = $t_trm->dto_minute_and_second();
        $json = [
            json_fields::NAME => formula_names::SCALE_TO_SEC,
            json_fields::EXPRESSION => formula_names::SCALE_TO_SEC_EXP,
            json_fields::ASSIGNED => [word_names::MINUTE, words::SECOND]
        ];
        $frm->import_mapper($json, $msg, $dto);
        $t->assert_true($test_name, $msg->is_ok());

        // the mapper never creates a placeholder, so a phrase that the import does not define
        // is reported instead of being assigned to a phrase that can never be saved
        $test_name = 'an assigned phrase that the import does not define is reported';
        $msg = new user_message($t->usr1);
        $frm = new formula($t->usr1);
        $json[json_fields::ASSIGNED] = [word_names::MINUTE, word_names::PI];
        $frm->import_mapper($json, $msg, $dto);
        $t->assert_text_contains($test_name, $msg->text(), word_names::PI);

        $t->subheader($ts . 'im- and export');
        $t->assert_ex_and_import($t_frm->formula(), $t->usr_system);
        $t->assert_ex_and_import($t_frm->formula_filled(), $t->usr_system);
        $json_file = 'unit/formula/scale_second_to_minute.json';
        $t->assert_json_file(new formula($t->usr1), $json_file);

        // the 'all values needed' flag is a user changeable db field, so it must survive an
        // export and import round trip, but like in the api message it is only included if set
        $test_name = 'the all values needed flag is part of the formula export';
        $msg_exp = new user_message($t->usr_system); // a buffer of this export block, checked but not merged
        $frm_exp = $t_frm->formula_filled();
        $ex_json = $frm_exp->export_json($msg_exp, [], false);
        $t->assert_true($test_name, $ex_json[json_fields::NEED_ALL_VAL] ?? false);
        $test_name = 'the all values needed flag survives a formula import';
        $frm_imp = new formula($t->usr1);
        $frm_imp->import_mapper($ex_json, $msg_exp);
        $t->assert_true($test_name, $frm_imp->need_all_val);
        $test_name = 'a formula without the all values needed flag does not export it';
        $frm_off = $t_frm->formula();
        $ex_json_off = $frm_off->export_json($msg_exp, [], false);
        $t->assert_key_not_exists($test_name, json_fields::NEED_ALL_VAL, $ex_json_off);
        $test_name = 'a formula import without the all values needed flag does not set it';
        $frm_imp_off = new formula($t->usr1);
        $frm_imp_off->import_mapper($ex_json_off, $msg_exp);
        $t->assert_null($test_name, $frm_imp_off->need_all_val);

        // a formula type that is not the default is exported by its code id
        $test_name = 'export the type';
        $frm = $t_frm->formula_this();
        $exp = $frm->export_json($msg, [], false);
        $t->assert($test_name, $exp[json_fields::TYPE_NAME], formula_type::THIS);
        $msg->reset();

        // negative: the default formula type is left out of the export
        $test_name = 'export no default type';
        $frm = $t_frm->formula();
        $exp = $frm->export_json($msg, [], false);
        $t->assert_key_not_exists($test_name, json_fields::TYPE_NAME, $exp);
        $msg->reset();

        // the expression of the user is exported
        $test_name = 'export the expression';
        $frm = $t_frm->formula();
        $exp = $frm->export_json($msg, [], false);
        $t->assert($test_name, $exp[json_fields::EXPRESSION], formula_names::SCALE_TO_SEC_EXP);
        $msg->reset();

        // negative: a formula without a user expression exports no expression
        $test_name = 'export no expression if not set';
        $frm = $t_frm->formula_scale_mio();
        $exp = $frm->export_json($msg, [], false);
        $t->assert_key_not_exists($test_name, json_fields::EXPRESSION, $exp);
        $msg->reset();

        // the latex is exported
        $test_name = 'export the latex';
        $frm = $t_frm->formula();
        $exp = $frm->export_json($msg, [], false);
        $t->assert($test_name, $exp[json_fields::LATEX], formula_names::SCALE_TO_SEC_LATEX);
        $msg->reset();

        // negative: a formula without latex exports no latex
        $test_name = 'export no latex if not set';
        $frm = $t_frm->formula_scale_mio();
        $exp = $frm->export_json($msg, [], false);
        $t->assert_key_not_exists($test_name, json_fields::LATEX, $exp);
        $msg->reset();

        // the translations of a formula with the generic code of the named objects; a formula needs no has_cfg,
        // because it is always exported with its expression (docs/llm/dev-log/2026-12-09_language_L4e.md)
        $t->subheader($ts . 'im- and export of a translation');
        $imp_msg = new user_message($t->usr1);
        $name_de = formula_names::SCALE_TO_SEC . ' ' . languages::TRANSLATE;
        $trl_json = [languages::TRANSLATE => [json_fields::NAME => $name_de]];
        $frm_json = [
            json_fields::NAME => formula_names::SCALE_TO_SEC,
            json_fields::EXPRESSION => formula_names::SCALE_TO_SEC_EXP
        ];
        $test_name = 'the import reads the translation of a formula';
        $frm_in = new formula($t->usr1);
        $frm_in->import_mapper(array_merge($frm_json, [json_fields::TRANSLATIONS => $trl_json]), $imp_msg);
        $t->assert($test_name, $frm_in->trl_lst?->get(languages::TRANSLATE_ID)?->name, $name_de);
        $test_name = '... which the export writes';
        $exp = $frm_in->export_json($imp_msg, [], false);
        $t->assert($test_name, $exp[json_fields::TRANSLATIONS] ?? [], $trl_json);
        $test_name = '... together with the expression in the default language';
        $t->assert($test_name, $exp[json_fields::EXPRESSION] ?? '', formula_names::SCALE_TO_SEC_EXP);
        // negative: a formula without translations in the import keeps the translations of the database
        $test_name = 'a formula imported without translations keeps the ones of the database';
        $frm_in = new formula($t->usr1);
        $frm_in->import_mapper($frm_json, $imp_msg);
        $t->assert_null($test_name, $frm_in->trl_lst);
        $test_name = '... and the export writes none';
        $exp = $frm_in->export_json($imp_msg, [], false);
        $t->assert_key_not_exists($test_name, json_fields::TRANSLATIONS, $exp);
        $t->assert_msg($ts . 'the im- and export of a translation has no message', $imp_msg);

        // the user text shown in a language is built from the reference text with the names of the terms in the
        // language; the stored user text stays in the default language (docs/llm/dev-log/2026-12-09_language_L4e.md)
        $t->subheader($ts . 'user text in a language');
        $msg_de = new user_message($t->usr1);
        $msg_de->lan_id = languages::TRANSLATE_ID;
        $mtr_de = new Translator(languages::TRANSLATE);
        $trm_lst = $t_trm->term_list_all();
        $trm_lst_de = $t_trm->term_list_all();
        $trm_lst_de->translate_verbs($msg_de);
        $frm = $t_frm->formula();
        $frm->set_user_text(formula_names::PARTS_IN_PERCENT_EXP, $msg, $trm_lst);
        $test_name = 'a formula shown in German uses the German names of its terms';
        $usr_txt_de = $frm->usr_text_in_language($msg_de, $trm_lst_de);
        $vrb_of_de = chars::TERM_DELIMITER . $mtr_de->txt(msg_id::VERB_NAME_OF) . chars::TERM_DELIMITER;
        $t->assert_text_contains($test_name, $usr_txt_de, $vrb_of_de);
        $test_name = '... and keeps the spaces between the terms';
        $vrb_of_en = chars::TERM_DELIMITER . verbs::OF_NAME . chars::TERM_DELIMITER;
        $t->assert($test_name, $usr_txt_de, str_replace($vrb_of_en, $vrb_of_de, formula_names::PARTS_IN_PERCENT_EXP));
        // negative: the spaces of another expression are not used e.g. after a change of the reference text only
        $test_name = '... but not the spaces of another expression';
        $frm_dif = $t_frm->formula();
        $frm_dif->set_user_text(formula_names::PARTS_IN_PERCENT_EXP, $msg, $trm_lst);
        $frm_dif->usr_text = formula_names::SCALE_TO_SEC_EXP;
        $usr_txt_dif = $frm_dif->usr_text_in_language($msg_de, $trm_lst_de);
        $t->assert($test_name, $usr_txt_dif, str_replace($vrb_of_en, $vrb_of_de, formula_names::PARTS_IN_PERCENT_FROM_DB));
        $test_name = '... but the stored user text keeps the names of the default language';
        $t->assert($test_name, $frm->usr_text, formula_names::PARTS_IN_PERCENT_EXP);
        // negative: in the default language the stored user text is shown, also with terms of a language
        $test_name = 'a formula shown in English uses the English names of its terms';
        $t->assert($test_name, $frm->usr_text_in_language($msg, $trm_lst_de), formula_names::PARTS_IN_PERCENT_EXP);
        $test_name = 'the user text in German typed in German gives the same reference text';
        $frm_de = $t_frm->formula();
        $frm_de->set_user_text($usr_txt_de, $msg_de, $trm_lst_de);
        $t->assert($test_name, $frm_de->ref_text, formula_names::PARTS_IN_PERCENT_DB);
        $t->assert_msg($ts . 'the user text in a language has no message', $msg_de);
        $test_name = 'the user text is created from the reference text';
        $frm_ref = $t_frm->formula();
        $frm_ref->usr_text = null;
        $frm_ref->ref_text = formula_names::PARTS_IN_PERCENT_DB;
        $frm_ref->generate_usr_text($trm_lst);
        $t->assert($test_name, $frm_ref->usr_text, formula_names::PARTS_IN_PERCENT_FROM_DB);
        $test_name = '... which does not change the reference text';
        $t->assert($test_name, $frm_ref->ref_text, formula_names::PARTS_IN_PERCENT_DB);
        // negative: without a reference text there is nothing to create the user text from
        $test_name = '... but without a reference text the user text is kept';
        $frm_ref = $t_frm->formula();
        $frm_ref->usr_text = formula_names::PARTS_IN_PERCENT_EXP;
        $frm_ref->ref_text = null;
        $frm_ref->generate_usr_text($trm_lst);
        $t->assert($test_name, $frm_ref->usr_text, formula_names::PARTS_IN_PERCENT_EXP);
        $msg->reset();

    }

    /**
     * apply a latex change to an expression like the refresh icon of the formula form does
     *
     * @param test_cleanup $t the test environment
     * @param string $usr_text the formula expression before the latex change
     * @param string $latex_pre the latex before the change of the user
     * @param string $latex the latex as changed by the user
     * @return string the updated expression
     */
    private function usr_text_updated(test_cleanup $t, string $usr_text, string $latex_pre, string $latex): string
    {
        $frm = new formula($t->usr1);
        $frm->usr_text = $usr_text;
        return $frm->update_usr_text($latex_pre, $latex, new user_message());
    }

    /**
     * TODO Prio 2 check the diff to assert_sql_user_changes
     *
     * @param test_cleanup $t the test environment
     * @param formula $frm the user sandbox object e.g. a word
     */
    private function assert_sql_user_changes_frm(test_cleanup $t, formula $frm): void
    {
        $sc = new sql_creator();

        // check the Postgres query syntax
        $sc->reset(sql_db::POSTGRES);
        $qp = $frm->load_sql_user_changes_frm($sc);
        $result = $t->assert_qp($qp, $sc->db_type);

        // ... and check the MySQL query syntax
        if ($result) {
            $sc->reset(sql_db::MYSQL);
            $qp = $frm->load_sql_user_changes_frm($sc);
            $t->assert_qp($qp, $sc->db_type);
        }
    }

}