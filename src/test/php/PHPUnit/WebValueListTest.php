<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\values;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\main\php\web\value\value;
use Zukunft\ZukunftCom\main\php\web\value\value_list;
use Zukunft\ZukunftCom\main\php\web\word\triple;
use Zukunft\ZukunftCom\main\php\web\word\word;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class WebValueListTest extends TestCase
{
    // the triple of the value and both of its named sides
    private const array PHRASES_WITH_SIDES = [
        triple_names::CANTON_ZURICH,
        word_names::ZH,
        word_names::CANTON,
    ];
    // only the triple of the value, because its sides have no name
    private const array PHRASES_WITHOUT_SIDES = [
        triple_names::CANTON_ZURICH,
    ];
    // e with the more relevant phrase before Pi with the higher number
    private const array IDS_BY_IMPACT = [values::E_ID, values::PI_ID];
    // without impact and unit the higher number is first
    private const array IDS_BY_NUMBER = [values::PI_ID, values::E_ID];
    // the number of values of the list of Pi and Pi of math, which each have a phrase group
    private const int GROUPS_OF_PI_AND_MATH = 2;

    private mixed $previousUiSys = null;

    protected function setUp(): void
    {
        global $ui_sys;
        $this->previousUiSys = $ui_sys ?? null;
        // the phrase types name the unit of a value and the debug level of the request is read by the log
        $ui_sys = WebPhraseFixture::request_cache();
    }

    protected function tearDown(): void
    {
        global $ui_sys;
        $ui_sys = $this->previousUiSys;
    }

    public function test_phrase_list_with_sides(): void
    {
        $test_name = 'the phrases of the values include the named sides of their triples';
        $msg = new user_message();
        $val_lst = $this->value_list(
            $this->phrase(word_names::ZH_ID, word_names::ZH),
            $this->phrase(word_names::CANTON_ID, word_names::CANTON),
            $msg);
        $phr_lst = $val_lst->phrase_list_with_sides();
        $phr_names = $phr_lst->names();
        $this->assertTrue($msg->is_ok(), $test_name);
        $this->assertSame(self::PHRASES_WITH_SIDES, $phr_names, $test_name);

        $test_name = 'a side of a triple without a name is not added';
        $val_lst = $this->value_list(
            $this->phrase(word_names::ZH_ID, ''),
            $this->phrase(word_names::CANTON_ID, ''),
            $msg);
        $phr_lst = $val_lst->phrase_list_with_sides();
        $phr_names = $phr_lst->names();
        $this->assertTrue($msg->is_ok(), $test_name);
        $this->assertSame(self::PHRASES_WITHOUT_SIDES, $phr_names, $test_name);

        $test_name = 'an empty value list has no phrase';
        $val_lst = new value_list();
        $phr_lst = $val_lst->phrase_list_with_sides();
        $phr_names = $phr_lst->names();
        $this->assertSame([], $phr_names, $test_name);
    }

    public function test_filter(): void
    {
        $test_name = 'the values of the triple Pi are selected';
        $msg = new user_message();
        $val_lst = $this->pi_and_math($msg);
        $val_lst->add($this->e_value(), $msg);
        $trp = WebPhraseFixture::named_triple(triple_names::PI_ID, triple_names::PI);
        $sel_lst = $val_lst->filter($msg, $trp);
        $ids = $sel_lst->ids();
        $this->assertSame([values::PI_ID, values::PI_MATH_ID], $ids, $test_name);

        $test_name = 'no value is selected by a word that is in no value';
        $wrd = new word();
        $wrd->set_id(word_names::CITY_ID);
        $wrd->set_name(word_names::CITY);
        $sel_lst = $val_lst->filter($msg, $wrd);
        $ids = $sel_lst->ids();
        $this->assertSame([], $ids, $test_name);

        $test_name = 'the similar values share a phrase but are not the value itself';
        $sel_lst = $val_lst->filter($msg, $this->pi_value());
        $ids = $sel_lst->ids();
        $this->assertSame([values::PI_MATH_ID], $ids, $test_name);

        $test_name = 'a value without a shared phrase has no similar value';
        $sel_lst = $val_lst->filter($msg, $this->e_value());
        $ids = $sel_lst->ids();
        $this->assertSame([], $ids, $test_name);
    }

    public function test_sort_by_impact(): void
    {
        $test_name = 'the value with the more relevant phrase is first';
        $msg = new user_message();
        $val_lst = new value_list();
        $val_lst->add($this->value_of(values::PI_ID, values::PI,
            [$this->phrase_with_impact(word_names::PI_ID, word_names::PI, 0.0)]), $msg);
        $val_lst->add($this->value_of(values::E_ID, values::E,
            [$this->phrase_with_impact(word_names::MATH_ID, word_names::MATH, 1.0)]), $msg);
        $val_lst->sort_by_impact($msg);
        $ids = $val_lst->ids();
        $this->assertSame(self::IDS_BY_IMPACT, $ids, $test_name);

        $test_name = 'values without impact and unit are ordered by their number';
        $val_lst = new value_list();
        $val_lst->add($this->e_value(), $msg);
        $val_lst->add($this->pi_value(), $msg);
        $val_lst->sort_by_impact($msg);
        $ids = $val_lst->ids();
        $this->assertSame(self::IDS_BY_NUMBER, $ids, $test_name);
    }

    public function test_phrase_groups(): void
    {
        $test_name = 'each value adds its phrase group';
        $msg = new user_message();
        $val_lst = $this->pi_and_math($msg);
        $grp_lst = $val_lst->phrase_groups();
        $cnt = count($grp_lst->lst);
        $this->assertSame(self::GROUPS_OF_PI_AND_MATH, $cnt, $test_name);

        $test_name = 'an empty value list has no phrase group';
        $grp_lst = new value_list()->phrase_groups();
        $cnt = count($grp_lst->lst);
        $this->assertSame(0, $cnt, $test_name);
    }

    public function test_common_phrases(): void
    {
        $test_name = 'the common phrase of the values is the triple Pi';
        $msg = new user_message();
        $val_lst = $this->pi_and_math($msg);
        $phr_lst = $val_lst->common_phrases();
        $phr_names = $phr_lst->names();
        $this->assertSame([triple_names::PI], $phr_names, $test_name);

        $test_name = 'values without a shared phrase have no common phrase';
        $val_lst = new value_list();
        $val_lst->add($this->pi_value(), $msg);
        $val_lst->add($this->e_value(), $msg);
        $phr_lst = $val_lst->common_phrases();
        $phr_names = $phr_lst->names();
        $this->assertSame([], $phr_names, $test_name);
    }

    /**
     * @param user_message $msg to report a value that is added twice
     * @return value_list the value of the triple Pi and the value of the triple Pi with the word math
     */
    private function pi_and_math(user_message $msg): value_list
    {
        $val_lst = new value_list();
        $val_lst->add($this->pi_value(), $msg);
        $val_lst->add($this->value_of(values::PI_MATH_ID, values::PI, [
            WebPhraseFixture::named_triple(triple_names::PI_ID, triple_names::PI)->phrase(),
            WebPhraseFixture::word_phrase(word_names::MATH_ID, word_names::MATH),
        ]), $msg);
        return $val_lst;
    }

    /**
     * @return value the number Pi of the triple Pi (math)
     */
    private function pi_value(): value
    {
        return $this->value_of(values::PI_ID, values::PI,
            [WebPhraseFixture::named_triple(triple_names::PI_ID, triple_names::PI)->phrase()]);
    }

    /**
     * @return value the euler number of the triple e
     */
    private function e_value(): value
    {
        return $this->value_of(values::E_ID, values::E,
            [WebPhraseFixture::named_triple(triple_names::E_ID, triple_names::E)->phrase()]);
    }

    /**
     * @param int $id the group id of the value
     * @param float $number the number of the value
     * @param phrase[] $phrases the phrases of the value group
     * @return value the value as the api sends it
     */
    private function value_of(int $id, float $number, array $phrases): value
    {
        $val = new value();
        $val->set_id($id);
        $val->number = $number;
        foreach ($phrases as $phr) {
            $val->grp->add($phr);
        }
        return $val;
    }

    /**
     * @param int $id the database id of the word
     * @param string $name the name of the word
     * @param float $impact the system calculated relevance of the word
     * @return phrase the word with the impact as a phrase
     */
    private function phrase_with_impact(int $id, string $name, float $impact): phrase
    {
        $wrd = new word();
        $wrd->set_id($id);
        $wrd->set_name($name);
        $wrd->impact = $impact;
        return $wrd->phrase();
    }

    /**
     * @param phrase $from the first side of the triple of the value
     * @param phrase $to the second side of the triple of the value
     * @param user_message $msg to report a problem of adding the value
     * @return value_list one value of the triple "Zurich (canton)" with the given sides
     */
    private function value_list(phrase $from, phrase $to, user_message $msg): value_list
    {
        $trp = new triple();
        $trp->set_id(triple_names::CANTON_ZURICH_ID);
        $trp->set_name(triple_names::CANTON_ZURICH);
        $trp->set_from($from);
        $trp->set_to($to);
        $val = new value();
        $val->number = values::CANTON_ZH_INHABITANTS_2020_IN_MIO;
        $val->grp->add($trp->phrase());
        $val_lst = new value_list();
        $val_lst->add($val, $msg);
        return $val_lst;
    }

    /**
     * @param int $id the id of the word
     * @param string $name the name of the word or an empty text if only the id is known
     * @return phrase the word as a phrase
     */
    private function phrase(int $id, string $name): phrase
    {
        $wrd = new word();
        $wrd->set_id($id);
        $wrd->set_name($name);
        return $wrd->phrase();
    }
}
