<?php

/*

    test/unit/pinned_pages_tests.php - unit testing of the write of the static pages of the pinned views
    --------------------------------

    the pages themselves are compared with the files of the docroot by system_views_read_tests::run_pinned_views,
    because the url of a pinned view needs the ids of the database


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

include_once paths::MODEL_HELPER . 'startup_config.php';
include_once html_paths::HTML . 'html_base.php';
include_once html_paths::HTML . 'pinned_pages.php';
include_once html_paths::USER . 'user_message.php';

use Zukunft\ZukunftCom\main\php\cfg\helper\startup_config;
use Zukunft\ZukunftCom\main\php\shared\api;
use Zukunft\ZukunftCom\main\php\shared\const\files as files_shared;
use Zukunft\ZukunftCom\main\php\shared\const\triples;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\html\pinned_pages;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\create\test_values;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;

class pinned_pages_tests
{
    // the prefix of the temporary folder into which the write test writes its pages
    const string WRITE_FOLDER_PREFIX = 'zukunft_pinned_pages_';
    // the url name of the short url page that the write test writes and of the outdated one that it removes
    const string URL_NAME = 'system_test_pinned_page';
    const string URL_NAME_OUTDATED = 'system_test_pinned_page_outdated';
    // url names that would leave the docroot or replace another file of it
    const string URL_NAME_PATH = '../system_test_pinned_page';
    const string URL_NAME_EXTENSION = 'index.html';
    // the html code of the short url page of the write test
    const string PAGE = '<html>system test pinned page</html>';
    // the folder below the temporary folder that does not exist, so that no page can be written into it
    const string FOLDER_MISSING = 'system_test_folder_missing';
    // the phrase id of a triple, which is negative, as the database gives it for the phrase of a pinned view
    const int PHRASE_ID = -4108;

    function run(test_cleanup $t): void
    {
        // start the test section (ts)
        $ts = 'unit pinned pages ';
        $t->header($ts);

        $t->subheader($ts . 'outdated pages');
        $pin_pag = new pinned_pages();
        $docroot = sys_get_temp_dir() . DIRECTORY_SEPARATOR;
        // e.g. US English has no translation file, so its start page would be English and is removed
        $test_name = 'the start page of a language without translation file is outdated';
        $lan_lst = [languages::TRANSLATE => languages::TRANSLATE_LOCAL_NAME, languages::US_ENGLISH => languages::US_ENGLISH_LOCAL_NAME];
        $old_lst = $pin_pag->outdated_pages($docroot, $lan_lst);
        $t->assert_contains($test_name, $old_lst, $docroot . html_base::start_page_file_name(languages::US_ENGLISH));
        // negative: a language with a translation file keeps its start page
        $test_name = '... but not the start page of German, which has a translation file';
        $t->assert_contains_not($test_name, $old_lst, $docroot . html_base::start_page_file_name(languages::TRANSLATE));

        $t->subheader($ts . 'short url');
        // e.g. akw, the short url of the NPP vote for the German speakers, opens the page in German
        $test_name = 'the short url of a pinned view of one language opens the view in this language';
        $url = new html_base()->page_url([url_var::MASK => views::CALCULATOR_ID]);
        $lan_par = url_var::LANGUAGE . url_var::EQ . languages::TRANSLATE;
        $lan_url = $pin_pag->url_in_own_language($url, [words::LANGUAGES => languages::TRANSLATE]);
        $t->assert_text_contains($test_name, $lan_url, $lan_par);
        // negative: e.g. nnp, the short url for several languages, opens the view in the language of the session
        $test_name = '... but not the short url of a pinned view of several languages';
        $lan_txt = implode(pinned_pages::PIN_LANGUAGE_SEP, [languages::DEFAULT, languages::TRANSLATE]);
        $lan_url = $pin_pag->url_in_own_language($url, [words::LANGUAGES => $lan_txt]);
        $t->assert($test_name, $lan_url, $url);
        // e.g. de for akw, which the url above and the title check of bin/pod_check.php use
        $test_name = 'the own language of a pinned view of one language is this language';
        $own_lan = $pin_pag->own_language([words::LANGUAGES => languages::TRANSLATE]);
        $t->assert($test_name, $own_lan, languages::TRANSLATE);
        // negative: a pinned view of several languages opens in the language of the session
        $test_name = '... but a pinned view of several languages has none';
        $own_lan = $pin_pag->own_language([words::LANGUAGES => $lan_txt]);
        $t->assert($test_name, $own_lan, '');
        // negative: the default language is the language of a url without language
        $test_name = '... and neither a pinned view of only the default language';
        $own_lan = $pin_pag->own_language([words::LANGUAGES => languages::DEFAULT]);
        $t->assert($test_name, $own_lan, '');

        $t->subheader($ts . 'write');
        $msg = new user_message();
        $folder = $docroot . uniqid(self::WRITE_FOLDER_PREFIX) . DIRECTORY_SEPARATOR;
        mkdir($folder);
        $page_path = $folder . self::URL_NAME;
        $old_path = $folder . self::URL_NAME_OUTDATED;
        file_put_contents($old_path, self::PAGE);
        $test_name = 'a page is written into the docroot';
        $pin_pag->write([$page_path => self::PAGE], [$old_path], $msg);
        $written = (string)file_get_contents($page_path);
        $t->assert($test_name, $written, self::PAGE);
        $msg->reset();
        $test_name = '... and an outdated page is removed';
        $old_exists = file_exists($old_path);
        $t->assert_false($test_name, $old_exists);
        // negative: a page that cannot be written is reported with its file, so the admin can correct the rights
        $test_name = 'a page that cannot be written is reported';
        $missing_path = $folder . self::FOLDER_MISSING . DIRECTORY_SEPARATOR . self::URL_NAME;
        $pin_pag->write([$missing_path => self::PAGE], [], $msg);
        $t->assert_text_contains($test_name, $msg->text(), $missing_path);
        $msg->reset();
        // negative: root writes the pages, so a url name changed by an admin of the pod never leaves the docroot, never
        // replaces another page and never removes a file; without view name the pinned view is inactive
        $pin_inactive = [words::URL => ''];
        $pin_active = [words::URL => $url];
        $template_name = html_base::start_page_file_name(languages::DEFAULT);
        $template_path = $folder . $template_name;
        $kept_path = $folder . self::URL_NAME_OUTDATED;
        file_put_contents($template_path, self::PAGE);
        file_put_contents($kept_path, self::PAGE);
        $pin_names = [self::URL_NAME_PATH, self::URL_NAME_EXTENSION, ltrim(api::LOGIN_FORWARD, DIRECTORY_SEPARATOR)];
        foreach ($pin_names as $pin_name) {
            $test_name = 'the url name ' . $pin_name . ' of a pinned view is refused';
            $pin_lst = [$pin_name => $pin_active, self::URL_NAME_OUTDATED => $pin_inactive];
            new pinned_pages([triples::PINNED_VIEWS => $pin_lst])->update($folder, [], $msg);
            $t->assert_text_contains($test_name, $msg->text(), $pin_name);
            $test_name = '... and no page is written or removed';
            $files = array_values(array_diff(scandir($folder), ['.', '..']));
            $t->assert($test_name, $files, [$template_name, self::URL_NAME, self::URL_NAME_OUTDATED]);
            $msg->reset();
        }
        $test_name = '... but with a valid url name the pages are updated';
        $pin_lst = [self::URL_NAME => $pin_active, self::URL_NAME_OUTDATED => $pin_inactive];
        new pinned_pages([triples::PINNED_VIEWS => $pin_lst])->update($folder, [], $msg);
        $t->assert_msg($test_name, $msg);
        $test_name = '... the page is written';
        $written = (string)file_get_contents($page_path);
        $t->assert_not($test_name, $written, self::PAGE);
        $test_name = '... and the outdated page is removed';
        $is_kept = file_exists($kept_path);
        $t->assert_false($test_name, $is_kept);
        $msg->reset();
        unlink($template_path);
        unlink($page_path);
        rmdir($folder);

        $t->subheader($ts . 'config.yaml');
        // e.g. a config.yaml with a merge conflict would else replace every start page by one without pinned views
        $test_name = 'config.yaml has the pinned views of the start pages';
        $found = $pin_pag->has_pinned_views($msg);
        $t->assert_true($test_name, $found);
        $msg->reset();
        // negative: e.g. a pod whose configuration could not be loaded keeps its pages, so nothing is written
        $test_name = '... but a configuration without them is reported';
        new pinned_pages([])->update($docroot, $lan_lst, $msg);
        $msg_text = $msg->text();
        $t->assert_text_contains($test_name, $msg_text, msg_id::PINNED_VIEWS_NOT_FOUND->value);
        $msg->reset();

        $this->run_startup_config($t, $ts);
    }

    /**
     * the configuration of the start page as read from the database, created from the values without the database
     *
     * @param test_cleanup $t the test environment
     * @param string $ts the name of the test section
     * @return void
     */
    private function run_startup_config(test_cleanup $t, string $ts): void
    {
        $t->subheader($ts . 'configuration of the database');
        $cfg_sta = new startup_config();
        $msg = new user_message();
        $yaml = yaml_parse_file(files_shared::CONFIG_YAML);
        $startup_yaml = array_reduce(triples::CONFIG_STARTUP_PATH, fn(array $part, string $key) => $part[$key], $yaml);
        $val_lst = new test_values($t)->startup_values($startup_yaml);
        $yaml_pag = new pinned_pages();
        $db_pag = new pinned_pages($cfg_sta->startup_of($val_lst));

        $test_name = 'the values of the database give the pinned views of config.yaml in the same order';
        $yaml_names = array_keys($yaml_pag->pinned_views_all());
        $db_names = array_keys($db_pag->pinned_views_all());
        $t->assert($test_name, implode(',', $db_names), implode(',', $yaml_names));
        foreach ([languages::DEFAULT, languages::TRANSLATE] as $lan) {
            $test_name = '... and the same links and texts of the start page in ' . $lan;
            // an empty text of config.yaml is not imported
            $yaml_pins = array_map('array_filter', $yaml_pag->pinned_views($lan));
            $db_pins = array_map('array_filter', $db_pag->pinned_views($lan));
            $t->assert($test_name, $db_pins, $yaml_pins);
        }
        $test_name = '... and the same texts around them';
        $t->assert($test_name, $db_pag->start_texts(), $yaml_pag->start_texts());

        $test_name = 'a value of a pinned view is found by its phrases in any order';
        $pin_keys = [words::NAME, languages::TRANSLATE, self::URL_NAME, triples::PINNED_VIEWS];
        $pin_path = $cfg_sta->pin_path($pin_keys);
        $t->assert($test_name, $pin_path, [self::URL_NAME, languages::TRANSLATE, words::NAME]);
        // negative: a value that an admin has added with a phrase that no page shows
        $test_name = '... but not with an unknown field';
        $pin_path = $cfg_sta->pin_path([self::URL_NAME, triples::PINNED_VIEWS, self::URL_NAME_OUTDATED]);
        $t->assert($test_name, $pin_path, []);
        $test_name = '... and a text of the start page is no pinned view';
        $pin_path = $cfg_sta->pin_path([triples::WELCOME_TEXT]);
        $t->assert($test_name, $pin_path, []);

        $test_name = 'the url of a pinned view is created from the ids of the database without the api';
        $pin = [
            triples::VIEW_NAME => views::CALCULATOR_NAME,
            triples::PHRASE_NAME => triple_names::EXAMPLE_PV_INSTALLATION,
            json_fields::VIEW_ID => views::CALCULATOR_ID,
            json_fields::PHRASE_ID => self::PHRASE_ID,
        ];
        $url = $db_pag->pinned_url($pin, $msg);
        $target = new html_base()->page_url([url_var::MASK => views::CALCULATOR_ID, url_var::ID => self::PHRASE_ID]);
        $t->assert($test_name, $url, $target);
        $msg->reset();
    }

}
