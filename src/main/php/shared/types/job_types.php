<?php

/*

    shared/types/job_types.php - ENUM of the used job types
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

    Copyright (c) 1995-2023 zukunft.com AG, Zurich
    Heang Lor <heang@zukunft.com>

    http://zukunft.com
  
*/

namespace Zukunft\ZukunftCom\main\php\shared\types;

class job_types
{

    // list of the job types that have a coded functionality
    // TODO Prio 2 add for all job types at least one unit test
    const string VALUE_UPDATE = "value_update";
    const int VALUE_UPDATE_ID = 1;
    const string VALUE_UPDATE_NAME = "update value";
    const string VALUE_UPDATE_COM = "if a value is updated all the depending results should be calculated again";
    const string VALUE_ADD = "value_add";
    const string VALUE_DEL = "value_del";
    const string WORD_DELETE = "word_delete";
    const string WORD_UNLINK = "word_unlink";
    const string TRIPLE = "triple";
    const string TRIPLE_DELETE = "triple_delete";
    const string FORMULA_UPDATE = "formula_update";
    const string FORMULA_ADD = "formula_add";
    const string FORMULA_DEL = "formula_del";
    const string FORMULA_LINK = "formula_link";
    const string FORMULA_UNLINK = "formula_unlink";
    const string BASE_IMPORT = "base_import"; // import the base configuration by a system user on initial setup
    const int BASE_IMPORT_ID = 11;
    const string PAGE_REFRESH = "page_refresh"; // render the html page of a view-only request again and update the cached page
    const string CACHE_REFRESH = "cache_refresh"; // proactively invalidate the outdated config and type caches so the next request hits a warm cache
    const int CACHE_REFRESH_ID = 26;
    const string DB_CLEANUP = "db_cleanup"; // remove the old completed jobs to keep the database small
    const int DB_CLEANUP_ID = 27;
    const string STATUS_REPORT = "status_report"; // check the consistency of the database and send the daily status report to the admin
    const int STATUS_REPORT_ID = 28;
    const string CRITICAL_CHECK = "critical_check"; // check the pod for critical events and send a mail to the admin
    const int CRITICAL_CHECK_ID = 29;

    // the jobs for the complete pod, so they name no row that has been changed
    const array NO_ROW = [
        self::BASE_IMPORT,
        self::CACHE_REFRESH,
        self::DB_CLEANUP,
        self::STATUS_REPORT,
        self::CRITICAL_CHECK,
    ];

}
