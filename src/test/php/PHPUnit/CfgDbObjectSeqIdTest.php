<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class CfgDbObjectSeqIdTest extends TestCase
{

    public function test_has_db_id(): void
    {
        $test_name = 'a word with an id has a database id';
        $wrd = new word(new user());
        $wrd->set(word_names::MATH_ID, word_names::MATH);
        $has_id = $wrd->has_db_id();
        $this->assertTrue($has_id, $test_name);

        $test_name = 'a word that is not yet saved has no database id';
        $wrd = new word(new user());
        $wrd->set_name(word_names::MATH);
        $has_id = $wrd->has_db_id();
        $this->assertFalse($has_id, $test_name);
    }

    public function test_is_loaded(): void
    {
        $test_name = 'a word with an id is loaded';
        $wrd = new word(new user());
        $wrd->set(word_names::MATH_ID, word_names::MATH);
        $is_loaded = $wrd->is_loaded();
        $this->assertTrue($is_loaded, $test_name);

        $test_name = 'a word that is not yet saved is not loaded';
        $wrd = new word(new user());
        $wrd->set_name(word_names::MATH);
        $is_loaded = $wrd->is_loaded();
        $this->assertFalse($is_loaded, $test_name);
    }

}
