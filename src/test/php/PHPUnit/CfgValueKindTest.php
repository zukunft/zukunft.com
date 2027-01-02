<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type;
use Zukunft\ZukunftCom\main\php\cfg\formula\figure;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula;
use Zukunft\ZukunftCom\main\php\cfg\group\group_id;
use Zukunft\ZukunftCom\main\php\cfg\helper\db_object_multi;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\cfg\result\result;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\cfg\value\value_geo;
use Zukunft\ZukunftCom\main\php\cfg\value\value_text;
use Zukunft\ZukunftCom\main\php\cfg\value\value_time;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\const\values;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\test\php\const\formula_names;

/**
 * the table kind, the value type, the symbol and the number functions of each backend value class that declares them
 */
final class CfgValueKindTest extends TestCase
{
    // a text key like the main and big tables use, which is never compared with a number (see docs/llm/group_id.md)
    private const string MAIN_KEY = '/Z+';

    private mixed $previous_sys = null;
    private ?user $usr = null;

    protected function setUp(): void
    {
        global $sys;
        $this->previous_sys = $sys ?? null;
        CfgSandboxFixture::set_system_cache();
        $this->usr = CfgSandboxFixture::user();
    }

    protected function tearDown(): void
    {
        global $sys;
        $sys = $this->previous_sys;
    }

    public function test_is_prime(): void
    {
        $test_name = 'a result of one phrase is in the prime table';
        $res = $this->result_of(1);
        $is_prime = $res->is_prime();
        $this->assertTrue($is_prime, $test_name);

        $test_name = 'a result of more than the standard phrases is not in the prime table';
        $res = $this->result_of(group_id::STANDARD_PHRASES + 1);
        $is_prime = $res->is_prime();
        $this->assertFalse($is_prime, $test_name);

        $test_name = 'the 64-bit key of two phrases is a prime group id';
        $grp_id = new group_id();
        $id = $grp_id->get_id_by_ids($this->word_ids_of(2));
        $is_prime = $grp_id->is_prime($id);
        $this->assertTrue($is_prime, $test_name);

        $test_name = 'the text key of five phrases is no prime group id';
        $id = $grp_id->get_id_by_ids($this->word_ids_of(group_id::PRIME_PHRASES_STD + 1));
        $is_prime = $grp_id->is_prime($id);
        $this->assertFalse($is_prime, $test_name);
    }

    public function test_is_big(): void
    {
        $test_name = 'a value of more than the standard phrases is in the big table';
        $val = $this->value_of(group_id::STANDARD_PHRASES + 1);
        $is_big = $val->is_big();
        $this->assertTrue($is_big, $test_name);

        $test_name = 'a value of two phrases is not in the big table';
        $val = $this->value_of(2);
        $is_big = $val->is_big();
        $this->assertFalse($is_big, $test_name);

        $test_name = 'a result of more than the standard phrases is in the big table';
        $res = $this->result_of(group_id::STANDARD_PHRASES + 1);
        $is_big = $res->is_big();
        $this->assertTrue($is_big, $test_name);

        $test_name = 'a result of one phrase is not in the big table';
        $res = $this->result_of(1);
        $is_big = $res->is_big();
        $this->assertFalse($is_big, $test_name);

        $test_name = 'the key of more than the standard phrases is a big group id';
        $grp_id = new group_id();
        $id = $grp_id->get_id_by_ids($this->word_ids_of(group_id::STANDARD_PHRASES + 1));
        $is_big = $grp_id->is_big($id);
        $this->assertTrue($is_big, $test_name);

        $test_name = 'the key of five phrases is no big group id';
        $id = $grp_id->get_id_by_ids($this->word_ids_of(group_id::PRIME_PHRASES_STD + 1));
        $is_big = $grp_id->is_big($id);
        $this->assertFalse($is_big, $test_name);
    }

    public function test_is_main(): void
    {
        $test_name = 'a result of the main number of phrases is in the main table';
        $res = $this->result_of(group_id::MAIN_PHRASES_STD);
        $is_main = $res->is_main();
        $this->assertTrue($is_main, $test_name);

        $test_name = 'a result of more than the main number of phrases is not in the main table';
        $res = $this->result_of(group_id::MAIN_PHRASES_STD + 1);
        $is_main = $res->is_main();
        $this->assertFalse($is_main, $test_name);

        $test_name = 'a value is never in the main table, which only results use';
        $val = $this->value_of(group_id::MAIN_PHRASES_STD);
        $is_main = $val->is_main();
        $this->assertFalse($is_main, $test_name);
    }

    public function test_is_id_set(): void
    {
        $test_name = 'a multi key object with a 64-bit id has its id set';
        $dbo = new db_object_multi();
        $dbo->set_id(values::PI_ID);
        $is_set = $dbo->is_id_set();
        $this->assertTrue($is_set, $test_name);

        $test_name = 'a multi key object with a text key has its id set';
        $dbo->set_id(self::MAIN_KEY);
        $is_set = $dbo->is_id_set();
        $this->assertTrue($is_set, $test_name);

        $test_name = 'a new multi key object has no id set';
        $dbo = new db_object_multi();
        $is_set = $dbo->is_id_set();
        $this->assertFalse($is_set, $test_name);
    }

    public function test_value_type(): void
    {
        $test_name = 'a time value is saved in the time table';
        $val = new value_time($this->usr);
        $typ = $val->value_type();
        $this->assertSame(sql_type::TIME, $typ, $test_name);

        $test_name = 'a geo value is saved in the geo table';
        $val = new value_geo($this->usr);
        $typ = $val->value_type();
        $this->assertSame(sql_type::GEO, $typ, $test_name);

        $test_name = 'a result is no special value, so it is saved in the numeric table';
        $res = new result($this->usr);
        $typ = $res->value_type();
        $this->assertSame(sql_type::NUMERIC, $typ, $test_name);
    }

    public function test_is_std(): void
    {
        $test_name = 'a value without owner is the standard value';
        $val = new value($this->usr);
        $is_std = $val->is_std();
        $this->assertTrue($is_std, $test_name);

        $test_name = 'a value of another owner is not the standard value of the user';
        $val = new value($this->usr);
        $val->set_owner_id(users::SYSTEM_ID);
        $is_std = $val->is_std();
        $this->assertFalse($is_std, $test_name);

        $test_name = 'a formula without user row is the standard formula';
        $frm = new formula($this->usr);
        $is_std = $frm->is_std();
        $this->assertTrue($is_std, $test_name);

        $test_name = 'a formula with a user row is not the standard formula';
        $frm = new formula($this->usr);
        $frm->usr_cfg_id = 1;
        $is_std = $frm->is_std();
        $this->assertFalse($is_std, $test_name);
    }

    public function test_symbol_of_figure(): void
    {
        $test_name = 'the symbol of a figure is the symbol of its value';
        $val = new value($this->usr);
        $val->set_symbol(formula_names::SCALE_TO_SEC_MINUTE_SYMBOL);
        $fig = new figure($val);
        $symbol = $fig->get_symbol();
        $this->assertSame(formula_names::SCALE_TO_SEC_MINUTE_SYMBOL, $symbol, $test_name);

        $test_name = 'a figure of a value without symbol has an empty symbol';
        $fig = new figure(new value($this->usr));
        $symbol = $fig->get_symbol();
        $this->assertSame('', $symbol, $test_name);

        $test_name = 'the symbol set on a figure is the symbol of its value';
        $val = new value($this->usr);
        $fig = new figure($val);
        $fig->set_symbol(formula_names::SCALE_TO_SEC_MINUTE_SYMBOL);
        $symbol = $val->get_symbol();
        $this->assertSame(formula_names::SCALE_TO_SEC_MINUTE_SYMBOL, $symbol, $test_name);

        $test_name = 'an empty symbol set on a figure removes the symbol of its value';
        $fig->set_symbol('');
        $symbol = $val->get_symbol();
        $this->assertSame('', $symbol, $test_name);
    }

    public function test_set_value_of_number_text_and_geo(): void
    {
        $test_name = 'the number of a value is set';
        $val = new value($this->usr);
        $val->set_value(values::PI);
        $num = $val->get_value();
        $this->assertSame(values::PI, $num, $test_name);

        $test_name = 'null removes the number of a value';
        $val->set_value(null);
        $num = $val->get_value();
        $this->assertNull($num, $test_name);

        $test_name = 'the text of a text value is set';
        $val_txt = new value_text($this->usr);
        $val_txt->set_value(values::DB_TEXT);
        $txt = $val_txt->get_value();
        $this->assertSame(values::DB_TEXT, $txt, $test_name);

        $test_name = 'null removes the text of a text value';
        $val_txt->set_value(null);
        $txt = $val_txt->get_value();
        $this->assertNull($txt, $test_name);

        $test_name = 'the point of a geo value is set';
        $val = new value_geo($this->usr);
        $val->set_value(values::GEO);
        $geo = $val->get_value();
        $this->assertSame(values::GEO, $geo, $test_name);

        $test_name = 'null removes the point of a geo value';
        $val->set_value(null);
        $geo = $val->get_value();
        $this->assertNull($geo, $test_name);
    }

    public function test_set_value_of_result(): void
    {
        $test_name = 'the number of a result is set';
        $res = new result($this->usr);
        $res->set_value(values::PI);
        $num = $res->get_value();
        $this->assertSame(values::PI, $num, $test_name);

        $test_name = 'null removes the number of a result';
        $res->set_value(null);
        $num = $res->get_value();
        $this->assertNull($num, $test_name);
    }

    /**
     * @param int $count the number of words e.g. group_id::MAIN_PHRASES_STD for a main group
     * @return array the ids of the first words of words::TEST_WORD_IDS
     */
    private function word_ids_of(int $count): array
    {
        return array_keys(array_slice(words::TEST_WORD_IDS, 0, $count, true));
    }

    /**
     * @param int $count the number of words e.g. group_id::MAIN_PHRASES_STD for a main group
     * @return phrase_list the first words of words::TEST_WORD_IDS
     */
    private function phrase_list_of(int $count): phrase_list
    {
        $phr_lst = new phrase_list($this->usr);
        $names = array_slice(words::TEST_WORD_IDS, 0, $count, true);
        foreach ($names as $id => $name) {
            $phr_lst->add(CfgFormulaFixture::word($this->usr, $id, $name)->phrase());
        }
        return $phr_lst;
    }

    /**
     * @param int $count the number of phrases of the value
     * @return value a value without number of the first words of words::TEST_WORD_IDS
     */
    private function value_of(int $count): value
    {
        $val = new value($this->usr);
        $val->set_phrase_lst($this->phrase_list_of($count));
        return $val;
    }

    /**
     * @param int $count the number of phrases of the result
     * @return result a result without number of the first words of words::TEST_WORD_IDS
     */
    private function result_of(int $count): result
    {
        $res = new result($this->usr);
        $res->grp()->set_phrase_list($this->phrase_list_of($count));
        return $res;
    }

}
