<?php

/*

    test/php/unit_write/job_tests.php - write test BATCH JOBS to the database and check the results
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

namespace Zukunft\ZukunftCom\test\php\unit_write;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;
use Zukunft\ZukunftCom\test\php\const\paths as test_paths;

include_once paths::MODEL_SYSTEM . 'job_runner.php';
include_once paths::MODEL_SYSTEM . 'job_status_report.php';
include_once paths::SERVICE . 'config.php';
include_once paths::SHARED_TYPES . 'job_types.php';
include_once test_paths::UNIT . 'status_mail_tests.php';
include_once test_paths::UTILS . 'test_mail_sender.php';

use Zukunft\ZukunftCom\main\php\cfg\group\group;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\cfg\result\result;
use Zukunft\ZukunftCom\main\php\cfg\system\job;
use Zukunft\ZukunftCom\main\php\cfg\system\job_list;
use Zukunft\ZukunftCom\main\php\cfg\system\job_runner;
use Zukunft\ZukunftCom\main\php\cfg\system\job_status_report;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\service\config;
use Zukunft\ZukunftCom\main\php\shared\const\values;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\types\job_types;
use Zukunft\ZukunftCom\test\php\const\formula_names;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;
use Zukunft\ZukunftCom\test\php\create\test_db_load;
use Zukunft\ZukunftCom\test\php\unit\status_mail_tests;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;
use Zukunft\ZukunftCom\test\php\utils\test_mail_sender;

class job_write_tests
{
    // the stock price of LISP in portfolio_split_calculator.json and the one of the user; LISP is the first row of the
    // walk, so its walk target is 3.5 shares (35 % of 10) for every price, rounded to 4, and its deviation is
    // 4 - 3.5 = 0.5 times the price; LISN keeps its 9 shares, so its deviation is the one of LISP - 55000
    const float LISP_PRICE_STD = 117000;
    const float LISP_PRICE_USER = 120000;
    const float LISP_DEVIATION_STD = 58500;
    const float LISP_DEVIATION_USER = 60000;
    // the standard deviation of the later walk row SCHP (src/test/resources/unit/result/list.csv)
    const float SCHP_DEVIATION_STD = -115;
    const float LISN_DEVIATION_USER = 5000;
    // a group id of a phrase that does not exist, so no value has ever had it
    const int ROW_ID_MISSING = 32767;
    // the time of a status report that has been sent long ago
    const string REPORT_TIME_OLD = '2023-01-03T20:59:59+00:00';

    function run(test_cleanup $t): void
    {


        // init
        $t_db = new test_db_load($t);
        $msg = new user_message($t->usr1);

        // start the test section (ts)
        $ts = 'db write job ';
        $t->header($ts);

        // make sure that the test values are set independent of any previous database tests
        $t_db->test_value(array(
            words::CH,
            word_names::INHABITANTS,
            word_names::MIO,
            word_names::YEAR_2020
        ),
            values::CH_INHABITANTS_2020_IN_MIO);
        // the value without the time phrase that the job of this test links (see ex_time below)
        $t_db->test_value(array(
            words::CH,
            word_names::INHABITANTS,
            word_names::MIO
        ),
            values::CH_INHABITANTS_2020_IN_MIO);


        // prepare test adding a batch job via a list
        $phr_lst = new phrase_list($t->usr1);
        $phr_lst->load_by_names(array(words::CH, word_names::INHABITANTS, word_names::MIO, word_names::YEAR_2020), $msg);
        $phr_lst->ex_time($msg);
        $val = new value($t->usr1);
        $val->load_by_grp($phr_lst->get_grp_id($msg), $msg);
        $result = $val->number();
        $target = values::CH_INHABITANTS_2020_IN_MIO;
        $t->assert('job->value to link', $result, $target);

        // test adding a batch job
        $job = new job($t->usr1);
        $job->row_id = $val->id();
        $job->set_type(job_types::VALUE_UPDATE, $t->usr1);
        $result = $job->save($msg);
        if ($result > 0) {
            $target = $result;
        }
        $t->assert('job->add has number "' . $result . '"', $result, $target, $t::TIMEOUT_LIMIT_DB_MULTI);

    }

    function run_list(test_cleanup $t): void
    {
        $msg = new user_message();


        // init
        $t_db = new test_db_load($t);

        // start the test section (ts)
        $ts = 'db write job list ';
        $t->header($ts);

        // prepare test adding a batch job via a list
        $frm = $t_db->load_formula(formula_names::INCREASE);
        $phr_lst = new phrase_list($t->usr1);
        $phr_lst->load_by_names(array(words::CH, word_names::INHABITANTS, word_names::MIO, word_names::YEAR_2020), $msg);

        // test adding a batch job via a list
        $job_lst = new job_list($t->usr1);
        $calc_request = new job($t->usr1);
        $calc_request->frm = $frm;
        $calc_request->set_user($t->usr1);
        $calc_request->phr_lst = $phr_lst;
        $result = $job_lst->add($calc_request);
        // TODO Prio 2 review
        $target = '';
        if ($result->is_ok()) {
            $target = $result->get_last_message();
        }
        $t->assert('job->add has number "' . $result->get_last_message() . '"', $target, $result->get_last_message(), $t::TIMEOUT_LIMIT_DB_MULTI);

    }

    /**
     * the value update job of a user value calculates the chain of the walk again only for this user, and the job of
     * the standard value again removes the results of the user
     */
    function run_value_chain(test_cleanup $t): void
    {
        $t_db = new test_db_load($t);
        $msg = new user_message($t->usr2);

        $ts = 'db write job value chain ';
        $t->header($ts);

        $price_grp = $t_db->load_phrase_group([word_names::LISP, triple_names::STOCK_PRICE, words::CHF]);
        $lisp_dev_grp = $t_db->load_phrase_group([word_names::LISP, triple_names::CUMULATIVE_DEVIATION, triple_names::FIRST_CHILD_PORTFOLIO, words::CHF]);
        $lisn_dev_grp = $t_db->load_phrase_group([word_names::LISN, triple_names::CUMULATIVE_DEVIATION, triple_names::FIRST_CHILD_PORTFOLIO, words::CHF]);
        $schp_dev_grp = $t_db->load_phrase_group([word_names::SCHP, triple_names::CUMULATIVE_DEVIATION, triple_names::FIRST_CHILD_PORTFOLIO, words::CHF]);

        $test_name = 'the job of the stock price of LISP of the user runs without a message';
        $this->set_user_price($t, $price_grp, self::LISP_PRICE_USER, $msg);
        $job_text = $this->run_value_job($t, $price_grp, $msg);
        $t->assert($test_name, $job_text, '', $t::TIMEOUT_LIMIT_IMPORT);
        $test_name = '... and gives the user the deviation of LISP of the user price';
        $lisp_dev = $this->user_number($t->usr2, $lisp_dev_grp, $msg);
        $t->assert($test_name, $lisp_dev, self::LISP_DEVIATION_USER);
        $test_name = '... and the deviation of the follower row LISN';
        $lisn_dev = $this->user_number($t->usr2, $lisn_dev_grp, $msg);
        $t->assert($test_name, $lisn_dev, self::LISN_DEVIATION_USER);
        // negative: the other users keep the standard result
        $test_name = '... but not the other users';
        $std_dev = $this->user_number($t->usr1, $lisp_dev_grp, $msg);
        $t->assert($test_name, $std_dev, self::LISP_DEVIATION_STD);
        $test_name = '... and not the standard deviation of a later row';
        $schp_dev = $this->user_number($t->usr1, $schp_dev_grp, $msg);
        $t->assert($test_name, $schp_dev, self::SCHP_DEVIATION_STD);

        // the job of an import whose time is over after the first of its two values
        $test_name = 'a job of two values without time left calculates the first without a message';
        $job_id = $this->add_rows_job($t, $price_grp, $msg);
        $job = $this->load_job($t, $job_id, $msg);
        $row_ids = $job->row_ids;
        $job_text = $job->exe(microtime(true))->all_message_text();
        $t->assert($test_name, $job_text, '', $t::TIMEOUT_LIMIT_IMPORT);
        $test_name = '... and keeps the second for the next run';
        $job = $this->load_job($t, $job_id, $msg);
        $t->assert($test_name, $job->row_ids, array_slice($row_ids, 1));
        $test_name = '... so it has no end yet';
        $t->assert_true($test_name, $job->end_time === null);
        // negative: within the time nothing is left
        $test_name = '... but the next run calculates the second without a message';
        $job_text = $job->exe(microtime(true) + job_runner::RUN_BUDGET_SEC)->all_message_text();
        $t->assert($test_name, $job_text, '', $t::TIMEOUT_LIMIT_IMPORT);
        $test_name = '... and ends the job';
        $job = $this->load_job($t, $job_id, $msg);
        $t->assert_false($test_name, $job->end_time === null);
        $job->del($msg);

        // negative: an error of the first value is not lost if the second is calculated later
        $test_name = 'a job without time left reports that its first value does not exist';
        $job_id = $this->add_rows_job($t, $price_grp, $msg, self::ROW_ID_MISSING);
        $job = $this->load_job($t, $job_id, $msg);
        $job_text = $job->exe(microtime(true))->all_message_text();
        $t->assert_text_contains($test_name, $job_text, (string)self::ROW_ID_MISSING, $t::TIMEOUT_LIMIT_IMPORT);
        $test_name = '... and ends with this value';
        $t->assert_false($test_name, $job->has_rest);
        $t->assert($test_name, $job->row_ids, [self::ROW_ID_MISSING]);
        $test_name = '... because the second value has its own job';
        $jobs = new job_list($t->usr2);
        $jobs->load_by_user($msg);
        $rest_job = array_find($jobs->lst(), fn(job $usr_job) => $usr_job->id() > $job_id);
        $t->assert($test_name, $rest_job?->row_ids, array_slice($row_ids, 1));
        $rest_job?->del($msg);
        $job->del($msg);
        // negative: the results of the second value would be reported too if they had seen the error of the first
        $test_name = 'a job with time left reports only the missing first value and calculates the second';
        $job_id = $this->add_rows_job($t, $price_grp, $msg, self::ROW_ID_MISSING);
        $job = $this->load_job($t, $job_id, $msg);
        $all_text = $job->exe(microtime(true) + job_runner::RUN_BUDGET_SEC)->all_message_text();
        $t->assert($test_name, $all_text, $job_text, $t::TIMEOUT_LIMIT_IMPORT);
        $job->del($msg);
        $msg->reset();

        // the standard price of the user removes the user value, and its job the user results
        $test_name = 'the job of the standard price gives the user the standard deviation again';
        $this->set_user_price($t, $price_grp, self::LISP_PRICE_STD, $msg);
        $back_text = $this->run_value_job($t, $price_grp, $msg);
        $t->assert($test_name . ' without a message', $back_text, '', $t::TIMEOUT_LIMIT_IMPORT);
        $back_dev = $this->user_number($t->usr2, $lisp_dev_grp, $msg);
        $t->assert($test_name, $back_dev, self::LISP_DEVIATION_STD);
        $test_name = '... from the standard row, because the row of the user is removed';
        $back_res = new result($t->usr2);
        $back_res->load_by_grp($lisp_dev_grp, $msg);
        $has_user_row = $back_res->has_usr_cfg();
        $t->assert_false($test_name, $has_user_row);
        $test_name = '... and the standard deviation of a later row is the standard of before';
        $schp_back = $this->user_number($t->usr1, $schp_dev_grp, $msg);
        $t->assert($test_name, $schp_back, self::SCHP_DEVIATION_STD);
        $msg->reset();
    }

    /**
     * the daily status report is sent once per day, and a report that the mail server refuses stays due
     * no mail is sent, because the sender of the test only keeps the subjects
     *
     * @param test_cleanup $t the test env
     */
    function run_status_report(test_cleanup $t): void
    {
        global $db_con;
        $msg = new user_message(user::system()); // the job runner runs the report as the system user

        $ts = 'db write job status report ';
        $t->header($ts);
        $conf = new config();
        $last_report = (string)$conf->get_db(config::LAST_STATUS_REPORT, $db_con, $msg);
        $last_try = (string)$conf->get_db(config::LAST_REPORT_TRY, $db_con, $msg);
        $snd = new test_mail_sender();
        $snd->accepted = false;
        $job = new job_status_report($snd, status_mail_tests::MAIL_TO);

        $test_name = 'a report that the mail server refuses is not sent';
        $conf->set(config::LAST_STATUS_REPORT, self::REPORT_TIME_OLD, $db_con, $msg);
        $conf->set(config::LAST_REPORT_TRY, self::REPORT_TIME_OLD, $db_con, $msg);
        // with the consistency check of the database
        $t->assert($test_name, $job->execute($msg), 0, $t::TIMEOUT_LIMIT_IMPORT);
        $test_name = '... but reported';
        $t->assert_false($test_name, $msg->is_ok());
        $msg->reset();
        $test_name = '... and does not change the time of the last report';
        $sent = $conf->get_db(config::LAST_STATUS_REPORT, $db_con, $msg);
        $t->assert($test_name, $sent, self::REPORT_TIME_OLD, $t::TIMEOUT_LIMIT_DB);
        $snd->accepted = true;
        $test_name = '... and is not tried again within an hour';
        $t->assert($test_name, $job->execute($msg), 0, $t::TIMEOUT_LIMIT_DB);
        $test_name = '... but after an hour';
        $conf->set(config::LAST_REPORT_TRY, self::REPORT_TIME_OLD, $db_con, $msg);
        $t->assert($test_name, $job->execute($msg), 1, $t::TIMEOUT_LIMIT_IMPORT);
        $test_name = 'a second report at the same day is not sent';
        $conf->set(config::LAST_REPORT_TRY, self::REPORT_TIME_OLD, $db_con, $msg);
        $t->assert($test_name, $job->execute($msg), 0, $t::TIMEOUT_LIMIT_DB);
        // negative: e.g. a dev pod whose .env has still the smtp host of .env.example
        $test_name = 'without a mail server a report that is due is not sent';
        $conf->set(config::LAST_STATUS_REPORT, self::REPORT_TIME_OLD, $db_con, $msg);
        $snd->server = false;
        $t->assert($test_name, $job->execute($msg), 0, $t::TIMEOUT_LIMIT_DB);
        $test_name = '... and is not seen as a try';
        $try = $conf->get_db(config::LAST_REPORT_TRY, $db_con, $msg);
        $t->assert($test_name, $try, self::REPORT_TIME_OLD, $t::TIMEOUT_LIMIT_DB);
        $test_name = 'the mail server got the refused and the accepted report';
        $t->assert($test_name, count($snd->subjects), 2);
        $test_name = 'without a problem';
        $t->assert_msg($test_name, $msg);

        // the job runner of this pod sends its next report as planned
        $conf->set(config::LAST_STATUS_REPORT, $last_report, $db_con, $msg);
        $conf->set(config::LAST_REPORT_TRY, $last_try, $db_con, $msg);
    }

    /**
     * @param test_cleanup $t the test env with the user
     * @param group $price_grp the group of the stock price of LISP
     * @param float $price the price of the user, the standard price removes the user value
     * @param user_message $msg to report a problem of the save
     */
    private function set_user_price(test_cleanup $t, group $price_grp, float $price, user_message $msg): void
    {
        $price_val = new value($t->usr2);
        $price_val->load_by_grp($price_grp, $msg);
        $price_val->set_number($price);
        $price_val->save($msg);
    }

    /**
     * add a value update job for the price as the user and execute it as the job runner does: loaded by its id
     *
     * @param test_cleanup $t the test env with the user
     * @param group $price_grp the group of the changed price
     * @param user_message $msg to report a problem of the save
     * @return string the messages of the job, empty if it has run without a problem
     */
    private function run_value_job(test_cleanup $t, group $price_grp, user_message $msg): string
    {
        $price_val = new value($t->usr2);
        $price_val->load_by_grp($price_grp, $msg);
        $job = new job($t->usr2);
        $job->set_type(job_types::VALUE_UPDATE, $t->usr2);
        $job->row_id = $price_val->id();
        $job->save($msg);
        $job_db = $this->load_job($t, $job->id(), $msg);
        $job_msg = $job_db->exe();
        $result = $job_msg->all_message_text();
        // a job row carries no user history (job::del)
        $job_db->del($msg);
        return $result;
    }

    /**
     * add a value update job like the one of an import (value_list::save_recalc_job), but with twice the same value
     *
     * @param test_cleanup $t the test env with the user
     * @param group $price_grp the group of the value
     * @param user_message $msg to report a problem of the save
     * @param int|null $first_id the row id that replaces the first value, null for twice the same value
     * @return int the database id of the job
     */
    private function add_rows_job(test_cleanup $t, group $price_grp, user_message $msg, ?int $first_id = null): int
    {
        $price_val = new value($t->usr2);
        $price_val->load_by_grp($price_grp, $msg);
        $job = new job($t->usr2);
        $job->set_type(job_types::VALUE_UPDATE, $t->usr2);
        $job->row_ids = [$first_id ?? $price_val->id(), $price_val->id()];
        $job->save($msg);
        return $job->id();
    }

    /**
     * @param test_cleanup $t the test env with the user
     * @param int $job_id the database id of the job
     * @param user_message $msg to report a problem of the load
     * @return job the job as the job runner loads it
     */
    private function load_job(test_cleanup $t, int $job_id, user_message $msg): job
    {
        $job = new job($t->usr2);
        $job->load_by_id($job_id, $msg);
        return $job;
    }

    /**
     * @param user $usr the user whose number is read
     * @param group $grp the group of the result
     * @param user_message $msg to report a problem of the load
     * @return float|null the number of the result for the user
     */
    private function user_number(user $usr, group $grp, user_message $msg): ?float
    {
        $res = new result($usr);
        $res->load_by_grp($grp, $msg);
        return $res->number();
    }

}