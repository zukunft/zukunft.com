<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\import\convert_csv;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\const\triples;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class CfgConvertCsvTest extends TestCase
{
    // the phrase of a minimal csv format, the group of its columns, its only column item and the header of the column
    private const string CSV_FORMAT = 'phpunit csv';
    private const string CSV_COLUMNS = 'phpunit csv columns';
    private const string CSV_ITEM = 'phpunit csv quantity';
    private const string CSV_HEADER = 'Quantity';

    public function test_is_template(): void
    {
        $test_name = 'a value with a column item is written per row';
        $fmt_conv = $this->minimal_format();
        $is_template = $fmt_conv->is_template([json_fields::WORDS => [self::CSV_ITEM]]);
        $this->assertTrue($is_template, $test_name);

        $test_name = 'a value without column item and triple template is no template';
        $fmt_conv = $this->minimal_format();
        $is_template = $fmt_conv->is_template([json_fields::WORDS => [word_names::PI]]);
        $this->assertFalse($is_template, $test_name);
    }

    /**
     * @return convert_csv the converter of a format with the header start and one column
     */
    private function minimal_format(): convert_csv
    {
        $fmt = [json_fields::TRIPLES => [
            [
                json_fields::EX_FROM => self::CSV_FORMAT,
                json_fields::EX_VERB => verbs::IS_NAME,
                json_fields::EX_TO => triples::CSV_HEADER_START,
                json_fields::DESCRIPTION => self::CSV_HEADER
            ],
            [
                json_fields::NAME => self::CSV_COLUMNS,
                json_fields::EX_FROM => self::CSV_FORMAT,
                json_fields::EX_VERB => verbs::IS_NAME,
                json_fields::EX_TO => triples::CSV_COLUMN
            ],
            [
                json_fields::NAME => self::CSV_ITEM,
                json_fields::EX_FROM => self::CSV_COLUMNS,
                json_fields::EX_VERB => verbs::IS_NAME,
                json_fields::EX_TO => self::CSV_HEADER,
                json_fields::DESCRIPTION => self::CSV_HEADER
            ],
        ]];
        $fmt_conv = new convert_csv();
        $fmt_conv->set_format($fmt, self::CSV_FORMAT, new user_message(new user())); // not reported: the format is ok
        return $fmt_conv;
    }

}
