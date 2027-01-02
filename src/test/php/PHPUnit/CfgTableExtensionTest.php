<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type;
use Zukunft\ZukunftCom\main\php\cfg\group\group_id;
use Zukunft\ZukunftCom\main\php\cfg\result\result;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\cfg\value\value_list;
use Zukunft\ZukunftCom\main\php\shared\const\words;

/**
 * table_extension of each backend class that declares it and has no block yet
 * the negative block of the result, a result moved by its source group, is in unit/result_tests
 */
final class CfgTableExtensionTest extends TestCase
{
    // the table extension of the prime table of one and of two phrases
    private const string EXT_ONE_PHRASE = group_id::TBL_EXT_PHRASE_ID . '1';
    private const string EXT_TWO_PHRASES = group_id::TBL_EXT_PHRASE_ID . '2';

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

    public function test_table_extension_group_id(): void
    {
        $test_name = 'the prime table of two phrases has the phrase count as extension';
        $grp_id = new group_id();
        $id = $grp_id->get_id_by_ids($this->word_ids_of(2));
        $ext = $grp_id->table_extension($id);
        $this->assertSame(self::EXT_TWO_PHRASES, $ext, $test_name);

        $test_name = 'the standard table of five phrases has no extension';
        $id = $grp_id->get_id_by_ids($this->word_ids_of(group_id::PRIME_PHRASES_STD + 1));
        $ext = $grp_id->table_extension($id);
        $this->assertSame('', $ext, $test_name);
    }

    public function test_table_extension_result(): void
    {
        $test_name = 'a result of one phrase is in the prime table of one phrase';
        $res = new result($this->usr);
        $res->set_grp(CfgSandboxFixture::group($this->usr, $this->word_ids_of(1)));
        $ext = $res->table_extension();
        $this->assertSame(self::EXT_ONE_PHRASE, $ext, $test_name);
    }

    public function test_table_extension_sandbox_list(): void
    {
        $test_name = 'a list of prime values reads the prime table';
        $val_lst = new value_list($this->usr);
        $ext = $val_lst->table_extension([sql_type::PRIME]);
        $this->assertSame(group_id::TBL_EXT_PRIME, $ext, $test_name);

        $test_name = 'a list without table type reads the table without extension';
        $ext = $val_lst->table_extension([]);
        $this->assertSame('', $ext, $test_name);
    }

    public function test_table_extension_sandbox_value(): void
    {
        $test_name = 'a value of two phrases is in the prime table of two phrases';
        $val = $this->value_of(2);
        $ext = $val->table_extension();
        $this->assertSame(self::EXT_TWO_PHRASES, $ext, $test_name);

        $test_name = 'a value of five phrases is in the standard table without extension';
        $val = $this->value_of(group_id::PRIME_PHRASES_STD + 1);
        $ext = $val->table_extension();
        $this->assertSame('', $ext, $test_name);
    }

    /**
     * @param int $count the number of words e.g. group_id::PRIME_PHRASES_STD + 1 for a standard group
     * @return array the ids of the first words of words::TEST_WORD_IDS
     */
    private function word_ids_of(int $count): array
    {
        return array_keys(array_slice(words::TEST_WORD_IDS, 0, $count, true));
    }

    /**
     * @param int $count the number of phrases of the value
     * @return value a value without number of the group of the first words of words::TEST_WORD_IDS
     */
    private function value_of(int $count): value
    {
        $val = new value($this->usr);
        $val->set_grp(CfgSandboxFixture::group($this->usr, $this->word_ids_of($count)));
        return $val;
    }

}
