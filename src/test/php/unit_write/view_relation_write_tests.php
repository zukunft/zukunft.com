<?php

/*

    test/php/unit_write/view_relation_write_tests.php - write test for view to view relations
    -------------------------------------------------

    perform some special case database write test additional to the horizontal tests
  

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

include_once paths::SHARED_CONST . 'views.php';
include_once paths::SHARED_ENUM . 'languages.php';
include_once test_paths::CREATE . 'test_db_load.php';
include_once test_paths::UNIT_WRITE . 'language_write_tests.php';

use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\test\php\create\test_db_load;
use Zukunft\ZukunftCom\test\php\create\test_views;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;

class view_relation_write_tests
{

    function run(test_cleanup $t): void
    {

        // init
        $t_msk = new test_views($t);
        $t_db = new test_db_load($t);
        $msg = new user_message($t->usr1);

        // start the test section (ts)
        $ts = 'db write view relation ';
        $t->header($ts);

        $t->subheader($ts . 'for ' . views::TEST_ADD_NAME);
        $t->assert_write_link($t_msk->view_relation_test_views_add());

        // the description in another language (docs/llm/dev-log/2026-12-09_language_L4a.md)
        $t->subheader($ts . 'translation');
        $msk_rel = $t_msk->view_relation_test_views_add();
        $msk_rel->set_parent($t_db->test_view(views::TEST_ADD_NAME, $t->usr1, $msg));
        $msk_rel->set_child($t_db->test_view(views::TEST_CHILD_NAME, $t->usr1, $msg));
        $msk_rel->save($msg);
        $txt_de = views::TEST_ADD_COM . ' ' . languages::TRANSLATE;
        new language_write_tests()->run_description_translation($t, $msk_rel, $txt_de);

        // cleanup through the logged delete; the change log rows go with the cleanup of the reserved test names
        $test_name = 'the view relation of the translation test and its views are removed again';
        $msk_rel->del($msg);
        $t_db->del_view(views::TEST_CHILD_NAME, $t->usr1, $msg);
        $t_db->del_view(views::TEST_ADD_NAME, $t->usr1, $msg);
        $t->assert_msg($test_name, $msg, $t::TIMEOUT_LIMIT_DB_MULTI);
        $msg->reset();
    }

}