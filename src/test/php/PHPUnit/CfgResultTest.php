<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\cfg\result\result;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\const\values;
use Zukunft\ZukunftCom\test\php\const\formula_names;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class CfgResultTest extends TestCase
{
    // the seconds of two minutes as the number of a result
    private const float SECONDS = 120.0;
    // the group of only the word minute, whose 64-bit key is the id of the word
    private const int MINUTE_GROUP_ID = word_names::MINUTE_ID;
    // the text key of the group of only the word minute: the alpha-numeric id of the word and its sign char
    private const string MINUTE_TEXT_KEY = '/Z+';

    private mixed $previous_sys = null;
    private ?user $usr = null;

    protected function setUp(): void
    {
        global $sys;
        $this->previous_sys = $sys ?? null;
        $sys = CfgFormulaFixture::system_cache();
        $this->usr = CfgFormulaFixture::test_user();
    }

    protected function tearDown(): void
    {
        global $sys;
        $sys = $this->previous_sys;
    }

    public function test_phr_ids(): void
    {
        $test_name = 'the phrase ids are the ids of the result phrases';
        $res = $this->minute_result();
        $ids = $res->phr_ids();
        $this->assertSame([word_names::MINUTE_ID], $ids, $test_name);

        $test_name = 'a result without phrases has no phrase ids';
        $res = new result($this->usr);
        $ids = $res->phr_ids();
        $this->assertSame([], $ids, $test_name);
    }

    public function test_phr_names(): void
    {
        $test_name = 'the phrase names are the names of the result phrases';
        $res = $this->minute_result();
        $names = $res->phr_names();
        $this->assertSame([word_names::MINUTE], $names, $test_name);

        $test_name = 'a result without phrases has no phrase names';
        $res = new result($this->usr);
        $names = $res->phr_names();
        $this->assertSame([], $names, $test_name);
    }

    public function test_src_grp_id(): void
    {
        $test_name = 'the source group id is the group id of the phrases of the used values';
        $msg = new user_message($this->usr);
        $res = $this->minute_result();
        $trp = CfgFormulaFixture::triple($this->usr, triple_names::PI_SYMBOL_ID, triple_names::PI_SYMBOL);
        $phr_lst = CfgFormulaFixture::phrase_list($this->usr, [$trp]);
        $res->set_src_grp($phr_lst->get_grp_id($msg, false));
        $grp_id = $res->src_grp_id();
        $this->assertSame(values::PI_ID, $grp_id, $test_name);

        $test_name = 'a result without a source group has no source group id';
        $res = new result($this->usr);
        $grp_id = $res->src_grp_id();
        $this->assertSame(0, $grp_id, $test_name);
    }

    public function test_get_symbol(): void
    {
        $test_name = 'the symbol is the term of the expression that the result has been used for';
        $res = $this->minute_result();
        $res->set_symbol(formula_names::SCALE_TO_SEC_MINUTE_SYMBOL);
        $symbol = $res->get_symbol();
        $this->assertSame(formula_names::SCALE_TO_SEC_MINUTE_SYMBOL, $symbol, $test_name);

        $test_name = 'a result that has not been used in an expression has no symbol';
        $res = new result($this->usr);
        $symbol = $res->get_symbol();
        $this->assertSame('', $symbol, $test_name);
    }

    public function test_is_main(): void
    {
        $test_name = 'a result of five phrases is in the main table';
        $res = new result($this->usr);
        $res->grp()->set_phrase_list($this->zh_phrases());
        $is_main = $res->is_main();
        $this->assertTrue($is_main, $test_name);

        $test_name = 'a result of one phrase is a prime result and not in the main table';
        $res = $this->minute_result();
        $is_main = $res->is_main();
        $this->assertFalse($is_main, $test_name);
    }

    public function test_grp_key_id(): void
    {
        $test_name = 'a result whose source group is not prime has moved and is keyed by text';
        $msg = new user_message($this->usr);
        $res = $this->minute_result();
        $res->set_src_grp($this->zh_phrases()->get_grp_id($msg, false));
        $key = $res->grp_key_id();
        $this->assertSame(self::MINUTE_TEXT_KEY, $key, $test_name);

        $test_name = 'a result without a moving source group is keyed by the group number';
        $res = $this->minute_result();
        $key = $res->grp_key_id();
        $this->assertSame(self::MINUTE_GROUP_ID, $key, $test_name);
    }

    public function test_figure(): void
    {
        $test_name = 'the figure of a result is a calculated figure with the number of the result';
        $res = $this->minute_result();
        $res->set_number(self::SECONDS);
        $fig = $res->figure();
        $is_result = $fig->is_result();
        $nbr = $fig->number();
        $this->assertTrue($is_result, $test_name);
        $this->assertSame(self::SECONDS, $nbr, $test_name);

        $test_name = 'the figure of a result without number has no number';
        $res = $this->minute_result();
        $fig = $res->figure();
        $nbr = $fig->number();
        $this->assertNull($nbr, $test_name);
    }

    /**
     * @return phrase_list the five phrases of the inhabitants of the city of Zurich in 2019 in millions
     */
    private function zh_phrases(): phrase_list
    {
        $wrd_zh = CfgFormulaFixture::word($this->usr, word_names::ZH_ID, word_names::ZH);
        $wrd_city = CfgFormulaFixture::word($this->usr, word_names::CITY_ID, word_names::CITY);
        $inh = CfgFormulaFixture::word($this->usr, word_names::INHABITANT_ID, word_names::INHABITANTS);
        $wrd_year = CfgFormulaFixture::word($this->usr, word_names::YEAR_2019_ID, word_names::YEAR_2019);
        $wrd_scale = CfgFormulaFixture::word($this->usr, word_names::MIO_ID, word_names::MIO);
        return CfgFormulaFixture::phrase_list($this->usr, [$wrd_zh, $wrd_city, $inh, $wrd_year, $wrd_scale]);
    }

    /**
     * @return result the result of the phrase "minute" without number
     */
    private function minute_result(): result
    {
        $wrd_minute = CfgFormulaFixture::word($this->usr, word_names::MINUTE_ID, word_names::MINUTE);
        $res = new result($this->usr);
        $res->grp()->set_phrase_list(CfgFormulaFixture::phrase_list($this->usr, [$wrd_minute]));
        return $res;
    }

}
