<?php

/*

    test/php/unit/phrase_list.php - unit tests related to a phrase list
    -----------------------------


    zukunft.com - calc with words

    copyright 1995-2021 by zukunft.com AG, Blumentalstrasse 15, 8707 Uetikon am See, Switzerland

    This program is free software; you can redistribute it and/or modify
    it under the terms of the GNU General Public License as published by
    the Free Software Foundation; either version 2 of the License, or
    (at your option) any later version.

    This program is distributed in the hope that it will be useful,
    but WITHOUT ANY WARRANTY; without even the implied warranty of
    MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
    GNU General Public License for more details.

    You should have received a copy of the GNU General Public License
    along with this program; if not, write to the Free Software
    Foundation, Inc., 51 Franklin St, Fifth Floor, Boston, MA  02110-1301  USA

*/

namespace Zukunft\ZukunftCom\test\php\unit;

use DateTime;
use Zukunft\ZukunftCom\main\php\cfg\const\paths;
use Zukunft\ZukunftCom\test\php\const\paths as test_paths;

include_once paths::MODEL_PHRASE . 'phr_ids.php';
include_once paths::MODEL_PHRASE . 'phrase_list.php';
include_once paths::MODEL_PHRASE . 'term_list.php';
include_once paths::SHARED_TYPES . 'phrase_types.php';
include_once paths::SHARED_CONST . 'triples.php';
include_once paths::SHARED_CONST . 'words.php';
include_once paths::SHARED_ENUM . 'messages.php';
include_once paths::SHARED_TYPES . 'verbs.php';
include_once test_paths::CONST . 'word_names.php';

use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phr_ids;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\cfg\phrase\term_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb;
use Zukunft\ZukunftCom\main\php\cfg\word\triple;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase_list as phrase_list_ui;
use Zukunft\ZukunftCom\main\php\web\user\user_message as user_message_ui;
use Zukunft\ZukunftCom\main\php\shared\enum\foaf_direction;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\const\fields\triple_fields;
use Zukunft\ZukunftCom\main\php\shared\const\triples;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types as phrase_type_shared;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;
use Zukunft\ZukunftCom\test\php\create\test_const;
use Zukunft\ZukunftCom\test\php\create\test_phrases;
use Zukunft\ZukunftCom\test\php\create\test_triples;
use Zukunft\ZukunftCom\test\php\create\test_words;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;

class phrase_list_tests
{
    public test_cleanup $test;
    public phrase_list $lst;
    public sql_db $db_con;

    /**
     * execute all phrase list unit tests and return the test result
     * TODO Prio 2 create a common test result object to return
     * TODO Prio 2 capsule all unit tests in a class like this example
     */
    function run(test_cleanup $t): void
    {

        global $sys;

        // init
        $db_con = new sql_db();
        $sc = new sql_creator();
        $t_wrd = new test_words($t);
        $t_trp = new test_triples($t);
        $t_phr = new test_phrases($t);
        $msg = new user_message();
        $t->name = 'phrase_list->';
        $t->resource_path = 'db/phrase/';

        // start the test section (ts)
        $ts = 'unit phrase list ';
        $t->header($ts);

        $t->subheader($ts . 'cast');

        $phr_lst = $this->get_phrase_list($t);
        $trm_lst = $phr_lst->term_list();
        // using dsp_id() does not work here because the second word has the term id 3 instead of the phrase id 2
        $t->assert('cast phrase list to term list', $phr_lst->dsp_name(), $trm_lst->dsp_name());


        $t->subheader($ts . 'sql statement creation');

        // load by name pattern (expected to be most often used)
        $phr_lst = new phrase_list($t->usr1);
        $t->assert_sql_like($sc, $phr_lst, 'S');

        // load by phrase ids
        $phr_lst = new phrase_list($t->usr1);
        $phr_ids = new phr_ids(array(3, -2, 4, -7));
        $test_name = 'load phrases by ids';
        $t->assert_sql_by_ids($test_name, $sc, $phr_lst, $phr_ids);
        $this->assert_sql_names_by_ids($t, $db_con, $phr_lst, $phr_ids);
        $phr_names = array(word_names::MATH, triple_names::MATH_CONST);
        $t->assert_sql_by_names($sc, $phr_lst, $phr_names);

        // to review
        $t->assert_sql_names($sc, $phr_lst, new phrase($t->usr1));
        $t->assert_sql_names($sc, $phr_lst, new phrase($t->usr1), triple_names::MATH_CONST);

        $this->test = $t;

        // sql to load a list of phrases by a phrase list
        $phr_lst = new phrase_list($t->usr1);
        $wrd = new word($t->usr1);
        $wrd->set(words::DEFAULT_WORD_ID, words::CH);
        $phr_lst->add($wrd->phrase());
        $vrb = $sys->verb(verbs::PART_NAME);
        $this->assert_sql_linked_phrases($db_con->sql_creator(), $t, $phr_lst, $vrb, foaf_direction::UP);

        // sql to load the phrases on one side of the triples of a verb, each once, e.g. the categories
        // a word can be defined as are the to side of the "is a" triples
        $phr_lst = new phrase_list($t->usr1);
        $vrb = $sys->verb(verbs::IS_NAME);
        $this->assert_sql_by_verb($sc, $t, $phr_lst, $vrb, foaf_direction::UP);
        $this->assert_sql_by_verb($sc, $t, $phr_lst, $vrb, foaf_direction::DOWN);
        $test_name = 'the parents of a verb are the to side of its triples';
        $up_sql = $phr_lst->load_sql_by_verb($sc, $vrb, foaf_direction::UP)->sql;
        $t->assert_text_contains($test_name, $up_sql, triple_fields::FLD_TO);
        $test_name = 'the parents of a verb are not the from side of its triples';
        $t->assert_text_not_contains($test_name, $up_sql, triple_fields::FLD_FROM);
        $test_name = 'the children of a verb are the from side of its triples';
        $down_sql = $phr_lst->load_sql_by_verb($sc, $vrb, foaf_direction::DOWN)->sql;
        $t->assert_text_contains($test_name, $down_sql, triple_fields::FLD_FROM);
        // TODO Prio 1 activate
        //$this->assert_sql_by_phr_lst($db_con, $t, $phr_lst, $vrb, foaf_direction::UP);


        $t->subheader($ts . 'selection');

        // check that a time phrase is correctly removed from a phrase list
        $phr_lst = $this->get_phrase_list($t);
        $phr_lst_ex_time = clone $phr_lst;
        $phr_lst_ex_time->ex_time($msg);
        $t->assert('phrase_list->ex_time', true, true);
        $result = $phr_lst_ex_time->dsp_id();
        $target = $this->get_phrase_list_ex_time($t)->dsp_id();
        $t->assert('phrase_list->ex_time names', $result, $target);

        // the group of a phrase list is the base of a value or result, so an empty list is an error of its caller
        $test_name = 'a phrase list with phrases has a group';
        $grp_pi = $t_phr->phrase_list_pi()->get_grp_id($msg);
        $t->assert_true($test_name, $grp_pi->is_id_set());
        // negative: the error names the caller, because only the caller can know why its list is empty
        $test_name = '... but the group of an empty list is an internal error';
        $empty_lst = $t_phr->list_empty();
        $grp_call = function () use ($empty_lst, $msg) {
            $empty_lst->get_grp_id($msg);
        };
        $t->assert_log_err($test_name, $grp_call, phrase_list::MSG_EMPTY_GROUP, $msg);
        $test_name = '... which names the caller';
        $t->assert_text_contains($test_name, $msg->log_test_txt, 'phrase_list->get_grp_id@phrase_list_tests.php:');
        $test_name = '... and the user is told';
        $t->assert_false($test_name, $msg->is_ok());
        $msg->reset();

        $test_name = 'get all words related to a phrase list: mathematics, constant, mathematical constant, Pi and Pi (Math) results in mathematics, constant and Pi';
        $phr_lst = $t_phr->phrase_list();
        $wrd_lst = $phr_lst->wrd_lst_all($msg);
        $t->assert($test_name, $wrd_lst->count(), 4);

        // the phrases of a list selected by their ids e.g. to set the phrases of a group from the loaded phrases
        $test_name = 'get the phrases of a list by their ids';
        $phr_lst = $t_phr->phrase_list();
        $sel_lst = $phr_lst->get_by_ids(new phr_ids([word_names::MATH_ID]));
        $t->assert($test_name, $sel_lst->names(), [word_names::MATH]);
        // negative: an id that is not in the list selects nothing
        $test_name = '... but not a phrase that is not in the list';
        $sel_lst = $phr_lst->get_by_ids(new phr_ids([word_names::TEST_ADD_ID]));
        $t->assert($test_name, $sel_lst->names(), []);

        // TODO Prio 2 add assume time sql statement test

        // the year is the time word e.g. "2022" and not the triple "2022 (year)", which has no phrase type,
        // like the words and triples of the seed data
        $test_name = 'get this year from a list of years';
        $phr_lst = $t_phr->years();
        $phr_lst->add($t_wrd->word_2022()->phrase());
        $fix_now = new DateTime(test_const::DUMMY_DATETIME);
        $msg = new user_message($t->usr1);
        $phr = $phr_lst->best_matching_time($t_wrd->word_year()->phrase(), $msg, $fix_now);
        $t->assert($test_name, $phr?->name(), $t_wrd->word_2022()->name());
        // negative: a phrase that only contains the year in its name is no time phrase
        $test_name = '... but not from phrases without the time type';
        $no_year = $t_phr->years()->best_matching_time($t_wrd->word_year()->phrase(), $msg, $fix_now);
        $t->assert_null($test_name, $no_year?->name());
        // negative: a phrase that is no time period selects no time and the user is told why
        $test_name = '... but no time for a phrase that is no time period';
        $no_time = $phr_lst->best_matching_time($t_wrd->word()->phrase(), $msg, $fix_now);
        $t->assert_null($test_name, $no_time?->name());
        $test_name = '... which is reported';
        $t->assert_false($test_name, $msg->is_ok());
        $msg->reset();
        // TODO Prio 3 mix it with months and quarters to select the best matching and automatic estimations

        // the triples of a phrase list are the phrases that are no word
        $test_name = 'the triples of a phrase list are selected';
        $t->assert($test_name, $t_phr->phrase_list()->triples()->count(), 2);
        $test_name = '... and a list of words has no triple';
        $wrd_only_lst = new phrase_list($t->usr1);
        $wrd_only_lst->add($t_wrd->word()->phrase());
        $t->assert($test_name, $wrd_only_lst->triples()->count(), 0);

        // the preload of the system phrases knows the to of a symbol triple by its id, name and type only, so the
        // selection by type must not ask for the from, verb and to e.g. of megawatt hour for its formula
        $test_name = 'the measure units of a phrase list include a triple known by its id, name and type only';
        $sys_trp = new triple($t->usr1);
        $sys_trp->set(triple_names::KILOWATT_HOUR_ID, triple_names::KILOWATT_HOUR);
        $sys_trp->set_type(phrase_type_shared::MEASURE, $msg);
        $unit_lst = new phrase_list($t->usr1);
        $unit_lst->add($t_wrd->word_kwh()->phrase());
        $unit_lst->add($sys_trp->phrase());
        $unit_lst->add($t_wrd->word_math()->phrase());
        $unit_names = $unit_lst->get_by_type(phrase_type_shared::MEASURE)->names();
        $t->assert_contains($test_name, $unit_names, triple_names::KILOWATT_HOUR);
        $test_name = '... next to a measure word';
        $t->assert_contains($test_name, $unit_names, word_names::KWH);
        // negative: a phrase of another type is not selected
        $test_name = '... but not a word of another type';
        $t->assert_contains_not($test_name, $unit_names, word_names::MATH);

        // a list is loaded if every phrase has an id and a name and every asked id is in the list
        $test_name = 'a list of phrases with id and name is loaded';
        $t->assert_true($test_name, $t_phr->phrase_list()->loaded());
        $test_name = '... but not if an asked phrase is missing';
        $t->assert_false($test_name, $t_phr->phrase_list()->loaded(new phr_ids([word_names::LOSS_ID])));

        // a phrase id smaller than the number of phrases before it is not mistaken for a position
        $test_name = 'the id list contains a small word id after more phrases than its id';
        $phr_lst = new phrase_list($t->usr1);
        $phr_lst->add($this->get_phrase($t, word_names::PI_ID, word_names::PI));
        $phr_lst->add($this->get_phrase($t, word_names::FLOW_ID, word_names::FLOW));
        $phr_lst->add($this->get_phrase($t, word_names::LOSS_ID, word_names::LOSS));
        $phr_lst->add($this->get_phrase($t, word_names::CONST_ID, word_names::CONST_NAME));
        $phr_ids = $phr_lst->id_lst();
        $t->assert_contains($test_name, $phr_ids, [word_names::CONST_ID]);
        $test_name = '... but a phrase without an id adds no id';
        $phr_lst = new phrase_list($t->usr1);
        $phr_lst->add($this->get_phrase($t, 0, word_names::PI));
        $t->assert($test_name, $phr_lst->id_lst(), []);

        // e.g. the values of a result are only loaded for a list with phrases
        $test_name = 'empty';
        $is_empty = $t_phr->list_empty()->empty();
        $t->assert_true($test_name, $is_empty);

        // negative: a list with phrases is not empty
        $test_name = 'empty of a filled list';
        $is_empty = $t_phr->phrase_list()->empty();
        $t->assert_false($test_name, $is_empty);

        // the result id of phrases with ids of up to 16 bit is an integer key
        $test_name = 'prime_only';
        $is_prime = $t_phr->phrase_list_prime()->prime_only();
        $t->assert_true($test_name, $is_prime);

        // negative: one phrase id that needs more than 16 bit
        $test_name = 'prime_only with a big id';
        $is_prime = $t_phr->phrase_list_16()->prime_only();
        $t->assert_false($test_name, $is_prime);

        // the year is the time phrase e.g. the word "2022" and not the triple "2022 (year)" without phrase type
        $test_name = 'get_year';
        $phr_lst = $t_phr->years();
        $phr_lst->add($t_wrd->word_2022()->phrase());
        $year = $phr_lst->get_year(word_names::YEAR_2022);
        $year_name = $year?->name();
        $t->assert($test_name, $year_name, word_names::YEAR_2022);

        // negative: a phrase that only contains the year in its name is no time phrase
        $test_name = 'get_year without a time phrase';
        $phr_lst = $t_phr->years();
        $year = $phr_lst->get_year(word_names::YEAR_2022);
        $year_name = $year?->name();
        $t->assert_null($test_name, $year_name);

        // e.g. the import of a wikipedia table gets the symbols by their type; "one" is a hidden scaling
        $test_name = 'get_names_by_type';
        $phr_lst = $t_phr->phrase_list_long();
        $scl_names = $phr_lst->get_names_by_type(phrase_type_shared::SCALING);
        $t->assert($test_name, $scl_names, [word_names::MIO_SHORT]);

        // negative: a type that no phrase of the list has selects no name
        $test_name = 'get_names_by_type without the type';
        $msr_names = $phr_lst->get_names_by_type(phrase_type_shared::MEASURE);
        $t->assert($test_name, $msr_names, []);

        // the words of a phrase list are the phrases that are no triple
        $test_name = 'words';
        $phr_lst = $t_phr->phrase_list();
        $wrd_names = $phr_lst->words()->names();
        $t->assert($test_name, $wrd_names, [word_names::MATH, word_names::CONST_NAME, word_names::PI]);

        // negative: a list of triples has no word
        $test_name = 'words of a triple list';
        $trp_only_lst = $t_phr->phrase_list_math_const();
        $wrd_names = $trp_only_lst->words()->names();
        $t->assert($test_name, $wrd_names, []);

        // the triples of a phrase list are the phrases that are no word, each added by its name
        $test_name = 'triples_by_name';
        $phr_lst = $t_phr->phrase_list();
        $trp_names = $phr_lst->triples_by_name()->names();
        $t->assert($test_name, $trp_names, [triple_names::MATH_CONST, triple_names::PI_SYMBOL_NAME]);

        // negative: a list of words has no triple
        $test_name = 'triples_by_name of a word list';
        $wrd_only_lst = $t_phr->phrase_list_const();
        $trp_names = $wrd_only_lst->triples_by_name()->names();
        $t->assert($test_name, $trp_names, []);

        // the time words are e.g. removed from a phrase list to get the phrases without time
        $test_name = 'time_word_list';
        $phr_lst = $t_phr->zh_inhabitants_2020();
        $time_names = $phr_lst->time_word_list($msg)->names();
        $t->assert($test_name, $time_names, [word_names::YEAR_2020]);
        $msg->reset();

        // negative: a list without a time word
        $test_name = 'time_word_list without time';
        $phr_lst = $t_phr->phrase_list();
        $time_names = $phr_lst->time_word_list($msg)->names();
        $t->assert($test_name, $time_names, []);
        $msg->reset();


        $t->subheader($ts . 'remove_terms');

        // positive: a phrase named in the delete term list is removed;
        // "Pi" has phrase id 17 but term id 33, so this only passes if the term ids are cast to phrase ids
        $test_name = 'a phrase named in the delete term list is removed';
        $phr_lst = new phrase_list($t->usr1);
        $phr_lst->add($this->get_phrase($t, word_names::ONE_ID, word_names::ONE));
        $phr_lst->add($this->get_phrase($t, word_names::PI_ID, word_names::PI));
        $del_lst = new term_list($t->usr1);
        $del_lst->add($this->get_phrase($t, word_names::PI_ID, word_names::PI)->term());
        $phr_lst->remove_terms($del_lst);
        $t->assert_text_not_contains($test_name, $phr_lst->dsp_name(), word_names::PI);
        $test_name = 'the phrase not in the delete term list remains';
        $t->assert_text_contains($test_name, $phr_lst->dsp_name(), word_names::ONE);

        // negative: a term that is not in the phrase list leaves the list unchanged
        $test_name = 'a term not in the phrase list leaves the list unchanged';
        $phr_lst = new phrase_list($t->usr1);
        $phr_lst->add($this->get_phrase($t, word_names::ONE_ID, word_names::ONE));
        $phr_lst->add($this->get_phrase($t, word_names::PI_ID, word_names::PI));
        $del_lst = new term_list($t->usr1);
        $del_lst->add($this->get_phrase($t, word_names::FLOW_ID, word_names::FLOW)->term());
        $phr_lst->remove_terms($del_lst);
        $t->assert($test_name, $phr_lst->count(), 2);

        $t->subheader($ts . 'modify');

        // a triple of the given list that is not yet in the phrase list is added
        $test_name = 'add_trp_lst';
        $phr_lst = $t_phr->phrase_list_const();
        $added = $phr_lst->add_trp_lst($t_trp->triple_list_one());
        $t->assert_true($test_name, $added);
        $test_name = '... and the triple is in the list';
        $phr_names = $phr_lst->names();
        $t->assert($test_name, $phr_names, [word_names::CONST_NAME, triple_names::PI_SYMBOL_NAME]);

        // negative: a triple that is already in the list is not added again
        $test_name = 'add_trp_lst of a triple in the list';
        $phr_lst = $t_phr->phrase_list();
        $added = $phr_lst->add_trp_lst($t_trp->triple_list_one());
        $t->assert_false($test_name, $added);

        // only the phrases that are also in the filter are kept e.g. the differentiators of interest
        $test_name = 'del_list';
        $phr_lst = $t_phr->phrase_list();
        $flt_lst = $t_phr->phrase_list_small();
        $kept_names = $phr_lst->del_list($flt_lst)->names();
        $t->assert($test_name, $kept_names, [word_names::PI, triple_names::MATH_CONST]);

        // negative: a filter without a phrase of the list keeps no phrase
        $test_name = 'del_list without a common phrase';
        $phr_lst = $t_phr->phrase_list();
        $flt_lst = $t_phr->phrase_list_cities();
        $kept_names = $phr_lst->del_list($flt_lst)->names();
        $t->assert($test_name, $kept_names, []);

        // e.g. the export selects the phrases that the exported values use by their ids
        $test_name = 'filter_by_ids';
        $phr_lst = $t_phr->phrase_list();
        $phr_ids = new phr_ids([word_names::PI_ID, -triple_names::MATH_CONST_ID]);
        $kept_names = $phr_lst->filter_by_ids($phr_ids)->names();
        $t->assert($test_name, $kept_names, [word_names::PI, triple_names::MATH_CONST]);

        // negative: an empty id list selects no phrase
        $test_name = 'filter_by_ids without ids';
        $kept_names = $phr_lst->filter_by_ids(new phr_ids([]))->names();
        $t->assert($test_name, $kept_names, []);

        // the phrases of the given list are removed from this list
        $test_name = 'not_in';
        $phr_lst = $t_phr->phrase_list();
        $phr_lst->not_in($t_phr->phrase_list_small());
        $rest_names = $phr_lst->names();
        $t->assert($test_name, $rest_names, [word_names::MATH, word_names::CONST_NAME, triple_names::PI_SYMBOL_NAME]);

        // negative: a list without a phrase of this list removes nothing
        $test_name = 'not_in without a common phrase';
        $phr_lst = $t_phr->phrase_list();
        $phr_lst->not_in($t_phr->phrase_list_cities());
        $rest_names = $phr_lst->names();
        $all_names = [word_names::MATH, word_names::CONST_NAME, word_names::PI,
            triple_names::MATH_CONST, triple_names::PI_SYMBOL_NAME];
        $t->assert($test_name, $rest_names, $all_names);

        // the phrases of the given list are added to a copy of this list
        $test_name = 'concat_unique';
        $phr_lst = $t_phr->phrase_list_const();
        $cmb_names = $phr_lst->concat_unique($t_phr->phrase_list_small())->names();
        $t->assert($test_name, $cmb_names, [word_names::CONST_NAME, word_names::PI, triple_names::MATH_CONST]);
        $test_name = '... without changing this list';
        $own_names = $phr_lst->names();
        $t->assert($test_name, $own_names, [word_names::CONST_NAME]);

        // negative: a phrase that is already in this list is not added a second time
        $test_name = 'concat_unique of phrases that are in the list';
        $phr_lst = $t_phr->phrase_list();
        $cmb_names = $phr_lst->concat_unique($t_phr->phrase_list_small())->names();
        $t->assert($test_name, $cmb_names, $all_names);

        $t->subheader($ts . 'sort');

        // a triple has a negative phrase id, so it comes before the words
        // the ids in the order of the list, because the id list itself is sorted
        $test_name = 'sort by id puts the triple first';
        $phr_lst = new phrase_list($t->usr1);
        $phr_lst->add($t_wrd->word_pi()->phrase());
        $phr_lst->add($t_trp->triple()->phrase());
        $phr_lst->add($t_wrd->word_const()->phrase());
        $sorted_ids = $phr_lst->sort_by_id($msg)->obj_id_lst();
        $t->assert($test_name, $sorted_ids, [-triple_names::MATH_CONST_ID, word_names::CONST_ID, word_names::PI_ID]);
        $test_name = 'sort by id in reverse order puts the triple last';
        $sorted_ids = $phr_lst->sort_rev_by_id($msg)->obj_id_lst();
        $t->assert($test_name, $sorted_ids, [word_names::PI_ID, word_names::CONST_ID, -triple_names::MATH_CONST_ID]);
        // negative: an empty list stays empty
        $test_name = 'sort by id of an empty list gives an empty list';
        $empty_lst = new phrase_list($t->usr1);
        $sorted_ids = $empty_lst->sort_by_id($msg)->obj_id_lst();
        $t->assert($test_name, $sorted_ids, []);
        $test_name = 'sort by id in reverse order of an empty list gives an empty list';
        $sorted_ids = $empty_lst->sort_rev_by_id($msg)->obj_id_lst();
        $t->assert($test_name, $sorted_ids, []);
        $msg->reset();

        // the phrases sorted by name e.g. "one" behind "inhabitants" although it has been added first
        $test_name = 'name_sort';
        $phr_lst = $t_phr->phrase_list_one();
        $sorted = $phr_lst->name_sort($msg);
        $sorted_names = array_map(fn($phr) => $phr->name(), $sorted);
        $t->assert($test_name, $sorted_names, [word_names::INHABITANTS, word_names::ONE]);
        $msg->reset();

        // negative: an empty list gives no phrase
        $test_name = 'name_sort of an empty list';
        $empty_lst = $t_phr->list_empty();
        $sorted = $empty_lst->name_sort($msg);
        $t->assert($test_name, $sorted, []);
        $msg->reset();


        // the FOAF test of the verb "are" reads the children from the database, so it is in phrase_list_read_tests

        $t->subheader($ts . 'api');

        $phr_lst = $t_phr->phrase_list_api();
        $t->assert_api($phr_lst);

        $t->subheader($ts . 'api mapper');

        // each phrase of the api json is added to the list
        $test_name = 'the api mapper adds the phrases of the api json';
        $phr_lst_map = new phrase_list($t->usr1);
        $phr_lst_map->api_mapper($t_phr->phrase_list_one()->api_json_array([], $msg), $msg);
        $t->assert($test_name, $phr_lst_map->names(), $t_phr->phrase_list_one()->names());
        $msg->reset();

        // a phrase that cannot be mapped e.g. a triple without the from phrase is not added
        $test_name = 'the api mapper does not add a phrase that cannot be mapped';
        $phr_lst_map = new phrase_list($t->usr1);
        $phr_lst_map->api_mapper([[json_fields::ID => -triple_names::MATH_CONST_ID, json_fields::FROM => null]], $msg);
        $t->assert($test_name, $phr_lst_map->count(), 0);
        $msg->reset();


        $t->subheader($ts . 'html frontend');

        $phr_lst = $t_phr->phrase_list();
        $t->assert_api_to_ui($phr_lst, new phrase_list_ui());

        // math is dominant in a phrase list use math phrases as a suggestion for a new phrase
        $phr_lst_ui = $t_phr->ui_phrase_list();
        $phr = $phr_lst_ui->mainly();
        if ($phr != null) {
            $t->assert_text_contains('Main word is "math"', $phr->name(), word_names::MATH);
        }


        $t->subheader($ts . 'column order');

        // positive: the "is next main column after" chain orders the main columns and the
        // "is explaining column for" triples put each explaining column behind its main column
        $test_name = 'the explaining columns follow their main column';
        $phr_lst_ui = $t_phr->list_columns_ordered_ui();
        $target = implode(', ', [word_names::PROBLEM, word_names::LOSS, word_names::COST,
            word_names::SOLUTION, word_names::GAIN]);
        $t->assert($test_name, implode(', ', $this->column_names($phr_lst_ui)), $target);

        // negative: without the main column chain nothing tells which main column is the left
        // one, so the main columns keep the order of their explaining triples
        $test_name = 'without the main column chain the explaining triples decide';
        $phr_lst_ui = $t_phr->list_columns_unchained_ui();
        $target = implode(', ', [word_names::SOLUTION, word_names::GAIN,
            word_names::PROBLEM, word_names::LOSS, word_names::COST]);
        $t->assert($test_name, implode(', ', $this->column_names($phr_lst_ui)), $target);

        // negative: a circular main column chain has no first main column, so it is not walked,
        // but the columns still fall back to the explaining triples instead of being dropped
        $test_name = 'a circular main column chain drops no column';
        $phr_lst_ui = $t_phr->list_columns_circular_ui();
        $target = implode(', ', [word_names::SOLUTION, word_names::GAIN,
            word_names::PROBLEM, word_names::LOSS, word_names::COST]);
        $t->assert($test_name, implode(', ', $this->column_names($phr_lst_ui)), $target);

        // negative: a defined column that no explaining triple links to a main column is added
        // behind the ordered columns, so that no defined column is missing from the table
        $test_name = 'a column with no explaining triple is appended';
        $phr_lst_ui = $t_phr->list_columns_partly_explained_ui();
        $target = implode(', ', [word_names::PROBLEM, word_names::LOSS,
            word_names::SOLUTION, word_names::GAIN, word_names::COST]);
        $t->assert($test_name, implode(', ', $this->column_names($phr_lst_ui)), $target);

        // negative: the order triples alone define no column, so a list whose triples name no
        // column tier names no column and the caller falls back to its own ranking
        $test_name = 'a list without a column definition names no column';
        $phr_lst_ui = $t_phr->phrase_list_ui();
        $t->assert($test_name, $phr_lst_ui->column_ids(), []);

        // a table asks for the phrase of each column in several steps, so it gets all column
        // phrases with one walk over the list, keyed by the phrase id of the column
        $test_name = 'the column phrases are keyed by the column ids';
        $col_phrs = $t_phr->list_columns_partly_explained_ui()->column_phrases();
        $col_ids = $t_phr->list_columns_partly_explained_ui()->column_ids();
        sort($col_ids);
        $col_keys = array_keys($col_phrs);
        sort($col_keys);
        $t->assert($test_name, $col_keys, $col_ids);
        $test_name = '... and a column built from a triple is the triple';
        $pot_loss_id = -triple_names::POTENTIAL_LOSS_ID;
        $col_phr = $t_phr->list_columns_potential_loss_ui()->column_phrases()[$pot_loss_id] ?? null;
        $t->assert_true($test_name, $col_phr?->is_triple() ?? false);
        // negative: a list without a column definition has no column phrase
        $test_name = 'a list without a column definition has no column phrase';
        $t->assert($test_name, $t_phr->phrase_list_ui()->column_phrases(), []);

        // the tier of a column says on which screens it is shown, so the table can hide a column
        // per screen size instead of dropping it; the "loss" and the "potential loss" column are
        // defined as major columns, the "reason" column as a main and the "cost" column as a
        // minor column
        // the tier is named by its code id, because the api sends its name in the language of the page
        // the column and its units are named by their phrase id, because the api sends the related phrases in the
        // language of the page, but the phrases of the numbers in the default language
        $phr_lst_ui = $t_phr->list_columns_potential_loss_ui();
        $test_name = 'the tier of a major column is returned';
        $t->assert($test_name, $phr_lst_ui->column_tier(word_names::LOSS_ID),
            triples::SYSTEM_COLUMN_MAJOR_CODE_ID);
        $test_name = '... also for a column built from a triple';
        $t->assert($test_name, $phr_lst_ui->column_tier($pot_loss_id),
            triples::SYSTEM_COLUMN_MAJOR_CODE_ID);
        $test_name = 'the tier of a main column is returned';
        $t->assert($test_name, $t_phr->list_global_problems_ui()->column_tier(word_names::REASON_ID),
            triples::SYSTEM_COLUMN_MAIN_CODE_ID);
        $test_name = 'the tier of a minor column is returned';
        $t->assert($test_name, $t_phr->list_columns_ordered_ui()->column_tier(word_names::COST_ID),
            triples::SYSTEM_COLUMN_MINOR_CODE_ID);
        // negative: a phrase that no triple of the list links to a tier is no column, so it has
        // no tier and the caller shows it on every screen
        $test_name = 'a phrase that is no column has no tier';
        $t->assert($test_name, $phr_lst_ui->column_tier(word_names::GAIN_ID), '');
        // e.g. the tier "wichtige Spalte (System)" of a page in German
        $test_name = 'the tier with a name in another language is found by its code id';
        $phr_lst_ui = $t_phr->list_columns_loss_de_ui();
        $t->assert($test_name, $phr_lst_ui->column_tier(word_names::LOSS_ID),
            triples::SYSTEM_COLUMN_MAJOR_CODE_ID);
        $test_name = '... so its column is named';
        $t->assert($test_name, $phr_lst_ui->column_ids(), [word_names::LOSS_ID]);
        $test_name = '... and has its column phrase';
        $t->assert($test_name, array_keys($phr_lst_ui->column_phrases()), [word_names::LOSS_ID]);
        // the phrase data answer names the sides of a triple only, so a tier without code id is found by its name
        $test_name = 'the tier without code id is found by its name in the default language';
        $phr_lst_ui = $t_phr->list_columns_loss_tier_without_code_id_ui();
        $t->assert($test_name, $phr_lst_ui->column_tier(word_names::LOSS_ID),
            triples::SYSTEM_COLUMN_MAJOR_CODE_ID);
        // negative: a triple named like a tier in German, but without the code id of the tier, is no tier
        $test_name = 'a phrase linked to a tier with a name in another language but without code id has no tier';
        $phr_lst_ui = $t_phr->list_columns_loss_de_without_code_id_ui();
        $t->assert($test_name, $phr_lst_ui->column_tier(word_names::LOSS_ID), '');
        $test_name = '... so no column is named';
        $t->assert($test_name, $phr_lst_ui->column_ids(), []);
        $test_name = '... and no column phrase';
        $t->assert($test_name, $phr_lst_ui->column_phrases(), []);

        // a column can be defined per unit, e.g. the potential gain in EUR as a major and in HTP
        // as a minor column, where the unit names the measure whatever the scaling
        $phr_lst_ui = $t_phr->list_columns_gain_units_ui();
        $pot_gain_id = -triple_names::POTENTIAL_GAIN_ID;
        $test_name = 'the tier of a column in a unit is the tier of its unit definition';
        $t->assert($test_name, $phr_lst_ui->column_tier($pot_gain_id,
            [word_names::TRILLION_ID, word_names::EUR_ID]), triples::SYSTEM_COLUMN_MAJOR_CODE_ID);
        $test_name = '... also for the other unit';
        $t->assert($test_name, $phr_lst_ui->column_tier($pot_gain_id,
            [word_names::BILLION_ID, word_names::HTP_ID]), triples::SYSTEM_COLUMN_MINOR_CODE_ID);
        // negative: a unit that no definition names has no tier, if no definition is for any unit
        $test_name = 'a column in a unit without a definition has no tier';
        $pct_id = words::PCT_ID;
        $t->assert($test_name, $phr_lst_ui->column_tier($pot_gain_id, [$pct_id]), '');
        // negative: a definition for any unit is the fallback for a unit without a definition
        $test_name = 'a column in an undefined unit has the tier of the definition for any unit';
        $t->assert($test_name, $t_phr->list_columns_potential_gain_ui()->column_tier(
            $pot_gain_id, [$pct_id]), triples::SYSTEM_COLUMN_MAJOR_CODE_ID);
        $test_name = 'the definitions per unit name the column phrase once';
        $t->assert($test_name, $phr_lst_ui->column_ids(), [$pot_gain_id]);

        // the api sends the related phrases in the language of the page, but the phrases of the numbers in the default
        // language, so the table finds the definitions of a phrase of a number by its id
        $test_name = 'a list in another language defines the columns of the default language';
        $ren_lst = $t_phr->list_global_problems_renamed_ui();
        $col_ids = [word_names::PROBLEM_ID, -triple_names::POTENTIAL_LOSS_ID, word_names::REASON_ID,
            word_names::SOLUTION_ID, -triple_names::POTENTIAL_GAIN_ID];
        $t->assert_contains($test_name, $ren_lst->column_ids(), $col_ids);
        $test_name = '... with the same tier';
        $t->assert($test_name, $ren_lst->column_tier($pot_loss_id), triples::SYSTEM_COLUMN_MAJOR_CODE_ID);
        // negative: the name in the default language would select no column, so only the id joins the two answers
        $test_name = '... but no column phrase has the name in the default language';
        $ren_names = array_map(fn($phr) => $phr->name(), $ren_lst->column_phrases());
        $t->assert_contains_not($test_name, $ren_names, triple_names::POTENTIAL_LOSS);


        $t->subheader($ts . 'code id');

        // the start view finds its system phrases by code id, because the api sends their names in the language of the page
        $test_name = 'a phrase of the list is found by its code id';
        $phr_lst_ui = $t_phr->list_global_problems_ui();
        $phr = $phr_lst_ui->get_by_code_id(triples::GLOBAL_PROBLEM_CODE_ID);
        $t->assert($test_name, $phr?->name() ?? '', triple_names::GLOBAL_PROBLEM);
        // negative: the name is no code id, so the lookup never depends on the language of the names
        $test_name = '... but not by its name';
        $phr = $phr_lst_ui->get_by_code_id(triples::GLOBAL_PROBLEM);
        $t->assert($test_name, $phr?->name() ?? '', '');


        $t->subheader($ts . 'child phrases');

        // the phrases that a triple of the list links to the given phrase, e.g. the problems
        // that the triples "<problem> (global problem)" link to "global problem"; the phrase
        // counterpart of child_ids, used where the phrase is needed and not only the id
        $test_name = 'the phrases linked to the given phrase are returned';
        $phr_lst_ui = $t_phr->list_global_problems_ui();
        $phr = $t_trp->global_problem_ui()->phrase();
        $t->assert_contains($test_name, $phr_lst_ui->child_phrases($phr)->names(),
            [triple_names::GLOBAL_WARMING, word_names::POPULISM]);
        $test_name = '... and the phrase itself is not one of them';
        $t->assert_text_not_contains($test_name,
            implode(', ', $phr_lst_ui->child_phrases($phr)->names()), triple_names::GLOBAL_PROBLEM);
        // "of" attributes the from side to the to side instead of classifying it, so "potential
        // loss of reason" makes "potential loss" no reason, while "climate gas emissions (reason)"
        // links a reason to "reason" (see value_list::phrase_of_column)
        $test_name = 'a triple with the verb "of" names no child';
        $cge_id = -triple_names::CLIMATE_GAS_EMISSIONS_ID;
        $t->assert($test_name, $phr_lst_ui->child_ids($t_wrd->word_reason_ui()->phrase()), [$cge_id]);
        // the children are found by the id, because a phrase of a number has the name of the default language
        $test_name = 'the children of a list in another language are found by the id';
        $ren_lst = $t_phr->list_global_problems_renamed_ui();
        $t->assert($test_name, $ren_lst->child_ids($t_wrd->word_reason_ui()->phrase()), [$cge_id]);
        // a number of a row can name the link instead of the linked phrase, e.g. the numbers of
        // "civic education (populism solution)" are the numbers of a row of "populism solution"
        $test_name = 'the rows of a phrase are the linked phrases and the linking triples';
        $phr_lst_ui = $t_phr->list_global_problems_ui();
        $row_ids = $phr_lst_ui->row_ids($phr);
        $gw_ids = [-triple_names::GLOBAL_WARMING_ID, -triple_names::GLOBAL_WARMING_PROBLEM_ID];
        $t->assert_contains($test_name, $row_ids, $gw_ids);
        // negative: the link with the verb "of" names no row, like it names no child
        $test_name = '... but not a triple with the verb "of"';
        $reason_rows = $phr_lst_ui->row_ids($t_wrd->word_reason_ui()->phrase());
        $t->assert_contains_not($test_name, $reason_rows, [-triple_names::POTENTIAL_LOSS_OF_REASON_ID]);
        // negative: a list without a triple that links to the given phrase has no child of it
        $test_name = 'a list with no link to the given phrase returns no child';
        $phr_lst_ui = $t_phr->list_columns_loss_ui();
        $t->assert($test_name, $phr_lst_ui->child_phrases($phr)->names(), []);


        $t->subheader($ts . 'add view phrases');

        // "<<parent> has a <phrase>> can be <keyword>" e.g. the add view asks for the potential loss of a new global problem
        $test_name = 'the add view asks for the potential loss of a new global problem';
        $phr_lst_ui = $t_phr->list_global_problems_add_ui();
        $mnd_names = $phr_lst_ui->add_view_phrases($phr, triples::SYSTEM_ADD_MANDATORY_CODE_ID)->names();
        $t->assert($test_name, $mnd_names, [triple_names::POTENTIAL_LOSS]);
        $test_name = '... and offers the potential gain';
        $sug_names = $phr_lst_ui->add_view_phrases($phr, triples::SYSTEM_ADD_SUGGESTED_CODE_ID)->names();
        $t->assert($test_name, $sug_names, [triple_names::POTENTIAL_GAIN]);
        // negative: another parent has no phrase that the add view asks for
        $test_name = 'the add view asks nothing for a new reason';
        $rsn = $t_wrd->word_reason_ui()->phrase();
        $rsn_names = $phr_lst_ui->add_view_phrases($rsn, triples::SYSTEM_ADD_MANDATORY_CODE_ID)->names();
        $t->assert($test_name, $rsn_names, []);
        // negative: without the keyword triples the add view asks nothing
        $test_name = 'a list without the keyword triples asks nothing';
        $no_kwd_lst = $t_phr->list_global_problems_ui();
        $no_kwd_names = $no_kwd_lst->add_view_phrases($phr, triples::SYSTEM_ADD_MANDATORY_CODE_ID)->names();
        $t->assert($test_name, $no_kwd_names, []);


        $t->subheader($ts . 'column list phrases');

        // the start page loads the children of these list triples, so that the ", ..." behind a
        // cell counts every phrase of the list and not only those that carry a number of the row
        $test_name = 'the list triple of a column is returned once';
        $phr_lst_ui = $t_phr->list_global_warming_one_reason_ui();
        $t->assert($test_name, $phr_lst_ui->column_list_phrases([word_names::REASON_ID])->names(),
            [triple_names::GLOBAL_WARMING_REASON]);
        // negative: "global warming reason" collects reasons, so it is no list of the solutions
        $test_name = 'a list triple of another column is not returned';
        $t->assert($test_name, $phr_lst_ui->column_list_phrases([word_names::SOLUTION_ID])->names(), []);


        $t->subheader($ts . 'triple list');

        // the table editor lists the columns related to "populism solution", which is related to
        // "problem", because "populism is a global problem" and "global problem" is built from "problem"
        $test_name = 'the parents follow the sides and the links up to the top';
        $msg_ui = new user_message_ui();
        $phr_lst_ui = $t_phr->list_column_tiers_ui();
        $phr = $t_trp->populism_solution_ui()->phrase();
        $t->assert_contains($test_name, $phr_lst_ui->parents_all($phr, $msg_ui)->names(),
            [word_names::SOLUTION, word_names::POPULISM, triple_names::GLOBAL_PROBLEM, word_names::PROBLEM]);
        $msg_ui->reset();
        $test_name = '... but not to a phrase that links to a parent';
        $t->assert_text_not_contains($test_name,
            implode(', ', $phr_lst_ui->parents_all($phr, $msg_ui)->names()), triple_names::COLUMN_PROBLEM);
        $msg_ui->reset();
        $test_name = 'the sides only are not linked up';
        $t->assert_text_not_contains($test_name,
            implode(', ', $phr_lst_ui->parents_all($phr, $msg_ui, true)->names()), triple_names::GLOBAL_PROBLEM);
        $msg_ui->reset();
        $test_name = 'the sub types of a type are in the order of their definition';
        $typ = $phr_lst_ui->get_by_name(triple_names::SYSTEM_COLUMN, $msg_ui);
        $sub_names = array_map(fn($sub) => $sub->name(), $phr_lst_ui->sub_types($typ, $msg_ui));
        $t->assert($test_name, $sub_names, [triple_names::SYSTEM_COLUMN_MAJOR, triple_names::SYSTEM_COLUMN_MINOR]);
        $msg_ui->reset();
        // the name of a phrase in the list is found without a backend call, e.g. the selected phrase of an editor
        $test_name = 'a phrase of the list is found by its name';
        $phr_found = $phr_lst_ui->load_or_get_by_name(triple_names::SYSTEM_COLUMN, $msg_ui);
        $t->assert($test_name, $phr_found?->name(), triple_names::SYSTEM_COLUMN);
        $test_name = '... without a message';
        $t->assert($test_name, $msg_ui->is_ok(), true);
        $msg_ui->reset();
        // an unknown name would ask the backend, which a unit test has not, so only names of the list are tested
        $test_name = '... and another phrase of the list too';
        $major_found = $phr_lst_ui->load_or_get_by_name(triple_names::SYSTEM_COLUMN_MAJOR, $msg_ui);
        $t->assert($test_name, $major_found?->name(), triple_names::SYSTEM_COLUMN_MAJOR);
        $msg_ui->reset();
        $test_name = 'a type without sub types is its own sub type';
        $tier = $phr_lst_ui->get_by_name(triple_names::SYSTEM_COLUMN_MAJOR, $msg_ui);
        $sub_names = array_map(fn($sub) => $sub->name(), $phr_lst_ui->sub_types($tier, $msg_ui));
        $t->assert($test_name, $sub_names, [triple_names::SYSTEM_COLUMN_MAJOR]);
        $msg_ui->reset();
        $test_name = 'the triples of a type that are built from a parent are listed';
        $par_lst = $phr_lst_ui->parents_all($phr, $msg_ui);
        $t->assert($test_name, $phr_lst_ui->related_triples_to($tier, $par_lst, $msg_ui)->names(),
            [triple_names::COLUMN_PROBLEM, triple_names::COLUMN_SOLUTION]);
        $msg_ui->reset();
        $test_name = 'a triple of a type that is built from no parent is not listed';
        $minor = $phr_lst_ui->get_by_name(triple_names::SYSTEM_COLUMN_MINOR, $msg_ui);
        $t->assert($test_name, $phr_lst_ui->related_triples_to($minor, $par_lst, $msg_ui)->names(), []);
        $msg_ui->reset();
        $test_name = 'a list has any of the given phrases';
        $t->assert_true($test_name, $par_lst->has_any_of($phr_lst_ui));
        $test_name = 'a list has none of the phrases of an empty list';
        $t->assert_false($test_name, $par_lst->has_any_of(new phrase_list_ui()));


        $t->subheader($ts . 'parent names');

        // the mirror of child_ids: the names of the phrases that the given phrase links to,
        // e.g. "global problem" for "global warming" because of "global warming (global problem)"
        $test_name = 'the names of the phrases that the given phrase links to are returned';
        $phr_lst_ui = $t_phr->list_global_problems_ui();
        $phr = $t_trp->global_warming_ui()->phrase();
        $t->assert($test_name, $phr_lst_ui->parent_names($phr), [triple_names::GLOBAL_PROBLEM]);
        $test_name = '... each parent once, so a second link adds its parent behind the first';
        $phr_lst_ui = $t_phr->list_global_problems_second_parent_ui();
        $t->assert($test_name, $phr_lst_ui->parent_names($phr), [triple_names::GLOBAL_PROBLEM, word_names::POTENTIAL]);
        // negative: a phrase that links to nothing in the list has no parent, although the
        // list links other phrases to it
        $test_name = 'a phrase that links to no phrase of the list has no parent';
        $t->assert($test_name, $phr_lst_ui->parent_names($t_trp->global_problem_ui()->phrase()), []);
        // the parents of a phrase of a number are found by its id and named like the list, which is in the language of
        // the page, because the names are the text that a row is sorted by
        $test_name = 'the parents of a list in another language are found by the id';
        $ren_lst = $t_phr->list_global_problems_renamed_ui();
        $ren_parents = $ren_lst->parent_names($phr);
        $t->assert($test_name, $ren_parents, [triple_names::GLOBAL_PROBLEM . test_phrases::RENAMED_SUFFIX]);
        // negative: the parent keeps the name of the list and not the name in the default language
        $test_name = '... and named in the language of the list';
        $t->assert_contains_not($test_name, $ren_parents, [triple_names::GLOBAL_PROBLEM]);

        // the copy with the link index for the build of one table returns the same names as
        // the list, because the index is created by the same rules in one pass over the list
        $test_name = 'the copy with the link index returns the same parents';
        $idx_lst = $phr_lst_ui->with_link_index();
        $t->assert($test_name, $idx_lst->parent_names($phr), [triple_names::GLOBAL_PROBLEM, word_names::POTENTIAL]);
        $test_name = '... and the same children';
        $t->assert($test_name, $idx_lst->child_ids($t_trp->global_problem_ui()->phrase()),
            $phr_lst_ui->child_ids($t_trp->global_problem_ui()->phrase()));
        $test_name = '... and no parent for a phrase that links to nothing';
        $t->assert($test_name, $idx_lst->parent_names($t_trp->global_problem_ui()->phrase()), []);
        // negative: the index of an empty list knows no link
        $test_name = 'the copy of an empty list with the link index has no parents';
        $t->assert($test_name, new phrase_list_ui()->with_link_index()->parent_names($phr), []);


        $t->subheader($ts . 'request cache');

        $msg_ui = new user_message_ui();
        $phr_lst_ui = $t_phr->list_global_problems_ui();
        $gwp = $t_phr->list_global_problems_second_parent_ui()->get(triple_names::GWP_ID * -1);
        $test_name = 'the triples from a phrase are its children';
        $t->assert($test_name, $phr_lst_ui->children($phr, $msg_ui)->ids(), [triple_names::GLOBAL_WARMING_PROBLEM_ID * -1]);
        $test_name = '... also a triple that is added later';
        $phr_lst_ui->add($gwp, $msg_ui);
        $child_ids = [triple_names::GLOBAL_WARMING_PROBLEM_ID * -1, triple_names::GWP_ID * -1];
        $t->assert($test_name, $phr_lst_ui->children($phr, $msg_ui)->ids(), $child_ids);
        $test_name = '... and only those with the verb if one is given';
        $t->assert($test_name, $phr_lst_ui->children($phr, $msg_ui, $gwp->get_verb())->ids(), $child_ids);
        // negative: another verb, a phrase that is only the to side and a removed triple
        $test_name = '... but none with another verb';
        $other_vrb = $phr_lst_ui->get(triple_names::GLOBAL_WARMING_ID * -1)->get_verb();
        $t->assert($test_name, $phr_lst_ui->children($phr, $msg_ui, $other_vrb)->ids(), []);
        $test_name = 'a phrase without a triple from it has no children';
        $t->assert($test_name, $phr_lst_ui->children($gwp->get_to(), $msg_ui)->ids(), []);
        $test_name = 'a removed triple is no child any more';
        $phr_lst_ui->unset_by_id($gwp->id());
        $t->assert($test_name, $phr_lst_ui->children($phr, $msg_ui)->ids(), [triple_names::GLOBAL_WARMING_PROBLEM_ID * -1]);

        $test_name = 'a phrase is replaced by the phrase of the cache with the same id';
        // the object ids, because the phrase must be the same object and not only an equal one
        $cac_phr_id = spl_object_id($phr_lst_ui->get($phr->id()));
        $cached_id = spl_object_id($phr_lst_ui->cached_phrase($phr));
        $t->assert_same($test_name, $cached_id, $cac_phr_id);
        // negative: a phrase that the cache does not have stays itself
        $test_name = '... and stays itself if the cache does not have it';
        $gwp_id = spl_object_id($gwp);
        $kept_id = spl_object_id($phr_lst_ui->cached_phrase($gwp));
        $t->assert_same($test_name, $kept_id, $gwp_id);

        $test_name = 'the symbols of a phrase';
        $sym_lst = $t_phr->list_unit_symbol_cache_ui();
        $mio = $sym_lst->get(word_names::MIO_ID);
        $mio_symbol = $sym_lst->get(triple_names::MIO_SYMBOL_ID * -1);
        $t->assert($test_name, $sym_lst->symbols_of($mio)->ids(), [word_names::MIO_SHORT_ID, word_names::M_ID]);
        $test_name = '... but not of a symbol triple that is removed later';
        $sym_lst->unset_by_id($mio_symbol->id());
        $t->assert($test_name, $sym_lst->symbols_of($mio)->ids(), [word_names::M_ID]);
        $test_name = '... and again if it is added';
        $sym_lst->add($mio_symbol, $msg_ui);
        $t->assert($test_name, $sym_lst->symbols_of($mio)->ids(), [word_names::M_ID, word_names::MIO_SHORT_ID]);
        // negative: a phrase that is itself a symbol has none
        $test_name = 'a symbol has no symbol';
        $t->assert($test_name, $sym_lst->symbols_of($sym_lst->get(word_names::M_ID))->ids(), []);
        $test_name = 'the phrase that a symbol stands for';
        $mio_short = $sym_lst->get(word_names::MIO_SHORT_ID);
        $t->assert($test_name, $sym_lst->stands_for($mio_short)?->id(), word_names::MIO_ID);
        $test_name = '... but not of a symbol triple that is removed later';
        $sym_lst->unset_by_id($mio_symbol->id());
        $t->assert_null($test_name, $sym_lst->stands_for($mio_short));
        // negative: a phrase that is no symbol stands only for itself
        $test_name = 'a phrase that is no symbol stands for no other phrase';
        $t->assert_null($test_name, $sym_lst->stands_for($mio));


        $t->subheader($ts . 'import names');

        // an entry of the assigned json array that names no phrase is reported to the caller,
        // because the import would silently assign one phrase less than the json file asks for
        $test_name = 'an empty phrase name of an import is reported';
        $phr_lst = new phrase_list($t->usr1);
        $mapped = $phr_lst->import_map_names([word_names::MATH, ''], $msg);
        $t->assert_false($test_name, $mapped);
        $test_name = 'the empty phrase name message names the json part';
        $t->assert_text_contains($test_name, $msg->text(), word_names::MATH);
        $msg->reset();

        // a json array with only real names is mapped without any message
        $test_name = 'a list of phrase names is mapped';
        $phr_lst = new phrase_list($t->usr1);
        $mapped = $phr_lst->import_map_names([word_names::MATH, word_names::CONST_NAME], $msg);
        $t->assert_true($test_name, $mapped);

        // the phrases of an import have no id yet, so they are added to the list by their name
        $test_name = 'both names of the import are in the phrase list';
        $t->assert($test_name, $phr_lst->count(), 2);

        // e.g. the context of a wikipedia table names the phrases that the conversion assumes, for the user of the message
        $test_name = 'the words of an import context are mapped';
        $phr_lst = $t_phr->list_empty();
        $ctx = [json_fields::WORDS => [[json_fields::NAME => word_names::MATH], [json_fields::NAME => word_names::CONST_NAME]]];
        $mapped = $phr_lst->import_context($ctx, $msg);
        $t->assert_true($test_name, $mapped);
        $test_name = '... and are in the phrase list';
        $ctx_names = $phr_lst->names();
        $t->assert($test_name, $ctx_names, [word_names::MATH, word_names::CONST_NAME]);
        $msg->reset();

        // negative: a word without name is reported, because the context would silently miss one phrase;
        // the plural shows that the message names the json part of the word
        $test_name = 'a word without name in an import context is reported';
        $phr_lst = $t_phr->list_empty();
        $ctx = [json_fields::WORDS => [
            [json_fields::NAME => word_names::MATH],
            [json_fields::NAME => '', json_fields::PLURAL => word_names::MATH_PLURAL]]];
        $phr_lst->import_context($ctx, $msg);
        $t->assert_msg_false($test_name, $msg, word_names::MATH_PLURAL);

        $test_name = 'the triples of an import context are mapped';
        $phr_lst = $t_phr->list_empty();
        $ctx = [json_fields::TRIPLES => [[
            json_fields::NAME => triple_names::MATH_CONST,
            json_fields::EX_FROM => word_names::CONST_NAME,
            json_fields::EX_VERB => verbs::PART_NAME,
            json_fields::EX_TO => word_names::MATH]]];
        $phr_lst->import_context($ctx, $msg);
        $ctx_names = $phr_lst->names();
        $t->assert($test_name, $ctx_names, [triple_names::MATH_CONST]);
        $msg->reset();

        // negative: without from and to the triple has no generated name either
        $test_name = 'a triple without name in an import context is reported';
        $phr_lst = $t_phr->list_empty();
        $ctx = [json_fields::TRIPLES => [[json_fields::NAME => '', json_fields::DESCRIPTION => triple_names::MATH_CONST_COM]]];
        $phr_lst->import_context($ctx, $msg);
        $t->assert_msg_false($test_name, $msg, triple_names::MATH_CONST_COM);

        // negative: the list refuses a named triple without from and to, which the message must show
        $test_name = 'a triple without from and to in an import context is reported';
        $phr_lst = $t_phr->list_empty();
        $ctx = [json_fields::TRIPLES => [[json_fields::NAME => triple_names::MATH_CONST]]];
        $phr_lst->import_context($ctx, $msg);
        $t->assert_msg_false($test_name, $msg, msg_id::TRIPLE_PHRASE_TO_NAME_MISSING->value);

        // the add updates the name hash table without a rebuild, so it must add the plural like the rebuild
        $test_name = 'a word added to a phrase list is found by its plural';
        $phr_lst = new phrase_list($t->usr1);
        $phr_lst->add_by_key($t_wrd->word_inhabitant()->phrase());
        // the lookup builds the name hash table, so that the next add updates it
        $phr_lst->get_by_name(word_names::INHABITANTS, $msg);
        $phr_lst->add_by_key($t_wrd->word_filled_add()->phrase());
        $phr = $phr_lst->get_by_name(word_names::TEST_ADD_PLURAL, $msg);
        $t->assert($test_name, $phr?->name(), word_names::TEST_ADD);
        $t->assert_msg($test_name, $msg);
        $test_name = '... and a triple by its plural';
        $trp = new test_triples($t)->triple();
        $trp->plural = triple_names::MATH_CONST_PLURAL;
        $phr_lst->add_by_key($trp->phrase());
        $phr = $phr_lst->get_by_name(triple_names::MATH_CONST_PLURAL, $msg);
        $t->assert($test_name, $phr?->name(), triple_names::MATH_CONST);
        // negative: a triple without plural is found only by its name
        $test_name = '... but not a triple without plural';
        $phr_lst = new phrase_list($t->usr1);
        $phr_lst->add_by_key(new test_triples($t)->triple()->phrase());
        $found = in_array(triple_names::MATH_CONST_PLURAL, array_keys($phr_lst->name_pos_lst()));
        $t->assert_false($test_name, $found);


        $t->subheader($ts . 'combined objects like phrases should not be used for im- or export, so not tests is needed. Instead the single objects like word or triple should be im- and exported');

    }

    /**
     * @param phrase_list_ui $lst a frontend list with column definitions
     * @return array the names of the column phrases in the order of the column ids, so that a test shows the order by name
     */
    private function column_names(phrase_list_ui $lst): array
    {
        $col_phrs = $lst->column_phrases();
        return array_map(fn(int $id) => $col_phrs[$id]->name(), $lst->column_ids());
    }

    /**
     * create the standard phrase list test object without using a database connection
     */
    function get_phrase_list(test_cleanup $t): phrase_list
    {
        $phr_lst = new phrase_list($t->usr1);
        $phr_lst->add($this->get_phrase_add($t));
        $phr_lst->add($this->get_time_phrase($t));
        return $phr_lst;
    }

    /**
     * same as get_phrase_list but without time phrase
     */
    private function get_phrase_list_ex_time(test_cleanup $t): phrase_list
    {
        $phr_lst = new phrase_list($t->usr1);
        $phr_lst->add($this->get_phrase_add($t));
        return $phr_lst;
    }

    /**
     * create the standard filled phrase object
     */
    private function get_phrase_add(test_cleanup $t): phrase
    {
        $wrd = new word($t->usr1);
        $wrd->set(words::DEFAULT_WORD_ID, word_names::TEST_ADD);
        return $wrd->phrase();
    }

    /**
     * create the filled time phrase object
     */
    private function get_time_phrase(test_cleanup $t): phrase
    {
        global $sys;

        $wrd = new word($t->usr1);
        $wrd->set(word_names::CONST_ID, word_names::TEST_RENAMED);
        $wrd->type_id = $sys->typ_lst->phr_typ->id(phrase_type_shared::TIME);
        return $wrd->phrase();
    }

    /**
     * create the standard filled phrase object
     */
    private function get_phrase(test_cleanup $t, int $id, string $name): phrase
    {
        $wrd = new word($t->usr1);
        $wrd->set($id, $name);
        return $wrd->phrase();
    }

    /**
     * test the SQL statement creation for a phrase list in all SQL dialect
     * and check if the statement name is unique
     *
     * @param test_cleanup $t the test environment
     * @param sql_db $db_con the test database connection
     * @param phrase_list $lst the empty phrase list object
     * @param phr_ids $ids filled with a list of word ids to be used for the query creation
     */
    private function assert_sql_names_by_ids(
        test_cleanup $t,
        sql_db $db_con,
        phrase_list $lst,
        phr_ids $ids): void
    {
        // check the Postgres query syntax
        $db_con->db_type = sql_db::POSTGRES;
        $qp = $lst->load_names_sql_by_ids($db_con->sql_creator(), $ids);
        $result = $t->assert_qp($qp, $db_con->db_type);

        // ... and check the MySQL query syntax
        if ($result) {
            $db_con->db_type = sql_db::MYSQL;
            $qp = $lst->load_names_sql_by_ids($db_con->sql_creator(), $ids);
            $t->assert_qp($qp, $db_con->db_type);
        }
    }

    /**
     * test the SQL statement creation to get the phrases on one side of the triples of a verb
     *
     * @param sql_creator $sc does not need to be connected to a real database
     * @param test_cleanup $t the testing object with the error counting of this test run
     * @param phrase_list $lst the phrase list that creates the sql statement
     * @param verb $vrb the verb of the triples
     * @param foaf_direction $direction up for the to side, down for the from side
     */
    private function assert_sql_by_verb(
        sql_creator    $sc,
        test_cleanup   $t,
        phrase_list    $lst,
        verb           $vrb,
        foaf_direction $direction): void
    {
        // check the Postgres query syntax
        $sc->set_db_type(sql_db::POSTGRES);
        $qp = $lst->load_sql_by_verb($sc, $vrb, $direction);
        $result = $t->assert_qp($qp, $sc->db_type());

        // ... and check the MySQL query syntax
        if ($result) {
            $sc->set_db_type(sql_db::MYSQL);
            $qp = $lst->load_sql_by_verb($sc, $vrb, $direction);
            $t->assert_qp($qp, $sc->db_type());
        }
    }

    /**
     * similar to assert_load_sql_name from test_base but to test the SQL statement creation
     * to get the linked phrases
     *
     * @param sql_db $db_con does not need to be connected to a real database
     * @param test_cleanup $t the testing object with the error counting of this test run
     * @param object $usr_obj the user sandbox object e.g. a word
     * @param verb|null $vrb to select only words linked with this verb
     * @param foaf_direction $direction to define the link direction
     */
    private function assert_sql_linked_phrases(
        sql_creator    $sc,
        test_cleanup   $t,
        object         $usr_obj,
        ?verb          $vrb,
        foaf_direction $direction): void
    {
        // check the Postgres query syntax
        $sc->set_db_type(sql_db::POSTGRES);
        $qp = $usr_obj->load_sql_linked_phrases($sc, $vrb, $direction);
        $result = $t->assert_qp($qp, $sc->db_type());

        // ... and check the MySQL query syntax
        if ($result) {
            $sc->set_db_type(sql_db::MYSQL);
            $qp = $usr_obj->load_sql_linked_phrases($sc, $vrb, $direction);
            $t->assert_qp($qp, $sc->db_type());
        }
    }

    /**
     * similar to assert_sql_linked_phrases from test_base but to test the SQL statement creation
     * to get the linked phrases and using the separate sql creator
     *
     * @param sql_db $db_con does not need to be connected to a real database
     * @param test_cleanup $t the testing object with the error counting of this test run
     * @param object $usr_obj the user sandbox object e.g. a word
     * @param verb|null $vrb to select only words linked with this verb
     * @param foaf_direction $direction to define the link direction
     */
    private function assert_sql_by_phr_lst(
        sql_db         $db_con,
        test_cleanup   $t,
        object         $usr_obj,
        ?verb          $vrb,
        foaf_direction $direction): void
    {
        // check the Postgres query syntax
        $db_con->db_type = sql_db::POSTGRES;
        $qp = $usr_obj->load_sql_by_phr_lst($db_con->sql_creator(), $vrb, $direction);
        $result = $t->assert_qp($qp, $db_con->db_type);

        // ... and check the MySQL query syntax
        if ($result) {
            $db_con->db_type = sql_db::MYSQL;
            $qp = $usr_obj->load_sql_by_phr_lst($db_con->sql_creator(), $vrb, $direction);
            $t->assert_qp($qp, $db_con->db_type);
        }
    }

}