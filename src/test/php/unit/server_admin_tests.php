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
    // the request and the session of a call, given as json in the first parameter to the page in the second one
    const string CALL_CODE = <<<'PHP'
        [$ip, $_POST, $session] = json_decode($argv[1], true);
        $_SERVER['REMOTE_ADDR'] = $ip;
        $_SERVER['REQUEST_METHOD'] = $_POST == [] ? 'GET' : 'POST';
        session_name('zu_srv_admin');
        session_start();
        $_SESSION = $session;
        session_write_close();
        include $argv[2];
        PHP;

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

    // the files of the copy of the script with the text of the start page and of the maintenance pages
    const string SCRIPT = 'script/server_admin.sh';
    const string UPDATE_SCRIPT = 'script/update.sh';
    const string INDEX = 'index.html';
    const string INDEX_TEXT = 'start page';
    const string DB_PAGE = 'database_upgrade.html';
    const array MAINTENANCE_PAGES = ['optional/' . self::DB_PAGE, 'optional/program_upgrade.html'];
    const string MAINTENANCE_TEXT = 'maintenance page';
    // the only commands of the system that the script needs; without git it restores index.html from its backup
    const array SYSTEM_COMMANDS = ['cp', 'dirname', 'rm'];
    const string PHP = 'bin/php';
    const string PHP_LOG = 'php.log';
    // the replacement of php, which writes the started script and the index.html of this moment to the log
    const string PHP_CODE = <<<'SH'
        #!/bin/sh
        read -r page < "$INDEX"
        echo "${1##*/}: $page" >> "$PHP_LOG"
        case "$1" in */"$PHP_FAILS") exit 1 ;; esac
        SH;
    const string DB_UPGRADE = 'db_upgrade.php';
    const string PINNED_PAGES = 'pinned_pages.php';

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

        $this->remove_copy($folder);

        $this->run_script($t, $ts);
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
        $db_upgrade = self::DB_UPGRADE . ': ' . self::MAINTENANCE_TEXT;
        $pinned_pages = self::PINNED_PAGES . ': ' . self::INDEX_TEXT;

        $t->subheader($ts . 'script');
        $test_name = 'the script writes the pinned pages once';
        [$is_ok, $calls] = $this->call_script($folder, [self::SUB_COMMAND]);
        $t->assert($test_name, $calls, $pinned_pages);
        $test_name = '... and reports no error';
        $t->assert_true($test_name, $is_ok);
        $test_name = 'the database upgrade is done behind the maintenance page and writes the pinned pages afterwards';
        [$is_ok, $calls] = $this->call_script($folder, ['upgrade-database']);
        $t->assert($test_name, $calls, $db_upgrade . "\n" . $pinned_pages);
        $test_name = '... and reports no error';
        $t->assert_true($test_name, $is_ok);
        $test_name = 'the program update writes the pinned pages after the maintenance page';
        [$is_ok, $calls] = $this->call_script($folder, ['update-program']);
        $t->assert($test_name, $calls, $pinned_pages);
        $test_name = '... and reports no error';
        $t->assert_true($test_name, $is_ok);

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
     * @return array the html code of the page and the parameters with which sudo has been started, '' if it has not
     */
    private function call(
        string $folder,
        string $ip,
        array  $post,
        array  $session,
        string $output = self::OUTPUT_OK,
        int    $exit_code = 0
    ): array
    {
        $log = $folder . self::SUDO_LOG;
        file_put_contents($log, '');
        $request = json_encode([$ip, $post, $session]);
        $command = [PHP_BINARY, '-d', 'session.save_path=' . $folder, '-d', 'session.save_handler=files',
            '-r', self::CALL_CODE, '--', $request, $folder . self::PAGE];
        // the folder of the replacement is the only one in which a command is searched
        $env = [
            'PATH' => $folder . dirname(self::SUDO),
            'SUDO_LOG' => $log,
            'SUDO_OUTPUT' => $output,
            'SUDO_EXIT' => (string)$exit_code,
        ];
        $process = proc_open($command, [1 => ['pipe', 'w']], $pipes, $folder, $env);
        $html = (string)stream_get_contents($pipes[1]);
        fclose($pipes[1]);
        proc_close($process);
        return [$html, trim((string)file_get_contents($log))];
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
        copy(test_files::SERVER_ADMIN_SCRIPT, $folder . self::SCRIPT);
        file_put_contents($folder . self::UPDATE_SCRIPT, "#!/bin/sh\n");
        file_put_contents($folder . self::PHP, self::PHP_CODE);
        chmod($folder . self::UPDATE_SCRIPT, 0700);
        chmod($folder . self::PHP, 0700);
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
     * @return array true if the script has reported no error, the started php scripts each with the index.html of this
     *               moment, and the output of the script
     */
    private function call_script(string $folder, array $parameters, string $failing = ''): array
    {
        $log = $folder . self::PHP_LOG;
        file_put_contents($log, '');
        $command = [$this->command_path('bash'), $folder . self::SCRIPT, ...$parameters];
        // the folder of the replacement is the only one in which a command is searched
        $env = [
            'PATH' => $folder . dirname(self::PHP),
            'INDEX' => $folder . self::INDEX,
            'PHP_LOG' => $log,
            'PHP_FAILS' => $failing,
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
