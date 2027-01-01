<?php

/*

    test/php/utils/pod_check.php - check the pages of a pod by http GET without a form
    ----------------------------

    $pod_chk is the suggested var name

    calls the pages of a pod and names each wrong page (see bin/pod_check.php): each view of views::TEST_VIEW_IDS by its
    code id and by its id, so that a moved id is found, the start page of each language and the short urls, which
    forward e.g. to the calculator of a pinned view; each page must answer with http 200, show no internal error and
    have the title of its view, which the part of a slow page that is sent before the page does not have, so a page
    that stops after "Collecting data" is found (see html_base::loading_start)

    only GET and never a form or a view whose get starts an action (views::GET_ACTION_CODE_IDS), so that the check is safe
    on a production pod; the check of one answer and the list of the pages are pure functions, which are unit tested
    without a pod (unit/pod_check_tests.php); only get asks the pod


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

namespace Zukunft\ZukunftCom\test\php\utils;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;
use Zukunft\ZukunftCom\main\php\web\const\paths as html_paths;
use Zukunft\ZukunftCom\test\php\const\paths as test_paths;

include_once paths::MODEL_IMPORT . 'import_wikidata.php';
include_once paths::MODEL_VIEW . 'view.php';
include_once paths::SHARED_CONST . 'def.php';
include_once paths::SHARED_CONST . 'files.php';
include_once paths::SHARED_CONST . 'triples.php';
include_once paths::SHARED_CONST . 'views.php';
include_once paths::SHARED_CONST . 'words.php';
include_once paths::SHARED_TYPES . 'view_types.php';
include_once paths::MODEL_CONST . 'files.php';
include_once paths::SHARED_CONST_FIELDS . 'fields.php';
include_once paths::SHARED_CONST_FIELDS . 'view_fields.php';
include_once paths::SHARED_ENUM . 'languages.php';
include_once paths::SHARED_ENUM . 'messages.php';
include_once paths::SHARED_HELPER . 'Translator.php';
include_once paths::SHARED . 'api.php';
include_once paths::SHARED . 'library.php';
include_once paths::SHARED . 'url_var.php';
include_once html_paths::HTML . 'html_base.php';
include_once html_paths::HTML . 'pinned_pages.php';
// the file name of the list.csv for library::class_csv_file_path, which bin/pod_check.php does not load otherwise
include_once test_paths::CONST . 'files.php';

use Zukunft\ZukunftCom\main\php\cfg\const\files;
use Zukunft\ZukunftCom\main\php\cfg\import\import_wikidata;
use Zukunft\ZukunftCom\main\php\cfg\view\view;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\html\pinned_pages;
use Zukunft\ZukunftCom\main\php\shared\api;
use Zukunft\ZukunftCom\main\php\shared\const\def;
use Zukunft\ZukunftCom\main\php\shared\const\files as files_shared;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\view_fields;
use Zukunft\ZukunftCom\main\php\shared\const\triples;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\helper\Translator;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\types\view_types;
use Zukunft\ZukunftCom\main\php\shared\url_var;

class pod_check
{

    // the mode of the web application firewall that refuses an attack (zukunft_waf of the ansible role), the harmless
    // request that looks like one, with an ip of the documentation as the client, because the firewall skips the calls
    // of the own pod, and the status of a refused request
    const string WAF_BLOCK = 'block';
    const string WAF_ATTACK = '/?waf_check=%3Cscript%3Ealert(1)%3C/script%3E';
    const array WAF_HEADERS = ['X-Forwarded-For: 192.0.2.1'];
    const int HTTP_FORBIDDEN = 403;
    const string ISSUE_WAF = 'is not refused by the web application firewall, the http status is %d instead of '
        . self::HTTP_FORBIDDEN;
    // the status of a page that the pod has created and of a request that has got no answer
    const int HTTP_OK = 200;
    const int NO_ANSWER = 0;
    // the answer header with the type of a page and the type of an html page, which may have a charset after it
    const string CONTENT_TYPE_HEADER = 'Content-Type:';
    const string HTML_TYPE = 'text/html';
    // longer than the first call of a page on zukunft.com (32 s), so that only a page that never ends is named
    const int PAGE_TIMEOUT = 60;
    // the separator of the path of a page below the url of the pod e.g. /index_de.html
    const string URL_SEP = '/';
    // the code link csv of the view types (def::BASE_CODE_LINK_FILES) with the id of the type of the views for a phrase
    const string VIEW_TYPE_CSV = 'view_types';
    // the texts of an internal error on a page outside ENV=prod: of internal_error_line and of log_fatal
    // (text_log_functions.php)
    const string ERROR_INTERNAL = 'ERROR internal ';
    const string ERROR_FATAL = 'FATAL ERROR! ';
    const array ERROR_TEXTS = [self::ERROR_INTERNAL, self::ERROR_FATAL];
    // the title of a page and the target of a static forward page (html_base::FORWARD_PAGE and FORWARD_URL_PAGE)
    const string TITLE_PATTERN = '#<' . html_base::TITLE . '>(.*?)</' . html_base::TITLE . '>#s';
    const string FORWARD_PATTERN = '#http-equiv="refresh" content="0; url=([^"]*)"#';
    // the languages of the static start pages, of which pinned_pages writes those with a translation file
    const array START_PAGE_LANGUAGES = [languages::DEFAULT, ...languages::DATA_LANGUAGES];
    // what is named for a wrong page behind its url
    const string ISSUE_SEP = '; ';
    const string ISSUE_NO_ANSWER = 'gets no http answer within ' . self::PAGE_TIMEOUT . ' s';
    const string ISSUE_HTTP = 'answers with the http status %d instead of ' . self::HTTP_OK;
    const string ISSUE_ERROR = 'shows the internal error: ';
    const string ISSUE_LOADING = 'stops after the loading text, so the page never follows';
    const string ISSUE_NO_TITLE = 'has no title';
    const string ISSUE_TITLE = 'has the title "%s", which does not name "%s"';
    const string ISSUE_NO_FORWARD = 'is no forward page';
    // a short url is a file without extension, which a browser shows as text if the pod sends it without the html type,
    // because the pod sends "X-Content-Type-Options: nosniff" (the apache config of the ansible role and of install.sh)
    const string ISSUE_NO_TYPE = 'is sent without a content type, so a browser shows its html as text';
    const string ISSUE_TYPE = 'is sent as %s instead of ' . self::HTML_TYPE . ', so a browser shows its html as text';
    const string ISSUE_FORWARD = 'forwards to %s, which %s';
    const string ISSUE_NO_NAME = 'has no row in %s, so the title of its pages is not checked';
    // the first line of the check and the line of the checked pages
    const string START = 'check the pages of ';
    const string PAGES_CHECKED = ' pages checked of ';
    // the start of the line of a wrong page, which script/install.sh and the ansible role show, like job_check::ERROR
    const string ERROR = 'ERROR ';
    // the last line of the check, which script/install.sh and the ansible role count, the same text as
    // test_base::SUMMARY_TEST_ERRORS, which is not loaded by bin/pod_check.php
    const string SUMMARY_ERRORS = ' test errors';
    // the line that shows which page is called, if the check has written no line for the response time target
    const string PROGRESS = 'progress checking %s, %.1f sec';

    // the seconds without a line after which a progress line is written: the response time target of config.yaml
    private float $progress_sec = def::FALLBACK_RESPONSE_TIME_TARGET;
    // the time of the last line of the check
    private float $last_line = 0;


    /*
     * run
     */

    /**
     * call each page of the pod and name each wrong page with what is wrong, as soon as it is found, because the
     * first call of a page that is not cached can take long
     *
     * @param string $pod_url the url of the pod e.g. http://localhost/ or https://www.zukunft.com/
     * @param string $waf the mode of the web application firewall, only with self::WAF_BLOCK it is checked
     * @return int the number of the errors: each wrong page and each test view without name in the list.csv
     */
    function run(string $pod_url, string $waf = ''): int
    {
        $this->progress_sec = $this->response_time_target();
        $this->line(self::START . $pod_url);
        $lib = new library();
        $csv_path = $lib->class_csv_file_path(view::class);
        $view_csv = $this->csv_lines($csv_path);
        $view_names = $this->view_names($view_csv);
        $type_csv = $this->csv_lines(files::CODE_LINK_PATH . self::VIEW_TYPE_CSV . files::CSV);
        $errors = 0;
        foreach ($this->views_without_name($view_names) as $code_id) {
            $errors += $this->report($code_id, sprintf(self::ISSUE_NO_NAME, $csv_path));
        }
        $pages = $this->pages($view_names, $this->phrase_views($view_csv, $type_csv));
        foreach ($pages as $path => $title) {
            $url = $this->url($pod_url, $path);
            $errors += $this->report($url, $this->page_check($url, $title));
        }
        $fwd_lst = $this->forward_pages($view_names);
        foreach ($fwd_lst as $path => $title) {
            $url = $this->url($pod_url, $path);
            $errors += $this->report($url, $this->forward_check($pod_url, $url, $title));
        }
        if ($waf == self::WAF_BLOCK) {
            $url = $this->url($pod_url, self::WAF_ATTACK);
            $errors += $this->report($url, $this->waf_issue($this->get($url, self::WAF_HEADERS)[0]));
        }
        $checked = count($pages) + count($fwd_lst);
        $this->line($checked . self::PAGES_CHECKED . $pod_url);
        return $errors;
    }

    /**
     * @return float the seconds without a line after which a progress line is written: the response time target of
     *               the frontend in config.yaml, read from the file, because the check runs without the database
     */
    private function response_time_target(): float
    {
        $yaml = yaml_parse_file(files_shared::CONFIG_YAML);
        $usr_cfg = $yaml[words::THIS_SYSTEM][triples::SYSTEM_CONFIG][words::USER][words::DEFAULT] ?? [];
        $response = $usr_cfg[words::FRONTEND][words::BEHAVIOUR][triples::RESPONSE_TIME] ?? [];
        return (float)($response[words::TARGET][words::SYS_CONF_VALUE] ?? def::FALLBACK_RESPONSE_TIME_TARGET);
    }

    /**
     * @param string $text a line of the check e.g. a wrong page with what is wrong
     * @return void
     */
    private function line(string $text): void
    {
        echo $text . "\n";
        $this->last_line = microtime(true);
    }

    /**
     * write a progress line if the check has written no line for the response time target e.g. while a page that is
     * not cached is created by the pod
     *
     * @param string $url the url of the page that is called
     * @param float $start the time when the call of the page has started
     * @return void
     */
    private function progress(string $url, float $start): void
    {
        $text = $this->progress_line($url, $start, microtime(true), $this->last_line);
        if ($text != '') {
            $this->line($text);
        }
    }

    /**
     * @param string $url the url of the page that is called
     * @param float $start the time when the call of the page has started
     * @param float $now the time of the check
     * @param float $last_line the time of the last line of the check
     * @return string the progress line with the seconds of the page if no line has been written for the response
     *                time target, else ''
     */
    function progress_line(string $url, float $start, float $now, float $last_line): string
    {
        $result = '';
        if ($now - $last_line >= $this->progress_sec) {
            $result = sprintf(self::PROGRESS, $url, $now - $start);
        }
        return $result;
    }

    /**
     * @param string $name the url of the page or the code id of a view
     * @param string $issue what is wrong, '' if it is fine
     * @return int 1 if something is wrong, which is shown at once, else 0
     */
    function report(string $name, string $issue): int
    {
        $result = 0;
        if ($issue != '') {
            $this->line(self::ERROR . $name . ': ' . $issue);
            $result = 1;
        }
        return $result;
    }


    /*
     * check
     */

    /**
     * @param int $status the http status of the answer to a request that looks like an attack
     * @return string what is wrong, '' if the web application firewall has refused the request
     */
    function waf_issue(int $status): string
    {
        $result = '';
        if ($status == self::NO_ANSWER) {
            $result = self::ISSUE_NO_ANSWER;
        } elseif ($status != self::HTTP_FORBIDDEN) {
            $result = sprintf(self::ISSUE_WAF, $status);
        }
        return $result;
    }

    /**
     * the check of one answer of the pod
     *
     * @param int $status the http status of the answer, self::NO_ANSWER if the pod has not answered
     * @param string $html the html code of the answer
     * @param string $title the name that the title must have as one part e.g. the view name, '' for any title
     * @return string what is wrong with the page, '' if it is fine
     */
    function page_issue(int $status, string $html, string $title): string
    {
        $result = $this->status_issue($status);
        // without an answer there is no page to check
        if ($status != self::NO_ANSWER) {
            $issues = [$result, $this->error_issue($html), $this->title_issue($html, $title)];
            $result = implode(self::ISSUE_SEP, array_filter($issues));
        }
        return $result;
    }

    /**
     * @param string $content_type the content type of the answer of a short url e.g. "text/html; charset=UTF-8", ''
     *                             if the answer has none
     * @return string what is wrong with the type, '' if a browser shows the answer as html
     */
    function type_issue(string $content_type): string
    {
        $result = '';
        if ($content_type == '') {
            $result = self::ISSUE_NO_TYPE;
        } elseif (stripos($content_type, self::HTML_TYPE) !== 0) {
            $result = sprintf(self::ISSUE_TYPE, $content_type);
        }
        return $result;
    }

    /**
     * @param array|null $headers the http answer header lines of a request including those of a redirect, null
     *                            without answer
     * @return string the content type of the last answer e.g. "text/html; charset=UTF-8", which is the one of the page
     *                after a redirect, '' if the last answer has none or without answer
     */
    function content_type(?array $headers): string
    {
        $result = '';
        foreach ($headers ?? [] as $header) {
            // each answer e.g. of a redirect starts with its status, so that only the type of the last one counts
            if (preg_match(import_wikidata::HTTP_STATUS_PATTERN, $header) === 1) {
                $result = '';
            } elseif (stripos($header, self::CONTENT_TYPE_HEADER) === 0) {
                $result = trim(substr($header, strlen(self::CONTENT_TYPE_HEADER)));
            }
        }
        return $result;
    }

    /**
     * @param string $html the html code of the answer of a short url
     * @return string the url that the static forward page opens e.g. /http/view.php?m=11, '' if it is no forward page
     */
    function forward_url(string $html): string
    {
        $result = '';
        if (preg_match(self::FORWARD_PATTERN, $html, $matches) === 1) {
            $result = html_entity_decode($matches[1]);
        }
        return $result;
    }

    /**
     * @param array|null $headers the http answer header lines of a request including those of a redirect, null
     *                            without answer
     * @return int the http status of the last answer, which is the one of the page after a redirect e.g. to https,
     *             self::NO_ANSWER without answer
     */
    function status(?array $headers): int
    {
        $result = self::NO_ANSWER;
        if ($headers != null) {
            foreach ($headers as $header) {
                if (preg_match(import_wikidata::HTTP_STATUS_PATTERN, $header, $matches) === 1) {
                    $result = (int)$matches[1];
                }
            }
        }
        return $result;
    }

    /**
     * @param string $pod_url the url of the pod with or without the separator at the end e.g. http://localhost/
     * @param string $path the path of a page below the pod e.g. /index_de.html, or a complete url, which is kept
     * @return string the url of the page
     */
    function url(string $pod_url, string $path): string
    {
        $result = $path;
        // e.g. a pinned view of config.yaml may name a page of another server
        if (parse_url($path, PHP_URL_SCHEME) == null) {
            $result = rtrim($pod_url, self::URL_SEP) . self::URL_SEP . ltrim($path, self::URL_SEP);
        }
        return $result;
    }


    /*
     * pages
     */

    /**
     * @param array $csv the lines of the list.csv of the views starting with the header line
     * @return array the name of each view by its code id e.g. ["login" => "Login"], [] if the csv has no code id
     */
    function view_names(array $csv): array
    {
        $lib = new library();
        $result = [];
        $header = [];
        if ($csv != []) {
            $header = $lib->csv_line_to_array($csv[0]);
        }
        $name_col = array_search(view_fields::FLD_NAME, $header);
        $code_col = array_search(fields::FLD_CODE_ID, $header);
        // a csv without the name or the code id names no view, so views_without_name names each view
        if ($name_col !== false and $code_col !== false) {
            foreach (array_slice($csv, 1) as $line) {
                // a line shorter than the header has empty fields at its end
                $fields = array_pad($lib->csv_line_to_array($line), count($header), '');
                if ($fields[$code_col] != '') {
                    $result[$fields[$code_col]] = $fields[$name_col];
                }
            }
        }
        return $result;
    }

    /**
     * @param array $view_names the name of each view by its code id e.g. of view_names()
     * @return array the code ids of the test views without name, whose title therefore cannot be checked
     */
    function views_without_name(array $view_names): array
    {
        return array_values(array_diff(views::TEST_VIEW_IDS, array_keys($view_names)));
    }

    /**
     * @param array $view_csv the lines of the list.csv of the views
     * @param array $type_csv the lines of the csv of the view types
     * @return array the code ids of the views for a phrase, which show the search without a phrase
     *               (frontend::is_phrase_missing)
     */
    function phrase_views(array $view_csv, array $type_csv): array
    {
        $type_ids = array_column($this->csv_rows($type_csv), view_fields::FLD_TYPE, fields::FLD_CODE_ID);
        $phrase_type_id = $type_ids[view_types::PHRASE] ?? '';
        $result = [];
        foreach ($this->csv_rows($view_csv) as $row) {
            $code_id = $row[fields::FLD_CODE_ID] ?? '';
            if ($phrase_type_id != '' and $code_id != '' and ($row[view_fields::FLD_TYPE] ?? '') == $phrase_type_id) {
                $result[] = $code_id;
            }
        }
        return $result;
    }

    /**
     * @param array $view_names the name of each view by its code id e.g. of view_names()
     * @param array $phrase_views the code ids of the views for a phrase e.g. of phrase_views()
     * @return array the name that the title of each page must have by the path of the page below the pod: each view by
     *               its code id and by its id, so that a moved id is found, and the start page of each language
     */
    function pages(array $view_names, array $phrase_views): array
    {
        return array_merge($this->view_pages($view_names, $phrase_views), $this->start_pages());
    }

    /**
     * @param array $view_names the name of each view by its code id e.g. of view_names()
     * @return array the name that the title of the page must have that each short url forwards to, by the short url
     *               e.g. /login, which the repository has, and /pv of a pinned view of config.yaml
     */
    function forward_pages(array $view_names): array
    {
        $result = [];
        foreach (api::FORWARD_VIEWS as $path => $code_id) {
            // the get of the logout is an action, so it is never called
            if (!in_array($code_id, views::GET_ACTION_CODE_IDS, true)) {
                // no short url opens a view for a phrase
                $result[$path] = $this->view_title($view_names, $code_id, []);
            }
        }
        $pin_pag = new pinned_pages();
        foreach ($pin_pag->pinned_views_active() as $url_name => $pin) {
            $result[self::URL_SEP . $url_name] = $this->pin_title($pin_pag, $pin);
        }
        return $result;
    }


    /*
     * internal
     */

    /**
     * @param string $url the url of a page of the pod
     * @param string $title the name that the title must have as one part, '' for any title
     * @return string what is wrong with the page, '' if it is fine
     */
    private function page_check(string $url, string $title): string
    {
        [$status, $html] = $this->get($url);
        return $this->page_issue($status, $html, $title);
    }

    /**
     * @param string $pod_url the url of the pod for the page that the short url forwards to
     * @param string $url the short url e.g. https://www.zukunft.com/login
     * @param string $title the name that the title of the page must have that the short url forwards to
     * @return string what is wrong with the short url or with the page that it forwards to, '' if both are fine
     */
    private function forward_check(string $pod_url, string $url, string $title): string
    {
        [$status, $html, $content_type] = $this->get($url);
        $target = $this->forward_url($html);
        $result = $this->status_issue($status);
        if ($result == '') {
            // also with a right target, because a browser shows a short url without the html type as text, which curl
            // reads like html
            $issues = [$this->type_issue($content_type)];
            if ($target == '') {
                $issues[] = self::ISSUE_NO_FORWARD;
            } else {
                $issue = $this->page_check($this->url($pod_url, $target), $title);
                if ($issue != '') {
                    $issues[] = sprintf(self::ISSUE_FORWARD, $target, $issue);
                }
            }
            $result = implode(self::ISSUE_SEP, array_filter($issues));
        }
        return $result;
    }

    /**
     * @param string $url the url of a page of the pod
     * @param array $request_headers the additional http headers of the request
     * @return array the http status (self::NO_ANSWER without answer), the html code and the content type of the answer
     */
    private function get(string $url, array $request_headers = []): array
    {
        $start = microtime(true);
        $headers = [];
        $curl = curl_init($url);
        curl_setopt($curl, CURLOPT_HTTPHEADER, $request_headers);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        // the page after a redirect e.g. to https, whose status is the last of the headers (see status)
        curl_setopt($curl, CURLOPT_FOLLOWLOCATION, true);
        // no answer if the pod sends nothing for the page timeout, but a page that is still sent is waited for
        curl_setopt($curl, CURLOPT_CONNECTTIMEOUT, self::PAGE_TIMEOUT);
        curl_setopt($curl, CURLOPT_LOW_SPEED_LIMIT, 1);
        curl_setopt($curl, CURLOPT_LOW_SPEED_TIME, self::PAGE_TIMEOUT);
        curl_setopt($curl, CURLOPT_HEADERFUNCTION, function ($curl, string $header) use (&$headers): int {
            $headers[] = trim($header);
            return strlen($header);
        });
        // called about once per second also while the pod creates the page, so that the check shows what runs
        curl_setopt($curl, CURLOPT_NOPROGRESS, false);
        curl_setopt($curl, CURLOPT_XFERINFOFUNCTION, function () use ($url, $start): int {
            $this->progress($url, $start);
            return 0;
        });
        $html = curl_exec($curl);
        curl_close($curl);
        $answer_headers = $html === false ? null : $headers;
        $status = $this->status($answer_headers);
        $content_type = $this->content_type($answer_headers);
        return [$status, (string)$html, $content_type];
    }

    /**
     * @param array $csv the lines of a csv file with the field names in the first line
     * @return array each line below the header with the trimmed value by the field name
     */
    private function csv_rows(array $csv): array
    {
        $lib = new library();
        $result = [];
        if ($csv != []) {
            // e.g. the code link csv has a space after each separator
            $header = array_map('trim', $lib->csv_line_to_array($csv[0]));
            foreach (array_slice($csv, 1) as $line) {
                $fields = array_pad($lib->csv_line_to_array($line), count($header), '');
                $result[] = array_combine($header, array_map('trim', array_slice($fields, 0, count($header))));
            }
        }
        return $result;
    }

    /**
     * @param string $path the path of a csv file e.g. the list.csv of the views
     * @return array the lines of the file, [] if it cannot be read, so that views_without_name names each view
     */
    private function csv_lines(string $path): array
    {
        $result = [];
        $lines = false;
        if (is_readable($path)) {
            $lines = file($path);
        }
        if (is_array($lines)) {
            $result = $lines;
        }
        return $result;
    }

    /**
     * @param int $status the http status of the answer, self::NO_ANSWER if the pod has not answered
     * @return string what is wrong with the status, '' for http 200
     */
    private function status_issue(int $status): string
    {
        $result = '';
        if ($status == self::NO_ANSWER) {
            $result = self::ISSUE_NO_ANSWER;
        } elseif ($status != self::HTTP_OK) {
            $result = sprintf(self::ISSUE_HTTP, $status);
        }
        return $result;
    }

    /**
     * @param string $html the html code of a page
     * @return string the first internal error that the page shows with the rest of its line, '' if it shows none
     */
    private function error_issue(string $html): string
    {
        $result = '';
        foreach (self::ERROR_TEXTS as $error_text) {
            $pos = strpos($html, $error_text);
            if ($result == '' and $pos !== false) {
                $lines = explode("\n", substr($html, $pos), 2);
                $result = self::ISSUE_ERROR . html_entity_decode(strip_tags($lines[0]));
            }
        }
        return $result;
    }

    /**
     * @param string $html the html code of a page
     * @param string $title the name that the title must have as one part, '' for any title
     * @return string what is wrong with the title, '' if the page has the title
     */
    private function title_issue(string $html, string $title): string
    {
        $result = '';
        $page_title = $this->page_title($html);
        // the part of a slow page that is sent before the page has no title (see html_base::loading_start)
        $is_loading = str_contains($html, html_base::CLASS_LOADING);
        if ($page_title == '' and $is_loading) {
            $result = self::ISSUE_LOADING;
        } elseif ($page_title == '') {
            $result = self::ISSUE_NO_TITLE;
        } elseif (!$this->title_names($page_title, $title)) {
            $result = sprintf(self::ISSUE_TITLE, $page_title, $title);
        }
        return $result;
    }

    /**
     * @param string $html the html code of a page
     * @return string the text of the first title of the page, '' if it has none
     */
    private function page_title(string $html): string
    {
        $result = '';
        if (preg_match(self::TITLE_PATTERN, $html, $matches) === 1) {
            $result = html_entity_decode($matches[1]);
        }
        return $result;
    }

    /**
     * @param string $page_title the title of a page e.g. "Login - zukunft.com"
     * @param string $name the name that the title must have e.g. "Login", '' for any title
     * @return bool true if the name is one part of the title between the separators of config.yaml, so that e.g. the
     *              title of the view "Login activate" does not name the view "Login"
     */
    private function title_names(string $page_title, string $name): bool
    {
        $sep = def::FALLBACK_TITLE_SEPARATOR;
        $result = true;
        if ($name != '') {
            $result = str_contains($sep . $page_title . $sep, $sep . $name . $sep);
        }
        return $result;
    }

    /**
     * @param array $view_names the name of each view by its code id e.g. of view_names()
     * @param array $phrase_views the code ids of the views for a phrase e.g. of phrase_views()
     * @return array the name that the title of each view page must have by its path, each view by its code id and by
     *               its id
     */
    private function view_pages(array $view_names, array $phrase_views): array
    {
        $html = new html_base();
        $result = [];
        foreach (views::TEST_VIEW_IDS as $msk_id => $code_id) {
            // the get of e.g. the logout is an action, so it is never called
            if (!in_array($code_id, views::GET_ACTION_CODE_IDS, true)) {
                $title = $this->view_title($view_names, $code_id, $phrase_views);
                $by_code = $html->page_url([url_var::MASK => $code_id]);
                $by_id = $html->page_url([url_var::MASK => $msk_id]);
                $result[$by_code] = $title;
                $result[$by_id] = $title;
            }
        }
        return $result;
    }

    /**
     * @return array the translated title of the static start page of each language with a translation file, by its path
     *               e.g. /index_de.html
     */
    private function start_pages(): array
    {
        $result = [];
        foreach (self::START_PAGE_LANGUAGES as $lan) {
            if (Translator::has_language_file($lan)) {
                $mtr = new Translator($lan);
                $path = self::URL_SEP . html_base::start_page_file_name($lan);
                $result[$path] = $mtr->txt(msg_id::START_PAGE_TITLE, $lan);
            }
        }
        return $result;
    }

    /**
     * @param array $view_names the name of each view by its code id e.g. of view_names()
     * @param string $code_id the code id of the view e.g. views::LOGIN
     * @param array $phrase_views the code ids of the views for a phrase e.g. of phrase_views()
     * @return string the name of the view that a visitor gets, '' for any title if config.yaml decides which one or if
     *                the view has no name, which views_without_name names
     */
    private function view_title(array $view_names, string $code_id, array $phrase_views): string
    {
        $result = '';
        // a visitor gets the start view instead of an admin view (frontend::admin_mask_denied), unless the ip block
        // of http/view.php comes first e.g. for the verb edit
        $is_blocked_first = in_array($code_id, views::IP_BLOCKED_MASKS_CODE_IDS, true);
        if (in_array($code_id, views::ADMIN_MASK_CODE_IDS, true) and !$is_blocked_first) {
            $code_id = views::START_CODE;
        }
        // a view for a phrase without a phrase shows the search with the hint to select a phrase first
        if (in_array($code_id, $phrase_views, true)) {
            $code_id = views::WORD_FIND;
        }
        // the default config.yaml blocks the views that change data for a visitor
        $may_be_blocked = in_array($code_id, views::IP_BLOCKED_MASKS_CODE_IDS, true);
        if (!$may_be_blocked and array_key_exists($code_id, $view_names)) {
            $result = $view_names[$code_id];
        }
        return $result;
    }

    /**
     * @param pinned_pages $pin_pag the reader of the pinned views of config.yaml
     * @param array $pin a pinned view of config.yaml
     * @return string the phrase name, which the title of a page names first, or else the view name; '' for any title
     *                if the pinned view opens a url, whose page only the pod knows, or if it opens the view in its own
     *                language e.g. akw in German, because only the database of the pod knows the phrase name in it
     */
    private function pin_title(pinned_pages $pin_pag, array $pin): string
    {
        $result = '';
        $has_url = $pin_pag->pin_text($pin, words::URL, languages::DEFAULT) != '';
        $has_own_lan = $pin_pag->own_language($pin) != '';
        if (!$has_url and !$has_own_lan) {
            $result = $pin_pag->pin_text($pin, triples::VIEW_NAME, languages::DEFAULT);
            $phr_name = $pin_pag->pin_text($pin, triples::PHRASE_NAME, languages::DEFAULT);
            if ($phr_name != '') {
                $result = $phr_name;
            }
        }
        return $result;
    }

}
