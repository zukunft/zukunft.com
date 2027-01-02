<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\calc\phrase_kinds;
use Zukunft\ZukunftCom\main\php\shared\const\values;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class PhraseKindsTest extends TestCase
{

    public function test_with_link_adds_unique_parents(): void
    {
        $test_name = 'a link adds a parent only once';
        $parents = phrase_kinds::with_link([], word_names::LISP, word_names::STOCK);
        $parents = phrase_kinds::with_link($parents, word_names::LISP, word_names::EQUITY);
        $parents = phrase_kinds::with_link($parents, word_names::LISP, word_names::STOCK);
        $this->assertSame([word_names::LISP => [word_names::STOCK, word_names::EQUITY]], $parents, $test_name);
    }

    public function test_has_all_direct_and_transitive_positive(): void
    {
        $test_name = 'the phrases themselves are found';
        $parents = phrase_kinds::with_link([], word_names::LISP, word_names::STOCK);
        $parents = phrase_kinds::with_link($parents, word_names::STOCK, word_names::EQUITY);
        $knd = new phrase_kinds($parents);
        $names = [word_names::LISP, words::CHF];
        $this->assertTrue($knd->has_all($names, [word_names::LISP, words::CHF]), $test_name);

        $test_name = 'a transitive parent is found';
        $this->assertTrue($knd->has_all($names, [word_names::EQUITY, words::CHF]), $test_name);
    }

    public function test_has_all_missing_and_cyclic_links_negative(): void
    {
        $test_name = 'a missing parent is not found despite a cyclic link';
        $parents = phrase_kinds::with_link([], words::CHF, word_names::CURRENCY);
        $parents = phrase_kinds::with_link($parents, word_names::CURRENCY, words::CHF);
        $knd = new phrase_kinds($parents);
        $this->assertFalse($knd->has_all([words::CHF], [word_names::STOCK]), $test_name);

        $test_name = 'the parent of a cyclic link is found';
        $this->assertTrue($knd->has_all([words::CHF], [word_names::CURRENCY]), $test_name);
    }

    public function test_with_fewest_phrases_drops_strict_supersets_and_preserves_order(): void
    {
        $test_name = 'the numbers with a strict superset of phrases are dropped';
        $numbers = [values::SAMPLE_INT, values::SAMPLE_FLOAT, values::SAMPLE_BIG, values::SAMPLE_BIGGER];
        $sets = [
            [word_names::LISP, word_names::COUNT, words::EXPECTED],
            [word_names::LISP, word_names::COUNT],
            [word_names::LISN, word_names::SHARES],
            [word_names::SCHP, word_names::BETA],
        ];
        $result = phrase_kinds::with_fewest_phrases($numbers, $sets);
        $this->assertSame([values::SAMPLE_FLOAT, values::SAMPLE_BIG, values::SAMPLE_BIGGER], $result, $test_name);
    }

}
