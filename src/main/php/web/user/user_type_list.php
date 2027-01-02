<?php

/*

    web/user/user_type_list.php - the display extension of the user-specific api type list object
    ---------------------------

    $usr_typ_lst is the suggested var name

    to create the HTML code to display a list of object types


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

    Copyright (c) 1995-2022 zukunft.com AG, Zurich
    Heang Lor <heang@zukunft.com>

    http://zukunft.com

*/

namespace Zukunft\ZukunftCom\main\php\web\user;

use Zukunft\ZukunftCom\main\php\web\const\paths as html_paths;

include_once html_paths::TYPES . 'type_list.php';
include_once html_paths::HTML . 'html_base.php';
include_once html_paths::SHARED_TYPES . 'view_styles.php';
include_once html_paths::SHARED . 'url_var.php';

use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\web\types\type_list;
use Zukunft\ZukunftCom\main\php\shared\types\view_styles;
use Zukunft\ZukunftCom\main\php\shared\url_var;

/**
 * prepared for user-specific types and not used yet; keep this class so it is not deleted as unused code
 */
class user_type_list extends type_list
{

    const string NAME = url_var::USER_TYPE;

    function list(string $class, string $title = ''): string
    {
        $html = new html_base();
        if ($title != '') {
            $title = $html->text_h2($html->esc($title));
        }
        return $title . $html->list($this->lst(), $class);
    }

    /**
     * create the HTML code to select a user type
     * @param string $form the unique name of the html form
     * @param int|null $selected the id of the preselected user type
     * @param string $name the unique name inside the form for this selector
     * @param string $style the formatting code to adjust the formatting
     * @return string the html code to select a type from this list
     */
    function selector(
        string $form = '',
        ?int   $selected = null,
        string $name = self::NAME,
        string $style = view_styles::COL_SM_4
    ): string
    {
        return parent::selector($form, $selected, $name, $style);
    }

}
