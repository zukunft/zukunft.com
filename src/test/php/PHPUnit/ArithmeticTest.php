<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\calc\arithmetic;

final class ArithmeticTest extends TestCase
{

    public function test_basic_precedence_and_brackets(): void
    {
        $calc = new arithmetic();
        $this->assertEqualsWithDelta(14.0, $calc->calc('2 + 3 * 4'), 1e-9);
        $this->assertEqualsWithDelta(20.0, $calc->calc('(2 + 3) * 4'), 1e-9);
        $this->assertEqualsWithDelta(2.0, $calc->calc('10 / 5'), 1e-9);
    }

    public function test_power_is_right_associative(): void
    {
        $calc = new arithmetic();
        $this->assertEqualsWithDelta(512.0, $calc->calc('2 ^ 3 ^ 2'), 1e-9);
        $this->assertTrue(is_nan(arithmetic::power_of(0.0, -1.0)));
    }

    public function test_functions_positive(): void
    {
        $calc = new arithmetic();
        $this->assertEqualsWithDelta(157.5, $calc->calc('min(207.4 ; 157.5)'), 1e-9);
        $this->assertEqualsWithDelta(207.4, $calc->calc('max(207.4 ; 157.5)'), 1e-9);
        $this->assertEqualsWithDelta(6.0, $calc->calc('sum(1 ; 2 ; 3)'), 1e-9);
        $this->assertEqualsWithDelta(10.0, $calc->calc('if(1 = 1 ; 10 ; 20 / 0)'), 1e-9);
    }

    public function test_invalid_and_division_by_zero_return_null(): void
    {
        $calc = new arithmetic();
        $this->assertNull($calc->calc('10 / 0'));
        $this->assertNull($calc->calc('2 + (3'));
        $this->assertNull($calc->calc('2 + 3 foo'));
        $this->assertNull($calc->calc('0 ^ -1'));
        $this->assertTrue(is_nan(arithmetic::one_number('unknown_fn', 1.0)));
        $this->assertTrue(is_nan(arithmetic::log_number([10.0, 1.0])));
    }

    public function test_list_args_are_plain_positive_and_negative(): void
    {
        $this->assertTrue(arithmetic::list_args_are_plain('sum(x)'));
        $this->assertTrue(arithmetic::list_args_are_plain('sum(1;2)'));
        $this->assertFalse(arithmetic::list_args_are_plain('sum(x * 2)'));
    }

    public function test_mean_empty_and_sec_functions(): void
    {
        $this->assertTrue(is_nan(arithmetic::list_number('mean', [])));
        $this->assertEqualsWithDelta(3.0, arithmetic::list_number('mean', [2.0, 4.0]), 1e-9);
        $this->assertEqualsWithDelta(1.0, arithmetic::one_number('sec', 0.0), 1e-9);
    }

}
