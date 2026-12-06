<?php

/*

    test/php/unit_ui/number_format_ui_tests.php - the unit and the decimals of a group of numbers
    -------------------------------------------


    This file is part of zukunft.com - calc with words

    zukunft.com is free software: you can redistribute it and/or modify it
    under the terms of the GNU General Public License as
    published by the Free Software Foundation, either version 3 of
    the License, or (at your option) any later version.
    zukunft.com is distributed in the hope that it will be useful,
    but WITHOUT ANY WARRANTY; without even the implied warranty of
    MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
    GNU General Public License for more details.

    You should have received a copy of the GNU General Public License
    along with zukunft.com. If not, see <http://www.gnu.org/licenses/agpl.html>.

    To contact the authors write to:
    Timon Zielonka <timon@zukunft.com>

    Copyright (c) 1995-2026 zukunft.com AG, Zurich
    Heang Lor <heang@zukunft.com>

    http://zukunft.com

*/

namespace Zukunft\ZukunftCom\test\php\unit_ui;

use Zukunft\ZukunftCom\main\php\web\const\paths as html_paths;

include_once html_paths::HELPER . 'number_format.php';

use Zukunft\ZukunftCom\main\php\web\formula\formula_list as formula_list_ui;
use Zukunft\ZukunftCom\main\php\web\helper\number_format;
use Zukunft\ZukunftCom\main\php\web\phrase\phrase as phrase_ui;
use Zukunft\ZukunftCom\main\php\web\user\user_message as user_message_ui;
use Zukunft\ZukunftCom\test\php\const\word_names;
use Zukunft\ZukunftCom\test\php\create\test_formulas;
use Zukunft\ZukunftCom\test\php\create\test_phrases;
use Zukunft\ZukunftCom\test\php\create\test_words;
use Zukunft\ZukunftCom\test\php\utils\test_cleanup;

class number_format_ui_tests
{
    // the target digits of the default tier (config.yaml number format > digits > default)
    const int DIGITS = 4;
    // the factor of formula_names::SCALE_BIL_TO_ONE_EXP
    const float BILLION_TO_ONE = 1000000000;

    function run(test_cleanup $t): void
    {
        $t_frm = new test_formulas($t);
        $t_phr = new test_phrases($t);
        $t_wrd = new test_words($t);
        $msg_ui = new user_message_ui();

        // start the test section (ts)
        $ts = 'unit ui number format ';
        $t->header($ts);

        $phr_lst = $t_phr->phrase_list_mass_ui();
        $kg = $phr_lst->get_by_name(word_names::KG, $msg_ui);
        $tonne = $phr_lst->get_by_name(word_names::TONNE, $msg_ui);

        $t->subheader($ts . 'larger unit');

        // the largest number has more digits than the target, so the column is shown in tonne
        $test_name = 'a column of large kg numbers is shown in tonne';
        $fmt = new number_format($t_frm->formula_list_mass_ui(), $phr_lst);
        $fmt->group([10482.2, 2000, 113805.2, -2948.83], $kg, self::DIGITS, $msg_ui);
        $unit_name = $fmt->unit->name();
        $t->assert($test_name, $unit_name, word_names::TONNE);
        $test_name = '... with the decimals that the largest number leaves to the target digits';
        $t->assert($test_name, $fmt->decimals, 1);
        $test_name = '... so that a round number shows the decimals of the column';
        $t->assert($test_name, $fmt->text(2000), '2.0');
        $test_name = '... and the float noise of a calculation does not change the rounding';
        $noise_fmt = new number_format();
        $noise_fmt->decimals = 2;
        $t->assert($test_name, $noise_fmt->text(0.00499999999), '0.01');
        // negative: a number that is really below the half is rounded down
        $test_name = '... but a real smaller number is rounded down';
        $t->assert($test_name, $noise_fmt->text(0.004999), '0.00');
        $test_name = '... and a negative number keeps its sign';
        $t->assert($test_name, $fmt->text(-2948.83), '-2.9');

        // negative: a column whose largest number fits the target digits keeps the unit
        $test_name = 'a column of small kg numbers stays in kg';
        $fmt->group([349.41, 66.67, 3793.51], $kg, self::DIGITS, $msg_ui);
        $unit_name = $fmt->unit->name();
        $t->assert($test_name, $unit_name, word_names::KG);
        $test_name = '... without decimals, because the largest number has the target digits';
        $t->assert($test_name, $fmt->text(66.67), '67');

        $t->subheader($ts . 'smaller unit');

        // a number below one is shown in the smaller unit as long as it keeps the target digits
        $test_name = 'a column below one tonne is shown in kg';
        $fmt->group([0.123456], $tonne, self::DIGITS, $msg_ui);
        $unit_name = $fmt->unit->name();
        $t->assert($test_name, $unit_name, word_names::KG);
        $test_name = '... with the decimals of the target digits';
        $t->assert($test_name, $fmt->text(0.123456), '123.5');

        $t->subheader($ts . 'no conversion');

        // negative: without a formula the unit is kept and only the decimals are decided
        $test_name = 'a unit without a conversion formula is kept';
        $no_cnv = new number_format(new formula_list_ui(), $phr_lst);
        $no_cnv->group([248880, 8296], $kg, self::DIGITS, $msg_ui);
        $unit_name = $no_cnv->unit->name();
        $t->assert($test_name, $unit_name, word_names::KG);
        $test_name = '... and the number keeps all its integer digits';
        $t->assert($test_name, $no_cnv->text(248880), "248'880");

        // negative: a column whose header names the unit is never converted
        $test_name = 'a group without a unit shares only the decimals';
        $fmt->group([1119.96, 49.9], null, self::DIGITS, $msg_ui);
        $t->assert($test_name, $fmt->text(49.9), '50');

        $test_name = 'a group of zeros has no decimals';
        $fmt->group([0], $kg, self::DIGITS, $msg_ui);
        $t->assert($test_name, $fmt->text(0), '0');

        $t->subheader($ts . 'script');

        // the script converts like group() and links a converted unit to its page, also if the page has no number of it
        $test_name = 'the conversion of kg to tonne for the script names the id of tonne';
        $cnv_lst = $fmt->unit_conversions($msg_ui);
        $to_tonne = array_values(array_filter($cnv_lst, fn(array $cnv) => $cnv[0] == word_names::KG))[0] ?? [];
        [, $to_name, , , $to_id] = array_pad($to_tonne, 5, null);
        $t->assert($test_name, [$to_name, $to_id], [word_names::TONNE, $tonne->id()]);
        // negative: the way back names kg
        $test_name = '... and the way back the id of kg';
        $to_kg = array_values(array_filter($cnv_lst, fn(array $cnv) => $cnv[0] == word_names::TONNE))[0] ?? [];
        [, $back_name, , , $back_id] = array_pad($to_kg, 5, null);
        $t->assert($test_name, [$back_name, $back_id], [word_names::KG, $kg->id()]);

        $t->subheader($ts . 'scaling');

        // a table column converts a number of another scaling e.g. billion to the scaling of the column
        $test_name = 'the factor of billion to one is read from the scaling formula';
        $scl_fmt = new number_format($t_frm->formula_list_scaling_ui(), $phr_lst);
        $billion = new phrase_ui($t_wrd->word_billion()->phrase()->api_json());
        $t->assert($test_name, $scl_fmt->scaling_to_one($billion), self::BILLION_TO_ONE);
        // negative: a scaling without a formula to one has no factor, so its numbers cannot be converted
        $test_name = '... but million has no factor without its formula';
        $million = new phrase_ui($t_wrd->word_million()->phrase()->api_json());
        $t->assert_null($test_name, $scl_fmt->scaling_to_one($million));
        // negative: a conversion between two units is no scaling to one
        $test_name = '... and tonne is no scaling to one';
        $t->assert_null($test_name, $fmt->scaling_to_one($tonne));
    }

}
