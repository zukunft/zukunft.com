<?php

/*

    test/php/utils/headless_browser.php - a browser without a screen that opens a page and returns the text of an element
    -----------------------------------

    the first browser found of LibreWolf, Firefox and chromium is used: LibreWolf and Firefox are
    driven by their remote control Marionette over a local socket, chromium dumps the page after
    the scripts have run (--dump-dom)

    $brw is the suggested var name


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

use Zukunft\ZukunftCom\main\php\shared\const\files;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\test\php\const\files as test_files;

class headless_browser
{

    // how a browser is driven
    const string MARIONETTE = 'marionette';
    const string DUMP_DOM = 'dump_dom';
    // the browsers in the order of use with the way they are driven
    const array BROWSERS = [
        'librewolf' => self::MARIONETTE,
        'firefox' => self::MARIONETTE,
        'chromium' => self::DUMP_DOM,
    ];
    // the settings of the temporary profile: Marionette on a free port, which the browser writes to the
    // file MARIONETTE_PORT_FILE of the profile, and no question of LibreWolf for english pages
    const string MARIONETTE_PREFS = 'user_pref("marionette.port", 0);' . "\n"
        . 'user_pref("privacy.spoof_english", 1);' . "\n";
    // the settings of the profile for a timer of the page that measures a script, because the protection against
    // fingerprinting of LibreWolf rounds performance.now() to 16.67 ms, e.g. for the recalc times (recalc_times.php)
    const string PRECISE_TIME_PREFS = 'user_pref("privacy.resistFingerprinting", false);' . "\n"
        . 'user_pref("privacy.reduceTimerPrecision", false);' . "\n";
    const string MARIONETTE_PORT_FILE = 'MarionetteActivePort';
    const string MARIONETTE_HOST = '127.0.0.1';
    // the seconds to wait for the start, an answer and the end of the browser
    const int TIMEOUT = 20;
    // the milliseconds that Marionette waits for a page or a script, below TIMEOUT, so that the browser
    // answers with an error before the socket ends the wait
    const int MARIONETTE_TIMEOUT = 10000;
    // the microseconds between two checks if the browser has started or ended
    const int POLL = 100000;
    // the time in milliseconds that chromium gives the page and its scripts before it dumps the page
    const int DUMP_TIME_BUDGET = 5000;
    // the page that Marionette opens between two pages, so that a page that differs only by the hash is loaded again
    const string BLANK = 'about:blank';
    // the time zone of every browser, so that a time of a page script e.g. the timestamp of "Download FX" is the same
    // on each machine and with each browser; LibreWolf reports UTC anyway, because it resists fingerprinting
    const string TIME_ZONE = 'TZ=UTC';

    // the browsers that have failed to start in this run, because each failed start may wait TIMEOUT
    private static array $failed = [];

    private string $cmd = '';
    private string $kind = '';
    private string $profile = '';
    private int $pid = 0;
    private bool $precise_time;
    // the socket of Marionette and the id of the last command
    private mixed $socket = null;
    private int $cmd_id = 0;

    /**
     * @param bool $precise_time true for a timer of the page that measures a script, false for the settings of the
     *                           other tests
     */
    function __construct(bool $precise_time = false)
    {
        $this->precise_time = $precise_time;
    }

    /**
     * @return bool true if a page script measures in real time with a precise timer, which only Marionette gives,
     *              because chromium dumps the page in a virtual time
     */
    function has_precise_time(): bool
    {
        return $this->precise_time and $this->kind == self::MARIONETTE;
    }

    /**
     * start the first browser that can be started, which for Marionette starts the browser with a temporary profile
     *
     * @param array $browsers the names of the browsers in the order of use with the way they are driven
     * @return string the name of the started browser e.g. librewolf or an empty string if none can be started
     */
    function start(array $browsers = self::BROWSERS): string
    {
        $result = '';
        foreach ($browsers as $name => $kind) {
            if ($result == '') {
                $cmd = trim(shell_exec('command -v ' . escapeshellarg($name)) ?? '');
                if ($cmd != '' and !in_array($cmd, self::$failed)) {
                    $this->cmd = $cmd;
                    $this->kind = $kind;
                    if ($kind != self::MARIONETTE or $this->start_marionette()) {
                        $result = $name;
                    } else {
                        // without the kind no test uses the browser that has not started
                        $this->stop();
                        $this->cmd = '';
                        $this->kind = '';
                        self::$failed[] = $cmd;
                    }
                }
            }
        }
        return $result;
    }

    /**
     * open the page and return the text of the element after the scripts of the page have created it
     *
     * @param string $url the url of the page e.g. file:///tmp/calculator_editor.html#autarky_formula
     * @param string $id the id of the element e.g. putMessage
     * @return string|null the text of the element or null if the page has no such element or the browser has failed
     */
    function text(string $url, string $id): ?string
    {
        $result = null;
        if ($this->kind == self::MARIONETTE) {
            $this->command('WebDriver:Navigate', ['url' => self::BLANK]);
            $this->command('WebDriver:Navigate', ['url' => $url]);
            // wait until the element exists, which a page script may create after the load
            $script = 'const id = arguments[0]; const done = arguments[arguments.length - 1];'
                . ' const wait = function () { const el = document.getElementById(id);'
                . ' if (el) { done(el.textContent); } else { setTimeout(wait, 50); } };'
                . ' wait();';
            $result = $this->command('WebDriver:ExecuteAsyncScript', ['script' => $script, 'args' => [$id]]);
        } elseif ($this->kind == self::DUMP_DOM) {
            $cmd = self::TIME_ZONE . ' ' . escapeshellarg($this->cmd) . ' --headless --disable-gpu --allow-file-access-from-files'
                . ' --virtual-time-budget=' . self::DUMP_TIME_BUDGET
                . ' --dump-dom ' . escapeshellarg($url) . ' 2>/dev/null';
            $dom = shell_exec($cmd) ?? '';
            $text = $this->element_text($dom, $id);
            if ($text !== null) {
                $result = html_entity_decode($text);
            }
        }
        return $result;
    }

    /**
     * the raw text of the first element whose only attribute is the id, up to the next closing tag;
     * a string search and not a regex, because a lazy regex over a large element hits the pcre backtrack limit
     *
     * @param string $dom the html of the page after its scripts have run
     * @param string $id the id of the element e.g. putMessage
     * @return string|null the text of the element still with its html entities or null if the page has no such element
     */
    function element_text(string $dom, string $id): ?string
    {
        $attr = ' id="' . $id . '">';
        $pos = 0;
        while (($found = strpos($dom, $attr, $pos)) !== false) {
            $tag_start = strrpos($dom, '<', $found - strlen($dom));
            $name = $tag_start === false ? '' : substr($dom, $tag_start + 1, $found - $tag_start - 1);
            if ($name != '' and ctype_lower($name)) {
                $start = $found + strlen($attr);
                $end = strpos($dom, '</', $start);
                return $end === false ? null : substr($dom, $start, $end - $start);
            }
            $pos = $found + 1;
        }
        return null;
    }

    /**
     * a copy of a page snapshot that loads the scripts, styles and images of this checkout instead of the ones of the pod
     * and the test scripts, because the load event of the page, which starts a case, waits for every file of the page,
     * so a slow pod would end a case before it has started
     *
     * @param string $html the html code of the page snapshot
     * @param string ...$scripts the paths of the scripts that act like a user in their order e.g. test_files::CALCULATOR_EDITOR_SCENARIOS
     * @return string the path of the copy in the temp folder, which the caller removes
     */
    function page_copy(string $html, string ...$scripts): string
    {
        $scripted = preg_replace('#src="[^"]*' . preg_quote(files::SCRIPT_PATH, '#') . '#',
            'src="file://' . files::RESOURCE_PATH . 'script' . DIRECTORY_SEPARATOR, $html);
        $local = preg_replace('#(src|href)="' . preg_quote(THIS_URL, '#') . '#', '$1="file://' . ROOT_PATH, $scripted);
        $tags = array_map(fn(string $script) => '<script src="file://' . $script . '"></script>', $scripts);
        $acted = str_replace('</body>', implode('', $tags) . '</body>', $local);
        $result = sys_get_temp_dir() . DIRECTORY_SEPARATOR . uniqid('headless_browser_page_') . test_files::HTML;
        file_put_contents($result, $acted);
        return $result;
    }

    /**
     * end the browser and remove its temporary profile
     */
    function stop(): void
    {
        if ($this->socket !== null) {
            $this->command('Marionette:Quit', []);
            fclose($this->socket);
            $this->socket = null;
        }
        $this->pid = 0;
        if ($this->profile != '') {
            // not only for the browser itself, because it may leave a process that cleans up the profile and would
            // write to the folder while it is removed
            $start = microtime(true);
            while ($this->is_in_command_line($this->profile) and microtime(true) - $start < self::TIMEOUT) {
                usleep(self::POLL);
            }
            $lib = new library();
            $lib->dir_remove($this->profile);
            $this->profile = '';
        }
    }

    /**
     * public only so that a unit test can check it without a browser
     *
     * @param string $text a part of a command line e.g. the path of the temporary profile
     * @return bool true if a running process has the text in its command line
     */
    function is_in_command_line(string $text): bool
    {
        $result = false;
        foreach (glob('/proc/[0-9]*/cmdline') as $file) {
            // without a warning, because a process can end between the list and the read
            $result = ($result or str_contains((string)@file_get_contents($file), $text));
        }
        return $result;
    }

    /**
     * start the browser with Marionette on a free port and open a session
     *
     * @return bool true if the session is open
     */
    private function start_marionette(): bool
    {
        $this->profile = sys_get_temp_dir() . DIRECTORY_SEPARATOR . uniqid('headless_browser_');
        mkdir($this->profile);
        file_put_contents($this->profile . DIRECTORY_SEPARATOR . 'user.js',
            self::MARIONETTE_PREFS . ($this->precise_time ? self::PRECISE_TIME_PREFS : ''));
        // the profile is also the home, because the home of www-data is not writable, so the browser would not start
        $cmd = self::TIME_ZONE . ' HOME=' . escapeshellarg($this->profile) . ' ' . escapeshellarg($this->cmd)
            . ' --headless --marionette --no-remote --profile '
            . escapeshellarg($this->profile) . ' > /dev/null 2>&1 & echo $!';
        $this->pid = (int)shell_exec($cmd);
        $port_file = $this->profile . DIRECTORY_SEPARATOR . self::MARIONETTE_PORT_FILE;
        $port = 0;
        $start = microtime(true);
        $is_running = true;
        while ($port == 0 and $is_running and microtime(true) - $start < self::TIMEOUT) {
            usleep(self::POLL);
            $is_running = file_exists('/proc/' . $this->pid);
            if (is_file($port_file)) {
                $port = (int)file_get_contents($port_file);
            }
        }
        if ($port > 0) {
            $socket = fsockopen(self::MARIONETTE_HOST, $port, $err_no, $err_txt, self::TIMEOUT);
            if ($socket !== false) {
                stream_set_timeout($socket, self::TIMEOUT);
                $this->socket = $socket;
                // the greeting of Marionette
                $this->read();
                $this->command('WebDriver:NewSession', ['capabilities' => (object)[]]);
                $this->command('WebDriver:SetTimeouts',
                    ['pageLoad' => self::MARIONETTE_TIMEOUT, 'script' => self::MARIONETTE_TIMEOUT]);
            }
        }
        return $this->socket !== null;
    }

    /**
     * send a command to Marionette and wait for its answer
     *
     * @param string $name the name of the command e.g. WebDriver:Navigate
     * @param array $par the parameters of the command
     * @return mixed the value of the answer or null if the command has failed
     */
    private function command(string $name, array $par): mixed
    {
        $this->cmd_id = $this->cmd_id + 1;
        $msg = json_encode([0, $this->cmd_id, $name, (object)$par]);
        fwrite($this->socket, strlen($msg) . ':' . $msg);
        // the answer is [1, id, error, result]; a late answer of an earlier command whose wait has ended is skipped
        $answer = $this->read();
        while ($answer != [] and $answer[1] != $this->cmd_id) {
            $answer = $this->read();
        }
        return $answer[3]['value'] ?? null;
    }

    /**
     * @return array the next message of Marionette, which starts with its length and a colon
     */
    private function read(): array
    {
        $len = '';
        $char = fgetc($this->socket);
        while ($char !== false and $char !== ':') {
            $len .= $char;
            $char = fgetc($this->socket);
        }
        $data = '';
        $part = '';
        // a closed socket or a timeout ends the read with the part read so far
        while ($part !== false and strlen($data) < (int)$len) {
            $part = fread($this->socket, (int)$len - strlen($data));
            $part = $part === '' ? false : $part;
            $data .= (string)$part;
        }
        return json_decode($data, true) ?? [];
    }

}
