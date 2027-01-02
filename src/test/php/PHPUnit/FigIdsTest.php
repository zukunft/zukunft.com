<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\formula\fig_ids;

final class FigIdsTest extends TestCase
{

    public function test_empty_string_has_zero_ids(): void
    {
        $ids = new fig_ids('');
        $this->assertSame(0, $ids->count());
        $this->assertSame([], $ids->lst);
    }

    public function test_comma_separated_and_array_inputs(): void
    {
        $ids = new fig_ids('1,2,3');
        $this->assertSame(3, $ids->count());
        $this->assertSame(['1', '2', '3'], $ids->lst);

        $ids = new fig_ids([10, 20]);
        $this->assertSame(2, $ids->count());
        $this->assertSame([10, 20], $ids->lst);
    }

}
