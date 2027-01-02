<?php

/*

    test/php/integration/export_tests.php - TESTing of the EXPORT functions
    -------------------------------------
  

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

use Zukunft\ZukunftCom\main\php\cfg\const\paths;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;

include_once paths::SHARED_CONST . 'words.php';

use Zukunft\ZukunftCom\main\php\cfg\export\xml;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\service\export\json_io;
use Zukunft\ZukunftCom\test\php\const\word_names;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;

function run_export_test(test_cleanup $t): void
{
        $msg = new user_message();

    // start the test section (ts)
    $ts = 'integration export ';
    $t->header($ts);

    $t->subheader($ts . 'xml');

    $phr_lst = new phrase_list($t->usr1);
    $phr_lst->load_by_names(array(word_names::MATH), $msg);
    $xml_export = new xml($t->usr1);
    $result = $xml_export->export_by_phrase_list($phr_lst, $msg, $t->usr1);
    $target = 'mathematics';
    // the xml export reads the phrases from the database, so a semi page timeout is used to avoid a false timeout
    $t->dsp_contains(', xml->export for ' . $phr_lst->dsp_id() . ' contains at least ' . $target, $target, $result, $t::TIMEOUT_LIMIT_PAGE_SEMI);

    $t->subheader($ts . 'json');

    $json_export = new json_io($t->usr1, $phr_lst);
    $result = $json_export->export($msg);
    $target = 'mathematics';
    $t->dsp_contains(', json->export for ' . $phr_lst->dsp_id() . ' contains at least ' . $target, $target, $result, $t::TIMEOUT_LIMIT_PAGE);

}
