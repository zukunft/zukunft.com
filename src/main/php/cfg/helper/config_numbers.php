<?php

/*

    model/helper/config_numbers.php - additional behavior for the system and user config graph value tree
    -----------------------------

    $cfg is the suggested var name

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

    Copyright (c) 1995-2023 zukunft.com AG, Zurich
    Heang Lor <heang@zukunft.com>

    http://zukunft.com

*/

namespace Zukunft\ZukunftCom\main\php\cfg\helper;

use DateTime;
use Zukunft\ZukunftCom\main\php\cfg\const\paths;

include_once paths::MODEL_CONST . 'def.php';
include_once paths::MODEL_CONST . 'files.php';
include_once paths::MODEL_HELPER . 'config_tree.php';
include_once paths::MODEL_HELPER . 'db_cache.php';
include_once paths::MODEL_HELPER . 'db_cache_type.php';
include_once paths::MODEL_PHRASE . 'phrase.php';
include_once paths::MODEL_USER . 'user.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::MODEL_VALUE . 'value.php';
include_once paths::MODEL_VALUE . 'value_base.php';
include_once paths::MODEL_VALUE . 'value_list.php';
include_once paths::MODEL_VALUE . 'value_text.php';
include_once paths::SHARED . 'api.php';
include_once paths::SHARED . 'json_fields.php';
include_once paths::SHARED_CONST . 'triples.php';
include_once paths::SHARED_CONST . 'words.php';
include_once paths::SHARED_ENUM . 'language_codes.php';
include_once paths::SHARED_ENUM . 'messages.php';
include_once paths::SHARED_TYPES . 'api_types.php';
include_once paths::SHARED_TYPES . 'api_type_list.php';
include_once paths::SHARED_TYPES . 'db_cache_statuum.php';
include_once paths::SHARED_TYPES . 'db_cache_types.php';
include_once paths::SHARED_TYPES . 'system_time_type.php';

use Zukunft\ZukunftCom\main\php\cfg\const\def;
use Zukunft\ZukunftCom\main\php\cfg\const\files;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\cfg\value\value_base;
use Zukunft\ZukunftCom\main\php\cfg\value\value_list;
use Zukunft\ZukunftCom\main\php\cfg\value\value_text;
use Zukunft\ZukunftCom\main\php\shared\api;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\const\triples;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\language_codes;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\types\api_types;
use Zukunft\ZukunftCom\main\php\shared\types\api_type_list;
use Zukunft\ZukunftCom\main\php\shared\types\db_cache_statuum;
use Zukunft\ZukunftCom\main\php\shared\types\db_cache_types;
use Zukunft\ZukunftCom\main\php\shared\types\system_time_type;


class config_numbers extends value_list
{

    /*
     * object vars
     */

    // fast lookup rows from the cached config json to read config values without
    // building all value and phrase objects on every request (see set_cache_json);
    // each row contains the flipped phrase names, the raw value, the text flag and the value id
    private array $lookup_rows = [];
    private ?array $exact_lookup_cache = null;
    // the cached config json to build the complete value objects only on demand
    private ?array $cache_json = null;
    // when the held config values have started to be read, the age of an answer built from them
    public ?DateTime $snap_time = null;

    // the db cache types used to cache the config values, one cache entry per type and user
    const array CACHE_TYPES = [
        db_cache_types::SYSTEM_CONFIG,
        db_cache_types::FRONTEND_CONFIG,
        db_cache_types::USER_CONFIG,
    ];

    // the keys of config.yaml above the database cache switches
    const array CACHE_PATH = [...triples::CONFIG_SYSTEM_PATH, words::DATABASE, words::CACHE];

    // the complete phrase set of the pod switch for each database cache (db_cache_types code id => phrase names),
    // because e.g. the system config switch has all phrases of the user config switch, as "system" is also the key above
    const array CACHE_ALLOWED_NAMES = [
        db_cache_types::SYSTEM_CONFIG => [...config_numbers::CACHE_PATH, words::CONFIG, words::SYSTEM, words::ALLOWED],
        db_cache_types::TYPES => [...config_numbers::CACHE_PATH, words::TYPE, words::ALLOWED],
        db_cache_types::USER_CONFIG => [...config_numbers::CACHE_PATH, words::CONFIG, words::USER, words::ALLOWED],
        db_cache_types::FRONTEND_CONFIG => [...config_numbers::CACHE_PATH, words::CONFIG, words::FRONTEND, words::ALLOWED],
        db_cache_types::USER_FRONTEND_CONFIG => [...config_numbers::CACHE_PATH, words::CONFIG, triples::USER_FRONTEND, words::ALLOWED],
        db_cache_types::PAGE_CACHE => [...config_numbers::CACHE_PATH, words::PAGE, words::DATA, words::ALLOWED],
        db_cache_types::UI_CACHE => [...config_numbers::CACHE_PATH, words::PRELOAD, words::ALLOWED],
    ];

    // the complete phrase set of the pod switch for the html page cache (db_cache_pages table)
    const array CACHE_PAGES_ALLOWED_NAMES = [...config_numbers::CACHE_PATH, words::PAGE, words::HTML, words::ALLOWED];

    // the complete phrase sets of the pod switches to show the values and the formulas of the
    // symbols and of the aliases of a phrase with the phrase's own
    // (config.yaml select > value|formula > symbol|alias > include)
    const array SELECT_PATH = [...triples::CONFIG_ROOT, words::SELECT];
    const array SYMBOL_VALUES_INCLUDE_NAMES = [...config_numbers::SELECT_PATH, words::VALUE, words::SYMBOL, words::INCLUDE];
    const array ALIAS_VALUES_INCLUDE_NAMES = [...config_numbers::SELECT_PATH, words::VALUE, words::ALIAS, words::INCLUDE];
    const array SYMBOL_FORMULAS_INCLUDE_NAMES = [...config_numbers::SELECT_PATH, words::FORMULA, words::SYMBOL, words::INCLUDE];
    const array ALIAS_FORMULAS_INCLUDE_NAMES = [...config_numbers::SELECT_PATH, words::FORMULA, words::ALIAS, words::INCLUDE];

    // the complete phrase set of the pod permission for the changes of a user without login
    // (config.yaml system > pod > permissions > database change > ip user > allowed)
    const array IP_USER_CHANGE_NAMES = [
        ...triples::CONFIG_SYSTEM_PATH,
        words::POD,
        words::PERMISSIONS,
        triples::DATABASE_CHANGE,
        triples::IP_USER,
        words::ALLOWED,
    ];

    // the complete phrase sets of the pod switches to write the sessions of the users to the user log
    // (config.yaml system > pod > limits > user > log > allowed and > ip user > allowed)
    const array USER_LOG_PATH = [...triples::CONFIG_SYSTEM_PATH, words::POD, words::LIMITS, words::USER, words::LOG];
    const array USER_LOG_ALLOWED_NAMES = [...config_numbers::USER_LOG_PATH, words::ALLOWED];
    const array IP_USER_LOG_ALLOWED_NAMES = [...config_numbers::USER_LOG_PATH, triples::IP_USER, words::ALLOWED];

    // the complete phrase set of the hour of the daily status report (config.yaml pod > email > report > daily > hour)
    const array REPORT_HOUR_NAMES = [
        ...triples::CONFIG_SYSTEM_PATH,
        words::POD,
        words::EMAIL,
        words::REPORT,
        words::DAILY,
        words::HOUR,
    ];

    // list of word that should be hidden be default for normal selections
    // TODO Prio 2 check on pod start that these words exists and are of hidden type
    const array HIDDEN_KEYWORDS = [
        words::THIS_SYSTEM,
    ];

    // list of triples that should be hidden be default for normal selections
    // TODO Prio 2 check on pod start that these triples exists and are of hidden type
    const array HIDDEN_KEY_TRIPLES = [
        [words::SYSTEM, words::CONFIGURATION],
    ];

    // list of words that should be admin protected because they are user for the system configuration
    // TODO Prio 2 check on pod start that these words exists and are admin protected
    const array ADMIN_KEYWORDS = [
        words::ALLOWED,
        words::AUTOMATIC,
        words::AVERAGE,
        words::BACKEND,
        words::BLOCK,
        words::CACHE,
        words::CALCULATION,
        words::COLUMNS,
        words::CONFIG,
        words::CONFIGURATION,
        words::CHANGE,
        words::CREATE,
        words::DATA,
        words::DATABASE,
        words::DAILY,
        words::DEFAULT,
        words::DELAY,
        words::DELETE,
        words::ENTRY,
        words::EXPECTED,
        words::FILE,
        words::FORMULA,
        words::FREEZE,
        words::FRONTEND,
        words::FUTURE,
        words::HTML,
        words::INITIAL,
        words::IMPORT,
        words::INSERT,
        words::IP,
        words::JOB,
        words::MAX,
        words::MILLISECOND,
        words::MIN,
        words::MIN,
        words::NAME,
        words::PERCENT,
        words::PAGE,
        words::PHRASE,
        words::POD,
        words::PRELOAD,
        words::PRESELECT,
        words::READ,
        words::RETRY,
        words::SEC,
        words::SELECT,
        words::SIZE,
        words::SOURCE,
        words::START,
        words::SYS_CONF_VALUE,
        words::SYSTEM,
        words::TABLE,
        words::TIME,
        words::TRIPLE,
        words::TYPE,
        words::UPDATE,
        words::URL,
        words::USER,
        words::VALUE,
        words::VERSION,
        words::VIEW,
        words::YEAR,
    ];

    // list of triples that should be admin protected because they are user for the system configuration
    // TODO Prio 2 check on pod start that these triples exists and are admin protected
    const array ADMIN_KEY_TRIPLES = [
        [words::DATABASE, words::CHANGE],
        [words::START, words::DELAY],
        [words::MAX, words::DELAY],
        [words::SYS_CONF_VALUE, words::TABLE],
        [words::TABLE, words::NAME],
        [words::MAX, words::PHRASE],
        [words::MAX, words::CHANGE],
        [words::IP, words::USER],
        [words::BLOCK, words::SIZE],
        [words::AVERAGE, words::DELAY],
        [words::INITIAL, words::ENTRY],
        [words::MIN, words::PERCENT],
        [words::AUTOMATIC, words::CREATE],
        [words::MIN, words::COLUMNS],
        [words::MAX, words::COLUMNS],
        [words::FUTURE, words::PERCENT],
        [words::VALUE, words::TABLE],
        [words::EXPECTED, words::TIME],
        [words::FILE, words::READ],
        [words::USER, words::FRONTEND],
    ];

    // list of internal tooltips (and the related word) where the default text for new users should not be changed
    // TODO Prio 2 check on pod start that these comments are still normal
    const array INTERNAL_COMMENTS = [
        [words::TOOLTIP_COMMENT_COM, words::TOOLTIP_COMMENT],
        [words::SYS_CONF_VALUE_COM, words::SYS_CONF_VALUE],
        [words::SYS_CONF_SOURCE_COM, words::SYS_CONF_SOURCE],
        [words::SYS_CONF_USER_COM, words::SYS_CONF_USER],
        [words::TIME_COM, words::TIME],
        [words::YEAR_COM, words::YEAR],
        [words::CALCULATION_COM, words::CALCULATION],
        [words::MIN_COM, words::MIN],
        [words::MAX_COM, words::MAX],
        [words::AVERAGE_COM, words::AVERAGE],
        [words::DEFAULT_COM, words::DEFAULT],
        [words::DATABASE_COM, words::DATABASE],
        [words::LISTS_COM, words::LISTS],
        [words::MOST_COM, words::MOST],
        [words::RELEVANT_COM, words::RELEVANT],
    ];


    /*
     * set and get
     */

    /**
     * get a frontend config value selected by the phrase names
     *
     * @param array $names with the phrase names to select the config value
     * @param int|float|string|null $fallback if not null the fallback value that should be used
     *                                        if the configuration value is not found
     * @return int|float|string|null with the user-specific config value
     */
    function get_by(array $names, int|float|string|null $fallback = null): int|float|string|null
    {
        $val = $this->get_by_names($names);
        $num = $val?->number();
        if ($num == 0 or $num == null) {
            if ($fallback != null) {
                $num = $fallback;
                log_warning('use fallback configuration value for '
                    . implode(', ', $names) . ': ' . $fallback);
            }
        }
        return $num;
    }

    /**
     * get the first config value that is assigned to all given phrase names
     * from the fast lookup rows of the cached config json if available (see set_cache_json)
     * or from the loaded value objects e.g. after a fresh database load
     *
     * @param array $names the phrase names to select the config value
     * @return value_base|null the matching config value or null if no value matches
     */
    function get_by_names(array $names): ?value_base
    {
        $result = null;
        if ($this->lookup_rows == []) {
            $result = parent::get_by_names($names);
        } else {
            foreach ($this->lookup_rows as $lookup_row) {
                if ($result == null) {
                    $match = true;
                    foreach ($names as $name) {
                        if (!array_key_exists($name, $lookup_row[0])) {
                            $match = false;
                        }
                    }
                    if ($match) {
                        $result = $this->lookup_value($lookup_row[1], $lookup_row[2], $lookup_row[3]);
                    }
                }
            }
        }
        return $result;
    }

    /**
     * the config values by their complete phrase set, e.g. for the config tree that finds the value
     * of each setting by the keys of its yaml path; unlike get_by_names a value with more phrases
     * e.g. of a setting below the given one never matches, and the list is built once for all settings
     *
     * @return array the first config value of each phrase set with the names_key as the key
     */
    function exact_lookup(): array
    {
        if ($this->lookup_rows == []) {
            $result = [];
            foreach ($this->lst() as $val) {
                $result[self::names_key($val->grp()->phrase_list()->names())] ??= $val;
            }
        } elseif ($this->exact_lookup_cache === null) {
            $cache = [];
            foreach ($this->lookup_rows as [$row_names, $raw_value, $is_text, $id]) {
                $cache[self::names_key(array_keys($row_names))] ??= $this->lookup_value($raw_value, $is_text, $id);
            }
            $this->exact_lookup_cache = $cache;
            $result = $cache;
        } else {
            $result = $this->exact_lookup_cache;
        }
        return $result;
    }

    /**
     * the phrase ids of the config values by name, e.g. for the config tree that offers to add a
     * text setting without a database value; built once from the values, so no phrase is loaded
     *
     * @return array the phrase id by phrase name, negative for a triple
     */
    function phrase_ids(): array
    {
        $result = [];
        if ($this->cache_json === null) {
            foreach ($this->lst() as $val) {
                foreach ($val->grp()->phrase_list()->lst() as $phr) {
                    $result[$phr->name()] = $phr->id();
                }
            }
        } else {
            foreach ($this->cache_json as $api_row) {
                foreach ($api_row[json_fields::PHRASES] ?? [] as $phr_row) {
                    $result[$phr_row[json_fields::NAME] ?? ''] = $this->phrase_id_of_row($phr_row);
                }
            }
        }
        unset($result['']);
        return $result;
    }

    /**
     * the code ids of the words of the config values by name, e.g. for the config tree that offers
     * the font selection for the setting whose word has the font code id; built once from the values
     *
     * @return array the code id by phrase name of the words that have a code id
     */
    function phrase_code_ids(): array
    {
        $result = [];
        if ($this->cache_json === null) {
            foreach ($this->lst() as $val) {
                foreach ($val->grp()->phrase_list()->lst() as $phr) {
                    $result[$phr->name()] = $phr->code_id() ?? '';
                }
            }
        } else {
            foreach ($this->cache_json as $api_row) {
                foreach ($api_row[json_fields::PHRASES] ?? [] as $phr_row) {
                    $result[$phr_row[json_fields::NAME] ?? ''] = $phr_row[json_fields::CODE_ID] ?? '';
                }
            }
        }
        return array_filter($result);
    }

    /**
     * @param array $phr_row a phrase of a cached config value e.g. {"id":754,"name":"pinned views","class":"triple"}
     * @return int the phrase id, which is negative for a triple
     */
    private function phrase_id_of_row(array $phr_row): int
    {
        $id = (int)($phr_row[json_fields::ID] ?? 0);
        if (($phr_row[json_fields::OBJECT_CLASS] ?? '') == json_fields::CLASS_TRIPLE) {
            $id = -$id;
        }
        return $id;
    }

    /**
     * @param array $names the phrase names of a config value in any order
     * @return string the key of the complete phrase set, the same for each order and never cut
     */
    static function names_key(array $names): string
    {
        // as text, because array_keys returns a numeric name such as "2000" as an int
        $name_set = array_values(array_unique(array_map('strval', $names)));
        sort($name_set, SORT_STRING);
        // serialize never fails, unlike json_encode on a name that is no valid utf-8
        return serialize($name_set);
    }

    /**
     * use the cached config json for the value lookups of this request (see get_by_names),
     * which is much faster than building all value and phrase objects upfront;
     * the complete objects are only built on demand (see fill_from_cache_json)
     *
     * @param array $api_json the cached config json as created by cache_array
     * @return bool true if at least one config lookup row has been found
     */
    function set_cache_json(array $api_json): bool
    {
        $this->cache_json = $api_json;
        $this->lookup_rows = [];
        $this->exact_lookup_cache = null;
        foreach ($api_json as $api_row) {
            $names = [];
            foreach ($api_row[json_fields::PHRASES] ?? [] as $phr_row) {
                if (array_key_exists(json_fields::NAME, $phr_row)) {
                    $names[$phr_row[json_fields::NAME]] = true;
                }
            }
            $is_text = array_key_exists(json_fields::TEXT_VALUE, $api_row);
            $raw_value = $api_row[json_fields::NUMBER] ?? $api_row[json_fields::TEXT_VALUE] ?? null;
            // kept, so that e.g. the config tree can name the value that a user overwrites
            $id = $api_row[json_fields::ID] ?? 0;
            if ($names != [] and $raw_value !== null) {
                $this->lookup_rows[] = [$names, $raw_value, $is_text, $id];
            }
        }
        return $this->lookup_rows != [];
    }

    /**
     * use the settings of config.yaml for the value lookups without a database read, e.g. for the setup,
     * which imports the system data before the config itself
     *
     * @param user_message $msg to report that config.yaml cannot be read
     * @return bool true if at least one config lookup row has been found
     */
    function load_yaml(user_message $msg): bool
    {
        $result = false;
        $yml_arr = yaml_parse_file(files::SYSTEM_CONFIG);
        if (is_array($yml_arr)) {
            $result = $this->set_yaml($yml_arr);
        } else {
            $msg->add_id(msg_id::CONFIG_NOT_LOADED);
        }
        return $result;
    }

    /**
     * @param array $yml_arr the parsed config.yaml
     * @return bool true if at least one config lookup row has been found
     */
    function set_yaml(array $yml_arr): bool
    {
        $this->cache_json = null;
        $this->lookup_rows = $this->yaml_rows($yml_arr, []);
        $this->exact_lookup_cache = null;
        return $this->lookup_rows != [];
    }

    /**
     * the settings below one key of config.yaml with the same names and values as the import of the yaml
     * (see import::get_data_object_yaml_loop), but without the phrases, which need the types of the database
     *
     * @param array $yml_arr the parsed yaml below one key
     * @param array $names the yaml keys above the given part as the keys of the array
     * @return array the lookup rows of the settings (see lookup_rows), without a value id
     */
    private function yaml_rows(array $yml_arr, array $names): array
    {
        $result = [];
        foreach ($yml_arr as $key => $entry) {
            $is_value = ($key === words::SYS_CONF_VALUE);
            // the other meta keys only describe their parent key
            if ($is_value or !in_array($key, config_tree::META_KEYS, true)) {
                $row_names = $is_value ? $names : $names + [$key => true];
                if (is_array($entry)) {
                    $result = array_merge($result, $this->yaml_rows($entry, $row_names));
                } elseif (is_string($entry) and $entry !== '') {
                    $result[] = [$row_names, $entry, true, 0];
                } elseif (is_scalar($entry) and !is_string($entry)) {
                    $result[] = [$row_names, (float)$entry, false, 0];
                }
            }
        }
        return $result;
    }

    /**
     * @param float|string $raw_value the config value from the cached json
     * @param bool $is_text true if the cached json contains a text value
     * @param int|string $id the id of the value from the cached json, 0 if the json has none
     * @return value_base a config value object with just the value and its id set for the get_by callers
     */
    private function lookup_value(float|string $raw_value, bool $is_text, int|string $id): value_base
    {
        if ($is_text) {
            $val = new value_text($this->get_user());
            $val->set_value($raw_value);
        } else {
            $val = new value($this->get_user(), (float)$raw_value);
        }
        $val->set_id($id);
        return $val;
    }


    /*
     * load
     */

    /**
     * load the system configuration from the database to this object
     *
     * the load uses an own message, because the cache write and the return value must judge only
     * this load: import_file validates the config inside "if (!$msg->is_ok() or $validate)", so on
     * that path the message of the caller is already not ok and the cache must still be written
     *
     * @param user_message $msg to report why the configuration could not be loaded
     * @param db_cache_type|type_object|null $typ the configaration type that should be loaded
     * @param user|null $usr for whom the configuration should be loaded
     * @param phrase|null $phr to select either the user or frontend configuration values
     * @return bool true if the configuration has been loaded
     */
    function load_cfg(
        user_message                   $msg,
        db_cache_type|type_object|null $typ = null,
        user|null                      $usr = null,
        ?phrase                        $phr = null
    ): bool
    {
        global $sys;

        // the config values are user specific, so a user is always needed
        if ($usr == null) {
            $usr = $this->get_user();
        }
        // TODO Prio 2 review fallback type
        if ($typ == null) {
            $typ = $sys->typ_lst->cac_typ->get_by_code_id(db_cache_types::SYSTEM_CONFIG);
        }
        if ($typ == null) {
            log_warning('use fallback system type');
            $typ = new db_cache_type();
            $typ->id = db_cache_types::SYSTEM_CONFIG_ID;
            $typ->code_id = db_cache_types::SYSTEM_CONFIG;
            $typ->name = db_cache_types::SYSTEM_CONFIG_NAME;
        }
        $load_msg = new user_message($usr); // judges only this load, see above; merged into $msg below
        // each section is ended, so that the rest of the request is counted in the section around the load
        $sys->times->switch(system_time_type::LOAD_CONFIG_CACHE);
        $cached = $this->read_cache($typ, $usr, $load_msg, $phr);
        $sys->times->switch();
        if (!$cached) {
            $sys->times->switch(system_time_type::LOAD_SYS_CONFIG);
            $phr_sys_cfg = new phrase($usr);
            $phr_sys_cfg->load_by_name(triples::SYSTEM_CONFIG, $load_msg);
            // the snap time is taken before the read, so that a change during the read is never cached as included
            $snap_time = new DateTime();
            $this->snap_time = $snap_time;
            // TODO Prio 3 speed: loading the phrases upfront with $phr_lst = $root_phr->all_children(); may be faster
            // before the config is imported, e.g. during the initial setup, the config phrase does not exist,
            // which is reported below as an empty config
            if ($phr_sys_cfg->id() != 0) {
                $this->load_by_phr($phr_sys_cfg, $load_msg);
            }
            // all config values are sent to the frontend, also the values of the other config parts
            // and their phrases, because the additional context is expected to be useful
            // and the complete config is expected to stay small
            // (see docs/llm/architecture.md if the config gets too big)
            if (!$this->is_empty()) {
                log_debug($this->count() . ' config values loaded');
                $this->load_phrases($load_msg);
            } else {
                log_warning('no config values loaded');
                $load_msg->add_id(msg_id::CONFIG_EMPTY);
            }
            $sys->times->switch();
            if ($load_msg->is_ok()) {
                $sys->times->switch(system_time_type::WRITE_CONFIG_CACHE);
                $this->write_cache($typ, $usr, $snap_time, $load_msg, $phr);
                $sys->times->switch();
            }
        }
        $msg->merge($load_msg);
        return $load_msg->is_ok();
    }

    /**
     * remove the cached config files of every user, because is_file_cache_valid can see a newer config.yaml,
     * but not an import of config.yaml into the database after the cache has been written
     *
     * @param user_message $msg to report a cache file that cannot be removed
     * @param string $folder the folder of the cache files, which only a unit test changes
     * @return bool true if no cached config file is left
     */
    static function del_file_cache(user_message $msg, string $folder = paths::CACHE): bool
    {
        $result = true;
        $files = glob($folder . files::CACHE_CONFIG . files::SEP . '*' . files::JSON) ?: [];
        foreach ($files as $file_name) {
            // a file is removed by the right to write its folder
            if (!is_writable(dirname($file_name)) or !unlink($file_name)) {
                $msg->add(msg_id::FILE_REMOVE_FAILED, [msg_id::VAR_FILE_NAME => $file_name]);
                $result = false;
            }
        }
        return $result;
    }

    /**
     * read the config part of the given user from the cache
     *
     * @param db_cache_type|type_object $typ the config cache type e.g. the frontend config
     * @param user $usr for whom the configuration is cached, because each user can overwrite the config values
     * @param user_message $msg to report the problems of the api mapping
     * @param phrase|null $phr to select either the user or frontend configuration values
     * @return bool true if this list has been filled with the cached config values
     */
    private function read_cache(
        db_cache_type|type_object $typ,
        user                      $usr,
        user_message              $msg,
        ?phrase                   $phr = null
    ): bool
    {
        $result = false;
        if ($this->cache_allowed_by_pod($typ->code_id)) {
            if (CACHE_LOCATION == ENV_CACHE_DATABASE) {
                $result = $this->read_db_cache($typ, $usr, $msg);
            } else {
                $result = $this->read_file_cache($usr, $msg, $phr);
            }
        }
        return $result;
    }

    /**
     * read the config part of the given user from the database cache
     *
     * @param db_cache_type|type_object $typ the config cache type e.g. the frontend config
     * @param user $usr for whom the configuration is cached, because each user can overwrite the config values
     * @param user_message $msg to report the problems of the api mapping
     * @return bool true if this list has been filled with the cached config values
     */
    private function read_db_cache(
        db_cache_type|type_object $typ,
        user                      $usr,
        user_message              $msg
    ): bool
    {
        $result = false;
        $cac = $this->cache_entry($typ, $usr, $msg);
        if ($cac != null) {
            if (!$cac->is_outdated()) {
                if (is_array($cac->data)) {
                    $result = $this->set_cache_json($cac->data);
                    $this->snap_time = $cac->last_update;
                }
            }
        }
        return $result;
    }

    /**
     * build the complete config value objects from the cached json
     * needed only if more than the value lookup is used e.g. for the config api message
     *
     * @param user_message $msg to report the problems of the json mapping
     * @return void
     */
    function fill_from_cache_json(user_message $msg): void
    {
        if ($this->cache_json !== null and $this->is_empty()) {
            $this->api_mapper($this->cache_json, $msg);
        }
    }

    /**
     * read the config part of the given user from the file cache
     *
     * @param user $usr for whom the configuration is cached, because each user can overwrite the config values
     * @param user_message $msg to report the problems of the api mapping
     * @param phrase|null $phr to select either the user or frontend configuration values
     * @return bool true if this list has been filled with the cached config values
     */
    private function read_file_cache(
        user         $usr,
        user_message $msg,
        ?phrase      $phr = null
    ): bool
    {
        $result = false;
        if ($this->is_file_cache_valid($usr, $phr)) {
            $json = file_get_contents($this->cache_file($usr, $phr));
            $array = ($json !== false) ? json_decode($json, true) : null;
            if (is_array($array)) {
                $result = $this->set_cache_json($array);
                // the time of the file is the snap time of its data (write_file_cache)
                $this->snap_time = new DateTime('@' . filemtime($this->cache_file($usr, $phr)));
            } else {
                log_err_msg('config json seems to have a problem ' . $json, $msg);
            }
        }
        return $result;
    }

    /**
     * write the config part of the given user to the cache
     *
     * @param db_cache_type|type_object $typ the config cache type e.g. the frontend config
     * @param user $usr for whom the configuration is cached, because each user can overwrite the config values
     * @param DateTime $snap_time the time of the config snap, so never the time of this write
     * @param phrase|null $phr to select either the user or frontend configuration values
     * @return void
     */
    private function write_cache(
        db_cache_type|type_object $typ,
        user                      $usr,
        DateTime                  $snap_time,
        user_message              $msg,
        ?phrase                   $phr = null
    ): void
    {
        if ($this->cache_allowed_by_pod($typ->code_id)) {
            if (CACHE_LOCATION == ENV_CACHE_DATABASE) {
                $this->write_db_cache($typ, $usr, $snap_time, $msg);
            } else {
                $this->write_file_cache($usr, $snap_time, $msg, $phr);
            }
        }
    }

    /**
     * true if the pod settings allow to use the given config cache
     * this config object itself holds the switches once it is loaded;
     * an instance that is still empty (e.g. reading its own cache on startup)
     * asks the already loaded global config and defaults to cache on
     *
     * @param string $type_code_id the code id of the db_cache type e.g. "system_config"
     * @return bool false if this config cache should not be used
     */
    private function cache_allowed_by_pod(string $type_code_id): bool
    {
        global $cfg;

        $conf = $this;
        if ($conf->is_empty() and $cfg != null) {
            $conf = $cfg;
        }
        return $conf->cache_allowed($type_code_id);
    }

    private function write_db_cache(
        db_cache_type|type_object $typ,
        user                      $usr,
        DateTime                  $snap_time,
        user_message              $msg
    ): void
    {
        $cac = $this->cache_entry($typ, $usr, $msg);
        if ($cac != null) {
            // the entry of this type and user is loaded upfront, so that it is updated and not added a second time
            $cac->type_id = $typ->id;
            $cac->data = $this->cache_array($msg);
            // the cache entry belongs to the user of the config values,
            // but the row is written as the system user because filling the cache is a system
            // action that must also work for an ip user who cannot change data
            // (like the html page cache, see frontend::save_html_page)
            $cac->usr = $usr;
            $cac->status_id = db_cache_statuum::CLEAN_ID;
            $cac->last_update = $snap_time;
            $save_msg = new user_message(user::system()); // the system user writes the row, see above
            if (!$cac->save($save_msg)) {
                // a failure is only logged because the user already has the config values
                log_warning('caching the config for ' . $usr->dsp_id()
                    . ' failed because ' . $save_msg->all_message_text());
            }
        }
    }

    /**
     * write the config part of the given user to the file cache
     *
     * @param user $usr for whom the configuration is cached, because each user can overwrite the config values
     * @param DateTime $snap_time the time of the config snap, which becomes the time of the file (read_file_cache)
     * @param user_message $msg to report a cache file that cannot be written
     * @param phrase|null $phr to select either the user or frontend configuration values
     * @return void
     */
    private function write_file_cache(user $usr, DateTime $snap_time, user_message $msg, ?phrase $phr = null): void
    {
        $file_name = $this->cache_file($usr, $phr);
        $array = $this->cache_array($msg);
        $json = json_encode($array);
        if ($json === false or !is_safe_cache_file($file_name) or file_put_contents($file_name, $json) === false) {
            // only a warning like in write_db_cache, because the user already has the config values, but each request
            // loads them again from the database until the web user may write the file
            log_warning_msg('caching the config for ' . $usr->dsp_id()
                . ' failed because ' . $file_name . ' cannot be written', $msg);
        } elseif (!touch($file_name, $snap_time->getTimestamp())) {
            log_warning_msg('the cached config for ' . $usr->dsp_id()
                . ' looks younger than its data, because the time of ' . $file_name . ' cannot be set', $msg);
        }
    }

    /**
     * get the database cache entry of the given config part for the given user
     * with an empty entry if the config part has not yet been cached
     *
     * @param db_cache_type|type_object $typ the config cache type e.g. the frontend config
     * @param user $usr for whom the configuration is cached, because each user can overwrite the config values
     * @return db_cache|null the cache entry of this config part and user
     *                       or null if the config part is not expected to be cached
     */
    private function cache_entry(
        db_cache_type|type_object $typ,
        user                      $usr,
        user_message              $msg
    ): ?db_cache
    {
        $cac = null;
        if (!in_array($typ->code_id, self::CACHE_TYPES)) {
            log_err('unknown config cache type ' . $typ->code_id);
        } else {
            $cac = new db_cache($usr);
            $cac->load_by_type_and_user($typ->code_id, $msg);
        }
        return $cac;
    }

    private function is_file_cache_valid(user $usr, ?phrase $phr = null): bool
    {
        $result = false;
        $file_path = $this->cache_file($usr, $phr);
        if (file_exists($file_path)) {
            $cac_time = filemtime($file_path);
            $cfg_time = filemtime(files::SYSTEM_CONFIG);
            $result = ($cfg_time !== false and $cac_time !== false and $cfg_time < $cac_time);
        }
        return $result;
    }

    private function cache_file(user $usr, ?phrase $phr = null): string
    {
        // key the cache file by the integer user id, never by the (unvalidated) user name: a name
        // is taken verbatim from signup, so a name like "x/../../http/pwn" would otherwise let
        // write_file_cache() write/read outside cache/ (path traversal) or collide with another
        // user's cache entry (poisoning); the db cache keys by user_id for the same reason. the
        // phrase part is always a fixed config phrase const, not user input
        $file_path = paths::CACHE . files::CACHE_CONFIG . files::SEP . $usr->id();
        if ($phr != null) {
            $file_path .= files::SEP . $phr->name();
        }
        $file_path .= files::JSON;
        return $file_path;
    }

    /**
     * load the system configuration values relevant for the frontend
     *
     * @param user $usr for whom the configuration should be loaded
     * @param user_message $msg to report why the configuration could not be loaded
     * @return bool true if the configuration has been loaded
     */
    function load_frontend_cfg(user $usr, user_message $msg): bool
    {
        global $sys;
        $phr = new phrase($usr);
        $phr->load_by_name(api::CONFIG_FRONTEND, $msg);
        $typ = $sys->typ_lst->cac_typ->get_by_code_id(db_cache_types::FRONTEND_CONFIG);
        return $this->load_cfg($msg, $typ, $usr, $phr);
    }

    /**
     * load the system configuration values that the user can change
     *
     * @param user $usr for whom the configuration should be loaded
     * @param user_message $msg to report why the configuration could not be loaded
     * @return bool true if the configuration has been loaded
     */
    function load_usr_cfg(user $usr, user_message $msg): bool
    {
        global $sys;
        $phr = new phrase($usr);
        $phr->load_by_name(api::CONFIG_USER, $msg);
        $typ = $sys->typ_lst->cac_typ->get_by_code_id(db_cache_types::USER_CONFIG);
        return $this->load_cfg($msg, $typ, $usr, $phr);
    }


    /*
     * mapping
     */

    private function cache_array(user_message $msg): array
    {
        return $this->api_json_array(new api_type_list([api_types::PHRASE_NAMES]), $msg);
    }

    /*
     * default
     */

    function default_json(): string
    {
        return '';
    }


    /*
     * predefined
     */

    /**
     * @return string the code_id of the user frontend language
     */
    function language(): string
    {
        return $this->get_by([
            words::LANGUAGE,
            words::USER,
            words::FRONTEND],
            language_codes::SYS
        );
    }

    /**
     * the pod setting that decides if the given database cache is used
     * a pod without the switch uses the cache, so only an explicit false in config.yaml
     * switches a cache off e.g. to debug with always fresh data
     * @param string $type_code_id the code id of the db_cache type e.g. "types"
     * @return bool false if this database cache should not be used
     */
    function cache_allowed(string $type_code_id): bool
    {
        $result = true;
        $names = self::CACHE_ALLOWED_NAMES[$type_code_id] ?? [];
        if ($names == []) {
            // a warning is enough, because not using the cache is the safe fallback
            // and a log_err would stop the automatic tests that check exactly this case
            log_warning('unknown database cache switch ' . $type_code_id);
            $result = false;
        } else {
            $result = $this->pod_switch($names);
        }
        return $result;
    }

    /**
     * the pod setting that decides if the rendered html pages are cached in the db_cache_pages table
     * a pod without the switch uses the cache, so only an explicit false in config.yaml switches it off
     * @return bool false if the rendered html pages should not be cached
     */
    function page_cache_allowed(): bool
    {
        return $this->pod_switch(self::CACHE_PAGES_ALLOWED_NAMES);
    }

    /**
     * the pod setting that decides if the values of the symbols of a phrase are shown with the
     * phrase's own values and the other way round, e.g. the values of "EUR" on the page of "Euro";
     * a pod without the switch includes them (config.yaml select > value > symbol > include)
     * @return bool false if the values of the symbols should not be selected
     */
    function symbol_values_included(): bool
    {
        return $this->pod_switch(self::SYMBOL_VALUES_INCLUDE_NAMES);
    }

    /**
     * the pod setting that decides if the values of the aliases of a phrase are shown with the
     * phrase's own values and the other way round, e.g. the values of "€" on the page of "Euro";
     * a pod without the switch includes them (config.yaml select > value > alias > include)
     * @return bool false if the values of the aliases should not be selected
     */
    function alias_values_included(): bool
    {
        return $this->pod_switch(self::ALIAS_VALUES_INCLUDE_NAMES);
    }

    /**
     * the pod setting that decides if the formulas assigned to the symbols of a phrase are shown
     * with the phrase's own formulas and the other way round; a pod without the switch includes
     * them (config.yaml select > formula > symbol > include)
     * @return bool false if the formulas of the symbols should not be selected
     */
    function symbol_formulas_included(): bool
    {
        return $this->pod_switch(self::SYMBOL_FORMULAS_INCLUDE_NAMES);
    }

    /**
     * the pod setting that decides if the formulas assigned to the aliases of a phrase are shown
     * with the phrase's own formulas and the other way round; a pod without the switch includes
     * them (config.yaml select > formula > alias > include)
     * @return bool false if the formulas of the aliases should not be selected
     */
    function alias_formulas_included(): bool
    {
        return $this->pod_switch(self::ALIAS_FORMULAS_INCLUDE_NAMES);
    }

    /**
     * a pod switch that is on unless config.yaml sets it to false, so a pod without the switch
     * behaves like the default of config.yaml
     * @param array $names the complete phrase set of the switch, because a part of it can also select another switch
     * @return bool false only if the switch is set to false
     */
    private function pod_switch(array $names): bool
    {
        $result = true;
        $val = $this->exact_lookup()[self::names_key($names)] ?? null;
        if ($val !== null) {
            $result = $val->number() != 0;
        }
        return $result;
    }

    /**
     * the pod permission that decides if a user without login can change data in the database
     * the yaml false is imported as the number zero, and a missing permission is as restrictive as the
     * default of config.yaml, so only an explicit true permits the changes of an ip user
     * @return bool false if a user without login is not permitted to change any data of this pod
     */
    function ip_user_can_change(): bool
    {
        $val = $this->exact_lookup()[self::names_key(self::IP_USER_CHANGE_NAMES)] ?? null;
        return ($val?->number() ?? 0) != 0;
    }

    /**
     * the pod setting that decides if the sessions of the users are written to the user log
     * a pod without the switch writes the log, so only an explicit false in config.yaml switches it off
     * @return bool false if no session should be written to the user log
     */
    function user_log_allowed(): bool
    {
        return $this->pod_switch(self::USER_LOG_ALLOWED_NAMES);
    }

    /**
     * the pod setting that decides if the sessions of the users without login are written to the user log
     * a pod without the switch writes the log, so only an explicit false in config.yaml switches it off
     * @return bool false if no session of an ip user should be written to the user log
     */
    function ip_user_log_allowed(): bool
    {
        return $this->pod_switch(self::IP_USER_LOG_ALLOWED_NAMES);
    }

    /**
     * not by get_by, because midnight is the number zero, for which get_by returns the fallback
     * @return int the hour of the day from which the daily status report is sent
     */
    function report_hour(): int
    {
        $val = $this->exact_lookup()[self::names_key(self::REPORT_HOUR_NAMES)] ?? null;
        return (int)($val?->number() ?? def::FALLBACK_REPORT_HOUR);
    }

}
