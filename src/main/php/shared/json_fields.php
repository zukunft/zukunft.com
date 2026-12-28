<?php

/*

    shared/json_fields.php - list of json field names used for the api and im- and export
    ----------------------

    the json or yaml fields for the api, im- and export messages are in the shared api object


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

namespace Zukunft\ZukunftCom\main\php\shared;

class json_fields
{

    /*
     * shared - fields used for api and im- and export json messages
     */

    // message header
    const string POD = 'pod';
    // the version of the json format, not of the data, so it is matched against def::PRG_VERSION
    const string VERSION = 'version';
    // the version of the data in the file, raised by the author whenever the data changes,
    // so that a pod can tell whether it already has the newest data of another pod
    const string DATA_VERSION = 'data_version';
    const string TIMESTAMP = 'timestamp';
    const string SELECTION = 'selection';
    const string BODY = 'body';
    // the seconds per backend step of a slow api answer, which the frontend may use or ignore (see controller::with_time)
    const string API_TIME = 'api_time';
    // a status line of a slow api call before its answer: the step that runs and the seconds so far (see api_status)
    const string API_STATUS = 'api_status';
    const string API_STATUS_STEP = 'step';
    const string API_STATUS_SEC = 'sec';
    // only if an internal error has been logged: the log link per error and the answer as a json string
    // (see controller::json_with_internal_errors)
    const string INTERNAL_ERRORS = 'internal_errors';
    const string API_ANSWER = 'api_answer';
    // subarrays of the json url representation: the '7'-prefixed link vars (the link created with a new
    // object), the '8'-prefixed pre values (the db values when the edit view was opened) and the
    // '9'-prefixed back targets (where cancel / confirm return to)
    const string URL_PART_LINK = 'url_part_link';
    const string URL_ORIGINAL_DATA = 'url_part_original_data';
    const string URL_PART_BACK = 'url_part_back';
    // the references that the confirm of a phrase change writes too, by row number (see url_var::REF_ROW)
    const string URL_PART_REF_ROW = 'url_part_ref_row';
    // the triples that the confirm of a new word adds too, by row number (see url_var::TRIPLE_ROW)
    const string URL_PART_TRIPLE_ROW = 'url_part_triple_row';
    // the messages that should be shown to the user e.g. name already used. please use another name
    const string MSG = 'message';


    // the unique name of the object which is also a database index
    const string NAME = 'name';

    // a short description of concrete object used e.g. for the tooltip in the frontend
    const string DESCRIPTION = 'description';
    // an additional info of a value or result e.g. how a calc validation number has been derived
    const string NOTE = 'note';

    // the json field name for code id to select a single object
    // to link predefined functionality to a row e.g. to select a system view
    // e.g. to select a system view
    const string CODE_ID = 'code_id';

    // the json field name in the api json message which is supposed to contain
    // the database id (or in some cases still the code id) of an object type
    // e.g. for the word api message it contains the id of the phrase type
    // for link types use PREDICATE
    const string TYPE = 'type_id';
    // the json field name in the im- and export json message which is supposed to contain
    // the code id of an object type
    const string TYPE_CODE_ID = 'type_code_id';
    // the json field name in the im- and export json message which is supposed to contain
    // the name of an object type which is used if the object type has not yet a code id
    // or the type name has been changed by the user
    const string TYPE_NAME = 'type';

    // object lists
    const string PHRASES = 'phrases';

    // single objects
    const string REFERENCE = 'reference';

    // object specific fields
    const string NUMBER = 'number'; // a float number used for values and results
    const string OUTDATED = 'outdated'; // true for a result whose number is from before an input has been deleted
    const string TIME_VALUE = 'time_value'; // a date and time value or result
    const string TEXT_VALUE = 'text_value'; // a text value that should not be used for searching
    const string GEO_VALUE = 'geo_value'; // a geolocation value or result

    const string LAST_UPDATE = 'last_update';
    // the time of the last change of an external page e.g. of wikipedia, which only a refresh sends
    const string PAGE_TIME = 'page_time';

    // the code id of the view style of a view, component or component_link
    const string STYLE = 'style';

    // the field names used for the im- and export in the json or yaml format
    const string EX_FROM = 'from';
    const string EX_TO = 'to';
    const string EX_VERB = 'verb';

    // the external link of a source or a reference
    const string URL = 'url';

    // the digital object identifier of a source used to create the url to doi.org
    const string DOI = 'doi';

    // who has written, who has published and when has published a source
    // TODO Prio 2 save these fields in the database instead of dropping them after the import:
    //      the author and the publisher are phrases and the date is a time phrase, so the
    //      value of the field can be a text value (values_text) resp. a time value linked to
    //      the source by a system triple e.g. "<source> has author <author>", which also allows
    //      to select the sources of an author without adding a field to the source table
    const string AUTHOR = 'author';
    const string PUBLISHER = 'publisher';
    const string PUBLISH_DATE = 'date';

    // the pre-rendered html page of a cached view-only request
    const string HTML_PAGE = 'html_page';

    // the order number e.g. of the component within the view
    // is needed in the json because the json format does not support ordered lists by definition
    const string POSITION = 'position';

    // language
    const string WIKI_CODE = 'wikimedia_code';
    const string LOCAL_NAME = 'local_name';

    // language forms
    const string LANGUAGE = 'language_id';
    const string PLURAL = 'plural';
    const string NAME_PLURAL = 'name_plural';
    const string NAME_REVERSE = 'name_reverse';
    const string NAME_PLURAL_REVERSE = 'name_plural_reverse';

    // verbs
    const string REVERSE = 'reverse';
    const string REV_PLURAL = 'rev_plural';
    const string FRM_NAME = 'frm_name';
    const string USAGE = 'usage';
    const string IMPACT = 'impact';

    // user profiles
    const string RIGHT_LEVEL = 'right_level';

    // phrase types
    const string SCALE = 'scale';
    const string SYMBOL = 'symbol';

    // for a phrase: the list of phrases that are related to this phrase via a triple
    // (the phrase is the from or to of the triple, including the verb context);
    // populated by the backend when api_types::INCL_RELATED is set on the request;
    // each entry is a phrase wrapping a triple so the renderer can show the "other end"
    // word as the link text and the triple's detail view as the link target — e.g. for
    // the word "Zurich" the entries are the triples "city of Zurich", "canton of Zurich",
    // "Zurich Insurance" (their `to` words "city", "canton", "Company" are the link labels);
    // the number per verb is bounded by the related-per-verb config so the list stays compact
    const string PHRASES_RELATED = 'phrases_related';


    /*
     * api - fields used only for the api json messages
     */

    // json field names of the api json messages
    // which is supposed to be the same as the corresponding var of the api object
    // so that no additional mapping is needed
    // TODO Prio 2 check if api objects can be deprecated
    // and used in the backend to create the json for the frontend
    // and used in the frontend for the field selection
    const string ID = 'id'; // the unique database id used to save the changes

    // reference fields e.g. to link a phrase to an external reference
    const string PHRASE_ID = 'phrase_id';
    const string PHRASE = 'phrase'; // the phrase object as a sub array
    const string TERM_ID = 'term_id';
    const string TERM = 'term'; // the term object as a sub array
    const string SOURCE_ID = 'source_id';
    const string SOURCE = 'source'; // the source object as a sub array
    const string USER_ID = 'user_id';
    // the name of the user who owns the object (created it and defines the standard values);
    // only included for a page request (incl_related), so the default page can show the owner
    const string OWNER = 'owner';
    //const string GROUP_ID = 'group_id';
    const string FORMULA_ID = 'formula_id';
    const string FORMULA = 'formula'; // the formula object as a sub array

    // for link api objects the id of the preloaded link type
    // for the type of one object that is not a link use TYPE
    const string PREDICATE_ID = 'predicate_id';
    const string PREDICATE = 'predicate'; // the link type code id
    const string FROM = 'from_id';
    const string FROM_PHRASE = 'from_phrase';
    const string TO = 'to_id';
    const string TO_PHRASE = 'to_phrase';
    const string VERB = 'verb_id';
    const string WEIGHT = 'weight';
    // the id of a formula with a boolean result; the triple is only used if the result is true
    const string CONDITION_ID = 'condition_id';
    // the condition formula object, added for a page request so that the frontend can link it
    const string CONDITION = 'condition';

    // the parent object with detail fields used e.g. for the parent view of view relations
    const string PARENT = 'parent';
    // the parent id used e.g. for the parent view of view relations
    const string PARENT_ID = 'parent_id';

    // the child object with detail fields used e.g. for the child view of view relations
    const string CHILD = 'child';

    // a node of the system configuration tree (api config part "tree"): the unit of its value
    // e.g. "sec" for "start delay: {sec: 1}" and the keys below it in the order of config.yaml
    const string CONFIG_UNIT = 'unit';
    const string CONFIG_CHILDREN = 'children';
    // the value of a setting in config.yaml, sent only if the database value differs or is missing
    const string CONFIG_FILE_VALUE = 'file_value';
    // true for a text setting, which the settings page changes with a text input
    const string CONFIG_IS_TEXT = 'is_text';
    // the phrase ids of a text setting without a database value, with which its first save adds the value
    const string CONFIG_PHRASE_IDS = 'phrase_ids';

    // the child id used e.g. for the child view of view relations
    const string CHILD_ID = 'child_id';


    const string USR_TEXT = 'user_text'; // the formula expression in the user readable format
    const string SHARE = 'share'; // the field name used for the JSON im- and export
    const string PROTECTION = 'protection'; // the field name used for the JSON im- and export
    const string EXCLUDED = 'excluded'; // true if the object has been excluded by the user

    // fields for external ref
    const string EXTERNAL_KEY = 'external_key'; // the unique key of the reference

    // object specific fields
    const string IS_STD = 'is_std'; // flag if a value or result is user-specific or the default value for all users
    const string SET_DEFAULT = 'set_default'; // true if an admin saves a value as the default of all users and not as the own overwrite
    const string USER_TEXT = 'user_text'; // the formula expression in a human-readable format
    const string REF_TEXT = 'ref_text'; // the formula expression in a database reference format
    const string LATEX = 'latex'; // the formula in latex format
    const string LATEX_TERMS = 'latex_terms'; // the terms used in the formula, to link each \text{} token of the latex and each name of the expression
    const string EXPRESSION_PARTS = 'expression_parts'; // the right side of the formula of a result as texts and the figures used for the calculation
    const string NEED_ALL_VAL = 'need_all_val'; // calculate and save the result only if all used values are not null
    const string FORMULA_NAME_PHRASE = 'name_phrase'; // the phrase object for the formula name
    const string FORMULA_NAME = 'formula'; // the name of the formula for im- and export
    const string NAME_IN_FORMULA = 'name_in_formula'; // the name of the verb if used in formulas

    // batch job fields
    const string TIME_REQUEST = 'request_time'; // e.g. the timestamp when a batch job has been requested
    const string PRIORITY = 'priority'; // of the batch job and the api name of the order_nbr db field of the links
    const string TIME_START = 'start_time'; // e.g. the timestamp of a log entry
    const string TIME_UPDATE = 'update_time'; // e.g. the timestamp of the last system error update
    const string TIME_END = 'end_time'; // e.g. the timestamp of a log entry
    const string MILLISECONDS = 'milliseconds'; // e.g. the execution time of a request
    // the summed user log sessions of one user e.g. for the users with the most server time on the admin dashboard
    const string REQUESTS = 'requests'; // the number of api requests
    const string UPDATES = 'updates'; // the number of api requests that have changed data
    const string REQUEST_MS = 'request_ms'; // the milliseconds of all api requests
    const string UPDATE_MS = 'update_ms'; // the milliseconds of the api requests that have changed data
    const string STATUS = 'status'; // name or code id of the user or job status and also used for the sys log
    const string STATUS_ID = 'status_id'; // database id of the user or job status and also used for the sys log

    // database cache job fields
    const string CACHE_DATA = 'data'; // the json text of the cache with all the cached values

    // change log fields
    const string TIME = 'time'; // e.g. the timestamp of a log entry
    const string TEXT = 'text'; // the description of the change as a fixed text

    // system log fields
    const string TRACE = 'trace'; // what has lead to the issue
    const string FUNCTION_ID = 'function_id'; // id of a code part that has caused an issue
    const string SOLVER = 'solver'; // the developer which wants to fix the problem
    const string SOLVER_NAME = 'solver_name'; // the name of the developer which wants to fix the problem

    // the database id e.g. of a component_link
    const string LINK_ID = 'link_id';

    // the phrase to select the row name of a view component
    const string PHRASE_ROW = 'word_row';
    // the phrase to select the column name of a view component
    const string PHRASE_COL = 'word_col';
    const string PHRASE_COL_SUB = 'word_col_sub';
    const string LINK_TYPE = 'link_type';
    // the component that a component links to and the type of that link
    const string LINKED_COMPONENT = 'linked_component';
    const string COMPONENT_LINK_TYPE = 'component_link_type';

    // the position rules for a component relative to the previous component
    const string POS_TYPE = 'position_type';

    // id the select a predefined text for the user that is translated into the user interface language
    const string UI_MSG_CODE_ID = 'ui_msg_code_id';
    // id the select a second predefined text for the user that is translated into the user interface language e.g. after the number that is shown
    const string UI_MSG_CODE_ID_VARS = 'ui_msg_code_id_vars';
    // id the select a predefined text for the user in case of a special value that is translated into the user interface language e.g. if the number is zero
    const string UI_MSG_CODE_ID_EXCEPTION = 'ui_msg_code_id_exception';
    // the value of the system var the select the exception message; the value is selected by the placeholder in the ui_msg_code_id_vars text
    const string UI_MSG_CODE_VAL_EXCEPTION = 'ui_msg_value_exception';

    // phrase api specific fields
    // the json field name in the api json message to identify if the term is a word, triple, verb or formula
    const string OBJECT_CLASS = 'class';

    // the json field name in the api json message to identify if the
    // phrase, term or figure is a word, triple, verb, formula, value or result
    // to allow renaming the class in backend and frontend without changing the api
    const string CLASS_WORD = 'word';
    const string CLASS_TRIPLE = 'triple';
    const string CLASS_VERB = 'verb';
    const string CLASS_FORMULA = 'formula';
    const string CLASS_VALUE = 'value';
    const string CLASS_RESULT = 'result';

    // activate to handle differences between the api class name and the code class name
    //const string CLASS_PHRASE_TYPE = 'phrase_type';
    //const string CLASS_LOG_STATUS = 'sys_log_status';

    // view to component link
    //const string POS_TYPE_CMP = 'pos_type';

    // change log
    const string USR = 'usr';
    const string ACTION_ID = 'action_id';
    const string TABLE_ID = 'table_id';
    const string FIELD_ID = 'field_id';
    const string ROW_ID = 'row_id';
    // the name of the changed object (the row_id resolved to e.g. the word name), so that a change
    // log that lists the changes of more than one object can name the changed object
    const string ROW_NAME = 'row_name';
    const string CHANGE_TIME = 'change_time';
    const string OLD_VALUE = 'old_value';
    const string OLD_ID = 'old_id';
    const string NEW_VALUE = 'new_value';
    const string NEW_ID = 'new_id';
    const string STD_VALUE = 'std_value';
    const string STD_ID = 'std_id';
    // the value that each other user has set for the changed field, keyed by the user name, so that
    // a change log that lists the changes of one user can show them beside the change
    const string OTHER_VALUES = 'other_values';

    // the fields that the requesting user has overwritten in the user sandbox (overlay) table
    // e.g. user_words, each with the db field name, the user value and the standard value,
    // used by the 'my' tab of the object page
    const string USER_OVERWRITES = 'user_overwrites';
    const string FIELD = 'field';
    const string USR_VALUE = 'usr_value';
    // the shared overwrites of other users with the name of the overwriting user (USER_NAME),
    // used by the 'others' tab of the object page
    const string OTHER_OVERWRITES = 'other_overwrites';
    // true if the requesting user has an own version of the object after the update put,
    // false if the user sees the shared row e.g. also after an undo that removes the own version
    const string USER_OVERWRITE = 'user_overwrite';
    // the warnings of a save that has been done, e.g. an object of the update put that is not changed
    const string WARNINGS = 'warnings';

    // to review
    const string ACTION = 'action';
    const string USER_NAME = 'user';
    const string JOB_PARAMETER = 'job_parameter';


    /*
     * api type list
     */

    //const string TYPE_LISTS = 'type_lists';
    const string LIST_USER_PROFILES = 'user_profiles';
    const string LIST_USER_TYPES = 'user_types';
    const string LIST_USER_STATUUS = 'user_statuum';
    const string LIST_PHRASE_TYPES = 'phrase_types';
    const string LIST_FORMULA_TYPES = 'formula_types';
    const string LIST_FORMULA_LINK_TYPES = 'formula_link_types';
    const string LIST_ELEMENTS = 'elements';
    const string LIST_ELEMENT_TYPES = 'element_types';
    const string LIST_VIEW_TYPES = 'view_types';
    const string LIST_VIEW_STYLES = 'view_styles';
    const string LIST_VIEW_LINK_TYPES = 'view_link_types';
    const string LIST_VIEW_RELATION_TYPES = 'view_relation_types';
    const string LIST_COMPONENT_TYPES = 'component_types';
    const string LIST_COMPONENT_LINK_TYPES = 'component_link_types';
    const string LIST_COMPONENT_POSITION_TYPES = 'position_types';
    const string LIST_REF_TYPES = 'ref_types';
    const string LIST_SOURCE_TYPES = 'source_types';
    const string LIST_SHARE_TYPES = 'share_types';
    const string LIST_PROTECTION_TYPES = 'protection_types';
    const string LIST_LANGUAGES = 'languages';
    const string LIST_LANGUAGE_FORMS = 'language_forms';
    const string LIST_SYS_LOG_FUNCTIONS = 'sys_log_functions';
    const string LIST_SYS_LOG_LEVELS = 'sys_log_levels';
    const string LIST_SYS_LOG_STATUUS = 'sys_log_statuum';
    const string LIST_JOB_STATUUS = 'job_statuum';
    const string LIST_JOB_TYPES = 'job_types';
    const string LIST_DB_CACHE_STATUUS = 'db_cache_statuum';
    const string LIST_DB_CACHE_TYPES = 'db_cache_types';
    const string LIST_CHANGE_LOG_ACTIONS = 'change_action_list';
    const string LIST_CHANGE_LOG_TABLES = 'change_table_list';
    const string LIST_CHANGE_LOG_FIELDS = 'change_field_list';
    const string LIST_VERBS = 'verbs';
    const string LIST_SYSTEM_VIEWS = 'system_views';
    // the phrases that the frontend needs on every page e.g. the symbol triples (see verbs::PRELOAD_VERBS)
    const string LIST_SYSTEM_PHRASES = 'system_phrases';
    // the formulas that convert a measure unit of the system phrases e.g. "kg" = "tonne" * 1000
    const string LIST_SYSTEM_FORMULAS = 'system_formulas';

    /*
     * im- and export - fields used only for the im- and export json messages
     */


    // name of the view to show a word, triple or formula
    const string VIEW_ID = 'view_id';
    const string VIEW = 'view'; // the view as a sub array
    // list of views
    const string VIEWS = 'views';
    // the views assigned to a word by the import e.g. "Mathematical constant" to "Pi", which the edit menu of the navbar offers
    const string VIEWS_ASSIGNED = 'views_assigned';
    // list of view relations e.g. the table editor of the table view
    const string VIEW_RELATIONS = 'view_relations';
    // the view id of the editor of a view, which the edit menu of the navbar offers
    const string EDITOR_ID = 'editor_id';
    // list of terms e.g. the terms that use a view
    const string TERMS = 'terms';

    // name of the component that is part of a view
    const string COMPONENT_ID = 'component_id';
    const string COMPONENT = 'component'; // the component as a sub array
    const string COMPONENTS = 'components';

    // a list of users
    const string USERS = 'users';

    const string VALUE_LIST = 'value-list';
    const string CALC_VALIDATION = 'calc-validation';
    const string VIEW_VALIDATION = 'view-validation';
    const string IP_BLACKLIST = 'ip-blacklist';


    // the name of the value source
    const string SOURCE_NAME = 'source';

    // the preview of an import e.g. from wikidata (see cfg/import/import_wikidata_preview.php):
    // the names of the new words and triples, the new values, the values that are already in line,
    // the values with another number with their old number and the word that keeps them apart,
    // the claims that are not imported and the import json that the confirm writes
    const string PREVIEW_WORDS_NEW = 'words_new';
    const string PREVIEW_TRIPLES_NEW = 'triples_new';
    const string PREVIEW_VALUES_NEW = 'values_new';
    const string PREVIEW_VALUES_SAME = 'values_same';
    const string PREVIEW_VALUES_CONFLICT = 'values_conflict';
    const string PREVIEW_NUMBER_OLD = 'number_old';
    const string PREVIEW_CONFLICT_WORD = 'conflict_word';
    const string PREVIEW_IMPORT_VALUE = 'import_value';
    const string PREVIEW_PROBLEMS = 'problems';
    const string PREVIEW_IMPORT = 'import_json';

    // to assign e.g. words, triples or formulas to a view
    const string ASSIGNED = 'assigned';

    // for the user object
    const string IP_ADDR = 'ip_address';
    const string EMAIL = 'email';
    const string FIRST_NAME = 'first_name';
    const string LAST_NAME = 'last_name';
    const string PROFILE = 'profile';
    const string PROFILE_ID = 'profile_id';
    const string ACTIVATION_KEY = 'activation_key';
    const string ACTIVATION_TIMEOUT = 'activation_timeout';
    const string DB_NOW = 'db_now';
    const string LAST_LOGIN = 'last_login';
    const string LAST_LOGOFF = 'last_logoff';
    const string CREATED = 'created';
    // true if the user has changed any data, so the pages cannot be served from the standard page cache
    const string USES_SANDBOX = 'uses_sandbox';

    const string PHRASE_VALUES = 'phrase-values';
    const string SOURCES = 'sources';
    const string GROUPS = 'groups';
    const string REFERENCES = 'references';
    // the names of the 'is a' concepts that conceptnet knows for a new word e.g. "city" for Hamburg
    const string SUGGESTED_PARENTS = 'suggested_parents';
    // the translated steps of the suggestions for a new word, because an ok api answer sends no info message
    const string SUGGEST_STEPS = 'suggest_steps';
    // the alpha key to select the internal phrase (or later the term)
    const string REF_INTERN = 'phrase';
    // the external unique key for this reference
    const string REF_EXTERN = 'name';


    // the phrase to select the row name of a view component
    const string ROW = 'row';
    const string COLUMN = 'column';
    const string COLUMN2 = 'column2';

    // list of references e.g. of words
    const string REFS = 'refs';

    // for value lists
    const string VALUES = 'values';

    // the recent change log entries of an object e.g. shown on the default word page
    const string CHANGES = 'changes';

    // a list of the word names without further parameters
    const string WORD_LIST = 'word-list';


    // for formulas
    const string EXPRESSION = 'expression';
    const string RESULT = 'result'; // the expected result of a check formula e.g. of the XBRL summation-item validation
    const string ASSIGNED_WORD = 'assigned_word';
    const string FORMULAS = 'formulas';
    const string PARENT_FORMULAS = 'parent_formulas'; // formulas of the ancestor phrases, grouped per ancestor
    const string RESULTS = 'results';
    // true if a value or result list answer has filled its page, so that the next page has to be asked for
    const string NEXT_PAGE = 'next_page';
    const string FORMULA_LINKS = 'formula_links';
    // TODO Prio 2 cleanup and use fields with *_id only for API messages and move const to this section
    //             use phrase_type (without id) for im- and export where the name is used
    //             if e.g. phrase_type (without id) is used in an API message all type vars are included
    const string PHRASE_TYPE = 'phrase_type';
    const string PHRASE_TYPE_ID = 'phrase_type_id';


    // for results
    const string WORDS = 'words';
    const string VERBS = 'verbs';
    const string TRIPLES = 'triples';
    // the objects that an update put message deletes resp. excludes for the user, by class and id
    const string DELETE = 'delete';

    // for ip ranges
    const string IP_FROM = 'ip_from';
    const string IP_TO = 'ip_to';
    const string REASON = 'reason';
    const string IS_ACTIVE = 'is_active';

    // list of phrases
    // for results to select the input values
    // and for value lists to reduce the number of phrase for each value
    // also used to select the phrases used to filter the values for calculating this result
    const string CONTEXT = 'context';

    // for user messages
    const string USER_MESSAGES = 'message_id_list';
    const string USER_MESSAGES_WITH_VARS = 'message_id_list_with_vars';
    const string USER_MESSAGES_STATUS = 'message_status';
    const string USER = 'user';

    // the texts of a named object in other languages, keyed by the language code_id e.g. "de"
    // (docs/llm/json_structure.md "Translations")
    const string TRANSLATIONS = 'translations';

    // list of json fields that are used for the api message to the frontend
    // but that are never used for the api message to the backend
    // impact is not part of the unidirectional fields
    // because it could potential be overwritten by and admin user
    const array UNIDIRECTIONAL = [
        self::REF_TEXT,
        self::USAGE,
    ];

    // map a json field name to the matching database field code id (change_fields.csv)
    // so the json field translation can reuse the database field translation
    // most json field names are identical to the database field code id and need no entry here;
    // only json fields that use a different name for the same database field are listed
    const array JSON_TO_DB_FIELD = [
        self::EX_VERB => self::VERB,
        self::USR => self::USER_ID,
        self::USER_NAME => self::USER_ID,
        self::TYPE_NAME => self::TYPE,
    ];

    /**
     * map a json field name to the database field code id used for the translation
     * defaults to the json field name itself because most json fields share the db field code id;
     * only the renamed fields in JSON_TO_DB_FIELD return a different code id
     *
     * @param string $json_field the json field name as defined by the consts of this class
     * @return string the database field code id (change_fields.csv) to translate the json field
     */
    static function json_field_to_db_field(string $json_field): string
    {
        return self::JSON_TO_DB_FIELD[$json_field] ?? $json_field;
    }

}
