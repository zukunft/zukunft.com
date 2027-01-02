#!/usr/bin/env php
<?php

/*

    bin/convert_v0.0.2.php - convert the 0.0.2 production database to a 0.0.3 import json
    ----------------------

    takes only the data of the real users, which are the users with a well-formed email and a password that are
    neither a signup bot nor a test account by the rules of the report: a word, triple, value, formula, formula
    assignment, source or ref is taken if a real user owns it, has added or changed it according to the change log
    or has an own version of it, and with it every word, triple, formula and source that it needs, whoever owns
    them; the report names each real user with its objects and each skipped object with the reason (the decisions
    are in docs/llm/dev-log/2026-12-18_v002_convert.md)

    1. create an empty MariaDB or MySQL database e.g. "CREATE DATABASE zukunft_v002;" and load the dump into it
       without the rows of the log tables, which are 98% of the dump:
       php bin/convert_v0.0.2.php --db=zukunft_v002 --user=root --load=/path/zukunft.gz
    2. write the users json, a data json of each user who has created an object e.g. zukunft_v0.0.2_data_timon.json,
       the csv and the report next to --out, but no data json of all users, because the import saves each object of
       a file as the user who imports it; so the admin imports the users json and then each user its data json, once
       in prod at the end of the upgrade by bin/import_v0.0.2.php (docs/llm/pending.md "upgrade from 0.0.2"); an
       object that the data json of several users has is owned by the first of them in the users json, which the
       report names if another user has created it:
       php bin/convert_v0.0.2.php --db=zukunft_v002 --user=root --out=/path/zukunft_v0.0.2.json
    3. or instead of 2. write the sample of the public users for the import test to src/test/resources/import/v002/:
       php bin/convert_v0.0.2.php --db=zukunft_v002 --user=root --sample
       --sample=4,997 takes the users with these ids, --sample without ids the users of the public emails e.g.
       timon@zukunft.com (convert_v002_sample::PUBLIC_EMAILS); the sample has only the objects that these users own,
       have changed or have an own version of and what their objects need, without the name of an owner; the users
       json has only the name, the zukunft.com email and the profile of these users, so a user without a zukunft.com
       email stops
       the sample; like in 2. each user who has created an object gets a data json (import_v002_files::data_file),
       which each database reset of the tests imports as this user (import_write_tests::run_v002_sample); no csv
       is written and the report only by --report=/path/report.md outside the repository, because they name other
       users

    the users json e.g. zukunft_v0.0.2_users.json has the name, the email, the profile (OLD_ADMIN_PROFILE_ID) and the
    created time of the real users,
    which is the earliest of the old dt, the last logoff and the first change log row, without the password,
    because the sha256 hash of 0.0.2 cannot be checked by the login of 0.0.3, so each user sets a new password by
    the password reset; it is a separate file that only the owner can read, because it holds personal
    data and because an admin imports it, while a data json does not create any user; the objects of a real user who
    is not in the users json are in the data json of the user with the same email, else of the user with the most
    contributions, which the report names; the csv e.g.
    zukunft_v0.0.2_filtered_users.csv lists each user with a login that is not in the users json with the name, the
    email and the reason, and only the owner can read it too

    the connection: --db, --user and --host with --port or --socket; the password is read from the environment var
    MYSQL_PWD; --include-user=4,997 and --exclude-user=63442 overrule the real user check by the user id;
    --report=/path/report.md, by default the json file name with .md; --timezone=Europe/Zurich is the time zone
    of the pod for the created time of the users, by default the php time zone of the machine that converts

    needs neither the database of the pod nor the start of the backend, only its consts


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

use Zukunft\ZukunftCom\main\php\cfg\const\def;
use Zukunft\ZukunftCom\main\php\cfg\const\files;
use Zukunft\ZukunftCom\main\php\cfg\const\paths;
use Zukunft\ZukunftCom\test\php\const\paths as test_paths;
use Zukunft\ZukunftCom\main\php\cfg\db\sql;
use Zukunft\ZukunftCom\main\php\cfg\import\import_v002_files;
use Zukunft\ZukunftCom\main\php\cfg\system\job_runner;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\enum\user_profiles;
use Zukunft\ZukunftCom\main\php\shared\types\formula_types;
use Zukunft\ZukunftCom\main\php\shared\types\ref_types;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\test\php\const\files as test_files;
use Zukunft\ZukunftCom\test\php\utils\convert_v002_sample;

// refuse to run via a web request, because the conversion may only be started from the command line
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('convert_v0.0.2.php can only be started from the command line' . PHP_EOL);
}

// no interactive debugging on the command line
global $debug;
$debug = 0;

// set the path const for the backend classes (mirrors bin/pod_check.php)
const ROOT_PATH = __DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR;
const PHP_PATH = ROOT_PATH . 'src' . DIRECTORY_SEPARATOR . 'main' . DIRECTORY_SEPARATOR . 'php' . DIRECTORY_SEPARATOR;
include_once PHP_PATH . 'init.php';
include_once paths::MODEL_SYSTEM . 'job_runner.php';
include_once paths::MODEL_IMPORT . 'import_v002_files.php';

// set the path const for the test code to write the sample of the public users (mirrors bin/pod_check.php)
const TEST_PATH = paths::SRC . 'test' . DIRECTORY_SEPARATOR;
const TEST_PHP_PATH = TEST_PATH . 'php' . DIRECTORY_SEPARATOR;
const TEST_CONST_PATH = TEST_PHP_PATH . 'const' . DIRECTORY_SEPARATOR;
include_once TEST_CONST_PATH . 'paths.php';
include_once test_paths::CONST . 'files.php';
include_once test_paths::UTILS . 'convert_v002_sample.php';

/**
 * the conversion of the 0.0.2 database to a 0.0.3 import json limited to the data of the real users
 * the table and field names of the 0.0.2 database are used as they are, because the code has no consts for them
 * suggested var name: $cnv
 */
class convert_v002
{

    // the command line options
    const string OPT_DB = 'db';
    const string OPT_USER = 'user';
    const string OPT_HOST = 'host';
    const string OPT_PORT = 'port';
    const string OPT_SOCKET = 'socket';
    const string OPT_LOAD = 'load';
    const string OPT_OUT = 'out';
    const string OPT_REPORT = 'report';
    const string OPT_INCLUDE = 'include-user';
    const string OPT_EXCLUDE = 'exclude-user';
    const string OPT_TIMEZONE = 'timezone';
    const string OPT_SAMPLE = 'sample';
    const array OPTIONS = [
        self::OPT_DB, self::OPT_USER, self::OPT_HOST, self::OPT_PORT, self::OPT_SOCKET, self::OPT_LOAD,
        self::OPT_OUT, self::OPT_REPORT, self::OPT_INCLUDE, self::OPT_EXCLUDE, self::OPT_TIMEZONE
    ];
    // the options whose value may be left out e.g. --sample for the users of the public emails
    const array OPTIONS_OPTIONAL = [self::OPT_SAMPLE];
    const string USAGE = 'usage: php bin/convert_v0.0.2.php --db=<database> [--user= --host= --port= --socket=]'
    . ' [--load=<dump file>] [--out=<json file> --report=<md file> --include-user=<ids> --exclude-user=<ids>'
    . ' --timezone=<e.g. Europe/Zurich>] [--sample[=<user ids>] instead of --out]';
    const string PASSWORD_ENV = 'MYSQL_PWD';
    const string OS_USER_ENV = 'USER';
    const string HOST_DEFAULT = 'localhost';
    const string PORT_DEFAULT = '3306';
    const string CHARSET = 'utf8mb4';
    const string REPORT_EXT = '.md';
    // the users json next to --out, which names the data json of each user too (import_v002_files::data_file)
    const string USERS_EXT = import_v002_files::USERS_END;
    const string FILTERED_EXT = '_filtered_users.csv';
    const array FILTERED_HEADER = ['user_id', 'user_name', 'email', 'why'];
    // the users json and the filtered users csv hold personal data, so only the owner may read them
    const int PRIVATE_FILE_MODE = 0600;

    // the rules that mark a user with an email and a password as a signup bot or a test account
    const string BOT_LINK = '/https?:|www\.|t\.me\/|[\r\n]/i';
    // e.g. "NARETGR1400065NEYRTHYT"
    const string BOT_SERIAL = '/[A-Z]{4,}\d{5,}[A-Z]{4,}/';
    // e.g. "yhDqCwyJkEhWrXpVCuAEtU", which changes the case at least five times, but not "FuturistMMXXII"
    const string BOT_LETTERS = '/^[A-Za-z]+$/';
    const string BOT_CASE_CHANGE = '/(?<=[a-z])[A-Z]|(?<=[A-Z])[a-z]/';
    const int BOT_CASE_CHANGES = 5;
    // "test", "test2" or "Test3"
    const string TEST_NAME = '/^test\d*$/i';
    // the mail domains that only signup bots have used in the 0.0.2 database e.g. "nmpoytwqdm@testform.xyz"
    const array BOT_DOMAINS = [
        'testform.xyz', 'checkyourform.xyz', 'forms-checker.online', 'immenseignite.info', 'prostpro.fun',
        'triol.site', 'bubuk.site', 'onet.eu', '1ti.ru', 'acetylcholgh.ru', 'twzhhq.com'
    ];
    // gmail ignores the dots and the tag after the plus, which bots use to create many accounts for one inbox
    const array GMAIL_DOMAINS = ['gmail.com', 'googlemail.com'];
    const string GMAIL_CHARS = '/^[a-z0-9.]+$/i';
    const string GMAIL_TAG = '+';
    const int GMAIL_DOTS = 3;
    // the email domains that cannot get a mail e.g. "t@t.t", "asdf@asdf.asdf" or "rs@test.com"
    const array PLACEHOLDER_DOMAINS = ['test.com', 'example.com', 'example.org', 'example.net'];
    const array PLACEHOLDER_TLDS = ['test', 'tst', 'example', 'invalid', 'localhost', 'local'];
    const int TLD_MIN_LEN = 2;
    const string EMAIL_SIGN = '@';
    const string DOT = '.';

    // the old user fields with the times as unix time, which does not depend on the time zone of the session
    const string USER_FIELDS = 'user_id, user_name, email, password, first_name, last_name, user_profile_id, '
    . 'UNIX_TIMESTAMP(dt) ' . sql::AS . ' dt_time, UNIX_TIMESTAMP(last_logoff) ' . sql::AS . ' logoff_time';
    // the old admin stays admin, so that the import does not lower the profile of an existing admin of the same name
    // and email; every other user gets the email profile, because the import gives a new user without profile the
    // ip profile, whose changes a pod can block; 0.0.2 has not checked any email, but a user without
    // password can log in only by the password reset to this email
    const int OLD_ADMIN_PROFILE_ID = 2;
    // the created time of a user is the earliest of these times, because the old field dt is changed with each
    // update of the user row e.g. to 2023 for the user who has started in 2018
    const array FIRST_TIME_TABLES = ['changes', 'change_links'];
    const string FIRST_TIME = 'UNIX_TIMESTAMP(MIN(change_time))';

    // the dump rows of these tables are not loaded, because they are neither data nor the change log of the data
    const array SKIP_DATA_TABLES = ['sys_log', 'sys_script_times', 'calc_and_cleanup_tasks'];
    const string DUMP_COMMENT = '--';
    const string DUMP_PROGRESS = '-- Dumping data for table';
    // the number of characters of a failed dump statement that are shown
    const int SHOW_CHARS = 200;

    // the kinds of the converted objects
    const string WORD = 'word';
    const string TRIPLE = 'triple';
    const string VALUE = 'value';
    const string FORMULA = 'formula';
    const string SOURCE = 'source';
    const string LINK = 'formula assignment';
    const string REF = 'ref';
    // the old table and its id field of each kind
    const array TABLES = [
        self::WORD => ['words', 'word_id'],
        self::TRIPLE => ['word_links', 'word_link_id'],
        self::VALUE => ['values', 'value_id'],
        self::FORMULA => ['formulas', 'formula_id'],
        self::SOURCE => ['sources', 'source_id'],
        self::LINK => ['formula_links', 'formula_link_id'],
        self::REF => ['refs', 'ref_id'],
    ];
    // the old sandbox table of each kind, its id field and its fields that overwrite a field of the standard row
    const array USER_TABLES = [
        self::WORD => ['user_words', 'word_id', [
            'word_name' => 'word_name', 'plural' => 'plural', 'description' => 'description',
            'word_type_id' => 'word_type_id']],
        self::TRIPLE => ['user_word_links', 'word_link_id', ['name' => 'name', 'description' => 'description']],
        self::VALUE => ['user_values', 'value_id', ['user_value' => 'word_value', 'source_id' => 'source_id']],
        self::FORMULA => ['user_formulas', 'formula_id', [
            'formula_name' => 'formula_name', 'formula_text' => 'formula_text', 'description' => 'description',
            'formula_type_id' => 'formula_type_id']],
        self::SOURCE => ['user_sources', 'source_id', [
            'source_name' => 'source_name', 'url' => 'url', 'comment' => 'comment']],
    ];
    // the old type and link tables with their id field
    const array LIST_TABLES = [
        'phrase_groups' => 'phrase_group_id',
        'value_phrase_links' => 'value_phrase_link_id',
        'verbs' => 'verb_id',
        'word_types' => 'word_type_id',
        'formula_types' => 'formula_type_id',
        'ref_types' => 'ref_type_id',
    ];
    // the old tables of the real users that are only counted in the report, because 0.0.3 has no such objects
    const array NOT_CONVERTED_TABLES = [
        'views', 'view_components', 'view_component_links', 'user_views', 'user_view_components',
        'user_view_component_links', 'user_formula_links'
    ];

    // why an object is taken
    const string BY_OWNER = 'owned by a real user';
    const string BY_LOG = 'added or changed by a real user';
    const string BY_USER_ROW = 'own version of a real user';
    const string BY_FORMULA = 'assignment without owner of a taken formula';
    const string BY_NEED = 'needed by a taken object';
    const array REASONS = [self::BY_OWNER, self::BY_LOG, self::BY_USER_ROW, self::BY_FORMULA, self::BY_NEED];

    // the old field log tables and the kind of the changed row
    const array FIELD_LOG_KINDS = [
        'words' => self::WORD, 'user_words' => self::WORD,
        'word_links' => self::TRIPLE, 'user_word_links' => self::TRIPLE,
        'values' => self::VALUE, 'value' => self::VALUE, 'user_values' => self::VALUE, 'user_value' => self::VALUE,
        'formulas' => self::FORMULA, 'user_formulas' => self::FORMULA,
        'sources' => self::SOURCE, 'user_sources' => self::SOURCE,
    ];
    // a change of the default view of a word is the click on a view and not a change of the data
    const string FIELD_LOG_SKIP = 'view_id';
    // the old link log tables and the kind of the changed row
    const array LINK_LOG_KINDS = [
        'word_links' => self::TRIPLE, 'user_word_links' => self::TRIPLE,
        'values' => self::VALUE, 'value_word_links' => self::VALUE, 'value_phrase_links' => self::VALUE,
        'formula_word_links' => self::LINK, 'formula_links' => self::LINK, 'user_formula_links' => self::LINK,
        'refs' => self::REF,
    ];
    // the link log table whose row id is the id of the link of the value and not the id of the value
    const string VALUE_PHRASE_LINKS = 'value_phrase_links';
    // the old change actions that add or change a row
    const array LOG_ACTIONS = ['add', 'update'];

    // the old word type code ids of a normal word, which loses no type in the conversion
    const array NORMAL_WORD_TYPES = ['default', 'wrd_type_default'];
    // the old word type code ids of a formula word (drop_formula_words)
    const array FORMULA_WORD_TYPES = ['formula_link', 'wrd_type_formula_link'];
    const array FORMULA_TYPES = [
        'default' => formula_types::CALC,
        'time_next' => formula_types::NEXT,
        'time_prior' => formula_types::PREV,
        'time_this' => formula_types::THIS,
    ];
    const array REF_TYPES = [
        'ref_wikipedia' => ref_types::WIKIPEDIA,
        'ref_wikidata' => ref_types::WIKIDATA,
    ];

    // the parts of an old formula text that link to a word, a formula or a verb e.g. {t6}
    const string FORMULA_PART = '/\{([tfl])(\d+)}/';
    const string PART_WORD = 't';
    const string PART_FORMULA = 'f';
    const string PART_VERB = 'l';
    const string ADJACENT_PARTS = '}{';
    const string SPACED_PARTS = '} {';
    // the sign that each expression has
    const string EXPRESSION_SIGN = '=';
    // the 0.0.3 formula types whose formula is part of the system data (files::TIME_FILE) with the old name e.g.
    // "prior", so a formula of such a type is not converted, but used by its name
    const array SYSTEM_FORMULA_TYPES = [formula_types::THIS, formula_types::NEXT, formula_types::PREV];
    // the old verb that is not a verb
    const int VERB_NOT_SET = 0;
    // added to a formula name that is the name of another term (docs/llm/json_structure.md)
    const string FORMULA_SUFFIX = ' formula';
    // the bytes that MySQL latin1 maps to a control character, because Windows-1252 has no character for them
    const array LATIN1_CONTROL_BYTES = [0x81, 0x8D, 0x8F, 0x90, 0x9D];
    const string JSON_DESCRIPTION = 'the data of the real users of the zukunft.com 0.0.2 database';
    const string JSON_USERS_DESCRIPTION = 'the real users of the zukunft.com 0.0.2 database without the password,'
    . ' which each user sets again by the password reset';
    // the number of owners that are listed in the report
    const int REPORT_OWNERS = 20;
    // the number of characters of a user name that the report shows, because a spam name may be a long text
    const int REPORT_NAME_CHARS = 60;
    // the date part of a json time e.g. 2018-01-18 of 2018-01-18T09:12:00+00:00
    const int DATE_CHARS = 10;

    private PDO $pdo;
    private DateTimeZone $tz;    // the time zone of the pod in which the created time of the users is written
    private array $usr = [];     // the real users: user id => user row
    private array $usr_nam = []; // the name of every user to name the owners in the report
    private array $bot = [];     // the users with an email and a password that are no real users: id => [row, why]
    private array $usr_file = []; // the ids of the real users in the users json
    private array $filtered = []; // the users with a login that are not in the users json: id => [row, why]
    private array $first = [];   // the earliest known time of each real user as unix time
    private array $row = [];     // the old rows: kind => id => row
    private array $lst = [];     // the old type and link rows: table => id => row
    private array $usr_row = []; // the own versions of the real users: kind => id => user id => row
    private array $sel = [];     // the taken objects: kind => id => why
    private array $by = [];      // the real user who has created a taken object, if not only needed: kind => id => id
    private array $imp_first = []; // the user of the users json who imports an object first: kind => id => user id
    private bool $is_sample = false; // true to write only the sample of the users of --sample
    private array $skp = [];     // the skipped objects: kind => id => why
    private array $nam = [];     // the names in the json: kind => id => name
    private array $key = [];     // the id of a triple or a formula assignment by its linked ids: kind => key => id
    private array $log = [];     // the number of change log rows of each real user
    private int $log_gone = 0;   // the number of change log rows of the real users whose row no longer exists
    private array $cnt = [];     // the number of rows of the real users that are not converted: table => count
    private array $lat = [];     // the MySQL latin1 byte of each character to repair a twice encoded text
    private array $rep = [];     // the problems for the report


    /*
     * run
     */

    /**
     * load the dump, write the json or both as the command line options say
     * @param array $opt the command line options
     * @return int the exit code of the script
     */
    function run(array $opt): int
    {
        $result = ($this->has_task($opt) and $this->set_time_zone($opt) and $this->connect($opt));
        if ($result and array_key_exists(self::OPT_LOAD, $opt)) {
            $result = $this->load_dump($opt[self::OPT_DB], $opt[self::OPT_LOAD]);
        }
        $this->is_sample = array_key_exists(self::OPT_SAMPLE, $opt);
        if ($result and (array_key_exists(self::OPT_OUT, $opt) or $this->is_sample)) {
            $result = $this->convert($opt);
        }
        $exit_code = job_runner::EXIT_ERROR;
        if ($result) {
            $exit_code = job_runner::EXIT_OK;
        }
        return $exit_code;
    }

    /**
     * @param array $opt the command line options
     * @return bool true if the database and a step is given, otherwise the usage is written to the error output
     */
    private function has_task(array $opt): bool
    {
        $has_db = (($opt[self::OPT_DB] ?? '') != '');
        $has_step = (array_key_exists(self::OPT_LOAD, $opt) or array_key_exists(self::OPT_OUT, $opt)
            or array_key_exists(self::OPT_SAMPLE, $opt));
        $result = ($has_db and $has_step);
        if (!$result) {
            $result = $this->fail(self::USAGE);
        }
        return $result;
    }

    /**
     * set the time zone of the pod, because the 0.0.3 import writes the created time of a user as it is in the json
     * without the offset, so the time must be in the time zone that php uses on the pod
     * @param array $opt the command line options with the time zone or without it to use the php time zone of this
     *                   machine, which is the one of the pod if the conversion runs on the pod
     * @return bool true if the time zone is known, otherwise the reason is written to the error output
     */
    private function set_time_zone(array $opt): bool
    {
        $tz_name = $opt[self::OPT_TIMEZONE] ?? date_default_timezone_get();
        $result = in_array($tz_name, DateTimeZone::listIdentifiers());
        if ($result) {
            $this->tz = new DateTimeZone($tz_name);
        } else {
            $this->fail('the time zone ' . $tz_name . ' is unknown, use a name like Europe/Zurich or UTC');
        }
        return $result;
    }

    /**
     * open the connection to the database that has or gets the 0.0.2 dump
     * @param array $opt the command line options with the database name and the connection
     * @return bool true if the connection is open, otherwise the reason is written to the error output
     */
    private function connect(array $opt): bool
    {
        $dsn = 'mysql:dbname=' . $opt[self::OPT_DB] . ';charset=' . self::CHARSET;
        if (array_key_exists(self::OPT_SOCKET, $opt)) {
            $dsn .= ';unix_socket=' . $opt[self::OPT_SOCKET];
        } else {
            $dsn .= ';host=' . ($opt[self::OPT_HOST] ?? self::HOST_DEFAULT);
            $dsn .= ';port=' . ($opt[self::OPT_PORT] ?? self::PORT_DEFAULT);
        }
        $db_usr = $opt[self::OPT_USER] ?? (string)getenv(self::OS_USER_ENV);
        // the numbers as the database writes them, so that a value keeps all its digits
        $pdo_opt = [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_STRINGIFY_FETCHES => true];
        $result = true;
        try {
            $this->pdo = new PDO($dsn, $db_usr, (string)getenv(self::PASSWORD_ENV), $pdo_opt);
        } catch (PDOException $e) {
            $result = $this->fail('the connection to ' . $dsn . ' has failed: ' . $e->getMessage());
        }
        return $result;
    }


    /*
     * load
     */

    /**
     * load the mysqldump into the empty database, but without the rows of the log tables
     * @param string $db_name the name of the database, which must not have a table yet
     * @param string $file the mysqldump, which may be gzip compressed
     * @return bool true if every statement of the dump has been executed
     */
    private function load_dump(string $db_name, string $file): bool
    {
        $result = $this->is_empty_database($db_name);
        if ($result and !is_readable($file)) {
            $result = $this->fail('the dump ' . $file . ' cannot be read');
        }
        $dmp = false;
        if ($result) {
            $dmp = gzopen($file, 'rb');
        }
        if ($dmp !== false) {
            $result = $this->load_dump_lines($dmp);
            gzclose($dmp);
        } elseif ($result) {
            $result = $this->fail('the dump ' . $file . ' cannot be opened');
        }
        return $result;
    }

    /**
     * @param string $db_name the name of the database that should get the dump
     * @return bool true if the database has no table, because the dump drops and creates its tables
     */
    private function is_empty_database(string $db_name): bool
    {
        $sql = sql::SELECT . ' table_name ' . sql::FROM . ' information_schema.tables';
        $rows = $this->rows($sql . ' ' . sql::WHERE . ' table_schema = ?', [$db_name]);
        $result = ($rows === []);
        if (is_array($rows) and !$result) {
            $result = $this->fail('the dump is only loaded into an empty database, because it drops and creates its'
                . ' tables, but ' . $db_name . ' has ' . count($rows) . ' tables');
        }
        return $result;
    }

    /**
     * execute the statements of the dump one by one, because a statement can have more than one line
     * @param resource $dmp the open dump file
     * @return bool true if no statement has failed
     */
    private function load_dump_lines($dmp): bool
    {
        $sql_txt = '';
        $err_cnt = 0;
        while (($line = gzgets($dmp)) !== false) {
            $this->show_dump_progress($line);
            if ($this->is_dump_sql($line)) {
                $sql_txt .= $line;
                if (str_ends_with(rtrim($line), sql::SEP)) {
                    $err_cnt += $this->execute_dump_sql($sql_txt);
                    $sql_txt = '';
                }
            }
        }
        $result = ($err_cnt == 0);
        if (!$result) {
            $this->fail($err_cnt . ' statements of the dump have failed');
        }
        return $result;
    }

    /**
     * name the table whose rows are loaded next, because loading the dump takes some minutes
     * @param string $line one line of the dump
     */
    private function show_dump_progress(string $line): void
    {
        if (str_starts_with($line, self::DUMP_PROGRESS)) {
            echo trim($line) . PHP_EOL;
        }
    }

    /**
     * @param string $line one line of the dump
     * @return bool true if the line is part of a statement that is loaded
     */
    private function is_dump_sql(string $line): bool
    {
        $txt = trim($line);
        $result = ($txt != '' and !str_starts_with($txt, self::DUMP_COMMENT));
        foreach (self::SKIP_DATA_TABLES as $tbl) {
            if (str_starts_with($line, sql::INSERT . ' ' . sql::INTO . ' `' . $tbl . '`')) {
                $result = false;
            }
        }
        return $result;
    }

    /**
     * @param string $sql_txt one complete statement of the dump
     * @return int 1 if the statement has failed, which is written to the error output, otherwise 0
     */
    private function execute_dump_sql(string $sql_txt): int
    {
        $result = 0;
        try {
            $this->pdo->exec($sql_txt);
        } catch (PDOException $e) {
            $this->fail('the dump statement ' . mb_substr($sql_txt, 0, self::SHOW_CHARS) . ' ... has failed: '
                . $e->getMessage());
            $result = 1;
        }
        return $result;
    }


    /*
     * convert
     */

    /**
     * select the objects of the real users and write them as json together with the report
     * @param array $opt the command line options with the json file and the user overrules
     * @return bool true if the json and the report have been written
     */
    private function convert(array $opt): bool
    {
        $result = ($this->load_users($opt) and $this->load_first_times() and $this->load_rows()
            and $this->load_user_rows());
        if ($result) {
            $this->apply_user_rows();
            $this->select_by_owner();
            $result = $this->select_by_log();
        }
        if ($result) {
            $this->select_by_user_rows();
            $this->take_needed();
            $this->drop_formula_words();
            $this->set_names();
        }
        if ($result and $this->is_sample) {
            $result = $this->write_sample($opt, $this->json());
        } elseif ($result) {
            $result = $this->write($opt, $this->json());
        }
        return $result;
    }

    /**
     * load the real users and the names of all users
     * @param array $opt the command line options with the user ids that overrule the real user check
     * @return bool true if at least one real user has been found
     */
    private function load_users(array $opt): bool
    {
        $inc = $this->id_list($opt[self::OPT_INCLUDE] ?? '');
        $exc = $this->id_list($opt[self::OPT_EXCLUDE] ?? '');
        $rows = $this->rows(sql::SELECT . ' ' . self::USER_FIELDS . ' ' . sql::FROM . ' users');
        foreach ($rows ?: [] as $row) {
            $usr_id = (int)$row['user_id'];
            $this->usr_nam[$usr_id] = $row['user_name'];
            $why = $this->has_login($row) ? $this->bot_reason($row) : '';
            if ($why != '' and !in_array($usr_id, $inc)) {
                $this->bot[$usr_id] = [$row, $why];
            }
            if ($this->is_real_user($row, $why, $inc, $exc)) {
                $this->usr[$usr_id] = $row;
            } elseif ($this->has_login($row)) {
                $this->filtered[$usr_id] = [$row, $this->bot[$usr_id][1] ?? 'is excluded by --' . self::OPT_EXCLUDE];
            }
        }
        ksort($this->usr);
        ksort($this->bot);
        $result = ($rows !== false);
        if ($result and $this->is_sample) {
            $result = $this->set_sample_users(array_column($rows, null, 'user_id'), (string)$opt[self::OPT_SAMPLE]);
        } elseif ($result and $this->usr == []) {
            $result = $this->fail('the database has no real user');
        }
        return $result;
    }

    /**
     * replace the real users with the users of the sample, because only their objects are written
     * @param array $usr_rows the old rows of all users by user id
     * @param string $ids_txt the user ids of --sample or an empty string for the users of the public emails
     * @return bool true if each given user exists and each user of the sample has a zukunft.com email
     */
    private function set_sample_users(array $usr_rows, string $ids_txt): bool
    {
        $smp = new convert_v002_sample();
        $ids = $this->id_list($ids_txt);
        $this->usr = $smp->users($usr_rows, $ids);
        ksort($this->usr);
        $mis = $smp->missing($this->usr, $ids);
        $result = true;
        if ($ids != [] and $mis != []) {
            $result = $this->fail('the users ' . implode(', ', $mis) . ' of --' . self::OPT_SAMPLE . ' do not exist');
        } elseif ($this->usr == []) {
            $result = $this->fail('the sample has no user, because no user has one of the emails '
                . implode(', ', convert_v002_sample::PUBLIC_EMAILS));
        } elseif ($mis != []) {
            echo 'the sample is without ' . implode(', ', $mis) . ', because no user has this email' . PHP_EOL;
        }
        foreach ($this->usr as $usr_id => $row) {
            if (!$smp->has_public_email($row)) {
                $result = $this->fail('the user ' . $usr_id . ' is not written to the sample, because the email '
                    . trim((string)$row['email']) . ' is not a zukunft.com email, which the sample may publish');
            }
        }
        return $result;
    }

    /**
     * set the earliest known time of each real user, which is the signup or a time close to it
     * @return bool true if the change log tables have been read
     */
    private function load_first_times(): bool
    {
        $usr_ids = array_keys($this->usr);
        $par_lst = implode(',', array_fill(0, count($usr_ids), '?'));
        foreach ($this->usr as $usr_id => $row) {
            $this->add_first_time($usr_id, $row['dt_time'], $row['logoff_time']);
        }
        $result = true;
        foreach (self::FIRST_TIME_TABLES as $tbl) {
            $rows = $this->rows(sql::SELECT . ' user_id, ' . self::FIRST_TIME . ' ' . sql::AS . ' first_time '
                . sql::FROM . ' ' . $tbl . ' ' . sql::WHERE . ' user_id ' . sql::IN . ' (' . $par_lst . ') '
                . sql::GROUP_BY . ' user_id', $usr_ids);
            $result = ($result and $rows !== false);
            foreach ($rows ?: [] as $row) {
                $this->add_first_time((int)$row['user_id'], $row['first_time']);
            }
        }
        return $result;
    }

    /**
     * @param int $usr_id the id of the real user
     * @param string|null ...$times unix times of the user, of which null or a zero time e.g. of 0000-00-00 is none
     */
    private function add_first_time(int $usr_id, ?string ...$times): void
    {
        foreach ($times as $time) {
            if ((int)$time > 0) {
                $this->first[$usr_id] = min($this->first[$usr_id] ?? (int)$time, (int)$time);
            }
        }
    }

    /**
     * @param array $row the old user row
     * @param string $why why the user is a signup bot or a test account or an empty string
     * @param array $inc the ids of the users that are real users in any case
     * @param array $exc the ids of the users that are never real users
     * @return bool true if the user has a well-formed email and a password and is no bot or is overruled to be a
     *              real user
     */
    private function is_real_user(array $row, string $why, array $inc, array $exc): bool
    {
        $usr_id = (int)$row['user_id'];
        $result = ($this->has_login($row) and $why == '');
        if (in_array($usr_id, $inc)) {
            $result = true;
        }
        if (in_array($usr_id, $exc)) {
            $result = false;
        }
        return $result;
    }

    /**
     * @param array $row the old user row
     * @return bool true if the user has a well-formed email and a password, so has been able to log in
     */
    private function has_login(array $row): bool
    {
        $has_email = (filter_var(trim($row['email'] ?? ''), FILTER_VALIDATE_EMAIL) !== false);
        return ($has_email and ($row['password'] ?? '') != '');
    }

    /**
     * @param array $row the old row of a user with a well-formed email and a password
     * @return string why the user is a signup bot or a test account or an empty string if it may be a real user
     */
    private function bot_reason(array $row): string
    {
        $result = $this->bot_name_reason(trim((string)$row['user_name']));
        if ($result == '') {
            $result = $this->bot_email_reason(strtolower(trim((string)$row['email'])));
        }
        return $result;
    }

    /**
     * @param string $nam the user name
     * @return string why the name is the one of a signup bot or a test account or an empty string
     */
    private function bot_name_reason(string $nam): string
    {
        $result = '';
        if (preg_match(self::BOT_LINK, $nam)) {
            $result = 'has a link or a line break in the name';
        } elseif (preg_match(self::BOT_SERIAL, $nam)) {
            $result = 'has a generated name with a serial number';
        } elseif (preg_match(self::BOT_LETTERS, $nam)
            and preg_match_all(self::BOT_CASE_CHANGE, $nam) >= self::BOT_CASE_CHANGES) {
            $result = 'has a generated name of randomly mixed upper and lower case letters';
        } elseif (preg_match(self::TEST_NAME, $nam)) {
            $result = 'is a test account';
        }
        return $result;
    }

    /**
     * @param string $eml the well-formed email in lower case
     * @return string why the email is the one of a signup bot or cannot get a mail or an empty string
     */
    private function bot_email_reason(string $eml): string
    {
        $pos = strrpos($eml, self::EMAIL_SIGN);
        $dom = substr($eml, $pos + 1);
        $result = '';
        if (in_array($dom, self::BOT_DOMAINS)) {
            $result = 'uses the mail domain ' . $dom . ', which only signup bots have used';
        } elseif (in_array($dom, self::GMAIL_DOMAINS)) {
            $result = $this->gmail_reason(explode(self::GMAIL_TAG, substr($eml, 0, $pos))[0]);
        } elseif ($this->is_placeholder_domain($dom)) {
            $result = 'has the placeholder email domain ' . $dom;
        }
        return $result;
    }

    /**
     * @param string $loc the part of a gmail address before the @ and the tag
     * @return string why the gmail address is the one of a signup bot or an empty string
     */
    private function gmail_reason(string $loc): string
    {
        $result = '';
        if (!preg_match(self::GMAIL_CHARS, $loc)) {
            $result = 'has a gmail address with characters that gmail does not allow';
        } elseif (substr_count($loc, self::DOT) >= self::GMAIL_DOTS) {
            $result = 'has ' . substr_count($loc, self::DOT) . ' dots in a gmail address, which gmail ignores, so that'
                . ' one inbox gets many accounts';
        }
        return $result;
    }

    /**
     * @param string $dom the domain of a well-formed email, which has at least one dot
     * @return bool true if no mail can be sent to the domain e.g. "t.t", "asdf.asdf" or "test.com"
     */
    private function is_placeholder_domain(string $dom): bool
    {
        $lbl = explode(self::DOT, $dom);
        $tld = $lbl[count($lbl) - 1];
        $before = $lbl[count($lbl) - 2] ?? '';
        return (in_array($dom, self::PLACEHOLDER_DOMAINS) or in_array($tld, self::PLACEHOLDER_TLDS)
            or strlen($tld) < self::TLD_MIN_LEN or $before == $tld);
    }

    /**
     * load the rows of the converted objects, their types and links and the key of the link objects
     * @return bool true if every table has been read
     */
    private function load_rows(): bool
    {
        $result = true;
        foreach (self::TABLES as $knd => [$tbl, $id_fld]) {
            $rows = $this->table_rows($tbl, $id_fld);
            $result = ($result and $rows !== false);
            $this->row[$knd] = $rows ?: [];
        }
        foreach (self::LIST_TABLES as $tbl => $id_fld) {
            $rows = $this->table_rows($tbl, $id_fld);
            $result = ($result and $rows !== false);
            $this->lst[$tbl] = $rows ?: [];
        }
        foreach ($this->row[self::TRIPLE] as $id => $row) {
            $this->row[self::TRIPLE][$id] = $this->turned_triple($row);
            $trp_key = $this->triple_key($row['from_phrase_id'], $row['verb_id'], $row['to_phrase_id']);
            $this->key[self::TRIPLE][$trp_key] = $id;
        }
        foreach ($this->row[self::LINK] as $id => $row) {
            $this->key[self::LINK][$this->link_key($row['formula_id'], $row['phrase_id'])] = $id;
        }
        return $result;
    }

    /**
     * load the own versions of the real users that change at least one field and count the not converted rows
     * @return bool true if every table has been read
     */
    private function load_user_rows(): bool
    {
        $usr_ids = array_keys($this->usr);
        $result = true;
        foreach (self::USER_TABLES as $knd => [$tbl, $id_fld, $flds]) {
            $rows = $this->table_rows($tbl, '', $usr_ids);
            $result = ($result and $rows !== false);
            foreach ($rows ?: [] as $row) {
                if ($this->has_own_data($row, $flds)) {
                    $this->usr_row[$knd][(int)$row[$id_fld]][(int)$row['user_id']] = $row;
                } else {
                    $this->cnt[$tbl] = ($this->cnt[$tbl] ?? 0) + 1;
                }
            }
        }
        foreach (self::NOT_CONVERTED_TABLES as $tbl) {
            $rows = $this->table_rows($tbl, '', $usr_ids);
            $result = ($result and $rows !== false);
            $this->cnt[$tbl] = count($rows ?: []);
        }
        return $result;
    }

    /**
     * @param array $row the row of an old sandbox table
     * @param array $flds the fields of the sandbox row that overwrite a field of the standard row
     * @return bool true if the row is not an exclusion and sets at least one of the fields
     */
    private function has_own_data(array $row, array $flds): bool
    {
        $has_field = false;
        foreach (array_keys($flds) as $fld) {
            if ($row[$fld] !== null) {
                $has_field = true;
            }
        }
        $result = ($has_field and !$this->is_excluded($row));
        return $result;
    }

    /**
     * use the own version of a real user for each object whose owner is not a real user
     * the version of the real user with the lowest id is used, if several real users have one
     */
    private function apply_user_rows(): void
    {
        foreach ($this->usr_row as $knd => $rows) {
            foreach ($rows as $id => $own) {
                $row = $this->row[$knd][$id] ?? [];
                if ($row != [] and !$this->is_real_owner($row)) {
                    ksort($own);
                    $usr_id = array_key_first($own);
                    $this->row[$knd][$id] = $this->with_user_row($knd, $row, $own[$usr_id]);
                    $this->report_several_versions($knd, $id, $own);
                }
            }
        }
    }

    /**
     * @param string $knd the kind of the object
     * @param array $row the standard row of the object
     * @param array $own the own version of the real user
     * @return array the standard row with each field that the real user has set
     */
    private function with_user_row(string $knd, array $row, array $own): array
    {
        $result = $row;
        foreach (self::USER_TABLES[$knd][2] as $usr_fld => $fld) {
            if ($own[$usr_fld] !== null) {
                $result[$fld] = $own[$usr_fld];
            }
        }
        return $result;
    }

    /**
     * @param string $knd the kind of the object
     * @param int $id the id of the object
     * @param array $own the own versions of the real users sorted by the user id
     */
    private function report_several_versions(string $knd, int $id, array $own): void
    {
        if (count($own) > 1) {
            $this->rep[] = 'the real users ' . implode(', ', array_keys($own)) . ' have an own version of the '
                . $knd . ' ' . $id . ', of which the one of the user ' . array_key_first($own) . ' is used';
        }
    }


    /*
     * select
     */

    /**
     * take every object that is owned by a real user and not excluded
     */
    private function select_by_owner(): void
    {
        foreach ($this->row as $knd => $rows) {
            foreach ($rows as $id => $row) {
                if ($this->is_real_owner($row) and !$this->is_excluded($row)) {
                    $this->sel[$knd][$id] = self::BY_OWNER;
                    $this->by[$knd][$id] = (int)$row['user_id'];
                }
            }
        }
    }

    /**
     * take every object that a real user has added or changed according to the change log
     * @return bool true if the change log has been read
     */
    private function select_by_log(): bool
    {
        $usr_ids = array_keys($this->usr);
        $fld = $this->table_rows('change_fields', 'change_field_id');
        $tbl = $this->table_rows('change_tables', 'change_table_id');
        $act = $this->table_rows('change_actions', 'change_action_id');
        $chg = $this->table_rows('changes', '', $usr_ids);
        $lnk = $this->table_rows('change_links', '', $usr_ids);
        $result = !in_array(false, [$fld, $tbl, $act, $chg, $lnk], true);
        if ($result) {
            foreach ($chg as $log) {
                $this->select_by_field_log($log, $fld, $tbl, $act);
            }
            foreach ($lnk as $log) {
                $this->select_by_link_log($log, $tbl, $act);
            }
        }
        return $result;
    }

    /**
     * @param array $log a row of the old field log of a real user
     * @param array $fld the old log fields by id
     * @param array $tbl the old log tables by id
     * @param array $act the old log actions by id
     */
    private function select_by_field_log(array $log, array $fld, array $tbl, array $act): void
    {
        $fld_row = $fld[$log['change_field_id']] ?? [];
        $tbl_name = $tbl[$fld_row['table_id'] ?? 0]['change_table_name'] ?? '';
        $knd = self::FIELD_LOG_KINDS[$tbl_name] ?? '';
        $is_data = (($fld_row['change_field_name'] ?? '') != self::FIELD_LOG_SKIP);
        if ($knd != '' and $is_data) {
            $this->select_logged($knd, (int)$log['row_id'], $log, $act);
        }
    }

    /**
     * @param array $log a row of the old link log of a real user
     * @param array $tbl the old log tables by id
     * @param array $act the old log actions by id
     */
    private function select_by_link_log(array $log, array $tbl, array $act): void
    {
        $tbl_name = $tbl[$log['change_table_id']]['change_table_name'] ?? '';
        $knd = self::LINK_LOG_KINDS[$tbl_name] ?? '';
        if ($knd != '') {
            $this->select_logged($knd, $this->link_log_id($knd, $tbl_name, $log), $log, $act);
        }
    }

    /**
     * @param string $knd the kind of the logged object
     * @param string $tbl_name the old log table
     * @param array $log the row of the old link log
     * @return int the id of the object that the link log row has added or changed or 0 if it no longer exists
     */
    private function link_log_id(string $knd, string $tbl_name, array $log): int
    {
        $row_id = (int)$log['row_id'];
        $from_id = (int)$log['new_from_id'];
        $result = $row_id;
        if ($knd == self::TRIPLE and $row_id == 0) {
            $trp_key = $this->triple_key($log['new_from_id'], $log['new_link_id'], $log['new_to_id']);
            $result = $this->key[self::TRIPLE][$trp_key] ?? 0;
        } elseif ($knd == self::LINK) {
            $result = $this->key[self::LINK][$this->link_key($log['new_from_id'], $log['new_to_id'])] ?? 0;
        } elseif ($tbl_name == self::VALUE_PHRASE_LINKS) {
            $result = (int)($this->lst[self::VALUE_PHRASE_LINKS][$row_id]['value_id'] ?? 0);
        } elseif ($knd == self::VALUE and $from_id != 0) {
            $result = $from_id;
        }
        return $result;
    }

    /**
     * take the object of a change log row of a real user, if the row has added or changed it
     * @param string $knd the kind of the object
     * @param int $id the id of the object
     * @param array $log the change log row
     * @param array $act the old log actions by id
     */
    private function select_logged(string $knd, int $id, array $log, array $act): void
    {
        $act_name = $act[$log['change_action_id']]['change_action_name'] ?? '';
        $usr_id = (int)$log['user_id'];
        $this->log[$usr_id] = ($this->log[$usr_id] ?? 0) + 1;
        $row = $this->row[$knd][$id] ?? [];
        if ($row == []) {
            $this->log_gone++;
        } elseif (in_array($act_name, self::LOG_ACTIONS) and !$this->is_excluded($row)) {
            $this->sel[$knd][$id] = $this->sel[$knd][$id] ?? self::BY_LOG;
            $this->by[$knd][$id] = $this->by[$knd][$id] ?? $usr_id;
        }
    }

    /**
     * take every object of which a real user has an own version
     */
    private function select_by_user_rows(): void
    {
        foreach ($this->usr_row as $knd => $rows) {
            foreach ($rows as $id => $own) {
                $row = $this->row[$knd][$id] ?? [];
                if ($row != [] and !$this->is_excluded($row)) {
                    $this->sel[$knd][$id] = $this->sel[$knd][$id] ?? self::BY_USER_ROW;
                    $this->by[$knd][$id] = $this->by[$knd][$id] ?? min(array_keys($own));
                }
            }
        }
    }

    /**
     * take the needed objects and skip the invalid ones until every taken object can be imported, which needs a
     * second round, because a skipped object may have been the only one that needed another object
     */
    private function take_needed(): void
    {
        do {
            $this->drop_needed();
            $this->add_needed();
            $this->add_formula_links();
            $this->add_needed();
        } while ($this->skip_invalid() > 0);
    }

    /**
     * forget each formula word that no taken object needs, because a formula of 0.0.3 is a term itself, so the import
     * refuses a word with its name; a needed formula word stays as a normal word and its formula gets another name
     */
    private function drop_formula_words(): void
    {
        $needed = $this->needed_word_ids();
        foreach (array_keys($this->sel[self::WORD] ?? []) as $id) {
            $is_frm_wrd = in_array($this->old_word_type($this->row[self::WORD][$id]), self::FORMULA_WORD_TYPES);
            if ($is_frm_wrd and !isset($needed[$id])) {
                unset($this->sel[self::WORD][$id]);
                $this->rep[] = 'the formula word ' . $id . ' is not converted, because 0.0.3 has the formula as term';
            }
        }
    }

    /**
     * @return array the id of each word that a taken triple, value, formula, formula assignment or reference needs
     */
    private function needed_word_ids(): array
    {
        $result = [];
        foreach ($this->taken_list() as [$knd, $id]) {
            foreach ($this->needs($knd, $this->row[$knd][$id]) as [$need_knd, $need_id]) {
                if ($need_knd == self::WORD) {
                    $result[$need_id] = $need_id;
                }
            }
        }
        return $result;
    }

    /**
     * forget the objects that are only taken because another taken object needs them
     */
    private function drop_needed(): void
    {
        foreach ($this->sel as $knd => $ids) {
            $this->sel[$knd] = array_diff($ids, [self::BY_NEED, self::BY_FORMULA]);
        }
    }

    /**
     * take the formula assignments without owner of the taken formulas, because they are older than the users
     */
    private function add_formula_links(): void
    {
        foreach ($this->row[self::LINK] as $id => $row) {
            $is_taken = isset($this->sel[self::FORMULA][(int)$row['formula_id']]);
            $is_old = ($row['user_id'] === null and !$this->is_excluded($row));
            if ($is_taken and $is_old and $this->can_take(self::LINK, $id)) {
                $this->sel[self::LINK][$id] = self::BY_FORMULA;
            }
        }
    }

    /**
     * take every object that a taken object needs, also if a real user would not take it
     */
    private function add_needed(): void
    {
        $todo = $this->taken_list();
        while ($todo != []) {
            [$knd, $id] = array_pop($todo);
            foreach ($this->needs($knd, $this->row[$knd][$id]) as [$need_knd, $need_id]) {
                if ($this->can_take($need_knd, $need_id)) {
                    $this->sel[$need_knd][$need_id] = self::BY_NEED;
                    $todo[] = [$need_knd, $need_id];
                }
            }
        }
    }

    /**
     * @param string $knd the kind of the object
     * @param int $id the id of the object
     * @return bool true if the object exists and is neither taken nor skipped
     */
    private function can_take(string $knd, int $id): bool
    {
        $is_new = (!isset($this->sel[$knd][$id]) and !isset($this->skp[$knd][$id]));
        return ($is_new and isset($this->row[$knd][$id]));
    }

    /**
     * skip every taken object that cannot be imported, until no object needs a skipped one
     * @return int the number of skipped objects
     */
    private function skip_invalid(): int
    {
        $result = 0;
        do {
            $skp_cnt = 0;
            foreach ($this->taken_list() as [$knd, $id]) {
                $why = $this->invalid_reason($knd, $id);
                if ($why != '') {
                    unset($this->sel[$knd][$id]);
                    $this->skp[$knd][$id] = $why;
                    $skp_cnt++;
                }
            }
            $result += $skp_cnt;
        } while ($skp_cnt > 0);
        return $result;
    }

    /**
     * @param string $knd the kind of the object
     * @param int $id the id of the object
     * @return string why the object cannot be imported or an empty string if it can
     */
    private function invalid_reason(string $knd, int $id): string
    {
        $row = $this->row[$knd][$id];
        $result = $this->own_problem($knd, $row);
        foreach ($this->needs($knd, $row) as [$need_knd, $need_id]) {
            if ($result == '' and !isset($this->sel[$need_knd][$need_id])) {
                $why = $this->missing_text($need_knd, $need_id);
                $result = 'needs the ' . $need_knd . ' ' . $need_id . ', which ' . $why;
            }
        }
        return $result;
    }

    /**
     * @param string $knd the kind of the object
     * @param array $row the old row of the object
     * @return string the problem of the object itself that prevents the import or an empty string
     */
    private function own_problem(string $knd, array $row): string
    {
        $result = '';
        if ($knd == self::WORD and $this->text($row['word_name']) == '') {
            $result = 'has no name';
        } elseif ($knd == self::TRIPLE and $this->verb_name($row) == '') {
            $result = 'has the verb ' . $row['verb_id'] . ', which is not a verb';
        } elseif ($knd == self::TRIPLE and $row['from_phrase_id'] == $row['to_phrase_id']) {
            $result = 'links the phrase ' . $row['from_phrase_id'] . ' to itself';
        } elseif ($knd == self::VALUE and $this->value_phrase_ids($row) == []) {
            $result = 'has no words, because the group ' . $row['phrase_group_id'] . ' is missing or empty';
        } elseif ($knd == self::FORMULA and !$this->is_system_formula($row)) {
            $result = $this->formula_problem($row);
        } elseif ($knd == self::SOURCE and $this->text($row['source_name']) == '') {
            $result = 'has no name';
        } elseif ($knd == self::REF and $this->ref_type($row) == '') {
            $result = 'has the type ' . $row['ref_type_id'] . ', which 0.0.3 does not have';
        }
        return $result;
    }

    /**
     * @param array $row the old formula row
     * @return string why the formula cannot be imported or an empty string
     */
    private function formula_problem(array $row): string
    {
        $frm_txt = $this->text($row['formula_text']);
        $has_sign = str_contains($frm_txt, self::EXPRESSION_SIGN);
        $result = '';
        if ($this->text($row['formula_name']) == '') {
            $result = 'has no name';
        } elseif (!$has_sign or trim($frm_txt, ' ' . self::EXPRESSION_SIGN) == '') {
            $result = 'has no expression, only "' . $frm_txt . '"';
        }
        preg_match_all(self::FORMULA_PART, $frm_txt, $prt_lst, PREG_SET_ORDER);
        foreach ($prt_lst as $prt) {
            $is_verb = ($prt[1] == self::PART_VERB);
            if ($result == '' and $is_verb and !isset($this->lst['verbs'][(int)$prt[2]])) {
                $result = 'uses the verb ' . $prt[2] . ', which does not exist';
            }
        }
        // e.g. "yearly forecast" {t18}{f4}={f3}*(1+{t205}) with the time jump "next" as result phrase
        $res_txt = (string)strstr($frm_txt, self::EXPRESSION_SIGN, true);
        preg_match_all(self::FORMULA_PART, $res_txt, $res_lst, PREG_SET_ORDER);
        foreach ($res_lst as $prt) {
            if ($result == '' and $prt[1] == self::PART_FORMULA) {
                $res_name = $this->text($this->row[self::FORMULA][(int)$prt[2]]['formula_name'] ?? '');
                $result = 'has the formula ' . $prt[2] . ' "' . $res_name
                    . '" in its result, where 0.0.3 allows only words and triples';
            }
        }
        return $result;
    }

    /**
     * @param string $knd the kind of the needed object
     * @param int $id the id of the needed object
     * @return string why the needed object is not taken
     */
    private function missing_text(string $knd, int $id): string
    {
        $result = 'does not exist';
        if (isset($this->skp[$knd][$id])) {
            $result = 'is skipped';
        }
        return $result;
    }


    /*
     * needs
     */

    /**
     * @param string $knd the kind of the object
     * @param array $row the old row of the object
     * @return array the kind and id of each object that the object needs e.g. the words of a value
     */
    private function needs(string $knd, array $row): array
    {
        $result = [];
        if ($knd == self::TRIPLE) {
            $result = [$this->phrase((int)$row['from_phrase_id']), $this->phrase((int)$row['to_phrase_id'])];
        } elseif ($knd == self::VALUE) {
            $result = $this->value_needs($row);
        } elseif ($knd == self::FORMULA and !$this->is_system_formula($row)) {
            $result = $this->formula_needs($this->text($row['formula_text']));
        } elseif ($knd == self::LINK) {
            $result = [[self::FORMULA, (int)$row['formula_id']], $this->phrase((int)$row['phrase_id'])];
        } elseif ($knd == self::REF) {
            $result = [$this->phrase((int)$row['phrase_id'])];
        }
        return $result;
    }

    /**
     * @param array $row the old value row
     * @return array the kind and id of the words, triples and the source of the value
     */
    private function value_needs(array $row): array
    {
        $result = [];
        foreach ($this->value_phrase_ids($row) as $phr_id) {
            $result[] = $this->phrase($phr_id);
        }
        $src_id = (int)$row['source_id'];
        if ($src_id != 0) {
            $result[] = [self::SOURCE, $src_id];
        }
        return $result;
    }

    /**
     * @param string $frm_txt the old formula text e.g. ={t130}/{t86}
     * @return array the kind and id of the words and formulas that the formula uses
     */
    private function formula_needs(string $frm_txt): array
    {
        $result = [];
        preg_match_all(self::FORMULA_PART, $frm_txt, $prt_lst, PREG_SET_ORDER);
        foreach ($prt_lst as $prt) {
            if ($prt[1] == self::PART_WORD) {
                $result[] = [self::WORD, (int)$prt[2]];
            } elseif ($prt[1] == self::PART_FORMULA) {
                $result[] = [self::FORMULA, (int)$prt[2]];
            }
        }
        return $result;
    }

    /**
     * @param array $row the old value row
     * @return array the old phrase ids of the value: the words and triples of its group and its time word
     */
    private function value_phrase_ids(array $row): array
    {
        $grp = $this->lst['phrase_groups'][(int)$row['phrase_group_id']] ?? [];
        $result = $this->id_list($grp['word_ids'] ?? '');
        foreach ($this->id_list($grp['triple_ids'] ?? '') as $trp_id) {
            $result[] = -$trp_id;
        }
        $tim_id = (int)$row['time_word_id'];
        if ($tim_id != 0) {
            $result[] = $tim_id;
        }
        return array_values(array_unique($result));
    }

    /**
     * @param int $phr_id the old phrase id, which is the word id or the negative triple id
     * @return array the kind and id of the word or triple
     */
    private function phrase(int $phr_id): array
    {
        $result = [self::WORD, $phr_id];
        if ($phr_id < 0) {
            $result = [self::TRIPLE, -$phr_id];
        }
        return $result;
    }


    /*
     * names
     */

    /**
     * set the json name of each taken word, triple, source and formula, of which the triples and formulas
     * get another name if their name is already used by a word or a triple
     */
    private function set_names(): void
    {
        foreach (array_keys($this->sel[self::WORD] ?? []) as $id) {
            $this->nam[self::WORD][$id] = $this->text($this->row[self::WORD][$id]['word_name']);
        }
        foreach (array_keys($this->sel[self::TRIPLE] ?? []) as $id) {
            $this->triple_name($id);
        }
        foreach (array_keys($this->sel[self::SOURCE] ?? []) as $id) {
            $this->nam[self::SOURCE][$id] = $this->text($this->row[self::SOURCE][$id]['source_name']);
        }
        foreach (array_keys($this->sel[self::FORMULA] ?? []) as $id) {
            $this->nam[self::FORMULA][$id] = $this->formula_name($id);
        }
    }

    /**
     * @param int $id the id of the triple
     * @return string the given name of the triple if it is free, otherwise the name that the import creates
     */
    private function triple_name(int $id): string
    {
        if (!isset($this->nam[self::TRIPLE][$id])) {
            // a triple that is linked to itself gets an empty name, which the duplicate check reports
            $this->nam[self::TRIPLE][$id] = '';
            $row = $this->row[self::TRIPLE][$id];
            $auto = $this->triple_auto_name($row);
            $given = $this->given_triple_name($id, $row, $auto);
            $name = $auto;
            if ($given != '' and $this->is_free_name($given, $id)) {
                $name = $given;
            }
            if ($name == $auto and in_array($auto, $this->nam[self::WORD] ?? [], true)) {
                $this->rep[] = 'the triple ' . $id . ' has the name "' . $auto . '" of a word, which is ambiguous';
            }
            $this->nam[self::TRIPLE][$id] = $name;
        }
        return $this->nam[self::TRIPLE][$id];
    }

    /**
     * @param int $id the id of the triple
     * @param array $row the old triple row
     * @param string $auto the name that the import creates for the triple
     * @return string the given name of the triple or an empty string if it has none, if it is the name that the import
     *                creates or if it is only a part of the link, because the old code has created it as the link
     *                e.g. "Nestlé is a Company" or without a phrase name e.g. "Nestlé uses"
     */
    private function given_triple_name(int $id, array $row, string $auto): string
    {
        $result = $this->text($row['name']);
        $one_spaced = preg_replace('/\s+/u', ' ', $result);
        $link = $this->triple_link_name($row);
        if ($result != '' and ($one_spaced == $auto or str_contains($link, $one_spaced))) {
            if ($one_spaced != $auto and $one_spaced != $link) {
                $this->rep[] = 'the triple ' . $id . ' gets the name "' . $auto . '" instead of "' . $result
                    . '", which is only a part of "' . $link . '"';
            }
            $result = '';
        }
        return $result;
    }

    /**
     * @param array $row the old triple row
     * @return string the name that the import creates for a triple without name like triple::generate_name
     *                e.g. "Zurich (city)" for the verb "is a" and "Nestlé uses Brand" for the other verbs
     */
    private function triple_auto_name(array $row): string
    {
        $result = $this->triple_link_name($row);
        if ($this->verb_name($row) == verbs::IS_NAME) {
            $result = $this->phrase_name((int)$row['from_phrase_id'])
                . ' (' . $this->phrase_name((int)$row['to_phrase_id']) . ')';
        }
        return $result;
    }

    /**
     * @param array $row the old triple row
     * @return string the link of the triple e.g. "Zurich is a city", which the old code has used as the name of a
     *                triple without name
     */
    private function triple_link_name(array $row): string
    {
        $from = $this->phrase_name((int)$row['from_phrase_id']);
        $to = $this->phrase_name((int)$row['to_phrase_id']);
        return $from . ' ' . $this->verb_name($row) . ' ' . $to;
    }

    /**
     * @param string $name the given name of a triple
     * @param int $id the id of the triple
     * @return bool true if no word and no other triple has the name, which is otherwise reported
     */
    private function is_free_name(string $name, int $id): bool
    {
        $used = array_merge($this->nam[self::WORD] ?? [], $this->nam[self::TRIPLE] ?? []);
        $result = !in_array($name, $used, true);
        if (!$result) {
            $this->rep[] = 'the triple ' . $id . ' gets the name that the import creates instead of "' . $name
                . '", because a word or another triple has this name';
        }
        return $result;
    }

    /**
     * @param int $id the id of the formula
     * @return string the formula name, with a suffix if the name of a converted formula is used by another term
     */
    private function formula_name(int $id): string
    {
        $row = $this->row[self::FORMULA][$id];
        $result = $this->text($row['formula_name']);
        if (!$this->is_system_formula($row) and $this->is_used_term_name($result)) {
            $this->rep[] = 'the formula ' . $id . ' is named "' . $result . self::FORMULA_SUFFIX
                . '", because a word or a triple has the name "' . $result . '"';
            $result .= self::FORMULA_SUFFIX;
        }
        return $result;
    }

    /**
     * @param string $name the name of a formula
     * @return bool true if a word, which may be a needed formula word (drop_formula_words), or a triple has the name
     */
    private function is_used_term_name(string $name): bool
    {
        return (in_array($name, $this->nam[self::WORD] ?? [], true)
            or in_array($name, $this->nam[self::TRIPLE] ?? [], true));
    }

    /**
     * @param array $row the old formula row
     * @return bool true if the formula is part of the 0.0.3 system data
     */
    private function is_system_formula(array $row): bool
    {
        return in_array($this->formula_type($row), self::SYSTEM_FORMULA_TYPES);
    }

    /**
     * @param array $row the old formula row
     * @return string the 0.0.3 type code id of the formula or an empty string if 0.0.3 has no such type
     */
    private function formula_type(array $row): string
    {
        $old_code = $this->lst['formula_types'][(int)$row['formula_type_id']]['code_id'] ?? '';
        return self::FORMULA_TYPES[$old_code] ?? '';
    }

    /**
     * @param int $phr_id the old phrase id, which is the word id or the negative triple id
     * @return string the json name of the word or triple
     */
    private function phrase_name(int $phr_id): string
    {
        $result = $this->nam[self::WORD][$phr_id] ?? '';
        if ($phr_id < 0) {
            $result = $this->triple_name(-$phr_id);
        }
        return $result;
    }

    /**
     * @param array $row the old triple row
     * @return string the name of the verb of the triple or an empty string if it is not a verb
     */
    private function verb_name(array $row): string
    {
        $vrb_id = (int)$row['verb_id'];
        $result = '';
        if ($vrb_id != self::VERB_NOT_SET) {
            $result = $this->text($this->lst['verbs'][$vrb_id]['verb_name'] ?? '');
        }
        return $result;
    }


    /*
     * json
     */

    /**
     * @return array the 0.0.3 import json with the taken objects
     */
    private function json(): array
    {
        $result = [
            json_fields::VERSION => def::PRG_VERSION,
            json_fields::DATA_VERSION => def::DATA_VERSION_INIT,
            json_fields::TIME => new DateTime()->format(DateTimeInterface::ATOM),
            json_fields::DESCRIPTION => self::JSON_DESCRIPTION,
            json_fields::WORDS => $this->named_list(self::WORD, $this->entries(self::WORD)),
            json_fields::TRIPLES => $this->named_list(self::TRIPLE, $this->triples_json()),
            json_fields::SOURCES => $this->named_list(self::SOURCE, $this->entries(self::SOURCE)),
            json_fields::FORMULAS => $this->named_list(self::FORMULA, $this->entries(self::FORMULA)),
            json_fields::VALUES => $this->values_json(),
        ];
        return $this->without_empty($result);
    }

    /**
     * @param string $knd the kind of the objects
     * @return array the json entry of each taken object of the kind by its id
     */
    private function entries(string $knd): array
    {
        $result = [];
        foreach (array_keys($this->sel[$knd] ?? []) as $id) {
            $row = $this->row[$knd][$id];
            if ($knd == self::WORD) {
                $result[$id] = $this->word_json($id, $row);
            } elseif ($knd == self::SOURCE) {
                $result[$id] = $this->source_json($id, $row);
            } elseif ($knd == self::FORMULA and $this->is_system_formula($row)) {
                $this->rep[] = 'the formula ' . $id . ' is not converted, because it is the system formula "'
                    . $this->nam[self::FORMULA][$id] . '" of 0.0.3';
            } elseif ($knd == self::FORMULA) {
                $result[$id] = $this->formula_json($id, $row);
            }
        }
        return $result;
    }

    /**
     * @param string $knd the kind of the objects
     * @param array $entries the json entries by the id of the object
     * @return array the json entries without a second entry of the same name, which is reported
     */
    private function named_list(string $knd, array $entries): array
    {
        $result = [];
        foreach ($entries as $id => $ent) {
            $name = $ent[json_fields::NAME] ?? $this->nam[$knd][$id];
            if (array_key_exists($name, $result)) {
                $this->rep[] = 'the ' . $knd . ' ' . $id . ' is not converted, because another ' . $knd
                    . ' has the same name "' . $name . '"';
            } else {
                $result[$name] = $ent;
            }
        }
        return array_values($result);
    }

    /**
     * @param int $id the id of the word
     * @param array $row the old word row
     * @return array the json entry of the word without a type, because 0.0.3 takes no type of 0.0.2, so that e.g. the
     *               word "annual" does not become a unit
     */
    private function word_json(int $id, array $row): array
    {
        $this->report_word_type($id, $row);
        $name = $this->nam[self::WORD][$id];
        $plural = $this->text($row['plural']);
        if ($plural == $name) {
            $plural = '';
        }
        return $this->without_empty([
            json_fields::NAME => $name,
            json_fields::PLURAL => $plural,
            json_fields::DESCRIPTION => $this->text($row['description']),
            json_fields::REFS => $this->refs_json($id),
        ]);
    }

    /**
     * report the type of the word that the conversion drops e.g. the time of a year
     * @param int $id the id of the word
     * @param array $row the old word row
     */
    private function report_word_type(int $id, array $row): void
    {
        $code_id = $this->old_word_type($row);
        if ((int)$row['word_type_id'] != 0 and !in_array($code_id, self::NORMAL_WORD_TYPES)) {
            $this->rep[] = 'the word ' . $id . ' is converted without its type "' . $code_id
                . '", because 0.0.3 takes no type of 0.0.2';
        }
    }

    /**
     * @param array $row the old word row
     * @return string the old type code id of the word e.g. time or an empty string if the word has no type
     */
    private function old_word_type(array $row): string
    {
        return $this->lst['word_types'][(int)$row['word_type_id']]['code_id'] ?? '';
    }

    /**
     * @param int $id the id of the triple
     * @return array the json entry of the triple, without the name if it is the name that the import creates
     */
    private function triple_json(int $id): array
    {
        $row = $this->row[self::TRIPLE][$id];
        $name = $this->nam[self::TRIPLE][$id];
        if ($name == $this->triple_auto_name($row)) {
            $name = '';
        }
        return $this->without_empty([
            json_fields::NAME => $name,
            json_fields::EX_FROM => $this->phrase_name((int)$row['from_phrase_id']),
            json_fields::EX_VERB => $this->verb_name($row),
            json_fields::EX_TO => $this->phrase_name((int)$row['to_phrase_id']),
            json_fields::DESCRIPTION => $this->text($row['description']),
            json_fields::REFS => $this->refs_json(-$id),
        ]);
    }

    /**
     * @return array the json entries of the taken triples by id, each after the triples that it links
     */
    private function triples_json(): array
    {
        $result = [];
        foreach (array_keys($this->sel[self::TRIPLE] ?? []) as $id) {
            $this->add_triple_json($id, $result);
        }
        return $result;
    }

    /**
     * add the json entry of the triple after the entries of the triples that it links
     * @param int $id the id of the triple
     * @param array $result the json entries of the triples by id that are already added
     */
    private function add_triple_json(int $id, array &$result): void
    {
        if (!array_key_exists($id, $result)) {
            // reserve the position, so that a triple that is linked to itself ends the recursion
            $result[$id] = [];
            $row = $this->row[self::TRIPLE][$id];
            foreach ([(int)$row['from_phrase_id'], (int)$row['to_phrase_id']] as $phr_id) {
                if ($phr_id < 0) {
                    $this->add_triple_json(-$phr_id, $result);
                }
            }
            unset($result[$id]);
            $result[$id] = $this->triple_json($id);
        }
    }

    /**
     * @param int $id the id of the source
     * @param array $row the old source row
     * @return array the json entry of the source
     */
    private function source_json(int $id, array $row): array
    {
        return $this->without_empty([
            json_fields::NAME => $this->nam[self::SOURCE][$id],
            json_fields::DESCRIPTION => $this->text($row['comment']),
            json_fields::URL => $this->text($row['url']),
        ]);
    }

    /**
     * @param int $id the id of the formula
     * @param array $row the old formula row
     * @return array the json entry of the formula with the phrases that it is assigned to
     */
    private function formula_json(int $id, array $row): array
    {
        $phr_names = $this->assigned_names($id);
        $one = '';
        $many = [];
        if (count($phr_names) == 1) {
            $one = $phr_names[0];
        } elseif (count($phr_names) > 1) {
            $many = $phr_names;
        }
        return $this->without_empty([
            json_fields::NAME => $this->nam[self::FORMULA][$id],
            json_fields::DESCRIPTION => $this->text($row['description']),
            json_fields::TYPE_NAME => $this->json_formula_type($id, $row),
            json_fields::EXPRESSION => $this->expression($this->text($row['formula_text'])),
            json_fields::ASSIGNED_WORD => $one,
            json_fields::ASSIGNED => $many,
        ]);
    }

    /**
     * @param int $id the id of the formula
     * @param array $row the old formula row
     * @return string the 0.0.3 type code id of the formula or an empty string for the default type
     */
    private function json_formula_type(int $id, array $row): string
    {
        $result = $this->formula_type($row);
        $typ_id = (int)$row['formula_type_id'];
        if ($typ_id != 0 and $result == '') {
            $code_id = $this->lst['formula_types'][$typ_id]['code_id'] ?? '';
            $this->rep[] = 'the formula ' . $id . ' gets no type, because 0.0.3 has no type for "' . $code_id . '"';
        }
        if ($result == formula_types::CALC) {
            $result = '';
        }
        return $result;
    }

    /**
     * @param int $frm_id the id of the formula
     * @return array the names of the phrases of the taken assignments of the formula
     */
    private function assigned_names(int $frm_id): array
    {
        $result = [];
        foreach (array_keys($this->sel[self::LINK] ?? []) as $id) {
            $row = $this->row[self::LINK][$id];
            if ((int)$row['formula_id'] == $frm_id) {
                $result[] = $this->phrase_name((int)$row['phrase_id']);
            }
        }
        return array_values(array_unique($result));
    }

    /**
     * @param string $frm_txt the old formula text e.g. ={t130}/{t86}
     * @return string the expression with the names e.g. ="GDP"/"Population"
     */
    private function expression(string $frm_txt): string
    {
        // two parts without a space between them e.g. {l2}{t141} are two names e.g. "is a" "Year"
        $spaced = str_replace(self::ADJACENT_PARTS, self::SPACED_PARTS, $frm_txt);
        return preg_replace_callback(self::FORMULA_PART, $this->part_name(...), $spaced);
    }

    /**
     * @param array $prt the formula part with its type, which is t for a word, f for a formula or l for a verb, and id
     * @return string the quoted name of the word, the formula or the formula name of the verb
     */
    private function part_name(array $prt): string
    {
        $prt_typ = $prt[1];
        $id = (int)$prt[2];
        $result = $this->nam[self::WORD][$id] ?? '';
        if ($prt_typ == self::PART_FORMULA) {
            $result = $this->nam[self::FORMULA][$id];
        } elseif ($prt_typ == self::PART_VERB) {
            $vrb = $this->lst['verbs'][$id];
            $result = $this->text($vrb['formula_name']);
            if ($result == '') {
                $result = $this->text($vrb['verb_name']);
            }
        }
        return '"' . $result . '"';
    }

    /**
     * @return array the json entries of the taken values, of the same words only the one changed last
     */
    private function values_json(): array
    {
        $result = [];
        $ids = [];
        foreach (array_keys($this->sel[self::VALUE] ?? []) as $id) {
            $val = $this->value_json($id);
            $key = $this->value_key($val[json_fields::WORDS]);
            $old_id = $ids[$key] ?? 0;
            if ($old_id == 0 or $this->is_newer_value($id, $old_id)) {
                $result[$key] = $val;
                $ids[$key] = $id;
            }
            if ($old_id != 0) {
                $this->rep[] = 'the values ' . $old_id . ' and ' . $id . ' have the same words, of which only the'
                    . ' value ' . $ids[$key] . ' is converted, because it has been changed last';
            }
        }
        return array_values($result);
    }

    /**
     * @param int $id the id of the value
     * @return array the json entry of the value
     */
    private function value_json(int $id): array
    {
        $row = $this->row[self::VALUE][$id];
        $phr_names = [];
        foreach ($this->value_phrase_ids($row) as $phr_id) {
            $phr_names[] = $this->phrase_name($phr_id);
        }
        return $this->without_empty([
            json_fields::WORDS => $phr_names,
            json_fields::NUMBER => (string)$row['word_value'],
            json_fields::SOURCE_NAME => $this->nam[self::SOURCE][(int)$row['source_id']] ?? '',
        ]);
    }

    /**
     * @param array $phr_names the names of the words and triples of a value
     * @return string the key of the value that does not depend on the order of the names
     */
    private function value_key(array $phr_names): string
    {
        sort($phr_names);
        return json_encode($phr_names);
    }

    /**
     * @param int $id the id of a value
     * @param int $old_id the id of a value with the same words
     * @return bool true if the value has been changed after the other value
     */
    private function is_newer_value(int $id, int $old_id): bool
    {
        $upd = (string)$this->row[self::VALUE][$id]['last_update'];
        $old_upd = (string)$this->row[self::VALUE][$old_id]['last_update'];
        return ($upd > $old_upd or ($upd == $old_upd and $id > $old_id));
    }

    /**
     * @param int $phr_id the old phrase id, which is the word id or the negative triple id
     * @return array the json entries of the taken refs of the phrase
     */
    private function refs_json(int $phr_id): array
    {
        $result = [];
        foreach (array_keys($this->sel[self::REF] ?? []) as $id) {
            $row = $this->row[self::REF][$id];
            if ((int)$row['phrase_id'] == $phr_id) {
                $result[] = [
                    json_fields::NAME => $this->text($row['external_key']),
                    json_fields::TYPE_NAME => $this->ref_type($row),
                ];
            }
        }
        return $result;
    }

    /**
     * @param array $row the old ref row
     * @return string the 0.0.3 code id of the ref type or an empty string if 0.0.3 has no such type
     */
    private function ref_type(array $row): string
    {
        $code_id = $this->lst['ref_types'][(int)$row['ref_type_id']]['code_id'] ?? '';
        return self::REF_TYPES[$code_id] ?? '';
    }

    /**
     * @param array $ent a json entry with all its fields
     * @return array the json entry without the empty fields
     */
    private function without_empty(array $ent): array
    {
        return array_filter($ent, fn($val) => $val !== '' and $val !== []);
    }

    /**
     * @return array the 0.0.3 import json with the real users that have been able to log in, without the password
     */
    private function users_json(): array
    {
        return [
            json_fields::VERSION => def::PRG_VERSION,
            json_fields::DATA_VERSION => def::DATA_VERSION_INIT,
            json_fields::TIME => new DateTime()->format(DateTimeInterface::ATOM),
            json_fields::DESCRIPTION => self::JSON_USERS_DESCRIPTION,
            json_fields::USERS => $this->user_entries(),
        ];
    }

    /**
     * @return array the json entry of each real user with a login, of which the user with the most contributions and
     *               then the latest signup keeps a name or an email that is used twice e.g. "heang" and not
     *               "heang (old)"
     */
    private function user_entries(): array
    {
        $own = $this->owned_counts();
        $sum = [];
        foreach (array_keys($this->usr) as $usr_id) {
            $sum[$usr_id] = ($own[$usr_id] ?? 0) + ($this->log[$usr_id] ?? 0) + $this->own_version_count($usr_id);
        }
        $ids = array_keys($this->usr);
        usort($ids, fn(int $id, int $id_chk) => [$sum[$id_chk], $id_chk] <=> [$sum[$id], $id]);
        $result = [];
        $nam_used = [];
        $eml_used = [];
        foreach ($ids as $usr_id) {
            $row = $this->usr[$usr_id];
            $ent = $this->without_empty([
                json_fields::NAME => $this->text($row['user_name']),
                json_fields::EMAIL => trim((string)$row['email']),
                json_fields::PROFILE => (int)$row['user_profile_id'] == self::OLD_ADMIN_PROFILE_ID
                    ? user_profiles::ADMIN : user_profiles::EMAIL,
                json_fields::FIRST_NAME => $this->text($row['first_name']),
                json_fields::LAST_NAME => $this->text($row['last_name']),
                json_fields::CREATED => $this->created($usr_id),
            ]);
            if ($this->is_sample) {
                $ent = array_intersect_key($ent, array_flip(convert_v002_sample::USER_FIELDS));
            }
            $nam_key = mb_strtolower($ent[json_fields::NAME] ?? '');
            $eml_key = mb_strtolower($ent[json_fields::EMAIL] ?? '');
            $why = $this->user_problem($row, $nam_key, $nam_used, $eml_key, $eml_used);
            if ($why == '') {
                $result[$usr_id] = $ent;
                $nam_used[$nam_key] = $usr_id;
                $eml_used[$eml_key] = $usr_id;
                $this->usr_file[] = $usr_id;
            } else {
                $this->rep[] = 'the real user ' . $usr_id . ' is not in the users json, because it ' . $why;
                $this->filtered[$usr_id] = [$row, $why];
            }
        }
        ksort($result);
        return array_values($result);
    }

    /**
     * @param int $usr_id the id of the real user
     * @return string the earliest known time of the user in the json date format in the time zone of the pod e.g.
     *                2018-01-18T15:40:26+01:00 or an empty string if it is unknown
     */
    private function created(int $usr_id): string
    {
        $result = '';
        if (array_key_exists($usr_id, $this->first)) {
            $time = new DateTime('@' . $this->first[$usr_id]);
            $result = $time->setTimezone($this->tz)->format(DateTimeInterface::ATOM);
        }
        return $result;
    }

    /**
     * @param array $row the old user row
     * @param string $nam_key the user name in lower case
     * @param array $nam_used the user id of each name in lower case in the users json until now
     * @param string $eml_key the email in lower case
     * @param array $eml_used the user id of each email in lower case in the users json until now
     * @return string why the real user cannot be imported as a user or an empty string
     */
    private function user_problem(
        array  $row,
        string $nam_key,
        array  $nam_used,
        string $eml_key,
        array  $eml_used
    ): string
    {
        $result = '';
        if (!$this->has_login($row)) {
            $result = 'has no well-formed email and password, so it has never logged in';
        } elseif ($nam_key == '') {
            $result = 'has no name';
        } elseif (array_key_exists($nam_key, $nam_used)) {
            $result = 'has the same name as the user ' . $nam_used[$nam_key];
        } elseif (array_key_exists($eml_key, $eml_used)) {
            $result = 'has the same email as the user ' . $eml_used[$eml_key];
        }
        return $result;
    }


    /*
     * write
     */

    /**
     * write the users json, a data json of each user who has created an object, the csv and the report, but no data
     * json of all users, because its import would link all objects to the user who imports it
     * @param array $opt the command line options with the json file, whose name starts each file, and the report file
     * @param array $json the import json of all real users for the report
     * @return bool true if the users json, the data json files, the csv and the report have been written
     */
    private function write(array $opt, array $json): bool
    {
        $out = $opt[self::OPT_OUT];
        $usr_out = $this->side_file($out, self::USERS_EXT);
        $flt_out = $this->side_file($out, self::FILTERED_EXT);
        $rpt = $opt[self::OPT_REPORT] ?? $this->side_file($out, self::REPORT_EXT);
        $result = $this->create_private_file($usr_out);
        // the users json fills the filtered users and sets the users of the data json files, so it is written first
        $result = ($result and $this->write_json($usr_out, $this->users_json()));
        $files = $result ? $this->write_user_data($usr_out) : [];
        $result = ($result and $files != [] and $this->write_filtered($flt_out));
        if ($result and file_put_contents($rpt, $this->report($opt, $json)) === false) {
            $result = $this->fail('the report cannot be written to ' . $rpt);
        }
        if ($result) {
            echo 'written ' . $usr_out . ', ' . count($files) . ' data json files e.g. ' . $files[0] . ', ' . $flt_out
                . ' and ' . $rpt . PHP_EOL;
        }
        return $result;
    }

    /**
     * write the users json and the data json of each user of the sample for the import test, but no csv, because it
     * names other users
     * @param array $opt the command line options with the report file outside the repository or without it
     * @param array $json the import json of all sample users for the report
     * @return bool true if the json files and the report, if asked for, have been written
     */
    private function write_sample(array $opt, array $json): bool
    {
        $usr_out = test_files::IMPORT_V002_SAMPLE_USERS;
        $rpt = $opt[self::OPT_REPORT] ?? '';
        $result = (is_dir(test_paths::IMPORT_V002) or mkdir(test_paths::IMPORT_V002));
        if (!$result) {
            $this->fail('the folder ' . test_paths::IMPORT_V002 . ' cannot be created');
        }
        // the users json sets the users of the data json files, so it is written first
        $result = ($result and $this->write_json($usr_out, $this->users_json()));
        $files = $result ? $this->write_user_data($usr_out) : [];
        $result = ($result and $files != []);
        // the users json adds its problems to the report, so the report is written after it
        if ($result and $rpt != '' and file_put_contents($rpt, $this->report($opt, $json)) === false) {
            $result = $this->fail('the report cannot be written to ' . $rpt);
        }
        if ($result) {
            echo 'written ' . $usr_out . ' and ' . implode(', ', $files) . PHP_EOL;
        }
        return $result;
    }

    /**
     * write a data json for each user of the users json who has created an object, with these objects and all that
     * they need, so that the import of the file as this user links each new object to the user who has created it
     * @param string $usr_out the users json, next to which the data json files are written
     * @return array the data json files or an empty list if one cannot be written or no user has created an object
     */
    private function write_user_data(string $usr_out): array
    {
        $ivf = new import_v002_files();
        $fil = $this->file_users();
        $all = $this->sel;
        $rep = $this->rep;
        $first_rep = [];
        // in the order of the users json, in which the users import their data json (bin/import_v0.0.2.php)
        $ids = $this->usr_file;
        sort($ids);
        $result = [];
        $is_ok = true;
        foreach ($ids as $usr_id) {
            $this->sel = $this->created_by($all, $usr_id, $fil);
            if ($this->sel != []) {
                $this->take_needed();
                $first_rep = array_merge($first_rep, $this->first_imports($usr_id, $fil));
                $out = $ivf->data_file($this->text($this->usr[$usr_id]['user_name']), $usr_out);
                $is_ok = ($is_ok and $this->write_json($out, $this->json()));
                $result[] = $out;
            }
        }
        // the selection of all users is used by the report, which names each problem once
        $this->sel = $all;
        $this->rep = array_merge($rep, $first_rep);
        if ($is_ok and $result == []) {
            $is_ok = $this->fail('no user of the users json has created an object, so no data json is written');
        }
        return $is_ok ? $result : [];
    }

    /**
     * @return array the user of the users json with the same email of each real user by the user id, e.g. timon for
     *               "timon (ip)", or the user with the most contributions if no user of the users json has the email,
     *               which the report names
     */
    private function file_users(): array
    {
        $eml = [];
        foreach ($this->usr_file as $usr_id) {
            $eml[$this->email_key($this->usr[$usr_id])] = $usr_id;
        }
        $top = $this->usr_file[0] ?? 0;
        $result = [];
        foreach ($this->usr as $usr_id => $row) {
            $result[$usr_id] = $eml[$this->email_key($row)] ?? $top;
            if (!array_key_exists($this->email_key($row), $eml)) {
                $this->rep[] = 'the objects of the real user ' . $usr_id . ' are in the data json of the user ' . $top
                    . ', because no user of the users json has its email';
            }
        }
        return $result;
    }

    /**
     * remember the user who imports each object of its data json first, because this user owns it
     * @param int $usr_id the user of the users json whose data json is written
     * @param array $fil the user of the users json of each real user by the user id
     * @return array the report line of each object that this user imports first, but another user has created
     */
    private function first_imports(int $usr_id, array $fil): array
    {
        $result = [];
        foreach ($this->taken_list() as [$knd, $id]) {
            $by_id = $fil[$this->by[$knd][$id] ?? 0] ?? 0;
            if (!isset($this->imp_first[$knd][$id])) {
                $this->imp_first[$knd][$id] = $usr_id;
                if ($by_id != 0 and $by_id != $usr_id) {
                    $result[] = 'the ' . $knd . ' ' . $id . ' of the user ' . $by_id . ' is owned by the user '
                        . $usr_id . ', because this user imports it first';
                }
            }
        }
        return $result;
    }

    /**
     * @param array $all the taken objects of all real users: kind => id => why
     * @param int $usr_id the id of the user of the users json
     * @param array $fil the user of the users json of each real user by the user id
     * @return array the taken objects that the user has created, without the objects that are only needed
     */
    private function created_by(array $all, int $usr_id, array $fil): array
    {
        $result = [];
        foreach ($all as $knd => $ids) {
            foreach ($ids as $id => $why) {
                $is_created = !in_array($why, [self::BY_NEED, self::BY_FORMULA]);
                if ($is_created and ($fil[$this->by[$knd][$id] ?? 0] ?? 0) == $usr_id) {
                    $result[$knd][$id] = $why;
                }
            }
        }
        return $result;
    }

    /**
     * @param array $row the old user row
     * @return string the email in lower case without spaces as the users json compares it
     */
    private function email_key(array $row): string
    {
        return mb_strtolower(trim((string)$row['email']));
    }

    /**
     * create an empty file that only the owner can read, so that it gets its file mode before it holds personal data
     * @param string $file the file for personal data
     * @return bool true if the file has been created
     */
    private function create_private_file(string $file): bool
    {
        $result = (file_put_contents($file, '') !== false and chmod($file, self::PRIVATE_FILE_MODE));
        if (!$result) {
            $this->fail('the file ' . $file . ' cannot be created');
        }
        return $result;
    }

    /**
     * write the users with a login that are not in the users json with the name, the email and the reason
     * @param string $file the csv file
     * @return bool true if the csv has been written
     */
    private function write_filtered(string $file): bool
    {
        ksort($this->filtered);
        $result = $this->create_private_file($file);
        if ($result) {
            $fil = fopen($file, 'w');
            $result = ($fil !== false and fputcsv($fil, self::FILTERED_HEADER, escape: '') !== false);
            foreach ($this->filtered as $usr_id => [$row, $why]) {
                $nam = preg_replace('/[\r\n]+/', ' ', $this->text($row['user_name']));
                $csv_row = [$usr_id, $nam, trim((string)$row['email']), $why];
                $result = ($result and fputcsv($fil, $csv_row, escape: '') !== false);
            }
            $result = ($fil !== false and fclose($fil) and $result);
            if (!$result) {
                $this->fail('the csv cannot be written to ' . $file);
            }
        }
        return $result;
    }

    /**
     * @param string $file the json file
     * @param array $json the content of the json file
     * @return bool true if the json has been written
     */
    private function write_json(string $file, array $json): bool
    {
        $txt = json_encode($json, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $result = ($txt !== false);
        if (!$result) {
            $this->fail('the json ' . $file . ' cannot be created: ' . json_last_error_msg());
        }
        if ($result and file_put_contents($file, $txt . PHP_EOL) === false) {
            $result = $this->fail('the json cannot be written to ' . $file);
        }
        return $result;
    }

    /**
     * @param string $out the json file
     * @param string $ext the end of the file name instead of .json e.g. .md for the report
     * @return string the file next to the json file
     */
    private function side_file(string $out, string $ext): string
    {
        $result = $out . $ext;
        if (str_ends_with($out, files::JSON)) {
            $result = substr($out, 0, -strlen(files::JSON)) . $ext;
        }
        return $result;
    }

    /**
     * @param array $opt the command line options
     * @param array $json the import json
     * @return string the markdown report of what has been taken and skipped and why
     */
    private function report(array $opt, array $json): string
    {
        $result = '# conversion of the zukunft.com 0.0.2 database ' . $opt[self::OPT_DB] . "\n\n";
        $result .= 'created ' . $json[json_fields::TIME] . ' by bin/convert_v0.0.2.php' . "\n\n";
        $result .= $this->report_sections($json);
        $result .= $this->report_users();
        $result .= $this->report_bots();
        $result .= $this->report_owners();
        $result .= $this->report_list('skipped objects', $this->skipped_lines());
        $result .= $this->report_list('problems', $this->rep);
        $result .= $this->report_not_converted();
        return $result;
    }

    /**
     * @param array $json the import json
     * @return string the table of the taken objects by kind and reason and the number of json entries
     */
    private function report_sections(array $json): string
    {
        $sec = [
            self::WORD => json_fields::WORDS, self::TRIPLE => json_fields::TRIPLES,
            self::SOURCE => json_fields::SOURCES, self::FORMULA => json_fields::FORMULAS,
            self::VALUE => json_fields::VALUES, self::LINK => '', self::REF => ''
        ];
        $result = "## taken objects\n\n| kind | " . implode(' | ', self::REASONS) . " | skipped | json entries |\n";
        $result .= '|' . str_repeat(' --- |', count(self::REASONS) + 3) . "\n";
        foreach ($sec as $knd => $json_key) {
            $by_why = array_count_values($this->sel[$knd] ?? []);
            $result .= '| ' . $knd;
            foreach (self::REASONS as $why) {
                $result .= ' | ' . ($by_why[$why] ?? 0);
            }
            $ent_cnt = count($json[$json_key] ?? []);
            $result .= ' | ' . count($this->skp[$knd] ?? []) . ' | ' . $ent_cnt . " |\n";
        }
        $result .= "\nthe assignments are part of the formulas and the refs part of the words and triples; the "
            . $this->log_gone . ' change log rows of the real users whose row no longer exists are ignored' . "\n\n";
        return $result;
    }

    /**
     * @return string the table of the real users with what they have contributed and if they are in the users json
     */
    private function report_users(): string
    {
        $own = $this->owned_counts();
        $result = "## real users\n\nremove a user from both json files with --exclude-user\n\n"
            . "| id | name | email domain | created | owned objects | change log rows | own versions"
            . " | in the users json |\n| --- | --- | --- | --- | --- | --- | --- | --- |\n";
        foreach ($this->usr as $usr_id => $usr) {
            $in_file = in_array($usr_id, $this->usr_file) ? 'yes' : 'no';
            $result .= '| ' . $usr_id . ' | ' . $this->cell($usr['user_name']) . ' | ' . $this->domain($usr)
                . ' | ' . substr($this->created($usr_id), 0, self::DATE_CHARS) . ' | ' . ($own[$usr_id] ?? 0)
                . ' | ' . ($this->log[$usr_id] ?? 0) . ' | ' . $this->own_version_count($usr_id)
                . ' | ' . $in_file . " |\n";
        }
        return $result . "\n" . count($this->usr) . ' real users, of which ' . count($this->usr_file)
            . ' are in the users json with the created time in the time zone ' . $this->tz->getName() . "\n\n";
    }

    /**
     * @return string the table of the users with an email and a password that are signup bots or test accounts
     */
    private function report_bots(): string
    {
        $result = "## users with an email and a password that are no real users\n\n"
            . "take a user as real user with --include-user\n\n"
            . "| id | name | email domain | why |\n| --- | --- | --- | --- |\n";
        foreach ($this->bot as $usr_id => [$row, $why]) {
            $result .= '| ' . $usr_id . ' | ' . $this->cell($row['user_name']) . ' | ' . $this->domain($row)
                . ' | ' . $why . " |\n";
        }
        return $result . "\n" . count($this->bot) . ' users with an email and a password are no real users' . "\n\n";
    }

    /**
     * @return array the number of taken objects that each real user owns by the user id
     */
    private function owned_counts(): array
    {
        $result = [];
        foreach ($this->sel as $knd => $ids) {
            foreach ($ids as $id => $why) {
                $usr_id = (int)($this->row[$knd][$id]['user_id'] ?? 0);
                $result[$usr_id] = ($result[$usr_id] ?? 0) + (int)($why == self::BY_OWNER);
            }
        }
        return $result;
    }

    /**
     * @param int $usr_id the id of the real user
     * @return int the number of own versions of the real user that change at least one field
     */
    private function own_version_count(int $usr_id): int
    {
        $result = 0;
        foreach ($this->usr_row as $rows) {
            foreach ($rows as $own) {
                $result += (int)array_key_exists($usr_id, $own);
            }
        }
        return $result;
    }

    /**
     * @return string the owners that are not real users of the taken objects and of the not taken objects
     */
    private function report_owners(): string
    {
        $taken = [];
        $not_taken = [];
        // a ref has no owner
        $owned = array_diff_key($this->row, [self::REF => []]);
        foreach ($owned as $knd => $rows) {
            foreach ($rows as $id => $row) {
                $usr_id = (int)$row['user_id'];
                if (!array_key_exists($usr_id, $this->usr) and isset($this->sel[$knd][$id])) {
                    $taken[$usr_id] = ($taken[$usr_id] ?? 0) + 1;
                } elseif (!array_key_exists($usr_id, $this->usr)) {
                    $not_taken[$usr_id] = ($not_taken[$usr_id] ?? 0) + 1;
                }
            }
        }
        $result = $this->report_owner_table('owners that are not real users of taken objects', $taken);
        $result .= $this->report_owner_table('owners that are not real users of not taken objects'
            . ' (add one with --include-user)', $not_taken);
        return $result;
    }

    /**
     * @param string $title the title of the table
     * @param array $cnt the number of objects by the user id
     * @return string the table of the owners with the most objects
     */
    private function report_owner_table(string $title, array $cnt): string
    {
        arsort($cnt);
        $result = '## ' . $title . "\n\n| id | name | objects |\n| --- | --- | --- |\n";
        foreach (array_slice($cnt, 0, self::REPORT_OWNERS, true) as $usr_id => $obj_cnt) {
            $result .= '| ' . $usr_id . ' | ' . ($this->usr_nam[$usr_id] ?? 'no owner') . ' | ' . $obj_cnt . " |\n";
        }
        return $result . "\n" . count($cnt) . ' owners in total' . "\n\n";
    }

    /**
     * @return array the line of each skipped object with the reason
     */
    private function skipped_lines(): array
    {
        $result = [];
        foreach ($this->skp as $knd => $ids) {
            foreach ($ids as $id => $why) {
                $result[] = 'the ' . $knd . ' ' . $id . ' ' . $why;
            }
        }
        return $result;
    }

    /**
     * @param string $title the title of the list
     * @param array $lines the lines of the list
     * @return string the markdown list
     */
    private function report_list(string $title, array $lines): string
    {
        $result = '## ' . $title . "\n\n";
        foreach ($lines as $line) {
            $result .= '- ' . $line . "\n";
        }
        if ($lines == []) {
            $result .= 'none' . "\n";
        }
        return $result . "\n";
    }

    /**
     * @return string the number of rows of the real users that are not converted
     */
    private function report_not_converted(): string
    {
        $result = "## not converted rows of the real users\n\n"
            . "the views and components of 0.0.2 have component types that 0.0.3 no longer has and the sandbox rows"
            . " without an own field are exclusions or view settings\n\n| table | rows |\n| --- | --- |\n";
        foreach ($this->cnt as $tbl => $row_cnt) {
            $result .= '| ' . $tbl . ' | ' . $row_cnt . " |\n";
        }
        return $result;
    }


    /*
     * helper
     */

    /**
     * @param string $tbl the old table
     * @param string $id_fld the id field to key the rows or an empty string for a list
     * @param array $usr_ids the users whose rows are read or an empty list for all rows
     * @return array|false the rows or false if the query has failed, which is reported
     */
    private function table_rows(string $tbl, string $id_fld, array $usr_ids = []): array|false
    {
        $sql = sql::SELECT . ' * ' . sql::FROM . ' `' . $tbl . '`';
        if ($usr_ids != []) {
            $par_lst = implode(',', array_fill(0, count($usr_ids), '?'));
            $sql .= ' ' . sql::WHERE . ' user_id ' . sql::IN . ' (' . $par_lst . ')';
        }
        $result = $this->rows($sql, $usr_ids);
        if ($result !== false and $id_fld != '') {
            $result = array_column($result, null, $id_fld);
        }
        return $result;
    }

    /**
     * @param array $row the old user row
     * @return string the domain of the email, which is the only part of the email that the report shows
     */
    private function domain(array $row): string
    {
        return $this->cell(substr((string)strrchr(trim((string)$row['email']), self::EMAIL_SIGN), 1));
    }

    /**
     * @param string|null $txt a text of the old database e.g. a user name
     * @return string the shortened text on one line without a markdown table separator
     */
    private function cell(?string $txt): string
    {
        $one_line = trim(preg_replace('/\s+/u', ' ', str_replace('|', '/', $this->text($txt))));
        $result = mb_substr($one_line, 0, self::REPORT_NAME_CHARS);
        if ($result != $one_line) {
            $result .= '...';
        }
        return $result;
    }

    /**
     * @param string $sql the select statement with a ? for each parameter
     * @param array $par the parameters of the statement
     * @return array|false the rows or false if the query has failed, which is reported
     */
    private function rows(string $sql, array $par = []): array|false
    {
        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($par);
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            $result = $this->fail('the query ' . $sql . ' has failed: ' . $e->getMessage());
        }
        return $result;
    }

    /**
     * @param array $row an old row with the user id of the owner
     * @return bool true if the owner of the row is a real user
     */
    private function is_real_owner(array $row): bool
    {
        return array_key_exists((int)($row['user_id'] ?? 0), $this->usr);
    }

    /**
     * @param array $row an old row with the excluded field
     * @return bool true if the row is excluded
     */
    private function is_excluded(array $row): bool
    {
        return ((int)($row['excluded'] ?? 0) == 1);
    }

    /**
     * @return array the kind and the id of each taken object
     */
    private function taken_list(): array
    {
        $result = [];
        foreach ($this->sel as $knd => $ids) {
            foreach (array_keys($ids) as $id) {
                $result[] = [$knd, $id];
            }
        }
        return $result;
    }

    /**
     * @param string|null ...$ids the old ids of the objects that are linked
     * @return string the key of a link object e.g. a formula assignment by its formula and phrase
     */
    private function link_key(?string ...$ids): string
    {
        return implode('/', array_map('intval', $ids));
    }

    /**
     * @param string|null $from_id the old phrase id of the from side
     * @param string|null $vrb_id the old verb id, which is negative if the triple is read from the to side
     * @param string|null $to_id the old phrase id of the to side
     * @return string the key of the triple read from the from side
     */
    private function triple_key(?string $from_id, ?string $vrb_id, ?string $to_id): string
    {
        $result = $this->link_key($from_id, $vrb_id, $to_id);
        if ((int)$vrb_id < 0) {
            $result = $this->link_key($to_id, (string)-(int)$vrb_id, $from_id);
        }
        return $result;
    }

    /**
     * @param array $row the old triple row, whose verb id is negative if it is read from the to side e.g. "Bank -2 UBS"
     * @return array the triple row read from the from side e.g. "UBS is a Bank"
     */
    private function turned_triple(array $row): array
    {
        $result = $row;
        if ((int)$row['verb_id'] < 0) {
            $result['from_phrase_id'] = $row['to_phrase_id'];
            $result['to_phrase_id'] = $row['from_phrase_id'];
            $result['verb_id'] = (string)-(int)$row['verb_id'];
            // the old code has created the name of such a triple without the verb e.g. "Bank  UBS"
            $result['name'] = null;
        }
        return $result;
    }

    /**
     * @param string $txt a comma separated list of ids e.g. 95,604,611
     * @return array the ids as integers
     */
    private function id_list(string $txt): array
    {
        $result = [];
        foreach (explode(',', $txt) as $id_txt) {
            if (trim($id_txt) != '') {
                $result[] = (int)$id_txt;
            }
        }
        return $result;
    }

    /**
     * @param string|null $txt a text of the old database, which may be utf-8 encoded twice e.g. "NestlÃ©"
     * @return string the text with each character encoded once and without leading or trailing spaces
     */
    private function text(?string $txt): string
    {
        $result = (string)$txt;
        $raw = '';
        $is_latin1 = true;
        foreach (mb_str_split($result) as $chr) {
            $byte = $this->latin1_byte($chr);
            $is_latin1 = ($is_latin1 and $byte !== '');
            $raw .= $byte;
        }
        if ($is_latin1 and $raw != $result and mb_check_encoding($raw, 'UTF-8')) {
            $result = $raw;
        }
        return trim($result);
    }

    /**
     * @param string $chr one utf-8 character
     * @return string the byte that MySQL latin1 has for the character or an empty string if it has none
     */
    private function latin1_byte(string $chr): string
    {
        if ($this->lat == []) {
            for ($byte = 0; $byte < 256; $byte++) {
                $lat_chr = mb_convert_encoding(chr($byte), 'UTF-8', 'Windows-1252');
                if (in_array($byte, self::LATIN1_CONTROL_BYTES)) {
                    $lat_chr = mb_chr($byte, 'UTF-8');
                }
                $this->lat[$lat_chr] = chr($byte);
            }
        }
        return $this->lat[$chr] ?? '';
    }

    /**
     * @param string $txt the reason why the conversion cannot continue
     * @return bool false to stop the conversion
     */
    private function fail(string $txt): bool
    {
        fwrite(STDERR, $txt . PHP_EOL);
        return false;
    }

}

$opt_names = array_map(fn(string $opt_name) => $opt_name . ':', convert_v002::OPTIONS);
$opt_optional = array_map(fn(string $opt_name) => $opt_name . '::', convert_v002::OPTIONS_OPTIONAL);
$opt = getopt('', array_merge($opt_names, $opt_optional));
exit(new convert_v002()->run($opt ?: []));
