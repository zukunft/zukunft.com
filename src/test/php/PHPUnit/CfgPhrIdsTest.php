<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phr_ids;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class CfgPhrIdsTest extends TestCase
{

    public function test_wrd_ids(): void
    {
        $test_name = 'the word ids are the positive phrase ids';
        $phr_ids = new phr_ids([word_names::ZH_ID], [triple_names::PI_ID]);
        $wrd_ids = $phr_ids->wrd_ids();
        $this->assertSame([word_names::ZH_ID], $wrd_ids, $test_name);

        $test_name = 'a list of only triple ids has no word id';
        $phr_ids = new phr_ids([], [triple_names::PI_ID]);
        $wrd_ids = $phr_ids->wrd_ids();
        $this->assertSame([], $wrd_ids, $test_name);
    }

}
