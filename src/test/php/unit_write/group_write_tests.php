<?php

/*

    test/php/unit_write/phrase_group_tests.php - write test PHRASE GROUPS to the database and check the results
    ------------------------------------------
  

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

include_once paths::SHARED_CONST . 'triples.php';

use Zukunft\ZukunftCom\main\php\cfg\db\sql_type;
use Zukunft\ZukunftCom\main\php\cfg\group\group;
use Zukunft\ZukunftCom\main\php\cfg\language\translation;
use Zukunft\ZukunftCom\main\php\cfg\language\translation_list;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_db;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\cfg\word\word_list;
use Zukunft\ZukunftCom\main\php\shared\const\groups;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;
use Zukunft\ZukunftCom\test\php\create\test_db_load;
use Zukunft\ZukunftCom\test\php\create\test_phrases;
use Zukunft\ZukunftCom\test\php\utils\all_tests;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;

class group_write_tests
{

    function run(test_cleanup $t): void
    {
        $msg = new user_message();

        // init
        $t_db = new test_db_load($t);
        $t_phr = new test_phrases($t);
        $grp_add_lst = [
            [groups::TN_ADD_PRIME_FUNC, true, word_names::TEST_ADD_GROUP_PRIME_FUNC, sql_type::PRIME, 'function', word_names::TEST_RENAMED_GROUP_PRIME_FUNC],
            [groups::TN_ADD_PRIME_SQL, false, word_names::TEST_ADD_GROUP_PRIME_SQL, sql_type::PRIME, 'insert', word_names::TEST_RENAMED_GROUP_PRIME_SQL],
            [groups::TN_ADD_MOST_FUNC, true, word_names::TEST_ADD_GROUP_MOST_FUNC, sql_type::MOST, 'function', word_names::TEST_RENAMED_GROUP_MOST_FUNC],
            [groups::TN_ADD_MOST_SQL, false, word_names::TEST_ADD_GROUP_MOST_SQL, sql_type::MOST, 'insert', word_names::TEST_RENAMED_GROUP_MOST_SQL],
            [groups::TN_ADD_BIG_FUNC, true, word_names::TEST_ADD_GROUP_BIG_FUNC, sql_type::BIG, 'function', word_names::TEST_RENAMED_GROUP_BIG_FUNC],
            [groups::TN_ADD_BIG_SQL, false, word_names::TEST_ADD_GROUP_BIG_SQL, sql_type::BIG, 'insert', word_names::TEST_RENAMED_GROUP_BIG_SQL],
        ];

        // start the test section (ts)
        $ts = 'db write group ';
        $t->header($ts);

        $t->subheader($ts . 'add the system test words to avoid dependencies on group testing');
        $wrd_add_lst = [];
        foreach ($grp_add_lst as $grp_add) {
            $wrd_add_lst[] = $t_db->test_word($msg, $grp_add[2]);
        }

        $t->subheader($ts . 'add');
        $i = 0;
        foreach ($grp_add_lst as $grp_add) {
            $grp_name = $grp_add[0];
            $test_name = 'add prime group name ' . $grp_name . ' via sql ' . $grp_add[4];
            if ($grp_add[3] == sql_type::PRIME) {
                $phr_lst = $t_phr->phrase_list_small();
            } elseif ($grp_add[3] == sql_type::MOST) {
                $phr_lst = $t_phr->phrase_list();
            } else {
                $phr_lst = $t_phr->phrase_list_17_plus();
            }
            $this->group_add($wrd_add_lst[$i], $grp_name, $phr_lst, $test_name, $t);
            $i++;
        }

        $t->subheader($ts . 'save with existing phrase list');
        $this->group_save_similar($wrd_add_lst[0], $t_phr->phrase_list_small(), $t_phr->phrase_list_small(), $t);

        // a group with up to four phrases logs its translations to changes_norm and a group with more than 16
        // phrases to changes_big (docs/llm/dev-log/2026-12-14_group_translation.md)
        $this->run_translations($t, groups::TN_ADD_PRIME_FUNC);
        $this->run_translations($t, groups::TN_ADD_BIG_FUNC);
        $this->run_translated_name_used($t, groups::TN_ADD_PRIME_FUNC, groups::TN_ADD_BIG_FUNC);
        $this->run_user_name($t, groups::TN_ADD_PRIME_FUNC);
        $this->run_user_name($t, groups::TN_ADD_MOST_FUNC);
        $this->run_del_used($t, groups::TN_ADD_PRIME_FUNC);

        $t->subheader($ts . 'rename');
        $i = 0;
        foreach ($grp_add_lst as $grp_add) {
            $test_case = rand(1, 2);
            $grp_name = $grp_add[0];
            $new_name = $grp_add[5];
            $test_name = 'rename prime group name from ' . $grp_name . ' to ' . $new_name . ' via sql ' . $grp_add[4];
            //$this->group_rename($grp_name, $new_name, $grp_add[1], $test_case, $test_name, $t);
        }

        $t->subheader($ts . 'del');
        foreach ($grp_add_lst as $grp_add) {
            $grp_name = $grp_add[0];
            $test_name = 'del prime group name ' . $grp_name . ' via sql ' . $grp_add[4];
            $this->group_del($grp_name, $test_name, $t);
        }


        // the time word is part of the phrase group, so that e.g. a value or a result of a year has its own group,
        // which is also what the copy of a result without its time phrase relies on (result::save_without_time)
        // TODO Prio 2 move to phrase list tests
        $test_name = 'phrase_group->load of a group with a year differs from the group without the year';
        $wrd_lst = new word_list($t->usr1);
        $wrd_lst->load_by_names(array(word_names::ZH, word_names::CANTON, word_names::INHABITANTS, word_names::MIO, word_names::YEAR_2020), $msg);
        $phr_grp = new group($t->usr1);
        $phr_grp->load_by_phr_lst($wrd_lst->phrase_list(), $msg);
        $no_time_lst = $wrd_lst->phrase_list();
        $no_time_lst->ex_time($msg);
        $no_time_id = (string)$no_time_lst->get_grp_id($msg)->id();
        $t->assert_not($test_name, (string)$phr_grp->id(), $no_time_id);
        // negative: the same phrases give the same group
        $test_name = '... but the same phrases give the same group';
        $same_id = (string)$wrd_lst->phrase_list()->get_grp_id($msg)->id();
        $t->assert($test_name, (string)$phr_grp->id(), $same_id);

        // load based on id
        if ($phr_grp->is_id_set()) {
            $phr_grp_reload = new group($t->usr1);
            $phr_grp_reload->load_by_id($phr_grp->id(), $msg);
            $wrd_lst_reloaded = $phr_grp_reload->phrase_list()->words();
            $result = array_diff(
                array(word_names::MIO, word_names::ZH, word_names::CANTON, word_names::INHABITANTS, words::CH),
                $wrd_lst_reloaded->names()
            );
        }
        $target = array(4 => words::CH);
        $t->assert('phrase_group->load for id ' . $phr_grp->id(), $result, $target);

        // test getting the phrase group id based on word and word link ids
        $phr_lst = new phrase_list($t->usr1);
        $phr_lst->load_by_names(array(triple_names::CITY_ZH, word_names::INHABITANTS), $msg);
        $zh_city_grp = $phr_lst->get_grp_id($msg);
        $result = $zh_city_grp->get_id($msg);
        if ($result > 0) {
            $target = $result;
        }
        $t->assert('phrase_group->load by ids for ' . $phr_lst->dsp_id(), $result, $target, $t::TIMEOUT_LIMIT_PAGE);

        // test names
        $result = implode(",", $zh_city_grp->names($msg));
        $target = word_names::INHABITANTS . ',' . triple_names::CITY_ZH;
        $t->assert('phrase_group->names', $result, $target);

        // test if the phrase group links are correctly recreated when a group is updated
        $phr_lst = new phrase_list($t->usr1);
        $phr_lst->load_by_names(array(word_names::ZH, word_names::CANTON, word_names::INHABITANTS), $msg);
        $grp = $phr_lst->get_grp_id($msg);
        $grp_check = new group($t->usr1);
        $grp_check->set_id($grp->id());
        $result = $grp_check->load_link_ids_for_testing();
        $target = $grp->phrase_list()->id_lst();
        $t->assert('phrase_group->load_link_ids for ' . $phr_lst->dsp_id(), $result, $target, $t::TIMEOUT_LIMIT_PAGE);

        // second test if the phrase group links are correctly recreated when a group is updated
        $phr_lst = new phrase_list($t->usr1);
        $phr_lst->load_by_names(array(word_names::ZH, word_names::CANTON, word_names::INHABITANTS, word_names::MIO, word_names::YEAR_2020), $msg);
        $grp = $phr_lst->get_grp_id($msg);
        $grp_check = new group($t->usr1);
        $grp_check->set_id($grp->id());
        $result = $grp_check->load_link_ids_for_testing();
        $target = $grp->phrase_list()->id_lst();
        $t->assert('phrase_group->load_link_ids for ' . $phr_lst->dsp_id(), $result, $target, $t::TIMEOUT_LIMIT_PAGE);

        // test value
        // test value_scaled


        // load based on wrd and lnk lst
        // load based on wrd and lnk ids
        // maybe if cleanup removes the unneeded group

        // test the user sandbox for the user names
        // test if the search links are correctly created

    }

    /**
     * the name and the description of a group in a language are the row of the owner (the standard) or the own row
     * of another user, an empty translation removes the row, also one with only a description, whose removal is
     * logged with the description, and a new owner takes over the standard (sandbox_translation::save and move,
     * sandbox_multi::take_ownership)
     *
     * @param test_cleanup $t the test environment with the test users
     * @param string $grp_name the name of a group of this test that is saved with the first test user as owner
     * @return void
     */
    function run_translations(test_cleanup $t, string $grp_name): void
    {
        $t->subheader('db write group translation of ' . $grp_name);
        $msg = new user_message($t->usr1);
        // the language of a request is the field of the message that the api entry point sets
        $msg_de = new user_message($t->usr1);
        $msg_de->lan_id = languages::TRANSLATE_ID;
        $msg2 = new user_message($t->usr2);
        $msg_de2 = new user_message($t->usr2);
        $msg_de2->lan_id = languages::TRANSLATE_ID;
        $msg_adm = new user_message($t->usr_admin);

        $grp = new group($t->usr1);
        $grp->load_by_name($grp_name, $msg);
        $grp_id = $grp->id();
        $name_de = $grp_name . ' ' . languages::TRANSLATE;

        $test_name = 'the owner adds the standard translation of the group ' . $grp_name;
        $this->save_translation($grp, $name_de, '', $msg);
        $grp_de = new group($t->usr1);
        $grp_de->load_by_id($grp_id, $msg_de);
        $t->assert($test_name, $grp_de->name(), $name_de, $t::TIMEOUT_LIMIT_DB, $msg->text());
        // negative: the translation is not the name in the default language
        $test_name = '... but the name of ' . $grp_name . ' in the default language is unchanged';
        $grp_en = new group($t->usr1);
        $grp_en->load_by_id($grp_id, $msg);
        $t->assert($test_name, $grp_en->name(), $grp_name);

        $name_de2 = $name_de . ' 2';
        $test_name = 'another user adds an own translation of the group ' . $grp_name;
        $grp2 = new group($t->usr2);
        $grp2->load_by_id($grp_id, $msg2);
        $this->save_translation($grp2, $name_de2, '', $msg_de2);
        $grp_de = new group($t->usr2);
        $grp_de->load_by_id($grp_id, $msg_de2);
        $t->assert($test_name, $grp_de->name(), $name_de2, $t::TIMEOUT_LIMIT_DB, $msg_de2->text());
        // negative: the row of another user is not the standard
        $test_name = '... which the owner of ' . $grp_name . ' does not see';
        $grp_de = new group($t->usr1);
        $grp_de->load_by_id($grp_id, $msg_de);
        $t->assert($test_name, $grp_de->name(), $name_de);

        // the removal of a row with only a description is logged with the description (group::translation_log_field)
        $com_de = groups::TN_READ_COM . ' ' . languages::TRANSLATE;
        $test_name = 'the other user changes the own translation of ' . $grp_name . ' to a description only';
        $this->save_translation($grp2, '', $com_de, $msg_de2);
        $grp_de = new group($t->usr2);
        $grp_de->load_by_id($grp_id, $msg_de2);
        $t->assert($test_name, $grp_de->description, $com_de, $t::TIMEOUT_LIMIT_DB, $msg_de2->text());
        $test_name = '... and removes it, so only the owner of ' . $grp_name . ' has a translation';
        $this->save_translation($grp2, '', '', $msg_de2);
        $trl_usr = $this->translation_users($grp, $msg);
        $t->assert($test_name, $trl_usr, [$t->usr1->id()], $t::TIMEOUT_LIMIT_DB, $msg_de2->text());

        // negative: only an admin can take the ownership
        $test_name = 'a user who is no admin cannot take over ' . $grp_name;
        $no_admin_ok = $grp2->take_ownership($msg2);
        $t->assert_false($test_name, $no_admin_ok);
        $test_name = 'an admin takes over the standard translation of ' . $grp_name . ' with the ownership';
        $grp_adm = new group($t->usr_admin);
        $grp_adm->load_by_id($grp_id, $msg_adm);
        $admin_ok = $grp_adm->take_ownership($msg_adm);
        $t->assert_true($test_name, $admin_ok);
        $t->assert_multi_owner($grp_adm, $t->usr_admin, 'the admin is the owner of ' . $grp_name);
        $test_name = 'the standard translation of ' . $grp_name . ' is moved to the admin';
        $trl_usr = $this->translation_users($grp, $msg);
        $t->assert($test_name, $trl_usr, [$t->usr_admin->id()], $t::TIMEOUT_LIMIT_DB, $msg_adm->text());

        $test_name = 'the admin removes the standard translation of ' . $grp_name;
        $this->save_translation($grp_adm, '', '', $msg_adm);
        $trl_usr = $this->translation_users($grp, $msg);
        $t->assert($test_name, $trl_usr, [], $t::TIMEOUT_LIMIT_DB, $msg_adm->text());
        // the first user is the owner again, so that the delete test below removes the group
        $test_name = 'the first user is the owner of ' . $grp_name . ' again';
        $t->assert_true($test_name, $grp_adm->set_owner($t->usr1->id(), $msg_adm));
        $t->write_multi_owner($grp, $grp_name);
        $msg->reset();
    }

    /**
     * a translated name of a group is refused if another group, also one of another table, has this name in the
     * language, either as a translation or as the default name of a group without a translation
     *
     * @param test_cleanup $t the test environment with the test users
     * @param string $grp_name the name of a group of this test with the first test user as owner
     * @param string $other_name the name of another group of this test
     * @return void
     */
    function run_translated_name_used(test_cleanup $t, string $grp_name, string $other_name): void
    {
        $t->subheader('db write group translated name of ' . $grp_name . ' is unique');
        $msg = new user_message($t->usr1);
        $grp = new group($t->usr1);
        $grp->load_by_name($grp_name, $msg);
        $other = new group($t->usr1);
        $other->load_by_name($other_name, $msg);
        $name_de = $grp_name . ' ' . languages::TRANSLATE;
        $this->save_translation($grp, $name_de, '', $msg);

        $test_name = 'the translated name of ' . $grp_name . ' is refused for ' . $other_name;
        $used_txt = $this->name_used_text($t->usr1, $grp->id(), $name_de);
        $this->save_translation($other, $name_de, '', $msg);
        $t->assert_msg_false($test_name, $msg, $used_txt, $t::TIMEOUT_LIMIT_DB);
        $test_name = '... and not saved';
        $t->assert($test_name, $this->translation_users($other, $msg), [], $t::TIMEOUT_LIMIT_DB);
        $test_name = '... like the default name of a group without a translation';
        $used_txt = $this->name_used_text($t->usr1, $other->id(), $other_name);
        $this->save_translation($grp, $other_name, '', $msg);
        $t->assert_msg_false($test_name, $msg, $used_txt, $t::TIMEOUT_LIMIT_DB);
        // negative: the group itself keeps its name and another name is free
        $test_name = 'the same translated name is saved again for ' . $grp_name;
        $this->save_translation($grp, $name_de, groups::TN_READ_COM, $msg);
        $t->assert_msg($test_name, $msg);
        $test_name = 'another translated name is saved for ' . $other_name;
        $this->save_translation($other, $other_name . ' ' . languages::TRANSLATE, '', $msg);
        $t->assert_msg($test_name, $msg);

        $this->save_translation($grp, '', '', $msg);
        $this->save_translation($other, '', '', $msg);
    }

    /**
     * the own name that a user gives a group of another user is shown to this user also in the default language
     *
     * @param test_cleanup $t the test environment with the test users
     * @param string $grp_name the name of a group of this test with the first test user as owner
     * @return void
     */
    function run_user_name(test_cleanup $t, string $grp_name): void
    {
        $t->subheader('db write group own name of ' . $grp_name);
        $msg = new user_message($t->usr1);
        $msg2 = new user_message($t->usr2);
        $grp = new group($t->usr1);
        $grp->load_by_name($grp_name, $msg);
        $own_name = $grp_name . ' ' . $t->usr2->id();

        $test_name = 'another user sees the own name of ' . $grp_name;
        $this->save_name($t->usr2, $grp->id(), $own_name, $msg2);
        $grp2 = new group($t->usr2);
        $grp2->load_by_id($grp->id(), $msg2);
        $t->assert($test_name, $grp2->name(), $own_name, $t::TIMEOUT_LIMIT_DB, $msg2->text());
        // negative: the standard name is not changed by another user
        $test_name = '... but the owner still sees ' . $grp_name;
        $grp1 = new group($t->usr1);
        $grp1->load_by_id($grp->id(), $msg);
        $t->assert($test_name, $grp1->name(), $grp_name);
        // the second change updates the user row of the first one
        $test_name = 'the other user changes the own name of ' . $grp_name . ' again';
        $this->save_name($t->usr2, $grp->id(), $own_name . ' 2', $msg2);
        $grp2 = new group($t->usr2);
        $grp2->load_by_id($grp->id(), $msg2);
        $t->assert($test_name, $grp2->name(), $own_name . ' 2', $t::TIMEOUT_LIMIT_DB, $msg2->text());
        $test_name = 'the own name is removed with the standard name ' . $grp_name;
        $this->save_name($t->usr2, $grp->id(), $grp_name, $msg2);
        $grp2 = new group($t->usr2);
        $grp2->load_by_id($grp->id(), $msg2);
        $t->assert_false($test_name, $grp2->has_usr_cfg());
    }

    /**
     * a group is not deleted as long as another user has a translation or an own name of it, because the delete
     * would remove the texts of the other user
     *
     * @param test_cleanup $t the test environment with the test users
     * @param string $grp_name the name of a group of this test with the first test user as owner
     * @return void
     */
    function run_del_used(test_cleanup $t, string $grp_name): void
    {
        $t->subheader('db write group del of the used ' . $grp_name);
        $msg = new user_message($t->usr1);
        $msg2 = new user_message($t->usr2);
        $grp = new group($t->usr1);
        $grp->load_by_name($grp_name, $msg);
        $grp_id = $grp->id();
        $grp2 = new group($t->usr2);
        $grp2->load_by_id($grp_id, $msg2);
        $this->save_translation($grp2, $grp_name . ' ' . languages::TRANSLATE, '', $msg2);

        $test_name = 'the group ' . $grp_name . ' with the translation of another user is not deleted';
        $t->assert_false($test_name, $grp->del($msg));
        $test_name = '... and the user is told why';
        $exp_msg = new user_message($t->usr1);
        $exp_msg->add(msg_id::DELETE_IN_USE, [
            msg_id::VAR_CLASS_NAME => library::class_to_name_translated(group::class),
            msg_id::VAR_NAME => $grp_name
        ]);
        $t->assert_msg_false($test_name, $msg, $exp_msg->text());
        $test_name = '... and the translation of the other user is kept';
        $t->assert($test_name, $this->translation_users($grp, $msg), [$t->usr2->id()], $t::TIMEOUT_LIMIT_DB);
        $this->save_translation($grp2, '', '', $msg2);

        $test_name = 'the group ' . $grp_name . ' with an own name of another user is not deleted';
        $this->save_name($t->usr2, $grp_id, $grp_name . ' ' . $t->usr2->id(), $msg2);
        $t->assert_false($test_name, $grp->del($msg));
        $msg->reset();
        $this->save_name($t->usr2, $grp_id, $grp_name, $msg2);
        $test_name = 'the group ' . $grp_name . ' is not deleted by another user than the owner';
        $t->assert_false($test_name, $grp2->del($msg2));

        // the delete test below removes the group with this translation of the owner
        $test_name = 'the owner adds a translation to ' . $grp_name . ' before the delete';
        $this->save_translation($grp, $grp_name . ' ' . languages::TRANSLATE, '', $msg);
        $t->assert_msg($test_name, $msg);
    }

    /**
     * @param user $usr the user who saves the translation
     * @param int|string $grp_id the id of the group that already has the name
     * @param string $name the name in the language
     * @return string the message that the name is already used by this group
     */
    private function name_used_text(user $usr, int|string $grp_id, string $name): string
    {
        $msg_de = new user_message($usr);
        $msg_de->lan_id = languages::TRANSLATE_ID;
        $chk = new group($usr);
        $chk->load_by_id($grp_id, $msg_de);
        $msg = new user_message($usr);
        $msg->add(msg_id::TRANSLATION_NAME_USED, [
            msg_id::VAR_NAME => $name,
            msg_id::VAR_LANGUAGE => languages::TRANSLATE,
            msg_id::VAR_NAME_CHK => $chk->dsp_id()
        ]);
        return $msg->text();
    }

    /**
     * @param user $usr the user who names the group
     * @param int|string $grp_id the id of a group in the database
     * @param string $name the name in the default language
     * @param user_message $msg to collect the problems of the save
     */
    private function save_name(user $usr, int|string $grp_id, string $name, user_message $msg): void
    {
        $grp = new group($usr);
        $grp->load_by_id($grp_id, $msg);
        $grp->set_name($name);
        $grp->save($msg);
    }

    /**
     * @param group $grp the group with the user who writes the translation
     * @param string $name the name in the language; empty with an empty description to remove the row of the user
     * @param string $description the description in the language
     * @param user_message $msg to collect the problems of the save
     */
    private function save_translation(group $grp, string $name, string $description, user_message $msg): void
    {
        $trl = new translation(languages::TRANSLATE_ID);
        $trl->name = $name;
        $trl->description = $description;
        $grp->trl_lst = new translation_list();
        $grp->trl_lst->add($trl);
        $grp->save_translations($msg);
    }

    /**
     * @param group $grp the group as loaded from the database
     * @param user_message $msg to collect the problems of the load
     * @return array the ids of the users that have a translation of the group, sorted
     */
    private function translation_users(group $grp, user_message $msg): array
    {
        global $db_con;
        $qp = $grp->load_sql_translations($db_con->sql_creator());
        $db_rows = $db_con->get($qp, $msg, 'group translation test');
        // a failed read is reported on $msg and gives no user
        if (!is_array($db_rows)) {
            $db_rows = [];
        }
        $usr_ids = array_column($db_rows, user_db::FLD_ID);
        sort($usr_ids);
        return $usr_ids;
    }

    /**
     * create some fixed group names that are used for db read unit testing
     * these words are not expected to be changed and cannot be changed by the normal users
     *
     * @param all_tests|a_selected_test $t the test object with the test settings
     * @return void
     */
    function create_test_groups(all_tests|a_selected_test $t): void
    {
        global $db_con;
        $t_db = new test_db_load($t);

        // start the test section (ts)
        $ts = 'db create test groups ';
        $t->header($ts);

        // request as the system test user so that reserved group names such as
        // 'Pi (math)' (groups::TN_READ) pass group::check_preserved and can be added;
        // this is only permitted because test.php is run by an admin user; the requesting user is
        // set on the db connection because set_class takes the default query user from there
        $usr_req_prev = $db_con->usr_req;
        $db_con->usr_req = $t->usr1;

        foreach (groups::TEST_GROUPS_CREATE as $group) {
            $grp_name = $group[0];
            $phr_names = $group[1];
            $t_db->test_group($phr_names, $grp_name, $t->usr1);
        }

        // restore the previous requesting user so later tests are not affected
        $db_con->usr_req = $usr_req_prev;
    }

    /**
     * test adding a group name that differs from the generated name
     *
     * @param word $wrd the word object that makes the phrase list unique
     * @param string $grp_name the name of the group
     * @param phrase_list $phr_lst the prase list either for a prime main or big group id
     * @param string $test_name the unique description of the test for the developer
     * @param test_cleanup $t the test object with the test settings
     * @return void
     */
    function group_add(
        word         $wrd,
        string       $grp_name,
        phrase_list  $phr_lst,
        string       $test_name,
        test_cleanup $t
    ): void
    {
        $msg = new user_message($t->usr1);
        $grp = new group($t->usr1);
        $grp->load_by_name($grp_name, $msg);
        if (!$grp->is_saved()) {
            $phr_lst->add($wrd->phrase());
            $grp->set_phrase_list($phr_lst);
            $grp->set_name($grp_name);
            $grp->save($msg);
            $grp->reset();
            $grp->load_by_name($grp_name, $msg);
            $t->assert_true($test_name, $grp->isset());
        }
    }

    /**
     * test that saving a group whose phrase list already has a database row under another name
     * updates the existing group instead of failing with a duplicate key insert
     * and that a group name already used for another phrase list is rejected
     *
     * @param word $wrd the word that completes the phrase list of the group named groups::TN_ADD_PRIME_FUNC
     * @param phrase_list $phr_lst the phrase list of the group named groups::TN_ADD_PRIME_FUNC without the word
     * @param phrase_list $phr_lst_other a phrase list without a group database row for the name conflict test
     * @param test_cleanup $t the test object with the test settings
     * @return void
     */
    function group_save_similar(
        word         $wrd,
        phrase_list  $phr_lst,
        phrase_list  $phr_lst_other,
        test_cleanup $t
    ): void
    {
        $msg = new user_message($t->usr1);

        // saving a new group object with the phrase list of an existing group renames the existing group
        $test_name = 'save with the phrase list of ' . groups::TN_ADD_PRIME_FUNC . ' updates the group name';
        $phr_lst->add($wrd->phrase());
        $grp = new group($t->usr1);
        $grp->set_phrase_list($phr_lst);
        $grp->set_name(groups::SYSTEM_TEST_RENAMED);
        $t->assert_true($test_name, $grp->save($msg));

        $test_name = 'the group of ' . groups::TN_ADD_PRIME_FUNC . ' has the new name';
        $grp_chk = new group($t->usr1);
        $grp_chk->load_by_id($grp->id(), $msg);
        $t->assert($test_name, $grp_chk->name(), groups::SYSTEM_TEST_RENAMED, $t::TIMEOUT_LIMIT_DB);

        // rename the group back so that the delete by name test below finds the group
        $test_name = 'the group name of ' . groups::TN_ADD_PRIME_FUNC . ' is reset for the cleanup';
        $grp->set_name(groups::TN_ADD_PRIME_FUNC);
        $t->assert_true($test_name, $grp->save($msg));

        // a group name that is already used for another phrase list must be rejected
        $test_name = 'a group name already used for another phrase list is rejected';
        $grp_used = new group($t->usr1);
        $grp_used->set_phrase_list($phr_lst_other);
        $grp_used->set_name(groups::TN_ADD_PRIME_FUNC);
        $t->assert_false($test_name, $grp_used->save($msg));
        $msg->reset();
    }

    /**
     * test renaming a group name and switch back to the generated name
     *
     * @param string $old_name used to select the group to rename
     * @param string $new_name the target name of the group
     * @param int $test_case indicator to select the user
     * @param string $test_name the unique description of the test for the developer
     * @param test_cleanup $t the test object with the test settings
     * @return void
     */
    function group_rename(
        string       $old_name,
        string       $new_name,
        int          $test_case,
        string       $test_name,
        test_cleanup $t
    ): void
    {
        $msg = new user_message($t->usr1);
        $grp = new group($t->usr1);
        $grp->load_by_name($old_name, $msg);
        if ($grp->is_saved()) {
            $id = $grp->id();
            if ($test_case == 2) {
                $grp->set_user($t->usr2);
            } else {
                $grp->set_user($t->usr1);
            }
            $grp->set_name($new_name);
            $grp->save($msg);
            $grp->reset();
            $grp->load_by_id($id, $msg);
            $t->assert($test_name, $grp->name(), $new_name);
        }
    }

    /**
     * test deleting a group name and switch back to the generated name
     *
     * @param string $grp_name the name of the group
     * @param string $test_name the unique description of the test for the developer
     * @param test_cleanup $t the test object with the test settings
     * @return void
     */
    function group_del(
        string       $grp_name,
        string       $test_name,
        test_cleanup $t
    ): void
    {
        $msg = new user_message($t->usr1);
        $grp = new group($t->usr1);
        $grp->load_by_name($grp_name, $msg);
        if ($grp->is_saved()) {
            $id = $grp->id();
            $grp->del($msg);
            $grp->reset();
            $grp->load_by_id($id, $msg);
            // the delete and reload above write to and read from the database, so a db timeout is used
            $t->assert($test_name, $grp->name(), $grp->name_generated(), $t::TIMEOUT_LIMIT_DB);
            $test_name = '... including its translations';
            $t->assert($test_name, $this->translation_users($grp, $msg), [], $t::TIMEOUT_LIMIT_DB);
        }
    }

}