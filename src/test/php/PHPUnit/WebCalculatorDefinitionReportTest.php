<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\web\component\execute\calculator_definition_report;
use Zukunft\ZukunftCom\test\php\const\word_names;

/**
 * the page phrase and the ids of the data of the calculator editor, from which the definition report is created
 */
final class WebCalculatorDefinitionReportTest extends TestCase
{
    // the words of the data, of which the editor has added the last one without id
    private const array WORDS_WITH_NEW = [
        json_fields::WORDS => [
            [json_fields::ID => word_names::MATH_ID, json_fields::NAME => word_names::MATH],
            [json_fields::ID => word_names::PI_ID, json_fields::NAME => word_names::PI],
            [json_fields::NAME => word_names::CITY],
        ]
    ];
    private const array WORDS_SAVED = [
        json_fields::WORDS => [
            [json_fields::ID => word_names::MATH_ID, json_fields::NAME => word_names::MATH],
            [json_fields::ID => word_names::PI_ID, json_fields::NAME => word_names::PI],
        ]
    ];
    // the new word gets the id above the highest id of the words
    private const int NEW_WORD_ID = word_names::PI_ID + 1;
    private const int NEW_WORD_POS = 2;

    public function test_page_name(): void
    {
        $test_name = 'the page phrase is the phrase that the selection names';
        $rpt = new calculator_definition_report();
        $name = $rpt->page_name([json_fields::SELECTION => [word_names::MATH]]);
        $this->assertSame(word_names::MATH, $name, $test_name);

        $test_name = 'the page phrase of a selection as object is the name of the object';
        $name = $rpt->page_name([json_fields::SELECTION => [[json_fields::NAME => word_names::MATH]]]);
        $this->assertSame(word_names::MATH, $name, $test_name);

        $test_name = 'data without selection has no page phrase';
        $name = $rpt->page_name([]);
        $this->assertSame('', $name, $test_name);
    }

    public function test_with_ids(): void
    {
        $test_name = 'a word that the editor has added gets the id above the ids of the words';
        $rpt = new calculator_definition_report();
        $doc = $rpt->with_ids(self::WORDS_WITH_NEW);
        $new_id = $doc[json_fields::WORDS][self::NEW_WORD_POS][json_fields::ID];
        $this->assertSame(self::NEW_WORD_ID, $new_id, $test_name);

        $test_name = 'data whose objects all have an id stays unchanged';
        $doc = $rpt->with_ids(self::WORDS_SAVED);
        $this->assertSame(self::WORDS_SAVED, $doc, $test_name);
    }
}
