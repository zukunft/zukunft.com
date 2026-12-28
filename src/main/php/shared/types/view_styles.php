<?php

/*

    shared/types/view_styles.php - db based ENUM of the view and component styles
    ----------------------------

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

namespace Zukunft\ZukunftCom\main\php\shared\types;

class view_styles
{

    // list of the view and component styles that have a coded functionality
    // where *_COM is the description for the tooltip

    const string DEFAULT = self::COL_SM_4;
    const string DEFAULT_ROW = self::COL_SM_12;
    const string COL_SM_2 = 'col-md-2';
    // just to display a fixed text
    const string COL_SM_4_COM = 'use 1/3 of the width (col-md-4)';
    const string COL_SM_4 = 'col-md-4';
    const string COL_SM_4_NAME = '1/3 width';
    const int COL_SM_4_ID = 1;
    const string COL_SM_5 = 'col-md-5';
    const string COL_SM_6_COM = 'use half of the width (col-md-6)';
    const string COL_SM_6 = 'col-md-6';
    const string COL_SM_7 = 'col-md-7';
    const string COL_SM_8_COM = 'use 2/3 of the width (col-md-8)';
    const string COL_SM_8 = 'col-md-8';
    const string COL_SM_8_NAME = '2/3 width';
    const int COL_SM_8_ID = 2;
    const string COL_SM_10 = 'col-md-10';
    const string COL_SM_11 = 'col-md-11';
    const string COL_SM_12 = 'col-md-12';
    const string COL_SM_1 = 'col-md-1';
    const string COL_SM_3 = 'col-md-3';
    const string BS_SM_2 = 'mr-sm-2';
    // align a column or component to the left instead of the inherited centre
    const string TEXT_LEFT_COM = 'align the column content to the left instead of the inherited centre';
    const string TEXT_LEFT = 'text-left';
    const string TEXT_LEFT_NAME = 'left aligned';
    const int TEXT_LEFT_ID = 5;
    // keep the short fields of a row on one centred line instead of one line per field
    const string FIELDS_IN_LINE_COM = 'show the fields of the row on one centred line';
    const string FIELDS_IN_LINE = 'fields-in-line';
    const string FIELDS_IN_LINE_NAME = 'fields in one line';
    const int FIELDS_IN_LINE_ID = 6;
    // show every row of a table or list, e.g. the result chain of a use case page, which the
    // author keeps short, instead of the short list with the more link (docs/llm/frontend.md)
    const string ALL_ROWS_COM = 'show every row of a table or list instead of the short list with the more link';
    const string ALL_ROWS = 'all-rows';
    const string ALL_ROWS_NAME = 'all rows';
    const int ALL_ROWS_ID = 7;

    // the page class of a use case view: the grid and the panel rules of style_html.css
    // put the inputs and the assumptions left of the results and stack them on phones
    const string USE_CASE_COM = 'the title and the description on top, the inputs and the assumptions in a panel left of the results panel, stacked on phones';
    const string USE_CASE = 'use-case';
    const string USE_CASE_NAME = 'use case page';
    const int USE_CASE_ID = 8;
    // the page class of the simple calculator: a use case page that is narrow and has its panels below each other
    const string USE_CASE_SIMPLE_COM = 'a narrow use case page with the inputs and the results below each other';
    const string USE_CASE_SIMPLE = 'use-case simple';
    const string USE_CASE_SIMPLE_NAME = 'simple use case page';
    const int USE_CASE_SIMPLE_ID = 11;
    // the styles of a page with a header and a grid of panels
    const array USE_CASE_PAGES = [self::USE_CASE, self::USE_CASE_SIMPLE];

}
