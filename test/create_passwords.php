<?php

/*

    create_passwords.php - print random passwords with their bcrypt hash for the .env files
    --------------------

    usage: php test/create_passwords.php [<number of passwords, default 10>]

    prints one line per password: the password, a tab and its bcrypt hash, e.g.
    - the hash for SERVER_ADMIN_PW, SERVER_ADMIN_2_PW or SERVER_ADMIN_3_PW of the .env,
      which http/server_admin.php checks with password_verify
    - the password itself for ADMIN_PW or USER_PW, which the user setup hashes
    the passwords use letters and digits without the lookalikes 0, O, 1, l and I,
    so they contain no # (the .env readers cut a line there), no = and no quote
    (log docs/llm/dev-log/2026-12-14_password_script.md)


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

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('This script may only be run from the command line.');
}

// read the command line arguments once at the top (see docs/llm/coding.md)
$count_arg = $argv[1] ?? '';

const PW_CHARS = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz23456789';
// about 116 bits and within the 8 to 72 characters of user::set_password
const PW_LEN = 20;
const PW_COUNT_DEFAULT = 10;

$count = PW_COUNT_DEFAULT;
if ($count_arg !== '') {
    $count = filter_var($count_arg, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
}
if ($count === false) {
    fwrite(STDERR, 'the number of passwords "' . $count_arg . '" is not a positive integer, e.g. use 5' . "\n");
    exit(1);
}

$last_char = strlen(PW_CHARS) - 1;
for ($i = 0; $i < $count; $i++) {
    $pw = '';
    while (strlen($pw) < PW_LEN) {
        // random_int is cryptographically secure, unlike rand or mt_rand
        $pw .= PW_CHARS[random_int(0, $last_char)];
    }
    $hash = password_hash($pw, PASSWORD_BCRYPT);
    if (!password_verify($pw, $hash)) {
        fwrite(STDERR, 'the bcrypt hash ' . $hash . ' does not verify its password, so it is not printed' . "\n");
        exit(1);
    }
    echo $pw . "\t" . $hash . "\n";
}
