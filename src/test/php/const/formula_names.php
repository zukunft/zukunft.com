<?php

/*

    test/php/const/formula_names.php - predefined formulas used only for system testing
    --------------------------------

    the formulas used in the backend and frontend are in main/php/shared/const/formulas.php
    this separate class holds the test-only formulas, ids, expressions and lists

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

    Copyright (c) 1995-2025 zukunft.com AG, Zurich
    Heang Lor <heang@zukunft.com>

    http://zukunft.com

*/

namespace Zukunft\ZukunftCom\test\php\const;

use Zukunft\ZukunftCom\main\php\shared\const\formulas as shared_formulas;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;

class formula_names
{

    // formulas for stand-alone unit tests that are added with the system initial data load
    // *_COM is the tooltip for the formula; to have the comments on one place the yaml is the preferred place
    // *_ID is the expected database id only used for system testing
    // *_EXP is the formula expression in the human-readable format
    // *_DB is the formula expression in the database reference format
    // the frontend preselects these formulas, so their ids are defined in the shared const
    const int NOT_SET_ID = shared_formulas::NOT_SET_ID;
    const string SCALE_TO_SEC = 'scale minute to sec';
    const string SCALE_TO_SEC_EXP = '"second (time)" = "minute" * 60';
    const string SCALE_TO_SEC_EXP_REF = '{w24}={w104}*60';
    // the right side of the formula split at the symbol of its only element group "minute"
    const string SCALE_TO_SEC_EXP_REF_R = '{w104}*60';
    const string SCALE_TO_SEC_MINUTE_SYMBOL = '{w104}';
    const string SCALE_TO_SEC_EXP_REF_R_REST = '*60';
    const string SCALE_TO_SEC_LATEX = '\text{s} = 60 \cdot \text{min}';
    const string SCALE_TO_SEC_LATEX_NUMBER = '60';
    const string SCALE_TO_SEC_EXP_REF_SHORT_SYMBOL = '{w24}={w}*60';
    // a term id of the database expression that is not a number
    const string REF_ID_NOT_A_NUMBER = 'wO';
    const string SCALE_TO_SEC_EXP_REF_ID_NOT_A_NUMBER = '{w24}={' . self::REF_ID_NOT_A_NUMBER . '}*60';
    const string SCALE_TO_SEC_EXP_REF_SYMBOL_NOT_VALID = '{w24}={d1}*60';
    const string SCALE_TO_SEC_EXP_PHRASE_ID_NOT_VALID = '{wO}={w104}*60';
    const string SCALE_TO_SEC_COM = 'to convert times in minutes to seconds and the other way round';
    const string SCALE_TO_SEC_CODE_ID = 'scale_minute_to_sec';
    const int SCALE_TO_SEC_ID = 1;
    // the unit conversion of units.json that the number format uses to show kg in tonne
    const string SCALE_TONNE = 'scale tonne to kg';
    // the unit conversion of units.json that the number format uses to show kWh in MWh e.g. 248.9 MWh of the PV
    // balance; its unit "megawatt hour" is a triple (megawatt times hour), unlike the word tonne
    const string SCALE_MWH = 'scale MWh to kWh';
    const string MEGAWATT_HOUR = 'megawatt hour';
    // the formula of the result row autarky of pv_lifetime_balance.json, which the calculator
    // editor changes; the changed expression leaves out the battery discharge of the original
    const string AUTARKY = 'autarky formula';
    const string AUTARKY_OPERAND_REMOVED = 'battery discharge';
    const int SCALE_TONNE_ID = 10;
    const string SCALE_TONNE_EXP = '"' . word_names::KG . '" = "' . word_names::TONNE . '" * 1000';
    const string SCALE_HOUR = 'scale hour to sec';
    const int SCALE_HOUR_ID = 2;
    const string SCALE_HOUR_EXP = '{w24}={w105}*3600';
    const string DIAMETER = '= "circumference" / "Pi"';
    const string DIAMETER_DB = '={w' . word_names::CIRCUMFERENCE_ID . '}/{w' . word_names::PI_ID . '}';
    // the *_FROM_DB texts are the user texts that the conversion of the reference text writes, which has no spaces
    const string DIAMETER_FROM_DB = '="' . word_names::CIRCUMFERENCE . '"/"' . word_names::PI . '"';
    // the min and max function and their argument separator are kept as they are by the conversion
    const string MIN_CIRCUMFERENCE_PI = '= min( "circumference" ; "Pi" * 2 )';
    const string MIN_CIRCUMFERENCE_PI_DB = '=min({w' . word_names::CIRCUMFERENCE_ID . '};{w' . word_names::PI_ID . '}*2)';
    const string MIN_CIRCUMFERENCE_PI_FROM_DB = '=min("' . word_names::CIRCUMFERENCE . '";"' . word_names::PI . '"*2)';
    const string MAX_CIRCUMFERENCE_PI = '= max( "circumference" ; "Pi" * 2 )';
    const string MAX_CIRCUMFERENCE_PI_DB = '=max({w' . word_names::CIRCUMFERENCE_ID . '};{w' . word_names::PI_ID . '}*2)';
    const string MAX_CIRCUMFERENCE_PI_FROM_DB = '=max("' . word_names::CIRCUMFERENCE . '";"' . word_names::PI . '"*2)';
    const string THIS_NAME = 'this';
    const int THIS_ID = 43;
    const string THIS_EXP = '="Now"';
    const string THIS_COM = 'hardcoded formula to select now, today, this year, ...';
    const string PRIOR = 'prior';
    const int PRIOR_ID = 45;
    const string PRIOR_EXP = '=value["time jump"->,"Now"->"follower"]';
    // the formula of portfolio_split_calculator.json that reads the deviation of the previous row of the split walk
    // with "cumulative deviation","prior" and the count and unit value of its own row
    const string WALK_DEVIATION = 'walk deviation of a child';
    // the formula of portfolio_split_calculator.json that reads the rounded count of a child and of all children
    const string WALK_COUNT_CHILD = 'walk count of a child';
    // the formula of portfolio_split_calculator.json that sums the split counts of all children of a row
    const string WALK_COUNT_CHILDREN = 'walk count of the children';
    // the formula of portfolio_split_calculator.json that reads no row before: the shares times the stock price
    const string STOCK_HOLDING_VALUE = 'stock holding value';
    const string PERCENT = 'percent';
    const string INCREASE = shared_formulas::INCREASE;
    const int INCREASE_ID = shared_formulas::INCREASE_ID;
    const string INCREASE_EXP = '"' . words::PERCENT . '" = ( "' . word_names::THIS_NAME . '" - "' . word_names::PRIOR_NAME . '" ) / "' . word_names::PRIOR_NAME . '"';
    const string INCREASE_TEST_EXP = '"' . word_names::TEST_PERCENT . '" = ( "' . word_names::TEST_THIS . '" - "' . word_names::TEST_PRIOR . '" ) / "' . word_names::TEST_PRIOR . '"';
    const string INCREASE_ALTERNATIVE_EXP = '"' . words::PERCENT . '" = 1 - ( "' . word_names::THIS_NAME . '" / "' . word_names::PRIOR_NAME . '" )';
    const string INCREASE_DB = '{w' . words::PCT_ID . '}=({f' . self::THIS_ID . '}-{f' . self::PRIOR_ID . '})/{f' . self::PRIOR_ID . '}';
    const string INCREASE_FROM_DB = '"' . words::PERCENT . '"=("' . word_names::THIS_NAME . '"-"' . word_names::PRIOR_NAME . '")/"' . word_names::PRIOR_NAME . '"';
    // each term is wrapped in \text{} so the expression_latex_link component can link it; the
    // increase object page sample renders it without a term list, so without the term links
    const string INCREASE_LATEX = '\text{' . words::PERCENT . '} = \frac{ \text{' . word_names::THIS_NAME . '} - \text{' . word_names::PRIOR_NAME . '} }{ \text{' . word_names::PRIOR_NAME . '} }';
    // a scaling formula (scaling.json) that the import file defines without a latex, so its
    // latex is created by the import from the expression
    const string SCALE_THOUSAND_TO_ONE = 'scale thousand to one';
    // the latex of some propagation of uncertainty formulas (math_propagation_of_uncertainty.json)
    // that use the latex markup beyond the fraction, e.g. the almost equal sign, the bars, the
    // root, the function names, the sum sign and the subscripts, which the frontend renders as html
    const string PROPAGATION_POWER = 'propagation for a power';
    const string PROPAGATION_POWER_LATEX = '\text{sigma of f} \approx \left| \frac{\text{f} \cdot \text{b} \cdot \text{sigma of x}}{\text{x}} \right|';
    const string STD_ERROR_OF_MEAN = 'standard error of the mean';
    const string STD_ERROR_OF_MEAN_LATEX = '\text{sigma of f} = \frac{\text{sigma}}{\sqrt{\text{n}}}';
    const string PROPAGATION_FIRST_ORDER = 'propagation to the first order';
    const string PROPAGATION_FIRST_ORDER_LATEX = '\text{variance of f} \approx \sum_{i=1}^{n} \left( \frac{\partial \text{f}}{\partial \text{x}_i} \right)^2 \text{variance of x}_i';
    // the formulas of solution_prio.json: the three scaling formulas that convert a number of
    // the start page table to one and the sum that turns a percent loss into happy time points
    const string SCALE_MIO_TO_ONE = 'scale million to one';
    const int SCALE_MIO_TO_ONE_ID = 41;
    const string SCALE_MIO_TO_ONE_EXP = '"' . word_names::ONE . '" = "' . word_names::MIO . '" * 1000000';
    const string SCALE_BIL_TO_ONE = 'scale billion to one';
    const int SCALE_BIL_TO_ONE_ID = 42;
    const string SCALE_BIL_TO_ONE_EXP = '"' . word_names::ONE . '" = "' . word_names::BILLION . '" * 1000000000';
    const string SCALE_TRILLION_TO_ONE = 'scale trillion to one';
    const int SCALE_TRILLION_TO_ONE_ID = 48;
    const string SCALE_TRILLION_TO_ONE_EXP = '"' . word_names::ONE . '" = "' . word_names::TRILLION . '" * 1000000000000';
    const string GLOBAL_HTP = 'global happy time points';
    const int GLOBAL_HTP_ID = 49;
    const string GLOBAL_HTP_EXP = '"' . word_names::HTP . '" = "' . word_names::HTP . '","' . words::PERCENT
        . '" * "' . word_names::GLOBAL . '","' . word_names::HUMAN . '","' . word_names::POPULATION . '"';
    const string JOULE_DEF = 'definition of joule';
    const int JOULE_DEF_ID = 14;
    const string JOULE_DEF_EXP = '"' . word_names::JOULE . '" = ( "' . word_names::KG . '" * "' . word_names::METRE . '" * "' . word_names::METRE . '" ) / ( "' . words::SECOND . '" * "' . words::SECOND . '" )';
    // each term is wrapped in \text{} so the expression_latex_link component can replace the
    // token with a link to the term
    const string JOULE_DEF_LATEX = '\text{' . word_names::JOULE . '} = \frac{ \text{' . word_names::KG . '} \cdot \text{' . word_names::METRE . '}^2 }{ \text{' . words::SECOND . '}^2 }';
    const string JOULE_DEF_COM = 'the SI definition of the unit joule';
    const string LITRE_TO_M3 = 'scale litre to m3';
    const string BIGGEST_CITY = 'population in the city of Zurich in percent of '  . words::CH;
    const string SCALE_MIO = 'scale millions to one';
    // the test formula has the seed id of "scale million to one", whose expression it repeats; a reference instead of
    // the number, because the re-pin rewrites a pinned id only if a single const has it (docs/pinned_id_findings.md)
    const int SCALE_MIO_ID = self::SCALE_MIO_TO_ONE_ID;
    const string SCALE_MIO_EXP = '"one" = "millions" * 1000000';
    const string SCALE_MIO_DB = '{w' . word_names::ONE_ID . '} = {w' . word_names::MIO_ID . '} * 1000000';
    const string PARTS_IN_PERCENT = 'parts in percent';
    const string PARTS_IN_PERCENT_EXP = '"' . words::PERCENT . '" = "parts" "' . verbs::OF_NAME . '" / "total"'; // TODO Prio 3 check if separate verb "of each" is needed
    const string PARTS_IN_PERCENT_DB = '{w' . words::PCT_ID . '}={w' . word_names::PARTS_ID . '}{v' . verbs::OF_ID . '}/{w' . words::TOTAL_ID . '}';
    const string PARTS_IN_PERCENT_FROM_DB = '"' . words::PERCENT . '"="parts""' . verbs::OF_NAME . '"/"total"';
    // the potential loss of a problem in money from its annual share of the world GDP (problem_*.json)
    const string ANNUAL_DAMAGE = 'annual damage in money';
    const int ANNUAL_DAMAGE_ID = 134;
    const string ANNUAL_DAMAGE_EXP = '"' . triple_names::POTENTIAL_LOSS . '","' . word_names::TRILLION . '","' . word_names::EUR . '"'
        . ' = "' . word_names::WORLD . '","' . word_names::GDP . '","' . word_names::TRILLION . '","' . word_names::EUR . '"'
        . ' * "' . words::PCT . '","' . word_names::GDP . '","' . word_names::ANNUAL . '"';
    const string CITY_POPULATION = 'city population';
    const int CITY_POPULATION_ID = 52;
    const string CITY_POPULATION_EXP = '"total" = &sum; ( "inhabitants" "of all" "city" )';

    // persevered formula names for unit and integration tests
    const string SYSTEM_TEST_ADD = 'System Test Formula'; // to test adding a new formula to the database and using the increase formula
    const int SYSTEM_TEST_ADD_ID = 996; // fixed snapshot id of the add workflow formula (like word_names::TEST_ADD_ID)
    const string SYSTEM_TEST_ADD_VIA_FUNC = 'System Test Formula via SQL function';
    const string SYSTEM_TEST_ADD_COM = 'System Test Formula Description';
    const string SYSTEM_TEST_RENAMED = 'System Test Formula Renamed';
    const string SYSTEM_TEST_EXCLUDED = 'System Test Formula Excluded';
    const string SYSTEM_TEST_THIS = 'System Test Formula This'; // to test if another formula of the functional type "this" can be created
    const string SYSTEM_TEST_THIS_EXP = '= "System Test Formula This"';
    const string SYSTEM_TEST_RATIO = 'System Test Formula PE Ratio'; // to test a simple ration calculation like how many times Switzerland is bigger than the canton zurich or the price to earning ration for equity
    const string SYSTEM_TEST_RATIO_EXP = '"System Test Word PE Ratio" = "System Test Word Share Price" / "System Test Word Earnings"';
    const string SYSTEM_TEST_SECTOR = 'System Test Formula sector'; // to test the selection by a phrases and parents e.g. split all country totals by canton
    const string SYSTEM_TEST_SECTOR_EXP = '= "country" "differentiator" "canton" / "System Test Word Total"';
    const string SYSTEM_TEST_SCALE_K = 'System Test Formula scale thousand to one';
    const string SYSTEM_TEST_SCALE_K_EXP = '"one" = "System Test Scaling Word e.g. thousands" * 1000';
    const string SYSTEM_TEST_SCALE_TO_K = 'System Test Formula scale one to thousand';
    const string SYSTEM_TEST_SCALE_TO_K_EXP = '"System Test Scaling Word e.g. thousands" = "one" / 1000';
    const string SYSTEM_TEST_SCALE_MIO = 'System Test Formula scale millions to one';
    const string SYSTEM_TEST_SCALE_MIO_EXP = '"one" = "million" * 1000000';
    const string SYSTEM_TEST_SCALE_BIL = 'System Test Formula scale billions to one';
    const string SYSTEM_TEST_SCALE_BIL_EXP = '"one" = "System Test Scaling Word e.g. billions" * 1000000000';
    // a formula of a test word without a value, so that it has no result e.g. for the head only csv of its results
    const string SYSTEM_TEST_NO_RESULT = 'System Test Formula without result';
    const string SYSTEM_TEST_NO_RESULT_EXP = '= "' . word_names::TEST_ADD_TO . '" * 2';

    // the entries of the validate workflows of the formula form: an expression that names a term
    // which does not exist and a latex that names one term more than the expression, so that the
    // backend answers the validate button with the reason instead of the validated text
    const string SYSTEM_TEST_INVALID_EXP = '"System Test Word Never Added" = 2';
    const string SYSTEM_TEST_INVALID_LATEX = self::INCREASE_LATEX . ' \cdot \text{System Test Word Never Added}';

    const string TEST_SPEED_PREFIX = 'System Test Formula for speed testing ';

    // a formula of pv_lifetime_balance.json that is assigned to the shared word export, selected by the name only
    const string DELIVERED_ELECTRICITY = 'delivered electricity formula';

    // formula names used for integration tests
    // that are removed after each test
    // and therefore cannot be used by users
    const array TEST_FORMULAS = array(
        self::SYSTEM_TEST_ADD,
        self::SYSTEM_TEST_ADD_VIA_FUNC,
        self::SYSTEM_TEST_RENAMED,
        self::SYSTEM_TEST_EXCLUDED,
        self::SYSTEM_TEST_THIS,
        self::SYSTEM_TEST_RATIO,
        self::SYSTEM_TEST_SECTOR,
        self::SYSTEM_TEST_SCALE_K,
        self::SYSTEM_TEST_SCALE_TO_K,
        self::SYSTEM_TEST_SCALE_MIO,
        self::SYSTEM_TEST_SCALE_BIL,
        self::SYSTEM_TEST_NO_RESULT
    );

}
