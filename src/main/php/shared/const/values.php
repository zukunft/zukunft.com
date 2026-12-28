<?php

/*

    shared/const/values.php - values used by the system for testing
    -----------------------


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

namespace Zukunft\ZukunftCom\main\php\shared\const;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;

include_once paths::MODEL_CONST . 'def.php';
include_once paths::TEST_CONST . 'triple_names.php';
include_once paths::TEST_CONST . 'word_names.php';

use Zukunft\ZukunftCom\main\php\cfg\const\def;
use Zukunft\ZukunftCom\test\php\const\triple_names;
use Zukunft\ZukunftCom\test\php\const\word_names;

class values
{

    // a list of fixed values that are used for system tests
    // *_ID is the group id of the value
    // *_FORM is the default formatted value
    CONST float PI_LONG = 3.14159265358979323846264338327950288419716939937510; // pi
    CONST float PI = 3.1415926535898; // pi
    CONST float PI_SHORT = 3.1415927; // pi
    // the group of one triple is the triple id with the sign bit of a 16 bit slot, so the group ids
    // below follow the pinned triple ids, which test_pinned_ids re-baselines when a seed import shifts them
    const int ONE_TRIPLE_GROUP = 32768;
    // the group id of the pi value keyed by the "π (unit symbol)" triple as used by the unit test fixtures
    const int PI_ID = self::ONE_TRIPLE_GROUP + triple_names::PI_SYMBOL_ID;
    // the group id of the pi number value in the seeded database,
    // keyed by the "Pi (math)" triple (see the pi value in units.json)
    const int PI_MATH_ID = self::ONE_TRIPLE_GROUP + triple_names::PI_ID;
    const int PI_SYMBOL_ID = triple_names::PI_SYMBOL_ID;
    CONST float SAMPLE_ZERO = 0.0;
    CONST float E = 2.718281828459045235360; // Euler number
    // the group id of the e value in the seeded database, keyed by the "𝑒 (math)" triple like the
    // pi value is keyed by "Pi (math)", because the number is the value of the constant and not of
    // its symbol, which is what makes 𝑒 a related value of pi (see value::load_values_similar)
    const int E_ID = self::ONE_TRIPLE_GROUP + triple_names::E_NUM_ID;
    CONST float E_CONST = 0.57721566490153; // Euler const
    // the group id of the Euler's constant value in the seeded database, keyed by the
    // "Euler's constant" triple (Euler 'name of' constant, see the value in units.json)
    const int E_CONST_ID = self::ONE_TRIPLE_GROUP + triple_names::EULER_CONST_ID;
    // the group id of the target price earning ratio of companies.json, which is the only seeded
    // value with a share and a protection type that are not the default, so it is the example for
    // the share and protection subtitle of the value default view
    const int TARGET_PE_RATIO_ID = self::ONE_TRIPLE_GROUP + triple_names::TARGET_PE_RATIO_ID;
    const int TRANSITION_OF_CS = 9192631770;
    const int SPEED_OF_LIGHT = 299792458;
    const string SPEED_OF_LIGHT_TXT = "299'792'458";
    CONST int SAMPLE_INT = 123456;
    CONST string SAMPLE_INT_COM = 'System Test Word Description for value curl testing';
    CONST float SAMPLE_FLOAT = 123.456;
    CONST int SAMPLE_BIG = 123456789;
    CONST int SAMPLE_BIGGER = 234567890;
    CONST string SAMPLE_FLOAT_HIGH_QUOTE_FORM = "123'456";
    CONST string SAMPLE_FLOAT_SPACE_FORM = "123 456";
    CONST string SAMPLE_FLOAT_TRAILING_ZERO_FORM = "123.4560"; // SAMPLE_FLOAT as a user may enter it
    CONST float SAMPLE_PCT = 0.182642816772838; // to test the percentage calculation by the percent of Swiss inhabitants living in canton Zurich
    CONST float INCREASE = 0.0074676683205838; // to test the increase calculation by the increase of inhabitants in Switzerland from 2019 to 2020
    CONST float CANTON_ZH_INHABITANTS_2020_IN_MIO = 1.553423;
    CONST int CITY_ZH_INHABITANTS_2019 = 415367;
    CONST float CH_INHABITANTS_2019_IN_MIO = 8.606033;
    CONST float CH_INHABITANTS_2020_IN_MIO = 8.6703;
    // the default confidence of the value quality "assumed" (see solution_prio.json)
    CONST float ASSUMED_CONFIDENCE = 0.3;
    CONST float SHARE_PRICE = 17.08;
    CONST float EARNINGS_PER_SHARE = 1.22;
    CONST string SALES_INCREASE_2017_FORM = '90.03 %';
    const string NESN_SALES_2016_FORM = '89\'469';
    // numbers of the test import file travel_scoring_value_list.json: the latest edition of each
    // index for Switzerland, the GDP per capita in US dollar of the latest year with actual IMF
    // data, the 2019 Democracy Index of the United Kingdom before the personal adjustment and
    // the 2019 Global Peace Index of Switzerland as printed in the report
    CONST float TRAVEL_DI_CH_2025 = 9.32;
    CONST float TRAVEL_GPI_CH_2026 = 1.363;
    CONST float TRAVEL_GDP_CH_2025 = 117191.0;
    CONST float TRAVEL_DI_UK_2019 = 8.52;
    CONST float TRAVEL_GPI_CH_2019 = 1.383;

    CONST string TIME = '2025-06-07 12:30:00 UTC'; // to test time values
    CONST string TEXT = POD_NAME; // to test text values
    CONST string GEO = '47.263179, 8.684730'; // to test geo values
    CONST string DB_TEXT = 'old db text sample value'; // to test updating text values



    // list of values that are used for system testing that should be removed are the system test has been completed
    // and that are never expected to be used by a user
    // the two inhabitants values are written by value_write_tests; without them here only the
    // in-memory test_cleanup::$test_val_ids removes them, so an aborted run leaves them in the
    // database and the next read test finds them on the word default page of 'inhabitants'
    const array TEST_VALUES = array(
        [word_names::TEST_ADD_GROUP_PRIME],
        [word_names::TEST_RENAMED, word_names::INHABITANTS, word_names::MIO, word_names::YEAR_2020],
        [word_names::TEST_RENAMED, word_names::INHABITANTS, word_names::MIO, word_names::YEAR_2019],
    );

}
