<?php

/*

    model/language/language_list.php - a database based enum list of all languages
    --------------------------------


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

namespace Zukunft\ZukunftCom\main\php\cfg\language;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;

include_once paths::MODEL_HELPER . 'type_list.php';
include_once paths::MODEL_HELPER . 'type_object.php';
include_once paths::SHARED_ENUM . 'languages.php';

use Zukunft\ZukunftCom\main\php\cfg\helper\type_list;
use Zukunft\ZukunftCom\main\php\cfg\helper\type_object;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;

class language_list extends type_list
{

    // the code id of a regional variant has this char between the language and the region e.g. en_us for US English
    const string REGION_SEP = '_';

    /**
     * create dummy type list for the unit tests without database connection
     * TODO Prio 3: load from csv
     */
    function load_dummy(): void
    {
        $this->reset();
        // read the corresponding names and description from the internal config csv files
        $this->read_from_config_csv($this);
    }

    /**
     * return the database id of the default share type
     */
    function default_id(): int
    {
        return parent::id(languages::DEFAULT);
    }

    /**
     * the major languages for the footer of the static start page: the languages of the language menu
     * (languages::MENU_LANGUAGES) but a regional variant e.g. en_us for US English, in the order of the database
     *
     * @return array the local names of the major languages by their code id e.g. ["ar" => "العربية"]
     */
    function major_languages(): array
    {
        $result = [];
        foreach ($this->lst() as $lan) {
            $code_id = $lan->code_id ?? '';
            if (in_array($code_id, languages::MENU_LANGUAGES) and !str_contains($code_id, self::REGION_SEP)) {
                // a language without local name in the database is shown by its English name
                $result[$code_id] = $lan->local_name ?? $lan->name();
            }
        }
        return $result;
    }

}