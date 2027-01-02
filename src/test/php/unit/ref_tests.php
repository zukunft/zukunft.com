<?php

/*

    test/unit/ref.php - unit testing of the reference  functions
    -----------------
  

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

include_once paths::MODEL_USER . 'user_message.php';
include_once html_paths::PHRASE . 'phrase_list.php';
include_once html_paths::USER . 'user_message.php';
include_once paths::MODEL_REF . 'ref_link_conceptnet.php';
include_once paths::SHARED_CONST . 'components.php';
include_once paths::SHARED_CONST . 'impacts.php';
include_once paths::SHARED_CONST . 'refs.php';
include_once paths::SHARED_CONST . 'sources.php';
include_once paths::SHARED_CONST . 'views.php';
include_once paths::SHARED_CONST . 'words.php';
include_once paths::SHARED_ENUM . 'messages.php';
include_once paths::SHARED . 'json_fields.php';

use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type_list;
use Zukunft\ZukunftCom\main\php\cfg\language\language;
use Zukunft\ZukunftCom\main\php\cfg\language\translation;
use Zukunft\ZukunftCom\main\php\cfg\log\change_link;
use Zukunft\ZukunftCom\main\php\cfg\ref\ref;
use Zukunft\ZukunftCom\main\php\cfg\ref\ref_link_conceptnet;
use Zukunft\ZukunftCom\main\php\cfg\ref\ref_list;
use Zukunft\ZukunftCom\main\php\cfg\ref\ref_type;
use Zukunft\ZukunftCom\main\php\cfg\ref\ref_type_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\const\fields\ref_fields;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\types\api_types;
use Zukunft\ZukunftCom\main\php\shared\types\ref_types;
use Zukunft\ZukunftCom\main\php\shared\types\share_types;
use Zukunft\ZukunftCom\main\php\shared\const\components;
use Zukunft\ZukunftCom\main\php\web\component\execute\system_form;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase_list as phrase_list_ui;
use Zukunft\ZukunftCom\main\php\web\ref\ref as ref_ui;
use Zukunft\ZukunftCom\main\php\web\user\user_message as user_message_ui;
use Zukunft\ZukunftCom\main\php\shared\const\impacts;
use Zukunft\ZukunftCom\main\php\shared\const\refs;
use Zukunft\ZukunftCom\main\php\shared\const\sources;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;
use Zukunft\ZukunftCom\test\php\create\test_const;
use Zukunft\ZukunftCom\test\php\create\test_refs;
use Zukunft\ZukunftCom\test\php\create\test_terms;
use Zukunft\ZukunftCom\test\php\create\test_types;
use Zukunft\ZukunftCom\test\php\create\test_words;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;
use DateTime;
use DateTimeInterface;

class ref_tests
{
    // the names of the given conceptnet answer of the 'is a' concepts of Hamburg
    const string CN_HAMBURG = word_names::HAMBURG;
    const string CN_PORT = 'port';
    const string CN_STADT = 'Stadt';
    const string CN_GERMAN = 'de';
    const string CN_NEW_YORK = 'New York';
    const string CN_NEW_YORK_KEY = 'new_york';

    function run(test_cleanup $t): void
    {

        // TODO Prio 1 use the users of $t->env->usr_... instead

        // init for reference
        $sc = new sql_creator();
        $t_ref = new test_refs($t);
        $t_typ = new test_types($t);
        $t->name = 'ref->';
        $t->resource_path = 'db/ref/';

        // start the test section (ts)
        $ts = 'unit reference ';
        $t->header($ts);

        $t->subheader($ts . 'sql setup');
        $ref = new ref($t->usr1);
        $t->assert_sql_table_create($ref);
        $t->assert_sql_index_create($ref);
        $t->assert_sql_foreign_key_create($ref);

        $t->subheader($ts . 'sql read');
        $t->assert_sql_by_id($sc, $ref);
        $t->assert_sql_by_link($sc, $ref);
        $this->assert_sql_link_ids($t, $sc, $ref);
        $this->assert_sql_ex_key($t, $sc, $ref);

        $t->subheader($ts . 'sql read standard and user changes by id');
        $ref = new ref($t->usr1);
        $ref->id = 3;
        $t->assert_sql_standard($sc, $ref);
        $ref = $t_ref->reference();
        $t->assert_sql_standard_by_type_link($sc, $ref);

        // the user table of a reference can hold one row per language, so the existing reads and the delete
        // of a user row use only the row of the default language (pending.md "language 1" and "language 7")
        $t->subheader($ts . 'default language');
        $sc->reset(sql_db::POSTGRES);
        $ref = $t_ref->reference();
        $msg_lan = new user_message($t->usr1);
        $lan_cond = language::FLD_ID . ' = ' . languages::DEFAULT_ID;
        $test_name = 'the user table of a reference has the language in its key';
        $t->assert_true($test_name, $sc->has_language_key(ref::class));
        $test_name = 'the user join of a reference reads the default language';
        $qp = $ref->load_sql_by_id($sc, $ref->id());
        $t->assert_text_contains($test_name, $qp->sql, sql_db::USR_TBL . '.' . $lan_cond);
        $test_name = 'the user row check of a reference reads the default language';
        $qp = $ref->load_sql_user_changes($sc);
        $t->assert_text_contains($test_name, $qp->sql, $lan_cond);
        $test_name = 'the delete of the user row of a reference deletes the default language';
        $qp = $ref->sql_delete($sc, $msg_lan, new sql_type_list([sql_type::USER]));
        $t->assert_text_contains($test_name, $qp->sql, $lan_cond);
        $t->assert_true($test_name . ' without problems', $msg_lan->is_ok());
        // negative: the standard row is the same for all languages
        $test_name = '... but the standard row of a reference has no language';
        $qp = $ref->load_sql_standard($ref->id(), $sc);
        $t->assert_text_not_contains($test_name, $qp->sql, language::FLD_ID);

        $t->subheader($ts . 'sql read all type');
        $ref_type_list = new ref_type_list();
        $t->assert_sql_all($sc, $ref_type_list);

        // a ref list is a sandbox list like the source list, so it builds its own list queries
        // instead of loading a single ref per id (see change_log_list::load_changed_objects)
        $t->subheader($ts . 'list sql read');
        $ref_lst = new ref_list($t->usr1);
        $sc->reset(sql_db::POSTGRES);
        $t->assert_qp($ref_lst->load_sql_by_ids($sc, [1, 2]), sql_db::POSTGRES);
        $sc->reset(sql_db::MYSQL);
        $t->assert_qp($ref_lst->load_sql_by_ids($sc, [1, 2]), sql_db::MYSQL);
        $sc->reset(sql_db::POSTGRES);
        $t->assert_qp($ref_lst->load_sql_by_phr_id($sc, 1), sql_db::POSTGRES);
        $sc->reset(sql_db::MYSQL);
        $t->assert_qp($ref_lst->load_sql_by_phr_id($sc, 1), sql_db::MYSQL);
        // the wikidata references of the items that a wikidata import names, by the key that the user sees
        $wd_keys = [refs::ZURICH_CITY_WIKIDATA_KEY, refs::GENEVA_KEY];
        $sc->reset(sql_db::POSTGRES);
        $t->assert_qp($ref_lst->load_sql_by_type_and_keys($sc, ref_types::WIKIDATA_ID, $wd_keys), sql_db::POSTGRES);
        $sc->reset(sql_db::MYSQL);
        $t->assert_qp($ref_lst->load_sql_by_type_and_keys($sc, ref_types::WIKIDATA_ID, $wd_keys), sql_db::MYSQL);

        $t->subheader($ts . 'sql write insert');
        $ref = $t_ref->reference();
        $t->assert_sql_insert($sc, $ref);
        $ref_usr = $t_ref->reference_user();
        $t->assert_sql_insert($sc, $ref_usr, [sql_type::USER]);
        $t->assert_sql_insert($sc, $ref_usr, [sql_type::LOG, sql_type::USER]);
        $ref_filled = $t_ref->ref_filled();
        $t->assert_sql_insert($sc, $ref_filled, [sql_type::LOG]);
        $ref_filled_usr = $t_ref->ref_filled_user();
        $t->assert_sql_insert($sc, $ref_filled_usr, [sql_type::LOG, sql_type::USER]);
        $ref = $t_ref->reference_incomplete();
        $t->assert_sql_insert_fail($sc, $ref, [sql_type::LOG]);

        // the external key is the to of a reference, but a user can overwrite it, so a user who changes
        // the key of a reference of another owner must find the new key in the own overlay row
        $test_name = 'the overlay row of a user who changes the external key includes the external key';
        $msg = new user_message($t->usr1);
        $std_ref = $t_ref->reference_math();
        $usr_ref = $t_ref->reference_math();
        $usr_ref->set_external_key(refs::CHANGE_NEW_KEY);
        $par_lst = new sql_type_list([sql_type::LOG, sql_type::USER, sql_type::INSERT, sql_type::NO_ID_RETURN]);
        $fvt_lst = $usr_ref->db_fields_changed($std_ref, $msg, $par_lst);
        $qp = $usr_ref->sql_insert_switch(new sql_creator(), $fvt_lst, $usr_ref->db_fields_all(), $msg, $par_lst);
        $usr_tbl = sql_db::TBL_USER_PREFIX . new library()->class_to_table(ref::class);
        $usr_insert = substr($qp->sql, strpos($qp->sql, $usr_tbl));
        $t->assert_text_contains($test_name, $usr_insert, ref_fields::FLD_EX_KEY);
        $t->assert_msg($test_name, $msg);

        $t->subheader($ts . 'sql write update');
        $ref = $t_ref->reference_change();
        $ref_changed = $ref->cloned_linked(refs::CHANGE_NEW_KEY);
        $ref_changed->description = null;
        $t->assert_sql_update($sc, $ref_changed, $ref);
        $t->assert_sql_update($sc, $ref_changed, $ref, [sql_type::USER]);
        $t->assert_sql_update($sc, $ref_changed, $ref, [sql_type::LOG]);
        $t->assert_sql_update($sc, $ref_changed, $ref, [sql_type::LOG, sql_type::USER]);

        $t->subheader($ts . 'do not update a link guard');
        // the phrase and the reference type identify a reference
        global $sys;
        $t_wrd = new test_words($t);
        $ref_from = $ref->clone_all();
        $ref_from->set_fob($t_wrd->word()->phrase());
        $ref_type = $ref->clone_all();
        $ref_type->set_predicate_id($sys->typ_lst->ref_typ->id(ref_types::WIKIPEDIA));
        $t->assert_link_guard($sc, $ref, ['phrase' => $ref_from, 'type' => $ref_type]);
        // ... but the external key is a normal field, e.g. if a later import names another wikipedia page
        $test_name = 'another external key is no link change';
        $ref_key = $ref->cloned_linked(refs::CHANGE_OLD_KEY);
        $t->assert_false($test_name, $ref_key->is_link_changed($ref));

        $t->subheader($ts . 'sql delete');
        // TODO Prio 1 log deleting the link by logging the change of the external link to empty
        // the delete with and without log is covered by the horizontal tests, because an object with translations is
        // always deleted with log (sandbox::sql_delete), so a second test object would write another version of the fixture
        $t->assert_sql_delete($sc, $ref, [sql_type::LOG, sql_type::USER]);

        // the description of a reference in the language of the request (docs/llm/dev-log/2026-12-09_language_L4a.md)
        $t->subheader($ts . 'sql read in a language');
        $sc_lan = new sql_creator();
        $sc_lan->set_language(languages::TRANSLATE_ID);
        $t->assert_sql_by_id($sc_lan, new ref($t->usr1));
        $test_name = 'a reference in a language has an own statement';
        $sc_lan->reset(sql_db::POSTGRES);
        $qp = $ref->load_sql_by_id($sc_lan, $ref->id());
        $t->assert_text_contains($test_name, $qp->name, sql_creator::SEP . sql_creator::LAN);
        // negative: the default language builds the statement of today
        $test_name = 'a reference in the default language reads as before';
        $sc->reset(sql_db::POSTGRES);
        $qp = $ref->load_sql_by_id($sc, $ref->id());
        $t->assert_text_not_contains($test_name, $qp->name, sql_creator::SEP . sql_creator::LAN);

        $t->subheader($ts . 'sql write of a translation');
        $ref = $t_ref->reference();
        $trl = new translation(languages::TRANSLATE_ID);
        $trl->description = refs::PI_COM . ' ' . languages::TRANSLATE;
        $trl_chg = clone $trl;
        $trl_chg->description .= ' 2';
        $t->assert_sql_translation($ref->translation_object($trl), $ref->translation_object($trl_chg));
        $test_name = 'a reference has a description to translate';
        $t->assert_true($test_name, $ref->is_translatable());
        $test_name = '... but no name, because the external key is the same in every language';
        $t->assert($test_name, $ref->translation_fields(), [json_fields::DESCRIPTION]);
        $test_name = 'the delete of a reference removes its translations';
        $sc->reset(sql_db::POSTGRES);
        $qp = $ref->sql_delete($sc, $msg_lan, new sql_type_list([sql_type::LOG]));
        $t->assert_text_contains($test_name, $qp->sql, language::FLD_ID . ' <> ' . languages::DEFAULT_ID);
        $test_name = 'the removal of a translation of a reference is logged as a change of its description';
        $sc->reset(sql_db::POSTGRES);
        $qp = $ref->translation_object($trl)->sql_delete($sc, $msg_lan, new sql_type_list([sql_type::LOG, sql_type::USER]));
        $t->assert_text_not_contains($test_name, $qp->sql, new library()->class_to_table(change_link::class));
        $t->assert_msg($ts . 'the translation sql of a reference has no message', $msg_lan);

        $t->subheader($ts . 'base object handling');
        $ref = $t_ref->ref_filled();
        $t->assert_reset($ref);

        // the user row of a reference has only the fields of ref_fields::ALL_NAMES (sandbox::load_user_changes)
        $t->subheader($ts . 'row mapper');
        $usr_row = [
            ref_fields::FLD_ID => refs::PI_ID,
            ref_fields::FLD_EX_KEY => refs::PI_KEY,
            fields::FLD_URL => null,
            fields::FLD_DESCRIPTION => null,
            fields::FLD_EXCLUDED => null,
        ];
        $test_name = 'a user row without the phrase, the type and the source is mapped without a message';
        $ref_usr = $t_ref->reference();
        $ref_usr->row_mapper_sandbox($usr_row, $msg, true);
        $t->assert_msg($test_name, $msg);
        $test_name = '... with its external key';
        $t->assert($test_name, $ref_usr->get_external_key(), refs::PI_KEY);
        // the row mapper resets the object (db_object_seq_id::row_mapper) and sandbox::save_user_row loads the
        // user row into a reset clone, so the user row object has only the fields of the user row
        $test_name = '... and no type, which only the standard row has';
        $t->assert_null($test_name, $ref_usr->predicate_id());
        // negative: the type of a standard row is used
        $test_name = '... but a row with a type sets the type';
        $wp_id = $sys->typ_lst->ref_typ->id(ref_types::WIKIPEDIA);
        $ref_std = $t_ref->reference();
        $ref_std->row_mapper_sandbox($usr_row + [ref_fields::FLD_TYPE => $wp_id], $msg, true);
        $t->assert($test_name, $ref_std->predicate_id(), $wp_id);

        $t->subheader($ts . 'debug id');

        // the debug id names the phrase of the reference
        $test_name = 'the debug id shows the phrase';
        $ref_dsp = $t_ref->reference();
        $dsp = $ref_dsp->dsp_id();
        $t->assert_text_contains($test_name, $dsp, word_names::PI);

        // ... and the id of the reference
        $test_name = 'the debug id shows the id';
        $ref_dsp = $t_ref->reference();
        $dsp = $ref_dsp->dsp_id();
        $id_txt = (string)refs::PI_ID;
        $t->assert_text_contains($test_name, $dsp, $id_txt);

        // negative: a reference without id shows no id
        $test_name = 'the debug id of a reference without id';
        $ref_dsp = $t_ref->ref_filled_add();
        $dsp = $ref_dsp->dsp_id();
        $id_txt = (string)refs::PI_ID;
        $t->assert_text_not_contains($test_name, $dsp, $id_txt);

        $t->subheader($ts . 'read access (share)');
        // a non-public reference must not be disclosed to another user via a related-reference list
        // (idor); ref extends sandbox (is_readable_by) and ref_list has its own filter_readable_by
        global $sys;
        $private_id = $sys->typ_lst->shr_typ->id(share_types::PRIVATE);
        $ref_priv = $t_ref->reference();
        $ref_priv->set_owner_id($t->usr1->id);
        $ref_priv->set_share_id($private_id);
        $test_name = 'the owner may read their own private reference';
        $t->assert_true($test_name, $ref_priv->is_readable_by($t->usr1));
        $test_name = 'another user may not read a private reference';
        $t->assert_false($test_name, $ref_priv->is_readable_by($t->usr2));
        $ref_pub = $t_ref->reference();
        $ref_pub->set_owner_id($t->usr1->id);
        $ref_lst = new ref_list($t->usr2);
        $ref_lst->set_lst([$ref_priv, $ref_pub]);
        $ref_lst->filter_readable_by($t->usr2);
        $test_name = 'the readable filter keeps only the public reference for another user';
        $t->assert($test_name, count($ref_lst->lst()), 1);

        $t->subheader($ts . 'save');
        // the type is part of the prime index, so a reference without a type is refused before any
        // database access with a message instead of failing in the duplicate check
        $test_name = 'a reference without a type is not saved';
        $msg = new user_message();
        $ref_no_type = $t_ref->reference();
        $ref_no_type->set_predicate_id(null);
        $t->assert_false($test_name, $ref_no_type->save($msg));
        $t->assert_false($test_name, $msg->is_ok());

        $t->subheader($ts . 'api');
        $ref = $t_ref->reference1();
        $t->assert_api_json($ref);
        $ref = $t_ref->reference_plus();
        $t->assert_api($ref);

        $t->subheader($ts . 'api mapper');

        // the frontend sends the reference as api json, so the mapper must take the external key
        $test_name = 'the api mapper sets the external key of a reference';
        $msg = new user_message($t->usr1);
        $ref_map = new ref($t->usr1);
        $ref_map->api_mapper($t_ref->reference()->api_json_array([], $msg), $msg);
        $t->assert($test_name, $ref_map->get_external_key(), refs::PI_KEY);
        $msg->reset();

        $test_name = 'the api mapper ignores an empty external key';
        $ref_no_key = new ref($t->usr1);
        $api_json = [json_fields::ID => refs::PI_ID, json_fields::EXTERNAL_KEY => ''];
        $ref_no_key->api_mapper($api_json, $msg);
        $ext_key = $ref_no_key->get_external_key();
        $t->assert_null($test_name, $ext_key);
        $msg->reset();

        // an empty phrase id of e.g. an add form must not link the reference to a phrase
        $test_name = 'the api mapper ignores a phrase id of zero';
        $ref_map->api_mapper([json_fields::ID => refs::PI_ID, json_fields::PHRASE_ID => 0], $msg);
        $t->assert($test_name, $ref_map->phrase_id(), 0);
        $msg->reset();

        // a reference of a triple must stay linked to the triple and not move to the word with the same id
        $test_name = 'the api mapper keeps the negative phrase id of a triple';
        $trp_phr_id = triple_names::CANTON_ZURICH_ID * -1;
        $ref_map->api_mapper([json_fields::ID => refs::ZURICH_CANTON_WIKIDATA_ID, json_fields::PHRASE_ID => $trp_phr_id], $msg);
        $t->assert($test_name, $ref_map->phrase_id(), $trp_phr_id);
        $msg->reset();

        // the base url of a reference type is part of the pod setup, so a trusted source sets it
        $test_name = 'the trusted api mapper sets the base url of a reference type';
        $ref_typ = new ref_type();
        $ref_typ->api_mapper([json_fields::ID => ref_types::WIKIDATA_ID, json_fields::URL => refs::PI_URL], $msg, true);
        $t->assert($test_name, $ref_typ->url, refs::PI_URL);
        $msg->reset();

        // ... but never an api message of a frontend
        $test_name = 'the untrusted api mapper ignores the base url of a reference type';
        $ref_typ = new ref_type();
        $ref_typ->api_mapper([json_fields::ID => ref_types::WIKIDATA_ID, json_fields::URL => refs::PI_URL], $msg);
        $t->assert_null($test_name, $ref_typ->url);
        $msg->reset();

        $t->subheader($ts . 'api json array');
        // a reference sends the url and the external key
        $test_name = 'the url of a reference';
        $ref = $t_ref->reference_plus();
        $vars = $ref->api_json_array([], $msg);
        $t->assert($test_name, $vars[json_fields::URL] ?? '', refs::PI_URL);
        $t->assert($test_name, $vars[json_fields::EXTERNAL_KEY] ?? '', refs::PI_KEY);
        $msg->reset();

        // negative: a reference without a url sends an empty url
        $test_name = 'no url of a reference without url';
        $ref = $t_ref->reference();
        $vars = $ref->api_json_array([], $msg);
        $t->assert_null($test_name, $vars[json_fields::URL] ?? null);
        $msg->reset();

        // the plain api message names the phrase by its id
        $test_name = 'the phrase id of a reference';
        $ref = $t_ref->reference();
        $vars = $ref->api_json_array([], $msg);
        $t->assert($test_name, $vars[json_fields::PHRASE_ID] ?? 0, word_names::PI_ID);
        $t->assert_key_not_exists($test_name, json_fields::PHRASES, $vars);
        $msg->reset();

        // negative: with the phrase flag the phrase is nested instead of its id
        $test_name = 'the nested phrase of a reference';
        $ref = $t_ref->reference();
        $vars = $ref->api_json_array([api_types::INCL_PHRASES, api_types::TEST_MODE], $msg);
        $t->assert($test_name, $vars[json_fields::PHRASES][0][json_fields::NAME] ?? '', word_names::PI);
        $t->assert_key_not_exists($test_name, json_fields::PHRASE_ID, $vars);
        $msg->reset();

        // a page request sends the phrase itself, but a phrase that is not public only to its owner
        $page_typ = [api_types::INCL_RELATED, api_types::TEST_MODE];
        $test_name = 'the public phrase of a reference is sent with its name to every user';
        $ref = $t_ref->reference();
        $vars = $ref->api_json_array($page_typ, $msg, $t->usr2);
        $t->assert($test_name, $vars[json_fields::PHRASES][0][json_fields::NAME] ?? '', word_names::PI);
        $test_name = 'the private phrase of a reference is sent with its name to its owner';
        $wrd = $ref->phrase()->obj();
        $wrd->set_owner_id($t->usr1->id());
        $wrd->set_share_id($private_id);
        $vars = $ref->api_json_array($page_typ, $msg, $t->usr1);
        $t->assert($test_name, $vars[json_fields::PHRASES][0][json_fields::NAME] ?? '', word_names::PI);
        $test_name = '... but only its id to another user';
        $vars = $ref->api_json_array($page_typ, $msg, $t->usr2);
        $t->assert_key_not_exists($test_name, json_fields::PHRASES, $vars);
        $t->assert($test_name, $vars[json_fields::PHRASE_ID] ?? 0, word_names::PI_ID);
        $test_name = '... also if only the phrases are requested';
        $vars = $ref->api_json_array([api_types::INCL_PHRASES, api_types::TEST_MODE], $msg, $t->usr2);
        $t->assert_key_not_exists($test_name, json_fields::PHRASES, $vars);
        $msg->reset();

        // the source of a reference is sent by its id
        $test_name = 'the source id of a reference';
        $ref = $t_ref->reference_plus();
        $vars = $ref->api_json_array([], $msg);
        $t->assert($test_name, $vars[json_fields::SOURCE_ID] ?? 0, sources::WIKIDATA_ID);
        $msg->reset();

        // negative: a reference without a source sends no source id
        $test_name = 'no source id of a reference without source';
        $ref = $t_ref->reference();
        $vars = $ref->api_json_array([], $msg);
        $t->assert_key_not_exists($test_name, json_fields::SOURCE_ID, $vars);
        $msg->reset();

        // a page request sends the source itself, but a source that is not public only to its owner
        $test_name = 'the public source of a reference is sent with its name to every user';
        $ref = $t_ref->reference_plus();
        $vars = $ref->api_json_array($page_typ, $msg, $t->usr2);
        $t->assert($test_name, $vars[json_fields::SOURCE][json_fields::NAME] ?? '', $ref->get_source()->name());
        $test_name = 'the private source of a reference is sent with its name to its owner';
        $src = $ref->get_source();
        $src->set_owner_id($t->usr1->id());
        $src->set_share_id($private_id);
        $vars = $ref->api_json_array($page_typ, $msg, $t->usr1);
        $t->assert($test_name, $vars[json_fields::SOURCE][json_fields::NAME] ?? '', $src->name());
        $test_name = '... but not to another user';
        $vars = $ref->api_json_array($page_typ, $msg, $t->usr2);
        $t->assert_key_not_exists($test_name, json_fields::SOURCE, $vars);
        $test_name = '... and not to a request without a user';
        $vars = $ref->api_json_array($page_typ, $msg);
        $t->assert_key_not_exists($test_name, json_fields::SOURCE, $vars);
        $msg->reset();

        // the cached impact is sent if it has been calculated
        $test_name = 'the impact of a reference';
        $ref = $t_ref->reference();
        $ref->impact = impacts::MAX;
        $vars = $ref->api_json_array([], $msg);
        $t->assert($test_name, $vars[json_fields::IMPACT] ?? 0, impacts::MAX);
        $msg->reset();

        // negative: a reference without an impact sends no impact
        $test_name = 'no impact of a reference without impact';
        $ref = $t_ref->reference();
        $vars = $ref->api_json_array([], $msg);
        $t->assert_key_not_exists($test_name, json_fields::IMPACT, $vars);
        $msg->reset();

        // the time of the external page is sent with its time zone, so that the frontend can convert it
        $test_name = 'the page time of a refreshed wikipedia reference';
        $ref = $t_ref->reference_math_wikipedia();
        $ref->set_page_time(new DateTime(test_const::DUMMY_DATETIME));
        $vars = $ref->api_json_array([], $msg);
        $page_time = $vars[json_fields::PAGE_TIME] ?? '';
        $t->assert($test_name, $page_time, test_const::DUMMY_DATETIME);
        $msg->reset();

        // a reused reference must not keep the time of an earlier refresh
        $test_name = 'a reset reference has no page time';
        $ref->reset(true);
        $page_time = $ref->page_time()?->format(DateTimeInterface::ATOM);
        $t->assert_null($test_name, $page_time);

        // negative: a reference that has not been refreshed sends no page time
        $test_name = 'no page time of a reference without refresh';
        $ref = $t_ref->reference_math_wikipedia();
        $vars = $ref->api_json_array([], $msg);
        $t->assert_key_not_exists($test_name, json_fields::PAGE_TIME, $vars);
        $msg->reset();

        // a reference list sends one entry per reference
        $test_name = 'one entry per reference of a list';
        $ref_lst = $t_ref->ref_list_math();
        $vars = $ref_lst->api_json_array([], $msg);
        $t->assert($test_name, count($vars), 2);
        $t->assert($test_name, $vars[0][json_fields::ID] ?? 0, refs::PI_ID);
        $msg->reset();

        // negative: an empty reference list sends an empty list
        $test_name = 'an empty reference list';
        $ref_lst = $t_ref->list_empty();
        $vars = $ref_lst->api_json_array([], $msg);
        $t->assert($test_name, $vars, []);
        $msg->reset();

        // a reference type sends its name, code id and base url
        $test_name = 'the reference type';
        $ref_typ = $t_typ->ref_type();
        $ref_typ->url = refs::PI_URL;
        $vars = $ref_typ->api_json_array([], $msg);
        $t->assert($test_name, $vars[json_fields::CODE_ID] ?? '', ref_types::WIKIDATA);
        $t->assert($test_name, $vars[json_fields::URL] ?? '', refs::PI_URL);
        $msg->reset();

        // negative: a reference type without a base url sends an empty url
        $test_name = 'no url of a reference type without url';
        $ref_typ = $t_typ->ref_type();
        $vars = $ref_typ->api_json_array([], $msg);
        $t->assert_null($test_name, $vars[json_fields::URL] ?? null);
        $msg->reset();

        $t->subheader($ts . 'frontend');
        $ref = $t_ref->reference_plus();
        $t->assert_api_to_ui($ref, new ref_ui());

        $test_name = 'the frontend reference reads the page time of the refresh';
        $ref = $t_ref->reference_math_wikipedia();
        $ref->set_page_time(new DateTime(test_const::DUMMY_DATETIME));
        $ref_ui = new ref_ui($ref->api_json([api_types::TEST_MODE]));
        $t->assert($test_name, $ref_ui->page_time, test_const::DUMMY_DATETIME);

        // negative: a reference without refresh has no page time in the frontend
        $test_name = 'a frontend reference without refresh has no page time';
        $ref_ui = new ref_ui($t_ref->reference_math_wikipedia()->api_json([api_types::TEST_MODE]));
        $t->assert_null($test_name, $ref_ui->page_time);

        // the ref edit view shows the last update time and the system calculated impact as
        // display only info, because the user can never change these two db fields
        global $ui_sys, $mtr;
        $form = new system_form();
        $ref_ui = $t_ref->ref_info_ui();
        $test_name = 'the ref edit view shows the time of the last update';
        $t->assert_text_contains($test_name, $form->show_last_update($ref_ui),
            date_format(new DateTime(test_const::DUMMY_DATETIME), $ui_sys->cfg->date_time_format()));
        $test_name = 'the ref edit view shows the impact as read only text';
        $t->assert_text_contains($test_name, $form->show_impact($ref_ui), (string)impacts::MAX);
        // the ref default page shows the linked phrase, the type, the external key, the url
        // and the source, each behind the label of the matching form field
        $test_name = 'the ref page links the phrase the reference belongs to';
        $t->assert_text_contains($test_name, $form->show_ref_phrase($ref_ui), word_names::PI);
        $test_name = 'the ref page shows the reference type behind its label';
        $t->assert_text_contains($test_name, $form->show_ref_type($ref_ui), ref_types::WIKIDATA);
        $test_name = 'the ref page shows the external key behind its label';
        $t->assert_text_contains($test_name, $form->show_ref_key($ref_ui), refs::PI_KEY);
        $test_name = 'the ref page shows the url as a link to the external page';
        $t->assert_text_contains($test_name, $form->show_ref_url($ref_ui),
            '<a href="' . refs::PI_URL . '">');
        $test_name = 'the ref page links the source of the reference';
        $t->assert_text_contains($test_name, $form->show_ref_source($ref_ui), sources::SIB);
        // the last update and the impact are written by the system, so a reference that has
        // never been updated or ranked shows no lonely labels; unlike a user-settable field
        // there is nothing the user could fill in behind them
        $ref_plain = new ref_ui($t_ref->reference()->api_json([api_types::TEST_MODE]));
        $test_name = 'a never updated ref shows no last update line';
        $t->assert($test_name, $form->show_last_update($ref_plain), '');
        $test_name = 'a not yet ranked ref shows no impact line';
        $t->assert($test_name, $form->show_impact($ref_plain), '');
        // negative: the user-settable fields keep their label if the field is not set, so that the
        // user sees which field is empty; a new reference of an add form has nothing set at all
        $test_name = 'a ref without an url shows only the url label';
        $t->assert($test_name, $form->show_ref_url($ref_plain), $t->labeled(msg_id::FORM_FIELD_URL, ''));
        $test_name = 'a ref without a source shows only the source label';
        $t->assert($test_name, $form->show_ref_source($ref_plain), $t->labeled(msg_id::FORM_SELECT_SOURCE, ''));
        $test_name = 'a new ref shows only the phrase label';
        $ref_empty = new ref_ui();
        $t->assert($test_name, $form->show_ref_phrase($ref_empty), $t->labeled(msg_id::FORM_SELECT_PHRASE, ''));
        $test_name = 'a new ref shows only the reference type label';
        $t->assert($test_name, $form->show_ref_type($ref_empty), $t->labeled(msg_id::FORM_SELECT_REF_TYPE, ''));
        $test_name = 'a new ref shows only the external key label';
        $t->assert($test_name, $form->show_ref_key($ref_empty), $t->labeled(msg_id::FORM_FIELD_EXTERNAL_KEY, ''));
        // the phrase of a reference cannot be changed, so the ref edit form has no phrase field
        // and names the word or triple in the form title instead
        $test_name = 'the ref edit form title names the change of a reference';
        $ttl_html = $form->form_tile(views::REF_EDIT, msg_id::FORM_TITLE_REF_EDIT, $ref_ui);
        $t->assert_text_contains($test_name, $ttl_html, $mtr->txt(msg_id::FORM_TITLE_REF_EDIT));
        $test_name = 'the ref edit form title links the phrase of the reference';
        $t->assert_text_contains($test_name, $ttl_html, $ref_ui->phrase()->name_link());
        // a reference whose phrase is known by its id only (e.g. a test render from the url
        // values) has no phrase name, so the title shows no link without a name
        $test_name = 'the ref edit form title of a phrase without name has no phrase link';
        $ttl_plain_html = $form->form_tile(views::REF_EDIT, msg_id::FORM_TITLE_REF_EDIT, $ref_plain);
        $t->assert_text_not_contains($test_name, $ttl_plain_html, '<a ');
        // the add ref view of a word page gets the word by the url (ref_list::add_link), so its phrase
        // field shows the word; a test render reads no phrase, so the word is taken from the given list
        $msg_ui = new user_message_ui();
        $phr_lst_ui = new phrase_list_ui();
        $phr_lst_ui->add($ref_ui->phrase(), $msg_ui);
        // only the input before the datalist, because the options of the datalist name the suggested phrases too
        $test_name = 'the add ref view shows the word of the reference in the phrase field';
        $phr_html = $form->form_phrase($ref_ui, views::REF_ADD, $msg_ui, components::FORM_PHRASE_REF_CODE_ID,
            $phr_lst_ui, true);
        $t->assert_text_contains($test_name, (string)strstr($phr_html, '<datalist', true), 'value="' . word_names::PI . '"');
        // negative: a new reference without a phrase shows an empty phrase field, but still the suggestions
        $test_name = 'the add ref view of a new reference shows an empty phrase field';
        $phr_html = $form->form_phrase($ref_empty, views::REF_ADD, $msg_ui, components::FORM_PHRASE_REF_CODE_ID,
            $phr_lst_ui, true);
        $t->assert_text_not_contains($test_name, (string)strstr($phr_html, '<datalist', true), 'value=');
        // the suggested phrases of the add ref view are sorted by name like the other phrase fields,
        // so "CHF" is shown before "Pi" although the list has it after "Pi"
        $test_name = 'the add ref view sorts the suggested phrases by name';
        $phr_sort_lst = clone $phr_lst_ui;
        $phr_sort_lst->add($t_wrd->chf_ui()->phrase(), $msg_ui);
        $phr_html = $form->form_phrase($ref_ui, views::REF_ADD, $msg_ui, components::FORM_PHRASE_REF_CODE_ID,
            $phr_sort_lst, true);
        $pos_chf = strpos($phr_html, 'value="' . words::CHF . '"');
        $pos_pi = strpos($phr_html, 'value="' . word_names::PI . '"', strpos($phr_html, '<datalist'));
        $t->assert_true($test_name, $pos_chf !== false and $pos_pi !== false and $pos_chf < $pos_pi);

        // the 'is a' concepts of conceptnet that the add word button suggests as triples; a given answer in the
        // format of the conceptnet query api, because a unit test reads no live api
        $t->subheader($ts . 'conceptnet is a');
        $cpn = new ref_link_conceptnet();
        $cn_end = fn(string $label, string $lan) => [
            ref_link_conceptnet::CN_END => [
                ref_link_conceptnet::CN_LABEL => $label,
                ref_link_conceptnet::CN_LANGUAGE => $lan,
            ]
        ];
        $cn_answer = [ref_link_conceptnet::CN_EDGES => [
            $cn_end(word_names::CITY, ref_link_conceptnet::LANGUAGE),
            $cn_end(word_names::CITY, ref_link_conceptnet::LANGUAGE),
            $cn_end(self::CN_HAMBURG, ref_link_conceptnet::LANGUAGE),
            $cn_end(self::CN_STADT, self::CN_GERMAN),
            $cn_end(self::CN_PORT, ref_link_conceptnet::LANGUAGE),
        ]];
        $test_name = 'the english is a concepts are suggested each once';
        $t->assert($test_name, $cpn->names_of_answer($cn_answer, self::CN_HAMBURG), [word_names::CITY, self::CN_PORT]);
        // negative: an answer without edges e.g. of an unknown concept suggests nothing
        $test_name = 'an answer without is a edges suggests no parent';
        $t->assert($test_name, $cpn->names_of_answer([], self::CN_HAMBURG), []);
        $test_name = 'the concept key is the lower case name with underscores';
        $t->assert($test_name, $cpn->concept_key(self::CN_NEW_YORK), self::CN_NEW_YORK_KEY);

        $t->subheader($ts . 'import and export');
        $t->assert_ex_and_import($t_ref->reference(), $t->usr_system);
        $t->assert_ex_and_import($t_ref->ref_filled(), $t->usr_system);
        $json_file = 'unit/ref/wikipedia.json';
        $t->assert_json_file(new ref($t->usr1), $json_file);

        // the source of a reference is exported by its name
        $test_name = 'export source name';
        $ref = $t_ref->reference_plus();
        $exp = $ref->export_json($msg, [], false);
        $t->assert($test_name, $exp[json_fields::SOURCE_NAME], sources::WIKIDATA);
        $msg->reset();

        // negative: a reference without source exports no source name
        $test_name = 'export no source name';
        $ref = $t_ref->reference();
        $exp = $ref->export_json($msg, [], false);
        $t->assert_key_not_exists($test_name, json_fields::SOURCE_NAME, $exp);
        $msg->reset();

        // the reference type is exported by its code id instead of the predicate
        $test_name = 'export type name';
        $ref = $t_ref->reference();
        $exp = $ref->export_json($msg, [], false);
        $t->assert($test_name, $exp[json_fields::TYPE_NAME], ref_types::WIKIDATA);
        $t->assert_key_not_exists($test_name, json_fields::PREDICATE, $exp);
        $msg->reset();

        // negative: a reference without type exports no type name
        $test_name = 'export no type name';
        $ref = $t_ref->reference_user();
        $exp = $ref->export_json($msg, [], false);
        $t->assert_key_not_exists($test_name, json_fields::TYPE_NAME, $exp);
        $msg->reset();

        // the external key of a reference is exported as its name
        $test_name = 'export external key';
        $ref = $t_ref->reference();
        $exp = $ref->export_json($msg, [], false);
        $t->assert($test_name, $exp[json_fields::NAME], refs::PI_KEY);
        $msg->reset();

        // negative: a reference without external key exports no name
        $test_name = 'export no external key';
        $ref = $t_ref->reference_user();
        $exp = $ref->export_json($msg, [], false);
        $t->assert_key_not_exists($test_name, json_fields::NAME, $exp);
        $msg->reset();

        // the description of a reference is exported
        $test_name = 'export description';
        $ref = $t_ref->reference();
        $exp = $ref->export_json($msg, [], false);
        $t->assert($test_name, $exp[json_fields::DESCRIPTION], refs::PI_COM);
        $msg->reset();

        // negative: a reference without description exports no description
        $test_name = 'export no description';
        $ref = $t_ref->reference();
        $ref->description = null;
        $exp = $ref->export_json($msg, [], false);
        $t->assert_key_not_exists($test_name, json_fields::DESCRIPTION, $exp);
        $msg->reset();

        // the translations of the description like the ones of a word (docs/llm/dev-log/2026-12-09_language_L4a.md)
        $test_name = 'the import reads the translation of a reference';
        $imp_msg = new user_message($t->usr1);
        $trl_json = [languages::TRANSLATE => [json_fields::DESCRIPTION => refs::PI_COM . ' ' . languages::TRANSLATE]];
        $ref_json = [json_fields::NAME => refs::PI_KEY, json_fields::TRANSLATIONS => $trl_json];
        $ref_in = new ref($t->usr1);
        $ref_in->import_mapper($ref_json, $imp_msg);
        $t->assert($test_name, $ref_in->trl_lst?->get(languages::TRANSLATE_ID)?->description, refs::PI_COM . ' ' . languages::TRANSLATE);
        $test_name = '... which the export writes';
        $exp = $ref_in->export_json($imp_msg, [], false);
        $t->assert($test_name, $exp[json_fields::TRANSLATIONS] ?? [], $trl_json);
        // negative: a name in a language is reported, because the external key is the same in every language
        $test_name = 'a translated name of a reference is reported';
        $ref_json[json_fields::TRANSLATIONS] = [languages::TRANSLATE => [json_fields::NAME => refs::PI_KEY]];
        $ref_in = new ref($t->usr1);
        $ref_in->import_mapper($ref_json, $imp_msg);
        $t->assert_false($test_name, $imp_msg->is_ok());
        $imp_msg->reset();
        // negative: a reference without translations in the import keeps the translations of the database
        $test_name = 'a reference imported without translations keeps the ones of the database';
        unset($ref_json[json_fields::TRANSLATIONS]);
        $ref_in = new ref($t->usr1);
        $ref_in->import_mapper($ref_json, $imp_msg);
        $t->assert_null($test_name, $ref_in->trl_lst);

        // the url of a reference is exported
        $test_name = 'export url';
        $ref = $t_ref->reference_plus();
        $exp = $ref->export_json($msg, [], false);
        $t->assert($test_name, $exp[json_fields::URL], refs::PI_URL);
        $msg->reset();

        // negative: a reference without url exports no url
        $test_name = 'export no url';
        $ref = $t_ref->reference();
        $exp = $ref->export_json($msg, [], false);
        $t->assert_key_not_exists($test_name, json_fields::URL, $exp);
        $msg->reset();

        // the phrase of a reference is exported by its name
        $test_name = 'export phrase name';
        $ref = $t_ref->reference();
        $exp = $ref->export_json($msg, [], false);
        $t->assert($test_name, $exp[json_fields::FROM_PHRASE], word_names::PI);
        $msg->reset();

        // negative: a reference without phrase exports no phrase
        $test_name = 'export no phrase name';
        $ref = $t_ref->reference_user();
        $exp = $ref->export_json($msg, [], false);
        $t->assert_key_not_exists($test_name, json_fields::FROM_PHRASE, $exp);
        $msg->reset();

        // the "refs" part of a word or triple import json must be a list of objects, because
        // import_mapper expects an array; the check guards the mapper call in
        // word::import_mapper and triple::import_mapper against an uncaught fatal
        $ref_json = [
            [json_fields::NAME => refs::PI_KEY, json_fields::TYPE_NAME => refs::WIKIDATA_TYPE]
        ];
        $test_name = 'a list of reference objects can be mapped by the import';
        $t->assert_true($test_name, ref::import_list_valid($ref_json));
        $test_name = 'a list of several reference objects can be mapped by the import';
        $ref_json[] = [json_fields::NAME => refs::MATH_KEY, json_fields::TYPE_NAME => refs::WIKIDATA_TYPE];
        $t->assert_true($test_name, ref::import_list_valid($ref_json));
        // a phrase without any reference names an empty list, so nothing is mapped and nothing
        // is reported to the user
        $test_name = 'an empty reference list can be mapped by the import';
        $t->assert_true($test_name, ref::import_list_valid([]));

        // negative: the compact form that names the reference type as the key and the external
        // key as the value is the format that has ended an import with a fatal
        $test_name = 'a reference map of the type to the key cannot be mapped by the import';
        $t->assert_false($test_name, ref::import_list_valid([
            refs::WIKIDATA_TYPE => refs::PI_KEY
        ]));
        $test_name = 'a reference list with a text entry cannot be mapped by the import';
        $t->assert_false($test_name, ref::import_list_valid([refs::PI_KEY]));
        // one object instead of a list of objects reads like a map of the field names, so it
        // cannot be mapped either
        $test_name = 'a single reference object cannot be mapped by the import';
        $t->assert_false($test_name, ref::import_list_valid(
            [json_fields::NAME => refs::PI_KEY, json_fields::TYPE_NAME => refs::WIKIDATA_TYPE]));
        $test_name = 'a reference given as a text cannot be mapped by the import';
        $t->assert_false($test_name, ref::import_list_valid(refs::PI_KEY));
        // a valid entry after an invalid one must not overrule the invalid entry
        $test_name = 'a reference list is only valid if every entry is an object';
        $t->assert_false($test_name, ref::import_list_valid([
            refs::PI_KEY,
            [json_fields::NAME => refs::MATH_KEY, json_fields::TYPE_NAME => refs::WIKIDATA_TYPE]
        ]));

    }

    /**
     * test the SQL statement creation for a value phrase link list in all SQL dialect
     * and check if the statement name is unique
     *
     * @param test_cleanup $t the test environment
     * @param sql_creator $sc the test database connection
     * @param ref $ref the reference object for which the load by link ids sql statement creation should be tested
     * @return void
     */
    private function assert_sql_link_ids(
        test_cleanup $t,
        sql_creator  $sc,
        ref          $ref): void
    {
        // check the Postgres query syntax
        $sc->reset(sql_db::POSTGRES);
        $qp = $ref->load_sql_by_link_ids($sc, 1, 2);
        $t->assert_qp($qp, $sc->db_type);

        // check the MySQL query syntax
        $sc->reset(sql_db::MYSQL);
        $qp = $ref->load_sql_by_link_ids($sc, 1, 2);
        $t->assert_qp($qp, $sc->db_type);
    }

    /**
     * check the sql to load a reference by its external key for both database dialects
     *
     * @param test_cleanup $t the test environment
     * @param sql_creator $sc the sql creator that is reset for each dialect
     * @param ref $ref the reference whose query is checked
     */
    private function assert_sql_ex_key(
        test_cleanup $t,
        sql_creator  $sc,
        ref          $ref): void
    {
        // check the Postgres query syntax
        $sc->reset(sql_db::POSTGRES);
        $qp = $ref->load_sql_by_ex_key($sc, refs::PI_KEY);
        $t->assert_qp($qp, $sc->db_type);

        // check the MySQL query syntax
        $sc->reset(sql_db::MYSQL);
        $qp = $ref->load_sql_by_ex_key($sc, refs::PI_KEY);
        $t->assert_qp($qp, $sc->db_type);
    }

}

