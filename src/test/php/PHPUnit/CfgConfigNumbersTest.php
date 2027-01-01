<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\helper\config_numbers;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\const\triples;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class CfgConfigNumbersTest extends TestCase
{
    // the number of a cached config value
    private const int CFG_NUMBER = 7;
    // the phrase ids by name of a cached config value of a word and a triple, which is negative as a phrase
    private const array PHRASE_IDS = [
        word_names::PI => word_names::PI_ID,
        triple_names::MATH_CONST => -triple_names::MATH_CONST_ID
    ];

    private mixed $sys_keep = null;

    protected function setUp(): void
    {
        global $sys;
        $this->sys_keep = $sys ?? null;
        // the value objects of the config are built with the preloaded types
        CfgSandboxFixture::set_system_cache();
    }

    protected function tearDown(): void
    {
        global $sys;
        $sys = $this->sys_keep;
    }

    public function test_phrase_ids(): void
    {
        $test_name = 'the phrase ids of the cached config are given by name';
        $cfg = new config_numbers(CfgSandboxFixture::user());
        $cfg->set_cache_json([$this->cached_value([$this->word_row(), $this->triple_row()])]);
        $phr_ids = $cfg->phrase_ids();
        $this->assertSame(self::PHRASE_IDS, $phr_ids, $test_name);

        $test_name = 'a phrase of the cached config without name has no id by name';
        $cfg = new config_numbers(CfgSandboxFixture::user());
        $cfg->set_cache_json([$this->cached_value([[json_fields::ID => word_names::PI_ID]])]);
        $phr_ids = $cfg->phrase_ids();
        $this->assertSame([], $phr_ids, $test_name);
    }

    public function test_phrase_code_ids(): void
    {
        $test_name = 'the code ids of the cached config are given by phrase name';
        $cfg = new config_numbers(CfgSandboxFixture::user());
        $cfg->set_cache_json([$this->cached_value([$this->word_row(), $this->code_id_row()])]);
        $code_ids = $cfg->phrase_code_ids();
        $this->assertSame([triples::CSV_HEADER_START => triples::CSV_HEADER_START_CODE_ID], $code_ids, $test_name);

        $test_name = 'a phrase without code id has no code id by name';
        $cfg = new config_numbers(CfgSandboxFixture::user());
        $cfg->set_cache_json([$this->cached_value([$this->word_row()])]);
        $code_ids = $cfg->phrase_code_ids();
        $this->assertSame([], $code_ids, $test_name);
    }

    public function test_fill_from_cache_json(): void
    {
        $test_name = 'the values of the cached config are built on demand';
        $cfg = new config_numbers(CfgSandboxFixture::user());
        $msg = new user_message(CfgSandboxFixture::user());
        $cfg->set_cache_json([$this->cached_value([$this->word_row()])]);
        $cfg->fill_from_cache_json($msg);
        $cnt = $cfg->count();
        $this->assertSame(1, $cnt, $test_name);

        $test_name = 'without cached config no value is built';
        $cfg = new config_numbers(CfgSandboxFixture::user());
        $cfg->fill_from_cache_json($msg);
        $cnt = $cfg->count();
        $this->assertSame(0, $cnt, $test_name);
    }

    /**
     * @param array $phr_rows the phrases of the cached config value
     * @return array the cached config value with the given phrases
     */
    private function cached_value(array $phr_rows): array
    {
        return [json_fields::PHRASES => $phr_rows, json_fields::NUMBER => self::CFG_NUMBER];
    }

    /**
     * @return array the word pi as a phrase of a cached config value
     */
    private function word_row(): array
    {
        return [
            json_fields::ID => word_names::PI_ID,
            json_fields::NAME => word_names::PI,
            json_fields::OBJECT_CLASS => json_fields::CLASS_WORD
        ];
    }

    /**
     * @return array the triple "mathematical constant" as a phrase of a cached config value
     */
    private function triple_row(): array
    {
        return [
            json_fields::ID => triple_names::MATH_CONST_ID,
            json_fields::NAME => triple_names::MATH_CONST,
            json_fields::OBJECT_CLASS => json_fields::CLASS_TRIPLE
        ];
    }

    /**
     * @return array the keyword "csv header start" with its code id as a phrase of a cached config value
     */
    private function code_id_row(): array
    {
        return [
            json_fields::NAME => triples::CSV_HEADER_START,
            json_fields::CODE_ID => triples::CSV_HEADER_START_CODE_ID,
            json_fields::OBJECT_CLASS => json_fields::CLASS_TRIPLE
        ];
    }

}
