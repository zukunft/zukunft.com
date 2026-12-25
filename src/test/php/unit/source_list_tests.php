<?php

/*

    test/unit/source_list_tests.php - unit testing for source lists
    -------------------------------
  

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

use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\ref\source_list;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;

class source_list_tests
{
    function run(test_cleanup $t): void
    {


        // init for source list
        $sc = new sql_creator();
        $t->name = 'source_list->';

        // start the test section (ts)
        $ts = 'unit source list ';
        $t->header($ts);

        $t->subheader($ts . 'sql read');
        $test_name = 'load sources by ids';
        $src_lst = new source_list($t->usr1);
        $trm_ids = array(1, 2, 3);
        $t->assert_sql_by_ids($test_name, $sc, $src_lst, $trm_ids);
        $src_lst = new source_list($t->usr1);
        $t->assert_sql_like($sc, $src_lst);
        $test_name = 'the sources are read with the changes of the user of the list';
        $sc->reset(sql_db::POSTGRES);
        $src_lst = new source_list($t->usr2);
        $qp = $src_lst->load_sql_by_ids($sc, $trm_ids);
        $usr_id = intval(reset($qp->par));
        $t->assert($test_name, $usr_id, $t->usr2->id());
        // negative: not with the changes of a fixed user, e.g. the default user of the sql creator
        $test_name = '... and not with the changes of another user';
        $other_qp = new source_list($t->usr1)->load_sql_by_ids($sc, $trm_ids);
        $other_usr_id = intval(reset($other_qp->par));
        $t->assert_not($test_name, $other_usr_id, $t->usr2->id());

    }

}

