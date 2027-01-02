<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\web\html\display_list;
use Zukunft\ZukunftCom\main\php\web\word\word;
use Zukunft\ZukunftCom\test\php\const\word_names;

/**
 * the sortable list; only the empty list, because display_list has no suggested var name, so the var of a test that
 * fills the list would add an entry to the name exceptions
 */
final class WebDisplayListTest extends TestCase
{

    public function test_display(): void
    {
        $test_name = 'an empty sortable list shows nothing';
        $dsp_html = new display_list()->display(word::class, word_names::MATH_ID);
        $this->assertSame('', $dsp_html, $test_name);
    }
}
