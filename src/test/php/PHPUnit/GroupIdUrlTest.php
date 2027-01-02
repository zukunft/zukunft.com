<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\values;
use Zukunft\ZukunftCom\main\php\shared\group_id_url;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class GroupIdUrlTest extends TestCase
{

    // a group id key of two words and a triple as the database uses it
    private const string KEY_DB = '0U+0X+3-';
    // the same group id key in a url, where the "+" of each word is a "_"
    private const string KEY_URL = '0U_0X_3-';
    // the number of phrases of KEY_DB
    private const int KEY_DB_PHRASES = 3;
    // the delimiter of the php regular expression around a phrase pattern
    private const string REGEX_DELIMITER = '~';
    // the keys of a word and of a triple, which the phrase pattern searches
    private const string KEY_WORD = '0U+';
    private const string KEY_TRIPLE = '1A-';
    // a word whose id ends with the id of KEY_WORD, so that the pattern of KEY_WORD must not find it
    private const string KEY_WORD_LONGER = '10U+';
    // another word and another triple, which the phrase pattern does not search
    private const string KEY_WORD_OTHER = '9Z+';
    private const string KEY_TRIPLE_OTHER = '2B-';

    public function test_to_url_and_from_url_round_trip(): void
    {
        $test_name = 'a group id key is converted to an url key';
        $url_key = group_id_url::to_url(self::KEY_DB);
        $this->assertSame(self::KEY_URL, $url_key, $test_name);

        $test_name = 'an url key is converted back to the group id key';
        $this->assertSame(self::KEY_DB, group_id_url::from_url($url_key), $test_name);
    }

    public function test_non_key_ids_stay_unchanged(): void
    {
        $test_name = 'an integer id stays unchanged';
        $this->assertSame((string)values::PI_ID, group_id_url::to_url(values::PI_ID), $test_name);
        $this->assertSame(values::PI_ID, group_id_url::from_url(values::PI_ID), $test_name);

        $test_name = 'a text that is not a key stays unchanged';
        $this->assertSame(word_names::PROBLEM, group_id_url::to_url(word_names::PROBLEM), $test_name);
        $this->assertSame(word_names::PROBLEM, group_id_url::from_url(word_names::PROBLEM), $test_name);
    }

    public function test_phrase_count_positive_and_negative(): void
    {
        $test_name = 'the phrases of a group id key are counted';
        $this->assertSame(self::KEY_DB_PHRASES, group_id_url::phrase_count(self::KEY_DB), $test_name);

        $test_name = 'an empty id has no phrases';
        $this->assertSame(0, group_id_url::phrase_count(''), $test_name);

        $test_name = 'an id that is not a key has no phrases';
        $this->assertSame(0, group_id_url::phrase_count((string)values::PI_ID), $test_name);
    }

    public function test_phrase_pattern_escapes_special_chars_and_or(): void
    {
        $test_name = 'a single phrase pattern matches the key at the start';
        $single = self::REGEX_DELIMITER . group_id_url::phrase_pattern(self::KEY_WORD) . self::REGEX_DELIMITER;
        $this->assertSame(1, preg_match($single, self::KEY_WORD . self::KEY_TRIPLE), $test_name);

        $test_name = 'a single phrase pattern does not match after another id char';
        $this->assertSame(0, preg_match($single, self::KEY_WORD_LONGER . self::KEY_TRIPLE), $test_name);

        $test_name = 'an or pattern matches one of the phrases';
        $keys = self::KEY_WORD . group_id_url::KEY_OR . self::KEY_TRIPLE;
        $multi = self::REGEX_DELIMITER . group_id_url::phrase_pattern($keys) . self::REGEX_DELIMITER;
        $this->assertSame(1, preg_match($multi, self::KEY_WORD_OTHER . self::KEY_TRIPLE), $test_name);

        $test_name = 'an or pattern does not match other phrases';
        $this->assertSame(0, preg_match($multi, self::KEY_WORD_OTHER . self::KEY_TRIPLE_OTHER), $test_name);
    }

}
