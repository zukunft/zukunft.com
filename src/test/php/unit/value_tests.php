<?php

/*

  test/unit/value.php - unit testing of the VALUE functions
  -------------------
  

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

include_once paths::DB . 'sql.php';
include_once paths::DB . 'sql_type_list.php';
include_once paths::EXPORT . 'export_type.php';
include_once paths::MODEL_GROUP . 'group_id.php';
include_once paths::MODEL_HELPER . 'config_numbers.php';
include_once paths::MODEL_SANDBOX . 'sandbox.php';
include_once paths::MODEL_VALUE . 'value_time_series.php';
include_once paths::MODEL_VALUE . 'value_obj.php';
include_once paths::SHARED_CONST . 'sources.php';
include_once paths::SHARED_CONST_FIELDS . 'fields.php';
include_once paths::SHARED_ENUM . 'languages.php';
include_once paths::SHARED_ENUM . 'messages.php';
include_once paths::SHARED . 'json_fields.php';
include_once paths::SHARED_TYPES . 'db_cache_types.php';

use Zukunft\ZukunftCom\main\php\cfg\db\sql;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type_list;
use Zukunft\ZukunftCom\main\php\cfg\export\export_type;
use Zukunft\ZukunftCom\main\php\cfg\group\group;
use Zukunft\ZukunftCom\main\php\cfg\group\group_id;
use Zukunft\ZukunftCom\main\php\cfg\helper\config_numbers;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_multi;
use Zukunft\ZukunftCom\main\php\cfg\user\user_db;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\cfg\value\value_list;
use Zukunft\ZukunftCom\main\php\cfg\value\value_geo;
use Zukunft\ZukunftCom\main\php\cfg\value\value_obj;
use Zukunft\ZukunftCom\main\php\cfg\value\value_text;
use Zukunft\ZukunftCom\main\php\cfg\value\value_time;
use Zukunft\ZukunftCom\main\php\cfg\value\value_time_series;
use Zukunft\ZukunftCom\main\php\shared\api;
use Zukunft\ZukunftCom\main\php\shared\const\groups;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\shared\const\sources;
use Zukunft\ZukunftCom\main\php\web\component\execute\system_form;
use Zukunft\ZukunftCom\main\php\web\value\value as value_ui;
use Zukunft\ZukunftCom\main\php\web\user\user_message as user_message_ui;
use Zukunft\ZukunftCom\main\php\shared\const\values;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\web\sandbox\sandbox_value as sandbox_value_ui;
use Zukunft\ZukunftCom\main\php\shared\types\api_types;
use Zukunft\ZukunftCom\main\php\shared\types\api_type_list;
use Zukunft\ZukunftCom\main\php\shared\types\db_cache_types;
use Zukunft\ZukunftCom\main\php\shared\types\protection_types;
use Zukunft\ZukunftCom\main\php\shared\types\share_types;
use Zukunft\ZukunftCom\test\php\const\formula_names;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;
use Zukunft\ZukunftCom\test\php\create\test_groups;
use Zukunft\ZukunftCom\test\php\create\test_phrases;
use Zukunft\ZukunftCom\test\php\create\test_sources;
use Zukunft\ZukunftCom\test\php\create\test_terms;
use Zukunft\ZukunftCom\test\php\create\test_const;
use Zukunft\ZukunftCom\test\php\create\test_values;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;
use Zukunft\ZukunftCom\test\php\utils\test_lib;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\group_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\source_fields;
use Zukunft\ZukunftCom\main\php\shared\const\words as shared_words;
use DateTime;
use DateTimeInterface;

class value_tests
{
    // the id of the word converted in the api json of a value, above the ids of the other phrases of the value
    const int CONVERTED_PHRASE_ID = 9001;
    // the description of a converted value, which names the conversion
    const string CONVERTED_DESCRIPTION = 'in USD of 2022 at purchasing power parities';
    // a language code that languages.csv does not have
    const string LANGUAGE_UNKNOWN = 'xx_unknown';

    function run(test_cleanup $t): void
    {
        global $sys;

        // init
        $msg = new user_message();
        $msg_ui = new user_message_ui();
        $db_con = new sql_db();
        $sc = new sql_creator();
        $tl = new test_lib();
        $t_val = new test_values($t);
        $t_grp = new test_groups($t);
        $t_phr = new test_phrases($t);
        $t_trm = new test_terms($t);
        $trm_lst = $t_trm->term_list_all();
        $t->name = 'value->';
        $t->resource_path = 'db/value/';

        // start the test section (ts)
        $ts = 'unit value ';
        $t->header($ts);

        $t->subheader($ts . 'value object selection');
        $test_name = 'create a numeric value object';
        $val = new value_obj()->get($t->usr1, values::PI_LONG);
        $t->assert($test_name, $val::class, value::class);
        $test_name = 'create a time value object';
        $val = new value_obj()->get($t->usr1, new DateTime(values::TIME));
        $t->assert($test_name, $val::class, value_time::class);
        $test_name = 'create a text value object';
        $val = new value_obj()->get($t->usr1, values::TEXT);
        $t->assert($test_name, $val::class, value_text::class);
        $test_name = 'create a geolocation value object';
        $val = new value_obj()->get($t->usr1, values::GEO);
        $t->assert($test_name, $val::class, value_geo::class);

        // e.g. a result of a use case whose phrases are not yet imported
        $test_name = 'a value whose phrases are not found is not loaded';
        $val = new value($t->usr1);
        $val_found = $val->load_by_names([], $msg, $t_phr->list_empty());
        $t->assert($test_name, $val_found, 0);
        $test_name = '... and the user is told that the phrases are not found';
        // the expected text with the names filled in like the message of the load, here without names
        $exp_msg = new user_message();
        $exp_msg->add(msg_id::PHRASE_NAME_NOT_FOUND, [msg_id::VAR_NAME => '']);
        $t->assert_msg_false($test_name, $msg, $exp_msg->text());

        // the frontend sends the group name that the user has typed in the value form as the name of the value
        $t->subheader($ts . 'group name');
        $test_name = 'the name of the api json is the name given to the group of the value';
        $val = $t_val->value_pi_math();
        $api_json = $val->api_json_array([api_types::INCL_PHRASES], $msg);
        $api_json[json_fields::NAME] = groups::TN_VALUE_WORKFLOW;
        $val_named = new value($t->usr1);
        $val_named->api_mapper($api_json, $msg);
        $t->assert($test_name, $val_named->grp()->name_given(), groups::TN_VALUE_WORKFLOW);
        $test_name = 'without a name in the api json the group gets no given name';
        $val_unnamed = new value($t->usr1);
        $val_unnamed->api_mapper($val->api_json_array([api_types::INCL_PHRASES], $msg), $msg);
        $t->assert($test_name, $val_unnamed->grp()->name_given(), '');
        // ... and the backend sends the given name back, else the frontend could never show a saved name
        $test_name = 'the api json of a value with a named group has the given name';
        $named_json = $t_val->value($msg)->api_json_array([api_types::INCL_PHRASES], $msg);
        $t->assert($test_name, $named_json[json_fields::NAME] ?? '', groups::TN_READ);
        $test_name = 'the api json of a value named only by its phrases has no name';
        $unnamed_json = $val->api_json_array([api_types::INCL_PHRASES], $msg);
        $t->assert_key_not_exists($test_name, json_fields::NAME, $unnamed_json);
        $test_name = 'the export json of a value with a named group has the given name';
        $named_ex_json = $t_val->value($msg)->export_json($msg, [], false);
        $t->assert($test_name, $named_ex_json[json_fields::NAME] ?? '', groups::TN_READ);
        $test_name = '... which the import takes as the given name of the group';
        $val_imported = new value($t->usr1);
        $val_imported->import_mapper($named_ex_json, $msg);
        $t->assert($test_name, $val_imported->grp()->name_given(), groups::TN_READ);
        $msg->reset();
        $test_name = 'the export json of a value named only by its phrases has no name';
        $unnamed_ex_json = $val->export_json($msg, [], false);
        $t->assert_key_not_exists($test_name, json_fields::NAME, $unnamed_ex_json);
        $test_name = '... so the import gives no name to the group';
        $val_imported = new value($t->usr1);
        $val_imported->import_mapper($unnamed_ex_json, $msg);
        $t->assert($test_name, $val_imported->grp()->name_given(), '');
        $msg->reset();
        $test_name = 'the export json of a value has the description of its group';
        $described_ex_json = $t_val->value_with_description()->export_json($msg, [], false);
        $t->assert($test_name, $described_ex_json[json_fields::DESCRIPTION] ?? '', groups::TN_READ_COM);
        $test_name = '... which the import takes as the description of the group';
        $val_imported = new value($t->usr1);
        $val_imported->import_mapper($described_ex_json, $msg);
        $t->assert($test_name, $val_imported->get_description() ?? '', groups::TN_READ_COM);
        $msg->reset();
        // negative: a value without a description exports no empty description field
        $test_name = 'the export json of a value without a description has no description';
        $t->assert_key_not_exists($test_name, json_fields::DESCRIPTION, $unnamed_ex_json);

        // the description of a value in another language is the translation of its group
        $test_name = 'the import takes the translated description of a value as a translation of its group';
        $desc_de = groups::TN_READ_COM . ' ' . languages::TRANSLATE;
        $trl_json = [languages::TRANSLATE => [json_fields::DESCRIPTION => $desc_de]];
        $translated_json = $described_ex_json + [json_fields::TRANSLATIONS => $trl_json];
        $val_imported = new value($t->usr1);
        $val_imported->import_mapper($translated_json, $msg);
        $trl_in = $val_imported->grp()->trl_lst?->get(languages::TRANSLATE_ID);
        $t->assert($test_name, $trl_in?->description, $desc_de);
        $test_name = '... which the export of the value writes';
        $exp = $val_imported->export_json($msg, [], false);
        $t->assert($test_name, $exp[json_fields::TRANSLATIONS] ?? [], $trl_json);
        // negative: the phrase data of a page has the description only in the language of the page
        $test_name = '... but not if the export excludes the translations';
        $exp = $val_imported->export_json($msg, [export_type::EXCL_TRANSLATIONS], false);
        $t->assert_key_not_exists($test_name, json_fields::TRANSLATIONS, $exp);
        $test_name = 'a value with a translation but without a description saves the texts of its group';
        unset($translated_json[json_fields::NAME], $translated_json[json_fields::DESCRIPTION]);
        $val_imported = new value($t->usr1);
        $val_imported->import_mapper($translated_json, $msg);
        $t->assert_true($test_name, $val_imported->grp()->has_texts());
        // negative: a value without texts writes no group row and no translation
        $test_name = '... but a value without name, description and translation does not';
        $val_imported = new value($t->usr1);
        $val_imported->import_mapper($unnamed_ex_json, $msg);
        $t->assert_false($test_name, $val_imported->grp()->has_texts());
        $test_name = '... and it exports no translations';
        $exp = $val_imported->export_json($msg, [], false);
        $t->assert_key_not_exists($test_name, json_fields::TRANSLATIONS, $exp);
        $msg->reset();
        // negative: an unknown language is reported with its code
        $test_name = 'an unknown language of a translated value description is reported';
        $unknown_json = $described_ex_json;
        $unknown_json[json_fields::TRANSLATIONS] = [self::LANGUAGE_UNKNOWN => [json_fields::DESCRIPTION => $desc_de]];
        $val_imported = new value($t->usr1);
        $val_imported->import_mapper($unknown_json, $msg);
        $t->assert_msg_false($test_name, $msg, self::LANGUAGE_UNKNOWN);

        $test_name = 'fill takes over the given group name';
        $val_filled = $t_val->value($msg)->clone_reset();
        $val_filled->fill($t_val->value($msg), $t->usr1);
        $t->assert($test_name, $val_filled->grp()->name_given(), groups::TN_READ);
        $test_name = 'fill never turns the name generated from the phrases into a given name';
        $val_filled = $val->clone_reset();
        $val_filled->fill($val, $t->usr1);
        $t->assert($test_name, $val_filled->grp()->name_given(), '');

        // a table shows the source of a value as the tooltip of the number, so the api message that
        // brings the values brings their sources too and the frontend needs no extra call
        $t->subheader($ts . 'source');
        $test_name = 'the api json of a value nests its source if the sources are asked';
        $val_src = $t_val->value_pi_math();
        $val_src->set_source(new test_sources($t)->source_reserved());
        $src_json = $val_src->api_json_array([api_types::INCL_SOURCES, api_types::TEST_MODE], $msg);
        $t->assert($test_name, $src_json[json_fields::SOURCE][json_fields::URL] ?? '', sources::SIB_URL);
        $test_name = '... so the frontend has the source name without a load';
        $src_ui = new value_ui();
        $src_ui->api_mapper($src_json, new user_message_ui());
        $t->assert($test_name, $src_ui->src?->name() ?? '', sources::SIB);
        // negative: the plain api message stays small
        $test_name = '... but not if the sources are not asked';
        $t->assert_key_not_exists($test_name, json_fields::SOURCE, $val_src->api_json_array([api_types::TEST_MODE], $msg));
        // a source that is not public is sent only to a user who may read it, so the api passes its user
        $test_name = 'the api json of a value nests a private source for its owner';
        $src_priv = new test_sources($t)->source_reserved();
        $src_priv->set_owner_id($t->usr1->id);
        $src_priv->set_share_id($sys->typ_lst->shr_typ->id(share_types::PRIVATE));
        $val_src->set_source($src_priv);
        $priv_json = $val_src->api_json_array([api_types::INCL_SOURCES, api_types::TEST_MODE], $msg, $t->usr1);
        $t->assert_key_exists($test_name, json_fields::SOURCE, $priv_json);
        // negative: another user does not see the private source
        $test_name = '... but not for another user';
        $priv_json = $val_src->api_json_array([api_types::INCL_SOURCES, api_types::TEST_MODE], $msg, $t->usr2);
        $t->assert_key_not_exists($test_name, json_fields::SOURCE, $priv_json);
        $test_name = 'the values related to a word ask for the sources and keep the test mode';
        $rel_typ = new api_type_list([api_types::TEST_MODE])->values_related();
        $t->assert_true($test_name, $rel_typ->include_sources() and $rel_typ->test_mode());
        $test_name = 'the values of each phrase are loaded with a call of their own if asked';
        $per_phr_typ = new api_type_list([api_types::LOAD_PER_PHRASE]);
        $t->assert_true($test_name, $per_phr_typ->load_per_phrase());
        // negative: without the flag the phrases are loaded with one call
        $test_name = '... but not without the flag';
        $one_call_typ = new api_type_list([api_types::TEST_MODE]);
        $t->assert_false($test_name, $one_call_typ->load_per_phrase());

        // the description that the user types in the change value view is the description of the group
        $t->subheader($ts . 'description');
        // the api json is taken before the group of the value is filled below
        $desc_json = $val->api_json_array([api_types::INCL_PHRASES], $msg);
        $desc_json[json_fields::DESCRIPTION] = groups::TN_READ_COM;
        $test_name = 'a group that carries neither a given name nor a description differs from the stored group';
        $grp_db = $t_val->value($msg)->grp();
        $grp_db->set_description(groups::TN_READ_COM);
        $grp_req = $val->grp();
        $t->assert_false($test_name, $grp_req->no_diff($grp_db, $msg));
        $test_name = '... but keeps both, because the save fills it from the stored group first';
        $grp_req->fill($grp_db, $t->usr1);
        $fld_names = $grp_req->db_fields_changed($grp_db, $msg, new sql_type_list([sql_type::UPDATE]))->names();
        $t->assert_false($test_name, in_array(group_fields::FLD_NAME, $fld_names));
        $t->assert_false($test_name, in_array(fields::FLD_DESCRIPTION, $fld_names));
        $test_name = 'the description of the api json is the description of the group of the value';
        $val = new value($t->usr1);
        $val->api_mapper($desc_json, $msg);
        $t->assert($test_name, $val->grp()->get_description(), groups::TN_READ_COM);
        $test_name = '... which is written to a new group row without the name generated from the phrases';
        $grp_empty = $val->grp()->clone_reset();
        $fld_names = $val->grp()->db_fields_changed($grp_empty, $msg, new sql_type_list([sql_type::INSERT]))->names();
        $t->assert_true($test_name, in_array(fields::FLD_DESCRIPTION, $fld_names));
        $t->assert_false($test_name, in_array(group_fields::FLD_NAME, $fld_names));
        // the frontend sends the source selected in the value form by its id
        $test_name = 'the source id of the api json is the source of the value, so that the save writes it';
        $src_json = $desc_json;
        $src_json[json_fields::SOURCE_ID] = sources::BFS_ID;
        $val = new value($t->usr1);
        $val->api_mapper($src_json, $msg);
        $t->assert($test_name, $val->get_source_id(), sources::BFS_ID);
        $test_name = '... which a source name in the same api json does not drop';
        $src_json[json_fields::SOURCE_NAME] = sources::BFS;
        $val = new value($t->usr1);
        $val->api_mapper($src_json, $msg);
        $t->assert($test_name, $val->get_source_id(), sources::BFS_ID);
        $msg->reset();

        $t->subheader($ts . 'api mapper');
        // the base part maps the fields that all value types share
        $test_name = 'the base part of the mapper sets the id of the value';
        $val = new value($t->usr1);
        $val->api_mapper([json_fields::ID => values::PI_SYMBOL_ID], $msg);
        $t->assert($test_name, $val->id(), values::PI_SYMBOL_ID);
        $msg->reset();
        $test_name = 'the base part of the mapper refuses a timestamp that is not a time';
        $val = new value($t->usr1);
        $api_json = [json_fields::ID => values::PI_SYMBOL_ID, json_fields::TIMESTAMP => values::TEXT];
        $t->assert_false($test_name, $val->api_mapper($api_json, $msg));
        $msg->reset();
        $test_name = 'the number of the api json is the number of the value';
        $val = new value($t->usr1);
        $val->api_mapper($t_val->value_pi()->api_json_array([], $msg), $msg);
        $t->assert($test_name, $val->number(), values::PI);
        $msg->reset();
        $test_name = 'a text as the number of a value is refused';
        $val = new value($t->usr1);
        $api_json = [json_fields::ID => values::PI_SYMBOL_ID, json_fields::NUMBER => values::TEXT];
        $t->assert_false($test_name, $val->api_mapper($api_json, $msg));
        $msg->reset();
        $test_name = 'the text of the api json is the text of the value';
        $val = new value_text($t->usr1);
        $val->api_mapper($t_val->text_value()->api_json_array([], $msg), $msg);
        $t->assert($test_name, $val->get_value(), values::TEXT);
        $msg->reset();
        // the mapper resets the value first, so a former text is never kept
        $test_name = 'an api json without a text clears the text of the value';
        $val->api_mapper([json_fields::ID => values::PI_SYMBOL_ID], $msg);
        $t->assert_null($test_name, $val->get_value());
        $msg->reset();
        $test_name = 'the geolocation of the api json is the geolocation of the value';
        $val = new value_geo($t->usr1);
        $val->api_mapper($t_val->geo_value()->api_json_array([], $msg), $msg);
        $t->assert($test_name, $val->get_value(), values::GEO);
        $msg->reset();
        $test_name = 'an api json without a geolocation clears the geolocation of the value';
        $val->api_mapper([json_fields::ID => values::PI_SYMBOL_ID], $msg);
        $t->assert_null($test_name, $val->get_value());
        $msg->reset();
        // the api json carries the time as a text
        $test_name = 'the time of the api json is the time of the value';
        $time_json = $t_val->time_value()->api_json_array([], $msg);
        $time_json[json_fields::TIME_VALUE] = values::TIME;
        $val = new value_time($t->usr1);
        $val->api_mapper($time_json, $msg);
        $t->assert($test_name, $val->get_value()?->getTimestamp(), strtotime(values::TIME));
        $msg->reset();
        // the database row carries the time as a text too
        $test_name = 'the time of a database row is the time of the value';
        $val = new value_time($t->usr1);
        $val->set_value(values::TIME);
        $t->assert($test_name, $val->get_value()?->getTimestamp(), strtotime(values::TIME));
        $test_name = '... which is shown by the debug id';
        $t->assert_text_contains($test_name, $val->dsp(), $val->get_value()->format(DateTimeInterface::ATOM));
        // negative: an empty time is no time and not now
        $test_name = '... but an empty time stays empty';
        $val->set_value(null);
        $t->assert_null($test_name, $val->get_value());
        $test_name = 'a text that is not a time is refused as the time of a value';
        $val = new value_time($t->usr1);
        $api_json = [json_fields::ID => values::PI_SYMBOL_ID, json_fields::TIME_VALUE => values::TEXT];
        $t->assert_false($test_name, $val->api_mapper($api_json, $msg));
        $msg->reset();

        $t->subheader($ts . 'api json array');
        // the base part sends the source of the value by its id
        $test_name = 'the source id of a value with a source';
        $val = $t_val->light_speed();
        $vars = $val->api_json_array([], $msg);
        $t->assert($test_name, $vars[json_fields::SOURCE_ID] ?? 0, sources::SIB_ID);
        $msg->reset();

        // negative: a value without a source sends no source id
        $test_name = 'no source id of a value without a source';
        $val = $t_val->value_pi();
        $vars = $val->api_json_array([], $msg);
        $t->assert_key_not_exists($test_name, json_fields::SOURCE_ID, $vars);
        $msg->reset();

        // a numeric value sends the number
        $test_name = 'the number of a numeric value';
        $val = $t_val->value_pi();
        $vars = $val->api_json_array([], $msg);
        $t->assert($test_name, $vars[json_fields::NUMBER] ?? 0, values::PI);
        $msg->reset();

        // the value page gets the source nested with its name
        $test_name = 'the source of a value page';
        $val = $t_val->light_speed();
        $vars = $val->api_json_array([api_types::INCL_RELATED, api_types::TEST_MODE], $msg);
        $t->assert($test_name, $vars[json_fields::SOURCE][json_fields::NAME] ?? '', sources::SIB);
        $msg->reset();

        // negative: the plain api message has no nested source
        $test_name = 'no nested source without the page flag';
        $val = $t_val->light_speed();
        $vars = $val->api_json_array([api_types::TEST_MODE], $msg);
        $t->assert_key_not_exists($test_name, json_fields::SOURCE, $vars);
        $msg->reset();

        // the value page gets the time of the last update
        $test_name = 'the last update of a value page';
        $val = $t_val->value_pi();
        $val->set_last_update(new DateTime(test_const::DUMMY_DATETIME));
        $vars = $val->api_json_array([api_types::INCL_RELATED, api_types::TEST_MODE], $msg);
        $t->assert($test_name, $vars[json_fields::LAST_UPDATE] ?? '', test_const::DUMMY_DATETIME);
        $msg->reset();

        // negative: the plain api message has no volatile last update
        $test_name = 'no last update without the page flag';
        $val = $t_val->value_pi();
        $val->set_last_update(new DateTime(test_const::DUMMY_DATETIME));
        $vars = $val->api_json_array([api_types::TEST_MODE], $msg);
        $t->assert_key_not_exists($test_name, json_fields::LAST_UPDATE, $vars);
        $msg->reset();

        // a geolocation value sends the geolocation
        $test_name = 'the geolocation of a geo value';
        $val = $t_val->geo_value();
        $vars = $val->api_json_array([], $msg);
        $t->assert($test_name, $vars[json_fields::GEO_VALUE] ?? '', values::GEO);
        $msg->reset();

        // negative: a geolocation value sends no number
        $test_name = 'no number of a geo value';
        $val = $t_val->geo_value();
        $vars = $val->api_json_array([], $msg);
        $t->assert_key_not_exists($test_name, json_fields::NUMBER, $vars);
        $msg->reset();

        // a text value sends the text
        $test_name = 'the text of a text value';
        $val = $t_val->text_value();
        $vars = $val->api_json_array([], $msg);
        $t->assert($test_name, $vars[json_fields::TEXT_VALUE] ?? '', values::TEXT);
        $msg->reset();

        // negative: a text value sends no number
        $test_name = 'no number of a text value';
        $val = $t_val->text_value();
        $vars = $val->api_json_array([], $msg);
        $t->assert_key_not_exists($test_name, json_fields::NUMBER, $vars);
        $msg->reset();

        // a time value sends the time
        // TODO Prio 2 compare the text once api_json_array sends the time as the text that api_mapper expects
        //      (see docs/llm/pending_prio_2.md, "api mapper", value_time)
        $test_name = 'the time of a time value';
        $val = $t_val->time_value();
        $vars = $val->api_json_array([], $msg);
        $t->assert($test_name, ($vars[json_fields::TIME_VALUE] ?? null)?->getTimestamp(), strtotime(values::TIME));
        $msg->reset();

        // negative: a time value sends no number
        $test_name = 'no number of a time value';
        $val = $t_val->time_value();
        $vars = $val->api_json_array([], $msg);
        $t->assert_key_not_exists($test_name, json_fields::NUMBER, $vars);
        $msg->reset();

        $t->subheader($ts . 'union row mapping');
        // a value list is loaded with one union query over the prime, most and big value tables
        // (see value_list::load_sql_by_phr), so a prime row arrives with an empty group_id and
        // the phrase ids in the phrase_id_* columns; the mapper must build the group from these
        // columns, because e.g. the deletion of a linked word excludes the value via its group
        $test_name = 'a prime union row is mapped to a value with the phrases of the group';
        $val = new value($t->usr1);
        $id_flds = $val->id_fields_prime();
        $db_row = [
            group_fields::FLD_ID => '',
            $id_flds[0] => word_names::MATH_ID,
            $id_flds[1] => shared_words::CHF_ID,
            $id_flds[2] => null,
            $id_flds[3] => null,
            user_db::FLD_ID => 0,
            value::FLD_VALUE => values::EARNINGS_PER_SHARE,
            source_fields::FLD_ID => null,
            fields::FLD_LAST_UPDATE => null,
        ];
        $val->row_mapper_sandbox_multi($db_row, $msg, '');
        $t->assert($test_name, $val->phrase_list()->count(), 2);
        $test_name = '... and the group id of the prime union row value is set';
        $t->assert_true($test_name, $val->id() != 0);
        // negative: a corrupted row without any group information leaves the value id unset,
        // which value_list::rows_mapper_multi uses to skip and report the row
        $test_name = 'a union row without any group information leaves the value id unset';
        $val_bad = new value($t->usr1);
        $db_row[$id_flds[0]] = null;
        $db_row[$id_flds[1]] = null;
        $val_bad->row_mapper_sandbox_multi($db_row, $msg, '');
        $t->assert_true($test_name, $val_bad->id() == 0 or $val_bad->id() == '');

        // the single steps of the delete of a value: the delete either removes the row or, if another
        // user has used the value, excludes it with a user row, so each step of this decision is
        // checked here, because a wrong step writes a row that no user can select again
        // (see sandbox_multi::del and save_changes)
        $t->subheader($ts . 'delete steps');

        // step 1: the delete is skipped if the value has no key, so the key check must never
        // compare a text id with a number, because php reports '/x-' <= 0 as true
        $test_name = 'the id of a value with the text group id of 16 phrases is set, '
            . 'so that its delete is not skipped';
        $t->assert_true($test_name, $t_val->value_16()->is_id_set());
        $test_name = '... and a value without a group has no id set';
        $t->assert_false($test_name, new value($t->usr1)->is_id_set());

        // step 2: the reload of the value and of the database record before the change reads the
        // user overlay row (see the by id query above in the sql read section)

        // step 3: the owner can change or remove the standard row, another user only his overlay row
        $test_name = 'the owner of a value can change the value for all users';
        $val = $t_val->value_16();
        $val->set_owner_id($t->usr1->id());
        $t->assert_true($test_name, $val->can_change());
        $test_name = '... but another user can only change his own overlay row';
        $val->set_owner_id($t->usr2->id());
        $t->assert_false($test_name, $val->can_change());

        // step 4: if the value is used by another user it is excluded with a user row instead of
        // being removed, so the exclude must be detected as a change of the value
        $test_name = 'an excluded value differs from the database record, '
            . 'so that the exclude is not skipped';
        $val_db = $t_val->value_16();
        $val_ex = $t_val->value_16();
        $val_ex->exclude();
        $t->assert_false($test_name, $val_ex->no_diff($val_db, $msg));
        $test_name = '... and the excluded flag is written to the user row of the value, '
            . 'because otherwise the value would still be used after the delete';
        $fvt_lst = $val_ex->db_fields_changed($val_db, $msg, new sql_type_list([sql_type::USER]));
        $t->assert_true($test_name, $fvt_lst->has_name(fields::FLD_EXCLUDED));
        $test_name = '... and the insert of the user row contains the excluded field';
        $qp_ex = $val_ex->sql_insert($sc, $msg, new sql_type_list([sql_type::USER, sql_type::LOG]));
        $t->assert_text_contains($test_name, $qp_ex?->sql ?? '', fields::FLD_EXCLUDED);
        $msg->reset();
        // a user row that already matches the request (e.g. of a repeated import) must not be
        // updated, because the source is a key field of the user row and an update of only
        // the key fields would be an sql without a set clause
        $test_name = 'a user row that already matches reports no changed field for the user table, '
            . 'so that no update without a set clause is created';
        $fvt_lst = $val_db->db_fields_changed($t_val->value_16(), $msg, new sql_type_list([sql_type::USER]));
        $t->assert_true($test_name, $fvt_lst->is_empty_except_internal_fields());
        $test_name = '... and a changed user row still carries the source key field';
        $fvt_lst = $val_ex->db_fields_changed($val_db, $msg, new sql_type_list([sql_type::USER]));
        $t->assert_true($test_name, $fvt_lst->has_name(source_fields::FLD_ID));
        // a user row of a value without source is stored with the placeholder source, so the
        // update of a repeated import must use the placeholder too (sandbox_multi::sql_update_user)
        $val_stored = $t_val->value_16();
        $val_stored->set_source_id(sources::TRUST_ME_BRO_ID);
        $val_no_src = $t_val->value_16();
        $val_no_src->set_source(null);
        $test_name = 'a value without source differs from the placeholder source of its stored user row';
        $fvt_lst = $val_no_src->db_fields_changed($val_stored, $msg, new sql_type_list([sql_type::USER]));
        $t->assert_true($test_name, $fvt_lst->has_name(source_fields::FLD_ID));
        $test_name = '... but with the placeholder source it matches, so no update without a set clause is created';
        $val_no_src->set_source_id(sources::TRUST_ME_BRO_ID);
        $fvt_lst = $val_no_src->db_fields_changed($val_stored, $msg, new sql_type_list([sql_type::USER]));
        $t->assert_true($test_name, $fvt_lst->is_empty_except_internal_fields());
        $test_name = 'a value with the placeholder source has a source';
        $t->assert_true($test_name, $val_stored->has_source());
        $test_name = '... but a value without source has none';
        $val_none = $t_val->value_16();
        $val_none->set_source(null);
        $t->assert_false($test_name, $val_none->has_source());
        // the undo of a user change puts the standard number again and takes over the placeholder
        // source of the user row, which must not count as a difference to the standard row
        $test_name = 'a value with the placeholder source of its user row matches the standard row without source, '
            . 'so that the undo of a change removes the user row';
        $val_std = $t_val->value_16();
        $val_std->set_source(null);
        $t->assert_true($test_name, $val_stored->no_diff($val_std, $msg));
        $test_name = '... but a value with a real source differs from the standard row without source';
        $val_src = $t_val->value_16();
        $val_src->set_source_id(sources::BFS_ID);
        $t->assert_false($test_name, $val_src->no_diff($val_std, $msg));
        // the names of the changed fields explain the warning of a user row that is not saved (report_empty_write)
        $test_name = 'the compare of a value with a real source with the standard row without source names the source';
        $diff_names = $val_src->diff_fields($val_std, $msg)->names();
        $t->assert_contains($test_name, $diff_names, source_fields::FLD_ID);
        $test_name = '... but the compare of a value with the placeholder source names no source';
        $diff_names = $val_stored->diff_fields($val_std, $msg)->names();
        $t->assert_contains_not($test_name, $diff_names, source_fields::FLD_ID);
        $test_name = 'the user row of a value without source carries the placeholder source';
        $is_placeholder = $val_stored->has_placeholder_source();
        $t->assert_true($test_name, $is_placeholder);
        $test_name = '... but a real source is no placeholder';
        $is_placeholder = $val_src->has_placeholder_source();
        $t->assert_false($test_name, $is_placeholder);
        // the save loads the standard row with the default share and protection (row_mapper_std),
        // which the user value without own share and protection must match
        $test_name = 'a value without share and protection matches the standard row loaded with the defaults';
        $val_std->row_mapper_std($msg);
        $t->assert_true($test_name, $val_stored->no_diff($val_std, $msg));
        $test_name = '... but a value with an own protection differs from the standard row';
        $val_ptc = $t_val->value_16();
        $val_ptc->set_source(null);
        $val_ptc->set_protection_by_code_id(protection_types::NO_CHANGE);
        $t->assert_false($test_name, $val_ptc->no_diff($val_std, $msg));
        $test_name = '... and a value with an own share differs from the standard row';
        $val_shr = $t_val->value_16();
        $val_shr->set_source(null);
        $val_shr->set_share_id($sys->typ_lst->shr_typ->id(share_types::PRIVATE));
        $t->assert_false($test_name, $val_shr->no_diff($val_std, $msg));
        $test_name = 'the field list of a value without share and protection is empty compared to the standard row';
        $chg_lst = $val_stored->db_fields_changed_sandbox($val_std);
        $t->assert($test_name, $chg_lst, []);
        $test_name = '... but the field list of a value with an own protection names the protection';
        $chg_lst = $val_ptc->db_fields_changed_sandbox($val_std);
        $chg_fld = $chg_lst[0][0] ?? '';
        $t->assert($test_name, $chg_fld, fields::FLD_PROTECT);
        $test_name = '... and the field list of a value with an own share names the share';
        $chg_lst = $val_shr->db_fields_changed_sandbox($val_std);
        $chg_fld = $chg_lst[0][0] ?? '';
        $t->assert($test_name, $chg_fld, fields::FLD_SHARE);
        // the source is part of the key of the user row, so the delete must name the source the row is stored with
        $test_name = 'the user row of a value without source is removed with the placeholder source that it is stored with';
        $val_no_src = $t_val->value_16();
        $val_no_src->set_source(null);
        $par_lst = $val_no_src->sql_delete_user_row($sc, $msg)->par;
        $src_par = end($par_lst);
        $t->assert($test_name, $src_par, sources::TRUST_ME_BRO_ID);
        $test_name = '... but the user row of a value with a source is removed with its source';
        $par_lst = $val_src->sql_delete_user_row($sc, $msg)->par;
        $src_par = end($par_lst);
        $t->assert($test_name, $src_par, sources::BFS_ID);

        // step 5: the user row of the exclude is added only if the user has no overlay row yet
        $test_name = 'a value row with a user row reports a user overwrite, so that the exclude '
            . 'updates the existing user row instead of adding a second one';
        $val = new value($t->usr1);
        $db_row = [
            group_fields::FLD_ID => '',
            $id_flds[0] => word_names::MATH_ID,
            $id_flds[1] => shared_words::CHF_ID,
            $id_flds[2] => null,
            $id_flds[3] => null,
            user_db::FLD_ID => 0,
            value::FLD_VALUE => values::EARNINGS_PER_SHARE,
            source_fields::FLD_ID => null,
            fields::FLD_LAST_UPDATE => null,
            sandbox::FLD_CHANGE_USER => $t->usr1->id(),
        ];
        $val->row_mapper_sandbox_multi($db_row, $msg, '');
        $t->assert_true($test_name, $val->has_usr_cfg());
        $test_name = '... and without a user row no user overwrite is reported';
        $val = new value($t->usr1);
        $db_row[sandbox::FLD_CHANGE_USER] = null;
        $val->row_mapper_sandbox_multi($db_row, $msg, '');
        $t->assert_false($test_name, $val->has_usr_cfg());

        // a value without external source has the user as source, which the user row is stored and shown with
        $test_name = 'a loaded user value without external source shows "my estimates"';
        $val = new value($t->usr1);
        $db_row[sandbox::FLD_CHANGE_USER] = $t->usr1->id();
        $db_row[source_fields::FLD_ID] = sources::TRUST_ME_BRO_ID;
        $val->row_mapper_sandbox_multi($db_row, $msg, '');
        $t->assert($test_name, $val->source_id(), sources::TRUST_ME_BRO_ID);
        $test_name = '... because the load never replaces it by the source of the standard row';
        $qp_load = $t_val->value_16()->load_sql_by_grp($sc, $t_val->value_16()->grp());
        $t->assert_text_not_contains($test_name, $qp_load->sql, fields::FLD_CODE_ID);

        // step 6: each reload of the delete must keep the key of the value, but the group id of a
        // main or big row is a text, which a cast to int would turn into 0
        $test_name = 'the text group id of a row is kept even if the table type says prime';
        $val = new value($t->usr1);
        $db_row_main = [
            group_fields::FLD_ID => groups::CH_2019_MIO,
            user_db::FLD_ID => 0,
            value::FLD_VALUE => values::CH_INHABITANTS_2019_IN_MIO,
        ];
        $val->row_mapper_multi($db_row_main, $msg, group_id::TBL_EXT_PHRASE_ID . '1',
            group_fields::FLD_ID);
        $t->assert($test_name, $val->id(), groups::CH_2019_MIO);
        $test_name = '... and a row with the group id zero is not mapped, because such a row '
            . 'can never be selected, changed or deleted again';
        $val = new value($t->usr1);
        $db_row_main[group_fields::FLD_ID] = 0;
        $t->assert_false($test_name,
            $val->row_mapper_multi($db_row_main, $msg, '', group_fields::FLD_ID));

        // step 7: the group is the key of a value, so the write of the exclude always uses the group
        // id, even if the object id has been lost e.g. by a row mapper of another table type
        $test_name = 'the key field of a main value write is the group id';
        $val = $t_val->value_16();
        $grp_key = $val->grp()->id();
        $fvt_lst = $val->id_fvt_lst(new sql_type_list([sql_type::INSERT]));
        $t->assert($test_name, $fvt_lst->get_value(group_fields::FLD_ID), $grp_key);
        $test_name = '... also if the object id of the value has been lost';
        $val->id = 0;
        $fvt_lst = $val->id_fvt_lst(new sql_type_list([sql_type::INSERT]));
        $t->assert($test_name, $fvt_lst->get_value(group_fields::FLD_ID), $grp_key);
        // a prime value is not selected by the group id but by the phrase ids of the group
        $test_name = '... and the key fields of a prime value write are the phrases of the group';
        $val_prime = $t_val->value_prime_4();
        $val_prime->id = 0;
        $fvt_lst = $val_prime->id_fvt_lst(new sql_type_list([sql_type::INSERT]));
        $t->assert($test_name, $fvt_lst->get_value($val_prime->id_fields_prime()[0]),
            $val_prime->grp()->id_lst()[0]);

        $t->subheader($ts . 'scaling');
        $test_name = 'scale the Swiss inhabitants from millions to one';
        $msg = new user_message();
        $val = $t_val->value_ch();
        $trm_lst_scale = $t_trm->term_list_scale_mio();
        $result = $val->scale_new($t_phr->inhabitant_one_phrase_list(), $msg, $trm_lst_scale);
        $t->assert($test_name, $result, values::CH_INHABITANTS_2019_IN_MIO * 1000000);
        $test_name = '... and the scaling reports no problem';
        $t->assert_true($test_name, $msg->is_ok());

        $test_name = 'if "million" of the value is not a scaling word ask the user to set the type';
        $msg = new user_message();
        $val = $t_val->value_ch_unscaled();
        $result = $val->scale_new($t_phr->inhabitant_one_phrase_list(), $msg, $trm_lst_scale);
        $target = 'to scale a value one word of ' . $val->phrase_list()->dsp_name()
            . ' needs to be of type scaling';
        $t->assert($test_name, $msg->all_message_text(), $target);
        $test_name = '... and the unscaled number is returned as fallback';
        $t->assert($test_name, $result, values::CH_INHABITANTS_2019_IN_MIO);

        $test_name = 'if "one" of the target list is not a scaling word ask the user to set the type';
        $msg = new user_message();
        $val = $t_val->value_ch();
        $trg_phr_lst = $t_phr->inhabitant_one_unscaled_phrase_list();
        $result = $val->scale_new($trg_phr_lst, $msg, $trm_lst_scale);
        $target = 'to scale a value one word of ' . $trg_phr_lst->dsp_name()
            . ' needs to be of type scaling';
        $t->assert($test_name, $msg->all_message_text(), $target);
        $test_name = '... and the unscaled number is returned as fallback';
        $t->assert($test_name, $result, values::CH_INHABITANTS_2019_IN_MIO);

        $test_name = 'scale the Swiss inhabitants to one based on a preloaded data object';
        $msg = new user_message();
        $val = $t_val->value_ch();
        $result = $val->scale_calc($t_trm->dto_scale_mio(), $msg);
        $t->assert($test_name, $result, values::CH_INHABITANTS_2019_IN_MIO * 1000000);
        $test_name = '... and the scaling reports no problem';
        $t->assert_true($test_name, $msg->is_ok());
        // negative: the scaling uses only the preloaded data object, so a database read would keep its error here
        $test_name = '... and reads nothing from the database';
        $read_msg = new user_message();
        $read_msg->log_test_only = true;
        $val->scale_calc($t_trm->dto_scale_mio(), $read_msg);
        $t->assert($test_name, $read_msg->log_test_txt, '');

        $test_name = 'if "one" of the formula result is not a scaling word report the problem';
        $msg = new user_message();
        $val = $t_val->value_ch();
        $result = $val->scale_calc($t_trm->dto_scale_mio_unscaled(), $msg);
        $target = 'the result part of the scaling formula ' . formula_names::SCALE_MIO
            . ' does not contain exactly one word of type scaling';
        $t->assert($test_name, $msg->all_message_text(), $target);
        $test_name = '... and the unscaled number is returned as fallback';
        $t->assert($test_name, $result, values::CH_INHABITANTS_2019_IN_MIO);

        $test_name = 'if the data object has no formula for the scaling word report the problem';
        $msg = new user_message();
        $val = $t_val->value_ch();
        $result = $val->scale_calc($t_trm->dto_scale_none(), $msg);
        $target = 'no scaling formula found for the word ' . word_names::MIO_SHORT;
        $t->assert($test_name, $msg->all_message_text(), $target);
        $test_name = '... and the unscaled number is returned as fallback';
        $t->assert($test_name, $result, values::CH_INHABITANTS_2019_IN_MIO);

        $t->subheader($ts . 'api message of a page');
        // a page request is for the value, so its phrases are sent without their related numbers,
        // which for a common phrase like EUR are a big part of all values of the pod
        $val_page = $t_val->value_pi();
        foreach ($val_page->grp()->phrase_list()->lst() as $phr) {
            $phr->obj()->values_related = $t_val->value_list_math();
        }
        $vars_page = $val_page->api_json_array([api_types::INCL_RELATED, api_types::TEST_MODE], $msg);
        $related_sent = [];
        foreach ($vars_page[json_fields::PHRASES] ?? [] as $phr_vars) {
            $related_sent[] = array_key_exists(json_fields::VALUES, $phr_vars);
        }
        $test_name = 'the phrases of a value page are sent';
        $t->assert_true($test_name, $related_sent != []);
        $test_name = '... but without the related values of each phrase';
        $t->assert_false($test_name, in_array(true, $related_sent));

        $t->subheader($ts . 'sql setup');
        $val = $t_val->value($msg); // one value object creates all tables (e.g. prime, big, time, text and geo)
        $t->assert_sql_table_create($val);
        $t->assert_sql_index_create($val);
        $t->assert_sql_foreign_key_create($val);

        $t->subheader($ts . 'sql read');
        $val = $t_val->value($msg);
        $val_16 = $t_val->value_16();
        $val_txt = $t_val->text_value();
        // the load by group is checked for each value table and value type, because the table name
        // and its key fields must always match e.g. the main table has no phrase_id_1 field
        $this->assert_sql_by_grp($t, $db_con, $val, $t_grp->group_prime_3());
        $this->assert_sql_by_grp($t, $db_con, $val, $t_grp->group_16());
        $this->assert_sql_by_grp($t, $db_con, $val, $t_grp->group_17_plus());
        $this->assert_sql_by_grp($t, $db_con, $val_txt, $t_grp->group_pod_url());
        $this->assert_sql_by_grp($t, $db_con, $t_val->time_value(), $t_grp->group_pod_launch());
        $this->assert_sql_by_grp($t, $db_con, $t_val->geo_value(), $t_grp->group_pod_point());
        // a value of an import or a calculation has only the phrase list of its group, so the table
        // and its key fields must follow the phrase list and must not report the value as prime
        // with zero phrases (see group::id_or_phrase_list_id)
        $test_name = 'the query to load a value by a group without an id '
            . 'is the same as by the group with the id';
        $db_con->db_type = sql_db::POSTGRES;
        $qp_no_id = $val->load_sql_by_grp($db_con->sql_creator(), $t_grp->group_incomplete());
        $qp_id = $val->load_sql_by_grp($db_con->sql_creator(), $t_grp->group());
        $t->assert($test_name, $qp_no_id->sql, $qp_id->sql);
        $t->assert_sql_by_id($sc, $val_16);
        // the user overlay row of a value must be read for the user of the value and not for the
        // requesting user of the database connection, because otherwise an existing user row is
        // hidden and e.g. the exclude of the value would add a second user row
        $test_name = 'the load of a value by id reads the overlay row of the user of the value';
        $val_usr2 = new value($t->usr2);
        $qp = $val_usr2->load_sql_by_id($sc, groups::CH_2019_MIO);
        $t->assert_true($test_name, in_array($t->usr2->id(), $qp->par));

        $t->subheader($ts . 'sql read default and user changes');
        $val = $t_val->value($msg);
        $val_3 = $t_val->value_prime_3();
        $val_16 = $t_val->value_16();
        $val_17 = $t_val->value_17_plus();
        $val_txt = $t_val->text_value();
        $val_txt_4 = $t_val->text_value();
        $t->assert_sql_not_changed($sc, $val_3);
        $t->assert_sql_not_changed($sc, $val_17);
        $t->assert_sql_user_changes($sc, $val_3);
        $t->assert_sql_user_changes($sc, $val_17);
        $t->assert_sql_user_changes($sc, $val_txt_4);
        $t->assert_sql_changer($sc, $val_3);
        $t->assert_sql_changer($sc, $val_17);
        // a prime value has one id field per phrase, so the queries that select it by its key
        // must use every id field and the table of that id field count (see load_sql_where_id)
        $t->assert_sql_changing_users($sc, $val_3);
        $t->assert_sql_changing_users($sc, $val_17);
        $t->assert_sql_median_user($sc, $val_3);
        $t->assert_sql_median_user($sc, $val_16);
        $t->assert_sql_standard($sc, $val);
        $t->assert_sql_standard($sc, $val_16);
        $t->assert_sql_standard($sc, $val_17);
        $t->assert_sql_standard($sc, $val_txt);
        // the same two queries for many values of one table at once, which the user page uses; a
        // prime value is selected by its phrase ids, so each id adds an own union sub-query
        $t->assert_sql_standard_by_ids($sc, $val);
        $t->assert_sql_standard_by_ids($sc, $val_17);
        $t->assert_sql_standard_by_ids($sc, $val_txt);
        $t->assert_sql_changing_users_by_ids($sc, $val_3);
        $t->assert_sql_changing_users_by_ids($sc, $val_17);

        $t->subheader($ts . 'sql write insert');
        $val = $t_val->value($msg);
        $db_val = $val->cloned(values::SAMPLE_FLOAT);
        $val_upd = $val->updated();
        $val_0 = $t_val->value_zero();
        $val_3 = $t_val->value_prime_3();
        $db_val_3 = $val_3->cloned(values::SAMPLE_FLOAT);
        $db_val_3_share = $t_val->value_shared($val_3);
        $val_4 = $t_val->value_prime_4();
        $db_val_4 = $val_4->cloned(values::SAMPLE_FLOAT);
        $test_name = 'a value of four phrases with an id of at most 31 is saved in the prime table';
        $t->assert_true($test_name, $val_4->is_prime());
        $test_name = '... but not without such an id, e.g. Zurich, inhabitants, 2019 and million';
        $t->assert_false($test_name, $t_val->value_prime_max()->is_prime());
        $val_main = $t_val->value_main();
        $db_val_main_share = $t_val->value_shared($val_3);
        $val_16 = $t_val->value_16();
        $db_val_16 = $val_16->cloned(values::SAMPLE_FLOAT);
        $val_fill = $t_val->value_16_filled();
        $val_17 = $t_val->value_17_plus();
        $db_val_17 = $val_17->cloned(values::SAMPLE_FLOAT);
        $val_txt = $t_val->text_value();
        $db_val_txt = $val_txt->cloned(values::DB_TEXT);
        $t->assert_sql_insert($sc, $val_0, [sql_type::USER]);
        $t->assert_sql_insert($sc, $val);
        $t->assert_sql_insert($sc, $val, [sql_type::LOG, sql_type::USER]);
        $t->assert_sql_insert($sc, $val, [sql_type::LOG, sql_type::STANDARD]);
        $t->assert_sql_insert($sc, $val_3);
        $t->assert_sql_insert($sc, $val_3, [sql_type::USER]);
        $t->assert_sql_insert($sc, $val_3, [sql_type::LOG, sql_type::USER]);
        $t->assert_sql_insert($sc, $val_4);
        $t->assert_sql_insert($sc, $val_4, [sql_type::USER]);
        $t->assert_sql_insert($sc, $val_16);
        $t->assert_sql_insert($sc, $val_16, [sql_type::LOG]);
        $t->assert_sql_insert($sc, $val_16, [sql_type::USER]);
        $t->assert_sql_insert($sc, $val_fill);
        $t->assert_sql_insert($sc, $val_fill, [sql_type::LOG]);
        $t->assert_sql_insert($sc, $val_17);
        $t->assert_sql_insert($sc, $val_17, [sql_type::USER]);
        $t->assert_sql_insert($sc, $val_txt);
        $t->assert_sql_insert($sc, $val_txt, [sql_type::USER]);
        $t->assert_sql_insert($sc, $val_txt, [sql_type::LOG, sql_type::USER]);
        $val = $t_val->value_incomplete($msg);
        $t->assert_sql_insert_fail($sc, $val, [sql_type::LOG]);

        // TODO Prio 1 for 1 given phrase fill the others with 0 because usually only one value is expected to be changed
        // TODO Prio 1 for update fill the missing phrase id with zeros because only one row should be updated
        // TODO Prio 2 add test to change owner of the normal (not user-specific) value
        // TODO Prio 2 add tests for time, text and geo values
        $t->subheader($ts . 'sql write update');
        $val = $t_val->value($msg);
        $t->assert_sql_update($sc, $val, $db_val);
        $t->assert_sql_update($sc, $val, $db_val, [sql_type::USER]);
        $t->assert_sql_update($sc, $val, $db_val, [sql_type::LOG]);
        $t->assert_sql_update($sc, $val, $db_val, [sql_type::LOG, sql_type::USER]);
        $t->assert_sql_update($sc, $val_3, $db_val_3);
        $t->assert_sql_update($sc, $val_3, $db_val_3, [sql_type::USER]);
        $t->assert_sql_update($sc, $val_3, $db_val_3_share, [sql_type::LOG]);
        // the number change of a prime value with four phrases is logged with the field of the standard table
        $t->assert_sql_update($sc, $val_4, $db_val_4, [sql_type::LOG]);
        $t->assert_sql_update($sc, $val_main, $db_val_main_share, [sql_type::LOG]);
        $t->assert_sql_update($sc, $val_16, $db_val_16);
        $t->assert_sql_update($sc, $val_16, $db_val_16, [sql_type::LOG]);
        $t->assert_sql_update($sc, $val_16, $db_val_16, [sql_type::LOG, sql_type::USER]);
        $t->assert_sql_update($sc, $val_16, $val_fill, [sql_type::LOG]);
        $t->assert_sql_update($sc, $val_16, $val_fill, [sql_type::LOG, sql_type::USER]);
        $t->assert_sql_update($sc, $val_17, $db_val_17);
        $t->assert_sql_update($sc, $val_txt, $db_val_txt);
        $t->assert_sql_update($sc, $val_txt, $db_val_txt, [sql_type::LOG]);
        $t->assert_sql_update_owner($sc, $t->usr2, $val_3);
        $t->assert_sql_update_owner($sc, $t->usr2, $val_16);
        $t->assert_sql_update_owner($sc, $t->usr2, $val_17);
        // the owner removes a value that another user has changed, so the number of the new owner is written too
        $t->assert_sql_update_owner($sc, $t->usr2, $val_3, values::SAMPLE_FLOAT);
        $t->assert_sql_update_owner($sc, $t->usr2, $val_16, values::SAMPLE_FLOAT);
        $t->assert_sql_update_owner($sc, $t->usr2, $t_val->time_value(), new DateTime(values::TIME . ' +1 day'));
        // a row of the database has a last update, so these are the statements of sandbox_multi::set_owner
        $own_lst = [$t_val->value_prime_3(), $t_val->value_16(), $t_val->value_17_plus(),
            $t_val->time_value(), $t_val->text_value(), $t_val->geo_value()];
        foreach ($own_lst as $val_own) {
            $val_own->set_last_update(new DateTime(values::TIME));
            $t->assert_sql_update_owner($sc, $t->usr2, $val_own);
            // negative: no statement if the owner stays the same
            $test_name = 'no statement for the same owner of ' . $val_own->dsp_id();
            $msg_adm = new user_message($t->usr_admin);
            $qp_name = $val_own->clone_all()->sql_update_owner($sc, $val_own, $msg_adm)?->name;
            $t->assert_null($test_name, $qp_name);
            // negative: the owner name is a text, so it is never written to a value change table e.g. of numbers
            $test_name = '... and the new owner is not logged in a value change table';
            $val_new = $val_own->clone_all();
            $val_new->set_user($t->usr2);
            $sc->reset(sql_db::POSTGRES);
            $sql = $val_new->sql_update_owner($sc, $val_own, $msg_adm)?->sql ?? '';
            $t->assert_text_not_contains($test_name, $sql, 'change_values');
            // e.g. the changer gets the value with the own user row, which must not hide the owner change
            $test_name = '... and the owner is also written if the new owner has a user row';
            $val_new->usr_cfg_id = $t->usr2->id();
            $qp_usr = $val_new->sql_update_owner($sc, $val_own, $msg_adm);
            $t->assert_text_contains($test_name, $qp_usr?->sql ?? '', user_db::FLD_ID . ' = _' . user_db::FLD_ID);
            // negative: the user row only changes the source, not the statement
            $test_name = '... with the same statement as without a user row';
            $qp_std = $val_own->clone_all();
            $qp_std->set_user($t->usr2);
            $t->assert($test_name, $qp_usr?->name, $qp_std->sql_update_owner($sc, $val_own, $msg_adm)?->name);
            // negative: no right, so the owner is not changed without any read or write
            $test_name = '... and a user who is no admin cannot take it over';
            $t->assert_false($test_name, $val_own->take_ownership(new user_message($t->usr1)));
        }
        $test_name = 'the log of a new value owner names the admin who has requested the change';
        $msg_adm = new user_message($t->usr_admin);
        $val_owned = $val_16->clone_all();
        $val_owned->set_user($t->usr2);
        $sc->reset(sql_db::POSTGRES);
        $qp = $val_owned->sql_update_owner($sc, $val_16, $msg_adm);
        $log_usr_id = $qp?->par[0] ?? null;
        $t->assert($test_name, $log_usr_id, $t->usr_admin->id());
        $test_name = '... also if the number of the new owner is written too';
        $val_changed = $val_owned->clone_all();
        $val_changed->set_number(values::SAMPLE_FLOAT);
        $sc->reset(sql_db::POSTGRES);
        $qp = $val_changed->sql_update_owner($sc, $val_16, $msg_adm);
        $log_usr_id = $qp?->par[0] ?? null;
        $t->assert($test_name, $log_usr_id, $t->usr_admin->id());
        // negative: the owner is no changer, so the query excludes the own row of an owner
        $test_name = 'the owner of a value is never returned as the user who has changed it';
        $val_owned->set_owner_id($t->usr2->id());
        $sc->reset(sql_db::POSTGRES);
        $qp_par = $val_owned->load_sql_changer($sc)->par;
        $t->assert_true($test_name, in_array($t->usr2->id(), $qp_par));
        // negative: the audit trail is never written without the requesting user
        $test_name = '... and without a requesting user the owner of a value is not changed';
        $msg_no_usr = new user_message(); // without user to check the refusal
        $qp = $val_owned->sql_update_owner($sc, $val_16, $msg_no_usr);
        $qp_sql = $qp?->sql;
        $t->assert_null($test_name, $qp_sql);
        $test_name = '... which is reported to the user';
        $is_ok = $msg_no_usr->is_ok();
        $t->assert_false($test_name, $is_ok);

        $t->subheader($ts . 'sql write of the user row');
        // fresh objects, because the builders set the source of the user row (set_user_table_source)
        $usr_val_3 = $t_val->value_prime_3();
        $usr_db_val_3 = $usr_val_3->cloned(values::SAMPLE_FLOAT);
        $usr_val_17 = $t_val->value_17_plus();
        $usr_db_val_17 = $usr_val_17->cloned(values::SAMPLE_FLOAT);
        // the exclusion of a value that another user uses, because the number change of value_16 is tested above
        $usr_val_16_ex = $t_val->value_16();
        $usr_val_16_ex->exclude();
        $usr_db_val_16 = $t_val->value_16();
        // the user row of a prime, a most and a big value table
        $t->assert_sql_update_user($sc, $usr_val_3, $usr_db_val_3);
        $t->assert_sql_update_user($sc, $usr_val_16_ex, $usr_db_val_16);
        $t->assert_sql_update_user($sc, $usr_val_17, $usr_db_val_17);
        $test_name = 'no user row update if the user row has already all overwrites';
        $qp = $usr_db_val_16->sql_update_user($sc, $usr_db_val_16, $msg);
        $qp_name = $qp?->name;
        $t->assert_null($test_name, $qp_name);
        // the insert of the user row with the fields that differ from the standard row; the prime table
        // is covered by the insert with log of the user row above, which is the same prepared statement
        $ins_val_16 = $t_val->value_16();
        $std_val_16 = $ins_val_16->cloned(values::SAMPLE_FLOAT);
        $ins_val_17 = $t_val->value_17_plus();
        $std_val_17 = $ins_val_17->cloned(values::SAMPLE_FLOAT);
        $t->assert_sql_save_fields($sc, $ins_val_16, $std_val_16, [sql_type::LOG]);
        $t->assert_sql_save_fields($sc, $ins_val_17, $std_val_17, [sql_type::LOG]);
        // the insert itself always writes the source key of the user row (value_base::db_fields_changed),
        // so the decision of save_user_row is what prevents a user row without change
        $test_name = 'a value that does not differ from the standard row is no difference, so no user row is inserted';
        $same_val_16 = $t_val->value_16();
        $std_same_val_16 = $t_val->value_16();
        $t->assert_true($test_name, $same_val_16->no_diff($std_same_val_16, $msg));
        // the owner is the user of the standard row, so an owner change is only detected against
        // a db row of the old owner and never against a db row of the same user as save uses it,
        // which has left the owner unchanged when a value was deleted (see sandbox_multi::set_owner)
        $test_name = 'a value of the new owner writes the owner';
        $val_owner = $t_val->value($msg);
        $val_new_owner = clone $val_owner;
        $val_new_owner->set_user($t->usr2);
        $fvt_lst = $val_new_owner->db_fields_changed($val_owner, $msg, new sql_type_list([sql_type::LOG]));
        $t->assert_true($test_name, in_array(user_db::FLD_ID, $fvt_lst->names()));
        // negative: the db row of the same user, as save compares with it, has no owner change
        $test_name = '... but the db row of the same user has no owner change';
        $fvt_lst = $val_owner->db_fields_changed(clone $val_owner, $msg, new sql_type_list([sql_type::LOG]));
        $t->assert_false($test_name, in_array(user_db::FLD_ID, $fvt_lst->names()));
        // update only the last_update date to trigger calculation
        $this->assert_sql_update_trigger($t, $db_con, $val_upd, $val);

        $t->subheader($ts . 'protection');
        // the value/result branch has its own save path, so it needs the same protection-level
        // gating as the seq-id branch (see word_tests protection); a normal user may neither raise
        // a value to admin protection (self-lock) nor reduce it below the stored level
        $val_db = $t_val->value_protected($msg); // a value with admin protection stored in the database
        $protect_denied = 'Only an admin'; // stable start of both protection warning translations

        $test_name = 'a normal user cannot reduce the value protection level';
        $msg = new user_message($t->usr_normal);
        $val_imp = $t_val->value($msg);
        $val_imp->set_protection_by_code_id(protection_types::NO_PROTECT);
        $val_imp->check_protection_change($val_db, $msg);
        $t->assert($test_name, $val_imp->protection_id(), $val_db->protection_id());
        $test_name = 'the denied value reduction is reported to the user';
        $t->assert_text_contains($test_name, $msg->all_message_text(), $protect_denied);

        $test_name = 'an admin user can reduce the value protection level';
        $msg = new user_message($t->usr_admin);
        $val_imp = $t_val->value($msg);
        $val_imp->set_protection_by_code_id(protection_types::NO_PROTECT);
        $val_imp->check_protection_change($val_db, $msg);
        $t->assert($test_name, $val_imp->protection_id(), $sys->typ_lst->ptc_typ->id(protection_types::NO_PROTECT));
        $test_name = 'the admin value reduction is not reported';
        $t->assert($test_name, $msg->all_message_text(), '');

        $test_name = 'a normal user cannot raise the value protection to no change';
        $msg = new user_message($t->usr_normal);
        $val_imp = $t_val->value($msg);
        $val_imp->set_protection_by_code_id(protection_types::NO_CHANGE);
        $val_imp->check_protection_change($val_db, $msg);
        $t->assert($test_name, $val_imp->protection_id(), $val_db->protection_id());
        $test_name = 'the denied value raise is reported to the user';
        $t->assert_text_contains($test_name, $msg->all_message_text(), $protect_denied);

        $test_name = 'a normal user cannot set the admin protection on a new value';
        $msg = new user_message($t->usr_normal);
        $val_new = $t_val->value($msg);
        $val_new->set_protection_by_code_id(protection_types::ADMIN);
        $val_new->check_protection_change(null, $msg);
        $t->assert($test_name, $val_new->protection_id(), $sys->typ_lst->ptc_typ->id(protection_types::USER));
        $test_name = 'the denied protection of the new value is reported to the user';
        $t->assert_text_contains($test_name, $msg->all_message_text(), $protect_denied);

        $test_name = 'an admin user can set the admin protection on a new value';
        $msg = new user_message($t->usr_admin);
        $val_new = $t_val->value($msg);
        $val_new->set_protection_by_code_id(protection_types::ADMIN);
        $val_new->check_protection_change(null, $msg);
        $t->assert($test_name, $val_new->protection_id(), $sys->typ_lst->ptc_typ->id(protection_types::ADMIN));
        $test_name = 'the admin protection of the new value is not reported';
        $t->assert($test_name, $msg->all_message_text(), '');

        $t->subheader($ts . 'set default');
        // the default of all users is the decision of an admin, so the request of a normal user is refused before any database access
        $test_name = 'a normal user cannot set the default of a value for all users';
        $msg = new user_message($t->usr_normal);
        $val_def = $t_val->value($msg);
        $val_def->set_user($t->usr_normal);
        $t->assert_false($test_name, $val_def->save_as_default($msg));
        $test_name = '... and is told why';
        $t->assert_false($test_name, $msg->is_ok());
        $test_name = 'the request to set the default comes with the api message';
        $msg = new user_message($t->usr_admin);
        $val_api = new value($t->usr_admin);
        $val_api->api_mapper([json_fields::ID => $val_def->id(), json_fields::SET_DEFAULT => true], $msg);
        $t->assert_true($test_name, $val_api->set_default);
        // negative: without the request the value is saved as the own overwrite
        $test_name = '... and without it the own overwrite is saved';
        $val_api->api_mapper([json_fields::ID => $val_def->id()], $msg);
        $t->assert_false($test_name, $val_api->set_default);
        $test_name = 'the frontend sends the request of the settings page to the backend';
        $val_ui = new value_ui();
        $val_ui->url_mapper([url_var::ID => $val_def->id(), url_var::SET_DEFAULT => url_var::TRUE], $msg_ui);
        $t->assert_true($test_name, $val_ui->api_array([], $msg_ui)[json_fields::SET_DEFAULT] ?? false);

        $t->subheader($ts . 'recalc job');
        $test_name = 'a changed number requests the recalc job of the depending results';
        $val_rec = $t_val->value($msg);
        $db_rec = $val_rec->clone_all();
        $val_rec->set_number(values::SAMPLE_INT);
        $t->assert_true($test_name, $val_rec->is_recalc_needed($db_rec));
        $test_name = '... and a new value too';
        $t->assert_true($test_name, $val_rec->is_recalc_needed(null));
        // negative: the results of an unchanged number are still right
        $test_name = 'an unchanged number requests no recalc job';
        $t->assert_false($test_name, $val_rec->is_recalc_needed($val_rec->clone_all()));
        // negative: the import brings its results with the file
        $test_name = '... and an import neither';
        $val_rec->recalc_on_save = false;
        $t->assert_false($test_name, $val_rec->is_recalc_needed($db_rec));
        $test_name = 'the default of an admin is calculated by the job of the owner of the standard row';
        $val_rec->set_user($t->usr_admin);
        $db_rec->set_owner_id($t->usr_system->id());
        $job_usr = $val_rec->standard_job_user($db_rec);
        $t->assert($test_name, (string)$job_usr->id(), (string)$t->usr_system->id());
        // negative: a standard row without owner can be changed by the admin, so the job of the admin is enough
        $test_name = '... but by the job of the admin for a standard row without owner';
        $db_rec->set_owner_id(null);
        $job_usr = $val_rec->standard_job_user($db_rec);
        $t->assert($test_name, (string)$job_usr->id(), (string)$t->usr_admin->id());
        $test_name = 'a done delete requests the recalc job of the results that have used the value';
        $t->assert_true($test_name, $val_rec->is_recalc_needed_after_del(true, new sql_type_list()));
        // negative: a refused delete has changed no result
        $test_name = '... but a refused delete not';
        $t->assert_false($test_name, $val_rec->is_recalc_needed_after_del(false, new sql_type_list()));
        // negative: the results are removed together with the phrase of the group
        $test_name = '... and neither the delete together with a phrase';
        $no_sbx = new sql_type_list([sql_type::NO_USER_SANDBOX]);
        $t->assert_false($test_name, $val_rec->is_recalc_needed_after_del(true, $no_sbx));

        $t->subheader($ts . 'pod settings');
        // the settings below "system configuration > system" are the decision of an admin, the user and select settings not
        $pod_names = config_numbers::CACHE_ALLOWED_NAMES[db_cache_types::TYPES];
        $test_name = 'a normal user cannot change a setting of the pod';
        $msg = new user_message($t->usr_normal);
        $val_pod = $t_val->config_switch_value($pod_names, false);
        $val_pod->set_user($t->usr_normal);
        $t->assert_true($test_name, $val_pod->is_pod_setting_denied($msg));
        $test_name = '... and the save is refused before any database access';
        $t->assert_false($test_name, $val_pod->save($msg));
        $test_name = 'an admin can change a setting of the pod';
        $val_pod->set_user($t->usr_admin);
        $t->assert_false($test_name, $val_pod->is_pod_setting_denied($msg));
        // negative: a user setting is not below system, so each logged-in user can overwrite it
        $test_name = 'a normal user can change a user setting';
        $usr_names = array_diff($pod_names, [shared_words::SYSTEM]);
        $val_usr = $t_val->config_switch_value($usr_names, false);
        $val_usr->set_user($t->usr_normal);
        $t->assert_false($test_name, $val_usr->is_pod_setting_denied($msg));
        // an empty text would be sent without a text field, so e.g. the config could not be read at all
        $test_name = 'an empty text value is not saved';
        // an own var, because $val_txt is the text value of the sql delete tests below
        $val_empty = $t_val->text_value();
        $val_empty->set_value('');
        $t->assert_true($test_name, $val_empty->is_empty_text());
        // negative: a text is saved
        $test_name = '... but a text is saved';
        $val_empty->set_value(views::CALCULATOR_NAME);
        $t->assert_false($test_name, $val_empty->is_empty_text());
        // negative: a number is never an empty text
        $test_name = '... and a number too';
        $t->assert_false($test_name, $val_usr->is_empty_text());

        $t->subheader($ts . 'read access (share)');
        // a non-public value must not be disclosed to another user loaded by id (idor);
        // see value::is_readable_by and value_list::filter_readable_by
        $private_id = $sys->typ_lst->shr_typ->id(share_types::PRIVATE);

        $val_priv = $t_val->value($msg);
        $val_priv->set_owner_id($t->usr1->id);
        $val_priv->set_share_id($private_id);
        $test_name = 'the owner may read their own private value';
        $t->assert_true($test_name, $val_priv->is_readable_by($t->usr1));
        $test_name = 'another user may not read a private value';
        $t->assert_false($test_name, $val_priv->is_readable_by($t->usr2));
        $test_name = 'an admin may read another user private value';
        $t->assert_true($test_name, $val_priv->is_readable_by($t->usr_admin));

        $val_pub = $t_val->value($msg);
        $val_pub->set_owner_id($t->usr1->id);
        $test_name = 'a public value is readable by another user';
        $t->assert_true($test_name, $val_pub->is_readable_by($t->usr2));

        // the list filter drops the values another user may not read (allow_duplicates so both
        // test values are actually listed regardless of their id before filtering)
        $val_lst_read = new value_list($t->usr2);
        $val_lst_read->add($val_priv, true);
        $val_lst_read->add($val_pub, true);
        $val_lst_read->filter_readable_by($t->usr2);
        $test_name = 'the readable filter keeps only the public value for another user';
        $t->assert($test_name, count($val_lst_read->lst()), 1);

        $t->subheader($ts . 'sql write delete');
        $t->assert_sql_delete($sc, $val);
        $t->assert_sql_delete($sc, $val, [sql_type::USER]);
        // is covered already by the horizontal tests
        //$t->assert_sql_delete($sc, $val, [sql_type::LOG]);
        $t->assert_sql_delete($sc, $val, [sql_type::LOG, sql_type::USER]);
        // a logged delete of a value without a number logs no old value, so its function has a parameter less and
        // needs a name of its own, because a connection creates a function only once by its name (sql_db::has_query)
        $test_name = 'the logged delete of a value without a number has a function name of its own';
        $del_msg = new user_message($t->usr_system);
        $del_par_lst = [sql_type::LOG, sql_type::USER];
        $sc->reset(sql_db::POSTGRES);
        $qp_num = $val->sql_delete($sc, $del_msg, new sql_type_list($del_par_lst));
        $val_no_num = clone $val;
        $val_no_num->set_number(null);
        $sc->reset(sql_db::POSTGRES);
        $qp_no_num = $val_no_num->sql_delete($sc, $del_msg, new sql_type_list($del_par_lst));
        $t->assert_text_contains($test_name, $qp_no_num->name, sql::NAME_EXT_NO_VALUE);
        // negative: the delete of a value with a number keeps the name of the existing sql test file
        $test_name = '... but the delete of a value with a number keeps its name';
        $t->assert_text_not_contains($test_name, $qp_num->name, sql::NAME_EXT_NO_VALUE);
        $t->assert_msg($test_name, $del_msg);
        $t->assert_sql_delete($sc, $val, [sql_type::USER, sql_type::EXCLUDE]);
        $t->assert_sql_delete($sc, $val_16);
        $t->assert_sql_delete($sc, $val_16, [sql_type::USER]);
        $t->assert_sql_delete($sc, $val_16, [sql_type::LOG]);
        $t->assert_sql_delete($sc, $val_16, [sql_type::LOG, sql_type::USER]);
        $t->assert_sql_delete($sc, $val_17, [sql_type::LOG]);
        $t->assert_sql_delete($sc, $val_17, [sql_type::LOG, sql_type::USER]);
        $t->assert_sql_delete($sc, $val_txt, [sql_type::LOG]);


        $t->subheader($ts . 'database query creation');

        // sql to load a user-specific value by phrase group id
        $val->reset(true);
        $val->grp()->set_id(2);
        //$t->assert_load_sql_obj_vars($db_con, $val);

        $t->subheader($ts . 'value base object handling');
        $val = $t_val->value_16_filled();
        $t->assert_reset($val);

        $t->subheader($ts . 'value im- and export');
        $t->assert_ex_and_import($t_val->value($msg), $t->usr_system);
        $t->assert_ex_and_import($t_val->value_16_filled(), $t->usr_system);
        $json_file = 'unit/value/speed_of_light.json';
        $t->assert_json_file(new value($t->usr1), $json_file);

        // the base part exports the source of the value by its name
        $test_name = 'export the source name';
        $val = $t_val->light_speed();
        $exp = $val->export_json($msg, [], false);
        $t->assert($test_name, $exp[json_fields::SOURCE_NAME], sources::SIB);
        $msg->reset();

        // negative: a value without a source exports no source name
        $test_name = 'export no source name without source';
        $val = $t_val->value_pi();
        $exp = $val->export_json($msg, [], false);
        $t->assert_key_not_exists($test_name, json_fields::SOURCE_NAME, $exp);
        $msg->reset();

        // a numeric value exports the number
        $test_name = 'export the number';
        $val = $t_val->value_pi();
        $exp = $val->export_json($msg, [], false);
        $t->assert($test_name, $exp[json_fields::NUMBER], values::PI);
        $msg->reset();

        // negative: a text value exports no number
        $test_name = 'export no number of a text value';
        $val = $t_val->text_value();
        $exp = $val->export_json($msg, [], false);
        $t->assert_key_not_exists($test_name, json_fields::NUMBER, $exp);
        $msg->reset();

        // a text value exports the text
        $test_name = 'export the text';
        $val = $t_val->text_value();
        $exp = $val->export_json($msg, [], false);
        $t->assert($test_name, $exp[json_fields::TEXT_VALUE], values::TEXT);
        $msg->reset();

        // negative: a numeric value exports no text
        $test_name = 'export no text of a numeric value';
        $val = $t_val->value_pi();
        $exp = $val->export_json($msg, [], false);
        $t->assert_key_not_exists($test_name, json_fields::TEXT_VALUE, $exp);
        $msg->reset();

        // a geolocation value exports the geolocation
        $test_name = 'export the geolocation';
        $val = $t_val->geo_value();
        $exp = $val->export_json($msg, [], false);
        $t->assert($test_name, $exp[json_fields::GEO_VALUE], values::GEO);
        $msg->reset();

        // negative: a numeric value exports no geolocation
        $test_name = 'export no geolocation of a numeric value';
        $val = $t_val->value_pi();
        $exp = $val->export_json($msg, [], false);
        $t->assert_key_not_exists($test_name, json_fields::GEO_VALUE, $exp);
        $msg->reset();

        // a time value exports the time
        // TODO Prio 2 compare the text once export_json writes the time as text
        //      (see docs/llm/pending_prio_2.md, "api mapper", value_time)
        $test_name = 'export the time';
        $val = $t_val->time_value();
        $target = strtotime(values::TIME);
        $exp = $val->export_json($msg, [], false);
        $time = $exp[json_fields::TIME_VALUE];
        $timestamp = $time->getTimestamp();
        $t->assert($test_name, $timestamp, $target);
        $msg->reset();

        // negative: a numeric value exports no time
        $test_name = 'export no time of a numeric value';
        $val = $t_val->value_pi();
        $exp = $val->export_json($msg, [], false);
        $t->assert_key_not_exists($test_name, json_fields::TIME_VALUE, $exp);
        $msg->reset();

        $t->subheader($ts . 'ui formatting');

        $test_case = 'show the unit after the value';
        $val = $tl->ui_value($t_val->light_speed());
        $result = $tl->text_from_html($val->with_unit_and_info($msg_ui));
        $target = groups::LENGTH_DEFINITION . ' ' . values::SPEED_OF_LIGHT_TXT . ' ' . triple_names::M_PER_S;
        $t->assert($test_case, $result, $target);

        $t->subheader($ts . 'ui validation');

        $test_case = 'check the warning message if a value has more than one unit phrase';
        $val = $tl->ui_value($t_val->light_speed_with_two_units());
        $result = $val->warning_text($msg_ui);
        $target = 'the value has more than one unit: "'
            . triple_names::M_PER_S . '","' . word_names::HZ . '"';
        $t->assert($test_case, $result, $target);
        // negative: a value with a single unit is fine and stays without a warning
        $test_case = 'a value with one unit phrase has no warning';
        $val = $tl->ui_value($t_val->light_speed());
        $t->assert($test_case, $val->warning_text($msg_ui), '');

        $t->subheader($ts . 'html frontend');

        $val = $t_val->value($msg);
        // TODO Prio 2 add class field to api message
        $t->assert_api_to_ui($val, new value_ui());

        // the value default page also shows the source with a link to the source page
        // and the time of the last update in the user's date time format
        global $ui_sys;
        $form = new system_form();
        $val_page = $t_val->value_page_ui($msg);
        $test_name = 'the value page shows the source with a link to the source';
        $t->assert_text_contains($test_name, $form->show_source($val_page), sources::SIB);
        $test_name = 'the value page shows the time of the last update';
        $t->assert_text_contains($test_name, $form->show_last_update($val_page),
            date_format(new DateTime(test_const::DUMMY_DATETIME), $ui_sys->cfg->date_time_format()));
        // a value without a source or an update time shows the labels of the empty fields
        $val_plain = $t_val->people_zh_canton_mio_symbol_ui();
        $test_name = 'a value without a source shows only the source label';
        $t->assert($test_name, $form->show_source($val_plain),
            $t->labeled(msg_id::FORM_SELECT_SOURCE, ''));
        // the last update is written by the system, so it shows no lonely label
        $test_name = 'a value without an update time shows no last update line';
        $t->assert($test_name, $form->show_last_update($val_plain), '');

        // TODO Prio 2 move to ui tests
        $val_ui = new value_ui($val->api_json([api_types::INCL_PHRASES]));
        // the value has no source, so the link is followed by the grey "-" mark (see sandbox_value::quality_mark)
        $test_name = 'value edit link';
        $t->assert($test_name, $val_ui->value_edit($msg_ui), '<a href="' . api::MAIN_SCRIPT . '?' . url_var::MASK . '=' . views::VALUE_DEFAULT_ID . '&amp;id=5">3.14</a>' . $val_ui->quality_mark());
        $test_name = '... with the mark of the missing source';
        $t->assert_text_contains($test_name, $val_ui->quality_mark(), msg_id::QUALITY_MARK_NO_SOURCE->text());
        // negative: a value that is not converted has no note
        $test_name = '... but without the note of a converted number';
        $t->assert($test_name, $val_ui->note_mark(), '');
        // a number in another unit, currency or price base than the page has the note with its description
        $test_name = 'a converted value has the note';
        $cnv_json = json_decode($val->api_json([api_types::INCL_PHRASES]), true);
        $cnv_json[json_fields::PHRASES][] = [
            json_fields::ID => self::CONVERTED_PHRASE_ID,
            json_fields::NAME => words::CONVERTED,
            json_fields::OBJECT_CLASS => json_fields::CLASS_WORD
        ];
        $cnv_json[json_fields::DESCRIPTION] = self::CONVERTED_DESCRIPTION;
        $cnv_ui = new value_ui(json_encode($cnv_json));
        $t->assert_text_contains($test_name, $cnv_ui->note_mark(), sandbox_value_ui::QUALITY_MARK_CONVERTED . '</span>');
        $test_name = '... with the description that names the conversion as the tooltip';
        $t->assert_text_contains($test_name, $cnv_ui->note_mark(), self::CONVERTED_DESCRIPTION);
        $test_name = '... also behind the quality mark';
        $t->assert_text_contains($test_name, $cnv_ui->quality_mark(), self::CONVERTED_DESCRIPTION);
        // negative: without a description the tooltip explains the note in general
        $test_name = 'a converted value without a description explains the note in general';
        unset($cnv_json[json_fields::DESCRIPTION]);
        $cnv_plain = new value_ui(json_encode($cnv_json));
        $t->assert_text_contains($test_name, $cnv_plain->note_mark(), msg_id::QUALITY_MARK_CONVERTED->text());

        $t->subheader($ts . 'convert and api');

        // casting API
        $grp = $t_grp->group();
        $val = new value($t->usr1, round(values::PI_LONG, 13), $grp);
        $t->assert_api($val, 'value_without_phrases');
        $t->assert_api($val, 'value_with_phrases', [api_types::INCL_PHRASES]);
        $val = $t_val->time_value();
        $t->assert_api($val);
        $t->assert_api($val, 'value_with_phrases', [api_types::INCL_PHRASES]);
        $val = $t_val->text_value();
        $t->assert_api($val);
        $t->assert_api($val, 'value_with_phrases', [api_types::INCL_PHRASES]);
        $val = $t_val->geo_value();
        $t->assert_api($val);
        $t->assert_api($val, 'value_with_phrases', [api_types::INCL_PHRASES]);

        // casting figure
        $val = new value($t->usr1);
        $val->set_number(values::SAMPLE_PCT);
        $fig = $val->figure();
        $t->assert($t->name . ' get figure', $fig->number(), $val->number());

        // start the test section (ts)
        $ts = 'unit value time series ';
        $t->header($ts);

        $t->subheader($ts . 'database query creation');

        // sql to load a user-specific time series by id
        $vts = new value_time_series($t->usr1);
        $vts->set_grp($t_grp->group_16());
        $t->assert_sql_by_id($sc, $vts);

        // ... and the related default time series
        // TODO Prio 2 activate
        //$t->assert_sql_standard($sc, $vts);

        // sql to load a user-specific time series by phrase group id
        $vts->reset(true);
        $vts->grp()->set_id(2);
        $this->assert_sql_by_grp($t, $db_con, $vts, $vts->grp());

        $t->subheader($ts . 'sql write');
        // the update of the standard row and the insert of the user row of an excluded time series
        $vts_db = new value_time_series($t->usr1);
        $vts_db->set_grp($t_grp->group_16());
        $vts_excl = new value_time_series($t->usr1);
        $vts_excl->set_grp($t_grp->group_16());
        $vts_excl->exclude();
        $t->assert_sql_update($sc, $vts_excl, $vts_db, [sql_type::LOG]);
        $t->assert_sql_save_fields($sc, $vts_excl, $vts_db, [sql_type::LOG]);

        $t->subheader($ts . 'data sql setup');
        $tsn = $t_val->value_ts_data();
        $t->assert_sql_table_create($tsn);
        $t->assert_sql_index_create($tsn);
        // TODO Prio 2 activate
        //$t->assert_sql_foreign_key_create($tsn);


        $t->subheader($ts . 'scaling');

        $test_name = 'scale the number of Swiss inhabitants from million to single inhabitants';
        $trm_lst = $t_phr->ch_inhabitants_in_mio_2019()->term_list();
        $res_phr_lst = $t_phr->phrase_list_one();
        $mio_val = $t_val->value_ch();
        $result = $mio_val->scale_new($res_phr_lst, $msg, $trm_lst);
        $target = values::CH_INHABITANTS_2020_IN_MIO * 1000000;
        //$t->assert($test_name, $result, $target);

    }

    /**
     * similar to assert_load_sql of the testing class but select a value by the phrase group
     *
     * @param test_cleanup $t the testing object with the error counter
     * @param sql_db $db_con does not need to be connected to a real database
     * @param object $usr_obj the user sandbox object e.g. a verb
     */
    private function assert_sql_by_grp(test_cleanup $t, sql_db $db_con, object $usr_obj, group $grp): void
    {

        $sc = $db_con->sql_creator();

        // check the Postgres query syntax
        $sc->reset(sql_db::POSTGRES);
        $qp = $usr_obj->load_sql_by_grp($sc, $grp, $usr_obj::class);
        $result = $t->assert_qp($qp, $sc->db_type);

        // ... and check the MySQL query syntax
        if ($result) {
            $sc->reset(sql_db::MYSQL);
            $qp = $usr_obj->load_sql_by_grp($sc, $grp, $usr_obj::class);
            $t->assert_qp($qp, $sc->db_type);
        }
    }

    /**
     * check the SQL statement to set the update trigger for a value
     * for all allowed SQL database dialects
     *
     * @param test_cleanup $t the testing object with the error counter
     * @param sql_db $db_con does not need to be connected to a real database
     * @param value $val the value without a last update timestamp
     * @param value $db_val the value as it is expected to be in the database
     * @return bool true if all tests are fine
     */
    function assert_sql_update_trigger(
        test_cleanup $t,
        sql_db $db_con, value $val,
        value $db_val
    ): bool
    {
        $sc = $db_con->sql_creator();
        $msg = new user_message();
        $fields = array(fields::FLD_LAST_UPDATE);
        $values = array(sql::NOW);
        // check the Postgres query syntax
        $sc->reset(sql_db::POSTGRES);
        $qp = $val->sql_update($sc, $db_val, $msg);
        $result = $t->assert_qp($qp, $sc->db_type);

        // ... and check the MySQL query syntax
        if ($result) {
            $sc->reset(sql_db::MYSQL);
            $qp = $val->sql_update($sc, $db_val, $msg);
            $result = $t->assert_qp($qp, $sc->db_type);
        }
        return $result;
    }

}