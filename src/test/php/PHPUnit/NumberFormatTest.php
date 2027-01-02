<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\web\formula\formula;
use Zukunft\ZukunftCom\main\php\web\formula\formula_list;
use Zukunft\ZukunftCom\main\php\web\helper\number_format;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase_list;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\test\php\const\formula_names;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class NumberFormatTest extends TestCase
{
    // the factor of formula_names::SCALE_TONNE_EXP from tonne to kg and the way back
    private const float KG_PER_TONNE = 1000.0;
    private const float TONNE_PER_KG = 0.001;

    private mixed $previousUiSys = null;

    protected function setUp(): void
    {
        global $ui_sys;
        $this->previousUiSys = $ui_sys ?? null;
        // without a request cache the units are shown by their names, because no symbol is known
        $ui_sys = null;
    }

    protected function tearDown(): void
    {
        global $ui_sys;
        $ui_sys = $this->previousUiSys;
    }

    public function test_unit_conversions(): void
    {
        $test_name = 'a conversion formula converts both units with the id of the other unit';
        $msg = new user_message();
        $phr_lst = $this->mass_phrases($msg);
        $fmt = new number_format($this->mass_formulas($msg), $phr_lst);
        $cnv_lst = $fmt->unit_conversions($msg);
        $exp_lst = [
            [word_names::KG, word_names::TONNE, word_names::TONNE, self::TONNE_PER_KG, word_names::TONNE_ID],
            [word_names::TONNE, word_names::KG, word_names::KG, self::KG_PER_TONNE, word_names::KG_ID],
        ];
        $this->assertSame($exp_lst, $cnv_lst, $test_name);

        $test_name = 'a conversion formula of units that are not preloaded converts nothing';
        $msg = new user_message();
        $phr_lst = new phrase_list();
        $fmt = new number_format($this->mass_formulas($msg), $phr_lst);
        $cnv_lst = $fmt->unit_conversions($msg);
        $this->assertSame([], $cnv_lst, $test_name);
    }

    public function test_unit_text(): void
    {
        $test_name = 'a unit without a known symbol is shown by its name';
        $msg = new user_message();
        $fmt = new number_format(new formula_list(), new phrase_list());
        $fmt->unit = $this->phrase_of(word_names::TONNE_ID, word_names::TONNE);
        $unit_txt = $fmt->unit_text($msg);
        $this->assertSame(word_names::TONNE, $unit_txt, $test_name);

        $test_name = 'a group without a unit shows no unit';
        $msg = new user_message();
        $fmt = new number_format(new formula_list(), new phrase_list());
        $unit_txt = $fmt->unit_text($msg);
        $this->assertSame('', $unit_txt, $test_name);
    }

    /**
     * @param user_message $msg to collect the problems of the list add
     * @return formula_list the formula that converts tonne to kg like the preloaded unit formulas
     */
    private function mass_formulas(user_message $msg): formula_list
    {
        $frm = new formula();
        $frm->set_id(formula_names::SCALE_TONNE_ID);
        $frm->set_name(formula_names::SCALE_TONNE);
        $frm->set_usr_text(formula_names::SCALE_TONNE_EXP);
        $frm_lst = new formula_list();
        $frm_lst->add($frm, $msg);
        return $frm_lst;
    }

    /**
     * @param user_message $msg to collect the problems of the list add
     * @return phrase_list the units kg and tonne that the formula names
     */
    private function mass_phrases(user_message $msg): phrase_list
    {
        $phr_lst = new phrase_list();
        $phr_lst->add($this->phrase_of(word_names::KG_ID, word_names::KG), $msg);
        $phr_lst->add($this->phrase_of(word_names::TONNE_ID, word_names::TONNE), $msg);
        return $phr_lst;
    }

    /**
     * @param int $id the database id of the word of the phrase
     * @param string $name the name of the word
     * @return phrase the frontend phrase of the word
     */
    private function phrase_of(int $id, string $name): phrase
    {
        $phr = new phrase();
        $phr->set_id($id);
        $phr->set_name($name);
        return $phr;
    }
}
