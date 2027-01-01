<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\const\files;
use Zukunft\ZukunftCom\main\php\cfg\import\known_phrases;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class CfgKnownPhrasesTest extends TestCase
{

    private mixed $sys_keep = null;

    protected function setUp(): void
    {
        global $sys;
        $this->sys_keep = $sys ?? null;
        // a log entry would open the database, so it is only counted, which a test can read
        $sys = CfgPhraseFixture::system_cache();
    }

    protected function tearDown(): void
    {
        global $sys;
        $sys = $this->sys_keep;
    }

    public function test_has(): void
    {
        $test_name = 'a word of the main data is known';
        $knw = new known_phrases();
        $knw->add_json([json_fields::WORDS => [[json_fields::NAME => word_names::AFRICA]]]);
        $has_name = $knw->has(word_names::AFRICA);
        $this->assertTrue($has_name, $test_name);

        $test_name = 'a word that is not in the main data is not known';
        $has_name = $knw->has(word_names::ZH);
        $this->assertFalse($has_name, $test_name);
    }

    public function test_add_json(): void
    {
        $test_name = 'a triple of the json is known by its name with its link';
        $trp_json = $this->triple_json_zh();
        $knw = new known_phrases();
        $knw->add_json([json_fields::TRIPLES => [$trp_json]]);
        $trp_decl = $knw->triple(triple_names::CITY_ZH);
        $this->assertSame($trp_json, $trp_decl, $test_name);

        $test_name = 'a triple without verb is not added';
        $trp_json = $this->triple_json_zh();
        unset($trp_json[json_fields::EX_VERB]);
        $knw = new known_phrases();
        $knw->add_json([json_fields::TRIPLES => [$trp_json]]);
        $trp_decl = $knw->triple(triple_names::CITY_ZH);
        $this->assertSame([], $trp_decl, $test_name);
    }

    public function test_json_files(): void
    {
        $test_name = 'the json files of the main data include the units';
        $knw = new known_phrases();
        $units_path = realpath(files::MESSAGE_PATH . files::UNITS_FILE);
        $file_paths = $knw->json_files(files::MESSAGE_PATH, []);
        $this->assertContains($units_path, $file_paths, $test_name);

        $test_name = 'a skipped json file is not listed';
        $file_paths = $knw->json_files(files::MESSAGE_PATH, [$units_path]);
        $this->assertNotContains($units_path, $file_paths, $test_name);
    }

    public function test_add_files(): void
    {
        global $sys;

        $test_name = 'the words of a readable json file are known';
        $knw = new known_phrases();
        $is_read = $knw->add_files([files::MESSAGE_PATH . files::UNITS_FILE]);
        $has_name = $knw->has(words::MATH);
        $this->assertTrue($is_read, $test_name);
        $this->assertTrue($has_name, $test_name);

        $test_name = 'a file that is no json is reported to the admin';
        $knw = new known_phrases();
        $is_read = $knw->add_files([files::SYSTEM_CONFIG]);
        $err_cnt = $sys->errors;
        $this->assertFalse($is_read, $test_name);
        $this->assertSame(1, $err_cnt, $test_name);
    }

    /**
     * @return array the import json of the triple "Zurich (city)" in the order of the declaration of known_phrases
     */
    private function triple_json_zh(): array
    {
        return [
            json_fields::NAME => triple_names::CITY_ZH,
            json_fields::EX_FROM => word_names::ZH,
            json_fields::EX_VERB => verbs::IS_NAME,
            json_fields::EX_TO => word_names::CITY,
        ];
    }

}
