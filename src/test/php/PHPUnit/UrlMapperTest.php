<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\main\php\web\helper\url_mapper;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class UrlMapperTest extends TestCase
{
    // a url key that has no human-readable twin in url_var::HUMAN_TO_STD
    private const string VAR_UNKNOWN = '__unknown__';

    public function test_array_to_url(): void
    {
        $test_name = 'the url rows are joined to the url parameters';
        $url_map = new url_mapper();
        $url_lst = [
            [url_var::NAME, word_names::MATH],
            [url_var::ID, (string)word_names::MATH_ID, true],
        ];
        $url = $url_map->array_to_url($url_lst);
        $exp = url_var::NAME . url_var::EQ . word_names::MATH . url_var::ADD
            . url_var::ID . url_var::EQ . word_names::MATH_ID;
        $this->assertSame($exp, $url, $test_name);

        $test_name = 'a url row without a parameter is left out';
        $url_lst = [
            [url_var::NAME, null],
            [url_var::ID, (string)word_names::MATH_ID, true],
        ];
        $url = $url_map->array_to_url($url_lst);
        $this->assertSame(url_var::ID . url_var::EQ . word_names::MATH_ID, $url, $test_name);

        $test_name = 'no url rows give an empty url';
        $url = $url_map->array_to_url([]);
        $this->assertSame('', $url, $test_name);
    }

    public function test_language_of_url(): void
    {
        $test_name = 'the language of a standard url';
        $url_map = new url_mapper();
        $url_arr = [url_var::MASK => views::START_CODE, url_var::LANGUAGE => languages::TRANSLATE];
        $lan = $url_map->language_of_url($url_arr);
        $this->assertSame(languages::TRANSLATE, $lan, $test_name);

        $test_name = 'the language of a human-readable url';
        $url_arr = [url_var::MASK_HUMAN => views::START_CODE, url_var::LANGUAGE_HUMAN => languages::TRANSLATE];
        $lan = $url_map->language_of_url($url_arr);
        $this->assertSame(languages::TRANSLATE, $lan, $test_name);

        $test_name = 'a url without language names none';
        $url_arr = [url_var::MASK => views::START_CODE];
        $lan = $url_map->language_of_url($url_arr);
        $this->assertNull($lan, $test_name);

        $test_name = 'a human-readable url with the standard language key names none';
        $url_arr = [url_var::MASK_HUMAN => views::START_CODE, url_var::LANGUAGE => languages::TRANSLATE];
        $lan = $url_map->language_of_url($url_arr);
        $this->assertNull($lan, $test_name);

        $test_name = 'an empty language names none';
        $url_arr = [url_var::MASK => views::START_CODE, url_var::LANGUAGE => ''];
        $lan = $url_map->language_of_url($url_arr);
        $this->assertNull($lan, $test_name);
    }

    public function test_name_to_human(): void
    {
        $test_name = 'a standard url key is named by its human-readable twin';
        $url_map = new url_mapper();
        $msg = new user_message();
        $hum_key = $url_map->name_to_human(url_var::LANGUAGE, $msg);
        $is_ok = $msg->is_ok();
        $this->assertSame(url_var::LANGUAGE_HUMAN, $hum_key, $test_name);
        $this->assertTrue($is_ok, $test_name);

        $test_name = 'a key without human-readable twin is kept and reported';
        $msg = new user_message();
        $hum_key = $url_map->name_to_human(self::VAR_UNKNOWN, $msg);
        $has_msg = $msg->has_msg_id(msg_id::URL_KEY_MISSING);
        $this->assertSame(self::VAR_UNKNOWN, $hum_key, $test_name);
        $this->assertTrue($has_msg, $test_name);
    }
}
