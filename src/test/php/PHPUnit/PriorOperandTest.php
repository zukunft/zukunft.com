<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\calc\prior_operand;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\types\phrase_types;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class PriorOperandTest extends TestCase
{

    public function test_with_link_handles_duplicates_and_conflicts(): void
    {
        $test_name = 'a repeated link is added only once';
        $links = prior_operand::with_link([], word_names::LISN, word_names::LISP);
        $links = prior_operand::with_link($links, word_names::LISN, word_names::LISP);
        $this->assertSame([word_names::LISN => word_names::LISP], $links, $test_name);

        $test_name = 'a link to a second previous phrase makes the previous phrase unclear';
        $conflict = prior_operand::with_link($links, word_names::LISN, word_names::SCHP);
        $this->assertSame([word_names::LISN => prior_operand::UNCLEAR], $conflict, $test_name);
    }

    public function test_select_replaces_prior_and_chain_phrase_positive(): void
    {
        $test_name = 'prior and the chain phrase are replaced by the previous phrase';
        $pri = new prior_operand([word_names::LISN => word_names::LISP]);
        $names = [triple_names::CUMULATIVE_DEVIATION, phrase_types::PRIOR_NAME];
        [$names, $ctx] = $pri->select($names, [word_names::LISN, words::CHF]);
        $this->assertSame([triple_names::CUMULATIVE_DEVIATION, word_names::LISP], $names, $test_name);
        $this->assertSame([words::CHF, word_names::LISP], $ctx, $test_name);
    }

    public function test_select_leaves_non_chain_or_ambiguous_operands_unchanged_negative(): void
    {
        $test_name = 'a plain prior is unchanged';
        $pri = new prior_operand([word_names::LISN => word_names::LISP, word_names::SCHP => prior_operand::UNCLEAR]);
        $result = $pri->select([phrase_types::PRIOR_NAME], [word_names::LISN]);
        $this->assertSame([[phrase_types::PRIOR_NAME], [word_names::LISN]], $result, $test_name);

        $test_name = 'an operand without prior is unchanged';
        $result = $pri->select([triple_names::STOCK_PRICE], [word_names::LISN]);
        $this->assertSame([[triple_names::STOCK_PRICE], [word_names::LISN]], $result, $test_name);

        $test_name = 'a phrase with two previous phrases is unchanged';
        $names = [triple_names::CUMULATIVE_DEVIATION, phrase_types::PRIOR_NAME];
        $result = $pri->select($names, [word_names::SCHP, words::CHF]);
        $this->assertSame([$names, [word_names::SCHP, words::CHF]], $result, $test_name);

        $test_name = 'a context with two chain phrases is unchanged';
        $result = $pri->select($names, [word_names::LISN, word_names::LISP]);
        $this->assertSame([$names, [word_names::LISN, word_names::LISP]], $result, $test_name);
    }

    public function test_is_first_positive_and_negative(): void
    {
        $test_name = 'the first phrase of a chain is the first row';
        $pri = new prior_operand([word_names::LISN => word_names::LISP, word_names::SCHP => prior_operand::UNCLEAR]);
        $names = [triple_names::CUMULATIVE_DEVIATION, phrase_types::PRIOR_NAME];
        $this->assertTrue($pri->is_first($names, [word_names::LISP, words::CHF]), $test_name);

        $test_name = 'a phrase with a previous phrase is not the first row';
        $this->assertFalse($pri->is_first($names, [word_names::LISN, words::CHF]), $test_name);

        $test_name = 'a phrase with two previous phrases is not the first row';
        $this->assertFalse($pri->is_first($names, [word_names::SCHP, words::CHF]), $test_name);

        $test_name = 'an operand without prior is not the first row';
        $is_first = $pri->is_first([triple_names::CUMULATIVE_DEVIATION], [word_names::LISP, words::CHF]);
        $this->assertFalse($is_first, $test_name);
    }

}
