<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\api;
use Zukunft\ZukunftCom\main\php\shared\const\sources;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\const\values;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\enum\sys_log_statuum;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\main\php\web\helper\data_object;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\web\ref\source_list;
use Zukunft\ZukunftCom\main\php\web\system\sys_log_list;
use Zukunft\ZukunftCom\main\php\web\system\system_time_list;
use Zukunft\ZukunftCom\main\php\web\types\type_lists;
use Zukunft\ZukunftCom\main\php\web\user\user_log_sum_list;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\verb\verb_list;

/**
 * the frontend objects and lists filled by the api message of the backend
 */
final class WebSetFromJsonTest extends TestCase
{
    // the type lists that the api message of the frontend type cache must contain
    private const array TYPE_LIST_KEYS = [
        api::JSON_LIST_USER_PROFILES,
        api::JSON_LIST_PHRASE_TYPES,
        api::JSON_LIST_FORMULA_TYPES,
        api::JSON_LIST_FORMULA_LINK_TYPES,
        api::JSON_LIST_VIEW_TYPES,
        api::JSON_LIST_VIEW_STYLES,
        api::JSON_LIST_VIEW_LINK_TYPES,
        api::JSON_LIST_VIEW_RELATION_TYPES,
        api::JSON_LIST_COMPONENT_TYPES,
        api::JSON_LIST_COMPONENT_LINK_TYPES,
        api::JSON_LIST_COMPONENT_POSITION_TYPES,
        api::JSON_LIST_SOURCE_TYPES,
        api::JSON_LIST_REF_TYPES,
        api::JSON_LIST_SHARE_TYPES,
        api::JSON_LIST_PROTECTION_TYPES,
        api::JSON_LIST_LANGUAGES,
        api::JSON_LIST_LANGUAGE_FORMS,
        api::JSON_LIST_VERBS,
        api::JSON_LIST_SYS_LOG_LEVELS,
        api::JSON_LIST_SYS_LOG_STATUUS,
        api::JSON_LIST_JOB_TYPES,
        api::JSON_LIST_JOB_STATUUS,
        api::JSON_LIST_CHANGE_LOG_ACTIONS,
        api::JSON_LIST_CHANGE_LOG_TABLES,
        api::JSON_LIST_CHANGE_LOG_FIELDS,
    ];
    // the id of a system log entry or a slow request, which has no database row in this db-free test
    private const int LOG_ID = 1;

    public function test_set_from_json(): void
    {
        $test_name = 'the data of a page gets the words of the api message';
        $msg = new user_message();
        $dto = new data_object();
        $ok = $dto->set_from_json($this->json_list([$this->word_json()]), $msg);
        $wrd_lst = $dto->word_list();
        $wrd_cnt = $wrd_lst->count();
        $this->assertTrue($ok, $test_name);
        $this->assertSame(1, $wrd_cnt, $test_name);

        $test_name = 'the data of a page of an empty api message is reported as empty';
        $dto = new data_object();
        $ok = $dto->set_from_json('', $msg);
        $is_reported = $msg->has_msg_id(msg_id::API_MESSAGE_EMPTY);
        $this->assertFalse($ok, $test_name);
        $this->assertTrue($is_reported, $test_name);
        $msg->reset();

        $test_name = 'a phrase gets the id and the name of the api message';
        $phr = new phrase();
        $ok = $phr->set_from_json(json_encode($this->word_json()), $msg);
        $phr_name = $phr->name();
        $this->assertTrue($ok, $test_name);
        $this->assertSame(words::MATH, $phr_name, $test_name);

        $test_name = 'a phrase of an empty api message is reported as empty';
        $phr = new phrase();
        $ok = $phr->set_from_json('', $msg);
        $is_reported = $msg->has_msg_id(msg_id::API_MESSAGE_EMPTY);
        $this->assertFalse($ok, $test_name);
        $this->assertTrue($is_reported, $test_name);
    }

    public function test_set_lists_from_json(): void
    {
        $test_name = 'a list gets the entries of the api message';
        $src_lst = new source_list();
        $src_json = [json_fields::ID => sources::SIB_ID, json_fields::NAME => sources::SIB];
        $lst_msg = $src_lst->set_from_json(json_encode([$src_json]));
        $src_cnt = $src_lst->count();
        $is_ok = $lst_msg->is_ok();
        $this->assertSame(1, $src_cnt, $test_name);
        $this->assertTrue($is_ok, $test_name);

        $test_name = 'a list of an empty api message is reported as empty';
        $src_lst = new source_list();
        $lst_msg = $src_lst->set_from_json('');
        $is_reported = $lst_msg->has_msg_id(msg_id::API_MESSAGE_EMPTY);
        $this->assertTrue($is_reported, $test_name);

        $test_name = 'a phrase of a named list is found by the name of the api message';
        $msg = new user_message();
        $phr_lst = new phrase_list();
        $phr_lst->set_from_json(json_encode([$this->word_json()]));
        $phr = $phr_lst->get_by_name(words::MATH, $msg);
        $phr_id = $phr->id();
        $this->assertSame(words::MATH_ID, $phr_id, $test_name);

        $test_name = 'a phrase without class in the api message of a named list is reported';
        $phr_lst = new phrase_list();
        $phr_json = [json_fields::ID => words::MATH_ID, json_fields::NAME => words::MATH];
        $lst_msg = $phr_lst->set_from_json(json_encode([$phr_json]));
        $is_ok = $lst_msg->is_ok();
        $this->assertFalse($is_ok, $test_name);
    }

    public function test_set_logs_from_json_array(): void
    {
        $test_name = 'a system log list gets the entries of the api json';
        $msg = new user_message();
        $log_lst = new sys_log_list();
        $ok = $log_lst->set_from_json_array([$this->sys_log_json(self::LOG_ID)], $msg);
        $log_cnt = $log_lst->count();
        $this->assertTrue($ok, $test_name);
        $this->assertSame(1, $log_cnt, $test_name);

        $test_name = 'a system log entry without id in the api json is reported';
        $log_lst = new sys_log_list();
        $ok = $log_lst->set_from_json_array([$this->sys_log_json()], $msg);
        $this->assertFalse($ok, $test_name);
        $msg->reset();

        $test_name = 'a list of slow requests gets the requests of the api json';
        $sys_tim_lst = new system_time_list();
        $tim_json = [json_fields::ID => self::LOG_ID, json_fields::TIME_START => values::TIME];
        $ok = $sys_tim_lst->set_from_json_array([$tim_json], $msg);
        $tim_cnt = $sys_tim_lst->count();
        $this->assertTrue($ok, $test_name);
        $this->assertSame(1, $tim_cnt, $test_name);

        $test_name = 'a slow request without id in the api json is reported';
        $sys_tim_lst = new system_time_list();
        $ok = $sys_tim_lst->set_from_json_array([[json_fields::TIME_START => values::TIME]], $msg);
        $this->assertFalse($ok, $test_name);
        $msg->reset();

        $test_name = 'a list of the session sums gets the users of the api json';
        $usr_log_sum_lst = new user_log_sum_list();
        $sum_json = [json_fields::ID => users::SYSTEM_TEST_ID, json_fields::NAME => users::SYSTEM_TEST_NAME];
        $ok = $usr_log_sum_lst->set_from_json_array([$sum_json], $msg);
        $sum_cnt = $usr_log_sum_lst->count();
        $this->assertTrue($ok, $test_name);
        $this->assertSame(1, $sum_cnt, $test_name);

        $test_name = 'a session sum without user id in the api json is not added';
        $usr_log_sum_lst = new user_log_sum_list();
        $sum_json = [json_fields::NAME => users::SYSTEM_TEST_NAME];
        $usr_log_sum_lst->set_from_json_array([$sum_json], $msg);
        $sum_cnt = $usr_log_sum_lst->count();
        $this->assertSame(0, $sum_cnt, $test_name);
    }

    public function test_set_types_from_json_array(): void
    {
        $test_name = 'a verb list gets the verbs of the api json';
        $msg = new user_message();
        $vrb_lst = new verb_list();
        $vrb_json = WebSmallFixture::type_json(verbs::IS_ID, verbs::IS, verbs::IS_NAME);
        $ok = $vrb_lst->set_from_json_array([$vrb_json], $msg);
        $vrb = $vrb_lst->get(verbs::IS_ID);
        $vrb_name = $vrb->name();
        $this->assertTrue($ok, $test_name);
        $this->assertSame(verbs::IS_NAME, $vrb_name, $test_name);

        $test_name = 'a verb without id in the api json is reported and not added';
        $vrb_lst = new verb_list();
        $vrb_json = [json_fields::CODE_ID => verbs::IS, json_fields::NAME => verbs::IS_NAME];
        $ok = $vrb_lst->set_from_json_array([$vrb_json], $msg);
        $vrb_cnt = count($vrb_lst->lst());
        $this->assertFalse($ok, $test_name);
        $this->assertSame(0, $vrb_cnt, $test_name);
        $msg->reset();

        $test_name = 'the type cache gets the phrase types of the api json';
        $typ_lst = new type_lists();
        $ok = $typ_lst->set_from_json_array($this->type_lists_json(), $msg);
        $typ_id = $typ_lst->phr_typ->id(phrase_types::MEASURE);
        $this->assertTrue($ok, $test_name);
        $this->assertSame(phrase_types::MEASURE_ID, $typ_id, $test_name);

        $test_name = 'a type cache json without the user profiles is reported';
        $typ_lst = new type_lists();
        $api_json = $this->type_lists_json();
        unset($api_json[api::JSON_LIST_USER_PROFILES]);
        $ok = $typ_lst->set_from_json_array($api_json, $msg);
        $this->assertFalse($ok, $test_name);
    }

    /**
     * @param array $wrd_lst_json the api json of the words of the page
     * @return string the api message of the data of a page with the given words
     */
    private function json_list(array $wrd_lst_json): string
    {
        return json_encode([json_fields::WORDS => $wrd_lst_json]);
    }

    /**
     * @return array the api json of the word mathematics
     */
    private function word_json(): array
    {
        return [
            json_fields::OBJECT_CLASS => json_fields::CLASS_WORD,
            json_fields::ID => words::MATH_ID,
            json_fields::NAME => words::MATH,
        ];
    }

    /**
     * @param int|null $id the id of the log entry, null for a json without id
     * @return array the api json of an open system log entry at values::TIME
     */
    private function sys_log_json(?int $id = null): array
    {
        $log_json = [
            json_fields::TIME => values::TIME,
            json_fields::TEXT => '',
            json_fields::STATUS => sys_log_statuum::OPEN_ID,
        ];
        if ($id !== null) {
            $log_json[json_fields::ID] = $id;
        }
        return $log_json;
    }

    /**
     * @return array the api json of the type cache with all type lists empty except the phrase type measure
     */
    private function type_lists_json(): array
    {
        $api_json = array_fill_keys(self::TYPE_LIST_KEYS, []);
        $api_json[api::JSON_LIST_PHRASE_TYPES] = [
            WebSmallFixture::type_json(phrase_types::MEASURE_ID, phrase_types::MEASURE, phrase_types::MEASURE_NAME),
        ];
        return $api_json;
    }
}
