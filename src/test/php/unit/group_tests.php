<?php

/*

  test/php/unit/phrase_group.php - unit tests related to a phrase group
  ------------------------------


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
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\test\php\const\paths as test_paths;

include_once paths::MODEL_GROUP . 'group_id.php';
include_once paths::MODEL_GROUP . 'group_link.php';
include_once paths::MODEL_GROUP . 'group_list.php';
include_once paths::MODEL_GROUP . 'result_id.php';
include_once paths::SHARED_CONST . 'groups.php';
include_once paths::SHARED_CONST_FIELDS . 'fields.php';
include_once paths::SHARED_ENUM . 'messages.php';
include_once paths::SHARED . 'group_id_url.php';
include_once test_paths::CONST . 'triple_names.php';

use Zukunft\ZukunftCom\main\php\cfg\db\sql;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_creator;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type_list;
use Zukunft\ZukunftCom\main\php\cfg\group\group;
use Zukunft\ZukunftCom\main\php\cfg\group\group_id;
use Zukunft\ZukunftCom\main\php\cfg\group\group_link;
use Zukunft\ZukunftCom\main\php\cfg\group\group_list;
use Zukunft\ZukunftCom\main\php\cfg\group\result_id;
use Zukunft\ZukunftCom\main\php\cfg\helper\data_object;
use Zukunft\ZukunftCom\main\php\cfg\language\language;
use Zukunft\ZukunftCom\main\php\cfg\language\translation;
use Zukunft\ZukunftCom\main\php\cfg\language\translation_list;
use Zukunft\ZukunftCom\main\php\cfg\log\change_values_norm;
use Zukunft\ZukunftCom\main\php\cfg\log\changes_big;
use Zukunft\ZukunftCom\main\php\cfg\log\changes_norm;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_translation;
use Zukunft\ZukunftCom\main\php\cfg\user\user_db;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\group_fields;
use Zukunft\ZukunftCom\main\php\shared\const\groups;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\const\values;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\group_id_url;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\types\api_types;
use Zukunft\ZukunftCom\test\php\const\formula_names;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;
use Zukunft\ZukunftCom\test\php\create\test_formulas;
use Zukunft\ZukunftCom\test\php\create\test_groups;
use Zukunft\ZukunftCom\test\php\create\test_phrases;
use Zukunft\ZukunftCom\test\php\create\test_triples;
use Zukunft\ZukunftCom\test\php\create\test_values;
use Zukunft\ZukunftCom\test\php\create\test_words;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;

class group_tests
{
    function run(test_cleanup $t): void
    {
        global $mtr;

        // init
        $db_con = new sql_db();
        $sc = new sql_creator();
        $t_wrd = new test_words($t);
        $t_trp = new test_triples($t);
        $t_phr = new test_phrases($t);
        $t_grp = new test_groups($t);
        $t_frm = new test_formulas($t);
        $msg = new user_message();
        $t->name = 'group->';
        $t->resource_path = 'db/group/';

        // start the test section (ts)
        $ts = 'unit group ';
        $t->header($ts);

        $t->subheader($ts . 'id');
        $grp_id = new group_id();
        $t->assert('64 bit group_id short word list', $grp_id->get_id($t_wrd->word_list_short()->phrase_list()),
            1114113);
        $t->assert('phrase ids of 64 bit group_id short', $grp_id->get_array(1114113),
            $t_wrd->word_list_short()->phrase_list()->ids());
        // the four words 1, 2, 5 and 6 with the smallest positive id in the first slot
        $t->assert('64 bit group_id word list', $grp_id->get_id($t_wrd->word_list()->phrase_list()),
            281500746842114);
        $t->assert('phrase ids of 64 bit group_id', $grp_id->get_array(281500746842114),
            $t_wrd->word_list()->phrase_list()->ids());

        //$this->check_64_bit_key($t, [0,0,0,0], 0);
        $this->check_64_bit_key($t, [1], 1);
        $this->check_64_bit_key($t, [-1], 32769);
        $this->check_64_bit_key($t, [2], 2);
        $this->check_64_bit_key($t, [4], 4);
        $this->check_64_bit_key($t, [7], 7);
        $this->check_64_bit_key($t, [-2], 32770);
        $this->check_64_bit_key($t, [-3], 32771);
        $this->check_64_bit_key($t, [-51], 32819);
        $this->check_64_bit_key($t, [32767], 32767);
        $this->check_64_bit_key($t, [-32767], 65535);
        $this->check_64_bit_key($t, [1,32767], 2147418113);
        $this->check_64_bit_key($t, [2,32767], 2147418114);
        $this->check_64_bit_key($t, [-2,32767], 2147450882);
        $this->check_64_bit_key($t, [-32767,-1], 2147614719);
        $this->check_64_bit_key($t, [-32767,32767], 2147483647);
        $this->check_64_bit_key($t, [-32767,1,32767], 140733193519103);
        $this->check_64_bit_key($t, [-32767,-1,32767], 140735341002751);
        $this->check_64_bit_key($t, [-1,-32767,32767], 140735341002751);
        $this->check_64_bit_key($t, [32765,32766,32767], 140735340773373);
        // four phrases are prime only with a positive id of at most 31 in the first slot, so that javascript
        // reads the key exactly (group_id::JS_INT_MAX), and the order of the input does not change the key
        $this->check_64_bit_key($t, [1,32765,32766,32767], 422210317484029);
        $this->check_64_bit_key($t, [32767,32766,32765,1], 422210317484029);
        $this->check_64_bit_key($t, [31,32765,32766,32767], 8866459618803709);
        $this->check_64_bit_key($t, [3,-32767,-32766,-32765], 1125891316842495);
        $test_name = 'the prime key with the highest first slot is still read exactly by javascript';
        $t->assert_true($test_name, $grp_id->get_id_by_ids([31,32765,32766,32767]) <= group_id::JS_INT_MAX);
        // negatives: without a positive id of at most 31 four phrases get the text key
        $this->check_64_bit_key($t, [32,32765,32766,32767], $this->text_key($grp_id, [32,32765,32766,32767]));
        $this->check_64_bit_key($t, [1234,32765,32766,32767], $this->text_key($grp_id, [1234,32765,32766,32767]));
        $this->check_64_bit_key($t, [15678,32765,32766,32767], $this->text_key($grp_id, [15678,32765,32766,32767]));
        $this->check_64_bit_key($t, [-15677,32767,-15676,32766], $this->text_key($grp_id, [-15677,32767,-15676,32766]));
        $this->check_64_bit_key($t, [32767,32766,32765,32764], $this->text_key($grp_id, [32767,32766,32765,32764]));
        $this->check_64_bit_key($t, [-15678,32767,-32766,32766], $this->text_key($grp_id, [-15678,32767,-32766,32766]));
        $this->check_64_bit_key($t, [-32765,32767,-32766,32766], $this->text_key($grp_id, [-32765,32767,-32766,32766]));
        $this->check_64_bit_key($t, [-32767,-32766,-32765,32767], $this->text_key($grp_id, [-32767,-32766,-32765,32767]));
        // a small negative id is no first slot id, because its sign bit would be the sign of the 64-bit key
        $this->check_64_bit_key($t, [-5,40,41,42], $this->text_key($grp_id, [-5,40,41,42]));
        // the value of the calculator editor with word 289 and three triples, which javascript could not read as a number
        $this->check_64_bit_key($t, [289,-1997,-1999,-2034], $this->text_key($grp_id, [289,-1997,-1999,-2034]));
        $this->check_64_bit_key($t, [-1,-2,-3,-4], '2-1-0-/-');
        $this->check_64_bit_key($t, [-32767,-32766,-32765,-1], '5zz-5zy-5zx-/-');

        $this->check_int2alpha($t, 0, '.+');
        $this->check_int2alpha($t, 1, '/+');
        $this->check_int2alpha($t, 2, '0+');
        $this->check_int2alpha($t, 11, '9+');
        $this->check_int2alpha($t, 12, 'A+');
        $this->check_int2alpha($t, 37, 'Z+');
        $this->check_int2alpha($t, 38, 'a+');
        $this->check_int2alpha($t, 63, 'z+');
        $this->check_int2alpha($t, 64, '/.+');
        $this->check_int2alpha($t, -1, '/-');
        $this->check_int2alpha($t, -2, '0-');
        $this->check_int2alpha($t, -11, '9-');
        $this->check_int2alpha($t, -12, 'A-');
        $this->check_int2alpha($t, -37, 'Z-');
        $this->check_int2alpha($t, -38, 'a-');
        $this->check_int2alpha($t, -63, 'z-');
        $this->check_int2alpha($t, -64, '/.-');
        $this->check_int2alpha($t, 12, 'A<', true, );
        $this->check_int2alpha($t, 12, 'A>', false, true);
        $this->check_int2alpha($t, 12, 'A=', false, false, true);
        $this->check_int2alpha($t, -12, 'A(', true, );
        $this->check_int2alpha($t, -12, 'A)', false, true);

        $t->assert('group_id triple list', $grp_id->get_id($t_trp->triple_list_one()->phrase_list()),values::PI_ID);
        $t->assert('triple ids 64 bit group_id ', $grp_id->get_array(values::PI_SYMBOL_ID), [values::PI_SYMBOL_ID]);
        $phr_lst = new phrase_list($t->usr1);
        $phr_lst->merge($t_wrd->word_list()->phrase_list());
        $phr_lst->merge($t_trp->triple_list_short()->phrase_list());
        // the key is built from the pinned ids, so that a new seed triple that shifts the ids
        // does not break the test; the chars of one id are pinned by the int to alpha tests above
        $test_name = 'group_id combine phrase list';
        $ids = [
            -triple_names::GWP_ID,
            -triple_names::PI_SYMBOL_ID,
            -triple_names::MATH_CONST_ID,
            word_names::MATH_ID,
            word_names::CONST_ID,
            word_names::PI_SYMBOL_ID,
            word_names::E_SYMBOL_ID
        ];
        $target = implode('', array_map(fn(int $id) => $grp_id->int2alpha_num($id), $ids));
        $result = $grp_id->get_id($phr_lst);
        $t->assert($test_name, $result, $target);
        $t->assert('group_id phrase list', $grp_id->get_id($t_phr->phrase_list()),
            '3-/-/+0+F+');
        $t->assert('group_id phrase list 16', $grp_id->get_id($t_phr->phrase_list_16()),
            '1FajJ2-4LYK3-8jId-I1A-Yz-/.-Z-9-/+A+a+3s+1Ao+/vLC+//ZSB+ZSahL+');
        $t->assert('group_id phrase list 16', $grp_id->get_id($t_phr->phrase_list_17_plus()),
            '1FajJ2-4LYK3-8jId-I1A-Yz-/.-Z-9-/+A+a+3s+1Ao+/vLC+//ZSB+ZSahL+uraWl+');
        // a list load computes the id of each group from its plain phrase ids (sandbox_value_list::set_phrases),
        // which gives the same id as the phrase list for each kind of key
        $test_name = 'the group id by the phrase ids is the id of the phrase list';
        $t->assert($test_name, $grp_id->get_id_by_ids($t_phr->phrase_list()->ids()), $grp_id->get_id($t_phr->phrase_list()));
        $test_name = '... also with 16 phrases';
        $t->assert($test_name, $grp_id->get_id_by_ids($t_phr->phrase_list_16()->ids()), $grp_id->get_id($t_phr->phrase_list_16()));
        $test_name = '... and with more than 16 phrases';
        $t->assert($test_name, $grp_id->get_id_by_ids($t_phr->phrase_list_17_plus()->ids()),
            $grp_id->get_id($t_phr->phrase_list_17_plus()));
        $test_name = '... and in any order of the ids';
        $t->assert($test_name, $grp_id->get_id_by_ids(array_reverse($t_phr->phrase_list()->ids())), $grp_id->get_id($t_phr->phrase_list()));
        // a prime group stored with the text key in the standard table, e.g. because its source group does
        // not fit the prime table, gets its prime id again, so that it is the same group as on its own
        $test_name = 'a prime group stored with a text key gets the prime id';
        $prime_id = $grp_id->get_id($t_wrd->word_list()->phrase_list());
        $t->assert($test_name, $grp_id->get_id_by_ids($grp_id->get_array($grp_id->int2key($prime_id))), $prime_id);
        // negative: the text key of a group that is not prime stays the text key
        $test_name = '... but a group that is not prime keeps its text key';
        $txt_id = $grp_id->get_id($t_phr->phrase_list());
        $t->assert($test_name, $grp_id->get_id_by_ids($grp_id->get_array($txt_id)), $txt_id);
        // the key uses upper and lower case letters for different ids, so a phrase is searched within
        // a group id with a case-sensitive pattern (sql_par_type::LIKE_KEY); a case-insensitive match
        // would e.g. find the values of "position" (1122) when deleting the phrase 1148
        $test_name = 'the keys of two phrase ids can differ only in the case of a letter';
        $t->assert($test_name, strtolower($grp_id->int2alpha_num(1148)), strtolower($grp_id->int2alpha_num(1122)));
        $t->assert_true($test_name, $grp_id->int2alpha_num(1148) != $grp_id->int2alpha_num(1122));
        // the compact key has no fixed slots, so a phrase is found only at the start or after a sign char
        $test_name = 'a phrase is found within a group id after a sign char';
        $phr_pattern = '~' . group_id_url::phrase_pattern('0U+') . '~';
        $t->assert_true($test_name, preg_match($phr_pattern, '1-0U+') == 1);
        $test_name = '... but not as the end of a longer phrase id';
        $t->assert_false($test_name, preg_match($phr_pattern, '10U+') == 1);
        $t->assert('group_id revers phrase list 16',
            implode(',', $grp_id->get_array('/+9-A+Z-a+/.-3s+Yz-1Ao+I1A-/vLC+8jId-//ZSB+4LYK3-ZSahL+1FajJ2-')),
            '1,-11,12,-37,38,-64,376,-2367,13108,-82124,505294,-2815273,17192845,-106841477,628779863,-3516593476');
        $test_name = 'the "_" of a url is also read as the sign of a word';
        $t->assert($test_name, $grp_id->get_array('3-/-/_0_F_'), $grp_id->get_array('3-/-/+0+F+'));
        $grp_id = 0;

        $test_name = 'the pattern of another phrase is not found in the group id';
        $other_pattern = '~' . group_id_url::phrase_pattern('0V+') . '~';
        $match_cnt = preg_match($other_pattern, '1-0U+');
        $t->assert($test_name, $match_cnt, 0);
        // the values of any of several phrases are found by one pattern, which the database compiles once per read
        $test_name = 'one pattern of several phrases finds a group id with any of them';
        $any_pattern = '~' . group_id_url::phrase_pattern('0U+' . group_id_url::KEY_OR . '1A-') . '~';
        $t->assert_true($test_name, preg_match($any_pattern, '1-0U+') == 1);
        $t->assert_true($test_name, preg_match($any_pattern, '3+1A-') == 1);
        $test_name = '... but neither as the end of a longer phrase id';
        $t->assert_false($test_name, preg_match($any_pattern, '10U+') == 1);
        $t->assert_false($test_name, preg_match($any_pattern, '11A-') == 1);

        // each phrase id of a group id ends with its sign char
        $test_name = 'phrase_count of a group id with two phrases';
        $result = group_id_url::phrase_count('1-0U+');
        $t->assert_same($test_name, $result, 2);

        // negative: an empty group id has no phrase
        $test_name = 'phrase_count of an empty group id';
        $result = group_id_url::phrase_count('');
        $t->assert_same($test_name, $result, 0);

        // the prime and big check of a group follow the database id like the table selection, because the phrase
        // list of a loaded group can be incomplete, and only a group without an id is checked by its phrase list
        $test_name = 'a group with the text id of 16 phrases is not prime although its phrase list has one phrase';
        $grp = $t_grp->group();
        $grp->set_id($t_grp->group_16()->id());
        $t->assert_false($test_name, $grp->is_prime());
        $test_name = 'a group with the id of more than 16 phrases is big although its phrase list has one phrase';
        $grp->set_id($t_grp->group_17_plus()->id());
        $t->assert_true($test_name, $grp->is_big());
        $test_name = 'a group without an id is prime by its phrase list';
        $t->assert_true($test_name, $t_grp->group_incomplete()->is_prime());

        // the table name, its key fields and the matching change log table must be derived from the
        // same id, because a mix creates an sql statement for a table that does not exist, e.g. the
        // prime function name value_prime_p0_insert_log with the log table change_values_norm_prime
        $test_name = 'the table of a group with the text id of 16 phrases is the main table';
        $grp = $t_grp->group_16();
        $t->assert($test_name, $grp->table_type()->value, sql_type::MOST->value);
        $t->assert($test_name, $grp->table_extension(), '');
        $test_name = '... and the table of a group with a prime id is the prime table';
        $grp = $t_grp->group();
        $t->assert($test_name, $grp->table_type()->value, sql_type::PRIME->value);
        $t->assert($test_name, $grp->table_extension(), group_id::TBL_EXT_PHRASE_ID . '1');
        $test_name = '... and the id list of the key fields has the phrases of the id';
        $t->assert($test_name, $grp->id_lst(), $t_grp->group()->phrase_list()->ids());
        $test_name = 'the table of a group without an id follows its phrase list like is_prime';
        $grp = $t_grp->group_16();
        $grp->set_id('');
        $t->assert($test_name, $grp->table_type()->value, sql_type::MOST->value);
        $t->assert($test_name, $grp->table_extension(), '');
        $t->assert_false($test_name, $grp->is_prime());
        $test_name = 'a group without an id and without phrases has no phrase count for the table';
        $t->assert($test_name, $t_grp->group_without_key()->table_extension(),
            group_id::TBL_EXT_PHRASE_ID . '0');

        // a url uses the compact key, only the "+" of a word is a "_", which a url needs no "%2B" for
        $t->subheader($ts . 'url form');
        $test_name = 'the url form of a group id writes the "+" as "_"';
        $grp_id = new group_id();
        $key = $grp_id->get_id($t_phr->phrase_list());
        $url_id = group_id_url::to_url($key);
        $t->assert($test_name, $url_id, '3-/-/_0_F_');
        $test_name = '... and the database key is restored from the url form';
        $t->assert($test_name, group_id_url::from_url($url_id), $key);
        $test_name = 'a key of more than 16 phrases is restored';
        $key_big = $grp_id->get_id($t_phr->phrase_list_17_plus());
        $t->assert($test_name, group_id_url::from_url(group_id_url::to_url($key_big)), $key_big);
        $test_name = 'a result key keeps the sign chars of the formula and the source phrases';
        $res_key = 'A=A(A<A)A>A+';
        $t->assert($test_name, group_id_url::to_url($res_key), 'A=A(A<A)A>A_');
        $t->assert($test_name, group_id_url::from_url('A=A(A<A)A>A_'), $res_key);
        // negative: an integer id of a prime group, a database key and a name are left as they are
        $test_name = 'the integer id of a prime group is the same in the url';
        $t->assert($test_name, group_id_url::to_url(values::PI_ID), (string)values::PI_ID);
        $t->assert($test_name, group_id_url::from_url((string)values::PI_ID), (string)values::PI_ID);
        $test_name = 'a database key is accepted as a url id';
        $t->assert($test_name, group_id_url::from_url($key), $key);
        $test_name = 'a text that is no group key is not changed';
        $t->assert($test_name, group_id_url::to_url(groups::TN_READ), groups::TN_READ);
        $t->assert($test_name, group_id_url::from_url(groups::TN_READ), groups::TN_READ);

        $t->subheader($ts . 'given name');
        $test_name = 'a group named by a user reports the given name';
        $grp = $t_grp->group();
        $t->assert($test_name, $grp->name_given(), groups::TN_READ);
        $test_name = 'a group named only by its phrases reports no given name, but still a name';
        $grp = $t_phr->phrase_list_pi()->get_grp_id($msg, false);
        $t->assert($test_name, $grp->name_given(), '');
        $t->assert_true($test_name, $grp->name() != '');
        // the given name is unique, so the e group must not repeat the name of the pi group
        $test_name = 'the group of e has no given name and is named by its phrase';
        $grp = $t_grp->group_e();
        $t->assert($test_name, $grp->name_given(), '');
        $t->assert($test_name, $grp->name(), triple_names::E);
        // name_field is the overwrite of the dummy function of sandbox_multi
        global $sys;
        $log_keep = $sys->log_msg_lst;
        $sys->log_msg_lst = [];
        $name_fld = $grp->name_field();
        $logged = $sys->log_msg_lst;
        $sys->log_msg_lst = $log_keep;
        $test_name = 'the name of a group is saved in the group name field';
        $t->assert($test_name, $name_fld, group_fields::FLD_NAME);
        $test_name = '... without a warning of a missing overwrite';
        $t->assert($test_name, $logged, []);

        $t->subheader($ts . 'description');
        $test_name = 'a group with a description has a description';
        $grp = $t_grp->group_filled();
        $t->assert_true($test_name, $grp->has_description());
        // negative: a group without a description has none
        $test_name = '... but a group without a description has none';
        $grp = $t_grp->group();
        $t->assert_false($test_name, $grp->has_description());
        // else the save of a value with a description finds a change against the standard row that it cannot write
        $test_name = 'the standard row of a group is loaded with its description';
        $db_row = [
            group_fields::FLD_ID => $t_grp->group_filled()->id(),
            fields::FLD_DESCRIPTION => groups::TN_READ_COM,
            user_db::FLD_ID => users::SYSTEM_ID
        ];
        $grp = new group($t->usr1);
        $grp->row_mapper_sandbox_multi($db_row, $msg, '', true, false);
        $t->assert($test_name, $grp->get_description(), groups::TN_READ_COM);
        $test_name = '... but a standard row without description loads none';
        $db_row[fields::FLD_DESCRIPTION] = null;
        $grp = new group($t->usr1);
        $grp->row_mapper_sandbox_multi($db_row, $msg, '', true, false);
        $t->assert_null($test_name, $grp->get_description());
        // else the own name of a user is never removed, because it differs from a standard row without a name
        $test_name = 'the standard row of a group is loaded with its name';
        $db_row[group_fields::FLD_NAME] = groups::TN_READ;
        $grp = new group($t->usr1);
        $grp->row_mapper_sandbox_multi($db_row, $msg, '', true, false);
        $t->assert($test_name, $grp->name_given(), groups::TN_READ);

        $t->subheader($ts . 'debug id');

        // the debug id shows the name of the group
        $test_name = 'the debug id shows the name';
        $grp = $t_grp->group();
        $dsp = $grp->dsp_id();
        $t->assert_text_contains($test_name, $dsp, groups::TN_READ);

        // negative: a group without name and phrases shows only the id
        $test_name = 'the debug id of a group without name';
        $grp = $t_grp->group_without_key();
        $dsp = $grp->dsp_id();
        $t->assert_text_not_contains($test_name, $dsp, groups::TN_READ);

        $t->subheader($ts . 'api mapper');

        // the name of the api json is the name given by the user
        $test_name = 'the api mapper sets the given name of the group';
        $grp_map = new group($t->usr1);
        $grp_map->api_mapper($t_grp->group()->api_json_array([], $msg), $msg);
        $t->assert($test_name, $grp_map->name_given(), groups::TN_READ);
        $msg->reset();

        // a group of the api json without a name is named only by its phrases
        $test_name = 'the api mapper leaves the given name empty without a name in the api json';
        $grp_map = new group($t->usr1);
        $grp_map->api_mapper([json_fields::ID => $t_grp->group()->id()], $msg);
        $t->assert($test_name, $grp_map->name_given(), '');
        $msg->reset();

        $t->subheader($ts . 'api json array');

        // an excluded group sends only the id and the excluded flag
        $test_name = 'an excluded group sends only the id and the flag';
        $grp = $t_grp->group();
        $grp->exclude();
        $vars = $grp->api_json_array([], $msg);
        $t->assert($test_name, array_keys($vars), [json_fields::ID, json_fields::EXCLUDED]);
        $msg->reset();

        // negative: in the test mode an excluded group sends all fields
        $test_name = 'an excluded group sends the name in the test mode';
        $grp = $t_grp->group();
        $grp->exclude();
        $vars = $grp->api_json_array([api_types::TEST_MODE], $msg);
        $t->assert($test_name, $vars[json_fields::NAME], groups::TN_READ);
        $msg->reset();

        // with the phrases the group sends its phrases
        $test_name = 'the phrases are sent with the phrases';
        $grp = $t_grp->group();
        $vars = $grp->api_json_array([api_types::INCL_PHRASES], $msg);
        $t->assert($test_name, $vars[json_fields::PHRASES][0][json_fields::NAME], word_names::PI_SYMBOL);
        $msg->reset();

        // negative: without the phrases the group sends no phrases
        $test_name = 'no phrases are sent without the phrases';
        $grp = $t_grp->group();
        $vars = $grp->api_json_array([], $msg);
        $t->assert_key_not_exists($test_name, json_fields::PHRASES, $vars);
        $msg->reset();

        // with the phrases a group without a given name is named by its phrases only
        $test_name = 'no name is sent for an unnamed group with the phrases';
        $grp = $t_grp->group_e();
        $vars = $grp->api_json_array([api_types::INCL_PHRASES, api_types::TEST_MODE], $msg);
        $t->assert_key_not_exists($test_name, json_fields::NAME, $vars);
        $msg->reset();

        // negative: without the phrases the name of an unnamed group is sent
        $test_name = 'the name is sent for an unnamed group without the phrases';
        $grp = $t_grp->group_e();
        $vars = $grp->api_json_array([], $msg);
        $t->assert($test_name, $vars[json_fields::NAME], triple_names::E);
        $msg->reset();

        $t->subheader($ts . 'export');

        // the words of the group are exported by their names
        $test_name = 'export includes the words';
        $grp = $t_grp->group();
        $exp = $grp->export_json($msg, [], false);
        $words = $exp[json_fields::WORDS];
        $t->assert($test_name, $words[0], word_names::PI_SYMBOL);
        $msg->reset();

        // negative: a group of only a triple exports no words
        $test_name = 'export without words';
        $grp = $t_grp->group_pi_math();
        $exp = $grp->export_json($msg, [], false);
        $t->assert_key_not_exists($test_name, json_fields::WORDS, $exp);
        $msg->reset();

        // the triples of the group are exported by their names
        $test_name = 'export includes the triples';
        $grp = $t_grp->group_pi_math();
        $exp = $grp->export_json($msg, [], false);
        $triples = $exp[json_fields::TRIPLES];
        $t->assert($test_name, $triples[0], triple_names::PI_NAME);
        $msg->reset();

        // negative: a group of only a word exports no triples
        $test_name = 'export without triples';
        $grp = $t_grp->group();
        $exp = $grp->export_json($msg, [], false);
        $t->assert_key_not_exists($test_name, json_fields::TRIPLES, $exp);
        $msg->reset();

        // a list e.g. of an import holds a group by its name, because the id needs the ids of the phrases
        $t->subheader($ts . 'list ready');
        $test_name = 'a group without an id can be held in a list by its name';
        $t->assert_true($test_name, $t_grp->group_incomplete()->can_be_ready($msg));
        $msg->reset();
        $test_name = 'a group without a given name and without phrases cannot be held in a list';
        $t->assert_false($test_name, $t_grp->group_without_key()->can_be_ready($msg));
        $test_name = '... which is reported';
        $t->assert($test_name, $msg->text(), $mtr->txt(msg_id::ID_AND_NAME_MISSING));
        $msg->reset();
        $test_name = 'a group list holds a group without an id by its name';
        $grp_lst = new group_list($t->usr1);
        $t->assert_true($test_name, $grp_lst->add_by_key($t_grp->group_incomplete(), false, $msg));
        $msg->reset();
        $test_name = 'a group list refuses a phrase';
        $grp_lst = new group_list($t->usr1);
        $t->assert_false($test_name, $grp_lst->add($t_phr->phrase(), false, $msg));
        $test_name = '... which is reported';
        $t->assert_false($test_name, $msg->is_ok());
        $msg->reset();
        $test_name = 'a group list refuses the same group twice';
        $grp_lst = new group_list($t->usr1);
        $grp_lst->add($t_grp->group(), false, $msg);
        $t->assert_false($test_name, $grp_lst->add($t_grp->group(), false, $msg));
        $msg->reset();
        $test_name = '... unless the caller allows duplicates';
        $t->assert_true($test_name, $grp_lst->add($t_grp->group(), true, $msg));
        $msg->reset();

        $t->subheader($ts . 'result id');
        // TODO Prio 2 assign the formula "increase" to the word inhabitants
        // TODO Prio 2 based on the formula the name of the formula and the phrases on the left side
        //      are always added to the result, so they do not need to be included in the phrase lists
        // TODO Prio 2 add test to show that the result is always based on a concrete value
        //      and not on the value selection phrase list for the formula
        // the expected keys are built from the pinned ids, so that a new seed triple that shifts the ids
        // does not break the test; a triple is a negative id, which sets the highest bit of its 16 bits
        $res_id = new result_id();
        $test_name = '64 bit result_id for the formula increase, '
            . 'the phrases Zurich (city) and inhabitants and the result only phrase 2023 (year)';
        $target = $this->int_key([
            formula_names::INCREASE_ID,
            -triple_names::CITY_ZH_ID,
            word_names::YEAR_2020_ID,
            word_names::INHABITANT_ID
        ]);
        $result = $res_id->get_id($t_phr->zh_inhabitants_2020(), $t_phr->zh_inhabitants_2020(), $t_frm->formula_increase(), $msg);
        $t->assert($test_name, $result, $target);
        // TODO Prio 2 include the year once the 128 bit key keeps all phrases
        //      (see docs/llm/pending_prio_2.md, "result id", two_int_group_id)
        $test_name = '128 bit result_id for the formula increase, '
            . 'the phrases Zurich (city), Geneva (city) and inhabitants and the result only phrase 2023 (year)';
        $target = $this->int_key([formula_names::INCREASE_ID, -triple_names::CITY_GE_ID, -triple_names::CITY_ZH_ID])
            . $this->int_key([word_names::INHABITANT_ID, 0]);
        $result = $res_id->get_id($t_phr->zh_ge_inhabitants_2020(), $t_phr->zh_ge_inhabitants_2020(), $t_frm->formula_increase(), $msg);
        $t->assert($test_name, $result, $target);
        // building the 512 bit result id from long phrase lists takes longer than a normal unit function
        // the key starts with the pinned formula id like the int keys above, so that a new seed formula
        // does not break the test; the phrases of the lists have fixed test ids
        $t->assert('text key result_id ',
            $res_id->get_id($t_phr->phrase_list_14(), $t_phr->phrase_list_14b(), $t_frm->formula_increase(), $msg),
            $res_id->int2alpha_num(formula_names::INCREASE_ID, false, false, true)
            . '8jId-I1A-Yz-/.-Z-9-/+A+a+3s+1Ao+/vLC+//ZSB+1FajJ2(4LYK3)1FajJ2)',
            $t::TIMEOUT_LIMIT_PAGE);
        $t->assert('text key result_id ',
            $res_id->get_id($t_phr->phrase_list_17_plus(), $t_phr->phrase_list_17_plus(), $t_frm->formula_increase(), $msg),
            '/+9-A+Z-a+/.-3s+Yz-1Ao+I1A-/vLC+8jId-//ZSB+4LYK3-ZSahL+1FajJ2-uraWl+',
            $t::TIMEOUT_LIMIT_PAGE);

        $t->subheader($ts . 'similar');
        $test_name = 'a group with the same phrase list is the same group';
        $grp = $t_grp->group();
        $grp_zh = $t_grp->group_zh();
        $t->assert_true($test_name, $grp->is_same_std($grp->renamed(groups::TN_RENAMED)));
        $test_name = 'a group with another phrase list is not the same group';
        $t->assert_false($test_name, $grp->is_same_std($grp_zh));
        $test_name = 'a group with the same phrase list but another name is similar';
        $t->assert_true($test_name, $grp->is_similar($grp->renamed(groups::TN_RENAMED)));
        $test_name = 'a group with the same name for another phrase list is similar';
        $t->assert_true($test_name, $grp->is_similar($grp_zh->renamed($grp->name())));
        $test_name = 'a group with another phrase list and name is not similar';
        $t->assert_false($test_name, $grp->is_similar($grp_zh));
        $test_name = 'a missing group is not similar';
        $t->assert_false($test_name, $grp->is_similar(null));
        $test_name = 'a new group needs the check for a similar group';
        $t->assert_true($test_name, $grp->needs_similar_check());
        $test_name = 'a group matching the database row does not need the check for a similar group';
        $grp->set_saved();
        $t->assert_false($test_name, $grp->needs_similar_check());

        $t->subheader($ts . 'without time');
        $test_name = 'a group without time phrase keeps its phrases';
        $grp_pi = $t_grp->group_add($t_wrd->word_pi()->phrase());
        $grp_ex_time = $grp_pi->get_ex_time($msg);
        $result = $grp_ex_time?->id();
        $t->assert($test_name, $result, word_names::PI_ID);
        // negative: a group of only a time phrase has no group without time, which is no error of the caller
        $test_name = '... but a group of only the year has none';
        $grp_year = $t_grp->group_add($t_wrd->word_2020()->phrase());
        $grp_ex_time = $grp_year->get_ex_time($msg);
        $result = $grp_ex_time?->id();
        $t->assert_null($test_name, $result);
        $msg->reset();

        $t->subheader($ts . 'sql statements - setup');
        $grp = new group($t->usr1);
        $t->assert_sql_table_create($grp);
        $t->assert_sql_index_create($grp);
        $t->assert_sql_foreign_key_create($grp);
        $t->assert_sql_truncate($sc, $grp);

        $t->subheader($ts . 'sql statements - read');
        $grp = $t_grp->group();
        $t->assert_sql_by_name($sc, $grp); // by name is always for all tables: prime, most and big
        $t->assert_sql_standard($sc, $grp);
        $t->assert_sql_standard_by_name($sc, $grp);
        $t->assert_sql_user_changes($sc, $grp);
        $t->assert_sql_user_changes($sc, $t_grp->group_16());
        $t->assert_sql_user_changes($sc, $t_grp->group_17_plus());
        $this->assert_sql_by_phrase_list($t, $db_con);

        $t->subheader($ts . 'sql statements - write');
        $grp = new group($t->usr1);
        $grp->set_phrase_list($t_phr->phrase_list_prime());
        $t->assert_sql_insert($sc, $grp);
        $t->assert_sql_insert($sc, $grp, [sql_type::USER]);
        $db_grp = $t_grp->group();
        $grp = $grp->renamed(groups::TN_RENAMED);
        $t->assert_sql_update($sc, $grp, $db_grp);
        $t->assert_sql_update($sc, $grp, $db_grp, [sql_type::USER]);
        foreach ([$t_grp->group(), $t_grp->group_16(), $t_grp->group_17_plus()] as $grp_own) {
            $t->assert_sql_update_owner($sc, $t->usr2, $grp_own);
            // negative: no statement if the owner stays the same
            $test_name = 'no statement for the same owner of ' . $grp_own->dsp_id();
            $msg_adm = new user_message($t->usr_admin);
            $qp_name = $grp_own->clone_all()->sql_update_owner($sc, $grp_own, $msg_adm)?->name;
            $t->assert_null($test_name, $qp_name);
            // negative: the save of another user never changes the owner
            $test_name = '... and the update of another user does not write the owner';
            $grp_usr2 = $grp_own->clone_all();
            $grp_usr2->set_user($t->usr2);
            $fld_lst = $grp_usr2->db_fields_changed($grp_own, $msg_adm, new sql_type_list([sql_type::UPDATE]));
            $t->assert_false($test_name, $fld_lst->has_name(user_db::FLD_ID));
            // negative: no right, so the owner is not changed without any read or write
            $test_name = '... and a user who is no admin cannot take it over';
            $t->assert_false($test_name, $grp_own->take_ownership(new user_message($t->usr1)));
        }
        $grp->set_phrase_list($t_phr->phrase_list_16());
        $t->assert_sql_insert($sc, $grp);
        $t->assert_sql_insert($sc, $grp, [sql_type::LOG]);
        $grp->set_phrase_list($t_phr->phrase_list_17_plus());
        $grp->description = groups::TN_READ_COM;
        $t->assert_sql_insert($sc, $grp, [sql_type::USER]);
        // test already done by the horizontal tests
        //$grp->set_phrase_list($t_phr->phrase_list_prime());
        //$t->assert_sql_delete($sc, $grp, [sql_type::LOG]);
        $grp->set_phrase_list($t_phr->phrase_list_16());
        // the logged delete of a main group is used by the test cleanup to remove a group that a
        // test has named (see test_base::write_group_cleanup), so it needs its own expected sql
        $t->assert_sql_delete($sc, $grp, [sql_type::LOG]);
        $t->assert_sql_delete($sc, $grp, [sql_type::LOG, sql_type::USER]);
        $grp->set_phrase_list($t_phr->phrase_list_17_plus());
        $t->assert_sql_delete($sc, $grp);
        $t->assert_sql_delete($sc, $grp, [sql_type::USER]);
        $t->assert_sql_delete($sc, $grp, [sql_type::LOG]);
        $t->assert_sql_delete($sc, $grp, [sql_type::LOG, sql_type::USER]);

        // the user tables of a group can hold one row per language, so the user row check and the write
        // of a user row use only the row of the default language (pending.md "language 1" and "language 7")
        $t->subheader($ts . 'sql statements - default language');
        $sc->reset(sql_db::POSTGRES);
        $grp = $t_grp->group();
        $lan_cond = language::FLD_ID . ' = ' . languages::DEFAULT_ID;
        $test_name = 'the user tables of a group have the language in their key';
        $t->assert_true($test_name, $sc->has_language_key(group::class));
        $test_name = 'the user row check of a group reads the default language';
        $qp = $grp->load_sql_user_changes($sc);
        $t->assert_text_contains($test_name, $qp->sql, $lan_cond);
        $test_name = '... also the one of a group with more than 16 phrases';
        $qp = $t_grp->group_17_plus()->load_sql_user_changes($sc);
        $t->assert_text_contains($test_name, $qp->sql, $lan_cond);
        $test_name = 'the delete of the user row of a group deletes the default language';
        $qp = $grp->sql_delete($sc, $msg, new sql_type_list([sql_type::USER]));
        $t->assert_text_contains($test_name, $qp->sql, $lan_cond);
        // needs the language in sql_creator::create_sql_update_fvt (docs/llm/dev-log/2026-12-08_language_L3c.md)
        $test_name = 'the update of the user row of a group changes the default language';
        $grp_renamed = $grp->renamed(groups::TN_RENAMED);
        $qp = $grp_renamed->sql_update($sc, $grp, $msg, new sql_type_list([sql_type::USER]));
        $t->assert_text_contains($test_name, $qp?->sql ?? '', $lan_cond);
        // the own name is compared with the group as the same user sees it, so the user is no changed field
        foreach ([$t_grp->group(), $t_grp->group_16(), $t_grp->group_17_plus()] as $grp_std) {
            $test_name = 'the own name of ' . $grp_std->dsp_id() . ' is added with the user';
            $grp_own = $grp_std->renamed(groups::TN_RENAMED);
            $qp = $grp_own->sql_insert_user($sc, $grp_std, $msg);
            $key_sql = '(' . group_fields::FLD_ID . ',' . user_db::FLD_ID . ',' . group_fields::FLD_NAME . ')';
            $t->assert_text_contains($test_name, $qp?->sql ?? '', $key_sql);
            // negative: the same name adds no row
            $test_name = '... but the standard name adds no row';
            $t->assert_null($test_name, $grp_std->clone_all()->sql_insert_user($sc, $grp_std, $msg)?->name);
        }
        $msg->reset();
        // negative: the standard row of a group is the same for all languages
        $test_name = '... but the standard row of a group has no language';
        $qp = $grp->load_sql_standard($grp->id(), $sc);
        $t->assert_text_not_contains($test_name, $qp->sql, language::FLD_ID);
        // a translation of the group name by another user is no change of the group
        $test_name = 'the user who has changed a group is read from the default language';
        $qp = $grp->load_sql_changer($sc);
        $t->assert_text_contains($test_name, $qp->sql, $lan_cond);
        // negative: the user tables of a group have no excluded field
        $test_name = '... and without the excluded field, which the user tables of a group do not have';
        $t->assert_text_not_contains($test_name, $qp->sql, fields::FLD_EXCLUDED);
        $test_name = '... also not to read all users that have changed a group';
        $qp = $grp->load_sql_of_users_that_changed($sc);
        $t->assert_text_not_contains($test_name, $qp->sql, fields::FLD_EXCLUDED);
        $test_name = '... or the users that have changed many groups';
        $qp = $grp->load_sql_of_users_that_changed_by_ids($sc, [1, 2]);
        $t->assert_text_not_contains($test_name, $qp->sql, fields::FLD_EXCLUDED);
        $test_name = '... which are selected by the group id';
        $t->assert_text_contains($test_name, $qp->sql, group_fields::FLD_ID . ' = ANY');
        $test_name = '... and not by the phrase ids, which only the prime values have as key';
        $t->assert_text_not_contains($test_name, $qp->sql, phrase::FLD_ID . sql::NAME_SEP);
        $test_name = '... but the excluded values are still known';
        $qp = new test_values($t)->value_pi()->load_sql_of_users_that_changed($sc);
        $t->assert_text_contains($test_name, $qp->sql, fields::FLD_EXCLUDED);
        // negative: the users that changed a value are read as before, because a value has no row per language
        $test_name = 'the users that have changed a value read every row, because a value has no language';
        $val = new test_values($t)->value_pi();
        $qp = $val->load_sql_of_users_that_changed($sc);
        $t->assert_text_not_contains($test_name, $qp->sql, $lan_cond);
        $test_name = '... also for many values at once';
        $qp = $val->load_sql_of_users_that_changed_by_ids($sc, [1, 2]);
        $t->assert_text_not_contains($test_name, $qp->sql, $lan_cond);

        // the name and the description of a group in the language of the request like the texts of a word
        // (docs/llm/dev-log/2026-12-14_group_translation.md)
        $t->subheader($ts . 'sql statements - read in a language');
        $sc_lan = new sql_creator();
        $sc_lan->set_language(languages::TRANSLATE_ID);
        $t->assert_sql_by_id($sc_lan, $t_grp->group());
        // negative: in the default language a group is read from its standard row as before
        $test_name = 'a group in the default language is read without the rows of a language';
        $sc->reset(sql_db::POSTGRES);
        $grp = $t_grp->group();
        $qp = $grp->load_sql_by_id($sc, $grp->id());
        $t->assert_text_not_contains($test_name, $qp->sql, sql_creator::LAN_USR_TBL . '.');
        // a user who has given the group an own name sees it also in the default language
        $test_name = '... but with the own name of the user';
        $t->assert_text_contains($test_name, $qp->sql, 'CASE WHEN (u.' . group_fields::FLD_NAME);
        // negative: the row is the one of the requesting user, so another user still sees the standard name
        $test_name = '... which no other user sees';
        $t->assert($test_name, array_values($qp->par), [$t->usr1->id(), $grp->id()]);
        $test_name = 'a group that the user has named is loaded with the user row';
        $grp_usr = $t_grp->group();
        $db_row = [
            group_fields::FLD_ID => $grp_usr->id(),
            sql_db::USER_PREFIX . group_fields::FLD_ID => $grp_usr->id(),
            user_db::FLD_ID => users::SYSTEM_ID,
            group_fields::FLD_NAME => groups::TN_RENAMED,
            fields::FLD_DESCRIPTION => null
        ];
        $grp_usr->row_mapper($db_row, $msg);
        $t->assert_true($test_name, $grp_usr->has_usr_cfg());
        $test_name = '... and with the owner of the standard row';
        $t->assert($test_name, $grp_usr->owner_id(), users::SYSTEM_ID);
        // negative: without an own row the user has only the standard name
        $test_name = '... but a group without an own name is loaded without a user row';
        $db_row[sql_db::USER_PREFIX . group_fields::FLD_ID] = null;
        $grp_usr->row_mapper($db_row, $msg);
        $t->assert_false($test_name, $grp_usr->has_usr_cfg());
        $msg->reset();

        // the translation of a group is the user row of its language with the language in the change log
        $t->subheader($ts . 'sql statements - translation');
        $sc_trl = new sql_creator();
        $grp = $t_grp->group();
        $trl = new translation(languages::TRANSLATE_ID);
        $trl->name = groups::TN_READ . ' ' . languages::TRANSLATE;
        $grp_de = $grp->translation_object($trl);
        $test_name = 'a group in another language is a translation';
        $t->assert_true($test_name, $grp_de->is_translation());
        // negative: the group itself is the row of the default language
        $test_name = '... but the group itself is not';
        $t->assert_false($test_name, $grp->is_translation());
        // the insert writes the user and the language of the row, because the user of the group is the same
        $grp_empty = $grp->translation_object(new translation(languages::TRANSLATE_ID));
        $this->assert_sql_insert_user($t, $sc_trl, $grp_de, $grp_empty);
        $grp_de_chg = $grp->translation_object($trl);
        $grp_de_chg->description = groups::TN_READ_COM . ' ' . languages::TRANSLATE;
        $t->assert_sql_update_user($sc_trl, $grp_de_chg, $grp_de);
        // the delete of a group with up to 16 phrases writes the language to changes_norm
        $grp_16_de = $t_grp->group_16()->translation_object($trl);
        $t->assert_sql_delete($sc_trl, $grp_16_de, [sql_type::LOG, sql_type::USER]);
        $t->assert_sql_translation_moved($t_grp->group_16(), $trl);
        // the change log entry of a removed translation names its description if it has no name
        $test_name = 'the removal of a translation without name is logged with its description';
        $trl_desc = new translation(languages::TRANSLATE_ID);
        $trl_desc->description = groups::TN_READ_COM . ' ' . languages::TRANSLATE;
        $grp_desc_de = $t_grp->group_16()->translation_object($trl_desc);
        $log_fld = $grp_desc_de->translation_log_field();
        $t->assert($test_name, $log_fld, fields::FLD_DESCRIPTION);
        $test_name = '... whose log entry shows the description';
        $log_txt = $grp_desc_de->translation_log_text();
        $t->assert($test_name, $log_txt, $trl_desc->description);
        // negative: a translation with a name is logged with its name
        $test_name = 'the removal of a translation with a name is logged with its name';
        $log_fld = $grp_16_de->translation_log_field();
        $t->assert($test_name, $log_fld, group_fields::FLD_NAME);
        $test_name = '... whose log entry shows the translated name';
        $log_txt = $grp_16_de->translation_log_text();
        $t->assert($test_name, $log_txt, $trl->name);
        // the log of the description is another sql function than the one of the name
        $t->assert_sql_delete($sc_trl, $grp_desc_de, [sql_type::LOG, sql_type::USER]);
        // the translation of a group with more than 16 phrases writes the language to changes_big
        $grp_big = $t_grp->group_17_plus();
        $grp_big_de = $grp_big->translation_object($trl);
        $grp_big_empty = $grp_big->translation_object(new translation(languages::TRANSLATE_ID));
        $this->assert_sql_insert_user($t, $sc_trl, $grp_big_de, $grp_big_empty);
        $grp_big_de_chg = $grp_big->translation_object($trl);
        $grp_big_de_chg->description = groups::TN_READ_COM . ' ' . languages::TRANSLATE;
        $t->assert_sql_update_user($sc_trl, $grp_big_de_chg, $grp_big_de);
        $t->assert_sql_delete($sc_trl, $grp_big_de, [sql_type::LOG, sql_type::USER]);
        $test_name = 'the translations of a group are the rows of the other languages of its user table';
        $sc_trl->reset(sql_db::POSTGRES);
        $t->assert_qp($grp->load_sql_translations($sc_trl), $sc_trl->db_type, $test_name);
        $sc_trl->reset(sql_db::MYSQL);
        $t->assert_qp($grp->load_sql_translations($sc_trl), $sc_trl->db_type, $test_name);
        $test_name = 'the translations of many groups of one table are read with one query before a list is saved';
        $grp_16 = $t_grp->group_16();
        foreach ([$grp, $grp_16, $grp_big] as $grp_tbl) {
            $sc_trl->reset(sql_db::POSTGRES);
            $t->assert_qp($grp_tbl->load_sql_translations($sc_trl, [$grp_tbl->id()]), $sc_trl->db_type, $test_name);
            $sc_trl->reset(sql_db::MYSQL);
            $t->assert_qp($grp_tbl->load_sql_translations($sc_trl, [$grp_tbl->id()]), $sc_trl->db_type, $test_name);
        }
        $test_name = 'the read for the save of a list takes a group with translations only once';
        $grp_trl = $t_grp->group();
        $grp_trl->trl_lst = new translation_list();
        $grp_trl->trl_lst->add($trl);
        $grp_rep = clone $grp_trl;
        $sbx_trl = new sandbox_translation();
        $tbl_lst = $sbx_trl->by_table([$grp_trl, $grp_rep, $grp_16]);
        $tbl_ids = array_map('array_keys', $tbl_lst);
        $t->assert($test_name, $tbl_ids, [$grp_trl->table_type()->value => [$grp_trl->id()]]);
        // negative: e.g. an import without translations does not read the database
        $test_name = '... and groups without translations cause no query';
        $t->assert($test_name, $sbx_trl->by_table([$grp_16, $grp_big]), []);
        $test_name = 'the rows of the read are given to the group by the user and the language';
        $db_row = [
            group_fields::FLD_ID => $grp_trl->id(),
            user_db::FLD_ID => $t->usr1->id(),
            language::FLD_ID => languages::TRANSLATE_ID,
            group_fields::FLD_NAME => $trl->name,
            fields::FLD_DESCRIPTION => null
        ];
        $sbx_trl->set_db_rows([$grp_trl->id() => $grp_trl], [$db_row], $msg);
        $trl_db = $grp_trl->db_trl_lst[$t->usr1->id()][languages::TRANSLATE_ID] ?? null;
        $t->assert($test_name, $trl_db?->name, $trl->name);
        $test_name = '... and a group without row does not need to read it again';
        $sbx_trl->set_db_rows([$grp_rep->id() => $grp_rep], [], $msg);
        $t->assert($test_name, $grp_rep->db_trl_lst, []);
        // a translated name is unique within its language like the one of a word
        $test_name = 'the groups that have a translated name in any language are read with one query for all names';
        foreach ([sql_db::POSTGRES, sql_db::MYSQL] as $db_type) {
            $sc_trl->reset($db_type);
            $qp = $sbx_trl->load_sql_by_names($grp, $sc_trl, [$trl->name, groups::TN_READ]);
            $t->assert_qp($qp, $sc_trl->db_type, $test_name);
        }
        $test_name = 'a translated name that another group has is checked';
        $name_rows = [[group_fields::FLD_ID => (string)$grp_16->id(), group_fields::FLD_NAME => $trl->name]];
        $sbx_trl->set_name_rows($grp, $name_rows);
        $t->assert($test_name, $sbx_trl->others_with_name($grp, $trl->name), [(string)$grp_16->id()]);
        // negative: e.g. the own name in another language or the second import of the same file
        $test_name = '... but not if only the group itself has it';
        $t->assert($test_name, $sbx_trl->others_with_name($grp_16, $trl->name), []);
        $test_name = '... and not a name that no group has';
        $t->assert($test_name, $sbx_trl->others_with_name($grp, groups::TN_RENAMED), []);
        $test_name = 'the update of a translation of a group changes only the row of its language';
        $sc_trl->reset(sql_db::POSTGRES);
        $qp = $grp_de_chg->sql_update_user($sc_trl, $grp_de, $msg);
        $t->assert_text_contains($test_name, $qp?->sql ?? '', language::FLD_ID . ' = ' . sql::PAR_PREFIX . language::FLD_ID);
        // negative: the row of the default language is not changed by a translation
        $test_name = '... and not the row of the default language';
        $t->assert_text_not_contains($test_name, $qp?->sql ?? '', $lan_cond);
        $msg->reset();

        $t->subheader($ts . 'change log in a language');
        $sc_log = new sql_creator(sql_db::POSTGRES);
        $test_name = 'the change log of a group with up to 16 phrases has the language of a changed translation';
        $t->assert_text_contains($test_name, new changes_norm($t->usr1)->sql_table($sc_log), language::FLD_ID);
        $test_name = '... and the one of a group with more than 16 phrases';
        $t->assert_text_contains($test_name, new changes_big($t->usr1)->sql_table($sc_log), language::FLD_ID);
        // negative: a value has no texts to translate, so its change log has no language
        $test_name = '... but not the change log of a value';
        $sql_val_log = new change_values_norm($t->usr1)->sql_table($sc_log);
        $t->assert_text_not_contains($test_name, $sql_val_log, language::FLD_ID);

        $t->subheader($ts . 'import and export of the translations');
        $test_name = 'the import reads the translation of a group';
        $imp_msg = new user_message($t->usr1);
        $trl_json = [languages::TRANSLATE => [
            json_fields::NAME => groups::TN_READ . ' ' . languages::TRANSLATE,
            json_fields::DESCRIPTION => groups::TN_READ_COM . ' ' . languages::TRANSLATE
        ]];
        // the word of the group is known, so that the import creates the group id from it
        $dto = new data_object($t->usr1);
        $dto->add_word($t_wrd->word_pi_symbol(), $imp_msg);
        $grp_json = [
            json_fields::WORDS => [word_names::PI_SYMBOL],
            json_fields::NAME => groups::TN_READ,
            json_fields::TRANSLATIONS => $trl_json
        ];
        $grp_in = new group($t->usr1);
        $grp_in->import_mapper($grp_json, $imp_msg, $dto);
        $trl_in = $grp_in->trl_lst?->get(languages::TRANSLATE_ID);
        $t->assert($test_name, $trl_in?->description, groups::TN_READ_COM . ' ' . languages::TRANSLATE);
        $test_name = '... which the export writes';
        $exp = $grp_in->export_json($imp_msg, [], false);
        $t->assert($test_name, $exp[json_fields::TRANSLATIONS] ?? [], $trl_json);
        // negative: a group has no plural, so a translated plural is reported with the name of the field
        $test_name = 'a translated plural of a group is reported';
        $imp_msg->reset();
        $grp_json[json_fields::TRANSLATIONS] = [languages::TRANSLATE => [json_fields::PLURAL => groups::TN_READ]];
        $grp_in = new group($t->usr1);
        $grp_in->import_mapper($grp_json, $imp_msg, $dto);
        $t->assert_msg_false($test_name, $imp_msg, json_fields::PLURAL);
        // negative: a group imported without translations keeps the ones of the database
        $test_name = 'a group imported without translations keeps the ones of the database';
        unset($grp_json[json_fields::TRANSLATIONS]);
        $grp_in = new group($t->usr1);
        $grp_in->import_mapper($grp_json, $imp_msg, $dto);
        $t->assert_null($test_name, $grp_in->trl_lst);
        $test_name = '... and exports no translations';
        $exp = $grp_in->export_json($imp_msg, [], false);
        $t->assert_key_not_exists($test_name, json_fields::TRANSLATIONS, $exp);
        $imp_msg->reset();


        // start the test section (ts)
        $ts = 'unit phrase group list ';
        $t->header($ts);

        $t->subheader($ts . 'sql statement');

        // load the group by the phrase ids

        // sql to load the phrase links related to a group
        $grp_lnk = new group_link();
        // TODO Prio 2 activate or use group id
        //$t->assert_sql_by_id($sc, $grp_lnk);

        $grp->set_id(14);
        // TODO Prio 2 activate or use group id
        //$this->assert_sql_load_by_group_id($t, $db_con, $grp_lnk, $grp);

    }

    /**
     * similar to $t->assert_sql_all but calling load_by_group_id_sql instead of load_sql
     *
     * @param test_cleanup $t the forwarded testing object
     * @param sql_db $db_con does not need to be connected to a real database
     * @param group_link $phr_grp_lnk the phrase group triple or word link object used for testing
     * @param group $grp the phrase group object to select the links
     */
    private function assert_sql_load_by_group_id(
        test_cleanup $t,
        sql_db       $db_con,
        group_link   $phr_grp_lnk,
        group        $grp): void
    {
        $msg = new user_message();
        // check the Postgres query syntax
        $db_con->db_type = sql_db::POSTGRES;
        $qp = $phr_grp_lnk->load_by_group_id_sql($db_con, $grp, $msg);
        $result = $t->assert_qp($qp, $db_con->db_type);

        // ... and check the MySQL query syntax
        if ($result) {
            $db_con->db_type = sql_db::MYSQL;
            $qp = $phr_grp_lnk->load_by_group_id_sql($db_con, $grp, $msg);
            $t->assert_qp($qp, $db_con->db_type);
        }
    }

    /**
     * test the sql statement creation to load the group base on a phrase list
     * depending on the size of the phrase list one of three group types are used
     * 1. up to four phrases with an id within +/- 32k the table with a 64-bit key is used (named prime)
     * 2. up to 16 phrase a table with a 512-bit key is used
     * 3. for more than 16 phrase a table with a text key is used (named big)
     *
     * @param test_cleanup $t the forwarded testing object
     * @param sql_db $db_con does not need to be connected to a real database
     */
    /**
     * check the sql function that adds the user row of a translation of a group with its change log entries
     * for both sql dialects, like the save of a translation creates it (sandbox_translation::save)
     *
     * @param test_cleanup $t the test object with the expected fixtures
     * @param sql_creator $sc a sql creator object that can be empty
     * @param group $grp_trl the translation of the group (group::translation_object)
     * @param group $grp_empty the translation without texts that the new row is compared with
     * @return bool true if the sql of both dialects matches the fixture
     */
    private function assert_sql_insert_user(
        test_cleanup $t,
        sql_creator  $sc,
        group        $grp_trl,
        group        $grp_empty
    ): bool
    {
        $msg = new user_message($t->usr1);
        $sc->reset(sql_db::POSTGRES);
        $qp = $grp_trl->sql_insert_user($sc, $grp_empty, $msg);
        $result = $t->assert_qp($qp, $sc->db_type);
        if ($result) {
            $sc->reset(sql_db::MYSQL);
            $qp = $grp_trl->sql_insert_user($sc, $grp_empty, $msg);
            $result = $t->assert_qp($qp, $sc->db_type);
        }
        return $result;
    }

    private function assert_sql_by_phrase_list(
        test_cleanup $t,
        sql_db       $db_con): void
    {

        $grp = new group($t->usr1);
        $t_phr = new test_phrases($t);

        // check the Postgres query syntax for a list of up to four prime phrases
        $db_con->db_type = sql_db::POSTGRES;
        $sc = $db_con->sql_creator();
        $qp = $grp->load_sql_by_phrase_list($sc, $t_phr->phrase_list_prime());
        $result = $t->assert_qp($qp, $sc->db_type);

        // ... and for 16 phrase
        if ($result) {
            $qp = $grp->load_sql_by_phrase_list($sc, $t_phr->phrase_list_16());
            $t->assert_qp($qp, $sc->db_type);
        }

        // ... and for more than 16 phrase
        if ($result) {
            $qp = $grp->load_sql_by_phrase_list($sc, $t_phr->phrase_list_17_plus());
            $t->assert_qp($qp, $sc->db_type);
        }

        // ... and check the MySQL query syntax
        if ($result) {
            $sc->db_type = sql_db::MYSQL;
            $qp = $grp->load_sql_by_phrase_list($sc, $t_phr->phrase_list_prime());
            $t->assert_qp($qp, $sc->db_type);
        }

        // ... and for 16 phrase
        if ($result) {
            $qp = $grp->load_sql_by_phrase_list($sc, $t_phr->phrase_list_16());
            $t->assert_qp($qp, $sc->db_type);
        }

        // ... and for more than 16 phrase
        if ($result) {
            $qp = $grp->load_sql_by_phrase_list($sc, $t_phr->phrase_list_17_plus());
            $t->assert_qp($qp, $sc->db_type);
        }
    }

    /**
     * @param group_id $grp_id the group id creator
     * @param array $ids the phrase ids of a group that is not prime
     * @return string the expected text key of the ids, which are sorted with the lowest first
     */
    private function text_key(group_id $grp_id, array $ids): string
    {
        sort($ids);
        return implode('', array_map(fn(int $id) => $grp_id->int2alpha_num($id), $ids));
    }

    private function check_64_bit_key(test_cleanup $t, array $ids, int|string $id): void
    {
        $t_wrd = new test_words($t);
        $t_trp = new test_triples($t);
        $grp_id = new group_id();
        $phr_lst = new phrase_list($t->usr1);
        foreach ($ids as $phr_id) {
            if ($phr_id < 0) {
                $trp_phr = $t_trp->triple()->phrase();
                $trp_phr->set_id($phr_id);
                $phr_lst->add($trp_phr);
            } else {
                $wrd_phr = $t_wrd->word()->phrase();
                $wrd_phr->set_id($phr_id);
                $phr_lst->add($wrd_phr);
            }
        }
        $t->assert('64 bit group_id ' . $id, $grp_id->get_id($phr_lst), $id);
        // the same id from the plain phrase ids, which a list load uses without sorting phrase objects
        $t->assert('64 bit group_id by ids ' . $id, $grp_id->get_id_by_ids($ids), $id);
        $a = $grp_id->get_array($id);
        $t->assert('phrase ids 64 bit group_id ' . $id, $grp_id->get_array($id), $ids);
    }

    /**
     * the expected 64-bit key of up to four 16-bit ids, written independently of the tested code
     * @param array $ids the formula and phrase ids in the order of the key
     * @return int the ids as 16-bit blocks, a negative id with the highest bit set
     */
    private function int_key(array $ids): int
    {
        $key = 0;
        foreach ($ids as $id) {
            $block = $id < 0 ? 0x8000 | -$id : $id;
            $key = ($key << 16) | $block;
        }
        return $key;
    }

    private function check_int2alpha(
        test_cleanup $t,
        int $id,
        string $alpha,
        bool $is_src = false,
        bool $is_res = false,
        bool $is_frm = false
    ): void
    {
        $grp_id = new group_id();
        $result = $grp_id->int2alpha_num($id, $is_src, $is_res, $is_frm);
        $t->assert('int to alpha of ' . $id, $result, $alpha);
    }

}