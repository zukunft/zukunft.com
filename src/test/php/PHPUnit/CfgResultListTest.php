<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\result\result;
use Zukunft\ZukunftCom\main\php\cfg\result\result_list;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class CfgResultListTest extends TestCase
{
    // the number of entries after the same result has been added twice
    private const int CNT_WITH_DUPLICATE = 2;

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

    public function test_add_result_direct(): void
    {
        $test_name = 'a result is added without the check for a double, because an imported result has no id yet';
        $res = $this->pi_result();
        $res_lst = new result_list($this->usr);
        $res_lst->add_result_direct($res);
        $res_lst->add_result_direct($res);
        $res_cnt = $res_lst->count();
        $this->assertSame(self::CNT_WITH_DUPLICATE, $res_cnt, $test_name);

        $test_name = 'a missing result is not added';
        $res_lst = new result_list($this->usr);
        $res_lst->add_result_direct(null);
        $res_cnt = $res_lst->count();
        $this->assertSame(0, $res_cnt, $test_name);
    }

    /**
     * @return result the result of the word Pi without number
     */
    private function pi_result(): result
    {
        $wrd_pi = CfgFormulaFixture::word($this->usr, word_names::PI_ID, word_names::PI);
        $res = new result($this->usr);
        $res->grp()->set_phrase_list(CfgFormulaFixture::phrase_list($this->usr, [$wrd_pi]));
        return $res;
    }

}
