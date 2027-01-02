<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\import\import_file;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class CfgEchoTest extends TestCase
{

    public function test_echo_import_file(): void
    {
        $test_name = 'the text is shown at once and ends the line';
        $imf = new import_file();
        ob_start();
        $imf->echo(word_names::MATH);
        $shown = ob_get_clean();
        $this->assertSame(word_names::MATH . "\n", $shown, $test_name);

        $test_name = 'an empty text shows only the end of the line';
        $imf = new import_file();
        ob_start();
        $imf->echo('');
        $shown = ob_get_clean();
        $this->assertSame("\n", $shown, $test_name);
    }

}
