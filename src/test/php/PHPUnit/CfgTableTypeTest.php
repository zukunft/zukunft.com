<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type;
use Zukunft\ZukunftCom\main\php\cfg\group\group_id;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\value\value;
use Zukunft\ZukunftCom\main\php\shared\const\words;

/**
 * table_type of the group id and of the value
 * the blocks of the group and of the result are in unit/group_tests and unit/result_tests
 */
final class CfgTableTypeTest extends TestCase
{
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

    public function test_table_type_group_id(): void
    {
        $test_name = 'the key of two phrases selects the prime table';
        $grp_id = new group_id();
        $id = $grp_id->get_id_by_ids($this->word_ids_of(2));
        $tbl_typ = $grp_id->table_type($id);
        $this->assertSame(sql_type::PRIME, $tbl_typ, $test_name);

        $test_name = 'the key of five phrases does not fit the prime table and selects the standard table';
        $id = $grp_id->get_id_by_ids($this->word_ids_of(group_id::PRIME_PHRASES_STD + 1));
        $tbl_typ = $grp_id->table_type($id);
        $this->assertSame(sql_type::MOST, $tbl_typ, $test_name);
    }

    public function test_table_type_sandbox_value(): void
    {
        $test_name = 'a value of two phrases is in the prime table';
        $val = $this->value_of(2);
        $tbl_typ = $val->table_type();
        $this->assertSame(sql_type::PRIME, $tbl_typ, $test_name);

        $test_name = 'a value of more than the standard phrases is in the big table';
        $val = $this->value_of(group_id::STANDARD_PHRASES + 1);
        $tbl_typ = $val->table_type();
        $this->assertSame(sql_type::BIG, $tbl_typ, $test_name);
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
