<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\calc\prior_operand;

final class PriorOperandTest extends TestCase
{

    public function test_with_link_handles_duplicates_and_conflicts(): void
    {
        $links = prior_operand::with_link([], 'LISN', 'LISP');
        $links = prior_operand::with_link($links, 'LISN', 'LISP');
        $this->assertSame(['LISN' => 'LISP'], $links);

        $conflict = prior_operand::with_link($links, 'LISN', 'OTHER');
        $this->assertSame(['LISN' => prior_operand::UNCLEAR], $conflict);
    }

    public function test_select_replaces_prior_and_chain_phrase_positive(): void
    {
        $pri = new prior_operand(['LISN' => 'LISP']);
        [$names, $ctx] = $pri->select(['deviation', 'prior'], ['LISN', 'CHF']);
        $this->assertSame(['deviation', 'LISP'], $names);
        $this->assertSame(['CHF', 'LISP'], $ctx);
    }

    public function test_select_leaves_non_chain_or_ambiguous_operands_unchanged_negative(): void
    {
        $pri = new prior_operand(['LISN' => 'LISP', 'BAD' => prior_operand::UNCLEAR]);

        $this->assertSame([['prior'], ['LISN']], $pri->select(['prior'], ['LISN']));
        $this->assertSame([['price'], ['LISN']], $pri->select(['price'], ['LISN']));
        $this->assertSame([['deviation', 'prior'], ['BAD', 'CHF']], $pri->select(['deviation', 'prior'], ['BAD', 'CHF']));
        $this->assertSame([['deviation', 'prior'], ['LISN', 'LISP']], $pri->select(['deviation', 'prior'], ['LISN', 'LISP']));
    }

    public function test_is_first_positive_and_negative(): void
    {
        $pri = new prior_operand(['LISN' => 'LISP', 'BAD' => prior_operand::UNCLEAR]);

        $this->assertTrue($pri->is_first(['deviation', 'prior'], ['LISP', 'CHF']));
        $this->assertFalse($pri->is_first(['deviation', 'prior'], ['LISN', 'CHF']));
        $this->assertFalse($pri->is_first(['deviation', 'prior'], ['BAD', 'CHF']));
        $this->assertFalse($pri->is_first(['deviation'], ['LISP', 'CHF']));
    }

}
