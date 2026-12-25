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
use Zukunft\ZukunftCom\test\php\const\paths as test_paths;

include_once paths::DB . 'sql_creator.php';
include_once paths::DB . 'sql_db.php';
include_once paths::EXPORT . 'export_type.php';
include_once paths::EXPORT . 'export_type_list.php';
include_once paths::MODEL_HELPER . 'data_object.php';
include_once paths::MODEL_LANGUAGE . 'translation.php';
include_once paths::MODEL_LANGUAGE . 'translation_list.php';
include_once paths::MODEL_WORD . 'word.php';
include_once test_paths::CONST . 'word_names.php';
include_once test_paths::CONST . 'files.php';

use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\export\export_type;
use Zukunft\ZukunftCom\main\php\cfg\export\export_type_list;
use Zukunft\ZukunftCom\main\php\cfg\helper\data_object;
use Zukunft\ZukunftCom\main\php\cfg\language\language;
use Zukunft\ZukunftCom\main\php\cfg\language\language_form;
use Zukunft\ZukunftCom\main\php\cfg\language\translation;
use Zukunft\ZukunftCom\main\php\cfg\language\translation_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\test\php\const\word_names;
use Zukunft\ZukunftCom\test\php\const\files as test_files;
use Zukunft\ZukunftCom\main\php\shared\const\rest_ctrl;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\enum\language_codes;
use Zukunft\ZukunftCom\main\php\shared\enum\language_forms;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\helper\Translator;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\frontend;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\html\rest_call;
use Zukunft\ZukunftCom\main\php\web\types\language_list;
use Zukunft\ZukunftCom\main\php\web\system\language as ui_language;
use Zukunft\ZukunftCom\main\php\web\user\user_message as user_message_ui;
use Zukunft\ZukunftCom\main\php\web\word\word as word_ui;
use Zukunft\ZukunftCom\test\php\create\test_languages;
use Zukunft\ZukunftCom\test\php\create\test_types;
use Zukunft\ZukunftCom\test\php\create\test_words;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula;
use Zukunft\ZukunftCom\main\php\cfg\ref\source;
use Zukunft\ZukunftCom\main\php\cfg\word\triple;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\create\test_triples;
use Zukunft\ZukunftCom\test\php\const\formula_names;
use Zukunft\ZukunftCom\test\php\create\test_formulas;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types;

class language_tests
{

    // a language code that languages.csv does not name
    const string LANGUAGE_CODE_UNKNOWN = 'xx';
    // a language code of a url that points from the folder of the translation files to config.yaml
    const string LANGUAGE_CODE_PATH = '..' . DIRECTORY_SEPARATOR . 'config';
    // the texts of de.yaml and de_ch.yaml of the regional variant test
    const string TEXT_CLOSE_GROUPS_DE = 'Alle Gruppen schließen';
    const string TEXT_CLOSE_GROUPS_CH = 'Alle Gruppen schliessen';
    const string TEXT_DELAYED_FIX_DE = 'Ausstehende Fehlerbehebungen';
    const string TEXT_DELAYED_FIX_CH = 'Pendente Fehlerbehebungen';
    // a German name with ß and the same name in Swiss German
    const string NAME_DE = 'Straße';
    const string NAME_CH = 'Strasse';

    function run(test_cleanup $t): void
    {
        global $sys;

        // init
        $t_lan = new test_languages();
        $t_typ = new test_types($t);
        $msg = new user_message();
        $msg_ui = new user_message_ui();
        $t->name = 'language->';
        $t->resource_path = 'db/language/';

        // start the test section (ts)
        $ts = 'unit language ';
        $t->header($ts);

        $t->subheader($ts . 'sql setup');
        $lan = new language('');
        $t->assert_sql_table_create($lan);
        $t->assert_sql_index_create($lan);

        $t->subheader($ts . 'form sql setup');
        $lan_for = new language_form('');
        $t->assert_sql_table_create($lan_for);
        $t->assert_sql_index_create($lan_for);
        $t->assert_sql_foreign_key_create($lan_for);


        $t->subheader($ts . 'api');

        global $sys;
        $lan = $sys->typ_lst->lan->get_by_code_id(languages::DEFAULT);
        $t->assert_api($lan, 'language');

        $t->subheader($ts . 'api mapper');

        $test_name = 'the language mapper sets the wikimedia code';
        $lan = new language('');
        $lan->api_mapper(json_decode($t_lan->language_translate()->api_json(), true), $msg);
        $t->assert($test_name, $lan->wiki_code, languages::TRANSLATE_WIKI);
        $msg->reset();

        // negative: an empty wikimedia code is no code, so the language keeps none
        $test_name = 'the language mapper ignores an empty wikimedia code';
        $lan = new language('');
        $lan->api_mapper([json_fields::WIKI_CODE => '', json_fields::LOCAL_NAME => '', json_fields::USAGE => ''], $msg);
        $t->assert_null($test_name, $lan->wiki_code);
        $msg->reset();

        $t->subheader($ts . 'api json array');

        // the wikimedia code of a language is part of the api message
        $test_name = 'wikimedia code';
        $lan = $t_lan->language_translate();
        $vars = $lan->api_json_array([], $msg);
        $t->assert($test_name, $vars[json_fields::WIKI_CODE] ?? null, languages::TRANSLATE_WIKI);
        $msg->reset();

        // negative: a language without a wikimedia code sends an empty code
        $test_name = 'no wikimedia code';
        $lan = $t_lan->language();
        $vars = $lan->api_json_array([], $msg);
        $t->assert_null($test_name, $vars[json_fields::WIKI_CODE] ?? null);
        $msg->reset();

        $t->subheader($ts . 'export');

        // the wikimedia code of a language is exported
        $test_name = 'export wikimedia code';
        $lan = $t_lan->language_translate();
        $exp = $lan->export_json($msg, [], false);
        $t->assert($test_name, $exp[json_fields::WIKI_CODE], languages::TRANSLATE_WIKI);
        $msg->reset();

        // negative: a language without a wikimedia code exports no code
        $test_name = 'export no wikimedia code';
        $lan = $t_lan->language();
        $exp = $lan->export_json($msg, [], false);
        $t->assert_key_not_exists($test_name, json_fields::WIKI_CODE, $exp);
        $msg->reset();

        // the local name of a language is exported
        $test_name = 'export local name';
        $lan = $t_lan->language_translate();
        $exp = $lan->export_json($msg, [], false);
        $t->assert($test_name, $exp[json_fields::LOCAL_NAME], languages::TRANSLATE_LOCAL_NAME);
        $msg->reset();

        // negative: a language without a local name exports no local name
        $test_name = 'export no local name';
        $lan = $t_lan->language_translate();
        $lan->local_name = null;
        $exp = $lan->export_json($msg, [], false);
        $t->assert_key_not_exists($test_name, json_fields::LOCAL_NAME, $exp);
        $msg->reset();

        // the usage of a language is exported
        $test_name = 'export usage';
        $lan = $t_lan->language_translate();
        $exp = $lan->export_json($msg, [], false);
        $t->assert($test_name, $exp[json_fields::USAGE], languages::TRANSLATE_USAGE);
        $msg->reset();

        // negative: a language without a usage exports no usage
        $test_name = 'export no usage';
        $lan = $t_lan->language();
        $exp = $lan->export_json($msg, [], false);
        $t->assert_key_not_exists($test_name, json_fields::USAGE, $exp);
        $msg->reset();


        // start the test section (ts)
        $ts = 'unit language form ';
        $t->header($ts);

        $t->subheader($ts . 'api');

        global $sys;
        $lan_typ = $sys->typ_lst->lan_for->get_by_code_id(language_forms::PLURAL);
        $t->assert_api($lan_typ, 'language_form_cache');

        $t->subheader($ts . 'api mapper');

        $test_name = 'the language form mapper sets the language';
        $api_json = json_decode($t_typ->language_form()->api_json(), true);
        $api_json[json_fields::LANGUAGE] = languages::DEFAULT_ID;
        $lan_for = new language_form('');
        $lan_for->api_mapper($api_json, $msg);
        $t->assert($test_name, $lan_for->lng_id, languages::DEFAULT_ID);
        $msg->reset();

        // negative: an empty language is no language, so the language form keeps none
        $test_name = 'the language form mapper ignores an empty language';
        $lan_for = new language_form('');
        $lan_for->api_mapper([json_fields::LANGUAGE => ''], $msg);
        $t->assert_null($test_name, $lan_for->lng_id);
        $msg->reset();

        $t->subheader($ts . 'api json array');

        // the language of a language form is sent by its id
        $test_name = 'language id';
        $lan_for = $t_typ->language_form();
        $lan_for->lng_id = languages::DEFAULT_ID;
        $vars = $lan_for->api_json_array([], $msg);
        $t->assert($test_name, $vars[json_fields::LANGUAGE] ?? null, languages::DEFAULT_ID);
        $msg->reset();

        // negative: a language form without a language sends an empty language id
        $test_name = 'no language id';
        $lan_for = $t_typ->language_form();
        $vars = $lan_for->api_json_array([], $msg);
        $t->assert_null($test_name, $vars[json_fields::LANGUAGE] ?? null);
        $msg->reset();

        $t->subheader($ts . 'export');

        // the language of a language form is exported by its id
        $test_name = 'export language id';
        $lan_for = $t_typ->language_form();
        $lan_for->lng_id = languages::DEFAULT_ID;
        $exp = $lan_for->export_json($msg, [], false);
        $t->assert($test_name, $exp[json_fields::LANGUAGE], languages::DEFAULT_ID);
        $msg->reset();

        // negative: a language form without a language exports no language
        $test_name = 'export no language id';
        $lan_for = $t_typ->language_form();
        $exp = $lan_for->export_json($msg, [], false);
        $t->assert_key_not_exists($test_name, json_fields::LANGUAGE, $exp);
        $msg->reset();


        // start the test section (ts)
        $ts = 'unit language list ';
        $t->header($ts);

        $t->subheader($ts . 'api');
        $lst = $t_lan->language_list();
        $t->assert_api($lst, 'language_list');

        // the languages of the footer of the static start pages, of the dummy list of languages.csv
        $t->subheader($ts . 'major languages');
        $test_name = 'the major languages include a language of the menu e.g. Arabic';
        $major_lst = $sys->typ_lst->lan->major_languages();
        $t->assert_key_exists($test_name, languages::REVERSE, $major_lst);
        // negative: e.g. Hindi, which only the view of all languages lists, until its translation has started
        $test_name = '... but not a language without translation e.g. Hindi';
        $t->assert_key_not_exists($test_name, languages::EXTRA, $major_lst);

        $t->subheader($ts . 'ui');
        // the end of a link and of a list entry, which the expected texts below use
        $a_end = '</' . html_base::A . '>';
        $li_end = '</' . html_base::LI . '>';
        $test_name = 'header language select list';
        $lst = $t_lan->language_list();
        $api_json = $lst->api_json_array([], $msg);
        $ui_lst = new language_list();
        $ui_lst->set_from_json_array($api_json, $msg_ui, ui_language::class);
        $html = new html_base();
        $url = $html->url_back(views::START_ID);
        $target = $t->file('unit/language/header_select_list.html');
        $t->assert_html($test_name, $ui_lst->select_list_item($url), $target);
        // e.g. the view "Language selection", which the world icon of the static start page opens
        $test_name = 'the list of all languages links a language to its start page e.g. Deutsch to index_de.html';
        $links = $ui_lst->start_page_links();
        $de_url = html_base::start_page_url(languages::TRANSLATE);
        $de_tag = '<a href="' . $de_url . '" title="' . languages::TRANSLATE_NAME . '">';
        $de_link = $de_tag . languages::TRANSLATE_LOCAL_NAME . $a_end;
        $t->assert_text_contains($test_name, $links, $de_link);
        $test_name = '... and English to the static start page of the docroot';
        $en_url = html_base::start_page_url(languages::DEFAULT);
        $en_link = '<a href="' . $en_url . '">' . languages::DEFAULT_LOCAL_NAME . $a_end;
        $t->assert_text_contains($test_name, $links, $en_link);
        // negative: by its local name, which the speakers of the language can read
        $test_name = '... by its local name and not by its English name';
        $de_by_name = '>' . languages::TRANSLATE_NAME . $a_end;
        $t->assert_text_not_contains($test_name, $links, $de_by_name);
        // e.g. all languages of the database in up to seven columns on a wide screen, without dots (style_html.css)
        $test_name = '... in up to seven columns';
        $columns_class = html_base::CLASS_HTML . '="' . html_base::CLASS_LIST_COLUMNS . '"';
        $t->assert_text_contains($test_name, $links, $columns_class);
        // negative: the language menu of the header is a drop-down list in one column
        $test_name = '... but not the language menu of the header';
        $menu = $ui_lst->select_list_item($url);
        $t->assert_text_not_contains($test_name, $menu, $columns_class);
        // e.g. a language that the database has without its name in the language
        $test_name = 'a language without local name is linked by its English name e.g. Spanish';
        $api_json = $t_lan->list_without_local_name()->api_json_array([], $msg);
        $ui_lst = new language_list();
        $ui_lst->set_from_json_array($api_json, $msg_ui, ui_language::class);
        $links_no_local = $ui_lst->start_page_links();
        $es_url = html_base::start_page_url(languages::OFTEN);
        $es_link = '<a href="' . $es_url . '">' . languages::OFTEN_NAME . $a_end;
        $t->assert_text_contains($test_name, $links_no_local, $es_link);
        $test_name = '... also with an empty local name e.g. French';
        $fr_url = html_base::start_page_url(languages::NICE);
        $fr_link = '<a href="' . $fr_url . '">' . languages::NICE_NAME . $a_end;
        $t->assert_text_contains($test_name, $links_no_local, $fr_link);
        // negative: a link always shows a text (coding.md)
        $test_name = '... and never as a link without text';
        $no_text = '">' . $a_end;
        $t->assert_text_not_contains($test_name, $links_no_local, $no_text);
        // e.g. the api answers in another order, so that the menu, the list of all languages and the type list do
        // not depend on it (coding.md)
        $test_name = 'the language menu is sorted by id e.g. English first also if the api answer starts with German';
        $api_json = $t_lan->list_reversed()->api_json_array([], $msg);
        $ui_lst = new language_list();
        $ui_lst->set_from_json_array($api_json, $msg_ui, ui_language::class);
        $menu_rev = $ui_lst->select_list_item($url);
        $menu_entries = explode($li_end, $menu_rev);
        $first_entry = $menu_entries[0];
        $en_entry = url_var::LANGUAGE . url_var::EQ . languages::DEFAULT . '">' . languages::DEFAULT_LOCAL_NAME;
        $t->assert_text_contains($test_name, $first_entry, $en_entry);
        // negative: not in the order of the api answer
        $test_name = '... and not German first';
        $de_entry = url_var::LANGUAGE . url_var::EQ . languages::TRANSLATE . '"';
        $t->assert_text_not_contains($test_name, $first_entry, $de_entry);
        $test_name = 'the list of all languages is sorted by id e.g. English before German';
        $links_rev = $ui_lst->start_page_links();
        $en_de = $html->list_item($en_link) . $html->list_item($de_link);
        $t->assert_text_contains($test_name, $links_rev, $en_de);
        // negative: not in the order of the api answer
        $test_name = '... and not in the order of the api answer';
        $de_en = $html->list_item($de_link) . $html->list_item($en_link);
        $t->assert_text_not_contains($test_name, $links_rev, $de_en);
        $test_name = 'a frontend type list sorted by id starts with the lowest id e.g. English';
        $sorted = $ui_lst->sort_by_id();
        $first_name = $sorted[0]->name();
        $t->assert($test_name, $first_name, languages::DEFAULT_NAME);
        // negative: an empty list
        $test_name = '... and an empty list sorted is empty';
        $no_sorted = new language_list()->sort_by_id();
        $t->assert($test_name, $no_sorted, []);
        // e.g. German, which is translated (languages::MENU_LANGUAGES)
        $test_name = 'the language menu shows the languages of the menu e.g. German';
        $api_json = $t_lan->list_with_extra()->api_json_array([], $msg);
        $ui_lst = new language_list();
        $ui_lst->set_from_json_array($api_json, $msg_ui, ui_language::class);
        $menu_extra = $ui_lst->select_list_item($url);
        $t->assert_text_contains($test_name, $menu_extra, $de_entry);
        // negative: e.g. Hindi, which the database has, but into which nothing is translated yet
        $test_name = '... but not a language without translation e.g. Hindi';
        $hi_entry = url_var::LANGUAGE . url_var::EQ . languages::EXTRA . '"';
        $t->assert_text_not_contains($test_name, $menu_extra, $hi_entry);
        $test_name = 'the list of all languages shows also a language without translation e.g. Hindi by its local name';
        $links_extra = $ui_lst->start_page_links();
        $hi_url = html_base::start_page_url(languages::EXTRA);
        $hi_tag = '<a href="' . $hi_url . '" title="' . languages::EXTRA_NAME . '">';
        $hi_link = $hi_tag . languages::EXTRA_LOCAL_NAME . $a_end;
        $t->assert_text_contains($test_name, $links_extra, $hi_link);
        // e.g. the regional variant Swiss German, which the German speakers find under German
        $test_name = 'the language menu does not show a regional variant e.g. Swiss German';
        $ch_entry = url_var::LANGUAGE . url_var::EQ . languages::SWISS_GERMAN . '"';
        $t->assert_text_not_contains($test_name, $menu_extra, $ch_entry);
        // positive: the list of all languages has the regional variant
        $test_name = '... but the list of all languages shows it by its local name';
        $ch_url = html_base::start_page_url(languages::SWISS_GERMAN);
        $ch_tag = '<a href="' . $ch_url . '" title="' . languages::SWISS_GERMAN_NAME . '">';
        $ch_link = $ch_tag . languages::SWISS_GERMAN_LOCAL_NAME . $a_end;
        $t->assert_text_contains($test_name, $links_extra, $ch_link);
        // e.g. to leave out the texts of the languages of a config value (ui_list::start_intro_text)
        $test_name = 'the frontend language list has the code ids of its languages';
        $api_json = $t_lan->language_list()->api_json_array([], $msg);
        $ui_lst = new language_list();
        $ui_lst->set_from_json_array($api_json, $msg_ui, ui_language::class);
        $code_ids = $ui_lst->code_ids();
        $t->assert_contains($test_name, $code_ids, [languages::DEFAULT, languages::TRANSLATE]);
        $test_name = '... and an empty list has none';
        $no_code_ids = new language_list()->code_ids();
        $t->assert($test_name, $no_code_ids, []);


        // start the test section (ts)
        $ts = 'unit language of the request ';
        $t->header($ts);

        $t->subheader($ts . 'backend message');

        $test_name = 'a request without language uses the default language';
        $t->assert($test_name, $msg->lan_id, languages::DEFAULT_ID);

        $test_name = 'an absent language parameter keeps the default language';
        $msg->set_language_by_code_id(null);
        $t->assert($test_name, $msg->lan_id, languages::DEFAULT_ID);

        $test_name = 'an absent language parameter reports nothing';
        $t->assert_false($test_name, $msg->has_msg());
        $msg->reset();

        // negative: an unknown code is reported and the request continues in the default language
        $test_name = 'an unknown language keeps the default language';
        $msg->set_language_by_code_id(self::LANGUAGE_CODE_UNKNOWN);
        $t->assert($test_name, $msg->lan_id, languages::DEFAULT_ID);

        $test_name = 'an unknown language is only a warning';
        $t->assert_true($test_name, $msg->is_ok());

        $test_name = 'an unknown language names the code';
        $t->assert_text_contains($test_name, $msg->text(), self::LANGUAGE_CODE_UNKNOWN);

        $test_name = 'an unknown language names the known codes';
        $t->assert_text_contains($test_name, $msg->text(), languages::TRANSLATE);
        $msg->reset();

        $test_name = 'the language parameter sets the language of the request';
        $msg->set_language_by_code_id(languages::TRANSLATE);
        $t->assert($test_name, $msg->lan_id, languages::TRANSLATE_ID);

        $test_name = 'a buffer of the request keeps the language';
        $lan_id = $msg->clone_reset()->lan_id;
        $t->assert($test_name, $lan_id, languages::TRANSLATE_ID);

        $test_name = 'a buffer of a request without language keeps the default language';
        $lan_id = new user_message()->clone_reset()->lan_id;
        $t->assert($test_name, $lan_id, languages::DEFAULT_ID);
        $msg->reset();

        $t->subheader($ts . 'page url');

        $test_name = 'the page url names the language';
        $url_lan = frontend::url_language([url_var::LANGUAGE => languages::TRANSLATE]);
        $t->assert($test_name, $url_lan, languages::TRANSLATE);

        $test_name = 'a page url without language names none';
        $url_lan = frontend::url_language([url_var::MASK => views::START_ID]);
        $t->assert_null($test_name, $url_lan);

        $test_name = 'the ui texts follow the language of the page url';
        $ui_lan = frontend::ui_language(languages::TRANSLATE, language_codes::SYS);
        $t->assert($test_name, $ui_lan, languages::TRANSLATE);

        $test_name = 'the ui texts of a page url without language keep the configured language';
        $ui_lan = frontend::ui_language(null, language_codes::SYS);
        $t->assert($test_name, $ui_lan, language_codes::SYS);

        // e.g. the loading text "Collecting data …" of view.php?m=1&q=zh, because zh.yaml has every ui text
        $test_name = 'the ui texts of a language of the start pages follow the page url e.g. Chinese';
        $ui_lan = frontend::ui_language(languages::LONG_CHAR, language_codes::SYS);
        $t->assert($test_name, $ui_lan, languages::LONG_CHAR);

        // negative: e.g. Hindi, which has no translation file
        $test_name = 'the ui texts of a language without ui translation keep the configured language';
        $ui_lan = frontend::ui_language(languages::EXTRA, language_codes::SYS);
        $t->assert($test_name, $ui_lan, language_codes::SYS);

        // negative: the language of the url is never part of the path of a file, e.g. not of config.yaml
        $test_name = 'the ui texts of a page url with a path as language keep the configured language';
        $ui_lan = frontend::ui_language(self::LANGUAGE_CODE_PATH, language_codes::SYS);
        $t->assert($test_name, $ui_lan, language_codes::SYS);

        $t->subheader($ts . 'api call');

        $rest = new rest_call();
        $api_url = rest_ctrl::PATH . url_var::PAR . url_var::ID . url_var::EQ . languages::DEFAULT_ID;
        $lan_par = rest_ctrl::LANGUAGE . url_var::EQ . languages::TRANSLATE;

        // negative: a page without q sends the api call unchanged
        $test_name = 'the api call of a page without language is unchanged';
        $t->assert($test_name, $rest->url_with_language($api_url, $msg_ui), $api_url);

        $test_name = 'the api call of a page with language names it';
        $msg_ui->lan = languages::TRANSLATE;
        $t->assert($test_name, $rest->url_with_language($api_url, $msg_ui), $api_url . url_var::ADD . $lan_par);

        $test_name = 'the api call without url vars names the language as the first var';
        $t->assert($test_name, $rest->url_with_language(rest_ctrl::PATH, $msg_ui), rest_ctrl::PATH . url_var::PAR . $lan_par);

        // the database has no texts of a regional variant, so the page shows the texts of the base language
        $test_name = 'the api call of a regional variant asks for its base language e.g. Swiss German for German';
        $msg_ui->lan = languages::SWISS_GERMAN;
        $t->assert($test_name, $rest->url_with_language($api_url, $msg_ui), $api_url . url_var::ADD . $lan_par);
        $msg_ui->reset();

        $this->run_regional_variant($t);
        $this->run_translation($t);
        $this->run_translation_export($t);
        $this->run_translation_other_objects($t);
    }

    /**
     * the texts of a regional variant: Swiss German writes "ss" for the "ß" of German, except its own texts
     * @param test_cleanup $t the test environment
     */
    private function run_regional_variant(test_cleanup $t): void
    {
        $ts = 'unit regional variant ';
        $t->header($ts);
        $t->subheader($ts . 'ui texts');
        $mtr_ch = new Translator(languages::SWISS_GERMAN);
        $mtr_de = new Translator(languages::TRANSLATE);

        $test_name = 'a German ui text with ß is shown with ss in Swiss German';
        $t->assert($test_name, $mtr_ch->txt(msg_id::TABLE_EDITOR_CLOSE_GROUPS), self::TEXT_CLOSE_GROUPS_CH);
        // negative: the German text keeps its ß
        $test_name = '... but keeps its ß in German';
        $t->assert($test_name, $mtr_de->txt(msg_id::TABLE_EDITOR_CLOSE_GROUPS), self::TEXT_CLOSE_GROUPS_DE);
        $test_name = 'an own Swiss German text is shown unchanged';
        $t->assert($test_name, $mtr_ch->txt(msg_id::ADMIN_TITLE_ERRORS_DELAYED_FIX), self::TEXT_DELAYED_FIX_CH);
        // negative: German has its own text
        $test_name = '... and not in German';
        $t->assert($test_name, $mtr_de->txt(msg_id::ADMIN_TITLE_ERRORS_DELAYED_FIX), self::TEXT_DELAYED_FIX_DE);

        $test_name = 'a regional variant has a text for every message by its base language';
        $t->assert_true($test_name, Translator::has_texts(languages::SWISS_GERMAN));
        // negative: its file has only its own texts, so no static start page
        $test_name = '... but no translation file with every text';
        $t->assert_false($test_name, Translator::has_language_file(languages::SWISS_GERMAN));
        $test_name = 'the ui texts of a regional variant follow the page url';
        $ui_lan = frontend::ui_language(languages::SWISS_GERMAN, language_codes::SYS);
        $t->assert($test_name, $ui_lan, languages::SWISS_GERMAN);
        // negative: e.g. US English, which is no variant with own texts, keeps the configured language
        $test_name = '... but not a regional variant without texts e.g. US English';
        $ui_lan = frontend::ui_language(languages::US_ENGLISH, language_codes::SYS);
        $t->assert($test_name, $ui_lan, language_codes::SYS);

        $t->subheader($ts . 'data names');
        $msg_ui = new user_message_ui();

        $test_name = 'a German name with ß is shown with ss on a Swiss German page';
        $msg_ui->lan = languages::SWISS_GERMAN;
        $wrd = new word_ui();
        $wrd->api_mapper([json_fields::ID => word_names::MATH_ID, json_fields::NAME => self::NAME_DE], $msg_ui);
        $t->assert($test_name, $wrd->name(), self::NAME_CH);
        // the conversion is only shown, so that the edit form and a save keep the stored name
        $test_name = '... but the edit form and the save keep the stored name with ß';
        $wrd_api = $wrd->api_array([], $msg_ui);
        $t->assert($test_name, [$wrd->name_to_edit(), $wrd_api[json_fields::NAME]], [self::NAME_DE, self::NAME_DE]);
        // negative: a name changed by the user is saved as the user has written it
        $test_name = '... and a name changed by the user is saved as written';
        $wrd->set_name(self::NAME_CH);
        $t->assert($test_name, $wrd->name_to_edit(), self::NAME_CH);
        $msg_ui->reset();
        // negative: the German page keeps the ß
        $test_name = '... but with ß on a German page';
        $msg_ui->lan = languages::TRANSLATE;
        $wrd = new word_ui();
        $wrd->api_mapper([json_fields::ID => word_names::MATH_ID, json_fields::NAME => self::NAME_DE], $msg_ui);
        $t->assert($test_name, $wrd->name(), self::NAME_DE);
        $msg_ui->reset();
    }

    /**
     * the import of the translations of a named object (docs/llm/json_structure.md "Translations")
     * @param test_cleanup $t the test environment
     */
    private function run_translation(test_cleanup $t): void
    {
        $ts = 'unit translation ';
        $t->header($ts);
        $t->subheader($ts . 'import mapper');
        $msg = new user_message($t->usr1);
        $obj_name = word_names::MATH;
        $name_de = word_names::MATH . ' ' . languages::TRANSLATE;
        $unknown_code = self::LANGUAGE_CODE_UNKNOWN;

        $test_name = 'a translation keyed by the language code is mapped';
        $trl_lst = new translation_list();
        $json = [languages::TRANSLATE => [json_fields::NAME => $name_de]];
        $trl_lst->import_mapper($json, translation::JSON_FIELDS, $obj_name, $msg);
        $trl_name = $trl_lst->get(languages::TRANSLATE_ID)?->name;
        $t->assert($test_name, $trl_name, $name_de);
        $test_name = '... without a message';
        $t->assert_true($test_name, $msg->is_ok());
        $msg->reset();

        $test_name = 'the plural of a word is translated';
        $wrd = new word($t->usr1);
        $trl_json = [languages::TRANSLATE => [json_fields::PLURAL => $name_de]];
        $wrd->import_mapper([json_fields::NAME => $obj_name, json_fields::TRANSLATIONS => $trl_json], $msg);
        $trl_plural = $wrd->trl_lst?->get(languages::TRANSLATE_ID)?->plural;
        $t->assert($test_name, $trl_plural, $name_de);
        $msg->reset();

        $test_name = 'an empty translation removes the translation of the user';
        $trl_lst = new translation_list();
        $trl_lst->import_mapper([languages::TRANSLATE => []], translation::JSON_FIELDS, $obj_name, $msg);
        $t->assert_true($test_name, $trl_lst->get(languages::TRANSLATE_ID)?->is_empty());
        $msg->reset();

        // negative: an unknown code, the default language, a field that is no text and a list are reported
        $test_name = 'a translation to an unknown language code is reported';
        $trl_lst = new translation_list();
        $json = [$unknown_code => [json_fields::NAME => $name_de]];
        $trl_lst->import_mapper($json, translation::JSON_FIELDS, $obj_name, $msg);
        $t->assert_text_contains($test_name, $msg->text(), $unknown_code);
        $test_name = '... and not added';
        $t->assert_true($test_name, $trl_lst->is_empty());
        $msg->reset();

        $test_name = 'a translation to the default language is reported';
        $trl_lst = new translation_list();
        $json = [languages::DEFAULT => [json_fields::NAME => $name_de]];
        $trl_lst->import_mapper($json, translation::JSON_FIELDS, $obj_name, $msg);
        $t->assert_false($test_name, $msg->is_ok());
        $msg->reset();

        $test_name = 'a field that cannot be translated is reported';
        $trl_lst = new translation_list();
        $json = [languages::TRANSLATE => [json_fields::PLURAL => $name_de]];
        $trl_lst->import_mapper($json, translation::JSON_FIELDS, $obj_name, $msg);
        $t->assert_text_contains($test_name, $msg->text(), json_fields::PLURAL);
        $msg->reset();

        $test_name = 'translations given as a list are reported';
        $trl_lst = new translation_list();
        $json = [[json_fields::NAME => $name_de]];
        $trl_lst->import_mapper($json, translation::JSON_FIELDS, $obj_name, $msg);
        $t->assert_false($test_name, $msg->is_ok());
        $msg->reset();

        $t->subheader($ts . 'compare');
        $trl = new translation(languages::TRANSLATE_ID);
        $trl->name = $name_de;
        $trl_same = clone $trl;
        $test_name = 'a translation with the same texts is the same';
        $t->assert_true($test_name, $trl->is_same($trl_same));
        $test_name = '... but not one with another description';
        $trl_same->description = $obj_name;
        $t->assert_false($test_name, $trl->is_same($trl_same));
        $test_name = '... and not a missing standard';
        $t->assert_false($test_name, $trl->is_same(null));
        $test_name = 'a translation with a name is not empty';
        $t->assert_false($test_name, $trl->is_empty());
        // a user who is not the owner needs an own row only for a text that differs from the standard
        $test_name = 'a translation that sets only a text of the standard is covered by the standard';
        $t->assert_true($test_name, $trl->is_covered_by($trl_same));
        $test_name = '... but not the other way round, because the description would get lost';
        $t->assert_false($test_name, $trl_same->is_covered_by($trl));
        $test_name = '... and not without a standard';
        $t->assert_false($test_name, $trl->is_covered_by(null));
        $test_name = 'a cleared description is not set, so that the description in the default language is shown';
        $trl_same->clear_text(json_fields::DESCRIPTION);
        $t->assert_null($test_name, $trl_same->description);
        $test_name = '... but the name is kept';
        $t->assert($test_name, $trl_same->name, $name_de);
        $test_name = '... and without name the translation is empty, which removes the row of the user';
        $trl_same->clear_text(json_fields::NAME);
        $t->assert_true($test_name, $trl_same->is_empty());

        $t->subheader($ts . 'missing translation');
        $t->resource_path = 'db/sys_log/';
        $sc = new sql_creator();
        $test_name = 'an open warning of the system log is found by its text';
        $sc->reset(sql_db::POSTGRES);
        $t->assert_qp($trl->load_sql_open_log($sc, $name_de), $sc->db_type, $test_name);
        $sc->reset(sql_db::MYSQL);
        $t->assert_qp($trl->load_sql_open_log($sc, $name_de), $sc->db_type, $test_name);
    }

    /**
     * the export of the translations in the import format, so that an import of the export gives the same object
     * (docs/llm/json_structure.md "Translations")
     * @param test_cleanup $t the test environment
     */
    private function run_translation_export(test_cleanup $t): void
    {
        $ts = 'unit translation ';
        $t->subheader($ts . 'export');
        $msg = new user_message($t->usr1);
        $t_wrd = new test_words($t);
        $name_de = word_names::MATH . ' ' . languages::TRANSLATE;
        $name_de2 = $name_de . ' 2';
        $plural_de = word_names::MATH_PLURAL . ' ' . languages::TRANSLATE;

        $test_name = 'a word exports the translations in memory in the import format with the plural';
        $trl_json = [languages::TRANSLATE => [json_fields::NAME => $name_de, json_fields::PLURAL => $plural_de]];
        $wrd = new word($t->usr1);
        $wrd->import_mapper([json_fields::NAME => word_names::MATH, json_fields::TRANSLATIONS => $trl_json], $msg);
        $exp = $wrd->export_json($msg, [], false);
        $exp_txt = json_encode($exp[json_fields::TRANSLATIONS] ?? null);
        $target = json_encode($trl_json);
        $t->assert($test_name, $exp_txt, $target);
        $msg->reset();

        // negative: the phrase data of a page has the names of the request language and no translations block,
        // which also spares the page one query per object
        $test_name = 'a word exports no translations if the export excludes them, even with translations in memory';
        $exp = $wrd->export_json($msg, [export_type::EXCL_TRANSLATIONS], false);
        $t->assert_key_not_exists($test_name, json_fields::TRANSLATIONS, $exp);
        $msg->reset();

        $test_name = '... but exports them if the export types do not exclude them';
        $exp = $wrd->export_json($msg, new export_type_list([export_type::INCL_LINKED]), false);
        $t->assert_key_exists($test_name, json_fields::TRANSLATIONS, $exp);
        $msg->reset();

        // negative: no empty translations object, so that the export of an object without translation is unchanged
        $test_name = 'a word without translation exports no translations';
        $exp = $t_wrd->word()->export_json($msg, [], false);
        $t->assert_key_not_exists($test_name, json_fields::TRANSLATIONS, $exp);
        $msg->reset();

        // negative: the import of an object that cannot translate the plural would refuse it
        $test_name = 'a field that the object cannot translate is not exported';
        $trl = new translation(languages::TRANSLATE_ID);
        $trl->name = $name_de;
        $trl->plural = $plural_de;
        $trl_lst = new translation_list();
        $trl_lst->add($trl);
        $exp = $trl_lst->export_json($msg, translation::JSON_FIELDS);
        $exp_de = $exp[languages::TRANSLATE] ?? [];
        $t->assert_key_not_exists($test_name, json_fields::PLURAL, $exp_de);
        $msg->reset();

        $t->subheader($ts . 'seen by the user');
        $std = new translation(languages::TRANSLATE_ID);
        $std->name = $name_de;
        $own = new translation(languages::TRANSLATE_ID);
        $own->name = $name_de2;
        $owner_id = $t->usr1->id();
        $usr_id = $t->usr2->id();

        $test_name = 'a user sees the own translation';
        $db_trl_lst = [$owner_id => [languages::TRANSLATE_ID => $std], $usr_id => [languages::TRANSLATE_ID => $own]];
        $trl_lst = new translation_list();
        $trl_lst->add_seen_by_user($db_trl_lst, $usr_id, $owner_id);
        $seen_name = $trl_lst->get(languages::TRANSLATE_ID)?->name;
        $t->assert($test_name, $seen_name, $name_de2);

        $test_name = 'a user without own translation sees the standard translation of the owner';
        $db_trl_lst = [$owner_id => [languages::TRANSLATE_ID => $std]];
        $trl_lst = new translation_list();
        $trl_lst->add_seen_by_user($db_trl_lst, $usr_id, $owner_id);
        $seen_name = $trl_lst->get(languages::TRANSLATE_ID)?->name;
        $t->assert($test_name, $seen_name, $name_de);

        // negative: the own translation of a user is not the standard of the others
        $test_name = 'the own translation of another user is not seen';
        $db_trl_lst = [$usr_id => [languages::TRANSLATE_ID => $own]];
        $trl_lst = new translation_list();
        $trl_lst->add_seen_by_user($db_trl_lst, $owner_id, $owner_id);
        $t->assert_true($test_name, $trl_lst->is_empty());

        // the file has a word whose only setting is a translation, which the export must not drop
        $t->subheader($ts . 'round trip');
        $file_json = json_decode(file_get_contents(test_files::IMPORT_TRANSLATIONS), true);
        $wrd_lst_json = $file_json[json_fields::WORDS];
        $target = json_encode(array_column($wrd_lst_json, json_fields::TRANSLATIONS, json_fields::NAME));
        $dto = $this->data_object_of_words($wrd_lst_json, $msg);

        $test_name = 'the translations of the file are the same after the import and the export of the word list';
        $exp_lst = $dto->word_list()->export_json($msg, [], false);
        $exp_txt = json_encode(array_column($exp_lst, json_fields::TRANSLATIONS, json_fields::NAME));
        $t->assert($test_name, $exp_txt, $target, $t::TIMEOUT_LIMIT_FILE, $msg->text());
        $msg->reset();

        // the compact word-list has only names, so a translated word there would lose the translation
        $test_name = '... and after the export of the data object, which writes a translated word in full';
        $exp_lst = $dto->export_json($msg)[json_fields::WORDS] ?? [];
        $exp_txt = json_encode(array_column($exp_lst, json_fields::TRANSLATIONS, json_fields::NAME));
        $t->assert($test_name, $exp_txt, $target, $t::TIMEOUT_LIMIT_FILE, $msg->text());
        $msg->reset();
    }

    /**
     * map the words of an import file to a data object without database, in the same way as the import does
     * @param array $wrd_lst_json the "words" of an import file
     * @param user_message $msg with the user who imports and to collect the problems
     * @return data_object with the words of the file
     */
    private function data_object_of_words(array $wrd_lst_json, user_message $msg): data_object
    {
        $dto = new data_object($msg->usr);
        foreach ($wrd_lst_json as $wrd_json) {
            $wrd = new word($msg->usr);
            if ($wrd->import_mapper($wrd_json, $msg, $dto)) {
                $dto->add_word($wrd, $msg);
            }
        }
        return $dto;
    }

    /**
     * the translations of a triple and of a link without name, which the export writes with the same code as for
     * a word, and the uniqueness check of a translated name also within the formulas and the verbs of the language
     * (docs/llm/dev-log/2026-12-09_language_L4a.md)
     * @param test_cleanup $t the test environment
     */
    private function run_translation_other_objects(test_cleanup $t): void
    {
        $ts = 'unit translation of other objects ';
        $t->subheader($ts . 'export');
        $msg = new user_message($t->usr1);
        $t_trp = new test_triples($t);
        $com_de = triple_names::MATH_CONST_COM . ' ' . languages::TRANSLATE;

        $test_name = 'a triple exports the translation of its description in memory';
        $trl_json = [languages::TRANSLATE => [json_fields::DESCRIPTION => $com_de]];
        $trp = $t_trp->triple();
        $trp->trl_lst = new translation_list();
        $trp->trl_lst->import_mapper($trl_json, $trp->translation_fields(), $trp->name(), $msg);
        $exp = $trp->export_json($msg, [], false);
        $t->assert($test_name, json_encode($exp[json_fields::TRANSLATIONS] ?? null), json_encode($trl_json));
        $msg->reset();

        // negative: the export of a triple without translation is unchanged
        $test_name = 'a triple without translation exports no translations';
        $exp = $t_trp->triple()->export_json($msg, [], false);
        $t->assert_key_not_exists($test_name, json_fields::TRANSLATIONS, $exp);
        $msg->reset();

        // the classes in which a translated name must be free
        $t->subheader($ts . 'unique name');
        $test_name = 'a translated word name is checked within the words, triples and formulas';
        $chk_classes = array_map(fn($chk) => $chk::class, new word($t->usr1)->translated_name_check_objects());
        $t->assert($test_name, $chk_classes, [word::class, triple::class, formula::class]);
        // negative: the objects of another class may have the same name in the language e.g. a source as a word
        $test_name = 'a translated source name is checked only within the sources';
        $chk_classes = array_map(fn($chk) => $chk::class, new source($t->usr1)->translated_name_check_objects());
        $t->assert($test_name, $chk_classes, [source::class]);

        // the word of a formula has the formula name, so the Italian "QALY (formula)" is free for "QALY (formula)"
        $test_name = 'the word of a formula is no other object with the name of the formula';
        $frm = new test_formulas($t)->formula();
        $frm_wrd = new word($t->usr1);
        $frm_wrd->set(word_names::MATH_ID, formula_names::SCALE_TO_SEC);
        $frm_wrd->set_type(phrase_types::FORMULA_LINK, $msg);
        $is_other = $frm->is_other_object_with_name($frm_wrd, formula_names::SCALE_TO_SEC);
        $t->assert_false($test_name, $is_other);
        $msg->reset();
        // negative: a normal word with the name is another object, so the name is not free
        $test_name = 'a normal word is another object with the name of a formula';
        $wrd_other = new test_words($t)->word();
        $is_other = $frm->is_other_object_with_name($wrd_other, $wrd_other->name());
        $t->assert_true($test_name, $is_other);
        // a word found by its default name that shows its own translation does not block the name for another object
        $test_name = 'the default name of a word with an own translation is free';
        $name_default = $wrd_other->name();
        $wrd_other->set_name($name_default . ' ' . languages::TRANSLATE);
        $is_other = $frm->is_other_object_with_name($wrd_other, $name_default);
        $t->assert_false($test_name, $is_other);

        // a verb has no user rows, so its name in the language is the text of the translation file
        global $sys;
        $mtr_de = $sys->typ_lst->vrb->translator(languages::TRANSLATE_ID);
        $wrd = new word($t->usr1);
        $test_name = 'the German name of a verb is not free for a word';
        $vrb_de = $this->translation_with_name($sys->verb(verbs::IS)->name_translated($mtr_de) ?? '');
        $t->assert($test_name, $wrd->verb_of_translated_name($vrb_de)?->get_code_id(), verbs::IS);
        // negative: a German name that no verb has in the translation file
        $test_name = 'a name that no verb has in German is free';
        $wrd_de = $this->translation_with_name(word_names::MATH . ' ' . languages::TRANSLATE);
        $t->assert_null($test_name, $wrd->verb_of_translated_name($wrd_de)?->get_code_id());
        // negative: the reverse name of a verb is no term
        $test_name = 'the German reverse name of a verb is free';
        $vrb_rev_de = $this->translation_with_name($sys->verb(verbs::PART)->name_translated($mtr_de, true) ?? '');
        $t->assert_null($test_name, $wrd->verb_of_translated_name($vrb_rev_de)?->get_code_id());
    }

    /**
     * @param string $name the name in the language
     * @return translation with only the name in German
     */
    private function translation_with_name(string $name): translation
    {
        $trl = new translation(languages::TRANSLATE_ID);
        $trl->name = $name;
        return $trl;
    }

}