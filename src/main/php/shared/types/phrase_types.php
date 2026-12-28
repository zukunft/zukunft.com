<?php

/*

    shared/types/phrase_types.php - the phrase code_ids used in back- and frontend
    -----------------------------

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

    Copyright (c) 1995-2023 zukunft.com AG, Zurich
    Heang Lor <heang@zukunft.com>

    http://zukunft.com

*/

namespace Zukunft\ZukunftCom\main\php\shared\types;

class phrase_types
{

    // list of the phrase types that have a coded functionality
    // TODO Prio 2 add the missing functionality and unit tests
    const string NORMAL = "default";
    const int NORMAL_ID = 1;
    const string NORMAL_NAME = "standard";
    const string MATH_CONST = "constant"; // TODO Prio 3 add usage sample
    const string MATH_CONST_NAME = "math constant";
    const string TIME = "time";
    const int TIME_ID = 11;
    const string TIME_NAME = "time";
    const string TIME_NUMBER = "time_number";
    const string TIME_NUMBER_NAME = "time number";
    const string TIME_JUMP = "time_jump";
    const string TIME_JUMP_NAME = "time jump";
    const string LATEST = "latest"; // TODO Prio 3 add usage sample
    const string LATEST_NAME = "latest";
    const string PERCENT = "percent";
    const string PERCENT_NAME = "format percent";
    // a number with a factor phrase is a multiplier e.g. "13.2 x", so the phrase is not named with
    // the other phrases of the number but shown as its symbol behind the number; the symbol itself
    // is data: the triple "x is symbol for factor" of scaling.json defines it
    // (see phrase::number_symbol and sandbox_value::number_symbols)
    const string FACTOR = "factor";
    const string FACTOR_NAME = "scaling factor";
    // the unit a number is stated in e.g. "metre" or "CHF", shown behind the number; the const
    // keeps its name, because is_measure() and the measure lists are used all over the code
    const string MEASURE = "measure_unit";
    const int MEASURE_ID = 2;
    const string MEASURE_NAME = "measure unit";
    // what is measured e.g. "GDP": like a unit it describes the number and not the row of a
    // value table, so it heads no row or column of its own (see value_list::is_unit), but it is
    // not the unit the number is stated in, so a value carries it next to its measure e.g. "EUR"
    const string MEASURE_NON_UNIT = "measure_non_unit";
    const string MEASURE_NON_UNIT_NAME = "measure non unit";
    // how a number has been found e.g. "assumed" or "official statistics", so that a value
    // tagged with it shows how far it can be trusted (see solution_prio.json)
    const string VALUE_QUALITY = "value_quality";
    const string VALUE_QUALITY_NAME = "value quality";
    // what happened to a number after it has been found e.g. "retracted", which is not a rung of the
    // value quality ladder, because a value of any quality can e.g. still be retracted
    const string VALUE_STATUS = "value_status";
    const string VALUE_STATUS_NAME = "value status";
    // a key that identifies exactly one item worldwide e.g. the ISBN of a book or the ISIN of a
    // security, which differs from the KEY type, which only speeds up the search
    const string UNIQUE_KEY = "unique_key";
    const string UNIQUE_KEY_NAME = "unique key";
    const string MEASURE_DIVISOR = "measure_divisor";
    const string MEASURE_DIVISOR_NAME = "measure divisor";
    const string SCALING = "scaling";
    const int SCALING_ID = 6;
    const string SCALING_NAME = "scaling";
    const string SCALING_HIDDEN = "scaling_hidden";
    const string SCALING_HIDDEN_NAME = "hidden scaling";
    // all types that mark a phrase as a scaling phrase e.g. "million" or the hidden scaling phrase "one"
    const array SCALING_TYPES = [
        self::SCALING,
        self::SCALING_HIDDEN,
    ];
    // the formula of a chemical compound e.g. "CO2", whose digits every page shows as subscript
    // (see html_base::chemical_formula_subscript)
    const string CHEMICAL_FORMULA = "chemical_formula";
    const string CHEMICAL_FORMULA_NAME = "chemical formula";
    // the types whose words every page preloads, because a number is shown with its unit or
    // scaling word also if no symbol triple links it e.g. "kWh", and a chemical formula is shown
    // with its digits lowered in every name (see data_object::load_system_phrases)
    const array PRELOAD_TYPES = [
        self::MEASURE,
        self::PERCENT,
        self::CHEMICAL_FORMULA,
        ...phrase_types::SCALING_TYPES,
    ];
    const string SCALING_PCT = "scaling_percent"; // TODO Prio 3 used to define the scaling formula word to scale percentage values ?
    const string SCALING_PCT_NAME = "scaling word percent";
    const int SCALING_PCT_ID = 10;
    const string SCALED_MEASURE = "scaled_measure"; // TODO Prio 3 add usage sample
    const string SCALED_MEASURE_NAME = "scaled measure";
    const string FORMULA_LINK = "formula_link"; // special phrase type for functional words that are used to link values to formulas
    const string FORMULA_LINK_NAME = "formula link";
    const int FORMULA_LINK_ID = 21;
    const string CALC = "calc"; // TODO Prio 3 add usage sample
    const string CALC_NAME = "calc";
    const string LAYER = "view"; // TODO Prio 3 add usage sample
    const string LAYER_NAME = "view / layer";
    const string OTHER = "type_other";
    const string OTHER_NAME = "differentiator filler";
    const string KEY = "key";
    const string KEY_NAME = "key";
    const string INFO = "information";
    const string INFO_NAME = "information";
    const string TRIPLE_HIDDEN = "hidden_triple";
    const string TRIPLE_HIDDEN_NAME = "hidden triple";
    const string SYSTEM_HIDDEN = "hidden_system";
    const string SYSTEM_HIDDEN_NAME = "hidden system";
    const string GROUP = "group";
    const string GROUP_NAME = "group and select";
    const string SYMBOL = "symbol"; // is expected to be a symbol e.g. used to preselect columns for table import
    const string SYMBOL_NAME = "symbol";
    const string RANK = "rank"; // is expected to be a ranking number e.g. used to preselect columns for table import
    const string RANK_NAME = "rank";
    const string IGNORE = "ignore"; // e.g. to set column names to be excluded from the import
    const string IGNORE_NAME = "ignore";
    const string THIS = "this";
    const string THIS_NAME = "this";
    const string NEXT = "next";
    const string NEXT_NAME = "next";
    const string PRIOR = "previous";
    const string PRIOR_NAME = "prior";

    const string DEFAULT = self::NORMAL;

}
