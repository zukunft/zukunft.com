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

use Zukunft\ZukunftCom\main\php\web\const\paths as html_paths;

include_once html_paths::HTML . 'html_base.php';
include_once html_paths::HTML . 'pinned_pages.php';
include_once html_paths::USER . 'user_message.php';

use Zukunft\ZukunftCom\main\php\shared\const\files as files_shared;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\html\pinned_pages;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\test\php\const\files as test_files;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;

class pinned_pages_tests
{
    // the prefix of the temporary folder into which the write test writes its pages
    const string WRITE_FOLDER_PREFIX = 'zukunft_pinned_pages_';
    // the url name of the short url page that the write test writes and of the outdated one that it removes
    const string URL_NAME = 'system_test_pinned_page';
    const string URL_NAME_OUTDATED = 'system_test_pinned_page_outdated';
    // the html code of the short url page of the write test
    const string PAGE = '<html>system test pinned page</html>';
    // the folder below the temporary folder that does not exist, so that no page can be written into it
    const string FOLDER_MISSING = 'system_test_folder_missing';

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
        unlink($page_path);
        rmdir($folder);

        $t->subheader($ts . 'config.yaml');
        // e.g. a config.yaml with a merge conflict would else replace every start page by one without pinned views
        $test_name = 'config.yaml has the pinned views of the start pages';
        $found = $pin_pag->has_pinned_views(files_shared::CONFIG_YAML, $msg);
        $t->assert_true($test_name, $found);
        $msg->reset();
        // negative: a yaml file without pinned views e.g. the tasks of the ansible role is reported with its name
        $test_name = '... but a yaml file without them is reported';
        $pin_pag->has_pinned_views(test_files::ANSIBLE_MAIN_TASKS, $msg);
        $msg_text = $msg->text();
        $t->assert_text_contains($test_name, $msg_text, test_files::ANSIBLE_MAIN_TASKS);
        $msg->reset();
    }

}
