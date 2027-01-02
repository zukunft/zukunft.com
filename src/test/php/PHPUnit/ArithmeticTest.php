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
    // the expression before an operand that is the first or a later argument of a list function
    private const string TXT_BEFORE_LIST_ARG = chars::FUNC_SUM . chars::BRACKET_OPEN . ' ';
    private const string TXT_BEFORE_LIST_NEXT_ARG = self::TXT_BEFORE_LIST_ARG . '1 ' . chars::FUNC_ARG_SEPARATOR . ' ';
    // the expression before an operand of a function that is no list function and after a closed list function
    private const string TXT_BEFORE_MIN_ARG = chars::FUNC_MIN . chars::BRACKET_OPEN . ' ';
    private const string TXT_AFTER_LIST = self::TXT_LIST_OPERAND . ' + ';
    // the numbers of TXT_SUM as a list, which sum up to NUM_SUM, and their count, mean and largest number
    private const array NUMS_LIST = [1.0, 2.0, 3.0];
    private const float NUM_LIST_COUNT = 3.0;
    private const float NUM_LIST_MEAN = 2.0;
    private const float NUM_LIST_LARGEST = 3.0;
    // two to the power of three is eight, so the logarithm of eight to the base two is three
    private const float NUM_BASE = 2.0;
    private const float NUM_EXPONENT = 3.0;
    private const float NUM_POWER = 8.0;
    // a hundred and its logarithm to the default base ten
    private const float NUM_HUNDRED = 100.0;
    private const float NUM_LOG_HUNDRED = 2.0;
    // a logarithm needs one or two numbers, so three numbers have no logarithm
    private const array NUMS_TOO_MANY = [self::NUM_POWER, self::NUM_BASE, self::NUM_BASE];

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

    public function test_is_list_argument_positive_and_negative(): void
    {
        $test_name = 'an operand after the bracket of a list function is a list argument';
        $is_lst = arithmetic::is_list_argument(self::TXT_BEFORE_LIST_ARG);
        $this->assertTrue($is_lst, $test_name);

        $test_name = 'an operand after the separator of a list function is a list argument';
        $is_lst = arithmetic::is_list_argument(self::TXT_BEFORE_LIST_NEXT_ARG);
        $this->assertTrue($is_lst, $test_name);

        $test_name = 'an operand of a function that is no list function is no list argument';
        $is_lst = arithmetic::is_list_argument(self::TXT_BEFORE_MIN_ARG);
        $this->assertFalse($is_lst, $test_name);

        $test_name = 'an operand after a closed list function is no list argument';
        $is_lst = arithmetic::is_list_argument(self::TXT_AFTER_LIST);
        $this->assertFalse($is_lst, $test_name);
    }

    public function test_list_number_positive_and_negative(): void
    {
        $test_name = 'the list functions calculate the sum, count, mean, largest and smallest number';
        $sum = arithmetic::list_number(chars::FUNC_SUM, self::NUMS_LIST);
        $cnt = arithmetic::list_number(chars::FUNC_COUNT, self::NUMS_LIST);
        $avg = arithmetic::list_number(chars::FUNC_MEAN, self::NUMS_LIST);
        $max = arithmetic::list_number(chars::FUNC_LARGEST, self::NUMS_LIST);
        $min = arithmetic::list_number(chars::FUNC_SMALLEST, self::NUMS_LIST);
        $this->assertEqualsWithDelta(self::NUM_SUM, $sum, self::FLOAT_NOISE, $test_name);
        $this->assertEqualsWithDelta(self::NUM_LIST_COUNT, $cnt, self::FLOAT_NOISE, $test_name);
        $this->assertEqualsWithDelta(self::NUM_LIST_MEAN, $avg, self::FLOAT_NOISE, $test_name);
        $this->assertEqualsWithDelta(self::NUM_LIST_LARGEST, $max, self::FLOAT_NOISE, $test_name);
        $this->assertEqualsWithDelta(1.0, $min, self::FLOAT_NOISE, $test_name);

        $test_name = 'a function that is no list function is not a number';
        $num = arithmetic::list_number(chars::FUNC_MIN, self::NUMS_LIST);
        $this->assertNan($num, $test_name);

        $test_name = 'the largest and the smallest number of an empty list are not a number';
        $max = arithmetic::list_number(chars::FUNC_LARGEST, []);
        $min = arithmetic::list_number(chars::FUNC_SMALLEST, []);
        $this->assertNan($max, $test_name);
        $this->assertNan($min, $test_name);
    }

    public function test_log_number_positive_and_negative(): void
    {
        $test_name = 'the logarithm without a base is the logarithm to the base ten';
        $num = arithmetic::log_number([self::NUM_HUNDRED]);
        $this->assertEqualsWithDelta(self::NUM_LOG_HUNDRED, $num, self::FLOAT_NOISE, $test_name);

        $test_name = 'the logarithm to a given base';
        $num = arithmetic::log_number([self::NUM_POWER, self::NUM_BASE]);
        $this->assertEqualsWithDelta(self::NUM_EXPONENT, $num, self::FLOAT_NOISE, $test_name);

        $test_name = 'a logarithm to the base zero is not a number';
        $num = arithmetic::log_number([self::NUM_POWER, 0.0]);
        $this->assertNan($num, $test_name);

        $test_name = 'a logarithm without a number is not a number';
        $num = arithmetic::log_number([]);
        $this->assertNan($num, $test_name);

        $test_name = 'a logarithm of too many numbers is not a number';
        $num = arithmetic::log_number(self::NUMS_TOO_MANY);
        $this->assertNan($num, $test_name);
    }

    public function test_one_number_positive_and_negative(): void
    {
        $test_name = 'the absolute number of a negative number is positive';
        $num = arithmetic::one_number(chars::FUNC_ABS, -self::NUM_BASE);
        $this->assertEqualsWithDelta(self::NUM_BASE, $num, self::FLOAT_NOISE, $test_name);

        $test_name = 'the log function is the logarithm to the base ten';
        $num = arithmetic::one_number(chars::FUNC_LOG, self::NUM_HUNDRED);
        $this->assertEqualsWithDelta(self::NUM_LOG_HUNDRED, $num, self::FLOAT_NOISE, $test_name);

        $test_name = 'the square root of a negative number is not a number';
        $num = arithmetic::one_number(chars::FUNC_SQRT, -1.0);
        $this->assertNan($num, $test_name);

        $test_name = 'the natural logarithm of zero is not finite';
        $num = arithmetic::one_number(chars::FUNC_LN, 0.0);
        $this->assertInfinite($num, $test_name);
    }

    public function test_power_of_positive_and_negative(): void
    {
        $test_name = 'a number to the power of a number';
        $num = arithmetic::power_of(self::NUM_BASE, self::NUM_EXPONENT);
        $this->assertEqualsWithDelta(self::NUM_POWER, $num, self::FLOAT_NOISE, $test_name);

        $test_name = 'a root of a negative number is not a number';
        $num = arithmetic::power_of(-self::NUM_POWER, 1 / self::NUM_EXPONENT);
        $this->assertNan($num, $test_name);
    }

    public function test_mean_empty_and_sec_functions(): void
    {
        $this->assertTrue(is_nan(arithmetic::list_number('mean', [])));
        $this->assertEqualsWithDelta(3.0, arithmetic::list_number('mean', [2.0, 4.0]), 1e-9);
        $this->assertEqualsWithDelta(1.0, arithmetic::one_number('sec', 0.0), 1e-9);
    }

}
