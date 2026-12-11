<?php

/*

    test/php/unit_read/phrase.php - database unit testing of the phrase functions
    -----------------------------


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

namespace Zukunft\ZukunftCom\test\php\unit_read;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;

include_once paths::SHARED_TYPES . 'phrase_types.php';
include_once paths::SHARED_CONST . 'triples.php';
include_once paths::SHARED_CONST . 'words.php';

use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_type;
use Zukunft\ZukunftCom\main\php\shared\const\triples;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types as phrase_type_shared;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;

class phrase_read_tests
{

    function run(test_cleanup $t): void
    {
        $msg = new user_message();


        // init
        $t->name = 'phrase read db->';
        $t->resource_path = 'db/phrase/';

        // start the test section (ts)
        $ts = 'db read phrase ';
        $t->header($ts);

        $t->subheader($ts . 'load');

        $test_name = 'load phrase ' . word_names::MATH . ' by word name and id';
        $phr = new phrase($t->usr1);
        $phr->load_by_name(word_names::MATH, $msg);
        $phr_by_id = new phrase($t->usr1);
        $phr_by_id->load_by_id($phr->id(), $msg);
        $t->assert($test_name, $phr_by_id->name(), word_names::MATH);

        $test_name = 'load phrase ' . triple_names::PI . ' by triple name and id';
        $phr = new phrase($t->usr1);
        $phr->load_by_name(triple_names::PI, $msg);
        $phr_by_id = new phrase($t->usr1);
        $phr_by_id->load_by_id($phr->id(), $msg);
        $t->assert($test_name, $phr_by_id->name(), triple_names::PI);

        // the frontend selects a system phrase by its code id, because the api sends its name in the language of the page
        $test_name = 'load phrase ' . triple_names::GLOBAL_PROBLEM . ' by the code id of its triple';
        $phr = new phrase($t->usr1);
        $phr->load_by_code_id(triples::GLOBAL_PROBLEM_CODE_ID, $msg);
        $t->assert($test_name, $phr->name(), triple_names::GLOBAL_PROBLEM);

        $test_name = 'load phrase ' . words::FONT . ' by the code id of its word';
        $phr = new phrase($t->usr1);
        $phr->load_by_code_id(words::FONT_CODE_ID, $msg);
        $t->assert($test_name, $phr->name(), words::FONT);

        // negative: the name is no code id
        $test_name = 'no phrase is loaded by the name ' . triple_names::GLOBAL_PROBLEM . ' as code id';
        $phr = new phrase($t->usr1);
        $phr->load_by_code_id(triples::GLOBAL_PROBLEM, $msg);
        $t->assert($test_name, $phr->id(), 0);


        $t->subheader($ts . 'formula ancestors');

        // the parent formulas of a word are the formulas of its is a ancestors over all levels
        $test_name = 'the formula ancestors of ' . word_names::METRE . ' are its is a parents over all levels';
        $phr = new phrase($t->usr1);
        $phr->load_by_name(word_names::METRE, $msg);
        $anc_names = $phr->formula_ancestors($msg)->names();
        $t->assert_contains($test_name, $anc_names, [word_names::SI_BASE_UNIT, word_names::BASE_UNIT]);
        // negative: a phrase linked by another verb e.g. square of square metre is no ancestor,
        // because over all verbs the walk would reach most of the graph and the loop limit
        $test_name = '... but not the phrases linked by another verb';
        $t->assert_contains_not($test_name, $anc_names, [word_names::SQUARE]);
        // negative: the phrase itself is no ancestor
        $test_name = '... and not the phrase itself';
        $t->assert_contains_not($test_name, $anc_names, [word_names::METRE]);

        // a symbol stands for its phrase, so the ancestors of the phrase are the ancestors of the symbol
        $test_name = 'the formula ancestors of the symbol ' . word_names::M . ' include the parents of ' . word_names::METRE;
        $phr_sym = new phrase($t->usr1);
        $phr_sym->load_by_name(word_names::M, $msg);
        $t->assert_contains($test_name, $phr_sym->formula_ancestors($msg)->names(), [word_names::SI_BASE_UNIT]);
        $t->assert_msg($test_name, $msg);


        $t->subheader($ts . 'type');

        // test reading a phrase type via API that is not yet included in the preloaded phrase type
        // e.g. because it has been just added by the user to request e new phrase type
        $test_name = 'load phrase type ' . phrase_type_shared::NORMAL . ' by id';
        global $sys;
        $phr_typ_id = $sys->typ_lst->phr_typ->id(phrase_type_shared::NORMAL);
        $phr_typ = new phrase_type(phrase_type_shared::NORMAL);
        $phr_typ->load_by_id($phr_typ_id, $msg);
        $t->assert($test_name, $phr_typ->get_code_id(), phrase_type_shared::NORMAL);

    }

}

