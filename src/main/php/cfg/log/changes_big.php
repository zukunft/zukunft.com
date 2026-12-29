<?php

/*

    model/log/changes_big.php - log group changes for values with more than 16 phrases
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

    Copyright (c) 1995-2024 zukunft.com AG, Zurich
    Heang Lor <heang@zukunft.com>

    http://zukunft.com

*/

namespace Zukunft\ZukunftCom\main\php\cfg\log;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;

include_once paths::MODEL_LOG . 'change_value.php';
include_once paths::MODEL_LOG . 'change.php';
include_once paths::DB . 'sql_field_default.php';
include_once paths::DB . 'sql_field_type.php';
// language.php includes the change log, so the class is loaded before a change is written
//include_once paths::MODEL_LANGUAGE . 'language.php';

use Zukunft\ZukunftCom\main\php\cfg\db\sql_field_default;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_field_type;
use Zukunft\ZukunftCom\main\php\cfg\language\language;

class changes_big extends change
{

    /*
     * database link
     */

    // user log database and JSON object field names for named user sandbox objects
    const string TBL_COMMENT = 'to log all changes done by any user on the group name for values with more than 16 phrases';

    // field list to log the actual change of the named user sandbox object
    const array FLD_LST_CHANGE = array(
        [self::FLD_FIELD_ID, self::FLD_FIELD_ID_SQL_TYP, sql_field_default::NOT_NULL, '', change_field::class, ''],
        [change::FLD_OLD_VALUE, change::FLD_OLD_VALUE_SQL_TYP, sql_field_default::NULL, '', '', ''],
        [change::FLD_NEW_VALUE, change::FLD_NEW_VALUE_SQL_TYP, sql_field_default::NULL, '', '', ''],
        [self::FLD_OLD_ID, self::FLD_OLD_ID_BIG_SQL_TYP, sql_field_default::NULL, '', '', self::FLD_OLD_ID_COM],
        [self::FLD_NEW_ID, self::FLD_OLD_ID_BIG_SQL_TYP, sql_field_default::NULL, '', '', self::FLD_NEW_ID_COM],
        // e.g. the German name of a group (docs/llm/dev-log/2026-12-14_group_translation.md)
        [language::FLD_ID, sql_field_type::INT_SMALL, sql_field_default::NULL, '', language::class, self::FLD_LANGUAGE_COM],
    );

    // field list to identify the database row in the table that has been changed
    const array FLD_LST_ROW_ID = array(
        [self::FLD_ROW_ID, sql_field_type::TEXT, sql_field_default::NULL, '', '', self::FLD_ROW_ID_COM],
    );

}