<?php

/*

    test/unit/sql_tests.php - unit testing of the basic sql creation functions
    -----------------------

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

    Copyright (c) 1995-2022 zukunft.com AG, Zurich
    Heang Lor <heang@zukunft.com>

    http://zukunft.com

*/

namespace Zukunft\ZukunftCom\test\php\unit;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;
use Zukunft\ZukunftCom\test\php\const\paths as test_paths;

include_once paths::DB . 'db_check.php';
include_once paths::DB . 'sql_field_list.php';
include_once paths::DB . 'sql_par_field_list.php';
include_once paths::DB . 'sql_par_list.php';
include_once paths::DB . 'sql_type_list.php';
include_once paths::DB . 'sql_where_list.php';
include_once paths::MODEL_CONST . 'def.php';
include_once paths::MODEL_CONST . 'files.php';
include_once paths::MODEL_HELPER . 'db_cache_page.php';
include_once paths::SHARED . 'library.php';
include_once paths::SHARED . 'url_var.php';
include_once paths::SHARED_CONST . 'users.php';
include_once paths::SHARED_CONST . 'views.php';
include_once paths::SHARED_CONST . 'words.php';
include_once paths::SHARED_CONST_FIELDS . 'view_fields.php';
include_once paths::MODEL_COMPONENT . 'component_link_list.php';
include_once paths::MODEL_LANGUAGE . 'language.php';
include_once paths::MODEL_LOG . 'change_field.php';
include_once paths::MODEL_LOG . 'change_table.php';
include_once paths::MODEL_SYSTEM . 'ip_range.php';
include_once paths::MODEL_SYSTEM . 'sys_log_function.php';
include_once paths::MODEL_SYSTEM . 'sys_log_status.php';
include_once paths::MODEL_REF . 'source.php';
include_once paths::MODEL_REF . 'source_list.php';
include_once paths::MODEL_USER . 'user_log.php';
include_once paths::MODEL_VALUE . 'value.php';
include_once paths::MODEL_VALUE . 'value_db.php';
include_once paths::MODEL_VALUE . 'value_geo.php';
include_once paths::MODEL_VALUE . 'value_text.php';
include_once paths::MODEL_VIEW . 'view.php';
include_once paths::MODEL_VIEW . 'view_relation_list.php';
include_once paths::MODEL_WORD . 'triple_list.php';
include_once paths::MODEL_WORD . 'word.php';
include_once paths::MODEL_WORD . 'word_list.php';
include_once paths::SHARED_ENUM . 'change_tables.php';
include_once paths::SHARED_ENUM . 'languages.php';
include_once paths::SHARED_ENUM . 'messages.php';
include_once paths::SHARED_ENUM . 'sys_log_levels.php';
include_once paths::SHARED_ENUM . 'sys_log_statuum.php';
include_once test_paths::CONST . 'files.php';
include_once test_paths::CREATE . 'test_components.php';
include_once test_paths::CREATE . 'test_groups.php';
include_once test_paths::CREATE . 'test_sources.php';
include_once test_paths::CREATE . 'test_sql.php';
include_once test_paths::CREATE . 'test_triples.php';
include_once test_paths::CREATE . 'test_types.php';
include_once test_paths::CREATE . 'test_views.php';
include_once test_paths::CREATE . 'test_words.php';
include_once paths::MODEL_USER . 'user_db.php';
include_once paths::SERVICE . 'config.php';
include_once TEST_PHP_PATH . 'test_app.php';

use mysqli_result;
use RuntimeException;
use Zukunft\ZukunftCom\main\php\cfg\component\component_link_list;
use Zukunft\ZukunftCom\main\php\cfg\component\component_link;
use Zukunft\ZukunftCom\main\php\cfg\const\def;
use Zukunft\ZukunftCom\main\php\cfg\const\files;
use Zukunft\ZukunftCom\main\php\cfg\language\language;
use Zukunft\ZukunftCom\main\php\cfg\log\change_field;
use Zukunft\ZukunftCom\main\php\cfg\log\change_table;
use Zukunft\ZukunftCom\main\php\cfg\system\ip_range;
use Zukunft\ZukunftCom\main\php\cfg\system\sys_log_function;
use Zukunft\ZukunftCom\main\php\cfg\system\sys_log_status;
use Zukunft\ZukunftCom\main\php\cfg\ref\source_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user_log;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\cfg\value\value_db;
use Zukunft\ZukunftCom\main\php\cfg\value\value_geo;
use Zukunft\ZukunftCom\main\php\cfg\value\value_text;
use Zukunft\ZukunftCom\main\php\cfg\view\view;
use Zukunft\ZukunftCom\main\php\cfg\view\view_relation_list;
use Zukunft\ZukunftCom\main\php\cfg\view\view_relation;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\shared\enum\change_tables;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\enum\sys_log_levels;
use Zukunft\ZukunftCom\main\php\shared\enum\sys_log_statuum;
use Zukunft\ZukunftCom\main\php\cfg\user\user_db;
use Zukunft\ZukunftCom\test\php\create\test_components;
use Zukunft\ZukunftCom\test\php\create\test_groups;
use Zukunft\ZukunftCom\main\php\shared\const\groups;
use Zukunft\ZukunftCom\test\php\create\test_sources;
use Zukunft\ZukunftCom\test\php\create\test_triples;
use Zukunft\ZukunftCom\test\php\create\test_types;
use Zukunft\ZukunftCom\test\php\create\test_views;
use Zukunft\ZukunftCom\test\php\create\test_words;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_cache_page;
use Zukunft\ZukunftCom\main\php\cfg\db\db_check;
use Zukunft\ZukunftCom\main\php\cfg\db\sql;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_field_list;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_field_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_message;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par_field_list;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par_list;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type_list;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_where_list;
use Zukunft\ZukunftCom\test\php\const\word_names;
use Zukunft\ZukunftCom\main\php\cfg\element\element;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb_db;
use Zukunft\ZukunftCom\main\php\cfg\user\user as user_backend;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\word\triple;
use Zukunft\ZukunftCom\main\php\cfg\word\triple_list;
use Zukunft\ZukunftCom\main\php\cfg\word\word_list;
use Zukunft\ZukunftCom\main\php\service\config;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\triple_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\view_fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\word_fields;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\user\user;
use Zukunft\ZukunftCom\test\php\create\test_sql;
use Zukunft\ZukunftCom\test\php\test_app;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;
use Zukunft\ZukunftCom\test\php\const\files as test_files;

class sql_tests
{
    // the server api of php for a web request of apache and for an api request of php-fpm (PHP_SAPI)
    const string SAPI_APACHE = 'apache2handler';
    const string SAPI_FPM = 'fpm-fcgi';
    // an environment that the program does not know, the start name of test/test_part.php, which writes test rows but is
    // no part of an install, and the ids of two installs
    const string ENV_UNKNOWN = 'staging';
    const string SCRIPT_SELECTED_TESTS = 'selected tests';
    const string INSTALL_ID = 'id-of-this-install';
    const string INSTALL_ID_OTHER = 'id-of-another-install';
    // the start of a script like a page, which does not check if the script may run on a live pod
    const string START_NO_CHECK_PATTERN = '/new application\b/';
    const string SAMPLE_START_NO_CHECK = '$app = new application();';
    // a text that has been written to the log before the setup of a database
    const string LOG_TEXT = 'warning before the setup';
    const string SQL_ANY_ROW = 'SELECT TRUE;';
    // the message of a simulated failed read and the statements that check if a database has any table
    const string READ_FAILED = 'read failed';
    const string SQL_ANY_TABLE = "SELECT TRUE FROM pg_tables WHERE schemaname = 'public';";
    const string SQL_ANY_TABLE_MYSQL = 'SELECT TRUE FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA = ';
    // the names for the rights of the user of the pod and the rights that it has and that it never gets
    const string APP_USER = 'pod_user';
    const string APP_DB = 'pod_db';
    const string APP_TABLE = 'config';
    const string SQL_GRANT_ROWS
        = 'GRANT SELECT, INSERT, UPDATE, DELETE ON ALL TABLES IN SCHEMA public TO "' . self::APP_USER . '";';
    const array SQL_NO_GRANT = ['TRUNCATE', 'GRANT ALL', 'OWNER', 'CREATE ON SCHEMA public'];
    // all rights of the cache user of the database
    const string SQL_CACHE_GRANT = '/GRANT ([^;]*) TO "' . self::APP_USER . SQL_DB_CACHE_EXT . '";/';
    const array CACHE_RIGHTS = [
        'USAGE ON SCHEMA public',
        'SELECT ON db_cache_pages_public, ip_ranges',
        'SELECT (view_id, code_id) ON views'
    ];
    // the fields of a user that the read user of the database may read
    const string SQL_READ_FIELDS = '/GRANT SELECT \(([^)]*)\)\s+ON users/';
    const array FIELDS_NOT_READ = [
        ...user_db::FLD_NAMES_CRITICAL,
        user_db::FLD_EMAIL_ALT,
        user_db::FLD_TWO_FACTOR_ID,
        user_db::FLD_OFFICIAL_ID
    ];
    const string SQL_ADMIN_ONLY = '/REVOKE INSERT, UPDATE, DELETE ON ([^;]*) FROM/';
    // each request may add a row to these type tables
    const array TYPES_OF_REQUESTS = [sys_log_function::class, change_table::class, change_field::class];
    // no real password
    const string DUMMY_PW = 'dummy password of the unit test';
    const string OTHER_DB_USER = 'dummy_setup_user';
    const array SQL_READ = [
        'SELECT 1;',
        ' select user_id FROM users',
        'PREPARE user_by_id (bigint) AS     SELECT user_id FROM users WHERE user_id = $1;',
        'PREPARE word_all AS SELECT word_id FROM words;'
    ];
    const array SQL_WRITE = [
        'PREPARE db_cache_page_delete_all AS DELETE FROM db_cache_pages;',
        'PREPARE word_update (text) AS UPDATE words SET word_name = $1;',
        'CREATE OR REPLACE FUNCTION word_insert() RETURNS bigint AS $$ BEGIN SELECT 1; END $$',
        'INSERT INTO words SELECT 1',
        'BEGIN',
        ''
    ];

    function run(test_cleanup $t): void
    {

        // init
        $sc = new sql_creator();
        $msg = new user_message();
        $t->name = 'sql->';


        // start the test section (ts)
        $ts = 'unit sql ';
        $t->header($ts);

        $t->subheader($ts . 'role');
        $test_name = ' user role postgres';
        $created = $sc->create_db_role(SQL_DB_USER_DEFAULT, SQL_DB_PASSWD_FALLBACK);
        $expected = file_get_contents(files::DB_SETUP_PG_PATH . files::DB_ROLE_FILE);
        $t->assert_sql($test_name, $created, $expected);
        $test_name = '... which may not create a database';
        $t->assert_text_contains($test_name, $created, 'NOCREATEDB');
        //$test_name = ' user role mysql';

        $t->subheader($ts . 'count');
        // assert_file rewrites the expected statement in the developer's run with AUTO_UPDATE_TEST_FILES,
        // formatted like assert_qp does, so that the file keeps the layout of the other sql fixtures
        $lib = new library();
        $test_name = ' count of formulas';
        $sc->set_class(formula::class);
        $created = $lib->sql_format($sc->count_sql());
        $t->assert_file($test_name, $created, test_files::FORMULA_COUNT, test_files::SQL);
        $test_name = ' count of users';
        $sc->set_class(user::class);
        $created = $lib->sql_format($sc->count_sql());
        $t->assert_file($test_name, $created, test_files::USER_COUNT, test_files::SQL);

        // a delete of a row that cannot be addressed any more afterwards e.g. a value of a phrase
        // that is deleted must never write a user sandbox row, which the caller requests with
        // sql_type::NO_USER_SANDBOX (see word::del_links and sandbox_multi::del)
        $t->subheader($ts . 'no user sandbox');
        $test_name = 'a delete of the values of a phrase asks for no user sandbox row';
        $t->assert_true($test_name,
            new sql_type_list([sql_type::NO_USER_SANDBOX])->no_user_sandbox());
        $test_name = '... but a normal delete can exclude the row for one user';
        $t->assert_false($test_name, new sql_type_list([sql_type::DELETE])->no_user_sandbox());

        // del_sql_list_without_log deletes all rows of a class whose id is in the given list, used
        // e.g. to remove the formula elements of a list or the change log during the test cleanup
        $t->subheader($ts . 'delete list without log');

        // TODO Prio 1 use sql files instead of a fixed text
        // the call of the function under test is part of the block, so that the test coverage
        // report counts it, while the db selection above stays out of the block, because it is
        // the setup of the test and not the tested function (see code_test_coverage)
        $sc->reset(sql_db::POSTGRES);
        $test_name = ' delete elements by id list postgres';
        $qp = $sc->del_sql_list_without_log(element::class, element::FLD_ID, [1, 2, 3]);
        $t->assert_sql($test_name, $qp->sql,
            'PREPARE element_delete_by_ids (bigint[]) AS DELETE FROM elements WHERE element_id = ANY ($1);');

        $test_name = ' delete elements by id list query name';
        $t->assert($test_name, $qp->name, 'element_delete_by_ids');

        $test_name = ' delete elements by id list passes the ids as an array parameter';
        $t->assert($test_name, implode(',', $qp->par), '{1,2,3}');

        // postgres uses a numbered array parameter with ANY, not the mysql question mark with IN
        $test_name = ' the postgres delete by id list has no mysql question mark parameter';
        $t->assert_text_not_contains($test_name, $qp->sql, '?');

        $sc->reset(sql_db::MYSQL);
        $test_name = ' delete elements by id list mysql';
        $qp = $sc->del_sql_list_without_log(element::class, element::FLD_ID, [1, 2, 3]);
        $t->assert_sql($test_name, $qp->sql,
            "PREPARE element_delete_by_ids FROM 'DELETE FROM elements WHERE element_id IN (?)';");

        // del_sql_list_by_text deletes the rows whose text field matches the given text, used to
        // remove the cached html pages of one user, whose key ends with the id of that user
        // (see db_cache_page::del_by_user)
        $t->subheader($ts . 'delete list by text');

        $usr_key = url_var::ADD . url_var::USER . url_var::EQ . users::SYSTEM_TEST_ID;

        $sc->reset(sql_db::POSTGRES);
        $test_name = ' delete the cached pages of a user postgres';
        $qp = $sc->del_sql_list_by_text(
            db_cache_page::class, db_cache_page::FLD_URL, $usr_key, sql_par_type::LIKE_L);
        $t->assert_sql($test_name, $qp->sql,
            'PREPARE db_cache_page_delete_by_text (text) AS DELETE FROM db_cache_pages '
            . 'WHERE url ' . sql::LIKE_NO_UP_CASE . ' $1;');
        $test_name = ' delete the cached pages of a user query name';
        $t->assert($test_name, $qp->name, 'db_cache_page_delete_by_text');
        $test_name = ' the pattern of a user matches only the keys that end with the user id';
        $t->assert($test_name, implode(',', $qp->par), '%' . $usr_key);

        $sc->reset(sql_db::MYSQL);
        $test_name = ' delete the cached pages of a user mysql';
        $qp = $sc->del_sql_list_by_text(
            db_cache_page::class, db_cache_page::FLD_URL, $usr_key, sql_par_type::LIKE_L);
        $t->assert_sql($test_name, $qp->sql,
            "PREPARE db_cache_page_delete_by_text FROM 'DELETE FROM db_cache_pages "
            . "WHERE url " . sql::LIKE_LOWER_CASE . " ?';");

        // del_sql_all empties a table that only holds data which can be created again, used to
        // remove every cached html page when the standard data has changed (see db_cache_page::del_all)
        $t->subheader($ts . 'delete all');

        $sc->reset(sql_db::POSTGRES);
        $test_name = ' delete all cached pages postgres';
        $qp = $sc->del_sql_all(db_cache_page::class);
        $t->assert_sql($test_name, $qp->sql,
            'PREPARE db_cache_page_delete_all AS DELETE FROM db_cache_pages;');
        $test_name = ' delete all cached pages needs no parameter';
        $t->assert($test_name, implode(',', $qp->par), '');

        $sc->reset(sql_db::MYSQL);
        $test_name = ' delete all cached pages mysql';
        $qp = $sc->del_sql_all(db_cache_page::class);
        $t->assert_sql($test_name, $qp->sql,
            "PREPARE db_cache_page_delete_all FROM 'DELETE FROM db_cache_pages';");

        // a sub-select selects the rows whose id is used in the not excluded rows of another table,
        // so e.g. a phrase used by many triples of one verb is still selected only once
        $t->subheader($ts . 'where in sub-select');
        $test_name = ' the phrases used as the to side of the triples of a verb postgres';
        $sc->set_db_type(sql_db::POSTGRES);
        $sc->set_class(phrase::class);
        $sc->set_name('phrase_in_sub_test');
        $sc->add_where_in_sub(phrase::FLD_ID, triple::class, triple_fields::FLD_TO, verb_db::FLD_ID, verbs::IS_ID);
        $t->assert_text_contains($test_name, $sc->sql(),
            'phrase_id IN (SELECT to_phrase_id FROM triples WHERE verb_id = $1 AND COALESCE(excluded, 0) = 0)');
        // the sub-select uses a placeholder, so its value must be passed with the other parameters
        $test_name = ' the value of the sub-select filter is passed as parameter';
        $t->assert($test_name, implode(',', $sc->get_par()), (string)verbs::IS_ID);
        $test_name = ' the phrases used as the to side of the triples of a verb mysql';
        $sc->set_db_type(sql_db::MYSQL);
        $sc->set_class(phrase::class);
        $sc->set_name('phrase_in_sub_test');
        $sc->add_where_in_sub(phrase::FLD_ID, triple::class, triple_fields::FLD_TO, verb_db::FLD_ID, verbs::IS_ID);
        $t->assert_text_contains($test_name, $sc->sql(),
            'phrase_id IN (SELECT to_phrase_id FROM triples WHERE verb_id = ? AND COALESCE(excluded, 0) = 0)');
        $test_name = ' a select without a sub-select condition has no sub-select';
        $sc->set_db_type(sql_db::POSTGRES);
        $sc->set_class(phrase::class);
        $sc->set_name('phrase_no_sub_test');
        $sc->add_where(phrase::FLD_ID, verbs::IS_ID);
        $t->assert_text_not_contains($test_name, $sc->sql(), 'IN (SELECT');

        // a pattern search ignores the upper and lower case: postgres needs ILIKE, while the mysql LIKE of the
        // default collation already ignores the case
        $t->subheader($ts . 'case-insensitive pattern');
        $test_name = ' a postgres pattern search ignores the case';
        $sc->set_db_type(sql_db::POSTGRES);
        $sc->set_class(phrase::class);
        $sc->set_name('phrase_like_test');
        $sc->add_where(phrase::FLD_NAME, word_names::MATH, sql_par_type::LIKE_R);
        $t->assert_text_contains($test_name, $sc->sql(), phrase::FLD_NAME . ' ' . sql::LIKE_NO_UP_CASE . ' $1');
        $test_name = ' a mysql pattern search uses the case-insensitive LIKE';
        $sc->set_db_type(sql_db::MYSQL);
        $sc->set_class(phrase::class);
        $sc->set_name('phrase_like_test');
        $sc->add_where(phrase::FLD_NAME, word_names::MATH, sql_par_type::LIKE_R);
        $mysql_like = $sc->sql();
        $t->assert_text_contains($test_name, $mysql_like, phrase::FLD_NAME . ' ' . sql::LIKE_LOWER_CASE . ' ?');
        $test_name = ' ... without the postgres ILIKE';
        $t->assert_text_not_contains($test_name, $mysql_like, sql::LIKE_NO_UP_CASE);

        // the wildcards of a user text are escaped, so that a search for "50%" does not find "500"
        $t->subheader($ts . 'pattern escape');
        $test_name = ' the percent sign of a search text is matched as it is';
        $sc->reset(sql_db::POSTGRES);
        $sc->set_class(phrase::class);
        $sc->add_where(phrase::FLD_NAME, '50%', sql_par_type::LIKE_R);
        $t->assert($test_name, implode(',', $sc->get_par()), '50\%%');
        $test_name = ' the underscore and the backslash of a search text are matched as they are';
        $t->assert($test_name, $sc->like_esc('a_b\c'), 'a\_b\\\\c');
        // negative: a plain text and the single wildcard of the frontend to select all are unchanged
        $test_name = ' a plain search text is unchanged';
        $sc->reset(sql_db::POSTGRES);
        $sc->set_class(phrase::class);
        $sc->add_where(phrase::FLD_NAME, word_names::MATH, sql_par_type::LIKE);
        $t->assert($test_name, implode(',', $sc->get_par()), '%' . word_names::MATH . '%');
        $test_name = ' the single wildcard still selects all';
        $t->assert($test_name, $sc->like_esc(sql::WILDCARD), sql::WILDCARD);
        $test_name = ' the internal pattern of a delete keeps its wildcard';
        $html_pattern = db_cache_page::html_key_pattern($t->usr1->id());
        $sc->reset(sql_db::POSTGRES);
        $qp = $sc->del_sql_list_by_text(
            db_cache_page::class, db_cache_page::FLD_URL, $html_pattern, sql_par_type::LIKE_R);
        $t->assert($test_name, implode(',', $qp->par), $html_pattern . sql::WILDCARD);

        // a user table with the language in its key can hold one row per language, so the existing reads
        // and the delete of a user row use only the row of the default language (pending.md "language 1")
        $t->subheader($ts . 'default language');
        $sc->reset(sql_db::POSTGRES);
        $wrd = new test_words($t)->word();
        $src = new test_sources($t)->source();
        // a component link has no text, so its user table has one row per user (no language in the key)
        $cmp_lnk = new test_components($t)->component_link();
        $msk = new test_views($t)->view();
        $lan_cond = language::FLD_ID . ' = ' . languages::DEFAULT_ID;

        $test_name = 'the user table of a word has the language in its key';
        $t->assert_true($test_name, $sc->has_language_key(word::class));
        $test_name = '... and the one of a triple';
        $t->assert_true($test_name, $sc->has_language_key(triple::class));
        $test_name = '... and the one of a view';
        $t->assert_true($test_name, $sc->has_language_key(view::class));
        $test_name = '... but not the one of a component link';
        $t->assert_false($test_name, $sc->has_language_key(component_link::class));

        $test_name = 'the user join of a word reads the default language';
        $qp = $wrd->load_sql_by_id($sc, $wrd->id());
        $t->assert_text_contains($test_name, $qp->sql, sql_db::USR_TBL . '.' . $lan_cond);
        $test_name = '... but the user join of a component link has no language';
        $qp = $cmp_lnk->load_sql_by_id($sc, $cmp_lnk->id());
        $t->assert_text_not_contains($test_name, $qp->sql, language::FLD_ID);

        $test_name = 'the first joined user view reads the default language';
        $qp = new view_relation_list($t->usr1)->load_sql_by_view($sc, $msk);
        $t->assert_text_contains($test_name, $qp->sql, sql_db::ULK_TBL . '.' . $lan_cond);
        $test_name = '... and the second joined user view as well';
        $t->assert_text_contains($test_name, $qp->sql, sql_db::ULK2_TBL . '.' . $lan_cond);
        $test_name = '... and a joined user component as well';
        $qp = new component_link_list($t->usr1)->load_sql_by_view($sc, $msk);
        $t->assert_text_contains($test_name, $qp->sql, $lan_cond);

        $test_name = 'the user row check of a word reads the default language';
        $qp = $wrd->load_sql_user_changes($sc);
        $t->assert_text_contains($test_name, $qp->sql, $lan_cond);
        $test_name = '... but the user row check of a component link has no language';
        $qp = $cmp_lnk->load_sql_user_changes($sc);
        $t->assert_text_not_contains($test_name, $qp->sql, language::FLD_ID);

        $test_name = 'the delete of the user row of a word deletes the default language';
        $qp = $wrd->sql_delete($sc, $msg, new sql_type_list([sql_type::USER]));
        $t->assert_text_contains($test_name, $qp->sql, $lan_cond);
        $test_name = '... also with the change log';
        $qp = $wrd->sql_delete($sc, $msg, new sql_type_list([sql_type::LOG, sql_type::USER]));
        $t->assert_text_contains($test_name, $qp->sql, $lan_cond);
        $test_name = '... but the delete of the user row of a component link has no language';
        $qp = $cmp_lnk->sql_delete($sc, $msg, new sql_type_list([sql_type::USER]));
        $t->assert_text_not_contains($test_name, $qp->sql, language::FLD_ID);
        $msg->reset();

        // the texts in the language of the request (docs/llm/dev-log/2026-12-07_language_L2a.md)
        $t->subheader($ts . 'statement in a language');
        $sc_lan = new sql_creator();
        $sc_lan->set_language(languages::TRANSLATE_ID);
        $sc->reset(sql_db::POSTGRES);
        $lan_ext = sql_creator::SEP . sql_creator::LAN;
        $lan_join = sql_db::USER_PREFIX . 'words ' . sql_creator::LAN_USR_TBL;
        $own_join = sql_creator::LAN_OWN_TBL . '.' . user_db::FLD_ID . ' = ' . sql_db::STD_TBL . '.' . user_db::FLD_ID;
        $trp = new test_triples($t)->triple();

        $test_name = 'a word in a language has an own statement';
        $qp = $wrd->load_sql_by_id($sc_lan, $wrd->id());
        $t->assert($test_name, $qp->name, 'word_by_id' . $lan_ext);
        $test_name = '... that joins the row of the user in the language';
        $t->assert_text_contains($test_name, $qp->sql, $lan_join);
        $test_name = '... and the row of the owner, which is the standard translation';
        $t->assert_text_contains($test_name, $qp->sql, $own_join);
        $test_name = '... and says if the name has been found in the language';
        $t->assert_text_contains($test_name, $qp->sql, word_fields::FLD_NAME . sql_creator::FLD_EXT_TRANSLATED);
        $test_name = '... and the creator keeps the language after a reset';
        $sc_lan->reset(sql_db::POSTGRES);
        $qp = $wrd->load_sql_by_id($sc_lan, $wrd->id());
        $t->assert($test_name, $qp->name, 'word_by_id' . $lan_ext);
        $test_name = 'the name in a language is selected in the language';
        $qp = $wrd->load_sql_by_name($sc_lan, word_names::MATH);
        $t->assert_text_contains($test_name, $qp->sql, sql_creator::LAN_USR_TBL . '.' . word_fields::FLD_NAME . ' = ');

        // negative: the default language and an object without translation read as before
        $test_name = 'the default language builds the statement of today';
        $sc_def = new sql_creator();
        $sc_def->set_language(languages::DEFAULT_ID);
        $qp_def = $wrd->load_sql_by_id($sc_def, $wrd->id());
        $qp = $wrd->load_sql_by_id($sc, $wrd->id());
        $t->assert($test_name, $qp_def->sql, $qp->sql);
        $test_name = '... with the name of today';
        $t->assert($test_name, $qp_def->name, $qp->name);
        $test_name = 'a source in a language has an own statement, because its load is prepared for it since wave 4';
        $qp = $src->load_sql_by_id($sc_lan, $src->id());
        $t->assert_text_contains($test_name, $qp->name, $lan_ext);
        $test_name = 'a component link in a language reads as before, because it has no text to translate';
        $qp = $cmp_lnk->load_sql_by_id($sc_lan, $cmp_lnk->id());
        $t->assert_text_not_contains($test_name, $qp->sql, sql_creator::LAN_USR_TBL . '.');
        $test_name = 'a triple in a language has an own statement, because its load is prepared for it since wave 3';
        $qp = $trp->load_sql_by_id($sc_lan, $trp->id());
        $t->assert_text_contains($test_name, $qp->name, $lan_ext);

        // the other user tables with texts have the language in their key (docs/llm/dev-log/2026-12-08_language_L3c.md);
        // the view relation needs the forward of the const in view_relation.php
        $t->subheader($ts . 'default language of the other user tables');
        $sc->reset(sql_db::POSTGRES);
        $test_name = 'the user table of a view relation has the language in its key';
        $t->assert_true($test_name, $sc->has_language_key(view_relation::class));
        $test_name = '... so its user row check reads the default language';
        $qp = new test_views($t)->view_relation()->load_sql_user_changes($sc);
        $t->assert_text_contains($test_name, $qp->sql, $lan_cond);
        // negative: a component link has no text, so its user table has one row per user
        $test_name = '... but the user table of a component link has not';
        $t->assert_false($test_name, $sc->has_language_key(component_link::class));

        // the update of a user row by its list of id fields, e.g. of a group, changes only the row of the user in
        // the default language like the update of a word (create_sql_update_fvt, docs/llm/dev-log/2026-12-08_language_L3b.md)
        $t->subheader($ts . 'update of a user row by its id fields');
        $msg_grp = new user_message($t->usr1);
        $sc->reset(sql_db::POSTGRES);
        $grp = new test_groups($t)->group();
        $test_name = 'the user row update of a group changes the default language';
        $qp = $grp->renamed(groups::TN_RENAMED)->sql_update($sc, $grp, $msg_grp, new sql_type_list([sql_type::USER]));
        $t->assert_text_contains($test_name, $qp?->sql ?? '', $lan_cond);
        // needs the user id in group::id_fvt_lst like value::id_fvt_lst (docs/llm/dev-log/2026-12-08_language_L3b.md "Open")
        $test_name = '... and only the row of the user';
        $t->assert_text_contains($test_name, $qp?->sql ?? '', user_db::FLD_ID . ' = ');
        // negative: the standard row is the same for all languages
        $test_name = 'the standard row update of a group has no language';
        $sc->reset(sql_db::POSTGRES);
        $qp = $grp->renamed(groups::TN_RENAMED)->sql_update($sc, $grp, $msg_grp, new sql_type_list());
        $t->assert_text_not_contains($test_name, $qp?->sql ?? '', language::FLD_ID);
        $msg_grp->reset();

        // mysql has one parameter value per placeholder "?" in the order of the sql text, so a statement repeats the
        // user and the language of its joins and the text that it selects in the user and in the standard row and in a
        // language also in the row of the user and of the owner in the language (docs/llm/dev-log/2026-12-09_language_L4d.md)
        $t->subheader($ts . 'mysql parameters');
        $sc_my = new sql_creator();
        $sc_my->set_language(languages::TRANSLATE_ID);
        $sc_my->reset(sql_db::MYSQL);
        $sc_my_def = new sql_creator();
        $sc_my_def->reset(sql_db::MYSQL);
        $usr_par = (string)$t->usr1->id();
        $lan_par = (string)languages::TRANSLATE_ID;
        $id_par = (string)word_names::MATH_ID;
        $name_par = word_names::MATH;

        // the name in the language of the user and of the owner and in the default language of the user and of the
        // standard row, then the user, again the user and the language of the check that no word, which the user has not
        // excluded, has a translation with this name
        $test_name = 'a word by name in a language has a mysql parameter for each placeholder';
        $expected = implode(',', [$usr_par, $usr_par, $lan_par, $lan_par, $name_par, $name_par, $name_par, $name_par,
            $usr_par, $usr_par, $lan_par, $lan_par]);
        $qp = $wrd->load_sql_by_name($sc_my, word_names::MATH);
        $par_txt = implode(',', $qp->par);
        $t->assert($test_name, $par_txt, $expected);
        $test_name = '... and a word by id in a language';
        $expected = implode(',', [$usr_par, $usr_par, $lan_par, $lan_par, $id_par]);
        $sc_my->reset(sql_db::MYSQL);
        $qp = $wrd->load_sql_by_id($sc_my, word_names::MATH_ID);
        $par_txt = implode(',', $qp->par);
        $t->assert($test_name, $par_txt, $expected);
        $test_name = 'a word by name in the default language repeats the name for the standard row';
        $expected = implode(',', [$usr_par, $name_par, $name_par]);
        $qp = $wrd->load_sql_by_name($sc_my_def, word_names::MATH);
        $par_txt = implode(',', $qp->par);
        $t->assert($test_name, $par_txt, $expected);
        // the joins of the linked phrases are in the sql text before the where, so their users are too
        $test_name = 'a triple list by ids has the users of the joined phrases before the ids';
        $trp_lst = new triple_list($t->usr1);
        $ids_par = '{' . $trp->id() . '}';
        $expected = implode(',', [$usr_par, $usr_par, $usr_par, $ids_par]);
        $sc_my_def->reset(sql_db::MYSQL);
        $qp = $trp_lst->load_sql_by_ids($sc_my_def, [$trp->id()]);
        $par_txt = implode(',', $qp->par);
        $t->assert($test_name, $par_txt, $expected);
        $test_name = '... and in a language after the user and the language of the triple';
        $expected = implode(',', [$usr_par, $usr_par, $lan_par, $lan_par, $usr_par, $usr_par, $ids_par]);
        $sc_my->reset(sql_db::MYSQL);
        $qp = $trp_lst->load_sql_by_ids($sc_my, [$trp->id()]);
        $par_txt = implode(',', $qp->par);
        $t->assert($test_name, $par_txt, $expected);
        $test_name = '... and postgres has the user only once';
        $expected = implode(',', [$usr_par, $ids_par]);
        $sc->reset(sql_db::POSTGRES);
        $qp = $trp_lst->load_sql_by_ids($sc, [$trp->id()]);
        $par_txt = implode(',', $qp->par);
        $t->assert($test_name, $par_txt, $expected);

        // the statement itself can only be executed with a mysql server
        $test_name = 'mysql gets the type of any number of parameters';
        $db_con = new sql_db();
        $t->assert($test_name, $db_con->mysql_array_to_types([1, '2', 3.5, null, 5]), 'isdsi');
        $test_name = '... but no type without a parameter';
        $t->assert($test_name, $db_con->mysql_array_to_types([]), '');
        $test_name = 'mysql gets one placeholder for each entry of a list';
        $sc_my_def->reset(sql_db::MYSQL);
        $qp = $trp_lst->load_sql_by_ids($sc_my_def, [1, 2, 3]);
        $qp_my = $db_con->mysql_prepared_par($qp->sql, $qp->name, $qp->par);
        $t->assert_text_contains($test_name, $qp_my->sql, sql::IN . ' (?,?,?)');
        $test_name = '... with the entry as the value';
        $par_txt = implode(',', $qp_my->par);
        $t->assert($test_name, $par_txt, implode(',', [$usr_par, $usr_par, $usr_par, 1, 2, 3]));
        $test_name = '... and an own name, because another number of entries is another statement';
        $t->assert($test_name, $qp_my->name, $qp->name . sql::NAME_SEP . 3);
        $test_name = '... and without the prepare, which mysqli adds itself';
        $t->assert_text_not_contains($test_name, $qp_my->sql, sql::PREPARE);
        $test_name = 'a name with a comma is one entry of the list';
        $qp = new word_list($t->usr1)->load_sql_by_names($sc_my_def, ['a, b', 'c']);
        $qp_my = $db_con->mysql_prepared_par($qp->sql, $qp->name, $qp->par);
        $t->assert($test_name, array_slice($qp_my->par, -2), ['a, b', 'c']);
        // a quote, a backslash or a comma in a name must neither split the postgres array nor break it
        $test_name = 'the names of a list are quoted and escaped for the postgres array';
        $names = ['a"b', 'c\d', 'e, f'];
        $sc->reset(sql_db::POSTGRES);
        $sc->set_class(word::class);
        $sc->add_where(word_fields::FLD_NAME, $names, sql_par_type::TEXT_LIST);
        $t->assert($test_name, implode(',', $sc->get_par()), '{"a\"b","c\\\\d","e, f"}');
        $test_name = '... and mysql gets the same names back';
        $sc_my_def->reset(sql_db::MYSQL);
        $qp = new word_list($t->usr1)->load_sql_by_names($sc_my_def, $names);
        $qp_my = $db_con->mysql_prepared_par($qp->sql, $qp->name, $qp->par);
        $t->assert($test_name, array_slice($qp_my->par, -3), $names);
        // negative: a plain name is only quoted
        $test_name = 'a plain name of a list is unchanged in the quotes';
        $sc->reset(sql_db::POSTGRES);
        $sc->set_class(word::class);
        $sc->add_where(word_fields::FLD_NAME, [word_names::MATH], sql_par_type::TEXT_LIST);
        $t->assert($test_name, implode(',', $sc->get_par()), '{"' . word_names::MATH . '"}');
        // negative: only a list is split
        $test_name = 'a name that looks like a list is one value';
        $sc_my_def->reset(sql_db::MYSQL);
        $qp = $wrd->load_sql_by_name($sc_my_def, '{1,2}');
        $qp_my = $db_con->mysql_prepared_par($qp->sql, $qp->name, $qp->par);
        $t->assert($test_name, $qp_my->par, $qp->par);
        $test_name = '... so the statement keeps its name';
        $t->assert($test_name, $qp_my->name, $qp->name);

        // negative: postgres numbers the placeholders, so each value is given once
        $test_name = 'a word by name in a language has each postgres parameter once';
        $expected = implode(',', [$usr_par, $lan_par, $name_par]);
        $sc_lan->reset(sql_db::POSTGRES);
        $qp = $wrd->load_sql_by_name($sc_lan, word_names::MATH);
        $par_txt = implode(',', $qp->par);
        $t->assert($test_name, $par_txt, $expected);

        // a name in a language selects the object with a translation of this name and only if no object has one the
        // object with this name in the default language, e.g. a German user who types an English name
        // (docs/llm/dev-log/2026-12-09_language_L4d.md, follow-up)
        $t->subheader($ts . 'default name in a language');
        $wrd_fld = word_fields::FLD_NAME;
        $no_translation = sql::AND . ' ' . sql::NOT_EXISTS . ' (' . sql::SELECT . ' ';
        $test_name = 'a word by name in a language selects also the name in the default language';
        $sc_lan->reset(sql_db::POSTGRES);
        $qp = $wrd->load_sql_by_name($sc_lan, word_names::MATH);
        $t->assert_text_contains($test_name, $qp->sql, $no_translation);
        $test_name = '... but only if no word has a translation with the name of the word in the default language';
        $default_name = sql::COALESCE . '(' . sql_db::USR_TBL . '.' . $wrd_fld . ', ' . sql_db::STD_TBL . '.' . $wrd_fld . ')';
        $chk_match = sql_creator::LAN_CHK_USR_TBL . '.' . $wrd_fld . ' = ' . $default_name;
        $t->assert_text_contains($test_name, $qp->sql, $chk_match);
        $test_name = '... and that is not excluded, because the user never sees an excluded word';
        $excluded_fld = '.' . fields::FLD_EXCLUDED . ', ';
        $not_excluded = sql::COALESCE . '(' . sql_creator::LAN_CHK_DEF_TBL . $excluded_fld
            . sql_creator::LAN_CHK_STD_TBL . $excluded_fld . sql::FALSE . ') = ' . sql::FALSE;
        $t->assert_text_contains($test_name, $qp->sql, $not_excluded);
        $test_name = '... and the translation of the user wins over the standard translation';
        $lan_match = sql_creator::LAN_USR_TBL . '.' . $wrd_fld . ' ' . sql::IS_NULL . ' ' . sql::AND . ' '
            . sql_creator::LAN_OWN_TBL . '.' . $wrd_fld . ' = ';
        $t->assert_text_contains($test_name, $qp->sql, $lan_match);
        $test_name = 'a triple by name in a language selects also the name in the default language';
        $sc_lan->reset(sql_db::POSTGRES);
        $qp = $trp->load_sql_by_name($sc_lan, $trp->name());
        $t->assert_text_contains($test_name, $qp->sql, $no_translation);
        $test_name = '... and a view';
        $sc_lan->reset(sql_db::POSTGRES);
        $qp = new test_views($t)->view()->load_sql_by_name($sc_lan, word_names::MATH);
        $t->assert_text_contains($test_name, $qp->sql, $no_translation);
        // negative: the default language and a load by id have no check of the translations
        $test_name = 'a word by name in the default language has no check of the translations';
        $sc->reset(sql_db::POSTGRES);
        $qp = $wrd->load_sql_by_name($sc, word_names::MATH);
        $t->assert_text_not_contains($test_name, $qp->sql, sql::NOT_EXISTS);
        $test_name = '... and so also no check of the excluded words';
        $t->assert_text_not_contains($test_name, $qp->sql, $not_excluded);
        $test_name = '... and a word by id in a language neither';
        $sc_lan->reset(sql_db::POSTGRES);
        $qp = $wrd->load_sql_by_id($sc_lan, word_names::MATH_ID);
        $t->assert_text_not_contains($test_name, $qp->sql, sql::NOT_EXISTS);

        // a list selects the names in the language only if its statement reads the language
        $t->subheader($ts . 'reads the language');
        $test_name = 'a word statement in a language reads the language';
        $sc_lan->reset(sql_db::POSTGRES);
        $wrd->load_sql_by_id($sc_lan, word_names::MATH_ID);
        $t->assert_true($test_name, $sc_lan->reads_language());
        // negative: the default language and an object whose load is not yet prepared for a language
        $test_name = '... but not in the default language';
        $sc->reset(sql_db::POSTGRES);
        $wrd->load_sql_by_id($sc, word_names::MATH_ID);
        $t->assert_false($test_name, $sc->reads_language());
        // a source is translatable since docs/llm/dev-log/2026-12-09_language_L4a.md and its list reads the language
        // like the word list, e.g. for the sources of the phrase data of a page (L4d follow-up 2)
        $test_name = 'a source list in a language reads the language';
        $sc_lan->reset(sql_db::POSTGRES);
        new source_list($t->usr1)->load_sql_by_ids($sc_lan, [$src->id()]);
        $t->assert_true($test_name, $sc_lan->reads_language());
        $test_name = '... but a component link statement not even in a language, because it has no texts';
        $sc_lan->reset(sql_db::POSTGRES);
        $cmp_lnk->load_sql_by_id($sc_lan, $cmp_lnk->id());
        $t->assert_false($test_name, $sc_lan->reads_language());

        // one translated flag per row, because only the flag of the name is read (sandbox::log_missing_translation)
        $t->subheader($ts . 'translated flag');
        $test_name = 'a word in a language says if its name has been found in the language';
        $sc_lan->reset(sql_db::POSTGRES);
        $qp = $wrd->load_sql_by_id($sc_lan, word_names::MATH_ID);
        $t->assert_text_contains($test_name, $qp->sql, word_fields::FLD_NAME . sql_creator::FLD_EXT_TRANSLATED);
        // negative: no flag for the other texts of the row
        $test_name = '... but not for its other texts';
        $t->assert_text_not_contains($test_name, $qp->sql, word_fields::FLD_PLURAL . sql_creator::FLD_EXT_TRANSLATED);

        // one comment for the language column of every user table (docs/llm/dev-log/2026-12-09_language_L4d.md)
        $t->subheader($ts . 'comment of the language column');
        $test_name = 'the language column of the user table of a word has the comment of all user tables';
        $sc_tbl = new sql_creator(sql_db::POSTGRES);
        $tbl_sql = $wrd->sql_table($sc_tbl);
        $t->assert_text_contains($test_name, $tbl_sql, language::FLD_ID_USR_COM);
        // negative: no longer the comment of the name and no comment of a table without language column
        $test_name = '... instead of the comment of the name';
        $old_com = sql_db::USER_PREFIX . 'words.' . language::FLD_ID . " IS '" . word_fields::FLD_NAME_COM;
        $t->assert_text_not_contains($test_name, $tbl_sql, $old_com);
        $test_name = 'the user table of a component link has no language column and no comment of it';
        $sc_tbl->reset(sql_db::POSTGRES);
        $tbl_sql = $cmp_lnk->sql_table($sc_tbl);
        $t->assert_text_not_contains($test_name, $tbl_sql, language::FLD_ID_USR_COM);

        $t->subheader($ts . 'message api mapper');

        $test_name = 'the sql message mapper sets the user';
        $sql_msg = new sql_message();
        $sql_msg->api_mapper([json_fields::USER => json_decode($t->usr1->api_json(), true)], $msg);
        $t->assert($test_name, $sql_msg->usr?->name(), $t->usr1->name());
        $msg->reset();

        // negative: a json without a user leaves the sql message without a user
        $test_name = 'the sql message mapper leaves a missing user empty';
        $sql_msg = new sql_message();
        $sql_msg->api_mapper([], $msg);
        $t->assert_null($test_name, $sql_msg->usr?->name());
        $msg->reset();

        // a failed read is false and never an empty array, which would look like a read without rows
        $t->subheader($ts . 'read without connection');
        $test_name = 'a count without database connection is reported';
        $db_lost = new sql_db();
        $cnt = 0;
        $count_call = function () use ($db_lost, $msg, &$cnt) {
            $cnt = $db_lost->count(formula::class, $msg);
        };
        $t->assert_log_err($test_name, $count_call, sql_db::MSG_CONNECTION_LOST, $msg);
        // the error names who has read, because without a connection the read is mostly a code path that should
        // not read e.g. a mapper in a unit test, and the trace of the log entry points only to the log function
        $test_name = '... with the test that has read';
        $lost_txt = $msg->log_test_txt;
        $t->assert_text_contains($test_name, $lost_txt, sql_db::MSG_CALLED_BY . 'sql_tests->');
        // the file and line of each call, so that e.g. one of several calls in the same test function is found
        $test_name = '... and the place from which the test has been called';
        $t->assert_text_contains($test_name, $lost_txt, '@test_base.php:');
        // negative: the database layer itself is not named as the caller
        $test_name = '... but not with the database layer';
        $t->assert_text_not_contains($test_name, $lost_txt, 'sql_db->');
        $test_name = '... has no number';
        $t->assert_null($test_name, $cnt);
        $test_name = '... and the user is told';
        $t->assert_false($test_name, $msg->is_ok());
        $msg->reset();
        $this->mysql_row_tests($t);

        // an empty database is filled by db_check only where it is allowed
        $t->subheader($ts . 'setup of an empty database');
        $db_chk = new db_check();
        $test_name = 'an empty database is set up in dev';
        $t->assert_true($test_name, $db_chk->setup_allowed(ENV_DEV, ''));
        $test_name = '... and in prod if the setup flag is on';
        $t->assert_true($test_name, $db_chk->setup_allowed(ENV_PROD, ENV_DB_SETUP_ON));
        // negative: e.g. a prod pod with a wrong database connection must not create a new database
        $test_name = '... but not in prod without the setup flag';
        $t->assert_false($test_name, $db_chk->setup_allowed(ENV_PROD, ''));
        $test_name = '... nor in test without the setup flag';
        $t->assert_false($test_name, $db_chk->setup_allowed(ENV_UA, ENV_DB_SETUP_OFF));
        $test_name = '... nor if no environment is set';
        $t->assert_false($test_name, $db_chk->setup_allowed('', ''));
        $this->reset_allowed_tests($t);
        $this->app_user_tests($t);
        $this->db_role_tests($t);
        $this->db_cache_user_grant_tests($t);
        $this->db_role_grant_tests($t);
        // the setup switches the flag off in the environment file, so that the flag allows one setup only
        $test_name = 'the setup switches the flag of the environment file off';
        $flag_on = ENV_DB_SETUP . '=' . ENV_DB_SETUP_ON . PHP_EOL;
        $flag_off = ENV_DB_SETUP . '=' . ENV_DB_SETUP_OFF . PHP_EOL;
        $env_line = ENVIRONMENT . '=' . ENV_PROD . PHP_EOL;
        $result = $db_chk->env_lines_setup_off([$env_line, $flag_on]);
        $t->assert($test_name, $result, [$env_line, $flag_off]);
        // negative: a commented flag is no setting and stays as it is
        $test_name = '... but keeps a commented flag';
        $commented = '# ' . $flag_on;
        $result = $db_chk->env_lines_setup_off([$commented, $env_line]);
        $t->assert($test_name, $result, [$commented, $env_line]);

        $t->subheader($ts . 'setup after a failed open');
        $this->setup_after_failed_open_tests($t);

        // the lists that collect the parts of a sql statement before it is created
        $t->subheader($ts . 'add');
        $t_sql = new test_sql();

        // a field is added to the field list
        $test_name = 'field list adds a field';
        $fld_lst = new sql_field_list();
        $fld_lst->add($t_sql->field());
        $added = $fld_lst->lst[0];
        $t->assert($test_name, $added->name, word_fields::FLD_NAME);

        // a parameter field is added to the parameter field list
        $test_name = 'par field list adds a field';
        $par_fld_lst = new sql_par_field_list();
        $par_fld_lst->add($t_sql->par_field());
        $added = $par_fld_lst->lst[0];
        $t->assert($test_name, $added->name, word_fields::FLD_NAME);

        // negative: a parameter field with a name already in the list is not added again
        $test_name = 'par field list refuses a double field name';
        $par_fld_lst = new sql_par_field_list();
        $par_fld_lst->add($t_sql->par_field());
        $par_fld_lst->add($t_sql->par_field());
        $cnt = count($par_fld_lst->lst);
        $t->assert($test_name, $cnt, 1);

        // a sql call with its parameters is added to the parameter list
        $test_name = 'par list adds a sql call';
        $par_lst = new sql_par_list();
        $par_lst->add($t_sql->par());
        $cnt = count($par_lst->lst);
        $t->assert($test_name, $cnt, 1);

        // a sql creation type is added to the type list
        $test_name = 'type list adds a type';
        $sc_par_lst = new sql_type_list();
        $sc_par_lst->add(sql_type::LOG);
        $t->assert_true($test_name, $sc_par_lst->do_log());

        // negative: a type already in the list is not added again
        $test_name = 'type list refuses a double type';
        $sc_par_lst = new sql_type_list([sql_type::LOG]);
        $sc_par_lst->add(sql_type::LOG);
        $cnt = count($sc_par_lst->lst);
        $t->assert($test_name, $cnt, 1);

        // a where condition is added to the where list
        $test_name = 'where list adds a condition';
        $whr_lst = new sql_where_list();
        $whr_lst->add($t_sql->where());
        $added = $whr_lst->lst[0];
        $t->assert($test_name, $added->fld, word_fields::FLD_NAME);

        // the branches of a union reuse the placeholders e.g. $1 and $2 of postgres
        $t->subheader($ts . 'merge of a union');
        $test_name = 'a unique merge keeps one parameter per placeholder, also if two have the same value';
        $qp_branch = new sql_par(phrase::class);
        // e.g. the phrase id and the user id are both 1
        $qp_branch->par = [1, 1];
        $qp_union = new sql_par(phrase::class);
        $qp_union->merge($qp_branch, true);
        $qp_union->merge(clone $qp_branch, true);
        $t->assert($test_name, $qp_union->par, [1, 1]);
        // negative: without unique, e.g. for mysql, each branch adds its parameters
        $test_name = '... but a merge without unique adds the parameters of each branch';
        $qp_all = new sql_par(phrase::class);
        $qp_all->merge($qp_branch);
        $qp_all->merge(clone $qp_branch);
        $t->assert($test_name, $qp_all->par, [1, 1, 1, 1]);

        $t->subheader($ts . 'debug id');

        // sql_par: the debug id shows the parameters of the sql call
        $test_name = 'sql call with parameter';
        $qp = $t_sql->par_math();
        $dsp = $qp->dsp_id();
        $t->assert_text_contains($test_name, $dsp, word_names::MATH);

        // negative: a sql call without parameter shows no parameter
        $test_name = 'sql call without parameter';
        $qp = $t_sql->par();
        $dsp = $qp->dsp_id();
        $t->assert_text_not_contains($test_name, $dsp, word_names::MATH);

        // sql_par_list: the debug id shows the sql calls of the list
        $test_name = 'sql call list';
        $par_lst = $t_sql->par_list_math();
        $dsp = $par_lst->dsp_id();
        $t->assert_text_contains($test_name, $dsp, word_names::MATH);

        // negative: an empty list shows no sql call
        $test_name = 'empty sql call list';
        $par_lst = new sql_par_list();
        $dsp = $par_lst->dsp_id();
        $t->assert_text_not_contains($test_name, $dsp, word_names::MATH);

        // the writes of a list are committed once per block (sql_db::exe_block); the config has the fallback size
        $test_name = 'one more insert than the block size is written in a second transaction';
        $par_lst = new sql_par_list();
        $par_lst->lst = array_fill(0, def::FALLBACK_DB_BLOCK_INSERT + 1, $t_sql->par_list_math()->lst[0]);
        $sizes = array_map('count', $par_lst->blocks(words::INSERT, def::FALLBACK_DB_BLOCK_INSERT));
        $t->assert($test_name, $sizes, [def::FALLBACK_DB_BLOCK_INSERT, 1]);
        // negative: e.g. an import without new words starts no transaction
        $test_name = '... and an empty list none';
        $t->assert($test_name, new sql_par_list()->blocks(words::INSERT, def::FALLBACK_DB_BLOCK_INSERT), []);

        $this->type_list_info_tests($t);
        $this->type_list_extension_tests($t);
        $this->par_field_list_add_tests($t);
        $this->par_field_list_read_tests($t);
    }

    /**
     * the sql type list tells the sql creator which statement it creates
     *
     * @param test_cleanup $t the test harness used for the assertion
     */
    private function type_list_info_tests(test_cleanup $t): void
    {
        $t->subheader('unit sql type list');

        // e.g. a new field of the change log is added without change log (see change_log::add_field)
        $test_name = 'no_log';
        $result = new sql_type_list([sql_type::NO_LOG])->no_log();
        $t->assert_true($test_name, $result);

        // negative: a logged change is not written without change log
        $test_name = 'no_log of a logged change';
        $result = new sql_type_list([sql_type::LOG])->no_log();
        $t->assert_false($test_name, $result);

        // the field list of a pure insert has no id field
        $test_name = 'no_id_field';
        $result = new sql_type_list([sql_type::NO_ID_FIELD])->no_id_field();
        $t->assert_true($test_name, $result);

        // negative: a normal insert keeps the id field
        $test_name = 'no_id_field of an insert';
        $result = new sql_type_list([sql_type::INSERT])->no_id_field();
        $t->assert_false($test_name, $result);

        // only the call of the sql function with its parameters is created
        $test_name = 'is_call_only';
        $result = new sql_type_list([sql_type::CALL_AND_PAR_ONLY])->is_call_only();
        $t->assert_true($test_name, $result);

        // negative: the creation of the sql function is more than the call
        $test_name = 'is_call_only of a function';
        $result = new sql_type_list([sql_type::FUNCTION])->is_call_only();
        $t->assert_false($test_name, $result);

        // the insert type creates an insert statement
        $test_name = 'is_insert';
        $result = new sql_type_list([sql_type::INSERT])->is_insert();
        $t->assert_true($test_name, $result);

        // negative: a statement that is only part of an insert function is no insert of its own
        $test_name = 'is_insert of an insert part';
        $result = new sql_type_list([sql_type::INSERT_PART])->is_insert();
        $t->assert_false($test_name, $result);

        // the part of an insert function implies that a new row id is added
        $test_name = 'is_insert_part';
        $result = new sql_type_list([sql_type::INSERT_PART])->is_insert_part();
        $t->assert_true($test_name, $result);

        // negative: an insert of its own is no part
        $test_name = 'is_insert_part of an insert';
        $result = new sql_type_list([sql_type::INSERT])->is_insert_part();
        $t->assert_false($test_name, $result);

        // the update type creates an update statement
        $test_name = 'is_update';
        $result = new sql_type_list([sql_type::UPDATE])->is_update();
        $t->assert_true($test_name, $result);

        // negative: a statement that is only part of an update function is no update of its own
        $test_name = 'is_update of an update part';
        $result = new sql_type_list([sql_type::UPDATE_PART])->is_update();
        $t->assert_false($test_name, $result);

        // the part of an update function implies that no new row id is added
        $test_name = 'is_update_part';
        $result = new sql_type_list([sql_type::UPDATE_PART])->is_update_part();
        $t->assert_true($test_name, $result);

        // negative: an update of its own is no part
        $test_name = 'is_update_part of an update';
        $result = new sql_type_list([sql_type::UPDATE])->is_update_part();
        $t->assert_false($test_name, $result);

        // the delete type creates a delete statement
        $test_name = 'is_delete';
        $result = new sql_type_list([sql_type::DELETE])->is_delete();
        $t->assert_true($test_name, $result);

        // negative: a statement that is only part of a delete function is no delete of its own
        $test_name = 'is_delete of a delete part';
        $result = new sql_type_list([sql_type::DELETE_PART])->is_delete();
        $t->assert_false($test_name, $result);

        // the part of a delete function implies that only the old fields are used
        $test_name = 'is_delete_part';
        $result = new sql_type_list([sql_type::DELETE_PART])->is_delete_part();
        $t->assert_true($test_name, $result);

        // negative: a delete of its own is no part
        $test_name = 'is_delete_part of a delete';
        $result = new sql_type_list([sql_type::DELETE])->is_delete_part();
        $t->assert_false($test_name, $result);

        // the change log of an excluded row logs only the name before the exclusion (see sandbox::sql_update_named_and_log)
        $test_name = 'exclude_name_only';
        $result = new sql_type_list([sql_type::EXCL_NAME_ONLY])->exclude_name_only();
        $t->assert_true($test_name, $result);

        // negative: the exclusion itself does not limit the log to the name
        $test_name = 'exclude_name_only of an exclusion';
        $result = new sql_type_list([sql_type::EXCLUDE])->exclude_name_only();
        $t->assert_false($test_name, $result);

        // a list without insert, update or delete creates a select e.g. of the user row
        $test_name = 'is_select';
        $result = new sql_type_list([sql_type::USER])->is_select();
        $t->assert_true($test_name, $result);

        // negative: the update of the user row is no select
        $test_name = 'is_select of an update';
        $result = new sql_type_list([sql_type::UPDATE, sql_type::USER])->is_select();
        $t->assert_false($test_name, $result);

        // a value with only a few phrases is in the prime table
        $test_name = 'value_table_type';
        $tbl_typ = new sql_type_list([sql_type::PRIME])->value_table_type();
        $t->assert($test_name, $tbl_typ->value, sql_type::PRIME->value);

        // a value with many phrases is in the big table
        $test_name = 'value_table_type big';
        $tbl_typ = new sql_type_list([sql_type::BIG])->value_table_type();
        $t->assert($test_name, $tbl_typ->value, sql_type::BIG->value);

        // negative: without a table type the table for the most values is used
        $test_name = 'value_table_type without table type';
        $tbl_typ = new sql_type_list()->value_table_type();
        $t->assert($test_name, $tbl_typ->value, sql_type::MOST->value);

        // the table of the user rows without selecting the rows of one user
        $test_name = 'is_usr_tbl';
        $result = new sql_type_list([sql_type::USER_TBL])->is_usr_tbl();
        $t->assert_true($test_name, $result);

        // the user rows of one user are in the user table too
        $test_name = 'is_usr_tbl of the user rows';
        $result = new sql_type_list([sql_type::USER])->is_usr_tbl();
        $t->assert_true($test_name, $result);

        // negative: a public and unprotected value is in the standard table
        $test_name = 'is_usr_tbl of a standard value';
        $result = new sql_type_list([sql_type::STANDARD])->is_usr_tbl();
        $t->assert_false($test_name, $result);

        // only the rows of the given user are selected
        $test_name = 'is_usr_tbl_and_select';
        $result = new sql_type_list([sql_type::USER])->is_usr_tbl_and_select();
        $t->assert_true($test_name, $result);

        // negative: the user table without selecting the rows of one user
        $test_name = 'is_usr_tbl_and_select of the user table';
        $result = new sql_type_list([sql_type::USER_TBL])->is_usr_tbl_and_select();
        $t->assert_false($test_name, $result);

        // the values that most users see instead of the user-specific ones
        $test_name = 'is_norm';
        $result = new sql_type_list([sql_type::NORM])->is_norm();
        $t->assert_true($test_name, $result);

        // negative: the user rows are not the norm
        $test_name = 'is_norm of the user rows';
        $result = new sql_type_list([sql_type::USER])->is_norm();
        $t->assert_false($test_name, $result);

        // e.g. all rows of a short list are loaded to the cache at once
        $test_name = 'get_all';
        $result = new sql_type_list([sql_type::COMPLETE])->get_all();
        $t->assert_true($test_name, $result);

        // negative: a normal load selects only the requested rows
        $test_name = 'get_all of a normal load';
        $result = new sql_type_list()->get_all();
        $t->assert_false($test_name, $result);

        // the statement is part of another prepared sql statement
        $test_name = 'is_sub_tbl';
        $result = new sql_type_list([sql_type::SUB])->is_sub_tbl();
        $t->assert_true($test_name, $result);

        // negative: a part of a with statement is no sub statement
        $test_name = 'is_sub_tbl of a list';
        $result = new sql_type_list([sql_type::LIST])->is_sub_tbl();
        $t->assert_false($test_name, $result);

        // the statement is part of a with statement
        $test_name = 'is_list_tbl';
        $result = new sql_type_list([sql_type::LIST])->is_list_tbl();
        $t->assert_true($test_name, $result);

        // negative: a sub statement is no part of a with statement
        $test_name = 'is_list_tbl of a sub statement';
        $result = new sql_type_list([sql_type::SUB])->is_list_tbl();
        $t->assert_false($test_name, $result);

        // the values of the insert are selected
        $test_name = 'use_select_for_insert';
        $result = new sql_type_list([sql_type::SELECT_FOR_INSERT])->use_select_for_insert();
        $t->assert_true($test_name, $result);

        // negative: a normal insert has the values as parameters
        $test_name = 'use_select_for_insert of an insert';
        $result = new sql_type_list([sql_type::INSERT])->use_select_for_insert();
        $t->assert_false($test_name, $result);

        // e.g. _user_id instead of $1 in the prepared statement
        $test_name = 'use_named_par';
        $result = new sql_type_list([sql_type::NAMED_PAR])->use_named_par();
        $t->assert_true($test_name, $result);

        // negative: the placeholders are numbered by default
        $test_name = 'use_named_par by default';
        $result = new sql_type_list()->use_named_par();
        $t->assert_false($test_name, $result);

        // the sql function writes also the change log entries
        $test_name = 'incl_log';
        $result = new sql_type_list([sql_type::LOG])->incl_log();
        $t->assert_true($test_name, $result);

        // negative: a change without log has no change log entries
        $test_name = 'incl_log without log';
        $result = new sql_type_list([sql_type::NO_LOG])->incl_log();
        $t->assert_false($test_name, $result);

        // a sql function combines a list of sql statements
        $test_name = 'create_function';
        $result = new sql_type_list([sql_type::FUNCTION])->create_function();
        $t->assert_true($test_name, $result);

        // negative: a single insert needs no sql function
        $test_name = 'create_function of an insert';
        $result = new sql_type_list([sql_type::INSERT])->create_function();
        $t->assert_false($test_name, $result);

        // the row is excluded instead of deleted
        $test_name = 'exclude_sql';
        $result = new sql_type_list([sql_type::EXCLUDE])->exclude_sql();
        $t->assert_true($test_name, $result);

        // negative: a delete removes the row
        $test_name = 'exclude_sql of a delete';
        $result = new sql_type_list([sql_type::DELETE])->exclude_sql();
        $t->assert_false($test_name, $result);

        // e.g. a type has a smallint as the prime key
        $test_name = 'has_key_int_small';
        $result = new sql_type_list([sql_type::KEY_SMALL_INT])->has_key_int_small();
        $t->assert_true($test_name, $result);

        // negative: the prime key is a bigint by default
        $test_name = 'has_key_int_small by default';
        $result = new sql_type_list()->has_key_int_small();
        $t->assert_false($test_name, $result);

        // e.g. the delete of a user separates the requesting user from the deleted one
        $test_name = 'has_requesting_user';
        $result = new sql_type_list([sql_type::REQUESTING_USER])->has_requesting_user();
        $t->assert_true($test_name, $result);

        // negative: the user of the user rows is not the requesting user
        $test_name = 'has_requesting_user of the user rows';
        $result = new sql_type_list([sql_type::USER])->has_requesting_user();
        $t->assert_false($test_name, $result);

        // the standard sandbox fields e.g. share and protection are added
        $test_name = 'use_sandbox_fields';
        $result = new sql_type_list([sql_type::SANDBOX])->use_sandbox_fields();
        $t->assert_true($test_name, $result);

        // negative: without the type the sandbox fields are not added
        $test_name = 'use_sandbox_fields by default';
        $result = new sql_type_list()->use_sandbox_fields();
        $t->assert_false($test_name, $result);

        // the statement does not return the id of the created row
        $test_name = 'no_id_return';
        $result = new sql_type_list([sql_type::NO_ID_RETURN])->no_id_return();
        $t->assert_true($test_name, $result);

        // negative: a field list without the id field still returns the created id
        $test_name = 'no_id_return without id field';
        $result = new sql_type_list([sql_type::NO_ID_FIELD])->no_id_return();
        $t->assert_false($test_name, $result);

        // e.g. the delete of a user row changes the database
        $test_name = 'is_cur_not_l';
        $result = new sql_type_list([sql_type::DELETE, sql_type::USER])->is_cur_not_l();
        $t->assert_true($test_name, $result);

        // negative: the select of the norm row changes nothing
        $test_name = 'is_cur_not_l of a select';
        $result = new sql_type_list([sql_type::USER, sql_type::NORM])->is_cur_not_l();
        $t->assert_false($test_name, $result);
    }

    /**
     * the parts of the query name and the value fields that a sql type list selects
     *
     * @param test_cleanup $t the test harness used for the assertion
     */
    private function type_list_extension_tests(test_cleanup $t): void
    {
        $t->subheader('unit sql type list extension');

        // the table name extension starts with the value type and has no user indication
        $test_name = 'ext_ex_user';
        $ext = new sql_type_list([sql_type::PRIME, sql_type::USER])->ext_ex_user();
        $t->assert($test_name, $ext, '_prime');

        // negative: the user rows alone have no extension
        $test_name = 'ext_ex_user of the user rows';
        $ext = new sql_type_list([sql_type::USER])->ext_ex_user();
        $t->assert($test_name, $ext, '');

        // the query name keeps the table type but not the insert and the log
        $test_name = 'ext_query';
        $ext = new sql_type_list([sql_type::INSERT, sql_type::PRIME, sql_type::LOG])->ext_query();
        $t->assert($test_name, $ext, '_prime');

        // negative: the update of a user row with log adds nothing to the query name
        $test_name = 'ext_query of a logged user update';
        $ext = new sql_type_list([sql_type::UPDATE, sql_type::USER, sql_type::LOG])->ext_query();
        $t->assert($test_name, $ext, '');

        // the select keeps the table type but not the user indication
        $test_name = 'ext_select';
        $ext = new sql_type_list([sql_type::PRIME, sql_type::USER])->ext_select();
        $t->assert($test_name, $ext, '_prime');

        // negative: a changed reference and the norm row have no table name extension
        $test_name = 'ext_select of a reference and the norm';
        $ext = new sql_type_list([sql_type::REF, sql_type::NORM])->ext_select();
        $t->assert($test_name, $ext, '');

        // the norm row has its own table name extension
        $test_name = 'ext_norm';
        $ext = new sql_type_list([sql_type::NORM, sql_type::USER])->ext_norm();
        $t->assert($test_name, $ext, '_norm');

        // negative: the user rows are not the norm
        $test_name = 'ext_norm of the user rows';
        $ext = new sql_type_list([sql_type::USER])->ext_norm();
        $t->assert($test_name, $ext, '');

        // the query name of a logged update ends with the type and the log
        $test_name = 'ext_type';
        $ext = new sql_type_list([sql_type::UPDATE, sql_type::LOG, sql_type::USER])->ext_type();
        $t->assert($test_name, $ext, '_update_log');

        // an excluding delete has its own query name
        $test_name = 'ext_type of an exclusion';
        $ext = new sql_type_list([sql_type::DELETE, sql_type::EXCLUDE])->ext_type();
        $t->assert($test_name, $ext, '_delete_excluded');

        // negative: a select has no type extension
        $test_name = 'ext_type of a select';
        $ext = new sql_type_list([sql_type::USER])->ext_type();
        $t->assert($test_name, $ext, '');

        // e.g. word_by_name for the load of a word
        $test_name = 'ext_by';
        $ext = new sql_type_list()->ext_by();
        $t->assert($test_name, $ext, '_by_');

        // the load of all rows has no selection to name
        $test_name = 'ext_by of all rows';
        $ext = new sql_type_list([sql_type::COMPLETE])->ext_by();
        $t->assert($test_name, $ext, '_');

        // negative: an insert selects nothing
        $test_name = 'ext_by of an insert';
        $ext = new sql_type_list([sql_type::INSERT])->ext_by();
        $t->assert($test_name, $ext, '');

        // the value object matches the table of the value type
        $test_name = 'value_object';
        $val = new sql_type_list([sql_type::TEXT])->value_object($t->usr1);
        $t->assert($test_name, $val::class, value_text::class);

        // a geo point has its own value object
        $test_name = 'value_object of a geo point';
        $val = new sql_type_list([sql_type::GEO])->value_object($t->usr1);
        $t->assert($test_name, $val::class, value_geo::class);

        // negative: without value type the value is a number
        $test_name = 'value_object without value type';
        $val = new sql_type_list()->value_object($t->usr1);
        $t->assert($test_name, $val::class, value::class);

        // the user fields of a text value have no number
        $test_name = 'num_user_fields';
        $fld_names = new sql_type_list([sql_type::TEXT])->num_user_fields();
        $t->assert($test_name, $fld_names, value_db::FLD_NAMES_NUM_USR_TEXT);

        // negative: without value type the user fields include the number
        $test_name = 'num_user_fields without value type';
        $fld_names = new sql_type_list()->num_user_fields();
        $t->assert($test_name, $fld_names, value_db::FLD_NAMES_NUM_USR);

        // a text value has its text as user field
        $test_name = 'txt_user_fields';
        $fld_names = new sql_type_list([sql_type::TEXT])->txt_user_fields();
        $t->assert($test_name, $fld_names, value_db::FLD_NAMES_USR_TEXT);

        // negative: a geo point has no text field
        $test_name = 'txt_user_fields of a geo point';
        $fld_names = new sql_type_list([sql_type::GEO])->txt_user_fields();
        $t->assert($test_name, $fld_names, []);

        // a geo value has its point as user field
        $test_name = 'geo_user_fields';
        $fld_names = new sql_type_list([sql_type::GEO])->geo_user_fields();
        $t->assert($test_name, $fld_names, value_db::FLD_NAMES_USR_GEO);

        // negative: a text has no geo point field
        $test_name = 'geo_user_fields of a text';
        $fld_names = new sql_type_list([sql_type::TEXT])->geo_user_fields();
        $t->assert($test_name, $fld_names, []);
    }

    /**
     * the fields that an object adds to the parameter list of its sql statement
     *
     * @param test_cleanup $t the test harness used for the assertion
     */
    private function par_field_list_add_tests(test_cleanup $t): void
    {
        $t->subheader('unit sql par field list');
        $typ_lst = new test_types($t)->sys_log_status_list();
        $msk = new test_views($t)->view();
        $wrd = new test_words($t)->word();
        $wrd_db = new test_words($t)->word();
        $wrd_pi = new test_words($t)->word_pi();
        $wrd_fill = new test_words($t)->word_filled();
        // the status of a system log entry with its id and its name as the update of the entry adds it
        $fvt_lst = new sql_par_field_list();
        $fvt_lst->add_type_field(sys_log_status::FLD_ID, sys_log_status::FLD_NAME, sys_log_statuum::OPEN_ID, null, $typ_lst);
        $fld = $fvt_lst->lst[0];
        $fld_lst = new sql_par_field_list();
        $fld_lst->add_field(word_fields::FLD_NAME, word_names::MATH, sql_par_type::TEXT);
        $fld_lst->add_field(word_fields::FLD_ID, word_names::MATH_ID, sql_par_type::INT);

        // a type field is split into the name for the change log and the id for the database
        $test_name = 'add_with_split';
        $fvt_split_list = new sql_par_field_list();
        $fvt_split_list->add_with_split($fld);
        $names = $fvt_split_list->names();
        $t->assert($test_name, $names, [sys_log_status::FLD_NAME, sys_log_status::FLD_ID]);

        // negative: a type that is neither set now nor has been set before adds nothing
        $test_name = 'add_with_split of an unset type';
        $par_fld_lst = new sql_par_field_list();
        $par_fld_lst->add_type_field(sys_log_status::FLD_ID, sys_log_status::FLD_NAME, null, null, $typ_lst);
        $fld_unset = $par_fld_lst->lst[0];
        $fvt_split_list = new sql_par_field_list();
        $fvt_split_list->add_with_split($fld_unset);
        $result = $fvt_split_list->is_empty();
        $t->assert_true($test_name, $result);

        // the id part of a type field is the id that the database row links to
        $test_name = 'add_id_part';
        $fvt_insert_list = new sql_par_field_list();
        $fvt_insert_list->add_id_part($fld);
        $sta_id = $fvt_insert_list->get_value(sys_log_status::FLD_ID);
        $t->assert_same($test_name, $sta_id, sys_log_statuum::OPEN_ID);

        // negative: a missing link adds no field
        $test_name = 'add_id_part of null';
        $fvt_insert_list = new sql_par_field_list();
        $fvt_insert_list->add_id_part(null);
        $result = $fvt_insert_list->is_empty();
        $t->assert_true($test_name, $result);

        // the name part of a type field is the name that the change log shows
        $test_name = 'add_name_part';
        $par_fld_lst = new sql_par_field_list();
        $par_fld_lst->add_name_part($fld);
        $sta_name = $par_fld_lst->get_value(sys_log_status::FLD_NAME);
        $t->assert($test_name, $sta_name, sys_log_statuum::OPEN_NAME);

        // negative: the name part does not write the id field
        $test_name = 'add_name_part without the id';
        $par_fld_lst = new sql_par_field_list();
        $par_fld_lst->add_name_part($fld);
        $result = $par_fld_lst->has_name(sys_log_status::FLD_ID);
        $t->assert_false($test_name, $result);

        // the fields of another list are added
        $test_name = 'add_list';
        $par_fld_lst = new sql_par_field_list();
        $par_fld_lst->add_list($fld_lst);
        $names = $par_fld_lst->names();
        $t->assert($test_name, $names, [word_fields::FLD_NAME, word_fields::FLD_ID]);

        // negative: a field that is already in the list is not replaced
        $test_name = 'add_list of a field already in the list';
        $par_fld_lst = new sql_par_field_list();
        $par_fld_lst->add_field(word_fields::FLD_NAME, word_names::PI, sql_par_type::TEXT);
        $par_fld_lst->add_list($fld_lst);
        $wrd_name = $par_fld_lst->get_value(word_fields::FLD_NAME);
        $t->assert($test_name, $wrd_name, word_names::PI);

        // the requests of two sessions written at the same time are added to the database value
        $test_name = 'add_increment';
        $par_fld_lst = new sql_par_field_list();
        $par_fld_lst->add_increment(user_log::FLD_REQUESTS, 1, sql_field_type::INT);
        $fld_req = $par_fld_lst->lst[0];
        $t->assert_true($test_name, $fld_req->increment);

        // negative: a field that is already in the list still replaces the database value
        $test_name = 'add_increment of a field already in the list';
        $par_fld_lst = new sql_par_field_list();
        $par_fld_lst->add_field(user_log::FLD_REQUESTS, 1, sql_field_type::INT);
        $par_fld_lst->add_increment(user_log::FLD_REQUESTS, 1, sql_field_type::INT);
        $fld_req = $par_fld_lst->lst[0];
        $t->assert_false($test_name, $fld_req->increment);

        // the link to a view is logged with the name of the view
        $test_name = 'add_link_field';
        $par_fld_lst = new sql_par_field_list();
        $par_fld_lst->add_link_field(fields::FLD_VIEW, view_fields::FLD_NAME, $msk, null);
        $msk_name = $par_fld_lst->get_value(fields::FLD_VIEW);
        $t->assert($test_name, $msk_name, views::START_NAME);

        // negative: a removed link has no new view name
        $test_name = 'add_link_field of a removed view';
        $par_fld_lst = new sql_par_field_list();
        $par_fld_lst->add_link_field(fields::FLD_VIEW, view_fields::FLD_NAME, null, $msk);
        $msk_name = $par_fld_lst->get_value(fields::FLD_VIEW);
        $t->assert_null($test_name, $msk_name);

        // the status of a system log entry is logged with the name of the status
        $test_name = 'add_type_field';
        $par_fld_lst = new sql_par_field_list();
        $par_fld_lst->add_type_field(sys_log_status::FLD_ID, sys_log_status::FLD_NAME, sys_log_statuum::OPEN_ID, null, $typ_lst);
        $sta_name = $par_fld_lst->get_value(sys_log_status::FLD_ID);
        $t->assert($test_name, $sta_name, sys_log_statuum::OPEN_NAME);

        // negative: a removed status has no new name
        $test_name = 'add_type_field of a removed status';
        $par_fld_lst = new sql_par_field_list();
        $par_fld_lst->add_type_field(sys_log_status::FLD_ID, sys_log_status::FLD_NAME, null, sys_log_statuum::OPEN_ID, $typ_lst);
        $sta_name = $par_fld_lst->get_value(sys_log_status::FLD_ID);
        $t->assert_null($test_name, $sta_name);

        // the update of a word selects the row by the id and the user
        $test_name = 'add_id_and_user';
        $par_fld_lst = new sql_par_field_list();
        $par_fld_lst->add_id_and_user($wrd);
        $names = $par_fld_lst->names();
        $t->assert($test_name, $names, [word_fields::FLD_ID, user_db::FLD_ID]);

        // negative: a second call adds neither the id nor the user again
        $test_name = 'add_id_and_user twice';
        $par_fld_lst = new sql_par_field_list();
        $par_fld_lst->add_id_and_user($wrd);
        $par_fld_lst->add_id_and_user($wrd);
        $names = $par_fld_lst->names();
        $t->assert($test_name, $names, [word_fields::FLD_ID, user_db::FLD_ID]);

        // a renamed word writes the new name (without the field of the change log, which the save adds)
        $test_name = 'add_name_and_description';
        $par_fld_lst = new sql_par_field_list();
        $par_fld_lst->add_name_and_description($wrd_pi, $wrd_db, false, change_tables::WORD_ID);
        $wrd_name = $par_fld_lst->get_value(word_fields::FLD_NAME);
        $t->assert($test_name, $wrd_name, word_names::PI);

        // negative: an unchanged word writes neither the name nor the description
        $test_name = 'add_name_and_description of an unchanged word';
        $par_fld_lst = new sql_par_field_list();
        $par_fld_lst->add_name_and_description($wrd, $wrd_db, false, change_tables::WORD_ID);
        $result = $par_fld_lst->is_empty();
        $t->assert_true($test_name, $result);

        // a plural that the database row does not have yet is written
        $test_name = 'add_plural';
        $par_fld_lst = new sql_par_field_list();
        $par_fld_lst->add_plural($wrd_fill, $wrd_db, false, change_tables::WORD_ID);
        $plural = $par_fld_lst->get_value(word_fields::FLD_PLURAL);
        $t->assert($test_name, $plural, word_names::MATH_PLURAL);

        // negative: an unchanged plural is not written
        $test_name = 'add_plural of an unchanged word';
        $par_fld_lst = new sql_par_field_list();
        $par_fld_lst->add_plural($wrd, $wrd_db, false, change_tables::WORD_ID);
        $result = $par_fld_lst->is_empty();
        $t->assert_true($test_name, $result);
    }

    /**
     * the parts of the parameter list that the sql creator reads e.g. for the call of a sql function
     *
     * @param test_cleanup $t the test harness used for the assertion
     */
    private function par_field_list_read_tests(test_cleanup $t): void
    {
        $t->subheader('unit sql par field list read');
        $sc = new sql_creator();
        $sc_my = new sql_creator(sql_db::MYSQL);
        $typ_lst = new test_types($t)->sys_log_status_list();
        $msk = new test_views($t)->view();
        // the status of a system log entry that is set for the first time
        $fvt_lst = new sql_par_field_list();
        $fvt_lst->add_type_field(sys_log_status::FLD_ID, sys_log_status::FLD_NAME, sys_log_statuum::OPEN_ID, null, $typ_lst);
        $fld_lst = new sql_par_field_list();
        $fld_lst->add_field(word_fields::FLD_NAME, word_names::MATH, sql_par_type::TEXT);
        $fld_lst->add_field(word_fields::FLD_ID, word_names::MATH_ID, sql_par_type::INT);

        // e.g. only the fields that are neither logged nor part of the key are written to the user row
        $test_name = 'get_intersect';
        $par_fld_lst = $fld_lst->get_intersect([word_fields::FLD_NAME]);
        $names = $par_fld_lst->names();
        $t->assert($test_name, $names, [word_fields::FLD_NAME]);

        // negative: a name that is not in the list selects nothing
        $test_name = 'get_intersect without match';
        $par_fld_lst = $fld_lst->get_intersect([fields::FLD_DESCRIPTION]);
        $result = $par_fld_lst->is_empty();
        $t->assert_true($test_name, $result);

        // the change log of a removed status shows the name of the status before
        $test_name = 'get_old';
        $par_fld_lst = new sql_par_field_list();
        $par_fld_lst->add_type_field(sys_log_status::FLD_ID, sys_log_status::FLD_NAME, null, sys_log_statuum::OPEN_ID, $typ_lst);
        $sta_name = $par_fld_lst->get_old(sys_log_status::FLD_ID);
        $t->assert($test_name, $sta_name, sys_log_statuum::OPEN_NAME);

        // negative: a status that is set for the first time has no name before
        $test_name = 'get_old of a new status';
        $sta_name = $fvt_lst->get_old(sys_log_status::FLD_ID);
        $t->assert_null($test_name, $sta_name);

        // negative: a field that is not in the list has no old value, even if another field has one
        $test_name = 'get_old of a field that is not in the list';
        $par_fld_lst = new sql_par_field_list();
        $par_fld_lst->add_type_field(sys_log_status::FLD_ID, sys_log_status::FLD_NAME, null, sys_log_statuum::OPEN_ID, $typ_lst);
        $sta_name = $par_fld_lst->get_old(word_fields::FLD_NAME);
        $t->assert_null($test_name, $sta_name);

        // the change log of a removed status keeps the id of the status before
        $test_name = 'get_old_id';
        $par_fld_lst = new sql_par_field_list();
        $par_fld_lst->add_type_field(sys_log_status::FLD_ID, sys_log_status::FLD_NAME, null, sys_log_statuum::OPEN_ID, $typ_lst);
        $sta_id = $par_fld_lst->get_old_id(sys_log_status::FLD_ID);
        $t->assert_same($test_name, $sta_id, sys_log_statuum::OPEN_ID);

        // negative: a status that is set for the first time has no id before
        $test_name = 'get_old_id of a new status';
        $sta_id = $fvt_lst->get_old_id(sys_log_status::FLD_ID);
        $t->assert_null($test_name, $sta_id);

        // the change log names the status field as the user sees it
        $test_name = 'get_par_name';
        $par_name = $fvt_lst->get_par_name(sys_log_status::FLD_ID);
        $t->assert($test_name, $par_name, sys_log_status::FLD_NAME);

        // negative: a field without link has no name of its own for the change log
        $test_name = 'get_par_name without link';
        $par_name = $fld_lst->get_par_name(word_fields::FLD_NAME);
        $t->assert($test_name, $par_name, '');

        // the type of the field selects the type of the sql parameter
        $test_name = 'get_type';
        $par_typ = $fld_lst->get_type(word_fields::FLD_NAME);
        $t->assert($test_name, $par_typ->value, sql_par_type::TEXT->value);

        // negative: the id of the word is no text
        $test_name = 'get_type of an id';
        $par_typ = $fld_lst->get_type(word_fields::FLD_ID);
        $t->assert($test_name, $par_typ->value, sql_par_type::INT->value);

        // a type is linked by a small int id
        $test_name = 'get_type_id';
        $par_typ = $fvt_lst->get_type_id(sys_log_status::FLD_ID);
        $t->assert($test_name, $par_typ->value, sql_par_type::INT_SMALL->value);

        // negative: a view is linked by a normal int id
        $test_name = 'get_type_id of a view link';
        $par_fld_lst = new sql_par_field_list();
        $par_fld_lst->add_link_field(fields::FLD_VIEW, view_fields::FLD_NAME, $msk, null);
        $par_typ = $par_fld_lst->get_type_id(fields::FLD_VIEW);
        $t->assert($test_name, $par_typ->value, sql_par_type::INT->value);

        // negative: a field without link has no type of an id
        $test_name = 'get_type_id of a field without link';
        $par_typ = $fld_lst->get_type_id(word_fields::FLD_NAME);
        $t->assert_null($test_name, $par_typ);

        // the user and the last update alone need no update of the database row
        $test_name = 'is_empty_except_id_and_internal_fields';
        $par_fld_lst = new sql_par_field_list();
        $par_fld_lst->add_field(user_db::FLD_ID, $t->usr1->id(), sql_par_type::INT);
        $par_fld_lst->add_field(fields::FLD_LAST_UPDATE, sql::NOW, sql_par_type::TIME);
        $result = $par_fld_lst->is_empty_except_id_and_internal_fields();
        $t->assert_true($test_name, $result);

        // negative: a changed name needs an update
        $test_name = 'is_empty_except_id_and_internal_fields of a name';
        $par_fld_lst = new sql_par_field_list();
        $par_fld_lst->add_field(user_db::FLD_ID, $t->usr1->id(), sql_par_type::INT);
        $par_fld_lst->add_field(word_fields::FLD_NAME, word_names::MATH, sql_par_type::TEXT);
        $result = $par_fld_lst->is_empty_except_id_and_internal_fields();
        $t->assert_false($test_name, $result);

        // the sample call of a sql function for testing quotes the text and casts each value for postgres
        $test_name = 'par_sql';
        $expected = "'" . word_names::MATH . "'::text, " . word_names::MATH_ID . '::bigint';
        $par_sql = $fld_lst->par_sql($sc);
        $t->assert($test_name, $par_sql, $expected);

        // negative: mysql has no type cast
        $test_name = 'par_sql of mysql';
        $expected = "'" . word_names::MATH . "', " . word_names::MATH_ID;
        $par_sql = $fld_lst->par_sql($sc_my);
        $t->assert($test_name, $par_sql, $expected);

        // the types of the parameters of the prepared postgres call of a sql function
        $test_name = 'par_types';
        $par_types = $fld_lst->par_types($sc);
        $t->assert($test_name, $par_types, 'text, bigint');

        // negative: a call without parameter has no type
        $test_name = 'par_types without parameter';
        $par_types = new sql_par_field_list()->par_types($sc);
        $t->assert($test_name, $par_types, '');

        // postgres numbers the placeholders of the prepared call
        $test_name = 'par_vars';
        $par_vars = $fld_lst->par_vars($sc);
        $t->assert($test_name, $par_vars, '$1, $2');

        // negative: mysql uses a question mark for each parameter
        $test_name = 'par_vars of mysql';
        $par_vars = $fld_lst->par_vars($sc_my);
        $t->assert($test_name, $par_vars, '?, ?');

        // the parameters of a sql function are named by the field with an underscore
        $test_name = 'sql_par_names';
        $expected = '_' . word_fields::FLD_NAME . ' text, _' . word_fields::FLD_ID . ' bigint';
        $par_names = $fld_lst->sql_par_names($sc);
        $t->assert($test_name, $par_names, $expected);

        // negative: a sql function without parameter has no parameter names
        $test_name = 'sql_par_names without parameter';
        $par_names = new sql_par_field_list()->sql_par_names($sc);
        $t->assert($test_name, $par_names, '');

        // the parameter fields are used as the fields of the sql statement
        $test_name = 'sql_field_list';
        $sql_fld_lst = $fld_lst->sql_field_list();
        $names = $sql_fld_lst->names();
        $t->assert($test_name, $names, [word_fields::FLD_NAME, word_fields::FLD_ID]);

        // negative: an empty parameter list has no fields
        $test_name = 'sql_field_list without parameter';
        $sql_fld_lst = new sql_par_field_list()->sql_field_list();
        $names = $sql_fld_lst->names();
        $t->assert($test_name, $names, []);
    }

    /**
     * a mariadb read without a row has the same result as with postgres, e.g. the check for the config table of an
     * empty database, with which each setup starts
     *
     * @param test_cleanup $t the test harness used for the assertion
     */
    private function mysql_row_tests(test_cleanup $t): void
    {
        $msg = new user_message($t->usr1);
        $test_name = 'a mariadb read returns the row';
        $row = $this->mysql_stub([true])->get1_internal(self::SQL_ANY_ROW, $msg);
        $t->assert($test_name, $row, [true]);
        $test_name = '... an empty array if no row is found';
        $row = $this->mysql_stub(null)->get1_internal(self::SQL_ANY_ROW, $msg);
        $t->assert($test_name, $row, []);
        $test_name = '... which is no error';
        $t->assert_true($test_name, $msg->is_ok());
        // negative: a failed read must not look like a read without a row
        $test_name = '... but false if the read has failed';
        $row = $this->mysql_stub(false)->get1_internal(self::SQL_ANY_ROW, $msg);
        $t->assert_false($test_name, $row);
    }

    /**
     * @param array|false|null $row the answer of the mysqli driver: null for no row and false for a failed read
     * @return sql_db a mariadb connection without database
     */
    private function mysql_stub(array|false|null $row): sql_db
    {
        $con = new class($row) extends sql_db {
            function __construct(private readonly array|false|null $row)
            {
                parent::__construct();
            }

            function exe(
                string $sql,
                string $sql_name = '',
                array  $sql_array = array(),
                string $sql_call = '',
                string $sql_call_name = '',
                int    $log_level = sys_log_levels::ERROR_ID,
                string $debug_txt = ''
            ): mysqli_result
            {
                return new class($this->row) extends mysqli_result {
                    // without the parent, which needs a database connection
                    function __construct(private readonly array|false|null $row)
                    {
                    }

                    function fetch_array(int $mode = MYSQLI_BOTH): array|false|null
                    {
                        return $this->row;
                    }
                };
            }
        };
        $con->db_type = sql_db::MYSQL;
        $con->mysql = true; // any value but null is an open connection
        return $con;
    }

    /**
     * a failed open of a web request never creates the database, and the setup, which starts with dropping all tables,
     * is refused for a database with a config table, so that e.g. a postgres restart never deletes the user data
     *
     * @param test_cleanup $t the test harness used for the assertion
     */
    private function setup_after_failed_open_tests(test_cleanup $t): void
    {
        $db_con = new sql_db();
        $test_name = 'a script may create the database after a failed open';
        $t->assert_true($test_name, $db_con->setup_on_failed_open(sql_db::SAPI_CLI));
        // negative: e.g. a web request during a postgres restart never reaches the setup
        $test_name = '... but not a web request';
        $t->assert_false($test_name, $db_con->setup_on_failed_open(self::SAPI_APACHE));
        $test_name = '... nor an api request of php-fpm';
        $t->assert_false($test_name, $db_con->setup_on_failed_open(self::SAPI_FPM));

        // negative: a database with a config table may hold user data
        $test_name = 'the setup of a database with a config table is refused';
        $con_cfg = $this->setup_stub(true);
        $setup_msg = new user_message($t->usr1);
        $result = $this->setup_db_stubbed($con_cfg, $setup_msg);
        $t->assert_false($test_name, $result === true);
        $test_name = '... without dropping a table';
        $t->assert($test_name, $con_cfg->resets, 0);
        $test_name = '... and the user is told';
        $t->assert_false($test_name, $setup_msg->is_ok());
        $test_name = '... and a repeated log text is still not written again';
        $t->assert_contains($test_name, $con_cfg->log_texts, self::LOG_TEXT);
        $test_name = 'the setup of a database without config table starts with the reset';
        $con_empty = $this->setup_stub(false);
        $this->setup_db_stubbed($con_empty, new user_message($t->usr1));
        $t->assert($test_name, $con_empty->resets, 1);
        $test_name = '... and the new database gets each log text again';
        $t->assert($test_name, $con_empty->log_texts, []);
        // negative: e.g. a page call during an install would else drop the tables that the install has just created
        $test_name = '... but not while another process sets up the database';
        $con_running = $this->setup_stub(false, true);
        $setup_msg = new user_message($t->usr1);
        $this->setup_db_stubbed($con_running, $setup_msg);
        $t->assert($test_name, $con_running->resets, 0);
        $test_name = '... which the user is told';
        $t->assert_text_contains($test_name, $setup_msg->all_message_text(), msg_id::DB_SETUP_RUNNING->value);

        // e.g. a config table dropped by mistake would else delete the user data of all other tables
        $test_name = 'the setup of a database with tables, but without config table, is refused in prod';
        $con_tables = $this->setup_stub(false, false, true);
        $setup_msg = new user_message($t->usr1);
        $this->setup_db_stubbed($con_tables, $setup_msg, ENV_PROD);
        $t->assert($test_name, $con_tables->resets, 0);
        $test_name = '... which the user is told';
        $t->assert_text_contains($test_name, $setup_msg->all_message_text(), msg_id::DB_SETUP_REFUSED->value);
        $test_name = '... and in test';
        $this->setup_db_stubbed($con_tables, new user_message($t->usr1), ENV_UA);
        $t->assert($test_name, $con_tables->resets, 0);
        $test_name = '... and if no environment is set';
        $this->setup_db_stubbed($con_tables, new user_message($t->usr1), '');
        $t->assert($test_name, $con_tables->resets, 0);
        $test_name = '... but not in dev';
        $this->setup_db_stubbed($con_tables, new user_message($t->usr1));
        $t->assert($test_name, $con_tables->resets, 1);
        $test_name = 'a database without any table is set up in prod';
        $con_new = $this->setup_stub(false);
        $this->setup_db_stubbed($con_new, new user_message($t->usr1), ENV_PROD);
        $t->assert($test_name, $con_new->resets, 1);
    }

    /**
     * a reset deletes all data, so it is only possible if the .env and the database are of a development pod,
     * and the scripts that write test rows never run on a prod pod
     *
     * @param test_cleanup $t the test harness used for the assertion
     */
    private function reset_allowed_tests(test_cleanup $t): void
    {
        $db_chk = new db_check();
        $test_name = 'a database reset is allowed if the .env and the database are of dev';
        $t->assert_true($test_name, $db_chk->reset_allowed(ENV_DEV, ENV_DEV));
        // negative: e.g. a wrong ENV in the .env of a prod pod
        $test_name = '... but not if only the .env is of dev';
        $t->assert_false($test_name, $db_chk->reset_allowed(ENV_DEV, ENV_PROD));
        $test_name = '... nor if only the database is of dev';
        $t->assert_false($test_name, $db_chk->reset_allowed(ENV_PROD, ENV_DEV));
        $test_name = '... nor in prod, in test, without environment or in an unknown one';
        $allowed = array_filter([ENV_PROD, ENV_UA, '', self::ENV_UNKNOWN],
            fn(string $env) => $db_chk->reset_allowed($env, $env));
        $t->assert($test_name, $allowed, []);

        $test_name = 'the check before a reset reads the environment of the database';
        $msg = new user_message($t->usr1);
        $t->assert_true($test_name, $this->check_reset_stubbed(ENV_DEV, ENV_DEV, $msg));
        $test_name = '... and reports nothing if the reset is allowed';
        $t->assert_true($test_name, $msg->is_ok());
        $test_name = '... but refuses the reset of a test database';
        $t->assert_false($test_name, $this->check_reset_stubbed(ENV_DEV, ENV_UA, $msg));
        $test_name = '... which the user is told';
        $t->assert_text_contains($test_name, $msg->all_message_text(), msg_id::DB_RESET_REFUSED->value);
        $msg->reset();
        $test_name = '... and of a dev database with the .env of prod';
        $t->assert_false($test_name, $this->check_reset_stubbed(ENV_PROD, ENV_DEV, $msg));
        $msg->reset();
        // negative: after a failed read the environment of the database is only assumed
        $test_name = '... and after a failed read';
        $t->assert_false($test_name, $this->check_reset_stubbed(ENV_DEV, ENV_DEV, $msg, self::READ_FAILED));
        $test_name = '... with the reason of the failed read';
        $t->assert_text_contains($test_name, $msg->all_message_text(), self::READ_FAILED);
        $msg->reset();

        $test_name = 'a postgres database with a table is not empty';
        $con = $this->any_table_stub(sql_db::POSTGRES, [true]);
        $t->assert_true($test_name, $con->has_any_table($msg));
        $test_name = '... which is read from the catalog, that also lists the tables without rights';
        $t->assert($test_name, $con->sql, self::SQL_ANY_TABLE);
        $test_name = '... and without a table it is empty';
        $t->assert_false($test_name, $this->any_table_stub(sql_db::POSTGRES, [])->has_any_table($msg));
        // negative: a failed read must not look like an empty database
        $test_name = '... but not after a failed read';
        $t->assert_true($test_name, $this->any_table_stub(sql_db::POSTGRES, false)->has_any_table($msg));
        $test_name = 'a mariadb database with a table is not empty';
        $con = $this->any_table_stub(sql_db::MYSQL, [true]);
        $t->assert_true($test_name, $con->has_any_table($msg));
        $test_name = '... which is read only for the database of the pod';
        $sql_mysql = self::SQL_ANY_TABLE_MYSQL . "'" . SQL_DB_NAME_MYSQL . "';";
        $t->assert($test_name, $con->sql, $sql_mysql);
        $test_name = '... and without a table it is empty';
        $t->assert_false($test_name, $this->any_table_stub(sql_db::MYSQL, [])->has_any_table($msg));

        $this->test_script_tests($t);
    }

    /**
     * the tests that write test rows run in dev and on a test or prod pod only once in the initial install
     *
     * @param test_cleanup $t the test harness used for the assertion
     */
    private function test_script_tests(test_cleanup $t): void
    {
        $test_name = 'the test scripts run in dev';
        $t->assert_true($test_name, test_app::is_allowed(test_app::ALL_TESTS, ENV_DEV));
        foreach ([ENV_UA, ENV_PROD] as $env) {
            // negative: e.g. test.php would else write test rows to the user data
            $test_name = '... but not if they are started by hand in ' . $env;
            $t->assert_false($test_name, test_app::is_allowed(test_app::ALL_TESTS, $env));
            $test_name = '... where the initial install starts them';
            $t->assert_true($test_name, test_app::is_allowed(test_app::ALL_TESTS, $env, self::INSTALL_ID));
            $test_name = '... but no script that is not part of the install';
            $t->assert_false($test_name, test_app::is_allowed(self::SCRIPT_SELECTED_TESTS, $env, self::INSTALL_ID));
            $test_name = '... and the setup, the check of the installation and the unit tests always run';
            $refused = array_filter(test_app::LIVE_SCRIPTS,
                fn(string $script) => !test_app::is_allowed($script, $env));
            $t->assert($test_name, $refused, []);
        }
        $test_name = 'the initial install runs the full load in test';
        $t->assert_true($test_name, test_app::is_allowed(test_app::FULL_LOAD, ENV_UA, self::INSTALL_ID));
        // negative: its sample data would stay in the database
        $test_name = '... but not in prod';
        $t->assert_false($test_name, test_app::is_allowed(test_app::FULL_LOAD, ENV_PROD, self::INSTALL_ID));
        $test_name = 'without environment or in an unknown one no test writes test rows';
        $allowed = array_filter(['', self::ENV_UNKNOWN],
            fn(string $env) => test_app::is_allowed(test_app::ALL_TESTS, $env, self::INSTALL_ID));
        $t->assert($test_name, $allowed, []);

        // e.g. a script that starts like a page would else change the database of a live pod
        $test_name = 'no script of the test folder starts without test_app, which refuses it on a live pod';
        $scripts = array_map('file_get_contents', glob(test_paths::SCRIPTS . '*.php'));
        $t->assert_true($test_name, $scripts != [] and preg_grep(self::START_NO_CHECK_PATTERN, $scripts) == []);
        // negative: a start like a page is found
        $test_name = '... but a script that starts like a page is found';
        $t->assert($test_name, preg_match(self::START_NO_CHECK_PATTERN, self::SAMPLE_START_NO_CHECK) === 1, true);

        $test_name = 'the first install saves its id before the tests';
        $t->assert_true($test_name, $this->claim_stubbed(self::INSTALL_ID, '', self::INSTALL_ID));
        $test_name = '... also if the config table of a new pod has no row for it';
        $t->assert_true($test_name, $this->claim_stubbed(self::INSTALL_ID, null, self::INSTALL_ID));
        $test_name = '... so that its next test script also runs';
        $t->assert_true($test_name, $this->claim_stubbed(self::INSTALL_ID, self::INSTALL_ID));
        // negative: e.g. the id set by hand on a live pod
        $test_name = '... but not the tests of another install';
        $t->assert_false($test_name, $this->claim_stubbed(self::INSTALL_ID_OTHER, self::INSTALL_ID));
        $test_name = '... nor a start by hand without id';
        $t->assert_false($test_name, $this->claim_stubbed('', ''));
        $test_name = '... nor the first install if its id cannot be saved';
        $t->assert_false($test_name, $this->claim_stubbed(self::INSTALL_ID, '', ''));
        $test_name = '... nor after a failed read';
        $t->assert_false($test_name, $this->claim_stubbed(self::INSTALL_ID, self::INSTALL_ID, '', self::READ_FAILED));
    }

    /**
     * a request starts with the read user, a script with the admin user and a write uses the user of the pod
     *
     * @param test_cleanup $t the test harness used for the assertion
     */
    private function db_role_tests(test_cleanup $t): void
    {
        $t->subheader('unit sql users with less and with more rights');
        $con = new sql_db();
        $test_name = 'a page request starts with the right to read';
        $t->assert($test_name, $con->role_at_start(self::SAPI_APACHE), sql_db::ROLE_READ);
        $test_name = '... and a script e.g. the job runner with the rights of an admin';
        $t->assert($test_name, $con->role_at_start(sql_db::SAPI_CLI), sql_db::ROLE_ADMIN);

        $test_name = 'the read user is used if it has a password';
        $usr = $con->role_user(sql_db::ROLE_READ, SQL_DB_APP_USER, self::DUMMY_PW, '');
        $t->assert($test_name, $usr, SQL_DB_READ_USER);
        $test_name = '... and the admin user too';
        $usr = $con->role_user(sql_db::ROLE_ADMIN, SQL_DB_APP_USER, '', self::DUMMY_PW);
        $t->assert($test_name, $usr, SQL_DB_POD_ADMIN_USER);
        $test_name = '... and the cache user';
        $usr = $con->role_user(sql_db::ROLE_CACHE, SQL_DB_APP_USER, '', '', self::DUMMY_PW);
        $t->assert($test_name, $usr, SQL_DB_CACHE_USER);
        $test_name = '... but a write uses the user of the pod';
        $usr = $con->role_user(sql_db::ROLE_WRITE, SQL_DB_APP_USER, self::DUMMY_PW, self::DUMMY_PW, self::DUMMY_PW);
        $t->assert($test_name, $usr, SQL_DB_APP_USER);
        // negative: without passwords or as the setup user there is only one user
        foreach (sql_db::ROLE_ORDER as $role) {
            $test_name = 'without password the role ' . $role . ' uses the user of the pod';
            $t->assert($test_name, $con->role_user($role, SQL_DB_APP_USER, '', '', ''), SQL_DB_APP_USER);
            $test_name = '... and the setup user is kept';
            $usr = $con->role_user($role, self::OTHER_DB_USER, self::DUMMY_PW, self::DUMMY_PW, self::DUMMY_PW);
            $t->assert($test_name, $usr, self::OTHER_DB_USER);
        }
        $test_name = 'a connection with the rights to write is not the cache user';
        $t->assert_false($test_name, $con->is_cache_user());

        foreach (self::SQL_READ as $sql) {
            $test_name = 'the read user can execute ' . $sql;
            $t->assert_true($test_name, $con->is_read_sql($sql));
        }
        // negative: each other statement needs the write user
        foreach (self::SQL_WRITE as $sql) {
            $test_name = 'the write user is needed for "' . $sql . '"';
            $t->assert_false($test_name, $con->is_read_sql($sql));
        }
    }

    /**
     * the rights of the cache user of the pod
     *
     * @param test_cleanup $t the test harness used for the assertion
     */
    private function db_cache_user_grant_tests(test_cleanup $t): void
    {
        $t->subheader('unit sql rights of the cache user');
        $sql = new sql_db()->sql_grants(self::APP_USER, self::APP_DB, files::DB_GRANTS_CACHE_FILE);
        $test_name = 'the cache user has only the rights that a cached page without login needs';
        preg_match_all(self::SQL_CACHE_GRANT, $sql, $matches);
        $t->assert($test_name, $matches[1], self::CACHE_RIGHTS);
        $test_name = '... and reads all fields of these pages, but never the page of a user or of an unknown user';
        $sql_view = 'AS SELECT ' . implode(', ', [db_cache_page::FLD_ID, ...db_cache_page::FLD_NAMES])
            . ' FROM public.db_cache_pages WHERE ' . user_db::FLD_ID . ' = ' . db_cache_page::NO_LOGIN . ';';
        $t->assert_text_contains($test_name, preg_replace('/\s+/', ' ', $sql), $sql_view);
        $test_name = '... also not with a function in the where condition';
        $t->assert_text_contains($test_name, $sql, 'security_barrier');
        $test_name = '... and all names are replaced';
        $t->assert_text_not_contains($test_name, $sql, '{');
    }

    /**
     * the rights of the read and the admin user of the pod
     *
     * @param test_cleanup $t the test harness used for the assertion
     */
    private function db_role_grant_tests(test_cleanup $t): void
    {
        $t->subheader('unit sql rights of the users with less and with more rights');
        $con = new sql_db();
        $test_name = 'the rights are only set for the users with a password';
        $t->assert($test_name, $con->grant_files('', '', ''), [files::DB_GRANTS_FILE]);
        $all_files = [files::DB_GRANTS_FILE, files::DB_GRANTS_CACHE_FILE, files::DB_GRANTS_READ_FILE,
            files::DB_GRANTS_ADMIN_FILE];
        $t->assert($test_name, $con->grant_files(self::DUMMY_PW, self::DUMMY_PW, self::DUMMY_PW), $all_files);

        // e.g. a new field of a user is either readable or listed as critical
        $test_name = 'the read user can read all but the critical fields of a user';
        $sql = $con->sql_grants(self::APP_USER, self::APP_DB, files::DB_GRANTS_READ_FILE);
        preg_match(self::SQL_READ_FIELDS, $sql, $matches);
        $read_fields = preg_split('/,\s*/', $matches[1] ?? '');
        $all_fields = [user_db::FLD_ID, ...array_column(user_db::FLD_LST_ALL, 0)];
        $target = array_diff($all_fields, self::FIELDS_NOT_READ);
        sort($read_fields);
        sort($target);
        $t->assert($test_name, $read_fields, $target);
        $test_name = '... and never writes';
        $t->assert_text_not_contains($test_name, $sql, 'INSERT');
        $test_name = '... and all names are replaced';
        $t->assert_text_not_contains($test_name, $sql, '{');

        $test_name = 'only the admin user can change the configuration and the types';
        $sql = $con->sql_grants(self::APP_USER, self::APP_DB, files::DB_GRANTS_ADMIN_FILE);
        preg_match(self::SQL_ADMIN_ONLY, $sql, $matches);
        $admin_tables = preg_split('/,\s*/', $matches[1] ?? '');
        $lib = new library();
        $classes = array_diff(def::BASE_CODE_LINK_FILES, self::TYPES_OF_REQUESTS);
        $classes = [...$classes, config::class, ip_range::class];
        $target = array_map(fn(string $class) => $lib->class_to_table($class), $classes);
        sort($admin_tables);
        sort($target);
        $t->assert($test_name, $admin_tables, $target);
        $test_name = '... and set the profile of an admin';
        $t->assert_text_contains($test_name, $sql, "session_user <> '" . self::APP_USER . SQL_DB_POD_ADMIN_EXT . "'");
        $test_name = '... and all names are replaced';
        $t->assert_text_not_contains($test_name, $sql, '{');
        $test_name = 'without admin user the profile is not checked any more';
        $sql = $con->sql_grants(self::APP_USER, self::APP_DB);
        $t->assert_text_contains($test_name, $sql, 'DROP TRIGGER IF EXISTS users_profile_check');
    }

    /**
     * the user of the pod changes rows, but only the setup user, who is used by the setup and the upgrade, the tables
     *
     * @param test_cleanup $t the test harness used for the assertion
     */
    private function app_user_tests(test_cleanup $t): void
    {
        $t->subheader('unit sql rights of the user of the pod');
        $sql = new sql_db()->sql_grants(self::APP_USER, self::APP_DB);
        $test_name = 'the user of the pod may read and change the rows of all tables';
        $t->assert_text_contains($test_name, $sql, self::SQL_GRANT_ROWS);
        $test_name = '... of the database of the pod';
        $t->assert_text_contains($test_name, $sql, 'ALTER DATABASE "' . self::APP_DB . '" SET search_path');
        // negative: the names are always replaced
        $test_name = '... without a name that is not replaced';
        $t->assert_text_not_contains($test_name, $sql, '{');
        // negative: a right on the tables that would allow to lose the data
        foreach (self::SQL_NO_GRANT as $right) {
            $test_name = '... but has no right with ' . $right;
            $t->assert_text_not_contains($test_name, $sql, $right);
        }
        // negative: a name never ends the statement
        $test_name = 'a quote in the name of the user is escaped';
        $sql = new sql_db()->sql_grants('a"b', self::APP_DB);
        $t->assert_text_contains($test_name, $sql, 'TO "a""b";');
        // the tests run as the owner of the tables or without setup user, so there is no other user
        $test_name = 'no rights are given if the user of the pod is the owner of the tables';
        $con = $this->any_table_stub(sql_db::POSTGRES, []);
        $msg = new user_message($t->usr1);
        $con->grant_app_user($msg);
        $t->assert($test_name, $con->exe_sql, '');

        $test_name = 'a table is searched in the catalog, that also lists the tables without rights';
        $con = $this->any_table_stub(sql_db::POSTGRES, [true]);
        $t->assert_true($test_name, $con->has_table(self::APP_TABLE, $msg));
        $t->assert_text_contains($test_name, $con->sql, "pg_tables WHERE schemaname = 'public' AND tablename = '");
        $test_name = '... where a missing table is not found';
        $con = $this->any_table_stub(sql_db::POSTGRES, []);
        $t->assert_false($test_name, $con->has_table(self::APP_TABLE, $msg));

        $test_name = 'only the process of the database upgrade may change the tables';
        $db_chk = new db_check();
        $t->assert_true($test_name, $db_chk->upgrade_allowed(ENV_DB_UPGRADE_ON));
        // negative: e.g. a page request
        $test_name = '... but no other process';
        $t->assert_false($test_name, $db_chk->upgrade_allowed(''));
    }

    /**
     * @param string $install_id the id of the install that asks for the initial tests
     * @param string|null $db_id the id in the config table of the database or null if the row is missing
     * @param string $saved_id the id in the config table after the write
     * @param string $read_error the message of a failed read or empty if the read is fine
     * @return bool the result of the claim of the initial tests, but without database
     */
    private function claim_stubbed(
        string  $install_id,
        ?string $db_id,
        string  $saved_id = '',
        string  $read_error = ''
    ): bool
    {
        $con = new class($db_id, $saved_id, $read_error) extends sql_db {
            function __construct(
                private ?string         $db_id,
                private readonly string $saved_id,
                private readonly string $read_error
            )
            {
                parent::__construct();
            }

            function get1(sql_par $qp, user_message $msg, string $debug_txt = ''): ?array
            {
                if ($this->read_error != '') {
                    $msg->add_message_text($this->read_error);
                }
                return $this->db_id === null ? null : [
                    config::FLD_ID => 1,
                    config::FLD_NAME => null,
                    fields::FLD_CODE_ID => config::INITIAL_TESTS,
                    fields::FLD_VALUE => $this->db_id,
                    fields::FLD_DESCRIPTION => ''
                ];
            }

            // a missing row is added with the empty default value
            function insert(
                sql_par      $qp,
                string       $description,
                user_message $msg,
                sql_message  $sql_msg = new sql_message(),
                bool         $usr_tbl = false,
                bool         $is_val = false
            ): bool
            {
                $this->db_id = '';
                return true;
            }

            function update(sql_par $qp, string $description, user_message $msg): bool
            {
                $this->db_id = $this->saved_id;
                return true;
            }
        };
        return test_app::claim_initial_tests($install_id, $con, new user_message(user_backend::system()));
    }

    /**
     * @param string $env the environment of the .env
     * @param string $db_env the environment in the config table of the database
     * @param user_message $msg to collect the reason of a refused reset
     * @param string $read_error the message of a failed read or empty if the read is fine
     * @return bool the result of the check before a reset, but without database
     */
    private function check_reset_stubbed(
        string       $env,
        string       $db_env,
        user_message $msg,
        string       $read_error = ''
    ): bool
    {
        $con = new class($db_env, $read_error) extends sql_db {
            function __construct(private readonly string $db_env, private readonly string $read_error)
            {
                parent::__construct();
            }

            function get1(sql_par $qp, user_message $msg, string $debug_txt = ''): array
            {
                if ($this->read_error != '') {
                    $msg->add_message_text($this->read_error);
                }
                return [
                    fields::FLD_CODE_ID => config::ENVIRONMENT,
                    fields::FLD_VALUE => $this->db_env,
                    fields::FLD_DESCRIPTION => ''
                ];
            }
        };
        $pod_env = (string)getenv(ENVIRONMENT);
        putenv(ENVIRONMENT . '=' . $env);
        try {
            $result = new db_check()->check_reset($con, $msg);
        } finally {
            // also after an unexpected error, because the next reset check reads it
            putenv(ENVIRONMENT . '=' . $pod_env);
        }
        return $result;
    }

    /**
     * @param string $db_type the database type e.g. sql_db::POSTGRES
     * @param array|false $row the answer of the database: false for a failed read and [] for no row
     * @return sql_db a database connection without database, that keeps the last sql statement
     */
    private function any_table_stub(string $db_type, array|false $row): sql_db
    {
        $con = new class($row) extends sql_db {
            public string $sql = '';
            public string $exe_sql = '';

            function __construct(private readonly array|false $row)
            {
                parent::__construct();
            }

            function exe(
                string $sql,
                string $sql_name = '',
                array  $sql_array = array(),
                string $sql_call = '',
                string $sql_call_name = '',
                int    $log_level = 0,
                string $debug_txt = ''
            ): null
            {
                $this->exe_sql = $sql;
                return null;
            }

            function get1_internal(string $sql, user_message $msg, string $debug_txt = ''): array|false
            {
                $this->sql = $sql;
                return $this->row;
            }
        };
        $con->db_type = $db_type;
        return $con;
    }

    /**
     * @param bool $has_config true if the database of the stub has a config table
     * @param bool $is_locked true if another process sets up the database of the stub
     * @param bool $has_tables true if the database of the stub has any other table
     * @return sql_db a database connection without database, whose reset counts its calls and stops the setup
     */
    private function setup_stub(bool $has_config, bool $is_locked = false, bool $has_tables = false): sql_db
    {
        return new class($has_config, $is_locked, $has_tables) extends sql_db {
            public int $resets = 0;
            public array $log_texts = []; // the texts that are not logged again after the setup

            function __construct(
                private readonly bool $has_config,
                private readonly bool $is_locked,
                private readonly bool $has_tables
            )
            {
                parent::__construct();
            }

            function has_any_table(user_message $msg): bool
            {
                return $this->has_config or $this->has_tables;
            }

            function setup_lock(user_message $msg): bool
            {
                return !$this->is_locked;
            }

            function setup_unlock(user_message $msg): void
            {
            }

            function has_table(string $table_name, user_message $msg, string $debug_txt = ''): bool
            {
                return $this->has_config;
            }

            function reset_db_core(user_message $msg): int
            {
                $this->resets++;
                // the sql script after the reset would need a database
                throw new RuntimeException('setup stopped after the reset of the stub');
            }
        };
    }

    /**
     * @param sql_db $con the database stub of setup_stub
     * @param user_message $msg to collect the message of a refused setup
     * @param string $env the environment of the setup, because the unit tests also run on a prod pod
     * @return bool|null the result of the setup or null if the reset of the stub has stopped it
     */
    private function setup_db_stubbed(sql_db $con, user_message $msg, string $env = ENV_DEV): ?bool
    {
        global $sys;
        $result = null;
        $pod_env = (string)getenv(ENVIRONMENT);
        putenv(ENVIRONMENT . '=' . $env);
        // the setup switches the sys log off until it is filled again, which the stopped setup never does
        $log_ready = $sys->sys_log_ready;
        $log_texts = $sys->log_msg_lst;
        $sys->log_msg_lst = [self::LOG_TEXT];
        try {
            $result = $con->setup_db($msg);
        } catch (RuntimeException) {
            $result = null;
        } finally {
            // also after an unexpected error, because the next reset check reads it
            putenv(ENVIRONMENT . '=' . $pod_env);
        }
        $sys->sys_log_ready = $log_ready;
        $con->log_texts = $sys->log_msg_lst;
        $sys->log_msg_lst = $log_texts;
        return $result;
    }

}