<?php

/*

    shared/url_var.php - all names used for the url and the form field names
    ------------------

    for the names used in the api see shared/api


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

namespace Zukunft\ZukunftCom\main\php\shared;

use Zukunft\ZukunftCom\main\php\shared\const\views;

class url_var
{

    /*
     * base url
     */

    // TODO Prio 1 use be default the *_LONG url_var
    // TODO Prio 2 based on the config setting switch the the short or pod exchangeable url
    // TODO Prio 2 always use these const instead e.g. of the controller const
    // TODO Prio 2 allow to use the object names instead of the id for human readable urls
    // the parameter names used in the url or in the result json
    const string PAR = '?';
    const string ADD = '&';
    const string EQ = '=';
    const string ANCHOR = '#'; // starts the in-page target, which follows the url parameters
    const string API_PATH = 'api/';
    const string ADD_ID = self::ADD . self::ID . self::EQ;

    // exception for the reference api path
    const string REF_API = 'reference';


    /*
     * url type
     */

    // the url entry to select the url format
    // if the next two are not set at least MASK is expected to be set and if the short technical url is used
    //
    // MASK ('m') is the ROUTING key: which view should render the current page.
    // frontend::url_to_html() reads $url_array[url_var::MASK] to dispatch the renderer.
    // Building a link to a page → use MASK. Posting a form that should land on a given
    // view → emit MASK as the hidden field. Tests calling url_to_html() set MASK.
    //
    // Do NOT confuse with VIEW ('d') below: VIEW is the form-field value of an *object's*
    // view-id metadata (e.g. a word's default-view setting), not a routing instruction.
    // A URL built as "?d=<view_id>&id=<obj_id>" will NOT route to <view_id>; the router
    // sees no MASK and falls back to the start page (see frontend.php:666 + the empty-view
    // guard at frontend.php:686).
    const string MASK = 'm'; // the internal database id of the view used to format the object
    const string MASK_HUMAN = 'mask_id'; // if *_LONG is given the human-readable url format is used
    const string MASK_POD = 'mask'; // if *_EXCHANGE is given the url that is interchangeable between pods is used that does not contain pod specific database ids
    const string ORIGIN_MASK = 'mo'; // the add, edit or del mask that has opened a confirm view, which names the object type of the change


    /*
     * short and standard url
     */

    // the var names for the short technical url (in alphabetic order to detect duplicates)
    const string EXCLUDED = '0';
    const string CONFIG_PART = '1';
    const string MSG = '2';
    // prefix of the triples that the confirm of a new word adds too, the row number at the end of the key
    // e.g. 5pt1 for the to phrase of the first triple (see TRIPLE_ROW_VARS)
    const string TRIPLE_ROW = '5';
    // prefix of the references that the confirm of a phrase change writes too, the row number at the
    // end of the key e.g. 6ek1 for the external key of the first reference (see REF_ROW_VARS)
    const string REF_ROW = '6';
    const string LINK = '7'; // prefix to add the vars of a link that the add view creates together with the new object e.g. 7p for the phrase of a formula added from a word page
    const string PRE = '8'; // prefix to add the database values the fields to an edit view when the view has be called. Used to detect the real user change requests
    const string BACK = '9'; // prefix to list of url targets for the back action
    const string ACTION = 'a'; // the crud action
    const string VERB = 'b'; // the verB id
    const string VERBS = 'bl';  // to select the verbs that should be displayed
    const string NAME_IN_FORMULA = 'bn'; // name of the verb used in formulas
    const string COMPONENT = 'c';
    const string PHRASE_ROW = 'c1'; // id of the phrase used for e.g. the table rows
    const string PHRASE_COL = 'c2';
    const string PHRASE_COL_SUB = 'c3';
    const string COMPONENT_LINK = 'cl'; // to link a component to a view
    const string LINKED_COMPONENT = 'ck'; // the component that a component links to
    const string POSITION_TYPE = 'cp';
    const string STYLE = 'cs';
    const string COMPONENT_TYPE = 'ct';
    const string COMPONENT_LINK_TYPE = 'cy';
    const string LINK_TYPE = 'cx';
    // data fields used for system forms
    //
    // VIEW ('d') is an OBJECT-FIELD key: the value of an object's own "default view-id"
    // metadata field, as carried in a form submission. Examples: a word's default view
    // (web/word/word.php:179-183), a component-link's view (web/component/component_link.php),
    // a term-view's view (web/view/term_view.php).
    //
    // It is NOT a routing key. To make the current page render via a specific view, use
    // MASK above instead. Writing "?d=<view_id>" produces a URL that the router cannot
    // dispatch on, which silently falls back to the start page. If you see "?d=" used to
    // pick the renderer, that's almost certainly a MASK/VIEW confusion bug.
    const string VIEW = 'd'; // the Display / view id form field value of the object not the view that should be used to show the form to the user
    const string VIEW_LINK = 'dc'; // display connector to link a view to another view
    const string VIEW_PARENT = 'df'; // the "from" display view that should be modified
    const string VIEW_TERM_LINK = 'dl'; // to link a view to a term
    const string DISPLAY_LIST_PAGE = 'dlp'; // the page of a list that is longer than the display list size, starting with 0
    const string DISPLAY_LIST_SIZE = 'dls'; // the number of rows of a list shown on a page, which a "... more" link raises to the next level (docs/llm/frontend.md "Short, more and all")
    const string DISPLAY_LIST_COLUMNS = 'dlc'; // the number of column tiers of a table left out, which the edit menu of the navbar selects from the major columns (3, ex main) over ex minor (2) and ex marginal (1) to every column (0)
    const string DISPLAY_LIST_VARIANCE = 'dlv'; // 1 to show the variance low and high behind each number of a list or table, 0 for the numbers only
    const string DISPLAY_LIST_AS = 'dla'; // how a value table is shown: as a table, as its default charts or both (table_forms), selected by the "as" entries of the edit menu of the navbar
    const string DISPLAY_LIST_UNMATCHED = 'dlu'; // 1 to show also the values that fit no own column of a table, which are hidden by default
    const string DISPLAY_LIST_DESIGN = 'dld'; // the name of the table design of config.yaml that a value table uses instead of the default design
    const string DISPLAY_LIST_CSV = 'dlx'; // 1 to download the value tables of the page as csv instead of showing the page
    const string TAB = 'tb'; // the number of the selected tab of a page with tabs e.g. of the process catch detail page, starting with 1
    const string PLACE = 'loc'; // the place name or postal code entered in the geolocator e.g. 8000
    const string DISPLAY_LIST_ORDER = 'dlo'; // the prime order of the rows of a table: the phrase id of a column and the condition (table_orders) e.g. 123.numeric_desc; without it the rows follow the impact
    const string DISPLAY_LIST_ORDER_SUB = 'dlo2'; // the sub order, which sorts the rows that the prime order leaves equal
    const string DISPLAY_LIST_ORDER_SUB_SUB = 'dlo3'; // the sub sub order, which sorts the rows that the prime and the sub order leave equal
    const string VIEW_CHILD = 'dm'; // the display view that modifies the parent view
    const string DOI = 'do'; // the digital object identifier of a source used to create the url to doi.org
    const string DOC = 'doc'; // the name of a markdown document of /docs/ shown by http/docs.php e.g. faq
    const string VIEW_TERM_LINK_PRIO = 'dp'; // to define the order of the view components
    const string VIEW_TYPE = 'dt';
    const string VIEW_RELATION_TYPE = 'dr'; // the type of the view to view link
    const string UNLINK_VIEW = 'dx'; // exclude the view link
    const string VIEW_LINK_TYPE = 'dy'; // the type of the term to view link
    const string TERM = 'e';
    const string TERM_POS = 'ep'; // used for a list of terms where the list position is added to the name
    const string EXTERNAL_KEY = 'ek'; // the external key of a form field
    // 1 to download the export of the selected phrases instead of showing the export view
    const string EXPORT_FILE = 'ed';
    // the format of an export, one of the EXPORT_FORMAT_* values
    const string EXPORT_FORMAT = 'ef';
    const string EXPORT_FORMAT_JSON = 'efj'; // the zukunft.com import json (the default of the api)
    const string EXPORT_FORMAT_XML = 'efx'; // the import json as xml
    const string EXPORT_FORMAT_CSV = 'efc'; // the results of the formulas given by name
    const string FORMULA = 'f';
    const string NEED_ALL = 'fa';
    const string USER_EXPRESSION = 'fe';
    const string FORMULA_LINK = 'fl'; // to link a formula to a phrase
    const string FORMULA_LINK_PRIO = 'fp';
    // which part of the formula form the user has asked to recalculate, one of the REFRESH_* values
    // the values repeat the key, because a url var is unique within the complete url_var class
    const string REFRESH = 'fr';
    const string REFRESH_EXPRESSION = 'fre'; // recalculate the expression based on the latex changes
    const string REFRESH_LATEX = 'frx'; // recalculate the latex based on the expression
    const string REFRESH_TERMS = 'frt'; // only resolve the terms of the expression and the latex again
    // the phrase selection asks the backend for the phrases that match the typed chars
    const string REFRESH_PHRASES = 'frp'; // add the phrases that match the typed chars to the selector
    // the refresh icon of a wikipedia reference takes over the description and the wikidata id of the phrase
    const string REFRESH_WIKIPEDIA = 'frw';
    // the refresh icon of a wikidata reference opens the preview of the values that wikidata would add
    const string REFRESH_WIKIDATA = 'frd';
    // the add word button of a search fills the add view with the suggestions of wikipedia and conceptnet
    const string REFRESH_SUGGEST = 'frs';
    // the frontend asks the backend for the suggestions of each source in its own request, so that the
    // loading text shows each step while the user waits (see web/word/word::suggestion_url)
    const string REFRESH_SUGGEST_WIKIPEDIA = 'frsw';
    const string REFRESH_SUGGEST_CONCEPTNET = 'frsc';
    const string REFRESH_SUGGEST_WIKIDATA = 'frsd';
    const array REFRESH_SUGGEST_SOURCES = [
        self::REFRESH_SUGGEST_WIKIPEDIA,
        self::REFRESH_SUGGEST_CONCEPTNET,
        self::REFRESH_SUGGEST_WIKIDATA,
    ];
    // the add button of the reference or triple rows shows the form again with the filled rows and a new empty row
    const string REFRESH_ROWS = 'frr';
    const string FORMULAS = 'fs';  // to select the formulas that should be displayed
    const string FORMULA_LINK_TYPE = 'ft';
    const string LATEX = 'fx'; // the formula in latex format
    const string FORMULA_TYPE = 'fy';
    const string GROUP = 'g';
    const string GROUP_NAME = 'gn'; // TODO Prio 3 maybe it is possible to use NAME
    // the group ids of the values that the save excludes e.g. the numbers of the page of an instance that the remove button of a calculator has taken
    const string GROUP_EXCLUDE = 'gx';
    const string SOURCE_GROUP_NAME = 'gs'; // the group of the numbers that a result is calculated from
    const string LOG = 'h'; // h for history of the object
    const string LOG_STATUS = 'ha'; // the stAtus of a system log entry
    const string LOG_PAGE = 'hb'; // the page Block of the system log list to show
    const string LOG_SIZE = 'he'; // the number of system log Entries per page
    const string LOG_CLASS = 'hc'; // the object / class name used to filter the change log
    const string LOG_LINK = 'hl'; // history of a link object
    const string LOG_FIELD = 'hf'; // the field of the change log entry used to filter the log
    const string LOG_LEVEL = 'hg'; // the grade / level of the log entry used to filter the system log
    const string LOG_FUNCTION = 'hp'; // the process / function that has cause the log even
    const string SYS_TRACE = 'hr'; // the record / trace of a system log entry
    const string SYS_LOG = 'hs'; // history of a system event
    const string LOG_TIME = 'ht'; // the time of the creation of the log event
    const string FIGURE = 'i';
    // the checksum of the import json of a preview, so that the confirm imports only what the user has seen
    const string IMPORT_CHECKSUM = 'ic';
    const string ID = 'id'; // the internal database id of the main view object
    const string IMPORT_FILE = 'if'; // the json file that the user uploads on the import view
    const string ID_LST = 'il'; // a comma separated list of internal database ids
    const string IP = 'ip'; // for ip ranges (for admin only)
    const string WITH_PHRASES = 'iw'; // include the phrases in the values or result messages
    const string INCL_RELATED = 'ir'; // include the related phrases (api_types::INCL_RELATED) in a word/triple api response
    const string INCL_USED = 'iu'; // include the values, formulas and results used (api_types::INCL_USED) in a result api response
    const string INCL_RESULTS = 'is'; // 1 to include the results of the phrases in the phrase data api response
    const string START_PAGE = 'ix'; // 1 for the static start page index.html e.g. as back target 9ix=1 of its login link
    const string PHRASE_DATA_WALK = 'pw'; // how the phrase data api collects the data of a phrase, one of the PHRASE_DATA_WALK_* values
    const string PHRASE_DATA_WALK_VALUE = 'pwv'; // the values of the phrase with their phrases (the default)
    const string PHRASE_DATA_WALK_FROM = 'pwf'; // the triples on the from side of the phrase e.g. the calculator tree
    const string JOB = 'j'; // for system batch jobs
    const string JOB_PARAMETER = 'ja'; // pArameter passed to a job e.g. the id of the phrase set
    const string JOB_START_TIME = 'jb'; // Begin time of the job execution
    const string JOB_CHANGE_FIELD = 'jc'; // the Changed field id for undo jobs
    const string JOB_END_TIME = 'je'; // End time of the job execution
    const string JOB_LIST_ALL = 'jl'; // true to List the jobs of all users, which only an admin may request
    const string JOB_PRIORITY = 'jp'; // the Priority of the batch job
    const string JOB_REQUEST_TIME = 'jq'; // the time when the job was reQuested
    const string JOB_ROW_ID = 'jr'; // the Row id of the related object touched by the job
    const string JOB_STATUS = 'js'; // the Status of the batch job e.g. new, running, done
    const string JOB_TYPE = 'jt'; // the job type
    const string NAME = 'k'; // the name of a word, verb, triple, ... of a form field (Kennung)
    const string CONFIG_KEY = 'kc'; // the yaml keys of a setting e.g. "select initial entries" to confirm its change by name
    const string NAME_GIVEN = 'kg'; // the overwrite name of a triple, group
    const string CODE_ID = 'ki'; // the code id
    // the user interface message links of a component, only changeable like the code id
    const string UI_MSG_CODE_ID = 'ku';
    const string UI_MSG_CODE_ID_VARS = 'kv';
    const string UI_MSG_CODE_ID_EXCEPTION = 'kx';
    const string UI_MSG_VALUE_EXCEPTION = 'kn';
    const string PATTERN = 'kp'; // the wildcard pattern to select a list of objects by name
    const string REF = 'l'; // l for data link to external
    const string REF_TYPE = 'lt';
    const string PLURAL = 'lp'; // the name of the word, triple or verb if there are many
    const string REVERSE = 'lr'; // the name of the verb if used the other way round
    const string REVERSE_PLURAL = 'lx'; // the name of the verb if used the other way round and there are many phrases
    // const string MASK = 'm'; // just the placeholder to remember that the char m is used for the url type selection
    const string NUMERIC_VALUE = 'n';
    const string NO_CACHE = 'nc'; // to bypass the html page cache read and write of a view-only request
    const string REPORT = 'rp'; // 1 to answer with the steps of the pdf report of a calculator page, for the frame next to the report button
    const string REPORT_FILE = 'rf'; // 1 to download the pdf report that the request with self::REPORT has created
    // 0 to show the page of the server instead of the page that the browser builds from its json data,
    // which a calculator page shows by default if config.yaml allows javascript for the calculator
    const string JAVASCRIPT = 'sc';
    const string DESCRIPTION = 'o'; // the description of a word, verb, triple, ... of a form field
    const string OWNER = 'ow'; // the name of the user who owns the object, for display on the default page
    const string PHRASE = 'p'; // the id or name of one phrase
    const string PHRASE_CLASS = 'pc'; // word or triple class indicator of the phrase
    const string DIRECTION = 'pd'; // 'up' to get the parents and 'down' for the children
    const string PHRASE_FROM = 'pf';
    const string PHRASE_LIST = 'pl'; // a list of phrase ids
    const string POSITION = 'po'; // a order number or a position
    const string SAMPLE_PHRASE = 'ps'; // the id of the phrase for which the component edit view shows the preview
    const string PHRASE_TO = 'pt';
    const string LEVELS = 'px'; // the number of search levels'
    const string PHRASE_TYPE = 'py';
    const string PHRASE_POS = 'p_'; // used for a list of phrases where the list position is added to the name
    const string LINK_PHRASE = 'p+';
    const string UNLINK_PHRASE = 'p-';
    const string LANGUAGE = 'q'; // the id of a language (q like question)
    const string LANGUAGE_FORM = 'qf';
    const string LANGUAGE_SYMBOL = 'qs';
    const string RESULT = 'r';
    const string SHARE = 's'; // the share id of the sandbox object
    const string SET_DEFAULT = 'sd'; // TRUE if an admin saves the value as the default of all users and not as the own overwrite
    const string SOURCE = 'so';
    const string PROTECTION = 'sp'; // the protection id of the sandbox object
    const string SOURCE_TYPE = 'st';
    const string TRIPLE = 't';
    const string WEIGHT = 'tw';
    const string TRIPLES = 'tl'; // to select the triples that should be displayed
    const string USER = 'u'; // the logged-in user, never the user that is shown or changed
    const string USER_TO_EDIT = 'ue'; // the user that is shown or changed, because u is the logged-in user
    const string USER_FIRST_NAME = 'uf';
    const string IMPACT = 'ui'; // the impact value a form field
    const string USER_LAST_NAME = 'ul';
    const string EMAIL = 'um'; // the user email form field
    const string USERNAME = 'un';
    const string USER_PROFILE = 'up';
    const string URL = 'ur';
    const string USER_USES_SANDBOX = 'us'; // checkbox if the pages for the user must be created from the user sandbox
    const string USER_TYPE = 'ut';
    const string USAGE = 'uu'; // the usage value a form field
    const string USER_PASSWORD = 'uw';
    const string USER_PASSWORD_RETYPE = 'uwr';
    const string VALUE = 'v';
    const string VALUE_TIME = 'vd'; // the date and time of a time value
    const string VALUE_GEO = 'vg'; // the geolocation of a geo value e.g. '47.263179, 8.684730'
    const string VALUE_TIME_SERIES = 'vs';
    const string VALUE_TEXT = 'vt'; // the text of a text value
    const string VALUE_TYPE = 'vy'; // the selected type of a new value e.g. text to show the text field
    const string WORD = 'w';
    const string WORD_POS = 'wp'; // with a number the word id of the x word e.g. of the form field of a group
    const string WORDS = 'wl'; // array of ids to select or add the words
    const string CONTEXT = 'x'; // list of terms to describe the context used for the view
    const string TYPE = 'y'; // the type id or predicate id of a form field
    const string STEP = 'z'; // the user process (proZess) step (e.g. show, to_confirm, confirmed)


    /*
     * short and standard url actions
     */

    const string UP = 'up'; // move this item in the list one step up
    const string DOWN = 'down'; // move this item in the list one step down


    /*
     * short and standard url values
     */

    // action values
    const string CRUD_CREATE = 'a'; // the crud add / create action
    const string CRUD_READ = 'r'; // the crud read action
    const string CRUD_UPDATE = 'u'; // the crud update action
    const string CRUD_DELETE = 'd'; // the crud delete action
    // the values of self::ACTION that name the database operation itself, in contrast to the user
    // reactions below, which leave the operation to the view mask (see db_object::url_is_add_action)
    const array CRUD_ACTIONS = [
        self::CRUD_CREATE,
        self::CRUD_READ,
        self::CRUD_UPDATE,
        self::CRUD_DELETE,
    ];
    const string SHOW_FULL = 'f'; // to show object with all fields
    const string SHOW_POPUP = 'p'; // to show object with only a few fields as a popup window
    const string SHOW_CREATE = 's'; // to show object with only the name or key as table cell

    // to select the configuration part that should be updated in the frontend e.g. all, frontend or user
    const string TRUE = '1';
    // the switched off value of a url flag e.g. DISPLAY_LIST_VARIANCE for a table without the variance
    const string FALSE = '0';

    // enum for self::STEP and the next step of the action
    const string STEP_BASE = '0'; // no action process has been started
    const string STEP_CONFIRM = '1'; // the change must be confirmed by the user
    const string STEP_CONFIRMED = '2'; // the change has been confirmed by the user
    const string STEP_DONE = '3'; // the change has been processed successful
    const string STEP_CANCEL = '-1'; // the user has requested to stop the process
    const string STEP_CANCELED = '-2'; // the process has been canceled
    const string STEP_FAILED = '-3'; // the process cannot be processed

    // TODO Prio 2 move to workflows
    // user reaction actions: the first parameter of frontend::url_user_reaction and the
    // cumulative segment of a unit workflow snapshot filename (see docs/llm/testing.md)
    const string ACTION_SHOW = 'show'; // display the requested object e.g. the test word in its default view
    const string ACTION_EDIT = 'edit'; // open the edit view of the object
    const string ACTION_BACK = 'back'; // leave the edit view without a change and return to the previous page
    const string ACTION_SAVE = 'save'; // press save on the edit form which leads to the confirm change view
    const string ACTION_FILL = 'fill'; // press save on an edit form with every field filled, like save it leads to the confirm change view
    const string ACTION_CONFIRM = 'confirm'; // confirm the pending change so that it is written to the database
    // the confirmed action actually adds / updates / deletes the object in the database; the confirm
    // view mask selects which crud is run, so one action covers all three operations
    const string ACTION_CONFIRMED = 'confirmed';
    const string ACTION_CANCEL = 'cancel'; // cancel the pending change
    const string ACTION_JOB_UPGRADE = 'aju'; // an admin increases the priority of a batch job
    const string ACTION_JOB_DOWNGRADE = 'ajd'; // reduce the priority of a batch job
    const string ACTION_JOB_CANCEL = 'ajc'; // cancel a batch job
    const string ACTION_CLEAR_CACHE = 'acc'; // an admin removes all cached data on the settings page
    const string ACTION_IMPORT = 'aim'; // the confirm of an import preview writes the import e.g. from wikidata

    // the actions of the job list buttons that change a batch job directly without a confirm view
    const array JOB_ACTIONS = [
        self::ACTION_JOB_UPGRADE,
        self::ACTION_JOB_DOWNGRADE,
        self::ACTION_JOB_CANCEL,
    ];


    /*
     * human-readable url
     */

    // init
    const string CONFIG_PART_HUMAN = 'part';
    const string CONFIG_KEY_HUMAN = 'setting';
    const string DEBUG = 'debug'; // to force the output of debug messages
    const string NO_CACHE_HUMAN = 'nocache'; // the long form of self::NO_CACHE to bypass the html page cache
    const string REPORT_HUMAN = 'report'; // the long form of self::REPORT
    const string REPORT_FILE_HUMAN = 'report_file'; // the long form of self::REPORT_FILE
    const string NO_CACHE_ON = '1'; // the value that switches the html page cache off e.g. view.php?m=1&nc=1
    const string JAVASCRIPT_HUMAN = 'javascript'; // the long form of self::JAVASCRIPT e.g. view.php?m=calculator&id=-2757&sc=0
    const int DEBUG_EXE_TIME_REPORT = -1; // show the execution time report in the frontend
    const int DEBUG_LEVEL_SWITCHED = 0; // a debug message switched on by a const in the code e.g. def::DEBUG_API_CACHE, so shown at every level
    const int DEBUG_LEVEL_EXTERNAL_CALLS = 1; // the first debug level is to show only the calls of external systems such as wikipedia
    const int DEBUG_LEVEL_POD_READS = 2; // the second debug level is to show data calls from other zukunft.com pods
    const int DEBUG_LEVEL_POD_PUSH = 3; // the third debug level is to show push messages to other zukunft.com pods
    const int DEBUG_LEVEL_SERVICE_CALLS = 4; // the fourth debug level is to show calls of internal services like an R-project server
    const int DEBUG_LEVEL_API_CALL = 5; // the fifth debug level is to show the api calls of the frontend to the backend
    const int DEBUG_LEVEL_DB_WRITE = 6; // the sixth debug level is to show write actions to the database
    const int DEBUG_LEVEL_DB_READ = 7; // the seventh debug level is to show read actions from the database
    const int DEBUG_LEVEL_COMPLEX_FUNCTION = 8; // the eighth debug level is to show potential long lasting function calls e.g. due to a potential endless loop
    const int DEBUG_LEVEL_MAIN_STEP = 9; // the ninth debug level is to show the main processing steps such as start and end
    const int DEBUG_LEVEL_MAX_FIXED = 10; // the max number of predefined debug level and the staring of the depth debug levels

    // the url vars that identify the page a request shows: the mask, the object selection,
    // the search pattern and the list size and page, so that a back link returns to the list
    // as the user has expanded it; used to build the '9'-prefixed back part of an edit link
    // (html_base::page_url_array), so form state and already prefixed params are never
    // repeated in the back part and the url stays short
    const array PAGE_VARS = [
        self::MASK,
        self::REPORT,
        self::REPORT_FILE,
        self::ID,
        self::USER_TO_EDIT,
        self::ID_LST,
        self::PATTERN,
        self::PATTERN_HUMAN,
        self::DISPLAY_LIST_SIZE,
        self::DISPLAY_LIST_PAGE,
        self::DISPLAY_LIST_COLUMNS,
        self::DISPLAY_LIST_VARIANCE,
        self::DISPLAY_LIST_AS,
        self::DISPLAY_LIST_UNMATCHED,
        self::DISPLAY_LIST_DESIGN,
        self::DISPLAY_LIST_ORDER,
        self::DISPLAY_LIST_ORDER_SUB,
        self::DISPLAY_LIST_ORDER_SUB_SUB,
        self::TAB,
    ];

    // the page vars where a zero is a value and not the "not set" default, so that
    // page_url_array keeps them: a list size of zero is value_list::LIMIT_ALL, i.e. the user
    // has expanded the list to every row, which a back link must repeat, and the same holds for
    // every column tier and for the variance switched off; for every other page var a zero names
    // nothing (no view, no object, the first list page) and is dropped
    const array PAGE_VARS_KEEP_ZERO = [
        self::DISPLAY_LIST_SIZE,
        self::DISPLAY_LIST_COLUMNS,
        self::DISPLAY_LIST_VARIANCE,
    ];

    // the prefix chars that move a normal url key into another part of the url: the vars of the link
    // created with a new object, the db values of an edit view and the back targets
    const array PREFIXES = [
        self::TRIPLE_ROW,
        self::REF_ROW,
        self::LINK,
        self::PRE,
        self::BACK,
    ];

    // the url vars that a '7'-prefixed link var may name, so that a typed url cannot set e.g. the id of
    // the link that is created with a new object (the phrase of the formula link of a new formula)
    const array LINK_VARS = [
        self::PHRASE,
    ];

    // the url vars that a '6'-prefixed reference row may name; the phrase is never a row var, because
    // the rows always belong to the confirmed phrase, so a typed url cannot change another phrase
    const array REF_ROW_VARS = [
        self::ACTION,
        self::REF,
        self::REF_TYPE,
        self::EXTERNAL_KEY,
        self::URL,
        self::SOURCE,
        self::DESCRIPTION,
    ];

    // the url vars that a '5'-prefixed triple row may name; the from phrase is never a row var, because the
    // triples always start at the confirmed word, so a typed url cannot add a triple of another phrase
    const array TRIPLE_ROW_VARS = [
        self::ACTION,
        self::VERB,
        self::PHRASE_TO,
    ];

    // the crud actions of a reference row; a row without one of them is no change
    const array REF_ROW_ACTIONS = [
        self::CRUD_CREATE,
        self::CRUD_UPDATE,
        self::CRUD_DELETE,
    ];

    // the chars of the row number at the end of a reference row key
    const string ROW_DIGITS = '0123456789';

    // the url vars that carry a secret (the unhashed password typed on the login / signup / activate
    // form, the activation key, which alone confirms the email and sets a new password, and the session
    // token of a form, which alone allows to send a form in the name of the user)
    // and must never be written to a log or reflected in a page; used to redact the url and post array
    // before it is logged or named in a message (see without_secrets)
    const array SECRET_VARS = [
        self::USER_PASSWORD,
        self::USER_PASSWORD_HUMAN,
        self::USER_PASSWORD_RETYPE,
        self::USER_PASSWORD_RETYPE_HUMAN,
        self::POST_KEY,
        self::POST_KEY_HUMAN,
        self::SESSION_TOKEN,
    ];

    // the placeholder shown instead of a secret value in a redacted url / post array
    const string SECRET_MASK = '***';

    // the url vars that control the view, the object selection and the render mode of a request
    // and that never carry an object field value (used e.g. by frontend::url_has_object_values)
    const array CONTROL_VARS = [
        self::MASK,
        self::MASK_POD,
        self::ORIGIN_MASK,
        self::ID,
        self::USER,
        self::USER_TO_EDIT,
        self::STEP,
        self::ACTION,
        self::LANGUAGE,
        self::WORDS,
        self::POST_SUBMIT,
        self::DEBUG,
        self::NO_CACHE,
        // the page that the browser builds is a render mode of the same page
        self::JAVASCRIPT,
        self::REPORT,
        self::REPORT_FILE,
        // how much of a list is shown is a render mode, so e.g. the "... more" link of the start
        // page must not turn the url into a form submit of an object without an id
        self::DISPLAY_LIST_SIZE,
        self::DISPLAY_LIST_PAGE,
        self::DISPLAY_LIST_COLUMNS,
        self::DISPLAY_LIST_VARIANCE,
        self::DISPLAY_LIST_AS,
        self::DISPLAY_LIST_UNMATCHED,
        self::DISPLAY_LIST_DESIGN,
        self::DISPLAY_LIST_CSV,
        self::DISPLAY_LIST_ORDER,
        self::DISPLAY_LIST_ORDER_SUB,
        self::DISPLAY_LIST_ORDER_SUB_SUB,
        // the selected tab is a render mode like the list display
        self::TAB,
        // the place of the geolocator is an assumption of the process catch page and never a field of
        // the question phrase, so the refresh of the page must not turn the url into a form submit
        self::PLACE,
        // the search and the scope select what a page shows e.g. one top level key of the settings,
        // so they never turn the url into a form submit of an object without an id
        self::PATTERN,
        self::CONFIG_PART,
    ];


    // the var names for the easy human-readable url (in content related order)
    const string ACTION_HUMAN = 'action'; // the CRUD action for the long url
    const string STEP_HUMAN = 'step';  // the action status for the long url
    const string BACK_HUMAN = 'back';
    const string LINK_HUMAN = 'link';
    const string REF_ROW_HUMAN = 'ref_change';
    const string TRIPLE_ROW_HUMAN = 'triple_add';
    const string ORIGIN_MASK_HUMAN = 'origin_mask_id';
    const string MSG_HUMAN = 'message';

    // enum for self::ACTION and the database change process that should be stared
    const string CRUD_CREATE_HUMAN = 'add'; // the CRUD action code to add an object
    const string CRUD_UPDATE_HUMAN = 'edit'; // the CRUD action to change an object
    const string CRUD_REMOVE_HUMAN = 'del'; // the CRUD action to delete an object
    const string CRUD_READ_HUMAN = 'show'; // the CRUD action to show object with the most relevant fields
    const string CRUD_FULL_HUMAN = 'full'; // to show object with all fields
    const string CRUD_POPUP_HUMAN = 'popup'; // to show object with only a few fields as a popup window
    const string CRUD_CELL_HUMAN = 'cell'; // to show object with only the name or key as table cell
    const string ACTION_JOB_UPGRADE_HUMAN = 'job_upgrade'; // an admin increases the priority of a batch job
    const string ACTION_JOB_DOWNGRADE_HUMAN = 'job_downgrade'; // reduce the priority of a batch job
    const string ACTION_JOB_CANCEL_HUMAN = 'job_cancel'; // cancel a batch job
    const string ACTION_CLEAR_CACHE_HUMAN = 'clear_cache'; // an admin removes all cached data
    const string ACTION_IMPORT_HUMAN = 'import_confirmed'; // the confirm of an import preview writes the import

    // enum for self::STEP and the next step of the action
    const string STEP_BASE_HUMAN = 'no'; // no action process has been started
    const string STEP_CONFIRM_HUMAN = 'confirm'; // the change must be confirmed by the user
    const string STEP_CONFIRMED_HUMAN = 'confirmed'; // the change has been confirmed by the user
    const string STEP_DONE_HUMAN = 'done'; // the change has been processed successful
    const string STEP_CANCEL_HUMAN = 'cancel'; // the user has requested to stop the process
    const string STEP_CANCELED_HUMAN = 'canceled'; // the process has been canceled
    const string STEP_FAILED_HUMAN = 'failed'; // the process cannot be processed

    // user
    const string USER_HUMAN = 'user';
    const string USER_TO_EDIT_HUMAN = 'user_to_edit';
    const string USERNAME_HUMAN = 'username';
    const string EMAIL_HUMAN = 'email';
    const string USER_PASSWORD_HUMAN = 'password';
    const string USER_PASSWORD_RETYPE_HUMAN = 're_password';
    const string POST_KEY_HUMAN = 'activation_key';
    const string USER_PROFILE_HUMAN = 'user_profile';
    const string USER_FIRST_NAME_HUMAN = 'user_first_name';
    const string USER_LAST_NAME_HUMAN = 'user_last_name';
    const string USER_TYPE_HUMAN = 'user_type';

    // id & name
    //const string ID = 'id'; // repeated as comment from standard list above just to remember that it is the same as standard
    const string ID_LST_HUMAN = 'ids'; // a comma separated list of internal database ids
    const string NAME_HUMAN = 'name'; // the unique name of a term, view, component, user, source, language or type
    const string NAME_GIVEN_HUMAN = 'name_given'; // the unique name of a triple or group that overwrites the generated name
    const string PATTERN_HUMAN = 'pattern'; // part of a name to select a named object such as word, triple, ...
    const string DESCRIPTION_HUMAN = 'description';
    const string CODE_ID_HUMAN = 'code_id';
    const string UI_MSG_CODE_ID_HUMAN = 'ui_msg_code_id';
    const string UI_MSG_CODE_ID_VARS_HUMAN = 'ui_msg_code_id_vars';
    const string UI_MSG_CODE_ID_EXCEPTION_HUMAN = 'ui_msg_code_id_exception';
    const string UI_MSG_VALUE_EXCEPTION_HUMAN = 'ui_msg_value_exception';
    const string EXCLUDED_HUMAN = 'excluded';

    // language
    const string LANGUAGE_HUMAN = 'language';
    const string LANGUAGE_SYMBOL_HUMAN = 'languageSymbol';
    const string LANGUAGE_FORM_HUMAN = 'languageForm';
    const string PLURAL_HUMAN = 'plural';

    // type
    const string TYPE_HUMAN = 'type';

    // word
    const string WORD_HUMAN = 'word_id';
    const string WORD_POS_HUMAN = 'word_id_pos_';
    const string WORDS_HUMAN = 'words'; // array of id to select the words that should be displayed

    // verb
    const string VERB_HUMAN = 'verb_id';
    const string REVERSE_HUMAN = 'reverse';
    const string REVERSE_PLURAL_HUMAN = 'plural_reverse';
    const string NAME_IN_FORMULA_HUMAN = 'name_in_formula';
    const string VERBS_HUMAN = 'verbs';  // to select the verbs that should be displayed

    // triple
    const string TRIPLE_HUMAN = 'triple_id';
    const string PHRASE_FROM_HUMAN = 'from_id';
    const string PHRASE_TO_HUMAN = 'to_id';
    const string WEIGHT_HUMAN = 'weight';
    const string TRIPLES_HUMAN = 'triples'; // to select the triples that should be displayed

    // phrase
    const string PHRASE_HUMAN = 'phrase_id';
    const string PHRASE_CLASS_HUMAN = 'phrase_class'; // word or triple class indicator of the phrase
    const string PHRASE_TYPE_HUMAN = 'phrase_type';
    const string PHRASE_LIST_HUMAN = 'phrase_ids';
    const string PHRASE_POS_HUMAN = 'phrase_id_pos_'; // used for a list of phrases where the list position is added to the name
    const string LINK_PHRASE_HUMAN = 'link_phrase';
    const string UNLINK_PHRASE_HUMAN = 'unlink_phrase';
    const string SAMPLE_PHRASE_HUMAN = 'sample_phrase_id';

    // list display
    const string DISPLAY_LIST_SIZE_HUMAN = 'display_list_size'; // the number of list rows shown on a page
    const string DISPLAY_LIST_PAGE_HUMAN = 'display_list_page'; // the page of a list longer than the size
    const string DISPLAY_LIST_COLUMNS_HUMAN = 'display_list_columns'; // the number of column tiers of a table shown
    const string DISPLAY_LIST_VARIANCE_HUMAN = 'display_list_variance'; // 1 to show the variance of the numbers of a list or table
    const string DISPLAY_LIST_AS_HUMAN = 'display_list_as'; // the form of a table: table, chart or table_chart
    const string DISPLAY_LIST_UNMATCHED_HUMAN = 'display_list_unmatched'; // 1 to show also the values that fit no own column of a table
    const string DISPLAY_LIST_DESIGN_HUMAN = 'display_list_design'; // the name of the table design of a value table
    const string DISPLAY_LIST_CSV_HUMAN = 'display_list_csv'; // 1 to download the value tables of the page as csv
    const string TAB_HUMAN = 'tab'; // the number of the selected tab of a page
    const string PLACE_HUMAN = 'place'; // the place name or postal code entered in the geolocator
    const string DISPLAY_LIST_ORDER_HUMAN = 'display_list_order'; // the prime order of the rows of a table
    const string DISPLAY_LIST_ORDER_SUB_HUMAN = 'display_list_order_sub'; // the sub order of the rows of a table
    const string DISPLAY_LIST_ORDER_SUB_SUB_HUMAN = 'display_list_order_sub_sub'; // the sub sub order of the rows of a table

    // graph
    const string DIRECTION_HUMAN = 'dir'; // 'up' to get the parents and 'down' for the children
    const string LEVELS_HUMAN = 'levels'; // the number of search levels'

    // source
    const string SET_DEFAULT_HUMAN = 'set_default';
    const string SOURCE_HUMAN = 'source_id';
    const string SOURCE_TYPE_HUMAN = 'source_type';
    const string URL_HUMAN = 'url';
    const string DOI_HUMAN = 'doi';

    // ref
    const string REF_HUMAN = 'ref_id';
    const string REF_TYPE_HUMAN = 'ref_type';
    const string EX_KEY_HUMAN = 'external_key';
    const string IMPORT_CHECKSUM_HUMAN = 'import_checksum';

    // im- and export
    const string IMPORT_FILE_HUMAN = 'import_file';
    const string EXPORT_FILE_HUMAN = 'export_file';
    const string EXPORT_FORMAT_HUMAN = 'export_format';
    const string EXPORT_FORMAT_JSON_HUMAN = 'json';
    const string EXPORT_FORMAT_XML_HUMAN = 'xml';
    const string EXPORT_FORMAT_CSV_HUMAN = 'csv';

    // group
    const string GROUP_HUMAN = 'group_ig';
    const string GROUP_NAME_HUMAN = 'group_name';
    const string GROUP_EXCLUDE_HUMAN = 'group_exclude';
    const string SOURCE_GROUP_NAME_HUMAN = 'source_group_name';

    // value
    const string VALUE_HUMAN = 'value_id';
    const string VALUE_TIME_SERIES_HUMAN = 'time_series_id';
    const string NUMERIC_VALUE_HUMAN = 'number';
    const string VALUE_TEXT_HUMAN = 'text_value';
    const string VALUE_TIME_HUMAN = 'time_value';
    const string VALUE_GEO_HUMAN = 'geo_value';
    const string VALUE_TYPE_HUMAN = 'value_type';

    // formula
    const string FORMULA_HUMAN = 'formula_id';
    const string FORMULA_TYPE_HUMAN = 'formula_type';
    const string NEED_ALL_HUMAN = 'need_all_val';
    const string USER_EXPRESSION_HUMAN = 'formula_text';
    const string LATEX_HUMAN = 'latex'; // the formula in latex format
    // which part of the formula form the user has asked to recalculate, one of the REFRESH_*_HUMAN
    // values; each value names what it creates from what, so that it stays unique and self-explaining
    const string REFRESH_HUMAN = 'refresh';
    const string REFRESH_EXPRESSION_HUMAN = 'expression_from_latex';
    const string REFRESH_LATEX_HUMAN = 'latex_from_expression';
    const string REFRESH_TERMS_HUMAN = 'terms_only';
    const string REFRESH_PHRASES_HUMAN = 'phrases_from_pattern';
    const string REFRESH_WIKIPEDIA_HUMAN = 'description_from_wikipedia';
    const string REFRESH_WIKIDATA_HUMAN = 'values_from_wikidata';
    const string REFRESH_SUGGEST_HUMAN = 'suggestions_from_wikipedia_and_conceptnet';
    const string REFRESH_SUGGEST_WIKIPEDIA_HUMAN = 'suggestions_from_wikipedia';
    const string REFRESH_SUGGEST_CONCEPTNET_HUMAN = 'suggestions_from_conceptnet';
    const string REFRESH_SUGGEST_WIKIDATA_HUMAN = 'suggestions_from_wikidata';
    const string REFRESH_ROWS_HUMAN = 'rows_with_empty_row';
    const string FORMULA_LINK_HUMAN = 'formula_link_id'; // to link a formula to a phrase
    const string FORMULA_LINK_PRIO_HUMAN = 'formula_link_prio';
    const string FORMULA_LINK_TYPE_HUMAN = 'formula_link_type';
    const string FORMULAS_HUMAN = 'formulas';  // to select the formulas that should be displayed

    // term
    const string TERM_HUMAN = 'term_id';
    // used for a list of terms where the list position is added to the name
    const string TERM_POS_HUMAN = 'term_id_pos_';

    // result
    const string RESULT_HUMAN = 'result_id'; // not group id to select the result via group id and not the group name it self

    // figure
    const string FIGURE_HUMAN = 'figure_id';
    const string WITH_PHRASES_HUMAN = 'incl_phrases';
    const string INCL_RELATED_HUMAN = 'incl_related';
    const string INCL_USED_HUMAN = 'incl_used';
    const string INCL_RESULTS_HUMAN = 'incl_results';
    const string PHRASE_DATA_WALK_HUMAN = 'phrase_data_walk';
    const string PHRASE_DATA_WALK_VALUE_HUMAN = 'values_of_phrase';
    const string PHRASE_DATA_WALK_FROM_HUMAN = 'triples_from_phrase';

    // view
    const string VIEW_HUMAN = 'view_id';
    const string VIEW_TYPE_HUMAN = 'view_type';
    const string VIEW_TERM_LINK_HUMAN = 'view_term_link_id'; // to link a view to a term
    const string VIEW_TERM_LINK_PRIO_HUMAN = 'view_term_link_prio'; // to define the order of the view components
    const string VIEW_LINK_HUMAN = 'link_view'; // id of the link that connects a view to another view
    const string VIEW_LINK_TYPE_HUMAN = 'view_link_type';
    const string UNLINK_VIEW_HUMAN = 'unlink_view'; //
    const string VIEW_PARENT_HUMAN = 'parent_view';
    const string VIEW_CHILD_HUMAN = 'child_view';
    const string POSITION_HUMAN = 'position';

    // component
    const string COMPONENT_HUMAN = 'component_id';
    const string COMPONENT_TYPE_HUMAN = 'component_type';
    const string COMPONENT_LINK_HUMAN = 'component_link_id'; // link a component to a view
    const string LINKED_COMPONENT_HUMAN = 'linked_component_id';
    const string COMPONENT_LINK_TYPE_HUMAN = 'component_link_type';
    const string LINK_TYPE_HUMAN = 'link_type';
    const string POSITION_TYPE_HUMAN = 'position_type';
    const string STYLE_HUMAN = 'style';
    const string PHRASE_ROW_HUMAN = 'phrase_row';
    const string PHRASE_COL_HUMAN = 'phrase_col';
    const string PHRASE_COL_SUB_HUMAN = 'phrase_col_sub';

    // im- and export
    const string CONTEXT_HUMAN = 'context'; // list of terms to describe the context used for the view

    // log
    const string LOG_HUMAN = 'log_id'; // the id of a change log entry
    const string LOG_STATUS_HUMAN = 'log_status'; // the stAtus of a system log entry
    const string LOG_PAGE_HUMAN = 'log_page'; // the page of the system log list to show
    const string LOG_SIZE_HUMAN = 'log_size'; // the number of system log entries per page
    const string LOG_CLASS_HUMAN = 'class'; // the short name of the object class name e.g. word instead of cfg/word
    const string LOG_FIELD_HUMAN = 'log_field'; // the name of the field to filter the changes which might be more than one database field
    const string LOG_LINK_HUMAN = 'log_link_id'; // the id of a log entry of a link change
    const string LOG_LEVEL_HUMAN = 'log_level'; // the grade / level of the log entry used to filter the system log
    const string LOG_FUNCTION_HUMAN = 'log_function'; // the process / function that has cause the log even
    const string SYS_TRACE_HUMAN = 'log_trace'; // the record / trace of a system log entry
    const string LOG_TIME_HUMAN = 'log_time'; // the time of the creation of the log event

    // system
    const string SYS_LOG_HUMAN = 'sys_log_id'; // the id of a system log entry e.g. of internal program errors
    const string IP_HUMAN = 'ip_addr_id'; // the id of an ip range to set rules
    const string JOB_HUMAN = 'job_id'; // the id of a concrete job with start, status and end
    const string JOB_TYPE_HUMAN = 'job_type'; // the id of the job type to link the functionality to the concrete job
    const string JOB_STATUS_HUMAN = 'job_status'; // the status of the batch job e.g. new, running, done
    const string JOB_PRIORITY_HUMAN = 'job_priority'; // the priority of the batch job
    const string JOB_PARAMETER_HUMAN = 'job_parameter'; // parameter passed to a job e.g. the id of the phrase set
    const string JOB_CHANGE_FIELD_HUMAN = 'job_change_field'; // the changed field id for undo jobs
    const string JOB_ROW_ID_HUMAN = 'job_row_id'; // the row id of the related object touched by the job
    const string JOB_REQUEST_TIME_HUMAN = 'job_request_time'; // the time when the job was requested
    const string JOB_START_TIME_HUMAN = 'job_start_time'; // begin time of the job execution
    const string JOB_END_TIME_HUMAN = 'job_end_time'; // end time of the job execution
    const string JOB_LIST_ALL_HUMAN = 'job_list_all'; // true to list the jobs of all users

    // access
    const string SHARE_HUMAN = 'share';
    const string PROTECTION_HUMAN = 'protection';

    // impact
    const string USAGE_HUMAN = 'usage';
    const string IMPACT_HUMAN = 'impact';


    /*
     * session
     */

    const string SESSION_LOGGED = 'logged';
    const string SESSION_TOKEN = 'token';
    const string SESSION_USER_ID = 'usr_id';
    const string SESSION_REDIRECT_MSG = 'redirect_msg'; // the rendered message of an action, shown on the page after the redirect
    const string SESSION_REPORT_PDF = 'report_pdf'; // the created pdf report until the request of the file
    const string SESSION_REPORT_NAME = 'report_name'; // the name of the page of the created pdf report


    /*
     * curl
     */

    const string POST_SUBMIT = 'submit';
    const string POST_KEY = 'key';


    /*
     * pod exchangeable url
     */

    // the var names for urls that work for more than one pod (in content related order)
    const string STEP_POD = 'step';  // the action status for the long url


    /*
     * map
     */

    // TODO Prio 1 complete all url vars mappings for $pod_url
    // TODO Prio 2 use the mapping table also to create the human url
    // mapping of a human-readable url to the standard url
    // first entry is the from array key,
    // second is the target array key
    // third is the default value
    // third is the default value
    // fourth is true if the url key a mandatory
    // views::START_CODE is the code id of the view to display
    const array HUMAN_TO_STD = [
        // init
        [self::CONFIG_PART_HUMAN, self::CONFIG_PART],
        [self::CONFIG_KEY_HUMAN, self::CONFIG_KEY],

        // control
        [self::MASK_HUMAN, self::MASK, views::START_CODE, true],
        [self::ORIGIN_MASK_HUMAN, self::ORIGIN_MASK],
        [self::ACTION_HUMAN, self::ACTION],
        [self::STEP_HUMAN, self::STEP],
        [self::BACK_HUMAN, self::BACK],
        [self::LINK_HUMAN, self::LINK],
        [self::REF_ROW_HUMAN, self::REF_ROW],
        [self::TRIPLE_ROW_HUMAN, self::TRIPLE_ROW],
        [self::MSG_HUMAN, self::MSG],
        [self::NO_CACHE_HUMAN, self::NO_CACHE],
        [self::JAVASCRIPT_HUMAN, self::JAVASCRIPT],
        [self::REPORT_HUMAN, self::REPORT],
        [self::REPORT_FILE_HUMAN, self::REPORT_FILE],

        // user
        [self::USER_HUMAN, self::USER],
        [self::USER_TO_EDIT_HUMAN, self::USER_TO_EDIT],
        [self::USERNAME_HUMAN, self::USERNAME],
        [self::EMAIL_HUMAN, self::EMAIL],
        [self::USER_PASSWORD_HUMAN, self::USER_PASSWORD],
        [self::USER_PASSWORD_RETYPE_HUMAN, self::USER_PASSWORD_RETYPE],
        [self::POST_KEY_HUMAN, self::POST_KEY],
        [self::USER_FIRST_NAME_HUMAN, self::USER_FIRST_NAME],
        [self::USER_LAST_NAME_HUMAN, self::USER_LAST_NAME],
        [self::USER_PROFILE_HUMAN, self::USER_PROFILE],
        [self::USER_TYPE_HUMAN, self::USER_TYPE],

        // id & name
        [self::ID, self::ID],
        [self::ID_LST_HUMAN, self::ID_LST],
        [self::NAME_HUMAN, self::NAME],
        [self::NAME_GIVEN_HUMAN, self::NAME_GIVEN],
        [self::PATTERN_HUMAN, self::PATTERN],
        [self::DESCRIPTION_HUMAN, self::DESCRIPTION],
        [self::CODE_ID_HUMAN, self::CODE_ID],
        [self::UI_MSG_CODE_ID_HUMAN, self::UI_MSG_CODE_ID],
        [self::UI_MSG_CODE_ID_VARS_HUMAN, self::UI_MSG_CODE_ID_VARS],
        [self::UI_MSG_CODE_ID_EXCEPTION_HUMAN, self::UI_MSG_CODE_ID_EXCEPTION],
        [self::UI_MSG_VALUE_EXCEPTION_HUMAN, self::UI_MSG_VALUE_EXCEPTION],
        [self::EXCLUDED_HUMAN, self::EXCLUDED],

        // language
        [self::LANGUAGE_HUMAN, self::LANGUAGE],
        [self::LANGUAGE_FORM_HUMAN, self::LANGUAGE_FORM],
        [self::LANGUAGE_SYMBOL_HUMAN, self::LANGUAGE_SYMBOL],
        [self::PLURAL_HUMAN, self::PLURAL],

        // type
        [self::TYPE_HUMAN, self::TYPE],
        [self::PHRASE_TYPE_HUMAN, self::PHRASE_TYPE],

        // word
        [self::WORD_HUMAN, self::WORD],
        [self::WORD_POS_HUMAN, self::WORD_POS],
        [self::WORDS_HUMAN, self::WORDS],

        // verb
        [self::VERB_HUMAN, self::VERB],
        [self::REVERSE_HUMAN, self::REVERSE],
        [self::REVERSE_PLURAL_HUMAN, self::REVERSE_PLURAL],
        [self::NAME_IN_FORMULA_HUMAN, self::NAME_IN_FORMULA],
        [self::VERBS_HUMAN, self::VERBS],

        // triple
        [self::TRIPLE_HUMAN, self::TRIPLE],
        [self::PHRASE_FROM_HUMAN, self::PHRASE_FROM],
        [self::PHRASE_TO_HUMAN, self::PHRASE_TO],
        [self::WEIGHT_HUMAN, self::WEIGHT],
        [self::TRIPLES_HUMAN, self::TRIPLES],

        // phrase
        [self::PHRASE_HUMAN, self::PHRASE],
        [self::PHRASE_CLASS_HUMAN, self::PHRASE_CLASS],
        [self::PHRASE_LIST_HUMAN, self::PHRASE_LIST],
        [self::PHRASE_POS_HUMAN, self::PHRASE_POS],
        [self::SAMPLE_PHRASE_HUMAN, self::SAMPLE_PHRASE],

        // list display
        [self::DISPLAY_LIST_SIZE_HUMAN, self::DISPLAY_LIST_SIZE],
        [self::DISPLAY_LIST_PAGE_HUMAN, self::DISPLAY_LIST_PAGE],
        [self::DISPLAY_LIST_COLUMNS_HUMAN, self::DISPLAY_LIST_COLUMNS],
        [self::DISPLAY_LIST_VARIANCE_HUMAN, self::DISPLAY_LIST_VARIANCE],
        [self::DISPLAY_LIST_AS_HUMAN, self::DISPLAY_LIST_AS],
        [self::DISPLAY_LIST_UNMATCHED_HUMAN, self::DISPLAY_LIST_UNMATCHED],
        [self::DISPLAY_LIST_DESIGN_HUMAN, self::DISPLAY_LIST_DESIGN],
        [self::DISPLAY_LIST_CSV_HUMAN, self::DISPLAY_LIST_CSV],
        [self::TAB_HUMAN, self::TAB],
        [self::PLACE_HUMAN, self::PLACE],
        [self::DISPLAY_LIST_ORDER_HUMAN, self::DISPLAY_LIST_ORDER],
        [self::DISPLAY_LIST_ORDER_SUB_HUMAN, self::DISPLAY_LIST_ORDER_SUB],
        [self::DISPLAY_LIST_ORDER_SUB_SUB_HUMAN, self::DISPLAY_LIST_ORDER_SUB_SUB],

        // graph
        [self::DIRECTION_HUMAN, self::DIRECTION],
        [self::LEVELS_HUMAN, self::LEVELS],

        // source
        [self::SET_DEFAULT_HUMAN, self::SET_DEFAULT],
        [self::SOURCE_HUMAN, self::SOURCE],
        [self::SOURCE_TYPE_HUMAN, self::SOURCE_TYPE],
        [self::URL_HUMAN, self::URL],
        [self::DOI_HUMAN, self::DOI],

        // ref
        [self::REF_HUMAN, self::REF],
        [self::REF_TYPE_HUMAN, self::REF_TYPE],
        [self::EX_KEY_HUMAN, self::EXTERNAL_KEY],
        [self::IMPORT_CHECKSUM_HUMAN, self::IMPORT_CHECKSUM],

        // im- and export
        [self::IMPORT_FILE_HUMAN, self::IMPORT_FILE],
        [self::EXPORT_FILE_HUMAN, self::EXPORT_FILE],
        [self::EXPORT_FORMAT_HUMAN, self::EXPORT_FORMAT],

        // group
        [self::GROUP_HUMAN, self::GROUP],
        [self::GROUP_NAME_HUMAN, self::GROUP_NAME],
        [self::GROUP_EXCLUDE_HUMAN, self::GROUP_EXCLUDE],
        [self::SOURCE_GROUP_NAME_HUMAN, self::SOURCE_GROUP_NAME],

        // value
        [self::VALUE_HUMAN, self::VALUE],
        [self::VALUE_TIME_SERIES_HUMAN, self::VALUE_TIME_SERIES],
        [self::NUMERIC_VALUE_HUMAN, self::NUMERIC_VALUE],
        [self::VALUE_TEXT_HUMAN, self::VALUE_TEXT],
        [self::VALUE_TIME_HUMAN, self::VALUE_TIME],
        [self::VALUE_GEO_HUMAN, self::VALUE_GEO],
        [self::VALUE_TYPE_HUMAN, self::VALUE_TYPE],

        // formula
        [self::FORMULA_HUMAN, self::FORMULA],
        [self::FORMULA_TYPE_HUMAN, self::FORMULA_TYPE],
        [self::USER_EXPRESSION_HUMAN, self::USER_EXPRESSION],
        [self::LATEX_HUMAN, self::LATEX],
        [self::REFRESH_HUMAN, self::REFRESH],
        [self::NEED_ALL_HUMAN, self::NEED_ALL],
        [self::FORMULA_LINK_HUMAN, self::FORMULA_LINK],
        [self::FORMULA_LINK_PRIO_HUMAN, self::FORMULA_LINK_PRIO],
        [self::FORMULA_LINK_TYPE_HUMAN, self::FORMULA_LINK_TYPE],
        [self::FORMULAS_HUMAN, self::FORMULAS],

        // term
        [self::TERM_HUMAN, self::TERM],
        [self::TERM_POS_HUMAN, self::TERM_POS],

        // result
        [self::RESULT_HUMAN, self::RESULT],

        // figure
        [self::FIGURE_HUMAN, self::FIGURE],
        [self::WITH_PHRASES_HUMAN, self::WITH_PHRASES],
        [self::INCL_RELATED_HUMAN, self::INCL_RELATED],
        [self::INCL_USED_HUMAN, self::INCL_USED],
        [self::INCL_RESULTS_HUMAN, self::INCL_RESULTS],
        [self::PHRASE_DATA_WALK_HUMAN, self::PHRASE_DATA_WALK],

        // view
        [self::VIEW_HUMAN, self::VIEW],
        [self::VIEW_TYPE_HUMAN, self::VIEW_TYPE],
        [self::VIEW_TERM_LINK_HUMAN, self::VIEW_TERM_LINK],
        [self::VIEW_TERM_LINK_PRIO_HUMAN, self::VIEW_TERM_LINK_PRIO],
        [self::VIEW_LINK_HUMAN, self::VIEW_LINK],
        [self::VIEW_LINK_TYPE_HUMAN, self::VIEW_LINK_TYPE],
        [self::UNLINK_VIEW_HUMAN, self::UNLINK_VIEW],
        [self::VIEW_PARENT_HUMAN, self::VIEW_PARENT],
        [self::VIEW_CHILD_HUMAN, self::VIEW_CHILD],
        [self::POSITION_HUMAN, self::POSITION],

        // component
        [self::COMPONENT_HUMAN, self::COMPONENT],
        [self::COMPONENT_TYPE_HUMAN, self::COMPONENT_TYPE],
        [self::COMPONENT_LINK_HUMAN, self::COMPONENT_LINK],
        [self::LINKED_COMPONENT_HUMAN, self::LINKED_COMPONENT],
        [self::COMPONENT_LINK_TYPE_HUMAN, self::COMPONENT_LINK_TYPE],
        [self::LINK_TYPE_HUMAN, self::LINK_TYPE],
        [self::POSITION_TYPE_HUMAN, self::POSITION_TYPE],
        [self::STYLE_HUMAN, self::STYLE],
        [self::PHRASE_ROW_HUMAN, self::PHRASE_ROW],
        [self::PHRASE_COL_HUMAN, self::PHRASE_COL],
        [self::PHRASE_COL_SUB_HUMAN, self::PHRASE_COL_SUB],
        [self::LINK_PHRASE_HUMAN, self::LINK_PHRASE],
        [self::UNLINK_PHRASE_HUMAN, self::UNLINK_PHRASE],

        // im- and export
        [self::CONTEXT_HUMAN, self::CONTEXT],

        // log
        [self::LOG_HUMAN, self::LOG],
        [self::LOG_STATUS_HUMAN, self::LOG_STATUS],
        [self::LOG_PAGE_HUMAN, self::LOG_PAGE],
        [self::LOG_SIZE_HUMAN, self::LOG_SIZE],
        [self::LOG_CLASS_HUMAN, self::LOG_CLASS],
        [self::LOG_FIELD_HUMAN, self::LOG_FIELD],
        [self::LOG_LINK_HUMAN, self::LOG_LINK],
        [self::LOG_LEVEL_HUMAN, self::LOG_LEVEL],
        [self::LOG_FUNCTION_HUMAN, self::LOG_FUNCTION],
        [self::LOG_TIME_HUMAN, self::LOG_TIME],

        // system
        [self::SYS_LOG_HUMAN, self::SYS_LOG],
        [self::SYS_TRACE_HUMAN, self::SYS_TRACE],
        [self::IP_HUMAN, self::IP],
        [self::JOB_HUMAN, self::JOB],
        [self::JOB_TYPE_HUMAN, self::JOB_TYPE],
        [self::JOB_STATUS_HUMAN, self::JOB_STATUS],
        [self::JOB_PRIORITY_HUMAN, self::JOB_PRIORITY],
        [self::JOB_PARAMETER_HUMAN, self::JOB_PARAMETER],
        [self::JOB_CHANGE_FIELD_HUMAN, self::JOB_CHANGE_FIELD],
        [self::JOB_ROW_ID_HUMAN, self::JOB_ROW_ID],
        [self::JOB_REQUEST_TIME_HUMAN, self::JOB_REQUEST_TIME],
        [self::JOB_START_TIME_HUMAN, self::JOB_START_TIME],
        [self::JOB_END_TIME_HUMAN, self::JOB_END_TIME],
        [self::JOB_LIST_ALL_HUMAN, self::JOB_LIST_ALL],

        // access
        [self::SHARE_HUMAN, self::SHARE],
        [self::PROTECTION_HUMAN, self::PROTECTION],

        // impact
        [self::USAGE_HUMAN, self::USAGE],
        [self::IMPACT_HUMAN, self::IMPACT],
    ];

    // map human-readable url values to standard url values
    const array HUMAN_TO_STD_ACTIONS_VAL = [
        self::CRUD_CREATE => self::CRUD_CREATE_HUMAN,
        self::CRUD_UPDATE => self::CRUD_READ_HUMAN,
        self::CRUD_DELETE => self::CRUD_REMOVE_HUMAN,
        self::CRUD_READ => self::CRUD_READ_HUMAN,
        self::SHOW_FULL => self::CRUD_FULL_HUMAN,
        self::SHOW_POPUP => self::CRUD_POPUP_HUMAN,
        self::SHOW_CREATE => self::CRUD_CELL_HUMAN,
        self::ACTION_JOB_UPGRADE => self::ACTION_JOB_UPGRADE_HUMAN,
        self::ACTION_JOB_DOWNGRADE => self::ACTION_JOB_DOWNGRADE_HUMAN,
        self::ACTION_JOB_CANCEL => self::ACTION_JOB_CANCEL_HUMAN,
        self::ACTION_CLEAR_CACHE => self::ACTION_CLEAR_CACHE_HUMAN,
        self::ACTION_IMPORT => self::ACTION_IMPORT_HUMAN,
    ];

    // map human-readable url values to standard url values
    const array HUMAN_TO_STD_REFRESH_VAL = [
        self::REFRESH_EXPRESSION => self::REFRESH_EXPRESSION_HUMAN,
        self::REFRESH_LATEX => self::REFRESH_LATEX_HUMAN,
        self::REFRESH_TERMS => self::REFRESH_TERMS_HUMAN,
        self::REFRESH_PHRASES => self::REFRESH_PHRASES_HUMAN,
        self::REFRESH_WIKIPEDIA => self::REFRESH_WIKIPEDIA_HUMAN,
        self::REFRESH_WIKIDATA => self::REFRESH_WIKIDATA_HUMAN,
        self::REFRESH_SUGGEST => self::REFRESH_SUGGEST_HUMAN,
        self::REFRESH_SUGGEST_WIKIPEDIA => self::REFRESH_SUGGEST_WIKIPEDIA_HUMAN,
        self::REFRESH_SUGGEST_CONCEPTNET => self::REFRESH_SUGGEST_CONCEPTNET_HUMAN,
        self::REFRESH_SUGGEST_WIKIDATA => self::REFRESH_SUGGEST_WIKIDATA_HUMAN,
        self::REFRESH_ROWS => self::REFRESH_ROWS_HUMAN,
    ];

    // map human-readable url values to standard url values
    const array HUMAN_TO_STD_PHRASE_DATA_WALK_VAL = [
        self::PHRASE_DATA_WALK_VALUE => self::PHRASE_DATA_WALK_VALUE_HUMAN,
        self::PHRASE_DATA_WALK_FROM => self::PHRASE_DATA_WALK_FROM_HUMAN,
    ];

    // map human-readable url values to standard url values
    const array HUMAN_TO_STD_EXPORT_FORMAT_VAL = [
        self::EXPORT_FORMAT_JSON => self::EXPORT_FORMAT_JSON_HUMAN,
        self::EXPORT_FORMAT_XML => self::EXPORT_FORMAT_XML_HUMAN,
        self::EXPORT_FORMAT_CSV => self::EXPORT_FORMAT_CSV_HUMAN,
    ];

    // map human-readable url values to standard url values
    const array HUMAN_TO_STD_STEP_VAL = [
        self::STEP_BASE => self::STEP_BASE_HUMAN,
        self::STEP_CONFIRM => self::STEP_CONFIRM_HUMAN,
        self::STEP_CONFIRMED => self::STEP_CONFIRMED_HUMAN,
        self::STEP_DONE => self::STEP_DONE_HUMAN,
        self::STEP_CANCEL => self::STEP_CANCEL_HUMAN,
        self::STEP_CANCELED => self::STEP_CANCELED_HUMAN,
        self::STEP_FAILED => self::STEP_FAILED_HUMAN,
    ];

    const array POD_TO_STD = [
        [self::MASK_HUMAN, self::MASK, views::START_CODE, true],
        [self::STEP_HUMAN, self::STEP, 0],
    ];

    // first entry is the from array key,
    // second is the default value
    const array STD_DEFAULT = [
        [self::MASK, views::START_CODE, true],
        [self::STEP, 0]
    ];


    /*
     * functions
     */

    /**
     * return only the back-navigation entries from a url array
     * i.e. entries whose key starts with the BACK prefix character '9'
     * without the entries that a hidden field cannot carry, e.g. 9m[]=1
     *
     * @param array $url_array the full url parameter array
     * @return array the subset of $url_array whose keys are prefixed with BACK
     */
    static function back_par(array $url_array): array
    {
        return array_filter(
            $url_array,
            fn($v, $k) => str_starts_with((string)$k, self::BACK)
                and self::is_url_key($k)
                and (is_scalar($v) or $v === null),
            ARRAY_FILTER_USE_BOTH
        );
    }

    /**
     * @param int|string $key the key of a url array; an int for a key with only digits e.g. EXCLUDED, because php
     *                        converts it
     * @return bool true if the key can be a url var, so that a key with e.g. a quote is never added to a page
     */
    static function is_url_key(int|string $key): bool
    {
        return preg_match('/^[A-Za-z0-9_+-]+$/D', (string)$key) === 1;
    }

    /**
     * the url without its back part e.g. to cache a page once for every page that links to it
     *
     * @param array $url_array the full url parameter array e.g. ['m' => 9, 'id' => 1, '9m' => 1]
     * @return array the url without the entries prefixed with BACK e.g. ['m' => 9, 'id' => 1]
     */
    static function without_back(array $url_array): array
    {
        // by the prefix only, so that a back part that back_par drops does not stay in the url of the page
        return array_filter(
            $url_array, fn($k) => !str_starts_with((string)$k, self::BACK), ARRAY_FILTER_USE_KEY);
    }

    /**
     * split a url key into its prefix char (see PREFIXES) and the normal url key behind it
     *
     * @param string $key the url key e.g. '9m'
     * @return array the prefix char and the base key e.g. ['9', 'm'], or ['', 'm'] for a key without prefix
     */
    static function split_prefix(string $key): array
    {
        $prefix = '';
        foreach (self::PREFIXES as $pfx) {
            if (str_starts_with($key, $pfx)) {
                $prefix = $pfx;
            }
        }
        return [$prefix, substr($key, strlen($prefix))];
    }

    /**
     * split a url key into its prefix, the url var and the row number of a reference row (see REF_ROW) or of a
     * triple row (see TRIPLE_ROW); the '8' value of a reference row field is the only compound prefix e.g. 86ek2
     *
     * @param string $key the url key e.g. '6ek2', '86ek2' or '9m'
     * @return array the prefix, the url var and the row number e.g. ['86', 'ek', '2'], the row number empty for a key of no row
     */
    static function split_ref_row(string $key): array
    {
        [$prefix, $var] = self::split_prefix($key);
        if ($prefix == self::PRE and str_starts_with($var, self::REF_ROW)) {
            $prefix .= self::REF_ROW;
            $var = substr($var, strlen(self::REF_ROW));
        }
        $row = '';
        if (str_ends_with($prefix, self::REF_ROW) or $prefix == self::TRIPLE_ROW) {
            $field = rtrim($var, self::ROW_DIGITS);
            $row = substr($var, strlen($field));
            $var = $field;
        }
        return [$prefix, $var, $row];
    }

    /**
     * the reference rows that add, change or delete a reference; the empty add row and the unchanged rows of an
     * edit form are dropped, so that only the real changes are confirmed and written
     *
     * @param array $url_array the url e.g. of the confirm page of a phrase change
     * @return array the reference rows that change a reference e.g. [1 => ['a' => 'u', 'l' => 279, 'ek' => 'Q71']]
     */
    static function ref_rows(array $url_array): array
    {
        $pre_rows = self::ref_row_pre_values($url_array);
        $result = [];
        foreach (self::ref_row_fields($url_array, self::REF_ROW) as $row => $fields) {
            if (self::is_ref_row_change($fields, $pre_rows[$row] ?? [])) {
                $result[$row] = $fields;
            }
        }
        return $result;
    }

    /**
     * @param array $fields the url vars of one reference row e.g. ['a' => 'u', 'l' => 279, 'ek' => 'Q71']
     * @param array $pre_fields the stored values of the row e.g. ['ek' => 'Q72'], empty if the url has none
     * @return bool true if the row adds, changes or deletes a reference, false e.g. for the empty add row of the edit view
     */
    private static function is_ref_row_change(array $fields, array $pre_fields): bool
    {
        $action = $fields[self::ACTION] ?? '';
        $result = in_array($action, self::REF_ROW_ACTIONS);
        if ($action == self::CRUD_CREATE) {
            // a reference cannot exist without external key, so an add row without one is the untouched add row
            $result = (($fields[self::EXTERNAL_KEY] ?? '') != '');
        } elseif ($action == self::CRUD_DELETE) {
            // only a stored reference can be deleted, so a delete without id is a removed add row e.g. a suggestion
            $result = (($fields[self::REF] ?? '') != '');
        } elseif ($action == self::CRUD_UPDATE and $pre_fields != []) {
            // the action and the id of the reference have no stored value
            $row_values = array_diff_key($fields, [self::ACTION => '', self::REF => '']);
            $result = (array_diff_assoc($row_values, $pre_fields) != []);
        }
        return $result;
    }

    /**
     * the triple rows that add a triple of the confirmed word e.g. "Hamburg" "is a" "city"
     *
     * @param array $url_array the url e.g. of the confirm page of a new word
     * @return array the triple rows that add a triple e.g. [1 => ['a' => 'c', 'b' => 2, 'pt' => 'city']]
     */
    static function triple_rows(array $url_array): array
    {
        $result = [];
        foreach (self::ref_row_fields($url_array, self::TRIPLE_ROW, self::TRIPLE_ROW_VARS) as $row => $fields) {
            // a triple cannot exist without its to phrase, so an add row without one is no change
            $is_add = (($fields[self::ACTION] ?? '') == self::CRUD_CREATE);
            if ($is_add and ($fields[self::PHRASE_TO] ?? '') != '') {
                $result[$row] = $fields;
            }
        }
        return $result;
    }

    /**
     * @param array $url_array the url e.g. of the confirm page of a phrase change
     * @return array the stored values of the changed or deleted references by row e.g. [1 => ['ek' => 'Q72']]
     */
    static function ref_row_pre_values(array $url_array): array
    {
        return self::ref_row_fields($url_array, self::PRE . self::REF_ROW);
    }

    /**
     * @param array $rows the reference rows e.g. [1 => ['a' => 'u', 'l' => 279, 'ek' => 'Q71']]
     * @param array $pre_rows the stored values of the rows e.g. [1 => ['ek' => 'Q72']]
     * @param string $row_prefix REF_ROW for reference rows or TRIPLE_ROW for triple rows, which have no stored values
     * @return array the url vars of the rows e.g. ['6a1' => 'u', '6l1' => 279, '6ek1' => 'Q71', '86ek1' => 'Q72']
     */
    static function ref_row_url_array(array $rows, array $pre_rows = [], string $row_prefix = self::REF_ROW): array
    {
        $result = [];
        foreach ($rows as $row => $fields) {
            foreach ($fields as $var => $val) {
                $result[$row_prefix . $var . $row] = $val;
            }
            foreach ($pre_rows[$row] ?? [] as $var => $val) {
                $result[self::PRE . $row_prefix . $var . $row] = $val;
            }
        }
        return $result;
    }

    /**
     * @param array $url_array the url with the reference rows
     * @param int $row the number of the row that has been written
     * @param string $row_prefix REF_ROW for a reference row or TRIPLE_ROW for a triple row
     * @return array the url without the vars and the stored values of this row
     */
    static function without_ref_row(array $url_array, int $row, string $row_prefix = self::REF_ROW): array
    {
        $result = [];
        foreach ($url_array as $key => $val) {
            [$prefix, , $key_row] = self::split_ref_row((string)$key);
            if (!str_ends_with($prefix, $row_prefix) or $key_row != (string)$row) {
                $result[$key] = $val;
            }
        }
        return $result;
    }

    /**
     * @param array $url_array the url with the reference rows
     * @param string $prefix the prefix of the row part e.g. REF_ROW, PRE . REF_ROW or TRIPLE_ROW
     * @param array $row_vars the url vars that a row of this part may name e.g. REF_ROW_VARS
     * @return array the fields of each row number that are listed in the row vars
     */
    private static function ref_row_fields(array $url_array, string $prefix, array $row_vars = self::REF_ROW_VARS): array
    {
        $result = [];
        foreach ($url_array as $key => $val) {
            [$key_prefix, $var, $row] = self::split_ref_row((string)$key);
            $is_row_var = ($key_prefix == $prefix and $row != '' and in_array($var, $row_vars));
            if ($is_row_var) {
                $result[(int)$row][$var] = $val;
            }
        }
        return $result;
    }

    /**
     * the url params of one url part: the params with the given prefix char, the prefix removed
     *
     * @param array $url_array the url e.g. ['m' => 3, '9m' => 90, '9id' => 1]
     * @param string $prefix the prefix char of the part e.g. self::BACK, or '' for the params without prefix
     * @return array the params of the part without the prefix e.g. ['m' => 90, 'id' => 1]
     */
    static function prefixed_vars(array $url_array, string $prefix): array
    {
        $result = [];
        foreach ($url_array as $key => $val) {
            [$key_prefix, $base_key] = self::split_prefix((string)$key);
            if ($key_prefix == $prefix) {
                $result[$base_key] = $val;
            }
        }
        return $result;
    }

    /**
     * the user process step that a user reaction action triggers
     *
     * @param string $action the user reaction action const e.g. self::ACTION_SAVE
     * @return string the matching process step const e.g. self::STEP_CONFIRM
     */
    static function action_step(string $action): string
    {
        return match ($action) {
            self::ACTION_SAVE,
            self::ACTION_FILL => self::STEP_CONFIRM,
            self::ACTION_CONFIRM,
            self::ACTION_CONFIRMED => self::STEP_CONFIRMED,
            self::ACTION_CANCEL => self::STEP_CANCEL,
            default => self::STEP_BASE // show, edit and back just navigate, they do not change the process step
        };
    }

    /**
     * the human-readable (long) url key for a standard (short) url key
     * the human key matches the json field name, so it can be translated like a json field
     *
     * @param string $std the standard short url key e.g. self::NAME ('k')
     * @return string the matching human url key e.g. self::NAME_HUMAN ('name'), or '' if none matches
     */
    static function std_to_human(string $std): string
    {
        $result = '';
        foreach (self::HUMAN_TO_STD as $entry) {
            if ($entry[1] == $std) {
                $result = $entry[0];
            }
        }
        return $result;
    }

    /**
     * the url var that selects the object of a view, which is the user to edit for the user views of
     * views::USER_TO_EDIT_MASKS_CODE_IDS, because the url var USER is always the logged-in user
     *
     * @param mixed $msk the id or the code id of the view e.g. views::USER_ADMIN_EDIT;
     *                   mixed, because it is user input that may also be an array e.g. from m[]=1
     * @return string e.g. USER_TO_EDIT for the admin user edit view or ID for all other views
     */
    static function id_var(mixed $msk): string
    {
        $result = self::ID;
        if (in_array(self::view_code_id($msk), views::USER_TO_EDIT_MASKS_CODE_IDS, true)) {
            $result = self::USER_TO_EDIT;
        }
        return $result;
    }

    /**
     * the view of a url before url_mapper::url_to_standard, which needs the view cache e.g. for the ip block
     *
     * @param array $url_array the url of a request in the standard, the human or the pod independent format
     * @return int|string the id or the code id of the view as the url names it, 0 if it names none or a list of views
     */
    static function view_of_url(array $url_array): int|string
    {
        $msk = $url_array[self::MASK_HUMAN] ?? $url_array[self::MASK_POD] ?? $url_array[self::MASK] ?? 0;
        return (is_int($msk) or is_string($msk)) ? $msk : 0;
    }

    /**
     * the code id of a view, by which each decision on a view is made, because the database id of a system view can
     * differ between the pods; only for the comparison with a code id, so an unknown view is never reported
     *
     * @param mixed $msk the id or the code id of a view as in id_var
     * @return string the code id of the view; an empty string for an id that is no system view or a list of views
     */
    static function view_code_id(mixed $msk): string
    {
        $result = '';
        if (is_numeric($msk)) {
            $result = self::view_code_ids()[(int)$msk] ?? '';
        } elseif (is_string($msk)) {
            $result = $msk;
        }
        return $result;
    }

    /**
     * @param string $code_id the code id of a system view e.g. views::WORD_EDIT
     * @return int the database id of the view on this pod, 0 if it is not known (yet)
     */
    static function view_id(string $code_id): int
    {
        return (int)array_search($code_id, self::view_code_ids(), true);
    }

    /**
     * @param mixed $msk the id or the code id of a view as in id_var
     * @return bool true if the views of this pod are not loaded, so that an id can be any view; false for an id without
     *              a code id if they are loaded, because it is the view of a user
     */
    static function is_view_unknown(mixed $msk): bool
    {
        return (is_numeric($msk) and (int)$msk != 0 and self::view_code_ids() == []);
    }

    /**
     * @return array the code id of each system view by its database id: from the frontend cache of the request or until
     *               it is loaded (e.g. for the ip block) from the types that the backend has loaded, else empty
     */
    private static function view_code_ids(): array
    {
        global $ui_sys;
        global $sys;
        $result = $ui_sys?->typ_lst_cache?->view_code_ids() ?? [];
        if ($result == []) {
            $result = $sys?->typ_lst?->view_code_ids() ?? [];
        }
        return $result;
    }

    /**
     * the object id of a url before url_mapper::url_to_standard has moved e.g. the user to edit to the id
     *
     * @param array $url_array the url of a request e.g. [MASK => views::USER, USER_TO_EDIT => 6]
     * @return int|string the id by the url var of the view (see id_var) or else by the id of an
     *                    old link e.g. 'm=99&id=6', 0 if the url names no object
     */
    static function object_id(array $url_array): int|string
    {
        $id_var = self::id_var($url_array[self::MASK] ?? 0);
        return $url_array[$id_var] ?? $url_array[self::ID] ?? 0;
    }

    /**
     * @param array $url_array the url of a request e.g. [DISPLAY_LIST_CSV => TRUE]
     * @return bool true if the value tables of the page should be downloaded as csv
     */
    static function is_csv_export(array $url_array): bool
    {
        return ($url_array[self::DISPLAY_LIST_CSV] ?? '') == self::TRUE;
    }

    /**
     * @param array $url_array the url of a request e.g. [EXPORT_FILE => TRUE] of the export button
     * @return bool true if the export of the selected phrases should be downloaded instead of showing the view
     */
    static function is_file_export(array $url_array): bool
    {
        return ($url_array[self::EXPORT_FILE] ?? '') == self::TRUE;
    }

    /**
     * @param array $url_array the url of a request e.g. [DISPLAY_LIST_UNMATCHED => TRUE]
     * @return bool true if a table with own columns should also show the values that fit none of them
     */
    static function show_unmatched(array $url_array): bool
    {
        return ($url_array[self::DISPLAY_LIST_UNMATCHED] ?? '') == self::TRUE;
    }

    /**
     * true if the page should show the variance behind each number (see DISPLAY_LIST_VARIANCE)
     *
     * @param array $url_array the url of a request e.g. [DISPLAY_LIST_VARIANCE => TRUE]
     * @param bool $default the result if the url does not say whether to show the variance
     * @return bool true if the url switches the variance on, false if it switches it off
     */
    static function show_variance(array $url_array, bool $default = false): bool
    {
        $result = $default;
        if (array_key_exists(self::DISPLAY_LIST_VARIANCE, $url_array)) {
            $result = ($url_array[self::DISPLAY_LIST_VARIANCE] == self::TRUE);
        }
        return $result;
    }

    /**
     * a copy of the given url / post array with every secret value (e.g. the unhashed password) masked,
     * so the array can be logged or shown without leaking a secret (see http/view.php)
     *
     * @param array $url_array the raw url / post array possibly carrying a secret
     * @return array a copy with every SECRET_VARS value replaced by SECRET_MASK
     */
    static function without_secrets(array $url_array): array
    {
        $result = $url_array;
        foreach (self::SECRET_VARS as $secret) {
            if (array_key_exists($secret, $result)) {
                $result[$secret] = self::SECRET_MASK;
            }
        }
        return $result;
    }

}
