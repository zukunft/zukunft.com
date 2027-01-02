<?php

/*

    test/unit/language.php - unit testing of the language functions
    ----------------------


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

    Copyright (c) 1995-2026 zukunft.com AG, Zurich
    Heang Lor <heang@zukunft.com>

    http://zukunft.com

*/

namespace Zukunft\ZukunftCom\test\php\unit;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;

include_once paths::MODEL_HELPER . 'type_lists.php';
include_once paths::SHARED_CONST . 'refs.php';
include_once paths::SHARED_ENUM . 'change_actions.php';
include_once paths::SHARED_ENUM . 'sys_log_statuum.php';
include_once paths::SHARED_ENUM . 'user_statuum.php';
include_once paths::SHARED . 'json_fields.php';
include_once paths::SHARED_CONST_FIELDS . 'fields.php';

use Zukunft\ZukunftCom\main\php\cfg\component\component_link_type;
use Zukunft\ZukunftCom\main\php\cfg\component\view_style;
use Zukunft\ZukunftCom\main\php\cfg\db\sql;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_type;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_cache_status;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_cache_type;
use Zukunft\ZukunftCom\main\php\cfg\helper\type_lists;
use Zukunft\ZukunftCom\main\php\cfg\helper\type_object;
use Zukunft\ZukunftCom\main\php\cfg\ref\ref_type;
use Zukunft\ZukunftCom\main\php\cfg\ref\source_type;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\protection_type;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\share_type;
use Zukunft\ZukunftCom\main\php\cfg\log\change_action_list;
use Zukunft\ZukunftCom\main\php\cfg\system\job_status;
use Zukunft\ZukunftCom\main\php\cfg\system\job_status_list;
use Zukunft\ZukunftCom\main\php\cfg\system\job_type;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_type;
use Zukunft\ZukunftCom\main\php\cfg\system\sys_log_function;
use Zukunft\ZukunftCom\main\php\cfg\system\sys_log_level;
use Zukunft\ZukunftCom\main\php\cfg\system\sys_log_status;
use Zukunft\ZukunftCom\main\php\cfg\system\sys_log_status_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_status_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\user\user_official_type;
use Zukunft\ZukunftCom\main\php\cfg\user\user_profile;
use Zukunft\ZukunftCom\main\php\cfg\user\user_status;
use Zukunft\ZukunftCom\main\php\cfg\user\user_type;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb;
use Zukunft\ZukunftCom\main\php\cfg\view\view_link_type;
use Zukunft\ZukunftCom\main\php\cfg\view\view_relation_type;
use Zukunft\ZukunftCom\main\php\cfg\view\view_type;
use Zukunft\ZukunftCom\main\php\shared\const\refs;
use Zukunft\ZukunftCom\main\php\shared\enum\change_actions;
use Zukunft\ZukunftCom\main\php\shared\enum\sys_log_statuum;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\types\job_statuum;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types as phrase_type_shared;
use Zukunft\ZukunftCom\main\php\shared\enum\user_profiles;
use Zukunft\ZukunftCom\main\php\shared\enum\user_statuum;
use Zukunft\ZukunftCom\main\php\web\types\type_object as type_object_ui;
use Zukunft\ZukunftCom\main\php\web\user\user_message as user_message_ui;
use Zukunft\ZukunftCom\test\php\create\test_types;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;

class type_tests
{

    function run(test_cleanup $t): void
    {

        // init
        $sc = new sql_creator();
        $db_con = new sql_db();
        $t_typ = new test_types($t);
        $msg = new user_message();
        $msg_ui = new user_message_ui();
        $t->name = 'type->';
        $t->resource_path = 'db/type/';

        // start the test section (ts)
        $ts = 'unit type ';
        $t->header($ts);

        // TODO Prio 2 job_types

        $t->subheader($ts . 'types json cache round trip');
        // the backend can load all types with one cached json instead of one select per list,
        // so the api json of the type lists must restore the complete type lists exactly
        $typ_lst_all = new type_lists();
        $typ_lst_all->load_dummy();
        $api_json = $typ_lst_all->api_json_array([], $msg);
        $typ_lst_cached = new type_lists();
        $msg = new user_message(user::system());
        $test_name = 'the type lists are filled from the types api json';
        $t->assert_true($test_name, $typ_lst_cached->fill_from_api_json($api_json, $msg));
        // building and comparing the complete type list api json takes longer than a normal unit
        // function, so a calculation timeout is used to avoid a false timeout as the type list grows
        $test_name = 'the filled type lists recreate exactly the same types api json';
        $t->assert($test_name, json_encode($typ_lst_cached->api_json_array([], $msg)), json_encode($api_json), $t::TIMEOUT_LIMIT_CALC);
        $test_name = 'a phrase type is selected by code id like after a database load';
        $t->assert($test_name,
            $typ_lst_cached->phr_typ->id(phrase_type_shared::PERCENT),
            $typ_lst_all->phr_typ->id(phrase_type_shared::PERCENT));

        $test_name = 'an api json without the verbs does not fill the type lists';
        $api_json_verbless = $api_json;
        unset($api_json_verbless[json_fields::LIST_VERBS]);
        $msg = new user_message(user::system());
        $t->assert_false($test_name, (new type_lists())->fill_from_api_json($api_json_verbless, $msg));
        $test_name = 'an empty api json does not fill the type lists';
        $msg = new user_message(user::system());
        $t->assert_false($test_name, (new type_lists())->fill_from_api_json([], $msg));

        // the code id links program code to the type,
        // so only a trusted source e.g. the db cached types json is allowed to set it
        $msg = new user_message(user::system());
        $typ = new type_object('original_code_id', 'type name', null, 1);
        $typ->api_mapper([json_fields::CODE_ID => 'changed_code_id'], $msg);
        $test_name = 'an untrusted api json cannot change the code id of a type';
        $t->assert($test_name, $typ->get_code_id(), 'original_code_id');
        $typ->api_mapper([json_fields::CODE_ID => 'cached_code_id'], $msg, true);
        $test_name = 'a trusted source e.g. the db cached types json sets the code id';
        $t->assert($test_name, $typ->get_code_id(), 'cached_code_id');

        // the same trust rule applies to the reference base url and the verb usage
        $msg = new user_message(user::system());
        $ref_typ = new ref_type('wikipedia', 'wikipedia', null, 1);
        $ref_typ->api_mapper([json_fields::URL => 'https://untrusted.example/'], $msg);
        $test_name = 'an untrusted api json cannot change the reference base url';
        $t->assert_null($test_name, $ref_typ->url);
        $ref_typ->api_mapper([json_fields::URL => 'https://en.wikipedia.org/wiki/'], $msg, true);
        $test_name = 'a trusted source e.g. the db cached types json sets the reference base url';
        $t->assert($test_name, $ref_typ->url, 'https://en.wikipedia.org/wiki/');
        $msg = new user_message(user::system());
        $vrb = new verb();
        $vrb->api_mapper([json_fields::USAGE => 7], $msg);
        $test_name = 'an untrusted api json cannot change the verb usage';
        $t->assert_null($test_name, $vrb->usage);
        $vrb->api_mapper([json_fields::USAGE => 7], $msg, true);
        $test_name = 'a trusted source e.g. the db cached types json sets the verb usage';
        $t->assert($test_name, $vrb->usage, 7);

        $t->subheader($ts . 'api mapper');

        // the type part of the mapper is shared by all types, so it is tested with the sys log status
        $test_name = 'the type part of the mapper sets the name';
        $typ = new type_object('');
        $typ->api_mapper(json_decode($t_typ->sys_log_status()->api_json(), true), $msg);
        $t->assert($test_name, $typ->name(), sys_log_statuum::OPEN_NAME);
        $msg->reset();

        // negative: the code id links program code to the type, so an untrusted json never sets it
        $test_name = 'the type part of the mapper ignores the code id of an untrusted json';
        $typ = new type_object(null);
        $typ->api_mapper(json_decode($t_typ->sys_log_status()->api_json(), true), $msg);
        $t->assert_null($test_name, $typ->code_id);
        $msg->reset();

        $test_name = 'the user profile mapper sets the right level';
        $usr_prf = new user_profile('');
        $usr_prf->api_mapper(json_decode($t_typ->user_profile()->api_json(), true), $msg);
        $t->assert($test_name, $usr_prf->right_level, user_profiles::NORMAL_LEVEL);
        $msg->reset();

        // negative: an empty right level is no level, so the profile keeps none
        $test_name = 'the user profile mapper ignores an empty right level';
        $usr_prf = new user_profile('');
        $usr_prf->api_mapper([json_fields::RIGHT_LEVEL => ''], $msg);
        $t->assert_null($test_name, $usr_prf->right_level);
        $msg->reset();

        $test_name = 'the sys log status mapper sets the status';
        $api_json = json_decode($t_typ->sys_log_status()->api_json(), true);
        $api_json[json_fields::STATUS] = sys_log_statuum::OPEN_ID;
        $log_sta = new sys_log_status('');
        $log_sta->api_mapper($api_json, $msg);
        $t->assert($test_name, $log_sta->status_id, sys_log_statuum::OPEN_ID);
        $msg->reset();

        // negative: an empty status is no status, so the sys log status keeps none
        $test_name = 'the sys log status mapper ignores an empty status';
        $log_sta = new sys_log_status('');
        $log_sta->api_mapper([json_fields::STATUS => ''], $msg);
        $t->assert_null($test_name, $log_sta->status_id);
        $msg->reset();

        $test_name = 'the job status mapper sets the priority';
        $api_json = json_decode($t_typ->job_status()->api_json(), true);
        $api_json[json_fields::PRIORITY] = job_statuum::PRIO_HIGHEST;
        $job_sta = new job_status('');
        $job_sta->api_mapper($api_json, $msg);
        $t->assert($test_name, $job_sta->prio, job_statuum::PRIO_HIGHEST);
        $msg->reset();

        // negative: an empty priority is no priority, so the job status keeps the priority it has
        $test_name = 'the job status mapper keeps the priority on an empty priority';
        $job_sta = $t_typ->job_status();
        $job_sta->prio = job_statuum::PRIO_HIGHEST;
        $job_sta->api_mapper([json_fields::PRIORITY => ''], $msg);
        $t->assert($test_name, $job_sta->prio, job_statuum::PRIO_HIGHEST);
        $msg->reset();

        // the frontend type is filled from the api json of the backend type
        $test_name = 'the frontend type mapper sets the name';
        $typ_ui = new type_object_ui(0, sys_log_statuum::OPEN);
        $typ_ui->api_mapper(json_decode($t_typ->sys_log_status()->api_json(), true), $msg_ui);
        $t->assert($test_name, $typ_ui->name(), sys_log_statuum::OPEN_NAME);
        $msg_ui->reset();

        // negative: the id is mandatory, so a type json without it is reported
        $test_name = 'the frontend type mapper reports a json without id';
        $api_json = json_decode($t_typ->sys_log_status()->api_json(), true);
        unset($api_json[json_fields::ID]);
        $typ_ui = new type_object_ui(0, sys_log_statuum::OPEN);
        $t->assert_false($test_name, $typ_ui->api_mapper($api_json, $msg_ui));
        $msg_ui->reset();

        $t->subheader($ts . 'api json array');

        // the type object adds its own vars e.g. the code id
        $test_name = 'code id of a type';
        $typ = $t_typ->sys_log_status();
        $vars = $typ->api_json_array([], $msg);
        $t->assert($test_name, $vars[json_fields::CODE_ID] ?? '', sys_log_statuum::OPEN);
        $msg->reset();

        // negative: a type without code id sends no code id
        $test_name = 'no code id of a type without';
        $typ = $t_typ->sys_log_status();
        $typ->code_id = null;
        $vars = $typ->api_json_array([], $msg);
        $t->assert_null($test_name, $vars[json_fields::CODE_ID]);
        $msg->reset();

        // the sys log status sends the status it leads to
        $test_name = 'status of a sys log status';
        $log_sta = $t_typ->sys_log_status();
        $log_sta->status_id = sys_log_statuum::OPEN_ID;
        $vars = $log_sta->api_json_array([], $msg);
        $t->assert($test_name, $vars[json_fields::STATUS] ?? 0, sys_log_statuum::OPEN_ID);
        $msg->reset();

        // negative: a sys log status without status sends none
        $test_name = 'no status of a sys log status';
        $log_sta = $t_typ->sys_log_status();
        $vars = $log_sta->api_json_array([], $msg);
        $t->assert_null($test_name, $vars[json_fields::STATUS]);
        $msg->reset();

        // the job status sends its priority
        $test_name = 'priority of a job status';
        $job_sta = $t_typ->job_status();
        $job_sta->prio = job_statuum::PRIO_HIGHEST;
        $vars = $job_sta->api_json_array([], $msg);
        $t->assert($test_name, $vars[json_fields::PRIORITY] ?? 0, job_statuum::PRIO_HIGHEST);
        $msg->reset();

        // negative: a job status without preset sends the default priority zero
        $test_name = 'default priority of a job status';
        $job_sta = $t_typ->job_status();
        $vars = $job_sta->api_json_array([], $msg);
        $t->assert($test_name, $vars[json_fields::PRIORITY], 0);
        $msg->reset();

        // the phrase type sends its scaling factor and symbol
        $test_name = 'scale of a phrase type';
        $phr_typ = $t_typ->phrase_type_scaling_pct();
        $vars = $phr_typ->api_json_array([], $msg);
        $t->assert($test_name, $vars[json_fields::SCALE] ?? 0, test_types::SCALING_PCT_SCALE);
        $msg->reset();

        // negative: a phrase type without scaling factor sends none
        $test_name = 'no scale of a phrase type';
        $phr_typ = $t_typ->phrase_type();
        $vars = $phr_typ->api_json_array([], $msg);
        $t->assert_null($test_name, $vars[json_fields::SCALE]);
        $msg->reset();

        // the symbol of the phrase type e.g. to show the unit
        $test_name = 'symbol of a phrase type';
        $phr_typ = $t_typ->phrase_type_scaling_pct();
        $vars = $phr_typ->api_json_array([], $msg);
        $t->assert($test_name, $vars[json_fields::SYMBOL] ?? '', test_types::SCALING_PCT_SYMBOL);
        $msg->reset();

        // negative: a phrase type without symbol sends none
        $test_name = 'no symbol of a phrase type';
        $phr_typ = $t_typ->phrase_type();
        $vars = $phr_typ->api_json_array([], $msg);
        $t->assert_null($test_name, $vars[json_fields::SYMBOL]);
        $msg->reset();

        // the type list sends one entry per type
        $test_name = 'one entry per type';
        $typ_lst = $typ_lst_all->sys_log_sta;
        $vars = $typ_lst->api_json_array([], $msg);
        $first = $vars[0];
        $t->assert($test_name, $first[json_fields::CODE_ID], sys_log_statuum::OPEN);
        $msg->reset();

        // negative: an empty type list sends an empty array
        $test_name = 'empty type list';
        $typ_lst = new sys_log_status_list();
        $vars = $typ_lst->api_json_array([], $msg);
        $t->assert($test_name, $vars, []);
        $msg->reset();

        // a ref type uses its own api json array e.g. with the base url
        $test_name = 'ref type entry with url';
        $typ_lst = $typ_lst_all->ref_typ;
        $vars = $typ_lst->api_json_array([], $msg);
        $first = $vars[0];
        $t->assert_key_exists($test_name, json_fields::URL, $first);
        $msg->reset();

        // negative: a standard type sends only the common type fields
        $test_name = 'standard type entry without url';
        $typ_lst = $typ_lst_all->sys_log_sta;
        $vars = $typ_lst->api_json_array([], $msg);
        $first = $vars[0];
        $t->assert_key_not_exists($test_name, json_fields::URL, $first);
        $msg->reset();

        // the type lists send one key per api list
        $test_name = 'one key per api list';
        $vars = $typ_lst_all->api_json_array([], $msg);
        $t->assert($test_name, array_keys($vars), array_keys(type_lists::API_LISTS));
        $msg->reset();

        // negative: the system views are not part of the type lists
        $test_name = 'no system views in the type lists';
        $vars = $typ_lst_all->api_json_array([], $msg);
        $t->assert_key_not_exists($test_name, json_fields::LIST_SYSTEM_VIEWS, $vars);
        $msg->reset();

        $t->subheader($ts . 'export');

        // a ref type exports its base url
        $test_name = 'ref type url';
        $ref_typ = $t_typ->ref_type();
        $ref_typ->url = refs::PI_URL;
        $exp = $ref_typ->export_json($msg, [], false);
        $t->assert($test_name, $exp[json_fields::URL], refs::PI_URL);
        $msg->reset();

        // negative: a ref type without base url exports no url
        $test_name = 'no ref type url';
        $ref_typ = $t_typ->ref_type();
        $exp = $ref_typ->export_json($msg, [], false);
        $t->assert_key_not_exists($test_name, json_fields::URL, $exp);
        $msg->reset();

        // a user profile exports its right level
        $test_name = 'user profile right level';
        $usr_prf = $t_typ->user_profile();
        $exp = $usr_prf->export_json($msg, [], false);
        $t->assert($test_name, $exp[json_fields::RIGHT_LEVEL], user_profiles::NORMAL_LEVEL);
        $msg->reset();

        // negative: a user profile without right level exports no level
        $test_name = 'no user profile right level';
        $usr_prf = $t_typ->user_profile();
        $usr_prf->right_level = null;
        $exp = $usr_prf->export_json($msg, [], false);
        $t->assert_key_not_exists($test_name, json_fields::RIGHT_LEVEL, $exp);
        $msg->reset();

        // a job status exports its priority
        $test_name = 'job status priority';
        $job_sta = $t_typ->job_status();
        $job_sta->prio = job_statuum::PRIO_HIGHEST;
        $exp = $job_sta->export_json($msg, [], false);
        $t->assert($test_name, $exp[json_fields::PRIORITY], job_statuum::PRIO_HIGHEST);
        $msg->reset();

        // negative: a job status without priority exports no priority
        $test_name = 'no job status priority';
        $job_sta = $t_typ->job_status();
        $job_sta->prio = null;
        $exp = $job_sta->export_json($msg, [], false);
        $t->assert_key_not_exists($test_name, json_fields::PRIORITY, $exp);
        $msg->reset();

        // a sys log status exports the status it leads to
        $test_name = 'sys log status status';
        $log_sta = $t_typ->sys_log_status();
        $log_sta->status_id = sys_log_statuum::OPEN_ID;
        $exp = $log_sta->export_json($msg, [], false);
        $t->assert($test_name, $exp[json_fields::STATUS], sys_log_statuum::OPEN_ID);
        $msg->reset();

        // negative: a sys log status without status exports no status
        $test_name = 'no sys log status status';
        $log_sta = $t_typ->sys_log_status();
        $exp = $log_sta->export_json($msg, [], false);
        $t->assert_key_not_exists($test_name, json_fields::STATUS, $exp);
        $msg->reset();

        // a sys log status exports the action that leads to it
        $test_name = 'sys log status action';
        $log_sta = $t_typ->sys_log_status_assigned();
        $exp = $log_sta->export_json($msg, [], false);
        $t->assert($test_name, $exp[json_fields::ACTION], test_types::SYS_LOG_ASSIGNED_ACTION);
        $msg->reset();

        // negative: the initial sys log status has no action, so it exports none
        $test_name = 'no sys log status action';
        $log_sta = $t_typ->sys_log_status();
        $exp = $log_sta->export_json($msg, [], false);
        $t->assert_key_not_exists($test_name, json_fields::ACTION, $exp);
        $msg->reset();

        // a phrase type exports its scaling factor
        $test_name = 'phrase type scale';
        $phr_typ = $t_typ->phrase_type_scaling_pct();
        $exp = $phr_typ->export_json($msg, [], false);
        $t->assert($test_name, $exp[json_fields::SCALE], test_types::SCALING_PCT_SCALE);
        $msg->reset();

        // negative: a phrase type without scaling factor exports no scale
        $test_name = 'no phrase type scale';
        $phr_typ = $t_typ->phrase_type();
        $exp = $phr_typ->export_json($msg, [], false);
        $t->assert_key_not_exists($test_name, json_fields::SCALE, $exp);
        $msg->reset();

        // a phrase type exports its symbol
        $test_name = 'phrase type symbol';
        $phr_typ = $t_typ->phrase_type_scaling_pct();
        $exp = $phr_typ->export_json($msg, [], false);
        $t->assert($test_name, $exp[json_fields::SYMBOL], test_types::SCALING_PCT_SYMBOL);
        $msg->reset();

        // negative: a phrase type without symbol exports no symbol
        $test_name = 'no phrase type symbol';
        $phr_typ = $t_typ->phrase_type();
        $exp = $phr_typ->export_json($msg, [], false);
        $t->assert_key_not_exists($test_name, json_fields::SYMBOL, $exp);
        $msg->reset();

        $t->subheader($ts . 'add');

        // a type with a code id is added and can be selected by the code id
        $test_name = 'a type with code id is added';
        $typ_lst = new sys_log_status_list();
        $typ_lst->add($t_typ->sys_log_status());
        $sta_id = $typ_lst->id(sys_log_statuum::OPEN);
        $t->assert($test_name, $sta_id, sys_log_statuum::OPEN_ID);

        // negative: a type without code id is not added to a list where the user cannot add types
        $test_name = 'a type without code id is refused';
        $typ_lst = new sys_log_status_list();
        $typ_lst->add($t_typ->sys_log_status_without_code_id(), false);
        $cnt = $typ_lst->count();
        $t->assert($test_name, $cnt, 0);

        $t->subheader($ts . 'code link csv row mapper');
        // the statuum csv files are found by the status list class,
        // because statuum is the latin plural of status (see config_csv_get_file)
        $usr_sta_lst = new user_status_list();
        $usr_sta_lst->load_dummy();
        $test_name = 'the user statuum csv fills the user status dummy list';
        $t->assert_false($test_name, $usr_sta_lst->is_empty());
        // the name column is the one of the type class e.g. user_status_name, so a name is never the id of the row
        $test_name = '... with the name of the csv row';
        $usr_sta_name = $usr_sta_lst->get(user_statuum::READ_ONLY_ID)?->name();
        $t->assert($test_name, $usr_sta_name, user_statuum::READ_ONLY_NAME);
        // a type class named by the singular e.g. job_status has the csv file job_statuum
        $test_name = 'the job statuum csv fills the job status dummy list with the database id';
        $job_sta_lst = new job_status_list();
        $job_sta_lst->load_dummy();
        $job_sta_id = $job_sta_lst->id(job_statuum::STATUS_NEW);
        $t->assert($test_name, $job_sta_id, job_statuum::STATUS_NEW_ID);
        $test_name = '... and the name of the csv row';
        $job_sta_name = $job_sta_lst->get(job_statuum::STATUS_NEW_ID)?->name();
        $t->assert($test_name, $job_sta_name, job_statuum::STATUS_NEW_NAME);
        // negative: a csv without description column e.g. change_actions.csv gives no description
        $test_name = 'a change action of the dummy list has no description, because its csv has none';
        $cng_act_lst = new change_action_list();
        $cng_act_lst->load_dummy();
        $cng_act_com = $cng_act_lst->get_by_code_id(change_actions::ADD)?->description;
        $t->assert_null($test_name, $cng_act_com);

        // the code link csv loader maps each csv row via the id field name derived from the class,
        // so the derived name must match the csv and table column even for the enum classes
        $test_name = 'id field of the sys log status enum matches the csv and table column';
        $t->assert($test_name, $db_con->get_id_field_name(sys_log_statuum::class), sys_log_status::FLD_ID);
        $test_name = 'id field of the user status enum matches the csv and table column';
        $t->assert($test_name, $db_con->get_id_field_name(user_statuum::class), user_status::FLD_ID);

        $test_name = 'a code link csv row with the id column fills the sys log status';
        $log_sta = new sys_log_status('');
        $csv_row = [
            sys_log_status::FLD_ID => sys_log_statuum::OPEN_ID,
            sys_log_status::FLD_NAME => sys_log_statuum::OPEN_NAME,
            fields::FLD_CODE_ID => sys_log_statuum::OPEN,
            fields::FLD_DESCRIPTION => sys_log_statuum::OPEN_COM
        ];
        $t->assert_true($test_name, $log_sta->row_mapper_typ_obj($csv_row, $msg, sys_log_statuum::class));
        $test_name = 'the code id of the sys log status is filled from the csv row';
        $t->assert($test_name, $log_sta->code_id, sys_log_statuum::OPEN);
        $test_name = 'the name of the sys log status is filled from the csv row';
        $t->assert($test_name, $log_sta->name(), sys_log_statuum::OPEN_NAME);

        $test_name = 'a code link csv row without the id column reports a failed mapping';
        $log_sta = new sys_log_status('');
        $csv_row = [
            sys_log_status::FLD_NAME => sys_log_statuum::OPEN_NAME,
            fields::FLD_CODE_ID => sys_log_statuum::OPEN
        ];
        $map_row = fn() => $log_sta->row_mapper_typ_obj($csv_row, $msg, sys_log_statuum::class);
        $t->assert_log_err($test_name, $map_row, 'id field is missing for ' . sys_log_statuum::class, $msg);
        $test_name = '... and the mapping is not ok';
        $t->assert_false($test_name, $msg->is_ok());
        $msg->reset();

        // the setup maps each row of phrase_types.csv, which has the text NULL for a type without scaling
        $test_name = 'the scaling factor of a phrase type is filled from the csv row';
        $phr_typ = new phrase_type('');
        $phr_id_fld = $db_con->get_id_field_name(phrase_type::class);
        $csv_row = [
            $phr_id_fld => phrase_type_shared::SCALING_PCT_ID,
            type_object::FLD_NAME => phrase_type_shared::SCALING_PCT_NAME,
            fields::FLD_CODE_ID => phrase_type_shared::SCALING_PCT,
            phrase_type::FLD_SCALE => (string)test_types::SCALING_PCT_SCALE
        ];
        $phr_typ->row_mapper_typ_obj($csv_row, $msg, phrase_type::class);
        $t->assert($test_name, $phr_typ->scale, test_types::SCALING_PCT_SCALE);
        $msg->reset();
        // negative: a type without scaling has no scaling factor
        $test_name = '... but not from the text NULL of a type without scaling';
        $phr_typ = new phrase_type('');
        $csv_row[phrase_type::FLD_SCALE] = sql::NULL_VALUE;
        $phr_typ->row_mapper_typ_obj($csv_row, $msg, phrase_type::class);
        $t->assert_null($test_name, $phr_typ->scale);
        $msg->reset();
        $test_name = '... and a scaling factor that is not an integer is an internal error';
        $phr_typ = new phrase_type('');
        $csv_row[phrase_type::FLD_SCALE] = phrase_type_shared::SCALING_PCT;
        $map_row = fn() => $phr_typ->row_mapper_typ_obj($csv_row, $msg, phrase_type::class);
        $t->assert_log_err($test_name, $map_row, phrase_type::MSG_SCALE_NO_INT, $msg);
        $msg->reset();

        $t->subheader($ts . 'type load sql');
        // a type child class must create its load sql with its own table and id field
        // and never fall back to the type_list base class
        $log_fnc = new sys_log_function('', '', null, 1);
        $t->assert_sql_by_id($sc, $log_fnc);

        $t->subheader($ts . 'system log type sql setup');
        $log_typ = new sys_log_level('');
        $t->assert_sql_table_create($log_typ);
        $t->assert_sql_index_create($log_typ);

        $t->subheader($ts . 'system log status sql setup');
        $log_sta = new sys_log_status('');
        $t->assert_sql_table_create($log_sta);
        $t->assert_sql_index_create($log_sta);

        $t->subheader($ts . 'system log status sql setup');
        $log_fuc = new sys_log_function('');
        $t->assert_sql_table_create($log_fuc);
        $t->assert_sql_index_create($log_fuc);
        $t->assert_sql_foreign_key_create($log_fuc);

        $t->subheader($ts . 'job status sql setup');
        $job_sta = new job_status('');
        $t->assert_sql_table_create($job_sta);
        $t->assert_sql_index_create($job_sta);

        $t->subheader($ts . 'job type sql setup');
        $job_typ = new job_type('');
        $t->assert_sql_table_create($job_typ);
        $t->assert_sql_index_create($job_typ);

        $t->subheader($ts . 'db_cache status sql setup');
        $dbc_sta = new db_cache_status('');
        $t->assert_sql_table_create($dbc_sta);
        $t->assert_sql_index_create($dbc_sta);

        $t->subheader($ts . 'db_cache type sql setup');
        $dbc_typ = new db_cache_type('');
        $t->assert_sql_table_create($dbc_typ);
        $t->assert_sql_index_create($dbc_typ);

        $t->subheader($ts . 'user profile sql setup');
        $usr_prf = new user_profile('');
        $t->assert_sql_table_create($usr_prf);
        $t->assert_sql_index_create($usr_prf);

        $t->subheader($ts . 'user type sql setup');
        $usr_typ = new user_type('');
        $t->assert_sql_table_create($usr_typ);
        $t->assert_sql_index_create($usr_typ);

        $t->subheader($ts . 'user status sql setup');
        $usr_sta = new user_status('');
        $t->assert_sql_table_create($usr_sta);
        $t->assert_sql_index_create($usr_sta);

        $t->subheader($ts . 'user identification sql setup');
        $usr_idt = new user_official_type('');
        $t->assert_sql_table_create($usr_idt);
        $t->assert_sql_index_create($usr_idt);

        $t->subheader($ts . 'protection type sql setup');
        $prt_typ = new protection_type('');
        $t->assert_sql_table_create($prt_typ);
        $t->assert_sql_index_create($prt_typ);

        $t->subheader($ts . 'share type sql setup');
        $shr_typ = new share_type('');
        $t->assert_sql_table_create($shr_typ);
        $t->assert_sql_index_create($shr_typ);

        $t->subheader($ts . 'phrase type sql setup');
        $phr_typ = new phrase_type('');
        $t->assert_sql_table_create($phr_typ);
        $t->assert_sql_index_create($phr_typ);

        $t->subheader($ts . 'source type sql setup');
        $src_typ = new source_type('');
        $t->assert_sql_table_create($src_typ);
        $t->assert_sql_index_create($src_typ);

        $t->subheader($ts . 'reference type sql setup');
        $ref_typ = new ref_type('');
        $t->assert_sql_table_create($ref_typ);
        $t->assert_sql_index_create($ref_typ);

        $t->subheader($ts . 'formula type sql setup');
        $frm_typ = new formula_type('');
        $t->assert_sql_table_create($frm_typ);
        $t->assert_sql_index_create($frm_typ);

        $t->subheader($ts . 'view type sql setup');
        $msk_typ = new view_type('');
        $t->assert_sql_table_create($msk_typ);
        $t->assert_sql_index_create($msk_typ);

        $t->subheader($ts . 'view style sql setup');
        $style = new view_style('');
        $t->assert_sql_table_create($style);
        $t->assert_sql_index_create($style);

        $t->subheader($ts . 'view term link type sql setup');
        $lnk_typ_ui = new view_link_type('');
        $t->assert_sql_table_create($lnk_typ_ui);
        $t->assert_sql_index_create($lnk_typ_ui);

        $t->subheader($ts . 'view relation type sql setup');
        $lnk_typ_ui = new view_relation_type('');
        $t->assert_sql_table_create($lnk_typ_ui);
        $t->assert_sql_index_create($lnk_typ_ui);

        $t->subheader($ts . 'component link type sql setup');
        $lnk_typ_ui = new component_link_type('');
        $t->assert_sql_table_create($lnk_typ_ui);
        $t->assert_sql_index_create($lnk_typ_ui);

        $t->subheader($ts . 'sql write insert of base change log types without log e.g. for system setup');
        $typ = $t_typ->change_action();
        $t->assert_sql_insert($sc, $typ);
        $typ = $t_typ->change_table();
        $t->assert_sql_insert($sc, $typ);
        $typ = $t_typ->change_field();
        $t->assert_sql_insert($sc, $typ);
        $typ = $t_typ->user_profile();
        $t->assert_sql_insert($sc, $typ);

        // TODO Prio 1 add language
        // TODO Prio 1 add  position_types, system_time_types
        // TODO Prio 3 revert [sql_type::LOG] to [sql_type::NO_LOG]

        $t->subheader($ts . 'sql write insert with log e.g. for system setup');
        $typ = $t_typ->sys_log_level();
        $t->assert_sql_insert($sc, $typ, [sql_type::LOG]);
        $typ = $t_typ->sys_log_status();
        $t->assert_sql_insert($sc, $typ, [sql_type::LOG]);
        $typ = $t_typ->sys_log_function();
        $t->assert_sql_insert($sc, $typ, [sql_type::LOG]);
        $typ = $t_typ->job_status();
        $t->assert_sql_insert($sc, $typ, [sql_type::LOG]);
        $typ = $t_typ->job_type();
        $t->assert_sql_insert($sc, $typ, [sql_type::LOG]);
        $typ = $t_typ->db_cache_status();
        $t->assert_sql_insert($sc, $typ, [sql_type::LOG]);
        $typ = $t_typ->db_cache_type();
        $t->assert_sql_insert($sc, $typ, [sql_type::LOG]);
        $typ = $t_typ->user_type();
        $t->assert_sql_insert($sc, $typ, [sql_type::LOG]);
        $typ = $t_typ->user_profile();
        $t->assert_sql_insert($sc, $typ, [sql_type::LOG]);
        $typ = $t_typ->user_official_type();
        $t->assert_sql_insert($sc, $typ, [sql_type::LOG]);
        $typ = $t_typ->protection_type();
        $t->assert_sql_insert($sc, $typ, [sql_type::LOG]);
        $typ = $t_typ->share_type();
        $t->assert_sql_insert($sc, $typ, [sql_type::LOG]);
        $typ = $t_typ->phrase_type();
        $t->assert_sql_insert($sc, $typ, [sql_type::LOG]);
        $typ = $t_typ->source_type();
        $t->assert_sql_insert($sc, $typ, [sql_type::LOG]);
        $typ = $t_typ->ref_type();
        $t->assert_sql_insert($sc, $typ, [sql_type::LOG]);
        $typ = $t_typ->formula_type();
        $t->assert_sql_insert($sc, $typ, [sql_type::LOG]);
        $typ = $t_typ->formula_link_type();
        $t->assert_sql_insert($sc, $typ, [sql_type::LOG]);
        $typ = $t_typ->element_type();
        $t->assert_sql_insert($sc, $typ, [sql_type::LOG]);
        $typ = $t_typ->view_type();
        $t->assert_sql_insert($sc, $typ, [sql_type::LOG]);
        $typ = $t_typ->view_style();
        $t->assert_sql_insert($sc, $typ, [sql_type::LOG]);
        $typ = $t_typ->view_link_type();
        $t->assert_sql_insert($sc, $typ, [sql_type::LOG]);
        $typ = $t_typ->view_relation_type();
        $t->assert_sql_insert($sc, $typ, [sql_type::LOG]);
        $typ = $t_typ->component_type();
        $t->assert_sql_insert($sc, $typ, [sql_type::LOG]);
        $typ = $t_typ->component_link_type();
        $t->assert_sql_insert($sc, $typ, [sql_type::LOG]);
        $typ = $t_typ->position_type();
        $t->assert_sql_insert($sc, $typ, [sql_type::LOG]);
        $typ = $t_typ->system_time_type();
        $t->assert_sql_insert($sc, $typ, [sql_type::LOG]);
        $typ = $t_typ->language();
        $t->assert_sql_insert($sc, $typ, [sql_type::LOG]);
        $typ = $t_typ->language_form();
        $t->assert_sql_insert($sc, $typ, [sql_type::LOG]);

        $t->subheader($ts . 'sql write update for admin use only');
        $typ = $t_typ->phrase_type();
        $typ_db = $typ->clone_all();
        $typ_db->description = 'changed description';
        $t->assert_sql_update($sc, $typ, $typ_db, [sql_type::LOG]);

        $t->subheader($ts . 'sql delete update for admin use only');
        $t->assert_sql_delete($sc, $typ, [sql_type::LOG]);

        // the type base classes are reached through the sys log status, which has no own debug id
        $t->subheader($ts . 'debug id');

        // type_object: the debug id shows the name of the type
        $test_name = 'type with name';
        $typ = $t_typ->sys_log_status();
        $dsp = $typ->dsp_id();
        $t->assert_text_contains($test_name, $dsp, sys_log_statuum::OPEN_NAME);

        // negative: a reset type shows no name
        $test_name = 'type without name';
        $typ = $t_typ->sys_log_status();
        $typ->reset();
        $dsp = $typ->dsp_id();
        $t->assert_text_not_contains($test_name, $dsp, sys_log_statuum::OPEN_NAME);

        // type_list: the debug id shows the names of the types in the list
        $test_name = 'type list with a type';
        $typ_lst = $t_typ->sys_log_status_list();
        $dsp = $typ_lst->dsp_id();
        $t->assert_text_contains($test_name, $dsp, sys_log_statuum::OPEN_NAME);

        // negative: an empty type list shows no type name
        $test_name = 'type list without type';
        $typ_lst = $t_typ->sys_log_status_list();
        $typ_lst->reset();
        $dsp = $typ_lst->dsp_id();
        $t->assert_text_not_contains($test_name, $dsp, sys_log_statuum::OPEN_NAME);
    }

}