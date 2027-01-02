<?php

/*

    xml_serializer.php - turning an array or object into XML using PHP
    ------------------

    functions adopted from http://www.sean-barton.co.uk/2009/03/turning-an-array-or-object-into-xml-using-php/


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

use stdClass;

class xml_serializer
{

    //

    public static function generate_valid_xml_from_obj(
        stdClass $obj,
        string $node_block = 'nodes',
        string $node_name = 'node'
    ): string
    {
        $arr = get_object_vars($obj);
        return self::generate_valid_xml_from_array($arr, $node_block, $node_name);
    }

    public static function generate_valid_xml_from_array(
        $array,
        string $node_block = 'nodes',
        string $node_name = 'node'
    ): string
    {
        $safe_block = self::sanitize_tag_name($node_block, 'nodes');
        $safe_node = self::sanitize_tag_name($node_name, 'node');
        $xml = '<?xml version="1.0" encoding="UTF-8" ?>';

        $xml .= '<' . $safe_block . '>';
        $xml .= self::generate_xml_from_array($array, $safe_node);
        $xml .= '</' . $safe_block . '>';

        return $xml;
    }

    private static function generate_xml_from_array($array, string $node_name): string
    {
        $xml = '';

        if (is_array($array) || is_object($array)) {
            foreach ($array as $key => $value) {
                $tag = is_numeric($key)
                    ? $node_name
                    : self::sanitize_tag_name((string)$key, $node_name);

                $xml .= '<' . $tag . '>' . self::generate_xml_from_array($value, $node_name) . '</' . $tag . '>';
            }
        } else {
            $xml = htmlspecialchars((string)($array ?? ''), ENT_XML1 | ENT_QUOTES, 'UTF-8');
        }

        return $xml;
    }

    private static function sanitize_tag_name(string $name, string $fallback): string
    {
        $result = $fallback;
        if (preg_match('/^[A-Za-z_][A-Za-z0-9._-]*$/', $name) === 1) {
            $result = $name;
        } elseif (preg_match('/^[A-Za-z_][A-Za-z0-9._-]*$/', $fallback) !== 1) {
            $result = 'node';
        }
        return $result;
    }

}
