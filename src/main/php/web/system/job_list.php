<?php

/*

    web/system/job_list.php - the display extension of the system error log api object
    -----------------------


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

namespace Zukunft\ZukunftCom\main\php\web\system;

use Zukunft\ZukunftCom\main\php\web\const\paths as html_paths;

include_once html_paths::SANDBOX . 'ListBase.php';
include_once html_paths::HTML . 'html_base.php';
include_once html_paths::HTML . 'styles.php';
include_once html_paths::SANDBOX . 'ListBase.php';
include_once html_paths::SYSTEM . 'job.php';
include_once html_paths::USER . 'user_message.php';
include_once html_paths::HTML . 'rest_call.php';
include_once html_paths::SHARED . 'json_fields.php';
include_once html_paths::SHARED . 'url_var.php';
include_once html_paths::SHARED_CONST . 'def.php';
include_once html_paths::SHARED_CONST . 'triples.php';
include_once html_paths::SHARED_CONST . 'words.php';
include_once html_paths::SHARED_ENUM . 'messages.php';
include_once html_paths::SHARED_HELPER . 'Config.php';

use Zukunft\ZukunftCom\main\php\shared\const\def;
use Zukunft\ZukunftCom\main\php\shared\const\triples;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\helper\Config as shared_config;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\html\rest_call;
use Zukunft\ZukunftCom\main\php\web\sandbox\ListBase;
use Zukunft\ZukunftCom\main\php\web\html\styles;
use Zukunft\ZukunftCom\main\php\web\user\user_message;

class job_list extends ListBase
{

    /*
     * set and get
     */

    /**
     * set the vars of these list display objects bases on the api json array
     * TODO Prio 2 can be moved to list_dsp as soon as all list api message include the header
     * @param array $json_array an api list json message
     * @return user_message ok or a warning e.g. if the server version does not match
     */
    function api_mapper(array $json_array): user_message
    {
        // TODO Prio 3 activate
        //$ctrl = new controller();
        //$json_array = $ctrl->check_api_msg($json_array, controller::API_BODY_SYS_LOG);
        return parent::api_mapper_list($json_array, new job());
    }


    /*
     * load
     */

    /**
     * load the jobs of the requesting user via the api
     * @param user_message $msg to report a problem of the api call
     * @return bool true if at least one job has been found
     */
    function load_by_user(user_message $msg): bool
    {
        $rest = new rest_call();
        $json_body = $rest->api_get(self::class, $this->user_data($msg), $msg);
        return $this->api_load($json_body, $msg);
    }

    /**
     * load the jobs of all users via the api, which refuses the request of a user who is not an admin
     * @param user_message $msg to report a problem of the api call e.g. that only an admin can see all jobs
     * @return bool true if at least one job has been found
     */
    function load_all(user_message $msg): bool
    {
        $rest = new rest_call();
        $data = $this->user_data($msg);
        $data[url_var::JOB_LIST_ALL] = url_var::TRUE;
        $json_body = $rest->api_get(self::class, $data, $msg);
        return $this->api_load($json_body, $msg);
    }

    /**
     * @param user_message $msg with the requesting user
     * @return array the api request data with the requesting user, for whom the backend loads the jobs
     */
    private function user_data(user_message $msg): array
    {
        $data = [];
        if ($msg->usr != null) {
            $data[url_var::USER] = $msg->usr->id();
        }
        return $data;
    }

    /**
     * @param array $json_body the api answer with the jobs or the message why the jobs are not sent
     * @param user_message $msg to report the api message
     * @return bool true if at least one job has been found
     */
    private function api_load(array $json_body, user_message $msg): bool
    {
        if (array_key_exists(json_fields::MSG, $json_body)) {
            $msg->add(msg_id::API_MESSAGE, [msg_id::VAR_JSON_TEXT => $json_body[json_fields::MSG]]);
        } else {
            $msg->merge($this->api_mapper($json_body));
        }
        return !$this->is_empty();
    }


    /*
     * display
     */

    /**
     * @return string with a table of the batch job entries for users
     */
    function display(): string
    {
        $html = new html_base();
        $result = '';
        foreach ($this->lst() as $job) {
            if ($result == '') {
                $result .= $job->header();
            }
            $result .= $html->tr($job->display());
        }
        return $html->tbl($result);
    }

    /**
     * @param bool $is_admin true if the requesting user is an admin, who can also upgrade a job
     * @param int $msk_id the id of the shown view, so that a job button returns to this view
     * @return string with a table of the jobs with the pending jobs on top and the buttons to change an open job
     */
    function display_with_actions(bool $is_admin, int $msk_id): string
    {
        return $this->table_with_actions($this->pending_first(), $is_admin, $msk_id);
    }

    /**
     * the job dashboard of a user: the active jobs in the order of their start and below the last ended jobs
     *
     * @param bool $is_admin true if the requesting user is an admin, who can also upgrade a job
     * @param int $msk_id the id of the shown view, so that a job button returns to this view
     * @param int $ended_limit the number of ended jobs shown below the active jobs e.g. by ended_limit()
     * @return string with a table of the jobs of dashboard() and the buttons to change an active job
     */
    function display_dashboard(bool $is_admin, int $msk_id, int $ended_limit): string
    {
        return $this->table_with_actions($this->dashboard($ended_limit), $is_admin, $msk_id);
    }

    /**
     * @param array $jobs the jobs in the order of the table rows
     * @param bool $is_admin true if the requesting user is an admin, who can also upgrade a job
     * @param int $msk_id the id of the shown view, so that a job button returns to this view
     * @return string with a table of the given jobs and the buttons to change an open job or the hint that there is
     *                no job
     */
    private function table_with_actions(array $jobs, bool $is_admin, int $msk_id): string
    {
        global $mtr;
        $html = new html_base();
        $rows = '';
        foreach ($jobs as $job) {
            $rows .= $html->tr($job->display_with_actions($is_admin, $msk_id));
        }
        if ($rows == '') {
            $rows = $html->tr($html->td($mtr->txt(msg_id::INFO_NO_JOBS)));
        }
        return $html->tbl(new job()->header(true) . $rows);
    }

    /**
     * @param int $ended_limit the number of ended jobs below the active jobs
     * @return array the active jobs in the order of their start and below them the given number of the last ended
     *               jobs, the last ended job first
     */
    function dashboard(int $ended_limit): array
    {
        return [...$this->active_by_start(), ...$this->ended_newest($ended_limit)];
    }

    /**
     * @return array the jobs that have not yet ended: the running jobs by their start time and below them the
     *               waiting jobs by their request time, because they start after the running jobs
     */
    function active_by_start(): array
    {
        $jobs = array_values(array_filter($this->lst(), fn(job $job) => $job->is_open()));
        usort($jobs, fn(job $a, job $b) => $this->start_key($a) <=> $this->start_key($b));
        return $jobs;
    }

    /**
     * @param job $job an active job
     * @return array the sort key of the job: a running job before a waiting job, then the time of the start or of
     *               the request, then the id so that the order is the same with every load
     */
    private function start_key(job $job): array
    {
        $is_waiting = ($job->start_time() === null);
        $time = $job->start_time();
        if ($is_waiting) {
            $time = $job->request_time();
        }
        return [$is_waiting, $time, $job->id()];
    }

    /**
     * @param int $limit the number of ended jobs to return
     * @return array the jobs that have ended, the last ended job first
     */
    function ended_newest(int $limit): array
    {
        $jobs = array_values(array_filter($this->lst(), fn(job $job) => !$job->is_open()));
        usort($jobs, fn(job $a, job $b) => [$b->end_time(), $b->id()] <=> [$a->end_time(), $a->id()]);
        return array_slice($jobs, 0, max($limit, 0));
    }

    /**
     * @param user_message $msg to report a problem of the config lookup
     * @return int the number of the last ended jobs on the job dashboard of a user, which is the number of the
     *             initial entries of a list (config.yaml user > frontend > lists > limit > name list)
     */
    static function ended_limit(user_message $msg): int
    {
        global $ui_sys;
        $limit = shared_config::LIMIT_NAME_LIST;
        if ($ui_sys?->cfg !== null) {
            $limit = (int)$ui_sys->cfg->get_by(
                [triples::NAME_LIST, words::LIMIT, words::LISTS, words::FRONTEND, words::USER],
                $msg, shared_config::LIMIT_NAME_LIST);
        }
        return $limit;
    }

    /**
     * @return array the jobs with the open jobs on top and within each group the newest request first
     */
    function pending_first(): array
    {
        $jobs = $this->lst();
        usort($jobs, fn(job $a, job $b) => [$b->is_open(), $b->request_time(), $b->id()]
            <=> [$a->is_open(), $a->request_time(), $a->id()]);
        return $jobs;
    }

    /**
     * @return array the jobs that have not yet ended with the longest waiting job first
     */
    function open_oldest_first(): array
    {
        $jobs = array_values(array_filter($this->lst(), fn(job $job) => $job->is_open()));
        usort($jobs, fn(job $a, job $b) => [$a->request_time(), $a->id()] <=> [$b->request_time(), $b->id()]);
        return $jobs;
    }

    /**
     * @param user_message $msg to report a problem of the config lookup
     * @return int the seconds an open job may wait before it is critical (config.yaml system > job > max delay)
     */
    static function max_delay(user_message $msg): int
    {
        global $ui_sys;
        $limit = def::FALLBACK_JOB_MAX_DELAY;
        if ($ui_sys?->cfg !== null) {
            $limit = (int)$ui_sys->cfg->get_by([triples::MAX_DELAY, words::JOB], $msg, def::FALLBACK_JOB_MAX_DELAY);
        }
        return $limit;
    }

    /*
     * to review
     */

    /**
     * show all batch_jobs of the list as table row (ex display)
     * @param array $url_arr the url vars of the calling page for the back link
     * @return string the html code with all batch_jobs of the list
     */
    function tbl(array $url_arr = []): string
    {
        $html = new html_base();
        $cols = '';
        // TODO Prio 2 check if and why the next line makes sense
        // $cols = $html->td('');
        foreach ($this->lst() as $job) {
            $lnk = $job->display_linked($url_arr);
            $cols .= $html->td($lnk);
        }
        return $html->tbl($html->tr($cols), styles::STYLE_BORDERLESS);
    }


}
