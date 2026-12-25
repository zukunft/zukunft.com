<?php

/*

    test/unit/server_admin_tests.php - unit testing of the server admin page and its script that write the pinned pages
    --------------------------------

    http/server_admin.php is a page without classes that starts commands as root, so it is tested as a copy in a temp
    folder that has no script/server_admin.sh, by an own php process whose only command path is a folder with a
    replacement of sudo, which writes down how it is called; so the test can never start the real script

    script/server_admin.sh is tested as a copy in another temp folder with own pages, and with a replacement of php
    in the only command path, so the test changes neither the database nor a page of the docroot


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

include_once paths::SHARED_CONST . 'env.php';
include_once paths::SHARED_CONST . 'users.php';
include_once paths::SHARED . 'url_var.php';

use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\test\php\const\files as test_files;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;

class server_admin_tests
{
    // the prefix of the temp folder with the copy of the page
    const string FOLDER_PREFIX = 'zukunft_server_admin_';
    const string PAGE = 'http/server_admin.php';
    const string SUDO = 'bin/sudo';
    const string SUDO_LOG = 'sudo.log';
    // the replacement of sudo, which writes its parameters to the log and ends with the exit code of the test
    const string SUDO_CODE = <<<'SH'
        #!/bin/sh
        echo "$*" >> "$SUDO_LOG"
        echo "$SUDO_OUTPUT"
        exit "$SUDO_EXIT"
        SH;
    // the request and the session of a call, given as json in the first parameter to the page in the second one;
    // the php cli sends no headers, so the response code, the cookie flags and the headers of the page are written
    // to the state log, also after an exit of the page
    const string CALL_CODE = <<<'PHP'
        [$ip, $_POST, $session, $server] = json_decode($argv[1], true);
        $_SERVER = $server + $_SERVER;
        $_SERVER['REMOTE_ADDR'] = $ip;
        $_SERVER['REQUEST_METHOD'] = $_POST == [] ? 'GET' : 'POST';
        session_name('zu_srv_admin');
        session_start();
        $_SESSION = $session;
        session_write_close();
        register_shutdown_function(fn() => file_put_contents(getenv('STATE_LOG'), json_encode([
            'code' => http_response_code(),
            'cookie' => session_get_cookie_params(),
            'strict' => ini_get('session.use_strict_mode'),
            'headers' => security_headers(request_is_https($_SERVER)),
        ])));
        include $argv[2];
        PHP;
    const string STATE_LOG = 'state.log';
    const array HTTPS = ['HTTPS' => 'on', 'HTTP_HOST' => 'pod.example', 'REQUEST_URI' => '/http/server_admin.php'];
    const string FRAME_DENY = 'X-Frame-Options: DENY';
    const string FRAME_CSP = "Content-Security-Policy: frame-ancestors 'none'";
    const string HSTS = 'Strict-Transport-Security: max-age=31536000; includeSubDomains';
    const array COOKIE_PLAIN = ['secure' => false, 'httponly' => true, 'samesite' => 'Strict'];
    const array COOKIE_TLS = ['secure' => true, 'httponly' => true, 'samesite' => 'Strict'];

    // the action of the button and a request that tries to add a parameter or another command
    const string ACTION = 'update_pinned_pages';
    const string SUB_COMMAND = 'update-pinned-pages';
    const string TOKEN = 'system_test_token';
    const array POST = ['action' => self::ACTION, 'csrf' => self::TOKEN];
    const array POST_PARAMETER = self::POST + ['parameter' => '../index.html', 'sub_command' => 'maintenance-on'];
    const string IP_ALLOWED = '192.0.2.1';
    const string IP_OTHER = '192.0.2.2';
    const string OUTPUT_OK = 'the static pages of the pinned views are updated';
    const string OUTPUT_FAILED = 'sudo: a password is required';
    // the button of the pinned pages as a main action and a button with the bootstrap class "btn" alone
    const string BUTTON_MAIN = 'class="btn btn-outline-primary" value="Update the pinned pages"';
    const string BUTTON_PLAIN = 'class="btn"';

    // the files of the copy of the script with the text of the start page and of the maintenance pages
    const string SCRIPT = 'script/server_admin.sh';
    const string UPDATE_SCRIPT = 'script/update.sh';
    const string INDEX = 'index.html';
    const string INDEX_TEXT = 'start page';
    const string DB_PAGE = 'database_upgrade.html';
    const array MAINTENANCE_PAGES = ['optional/' . self::DB_PAGE, 'optional/program_upgrade.html'];
    const string MAINTENANCE_TEXT = 'maintenance page';
    // the only commands of the system that the script needs; without git it restores index.html from its backup
    const array SYSTEM_COMMANDS = ['cat', 'chmod', 'cp', 'dirname', 'id', 'ln', 'mktemp', 'mv', 'rm'];
    const string PHP = 'bin/php';
    const string PHP_LOG = 'php.log';
    // the replacement of php, which writes the started script, its user and the index.html of this moment to the log
    // and, for the pinned pages, a page and a removal into the stage folder and a link if the test sets STAGE_LINK
    const string PHP_CODE = <<<'SH'
        #!/bin/sh
        read -r page < "$INDEX"
        echo "${1##*/}$PGSQL_SETUP_USERNAME as $RUN_AS: $page" >> "$PHP_LOG"
        case "$1" in */"$PHP_FAILS") exit 1 ;; esac
        case "$1" in */pinned_pages.php)
            echo "$PINNED_TEXT" > "${2}pv"
            echo "$OUTDATED_PAGE" > "${2}.outdated_pages"
            [ -z "$STAGE_LINK" ] || ln -s "$STAGE_LINK" "${2}index_de.html" ;;
        esac
        SH;
    // the replacement of runuser, which hands the user to the replacement of php
    const string RUNUSER = 'bin/runuser';
    const string RUNUSER_CODE = <<<'SH'
        #!/bin/sh
        [ "$1" = -u ] && [ "$3" = -- ] || exit 2
        RUN_AS="$2"
        export RUN_AS
        shift 3
        exec "$@"
        SH;
    // the replacement of the sudo rule with the web user of the test, because the real one is in /etc
    const string SUDOERS_SCRIPT = 'script/admin_sudoers.sh';
    const string SUDOERS_CODE = 'adminSudoersEntry() { echo "$TEST_WEB_USER /var/www/html/script/server_admin.sh"; }';
    const string WEB_USER = 'zukunft_web_test';
    const string ROOT_USER = 'root';
    const string PINNED_PAGE = 'pv';
    const string PINNED_TEXT = 'pinned page';
    const string OUTDATED_PAGE = 'nnp';
    const string LINKED_PAGE = 'index_de.html';
    const string SECRET = 'secret';
    // a direct call of php in a line of a shell script, which would run as root
    const string DIRECT_PHP_PATTERN = '/^\s*php\s/m';
    const string DIRECT_PHP_SAMPLE = "    log \"updating ...\"\n    php \"\$ROOT/bin/pinned_pages.php\"\n";
    const string RUN_PHP = 'runuser -u "$WEB_USER" -- php "$@"';
    const string DB_UPGRADE = 'db_upgrade.php';
    const string PINNED_PAGES = 'pinned_pages.php';
    // the login of the owner of the tables, in the test in the copy of the script and never the real one
    const string DB_SETUP_ENV = '/etc/zukunft/db_setup.env';
    const string DB_SETUP_FILE = 'db_setup.env';
    const string DB_SETUP_USER = 'zukunft_setup';

    function run(test_cleanup $t): void
    {
        // start the test section (ts)
        $ts = 'unit server admin ';
        $t->header($ts);

        $folder = $this->create_copy();
        $admin = ['srv_admin_authed' => true, 'srv_admin_id' => 'admin', 'srv_admin_seen' => time(), 'csrf' => self::TOKEN];
        $command = '-n ' . $folder . 'http/../script/server_admin.sh ' . self::SUB_COMMAND;

        $t->subheader($ts . 'update pinned pages');
        $test_name = 'a server admin sees the button to write the pinned pages';
        [$html, $started] = $this->call($folder, self::IP_ALLOWED, [], $admin);
        $t->assert_text_contains($test_name, $html, self::ACTION);
        $test_name = '... which starts nothing as long as it is not used';
        $t->assert($test_name, $started, '');
        // the bootstrap class "btn" without a variant shows no border, so the button is hard to see
        $test_name = '... and is shown with a border as a main action';
        $t->assert_text_contains($test_name, $html, self::BUTTON_MAIN);
        $test_name = '... and no button of the page is shown without a border';
        $t->assert_text_not_contains($test_name, $html, self::BUTTON_PLAIN);
        $test_name = 'the button starts exactly the pinned command, whatever else the request contains';
        [$html, $started] = $this->call($folder, self::IP_ALLOWED, self::POST_PARAMETER, $admin);
        $t->assert($test_name, $started, $command);
        $test_name = '... and the page shows the output of the script';
        $t->assert_text_contains($test_name, $html, self::OUTPUT_OK);
        $test_name = '... and that the pages are written';
        $t->assert_text_contains($test_name, $html, 'alert-success');
        // negative: e.g. on a pod whose sudoers entry does not yet have the command
        $test_name = 'a failed write is reported with the last line of the script';
        [$html] = $this->call($folder, self::IP_ALLOWED, self::POST, $admin, self::OUTPUT_FAILED, 1);
        $t->assert_text_contains($test_name, $html, 'failed (exit code 1): ' . self::OUTPUT_FAILED);

        // negative: a request that another page sends in the name of the admin
        foreach (['without a token' => [], 'with another token' => ['csrf' => 'other']] as $case => $token) {
            $test_name = 'a request of a server admin ' . $case . ' is refused';
            $post = $token + ['action' => self::ACTION];
            [$html, $started] = $this->call($folder, self::IP_ALLOWED, $post, $admin);
            $t->assert_text_contains($test_name, $html, 'Invalid or missing CSRF token');
            $test_name = '... and starts nothing';
            $t->assert($test_name, $started, '');
        }

        // negative: the login of the pod gives no right on this page, not even to an admin of the pod
        $usr_session = [url_var::SESSION_LOGGED => true, url_var::SESSION_USER_ID => users::SYSTEM_TEST_ID];
        $token = ['csrf' => self::TOKEN];
        foreach (['visitor' => $token, 'normal user' => $usr_session + $token] as $case => $session) {
            $test_name = 'a ' . $case . ' does not see the button';
            [$html] = $this->call($folder, self::IP_ALLOWED, [], $session);
            $t->assert_text_not_contains($test_name, $html, self::ACTION);
            $test_name = '... and a direct request is refused';
            [$html, $started] = $this->call($folder, self::IP_ALLOWED, self::POST, $session);
            $t->assert_text_contains($test_name, $html, 'Please authenticate first.');
            $test_name = '... and starts nothing';
            $t->assert($test_name, $started, '');
        }

        // negative: a computer that is not allowed gets nothing, even with the session of an admin
        $test_name = 'a request of another computer gets no page';
        [$html, $started] = $this->call($folder, self::IP_OTHER, self::POST, $admin);
        $t->assert($test_name, $html, '');
        $test_name = '... and starts nothing';
        $t->assert($test_name, $started, '');

        $this->run_tls($t, $ts, $folder, $admin);
        $this->remove_copy($folder);

        $this->run_script($t, $ts);
    }

    /**
     * test that the page is never framed, that its session cookie is hardened and that the prod pod is only used by https
     * @param test_cleanup $t the test object with the assert functions
     * @param string $ts the name of the test section
     * @param string $folder the temp folder of create_copy() of a dev pod
     * @param array $admin the session of a server admin
     * @return void
     */
    private function run_tls(test_cleanup $t, string $ts, string $folder, array $admin): void
    {
        $t->subheader($ts . 'session and tls');
        $test_name = 'a dev pod shows the page also over plain http';
        [$html, , $state] = $this->call($folder, self::IP_ALLOWED, [], $admin);
        $t->assert_text_contains($test_name, $html, self::ACTION);
        $test_name = '... and forbids every framing of the page';
        $t->assert_contains($test_name, $state['headers'], [self::FRAME_DENY, self::FRAME_CSP]);
        $test_name = '... but pins no plain http request to https';
        $t->assert_contains_not($test_name, $state['headers'], self::HSTS);
        $test_name = '... and sends the session cookie also without tls, but never to javascript or another site';
        $cookie_flags = array_intersect_key($state['cookie'], self::COOKIE_PLAIN);
        $t->assert($test_name, $cookie_flags, self::COOKIE_PLAIN);
        $test_name = '... and accepts no session id that the pod has not created';
        $t->assert($test_name, $state['strict'], '1');

        file_put_contents($folder . '.env', "\n" . ENVIRONMENT . '=' . ENV_PROD, FILE_APPEND);
        $test_name = 'a prod pod redirects a plain http request to https';
        [$html, $started, $state] = $this->call($folder, self::IP_ALLOWED, self::POST, $admin);
        $t->assert($test_name, (string)$state['code'], '301');
        $test_name = '... without the page';
        $t->assert($test_name, $html, '');
        $test_name = '... and starts nothing';
        $t->assert($test_name, $started, '');
        $test_name = 'a prod pod shows the page over https';
        [$html, , $state] = $this->call($folder, self::IP_ALLOWED, [], $admin, self::OUTPUT_OK, 0, self::HTTPS);
        $t->assert_text_contains($test_name, $html, self::ACTION);
        $test_name = '... and pins the browser to https';
        $t->assert_contains($test_name, $state['headers'], [self::FRAME_DENY, self::FRAME_CSP, self::HSTS]);
        $test_name = '... and sends the session cookie only over tls';
        $cookie_flags = array_intersect_key($state['cookie'], self::COOKIE_TLS);
        $t->assert($test_name, $cookie_flags, self::COOKIE_TLS);
        // negative: another computer must not learn from the redirect that the page exists
        $test_name = 'a plain http request of another computer gets no redirect';
        [, , $state] = $this->call($folder, self::IP_OTHER, [], $admin);
        $t->assert($test_name, (string)$state['code'], '404');
    }

    /**
     * test that script/server_admin.sh writes the pinned pages only with the real index.html as the template
     * @param test_cleanup $t the test object with the assert functions
     * @param string $ts the name of the test section
     * @return void
     */
    private function run_script(test_cleanup $t, string $ts): void
    {
        $folder = $this->create_script_copy();
        $as_web_user = ' as ' . self::WEB_USER . ': ';
        $db_upgrade = self::DB_UPGRADE . $as_web_user . self::MAINTENANCE_TEXT;
        $pinned_pages = self::PINNED_PAGES . $as_web_user . self::INDEX_TEXT;

        $t->subheader($ts . 'script');
        // the php scripts write e.g. the cache of the web user, in which root would follow a link of the web user
        $script = (string)file_get_contents(test_files::SERVER_ADMIN_SCRIPT);
        $test_name = 'the script runs php only as the web user';
        $t->assert_text_contains($test_name, $script, self::RUN_PHP);
        $test_name = '... and never directly as root';
        $t->assert($test_name, preg_match_all(self::DIRECT_PHP_PATTERN, $script), 0);
        $test_name = '... which would be found';
        $t->assert($test_name, preg_match_all(self::DIRECT_PHP_PATTERN, self::DIRECT_PHP_SAMPLE), 1);
        file_put_contents($folder . self::OUTDATED_PAGE, self::INDEX_TEXT);
        $test_name = 'the script writes the pinned pages once as the web user';
        [$is_ok, $calls] = $this->call_script($folder, [self::SUB_COMMAND]);
        $t->assert($test_name, $calls, $pinned_pages);
        $test_name = '... and reports no error';
        $t->assert_true($test_name, $is_ok);
        $test_name = '... and copies the pages of the web user into the docroot';
        $t->assert($test_name, file_get_contents($folder . self::PINNED_PAGE), self::PINNED_TEXT . "\n");
        $test_name = '... and removes the outdated pages';
        $t->assert_false($test_name, file_exists($folder . self::OUTDATED_PAGE));

        // negative: a link of the web user would let root copy any file of the server into the public docroot
        $test_name = 'a link in the pages of the web user is not copied';
        file_put_contents($folder . self::SECRET, self::SECRET);
        $link = ['STAGE_LINK' => $folder . self::SECRET];
        [$is_ok, , $output] = $this->call_script($folder, [self::SUB_COMMAND], '', $link);
        $t->assert_false($test_name, file_exists($folder . self::LINKED_PAGE));
        $test_name = '... which is reported';
        $t->assert_text_contains($test_name, $output, 'ERROR: not a pinned page');
        $test_name = '... as an error';
        $t->assert_false($test_name, $is_ok);
        // negative: e.g. a sudo rule for root set up by hand
        $test_name = 'the php scripts never run as root';
        $root = ['TEST_WEB_USER' => self::ROOT_USER];
        [, $calls, $output] = $this->call_script($folder, [self::SUB_COMMAND], '', $root);
        $t->assert($test_name, $calls, '');
        $test_name = '... which is reported as an error';
        $t->assert_text_contains($test_name, $output, 'ERROR: the php scripts never run as root');

        // the name of the maintenance page is copied by root over index.html, so it is never a path
        $test_name = 'a maintenance page of optional is shown';
        [$is_ok] = $this->call_script($folder, ['maintenance-on', self::DB_PAGE]);
        $t->assert($test_name, file_get_contents($folder . self::INDEX), self::MAINTENANCE_TEXT);
        $test_name = '... without an error';
        $t->assert_true($test_name, $is_ok);
        $this->call_script($folder, ['maintenance-off']);
        foreach (['../' . self::DB_PAGE, 'optional/' . self::DB_PAGE] as $page) {
            $test_name = 'the maintenance page ' . $page . ' is refused';
            [$is_ok, , $output] = $this->call_script($folder, ['maintenance-on', $page]);
            $t->assert_text_contains($test_name, $output, 'ERROR: invalid fallback page name');
            $test_name = '... as an error';
            $t->assert_false($test_name, $is_ok);
            $test_name = '... and index.html stays';
            $t->assert($test_name, file_get_contents($folder . self::INDEX), self::INDEX_TEXT);
        }
        $test_name = 'the database upgrade is done behind the maintenance page and writes the pinned pages afterwards';
        [$is_ok, $calls] = $this->call_script($folder, ['upgrade-database']);
        $t->assert($test_name, $calls, $db_upgrade . "\n" . $pinned_pages);
        $test_name = '... and reports no error';
        $t->assert_true($test_name, $is_ok);
        $test_name = 'the program update upgrades the database and writes the pinned pages after the maintenance page';
        [$is_ok, $calls] = $this->call_script($folder, ['update-program']);
        $t->assert($test_name, $calls, $db_upgrade . "\n" . $pinned_pages);
        $test_name = '... and reports no error';
        $t->assert_true($test_name, $is_ok);
        // the pinned pages do not change a table, so they never get the login of the owner
        $test_name = 'only the database upgrade gets the login of the owner of the tables';
        $login = ENV_PGSQL_SETUP_USERNAME . '=' . self::DB_SETUP_USER . "\n";
        file_put_contents($folder . self::DB_SETUP_FILE, $login);
        $db_upgrade_setup = self::DB_UPGRADE . self::DB_SETUP_USER . $as_web_user . self::MAINTENANCE_TEXT;
        [, $calls] = $this->call_script($folder, ['upgrade-database']);
        $t->assert($test_name, $calls, $db_upgrade_setup . "\n" . $pinned_pages);
        unlink($folder . self::DB_SETUP_FILE);
        // negative: the site is restored, but no page is written with a database of the old version
        $test_name = 'a program update with a failed database upgrade is reported';
        [$is_ok, $calls] = $this->call_script($folder, ['update-program'], self::DB_UPGRADE);
        $t->assert_false($test_name, $is_ok);
        $test_name = '... and does not write the pinned pages';
        $t->assert($test_name, $calls, $db_upgrade);

        // negative: a failed upgrade restores the site, but the pages are not written with a half upgraded database
        $test_name = 'a failed database upgrade does not write the pinned pages';
        [$is_ok, $calls] = $this->call_script($folder, ['upgrade-database'], self::DB_UPGRADE);
        $t->assert($test_name, $calls, $db_upgrade);
        $test_name = '... but restores the start page';
        $t->assert($test_name, file_get_contents($folder . self::INDEX), self::INDEX_TEXT);
        $test_name = '... and reports the error';
        $t->assert_false($test_name, $is_ok);

        // negative: the upgrade is done, but the links of the start page are those of the developer pod
        $test_name = 'a database upgrade without the write of the pinned pages is reported';
        [$is_ok, , $output] = $this->call_script($folder, ['upgrade-database'], self::PINNED_PAGES);
        $t->assert_text_contains($test_name, $output, 'the database is upgraded, but not the pages of the pinned views');
        $test_name = '... as an error';
        $t->assert_false($test_name, $is_ok);

        // negative: e.g. the button used during an upgrade would take the maintenance page as the template
        $this->call_script($folder, ['maintenance-on', self::DB_PAGE]);
        $test_name = 'the pinned pages are not written while a maintenance page is live';
        [$is_ok, $calls, $output] = $this->call_script($folder, [self::SUB_COMMAND]);
        $t->assert($test_name, $calls, '');
        $test_name = '... which is reported';
        $t->assert_text_contains($test_name, $output, 'ERROR: a maintenance page is live');
        $test_name = '... as an error';
        $t->assert_false($test_name, $is_ok);
        $test_name = '... and the maintenance page stays live';
        $t->assert($test_name, file_get_contents($folder . self::INDEX), self::MAINTENANCE_TEXT);
        $this->call_script($folder, ['maintenance-off']);
        $test_name = '... until the maintenance is over';
        [, $calls] = $this->call_script($folder, [self::SUB_COMMAND]);
        $t->assert($test_name, $calls, $pinned_pages);

        $this->remove_copy($folder);
    }

    /**
     * @return string the path of the new temp folder with the copy of the page, the replacement of sudo and a .env with
     *                one server admin, but without script/server_admin.sh
     */
    private function create_copy(): string
    {
        $folder = sys_get_temp_dir() . DIRECTORY_SEPARATOR . uniqid(self::FOLDER_PREFIX) . DIRECTORY_SEPARATOR;
        mkdir($folder);
        mkdir($folder . dirname(self::PAGE));
        mkdir($folder . dirname(self::SUDO));
        copy(test_files::SERVER_ADMIN_PAGE, $folder . self::PAGE);
        file_put_contents($folder . self::SUDO, self::SUDO_CODE);
        chmod($folder . self::SUDO, 0700);
        // the page needs an admin to be usable, but no test logs in, so the password of no one is used
        $env = [
            ENV_SERVER_ADMIN_IP => self::IP_ALLOWED,
            ENV_SERVER_ADMIN_USER => users::SYSTEM_TEST_NAME,
            ENV_SERVER_ADMIN_PW => password_hash(bin2hex(random_bytes(16)), PASSWORD_DEFAULT),
        ];
        $lines = array_map(fn(string $key, string $value) => $key . '=' . $value, array_keys($env), $env);
        file_put_contents($folder . '.env', implode("\n", $lines));
        return $folder;
    }

    /**
     * @param string $folder the temp folder of create_copy()
     * @param string $ip the ip address of the caller
     * @param array $post the fields of the form, [] to open the page
     * @param array $session the session of the caller
     * @param string $output the text that the replacement of the script writes
     * @param int $exit_code the exit code of the replacement of the script
     * @param array $server the server variables of the request e.g. self::HTTPS
     * @return array the html code of the page, the parameters with which sudo has been started, '' if it has not, and
     *               the state of the response as written by CALL_CODE
     */
    private function call(
        string $folder,
        string $ip,
        array  $post,
        array  $session,
        string $output = self::OUTPUT_OK,
        int    $exit_code = 0,
        array  $server = []
    ): array
    {
        $log = $folder . self::SUDO_LOG;
        file_put_contents($log, '');
        $state_log = $folder . self::STATE_LOG;
        file_put_contents($state_log, '');
        $request = json_encode([$ip, $post, $session, $server]);
        $command = [PHP_BINARY, '-d', 'session.save_path=' . $folder, '-d', 'session.save_handler=files',
            '-r', self::CALL_CODE, '--', $request, $folder . self::PAGE];
        // the folder of the replacement is the only one in which a command is searched
        $env = [
            'PATH' => $folder . dirname(self::SUDO),
            'SUDO_LOG' => $log,
            'SUDO_OUTPUT' => $output,
            'SUDO_EXIT' => (string)$exit_code,
            'STATE_LOG' => $state_log,
        ];
        $process = proc_open($command, [1 => ['pipe', 'w']], $pipes, $folder, $env);
        $html = (string)stream_get_contents($pipes[1]);
        fclose($pipes[1]);
        proc_close($process);
        $state = json_decode((string)file_get_contents($state_log), true);
        return [$html, trim((string)file_get_contents($log)), $state];
    }

    /**
     * @return string the path of the new temp folder with the copy of the script, a start page, the maintenance pages,
     *                the replacement of php, an update.sh that does nothing and links to the needed system commands
     */
    private function create_script_copy(): string
    {
        $folder = sys_get_temp_dir() . DIRECTORY_SEPARATOR . uniqid(self::FOLDER_PREFIX) . DIRECTORY_SEPARATOR;
        mkdir($folder);
        // the script writes the backup of index.html to server_admin
        foreach ([dirname(self::SCRIPT), dirname(self::PHP), 'optional', 'server_admin'] as $sub_folder) {
            mkdir($folder . $sub_folder);
        }
        $script = (string)file_get_contents(test_files::SERVER_ADMIN_SCRIPT);
        $script = str_replace(self::DB_SETUP_ENV, $folder . self::DB_SETUP_FILE, $script);
        file_put_contents($folder . self::SCRIPT, $script);
        file_put_contents($folder . self::UPDATE_SCRIPT, "#!/bin/sh\n");
        file_put_contents($folder . self::SUDOERS_SCRIPT, self::SUDOERS_CODE);
        file_put_contents($folder . self::PHP, self::PHP_CODE);
        file_put_contents($folder . self::RUNUSER, self::RUNUSER_CODE);
        chmod($folder . self::UPDATE_SCRIPT, 0700);
        chmod($folder . self::PHP, 0700);
        chmod($folder . self::RUNUSER, 0700);
        file_put_contents($folder . self::INDEX, self::INDEX_TEXT);
        foreach (self::MAINTENANCE_PAGES as $page) {
            file_put_contents($folder . $page, self::MAINTENANCE_TEXT);
        }
        foreach (self::SYSTEM_COMMANDS as $command) {
            symlink($this->command_path($command), $folder . dirname(self::PHP) . DIRECTORY_SEPARATOR . $command);
        }
        return $folder;
    }

    /**
     * @param string $folder the temp folder of create_script_copy()
     * @param array $parameters the sub-command of the script and its parameters
     * @param string $failing the name of the php script that ends with an error, '' if none
     * @param array $env_change the environment that differs for this call e.g. the web user of the sudo rule
     * @return array true if the script has reported no error, the started php scripts each with its user and the
     *               index.html of this moment, and the output of the script
     */
    private function call_script(
        string $folder,
        array  $parameters,
        string $failing = '',
        array  $env_change = []
    ): array
    {
        $log = $folder . self::PHP_LOG;
        file_put_contents($log, '');
        $command = [$this->command_path('bash'), $folder . self::SCRIPT, ...$parameters];
        // the folder of the replacement is the only one in which a command is searched
        $env = $env_change + [
            'PATH' => $folder . dirname(self::PHP),
            'INDEX' => $folder . self::INDEX,
            'PHP_LOG' => $log,
            'PHP_FAILS' => $failing,
            'TEST_WEB_USER' => self::WEB_USER,
            'PINNED_TEXT' => self::PINNED_TEXT,
            'OUTDATED_PAGE' => self::OUTDATED_PAGE,
            'STAGE_LINK' => '',
        ];
        $process = proc_open($command, [1 => ['pipe', 'w'], 2 => ['redirect', 1]], $pipes, $folder, $env);
        $output = (string)stream_get_contents($pipes[1]);
        fclose($pipes[1]);
        $is_ok = proc_close($process) == 0;
        return [$is_ok, trim((string)file_get_contents($log)), $output];
    }

    /**
     * @param string $folder the temp folder of create_copy() or create_script_copy(), which is removed with its files
     * @return void
     */
    private function remove_copy(string $folder): void
    {
        // the files of the sub folders first, then the sub folders with the other files e.g. the sessions of the calls
        $entries = [...glob($folder . '*/*'), ...glob($folder . '.env'), ...glob($folder . '*')];
        foreach ($entries as $entry) {
            if (is_dir($entry)) {
                rmdir($entry);
            } else {
                unlink($entry);
            }
        }
        rmdir($folder);
    }

    /**
     * @param string $name the name of a system command e.g. bash
     * @return string the path of the command on this system, because e.g. cp is in /bin on one system and in /usr/bin
     *                on another
     */
    private function command_path(string $name): string
    {
        return trim((string)shell_exec('command -v ' . escapeshellarg($name)));
    }

}
