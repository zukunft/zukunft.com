<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\calc\arithmetic;
use Zukunft\ZukunftCom\main\php\shared\const\chars;
use Zukunft\ZukunftCom\main\php\shared\const\values;

final class ArithmeticTest extends TestCase
{

    // the float noise that is ignored if a calculated number is compared
    private const float FLOAT_NOISE = 1e-9;
    // an addition followed by a multiplication, which is calculated first
    private const string TXT_ADD_MUL = '2 + 3 * 4';
    private const float NUM_ADD_MUL = 14.0;
    // the same with brackets around the addition, which is then calculated first
    private const string TXT_BRACKET_ADD_MUL = '(2 + 3) * 4';
    private const float NUM_BRACKET_ADD_MUL = 20.0;
    // a division without remainder
    private const string TXT_DIV = '10 / 5';
    private const float NUM_DIV = 2.0;
    // a power of a power, which is 2 ^ 9 and not 8 ^ 2
    private const string TXT_POW_POW = '2 ^ 3 ^ 2';
    private const float NUM_POW_POW = 512.0;
    // the higher and the lower number of the min and the max function
    private const float NUM_HIGH = 207.4;
    private const float NUM_LOW = 157.5;
    private const string TXT_MIN = chars::FUNC_MIN . '(' . self::NUM_HIGH . ' ; ' . self::NUM_LOW . ')';
    private const string TXT_MAX = chars::FUNC_MAX . '(' . self::NUM_HIGH . ' ; ' . self::NUM_LOW . ')';
    // the sum of three numbers
    private const string TXT_SUM = chars::FUNC_SUM . '(1 ; 2 ; 3)';
    private const float NUM_SUM = 6.0;
    // an if function with a true condition and a division by zero in the else branch
    private const float NUM_IF_THEN = 10.0;
    private const string TXT_IF = chars::FUNC_IF . '(1 = 1 ; ' . self::NUM_IF_THEN . ' ; 20 / 0)';
    // the formula texts that cannot be calculated
    private const string TXT_DIV_ZERO = '10 / 0';
    private const string TXT_BRACKET_NOT_CLOSED = '2 + (3';
    private const string TXT_UNKNOWN_WORD = '2 + 3 foo';
    private const string TXT_ZERO_POW_NEGATIVE = '0 ^ -1';
    // a function name that arithmetic does not know
    private const string FUNC_UNKNOWN = 'unknown_fn';
    // a list function of the operand, of numbers and of a formula
    private const string TXT_LIST_OPERAND = chars::FUNC_SUM . '(x)';
    private const string TXT_LIST_NUMBERS = chars::FUNC_SUM . '(1;2)';
    private const string TXT_LIST_FORMULA = chars::FUNC_SUM . '(x * 2)';

    public function test_basic_precedence_and_brackets(): void
    {
        $test_name = 'the multiplication is calculated before the addition';
        $calc = new arithmetic();
        $result = $calc->calc(self::TXT_ADD_MUL);
        $this->assertEqualsWithDelta(self::NUM_ADD_MUL, $result, self::FLOAT_NOISE, $test_name);

        $test_name = 'the brackets are calculated before the multiplication';
        $result = $calc->calc(self::TXT_BRACKET_ADD_MUL);
        $this->assertEqualsWithDelta(self::NUM_BRACKET_ADD_MUL, $result, self::FLOAT_NOISE, $test_name);

        $test_name = 'a division';
        $result = $calc->calc(self::TXT_DIV);
        $this->assertEqualsWithDelta(self::NUM_DIV, $result, self::FLOAT_NOISE, $test_name);
    }

    public function test_power_is_right_associative(): void
    {
        $test_name = 'the power is calculated from the right';
        $calc = new arithmetic();
        $result = $calc->calc(self::TXT_POW_POW);
        $this->assertEqualsWithDelta(self::NUM_POW_POW, $result, self::FLOAT_NOISE, $test_name);

        $test_name = 'zero to a negative power is not a number';
        $this->assertTrue(is_nan(arithmetic::power_of(0.0, -1.0)), $test_name);
    }

    public function test_functions_positive(): void
    {
        $test_name = 'the min function returns the lower number';
        $calc = new arithmetic();
        $result = $calc->calc(self::TXT_MIN);
        $this->assertEqualsWithDelta(self::NUM_LOW, $result, self::FLOAT_NOISE, $test_name);

        $test_name = 'the max function returns the higher number';
        $result = $calc->calc(self::TXT_MAX);
        $this->assertEqualsWithDelta(self::NUM_HIGH, $result, self::FLOAT_NOISE, $test_name);

        $test_name = 'the sum function adds all numbers';
        $result = $calc->calc(self::TXT_SUM);
        $this->assertEqualsWithDelta(self::NUM_SUM, $result, self::FLOAT_NOISE, $test_name);

        $test_name = 'the if function calculates only the selected branch';
        $result = $calc->calc(self::TXT_IF);
        $this->assertEqualsWithDelta(self::NUM_IF_THEN, $result, self::FLOAT_NOISE, $test_name);
    }

    public function test_invalid_and_division_by_zero_return_null(): void
    {
        $test_name = 'a division by zero is null';
        $calc = new arithmetic();
        $this->assertNull($calc->calc(self::TXT_DIV_ZERO), $test_name);

        $test_name = 'a missing closing bracket is null';
        $this->assertNull($calc->calc(self::TXT_BRACKET_NOT_CLOSED), $test_name);

        $test_name = 'an unknown word is null';
        $this->assertNull($calc->calc(self::TXT_UNKNOWN_WORD), $test_name);

        $test_name = 'zero to a negative power in a formula is null';
        $this->assertNull($calc->calc(self::TXT_ZERO_POW_NEGATIVE), $test_name);

        $test_name = 'an unknown function is not a number';
        $this->assertTrue(is_nan(arithmetic::one_number(self::FUNC_UNKNOWN, 1.0)), $test_name);

        $test_name = 'a logarithm to the base one is not a number';
        $this->assertTrue(is_nan(arithmetic::log_number([values::PI, 1.0])), $test_name);
    }

    public function test_list_args_are_plain_positive_and_negative(): void
    {
        $test_name = 'a list function of the operand is plain';
        $this->assertTrue(arithmetic::list_args_are_plain(self::TXT_LIST_OPERAND), $test_name);

        $test_name = 'a list function of numbers is plain';
        $this->assertTrue(arithmetic::list_args_are_plain(self::TXT_LIST_NUMBERS), $test_name);

        $test_name = 'a list function of a formula is not plain';
        $this->assertFalse(arithmetic::list_args_are_plain(self::TXT_LIST_FORMULA), $test_name);
    }

}
