<?php

/*

    shared/types/system_time_type.php - the areas of execution times
    ---------------------------------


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

namespace Zukunft\ZukunftCom\main\php\shared\types;

use Zukunft\ZukunftCom\main\php\cfg\const\paths;

include_once paths::MODEL_HELPER . 'type_object.php';

use Zukunft\ZukunftCom\main\php\cfg\helper\type_object;

class system_time_type extends type_object
{

    /*
     * code links
     */

    // list of the monitored areas
    const string DEFAULT = "not_specified";
    const string DB_WRITE = "db_write";
    const string DB_READ = "db_read";
    const string DB_UPGRADE = "db_upgrade";
    const string DB_SETUP = "db_setup";
    const string DB_OPEN = "db_open";
    const string DB_CHECK = "db_check";
    const string LOAD_SYS_CONFIG = "load_sys_config";
    const string LOAD_CONFIG = "load_config";
    const string LOAD_CONFIG_CACHE = "load_config_cache";
    const string WRITE_CONFIG_CACHE = "write_config_cache";
    const string LOAD_FRONTEND = "load_frontend";
    const string LOAD_TYPES = "load_types";
    const string LOAD_USER_DATA = "load_user_data";
    const string LOCALHOST_VIEWS = "localhost view";

    const string SCRIPT_LOADING = "script loading";
    const string URL_TO_ACTION = "url to action";
    const string URL_TO_HTML = "url to html";
    const string TEST_DIFF = "test diff";
    const string CLOSE = "close";

    // time unit the db connection is open e.g. reading the scripts
    const string INIT = "INIT";
    const string MAP_JSON = "map_json";
    const string API_CTRL = "api_ctrl";
    // the total time of one api request, which is written if the request has been slow
    const string API_REQUEST = "api_request";
    // the wait of the html frontend for the answer of the backend
    const string API_WAIT = "api_wait";
    // the parts of the api wait that the frontend measures itself: the connect to the backend and
    // the transfer of the answer after its first byte (see rest_call::transfer_steps)
    const string API_CONNECT = "connect";
    const string API_TRANSFER = "transfer";
    // the server time of an answer without named steps by the kind of answer (see rest_call::server_steps):
    // an object that has been faster than the limit to name its steps, a json list, which has no field
    // for them, and an answer that is no json e.g. an error page
    const string API_FAST = "fast api response";
    const string API_LIST = "api list response";
    const string API_NO_JSON = "no json response";
    // the server time of a slow answer that its named steps do not cover e.g. the end of the request
    const string API_NOT_MEASURED = "api not measured";
    // the wait around the api call that curl does not count e.g. the session cookie file (see rest_call::curl_step)
    const string API_CURL = "curl";
    // the loads of the related objects for the api message e.g. the values used by a result
    const string LOAD_RELATED = "load_related";
    // the creation of a sql statement from its parts
    const string SQL_CREATE = "sql_create";
    // the mapping of the database rows to the objects
    const string DB_MAP = "db_map";
    // the load of the components of a view
    const string LOAD_VIEW = "load_view";
    // the mapping of an api message to the frontend objects
    const string UI_MAP = "ui_map";
    // the work of an import without its database steps e.g. the json decoding and the object checks
    const string IMPORT = "import";
    // the load of the data of a page from the backend before its html is created
    const string LOAD_PAGE = "load page";
    // the filters of a list answer after its load e.g. by the context of the results and by the read permission
    const string API_FILTER = "api_filter";
    // the read and the write of the cached answer of an api request
    const string API_CACHE = "api_cache";
    // the parts of the phrase data of a page without their database steps (see cfg/export/phrase_data::phrase_vars):
    // the walk to the phrases, the values, the results, the completion of the phrases and the json of the answer
    const string PHRASE_DATA_WALK = "phrase_data_walk";
    const string PHRASE_DATA_VALUES = "phrase_data_values";
    const string PHRASE_DATA_RESULTS = "phrase_data_results";
    const string PHRASE_DATA_PHRASES = "phrase_data_phrases";
    const string PHRASE_DATA_EXPORT = "phrase_data_export";


    /*
     * database link
     */

    // comments used for the database creation
    const string TBL_COMMENT = 'to define the execution time groups';
    const string FLD_ID = 'system_time_type_id'; // name of the id field as const for other const

}
