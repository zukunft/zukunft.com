#!/usr/bin/env php
<?php

/*

    bin/pod_check.php - check the pages of a pod by http GET without a form e.g. php bin/pod_check.php http://localhost/
    -----------------

    names each wrong page of the pod: the views by their code id and by their id, the start pages and the short urls
    (see src/test/php/utils/pod_check.php); safe on a production pod, because it only reads the pages and never sends a
    form; without a url it checks the own pod (THIS_URL); the last step of script/install.sh and of the ansible role,
    which count the "test errors" of its last line and an exit code other than 0, which it gives if the check could not
    start e.g. with an empty url

    without database and without the start of the backend or the frontend, only with their classes and consts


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

use Zukunft\ZukunftCom\main\php\cfg\const\paths;
use Zukunft\ZukunftCom\main\php\web\const\paths as html_paths;
use Zukunft\ZukunftCom\test\php\const\paths as test_paths;
use Zukunft\ZukunftCom\main\php\cfg\system\job_runner;
use Zukunft\ZukunftCom\test\php\utils\pod_check;

// refuse to run via a web request, because the check may only be started from the command line
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('pod_check.php can only be started from the command line' . PHP_EOL);
}

// no interactive debugging on the command line
global $debug;
$debug = 0;

// set the path const for the backend classes (mirrors bin/math_functions.php)
const ROOT_PATH = __DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR;
const PHP_PATH = ROOT_PATH . 'src' . DIRECTORY_SEPARATOR . 'main' . DIRECTORY_SEPARATOR . 'php' . DIRECTORY_SEPARATOR;
const WEB = PHP_PATH . 'web' . DIRECTORY_SEPARATOR;
include_once PHP_PATH . 'init.php';

// the frontend path consts for the start pages and the pinned views (mirrors test/test_const.php)
const WEB_CONST = WEB . 'const' . DIRECTORY_SEPARATOR;
include_once WEB_CONST . 'paths.php';
include_once html_paths::LOG_TEXT . 'text_log.php';
// first the file that loads the frontend package, because the html classes need the classes in this order
include_once html_paths::WEB . 'frontend.php';
include_once paths::MODEL_SYSTEM . 'job_runner.php';

// set the path const for the test code (mirrors test/test_const.php)
const TEST_PATH = paths::SRC . 'test' . DIRECTORY_SEPARATOR;
const TEST_PHP_PATH = TEST_PATH . 'php' . DIRECTORY_SEPARATOR;
const TEST_CONST_PATH = TEST_PHP_PATH . 'const' . DIRECTORY_SEPARATOR;
include_once TEST_CONST_PATH . 'paths.php';
include_once test_paths::UTILS . 'pod_check.php';

// the url of the pod e.g. https://www.zukunft.com/ as the first argument, else the own pod e.g. for a start by the IDE
$pod_url = THIS_URL;
if ($argc > 1) {
    $pod_url = $argv[1];
}
if ($pod_url == '') {
    fwrite(STDERR, 'the url of the pod is missing e.g. php bin/pod_check.php http://localhost/' . PHP_EOL);
    $exit_code = job_runner::EXIT_ERROR;
} else {
    // the mode of the web application firewall as the second argument, written by the ansible role (zukunft_waf)
    $errors = new pod_check()->run($pod_url, $argv[2] ?? '');
    echo $errors . pod_check::SUMMARY_ERRORS . PHP_EOL;
    $exit_code = job_runner::EXIT_OK;
}
exit($exit_code);
