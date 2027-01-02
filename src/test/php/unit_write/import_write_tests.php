<?php

/*

    test/php/unit_write/import_tests.php - testing of the import functions
    ------------------------------------
  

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

namespace Zukunft\ZukunftCom\test\php\unit_write;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\test\php\const\paths as test_paths;

include_once paths::API_OBJECT . 'ui_config.php';
include_once paths::DB . 'sql_db.php';
include_once paths::MODEL_IMPORT . 'import.php';
include_once paths::MODEL_IMPORT . 'convert_wikipedia_table.php';
include_once paths::MODEL_SYSTEM . 'ip_range.php';
include_once paths::SHARED_CONST . 'ip_ranges.php';
include_once paths::MODEL_CONST . 'files.php';
include_once paths::MODEL_HELPER . 'config_numbers.php';
include_once paths::MODEL_HELPER . 'db_cache.php';
include_once paths::MODEL_HELPER . 'db_cache_page.php';
include_once paths::MODEL_IMPORT . 'import_v002_file.php';
include_once paths::MODEL_IMPORT . 'import_v002_files.php';
include_once paths::SHARED_TYPES . 'db_cache_types.php';
include_once paths::SHARED_ENUM . 'languages.php';
include_once paths::MODEL_SANDBOX . 'sandbox_named.php';
include_once paths::MODEL_SANDBOX . 'sandbox_link_named.php';
include_once test_paths::CONST . 'files.php';
include_once test_paths::UNIT . 'db_cache_tests.php';
include_once test_paths::UTILS . 'convert_v002_sample.php';

use DateTime;
use Zukunft\ZukunftCom\main\php\api\ui_config;
use Zukunft\ZukunftCom\main\php\cfg\const\files as cfg_files;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\shared\const\rest_ctrl;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\cfg\component\component;
use Zukunft\ZukunftCom\main\php\cfg\export\phrase_data;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula;
use Zukunft\ZukunftCom\main\php\cfg\helper\config_numbers;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_cache;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_cache_page;
use Zukunft\ZukunftCom\main\php\cfg\helper\type_object;
use Zukunft\ZukunftCom\main\php\cfg\import\import;
use Zukunft\ZukunftCom\main\php\cfg\import\import_file;
use Zukunft\ZukunftCom\main\php\cfg\import\import_v002_file;
use Zukunft\ZukunftCom\main\php\cfg\import\import_v002_files;
use Zukunft\ZukunftCom\main\php\cfg\ref\source;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_link_named;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_named;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_value;
use Zukunft\ZukunftCom\main\php\cfg\system\ip_range;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb;
use Zukunft\ZukunftCom\main\php\cfg\view\view;
use Zukunft\ZukunftCom\main\php\cfg\word\triple;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\shared\const\components;
use Zukunft\ZukunftCom\main\php\shared\const\ip_ranges;
use Zukunft\ZukunftCom\main\php\shared\const\sources;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\api;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\types\db_cache_types;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\test\php\const\formula_names;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;
use Zukunft\ZukunftCom\test\php\create\test_users;
use Zukunft\ZukunftCom\test\php\utils\convert_v002_sample;
use Zukunft\ZukunftCom\test\php\utils\test_base;
use Zukunft\ZukunftCom\test\php\unit\db_cache_tests;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;
use Zukunft\ZukunftCom\test\php\const\files as test_files;

class import_write_tests
{
    // the environment variable with the home folder of the developer
    const string ENV_HOME = 'HOME';
    // the type of the phraseData answer e.g. of the export of the calculator editor, which is no import data
    const string EXPORT_TYPE = 'phraseData';
    // a cached answer of the config api, which only needs to be found again
    const string CONFIG_ANSWER = '{"config_cache_test":[1]}';
    // the seconds that the import of one object of the 0.0.2 sample may take, because the data json of timon has
    // about 2600 objects, while the data json of the other users has less than 50
    const float V002_IMPORT_SEC_PER_OBJECT = 0.02;
    // the end of the description that another user imports e.g. for the user sandbox of an import
    const string OTHER_USER_EXT = ' of another user';
    // the state of the password of a user of the 0.0.2 sample, because the log never shows the hash
    const string PW_OF_CSV = 'has the password of the csv';
    const string PW_OTHER = 'has another password';
    const string PW_NONE = 'has no password';

    function run(test_cleanup $t): void
    {
        global $db_con;

        // init
        $t_usr = new test_users($t);
        $msg = new user_message($t->usr1);

        // start the test section (ts)
        $ts = 'db write import ';
        $t->header($ts);

        $this->assert_import_json_named($t, $ts, new user(),
            users::TEST_USER_NAME, users::TEST_USER_COM, test_files::IMPORT_USERS, $t_usr->system_user());

        $this->assert_import_json_named($t, $ts, new word($t->usr1),
            word_names::TEST_ADD, word_names::TEST_ADD_COM, test_files::IMPORT_WORDS);

        $this->assert_import_json_named($t, $ts, new verb(),
            verbs::TEST_ADD_NAME, verbs::TEST_ADD_COM, test_files::IMPORT_VERBS, $t_usr->system_user());


        $this->assert_import_json_named($t, $ts, new triple($t->usr1),
            triple_names::SYSTEM_TEST_ADD, triple_names::SYSTEM_TEST_ADD_COM, test_files::IMPORT_TRIPLES);

        $test_name = 'remove the test word and word to directly as fallback to cleanup the database as fallback for the triple case';
        $wrd = new word($t->usr1);
        $wrd->load_by_name(word_names::TEST_ADD, $msg);
        if ($wrd->id() > 0) {
            $wrd->del($msg);
        }
        $wrd = new word($t->usr1);
        $wrd->load_by_name(word_names::TEST_ADD, $msg);
        $t->assert($test_name, $wrd->id(), 0, test_base::TIMEOUT_LIMIT_DB);
        $wrd_to = new word($t->usr1);
        $wrd_to->load_by_name(word_names::TEST_ADD_TO, $msg);
        if ($wrd_to->id() > 0) {
            $wrd_to->del($msg);
        }
        $wrd_to = new word($t->usr1);
        $wrd_to->load_by_name(word_names::TEST_ADD_TO, $msg);
        $t->assert($test_name, $wrd_to->id(), 0, test_base::TIMEOUT_LIMIT_DB);


        $this->assert_import_json_named($t, $ts, new source($t->usr1),
            sources::SYSTEM_TEST_ADD, sources::SYSTEM_TEST_ADD_COM, test_files::IMPORT_SOURCES);

        /*
        $this->assert_import_json_value($t, $ts, new value($t->usr1),
            WORDS::TEST_ADD_VALUE, sources::SYSTEM_TEST_ADD_COM, test_files::IMPORT_VALUES);
        */


        $t->subheader($ts . 'reference');

        /* TODO Prio 1 activate
        $test_name = 'import the test reference';
        $imp_msg = $imf->json_file(test_files::IMPORT_WORDS, $t->usr1, false);
        $t->assert_true($test_name, $imp_msg->is_ok());
        $test_name = 'test if the reference has been added to the database';
        $ref = new ref($t->usr1);
        $ref->load_by_ex_key(refs::SYSTEM_TEST_ADD);
        $t->assert_greater_zero($test_name, $ref->id(), test_base::TIMEOUT_LIMIT_DB);

        $test_name = 'add the description to the test reference via import';
        $imp_msg = $imf->json_file(test_files::IMPORT_WORDS_UPDATE, $t->usr1, false);
        $t->assert_true($test_name, $imp_msg->is_ok());
        $test_name = 'test if the description has been added in the database';
        $ref = new ref($t->usr1);
        $ref->load_by_ex_key(refs::SYSTEM_TEST_ADD);
        $t->assert($test_name, $ref->description, refs::SYSTEM_TEST_ADD, test_base::TIMEOUT_LIMIT_DB);

        $test_name = 'remove the test reference via import';
        $imp_msg = $imf->json_file(test_files::IMPORT_WORDS_UNDO, $t->usr1, false);
        $t->assert_true($test_name, $imp_msg->is_ok());
        //$test_name = 'test if the test reference has been deleted from the database';
        $ref = new ref($t->usr1);
        $ref->load_by_ex_key(refs::SYSTEM_TEST_ADD);
        // TODO Prio 2 activate but least the removal of the user
        //$t->assert($test_name, $ref->id(), 0);

        $test_name = 'remove the test reference directly as fallback to cleanup the database';
        $ref = new ref($t->usr1);
        $ref->load_by_ex_key(refs::SYSTEM_TEST_ADD);
        if ($ref->id() > 0) {
            $ref->del($usr_msg);
        }
        $ref = new ref($t->usr1);
        $ref->load_by_ex_key(refs::SYSTEM_TEST_ADD);
        $t->assert($test_name, $ref->id(), 0, test_base::TIMEOUT_LIMIT_DB);
        */


        $this->assert_import_json_named($t, $ts, new formula($t->usr1),
            formula_names::SYSTEM_TEST_ADD, formula_names::SYSTEM_TEST_ADD_COM, test_files::IMPORT_FORMULAS);

        $this->assert_import_json_named($t, $ts, new component($t->usr1),
            components::TEST_ADD_NAME, components::TEST_ADD_COM, test_files::IMPORT_COMPONENTS);

        $this->assert_import_json_named($t, $ts, new view($t->usr1),
            views::TEST_ADD_NAME, views::TEST_ADD_COM, test_files::IMPORT_VIEWS);

        $t->subheader($ts . 'triple link rename across imports');

        $imf = new import_file();

        // a first import creates the triple with the from/verb/to link and its original name
        $test_name = 'import a triple that a later import renames';
        $imp_msg = new user_message($t->usr1);
        $imf->json_file(test_files::IMPORT_TRIPLE_LINK_RENAME_1 . test_files::JSON, $t->usr1, $imp_msg, false);
        $t->assert_true($test_name . ' ' . $imp_msg->all_message_text(), $imp_msg->is_ok());
        $trp = new triple($t->usr1);
        $trp->load_by_name(triple_names::SYSTEM_TEST_ADD, $msg);
        $t->assert_greater_zero($test_name, $trp->id(), test_base::TIMEOUT_LIMIT_DB);
        $org_id = $trp->id();

        // negative: the same file again finds the triple by its name and link, so nothing is renamed
        $test_name = 'the same import again keeps the triple';
        $imp_msg = new user_message($t->usr1);
        $imf->json_file(test_files::IMPORT_TRIPLE_LINK_RENAME_1 . test_files::JSON, $t->usr1, $imp_msg, false);
        $t->assert_true($test_name . ' ' . $imp_msg->all_message_text(), $imp_msg->is_ok());
        $trp = new triple($t->usr1);
        $trp->load_by_name(triple_names::SYSTEM_TEST_ADD, $msg);
        $t->assert($test_name, $trp->id(), $org_id, test_base::TIMEOUT_LIMIT_DB);

        // a second import that declares the same link with a different name selects and renames the
        // original triple instead of creating a duplicate link (see triple::get_similar)
        $test_name = 'a second import with the same link but a different name renames the original';
        $imp_msg = new user_message($t->usr1);
        $imf->json_file(test_files::IMPORT_TRIPLE_LINK_RENAME_2 . test_files::JSON, $t->usr1, $imp_msg, false);
        $t->assert_true($test_name . ' ' . $imp_msg->all_message_text(), $imp_msg->is_ok());
        $trp = new triple($t->usr1);
        $trp->load_by_name(triple_names::SYSTEM_TEST_RENAMED, $msg);
        $t->assert($test_name, $trp->id(), $org_id, test_base::TIMEOUT_LIMIT_DB);

        // the original name no longer resolves, proving the triple was renamed and not duplicated
        $test_name = 'the original triple name no longer exists after the rename';
        $trp_old = new triple($t->usr1);
        $trp_old->load_by_name(triple_names::SYSTEM_TEST_ADD, $msg);
        $t->assert($test_name, $trp_old->id(), 0, test_base::TIMEOUT_LIMIT_DB);

        // cleanup the renamed triple and its link words
        $trp = new triple($t->usr1);
        $trp->load_by_name(triple_names::SYSTEM_TEST_RENAMED, $msg);
        if ($trp->id() > 0) {
            $trp->del($msg);
        }
        foreach ([word_names::TEST_ADD, word_names::TEST_ADD_TO] as $wrd_name) {
            $wrd = new word($t->usr1);
            $wrd->load_by_name($wrd_name, $msg);
            if ($wrd->id() > 0) {
                $wrd->del($msg);
            }
        }

        $t->subheader($ts . 'triple description across imports');

        // a first import creates the triple without a description, like solution_prio.json does it
        // for a triple that a later file describes
        $test_name = 'import a triple without a description';
        $imp_msg = new user_message($t->usr1);
        $imf->json_file(test_files::IMPORT_TRIPLE_DESCRIPTION_1 . test_files::JSON, $t->usr1, $imp_msg, false);
        $t->assert_true($test_name . ' ' . $imp_msg->all_message_text(), $imp_msg->is_ok());
        $trp = new triple($t->usr1);
        $trp->load_by_name(triple_names::SYSTEM_TEST_ADD, $msg);
        $org_id = $trp->id();
        $t->assert_greater_zero($test_name, $org_id, test_base::TIMEOUT_LIMIT_DB);
        // negative: without this the next test would also pass if the first import has set the description
        $test_name = '... has no description yet';
        $t->assert($test_name, $trp->description ?? '', '', test_base::TIMEOUT_LIMIT_DB);

        // the same from/verb/to link gets its id early, but the other fields must still be updated
        $test_name = 'a later import of the same link adds the description';
        $imp_msg = new user_message($t->usr1);
        $imf->json_file(test_files::IMPORT_TRIPLE_DESCRIPTION_2 . test_files::JSON, $t->usr1, $imp_msg, false);
        $t->assert_true($test_name . ' ' . $imp_msg->all_message_text(), $imp_msg->is_ok());
        $trp = new triple($t->usr1);
        $trp->load_by_name(triple_names::SYSTEM_TEST_ADD, $msg);
        $t->assert($test_name, $trp->description, triple_names::SYSTEM_TEST_ADD_COM, test_base::TIMEOUT_LIMIT_DB);
        $test_name = '... of the existing triple without adding a duplicate';
        $t->assert($test_name, $trp->id(), $org_id, test_base::TIMEOUT_LIMIT_DB);

        // the weight forces an update of the triple, which must not remove the description
        $test_name = 'an update due to another field keeps the description';
        $imp_msg = new user_message($t->usr1);
        $imf->json_file(test_files::IMPORT_TRIPLE_DESCRIPTION_3 . test_files::JSON, $t->usr1, $imp_msg, false);
        $t->assert_true($test_name . ' ' . $imp_msg->all_message_text(), $imp_msg->is_ok());
        $trp = new triple($t->usr1);
        $trp->load_by_name(triple_names::SYSTEM_TEST_ADD, $msg);
        $t->assert($test_name, $trp->description, triple_names::SYSTEM_TEST_ADD_COM, test_base::TIMEOUT_LIMIT_DB);
        // confirms that the update has happened, because else the description is kept without any check
        $test_name = '... and writes the other field';
        $t->assert($test_name, $trp->weight, 0.5, test_base::TIMEOUT_LIMIT_DB);

        // cleanup the triple that uses the described triple first, because it depends on it
        $trp = new triple($t->usr1);
        $trp->load_by_name(triple_names::SYSTEM_TEST_USING_DESCRIBED, $msg);
        if ($trp->id() > 0) {
            $trp->del($msg);
        }
        $this->del_types_cache_test_phrases($t, $msg);

        $t->subheader($ts . 'triple without a name of another user');
        $this->assert_import_unnamed_triple($t);
        $this->del_types_cache_test_phrases($t, $msg);

        $t->subheader($ts . 'types cache clear');

        // a symbol triple is part of the system phrases of the cached types api message, so its
        // import removes the cache and the next types api call rebuilds it (see data_object::save_triples)
        $test_name = 'the types cache is filled before the symbol triple import';
        $t->assert_true($test_name, $this->fill_types_cache($msg));
        $test_name = 'import a symbol triple';
        $imp_msg = new user_message($t->usr1);
        $imf->json_file(test_files::IMPORT_TYPES_CACHE_SYMBOL . test_files::JSON, $t->usr1, $imp_msg, false);
        $t->assert_true($test_name . ' ' . $imp_msg->all_message_text(), $imp_msg->is_ok());
        $test_name = '... removes the types cache';
        $t->assert_false($test_name, $this->types_cached($msg));
        $this->del_types_cache_test_phrases($t, $msg);

        // a unit word is part of the system phrases too (see data_object::save_words)
        $test_name = 'the types cache is filled before the unit word import';
        $t->assert_true($test_name, $this->fill_types_cache($msg));
        $test_name = 'import a unit word';
        $imp_msg = new user_message($t->usr1);
        $imf->json_file(test_files::IMPORT_TYPES_CACHE_UNIT . test_files::JSON, $t->usr1, $imp_msg, false);
        $t->assert_true($test_name . ' ' . $imp_msg->all_message_text(), $imp_msg->is_ok());
        $test_name = '... removes the types cache';
        $t->assert_false($test_name, $this->types_cached($msg));
        $this->del_types_cache_test_phrases($t, $msg);

        // an import of plain words and an "is a" triple does not change the system phrases
        $test_name = 'the types cache is filled before the import without symbol or unit';
        $t->assert_true($test_name, $this->fill_types_cache($msg));
        $test_name = 'import plain words and an is a triple';
        $imp_msg = new user_message($t->usr1);
        $imf->json_file(test_files::IMPORT_TRIPLE_LINK_RENAME_1 . test_files::JSON, $t->usr1, $imp_msg, false);
        $t->assert_true($test_name . ' ' . $imp_msg->all_message_text(), $imp_msg->is_ok());
        $test_name = '... keeps the types cache';
        $t->assert_true($test_name, $this->types_cached($msg));
        $this->del_types_cache_test_phrases($t, $msg);

        // the test cache row must not reach a frontend, so the next types api call rebuilds the real one
        $test_name = 'remove the test types cache';
        new db_cache(user::system())->del_types($msg);
        $t->assert_false($test_name, $this->types_cached($msg));

        $t->subheader($ts . 'no update import only fills up empty fields');

        $imf = new import_file();

        // create a word with a description and a word without a description
        $test_name = 'import the words for the no update test';
        $imp_msg = new user_message($t->usr1);
        $imported = $imf->json_file(test_files::IMPORT_NO_UPDATE . test_files::JSON, $t->usr1, $imp_msg, false);
        $t->assert_true($test_name . ' ' . $imp_msg->all_message_text(), $imported);
        $wrd = new word($t->usr1);
        $wrd->load_by_name(word_names::TEST_NO_UPD, $msg);
        $t->assert($test_name, $wrd->description, word_names::TEST_NO_UPD_COM, test_base::TIMEOUT_LIMIT_DB);

        // a no update import must keep the existing description and only fill up the empty one
        $test_name = 'the no update import keeps the existing description';
        $imp_msg = new user_message($t->usr1);
        $imf->json_file(test_files::IMPORT_NO_UPDATE_CHANGED . test_files::JSON, $t->usr1, $imp_msg, false, true, true);
        $t->assert_false($test_name . ' ' . $imp_msg->text(), $imp_msg->is_ok());
        $wrd = new word($t->usr1);
        $wrd->load_by_name(word_names::TEST_NO_UPD, $msg);
        $t->assert($test_name, $wrd->description, word_names::TEST_NO_UPD_COM, test_base::TIMEOUT_LIMIT_DB);

        $test_name = 'the no update import fills up the empty description';
        $wrd_fill = new word($t->usr1);
        $wrd_fill->load_by_name(word_names::TEST_FILL_UP, $msg);
        $t->assert($test_name, $wrd_fill->description, word_names::TEST_FILL_UP_COM, test_base::TIMEOUT_LIMIT_DB);

        // without the no update flag the same import overwrites the existing description
        $test_name = 'a normal import overwrites the existing description';
        $imp_msg = new user_message($t->usr1);
        $imf->json_file(test_files::IMPORT_NO_UPDATE_CHANGED . test_files::JSON, $t->usr1, $imp_msg, false);
        $t->assert_true($test_name . ' ' . $imp_msg->all_message_text(), $imp_msg->is_ok());
        $wrd = new word($t->usr1);
        $wrd->load_by_name(word_names::TEST_NO_UPD, $msg);
        $t->assert($test_name, $wrd->description, word_names::TEST_NO_UPD_CHANGED, test_base::TIMEOUT_LIMIT_DB);

        // cleanup the no update test words
        foreach ([word_names::TEST_NO_UPD, word_names::TEST_FILL_UP] as $wrd_name) {
            $wrd = new word($t->usr1);
            $wrd->load_by_name($wrd_name, $msg);
            if ($wrd->id() > 0) {
                $wrd->del($msg);
            }
        }

        $t->subheader($ts . 'version check');

        $test_name = 'json_file rejects a file created with a newer program version';
        $imf = new import_file();
        $imp_msg = new user_message($t->usr1);
        $imported = $imf->json_file(test_files::IMPORT_VERSION_NEWER_TEST, $t->usr1, $imp_msg, true, true);
        $t->assert_false($test_name, $imported);
        $test_name = 'json_file version-newer message text';
        $target = 'Import file has been created with version "9.9.9"';
        $t->assert_text_contains($test_name, $imp_msg->all_message_text(), $target);

        // the end to end test of the duplicate json key check of json_key_scan (L1b), e.g. a language twice
        $t->subheader($ts . 'duplicate json key');
        $test_name = 'json_file refuses a file with a json key given twice';
        $imp_msg = new user_message($t->usr1);
        $imported = $imf->json_file(test_files::IMPORT_TRANSLATION_LANGUAGE_DOUBLE, $t->usr1, $imp_msg, true, true);
        $t->assert_false($test_name, $imported);
        // all messages, because the last one is the notice that the import step has been skipped
        $test_name = '... and names the key that is given twice';
        $t->assert_text_contains($test_name, $imp_msg->all_message_text(), 'The key "' . languages::TRANSLATE . '"');

        $this->assert_config_cache_drop($t, $ts, $imf);

        $this->run_api_json($t);
        $this->run_import_rights($t);

        $db_con->check_sequences();
    }

    /**
     * import the sample of bin/convert_v0.0.2.php --sample like bin/import_v0.0.2.php by the normal import: the system
     * user imports the users and then each user its own data json, so that each new object is owned by the user who has
     * created it in 0.0.2 and the user sandbox keeps an own version of an object that exists already; the rows stay
     * e.g. as the sample data of the start page, so each database reset imports it (all_unit_write_tests::run_db_recreate)
     *
     * @param test_cleanup $t the test environment with the admin and the system user
     * @return void
     */
    function run_v002_sample(test_cleanup $t): void
    {
        $smp = new convert_v002_sample();
        $t->header('db write import of the 0.0.2 sample');
        $names = array_column($smp->sample_users(), json_fields::NAME);
        if ($names == []) {
            $t->subheader('the 0.0.2 sample is not imported, because ' . test_files::IMPORT_V002_SAMPLE_USERS
                . ' does not exist yet; create it by php bin/convert_v0.0.2.php --sample');
        } else {
            $test_name = 'the system user imports the users of the 0.0.2 sample';
            $sys_usr = user::system();
            $imp_msg = new user_message($sys_usr);
            $imported = new import_file()->json_file(
                test_files::IMPORT_V002_SAMPLE_USERS, $sys_usr, $imp_msg, false);
            $t->assert($test_name, $imported, true, $t::TIMEOUT_LIMIT_IMPORT, $imp_msg->all_message_text());
            $ivf = new import_v002_files();
            $data_files = $ivf->data_files(test_paths::IMPORT_V002);
            foreach ($names as $usr_name) {
                $this->assert_v002_user_import($t, $usr_name, $data_files);
            }
            $test_name = 'each file of the 0.0.2 sample is imported';
            $not_imported = $ivf->files_not_imported(test_paths::IMPORT_V002);
            $t->assert($test_name, $not_imported, []);
        }
    }

    /**
     * set the new passwords of the users of the 0.0.2 sample, so that the developer can log in as one of them; called as
     * the last step of a run, because the change log rows would else shift the ids of the expected files of the tests on
     * a computer with the csv; without the csv e.g. in an install these users have no password
     *
     * @param test_cleanup $t the test environment
     * @return void
     */
    function run_v002_user_hash(test_cleanup $t): void
    {
        $file = getenv(self::ENV_HOME) . DIRECTORY_SEPARATOR . test_files::IMPORT_V002_USER_HASH;
        if (is_readable($file)) {
            $t->subheader('db write passwords of the 0.0.2 sample');
            $names = array_column(new convert_v002_sample()->sample_users(), json_fields::NAME);
            $ivf = new import_v002_files();
            $rows = $ivf->user_hashes(file_get_contents($file));
            // the csv of the prod install may have more users than the sample
            $smp_rows = array_filter($rows, fn(array $row) => in_array($row[0], $names, true));
            echo_timestamped(count($smp_rows) . ' of ' . count($rows) . ' rows of ' . $file . ' are sample users');
            $hashes = array_column($smp_rows, 1, 0);
            $this->log_v002_passwords('before', $names, $hashes);
            foreach ($smp_rows as [$usr_name, $pw_hash]) {
                $test_name = 'the new password of ' . $usr_name . ' is set';
                $problem = $ivf->save_user_hash(
                    $usr_name, $pw_hash, test_paths::IMPORT_V002, new user_message(user::system()));
                $t->assert($test_name, $problem, '', $t::TIMEOUT_LIMIT_DB);
            }
            $test_name = 'only the users of the csv have a password in the database';
            $target = array_map(fn(string $nam) => isset($hashes[$nam]) ? self::PW_OF_CSV : self::PW_NONE, $names);
            $t->assert($test_name, $this->log_v002_passwords('after', $names, $hashes), $target, $t::TIMEOUT_LIMIT_DB);
        } else {
            $t->subheader('the users of the 0.0.2 sample have no password, because ' . $file . ' cannot be read');
        }
    }

    /**
     * write to the log which users of the 0.0.2 sample have a password in the database, but never the hash itself
     *
     * @param string $when the text for the log e.g. before
     * @param array $names the names of the users of the sample
     * @param array $hashes the password hash of the csv by the name of the user
     * @return array the state of the password of each user in the order of the names e.g. PW_OF_CSV
     */
    private function log_v002_passwords(string $when, array $names, array $hashes): array
    {
        global $db_con;
        $result = [];
        $texts = [];
        foreach ($names as $usr_name) {
            $usr = new user();
            $usr->load_by_name($usr_name, new user_message(user::system()));
            $pw_hash = $usr->get_password() ?? '';
            $state = ($pw_hash == '') ? self::PW_NONE : self::PW_OTHER;
            if ($pw_hash != '' and $pw_hash === ($hashes[$usr_name] ?? '')) {
                $state = self::PW_OF_CSV;
            }
            $result[] = $state;
            $texts[] = $usr_name . ' (id ' . $usr->id() . ') ' . $state;
        }
        // the changes of a transaction that is still open are lost at the end of the run
        $is_open = ($db_con->db_type == sql_db::POSTGRES
            and pg_transaction_status($db_con->postgres_link) != PGSQL_TRANSACTION_IDLE);
        echo_timestamped('passwords ' . $when . ' the save: ' . implode(', ', $texts)
            . ($is_open ? '; not committed' : '; committed'));
        return $result;
    }

    /**
     * check the imported user of the 0.0.2 sample and import its data json as this user
     *
     * @param test_cleanup $t the test environment with the system user
     * @param string $usr_name the name of the user of the sample e.g. timon
     * @param array $data_files the name of the user who imports each data json by its path
     * @return void
     */
    private function assert_v002_user_import(test_cleanup $t, string $usr_name, array $data_files): void
    {
        $usr = new user();
        $usr->load_by_name($usr_name, new user_message($t->usr_system));
        $test_name = 'the user ' . $usr_name . ' of the 0.0.2 sample exists';
        $t->assert_greater_zero($test_name, $usr->id(), test_base::TIMEOUT_LIMIT_DB);
        // a user who has created no object has no data json
        foreach (array_keys($data_files, $usr_name, true) as $file) {
            $this->assert_v002_data_import($t, $file, $usr);
        }
    }

    /**
     * import the data json of one user of the 0.0.2 sample as this user
     *
     * @param test_cleanup $t the test environment
     * @param string $file the data json of the user
     * @param user $usr the user of the 0.0.2 sample who imports its data json
     * @return void
     */
    private function assert_v002_data_import(test_cleanup $t, string $file, user $usr): void
    {
        $json = json_decode(file_get_contents($file), true) ?? [];
        $json = new import_v002_file()->converted_from_db($json, $usr, new user_message($usr));
        $wrd_names = array_column($json[json_fields::WORDS] ?? [], json_fields::NAME);
        $new_names = array_values(array_filter($wrd_names, fn(string $nam) => $this->word_id($nam, $usr) == 0));
        $test_name = '... and imports its data ' . basename($file) . ' as this user';
        $imp_msg = new user_message($usr);
        $imported = new import_v002_file()->json_file($file, $usr, $imp_msg, false);
        $max_sec = max($t::TIMEOUT_LIMIT_IMPORT, $this->v002_objects($json) * self::V002_IMPORT_SEC_PER_OBJECT);
        $t->assert($test_name, $imported, true, $max_sec, $imp_msg->all_message_text());
        $test_name = '... and owns each word of it that has not existed before';
        $foreign = array_values(array_filter($new_names, fn(string $nam) => !$this->is_owner($nam, $usr)));
        $t->assert($test_name, $foreign, [], test_base::TIMEOUT_LIMIT_IMPORT);
    }

    /**
     * @param array $json the import json of a user of the 0.0.2 sample
     * @return int the number of objects of the json e.g. of the words and values
     */
    private function v002_objects(array $json): int
    {
        $lists = array_filter($json, fn(mixed $val) => is_array($val));
        return array_sum(array_map(count(...), $lists));
    }

    /**
     * @param string $wrd_name the name of the word
     * @param user $usr the user who sees the word
     * @return int the database id of the word or 0 if it does not exist
     */
    private function word_id(string $wrd_name, user $usr): int
    {
        return new word($usr)->load_by_name($wrd_name, new user_message($usr));
    }

    /**
     * @param string $wrd_name the name of the word
     * @param user $usr the user who should own the word
     * @return bool true if the word exists and is owned by the user
     */
    private function is_owner(string $wrd_name, user $usr): bool
    {
        $wrd = new word($usr);
        $wrd->load_by_name($wrd_name, new user_message($usr));
        return ($wrd->id() > 0 and $wrd->owner_id() == $usr->id());
    }

    /**
     * an import can add an ip range that blocks every request and a user, so the save refuses the ip range and the
     * user of a normal user (security finding 3), who may import a json by the api and the upload (put_permitted);
     * what the admin has imported is removed by the logged delete
     *
     * @param test_cleanup $t the test environment with the normal and the admin user
     * @return void
     */
    function run_import_rights(test_cleanup $t): void
    {
        $t->subheader('db write import rights of the ip blacklist and the users');
        $ip_json = [
            json_fields::IP_FROM => ip_ranges::TEST_IMPORT,
            json_fields::IP_TO => ip_ranges::TEST_IMPORT,
            json_fields::REASON => ip_ranges::TEST_REASON
        ];
        $usr_json = [json_fields::NAME => users::TEST_IMPORT_NAME];
        $ip_only = json_encode([json_fields::IP_BLACKLIST => [$ip_json]]);
        $json_str = json_encode([json_fields::IP_BLACKLIST => [$ip_json], json_fields::USERS => [$usr_json]]);

        // a normal user may import a json, so the save is the barrier against its ip range and user
        $msg_normal = new user_message($t->usr_normal);
        $test_name = 'a normal user may import a json by the api';
        $t->assert_true($test_name, new import()->put_permitted($msg_normal));
        // negative: an ip range of a normal user
        $test_name = '... but the save refuses the ip range of a normal user';
        $t->assert_false($test_name, $this->import_as($ip_only, $msg_normal));
        $test_name = '... and names the ip range';
        $t->assert_text_contains($test_name, $msg_normal->all_message_text(), ip_ranges::TEST_IMPORT);
        $test_name = '... and nothing is saved';
        $t->assert($test_name, $this->imported_ids($t), [0, 0]);
        // negative: the user mass import of a normal user (user::import_permitted)
        $test_name = '... and the save refuses the user of a normal user';
        $usr_only = json_encode([json_fields::USERS => [$usr_json]]);
        $t->assert_false($test_name, $this->import_as($usr_only, $msg_normal));
        $test_name = '... and names the user';
        $t->assert_text_contains($test_name, $msg_normal->all_message_text(), users::TEST_IMPORT_NAME);
        $test_name = '... and saves no user';
        $t->assert($test_name, $this->imported_ids($t), [0, 0]);

        $msg_admin = new user_message($t->usr_admin);
        $test_name = 'an admin may import an ip range and a user by the api';
        $t->assert_true($test_name, new import()->put_permitted($msg_admin));
        $this->import_as($json_str, $msg_admin);
        [$ip_id, $usr_id] = $this->imported_ids($t);
        $imp_txt = $msg_admin->all_message_text();
        $test_name = '... and the ip range is saved';
        $t->assert($test_name, $ip_id > 0, true, $t::TIMEOUT_LIMIT_IMPORT, $imp_txt);
        $test_name = '... and the user is saved';
        $t->assert($test_name, $usr_id > 0, true, $t::TIMEOUT_LIMIT_DB, $imp_txt);

        $ipr = new ip_range();
        $ipr->load_by_id($ip_id, $msg_admin);
        // negative: a normal user may not remove the block of an ip
        $test_name = 'a normal user may not delete the imported ip range';
        $del_msg_normal = new user_message($t->usr_normal);
        $t->assert_false($test_name, $ipr->del($del_msg_normal));
        $test_name = '... and is told';
        $t->assert_text_contains($test_name, $del_msg_normal->all_message_text(), ip_ranges::TEST_IMPORT);
        $test_name = '... but the admin';
        $del_msg = new user_message($t->usr_admin);
        $is_deleted = $ipr->del($del_msg);
        $t->assert($test_name, $is_deleted, true, $t::TIMEOUT_LIMIT_DB, $del_msg->text());
        $t->cleanup_change_log_of_deleted([$ipr]);
        $t->cleanup_test_user(users::TEST_IMPORT_NAME);
        $test_name = '... and nothing imported is left';
        $t->assert($test_name, $this->imported_ids($t), [0, 0]);
    }

    /**
     * @param string $json_str the import json
     * @param user_message $msg with the user who imports and to collect the problems
     * @return bool true if the json has been imported without a problem
     */
    private function import_as(string $json_str, user_message $msg): bool
    {
        $imp = new import();
        $imp->usr = $msg->usr;
        return $imp->put_json($json_str, $msg);
    }

    /**
     * @param test_cleanup $t the test environment with the system user
     * @return array the database id of the ip range and of the user of the import rights test, 0 if not saved
     */
    private function imported_ids(test_cleanup $t): array
    {
        $msg = new user_message($t->usr_system);
        $ipr = new ip_range();
        $usr = new user();
        return [
            $ipr->load_by_ip_addresses(ip_ranges::TEST_IMPORT, ip_ranges::TEST_IMPORT, $msg),
            $usr->load_by_name(users::TEST_IMPORT_NAME, $msg)
        ];
    }

    /**
     * the import of a json file through the json api, like the import button of the calculator editor does it: the
     * file of the climate change cost calculator, which the db setup has imported, is sent again, which changes no row,
     * so nothing needs a cleanup; the api imports as the admin of the session, so without the admin login the tests
     * are skipped with a warning
     *
     * @param test_cleanup $t the test environment with the admin session of api_login
     * @return void
     */
    function run_api_json(test_cleanup $t): void
    {
        global $mtr;
        $ts = 'db write import via the json api ';
        $t->subheader($ts . 'calculator file');
        // a run of selected tests has no admin session yet, so it is opened and closed here
        $own_login = $t->api_session_token() == '';
        // the session of a full run may have expired, e.g. while the pod was asleep for 11.7 hours during the install
        // of 2026-12-31, after which the json api refused these imports as of a user without login
        $t->api_login_renew();
        if ($t->api_session_token() == '') {
            // the admin login may time out during a full run (see test_base::login_admin_cookie)
            $t->dsp_warning('the json api import tests are skipped, because the admin login has not been possible');
        } else {
            $msg = new user_message($t->usr1);
            $lib = new library();
            $url = new html_base()->url_api(rest_ctrl::JSON);
            $json = json_decode(file_get_contents(cfg_files::CLIMATE_CHANGE_COSTS_FILE), true) ?? [];
            $page_name = $json[json_fields::SELECTION][0][json_fields::NAME] ?? '';
            $val_lst = $json[json_fields::VALUES] ?? [];
            $val_json = end($val_lst) ?: [];

            $test_name = 'the db setup has imported the page phrase of the calculator file';
            $page = new triple($t->usr1);
            $page->load_by_name($page_name, $msg);
            $page_id = $page->id();
            $t->assert_greater_zero($test_name, $page_id, test_base::TIMEOUT_LIMIT_DB);

            $test_name = 'the calculator file sent again to the json api is imported without a message';
            $answer = json_decode($t->api_call_timed(rest_ctrl::PUT, $url, $json), true) ?? [];
            $t->assert($test_name, $answer[json_fields::MSG] ?? '', '', $t::TIMEOUT_LIMIT_IMPORT);

            $test_name = '... and its page phrase is not added a second time';
            $page = new triple($t->usr1);
            $page->load_by_name($page_name, $msg);
            $t->assert($test_name, $page->id(), $page_id, test_base::TIMEOUT_LIMIT_DB);

            $test_name = '... and the last value of the file keeps its number';
            $val = new value($t->usr1);
            $val->load_by_names($val_json[json_fields::WORDS] ?? [], $msg);
            $t->assert($test_name, $val->number(), $val_json[json_fields::NUMBER] ?? null, test_base::TIMEOUT_LIMIT_DB);

            // negative: a part of the phraseData answer that is no import data e.g. of an export sent without a change
            $test_name = 'a json with the type of an export is refused by the json api';
            $export_part = [json_fields::TYPE_NAME => self::EXPORT_TYPE];
            $answer = json_decode($t->api_call_timed(rest_ctrl::PUT, $url, $export_part), true) ?? [];
            $unknown_var = [msg_id::VAR_NAME => json_fields::TYPE_NAME];
            $unknown_txt = $lib->msg_var_text([[msg_id::IMPORT_UNKNOWN_ELEMENT, $unknown_var]], $mtr);
            $t->assert_text_contains($test_name, $answer[json_fields::MSG] ?? '', $unknown_txt);
        }
        if ($own_login) {
            $t->api_logout();
        }
    }

    /**
     * the config import drops the cached config, because the cache is else renewed only by its age;
     * the drop removes the config cache rows of all users, which the next config load writes again
     *
     * @param test_cleanup $t the test environment
     * @param string $ts the name of the test section
     * @param import_file $imf the import object whose config cache drop is tested
     * @return void
     */
    private function assert_config_cache_drop(test_cleanup $t, string $ts, import_file $imf): void
    {
        $t->subheader($ts . 'config cache');
        $msg = new user_message($t->usr1);
        $cfg = new config_numbers($t->usr1);
        $cfg->load_cfg($msg, null, $t->usr1);
        $msg->reset();
        // only a pod that caches the config in the database has a cache row to drop
        $in_db = (CACHE_LOCATION == ENV_CACHE_DATABASE);
        if (!$in_db or !$cfg->cache_allowed(db_cache_types::SYSTEM_CONFIG)) {
            $t->dsp_warning('skipping the config cache drop test because this pod does not cache the config in the database');
        } else {
            $test_name = 'a config load caches the config of the user';
            $cac = new db_cache($t->usr1);
            $cac_id = $cac->load_by_type_and_user(db_cache_types::SYSTEM_CONFIG, $msg);
            $t->assert_greater($test_name, 0, $cac_id);
            $msg->reset();
            // the age of an answer built from the config is the age of the config values
            $test_name = '... and a load from the cache has the age of the cached config';
            $cfg = new config_numbers($t->usr1);
            $cfg->load_cfg($msg, null, $t->usr1);
            $snap = $cfg->snap_time?->format(DATE_ATOM);
            $cac_time = $cac->last_update?->format(DATE_ATOM);
            $t->assert($test_name, $snap, $cac_time);
            $msg->reset();
            // e.g. two requests of one user at the same time: the second updates the row that the first has added
            $test_name = 'an update of the cached config is saved';
            $cac->last_update = new DateTime();
            $sys_msg = new user_message(user::system());
            $sys_msg->log_test_only = true;
            $t->assert_true($test_name, $cac->save($sys_msg));
            $test_name = '... without a warning that the user ids do not match';
            $t->assert($test_name, $sys_msg->log_test_txt, '');
            $test_name = 'the answer of the config api is cached';
            $cac_page = new db_cache_page();
            $cfg_par = [url_var::CONFIG_PART => api::CONFIG_FRONTEND];
            $cfg_key = db_cache_page::api_key(config_numbers::class, $cfg_par, $t->usr1->id(), languages::DEFAULT_ID);
            $cac_page->save_json($cfg_key, self::CONFIG_ANSWER, new DateTime(), $msg);
            $t->assert($test_name, $cac_page->json_by_key($cfg_key, $msg), self::CONFIG_ANSWER);
            $msg->reset();
            $test_name = 'the drop of the config cache removes the cached config';
            $data_key = db_cache_page::api_key(phrase_data::class, [url_var::ID => word_names::TEST_ADD_ID], $t->usr1->id(), languages::DEFAULT_ID);
            $cac_page->save_json($data_key, self::CONFIG_ANSWER, new DateTime(), $msg);
            $imf->drop_config_cache($t->usr1, $msg);
            $cac = new db_cache($t->usr1);
            $cac_id = $cac->load_by_type_and_user(db_cache_types::SYSTEM_CONFIG, $msg);
            $t->assert($test_name, $cac_id, 0);
            $test_name = '... and the cached answer of the config api';
            $t->assert_null($test_name, $cac_page->json_by_key($cfg_key, $msg));
            // negative: the answer of a data api does not depend on the config
            $test_name = '... but keeps the answer of a data api';
            $t->assert($test_name, $cac_page->json_by_key($data_key, $msg), self::CONFIG_ANSWER);
            $cac_page->del_api(phrase_data::class, $msg, $t->usr1->id());
            $msg->reset();
            // negative: a drop without a cached config finds nothing to remove and reports no error
            $test_name = '... and a second drop without a cached config reports no error';
            $imf->drop_config_cache($t->usr1, $msg);
            $t->assert_msg($test_name, $msg);
            $msg->reset();
        }
    }

    /**
     * replace the types cache with a test row, so that the test can see if an import removes it
     *
     * @param user_message $msg to report a problem of the cache write
     * @return bool true if the test row is in the database
     */
    private function fill_types_cache(user_message $msg): bool
    {
        $cac = new db_cache(user::system());
        $cac->del_types($msg);
        $snap_time = new DateTime(db_cache_tests::TV_TYPES_SNAP_TIME);
        new ui_config()->cache_entry(db_cache_tests::TV_TYPES_JSON, $snap_time)->save($msg);
        return $this->types_cached($msg);
    }

    /**
     * @param user_message $msg to report a problem of the cache read
     * @return bool true if the database has a types cache row, independent of its age
     */
    private function types_cached(user_message $msg): bool
    {
        return new db_cache(user::system())->load_by_type_id(db_cache_types::TYPES_ID, $msg) > 0;
    }

    /**
     * remove the triple and the words of the types cache imports
     *
     * @param test_cleanup $t the test environment
     * @param user_message $msg to report a problem of the delete
     * @return void
     */
    private function del_types_cache_test_phrases(test_cleanup $t, user_message $msg): void
    {
        $trp = new triple($t->usr1);
        $trp->load_by_name(triple_names::SYSTEM_TEST_ADD, $msg);
        if ($trp->id() > 0) {
            $trp->del($msg);
        }
        foreach ([word_names::TEST_ADD, word_names::TEST_ADD_TO] as $wrd_name) {
            $wrd = new word($t->usr1);
            $wrd->load_by_name($wrd_name, $msg);
            if ($wrd->id() > 0) {
                $wrd->del($msg);
            }
        }
    }

    /**
     * test creating a sandbox named object via json import
     * and update and delete it
     *
     * @param test_cleanup $t the test object to collect the test results
     * @param string $ts the test section name just for the log header
     * @param sandbox_named|sandbox_link_named|type_object|user $sbx the named sandbox object e.g. word or type_object for verbs or sandbox_link_named for triples or user
     * @param string $add_name the name of the added test object
     * @param string $description the description used for testing
     * @param string $filename base file name for the create, update and delete json message file
     * @return void the result is documented in the test object $t
     */
    function assert_import_json_named(
        test_cleanup                                      $t,
        string                                            $ts,
        sandbox_named|sandbox_link_named|type_object|user $sbx,
        string                                            $add_name,
        string                                            $description,
        string                                            $filename,
        user|null                                         $usr_req = null
    ): void
    {
        global $db_con;

        if ($usr_req == null) {
            $usr_req = $t->usr1;
        }

        // set_class takes the default query user from the db connection (sql_db::usr_req), so the
        // requesting user is swapped in on the connection for the import duration and restored on exit
        $prev_usr_req = $db_con?->usr_req;
        if ($db_con !== null) {
            $db_con->usr_req = $usr_req;
        }

        $lib = new library();
        $imf = new import_file();
        $msg = new user_message($t->usr1);

        $name = $lib->class_to_name($sbx::class);
        $t->subheader($ts . $name);

        $test_name = 'import the test ' . $name;
        $imp_msg = new user_message($usr_req);
        $imf->json_file($filename . test_files::JSON, $usr_req, $imp_msg, false);
        $t->assert_true($test_name . ' ' . $imp_msg->all_message_text(), $imp_msg->is_ok());
        $test_name = 'test if the ' . $name . ' has been added to the database';
        $sbx->load_by_name($add_name, $msg);
        // the check follows a full json import (charged here because assert_true above returns early
        // on success without resetting the timer), so a multi db timeout is used to avoid a false timeout
        $t->assert_greater_zero($test_name, $sbx->id(), test_base::TIMEOUT_LIMIT_DB_MULTI);

        $test_name = 'add the description to the test ' . $name . ' via import';
        $imp_msg = new user_message($usr_req);
        $imf->json_file($filename . test_files::IMPORT_UPDATE_EXT . test_files::JSON, $usr_req, $imp_msg, false);
        $t->assert_true($test_name . ' ' . $imp_msg->all_message_text(), $imp_msg->is_ok());
        $test_name = 'test if the description has been added in the database';
        $sbx->load_by_name($add_name, $msg);
        $t->assert($test_name, $sbx->description, $description, test_base::TIMEOUT_LIMIT_DB);
        if ($sbx instanceof sandbox_named or $sbx instanceof sandbox_link_named) {
            $this->assert_import_json_user_only($t, $sbx, $add_name, $description, $filename);
        }

        // the undo file sets "excluded": true, which the import handles like a del() of the object
        // (docs/llm/delete.md): an object that nobody else uses is deleted, a used one only excluded
        // for the requesting user; checked before the undo, like del() does
        // a user is deleted the same way by user::del, if the user has never been used
        $is_used = false;
        if ($sbx instanceof sandbox_named or $sbx instanceof sandbox_link_named) {
            $is_used = $sbx->used_by_someone_else($msg);
        } elseif ($sbx instanceof user) {
            $is_used = !$sbx->never_used();
        }
        $test_name = 'remove the test ' . $name . ' via import';
        $imp_msg = new user_message($usr_req);
        $imf->json_file($filename . test_files::IMPORT_UNDO_EXT . test_files::JSON, $usr_req, $imp_msg, false);
        $t->assert_true($test_name . ' ' . $imp_msg->all_message_text(), $imp_msg->is_ok());
        $sbx->load_by_name($add_name, $msg);
        if ($sbx::class == verb::class) {
            // TODO Prio 3 maybe check also for verbs, which as a type object have no is_excluded yet
            log_debug('the removal of a verb via import is not checked');
        } elseif (!$is_used) {
            $test_name = 'test if the unused test ' . $name . ' has been deleted from the database';
            // a row that is left names its state, so that the failing run shows if del() has only
            // excluded it, has refused it or has not been reached at all
            $left_reason = '';
            if ($sbx->id() != 0) {
                $left_reason = 'excluded: ' . var_export($sbx->is_excluded(), true);
                if ($sbx instanceof sandbox_named or $sbx instanceof sandbox_link_named) {
                    $left_reason .= ', owner id: ' . $sbx->owner_id()
                        . ', user id: ' . $sbx->get_user()->id()
                        . ', used by someone else now: ' . var_export($sbx->used_by_someone_else($msg), true);
                }
                $left_reason .= ', import message: ' . $imp_msg->all_message_text();
            }
            $t->assert($test_name, $sbx->id(), 0, test_base::TIMEOUT_LIMIT_DB, $left_reason);
        } else {
            // a sandbox object that someone else uses stays for the others and is only excluded for the user
            $test_name = 'test if the test ' . $name . ' has been excluded in the database';
            $t->assert($test_name, $sbx->is_excluded(), true, test_base::TIMEOUT_LIMIT_DB);
        }

        $test_name = 'remove the test ' . $name . ' directly as fallback to cleanup the database';
        $sbx->load_by_name($add_name, $msg);
        if ($sbx->id() > 0) {
            if ($sbx::class == verb::class) {
                $sbx->set_user($usr_req);
            }
            $sbx->del($msg);
        }
        $sbx->load_by_name($add_name, $msg);
        $t->assert($test_name, $sbx->id(), 0, test_base::TIMEOUT_LIMIT_DB);

        if ($db_con !== null) {
            $db_con->usr_req = $prev_usr_req;
        }
    }

    /**
     * test that the import of a user who is not the owner changes the object only for this user, e.g. so that the
     * import of the 0.0.2 sample does not change the base data, and that the import of the standard again removes
     * the row of this user, so that the object is not used by someone else for the undo test
     *
     * @param test_cleanup $t the test object with the second test user
     * @param sandbox_named|sandbox_link_named $sbx the object of the owner with the description of the update file
     * @param string $add_name the name of the test object
     * @param string $description the description of the update file
     * @param string $filename base file name of the update json message file
     */
    private function assert_import_json_user_only(
        test_cleanup                     $t,
        sandbox_named|sandbox_link_named $sbx,
        string                           $add_name,
        string                           $description,
        string                           $filename
    ): void
    {
        global $db_con;

        $prev_usr_req = $db_con?->usr_req;
        if ($db_con !== null) {
            $db_con->usr_req = $t->usr2;
        }
        $upd_json = file_get_contents($filename . test_files::IMPORT_UPDATE_EXT . test_files::JSON);
        $other = $description . self::OTHER_USER_EXT;
        $msg = new user_message($t->usr2);
        $sbx_other = new ($sbx::class)($t->usr2);

        $test_name = 'another user imports another description';
        $imp_msg = new user_message($t->usr2);
        $imported = $this->import_as(str_replace($description, $other, $upd_json), $imp_msg);
        $t->assert_true($test_name . ' ' . $imp_msg->all_message_text(), $imported);
        $test_name = '... which this user sees';
        $sbx_other->load_by_name($add_name, $msg);
        $t->assert($test_name, $sbx_other->description, $other, test_base::TIMEOUT_LIMIT_DB);
        $test_name = '... but not the owner';
        $sbx->load_by_name($add_name, $msg);
        $t->assert($test_name, $sbx->description, $description, test_base::TIMEOUT_LIMIT_DB);
        $test_name = '... and the import of the standard by this user removes the row of this user';
        $imp_msg = new user_message($t->usr2);
        $this->import_as($upd_json, $imp_msg);
        $sbx_other->load_by_name($add_name, $msg);
        $t->assert($test_name, $sbx_other->has_usr_cfg(), false, test_base::TIMEOUT_LIMIT_DB,
            $imp_msg->all_message_text());
        if ($sbx instanceof formula) {
            $this->assert_import_formula_elements($t, $sbx, $sbx_other, $upd_json, $description);
        }

        if ($db_con !== null) {
            $db_con->usr_req = $prev_usr_req;
        }
    }

    /**
     * test that a user can import another description for a triple without a given name that another user has added,
     * like the full load does it e.g. for "gram" per "kWh"
     *
     * @param test_cleanup $t the test object with the second test user
     */
    private function assert_import_unnamed_triple(test_cleanup $t): void
    {
        global $db_con;

        $prev_usr_req = $db_con->usr_req;
        $json = json_decode(file_get_contents(test_files::IMPORT_TRIPLE_LINK_RENAME_1 . test_files::JSON), true);
        unset($json[json_fields::TRIPLES][0][json_fields::NAME]);
        $json[json_fields::TRIPLES][0][json_fields::DESCRIPTION] = triple_names::SYSTEM_TEST_ADD_COM;
        $std_json = json_encode($json);
        $other = triple_names::SYSTEM_TEST_ADD_COM . self::OTHER_USER_EXT;
        $json[json_fields::TRIPLES][0][json_fields::DESCRIPTION] = $other;
        $name = word_names::TEST_ADD . ' (' . word_names::TEST_ADD_TO . ')';

        $test_name = 'import a triple without a name';
        $msg = new user_message($t->usr1);
        $imported = $this->import_as($std_json, $msg);
        $t->assert_true($test_name . ' ' . $msg->all_message_text(), $imported);
        $trp = new triple($t->usr1);
        $trp->load_by_name($name, $msg);
        $t->assert_greater_zero($test_name, $trp->id(), test_base::TIMEOUT_LIMIT_DB);

        $db_con->usr_req = $t->usr2;
        $test_name = 'another user imports another description for it';
        $msg_other = new user_message($t->usr2);
        $imported = $this->import_as(json_encode($json), $msg_other);
        $t->assert_true($test_name . ' ' . $msg_other->all_message_text(), $imported);
        $test_name = '... which this user sees';
        $trp_other = new triple($t->usr2);
        $trp_other->load_by_id($trp->id(), $msg_other);
        $t->assert($test_name, $trp_other->description, $other, test_base::TIMEOUT_LIMIT_DB);
        $test_name = '... but not the owner';
        $trp->load_by_id($trp->id(), $msg);
        $t->assert($test_name, $trp->description, triple_names::SYSTEM_TEST_ADD_COM, test_base::TIMEOUT_LIMIT_DB);

        // cleanup: the import of the standard removes the row of the second user, so that the owner can delete it
        $this->import_as($std_json, $msg_other);
        $db_con->usr_req = $prev_usr_req;
        $trp->del($msg);
    }

    /**
     * test that the import of the standard formula by a user who is not the owner removes the formula elements of this
     * user, but only if the owner has elements, because without any element no search finds the formula by its terms;
     * the test formula is left without elements of the owner, because the caller deletes it
     *
     * @param test_cleanup $t the test object with the second test user
     * @param formula $frm the formula as seen by the owner
     * @param formula $frm_other the formula as seen by the second test user
     * @param string $upd_json the import json with the standard description
     * @param string $description the standard description
     */
    private function assert_import_formula_elements(
        test_cleanup $t,
        formula      $frm,
        formula      $frm_other,
        string       $upd_json,
        string       $description
    ): void
    {
        $msg = new user_message($t->usr2);
        $other_json = str_replace($description, $description . self::OTHER_USER_EXT, $upd_json);

        $test_name = 'the import of an own description adds the formula elements of this user';
        $this->import_as($other_json, new user_message($t->usr2));
        $elm_nbr = $frm_other->load_element_list($msg)->count();
        $t->assert_greater_zero($test_name, $elm_nbr, test_base::TIMEOUT_LIMIT_IMPORT);
        $test_name = '... and the import of the standard removes them';
        $this->import_as($upd_json, new user_message($t->usr2));
        $elm_nbr = $frm_other->load_element_list($msg)->count();
        $t->assert($test_name, $elm_nbr, 0, test_base::TIMEOUT_LIMIT_IMPORT);
        $test_name = '... but not the elements of the owner';
        $elm_nbr = $frm->load_element_list($msg)->count();
        $t->assert_greater_zero($test_name, $elm_nbr, test_base::TIMEOUT_LIMIT_DB);

        // negative: e.g. a formula that the owner has created without an import has no elements of the owner
        $test_name = '... and keeps the elements of this user if the owner has none';
        $frm->delete_elements($msg);
        $this->import_as($other_json, new user_message($t->usr2));
        $this->import_as($upd_json, new user_message($t->usr2));
        $elm_nbr = $frm_other->load_element_list($msg)->count();
        $t->assert_greater_zero($test_name, $elm_nbr, test_base::TIMEOUT_LIMIT_IMPORT);
    }

    /**
     * test creating a sandbox named object via json import
     * and update and delete it
     *
     * @param test_cleanup $t the test object to collect the test results
     * @param string $ts the test section name just for the log header
     * @param sandbox_value $sbx the value or result sandbox object
     * @param string $add_name the name of the added test object
     * @param string $description the description used for testing
     * @param string $filename base file name for the create, update and delete json message file
     * @return void the result is documented in the test object $t
     */
    function assert_import_json_value(
        test_cleanup  $t,
        string        $ts,
        sandbox_value $sbx,
        string        $add_name,
        string        $description,
        string                                            $filename
    ): void
    {

        $lib = new library();
        $imf = new import_file();
        $msg = new user_message($t->usr1);

        $name = $lib->class_to_name($sbx::class);
        $t->subheader($ts . $name);

        $test_name = 'import the test ' . $name;
        $imp_msg = new user_message($t->usr1);
        $imf->json_file($filename, $t->usr1, $imp_msg, false);
        $t->assert_true($test_name, $imp_msg->is_ok());
        $test_name = 'test if the ' . $name . ' has been added to the database';
        $sbx->load_by_names([$add_name], $msg);
        // the check follows a full json import (charged here because assert_true above returns early
        // on success without resetting the timer), so a multi db timeout is used to avoid a false timeout
        $t->assert_greater_zero($test_name, $sbx->id(), test_base::TIMEOUT_LIMIT_DB_MULTI);

        $test_name = 'add the description to the test ' . $name . ' via import';
        $imp_msg = new user_message($msg->usr);
        $imf->json_file($filename . test_files::IMPORT_UPDATE_EXT, $msg->usr, $imp_msg, false);
        $t->assert_true($test_name, $imp_msg->is_ok());
        $test_name = 'test if the description has been added in the database';
        $sbx->load_by_names([$add_name], $msg);
        $t->assert($test_name, $sbx->get_description(), $description, test_base::TIMEOUT_LIMIT_DB);

        $test_name = 'remove the test ' . $name . ' via import';
        $imp_msg = new user_message($msg->usr);
        $imf->json_file($filename . test_files::IMPORT_UNDO_EXT, $msg->usr, $imp_msg, false);
        $t->assert_true($test_name, $imp_msg->is_ok());
        $test_name = 'test if the test ' . $name . ' has been deleted from the database';
        $sbx->load_by_names([$add_name], $msg);
        $t->assert($test_name, $sbx->id(), 0, test_base::TIMEOUT_LIMIT_DB);

        $test_name = 'remove the test ' . $name . ' directly as fallback to cleanup the database';
        $sbx->load_by_names([$add_name], $msg);
        if ($sbx->id() > 0) {
            $sbx->del($msg);
        }
        $sbx->load_by_names([$add_name], $msg);
        $t->assert($test_name, $sbx->id(), 0, test_base::TIMEOUT_LIMIT_DB);
    }

}