<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_db;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula;
use Zukunft\ZukunftCom\main\php\cfg\formula\formula_list;
use Zukunft\ZukunftCom\main\php\cfg\helper\config_numbers;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_message;
use Zukunft\ZukunftCom\main\php\shared\const\triples;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\test\php\const\formula_names;

final class CfgFormulaListTest extends TestCase
{
    // the config names of the milliseconds to calculate one formula and of the seconds of the frontend response
    private const array CALC_DELAY_NAMES = [words::CALCULATION, triples::BLOCK_SIZE, triples::AVERAGE_DELAY];
    private const array RESPONSE_NAMES = [triples::RESPONSE_TIME, words::MIN, words::FRONTEND, words::BEHAVIOUR];
    private const float CALC_DELAY_MS = 100.0;
    private const float RESPONSE_SEC = 1.0;
    // 50 formulas of 100 ms each take 5 s, which are 5 blocks of the response time, and 2 formulas less than one
    private const int FORMULAS = 50;
    private const int BLOCKS = 5;
    private const int FORMULAS_FEW = 2;
    private const int ONE_BLOCK = 1;

    private mixed $previous_sys = null;
    private mixed $previous_cfg = null;
    private ?user $usr = null;

    protected function setUp(): void
    {
        global $sys;
        global $cfg;
        $this->previous_sys = $sys ?? null;
        $this->previous_cfg = $cfg ?? null;
        $sys = CfgFormulaFixture::system_cache();
        $this->usr = CfgFormulaFixture::test_user();
    }

    protected function tearDown(): void
    {
        global $sys;
        global $cfg;
        $sys = $this->previous_sys;
        $cfg = $this->previous_cfg;
    }

    public function test_missing_ids(): void
    {
        $test_name = 'a formula without database id is missing';
        $msg = new user_message($this->usr);
        $frm_lst = new formula_list($this->usr);
        $frm_lst->add($this->scale_formula());
        $frm_lst->add_by_name_direct($this->increase_formula(0), $msg);
        $sel_lst = $frm_lst->missing_ids($msg);
        $names = $sel_lst->names();
        $this->assertSame([formula_names::INCREASE], $names, $test_name);

        $test_name = 'a list of formulas with database id has no missing formula';
        $frm_lst = new formula_list($this->usr);
        $frm_lst->add($this->scale_formula());
        $sel_lst = $frm_lst->missing_ids($msg);
        $names = $sel_lst->names();
        $this->assertSame([], $names, $test_name);
    }

    public function test_remove(): void
    {
        $test_name = 'the formulas of the given list are removed';
        $frm_lst = new formula_list($this->usr);
        $frm_lst->add($this->scale_formula());
        $frm_lst->add($this->increase_formula(formula_names::INCREASE_ID));
        $frm_other_lst = new formula_list($this->usr);
        $frm_other_lst->add($this->increase_formula(formula_names::INCREASE_ID));
        $frm_lst->remove($frm_other_lst);
        $names = $frm_lst->names();
        $this->assertSame([formula_names::SCALE_TO_SEC], $names, $test_name);

        $test_name = 'a formula that is not in the given list is kept';
        $frm_lst = new formula_list($this->usr);
        $frm_lst->add($this->scale_formula());
        $frm_lst->remove($frm_other_lst);
        $names = $frm_lst->names();
        $this->assertSame([formula_names::SCALE_TO_SEC], $names, $test_name);
    }

    public function test_term_list(): void
    {
        $test_name = 'each formula of the list is a term';
        $frm_lst = new formula_list($this->usr);
        $frm_lst->add($this->scale_formula());
        $trm_lst = $frm_lst->term_list();
        $names = $trm_lst->names();
        $this->assertSame([formula_names::SCALE_TO_SEC], $names, $test_name);

        $test_name = 'a list without formulas has no terms';
        $frm_lst = new formula_list($this->usr);
        $trm_lst = $frm_lst->term_list();
        $names = $trm_lst->names();
        $this->assertSame([], $names, $test_name);
    }

    public function test_term_lst_of_names(): void
    {
        $test_name = 'a formula with an expression is a term by its name';
        $frm = $this->increase_formula(0);
        $frm->usr_text = formula_names::INCREASE_EXP;
        $frm_lst = new formula_list($this->usr);
        $frm_lst->add($frm);
        $trm_lst = $frm_lst->term_lst_of_names();
        $names = $trm_lst->names();
        $this->assertSame([formula_names::INCREASE], $names, $test_name);

        $test_name = 'a formula without an expression is not ready and no term';
        $frm_lst = new formula_list($this->usr);
        $frm_lst->add($this->scale_formula());
        $trm_lst = $frm_lst->term_lst_of_names();
        $names = $trm_lst->names();
        $this->assertSame([], $names, $test_name);
    }

    public function test_calc_blocks(): void
    {
        $test_name = 'the formulas are split into blocks that each take the response time of the frontend';
        global $cfg;
        $cfg = $this->calc_config();
        $msg = new user_message($this->usr);
        $db_con = new sql_db();
        $frm_lst = new formula_list($this->usr);
        $blocks = $frm_lst->calc_blocks($db_con, $msg, self::FORMULAS);
        $this->assertSame(self::BLOCKS, $blocks, $test_name);

        $test_name = 'less formulas than one block can calculate are still one block';
        $blocks = $frm_lst->calc_blocks($db_con, $msg, self::FORMULAS_FEW);
        $this->assertSame(self::ONE_BLOCK, $blocks, $test_name);
    }

    /**
     * @return formula the scale formula with its database id, but without expression
     */
    private function scale_formula(): formula
    {
        $frm = new formula($this->usr);
        $frm->set(formula_names::SCALE_TO_SEC_ID, formula_names::SCALE_TO_SEC);
        return $frm;
    }

    /**
     * @param int $id the database id of the formula or 0 for a formula that is not yet saved
     * @return formula the increase formula without expression
     */
    private function increase_formula(int $id): formula
    {
        $frm = new formula($this->usr);
        $frm->set($id, formula_names::INCREASE);
        return $frm;
    }

    /**
     * @return config_numbers the config with only the times of calc_blocks, read from the cached config json
     */
    private function calc_config(): config_numbers
    {
        $cfg = new config_numbers($this->usr);
        $delay_row = $this->config_row(self::CALC_DELAY_NAMES, self::CALC_DELAY_MS);
        $response_row = $this->config_row(self::RESPONSE_NAMES, self::RESPONSE_SEC);
        $cfg->set_cache_json([$delay_row, $response_row]);
        return $cfg;
    }

    /**
     * @param array $names the config.yaml names of the setting
     * @param float $number the value of the setting
     * @return array the row of the setting in the cached config json
     */
    private function config_row(array $names, float $number): array
    {
        $phr_rows = array_map(fn(string $name) => [json_fields::NAME => $name], $names);
        return [json_fields::PHRASES => $phr_rows, json_fields::NUMBER => $number];
    }

}
