<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_cache;
use Zukunft\ZukunftCom\main\php\cfg\result\result;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class CfgFormulaCacheTest extends TestCase
{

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

    public function test_set_calculated(): void
    {
        $test_name = 'a result that the job has calculated again is calculated';
        $frm_cac = new formula_cache($this->usr);
        $res = $this->word_result(word_names::PI_ID, word_names::PI);
        $frm_cac->set_calculated($res);
        $is_calculated = $frm_cac->is_calculated($res);
        $this->assertTrue($is_calculated, $test_name);

        $test_name = 'a result of another group is not calculated by the calculation of the first one';
        $frm_cac = new formula_cache($this->usr);
        $frm_cac->set_calculated($res);
        $res = $this->word_result(word_names::CITY_ID, word_names::CITY);
        $is_calculated = $frm_cac->is_calculated($res);
        $this->assertFalse($is_calculated, $test_name);
    }

    /**
     * @param int $id the database id of the word
     * @param string $name the name of the word
     * @return result the result of the given word, so that the result id is the id of the word group
     */
    private function word_result(int $id, string $name): result
    {
        $wrd = CfgFormulaFixture::word($this->usr, $id, $name);
        $res = new result($this->usr);
        $res->grp()->set_phrase_list(CfgFormulaFixture::phrase_list($this->usr, [$wrd]));
        return $res;
    }

}
