<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\service\math\calc_internal;

final class CalcInternalTest extends TestCase
{
    private const array DOUBLE_BRACKETS = [
        '((2))' => 2.0,
        '( (2) )' => 2.0,
        '(((2))) * 3' => 6.0,
        '((1 + 2)) * ((3))' => 9.0,
    ];
    private const array NOT_CLOSED = ['2 * (3 + 4', '(1 + 2) * (3 + 4', '((2)'];
    private const string NO_CONTENT = '(())';

    public function test_double_brackets(): void
    {
        $msg = new user_message();
        $calc = new calc_internal();
        foreach (self::DOUBLE_BRACKETS as $math_text => $expected) {
            $test_name = 'the brackets around a bracket are removed in ' . $math_text;
            $result = $calc->parse($math_text, $msg);
            $this->assertSame($expected, $result, $test_name);
        }
        $this->assertTrue($msg->is_ok(), $test_name);

        $test_name = 'double brackets without a number are reported';
        $result = $calc->parse(self::NO_CONTENT, $msg);
        $this->assertNull($result, $test_name);
        $this->assertFalse($msg->is_ok(), $test_name);
    }

    public function test_bracket_not_closed(): void
    {
        $calc = new calc_internal();
        foreach (self::NOT_CLOSED as $math_text) {
            $test_name = 'the missing closing bracket is reported for ' . $math_text;
            $msg = new user_message();
            $result = $calc->parse($math_text, $msg);
            $this->assertNull($result, $test_name);
            $this->assertFalse($msg->is_ok(), $test_name);
        }
    }

}
