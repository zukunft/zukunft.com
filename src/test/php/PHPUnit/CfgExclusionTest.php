<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\element\element;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\shared\const\values;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\test\php\const\word_names;

/**
 * the exclusion of the backend objects, which hides an object for a user without deleting it,
 * tested once per class that declares the function
 */
final class CfgExclusionTest extends TestCase
{

    private mixed $previous_sys = null;

    protected function setUp(): void
    {
        global $sys;
        $this->previous_sys = $sys ?? null;
        CfgSandboxFixture::set_system_cache();
    }

    protected function tearDown(): void
    {
        global $sys;
        $sys = $this->previous_sys;
    }

    public function test_is_excluded(): void
    {
        $test_name = 'an excluded word is excluded';
        $wrd = $this->word_math();
        $wrd->exclude();
        $this->assertTrue($wrd->is_excluded(), $test_name);

        $test_name = 'a new word is not excluded';
        $wrd = $this->word_math();
        $this->assertFalse($wrd->is_excluded(), $test_name);

        $test_name = 'the term of an excluded word is excluded';
        $wrd->exclude();
        $trm = $wrd->term();
        $this->assertTrue($trm->is_excluded(), $test_name);

        $test_name = 'the term of a new word is not excluded';
        $trm = $this->word_math()->term();
        $this->assertFalse($trm->is_excluded(), $test_name);

        $test_name = 'the phrase of an excluded triple is excluded';
        $trp = CfgSandboxFixture::triple(CfgSandboxFixture::user());
        $trp->exclude();
        $phr = $trp->phrase();
        $this->assertTrue($phr->is_excluded(), $test_name);

        $test_name = 'the phrase of a new word is not excluded';
        $phr = $this->word_math()->phrase();
        $this->assertFalse($phr->is_excluded(), $test_name);

        $test_name = 'the formula element of an excluded word is excluded';
        $wrd = $this->word_math();
        $wrd->exclude();
        $elm = $this->element_of($wrd);
        $this->assertTrue($elm->is_excluded(), $test_name);

        $test_name = 'the formula element of a verb is never excluded';
        $elm = $this->element_of(new verb(verbs::IS_ID, verbs::IS_NAME, verbs::IS));
        $this->assertFalse($elm->is_excluded(), $test_name);

        $test_name = 'a deactivated user is excluded';
        $usr = new user();
        $usr->set_excluded(true);
        $this->assertTrue($usr->is_excluded(), $test_name);

        $test_name = 'a user without exclusion is not excluded';
        $usr = new user();
        $this->assertFalse($usr->is_excluded(), $test_name);
    }

    public function test_include(): void
    {
        $test_name = 'an excluded word is included again';
        $wrd = $this->word_math();
        $wrd->exclude();
        $wrd->include();
        $this->assertFalse($wrd->is_excluded(), $test_name);

        $test_name = 'the include of a word that has never been excluded leaves it included';
        $wrd = $this->word_math();
        $wrd->include();
        $this->assertFalse($wrd->is_excluded(), $test_name);

        $test_name = 'the include of a term includes its excluded word again';
        $wrd->exclude();
        $trm = $wrd->term();
        $trm->include();
        $this->assertFalse($wrd->is_excluded(), $test_name);

        $test_name = 'the include of a term of a word that has never been excluded leaves it included';
        $trm = $this->word_math()->term();
        $trm->include();
        $this->assertFalse($trm->is_excluded(), $test_name);

        $test_name = 'the include of a formula element includes its excluded word again';
        $wrd->exclude();
        $elm = $this->element_of($wrd);
        $elm->include();
        $this->assertFalse($wrd->is_excluded(), $test_name);

        $test_name = 'the include of a formula element of a word that has never been excluded leaves it included';
        $elm = $this->element_of($this->word_math());
        $elm->include();
        $this->assertFalse($elm->is_excluded(), $test_name);

        $test_name = 'an excluded value is included again';
        $val = $this->value_pi();
        $val->exclude();
        $val->include();
        $this->assertFalse($val->is_excluded(), $test_name);

        $test_name = 'the include of a value that has never been excluded leaves it included';
        $val = $this->value_pi();
        $val->include();
        $this->assertFalse($val->is_excluded(), $test_name);
    }

    public function test_is_exclusion_set(): void
    {
        $test_name = 'the exclusion of the term of an excluded word is set';
        $wrd = $this->word_math();
        $wrd->exclude();
        $trm = $wrd->term();
        $this->assertTrue($trm->is_exclusion_set(), $test_name);

        $test_name = 'the exclusion of the term of a new word is not set';
        $trm = $this->word_math()->term();
        $this->assertFalse($trm->is_exclusion_set(), $test_name);
    }

    /**
     * @return word the word mathematics of the system test user
     */
    private function word_math(): word
    {
        return CfgSandboxFixture::word(CfgSandboxFixture::user(), words::MATH_ID, words::MATH);
    }

    /**
     * @param word|verb $obj the word or verb used in a formula expression
     * @return element the formula element of the system test user that refers to the given object
     */
    private function element_of(word|verb $obj): element
    {
        $elm = new element(CfgSandboxFixture::user());
        $elm->obj = $obj;
        return $elm;
    }

    /**
     * @return value pi for the group of the words mathematics and pi of the system test user
     */
    private function value_pi(): value
    {
        $usr = CfgSandboxFixture::user();
        $val = new value($usr);
        $val->set_grp(CfgSandboxFixture::group($usr, [words::MATH_ID, word_names::PI_ID]));
        $val->set_number(values::PI_SHORT);
        return $val;
    }

}
