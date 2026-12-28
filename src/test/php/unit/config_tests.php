<?php

/*

    test/unit/config_tests.php - unit testing of the system configuration
    --------------------------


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
use Zukunft\ZukunftCom\test\php\const\paths as test_paths;

include_once paths::MODEL_CONST . 'def.php';
include_once paths::MODEL_CONST . 'files.php';
include_once paths::MODEL_HELPER . 'config_numbers.php';
include_once paths::MODEL_HELPER . 'config_tree.php';
include_once paths::DB . 'sql.php';
include_once paths::DB . 'sql_creator.php';
include_once paths::DB . 'sql_type.php';
include_once paths::DB . 'sql_type_list.php';
include_once paths::SERVICE . 'config.php';
include_once paths::SHARED_CONST . 'words.php';
include_once paths::SHARED_ENUM . 'language_codes.php';
include_once paths::SHARED . 'json_fields.php';
include_once paths::SHARED_TYPES . 'api_types.php';
include_once paths::SHARED_TYPES . 'api_type_list.php';
include_once paths::SHARED_TYPES . 'db_cache_types.php';
include_once test_paths::CREATE . 'test_config_trees.php';
include_once test_paths::CREATE . 'test_values.php';
include_once test_paths::CREATE . 'test_words.php';
include_once test_paths::UTILS . 'test_cleanup.php';

use Zukunft\ZukunftCom\main\php\cfg\const\def;
use Zukunft\ZukunftCom\main\php\cfg\const\files;
use Zukunft\ZukunftCom\main\php\cfg\db\sql;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type_list;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\cfg\helper\config_numbers;
use Zukunft\ZukunftCom\main\php\cfg\helper\config_tree;
use Zukunft\ZukunftCom\main\php\service\config;
use Zukunft\ZukunftCom\main\php\shared\const\triples;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\language_codes;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\types\api_types;
use Zukunft\ZukunftCom\main\php\shared\types\api_type_list;
use Zukunft\ZukunftCom\main\php\shared\types\db_cache_types;
use Zukunft\ZukunftCom\test\php\create\test_config_trees;
use Zukunft\ZukunftCom\test\php\create\test_values;
use Zukunft\ZukunftCom\test\php\create\test_words;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;

class config_tests
{

    function run(test_cleanup $t): void
    {

        // init
        $msg = new user_message();
        $sc = new sql_creator();
        $t_val = new test_values($t);
        $t_wrd = new test_words($t);
        $t->name = 'config->';
        $t->resource_path = 'db/system/';

        // start the test section (ts)
        $ts = 'unit config ';
        $t->header($ts);

        $t->subheader($ts . 'sql setup');
        $cfg = new config();
        $t->assert_sql_table_create($cfg);
        $t->assert_sql_index_create($cfg);

        $t->subheader($ts . 'sql write insert');
        $cfg = new config();
        $cfg->code_id = config::VERSION_DB;
        $cfg->value = def::FIRST_VERSION;
        $t->assert_sql_insert($sc, $cfg, [sql_type::LOG]);
        // an unrelated problem that the request message already carries must never cut the body
        // of the generated sql function (a cut body has broken the forced database reset with an
        // empty 'BEGIN RETURN' function); the sql build skips steps only on own build problems
        $test_name = 'a pre-filled request message does not cut the sql function body';
        $msg_nok = new user_message($t->usr1); // a pre-filled message of this negative test block
        $msg_nok->add(msg_id::ID_AND_NAME_MISSING, []);
        $qp = $cfg->sql_insert($sc, $msg_nok, new sql_type_list([sql_type::LOG]));
        $t->assert_text_contains($test_name, $qp->sql, sql::INSERT);
        $cfg_db = clone $cfg;
        $cfg->value = def::PRG_VERSION;
        $cfg->name = config::VERSION_DB_NAME;
        $cfg->description = config::VERSION_DB_COM;
        $t->assert_sql_update($sc, $cfg, $cfg_db, [sql_type::LOG]);


        $t->subheader($ts . 'ip user permission');

        // the pod permission that decides if a user without login can change data in the database
        $test_name = 'an ip user can change data if this pod permits it';
        $t->assert_true($test_name, $t_val->config_ip_user_change(true)->ip_user_can_change());
        $test_name = 'an ip user cannot change data if this pod does not permit it';
        $t->assert_false($test_name, $t_val->config_ip_user_change(false)->ip_user_can_change());
        // a missing permission is as restrictive as the default of config.yaml
        $test_name = 'an ip user cannot change data if the permission is missing';
        $t->assert_false($test_name, $t_val->config_empty()->ip_user_can_change());


        $t->subheader($ts . 'user log switches');

        // the user log can be switched off for all users and for the users without login
        // and a pod without the switch writes the log
        $names = config_numbers::USER_LOG_ALLOWED_NAMES;
        $test_name = 'the user log is written if the pod setting is true';
        $t->assert_true($test_name, $t_val->config_cache_switch($names, true)->user_log_allowed());
        $test_name = 'the user log is not written if the pod setting is false';
        $t->assert_false($test_name, $t_val->config_cache_switch($names, false)->user_log_allowed());
        $test_name = 'a pod without the switch writes the user log';
        $t->assert_true($test_name, $t_val->config_empty()->user_log_allowed());
        $test_name = 'the switch for all users does not change the switch for the ip users';
        $t->assert_true($test_name, $t_val->config_cache_switch($names, false)->ip_user_log_allowed());
        $names = config_numbers::IP_USER_LOG_ALLOWED_NAMES;
        $test_name = 'the user log of an ip user is written if the pod setting is true';
        $t->assert_true($test_name, $t_val->config_cache_switch($names, true)->ip_user_log_allowed());
        $test_name = 'the user log of an ip user is not written if the pod setting is false';
        $t->assert_false($test_name, $t_val->config_cache_switch($names, false)->ip_user_log_allowed());
        $test_name = 'a pod without the switch writes the user log of an ip user';
        $t->assert_true($test_name, $t_val->config_empty()->ip_user_log_allowed());
        // negative: the ip user switch has all phrases of the switch for all users
        $test_name = 'the switch for the ip users does not change the switch for all users';
        $t->assert_true($test_name, $t_val->config_cache_switch($names, false)->user_log_allowed());


        $t->subheader($ts . 'database cache switches');

        // each database cache can be switched off by a pod setting in config.yaml
        // and a pod without the switch uses the cache
        $names = config_numbers::CACHE_ALLOWED_NAMES[db_cache_types::TYPES];
        $test_name = 'the types cache is used if the pod setting is true';
        $t->assert_true($test_name, $t_val->config_cache_switch($names, true)->cache_allowed(db_cache_types::TYPES));
        $test_name = 'the types cache is not used if the pod setting is false';
        $t->assert_false($test_name, $t_val->config_cache_switch($names, false)->cache_allowed(db_cache_types::TYPES));
        $test_name = 'a pod without the switch uses the types cache';
        $t->assert_true($test_name, $t_val->config_empty()->cache_allowed(db_cache_types::TYPES));
        $test_name = 'the system config switch does not change the types cache';
        $names = config_numbers::CACHE_ALLOWED_NAMES[db_cache_types::SYSTEM_CONFIG];
        $t->assert_true($test_name, $t_val->config_cache_switch($names, false)->cache_allowed(db_cache_types::TYPES));
        // negative: the user config switch has all phrases of the system config switch, because "system" is also the key above
        $test_name = 'the user config switch does not change the system config cache';
        $names = config_numbers::CACHE_ALLOWED_NAMES[db_cache_types::USER_CONFIG];
        $t->assert_true($test_name, $t_val->config_cache_switch($names, false)->cache_allowed(db_cache_types::SYSTEM_CONFIG));
        $test_name = 'an unknown cache switch is reported and the cache is not used';
        $t->assert_false($test_name, $t_val->config_empty()->cache_allowed('unexpected_cache_type'));

        $t->subheader($ts . 'cache files');

        // e.g. an import of config.yaml into the database makes the cached config of every user outdated
        $test_name = 'the drop of the cache files removes the config of every user, but not another cache';
        $folder = sys_get_temp_dir() . DIRECTORY_SEPARATOR . uniqid('zukunft_config_cache_') . DIRECTORY_SEPARATOR;
        mkdir($folder, 0700);
        $cfg_file = files::CACHE_CONFIG . files::SEP . $t->usr1->id();
        $cfg_files = [$cfg_file . files::JSON, $cfg_file . files::SEP . words::FRONTEND . files::JSON];
        foreach ([...$cfg_files, files::CACHE_KNOWN_PHRASES] as $file_name) {
            file_put_contents($folder . $file_name, '');
        }
        config_numbers::del_file_cache($msg, $folder);
        $left = array_values(array_diff(scandir($folder), ['.', '..']));
        $t->assert($test_name, $left, [files::CACHE_KNOWN_PHRASES]);
        // negative: a drop without a cached config finds nothing to remove and reports no error
        $test_name = '... and a second drop reports no error';
        config_numbers::del_file_cache($msg, $folder);
        $t->assert_msg($test_name, $msg);
        $msg->reset();
        // negative: a cached config that stays would be read instead of the imported one
        $test_name = 'a cached config that cannot be removed is reported';
        $usr_cfg_file = $cfg_files[0];
        file_put_contents($folder . $usr_cfg_file, '');
        // a read only folder, because the tests never run as root, who could remove the file anyway
        chmod($folder, 0500);
        config_numbers::del_file_cache($msg, $folder);
        $t->assert_msg_false($test_name, $msg, $usr_cfg_file);
        chmod($folder, 0700);
        unlink($folder . $usr_cfg_file);
        unlink($folder . files::CACHE_KNOWN_PHRASES);
        rmdir($folder);

        $t->subheader($ts . 'cached json lookup');

        // the config lookup uses the flat rows of the cached json
        // without building the value and phrase objects on every request
        $names = config_numbers::CACHE_ALLOWED_NAMES[db_cache_types::TYPES];
        $cfg_objects = $t_val->config_cache_switch($names, false);
        $api_json = $cfg_objects->api_json_array(new api_type_list([api_types::PHRASE_NAMES]), $msg);
        $cfg_cached = $t_val->config_empty();
        $test_name = 'the cached config json fills the lookup rows';
        $t->assert_true($test_name, $cfg_cached->set_cache_json($api_json));
        $test_name = 'the lookup from the cached json returns the same value as from the objects';
        $t->assert($test_name, $cfg_cached->get_by($names), $cfg_objects->get_by($names));
        $test_name = 'the cache switch from the cached json matches the object based switch';
        $t->assert($test_name,
            $cfg_cached->cache_allowed(db_cache_types::TYPES),
            $cfg_objects->cache_allowed(db_cache_types::TYPES));
        $test_name = 'a name not in the cached json returns the fallback';
        $t->assert($test_name, $cfg_cached->get_by([words::MILLISECOND], 42), 42);
        $test_name = 'an empty cached json does not fill the lookup rows';
        $t->assert_false($test_name, $t_val->config_empty()->set_cache_json([]));

        // a text config value e.g. the language code is restored from the cached json
        $api_json[] = [
            json_fields::PHRASES => [
                [json_fields::NAME => words::LANGUAGE],
                [json_fields::NAME => words::USER],
                [json_fields::NAME => words::FRONTEND],
            ],
            json_fields::TEXT_VALUE => language_codes::SYS,
        ];
        $cfg_cached = $t_val->config_empty();
        $cfg_cached->set_cache_json($api_json);
        $test_name = 'a text config value is read from the cached json';
        $t->assert($test_name, $cfg_cached->language(), language_codes::SYS);

        // a config without the language value falls back to the system language
        $test_name = 'a config without a language uses the system language';
        $lan_code = $t_val->config_empty()->language();
        $t->assert($test_name, $lan_code, language_codes::SYS);

        // the html page cache (db_cache_pages) has its own pod switch
        $names = config_numbers::CACHE_PAGES_ALLOWED_NAMES;
        $test_name = 'the html pages are cached if the pod setting is true';
        $t->assert_true($test_name, $t_val->config_cache_switch($names, true)->page_cache_allowed());
        $test_name = 'the html pages are not cached if the pod setting is false';
        $t->assert_false($test_name, $t_val->config_cache_switch($names, false)->page_cache_allowed());
        $test_name = 'a pod without the switch caches the html pages';
        $t->assert_true($test_name, $t_val->config_empty()->page_cache_allowed());

        // the values and the formulas of the symbols and of the aliases of a phrase are shown
        // with the phrase's own unless the pod switches it off, each with a switch of its own
        $names = config_numbers::SYMBOL_VALUES_INCLUDE_NAMES;
        $test_name = 'the values of the symbols are included if the pod setting is true';
        $t->assert_true($test_name, $t_val->config_cache_switch($names, true)->symbol_values_included());
        $test_name = 'the values of the symbols are not included if the pod setting is false';
        $t->assert_false($test_name, $t_val->config_cache_switch($names, false)->symbol_values_included());
        $test_name = 'a pod without the switch includes the values of the symbols';
        $t->assert_true($test_name, $t_val->config_empty()->symbol_values_included());
        $names = config_numbers::ALIAS_VALUES_INCLUDE_NAMES;
        $test_name = 'the values of the aliases are included if the pod setting is true';
        $t->assert_true($test_name, $t_val->config_cache_switch($names, true)->alias_values_included());
        $test_name = 'the values of the aliases are not included if the pod setting is false';
        $t->assert_false($test_name, $t_val->config_cache_switch($names, false)->alias_values_included());
        $names = config_numbers::SYMBOL_FORMULAS_INCLUDE_NAMES;
        $test_name = 'the formulas of the symbols are included if the pod setting is true';
        $t->assert_true($test_name, $t_val->config_cache_switch($names, true)->symbol_formulas_included());
        $test_name = 'the formulas of the symbols are not included if the pod setting is false';
        $t->assert_false($test_name, $t_val->config_cache_switch($names, false)->symbol_formulas_included());
        $names = config_numbers::ALIAS_FORMULAS_INCLUDE_NAMES;
        $test_name = 'the formulas of the aliases are included if the pod setting is true';
        $t->assert_true($test_name, $t_val->config_cache_switch($names, true)->alias_formulas_included());
        $test_name = 'the formulas of the aliases are not included if the pod setting is false';
        $t->assert_false($test_name, $t_val->config_cache_switch($names, false)->alias_formulas_included());

        // with both switches off the selection of a phrase is the phrase alone, which needs no
        // database read, so the pod config is replaced for this check and restored afterwards
        global $cfg;
        $cfg_pod = $cfg;
        $cfg = $t_val->config_switches_off([
            config_numbers::SYMBOL_VALUES_INCLUDE_NAMES, config_numbers::ALIAS_VALUES_INCLUDE_NAMES]);
        $test_name = 'with the switches off the value selection is the phrase alone';
        $phr_chf = $t_wrd->word_chf()->phrase();
        $t->assert($test_name, $phr_chf->value_selection($msg)->names(), [words::CHF]);
        $cfg = $cfg_pod;


        $t->subheader($ts . 'of the yaml');

        // the setup imports the system data before the config, so it reads the settings direct from config.yaml
        $cfg_yaml = $t_val->config_empty();
        $yml_arr = new test_config_trees($t)->yaml();
        $test_name = 'a parsed config.yaml fills the lookup rows';
        $t->assert_true($test_name, $cfg_yaml->set_yaml($yml_arr));
        $test_name = '... with a plain setting';
        $names = [test_config_trees::RETRY, test_config_trees::START_DELAY, test_config_trees::SEC];
        $t->assert($test_name, $cfg_yaml->get_by($names), (float)test_config_trees::START_DELAY_VALUE);
        $test_name = '... with a boolean of a sys-conf-value as a number like the import';
        $t->assert($test_name, $cfg_yaml->get_by([test_config_trees::CACHE, test_config_trees::PAGE]), (float)true);
        $test_name = '... with a text of a sys-conf-value';
        $names = [test_config_trees::USER, test_config_trees::LANGUAGE];
        $t->assert($test_name, $cfg_yaml->get_by($names), test_config_trees::LANGUAGE_VALUE);
        // negative: a tooltip only describes its key and an empty text is no setting
        $test_name = '... but a tooltip is no setting';
        $t->assert_null($test_name, $cfg_yaml->get_by_names([words::TOOLTIP_COMMENT]));
        $test_name = '... and neither an empty text';
        $t->assert_null($test_name, $cfg_yaml->get_by_names([test_config_trees::PV, test_config_trees::VIEW_NAME]));
        $test_name = 'the config of the setup has the import settings without a database';
        $cfg_setup = $t_val->config_empty();
        $cfg_setup->load_yaml($msg);
        $max_err = (int)$cfg_setup->get_by([triples::MAX_ERRORS, words::IMPORT]);
        // reading and parsing config.yaml takes longer than a normal unit function
        $t->assert_greater_zero($test_name, $max_err, $t::TIMEOUT_LIMIT_FILE);
        // negative: an empty config.yaml
        $test_name = 'an empty config.yaml does not fill the lookup rows';
        $t->assert_false($test_name, $t_val->config_empty()->set_yaml([]));


        $t->subheader($ts . 'tree');

        // the tree of config.yaml keeps the key order and the tooltips for the frontend
        $test_name = 'the tooltip-comment is the tooltip of its key';
        $t_cft = new test_config_trees($t);
        $cft = new config_tree();
        $nodes = $cft->nodes($t_cft->yaml(), $t_cft->cfg());
        $db_node = $t_cft->node_by_name($nodes, test_config_trees::DATABASE);
        $t->assert($test_name, $db_node[json_fields::DESCRIPTION] ?? '', test_config_trees::DATABASE_TIP);
        $test_name = '... and never a key of its own';
        $t->assert($test_name, $t_cft->node_by_name($nodes, words::TOOLTIP_COMMENT), []);
        $test_name = 'the sys-conf-value is the value of its key';
        $lan_node = $t_cft->node_by_name($nodes, test_config_trees::LANGUAGE);
        $t->assert($test_name, $lan_node[json_fields::TEXT_VALUE] ?? '', test_config_trees::LANGUAGE_VALUE);
        $test_name = '... and never a key of its own';
        $t->assert($test_name, $t_cft->node_by_name($nodes, words::SYS_CONF_VALUE), []);
        // negative: the same value in the database needs no config.yaml value
        $test_name = '... without the config.yaml value if the database has the same value';
        $t->assert($test_name, $lan_node[json_fields::CONFIG_FILE_VALUE] ?? '', '');
        $test_name = 'the only setting of a key is its database value with the setting key as unit';
        $delay_node = $t_cft->node_by_name($nodes, test_config_trees::START_DELAY);
        $t->assert($test_name, $delay_node[json_fields::TEXT_VALUE] ?? '', (string)test_config_trees::START_DELAY_DB);
        $t->assert($test_name, $delay_node[json_fields::CONFIG_UNIT] ?? '', test_config_trees::SEC);
        $test_name = '... with the config.yaml value if the database value differs';
        $t->assert($test_name, $delay_node[json_fields::CONFIG_FILE_VALUE] ?? '', (string)test_config_trees::START_DELAY_VALUE);
        // negative: a value with one more phrase belongs to another setting, so the row limit has no database value
        $test_name = 'a setting without a database value has only the config.yaml value';
        $default_node = $t_cft->node_by_name($nodes, test_config_trees::ROW_LIMIT_SETTING);
        $t->assert($test_name, $default_node[json_fields::TEXT_VALUE] ?? '', '');
        $t->assert($test_name, $default_node[json_fields::CONFIG_FILE_VALUE] ?? '', (string)test_config_trees::ROW_LIMIT_VALUE);
        $test_name = 'the config value of exactly the given phrases ignores a value with more phrases';
        $default_names = array_merge(config_tree::ROOT_KEYS,
            [test_config_trees::SYSTEM, test_config_trees::DATABASE, test_config_trees::ROW_LIMIT, test_config_trees::ROW_LIMIT_SETTING]);
        $default_key = config_numbers::names_key($default_names);
        $exact_lookup = $t_cft->cfg()->exact_lookup();
        $t->assert_key_not_exists($test_name, $default_key, $exact_lookup);
        // negative: a key with two settings is a group without a value or a unit
        $test_name = 'a key with two settings has no value and no unit';
        $retry_node = $t_cft->node_by_name($nodes, test_config_trees::RETRY);
        $t->assert($test_name, ($retry_node[json_fields::TEXT_VALUE] ?? '') . ($retry_node[json_fields::CONFIG_UNIT] ?? ''), '');
        $test_name = 'a key with one setting that is no unit keeps the setting as its own key';
        $limit_node = $t_cft->node_by_name($nodes, test_config_trees::ROW_LIMIT);
        $limit_names = array_column($limit_node[json_fields::CONFIG_CHILDREN] ?? [], json_fields::NAME);
        $t->assert($test_name, $limit_names, [test_config_trees::ROW_LIMIT_SETTING]);
        $test_name = '... but its settings in the order of config.yaml';
        $retry_names = array_column($retry_node[json_fields::CONFIG_CHILDREN] ?? [], json_fields::NAME);
        $t->assert($test_name, $retry_names, [test_config_trees::START_DELAY, test_config_trees::MAX_DELAY]);
        $test_name = 'a boolean setting saved as 1 is shown as true';
        $page_node = $t_cft->node_by_name($nodes, test_config_trees::PAGE);
        $t->assert($test_name, $page_node[json_fields::TEXT_VALUE] ?? '', 'true');
        // negative: a boolean switched off in the database is not shown as 0
        $test_name = 'a boolean setting saved as 0 is shown as false';
        $types_node = $t_cft->node_by_name($nodes, test_config_trees::TYPES);
        $t->assert($test_name, $types_node[json_fields::TEXT_VALUE] ?? '', 'false');
        $test_name = '... with the config.yaml value behind it';
        $t->assert($test_name, $types_node[json_fields::CONFIG_FILE_VALUE] ?? '', 'true');
        $test_name = 'a setting names the id of its database value, which a user overwrite needs';
        $max_node = $t_cft->node_by_name($nodes, test_config_trees::MAX_DELAY);
        $t->assert($test_name, $max_node[json_fields::ID] ?? 0, test_config_trees::MAX_DELAY_ID);
        // negative: without a database value there is nothing to overwrite
        $test_name = '... but a setting without a database value has no id';
        $t->assert_key_not_exists($test_name, json_fields::ID, $default_node);
        // e.g. the empty view name of a pinned view, which the import does not save
        $test_name = 'a text setting without a database value names the phrase ids of its yaml path for the first save';
        $view_node = $t_cft->node_by_name($nodes, test_config_trees::VIEW_NAME);
        $view_names = array_merge(config_tree::ROOT_KEYS,
            [test_config_trees::SYSTEM, test_config_trees::STARTUP, test_config_trees::PV, test_config_trees::VIEW_NAME]);
        $t->assert($test_name, $view_node[json_fields::CONFIG_PHRASE_IDS] ?? [], array_map([$t_cft, 'phrase_id'], $view_names));
        $test_name = '... as a text setting';
        $t->assert($test_name, $view_node[json_fields::CONFIG_IS_TEXT] ?? false, true);
        // negative: a text with a database value is changed by the id of the value
        $test_name = '... but a text setting with a database value has no phrase ids';
        $url_node = $t_cft->node_by_name($nodes, test_config_trees::URL);
        $t->assert_key_not_exists($test_name, json_fields::CONFIG_PHRASE_IDS, $url_node);
        // negative: a number without a database value is still not added by the settings page
        $test_name = '... and neither a number setting';
        $t->assert_key_not_exists($test_name, json_fields::CONFIG_PHRASE_IDS, $default_node);
        $test_name = '... and a number is no text setting';
        $t->assert_key_not_exists($test_name, json_fields::CONFIG_IS_TEXT, $default_node);
        // the settings page finds the font setting by the code id of its word and not by its name
        $test_name = 'a setting names the code id of its word e.g. of the font';
        $font_node = $t_cft->node_by_name($nodes, test_config_trees::FONT);
        $t->assert($test_name, $font_node[json_fields::CODE_ID] ?? '', words::FONT_CODE_ID);
        $test_name = '... and of a triple e.g. of the colour mode';
        $mode_node = $t_cft->node_by_name($nodes, test_config_trees::COLOUR_MODE);
        $t->assert($test_name, $mode_node[json_fields::CODE_ID] ?? '', triples::COLOUR_MODE_CODE_ID);
        // negative: a word without code id names none
        $test_name = '... but a word without code id names none';
        $t->assert_key_not_exists($test_name, json_fields::CODE_ID, $default_node);
        // negative: a config.yaml without a key has no node, even if the database has values
        $test_name = 'an empty config.yaml has no node';
        $empty_nodes = $cft->nodes([], $t_cft->cfg());
        $t->assert($test_name, $empty_nodes, []);
        // the loaded value objects of a fresh database load, which has no lookup rows of the cached json
        $names = config_numbers::CACHE_PAGES_ALLOWED_NAMES;
        $obj_lookup = $t_val->config_cache_switch($names, true)->exact_lookup();
        $test_name = 'the config value of exactly the given phrases is also found in the loaded value objects';
        $t->assert($test_name, ($obj_lookup[config_numbers::names_key($names)] ?? null)?->number(), (float)true);
        $test_name = '... in any order of the names';
        $t->assert($test_name, config_numbers::names_key(array_reverse($names)), config_numbers::names_key($names));
        // negative: a value with more phrases belongs to a setting below the given one
        $test_name = '... but not by a part of its phrases';
        $part_names = array_slice($names, 1);
        $part_key = config_numbers::names_key($part_names);
        $t->assert_key_not_exists($test_name, $part_key, $obj_lookup);
        // a numeric name is an int key of the cached lookup rows, but the same phrase as its text
        $test_name = 'a numeric name is the same phrase as its text';
        $t->assert($test_name, config_numbers::names_key([2000]), config_numbers::names_key(['2000']));

    }

}