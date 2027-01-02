<?php

/*

    test/php/unit_write/source_tests.php - write test SOURCES to the database and check the results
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
use Zukunft\ZukunftCom\test\php\const\paths as test_paths;

include_once paths::SHARED_CONST . 'sources.php';
include_once paths::SHARED_ENUM . 'languages.php';
include_once test_paths::UNIT_WRITE . 'language_write_tests.php';

use Zukunft\ZukunftCom\main\php\cfg\ref\source;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\const\sources;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\test\php\create\test_db_load;
use Zukunft\ZukunftCom\test\php\create\test_mappers;
use Zukunft\ZukunftCom\test\php\create\test_sources;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;

class source_write_tests
{

    function run(test_cleanup $t): void
    {

        // init
        $t_src = new test_sources($t);
        $msg = new user_message($t->usr1);

        // start the test section (ts)
        $ts = 'db write source ';
        $t->header($ts);

        $t->subheader($ts . 'prepared');
        $test_name = 'add source ' . sources::SYSTEM_TEST_ADD_VIA_FUNC . ' via sql function';
        $t->assert_write_via_func_or_sql($test_name, $t_src->source_add_by_func(), true);

        $t->subheader($ts . 'for ' . sources::SYSTEM_TEST_ADD);
        $t->assert_write_named($t_src->source_filled_add(), sources::SYSTEM_TEST_ADD, $msg);

        $t->subheader($ts . 'same name with another link');
        $test_name = 'add the test source with its url';
        $src = $t_src->source_filled_add();
        $t->assert_true($test_name, $src->save($msg));
        $msg->reset();

        $test_name = 'adding the same source name with another url is rejected';
        $src_other = $t_src->source_add_other_url();
        $t->assert_false($test_name, $src_other->save($msg));
        $msg->reset();

        $test_name = '... and the existing source keeps its url';
        $src_db = new source($t->usr1);
        $src_db->load_by_name(sources::SYSTEM_TEST_ADD, $msg);
        $t->assert($test_name, $src_db->url, sources::BFS_ULR);
        $msg->reset();

        $test_name = 'add a second source with another url';
        $src_ren = $t_src->source_renamed_other_url();
        $t->assert_true($test_name, $src_ren->save($msg));
        $msg->reset();

        $test_name = 'renaming it to the name of the first source is rejected';
        $src_ren->set_name(sources::SYSTEM_TEST_ADD);
        $t->assert_false($test_name, $src_ren->save($msg));
        $msg->reset();

        $test_name = '... and the second source keeps its name';
        $src_db = new source($t->usr1);
        $src_db->load_by_id($src_ren->id(), $msg);
        $t->assert($test_name, $src_db->name(), sources::SYSTEM_TEST_RENAMED);
        $msg->reset();

        // the description in another language (docs/llm/dev-log/2026-12-09_language_L4a.md)
        $t->subheader($ts . 'translation');
        $src_db = new source($t->usr1);
        $src_db->load_by_name(sources::SYSTEM_TEST_ADD, $msg);
        $txt_de = sources::SYSTEM_TEST_ADD_COM . ' ' . languages::TRANSLATE;
        new language_write_tests()->run_description_translation($t, $src_db, $txt_de);

        /*
        TODO Prio 2 remove but check upfront the replacement


        // check if undo all specific changes removes the user source
        $src_usr2 = new source($t->usr2);
        $src_usr2->load_by_name(sources::TN_RENAMED, source::class);
        $src_usr2->set_url(sources::TU_ADD);
        $src_usr2->description = sources::TD_ADD;
        $src_usr2->save($usr_msg);
        $result = $usr_msg->get_last_message();
        $target = '';
        $t->assert('source->save undo the user source fields beside the name for "' . sources::TN_RENAMED . '"', $result, $target, $t::TIMEOUT_LIMIT_DB_MULTI);

        // check if a user-specific source changes have been saved
        $src_usr2_reloaded = new source($t->usr2);
        $src_usr2_reloaded->load_by_name(sources::TN_RENAMED, source::class);
        $result = $src_usr2_reloaded->url();
        $target = sources::TU_ADD;
        $t->assert('source->load url for "' . sources::TN_RENAMED . '" unchanged now also for user 2', $result, $target);
        $result = $src_usr2_reloaded->description;
        $target = sources::TD_ADD;
        $t->assert('source->load description for "' . sources::TN_RENAMED . '" unchanged now also for user 2', $result, $target);

        // clean up by deleting all add test sources
        $src_usr2_reloaded->del($usr_msg);
        $src_renamed->del($usr_msg);

        */

        // TODO Prio 2 create and check the display functions
        // TODO Prio 1 test the import of a source with a non system with the code id and check if the warning message is created and the update is rejected
        // TODO Prio 2 test the import of a source with the code id does not create a warning if the code_id already matches
        // TODO Prio 1 test if the import does not change the code_id if a normal user imports a source

        // cleanup - fallback delete
        $src = new source($t->usr1);
        foreach (sources::TEST_SOURCES as $src_name) {
            $t->write_named_cleanup($src, $src_name);
        }

    }

    function create_test_sources(test_cleanup|a_selected_test $t): void
    {
        $t_db = new test_db_load($t);

        // start the test section (ts)
        $ts = 'db create test sources ';
        $t->header($ts);

        $t_db->test_source(sources::WIKIDATA);

    }

}