<?php

/*

    model/export/export_type.php - options of the export messages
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

namespace Zukunft\ZukunftCom\main\php\cfg\export;

enum export_type: string
{

    // to be added to the export types for linked objects
    // e.g. if a view is exported with the linked components
    //      the view itself does not need to be repeated in the sub array
    case IGNORE_FROM = 'ignore_from';

    // to export the linked objects as objects and not only by their name
    // e.g. the parent and the child view of a view relation
    case INCL_LINKED = 'incl_linked';

    // to export the objects without the translations and without the query that loads them
    // e.g. the phrase data of a page, which has the names in the request language
    case EXCL_TRANSLATIONS = 'excl_translations';

}