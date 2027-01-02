<?php

/*

    web/types/language_list.php - the preloaded data languages used for the html frontend
    ---------------------------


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

namespace Zukunft\ZukunftCom\main\php\web\types;

use Zukunft\ZukunftCom\main\php\web\const\paths as html_paths;

include_once html_paths::TYPES . 'type_lists.php';
include_once html_paths::HTML . 'html_base.php';
include_once html_paths::SHARED_CONST . 'views.php';
include_once html_paths::SHARED_ENUM . 'languages.php';
include_once html_paths::SHARED_ENUM . 'messages.php';
include_once html_paths::SHARED_TYPES . 'view_styles.php';
include_once html_paths::SHARED . 'url_var.php';

use Zukunft\ZukunftCom\main\php\web\html\html_base;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\types\view_styles;
use Zukunft\ZukunftCom\main\php\shared\url_var;

class language_list extends type_list
{

    const string NAME = url_var::LANGUAGE;


    /*
     * selectors
     */

    function select_list_item(string $url): string
    {
        $html = new html_base();
        $txt = '';
        foreach ($this->sort_by_id() as $lan) {
            // the other languages are in the view of all languages, which the last entry opens
            if (in_array($lan->code_id, languages::MENU_LANGUAGES)) {
                $txt .= $lan->select_list_item($url, self::NAME, $lan->local_name, $lan->name);
            }
        }
        $txt .= $this->select_list_item_more();
        return $html->list_unsorted($txt);
    }

    /**
     * the list of the view "Language selection", which the world icon of the static start page opens
     *
     * @return string the html code of the list of all languages, also of a regional variant e.g. US English, each by
     *                its local name with its English name as the title, linked to its start page e.g. /index_de.html
     *                (see html_base::start_page_url), in the order of the database id and in up to seven columns
     */
    function start_page_links(): string
    {
        $html = new html_base();
        $txt = '';
        foreach ($this->sort_by_id() as $lan) {
            $url = html_base::start_page_url($lan->code_id);
            $link = $html->ref($url, $lan->shown_name, $lan->name(), with_user: false);
            $txt .= $html->list_item($link);
        }
        $result = $html->list_unsorted($txt, html_base::CLASS_LIST_COLUMNS);
        return $result;
    }

    private function select_list_item_more(): string
    {
        global $mtr;
        $html = new html_base();
        $url = $html->url_back_as_named(views::LANGUAGE_SELECT);
        $txt = $html->ref($url, $mtr->txt(msg_id::AND_MORE));
        return $html->list_item($txt);
    }

    /**
     * create the HTML code to select a language
     * @param string $form the unique name of the html form
     * @param int|null $selected the id of the preselected language
     * @param string $name the unique name inside the form for this selector
     * @returns string the html code to select a type from this list
     */
    function selector(
        string   $form = '',
        int|null $selected = null,
        string   $name = self::NAME,
        string   $style = view_styles::COL_SM_4
    ): string
    {
        return parent::type_selector($form, $selected, $name, msg_id::FORM_SELECT_LANGUAGE, $style);
    }

}