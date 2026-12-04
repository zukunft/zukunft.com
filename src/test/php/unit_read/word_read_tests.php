<?php

/*

    test/php/unit_read/word_tests.php - database unit testing of the word, triple and phrase functions
    ---------------------------------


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

include_once paths::MODEL_VALUE . 'value_list.php';
include_once paths::SHARED_TYPES . 'phrase_types.php';
include_once paths::SHARED_TYPES . 'verbs.php';
include_once paths::SHARED_CONST . 'triples.php';
include_once paths::SHARED_CONST . 'views.php';
include_once paths::SHARED_CONST . 'words.php';

use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_types;
use Zukunft\ZukunftCom\main\php\cfg\value\value_list;
use Zukunft\ZukunftCom\main\php\cfg\word\triple;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\cfg\word\word_list;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types as phrase_type_shared;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;
use Zukunft\ZukunftCom\test\php\create\test_db_load;
use Zukunft\ZukunftCom\test\php\create\test_phrases;
use Zukunft\ZukunftCom\test\php\create\test_triples;
use Zukunft\ZukunftCom\test\php\create\test_words;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;

class word_read_tests
{

    function run(test_cleanup $t): void
    {

        global $sys;
        global $db_con;
        $msg = new user_message();

        // init
        $t_wrd = new test_words($t);
        $t_trp = new test_triples($t);
        $t_phr = new test_phrases($t);
        $t_db = new test_db_load($t);
        $t->name = 'word read->';
        $t->resource_path = 'db/word/';

        // start the test section (ts)
        $ts = 'db read word ';
        $t->header($ts);

        $t->subheader($ts . 'load');
        $test_name = word_names::MATH;
        $wrd = new word($t->usr1);
        $t->assert_load($wrd, word_names::MATH);
        $t->assert($ts . $test_name . 'description', $wrd->description, word_names::MATH_COM);

        // TODO Prio 2 load plural, type and view

        $t->subheader($ts . 'value quality');
        $test_name = 'the word assumed is typed value quality';
        $wrd_asm = new word($t->usr1);
        $wrd_asm->load_by_name(word_names::ASSUMED, $msg);
        $t->assert_true($test_name, $wrd_asm->is_type(phrase_type_shared::VALUE_QUALITY));
        $test_name = 'a value quality triple is typed value quality too';
        $trp_pr = new triple($t->usr1);
        $trp_pr->load_by_name(triple_names::PEER_REVIEWED, $msg);
        $t->assert_true($test_name, $trp_pr->is_type(phrase_type_shared::VALUE_QUALITY));
        // negative: a word that does not say how a number has been found has another type
        $test_name = 'the word mathematics is not typed value quality';
        $t->assert_false($test_name, $wrd->is_type(phrase_type_shared::VALUE_QUALITY));

        $t->subheader($ts . 'value status');
        $test_name = 'the word retracted is typed value status';
        $wrd_ret = new word($t->usr1);
        $wrd_ret->load_by_name(word_names::RETRACTED, $msg);
        $t->assert_true($test_name, $wrd_ret->is_type(phrase_type_shared::VALUE_STATUS));
        // negative: a status is not a rung of the value quality ladder
        $test_name = 'the word retracted is not typed value quality';
        $t->assert_false($test_name, $wrd_ret->is_type(phrase_type_shared::VALUE_QUALITY));

        $t->subheader($ts . 'chemical formula');
        $test_name = 'the word CO2 is typed chemical formula';
        $wrd_co2 = new word($t->usr1);
        $wrd_co2->load_by_name(word_names::CO2, $msg);
        $t->assert_true($test_name, $wrd_co2->is_type(phrase_type_shared::CHEMICAL_FORMULA));
        // negative: a word of another type is no chemical formula
        $test_name = 'the word retracted is not typed chemical formula';
        $t->assert_false($test_name, $wrd_ret->is_type(phrase_type_shared::CHEMICAL_FORMULA));

        $t->subheader($ts . 'unique key');
        $test_name = 'the word ISBN of the use case unique_keys.json is typed unique key';
        $wrd = new word($t->usr1);
        $wrd->load_by_name(word_names::ISBN, $msg);
        $t->assert_true($test_name, $wrd->is_type(phrase_type_shared::UNIQUE_KEY));
        // negative: a sample entry is an instance of a unique key, not the key itself
        $test_name = 'the ISIN of the Mercedes-Benz Group share is not typed unique key';
        $wrd = new word($t->usr1);
        $wrd->load_by_name(word_names::ISIN_MERCEDES, $msg);
        $t->assert_true($test_name, $wrd->id() != 0);
        $t->assert_false($test_name, $wrd->is_type(phrase_type_shared::UNIQUE_KEY));


        $t->subheader($ts . 'load with a message that already carries an error');
        // an earlier error stops the mapping, so a load never returns a half mapped word e.g. with the id
        // but without the name; an independent entry such as an import row needs its own message
        // (docs/llm/dependent-errors.md)
        $test_name = 'a word is not loaded if the message is not ok before the load';
        $msg_err = new user_message($t->usr1);
        $msg_err->add(msg_id::FAILED, []);
        $wrd_err = new word($t->usr1);
        $wrd_id = $wrd_err->load_by_name(word_names::MATH, $msg_err);
        $t->assert($test_name, $wrd_id, 0);
        $test_name = '... but it is loaded with its name with a clean message';
        $msg_ok = new user_message($t->usr1);
        $wrd_ok = new word($t->usr1);
        $wrd_ok->load_by_name(word_names::MATH, $msg_ok);
        $t->assert($test_name, $wrd_ok->name(), word_names::MATH);


        $t->subheader($ts . 'load related');
        $test_name = 'load_by_id_with_related populates the word';
        $wrd_chf = new word($t->usr1);
        $loaded_id = $wrd_chf->load_by_id_with_related(words::CHF_ID, $msg);
        // the loaded id and name are compared instead of a true / false, so that a failure says
        // which word the pinned id selects, e.g. another word if a seed change has shifted the
        // ids and words::CHF_ID needs a re-baseline from the word list.csv (docs/llm/testing.md)
        $t->assert($test_name, $loaded_id . ' ' . $wrd_chf->name(), words::CHF_ID . ' ' . words::CHF);

        $test_name = 'load_by_id_with_related fills phrases_related from triples';
        $t->assert_true($test_name,
            $wrd_chf->phrases_related !== null and !$wrd_chf->phrases_related->is_empty());

        $test_name = 'load_by_id_with_related includes the SYMBOL-verb triple for CHF';
        // resolve the SYMBOL verb's runtime id via the preloaded cache (per the
        // "code_id-only for code↔DB links" rule in docs/llm/coding.md) rather than
        // the seed-bound verbs::SYMBOL_ID const, so the test stays portable across pods
        $symbol_vrb_id = $sys->verb(verbs::SYMBOL)?->id() ?? 0;
        $has_symbol = false;
        if ($wrd_chf->phrases_related !== null) {
            foreach ($wrd_chf->phrases_related->lst() as $rel_phr) {
                $rel_obj = $rel_phr->obj();
                if ($rel_obj instanceof triple
                    and $rel_obj->get_verb()?->id() === $symbol_vrb_id) {
                    $has_symbol = true;
                    break;
                }
            }
        }
        $t->assert_true($test_name, $has_symbol);

        // the values of a symbol are the values of the phrase it stands for and the other way
        // round (see phrase::value_selection), so the page of CHF shows the values of the Swiss
        // franc and the page of the Swiss franc the values that carry CHF; the Swiss franc is
        // a triple (franc "kind of" Swiss), so it is loaded as a triple and not as a word
        $test_name = 'the values related to CHF include the values of the Swiss franc';
        $val_phr_names = $this->value_phrase_names($wrd_chf->values_related, $msg);
        $t->assert_contains($test_name, $val_phr_names, [triple_names::SWISS_FRANC]);
        $test_name = 'the values related to the Swiss franc include the values that carry CHF';
        $trp_franc = new triple($t->usr1);
        $trp_franc->load_by_name(triple_names::SWISS_FRANC, $msg);
        $trp_franc->load_values_related($msg);
        $val_phr_names = $this->value_phrase_names($trp_franc->values_related, $msg);
        $t->assert_contains($test_name, $val_phr_names, [words::CHF]);

        // negative: an unknown id returns 0 and leaves phrases_related null/empty —
        // the asserted reported outcome is the int 0 return AND no spurious related
        $test_name = 'load_by_id_with_related returns 0 for an unknown id';
        $wrd_missing = new word($t->usr1);
        $loaded_missing = $wrd_missing->load_by_id_with_related(999999999, $msg);
        $t->assert_true($test_name, $loaded_missing === 0);

        $test_name = 'load_by_id_with_related leaves phrases_related empty for an unknown id';
        $t->assert_true($test_name,
            $wrd_missing->phrases_related === null
            or $wrd_missing->phrases_related->is_empty());
        $msg->reset();

        $t->subheader($ts . 'views tab');
        // e.g. Pi is a mathematical constant, so the views tab of Pi offers the view of all
        // mathematical constants right after the own view of Pi, if Pi has one;
        // each step has its own assert, so that a failure names the step that is missing
        $test_name = word_names::PI . ' is a ' . triple_names::MATH_CONST;
        $wrd_pi = new word($t->usr1);
        $wrd_pi->load_by_name(word_names::PI, $msg);
        $par_names = $wrd_pi->parents($msg)->names();
        $t->assert_contains($test_name, $par_names, triple_names::MATH_CONST);
        $test_name = '... which has the view of all mathematical constants as its default view';
        $trp_math = new triple($t->usr1);
        $trp_math->load_by_name(triple_names::MATH_CONST, $msg);
        $math_view_id = $trp_math->get_view_id();
        $t->assert($test_name, $math_view_id, views::MATH_CONST_ID);
        $test_name = 'the view of the parent ' . triple_names::MATH_CONST . ' is almost on top of the views tab of ' . word_names::PI;
        $wrd_pi->load_views_related($msg);
        $msk_ids = $wrd_pi->views_related->ids();
        $top_ids = array_slice($msk_ids, 0, 2);
        $t->assert_contains($test_name, $top_ids, views::MATH_CONST_ID);
        // negative: the system default word view is only the fallback for a word without any view
        $test_name = '... and the system default word view is not offered instead';
        $t->assert_contains_not($test_name, $msk_ids, views::WORD_ID);
        $test_name = '... and the loads have reported no problem';
        $t->assert_msg($test_name, $msg);
        $msg->reset();

        // the edit menu of the navbar offers first the views directly linked to the word, which are
        // the own default view and the views that the import assigns e.g. base_views.json to Pi
        $test_name = 'the view of all mathematical constants is assigned to ' . word_names::PI;
        $wrd_pi->load_views_assigned($msg);
        $asg_ids = $wrd_pi->views_assigned->ids();
        $t->assert_contains($test_name, $asg_ids, views::MATH_CONST_ID);
        // negative: a word that no view names in its assigned list has no assigned view
        $test_name = '... but no view is assigned to ' . word_names::CANTON;
        $wrd_canton = new word($t->usr1);
        $wrd_canton->load_by_name(word_names::CANTON, $msg);
        $wrd_canton->load_views_assigned($msg);
        $asg_ids = $wrd_canton->views_assigned->ids();
        $t->assert($test_name, $asg_ids, []);
        $msg->reset();


        $t->subheader($ts . 'types');

        $test_name = 'load the phrase types';
        $lst = new phrase_types();
        $result = $lst->load($db_con, $msg);
        $t->assert_true($test_name, $result);

        $test_name = 'check that at least ' . phrase_type_shared::NORMAL . ' is loaded';
        $result = $sys->typ_lst->phr_typ->id(phrase_type_shared::NORMAL);
        $t->assert($test_name, $result, 1);


        $t->subheader($ts . 'api creation');

        $test_name = word_names::MATH;
        $wrd = $t_db->load_word($msg, word_names::MATH);
        $t->assert_export_reload($ts . $test_name, $wrd);

        $t->subheader($ts . 'frontend');

        $test_name = 'get the most useful view for a word';
        $wrd = $t_db->load_word($msg, word_names::MATH);
        $dsp_id = $wrd->calc_view_id($msg);
        $t->assert($test_name, $dsp_id, 0);


        // TODO Prio 2 move to the other word list tests
        $t->subheader($ts . 'list');
        $t->name = 'word list read db->';


        $t->subheader($ts . 'list modification');

        // create word objects for testing
        $wrd = new word ($t->usr1);
        $wrd->load_by_name(word_names::MATH, $msg);
        $wrd_scale = new word ($t->usr1);
        $wrd_scale->load_by_name(word_names::MIO, $msg);
        $phr = new phrase ($t->usr1);
        $phr->load_by_name(word_names::PI_SYMBOL, $msg);
        $phr_grp = $t_db->load_phrase_group(array(word_names::PI_SYMBOL));

        // load a word list by the word id
        $wrd_lst = new word_list ($t->usr1);
        $wrd_lst->load_by_ids(array($wrd->id()), $msg);
        $t->assert('load_by_id', $wrd_lst->name(), '"' . word_names::MATH . '"');

        // load a word list by the word ids
        $wrd_lst = new word_list ($t->usr1);
        $wrd_lst->load_by_ids(array($wrd->id(), $wrd_scale->id()), $msg);
        $t->assert('load_by_ids', $wrd_lst->name(), '"' . word_names::MATH . '","' . word_names::MIO . '"');

        // load a word list by the word name
        $wrd_lst = new word_list ($t->usr1);
        $wrd_lst->load_by_names(array(word_names::MATH), $msg);
        $t->assert('load_by_name', $wrd_lst->name(), '"' . word_names::MATH . '"');

        // load a word list by the word ids
        $wrd_lst = new word_list ($t->usr1);
        $wrd_lst->load_by_names(array(word_names::MATH, word_names::MIO), $msg);
        $t->assert('load_by_names', $wrd_lst->name(), '"' . word_names::MATH . '","' . word_names::MIO . '"');

        // load a word list by the phrase group
        if ($phr_grp != null) {
            $wrd_lst = new word_list ($t->usr1);
            $wrd_lst->load_by_grp_id($phr_grp->id(), $msg);
            $t->assert('load_by_group', $wrd_lst->name(), '"' . word_names::PI_SYMBOL . '"');
        }

        // load a word list by type
        // contains, because a use case may add a word of the type e.g. percent per year of the ABB share
        $wrd_lst = new word_list ($t->usr1);
        $wrd_lst->load_by_type($sys->typ_lst->phr_typ->id(phrase_type_shared::PERCENT), $msg);
        $t->assert_contains('load_by_type', $wrd_lst->names(), words::PCT);

        // load a word list by name pattern
        $wrd_lst = new word_list ($t->usr1);
        $wrd_lst->load_like('S', $msg);
        $t->assert_contains('load_by_pattern', $wrd_lst->names(),
            array("S", "September", "Share", "Sv"));

        // add a word to a list by the word id
        $wrd_lst = new word_list ($t->usr1);
        $wrd_lst->load_by_ids(array($wrd->id()), $msg);
        $wrd_lst->add_id($wrd_scale->id(), $msg);
        $t->assert('add_id', $wrd_lst->name(), '"' . word_names::MATH . '","' . word_names::MIO . '"');

        // add a word to a list by the word name
        $wrd_lst = new word_list ($t->usr1);
        $wrd_lst->load_by_ids(array($wrd->id()), $msg);
        $wrd_lst->add_name(word_names::MIO, $msg);
        $t->assert('add_id', $wrd_lst->name(), '"' . word_names::MATH . '","' . word_names::MIO . '"');


        $t->subheader($ts . 'FOAF read tests');

        // TODO Prio 2 review all tests base on this one
        $test_name = 'The list von cities must contain at least Zurich, Bern ans Geneva';
        $foaf_lst = $t_wrd->word_city()->are($msg)->names();
        $fixed_lst = $t_phr->phrase_list_cities()->wrd_lst_all($msg)->names();
        $t->assert_contains($test_name, $foaf_lst, $fixed_lst);


        $t->name = 'triple read db->';

        // start the test section (ts)
        $ts = 'read triple ';
        $t->header($ts);

        $t->subheader($ts . 'export');
        $test_name = triple_names::PI_NAME;
        $trp = $t_trp->triple_pi_name();
        $t->assert_export_reload($ts . $test_name, $trp);

        $t->subheader($ts . 'load with a message that already carries an error');
        // an earlier error stops the mapping, so the load never returns a half mapped triple that fails
        // later e.g. with "The verb must be set before it can be loaded." (docs/llm/dependent-errors.md)
        $test_name = 'a triple is not loaded if the message is not ok before the load';
        $msg_err = new user_message($t->usr1);
        $msg_err->add(msg_id::FAILED, []);
        $trp_err = new triple($t->usr1);
        $trp_id = $trp_err->load_by_name(triple_names::PI_NAME, $msg_err);
        $t->assert($test_name, $trp_id, 0);
        $test_name = '... and has no verb either';
        $t->assert_false($test_name, $trp_err->has_verb());
        $test_name = '... but it is loaded completely with a clean message';
        $msg_ok = new user_message($t->usr1);
        $trp_ok = new triple($t->usr1);
        $trp_ok->load_by_name(triple_names::PI_NAME, $msg_ok);
        $t->assert_true($test_name, $trp_ok->has_verb());
    }

    /**
     * @param value_list|null $val_lst the related values e.g. null if the phrase has not been loaded
     * @param user_message $msg to report a problem of the phrase load
     * @return array the names of the phrases of the values, empty if no values are loaded
     */
    private function value_phrase_names(?value_list $val_lst, user_message $msg): array
    {
        $result = [];
        if ($val_lst !== null) {
            $result = $val_lst->phr_lst($msg)->names();
        }
        return $result;
    }

}

