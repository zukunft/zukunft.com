<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use DateTime;
use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type;
use Zukunft\ZukunftCom\main\php\cfg\group\group_id;
use Zukunft\ZukunftCom\main\php\cfg\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\cfg\value\value_geo;
use Zukunft\ZukunftCom\main\php\cfg\value\value_text;
use Zukunft\ZukunftCom\main\php\cfg\value\value_time;
use Zukunft\ZukunftCom\main\php\shared\const\chars;
use Zukunft\ZukunftCom\main\php\shared\const\fields\group_fields;
use Zukunft\ZukunftCom\main\php\shared\const\sources;
use Zukunft\ZukunftCom\main\php\shared\const\values;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class CfgValueTest extends TestCase
{
    // the group of only the word Pi, whose 64-bit key is the id of the word
    private const int PI_WORD_GROUP_ID = word_names::PI_ID;
    // the symbol of the triple "π (unit symbol)" in an expression
    private const string PI_SYMBOL_SYMBOL = chars::TRIPLE_START . triple_names::PI_SYMBOL_ID . chars::TRIPLE_END;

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

    public function test_is_same_val(): void
    {
        $test_name = 'a value with the same group, user and number is the same';
        $val = $this->pi_value();
        $val_pi = $this->pi_value();
        $is_same = $val->is_same_val($val_pi);
        $this->assertTrue($is_same, $test_name);

        $test_name = 'a value with another number is not the same';
        $val_pi->set_number(values::E);
        $is_same = $val->is_same_val($val_pi);
        $this->assertFalse($is_same, $test_name);
    }

    public function test_set_group_id_by_phrase_list(): void
    {
        $test_name = 'the group id is set by the phrases with the same name and a database id';
        $wrd_new = CfgFormulaFixture::word($this->usr, 0, word_names::PI);
        $wrd_pi = CfgFormulaFixture::word($this->usr, word_names::PI_ID, word_names::PI);
        $val = new value($this->usr);
        $val->set_phrase_lst(CfgFormulaFixture::phrase_list($this->usr, [$wrd_new]));
        $db_phr_lst = CfgFormulaFixture::phrase_list($this->usr, [$wrd_pi]);
        $msg = $val->set_group_id_by_phrase_list($db_phr_lst);
        $is_ok = $msg->is_ok();
        $grp_id = $val->id();
        $this->assertTrue($is_ok, $test_name);
        $this->assertSame(self::PI_WORD_GROUP_ID, $grp_id, $test_name);

        $test_name = 'a phrase without a database id is reported and the group id stays empty';
        $val = new value($this->usr);
        $val->set_phrase_lst(CfgFormulaFixture::phrase_list($this->usr, [$wrd_new]));
        $msg = $val->set_group_id_by_phrase_list(new phrase_list($this->usr));
        $msg_ids = array_column($msg->msg_var_lst, 0);
        $grp_id = $val->id();
        $this->assertContains(msg_id::PHRASE_MISSING_MSG, $msg_ids, $test_name);
        $this->assertSame(0, $grp_id, $test_name);
    }

    public function test_get_symbol(): void
    {
        $test_name = 'the symbol is the term of the expression that the value has been used for';
        $val = $this->pi_value();
        $val->set_symbol(self::PI_SYMBOL_SYMBOL);
        $symbol = $val->get_symbol();
        $this->assertSame(self::PI_SYMBOL_SYMBOL, $symbol, $test_name);

        $test_name = 'a value that has not been used in an expression has no symbol';
        $val = $this->pi_value();
        $symbol = $val->get_symbol();
        $this->assertSame('', $symbol, $test_name);
    }

    public function test_figure(): void
    {
        $test_name = 'the figure of a value has the symbol of the value';
        $val = $this->pi_value();
        $val->set_symbol(self::PI_SYMBOL_SYMBOL);
        $fig = $val->figure();
        $symbol = $fig->get_symbol();
        $this->assertSame(self::PI_SYMBOL_SYMBOL, $symbol, $test_name);

        $test_name = 'the figure of a value is no calculated result';
        $val = $this->pi_value();
        $fig = $val->figure();
        $is_result = $fig->is_result();
        $this->assertFalse($is_result, $test_name);
    }

    public function test_phr_names(): void
    {
        $test_name = 'the phrase names are the names of the value phrases';
        $val = $this->pi_value();
        $names = $val->phr_names();
        $this->assertSame([triple_names::PI_SYMBOL], $names, $test_name);

        $test_name = 'a value without phrases has no phrase names';
        $val = new value($this->usr);
        $names = $val->phr_names();
        $this->assertSame([], $names, $test_name);
    }

    public function test_grp_id(): void
    {
        $test_name = 'the group id is the key of the value phrases';
        $val = $this->pi_value();
        $grp_id = $val->grp_id();
        $this->assertSame(values::PI_ID, $grp_id, $test_name);

        $test_name = 'a value without phrases has no group id';
        $val = new value($this->usr);
        $grp_id = $val->grp_id();
        $this->assertSame(0, $grp_id, $test_name);
    }

    public function test_set_phrase_lst(): void
    {
        $test_name = 'the phrases of the list are the phrases of the value';
        $trp = CfgFormulaFixture::triple($this->usr, triple_names::PI_SYMBOL_ID, triple_names::PI_SYMBOL);
        $val = new value($this->usr);
        $val->set_phrase_lst(CfgFormulaFixture::phrase_list($this->usr, [$trp]));
        $names = $val->phrase_list()->names();
        $this->assertSame([triple_names::PI_SYMBOL], $names, $test_name);

        $test_name = 'an empty list removes the phrases of the value';
        $val->set_phrase_lst(new phrase_list($this->usr));
        $names = $val->phrase_list()->names();
        $this->assertSame([], $names, $test_name);
    }

    public function test_id_field_list(): void
    {
        $test_name = 'the prime table has one id field per prime phrase';
        $val = $this->pi_value();
        $fld_lst = $val->id_field_list(sql_type::PRIME);
        $fld_cnt = count($fld_lst);
        $this->assertSame(group_id::PRIME_PHRASES_STD, $fld_cnt, $test_name);

        $test_name = 'the other tables have the group id as id field';
        $fld = $val->id_field_list();
        $this->assertSame(group_fields::FLD_ID, $fld, $test_name);
    }

    public function test_trp_lst(): void
    {
        $test_name = 'the triple list has the triples of the value';
        $val = $this->pi_value();
        $names = $val->trp_lst()->names();
        $this->assertSame([triple_names::PI_SYMBOL], $names, $test_name);

        $test_name = 'a value of a word has no triples';
        $val = $this->minute_value();
        $names = $val->trp_lst()->names();
        $this->assertSame([], $names, $test_name);
    }

    public function test_wrd_lst(): void
    {
        $test_name = 'the word list has the words of the value';
        $val = $this->minute_value();
        $names = $val->wrd_lst()->names();
        $this->assertSame([word_names::MINUTE], $names, $test_name);

        $test_name = 'a value of a triple has no words';
        $val = $this->pi_value();
        $names = $val->wrd_lst()->names();
        $this->assertSame([], $names, $test_name);
    }

    public function test_match_all(): void
    {
        $test_name = 'a value matches the names of its phrases';
        $val = $this->pi_value();
        $is_match = $val->match_all([triple_names::PI_SYMBOL]);
        $this->assertTrue($is_match, $test_name);

        $test_name = 'a value does not match the name of a phrase that it does not have';
        $is_match = $val->match_all([triple_names::PI_SYMBOL, word_names::MINUTE]);
        $this->assertFalse($is_match, $test_name);
    }

    public function test_last_update(): void
    {
        $test_name = 'the last update is the time that has been set';
        $val = $this->pi_value();
        $now = new DateTime();
        $val->set_last_update($now);
        $time = $val->last_update();
        $this->assertSame($now, $time, $test_name);

        $test_name = 'a new value has no last update';
        $val = $this->pi_value();
        $time = $val->last_update();
        $this->assertNull($time, $test_name);
    }

    public function test_updated(): void
    {
        $test_name = 'the updated clone has no last update, so that the depending results are calculated again';
        $val = $this->pi_value();
        $now = new DateTime();
        $val->set_last_update($now);
        $val_upd = $val->updated();
        $time = $val_upd->last_update();
        $this->assertNull($time, $test_name);

        $test_name = 'the value itself keeps its last update';
        $val = $this->pi_value();
        $val->set_last_update($now);
        $val->updated();
        $time = $val->last_update();
        $this->assertSame($now, $time, $test_name);
    }

    public function test_value_type(): void
    {
        $test_name = 'a text value is saved in the text table';
        $val_txt = new value_text($this->usr);
        $typ = $val_txt->value_type();
        $this->assertSame(sql_type::TEXT, $typ, $test_name);

        $test_name = 'a number is saved in the numeric table';
        $val = new value($this->usr);
        $typ = $val->value_type();
        $this->assertSame(sql_type::NUMERIC, $typ, $test_name);
    }

    public function test_is_text(): void
    {
        $test_name = 'a text value is a text';
        $val_txt = new value_text($this->usr);
        $is_text = $val_txt->is_text();
        $this->assertTrue($is_text, $test_name);

        $test_name = 'a number is no text';
        $val = new value($this->usr);
        $is_text = $val->is_text();
        $this->assertFalse($is_text, $test_name);

        $test_name = 'a text value is a text value';
        $is_text = $val_txt->is_text_value();
        $this->assertTrue($is_text, $test_name);

        $test_name = 'a number is no text value';
        $is_text = $val->is_text_value();
        $this->assertFalse($is_text, $test_name);
    }

    public function test_is_time(): void
    {
        $test_name = 'a time value is a time';
        $val = new value_time($this->usr);
        $is_time = $val->is_time();
        $this->assertTrue($is_time, $test_name);

        $test_name = 'a time value is a time value';
        $is_time = $val->is_time_value();
        $this->assertTrue($is_time, $test_name);

        $test_name = 'a number is no time';
        $val = new value($this->usr);
        $is_time = $val->is_time();
        $this->assertFalse($is_time, $test_name);

        $test_name = 'a number is no time value';
        $is_time = $val->is_time_value();
        $this->assertFalse($is_time, $test_name);
    }

    public function test_is_geo(): void
    {
        $test_name = 'a geolocation value is a geolocation';
        $val = new value_geo($this->usr);
        $is_geo = $val->is_geo();
        $this->assertTrue($is_geo, $test_name);

        $test_name = 'a geolocation value is a geolocation value';
        $is_geo = $val->is_geo_value();
        $this->assertTrue($is_geo, $test_name);

        $test_name = 'a number is no geolocation';
        $val = new value($this->usr);
        $is_geo = $val->is_geo();
        $this->assertFalse($is_geo, $test_name);

        $test_name = 'a number is no geolocation value';
        $is_geo = $val->is_geo_value();
        $this->assertFalse($is_geo, $test_name);
    }

    public function test_set_text_value(): void
    {
        $test_name = 'the text that has been set is the value';
        $val = new value_text($this->usr);
        $val->set_text_value(values::DB_TEXT);
        $txt = $val->get_value();
        $this->assertSame(values::DB_TEXT, $txt, $test_name);

        $test_name = 'a text value set to null has no text';
        $val->set_text_value(null);
        $txt = $val->get_value();
        $this->assertNull($txt, $test_name);
    }

    public function test_is_empty_text(): void
    {
        $test_name = 'a text value without text is an empty text';
        $val = new value_text($this->usr);
        $is_empty = $val->is_empty_text();
        $this->assertTrue($is_empty, $test_name);

        $test_name = 'a text value with a text is no empty text';
        $val->set_text_value(values::DB_TEXT);
        $is_empty = $val->is_empty_text();
        $this->assertFalse($is_empty, $test_name);

        $test_name = 'a number is never an empty text';
        $val = $this->pi_value();
        $is_empty = $val->is_empty_text();
        $this->assertFalse($is_empty, $test_name);

        $test_name = 'a value without number is no empty text either, because only a text value can be one';
        $val = $this->minute_value();
        $is_empty = $val->is_empty_text();
        $this->assertFalse($is_empty, $test_name);
    }

    public function test_get_source_id(): void
    {
        $test_name = 'the source id is the id of the source that has been set';
        $val = $this->pi_value();
        $val->set_source_id(sources::BFS_ID);
        $src_id = $val->get_source_id();
        $this->assertSame(sources::BFS_ID, $src_id, $test_name);

        $test_name = 'a value without source has the source id zero';
        $val = $this->pi_value();
        $src_id = $val->get_source_id();
        $this->assertSame(0, $src_id, $test_name);
    }

    /**
     * @return value the number pi of the triple "π (unit symbol)"
     */
    private function pi_value(): value
    {
        $trp = CfgFormulaFixture::triple($this->usr, triple_names::PI_SYMBOL_ID, triple_names::PI_SYMBOL);
        $val = new value($this->usr);
        $val->set_phrase_lst(CfgFormulaFixture::phrase_list($this->usr, [$trp]));
        $val->set_number(values::PI);
        return $val;
    }

    /**
     * @return value a value of the word "minute" without number
     */
    private function minute_value(): value
    {
        $wrd_minute = CfgFormulaFixture::word($this->usr, word_names::MINUTE_ID, word_names::MINUTE);
        $val = new value($this->usr);
        $val->set_phrase_lst(CfgFormulaFixture::phrase_list($this->usr, [$wrd_minute]));
        return $val;
    }

}
