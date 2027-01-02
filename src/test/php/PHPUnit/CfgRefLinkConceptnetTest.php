<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\ref\ref_link_conceptnet;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class CfgRefLinkConceptnetTest extends TestCase
{
    // the conceptnet key of word_names::UNITED_KINGDOM, which no const of the main code names
    private const string UNITED_KINGDOM_KEY = 'united_kingdom';

    public function test_concept_key(): void
    {
        $test_name = 'the concept key of a name with a blank is lower case with an underscore';
        $cpn = new ref_link_conceptnet();
        $key = $cpn->concept_key(word_names::UNITED_KINGDOM);
        $this->assertSame(self::UNITED_KINGDOM_KEY, $key, $test_name);

        $test_name = 'a lower case name without blank is its own concept key';
        $key = $cpn->concept_key(word_names::CITY);
        $this->assertSame(word_names::CITY, $key, $test_name);
    }

}
