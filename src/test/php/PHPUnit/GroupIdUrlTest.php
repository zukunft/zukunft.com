<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\group_id_url;

final class GroupIdUrlTest extends TestCase
{

    public function test_to_url_and_from_url_round_trip(): void
    {
        $db_key = '0U+0X+3-';
        $url_key = group_id_url::to_url($db_key);
        $this->assertSame('0U_0X_3-', $url_key);
        $this->assertSame($db_key, group_id_url::from_url($url_key));
    }

    public function test_non_key_ids_stay_unchanged(): void
    {
        $this->assertSame('42', group_id_url::to_url(42));
        $this->assertSame(42, group_id_url::from_url(42));
        $this->assertSame('not a key', group_id_url::to_url('not a key'));
        $this->assertSame('not a key', group_id_url::from_url('not a key'));
    }

    public function test_phrase_count_positive_and_negative(): void
    {
        $this->assertSame(3, group_id_url::phrase_count('0U+0X+3-'));
        $this->assertSame(0, group_id_url::phrase_count(''));
        $this->assertSame(0, group_id_url::phrase_count('12345'));
    }

    public function test_phrase_pattern_escapes_special_chars_and_or(): void
    {
        $single = group_id_url::phrase_pattern('0U+');
        $this->assertSame(1, preg_match('~' . $single . '~', '0U+1A-'));
        $this->assertSame(0, preg_match('~' . $single . '~', '10U+1A-'));

        $multi = group_id_url::phrase_pattern('0U+|1A-');
        $this->assertSame(1, preg_match('~' . $multi . '~', '9Z+1A-'));
        $this->assertSame(0, preg_match('~' . $multi . '~', '9Z+2B-'));
    }

}
