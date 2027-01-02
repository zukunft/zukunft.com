<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\const\def;
use Zukunft\ZukunftCom\main\php\cfg\const\files;
use Zukunft\ZukunftCom\main\php\cfg\helper\data_object;
use Zukunft\ZukunftCom\main\php\cfg\import\import;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\cfg\word\triple;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\shared\const\def as def_shared;
use Zukunft\ZukunftCom\main\php\shared\const\triples;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\helper\Translator;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class CfgImportTest extends TestCase
{
    // an import limit with a fraction, because e.g. 0.3 * 1000000 is 299999.99999999994 as a float
    private const float LIMIT_MB = 0.3;
    private const int LIMIT_BYTES = 300000;
    // a configured store speed of the words that differs from the fallback
    private const float WORDS_PER_SEC = 250.0;
    // the estimated seconds and the number of objects of an import step
    private const float STEP_SEC = 1.5;
    private const int STEP_OBJECTS = 8;
    // the number of an entry of a compact value list
    private const string NUMBER = '8.88';
    // the done counters of an import and the status text of the words as status_text names them
    private const int WORDS_DONE = 2;
    private const string WORDS_STATUS = self::WORDS_DONE . ' words';
    private const int USERS_DONE = 3;
    // a fixed unix time of a past import start, because a new import starts at the time of the test
    private const float START_TIME = 1767052800.0;
    // the estimated seconds of an import that writes the start of each step
    private const float LONG_SEC = import::LONG_IMPORT_SEC + 1;
    // a last line in the far future, so that the throttle skips each progress line and step note
    private const float LAST_LINE_LATER = 1.0E12;
    // a step of a long import, its number of triples and the note that names both
    private const string NOTE_STEP = 'rename the link conflicts of';
    private const int NOTE_OBJECTS = 8000;
    private const string NOTE_TEXT = files::UNITS_FILE . ' start ' . self::NOTE_STEP . ' 8000 triples';
    // what the note timer adds to a step note that the throttle has skipped
    private const string NOTE_RUNNING = self::NOTE_TEXT . ' (running since ';
    // a user without login whom the pod knows only by the ip of the request, e.g. after the session has expired
    private const int IP_USER_ID = 7;
    private const string IP_USER_NAME = '192.0.2.1';
    // the reasons of a refused import by api/json PUT, as the text of their message id without translator
    private const string REASON_NO_LOGIN = msg_id::CHANGE_BLOCKED_FOR_IP_USER->value;
    private const string REASON_NO_USER = msg_id::IMPORT_PUT_NO_USER->value;

    private mixed $previous_sys = null;
    private mixed $previous_cfg = null;
    private mixed $previous_mtr = null;

    protected function setUp(): void
    {
        global $sys;
        global $cfg;
        global $mtr;
        $this->previous_sys = $sys ?? null;
        $this->previous_cfg = $cfg ?? null;
        $this->previous_mtr = $mtr ?? null;
        // the verbs for the triples and the log guard, because a log entry would open the database
        $sys = CfgViewFixture::system_with_types();
        // without translator a message is the text of its message id
        $mtr = null;
    }

    protected function tearDown(): void
    {
        global $sys;
        global $cfg;
        global $mtr;
        $sys = $this->previous_sys;
        $cfg = $this->previous_cfg;
        $mtr = $this->previous_mtr;
    }

    public function test_limit_mb(): void
    {
        global $cfg;

        $test_name = 'the import limit is read from the config';
        $cfg = $this->config_stub(self::LIMIT_MB);
        $imp = new import();
        $limit = $imp->limit_mb();
        $this->assertSame(self::LIMIT_MB, $limit, $test_name);

        $test_name = 'without a configured limit the fallback is used';
        $cfg = $this->config_stub(null);
        $imp = new import();
        $limit = $imp->limit_mb();
        $this->assertEquals(def::FALLBACK_IMPORT_FILE_MB, $limit, $test_name);
    }

    public function test_limit_bytes(): void
    {
        $test_name = 'a limit with a fraction is rounded to full bytes';
        $imp = new import();
        $bytes = $imp->limit_bytes(self::LIMIT_MB);
        $this->assertSame(self::LIMIT_BYTES, $bytes, $test_name);

        $test_name = 'a zero limit allows no bytes';
        $imp = new import();
        $bytes = $imp->limit_bytes(0);
        $this->assertSame(0, $bytes, $test_name);
    }

    public function test_put_refused(): void
    {
        global $cfg;

        $test_name = 'a logged in user may import a json by the api';
        $cfg = $this->ip_change_stub(false);
        $msg = new user_message(CfgSandboxFixture::user());
        $refused = new import()->put_refused($msg);
        $this->assertFalse($refused, $test_name);

        $test_name = '... without a reason of a refusal';
        $is_ok = $msg->is_ok();
        $this->assertTrue($is_ok, $test_name);

        $test_name = 'a user without login may import while the pod permits the changes of an ip user';
        $cfg = $this->ip_change_stub(true);
        $msg = new user_message($this->ip_user());
        $refused = new import()->put_refused($msg);
        $this->assertFalse($refused, $test_name);

        // negative: e.g. the session of the login has expired, after which the api had named no reason
        $test_name = '... but not while the pod blocks them';
        $cfg = $this->ip_change_stub(false);
        $msg = new user_message($this->ip_user());
        $refused = new import()->put_refused($msg);
        $this->assertTrue($refused, $test_name);

        $test_name = '... which names that the pod needs a login';
        $reason = $msg->all_message_text();
        $this->assertSame(self::REASON_NO_LOGIN, $reason, $test_name);

        // negative: e.g. a request from a blocked ip, whose reason user::ip_check has added already
        $test_name = 'a request whose user is unknown is refused';
        $cfg = $this->ip_change_stub(true);
        $msg = new user_message(new user());
        $refused = new import()->put_refused($msg);
        $this->assertTrue($refused, $test_name);

        $test_name = '... which names that its user is unknown';
        $reason = $msg->all_message_text();
        $this->assertSame(self::REASON_NO_USER, $reason, $test_name);

        $test_name = '... as put_permitted decides';
        $permitted = new import()->put_permitted(new user_message(new user()));
        $this->assertFalse($permitted, $test_name);
    }

    public function test_save_per_sec(): void
    {
        global $cfg;

        $test_name = 'the store speed of the words is read from the config';
        $cfg = $this->config_stub(self::WORDS_PER_SEC);
        $imp = new import();
        $per_sec = $imp->save_per_sec(json_fields::WORDS);
        $this->assertSame(self::WORDS_PER_SEC, $per_sec, $test_name);

        $test_name = 'a section without configured speed uses the fallback';
        $cfg = $this->config_stub(self::WORDS_PER_SEC);
        $imp = new import();
        $per_sec = $imp->save_per_sec(json_fields::LIST_VERBS);
        $this->assertEquals(def::FALLBACK_IMPORT_PER_SEC, $per_sec, $test_name);

        $test_name = 'a section without objects to store has no speed';
        $cfg = $this->config_stub(self::WORDS_PER_SEC);
        $imp = new import();
        $per_sec = $imp->save_per_sec(json_fields::VERSION);
        $this->assertSame(0.0, $per_sec, $test_name);
    }

    public function test_import_message(): void
    {
        $test_name = 'the import buffer uses the default language and not the one of the page';
        $msg = new user_message(new user());
        $msg->lan_id = languages::TRANSLATE_ID;
        $imp = new import();
        $imp_msg = $imp->import_message($msg);
        $this->assertSame(languages::DEFAULT_ID, $imp_msg->lan_id, $test_name);

        $test_name = 'the import buffer does not carry the error of the request';
        $msg = new user_message(new user());
        $msg->add(msg_id::IMPORT_UPLOAD_EMPTY, []);
        $imp = new import();
        $imp_msg = $imp->import_message($msg);
        $this->assertTrue($imp_msg->is_ok(), $test_name);
    }

    public function test_value_list_entries(): void
    {
        $test_name = 'the map format gives the entity of a numeric key as a text';
        $msg = new user_message(new user());
        $imp = new import();
        $entries = $imp->value_list_entries([word_names::YEAR_2013 => self::NUMBER], $msg);
        $this->assertSame([[word_names::YEAR_2013, self::NUMBER]], $entries, $test_name);

        $test_name = 'the list format gives the only key of each entry as entity';
        $msg = new user_message(new user());
        $imp = new import();
        $entries = $imp->value_list_entries([[word_names::ABB => self::NUMBER]], $msg);
        $this->assertSame([[word_names::ABB, self::NUMBER]], $entries, $test_name);

        $test_name = 'a list entry with two keys is reported and skipped';
        $msg = new user_message(new user());
        $imp = new import();
        $entries = $imp->value_list_entries([[word_names::ABB => self::NUMBER, word_names::USD => self::NUMBER]], $msg);
        $this->assertSame([], $entries, $test_name);
        $this->assertFalse($msg->is_ok(), $test_name);
    }

    public function test_yaml_data_object_map_triple(): void
    {
        $test_name = 'a yaml key of two words is the triple of the words';
        $usr = new user();
        $msg = new user_message($usr);
        $dto = new data_object($usr);
        $imp = new import();
        $imp->usr = $usr;
        $trp = $imp->yaml_data_object_map_triple(triples::FILE_SIZE, $dto, $msg);
        $trp_name = $trp->name();
        $wrd_cnt = $dto->word_list()->count();
        $this->assertSame(triples::FILE_SIZE, $trp_name, $test_name);
        $this->assertSame(2, $wrd_cnt, $test_name);

        $test_name = 'a yaml key of one word is reported';
        $usr = new user();
        $msg = new user_message($usr);
        // the expected internal error is kept in the message and not written to the system log
        $msg->log_test_only = true;
        $dto = new data_object($usr);
        $imp = new import();
        $imp->usr = $usr;
        $imp->yaml_data_object_map_triple(words::IMPORT, $dto, $msg);
        $this->assertFalse($msg->is_ok(), $test_name);
        $this->assertStringContainsString(words::IMPORT, $msg->log_test_txt, $test_name);
    }

    public function test_status_text_and_summary(): void
    {
        $test_name = 'the status names the number of the imported words';
        $imp = new import();
        $imp->words_done = self::WORDS_DONE;
        $sta_txt = $imp->status_text()->text();
        $this->assertSame(self::WORDS_STATUS, $sta_txt, $test_name);

        $test_name = 'the status of an import without objects is empty';
        $imp = new import();
        $sta_txt = $imp->status_text()->text();
        $this->assertSame('', $sta_txt, $test_name);

        $test_name = 'the summary names the number of the imported users';
        $imp = new import();
        $imp->users_done = self::USERS_DONE;
        $usr_cnt = (string)self::USERS_DONE;
        $sum_txt = $imp->summary();
        $this->assertStringContainsString($usr_cnt, $sum_txt, $test_name);

        $test_name = 'the summary of an import without objects is empty';
        $imp = new import();
        $sum_txt = $imp->summary();
        $this->assertSame('', $sum_txt, $test_name);
    }

    public function test_step_main_start(): void
    {
        $test_name = 'a main step keeps its name and its estimated time';
        $imp = new import();
        $imp->step_main_start(msg_id::DECODED, self::STEP_SEC);
        $this->assertSame(msg_id::DECODED, $imp->main_step, $test_name);
        $this->assertSame(self::STEP_SEC, $imp->est_time_main_step, $test_name);

        $test_name = 'a main step without name and estimate has neither';
        $imp = new import();
        $imp->step_main_start();
        $this->assertSame('', $imp->main_step, $test_name);
        $this->assertSame(0.0, $imp->est_time_main_step, $test_name);
    }

    public function test_step_main_end(): void
    {
        $test_name = 'the end of a main step counts its estimated time as done';
        $imp = new import();
        $imp->step_main_start(msg_id::DECODED, self::STEP_SEC);
        $imp->step_main_end();
        $this->assertSame(self::STEP_SEC, $imp->done_time_main_step, $test_name);

        $test_name = 'the end of a main step without estimate adds no done time';
        $imp = new import();
        $imp->step_main_start(msg_id::DECODED);
        $imp->step_main_end();
        $this->assertSame(0.0, $imp->done_time_main_step, $test_name);
    }

    public function test_step_start(): void
    {
        $test_name = 'a step keeps its name, class, objects and estimated time';
        $imp = new import();
        $imp->step_start(msg_id::SAVE, word::class, self::STEP_OBJECTS, self::STEP_SEC);
        $this->assertSame(msg_id::SAVE, $imp->step, $test_name);
        $this->assertSame(word::class, $imp->class, $test_name);
        $this->assertEquals(self::STEP_OBJECTS, $imp->micro_steps, $test_name);
        $this->assertSame(self::STEP_SEC, $imp->est_time_step, $test_name);

        $test_name = 'a step without class and objects has neither';
        $imp = new import();
        $imp->step_start(msg_id::SAVE);
        $this->assertSame('', $imp->class, $test_name);
        $this->assertEquals(0, $imp->micro_steps, $test_name);
    }

    public function test_step_end(): void
    {
        $test_name = 'the end of a step counts its estimated time as done';
        $imp = new import();
        $imp->step_start(msg_id::SAVE, word::class, self::STEP_OBJECTS, self::STEP_SEC);
        $imp->step_end();
        $this->assertSame(self::STEP_SEC, $imp->done_time_step, $test_name);
        $this->assertSame(0.0, $imp->est_time_step, $test_name);

        $test_name = 'the end of a step that has not started adds no done time';
        $imp = new import();
        $imp->step_end();
        $this->assertSame(0.0, $imp->done_time_step, $test_name);
    }

    public function test_progress_due(): void
    {
        $test_name = 'the progress is due after the response time target';
        $is_due = import::progress_due(self::STEP_SEC, def_shared::FALLBACK_RESPONSE_TIME_TARGET, false);
        $this->assertTrue($is_due, $test_name);

        $test_name = 'the progress is not due right after the last message';
        $is_due = import::progress_due(0, def_shared::FALLBACK_RESPONSE_TIME_TARGET, false);
        $this->assertFalse($is_due, $test_name);

        $test_name = 'a forced progress is due also right after the last message';
        $is_due = import::progress_due(0, def_shared::FALLBACK_RESPONSE_TIME_TARGET, true);
        $this->assertTrue($is_due, $test_name);
    }

    public function test_set_start_time(): void
    {
        $test_name = 'the set start time is the start of the import';
        $imp = new import();
        $imp->set_start_time(self::START_TIME);
        $this->assertSame(self::START_TIME, $imp->start_time, $test_name);

        $test_name = 'a start time that is set again replaces the first one';
        $imp->set_start_time(0);
        $this->assertNotSame(self::START_TIME, $imp->start_time, $test_name);
    }

    public function test_step_note(): void
    {
        global $cfg;
        global $mtr;

        $test_name = 'the start of a step of a long import is noted';
        $cfg = $this->config_stub(null);
        $mtr = new Translator();
        $imp = new import(files::UNITS_FILE);
        $imp->est_time_total = self::LONG_SEC;
        $imp->last_display_time = 0;
        ob_start();
        $imp->step_note(self::NOTE_STEP, triple::class, self::NOTE_OBJECTS);
        $note = ob_get_clean();
        $this->assertStringContainsString(self::NOTE_TEXT, $note, $test_name);

        $test_name = 'the start of a step of a short import is not noted';
        $imp = new import(files::UNITS_FILE);
        $imp->last_display_time = 0;
        ob_start();
        $imp->step_note(self::NOTE_STEP, triple::class, self::NOTE_OBJECTS);
        $note = ob_get_clean();
        $this->assertSame('', $note, $test_name);
    }

    public function test_show_pending_note(): void
    {
        global $cfg;
        global $mtr;

        $test_name = 'the note timer shows the step note that the throttle has skipped';
        $cfg = $this->config_stub(null);
        $mtr = new Translator();
        $imp = new import(files::UNITS_FILE);
        $imp->est_time_total = self::LONG_SEC;
        $imp->last_display_time = self::LAST_LINE_LATER;
        ob_start();
        $imp->step_note(self::NOTE_STEP, triple::class, self::NOTE_OBJECTS);
        $imp->show_pending_note();
        $note = ob_get_clean();
        $this->assertStringContainsString(self::NOTE_RUNNING, $note, $test_name);

        $test_name = 'a shown step note is not shown again';
        ob_start();
        $imp->show_pending_note();
        $note = ob_get_clean();
        $this->assertSame('', $note, $test_name);
    }

    public function test_display_progress(): void
    {
        global $cfg;
        global $mtr;

        $test_name = 'the statistic of an import names the file';
        $cfg = $this->config_stub(null);
        $mtr = new Translator();
        $imp = new import(files::UNITS_FILE);
        ob_start();
        $imp->display_progress(self::STEP_OBJECTS, 0, '', false, true);
        $line = ob_get_clean();
        $this->assertStringContainsString(files::UNITS_FILE, $line, $test_name);

        $test_name = 'a progress line right after the last line is skipped';
        $imp = new import(files::UNITS_FILE);
        $imp->last_display_time = self::LAST_LINE_LATER;
        ob_start();
        $imp->display_progress(self::STEP_OBJECTS);
        $line = ob_get_clean();
        $this->assertSame('', $line, $test_name);
    }

    /**
     * @param bool $can_change true if the pod permits the changes of a user without login (config.yaml)
     * @return object the config of the pod as user::is_blocked reads it
     */
    private function ip_change_stub(bool $can_change): object
    {
        return new class ($can_change) {
            public function __construct(private bool $can_change)
            {
            }

            public function ip_user_can_change(): bool
            {
                return $this->can_change;
            }
        };
    }

    /**
     * needs the profiles of the system of setUp
     * @return user a user without login with an id, whom the pod knows only by the ip of the request
     */
    private function ip_user(): user
    {
        $usr = CfgSandboxFixture::user_ip_only();
        $usr->set(self::IP_USER_ID, self::IP_USER_NAME);
        return $usr;
    }

    /**
     * @param float|null $val the configured value or null if the config does not have it
     * @return object the config that answers each get_by with the value or else with the default of the caller
     */
    private function config_stub(?float $val): object
    {
        return new class ($val) {
            public function __construct(private ?float $val)
            {
            }

            public function get_by(array $names, int|float|string|null $default = null): int|float|string|null
            {
                return $this->val ?? $default;
            }
        };
    }

}
