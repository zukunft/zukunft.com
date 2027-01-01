<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\web\helper\data_object;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase_data;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class WebFillTest extends TestCase
{
    // the id of the value of the answer, which the request cache only uses as key
    private const int VALUE_ID = 1;

    public function test_phrase_data_fill(): void
    {
        $test_name = 'an answer with a word fills the request cache with its phrase';
        $msg = new user_message();
        $dto = $this->request_cache();
        $phd = new phrase_data();
        $phd->fill([json_fields::WORDS => [$this->word_math_json()]], $dto, $msg);
        $cnt = $dto->phr_lst->count();
        $this->assertSame(1, $cnt, $test_name);

        $test_name = 'a value of a phrase that the answer does not contain is reported';
        $json = [json_fields::WORDS => [$this->word_math_json()], json_fields::VALUES => [$this->value_pi_json()]];
        $phd->fill($json, $this->request_cache(), $msg);
        $this->assertStringContainsString(word_names::PI, $msg->text(), $test_name);
    }

    /**
     * @return data_object the request cache with the phrase types, offline so that nothing is requested from the api
     */
    private function request_cache(): data_object
    {
        $dto = WebPhraseFixture::request_cache();
        $dto->online = false;
        return $dto;
    }

    /**
     * @return array the word mathematics as a phraseData answer lists it
     */
    private function word_math_json(): array
    {
        return [json_fields::ID => words::MATH_ID, json_fields::NAME => words::MATH];
    }

    /**
     * @return array a value of mathematics and pi, of which the answer only contains mathematics
     */
    private function value_pi_json(): array
    {
        return [
            json_fields::ID => self::VALUE_ID,
            json_fields::WORDS => [words::MATH, word_names::PI],
            json_fields::NUMBER => 1
        ];
    }

}
