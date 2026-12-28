<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\calc\phrase_kinds;

final class PhraseKindsTest extends TestCase
{

    public function test_with_link_adds_unique_parents(): void
    {
        $parents = phrase_kinds::with_link([], 'LISP', 'stock');
        $parents = phrase_kinds::with_link($parents, 'LISP', 'holding');
        $parents = phrase_kinds::with_link($parents, 'LISP', 'stock');
        $this->assertSame(['LISP' => ['stock', 'holding']], $parents);
    }

    public function test_has_all_direct_and_transitive_positive(): void
    {
        $parents = phrase_kinds::with_link([], 'LISP', 'stock');
        $parents = phrase_kinds::with_link($parents, 'stock', 'holding');
        $knd = new phrase_kinds($parents);
        $this->assertTrue($knd->has_all(['LISP', 'CHF'], ['LISP', 'CHF']));
        $this->assertTrue($knd->has_all(['LISP', 'CHF'], ['holding', 'CHF']));
    }

    public function test_has_all_missing_and_cyclic_links_negative(): void
    {
        $parents = phrase_kinds::with_link([], 'A', 'B');
        $parents = phrase_kinds::with_link($parents, 'B', 'A');
        $knd = new phrase_kinds($parents);
        $this->assertFalse($knd->has_all(['A'], ['C']));
        $this->assertTrue($knd->has_all(['A'], ['B']));
    }

    public function test_with_fewest_phrases_drops_strict_supersets_and_preserves_order(): void
    {
        $numbers = [10, 20, 30, 40];
        $sets = [
            ['walk', 'count', 'expected'],
            ['walk', 'count'],
            ['other', 'metric'],
            ['alpha', 'beta'],
        ];
        $this->assertSame([20, 30, 40], phrase_kinds::with_fewest_phrases($numbers, $sets));
    }

}
