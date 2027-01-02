<?php

/*

    test/utils/test_api.php - quick internal check of the open api definition versus the code
    -----------------------

    to activate the yaml support on debian use
    sudo apt-get update
    sudo apt-get install php-yaml

    and if needed for the api test
    service apache2 restart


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

namespace Zukunft\ZukunftCom\test\php\unit_api;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;
use Zukunft\ZukunftCom\test\php\const\paths as test_paths;
use Zukunft\ZukunftCom\main\php\web\const\paths as html_paths;

use Zukunft\ZukunftCom\main\php\cfg\component\component;
use Zukunft\ZukunftCom\main\php\cfg\component\component_list;
use Zukunft\ZukunftCom\main\php\cfg\const\def;
use Zukunft\ZukunftCom\main\php\cfg\export\phrase_data;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_link_list;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_list;
use Zukunft\ZukunftCom\main\php\cfg\group\group;
use Zukunft\ZukunftCom\main\php\cfg\helper\type_lists;
use Zukunft\ZukunftCom\main\php\cfg\language\language;
use Zukunft\ZukunftCom\main\php\cfg\language\language_form;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_type;
use Zukunft\ZukunftCom\main\php\cfg\phrase\term_list;
use Zukunft\ZukunftCom\main\php\cfg\ref\ref;
use Zukunft\ZukunftCom\main\php\cfg\ref\source;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox;
use Zukunft\ZukunftCom\main\php\cfg\system\job;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb;
use Zukunft\ZukunftCom\main\php\cfg\view\view;
use Zukunft\ZukunftCom\main\php\cfg\view\view_list;
use Zukunft\ZukunftCom\main\php\cfg\word\triple;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\cfg\word\word_list;
use Zukunft\ZukunftCom\main\php\shared\api;
use Zukunft\ZukunftCom\main\php\shared\const\components;
use Zukunft\ZukunftCom\main\php\shared\const\groups;
use Zukunft\ZukunftCom\main\php\shared\const\refs;
use Zukunft\ZukunftCom\main\php\shared\const\rest_ctrl;
use Zukunft\ZukunftCom\main\php\shared\const\sources;
use Zukunft\ZukunftCom\main\php\shared\const\triples;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\const\values;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\change_fields;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\main\php\shared\enum\foaf_direction;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\frontend;
use Zukunft\ZukunftCom\main\php\web\helper\config;
use Zukunft\ZukunftCom\main\php\web\helper\data_object as data_object_ui;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\html\rest_call;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase as phrase_ui;
use Zukunft\ZukunftCom\main\php\web\user\user_message as user_message_ui;
use Zukunft\ZukunftCom\main\php\web\word\word as word_ui;
use Zukunft\ZukunftCom\test\php\const\files as test_files;
use Zukunft\ZukunftCom\test\php\const\formula_names;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;
use Zukunft\ZukunftCom\test\php\create\test_const;
use Zukunft\ZukunftCom\test\php\create\test_db_load;
use Zukunft\ZukunftCom\test\php\create\test_mappers;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;

include_once paths::MODEL_LOG . 'change_log.php';
include_once paths::MODEL_LOG . 'change_field.php';
include_once paths::MODEL_LOG . 'change_field_list.php';
include_once paths::MODEL_LOG . 'change_log_list.php';
include_once paths::MODEL_SYSTEM . 'job.php';
include_once html_paths::TYPES . 'type_lists.php';
include_once paths::SHARED_CONST . 'formulas.php';
include_once paths::SHARED_CONST . 'triples.php';
include_once paths::SHARED_CONST . 'views.php';
include_once paths::SHARED_CONST . 'words.php';
include_once test_paths::CONST . 'word_names.php';
include_once paths::SHARED_ENUM . 'change_fields.php';
include_once paths::EXPORT . 'phrase_data.php';
include_once paths::MODEL_FORMULA . 'formula_link_list.php';
include_once paths::MODEL_PHRASE . 'phrase.php';
include_once paths::SHARED_CONST . 'rest_ctrl.php';
include_once paths::SHARED . 'json_fields.php';

class api_tests
{
    // path
    const string OPEN_API_PATH = 'src/main/resources/openapi/zukunft_com_api.yaml';

    const string API_PATH = 'api/';
    const string PHP_DEFAULT_FILENAME = 'index.php';
    // a walk value of the phrase data api that names no walk, built from the field name like the real values
    const string UNKNOWN_PHRASE_DATA_WALK = 'pwx';
    // an export format value that names no format, built from the field name like the real values
    const string UNKNOWN_EXPORT_FORMAT = 'efo';
    // the answer of the pdf of the calculator editor: the http status codes, the start of a pdf file,
    // a token that is not the token of the session and a body that is no json
    const string HTTP_OK = '200';
    const string HTTP_BAD_REQUEST = '400';
    const string HTTP_FORBIDDEN = '403';
    // the status of a change that is not part of the session (controller::not_permitted)
    const string HTTP_UNAUTHORIZED = '401';
    // the path of a change without id, the start of one with an id and the path of a delete that passes the session check
    // and then ends without a change, because no word has the id 0
    const string WORD_PATH = url_var::API_PATH . rest_ctrl::WORD . '/';
    const string WORD_ID_PATH = self::WORD_PATH . url_var::PAR . url_var::ID . url_var::EQ;
    const string DELETE_NO_ID = self::WORD_ID_PATH . '0';
    // the id of a word that no database has
    const int UNKNOWN_WORD_ID = 2147483647;
    const string PDF_START = '%PDF-';
    const string WRONG_TOKEN = 'system_test_wrong_token';
    // a dummy pod secret that is not the pod secret of the .env (see server_guard::from_own_frontend)
    const string WRONG_POD_SECRET = 'system_test_wrong_pod_secret';
    const string NO_JSON = 'system test no json';


    /*
     * do it
     */

    /**
     * execute the API test using localhost
     * @param test_cleanup $t the test object that includes the test results collected until now
     * @return void
     */
    function run(test_cleanup $t): void
    {
        global $sys;
        $msg = new user_message();
        $msg_ui = new user_message_ui();

        // start the test section (ts)
        $ts = 'api ';
        $t->header($ts);

        // an admin may read any user via the api, so logged in as the admin the
        // system test user is returned as json and the call is not rejected
        $t->assert_api_get(user::class, users::SYSTEM_TEST_ID);
        $t->assert_api_get_by_text(user::class, users::SYSTEM_TEST_NAME);
        $t->assert_api_get_by_text(user::class, users::SYSTEM_TEST_EMAIL, url_var::EMAIL);
        // an anonymous visitor only gets an auto created ip user and must not be
        // able to read another user: the call from the own pod (like the frontend
        // that renders the user page title) gets only the core data without the
        // email, and the same call of an external visitor (marked by the forward
        // header) is rejected with 'not permitted'
        $t->assert_api_get_not_permitted(url_var::ID, users::SYSTEM_TEST_ID, users::SYSTEM_TEST_NAME, users::SYSTEM_TEST_EMAIL);
        $t->assert_api_get_not_permitted(url_var::NAME, users::SYSTEM_TEST_NAME, users::SYSTEM_TEST_NAME, users::SYSTEM_TEST_EMAIL);
        $t->assert_api_get_not_permitted(url_var::EMAIL, users::SYSTEM_TEST_EMAIL, users::SYSTEM_TEST_NAME, users::SYSTEM_TEST_EMAIL);
        $t->assert_api_get(word::class);
        $this->run_export($t, $ts);
        $this->run_export_views($t, $ts);
        $t->assert_api_get_by_text(word::class, word_names::MATH);
        $t->assert_api_get(verb::class);
        $t->assert_api_get_by_text(verb::class, verbs::NOT_SET_NAME);
        $t->assert_api_get(triple::class);
        //$t->assert_api_get_by_text(triple::class, triples::TN_READ);
        //$t->assert_api_get(phrase::class);
        $t->assert_api_get(value::class, values::PI_MATH_ID);
        $t->assert_api_get(group::class, groups::CH_2019_MIO);
        $t->assert_api_get(formula::class);
        $t->assert_api_get_by_text(formula::class, formula_names::SCALE_TO_SEC);
        $t->assert_api_get(view::class);
        $t->assert_api_get(view::class, 1, 1);
        $t->assert_api_get_by_text(view::class, views::START_NAME);
        $t->assert_api_get(component::class);
        $t->assert_api_get_by_text(component::class, components::WORD_NAME);
        $t->assert_api_get(source::class, sources::SIB_ID);
        $t->assert_api_get_by_text(source::class, sources::SIB);
        $t->assert_api_get(ref::class, refs::PI_ID);
        $t->assert_api_get(job::class);
        $t->assert_api_get_job_not_permitted();
        // negative: another user gets only the message
        $test_name = 'the job api does not send a job to a user who is neither the owner nor an admin';
        $job_url = THIS_URL . url_var::API_PATH . new library()->class_to_api_route(job::class);
        $job_par = [url_var::ID => 1, url_var::USER => users::SYSTEM_TEST_NORMAL_ID];
        $job_json = json_decode($t->api_call_timed(rest_ctrl::GET, $job_url, $job_par), true) ?? [];
        $t->assert($test_name, array_keys($job_json), [json_fields::MSG], $t::TIMEOUT_LIMIT_REST);
        $t->assert_api_get(phrase_type::class);
        $t->assert_api_get(language::class);
        $t->assert_api_get(language_form::class);


        $t->subheader($ts . 'api list');

        $t->assert_api_get_list(type_lists::class);
        $t->assert_api_get_list(word_list::class, [word_names::MATH_ID, word_names::CONST_ID, word_names::PI_ID]);
        $t->assert_api_get_list(word_list::class, word_names::MATH, url_var::PATTERN);
        // TODO Prio 1 review and add triple links to phrases
        $t->assert_api_get_list(phrase_list::class, [word_names::MATH_ID, word_names::CONST_ID, word_names::PI_ID, triple_names::MATH_CONST_ID * -1, triple_names::PI_ID * -1]);
        $t->assert_api_get_list(phrase_list::class, word_names::MATH, url_var::PATTERN);
        // the phrase select of e.g. the value add form sends the typed chars as the pattern and
        // lists the matching words and triples (see ui_select::phrase_matches), so the list of a
        // typed start is compared with a fixed list of a word and a triple
        $t->assert_api_get_list(phrase_list::class, word_names::MATH_PATTERN, url_var::PATTERN,
            'phrase_list_without_link_by_pattern_prefix');
        // before anything is typed the phrase select offers the base phrases, which the frontend
        // knows by name and id without an api call (see ui_select::phrase_preload and
        // phrase_list_ui::load_fallback), so the api answer for exactly these ids is compared with
        // a saved list to detect a seed change that would let the select offer a wrong phrase
        $base_ids = [];
        foreach (words::BASE_WORDS as $wrd_array) {
            $base_ids[] = $wrd_array[1];
        }
        foreach (triples::BASE_TRIPLES as $trp_array) {
            $base_ids[] = $trp_array[1] * -1;
        }
        $t->assert_api_get_list(phrase_list::class, $base_ids, url_var::ID_LST,
            'phrase_list_without_link_datalist');
        // the phrases used as the to side of the "is a" triples, each once, e.g. to define a word as one of them
        $up_par = [url_var::DIRECTION => foaf_direction::UP->value];
        $t->assert_api_get_list(phrase_list::class, verbs::IS_ID, url_var::VERB, '', false, $up_par);
        // the start view selects the related phrases of a system phrase by its code id, because the api sends the
        // names in the language of the page; compared by the names, because the related phrases change with the data
        $test_name = 'the phrase list api selects the related phrases of a code id';
        $both_par = [url_var::DIRECTION => foaf_direction::BOTH->value];
        $by_code_id = $t->assert_result_api_get_list(
            phrase_list::class, triples::SYSTEM_SORT_ORDER_CODE_ID, url_var::CODE_ID, $both_par);
        $t->assert_contains($test_name, array_column($by_code_id ?? [], json_fields::NAME),
            [triples::SYSTEM_SORT_ORDER_DEFAULT], $t::TIMEOUT_LIMIT_REST);
        // sorted, because the two answers are two database reads
        $test_name = '... the same as of the name';
        $by_name = $t->assert_result_api_get_list(
            phrase_list::class, triples::SYSTEM_SORT_ORDER, url_var::NAME, $both_par);
        $code_id_names = array_column($by_code_id ?? [], json_fields::NAME);
        sort($code_id_names);
        $name_names = array_column($by_name ?? [], json_fields::NAME);
        sort($name_names);
        $t->assert($test_name, $code_id_names, $name_names, $t::TIMEOUT_LIMIT_REST);
        // negative: the name is no code id
        $test_name = '... but none of the name as code id';
        $by_name_as_code_id = $t->assert_result_api_get_list(
            phrase_list::class, triples::SYSTEM_SORT_ORDER, url_var::CODE_ID, $both_par);
        $t->assert($test_name, array_column($by_name_as_code_id ?? [], json_fields::NAME), [], $t::TIMEOUT_LIMIT_REST);
        $t->assert_api_get_list(term_list::class, [word_names::MATH_ID, triple_names::MATH_CONST_ID * -1, verbs::NOT_SET_ID * 2, formula_names::SCALE_TO_SEC_ID * -2]);
        $t->assert_api_get_list(formula_list::class, [formula_names::SCALE_TO_SEC_ID]);
        // the phrases assigned to a formula e.g. "minute" of "scale minute to sec" for the formula page
        $t->assert_api_get_list(formula_link_list::class, [formula_names::SCALE_TO_SEC_ID], url_var::FORMULA);
        $t->assert_api_get_list(view_list::class, views::START_NAME, url_var::PATTERN);
        $t->assert_api_get_list(component_list::class, views::WORD_ADD_DETAIL_ID, url_var::VIEW);

        $t->assert_api_chg_list(word::class,word_names::MATH_ID);
        $t->assert_api_chg_list(word::class,word_names::MATH_ID, change_fields::FLD_WORD_NAME);

        // the admin dashboard of the own frontend gets the system log only for an admin
        $t->assert_api_sys_log_list_admin_only();

        // the use case phrase is selected by its name, because its id follows the import order
        $t->subheader($ts . 'phrase data');
        $test_name = 'the phrase data api names the requested phrase as the selection';
        $lib = new library();
        $phr = new phrase($t->usr1);
        $phr->load_by_name(triple_names::EXAMPLE_PV_INSTALLATION, $msg);
        $phd_url = THIS_URL . url_var::API_PATH . $lib->class_to_api_route(phrase_data::class);
        $phd_par = [url_var::ID => $phr->id(), url_var::PHRASE_DATA_WALK => url_var::PHRASE_DATA_WALK_FROM];
        $phd_txt = $t->api_call_timed(rest_ctrl::GET, $phd_url, $phd_par);
        $phd_json = json_decode($phd_txt, true) ?? [];
        $selection = $phd_json[json_fields::SELECTION] ?? [];
        $sel_name = $selection[0][json_fields::NAME] ?? '';
        $t->assert($test_name, $sel_name, triple_names::EXAMPLE_PV_INSTALLATION, $t::TIMEOUT_LIMIT_REST);
        // negative: an unknown walk is reported instead of answered with a guessed walk
        $test_name = '... but an unknown walk is reported with the walk';
        $phd_par = [url_var::ID => $phr->id(), url_var::PHRASE_DATA_WALK => self::UNKNOWN_PHRASE_DATA_WALK];
        $phd_txt = $t->api_call_timed(rest_ctrl::GET, $phd_url, $phd_par);
        $phd_json = json_decode($phd_txt, true) ?? [];
        $err_txt = $phd_json[json_fields::MSG] ?? '';
        $t->assert_text_contains($test_name, $err_txt, self::UNKNOWN_PHRASE_DATA_WALK, $t::TIMEOUT_LIMIT_REST);
        // the formula editor loads a phrase by its name; the private phrase of another user needs a write, so it is
        // tested with update_put_write_tests::run_private
        foreach ([word_names::MATH, triple_names::GLOBAL_PROBLEM] as $name) {
            $test_name = 'the phrase data api selects a phrase by the name ' . $name;
            $phd_txt = $t->api_call_timed(rest_ctrl::GET, $phd_url, [url_var::NAME => $name]);
            $phd_json = json_decode($phd_txt, true) ?? [];
            $sel_name = $phd_json[json_fields::SELECTION][0][json_fields::NAME] ?? '';
            $t->assert($test_name, $sel_name, $name, $t::TIMEOUT_LIMIT_REST);
        }
        $test_name = '... but an unknown name is reported with the name';
        $phd_txt = $t->api_call_timed(rest_ctrl::GET, $phd_url, [url_var::NAME => word_names::TEST_ADD_TO]);
        $phd_json = json_decode($phd_txt, true) ?? [];
        $err_txt = $phd_json[json_fields::MSG] ?? '';
        $t->assert_text_contains($test_name, $err_txt, word_names::TEST_ADD_TO, $t::TIMEOUT_LIMIT_REST);
        $test_name = '... and a list is no name, but is answered with a message';
        $phd_txt = $t->api_call_timed(rest_ctrl::GET, $phd_url, [url_var::NAME => [word_names::MATH]]);
        $phd_json = json_decode($phd_txt, true) ?? [];
        $t->assert($test_name, array_keys($phd_json), [json_fields::MSG], $t::TIMEOUT_LIMIT_REST);
        $msg->reset();
        // the session of the run may have expired, e.g. while the pod was asleep during the install of 2027-01-02
        $t->api_login_renew();
        $this->run_calculator_pdf($t, $ts);
        $this->run_session_check($t, $ts);
        $this->run_own_frontend($t, $ts);
        // $t->assert_rest(new word($usr, words::TN_READ));
        // TODO Prio 2 add value_list tests for prime, normal and big value tables
        // TODO Prio 2 add a test case for empty list, no key found, and more  values than the page size
        //$t->assert_api_get_list(value_list::class, values::PI_ID);
        // TODO Prio 2 add result_list tests
        // TODO Prio 2 add figure_list tests


        $t->subheader($ts . 'api config');

        $cfg = new config();
        $cfg->load($sys, $msg_ui);
        // loading the configuration triggers a REST api call, so a REST timeout is used to avoid a false timeout
        $test_name = 'the default configuration api message must at least contain the pod name';
        $t->assert($test_name, $cfg->get_by([words::POD, words::URL], $msg_ui), POD_NAME, $t::TIMEOUT_LIMIT_REST);

        $cfg_all = new config();
        $cfg_all->load($sys, $msg_ui, api::CONFIG_ALL);
        $test_name = 'there must be more configuration values than the frontend configuration values';
        // TODO Prio 2 activate
        //$t->assert_greater($test_name, $cfg->count(), $cfg_all->count());
        $test_name = 'the complete configuration api message must at least contain the pod name';
        // TODO Prio 2 activate
        //$t->assert($test_name, $cfg->get_by([words::POD, words::URL]), def::POD_NAME);

        // TODO Prio 2 get frontend configuration values and check if frontend and user config contains less values
        // TODO Prio 2 check if requesting an unknown config part returns an error message


        $t->subheader($ts . 'api frontend config');

        $cfg = new config();
        $cfg->load($sys, $msg_ui, api::CONFIG_FRONTEND);
        // loading the configuration triggers a REST api call, so a REST timeout is used to avoid a false timeout
        $test_name = 'at least one frontend configuration value must be loaded via api message';
        $t->assert_not($test_name, $cfg->count(), 0, $t::TIMEOUT_LIMIT_REST);
        $test_name = 'the frontend configuration must at least contain some user number format settings';
        // TODO Prio 2 activate
        // $t->assert($test_name, $cfg->get_by([words::USER, triples::NUMBER_FORMAT]), null);
        $test_name = 'the frontend configuration must at least contain the user settings for the decimal places';
        // TODO Prio 2 activate
        //$t->assert($test_name, $cfg->get_by([triples::NUMBER_FORMAT, triples::PERCENT_DECIMAL]), shared_config::DEFAULT_PERCENT_DECIMALS);
        $test_name = 'the frontend configuration should not contain the database block size settings';
        // TODO Prio 2 activate
        //$t->assert($test_name, $cfg->get_by([words::DATABASE, triples::BLOCK_SIZE]), null);


        $t->subheader($ts . 'api user config');

        $cfg = new config();
        $cfg->load($sys, $msg_ui, api::CONFIG_USER);
        // loading the configuration triggers a REST api call, so a REST timeout is used to avoid a false timeout
        $test_name = 'at least one frontend configuration value must be loaded via api message';
        $t->assert_not($test_name, $cfg->count(), 0, $t::TIMEOUT_LIMIT_REST);
        $test_name = 'the frontend configuration must at least contain some user number format settings';


        $t->subheader($ts . 'api id and name select');

        // load the frontend objects via api call
        // loading the frontend object via api triggers a REST api call, so a REST timeout is used
        $test_name = 'api id and name call of a word';
        $wrd_zh = new word_ui();
        $wrd_zh->load_by_name(word_names::ZH, $msg_ui);
        $wrd_zh->load_by_id($wrd_zh->id(), $msg_ui);
        $t->assert($test_name, $wrd_zh->name(), word_names::ZH, $t::TIMEOUT_LIMIT_REST);

        // loading the frontend object via api triggers a REST api call, so a REST timeout is used
        $test_name = 'api id and name call of a phrase';
        $phr_zh = new phrase_ui();
        $phr_zh->load_by_name(word_names::ZH, $msg_ui);
        $phr_zh->load_by_id($phr_zh->id(), $msg_ui);
        $t->assert($test_name, $phr_zh->name(), word_names::ZH, $t::TIMEOUT_LIMIT_REST);

    }

    /**
     * the export api of the phrases given by name with all related phrases as json and xml, and the csv of the
     * results of a formula, each compared with its fixture; the time and the requesting user of the export header
     * depend on the run (and on the admin login), so both are replaced by fixed values before the compare
     *
     * @param test_cleanup $t the test environment with the admin session of api_login
     * @param string $ts the name of the test section
     */
    private function run_export(test_cleanup $t, string $ts): void
    {
        $url = new html_base()->url_api(rest_ctrl::JSON);
        $t->subheader($ts . 'export');

        $test_name = 'the json export of a word with its related phrases';
        $par = [url_var::WORDS => word_names::PI];
        $json = json_decode($t->api_call_timed(rest_ctrl::GET, $url, $par), true) ?? [];
        $json[json_fields::TIME] = test_const::DUMMY_DATETIME;
        $json[json_fields::USER] = users::SYSTEM_TEST_NAME;
        // the export reads the related phrases, values, formulas and views like an import, so the import timeout is used
        $json_txt = library::json_for_humans($json);
        $t->assert_file($test_name, $json_txt, test_files::EXPORT_JSON_PI, test_files::JSON, '', $t::TIMEOUT_LIMIT_IMPORT);

        $test_name = 'the xml export of the same word';
        $par = [url_var::WORDS => word_names::PI, url_var::EXPORT_FORMAT => url_var::EXPORT_FORMAT_XML];
        $xml = $t->api_call_timed(rest_ctrl::GET, $url, $par);
        $xml = $this->with_fixed_xml_field($xml, json_fields::TIME, test_const::DUMMY_DATETIME);
        $xml = $this->with_fixed_xml_field($xml, json_fields::USER, users::SYSTEM_TEST_NAME);
        $t->assert_file($test_name, $xml, test_files::EXPORT_XML_PI, '', '', $t::TIMEOUT_LIMIT_IMPORT);

        $test_name = '... but without a phrase the message says that nothing is selected';
        $json = json_decode($t->api_call_timed(rest_ctrl::GET, $url, []), true) ?? [];
        $err_txt = $json[json_fields::MSG] ?? '';
        $t->assert_text_contains($test_name, $err_txt, msg_id::EXPORT_PHRASE_MISSING->text());

        $test_name = '... and an unknown format is named';
        $par = [url_var::WORDS => word_names::PI, url_var::EXPORT_FORMAT => self::UNKNOWN_EXPORT_FORMAT];
        $json = json_decode($t->api_call_timed(rest_ctrl::GET, $url, $par), true) ?? [];
        $err_txt = $json[json_fields::MSG] ?? '';
        $t->assert_text_contains($test_name, $err_txt, self::UNKNOWN_EXPORT_FORMAT);

        $test_name = 'the csv of the results of a formula';
        $par = [url_var::WORDS => formula_names::SCALE_TO_SEC, url_var::EXPORT_FORMAT => url_var::EXPORT_FORMAT_CSV];
        $csv = $t->api_call_timed(rest_ctrl::GET, $url, $par);
        $t->assert_file($test_name, $csv, test_files::EXPORT_CSV_SCALE_TO_SEC, test_files::CSV, '', $t::TIMEOUT_LIMIT_REST);

        $test_name = '... but a word is no formula';
        $par = [url_var::WORDS => word_names::PI, url_var::EXPORT_FORMAT => url_var::EXPORT_FORMAT_CSV];
        $json = json_decode($t->api_call_timed(rest_ctrl::GET, $url, $par), true) ?? [];
        $err_txt = $json[json_fields::MSG] ?? '';
        $t->assert_text_contains($test_name, $err_txt, word_names::PI);
    }

    /**
     * the export button of an export view gives the file of the selected phrase with its name and its format,
     * which selects the mime type of the download, via the export api
     *
     * @param test_cleanup $t the test environment with the admin session of api_login
     * @param string $ts the name of the test section
     */
    private function run_export_views(test_cleanup $t, string $ts): void
    {
        global $mtr;
        $lib = new library();
        $ui = new frontend('');
        $msg_ui = new user_message_ui();
        $t->subheader($ts . 'export views');

        $test_name = 'the json export view gives the file named by the phrase';
        $dto = new data_object_ui();
        $url = [url_var::MASK => views::EXPORT_JSON_ID, url_var::PHRASE => word_names::PI,
            url_var::EXPORT_FORMAT => url_var::EXPORT_FORMAT_JSON, url_var::EXPORT_FILE => url_var::TRUE];
        $ui->export_file($url, $msg_ui, $dto);
        $t->assert($test_name, $dto->download_name, word_names::PI, $t::TIMEOUT_LIMIT_IMPORT);
        $test_name = '... with the json mime type';
        $mime = rest_ctrl::EXPORT_MIME_TYPES[$dto->download_format] ?? '';
        $t->assert($test_name, $mime, rest_ctrl::EXPORT_MIME_TYPES[url_var::EXPORT_FORMAT_JSON]);
        $test_name = '... and the json of the phrase';
        $t->assert_text_contains($test_name, $dto->download, word_names::PI);
        $msg_ui->reset();

        $test_name = 'the xml export view gives the file named by the selection name';
        $dto = new data_object_ui();
        $url = [url_var::MASK => views::EXPORT_XML_ID, url_var::PHRASE => word_names::PI,
            url_var::NAME => word_names::MATH, url_var::EXPORT_FORMAT => url_var::EXPORT_FORMAT_XML,
            url_var::EXPORT_FILE => url_var::TRUE];
        $ui->export_file($url, $msg_ui, $dto);
        $t->assert($test_name, $dto->download_name, word_names::MATH, $t::TIMEOUT_LIMIT_IMPORT);
        $test_name = '... with the xml mime type';
        $mime = rest_ctrl::EXPORT_MIME_TYPES[$dto->download_format] ?? '';
        $t->assert($test_name, $mime, rest_ctrl::EXPORT_MIME_TYPES[url_var::EXPORT_FORMAT_XML]);
        $msg_ui->reset();

        $test_name = 'the csv export view gives the results of the formula';
        $dto = new data_object_ui();
        $url = [url_var::MASK => views::EXPORT_CSV_ID, url_var::PHRASE => formula_names::SCALE_TO_SEC,
            url_var::EXPORT_FORMAT => url_var::EXPORT_FORMAT_CSV, url_var::EXPORT_FILE => url_var::TRUE];
        $ui->export_file($url, $msg_ui, $dto);
        $t->assert_text_contains($test_name, $dto->download, formula_names::SCALE_TO_SEC, $t::TIMEOUT_LIMIT_REST);
        $test_name = '... with the csv mime type';
        $mime = rest_ctrl::EXPORT_MIME_TYPES[$dto->download_format] ?? '';
        $t->assert($test_name, $mime, rest_ctrl::EXPORT_MIME_TYPES[url_var::EXPORT_FORMAT_CSV]);
        $msg_ui->reset();

        $test_name = 'the export view without a phrase gives no file';
        $dto = new data_object_ui();
        $url = [url_var::MASK => views::EXPORT_JSON_ID, url_var::PHRASE => '',
            url_var::EXPORT_FORMAT => url_var::EXPORT_FORMAT_JSON, url_var::EXPORT_FILE => url_var::TRUE];
        $ui->export_file($url, $msg_ui, $dto);
        $t->assert($test_name, $dto->download, '', $t::TIMEOUT_LIMIT_REST);
        $test_name = '... but the message that nothing is selected';
        $t->assert_text_contains($test_name, $msg_ui->text(), msg_id::EXPORT_PHRASE_MISSING->text());
        $msg_ui->reset();

        $test_name = 'the ods export view has no format, so it gives no file';
        $dto = new data_object_ui();
        $url = [url_var::MASK => views::EXPORT_ODS_ID, url_var::PHRASE => word_names::PI,
            url_var::EXPORT_FILE => url_var::TRUE];
        $ui->export_file($url, $msg_ui, $dto);
        $t->assert($test_name, $dto->download, '');
        $test_name = '... but the message that the format is not available';
        $unknown_txt = $lib->msg_var_text([[msg_id::EXPORT_FORMAT_UNKNOWN, [msg_id::VAR_VALUE => '']]], $mtr);
        $t->assert($test_name, $msg_ui->text(), $unknown_txt);
        $msg_ui->reset();
    }

    /**
     * @param string $xml the xml of an export
     * @param string $field the json field of the export header e.g. the time of the export
     * @param string $value the fixed test value that replaces the value of the field
     * @return string the xml with the fixed value of the field
     */
    private function with_fixed_xml_field(string $xml, string $field, string $value): string
    {
        $pattern = '/<' . $field . '>[^<]*<\/' . $field . '>/';
        return preg_replace($pattern, '<' . $field . '>' . $value . '</' . $field . '>', $xml, 1);
    }

    /**
     * the pdf of the calculator editor is created only for a logged-in user with the token of the session
     * and only from json, because the entry point creates a pdf for any posted page data
     *
     * @param test_cleanup $t the test environment with the admin session of api_login
     * @param string $ts the name of the test section
     */
    private function run_calculator_pdf(test_cleanup $t, string $ts): void
    {
        $t->subheader($ts . 'calculator pdf');
        $token = $t->api_session_token();
        if ($token == '') {
            // the admin login may time out during a full run (see test_base::login_admin_cookie)
            $t->dsp_warning('the calculator pdf tests are skipped, because the admin login has not been possible');
        } else {
            $url = THIS_URL . api::CALCULATOR_PDF_SCRIPT;
            $pv_json = file_get_contents(test_files::PHRASE_DATA_PV_INSTALL);
            $test_name = 'the pdf of the calculator editor is created from the posted data of the page';
            // curl waits as long as the assert allows the pdf, so that the pdf is complete before the requests below
            [$status, $answer] = $t->post_with_session($url, $pv_json, $token, $t::TIMEOUT_LIMIT_IMPORT);
            $t->assert($test_name, $status, self::HTTP_OK, $t::TIMEOUT_LIMIT_IMPORT);
            $t->assert_text_starts($test_name, $answer, self::PDF_START);
            // negative: a request without the token of the session could come from another site
            $test_name = '... but not without the token of the session';
            [$status, $answer] = $t->post_with_session($url, $pv_json, '');
            $t->assert($test_name, $status, self::HTTP_FORBIDDEN);
            $t->assert($test_name, $answer, msg_id::CALCULATOR_DEFINITION_NO_LOGIN->text());
            $test_name = '... and not with another token';
            [$status] = $t->post_with_session($url, $pv_json, self::WRONG_TOKEN);
            $t->assert($test_name, $status, self::HTTP_FORBIDDEN);
            $test_name = '... and not from a body that is no json';
            [$status, $answer] = $t->post_with_session($url, self::NO_JSON, $token);
            $t->assert($test_name, $status, self::HTTP_BAD_REQUEST);
            $t->assert($test_name, $answer, msg_id::CALCULATOR_DEFINITION_NO_JSON->text());
        }
    }

    /**
     * a change of the api is done only within a session that the pod has created before, e.g. by the login of a gui:
     * every api request starts a session, so a request without the cookie of a session gets a new one, whose token
     * the request cannot know (server_guard::csrf_token_valid); a read stays possible without a session, because the
     * data of a pod is public
     *
     * @param test_cleanup $t the test environment with the admin session of api_login
     * @param string $ts the name of the test section
     */
    private function run_session_check(test_cleanup $t, string $ts): void
    {
        $t->subheader($ts . 'session check');
        $token = $t->api_session_token();
        if ($token == '') {
            // the admin login may time out during a full run (see test_base::login_admin_cookie)
            $t->dsp_warning('the session check tests are skipped, because the admin login has not been possible');
        } else {
            // the delete of the id 0 changes nothing also if it passes the session check
            $url = THIS_URL . self::DELETE_NO_ID;
            $refused_txt = msg_id::CHANGE_BLOCKED_SESSION_TOKEN->text();
            $test_name = 'an api change without a session is refused';
            [$status] = $t->delete_with_session($url, '', false);
            $t->assert($test_name, $status, self::HTTP_UNAUTHORIZED);
            $test_name = '... also with a token of another session';
            [$status] = $t->delete_with_session($url, $token, false);
            $t->assert($test_name, $status, self::HTTP_UNAUTHORIZED);
            $test_name = '... and within the session but without its token';
            [$status, $answer] = $t->delete_with_session($url, '');
            $t->assert($test_name, $status, self::HTTP_UNAUTHORIZED);
            $t->assert_text_contains($test_name, $answer, $refused_txt);
            $test_name = '... and within the session with another token';
            [$status, $answer] = $t->delete_with_session($url, self::WRONG_TOKEN);
            $t->assert_text_contains($test_name, $answer, $refused_txt);
            // positive: within the session and with its token the change passes the session check
            $test_name = 'an api change within the session and with its token passes the session check';
            [$status, $answer] = $t->delete_with_session($url, $token);
            $t->assert_text_not_contains($test_name, $answer, $refused_txt);
            $t->assert_text_contains($test_name, $answer, rest_ctrl::WORD . ' id is missing');
            // negative: a delete without a number as id is refused with a message and not with an empty answer
            $test_name = '... but a delete without an id is refused';
            [$status, $answer] = $t->delete_with_session(THIS_URL . self::WORD_PATH, $token);
            $t->assert($test_name, $status, self::HTTP_BAD_REQUEST);
            $t->assert_text_contains($test_name, $answer, rest_ctrl::WORD . ' id is missing');
            $test_name = '... and also with a text as id';
            $txt_url = THIS_URL . self::WORD_ID_PATH . word_names::MATH;
            [$status, $answer] = $t->delete_with_session($txt_url, $token);
            $t->assert($test_name, $status, self::HTTP_BAD_REQUEST);
            $t->assert_text_contains($test_name, $answer, rest_ctrl::WORD . ' id is missing');
            // the update reads the id from the url too; without a name in the body no word can be added by mistake
            $test_name = 'the update of a word that does not exist names the id of the url';
            $answer = $t->api_call_timed(rest_ctrl::PUT, THIS_URL . self::WORD_ID_PATH . self::UNKNOWN_WORD_ID, []);
            $t->assert_text_contains($test_name, $answer, (string)self::UNKNOWN_WORD_ID, $t::TIMEOUT_LIMIT_REST);
            $test_name = '... but an update without an id is refused';
            $answer = $t->api_call_timed(rest_ctrl::PUT, THIS_URL . self::WORD_PATH, []);
            $t->assert_text_contains($test_name, $answer, rest_ctrl::WORD . ' id is missing', $t::TIMEOUT_LIMIT_REST);
            $test_name = '... and also with a text as id';
            $answer = $t->api_call_timed(rest_ctrl::PUT, $txt_url, []);
            $t->assert_text_contains($test_name, $answer, rest_ctrl::WORD . ' id is missing', $t::TIMEOUT_LIMIT_REST);
        }
    }

    /**
     * the own frontend calls the api from the ip of the pod without the session of the visitor: such a call reads the
     * configuration and the types as the anonymous user of the ip, also if the pod does not allow the changes of an ip
     * user, and only with the pod secret of the .env it acts for the visitor that it names
     * (docs/llm/dev-log/2026-12-10_pod_secret.md)
     *
     * @param test_cleanup $t the test environment
     * @param string $ts the name of the test section
     */
    private function run_own_frontend(test_cleanup $t, string $ts): void
    {
        $t->subheader($ts . 'own frontend');
        $lib = new library();
        $html = new html_base();

        $test_name = 'the frontend configuration answers a call of the own pod without session';
        $cfg_url = $html->url_api($lib->class_to_api_route(config::class))
            . url_var::PAR . url_var::CONFIG_PART . url_var::EQ . api::CONFIG_FRONTEND;
        [$status] = $t->get_without_session($cfg_url);
        $t->assert($test_name, $status, self::HTTP_OK, $t::TIMEOUT_LIMIT_REST);
        $test_name = '... and so do the types';
        [$status] = $t->get_without_session($html->url_api($lib->class_to_api_route(type_lists::class)));
        $t->assert($test_name, $status, self::HTTP_OK, $t::TIMEOUT_LIMIT_REST);

        // the user api sends the email only to the user himself, so the answer shows for whom the api acts
        $usr_url = $html->url_api($lib->class_to_api_route(user::class))
            . url_var::PAR . url_var::ID . url_var::EQ . users::SYSTEM_TEST_ID;
        // the delete of the id 0 changes nothing also if it passes the session check (see run_session_check)
        $del_url = THIS_URL . self::DELETE_NO_ID;
        // negative: without the pod secret of the .env a call cannot name the visitor
        $test_name = 'a call with another pod secret does not act for the visitor that it names';
        // the headers for the user url are also those of the delete url, because both are on this pod
        $headers = rest_call::frontend_headers($usr_url, self::WRONG_POD_SECRET, users::SYSTEM_TEST_ID);
        [, $answer] = $t->get_without_session($usr_url, $headers);
        $t->assert_text_not_contains($test_name, $answer, users::SYSTEM_TEST_EMAIL, $t::TIMEOUT_LIMIT_REST);
        $test_name = '... and its change is refused without session';
        [$status] = $t->delete_with_session($del_url, '', false, $headers);
        $t->assert($test_name, $status, self::HTTP_UNAUTHORIZED, $t::TIMEOUT_LIMIT_REST);
        if (POD_SECRET == '') {
            $t->dsp_warning('the api calls of the own frontend as the visitor are not tested, because the .env of this pod has no ' . ENV_POD_SECRET);
        } else {
            $test_name = 'a call with the pod secret acts for the visitor that the own frontend names';
            $headers = rest_call::frontend_headers($usr_url, POD_SECRET, users::SYSTEM_TEST_ID);
            [, $answer] = $t->get_without_session($usr_url, $headers);
            $t->assert_text_contains($test_name, $answer, users::SYSTEM_TEST_EMAIL, $t::TIMEOUT_LIMIT_REST);
            $test_name = '... and its change passes the session check, which the frontend has done for the visitor';
            [, $answer] = $t->delete_with_session($del_url, '', false, $headers);
            // the message of the api after the check, so that an answer of the web server does not pass
            $t->assert_text_contains($test_name, $answer, rest_ctrl::WORD . ' id is missing', $t::TIMEOUT_LIMIT_REST);
        }
    }

    /**
     * test the database update function via simulated api calls of all standard user sandbox objects
     * @param test_cleanup $t object with the main test functions
     * @return void
     */
    function test_api_write_no_rest_all(test_cleanup $t): void
    {
        $t_db = new test_db_load($t);
        $t_map = new test_mappers($t);
        $msg = new user_message();
        foreach (def::MAIN_CLASSES as $class) {
            $obj = $t_map->class_to_filled_object($class);
            switch ($obj::class) {
                case word::class:
                    $this->test_api_write_no_rest($obj, $t_db->word_put_json($msg), $t_db->word_post_json($msg), $t);
                    break;
                case source::class:
                    $this->test_api_write_no_rest($obj, $t_db->source_put_json($msg), $t_db->source_post_json($msg), $t);
                    break;
                default:
                    // TODO Prio 1 add all missing objects
                    log_info('api write test not yet defined for ' . $obj::class);
            }

        }
    }

    /**
     * test the database update function via real api calls for all user sandbox objects
     * @param test_cleanup $t object with the main test functions
     * @return void
     */
    function test_api_write_all(test_cleanup $t): void
    {
        $t_db = new test_db_load($t);
        $msg = new user_message();
        $this->test_api_write(word::class, $t_db->word_put_json($msg), $t_db->word_post_json($msg), $t);
        $this->test_api_write(source::class, $t_db->source_put_json($msg), $t_db->source_post_json($msg), $t);
    }

    /**
     * test the database update function via simulated api calls for one user sandbox object
     * @param sandbox $sbx the sandbox object that should be tested
     * @param array $add_data the json that should be used to create the user sandbox object
     * @param array $upd_data the json that should be used to update the user sandbox object
     * @param test_cleanup $t object with the main test functions
     * @return void
     */
    function test_api_write_no_rest(sandbox $sbx, array $add_data, array $upd_data, test_cleanup $t): void
    {
        $msg = new user_message();
        // create a new object via api call and remember the id
        $id = $t->assert_api_no_rest($sbx, 0, $add_data, $msg);
        // check if the object has been created
        // the id is ignored in the compare because it depends on the number of rows in the database that cannot be controlled by the test
        $t->assert_api_get($sbx::class, $id, 0, $add_data, true);
        // update the previous created test object
        $id = $t->assert_api_no_rest($sbx, $id, $upd_data, $msg);
        // remove the previous created test object
        $t->assert_api_del_no_rest($sbx::class, $id);
        // check the previous created test object really has been removed
        //$t->assert_api_get($class, $id, $data, true);
    }

    /**
     * test the database update function via real api calls for one user sandbox object
     * @param string $class the class name of the object to test
     * @param array $add_data the json that should be used to create the user sandbox object
     * @param array $upd_data the json that should be used to update the user sandbox object
     * @param test_cleanup $t object with the main test functions
     * @return void
     */
    function test_api_write(
        string $class,
        array $add_data,
        array $upd_data,
        test_cleanup $t
    ): void
    {
        // create a new source via api call
        // e.g. curl -i -X PUT -H 'Content-Type: application/json' -d '{"pod":"zukunft.com","type":"source",user_db::FLD_ID:2,"user":"zukunft.com system test","version":"0.0.3","timestamp":"2023-01-23T00:07:23+01:00","body":{"id":0,"name":"System Test Source API added","description":"System Test Source Description API","type_id":4,"url":"https:\/\/api.zukunft.com\/"}}' http://localhost/api/source/
        $id = $t->assert_api_put($class, $t, $add_data, true);
        if ($id != 0) {
            // check if the source has been created
            $t->assert_api_get($class, $id, 0, $add_data, true);
            //$t->assert_api_post(source::class);
            $t->assert_api_del($class, $id);
        } else {
            $lib = new library();
            log_err($class . ' cannot be added via PU API call with ' . $lib->dsp_array($add_data));
        }
    }

    /*
     * TODO Prio 2
     * add the word type "key"
     * "key" forces the creation of an internal value table
     *
     * add key word test
     * assume
     * ABB (company),Employees, 2021: 15'000
     * ABBN (Ticker),Employees, 2021: 15'100
     *
     *
     * ABBN (Ticker) is ABB (company)
     * -> ask the user which value to use for Employees, 2021
     * -> until the user has closed the open task 15'000 is used
     *
     * if Ticker is defined as a key for companies
     * -> create a normal table with a unique key
     * -> and fields like Employees (of a company)
     *
     * the advantage compared to a classic table setup is
     * that a smooth creation and reverse is supported
     * to move the data from the word based setup to the table based setup
     * a batch job is created and once it is finished the alternative
     * access method is used
     *
     * define ISIN as a key
     * -> street number is move to new table, but not company
     *
     */

    /**
     * check if the main parts of the openapi definition matches the code
     *
     * @param test_cleanup $t
     * @return void
     */
    function run_openapi_test(test_cleanup $t): void
    {

        // init
        $t->name = 'api->';

        // start the test section (ts)
        $ts = 'unit open API definition versus the code ';
        $t->header($ts);

        $test_name = 'check if a controller for each api tag exists';
        $result = '';
        $open_api_filename = ROOT_PATH . self::OPEN_API_PATH;
        $api_def = yaml_parse_file($open_api_filename);
        if ($api_def == null) {
            log_err('OpenAPI file ' . $open_api_filename . ' missing');
        } else {
            $tags = $api_def['tags'];
            foreach ($tags as $tag) {
                $paths = $t->get_paths_of_tag($tag['name'], $api_def);
                foreach ($paths as $path) {
                    // check if at least some controller code exists for each tag
                    $filename = ROOT_PATH . self::API_PATH . $path . '/' . self::PHP_DEFAULT_FILENAME;
                    $ctrl_code = file_get_contents($filename);
                    if ($ctrl_code == null or $ctrl_code == '') {
                        if ($result != '') {
                            $result .= ', ';
                        }
                        $result .= 'api for ' . $path . ' missing';
                    }
                }
            }
        }
        $target = '';
        $t->assert($test_name, $result, $target);

        // TODO Prio 2 $test_name = 'check if an api tag for each controller exists';

        // the openapi internal consistency is checked via the online swagger test
    }

}