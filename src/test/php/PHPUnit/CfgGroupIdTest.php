<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\group\group_id;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class CfgGroupIdTest extends TestCase
{
    // one phrase more than a prime group holds, so that the group is saved in the standard table
    private const int MOST_PHRASES = group_id::PRIME_PHRASES_STD + 1;
    // one phrase more than the standard table holds, so that the group is saved in the big table
    private const int BIG_PHRASES = group_id::STANDARD_PHRASES + 1;

    public function test_int_array(): void
    {
        $test_name = 'the phrase ids of a prime group are the word first and the triple with its negative id';
        $grp_id = new group_id();
        $id = $grp_id->get_id_by_ids([-triple_names::PI_SYMBOL_ID, word_names::PI_ID]);
        $ids = $grp_id->int_array($id);
        $this->assertSame([word_names::PI_ID, -triple_names::PI_SYMBOL_ID], $ids, $test_name);

        $test_name = 'the id zero has no phrase ids';
        $ids = $grp_id->int_array(0);
        $this->assertSame([], $ids, $test_name);
    }

    public function test_max_number_of_phrase(): void
    {
        $test_name = 'a prime group has at most four phrases';
        $grp_id = new group_id();
        $id = $grp_id->get_id_by_ids([word_names::PI_ID]);
        $max_cnt = $grp_id->max_number_of_phrase($id);
        $this->assertSame(group_id::PRIME_PHRASES_STD, $max_cnt, $test_name);

        $test_name = 'a group of the standard table has at most the standard number of phrases';
        $id = $grp_id->get_id_by_ids($this->test_word_ids(self::MOST_PHRASES));
        $max_cnt = $grp_id->max_number_of_phrase($id);
        $this->assertSame(group_id::STANDARD_PHRASES, $max_cnt, $test_name);

        $test_name = 'a big group has the number of its phrases';
        $id = $grp_id->get_id_by_ids($this->test_word_ids(self::BIG_PHRASES));
        $max_cnt = $grp_id->max_number_of_phrase($id);
        $this->assertSame(self::BIG_PHRASES, $max_cnt, $test_name);
    }

    /**
     * @param int $count the number of phrase ids
     * @return array the first ids of words::TEST_WORD_IDS
     */
    private function test_word_ids(int $count): array
    {
        return array_keys(array_slice(words::TEST_WORD_IDS, 0, $count, true));
    }

}
