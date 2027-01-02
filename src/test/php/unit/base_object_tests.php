<?php

/*

    test/unit/expression.php - unit testing of the helper objects
    ------------------------
  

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

namespace Zukunft\ZukunftCom\test\php\unit;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;
use Zukunft\ZukunftCom\main\php\web\const\paths as html_paths;
use Zukunft\ZukunftCom\test\php\const\paths as test_paths;

include_once paths::DB . 'sql_message.php';
include_once paths::EXPORT . 'export_type_list.php';
include_once paths::SHARED_ENUM . 'messages.php';
include_once paths::SHARED_HELPER . 'ListOf.php';
include_once paths::SHARED_HELPER . 'TextIdObject.php';
include_once paths::SHARED_TYPES . 'api_type_list.php';
include_once html_paths::USER . 'user_message.php';
include_once test_paths::CREATE . 'test_ip_ranges.php';
include_once test_paths::CREATE . 'test_objects.php';
include_once test_paths::CREATE . 'test_users.php';
include_once test_paths::CREATE . 'test_words.php';
include_once test_paths::UTILS . 'test_cleanup.php';

use Zukunft\ZukunftCom\main\php\cfg\db\sql_message;
use Zukunft\ZukunftCom\main\php\cfg\export\export_type;
use Zukunft\ZukunftCom\main\php\cfg\export\export_type_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\web\user\user_message as user_message_ui;
use Zukunft\ZukunftCom\test\php\const\word_names;
use Zukunft\ZukunftCom\main\php\shared\helper\ListOfIdNamedCodeObjects;
use Zukunft\ZukunftCom\main\php\shared\helper\ListOfIdNamedObjects;
use Zukunft\ZukunftCom\main\php\shared\helper\ListOfIdObjects;
use Zukunft\ZukunftCom\main\php\shared\helper\ListOf;
use Zukunft\ZukunftCom\main\php\shared\helper\Message;
use Zukunft\ZukunftCom\main\php\shared\helper\TextIdObject;
use Zukunft\ZukunftCom\main\php\shared\types\api_type_list;
use Zukunft\ZukunftCom\main\php\shared\types\api_types;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types;
use Zukunft\ZukunftCom\main\php\shared\types\share_types;
use Zukunft\ZukunftCom\test\php\create\test_ip_ranges;
use Zukunft\ZukunftCom\test\php\create\test_objects;
use Zukunft\ZukunftCom\test\php\create\test_users;
use Zukunft\ZukunftCom\test\php\create\test_types;
use Zukunft\ZukunftCom\test\php\create\test_words;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;

class base_object_tests
{
    function run(test_cleanup $t): void
    {

        // init
        $t_wrd = new test_words($t);
        $t_typ = new test_types($t);
        $t_ip = new test_ip_ranges();
        $msg = new Message();

        // start the test section (ts)
        $ts = 'unit base object ';
        $t->header($ts);

        $t->subheader($ts . 'message status');
        // a lower status is worse, so a setter only ever makes the status worse
        $test_name = 'a new message is ok';
        $t->assert_true($test_name, $msg->is_ok());
        $test_name = 'a message set to not ok is not ok any more';
        $msg->set_not_ok();
        $t->assert($test_name, $msg->msg_status, msg_id::NOK);
        $msg->reset();
        $test_name = 'a warning of an ok message is a warning';
        $msg->set_warning();
        $t->assert($test_name, $msg->msg_status, msg_id::WARNING);
        $msg->reset();
        $test_name = 'an error of an ok message is an error';
        $msg->set_error();
        $t->assert($test_name, $msg->msg_status, msg_id::ERROR);
        $test_name = '... which a later not ok does not weaken';
        $msg->set_not_ok();
        $t->assert($test_name, $msg->msg_status, msg_id::ERROR);
        $test_name = '... nor a later warning';
        $msg->set_warning();
        $t->assert($test_name, $msg->msg_status, msg_id::ERROR);
        $msg->reset();
        $test_name = 'a text added to a frontend message makes it not ok, so the text is shown to the user';
        $msg_ui = new user_message_ui();
        $msg_ui->add_message(msg_id::RESET_MAIL_SENT->value);
        $t->assert_false($test_name, $msg_ui->is_ok());
        $test_name = '... and the frontend shows it';
        $t->assert_true($test_name, $msg_ui->has_info());
        $test_name = 'a later warning does not weaken a not ok backend message';
        $msg_be = new user_message();
        $msg_be->set_not_ok();
        $msg_be->set_warning();
        $t->assert($test_name, $msg_be->msg_status, msg_id::NOK);
        $test_name = 'a later not ok does not weaken an error of a backend sql message';
        $msg_sql = new sql_message();
        $msg_sql->set_error();
        $msg_sql->set_not_ok();
        $t->assert($test_name, $msg_sql->msg_status, msg_id::ERROR);
        $test_name = 'combined with an error a message keeps the error';
        $msg_err = new user_message();
        $msg_err->set_error();
        $msg_be->combine_status($msg_err);
        $t->assert($test_name, $msg_be->msg_status, msg_id::ERROR);
        $test_name = 'combined with a warning an ok message is not ok';
        $msg_ok = new user_message();
        $msg_wrn = new user_message();
        $msg_wrn->set_warning();
        $msg_ok->combine_status($msg_wrn);
        $t->assert($test_name, $msg_ok->msg_status, msg_id::NOK);
        $test_name = 'combined with an ok message an ok message stays ok';
        $msg_ok = new user_message();
        $msg_ok->combine_status(new user_message());
        $t->assert_true($test_name, $msg_ok->is_ok());

        // only an error is a problem that the user cannot solve, so only an error is written to
        // the system log e.g. at the end of an api request (see application::end_api)
        $test_name = 'an error is a problem that only the admin can solve';
        $t->assert_true($test_name, $msg_err->is_error());
        $test_name = 'a rejected user entry is not an error of the program';
        $t->assert_false($test_name, $msg_wrn->is_error());
        $test_name = 'a not ok message is not an error of the program either';
        $msg_nok = new user_message();
        $msg_nok->set_not_ok();
        $t->assert_false($test_name, $msg_nok->is_error());
        $test_name = 'an ok message is no error';
        $t->assert_false($test_name, $msg_ok->is_error());

        // both backend messages send the status of the shared Message class, so the frontend reads one status
        $test_name = 'the api message of an error sends the error status';
        $err_json = $msg_err->api_array($msg_ok);
        $status = $err_json[json_fields::USER_MESSAGES_STATUS];
        $t->assert($test_name, $status, msg_id::ERROR);
        $test_name = '... and of an sql message the same status';
        $sql_json = $msg_sql->api_array([], $msg_ok);
        $status = $sql_json[json_fields::USER_MESSAGES_STATUS];
        $t->assert($test_name, $status, msg_id::ERROR);
        $test_name = 'the api message of an ok message sends the ok status';
        $ok_json = $msg_ok->api_array($msg_ok);
        $status = $ok_json[json_fields::USER_MESSAGES_STATUS];
        $t->assert($test_name, $status, msg_id::OK);

        $t->subheader($ts . 'message add');

        // a message id with its vars is added to the message
        $test_name = 'a message text is added';
        $msg->add(msg_id::RESET_MAIL_SENT, [word_names::MATH]);
        $cnt = count($msg->msg_var_lst);
        $t->assert($test_name, $cnt, 1);
        $msg->reset();

        // negative: the same message text with the same vars is not repeated
        $test_name = 'the same message text is added only once';
        $msg->add(msg_id::RESET_MAIL_SENT, [word_names::MATH]);
        $msg->add(msg_id::RESET_MAIL_SENT, [word_names::MATH]);
        $cnt = count($msg->msg_var_lst);
        $t->assert($test_name, $cnt, 1);
        // the position of a text is remembered, so a reset has to forget it
        $test_name = '... and again after a reset';
        $msg->reset();
        $msg->add(msg_id::RESET_MAIL_SENT, [word_names::ZH]);
        $msg->add(msg_id::RESET_MAIL_SENT, [word_names::MATH]);
        $cnt = count($msg->msg_var_lst);
        $t->assert($test_name, $cnt, 2);
        $msg->reset();

        // each entry has its severity, so that e.g. the errors of a failed import can be told apart from its infos
        // a backend message, because the info and warning adders and assert_log_err need it
        $usr_msg = new user_message();
        $test_name = 'an info keeps the message ok';
        $usr_msg->add_info_with_vars(msg_id::RESET_MAIL_SENT, [word_names::MATH]);
        $t->assert_true($test_name, $usr_msg->is_ok());
        $test_name = '... and is kept as an info';
        $severity = $usr_msg->msg_var_lst[0][2];
        $t->assert($test_name, $severity, msg_id::INFO);
        $usr_msg->reset();
        $test_name = 'a warning with vars is kept as a warning';
        $usr_msg->add_warning_with_vars(msg_id::RESET_MAIL_SENT, [word_names::MATH]);
        $severity = $usr_msg->msg_var_lst[0][2];
        $t->assert($test_name, $severity, msg_id::WARNING);
        $usr_msg->reset();
        $test_name = 'a repeated text keeps the worse severity';
        $usr_msg->add_info_with_vars(msg_id::RESET_MAIL_SENT, [word_names::MATH]);
        $usr_msg->add(msg_id::RESET_MAIL_SENT, [word_names::MATH]);
        $severity = $usr_msg->msg_var_lst[0][2];
        $t->assert($test_name, $severity, msg_id::NOK);
        $usr_msg->reset();
        $test_name = 'an added error is logged';
        $err_call = fn() => $usr_msg->add_err(msg_id::IMPORT_FAILED, [msg_id::VAR_SUMMARY => word_names::MATH]);
        $t->assert_log_err($test_name, $err_call, word_names::MATH, $usr_msg);
        $test_name = '... and sets the error status';
        $t->assert_true($test_name, $usr_msg->is_error());
        $test_name = '... and is kept as an error';
        $severity = $usr_msg->msg_var_lst[0][2];
        $t->assert($test_name, $severity, msg_id::ERROR);
        $usr_msg->reset();
        $test_name = 'a merged info of a failed message stays an info';
        $msg_buf = new user_message();
        $msg_buf->add_info_with_vars(msg_id::RESET_MAIL_SENT, [word_names::MATH]);
        $msg_buf->add(msg_id::RESET_MAIL_SENT, [word_names::ZH]);
        $usr_msg->merge($msg_buf);
        $severity = $usr_msg->msg_var_lst[0][2];
        $t->assert($test_name, $severity, msg_id::INFO);
        $test_name = '... and the not ok entry stays not ok';
        $severity = $usr_msg->msg_var_lst[1][2];
        $t->assert($test_name, $severity, msg_id::NOK);
        $test_name = '... and the message is not ok';
        $t->assert_false($test_name, $usr_msg->is_ok());
        $usr_msg->reset();
        $test_name = 'an entry added with its severity keeps it';
        $usr_msg->add_with_severity(msg_id::IMPORT_FAILED, [msg_id::VAR_SUMMARY => word_names::MATH], msg_id::WARNING);
        $severity = $usr_msg->msg_var_lst[0][2];
        $t->assert($test_name, $severity, msg_id::WARNING);
        // negative: a warning does not lower the status
        $test_name = '... and a warning keeps the message ok';
        $t->assert_true($test_name, $usr_msg->is_ok());
        $usr_msg->reset();
        $test_name = 'the error text with a limit of one names the first error';
        $usr_msg->add_with_severity(msg_id::IMPORT_FAILED, [msg_id::VAR_SUMMARY => word_names::MATH], msg_id::ERROR);
        $usr_msg->add_with_severity(msg_id::IMPORT_FAILED, [msg_id::VAR_SUMMARY => word_names::ZH], msg_id::ERROR);
        $usr_msg->add_info_with_vars(msg_id::PHRASE_CREATED, [msg_id::VAR_PHRASE_NAME => word_names::PI]);
        $err_txt = $usr_msg->var_error_text(1);
        $t->assert_text_contains($test_name, $err_txt, word_names::MATH);
        $test_name = '... and counts the second';
        $t->assert_text_contains($test_name, $err_txt, '1 ' . msg_id::MORE->text());
        // negative: an info is no error, so it is neither named nor counted
        $test_name = '... but not the info';
        $t->assert_text_not_contains($test_name, $err_txt, word_names::PI);
        $usr_msg->reset();

        // negative: with a limit above the number of errors every error is named and nothing is counted
        $test_name = 'the error text with a limit above the error count counts nothing';
        $usr_msg->add_with_severity(msg_id::IMPORT_FAILED, [msg_id::VAR_SUMMARY => word_names::MATH], msg_id::ERROR);
        $err_txt = $usr_msg->var_error_text(2);
        $t->assert_text_not_contains($test_name, $err_txt, msg_id::MORE->text());
        $usr_msg->reset();

        $t->subheader($ts . 'list');
        $test_name = 'count';
        $lst = new ListOf([$t_wrd->word(), $t_wrd->word_inhabitant(), $t_wrd->word_inhabitant()]);
        $t->assert($test_name, 3, $lst->count());
        $test_name = 'get first';
        $usr_msg = new user_message();
        $wrd = $lst->get_by_key(0, $usr_msg);
        $t->assert($test_name, $wrd->id(), $t_wrd->word()->id());
        $test_name = 'get not existing';
        $wrd = $lst->get_by_key(4, new user_message());
        $t->assert_null($test_name, $wrd);
        $test_name = 'report not existing';
        $lst->get_by_key(4, $usr_msg);
        $t->assert($test_name, $usr_msg->all_message_text(), '4 is missing in ListOf');
        $test_name = 'add object';
        $lst->add_obj($t_wrd->word_2020());
        $t->assert($test_name, 4, $lst->count());
        $test_name = 'add same object return message';
        $lst->add_obj($t_wrd->word_2020(), false, $msg);
        $t->assert($test_name, $msg->text(), 'trying to add ""2020" (word_id ' . word_names::YEAR_2020_ID . ') for user 3 (zukunft.com system test)" which is already part of the word list');
        $test_name = 'add duplicate object';
        $lst->add_obj($t_wrd->word_2020(), true);
        $t->assert($test_name, 5, $lst->count());
        $test_name = 'reset';
        $lst->reset();
        $t->assert($test_name, 0, $lst->count());
        $test_name = 'is empty';
        $t->assert_true($test_name, $lst->is_empty());

        $t->subheader($ts . 'id list');
        $test_name = 'count';
        $lst = new ListOfIdObjects([$t_wrd->word(), $t_wrd->word_inhabitant(), $t_wrd->word_inhabitant()]);
        $t->assert($test_name, 3, $lst->count());
        $test_name = 'clone reset also removes the id list';
        $lst_two = $lst->clone_reset();
        $t->assert($test_name, 0, count($lst_two->ids()));
        $test_name = 'but the original id list is still set';
        $t->assert($test_name, 3, count($lst->ids()));
        $test_name = 'check existing id';
        $t->assert_true($test_name, $lst->has_id(word_names::MATH_ID));
        $test_name = 'check non existing id';
        $t->assert_false($test_name, $lst->has_id(word_names::YEAR_2026_ID));
        $test_name = 'id list is updated by setting the list';
        $lst->set_lst([$t_wrd->word(), $t_wrd->word_inhabitant(), $t_wrd->word_zh(), $t_wrd->word_2020()]);
        $t->assert($test_name, 4, count($lst->ids()));
        $test_name = 'get returns the object with the requested id';
        $t->assert($test_name, $lst->get(word_names::YEAR_2020_ID)->id(), word_names::YEAR_2020_ID);
        $test_name = 'get returns null if id is missing';
        $t->assert_null($test_name, $lst->get(word_names::YEAR_2021_ID));
        $test_name = 'first object is returned';
        $t->assert($test_name, $lst->get_first_object()->id(), word_names::MATH_ID);

        $test_name = 'an empty list has no first object';
        $empty_lst = new ListOfIdObjects();
        $first_obj = $empty_lst->get_first_object();
        $t->assert_null($test_name, $first_obj);

        $test_name = 'diff can remove first two';
        $del_lst = new ListOfIdObjects([$t_wrd->word(), $t_wrd->word_inhabitant()]);
        $t->assert($test_name, $lst->diff($del_lst)->ids(), [word_names::ZH_ID,word_names::YEAR_2020_ID]);
        $test_name = 'diff can remove all duplicates';
        $lst = new ListOfIdObjects([$t_wrd->word(), $t_wrd->word_inhabitant(), $t_wrd->word_inhabitant()]);
        $del_lst = new ListOfIdObjects([$t_wrd->word_inhabitant()]);
        $lst = $lst->diff($del_lst);
        $t->assert($test_name, $lst->ids(), [word_names::MATH_ID]);
        $test_name = 'add object';
        $lst->add_obj($t_wrd->word_2020());
        $t->assert($test_name, 2, $lst->count());
        $test_name = 'add same object return message';
        $lst->add_obj($t_wrd->word_2020(), false, $msg);
        $t->assert($test_name, $msg->text(), 'trying to add ""2020" (word_id ' . word_names::YEAR_2020_ID . ') for user 3 (zukunft.com system test)" which is already part of the word list');
        $test_name = 'add duplicate object';
        $lst->add_obj($t_wrd->word_2020(), true);
        $t->assert($test_name, 3, $lst->count());
        $test_name = 'unset by id removes all objects with the id';
        $lst->unset_by_id(word_names::YEAR_2020_ID);
        $t->assert($test_name, 1, $lst->count());
        $test_name = 'unset on non existing id does not change the list';
        $lst->unset_by_id(word_names::INHABITANT_ID);
        $t->assert($test_name, 1, $lst->count());
        $test_name = 'unset by id can empty the list';
        $lst->unset_by_id(word_names::MATH_ID);
        $t->assert_true($test_name, $lst->is_empty());

        $t->subheader($ts . 'name list');
        $test_name = 'count';
        $lst = new ListOfIdNamedObjects([$t_wrd->word(), $t_wrd->word_inhabitant(), $t_wrd->word_inhabitant()]);
        $t->assert($test_name, 3, $lst->count());
        $test_name = 'clone reset also removes the name list';
        $lst_two = $lst->clone_reset();
        $t->assert($test_name, 0, count($lst_two->names()));
        $test_name = 'but the original name list is still set';
        $t->assert($test_name, 3, count($lst->names()));
        $test_name = 'check existing name';
        $t->assert_true($test_name, $lst->has_name(word_names::MATH));
        $test_name = 'check non existing name';
        $t->assert_false($test_name, $lst->has_name(word_names::YEAR_2026));
        $test_name = 'name list is updated by setting the list';
        $lst->set_lst([$t_wrd->word(), $t_wrd->word_inhabitant(), $t_wrd->word_zh(), $t_wrd->word_2020()]);
        $t->assert($test_name, 4, count($lst->names()));
        $test_name = 'get returns the object with the requested named object';
        $t->assert($test_name, $lst->get_by_name(word_names::YEAR_2020)->id(), word_names::YEAR_2020_ID);
        $test_name = 'get returns null if name is missing';
        $t->assert_null($test_name, $lst->get_by_name(word_names::YEAR_2021));
        $test_name = 'id_by_name returns the id from object name';
        $t->assert($test_name, $lst->id_by_name(word_names::YEAR_2020), word_names::YEAR_2020_ID);
        $test_name = 'id_by_name returns zero if name is missing';
        $t->assert($test_name, $lst->id_by_name(word_names::YEAR_2021), 0);
        $test_name = 'add_obj_by_name can add objects without id';
        $wrd_no_id = $t_wrd->word();
        $wrd_no_id->id = 0;
        $wrd2_no_id = $t_wrd->word_inhabitant();
        $wrd2_no_id->id = 0;
        $lst = new ListOfIdNamedObjects();
        $lst->add_obj_by_name($wrd_no_id, $msg);
        $lst->add_obj_by_name($wrd2_no_id, $msg);
        $t->assert($test_name, 2, $lst->count());
        $test_name = 'add_obj_by_name does not add object with same name but without id';
        $lst->add_obj_by_name($wrd2_no_id, $msg);
        $t->assert($test_name, 2, $lst->count());
        $test_name = 'add_obj_by_name does add object with same name but without id if requested';
        $lst->add_obj_by_name($wrd2_no_id, $msg, true);
        $t->assert($test_name, 3, $lst->count());
        $test_name = 'diff can remove all duplicates even if the id is missing';
        $del_lst = new ListOfIdNamedObjects([$wrd2_no_id]);
        $lst = $lst->diff_by_name($del_lst);
        $t->assert($test_name, $lst->names(), [word_names::MATH]);
        $test_name = 'diff with other names keeps all';
        $other_lst = new ListOfIdNamedObjects([$t_wrd->word_2020()]);
        $diff_lst = $lst->diff_by_name($other_lst);
        $t->assert($test_name, $diff_lst->names(), [word_names::MATH]);
        $test_name = 'unset by name can empty the list';
        $lst->unset_by_name(word_names::MATH);
        $t->assert_true($test_name, $lst->is_empty());

        $t->subheader($ts . 'code id list');
        $test_name = 'count';
        $lst = new ListOfIdNamedCodeObjects([$t_typ->phrase_type(), $t_typ->phrase_type_measure(), $t_typ->phrase_type_measure(), $t_typ->phrase_type_time()]);
        $t->assert($test_name, 4, $lst->count());
        $test_name = 'clone reset also removes the code_id list';
        $lst_two = $lst->clone_reset();
        $t->assert($test_name, 0, count($lst_two->code_ids()));
        $test_name = 'but the original name list is still set';
        $t->assert($test_name, 4, count($lst->code_ids()));
        $test_name = 'and the original name list also is still set';
        $t->assert($test_name, 4, count($lst->names()));
        $test_name = 'check existing code_id';
        $t->assert_true($test_name, $lst->has_code_id(phrase_types::NORMAL));
        $test_name = 'check existing name';
        $t->assert_true($test_name, $lst->has_name(phrase_types::NORMAL_NAME));
        $test_name = 'check non existing code_id';
        $t->assert_false($test_name, $lst->has_code_id(phrase_types::CALC));
        $test_name = 'check non existing name';
        $t->assert_false($test_name, $lst->has_name(phrase_types::CALC_NAME));
        $test_name = 'code_id list is updated by setting the list';
        $lst->set_lst([$t_typ->phrase_type_time(), $t_typ->phrase_type_measure(), $t_typ->phrase_type_scaling(), $t_typ->phrase_type_scaling()]);
        $t->assert($test_name, 4, count($lst->code_ids()));
        $test_name = 'and also the name list';
        $t->assert($test_name, 4, count($lst->names()));
        $test_name = 'and also the id list';
        $t->assert($test_name, 4, count($lst->ids()));
        $test_name = 'get returns the object with the object with the requested code id and id';
        $t->assert($test_name, $lst->get_by_code_id(phrase_types::SCALING)->id(), phrase_types::SCALING_ID);
        $test_name = 'get by name returns the object with the requested named object';
        $t->assert($test_name, $lst->get_by_name(phrase_types::SCALING_NAME)->id(), phrase_types::SCALING_ID);
        $test_name = 'get returns null if code_id is missing';
        $t->assert_null($test_name, $lst->get_by_code_id(phrase_types::CALC));
        $test_name = 'id_by_code_id returns the id from object name';
        $t->assert($test_name, $lst->id_by_code_id(phrase_types::MEASURE), phrase_types::MEASURE_ID);

        $test_name = 'id_by_code_id returns zero if the code id is missing';
        $missing_id = $lst->id_by_code_id(phrase_types::CALC);
        $t->assert($test_name, $missing_id, 0);

        // an object added after an unset gets the key after the gap and not the count of the list,
        // else its id, name and code id would point to another object or to no object
        $test_name = 'an object added after an unset is found by its id';
        $gap_lst = new ListOfIdNamedCodeObjects([$t_typ->phrase_type(), $t_typ->phrase_type_measure(), $t_typ->phrase_type_time()]);
        $gap_lst->unset_by_id(phrase_types::MEASURE_ID);
        // the lookups rebuild the name and code id hashes, so that the add below has to extend them
        $gap_lst->has_name(phrase_types::NORMAL_NAME);
        $gap_lst->has_code_id(phrase_types::NORMAL);
        $gap_lst->add_obj($t_typ->phrase_type_scaling());
        $gap_id = $gap_lst->get(phrase_types::SCALING_ID)?->id();
        $t->assert($test_name, $gap_id, phrase_types::SCALING_ID);
        $test_name = '... and by its name';
        $gap_name_id = $gap_lst->get_by_name(phrase_types::SCALING_NAME)?->id();
        $t->assert($test_name, $gap_name_id, phrase_types::SCALING_ID);
        $test_name = '... and by its code id';
        $gap_code_id = $gap_lst->get_by_code_id(phrase_types::SCALING)?->id();
        $t->assert($test_name, $gap_code_id, phrase_types::SCALING_ID);
        // negative: the object behind the gap is still found by its own id and not replaced by the added one
        $test_name = '... and the object behind the gap keeps its id';
        $gap_time_id = $gap_lst->get(phrase_types::TIME_ID)?->id();
        $t->assert($test_name, $gap_time_id, phrase_types::TIME_ID);

        $test_name = 'id_by_code_id returns zero if name is missing';
        $t->assert($test_name, $lst->id_by_name(phrase_types::CALC), 0);
        $test_name = 'add_obj_by_name can add objects without id';
        $typ_no_id = $t_typ->phrase_type();
        $typ_no_id->id = 0;
        $typ2_no_id = $t_typ->phrase_type_measure();
        $typ2_no_id->id = 0;
        $lst = new ListOfIdNamedCodeObjects();
        $lst->add_obj_by_code_id($typ_no_id, $msg);
        $lst->add_obj_by_code_id($typ2_no_id, $msg);
        $t->assert($test_name, 2, $lst->count());
        $test_name = 'add_obj_by_code_id does not add object with same code_id but without id';
        $lst->add_obj_by_code_id($typ2_no_id, $msg);
        $t->assert($test_name, 2, $lst->count());
        $test_name = 'add_obj_by_name does not add object with same name but without id';
        $lst->add_obj_by_name($typ2_no_id, $msg);
        $t->assert($test_name, 2, $lst->count());
        $test_name = 'add_obj_by_code_id does not add object with same code_id but without name and id';
        $typ2_no_id->name = '';
        $lst->add_obj_by_code_id($typ2_no_id, $msg);
        $t->assert($test_name, 2, $lst->count());
        $test_name = 'check that a type with a different code_id, but the same name cannot be added to the list';
        $typ2_no_id = $t_typ->phrase_type_measure();
        $typ2_no_id->id = 0;
        $typ2_no_id->code_id = 'new code_id';
        $lst->add_obj_by_code_id($typ2_no_id, $msg);
        $t->assert($test_name, 2, $lst->count());
        $test_name = 'check that a type with a different name, but the same code_id cannot be added to the list';
        $typ2_no_id = $t_typ->phrase_type_measure();
        $typ2_no_id->id = 0;
        $typ2_no_id->name = 'new name';
        $lst->add_obj_by_code_id($typ2_no_id, $msg);
        $t->assert($test_name, 2, $lst->count());
        $test_name = 'add_obj_by_code_id does add object with same name but without id if requested';
        $lst->add_obj_by_code_id($typ2_no_id, $msg, true);
        $t->assert($test_name, 3, $lst->count());
        $test_name = 'diff can remove all duplicates even if the id is missing';
        $del_lst = new ListOfIdNamedCodeObjects([$typ2_no_id]);
        $lst = $lst->diff_by_name($del_lst);
        $t->assert($test_name, $lst->names(), [phrase_types::NORMAL_NAME]);
        $test_name = 'unset by name can empty the list';
        $lst->unset_by_name(phrase_types::NORMAL_NAME);
        $t->assert_true($test_name, $lst->is_empty());
        $test_name = 'diff by code id removes the types with the same code id';
        $lst = new ListOfIdNamedCodeObjects([$t_typ->phrase_type(), $t_typ->phrase_type_measure(), $t_typ->phrase_type_time()]);
        $del_lst = new ListOfIdNamedCodeObjects([$t_typ->phrase_type_measure()]);
        $diff_lst = $lst->diff_by_code_id($del_lst);
        $t->assert($test_name, $diff_lst->code_ids(), [phrase_types::NORMAL, phrase_types::TIME]);
        $test_name = 'diff by code id with other code ids keeps all';
        $other_lst = new ListOfIdNamedCodeObjects([$t_typ->phrase_type_scaling()]);
        $diff_lst = $lst->diff_by_code_id($other_lst);
        $t->assert($test_name, $diff_lst->code_ids(), [phrase_types::NORMAL, phrase_types::MEASURE, phrase_types::TIME]);
        $test_name = 'unset by code id removes all types with the code id';
        $lst = new ListOfIdNamedCodeObjects([$t_typ->phrase_type(), $t_typ->phrase_type_measure(), $t_typ->phrase_type_measure()]);
        $lst->unset_by_code_id(phrase_types::MEASURE);
        $t->assert($test_name, $lst->code_ids(), [phrase_types::NORMAL]);
        $test_name = 'unset by a missing code id does not change the list';
        $unset = $lst->unset_by_code_id(phrase_types::CALC);
        $t->assert_false($test_name, $unset);
        $test_name = '... and keeps the type';
        $t->assert($test_name, $lst->code_ids(), [phrase_types::NORMAL]);

        // the id base classes are only reached through a concrete child, so each block maps
        // the api json of a test object and checks the id that the base class maps
        $t->subheader($ts . 'api mapper');
        $msg_be = new user_message($t->usr1);

        // db_object_seq_id: the id of a sandbox object is mapped and a json without id leaves it at zero
        $test_name = 'the seq id part of the mapper sets the id';
        $wrd_map = new word($t->usr1);
        $wrd_map->api_mapper($t_wrd->word()->api_json_array([], $msg_be), $msg_be);
        $t->assert($test_name, $wrd_map->id(), word_names::MATH_ID);
        $msg_be->reset();
        $test_name = '... and a json without the id leaves the id at zero';
        $wrd_map->api_mapper([json_fields::NAME => word_names::MATH], $msg_be);
        $t->assert($test_name, $wrd_map->id(), 0);
        $msg_be->reset();

        // db_id_object_non_sandbox: the id of a user is mapped and a json without id leaves it at zero
        $test_name = 'the non sandbox id part of the mapper sets the user id';
        $json_usr = new user();
        $json_usr->api_mapper([json_fields::ID => $t->usr1->id()], $msg_be);
        $t->assert($test_name, $json_usr->id(), $t->usr1->id());
        $msg_be->reset();
        $test_name = '... and a json without the id leaves the user id at zero';
        $json_usr = new user();
        $json_usr->api_mapper([json_fields::NAME => $t->usr1->name()], $msg_be);
        $t->assert($test_name, $json_usr->id(), 0);
        $msg_be->reset();

        // the id and list base classes are only reached through a concrete child, so each block
        // creates the api json of a test object and checks the field that the base class adds
        $t->subheader($ts . 'api json array');

        // db_object_seq_id: the id of a user
        $test_name = 'the seq id';
        $usr = new test_users()->user_filled_loaded($t);
        $vars = $usr->api_json_array([], $msg_be);
        $t->assert($test_name, $vars[json_fields::ID], users::TEST_USER_ID);
        $msg_be->reset();

        // negative: an object without db id sends the id zero
        $test_name = 'the seq id of an ip range without id';
        $ip_range = $t_ip->ip_range();
        $vars = $ip_range->api_json_array([], $msg_be);
        $t->assert($test_name, $vars[json_fields::ID], 0);
        $msg_be->reset();

        // list_db_read: the fields that are set are sent for each list entry
        $test_name = 'the list keeps a set field';
        $wrd_lst = $t_wrd->word_list();
        $vars = $wrd_lst->api_json_array([], $msg_be);
        $t->assert($test_name, $vars[0][json_fields::NAME], word_names::MATH);
        $msg_be->reset();

        // negative: an empty field e.g. the plural of a word without plural is not sent
        $test_name = 'the list drops an empty field';
        $wrd_lst = $t_wrd->word_list();
        $vars = $wrd_lst->api_json_array([], $msg_be);
        $first = $vars[0];
        $t->assert_key_not_exists($test_name, json_fields::PLURAL, $first);
        $msg_be->reset();

        // the type object base class is reached through a type without own export fields,
        // so each block checks the field that type_object exports only if it is set
        $t->subheader($ts . 'export');

        // type_object: the name is exported if set
        $test_name = 'export the type name';
        $typ = $t_typ->share_type();
        $exp = $typ->export_json($msg_be, [], false);
        $t->assert($test_name, $exp[json_fields::NAME], share_types::PUBLIC_NAME);
        $msg_be->reset();

        // negative: no name is exported if not set
        $test_name = 'export no type name';
        $typ = $t_typ->share_type();
        $typ->reset();
        $exp = $typ->export_json($msg_be, [], false);
        $t->assert_key_not_exists($test_name, json_fields::NAME, $exp);
        $msg_be->reset();

        // type_object: the code id is exported if set
        $test_name = 'export the type code id';
        $typ = $t_typ->share_type();
        $exp = $typ->export_json($msg_be, [], false);
        $t->assert($test_name, $exp[json_fields::CODE_ID], share_types::PUBLIC);
        $msg_be->reset();

        // negative: no code id is exported if not set
        $test_name = 'export no type code id';
        $typ = $t_typ->share_type();
        $typ->reset();
        $exp = $typ->export_json($msg_be, [], false);
        $t->assert_key_not_exists($test_name, json_fields::CODE_ID, $exp);
        $msg_be->reset();

        // type_object: the description is exported if set
        $test_name = 'export the type description';
        $typ = $t_typ->share_type();
        $exp = $typ->export_json($msg_be, [], false);
        $t->assert($test_name, $exp[json_fields::DESCRIPTION], share_types::PUBLIC_COM);
        $msg_be->reset();

        // negative: a type without description exports no description
        $test_name = 'export no type description';
        $typ = $t_typ->phrase_type();
        $exp = $typ->export_json($msg_be, [], false);
        $t->assert_key_not_exists($test_name, json_fields::DESCRIPTION, $exp);
        $msg_be->reset();

        // the lists of the settings that select what an export or an api message includes
        $t->subheader($ts . 'type list add');

        // an export type is added to the export type list
        $test_name = 'export type list adds a type';
        $exp_typ_lst = new export_type_list();
        $exp_typ_lst->add(export_type::IGNORE_FROM);
        $t->assert_true($test_name, $exp_typ_lst->ignore_from());

        // negative: an export type already in the list is not added again
        $test_name = 'export type list refuses a double type';
        $exp_typ_lst = new export_type_list([export_type::IGNORE_FROM]);
        $exp_typ_lst->add(export_type::IGNORE_FROM);
        $cnt = count($exp_typ_lst->lst);
        $t->assert($test_name, $cnt, 1);

        // the linked objects are exported as objects only if requested, e.g. the views of a view relation
        $test_name = 'export type list with the linked objects requests them';
        $exp_typ_lst = new export_type_list([export_type::INCL_LINKED]);
        $t->assert_true($test_name, $exp_typ_lst->incl_linked());
        // negative: another export type does not request the linked objects
        $test_name = '... but not a list without it';
        $exp_typ_lst = new export_type_list([export_type::IGNORE_FROM]);
        $t->assert_false($test_name, $exp_typ_lst->incl_linked());

        // an api type is added to the api type list
        $test_name = 'api type list adds a type';
        $api_typ_lst = new api_type_list();
        $api_typ_lst->add(api_types::INCL_PHRASES);
        $t->assert_true($test_name, $api_typ_lst->include_phrases());

        // negative: an api type already in the list is not added again
        $test_name = 'api type list refuses a double type';
        $api_typ_lst = new api_type_list([api_types::INCL_PHRASES]);
        $api_typ_lst->add(api_types::INCL_PHRASES);
        $cnt = count($api_typ_lst->lst);
        $t->assert($test_name, $cnt, 1);

        // the debug id of the id base classes is reached through a plain object
        // or a child without own debug id, so each block checks the id that the base class adds
        $t->subheader($ts . 'debug id');
        $t_obj = new test_objects($t);
        $t_usr = new test_users($t);

        // db_object: the debug id shows the database id
        $test_name = 'db object with id';
        $dbo = $t_obj->db_object();
        $dsp = $dbo->dsp_id();
        $id_txt = '=' . test_objects::TV_ID;
        $t->assert_text_contains($test_name, $dsp, $id_txt);

        // negative: an object without database id does not show the test id
        $test_name = 'db object without id';
        $dbo = $t_obj->db_object();
        $dbo->reset();
        $dsp = $dbo->dsp_id();
        $id_txt = '=' . test_objects::TV_ID;
        $t->assert_text_not_contains($test_name, $dsp, $id_txt);

        // db_object_seq_id: the debug id of a user session shows the database id
        $test_name = 'seq id object with id';
        $usr_log = $t_usr->user_log_open();
        $dsp = $usr_log->dsp_id();
        $id_txt = ' ' . test_users::TV_USER_LOG_ID . ')';
        $t->assert_text_contains($test_name, $dsp, $id_txt);

        // negative: a session that is not yet saved has no database id
        $test_name = 'seq id object without id';
        $usr_log = $t_usr->user_log();
        $dsp = $usr_log->dsp_id();
        $id_txt = ' ' . test_users::TV_USER_LOG_ID . ')';
        $t->assert_text_not_contains($test_name, $dsp, $id_txt);

        // db_object_multi: the debug id shows the database id
        $test_name = 'multi object with id';
        $dbo = $t_obj->db_object_multi();
        $dsp = $dbo->dsp_id();
        $id_txt = ' ' . test_objects::TV_ID . ')';
        $t->assert_text_contains($test_name, $dsp, $id_txt);

        // negative: a multi object without database id does not show the test id
        $test_name = 'multi object without id';
        $dbo = $t_obj->db_object_multi();
        $dbo->reset();
        $dsp = $dbo->dsp_id();
        $id_txt = ' ' . test_objects::TV_ID . ')';
        $t->assert_text_not_contains($test_name, $dsp, $id_txt);


        // the add of an object without id, which only a child list can do; the base list function is not
        // called, because it reports the missing overwrite as a program error to the system log (log_err)
        $t->subheader($ts . 'add by key');
        $msg->reset();
        $test_name = 'a word without id is added by its name';
        $wrd_lst = $t_wrd->word_list();
        $wrd_no_id = $t_wrd->word_2020();
        $wrd_no_id->id = 0;
        $added = $wrd_lst->add_by_key($wrd_no_id, false, $msg);
        $t->assert_true($test_name, $added);
        $test_name = 'a word without id and without name is not added';
        $wrd_no_key = $wrd_no_id->clone_reset(true);
        $added = $wrd_lst->add_by_key($wrd_no_key, false, $msg);
        $t->assert_false($test_name, $added);
        $msg->reset();

        // a text id object has no function that clears its modified flag yet, so it needs an update in each case
        $t->subheader($ts . 'text id object');
        $test_name = 'a new object needs a backend update';
        $text_obj = new TextIdObject();
        $needs_upd = $text_obj->needs_backend_update();
        $t->assert_true($test_name, $needs_upd);
        $test_name = '... and also after its id has been set';
        $text_obj->id = test_objects::TV_ID;
        $needs_upd = $text_obj->needs_backend_update();
        $t->assert_true($test_name, $needs_upd);

        // TODO Prio 2 add tests fpr CombineObject, Config, IdObject, ListOfIdObjects, MapObjects, TextIdObjects, Translator and Workflow


    }

}