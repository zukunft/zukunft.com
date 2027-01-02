<?php

/*

    test/unit/html.php - unit testing of the html code generating functions
    ------------------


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

namespace Zukunft\ZukunftCom\test\php\unit_ui;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;
use Zukunft\ZukunftCom\main\php\shared\api;
use Zukunft\ZukunftCom\main\php\shared\const\rest_ctrl;
use Zukunft\ZukunftCom\main\php\shared\group_id_url;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\helper\api_status;
use Zukunft\ZukunftCom\main\php\shared\helper\Config;
use Zukunft\ZukunftCom\main\php\shared\helper\Translator;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\value\value_list as value_list_ui;
use Zukunft\ZukunftCom\main\php\web\sandbox\db_object as db_object_ui;
use Zukunft\ZukunftCom\main\php\web\system\job as job_ui;
use Zukunft\ZukunftCom\main\php\web\system\sys_log as sys_log_ui;
use Zukunft\ZukunftCom\main\php\web\system\sys_log_list as sys_log_list_ui;
use Zukunft\ZukunftCom\main\php\web\const\paths as html_paths;
use Zukunft\ZukunftCom\test\php\const\paths as test_paths;

include_once paths::API_OBJECT . 'controller.php';
include_once paths::SHARED_HELPER . 'api_status.php';
include_once paths::SHARED_TYPES . 'component_types.php';
include_once paths::SHARED_TYPES . 'formula_types.php';
include_once paths::SHARED_TYPES . 'system_time_type.php';
include_once paths::SHARED_TYPES . 'ref_types.php';
include_once paths::SHARED_TYPES . 'view_styles.php';
include_once paths::SHARED_CONST . 'refs.php';
include_once paths::SHARED_CONST . 'views.php';
include_once paths::SHARED_CONST . 'rest_ctrl.php';
include_once paths::SHARED_HELPER . 'Config.php';
include_once html_paths::VALUE . 'value_list.php';
include_once html_paths::SANDBOX . 'db_object.php';
include_once html_paths::SYSTEM . 'job.php';
include_once html_paths::SYSTEM . 'sys_log.php';
include_once html_paths::SYSTEM . 'sys_log_list.php';
include_once html_paths::COMPONENT . 'component_exe.php';
include_once html_paths::EXECUTE . 'ui_list.php';
include_once html_paths::EXECUTE . 'calculator_report.php';
include_once html_paths::HTML . 'html_selector.php';
include_once html_paths::HTML . 'button.php';
include_once html_paths::HTML . 'pdf_writer.php';
include_once html_paths::HTML . 'pinned_pages.php';
include_once html_paths::PHRASE . 'phrase.php';
include_once html_paths::PHRASE . 'phrase_data.php';
include_once html_paths::RESULT . 'result_list.php';
include_once html_paths::VERB . 'verb_list.php';
include_once html_paths::VIEW . 'view.php';
include_once test_paths::CREATE . 'test_users.php';
include_once test_paths::UNIT . 'language_tests.php';
include_once paths::SHARED_ENUM . 'languages.php';
include_once paths::SHARED_ENUM . 'messages.php';
include_once paths::SHARED_ENUM . 'table_orders.php';
include_once paths::SHARED_TYPES . 'verbs.php';

use Zukunft\ZukunftCom\main\php\api\controller;
use Zukunft\ZukunftCom\main\php\cfg\component\component;
use Zukunft\ZukunftCom\main\php\cfg\group\group;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\cfg\result\result;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb_list;
use Zukunft\ZukunftCom\main\php\web\formula\formula;
use Zukunft\ZukunftCom\main\php\web\frontend;
use Zukunft\ZukunftCom\main\php\web\helper\config as config_ui;
use Zukunft\ZukunftCom\main\php\web\helper\data_object;
use Zukunft\ZukunftCom\main\php\web\helper\url_mapper;
use Zukunft\ZukunftCom\main\php\web\html\button;
use Zukunft\ZukunftCom\main\php\web\ref\source;
use Zukunft\ZukunftCom\main\php\web\user\user_message as user_message_ui;
use Zukunft\ZukunftCom\main\php\web\verb\verb_list as verb_list_ui;
use Zukunft\ZukunftCom\main\php\web\component\component_exe as component_ui;
use Zukunft\ZukunftCom\main\php\web\component\execute\calculator_report;
use Zukunft\ZukunftCom\main\php\web\component\execute\system_form;
use Zukunft\ZukunftCom\main\php\web\component\execute\system_page;
use Zukunft\ZukunftCom\main\php\web\component\execute\ui_base;
use Zukunft\ZukunftCom\main\php\web\component\execute\ui_list;
use Zukunft\ZukunftCom\main\php\web\const\icons;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\html\markdown;
use Zukunft\ZukunftCom\main\php\web\html\pinned_pages;
use Zukunft\ZukunftCom\main\php\web\html\pdf_writer;
use Zukunft\ZukunftCom\main\php\web\html\rest_call;
use Zukunft\ZukunftCom\main\php\web\formula\formula_list as formula_list_ui;
use Zukunft\ZukunftCom\main\php\web\types\type_lists;
use Zukunft\ZukunftCom\main\php\web\html\styles;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase as phrase_ui;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase_data as phrase_data_ui;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase_list as phrase_list_ui;
use Zukunft\ZukunftCom\main\php\web\result\result as result_ui;
use Zukunft\ZukunftCom\main\php\web\result\result_list as result_list_ui;
use Zukunft\ZukunftCom\main\php\web\user\user as user_ui;
use Zukunft\ZukunftCom\main\php\web\value\value as value_ui;
use Zukunft\ZukunftCom\main\php\web\verb\verb as verb_ui;
use Zukunft\ZukunftCom\main\php\web\view\view as view_ui;
use Zukunft\ZukunftCom\main\php\web\word\word;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\const\components;
use Zukunft\ZukunftCom\main\php\shared\const\files as files_shared;
use Zukunft\ZukunftCom\main\php\shared\const\refs;
use Zukunft\ZukunftCom\main\php\shared\const\triples;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\const\values;
use Zukunft\ZukunftCom\main\php\shared\const\def;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\enum\sys_log_levels;
use Zukunft\ZukunftCom\main\php\shared\enum\table_orders;
use Zukunft\ZukunftCom\main\php\shared\enum\user_profiles;
use Zukunft\ZukunftCom\main\php\shared\types\component_types;
use Zukunft\ZukunftCom\main\php\shared\types\system_time_type;
use Zukunft\ZukunftCom\main\php\shared\types\api_types;
use Zukunft\ZukunftCom\main\php\shared\types\component_types as comp_type_shared;
use Zukunft\ZukunftCom\main\php\shared\types\formula_types;
use Zukunft\ZukunftCom\main\php\shared\types\ref_types;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\main\php\shared\types\view_styles;
use Zukunft\ZukunftCom\test\php\const\files as test_files;
use Zukunft\ZukunftCom\test\php\const\formula_names;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;
use Zukunft\ZukunftCom\test\php\create\test_const;
use Zukunft\ZukunftCom\test\php\create\test_formulas;
use Zukunft\ZukunftCom\test\php\create\test_mappers;
use Zukunft\ZukunftCom\test\php\create\test_phrases;
use Zukunft\ZukunftCom\test\php\create\test_sources;
use Zukunft\ZukunftCom\test\php\create\test_users;
use Zukunft\ZukunftCom\test\php\create\test_values;
use Zukunft\ZukunftCom\test\php\create\test_views;
use Zukunft\ZukunftCom\test\php\create\test_words;
use Zukunft\ZukunftCom\test\php\unit\language_tests;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;
use ReflectionClass;

class base_ui_tests
{
    // the German static start page, which the footer link "Deutsch" of index.html opens
    const string START_PAGE_FILE_DE = 'index_de.html';
    // the start of the name of each step const of the page creation in ui_list e.g. STEP_CALC_PAGE_CHECK
    const string STEP_CONST_PREFIX = 'STEP_';
    // the text of the pdf whose output names its progress to the test log
    const string PROGRESS_PDF_TEXT = 'progress of the pdf output';
    // a pinned view of the English and the German start page with its German name, its tooltip and its description of
    // one language only and its name in Italian, which it does not list
    const string PIN_LANGUAGES = languages::DEFAULT . ', ' . languages::TRANSLATE;
    const string PIN_NAME_DE = 'Rechner';
    const string PIN_NAME_IT = 'Calcolatore';
    const string PIN_TOOLTIP = 'calculate with words';
    const string PIN_DESCRIPTION = 'calculate the numbers of a phrase with its formulas';
    // the url name of a second pinned view of the German start page e.g. of the NPP vote
    const string PIN_URL_NAME_DE = 'akw';
    // the texts of the English static start page that the test run keeps and two of their German translations
    const string START_PAGE_TITLE = 'zukunft.com - calc with words';
    const string START_PAGE_SEARCH = 'Search';
    const string START_PAGE_SEARCH_DE = 'Suchen';
    const string START_PAGE_LOGIN = 'login';
    const string START_PAGE_LOGIN_DE = 'Anmelden';
    // the title of the world icon of the start page, which has no text, e.g. title_language_select of de.yaml
    const string START_PAGE_LANGUAGES = 'Select language';
    const string START_PAGE_LANGUAGES_DE = 'Sprache auswählen';
    const string START_PAGE_LICENCE = 'Licence unless otherwise stated and the';
    // the home page that the logo links to as config.yaml sets it and a url with a script that must not be linked
    const string LOGO_URL_START_PAGE = '/index.html';
    const string LOGO_URL_SCRIPT = 'javascript:alert(1)';
    // a script url with a tab or a control char that a browser ignores and the urls that stay links
    const array LINK_URLS_SCRIPT = ["java\tscript:alert(1)", "\x01javascript:alert(1)", self::LOGO_URL_SCRIPT];
    // the warning of the system log for the first and the last url of LINK_URLS_SCRIPT
    const string BLOCKED_LINK_TAB_TEXT = 'link to "java\tscript:alert(1)" is blocked due to the unexpected url scheme';
    const string BLOCKED_LINK_TEXT = 'link to "javascript:alert(1)" is blocked due to the unexpected url scheme';
    const array LINK_URLS_ALLOWED = ['https://www.zukunft.com/', '/x?a=b:c', 'mailto:user@example.com'];
    const string LINK_NAME = 'link name';
    // a markdown image whose alt text tries to end the alt attribute, direct or by a code span
    const string IMG_ALT_QUOTE = '![x" onerror="alert(1)](server_structure.svg)';
    const string IMG_ALT_QUOTE_HTML = 'alt="x&quot; onerror=&quot;alert(1)"';
    const string IMG_ALT_CODE_QUOTE = '![`x" onerror="alert(1)`](server_structure.svg)';
    // the German translation of the document overview and a document without a translation, for the docs.csv tests
    const string DOC_CONCEPT_DE = 'konzept_de';
    const string DOC_WITHOUT_TRANSLATION = 'install';
    // the title of faq_de.md and of the document without a translation as the docs page shows them
    const string DOC_FAQ_HEADING_DE = '<h1 id="häufige-fragen">';
    const string DOC_WITHOUT_TRANSLATION_HEADING = '<h1 id="installation">';
    const string LANGUAGE_DE = 'de';
    // names of http/docs.php that must not read a file, because they would point outside the files of /docs/
    const string DOC_ABSOLUTE = '/etc/passwd';
    const string DOC_SUB_FOLDER = 'llm/coding';
    const string DOC_BACKSLASH = '..\\README';
    const string DOC_NULL_BYTE = "faq\0";
    const string DOC_UPPER_CASE = 'FAQ';
    // a file outside /docs/ that a path of /docs/ reaches by ".."
    const string DOC_OUTSIDE = '..' . DIRECTORY_SEPARATOR . 'README.md';
    // the start of an api request and the response time target, from which its status lines are timed
    const float STATUS_START_SEC = 10.0;
    const float STATUS_AFTER_SEC = 1.0;
    // a name with the chemical formula CO2, its html with the digit lowered and a joined name without a chemical formula
    const string CHEMICAL_NAME = word_names::CO2 . '-eq';
    const string CHEMICAL_HTML = 'CO<sub>2</sub>-eq';
    const string CHEMICAL_JOINED = word_names::CO2 . 'eq';
    // no real session token
    const string DUMMY_TOKEN = 'dummy token of the unit test';
    // no real password; with quotes that must not end the value attribute
    const string DUMMY_PASSWORD = 'dummy "password"';
    // the block of the .htaccess that allows the files without extension by their names, the type that it gives them
    // and the type of an html page; a block without the type for the negative test
    const string HTACCESS_NAMES_BLOCK = '/<FilesMatch "\^\([^)]*\)\$">(.*?)<\/FilesMatch>/s';
    const string HTACCESS_FORCE_TYPE = '/^\s*ForceType\s+(\S+)/m';
    const string HTML_TYPE = 'text/html';
    const string SAMPLE_HTACCESS_NO_TYPE = "<FilesMatch \"^(settings)$\">\n    Require all granted\n</FilesMatch>\n";

    function run(test_cleanup $t): void
    {
        global $mtr;
        global $sys;
        global $ui_sys;

        $lib = new library();
        $html = new html_base();
        $t_wrd = new test_words($t);
        $t_phr = new test_phrases($t);
        $t_src = new test_sources($t);
        $t_frm = new test_formulas($t);
        $t_msk = new test_views($t);
        $msg = new user_message();
        $msg_ui = new user_message_ui();

        // start the test section (ts)
        $ts = 'unit ui html base ';
        $t->header($ts);

        $t->subheader($ts . 'cached page routing');

        // a view-only request is cached by the canonical view and object key
        $ui = new frontend();
        $test_name = 'a view-only request is cached by the view and object key';
        $url_array = [url_var::MASK => views::WORD_ID, url_var::ID => 2];
        $t->assert($test_name, $ui->url_cache_key($url_array), 'm=' . views::WORD_ID . '&id=2');

        // the language is part of the cache key if set
        $test_name = 'the language is part of the cache key';
        $url_array = [url_var::MASK => views::WORD_ID, url_var::ID => 2, url_var::LANGUAGE => 'de'];
        $t->assert($test_name, $ui->url_cache_key($url_array), 'm=' . views::WORD_ID . '&id=2&' . url_var::LANGUAGE . '=de');

        // the user page names its user by user_to_edit (see url_var::id_var), so both urls share one cached page
        $test_name = 'the user page is cached by the user to edit';
        $url_array = [url_var::MASK => views::USER_ID, url_var::USER_TO_EDIT => users::SYSTEM_TEST_NORMAL_ID];
        $usr_key = 'm=' . views::USER_ID . '&id=' . users::SYSTEM_TEST_NORMAL_ID;
        $t->assert($test_name, $ui->url_cache_key($url_array), $usr_key);
        $test_name = '... like by the id of an old link';
        $url_array = [url_var::MASK => views::USER_ID, url_var::ID => users::SYSTEM_TEST_NORMAL_ID];
        $t->assert($test_name, $ui->url_cache_key($url_array), $usr_key);
        $test_name = 'the user to edit does not select the object of another view';
        $url_array = [url_var::MASK => views::WORD_ID, url_var::ID => 2, url_var::USER_TO_EDIT => users::SYSTEM_TEST_NORMAL_ID];
        $t->assert($test_name, $ui->url_cache_key($url_array), 'm=' . views::WORD_ID . '&id=2');
        $test_name = 'the logged-in user of a shared link is ignored for the cache key';
        $url_array = [url_var::MASK => views::WORD_ID, url_var::ID => 2, url_var::USER => users::SYSTEM_TEST_NORMAL_ID];
        $t->assert($test_name, $ui->url_cache_key($url_array), 'm=' . views::WORD_ID . '&id=2');

        // the page of a logged in user is personal (the user name, the black add and edit icons and
        // the user values), so it is cached per user: the session user, not the user of the url,
        // names the page, so the personal page is never handed to somebody else
        $test_name = 'the page of a logged in user is cached under the id of that user';
        $url_array = [url_var::MASK => views::WORD_ID, url_var::ID => 2];
        $t->assert($test_name, $ui->url_cache_key($url_array, users::SYSTEM_TEST_NORMAL_ID),
            'm=' . views::WORD_ID . '&id=2&' . url_var::USER . '=' . users::SYSTEM_TEST_NORMAL_ID);
        $test_name = '... and the page of a request without login names no user';
        $t->assert($test_name, $ui->url_cache_key($url_array), 'm=' . views::WORD_ID . '&id=2');
        $test_name = '... so the two users of one url have two cached pages';
        $t->assert_false($test_name, $ui->url_cache_key($url_array, users::SYSTEM_TEST_NORMAL_ID)
            == $ui->url_cache_key($url_array, users::SYSTEM_TEST_ID));
        $test_name = 'a request that is never cached is not cached for a logged in user either';
        $chg_url = [url_var::MASK => views::WORD_ADD_DETAIL_ID, url_var::ID => 2];
        $t->assert($test_name, $ui->url_cache_key($chg_url, users::SYSTEM_TEST_NORMAL_ID), '');

        // a request of a view that changes data is never cached
        $test_name = 'a change mask request is not cached';
        $url_array = [url_var::MASK => views::WORD_ADD_DETAIL_ID, url_var::ID => 2];
        $t->assert($test_name, $ui->url_cache_key($url_array), '');

        // the admin dashboard shows the live state of the pod, so it is always created again
        $test_name = 'the admin dashboard is not cached';
        $url_array = [url_var::MASK => views::ADMIN_MAIN_ID];
        $t->assert($test_name, $ui->url_cache_key($url_array, users::SYSTEM_TEST_ID), '');
        // negative: another system view is still cached
        $test_name = '... but the settings page is cached';
        $url_array = [url_var::MASK => views::SYSTEM_CONFIG_ID];
        $t->assert($test_name, $ui->url_cache_key($url_array), 'm=' . views::SYSTEM_CONFIG_ID . '&id=0');

        // a request with a form submission is never cached
        $test_name = 'a post request is not cached';
        $url_array = [url_var::MASK => views::WORD_ID, url_var::ID => 2, url_var::POST_SUBMIT => 'Save'];
        $t->assert($test_name, $ui->url_cache_key($url_array), '');

        // a process step of 0 (no action started) does not change a view-only page, so it is ignored
        // and the request still hits the same cache key as the bare view (e.g. view.php?m=1&z=0)
        $test_name = 'a show step (z=0) is ignored for the cache key';
        $url_array = [url_var::MASK => views::WORD_ID, url_var::ID => 2, url_var::STEP => url_var::STEP_BASE];
        $t->assert($test_name, $ui->url_cache_key($url_array), 'm=' . views::WORD_ID . '&id=2');

        // the anti-csrf token is per session and does not change a view-only page, so it too is
        // ignored and the request still hits the same cache key (e.g. view.php?m=1&z=0&token=...)
        $test_name = 'the anti-csrf token is ignored for the cache key';
        $url_array = [
            url_var::MASK => views::WORD_ID, url_var::ID => 2,
            url_var::STEP => url_var::STEP_BASE, url_var::SESSION_TOKEN => 'abc'];
        $t->assert($test_name, $ui->url_cache_key($url_array), 'm=' . views::WORD_ID . '&id=2');

        // the back part only names the page to return to, so a page is cached once for every page
        // that links to it, e.g. the result page called from the start page with the main columns
        $test_name = 'the back part is ignored for the cache key';
        $url_array = [
            url_var::MASK => views::WORD_ID, url_var::ID => 2,
            url_var::BACK . url_var::MASK => views::START_ID,
            url_var::BACK . url_var::DISPLAY_LIST_COLUMNS => 2];
        $t->assert($test_name, $ui->url_cache_key($url_array), 'm=' . views::WORD_ID . '&id=2');
        // negative: a back part does not make a change request cacheable
        $test_name = '... but a change mask request with a back part is still not cached';
        $url_array = [
            url_var::MASK => views::WORD_ADD_DETAIL_ID, url_var::ID => 2,
            url_var::BACK . url_var::MASK => views::START_ID];
        $t->assert($test_name, $ui->url_cache_key($url_array), '');

        // a non-zero process step is an action step, so the request is rendered live and not cached
        $test_name = 'a non-zero step request is not cached';
        $url_array = [url_var::MASK => views::WORD_ID, url_var::ID => 2, url_var::STEP => url_var::STEP_CONFIRM];
        $t->assert($test_name, $ui->url_cache_key($url_array), '');

        // a logged in (non-ip) user gets a personalised page (e.g. the dark blue person icon, the
        // logout link and the my tab), which is cached under the id of that user, so the shared
        // page of a request without login is never served to a logged in user; the session and
        // never the url names the user, because the cache fast path runs before the type cache
        // needed for a profile based check is loaded
        $test_name = 'a logged in user never gets the shared cached page';
        $_SESSION[url_var::SESSION_LOGGED] = true;
        $_SESSION[url_var::SESSION_USER_ID] = users::SYSTEM_TEST_NORMAL_ID;
        $url_array = [url_var::MASK => views::WORD_ID, url_var::ID => 2];
        $t->assert_false($test_name, $ui->url_cache_key($url_array) == $ui->url_cache_key($url_array,
                users::SYSTEM_TEST_NORMAL_ID));
        $test_name = '... but the personal page of that user is cached';
        $t->assert($test_name, $ui->url_cache_key($url_array, users::SYSTEM_TEST_NORMAL_ID),
            'm=' . views::WORD_ID . '&id=2&' . url_var::USER . '=' . users::SYSTEM_TEST_NORMAL_ID);
        unset($_SESSION[url_var::SESSION_LOGGED], $_SESSION[url_var::SESSION_USER_ID]);

        // the debug level only controls out-of-band debug output, not the cached html, so it is
        // ignored and ?m=2&debug=6 takes the same cached path as ?m=2 (same cache key)
        $test_name = 'the debug level is ignored for the cache key';
        $url_array = [url_var::MASK => views::WORD_ID, url_var::ID => 2,
            url_var::DEBUG => url_var::DEBUG_LEVEL_DB_READ];
        $t->assert($test_name, $ui->url_cache_key($url_array), 'm=' . views::WORD_ID . '&id=2');

        // 'nc=1' switches the html page cache off, so the page is rendered live and the
        // result is not written to the cache (e.g. view.php?m=1&id=2&nc=1)
        $test_name = 'nc=1 bypasses the cache read and write';
        $url_array = [url_var::MASK => views::WORD_ID, url_var::ID => 2, url_var::NO_CACHE => url_var::NO_CACHE_ON];
        $t->assert($test_name, $ui->url_cache_key($url_array), '');

        // any other value keeps the cache on, so the request hits the same cache key as the bare url
        $test_name = 'nc=0 keeps the cache on';
        $url_array = [url_var::MASK => views::WORD_ID, url_var::ID => 2, url_var::NO_CACHE => '0'];
        $t->assert($test_name, $ui->url_cache_key($url_array), 'm=' . views::WORD_ID . '&id=2');

        // the human-readable 'nocache' is mapped to the short 'nc' before the cache key is created,
        // so view.php?mask_id=word&id=2&nocache=1 bypasses the cache just like the short url
        $test_name = 'nocache is mapped to the short nc';
        $url_map = new url_mapper();
        $url_msg = new user_message_ui();
        $url_array = [url_var::MASK_HUMAN => views::WORD, url_var::ID => 2,
            url_var::NO_CACHE_HUMAN => url_var::NO_CACHE_ON];
        $url_std = $url_map->url_to_standard($url_array, $url_msg);
        $t->assert($test_name, $url_std[url_var::NO_CACHE] ?? '', url_var::NO_CACHE_ON);
        $t->assert($test_name . ' and bypasses the cache', $ui->url_cache_key($url_std), '');

        // the page of the server is asked for by sc=0 (e.g. view.php?m=calculator&id=-2757&sc=0) and is
        // rendered live, because the cached page of the bare url is the page that the browser builds
        $test_name = 'sc=0 is not cached';
        $url_array = [url_var::MASK => views::CALCULATOR_ID, url_var::ID => -triple_names::CITY_ZH_ID,
            url_var::JAVASCRIPT => url_var::FALSE];
        $t->assert($test_name, $ui->url_cache_key($url_array), '');
        $test_name = 'javascript is mapped to the short sc';
        $url_array = [url_var::MASK_HUMAN => views::CALCULATOR, url_var::ID => -triple_names::CITY_ZH_ID,
            url_var::JAVASCRIPT_HUMAN => url_var::FALSE];
        $url_std = $url_map->url_to_standard($url_array, $url_msg);
        $t->assert($test_name, $url_std[url_var::JAVASCRIPT] ?? '', url_var::FALSE);

        // the values that fit no own column and the table design are view-only states of the same page
        $test_name = 'the other values and the design are cached per selection';
        $url_array = [url_var::MASK => views::TABLE_ID, url_var::ID => -triple_names::CITY_ZH_ID,
            url_var::DISPLAY_LIST_UNMATCHED => url_var::TRUE, url_var::DISPLAY_LIST_DESIGN => words::BORDERED];
        $t->assert_text_contains($test_name, $ui->url_cache_key($url_array), url_var::DISPLAY_LIST_DESIGN . '=' . words::BORDERED);
        // negative: an array e.g. from dld[]=plain cannot be part of the key
        $test_name = 'an array in the url is not cached';
        $url_array = [url_var::MASK => views::TABLE_ID, url_var::ID => -triple_names::CITY_ZH_ID,
            url_var::DISPLAY_LIST_DESIGN => [words::PLAIN]];
        $t->assert($test_name, $ui->url_cache_key($url_array), '');
        $test_name = 'the other values and the design are mapped to the short url vars';
        $url_array = [url_var::MASK_HUMAN => views::TABLE, url_var::ID => -triple_names::CITY_ZH_ID,
            url_var::DISPLAY_LIST_UNMATCHED_HUMAN => url_var::TRUE, url_var::DISPLAY_LIST_DESIGN_HUMAN => words::BORDERED];
        $url_std = $url_map->url_to_standard($url_array, $url_msg);
        $t->assert($test_name, $url_std[url_var::DISPLAY_LIST_DESIGN] ?? '', words::BORDERED);
        $t->assert($test_name, $url_std[url_var::DISPLAY_LIST_UNMATCHED] ?? '', url_var::TRUE);
        // the csv is a download of the live data and never a cached page
        $test_name = 'the csv export is not cached';
        $url_array = [url_var::MASK => views::TABLE_ID, url_var::ID => -triple_names::CITY_ZH_ID,
            url_var::DISPLAY_LIST_CSV => url_var::TRUE];
        $t->assert($test_name, $ui->url_cache_key($url_array), '');
        $test_name = 'the csv export is mapped to the short url var';
        $url_array = [url_var::MASK_HUMAN => views::TABLE, url_var::ID => -triple_names::CITY_ZH_ID,
            url_var::DISPLAY_LIST_CSV_HUMAN => url_var::TRUE];
        $url_std = $url_map->url_to_standard($url_array, $url_msg);
        $t->assert($test_name, $url_std[url_var::DISPLAY_LIST_CSV] ?? '', url_var::TRUE);

        // the login and signup form pages are served from the page cache even though they are process
        // masks, because the plain form is static (the per-session token is restored per request)
        $test_name = 'the login form is cached';
        $url_array = [url_var::MASK => views::LOGIN_ID];
        $t->assert($test_name, $ui->url_cache_key($url_array), 'm=' . views::LOGIN_ID . '&id=0');

        $test_name = 'the signup form is cached';
        $url_array = [url_var::MASK => views::SIGNUP_ID];
        $t->assert($test_name, $ui->url_cache_key($url_array), 'm=' . views::SIGNUP_ID . '&id=0');

        // the form carries the back part as hidden fields to return to the calling page after the login
        $test_name = 'the login form with a back part is not cached';
        $url_array = [url_var::MASK => views::LOGIN_ID,
            url_var::BACK . url_var::MASK => views::WORD_ID, url_var::BACK . url_var::ID => 2];
        $t->assert($test_name, $ui->url_cache_key($url_array), '');
        $test_name = 'the signup form with a back part is not cached';
        $url_array = [url_var::MASK => views::SIGNUP_ID, url_var::BACK . url_var::MASK => views::WORD_ID];
        $t->assert($test_name, $ui->url_cache_key($url_array), '');
        // the login link of the static start page names the view by its code id, which the checks by id would miss
        $test_name = 'the login form of the static start page is not cached, so it keeps the return to the start page';
        $url_array = [url_var::MASK => views::LOGIN, url_var::BACK . url_var::START_PAGE => 1];
        $t->assert($test_name, $ui->url_cache_key($url_array), '');
        $test_name = '... and without a back part it shares the cached page of the id of the view';
        $url_array = [url_var::MASK => views::LOGIN];
        $t->assert($test_name, $ui->url_cache_key($url_array), 'm=' . views::LOGIN_ID . '&id=0');
        // negative: a code id that this pod does not know is rendered live, so that it is reported
        $test_name = '... but a view with an unknown code id is not cached';
        $url_array = [url_var::MASK => views::START_NAME];
        $t->assert($test_name, $ui->url_cache_key($url_array), '');
        $test_name = 'a word view with a back part is still cached';
        $url_array = [url_var::MASK => views::WORD_ID, url_var::ID => 2, url_var::BACK . url_var::MASK => views::START_ID];
        $t->assert($test_name, $ui->url_cache_key($url_array), 'm=' . views::WORD_ID . '&id=2');

        // the login submit is a post action, so only the form GET is cached, never the submission
        $test_name = 'the login submit is not cached';
        $url_array = [url_var::MASK => views::LOGIN_ID, url_var::POST_SUBMIT => 'Login'];
        $t->assert($test_name, $ui->url_cache_key($url_array), '');

        // another process step mask that is not a login or signup form stays excluded from the cache
        $test_name = 'a non-login process step view is still not cached';
        $url_array = [url_var::MASK => views::EXPORT_ID];
        $t->assert($test_name, $ui->url_cache_key($url_array), '');

        // the start page is cached; the bare landing page (no view) and an explicit start request
        // share the same start view cache key, because a request without a view shows the start view
        $test_name = 'the explicit start view is cached';
        $url_array = [url_var::MASK => views::START_ID];
        $t->assert($test_name, $ui->url_cache_key($url_array), 'm=' . views::START_ID . '&id=0');

        $test_name = 'the bare landing page is cached under the start view key';
        $url_array = [];
        $t->assert($test_name, $ui->url_cache_key($url_array), 'm=' . views::START_ID . '&id=0');

        // the more version of a list is a view-only state of the same page, so it is cached under
        // its own key (e.g. view.php?m=1&dls=20) instead of being rendered live on every request
        $test_name = 'the more list of the start page is cached under its own key';
        $url_array = [url_var::MASK => views::START_ID, url_var::DISPLAY_LIST_SIZE => Config::LIMIT_MORE_LIST];
        $t->assert($test_name, $ui->url_cache_key($url_array),
            'm=' . views::START_ID . '&id=0&' . url_var::DISPLAY_LIST_SIZE . '=' . Config::LIMIT_MORE_LIST);
        $test_name = 'a page of the all list is cached under its own key';
        $url_array = [url_var::MASK => views::START_ID, url_var::DISPLAY_LIST_PAGE => 1];
        $t->assert($test_name, $ui->url_cache_key($url_array),
            'm=' . views::START_ID . '&id=0&' . url_var::DISPLAY_LIST_PAGE . '=1');
        // the full table with every column and the variance is a view-only state like the list size
        $test_name = 'the full table of the start page is cached under its own key';
        $url_array = [url_var::MASK => views::START_ID,
            url_var::DISPLAY_LIST_COLUMNS => value_list_ui::COLUMN_TIERS_ALL,
            url_var::DISPLAY_LIST_VARIANCE => url_var::TRUE];
        $t->assert($test_name, $ui->url_cache_key($url_array), 'm=' . views::START_ID . '&id=0&'
            . url_var::DISPLAY_LIST_COLUMNS . '=' . value_list_ui::COLUMN_TIERS_ALL . '&'
            . url_var::DISPLAY_LIST_VARIANCE . '=' . url_var::TRUE);
        // the order of the rows is a view-only state as well, so each order is cached on its own
        $test_name = 'the sorted table of the start page is cached under its own key';
        $prime_order = table_orders::NUMERIC_ASC->url_value(12);
        $sub_order = table_orders::ALPHA_DESC->url_value(-13);
        $url_array = [url_var::MASK => views::START_ID,
            url_var::DISPLAY_LIST_ORDER => $prime_order,
            url_var::DISPLAY_LIST_ORDER_SUB => $sub_order];
        $t->assert($test_name, $ui->url_cache_key($url_array), 'm=' . views::START_ID . '&id=0&'
            . url_var::DISPLAY_LIST_ORDER . '=' . $prime_order . '&'
            . url_var::DISPLAY_LIST_ORDER_SUB . '=' . $sub_order);

        // how much of a list is shown is a render mode, so it is a control var: else the "... more"
        // link of an object page (e.g. view.php?m=3&id=1&dls=20) would look like a form submit and
        // switch the page from the loaded object to the url values (see frontend::render_url)
        $test_name = 'the list size is a control var';
        $t->assert_true($test_name, in_array(url_var::DISPLAY_LIST_SIZE, url_var::CONTROL_VARS));
        $test_name = '... like the list page, the columns and the variance';
        $t->assert_true($test_name, in_array(url_var::DISPLAY_LIST_PAGE, url_var::CONTROL_VARS)
            and in_array(url_var::DISPLAY_LIST_COLUMNS, url_var::CONTROL_VARS)
            and in_array(url_var::DISPLAY_LIST_VARIANCE, url_var::CONTROL_VARS));
        $test_name = '... and the three row orders, which the page links repeat as page vars';
        $t->assert($test_name, array_diff(table_orders::URL_VARS, url_var::CONTROL_VARS), []);
        $t->assert($test_name, array_diff(table_orders::URL_VARS, url_var::PAGE_VARS), []);
        $test_name = 'a url with dlv=1 shows the variance';
        $variance_on = [url_var::DISPLAY_LIST_VARIANCE => url_var::TRUE];
        $t->assert_true($test_name, url_var::show_variance($variance_on));
        $test_name = 'a url with dlv=0 hides the variance although the default shows it';
        $variance_off = [url_var::DISPLAY_LIST_VARIANCE => url_var::FALSE];
        $t->assert_false($test_name, url_var::show_variance($variance_off, true));
        $test_name = 'a url without dlv returns the default';
        $t->assert_false($test_name, url_var::show_variance([]));
        $t->assert_true($test_name, url_var::show_variance([], true));
        // e.g. view.php?m=126&1=calculation shows one top level key of the settings and no object
        $test_name = 'the search and the scope of a page are control vars';
        $t->assert_true($test_name, in_array(url_var::PATTERN, url_var::CONTROL_VARS)
            and in_array(url_var::CONFIG_PART, url_var::CONTROL_VARS));
        $test_name = 'a field of the object is never a control var';
        $t->assert_false($test_name, in_array(url_var::NAME, url_var::CONTROL_VARS));

        $this->public_page_tests($t);

        $t->subheader($ts . 'tab box');

        // the tab box switches via the url fragment with pure css (:target) and no javascript: the
        // 'Changes' label gives the pane id 'changes' and the nav link href '#changes'
        $test_name = 'tab_box switches tabs via the url fragment';
        $two_tabs = $html->tab_box(['View' => 'view content', 'Changes' => 'changes content']);
        $t->assert_text_contains($test_name, $two_tabs, html_base::HREF . '="#changes"');
        $t->assert_text_contains($test_name, $two_tabs, html_base::ID . '="changes"');

        // the target is a pure html frontend, so the tab box must not contain javascript
        $test_name = 'tab_box contains no javascript';
        $t->assert_text_not_contains($test_name, $two_tabs, '<script');
        // negative: an empty change log or view list shows no empty tab
        $test_name = 'a tab box without content shows no tab';
        $t->assert($test_name, $html->tab_box(['View' => '', 'Changes' => '']), '');

        $t->subheader($ts . 'navbar');

        // the person icon in the top right corner is shown in dark blue (styles::USER_LOGGED)
        // if a non-ip user is logged in, i.e. if the navbar gets a user name
        $test_name = 'the person icon shows the logged in state in dark blue';
        $navbar_logged = $html->navbar(0, [], 'test user');
        $t->assert_text_contains($test_name, $navbar_logged, icons::USER_CIRCLE . ' ' . styles::USER_LOGGED);

        $test_name = 'without a logged in user the person icon keeps the default color';
        $navbar_anon = $html->navbar(0, []);
        $t->assert_text_not_contains($test_name, $navbar_anon, styles::USER_LOGGED);

        // the user menu of an admin offers the admin dashboard
        $dashboard_par = url_var::MASK . '=' . views::ADMIN_MAIN_ID;
        $test_name = 'the user menu of an admin links to the admin dashboard';
        $navbar_admin = $html->navbar(0, [], 'test admin', null, true);
        $t->assert_text_contains($test_name, $navbar_admin, $dashboard_par);
        // negative: a normal user cannot open the dashboard, so the link is not offered
        $test_name = '... but not the user menu of a normal user';
        $t->assert_text_not_contains($test_name, $navbar_logged, $dashboard_par);

        // the edit menu of an admin offers the server admin page as last entry
        $test_name = 'the edit menu of an admin links to the server admin page';
        $t->assert_text_contains($test_name, $navbar_admin, api::SERVER_ADMIN_SCRIPT);
        // negative: the server admin page is not offered to a normal user or a user without login
        $test_name = '... but not the edit menu of a normal user';
        $t->assert_text_not_contains($test_name, $navbar_logged, api::SERVER_ADMIN_SCRIPT);
        $test_name = '... and not the edit menu without login';
        $t->assert_text_not_contains($test_name, $navbar_anon, api::SERVER_ADMIN_SCRIPT);

        // the edit menu offers the import of a json file to every user and the import of users only to an admin,
        // both with the file selector of the import view
        $import_url = $html->view_url(views::IMPORT);
        $import_json = '>' . $mtr->txt(msg_id::NAVBAR_IMPORT_JSON) . '<';
        $import_users = '>' . $mtr->txt(msg_id::NAVBAR_IMPORT_USERS) . '<';
        $test_name = 'the edit menu of a normal user has the sub header import';
        $import_header = 'class="' . styles::MENU_HEADER . '">' . $mtr->txt(msg_id::NAVBAR_IMPORT) . '<';
        $t->assert_text_contains($test_name, $navbar_logged, $import_header);
        $test_name = '... with the import of a json file';
        $t->assert_text_order($test_name, $navbar_logged, $import_header, $import_json);
        $test_name = '... that opens the import view';
        $t->assert($test_name, substr_count($navbar_logged, $import_url), 1);
        $test_name = 'the edit menu of an admin offers the import of users';
        $t->assert_text_order($test_name, $navbar_admin, $import_json, $import_users);
        $test_name = '... that opens the import view too';
        $t->assert($test_name, substr_count($navbar_admin, $import_url), 2);
        // negative: only an admin may import users (user::import_permitted)
        $test_name = '... but not the edit menu of a normal user';
        $t->assert_text_not_contains($test_name, $navbar_logged, $import_users);
        $test_name = '... and not the edit menu without login';
        $t->assert_text_not_contains($test_name, $navbar_anon, $import_users);

        // the settings are the read only system configuration, which an ip user without login can see too
        $test_name = 'the settings link of a request without login is the short settings path';
        $t->assert_text_contains($test_name, $navbar_anon, api::SETTINGS_REL . '"');
        $test_name = '... whose forward page opens the system configuration';
        $t->assert($test_name, api::FORWARD_VIEWS[api::SETTINGS_REL], views::SYSTEM_CONFIG);
        // negative: the link does not name the view id, which changes if the views are re-pinned
        $test_name = '... without the view id in the navbar';
        $t->assert_text_not_contains($test_name, $navbar_anon, url_var::MASK . '=' . views::SYSTEM_CONFIG_ID . '"');

        // the static forward pages in the docroot open the view of api::FORWARD_VIEWS by its code id, because
        // the pages are the same for all pods, but the id of a view can differ between the pods
        $test_name = 'each forward page with a view is listed as a file';
        $t->assert($test_name, array_keys(test_files::FORWARD_PAGES), array_keys(api::FORWARD_VIEWS));
        foreach (test_files::FORWARD_PAGES as $forward => $file) {
            $code_id = api::FORWARD_VIEWS[$forward] ?? '';
            $test_name = 'the forward page ' . $forward . ' opens the view ' . $code_id . ' with the url vars of the request';
            $t->assert_file($test_name, $html->forward_page($code_id), $file);
        }
        $test_name = 'a forward page opens the view by its code id';
        $fwd_login = $html->forward_page(views::LOGIN);
        $t->assert_text_contains($test_name, $fwd_login, api::LOGIN_SCRIPT);
        // negative: the id of the view on this pod would open another view on a pod with other ids
        $test_name = '... and not by its id on this pod';
        $t->assert_text_not_contains($test_name, $fwd_login, url_var::MASK . url_var::EQ . views::LOGIN_ID);
        $test_name = 'each short script url names its view by the code id';
        $short_urls = [api::SIGNUP_SCRIPT, api::LOGIN_SCRIPT, api::LOGOUT_SCRIPT, api::LOGIN_ACTIVATE_SCRIPT, api::FIND_SCRIPT];
        $with_id = array_filter($short_urls, fn($url) => preg_match('/\bm=\d/', $url) === 1);
        $t->assert($test_name, $with_id, []);
        // negative: the session decides who the user is, so the static page never names a user
        $test_name = 'a forward page names no user';
        $t->assert_text_not_contains($test_name, $html->forward_page(views::SYSTEM_CONFIG), url_var::USER . url_var::EQ);

        // the pinned views of config.yaml are linked on the static start page and each has a static
        // forward page by its url name, which the db read test writes (system_views_read_tests::run_pinned_views)
        $pin_pag = new pinned_pages();
        $pin_lst = $pin_pag->pinned_views();
        // e.g. a moved yaml key would else skip every test of the pinned views silently
        $test_name = 'config.yaml has pinned views';
        $t->assert_greater_zero($test_name, count($pin_lst));
        $test_name = 'a pinned view with a url is active';
        $t->assert_true($test_name, $pin_pag->pin_is_active([words::URL => api::MAIN_SCRIPT, triples::VIEW_NAME => '']));
        $test_name = '... and with a view name';
        $t->assert_true($test_name, $pin_pag->pin_is_active([words::URL => '', triples::VIEW_NAME => views::CALCULATOR_NAME]));
        // negative: a phrase name or a name without a view is no target to open
        $test_name = '... but not without both';
        $t->assert_false($test_name, $pin_pag->pin_is_active([
            words::URL => '', triples::VIEW_NAME => '', triples::PHRASE_NAME => triple_names::EXAMPLE_PV_INSTALLATION, words::NAME => views::CALCULATOR_NAME]));
        // a pinned view is linked on the start page of each language that it lists, with its texts in the language
        $test_name = 'a pinned view lists its languages by their code id';
        $pin_en_de = [
            words::LANGUAGES => self::PIN_LANGUAGES,
            words::URL => api::MAIN_SCRIPT,
            words::NAME => views::CALCULATOR_NAME,
            languages::TRANSLATE => [words::NAME => self::PIN_NAME_DE]
        ];
        $t->assert($test_name, $pin_pag->pin_languages($pin_en_de), [languages::DEFAULT, languages::TRANSLATE]);
        $test_name = '... so it is on the German start page with its German name';
        $pin_lst_de = $pin_pag->pinned_views_in([triples::PINNED_START_VIEW => $pin_en_de], languages::TRANSLATE);
        $name_de = $pin_lst_de[triples::PINNED_START_VIEW][words::NAME] ?? '';
        $t->assert($test_name, $name_de, self::PIN_NAME_DE);
        // negative: e.g. a decision of Switzerland is not pinned on the Chinese start page
        $test_name = '... but not on the Italian one';
        $pin_lst_it = $pin_pag->pinned_views_in([triples::PINNED_START_VIEW => $pin_en_de], languages::EMOTIONAL);
        $t->assert($test_name, $pin_lst_it, []);
        // the texts of a language are complete, so that a start page is never partly English
        $test_name = 'every pinned view of config.yaml has its texts in each of its languages';
        $diff_lst = $t->pinned_view_language_diff($pin_pag->pinned_views_all());
        $t->assert($test_name, $diff_lst, []);
        // negative: a pinned view without a language would be linked on no start page
        $test_name = '... but a pinned view without a language is reported';
        $pin_no_lan = [triples::PINNED_START_VIEW => [words::NAME => views::CALCULATOR_NAME]];
        $diff = implode(', ', $t->pinned_view_language_diff($pin_no_lan));
        $t->assert_text_contains($test_name, $diff, words::LANGUAGES);
        $test_name = '... and a listed language without its name';
        $pin_no_de = [triples::PINNED_START_VIEW => [words::LANGUAGES => self::PIN_LANGUAGES, words::NAME => views::CALCULATOR_NAME]];
        $diff = implode(', ', $t->pinned_view_language_diff($pin_no_de));
        $t->assert_text_contains($test_name, $diff, words::NAME . ' in ' . languages::TRANSLATE);
        $test_name = '... and without the tooltip of another language';
        $pin_tip_en = [triples::PINNED_START_VIEW => $pin_en_de + [words::TOOLTIP => self::PIN_TOOLTIP]];
        $diff = implode(', ', $t->pinned_view_language_diff($pin_tip_en));
        $t->assert_text_contains($test_name, $diff, words::TOOLTIP . ' in ' . languages::TRANSLATE);
        // e.g. the explanation of the start view above its table would else be English on the German start view
        $test_name = '... and without the description of another language';
        $pin_desc_en = [triples::PINNED_START_VIEW => $pin_en_de + [words::DESCRIPTION => self::PIN_DESCRIPTION]];
        $diff = implode(', ', $t->pinned_view_language_diff($pin_desc_en));
        $t->assert_text_contains($test_name, $diff, words::DESCRIPTION . ' in ' . languages::TRANSLATE);
        // negative: a pinned view may have no tooltip in any language
        $test_name = '... but not a tooltip that no language has';
        $diff_lst = $t->pinned_view_language_diff([triples::PINNED_START_VIEW => $pin_en_de]);
        $t->assert($test_name, $diff_lst, []);
        $test_name = '... and the texts of a language that it does not list';
        $pin_it = [triples::PINNED_START_VIEW => $pin_en_de + [languages::EMOTIONAL => [words::NAME => self::PIN_NAME_IT]]];
        $diff = implode(', ', $t->pinned_view_language_diff($pin_it));
        $t->assert_text_contains($test_name, $diff, 'below ' . languages::EMOTIONAL);
        // a start page links a view once, e.g. not the NPP vote by nnp and by akw on the German page
        $test_name = 'the pinned views of a start page link different urls';
        $pin_about = [words::URL => api::ABOUT_SCRIPT, words::NAME => views::CALCULATOR_NAME];
        $pin_lst_two = [triples::PINNED_START_VIEW => $pin_en_de, self::PIN_URL_NAME_DE => $pin_about];
        $double_lst = $t->pinned_view_doubles($pin_lst_two);
        $t->assert($test_name, $double_lst, []);
        // negative: two pinned views of the same url are named
        $test_name = '... but two pinned views of the same url are reported';
        $pin_lst_same = [triples::PINNED_START_VIEW => $pin_en_de, self::PIN_URL_NAME_DE => $pin_en_de];
        $diff = implode(', ', $t->pinned_view_doubles($pin_lst_same));
        $t->assert_text_contains($test_name, $diff, triples::PINNED_START_VIEW . ' and ' . self::PIN_URL_NAME_DE);
        $test_name = 'a pinned view is linked by its name with the tooltip';
        $pin = array_slice($pin_lst, 0, 1, true);
        $pin_fields = reset($pin) ?: [];
        $markers = $html::PAGE_LANGUAGE_BEGIN . $html::PAGE_LANGUAGE_END . $html::TITLE_BEGIN . $html::TITLE_END
            . $html::THEME_BEGIN . $html::THEME_END . $html::LOGO_BEGIN . $html::LOGO_END . $html::WELCOME_BEGIN . $html::WELCOME_END
            . $html::PINNED_VIEWS_BEGIN . $html::PINNED_VIEWS_END . $html::SEARCH_TEXT_BEGIN . $html::SEARCH_TEXT_END
            . $html::SEARCH_FIELD_BEGIN . $html::SEARCH_FIELD_END . $html::SEARCH_HINT_BEGIN . $html::SEARCH_HINT_END
            . $html::PINNED_LINKS_BEGIN . $html::PINNED_LINKS_END
            . $html::LOGIN_TEXT_BEGIN . $html::LOGIN_TEXT_END . $html::SIGNUP_LOGIN_BEGIN . $html::SIGNUP_LOGIN_END
            . $html::LANGUAGES_BEGIN . $html::LANGUAGES_END . $html::FOOTER_LINKS_BEGIN . $html::FOOTER_LINKS_END;
        $texts = $pin_pag->start_texts();
        $welcome = $texts[triples::WELCOME_TEXT];
        $search = $texts[triples::SEARCH_TEXT];
        $login = $texts[triples::LOGIN_TEXT];
        // without a database e.g. English, German, which has a translation file, and US English, which has none
        $lan_lst = [
            languages::DEFAULT => languages::DEFAULT_LOCAL_NAME,
            languages::TRANSLATE => languages::TRANSLATE_LOCAL_NAME,
            languages::US_ENGLISH => languages::US_ENGLISH_LOCAL_NAME
        ];
        $page_one = $html->start_page($markers, $pin, $texts, $lan_lst, languages::DEFAULT, $msg_ui);
        $t->assert_text_contains($test_name, $page_one, '>' . ($pin_fields[words::NAME] ?? '') . '<');
        $t->assert_text_contains($test_name, $page_one, 'title="' . ($pin_fields[words::TOOLTIP] ?? '') . '"');
        // negative: the static page is the same for every user, so a link never names the user
        $test_name = '... and without the user';
        $t->assert_text_not_contains($test_name, $page_one, url_var::USER . url_var::EQ);
        // e.g. "Global problems" and in the line below "the global issues that …", as a paragraph of its own
        $test_name = '... and with its tooltip in the line below the link';
        $pin_line_end = '</a>' . $html->br() . $html->esc($pin_fields[words::TOOLTIP] ?? '') . '</p>';
        $t->assert_text_contains($test_name, $page_one, $pin_line_end);
        // negative: no separator between the link and its tooltip
        $test_name = '... without a separator';
        $t->assert_text_not_contains($test_name, $page_one, '</a> - ');
        // negative: a pinned view without a tooltip has no empty line below the link
        $test_name = '... but without a tooltip only the link';
        $pin_no_tip = [array_key_first($pin) => array_merge($pin_fields, [words::TOOLTIP => ''])];
        $page_no_tip = $html->start_page($markers, $pin_no_tip, $texts, $lan_lst, languages::DEFAULT, $msg_ui);
        // only the pinned views, because the intro link of the welcome text is followed by a line break
        $after_begin = explode($html::PINNED_VIEWS_BEGIN, $page_no_tip)[1] ?? '';
        $pinned_no_tip = explode($html::PINNED_VIEWS_END, $after_begin)[0];
        $t->assert_text_contains($test_name, $pinned_no_tip, '</a></p>');
        $t->assert_text_not_contains($test_name, $pinned_no_tip, '</a>' . $html->br());
        // the search text of config.yaml up to the place of the search field above the search field
        $test_name = 'the start page has the search text of config.yaml';
        // e.g. a moved yaml key would else check an empty text
        $t->assert_greater_zero($test_name, strlen($search));
        $search_parts = explode($html::SEARCH_PLACEHOLDER, $search);
        $search_above = trim($search_parts[0]);
        $search_html = $html::SEARCH_TEXT_BEGIN
            . $html->div($html->p($html->esc($search_above)), $html::CLASS_SEARCH_TEXT_SECTION) . $html::SEARCH_TEXT_END;
        $t->assert_text_contains($test_name, $page_one, $search_html);
        // e.g. "Do not yet expect a complete database …" below the search field in a smaller font
        $test_name = '... and the rest of it below the search field';
        $search_below = trim($search_parts[1] ?? '');
        $t->assert_greater_zero($test_name, strlen($search_below));
        $hint_html = $html::SEARCH_HINT_BEGIN
            . $html->div($html->p($html->esc($search_below)), $html::CLASS_SEARCH_HINT_SECTION) . $html::SEARCH_HINT_END;
        $t->assert_text_contains($test_name, $page_one, $hint_html);
        // negative: the placeholder only names the place of the search field
        $test_name = '... but no placeholder of the search field';
        $t->assert_text_not_contains($test_name, $page_one, $html::SEARCH_PLACEHOLDER);
        // negative: a search text without the placeholder is shown above the search field as before
        $test_name = '... and without the placeholder no text below the search field';
        $texts_no_hint = [triples::SEARCH_TEXT => $search_above] + $texts;
        $page_no_hint = $html->start_page($markers, $pin, $texts_no_hint, $lan_lst, languages::DEFAULT, $msg_ui);
        $t->assert_text_not_contains($test_name, $page_no_hint, $html::CLASS_SEARCH_HINT_SECTION);
        // negative: without a search text no empty block
        $test_name = '... but without a search text none';
        $page_no_search = $html->start_page($markers, $pin, [triples::SEARCH_TEXT => ''] + $texts, $lan_lst, languages::DEFAULT, $msg_ui);
        $t->assert_text_not_contains($test_name, $page_no_search, $html::CLASS_SEARCH_TEXT_SECTION);
        $test_name = '... and none below the search field';
        $t->assert_text_not_contains($test_name, $page_no_search, $html::CLASS_SEARCH_HINT_SECTION);
        // the footer links the major languages by their local name behind the icon of the language menu, which opens
        // the view of all languages
        $test_name = 'the footer of the start page has the icon of the language menu';
        $t->assert_text_contains($test_name, $page_one, $html::LANGUAGES_BEGIN . '<div class="'
            . $html::CLASS_LANGUAGE_LINKS . '"><a href="');
        // e.g. for a language that the line does not show, and the view returns to the start page like the login
        $test_name = '... as the link to the view of all languages with its title, because the icon has no text';
        $start_back = url_var::ADD . url_var::BACK . url_var::START_PAGE . url_var::EQ . url_var::TRUE;
        $lan_view = url_var::MASK . url_var::EQ . views::LANGUAGE_SELECT . $start_back;
        $lan_view_url = htmlspecialchars(api::MAIN_SCRIPT . url_var::PAR . $lan_view, ENT_QUOTES);
        $lan_view_link = '<a href="' . $lan_view_url . '" title="' . self::START_PAGE_LANGUAGES . '">';
        // the space behind the icon outside the link, so that it is not underlined
        $t->assert_text_contains($test_name, $page_one, $lan_view_link . '<i class="' . icons::GLOBE . '"></i></a> ');
        $test_name = '... and a link to each language of the list by its local name e.g. US English';
        $no_file_url = api::MAIN_SCRIPT . url_var::PAR . url_var::LANGUAGE . url_var::EQ . languages::US_ENGLISH;
        $t->assert_text_contains($test_name, $page_one,
            '<a href="' . htmlspecialchars($no_file_url, ENT_QUOTES) . '">' . languages::US_ENGLISH_LOCAL_NAME . '</a>');
        // only a language with a translation file has all texts of a static start page, which the test run writes
        $test_name = '... which is the static start page of a language with a translation file e.g. Deutsch';
        $de_url = api::HOST_SAME . self::START_PAGE_FILE_DE;
        $t->assert_text_contains($test_name, $page_one, '<a href="' . $de_url . '">' . languages::TRANSLATE_LOCAL_NAME . '</a>');
        $test_name = '... and the language of the page as the current one without a link';
        $current = '<span ' . $html::ARIA_CURRENT . '="' . $html::ARIA_CURRENT_PAGE . '">';
        $t->assert_text_contains($test_name, $page_one, $current . languages::DEFAULT_LOCAL_NAME . '</span>');
        // negative: the start view in the language of the page would leave the static start page
        $test_name = '... but no link to the start view in the language of the page';
        // the whole link up to its closing quote, because e.g. q=en is also the start of q=en_us of US English
        $en_view_url = api::MAIN_SCRIPT . url_var::PAR . url_var::LANGUAGE . url_var::EQ . languages::DEFAULT;
        $t->assert_text_not_contains($test_name, $page_one, '<a href="' . htmlspecialchars($en_view_url, ENT_QUOTES) . '"');
        // negative: without a language no line with the icon alone
        $test_name = '... but without a language no line';
        $page_no_lan = $html->start_page($markers, $pin, $texts, [], languages::DEFAULT, $msg_ui);
        $t->assert_text_not_contains($test_name, $page_no_lan, $html::CLASS_LANGUAGE_LINKS);
        $test_name = '... and no link to the view of all languages';
        $t->assert_text_not_contains($test_name, $page_no_lan, url_var::MASK . url_var::EQ . views::LANGUAGE_SELECT);
        // the one place of the naming rule of the static start pages in the docroot
        $test_name = 'the static start page of German is index_de.html';
        $t->assert($test_name, html_base::start_page_file_name(languages::TRANSLATE), self::START_PAGE_FILE_DE);
        // negative: the default language has no code in the file name
        $test_name = '... but the one of English index.html';
        $t->assert($test_name, html_base::start_page_file_name(languages::DEFAULT), basename(test_files::START_PAGE));
        $test_name = 'German has a translation file';
        $t->assert_true($test_name, Translator::has_language_file(languages::TRANSLATE));
        // negative: e.g. US English has no ui texts of its own, so no static start page
        $test_name = '... but US English not';
        $t->assert_false($test_name, Translator::has_language_file(languages::US_ENGLISH));
        $test_name = 'the start page of German is its static start page';
        $t->assert($test_name, html_base::start_page_url(languages::TRANSLATE), $de_url);
        $test_name = '... and the one of English the static start page of the docroot';
        $t->assert($test_name, html_base::start_page_url(languages::DEFAULT), api::START_PAGE);
        // negative: a language without a translation file opens the start view in the language
        $test_name = '... but the one of US English the start view';
        $t->assert($test_name, html_base::start_page_url(languages::US_ENGLISH), $no_file_url);
        // the search of the start page like the search of the page header, also on the English page;
        // the view by its code id, because the static page is the same on every pod
        $test_name = 'the search of the start page opens the find view';
        $t->assert_text_contains($test_name, $page_one, $html->form_hidden(url_var::MASK, views::WORD_FIND));
        $test_name = '... with the pattern';
        $t->assert_text_contains($test_name, $page_one, 'name="' . url_var::PATTERN_HUMAN . '"');
        // negative: e.g. a search for "decision" was taken as the unknown language "decision"
        $test_name = '... and not as the language';
        $t->assert_text_not_contains($test_name, $page_one, 'name="' . url_var::LANGUAGE . '"');
        // the English start page keeps the texts of the hand-written page
        $test_name = 'the English start page keeps the title';
        $t->assert_text_contains($test_name, $page_one, '<title>' . self::START_PAGE_TITLE . '</title>');
        $test_name = '... the login label';
        $t->assert_text_contains($test_name, $page_one, '>' . self::START_PAGE_LOGIN . '</a>');
        $test_name = '... and the licence';
        $t->assert_text_contains($test_name, $page_one, self::START_PAGE_LICENCE);
        // negative: the template index.html is English
        $test_name = '... but no German label';
        $t->assert_text_not_contains($test_name, $page_one, '>' . self::START_PAGE_SEARCH_DE . '</button>');
        // negative: the views of the default language need no language in the url
        $test_name = '... and opens the views without a language';
        $t->assert_text_not_contains($test_name, $page_one, '&amp;' . url_var::LANGUAGE . url_var::EQ);
        // the German start page index_de.html is written from the same template index.html
        $test_name = 'the German start page has the language of the page';
        $texts_de = $pin_pag->start_texts(languages::TRANSLATE);
        $page_de = $html->start_page($markers, $pin, $texts_de, $lan_lst, languages::TRANSLATE, $msg_ui);
        $t->assert_text_contains($test_name, $page_de, '<html lang="' . languages::TRANSLATE . '"');
        // negative: not the language of the template
        $test_name = '... and not the one of the template';
        $t->assert_text_not_contains($test_name, $page_de, '<html lang="' . languages::DEFAULT . '"');
        $test_name = '... the German search text';
        $search_de_parts = explode($html::SEARCH_PLACEHOLDER, $texts_de[triples::SEARCH_TEXT] ?? '');
        $search_de = $html->div($html->p($html->esc(trim($search_de_parts[0]))), $html::CLASS_SEARCH_TEXT_SECTION);
        $t->assert_text_contains($test_name, $page_de, $html::SEARCH_TEXT_BEGIN . $search_de . $html::SEARCH_TEXT_END);
        // e.g. "Erwarten Sie im Moment noch keine vollständige Datenbank. …", so the translation has the placeholder
        $test_name = '... and the rest of it below the search field';
        $hint_de = $html->div($html->p($html->esc(trim($search_de_parts[1] ?? ''))), $html::CLASS_SEARCH_HINT_SECTION);
        $t->assert_text_contains($test_name, $page_de, $html::SEARCH_HINT_BEGIN . $hint_de . $html::SEARCH_HINT_END);
        // negative: not the English text of config.yaml
        $test_name = '... and not the English one';
        $t->assert_text_not_contains($test_name, $page_de, $search_html);
        $test_name = '... the German labels e.g. of the search button';
        $t->assert_text_contains($test_name, $page_de, '>' . self::START_PAGE_SEARCH_DE . '</button>');
        $test_name = '... and of the login';
        $t->assert_text_contains($test_name, $page_de, '>' . self::START_PAGE_LOGIN_DE . '</a>');
        // negative: no English label of the template is left
        $test_name = '... and no English label';
        $t->assert_text_not_contains($test_name, $page_de, '>' . self::START_PAGE_SEARCH . '</button>');
        $test_name = 'the German start page links English to the English start page';
        $t->assert_text_contains($test_name, $page_de, '<a href="' . api::START_PAGE . '">' . languages::DEFAULT_LOCAL_NAME . '</a>');
        $test_name = '... and shows Deutsch as the current language';
        $t->assert_text_contains($test_name, $page_de, $current . languages::TRANSLATE_LOCAL_NAME . '</span>');
        // negative: the page does not link to itself
        $test_name = '... without a link to itself';
        $t->assert_text_not_contains($test_name, $page_de, '<a href="' . $de_url . '"');
        // the views behind the links of the German start page are shown in German
        $test_name = 'the German start page opens the pinned views in German';
        $lan_de = url_var::LANGUAGE . url_var::EQ . languages::TRANSLATE;
        $pin_url_de = htmlspecialchars(($pin_fields[words::URL] ?? '') . url_var::ADD . $lan_de, ENT_QUOTES);
        $t->assert_text_contains($test_name, $page_de, '<a href="' . $pin_url_de . '"');
        $test_name = '... the signup';
        $start_back_de = '&amp;' . url_var::BACK . url_var::START_PAGE . url_var::EQ . url_var::TRUE . '&amp;' . $lan_de . '"';
        $t->assert_text_contains($test_name, $page_de, url_var::MASK . url_var::EQ . views::SIGNUP . $start_back_de);
        $test_name = '... the login';
        $t->assert_text_contains($test_name, $page_de, url_var::MASK . url_var::EQ . views::LOGIN . $start_back_de);
        $test_name = '... and the view of all languages';
        $lan_view_de = url_var::MASK . url_var::EQ . views::LANGUAGE_SELECT . $start_back_de;
        $t->assert_text_contains($test_name, $page_de, $lan_view_de);
        $test_name = '... with the German title of the world icon';
        $title_de = 'title="' . self::START_PAGE_LANGUAGES_DE . '"><i class="' . icons::GLOBE . '"';
        $t->assert_text_contains($test_name, $page_de, $title_de);
        // negative: no English title of the template is left
        $test_name = '... and not the English one';
        $t->assert_text_not_contains($test_name, $page_de, 'title="' . self::START_PAGE_LANGUAGES . '"');
        $test_name = '... the start view of the logo';
        $t->assert_text_contains($test_name, $page_de, '<a href="' . api::MAIN_SCRIPT . url_var::PAR . $lan_de . '">');
        $test_name = '... and the search';
        $t->assert_text_contains($test_name, $page_de, $html->form_hidden(url_var::LANGUAGE, languages::TRANSLATE));
        $test_name = '... and About';
        $about_url_de = api::ABOUT_SCRIPT . url_var::PAR . $lan_de;
        $t->assert_text_contains($test_name, $page_de, '<a href="' . $about_url_de . '">');
        $test_name = '... and the idea and introduction';
        $intro_url_de = new markdown()->doc_url(markdown::DOC_INTRO) . url_var::ADD . $lan_de;
        $t->assert_text_contains($test_name, $page_de, '<a href="' . htmlspecialchars($intro_url_de, ENT_QUOTES) . '">');
        // negative: the English start page opens About without a language
        $test_name = '... but the English start page links About without a language';
        $t->assert_text_contains($test_name, $page_one, '<a href="' . api::ABOUT_SCRIPT . '">');
        // the order of the hand-written start page: the language and the title in the head, the logo, the welcome
        // text, the pinned views, the search text, the search, the rest of the search text, the pinned links of a start
        // page without texts, the login text above the signup and the login button and in the footer the languages
        // above About
        $test_name = 'the start page has the welcome text, the pinned views and the search text above the search field';
        $index_html = file_get_contents(test_files::START_PAGE);
        $positions = array_map(fn(string $marker) => strpos($index_html, $marker),
            [$html::PAGE_LANGUAGE_BEGIN, $html::TITLE_BEGIN, $html::LOGO_BEGIN, $html::WELCOME_BEGIN,
                $html::PINNED_VIEWS_BEGIN, $html::SEARCH_TEXT_BEGIN, 'class="' . $html::CLASS_INPUT_SECTION . '"',
                $html::SEARCH_FIELD_BEGIN, $html::SEARCH_HINT_BEGIN, $html::PINNED_LINKS_BEGIN, $html::LOGIN_TEXT_BEGIN,
                $html::SIGNUP_LOGIN_BEGIN, $html::LANGUAGES_BEGIN, $html::FOOTER_LINKS_BEGIN]);
        $sorted = $positions;
        sort($sorted);
        // negative: a missing marker has no position, which the sorted list would hide
        $t->assert($test_name, in_array(false, $positions, true) ? [] : $positions, $sorted);
        // without the welcome text, the intro link and the search text the start page is shown like the first one:
        // the pinned views linked in one row below the search field and their tooltip only as the title of the link
        $test_name = 'a start page without texts links the pinned views in one row below the search field';
        $no_texts = array_fill_keys($html::START_PINNED_LINE_TEXTS, '') + $texts;
        $page_no_texts = $html->start_page($markers, $pin, $no_texts, $lan_lst, languages::DEFAULT, $msg_ui);
        $pin_link = $html->ref($pin_fields[words::URL] ?? '', $pin_fields[words::NAME] ?? '',
            $pin_fields[words::TOOLTIP] ?? '', with_user: false);
        $t->assert_text_contains($test_name, $page_no_texts, $html::PINNED_LINKS_BEGIN
            . $html->div($pin_link, $html::CLASS_PINNED_LINKS) . $html::PINNED_LINKS_END);
        $test_name = '... and none above the search field';
        $t->assert_text_contains($test_name, $page_no_texts, $html::PINNED_VIEWS_BEGIN . $html::PINNED_VIEWS_END);
        // negative: the tooltip is not written below the link
        $test_name = '... and without the tooltip written';
        $t->assert_text_not_contains($test_name, $page_no_texts, $pin_line_end);
        // negative: one text of the three keeps the pinned views with their tooltip above the search field
        $test_name = '... but with the search text only the pinned views are above it';
        $page_search_only = $html->start_page($markers, $pin,
            [triples::WELCOME_TEXT => '', triples::INTRO_LINK => ''] + $texts, $lan_lst, languages::DEFAULT, $msg_ui);
        $t->assert_text_contains($test_name, $page_search_only, $html::PINNED_LINKS_BEGIN . $html::PINNED_LINKS_END);
        $t->assert_text_contains($test_name, $page_search_only, $pin_line_end);
        // the login text is not one of the three, so it is shown above the signup and the login button as before
        $test_name = '... and the login text is still shown';
        $t->assert_text_contains($test_name, $page_no_texts, $html::LOGIN_TEXT_BEGIN . $html->p($html->esc(
                str_replace($html::VERSION_PLACEHOLDER, SYSTEM_MINOR_VERSION, $login))));
        // the welcome text of config.yaml below the logo, before the links of the pinned views
        $test_name = 'the start page has the welcome text of config.yaml';
        // e.g. a moved yaml key would else check an empty text
        $t->assert_greater_zero($test_name, strlen($welcome));
        // the start of the welcome text up to the link to the idea, which follows it
        $welcome_start = strstr($welcome, $html::INTRO_PLACEHOLDER, true);
        $t->assert_text_contains($test_name, $page_one, $html::WELCOME_BEGIN . '<div class="'
            . $html::CLASS_WELCOME_SECTION . '"><p>' . $html->esc($welcome_start === false ? $welcome : $welcome_start));
        // e.g. "… based on structured data. Click here for more details." with the link to docs/idea_and_intro.md
        $test_name = '... with the link to the idea and introduction of zukunft.com on a line of its own';
        $intro = $texts[triples::INTRO_LINK];
        $t->assert_greater_zero($test_name, strlen($intro));
        $intro_url = new markdown()->doc_url(markdown::DOC_INTRO);
        $intro_link = '<a href="' . htmlspecialchars($intro_url, ENT_QUOTES) . '">' . $html->esc($intro) . '</a>';
        $intro_line = $html->br() . $intro_link . $html->br();
        $t->assert_text_contains($test_name, $page_one, $html->esc($welcome_start ?: '') . $intro_line);
        // negative: no placeholder of the link is left on the page
        $test_name = '... and no placeholder of the link';
        $t->assert_text_not_contains($test_name, $page_one, $html::INTRO_PLACEHOLDER);
        // negative: without a text of the link the welcome text has no link and no placeholder
        $test_name = '... but without the text of the link no link';
        $page_no_intro = $html->start_page($markers, $pin, [triples::INTRO_LINK => ''] + $texts, $lan_lst, languages::DEFAULT, $msg_ui);
        $t->assert_text_not_contains($test_name, $page_no_intro, $intro_url);
        $t->assert_text_not_contains($test_name, $page_no_intro, $html::INTRO_PLACEHOLDER);
        $test_name = '... and no empty line';
        $t->assert_text_not_contains($test_name, $page_no_intro, $html->esc($welcome_start ?: '') . $html->br());
        // negative: without a welcome text no empty block
        $test_name = '... but without a welcome text none';
        $page_no_welcome = $html->start_page($markers, $pin, [triples::WELCOME_TEXT => ''] + $texts, $lan_lst, languages::DEFAULT, $msg_ui);
        $t->assert_text_not_contains($test_name, $page_no_welcome, $html::CLASS_WELCOME_SECTION);
        // the version of version.txt instead of the placeholder, so that a version raise needs no change of a text
        $test_name = 'the welcome text names the version of version.txt';
        $t->assert_text_contains($test_name, $page_one, 'version ' . SYSTEM_MINOR_VERSION);
        $test_name = '... and the login text above the signup and the login button';
        $login_html = $html::LOGIN_TEXT_BEGIN . $html->p($html->esc(
                str_replace($html::VERSION_PLACEHOLDER, SYSTEM_MINOR_VERSION, $login))) . $html::LOGIN_TEXT_END;
        $t->assert_text_contains($test_name, $page_one, $login_html);
        // negative: no placeholder is left on the page
        $test_name = '... but no placeholder of the version';
        $t->assert_text_not_contains($test_name, $page_one, $html::VERSION_PLACEHOLDER);
        // negative: a version written in config.yaml would be outdated by the next version raise
        $test_name = 'the texts of the start page in config.yaml name the version only by the placeholder';
        $t->assert_text_not_contains($test_name, implode(' ', $texts), SYSTEM_MINOR_VERSION);
        // the description of a pinned view e.g. of "Global problems" is shown by its view and not on the start page
        $test_name = 'the start view shows the description of its pinned view as the explanation above the table';
        $start_pin = $pin_lst[triples::PINNED_START_VIEW] ?? [];
        $start_text = $start_pin[words::DESCRIPTION] ?? '';
        $t->assert($test_name, new ui_list()->start_intro($start_text), '<p>' . $html->esc($start_text) . '</p>');
        // negative: the start page shows neither the description nor the name in front of it
        $test_name = '... which the start page does not show';
        $page_start_pin = $html->start_page($markers, [triples::PINNED_START_VIEW => $start_pin], $texts, $lan_lst, languages::DEFAULT, $msg_ui);
        $t->assert_text_not_contains($test_name, $page_start_pin, $html->esc($start_text));
        $test_name = '... and without a text the start view has no paragraph';
        $t->assert($test_name, new ui_list()->start_intro(null), '');
        // the static start page has no php head, so the test run writes the font of every page into it
        $test_name = 'the start page has the font of every page';
        $t->assert_text_contains($test_name, $page_one, '--font-page: ' . def::FALLBACK_FONT . ';');
        // the signup and the login of the start page open the views by their code id, because the
        // start page is written by hand and a view id changes if the views are re-pinned
        $start_page = file_get_contents(test_files::START_PAGE);
        // the signup and the login return to the static start page, because it is the back target of their links
        $start_back_par = '&amp;' . url_var::BACK . url_var::START_PAGE . url_var::EQ . '1"';
        $test_name = 'the start page links to the signup view by its code id that returns to the start page';
        $t->assert_text_contains($test_name, $start_page, url_var::MASK . '=' . views::SIGNUP . $start_back_par);
        $test_name = '... and to the login view';
        $t->assert_text_contains($test_name, $start_page, url_var::MASK . '=' . views::LOGIN . $start_back_par);
        // negative: e.g. the outdated id 61 opened an empty result page with the notice that a change needs a login
        $test_name = '... but not by a view id';
        $has_view_id = preg_match('/' . url_var::MASK . '=[0-9]+"/', $start_page) == 1;
        $t->assert($test_name, $has_view_id, false);
        foreach (test_files::STATIC_PAGES as $static_path) {
            $test_name = 'the static page ' . basename($static_path) . ' has the font and the colours of config.yaml';
            $static_page = file_get_contents($static_path);
            $t->assert_file($test_name, $html->static_page($static_page, $msg_ui), $static_path);
        }
        $test_name = 'the short url page opens the url with the escaped url vars';
        $url_one = $pin_fields[words::URL] ?? '';
        $forward_one = $html->forward_url_page($url_one);
        $t->assert_text_contains($test_name, $forward_one, htmlspecialchars($url_one, ENT_QUOTES));
        // negative: the short url opens a fixed url, so it needs no javascript to keep the url vars
        $test_name = '... without javascript';
        $t->assert_text_not_contains($test_name, $forward_one, '<script');

        // the docroot serves an extensionless file only if its name is in the allow-list of the .htaccess
        $htaccess = file_get_contents(test_files::HTACCESS);
        preg_match('/<FilesMatch "\^\(([^)]*)\)\$">/', $htaccess, $allowed);
        $allow_lst = explode('|', $allowed[1] ?? '');
        $forward_lst = array_map(fn($forward) => ltrim($forward, DIRECTORY_SEPARATOR), array_keys(api::FORWARD_VIEWS));
        $test_name = 'the .htaccess allows each forward page';
        $t->assert($test_name, array_values(array_diff($forward_lst, $allow_lst)), []);
        // of every language, because the short url opens the view without the start page
        $test_name = '... and each short url of a pinned view';
        $pin_active = array_keys($pin_pag->pinned_views_active());
        $t->assert($test_name, array_values(array_diff($pin_active, $allow_lst)), []);
        // negative: an inactive pinned view has no short url
        $test_name = '... but not of an inactive pinned view';
        $pin_inactive = array_keys($pin_pag->pinned_views_inactive());
        $t->assert($test_name, array_values(array_intersect($pin_inactive, $allow_lst)), []);
        // e.g. /settings showed the code of its forward page after an install by ansible, because apache sends a file
        // without extension without a type, which a browser shows as text with the nosniff header of the pod
        $test_name = 'the .htaccess sends each file without extension as html';
        $t->assert($test_name, $this->forward_page_type($htaccess), self::HTML_TYPE);
        // negative: without the type in the block of the names apache sends none
        $test_name = '... but not without the type in the block of their names';
        $t->assert($test_name, $this->forward_page_type(self::SAMPLE_HTACCESS_NO_TYPE), '');

        // the login link forwards a '9'-prefixed back target of the current page (the logout
        // page carries the original page as back target, see frontend::action_logout), so after
        // the login the original page is shown again and not the logout page
        $test_name = 'the login link forwards the back target of the logout page';
        $logout_page_url = [
            url_var::MASK => (string)views::LOGOUT_ID,
            url_var::BACK . url_var::MASK => (string)views::WORD_ID,
            url_var::BACK . url_var::ID => '347',
        ];
        $navbar_logout_page = $html->navbar(views::LOGOUT_ID, $logout_page_url);
        $t->assert_text_contains($test_name, $navbar_logout_page,
            $html->view_url(views::LOGIN) . '&amp;' . url_var::BACK . url_var::MASK . '=' . views::WORD_ID);
        $t->assert_text_contains($test_name, $navbar_logout_page, url_var::BACK . url_var::ID . '=347');

        $test_name = '... and never the logout page as its own back target';
        $t->assert_text_not_contains($test_name, $navbar_logout_page,
            $html->view_url(views::LOGIN) . '&amp;' . url_var::BACK . url_var::MASK . '=' . views::LOGOUT_ID);

        // the back button of the logout page returns to the last normal page and never to a change form
        $test_name = 'the last normal page of a normal page is the page itself';
        $val_page = [url_var::MASK => views::VALUE_DEFAULT_ID, url_var::ID => values::PI_ID];
        $val_url = $html->page_url($val_page);
        $t->assert($test_name, $html->page_url(html_base::normal_page_array($val_page)), $val_url);
        $test_name = '... of a confirm page is the page it has been opened from';
        $cfm_page = [
            url_var::MASK => views::CONFIRM_EDIT_ID,
            url_var::ID => values::PI_ID,
            url_var::ORIGIN_MASK => views::VALUE_EDIT_ID,
            url_var::BACK . url_var::MASK => views::VALUE_DEFAULT_ID,
            url_var::BACK . url_var::ID => values::PI_ID
        ];
        $t->assert($test_name, $html->page_url(html_base::normal_page_array($cfm_page)), $val_url);
        $test_name = '... and of a change form without a back target the default view of its object';
        $edit_page = [url_var::MASK => views::VALUE_EDIT_ID, url_var::ID => values::PI_ID];
        $t->assert($test_name, $html->page_url(html_base::normal_page_array($edit_page)), $val_url);
        $test_name = 'the logout link of a confirm page points back to the last normal page';
        $navbar_cfm = $html->navbar(views::CONFIRM_EDIT_ID, $cfm_page, 'test user');
        // only the logout link is checked, because e.g. the settings link returns to the confirm page itself
        $logout_back = $html->view_url(views::LOGOUT) . '&amp;' . url_var::BACK . url_var::MASK . '=';
        $t->assert_text_contains($test_name, $navbar_cfm, $logout_back . views::VALUE_DEFAULT_ID);
        $t->assert_text_not_contains($test_name, $navbar_cfm, $logout_back . views::CONFIRM_EDIT_ID);
        $test_name = 'the logout page shows a back button to the last normal page';
        $logout_body = new system_page()->logout_body([
            url_var::MASK => views::LOGOUT_ID,
            url_var::BACK . url_var::MASK => views::VALUE_EDIT_ID,
            url_var::BACK . url_var::ID => values::PI_ID
        ]);
        $t->assert_text_contains($test_name, $logout_body, htmlspecialchars($val_url));
        $t->assert_text_contains($test_name, $logout_body, $mtr->txt(msg_id::FORM_FIELD_BACK));
        // negative: without a back target the back button leads to the start page, which names no view
        $test_name = '... and without a back target to the start page';
        $t->assert_text_not_contains($test_name, new system_page()->logout_body(), url_var::PAR . url_var::MASK . url_var::EQ);

        $test_name = 'on a normal page the login link uses the page as the back target';
        $navbar_normal_page = $html->navbar(views::WORD_ID, [
            url_var::MASK => (string)views::WORD_ID,
            url_var::ID => '347',
        ]);
        $t->assert_text_contains($test_name, $navbar_normal_page,
            $html->view_url(views::LOGIN) . '&amp;' . url_var::BACK . url_var::MASK . '=' . views::WORD_ID);

        // the edit menu of a view with an editor (a view relation of the editor type) opens the
        // editor with the same object, e.g. the table editor for the table of a phrase
        $test_name = 'the edit menu of a view with an editor opens the editor with the same object';
        $table_page = [url_var::MASK => (string)views::TABLE_ID, url_var::ID => (string)word_names::MATH_ID];
        $navbar_table = $html->navbar(views::TABLE_ID, $table_page, null, null, false,
            $t_msk->menu_table_editor_ui());
        $t->assert_text_contains($test_name, $navbar_table,
            url_var::MASK . '=' . views::TABLE_EDITOR_ID . '&amp;' . url_var::ID . '=' . word_names::MATH_ID);
        $t->assert_text_contains($test_name, $navbar_table, '>' . views::TABLE_EDITOR_NAME . '<');
        $test_name = '... and returns to the table';
        $t->assert_text_contains($test_name, $navbar_table, url_var::BACK . url_var::MASK . '=' . views::TABLE_ID);
        $alternative = '>' . $mtr->txt(msg_id::NAVBAR_ALTERNATIVE_VIEW) . '<';
        $test_name = '... below the sub header alternative views';
        $t->assert_text_order($test_name, $navbar_table, $alternative, '>' . views::TABLE_EDITOR_NAME . '<');
        // negative: a view without an editor and without suggested views has no sub header alternative views
        $test_name = 'the edit menu of a view without editor and suggested views has no sub header alternative views';
        $t->assert_text_not_contains($test_name, $navbar_normal_page, $alternative);
        // changing and adding a view are below the sub header customize, which follows "... more"
        $test_name = 'the sub header customize is between "... more" and "change this view"';
        $customize = 'class="' . styles::MENU_HEADER . '">' . $mtr->txt(msg_id::NAVBAR_CUSTOMIZE);
        $t->assert_text_order($test_name, $navbar_normal_page, '>' . $mtr->txt(msg_id::AND_MORE) . '<', $customize);
        $t->assert_text_order($test_name, $navbar_normal_page, $customize, '>' . $mtr->txt(msg_id::NAVBAR_CHANGE_VIEW) . '<');
        $test_name = '"change this view" says that it calls the view editor';
        $t->assert_text_contains($test_name, $navbar_normal_page, $mtr->txt(msg_id::NAVBAR_CHANGE_VIEW_TIP));
        $test_name = '"... more" names examples of the more views';
        $navbar_names = $html->navbar(views::WORD_ID, [], null, null, false, $t_msk->menu_math_ui());
        $names_tip = $lib->msg_var_replace($mtr->txt(msg_id::NAVBAR_MORE_VIEWS_NAMES_TIP), msg_id::VAR_NAME_LIST, views::SCIENCE);
        $more_tip = $mtr->txt(msg_id::NAVBAR_MORE_VIEWS_TIP) . ' ' . $names_tip;
        $t->assert_text_contains($test_name, $navbar_names, $more_tip);
        $test_name = '"add view" names the shown object';
        $for_tip = $lib->msg_var_replace($mtr->txt(msg_id::NAVBAR_ADD_VIEW_FOR_TIP), msg_id::VAR_NAME_LIST, word_names::MATH);
        $add_tip = $mtr->txt(msg_id::NAVBAR_ADD_VIEW_TIP) . ' ' . $for_tip;
        $t->assert_text_contains($test_name, $navbar_names, $add_tip);
        // negative: without view names or object the tooltips name none
        $test_name = '... but without the names of the views no examples';
        $more_tip_start = $mtr->txt(msg_id::NAVBAR_MORE_VIEWS_TIP) . ' ';
        $t->assert_text_not_contains($test_name, $navbar_normal_page, $more_tip_start);
        $test_name = '... and without the shown object no object';
        $add_tip_end = $mtr->txt(msg_id::NAVBAR_ADD_VIEW_TIP) . '"';
        $t->assert_text_contains($test_name, $navbar_normal_page, $add_tip_end);
        // like the edit icons behind the title the editor of a user without login is grey and asks for a login
        $usr_known = $ui_sys->usr;
        $ip_ui = new user_ui();
        $ip_ui->api_mapper([
            json_fields::ID => users::TEST_USER_ID,
            json_fields::PROFILE_ID => $ui_sys->typ_lst_cache->usr_pro->id(user_profiles::IP_ONLY)], $msg_ui);
        $ui_sys->usr = $ip_ui;
        $navbar_table_ip = $html->navbar(views::TABLE_ID, $table_page, null, null, false,
            $t_msk->menu_table_editor_ui());
        $ui_sys->usr = $usr_known;
        $test_name = 'the editor in the edit menu of a user without login is grey';
        $t->assert_text_contains($test_name, $navbar_table_ip, styles::STYLE_GREY);
        $test_name = '... and asks for a login';
        $t->assert_text_contains($test_name, $navbar_table_ip, $mtr->txt(msg_id::CHANGE_LOGIN_REQUIRED));
        $test_name = 'the editor in the edit menu of a known user is not grey and asks for nothing';
        $t->assert_text_not_contains($test_name, $navbar_table, styles::STYLE_GREY);
        $t->assert_text_not_contains($test_name, $navbar_table, $mtr->txt(msg_id::CHANGE_LOGIN_REQUIRED));

        $t->subheader($ts . 'login');

        // by the snapshot assert, so that an expected change of the page e.g. the mailto link of the contact updates it
        $created_html = $html->about_page($msg_ui);
        $test_name = 'about page matches snapshot';
        $t->assert_html_page($test_name, $created_html, test_paths::HTML . test_paths::VIEW_FUNCTIONS . 'about');
        // the about view shows the about text inside the main element, so only the page closes the body
        $test_name = 'the about text does not close the page';
        $t->assert_text_not_contains($test_name, $html->about_body(), '</' . html_base::BODY . '>');
        $test_name = '... but the about page does';
        $t->assert_text_contains($test_name, $created_html, '</' . html_base::BODY . '>');
        $test_name = 'the about page links the faq of /docs/';
        $md = new markdown();
        $t->assert_text_contains($test_name, $created_html, $md->doc_url(markdown::DOC_FAQ));
        // http/about.php and http/docs.php set the language of the url in the cache like http/view.php
        $lan_keep = $ui_sys->lan;
        $ui_sys->lan = languages::TRANSLATE;
        $about_de = $html->about_page($msg_ui);
        $footer_de = $html->footer();
        $docs_de = $html->docs_page(markdown::DOC_FAQ, $msg_ui);
        $docs_no_translation = $html->docs_page(self::DOC_WITHOUT_TRANSLATION, $msg_ui);
        $intro_de = $html->docs_page(markdown::DOC_INTRO, $msg_ui);
        $ui_sys->lan = languages::REVERSE;
        $docs_ar = $html->docs_page(markdown::DOC_PRIVACY, $msg_ui);
        $ui_sys->lan = $lan_keep;
        $test_name = 'the about page in German has the language of the page';
        $t->assert_text_contains($test_name, $about_de, '<html lang="' . languages::TRANSLATE . '"');
        $test_name = '... and opens the documents in German';
        $faq_url_de = htmlspecialchars($md->doc_url(markdown::DOC_FAQ) . url_var::ADD . $lan_de, ENT_QUOTES);
        $t->assert_text_contains($test_name, $about_de, 'href="' . $faq_url_de . '"');
        $test_name = 'the footer of a German page opens About in German';
        $t->assert_text_contains($test_name, $footer_de, 'href="' . $about_url_de . '"');
        $privacy_url = $md->doc_url(markdown::DOC_PRIVACY);
        $privacy_url_de = htmlspecialchars($md->doc_url(markdown::DOC_PRIVACY, languages::TRANSLATE), ENT_QUOTES);
        $test_name = '... and the privacy policy in German';
        $t->assert_text_contains($test_name, $footer_de, 'href="' . $privacy_url_de . '"');
        // negative: the page in the default language names no language
        $test_name = '... but the footer of a page without a language opens the privacy policy without one';
        $t->assert_text_contains($test_name, $html->footer(), 'href="' . $privacy_url . '"');
        // the about page without the language menu, which names each language
        $menu_start = strpos($created_html, '"lang-menu"');
        $menu_end = strpos($created_html, '</' . html_base::DETAILS . '>', $menu_start);
        $about_menu = substr($created_html, $menu_start, $menu_end - $menu_start);
        $test_name = '... but the about page without a language names none';
        $t->assert_text_not_contains($test_name, str_replace($about_menu, '', $created_html), $lan_de);
        $test_name = 'the language menu of the about page opens the about page in German';
        $t->assert_text_contains($test_name, $about_menu, 'href="' . $about_url_de . '"');
        // negative: not the start view
        $test_name = '... and no view';
        $t->assert_text_not_contains($test_name, $about_menu, api::MAIN_SCRIPT . url_var::PAR . url_var::MASK . url_var::EQ . '0');


        $t->subheader($ts . 'docs');

        // a markdown document of /docs/ is shown by http/docs.php with the page frame of zukunft.com
        $test_name = 'a document of /docs/ is found by its name';
        $t->assert_true($test_name, $md->doc_path(markdown::DOC_FAQ) != '');
        $test_name = '... but no file outside /docs/';
        $t->assert($test_name, $md->doc_path('../README'), '');
        $test_name = '... and no name with the extension or a trailing new line';
        $t->assert($test_name, $md->doc_path(markdown::DOC_FAQ . markdown::DOC_EXT) . $md->doc_path(markdown::DOC_FAQ . "\n"), '');
        $test_name = '... and no absolute path';
        $t->assert($test_name, $md->doc_path(self::DOC_ABSOLUTE), '');
        $test_name = '... and no file of a sub folder';
        $t->assert($test_name, $md->doc_path(self::DOC_SUB_FOLDER), '');
        $test_name = '... and no path with a backslash';
        $t->assert($test_name, $md->doc_path(self::DOC_BACKSLASH), '');
        $test_name = '... and no name with a null byte';
        $t->assert($test_name, $md->doc_path(self::DOC_NULL_BYTE), '');
        $test_name = '... and no name in upper case';
        $t->assert($test_name, $md->doc_path(self::DOC_UPPER_CASE), '');
        // the resolved path decides, so that also a symlink in /docs/ cannot point to a file outside
        $test_name = 'a file of /docs/ is a document file';
        $t->assert_true($test_name, $md->is_doc_file(html_paths::DOCS . markdown::DOC_FAQ . markdown::DOC_EXT));
        $test_name = '... but not a file outside /docs/ that the path reaches by ..';
        $t->assert_false($test_name, $md->is_doc_file(html_paths::DOCS . self::DOC_OUTSIDE));
        $test_name = '... and not the folder /docs/ itself';
        $t->assert_false($test_name, $md->is_doc_file(html_paths::DOCS));
        $test_name = '... and not a path with a null byte, which is refused without an error';
        $t->assert_false($test_name, $md->is_doc_file(html_paths::DOCS . self::DOC_NULL_BYTE . markdown::DOC_EXT));
        $test_name = 'the translation of a document is read from docs.csv';
        $translations = $md->doc_translations();
        $concept_de = $translations[markdown::DOC_CONCEPT][self::LANGUAGE_DE] ?? '';
        $t->assert($test_name, $concept_de, self::DOC_CONCEPT_DE);
        // negative: a document that docs.csv does not name has no translation
        $test_name = '... but not of a document without a translation';
        $t->assert_key_not_exists($test_name, self::DOC_WITHOUT_TRANSLATION, $translations);
        $test_name = 'a document is shown in the language of the page';
        $doc_de = $md->doc_in_language(markdown::DOC_CONCEPT, languages::TRANSLATE);
        $t->assert($test_name, $doc_de, self::DOC_CONCEPT_DE);
        $test_name = '... also by the docs page';
        $t->assert_text_contains($test_name, $docs_de, self::DOC_FAQ_HEADING_DE);
        $test_name = '... with the language of the page';
        $t->assert_text_contains($test_name, $docs_de, '<html lang="' . languages::TRANSLATE . '"');
        $test_name = '... and in the base language for a regional variant without an own translation';
        $doc_ch = $md->doc_in_language(markdown::DOC_CONCEPT, languages::SWISS_GERMAN);
        $t->assert($test_name, $doc_ch, self::DOC_CONCEPT_DE);
        // negative: the document itself is shown without a translation, in the default and in an unknown language
        $test_name = '... but the document itself without a translation';
        $doc_de = $md->doc_in_language(self::DOC_WITHOUT_TRANSLATION, languages::TRANSLATE);
        $t->assert($test_name, $doc_de, self::DOC_WITHOUT_TRANSLATION);
        $test_name = '... and the docs page shows its text';
        $t->assert_text_contains($test_name, $docs_no_translation, self::DOC_WITHOUT_TRANSLATION_HEADING);
        $test_name = '... and the document itself in the default language';
        $doc_en = $md->doc_in_language(markdown::DOC_CONCEPT, languages::DEFAULT);
        $t->assert($test_name, $doc_en, markdown::DOC_CONCEPT);
        $test_name = '... and in an unknown language';
        $doc_unknown = $md->doc_in_language(markdown::DOC_CONCEPT, language_tests::LANGUAGE_CODE_UNKNOWN);
        $t->assert($test_name, $doc_unknown, markdown::DOC_CONCEPT);
        // negative: the language of the url is never part of the path of a file
        $test_name = '... and with a path as language';
        $doc_path_lan = $md->doc_in_language(markdown::DOC_CONCEPT, language_tests::LANGUAGE_CODE_PATH);
        $t->assert($test_name, $doc_path_lan, markdown::DOC_CONCEPT);
        // negative: the language does not weaken the check of the document name
        $test_name = '... and a path as document is still refused';
        $doc_outside = $md->doc_in_language(self::DOC_ABSOLUTE, languages::TRANSLATE);
        $t->assert($test_name, $md->doc_path($doc_outside), '');
        $test_name = 'the name of a translation is the document in another language';
        $doc_it = $md->doc_in_language(self::DOC_CONCEPT_DE, languages::EMOTIONAL);
        $t->assert($test_name, $doc_it, $translations[markdown::DOC_CONCEPT][languages::EMOTIONAL]);
        // negative: an old link to a translation without a language still opens the translation
        $test_name = '... but without a language the translation itself';
        $doc_de = $md->doc_in_language(self::DOC_CONCEPT_DE, languages::DEFAULT);
        $t->assert($test_name, $doc_de, self::DOC_CONCEPT_DE);
        $test_name = '... and the document of a translation is found by its name';
        $t->assert($test_name, $md->doc_of_translation(self::DOC_CONCEPT_DE), markdown::DOC_CONCEPT);
        $test_name = '... but a document is no translation';
        $t->assert($test_name, $md->doc_of_translation(markdown::DOC_FAQ), markdown::DOC_FAQ);
        $test_name = 'a link of a German document opens the other document in German';
        $concept_url_de = htmlspecialchars($md->doc_url(markdown::DOC_CONCEPT, languages::TRANSLATE), ENT_QUOTES);
        $t->assert_text_contains($test_name, $intro_de, 'href="' . $concept_url_de);
        $test_name = '... and the language menu of a document opens the document in the other languages';
        $intro_url_fr = htmlspecialchars($md->doc_url(markdown::DOC_INTRO, languages::NICE), ENT_QUOTES);
        $t->assert_text_contains($test_name, $intro_de, 'href="' . $intro_url_fr . '"');
        $test_name = '... also if the url has the name of a translation';
        $docs_by_name = $html->docs_page(self::DOC_CONCEPT_DE, $msg_ui);
        $t->assert_text_contains($test_name, $docs_by_name, 'href="' . $concept_url_de . '"');
        $test_name = 'the browser sets the writing direction of a document by its text e.g. Arabic';
        $t->assert_text_contains($test_name, $docs_ar, html_base::DIRECTION_AUTO . '>');
        $test_name = '... which is the translation and not the English text';
        $t->assert_text_not_contains($test_name, $docs_ar, '<h1 id="privacy-policy">');
        $test_name = 'a link to another document of /docs/ opens it with http/docs.php';
        $t->assert_text_contains($test_name, $md->to_html('see the [FAQ](faq.md#how-can-i-help)'),
            'href="' . api::DOCS_SCRIPT . url_var::PAR . url_var::DOC . url_var::EQ . markdown::DOC_FAQ . '#how-can-i-help"');
        $doc_file_html = $md->to_html('as JSON ([exchange_json.md](exchange_json.md)) and');
        $doc_file_text = '>exchange json</a>';
        $doc_file_href = url_var::DOC . url_var::EQ . 'exchange_json"';
        $doc_name_html = $md->to_html('[idea_and_intro](idea_and_intro.md)');
        $doc_name_text = '>idea_and_intro</a>';
        $test_name = 'a link text that is a file name of /docs/ is shown without the extension and the underscore';
        $t->assert_text_contains($test_name, $doc_file_html, $doc_file_text);
        $test_name = '... but the link still opens the file';
        $t->assert_text_contains($test_name, $doc_file_html, $doc_file_href);
        $test_name = '... and a link text that is no file name keeps its underscore';
        $t->assert_text_contains($test_name, $doc_name_html, $doc_name_text);
        $doc_img_html = $md->to_html('![zukunft.com server structure](server_structure.svg)');
        $doc_img_src = 'src="' . markdown::DOCS_URL . 'server_structure.svg"';
        $doc_img_path_html = $md->to_html('![x](../server_structure.svg)');
        $test_name = 'an image of /docs/ is shown from the own server and not from the github page of the image';
        $t->assert_text_contains($test_name, $doc_img_html, $doc_img_src);
        $test_name = '... but an image with a path is not taken from /docs/';
        $t->assert_text_not_contains($test_name, $doc_img_path_html, $doc_img_src);
        $test_name = 'a markdown table is a html table';
        $t->assert_text_contains($test_name, $md->to_html("| a | b |\n|---|---|\n| 1 | 2 |"), '<td>1</td><td>2</td>');
        $test_name = 'a nested list is a list inside the item';
        $t->assert_text_contains($test_name, $md->to_html("- a\n  - b"), "<li>a\n<ul>\n<li>b</li>");
        $test_name = 'an underscore of a name is no italic';
        $t->assert_text_not_contains($test_name, $md->to_html('idea_and_intro_page'), '<em>');
        // negative: html and a script link of the markdown are shown as text
        $test_name = 'the html of a markdown document is escaped';
        $t->assert_text_not_contains($test_name, $md->to_html('<script>x</script>'), '<script>');
        $test_name = '... and a javascript link is no link';
        $t->assert_text_not_contains($test_name, $md->to_html('[x](javascript:alert(1))'), 'href');
        $test_name = 'the alt text of an image stays the alt text';
        $t->assert_text_contains($test_name, $md->to_html('![server structure](server_structure.svg)'),
            'alt="server structure"');
        $test_name = '... also with a quote';
        $t->assert_text_contains($test_name, $md->to_html(self::IMG_ALT_QUOTE), self::IMG_ALT_QUOTE_HTML);
        // negative: a quote of the alt text, also of a code span in it, must not end the attribute
        $test_name = '... which never ends the attribute';
        $t->assert_text_not_contains($test_name, $md->to_html(self::IMG_ALT_QUOTE), '" onerror=');
        $test_name = '... also in a code span';
        $t->assert_text_not_contains($test_name, $md->to_html(self::IMG_ALT_CODE_QUOTE), '" onerror=');
        $test_name = 'the docs page has the title of the document';
        $docs_html = $html->docs_page(markdown::DOC_FAQ, $msg_ui);
        $t->assert_text_contains($test_name, $docs_html, '<h1 id="frequently-asked-questions">');
        $test_name = '... and the page frame with the footer';
        $t->assert_text_contains($test_name, $docs_html, '</' . html_base::BODY . '>');
        $doc_lock_tip = $mtr->txt(msg_id::DOC_CHANGE_ADMIN_ONLY);
        $test_name = '... and the navbar with a grey edit icon for a user who is no admin';
        $t->assert_text_contains($test_name, $docs_html, $doc_lock_tip);
        $test_name = '... but the edit menu without the hint for an admin';
        $docs_admin_html = $html->docs_page(markdown::DOC_FAQ, $msg_ui, users::SYSTEM_ADMIN_NAME, null, true);
        $t->assert_text_not_contains($test_name, $docs_admin_html, $doc_lock_tip);
        $test_name = 'an unknown document shows that it does not exist';
        $t->assert_text_contains($test_name, $html->docs_page('not_a_doc', $msg_ui), $mtr->txt(msg_id::DOC_NOT_FOUND));


        $t->subheader($ts . 'page font and colours');

        // the page head sets the font and the colours of config.yaml frontend.layout as the css
        // variables of the style files (see html_base::theme_style), the fallback without a config
        $t_val = new test_values($t);
        $cfg_keep = $ui_sys->cfg;
        $ui_sys->cfg = new config_ui();
        $head = $html->header_html(views::START_NAME, POD_NAME, new user_message_ui());
        $test_name = 'a page without a configured font has the fallback font';
        $t->assert_text_contains($test_name, $head, '--font-page: ' . def::FALLBACK_FONT . ';');
        $test_name = '... and the fallback colours of the page';
        $t->assert_text_contains($test_name, $head, '--page-link: ' . def::FALLBACK_PAGE_COLOURS['--page-link'][1] . ';');
        $test_name = '... with the green and the yellow of a decision';
        $t->assert_text_contains($test_name, $head, '--page-success: ' . def::FALLBACK_PAGE_COLOURS['--page-success'][1] . ';');
        $t->assert_text_contains($test_name, $head, '--page-warning: ' . def::FALLBACK_PAGE_COLOURS['--page-warning'][1] . ';');
        $t->assert_text_not_contains($test_name, $head, '--page-success: ' . def::FALLBACK_PAGE_COLOURS['--page-success'][2] . ';');
        $test_name = '... and of the editors in the light mode';
        $t->assert_text_contains($test_name, $head, '--bg: ' . def::FALLBACK_EDITOR_COLOURS['--bg'][1] . ';');
        // a user without a mode gets the light mode, so a page looks the same for every user
        $dark_query = '@media (prefers-color-scheme: dark)';
        $test_name = '... only in the light mode';
        $t->assert_text_not_contains($test_name, $head, $dark_query);
        $t->assert_text_not_contains($test_name, $head, '--page-white: ' . def::FALLBACK_PAGE_COLOURS['--page-white'][2] . ';');
        $test_name = 'the configured font is the font of the page';
        $font = '"Segoe UI", system-ui, sans-serif';
        $ui_sys->cfg = new config_ui($t_val->value_list_config_text([words::FONT], $font)->api_json([api_types::INCL_PHRASES]));
        $head = $html->header_html(views::START_NAME, POD_NAME, new user_message_ui());
        $t->assert_text_contains($test_name, $head, '--font-page: ' . $font . ';');
        // negative: a font that could end the css rule or the style element is not used
        $test_name = 'a configured font that could end the style element is not used';
        $ui_sys->cfg = new config_ui($t_val->value_list_config_text([words::FONT], 'x;}</style><b>')->api_json([api_types::INCL_PHRASES]));
        $font_msg = new user_message_ui();
        $head = $html->header_html(views::START_NAME, POD_NAME, $font_msg);
        $t->assert_text_not_contains($test_name, $head, '</style><b>');
        $test_name = '... but the fallback font';
        $t->assert_text_contains($test_name, $head, '--font-page: ' . def::FALLBACK_FONT . ';');
        $test_name = '... and is reported';
        $t->assert_false($test_name, $font_msg->is_ok());
        $test_name = 'the configured page colour is the colour of the page';
        $ui_sys->cfg = new config_ui($t_val->value_list_config_text(
            [words::COLOURS, words::PAGE, words::LINK], '#123456')->api_json([api_types::INCL_PHRASES]));
        $head = $html->header_html(views::START_NAME, POD_NAME, new user_message_ui());
        $t->assert_text_contains($test_name, $head, '--page-link: #123456;');
        // a dark colour has the names of its light colour too, so the light mode must not take it
        $test_name = 'a configured dark editor colour is the colour of the dark mode';
        $ui_sys->cfg = new config_ui($t_val->value_list_config_text(
            [words::COLOURS, words::EDITOR, words::DARK, words::BACKGROUND], '#222222')->api_json([api_types::INCL_PHRASES]));
        [$edit_light, $edit_dark] = $html->theme_colours(def::FALLBACK_EDITOR_COLOURS, [words::EDITOR, ...html_base::COLOUR_PATH], new user_message_ui());
        $t->assert_text_contains($test_name, $edit_dark, '--bg: #222222;');
        $test_name = '... but not of the light mode';
        $t->assert_text_contains($test_name, $edit_light, '--bg: ' . def::FALLBACK_EDITOR_COLOURS['--bg'][1] . ';');
        $test_name = 'the configured chart colour is the colour of the chart';
        $ui_sys->cfg = new config_ui($t_val->value_list_config_text(
            [words::COLOURS, words::CHART, words::GRID], '#345678')->api_json([api_types::INCL_PHRASES]));
        [$chart_light] = $html->theme_colours(def::FALLBACK_CHART_COLOURS, [words::CHART, ...html_base::COLOUR_PATH], new user_message_ui());
        $t->assert_text_contains($test_name, $chart_light, '--chart-grid: #345678;');
        // negative: a colour that could end the css rule or the style element is not used
        $test_name = 'a configured colour that could end the style element is not used';
        $ui_sys->cfg = new config_ui($t_val->value_list_config_text(
            [words::COLOURS, words::PAGE, words::LINK], 'red;}</style><b>')->api_json([api_types::INCL_PHRASES]));
        $colour_msg = new user_message_ui();
        $head = $html->header_html(views::START_NAME, POD_NAME, $colour_msg);
        $t->assert_text_not_contains($test_name, $head, '</style><b>');
        $test_name = '... but the fallback colour';
        $t->assert_text_contains($test_name, $head, '--page-link: ' . def::FALLBACK_PAGE_COLOURS['--page-link'][1] . ';');
        $test_name = '... and is reported';
        $t->assert_false($test_name, $colour_msg->is_ok());


        $t->subheader($ts . 'logo link');

        // the logo links to the home page of config.yaml frontend > layout > logo > url, so that it can be changed
        // without a code change
        $test_name = 'the logo links to the configured home page';
        $ui_sys->cfg = new config_ui($t_val->value_list_config_text(
            [words::LOGO, words::URL], self::LOGO_URL_START_PAGE)->api_json([api_types::INCL_PHRASES]));
        $t->assert_text_contains($test_name, $html->logo(), 'href="' . self::LOGO_URL_START_PAGE . '"');
        $test_name = '... also on a system page e.g. the login page';
        $t->assert_text_contains($test_name, $html->logo_flex(), 'href="' . self::LOGO_URL_START_PAGE . '"');
        // negative: a configured url with a script is not linked
        $test_name = 'a configured home page with a script is not linked by the logo';
        $ui_sys->cfg = new config_ui($t_val->value_list_config_text(
            [words::LOGO, words::URL], self::LOGO_URL_SCRIPT)->api_json([api_types::INCL_PHRASES]));
        $t->assert_text_not_contains($test_name, $html->logo(), 'href');
        // the warning of the blocked link is the expected result, so it is no open entry of the system log
        $test_name = '... and its warning is closed again';
        $msg_adm = new user_message($t->usr_admin); // the admin who closes the warning
        $blk_txt = $html->blocked_link_text(self::LOGO_URL_SCRIPT);
        $t->close_log($blk_txt, $msg_adm);
        $open_cnt = count($t->open_log_ids($blk_txt, $msg_adm));
        $t->assert($test_name, $open_cnt, 0, $t::TIMEOUT_LIMIT_DB, $msg_adm->text());
        // a browser ignores a tab or a leading control char of a url, so they do not hide a script from the check
        foreach (self::LINK_URLS_SCRIPT as $url) {
            $test_name = 'a link to ' . json_encode($url) . ' is shown as text';
            $t->assert($test_name, $html->ref($url, self::LINK_NAME, with_user: false), self::LINK_NAME);
            $t->close_log($html->blocked_link_text($url), $msg_adm);
        }
        // e.g. a line break of a url would else start a fake line in the system log
        $test_name = 'the warning of a blocked link shows a control char of the url encoded';
        $blk_txt = $html->blocked_link_text(self::LINK_URLS_SCRIPT[0]);
        $t->assert($test_name, $blk_txt, self::BLOCKED_LINK_TAB_TEXT);
        $test_name = '... and an url without one as it is';
        $blk_txt = $html->blocked_link_text(self::LOGO_URL_SCRIPT);
        $t->assert($test_name, $blk_txt, self::BLOCKED_LINK_TEXT);
        // a forward page with a blocked link opens the start page instead of reloading itself endlessly
        $test_name = 'a forward page with a blocked link opens the start page';
        $fwd_blk = $html->forward_url_page(self::LOGO_URL_SCRIPT);
        $t->assert_text_contains($test_name, $fwd_blk, 'content="0; url=/"');
        $t->assert_text_not_contains($test_name, $fwd_blk, self::LOGO_URL_SCRIPT);
        $t->close_log($html->blocked_link_text(self::LOGO_URL_SCRIPT), $msg_adm);
        // negative: a web, a relative and a mail url stay a link
        foreach (self::LINK_URLS_ALLOWED as $url) {
            $test_name = '... but a link to ' . $url . ' stays a link';
            $link_html = $html->ref($url, self::LINK_NAME, with_user: false);
            $t->assert_text_contains($test_name, $link_html, 'href="' . htmlspecialchars($url, ENT_QUOTES) . '"');
        }
        // negative: without a configured home page the logo links to the static start page
        $test_name = 'without a configured home page the logo links to the static start page';
        $ui_sys->cfg = new config_ui();
        $t->assert($test_name, $html->logo_url(), api::START_PAGE);
        // the logo of a German page opens the German start page, else the page language would be lost
        $test_name = '... of the language of the page';
        $lan_keep = $ui_sys->lan;
        $ui_sys->lan = languages::TRANSLATE;
        $logo_url = $html->logo_url();
        $ui_sys->lan = $lan_keep;
        $t->assert($test_name, $logo_url, api::HOST_SAME . self::START_PAGE_FILE_DE);


        $t->subheader($ts . 'dark and light mode');

        // a user who has chosen the dark mode gets the dark colours without asking the browser
        $nav_url = [url_var::MASK => views::WORD_ID, url_var::ID => word_names::ZH_ID];
        $ui_sys->cfg = new config_ui($t_val->value_list_config_number([triples::COLOUR_MODE], def::MODE_DARK)->api_json([api_types::INCL_PHRASES]));
        $head = $html->header_html(views::START_NAME, POD_NAME, new user_message_ui());
        $test_name = 'a user in the dark mode gets the dark colours';
        $t->assert_text_contains($test_name, $head, '--page-white: ' . def::FALLBACK_PAGE_COLOURS['--page-white'][2] . ';');
        $test_name = '... without asking the browser';
        $t->assert_text_not_contains($test_name, $head, $dark_query);
        $test_name = '... and without the light colours';
        $t->assert_text_not_contains($test_name, $head, '--page-white: ' . def::FALLBACK_PAGE_COLOURS['--page-white'][1] . ';');
        $test_name = '... and the dark bootstrap components';
        $t->assert_text_contains($test_name, $html->header('test', new user_message_ui()), 'data-bs-theme="dark"');
        $nav = $html->navbar(views::WORD_ID, $nav_url, users::SYSTEM_TEST_NAME);
        $test_name = '... and the switch to the light mode in the user menu';
        $t->assert_text_contains($test_name, $nav, $html->esc(msg_id::NAVBAR_LIGHT_MODE->text()));
        $test_name = '... with a tooltip';
        $t->assert_text_contains($test_name, $nav, $html->esc(msg_id::NAVBAR_LIGHT_MODE_TIP->text()));
        $test_name = '... but not to the dark mode';
        $t->assert_text_not_contains($test_name, $nav, $html->esc(msg_id::NAVBAR_DARK_MODE->text()));
        $test_name = '... and not hidden by the setting of the browser';
        $t->assert_text_not_contains($test_name, $nav, styles::THEME_TO_LIGHT);
        // a user who has chosen the light mode gets the light colours only
        $ui_sys->cfg = new config_ui($t_val->value_list_config_number([triples::COLOUR_MODE], def::MODE_LIGHT)->api_json([api_types::INCL_PHRASES]));
        $head = $html->header_html(views::START_NAME, POD_NAME, new user_message_ui());
        $test_name = 'a user in the light mode gets the light colours';
        $t->assert_text_contains($test_name, $head, '--page-white: ' . def::FALLBACK_PAGE_COLOURS['--page-white'][1] . ';');
        $test_name = '... without asking the browser';
        $t->assert_text_not_contains($test_name, $head, $dark_query);
        $test_name = '... and the light bootstrap components';
        $t->assert_text_not_contains($test_name, $html->header('test', new user_message_ui()), 'data-bs-theme');
        $test_name = '... and the switch to the dark mode in the user menu';
        $t->assert_text_contains($test_name, $html->navbar(views::WORD_ID, $nav_url, users::SYSTEM_TEST_NAME),
            $html->esc(msg_id::NAVBAR_DARK_MODE->text()));
        $test_name = '... and to the color mode';
        $t->assert_text_contains($test_name, $html->navbar(views::WORD_ID, $nav_url, users::SYSTEM_TEST_NAME),
            $html->esc(msg_id::NAVBAR_COLOR_MODE->text()));
        // negative: the rules of the color mode never change a page of another mode
        $test_name = '... but not the style of the color mode';
        $t->assert_text_not_contains($test_name, $head, files_shared::STYLE_COLOR);
        // a user who has chosen the color mode gets its colours and its style
        $ui_sys->cfg = new config_ui($t_val->value_list_config_number([triples::COLOUR_MODE], def::MODE_COLOR)->api_json([api_types::INCL_PHRASES]));
        $head = $html->header_html(views::START_NAME, POD_NAME, new user_message_ui());
        $test_name = 'a user in the color mode gets the style of the color mode';
        $t->assert_text_contains($test_name, $head, files_shared::STYLE_COLOR);
        $test_name = '... and its colours behind the light colours, so that they are used';
        $light_grey = '--page-grey: ' . def::FALLBACK_PAGE_COLOURS['--page-grey'][1] . ';';
        $t->assert_text_contains($test_name, strstr($head, $light_grey) ?: '', implode(' ', def::COLOR_MODE_COLOURS));
        $test_name = '... without asking the browser';
        $t->assert_text_not_contains($test_name, $head, $dark_query);
        $nav = $html->navbar(views::WORD_ID, $nav_url, users::SYSTEM_TEST_NAME);
        $test_name = '... and the switch to the light mode in the user menu';
        $t->assert_text_contains($test_name, $nav, $html->esc(msg_id::NAVBAR_LIGHT_MODE->text()));
        $test_name = '... and to the dark mode';
        $t->assert_text_contains($test_name, $nav, $html->esc(msg_id::NAVBAR_DARK_MODE->text()));
        $test_name = '... but not to the color mode';
        $t->assert_text_not_contains($test_name, $nav, $html->esc(msg_id::NAVBAR_COLOR_MODE->text()));
        // a user who follows the browser gets both switches, of which the css shows the one to the other mode
        $ui_sys->cfg = new config_ui($t_val->value_list_config_number([triples::COLOUR_MODE], def::MODE_BROWSER)->api_json([api_types::INCL_PHRASES]));
        $nav = $html->navbar(views::WORD_ID, $nav_url, users::SYSTEM_TEST_NAME);
        $test_name = 'a user who follows the browser gets the switch to the dark mode';
        $t->assert_text_contains($test_name, $nav, styles::THEME_TO_DARK);
        $test_name = '... and to the light mode';
        $t->assert_text_contains($test_name, $nav, styles::THEME_TO_LIGHT);
        // the dark colours of a user who follows the browser are only in the media query
        $head = $html->header_html(views::START_NAME, POD_NAME, new user_message_ui());
        $test_name = '... and the dark colours of the editors if the browser asks for them';
        $t->assert_text_contains($test_name, strstr($head, $dark_query) ?: '', '--bg: ' . def::FALLBACK_EDITOR_COLOURS['--bg'][2] . ';');
        $test_name = '... and of the page';
        $t->assert_text_contains($test_name, strstr($head, $dark_query) ?: '', '--page-white: ' . def::FALLBACK_PAGE_COLOURS['--page-white'][2] . ';');
        $test_name = '... but the light colours without the media query';
        $t->assert_text_contains($test_name, strstr($head, $dark_query, true) ?: '', '--page-white: ' . def::FALLBACK_PAGE_COLOURS['--page-white'][1] . ';');
        // negative: an ip user cannot keep the mode, so the user menu has no switch
        $test_name = 'an ip user gets no switch between the dark and the light mode';
        $t->assert_text_not_contains($test_name, $html->navbar(views::WORD_ID, $nav_url),
            $html->esc(msg_id::NAVBAR_DARK_MODE->text()));
        $ui_sys->cfg = $cfg_keep;


        $t->subheader($ts . 'selector');

        // TODO Prio 2 test the creation of a phrase list API JSON
        // TODO Prio 2 create a selector using a list an with a simple test page header an footer
        /*
        $sel = new html_selector();
        $sel->label = 'Test:';
        $sel->name = 'test_selector';
        $sel->form = 'test_form';
        $sel_lst = array();
        $sel_lst[1] = 'First';
        $sel_lst[2] = 'Second';
        $sel_lst[3] = 'Third (selected)';
        $sel_lst[4] = 'Fourth';
        $sel->lst = $sel_lst;
        $sel->selected = 3;
        $body = $html->form_start($sel->form);
        $body .= $sel->display_old();
        $body .= $html->form_end_with_submit($sel->name, []);
        $t->html_test($body, '', 'selector', $t);
        */

        // ... and check if the prepared sql name is unique
        //$t->assert_sql_name_unique($log_ui->dsp_hist_links_sql($db_con, true));

        // button add
        $url = $html->url_back(views::WORD_ADD_DETAIL_ID);
        $t->html_page_test(new button($url)->add(msg_id::WORD_ADD), '', 'button_add', $msg_ui);

        $t->subheader($ts . 'form field name and id');

        // the field name is the url var (the submitted key), the id is the user-readable
        // label; the label text must never become the submitted name (see field_id / url_mapper)
        global $mtr;
        $name_label = $mtr->txt(msg_id::FORM_FIELD_NAME);
        $name_id = strtolower($name_label);

        $test_name = 'text field submits the url var as name';
        $field = $html->input(url_var::NAME, msg_id::FORM_FIELD_NAME, 'math', html_base::INPUT_TEXT);
        $t->assert_text_contains($test_name, $field, 'name="' . url_var::NAME . '"');

        $test_name = '... and uses the readable label as the id';
        $t->assert_text_contains($test_name, $field, 'id="' . $name_id . '"');

        $test_name = '... never the label as the name nor the url var as the id';
        $t->assert_text_not_contains($test_name, $field, 'name="' . $name_label . '"');
        $t->assert_text_not_contains($test_name, $field, 'id="' . url_var::NAME . '"');

        // a second form on the same page suffixes the url var (e.g. '_add'); the id must
        // carry the same suffix so it stays unique next to the un-suffixed edit form field
        $test_name = 'suffixed url var keeps the id unique';
        $field_add = $html->input(url_var::NAME . '_add', msg_id::FORM_FIELD_NAME, '', html_base::INPUT_TEXT);
        $t->assert_text_contains($test_name, $field_add, 'name="' . url_var::NAME . '_add"');
        $t->assert_text_contains($test_name, $field_add, 'id="' . $name_id . '_add"');

        $test_name = 'add and edit field ids differ on the same page';
        $t->assert_text_not_contains($test_name, $field_add, 'id="' . $name_id . '"');

        // form_field pairs a <label for> with the input id; both must use the same field_id
        $test_name = 'form_field links label for to the input id';
        $labelled = $html->form_field(url_var::NAME, msg_id::FORM_FIELD_NAME, 'math');
        $t->assert_text_contains($test_name, $labelled, 'for="' . $name_id . '"');
        $t->assert_text_contains($test_name, $labelled, 'id="' . $name_id . '"');

        $test_name = '... and keeps the pair unique for a suffixed field';
        $labelled_add = $html->form_field(url_var::NAME . '_add', msg_id::FORM_FIELD_NAME, '');
        $t->assert_text_contains($test_name, $labelled_add, 'for="' . $name_id . '_add"');
        $t->assert_text_contains($test_name, $labelled_add, 'id="' . $name_id . '_add"');

        // the plain input of the simple forms (login, signup, ...) links its label to the field the same way
        $test_name = 'form_input links the label to the input id';
        $plain = $html->form_input(html_base::INPUT_TEXT, url_var::USERNAME_HUMAN, '', 'username or email');
        $t->assert_text_contains($test_name, $plain, '<label for="username_or_email">username or email</label>');
        $t->assert_text_contains($test_name, $plain, 'id="username_or_email"');
        $t->assert_text_contains($test_name, $plain, 'name="' . url_var::USERNAME_HUMAN . '"');
        // negative: a field without a label gets neither a label nor an id
        $test_name = '... and a field without a label has no label tag and no id';
        $plain_no_label = $html->form_input(html_base::INPUT_NUMBER, url_var::NUMERIC_VALUE, '3');
        $t->assert_text_not_contains($test_name, $plain_no_label, '<label');
        $t->assert_text_not_contains($test_name, $plain_no_label, ' id="');

        // an error text is an inline text with the danger style that keeps its html e.g. the <b> of a message
        $test_name = 'an error text is a red inline text';
        $err_html = $html->dsp_err('data <b>may get lost</b>');
        $t->assert($test_name, $err_html, '<span class="' . styles::TEXT_DANGER . '">data <b>may get lost</b></span>');
        // negative: a <style> tag is a stylesheet and the browser does not show its text
        $test_name = '... and never a style tag';
        $t->assert_text_not_contains($test_name, $err_html, '<style');
        // negative: the text is shown as it is, so no tag is added to a plain text
        $test_name = '... and a plain error text gets no tag added';
        $plain_err_html = $html->dsp_err('plain text');
        $t->assert_text_contains($test_name, $plain_err_html, '>plain text<');
        $t->assert_text_not_contains($test_name, $plain_err_html, '<b>');

        $t->subheader($ts . 'html elements');

        // a named button posts its name as a url key and the label is the accessible name of an icon button
        $test_name = 'a named button posts its name';
        $post_btn = $html->button_bs('add', '', '', url_var::POST_SUBMIT, 'add a value');
        $t->assert_text_contains($test_name, $post_btn, html_base::NAME . '="' . url_var::POST_SUBMIT . '"');
        $t->assert_text_contains($test_name, $post_btn, html_base::ARIA_LABEL . '="add a value"');
        $test_name = '... and a plain button neither posts a name nor has an accessible name';
        $plain_btn = $html->button_bs('add');
        $t->assert_text_not_contains($test_name, $plain_btn, html_base::NAME . '="');
        $t->assert_text_not_contains($test_name, $plain_btn, html_base::ARIA_LABEL);

        // the submit button posts the submit url var; the shown text is the value and never the name
        $test_name = 'the submit button posts the submit url var';
        $t->assert_text_contains($test_name, $html->form_submit('Link'), html_base::NAME . '="' . url_var::POST_SUBMIT . '"');
        $test_name = '... and never the shown text as the name';
        $t->assert_text_not_contains($test_name, $html->form_submit('Link'), html_base::NAME . '="Link"');

        // a number input writes only the limits that are given, so the browser enforces no limit by default
        $test_name = 'a number input writes the given limits';
        $num_input = $html->input_number(url_var::NUMERIC_VALUE, 0.5, 0, 1, 0.01, 'value_form');
        $t->assert_text_contains($test_name, $num_input, 'min="0" max="1" step="0.01"');
        $t->assert_text_contains($test_name, $num_input, html_base::FORM . '="value_form"');
        $test_name = '... and an input without limits and form has neither';
        $free_input = $html->input_number(url_var::NUMERIC_VALUE, null, null, null, null);
        $t->assert_text_not_contains($test_name, $free_input, html_base::VALUE . '=');
        $t->assert_text_not_contains($test_name, $free_input, 'min=');
        $t->assert_text_not_contains($test_name, $free_input, html_base::FORM . '=');
        // a slider that is not moved would else send 8800, because the browser only offers full steps
        $test_name = 'the steps of a slider include the shown number';
        $t->assert_text_contains($test_name, $html->input_range(url_var::NUMERIC_VALUE, 8826, 3000, 20000, 100),
            'type="range" name="n" id="n" value="8826" min="3026" max="20000" step="100"');
        // negative: a number on a step keeps the limit, also if the division has a rounding error
        $test_name = '... but the lowest number stays for a number on a step';
        $t->assert_text_contains($test_name, $html->input_range(url_var::NUMERIC_VALUE, 1.63, 0.5, 5, 0.01), 'min="0.5"');
        $test_name = '... and for a number below it';
        $t->assert_text_contains($test_name, $html->input_range(url_var::NUMERIC_VALUE, 0, 0.5, 5, 0.01), 'min="0.5"');

        // the link to an object escapes the name, so a name with a tag cannot inject html
        $test_name = 'the link to an object shows the name';
        $obj_link = $html->ref_view(views::WORD_ID, word_names::MATH_ID, word_names::MATH);
        $t->assert_text_contains($test_name, $obj_link, '>' . word_names::MATH . '</' . html_base::A . '>');
        $test_name = '... and a name with a tag is shown as text, not as html';
        $tag_link = $html->ref_view(views::WORD_ID, word_names::MATH_ID, '<b>' . word_names::MATH . '</b>');
        $t->assert_text_not_contains($test_name, $tag_link, '<b>');

        // the link to a frame e.g. the pdf report of a calculator page has the icon of its kind in front of its text
        $test_name = 'the link to a frame shows the icon in front of its text';
        $frame_link = $html->ref_to_frame(api::MAIN_SCRIPT, word_names::MATH, styles::CALC_REPORT_FRAME, styles::CALC_BUTTON_LINK, icons::CALC_REPORT, word_names::MATH);
        $frame_text = icons::CALC_REPORT . '"></' . html_base::I . '> ' . word_names::MATH . '</' . html_base::A . '>';
        $t->assert_text_contains($test_name, $frame_link, $frame_text);
        $test_name = '... with its tooltip';
        $t->assert_text_contains($test_name, $frame_link, html_base::TITLE_HTML . '="' . word_names::MATH . '"');
        $test_name = '... and a text with a tag is shown as text, not as html';
        $tag_frame = $html->ref_to_frame(api::MAIN_SCRIPT, '<b>' . word_names::MATH . '</b>', styles::CALC_REPORT_FRAME, styles::CALC_BUTTON_LINK, icons::CALC_REPORT, '');
        $t->assert_text_not_contains($test_name, $tag_frame, '<b>');
        $test_name = '... and without a tooltip it has no title';
        $t->assert_text_not_contains($test_name, $tag_frame, html_base::TITLE_HTML . '="');

        // the tooltip of a button is an attribute value, so its quotes are escaped too
        $test_name = 'a button shows its tooltip with the quotes escaped';
        $title_btn = $html->button(word_names::MATH, html_base::BUTTON, '', '', '"' . word_names::MATH . '"');
        $t->assert_text_contains($test_name, $title_btn, html_base::TITLE_HTML . '="&quot;' . word_names::MATH . '&quot;"');
        $test_name = '... and a button without a tooltip has no title';
        $plain_title_btn = $html->button(word_names::MATH, html_base::BUTTON);
        $t->assert_text_not_contains($test_name, $plain_title_btn, html_base::TITLE_HTML . '="');

        // a heading shows the title and gets a style class only if a style is given
        $test_name = 'a heading shows the title';
        $t->assert_text_contains($test_name, $html->text_h2('names'), '>names</');
        $test_name = '... without a style class if none is given';
        $t->assert_text_not_contains($test_name, $html->text_h2('names'), html_base::CLASS_HTML . '=');


        $t->subheader($ts . 'base helpers');

        // only the vars that name the page travel with a link, so the form state e.g. the name is dropped
        $test_name = 'page_url_array keeps the page vars';
        $page_par = [url_var::MASK => views::WORD_ID, url_var::ID => word_names::MATH_ID, url_var::NAME => word_names::MATH];
        $page_only = html_base::page_url_array($page_par);
        $t->assert($test_name, $page_only, [url_var::MASK => views::WORD_ID, url_var::ID => word_names::MATH_ID]);

        // negative: the id 0 of a page without an object names nothing, so no page var is left
        $test_name = 'page_url_array of a page without object';
        $no_page_par = [url_var::ID => 0, url_var::NAME => word_names::MATH];
        $no_page = html_base::page_url_array($no_page_par);
        $t->assert($test_name, $no_page, []);

        // an edit view sends the db value of each field with the pre prefix to detect what the user has changed
        $test_name = 'pre_url_array prefixes a field';
        $pre_arr = html_base::pre_url_array([url_var::NAME => word_names::MATH]);
        $t->assert($test_name, $pre_arr, [url_var::PRE . url_var::NAME => word_names::MATH]);

        // negative: a link var is never prefixed a second time, because '87p' names no url var
        $test_name = 'pre_url_array skips a prefixed var';
        $link_pre_arr = html_base::pre_url_array([url_var::LINK . url_var::PHRASE => word_names::MATH_ID]);
        $t->assert($test_name, $link_pre_arr, []);

        // the db values of an edit view as url part with each value encoded for the url
        $test_name = 'pre_url_part of two fields';
        $pre_part = $html->pre_url_part([url_var::NAME => word_names::MIO_SHORT, url_var::DESCRIPTION => word_names::MIO_SHORT_COM]);
        $expected = url_var::PRE . url_var::NAME . url_var::EQ . word_names::MIO_SHORT . url_var::ADD
            . url_var::PRE . url_var::DESCRIPTION . url_var::EQ . str_replace(' ', '%20', word_names::MIO_SHORT_COM);
        $t->assert($test_name, $pre_part, $expected);

        // negative: without a field no url part
        $test_name = 'pre_url_part without field';
        $no_pre_part = $html->pre_url_part([]);
        $t->assert($test_name, $no_pre_part, '');

        // each var of the calling page gets the back prefix, so that the called page can return to it
        $test_name = 'prefixed_url_array adds the prefix';
        $back_par = [url_var::MASK => views::WORD_ID, url_var::ID => word_names::MATH_ID];
        $back_arr = html_base::prefixed_url_array($back_par, url_var::BACK);
        $t->assert($test_name, $back_arr, [url_var::BACK . url_var::MASK => views::WORD_ID, url_var::BACK . url_var::ID => word_names::MATH_ID]);

        // negative: a db value of an edit view is never prefixed again, because '98k' names no url var
        $test_name = 'prefixed_url_array skips a prefixed var';
        $pre_back_arr = html_base::prefixed_url_array([url_var::PRE . url_var::NAME => word_names::MATH], url_var::BACK);
        $t->assert($test_name, $pre_back_arr, []);

        // a url var that the url carries already is replaced in front of the anchor, so the anchor stays last
        $test_name = 'url_set_par replaces the value';
        $mask_url = api::MAIN_SCRIPT . url_var::PAR . url_var::MASK . url_var::EQ . views::WORD_ID . url_var::ADD;
        $anchor = url_var::ANCHOR . words::CHANGES;
        $old_tab_url = $mask_url . url_var::TAB . url_var::EQ . '1' . $anchor;
        $tab_url = html_base::url_set_par($old_tab_url, url_var::TAB, '2');
        $t->assert($test_name, $tab_url, $mask_url . url_var::TAB . url_var::EQ . '2' . $anchor);

        // negative: the back key '9tb' is not the key 'tb', so the value is added and the back key kept
        $test_name = 'url_set_par keeps a back key';
        $back_url = api::MAIN_SCRIPT . url_var::PAR . url_var::BACK . url_var::TAB . url_var::EQ . '1';
        $back_tab_url = html_base::url_set_par($back_url, url_var::TAB, '2');
        $t->assert($test_name, $back_tab_url, $back_url . url_var::ADD . url_var::TAB . url_var::EQ . '2');

        // a url without parameters gets the value as its first parameter, encoded for the url
        $test_name = 'url_set_par adds the first parameter';
        $pattern_url = html_base::url_set_par(api::MAIN_SCRIPT, url_var::PATTERN, 'a b&c');
        $t->assert($test_name, $pattern_url, api::MAIN_SCRIPT . url_var::PAR . url_var::PATTERN . url_var::EQ . 'a%20b%26c');

        // the session token of a get action link is the first parameter of a url without one
        $test_name = 'url_with_token starts the parameters';
        $token_url = $html->url_with_token(api::MAIN_SCRIPT);
        $t->assert_text_starts($test_name, $token_url, api::MAIN_SCRIPT . url_var::PAR . url_var::SESSION_TOKEN . url_var::EQ);

        // negative: a url with parameters gets the token as one more parameter and never a second '?'
        $test_name = 'url_with_token adds to the parameters';
        $logout_url = $html->url_with_token(api::LOGOUT_SCRIPT);
        $t->assert_text_starts($test_name, $logout_url, api::LOGOUT_SCRIPT . url_var::ADD . url_var::SESSION_TOKEN . url_var::EQ);

        // the link to an external page shows the name and the description as its tooltip
        $test_name = 'url_ex links the external key';
        $ext_url = ref_types::WIKIDATA_ITEM_URL . refs::MATH_KEY;
        $ext_link = $html->url_ex(ref_types::WIKIDATA_ITEM_URL, refs::MATH_KEY, word_names::MATH, refs::MATH_COM);
        $t->assert($test_name, $ext_link, '<a href="' . $ext_url . '" title="' . refs::MATH_COM . '">' . word_names::MATH . '</a>');

        // negative: the name is escaped exactly once, so a tag of the name is shown as text
        $test_name = 'url_ex shows a tag of the name as text';
        $tag_ext_link = $html->url_ex(ref_types::WIKIDATA_ITEM_URL, refs::MATH_KEY, '<b>' . word_names::MATH . '</b>', '');
        $t->assert_text_contains($test_name, $tag_ext_link, '>&lt;b&gt;' . word_names::MATH . '&lt;/b&gt;</a>');

        // the id of a tab is also the url fragment that selects the tab, so it has neither a blank nor a capital
        $test_name = 'tab_id of a label with a blank';
        $tab_id = $html->tab_id('User Changes');
        $t->assert($test_name, $tab_id, 'user_changes');

        // negative: a label that is an id already stays as it is
        $test_name = 'tab_id of a plain label';
        $plain_tab_id = $html->tab_id('changes');
        $t->assert($test_name, $plain_tab_id, 'changes');

        // two texts are joined by the separator
        $test_name = 'concat_text of two texts';
        $both_txt = $html->concat_text(word_names::MATH, word_names::CO2, ' / ');
        $t->assert($test_name, $both_txt, word_names::MATH . ' / ' . word_names::CO2);

        // negative: without the first text the second text is shown without the separator
        $test_name = 'concat_text without the first text';
        $right_txt = $html->concat_text('', word_names::CO2, ' / ');
        $t->assert($test_name, $right_txt, word_names::CO2);

        // negative: without the second text the first text is shown without the separator
        $test_name = 'concat_text without the second text';
        $left_txt = $html->concat_text(word_names::MATH, '', ' / ');
        $t->assert($test_name, $left_txt, word_names::MATH);

        // the entries of a list are joined by the entry separator, which is the fallback in the empty test config
        $test_name = 'concat_entry_text of two texts';
        $entry_txt = $html->concat_entry_text(word_names::MATH, word_names::CO2, $msg_ui);
        $t->assert($test_name, $entry_txt, word_names::MATH . def::FALLBACK_ENTRY_SEPARATOR . word_names::CO2);

        // negative: a single entry gets no separator
        $test_name = 'concat_entry_text of one text';
        $one_entry_txt = $html->concat_entry_text(word_names::MATH, '', $msg_ui);
        $t->assert($test_name, $one_entry_txt, word_names::MATH);

        // two categories are joined by the category separator, which is the fallback in the empty test config
        $test_name = 'concat_category_text of two texts';
        $category_txt = $html->concat_category_text(word_names::MATH, word_names::CO2, $msg_ui);
        $t->assert($test_name, $category_txt, word_names::MATH . def::FALLBACK_CATEGORY_SEPARATOR . word_names::CO2);

        // negative: a single category gets no separator
        $test_name = 'concat_category_text of one text';
        $one_category_txt = $html->concat_category_text('', word_names::CO2, $msg_ui);
        $t->assert($test_name, $one_category_txt, word_names::CO2);

        // the parts of a page title are joined by the title separator, which is the fallback in the empty test config
        $test_name = 'concat_title_text of two texts';
        $title_txt = $html->concat_title_text(word_names::MATH, POD_NAME, $msg_ui);
        $t->assert($test_name, $title_txt, word_names::MATH . def::FALLBACK_TITLE_SEPARATOR . POD_NAME);

        // negative: a title of one part gets no separator
        $test_name = 'concat_title_text of one text';
        $one_title_txt = $html->concat_title_text('', POD_NAME, $msg_ui);
        $t->assert($test_name, $one_title_txt, POD_NAME);

        // a user who has chosen the dark mode e.g. to check the mode and the colours of the page
        $dark_lst = $t_val->value_list_config_number([triples::COLOUR_MODE], def::MODE_DARK);
        $cfg_dark = new config_ui($dark_lst->api_json([api_types::INCL_PHRASES]));

        // the mode that the user has chosen is the mode of every page
        $test_name = 'theme_mode of a user in the dark mode';
        $ui_sys->cfg = $cfg_dark;
        $dark_mode = $html->theme_mode();
        $ui_sys->cfg = $cfg_keep;
        $t->assert_same($test_name, $dark_mode, def::MODE_DARK);

        // negative: a configured mode that is neither the browser, the light nor the dark mode is the light mode
        $test_name = 'theme_mode of an unknown mode';
        $unknown_lst = $t_val->value_list_config_number([triples::COLOUR_MODE], 9);
        $ui_sys->cfg = new config_ui($unknown_lst->api_json([api_types::INCL_PHRASES]));
        $unknown_mode = $html->theme_mode();
        $ui_sys->cfg = $cfg_keep;
        $t->assert_same($test_name, $unknown_mode, def::FALLBACK_MODE);

        // a user without a configured mode gets the light colours only, so a page looks the same for every user
        $test_name = 'theme_css without a configured mode';
        $light_css = $html->theme_css('--bg: #fff;', '--bg: #000;');
        $t->assert($test_name, $light_css, ':root { --bg: #fff; color-scheme: light; }' . "\n");

        // negative: a user in the dark mode gets the dark colours only and the browser is not asked
        $test_name = 'theme_css of a user in the dark mode';
        $ui_sys->cfg = $cfg_dark;
        $dark_css = $html->theme_css('--bg: #fff;', '--bg: #000;');
        $ui_sys->cfg = $cfg_keep;
        $t->assert($test_name, $dark_css, ':root { --bg: #000; color-scheme: dark; }' . "\n");

        // the table design of config.yaml is the design of every table whose url names none
        $test_name = 'table_design_configured';
        $design_lst = $t_val->value_list_config_text([words::TABLE, words::DESIGN], words::BORDERED);
        $ui_sys->cfg = new config_ui($design_lst->api_json([api_types::INCL_PHRASES]));
        $design = $html->table_design_configured();
        $ui_sys->cfg = $cfg_keep;
        $t->assert($test_name, $design, words::BORDERED);

        // negative: without a configured design a table has the default design
        $test_name = 'table_design_configured without config';
        $default_design = $html->table_design_configured();
        $t->assert($test_name, $default_design, def::TABLE_DESIGN_DEFAULT);

        // a column of a side by side row wraps below the previous one on a small screen; four fit at the max width
        $test_name = 'div_row_wrapping_cols wraps a column';
        $cols_html = $html->div_row_wrapping_cols([word_names::MATH], $msg_ui);
        $t->assert_text_contains($test_name, $cols_html, '<div class="col" style="min-width: min(700px, 100%)">' . word_names::MATH . '</div>');

        // negative: an empty column is skipped, so it takes no place on the screen
        $test_name = 'div_row_wrapping_cols skips an empty column';
        $no_cols_html = $html->div_row_wrapping_cols([''], $msg_ui);
        $t->assert_text_not_contains($test_name, $no_cols_html, 'class="col"');

        // a font icon is an empty pair of tags with the icon class
        $test_name = 'icon';
        $edit_icon = $html->icon(icons::EDIT);
        $t->assert($test_name, $edit_icon, '<i class="' . icons::EDIT . '"></i>');

        // negative: a plain icon has no tooltip, which icon_with_title adds
        $test_name = 'icon without tooltip';
        $del_icon = $html->icon(icons::DEL);
        $t->assert_text_not_contains($test_name, $del_icon, html_base::TITLE_HTML . '=');

        // the text behind the icon of a button or a link
        $test_name = 'icon_and_text';
        $icon_txt = $html->icon_and_text(icons::CALC_REPORT, word_names::MATH);
        $t->assert($test_name, $icon_txt, '<i class="' . icons::CALC_REPORT . '"></i> ' . word_names::MATH);

        // negative: the text is escaped exactly once, so a tag of the text is shown as text
        $test_name = 'icon_and_text shows a tag as text';
        $tag_icon_txt = $html->icon_and_text(icons::CALC_REPORT, '<b>' . word_names::MATH . '</b>');
        $t->assert_text_ends($test_name, $tag_icon_txt, '</i> &lt;b&gt;' . word_names::MATH . '&lt;/b&gt;');

        // the icon of the show password toggle has an additional class and a tooltip with the quotes escaped
        $test_name = 'icon_with_title';
        $show_icon = $html->icon_with_title(icons::PASSWORD_SHOW, html_base::CLASS_PASSWORD_ICON_SHOW, '"' . word_names::MATH . '"');
        $t->assert($test_name, $show_icon, '<i class="' . icons::PASSWORD_SHOW . ' ' . html_base::CLASS_PASSWORD_ICON_SHOW . '" title="&quot;' . word_names::MATH . '&quot;"></i>');

        // negative: without an additional class and a tooltip only the icon class
        $test_name = 'icon_with_title without class and title';
        $plain_show_icon = $html->icon_with_title(icons::PASSWORD_SHOW);
        $t->assert($test_name, $plain_show_icon, '<i class="' . icons::PASSWORD_SHOW . '"></i>');

        // a button that shows only an icon names what it does as its tooltip and for a screen reader
        $test_name = 'button_icon names what it does';
        $icon_btn = $html->button_icon($del_icon, word_names::MATH, styles::CALC_BUTTON_REMOVE);
        $t->assert_text_contains($test_name, $icon_btn, 'title="' . word_names::MATH . '" aria-label="' . word_names::MATH . '"><i class="' . icons::DEL . '"></i></button>');

        // negative: a tag of the title is escaped, so it cannot add html
        $test_name = 'button_icon shows a tag of the title as text';
        $tag_icon_btn = $html->button_icon($del_icon, '<b>' . word_names::MATH . '</b>', styles::CALC_BUTTON_REMOVE);
        $t->assert_text_not_contains($test_name, $tag_icon_btn, '<b>');

        // negative: a quote of the title is escaped, so it cannot end the attribute and add another one
        $test_name = 'button_icon escapes a quote of the title';
        $quote_icon_btn = $html->button_icon($del_icon, '"' . word_names::MATH . '"', styles::CALC_BUTTON_REMOVE);
        $t->assert_text_contains($test_name, $quote_icon_btn, 'aria-label="&quot;' . word_names::MATH . '&quot;"');

        // the frame of e.g. the pdf report is the target of a link by its name and has a title for a screen reader
        $test_name = 'frame';
        $frame_html = $html->frame(styles::CALC_REPORT_FRAME, word_names::MATH);
        $t->assert($test_name, $frame_html, '<iframe name="' . styles::CALC_REPORT_FRAME . '" class="' . styles::CALC_REPORT_FRAME . '" title="' . word_names::MATH . '"></iframe>');

        // negative: a tag of the title is escaped, so it cannot add html
        $test_name = 'frame shows a tag of the title as text';
        $tag_frame_html = $html->frame(styles::CALC_REPORT_FRAME, '<b>' . word_names::MATH . '</b>');
        $t->assert_text_not_contains($test_name, $tag_frame_html, '<b>');

        // negative: a quote of the title is escaped, so it cannot end the attribute and add another one
        $test_name = 'frame escapes a quote of the title';
        $quote_frame_html = $html->frame(styles::CALC_REPORT_FRAME, '"' . word_names::MATH . '"');
        $t->assert_text_contains($test_name, $quote_frame_html, 'title="&quot;' . word_names::MATH . '&quot;"');

        // an image with its class and the alt text with the quotes escaped, because it is an attribute value
        $test_name = 'img';
        $logo_img = $html->img(files_shared::LOGO, '"' . word_names::MATH . '"', html_base::CLASS_LOGO_BIG);
        $t->assert($test_name, $logo_img, '<img src="' . files_shared::LOGO . '" alt="&quot;' . word_names::MATH . '&quot;" class="' . html_base::CLASS_LOGO_BIG . '">');

        // negative: an image without a class has no class attribute
        $test_name = 'img without class';
        $plain_img = $html->img(files_shared::LOGO, word_names::MATH);
        $t->assert($test_name, $plain_img, '<img src="' . files_shared::LOGO . '" alt="' . word_names::MATH . '">');

        // a text with a mouseover text whose quotes are escaped, because it is an attribute value
        $test_name = 'with_title';
        $math_title = $html->with_title(word_names::MATH, '"' . word_names::MATH . '"');
        $t->assert($test_name, $math_title, '<span title="&quot;' . word_names::MATH . '&quot;">' . word_names::MATH . '</span>');

        // negative: the text is html that the caller has escaped, so it is not escaped a second time
        $test_name = 'with_title keeps an escaped text';
        $esc_title = $html->with_title('&lt;b&gt;', word_names::MATH);
        $t->assert_text_contains($test_name, $esc_title, '>&lt;b&gt;</span>');

        // one row of a description list with the mouseover text of the term
        $test_name = 'definition';
        $math_def = $html->definition(word_names::MATH, word_names::CO2, '"' . word_names::MATH . '"');
        $t->assert($test_name, $math_def, '<dl><dt title="&quot;' . word_names::MATH . '&quot;">' . word_names::MATH . '</dt><dd>' . word_names::CO2 . '</dd></dl>');

        // negative: a term without a mouseover text has no title
        $test_name = 'definition without title';
        $plain_def = $html->definition(word_names::MATH, word_names::CO2);
        $t->assert($test_name, $plain_def, '<dl><dt>' . word_names::MATH . '</dt><dd>' . word_names::CO2 . '</dd></dl>');

        // the part of a text that matches the search is highlighted
        $test_name = 'mark';
        $math_mark = $html->mark(word_names::MATH);
        $t->assert($test_name, $math_mark, '<mark>' . word_names::MATH . '</mark>');

        // negative: the text is escaped by the caller, so it is not escaped a second time
        $test_name = 'mark keeps an escaped text';
        $esc_mark = $html->mark('&lt;b&gt;');
        $t->assert($test_name, $esc_mark, '<mark>&lt;b&gt;</mark>');

        // the browser suggests each given text without javascript
        $test_name = 'search_input suggests the texts';
        $suggest_html = $html->search_input(url_var::PATTERN, '', 'settings', [word_names::MATH]);
        $t->assert_text_contains($test_name, $suggest_html, '<datalist id="settings"><option value="' . word_names::MATH . '"></option></datalist>');

        // negative: a search with quotes is shown again escaped and without suggestions the list is empty
        $test_name = 'search_input without suggestions';
        $no_suggest_html = $html->search_input(url_var::PATTERN, '"' . word_names::MATH . '"', 'settings', []);
        $t->assert_text_contains($test_name, $no_suggest_html, 'value="&quot;' . word_names::MATH . '&quot;"><datalist id="settings"></datalist>');

        // a list with its style
        $test_name = 'list_unsorted';
        $value_lst = $html->list_unsorted('<li>' . word_names::MATH . '</li>', styles::VALUE_ITEMS);
        $t->assert($test_name, $value_lst, '<ul class="' . styles::VALUE_ITEMS . '"><li>' . word_names::MATH . '</li></ul>');

        // negative: a list without a style has no class attribute
        $test_name = 'list_unsorted without style';
        $plain_lst = $html->list_unsorted('<li>' . word_names::MATH . '</li>');
        $t->assert($test_name, $plain_lst, '<ul><li>' . word_names::MATH . '</li></ul>');

        // a text to copy e.g. a table as csv is escaped exactly once, so the user copies the text as it is
        $test_name = 'text_area_read_only';
        $csv_area = $html->text_area_read_only('<b>' . word_names::MATH . '</b>', word_names::CO2);
        $t->assert($test_name, $csv_area, '<textarea readonly rows="' . html_base::TEXTAREA_ROWS . '" aria-label="' . word_names::CO2 . '">&lt;b&gt;' . word_names::MATH . '&lt;/b&gt;</textarea>');

        // negative: with a style the text area gets the class
        $test_name = 'text_area_read_only with style';
        $wide_area = $html->text_area_read_only(word_names::MATH, word_names::CO2, styles::STYLE_GREY);
        $t->assert_text_contains($test_name, $wide_area, 'aria-label="' . word_names::CO2 . '" class="' . styles::STYLE_GREY . '">');

        // a number in a table cell has no label of its own, so the label is the accessible name
        $test_name = 'input_number_cell';
        $num_cell = $html->input_number_cell(url_var::NUMERIC_VALUE, '0.5', word_names::MATH, 'calc');
        $expected = '<input type="number" name="' . url_var::NUMERIC_VALUE . '" id="' . url_var::NUMERIC_VALUE
            . '" value="0.5" step="any" aria-label="' . word_names::MATH . '" form="calc">';
        $t->assert($test_name, $num_cell, $expected);

        // negative: a label with quotes is escaped, so it cannot end the attribute
        $test_name = 'input_number_cell escapes the label';
        $quote_cell = $html->input_number_cell(url_var::NUMERIC_VALUE, '0.5', '"' . word_names::MATH . '"', 'calc');
        $t->assert_text_contains($test_name, $quote_cell, 'aria-label="&quot;' . word_names::MATH . '&quot;"');

        // a label without a form field with its style
        $test_name = 'label_no_for';
        $grey_label = $html->label_no_for(word_names::MATH, styles::STYLE_GREY);
        $t->assert($test_name, $grey_label, '<label class="' . styles::STYLE_GREY . '">' . word_names::MATH . '</label>');

        // negative: a label without a style has no class attribute
        $test_name = 'label_no_for without style';
        $plain_label = $html->label_no_for(word_names::MATH);
        $t->assert($test_name, $plain_label, '<label>' . word_names::MATH . '</label>');

        // a heading with its style
        $test_name = 'h2';
        $grey_h2 = html_base::h2(word_names::MATH, styles::STYLE_GREY);
        $t->assert($test_name, $grey_h2, '<h2 class="' . styles::STYLE_GREY . '">' . word_names::MATH . '</h2>');

        // negative: a heading without a style has no class attribute
        $test_name = 'h2 without style';
        $plain_h2 = html_base::h2(word_names::MATH);
        $t->assert($test_name, $plain_h2, '<h2>' . word_names::MATH . '</h2>');

        // a block with the given style
        $test_name = 'div_bs';
        $grey_div = $html->div_bs(word_names::MATH, styles::STYLE_GREY);
        $t->assert($test_name, $grey_div, '<div class="' . styles::STYLE_GREY . '">' . word_names::MATH . '</div>');

        // negative: without a style the block is the default bootstrap column
        $test_name = 'div_bs without style';
        $default_div = $html->div_bs(word_names::MATH);
        $t->assert($test_name, $default_div, '<div class="' . view_styles::DEFAULT . '">' . word_names::MATH . '</div>');

        // a done action is confirmed in green and the html of the caller e.g. a link is kept
        $test_name = 'dsp_notification_html of a success';
        $ok_note = $html->dsp_notification_html('<b>' . word_names::MATH . '</b>', true);
        $t->assert($test_name, $ok_note, '<div class="' . html_base::CLASS_NOTIFICATION_SUCCESS . '"><b>' . word_names::MATH . '</b></div>' . "\n");

        // negative: an issue is shown in the warning colour
        $test_name = 'dsp_notification_html of an issue';
        $issue_note = $html->dsp_notification_html(word_names::MATH);
        $t->assert($test_name, $issue_note, '<div class="' . html_base::CLASS_NOTIFICATION . '">' . word_names::MATH . '</div>' . "\n");

        // one header cell for each column name
        $test_name = 'th_row';
        $head_row = $html->th_row([word_names::MATH, word_names::CO2]);
        $t->assert($test_name, $head_row, '<th>' . word_names::MATH . '</th><th>' . word_names::CO2 . '</th>');

        // negative: no column no header cell
        $test_name = 'th_row without column';
        $no_head_row = $html->th_row([]);
        $t->assert($test_name, $no_head_row, '');

        // a password that may be overwritten is shown with the quotes escaped and has the css-only show toggle
        $test_name = 'form_input_password with value';
        $pw_html = $html->form_input_password(url_var::USER_PASSWORD, word_names::MATH, html_base::AUTOCOMPLETE_NEW_PW, self::DUMMY_PASSWORD);
        $t->assert_text_contains($test_name, $pw_html, 'value="dummy &quot;password&quot;" autocomplete="' . html_base::AUTOCOMPLETE_NEW_PW . '"');
        $test_name = '... and has the show toggle';
        $t->assert_text_contains($test_name, $pw_html, 'id="' . html_base::SHOW_PASSWORD_PREFIX . url_var::USER_PASSWORD . '"');

        // negative: without a value the field has no value attribute, so no password is sent to the browser
        $test_name = 'form_input_password without value';
        $no_pw_html = $html->form_input_password(url_var::USER_PASSWORD, word_names::MATH);
        $t->assert_text_not_contains($test_name, $no_pw_html, html_base::VALUE . '=');

        // a form that only shows the page again is a get to the main script
        $test_name = 'form_get';
        $get_form = $html->form_get('catch_refresh', word_names::MATH);
        $t->assert_text_starts($test_name, $get_form, '<form action="' . api::HOST_SAME . api::MAIN_SCRIPT_EXT . '" id="catch_refresh">');

        // negative: it never changes data, so it neither posts nor sends the session token
        $test_name = 'form_get has no session token';
        $refresh_form = $html->form_get('catch_refresh', word_names::MATH);
        $t->assert_text_not_contains($test_name, $refresh_form, html_base::NAME . '="' . url_var::SESSION_TOKEN . '"');
        $test_name = '... and is no post';
        $t->assert_text_not_contains($test_name, $refresh_form, html_base::METHOD . '=');

        // the form end shows the given text on the submit button and the cancel link returns to the calling page
        $test_name = 'form_end_with_submit';
        $calling_page = [url_var::MASK => views::WORD_ID, url_var::ID => word_names::MATH_ID];
        $form_end = $html->form_end_with_submit(word_names::MATH, $calling_page);
        $t->assert_text_contains($test_name, $form_end, '>' . word_names::MATH . '</button>');
        $test_name = '... and the cancel link returns to the calling page';
        $cancel_par = url_var::MASK . url_var::EQ . views::WORD_ID . '&amp;' . url_var::ID . url_var::EQ . word_names::MATH_ID;
        $t->assert_text_contains($test_name, $form_end, $cancel_par);

        // negative: without a calling page there is no cancel link
        $test_name = 'form_end_with_submit without calling page';
        $no_cancel_end = $html->form_end_with_submit(word_names::MATH, []);
        $t->assert_text_not_contains($test_name, $no_cancel_end, html_base::BS_BTN_CANCEL);

        // the id of a form field is its translated label, so that the label of a neighbour column can point to it
        $test_name = 'form_field_id';
        $name_fld_id = $html->form_field_id(url_var::NAME, msg_id::FORM_FIELD_NAME);
        $t->assert($test_name, $name_fld_id, $name_id);

        // negative: the suffix of the url var of a second form is kept, so that the id stays unique on the page
        $test_name = 'form_field_id of a suffixed url var';
        $add_fld_id = $html->form_field_id(url_var::NAME . '_add', msg_id::FORM_FIELD_NAME);
        $t->assert($test_name, $add_fld_id, $name_id . '_add');

        // a tooltip names the examples behind its text
        $test_name = 'tip_with_names names the examples';
        $names_tip_txt = $html->tip_with_names(msg_id::NAVBAR_MORE_VIEWS_TIP, msg_id::NAVBAR_MORE_VIEWS_NAMES_TIP, word_names::MATH);
        $t->assert_text_contains($test_name, $names_tip_txt, word_names::MATH);

        // negative: without names the tooltip has no addition
        $test_name = 'tip_with_names without names';
        $more_tip_txt = $mtr->txt(msg_id::NAVBAR_MORE_VIEWS_TIP);
        $no_names_tip_txt = $html->tip_with_names(msg_id::NAVBAR_MORE_VIEWS_TIP, msg_id::NAVBAR_MORE_VIEWS_NAMES_TIP, '');
        $t->assert($test_name, $no_names_tip_txt, $more_tip_txt);


        $t->subheader($ts . 'chemical formula');
        // a page lowers the digits of a chemical formula also inside a longer name
        $test_name = 'the digit of CO2 in CO2-eq is lowered';
        $chm_names = [word_names::CO2];
        $chm_html = $html->chemical_formula_subscript($html->p(self::CHEMICAL_NAME), $chm_names);
        $t->assert($test_name, $chm_html, $html->p(self::CHEMICAL_HTML));
        $test_name = '... but not in the tooltip, which shows no tag';
        $chm_html = $html->chemical_formula_subscript($html->span(self::CHEMICAL_NAME, '', self::CHEMICAL_NAME), $chm_names);
        $t->assert($test_name, $chm_html, $html->span(self::CHEMICAL_HTML, '', self::CHEMICAL_NAME));
        $test_name = '... and not in a text area, whose text the user edits';
        $txt_area = $html->block(html_base::TEXTAREA, self::CHEMICAL_NAME);
        $t->assert($test_name, $html->chemical_formula_subscript($txt_area, $chm_names), $txt_area);
        $test_name = '... and not in a diagram, which shows no html tag';
        $svg = $html->block(html_base::SVG, $html->block(html_base::SVG, '') . self::CHEMICAL_NAME);
        $t->assert($test_name, $html->chemical_formula_subscript($svg, $chm_names), $svg);
        $test_name = '... and not in a joined name';
        $joined = $html->p(self::CHEMICAL_JOINED);
        $t->assert($test_name, $html->chemical_formula_subscript($joined, $chm_names), $joined);


        $t->subheader($ts . 'loading start');

        // the start of a slow page shows the loading text with the footer only after the delay
        $test_name = 'the loading start is shown after the delay';
        $loading = $html->loading_start(1.5, 2, $msg_ui);
        $t->assert_text_contains($test_name, $loading, html_base::LOADING_ANIMATION . ' 0s 1.5s forwards');
        $test_name = '... with the font of every page';
        $t->assert_text_contains($test_name, $loading, '--font-page: ' . def::FALLBACK_FONT . ';');
        $test_name = '... with the loading text';
        $t->assert_text_contains($test_name, $loading, $mtr->txt(msg_id::PAGE_LOADING));
        // negative: the steps follow the loading text, so the footer is added by the loading end
        $test_name = '... without the footer';
        $t->assert_text_not_contains($test_name, $loading, html_base::CLASS_FOOTER);
        $test_name = '... and shows only the last loading step';
        $step = '.' . html_base::CLASS_LOADING_STEP;
        $t->assert_text_contains($test_name, $loading, $step . ':has(~ ' . $step . ') {display: none;}');
        // negative: the page that follows names the document and closes it
        $test_name = 'the loading start has no title';
        $t->assert_text_not_contains($test_name, $loading, '<' . html_base::TITLE);
        $test_name = '... and does not close the body';
        $t->assert_text_not_contains($test_name, $loading, '</' . html_base::BODY);
        $test_name = '... and uses no element id e.g. of the search field of the navbar';
        $t->assert_text_not_contains($test_name, $loading, ' ' . html_base::ID . '="');
        // the seconds since the request start are counted up to the count limit, not to the php time limit
        $test_name = 'the loading text counts the seconds from the given second';
        $t->assert_text_contains($test_name, $loading, 'initial-value: 2;');
        $test_name = '... in one step per second up to the count limit';
        $t->assert_text_contains($test_name, $loading, ' 3598s steps(3598) 1.5s forwards');
        $t->assert_text_contains($test_name, $loading, html_base::LOADING_COUNTER . ': ' . html_base::LOADING_COUNT_LIMIT . ';');
        $test_name = '... and shows the count in the text';
        $t->assert_text_contains($test_name, $loading, html_base::CLASS_LOADING_SECONDS . '"></');
        // negative: a request that has already reached the count limit shows no count
        $test_name = 'the loading text has no count at the count limit';
        $at_limit = $html->loading_start(1.5, html_base::LOADING_COUNT_LIMIT, $msg_ui);
        $t->assert_text_not_contains($test_name, $at_limit, html_base::CLASS_LOADING_SECONDS);
        // a plain page is started before the setup, so before the config of the user is loaded (frontend::start_cache)
        $test_name = 'the loading start before the config waits for the fallback delay';
        $cfg_early = $ui_sys->cfg;
        $ui_sys->cfg = null;
        $early = $ui->loading_start($msg_ui, microtime(true));
        $ui_sys->cfg = $cfg_early;
        $fallback_delay = html_base::LOADING_ANIMATION . ' 0s ' . def::FALLBACK_RESPONSE_TIME_TARGET . 's forwards';
        $t->assert_text_contains($test_name, $early, $fallback_delay);
        // the colours of the user follow the start of the page only if they are not the colours it has been sent with
        $test_name = 'the colours of the user are sent if they differ from the sent ones';
        $theme = $html->theme_style($msg_ui);
        $t->assert($test_name, $ui->theme_update('', $msg_ui), $theme);
        $test_name = '... but not again if they are the sent ones';
        $t->assert($test_name, $ui->theme_update($theme, $msg_ui), '');
        $test_name = 'the loading end hides the loading start';
        $t->assert_text_contains($test_name, $html->loading_end(), html_base::CLASS_LOADING . ' {display: none;}');
        $test_name = '... and closes it with the footer';
        $t->assert_text_contains($test_name, $html->loading_end(), '</' . html_base::MAIN . '><' . html_base::FOOTER);
        // the step of a slow page is shown as text, so a name with html is escaped
        $test_name = 'the loading step escapes its text';
        $t->assert_text_contains($test_name, $html->loading_step('a <b>'), 'a &lt;b&gt;');
        $test_name = 'the loading step of a value list call names the values';
        $url = THIS_URL . rest_ctrl::PATH . new library()->class_to_api_route(value_list_ui::class) . '/?' . url_var::ID . '=1';
        $t->assert($test_name, rest_call::loading_step_of($url)->value, msg_id::PAGE_LOADING_STEP_VALUES->value);
        // the setup of a page before its view names its api calls
        $test_name = 'the loading step of the type lists call names the types';
        $typ_url = THIS_URL . rest_ctrl::PATH . new library()->class_to_api_route(type_lists::class) . '/';
        $t->assert($test_name, rest_call::loading_step_of($typ_url)->value, msg_id::PAGE_LOADING_STEP_TYPES->value);
        $test_name = '... and the config call names the settings';
        $cfg_url = THIS_URL . rest_ctrl::PATH . new library()->class_to_api_route(config_ui::class) . '/';
        $t->assert($test_name, rest_call::loading_step_of($cfg_url)->value, msg_id::PAGE_LOADING_STEP_CONFIG->value);
        // negative: an api call without an own step text shows the general step
        $test_name = 'the loading step of another api call names the data';
        $url = THIS_URL . rest_ctrl::PATH . new library()->class_to_api_route(user_ui::class) . '/';
        $t->assert($test_name, rest_call::loading_step_of($url)->value, msg_id::PAGE_LOADING_STEP_DATA->value);
        // the call for one named object e.g. the phrase data of a calculator page names the object
        $test_name = 'the loading step of a named object names the object';
        $named_step = rest_call::loading_step_text($url, triple_names::GLOBAL_WARMING_SOLUTION, $mtr);
        $t->assert_text_contains($test_name, $named_step, triple_names::GLOBAL_WARMING_SOLUTION);
        // negative: without a name the step of the api is shown
        $test_name = '... but without a name the step of the api';
        $api_step = rest_call::loading_step_text($url, '', $mtr);
        $t->assert($test_name, $api_step, $mtr->txt(msg_id::PAGE_LOADING_STEP_DATA));
        // the value list load names its phrases with the values step, not the general data step
        $test_name = 'the loading step of a value list names its phrases with the values step';
        $val_url = THIS_URL . rest_ctrl::PATH . new library()->class_to_api_route(value_list_ui::class) . '/';
        $val_step = rest_call::loading_step_text($val_url, triple_names::GLOBAL_WARMING_SOLUTION, $mtr);
        $data_step = rest_call::loading_step_text($url, triple_names::GLOBAL_WARMING_SOLUTION, $mtr);
        $t->assert_text_contains($test_name, $val_step, triple_names::GLOBAL_WARMING_SOLUTION);
        // negative: the named values step is not the named data step
        $test_name = '... and not with the data step';
        $t->assert_not($test_name, $val_step, $data_step);
        // the formulas of the results of a page name the phrase of the page
        $test_name = 'the loading step of a formula list names the phrase with the formulas step';
        $frm_url = THIS_URL . rest_ctrl::PATH . new library()->class_to_api_route(formula_list_ui::class) . '/';
        $frm_step = rest_call::loading_step_text($frm_url, triple_names::GLOBAL_WARMING_SOLUTION, $mtr);
        $t->assert_text_contains($test_name, $frm_step, triple_names::GLOBAL_WARMING_SOLUTION);
        // negative: the named formulas step is neither the named values nor the named data step
        $test_name = '... and not with the values step';
        $t->assert_not($test_name, $frm_step, $val_step);
        $test_name = '... and not with the data step';
        $t->assert_not($test_name, $frm_step, $data_step);
        // the related phrases of a page phrase name the phrase, e.g. the children of "global problem"
        $test_name = 'the loading step of a phrase list names the phrase with the words step';
        $phr_url = THIS_URL . rest_ctrl::PATH . new library()->class_to_api_route(phrase_list_ui::class) . '/';
        $phr_step = rest_call::loading_step_text($phr_url, triple_names::GLOBAL_PROBLEM, $mtr);
        $t->assert_text_contains($test_name, $phr_step, triple_names::GLOBAL_PROBLEM);
        // negative: the named words step is not the named data step
        $test_name = '... and not with the data step';
        $phr_data_step = rest_call::loading_step_text($url, triple_names::GLOBAL_PROBLEM, $mtr);
        $t->assert_not($test_name, $phr_step, $phr_data_step);
        // after the api calls the creation of the html names its steps (rest_call::send_build_step)
        $test_name = 'the step of the page creation names the creation of the page and the step';
        $step_txt = ui_list::step_text(ui_list::STEP_CALC_NUMBERS, $mtr);
        $build_text = $mtr->txt(msg_id::PAGE_LOADING_STEP_BUILD) . rest_call::API_STEP_SEP . $step_txt;
        $t->assert($test_name, rest_call::build_step_text($step_txt, $mtr), $build_text);
        $test_name = '... but without a step only the creation of the page';
        $build_text = $mtr->txt(msg_id::PAGE_LOADING_STEP_BUILD);
        $t->assert($test_name, rest_call::build_step_text('', $mtr), $build_text);
        // every visitor sees the step, so it is the translated text and not the name of the step in the time report
        $test_name = 'a step of the page creation is shown in the language of the user';
        $step_txt = ui_list::step_text(ui_list::STEP_CALC_PAGE_CHECK, $mtr);
        $t->assert($test_name, $step_txt, $mtr->txt(msg_id::PAGE_LOADING_STEP_CALC_PAGE_CHECK));
        $test_name = '... and not by the name of the step in the time report';
        $t->assert_not($test_name, $step_txt, ui_list::STEP_CALC_PAGE_CHECK);
        $test_name = 'every step of the page creation has a text';
        $consts = new ReflectionClass(ui_list::class)->getConstants();
        $is_step = fn(string $key) => str_starts_with($key, self::STEP_CONST_PREFIX);
        $steps = array_filter($consts, $is_step, ARRAY_FILTER_USE_KEY);
        $t->assert_contains($test_name, array_keys(ui_list::MESSAGES_BY_STEP), array_values($steps));
        // the component type is a code id, which only an admin or a developer may see (rule of user::can_see_code_id)
        $test_name = 'an admin sees the component type that is created';
        $t_usr = new test_users($t);
        $msk = new view_ui($t_msk->view()->api_json());
        $msg_adm = new user_message_ui();
        $msg_adm->usr = new user_ui($t_usr->user_sys_admin()->api_json());
        $step = $msk->build_step_of_type(comp_type_shared::CALCULATION_RESULT, $msg_adm);
        $t->assert($test_name, $step, comp_type_shared::CALCULATION_RESULT);
        $test_name = '... but a normal user not';
        $msg_usr = new user_message_ui();
        $msg_usr->usr = new user_ui($t_usr->user_sys_normal()->api_json());
        $step = $msk->build_step_of_type(comp_type_shared::CALCULATION_RESULT, $msg_usr);
        $t->assert($test_name, $step, '');
        $test_name = 'a step of the page creation is shown one period after the last line below the loading text';
        $dto = new data_object();
        $build_start = microtime(true);
        $dto->loading_since = $build_start;
        $dto->loading_period = def::FALLBACK_RESPONSE_TIME_TARGET;
        $dto->loading_last = $build_start;
        $t->assert_true($test_name, $dto->build_step_due($build_start + def::FALLBACK_RESPONSE_TIME_TARGET));
        // negative: a page has many components and each line is part of the page
        $test_name = '... but not within the period';
        $t->assert_false($test_name, $dto->build_step_due($build_start + def::FALLBACK_RESPONSE_TIME_TARGET / 2));
        $test_name = '... and not without the loading text e.g. of a fast page';
        $dto->loading_since = 0;
        $t->assert_false($test_name, $dto->build_step_due($build_start + def::FALLBACK_RESPONSE_TIME_TARGET));
        // the snapshot of a slow page replaces the volatile seconds since the request start
        $test_name = 'the loading seconds of a page are replaced by the fixed test seconds';
        $slow = $html->loading_start(1.5, 7, $msg_ui);
        $fixed = $html->loading_start(1.5, $t::TEST_LOADING_SECONDS, $msg_ui);
        $t->assert($test_name, $t->fix_volatile_loading_seconds($slow), $fixed);
        // negative: a page without the count stays as it is
        $test_name = '... and a loading start without the count stays unchanged';
        $t->assert($test_name, $t->fix_volatile_loading_seconds($at_limit), $at_limit);

        // a slow page is a finding, which the developer can see in the system times, but not written to the system log,
        // because the admin cannot act on a single slow page
        $t->subheader($ts . 'slow request');
        $test_name = 'a page slower than the detail limit is a finding';
        $sec = def::FALLBACK_RESPONSE_TIME_DETAIL * 2;
        $t->assert($test_name, $ui->slow_request_log_level($sec, $msg_ui), sys_log_levels::FINDING_ID);
        $test_name = 'a page between the log and the detail limit is a debug line';
        $sec = (def::FALLBACK_RESPONSE_TIME_LOG + def::FALLBACK_RESPONSE_TIME_DETAIL) / 2;
        $t->assert($test_name, $ui->slow_request_log_level($sec, $msg_ui), sys_log_levels::DEBUG_ID);
        // negative: a page that is fast enough is not logged
        $test_name = 'a page faster than the log limit is not logged';
        $sec = def::FALLBACK_RESPONSE_TIME_LOG / 2;
        $t->assert_null($test_name, $ui->slow_request_log_level($sec, $msg_ui));

        // the page title shows only the view name for an object without name, and no database id
        $t->subheader($ts . 'page object without name');
        $test_name = 'a log entry has no name';
        $t->assert($test_name, new sys_log_ui()->name(), '');
        $test_name = '... nor a job';
        $t->assert($test_name, new job_ui()->name(), '');
        // the placeholder of a page without object e.g. the about page has no name, which is no missing overwrite
        $test_name = '... nor the placeholder of a page without object';
        $t->assert($test_name, new db_object_ui()->name(), '');


        $t->subheader($ts . 'unit html table tests');

        // create a test set of phrase groups
        $t_phr->phrase_list_zh_mio();
        $grp_city = new group($t->usr1);
        $grp_city->set_phrase_list($t_phr->phrase_list_zh_city_2019());
        $grp_canton = new group($t->usr1);
        $grp_canton->set_phrase_list($t_phr->phrase_list_canton_mio());
        $grp_ch = new group($t->usr1);
        $grp_ch->set_phrase_list($t_phr->ch_inhabitants_in_mio_2019());
        $grp_city_pct = new group($t->usr1);
        $grp_city_pct->set_phrase_list($t_phr->phrase_list_zh_city_pct());
        $grp_canton_pct = new group($t->usr1);
        $grp_canton_pct->set_phrase_list($t_phr->phrase_list_canton_pct());
        $phr_lst_context = new phrase_list($t->usr1);
        $phr_lst_context->add($t_wrd->word_inhabitant()->phrase());

        // create the value for the inhabitants of the city of zurich
        $val_city = new value($t->usr1);
        $val_city->set_grp($grp_city);
        $val_city->set_number(values::CITY_ZH_INHABITANTS_2019);
        $val_city_ui = new value_ui($val_city->api_json([api_types::INCL_PHRASES]));
        $val_city_html = $val_city_ui->name_link($msg_ui);
        $t->assert_text_contains('', $val_city_html, word_names::CITY);

        // create the value for the inhabitants of the city of zurich
        $val_canton = new value($t->usr1);
        $val_canton->set_grp($grp_canton);
        $val_canton->set_number(values::CANTON_ZH_INHABITANTS_2020_IN_MIO);
        $val_canton_ui = new value_ui($val_canton->api_json([api_types::INCL_PHRASES]));
        $val_canton_html = $val_canton_ui->name_link($msg_ui);
        $t->assert_text_contains('', $val_canton_html, word_names::CANTON);

        // create the value for the inhabitants of Switzerland
        $val_ch = new value($t->usr1);
        $val_ch->set_grp($grp_ch);
        $val_ch->set_number(values::CH_INHABITANTS_2019_IN_MIO);
        $val_ch_ui = new value_ui($val_ch->api_json([api_types::INCL_PHRASES]));
        $val_ch_html = $val_ch_ui->name_link($msg_ui);
        $t->assert_text_contains('', $val_ch_html, round(values::CH_INHABITANTS_2019_IN_MIO, 2));

        // create the formula result for the inhabitants of the city of zurich
        $res_city = new result($t->usr1);
        $res_city->set_grp($grp_city_pct);
        $ch_val_scaled = values::CH_INHABITANTS_2019_IN_MIO * 1000000;
        $res_city->set_number(values::CITY_ZH_INHABITANTS_2019 / $ch_val_scaled);
        $res_city_ui = new value_ui($res_city->api_json([api_types::INCL_PHRASES]));
        $res_city_html = $res_city_ui->name_link($msg_ui);
        $t->assert_text_contains('', $res_city_html, word_names::CITY);

        // create the formula result for the inhabitants of the canton of zurich
        $res_canton = new result($t->usr1);
        $res_canton->set_grp($grp_canton_pct);
        $res_canton->set_number(values::CANTON_ZH_INHABITANTS_2020_IN_MIO / values::CH_INHABITANTS_2019_IN_MIO);
        $res_canton_ui = new value_ui($res_canton->api_json([api_types::INCL_PHRASES]));
        // the percent sign is not coded but given by the triple "% is symbol for percent" of
        // scaling.json, which normally reaches the page with the initial cache load; it is set here
        // as a phrase of the page, so that this test does not depend on the type_lists.json fixture
        // that reset_db regenerates only after the unit tests (see phrase::symbol_name)
        $phr_lst_keep = $ui_sys->phr_lst;
        $ui_sys->phr_lst = $t_phr->list_percent_symbol_cache_ui();
        $res_canton_html = $res_canton_ui->value_edit($msg_ui);
        $res_canton_number = round((values::CANTON_ZH_INHABITANTS_2020_IN_MIO / values::CH_INHABITANTS_2019_IN_MIO) * 100, 2)
            . value_ui::UNIT_SEPARATOR . word_names::PERCENT_SYMBOL;
        $t->assert_text_contains('', $res_canton_html, $res_canton_number);
        // the phrases of the test setup are used again for the snapshots below
        $ui_sys->phr_lst = $phr_lst_keep;

        // create the formula result list and the table to display the results
        $res_lst = new result_list_ui();
        $res_lst->add_result(new result_ui($res_city->api_json([api_types::INCL_PHRASES])));
        $res_lst->add_result(new result_ui($res_canton->api_json([api_types::INCL_PHRASES])));
        $t->html_page_test($res_lst->table($msg_ui), '', 'table_result', $msg_ui);

        // create the same table as above, but within a context
        $phr_lst_context_ui = new phrase_list_ui($phr_lst_context->api_json([api_types::INCL_PHRASES]));
        $t->html_page_test($res_lst->table($msg_ui, $phr_lst_context_ui), '', 'table_result_context', $msg_ui);


        $t->subheader($ts . 'unit html view component tests');

        $cmp = new component($t->usr1);
        $cmp->set(components::WORD_ID, components::TEST_ADD_NAME);
        $cmp->set_type(comp_type_shared::TEXT, new user_message($t->usr1));
        $cmp_ui = new component_ui($cmp->api_json());
        $t->html_page_test($cmp_ui->html($msg_ui), '', 'component_text', $msg_ui);


        $t->subheader($ts . 'list');

        // TODO Prio 2 create and set the model objects and
        //      create the api object using the api_obj() function
        //      create and set the dsp object based on the api json

        $lst = new verb_list($t->usr1);
        $lst->add_verb(new verb(1, verbs::IS));
        $lst->add_verb(new verb(2, verbs::PART_NAME));
        // TODO Prio 2 use set_from_json to set the display object
        $vrb_lst_ui = new verb_list_ui();
        $vrb_lst_ui->set_from_json_array($lst->api_json_array([], $msg), $msg_ui);
        $t->html_page_test($vrb_lst_ui->list(verb_ui::class, 'Verbs'), '', 'list_verbs', $msg_ui);

        $test_name = 'sort a named list by the name';
        $lst = $t_phr->phrase_list_zh_mio();
        $names_unsorted = $lst->names();
        $lst->sort_by_name();
        $names = $lst->names();
        $names_sorted = $names;
        natcasesort($names_sorted);
        $t->assert($test_name, implode(',', $names), implode(',', $names_sorted));
        $test_name = 'unsorted named list';
        $t->assert_not($test_name, implode(',', $names), implode(',', $names_unsorted));




        // TODO Prio 2 review

        global $sys;
        $html = new html_base();

        $is_connected = true; // assumes that the test is done with an internet connection, but if not connected, just show the warning once

        $t->subheader($ts . 'unit html view tests');

        // test the usage of a view to create the HTML code
        /*
        $wrd = $t->load_word(words::TN_READ);
        $msk = new view($t->usr1);
        $msk->load_by_name(views::TN_READ_RATIO);
        //$result = $msk->display($wrd, $url_arr);
        $target = true;
        //$t->dsp_contains(', view_dsp->display is "'.$result.'" which should contain '.$wrd_abb->name.'', $target, $result);
        */


        $t->subheader($ts . 'component');

        // test if a simple text component can be created
        $cmp = new component($t->usr1);
        $msg = new user_message_ui();
        $cmp->type_id = $sys->typ_lst->cmp_typ->id(comp_type_shared::TEXT);
        $cmp->id = 1;
        $cmp->set_name(views::NESN_2016_FS_NAME);
        $cmp_ui = new component_ui($cmp->api_json());
        $result = $cmp_ui->html($msg);
        $target = views::NESN_2016_FS_NAME;
        $t->assert('component_dsp->text', $result, $target);


        $t->subheader($ts . 'button tests');
        // every colour set of the buttons with a sample button each and the name of the set
        $t->html_page_test($this->buttons_page($html, $msg_ui), 'buttons', 'buttons', $msg_ui);
        $url_arr = [url_var::MASK => views::WORD_ID, url_var::ID => word_names::ZH_ID];

        $test_name = 'a sandbox object e.g. word add button html code';
        $target = '<a href="' . api::MAIN_SCRIPT . '?' . url_var::MASK . '=' . views::WORD_ADD_DETAIL_ID . '" title="add new word"><i class="far fa-plus-square"></i></a>';
        $wrd = new word();
        $t->assert($test_name, $wrd->btn_add(), $target);

        $test_name = 'a sandbox object e.g. source change button html code';
        $target = '<a href="' . api::MAIN_SCRIPT . '?' . url_var::MASK . '=' . views::SOURCE_EDIT_ID . '&amp;id=1" title="change source"><i class="far fa-edit"></i></a>';
        $src = new source();
        $src->set_from_json($t_src->source_reserved()->api_json(), $msg);
        $t->assert($test_name, $src->btn_edit(), $target);

        // the validate button of the formula form fields is limited to one twelfth of the width
        // like the 'find and next' button of the add value view (see html_base::button_refresh_text)
        $test_name = 'the validate button of a form field is limited in size';
        $validate_btn = $html->button_refresh_text($mtr->txt(msg_id::FORM_BUTTON_VALIDATE), url_var::REFRESH_LATEX);
        $t->assert_text_contains($test_name, $validate_btn, html_base::BS_BTN_FIELD_COL);
        $test_name = '... and it is a submit, because only a submit sends the entered values';
        $t->assert_text_contains($test_name, $validate_btn,
            'name="' . url_var::REFRESH . '" value="' . url_var::REFRESH_LATEX . '"');
        $test_name = '... named by the text that tells what it does';
        $t->assert_text_contains($test_name, $validate_btn, $mtr->txt(msg_id::FORM_BUTTON_VALIDATE));

        $test_name = 'a sandbox object e.g. formula delete button html code';
        $target = '<a href="' . api::MAIN_SCRIPT . '?' . url_var::MASK . '=' . views::FORMULA_DEL_ID . '&amp;id=1" title="delete this formula"><i class="far fa-times-circle"></i></a>';
        $frm = new formula();
        $frm->set_from_json($t_frm->formula()->api_json(), $msg);
        $t->assert($test_name, $frm->btn_del(), $target);


        $url = $html->url_back(views::WORD_ADD_DETAIL_ID);
        // this block tests the icon and the title of each button, so no calling page is named;
        // that the buttons carry the page vars of the url array is tested in the back url section
        $url_arr = [];
        $target = '<a href="' . api::MAIN_SCRIPT . '?' . url_var::MASK . '=' . views::WORD_ADD_DETAIL_ID . '" title="add new word">';
        $result = (new button($url, $url_arr))->add(msg_id::WORD_ADD);
        $t->dsp_contains(", btn_add", $target, $result);

        // the explanation is shown in the tooltip of the add button
        $test_name = 'the add button shows the explanation';
        $url = $html->url_back(views::WORD_ADD_DETAIL_ID);
        $btn = new button($url, $url_arr);
        $btn_html = $btn->add(msg_id::WORD_ADD, word_names::MATH_COM);
        $t->assert_text_contains($test_name, $btn_html, word_names::MATH_COM);

        // negative: without an explanation the add button shows only the message text
        $test_name = 'the add button without explanation shows only the message';
        $url = $html->url_back(views::WORD_ADD_DETAIL_ID);
        $btn = new button($url, $url_arr);
        $btn_html = $btn->add(msg_id::WORD_ADD);
        $t->assert_text_not_contains($test_name, $btn_html, word_names::MATH_COM);

        // TODO Prio 2 move e.g. because the edit word button is tested already in the unit tests of the object

        $url = $html->url_back(views::WORD_DEL_ID);
        $target = '<a href="/http/view.php" title="Del test"><img src="/images/button_del.svg" alt="Del test"></a>';
        $target = '<a href="' . api::MAIN_SCRIPT . '?' . url_var::MASK . '=' . views::WORD_DEL_ID . '" title="delete word"><i class="far fa-times-circle"></i></a>';
        $result = (new button($url, $url_arr))->del(msg_id::WORD_DEL);
        $t->dsp_contains(", btn_del", $target, $result);

        $url = $html->url_back(views::WORD_NAME);
        $target = '<a href="/http/view.php" title="Undo test"><img src="/images/button_undo.svg" alt="Undo test"></a>';
        $target = '<a href="' . api::MAIN_SCRIPT . '?' . url_var::MASK . '=' . views::WORD_NAME . '" title="undo"><img src="/images/button_undo.svg" alt="undo"></a>';
        $result = (new button($url, $url_arr))->undo(msg_id::UNDO);
        //$t->assert(", btn_undo", $result, $target);

        $url = $html->url_back(views::WORD_ADD_DETAIL_ID);
        $target = '<a href="/http/view.php" title="Find test"><img src="/images/button_find.svg" alt="Find test"></a>';
        $target = '<a href="' . api::MAIN_SCRIPT . '?' . url_var::MASK . '=' . views::WORD_ADD_DETAIL_ID . '" title=""><img src="/images/button_find.svg" alt=""></a>';
        $result = (new button($url, $url_arr))->find(msg_id::FIND);
        //$t->assert(", btn_find", $result, $target);

        $url = $html->url_back(views::WORD_ADD_DETAIL_ID);
        $target = '<a href="/http/view.php" title="Show all test"><img src="/images/button_filter_off.svg" alt="Show all test"></a>';
        $target = '<a href="' . api::MAIN_SCRIPT . '?' . url_var::MASK . '=' . views::WORD_ADD_DETAIL_ID . '" title=""><img src="/images/button_filter_off.svg" alt=""></a>';
        $result = (new button($url, $url_arr))->un_filter(msg_id::REMOVE_FILTER);
        //$t->assert(", btn_unfilter", $result, $target);

        $url = $html->url_back(views::WORD_ADD_DETAIL_ID);
        $target = '<h6>YesNo test</h6><a href="/http/view.php&confirm=1" title="Yes">Yes</a>/<a href="/http/view.php&confirm=-1" title="No">No</a>';
        $target = '<h6></h6><a href="' . api::MAIN_SCRIPT . '?' . url_var::MASK . '=' . views::WORD_ADD_DETAIL_ID . '&amp;confirm=1">Yes</a>/<a href="' . api::MAIN_SCRIPT . '?' . url_var::MASK . '=' . views::WORD_ADD_DETAIL_ID . '&amp;confirm=-1">No</a>';
        $result = (new button($url, $url_arr))->yes_no();
        $t->assert(", btn_yesno", $result, $target);

        $url = $html->url_back(views::WORD_ADD_DETAIL_ID);
        // without the url of a calling page the back button leads to the start page
        $target = '<a href="' . api::MAIN_SCRIPT . '" title="back"><img src="' . button::IMG_BACK . '" alt="back"></a>';
        $result = (new button($url, $url_arr))->back();
        $t->assert(", btn_back", $result, $target);

        $t->subheader($ts . 'xss escaping');
        // a user-settable name is escaped at the display sink so a crafted name cannot inject script
        // into the page shown to other users incl. an admin (stored xss); ui_base and system_form
        // route the display names / descriptions through html_base::esc (element-text context)
        $xss = '<script>alert(1)</script>';
        $xss_esc = htmlspecialchars($xss, ENT_NOQUOTES);
        $wrd_xss = new word();
        $wrd_xss->name = $xss;
        $base = new ui_base();
        $form = new system_form();
        $test_name = 'ui_base->phrase_name escapes an injected script tag';
        $t->assert_text_contains($test_name, $base->phrase_name($wrd_xss), $xss_esc);
        $test_name = 'ui_base->phrase_name does not echo the raw script tag';
        $t->assert_text_not_contains($test_name, $base->phrase_name($wrd_xss), $xss);
        $test_name = 'system_form->show_name escapes an injected script tag';
        $t->assert_text_contains($test_name, $form->show_name($wrd_xss, $msg_ui), $xss_esc);
        $test_name = 'system_form->show_name does not echo the raw script tag';
        $t->assert_text_not_contains($test_name, $form->show_name($wrd_xss, $msg_ui), $xss);

        $t->subheader($ts . 'back url');

        $test_name = 'back url part while editing word 123';
        $url_part = parse_url('?m=3&id=123');
        parse_str($url_part["query"], $url_array);
        $result = $html->back_url_part($url_array);
        $t->assert($test_name, $result, '9m=3&9id=123');

        $test_name = 'back url part is empty if there is no query string';
        $url_array = [];
        $result = $html->back_url_part($url_array);
        $t->assert($test_name, $result, '');

        // only the params that name the page are prefixed, because the form state does not
        // name the page and an already prefixed param would get a second prefix
        $test_name = 'the back part keeps the page vars and drops the form state';
        $url_part = parse_url('?m=3&id=123&dls=20&dlp=1&z=0&a=r&k=USD&o=the%20dollar');
        parse_str($url_part["query"], $url_array);
        $result = $html->back_url_part($url_array);
        $t->assert($test_name, $result, '9m=3&9id=123&9dls=20&9dlp=1');

        $test_name = '... and never prefixes a prefixed param a second time';
        // TODO Prio 2 why? actually this would allow a two and more back steps
        $url_part = parse_url('?m=3&id=123&9m=1&9id=0&8k=USD');
        parse_str($url_part["query"], $url_array);
        $result = $html->back_url_part($url_array);
        $t->assert_text_not_contains($test_name, $result, '99');
        $test_name = '... neither the back part nor the pre values of the calling page';
        $t->assert($test_name, $result, '9m=3&9id=123');

        // a page var without a value names nothing, so it is left out of the back part
        $test_name = 'an empty page var is dropped from the back part';
        $url_part = parse_url('?m=1&id=0&dlp=0&pattern=');
        parse_str($url_part["query"], $url_array);
        $result = $html->back_url_part($url_array);
        $t->assert($test_name, $result, '9m=1');

        $test_name = '... but the list size zero is kept, because it shows every row';
        $url_part = parse_url('?m=1&id=0&dls=0');
        parse_str($url_part["query"], $url_array);
        $result = $html->back_url_part($url_array);
        $t->assert($test_name, $result, '9m=1&9dls=0');

        $test_name = '... and a url array without any page value leads to the start page';
        $t->assert($test_name, $html->page_url([url_var::ID => '0', url_var::STEP => '0']),
            api::MAIN_SCRIPT);

        $test_name = '... and a search pattern that is no number is kept';
        $url_part = parse_url('?m=1&id=0&pattern=zh');
        parse_str($url_part["query"], $url_array);
        $result = $html->back_url_part($url_array);
        $t->assert($test_name, $result, '9m=1&9pattern=zh');

        $test_name = 'the hidden back fields of a form name the page only';
        $url_part = parse_url('?m=3&id=123&z=0&8k=USD');
        parse_str($url_part["query"], $url_array);
        $t->assert($test_name, html_base::back_url_array($url_array),
            ['9m' => '3', '9id' => '123']);
        // negative: the id 0 of a page without an object names nothing
        $test_name = '... and a form without a calling page has no hidden back field';
        $t->assert($test_name, html_base::back_url_array([url_var::ID => '0']), []);

        $test_name = 'login url with back part while editing word 123';
        $url_part = parse_url('?m=3&id=123');
        parse_str($url_part["query"], $url_array);
        $result = $html->url_with_back(api::LOGIN_SCRIPT, $url_array);
        $t->assert($test_name, $result, rest_ctrl::PATH_FIXED .'view.php?m=' . views::LOGIN . '&9m=3&9id=123');

        $test_name = 'url from back part while editing word 123';
        $url_part = parse_url('?m=2&9m=3&9id=123');
        parse_str($url_part["query"], $url_array);
        $result = $html->url_par_from_back_part($url_array);
        $t->assert($test_name, $result, ['m' => '3', 'id' => '123']);

        $test_name = 'url from back part if array is empty';
        $url_array = [];
        $result = $html->url_par_from_back_part($url_array);
        $t->assert($test_name, $result, []);

        $test_name = 'add word url with back part from main page';
        $url_part = parse_url('?m=1');
        parse_str($url_part["query"], $url_array);
        $result = $html->url_with_back(api::MAIN_SCRIPT . '?m=3&id=123', $url_array);
        $t->assert($test_name, $result, rest_ctrl::PATH_FIXED .'view.php?m=3&id=123&9m=1');

        // the link builders take the url parameters of the calling page and add them as the
        // '9'-prefixed back part, so that the called page can return to the calling page
        $page_arr = [url_var::MASK => '3', url_var::ID => '123'];
        $test_name = 'a view url carries the calling page as the back part';
        $t->assert_text_contains($test_name, $html->url_back(views::WORD_ADD_DETAIL_ID, 0, $page_arr), '9m=3&9id=123');
        $test_name = '... and an unknown calling page adds no back part';
        $t->assert_text_not_contains($test_name, $html->url_back(views::WORD_ADD_DETAIL_ID, 0, []), '9');
        $about_url = rest_ctrl::PATH_FIXED . rest_ctrl::URL_ABOUT . rest_ctrl::EXT;
        $test_name = 'the page footer links to the about page';
        $t->assert_text_contains($test_name, $html->footer(), '"' . $about_url . '"');
        $test_name = '... and the footer of the about page does not link to itself';
        $t->assert_text_not_contains($test_name, $html->footer(true), $about_url);
        // the group id of a value with more than four phrases contains a '+', which a url reads as a
        // space, so a link writes the id in its short url form, which has a '_' instead of the '+'
        // (see group_id_url), because else the value page finds no value
        $t_val = new test_values($t);
        $grp_id = $t_val->value_16()->id();
        $test_name = 'the group id of a non prime value contains a plus';
        $t->assert_text_contains($test_name, (string)$grp_id, '+');
        $test_name = 'a view url names a value group id in its short form without a plus';
        $val_url = $html->url_back(views::VALUE_DEFAULT_ID, $grp_id);
        $t->assert_text_contains($test_name, $val_url,
            url_var::ID . url_var::EQ . rawurlencode(group_id_url::to_url($grp_id)));
        $t->assert_text_not_contains($test_name, $val_url, '+');
        $test_name = '... and does not contain the raw group id';
        $t->assert_text_not_contains($test_name, $val_url, url_var::ID . url_var::EQ . $grp_id);
        $test_name = 'the static view url names a value group id in its short form too';
        $static_url = html_base::url(views::VALUE_DEFAULT_ID, $grp_id);
        $t->assert_text_contains($test_name, $static_url,
            url_var::ID . url_var::EQ . rawurlencode(group_id_url::to_url($grp_id)));
        $test_name = 'a view url keeps a numeric value id unchanged';
        $prime_url = $html->url_back(views::VALUE_DEFAULT_ID, values::PI_MATH_ID);
        $t->assert_text_contains($test_name, $prime_url, url_var::ID . url_var::EQ . values::PI_MATH_ID);
        $test_name = 'the page url of a url array names the page by its page vars only';
        $t->assert($test_name, $html->page_url($page_arr + [url_var::STEP => '0']),
            api::MAIN_SCRIPT . '?m=3&id=123');
        $test_name = 'the form end links the cancel button to the calling page';
        $t->assert_text_contains($test_name, $html->dsp_form_end('', $page_arr), 'm=3&amp;id=123');
        $test_name = '... and shows no cancel button if no calling page is known';
        $t->assert_text_not_contains($test_name, $html->dsp_form_end('', []), 'btn-outline-secondary');
        $test_name = 'the back button leads to the calling page';
        $t->assert_text_contains($test_name, (new button())->back($page_arr), 'm=3&amp;id=123');
        $test_name = '... and to the start page if no calling page is known';
        $t->assert_text_contains($test_name, (new button())->back([]), api::MAIN_SCRIPT . '"');
        $lib = new library();
        $msg = new user_message_ui();
        $url_test = new test_mappers($t);

        $t->subheader($ts . 'url mapper');
        $url_map = new url_mapper();
        $test_name = 'add default value of view';
        $url = 'http://localhost' . api::MAIN_SCRIPT . '?id=1';
        $url_array = $url_map->url_to_standard($lib->url_array($url), $msg);
        $view = $url_array[url_var::MASK];
        $t->assert($test_name, $view, views::START_ID);
        $test_name = 'add default value of step';
        $url = 'http://localhost' . api::MAIN_SCRIPT . '?' . url_var::MASK . '=3&id=1&debug=-1';
        $url_array = $url_map->url_to_standard($lib->url_array($url), $msg);
        $step = $url_array[url_var::STEP];
        $t->assert($test_name, $step, 0);
        $test_name = 'add default value of view for human-readable url';
        $url = 'http://localhost' . api::MAIN_SCRIPT . '?mask_id=&verb_id=3';
        $url_array = $url_map->url_to_standard($lib->url_array($url), $msg);
        $view = $url_array[url_var::MASK];
        $t->assert($test_name, $view, views::START_ID);
        // the human url uses the view code id (the name) for the mask, not the numeric view id, for
        // every view that is in the loaded cache (url_mapper::map_std_mask_to)
        $test_name = 'convert the standard url to human-readable url';
        $url = 'http://localhost' . api::MAIN_SCRIPT . '?' . url_var::MASK . '=' . views::WORD_ADD_DETAIL_ID . '&id=1&debug=-1';
        $url_human = $url_test->test_url($url_map->standard_url_to_human($lib->url_array_with($url), $msg));
        $url_array = $lib->url_array($url_human);
        $view = $url_array[url_var::MASK_HUMAN];
        $t->assert($test_name, $view, views::WORD_ADD_DETAIL);
        // the list size and the list page of a "... more" click are url state like every other
        // frontend state, so both have a human-readable name that maps to the short name and back
        $test_name = 'the human-readable list size and page map to the short url vars';
        $url = 'http://localhost' . api::MAIN_SCRIPT . '?mask_id=' . views::START_CODE
            . '&' . url_var::DISPLAY_LIST_SIZE_HUMAN . '=20&' . url_var::DISPLAY_LIST_PAGE_HUMAN . '=1';
        $url_array = $url_map->url_to_standard($lib->url_array($url), $msg);
        $t->assert($test_name, $url_array[url_var::DISPLAY_LIST_SIZE] ?? '', '20');
        $t->assert($test_name . ' (page)', $url_array[url_var::DISPLAY_LIST_PAGE] ?? '', '1');
        $test_name = '... and the short url vars map back to the human-readable names';
        $url = 'http://localhost' . api::MAIN_SCRIPT . '?' . url_var::MASK . '=2&'
            . url_var::DISPLAY_LIST_SIZE . '=20&' . url_var::DISPLAY_LIST_PAGE . '=1';
        $url_human = $url_test->test_url($url_map->standard_url_to_human($lib->url_array_with($url), $msg));
        $url_array = $lib->url_array($url_human);
        $t->assert($test_name, $url_array[url_var::DISPLAY_LIST_SIZE_HUMAN] ?? '', '20');
        $t->assert($test_name . ' (page)', $url_array[url_var::DISPLAY_LIST_PAGE_HUMAN] ?? '', '1');
        // the three row orders are url state like the list size, so they map the same way
        $test_name = 'the human-readable row orders map to the short url vars';
        $prime_order = table_orders::NUMERIC_ASC->url_value(12);
        $sub_order = table_orders::ALPHA_DESC->url_value(-13);
        $sub_sub_order = table_orders::ALPHA_PARENT_ASC->url_value(14);
        $url = 'http://localhost' . api::MAIN_SCRIPT . '?mask_id=' . views::START_CODE
            . '&' . url_var::DISPLAY_LIST_ORDER_HUMAN . '=' . $prime_order
            . '&' . url_var::DISPLAY_LIST_ORDER_SUB_HUMAN . '=' . $sub_order
            . '&' . url_var::DISPLAY_LIST_ORDER_SUB_SUB_HUMAN . '=' . $sub_sub_order;
        $url_array = $url_map->url_to_standard($lib->url_array($url), $msg);
        $t->assert($test_name, $url_array[url_var::DISPLAY_LIST_ORDER] ?? '', $prime_order);
        $t->assert($test_name . ' (sub)', $url_array[url_var::DISPLAY_LIST_ORDER_SUB] ?? '', $sub_order);
        $t->assert($test_name . ' (sub sub)', $url_array[url_var::DISPLAY_LIST_ORDER_SUB_SUB] ?? '', $sub_sub_order);
        $test_name = '... and the short url vars map back to the human-readable names';
        $url = 'http://localhost' . api::MAIN_SCRIPT . '?' . url_var::MASK . '=2&'
            . url_var::DISPLAY_LIST_ORDER . '=' . $prime_order . '&'
            . url_var::DISPLAY_LIST_ORDER_SUB . '=' . $sub_order . '&'
            . url_var::DISPLAY_LIST_ORDER_SUB_SUB . '=' . $sub_sub_order;
        $url_human = $url_test->test_url($url_map->standard_url_to_human($lib->url_array_with($url), $msg));
        $url_array = $lib->url_array($url_human);
        $t->assert($test_name, $url_array[url_var::DISPLAY_LIST_ORDER_HUMAN] ?? '', $prime_order);
        $t->assert($test_name . ' (sub)', $url_array[url_var::DISPLAY_LIST_ORDER_SUB_HUMAN] ?? '', $sub_order);
        $t->assert($test_name . ' (sub sub)', $url_array[url_var::DISPLAY_LIST_ORDER_SUB_SUB_HUMAN] ?? '', $sub_sub_order);
        // the walk of the phrase data api is a url var with fixed values like the refresh part
        $test_name = 'the human-readable phrase data walk maps to the short url var and value';
        $url = 'http://localhost' . api::MAIN_SCRIPT . '?mask_id=' . views::START_CODE
            . '&' . url_var::PHRASE_DATA_WALK_HUMAN . '=' . url_var::PHRASE_DATA_WALK_FROM_HUMAN;
        $url_array = $url_map->url_to_standard($lib->url_array($url), $msg);
        $walk = $url_array[url_var::PHRASE_DATA_WALK] ?? '';
        $t->assert($test_name, $walk, url_var::PHRASE_DATA_WALK_FROM);
        $test_name = '... and the short url var and value map back to the human-readable names';
        $url = 'http://localhost' . api::MAIN_SCRIPT . '?' . url_var::MASK . '=2&'
            . url_var::PHRASE_DATA_WALK . '=' . url_var::PHRASE_DATA_WALK_VALUE;
        $url_human = $url_test->test_url($url_map->standard_url_to_human($lib->url_array_with($url), $msg));
        $url_array = $lib->url_array($url_human);
        $walk_human = $url_array[url_var::PHRASE_DATA_WALK_HUMAN] ?? '';
        $t->assert($test_name, $walk_human, url_var::PHRASE_DATA_WALK_VALUE_HUMAN);
        // negative: a value that names no walk is reported and not mapped silently
        $test_name = '... but an unknown walk value is reported';
        $url = 'http://localhost' . api::MAIN_SCRIPT . '?mask_id=' . views::START_CODE
            . '&' . url_var::PHRASE_DATA_WALK_HUMAN . '=' . url_var::PHRASE_DATA_WALK_HUMAN;
        $msg->reset();
        $url_map->url_to_standard($lib->url_array($url), $msg);
        $t->assert_true($test_name, $msg->has_msg_id(msg_id::URL_MAP_MISSING));
        $msg->reset();

        // TODO Prio 1 review
        // url_mapper::to_row_format: the flat standard url array (as produced by url_to_standard) is
        // accepted directly now, not only the [key, value] row format produced by url_array_with
        $test_name = 'convert a flat standard url to human-readable url';
        $url = 'http://localhost' . api::MAIN_SCRIPT . '?' . url_var::MASK . '=' . views::WORD_ADD_DETAIL_ID . '&id=1&debug=-1';
        $url_human = $url_test->test_url($url_map->standard_url_to_human($lib->url_array($url), $msg));
        $url_array = $lib->url_array($url_human);
        $view = $url_array[url_var::MASK_HUMAN];
        $t->assert($test_name, $view, views::WORD_ADD_DETAIL);
        // an '8'-prefixed pre value (and '9'-prefixed back target) is mapped to its human key with the
        // prefix kept (e.g. 8name), so it is not reported as missing
        $test_name = 'human url conversion maps an 8-prefixed pre value';
        $ok_msg = new user_message_ui();
        $url = 'http://localhost' . api::MAIN_SCRIPT . '?' . url_var::MASK . '=2&' . url_var::PRE . url_var::NAME . '=x';
        $url_human = $url_test->test_url($url_map->standard_url_to_human($lib->url_array($url), $ok_msg));
        $t->assert_false($test_name, $ok_msg->has_msg_id(msg_id::URL_MAP_MISSING));
        $t->assert_text_contains($test_name, $url_human, url_var::PRE . url_var::NAME_HUMAN);
        // negative: a url key without any human mapping is still reported as missing
        $test_name = 'human url conversion reports a url key without a human mapping';
        $err_msg = new user_message_ui();
        $url = 'http://localhost' . api::MAIN_SCRIPT . '?' . url_var::MASK . '=2&zzz=x';
        $url_map->standard_url_to_human($lib->url_array($url), $err_msg);
        $t->assert_true($test_name, $err_msg->has_msg_id(msg_id::URL_MAP_MISSING));

        // a value or result url names the group by its short form: without the zero chars and the
        // empty slots of the database key and with "_" for the "+" of a word (see group_id_url)
        $grp_msg = new user_message(); // the backend message of the group, because $msg is the frontend message here
        $grp_key = $t_phr->phrase_list()->get_grp_id($grp_msg, false)->id();
        $url_key = group_id_url::to_url($grp_key);
        $test_name = 'a value url names the group in its short form';
        $t->assert_text_contains($test_name, html_base::url(views::VALUE_DEFAULT_ID, $grp_key),
            url_var::ID . url_var::EQ . rawurlencode($url_key));
        $t->assert_text_not_contains($test_name, html_base::url(views::VALUE_DEFAULT_ID, $grp_key), '%2B');
        $test_name = '... also as the back target of a page opened from the value page';
        $t->assert_text_contains($test_name,
            $html->url_back(views::VALUE_EDIT_ID, $grp_key, [url_var::MASK => views::VALUE_DEFAULT_ID, url_var::ID => $grp_key]),
            url_var::BACK . url_var::ID . url_var::EQ . rawurlencode($url_key));
        $test_name = '... and the human-readable url too';
        $url_human = $url_map->standard_url_to_human([url_var::MASK => views::VALUE_DEFAULT_ID, url_var::ID => $grp_key], $msg);
        $t->assert_text_contains($test_name, $url_human, urlencode($url_key));
        $test_name = 'the short group id of a url is mapped to the database key';
        // a back target names its page by the mask and the id, so the back id is a group id only
        // if the back mask shows a value or a result (see views::GROUP_ID_MASKS_CODE_IDS)
        $url = 'http://localhost' . api::MAIN_SCRIPT . '?' . url_var::MASK . '=' . views::VALUE_EDIT_ID
            . '&' . url_var::ID . '=' . rawurlencode($url_key)
            . '&' . url_var::BACK . url_var::MASK . '=' . views::VALUE_DEFAULT_ID
            . '&' . url_var::BACK . url_var::ID . '=' . rawurlencode($url_key);
        $url_array = $url_map->url_to_standard($lib->url_array($url), $msg);
        $t->assert($test_name, $url_array[url_var::ID], $grp_key);
        $t->assert($test_name . ' (back target)', $url_array[url_var::BACK . url_var::ID], $grp_key);
        // negative: the back id of a page that is not selected by a group id is left as it is
        $test_name = '... but not the back id of a word page';
        $url = 'http://localhost' . api::MAIN_SCRIPT . '?' . url_var::MASK . '=' . views::VALUE_EDIT_ID
            . '&' . url_var::ID . '=' . rawurlencode($url_key)
            . '&' . url_var::BACK . url_var::MASK . '=' . views::WORD_ID
            . '&' . url_var::BACK . url_var::ID . '=' . rawurlencode($url_key);
        $url_array = $url_map->url_to_standard($lib->url_array($url), $msg);
        $t->assert($test_name, $url_array[url_var::BACK . url_var::ID], $url_key);
        // the internal api call names a group by its short form too, so that the api url of a
        // value or result page is the same short id as the page url (see rest_call::id_data)
        $test_name = 'an api call names the group in its short form';
        $t->assert($test_name, new rest_call()->id_data($grp_key)[url_var::ID], $url_key);
        // negative: an integer id e.g. of a word or of a prime group is not changed
        $test_name = '... but leaves an integer id as it is';
        $t->assert($test_name, (string)new rest_call()->id_data(word_names::MATH_ID)[url_var::ID],
            (string)word_names::MATH_ID);
        // the backend names in a header if an api answer comes from the cache (see def::DEBUG_API_CACHE)
        $test_name = 'the cache header of an api answer is read';
        $line = api::CACHE_HEADER . ': ' . api::CACHE_HIT . "\r\n";
        $t->assert($test_name, rest_call::cache_state_of($line), api::CACHE_HIT);
        $test_name = '... also in lower case as http/2 sends it';
        $line = strtolower(api::CACHE_HEADER) . ': ' . api::CACHE_MISS . "\r\n";
        $t->assert($test_name, rest_call::cache_state_of($line), api::CACHE_MISS);
        $test_name = '... but not from another header';
        $line = api::CSRF_TOKEN_HEADER . ': ' . api::CACHE_HIT . "\r\n";
        $t->assert($test_name, rest_call::cache_state_of($line), '');
        // the backend names the seconds of each step of a slow answer in its json, which the
        // frontend reads and removes, so that the answer is passed on like a fast one
        $steps = [system_time_type::DB_READ => 1.5, system_time_type::SQL_CREATE => 0.25];
        $api_json = json_encode([json_fields::NAME => word_names::MATH]);
        $slow_json = controller::json_with_time($api_json, $steps);
        $test_name = 'the steps of a slow api answer are the first field of its json';
        $t->assert_text_contains($test_name, $slow_json, rest_call::TIME_START);
        $test_name = '... which the frontend reads';
        $t->assert($test_name, rest_call::time_steps_of($slow_json), $steps);
        $test_name = '... and removes from the answer';
        $t->assert($test_name, rest_call::without_time($slow_json), $api_json);
        // negative: a fast answer, an empty object and a json list stay as they are
        $test_name = 'a fast api answer gets no steps';
        $t->assert($test_name, controller::json_with_time($api_json, []), $api_json);
        $test_name = '... and the frontend reads none';
        $t->assert($test_name, rest_call::time_steps_of($api_json), []);
        $test_name = '... and leaves the answer as it is';
        $t->assert($test_name, rest_call::without_time($api_json), $api_json);
        $test_name = 'an empty json object gets no steps';
        $t->assert($test_name, controller::json_with_time('{}', $steps), '{}');
        $test_name = 'a json list gets no steps, because it has no field for them';
        $t->assert($test_name, controller::json_with_time('[]', $steps), '[]');
        // a slow api call sends a status line with its step after each response time target, which the frontend
        // shows below the loading text and removes, so that the answer is read like the answer of a fast call
        $sts = new api_status(self::STATUS_START_SEC, self::STATUS_AFTER_SEC);
        $test_name = 'a slow api call sends a status line after the response time target';
        $status_line = $sts->line(system_time_type::DB_READ, self::STATUS_START_SEC + 1.25);
        $t->assert_text_contains($test_name, $status_line, rest_call::STATUS_START);
        $test_name = '... which the frontend shows by its step';
        $next_line = $sts->line(system_time_type::API_CTRL, self::STATUS_START_SEC + 2.5);
        [$api_steps, $answer] = rest_call::status_split($status_line . $next_line . $api_json);
        $t->assert($test_name, $api_steps, [system_time_type::DB_READ, system_time_type::API_CTRL]);
        $test_name = '... and removes from the answer';
        $t->assert($test_name, $answer, $api_json);
        // negative: a status line is sent only once per period, a fast call and a pod without target send none
        $test_name = '... but only once per response time target';
        $t->assert($test_name, $sts->line(system_time_type::DB_READ, self::STATUS_START_SEC + 2.75), '');
        $test_name = 'a fast api call sends no status line';
        $fast_sts = new api_status(self::STATUS_START_SEC, self::STATUS_AFTER_SEC);
        $t->assert($test_name, $fast_sts->line(system_time_type::DB_READ, self::STATUS_START_SEC + 0.5), '');
        $test_name = '... and without a response time target no call sends one';
        $off_sts = new api_status(self::STATUS_START_SEC, 0);
        $t->assert($test_name, $off_sts->line(system_time_type::DB_READ, self::STATUS_START_SEC + 10), '');
        $test_name = 'an answer without a status line stays as it is';
        $t->assert($test_name, rest_call::status_split($api_json), [[], $api_json]);
        $test_name = '... and a status line that has not yet arrived completely waits for its end';
        $part_line = rtrim($status_line, "\n");
        $t->assert($test_name, rest_call::status_split($part_line), [[], $part_line]);
        // only a client that asks for them gets the status lines, so that every other client gets the answer alone
        $test_name = 'the status lines are sent if the client asks for them';
        $t->assert_true($test_name, api_status::requested([api::STATUS_SERVER_KEY => api::STATUS_REQUESTED]));
        $test_name = '... by the header that php names with its server key';
        $t->assert($test_name, 'HTTP_' . strtoupper(str_replace('-', '_', api::STATUS_HEADER)), api::STATUS_SERVER_KEY);
        $test_name = '... but not without the header';
        $t->assert_false($test_name, api_status::requested([]));
        // the answer ends the status lines, because a status line behind it, e.g. of the database writes of
        // application::end_api, makes the answer unreadable for the frontend
        $test_name = 'the answer of a slow api call is sent as it is';
        $sys->times->on_switch = fn(string $step) => null; // stands for the status lines of application::start_status
        ob_start();
        new controller()->send_answer($api_json);
        $sent = ob_get_clean();
        // read before the assert, because each assert sets the progress line of the test log again (attach_progress)
        $has_status = isset($sys->times->on_switch);
        $t->assert($test_name, $sent, $api_json);
        $test_name = '... and ends its status lines';
        $t->assert_false($test_name, $has_status);
        // the frontend tells the user if it cannot read an answer, so that a page never misses its data silently
        $test_name = 'an api answer is read as json';
        $read_msg = new user_message_ui();
        $api_name = new rest_call()->class_to_api_name(value_list_ui::class);
        $answer = rest_call::json_of_answer($api_json, $api_name, $read_msg);
        $t->assert($test_name, $answer, [json_fields::NAME => word_names::MATH]);
        $test_name = '... without a message for the user';
        $t->assert_true($test_name, $read_msg->is_ok());
        $read_msg->reset();
        // negative: an answer with a status line behind it cannot be read, which the user is told
        $test_name = 'an api answer with a status line behind it is reported';
        rest_call::json_of_answer($api_json . $status_line, $api_name, $read_msg);
        $is_reported = $read_msg->has_msg_id(msg_id::API_ANSWER_UNREADABLE);
        $t->assert_true($test_name, $is_reported);
        $test_name = '... as a warning, so that e.g. the save of the same request is still done';
        $t->assert_true($test_name, $read_msg->is_ok());
        $read_msg->reset();
        $test_name = '... but an empty answer is no error';
        rest_call::json_of_answer('', $api_name, $read_msg);
        $t->assert_true($test_name, $read_msg->is_ok());
        // an object filled by a message that cannot be read tells the user why it stays empty
        $api_unreadable = $api_json . $status_line;
        $test_name = 'a list filled by an api message that cannot be read is reported';
        $phr_lst = new phrase_list_ui();
        $lst_msg = $phr_lst->set_from_json($api_unreadable);
        $t->assert_true($test_name, $lst_msg->has_msg_id(msg_id::API_ANSWER_UNREADABLE));
        $test_name = '... and stays empty';
        $t->assert_true($test_name, $phr_lst->is_empty());
        $test_name = '... and a list filled by an empty api message is reported as empty';
        $lst_msg = $phr_lst->set_from_json('');
        $t->assert_true($test_name, $lst_msg->has_msg_id(msg_id::API_MESSAGE_EMPTY));
        $unreadable_objects = [
            'a word' => new word(),
            'a phrase' => new phrase_ui(),
            'a verb list' => new verb_list_ui(),
            'the system log' => new sys_log_list_ui(),
            'the type lists' => new type_lists(),
            'the page cache' => new data_object()
        ];
        foreach ($unreadable_objects as $obj_name => $obj) {
            $test_name = $obj_name . ' filled by an api message that cannot be read is reported';
            $obj->set_from_json($api_unreadable, $read_msg);
            $t->assert_true($test_name, $read_msg->has_msg_id(msg_id::API_ANSWER_UNREADABLE));
            $read_msg->reset();
        }
        $test_name = 'a word is filled by an api message that can be read';
        $wrd = new word();
        $wrd->set_from_json(json_encode([json_fields::ID => word_names::MATH_ID, json_fields::NAME => word_names::MATH]), $read_msg);
        $t->assert($test_name, $wrd->name(), word_names::MATH);
        $test_name = '... without a message for the user';
        $t->assert_msg($test_name, $read_msg);
        $read_msg->reset();
        // the data of a page
        $phd = new phrase_data_ui();
        $test_name = 'the phrase data that cannot be read is reported as such';
        $phd->walk_of_answer($api_unreadable, $api_name, $read_msg);
        $t->assert_true($test_name, $read_msg->has_msg_id(msg_id::API_ANSWER_UNREADABLE));
        $test_name = '... and not as an empty message';
        $t->assert_false($test_name, $read_msg->has_msg_id(msg_id::API_MESSAGE_EMPTY));
        $read_msg->reset();
        $test_name = '... which is only reported for an empty answer';
        $phd->walk_of_answer('', $api_name, $read_msg);
        $t->assert_true($test_name, $read_msg->has_msg_id(msg_id::API_MESSAGE_EMPTY));
        $read_msg->reset();
        $test_name = 'the phrase data of a readable answer is returned';
        $walk = [json_fields::SELECTION => []];
        $t->assert($test_name, $phd->walk_of_answer(json_encode($walk), $api_name, $read_msg), $walk);
        $read_msg->reset();
        // the backend sends the log links of the internal errors of an api request with its answer,
        // which the frontend shows to the user and removes, so that the answer is passed on as created
        $links = ['link of the first error', 'link of the second error'];
        $err_json = controller::json_with_internal_errors($api_json, $links);
        $test_name = 'the internal errors of an api answer are sent first';
        $t->assert_text_contains($test_name, $err_json, rest_call::INTERNAL_ERRORS_START);
        $msg_ui = new user_message_ui();
        $test_name = '... which the frontend removes from the answer';
        $t->assert($test_name, rest_call::without_internal_errors($err_json, $msg_ui), $api_json);
        $test_name = '... and shows to the user with one notice per error';
        $t->assert($test_name, count($msg_ui->get_all_var_messages()), count($links));
        $test_name = '... as an error';
        $t->assert_false($test_name, $msg_ui->is_ok());
        // the backend sends the text of an internal error unescaped (log_msg), because the frontend escapes it
        // once when it shows it, so that a quoted name is shown with its quotes
        $quoted_err = 'the word "' . word_names::ZH . '" cannot be saved';
        $quoted_msg = new user_message_ui();
        rest_call::without_internal_errors(controller::json_with_internal_errors($api_json, [$quoted_err]), $quoted_msg);
        $quoted_html = new frontend()->user_msg_html($quoted_msg);
        $test_name = 'the quoted name of an internal error is shown with quotes';
        $t->assert_text_contains($test_name, $quoted_html, htmlspecialchars($quoted_err));
        // negative: a text that has been escaped before would show &quot; instead of the quotes
        $test_name = '... because it is escaped only once';
        $t->assert_text_not_contains($test_name, $quoted_html, htmlspecialchars(htmlspecialchars('"')));
        // a list, an error message and an empty answer come back exactly, because the answer is sent as a string
        $err_list = controller::json_with_internal_errors('[]', $links);
        $test_name = 'a json list with internal errors comes back as it is';
        $t->assert($test_name, rest_call::without_internal_errors($err_list, new user_message_ui()), '[]');
        $err_empty = controller::json_with_internal_errors('', $links);
        $test_name = 'an empty answer with internal errors comes back empty';
        $t->assert($test_name, rest_call::without_internal_errors($err_empty, new user_message_ui()), '');
        // negative: an answer without internal errors is not changed and adds no notice
        $test_name = 'an api answer without internal errors stays as it is';
        $t->assert($test_name, controller::json_with_internal_errors($api_json, []), $api_json);
        $msg_ui = new user_message_ui();
        $test_name = '... and the frontend leaves it as it is';
        $t->assert($test_name, rest_call::without_internal_errors($api_json, $msg_ui), $api_json);
        $test_name = '... without a notice for the user';
        $t->assert_true($test_name, $msg_ui->is_ok());
        // the frontend sums the wait and the steps of the api calls until they are booked to the time report
        $dto_ui = new data_object();
        $dto_ui->api_wait += 1.5;
        $dto_ui->add_api_steps([system_time_type::DB_READ => 1.0]);
        $dto_ui->add_api_steps([system_time_type::DB_READ => 0.25, system_time_type::SQL_CREATE => 0.5]);
        $test_name = 'the api wait not yet booked is taken for the time report';
        $t->assert($test_name, (string)$dto_ui->take_api_wait(), '1.5');
        $test_name = '... and the backend steps summed per step';
        $t->assert($test_name, $dto_ui->take_api_steps(),
            [system_time_type::DB_READ => 1.25, system_time_type::SQL_CREATE => 0.5]);
        // negative: a booked time is not booked again
        $test_name = 'a booked api wait is not taken again';
        $t->assert($test_name, (string)$dto_ui->take_api_wait(), '0');
        $test_name = '... and neither are the booked steps';
        $t->assert($test_name, $dto_ui->take_api_steps(), []);
        // the frontend splits the rest of its wait into the connect and the transfer of the answer
        $test_name = 'the wait for an api answer is split into connect and transfer';
        $t->assert($test_name, rest_call::transfer_steps(0.25, 0.5, 0.75),
            [system_time_type::API_CONNECT => 0.25, system_time_type::API_TRANSFER => 0.25]);
        // negative: a reused connection and an answer in one package add no step
        $test_name = '... but not without connect and transfer time';
        $t->assert($test_name, rest_call::transfer_steps(0, 0.5, 0.5), []);
        // the time from the open connection to the first byte is the server time, named by the kind of answer
        // a slow answer always names its steps, so an object without them has been fast
        $test_name = 'the server time of an api object without steps is a fast api response';
        $t->assert($test_name, rest_call::server_steps($api_json, 0.5), [system_time_type::API_FAST => 0.5]);
        $test_name = '... of a json list, which has no field for the steps, a list response';
        $t->assert($test_name, rest_call::server_steps('[]', 0.5), [system_time_type::API_LIST => 0.5]);
        $test_name = '... of an answer that is no json e.g. an error page a no json response';
        $t->assert($test_name, rest_call::server_steps('', 0.5), [system_time_type::API_NO_JSON => 0.5]);
        $test_name = '... and of a slow answer its steps and the part that the backend has not measured';
        $t->assert($test_name, rest_call::server_steps($slow_json, 2.0),
            [system_time_type::DB_READ => 1.5, system_time_type::SQL_CREATE => 0.25, system_time_type::API_NOT_MEASURED => 0.25]);
        // negative: a slow answer whose steps cover the whole server time has no unmeasured part
        $test_name = '... but without an unmeasured part if the steps cover the server time';
        $t->assert($test_name, rest_call::server_steps($slow_json, 1.75),
            [system_time_type::DB_READ => 1.5, system_time_type::SQL_CREATE => 0.25]);
        // the wait around the call that curl itself does not count e.g. the session cookie file
        $test_name = 'the wait that curl does not count is the curl time';
        $t->assert($test_name, rest_call::curl_step(1.0, 0.75), [system_time_type::API_CURL => 0.25]);
        $test_name = '... but not if curl has counted the whole wait';
        $t->assert($test_name, rest_call::curl_step(0.75, 0.75), []);
        // the render time of each component without its api wait and without the components within it
        $dto_ui = new data_object();
        $dto_ui->start_html_step(10.0);
        $dto_ui->start_html_step(11.0);
        $dto_ui->end_html_step(component_types::TEXT, 12.0);
        $dto_ui->api_wait += 0.5;
        $dto_ui->end_html_step(component_types::FORM_TITLE, 14.0);
        $test_name = 'a component is timed without the components within it';
        $t->assert($test_name, $dto_ui->take_html_steps(),
            [component_types::TEXT => 1.0, component_types::FORM_TITLE => 2.5]);
        $test_name = '... and after the booking only the components rendered since';
        $dto_ui->start_html_step(20.0);
        $dto_ui->end_html_step(component_types::TEXT, 20.25);
        $t->assert($test_name, $dto_ui->take_html_steps(), [component_types::TEXT => 0.25]);
        // negative: an end without a start e.g. after an error in the render adds no time
        $test_name = 'an end of a component without its start adds no time';
        $dto_ui->end_html_step(component_types::TEXT, 30.0);
        $t->assert($test_name, $dto_ui->take_html_steps(), []);
        // a step of a component e.g. the check of the results of a table is timed on its own
        $test_name = 'a timed step returns the result of its function';
        $dto_ui->start_html_step(microtime(true));
        $step_result = $dto_ui->html_step(ui_list::STEP_TABLE_CHECK, fn() => 7);
        $dto_ui->end_html_step(component_types::CALC_SHEET, microtime(true) + 1.0);
        $t->assert($test_name, $step_result, 7);
        $step_times = $dto_ui->take_html_steps();
        $test_name = '... and is booked under its name and out of the component around it';
        $t->assert($test_name, array_keys($step_times), [ui_list::STEP_TABLE_CHECK, component_types::CALC_SHEET]);
        $test_name = '... so the component keeps only its own time';
        $t->assert_true($test_name, $step_times[component_types::CALC_SHEET] >= 1.0
            and $step_times[component_types::CALC_SHEET] < 1.0 + $step_times[ui_list::STEP_TABLE_CHECK] + 0.5);
        // negative: a step outside a component is still booked, e.g. of a table created for an api call
        $test_name = 'a timed step without a component around it is booked too';
        $dto_ui->html_step(ui_list::STEP_TABLE_HTML, fn() => null);
        $t->assert($test_name, array_keys($dto_ui->take_html_steps()), [ui_list::STEP_TABLE_HTML]);
        // the test log shows the steps of a long page creation
        $test_name = 'the end of a step names it to the listener of the test log';
        $ended = [];
        $dto_ui->on_step = function (string $step) use (&$ended): void {
            $ended[] = $step;
        };
        $dto_ui->html_step(ui_list::STEP_TABLE_HTML, fn() => null);
        $t->assert($test_name, $ended, [ui_list::STEP_TABLE_HTML]);
        // negative: the start of a step names nothing, because only its end knows its name
        $test_name = '... but its start names nothing';
        $ended = [];
        $dto_ui->start_html_step(microtime(true));
        $t->assert($test_name, $ended, []);
        $dto_ui->take_html_steps();
        // a long php loop within one step names the step again, so that the test log gets a line while it runs
        $test_name = 'a loop within a step names the step to the listener of the test log';
        $ended = [];
        $dto_ui->progress(ui_list::STEP_CALC_COPIES);
        $t->assert($test_name, $ended, [ui_list::STEP_CALC_COPIES]);
        // negative: without a listener e.g. outside the tests the loop names nothing and does not fail
        $test_name = '... but a frontend cache without a listener names nothing';
        $ended = [];
        $dto_no_log = new data_object();
        $dto_no_log->progress(ui_list::STEP_CALC_COPIES);
        $t->assert($test_name, $ended, []);
        // a new frontend cache e.g. of a test group gets the listener before its first assert
        global $ui_sys;
        $ui_sys_keep = $ui_sys;
        $ui_sys = new data_object();
        $test_name = 'a new frontend cache has no listener of the test log';
        $has_listener = $ui_sys->on_step !== null;
        $t->assert_false($test_name, $has_listener);
        $test_name = '... until the test run attaches it';
        $t->attach_progress();
        $has_listener = $ui_sys->on_step !== null;
        $t->assert_true($test_name, $has_listener);
        $ui_sys = $ui_sys_keep;
        $t->attach_progress();
        $this->wait_progress_tests($t);
        // negative: the database key of an old link and an integer id are still accepted
        $test_name = 'the database key of an old link is still accepted';
        $url = 'http://localhost' . api::MAIN_SCRIPT . '?' . url_var::MASK . '=' . views::VALUE_DEFAULT_ID
            . '&' . url_var::ID . '=' . rawurlencode($grp_key);
        $url_array = $url_map->url_to_standard($lib->url_array($url), $msg);
        $t->assert($test_name, $url_array[url_var::ID], $grp_key);
        $test_name = 'an integer id is not changed by the url mapping';
        $url = 'http://localhost' . api::MAIN_SCRIPT . '?' . url_var::MASK . '=' . views::WORD_ID . '&id=1';
        $url_array = $url_map->url_to_standard($lib->url_array($url), $msg);
        $t->assert($test_name, $url_array[url_var::ID], '1');
        $test_name = 'a short name of a word that looks like a short group id is not changed';
        $url = 'http://localhost' . api::MAIN_SCRIPT . '?' . url_var::MASK . '=' . views::WORD_ID . '&id=A-';
        $url_array = $url_map->url_to_standard($lib->url_array($url), $msg);
        $t->assert($test_name, $url_array[url_var::ID], 'A-');

        // frontend::url_to_back_url returns the previous page from the '9'-prefixed back targets
        $test_name = 'url_to_back_url returns the back target view and id';
        $ui = new frontend();
        $back_url = $ui->url_to_back_url([
            url_var::BACK . url_var::MASK => views::WORD_ID,
            url_var::BACK . url_var::ID => 1
        ]);
        $t->assert($test_name, $back_url[url_var::MASK], views::WORD_ID);
        // negative: a url without a back target falls back to the start view
        $test_name = 'url_to_back_url without a back target returns the start view';
        $back_url = $ui->url_to_back_url([url_var::MASK => views::WORD_ID]);
        $t->assert($test_name, $back_url[url_var::MASK], views::START_ID);

        // a change opened from another page returns there, so the confirm view carries the mask of the
        // change as origin mask for the object type instead of overwriting the back target
        $test_name = 'a confirm keeps the calling page as back target';
        $cfm_msg = new user_message_ui();
        $cfm_url = $ui->url_to_action([
            url_var::MASK => views::WORD_ADD_DETAIL_ID,
            url_var::STEP => url_var::STEP_CONFIRM,
            url_var::NAME => word_names::TEST_ADD,
            url_var::BACK . url_var::MASK => views::WORD_ID,
            url_var::BACK . url_var::ID => word_names::ZH_ID
        ], $cfm_msg, $ui->dto, false);
        $t->assert($test_name, $cfm_url[url_var::BACK . url_var::ID] ?? 0, word_names::ZH_ID);
        $cfm_msg->reset();
        $test_name = 'a confirm carries the mask of the change as origin mask';
        $t->assert($test_name, $cfm_url[url_var::ORIGIN_MASK] ?? 0, views::WORD_ADD_DETAIL_ID);
        $test_name = 'a confirm without a calling page returns to the own view of the object';
        $cfm_url = $ui->url_to_action([
            url_var::MASK => views::WORD_ADD_DETAIL_ID,
            url_var::STEP => url_var::STEP_CONFIRM,
            url_var::NAME => word_names::TEST_ADD
        ], $cfm_msg, $ui->dto, false);
        $t->assert($test_name, $cfm_url[url_var::BACK . url_var::MASK] ?? 0, views::WORD_ID);
        $cfm_msg->reset();
        $test_name = 'a change from the start page returns to the own view of the object';
        $cfm_url = $ui->url_to_action([
            url_var::MASK => views::WORD_EDIT_ID,
            url_var::STEP => url_var::STEP_CONFIRM,
            url_var::ID => word_names::MINUTE_ID,
            url_var::NAME => word_names::MINUTE,
            url_var::BACK . url_var::MASK => views::START_ID
        ], $cfm_msg, $ui->dto, false);
        $t->assert($test_name, $cfm_url[url_var::BACK . url_var::MASK] ?? 0, views::WORD_ID);
        $cfm_msg->reset();
        $test_name = 'a change from the start page returns to the id of the object';
        $t->assert($test_name, $cfm_url[url_var::BACK . url_var::ID] ?? 0, word_names::MINUTE_ID);
        // the id of the written object replaces the back id only if the back target is its own page
        $test_name = 'a confirmed change returns to the calling page of another object';
        $cfm_url = $ui->url_to_action([
            url_var::MASK => views::CONFIRM_EDIT_ID,
            url_var::STEP => url_var::STEP_CONFIRMED,
            url_var::ID => word_names::MINUTE_ID,
            url_var::NAME => word_names::MINUTE,
            url_var::ORIGIN_MASK => views::WORD_EDIT_ID,
            url_var::BACK . url_var::MASK => views::WORD_ID,
            url_var::BACK . url_var::ID => word_names::ZH_ID
        ], $cfm_msg, $ui->dto, false);
        $t->assert($test_name, $cfm_url[url_var::ID] ?? 0, word_names::ZH_ID);
        $cfm_msg->reset();
        $test_name = 'a confirmed change from the own page shows the changed object';
        $cfm_url = $ui->url_to_action([
            url_var::MASK => views::CONFIRM_EDIT_ID,
            url_var::STEP => url_var::STEP_CONFIRMED,
            url_var::ID => word_names::MINUTE_ID,
            url_var::NAME => word_names::MINUTE,
            url_var::ORIGIN_MASK => views::WORD_EDIT_ID,
            url_var::BACK . url_var::MASK => views::WORD_ID,
            url_var::BACK . url_var::ID => word_names::MINUTE_ID
        ], $cfm_msg, $ui->dto, false);
        $t->assert($test_name, $cfm_url[url_var::ID] ?? 0, word_names::MINUTE_ID);
        $cfm_msg->reset();
        // a url without origin mask (e.g. of a workflow test) takes the back mask as the own view
        $test_name = 'a confirmed change without origin mask shows the changed object';
        $cfm_url = $ui->url_to_action([
            url_var::MASK => views::CONFIRM_EDIT_ID,
            url_var::STEP => url_var::STEP_CONFIRMED,
            url_var::ID => word_names::MINUTE_ID,
            url_var::NAME => word_names::MINUTE,
            url_var::BACK . url_var::MASK => views::WORD_ID,
            url_var::BACK . url_var::ID => word_names::MINUTE_ID
        ], $cfm_msg, $ui->dto, false);
        $t->assert($test_name, $cfm_url[url_var::ID] ?? 0, word_names::MINUTE_ID);
        $cfm_msg->reset();
        $test_name = 'a confirmed change without origin mask keeps the id of another object';
        $cfm_url = $ui->url_to_action([
            url_var::MASK => views::CONFIRM_EDIT_ID,
            url_var::STEP => url_var::STEP_CONFIRMED,
            url_var::ID => word_names::MINUTE_ID,
            url_var::NAME => word_names::MINUTE,
            url_var::BACK . url_var::MASK => views::WORD_ID,
            url_var::BACK . url_var::ID => word_names::ZH_ID
        ], $cfm_msg, $ui->dto, false);
        $t->assert($test_name, $cfm_url[url_var::ID] ?? 0, word_names::ZH_ID);
        $cfm_msg->reset();
        // the add form that has opened the detailed add form of the same object is done with the add
        $test_name = 'a confirmed add opened from another add form of the same object shows the new object';
        $cfm_url = $ui->url_to_action([
            url_var::MASK => views::CONFIRM_ADD_ID,
            url_var::STEP => url_var::STEP_CONFIRMED,
            url_var::ORIGIN_MASK => views::VALUE_ADD_DETAIL_ID,
            url_var::PHRASE_LIST => (string)word_names::ZH_ID,
            url_var::NUMERIC_VALUE => values::SAMPLE_INT,
            url_var::BACK . url_var::MASK => views::VALUE_ADD_NO_JS_ID,
            url_var::BACK . url_var::PATTERN => word_names::ZH
        ], $cfm_msg, $ui->dto, false);
        $t->assert($test_name, $cfm_url[url_var::MASK] ?? 0, views::VALUE_DEFAULT_ID);
        $test_name = '... without the vars of the add form';
        $t->assert($test_name, $cfm_url[url_var::PATTERN] ?? '', '');
        $cfm_msg->reset();
        $test_name = 'a confirmed add opened from the add form of another object returns to that form';
        $cfm_url = $ui->url_to_action([
            url_var::MASK => views::CONFIRM_ADD_ID,
            url_var::STEP => url_var::STEP_CONFIRMED,
            url_var::ORIGIN_MASK => views::FORMULA_ADD_ID,
            url_var::NAME => formula_names::JOULE_DEF,
            url_var::BACK . url_var::MASK => views::VALUE_ADD_NO_JS_ID
        ], $cfm_msg, $ui->dto, false);
        $t->assert($test_name, $cfm_url[url_var::MASK] ?? 0, views::VALUE_ADD_NO_JS_ID);
        $cfm_msg->reset();

        // url_mapper::human_url_to_json groups the 8-prefixed vars into 'original_data' and the
        // 9-prefixed vars into 'back', and converts the view id to the code id
        $test_name = 'human_url_to_json groups the pre values and back targets into subarrays';
        $json = $url_map->human_url_to_json([
            url_var::MASK => views::WORD_EDIT_ID,
            url_var::NAME => 'x',
            url_var::PRE . url_var::NAME => 'old',
            url_var::BACK . url_var::MASK => views::WORD_ID
        ], $msg);
        $t->assert_text_contains($test_name, $json, json_fields::URL_ORIGINAL_DATA);
        $t->assert_text_contains($test_name, $json, json_fields::URL_PART_BACK);
        $t->assert_text_contains($test_name, $json, views::WORD_EDIT);
        // negative: a top-level url key without a human mapping is reported as missing
        $test_name = 'human_url_to_json reports a url key without a human mapping';
        $err_msg = new user_message_ui();
        $url_map->human_url_to_json([url_var::MASK => views::WORD_EDIT_ID, 'zzz' => '1'], $err_msg);
        $t->assert_true($test_name, $err_msg->has_msg_id(msg_id::URL_MAP_MISSING));
        $test_name = 'human_url_to_json groups the link vars into a subarray';
        $link_json = $url_map->human_url_to_json([
            url_var::MASK => views::FORMULA_ADD_ID,
            url_var::LINK . url_var::PHRASE => word_names::MINUTE_ID
        ], $msg);
        $t->assert_text_contains($test_name, $link_json, json_fields::URL_PART_LINK);
        $test_name = 'human_url_to_json without link vars has no link subarray';
        $t->assert_text_not_contains($test_name, $json, json_fields::URL_PART_LINK);

        // the '7'-prefixed link vars name the link that an add view creates together with the new object
        $test_name = 'the link vars are prefixed with the link char';
        $link_part = html_base::link_url_part([url_var::PHRASE => word_names::MINUTE_ID]);
        $link_expected = url_var::LINK . url_var::PHRASE . url_var::EQ . word_names::MINUTE_ID;
        $t->assert($test_name, $link_part, $link_expected);
        $test_name = 'the link vars are read from the url without the prefix';
        $link_vars = html_base::link_vars([
            url_var::LINK . url_var::PHRASE => word_names::MINUTE_ID,
            url_var::BACK . url_var::MASK => views::WORD_ID
        ]);
        $t->assert($test_name, $link_vars[url_var::PHRASE] ?? 0, word_names::MINUTE_ID);
        $test_name = 'the back targets are no link vars';
        $t->assert($test_name, count($link_vars), 1);
        $test_name = 'a link var that a link may not name is dropped';
        $id_vars = html_base::link_vars([url_var::LINK . url_var::ID => word_names::MINUTE_ID]);
        $t->assert($test_name, count($id_vars), 0);
        $test_name = 'a prefixed url key is split into the prefix and the url key';
        $key_parts = url_var::split_prefix(url_var::BACK . url_var::MASK);
        $t->assert($test_name, $key_parts[0] . '|' . $key_parts[1], url_var::BACK . '|' . url_var::MASK);
        $test_name = 'a url key without prefix has no prefix';
        $key_parts = url_var::split_prefix(url_var::MASK);
        $t->assert($test_name, $key_parts[0], '');
        // the confirm view keeps the link vars for the confirm submit, the page after the add does not;
        // a valid formula of the factory, so that the url reaches the confirm view
        $test_name = 'a confirm keeps the link vars of the new object';
        $frm_url = [
            url_var::MASK => views::FORMULA_ADD_ID,
            url_var::NAME => formula_names::JOULE_DEF,
            url_var::DESCRIPTION => formula_names::JOULE_DEF_COM,
            url_var::TYPE => formula_types::CALC_ID,
            url_var::USER_EXPRESSION => formula_names::JOULE_DEF_EXP,
            url_var::LATEX => formula_names::JOULE_DEF_LATEX,
            url_var::STEP => url_var::STEP_CONFIRM,
            url_var::LINK . url_var::PHRASE => word_names::MINUTE_ID,
        ];
        $cfm_url = $ui->url_to_action($frm_url, $cfm_msg, $ui->dto, false);
        $t->assert($test_name, $cfm_url[url_var::LINK . url_var::PHRASE] ?? 0, word_names::MINUTE_ID);
        $test_name = '... on the confirm view';
        $t->assert($test_name, $cfm_url[url_var::MASK] ?? 0, views::CONFIRM_ADD_ID);
        $cfm_msg->reset();
        $test_name = 'the page after a confirmed add does not repeat the link vars';
        $cfm_url = $ui->url_to_action([
            url_var::MASK => views::CONFIRM_ADD_ID,
            url_var::STEP => url_var::STEP_CONFIRMED,
            url_var::ORIGIN_MASK => views::FORMULA_ADD_ID,
            url_var::NAME => formula_names::JOULE_DEF,
            url_var::LINK . url_var::PHRASE => word_names::MINUTE_ID,
            url_var::BACK . url_var::MASK => views::WORD_ID,
            url_var::BACK . url_var::ID => word_names::MINUTE_ID
        ], $cfm_msg, $ui->dto, false);
        $t->assert($test_name, $cfm_url[url_var::LINK . url_var::PHRASE] ?? '', '');
        $cfm_msg->reset();

        // url_var::action_step maps a confirmed action to the confirmed process step (which triggers the
        // db write), and a plain navigation action to the base step
        $test_name = 'action_step maps update_confirmed to the confirmed step';
        $t->assert($test_name, url_var::action_step(url_var::ACTION_CONFIRMED), url_var::STEP_CONFIRMED);
        // negative: a navigation action does not advance the process step
        $test_name = 'action_step maps a navigation action to the base step';
        $t->assert($test_name, url_var::action_step(url_var::ACTION_SHOW), url_var::STEP_BASE);

        // without_secrets masks the unhashed password of a login post so it is never logged (http/view.php);
        // a non-secret field like the username is kept unchanged so the log stays useful
        $dummy_pw = 'dummy unhashed password for the redaction unit test';
        $post = [url_var::USERNAME_HUMAN => users::TEST_USER_NAME, url_var::USER_PASSWORD_HUMAN => $dummy_pw];
        $redacted = url_var::without_secrets($post);
        $test_name = 'without_secrets masks the unhashed password';
        $t->assert($test_name, $redacted[url_var::USER_PASSWORD_HUMAN], url_var::SECRET_MASK);
        $test_name = 'without_secrets keeps a non-secret field unchanged';
        $t->assert($test_name, $redacted[url_var::USERNAME_HUMAN], users::TEST_USER_NAME);
        // the session token of a form alone allows to send a form in the name of the user
        $test_name = 'without_secrets masks the session token';
        $token_post = [url_var::SESSION_TOKEN => 'dummy session token for the redaction unit test'];
        $redacted = url_var::without_secrets($token_post);
        $t->assert($test_name, $redacted[url_var::SESSION_TOKEN], url_var::SECRET_MASK);

        // session_recovery_url: when the session token is not valid any more a logged-in (non-ip)
        // user is sent to the login page with the requested page kept as the '9'-prefixed back
        // target; a valid token or an anonymous / ip user needs no recovery (null)
        $req_url = [url_var::MASK => views::WORD_ID, url_var::ID => 2];
        $recovery = frontend::session_recovery_url(false, true, $req_url);
        $test_name = 'an expired token of a logged-in user shows the login page';
        $t->assert($test_name, $recovery[url_var::MASK], views::LOGIN_ID);
        $test_name = 'the login page keeps the requested page as the back target';
        $t->assert($test_name, $recovery[url_var::BACK . url_var::MASK], views::WORD_ID);
        // redirect_url: after an action the browser gets the next page as a plain get, so the url
        // must not repeat the action, show the session token or carry a typed password
        $act_url = [
            url_var::MASK => views::WORD_ID,
            url_var::ID => word_names::ZH_ID,
            url_var::BACK . url_var::MASK => views::START_ID,
            url_var::POST_SUBMIT => '',
            url_var::SESSION_TOKEN => 'dummy session token for the redirect unit test',
            url_var::USER_PASSWORD => 'dummy unhashed password for the redirect unit test'
        ];
        $redirect = frontend::redirect_url($act_url, $msg);
        $test_name = 'the redirect after an action shows the next page';
        $t->assert_text_contains($test_name, $redirect,
            api::MAIN_SCRIPT . url_var::PAR . url_var::MASK . url_var::EQ . views::WORD_ID);
        $test_name = 'the redirect after an action keeps the back target';
        $t->assert_text_contains($test_name, $redirect, url_var::BACK . url_var::MASK . url_var::EQ);
        $test_name = 'the redirect after an action does not repeat the action';
        $t->assert_text_not_contains($test_name, $redirect, url_var::POST_SUBMIT . url_var::EQ);
        $test_name = 'the redirect after an action does not show the session token';
        $t->assert_text_not_contains($test_name, $redirect, url_var::SESSION_TOKEN . url_var::EQ);
        $test_name = 'the redirect after an action does not show a password';
        $t->assert_text_not_contains($test_name, $redirect, url_var::USER_PASSWORD . url_var::EQ);
        // a get action mask (e.g. logout) would need the token again, so its page is not redirected
        $test_name = 'a next page that is itself an action is not redirected';
        $t->assert($test_name, frontend::redirect_url([url_var::MASK => views::LOGOUT_ID], $msg), '');
        // the login of the static start page returns to it
        $start_back = [url_var::MASK => views::LOGIN_ID, url_var::BACK . url_var::START_PAGE => 1];
        $test_name = 'the redirect after a signup from the start page opens the start page';
        $signup_back = [url_var::MASK => views::SIGNUP_ID, url_var::BACK . url_var::START_PAGE => 1];
        $t->assert($test_name, frontend::redirect_url(html_base::url_par_from_back_part($signup_back), $msg), api::START_PAGE);
        $test_name = 'the back link of the login from the start page opens the start page';
        $t->assert($test_name, html_base::url_from_back($start_back), api::START_PAGE);
        // e.g. the login opened from index_de.html goes back to it and not to the English start page
        $test_name = '... of the language of the page';
        $lan_keep = $ui_sys->lan;
        $ui_sys->lan = languages::TRANSLATE;
        $back_url_de = html_base::url_from_back($start_back);
        $ui_sys->lan = $lan_keep;
        $t->assert($test_name, $back_url_de, api::HOST_SAME . self::START_PAGE_FILE_DE);
        $test_name = 'the redirect after a login from the start page opens the start page';
        $t->assert($test_name, frontend::redirect_url(html_base::url_par_from_back_part($start_back), $msg), api::START_PAGE);
        // a signup instead of the login from the start page returns to the start page too
        $test_name = 'the signup link of the login from the start page keeps the back target';
        $login_page = new system_page()->login_body($start_back);
        $signup_href = htmlspecialchars($html->view_url(views::SIGNUP) . url_var::ADD . url_var::BACK . url_var::START_PAGE . url_var::EQ . '1', ENT_QUOTES) . '"';
        $t->assert_text_contains($test_name, $login_page, $signup_href);
        $test_name = '... and without a back target it opens the plain signup';
        $t->assert_text_contains($test_name, new system_page()->login_body(), htmlspecialchars($html->view_url(views::SIGNUP), ENT_QUOTES) . '"');
        // negative: another back target still opens its view
        $test_name = '... but another back target opens its view';
        $word_back = [url_var::MASK => views::LOGIN_ID, url_var::BACK . url_var::MASK => views::WORD_ID];
        $t->assert($test_name, html_base::url_from_back($word_back), api::MAIN_SCRIPT . url_var::PAR . url_var::MASK . url_var::EQ . views::WORD_ID);

        $test_name = 'a valid token needs no session recovery';
        $t->assert_true($test_name, frontend::session_recovery_url(true, true, $req_url) === null);
        $test_name = 'an anonymous or ip user with an expired token just gets the page again';
        $t->assert_true($test_name, frontend::session_recovery_url(false, false, $req_url) === null);

        $test_name = 'convert the standard url to pod interchangeable url';
        $url = 'http://localhost' . api::MAIN_SCRIPT . '?' . url_var::MASK . '=' . views::WORD_ADD_DETAIL_ID . '&id=1&debug=-1';
        $url_pod = $url_test->test_url($url_map->standard_url_to_pod($lib->url_array_with($url), $msg));
        $url_array = $lib->url_array($url_pod);
        // TODO Prio 2 activate
        //$view = $url_array[url_var::MASK_POD];
        //$t->assert($test_name, $view, views::WORD_ADD_ID);
        //$test_name = 'convert human-readable url keys to standard url keys';
        //$verb = $url_array[url_var::VERB];
        //$t->assert($test_name, $verb, 3);
        //$test_name = 'add default value of view for pod independent url';
        //$url = 'http://localhost' . api::MAIN_SCRIPT_REL . '?mask=';
        //$url_array = $url_map->url_to_standard($lib->url_array($url), $usr_msg);
        //$view = $url_array[url_var::MASK];
        //$t->assert($test_name, $view, views::START_CODE);
        $test_name = 'error message if mapping is missing';
        $url = 'http://localhost' . api::MAIN_SCRIPT . '?mask_id=&mapping_missing=3';
        $url_map->url_to_standard($lib->url_array($url), $msg);
        $err_msg = $msg->var_message_text();
        $t->assert($test_name, $err_msg, 'url mapper for "debug" is missing, url mapper for "id" is missing, url mapper for "mapping_missing" is missing');
        // negative: a url key without a pod mapping is reported as missing
        $test_name = 'pod url conversion reports a url key without a pod mapping';
        $pod_msg = new user_message_ui();
        $no_map_url = [url_var::MASK => views::WORD_ID, test_const::URL_KEY_UNKNOWN => '1'];
        $url_map->standard_url_to_pod($no_map_url, $pod_msg);
        $t->assert_true($test_name, $pod_msg->has_msg_id(msg_id::URL_MAP_MISSING));

    }

    /**
     * @param string $htaccess the text of a .htaccess e.g. of the docroot
     * @return string the type that the .htaccess gives to the files without extension that it allows by their names
     *                e.g. text/html, '' if it gives them none, so that apache sends them without a type
     */
    private function forward_page_type(string $htaccess): string
    {
        $result = '';
        if (preg_match(self::HTACCESS_NAMES_BLOCK, $htaccess, $block) === 1) {
            if (preg_match(self::HTACCESS_FORCE_TYPE, $block[1], $type) === 1) {
                $result = $type[1];
            }
        }
        return $result;
    }

    /**
     * only a plain view of a visitor without login may be answered with the database user of the cached pages
     *
     * @param test_cleanup $t the test harness used for the assertion
     */
    private function public_page_tests(test_cleanup $t): void
    {
        $word_url = [url_var::MASK => views::WORD_ID, url_var::ID => 2];
        $visitor = [url_var::SESSION_TOKEN => self::DUMMY_TOKEN];
        $test_name = 'the view of a word by a visitor can be a public page';
        $t->assert_true($test_name, frontend::can_be_public_page($word_url, $visitor));
        $test_name = '... and the bare landing page too';
        $t->assert_true($test_name, frontend::can_be_public_page([], []));

        // negative: each other request needs a user with more rights
        $url_vars = [
            url_var::USER => users::SYSTEM_TEST_NORMAL_ID,
            url_var::SESSION_TOKEN => self::DUMMY_TOKEN,
            url_var::POST_SUBMIT => 'Login',
            url_var::DEBUG => url_var::DEBUG_LEVEL_DB_READ
        ];
        foreach ($url_vars as $url_var => $value) {
            $test_name = '... but not a url with ' . $url_var;
            $t->assert_false($test_name, frontend::can_be_public_page([...$word_url, $url_var => $value], $visitor));
        }
        $session_vars = [
            url_var::SESSION_LOGGED => true,
            url_var::SESSION_REDIRECT_MSG => 'word added',
            url_var::SESSION_REPORT_PDF => '%PDF'
        ];
        foreach ($session_vars as $var => $value) {
            $test_name = '... and not a session with ' . $var;
            $t->assert_false($test_name, frontend::can_be_public_page($word_url, [...$visitor, $var => $value]));
        }
    }

    /**
     * the progress lines of the test log while an api call waits or a step of the pdf report starts,
     * which only a test writes, because only a test attaches a listener to the frontend cache
     *
     * @param test_cleanup $t the test run with the listener of the test log
     */
    private function wait_progress_tests(test_cleanup $t): void
    {
        global $ui_sys;
        $named = [];
        $dto_log = new data_object();
        $dto_log->on_step = function (string $step) use (&$named): void {
            $named[] = $step;
        };
        $dto_no_log = new data_object();
        $url = 'http://localhost/api/valueList/?words=1';

        $test_name = 'a slow api call of a test writes its progress while it waits';
        $t->assert_true($test_name, rest_call::attach_wait_progress(curl_init(), $dto_log, $url));
        // negative: a normal page request has no listener of the test log, so curl gets no progress callback
        $test_name = '... but a request without a listener of the test log gets no progress callback';
        $t->assert_false($test_name, rest_call::attach_wait_progress(curl_init(), $dto_no_log, $url));
        $test_name = '... and a request without a frontend cache neither';
        $t->assert_false($test_name, rest_call::attach_wait_progress(curl_init(), null, $url));
        $test_name = 'the wait of an api call names the api and its seconds to the test log';
        rest_call::wait_progress($dto_log, $url, 12.34);
        $t->assert($test_name, $named, ['api valueList waiting 12.3 sec']);
        // negative: without a listener the wait names nothing, but curl still continues the call
        $test_name = '... but a frontend cache without a listener names nothing';
        $named = [];
        $continue = rest_call::wait_progress($dto_no_log, $url, 1.0);
        $t->assert($test_name, $named, []);
        $test_name = '... and curl continues the call';
        $t->assert($test_name, $continue, 0);
        $test_name = 'a url without a path names only the wait';
        $t->assert($test_name, rest_call::wait_step_text('http://localhost', 2.0), 'api waiting 2 sec');
        // the requested data and the step of the backend e.g. its sql show which part of a slow call takes the time
        $test_name = 'the wait names the requested data and the last status line of the backend';
        $step_txt = rest_call::wait_step_text($url, 12.34, 'example portfolio split', 'db_read of sql word_by_id');
        $t->assert($test_name, $step_txt,
            'api valueList of "example portfolio split" waiting 12.3 sec, backend db_read of sql word_by_id');
        // negative: before the first status line of the backend only the requested data is named
        $test_name = '... but before the first status line only the requested data';
        $step_txt = rest_call::wait_step_text($url, 1.0, 'example portfolio split');
        $t->assert($test_name, $step_txt, 'api valueList of "example portfolio split" waiting 1 sec');

        // a step of the pdf report is shown to the user and named to the test log
        $ui_sys_keep = $ui_sys;
        $ui_sys = $dto_log;
        $shown = [];
        $show = function (msg_id $id) use (&$shown): void {
            $shown[] = $id->value;
        };
        $test_name = 'a step of the pdf report is shown to the user';
        new calculator_report()->report_step($show, msg_id::CALCULATOR_REPORT_STEP_TABLES);
        $t->assert($test_name, $shown, [msg_id::CALCULATOR_REPORT_STEP_TABLES->value]);
        $test_name = '... and named to the test log';
        $t->assert($test_name, $named, [msg_id::CALCULATOR_REPORT_STEP_TABLES->value]);
        // negative: outside the tests the frontend cache has no listener, so only the user sees the step
        $test_name = '... but a frontend cache without a listener names nothing';
        $ui_sys = $dto_no_log;
        $named = [];
        new calculator_report()->report_step(null, msg_id::CALCULATOR_REPORT_STEP_FILE);
        $t->assert($test_name, $named, []);
        $ui_sys = $ui_sys_keep;
        $t->attach_progress();
        $this->loop_progress_tests($t);
    }

    /**
     * the progress lines of the test log within the loops of the pdf report e.g. per row of a ranked table
     * and per page of the file, which name nothing outside the tests
     *
     * @param test_cleanup $t the test run with the listener of the test log
     */
    private function loop_progress_tests(test_cleanup $t): void
    {
        global $ui_sys;
        $msg = new user_message_ui();
        $named = [];
        $dto_log = new data_object();
        $listener = function (string $step) use (&$named): void {
            $named[] = $step;
        };
        $dto_log->on_step = $listener;
        $ui_sys_keep = $ui_sys;

        $ui_sys = $dto_log;
        $test_name = 'the rank of a row names the detail tables once to the test log';
        $rank = new ui_list()->rank_number(new phrase_ui(), new phrase_ui(), new value_list_ui(), $msg);
        $t->assert($test_name, $named, [ui_list::STEP_CALC_DETAILS]);
        $test_name = '... and a row without a number is the last row';
        $t->assert($test_name, $rank, -INF);
        // negative: outside the tests the frontend cache has no listener
        $test_name = '... but a frontend cache without a listener names nothing';
        $ui_sys = new data_object();
        $named = [];
        new ui_list()->rank_number(new phrase_ui(), new phrase_ui(), new value_list_ui(), $msg);
        $t->assert($test_name, $named, []);
        $ui_sys = $ui_sys_keep;
        $t->attach_progress();

        $test_name = 'the output of a pdf names only its own step to the test log';
        $pdf_log = new pdf_writer($msg);
        $pdf_log->on_step = $listener;
        $pdf_log->text(self::PROGRESS_PDF_TEXT);
        $file_log = $pdf_log->output();
        $t->assert($test_name, array_values(array_unique($named)), [pdf_writer::STEP_OUTPUT]);
        // negative: the listener changes nothing in the file, which a writer without a listener writes the same
        $test_name = '... but the file is the same as without a listener';
        $pdf = new pdf_writer($msg);
        $pdf->text(self::PROGRESS_PDF_TEXT);
        $t->assert($test_name, $pdf->output(), $file_log);
    }

    /**
     * the body of the page object_pages/buttons.html: a sample button of each colour set with the name
     * of the set (see docs/llm/frontend.md); the samples use the real classes and the colours of the
     * page head, so a change of the css or of config.yaml shows on the page; the mouse over sample is
     * painted with the hover colour, because a static page cannot show the hover
     *
     * @param html_base $html to build the theme style and the style links of the editor frame
     * @param user_message_ui $msg to report a configured colour that css could misread
     * @return string the html body with the samples
     */
    private function buttons_page(html_base $html, user_message_ui $msg): string
    {
        $page = '<h2>button colour sets</h2>' . "\n"
            . '<h4>main button (style_html.css)</h4>' . "\n"
            . '<p>every button of the pages, also with a bootstrap outline class, and the main buttons of the editors</p>' . "\n"
            . '<p>' . "\n"
            . '<button class="btn" type="button">active</button>' . "\n"
            . '<button class="btn" type="button" style="background: var(--btn-main-hover);">mouse over</button>' . "\n"
            . '<button class="btn" type="button" disabled>inactive</button>' . "\n"
            . '<button class="btn btn-outline-secondary" type="button">outline secondary</button>' . "\n"
            . '<button class="btn btn-outline-success" type="button">outline success</button>' . "\n"
            . '<button class="btn btn-outline-primary" type="button">outline primary</button>' . "\n"
            . '</p>' . "\n";
        // the buttons of a calculator page with the icon of their kind and their hint as tooltip, as html_base builds them
        $page .= '<h4>calculator button and report link (html_base::button, ref_to_frame, icon_and_text)</h4>' . "\n"
            . '<p>' . "\n"
            . $html->button($html->icon_and_text(icons::CALC_DOWNLOAD, triple_names::CALC_BUTTON_COM), html_base::BUTTON, styles::CALC_BUTTON, '', triple_names::CALC_BUTTON_HINT_COM) . "\n"
            . $html->ref_to_frame(api::MAIN_SCRIPT, triple_names::CALC_BUTTON_COM, styles::CALC_REPORT_FRAME, styles::CALC_BUTTON_LINK, icons::CALC_REPORT, triple_names::CALC_BUTTON_HINT_COM) . "\n"
            . '</p>' . "\n";
        // the editor css also sets its page e.g. the background and the fonts, so the editor sets are in a frame
        $editor = $html->theme_style($msg)
            . $html->link_style(files_shared::STYLE_HTML)
            . $html->link_style(files_shared::CALCULATOR_EDITOR_STYLE)
            . '<div class="editor" style="padding: 8px;">'
            . '<p>main button: load and save</p><p>'
            . '<button class="btn primary">Load</button> '
            . '<button class="btn primary" style="background: var(--btn-main-hover); border-color: var(--btn-main-hover);">mouse over</button> '
            . '<button class="btn primary" disabled>Save without changes</button></p>'
            . '<p>editor button: the other actions e.g. undo</p><p>'
            . '<button class="btn">Undo</button> '
            . '<button class="btn" style="border-color: var(--accent);">mouse over</button> '
            . '<button class="btn" disabled>Redo without history</button> '
            . '<button class="btn small">small</button></p>'
            . '<p>ghost button: a cancel next to a main action</p><p>'
            . '<button class="btn ghost">Cancel</button> '
            . '<button class="btn ghost" style="background: var(--accent-soft);">mouse over</button></p>'
            . '<p>danger button: a remove</p><p>'
            . '<button class="btn danger">Remove field</button></p>'
            . '</div>';
        $page .= '<h4>editor buttons (calculator_editor.css)</h4>' . "\n"
            . '<p>in a frame, because the editor css also sets its page e.g. the background and the fonts</p>' . "\n"
            . '<iframe title="editor buttons" style="width: 100%; height: 340px; border: none;" srcdoc="'
            . htmlspecialchars($editor, ENT_QUOTES) . '"></iframe>' . "\n";
        return $html->div($page, 'container mt-4');
    }

}
