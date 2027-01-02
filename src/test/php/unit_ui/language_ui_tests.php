<?php

/*

    test/unit/html/language.php - testing of the html frontend functions for languages
    ---------------------------

    the display tests for languages are added because a user (or admin)
    should have the possibility to add a new language via the GUI

    the selection list of languages is tested with the type list test
  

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
use Zukunft\ZukunftCom\main\php\web\const\paths as html_paths;
use Zukunft\ZukunftCom\test\php\const\paths as test_paths;

include_once html_paths::EXECUTE . 'system_form.php';
include_once html_paths::EXECUTE . 'ui_preview.php';
include_once html_paths::SYSTEM . 'language.php';
include_once html_paths::VALUE . 'value_list.php';
include_once html_paths::WORD . 'word.php';
include_once paths::SHARED_CONST_FIELDS . 'word_fields.php';
include_once paths::MODEL_HELPER . 'data_object.php';
include_once paths::MODEL_HELPER . 'db_cache_page.php';
include_once paths::MODEL_PHRASE . 'phrase.php';
include_once paths::MODEL_PHRASE . 'phrase_list.php';
include_once paths::SHARED_CONST . 'rest_ctrl.php';
include_once paths::SHARED . 'api.php';
include_once paths::SHARED . 'url_var.php';
include_once paths::SHARED_HELPER . 'Config.php';
include_once test_paths::UNIT . 'language_tests.php';
include_once test_paths::UNIT_UI . 'base_ui_tests.php';
include_once test_paths::UNIT_UI . 'system_view_ui_tests.php';
include_once test_paths::UTILS . 'test_base.php';

use Zukunft\ZukunftCom\main\php\cfg\helper\data_object as data_object_backend;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_cache_page;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\api;
use Zukunft\ZukunftCom\main\php\shared\const\rest_ctrl;
use Zukunft\ZukunftCom\main\php\shared\helper\Config;
use Zukunft\ZukunftCom\main\php\shared\types\system_time_type;
use Zukunft\ZukunftCom\main\php\web\component\execute\system_form;
use Zukunft\ZukunftCom\main\php\web\component\execute\ui_preview;
use Zukunft\ZukunftCom\main\php\web\frontend;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\system\language;
use Zukunft\ZukunftCom\main\php\web\user\user as user_ui;
use Zukunft\ZukunftCom\main\php\web\user\user_message as user_message_ui;
use Zukunft\ZukunftCom\main\php\web\value\value_list;
use Zukunft\ZukunftCom\main\php\web\word\word;
use Zukunft\ZukunftCom\main\php\shared\const\fields\word_fields;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\test\php\const\files as test_files;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;
use Zukunft\ZukunftCom\test\php\create\test_const;
use Zukunft\ZukunftCom\test\php\create\test_languages;
use Zukunft\ZukunftCom\test\php\unit\language_tests;
use Zukunft\ZukunftCom\test\php\utils\test_base;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;

class language_ui_tests
{

    // the start page of solution_prio.json in German, fetched from the pod with the parameters of the
    // English snapshot system_view_ui_tests::START_PAGE_DETAILS_FILE; in the use case folder and not next
    // to the English one, because the system view test removes every snapshot of views_by_id/start_page
    // that it has not written
    const string START_PAGE_DETAILS_DE_FILE = test_paths::HTML . test_paths::USE_CASES
        . system_view_ui_tests::START_PAGE_FILE_NAME . system_view_ui_tests::DETAILS_LIST_FILE_POSTFIX
        . '_' . languages::TRANSLATE;
    // the Swiss NPP vote page in German without javascript, next to the English snapshot of
    // system_views_read_tests::run_npp_ch_vote
    const string NPP_CH_VOTE_DE_FILE = test_paths::HTML . test_paths::USE_CASES
        . test_files::NPP_CH_VOTE_NO_JS . '_' . languages::TRANSLATE;
    // the label of the NPP vote page in English and in German (use_cases/npp_ch_vote.json)
    const string NPP_LABEL = 'New nuclear power plants in Switzerland: the vote of 28 February 2027';
    const string NPP_LABEL_DE = 'Neue Kernkraftwerke in der Schweiz: die Abstimmung vom 28. Februar 2027';
    // the same for the simple page of the vote
    const string NPP_CH_VOTE_SIMPLE_DE_FILE = test_paths::HTML . test_paths::USE_CASES
        . test_files::NPP_CH_VOTE_SIMPLE_NO_JS . '_' . languages::TRANSLATE;
    const string NPP_SIMPLE_LABEL = 'New nuclear power plants in Switzerland?';
    const string NPP_SIMPLE_LABEL_DE = 'Neue Kernkraftwerke in der Schweiz?';
    // an exception for the slow NPP page until task 6 of docs/llm/pending.md (the NPP page within the 30 s of php) is done
    const float NPP_POD_TIMEOUT = 120;

    function run(test_cleanup $t): void
    {
        $html = new html_base();
        $t_lan = new test_languages($t);
        $msg_ui = new user_message_ui();

        // start the test section (ts)
        $ts = 'unit ui html language ';
        $t->header($ts);

        $src = new language(
            $t_lan->language()->id(),
            $t_lan->language()->code_id,
            $t_lan->language()->name,
            $t_lan->language()->description
        );
        $test_page = $html->text_h2('language display test');
        $test_page .= 'with tooltip: ' . $src->name_tip() . '<br>';
        $test_page .= 'with link: ' . $src->name_link() . '<br>';
        $t->html_page_test($test_page, 'language', 'language', $msg_ui);

        // the popup form class must also accept a language (e.g. of the language add form),
        // which is a type object but not a db object
        $test_name = 'the popup form class of a language form is the language class name';
        $preview = new ui_preview();
        $t->assert_true($test_name, $preview->popup_class($src) != '');

        // the popup change table must also accept a language; without an own db field order the
        // change labels are derived from the url keys
        $test_name = 'the popup change table of a language form shows the changed name';
        $chg_html = $preview->popup_changes($msg_ui, [
            url_var::NAME => $src->name,
            url_var::PRE . url_var::NAME => ''
        ], $src);
        $t->assert_text_contains($test_name, $chg_html, $src->name);

        $t->subheader($ts . 'debug id');

        // the type object debug text shows the name, the id and the code id of the language
        $test_name = 'shows the name of the language';
        $dsp = $src->dsp_id();
        $t->assert_text_contains($test_name, $dsp, languages::DEFAULT_NAME);
        $test_name = '... its id';
        $id_txt = '(' . languages::DEFAULT_ID . ')';
        $t->assert_text_contains($test_name, $dsp, $id_txt);
        $test_name = '... and its code id';
        $t->assert_text_contains($test_name, $dsp, languages::DEFAULT);

        // negative: a language without a name has no name to show
        $test_name = 'shows no name for a language without a name';
        $lan_no_name = new language(languages::DEFAULT_ID, languages::DEFAULT);
        $dsp = $lan_no_name->dsp_id();
        $t->assert_text_not_contains($test_name, $dsp, languages::DEFAULT_NAME);

        $t->subheader($ts . 'symbol');

        // the symbol of a language is its wikimedia code e.g. "de" for German
        $test_name = 'the language del view shows the wikimedia code as the symbol';
        $sfm = new system_form();
        $lan_trn = $t_lan->language_translate();
        $lan_de = new language($lan_trn->id(), $lan_trn->code_id, $lan_trn->name, $lan_trn->description);
        $lan_de->wiki_code = $lan_trn->wiki_code;
        $t->assert($test_name, $sfm->show_language_symbol($lan_de), languages::TRANSLATE_WIKI);
        // negative: a language without wikimedia code shows no symbol and not its name instead
        $test_name = 'a language without wikimedia code shows no symbol';
        $t->assert($test_name, $sfm->show_language_symbol($src), '');
        $test_name = 'the admin symbol field of a language is filled with the wikimedia code';
        $sym_fld = $sfm->admin_form_language_symbol($lan_de);
        $t->assert_text_contains($test_name, $sym_fld, 'value="' . languages::TRANSLATE_WIKI . '"');
        // negative: the field of a language without wikimedia code is empty
        $test_name = 'the admin symbol field of a language without wikimedia code is empty';
        $sym_fld = $sfm->admin_form_language_symbol($src);
        $t->assert_text_not_contains($test_name, $sym_fld, 'value=');

        $t->subheader($ts . 'request');

        // only an admin can add a language, so only an admin gets the link to the language add view
        global $mtr;
        $test_name = 'an admin gets the link to the language add view';
        $msg_ui->usr = new user_ui($t->usr_admin->api_json());
        $req_html = $sfm->button_request($msg_ui);
        $t->assert_text_contains($test_name, $req_html, url_var::MASK . url_var::EQ . views::LANGUAGE_ADD_ID);
        $test_name = '... with the text to add languages';
        $t->assert_text_contains($test_name, $req_html, $mtr->txt(msg_id::BUTTON_ADD_LANGUAGES));
        // negative: a user who is no admin sees no button
        $test_name = 'a user who is no admin gets no language request button';
        $msg_ui->usr = new user_ui($t->usr1->api_json());
        $t->assert($test_name, $sfm->button_request($msg_ui), '');
        $msg_ui->usr = null;

        $this->run_page_language($t);
        $this->run_page_language_pod($t);
        $this->run_npp_ch_vote_pod($t);
    }

    /**
     * the language of the page url (task "language 9"): read from every url format, checked against
     * the known languages and carried by every link, form and redirect of the page, but only for a
     * language that is not the default one, so that every page in the default language is unchanged
     *
     * @param test_cleanup $t the test environment
     */
    private function run_page_language(test_cleanup $t): void
    {
        global $ui_sys;

        $html = new html_base();
        $t_lan = new test_languages($t);
        $msg_ui = new user_message_ui();

        // start the test section (ts)
        $ts = 'unit ui page language ';
        $t->header($ts);

        $t->subheader($ts . 'human url');

        // the human url names the language by its long name, which the url mapper maps to the short one
        $test_name = 'the human url names the language';
        $human_url = [url_var::MASK_HUMAN => views::START_CODE, url_var::LANGUAGE_HUMAN => languages::TRANSLATE];
        $t->assert($test_name, frontend::url_language($human_url), languages::TRANSLATE);
        // negative: a human url without language names none
        $test_name = 'a human url without language names none';
        $t->assert_null($test_name, frontend::url_language([url_var::MASK_HUMAN => views::START_CODE]));

        $t->subheader($ts . 'known language');

        $lan_lst = $t_lan->language_list();
        $test_name = 'a known language of the url is the language of the page';
        $t->assert($test_name, frontend::known_language(languages::TRANSLATE, $lan_lst, $msg_ui), languages::TRANSLATE);
        $test_name = '... without a message';
        $t->assert_false($test_name, $msg_ui->has_info());
        $test_name = 'a url without language gives the page no language';
        $t->assert_null($test_name, frontend::known_language(null, $lan_lst, $msg_ui));
        $test_name = '... and no message';
        $t->assert_false($test_name, $msg_ui->has_info());
        // negative: an unknown code is used neither for the api calls nor for the links, so the page is in the default language
        $test_name = 'an unknown language of the url is not the language of the page';
        $unknown = language_tests::LANGUAGE_CODE_UNKNOWN;
        $t->assert_null($test_name, frontend::known_language($unknown, $lan_lst, $msg_ui));
        $test_name = '... the message names the code';
        $t->assert_text_contains($test_name, $msg_ui->text(), $unknown);
        $test_name = '... and the known languages';
        $t->assert_text_contains($test_name, $msg_ui->text(), implode(', ', $lan_lst->code_ids()));
        $test_name = '... and is only a notice, so that the page is shown';
        $t->assert_true($test_name, $msg_ui->is_ok());
        $msg_ui->reset();

        // the page cache key and the links of the page use the url, so an unknown code is removed from it
        $test_name = 'the url of a page with an unknown language is used without it';
        $page_url = [url_var::MASK => views::WORD_ID];
        $unknown_url = $page_url + [url_var::LANGUAGE => $unknown];
        $t->assert($test_name, frontend::url_without_unknown_language($unknown_url, $msg_ui), $page_url);
        // negative: the url of a known language keeps it
        $test_name = 'the url of a page with a known language keeps it';
        $msg_ui->lan = languages::TRANSLATE;
        $de_url = $page_url + [url_var::LANGUAGE => languages::TRANSLATE];
        $t->assert($test_name, frontend::url_without_unknown_language($de_url, $msg_ui), $de_url);

        $t->subheader($ts . 'redirect');

        // e.g. the back target of a save names no language, so the redirect adds the language of the page
        $lan_par = url_var::LANGUAGE . url_var::EQ . languages::TRANSLATE;
        $test_name = 'the redirect after an action keeps the language of the page';
        $t->assert_text_contains($test_name, frontend::redirect_url($page_url, $msg_ui), url_var::ADD . $lan_par);
        // e.g. the login from the German static start page returns to it and not to the English one
        $test_name = '... and the return to the start page opens the static start page of the language';
        $start_back = [url_var::MASK => views::LOGIN_ID, url_var::BACK . url_var::START_PAGE => url_var::TRUE];
        $start_url = html_base::url_par_from_back_part($start_back);
        $t->assert($test_name, frontend::redirect_url($start_url, $msg_ui), api::HOST_SAME . base_ui_tests::START_PAGE_FILE_DE);
        // negative: a page in the default language or without language redirects without it
        $test_name = 'the redirect of a page in the default language names no language';
        $msg_ui->lan = languages::DEFAULT;
        $t->assert_text_not_contains($test_name, frontend::redirect_url($page_url, $msg_ui), url_var::LANGUAGE . url_var::EQ);
        $test_name = '... and the return to the start page opens the English one';
        $t->assert($test_name, frontend::redirect_url($start_url, $msg_ui), api::START_PAGE);
        $test_name = 'the redirect of a page without language names none';
        $msg_ui->lan = null;
        $t->assert_text_not_contains($test_name, frontend::redirect_url($page_url, $msg_ui), url_var::LANGUAGE . url_var::EQ);

        $t->subheader($ts . 'cache key');

        // the back page of a blocked change names no language (see http/view.php), but it is shown in the language
        // of the request, so its cache key takes the language of the page and not the one of the url
        $test_name = 'the url of the cache key gets the language of the page';
        $msg_ui->lan = languages::TRANSLATE;
        $t->assert($test_name, frontend::url_with_page_language($page_url, $msg_ui), $de_url);
        // negative: a page without language is cached without it, also if its url names one
        $test_name = 'the url of the cache key of a page without language names none';
        $msg_ui->lan = null;
        $t->assert($test_name, frontend::url_with_page_language($de_url, $msg_ui), $page_url);

        $t->subheader($ts . 'links and forms');

        // the url builders get no message, so they read the language of the page from the request cache like the user
        $lan_keep = $ui_sys->lan ?? null;
        $link_url = api::MAIN_SCRIPT . url_var::PAR . url_var::MASK . url_var::EQ . views::WORD_ID;
        $lan_par_html = htmlspecialchars(url_var::ADD . $lan_par);
        $lan_field = $html->form_hidden(url_var::LANGUAGE, languages::TRANSLATE);
        $ui_sys->lan = languages::TRANSLATE;
        $test_name = 'a link of a page in German carries the language';
        $t->assert_text_contains($test_name, $html->ref($link_url, languages::TRANSLATE_NAME), $lan_par_html);
        $test_name = 'a form of a page in German sends the language';
        $t->assert_text_contains($test_name, $html->form_user(), $lan_field);
        // e.g. the language menu links each language with its own code
        $test_name = 'a link that names its language keeps it';
        $en_url = $link_url . url_var::ADD . url_var::LANGUAGE . url_var::EQ . languages::DEFAULT;
        $t->assert_text_not_contains($test_name, $html->ref($en_url, languages::DEFAULT_NAME), $lan_par);
        $test_name = 'a link of a static page carries no language';
        $static_link = $html->ref($link_url, languages::TRANSLATE_NAME, with_user: false);
        $t->assert_text_not_contains($test_name, $static_link, $lan_par);
        $test_name = 'a link to the static start page carries no language';
        $t->assert_text_not_contains($test_name, $html->ref(api::START_PAGE, languages::TRANSLATE_NAME), $lan_par);
        // the values of the overwrite tables are in the default language, so they are never saved as a translation
        $undo_wrd = new word();
        $undo_wrd->set_id(word_names::MATH_ID);
        $undo_par = [url_var::LANGUAGE => languages::TRANSLATE];
        $undo_en = url_var::LANGUAGE . url_var::EQ . languages::DEFAULT;
        $test_name = 'the undo link of a page in German opens the confirm page in the default language';
        $undo_url = $undo_wrd->field_change_confirm_url(word_fields::FLD_NAME, word_names::MATH, '', $undo_par);
        $t->assert_text_contains($test_name, $undo_url, $undo_en);
        $test_name = '... and not in German';
        $t->assert_text_not_contains($test_name, $undo_url, $lan_par);
        // negative: a page in the default language or without language links and sends without it
        $ui_sys->lan = languages::DEFAULT;
        $test_name = 'a link of a page in the default language carries no language';
        $t->assert_text_not_contains($test_name, $html->ref($link_url, languages::DEFAULT_NAME), url_var::LANGUAGE . url_var::EQ);
        $test_name = 'the undo link of a page in the default language carries no language';
        $undo_url = $undo_wrd->field_change_confirm_url(word_fields::FLD_NAME, word_names::MATH, '');
        $t->assert_text_not_contains($test_name, $undo_url, url_var::ADD . url_var::LANGUAGE . url_var::EQ);
        $test_name = 'a form of a page in the default language sends no language';
        $t->assert_text_not_contains($test_name, $html->form_user(), html_base::NAME . '="' . url_var::LANGUAGE . '"');
        $ui_sys->lan = null;
        $test_name = 'a link of a page without language carries none';
        $t->assert_text_not_contains($test_name, $html->ref($link_url, languages::DEFAULT_NAME), url_var::LANGUAGE . url_var::EQ);
        $test_name = 'a form of a page without language sends none';
        $t->assert_text_not_contains($test_name, $html->form_user(), html_base::NAME . '="' . url_var::LANGUAGE . '"');
        $ui_sys->lan = $lan_keep;

        $t->subheader($ts . 'types cache');

        // the types row of the db cache is the same for every language, so its system objects are
        // loaded in the default language also for a request in another language
        $req_msg = new user_message($t->usr1);
        $req_msg->lan_id = languages::TRANSLATE_ID;
        $cac = new data_object_backend($t->usr1);
        $test_name = 'the system objects of the types cache are loaded in the default language';
        $t->assert($test_name, $cac->system_load_message($req_msg)->lan_id, languages::DEFAULT_ID);
        // negative: the request itself keeps its language
        $test_name = '... but the request keeps its language';
        $t->assert($test_name, $req_msg->lan_id, languages::TRANSLATE_ID);

        $t->subheader($ts . 'api cache key');

        // the api answer names the objects in the language of the request, so its cache is keyed by the language
        $usr_id = $t->usr1->id();
        $par = [url_var::NAME => word_names::MATH];
        $en_key = db_cache_page::api_key(phrase_list::class, $par, $usr_id, languages::DEFAULT_ID);
        $de_key = db_cache_page::api_key(phrase_list::class, $par, $usr_id, languages::TRANSLATE_ID);
        $test_name = 'the cached api answer of a request in German has its own key';
        $t->assert_text_contains($test_name, $de_key, rest_ctrl::LANGUAGE . url_var::EQ . languages::TRANSLATE);
        $test_name = '... with the user at the end, so that the drop of the answers of the user finds it';
        $usr_key = url_var::ADD . url_var::USER . url_var::EQ . $usr_id;
        $t->assert_text_ends($test_name, $de_key, $usr_key);
        // negative: the default language keeps the key of a request without language
        $test_name = 'the cached api answer of a request in the default language keeps its key';
        $t->assert($test_name, db_cache_page::api_key(phrase_list::class, $par, $usr_id, languages::DEFAULT_ID), $en_key);
        $test_name = '... which names no language';
        $t->assert_text_not_contains($test_name, $en_key, rest_ctrl::LANGUAGE . url_var::EQ);

        $t->subheader($ts . 'buffer message');

        // a buffer of the request message makes its own api calls, which must be in the language of the page
        $req_ui = new user_message_ui(new user_ui($t->usr1->api_json()));
        $req_ui->lan = languages::TRANSLATE;
        $req_ui->add(msg_id::LANGUAGE_UNKNOWN, [
            msg_id::VAR_LANGUAGE => $unknown,
            msg_id::VAR_NAME_LIST => languages::DEFAULT
        ], true);
        $buf_ui = $req_ui->clone_reset();
        $test_name = 'a buffer of the request keeps the language of the page';
        $t->assert($test_name, $buf_ui->lan, languages::TRANSLATE);
        $test_name = '... and the requesting user';
        $t->assert($test_name, $buf_ui->usr?->id(), $usr_id);
        // negative: a buffer of a page without language has none and starts without the messages of the request
        $test_name = 'a buffer of a page without language has none';
        $t->assert_null($test_name, new user_message_ui()->clone_reset()->lan);
        $test_name = 'a buffer starts without the messages of the request';
        $t->assert_false($test_name, $buf_ui->has_info());
    }

    /**
     * the page in German and the page with an unknown language fetched from the pod, which has
     * imported solution_prio.json with its German translations before this test
     *
     * @param test_cleanup $t the test environment
     */
    private function run_page_language_pod(test_cleanup $t): void
    {
        global $sys;

        // start the test section (ts)
        $ts = 'unit ui page language pod ';
        $t->header($ts);
        // the page in German writes a warning for each name without translation, which are closed again below
        $msg_adm = new user_message($t->usr_admin); // the admin who closes the warnings
        $log_id_before = $t->newest_open_log_id($msg_adm);

        // the same parameters as the English snapshot (localhost_ui_tests::run_start_page), only with the language
        $test_name = 'the start page in German matches the snapshot';
        $url = api::URL_DEV . views::START_ID
            . url_var::ADD . url_var::DISPLAY_LIST_SIZE . url_var::EQ . Config::LIMIT_MORE_LIST
            . url_var::ADD . url_var::DISPLAY_LIST_COLUMNS . url_var::EQ . value_list::COLUMN_TIERS_EX_MINOR
            . url_var::ADD . url_var::DISPLAY_LIST_VARIANCE . url_var::EQ . url_var::TRUE
            . url_var::ADD . url_var::LANGUAGE . url_var::EQ . languages::TRANSLATE;
        $t->step('German start page fetch from ' . $url);
        $sys->times->switch(system_time_type::LOCALHOST_VIEWS);
        $page = $t->link_to_pod((string)file_get_contents($url), THIS_URL);
        $sys->times->switch();
        $t->assert_html_page($test_name, $page, self::START_PAGE_DETAILS_DE_FILE, test_base::TIMEOUT_LIMIT_IMPORT);
        $test_name = 'the start page in German is marked as German';
        $t->assert_text_contains($test_name, $page, html_base::LANG . '="' . languages::TRANSLATE . '"');
        // the language menu links each language once, so a second link with the language is a link of the page
        $test_name = 'the links of the start page in German carry the language';
        $lan_par_html = htmlspecialchars(url_var::ADD . url_var::LANGUAGE . url_var::EQ . languages::TRANSLATE);
        $t->assert_greater($test_name, 1, substr_count($page, $lan_par_html));

        // negative: an unknown language gives the message and the page in the default language
        $unknown = language_tests::LANGUAGE_CODE_UNKNOWN;
        $url = api::URL_DEV . views::LOGIN_ID . url_var::ADD . url_var::LANGUAGE . url_var::EQ . $unknown;
        $t->step('page with an unknown language fetch from ' . $url);
        $sys->times->switch(system_time_type::LOCALHOST_VIEWS);
        $page = (string)file_get_contents($url);
        $sys->times->switch();
        // the languages of the pod are the languages of the test environment
        $exp_msg = new user_message_ui();
        $exp_msg->add(msg_id::LANGUAGE_UNKNOWN, [
            msg_id::VAR_LANGUAGE => $unknown,
            msg_id::VAR_NAME_LIST => implode(', ', $sys->typ_lst->lan->code_ids())
        ], true);
        $test_name = 'a page with an unknown language names the code and the known languages';
        $t->assert_text_contains($test_name, $page, $exp_msg->text());
        $test_name = '... and is shown in the default language';
        $t->assert_text_contains($test_name, $page, html_base::LANG . '="' . languages::DEFAULT . '"');
        $test_name = '... without the unknown code in its links';
        $t->assert_text_not_contains($test_name, $page, url_var::LANGUAGE . url_var::EQ . $unknown);

        // the read tests of the next run would find the open warnings as leftovers (sys_log_read_tests)
        $test_name = 'the warnings of the names without translation of the page in German are closed again';
        $t->close_missing_since($log_id_before, $msg_adm);
        $open_cnt = count($t->open_missing_since($log_id_before, $msg_adm));
        $t->assert($test_name, $open_cnt, 0, $t::TIMEOUT_LIMIT_DB, $msg_adm->text());
        $msg_adm->reset();
    }

    /**
     * the full and the simple page of the Swiss NPP vote in German
     *
     * @param test_cleanup $t the test environment
     */
    function run_npp_ch_vote_pod(test_cleanup $t): void
    {
        $this->assert_npp_page_pod($t, 'NPP vote page', views::CALCULATOR_ID,
            self::NPP_CH_VOTE_DE_FILE, self::NPP_LABEL_DE, self::NPP_LABEL);
        $this->assert_npp_page_pod($t, 'simple NPP vote page', views::SIMPLE_CALCULATOR_ID,
            self::NPP_CH_VOTE_SIMPLE_DE_FILE, self::NPP_SIMPLE_LABEL_DE, self::NPP_SIMPLE_LABEL);
    }

    /**
     * a page of the Swiss NPP vote in German without javascript fetched from the pod, which writes a warning for each
     * name of the page without German translation (translation::log_missing), so the page is fully translated if
     * it has written none; after run_page_language_pod, which has closed the warnings of the start page, because
     * an open warning of the same name would hide the new one
     *
     * @param test_cleanup $t the test environment
     * @param string $name the name of the page in the test names
     * @param int $msk_id the id of the view of the page
     * @param string $file the snapshot of the page
     * @param string $label_de the title of the page in German
     * @param string $label the title of the page in English, which the page must not show
     */
    private function assert_npp_page_pod(
        test_cleanup $t,
        string       $name,
        int          $msk_id,
        string       $file,
        string       $label_de,
        string       $label
    ): void
    {
        // start the test section (ts)
        $ts = 'unit ui ' . $name . ' in German ';
        $t->header($ts);
        $msg_adm = new user_message($t->usr_admin); // the admin who reads and closes the warnings
        $log_id_before = $t->newest_open_log_id($msg_adm);
        // the phrase id of the triple, which is negative, like the short urls of the NPP vote (config.yaml)
        $phr = new phrase($t->usr1);
        $phr->load_by_name(triple_names::NEW_NPP_VOTE, new user_message($t->usr1));
        // without javascript like the English snapshot of system_views_read_tests::run_npp_ch_vote
        $url = api::URL_DEV . $msk_id
            . url_var::ADD . url_var::ID . url_var::EQ . $phr->id()
            . url_var::ADD . url_var::JAVASCRIPT . url_var::EQ . url_var::FALSE
            . url_var::ADD . url_var::LANGUAGE . url_var::EQ . languages::TRANSLATE;
        // a light page in the same language fills the types and the config cache, so that the NPP page starts with
        // them; after the log id, because the warm-up writes the missing translations of the setup instead of the page
        $cac_url = api::URL_DEV . views::ABOUT_ID
            . url_var::ADD . url_var::LANGUAGE . url_var::EQ . languages::TRANSLATE
            . url_var::ADD . url_var::NO_CACHE . url_var::EQ . url_var::NO_CACHE_ON;
        $t->step('pod cache warm-up from ' . $cac_url);
        $t->pod_page($cac_url);
        // the insert limit of the system log is shared with a pod in the same folder, so the entries of an import
        // before would suppress the warnings of the page
        $log_start = time();
        if (!\sys_log_throttle_reset()) {
            $t->step('the insert limit of the system log cannot be reset');
        }
        $t->step($name . ' in German fetch from ' . $url);
        $page = $t->link_to_pod($t->pod_page($url), THIS_URL);
        // the token of the form, the time and the guest of the phrase data differ with each call of the pod
        $page = new library()->fix_volatile_in_html($page, test_const::DUMMY_SESSION_TOKEN);
        $page = $t->fix_volatile_phrase_data_time($page);
        $page = $t->fix_volatile_phrase_data_user($page);
        $test_name = 'the ' . $name . ' in German is complete';
        $is_complete = $t->assert_page_complete($test_name, $page, self::NPP_POD_TIMEOUT);
        // the checks of a cut page would only repeat its error or pass because of the cut (docs/llm/dependent-errors.md)
        if ($is_complete) {
            $test_name = 'the ' . $name . ' in German matches the snapshot';
            $t->assert_html_page($test_name, $page, $file, test_base::TIMEOUT_LIMIT_IMPORT);
            $test_name = '... and shows the label in German';
            $t->assert_text_contains($test_name, $page, $label_de);
            // negative: the English label is replaced, also in the json data of the page
            $test_name = '... but not the label in English';
            $t->assert_text_not_contains($test_name, $page, $label);
            // negative: else a page with a missing translation would pass
            $test_name = '... and all warnings of the page are written to the system log';
            $suppressed = \sys_log_suppressed($log_start);
            $t->assert($test_name, $suppressed, 0);
            $t->step($name . ' in German: ' . $t->missing_facts($log_id_before, $suppressed, $msg_adm));
            $test_name = '... and every name of the page has a German translation';
            $missing = $t->open_missing_since($log_id_before, $msg_adm);
            $log_texts = implode(', ', array_column($missing, 'log_text'));
            $t->assert($test_name, count($missing), 0, $t::TIMEOUT_LIMIT_DB, $log_texts);
        } else {
            $t->step('the snapshot, labels and translations of the cut ' . $name . ' in German are not checked');
        }
        // the read tests of the next run would find the open warnings as leftovers (sys_log_read_tests)
        $t->close_missing_since($log_id_before, $msg_adm);
        $msg_adm->reset();
    }

}