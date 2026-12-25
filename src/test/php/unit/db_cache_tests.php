<?php

/*

    test/unit/db_cache_tests.php - unit testing of the database cache
    ----------------------------
  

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
use Zukunft\ZukunftCom\main\php\web\const\paths as html_paths;

include_once paths::API_OBJECT . 'ui_config.php';
include_once paths::DB . 'sql_db.php';
include_once paths::MODEL_HELPER . 'db_cache_db.php';
include_once paths::MODEL_PHRASE . 'phrase_list.php';
include_once paths::MODEL_RESULT . 'result_list.php';
include_once paths::MODEL_USER . 'user_db.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::MODEL_VALUE . 'value_list.php';
include_once paths::SHARED_TYPES . 'db_cache_statuum.php';
include_once html_paths::HTML . 'html_base.php';
include_once html_paths::PHRASE . 'phrase_list.php';
include_once html_paths::REF . 'source.php';
include_once html_paths::RESULT . 'result_list.php';
include_once html_paths::VALUE . 'value_list.php';
include_once html_paths::VIEW . 'view.php';
include_once html_paths::WEB . 'frontend.php';
include_once html_paths::WORD . 'word.php';
include_once paths::SHARED . 'api.php';
include_once paths::SHARED . 'url_var.php';
include_once paths::SHARED_TYPES . 'db_cache_types.php';
include_once paths::SHARED_CONST . 'triples.php';
include_once paths::SHARED_CONST . 'views.php';
include_once paths::SHARED_ENUM . 'foaf_direction.php';
include_once paths::SHARED_ENUM . 'languages.php';

use Zukunft\ZukunftCom\main\php\api\ui_config;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_cache;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_cache_db;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_cache_page;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\cfg\result\result_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user_db;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\value\value_list;
use Zukunft\ZukunftCom\main\php\cfg\word\triple;
use Zukunft\ZukunftCom\main\php\shared\api;
use Zukunft\ZukunftCom\main\php\shared\const\triples;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\enum\foaf_direction;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\shared\types\api_types;
use Zukunft\ZukunftCom\main\php\shared\types\db_cache_statuum;
use Zukunft\ZukunftCom\main\php\shared\types\db_cache_types;
use Zukunft\ZukunftCom\main\php\web\frontend;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase_list as phrase_list_ui;
use Zukunft\ZukunftCom\main\php\web\ref\source as source_ui;
use Zukunft\ZukunftCom\main\php\web\result\result_list as result_list_ui;
use Zukunft\ZukunftCom\main\php\web\value\value as value_ui;
use Zukunft\ZukunftCom\main\php\web\value\value_list as value_list_ui;
use Zukunft\ZukunftCom\main\php\web\view\view as view_ui;
use Zukunft\ZukunftCom\main\php\web\word\word as word_ui;
use Zukunft\ZukunftCom\test\php\create\test_db_caches;
use Zukunft\ZukunftCom\test\php\create\test_users;
use Zukunft\ZukunftCom\test\php\create\test_values;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;
use DateTime;
use DateTimeInterface;

class db_cache_tests
{

    // the phrase ids of an api request and its cache key without the id of the requesting user
    const string TV_PHRASE_IDS = '-134,-186';
    const string TV_API_KEY = 'resultList?phrase_ids=-134%2C-186&u=';
    const string TV_API_KEY_VALUE = 'valueList?phrase_ids=-134%2C-186&u=';
    // a parameter value that tries to name another user in the cache key
    const string TV_PHRASE_IDS_WITH_USER = '1&u=2';
    const string TV_API_KEY_WITH_USER = 'resultList?phrase_ids=1%26u%3D2&u=';
    // the related phrases of a system phrase selected by its name e.g. by the frontend for the sort order
    const string TV_LEVELS = '2';
    const string TV_API_KEY_PHRASE = 'phraseList?k=sort+order+%28system%29&pd=both&px=2&u=';
    // the problem of a failed request that the cache header names as the reason
    const string TV_NOT_SAVED_REASON = 'the phrase of the request is unknown';
    // a types api message and the time when its types have started to be read
    const string TV_TYPES_JSON = '{"pod":"zukunft.com","body":{"cache_test":[1]}}';
    const string TV_TYPES_SNAP_TIME = '2023-01-03T20:59:59+01:00';

    function run(test_cleanup $t): void
    {

        // init
        $sc = new sql_creator();
        $t_db_cache = new test_db_caches($t);
        $msg = new user_message($t->usr1);
        $t->name = 'db_cache->';
        $t->resource_path = 'db/db_cache/';

        $ts = 'unit db_cache ';
        $t->header($ts);

        $t->subheader($ts . 'sql setup');
        $cac = new db_cache($t->usr1);
        $t->assert_sql_table_create($cac);
        $t->assert_sql_index_create($cac);
        $t->assert_sql_foreign_key_create($cac);

        // the cached html pages table has no foreign keys,
        // so only the table and index creation are checked
        $t->subheader($ts . 'pages sql setup');
        $cac_page = new db_cache_page();
        $t->assert_sql_table_create($cac_page);
        $t->assert_sql_index_create($cac_page);


        $t->subheader($ts . 'sql read');

        // sql to load one batch db_cache
        $cac = new db_cache($t->usr1);
        $t->assert_sql_by_id($sc, $cac);

        // sql to load one cached html page by id
        $cac_page = new db_cache_page();
        $t->assert_sql_by_id($sc, $cac_page);

        // sql to load one cached html page by the url
        $sc->reset(sql_db::POSTGRES);
        $qp = $cac_page->load_sql_by_url($sc, test_db_caches::PAGE_URL);
        $t->assert_qp($qp, $sc->db_type);
        $sc->reset(sql_db::MYSQL);
        $qp = $cac_page->load_sql_by_url($sc, test_db_caches::PAGE_URL);
        $t->assert_qp($qp, $sc->db_type);

        // ... and by the cache user of the database, which only postgres has
        $sc->reset(sql_db::POSTGRES);
        $qp = $cac_page->load_sql_by_url($sc, test_db_caches::PAGE_URL, db_cache_page::EXT_PUBLIC);
        $t->assert_qp($qp, $sc->db_type);

        // sql to load the cache of one type e.g. the system types that are the same for all users
        $cac = new db_cache($t->usr1);
        $sc->reset(sql_db::POSTGRES);
        $qp = $cac->load_sql_by_type_id($sc, db_cache_types::SYSTEM_CONFIG_ID);
        $t->assert_qp($qp, $sc->db_type);
        $sc->reset(sql_db::MYSQL);
        $qp = $cac->load_sql_by_type_id($sc, db_cache_types::SYSTEM_CONFIG_ID);
        $t->assert_qp($qp, $sc->db_type);

        // sql to load the cache of one type and user e.g. the config values that each user can overwrite
        $sc->reset(sql_db::POSTGRES);
        $qp = $cac->load_sql_by_type_id($sc, db_cache_types::SYSTEM_CONFIG_ID, $t->usr1->id());
        $t->assert_qp($qp, $sc->db_type);
        $sc->reset(sql_db::MYSQL);
        $qp = $cac->load_sql_by_type_id($sc, db_cache_types::SYSTEM_CONFIG_ID, $t->usr1->id());
        $t->assert_qp($qp, $sc->db_type);

        // sql to remove the cache entries of one user e.g. before the user is deleted
        $sc->reset(sql_db::POSTGRES);
        $qp = $cac->del_sql_by_user($sc, $t->usr1->id());
        $t->assert_qp($qp, $sc->db_type);
        $sc->reset(sql_db::MYSQL);
        $qp = $cac->del_sql_by_user($sc, $t->usr1->id());
        $t->assert_qp($qp, $sc->db_type);

        // sql to remove the cached config of all users e.g. after an admin has changed a default setting
        $sc->reset(sql_db::POSTGRES);
        $qp = $cac->del_sql_by_type_ids($sc, [db_cache_types::SYSTEM_CONFIG_ID]);
        $t->assert_qp($qp, $sc->db_type);
        $sc->reset(sql_db::MYSQL);
        $qp = $cac->del_sql_by_type_ids($sc, [db_cache_types::SYSTEM_CONFIG_ID]);
        $t->assert_qp($qp, $sc->db_type);

        // sql to remove all cache entries e.g. if an admin clears the cache on the settings page
        $sc->reset(sql_db::POSTGRES);
        $qp = $cac->del_sql_all($sc);
        $t->assert_qp($qp, $sc->db_type);
        $sc->reset(sql_db::MYSQL);
        $qp = $cac->del_sql_all($sc);
        $t->assert_qp($qp, $sc->db_type);

        // sql to load a list of open batch db_caches
        $t_usr = new test_users($t);
        $sys_usr = $t_usr->system_user();

        $t->subheader($ts . 'sql write');
        $cac = $t_db_cache->db_cache();
        // for db_cache a log is not needed because the table rows are never expected to be deleted
        $t->assert_sql_insert($sc, $cac);
        $cac = $t_db_cache->db_cache_filled();
        $db_cache_db = $cac->clone_reset();
        $t->assert_sql_update($sc, $cac, $db_cache_db);
        $t->assert_sql_delete($sc, $cac);
        $test_name = 'the user of a cache row is saved by the id and not by the name';
        $cac_usr = clone $cac;
        $cac_usr->usr = $t->usr1;
        $sc->reset(sql_db::POSTGRES);
        $qp = $cac_usr->sql_update($sc, $cac, $msg);
        $t->assert($test_name, json_encode($qp->par), json_encode([$cac->id(), $t->usr1->id(), $cac->id()]));
        $test_name = '... but a cache row that is used for all users has no user';
        $cac_usr->usr = null;
        $sc->reset(sql_db::POSTGRES);
        $qp = $cac_usr->sql_update($sc, $cac, $msg);
        $t->assert($test_name, json_encode($qp->par), json_encode([$cac->id(), null, $cac->id()]));

        $t->subheader($ts . 'pages sql write');
        $cac_page = $t_db_cache->db_cache_page();
        // like db_cache the cached html pages are never logged and never expected to be deleted
        $t->assert_sql_insert($sc, $cac_page);
        $cac_page = $t_db_cache->db_cache_page_filled();
        $cac_page_db = $cac_page->clone_reset();
        $t->assert_sql_update($sc, $cac_page, $cac_page_db);
        $t->assert_sql_delete($sc, $cac_page);

        $t->subheader($ts . 'api');

        $t_db_cache = new test_db_caches($t);
        $cac = $t_db_cache->db_cache();
        $t->assert_api($cac);

        $cac_page = $t_db_cache->db_cache_page();
        $t->assert_api($cac_page);

        $t->subheader($ts . 'api json array');

        // the status of a refreshed cache entry
        $test_name = 'status of a filled cache';
        $cac = $t_db_cache->db_cache_filled();
        $vars = $cac->api_json_array([], $msg);
        $t->assert($test_name, $vars[json_fields::STATUS] ?? 0, db_cache_statuum::CLEAN_ID);
        $msg->reset();

        // negative: a new cache entry always has a status, so only a reset clears it
        $test_name = 'no status of a reset cache';
        $cac = $t_db_cache->db_cache();
        $cac->reset();
        $vars = $cac->api_json_array([], $msg);
        $t->assert_null($test_name, $vars[json_fields::STATUS]);
        $msg->reset();

        // the time of the last cache refresh
        $test_name = 'last update of a filled cache';
        $cac = $t_db_cache->db_cache_filled();
        $upd = new DateTime(sys_log_tests::TV_TIME)->format(DateTimeInterface::ATOM);
        $vars = $cac->api_json_array([], $msg);
        $t->assert($test_name, $vars[json_fields::LAST_UPDATE] ?? '', $upd);
        $msg->reset();

        // negative: a never refreshed cache entry has no last update
        $test_name = 'no last update of a new cache';
        $cac = $t_db_cache->db_cache();
        $vars = $cac->api_json_array([], $msg);
        $t->assert_null($test_name, $vars[json_fields::LAST_UPDATE]);
        $msg->reset();

        // the time when the cached html page has last been rendered
        $test_name = 'last update of a filled page';
        $cac_page = $t_db_cache->db_cache_page_filled();
        $upd = new DateTime(sys_log_tests::TV_TIME)->format(DateTimeInterface::ATOM);
        $vars = $cac_page->api_json_array([], $msg);
        $t->assert($test_name, $vars[json_fields::LAST_UPDATE] ?? '', $upd);
        $msg->reset();

        // negative: a never rendered page has no last update
        $test_name = 'no last update of a new page';
        $cac_page = $t_db_cache->db_cache_page();
        $vars = $cac_page->api_json_array([], $msg);
        $t->assert_null($test_name, $vars[json_fields::LAST_UPDATE]);
        $msg->reset();


        $t->subheader($ts . 'update fields');

        // the data of a loaded cache row is a json array (row_mapper decodes it) and the data to
        // write is the api message text, so both are compared and written as text
        $cac = $t_db_cache->db_cache_up_to_date();
        $cac->data = '{"body":{"lists":[4]}}';
        $cac_db = $t_db_cache->db_cache_up_to_date();
        $cac_db->data = ['body' => ['lists' => [1]]];
        $msg = new user_message($t->usr1);
        $fvt_lst = $cac->db_fields_changed($cac_db, $msg);
        $test_name = 'the new api message replaces the cached json array';
        $t->assert($test_name, $fvt_lst->get(db_cache_db::FLD_DATA, $msg)?->value, $cac->data);
        $test_name = 'the cached json array is the compare value of the update';
        $t->assert($test_name, $fvt_lst->get(db_cache_db::FLD_DATA, $msg)?->old, json_encode($cac_db->data));

        $cac_db->data = json_decode($cac->data, true);
        $msg = new user_message($t->usr1);
        $fvt_lst = $cac->db_fields_changed($cac_db, $msg);
        $test_name = 'an unchanged api message is not written again';
        $t->assert_null($test_name, $fvt_lst->get(db_cache_db::FLD_DATA, $msg, true)?->name);

        $this->page_user_tests($t);

        $t->subheader($ts . 'age');

        // only a cache entry with data and a last update within the max cache age can be used
        $cac = $t_db_cache->db_cache_up_to_date();
        $test_name = 'a just filled cache entry is used';
        $t->assert_false($test_name, $cac->is_outdated());

        $cac = $t_db_cache->db_cache_filled();
        $test_name = 'a cache entry older than the max cache age is refilled';
        $t->assert_true($test_name, $cac->is_outdated());

        $cac = $t_db_cache->db_cache_up_to_date();
        $cac->data = null;
        $test_name = 'a cache entry without data is refilled';
        $t->assert_true($test_name, $cac->is_outdated());

        $cac = $t_db_cache->db_cache_up_to_date();
        $cac->last_update = null;
        $test_name = 'a cache entry without update time is refilled';
        $t->assert_true($test_name, $cac->is_outdated());

        $test_name = 'a just cached api message is used';
        $cac_page = $t_db_cache->db_cache_page_up_to_date();
        $t->assert_false($test_name, $cac_page->is_outdated());

        $test_name = 'an api message older than the max cache age is created again';
        $cac_page = $t_db_cache->db_cache_page_filled();
        $t->assert_true($test_name, $cac_page->is_outdated());

        $test_name = 'a cache row without content is created again';
        $cac_page = $t_db_cache->db_cache_page_up_to_date();
        $cac_page->html_page = null;
        $t->assert_true($test_name, $cac_page->is_outdated());


        $t->subheader($ts . 'api key');

        // the user is the end of the key like of a personal page, so del_by_user drops it
        $test_name = 'the api key names the api, every parameter and the user';
        $par = [api::JSON_LIST_PHRASE_IDS => self::TV_PHRASE_IDS];
        $cac_key = db_cache_page::api_key(result_list::class, $par, $t->usr1->id(), languages::DEFAULT_ID);
        $t->assert($test_name, $cac_key, self::TV_API_KEY . $t->usr1->id());

        $test_name = 'the api key of another user differs';
        $cac_key_usr2 = db_cache_page::api_key(result_list::class, $par, $t->usr2->id(), languages::DEFAULT_ID);
        $t->assert_not($test_name, $cac_key_usr2, $cac_key);

        $test_name = 'the api key of the value list names the value list api';
        $cac_key_val = db_cache_page::api_key(value_list::class, $par, $t->usr1->id(), languages::DEFAULT_ID);
        $t->assert($test_name, $cac_key_val, self::TV_API_KEY_VALUE . $t->usr1->id());

        $test_name = 'a parameter cannot name another user, because the values are url encoded';
        $par = [api::JSON_LIST_PHRASE_IDS => self::TV_PHRASE_IDS_WITH_USER];
        $cac_key = db_cache_page::api_key(result_list::class, $par, $t->usr1->id(), languages::DEFAULT_ID);
        $t->assert($test_name, $cac_key, self::TV_API_KEY_WITH_USER . $t->usr1->id());

        // the phrase list api has many selection parameters of which a request uses only a few
        $test_name = 'the api key of the phrase list names only the used parameters';
        $par = [
            url_var::ID_LST => '',
            url_var::PHRASE => '',
            url_var::NAME => triples::SYSTEM_SORT_ORDER,
            url_var::CODE_ID => '',
            url_var::DIRECTION => foaf_direction::BOTH->value,
            url_var::LEVELS => self::TV_LEVELS,
            url_var::PATTERN => '',
            url_var::VERB => ''
        ];
        $cac_key = db_cache_page::api_key(phrase_list::class, $par, $t->usr1->id(), languages::DEFAULT_ID);
        $t->assert($test_name, $cac_key, self::TV_API_KEY_PHRASE . $t->usr1->id());

        // e.g. the start view selects the related phrases of a system phrase by its code id in every language
        $test_name = '... but a code id is a used parameter that changes the key';
        $par_code_id = $par;
        $par_code_id[url_var::CODE_ID] = triples::SYSTEM_SORT_ORDER_CODE_ID;
        $cac_key_code_id = db_cache_page::api_key(phrase_list::class, $par_code_id, $t->usr1->id(), languages::DEFAULT_ID);
        $t->assert_not($test_name, $cac_key_code_id, $cac_key);

        $test_name = '... and a zero is a used parameter that changes the key';
        $par[url_var::VERB] = '0';
        $cac_key_zero = db_cache_page::api_key(phrase_list::class, $par, $t->usr1->id(), languages::DEFAULT_ID);
        $t->assert_not($test_name, $cac_key_zero, $cac_key);

        // the answer of a failed request is not cached, and the cache header names the message as the reason
        $test_name = 'the answer of a failed request is not saved and the reason names the message';
        $err_msg = new user_message();
        $err_msg->add_message_text(self::TV_NOT_SAVED_REASON);
        $cac_page = new db_cache_page();
        $cac_page->save_json($cac_key, '{}', new DateTime(), $err_msg);
        $t->assert($test_name, $cac_page->not_saved, db_cache_page::NOT_SAVED_MSG . self::TV_NOT_SAVED_REASON);
        // negative: before any save there is no reason
        $test_name = '... but a new cache object names no reason';
        $new_reason = new db_cache_page()->not_saved;
        $t->assert($test_name, $new_reason, '');


        $t->subheader($ts . 'drop by api object type');

        // a delete selects the cached rows that start with the pattern, like sql_par_type::LIKE_R
        $starts_like = fn(string $pattern, string $key): bool
            => preg_match('/^' . str_replace('%', '.*', preg_quote($pattern, '/')) . '/', $key) === 1;
        $par = [api::JSON_LIST_PHRASE_IDS => self::TV_PHRASE_IDS];
        $res_key = db_cache_page::api_key(result_list::class, $par, $t->usr1->id(), languages::DEFAULT_ID);
        $test_name = 'the cached result list of a user is dropped with the result lists of that user';
        $t->assert_true($test_name, $starts_like(db_cache_page::api_key_pattern(result_list::class, $t->usr1->id()), $res_key));
        $test_name = '... and with the result lists of all users';
        $t->assert_true($test_name, $starts_like(db_cache_page::api_key_pattern(result_list::class), $res_key));
        // negative: an outdated value list keeps the cached result lists
        $test_name = '... but not with the value lists';
        $t->assert_false($test_name, $starts_like(db_cache_page::api_key_pattern(value_list::class), $res_key));
        $test_name = '... and not with the html pages';
        $t->assert_false($test_name, $starts_like(db_cache_page::html_key_pattern(), $res_key));
        $html_key = url_var::MASK . url_var::EQ . views::START_ID . url_var::ADD_ID . self::TV_LEVELS
            . url_var::ADD . url_var::USER . url_var::EQ . $t->usr1->id();
        $test_name = 'a cached html page of a user is dropped with the html pages of that user';
        $t->assert_true($test_name, $starts_like(db_cache_page::html_key_pattern($t->usr1->id()), $html_key));

        // a write outdates the cached api answers that can show the changed object
        $test_name = 'a renamed word outdates the cached phrase, value and result lists';
        $t->assert($test_name, frontend::api_lists_outdated_by(word_ui::class),
            [phrase_list_ui::class, value_list_ui::class, result_list_ui::class]);
        $test_name = 'a changed source outdates only the cached value lists';
        $t->assert($test_name, frontend::api_lists_outdated_by(source_ui::class), [value_list_ui::class]);
        // negative: the cached lists name no view, so a changed view keeps them
        $test_name = 'a changed view keeps all cached api answers';
        $t->assert($test_name, frontend::api_lists_outdated_by(view_ui::class), []);

        // the cached config holds the values of the system configuration with their phrase names
        $t_val = new test_values($t);
        $test_name = 'a renamed word can outdate the cached config';
        $t->assert_true($test_name, frontend::config_outdated_by(new word_ui()));
        $test_name = 'a value of the system configuration outdates the cached config';
        $cfg_trp = new triple($t->usr1);
        $cfg_trp->set(triples::SYSTEM_CONFIG_ID, triples::SYSTEM_CONFIG);
        $cfg_val = $t_val->value_for_phrases([$cfg_trp->phrase()]);
        $t->assert_true($test_name, frontend::config_outdated_by(new value_ui($cfg_val->api_json([api_types::INCL_PHRASES]))));
        $test_name = 'a value with unknown phrases outdates the cached config';
        $t->assert_true($test_name, frontend::config_outdated_by(new value_ui()));
        // negative: other objects are not part of the cached config, so that their write keeps it
        $test_name = 'a value of another phrase keeps the cached config';
        $t->assert_false($test_name, frontend::config_outdated_by($t_val->value_list_assumptions_ui()->lst()[0]));
        $test_name = 'a changed view keeps the cached config';
        $t->assert_false($test_name, frontend::config_outdated_by(new view_ui()));
        $test_name = 'a changed source keeps the cached config';
        $t->assert_false($test_name, frontend::config_outdated_by(new source_ui()));


        $t->subheader($ts . 'types message');

        // on a cache miss the types api message just sent is cached and not created a second time
        $ui_cfg = new ui_config();
        $snap_time = new DateTime(self::TV_TYPES_SNAP_TIME);
        $cac = $ui_cfg->cache_entry(self::TV_TYPES_JSON, $snap_time);
        $test_name = 'the cached types message is the api message just sent';
        $t->assert($test_name, $cac->data, self::TV_TYPES_JSON);
        $test_name = '... in the types cache row';
        $t->assert($test_name, $cac->type_id, db_cache_types::TYPES_ID);
        $test_name = '... aged from the start of the read';
        $t->assert($test_name, $cac->last_update->format(DateTimeInterface::ATOM), $snap_time->format(DateTimeInterface::ATOM));
        // negative: every user reads the row, so it is written as the system user and not as the requesting user
        $test_name = 'the types cache row is not owned by the requesting user';
        $t->assert_not($test_name, $cac->usr->id(), $t->usr1->id());


        $t->subheader($ts . 'session token swap');

        // a cached page must not carry the rendering session's anti-csrf token to another session:
        // on save the token is replaced by a placeholder, on read the reading user's token is filled
        // in - covering both the crud form hidden field and the logout / error_update link href
        $token = 'aaaa1111';
        $page =
            '<a href="view.php?m=' . views::LOGOUT_ID . '&token=' . $token . '">logout</a>'
            . '<input name="token" value="' . $token . '">';
        $stored = db_cache_page::strip_session_token($page, $token);
        $test_name = 'the session token is removed from the stored page';
        $t->assert_false($test_name, str_contains($stored, $token));
        $test_name = 'the stored page keeps the token placeholder for both the link and the form';
        $t->assert($test_name, substr_count($stored, db_cache_page::SESSION_TOKEN_PLACEHOLDER), 2);

        $other = 'bbbb2222';
        $served = db_cache_page::restore_session_token($stored, $other);
        $test_name = 'the reading session token is filled in on read';
        $t->assert($test_name, $served,
            '<a href="view.php?m=' . views::LOGOUT_ID . '&token=' . $other . '">logout</a>'
            . '<input name="token" value="' . $other . '">');
        $test_name = 'the rendering session token is not served to another session';
        $t->assert_false($test_name, str_contains($served, $token));

        // an empty session token must not corrupt the page (str_replace of '' would be destructive)
        $test_name = 'an empty token leaves the page unchanged on save';
        $t->assert($test_name, db_cache_page::strip_session_token($page, ''), $page);

        // negative: only the token of the rendering session is replaced
        $test_name = 'the token of another session leaves the page unchanged on save';
        $stored_other = db_cache_page::strip_session_token($page, $other);
        $t->assert($test_name, $stored_other, $page);


        $t->subheader($ts . 'user message swap');

        // a user message belongs to one request and must never be cached with the page:
        // on save the notification before the placeholder is removed and on read
        // the message of the current request is added at the placeholder
        $html = new html_base();
        $msg_html = $html->dsp_notification('please log in');
        $clean_page = '<main>content</main>' . api::USER_MSG_PLACEHOLDER . '<footer></footer>';
        $page_with_msg = '<main>content</main>' . $msg_html . api::USER_MSG_PLACEHOLDER . '<footer></footer>';
        $test_name = 'the user message is removed from the page on save';
        $t->assert($test_name, db_cache_page::strip_user_msg($page_with_msg), $clean_page);
        $test_name = '... also the green confirmation of a done action';
        $success_html = $html->dsp_notification('the setting has been updated', true);
        $page_with_success = '<main>content</main>' . $success_html . api::USER_MSG_PLACEHOLDER . '<footer></footer>';
        $t->assert($test_name, db_cache_page::strip_user_msg($page_with_success), $clean_page);
        $test_name = 'a page without a message is not changed on save';
        $t->assert($test_name, db_cache_page::strip_user_msg($clean_page), $clean_page);
        // an alert that is part of the page content is not the user message of the request
        $content_alert_page = '<main><div class="' . html_base::CLASS_NOTIFICATION . '">content alert</div></main>'
            . api::USER_MSG_PLACEHOLDER . '<footer></footer>';
        $test_name = 'an alert of the page content is not removed on save';
        $t->assert($test_name, db_cache_page::strip_user_msg($content_alert_page), $content_alert_page);
        // ... also if the request has a message: only the message before the placeholder is removed and
        // never the page content between a content alert and the message (e.g. the rest of a word page)
        $content_alert_main = '<main><div class="' . html_base::CLASS_NOTIFICATION . '">content alert</div>'
            . '<div>more content</div></main>';
        $content_alert_with_msg = $content_alert_main . $msg_html . api::USER_MSG_PLACEHOLDER . '<footer></footer>';
        $test_name = 'the page content between a content alert and the message is kept on save';
        $t->assert($test_name, db_cache_page::strip_user_msg($content_alert_with_msg),
            $content_alert_main . api::USER_MSG_PLACEHOLDER . '<footer></footer>');

        $test_name = 'the message of the current request is added to a page loaded from cache';
        $t->assert($test_name, db_cache_page::add_user_msg($clean_page, $msg_html), $page_with_msg);
        $test_name = 'the placeholder is kept, so a message can be added to the same page again';
        $t->assert_text_contains($test_name,
            db_cache_page::add_user_msg($clean_page, $msg_html), api::USER_MSG_PLACEHOLDER);
        $test_name = 'without a message the page from the cache is not changed';
        $t->assert($test_name, db_cache_page::add_user_msg($clean_page, ''), $clean_page);
        $test_name = 'a save after adding a message restores the clean page';
        $t->assert($test_name,
            db_cache_page::strip_user_msg(db_cache_page::add_user_msg($clean_page, $msg_html)), $clean_page);


        $t->subheader($ts . 'debug id');

        // db_cache: the debug id shows the database id
        $test_name = 'cache with id';
        $cac = $t_db_cache->db_cache();
        $dsp = $cac->dsp_id();
        $id_txt = '=' . test_db_caches::ID;
        $t->assert_text_contains($test_name, $dsp, $id_txt);

        // negative: a reset cache entry does not show the test id
        $test_name = 'cache without id';
        $cac = $t_db_cache->db_cache();
        $cac->reset();
        $dsp = $cac->dsp_id();
        $id_txt = '=' . test_db_caches::ID;
        $t->assert_text_not_contains($test_name, $dsp, $id_txt);

        // db_cache_page: the debug id shows the url of the cached page
        $test_name = 'page with url';
        $cac_page = $t_db_cache->db_cache_page();
        $dsp = $cac_page->dsp_id();
        $t->assert_text_contains($test_name, $dsp, test_db_caches::PAGE_URL);

        // negative: a page without url shows no url
        $test_name = 'page without url';
        $cac_page = $t_db_cache->db_cache_page();
        $cac_page->reset();
        $dsp = $cac_page->dsp_id();
        $t->assert_text_not_contains($test_name, $dsp, test_db_caches::PAGE_URL);

    }

    /**
     * the cache user of the database reads only the pages without login, so each other page must not look like one
     *
     * @param test_cleanup $t the test harness used for the assertion
     */
    private function page_user_tests(test_cleanup $t): void
    {
        $t->subheader('unit db_cache user of a page');
        $msg = new user_message($t->usr1);
        $t_db_cache = new test_db_caches($t);
        $cac_page = new db_cache_page();

        $test_name = 'a page without login is public';
        $t->assert($test_name, $cac_page->page_user(db_cache_page::NO_LOGIN, false), db_cache_page::NO_LOGIN);
        // negative: a visitor with own changes must not get the page of the others
        $test_name = '... but not if a visitor without login can have own changes';
        $t->assert_null($test_name, $cac_page->page_user(db_cache_page::NO_LOGIN, true));
        $test_name = 'the page of a user keeps its user';
        $t->assert($test_name, $cac_page->page_user($t->usr1->id(), false), $t->usr1->id());
        $test_name = 'the page of an unknown user is not public';
        $t->assert_null($test_name, $cac_page->page_user(null, false));

        $test_name = 'the zero of a page without login is written to the database';
        $fvt_lst = $t_db_cache->db_cache_page_filled()->db_fields_changed($t_db_cache->db_cache_page(), $msg);
        $t->assert($test_name, $fvt_lst->get(user_db::FLD_ID, $msg)?->value, db_cache_page::NO_LOGIN);
        $test_name = '... but nothing for a page of an unknown user';
        $fvt_lst = $t_db_cache->db_cache_page()->db_fields_changed($cac_page, $msg);
        $t->assert_null($test_name, $fvt_lst->get(user_db::FLD_ID, $msg, true)?->name);

        $test_name = 'the zero is read from the database as a number';
        $cac_page->row_mapper([db_cache_page::FLD_ID => '1', user_db::FLD_ID => '0'], $msg);
        $t->assert($test_name, $cac_page->usr_id, db_cache_page::NO_LOGIN);
        $test_name = '... and an unknown user is not read as zero';
        $cac_page->row_mapper([db_cache_page::FLD_ID => '1', user_db::FLD_ID => null], $msg);
        $t->assert_null($test_name, $cac_page->usr_id);
        $t->assert_msg('the user of a page causes no problem', $msg);
    }

}
