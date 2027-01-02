<?php

/*

    test/unit/install_steps_tests.php - unit testing of the steps of the install of a pod
    ---------------------------------

    script/install.sh installs a pod on the server itself and the ansible role of deploy/ansible from another computer,
    so both run the same scripts of the program in the same order e.g. the update of the pinned pages as the last step
    that changes the pod and the check of its pages (bin/pod_check.php) and of its job scheduler (bin/job_check.php) as
    the last steps; the check of the database (test/test_installation.php) runs before the full load and the scheduler
    and names each row with a code id that differs from the list.csv of its class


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
use Zukunft\ZukunftCom\test\php\const\paths as test_paths;

include_once paths::SHARED_CONST . 'env.php';
include_once paths::SERVICE . 'config.php';
include_once paths::MODEL_COMPONENT . 'component_type.php';
include_once paths::MODEL_VIEW . 'view.php';
include_once paths::SHARED_CONST . 'views.php';
include_once paths::SHARED_CONST_FIELDS . 'component_fields.php';
include_once paths::SHARED_CONST_FIELDS . 'fields.php';
include_once paths::SHARED_CONST_FIELDS . 'view_fields.php';
include_once paths::SHARED_TYPES . 'component_types.php';
include_once paths::SHARED . 'library.php';
include_once paths::SHARED . 'url_var.php';
include_once test_paths::CREATE . 'test_pinned_ids.php';
include_once TEST_PHP_PATH . 'test_app.php';

use FilesystemIterator;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use Zukunft\ZukunftCom\main\php\cfg\component\component_type;
use Zukunft\ZukunftCom\main\php\cfg\view\view;
use Zukunft\ZukunftCom\main\php\service\config;
use Zukunft\ZukunftCom\main\php\shared\const\fields\component_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\view_fields;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\types\component_types;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\test\php\const\files as test_files;
use Zukunft\ZukunftCom\test\php\create\test_pinned_ids;
use Zukunft\ZukunftCom\test\php\test_app;
use Zukunft\ZukunftCom\test\php\utils\test_base;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;

class install_steps_tests
{
    // the keys of an ansible task that runs a command or that imports the tasks of another file of the role
    const string ANSIBLE_COMMAND = 'ansible.builtin.command';
    const string ANSIBLE_IMPORT = 'ansible.builtin.import_tasks';
    // the key of the tasks of a block e.g. the one whose rescue names the task that has stopped the install, and of the
    // tasks of its rescue
    const string ANSIBLE_BLOCK = 'block';
    const string ANSIBLE_RESCUE = 'rescue';
    // the key of the vars of a block e.g. the patterns of the result of the install, and of the name of a task
    const string ANSIBLE_BLOCK_VARS = 'vars';
    const string ANSIBLE_NAME = 'name';
    // the key of the command of a task with arguments e.g. the composer install with its folder
    const string ANSIBLE_CMD = 'cmd';
    // the key of the condition of a task and the conditions of an initial install with and without the tests
    const string ANSIBLE_WHEN = 'when';
    const string WHEN_INITIAL = 'zukunft_initial_install | bool';
    const string WHEN_INITIAL_TESTS = self::WHEN_INITIAL . ' and zukunft_run_tests | bool';
    const string WHEN_FULL_LOAD = self::WHEN_INITIAL_TESTS . " and zukunft_env != 'prod'";
    // the id of the install that the role gives to a test script and the same by install.sh in docker
    const string ROLE_TESTS_ENV = 'environment: "{{ zukunft_initial_tests_env }}"';
    const string DOCKER_TESTS_ENV = 'withAdminLogin docker compose exec -e ' . test_app::INSTALL_ID_ENV . '=';
    // the switch of the role for the tests as install.sh ansible writes it
    const string VARS_TESTS_ON = 'zukunft_run_tests: true';
    // a switch of the role used without "| bool", which fails with a value of the command line, because it is a text
    const string SWITCH_NO_BOOL_PATTERN = '/(?:when:|that:|and|or|if) (?:zukunft_(?:initial_install|reset_existing_db'
        . '|run_tests|manage_\w+|certbot_staging|certbot_redirect))\b(?! \| bool)/';
    const string SAMPLE_SWITCH_NO_BOOL = 'when: zukunft_initial_install and zukunft_db == \'postgres\'';
    // a php package in the list of the role and the one command of install.sh that installs them
    const string ROLE_PHP_PACKAGE_PATTERN = '/^  - (php-\w+|libapache2-mod-php)$/m';
    const string INSTALL_PHP = 'installAndConfigurePhp';
    const string INSTALL_PACKAGES_PATTERN = '/^\s*aptGet install -y (.+)$/m';
    const string SAMPLE_INSTALL_PHP_TWICE = "    aptGet install -y php-cli\n    aptGet install -y php-zip\n";
    // a script of the program in a command of the role e.g. "php {{ zukunft_www_root }}/test/test.php" with its
    // sub-command e.g. "update-pinned-pages" of server_admin.sh
    const string ROLE_SCRIPT_PATTERN = '/\{\{ zukunft_www_root \}\}\/(\S+)( [a-z-]+)?/';
    // a call of a script of the program at the start of a line of install.sh e.g. runPhp "$WWW_ROOT/test/test.php",
    // the same call whose errors are counted (runAndCountErrors) or "$WWW_ROOT/script/server_admin.sh"
    // update-pinned-pages, so that a comment or the path of the sudoers entry is no step
    const string INSTALL_SCRIPT_PATTERN = '/^\s*(?:runAndCountErrors )?(?:withAdminLogin )?(?:keepAwake )?'
        . '(?:php |runPhp )?"\$WWW_ROOT\/([^"]+)"( [a-z-]+)?/m';
    // a php script of the program that runs as root: in install.sh without runPhp, in the container without the user
    // www-data and in the role without runuser, because root would follow a link of the web user e.g. in its cache
    const array ROOT_PHP_PATTERNS = [
        '/^.*\bphp "\$WWW_ROOT\/.*$/m',
        '/^.*docker compose exec app php .*$/m',
        '/^.*(?<!runuser -u \{\{ zukunft_web_user \}\} -- )php \{\{ zukunft_www_root \}\}.*$/m',
    ];
    const string SAMPLE_ROOT_PHP = 'runAndCountErrors php "$WWW_ROOT/test/reset_db.php"';
    const string SAMPLE_DOCKER_ROOT_PHP = 'runAndCountErrors docker compose exec app php test/reset_db.php';
    const string SAMPLE_ROLE_ROOT_PHP = 'ansible.builtin.command: php {{ zukunft_www_root }}/test/reset_db.php';
    // a composer install of root that runs the plugins and scripts of the packages
    const string COMPOSER_ROOT_PATTERN = '/^.*\bcomposer install\b(?!.*--no-plugins --no-scripts).*$/m';
    // the line of the summary of a php script that names its errors e.g. "3 test errors", as the role counts it,
    // because the php scripts end with the exit code 0 also after an error
    const string ROLE_ERRORS_PATTERN = '^([0-9]+) (?:test|internal) errors$';
    // the same line as install.sh counts it with awk, which has no group without capture
    const string INSTALL_ERRORS_PATTERN = '^[0-9]+ (test|internal) errors';
    // the errors of the summary of a php script for the test of the count
    const int SAMPLE_TEST_ERRORS = 3;
    const int SAMPLE_INTERNAL_ERRORS = 2;
    // a line of the output that names a number of errors within the text of an error, so no line of the summary
    const string SAMPLE_ERROR_TEXT = 'ERROR internal the import has stopped after 3 test errors';
    // the vars of the role with the patterns of the error texts and of the report of each script (report.yml)
    const string ROLE_ERROR_PATTERN = 'zukunft_error_pattern';
    const string ROLE_ERROR_LINE_BREAK = 'zukunft_error_line_break';
    const string ROLE_LINE_SECONDS = 'zukunft_line_seconds';
    const string ROLE_SUMMARY_BLOCK = 'zukunft_summary_block';
    // an error as a test writes it, each line after the seconds since the start of the script and followed by the
    // time of the test, and the same error as one line as the role shows it
    const string SAMPLE_TIMED_ERROR = "42251.8770 ERROR a read test: \n42251.8770 diff: number 1 != 2, \n"
        . "42251.8770 actual: 1, \n42251.8770 expected: 2\n42251.8770 , took 0.0444 seconds\n";
    const array SAMPLE_ERROR_LINES = ['ERROR a read test: diff: number 1 != 2, actual: 1, expected: 2'];
    // a line of a slow test that names an error, which is no error
    const string SAMPLE_TIMEOUT_LINE = "42251.9200 timeout: the ERROR page is shown, took 0.0428 of max 0.03 sec\n";
    // the summary of a test script after its tests (test_base::dsp_result) with the times by section
    const string SAMPLE_SUMMARY_BLOCK = "120.5 seconds for testing zukunft.com\nload page: 2 sec\n"
        . "9543 test cases at 03:37:00 2027-01-01\n1 timeouts\n0 test errors\n0 internal errors\n";
    // a task name with an unquoted " #", which yaml reads as the start of a comment, so that the log shows only the
    // start of the name e.g. "Check that no secret contains a"
    const string ROLE_NAME_CUT_PATTERN = '/^\s*- name: [^"\'\n][^\n]* #/m';
    const string SAMPLE_NAME_CUT = "- name: Check that no secret contains a # or a line break\n";
    const array SAMPLE_NAMES_CUT = ['- name: Check that no secret contains a #'];
    // the condition of a task of the role that runs only for mariadb and the end of its name, because the log of a
    // postgres install shows the skipped tasks, which would else look like an install of mariadb
    const string ROLE_WHEN_MARIADB = "zukunft_db == 'mariadb'";
    const string ROLE_SKIPPED_FOR_POSTGRES = ', skipped for postgres';
    const string SAMPLE_MARIADB_TASK = "- name: Ensure the zukunft mariadb database exists\n"
        . "  when: zukunft_db == 'mariadb'\n";
    const array SAMPLE_MARIADB_NAMES = ['Ensure the zukunft mariadb database exists'];
    // the packages of the role for each database, with the php extension of mysqli, which the unit tests of the check
    // of the installed pod use also with postgres (sql_tests::mysql_stub), but without the server of mariadb
    const string ROLE_PACKAGES = 'zukunft_packages';
    const string ROLE_PHP_MYSQL = 'php-mysql';
    const string ROLE_MARIADB_SERVER = 'mariadb-server';
    // the last step of an install that changes the pod, because the reset, the tests and the full load may change the
    // ids of the views
    const string PINNED_PAGES_STEP = 'script/server_admin.sh update-pinned-pages';
    // the check of the installed pod without a change of its database and the check of its pages by http
    const string INSTALLATION_CHECK_STEP = 'test/test_installation.php';
    const string POD_CHECK_STEP = 'bin/pod_check.php';
    // the last steps of an install, because they check the pod as the install has left it: first its pages and then a
    // job that the scheduler must execute
    const string JOB_CHECK_STEP = 'bin/job_check.php';
    const array CHECK_STEPS = [self::POD_CHECK_STEP, self::JOB_CHECK_STEP];
    // the functions of install.sh that start the scheduler, that check the database and that check the pod, and the
    // task file and the condition of the role for the scheduler
    const string INSTALL_JOBS = 'installBackendJobScheduler';
    const string INSTALL_CHECK_DB = 'testDatabase';
    const string INSTALL_CHECK = 'testInstallation';
    const string ROLE_JOBS = self::ANSIBLE_IMPORT . ': jobs.yml';
    const string WHEN_JOBS = 'zukunft_manage_jobs | bool';
    const string TEST_STEP = 'test/test.php';
    const string FULL_LOAD_STEP = 'test/test_full_load.php';
    // the one-time import of the users and the data of 0.0.2 for the release 0.0.3 (docs/install.md)
    const string IMPORT_V002_STEP = 'bin/import_v0.0.2.php';
    // the function of install.sh with the full load, which is skipped on prod, and the end of this condition
    const string INSTALL_LOAD = 'loadZukunft';
    const string INSTALL_IF_END = "\n    fi\n";
    // the files of 0.0.2 beside install.sh
    const string DATA_V002_DIR = 'zukunft_0_0_2_data' . DIRECTORY_SEPARATOR;
    // the new password hashes of the users of 0.0.2, in the start folder and in the data folder
    const string USER_HASH_FILE = 'zukunft_v0.0.2_user_hash.csv';
    const string SAMPLE_USER_HASH = "user_name,password_hash\ntimon,dummy-hash-of-the-test-only\n";
    const string SAMPLE_USER_HASH_DIR = "user_name,password_hash\ntimon,dummy-hash-of-the-data-folder\n";
    // with the names of the files that the import gets and with the copy of the files without the change of the owner
    const string USER_HASH_CALL = 'CURRENT_DIR=$PWD; ENV=prod; IMPORT_DIR=; trap showResult EXIT; '
        . 'runPhp() { echo "$*"; cat; ls "$3" 2> /dev/null; echo "files end"; }; '
        . 'install() { [[ "$1" == -d ]] || cp "${@:7}"; }; ' . self::INSTALL_LOAD . '; echo "copy: $IMPORT_DIR"';
    const string USER_HASH_STEP = self::IMPORT_V002_STEP . ' --user-hash=php://stdin ';
    const string IMPORT_V002_DIR = '/var/lib/zukunft/import_v0.0.2';
    const array SAMPLE_V002_FILES = ['zukunft_v0.0.2_data_timon.json', 'zukunft_v0.0.2_users.json'];
    // the data json of all users, which no user can import
    const string SAMPLE_V002_ALL = 'zukunft_v0.0.2.json';
    // the function of install.sh that runs the tests, run together with the full load for an environment and with a php
    // command that only writes the name of its script and the id of the install that the process gets
    const string INSTALL_TEST = 'testZukunft';
    const string INSTALL_TESTS_CALL = 'ENV=%s; IMPORT_DIR=; runPhp() { echo "${1##*/} id=$(printenv '
        . test_app::INSTALL_ID_ENV . ')"; }; ' . self::INSTALL_TEST . '; ' . self::INSTALL_LOAD;
    const string INSTALL_TESTS_PATTERN = '/^(\w\S*\.php) id=(\w*)$/m';
    // the function of install.sh that creates the database, run with commands that only write their parameters: sudo
    // answers the question for the database with the number of the found databases, a text if the question fails
    const string INSTALL_POSTGRES = 'installAndConfigurePostgresql';
    const string INSTALL_POSTGRES_STUBS = 'apt-get() { :; }; sleep() { :; }; psql() { :; }' . "\n"
        . 'rememberPackages() { :; }; rememberPod() { :; }; TERMINAL=2' . "\n"
        . 'sudo() { echo "$*" >&2; if [[ "$*" == *pg_database* ]]; then echo "$DB_COUNT"; fi; }' . "\n";
    const array INSTALL_POSTGRES_FUNCTIONS = ['show', 'stopInstall', 'aptGet', 'setPostgresUser', 'writeDbSetupEnv',
        'checkDatabase', self::INSTALL_POSTGRES];
    const string SAMPLE_APP_PASSWORD = 'dummy-password-of-the-pod-user';
    // the owner of the tables and its login file, which the scripts of root and the role share
    const string DB_OWNER_APP = 'WITH OWNER zukunft ENCODING';
    const string DB_OWNER_SETUP = 'WITH OWNER zukunft_setup ENCODING';
    const string DB_SETUP_ENV_PATTERN = '/^PGSQL_SETUP_USERNAME=zukunft_setup\nPGSQL_SETUP_PASSWORD=([0-9a-f]{64})\n$/';
    const string DB_SETUP_ENV_PATH = '/etc/zukunft/db_setup.env';
    const string SQL_DROP_DATABASE = 'DROP DATABASE';
    const string SQL_CREATE_DATABASE = 'CREATE DATABASE';
    const string DB_FOUND = '1';
    const string DB_MISSING = '0';
    const string DB_UNKNOWN = '';
    // bash reads the .env given as the first parameter and ends with the exit code of the first failed line
    const string ENV_SOURCE = 'set -e; source "$1"';
    const string SAMPLE_ENV_COMMENT = "BRANCH=develop# max age\n";
    // a key at the start of a line, so not the "{{ prefix }}_HOST=" of the template of the role
    const string ENV_KEY_PATTERN = '/^([A-Z0-9_]+)=/m';
    const string SAMPLE_KEY_UNKNOWN = 'WEB_USERS';
    const int EXIT_NO_COMMAND = 127;
    // the functions of install.sh that stop an install, run with commands that change nothing outside the temp folder;
    // git and the php script end with the given exit code
    const string INSTALL_STOP_STUBS = 'source ' . self::SET_ENV . "\n"
        . 'sleep() { :; }; systemctl() { :; }; install() { echo "install $*"; }; systemd-inhibit() { :; }' . "\n"
        . 'git() { return "$SAMPLE_EXIT"; }; runPhp() { return "$SAMPLE_EXIT"; }' . "\n"
        . 'ERRORS=0; ENV=dev; CURRENT_DIR=$PWD; WWW_ROOT=$PWD/html; ZUKUNFT_GIT_DIR=$PWD/html.git' . "\n"
        . 'APACHE_DEFAULT_PAGE=$PWD/default.html; DEFAULT_WWW_ROOT=$WWW_ROOT; DEFAULT_GIT_DIR=$ZUKUNFT_GIT_DIR' . "\n"
        . 'BASE_ENV=; ENV_DIR=; ENV_FILE=$PWD/zukunft.com/.env; FINISHED=false; DEFAULT_DATABASE=zukunft' . "\n"
        . 'TERMINAL=2; FAILURES=; LOG_FILE=$PWD/log/install.log; PACKAGES_BEFORE=; FAILED_COMMAND=; FAILED_DEPTH=0'
        . "\n" . 'PROGRESS_SECONDS=10; PROGRESS_PID=; ACTION=installation; INSTALLED_ENV=; TARGET_HOST=; ANSIBLE=' . "\n"
        . 'POD_FILE=$PWD/installed_pod; LAST_EXIT_CODE=0; ENV_COPY=; REPO_URL=' . "\n"
        // the tests run with the .env of the pod of the developer
        . 'OS=; DB=' . "\n";
    const array INSTALL_STOP_FUNCTIONS = ['stopInstall', 'showError', 'runAndCountErrors', 'showSettings', 'readVar',
        'checkEnv', 'checkDb', 'checkWwwRoot', self::INSTALL_CLONE, 'stopAfterFailedReset', self::INSTALL_BLANK, 'keepEnv',
        'findExistingEnv', 'askChoice', 'askSettings', 'initEnvironment', self::INSTALL_PREPARE, self::INSTALL_SETUP,
        'startLog', 'show', 'onTerminal', 'showLogEnd', 'countErrors', 'countFailedCommand', 'showResult',
        'rememberPackages', 'aptGet', 'updateDebian', 'setPostgresUser', 'startProgress', 'stopProgress',
        'showProgress', 'installedType', 'askExistingPod', 'upgradePod', 'stopAfterFailedUpgrade',
        'removeExistingPod', 'restoreEnv', 'cloneCheckout', 'hasProgram', 'hasGitDir', 'isInstalled', 'wwwRootFiles',
        'copyEnv', 'runUninstall', 'removeOldProgram', 'hasUninstall', self::INSTALL_DATA_V002, self::INSTALL_LOAD,
        self::INSTALL_TEST, 'withAdminLogin', 'keepAwake', 'errorReason', 'outputEnd', 'installCollections'];
    // the setup, the tests and the full load with a php that only names its script and the password that it gets;
    // without the password of the developer, which the .env gives to the process of this test
    const string TESTS_LOGIN_CALL = 'unset ADMIN_PW; ENV=%s; IMPORT_DIR=; '
        . 'runPhp() { echo "${1##*/} pw=$(printenv ADMIN_PW)"; }; '
        . self::INSTALL_SETUP . '; ' . self::INSTALL_TEST . '; ' . self::INSTALL_LOAD;
    const string TESTS_LOGIN_PATTERN = '/^\S+\.php pw=.*$/m';
    const array TESTS_LOGIN_DEV = ['reset_db.php pw=', 'test.php pw=' . self::SAMPLE_ADMIN_PW,
        'test.php pw=' . self::SAMPLE_ADMIN_PW, 'test_full_load.php pw=' . self::SAMPLE_ADMIN_PW,
        'import_v0.0.2.php pw='];
    const array TESTS_LOGIN_PROD = ['reset_db.php pw=', 'test.php pw=' . self::SAMPLE_ADMIN_PW,
        'import_v0.0.2.php pw='];
    // the tests end with an error, which the install names with the failed command
    const string TESTS_LOGIN_FAILED_CALL = 'unset ADMIN_PW; ENV=dev; FINISHED=true; trap showResult EXIT; '
        . 'runPhp() { echo "0 internal errors"; }; ' . self::INSTALL_SETUP
        . '; countErrors; runPhp() { return 3; }; ' . self::INSTALL_TEST;
    const string ROLE_ADMIN_PW = 'vault_admin_pw';
    const string ANSIBLE_STDIN = 'stdin';
    // reads the .env of a folder like the program and shows two of its values
    const string ENV_READ_CODE = 'function log_err(string $txt): void {} define("ROOT_PATH", $argv[1]); '
        . 'require $argv[2]; echo ADMIN_PW . "|" . getenv(ENV_ALLOW_SETUP);';
    const string ENV_READ_CALL = 'export ADMIN_PW="$1" ZUKUNFT_ALLOW_SETUP=true; shift; "$@"';
    // the function of install.sh with the folder of the files of 0.0.2 and how the role gets this folder
    const string INSTALL_DATA_V002 = 'dataFolderV002';
    const string INSTALL_ROLE_V002 = '-e "{\"zukunft_v002_dir\": \"$(' . self::INSTALL_DATA_V002 . ')\"}"';
    const string ROLE_DATA_V002 = 'zukunft_v002_dir';
    // the task keys that hide the hashes and the personal data and that remove the copy also after an error
    const string ANSIBLE_NO_LOG = 'no_log';
    const string ANSIBLE_DIFF = 'diff';
    const string ANSIBLE_COPY = 'ansible.builtin.copy';
    const string ANSIBLE_ALWAYS = 'always';
    const string ANSIBLE_ABSENT = 'absent';
    const string INSTALL_CLONE = 'cloneZukunft';
    const string INSTALL_BLANK = 'blankLogins';
    const string INSTALL_ANSIBLE = 'runAnsible';
    const string INSTALL_CHECK_ROOT = 'checkWwwRoot';
    const string INSTALL_SETUP = 'installZukunft';
    // the settings with which install.sh stops and the ones with which it goes on
    const array SAMPLE_SETTINGS_REFUSED = ['BRANCH=master; checkEnv', 'ENV=other; checkEnv', 'DB=MySQL; checkDb',
        'WWW_ROOT=; checkWwwRoot'];
    const array SAMPLE_SETTINGS_FINE = ['BRANCH=develop; checkEnv', 'DB=postgres; checkDb',
        'ANSIBLE=true; DB=MySQL; checkDb'];
    const string WWW_FOLDER = 'html';
    const string WWW_PAGE = self::WWW_FOLDER . DIRECTORY_SEPARATOR . 'index.html';
    const string SAMPLE_DEFAULT_PAGE = "the default page of apache\n";
    const string SAMPLE_OTHER_PAGE = "the page of the admin\n";
    const string CHECKOUT_ENV = 'zukunft.com' . DIRECTORY_SEPARATOR . '.env';
    const string SAMPLE_DEPLOYED_ENV = "ADMIN_PW=dummy-password-of-the-test-only\nPOD_SECRET=dummy-secret\n";
    // the condition of the role that refuses to recreate a database of prod or test
    const string ROLE_RESET_ONLY_DEV = "- not (zukunft_env != 'dev' and zukunft_reset_existing_db | bool)";
    // the switch of the role as install.sh ansible writes it
    const string VARS_RESET_ON = 'zukunft_reset_existing_db: true';
    const string VARS_RESET_OFF = 'zukunft_reset_existing_db: false';
    // the copy of the prod database to test, run with commands that only write their parameters: runuser answers the
    // check of the pages with the given summary and the question for a database with one
    const string COPY_PROD_DB = 'script' . DIRECTORY_SEPARATOR . 'copy_prod_db.sh';
    const string COPY_PROD_DB_ADMIN = 'script' . DIRECTORY_SEPARATOR . 'server_admin.sh';
    const string COPY_PROD_DB_STUBS = 'id() { echo 0; }; find() { :; }; systemctl() { :; }' . "\n"
        . 'ssh() { echo "ssh $*" >&2; }; psql() { echo "psql $*"; }; pg_restore() { :; }' . "\n"
        . 'runuser() { echo "runuser $*" >&2; case "$*" in *pod_check*) echo "$CHECK" ;;'
        . ' *pg_database*) echo 1 ;; esac; }' . "\n";
    const string SAMPLE_PROD_SSH = 'copy@prod.example.org';
    // a complete .env of a test pod with a dummy password
    const array SAMPLE_COPY_ENV = [
        ENVIRONMENT => ENV_UA,
        ENV_DB => 'postgres',
        ENV_PROD_DB_SSH => self::SAMPLE_PROD_SSH,
        ENV_PGSQL_DATABASE => 'zukunft',
        ENV_PGSQL_USERNAME => 'zukunft',
        ENV_PGSQL_PASSWORD => 'dummy-password-of-the-test-only',
        ENV_PGSQL_HOST => 'localhost'
    ];
    // the .env values with which no copy is allowed
    const array SAMPLE_COPY_REFUSED = [
        [ENVIRONMENT => ENV_PROD],
        [ENVIRONMENT => ENV_DEV],
        [ENVIRONMENT => ''],
        [ENV_DB => 'MySQL'],
        [ENV_PROD_DB_SSH => ''],
        [ENV_PGSQL_DATABASE => 'zukunft; DROP DATABASE postgres'],
        [ENV_PGSQL_HOST => 'db.example.org']
    ];
    // the only command for the prod server
    const string COPY_SSH_PATTERN = '/^ssh .*$/m';
    const string COPY_SSH_CALL = 'ssh -T -o BatchMode=yes -- ' . self::SAMPLE_PROD_SSH
        . ' pg_dump --format=custom --no-owner --no-acl'
        . ' --exclude-schema=zukunft --exclude-schema=zukunft_admin zukunft';
    const string COPY_CLEAN = 'clean_prod_copy.sql';
    const string COPY_SWITCH = 'RENAME TO zukunft_old';
    const string COPY_SWITCH_BACK = 'ALTER DATABASE zukunft_old RENAME TO zukunft;';
    // the upgrade removes the maintenance page, which the check would else find instead of the start page
    const array COPY_CHECK_ORDER = ['server_admin.sh upgrade-database', self::POD_CHECK_STEP];
    const string CHECK_FINE = "392 pages checked of http://localhost/\n0 test errors";
    const string CHECK_ERRORS = "392 pages checked of http://localhost/\n1 test errors";
    const string CHECK_STOPPED = 'check the pages of http://localhost/';
    // what the clean-up of the copy has to change
    const array COPY_CLEAN_PARTS = ['email ', 'email_alternative ', 'ip_address ', 'password ', 'activation_key ',
        'official_id ', "'official_id'",
        'UPDATE changes', 'sessions', 'sys_log', 'db_caches', 'db_cache_pages', 'DELETE FROM jobs',
        "SET value = '" . ENV_UA . "' WHERE code_id = '" . config::ENVIRONMENT . "'"];
    const string SAMPLE_CLEAN_NO_JOBS = "UPDATE users SET email = NULL;\n";
    // the setting of the web application firewall, which without a change only writes to the log
    const string WAF_VAR = 'zukunft_waf';
    const string WAF_DEFAULT = 'detect';
    // a rule of the firewall that is switched off for all fields and one that is switched off for one field
    const string WAF_ALL_FIELDS_PATTERN = '/SecRuleRemoveBy\w+|ctl:ruleRemoveBy\w+/';
    const string WAF_FIELD_RULE = 'ctl:ruleRemoveTargetById=%s;ARGS:%s';
    const string WAF_FIELD_ALL = 'ctl:ruleRemoveTargetByTag=OWASP_CRS;ARGS:%s';
    const string WAF_RULE_SQL = '942100';
    const array WAF_SQL_FIELDS = [url_var::USER_EXPRESSION, url_var::USER_EXPRESSION_HUMAN, url_var::DESCRIPTION,
        url_var::DESCRIPTION_HUMAN];
    const array WAF_PASSWORD_FIELDS = [url_var::USER_PASSWORD, url_var::USER_PASSWORD_HUMAN,
        url_var::USER_PASSWORD_RETYPE, url_var::USER_PASSWORD_RETYPE_HUMAN];
    // no request body in a log, the methods of the api and both forward headers of server_guard::from_own_pod
    const array WAF_RULES = ['SecAuditEngine Off', 'PUT DELETE', '&REQUEST_HEADERS:X-Forwarded-For "@eq 0"',
        '&REQUEST_HEADERS:X-Real-IP "@eq 0"'];
    const string SAMPLE_WAF_ALL_FIELDS = 'SecRuleRemoveById 942100';
    // a call in install.sh that is switched off
    const string INSTALL_CALL_COMMENTED = '# php "$WWW_ROOT/test/test.php"';
    // a function of install.sh e.g. "testZukunft() {" with its lines up to the "}" at the start of a line
    const string INSTALL_FUNCTION_PATTERN = '/^(\w+)\(\) \{\n(.*?)^\}/ms';
    // a line that only calls a function e.g. "    testZukunft", so neither a comment nor a command with arguments
    const string INSTALL_CALL_PATTERN = '/^\s*(\w+)\s*$/m';
    // the function of install.sh that calls the steps of the install
    const string INSTALL_MAIN = 'main';
    // a function of install.sh that runs a script of the program, whose call in main is switched off by a comment
    const string INSTALL_FUNCTION_UNCALLED = self::INSTALL_CHECK;
    const string INSTALL_FUNCTION_COMMENTED = "main() {\n    #" . self::INSTALL_FUNCTION_UNCALLED . "\n}\n\n"
        . self::INSTALL_FUNCTION_UNCALLED . "() {\n"
        . '    runAndCountErrors php "$WWW_ROOT/' . self::INSTALLATION_CHECK_STEP . '"' . "\n}\n";
    // a command of the role that runs no script of the program
    const string ROLE_COMMAND_COMPOSER = 'composer install --no-dev --no-interaction';
    // the line of the sudoers entry of the web user with its commands and the path of the script in each command, which
    // is "$ADMIN_SCRIPT" in install.sh, "{{ zukunft_www_root }}/script/server_admin.sh" in the role and
    // "/var/www/html/script/server_admin.sh" in the setup by hand of server_admin/README.md
    const string SUDO_ENTRY_PATTERN = '/^.* ALL=\(root\) NOPASSWD: (.*)$/m';
    const string SUDO_SCRIPT_PATTERN =
        '/(\$ADMIN_SCRIPT|\{\{ zukunft_www_root \}\}\/script\/server_admin\.sh|\/var\/www\/html\/script\/server_admin\.sh) /';
    // the rule of the setup by hand without sub-commands, which allows the web user every sub-command and parameter
    const string SAMPLE_SUDO_SCRIPT = '/var/www/html/script/server_admin.sh';
    const string SAMPLE_SUDO_UNPINNED = 'www-data ALL=(root) NOPASSWD: ' . self::SAMPLE_SUDO_SCRIPT;
    // the only sub-commands of server_admin.sh that the web user may run as root
    const array SUDO_COMMANDS = ['update-program', 'upgrade-database', 'update-pinned-pages'];
    const string SUDO_WILDCARD = 'update-program *';
    const string SAMPLE_SUDO_WILDCARD = '$WEB_USER ALL=(root) NOPASSWD: $ADMIN_SCRIPT ' . self::SUDO_WILDCARD;
    // the rule of an install before the pinned pages, written by the script itself, and its commands
    const array SAMPLE_SUDO_OLD_COMMANDS = ['update-program', 'upgrade-database'];
    const string SAMPLE_SUDO_OLD = '$WEB_USER ALL=(root) NOPASSWD: $ADMIN_SCRIPT update-program, '
        . '$ADMIN_SCRIPT upgrade-database';
    // the call of the function of admin_sudoers.sh that writes the rule, at the start of a line or after an "if"
    const string SUDO_WRITE_PATTERN = '/^\s*(?:if )?writeAdminSudoers /m';
    // the question of install.sh for the database user and its creation, because a second install keeps the user,
    // so creating it again fails and counts as an error, while the role ensures the user (postgresql_user)
    const string INSTALL_USER_CHECK = 'SELECT 1 FROM pg_roles WHERE rolname';
    const string INSTALL_USER_CREATE = 'CREATE USER';
    // the password of the .env for a user of an earlier install, so that the pod can log in after a change
    const string INSTALL_USER_PASSWORD = 'ALTER USER';
    // a creation of the database user without the question whether it exists
    const string SAMPLE_USER_CREATE = 'sudo -u postgres psql -c "CREATE USER zukunft_user;"';
    // a second creation of the user that the first question does not cover
    const string SAMPLE_USER_CREATE_TWICE = self::INSTALL_USER_CHECK . "\n" . self::SAMPLE_USER_CREATE . "\n"
        . self::SAMPLE_USER_CREATE;
    // the fields of a view that the check of the rows with a code id reads, as a list.csv names them, and the same
    // fields in another order, because the check finds the name and the code id by the header
    const array SAMPLE_VIEW_HEADER = [view_fields::FLD_ID, view_fields::FLD_NAME, fields::FLD_CODE_ID];
    const array SAMPLE_VIEW_HEADER_SWAPPED = [view_fields::FLD_ID, fields::FLD_CODE_ID, view_fields::FLD_NAME];
    // the calculator view of the seed, the same view with the id of the word view as on zukunft.com, renamed, in the
    // order of the swapped header and without its code id
    const array SAMPLE_VIEW_ROW = [views::CALCULATOR_ID, views::CALCULATOR_NAME, views::CALCULATOR];
    const array SAMPLE_VIEW_ROW_MOVED = [views::WORD_ID, views::CALCULATOR_NAME, views::CALCULATOR];
    const array SAMPLE_VIEW_ROW_RENAMED = [views::CALCULATOR_ID, views::CALCULATOR_EDITOR_NAME, views::CALCULATOR];
    const array SAMPLE_VIEW_ROW_SWAPPED = [views::CALCULATOR_ID, views::CALCULATOR, views::CALCULATOR_NAME];
    const array SAMPLE_VIEW_ROW_NO_CODE = [views::CALCULATOR_ID, views::CALCULATOR_NAME, ''];
    // the fields of a type, whose name is the type name, and the system title type with the name of another type
    const array SAMPLE_TYPE_HEADER = [component_fields::FLD_TYPE, fields::FLD_TYPE_NAME, fields::FLD_CODE_ID];
    const array SAMPLE_TYPE_ROW = [
        component_types::SYSTEM_TITLE_ID, component_types::SYSTEM_TITLE, component_types::SYSTEM_TITLE];
    const array SAMPLE_TYPE_ROW_RENAMED = [
        component_types::SYSTEM_TITLE_ID, component_types::SYSTEM_TITLE_OBJECT_NAMED, component_types::SYSTEM_TITLE];
    // what the check of the rows with a code id names for each difference of the samples
    const string CODE_ID_MOVED = views::CALCULATOR . ' is ' . views::WORD_ID . ' ' . views::CALCULATOR_NAME
        . ' not ' . views::CALCULATOR_ID . ' ' . views::CALCULATOR_NAME . '; ';
    const string CODE_ID_RENAMED = views::CALCULATOR . ' is ' . views::CALCULATOR_ID . ' '
        . views::CALCULATOR_EDITOR_NAME . ' not ' . views::CALCULATOR_ID . ' ' . views::CALCULATOR_NAME . '; ';
    const string CODE_ID_MISSING = views::CALCULATOR . ' is missing, expected ' . views::CALCULATOR_ID . ' '
        . views::CALCULATOR_NAME . '; ';
    const string CODE_ID_UNEXPECTED = views::CALCULATOR . ' is ' . views::CALCULATOR_ID . ' '
        . views::CALCULATOR_NAME . ', but not expected; ';
    const string CODE_ID_TYPE_RENAMED = component_types::SYSTEM_TITLE . ' is ' . component_types::SYSTEM_TITLE_ID
        . ' ' . component_types::SYSTEM_TITLE_OBJECT_NAMED . ' not ' . component_types::SYSTEM_TITLE_ID . ' '
        . component_types::SYSTEM_TITLE . '; ';
    // the two rows of a code id, which the database allows, because it has no unique index on the code id of a view
    const string CODE_ID_REPEATED_ROWS = views::WORD_ID . ' ' . views::CALCULATOR_NAME . test_pinned_ids::ROWS_AND
        . views::CALCULATOR_ID . ' ' . views::CALCULATOR_NAME;
    const string CODE_ID_REPEATED = views::CALCULATOR . ' is ' . self::CODE_ID_REPEATED_ROWS . ' not '
        . views::CALCULATOR_ID . ' ' . views::CALCULATOR_NAME . '; ';
    const string CODE_ID_REPEATED_BOTH = views::CALCULATOR . ' is ' . self::CODE_ID_REPEATED_ROWS
        . test_pinned_ids::CODE_ID_ONE_ROW . '; ';
    // set_env.sh and the vault of the ansible install in the temp folder of the copy of set_env.sh, and the files of
    // one call of a function of set_env.sh in that folder
    const string SET_ENV = 'script' . DIRECTORY_SEPARATOR . 'set_env.sh';
    const string SET_ENV_FOLDER_PREFIX = 'zukunft_set_env_';
    const string ENV_FILE = '.env';
    const string ANSIBLE_FOLDER = 'deploy' . DIRECTORY_SEPARATOR . 'ansible';
    const string ANSIBLE_VAULT = self::ANSIBLE_FOLDER . DIRECTORY_SEPARATOR . 'install_vault.yml';
    const string ANSIBLE_VARS = 'vars.yml';
    const string ANSIBLE_INVENTORY = 'inventory.ini';
    // the yaml tag of the values of the vault, so that ansible never reads a {{ of a password as a template
    const string YAML_UNSAFE = '!unsafe';
    // the line with which set_env.sh asks for a key e.g. 'THIS_URL has the placeholder "http://your-server-name/"'
    const string SET_ENV_ASKED_PATTERN = '/([A-Z0-9_]+) has the placeholder/';
    // a .env with placeholders, the password of an earlier run and the hash of a server admin password, both dummies
    const string SAMPLE_KEPT_PW = 'dummy-password-of-the-test-only';
    const string SAMPLE_ENV = "THIS_URL=http://your-server-name/\nPOD_NAME=zukunft.com\nPGSQL_PASSWORD=change_me\n"
        . "POD_SECRET=\nADMIN_PW=#asked at the setup\nCO_ADMIN_PW=" . self::SAMPLE_KEPT_PW . "\n"
        . "SERVER_ADMIN_PW=dummy-hash-of-the-test-only\nSERVER_ADMIN_2_PW=hash_of_change_me\n";
    const array SAMPLE_ENV_ASKED = [ENV_THIS_URL, ENV_PGSQL_PASSWORD, ENV_POD_SECRET, ENV_ADMIN_PW, ENV_SERVER_ADMIN_2_PW];
    // the answers in the order of the questions, empty for the database password and the pod secret to create them
    // and for the login of the optional second server admin to leave it empty
    const string SAMPLE_THIS_URL = 'https://pod.example.org/';
    const string SAMPLE_ADMIN_PW = 'dummy-admin-password-of-the-test-only';
    const string SAMPLE_ENV_ANSWERS = self::SAMPLE_THIS_URL . "\n\n\n" . self::SAMPLE_ADMIN_PW . "\n\n";
    // the length of a created password (test/create_passwords.php) and of a pod secret in hex
    const array SET_ENV_CREATED_LEN = [20, 64];
    // the parameter of a new install, the answers and the settings that they give; an answer that is no choice is asked
    // again
    const array SAMPLE_INSTALLS = [
        ['OS=debian', "\n", [ENV_OS => 'debian', ENV_DB => 'postgres', ENVIRONMENT => ENV_DEV, ENV_BRANCH => 'develop',
            ENV_THIS_URL => 'http://localhost/', ENV_PGSQL_HOST => 'localhost']],
        ['OS=docker', "\n", [ENV_OS => 'docker', ENV_DB => 'postgres', ENVIRONMENT => ENV_DEV, ENV_BRANCH => 'develop',
            ENV_THIS_URL => 'http://localhost:8080/', ENV_PGSQL_HOST => 'db']],
        ['ANSIBLE=true', "mysql\nother\nprod\n", [ENV_OS => 'debian', ENV_DB => 'MySQL', ENVIRONMENT => ENV_PROD,
            ENV_BRANCH => 'master', ENV_THIS_URL => 'http://your-server-name/']],
        // without the type as a parameter it is the first question
        ['OS=', "ansible\n\ntest\n", [ENV_OS => 'debian', ENV_DB => 'postgres', ENVIRONMENT => ENV_UA,
            ENV_BRANCH => 'release', ENV_THIS_URL => 'http://your-server-name/']],
        ['OS=', "docker\n", [ENV_OS => 'docker']],
        ['OS=', "\n", [ENV_OS => 'debian', ENVIRONMENT => ENV_DEV]],
    ];
    // the questions and the last message of install.sh, with the real install command; the .env stays for the check
    const string INSTALL_ENV_CALL = 'unset -f install; trap \'rm -rf "$ENV_DIR"\' EXIT; '
        . 'askSettings; initEnvironment; FINISHED=true; showSettings; '
        . 'if [[ -n "$ENV_DIR" ]]; then cp "$ENV_FILE" .env; fi';
    const string SETTINGS_TITLE = 'The settings of this install';
    // the end of the hint of install.sh to the mails that have the placeholder of .env.example
    const string OPEN_MAILS_TITLE = 'placeholder address get lost: ';
    const array INSTALL_DEFAULTS = ['DEFAULT_WWW_ROOT' => 'WWW_ROOT', 'DEFAULT_GIT_DIR' => 'ZUKUNFT_GIT_DIR',
        'DEFAULT_DATABASE' => ENV_PGSQL_DATABASE, 'REPO_URL' => 'SOURCE_REPO_URL'];
    const string SAMPLE_PROD_ENV = "OS=debian\nDB=postgres\nENV=prod\nBRANCH=master\n";
    // the .env of an installed prod pod is the default of the questions of a reinstall; the first line of the pod file,
    // the answers and the selected type, environment, branch and database
    const string ASK_SETTINGS_CALL = 'BASE_ENV=.env; askSettings; echo "$INSTALL_TYPE $ENV $BRANCH $DB"';
    const array SAMPLE_REINSTALLS = [
        ['', '', 'direct prod master postgres'],
        ['INSTALL_TYPE=docker', '', 'docker prod master postgres'],
        ['INSTALL_TYPE=ansible', "\nmysql\n\n", 'ansible prod master MySQL'],
        ['INSTALL_TYPE=docker', "direct\ndev\n", 'direct dev develop postgres'],
    ];
    // the answers for the database and the environment of another host
    const array SAMPLE_HOST_INSTALLS = [
        '' => 'ansible prod master postgres',
        "\ntest\n" => 'ansible test release postgres',
    ];
    const string ENV_QUESTION = 'environment (dev, test, prod) [prod]';
    // the environment of the .env and the selected one
    const string HOST_ENV_CALL = 'TARGET_HOST=' . self::SAMPLE_HOST . '; BASE_ENV=.env; INSTALLED_ENV=%s; ENV=%s; '
        . 'removeExistingPod';
    // a variable of the server never answers a question
    const array INSTALL_RESET_VARS = ["\nOS=\"\"\n", "\nANSIBLE=\"\"\n", "\nTARGET_HOST=\"\"\n", "\nENV=\"\"\n", "\nDB=\"\"\n"];
    // a .env of a pod in docker without its environment, which an older .env may not have
    const string SAMPLE_REINSTALL_ENV = "OS=docker\nPGSQL_HOST=db\nTHIS_URL=http://localhost:8080/\nPGSQL_PASSWORD="
        . self::SAMPLE_KEPT_PW . "\nSERVER_ADMIN_PW=dummy-hash-of-the-test-only\nADMIN_PW=\n"
        . "ADMIN_MAIL=admin@pod.example.org\n";
    const array SAMPLE_REINSTALL_KEPT = [ENV_OS => 'debian', ENVIRONMENT => ENV_DEV, ENV_PGSQL_HOST => 'localhost',
        ENV_THIS_URL => 'http://localhost/', ENV_PGSQL_PASSWORD => self::SAMPLE_KEPT_PW,
        ENV_SERVER_ADMIN_PW => 'dummy-hash-of-the-test-only', 'ADMIN_MAIL' => 'admin@pod.example.org'];
    // the question for an installed pod and the scripts of its web root, which only write their parameters
    const string EXISTING_POD_CALL = 'BASE_ENV=$PWD/.env; askExistingPod; echo "$ACTION"';
    const string EXISTING_POD_QUESTION = '(upgrade, reinstall) [upgrade]';
    const string WWW_SCRIPTS = self::WWW_FOLDER . DIRECTORY_SEPARATOR . 'script' . DIRECTORY_SEPARATOR;
    const string SAMPLE_POD_SCRIPT_START = '#!/bin/bash' . "\n" . 'echo "${0##*/} $*"' . "\n";
    const string SAMPLE_POD_SCRIPT = self::SAMPLE_POD_SCRIPT_START . 'exit "${POD_EXIT:-0}"' . "\n";
    const string POD_UPGRADE_CALL = 'docker() { echo "docker $*"; }; testInstallation() { echo "check $OS"; }; '
        . 'testDatabase() { echo "database $OS"; }; '
        . 'startLog() { :; }; BASE_ENV=$PWD/.env; ACTION=upgrade; upgradePod';
    const array UPGRADE_DIRECT = ['server_admin.sh update-program', 'check debian'];
    const array UPGRADE_DOCKER = ['update.sh --branch=master', 'docker compose up -d --build --scale jobs=0',
        'docker compose exec app bash script/server_admin.sh upgrade-database', 'docker compose up -d jobs',
        'check docker'];
    // the output of testDatabase, which an upgrade does not call
    const array UPGRADE_NO_DB_CHECK = ['database debian', 'database docker'];
    // the uninstall of the reinstall, which removes the .env above the web root like uninstall.sh --with-data
    const string SAMPLE_UNINSTALL = self::SAMPLE_POD_SCRIPT_START . 'rm -f "$(dirname "$0")/../../.env"' . "\n";
    const string SAMPLE_UNINSTALL_REFUSED = self::SAMPLE_POD_SCRIPT_START . "exit 1\n";
    // the uninstall of the reinstall that names the answer that it gets: the name of the database, else yes
    const string SAMPLE_UNINSTALL_ANSWER = self::SAMPLE_UNINSTALL . 'read -r answer; echo "answer $answer"' . "\n";
    const string UNINSTALL_ANSWER_DB = 'answer zukunft';
    const string UNINSTALL_ANSWER_YES = 'answer yes';
    const string REINSTALL_CALL = 'unset -f install; CURRENT_DIR=/; BASE_ENV=$PWD/.env; INSTALLED_ENV=prod; '
        . 'removeExistingPod; echo "next step with $BASE_ENV"';
    const string REINSTALL_NEXT = 'next step with ';
    // an old installation without the list for the uninstall and without a .env, e.g. of a stopped install
    const string OLD_POD_CALL = 'unset -f install; docker() { :; }; CURRENT_DIR=/; REPO_URL=https://example.org/pod; '
        . 'askExistingPod; removeExistingPod; checkWwwRoot; echo "next step with $BASE_ENV"';
    const string OLD_POD_QUESTION = '(yes, no) [no]';
    // docker of the old installation: not running, with a container that is removed and without compose
    const string OLD_DOCKER = 'docker() { [[ "$2" != ps ]] || %s; [[ "$2" != down ]] || echo "removed $*"; }; ';
    const string OLD_DOCKER_STOPPED = 'return 1';
    const string OLD_DOCKER_RUNNING = 'echo container-id';
    const string OLD_DOCKER_MISSING = 'docker() { return 1; }; ';
    const string OLD_DOCKER_DOWN = 'removed compose down -v';
    const string COMPOSE_FILE = self::WWW_FOLDER . DIRECTORY_SEPARATOR . 'docker-compose.yaml';
    const string KEPT_DATABASE = 'A postgres database on this server is only replaced by a dev install';
    // before the first change of each type of the install
    const string MAIN_CHECK_ROOT = "    removeExistingPod\n    checkWwwRoot\n\n    if";
    const string GIT_CONFIG = 'html.git' . DIRECTORY_SEPARATOR . 'config';
    const string SAMPLE_GIT_CONFIG = "[remote \"origin\"]\n\turl = https://example.org/pod\n";
    // like a CTRL+C, which the terminal sends to both scripts
    const string SAMPLE_UNINSTALL_INTERRUPTED = self::SAMPLE_UNINSTALL . 'trap - INT; kill -INT "$PPID" $$' . "\n";
    const string CHECKOUT_CALL = 'BASE_ENV=$PWD/' . self::CHECKOUT_ENV . '; BRANCH=develop; cloneCheckout; echo "$BASE_ENV"';
    const string CHECKOUT_MOVED = 'zukunft.com.*' . DIRECTORY_SEPARATOR . '.env';
    // the search for an existing .env
    const string EXISTING_ENV_CALL = 'findExistingEnv > /dev/null; echo "$BASE_ENV"';
    const string WWW_ENV = self::WWW_FOLDER . DIRECTORY_SEPARATOR . '.env';
    const string SAMPLE_CHECKOUT_ENV = "POD_NAME=checkout\n";
    const string SAMPLE_WWW_ENV = "POD_NAME=www\n";
    const string SAMPLE_ABOVE_ENV = "POD_NAME=above\n";
    // the pod file of the uninstall in the temp folder
    const string POD_FILE = 'installed_pod';
    const string ENV_COPIES = '.env.*';
    const string ENV_KEEP_COMMAND_START = 'install -m 0600';
    // an older .env without a line break at the end and the keys that set_env.sh adds and the ones that it only names
    const string SAMPLE_OLD_ENV = "OS=docker\nPGSQL_PASSWORD=" . self::SAMPLE_KEPT_PW;
    const array SAMPLE_OLD_ENV_ADDED = [ENV_OS => 'docker', ENV_PGSQL_PASSWORD => self::SAMPLE_KEPT_PW,
        ENV_PGSQL_HOST => 'db', ENV_BRANCH => null, ENVIRONMENT => null, ENV_DB => null,
        ENV_WEB_USER => 'www-data', ENV_ALLOW_SETUP => null];
    const string SAMPLE_KEY_NOT_ADDED = 'ENV is missing in the .env';
    const string ENV_KEY_ADDED = ' added to the .env';
    // the secrets that the role needs (deploy/ansible/roles/zukunft/tasks/program.yml) with their key of the .env
    const array VAULT_ENV_KEYS = [
        'vault_db_password' => ENV_PGSQL_PASSWORD,
        'vault_server_admin_pw' => ENV_SERVER_ADMIN_PW,
        'vault_admin_pw' => ENV_ADMIN_PW,
        'vault_co_admin_pw' => ENV_CO_ADMIN_PW,
        'vault_pod_secret' => ENV_POD_SECRET,
    ];
    // the keys whose value the answers to the sample .env have changed
    const array SAMPLE_VAULT_CHANGED = [ENV_PGSQL_PASSWORD, ENV_ADMIN_PW, ENV_POD_SECRET];
    const array FILE_MODES_SECRET = [0600, 0600];
    // a var of the role in the template of its .env e.g. zukunft_this_url
    const string ROLE_VAR_PATTERN = '/\bzukunft_[a-z0-9_]+/';
    const string ENV_THIS_URL_LINE = '/^THIS_URL=.*\n/m';
    const array ROLE_VARS_THIS_URL = ['zukunft_this_url'];
    // the inventory of the playbook test.yml without and with a host
    const string PLAYBOOK_TEST = 'test';
    const string SAMPLE_HOST = 'pod.example.org';
    const string INVENTORY_LOCAL = "[zukunft_test]\nlocalhost ansible_connection=local\n";
    const string INVENTORY_HOST = "[zukunft_test]\n" . self::SAMPLE_HOST . "\n";
    // the check of the .env in install.sh before the playbook and a .env with the url of the pod
    const string ANSIBLE_ENV_CHECK = 'checkAnsibleEnv .env';
    const string SAMPLE_ENV_URL = 'THIS_URL=' . self::SAMPLE_THIS_URL . "\n";
    const int EXIT_STOPPED = 1;
    // the versions of the collections in the ansible 12.0.0 of Debian 13
    const array DEBIAN_COLLECTIONS = ['community.postgresql' => '4.1.0', 'community.mysql' => '3.15.0',
        'community.general' => '11.2.1'];
    // the download of the collections from a server that is down for the given number of tries
    const string COLLECTIONS_CALL = 'unset -f install; DOWN=%d; trap showResult EXIT; startLog; ansible-galaxy() { '
        . 'echo "galaxy call"; if [[ "$DOWN" -gt 0 ]]; then DOWN=$((DOWN - 1)); echo "[ERROR]: HTTP Code: 503"; '
        . 'echo "an end"; return 1; fi; }; installCollections; echo "the playbook"; FINISHED=true';
    const string COLLECTIONS_STOPPED = 'the ansible collections cannot be loaded: line 12: [ERROR]: HTTP Code: 503';
    const string TASK_TIMES = 'export ANSIBLE_CALLBACKS_ENABLED=ansible.posix.profile_tasks';
    // the vars of the role that start a test with its log and that count a script without a summary, and a test that
    // names its login, writes to both outputs and ends with an error
    const string ROLE_RUN_WITH_LOG = 'zukunft_run_with_log';
    const string ROLE_STOPPED = '{{ zukunft_php_failed + zukunft_php_no_summary }}';
    const string ROLE_TEST_LOG = 'test.log';
    const string ROLE_LOG_PATTERN = '/\/var\/log\/zukunft\/\w+\.log/';
    const array ROLE_LOGS = ['/var/log/zukunft/test.log', '/var/log/zukunft/test_full_load.log'];
    const string SAMPLE_TEST_RUN = ' bash -c \'[[ "$ADMIN_PW" == "' . self::SAMPLE_ADMIN_PW . '" ]] && echo login; '
        . 'echo warning >&2; exit 3\'';
    const string SAMPLE_TEST_OUTPUT = "login\nwarning\n";
    const int SAMPLE_TEST_EXIT = 3;
    // the var of the role that writes the output of a script without a password to a log, the log of the check of the
    // installed pod, the same log in the name of its task and in its command, and the output of the sample test
    // without the login
    const string ROLE_OUTPUT_TO_LOG = 'zukunft_output_to_log';
    const string ROLE_INSTALLATION_LOG = '/var/log/zukunft/test_installation.log';
    const array ROLE_INSTALLATION_LOGS = [self::ROLE_INSTALLATION_LOG, self::ROLE_INSTALLATION_LOG];
    const string SAMPLE_TEST_OUTPUT_NO_LOGIN = "warning\n";
    // the var of the role that keeps the pod awake, the start of the command of each task that uses it, the scripts of
    // these tasks, a systemd-inhibit that names its sleep option and whose list of the locks ends with the given exit
    // code, and the output of the sample test with and without a working systemd-inhibit
    const string ROLE_KEEP_AWAKE = 'zukunft_keep_awake';
    const string ROLE_KEEP_AWAKE_CALL = '{{ ' . self::ROLE_KEEP_AWAKE . ' }} ';
    const array ROLE_AWAKE_STEPS = [self::TEST_STEP, self::INSTALLATION_CHECK_STEP, self::FULL_LOAD_STEP];
    const string INHIBIT_FOLDER = 'inhibit';
    const string INHIBIT_STUB_FILE = self::INHIBIT_FOLDER . DIRECTORY_SEPARATOR . 'systemd-inhibit';
    const string INHIBIT_STUB = "#!/bin/bash\n" . '[[ "$1" == --list ]] && exit "$LIST_EXIT"' . "\n"
        . 'while [[ "$1" == --* ]]; do [[ "$1" == --what=* ]] && echo "$1"; shift; done; exec "$@"' . "\n";
    const string INHIBIT_CALL = 'LIST_EXIT=%d PATH="$PWD/' . self::INHIBIT_FOLDER . ':$PATH" ';
    const string SAMPLE_AWAKE_OUTPUT = "--what=sleep:idle\n" . self::SAMPLE_TEST_OUTPUT;
    const string SAMPLE_AWAKE_MISSING_OUTPUT =
        "the pod may sleep during the script, because systemd-inhibit cannot be used\n" . self::SAMPLE_TEST_OUTPUT;
    // keepAwake of install.sh with a systemd-inhibit whose list of the locks ends with the given exit code and whose
    // lock writes its sleep option to a file, and a test that waits for the lock and ends with an error
    const string INSTALL_AWAKE_CALL = 'rm -f inhibit.txt; LIST_EXIT=%d; systemd-inhibit() { '
        . '[[ "$1" == --list ]] && return "$LIST_EXIT"; echo "$1" > inhibit.txt; }; '
        . 'runPhp() { wait; cat inhibit.txt 2> /dev/null; echo "$1"; return 3; }; '
        . 'keepAwake runPhp test.php; echo "exit $?"';
    const string INSTALL_AWAKE_OUTPUT = "--what=sleep:idle\ntest.php\nexit 3\n";
    const string INSTALL_AWAKE_MISSING_OUTPUT =
        "the pod may sleep during runPhp test.php, because systemd-inhibit cannot be used\ntest.php\nexit 3\n";
    // an install with a log: a step, a command with more output than showLogEnd repeats, a question, a php script with
    // errors, a failed command with a password and the last message
    const string INSTALL_LOG = 'log' . DIRECTORY_SEPARATOR . 'install.log';
    const string INSTALL_LOG_CALL = 'unset -f install; password=' . self::SAMPLE_KEPT_PW . "\n"
        . 'SELECTED_SETTINGS="ADMIN_PW=$password"$\'\n\'; countErrors; startLog; show "a step"; echo "a detail"; seq 20' . "\n"
        . 'onTerminal echo "a question"; runAndCountErrors printf "ERROR a test\n2 test errors\n"' . "\n"
        . 'ls "/missing/$password" 2> /dev/null; FINISHED=true';
    // what the admin has to see on the terminal and what is only in the log
    const array INSTALL_LOG_SHOWN = ['a step', 'a question', 'ERROR a test', '- 2 error(s) in the output of printf',
        '  line 25: ERROR a test', ': ls "/missing/$password"', 'ADMIN_PW=' . self::SAMPLE_KEPT_PW,
        'finished with 3 error(s)'];
    const array INSTALL_LOG_WRITTEN = ['a step', 'a detail', 'ERROR a test', 'finished with 3 error(s)'];
    const string INSTALL_LOG_ONLY = 'a detail';
    // a long step with a colored output, during which the terminal shows the progress, and a question without it
    const string PROGRESS_CALL = 'unset -f install; PROGRESS_SECONDS=0.1; startLog; echo -e "\033[32ma detail\033[0m"; ';
    const string PROGRESS_STEP_CALL = self::PROGRESS_CALL . 'command sleep 1; stopProgress';
    const string PROGRESS_QUESTION_CALL = self::PROGRESS_CALL . 'onTerminal command sleep 1; stopProgress';
    const string PROGRESS_PATTERN = '/\r\033\[K\033\[\?7l0:0\d a detail\033\[\?7h/';
    // a test of the role with its own log, on this server and on another one, and the next task of the role
    const string PROGRESS_ROLE_CALL = self::PROGRESS_CALL . 'echo "a test step" > log/test.log; '
        . 'echo "TASK [zukunft : a test, follow it with tail -f $PWD/log/test.log] ***"; echo "ASYNC POLL"; ';
    const string PROGRESS_END = 'command sleep 1; stopProgress';
    const string PROGRESS_HOST = 'TARGET_HOST=' . self::SAMPLE_HOST . '; ssh() { echo "a step on $6"; }; ';
    const string PROGRESS_NEXT_TASK = 'echo "TASK [zukunft : the next task] ***"; ';
    // the last error since the last step, also if the role has put it in a list, but no earlier one
    const string REASON_CALL = 'unset -f install; startLog; printf "a detail\n    \"ERROR a role test\"\nan end\n"; '
        . 'onTerminal errorReason; show "a step"; echo "another detail"; onTerminal errorReason; stopProgress';
    const array REASONS = ['line 4: "ERROR a role test"', 'line 7: another detail'];
    const string REASON_PATTERN = '/line \d+: .*/';
    // the result called by another process than install.sh, like by a progress that is stopped directly after its start
    const string RESULT_CHILD_CALL = 'ENV_DIR=$PWD/env; mkdir "$ENV_DIR"; FINISHED=true; (showResult); ls -d env';
    const string RESULT_CHILD = "env\n";
    // commands that only write their parameters or the summary with the errors that install.sh counts: a test and a check
    // without a summary, one with a summary (\r of docker), a failed one and the commands that never have a summary
    const string SUMMARY_CALL = 'runAndCountErrors %s; echo "counted $ERRORS"';
    const array SUMMARY_ERRORS = [
        'echo runPhp html/test/test.php' => 1,
        'echo docker compose exec -u www-data app php bin/pod_check.php http://localhost/' => 1,
        'printf "0 test errors\r\n%.0s" html/test/test.php' => 0,
        'printf "2 test errors\n%.0s" html/test/test.php' => 2,
        'false html/test/test.php' => 1,
        'echo runPhp html/bin/import_v0.0.2.php' => 0,
        'echo script/update.sh' => 0];
    // the sql of a new and of an existing database user, whose password has a quote
    const string SQL_USER_CALL = 'sudo() { if [[ "$*" == *-tAc* ]]; then echo "$USER_FOUND"; else echo "$*"; cat; fi; }; '
        . 'setPostgresUser zukunft <<< "dummy\'password"';
    const array SQL_USER_COMMANDS = ['0' => 'CREATE USER', '1' => 'ALTER USER'];
    const string SQL_USER_PASSWORD = " zukunft WITH PASSWORD 'dummy''password';";
    // the setting with which psql does not repeat the line of an error
    const string PSQL_TERSE = '-v VERBOSITY=terse';
    // the upgrade of debian with one package and without one
    const string APT_GET_STUB = 'apt-get() { echo "$LC_ALL $*"; if [[ "$*" == *"-s upgrade"* ]]; then '
        . 'echo "$UPGRADES"; fi; }; ';
    const string UPGRADE_ONE = 'UPGRADES="Inst libc6 [2.41]"; ';
    const string UPGRADE_CALL = 'updateDebian';
    const string UPGRADE_QUESTION = 'upgrade 1 installed packages of debian (yes, no) [yes]: ';
    const string APT_UPGRADE = 'upgrade -y';
    // a failed check of the upgrades e.g. because dpkg was interrupted
    const string UPGRADE_FAILED_CALL = 'apt-get() { if [[ "$*" == *"-s upgrade"* ]]; then echo "Inst libc6 [2.41]"; '
        . 'return 100; fi; echo "$*"; }; updateDebian; echo "$ERRORS $FAILURES"';
    const string UPGRADE_FAILED = '1 - apt-get -s upgrade cannot list the upgrades';
    // a failed apt-get, which the last message has to name with its packages
    const string APT_GET_FAILED_CALL = 'apt-get() { return 100; }; aptGet install -y apache2; echo "$ERRORS $FAILURES"';
    const string APT_GET_FAILED_PATTERN = '/^1 - install\.sh line \d+: apt-get install -y apache2/m';
    const array APT_GET_OPTIONS = ['C.UTF-8 ', '-o APT::Get::HideAutoRemove=1'];
    // uninstall.sh with all its paths in the temp folder and with commands that only write their parameters; the file
    // dpkg has the installed packages, postgresql needs postgresql-17, FOREIGN is a package that apt would remove too
    // and SQL_EXIT the exit code of a sql command; an apache runs only if APACHE is set, whatever this server has
    const string UNINSTALL_STUBS = 'source "$1"; shift; FOLDER=$PWD; STATE_DIR=$PWD/state' . "\n"
        . 'PACKAGES_FILE=$STATE_DIR/installed_packages; POD_FILE=$STATE_DIR/installed_pod; LOG_DIR=$PWD/log' . "\n"
        . 'DB_SETUP_ENV=$PWD/etc/db_setup.env; APACHE_CONF=$PWD/zukunft.conf; CONFIG_FILES=("$APACHE_CONF")' . "\n"
        . 'systemctl() { [[ "$1" != is-active || -n "$APACHE" ]]; }; apache2ctl() { :; }' . "\n"
        . 'a2disconf() { echo "a2disconf $*"; }; git() { :; }; mariadb() { return 1; }' . "\n"
        . 'dpkg-query() { sed "s/^/ii  /" "$FOLDER/dpkg"; }' . "\n"
        . 'apt-cache() { printf "%s\n" "${@:5}"; case "$*" in *postgresql*) echo postgresql-17 ;; esac; }' . "\n"
        . 'apt-get() { if [[ "$1" == "-s" ]]; then printf "Remv %s [1]\n" "${@:3}" $FOREIGN; else'
        . ' echo "apt-get $*"; printf "%s\n" "${@:3}" | grep -vxFf - "$FOLDER/dpkg" > "$FOLDER/dpkg.new";'
        . ' mv "$FOLDER/dpkg.new" "$FOLDER/dpkg"; fi; }' . "\n"
        . 'BACKUP_DIR=$PWD/backup' . "\n"
        . 'runuser() { case "$*" in *count*) echo 0 ;; *pg_dump*) echo "$*"; return "$DUMP_EXIT" ;;'
        . ' *) echo "$*"; return "$SQL_EXIT" ;; esac; }' . "\n"
        . 'docker() { case "$*" in *" ps "*) echo db ;; inspect*) echo html_pgdata ;; *) echo "docker $*" ;; esac; }'
        . "\n" . 'main "$@" <<< "$ANSWER"';
    // git and sudo have been there before; the list also has a package that the admin has removed since
    const array UNINSTALL_DPKG = ['apache2', 'git', 'php-cli', 'postgresql', 'postgresql-17', 'sudo'];
    const array UNINSTALL_LIST = ['apache2', 'php-cli', 'php-zip', 'postgresql', 'postgresql-17'];
    const array UNINSTALL_DPKG_DATA_KEPT = ['git', 'postgresql', 'postgresql-17', 'sudo'];
    const array UNINSTALL_DPKG_BEFORE = ['git', 'sudo'];
    const string UNINSTALL_APACHE = 'APACHE=1';
    const string UNINSTALL_WITH_DATA = '--with-data';
    const string UNINSTALL_YES = "yes\n";
    const string UNINSTALL_DB_NAME = "zukunft\n";
    const string UNINSTALL_KEPT_DB = 'Kept: the database zukunft';
    // the dump of each database before it is removed, its files in the folder of BACKUP_DIR of the stubs, which only
    // root may read, and the start of the line that names a kept dump
    const array UNINSTALL_DUMP_ORDER = ['Saved the database zukunft to', 'DROP DATABASE IF EXISTS zukunft WITH',
        'Saved the database zukunft_old to', 'DROP DATABASE IF EXISTS zukunft_old WITH'];
    const string UNINSTALL_DUMPS = 'backup' . DIRECTORY_SEPARATOR . '*.dump';
    const array UNINSTALL_DUMP_MODES = [0600, 0600];
    const string UNINSTALL_KEPT_DUMP = 'Kept: %sbackup/zukunft_';
    const string UNINSTALL_DUMP_FAILED = 'DUMP_EXIT=1';
    // the texts of the plan and of the question that name the dump, which the volume of docker does not get
    const array UNINSTALL_DUMP_TEXTS = ['after a dump of each database to', 'Each database is saved to'];
    // a database that is not removed is one error, the packages that are kept for it are none of their own
    const string UNINSTALL_ONE_ERROR = 'uninstall finished with 1 error(s)';
    const string UNINSTALL_PACKAGES_KEPT = 'the packages are kept, because the database is not removed';
    // the function of install.sh and of uninstall.sh that adds the sbin folders of root to the path, a path of a user
    // without them e.g. after su without "-" on Debian, the same with them at its end, and a path of root
    const string INSTALL_SBIN_PATH = 'addSbinPath';
    const string SBIN_PATH_CALL = 'PATH=%s; ' . self::INSTALL_SBIN_PATH . '; echo "$PATH"';
    // one call by the main of install.sh and one by the main of uninstall.sh
    const int SBIN_PATH_CALLS = 2;
    const string SAMPLE_USER_PATH = '/usr/local/bin:/usr/bin:/bin';
    const string SAMPLE_USER_SBIN_PATH = self::SAMPLE_USER_PATH . ':/usr/local/sbin:/usr/sbin:/sbin';
    const string SAMPLE_ROOT_PATH = '/usr/local/sbin:/usr/local/bin:/usr/sbin:/usr/bin:/sbin:/bin';
    const string UNINSTALL_FOREIGN = 'nextcloud';
    const string DOCKER_DOWN = 'docker compose down';
    const string DOCKER_VOLUME_RM = 'docker volume rm html_pgdata';
    // what the install and the ansible role write for the uninstall
    const array UNINSTALL_FILES = ['/var/lib/zukunft/installed_packages', '/var/lib/zukunft/installed_pod'];
    const string UNINSTALL_STATE_DIR = '$STATE_DIR';
    const string INSTALL_PACKAGES_READ = 'installedPackages';
    const string INSTALL_PACKAGES_REMEMBER = 'rememberPackages';
    // the list of an install that adds php-cli and php-zip to git
    const string INSTALL_REMEMBER_CALL = 'dpkg-query() { printf "ii  %s\n" $PACKAGES; printf "rc  removed\n"; }' . "\n"
        . 'STATE_DIR=$PWD/state; PACKAGES_FILE=$STATE_DIR/installed_packages; PACKAGES="git"' . "\n"
        . 'PACKAGES_BEFORE=$(installedPackages); PACKAGES="git php-cli"; rememberPackages' . "\n"
        . 'PACKAGES="git php-cli php-zip"; rememberPackages; cat "$PACKAGES_FILE"';
    // the function of install.sh that installs a pod in docker and a script of the program that it runs in the
    // container e.g. docker compose exec app php test/reset_db.php
    const string INSTALL_DOCKER = 'installZukunftInDocker';
    const string DOCKER_SCRIPT_PATTERN
        = '/^\s*(?:runAndCountErrors )?(?:withAdminLogin )?docker compose exec (?:-e \w+(?:="[^"]+")? )*'
        . '(?:-u www-data )?app (?:php|bash) (\S+)( [a-z-]+)?/m';
    // the script of the container that gets the login of the web tests, without the value, which ps would show
    const string DOCKER_LOGIN_STEP = ' -e ADMIN_PW -u www-data app php ' . self::FULL_LOAD_STEP;
    // the cache folder for the www-data of the container, like install.sh creates it for the web user of the server
    const string DOCKER_CACHE_STEP = 'docker compose exec app install -d -o www-data -g www-data -m 0750 cache';
    const string DOCKER_ERROR_LOG_STEP
        = 'docker compose exec app install -m 0640 -o www-data -g www-data /dev/null error.log';
    const array DOCKER_FILE_STEPS = [self::DOCKER_CACHE_STEP, self::DOCKER_ERROR_LOG_STEP];
    // the check and the copy of the .env before the start of the container, because docker would else create a folder
    // for the mount of the missing .env, and a docker install that copies it only after the start
    const string DOCKER_UP = 'docker compose up';
    // the start of the job scheduler in docker
    const string DOCKER_JOBS_UP = self::DOCKER_UP . ' -d jobs';
    const array DOCKER_ENV_STEPS = ['if [ ! -f "$env_file" ]; then', 'install -m 0640 -o root -g 33 "$env_file" .env'];
    const string SAMPLE_DOCKER_ENV_AFTER_UP = self::INSTALL_DOCKER . "() {\n    docker compose up -d\n"
        . '    if [ ! -f "$env_file" ]; then' . "\n" . '    install -m 0640 -o root -g 33 "$env_file" .env' . "\n}\n";
    // the archive folder of the user sessions in the image, because the job runner writes it as www-data
    const string DOCKER_ARCHIVE_STEP = 'RUN install -d -o www-data -g www-data -m 0750 ';
    const string SAMPLE_DOCKERFILE = "FROM php:8.4-apache\n";
    const string RESET_STEP = 'test/reset_db.php';
    const array DOCKER_STEPS = [self::RESET_STEP, self::FULL_LOAD_STEP, self::PINNED_PAGES_STEP];
    const string SAMPLE_DOCKER_RESET_ONLY = self::INSTALL_DOCKER . "() {\n"
        . '    runAndCountErrors docker compose exec app php ' . self::RESET_STEP . "\n}\n";
    // the service of the compose file that runs the backend jobs, because the container has no systemd
    const string COMPOSE_SERVICES = 'services';
    const string COMPOSE_COMMAND = 'command';
    const string JOB_RUNNER = 'bin/job_runner.php';
    const array COMPOSE_JOB_SERVICES = ['jobs'];
    const string SAMPLE_COMPOSE_NO_JOBS = "services:\n  app:\n    image: php\n  db:\n    image: postgres\n";
    // the function of install.sh that writes the apache rules of the ansible template and what it needs for it
    const string INSTALL_APACHE = 'installAndConfigureApache';
    const array APACHE_STEP_PARTS = [
        'deploy/ansible/roles/zukunft/templates/apache_zukunft.conf.j2',
        '/etc/apache2/conf-available/zukunft.conf',
        'a2enconf zukunft',
        'a2enmod headers',
    ];
    const string SAMPLE_APACHE_STEP = self::INSTALL_APACHE . "() {\n    apt-get install -y apache2\n}\n";
    // the rules of the template without which apache ignores the .htaccess files, lists a folder or serves a dot file
    const array APACHE_RULES = ['Options -Indexes', 'AllowOverride All', '<FilesMatch "^\.">', 'Require all denied'];
    const array APACHE_HEADERS = [
        'Header setifempty X-Content-Type-Options "nosniff"',
        'Header setifempty X-Frame-Options "SAMEORIGIN"',
        'Header setifempty Referrer-Policy "strict-origin-when-cross-origin"',
    ];
    const string APACHE_DENIED_DIR_PATTERN = '/<Directory\s+(?:\/var\/www\/html|\{\{\s*zukunft_www_root\s*\}\})\/([^\s>]+)>\s*Require all denied\s*<\/Directory>/';
    const array APACHE_RULES_NO_OVERRIDE = ['AllowOverride All'];
    const string SAMPLE_APACHE_NO_OVERRIDE = "<Directory /var/www/html>\n    Options -Indexes\n</Directory>\n"
        . "<FilesMatch \"^\.\">\n    Require all denied\n</FilesMatch>\n";
    // a var of the template e.g. {{ zukunft_www_root }}, which install.sh must replace itself
    const string TEMPLATE_VAR_PATTERN = '/\{\{ \w+ \}\}/';
    const string SAMPLE_TEMPLATE_VAR = '{{ zukunft_server_name }}';
    // the command that copies the .env to above the web root, which the web user must read, but no other user
    const string ENV_COPY_PATTERN = '/^\s*(.+?) "\$ENV_FILE" "\$\{WWW_ROOT%\/\}\/\.\.\/\.env"$/m';
    const string ENV_COPY_COMMAND = 'install -m 0640 -o root -g "$WEB_USER"';
    const string ENV_COPY_FILES = ' "$ENV_FILE" "${WWW_ROOT%/}/../.env"' . "\n";
    const string ENV_COPY_COMMAND_START = 'install -m 0640 -o root -g';
    const string SAMPLE_ENV_CP = 'cp';
    const string SAMPLE_ENV_GROUP_ROOT = 'install -m 0640 -o root -g root';
    // the keys that the sed of install.sh blanks in the deployed .env, e.g. s/^(ADMIN_PW|USER_PW)=.*/\1=/
    const string ENV_BLANK_PATTERN = '/s\/\^\(([A-Z0-9_|]+)\)=/';
    // the passwords that only the setup needs: the logins of the initial users
    const array ENV_SETUP_SECRETS = [ENV_ADMIN_PW, ENV_CO_ADMIN_PW, ENV_USER_PW, ENV_CO_USER_PW];
    // the passwords of the database admin, which a later setup of the database e.g. with DB_SETUP=true needs
    const array ENV_DB_ADMIN_SECRETS = [ENV_PGSQL_ADMIN_PASSWORD, ENV_MYSQL_ADMIN_PASSWORD];
    const string SAMPLE_ENV_BLANK_LOGINS = "sed -i -E 's/^(ADMIN_PW|CO_ADMIN_PW|USER_PW)=.*/\\1=/' .env";
    const array SAMPLE_ENV_KEPT_LOGINS = [ENV_CO_USER_PW];
    const string SAMPLE_ENV_BLANK_DB_ADMIN = "sed -i -E 's/^(ADMIN_PW|PGSQL_ADMIN_PASSWORD)=.*/\\1=/' .env";
    const array SAMPLE_ENV_BLANKED_DB_ADMIN = [ENV_PGSQL_ADMIN_PASSWORD];
    // the switch off of the database setup by root in install.sh and in the role, because the web user cannot write the
    // folder of the .env
    const string DB_SETUP_OFF_INSTALL = "'s/^DB_SETUP=.*/DB_SETUP=false/'";
    const string DB_SETUP_OFF_ROLE = "replace: 'DB_SETUP=false'";
    const array DB_SETUP_OFF_STEPS = [self::DB_SETUP_OFF_INSTALL, self::DB_SETUP_OFF_ROLE];
    // a database password in a line of install.sh, which only stdin (a here-string) hides from ps
    const string DB_PASSWORD_PATTERN = '/\$\{?(PGSQL|MYSQL)_PASSWORD\b/';
    const string STDIN_HERE_STRING = '<<<';
    const string SAMPLE_PASSWORD_PARAMETER
        = 'sudo -u postgres psql -c "ALTER USER $PGSQL_USERNAME WITH PASSWORD \'$PGSQL_PASSWORD\';"';
    // the function of install.sh that copies the .env and hands the cache folder (paths::CACHE) to the web user
    const string INSTALL_PREPARE = 'prepareWwwRoot';
    const array CACHE_FOLDER_STEP_PARTS = ['install -d -o "$WEB_USER" -g "$WEB_USER" -m 0750 "${WWW_ROOT%/}/cache"'];
    const string SAMPLE_DOWNLOAD_NO_CACHE = self::INSTALL_PREPARE . "() {\n"
        . '    git clone -b "$BRANCH" https://github.com/zukunft/zukunft.com "$WWW_ROOT/"' . "\n}\n";
    // the error log of the program (files::ERROR_LOG), which the web user cannot create in the docroot of root
    const array ERROR_LOG_STEP_PARTS
        = ['install -m 0640 -o "$WEB_USER" -g "$WEB_USER" /dev/null "${WWW_ROOT%/}/error.log"'];
    // the task of the role that creates the cache folder and the mode of install.sh
    const string ANSIBLE_FILE = 'ansible.builtin.file';
    const string ROLE_CACHE_PATH = '{{ zukunft_www_root }}/cache';
    const string CACHE_MODE = '0750';
    const string SAMPLE_ROLE_CACHE_NO_MODE
        = "- " . self::ANSIBLE_FILE . ":\n    path: \"" . self::ROLE_CACHE_PATH . "\"\n    state: directory\n";
    // the throttle file of the sys_log in the docroot, which the role gave to the web user before it moved to the cache
    const string ROLE_THROTTLE_IN_DOCROOT = '{{ zukunft_www_root }}/sys_log_throttle.json';
    // the archive folder of the user sessions (paths::USER_LOG_ARCHIVE) for the web user, its parent for root
    const string ARCHIVE_STEP = 'install -d -o "$WEB_USER" -g "$WEB_USER" -m 0750 ';
    const string ARCHIVE_PARENT_MODE = '0755';
    // the group that may read all logs of the server, which only the job runner gets
    const string JOB_LOG_RIGHT = "\nSupplementaryGroups=adm\n";
    const string LOG_GROUP_PATTERN = '/\badm\b/';
    const string SAMPLE_WEB_USER_LOG_RIGHT = 'usermod -aG adm "$WEB_USER"';
    // all rights for every user of the server, which no doc or script of an admin may suggest
    const string ALL_RIGHTS_PATTERN = '/\bchmod\s+(?:-R\s+)?0?777\b/';
    const string SAMPLE_ALL_RIGHTS = 'chmod -R 777 cache';
    const string README_FILE = test_paths::DOCROOT . DIRECTORY_SEPARATOR . 'README.md';
    const array RIGHTS_CHECK_FOLDERS = [
        test_paths::DOCS,
        test_paths::SHELL_SCRIPTS,
        test_paths::DOCROOT . DIRECTORY_SEPARATOR . 'deploy' . DIRECTORY_SEPARATOR,
    ];
    // the notes of the llm, because the list of the open points names the finding itself
    const string RIGHTS_CHECK_SKIP = test_paths::DOCS . 'llm' . DIRECTORY_SEPARATOR;

    function run(test_cleanup $t): void
    {
        // start the test section (ts)
        $ts = 'unit install steps ';
        $t->header($ts);

        $t->subheader($ts . 'ansible role and install.sh');
        // e.g. the full load added only to the role would else be missing on a pod installed by install.sh
        $test_name = 'the ansible role and install.sh run the same scripts of the program in the same order';
        $role_steps = $this->role_steps(test_files::ANSIBLE_MAIN_TASKS);
        $install_text = (string)file_get_contents(test_files::INSTALL_SCRIPT);
        $install_steps = $this->install_steps($install_text);
        $t->assert($test_name, $install_steps, $role_steps);
        $test_name = '... with the full load after the tests';
        $test_pos = array_search(self::TEST_STEP, $role_steps, true);
        $load_pos = array_search(self::FULL_LOAD_STEP, $role_steps, true);
        $t->assert_true($test_name, $test_pos !== false and $load_pos > $test_pos);
        $test_name = '... and the update of the pinned pages as the last step that changes the pod';
        $steps_before_check = array_slice($role_steps, 0, -count(self::CHECK_STEPS));
        $last_change = (string)end($steps_before_check);
        $t->assert($test_name, $last_change, self::PINNED_PAGES_STEP);
        // like install.sh, because also the ids of prod differ from those of the repository
        $test_name = '... in every initial install, also on prod';
        $condition = $this->step_condition(test_files::ANSIBLE_MAIN_TASKS, self::PINNED_PAGES_STEP);
        $t->assert($test_name, $condition, self::WHEN_INITIAL);
        // negative: a later run would write test rows to the data of the users
        $test_name = '... but the tests only in an initial install';
        $condition = $this->step_condition(test_files::ANSIBLE_MAIN_TASKS, self::TEST_STEP);
        $t->assert($test_name, $condition, self::WHEN_INITIAL_TESTS);
        // negative: the sample data of the full load would stay on prod
        $test_name = '... and the full load only with the tests and never on prod';
        $condition = $this->step_condition(test_files::ANSIBLE_MAIN_TASKS, self::FULL_LOAD_STEP);
        $t->assert($test_name, $condition, self::WHEN_FULL_LOAD);
        // the users of 0.0.2 before their data, which may use the base data
        $test_name = '... and the one-time import of 0.0.2 directly after the full load';
        $next_step = $role_steps[$load_pos + 1] ?? '';
        $t->assert($test_name, $next_step, self::IMPORT_V002_STEP);
        // e.g. the pod of zukunft.com is installed by prod.yml, which by default runs no tests
        $test_name = '... also without the tests in every initial install';
        $condition = $this->step_condition(test_files::ANSIBLE_MAIN_TASKS, self::IMPORT_V002_STEP);
        $t->assert($test_name, $condition, self::WHEN_INITIAL);
        $test_name = '... and by install.sh also on prod, unlike the full load';
        $load_lines = $this->install_function($install_text, self::INSTALL_LOAD);
        $load_parts = explode(self::INSTALL_IF_END, $load_lines);
        $prod_steps = $this->install_steps((string)end($load_parts));
        $t->assert($test_name, $prod_steps, [self::IMPORT_V002_STEP, self::PINNED_PAGES_STEP]);
        // e.g. the pages that the update of the pinned pages has written are checked after it
        $test_name = '... followed by the check of the pages of the installed pod and its job scheduler as last steps';
        $check_steps = array_slice($role_steps, -count(self::CHECK_STEPS));
        $t->assert($test_name, $check_steps, self::CHECK_STEPS);
        // e.g. a job would else wait in vain, because the timer is started only after the check
        $test_name = '... after the start of the job scheduler';
        $main_lines = $this->install_function($install_text, self::INSTALL_MAIN);
        $jobs_pos = strpos($main_lines, self::INSTALL_JOBS);
        $t->assert_true($test_name, $jobs_pos !== false and $jobs_pos < strpos($main_lines, self::INSTALL_CHECK));
        $test_name = '... and by the role only if it has started the timer';
        $condition = $this->step_condition(test_files::ANSIBLE_MAIN_TASKS, self::JOB_CHECK_STEP);
        $t->assert($test_name, $condition, self::WHEN_JOBS);
        // negative: the pages are checked in every run
        $test_name = '... but the pages always';
        $condition = $this->step_condition(test_files::ANSIBLE_MAIN_TASKS, self::POD_CHECK_STEP);
        $t->assert($test_name, $condition, '');
        // e.g. the read tests would else find the phrases of the full load and a job that is already executed
        $test_name = 'install.sh checks the database after the tests and before the full load and the job scheduler';
        $main_order = [self::INSTALL_TEST, self::INSTALL_CHECK_DB, self::INSTALL_LOAD, self::INSTALL_JOBS];
        $t->assert_true($test_name, $this->is_in_order($main_lines, $main_order));
        $test_name = '... and the ansible role the same';
        $role_text = (string)file_get_contents(test_files::ANSIBLE_MAIN_TASKS);
        $role_order = [self::TEST_STEP, self::INSTALLATION_CHECK_STEP, self::FULL_LOAD_STEP, self::ROLE_JOBS];
        $t->assert_true($test_name, $this->is_in_order($role_text, $role_order));
        // negative: a later run would find the data of the users instead of the rows of the setup
        $test_name = '... but only in an initial install';
        $condition = $this->step_condition(test_files::ANSIBLE_MAIN_TASKS, self::INSTALLATION_CHECK_STEP);
        $t->assert($test_name, $condition, self::WHEN_INITIAL);
        // negative: a check after the full load is found
        $test_name = '... but not a script that checks the database after the full load';
        $wrong_order = [self::INSTALL_TEST, self::INSTALL_LOAD, self::INSTALL_CHECK_DB, self::INSTALL_JOBS];
        $wrong_lines = implode("\n", $wrong_order);
        $t->assert_false($test_name, $this->is_in_order($wrong_lines, $main_order));
        $test_name = '... and not a script without the check';
        $wrong_lines = implode("\n", [self::INSTALL_TEST, self::INSTALL_LOAD, self::INSTALL_JOBS]);
        $t->assert_false($test_name, $this->is_in_order($wrong_lines, $main_order));
        // e.g. the check of the installed pod, whose call was switched off, still counted as a step of install.sh
        $test_name = 'main of install.sh calls each function that runs a script of the program';
        $uncalled = $this->uncalled_step_functions($install_text);
        $t->assert($test_name, $uncalled, []);
        // negative: e.g. a test run that is switched off is not run on a new pod
        $test_name = '... but a function whose call in main is switched off by a comment is found';
        $uncalled = $this->uncalled_step_functions(self::INSTALL_FUNCTION_COMMENTED);
        $t->assert($test_name, $uncalled, [self::INSTALL_FUNCTION_UNCALLED]);
        $test_name = '... and a commented call in install.sh is no step';
        $commented_steps = $this->install_steps(self::INSTALL_CALL_COMMENTED);
        $t->assert($test_name, $commented_steps, []);
        $test_name = '... and a command of the role without a script of the program e.g. the composer install';
        $composer_steps = $this->role_command_steps(self::ROLE_COMMAND_COMPOSER);
        $t->assert($test_name, $composer_steps, []);

        $t->subheader($ts . 'commands of the web user as root');
        // any other command or a parameter that the web user can choose would widen the rights of the web user
        $test_name = 'the rule of install.sh allows the web user exactly the three pinned commands of server_admin.sh as root';
        $sudoers_text = (string)file_get_contents(test_files::ADMIN_SUDOERS_SCRIPT);
        $t->assert($test_name, $this->sudo_commands($sudoers_text), self::SUDO_COMMANDS);
        // e.g. a pod updated by the admin page would else keep the rule without update-pinned-pages of its install
        $test_name = '... by the function that also update.sh calls';
        $update_text = (string)file_get_contents(test_files::UPDATE_SCRIPT);
        $t->assert_true($test_name, $this->writes_admin_sudoers($install_text, $update_text));
        // negative: a script that writes its own rule is found
        $test_name = '... but not a script that writes the rule itself';
        $t->assert_false($test_name, $this->writes_admin_sudoers(self::SAMPLE_SUDO_OLD, $update_text));
        $test_name = '... and a rule without update-pinned-pages differs';
        $t->assert($test_name, $this->sudo_commands(self::SAMPLE_SUDO_OLD), self::SAMPLE_SUDO_OLD_COMMANDS);
        $test_name = '... and the ansible role the same';
        $role_text = (string)file_get_contents(test_files::ANSIBLE_PROGRAM_TASKS);
        $t->assert($test_name, $this->sudo_commands($role_text), self::SUDO_COMMANDS);
        // negative: a command with a wildcard, which allows any parameter, is found
        $test_name = '... but an entry with a wildcard differs';
        $t->assert($test_name, $this->sudo_commands(self::SAMPLE_SUDO_WILDCARD), [self::SUDO_WILDCARD]);
        $test_name = '... and the setup by hand of the README the same';
        $readme_text = (string)file_get_contents(test_files::SERVER_ADMIN_README);
        $t->assert($test_name, $this->sudo_commands($readme_text), self::SUDO_COMMANDS);
        // negative: e.g. maintenance-on with a crafted page would else be allowed
        $test_name = '... but a rule without sub-commands differs';
        $t->assert($test_name, $this->sudo_commands(self::SAMPLE_SUDO_UNPINNED), [self::SAMPLE_SUDO_SCRIPT]);

        $t->subheader($ts . 'second install');
        // e.g. a second install would else end with "finished with 1 error(s)" by the existing database user
        $test_name = 'install.sh asks for the database user before it creates it, like the role ensures the user';
        $t->assert($test_name, $this->creates_user_unchecked($install_text), false);
        // negative: a creation without the question is found
        $test_name = '... but a script that creates the user without asking is found';
        $t->assert($test_name, $this->creates_user_unchecked(self::SAMPLE_USER_CREATE), true);
        $test_name = '... also a second creation that the question of the first does not cover';
        $t->assert($test_name, $this->creates_user_unchecked(self::SAMPLE_USER_CREATE_TWICE), true);
        // e.g. a pod of an earlier install would else not log in with the password of a new .env
        $test_name = 'install.sh sets the password of the .env for the user of an earlier install';
        $t->assert($test_name, $this->updates_user_password($install_text), true);
        // negative: a script that only creates the user keeps the old password
        $test_name = '... but a script that only creates the user does not';
        $t->assert($test_name, $this->updates_user_password(self::SAMPLE_USER_CREATE), false);

        $t->subheader($ts . 'result of the install');
        // e.g. a renamed summary line of the test run would else let every install end with "finished successfully"
        $test_name = 'the install counts the test and the internal errors of the summary of a php script';
        $summary = $this->summary_sample();
        $expected = self::SAMPLE_TEST_ERRORS + self::SAMPLE_INTERNAL_ERRORS;
        $t->assert($test_name, $this->reported_errors($summary), $expected);
        $test_name = '... with the pattern of the ansible role';
        $role_text = (string)file_get_contents(test_files::ANSIBLE_MAIN_TASKS);
        $t->assert_text_contains($test_name, $role_text, self::ROLE_ERRORS_PATTERN);
        $test_name = '... and of install.sh';
        $t->assert_text_contains($test_name, $install_text, self::INSTALL_ERRORS_PATTERN);
        // negative: only a line of the summary is counted, not a number of errors that the text of an error names
        $test_name = '... but not the errors named within the text of an error';
        $t->assert($test_name, $this->reported_errors(self::SAMPLE_ERROR_TEXT), 0);
        // e.g. test.php that ends before the first test would else be a successful run
        $test_name = 'the role counts a script without a summary like a stopped one';
        $t->assert_text_contains($test_name, $role_text, self::ROLE_STOPPED);
        // e.g. the install of 2027-01-01 counted 2 errors, but showed none, because a test writes each line after the
        // seconds since the start of the script
        $test_name = 'the role shows each error of a test with its values in one line, also after the line seconds';
        $t->assert($test_name, $this->role_error_texts(self::SAMPLE_TIMED_ERROR), self::SAMPLE_ERROR_LINES);
        // negative: a slow test is no error, also if its text names one
        $test_name = '... but not a timeout that names an error';
        $t->assert($test_name, $this->role_error_texts(self::SAMPLE_TIMEOUT_LINE), []);
        // e.g. the times by section show why a check has taken 7.5 hours instead of two minutes
        $test_name = 'the report of the role shows the summary of a test script with its times by section';
        $summary_output = self::SAMPLE_TIMED_ERROR . self::SAMPLE_SUMMARY_BLOCK;
        $t->assert($test_name, $this->role_summary($summary_output), self::SAMPLE_SUMMARY_BLOCK);
        // negative: for a script without a summary the report shows the end of its output instead
        $test_name = '... but no summary of a script that has written none';
        $t->assert($test_name, $this->role_summary(self::SAMPLE_TIMED_ERROR), '');
        // e.g. the log of 2027-01-01 named the check of the secrets only "Check that no secret contains a"
        $test_name = 'no task name of the role is cut by a #, which yaml reads as the start of a comment';
        $t->assert($test_name, $this->cut_task_names($this->role_tasks_text()), []);
        $test_name = '... but an unquoted task name with a # is found';
        $t->assert($test_name, $this->cut_task_names(self::SAMPLE_NAME_CUT), self::SAMPLE_NAMES_CUT);

        $t->subheader($ts . 'check of an installed pod');
        $t_pin = new test_pinned_ids();
        $seed = $this->csv_sample(self::SAMPLE_VIEW_HEADER, [self::SAMPLE_VIEW_ROW]);
        // e.g. on zukunft.com the calculator has the id of the word view, so each link with the pinned id fails
        $test_name = 'a row with a code id and another id than in the list.csv is named';
        $moved = $this->csv_sample(self::SAMPLE_VIEW_HEADER, [self::SAMPLE_VIEW_ROW_MOVED]);
        $diff = $t_pin->code_id_diff($seed, $moved, view::class);
        $t->assert($test_name, $diff, self::CODE_ID_MOVED);
        $test_name = '... also with another name';
        $renamed = $this->csv_sample(self::SAMPLE_VIEW_HEADER, [self::SAMPLE_VIEW_ROW_RENAMED]);
        $diff = $t_pin->code_id_diff($seed, $renamed, view::class);
        $t->assert($test_name, $diff, self::CODE_ID_RENAMED);
        $test_name = '... and a missing row';
        $empty = $this->csv_sample(self::SAMPLE_VIEW_HEADER, []);
        $diff = $t_pin->code_id_diff($seed, $empty, view::class);
        $t->assert($test_name, $diff, self::CODE_ID_MISSING);
        $test_name = '... and a row that the list.csv does not have';
        $diff = $t_pin->code_id_diff($empty, $seed, view::class);
        $t->assert($test_name, $diff, self::CODE_ID_UNEXPECTED);
        $test_name = '... and a type with another name';
        $type_seed = $this->csv_sample(self::SAMPLE_TYPE_HEADER, [self::SAMPLE_TYPE_ROW]);
        $type_renamed = $this->csv_sample(self::SAMPLE_TYPE_HEADER, [self::SAMPLE_TYPE_ROW_RENAMED]);
        $diff = $t_pin->code_id_diff($type_seed, $type_renamed, component_type::class);
        $t->assert($test_name, $diff, self::CODE_ID_TYPE_RENAMED);
        // e.g. a second calculator view, of which the code selects one by chance
        $test_name = '... and a second row of a code id';
        $repeated = $this->csv_sample(self::SAMPLE_VIEW_HEADER, [self::SAMPLE_VIEW_ROW_MOVED, self::SAMPLE_VIEW_ROW]);
        $diff = $t_pin->code_id_diff($seed, $repeated, view::class);
        $t->assert($test_name, $diff, self::CODE_ID_REPEATED);
        $test_name = '... also if the list.csv has the second row too';
        $diff = $t_pin->code_id_diff($repeated, $repeated, view::class);
        $t->assert($test_name, $diff, self::CODE_ID_REPEATED_BOTH);
        // negative: the same rows are no difference, also with the fields in another order
        $test_name = 'the same rows with a code id are no difference';
        $diff = $t_pin->code_id_diff($seed, $seed, view::class);
        $t->assert($test_name, $diff, '');
        $test_name = '... also with the fields in another order';
        $swapped = $this->csv_sample(self::SAMPLE_VIEW_HEADER_SWAPPED, [self::SAMPLE_VIEW_ROW_SWAPPED]);
        $diff = $t_pin->code_id_diff($seed, $swapped, view::class);
        $t->assert($test_name, $diff, '');
        $test_name = '... and a row without code id is not compared, because the code selects no such row';
        $no_code = $this->csv_sample(self::SAMPLE_VIEW_HEADER, [self::SAMPLE_VIEW_ROW_NO_CODE]);
        $diff = $t_pin->code_id_diff($no_code, $empty, view::class);
        $t->assert($test_name, $diff, '');
        $test_name = '... and two rows without code id are no second row of a code id';
        $no_code_rows = [self::SAMPLE_VIEW_ROW_NO_CODE, self::SAMPLE_VIEW_ROW_NO_CODE];
        $no_code_twice = $this->csv_sample(self::SAMPLE_VIEW_HEADER, $no_code_rows);
        $diff = $t_pin->code_id_diff($no_code_twice, $no_code_twice, view::class);
        $t->assert($test_name, $diff, '');

        $this->run_no_reset($t, $ts);
        $this->run_install_stop($t, $ts);
        $this->run_copy_prod_db($t, $ts);
        $this->run_set_env($t, $ts);
        $this->run_install_questions($t, $ts);
        $this->run_existing_env($t, $ts);
        $this->run_existing_pod($t, $ts);
        $this->run_old_pod($t, $ts);
        $this->run_user_hash($t, $ts);
        $this->run_checkout($t, $ts);
        $this->run_ansible($t, $ts);
        $this->run_docker($t, $ts);
        $this->run_apache($t, $ts);
        $this->run_waf($t, $ts);
        $this->run_env_secrets($t, $ts);
        $this->run_tests_login($t, $ts);
        $this->run_file_rights($t, $ts);
        $this->run_log_files($t, $ts);
        $this->run_web_user($t, $ts);
        $this->run_install_log($t, $ts);
        $this->run_uninstall($t, $ts);
    }

    /**
     * an install never deletes the database of a prod or test pod
     * @param test_cleanup $t the test environment
     * @param string $ts the name of the test section
     * @return void
     */
    private function run_no_reset(test_cleanup $t, string $ts): void
    {
        $t->subheader($ts . 'no reset of an existing database');
        $install_text = (string)file_get_contents(test_files::INSTALL_SCRIPT);
        $test_name = 'install.sh recreates an existing database in dev';
        [$exit_code, $calls] = $this->run_install_postgres($install_text, ENV_DEV, self::DB_FOUND);
        $t->assert($test_name, $exit_code, 0);
        $t->assert_text_contains($test_name, $calls, self::SQL_DROP_DATABASE);
        $test_name = '... whose user stays the owner of the tables';
        $t->assert_text_contains($test_name, $calls, self::DB_OWNER_APP);
        $test_name = '... and creates a missing one in prod without a drop';
        [$exit_code, $calls, $login, $mode] = $this->run_install_postgres($install_text, ENV_PROD, self::DB_MISSING);
        $t->assert($test_name, $exit_code, 0);
        $t->assert_text_contains($test_name, $calls, self::SQL_CREATE_DATABASE);
        $t->assert_text_not_contains($test_name, $calls, self::SQL_DROP_DATABASE);
        $test_name = '... whose tables belong to the setup user';
        $t->assert_text_contains($test_name, $calls, self::DB_OWNER_SETUP);
        $test_name = '... with an own password';
        $t->assert($test_name, preg_match(self::DB_SETUP_ENV_PATTERN, $login, $matches), 1);
        $test_name = '... that only root can read';
        $t->assert($test_name, $mode, '0600');
        // negative: the parameters of a command are visible for every user in ps
        $test_name = '... and that is never a parameter of a command';
        $t->assert_text_not_contains($test_name, $calls, $matches[1] ?? $login);
        $test_name = '... like the password of the user of the pod';
        $t->assert_text_not_contains($test_name, $calls, self::SAMPLE_APP_PASSWORD);
        $test_name = 'the scripts of root and the role use the same login file of the setup user';
        $login_files = [
            $install_text,
            (string)file_get_contents(test_files::SERVER_ADMIN_SCRIPT),
            (string)file_get_contents(test_files::COPY_PROD_DB_SCRIPT),
            (string)file_get_contents(test_files::ANSIBLE_DEFAULTS),
        ];
        $without = array_filter($login_files, fn(string $text) => !str_contains($text, self::DB_SETUP_ENV_PATH));
        $t->assert($test_name, $without, []);
        // negative: the user data of a pod would else be lost by a second install
        foreach ([ENV_PROD, ENV_UA, ''] as $env) {
            foreach ([self::DB_FOUND, self::DB_UNKNOWN] as $db_count) {
                $test_name = '... but stops before any change with ENV "' . $env . '" and count "' . $db_count . '"';
                [$exit_code, $calls] = $this->run_install_postgres($install_text, $env, $db_count);
                $t->assert($test_name, $exit_code, self::EXIT_STOPPED);
                $t->assert_text_not_contains($test_name, $calls, self::SQL_DROP_DATABASE);
                $t->assert_text_not_contains($test_name, $calls, self::INSTALL_USER_CREATE);
            }
        }

        $test_script = basename(self::TEST_STEP);
        $load_script = basename(self::FULL_LOAD_STEP);
        $import_script = basename(self::IMPORT_V002_STEP);
        $test_name = 'install.sh runs the tests on a test pod once and then the full load';
        [$scripts, $ids] = $this->run_install_tests(ENV_UA);
        $t->assert($test_name, $scripts, [$test_script, $load_script, $import_script]);
        $test_name = '... both with the same id of the install';
        $t->assert_true($test_name, ($ids[0] ?? '') != '' and $ids[0] == ($ids[1] ?? ''));
        // negative: only the tests may write test rows
        $test_name = '... that no later script gets';
        $t->assert($test_name, $ids[2] ?? null, '');
        $test_name = '... and another install has another id';
        [$scripts, $other_ids] = $this->run_install_tests(ENV_PROD);
        $t->assert_true($test_name, ($other_ids[0] ?? '') != '' and $other_ids[0] != ($ids[0] ?? ''));
        // negative: the sample data of the full load would stay on prod
        $test_name = '... on prod without the full load';
        $t->assert($test_name, $scripts, [$test_script, $import_script]);
        $test_name = '... and in dev the tests twice, because the errors of the first run are not counted';
        [$scripts] = $this->run_install_tests(ENV_DEV);
        $t->assert($test_name, $scripts, [$test_script, $test_script, $load_script, $import_script]);
        $test_name = 'the ansible role gives the id of the install only to the tests and the full load';
        $role_text = (string)file_get_contents(test_files::ANSIBLE_MAIN_TASKS);
        $t->assert($test_name, substr_count($role_text, self::ROLE_TESTS_ENV), 2);
        $test_name = '... and install.sh in docker to the full load';
        $docker_text = $this->install_function($install_text, self::INSTALL_DOCKER);
        $t->assert_text_contains($test_name, $docker_text, self::DOCKER_TESTS_ENV);
        $test_name = 'install.sh ansible asks the role to run the tests also on prod';
        $t->assert_text_contains($test_name, $this->ansible_vars(ENV_PROD), self::VARS_TESTS_ON);

        $test_name = 'the ansible role refuses to recreate a database of prod or test';
        $t->assert_text_contains($test_name, $role_text, self::ROLE_RESET_ONLY_DEV);
        $test_name = 'install.sh ansible asks the role to recreate the database in dev';
        $t->assert_text_contains($test_name, $this->ansible_vars(ENV_DEV), self::VARS_RESET_ON);
        $test_name = '... but not in prod';
        $t->assert_text_contains($test_name, $this->ansible_vars(ENV_PROD), self::VARS_RESET_OFF);
        $test_name = '... nor in test';
        $t->assert_text_contains($test_name, $this->ansible_vars(ENV_UA), self::VARS_RESET_OFF);
    }

    /**
     * install.sh reads the .env like the program and stops after an error without which the next steps cannot work
     * @param test_cleanup $t the test environment
     * @param string $ts the name of the test section
     * @return void
     */
    private function run_install_stop(test_cleanup $t, string $ts): void
    {
        $t->subheader($ts . 'stop of install.sh');
        $folder = $this->set_env_copy();
        $test_name = 'bash can read each line of .env.example';
        [$exit_code] = $this->run_bash($folder, ['-c', self::ENV_SOURCE, 'bash', test_files::ENV_EXAMPLE]);
        $t->assert($test_name, $exit_code, 0);
        $test_name = '... but not a comment directly behind a value';
        file_put_contents($folder . self::ENV_FILE, self::SAMPLE_ENV_COMMENT);
        [$exit_code] = $this->run_bash($folder, ['-c', self::ENV_SOURCE, 'bash', './' . self::ENV_FILE]);
        $t->assert($test_name, $exit_code, self::EXIT_NO_COMMAND);
        $test_name = '... which install.sh reads like the program';
        [, $output] = $this->run_install($folder, 'readVar .env; echo "$BRANCH"');
        $t->assert($test_name, $output, "develop\n");
        // else each start of the program logs an error for the key
        $test_name = 'the program knows each key of .env.example and of the .env of the ansible role';
        $env_text = file_get_contents(test_files::ENV_EXAMPLE) . file_get_contents(test_files::ANSIBLE_ENV_TEMPLATE);
        $t->assert($test_name, $this->env_keys_unknown($env_text), []);
        $test_name = '... but not a key with a typo';
        $env_text .= "\n" . self::SAMPLE_KEY_UNKNOWN . '=www-data';
        $t->assert($test_name, $this->env_keys_unknown($env_text), [self::SAMPLE_KEY_UNKNOWN]);

        foreach (self::SAMPLE_SETTINGS_REFUSED as $setting) {
            $test_name = 'install.sh stops with ' . $setting;
            [$exit_code] = $this->run_install($folder, $setting);
            $t->assert($test_name, $exit_code, self::EXIT_STOPPED);
        }
        foreach (self::SAMPLE_SETTINGS_FINE as $setting) {
            $test_name = '... but not with ' . $setting;
            [$exit_code] = $this->run_install($folder, $setting);
            $t->assert($test_name, $exit_code, 0);
        }

        $test_name = 'install.sh accepts a missing web root';
        [$exit_code] = $this->run_install($folder, self::INSTALL_CHECK_ROOT);
        $t->assert($test_name, $exit_code, 0);
        $test_name = '... and one with the default page of apache';
        mkdir($folder . self::WWW_FOLDER);
        file_put_contents($folder . 'default.html', self::SAMPLE_DEFAULT_PAGE);
        file_put_contents($folder . self::WWW_PAGE, self::SAMPLE_DEFAULT_PAGE);
        [$exit_code] = $this->run_install($folder, self::INSTALL_CHECK_ROOT);
        $t->assert($test_name, $exit_code, 0);
        // negative: a page of the admin would else be lost
        $test_name = '... but not one with another page';
        file_put_contents($folder . self::WWW_PAGE, self::SAMPLE_OTHER_PAGE);
        [$exit_code] = $this->run_install($folder, self::INSTALL_CHECK_ROOT);
        $t->assert($test_name, $exit_code, self::EXIT_STOPPED);
        $test_name = '... which is not checked for another host';
        $call = 'TARGET_HOST=' . self::SAMPLE_HOST . '; ' . self::INSTALL_CHECK_ROOT;
        [$exit_code] = $this->run_install($folder, $call);
        $t->assert($test_name, $exit_code, 0);
        $test_name = '... nor the git folder of an earlier install';
        unlink($folder . self::WWW_PAGE);
        mkdir($folder . 'html.git');
        [$exit_code] = $this->run_install($folder, self::INSTALL_CHECK_ROOT);
        $t->assert($test_name, $exit_code, self::EXIT_STOPPED);

        $test_name = 'a failed clone stops the install';
        file_put_contents($folder . self::WWW_PAGE, self::SAMPLE_DEFAULT_PAGE);
        [$exit_code] = $this->run_install($folder, self::INSTALL_CLONE, 1);
        $t->assert($test_name, $exit_code, self::EXIT_STOPPED);
        $test_name = '... but not a clone after the removal of the default page';
        [$exit_code] = $this->run_install($folder, self::INSTALL_CLONE);
        $t->assert($test_name, $exit_code, 0);
        $t->assert($test_name, file_exists($folder . self::WWW_PAGE), false);

        // e.g. the only .env with the login passwords would else be lost
        $test_name = 'a failed setup of the database keeps the login passwords';
        file_put_contents($folder . self::ENV_FILE, self::SAMPLE_DEPLOYED_ENV);
        [$exit_code] = $this->run_install($folder, self::INSTALL_SETUP, 1);
        $t->assert($test_name, $exit_code, self::EXIT_STOPPED);
        $deployed_env = (string)file_get_contents($folder . self::ENV_FILE);
        $t->assert($test_name, $deployed_env, self::SAMPLE_DEPLOYED_ENV);
        $test_name = '... but not a setup without error';
        $inode = fileinode($folder . self::ENV_FILE);
        [$exit_code] = $this->run_install($folder, self::INSTALL_SETUP);
        $t->assert($test_name, $exit_code, 0);
        $deployed_env = $this->env_values((string)file_get_contents($folder . self::ENV_FILE));
        $t->assert($test_name, $deployed_env[ENV_ADMIN_PW], '');
        // e.g. the container would else still read the file with the passwords
        $test_name = '... which changes the file itself, because docker mounts it';
        clearstatcache();
        $t->assert($test_name, fileinode($folder . self::ENV_FILE), $inode);
        $test_name = '... and docker and ansible remove the login passwords too';
        $install_text = (string)file_get_contents(test_files::INSTALL_SCRIPT);
        foreach ([self::INSTALL_DOCKER, self::INSTALL_ANSIBLE] as $function) {
            $body = $this->install_function($install_text, $function);
            $t->assert_text_contains($test_name, $body, self::INSTALL_BLANK . ' .env');
        }
        $this->remove_folder($folder);
    }

    /**
     * the copy of the prod database only reads from prod and never leaves test without a database
     * @param test_cleanup $t the test environment
     * @param string $ts the name of the test section
     * @return void
     */
    private function run_copy_prod_db(test_cleanup $t, string $ts): void
    {
        $t->subheader($ts . 'copy of the prod database');
        $test_name = 'the prod database is copied to a test pod';
        [$exit_code, $calls] = $this->copy_prod_db([], self::CHECK_FINE);
        $t->assert($test_name, $exit_code, 0);
        $test_name = '... with a dump as the only command for the prod server';
        preg_match_all(self::COPY_SSH_PATTERN, $calls, $matches);
        $t->assert($test_name, $matches[0], [self::COPY_SSH_CALL]);
        $test_name = '... and without the personal data before it is used';
        $before_switch = explode(self::COPY_SWITCH, $calls, 2)[0];
        $t->assert_text_contains($test_name, $before_switch, self::COPY_CLEAN);
        $test_name = '... and stays in use after a check without errors';
        $t->assert_text_not_contains($test_name, $calls, self::COPY_SWITCH_BACK);
        $test_name = '... of the pages after the upgrade of the database';
        $t->assert_true($test_name, $this->is_in_order($calls, self::COPY_CHECK_ORDER));
        // negative: the data of the users differ from the rows of the setup, so this check would refuse each copy
        $test_name = '... but not of the rows of the setup';
        $t->assert_text_not_contains($test_name, $calls, self::INSTALLATION_CHECK_STEP);
        // negative: a failed check or one without a summary must not leave a broken database
        foreach ([self::CHECK_ERRORS, self::CHECK_STOPPED] as $check) {
            $test_name = 'the database of before is used again after the check "' . $check . '"';
            [$exit_code, $calls] = $this->copy_prod_db([], $check);
            $t->assert($test_name, $exit_code, self::EXIT_STOPPED);
            $t->assert_text_contains($test_name, $calls, self::COPY_SWITCH_BACK);
        }
        // negative: e.g. a copy started on the prod server would else replace the user data
        foreach (self::SAMPLE_COPY_REFUSED as $env) {
            $test_name = 'no copy with ' . key($env) . ' "' . current($env) . '"';
            [$exit_code, $calls] = $this->copy_prod_db($env, self::CHECK_FINE);
            $t->assert($test_name, $exit_code, self::EXIT_STOPPED);
            $t->assert_text_not_contains($test_name, $calls, self::SQL_CREATE_DATABASE);
        }

        $test_name = 'the clean-up covers all personal data, the open jobs and the environment';
        $clean_sql = (string)file_get_contents(test_files::COPY_PROD_DB_SQL);
        $t->assert($test_name, $this->missing_texts($clean_sql, self::COPY_CLEAN_PARTS), []);
        $test_name = '... but not a clean-up that only removes the emails';
        $missing = $this->missing_texts(self::SAMPLE_CLEAN_NO_JOBS, self::COPY_CLEAN_PARTS);
        $t->assert($test_name, $missing, array_slice(self::COPY_CLEAN_PARTS, 1));
    }

    /**
     * @param test_cleanup $t the test environment
     * @param string $ts the name of the test section
     * @return void
     */
    private function run_set_env(test_cleanup $t, string $ts): void
    {
        $t->subheader($ts . 'set_env.sh');
        $folder = $this->set_env_copy();
        file_put_contents($folder . self::ENV_FILE, self::SAMPLE_ENV);
        [, $output] = $this->run_bash($folder, [self::SET_ENV], self::SAMPLE_ENV_ANSWERS);
        $env = $this->env_values((string)file_get_contents($folder . self::ENV_FILE));
        $vault = $this->vault_values($folder . self::ANSIBLE_VAULT);
        // e.g. a pod would else run with the known password change_me of .env.example
        $test_name = 'set_env.sh asks for each placeholder, but not for a key with a real value';
        preg_match_all(self::SET_ENV_ASKED_PATTERN, $output, $matches);
        $t->assert($test_name, $matches[1], self::SAMPLE_ENV_ASKED);
        $test_name = '... writes the answer';
        $this_url = $env[ENV_THIS_URL];
        $t->assert($test_name, $this_url, self::SAMPLE_THIS_URL);
        $test_name = '... keeps the password of the existing .env';
        $kept_pw = $env[ENV_CO_ADMIN_PW];
        $t->assert($test_name, $kept_pw, self::SAMPLE_KEPT_PW);
        $test_name = '... and creates a password and the pod secret for an empty answer';
        $created = [strlen($env[ENV_PGSQL_PASSWORD]), strlen($env[ENV_POD_SECRET])];
        $t->assert($test_name, $created, self::SET_ENV_CREATED_LEN);
        // negative: e.g. the placeholder admin2 would else get a login that nobody has asked for
        $test_name = '... but leaves the login of an optional server admin empty';
        $t->assert($test_name, $env[ENV_SERVER_ADMIN_2_PW], '');
        // e.g. the role would else create the database user with another password than the .env of the install has
        $test_name = 'the .env and the vault of the ansible install have the same passwords';
        $t->assert($test_name, $this->vault_diff($env, $vault), []);
        // negative: a vault of another .env differs
        $test_name = '... but not the .env before the answers';
        $sample_env = $this->env_values(self::SAMPLE_ENV);
        $t->assert($test_name, $this->vault_diff($sample_env, $vault), self::SAMPLE_VAULT_CHANGED);
        // the other users of the server may not read the secrets
        $test_name = '... and only the owner may read the .env and the vault';
        clearstatcache();
        $modes = [fileperms($folder . self::ENV_FILE) & 0777, fileperms($folder . self::ANSIBLE_VAULT) & 0777];
        $t->assert($test_name, $modes, self::FILE_MODES_SECRET);
        $this->remove_folder($folder);
    }

    /**
     * the questions of a new install: its type, the database and the environment, each with a default
     * @param test_cleanup $t the test environment
     * @param string $ts the name of the test section
     * @return void
     */
    private function run_install_questions(test_cleanup $t, string $ts): void
    {
        $t->subheader($ts . 'questions of a new install');
        $folder = $this->set_env_copy();
        $test_name = 'without .env.example the install stops';
        [$exit_code] = $this->run_install($folder, self::INSTALL_ENV_CALL);
        $t->assert($test_name, $exit_code, self::EXIT_STOPPED);
        copy(test_files::ENV_EXAMPLE, $folder . '.env.example');
        $test_name = 'install.sh reads an existing .env before the download like set_env.sh';
        $install_text = (string)file_get_contents(test_files::INSTALL_SCRIPT);
        $set_env_text = (string)file_get_contents(test_files::SET_ENV_SCRIPT);
        foreach (['envValue', 'envHasKey'] as $function) {
            $body = $this->install_function($install_text, $function);
            $t->assert($test_name, $body, $this->install_function($set_env_text, $function));
        }
        $test_name = '... and uses the defaults of .env.example before the download';
        $example = $this->env_values((string)file_get_contents(test_files::ENV_EXAMPLE));
        $defaults = array_map(fn(string $key) => $example[$key], self::INSTALL_DEFAULTS);
        $lines = array_map(fn(string $name, string $value) => $name . '="' . $value . '"', array_keys($defaults), $defaults);
        $t->assert($test_name, $this->missing_texts($install_text, $lines), []);

        foreach (self::SAMPLE_INSTALLS as [$parameter, $answers, $expected]) {
            $test_name = 'the settings with the parameter "' . $parameter . '" and ' . json_encode($answers);
            [, $output] = $this->run_install($folder, $parameter . '; ' . self::INSTALL_ENV_CALL, 0, $answers);
            $env = $this->env_values((string)file_get_contents($folder . self::ENV_FILE));
            $t->assert($test_name, array_diff_assoc($expected, $env), []);
            $test_name = '... which asks only for the password of the selected database';
            $is_mysql = ($env[ENV_DB] == 'MySQL');
            $used = $is_mysql ? ENV_MYSQL_PASSWORD : ENV_PGSQL_PASSWORD;
            $unused = $is_mysql ? ENV_PGSQL_PASSWORD : ENV_MYSQL_PASSWORD;
            preg_match_all(self::SET_ENV_ASKED_PATTERN, $output, $matches);
            $t->assert($test_name, array_values(array_intersect([$used, $unused], $matches[1])), [$used]);
            // the empty answer to the login has switched the second server admin off
            $test_name = '... and not for the ips of a server admin without login';
            $t->assert($test_name, in_array(ENV_SERVER_ADMIN_2_IP_FROM, $matches[1]), false);

            $settings = $this->env_values((string)strstr($output, self::SETTINGS_TITLE));
            $test_name = '... and repeats the settings at the end';
            $t->assert($test_name, $settings[ENV_THIS_URL], $env[ENV_THIS_URL]);
            $summary = $env[ENVIRONMENT] . ' with the branch ' . $env[ENV_BRANCH];
            $t->assert_text_contains($test_name, (string)strstr($output, self::SETTINGS_TITLE), $summary);
            $test_name = '... with the created passwords in clear text';
            $t->assert($test_name, [$settings[$used], $settings[ENV_ADMIN_PW]], [$env[$used], $env[ENV_ADMIN_PW]]);
            $test_name = '... of which the .env has only the hash for the server admin';
            $t->assert_true($test_name, password_verify($settings[ENV_SERVER_ADMIN_PW], $env[ENV_SERVER_ADMIN_PW]));
            // negative: the pod secret is no login of the admin
            $test_name = '... but not the pod secret';
            $t->assert_text_not_contains($test_name, $output, $env[ENV_POD_SECRET]);
            $test_name = '... and names the mails that are still to be set';
            $open_mails = [ENV_SERVER_ADMIN_MAIL, ENV_ADMIN_MAIL, ENV_SIGNUP_MAIL];
            $t->assert_text_contains($test_name, $output, self::OPEN_MAILS_TITLE . implode(' ', $open_mails) . "\n");
        }
        $test_name = 'the settings do not show a password that the admin has entered';
        [, $output] = $this->run_install($folder, 'source ' . self::SET_ENV . '; askValue ' . self::ENV_FILE . ' '
            . ENV_ADMIN_PW . ' ""; FINISHED=true; showSettings', 0, self::SAMPLE_ADMIN_PW . "\n");
        $t->assert_text_contains($test_name, $output, ENV_ADMIN_PW . ' as entered');
        $t->assert_text_not_contains($test_name, $output, self::SAMPLE_ADMIN_PW);
        $test_name = 'a stop before the questions shows no settings and counts as one error only';
        [, $output] = $this->run_install($folder, 'trap \'showSettings; echo "$?"\' EXIT; exit 1');
        $t->assert($test_name, $output, "0\n");

        $test_name = 'a variable of the server skips no question of install.sh';
        $t->assert($test_name, $this->missing_texts($install_text, self::INSTALL_RESET_VARS), []);
        file_put_contents($folder . self::ENV_FILE, self::SAMPLE_PROD_ENV);
        foreach (self::SAMPLE_HOST_INSTALLS as $answers => $expected) {
            $test_name = 'the environment is also asked with the .env of another host and ' . json_encode($answers);
            $call = 'TARGET_HOST=' . self::SAMPLE_HOST . '; ' . self::ASK_SETTINGS_CALL;
            [, $output] = $this->run_install($folder, $call, 0, $answers);
            $t->assert_text_contains($test_name, $output, self::ENV_QUESTION);
            $t->assert_text_contains($test_name, $output, $expected . "\n");
        }
        $test_name = '... but dev never replaces a prod pod of another host';
        [$exit_code] = $this->run_install($folder, sprintf(self::HOST_ENV_CALL, ENV_PROD, ENV_DEV));
        $t->assert($test_name, $exit_code, self::EXIT_STOPPED);
        $test_name = '... only a dev pod';
        [$exit_code] = $this->run_install($folder, sprintf(self::HOST_ENV_CALL, ENV_DEV, ENV_DEV));
        $t->assert($test_name, $exit_code, 0);
        foreach (self::SAMPLE_REINSTALLS as [$pod_line, $answers, $expected]) {
            $test_name = 'the reinstall of a prod pod with "' . $pod_line . '" and ' . json_encode($answers);
            file_put_contents($folder . self::POD_FILE, $pod_line . "\n");
            [, $output] = $this->run_install($folder, self::ASK_SETTINGS_CALL, 0, $answers);
            // a script is started, so a file timeout is used to avoid a false timeout
            $t->assert_text_contains($test_name, $output, $expected . "\n", $t::TIMEOUT_LIMIT_FILE);
        }
        unlink($folder . self::POD_FILE);

        $test_name = 'the reinstall asks all questions of a new install again, but keeps each value for an empty answer';
        file_put_contents($folder . self::ENV_FILE, self::SAMPLE_REINSTALL_ENV);
        $call = 'BASE_ENV=$PWD/.env; ' . self::INSTALL_ENV_CALL;
        [, $output] = $this->run_install($folder, $call, 0, "direct\ndev\n");
        $env = $this->env_values((string)file_get_contents($folder . self::ENV_FILE));
        $t->assert($test_name, array_diff_assoc(self::SAMPLE_REINSTALL_KEPT, $env), [], $t::TIMEOUT_LIMIT_LONG);
        $t->assert_text_contains($test_name, $output, 'ADMIN_MAIL is "admin@pod.example.org"');
        $test_name = '... and does not name a mail that is set as still to be set';
        $open_mails = explode(' ', trim(explode(self::OPEN_MAILS_TITLE, $output)[1] ?? ''));
        $t->assert($test_name, array_intersect([ENV_SERVER_ADMIN_MAIL, ENV_ADMIN_MAIL], $open_mails), [ENV_SERVER_ADMIN_MAIL]);
        $test_name = '... without showing a password';
        $t->assert_text_contains($test_name, $output, ENV_PGSQL_PASSWORD . ' is set');
        $t->assert_text_not_contains($test_name, $output, self::SAMPLE_KEPT_PW);
        $test_name = '... and creates a login that the earlier install has removed from the .env';
        $created = strlen($env[ENV_ADMIN_PW]);
        $t->assert($test_name, $created, self::SET_ENV_CREATED_LEN[0]);
        $this->remove_folder($folder);
    }

    /**
     * the choice between the upgrade and the reinstall of an installed pod
     * @param test_cleanup $t the test environment
     * @param string $ts the name of the test section
     * @return void
     */
    private function run_existing_pod(test_cleanup $t, string $ts): void
    {
        $t->subheader($ts . 'an installed pod');
        $folder = $this->set_env_copy();
        mkdir($folder . self::WWW_SCRIPTS, 0700, true);
        file_put_contents($folder . self::ENV_FILE, self::SAMPLE_PROD_ENV);
        // negative: e.g. after an uninstall that has kept the .env
        $test_name = 'without the program there is no question for the upgrade';
        [, $output] = $this->run_install($folder, self::EXISTING_POD_CALL);
        $t->assert($test_name, $output, "installation\n");
        foreach (['server_admin.sh', 'update.sh'] as $script) {
            file_put_contents($folder . self::WWW_SCRIPTS . $script, self::SAMPLE_POD_SCRIPT);
            chmod($folder . self::WWW_SCRIPTS . $script, 0700);
        }
        foreach (['' => 'upgrade', "upgrade\n" => 'upgrade', "reinstall\n" => 'installation'] as $answer => $action) {
            $test_name = 'the action for an installed pod with the answer ' . json_encode($answer);
            [, $output] = $this->run_install($folder, self::EXISTING_POD_CALL, 0, $answer);
            $t->assert_text_contains($test_name, $output, self::EXISTING_POD_QUESTION);
            $t->assert_text_contains($test_name, $output, ': ' . $action . "\n");
        }
        $test_name = '... but no question for the install of another host';
        [, $output] = $this->run_install($folder, 'TARGET_HOST=' . self::SAMPLE_HOST . '; ' . self::EXISTING_POD_CALL);
        $t->assert($test_name, $output, "installation\n");

        $test_name = 'the upgrade updates the program and the database and checks the pod';
        [$exit_code, $output] = $this->run_install($folder, self::POD_UPGRADE_CALL);
        $t->assert($test_name, $exit_code, 0, $t::TIMEOUT_LIMIT_FILE);
        $t->assert($test_name, $this->missing_texts($output, self::UPGRADE_DIRECT), []);
        // negative: the check of the database expects the rows of the setup and not the data of the users
        $test_name = '... but not its database';
        $t->assert($test_name, $this->missing_texts($output, self::UPGRADE_NO_DB_CHECK), self::UPGRADE_NO_DB_CHECK);
        $test_name = '... and stops after an error without the check';
        [$exit_code, $output] = $this->run_install($folder, 'export POD_EXIT=1; ' . self::POD_UPGRADE_CALL);
        $t->assert($test_name, $exit_code, self::EXIT_STOPPED, $t::TIMEOUT_LIMIT_FILE);
        $t->assert($test_name, $this->missing_texts($output, self::UPGRADE_DIRECT), [self::UPGRADE_DIRECT[1]]);
        $test_name = '... and in docker from the host';
        file_put_contents($folder . self::POD_FILE, "INSTALL_TYPE=docker\n");
        [, $output] = $this->run_install($folder, self::POD_UPGRADE_CALL);
        $t->assert($test_name, $this->missing_texts($output, self::UPGRADE_DOCKER), [], $t::TIMEOUT_LIMIT_FILE);
        $test_name = '... also without the check of the database';
        $t->assert($test_name, $this->missing_texts($output, self::UPGRADE_NO_DB_CHECK), self::UPGRADE_NO_DB_CHECK);

        $test_name = 'the reinstall of a prod pod stops without the list of the install';
        unlink($folder . self::POD_FILE);
        [$exit_code] = $this->run_install($folder, self::REINSTALL_CALL);
        $t->assert($test_name, $exit_code, self::EXIT_STOPPED);
        $test_name = 'a refused uninstall stops the reinstall and changes nothing';
        file_put_contents($folder . self::POD_FILE, "DATABASE=zukunft\n");
        file_put_contents($folder . self::WWW_SCRIPTS . 'uninstall.sh', self::SAMPLE_UNINSTALL_REFUSED);
        [$exit_code, $output] = $this->run_install($folder, self::REINSTALL_CALL);
        $t->assert($test_name, $exit_code, self::EXIT_STOPPED);
        $t->assert_text_not_contains($test_name, $output, self::REINSTALL_NEXT);
        $t->assert($test_name, file_get_contents($folder . self::ENV_FILE), self::SAMPLE_PROD_ENV);
        $t->assert($test_name, glob($folder . self::ENV_COPIES), []);
        $test_name = 'the reinstall removes the pod with its database, but keeps its settings';
        file_put_contents($folder . self::WWW_SCRIPTS . 'uninstall.sh', self::SAMPLE_UNINSTALL);
        [, $output] = $this->run_install($folder, self::REINSTALL_CALL);
        $t->assert_text_contains($test_name, $output, 'uninstall.sh ' . self::UNINSTALL_WITH_DATA);
        $t->assert_text_contains($test_name, $output, self::REINSTALL_NEXT . $folder . self::ENV_FILE);
        $t->assert($test_name, file_get_contents($folder . self::ENV_FILE), self::SAMPLE_PROD_ENV);
        $t->assert($test_name, glob($folder . self::ENV_COPIES), []);
        $test_name = '... also if the uninstall is interrupted';
        file_put_contents($folder . self::WWW_SCRIPTS . 'uninstall.sh', self::SAMPLE_UNINSTALL_INTERRUPTED);
        [, $output] = $this->run_install($folder, 'countErrors; ' . self::REINSTALL_CALL);
        $t->assert_text_not_contains($test_name, $output, self::REINSTALL_NEXT);
        $t->assert($test_name, file_get_contents($folder . self::ENV_FILE), self::SAMPLE_PROD_ENV);
        $t->assert($test_name, glob($folder . self::ENV_COPIES), []);
        $test_name = '... but not from a folder that it removes';
        $call = str_replace('CURRENT_DIR=/;', 'CURRENT_DIR=$WWW_ROOT;', self::REINSTALL_CALL);
        [$exit_code] = $this->run_install($folder, $call);
        $t->assert($test_name, $exit_code, self::EXIT_STOPPED);
        // e.g. the admin had to type the name of the database after the reinstall had been confirmed
        $test_name = 'the reinstall answers the question of the uninstall with the name of the database';
        file_put_contents($folder . self::WWW_SCRIPTS . 'uninstall.sh', self::SAMPLE_UNINSTALL_ANSWER);
        [, $output] = $this->run_install($folder, self::REINSTALL_CALL);
        $t->assert_text_contains($test_name, $output, self::UNINSTALL_ANSWER_DB);
        // negative: without a database, e.g. of a stopped install, the uninstall keeps the data and gets a yes
        $test_name = '... but with yes if the install names no database';
        file_put_contents($folder . self::POD_FILE, '');
        [, $output] = $this->run_install($folder, self::REINSTALL_CALL);
        file_put_contents($folder . self::POD_FILE, "DATABASE=zukunft\n");
        $t->assert_text_contains($test_name, $output, self::UNINSTALL_ANSWER_YES);

        // e.g. after uninstall.sh without --with-data
        $this->remove_folder($folder . self::WWW_FOLDER . DIRECTORY_SEPARATOR);
        $test_name = 'the kept database of a prod pod is not replaced by a dev pod';
        [$exit_code] = $this->run_install($folder, self::REINSTALL_CALL);
        $t->assert($test_name, $exit_code, self::EXIT_STOPPED);
        $test_name = '... but the one of a dev pod is';
        $call = str_replace('INSTALLED_ENV=prod', 'INSTALLED_ENV=dev', self::REINSTALL_CALL);
        [$exit_code] = $this->run_install($folder, $call);
        $t->assert($test_name, $exit_code, 0);
        $this->remove_folder($folder);
    }

    /**
     * the removal of an old installation without the list for the uninstall
     * @param test_cleanup $t the test environment
     * @param string $ts the name of the test section
     * @return void
     */
    private function run_old_pod(test_cleanup $t, string $ts): void
    {
        $t->subheader($ts . 'an old installation');
        $folder = $this->set_env_copy();
        $program = $folder . self::WWW_SCRIPTS . 'server_admin.sh';
        // negative: nothing is removed without the request
        foreach (['', "no\n"] as $answer) {
            $test_name = 'an old installation without a .env is kept with the answer ' . json_encode($answer);
            $this->old_pod($folder);
            [$exit_code, $output] = $this->run_install($folder, self::OLD_POD_CALL, 0, $answer);
            $t->assert($test_name, $exit_code, self::EXIT_STOPPED);
            $t->assert_text_contains($test_name, $output, self::OLD_POD_QUESTION);
            $t->assert($test_name, file_exists($program), true);
        }
        $test_name = '... and for another environment than dev';
        [$exit_code] = $this->run_install($folder, 'ENV=test; ' . self::OLD_POD_CALL, 0, "yes\n");
        $t->assert($test_name, $exit_code, self::EXIT_STOPPED);
        $t->assert($test_name, file_exists($program), true);
        $test_name = '... but removed for dev if requested';
        [$exit_code, $output] = $this->run_install($folder, self::OLD_POD_CALL, 0, "yes\n");
        $t->assert($test_name, $exit_code, 0);
        $t->assert_text_contains($test_name, $output, self::REINSTALL_NEXT);
        $test_name = '... also if only the git folder is left';
        mkdir(dirname($folder . self::GIT_CONFIG));
        file_put_contents($folder . self::GIT_CONFIG, self::SAMPLE_GIT_CONFIG);
        [$exit_code] = $this->run_install($folder, self::OLD_POD_CALL, 0, "yes\n");
        $t->assert($test_name, $exit_code, 0);

        $test_name = 'the reinstall of a dev pod keeps the .env of the web root';
        $this->old_pod($folder);
        file_put_contents($folder . self::WWW_ENV, self::SAMPLE_WWW_ENV);
        $call = 'BASE_ENV=$PWD/' . self::WWW_ENV . '; INSTALLED_ENV=dev; ' . self::OLD_POD_CALL;
        [, $output] = $this->run_install($folder, $call, 0, "reinstall\n");
        $t->assert_text_contains($test_name, $output, self::REINSTALL_NEXT . $folder . self::ENV_FILE);
        $t->assert($test_name, file_get_contents($folder . self::ENV_FILE), self::SAMPLE_WWW_ENV);
        $t->assert($test_name, glob($folder . self::ENV_COPIES), []);

        $docker_stopped = str_replace('docker() { :; }; ', sprintf(self::OLD_DOCKER, self::OLD_DOCKER_STOPPED), self::OLD_POD_CALL);
        $docker_running = str_replace('docker() { :; }; ', sprintf(self::OLD_DOCKER, self::OLD_DOCKER_RUNNING), self::OLD_POD_CALL);
        $docker_missing = str_replace('docker() { :; }; ', self::OLD_DOCKER_MISSING, self::OLD_POD_CALL);
        // negative: the containers and the volume with the old password would else stay without a message
        $test_name = 'the old installation is kept if docker does not answer';
        $this->old_pod($folder);
        file_put_contents($folder . self::COMPOSE_FILE, '');
        [$exit_code] = $this->run_install($folder, $docker_stopped, 0, "yes\n");
        $t->assert($test_name, $exit_code, self::EXIT_STOPPED);
        $t->assert($test_name, file_exists($program), true);
        $test_name = '... and else removed with its containers and their data';
        [$exit_code, $output] = $this->run_install($folder, $docker_running, 0, "yes\n");
        $t->assert($test_name, $exit_code, 0);
        $t->assert_text_contains($test_name, $output, self::OLD_DOCKER_DOWN);
        $t->assert($test_name, file_exists($program), false);
        $test_name = '... also without docker';
        $this->old_pod($folder);
        file_put_contents($folder . self::COMPOSE_FILE, '');
        [$exit_code] = $this->run_install($folder, $docker_missing, 0, "yes\n");
        $t->assert($test_name, $exit_code, 0);

        // the sample of uninstall.sh keeps the program like uninstall.sh keeps an own checkout of the developer
        foreach (["yes\n" => self::EXIT_STOPPED, "yes\nyes\n" => 0] as $answers => $expected) {
            $test_name = 'a program that uninstall.sh keeps is only removed after a further yes: ' . json_encode($answers);
            $this->old_pod($folder);
            file_put_contents($folder . self::POD_FILE, "DATABASE=zukunft\n");
            file_put_contents($folder . self::WWW_SCRIPTS . 'uninstall.sh', self::SAMPLE_POD_SCRIPT);
            [$exit_code, $output] = $this->run_install($folder, self::OLD_POD_CALL, 0, $answers);
            $t->assert($test_name, $exit_code, $expected);
            $t->assert($test_name, file_exists($program), $expected != 0);
            $t->assert_text_not_contains($test_name, $output, self::KEPT_DATABASE);
        }
        unlink($folder . self::POD_FILE);
        $test_name = 'without the list of the install the question names the database that is kept';
        $this->old_pod($folder);
        [, $output] = $this->run_install($folder, self::OLD_POD_CALL, 0, "yes\n");
        $t->assert_text_contains($test_name, $output, self::KEPT_DATABASE);

        // negative: the files of the admin are never removed
        $test_name = 'each type of the install stops before the first change if the web root has other files';
        $main = $this->install_function((string)file_get_contents(test_files::INSTALL_SCRIPT), self::INSTALL_MAIN);
        $t->assert_text_contains($test_name, $main, self::MAIN_CHECK_ROOT);
        $test_name = 'a web root without zukunft.com is not removed';
        mkdir($folder . self::WWW_FOLDER);
        file_put_contents($folder . self::WWW_PAGE, self::SAMPLE_OTHER_PAGE);
        [$exit_code, $output] = $this->run_install($folder, self::OLD_POD_CALL, 0, "yes\n");
        $t->assert($test_name, $exit_code, self::EXIT_STOPPED);
        $t->assert_text_not_contains($test_name, $output, self::OLD_POD_QUESTION);
        $t->assert($test_name, file_get_contents($folder . self::WWW_PAGE), self::SAMPLE_OTHER_PAGE);
        $test_name = '... nor a git folder of another program';
        $this->old_pod($folder);
        file_put_contents($folder . self::GIT_CONFIG, '');
        [$exit_code] = $this->run_install($folder, self::OLD_POD_CALL, 0, "yes\n");
        $t->assert($test_name, $exit_code, self::EXIT_STOPPED);
        $t->assert($test_name, [file_exists($program), file_exists($folder . self::GIT_CONFIG)], [true, true]);
        $this->remove_folder($folder);
    }

    /**
     * the new password hashes of the users of 0.0.2, which only the admin can read
     * @param test_cleanup $t the test environment
     * @param string $ts the name of the test section
     * @return void
     */
    private function run_user_hash(test_cleanup $t, string $ts): void
    {
        $t->subheader($ts . 'the new passwords of the users of 0.0.2');
        $folder = $this->set_env_copy();
        $test_name = 'without the files of 0.0.2 the import gets its default folder and no password hash';
        [, $output] = $this->run_install($folder, self::USER_HASH_CALL);
        $t->assert_text_contains($test_name, $output, self::USER_HASH_STEP . self::IMPORT_V002_DIR . "\n");
        $t->assert_text_not_contains($test_name, $output, self::SAMPLE_USER_HASH);
        $test_name = '... and else the csv and the json files of the folder in which install.sh is started';
        file_put_contents($folder . self::USER_HASH_FILE, self::SAMPLE_USER_HASH);
        foreach ([...self::SAMPLE_V002_FILES, self::SAMPLE_V002_ALL] as $file) {
            file_put_contents($folder . $file, '{}');
        }
        [, $output] = $this->run_install($folder, self::USER_HASH_CALL);
        $files = implode("\n", self::SAMPLE_V002_FILES);
        $t->assert_text_contains($test_name, $output, self::SAMPLE_USER_HASH . $files . "\nfiles end");
        $test_name = '... of which only the original is left, because the users json has personal data';
        preg_match('/^copy: (.+)$/m', $output, $copy);
        $t->assert($test_name, file_exists($copy[1] ?? $folder), false);
        $t->assert($test_name, file_exists($folder . self::SAMPLE_V002_FILES[1]), true);
        $test_name = 'the files are taken from the data folder of the start folder';
        mkdir($folder . self::DATA_V002_DIR);
        file_put_contents($folder . self::DATA_V002_DIR . self::USER_HASH_FILE, self::SAMPLE_USER_HASH_DIR);
        file_put_contents($folder . self::DATA_V002_DIR . self::SAMPLE_V002_FILES[1], '{}');
        [, $output] = $this->run_install($folder, self::USER_HASH_CALL);
        $result = self::SAMPLE_USER_HASH_DIR . self::SAMPLE_V002_FILES[1] . "\nfiles end";
        $t->assert_text_contains($test_name, $output, $result);
        $test_name = '... and then not from the start folder itself';
        $t->assert_text_not_contains($test_name, $output, self::SAMPLE_V002_FILES[0]);
        $this->remove_folder($folder);
        $this->run_role_v002($t);
    }

    /**
     * the import of the files of 0.0.2 by the ansible role, which has them on the computer that runs ansible
     * @param test_cleanup $t the test environment
     * @return void
     */
    private function run_role_v002(test_cleanup $t): void
    {
        $test_name = 'the role uses the same data folder as install.sh';
        $defaults = yaml_parse_file(test_files::ANSIBLE_DEFAULTS);
        $folder_name = basename($defaults[self::ROLE_DATA_V002]) . DIRECTORY_SEPARATOR;
        $t->assert($test_name, $folder_name, self::DATA_V002_DIR);
        // e.g. the home of root, which starts install.sh, does not have the files of the admin
        $test_name = '... and gets it from install.sh ansible';
        $install_text = (string)file_get_contents(test_files::INSTALL_SCRIPT);
        $ansible_text = $this->install_function($install_text, self::INSTALL_ANSIBLE);
        $t->assert_text_contains($test_name, $ansible_text, self::INSTALL_ROLE_V002);

        $import = yaml_parse_file(test_files::ANSIBLE_IMPORT_V002_TASKS)[0];
        $run_tasks = array_filter($import[self::ANSIBLE_BLOCK], fn(array $task) => $this->task_command($task) != '');
        $test_name = 'the role never shows the password hashes of the import';
        $t->assert($test_name, array_column($run_tasks, self::ANSIBLE_NO_LOG), [true]);
        $test_name = '... nor the personal data of the copied files';
        $copy_tasks = array_filter($import[self::ANSIBLE_BLOCK], fn(array $task) => isset($task[self::ANSIBLE_COPY]));
        $t->assert($test_name, array_column($copy_tasks, self::ANSIBLE_DIFF), [false]);
        $test_name = '... and removes the copy on the server also after an error';
        $end_files = array_column($import[self::ANSIBLE_ALWAYS], self::ANSIBLE_FILE);
        $t->assert($test_name, array_column($end_files, 'state'), [self::ANSIBLE_ABSENT]);
    }

    /**
     * create the files of an old installation without the list for the uninstall
     * @param string $folder the temp folder of set_env_copy()
     * @return void
     */
    private function old_pod(string $folder): void
    {
        foreach ([self::WWW_SCRIPTS . 'server_admin.sh' => '', self::GIT_CONFIG => self::SAMPLE_GIT_CONFIG] as $file => $text) {
            if (!is_dir(dirname($folder . $file))) {
                mkdir(dirname($folder . $file), 0700, true);
            }
            file_put_contents($folder . $file, $text);
        }
    }

    /**
     * the checkout beside install.sh, which only ansible uses
     * @param test_cleanup $t the test environment
     * @param string $ts the name of the test section
     * @return void
     */
    private function run_checkout(test_cleanup $t, string $ts): void
    {
        $t->subheader($ts . 'the checkout for ansible');
        $folder = $this->set_env_copy();
        $checkout_env = $folder . self::CHECKOUT_ENV;
        mkdir(dirname($checkout_env));
        file_put_contents($checkout_env, self::SAMPLE_CHECKOUT_ENV);
        // negative: its .env is the one of the other host
        $test_name = 'the checkout for another host is used again';
        [, $output] = $this->run_install($folder, 'TARGET_HOST=' . self::SAMPLE_HOST . '; ' . self::CHECKOUT_CALL);
        $t->assert($test_name, $output, $checkout_env . "\n");
        $test_name = 'the checkout of an earlier install is back if the new one cannot be cloned';
        [$exit_code] = $this->run_install($folder, self::CHECKOUT_CALL, 1);
        $t->assert($test_name, $exit_code, self::EXIT_STOPPED);
        $t->assert($test_name, file_get_contents($checkout_env), self::SAMPLE_CHECKOUT_ENV);
        $test_name = 'the checkout of an earlier install is moved with its .env, so that ansible uses the new role';
        [, $output] = $this->run_install($folder, self::CHECKOUT_CALL);
        $moved = glob($folder . self::CHECKOUT_MOVED);
        $t->assert($test_name, array_map('file_get_contents', $moved), [self::SAMPLE_CHECKOUT_ENV]);
        $t->assert($test_name, file_exists($checkout_env), false);
        $test_name = '... which is still the base of the install';
        $t->assert_text_contains($test_name, $output, "\n" . $moved[0] . "\n");
        $this->remove_folder($folder);
    }

    /**
     * the .env of an earlier install is the base of the next one and is never replaced without a copy
     * @param test_cleanup $t the test environment
     * @param string $ts the name of the test section
     * @return void
     */
    private function run_existing_env(test_cleanup $t, string $ts): void
    {
        $t->subheader($ts . 'an existing .env');
        $folder = $this->set_env_copy();
        $checkout_env = $folder . self::CHECKOUT_ENV;
        mkdir(dirname($checkout_env));
        mkdir($folder . self::WWW_FOLDER);
        $test_name = 'without a .env none is used';
        [, $output] = $this->run_install($folder, self::EXISTING_ENV_CALL);
        $t->assert($test_name, $output, "\n");
        $test_name = 'the .env of a checkout is used';
        file_put_contents($checkout_env, self::SAMPLE_CHECKOUT_ENV);
        [, $output] = $this->run_install($folder, self::EXISTING_ENV_CALL);
        $t->assert($test_name, $output, $checkout_env . "\n");

        // e.g. the pod of another host has other passwords than the one of this server
        $test_name = '... also for another host if this server has a deployed one';
        file_put_contents($folder . self::WWW_ENV, self::SAMPLE_WWW_ENV);
        [, $output] = $this->run_install($folder, 'TARGET_HOST=' . self::SAMPLE_HOST . '; ' . self::EXISTING_ENV_CALL);
        $t->assert($test_name, $output, $checkout_env . "\n");
        $test_name = '... but not for this server';
        [, $output] = $this->run_install($folder, self::EXISTING_ENV_CALL);
        $t->assert($test_name, $output, $folder . self::WWW_ENV . "\n");
        $test_name = 'the .env above the web root is used before the one in it';
        file_put_contents($folder . self::ENV_FILE, self::SAMPLE_ABOVE_ENV);
        [, $output] = $this->run_install($folder, self::EXISTING_ENV_CALL);
        $t->assert($test_name, $output, $folder . self::ENV_FILE . "\n");
        $test_name = '... but not before the one of the installed pod';
        file_put_contents($folder . self::POD_FILE, 'ENV_FILE=' . $folder . self::WWW_ENV . "\n");
        [, $output] = $this->run_install($folder, self::EXISTING_ENV_CALL);
        $t->assert($test_name, $output, $folder . self::WWW_ENV . "\n");
        unlink($folder . self::POD_FILE);
        $test_name = 'the .env above the web root is not changed before the database is checked';
        [, $output] = $this->run_install($folder, 'BASE_ENV=$PWD/.env; unset -f install; initEnvironment; '
            . 'cat "$ENV_FILE"; rm -rf "$ENV_DIR"');
        $t->assert_text_contains($test_name, $output, self::SAMPLE_ABOVE_ENV);
        $t->assert($test_name, file_get_contents($folder . self::ENV_FILE), self::SAMPLE_ABOVE_ENV);

        $test_name = 'ansible keeps a copy of the replaced .env of the checkout that only the owner can read';
        $ansible_call = 'BASE_ENV=$PWD/.env; ANSIBLE=true; unset -f install; cd zukunft.com; initEnvironment';
        $this->run_install($folder, $ansible_call);
        $t->assert_text_contains($test_name, file_get_contents($checkout_env), self::SAMPLE_ABOVE_ENV);
        $copies = glob($folder . self::ENV_COPIES);
        $t->assert($test_name, array_map('file_get_contents', $copies), [self::SAMPLE_CHECKOUT_ENV]);
        $t->assert($test_name, array_map(fn(string $copy) => fileperms($copy) & 0777, $copies), [0600]);
        $test_name = '... but no copy if the .env of the checkout itself is used';
        $this->run_install($folder, str_replace('$PWD/.env', '$PWD/' . self::CHECKOUT_ENV, $ansible_call));
        $t->assert($test_name, count(glob($folder . self::ENV_COPIES)), 1);

        $test_name = 'the install copies a deployed .env before it is replaced';
        file_put_contents($checkout_env, self::SAMPLE_CHECKOUT_ENV);
        [, $output] = $this->run_install($folder, self::INSTALL_PREPARE);
        $t->assert_text_contains($test_name, strstr($output, self::ENV_COPY_COMMAND_START, true),
            self::ENV_KEEP_COMMAND_START);
        $test_name = '... but not the same .env';
        file_put_contents($checkout_env, file_get_contents($folder . self::ENV_FILE));
        [, $output] = $this->run_install($folder, self::INSTALL_PREPARE);
        $t->assert_text_not_contains($test_name, $output, self::ENV_KEEP_COMMAND_START);
        $test_name = '... like the ansible role';
        $env_tasks = array_filter(yaml_parse_file(test_files::ANSIBLE_PROGRAM_TASKS),
            fn(array $task) => ($task['ansible.builtin.template']['src'] ?? '') == 'env.j2');
        $t->assert($test_name, array_column(array_column($env_tasks, 'ansible.builtin.template'), 'backup'), [true]);

        // e.g. ENV=dev of .env.example would else recreate the database of a prod pod
        $test_name = 'an older .env gets the missing keys, but never the environment or the setup by the browser';
        copy(test_files::ENV_EXAMPLE, $folder . '.env.example');
        file_put_contents($folder . self::ENV_FILE, self::SAMPLE_OLD_ENV);
        [, $output] = $this->run_bash($folder, [self::SET_ENV]);
        $env = $this->env_values((string)file_get_contents($folder . self::ENV_FILE));
        $found = array_map(fn(string $key) => $env[$key] ?? null, array_keys(self::SAMPLE_OLD_ENV_ADDED));
        $t->assert($test_name, $found, array_values(self::SAMPLE_OLD_ENV_ADDED));
        $test_name = '... which the output names';
        $t->assert_text_contains($test_name, $output, self::SAMPLE_KEY_NOT_ADDED);
        $test_name = '... and adds each key only once';
        [, $output] = $this->run_bash($folder, [self::SET_ENV]);
        $t->assert_text_not_contains($test_name, $output, self::ENV_KEY_ADDED);
        $this->remove_folder($folder);
    }

    /**
     * @param test_cleanup $t the test environment
     * @param string $ts the name of the test section
     * @return void
     */
    private function run_ansible(test_cleanup $t, string $ts): void
    {
        $t->subheader($ts . 'install.sh ansible');
        // e.g. -e zukunft_initial_install=true of the README would else stop the install with ansible 2.19 of Debian 13
        $test_name = 'the role reads each switch as true or false, also if it is given on the command line';
        $env_template = (string)file_get_contents(test_files::ANSIBLE_ENV_TEMPLATE);
        $role_text = $this->role_tasks_text() . $env_template;
        $t->assert($test_name, preg_match_all(self::SWITCH_NO_BOOL_PATTERN, $role_text), 0);
        // negative: a switch without the conversion is found
        $test_name = '... but not a switch without the conversion';
        $t->assert($test_name, preg_match_all(self::SWITCH_NO_BOOL_PATTERN, self::SAMPLE_SWITCH_NO_BOOL), 1);
        // e.g. a pod of install.sh without php-mbstring would else stop with a fatal error at the first mb_ function
        $test_name = 'install.sh installs the php packages of the role by one command';
        $defaults = (string)file_get_contents(test_files::ANSIBLE_DEFAULTS);
        preg_match_all(self::ROLE_PHP_PACKAGE_PATTERN, $defaults, $matches);
        $php_step = $this->install_function((string)file_get_contents(test_files::INSTALL_SCRIPT), self::INSTALL_PHP);
        preg_match_all(self::INSTALL_PACKAGES_PATTERN, $php_step, $installs);
        $t->assert($test_name, $installs[1], [implode(' ', $matches[1])]);
        $test_name = '... but not an install of each package by its own command';
        preg_match_all(self::INSTALL_PACKAGES_PATTERN, self::SAMPLE_INSTALL_PHP_TWICE, $installs);
        $t->assert($test_name, count($installs[1]), 2);
        // e.g. the php-mysql of a postgres install looks unneeded, but the check of the installed pod needs it
        $test_name = 'the role installs the php extension of mysqli also for postgres';
        $packages = yaml_parse_file(test_files::ANSIBLE_DEFAULTS)[self::ROLE_PACKAGES];
        $t->assert_contains($test_name, $packages, self::ROLE_PHP_MYSQL);
        // negative: the server of mariadb only for zukunft_db mariadb
        $test_name = '... but not the server of mariadb';
        $t->assert_contains_not($test_name, $packages, self::ROLE_MARIADB_SERVER);
        // e.g. the log of 2027-01-01 of a postgres install named five tasks of mariadb, which looked like its install
        $test_name = 'each task of the role only for mariadb says in its name that it is skipped for postgres';
        $role_tasks = $this->role_tasks();
        $unnamed = $this->mariadb_names_without_skip($role_tasks);
        $t->assert($test_name, $unnamed, []);
        $test_name = '... but a task of mariadb without it is found';
        $sample_tasks = yaml_parse(self::SAMPLE_MARIADB_TASK);
        $unnamed = $this->mariadb_names_without_skip($sample_tasks);
        $t->assert($test_name, $unnamed, self::SAMPLE_MARIADB_NAMES);
        $folder = $this->set_env_copy();
        $env_example = (string)file_get_contents(test_files::ENV_EXAMPLE);
        // e.g. a key added to the template of the role would else be empty on a pod installed by install.sh ansible
        $test_name = 'the ansible step writes each var of the role from the .env';
        $missing = $this->missing_role_vars($folder, $env_example);
        $t->assert($test_name, $missing, []);
        // negative: a key that the .env does not have is left out, so the role uses its default
        $test_name = '... but not a var whose key the .env does not have';
        $env_no_url = preg_replace(self::ENV_THIS_URL_LINE, '', $env_example);
        $missing = $this->missing_role_vars($folder, $env_no_url);
        $t->assert($test_name, $missing, self::ROLE_VARS_THIS_URL);
        $test_name = 'the inventory names localhost without a host';
        $args = ['writeAnsibleInventory', self::ANSIBLE_INVENTORY, self::PLAYBOOK_TEST, ''];
        $this->run_set_env_function($folder, $args);
        $inventory = (string)file_get_contents($folder . self::ANSIBLE_INVENTORY);
        $t->assert($test_name, $inventory, self::INVENTORY_LOCAL);
        $test_name = '... and the given host with the host parameter';
        $args = ['writeAnsibleInventory', self::ANSIBLE_INVENTORY, self::PLAYBOOK_TEST, self::SAMPLE_HOST];
        $this->run_set_env_function($folder, $args);
        $inventory = (string)file_get_contents($folder . self::ANSIBLE_INVENTORY);
        $t->assert($test_name, $inventory, self::INVENTORY_HOST);
        // e.g. the role would else write the links of the pod with the url of the placeholder
        $test_name = 'a .env without THIS_URL stops the ansible step';
        file_put_contents($folder . self::ENV_FILE, $env_no_url);
        [$exit_code] = $this->run_set_env_function($folder, ['checkAnsibleEnv', self::ENV_FILE]);
        $t->assert($test_name, $exit_code, self::EXIT_STOPPED);
        $test_name = '... but not a .env with THIS_URL';
        file_put_contents($folder . self::ENV_FILE, self::SAMPLE_ENV_URL);
        [$exit_code] = $this->run_set_env_function($folder, ['checkAnsibleEnv', self::ENV_FILE]);
        $t->assert($test_name, $exit_code, 0);
        $test_name = '... which install.sh checks before the playbook';
        $install_text = (string)file_get_contents(test_files::INSTALL_SCRIPT);
        $t->assert_text_contains($test_name, $install_text, self::ANSIBLE_ENV_CHECK);
        $test_name = '... which writes the time of each task';
        $ansible_text = $this->install_function($install_text, self::INSTALL_ANSIBLE);
        $t->assert_text_contains($test_name, $ansible_text, self::TASK_TIMES);

        // e.g. each install would else fail while galaxy.ansible.com is down
        $test_name = 'the role needs no other collections than the ones of Debian 13';
        $requirements = yaml_parse_file(test_files::ANSIBLE_REQUIREMENTS)['collections'];
        $versions = array_column($requirements, 'version', 'name');
        $too_old = array_filter(self::DEBIAN_COLLECTIONS,
            fn(string $version, string $name) => version_compare($version, ltrim($versions[$name], '>='), '<'),
            ARRAY_FILTER_USE_BOTH);
        $t->assert($test_name, $too_old, []);
        $t->assert($test_name, array_keys($versions), array_keys(self::DEBIAN_COLLECTIONS));
        $test_name = 'install.sh repeats a failed download of the collections';
        $this->run_install($folder, sprintf(self::COLLECTIONS_CALL, 2));
        $log = (string)file_get_contents($folder . self::INSTALL_LOG);
        $t->assert($test_name, substr_count($log, 'galaxy call'), 3);
        $t->assert_text_contains($test_name, $log, 'the playbook');
        // negative: the role would else run with untested versions
        $test_name = '... but stops before the playbook after the third try and names the reason';
        unlink($folder . self::INSTALL_LOG);
        [$exit_code, $output] = $this->run_install($folder, sprintf(self::COLLECTIONS_CALL, 3));
        $t->assert($test_name, $exit_code, self::EXIT_STOPPED);
        $t->assert_text_contains($test_name, $output, self::COLLECTIONS_STOPPED);
        $log = (string)file_get_contents($folder . self::INSTALL_LOG);
        $t->assert_text_not_contains($test_name, $log, 'the playbook');
        $this->remove_folder($folder);
    }

    /**
     * @param test_cleanup $t the test environment
     * @param string $ts the name of the test section
     * @return void
     */
    private function run_docker(test_cleanup $t, string $ts): void
    {
        $t->subheader($ts . 'docker');
        // e.g. a pod in docker would else have no data and the start pages of the developer pod
        $test_name = 'the docker install resets the database, loads the data and writes the pinned pages';
        $install_text = (string)file_get_contents(test_files::INSTALL_SCRIPT);
        $t->assert($test_name, $this->docker_steps($install_text), self::DOCKER_STEPS);
        // negative: an install that only resets the database is found
        $test_name = '... but not an install that only resets the database';
        $t->assert($test_name, $this->docker_steps(self::SAMPLE_DOCKER_RESET_ONLY), [self::RESET_STEP]);
        $test_name = 'the checks at the end of the install run also in docker';
        $t->assert($test_name, $this->docker_steps($install_text, self::INSTALL_CHECK), self::CHECK_STEPS);
        $test_name = '... and the check of the database';
        $steps = $this->docker_steps($install_text, self::INSTALL_CHECK_DB);
        $t->assert($test_name, $steps, [self::INSTALLATION_CHECK_STEP]);
        $test_name = '... after the reset and before the full load and the job scheduler';
        $docker_lines = $this->install_function($install_text, self::INSTALL_DOCKER);
        $docker_order = [self::RESET_STEP, self::INSTALL_CHECK_DB, self::FULL_LOAD_STEP, self::DOCKER_JOBS_UP];
        $t->assert_true($test_name, $this->is_in_order($docker_lines, $docker_order));
        // negative: the checks of a server without docker run in no container
        $test_name = '... but not those of a server without docker';
        $steps = $this->docker_steps(self::INSTALL_FUNCTION_COMMENTED, self::INSTALL_CHECK);
        $t->assert($test_name, $steps, []);
        // e.g. docker would else create a folder for the mount of the missing .env
        $test_name = 'the docker install checks and copies the .env before the start of the container';
        $t->assert($test_name, $this->docker_env_steps_missing_before_up($install_text), []);
        $test_name = '... but not an install without them';
        $missing = $this->docker_env_steps_missing_before_up(self::SAMPLE_DOCKER_RESET_ONLY);
        $t->assert($test_name, $missing, self::DOCKER_ENV_STEPS);
        $test_name = '... and not an install that copies it after the start';
        $missing = $this->docker_env_steps_missing_before_up(self::SAMPLE_DOCKER_ENV_AFTER_UP);
        $t->assert($test_name, $missing, self::DOCKER_ENV_STEPS);
        // e.g. the cache refresh sweep and the database cleanup would else never run, because docker has no systemd
        $test_name = 'the compose file has the service of the backend jobs';
        $compose = yaml_parse_file(test_files::DOCKER_COMPOSE);
        $t->assert($test_name, $this->job_services($compose), self::COMPOSE_JOB_SERVICES);
        $test_name = '... but not a compose file without it';
        $compose = yaml_parse(self::SAMPLE_COMPOSE_NO_JOBS);
        $t->assert($test_name, $this->job_services($compose), []);
    }

    /**
     * @param test_cleanup $t the test environment
     * @param string $ts the name of the test section
     * @return void
     */
    private function run_apache(test_cleanup $t, string $ts): void
    {
        $t->subheader($ts . 'apache');
        $install_text = (string)file_get_contents(test_files::INSTALL_SCRIPT);
        $step = $this->install_function($install_text, self::INSTALL_APACHE);
        $template = (string)file_get_contents(test_files::ANSIBLE_APACHE_TEMPLATE);
        // e.g. /cache/*.json and /server_admin/ would else be served, because apache ignores the .htaccess files
        $test_name = 'install.sh writes and enables the apache rules of the ansible template';
        $t->assert($test_name, $this->missing_texts($step, self::APACHE_STEP_PARTS), []);
        $test_name = '... but not an apache step that only installs apache';
        $step_sample = $this->install_function(self::SAMPLE_APACHE_STEP, self::INSTALL_APACHE);
        $t->assert($test_name, $this->missing_texts($step_sample, self::APACHE_STEP_PARTS), self::APACHE_STEP_PARTS);
        $test_name = 'the template lets apache read the .htaccess files and denies the dot files';
        $t->assert($test_name, $this->missing_texts($template, self::APACHE_RULES), []);
        $test_name = '... but not rules without AllowOverride All';
        $missing = $this->missing_texts(self::SAMPLE_APACHE_NO_OVERRIDE, self::APACHE_RULES);
        $t->assert($test_name, $missing, self::APACHE_RULES_NO_OVERRIDE);
        // e.g. a header or folder block added to docker/apache-config.conf would else be missing on install.sh and Ansible pods
        $docker_conf = (string)file_get_contents(test_files::DOCKER_APACHE_CONF);
        $test_name = 'the template sets the same security headers as docker/apache-config.conf';
        $t->assert($test_name, $this->missing_texts($template, self::APACHE_HEADERS), []);
        $t->assert($test_name, $this->missing_texts($docker_conf, self::APACHE_HEADERS), []);
        preg_match_all(self::APACHE_DENIED_DIR_PATTERN, $template, $template_dirs);
        preg_match_all(self::APACHE_DENIED_DIR_PATTERN, $docker_conf, $docker_dirs);
        sort($template_dirs[1]);
        sort($docker_dirs[1]);
        $test_name = 'the template denies the same folders as docker/apache-config.conf';
        $t->assert($test_name, $template_dirs[1], $docker_dirs[1]);
        // e.g. a new var of the template would else reach apache unreplaced
        $test_name = 'install.sh replaces each var of the template';
        $t->assert($test_name, $this->missing_texts($step, $this->template_vars($template)), []);
        $test_name = '... but not a var that install.sh does not know';
        $vars = $this->template_vars($template . self::SAMPLE_TEMPLATE_VAR);
        $t->assert($test_name, $this->missing_texts($step, $vars), [self::SAMPLE_TEMPLATE_VAR]);
    }

    /**
     * the web application firewall of the ansible role
     * @param test_cleanup $t the test environment
     * @param string $ts the name of the test section
     * @return void
     */
    private function run_waf(test_cleanup $t, string $ts): void
    {
        $t->subheader($ts . 'web application firewall');
        // e.g. a false positive would else refuse the change of a user without a look at the log before
        $test_name = 'the web application firewall only writes to the log by default';
        $defaults = yaml_parse_file(test_files::ANSIBLE_DEFAULTS);
        $t->assert($test_name, $defaults[self::WAF_VAR] ?? '', self::WAF_DEFAULT);
        $template = (string)file_get_contents(test_files::ANSIBLE_WAF_TEMPLATE);
        $test_name = '... and its rules allow the api and keep the request out of the log';
        $t->assert($test_name, $this->missing_texts($template, self::WAF_RULES), []);
        $test_name = '... and allow a formula and a description that look like sql';
        $exceptions = array_map(fn(string $field) => sprintf(self::WAF_FIELD_RULE, self::WAF_RULE_SQL, $field),
            self::WAF_SQL_FIELDS);
        $t->assert($test_name, $this->missing_texts($template, $exceptions), []);
        $test_name = '... and never write a password to the log';
        $exceptions = array_map(fn(string $field) => sprintf(self::WAF_FIELD_ALL, $field), self::WAF_PASSWORD_FIELDS);
        $t->assert($test_name, $this->missing_texts($template, $exceptions), []);
        $test_name = '... and never switch a rule off for all fields';
        $t->assert($test_name, preg_match(self::WAF_ALL_FIELDS_PATTERN, $template), 0);
        $test_name = '... which the check finds';
        $t->assert($test_name, preg_match(self::WAF_ALL_FIELDS_PATTERN, self::SAMPLE_WAF_ALL_FIELDS), 1);
    }

    /**
     * @param test_cleanup $t the test environment
     * @param string $ts the name of the test section
     * @return void
     */
    private function run_env_secrets(test_cleanup $t, string $ts): void
    {
        $t->subheader($ts . '.env secrets');
        $install_text = (string)file_get_contents(test_files::INSTALL_SCRIPT);
        // e.g. the passwords would else be readable for every user of the server
        $test_name = 'install.sh copies the .env readable only for root and the group of the web user';
        $t->assert($test_name, $this->env_copy_commands($install_text), [self::ENV_COPY_COMMAND]);
        $test_name = '... but not by cp, which keeps the mode of the source';
        $commands = $this->env_copy_commands(self::SAMPLE_ENV_CP . self::ENV_COPY_FILES);
        $t->assert($test_name, $commands, [self::SAMPLE_ENV_CP]);
        $test_name = '... and not for the group root, because the web user must read it';
        $commands = $this->env_copy_commands(self::SAMPLE_ENV_GROUP_ROOT . self::ENV_COPY_FILES);
        $t->assert($test_name, $commands, [self::SAMPLE_ENV_GROUP_ROOT]);
        $test_name = 'install.sh blanks every password that only the setup needs';
        $t->assert($test_name, $this->kept_setup_secrets($install_text), []);
        $test_name = '... but not a sed that misses a login';
        $kept = $this->kept_setup_secrets(self::SAMPLE_ENV_BLANK_LOGINS);
        $t->assert($test_name, $kept, self::SAMPLE_ENV_KEPT_LOGINS);
        // e.g. a later setup of the database by the db admin would else need the password in the .env again
        $test_name = 'install.sh keeps the password of the database admin';
        $t->assert($test_name, $this->blanked_db_admin_secrets($install_text), []);
        $test_name = '... but not a sed that blanks it';
        $blanked = $this->blanked_db_admin_secrets(self::SAMPLE_ENV_BLANK_DB_ADMIN);
        $t->assert($test_name, $blanked, self::SAMPLE_ENV_BLANKED_DB_ADMIN);
        // the parameters of every process are visible for every user of the server in ps
        $test_name = 'install.sh hands the database password over by stdin';
        $t->assert($test_name, $this->password_parameter_lines($install_text), []);
        $test_name = '... but not as a parameter of psql';
        $lines = $this->password_parameter_lines(self::SAMPLE_PASSWORD_PARAMETER);
        $t->assert($test_name, $lines, [self::SAMPLE_PASSWORD_PARAMETER]);
        // e.g. a later empty database of a wrong connection would else be filled by a setup
        $test_name = 'install.sh and the ansible role switch the database setup off after the setup';
        $setup_text = $install_text . $this->role_tasks_text();
        $t->assert($test_name, $this->missing_texts($setup_text, self::DB_SETUP_OFF_STEPS), []);
        $test_name = '... but not a step that only blanks the logins';
        $missing = $this->missing_texts(self::SAMPLE_ENV_BLANK_LOGINS, self::DB_SETUP_OFF_STEPS);
        $t->assert($test_name, $missing, self::DB_SETUP_OFF_STEPS);
    }

    /**
     * the install gives the password of the admin only to the process of the tests, never to a file or the log
     * @param test_cleanup $t the test environment
     * @param string $ts the name of the test section
     * @return void
     */
    private function run_tests_login(test_cleanup $t, string $ts): void
    {
        $t->subheader($ts . 'login of the web tests');
        $folder = $this->set_env_copy();
        mkdir($folder . self::WWW_FOLDER);
        $env_file = $folder . self::ENV_FILE;
        $env_text = ENV_ADMIN_PW . '=' . self::SAMPLE_ADMIN_PW . "\n";

        // e.g. the tests of the login would else be skipped, because the setup removes the password from the .env
        $test_name = 'install.sh gives the password of the admin to the tests, but not to the script after them';
        file_put_contents($env_file, $env_text);
        [, $output] = $this->run_install($folder, sprintf(self::TESTS_LOGIN_CALL, ENV_DEV));
        preg_match_all(self::TESTS_LOGIN_PATTERN, $output, $matches);
        $t->assert($test_name, $matches[0], self::TESTS_LOGIN_DEV);
        $test_name = '... and not to the .env';
        $t->assert_text_not_contains($test_name, (string)file_get_contents($env_file), self::SAMPLE_ADMIN_PW);
        $test_name = '... and on prod only to the tests of the initial install';
        file_put_contents($env_file, $env_text);
        [, $output] = $this->run_install($folder, sprintf(self::TESTS_LOGIN_CALL, ENV_PROD));
        preg_match_all(self::TESTS_LOGIN_PATTERN, $output, $matches);
        $t->assert($test_name, $matches[0], self::TESTS_LOGIN_PROD);
        $test_name = '... and never to the log, also if the tests stop with an error';
        file_put_contents($env_file, $env_text);
        [, $output] = $this->run_install($folder, self::TESTS_LOGIN_FAILED_CALL);
        $t->assert_text_contains($test_name, $output, 'finished with 2 error(s)');
        $t->assert_text_not_contains($test_name, $output, self::SAMPLE_ADMIN_PW);
        $test_name = '... and in docker only to the full load';
        $install_text = (string)file_get_contents(test_files::INSTALL_SCRIPT);
        $docker_text = $this->install_function($install_text, self::INSTALL_DOCKER);
        $t->assert_text_contains($test_name, $docker_text, self::DOCKER_LOGIN_STEP);
        $t->assert($test_name, substr_count($docker_text, ENV_ADMIN_PW), 1);

        // ansible would else write the password to the system log of the server
        $test_name = 'the role gives the password only to the tests and never shows it';
        $tasks = yaml_parse_file(test_files::ANSIBLE_MAIN_TASKS)[0][self::ANSIBLE_BLOCK];
        $login_tasks = array_filter($tasks, fn(array $task) => str_contains((string)json_encode($task), self::ROLE_ADMIN_PW));
        $steps = $this->tasks_steps($login_tasks, dirname(test_files::ANSIBLE_MAIN_TASKS));
        $t->assert($test_name, $steps, [self::TEST_STEP, self::FULL_LOAD_STEP]);
        $t->assert($test_name, array_column($login_tasks, self::ANSIBLE_NO_LOG), [true, true]);
        $test_name = '... nor as a parameter, which is visible in ps';
        $commands = array_column($login_tasks, self::ANSIBLE_COMMAND);
        $stdin = '{{ ' . self::ROLE_ADMIN_PW . ' }}';
        $t->assert($test_name, array_column($commands, self::ANSIBLE_STDIN), [$stdin, $stdin]);
        $t->assert_text_not_contains($test_name, implode(array_column($commands, self::ANSIBLE_CMD)), self::ROLE_ADMIN_PW);
        $test_name = 'the name of each test task has the log that its command writes';
        preg_match_all(self::ROLE_LOG_PATTERN, implode(array_column($login_tasks, 'name')), $named);
        preg_match_all(self::ROLE_LOG_PATTERN, implode(array_column($commands, self::ANSIBLE_CMD)), $written);
        $t->assert($test_name, $named[0], self::ROLE_LOGS);
        $t->assert($test_name, $written[0], self::ROLE_LOGS);
        $test_name = 'the role writes the complete output of a test to its log and keeps the exit code';
        $run = yaml_parse_file(test_files::ANSIBLE_MAIN_TASKS)[0]['vars'][self::ROLE_RUN_WITH_LOG];
        $code = $run . ' ' . self::ROLE_TEST_LOG . self::SAMPLE_TEST_RUN;
        [$exit_code, $output] = $this->run_bash($folder, ['-c', $code], self::SAMPLE_ADMIN_PW . "\n");
        $t->assert($test_name, $exit_code, self::SAMPLE_TEST_EXIT);
        $t->assert($test_name, $output, self::SAMPLE_TEST_OUTPUT);
        $t->assert($test_name, (string)file_get_contents($folder . self::ROLE_TEST_LOG), self::SAMPLE_TEST_OUTPUT);
        $test_name = '... that only root can read';
        $t->assert($test_name, fileperms($folder . self::ROLE_TEST_LOG) & 0777, 0600);
        // e.g. the check of the installed pod took 7.5 hours in the install of 2027-01-01 without a line on the pod
        $test_name = 'the check of the installed pod writes its output to the log that the name of its task has';
        $check_task = $this->step_task(test_files::ANSIBLE_MAIN_TASKS, self::INSTALLATION_CHECK_STEP);
        $check_logs = $this->task_logs($check_task);
        $t->assert($test_name, $check_logs, self::ROLE_INSTALLATION_LOGS);
        // negative: the check needs no login
        $test_name = '... but gets no password';
        $check_stdin = $check_task[self::ANSIBLE_COMMAND][self::ANSIBLE_STDIN] ?? '';
        $t->assert($test_name, $check_stdin, '');
        $test_name = 'the role keeps the exit code of a script without a password';
        $role_vars = yaml_parse_file(test_files::ANSIBLE_MAIN_TASKS)[0][self::ANSIBLE_BLOCK_VARS];
        $code = $role_vars[self::ROLE_OUTPUT_TO_LOG] . ' ' . self::ROLE_TEST_LOG . self::SAMPLE_TEST_RUN;
        [$exit_code, $output] = $this->run_bash($folder, ['-c', $code], self::SAMPLE_ADMIN_PW . "\n");
        $t->assert($test_name, $exit_code, self::SAMPLE_TEST_EXIT);
        $test_name = '... and writes its output to its log';
        $log_text = (string)file_get_contents($folder . self::ROLE_TEST_LOG);
        $t->assert($test_name, $log_text, self::SAMPLE_TEST_OUTPUT_NO_LOGIN);
        // negative: a password on stdin never reaches the script
        $test_name = '... but never gives a password to the script';
        $t->assert($test_name, $output, self::SAMPLE_TEST_OUTPUT_NO_LOGIN);
        // e.g. after the sleep of the pod in the install of 2027-01-02 php had removed the session of the tests
        $test_name = 'the role keeps the pod awake while a test script runs';
        $awake_tasks = array_filter($tasks,
            fn(array $task) => str_starts_with($this->task_command($task), self::ROLE_KEEP_AWAKE_CALL));
        $awake_steps = $this->tasks_steps($awake_tasks, dirname(test_files::ANSIBLE_MAIN_TASKS));
        $t->assert($test_name, $awake_steps, self::ROLE_AWAKE_STEPS);
        $test_name = '... with the password and the exit code of the script';
        mkdir($folder . self::INHIBIT_FOLDER);
        file_put_contents($folder . self::INHIBIT_STUB_FILE, self::INHIBIT_STUB);
        chmod($folder . self::INHIBIT_STUB_FILE, 0700);
        $awake_run = $role_vars[self::ROLE_KEEP_AWAKE] . ' ' . $run . ' ' . self::ROLE_TEST_LOG . self::SAMPLE_TEST_RUN;
        $code = sprintf(self::INHIBIT_CALL, 0) . $awake_run;
        [$exit_code, $output] = $this->run_bash($folder, ['-c', $code], self::SAMPLE_ADMIN_PW . "\n");
        $t->assert($test_name, $exit_code, self::SAMPLE_TEST_EXIT);
        $t->assert($test_name, $output, self::SAMPLE_AWAKE_OUTPUT);
        // negative: e.g. in a container without the login manager of systemd
        $test_name = '... but runs the script also if the pod cannot be kept awake, which it says';
        $code = sprintf(self::INHIBIT_CALL, 1) . $awake_run;
        [$exit_code, $output] = $this->run_bash($folder, ['-c', $code], self::SAMPLE_ADMIN_PW . "\n");
        $t->assert($test_name, $exit_code, self::SAMPLE_TEST_EXIT);
        $t->assert($test_name, $output, self::SAMPLE_AWAKE_MISSING_OUTPUT);
        $test_name = 'install.sh keeps the pod awake while a test runs and keeps its exit code';
        [, $output] = $this->run_install($folder, sprintf(self::INSTALL_AWAKE_CALL, 0));
        $t->assert($test_name, $output, self::INSTALL_AWAKE_OUTPUT);
        // negative: e.g. in a container without the login manager of systemd
        $test_name = '... but runs the test also if the pod cannot be kept awake, which it says';
        [, $output] = $this->run_install($folder, sprintf(self::INSTALL_AWAKE_CALL, 1));
        $t->assert($test_name, $output, self::INSTALL_AWAKE_MISSING_OUTPUT);

        $test_name = 'the program uses the password of its process if the .env has none';
        copy(ROOT_PATH . VERSION_FILE, $folder . self::WWW_FOLDER . DIRECTORY_SEPARATOR . VERSION_FILE);
        file_put_contents($env_file, ENV_ADMIN_PW . "=\n" . ENV_ALLOW_SETUP . "=\n");
        $t->assert($test_name, $this->env_read($folder, self::SAMPLE_ADMIN_PW), self::SAMPLE_ADMIN_PW . '|');
        // negative: the permission of the setup is only given by the .env
        $test_name = '... but not another value of its process, e.g. the switched off setup, and no password if both have none';
        $t->assert($test_name, $this->env_read($folder, ''), '|');
        $test_name = '... and the password of the .env wins';
        file_put_contents($env_file, $env_text . ENV_ALLOW_SETUP . "=\n");
        $t->assert($test_name, $this->env_read($folder, self::SAMPLE_KEPT_PW), self::SAMPLE_ADMIN_PW . '|');
        $this->remove_folder($folder);
    }

    /**
     * @param string $folder the temp folder of set_env_copy() with a .env and the web root
     * @param string $password the password of the admin that the process gets by its environment
     * @return string the password of the admin and the permission of the setup as the program reads them
     */
    private function env_read(string $folder, string $password): string
    {
        $www_root = $folder . self::WWW_FOLDER . DIRECTORY_SEPARATOR;
        $call = [$password, PHP_BINARY, '-r', self::ENV_READ_CODE, '--', $www_root, paths::SHARED_CONST . 'env.php'];
        return $this->run_bash($folder, ['-c', self::ENV_READ_CALL, 'bash', ...$call])[1];
    }

    /**
     * @param test_cleanup $t the test environment
     * @param string $ts the name of the test section
     * @return void
     */
    private function run_file_rights(test_cleanup $t, string $ts): void
    {
        $t->subheader($ts . 'file rights');
        $install_text = (string)file_get_contents(test_files::INSTALL_SCRIPT);
        // e.g. the file cache of the config and the known phrases would else fail without a message
        $test_name = 'install.sh hands the cache folder to the web user like the ansible role';
        $step = $this->install_function($install_text, self::INSTALL_PREPARE);
        $t->assert($test_name, $this->missing_texts($step, self::CACHE_FOLDER_STEP_PARTS), []);
        $test_name = '... but not a download step that only clones the program';
        $step_sample = $this->install_function(self::SAMPLE_DOWNLOAD_NO_CACHE, self::INSTALL_PREPARE);
        $missing = $this->missing_texts($step_sample, self::CACHE_FOLDER_STEP_PARTS);
        $t->assert($test_name, $missing, self::CACHE_FOLDER_STEP_PARTS);
        // e.g. the other users of the server could else read the cache files
        $test_name = '... and the ansible role with the same mode';
        $program_text = (string)file_get_contents(test_files::ANSIBLE_PROGRAM_TASKS);
        $t->assert($test_name, $this->role_file_mode($program_text, self::ROLE_CACHE_PATH), self::CACHE_MODE);
        $test_name = '... but not a task without a mode';
        $mode = $this->role_file_mode(self::SAMPLE_ROLE_CACHE_NO_MODE, self::ROLE_CACHE_PATH);
        $t->assert($test_name, $mode, '');
        // e.g. the php of the container, which runs as www-data, could else not write the cache and the error log
        $test_name = '... and the docker install the cache and the error log to the www-data of the container';
        $docker_step = $this->install_function($install_text, self::INSTALL_DOCKER);
        $t->assert($test_name, $this->missing_texts($docker_step, self::DOCKER_FILE_STEPS), []);
        $test_name = '... but not a docker install that only resets the database';
        $docker_sample = $this->install_function(self::SAMPLE_DOCKER_RESET_ONLY, self::INSTALL_DOCKER);
        $missing = $this->missing_texts($docker_sample, self::DOCKER_FILE_STEPS);
        $t->assert($test_name, $missing, self::DOCKER_FILE_STEPS);
        // e.g. every user of the server could else change a script that root runs
        $test_name = 'no doc or script suggests all rights for every user of the server';
        $t->assert($test_name, $this->all_rights_file_lines(), []);
        $test_name = '... but a line with chmod -R 777 is found';
        $t->assert($test_name, $this->all_rights_lines(self::SAMPLE_ALL_RIGHTS), [self::SAMPLE_ALL_RIGHTS]);
    }

    /**
     * @param test_cleanup $t the test environment
     * @param string $ts the name of the test section
     * @return void
     */
    private function run_log_files(test_cleanup $t, string $ts): void
    {
        $t->subheader($ts . 'log files');
        $install_text = (string)file_get_contents(test_files::INSTALL_SCRIPT);
        $step = $this->install_function($install_text, self::INSTALL_PREPARE);
        $step_sample = $this->install_function(self::SAMPLE_DOWNLOAD_NO_CACHE, self::INSTALL_PREPARE);
        $role_text = $this->role_tasks_text();
        $program_text = (string)file_get_contents(test_files::ANSIBLE_PROGRAM_TASKS);
        $archive = rtrim(paths::USER_LOG_ARCHIVE, DIRECTORY_SEPARATOR);
        // e.g. the fatal errors would else only go to the apache error log
        $test_name = 'install.sh lets the web user append to the error log like the ansible role';
        $t->assert($test_name, $this->missing_texts($step, self::ERROR_LOG_STEP_PARTS), []);
        $test_name = '... but not a download step that only clones the program';
        $missing = $this->missing_texts($step_sample, self::ERROR_LOG_STEP_PARTS);
        $t->assert($test_name, $missing, self::ERROR_LOG_STEP_PARTS);
        // the throttle file is in the cache folder of the web user, so a docroot file of the web user would be unused
        $test_name = 'the ansible role gives the web user no throttle file in the docroot';
        $missing = $this->missing_texts($role_text, [self::ROLE_THROTTLE_IN_DOCROOT]);
        $t->assert($test_name, $missing, [self::ROLE_THROTTLE_IN_DOCROOT]);
        $test_name = '... but a task with the old path is found';
        $missing = $this->missing_texts($role_text . self::ROLE_THROTTLE_IN_DOCROOT, [self::ROLE_THROTTLE_IN_DOCROOT]);
        $t->assert($test_name, $missing, []);
        // e.g. the job of the web user could else not archive the user sessions
        $test_name = 'install.sh hands the archive of the user sessions to the web user';
        $t->assert($test_name, $this->missing_texts($step, [self::ARCHIVE_STEP . $archive]), []);
        $test_name = '... but not a download step that only clones the program';
        $missing = $this->missing_texts($step_sample, [self::ARCHIVE_STEP . $archive]);
        $t->assert($test_name, $missing, [self::ARCHIVE_STEP . $archive]);
        $test_name = '... and the ansible role with the same mode';
        $t->assert($test_name, $this->role_file_mode($program_text, $archive), self::CACHE_MODE);
        $test_name = '... and its parent folder for root, which the file module would else give to the web user';
        $t->assert($test_name, $this->role_file_mode($program_text, dirname($archive)), self::ARCHIVE_PARENT_MODE);
        $test_name = '... but not a role without the task';
        $t->assert($test_name, $this->role_file_mode(self::SAMPLE_ROLE_CACHE_NO_MODE, $archive), '');
        $test_name = '... and the docker image to its www-data';
        $dockerfile = (string)file_get_contents(test_files::DOCKERFILE);
        $t->assert($test_name, $this->missing_texts($dockerfile, [self::DOCKER_ARCHIVE_STEP . $archive]), []);
        $test_name = '... but not an image without the folder';
        $missing = $this->missing_texts(self::SAMPLE_DOCKERFILE, [self::DOCKER_ARCHIVE_STEP . $archive]);
        $t->assert($test_name, $missing, [self::DOCKER_ARCHIVE_STEP . $archive]);
    }

    /**
     * @param test_cleanup $t the test environment
     * @param string $ts the name of the test section
     * @return void
     */
    private function run_web_user(test_cleanup $t, string $ts): void
    {
        $t->subheader($ts . 'php as the web user');
        $install_text = (string)file_get_contents(test_files::INSTALL_SCRIPT);
        $role_text = $this->role_tasks_text();
        // e.g. root would else write through a link that the web user has put into its cache
        $test_name = 'install.sh runs each php script of the program as the web user';
        $t->assert($test_name, $this->root_php_lines($install_text), []);
        $test_name = '... but not a php call of root';
        $t->assert($test_name, $this->root_php_lines(self::SAMPLE_ROOT_PHP), [self::SAMPLE_ROOT_PHP]);
        $test_name = '... and not a php call of the root of the container';
        $lines = $this->root_php_lines(self::SAMPLE_DOCKER_ROOT_PHP);
        $t->assert($test_name, $lines, [self::SAMPLE_DOCKER_ROOT_PHP]);
        $test_name = 'the ansible role runs each php script of the program as the web user';
        $t->assert($test_name, $this->root_php_lines($role_text), []);
        $test_name = '... but not a task that runs php as root';
        $t->assert($test_name, $this->root_php_lines(self::SAMPLE_ROLE_ROOT_PHP), [self::SAMPLE_ROLE_ROOT_PHP]);
        // composer stays root, because a vendor folder of the web user would let it change the code of the program
        $test_name = 'composer runs without the plugins and the scripts of the packages';
        $server_admin_text = (string)file_get_contents(test_files::SERVER_ADMIN_SCRIPT);
        $composer_text = $install_text . $role_text . $server_admin_text;
        $t->assert($test_name, $this->root_composer_lines($composer_text), []);
        $test_name = '... but not a composer install with them';
        $lines = $this->root_composer_lines(self::ROLE_COMMAND_COMPOSER);
        $t->assert($test_name, $lines, [self::ROLE_COMMAND_COMPOSER]);
        $test_name = 'the job runner can read the access log of the web server';
        $unit_text = (string)file_get_contents(test_files::JOB_SERVICE);
        $t->assert($test_name, $this->missing_texts($unit_text, [self::JOB_LOG_RIGHT]), []);
        $test_name = '... but install.sh and the role do not give the web user this right';
        $t->assert($test_name, preg_match(self::LOG_GROUP_PATTERN, $install_text . $role_text), 0);
        $test_name = '... which would be found';
        $t->assert($test_name, preg_match(self::LOG_GROUP_PATTERN, self::SAMPLE_WEB_USER_LOG_RIGHT), 1);
    }

    /**
     * the terminal shows only the steps and the errors and the log has the rest, but never a password
     * @param test_cleanup $t the test environment
     * @param string $ts the name of the test section
     * @return void
     */
    private function run_install_log(test_cleanup $t, string $ts): void
    {
        $t->subheader($ts . 'log of the install');
        $folder = $this->set_env_copy();
        $test_name = 'the terminal shows the steps, the questions, the errors and the settings';
        [, $output] = $this->run_install($folder, self::INSTALL_LOG_CALL);
        $t->assert($test_name, $this->missing_texts($output, self::INSTALL_LOG_SHOWN), []);
        $log = (string)file_get_contents($folder . self::INSTALL_LOG);
        $test_name = 'the log has the complete output';
        $t->assert($test_name, $this->missing_texts($log, self::INSTALL_LOG_WRITTEN), []);
        $test_name = '... which the terminal does not show';
        $t->assert_text_not_contains($test_name, $output, self::INSTALL_LOG_ONLY);
        // e.g. a backup of the logs would else have the logins of the admin
        $test_name = '... but never a password';
        $t->assert_text_not_contains($test_name, $log, self::SAMPLE_KEPT_PW);
        $test_name = '... and only root can read it, also after a second install with the same log';
        chmod($folder . self::INSTALL_LOG, 0644);
        $this->run_install($folder, self::INSTALL_LOG_CALL);
        clearstatcache();
        $t->assert($test_name, fileperms($folder . self::INSTALL_LOG) & 0777, 0600);
        $t->assert($test_name, substr_count((string)file_get_contents($folder . self::INSTALL_LOG), 'install.sh started'), 2);

        $test_name = 'the terminal shows the time and the last line of the log during a long step';
        [, $output] = $this->run_install($folder, self::PROGRESS_STEP_CALL);
        $t->assert_true($test_name, preg_match(self::PROGRESS_PATTERN, $output) == 1);
        // negative: the update would else overwrite the question
        $test_name = '... but not during a question';
        [, $output] = $this->run_install($folder, self::PROGRESS_QUESTION_CALL);
        $t->assert($test_name, preg_match(self::PROGRESS_PATTERN, $output), 0);
        // ansible writes the output of a script only at its end
        $test_name = '... but the last line of its own log during a test of the ansible role';
        [, $output] = $this->run_install($folder, self::PROGRESS_ROLE_CALL . self::PROGRESS_END);
        $t->assert_text_contains($test_name, $output, ' a test step');
        $test_name = '... also on another server';
        $host_call = self::PROGRESS_HOST . self::PROGRESS_ROLE_CALL . self::PROGRESS_END;
        [, $output] = $this->run_install($folder, $host_call);
        $t->assert_text_contains($test_name, $output, ' a step on ' . self::SAMPLE_HOST);
        // negative: the last line of a finished test is no progress of the next task
        $test_name = '... but not during the next task';
        $next_call = self::PROGRESS_ROLE_CALL . self::PROGRESS_NEXT_TASK . self::PROGRESS_END;
        [, $output] = $this->run_install($folder, $next_call);
        $t->assert_text_not_contains($test_name, $output, ' a test step');

        $test_name = 'the reason of an error is the last error since the last step, or else the last line';
        unlink($folder . self::INSTALL_LOG);
        [, $output] = $this->run_install($folder, self::REASON_CALL);
        preg_match_all(self::REASON_PATTERN, $output, $matches);
        $t->assert($test_name, $matches[0], self::REASONS);
        // e.g. the .env would else be removed during the install
        $test_name = 'only install.sh itself shows the result and removes the folder of the .env';
        [, $output] = $this->run_install($folder, self::RESULT_CHILD_CALL);
        $t->assert($test_name, $output, self::RESULT_CHILD);
        // e.g. test.php that ends before the first test would else be a successful run
        foreach (self::SUMMARY_ERRORS as $command => $errors) {
            $test_name = 'the install counts ' . $errors . ' error(s) of: ' . $command;
            [, $output] = $this->run_install($folder, sprintf(self::SUMMARY_CALL, $command));
            $t->assert_text_contains($test_name, $output, 'counted ' . $errors . "\n");
        }

        foreach (self::SQL_USER_COMMANDS as $user_found => $command) {
            $test_name = $command . ' accepts a password with a quote';
            [, $output] = $this->run_install($folder, 'USER_FOUND=' . $user_found . '; ' . self::SQL_USER_CALL);
            $t->assert_text_contains($test_name, $output, $command . self::SQL_USER_PASSWORD);
            $test_name = '... and an error does not write it to the log';
            $t->assert_text_contains($test_name, $output, self::PSQL_TERSE);
        }

        $test_name = 'a failed apt-get is one error that names the packages';
        [, $output] = $this->run_install($folder, self::APT_GET_FAILED_CALL);
        $t->assert($test_name, preg_match(self::APT_GET_FAILED_PATTERN, $output), 1);
        $test_name = 'the upgrade of debian asks on the terminal';
        $upgrade_call = self::APT_GET_STUB . self::UPGRADE_ONE . self::UPGRADE_CALL;
        [, $output] = $this->run_install($folder, $upgrade_call, 0, "yes\n");
        $t->assert_text_contains($test_name, $output, self::UPGRADE_QUESTION);
        $t->assert_text_contains($test_name, $output, self::APT_UPGRADE);
        $test_name = '... and calls apt in english and without the repeated list';
        $t->assert($test_name, $this->missing_texts($output, self::APT_GET_OPTIONS), []);
        $test_name = '... but upgrades nothing with the answer no';
        [, $output] = $this->run_install($folder, $upgrade_call, 0, "no\n");
        $t->assert_text_not_contains($test_name, $output, self::APT_UPGRADE);
        $test_name = '... and does not ask without an upgrade';
        [, $output] = $this->run_install($folder, 'UPGRADES=; ' . self::APT_GET_STUB . self::UPGRADE_CALL);
        $t->assert_text_not_contains($test_name, $output, self::UPGRADE_QUESTION);
        $t->assert_text_not_contains($test_name, $output, self::APT_UPGRADE);
        $test_name = '... and counts a failed check of the upgrades as an error';
        [, $output] = $this->run_install($folder, self::UPGRADE_FAILED_CALL);
        $t->assert_text_contains($test_name, $output, self::UPGRADE_FAILED);
        $t->assert_text_not_contains($test_name, $output, self::UPGRADE_QUESTION);
        $this->remove_folder($folder);
    }

    /**
     * the uninstall removes only what the install has added and the data only if the admin types the database name
     * @param test_cleanup $t the test environment
     * @param string $ts the name of the test section
     * @return void
     */
    private function run_uninstall(test_cleanup $t, string $ts): void
    {
        $t->subheader($ts . 'uninstall');
        $install_text = (string)file_get_contents(test_files::INSTALL_SCRIPT);
        $uninstall_text = (string)file_get_contents(test_files::UNINSTALL_SCRIPT);
        $test_name = 'install.sh lists each package that is new, but none that was there before';
        $folder = $this->uninstall_folder();
        unlink($folder . 'state/installed_packages');
        $code = '';
        foreach ([self::INSTALL_PACKAGES_READ, self::INSTALL_PACKAGES_REMEMBER] as $function) {
            $code .= $function . "() {\n" . $this->install_function($install_text, $function) . "}\n";
        }
        [, $output] = $this->run_bash($folder, ['-c', $code . self::INSTALL_REMEMBER_CALL]);
        $t->assert($test_name, $output, "php-cli\nphp-zip\n");
        $this->remove_folder($folder);
        $test_name = 'the uninstall reads the installed packages like install.sh';
        $read_function = $this->install_function($uninstall_text, self::INSTALL_PACKAGES_READ);
        $t->assert($test_name, $read_function, $this->install_function($install_text, self::INSTALL_PACKAGES_READ));
        // e.g. the database of a reinstall was not removed with "runuser: command not found" after su without "-"
        $test_name = 'the uninstall adds the sbin folders of root to the path of a user';
        $sbin_function = $this->install_function($uninstall_text, self::INSTALL_SBIN_PATH);
        $sbin_code = self::INSTALL_SBIN_PATH . "() {\n" . $sbin_function . "}\n" . self::SBIN_PATH_CALL;
        [, $output] = $this->run_bash(sys_get_temp_dir(), ['-c', sprintf($sbin_code, self::SAMPLE_USER_PATH)]);
        $t->assert($test_name, trim($output), self::SAMPLE_USER_SBIN_PATH);
        // negative: a path that has them is kept as it is
        $test_name = '... but not a second time to the path of root';
        [, $output] = $this->run_bash(sys_get_temp_dir(), ['-c', sprintf($sbin_code, self::SAMPLE_ROOT_PATH)]);
        $t->assert($test_name, trim($output), self::SAMPLE_ROOT_PATH);
        $test_name = '... by the same function as install.sh';
        $t->assert($test_name, $this->install_function($install_text, self::INSTALL_SBIN_PATH), $sbin_function);
        $test_name = '... which the main of both scripts calls';
        $mains = $this->install_function($install_text, self::INSTALL_MAIN)
            . $this->install_function($uninstall_text, self::INSTALL_MAIN);
        $sbin_calls = substr_count($mains, self::INSTALL_SBIN_PATH);
        $t->assert($test_name, $sbin_calls, self::SBIN_PATH_CALLS);
        $test_name = 'the install, the ansible role and the uninstall use the same files';
        $t->assert($test_name, $this->missing_texts($this->role_tasks_text(), self::UNINSTALL_FILES), []);
        foreach ([$install_text, $uninstall_text] as $script) {
            $script = str_replace(self::UNINSTALL_STATE_DIR, dirname(self::UNINSTALL_FILES[0]), $script);
            $t->assert($test_name, $this->missing_texts($script, self::UNINSTALL_FILES), []);
        }
        $test_name = '... but not a role without them';
        $missing = $this->missing_texts(self::SAMPLE_ROLE_ROOT_PHP, self::UNINSTALL_FILES);
        $t->assert($test_name, $missing, self::UNINSTALL_FILES);

        $test_name = 'the uninstall removes the program and the packages of the install';
        $folder = $this->uninstall_folder();
        [$exit_code, $output] = $this->uninstall($folder, [], self::UNINSTALL_YES);
        $t->assert($test_name, $exit_code, 0);
        $t->assert($test_name, $this->uninstall_left($folder), ['.env', 'etc/db_setup.env']);
        $test_name = '... but neither a package of before nor the server of the kept database';
        $t->assert($test_name, $this->uninstall_dpkg($folder), self::UNINSTALL_DPKG_DATA_KEPT);
        $test_name = '... and names the kept database';
        $t->assert_text_contains($test_name, $output, self::UNINSTALL_KEPT_DB);
        $t->assert_text_not_contains($test_name, $output, self::SQL_DROP_DATABASE);
        $test_name = '... which a second start removes with its passwords and its server';
        [$exit_code, $output] = $this->uninstall($folder, [self::UNINSTALL_WITH_DATA], self::UNINSTALL_DB_NAME);
        $t->assert($test_name, $exit_code, 0);
        $t->assert_text_contains($test_name, $output, self::SQL_DROP_DATABASE);
        $t->assert($test_name, $this->uninstall_left($folder), []);
        $t->assert($test_name, $this->uninstall_dpkg($folder), self::UNINSTALL_DPKG_BEFORE);
        // e.g. the data of the users of a reinstall that is needed again
        $test_name = '... after a dump of each database';
        $t->assert_true($test_name, $this->is_in_order($output, self::UNINSTALL_DUMP_ORDER));
        $test_name = '... which only root may read';
        $dump_modes = array_map(fn(string $dump) => fileperms($dump) & 0777, glob($folder . self::UNINSTALL_DUMPS));
        $t->assert($test_name, $dump_modes, self::UNINSTALL_DUMP_MODES);
        $test_name = '... and which is named as kept';
        $t->assert_text_contains($test_name, $output, sprintf(self::UNINSTALL_KEPT_DUMP, $folder));
        $test_name = '... and named in the plan and the question before';
        $missing_dump_texts = $this->missing_texts($output, self::UNINSTALL_DUMP_TEXTS);
        $t->assert($test_name, $missing_dump_texts, []);
        $test_name = '... and a third start finds nothing to remove';
        [$exit_code] = $this->uninstall($folder, [], self::UNINSTALL_YES);
        $t->assert($test_name, $exit_code, self::EXIT_STOPPED);
        $this->remove_folder($folder);

        // e.g. an apache that was there before the install, which needs its web root to start
        $test_name = 'the uninstall leaves an empty web root for an apache that is still running';
        $folder = $this->uninstall_folder();
        [$exit_code] = $this->uninstall($folder, [], self::UNINSTALL_YES, self::UNINSTALL_APACHE);
        $t->assert($test_name, $exit_code, 0);
        $t->assert($test_name, $this->uninstall_left($folder), ['.env', 'etc/db_setup.env', 'html']);
        $t->assert($test_name, glob($folder . 'html/*'), []);
        $this->remove_folder($folder);

        // negative: nothing is changed without the exact answer or if apt would remove a package of the admin
        $folder = $this->uninstall_folder();
        $all_files = $this->uninstall_left($folder);
        foreach ([[[], ''], [[], self::UNINSTALL_DB_NAME], [[self::UNINSTALL_WITH_DATA], self::UNINSTALL_YES],
                     [['--other'], self::UNINSTALL_YES]] as [$arguments, $answer]) {
            $test_name = 'the uninstall ' . implode(' ', $arguments) . ' changes nothing with the answer "'
                . trim($answer) . '"';
            [$exit_code, $output] = $this->uninstall($folder, $arguments, $answer);
            $t->assert($test_name, $exit_code, self::EXIT_STOPPED);
            $t->assert_text_not_contains($test_name, $output, self::SQL_DROP_DATABASE);
            $t->assert($test_name, $this->uninstall_left($folder), $all_files);
            $t->assert($test_name, $this->uninstall_dpkg($folder), self::UNINSTALL_DPKG);
        }
        $test_name = 'the uninstall stops if apt would remove a package that is not from the install';
        $foreign = 'FOREIGN=' . self::UNINSTALL_FOREIGN;
        [$exit_code, $output] = $this->uninstall($folder, [], self::UNINSTALL_YES, $foreign);
        $t->assert($test_name, $exit_code, self::EXIT_STOPPED);
        $t->assert($test_name, $this->uninstall_left($folder), $all_files);
        $test_name = '... and names it';
        $t->assert_text_contains($test_name, $output, "\n" . self::UNINSTALL_FOREIGN . "\n");
        // e.g. the only password of a database that is still there would else be lost
        $test_name = 'a database that cannot be removed keeps its passwords and its server';
        [$exit_code, $output] = $this->uninstall(
            $folder, [self::UNINSTALL_WITH_DATA], self::UNINSTALL_DB_NAME, 'SQL_EXIT=1');
        $t->assert($test_name, $exit_code, self::EXIT_STOPPED);
        $t->assert($test_name, $this->uninstall_left($folder), ['.env', 'etc/db_setup.env']);
        $t->assert($test_name, $this->uninstall_dpkg($folder), self::UNINSTALL_DPKG);
        // e.g. the log of a reinstall named two errors for the one database that was not removed
        $test_name = '... and counts only the database as an error';
        $t->assert_text_contains($test_name, $output, self::UNINSTALL_ONE_ERROR);
        $test_name = '... but still says that the packages are kept';
        $t->assert_text_contains($test_name, $output, self::UNINSTALL_PACKAGES_KEPT);
        // e.g. a full disk: the data of the users is never removed without its dump
        $test_name = 'a database that cannot be saved is not removed';
        [$exit_code, $output] = $this->uninstall(
            $folder, [self::UNINSTALL_WITH_DATA], self::UNINSTALL_DB_NAME, self::UNINSTALL_DUMP_FAILED);
        $t->assert_text_not_contains($test_name, $output, self::SQL_DROP_DATABASE);
        $test_name = '... which stops the uninstall with an error';
        $t->assert($test_name, $exit_code, self::EXIT_STOPPED);
        $test_name = '... and leaves no part of its dump';
        $t->assert($test_name, glob($folder . self::UNINSTALL_DUMPS), []);
        $this->remove_folder($folder);

        $test_name = 'a web root with other files than the program of the install is kept';
        $folder = $this->uninstall_folder();
        unlink($folder . 'html/.git');
        $this->uninstall($folder, [], self::UNINSTALL_YES);
        $t->assert($test_name, file_exists($folder . self::WWW_PAGE), true);
        $this->remove_folder($folder);

        // e.g. on the computer that has installed another server with ansible
        $test_name = 'without a pod the uninstall removes the log of the install';
        $folder = $this->uninstall_folder();
        unlink($folder . 'state/installed_pod');
        file_put_contents($folder . self::INSTALL_LOG, '');
        [$exit_code, $output] = $this->uninstall($folder, [], self::UNINSTALL_YES);
        $t->assert($test_name, $exit_code, 0);
        $t->assert($test_name, file_exists($folder . self::INSTALL_LOG), false);
        $test_name = '... and names it before';
        $t->assert_text_contains($test_name, $output, '- ' . $folder . self::INSTALL_LOG);
        $test_name = '... but no other log e.g. of an older pod';
        $t->assert($test_name, file_exists($folder . 'log/error.log'), true);
        $this->remove_folder($folder);

        $test_name = 'the uninstall of docker removes the containers, but not the volume of the database';
        $folder = $this->uninstall_folder('docker', self::WWW_ENV);
        [$exit_code, $output] = $this->uninstall($folder, [], self::UNINSTALL_YES);
        $t->assert($test_name, $exit_code, 0);
        $t->assert_text_contains($test_name, $output, self::DOCKER_DOWN);
        $t->assert_text_not_contains($test_name, $output, self::DOCKER_VOLUME_RM);
        $test_name = '... and keeps the .env above the removed web root';
        $t->assert($test_name, $this->uninstall_left($folder), ['.env', 'etc/db_setup.env']);
        $test_name = '... and a second start removes the volume';
        [$exit_code, $output] = $this->uninstall($folder, [self::UNINSTALL_WITH_DATA], self::UNINSTALL_DB_NAME);
        $t->assert($test_name, $exit_code, 0);
        $t->assert_text_contains($test_name, $output, self::DOCKER_VOLUME_RM);
        $t->assert($test_name, $this->uninstall_left($folder), []);
        // negative: the volume is removed after its container has stopped, so it gets no dump, which is never named
        $test_name = '... without naming a dump that it does not make';
        $missing_dump_texts = $this->missing_texts($output, self::UNINSTALL_DUMP_TEXTS);
        $t->assert($test_name, $missing_dump_texts, self::UNINSTALL_DUMP_TEXTS);
        $this->remove_folder($folder);
    }

    /**
     * @param string $type the type of the install e.g. docker
     * @param string $env_file the .env of the pod in the folder
     * @return string the path of a new temp folder with the files of an installed pod and the lists of its install
     */
    private function uninstall_folder(string $type = 'direct', string $env_file = self::ENV_FILE): string
    {
        $folder = sys_get_temp_dir() . DIRECTORY_SEPARATOR . uniqid('zukunft_uninstall_') . DIRECTORY_SEPARATOR;
        foreach (['html', 'html.git', 'log', 'etc', 'state'] as $sub_folder) {
            mkdir($folder . $sub_folder, 0700, true);
        }
        $files = [
            'html/.git' => 'gitdir: ' . $folder . "html.git\n",
            self::WWW_PAGE => self::SAMPLE_OTHER_PAGE,
            'html.git/HEAD' => '',
            'log/error.log' => '',
            'zukunft.conf' => '',
            'etc/db_setup.env' => '',
            $env_file => self::SAMPLE_DEPLOYED_ENV,
            'dpkg' => implode("\n", self::UNINSTALL_DPKG) . "\n",
            'state/installed_packages' => implode("\n", self::UNINSTALL_LIST) . "\n",
            // the last line of a key is used
            'state/installed_pod' => "WWW_ROOT=/other\nINSTALL_TYPE=" . $type . "\nWWW_ROOT=" . $folder . "html\n"
                . 'ZUKUNFT_GIT_DIR=' . $folder . "html.git\nENV_FILE=" . $folder . $env_file . "\n"
                . "DB=postgres\nDATABASE=zukunft\nDB_USER=zukunft\n",
        ];
        foreach ($files as $file => $text) {
            file_put_contents($folder . $file, $text);
        }
        return $folder;
    }

    /**
     * @param string $folder the temp folder of uninstall_folder()
     * @return array the files of the pod that are still there, without the lists of the install and of dpkg
     */
    private function uninstall_left(string $folder): array
    {
        clearstatcache();
        $files = ['.env', 'etc/db_setup.env', 'html', 'html.git', 'log', 'zukunft.conf'];
        return array_values(array_filter($files, fn(string $file) => file_exists($folder . $file)));
    }

    /**
     * @param string $folder the temp folder of uninstall_folder()
     * @return array the names of the packages that are still installed
     */
    private function uninstall_dpkg(string $folder): array
    {
        return explode("\n", trim((string)file_get_contents($folder . 'dpkg')));
    }

    /**
     * run uninstall.sh, but with commands that change nothing outside the folder
     * @param string $folder the temp folder of uninstall_folder()
     * @param array $arguments the parameters of uninstall.sh
     * @param string $answer the answer to the confirmation with a line break
     * @param string $setting the bash code that changes the answer of a command e.g. 'SQL_EXIT=1'
     * @return array the exit code and the output
     */
    private function uninstall(string $folder, array $arguments, string $answer, string $setting = ''): array
    {
        // not by the pipe of run_bash, because the script may stop before it reads the answer
        $code = 'FOREIGN=; SQL_EXIT=0; DUMP_EXIT=0; APACHE=; ANSWER=' . escapeshellarg(trim($answer)) . '; '
            . $setting . "\n"
            . self::UNINSTALL_STUBS;
        return $this->run_bash($folder, ['-c', $code, 'bash', test_files::UNINSTALL_SCRIPT, ...$arguments]);
    }

    /**
     * @param string $script the text of install.sh
     * @param string $function the name of a function of install.sh e.g. self::INSTALL_APACHE
     * @return string the lines of the function, '' if install.sh has no such function
     */
    private function install_function(string $script, string $function): string
    {
        preg_match_all(self::INSTALL_FUNCTION_PATTERN, $script, $functions, PREG_SET_ORDER);
        $bodies = array_column($functions, 2, 1);
        return $bodies[$function] ?? '';
    }

    /**
     * @param string $text e.g. the lines of a step of install.sh or the apache template
     * @param array $parts the texts that the text must contain
     * @return array the parts that the text does not contain, in the order of the parts
     */
    private function missing_texts(string $text, array $parts): array
    {
        return array_values(array_filter($parts, fn(string $part) => !str_contains($text, $part)));
    }

    /**
     * @param string $text the text of a script or a task file
     * @param array $parts the texts that should follow each other
     * @return bool true if the text has each part and the first place of each part is after the one of the part before
     */
    private function is_in_order(string $text, array $parts): bool
    {
        $places = array_map(fn(string $part) => strpos($text, $part), $parts);
        $sorted = $places;
        sort($sorted);
        return !in_array(false, $places, true) and $places === $sorted;
    }

    /**
     * @return string the text of all task files of the ansible role
     */
    private function role_tasks_text(): string
    {
        $files = glob(test_paths::ANSIBLE_TASKS . '*.yml');
        $texts = array_map(fn(string $file) => (string)file_get_contents($file), is_array($files) ? $files : []);
        return implode("\n", $texts);
    }

    /**
     * @param string $yaml the text of a task file of the role
     * @param string $path the path of a file or folder e.g. self::ROLE_CACHE_PATH
     * @return string the mode that the file task of the path sets, '' if it sets none or if no task has the path
     */
    private function role_file_mode(string $yaml, string $path): string
    {
        $tasks = yaml_parse($yaml);
        $result = '';
        foreach (is_array($tasks) ? $tasks : [] as $task) {
            $file = $task[self::ANSIBLE_FILE] ?? [];
            if (($file['path'] ?? '') == $path) {
                $result = (string)($file['mode'] ?? '');
            }
        }
        return $result;
    }

    /**
     * @param string $text the text of an install script or of the tasks of the role
     * @return array the lines that run a php script of the program as root, in the order of ROOT_PHP_PATTERNS
     */
    private function root_php_lines(string $text): array
    {
        $result = [];
        foreach (self::ROOT_PHP_PATTERNS as $pattern) {
            preg_match_all($pattern, $text, $matches);
            $result = array_merge($result, array_map('trim', $matches[0]));
        }
        return $result;
    }

    /**
     * @param string $text the text of an install script or of the tasks of the role
     * @return array the lines with a composer install that runs the plugins and the scripts of the packages
     */
    private function root_composer_lines(string $text): array
    {
        preg_match_all(self::COMPOSER_ROOT_PATTERN, $text, $matches);
        return array_map('trim', $matches[0]);
    }

    /**
     * @param string $template the text of a template of the ansible role
     * @return array each var of the template once e.g. ["{{ zukunft_www_root }}"]
     */
    private function template_vars(string $template): array
    {
        preg_match_all(self::TEMPLATE_VAR_PATTERN, $template, $matches);
        return array_values(array_unique($matches[0]));
    }

    /**
     * @param string $script the text of install.sh
     * @return array the command of each copy of the .env to above the web root e.g. ["cp"]
     */
    private function env_copy_commands(string $script): array
    {
        preg_match_all(self::ENV_COPY_PATTERN, $script, $matches);
        return $matches[1];
    }

    /**
     * @param string $script the text of install.sh
     * @return array the passwords of ENV_SETUP_SECRETS that no sed of install.sh blanks in the deployed .env
     */
    private function kept_setup_secrets(string $script): array
    {
        preg_match_all(self::ENV_BLANK_PATTERN, $script, $matches);
        $blanked = explode('|', implode('|', $matches[1]));
        return array_values(array_diff(self::ENV_SETUP_SECRETS, $blanked));
    }

    /**
     * @param string $script the text of install.sh
     * @return array the passwords of ENV_DB_ADMIN_SECRETS that a sed of install.sh blanks in the deployed .env
     */
    private function blanked_db_admin_secrets(string $script): array
    {
        preg_match_all(self::ENV_BLANK_PATTERN, $script, $matches);
        $blanked = explode('|', implode('|', $matches[1]));
        return array_values(array_intersect(self::ENV_DB_ADMIN_SECRETS, $blanked));
    }

    /**
     * @param string $script the text of install.sh
     * @return array the lines, without comments, that hand a database password over in another way than by stdin
     */
    private function password_parameter_lines(string $script): array
    {
        $result = [];
        foreach (explode("\n", $script) as $line) {
            $code = trim($line);
            $is_comment = str_starts_with($code, '#');
            $has_password = (preg_match(self::DB_PASSWORD_PATTERN, $code) === 1);
            if ($has_password and !$is_comment and !str_contains($code, self::STDIN_HERE_STRING)) {
                $result[] = $code;
            }
        }
        return $result;
    }

    /**
     * @return array each line of README.md and of the files of RIGHTS_CHECK_FOLDERS that gives all rights to every
     *               user e.g. "script/x.sh: chmod 777 x.sh"
     */
    private function all_rights_file_lines(): array
    {
        $files = [self::README_FILE];
        foreach (self::RIGHTS_CHECK_FOLDERS as $folder) {
            $entries = new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator($folder, FilesystemIterator::SKIP_DOTS));
            foreach ($entries as $entry) {
                if (!str_starts_with($entry->getPathname(), self::RIGHTS_CHECK_SKIP)) {
                    $files[] = $entry->getPathname();
                }
            }
        }
        $result = [];
        foreach ($files as $file) {
            foreach ($this->all_rights_lines((string)file_get_contents($file)) as $line) {
                $result[] = $file . ': ' . $line;
            }
        }
        return $result;
    }

    /**
     * @param string $text e.g. the text of a doc or a script
     * @return array the lines of the text that give all rights to every user e.g. "chmod -R 777 cache"
     */
    private function all_rights_lines(string $text): array
    {
        return array_values(preg_grep(self::ALL_RIGHTS_PATTERN, explode("\n", $text)));
    }

    /**
     * @return string the path of the new temp folder with the copy of set_env.sh and the folder of the ansible install
     */
    private function set_env_copy(): string
    {
        $folder = sys_get_temp_dir() . DIRECTORY_SEPARATOR . uniqid(self::SET_ENV_FOLDER_PREFIX) . DIRECTORY_SEPARATOR;
        mkdir($folder . dirname(self::SET_ENV), 0700, true);
        mkdir($folder . self::ANSIBLE_FOLDER, 0700, true);
        copy(test_files::SET_ENV_SCRIPT, $folder . self::SET_ENV);
        return $folder;
    }

    /**
     * @param string $folder the temp folder of set_env_copy(), which is removed with its files
     * @return void
     */
    private function remove_folder(string $folder): void
    {
        // the files and sub folders before the folder that contains them
        $entries = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($folder, FilesystemIterator::SKIP_DOTS),
            RecursiveIteratorIterator::CHILD_FIRST);
        foreach ($entries as $entry) {
            if ($entry->isDir()) {
                rmdir($entry->getPathname());
            } else {
                unlink($entry->getPathname());
            }
        }
        rmdir($folder);
    }

    /**
     * @param string $folder the folder in which bash runs
     * @param array $arguments the script and its parameters or the options of bash e.g. ['-c', 'echo']
     * @param string $input the answers to the questions of the script, each with a line break
     * @return array the exit code of bash and its output
     */
    private function run_bash(string $folder, array $arguments, string $input = ''): array
    {
        $spec = [0 => ['pipe', 'r'], 1 => ['pipe', 'w'], 2 => ['redirect', 1]];
        $process = proc_open(['bash', ...$arguments], $spec, $pipes, $folder);
        fwrite($pipes[0], $input);
        fclose($pipes[0]);
        $output = (string)stream_get_contents($pipes[1]);
        fclose($pipes[1]);
        $exit_code = proc_close($process);
        return [$exit_code, $output];
    }

    /**
     * @param string $folder the temp folder of set_env_copy()
     * @param array $arguments the name of the function of set_env.sh and its parameters
     * @return array the exit code of the function and its output
     */
    private function run_set_env_function(string $folder, array $arguments): array
    {
        // sourced, so that only the function runs; "$@" are the arguments after the name of the script
        $code = 'source ' . self::SET_ENV . ' && "$@"';
        return $this->run_bash($folder, ['-c', $code, 'bash', ...$arguments]);
    }

    /**
     * run the function of install.sh that creates the database, but with commands that change nothing
     * @param string $script the text of install.sh
     * @param string $env the environment of the .env e.g. ENV_PROD
     * @param string $db_count the answer to the question for the number of databases with the name of the .env
     * @return array the exit code, the output with the parameters of each sudo call and the text and the mode of the
     *               file with the login of the owner of the tables, both empty without the file
     */
    private function run_install_postgres(string $script, string $env, string $db_count): array
    {
        $code = self::INSTALL_POSTGRES_STUBS . 'ENV="$1"; DB_COUNT="$2"; PGSQL_DATABASE=zukunft' . "\n"
            . 'PGSQL_USERNAME=zukunft; PGSQL_PASSWORD=' . self::SAMPLE_APP_PASSWORD . '; DB_SETUP_ENV="$3"' . "\n";
        foreach (self::INSTALL_POSTGRES_FUNCTIONS as $function) {
            $code .= $function . "() {\n" . $this->install_function($script, $function) . "}\n";
        }
        $code .= self::INSTALL_POSTGRES;
        // never the file of a real pod
        $folder = sys_get_temp_dir() . DIRECTORY_SEPARATOR . uniqid('zukunft_db_setup_') . DIRECTORY_SEPARATOR;
        mkdir($folder);
        $setup_env = $folder . 'db_setup.env';
        $result = $this->run_bash($folder, ['-c', $code, 'bash', $env, $db_count, $setup_env]);
        $result[] = file_exists($setup_env) ? (string)file_get_contents($setup_env) : '';
        $result[] = file_exists($setup_env) ? substr(sprintf('%o', fileperms($setup_env)), -4) : '';
        $this->remove_folder($folder);
        return $result;
    }

    /**
     * run the tests and the full load of install.sh, but with a php command that only names its script
     * @param string $env the environment of the .env e.g. ENV_PROD
     * @return array the names of the started php scripts and the id of the install that each of them gets
     */
    private function run_install_tests(string $env): array
    {
        $folder = $this->set_env_copy();
        [, $output] = $this->run_install($folder, sprintf(self::INSTALL_TESTS_CALL, $env));
        $this->remove_folder($folder);
        preg_match_all(self::INSTALL_TESTS_PATTERN, $output, $matches);
        return [$matches[1], $matches[2]];
    }

    /**
     * run functions of install.sh, but with commands that change nothing outside the folder
     * @param string $folder the temp folder of set_env_copy(), in which bash runs
     * @param string $call the bash code that calls the functions e.g. "checkWwwRoot"
     * @param int $sample_exit the exit code of git and of the php script, 0 for no error
     * @param string $answers the first answers, each with a line break; all other answers are empty
     * @return array the exit code and the output
     */
    private function run_install(string $folder, string $call, int $sample_exit = 0, string $answers = ''): array
    {
        $script = (string)file_get_contents(test_files::INSTALL_SCRIPT);
        $code = 'SAMPLE_EXIT=' . $sample_exit . "\n" . self::INSTALL_STOP_STUBS;
        foreach (self::INSTALL_STOP_FUNCTIONS as $function) {
            $code .= $function . "() {\n" . $this->install_function($script, $function) . "}\n";
        }
        return $this->run_bash($folder, ['-c', $code . $call], $answers);
    }

    /**
     * run copy_prod_db.sh in a temp folder, but with commands that change nothing
     * @param array $env the values that differ from the .env of a test pod
     * @param string $check the output of the check of the pages of the copy
     * @return array the exit code and the output with the parameters of the calls
     */
    private function copy_prod_db(array $env, string $check): array
    {
        $folder = $this->set_env_copy();
        copy(test_files::COPY_PROD_DB_SCRIPT, $folder . self::COPY_PROD_DB);
        file_put_contents($folder . self::COPY_PROD_DB_ADMIN, self::SAMPLE_POD_SCRIPT);
        chmod($folder . self::COPY_PROD_DB_ADMIN, 0700);
        $env_text = '';
        foreach (array_merge(self::SAMPLE_COPY_ENV, $env) as $key => $value) {
            $env_text .= $key . '=' . $value . "\n";
        }
        file_put_contents($folder . self::ENV_FILE, $env_text);
        // sourced, so that the commands can be replaced before the start
        $code = 'source ' . self::COPY_PROD_DB . "\n" . self::COPY_PROD_DB_STUBS . 'CHECK="$1"; copyProdDb';
        $result = $this->run_bash($folder, ['-c', $code, 'bash', $check]);
        $this->remove_folder($folder);
        return $result;
    }

    /**
     * @param string $env the environment of the .env e.g. ENV_PROD
     * @return string the vars file that install.sh ansible writes for the environment
     */
    private function ansible_vars(string $env): string
    {
        $folder = $this->set_env_copy();
        file_put_contents($folder . self::ENV_FILE, ENVIRONMENT . '=' . $env . "\n");
        $this->run_set_env_function($folder, ['writeAnsibleVars', self::ENV_FILE, self::ANSIBLE_VARS]);
        $result = (string)file_get_contents($folder . self::ANSIBLE_VARS);
        $this->remove_folder($folder);
        return $result;
    }

    /**
     * @param string $text the text of a .env or of its template
     * @return array the keys that the program does not expect (src/main/php/shared/const/env.php)
     */
    private function env_keys_unknown(string $text): array
    {
        preg_match_all(self::ENV_KEY_PATTERN, $text, $matches);
        return array_values(array_diff($matches[1], ENV_VARS));
    }

    /**
     * @param string $text the text of a .env
     * @return array the value of each key up to a # as the program reads it (src/main/php/shared/const/env.php)
     */
    private function env_values(string $text): array
    {
        $result = [];
        foreach (explode("\n", $text) as $line) {
            $parts = explode('=', explode('#', $line, 2)[0], 2);
            if (count($parts) == 2) {
                $result[$parts[0]] = $parts[1];
            }
        }
        return $result;
    }

    /**
     * @param string $path the path of the vault of the ansible install
     * @return array the value of each var of the vault
     */
    private function vault_values(string $path): array
    {
        $tags = [self::YAML_UNSAFE => fn(string $value) => $value];
        $result = yaml_parse((string)file_get_contents($path), 0, $docs, $tags);
        return is_array($result) ? $result : [];
    }

    /**
     * @param array $env the values of a .env by their key
     * @param array $vault the values of a vault by their var
     * @return array the keys of the .env of the secrets that the role needs, whose value differs from the vault
     */
    private function vault_diff(array $env, array $vault): array
    {
        $result = [];
        foreach (self::VAULT_ENV_KEYS as $var => $key) {
            $env_value = $env[$key] ?? '';
            $vault_value = $vault[$var] ?? '';
            if ($env_value !== $vault_value) {
                $result[] = $key;
            }
        }
        return $result;
    }

    /**
     * @param string $folder the temp folder of set_env_copy()
     * @param string $env the text of the .env from which set_env.sh writes the vars of the role
     * @return array the vars of the template of the .env of the role that the written vars do not have
     */
    private function missing_role_vars(string $folder, string $env): array
    {
        file_put_contents($folder . self::ENV_FILE, $env);
        $this->run_set_env_function($folder, ['writeAnsibleVars', self::ENV_FILE, self::ANSIBLE_VARS]);
        $vars = yaml_parse_file($folder . self::ANSIBLE_VARS);
        preg_match_all(self::ROLE_VAR_PATTERN, (string)file_get_contents(test_files::ANSIBLE_ENV_TEMPLATE), $matches);
        $role_vars = array_unique($matches[0]);
        return array_values(array_diff($role_vars, array_keys(is_array($vars) ? $vars : [])));
    }

    /**
     * @param string $script the text of install.sh
     * @param string $function the function of install.sh, by default the one that installs the pod in docker
     * @return array the scripts of the program that the function runs in the container, each with its
     *               sub-command, in the order of the lines e.g. ["test/reset_db.php"]
     */
    private function docker_steps(string $script, string $function = self::INSTALL_DOCKER): array
    {
        $body = $this->install_function($script, $function);
        preg_match_all(self::DOCKER_SCRIPT_PATTERN, $body, $matches, PREG_SET_ORDER);
        return array_map(fn(array $match) => $match[1] . ($match[2] ?? ''), $matches);
    }

    /**
     * @param string $script the text of install.sh
     * @return array the steps of DOCKER_ENV_STEPS that the docker install does not do before the first start
     */
    private function docker_env_steps_missing_before_up(string $script): array
    {
        $body = $this->install_function($script, self::INSTALL_DOCKER);
        $up_pos = strpos($body, self::DOCKER_UP);
        $before_up = ($up_pos === false) ? $body : substr($body, 0, $up_pos);
        return $this->missing_texts($before_up, self::DOCKER_ENV_STEPS);
    }

    /**
     * @param array $compose the parsed compose file
     * @return array the names of the services that run the backend jobs
     */
    private function job_services(array $compose): array
    {
        $result = [];
        foreach ($compose[self::COMPOSE_SERVICES] ?? [] as $name => $service) {
            $command = $service[self::COMPOSE_COMMAND] ?? '';
            $command_text = is_array($command) ? implode(' ', $command) : (string)$command;
            if (str_contains($command_text, self::JOB_RUNNER)) {
                $result[] = $name;
            }
        }
        return $result;
    }

    /**
     * @param array $header the field names of the rows e.g. the id, the name and the code id of a view
     * @param array $rows the fields of each row in the order of the header
     * @return array the csv lines starting with the header line, as a list.csv or the read of the database gives them
     */
    private function csv_sample(array $header, array $rows): array
    {
        $lib = new library();
        $result = [$lib->csv_line($header) . "\n"];
        foreach ($rows as $row) {
            $result[] = $lib->csv_line($row) . "\n";
        }
        return $result;
    }

    /**
     * @param string $script the text of an install script e.g. of install.sh
     * @return bool true if the script creates the database user once without asking first whether it exists, which
     *              fails on a second install
     */
    private function creates_user_unchecked(string $script): bool
    {
        $result = false;
        $parts = explode(self::INSTALL_USER_CREATE, $script);
        // each creation asks on its own: the text back to the creation before it has the question
        $before_lst = array_slice($parts, 0, -1);
        foreach ($before_lst as $before) {
            if (!str_contains($before, self::INSTALL_USER_CHECK)) {
                $result = true;
            }
        }
        return $result;
    }

    /**
     * @param string $script the text of an install script e.g. of install.sh
     * @return bool true if the script sets the password of the database user after asking whether it exists, so that
     *              a user of an earlier install gets the password of the .env
     */
    private function updates_user_password(string $script): bool
    {
        $check_pos = strpos($script, self::INSTALL_USER_CHECK);
        // the last, because any of them after the question sets the password
        $password_pos = strrpos($script, self::INSTALL_USER_PASSWORD);
        $result = ($check_pos !== false and $password_pos > $check_pos);
        return $result;
    }

    /**
     * @return string the end of the summary of a php script of the install e.g. of test.php with its two error lines
     */
    private function summary_sample(): string
    {
        $lines = [
            self::SAMPLE_TEST_ERRORS . test_base::SUMMARY_TEST_ERRORS,
            self::SAMPLE_INTERNAL_ERRORS . test_base::SUMMARY_INTERNAL_ERRORS,
        ];
        $result = implode("\n", $lines) . "\n";
        return $result;
    }

    /**
     * @param string $output the output of a php script of the install e.g. of test.php
     * @return int the errors that the summary in the output names, counted like the ansible role counts them
     */
    private function reported_errors(string $output): int
    {
        preg_match_all('/' . self::ROLE_ERRORS_PATTERN . '/m', $output, $matches);
        $result = array_sum(array_map('intval', $matches[1]));
        return $result;
    }

    /**
     * @param string $task_file the path of a task file of the role e.g. test_files::ANSIBLE_MAIN_TASKS
     * @return array the scripts of the program that the tasks of the file and of the task files that it imports run,
     *               in the order of the tasks e.g. ["test/reset_db.php", "test/test.php"]
     */
    private function role_steps(string $task_file): array
    {
        $tasks = yaml_parse_file($task_file);
        $result = $this->tasks_steps(is_array($tasks) ? $tasks : [], dirname($task_file));
        return $result;
    }

    /**
     * @param array $tasks the tasks of a task file of the role or of a block
     * @param string $task_dir the folder of the task file, which has the files that the tasks import
     * @return array the scripts of the program that the tasks run, in the order of the tasks
     */
    private function tasks_steps(array $tasks, string $task_dir): array
    {
        $result = [];
        foreach ($tasks as $task) {
            $import = (string)($task[self::ANSIBLE_IMPORT] ?? '');
            $block = $task[self::ANSIBLE_BLOCK] ?? [];
            if ($import != '') {
                $import_file = $task_dir . DIRECTORY_SEPARATOR . $import;
                $result = array_merge($result, $this->role_steps($import_file));
            } elseif ($block != []) {
                // only the tasks of the block, because its rescue only names the task that has stopped the install
                $result = array_merge($result, $this->tasks_steps($block, $task_dir));
            } else {
                $command = $this->task_command($task);
                $result = array_merge($result, $this->role_command_steps($command));
            }
        }
        return $result;
    }

    /**
     * @param string $task_file the path of the task file of the role with the block of the install
     * @param string $step a script of the program that a task of the block runs e.g. self::PINNED_PAGES_STEP
     * @return string the condition of the task, '' if the task has none or if no task runs the script
     */
    private function step_condition(string $task_file, string $step): string
    {
        $task = $this->step_task($task_file, $step);
        $result = (string)($task[self::ANSIBLE_WHEN] ?? '');
        return $result;
    }

    /**
     * @param string $task_file the path of the task file of the role with the block of the install
     * @param string $step a script of the program that a task of the block runs e.g. self::INSTALLATION_CHECK_STEP
     * @return array the task of the block that runs the script, also the import of a task file that runs it, or an
     *               empty array if no task runs the script
     */
    private function step_task(string $task_file, string $step): array
    {
        $tasks = yaml_parse_file($task_file);
        $result = [];
        foreach ($tasks[0][self::ANSIBLE_BLOCK] ?? [] as $task) {
            $steps = $this->tasks_steps([$task], dirname($task_file));
            if (in_array($step, $steps)) {
                $result = $task;
            }
        }
        return $result;
    }

    /**
     * @param array $task a task of the role e.g. the one of the check of the installed pod
     * @return array the log on the pod that the name of the task has and the one that its command writes, in this order
     */
    private function task_logs(array $task): array
    {
        preg_match_all(self::ROLE_LOG_PATTERN, (string)($task[self::ANSIBLE_NAME] ?? ''), $named);
        preg_match_all(self::ROLE_LOG_PATTERN, $this->task_command($task), $written);
        $result = array_merge($named[0], $written[0]);
        return $result;
    }

    /**
     * @param string $output the output of a php script of the install e.g. of test.php
     * @return array each error of the output as one line without the seconds of its lines, as the role shows it
     */
    private function role_error_texts(string $output): array
    {
        $vars = yaml_parse_file(test_files::ANSIBLE_MAIN_TASKS)[0][self::ANSIBLE_BLOCK_VARS];
        preg_match_all('/' . $vars[self::ROLE_ERROR_PATTERN] . '/m', $output, $matches);
        $one_line = preg_replace('/' . $vars[self::ROLE_ERROR_LINE_BREAK] . '/', ' ', $matches[0]);
        $result = preg_replace('/' . $vars[self::ROLE_LINE_SECONDS] . '/', '', $one_line);
        return $result;
    }

    /**
     * @param string $output the output of a php script of the install e.g. of test.php
     * @return string the summary at the end of the output as the report of the role shows it, '' if it has none
     */
    private function role_summary(string $output): string
    {
        $vars = yaml_parse_file(test_files::ANSIBLE_MAIN_TASKS)[0][self::ANSIBLE_BLOCK_VARS];
        $result = '';
        if (preg_match('/' . $vars[self::ROLE_SUMMARY_BLOCK] . '/m', $output, $matches) === 1) {
            $result = $matches[0];
        }
        return $result;
    }

    /**
     * @param string $text the text of task files of the role
     * @return array the start of each task name up to an unquoted " #", where yaml cuts the name as a comment
     */
    private function cut_task_names(string $text): array
    {
        preg_match_all(self::ROLE_NAME_CUT_PATTERN, $text, $matches);
        $result = $matches[0];
        return $result;
    }

    /**
     * @return array each task of the task files of the role, also the tasks of a block, of its rescue and of its always
     */
    private function role_tasks(): array
    {
        $result = [];
        $files = glob(test_paths::ANSIBLE_TASKS . '*.yml');
        foreach (is_array($files) ? $files : [] as $file) {
            $tasks = yaml_parse_file($file);
            $result = array_merge($result, $this->flat_tasks(is_array($tasks) ? $tasks : []));
        }
        return $result;
    }

    /**
     * @param array $tasks the tasks of a task file or of a block
     * @return array the tasks and the tasks of each block, of its rescue and of its always
     */
    private function flat_tasks(array $tasks): array
    {
        $result = [];
        foreach ($tasks as $task) {
            $result[] = $task;
            foreach ([self::ANSIBLE_BLOCK, self::ANSIBLE_RESCUE, self::ANSIBLE_ALWAYS] as $key) {
                $sub_tasks = $task[$key] ?? [];
                $result = array_merge($result, $this->flat_tasks(is_array($sub_tasks) ? $sub_tasks : []));
            }
        }
        return $result;
    }

    /**
     * @param array $tasks tasks of the role e.g. of role_tasks
     * @return array the name of each task that runs only for mariadb without the end that it is skipped for postgres
     */
    private function mariadb_names_without_skip(array $tasks): array
    {
        $result = [];
        foreach ($tasks as $task) {
            // a condition is a text or a list of texts that must all be true
            $when = implode(' and ', (array)($task[self::ANSIBLE_WHEN] ?? []));
            $name = (string)($task[self::ANSIBLE_NAME] ?? '');
            $is_mariadb = str_contains($when, self::ROLE_WHEN_MARIADB);
            $says_skip = str_ends_with($name, self::ROLE_SKIPPED_FOR_POSTGRES);
            if ($is_mariadb and !$says_skip) {
                $result[] = $name;
            }
        }
        return $result;
    }

    /**
     * @param array $task a task of the role
     * @return string the command that the task runs, '' if it runs none
     */
    private function task_command(array $task): string
    {
        $command = $task[self::ANSIBLE_COMMAND] ?? '';
        // e.g. the composer install, whose command has its folder as an argument
        if (is_array($command)) {
            $command = $command[self::ANSIBLE_CMD] ?? '';
        }
        return (string)$command;
    }

    /**
     * @param string $command a command of the role e.g. "php {{ zukunft_www_root }}/test/test.php"
     * @return array the scripts of the program that the command runs, each with its sub-command e.g. ["test/test.php"]
     */
    private function role_command_steps(string $command): array
    {
        preg_match_all(self::ROLE_SCRIPT_PATTERN, $command, $matches, PREG_SET_ORDER);
        return array_map(fn(array $match) => $match[1] . ($match[2] ?? ''), $matches);
    }

    /**
     * @param string $script the text of install.sh
     * @return array the scripts of the program that install.sh runs, each with its sub-command, in the order of the
     *               lines e.g. ["test/reset_db.php", "test/test.php"]
     */
    private function install_steps(string $script): array
    {
        preg_match_all(self::INSTALL_SCRIPT_PATTERN, $script, $matches, PREG_SET_ORDER);
        $steps = array_map(fn(array $match) => $match[1] . ($match[2] ?? ''), $matches);
        // install.sh runs the tests twice until the errors of the first run are fixed (testZukunft), which is one step
        return array_values(array_unique($steps));
    }

    /**
     * @param string $script the text of install.sh or of the tasks of the role
     * @return array the commands that the sudoers entries allow the web user, each without the path of server_admin.sh,
     *               so that a command of another script keeps its path
     */
    private function sudo_commands(string $script): array
    {
        preg_match_all(self::SUDO_ENTRY_PATTERN, $script, $matches);
        $commands = explode(', ', implode(', ', $matches[1]));
        return preg_replace(self::SUDO_SCRIPT_PATTERN, '', $commands);
    }

    /**
     * @param string $install the text of install.sh
     * @param string $update the text of update.sh
     * @return bool true if both scripts write the sudoers entry of the web user by the function of admin_sudoers.sh
     *              and neither writes an entry itself
     */
    private function writes_admin_sudoers(string $install, string $update): bool
    {
        // a script without an entry has the one empty command of sudo_commands
        $calls = (preg_match(self::SUDO_WRITE_PATTERN, $install) and preg_match(self::SUDO_WRITE_PATTERN, $update));
        $own = ($this->sudo_commands($install) != [''] or $this->sudo_commands($update) != ['']);
        return ($calls and !$own);
    }

    /**
     * @param string $script the text of install.sh
     * @return array the names of the functions of install.sh that run a script of the program, but that main does not
     *               call e.g. because the call is switched off by a comment
     */
    private function uncalled_step_functions(string $script): array
    {
        preg_match_all(self::INSTALL_FUNCTION_PATTERN, $script, $matches, PREG_SET_ORDER);
        // the lines of each function by its name
        $bodies = array_column($matches, 2, 1);
        $main = '';
        if (array_key_exists(self::INSTALL_MAIN, $bodies)) {
            $main = $bodies[self::INSTALL_MAIN];
        }
        preg_match_all(self::INSTALL_CALL_PATTERN, $main, $calls);
        $result = [];
        foreach ($bodies as $name => $body) {
            if ($this->install_steps($body) != [] and !in_array($name, $calls[1])) {
                $result[] = $name;
            }
        }
        return $result;
    }

}
