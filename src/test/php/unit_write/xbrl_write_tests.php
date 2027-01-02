<?php

/*

    test/php/unit_write/xbrl_write_tests.php - test the database import of a converted XBRL fileset
    ----------------------------------------

    unpacks the XBRL fileset zip, creates the import json in the fileset folder,
    imports the json again into the database that the development reset has loaded it into
    (all_unit_write_tests::run_db_recreate) and checks that nothing changes and that the values can be loaded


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

namespace Zukunft\ZukunftCom\test\php\unit_write;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;
use Zukunft\ZukunftCom\test\php\const\paths as test_paths;

include_once paths::MODEL_CONST . 'files.php';
include_once paths::MODEL_IMPORT . 'import_convert_xbrl.php';
include_once paths::MODEL_IMPORT . 'import_file.php';
include_once paths::SHARED_TYPES . 'verbs.php';
include_once paths::SHARED . 'library.php';
include_once test_paths::CONST . 'files.php';
include_once test_paths::CONST . 'triple_names.php';
include_once test_paths::CONST . 'word_names.php';
include_once test_paths::UTILS . 'test_base.php';

use Zukunft\ZukunftCom\main\php\cfg\const\files;
use Zukunft\ZukunftCom\main\php\cfg\import\import_convert_xbrl;
use Zukunft\ZukunftCom\main\php\cfg\import\import_file;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\test\php\const\files as test_files;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;
use Zukunft\ZukunftCom\test\php\utils\test_base;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;

class xbrl_write_tests
{

    // the seed declaration of "exchange rate" (economics.json), which the converted ABB fileset must repeat
    const array EXCHANGE_RATE_DECLARATION = [
        json_fields::NAME => triple_names::EXCHANGE_RATE,
        json_fields::EX_FROM => word_names::RATE,
        json_fields::EX_VERB => verbs::OF_NAME,
        json_fields::EX_TO => word_names::EXCHANGE,
    ];

    // the fields of the link of a triple, so that two declarations are compared without their description
    const array LINK_FIELDS = [json_fields::EX_FROM => 0, json_fields::EX_VERB => 1, json_fields::EX_TO => 2];

    // the temp folder in which the fileset is unpacked and converted
    const string TEMP_FOLDER_PREFIX = 'zukunft_xbrl_';

    function run(test_cleanup $t): void
    {

        // init
        $msg = new user_message($t->usr1);

        // start the test section (ts)
        $ts = 'db write xbrl ';
        $t->header($ts);

        // unpack the fileset and create the import json in the fileset folder
        // not in the test resources, because the web user, who runs the tests of the install, cannot write there
        $test_name = 'create the import json from the XBRL fileset';
        $conv_xbrl = new import_convert_xbrl;
        $tmp_dir = sys_get_temp_dir() . DIRECTORY_SEPARATOR . uniqid(self::TEMP_FOLDER_PREFIX);
        $folder = $conv_xbrl->unzip(
            test_files::IMPORT_XBRL_ABB_2013_ZIP,
            $tmp_dir,
            ''
        );
        $json_path = $conv_xbrl->convert_folder_to_file($folder, $conv_xbrl->instance_file_name('2013'), $msg, test_base::TEST_TIMESTAMP);
        $t->assert($test_name, basename($json_path), basename(test_files::IMPORT_XBRL_ABB_2013));
        $json_text = file_get_contents($json_path);
        $json_array = json_decode($json_text, true);

        // every pod imports the copy of the converted json in the main resources (import_file::import_xbrl_data),
        // so a converter change must also change this copy, which is then loaded by the next reset
        $test_name = 'the XBRL json of the db setup is the converted fileset';
        $t->assert_file($test_name, $json_text, files::XBRL_ABB_2013_FILE);
        $test_name = '... and so is the copy of the test resources';
        $t->assert_file($test_name, $json_text, test_files::IMPORT_XBRL_ABB_2013);

        // the ABB 2013 fileset has no conflicting facts, so that a conflict e.g. after a change of the
        // concept decomposition shows up; the facts in two currencies are no conflict (see facts_json)
        $test_name = 'the convert reports no conflicting facts of the fileset';
        $t->assert($test_name, $msg->all_message_text(), '');

        // a concept that the base setup defines as a triple keeps the link of the seed, because the import cannot change it
        $test_name = 'the import json declares "' . triple_names::EXCHANGE_RATE . '" with the link of the seed';
        $trp_by_name = array_column($json_array[json_fields::TRIPLES] ?? [], null, json_fields::NAME);
        $exchange_rate = $trp_by_name[triple_names::EXCHANGE_RATE] ?? [];
        $t->assert($test_name, $exchange_rate, self::EXCHANGE_RATE_DECLARATION);

        // negative: the triple "equity method", which the seed triple "equity method investments" links to, is no word
        $test_name = '... and "' . triple_names::EQUITY_METHOD . '" is not declared as a word';
        $wrd_names = array_column($json_array[json_fields::WORDS] ?? [], json_fields::NAME);
        $t->assert_contains_not($test_name, $wrd_names, triple_names::EQUITY_METHOD);

        // a link that two concepts create keeps the name that the other triples use
        $test_name = 'the import json declares "' . triple_names::CASH_CASH . '"';
        $trp_names = array_keys($trp_by_name);
        $t->assert_contains($test_name, $trp_names, triple_names::CASH_CASH);

        // a phrase of the main data is used as it is, also if the concept name writes it in lower case (known_phrases)
        $test_name = 'the import json uses the word "' . word_names::AFRICA . '" of the main data';
        $t->assert_contains($test_name, $wrd_names, word_names::AFRICA);
        // negative: no second word in lower case for the same phrase
        $test_name = '... and not a word "' . strtolower(word_names::AFRICA) . '"';
        $t->assert_contains_not($test_name, $wrd_names, strtolower(word_names::AFRICA));
        // the triple "low-voltage" of share_buy_sell_abb.json, also if the concept name joins its words
        $test_name = 'the import json links "' . triple_names::LOW_VOLTAGE_PRODUCTS . '" like the test import of ABB';
        $abb_json = json_decode(file_get_contents(test_files::IMPORT_ABB_2013), true);
        $abb_by_name = array_column($abb_json[json_fields::TRIPLES] ?? [], null, json_fields::NAME);
        $link = fn(array $trp): array => array_intersect_key($trp, self::LINK_FIELDS);
        $xbrl_link = $link($trp_by_name[triple_names::LOW_VOLTAGE_PRODUCTS] ?? []);
        $t->assert($test_name, $xbrl_link, $link($abb_by_name[triple_names::LOW_VOLTAGE_PRODUCTS] ?? []));
        // negative: no triple of the two words that the main data joins by a hyphen
        $test_name = '... and no triple "' . triple_names::LOW_AND_VOLTAGE . '"';
        $t->assert_contains_not($test_name, $trp_names, triple_names::LOW_AND_VOLTAGE);

        // the database setup has imported the json already (import_file::import_xbrl_data),
        // so a second import as the same system user and without overwriting a filled field reports
        // any difference between the converted json and the database e.g. after a converter change
        // without a new reset; nothing is added, so nothing needs to be removed after the test
        $test_name = 'the XBRL fileset json is imported again without changes';
        $imf = new import_file();
        $imp_msg = new user_message(user::system());
        $imf->json_file($json_path, user::system(), $imp_msg, false, false, true);
        $t->assert_msg($test_name, $imp_msg, $t::TIMEOUT_LIMIT_IMPORT);
        new library()->dir_remove($tmp_dir);

        // check that the imported values can be loaded from the database
        $test_name = 'load the imported total sales value';
        $total_json = end($json_array[json_fields::VALUES]);
        $val = $this->load_value_by_names($t, $total_json[json_fields::WORDS]);
        $t->assert($test_name, $val?->number(), floatval($total_json[json_fields::NUMBER]));
    }

    /**
     * load a value from the database by the phrase names of the import json
     *
     * @param test_cleanup $t the test environment with the test user
     * @param array $names the phrase names that select the value
     * @return value|null the loaded value or null if the names select no value in the database
     */
    private function load_value_by_names(test_cleanup $t, array $names): ?value
    {
        $msg = new user_message();
        $phr_lst = new phrase_list($t->usr1);
        $phr_lst->load_by_names(array_unique($names), $msg);
        $val = new value($t->usr1);
        // the value keeps the group id also if nothing is found, so only the load result tells
        if ($val->load_by_grp($phr_lst->get_grp_id($msg), $msg)) {
            return $val;
        } else {
            return null;
        }
    }

}
