<?php

/*

    shared/const/ip_ranges.php - ip ranges used for system testing
    --------------------------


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

class ip_ranges
{

    // fixed IP ranges for testing
    const string TEST_START = '66.249.64.95';
    const string TEST_END = '66.249.64.95';
    const string TEST_REASON = 'too much damage from this IP';
    // an address of the documentation range (RFC 5737), which the seed blacklist never has, for the import test
    const string TEST_IMPORT = '192.0.2.1';

}