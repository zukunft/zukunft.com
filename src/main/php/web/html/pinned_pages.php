<?php

/*

    web/html/pinned_pages.php - the static pages of the pinned views of the configuration in the docroot
    -------------------------

    $pin_pag is the suggested var name

    the static start page of each major language with a translation file e.g. index.html and index_de.html, which
    link the pinned views, and per pinned view its short url page e.g. /pv, which forwards to the view; written by
    bin/pinned_pages.php e.g. after a program update (script/server_admin.sh) and compared with the files of the
    repository by the test run (system_views_read_tests::run_pinned_views), because the url of a pinned view without
    url is created from the ids of its view name and phrase name, which differ by pod

    the configuration of the pod with these ids comes from the database (cfg/helper/startup_config.php), which this
    class never reads itself; a caller without a database takes config.yaml and gets the ids from the api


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

namespace Zukunft\ZukunftCom\main\php\web\html;

use Zukunft\ZukunftCom\main\php\web\const\paths as html_paths;

include_once html_paths::HTML . 'html_base.php';
include_once html_paths::PHRASE . 'phrase.php';
include_once html_paths::USER . 'user_message.php';
include_once html_paths::VIEW . 'view.php';
include_once html_paths::SHARED_CONST . 'files.php';
include_once html_paths::SHARED_CONST . 'triples.php';
include_once html_paths::SHARED_CONST . 'words.php';
include_once html_paths::SHARED_ENUM . 'languages.php';
include_once html_paths::SHARED_ENUM . 'messages.php';
include_once html_paths::SHARED_HELPER . 'Translator.php';
include_once html_paths::SHARED . 'api.php';
include_once html_paths::SHARED . 'json_fields.php';
include_once html_paths::SHARED . 'url_var.php';

use Zukunft\ZukunftCom\main\php\shared\api;
use Zukunft\ZukunftCom\main\php\shared\const\files;
use Zukunft\ZukunftCom\main\php\shared\const\triples;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\helper\Translator;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\view\view;

class pinned_pages
{

    // the fields of a pinned view of config.yaml that the start page or the view shows, so each language of the view
    // has them, e.g. the description that the start view shows above its table
    const array PINNED_VIEW_TEXTS = [words::NAME, words::TOOLTIP, words::DESCRIPTION];
    // the separator of the code ids of the languages of a pinned view e.g. "en, de"
    const string PIN_LANGUAGE_SEP = ',';
    // the message id of a text of the start page is its config.yaml key path below startup joined by this char,
    // which also replaces the spaces of a key e.g. startup_welcome_text
    const string STARTUP_MSG_ID_SEP = '_';
    // a url name is also a file name in the docroot, so it has no path, no file extension and no capital letter
    const string URL_NAME_FORMAT = '/^[a-z][a-z0-9_-]*$/D';
    // the file of a stage folder with the names of the outdated pages, which root removes (script/server_admin.sh)
    const string OUTDATED_LIST = '.outdated_pages';

    // the part "startup" of the configuration in the form of config.yaml, null to read it from config.yaml
    public ?array $startup;


    /*
     * construct
     */

    /**
     * @param array|null $startup the part "startup" of the configuration of the pod e.g. of startup_config::load,
     *                            null for a caller without a database e.g. the unit tests, which take config.yaml
     */
    function __construct(?array $startup = null)
    {
        $this->startup = $startup;
    }


    /*
     * update
     */

    /**
     * write the static start pages and the short url pages of the pinned views into the docroot and remove the
     * outdated ones, but only if every page could be built, so that no page links a view with the id 0
     *
     * @param string $docroot the folder of the static pages with the separator at the end e.g. ROOT_PATH
     * @param array $lan_lst the local names of the major languages by their code id e.g. ["ar" => "العربية"]
     * @param user_message $msg to report a view, a phrase or a file that is missing or cannot be written
     * @param string $stage '' to write into the docroot, else the folder of the web user with the separator at the end,
     *                      into which the pages and the list of the outdated pages are written for root to copy
     * @return void
     */
    function update(string $docroot, array $lan_lst, user_message $msg, string $stage = ''): void
    {
        // e.g. a configuration that cannot be loaded would else replace every start page by one without pinned views
        if ($this->has_pinned_views($msg)) {
            $this->check_url_names($msg);
            $pin_urls = $this->urls($msg);
            $pages = $this->pages($docroot, $pin_urls, $lan_lst, $msg);
            if ($msg->is_ok()) {
                $old_paths = $this->outdated_pages($docroot, $lan_lst);
                if ($stage == '') {
                    $this->write($pages, $old_paths, $msg);
                } else {
                    $this->write_stage($pages, $old_paths, $stage, $msg);
                }
            }
        }
    }

    /**
     * write the pages by their file name and the file names of the outdated pages into the stage folder, because the
     * docroot belongs to root, who copies them with checks (script/server_admin.sh)
     *
     * @param array $pages the html code of each page by its path in the docroot e.g. of pages()
     * @param array $old_paths the paths of the pages to remove from the docroot e.g. of outdated_pages()
     * @param string $stage the folder of the web user with the separator at the end
     * @param user_message $msg to report a file that cannot be written
     * @return void
     */
    private function write_stage(array $pages, array $old_paths, string $stage, user_message $msg): void
    {
        $staged = [];
        foreach ($pages as $path => $page) {
            $staged[$stage . basename($path)] = $page;
        }
        $old_names = array_map('basename', $old_paths);
        $staged[$stage . self::OUTDATED_LIST] = implode("\n", $old_names);
        $this->write($staged, [], $msg);
    }

    /**
     * the url name is the file name of a page that root writes or removes, but an admin of the pod can change it in the
     * database, so a name that leaves the docroot or that is another page e.g. of the login is reported and nothing is
     * written
     *
     * @param user_message $msg to report each url name that cannot be used
     * @return void
     */
    private function check_url_names(user_message $msg): void
    {
        $used = [...array_keys(api::FORWARD_VIEWS), api::RESET_FORWARD];
        foreach (array_keys($this->pinned_views_all()) as $url_name) {
            $is_file_name = preg_match(self::URL_NAME_FORMAT, (string)$url_name) === 1;
            if (!$is_file_name or in_array(DIRECTORY_SEPARATOR . $url_name, $used, true)) {
                $msg->add(msg_id::PINNED_URL_NAME_INVALID, [msg_id::VAR_NAME => $url_name]);
            }
        }
    }

    /**
     * the url of a pinned view is the same in every language, only its name and tooltip are translated,
     * except the url of a pinned view of one language, which opens the view in this language
     *
     * @param user_message $msg to report a view or a phrase that the api cannot find
     * @return array the url of each active pinned view by its url name e.g. ["pv" => ["url" => "/http/view.php?m=…"]]
     */
    function urls(user_message $msg): array
    {
        $result = [];
        foreach ($this->pinned_views_active() as $url_name => $pin) {
            $url = $this->pinned_url($pin, $msg);
            $result[$url_name] = [words::URL => $this->url_in_own_language($url, $pin)];
        }
        return $result;
    }

    /**
     * @param string $url the url of the pinned view e.g. of pinned_url()
     * @param array $pin the pinned view of config.yaml with its languages
     * @return string the url with the language of the pinned view if it lists only one language that is not the
     *                default e.g. "/http/view.php?m=16&id=-4108&q=de" for akw, because its short url belongs to the
     *                speakers of this language, and else unchanged, so the view opens in the language of the session
     */
    function url_in_own_language(string $url, array $pin): string
    {
        $result = $url;
        $lan = $this->own_language($pin);
        if ($lan != '') {
            $result = html_base::url_set_par($url, url_var::LANGUAGE, $lan);
        }
        return $result;
    }

    /**
     * @param array $pin the pinned view of config.yaml with its languages
     * @return string the code id of the only language of the pinned view if it is not the default e.g. "de" for akw,
     *                in which its short url opens the view, else ''
     */
    function own_language(array $pin): string
    {
        $result = '';
        $lan_lst = $this->pin_languages($pin);
        if (count($lan_lst) == 1 and $lan_lst[0] != languages::DEFAULT) {
            $result = $lan_lst[0];
        }
        return $result;
    }

    /**
     * @param array $pin the url or the view name and the phrase name of a pinned view, with the ids of the view and the
     *                   phrase if the configuration is from the database (see startup_config)
     * @param user_message $msg to report a view or a phrase that the api cannot find
     * @return string the url of the pinned view or the url of its view name with its phrase if the url is empty
     */
    function pinned_url(array $pin, user_message $msg): string
    {
        $url = (string)($pin[words::URL] ?? '');
        if ($url == '') {
            $msk_name = (string)($pin[triples::VIEW_NAME] ?? '');
            $url_array = [url_var::MASK => $pin[json_fields::VIEW_ID] ?? $this->view_id($msk_name, $msg)];
            $phr_name = (string)($pin[triples::PHRASE_NAME] ?? '');
            if ($phr_name != '') {
                // the phrase id of a triple is negative, so the view shows the triple
                $url_array[url_var::ID] = $pin[json_fields::PHRASE_ID] ?? $this->phrase_id($phr_name, $msg);
            }
            $url = new html_base()->page_url($url_array);
        } elseif (!(
            (str_starts_with($url, '/') and !str_starts_with($url, '//'))
            or preg_match('/^https?:\/\//i', $url) === 1
        )) {
            log_warning('pinned view url has an unsupported scheme: ' . $url);
            $url = '';
        }
        return $url;
    }

    /**
     * @param string $name the name of the view of a pinned view of config.yaml
     * @param user_message $msg to report a view that the api cannot find
     * @return int the id of the view in the database of the api
     */
    private function view_id(string $name, user_message $msg): int
    {
        $msk = new view();
        if (!$msk->load_by_name($name, $msg)) {
            $msg->add(msg_id::VIEW_NAME_NOT_FOUND, [msg_id::VAR_NAME => $name]);
        }
        return $msk->id();
    }

    /**
     * @param string $name the name of the phrase of a pinned view of config.yaml
     * @param user_message $msg to report a phrase that the api cannot find
     * @return int the id of the phrase in the database of the api
     */
    private function phrase_id(string $name, user_message $msg): int
    {
        $phr = new phrase();
        if (!$phr->load_by_name($name, $msg)) {
            $msg->add(msg_id::PHRASE_NAME_NOT_FOUND, [msg_id::VAR_NAME => $name]);
        }
        return $phr->id();
    }

    /**
     * @param string $docroot the folder of the static pages with the separator at the end e.g. ROOT_PATH
     * @param array $pin_urls the url of each active pinned view by its url name e.g. of urls()
     * @param array $lan_lst the local names of the major languages by their code id e.g. ["ar" => "العربية"]
     * @param user_message $msg to report a missing template or a configured font or colour that css could misread
     * @return array the html code of each static page by its path e.g. the short url page of each pinned view, which
     *               opens the view without the start page and is therefore the same for every language, and the start
     *               page of each major language with a translation file written from the template index.html
     */
    function pages(string $docroot, array $pin_urls, array $lan_lst, user_message $msg): array
    {
        $html = new html_base();
        $result = [];
        foreach ($pin_urls as $url_name => $pin) {
            $result[$docroot . $url_name] = $html->forward_url_page($pin[words::URL]);
        }
        // the English page is written into its template, which therefore keeps the markers of every block
        $template = $this->template($docroot . html_base::start_page_file_name(languages::DEFAULT), $msg);
        if ($template != '') {
            foreach ($this->start_page_languages($lan_lst) as $lan) {
                $pin_lst = $this->pinned_views_linked($pin_urls, $lan);
                $texts = $this->start_texts($lan);
                $page = $html->start_page($template, $pin_lst, $texts, $lan_lst, $lan, $msg);
                $result[$docroot . html_base::start_page_file_name($lan)] = $page;
            }
        }
        return $result;
    }

    /**
     * @param string $docroot the folder of the static pages with the separator at the end e.g. ROOT_PATH
     * @param array $lan_lst the local names of the major languages by their code id e.g. ["ar" => "العربية"]
     * @return array the paths of the pages to remove: the short url page of each inactive pinned view, which has no
     *               target, and the start page of each major language without translation file, because its texts
     *               would be English, so its footer link opens the main script in the language
     */
    function outdated_pages(string $docroot, array $lan_lst): array
    {
        $result = [];
        foreach (array_keys($this->pinned_views_inactive()) as $url_name) {
            $result[] = $docroot . $url_name;
        }
        $lan_codes = array_keys($lan_lst);
        foreach (array_diff($lan_codes, $this->start_page_languages($lan_lst)) as $lan) {
            $result[] = $docroot . html_base::start_page_file_name($lan);
        }
        return $result;
    }

    /**
     * write the pages and remove the outdated ones; a page that cannot be written is reported with its path, so that
     * the admin can correct the rights of the docroot
     *
     * @param array $pages the html code of each page by its path e.g. of pages()
     * @param array $old_paths the paths of the pages to remove e.g. of outdated_pages()
     * @param user_message $msg to report a page that cannot be written or removed
     * @return void
     */
    function write(array $pages, array $old_paths, user_message $msg): void
    {
        foreach ($pages as $path => $page) {
            $written = false;
            if ($this->can_write($path)) {
                $written = file_put_contents($path, $page) !== false;
            }
            if (!$written) {
                $msg->add(msg_id::FILE_WRITE_FAILED, [msg_id::VAR_FILE_NAME => $path]);
            }
        }
        foreach ($old_paths as $path) {
            if (file_exists($path)) {
                // a file is removed by the right to write its folder
                $removed = false;
                if (is_writable(dirname($path))) {
                    $removed = unlink($path);
                }
                if (!$removed) {
                    $msg->add(msg_id::FILE_REMOVE_FAILED, [msg_id::VAR_FILE_NAME => $path]);
                }
            }
        }
    }


    /*
     * configuration
     */

    /**
     * @param user_message $msg to report a configuration without pinned views e.g. one that could not be loaded
     * @return bool true if the configuration has pinned views, so that the start pages can link them
     */
    function has_pinned_views(user_message $msg): bool
    {
        $result = $this->pinned_views_all() != [];
        if (!$result) {
            $msg->add_id(msg_id::PINNED_VIEWS_NOT_FOUND);
        }
        return $result;
    }

    /**
     * @param string $lan the code id of the language of the start page e.g. "de"
     * @return array the active pinned views of config.yaml that list the language, by url name, each with the url or the
     *               view name and the phrase name and with the name and the tooltip in the language (see html_base::start_page)
     */
    function pinned_views(string $lan = languages::DEFAULT): array
    {
        return $this->pinned_views_in($this->pinned_views_active(), $lan);
    }

    /**
     * @param array $pin_urls the url of each active pinned view by its url name e.g. of urls()
     * @param string $lan the code id of the language of the start page e.g. "de"
     * @return array the pinned views that the start page in the language links, each with its url
     */
    function pinned_views_linked(array $pin_urls, string $lan): array
    {
        $pin_lst = $this->pinned_views($lan);
        // only the pinned views that list the language, which have their url in $pin_urls
        return array_replace_recursive($pin_lst, array_intersect_key($pin_urls, $pin_lst));
    }

    /**
     * @param array $pin_lst the pinned views by url name e.g. of pinned_views_active()
     * @param string $lan the code id of the language of the start page e.g. "de"
     * @return array the pinned views that list the language, each with its name, its tooltip and its description in
     *               the language
     */
    function pinned_views_in(array $pin_lst, string $lan): array
    {
        $result = [];
        foreach ($pin_lst as $url_name => $pin) {
            if (in_array($lan, $this->pin_languages($pin), true)) {
                foreach (self::PINNED_VIEW_TEXTS as $field) {
                    $pin[$field] = $this->pin_text($pin, $field, $lan);
                }
                $result[$url_name] = $pin;
            }
        }
        return $result;
    }

    /**
     * @return array the pinned views of config.yaml by url name that have a url or a view name, in any language
     */
    function pinned_views_active(): array
    {
        return array_filter($this->pinned_views_all(), fn(array $pin) => $this->pin_is_active($pin));
    }

    /**
     * @return array the pinned views of config.yaml by url name that have no url and no view name
     */
    function pinned_views_inactive(): array
    {
        return array_diff_key($this->pinned_views_all(), $this->pinned_views_active());
    }

    /**
     * @param array $pin a pinned view of config.yaml
     * @return array the code ids of the languages whose start page links the pinned view e.g. ["en", "de"]
     */
    function pin_languages(array $pin): array
    {
        $lan_txt = (string)($pin[words::LANGUAGES] ?? '');
        $lan_lst = array_map('trim', explode(self::PIN_LANGUAGE_SEP, $lan_txt));
        return array_values(array_filter($lan_lst, fn(string $lan) => $lan != ''));
    }

    /**
     * @param array $pin a pinned view of config.yaml
     * @param string $field the text e.g. words::NAME
     * @param string $lan the code id of the language e.g. "de"
     * @return string the text of the pinned view itself in the default language and else of the block of the language,
     *                '' if it has none
     */
    function pin_text(array $pin, string $field, string $lan): string
    {
        $texts = $pin;
        if ($lan != languages::DEFAULT) {
            $texts = $pin[$lan] ?? [];
        }
        return (string)($texts[$field] ?? '');
    }

    /**
     * @param array $pin a pinned view of config.yaml
     * @return bool true if the pinned view has a url or a view name, so it has a target to open
     */
    function pin_is_active(array $pin): bool
    {
        return ($pin[words::URL] ?? '') != '' or ($pin[triples::VIEW_NAME] ?? '') != '';
    }

    /**
     * @return array the active and the inactive pinned views of the configuration by url name, [] if it has none
     */
    function pinned_views_all(): array
    {
        $pin_lst = $this->startup_config()[triples::PINNED_VIEWS] ?? [];
        unset($pin_lst[words::TOOLTIP_COMMENT]);
        return $pin_lst;
    }

    /**
     * @param string $lan the code id of the language of the texts e.g. "de"
     * @return array the texts of the start page of config.yaml by their key of triples::START_TEXTS e.g. the welcome
     *               text below the logo, '' for a text that config.yaml does not have; in another language than the
     *               default the text of its message id
     */
    function start_texts(string $lan = languages::DEFAULT): array
    {
        $startup = $this->startup_config();
        $mtr = new Translator($lan);
        $result = [];
        foreach (triples::START_TEXTS as $key) {
            $text = (string)($startup[$key][words::SYS_CONF_VALUE] ?? '');
            $result[$key] = $this->startup_text($text, [$key], $mtr, $lan);
        }
        return $result;
    }

    /**
     * @param array $keys the config.yaml keys of a text of the start page below startup e.g. ["welcome text"]
     * @return string the message id of the text e.g. "startup_welcome_text"
     */
    function startup_msg_id(array $keys): string
    {
        $path = implode(self::STARTUP_MSG_ID_SEP, [words::STARTUP, ...$keys]);
        return str_replace(' ', self::STARTUP_MSG_ID_SEP, $path);
    }


    /*
     * internal
     */

    /**
     * @param string $file the path of the template of the start pages e.g. index.html of the docroot
     * @param user_message $msg to report a template that cannot be read, without which no start page is written
     * @return string the html code of the template with the markers of the blocks, '' if it cannot be read
     */
    private function template(string $file, user_message $msg): string
    {
        $result = '';
        if (is_readable($file)) {
            $result = (string)file_get_contents($file);
        }
        if ($result == '') {
            $msg->add(msg_id::FILE_READ_FAILED, [msg_id::VAR_FILE_NAME => $file]);
        }
        return $result;
    }

    /**
     * @param array $lan_lst the local names of the major languages by their code id e.g. ["ar" => "العربية"]
     * @return array the code ids of the languages with a translation file, which therefore have a start page
     */
    private function start_page_languages(array $lan_lst): array
    {
        $lan_codes = array_keys($lan_lst);
        $with_file = array_filter($lan_codes, fn(string $lan) => Translator::has_language_file($lan));
        return array_values($with_file);
    }

    /**
     * @param string $path the path of a page in the docroot
     * @return bool true if the page exists and may be written or if it is new and its folder may be written
     */
    private function can_write(string $path): bool
    {
        $result = is_writable(dirname($path));
        if (file_exists($path)) {
            $result = is_writable($path);
        }
        return $result;
    }

    /**
     * @param string $text the English text of config.yaml e.g. the welcome text
     * @param array $keys the config.yaml keys of the text below startup e.g. ["welcome text"]
     * @param Translator $mtr the translator of the language, created once for all texts of a page
     * @param string $lan the code id of the language of the text e.g. "de"
     * @return string the text of config.yaml in the default language and '' for an empty one, else the text of its
     *                message id in the language, which is never silently English: the translator shows that the
     *                message id or its translation is missing and logs a warning
     */
    private function startup_text(string $text, array $keys, Translator $mtr, string $lan): string
    {
        $result = $text;
        if ($lan != languages::DEFAULT and $text != '') {
            $msg_id = $mtr->get($this->startup_msg_id($keys));
            $result = $mtr->txt($msg_id, $lan);
        }
        return $result;
    }

    /**
     * @return array the part of the start page with e.g. the pinned views and the welcome text, of config.yaml if no
     *               other configuration is set, [] if the configuration has no such part (see has_pinned_views)
     */
    private function startup_config(): array
    {
        $result = $this->startup;
        if ($result === null) {
            $result = [];
            $yaml = yaml_parse_file(files::CONFIG_YAML);
            if (is_array($yaml)) {
                $system = $yaml[words::THIS_SYSTEM][triples::SYSTEM_CONFIG][words::SYSTEM] ?? [];
                $result = $system[words::VIEW][words::STARTUP] ?? [];
            }
        }
        return $result;
    }

}
