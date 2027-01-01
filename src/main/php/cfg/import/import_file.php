<?php

/*

    model/import/import_file.php - IMPORT a json in the zukunft.com exchange format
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

    Copyright (c) 1995-2023 zukunft.com AG, Zurich
    Heang Lor <heang@zukunft.com>

    http://zukunft.com


*/

namespace Zukunft\ZukunftCom\main\php\cfg\import;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;

include_once paths::MODEL_CONST . 'def.php';
include_once paths::MODEL_HELPER . 'config_numbers.php';
include_once paths::MODEL_HELPER . 'db_cache.php';
include_once paths::MODEL_HELPER . 'db_cache_page.php';
include_once paths::MODEL_IMPORT . 'import.php';
include_once paths::MODEL_IMPORT . 'json_key_scan.php';
include_once paths::MODEL_USER . 'user.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::MODEL_CONST . 'files.php';
include_once paths::SHARED_CONST . 'triples.php';
include_once paths::SHARED_CONST . 'words.php';
include_once paths::SHARED_ENUM . 'messages.php';
include_once paths::SHARED_ENUM . 'sys_log_functions.php';
include_once paths::SHARED_TYPES . 'file_types.php';

use Zukunft\ZukunftCom\main\php\cfg\const\def;
use Zukunft\ZukunftCom\main\php\cfg\const\files;
use Zukunft\ZukunftCom\main\php\cfg\helper\config_numbers;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_cache;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_cache_page;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\const\triples;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\enum\sys_log_functions;
use Zukunft\ZukunftCom\main\php\shared\types\file_types;

class import_file
{

    const string FILE = 'file';

    public float $start_time;
    public float $start_read;
    public float $start_analyse;
    public float $start_save;

    function __construct()
    {
        $this->start_time = microtime(true);
        $this->start_read = microtime(true);
        $this->start_analyse = microtime(true);
        $this->start_save = microtime(true);
    }


    /*
     * set and get
     */

    /**
     * import a single json file
     * TODO Prio 2 set $direct by default to false
     *
     * @param string $filename
     * @param user $usr the user who has requested the import (only used for direct import of the system users)
     * @param user_message $msg gets the problems of the import and the summary of the imported objects
     * @param bool $direct true if each object should be saved separately in the database
     * @param bool $ignore_errors true if the import should continue even if some objects cannot be saved
     * @param bool $no_upd true if an existing not empty object field must not be overwritten and only empty fields are filled up
     * @return bool true if the file has been imported without error
     */
    function json_file(
        string       $filename,
        user         $usr,
        user_message $msg,
        bool         $direct = true,
        bool         $ignore_errors = false,
        bool         $no_upd = false
    ): bool
    {
        global $cfg;

        $imp = new import($filename);
        $imp->set_start_time($this->start_time);
        // TODO Prio 1 use import user instead of $usr_req
        $imp->usr = $usr;
        $imp->no_upd = $no_upd;

        // load the config e.g. after initial setup
        if ($cfg == null) {
            $cfg = new config_numbers($usr);
            $cfg_msg = new user_message($usr); // a buffer, because a missing config e.g. during the setup only means that the fallback values are used
            if ($cfg->load_cfg($cfg_msg, null, $usr)) {
                $msg->merge($cfg_msg);
            } else {
                // an info, because a warning status is not ok and would stop the import (docs/llm/dependent-errors.md)
                $msg->add_info_text($cfg_msg->all_message_text());
            }
        }

        // get the relevant config values
        $read_bytes_per_sec = $cfg->get_by([triples::FILE_READ, triples::BYTES_PER_SECOND, triples::EXPECTED_TIME, words::IMPORT], def::FALLBACK_IMPORT_BYTE_PER_SEC);
        $total_bytes_per_sec = $cfg->get_by([words::TOTAL_PRE, triples::BYTES_PER_SECOND, triples::EXPECTED_TIME, words::IMPORT], def::FALLBACK_IMPORT_BYTE_PER_SEC);
        $read_time_pct = $cfg->get_by([triples::FILE_READ, triples::TIME_PERCENT, words::IMPORT], def::FALLBACK_PERCENT_STEP);
        $decode_time_pct = $cfg->get_by([words::DECODE, triples::TIME_PERCENT, words::IMPORT], def::FALLBACK_PERCENT_STEP);
        $create_time_pct = $cfg->get_by([triples::OBJECT_CREATION, triples::TIME_PERCENT, words::IMPORT], def::FALLBACK_PERCENT_STEP);
        $store_time_pct = $cfg->get_by([triples::OBJECT_STORING, triples::TIME_PERCENT, words::IMPORT], def::FALLBACK_PERCENT_STEP);

        // indicate to the user that the import has started
        $raw_size = is_file($filename) ? filesize($filename) : false;
        $size = ($raw_size !== false) ? $raw_size : 0;
        // the speed is configured in MB per second, so without the conversion the estimate was a million times too long
        $imp->est_time_total = import::est_time_by_size($size, $total_bytes_per_sec);
        $imp->est_time_read = $imp->est_time_total * $read_time_pct / 100;
        $imp->est_time_decode = $imp->est_time_total * $decode_time_pct / 100;
        $imp->est_time_create = $imp->est_time_total * $create_time_pct / 100;
        $imp->est_time_store = $imp->est_time_total * $store_time_pct / 100;


        // read the import file
        $imp->step_main_start(msg_id::READ, $imp->est_time_read);
        $imp->step_start(msg_id::READ, self::FILE, $size, $imp->est_time_read);
        $json_str = $this->json_text($filename, $usr, $msg);
        $imp->step_end($size, $read_bytes_per_sec);
        $imp->step_main_end();

        if (!$json_str) {
            log_err_reported('import file ' . $filename . ' cannot be loaded');
            $this->read_error($filename, file_types::JSOM, $msg);
        } else {
            if ($json_str == '') {
                $msg->add_id(msg_id::FAILED_MESSAGE_EMPTY);
            } else {

                // analyse the import file and update the database
                if (!$this->has_unique_keys($filename, $json_str, $msg)) {
                    // the decode would drop the first of two equal keys, so nothing of the file is imported
                    $msg->add(msg_id::IMPORT_STEP_SKIPPED, [msg_id::VAR_NAME => $filename], true);
                } elseif ($direct) {
                    $imp->put_json_direct($json_str, $msg);
                } else {
                    $imp->put_json($json_str, $msg);
                }

                // show the summery to the user
                if ($msg->is_ok()) {
                    $msg->add_info_text(' done ('
                        . $imp->words_done . ' words, '
                        . $imp->verbs_done . ' verbs, '
                        . $imp->triples_done . ' triples, '
                        . $imp->formulas_done . ' formulas, '
                        . $imp->values_done . ' values, '
                        . $imp->list_values_done . ' simple values, '
                        . $imp->sources_done . ' sources, '
                        . $imp->refs_done . ' references, '
                        . $imp->views_done . ' views loaded, '
                        . $imp->components_done . ' components loaded, '
                        . $imp->calc_validations_done . ' results validated, '
                        . $imp->view_validations_done . ' views validated)');
                    if ($imp->users_done > 0) {
                        $msg->add_info_text(' ... and ' . $imp->users_done . ' $users');
                    }
                    if ($imp->system_done > 0) {
                        $msg->add_info_text(' ... and ' . $imp->system_done . ' $system objects');
                    }
                } else {
                    // TODO Prio 1 move to calling function and include save
                    $max_errors = $cfg->get_by([triples::MAX_ERRORS, words::IMPORT], def::FALLBACK_IMPORT_MAX_ERRORS);
                    $err_msg = 'import of ' . $filename . ' failed due to ' . $msg->error_text($max_errors);
                    if (!$ignore_errors) {
                        log_err($err_msg);
                    } else {
                        // a finding, because the user is told the errors of the import file by $msg
                        log_finding($err_msg);
                    }
                }
            }
        }

        return $msg->is_ok();
    }

    /**
     * the text of the import file, which a child class can change before the import e.g. import_v002_file
     *
     * @param string $filename the import file
     * @param user $usr the user who has requested the import
     * @param user_message $msg to report a problem of the child class
     * @return string|false the json text or false if the file cannot be read
     */
    protected function json_text(string $filename, user $usr, user_message $msg): string|false
    {
        return file_get_contents($filename);
    }

    /**
     * report each key that is used twice in one object of the json text before it is decoded,
     * because json_decode keeps only the last of the two e.g. a translation of the same language
     *
     * @param string $filename the import file that the message names
     * @param string $json_str the raw text of the import file
     * @param user_message $msg to report each duplicate key with its object and line
     * @return bool true if no object of the json uses a key twice
     */
    function has_unique_keys(string $filename, string $json_str, user_message $msg): bool
    {
        return new json_key_scan()->has_unique_keys($filename, $json_str, $msg);
    }

    /**
     * import a single yaml file
     *
     * @param string $filename the file name including the local path of the file that should be imported
     * @param user $usr the user who has triggered the import
     * @return user_message the result of the import with a suggested solution in case of a problem
     */
    function yaml_file(string $filename, user $usr): user_message
    {
        $msg = new user_message(); // the message IS the return value, so the caller merges it

        $yaml_str = file_get_contents($filename);
        if (!$yaml_str) {
            $this->read_error($filename, file_types::YAML, $msg);
        } else {
            if ($yaml_str == '') {
                $this->empty_warning($filename, $msg);
            } else {
                $imp = new import($filename);
                $imp->usr = $usr;
                $import_result = $imp->put_yaml($yaml_str);
                if ($import_result->is_ok()) {
                    $this->done($imp->summary(), $msg);
                } else {
                    $this->failed($import_result->all_message_text(), $msg);
                }
                $msg->merge($import_result);
            }
        }

        return $msg;
    }

    /**
     * import the initial system configuration
     * TODO Prio 2 validate the import by comparing the import with the api message to tne frontend
     *
     * @param user $usr who has triggered the function
     * @param bool $validate if true, the import is validated even if the number of the values matches
     * @return user_message true if the configuration has imported
     */
    function import_config_yaml(user $usr, user_message $msg, bool $validate = false): user_message
    {
        global $sys;
        global $db_con;
        global $mtr;

        // only admin users are allowed to load the system config from the resource file
        if ($usr->is_admin() or $usr->is_system()) {

            // import the system configuration from the resource file
            $imf = new import_file();
            $msg->merge($imf->yaml_file(files::SYSTEM_CONFIG, $usr));

            if ($msg->is_ok()) {
                $this->drop_config_cache($usr, $msg);
            }

            // check the import if needed or requested
            if (!$msg->is_ok() or $validate) {

                // load the system configuration from the database
                $val_msg = new user_message($usr); // a buffer, because the validation runs also after a failed import, merged into $msg below
                $sys->load_cache_type($db_con, $val_msg);
                // TODO Prio 3 base the validation on the export yaml
                $cfg = new config_numbers($usr);
                $cfg->load_cfg($val_msg, null, $usr);
                $msg->merge($val_msg);

                // check based on the number of values
                $cfg_nbr = $cfg->count();
                $chk_nbr = $msg->checksum();
                if ($cfg_nbr != $chk_nbr or $validate) {

                    // report a number difference
                    if ($cfg_nbr != $chk_nbr) {
                        $msg->add(msg_id::IMPORT_COUNT_DIFF, [
                            msg_id::VAR_FILE_NAME => files::SYSTEM_CONFIG,
                            msg_id::VAR_VALUE_COUNT => $cfg_nbr,
                            msg_id::VAR_VALUE_COUNT_CHK => $chk_nbr,
                        ]);
                    }

                    // reload the target values to be able to report the missing config values
                    $imp = new import(files::SYSTEM_CONFIG);
                    $imp->usr = $usr;
                    $yaml_str = file_get_contents(files::SYSTEM_CONFIG);
                    $yaml_array = yaml_parse($yaml_str);
                    $dto_msg = new user_message($usr); // a buffer of the target values, which are loaded also after an error of the config load, merged into $msg below
                    $dto = $imp->get_data_object_yaml($yaml_array, $dto_msg);
                    // the load reports the issues on $dto_msg itself, so only its result is needed here
                    $load_ok = $dto->load($db_con, $dto_msg);
                    $sys->typ_lst->load($db_con, $dto_msg);
                    $msg->merge($dto_msg);
                    if (!$load_ok) {

                        // the issues on loading the config values are already on $msg
                        log_warning('loading the config values of ' . files::SYSTEM_CONFIG . ' failed');
                    } else {
                        if ($validate) {

                            // report all config value differences
                            $msg->merge($cfg->diff_msg($dto->value_list()));
                        } else {

                            // report al least the missing config values
                            $val_diff = $dto->value_list()->remove_list($cfg);
                            if ($val_diff->is_empty()) {

                                // confirm the validation by counting the values
                                $msg->add(msg_id::IMPORT_VALUE_COUNT_VALIDATED, [
                                    msg_id::VAR_FILE_NAME => files::SYSTEM_CONFIG,
                                    msg_id::VAR_VALUE_COUNT => $cfg_nbr,
                                ]);
                            } else {

                                // report al least the missing config values
                                $msg->add(msg_id::IMPORT_VALUES_MISSING, [
                                    msg_id::VAR_FILE_NAME => files::SYSTEM_CONFIG,
                                    msg_id::VAR_VALUE_LIST => $val_diff->dsp_id(),
                                ]);
                            }
                        }
                    }

                    // sum the import result
                    if (!$msg->is_ok()) {
                        $msg->add(msg_id::IMPORT_FAIL_BECAUSE, [
                            msg_id::VAR_FILE_NAME => files::SYSTEM_CONFIG,
                            msg_id::VAR_VALUE_LIST => $msg->all_message_text(),
                        ]);
                        $msg_txt = $msg->all_message_text();
                        echo $msg_txt . "\n";
                        log_err($msg_txt);
                    }
                }
            }

            // show the last message to the user which is hopefully a confirmation how many config values have been imported
            $msg_txt = $msg->all_message_text();
            $sys->log_txt->echo_log($mtr->txt(msg_id::IMPORT_JSON) . ' ' . basename(files::SYSTEM_CONFIG) . ' ' . $msg_txt);
            if (!$msg->is_ok()) {
                log_warning($msg_txt);
            }
        }

        return $msg;
    }

    /**
     * the imported values are part of the cached config of every user, which the database cache
     * renews only after its max age (db_cache::is_outdated) and the file cache only after a change
     * of config.yaml (config_numbers::is_file_cache_valid), so both are dropped after the import
     *
     * @param user $usr who has imported the config
     * @param user_message $msg to report a failed delete
     * @return bool true if the config cache entries and the config api answers of all users have been dropped
     */
    function drop_config_cache(user $usr, user_message $msg): bool
    {
        $cac = new db_cache($usr);
        $result = $cac->del_by_types(config_numbers::CACHE_TYPES, $msg);
        if (!config_numbers::del_file_cache($msg)) {
            $result = false;
        }
        // the answer of the config api is built from the cached config values (api/config)
        if (!new db_cache_page()->del_api(config_numbers::class, $msg)) {
            $result = false;
        }
        return $result;
    }

    /**
     * TODO Prio 3 add a check bottom for admin to reload the system configuration
     * import zukunft.com system data and data used for unit tests via json file
     * for an import it can be assumed that this type configuration is loaded
     * @param user $usr the owner of the initial system data
     * @param user_message $msg to collect the warning and error messages of all files
     * @param bool $direct true if the data_object based loading cannot yet be used (to be dismissed)
     * @return bool true if every file has been imported without error
     */
    function import_system_data(user $usr, user_message $msg, bool $direct = false): bool
    {
        log_info('system data setup',
            sys_log_functions::IMPORT_BASE_CONFIG_NAME,
            'import of the system and test data',
            'import_system_data',
            $usr, true
        );

        // the system data import only fills up empty fields so that a later user change is never overwritten
        $result = true;
        foreach (files::SYSTEM_DATA_FILES as $filename) {
            $imp_msg = $msg->clone_reset(); // a buffer per file, because an error of one file must not stop the next
            if (!$this->json_file(files::MESSAGE_PATH . $filename, $usr, $imp_msg, $direct, false, true)) {
                $result = false;
            }
            $msg->merge($imp_msg);
        }

        log_debug('load base config ... done');

        return $result;
    }

    /**
     * import the default pod base configuration json files
     * for an import it can be assumed that this base configuration is loaded
     * even if a user has overwritten some of these definitions the technical import should be possible
     * @param user $usr the owner of the pod base configuration
     * @param user_message $msg to collect the warning and error messages of all files
     * @param bool $direct true if the data_object based loading cannot yet be used (to be dismissed)
     * @return bool true if every file has been imported without error
     */
    function import_pod_config(user $usr, user_message $msg, bool $direct = false): bool
    {
        log_info('pod setup',
            sys_log_functions::IMPORT_POD_CONFIG_NAME,
            'import of the pod base setup',
            sys_log_functions::IMPORT_POD_CONFIG,
            $usr, true
        );

        $result = true;
        foreach (files::POD_CONFIG_FILES_DIRECT as $filename) {
            $imp_msg = $msg->clone_reset(); // a buffer per file, because an error of one file must not stop the next
            if (!$this->json_file(files::MESSAGE_PATH . $filename, $usr, $imp_msg, $direct)) {
                $result = false;
            }
            $msg->merge($imp_msg);
        }

        log_debug('load pod base config ... done');

        return $result;
    }

    /**
     * import the sample data for the view unit tests
     * loaded in the db setup right after the system config so that the views can be
     * tested by name without relying on database ids
     * @param user $usr the owner of the sample view data
     * @param user_message $msg to collect the warning and error messages of all files
     * @param bool $direct true if the data_object based loading cannot yet be used (to be dismissed)
     * @return bool true if every file has been imported without error
     */
    function import_sample_view_data(user $usr, user_message $msg, bool $direct = false): bool
    {
        log_info('sample view data setup',
            sys_log_functions::IMPORT_SAMPLE_VIEW_DATA_NAME,
            'import of the sample view test data',
            sys_log_functions::IMPORT_SAMPLE_VIEW_DATA,
            $usr, true
        );

        // the file names already carry the full path, so no message path is prepended
        $result = true;
        foreach (files::SAMPLE_VIEW_DATA_FILES as $filename) {
            $imp_msg = $msg->clone_reset(); // a buffer per file, because an error of one file must not stop the next
            if (!$this->json_file($filename, $usr, $imp_msg, $direct)) {
                $result = false;
            }
            $msg->merge($imp_msg);
        }

        log_debug('load sample view data ... done');

        return $result;
    }

    /**
     * import the use case data, which shows how a question is answered with the data
     * loaded as the last step of the standard db setup, because a use case builds on the
     * phrases of the start page e.g. the column tiers of solution_prio.json
     * @param user $usr the owner of the use case data
     * @param user_message $msg to collect the warning and error messages of all files
     * @param bool $direct true if the data_object based loading cannot yet be used (to be dismissed)
     * @param array $filenames the use case files with the full path in the order of the import
     * @return bool true if all files have been imported without error
     */
    function import_use_case_data(
        user         $usr,
        user_message $msg,
        bool         $direct = false,
        array        $filenames = files::USE_CASE_FILES
    ): bool
    {
        log_info('use case data setup',
            sys_log_functions::IMPORT_USE_CASE_DATA_NAME,
            'import of the use case data',
            sys_log_functions::IMPORT_USE_CASE_DATA,
            $usr, true
        );

        // the file names already carry the full path, so no message path is prepended
        $result = true;
        foreach ($filenames as $filename) {
            $imp_msg = $msg->clone_reset(); // a buffer per file, because an error of one file must not stop the next
            if (!$this->json_file($filename, $usr, $imp_msg, $direct)) {
                $result = false;
            }
            $msg->merge($imp_msg);
        }

        log_debug('load use case data ... done');

        return $result;
    }

    /**
     * import the system data that has been added after the database ids of the tested phrases
     * have been pinned, e.g. a new chart type; imported as the last step of the db setup like the
     * system data, which only fills up empty fields, so that no pinned database id moves
     * @param user $usr the owner of the system data
     * @param user_message $msg to collect the warning and error messages of all files
     * @param bool $direct true if the data_object based loading cannot yet be used (to be dismissed)
     * @return bool true if all files have been imported without error
     */
    function import_system_data_appended(user $usr, user_message $msg, bool $direct = false): bool
    {
        // the file names already carry the full path, so no message path is prepended
        $result = true;
        foreach (files::SYSTEM_DATA_APPENDED_FILES as $filename) {
            $imp_msg = $msg->clone_reset(); // a buffer per file, because an error of one file must not stop the next
            if (!$this->json_file($filename, $usr, $imp_msg, $direct, false, true)) {
                $result = false;
            }
            $msg->merge($imp_msg);
        }
        return $result;
    }

    /**
     * import the converted XBRL fileset of ABB for 2013 as the very last step of the db setup, so
     * that every pod and every development reset has the same data and no pinned database id moves
     * @param user $usr the owner of the XBRL data e.g. the system user of the setup
     * @param user_message $msg to collect the warning and error messages of the import
     * @return bool true if the file has been imported without error
     */
    function import_xbrl_data(user $usr, user_message $msg): bool
    {
        $imp_msg = $msg->clone_reset(); // a buffer, because an earlier error of the setup must not stop this import
        $result = $this->json_file(files::XBRL_ABB_2013_FILE, $usr, $imp_msg, false);
        $msg->merge($imp_msg);
        return $result;
    }

    /**
     * display a message immediately to the user
     * @param string $txt the text that should be should to the user
     */
    function echo(string $txt): void
    {
        echo $txt;
        echo "\n";
    }


    /*
     * internal message creation
     */

    /**
     * add the file read error to the user message
     * @param string $name the filename and path of the import file
     * @param string $type the file type
     * @param user_message $msg the user message object
     */
    private function read_error(string $name, string $type, user_message $msg): void
    {
        $msg->add(msg_id::IMPORT_READ_ERROR, [
            msg_id::VAR_FILE_TYPE => $type,
            msg_id::VAR_FILE_NAME => $name
        ]);
    }

    /**
     * add a warning that the file is empty to the user message
     * @param string $name the filename and path of the import file
     * @param user_message $msg the user message object
     */
    private function empty_warning(string $name, user_message $msg): void
    {
        $msg->add(msg_id::IMPORT_EMPTY, [
            msg_id::VAR_FILE_NAME => $name
        ]);
    }

    /**
     * add the final import result to the user message
     * @param string $err_txt a description of the errors and warning due to the import
     * @param user_message $msg the user message object
     */
    private function failed(string $err_txt, user_message $msg): void
    {
        // the summary var, because IMPORT_FAILED shows the reason as the summary
        $msg->add(msg_id::IMPORT_FAILED, [
            msg_id::VAR_SUMMARY => $err_txt
        ]);
    }

    /**
     * add the final import result to the user message
     * @param string $summary a description of what has been imported
     * @param user_message $msg the user message object
     */
    private function done(string $summary, user_message $msg): void
    {
        $msg->add_info_with_vars(msg_id::IMPORT_DONE, [
            msg_id::VAR_SUMMARY => $summary
        ]);
    }

}
