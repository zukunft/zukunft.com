<?php

/*

    model/import/import.php - import data - take a object from a json, yaml or XML message and trigger the object saves
    -----------------------

    $imp is the suggested var name

    if the user is an admin the import can force to set the standard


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

namespace Zukunft\ZukunftCom\main\php\cfg\import;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;

include_once paths::MODEL_CONST . 'def.php';
include_once paths::MODEL_COMPONENT . 'component.php';
include_once paths::MODEL_HELPER . 'data_object.php';
include_once paths::MODEL_FORMULA . 'formula.php';
include_once paths::MODEL_FORMULA . 'formula_list.php';
include_once paths::MODEL_RESULT . 'result.php';
include_once paths::MODEL_RESULT . 'result_list.php';
include_once paths::MODEL_SYSTEM . 'ip_range.php';
include_once paths::MODEL_SYSTEM . 'session.php';
include_once paths::MODEL_PHRASE . 'phrase_list.php';
include_once paths::MODEL_REF . 'ref.php';
include_once paths::MODEL_REF . 'source.php';
include_once paths::MODEL_RESULT . 'result.php';
include_once paths::MODEL_RESULT . 'result_list.php';
include_once paths::MODEL_WORD . 'word.php';
include_once paths::MODEL_WORD . 'triple.php';
include_once paths::MODEL_USER . 'user.php';
include_once paths::MODEL_USER . 'user_message.php';
include_once paths::MODEL_IMPORT . 'json_key_scan.php';
include_once paths::MODEL_VALUE . 'value.php';
include_once paths::MODEL_VALUE . 'value_base.php';
include_once paths::MODEL_VALUE . 'value_text.php';
include_once paths::MODEL_VALUE . 'value_list.php';
include_once paths::MODEL_VERB . 'verb.php';
include_once paths::MODEL_VIEW . 'view.php';
include_once paths::MODEL_VIEW . 'view_list.php';
include_once paths::MODEL_VIEW . 'view_relation.php';
include_once paths::MODEL_HELPER . 'data_object.php';
include_once paths::MODEL_HELPER . 'db_cache.php';
include_once paths::MODEL_HELPER . 'db_cache_page.php';
include_once paths::SHARED_CONST . 'def.php';
include_once paths::SHARED_CONST . 'files.php';
include_once paths::SHARED_CONST . 'rest_ctrl.php';
include_once paths::SHARED_CONST . 'triples.php';
include_once paths::SHARED_TYPES . 'system_time_type.php';
include_once paths::SHARED_TYPES . 'verbs.php';
include_once paths::SHARED_CONST . 'words.php';
include_once paths::SHARED_ENUM . 'languages.php';
include_once paths::SHARED_ENUM . 'messages.php';
include_once paths::SHARED . 'json_fields.php';
include_once paths::SHARED . 'library.php';

use Zukunft\ZukunftCom\main\php\cfg\const\def;
use Zukunft\ZukunftCom\main\php\shared\const\def as def_shared;
use Zukunft\ZukunftCom\main\php\cfg\component\component;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_list;
use Zukunft\ZukunftCom\main\php\cfg\helper\data_object;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_cache;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_cache_page;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\cfg\ref\ref;
use Zukunft\ZukunftCom\main\php\cfg\ref\source;
use Zukunft\ZukunftCom\main\php\cfg\result\result;
use Zukunft\ZukunftCom\main\php\cfg\result\result_list;
use Zukunft\ZukunftCom\main\php\cfg\system\ip_range;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\cfg\value\value_base;
use Zukunft\ZukunftCom\main\php\cfg\value\value_list;
use Zukunft\ZukunftCom\main\php\cfg\value\value_text;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb;
use Zukunft\ZukunftCom\main\php\cfg\view\view;
use Zukunft\ZukunftCom\main\php\cfg\view\view_list;
use Zukunft\ZukunftCom\main\php\cfg\view\view_relation;
use Zukunft\ZukunftCom\main\php\cfg\word\triple;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\shared\const\files;
use Zukunft\ZukunftCom\main\php\shared\const\rest_ctrl;
use Zukunft\ZukunftCom\main\php\shared\const\triples;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\library;
use Zukunft\ZukunftCom\main\php\shared\types\system_time_type;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use WeakReference;

class import
{

    // import assumption
    const int IMPORT_VALIDATE_PCT_TIME = 10;

    // the maximal processing time of one import in seconds
    // longer than the default page request limit because a large import
    // needs more cpu time but a hanging import should still be stopped
    const int MAX_IMPORT_TIME_SEC = 3600;

    // the bytes speeds of config.yaml are in MB per second, but the file size is in bytes
    const int BYTES_PER_MB = 1000000;
    // an import that is expected to take longer writes the start and the end of each step,
    // so that a hang shows the step that has started but not ended e.g. of the XBRL fileset
    const float LONG_IMPORT_SEC = 30.0;

    // the config.yaml name of the store speed of the objects of a section of the import json,
    // so that the time of a direct import is estimated by the number of objects and not by the
    // file size e.g. a view with its component links takes much longer than a word;
    // null for a section without a configured speed and a section that is not listed has no objects to store
    const array SAVE_SPEED_NAMES = [
        json_fields::WORDS => words::WORDS,
        json_fields::WORD_LIST => words::WORDS,
        json_fields::LIST_VERBS => null,
        json_fields::TRIPLES => words::TRIPLES,
        json_fields::FORMULAS => words::FORMULAS,
        json_fields::SOURCES => words::SOURCES,
        json_fields::REFS => words::REFERENCES,
        json_fields::PHRASE_VALUES => words::VALUES,
        json_fields::VALUES => words::VALUES,
        json_fields::VALUE_LIST => words::VALUES,
        json_fields::VIEWS => words::VIEWS,
        json_fields::COMPONENTS => words::COMPONENTS,
        json_fields::CALC_VALIDATION => words::RESULTS,
        json_fields::VIEW_VALIDATION => words::VIEWS,
        json_fields::IP_BLACKLIST => words::IP_RANGES,
    ];

    // the top level fields of a json that a user may send (fields_refused); not json_fields::REFS, which only the
    // direct import reads
    const array FIELDS = [
        json_fields::VERSION,
        json_fields::DATA_VERSION,
        json_fields::POD,
        json_fields::TIME,
        json_fields::SELECTION,
        json_fields::DESCRIPTION,
        json_fields::USER_NAME,
        json_fields::USERS,
        json_fields::LIST_VERBS,
        json_fields::WORDS,
        json_fields::WORD_LIST,
        json_fields::TRIPLES,
        json_fields::FORMULAS,
        json_fields::SOURCES,
        json_fields::REFERENCES,
        json_fields::PHRASE_VALUES,
        json_fields::VALUES,
        json_fields::VALUE_LIST,
        json_fields::VIEWS,
        json_fields::VIEW_RELATIONS,
        json_fields::COMPONENTS,
        json_fields::CALC_VALIDATION,
        json_fields::RESULTS,
        json_fields::VIEW_VALIDATION,
        json_fields::IP_BLACKLIST,
    ];

    // the user who wants to import data
    public ?user $usr = null;

    // true if an existing object field that is not empty must not be overwritten by the import
    // e.g. for the system data import only empty fields are filled up so that a user change is kept
    public bool $no_upd = false;

    // description of the import job
    // the message id of the job name that is translated on the fly inti the language of the frontend
    // so if the user changes the frontend language during a long import
    // the import status is also shown in the changed language
    public ?msg_id $msg_id = null;
    // the file, url or stream name of the data to import
    public string $file_name = '';
    // the name of the main import step executed at the moment
    public msg_id|string $main_step = '';
    // the name of the import step executed at the moment
    public msg_id|string $step = '';
    // the object class processed at the moment
    public string $class = '';
    // the number of objects processed in this step until now
    public string $processed = '';

    // execution times

    // the time when the import has been started
    public float $start_time;
    // the start time of the main step e.g. object creation
    public float $start_time_main_step = 0;
    // the start time of the sub step e.g. saving words in the database
    public float $start_time_step = 0;

    // the total expected time to finish this import based on the file size
    public float $est_time_total;
    // the expected time to read the file based on the file size
    public float $est_time_read;
    // the expected time for decoding based on the file size
    public float $est_time_decode;
    // the expected time for object creation based on the file size
    public float $est_time_create;
    // the expected time for database save based on the file size
    public float $est_time_store;
    // the expected time for the main step executing now
    public float $est_time_main_step;
    // the expected time for the step executing now
    public float $est_time_step = 0;

    // sum of the estimated time already done of main steps
    public float $done_time_main_step = 0;
    // sum of the estimated time already done of sub steps
    public float $done_time_step = 0;

    // the number of objects / bytes within a step
    public float $micro_steps = 0;

    // the adjusted expected time to finish this import
    public float $time_exp_act;

    // seq id for dummy import without db connection
    private int $seq_id = 0;


    // timestamp of the last message shown to the user
    public float $last_display_time;
    // the seconds between two messages, read once per import because display_due is called for each object
    private int|float|string|null $response_time = null;
    // the last step note that the throttle has skipped, shown by the note timer if the step is still
    // running after a second, so that the throttle never hides a step that hangs
    private string $pending_note = '';
    // the note of the step that runs at the moment and its start, repeated by the note timer with the
    // functions that run, so that a step that loops shows where it loops
    private string $running_note = '';
    private float $running_time = 0;
    // the import whose skipped note the timer shows, weak so that a freed import cancels its timer
    private static ?WeakReference $pending_imp = null;
    // the seconds after a skipped note until the timer shows it, an int because the timer counts seconds
    const int NOTE_TIMER_SEC = 1;
    // the seconds until the timer repeats the note of a step that is still running
    const int NOTE_REPEAT_SEC = 10;
    // the number of functions that the timer names, starting with the one that runs
    const int NOTE_TRACE_DEPTH = 6;
    // the frames of the timer itself at the start of the trace: the location function, the timer
    // function and the signal handler closure
    const int NOTE_TRACE_SKIP = 3;
    // the seconds of the php garbage collection since the last line from which the next line names it,
    // because during a collection no php code and no note timer runs, so a long one looks like a hang
    const float GC_NOTE_SEC = 1.0;
    // the garbage collection time and runs until the last line, to name only the part since then
    private float $gc_time_shown = 0;
    private int $gc_runs_shown = 0;

    // statistic data
    public ?int $users_done = 0;
    public ?int $users_failed = 0;
    public ?int $verbs_done = 0;
    public ?int $verbs_failed = 0;
    public ?int $words_done = 0;
    public ?int $words_failed = 0;
    public ?int $triples_done = 0;
    public ?int $triples_failed = 0;
    public ?int $formulas_done = 0;
    public ?int $formulas_failed = 0;
    public ?int $sources_done = 0;
    public ?int $sources_failed = 0;
    public ?int $refs_done = 0;
    public ?int $refs_failed = 0;
    public ?int $values_done = 0;
    public ?int $values_failed = 0;
    public ?int $list_values_done = 0;
    public ?int $list_values_failed = 0;
    public ?int $views_done = 0;
    public ?int $views_failed = 0;
    public ?int $components_done = 0;
    public ?int $components_failed = 0;
    public ?int $calc_validations_done = 0;
    public ?int $calc_validations_failed = 0;
    public ?int $view_validations_done = 0;
    public ?int $view_validations_failed = 0;
    public ?int $system_done = 0;
    public ?int $system_failed = 0;
    // the number of objects of the json of put_json by the change table of their type e.g. [words => 2],
    // which are all saved only if put_json returns true
    public array $counts = [];

    function __construct(string $file_name = '')
    {
        $this->start_time = microtime(true);
        $this->last_display_time = microtime(true);
        // the garbage collection counts for the whole process, so only the part of this import is named
        $this->gc_note();
        $this->msg_id = msg_id::IMPORT_JSON;
        if ($file_name != '') {
            $this->file_name = $file_name;
        }
        // set dummy value assuming that an import may last 3 seconds if no other estimates can be done
        $this->est_time_total = 3;
        $this->est_time_read = 0.05;
        $this->est_time_decode = 0.05;
        $this->est_time_create = 0.5;
        $this->est_time_store = 2.4;
        $this->time_exp_act = 3;
    }

    /**
     * stop the note timer, so that a finished import never shows its skipped step note
     */
    function __destruct()
    {
        $this->stop_note_timer();
    }


    /*
     * set and get
     */

    /*
     * use to apply the time of the parent process for continuous timestamp reporting
     */
    function set_start_time(float $tart_time): void
    {
        $this->start_time = $tart_time;
    }

    private function time_stamp(): string
    {
        global $sys;
        // the timestamp of the test / script log, so that, when the import is called from a test run, its lines
        // continue the runtime timestamp of the test instead of restarting at zero and count as a line of the log
        // e.g. for its progress; the internal time counting (progress and estimates) keeps $this->start_time
        if (isset($sys->log_txt)) {
            return $sys->log_txt->time_stamp();
        }
        return sprintf('%08.4f', microtime(true) - $this->start_time) . ' ';
    }


    /**
     * show the progress of an import process
     * @param int $processed the number of processed objects until now
     * @param float $per_sec the expected number of words that can be analysed per second
     * @param string $sample a sample text what is imported at the moment
     * @param bool $show if true the message of a long import is shown without the throttle
     * @param bool $stat if true the statistic of the import should be shown
     * @return void
     */
    function display_progress(
        int    $processed = 0,
        float  $per_sec = 0,
        string $sample = '',
        bool   $show = false,
        bool   $stat = false
    ): void
    {
        global $mtr;

        $lib = new library();

        // fix the time
        $check_time = microtime(true);
        // a forced line only for a long import, so that the many short imports of a test run write at most one line
        // per response time target
        $due = $this->display_due($check_time, ($show and $this->is_long()));

        // calc the time statistics
        $total_time = 0;
        $processed_per_sec = 0;
        if ($stat or $due) {
            $total_time = $check_time - $this->start_time;
            $step_time = $check_time - $this->start_time_step;
            if ($step_time > 0) {
                $processed_per_sec = $processed / $step_time;
            }

            // update the remaining time to avoid reporting too low eta
            $time_exp_adj = $this->calc_total_time($check_time, $processed);

            $this->time_exp_act = $time_exp_adj;
        }


        // create or update the text message parts
        $name = '';
        $progress = '';
        $times = '';
        $part = '';
        $speed = '';
        if ($stat or $due) {
            $name = $mtr->txt($this->msg_id) . ' ' . basename($this->file_name);
            if (!is_string($this->step)) {
                $step = ' ' . $this->step->text();
            } else {
                $step = ' ' . $this->step;
            }
            if ($this->class == import_file::FILE) {
                $class = $this->class;
                $part = ' ' . $class . $step;
            } else {
                $class = $lib->class_to_table($this->class);
                $part = ' ' . $step . ' ' . $processed . ' ' . $class;
            }
            $times = ' ' . round($total_time, 3) . 's / ' . round($this->time_exp_act, 3) . 's';
            $final_time = ' ' . round($total_time, 3) . 's ' . $this->time_exp_act;
            if ($total_time > 0.001) {
                $progress = ' ' . round($total_time / $this->time_exp_act * 100, 1) . '%';
            }
            if ($this->class == import_file::FILE or $this->step == msg_id::DECODED) {
                $speed = ' (' . round($processed_per_sec / 1000000, 1) . ' MB per sec';
            } else {
                $speed = ' (' . round($processed_per_sec, 1) . ' ' . $class . ' per sec';
            }
            if ($per_sec > 0) {
                $speed .= ' vs. ' . $per_sec . ')';
            } else {
                $speed .= ')';
            }
        }
        if ($sample != '') {
            $sample = ' ' . $mtr->txt(msg_id::EXAMPLE_SHORT) . ' ' . $sample;
        }

        if ($stat) {
            echo $this->time_stamp() . $name . $final_time . $step . $speed . "\n";
        } elseif ($due) {
            //echo '<br><br>import' . $progress . ' done<br>';
            echo $this->time_stamp() . $name . $progress . $times . $part . $speed . $sample . $this->gc_note() . "\n";
            $this->last_display_time = microtime(true);
        }
        if ($stat) {
            // the statistic is the end of the import, so the timer has nothing to repeat anymore
            $this->end_notes();
        } elseif ($due) {
            // a shown line tells where the import is, so a skipped note before it is no longer needed,
            // but the step is still running, so the timer repeats its note if no newer line follows
            $this->pending_note = '';
            $this->start_note_timer(self::NOTE_REPEAT_SEC);
        }
    }

    /**
     * the throttle of the progress messages: a message is due only if the last message has been
     * shown longer ago than the response time target of config.yaml e.g. one second
     *
     * @param float $check_time the timestamp of the check e.g. microtime(true)
     * @param bool $forced true to show the message without the throttle e.g. the real speed of a section of a long import
     * @return bool true if the next progress message should be shown
     */
    private function display_due(float $check_time, bool $forced = false): bool
    {
        global $cfg;
        $this->response_time ??= $cfg->get_by([triples::RESPONSE_TIME, words::TARGET, words::FRONTEND, words::BEHAVIOUR],
            def_shared::FALLBACK_RESPONSE_TIME_TARGET);
        return self::progress_due($check_time - $this->last_display_time, (float)$this->response_time, $forced);
    }

    /**
     * @param float $since_last the seconds since the last message of the import
     * @param float $after_sec the response time target of config.yaml
     * @param bool $forced true to show the message without the throttle
     * @return bool true if the next progress message should be shown
     */
    static function progress_due(float $since_last, float $after_sec, bool $forced): bool
    {
        return ($forced or $since_last > $after_sec);
    }

    /**
     * drop a zukunft.com yaml object to the database
     *
     * @param string $yaml_str the zukunft.com YAML message to import as a string
     * @return user_message the result of the import
     */
    function put_yaml(string $yaml_str): user_message
    {
        global $cfg;
        global $sys;

        // the work of the import itself; the database steps are counted in their own sections
        $sys->times->switch(system_time_type::IMPORT);

        // get the relevant config values
        $decode_per_sec = $cfg->get_by([words::DECODE, triples::BYTES_PER_SECOND, triples::EXPECTED_TIME, words::IMPORT], def::FALLBACK_IMPORT_BYTE_PER_SEC);
        $store_per_sec = $cfg->get_by([triples::OBJECT_STORING, triples::BYTES_PER_SECOND, triples::EXPECTED_TIME, words::IMPORT], def::FALLBACK_IMPORT_BYTE_PER_SEC);

        // the message of this import carries the user who has requested the import,
        // so the save path knows who is changing the data (docs/llm/state-and-messages.md)
        $msg = new user_message($this->usr);

        // parse the yaml
        $size = strlen($yaml_str);
        $this->step_main_start(msg_id::READ, $this->est_time_decode);
        $this->step_start(msg_id::DECODED, words::BYTE);
        $yaml_array = yaml_parse($yaml_str);
        $this->step_end($size, $decode_per_sec);
        $this->step_main_end();

        if ($yaml_array == null) {
            if ($yaml_str != '') {
                $msg->add(msg_id::YAML_DECODE_FAILED, [msg_id::VAR_JSON_TEXT => $yaml_str]);
            } else {
                $msg->add_id(msg_id::YAML_STRING_EMPTY);
            }
        } else {

            // analyse the import file
            $this->step_main_start(msg_id::COUNT, $this->est_time_create);
            $dto = $this->get_data_object_yaml($yaml_array, $msg);
            // a yaml key only names a triple, so an existing triple keeps its link
            $dto->triple_list()->set_links_by_db_name($msg);
            $this->step_main_end();

            // write to the database
            $this->step_main_start(msg_id::SAVE, $this->est_time_store);
            $dto->save($msg, $this);
            $msg->set_checksum($dto->value_list()->count());
            $this->step_main_end();
        }
        $sys->times->switch();
        return $msg;
    }

    /**
     * drop a zukunft.com json message object to the database
     * and check the consistency upfront
     *
     * @param string $json_str the zukunft.com JSON message to import as a string
     * @param user_message $msg to enrich with warnings, problems and solutions
     * @param bool $known_only true to refuse a json with a field that the import does not read e.g. of a user, who
     *                         would else not know that a part of the json is missing
     * @return bool true if the import has been finished without error
     */
    function put_json(
        string       $json_str,
        user_message $msg,
        bool         $known_only = false
    ): bool
    {
        global $cfg;
        global $sys;

        // allow a long but limited processing time
        // because a large import needs more cpu time than a single page request
        set_time_limit(self::MAX_IMPORT_TIME_SEC);

        // the work of the import itself; the database steps are counted in their own sections
        $sys->times->switch(system_time_type::IMPORT);

        // get the relevant config values
        $decode_per_sec = $cfg->get_by([
            words::DECODE,
            triples::BYTES_PER_SECOND,
            triples::EXPECTED_TIME, words::IMPORT], def::FALLBACK_IMPORT_BYTE_PER_SEC);
        $store_per_sec = $cfg->get_by([
            triples::OBJECT_STORING,
            triples::BYTES_PER_SECOND,
            triples::EXPECTED_TIME, words::IMPORT], def::FALLBACK_IMPORT_BYTE_PER_SEC);

        $size = strlen($json_str);
        $imp_msg = $this->import_message($msg);

        // read the import file
        $this->step_main_start(msg_id::READ, $this->est_time_decode);
        $this->step_start(msg_id::DECODED, words::BYTE);
        $json_array = json_decode($json_str, true);
        $this->step_end($size, $decode_per_sec);
        $this->step_main_end();

        if (!is_array($json_array)) {
            $imp_msg->add(msg_id::JSON_DECODE,
                [msg_id::VAR_JSON_TEXT => $json_str]);
        } elseif (!$known_only or !$this->fields_refused($json_array, $imp_msg)) {

            // analyse the import file
            $this->step_main_start(msg_id::COUNT, $this->est_time_create);
            $dto = $this->get_data_object($json_array, $imp_msg, $size);
            $this->step_main_end();

            // write to the database
            $this->step_main_start(msg_id::SAVE, $this->est_time_store);
            $dto->save($imp_msg, $this);
            $this->counts = $dto->counts_by_table();
            $this->step_main_end();

            // also after a problem, because the objects before the problem are saved
            $this->drop_cached_answers();
        }

        // show the import result
        $this->end($imp_msg, $size, $store_per_sec);
        $msg->merge($imp_msg);

        $sys->times->switch();
        return $msg->is_ok();
    }

    /**
     * the message of an import: a buffer in the default language, because the names of an import file are in the
     * default language and its translations are explicit, so an upload from a page with ?q=de must not compare the
     * file with the German texts; the message of the request keeps its language for the rest of the request
     *
     * @param user_message $msg the message of the request e.g. with the language of the page
     * @return user_message the buffer of the import, which the caller merges into $msg after the import
     */
    function import_message(user_message $msg): user_message
    {
        $imp_msg = $msg->clone_reset(); // a buffer in the default language, merged by the caller after the import
        $imp_msg->lan_id = languages::DEFAULT_ID;
        return $imp_msg;
    }

    /**
     * import the json file that a user has uploaded on the import view as the requesting user, like the put of
     * api/json, but only for a user who may import (put_permitted) and only a json file of this request within the
     * size limit
     *
     * @param array $upload the entry of the uploaded file as php gives it in $_FILES e.g. with the name, the size and the tmp name
     * @param bool $is_uploaded true if php has received the file with this request (is_uploaded_file of the entry point)
     * @param user_message $msg with the requesting user, who imports, and to report why the file is refused
     * @return bool true if the file has been imported; the number of objects per type is in $this->counts
     */
    function put_upload(array $upload, bool $is_uploaded, user_message $msg): bool
    {
        $result = false;
        if (!$this->upload_refused($upload, $is_uploaded, $msg)) {
            $this->file_name = $upload[rest_ctrl::UPLOAD_NAME];
            $json_str = file_get_contents($upload[rest_ctrl::UPLOAD_TMP_NAME]);
            if ($json_str === false) {
                $msg->add(msg_id::IMPORT_READ_ERROR, [
                    msg_id::VAR_FILE_TYPE => files::JSON,
                    msg_id::VAR_FILE_NAME => $this->file_name
                ]);
            } elseif (new json_key_scan()->has_unique_keys($this->file_name, $json_str, $msg)) {
                // the import writes its progress for the console, which is no part of the page
                ob_start();
                $result = $this->put_json($json_str, $msg, true);
                ob_end_clean();
            }
        }
        return $result;
    }

    /**
     * public, because it decides who may import a json by the api (api/json PUT), so it is unit tested
     * @param user_message $msg with the requesting user
     * @return bool true if the requesting user may import, which is the same right as for the upload of a file:
     *              every user who may change data, because the save refuses the users, the ip ranges and the verbs
     *              of a user who is no admin (user::import_permitted, ip_range::save, verb::save)
     */
    function put_permitted(user_message $msg): bool
    {
        return $this->put_refusal($msg) === null;
    }

    /**
     * public, because it decides if api/json PUT imports the json of the requesting user, so it is unit tested
     * @param user_message $msg with the requesting user and to name why the json is refused
     * @return bool true if the requesting user may not import (see put_permitted), which $msg explains
     */
    function put_refused(user_message $msg): bool
    {
        $reason = $this->put_refusal($msg);
        if ($reason !== null) {
            $msg->add($reason, []);
        }
        return $reason !== null;
    }

    /**
     * @param user_message $msg with the requesting user
     * @return msg_id|null why the requesting user may not import, null if the user may
     */
    private function put_refusal(user_message $msg): ?msg_id
    {
        $reason = null;
        if ($msg->usr === null or $msg->usr->id() <= 0) {
            // e.g. the ip of the request is blocked, which user::ip_check has added to $msg already
            $reason = msg_id::IMPORT_PUT_NO_USER;
        } elseif ($msg->usr->is_blocked()) {
            // e.g. the session of the login has expired, so the request is one of a user without login
            $reason = msg_id::CHANGE_BLOCKED_FOR_IP_USER;
        }
        return $reason;
    }

    /**
     * @param array $upload the entry of the uploaded file as php gives it in $_FILES
     * @param bool $is_uploaded true if php has received the file with this request
     * @param user_message $msg with the requesting user and to report why the file is refused
     * @return bool true if the file must not be imported, which $msg explains
     */
    private function upload_refused(array $upload, bool $is_uploaded, user_message $msg): bool
    {
        $file_name = $upload[rest_ctrl::UPLOAD_NAME] ?? '';
        $size = (int)($upload[rest_ctrl::UPLOAD_SIZE] ?? 0);
        $err = $upload['error'] ?? UPLOAD_ERR_OK;
        $limit_mb = $this->limit_mb();
        $is_json = str_ends_with(strtolower($file_name), files::JSON);
        $vars = [msg_id::VAR_FILE_NAME => $file_name];
        $refused = true;
        if (!$this->put_permitted($msg)) {
            $msg->add(msg_id::IMPORT_UPLOAD_NOT_PERMITTED, $vars);
        } elseif ($err === UPLOAD_ERR_INI_SIZE or $err === UPLOAD_ERR_FORM_SIZE) {
            $vars[msg_id::VAR_VALUE] = $size;
            $vars[msg_id::VAR_VALUE_CHK] = $limit_mb;
            $msg->add(msg_id::IMPORT_UPLOAD_TOO_BIG, $vars);
        } elseif ($err !== UPLOAD_ERR_OK) {
            $msg->add(msg_id::IMPORT_UPLOAD_MISSING, $vars);
        } elseif (!$is_uploaded) {
            $msg->add(msg_id::IMPORT_UPLOAD_MISSING, $vars);
        } elseif (!$is_json) {
            $msg->add(msg_id::IMPORT_UPLOAD_NO_JSON, $vars);
        } elseif ($size <= 0) {
            $msg->add(msg_id::IMPORT_UPLOAD_EMPTY, $vars);
        } elseif ($size > $this->limit_bytes($limit_mb)) {
            $vars[msg_id::VAR_VALUE] = $size;
            $vars[msg_id::VAR_VALUE_CHK] = $limit_mb;
            $msg->add(msg_id::IMPORT_UPLOAD_TOO_BIG, $vars);
        } else {
            $refused = false;
        }
        return $refused;
    }

    /**
     * @return float the import limit of this pod in MB, the same for an uploaded file and the json of api/json PUT
     */
    function limit_mb(): float
    {
        global $cfg;
        return (float)$cfg->get_by([triples::FILE_SIZE, words::LIMIT, words::IMPORT], def::FALLBACK_IMPORT_FILE_MB);
    }

    /**
     * @param float $limit_mb the import limit e.g. of limit_mb()
     * @return int the import limit in bytes e.g. to read not more of a request body than needed to refuse it
     */
    function limit_bytes(float $limit_mb): int
    {
        // round, because e.g. 0.3 * 1000000 is 299999.99999999994 as a float
        return (int)round($limit_mb * self::BYTES_PER_MB);
    }

    /**
     * public, because it decides if the json of api/json PUT is imported, so it is unit tested
     * @param string $json_str the json of the request body, read up to one byte more than the limit
     * @param float $limit_mb the import limit e.g. of limit_mb()
     * @param user_message $msg to report why the json is refused
     * @return bool true if the json must not be imported, which $msg explains
     */
    function body_refused(string $json_str, float $limit_mb, user_message $msg): bool
    {
        $refused = strlen($json_str) > $this->limit_bytes($limit_mb);
        if ($refused) {
            $msg->add(msg_id::IMPORT_BODY_TOO_BIG, [msg_id::VAR_VALUE_CHK => $limit_mb]);
        }
        return $refused;
    }

    /**
     * public, because it decides if the json of a user is imported, so it is unit tested
     * @param array $json_array the json that a user has sent as an array
     * @param user_message $msg to report each field that the import does not read
     * @return bool true if the json must not be imported, which $msg explains
     */
    function fields_refused(array $json_array, user_message $msg): bool
    {
        $unknown = array_diff(array_keys($json_array), self::FIELDS);
        foreach ($unknown as $key) {
            $msg->add(msg_id::IMPORT_UNKNOWN_ELEMENT, [msg_id::VAR_NAME => $key]);
        }
        return $unknown != [];
    }

    /**
     * remove the cached pages and api answers of all users, because an import changes the standard
     * data that every user sees; a failure is only logged, because a page that is cleared too late
     * is a stale page, not a lost import
     *
     * @return void
     */
    private function drop_cached_answers(): void
    {
        global $db_con;

        // the unit tests check the import messages without a database, so there is no cache to remove
        if ($db_con->is_open()) {
            $del_msg = new user_message(user::system()); // not reported, see above
            new db_cache_page()->del_data_answers($del_msg);
            if (!$del_msg->is_ok()) {
                log_warning('removing the cached pages after an import failed because ' . $del_msg->get_message());
            }
        }
    }

    /**
     * drop a zukunft.com json message direct to the database
     *
     * @param string $json_str the zukunft.com JSON message to import as a string
     * @param user_message $msg the result of the import
     * @return bool true if the import has been finished without error
     */
    function put_json_direct(
        string       $json_str,
        user_message $msg
    ): bool
    {
        global $sys;

        // the work of the import itself; the database steps are counted in their own sections
        $sys->times->switch(system_time_type::IMPORT);
        $imp_msg = $this->import_message($msg);
        $json_array = json_decode($json_str, true);
        if (!is_array($json_array)) {
            if ($json_str != '') {
                $imp_msg->add(msg_id::JSON_DECODE_FAILED, [msg_id::VAR_JSON_TEXT => $json_str]);
            } else {
                $imp_msg->add_id(msg_id::JSON_STRING_EMPTY);
            }
        } else {
            $this->put($json_array, $imp_msg);
            $this->drop_cached_answers();
        }
        $msg->merge($imp_msg);
        // no step runs anymore, so the note timer has nothing to show or to repeat
        $this->end_notes();
        $sys->times->switch();
        return $msg->is_ok();
    }

    /**
     * drop a zukunft.com json object to the database
     *
     * @param array $json_array the zukunft.com JSON message to import as an array
     * @param user_message $msg the result of the import
     * @return bool true if the import has been finished without error
     */
    public function put(
        array        $json_array,
        user_message $msg,
        ?data_object $dto = null
    ): bool
    {
        log_debug();
        $lib = new library();
        $this->last_display_time = microtime(true);

        if ($dto == null) {
            $dto = new data_object($msg->usr);
        }
        // without an import user set by the caller the requesting user of the message imports
        if ($this->usr == null) {
            $this->usr = $msg->usr;
        }

        // get the user first to allow user-specific validation
        $usr_import = null;
        foreach ($json_array as $key => $json_obj) {
            if ($usr_import == null) {
                if ($key == json_fields::USERS) {
                    foreach ($json_obj as $user) {
                        // TODO Prio 2 check if the constructor is always used
                        $usr_import = new user;
                        if ($usr_import->import_obj($user, $msg, null, null, $this->usr)) {
                            $this->users_done++;
                        } else {
                            $this->users_failed++;
                        }
                    }
                }
            }
        }
        // if no user is defined in the json to import use the requesting user from the message
        if ($usr_import == null) {
            $usr_import = $msg->usr;
        }

        // remember the usr_msg and view that should be validated after the import
        $res_to_validate = new result_list($usr_import);
        $frm_to_calc = new formula_list($usr_import);
        $dsp_to_validate = new view_list($usr_import);

        // the number of objects of each section is known before the first save, so the store time
        // replaces the estimate based on the file size, which is far off for e.g. the views
        $est_save = $this->est_time_put($json_array);
        $this->est_time_total = $this->done_time_main_step + $est_save;
        $this->step_main_start(msg_id::SAVE, $est_save);

        $pos = 0;
        foreach ($json_array as $key => $json_obj) {
            $this->display_progress();
            $pos++;
            // the objects of the section and the expected store time used by the step of the section
            $sec_cnt = is_array($json_obj) ? count($json_obj) : 0;
            $sec_per_sec = $this->save_per_sec($key);
            $sec_est = $this->est_time_save($key, $sec_cnt);
            if ($key == json_fields::VERSION) {
                if ($lib->prg_version_is_newer($json_obj)) {
                    $msg->add(msg_id::IMPORT_VERSION_NEWER, [
                        msg_id::VAR_VALUE => $json_obj,
                        msg_id::VAR_VALUE_CHK => def::PRG_VERSION
                    ]);
                }
            } elseif ($key == json_fields::DATA_VERSION) {
                // TODO Prio 2 remember the data version to detect if a pod has newer data
                // the data version is the version of the content of the file and not of the
                // format (see docs/llm/json_structure.md), so it is never checked against the
                // program version; it is accepted here, so that it is not an unknown element
            } elseif ($key == json_fields::POD) {
                // TODO Prio 2 set the source pod
                // the envelope of every import file (docs/llm/json_structure.md) is accepted like in message_check;
                // the gap is in docs/llm/pending_prio_2.md
                log_warning('import of pod details not yet implemented');
            } elseif ($key == json_fields::TIME) {
                // TODO Prio 2 set the time of the export
                log_warning('import of time not yet implemented');
            } elseif ($key == json_fields::SELECTION) {
                // TODO Prio 1 set the selection as context, because the warning is an open entry of the system log
                log_warning('import of selection not yet implemented');
            } elseif ($key == json_fields::DESCRIPTION) {
                // TODO Prio 2 remember the description for the log
                log_warning('import of description not yet implemented');
            } elseif ($key == json_fields::USER_NAME) {
                // TODO Prio 2 set the user that has created the export
                log_warning('import of a single user not yet implemented');
            } elseif ($key == json_fields::USERS) {
                // TODO Prio 2 import the users (but only by a user with the privileges)
                log_warning('import of users not yet implemented');
            } elseif ($key == json_fields::LIST_VERBS) {
                $this->step_start(msg_id::SAVE_LIST, verb::class, $sec_cnt, $sec_est);
                foreach ($json_obj as $verb) {
                    $vrb = new verb;
                    $vrb->set_user($msg->usr);
                    if ($vrb->import_obj($verb, $msg)) {
                        $this->verbs_done++;
                    } else {
                        $this->verbs_failed++;
                    }
                    $this->display_progress($this->verbs_done);
                    $pos++;
                }
            } elseif ($key == json_fields::WORDS) {
                $this->step_start(msg_id::SAVE_SINGLE, word::class, $sec_cnt, $sec_est);
                $has_preload_type = false;
                foreach ($json_obj as $json_wrd) {
                    $wrd = new word($this->usr);
                    if ($wrd->import_obj($json_wrd, $msg)) {
                        $this->words_done++;
                        $has_preload_type = $has_preload_type || $wrd->has_preload_type();
                    } else {
                        $this->words_failed++;
                    }
                    $this->display_progress($this->words_done);
                    $pos++;
                }
                // a unit or scaling word is part of the system phrases of the cached types api message
                if ($has_preload_type) {
                    // TODO Prio 2 is the system user actually needed here
                    new db_cache(user::system())->del_types($msg);
                }
            } elseif ($key == json_fields::WORD_LIST) {
                $this->step_start(msg_id::SAVE_LIST, word::class, $sec_cnt, $sec_est);
                // a list of just the word names without further parameter
                // phrase list because a word might also be a triple
                $phr_lst = new phrase_list($this->usr);
                // a buffer for the verdict of this step, because phrase_list::save returns
                // $msg->is_ok(), so a shared message would count an earlier error of the
                // request as a failure of this word list
                $lst_msg = new user_message($this->usr);
                if ($phr_lst->import_names($json_obj, $lst_msg)) {
                    $this->words_done++;
                } else {
                    $this->words_failed++;
                }
                $msg->merge($lst_msg);
                $this->display_progress($this->words_done);
                $pos++;
            } elseif ($key == json_fields::TRIPLES) {
                $this->step_start(msg_id::SAVE_SINGLE, triple::class, $sec_cnt, $sec_est);
                $has_preload_verb = false;
                foreach ($json_obj as $json_trp) {
                    $wrd_lnk = new triple($this->usr);
                    if ($wrd_lnk->import_obj($json_trp, $msg)) {
                        $this->triples_done++;
                        $has_preload_verb = $has_preload_verb || $wrd_lnk->has_preload_verb();
                    } else {
                        $this->triples_failed++;
                    }
                    $this->display_progress($this->triples_done);
                    $pos++;
                }
                // a symbol triple is part of the system phrases of the cached types api message
                if ($has_preload_verb) {
                    // TODO Prio 2 is the system user actually needed here
                    new db_cache(user::system())->del_types($msg);
                }
            } elseif ($key == json_fields::FORMULAS) {
                $this->step_start(msg_id::SAVE_SINGLE, formula::class, $sec_cnt, $sec_est);
                foreach ($json_obj as $json_frm) {
                    $frm = new formula($this->usr);
                    if ($frm->import_obj($json_frm, $msg)) {
                        $this->formulas_done++;
                        $frm_to_calc->add($frm);
                    } else {
                        $this->formulas_failed++;
                    }
                    $this->display_progress($this->formulas_done);
                    $pos++;
                }
            } elseif ($key == json_fields::SOURCES) {
                $this->step_start(msg_id::SAVE_SINGLE, source::class, $sec_cnt, $sec_est);
                foreach ($json_obj as $json_src) {
                    $src = new source($this->usr);
                    if ($src->import_obj($json_src, $msg)) {
                        $this->sources_done++;
                        $dto->source_list()->add($src);
                    } else {
                        $this->sources_failed++;
                    }
                    $this->display_progress($this->sources_done);
                    $pos++;
                }
            } elseif ($key == json_fields::REFS) {
                $this->step_start(msg_id::SAVE_SINGLE, ref::class, $sec_cnt, $sec_est);
                foreach ($json_obj as $json_ref) {
                    $ref = new ref($this->usr);
                    if ($ref->import_obj($json_ref, $msg)) {
                        $this->refs_done++;
                    } else {
                        $this->refs_failed++;
                    }
                    $this->display_progress($this->refs_done);
                    $pos++;
                }
            } elseif ($key == json_fields::PHRASE_VALUES) {
                $this->step_start(msg_id::SAVE_SINGLE, value::class, $sec_cnt, $sec_est);
                foreach ($json_obj as $val_key => $number) {
                    $val = new value($this->usr);
                    $import_result = $val->import_phrase_value($val_key, $number);
                    if ($import_result->is_ok()) {
                        $this->values_done++;
                    } else {
                        $this->values_failed++;
                    }
                    $msg->merge($import_result);
                    $this->display_progress($this->values_done);
                    $pos++;
                }
            } elseif ($key == json_fields::VALUES) {
                $this->step_start(msg_id::SAVE_SINGLE, value::class, $sec_cnt, $sec_est);
                foreach ($json_obj as $json_val) {
                    $val = new value($this->usr);
                    if ($val->import_obj($json_val, $msg, $dto)) {
                        $this->values_done++;
                    } else {
                        $this->values_failed++;
                    }
                    $this->display_progress($this->values_done);
                    $pos++;
                }
            } elseif ($key == json_fields::VALUE_LIST) {
                $this->step_start(msg_id::SAVE_LIST, value::class, $sec_cnt, $sec_est);
                // TODO Prio 2 add a unit test
                foreach ($json_obj as $value) {
                    $val = new value_list($this->usr);
                    if ($val->import_obj($value, $msg, $dto)) {
                        $this->list_values_done++;
                    } else {
                        $this->list_values_failed++;
                    }
                    $this->display_progress($this->list_values_done);
                    $pos++;
                }
            } elseif ($key == json_fields::VIEWS) {
                $this->step_start(msg_id::SAVE_SINGLE, view::class, $sec_cnt, $sec_est);
                foreach ($json_obj as $json_msk) {
                    $view_obj = new view($this->usr);
                    if ($view_obj->import_obj($json_msk, $msg, $dto)) {
                        $this->views_done++;
                    } else {
                        $this->views_failed++;
                    }
                    $this->display_progress($this->views_done);
                    $pos++;
                }
            } elseif ($key == json_fields::COMPONENTS) {
                $this->step_start(msg_id::SAVE_SINGLE, component::class, $sec_cnt, $sec_est);
                foreach ($json_obj as $json_cmp) {
                    $cmp_obj = new component($this->usr);
                    if ($cmp_obj->import_obj($json_cmp, $msg)) {
                        $this->components_done++;
                        $dto->component_list()->add($cmp_obj);
                    } else {
                        $this->components_failed++;
                    }
                    $this->display_progress($this->components_done);
                    $pos++;
                }
            } elseif ($key == json_fields::CALC_VALIDATION) {
                $this->step_start(msg_id::SAVE_SINGLE, result::class, $sec_cnt, $sec_est);
                // TODO Prio 2 add a unit test
                foreach ($json_obj as $json_res) {
                    $res = new result($this->usr);
                    if ($res->import_obj($json_res, $msg)) {
                        $this->calc_validations_done++;
                        $res_to_validate->add($res);
                    } else {
                        $this->calc_validations_failed++;
                    }
                    $this->display_progress($this->calc_validations_done);
                    $pos++;
                }
            } elseif ($key == json_fields::VIEW_VALIDATION) {
                $this->step_start(msg_id::SAVE_SINGLE, view::class, $sec_cnt, $sec_est);
                // TODO Prio 2 switch to view usr_msg
                // TODO Prio 2 add a unit test
                foreach ($json_obj as $value) {
                    $msk = new view($this->usr);
                    if ($msk->import_obj($value, $msg)) {
                        $this->view_validations_done++;
                        $dsp_to_validate->add($msk);
                    } else {
                        $this->view_validations_failed++;
                    }
                    $this->display_progress($this->view_validations_done);
                    $pos++;
                }
            } elseif ($key == json_fields::IP_BLACKLIST) {
                $this->step_start(msg_id::SAVE_SINGLE, ip_range::class, $sec_cnt, $sec_est);
                foreach ($json_obj as $ip_range) {
                    $ip_obj = new ip_range;
                    $ip_obj->set_user($this->usr);
                    if ($ip_obj->import_obj($ip_range, $msg)) {
                        $this->system_done++;
                    } else {
                        $this->system_failed++;
                    }
                    $this->display_progress($this->system_done);
                    $pos++;
                }
            } else {
                $msg->add(msg_id::IMPORT_UNKNOWN_ELEMENT, [msg_id::VAR_NAME => $key]);
            }
            // the real speed of each stored section of a long import is shown next to the expected speed,
            // because it is the base to adjust the store speeds of config.yaml
            if ($sec_per_sec > 0) {
                $this->step_end($sec_cnt, $sec_per_sec, true);
            }
        }
        $this->step_main_end();

        // show 90% before validation starts
        $this->step_start(msg_id::VALIDATE);

        // validate the import
        if (!$frm_to_calc->is_empty()) {
            foreach ($frm_to_calc->lst() as $frm) {
                //$frm->calc();
                if ($frm != null) {
                    log_debug($frm->dsp_id());
                }
            }
        }
        if (!$res_to_validate->is_empty()) {
            foreach ($res_to_validate as $res) {
                log_debug($res->dsp_id());
            }
        }

        // show 100% before validation starts
        $this->display_progress();

        return $msg->is_ok();
    }

    /**
     * create a data object based on a json zukunft.com import array
     *
     * @param array $json_array the array of a zukunft.com yaml
     * @param int $size the number of bytes that needs to be processed
     * @return data_object filled based on the yaml array
     */
    function get_data_object(
        array        $json_array,
        user_message $msg,
        int          $size = 0
    ): data_object
    {
        global $cfg;
        global $sys;

        // the work of the import itself also if the data object is only used e.g. as a frontend cache
        $sys->times->switch(system_time_type::IMPORT);

        // get the relevant config values
        $wrd_per_sec = $cfg->get_by([words::WORDS, words::CREATE, triples::OBJECTS_PER_SECOND, triples::EXPECTED_TIME, words::IMPORT], def::FALLBACK_IMPORT_PER_SEC);
        $vrb_per_sec = $cfg->get_by([words::VERBS, words::CREATE, triples::OBJECTS_PER_SECOND, triples::EXPECTED_TIME, words::IMPORT], def::FALLBACK_IMPORT_PER_SEC);
        $trp_per_sec = $cfg->get_by([words::TRIPLES, words::CREATE, triples::OBJECTS_PER_SECOND, triples::EXPECTED_TIME, words::IMPORT], def::FALLBACK_IMPORT_PER_SEC);
        $src_per_sec = $cfg->get_by([words::SOURCES, words::CREATE, triples::OBJECTS_PER_SECOND, triples::EXPECTED_TIME, words::IMPORT], def::FALLBACK_IMPORT_PER_SEC);
        $ref_per_sec = $cfg->get_by([words::REFERENCES, words::CREATE, triples::OBJECTS_PER_SECOND, triples::EXPECTED_TIME, words::IMPORT], def::FALLBACK_IMPORT_PER_SEC);
        $val_per_sec = $cfg->get_by([words::VALUES, words::CREATE, triples::OBJECTS_PER_SECOND, triples::EXPECTED_TIME, words::IMPORT], def::FALLBACK_IMPORT_PER_SEC);
        $frm_per_sec = $cfg->get_by([words::FORMULAS, words::CREATE, triples::OBJECTS_PER_SECOND, triples::EXPECTED_TIME, words::IMPORT], def::FALLBACK_IMPORT_PER_SEC);
        $res_per_sec = $cfg->get_by([words::RESULTS, words::CREATE, triples::OBJECTS_PER_SECOND, triples::EXPECTED_TIME, words::IMPORT], def::FALLBACK_IMPORT_PER_SEC);
        $msk_per_sec = $cfg->get_by([words::VIEWS, words::CREATE, triples::OBJECTS_PER_SECOND, triples::EXPECTED_TIME, words::IMPORT], def::FALLBACK_IMPORT_PER_SEC);
        $cmp_per_sec = $cfg->get_by([words::COMPONENTS, words::CREATE, triples::OBJECTS_PER_SECOND, triples::EXPECTED_TIME, words::IMPORT], def::FALLBACK_IMPORT_PER_SEC);
        $usr_per_sec = $cfg->get_by([words::USERS, words::CREATE, triples::OBJECTS_PER_SECOND, triples::EXPECTED_TIME, words::IMPORT], def::FALLBACK_IMPORT_PER_SEC);
        $ip_per_sec = $cfg->get_by([words::IP_RANGES, words::CREATE, triples::OBJECTS_PER_SECOND, triples::EXPECTED_TIME, words::IMPORT], def::FALLBACK_IMPORT_PER_SEC);

        // estimate the time for each object type
        // where 5 is the number of data objects that are filled with this function
        $steps = 5;
        $step_time = $this->est_time_create / $steps;

        // create the data_object to fill
        $dto = new data_object($this->usr);

        $msg->merge($this->message_check($json_array));
        if ($msg->is_ok()) {
            if (key_exists(json_fields::IP_BLACKLIST, $json_array)) {
                $ip_array = $json_array[json_fields::IP_BLACKLIST];
                $this->step_start(msg_id::COUNT, ip_range::class, count($ip_array), $step_time);
                $msg->merge($this->dto_get_ip_ranges($ip_array, $dto, $msg, $ip_per_sec));
                $this->step_end($dto->ip_range_list()->count(), $ip_per_sec);
            }
            if (key_exists(json_fields::USERS, $json_array)) {
                $usr_array = $json_array[json_fields::USERS];
                $this->step_start(msg_id::COUNT, user::class, count($usr_array), $step_time);
                $msg->merge($this->dto_get_users($usr_array, $dto, $msg, $usr_per_sec));
                $this->step_end($dto->word_list()->count(), $usr_per_sec);
            }
            if (key_exists(json_fields::WORDS, $json_array)) {
                $wrd_array = $json_array[json_fields::WORDS];
                $this->step_start(msg_id::COUNT, word::class, count($wrd_array), $step_time);
                $msg->merge($this->dto_get_words($wrd_array, $dto, $msg, $wrd_per_sec));
                $this->step_end($dto->word_list()->count(), $wrd_per_sec);
            }
            if (key_exists(json_fields::LIST_VERBS, $json_array)) {
                $vrb_lst_array = $json_array[json_fields::LIST_VERBS];
                $this->step_start(msg_id::COUNT, verb::class, count($vrb_lst_array), $step_time);
                $msg->merge($this->dto_get_verbs($vrb_lst_array, $dto, $msg, $vrb_per_sec));
                $this->step_end($dto->verb_list()->count(), $vrb_per_sec);
            }
            if (key_exists(json_fields::WORD_LIST, $json_array)) {
                $wrd_name_array = $json_array[json_fields::WORD_LIST];
                $this->step_start(msg_id::COUNT, word::class, count($wrd_name_array), $step_time);
                $msg->merge($this->dto_get_word_names($wrd_name_array, $dto, $msg, $wrd_per_sec));
                $this->step_end($dto->word_list()->count(), $wrd_per_sec);
            }
            if (key_exists(json_fields::TRIPLES, $json_array)) {
                $trp_array = $json_array[json_fields::TRIPLES];
                $this->step_start(msg_id::COUNT, triple::class, count($trp_array), $step_time);
                $msg->merge($this->dto_get_triples($trp_array, $dto, $msg, $trp_per_sec));
                $this->step_end($dto->triple_list()->count(), $trp_per_sec);
            }
            if (key_exists(json_fields::SOURCES, $json_array)) {
                $src_array = $json_array[json_fields::SOURCES];
                $this->step_start(msg_id::COUNT, source::class, count($src_array), $step_time);
                $msg->merge($this->dto_get_sources($src_array, $dto, $msg, $src_per_sec));
                $this->step_end($dto->source_list()->count(), $src_per_sec);
            }
            if (key_exists(json_fields::REFERENCES, $json_array)) {
                $ref_array = $json_array[json_fields::REFERENCES];
                $this->step_start(msg_id::COUNT, ref::class, count($ref_array), $step_time);
                $msg->merge($this->dto_get_references($ref_array, $dto, $msg, $ref_per_sec));
                $this->step_end($dto->source_list()->count(), $ref_per_sec);
            }
            if (key_exists(json_fields::PHRASE_VALUES, $json_array)) {
                $phr_val_array = $json_array[json_fields::PHRASE_VALUES];
                $this->step_start(msg_id::COUNT, value::class, count($phr_val_array), $step_time);
                $msg->merge($this->dto_get_phrase_values($phr_val_array, $dto, $msg, $val_per_sec));
                $this->step_end($dto->value_list()->count(), $val_per_sec);
            }
            if (key_exists(json_fields::VALUES, $json_array)) {
                $val_array = $json_array[json_fields::VALUES];
                $this->step_start(msg_id::COUNT, value::class, count($val_array), $step_time);
                $msg->merge($this->dto_get_values($val_array, $dto, $msg, $val_per_sec));
                $this->step_end($dto->value_list()->count(), $val_per_sec);
            }
            if (key_exists(json_fields::VALUE_LIST, $json_array)) {
                $val_lst_array = $json_array[json_fields::VALUE_LIST];
                $this->step_start(msg_id::COUNT, value::class, count($val_lst_array), $step_time);
                $msg->merge($this->dto_get_value_list($val_lst_array, $dto, $msg, $val_per_sec));
                $this->step_end($dto->value_list()->count(), $val_per_sec);
            }
            if (key_exists(json_fields::FORMULAS, $json_array)) {
                $frm_array = $json_array[json_fields::FORMULAS];
                $this->step_start(msg_id::COUNT, formula::class, count($frm_array), $step_time);
                $msg->merge($this->dto_get_formulas($frm_array, $dto, $msg, $frm_per_sec));
                $this->step_end($dto->formula_list()->count(), $frm_per_sec);
            }
            if (key_exists(json_fields::RESULTS, $json_array)) {
                $res_array = $json_array[json_fields::RESULTS];
                $this->step_start(msg_id::COUNT, result::class, count($res_array), $step_time);
                $msg->merge($this->dto_get_results($res_array, $dto, $msg, false, $res_per_sec));
                $this->step_end($dto->result_list()->count(), $res_per_sec);
            }
            if (key_exists(json_fields::CALC_VALIDATION, $json_array)) {
                $res_array = $json_array[json_fields::CALC_VALIDATION];
                $this->step_start(msg_id::COUNT, result::class, count($res_array), $step_time);
                $msg->merge($this->dto_get_results($res_array, $dto, $msg, true, $res_per_sec));
                $this->step_end($dto->result_list()->count(), $res_per_sec);
            }
            if (key_exists(json_fields::COMPONENTS, $json_array)) {
                $cmp_array = $json_array[json_fields::COMPONENTS];
                $this->step_start(msg_id::COUNT, component::class, count($cmp_array), $step_time);
                $msg->merge($this->dto_get_components($cmp_array, $dto, $msg, $cmp_per_sec));
                $this->step_end($dto->component_list()->count(), $cmp_per_sec);
            }
            if (key_exists(json_fields::VIEWS, $json_array)) {
                $msk_array = $json_array[json_fields::VIEWS];
                $this->step_start(msg_id::COUNT, view::class, count($msk_array), $step_time);
                $msg->merge($this->dto_get_views($msk_array, $dto, $msg, $msk_per_sec));
                $this->step_end($dto->view_list()->count(), $msk_per_sec);
            }
            // after the views, because a relation is mapped to the views of the import
            if (key_exists(json_fields::VIEW_RELATIONS, $json_array)) {
                $mrl_array = $json_array[json_fields::VIEW_RELATIONS];
                $this->step_start(msg_id::COUNT, view_relation::class, count($mrl_array), $step_time);
                $this->dto_get_view_relations($mrl_array, $dto, $msg, $msk_per_sec);
                $this->step_end($dto->view_relation_list()->count(), $msk_per_sec);
            }
            // TODO Prio 2 add json_fields::VIEW_VALIDATION
        }

        // check that the pre-calculated results can be reproduced
        // based on the values and formulas of the import file
        if (!$dto->result_check_list()->is_empty()) {
            // a step of its own, so that a long calculation of a check shows up in the log of a long import
            $chk_count = $dto->result_check_list()->count();
            $this->step_start(msg_id::CHECK, result::class, $chk_count, $step_time);
            $failed = $dto->validate_results($msg);
            $this->step_end($chk_count, $res_per_sec);
            $this->calc_validations_failed += $failed;
            $this->calc_validations_done += $chk_count - $failed;
        }

        $sys->times->switch();
        return $dto;
    }

    /**
     * start a group of steps and remember the estimated time
     * @param string|msg_id $step
     * @param float $exp_time the estimated time for this step base on the bytes to import
     * @return void
     */
    function step_main_start(
        string|msg_id $step = '',
        float         $exp_time = 0.0
    ): void
    {
        $this->main_step = $step;
        $this->start_time_main_step = microtime(true);
        $this->est_time_main_step = $exp_time;
        $this->done_time_step = 0;
    }

    /**
     * remember how much is done by adding the estimated time done
     */
    function step_main_end(): void
    {
        $this->done_time_main_step = $this->done_time_main_step + $this->est_time_main_step;
        $this->est_time_main_step = 0;
        $this->done_time_step = 0;
    }

    function step_start(
        string|msg_id $step = '',
        string        $class = '',
        float         $total = 0,
        float         $exp_time = 0.0
    ): void
    {
        $this->step = $step;
        $this->class = $class;
        $this->start_time_step = microtime(true);
        $this->est_time_step = $exp_time;
        $this->micro_steps = $total;
        if ($class == import_file::FILE) {
            global $mtr;
            $name = $mtr->txt($this->msg_id) . ' ' . basename($this->file_name);
            $speed = '(' . round($total / 1000) . ' kBytes)';
            echo $this->time_stamp() . $name . ' ' . $speed . "\n";
        } else {
            $this->step_note($step, $class, $total);
        }
    }

    /**
     * @return bool true if the import is expected to take so long that each step should be shown
     */
    private function is_long(): bool
    {
        return isset($this->est_time_total) and $this->est_time_total > self::LONG_IMPORT_SEC;
    }

    /**
     * write the start of a step of a long import, so that a hang shows the step that has not ended
     * e.g. "import abb-2013-xbrl_fileset-20131231.json start save 2405 values"
     * also used for the work between two steps e.g. the resolve of the phrase ids of the values
     * a short import writes nothing, so that the many small files of the setup do not fill the log
     * throttled like the progress messages, so a start shortly after the last message is skipped,
     * but kept as pending note, which the note timer shows if the step is still running after
     * NOTE_TIMER_SEC, so that a hang always shows its step; while the step runs, the timer repeats
     * the note every NOTE_REPEAT_SEC with the functions that run (see on_note_timer)
     *
     * @param string|msg_id $step the step that starts e.g. count or save
     * @param string $class the class of the objects of the step e.g. value
     * @param float $total the number of objects of the step
     * @return void
     */
    function step_note(string|msg_id $step, string $class = '', float $total = 0): void
    {
        if ($this->is_long()) {
            global $mtr;
            $lib = new library();
            $name = $mtr->txt($this->msg_id) . ' ' . basename($this->file_name);
            $step_txt = is_string($step) ? $step : $step->text();
            $objects = $class == '' ? '' : ' ' . round($total) . ' ' . $lib->class_to_table($class);
            $note = $name . ' start ' . $step_txt . $objects;
            $this->running_note = $note;
            $this->running_time = microtime(true);
            if ($this->display_due(microtime(true))) {
                echo $this->time_stamp() . $note . $this->gc_note() . "\n";
                $this->last_display_time = microtime(true);
                $this->pending_note = '';
                $this->start_note_timer(self::NOTE_REPEAT_SEC);
            } else {
                $this->pending_note = $note;
                $this->start_note_timer(self::NOTE_TIMER_SEC);
            }
        }
    }

    /**
     * show the step note that the throttle has skipped, if its step is still running; called by the
     * note timer, public only so that the unit tests can check it without waiting for the timer
     *
     * @param string $location the functions that run at the moment e.g. "triple_list->update_list@..."
     * @return void
     */
    function show_pending_note(string $location = ''): void
    {
        if ($this->pending_note != '') {
            $this->echo_running($this->pending_note, $location);
            $this->pending_note = '';
        }
    }

    /**
     * called by the note timer: show the skipped note or repeat the note of the step that is still
     * running, both with the functions that run, and restart the timer for the next repeat, so that
     * a loop shows a changing line or function and a single long call e.g. of the database no repeat
     *
     * @return void
     */
    private function on_note_timer(): void
    {
        $location = $this->note_location();
        if ($this->pending_note != '') {
            $this->show_pending_note($location);
        } elseif ($this->running_note != '') {
            $this->echo_running($this->running_note, $location);
        }
        if ($this->running_note != '') {
            $this->start_note_timer(self::NOTE_REPEAT_SEC);
        }
    }

    /**
     * @param string $note the note of the step that is still running
     * @param string $location the functions that run at the moment, empty if not known
     * @return void
     */
    private function echo_running(string $note, string $location): void
    {
        $running = round(microtime(true) - $this->running_time, 1);
        $where = $location == '' ? '' : ' in ' . $location;
        echo $this->time_stamp() . $note . ' (running since ' . $running . 's' . $where . ')' . $this->gc_note() . "\n";
        $this->last_display_time = microtime(true);
    }

    /**
     * the php garbage collection since the last line, if it has taken long enough to explain a gap
     * in the log, e.g. " (garbage collection 990.2s in 3 runs since the last line)"
     *
     * @return string the note of the collection time or an empty string if it has been short
     */
    private function gc_note(): string
    {
        $gc = gc_status();
        $time = ($gc['collector_time'] ?? 0) + ($gc['destructor_time'] ?? 0) + ($gc['free_time'] ?? 0);
        $runs = $gc['runs'] ?? 0;
        $result = '';
        if ($time - $this->gc_time_shown > self::GC_NOTE_SEC) {
            $result = ' (garbage collection ' . round($time - $this->gc_time_shown, 1) . 's in '
                . ($runs - $this->gc_runs_shown) . ' runs since the last line)';
        }
        $this->gc_time_shown = $time;
        $this->gc_runs_shown = $runs;
        return $result;
    }

    /**
     * the functions that the note timer has interrupted, each with the file and line where it has
     * been called, e.g. "microtime@triple_list.php:1055 < triple_list->update_list@sandbox_list_named.php:1195"
     *
     * @return string the innermost NOTE_TRACE_DEPTH functions without the frames of the timer itself
     */
    private function note_location(): string
    {
        $frames = array_slice(debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS), self::NOTE_TRACE_SKIP, self::NOTE_TRACE_DEPTH);
        $parts = [];
        foreach ($frames as $frame) {
            $parts[] = ($frame['class'] ?? '') . ($frame['type'] ?? '') . $frame['function']
                . '@' . basename($frame['file'] ?? '') . ':' . ($frame['line'] ?? '');
        }
        return implode(' < ', $parts);
    }

    /**
     * restart the note timer of this import, so that it fires only if no newer note follows within
     * the given seconds; without pcntl e.g. on the web server nothing is shown by a timer
     *
     * @param int $sec the seconds until the timer fires e.g. NOTE_TIMER_SEC for a skipped note
     * @return void
     */
    private function start_note_timer(int $sec): void
    {
        if (PHP_SAPI === 'cli' and function_exists('pcntl_alarm')) {
            self::$pending_imp = WeakReference::create($this);
            // the handler is set again on each restart, because another import may have set it
            pcntl_async_signals(true);
            pcntl_signal(SIGALRM, static fn() => self::$pending_imp?->get()?->on_note_timer());
            pcntl_alarm($sec);
        }
    }

    /**
     * run a call that the alarm signal of the note timer would break, e.g. a request to wikidata,
     * which fails if the signal interrupts its wait for the answer, or the pause before its retry,
     * which the signal ends early; the signal is only held back, so the timer shows its note
     * right after the call
     *
     * @param callable $call the blocking call e.g. fn() => @file_get_contents($url, false, $context)
     * @return mixed the result of the call
     */
    static function without_note_timer(callable $call): mixed
    {
        if (!function_exists('pcntl_sigprocmask')) {
            return $call();
        }
        $blocked_before = [];
        pcntl_sigprocmask(SIG_BLOCK, [SIGALRM], $blocked_before);
        try {
            return $call();
        } finally {
            // the mask before the call, so that a nested call never releases the signal of the outer one
            pcntl_sigprocmask(SIG_SETMASK, $blocked_before);
        }
    }

    /**
     * forget the notes of the steps and stop the note timer at the end of the import, so that the
     * timer never repeats the note of a step of a finished import
     *
     * @return void
     */
    private function end_notes(): void
    {
        $this->running_note = '';
        $this->pending_note = '';
        $this->stop_note_timer();
    }

    /**
     * stop the note timer of this import, so that it never shows a note of another or a finished import
     *
     * @return void
     */
    private function stop_note_timer(): void
    {
        if (self::$pending_imp?->get() === $this and function_exists('pcntl_alarm')) {
            pcntl_alarm(0);
            self::$pending_imp = null;
        }
    }

    /**
     * @param int $nbr the number of precessed objects e.g. count(word)
     * @param float $est_per_sec the expected number of objects that can be processed per second
     * @param bool $show true to show the real speed of the step even if the last message is recent
     */
    function step_end(
        int   $nbr = 0,
        float $est_per_sec = 0.0,
        bool  $show = false
    ): void
    {
        $end_time = microtime(true);
        // the step is done, so its estimate is counted as done and not as a part of the step
        $this->done_time_step = $this->done_time_step + $this->est_time_step;
        $this->est_time_step = 0;
        $this->micro_steps = 0;

        if ($nbr > 0) {
            if ($this->step == msg_id::DECODED) {
                $used_est_per_sec = $est_per_sec * self::BYTES_PER_MB;
            } elseif ($this->class == import_file::FILE) {
                $this->step = msg_id::LOADED;
                $used_est_per_sec = $est_per_sec * self::BYTES_PER_MB;
            } else {
                $used_est_per_sec = $est_per_sec;
            }
            if ($used_est_per_sec != 0) {
                $this->time_exp_act = $this->calc_total_time($end_time, $nbr);
            }
            // the end of a step is throttled like the progress, unless the caller forces it
            $this->display_progress($nbr, $est_per_sec, '', $show);
        }
    }

    /**
     * calc the adjusted expected total execution time
     * public so that the time estimation can be unit tested without running a real import
     *
     * @param float $check_time the timestamp of the update
     * @param int $processed the number of objects processed in the current step until now
     * @return float the eta (estimate time of arrival) based total execution time; never below the
     *               time already elapsed, so the estimate stays positive even if the import is
     *               bigger than the original estimate
     */
    function calc_total_time(float $check_time, int $processed = 0): float
    {
        // highlight the original expected time based on the file size
        $original_time_expected = $this->est_time_total;

        // get the real execution time until now
        $time_already = $check_time - $this->start_time;

        // calc the percentage of the step done
        if ($processed > 0 and $this->micro_steps > 0) {
            $step_done_in_pct = $processed / $this->micro_steps;
        } else {
            $step_done_in_pct = 0;
        }

        // calc the time done until now based on the estimates
        $est_step_time_done = $this->est_time_step * $step_done_in_pct;

        // get the micro percent done
        // based on the main steps already done ($this->time_done_main_step)
        // plus the steps already done ($this->time_done_step)
        // plus the micro step time done ($this->time_done_step)
        $est_time_done = $this->done_time_main_step + $this->done_time_step + $est_step_time_done;

        // calc the percentage done base on the original estimates
        $pct_done = 0;
        if ($original_time_expected > 0) {
            $pct_done = $est_time_done / $original_time_expected;
        }
        // the percent done cannot be negative or exceed 100% (e.g. if the import is bigger than the
        // original estimate); without this the remaining time would turn negative and the total
        // estimate would drop below the elapsed time or even become negative
        if ($pct_done < 0) {
            $pct_done = 0;
        }
        if ($pct_done > 1) {
            $pct_done = 1;
        }

        // calc the remaining time in percent
        $pct_remaining = 1 - $pct_done;

        // calc the factor how much longer (or shorter) the work done until now has taken than estimated
        // e.g. 2 if the views of the import are stored at half of the expected speed
        $factor = 1;
        if ($est_time_done > 0) {
            $factor = $time_already / $est_time_done;
        }

        // calc the remaining time based on the original estimate
        $est_time_remaining = $original_time_expected * $pct_remaining;

        // reduce the adjustment factor based on the percent executed until now
        // to avoid high adjustments on the beginning of the process
        $factor_used = $pct_remaining + ($factor * $pct_done);

        // TODO Prio 2 remove
        /*
        echo 'done in pct: ' . round($pct_done * 100, 1)
            . ' (' . round($this->done_time_main_step, 4) .'+' . round($this->done_time_step, 4) .'+' . round($est_step_time_done, 4) .') '
            . ' factor used ' . round($factor_used, 2) . ' time_exp_remaining ' . round($est_time_remaining, 2) . "\n";
        */

        // calc the adjusted expected total execution time
        return $time_already + $est_time_remaining * $factor_used;

    }

    /**
     * @param int $bytes the size of the import file
     * @param float $mb_per_sec the expected speed in MB per second as configured in config.yaml
     * @return float the expected seconds to process the file
     */
    static function est_time_by_size(int $bytes, float $mb_per_sec): float
    {
        $result = 0.0;
        if ($mb_per_sec > 0) {
            $result = $bytes / ($mb_per_sec * self::BYTES_PER_MB);
        }
        return $result;
    }

    /**
     * the expected time to store all objects of an import json direct to the database
     *
     * @param array $json_array the zukunft.com JSON message to import as an array
     * @return float the sum of the expected seconds to store the objects of each section
     */
    function est_time_put(array $json_array): float
    {
        $result = 0.0;
        foreach ($json_array as $key => $json_obj) {
            if (is_array($json_obj)) {
                $result += $this->est_time_save($key, count($json_obj));
            }
        }
        return $result;
    }

    /**
     * @param string $key the json name of the section e.g. "views"
     * @param int $count the number of objects of the section
     * @return float the expected seconds to store the objects of the section; 0 for a section without objects to store
     */
    function est_time_save(string $key, int $count): float
    {
        $result = 0.0;
        $per_sec = $this->save_per_sec($key);
        if ($per_sec > 0) {
            $result = $count / $per_sec;
        }
        return $result;
    }

    /**
     * @param string $key the json name of the section e.g. "views"
     * @return float the expected number of objects of the section that are stored per second;
     *               0 for a section without objects to store e.g. the version
     */
    function save_per_sec(string $key): float
    {
        global $cfg;
        $result = 0.0;
        if (array_key_exists($key, self::SAVE_SPEED_NAMES)) {
            $name = self::SAVE_SPEED_NAMES[$key];
            if ($name == null) {
                $result = def::FALLBACK_IMPORT_PER_SEC;
            } else {
                $result = (float)($cfg?->get_by([$name, words::STORE, triples::OBJECTS_PER_SECOND,
                    triples::EXPECTED_TIME, words::IMPORT], def::FALLBACK_IMPORT_PER_SEC)
                    ?? def::FALLBACK_IMPORT_PER_SEC);
            }
        }
        return $result;
    }

    /**
     * calc the import times and show the result to the user
     * @param user_message $msg the result of the import, shown as "done" if it is fine
     * @param int $nbr the size of the imported file in bytes
     * @param float $est_per_sec the expected number of bytes that can be stored per second
     */
    function end(
        user_message $msg,
        int          $nbr = 0,
        float        $est_per_sec = 0.0
    ): void
    {
        global $mtr;
        global $cfg;

        $end_time = microtime(true);
        // no step runs anymore, so the note timer has nothing to show or to repeat
        $this->end_notes();

        if ($msg->is_ok()) {
            $step = $mtr->txt(msg_id::DONE);
        } else {
            $max_errors = $cfg->get_by([triples::MAX_ERRORS, words::IMPORT], def::FALLBACK_IMPORT_MAX_ERRORS);
            $step = $msg->error_text($max_errors);
        }

        if ($nbr > 0) {
            $this->display_progress($nbr, $est_per_sec);
            $expected_time = $nbr / $est_per_sec;
            $real_time = $end_time - $this->start_time;
            $name = $mtr->txt($this->msg_id) . ' ' . basename($this->file_name);
            // the number is the size of the whole file, so the unit is named instead of the
            // class of the last step, which would read as if the number counted these objects
            $part = $step . ': ' . $nbr . ' ' . words::BYTE;
            echo $this->time_stamp() . $name . ' ' . $part . "\n";
        }
    }

    /**
     * check the import message header
     * @param array $json_array the complete json import message as an array
     * @return user_message if something is not fine the message that should be shown to the user
     */
    private function message_check(array $json_array): user_message
    {
        $lib = new library();
        $msg = new user_message(); // the message IS the return value, so the caller merges it
        if (key_exists(json_fields::VERSION, $json_array)) {
            if ($lib->prg_version_is_newer($json_array[json_fields::VERSION])) {
                $msg->add(msg_id::IMPORT_VERSION_NEWER, [
                    msg_id::VAR_VALUE => $json_array[json_fields::VERSION],
                    msg_id::VAR_VALUE_CHK => def::PRG_VERSION
                ]);
            }
        }
        // TODO Prio 2 add json_fields::POD
        // TODO Prio 2 add json_fields::TIME
        // TODO Prio 2 add json_fields::SELECTION
        // TODO Prio 2 add json_fields::DESCRIPTION
        // TODO Prio 2 add json_fields::USER_NAME
        return $msg;
    }

    /**
     * add the words from the json array to the data object
     * @param array $json_array the word part of the import json
     * @param data_object $dto the data object that should be filled
     * @param float $per_sec the expected number of words that can be analysed per second
     * @return user_message the messages to the user if something has not been fine
     */
    private function dto_get_words(
        array        $json_array,
        data_object  $dto,
        user_message $msg,
        float        $per_sec = 0
    ): user_message
    {
        $i = 0;
        foreach ($json_array as $wrd_json) {
            $wrd = new word($this->usr);
            if ($wrd->import_mapper($wrd_json, $msg, $dto)) {
                $dto->add_word($wrd, $msg);
                $i++;
            }
            $this->display_progress($i, $per_sec, $wrd->dsp_id());
        }
        return $msg;
    }

    /**
     * add the words that are given by the name only to the data object
     * unlike the "words" field, where each entry is an object with the name and more parameters,
     * a "word-list" entry is just the word name, which is the compact format that
     * convert_wikipedia_table creates e.g. for the countries of the democracy index table
     *
     * @param array $json_array the word-list part of the import json
     * @param data_object $dto the data object that should be filled
     * @param user_message $msg to enrich with warnings, problems and solutions
     * @param float $per_sec the expected number of words that can be analysed per second
     * @return user_message the messages to the user if something has not been fine
     */
    private function dto_get_word_names(
        array        $json_array,
        data_object  $dto,
        user_message $msg,
        float        $per_sec = 0
    ): user_message
    {
        $i = 0;
        foreach ($json_array as $wrd_name) {
            // a word of a word-list has only the name, so the same import mapper can be used
            $wrd = new word($this->usr);
            if ($wrd->import_mapper([json_fields::NAME => $wrd_name], $msg, $dto)) {
                $dto->add_word($wrd, $msg);
                $i++;
            }
            $this->display_progress($i, $per_sec, $wrd->dsp_id());
        }
        return $msg;
    }

    /**
     * add the verbs from the json array to the data object
     * @param array $json_array the verb part of the import json
     * @param data_object $dto the data object that should be filled
     * @param float $per_sec the expected number of verbs that can be analysed per second
     * @return user_message the messages to the user if something has not been fine
     */
    private function dto_get_verbs(
        array        $json_array,
        data_object  $dto,
        user_message $msg,
        float        $per_sec = 0
    ): user_message
    {
        $i = 0;
        foreach ($json_array as $vrb_json) {
            $vrb = new verb();
            if ($vrb->import_mapper($vrb_json, $msg, $dto)) {
                $vrb->set_user($this->usr);
                $dto->add_verb($vrb, $msg);
                $i++;
            }
            $this->display_progress($i, $per_sec, $vrb->dsp_id());
        }
        return $msg;
    }

    /**
     * add the triples from the json array to the data object
     * @param array $json_array the triple part of the import json
     * @param data_object $dto the data object that should be filled
     * @param float $per_sec the expected number of triples that can be analysed per second
     * @return user_message the messages to the user if something has not been fine
     */
    private function dto_get_triples(
        array        $json_array,
        data_object  $dto,
        user_message $msg,
        float        $per_sec = 0
    ): user_message
    {
        $i = 0;
        foreach ($json_array as $trp_json) {
            $trp = new triple($this->usr);
            if ($trp->import_mapper($trp_json, $msg, $dto)) {
                $dto->add_triple_without_ready_check($trp, $msg);
                $i++;
            }
            $this->display_progress($i, $per_sec, $trp->dsp_id());
        }
        return $msg;
    }

    /**
     * add the sources from the json array to the data object
     * @param array $json_array the source part of the import json
     * @param data_object $dto the data object that should be filled
     * @param float $per_sec the expected number of sources that can be analysed per second
     * @return user_message the messages to the user if something has not been fine
     */
    private function dto_get_sources(
        array        $json_array,
        data_object  $dto,
        user_message $msg,
        float        $per_sec = 0
    ): user_message
    {
        $i = 0;
        foreach ($json_array as $src_json) {
            $src = new source($this->usr);
            if ($src->import_mapper($src_json, $msg, $dto)) {
                $dto->add_source($src, $msg);
                $i++;
            }
            $this->display_progress($i, $per_sec, $src->dsp_id());
        }
        return $msg;
    }

    /**
     * add the references from the json array to the data object
     * @param array $json_array the source part of the import json
     * @param data_object $dto the data object that should be filled
     * @param float $per_sec the expected number of references that can be analysed per second
     * @return user_message the messages to the user if something has not been fine
     */
    private function dto_get_references(
        array        $json_array,
        data_object  $dto,
        user_message $msg,
        float        $per_sec = 0
    ): user_message
    {
        $i = 0;
        foreach ($json_array as $ref_json) {
            $ref = new ref($this->usr);
            if ($ref->import_mapper($ref_json, $msg, $dto)) {
                $dto->add_reference($ref, $msg);
                $i++;
            }
            $this->display_progress($i, $per_sec, $ref->dsp_id());
        }
        return $msg;
    }

    /**
     * add the values from the json array to the data object
     * @param array $json_array the value part of the import json
     * @param data_object $dto the data object that should be filled
     * @param float $per_sec the expected number of values that can be analysed per second
     * @return user_message the messages to the user if something has not been fine
     */
    private function dto_get_values(
        array        $json_array,
        data_object  $dto,
        user_message $msg,
        float        $per_sec = 0
    ): user_message
    {
        $i = 0;
        foreach ($json_array as $val_json) {
            $val = new value($this->usr);
            if ($val->import_mapper($val_json, $msg, $dto)) {
                $dto->add_value($val);
                $i++;
            }
            $this->display_progress($i, $per_sec, $val->dsp_id());
        }
        return $msg;
    }

    /**
     * add the values of a compact value-list to the data object
     * a value-list shares a context (and optionally a source) for many values that
     * differ only by one phrase and the number, e.g.
     * { "context": ["Democracy Index","2019"], "source": "...", "values": [ {"Norway": 10}, ... ] }
     * each "values" entry is expanded to the per-value json that value::import_mapper expects
     * @param array $json_array the value-list part of the import json
     * @param data_object $dto the data object that should be filled
     * @param user_message $msg to enrich with warnings, problems and solutions
     * @param float $per_sec the expected number of values that can be analysed per second
     * @return user_message the messages to the user if something has not been fine
     */
    private function dto_get_value_list(
        array        $json_array,
        data_object  $dto,
        user_message $msg,
        float        $per_sec = 0
    ): user_message
    {
        $i = 0;
        foreach ($json_array as $val_lst_json) {
            $context = $val_lst_json[json_fields::CONTEXT] ?? [];
            $entries = $this->value_list_entries($val_lst_json[json_fields::VALUES] ?? [], $msg);
            foreach ($entries as [$entity, $number]) {
                $val_json = [
                    json_fields::WORDS => array_merge($context, [$entity]),
                    json_fields::NUMBER => $number
                ];
                if (key_exists(json_fields::SOURCE_NAME, $val_lst_json)) {
                    $val_json[json_fields::SOURCE_NAME] = $val_lst_json[json_fields::SOURCE_NAME];
                }
                $val = new value($this->usr);
                if ($val->import_mapper($val_json, $msg, $dto)) {
                    $dto->add_value($val);
                    $i++;
                }
                $this->display_progress($i, $per_sec, $val->dsp_id());
            }
        }
        return $msg;
    }

    /**
     * get the entity and the number of every entry of the "values" of one compact value-list,
     * which may be given in two formats:
     * as a map of the entity to the number, which convert_wikipedia_table creates
     * (e.g. "values": { "2023": "8.88" }, so a json object)
     * or as a list of objects with the entity as the only key
     * (e.g. "values": [ { "Norway": 10 } ], so a json array)
     * the format is detected per list and not per entry, because php casts a numeric json object
     * key such as a year to an int, which would look like the index of a list
     *
     * @param array $values the "values" part of one value-list entry
     * @param user_message $msg to report an entry that has neither of the two expected formats
     * @return array a list of [string the entity name, mixed the number] pairs
     */
    function value_list_entries(array $values, user_message $msg): array
    {
        $result = [];
        if (array_is_list($values)) {
            // the list format where each entry is an object with the entity as its only key
            foreach ($values as $val_obj) {
                if (is_array($val_obj) and count($val_obj) == 1) {
                    $entity = array_key_first($val_obj);
                    $result[] = [(string)$entity, $val_obj[$entity]];
                } else {
                    $msg->add(msg_id::IMPORT_VALUE_FORMAT_NOT_KNOWN, [
                        msg_id::VAR_JSON_TEXT => json_encode($val_obj)
                    ]);
                }
            }
        } else {
            // the map format where the key is the entity and the entry the number
            foreach ($values as $entity => $number) {
                $result[] = [(string)$entity, $number];
            }
        }
        return $result;
    }

    /**
     * add the values of a compact phrase-values map to the data object
     * a phrase-values map assigns a number directly to a single phrase, e.g.
     * { "Zurich inhabitants": 421878, "Geneva inhabitants": 203856 }
     * each entry is expanded to the per-value json that value::import_mapper expects
     * @param array $json_array the phrase-values part of the import json
     * @param data_object $dto the data object that should be filled
     * @param user_message $msg to enrich with warnings, problems and solutions
     * @param float $per_sec the expected number of values that can be analysed per second
     * @return user_message the messages to the user if something has not been fine
     */
    private function dto_get_phrase_values(
        array        $json_array,
        data_object  $dto,
        user_message $msg,
        float        $per_sec = 0
    ): user_message
    {
        $i = 0;
        foreach ($json_array as $phr_name => $number) {
            $val_json = [
                json_fields::WORDS => [$phr_name],
                json_fields::NUMBER => $number
            ];
            $val = new value($this->usr);
            if ($val->import_mapper($val_json, $msg, $dto)) {
                $dto->add_value($val);
                $i++;
            }
            $this->display_progress($i, $per_sec, $val->dsp_id());
        }
        return $msg;
    }

    /**
     * add the formulas from the json array to the data object
     * @param array $json_array the formula part of the import json
     * @param data_object $dto the data object that should be filled
     * @param float $per_sec the expected number of formulas that can be analysed per second
     * @return user_message the messages to the user if something has not been fine
     */
    private function dto_get_formulas(
        array        $json_array,
        data_object  $dto,
        user_message $msg,
        float        $per_sec = 0
    ): user_message
    {
        $i = 0;
        foreach ($json_array as $frm_json) {
            $frm = new formula($this->usr);
            if ($frm->import_mapper($frm_json, $msg, $dto)) {
                $dto->add_formula_without_ready_check($frm, $msg);
                $i++;
            }
            $this->display_progress($i, $per_sec, $frm->dsp_id());
        }
        return $msg;
    }

    /**
     * add the pre-calculated results from the json array to the data object
     * @param array $json_array the result part of the import json
     * @param data_object $dto the data object that should be filled
     * @param float $per_sec the expected number of results that can be analysed per second
     * @param bool $use_to_check true if the results should be used to validate the import
     * @return user_message the messages to the user if something has not been fine
     */
    private function dto_get_results(
        array        $json_array,
        data_object  $dto,
        user_message $msg,
        bool         $use_to_check = false,
        float        $per_sec = 0
    ): user_message
    {
        $i = 0;
        foreach ($json_array as $res_json) {
            $res = new result($this->usr);
            if ($res->import_mapper($res_json, $msg, $dto)) {
                $dto->add_result($res);
                if ($use_to_check) {
                    $dto->add_calc_validation($res);
                }
                $i++;
            }
            $this->display_progress($i, $per_sec, $res->dsp_id());
        }
        return $msg;
    }

    /**
     * add the views from the json array to the data object
     * @param array $json_array the view part of the import json
     * @param data_object $dto the data object that should be filled
     * @param user_message $msg to enrich with warnings, problems and solutions
     * @param float $per_sec the expected number of formulas that can be analysed per second
     * @return user_message the messages to the user if something has not been fine
     */
    private function dto_get_views(
        array        $json_array,
        data_object  $dto,
        user_message $msg,
        float        $per_sec = 0
    ): user_message
    {
        $i = 0;
        foreach ($json_array as $msk_json) {
            $msk = new view($this->usr);
            if ($msk->import_mapper($msk_json, $msg, $dto)) {
                $dto->add_view($msk, $msg);
                $i++;
            }
            $this->display_progress($i, $per_sec, $msk->dsp_id());
        }
        return $msg;
    }

    /**
     * add the view relations from the json array to the data object
     * @param array $json_array the view relation part of the import json
     * @param data_object $dto the data object with the views of the import
     * @param user_message $msg to report e.g. a view that is missing in the import
     * @param float $per_sec the expected number of view relations that can be analysed per second
     */
    private function dto_get_view_relations(
        array        $json_array,
        data_object  $dto,
        user_message $msg,
        float        $per_sec = 0
    ): void
    {
        $i = 0;
        foreach ($json_array as $mrl_json) {
            $mrl = new view_relation($this->usr);
            if ($mrl->import_mapper($mrl_json, $msg, $dto)) {
                $dto->add_view_relation($mrl, $msg);
                $i++;
            }
            $this->display_progress($i, $per_sec, $mrl->dsp_id());
        }
    }

    /**
     * add the components from the json array to the data object
     * @param array $json_array the component part of the import json
     * @param data_object $dto the data object that should be filled
     * @param float $per_sec the expected number of formulas that can be analysed per second
     * @return user_message the messages to the user if something has not been fine
     */
    private function dto_get_components(
        array        $json_array,
        data_object  $dto,
        user_message $msg,
        float        $per_sec = 0
    ): user_message
    {
        $i = 0;
        $names = [];
        foreach ($json_array as $cmp_json) {
            $cmp = new component($this->usr);
            if ($cmp->import_mapper($cmp_json, $msg, $dto)) {
                // a component name is the key used by the views, so it must be unique within one import
                $name = $cmp->name();
                if (in_array($name, $names)) {
                    $msg->add(msg_id::COMPONENT_DEFINED_TWICE, [msg_id::VAR_COMPONENT_NAME => $name]);
                } else {
                    $names[] = $name;
                    $dto->add_component($cmp, $msg);
                    $i++;
                }
            }
            $this->display_progress($i, $per_sec, $cmp->dsp_id());
        }
        return $msg;
    }

    /**
     * add users from the json array to the data object
     * @param array $json_array the user part of the import json
     * @param data_object $dto the data object that should be filled
     * @param float $per_sec the expected number of ip ranges that can be analysed per second
     * @return user_message the messages to the user if something has not been fine
     */
    private function dto_get_users(
        array        $json_array,
        data_object  $dto,
        user_message $msg,
        float        $per_sec = 0
    ): user_message
    {
        $i = 0;
        foreach ($json_array as $usr_json) {
            $usr = new user();
            if ($usr->import_mapper($usr_json, $msg, $dto)) {
                $dto->add_user($usr);
                $i++;
            }
            $this->display_progress($i, $per_sec, $usr->dsp_id());
        }
        return $msg;
    }

    /**
     * add the ip ranges from the json array to the data object
     * @param array $json_array the ip range part of the import json
     * @param data_object $dto the data object that should be filled
     * @param float $per_sec the expected number of ip ranges that can be analysed per second
     * @return user_message the messages to the user if something has not been fine
     */
    private function dto_get_ip_ranges(
        array        $json_array,
        data_object  $dto,
        user_message $msg,
        float        $per_sec = 0
    ): user_message
    {
        $i = 0;
        foreach ($json_array as $ip_json) {
            $ip = new ip_range();
            $ip->set_user($this->usr);
            if ($ip->import_mapper($ip_json, $msg)) {
                $dto->add_ip_range($ip, $msg);
                $i++;
            }
            $this->display_progress($i, $per_sec, $ip->dsp_id());
        }
        return $msg;
    }

    /**
     * create a data object based on a yaml zukunft.com import array
     *
     * @param array $yml_arr the array of a zukunft.com yaml
     * @return data_object filled based on the yaml array
     */
    function get_data_object_yaml(array $yml_arr, user_message $msg): data_object
    {
        $dto = new data_object($this->usr);
        $wrd = null;
        $trp = null;
        $val = null;
        $src = null;
        $phr_lst = new phrase_list($this->usr);
        $dto = $this->get_data_object_yaml_loop($dto, $phr_lst, $yml_arr, $msg, $wrd, $trp, $val, $src);
        // add the last word, triple, source or value to the lists
        if ($wrd != null) {
            $dto->add_word($wrd, $msg);
            $phr_lst->add($wrd->phrase());
        }
        if ($trp != null) {
            $dto->add_triple($trp, $msg);
            $phr_lst->add($trp->phrase());
        }
        if ($val != null) {
            // TODO Prio 2 add any last phrase to the value phrase list
            $val = new value($this->usr);
            $val->set_source($src);
            $val->set_phrase_lst($phr_lst);
            $dto->add_value($val);
        }
        if ($src != null) {
            $dto->add_source($src, $msg);
        }
        return $dto;
    }

    /**
     * @param mixed $value a yaml setting that is not a sub array e.g. "Calculator" or 20
     * @return bool false for an empty text, which has nothing to store and is sent without a text
     *              field in the api message, so the frontend could not read the config at all
     */
    private function is_yaml_value(mixed $value): bool
    {
        return $value !== '';
    }

    private function get_data_object_yaml_loop(
        data_object  $dto,
        phrase_list  $phr_lst,
        array        $yml_arr,
        user_message $msg,
        ?word        $wrd,
        ?triple      $trp,
        ?value_base  $val,
        ?source      $src
    ): data_object
    {
        foreach ($yml_arr as $key => $value) {
            // add the tooltip to the last added phrase of value
            if ($key == words::TOOLTIP_COMMENT) {
                if ($wrd == null and $trp == null and $val == null) {
                    $dto->add_message(msg_id::YAML_TOOLTIP_COMMENT_UNEXPECTED);
                } else {
                    if ($wrd != null) {
                        $wrd->set_description($value);
                        $dto->add_word($wrd, $msg);
                        $phr_lst->add_by_key($wrd->phrase());
                        $wrd = null;
                    }
                    if ($trp != null) {
                        $trp->set_description($value);
                        $dto->add_triple($trp, $msg);
                        $phr_lst->add_by_key($trp->phrase());
                        $trp = null;
                    }
                    if ($val != null) {
                        $val->set_description($value);
                        $dto->add_value($val);
                        $val = null;
                    }
                }
            } elseif ($key == words::SYS_CONF_SOURCE) {
                // assumes that always first the source name is given
                if ($src != null) {
                    $dto->add_source($src, $msg);
                }
                $src = new source($this->usr);
                $src->set_name($value);
            } elseif ($key == words::SYS_CONF_SOURCE_COM) {
                // assumes that always a source description is given to force adding the source
                if ($src == null) {
                    $dto->add_message(msg_id::SOURCE_DESCRIPTION_WITHOUT_NAME);
                } else {
                    $src->set_description($value);
                }
            } else {
                // add the previous set word or triple to the lists
                if ($wrd != null) {
                    $dto->add_word($wrd, $msg);
                    $phr_lst->add_by_key($wrd->phrase());
                    $wrd = null;
                }
                if ($trp != null) {
                    $dto->add_triple($trp, $msg);
                    $phr_lst->add_by_key($trp->phrase());
                    $trp = null;
                }
                // add the previous value to the lists
                if ($val != null) {
                    $dto->add_value($val);
                    $val = null;
                }
                // add the phrase
                // if the name has a space create the separate words and use the triple
                if (str_contains($key, ' ')) {
                    $trp = $this->yaml_data_object_map_triple($key, $dto, $msg);
                } else {
                    // set the name for a normal word
                    // but ignore the keyword "sys-conv-value" that is only used as a placeholder for the value
                    if ($key != words::SYS_CONF_VALUE) {
                        $wrd = new word($this->usr);
                        $wrd->set_name($key);
                    }
                }
                // add this word or triple to the lists
                $sub_phr_lst = clone $phr_lst;
                if ($wrd != null) {
                    $dto->add_word($wrd, $msg);
                    $sub_phr_lst->add_by_key($wrd->phrase());
                    $wrd = null;
                }
                if ($trp != null) {
                    $dto->add_triple($trp, $msg);
                    $sub_phr_lst->add_by_key($trp->phrase());
                    $trp = null;
                }
                // add the sub array
                if (is_array($value)) {
                    $dto = $this->get_data_object_yaml_loop($dto, $sub_phr_lst, $value, $msg, $wrd, $trp, $val, $src);
                } elseif ($this->is_yaml_value($value)) {
                    // remember the value
                    // TODO Prio 2 add percent, geo and time
                    if (is_string($value)) {
                        $val = new value_text($this->usr);
                    } else {
                        $val = new value($this->usr);
                    }
                    $val->set_source($src);
                    $val->set_phrase_lst($sub_phr_lst);
                    $val->set_value($value);
                }
            }
        }
        // add the previous source to the lists
        if ($src != null) {
            $dto->add_source($src, $msg);
        }
        // add the previous value to the lists
        if ($val != null) {
            $dto->add_value($val);
            $val = null;
        }
        return $dto;
    }

    /**
     * @param string $key the yaml key with the words of the triple e.g. "system configuration"
     * @param data_object $dto the import cache to which the words are added
     * @param user_message $msg to report a key that names more or less than two words
     * @return triple with the words of the key as from and to phrase
     */
    function yaml_data_object_map_triple(
        string       $key,
        data_object  $dto,
        user_message $msg
    ): triple
    {
        global $sys;
        $names = explode(' ', $key);
        // create the single words and add them to the data_object
        $from = null;
        $to = null;
        foreach ($names as $name) {
            $wrd = new word($this->usr);
            $wrd->set_name($name);
            $dto->add_word($wrd, $msg);
            if ($from == null) {
                $from = $wrd;
            } else {
                if ($to == null) {
                    $to = $wrd;
                } else {
                    log_err_msg('"' . $key . '" has more than the two words expected for a triple', $msg);
                }
            }
        }
        // reset the word because the words are already added to the list and are included in the triple
        $wrd = null;
        // create the triple based on the words and set the name of the triple
        $trp = new triple($this->usr);
        if ($from != null and $to != null) {
            $trp->set_from($from->phrase());
            $trp->set_verb($sys->verb(verbs::NOT_SET));
            $trp->set_to($to->phrase());
            $trp->set_name($key);
        } else {
            log_err_msg('"' . $key . '" has less than the two words expected for a triple', $msg);
        }

        return $trp;
    }

    function status_text(): user_message
    {
        $msg = new user_message(); // the message IS the return value, so the caller merges it
        $msg_txt = $this->status_text_entry('words', $this->words_done, $this->words_failed);
        $msg_txt = $this->status_text_entry('verbs', $this->verbs_done, $this->verbs_failed, $msg_txt);
        $msg_txt = $this->status_text_entry('triples', $this->triples_done, $this->triples_failed, $msg_txt);
        $msg_txt = $this->status_text_entry('formulas', $this->formulas_done, $this->formulas_failed, $msg_txt);
        $msg_txt = $this->status_text_entry('values', $this->values_done, $this->values_failed, $msg_txt);
        $msg_txt = $this->status_text_entry('simple values', $this->list_values_done, $this->list_values_failed, $msg_txt);
        $msg_txt = $this->status_text_entry('sources', $this->sources_done, $this->sources_failed, $msg_txt);
        $msg_txt = $this->status_text_entry('references', $this->refs_done, $this->refs_failed, $msg_txt);
        $msg_txt = $this->status_text_entry('views', $this->views_done, $this->views_failed, $msg_txt);
        $msg_txt = $this->status_text_entry('components', $this->components_done, $this->components_failed, $msg_txt);
        $msg_txt = $this->status_text_entry('results validated', $this->calc_validations_done, $this->calc_validations_failed, $msg_txt);
        $msg_txt = $this->status_text_entry('views validated', $this->view_validations_done, $this->view_validations_failed, $msg_txt);
        $msg->add(msg_id::IMPORT_SUMMARY, [msg_id::VAR_SUMMARY => $msg_txt]);
        return $msg;
    }

    function summary(): string
    {
        $msg_txt = $this->status_text()->get_last_message();
        if ($this->users_done > 0) {
            $msg_txt .= ' ... and ' . $this->users_done . ' $users';
        }
        if ($this->system_done > 0) {
            $msg_txt .= ' ... and ' . $this->system_done . ' $system objects';
        }
        return $msg_txt;
    }

    private function status_text_entry(string $name, int $done, int $failed, string $msg_txt = ''): string
    {
        $txt_to_add = '';
        if ($done > 0 or $failed > 0) {
            $txt_to_add .= $done;
            if ($failed > 0) {
                $txt_to_add .= 'done (' . $failed . ' failed)';

            }
            $txt_to_add .= ' ' . $name;
        }
        if ($txt_to_add != '') {
            if ($msg_txt != '') {
                $msg_txt .= ', ' . $txt_to_add;
            } else {
                $msg_txt .= $txt_to_add;
            }
        }
        return $msg_txt;
    }

    /**
     * @return int the next dummy id for unit testing
     */
    function seq_id(): int
    {
        $this->seq_id++;
        return $this->seq_id;
    }

}
