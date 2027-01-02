<?php

/*

    test/php/unit_read/system.php - database unit testing of the system functions
    -----------------------------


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

namespace Zukunft\ZukunftCom\test\php\unit_read;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\test\php\const\paths as test_paths;

include_once paths::API_OBJECT . 'ui_config.php';
include_once paths::MODEL_HELPER . 'config_numbers.php';
include_once paths::MODEL_HELPER . 'data_object.php';
include_once paths::MODEL_HELPER . 'type_lists.php';
include_once paths::MODEL_SYSTEM . 'job_status_report.php';
include_once paths::MODEL_SYSTEM . 'pod_numbers.php';
include_once paths::MODEL_SYSTEM . 'sys_log.php';
include_once paths::MODEL_SYSTEM . 'system_time_slow_list.php';
include_once paths::MODEL_SYSTEM . 'system_time_type_list.php';
include_once paths::DB . 'db_check.php';
include_once paths::MODEL_PHRASE . 'phrase_list.php';
include_once paths::MODEL_FORMULA . 'formula_list.php';
include_once paths::SHARED_CONST . 'words.php';
include_once paths::SHARED_TYPES . 'api_types.php';
include_once paths::SHARED_TYPES . 'job_types.php';
include_once paths::SHARED_TYPES . 'phrase_types.php';
include_once paths::SHARED . 'json_fields.php';
include_once paths::SHARED_TYPES . 'system_time_type.php';
include_once paths::SHARED_ENUM . 'sys_log_statuum.php';
include_once test_paths::UNIT . 'status_mail_tests.php';
include_once test_paths::UNIT . 'sys_log_tests.php';

use Zukunft\ZukunftCom\main\php\api\ui_config;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_list;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\cfg\helper\config_numbers;
use Zukunft\ZukunftCom\main\php\cfg\helper\data_object;
use Zukunft\ZukunftCom\main\php\cfg\helper\type_list;
use Zukunft\ZukunftCom\main\php\cfg\helper\type_lists;
use Zukunft\ZukunftCom\main\php\cfg\system\job_status_report;
use Zukunft\ZukunftCom\main\php\cfg\system\job_type_list;
use Zukunft\ZukunftCom\main\php\cfg\system\pod_numbers;
use Zukunft\ZukunftCom\main\php\cfg\system\sys_log_status_list;
use Zukunft\ZukunftCom\main\php\cfg\system\system_time_slow_list;
use Zukunft\ZukunftCom\main\php\cfg\system\system_time_type_list;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\enum\sys_log_statuum;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\types\api_types;
use Zukunft\ZukunftCom\main\php\shared\types\job_types;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types;
use Zukunft\ZukunftCom\main\php\shared\types\system_time_type;
use Zukunft\ZukunftCom\test\php\const\formula_names;
use Zukunft\ZukunftCom\test\php\const\word_names;
use Zukunft\ZukunftCom\test\php\unit\status_mail_tests;
use Zukunft\ZukunftCom\test\php\unit\sys_log_tests;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;

class system_read_tests
{

    function run(test_cleanup $t): void
    {

        global $sys;
        global $db_con;
        $msg = new user_message();

        // init
        $t->name = 'system read db->';

        // start the test section (ts)
        $ts = 'db read system ';
        $t->header($ts);

        $t->subheader($ts . 'error log');

        // load the log status list
        $lst = new sys_log_status_list();
        $result = $lst->load($db_con, $msg);
        $t->assert('load status', $result, true);

        // ... and check if at least the most critical is loaded
        $result = $sys->typ_lst->sys_log_sta->id(sys_log_statuum::OPEN);
        $t->assert('check status ' . sys_log_statuum::OPEN, $result, 1);

        $t->subheader($ts . 'batch job type');

        // load the batch job type list
        $lst = new job_type_list();
        $result = $lst->load($db_con, $msg);
        $t->assert('load batch job', $result, true);

        // ... and check if at least the most critical is loaded
        $result = $sys->typ_lst->job_typ->id(job_types::VALUE_UPDATE);
        $t->assert('check batch job ' . job_types::VALUE_UPDATE, $result, 1);

        $t->subheader($ts . 'system time type');

        // the area of a slow api request has the id of the code link csv, so a slow request can be written
        $test_name = 'the system time types load from the database';
        $sys_tim_typ_lst = new system_time_type_list();
        $t->assert_true($test_name, $sys_tim_typ_lst->load($db_con, $msg));
        $test_name = '... with the id of the code link csv for a slow api request';
        $sys_tim_typ_csv = new system_time_type_list();
        $sys_tim_typ_csv->load_dummy();
        $req_id = $sys_tim_typ_csv->id(system_time_type::API_REQUEST);
        $t->assert($test_name, $sys_tim_typ_lst->id(system_time_type::API_REQUEST), $req_id);
        $test_name = '... but no id for a step that has no system time type';
        $t->assert($test_name, $sys_tim_typ_lst->id(sys_log_tests::TV_STEP_UNKNOWN, false), type_list::CODE_ID_NOT_FOUND);

        // the table can be empty, so only the prepared select is checked against the database
        $test_name = 'the slow requests of the last days load without database error';
        $slw_lst = new system_time_slow_list();
        $slw_lst->load($msg);
        $t->assert_true($test_name, $msg->is_ok());

        // the numbers of the daily status report and of the mail at critical events
        $now = time();
        foreach ([pod_numbers::REPORT, pod_numbers::CRITICAL] as $selection) {
            $test_name = 'the pod numbers of ' . $selection . ' load from the database';
            $pod_num = new pod_numbers($now - job_status_report::FIRST_PERIOD_SEC, $now);
            $t->assert_true($test_name, $pod_num->load($selection, $msg), $t::TIMEOUT_LIMIT_DB);
            $test_name = '... without a problem';
            $t->assert_msg($test_name, $msg);
            $msg->reset();
        }
        $test_name = '... but not without a query';
        $pod_num = new pod_numbers($now - job_status_report::FIRST_PERIOD_SEC, $now);
        $t->assert($test_name, $pod_num->text(true) . $pod_num->text(false), '');
        // the import saves the plural of a word e.g. "days" as the word "day", so that the setting is not found
        foreach (status_mail_tests::SETTINGS as [$names, $fallback]) {
            $test_name = 'the setting ' . implode(' ', $names) . ' is found in the database';
            $t->assert_true($test_name, pod_numbers::setting($names, 0) > 0);
        }
        $test_name = '... but not a name that is no setting';
        $t->assert_false($test_name, pod_numbers::setting([words::SYS_CONF_VALUE], 0) > 0);

        // a config load within a request ends its sections, so that the rest of the request is
        // not counted as reading the config cache in the report of a slow request
        $test_name = 'a config load returns to the time section around it';
        $sys->times->switch(system_time_type::LOAD_USER_DATA);
        $cfg = new config_numbers($t->usr1);
        $cfg->load_cfg($msg, null, $t->usr1);
        $t->assert($test_name, $sys->times->current(), system_time_type::LOAD_USER_DATA);
        $sys->times->switch();

        $t->subheader($ts . 'type list cached load');

        // the type lists load with one read from the cached types json
        // or if the cache is missing or outdated with one select per type list
        $typ_lst = new type_lists();
        $test_name = 'the type lists load from the types cache or fresh from the database';
        $t->assert_true($test_name, $typ_lst->load_cached($db_con, $msg));
        $test_name = 'the cached or fresh load fills the phrase types';
        $t->assert_false($test_name, $typ_lst->phr_typ->is_empty());
        $test_name = 'the cached or fresh load fills the verbs';
        $t->assert_false($test_name, $typ_lst->vrb->is_empty());

        // the types api message of the typeLists api is read from the types cache once it has been written
        // (the cache switch config.yaml system > database > cache > type > allowed is on in the test pod)
        $typ_msg = new user_message($t->usr1);
        $ui_cfg = new ui_config();
        $test_name = 'the types api message is not named as cached before it has been requested';
        $t->assert_false($test_name, $ui_cfg->from_cache);
        $ui_cfg->get([api_types::HEADER, api_types::INCL_COMPONENTS], $typ_msg);
        $typ_json = $ui_cfg->get([api_types::HEADER, api_types::INCL_COMPONENTS], $typ_msg);
        $test_name = 'the second request of the types api message is read from the cache';
        $t->assert_true($test_name, $ui_cfg->from_cache);

        // every user reads the same cached types message, so it must not name the user who has requested it first
        $typ_header = json_decode($typ_json, true);
        $test_name = 'the cached types api message has a header';
        $t->assert_key_exists($test_name, json_fields::POD, $typ_header);
        $test_name = '... but without the id of the requesting user';
        $t->assert_key_not_exists($test_name, json_fields::USER_ID, $typ_header);
        $test_name = '... and without the name of the requesting user';
        $t->assert_key_not_exists($test_name, json_fields::USER_NAME, $typ_header);

        // every language reads the same cached types message, so a German request writes the formulas with the
        // English unit names, which the frontend finds in the system phrases to convert e.g. kWh to MWh
        $de_msg = new user_message($t->usr1);
        $de_msg->lan_id = languages::TRANSLATE_ID;
        $ui_cfg->reload($de_msg);
        $de_frm = array_column(json_decode($ui_cfg->api_json([], $de_msg), true)[json_fields::LIST_SYSTEM_FORMULAS] ?? [],
            json_fields::USR_TEXT, json_fields::NAME)[formula_names::SCALE_MWH] ?? '';
        $test_name = 'the cached types message of a German request has the formula of the units in English';
        // the formula names the unit by the triple e.g. "megawatt hour" and not by its symbol MWh
        $t->assert_text_contains($test_name, $de_frm, '"' . formula_names::MEGAWATT_HOUR . '"');
        // negative: the same formula for a German page has the German unit names
        $test_name = '... which differs from the formula text for a German page';
        global $cac;
        $de_txt = $cac->sys_frm->get_by_name(formula_names::SCALE_MWH, $de_msg)?->usr_text_in_language($de_msg) ?? '';
        $t->assert_true($test_name, $de_txt != '' and !str_contains($de_txt, '"' . formula_names::MEGAWATT_HOUR . '"'));

        $t->subheader($ts . 'system phrases');

        // the words of the preload types are loaded also if no symbol triple links them
        $cac_sys = new data_object($t->usr1); // not $cac, which would be mistaken for the global request cache
        $test_name = 'the system phrases load from the database';
        $t->assert_true($test_name, $cac_sys->load_system_phrases($msg));
        $msg->reset();
        $sys_names = $cac_sys->sys_phr->names();
        $test_name = '... with a measure word without a symbol triple';
        $t->assert_contains($test_name, $sys_names, word_names::KWH);
        $test_name = '... and with the hidden scaling word, which the scaling formulas need';
        $t->assert_contains($test_name, $sys_names, word_names::ONE);
        // negative: a word of another type is not preloaded
        $test_name = '... but without a word of another type';
        $t->assert_contains_not($test_name, $sys_names, word_names::MATH);

        // the formulas of the units and of the scaling words are loaded from the system phrases
        $test_name = 'the system formulas load from the database';
        $t->assert_true($test_name, $cac_sys->load_system_formulas($msg));
        $msg->reset();
        $frm_names = $cac_sys->sys_frm->names();
        $test_name = '... with the formula of a scaling word';
        $t->assert_contains($test_name, $frm_names, formula_names::SCALE_MIO_TO_ONE);
        $test_name = '... and with the formula of a measure unit';
        $t->assert_contains($test_name, $frm_names, formula_names::SCALE_TONNE);
        // the unit of the conversion of kWh to MWh is a triple, so both the triple and its formula must be preloaded
        $test_name = '... and the measure unit that is a triple e.g. ' . formula_names::MEGAWATT_HOUR;
        $t->assert_contains($test_name, $sys_names, formula_names::MEGAWATT_HOUR);
        // the formulas are loaded for the measure units of the system phrases, so the triple must keep its type
        $test_name = '... typed as a measure unit';
        $unit_names = $cac_sys->sys_phr->get_by_type(phrase_types::MEASURE)->names();
        $t->assert_contains($test_name, $unit_names, formula_names::MEGAWATT_HOUR);
        // the formula link of a triple has the negative phrase id of the triple
        $test_name = '... whose formula loads by the phrase of the triple';
        $mwh_lst = new phrase_list($t->usr1);
        $mwh_lst->add($cac_sys->sys_phr->get_by_name(formula_names::MEGAWATT_HOUR, $msg));
        $mwh_frm_lst = new formula_list($t->usr1);
        $mwh_frm_lst->load_by_phr_lst($mwh_lst, $msg);
        $msg->reset();
        $t->assert_contains($test_name, $mwh_frm_lst->names(), formula_names::SCALE_MWH);
        $test_name = '... with its formula';
        $t->assert_contains($test_name, $frm_names, formula_names::SCALE_MWH);
        // negative: a formula that is not linked to a unit or a scaling word is not preloaded
        $test_name = '... but without a formula of another phrase';
        $t->assert_contains_not($test_name, $frm_names, formula_names::PRIOR);

        /*
         * SQL database read unit tests
         */

        $t->subheader($ts . 'SQL database read');

        $t->assert_greater_zero('sql_db->count', $db_con->count(formula::class, $msg));

        /*
         * SQL database consistency tests
         */

        $t->subheader($ts . 'SQL database consistency');

        $result = $db_con->db_check_missing_owner($msg);
        $t->assert('db_consistency->check ', $result, true);

    }

}

