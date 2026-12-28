<?php

/*

    shared/helper/Config.php - const fallback configuration settings
    ------------------------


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

    Copyright (c) 1995-2024 zukunft.com AG, Zurich
    Heang Lor <heang@zukunft.com>

    http://zukunft.com

*/

namespace Zukunft\ZukunftCom\main\php\shared\helper;

class Config
{

    // fallback config values e.g. if the backend connection is lost
    const int ROW_LIMIT = 20;
    const string DEFAULT_DEC_POINT = ".";
    const int DEFAULT_PERCENT_DECIMALS = 2;
    // the decimals of a percent to which a split of shares is rounded down (config.yaml number format > high round)
    const int DEFAULT_HIGH_ROUND = 0;
    // the number of digits shown of a number per precision tier (config.yaml number format > digits);
    // the full precision tier shows all decimals and has therefore no number
    const int DEFAULT_DIGITS = 4;
    const int PRECISE_DIGITS = 8;
    const int VERY_PRECISE_DIGITS = 12;
    const int ROUGH_DIGITS = 3;
    const int VERY_ROUGH_DIGITS = 2;
    const string DEFAULT_THOUSAND_SEP = "'";
    const string DEFAULT_DATE_TIME_FORMAT = 'd-m-Y H:i';

    // the frontend types of config.yaml "user > frontend > type" (see web config::value_add_view)
    const string FRONTEND_PURE_HTML = 'pure HTML';
    const string FRONTEND_HTML_JS_PHRASE = 'HTML with js phrase selection';
    const string FRONTEND_FULL_JS = 'full js';
    const string DEFAULT_FRONTEND_TYPE = self::FRONTEND_PURE_HTML;
    // config.yaml "user > default > frontend > use javascript > for calculator": the calculator pages repeat
    // their calculation in the browser, the only javascript of the html frontend (docs/llm/frontend.md)
    const bool DEFAULT_CALCULATOR_JAVASCRIPT = true;

    // number of entries initial to show in a named list
    const int LIMIT_NAME_LIST = 4;

    // number of entries initial to show in a value list
    const int LIMIT_VALUE_LIST = 6;

    // number of entries initial to show in a list of links e.g. the triples that use a verb
    const int LIMIT_LINK_LIST = 30;

    // a phrase linked to more values than this to form its own group
    const int MIN_PHRASE_GROUP = 2;

    // number of entries initial to show in a named list
    const int LIMIT_SEARCH_LIST = 40;

    // number of entries shown in the short version of a list (config.yaml select: initial: entries)
    // only the fallback if the config is not loaded, because the frontend reads the value via web/helper/list_size
    const int LIMIT_SHORT_LIST = 5;

    // number of entries shown in the more version of a list (config.yaml select: more: entries)
    // only the fallback if the config is not loaded, because the frontend reads the value via web/helper/list_size
    const int LIMIT_MORE_LIST = 20;

    // number of columns of a table including the row name column (config.yaml select: columns: entries)
    const int LIMIT_TABLE_COLUMNS = 10;

    // number of the most often used phrases offered in a phrase selector before the user has typed
    // anything (config.yaml "user > frontend > lists > preload > phrase list")
    const int LIMIT_PHRASE_PRELOAD = 400;

}
