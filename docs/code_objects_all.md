# Objects

## Object structure

the object structure is:

```
├── application - $app - the main backend application object to start and stop the $app
├── component_db - a single display object like a headline or a table
├── position - the position of a data_object within a sheet
├── position_list - a list of positions of a data object within a sheet
├── def - general system definitions
├── files - resource file names used in the backend
├── paths - set the path const for the backend php scripts
├── xbrl - the XBRL format vocabulary used to convert an XBRL fileset to a zukunft.com import
├── db_check - test if the database exists and start the creation or upgrade process
├── sql - all sql language const used in all database dialects
├── sql_creator - create sql statements for different database dialects
├── sql_db - the SQL database link and abstraction layer
├── sql_field - to combine a sql field name with a value and a sql column type
├── sql_field_list - a list of sql parameter fields
├── sql_par - combine the query name, the sql statement and the parameters in one object
├── sql_par_field - $fld - combine a sql parameter field name with the value and the parameter type
├── sql_par_field_list - a list of sql parameter fields
├── sql_par_list - a list of sql parameters and calls
├── sql_pg - Postgres SQL elements and const used
├── sql_sync_sequences - check and fix the sql sequences in all database dialects
├── sql_type_list - a list of parameters to define which sql statement should be created
├── sql_where - structure for one where parameter for a sql statement
├── sql_where_list - list to create the sql where condition
├── element_db - the database const for the element table
├── export - create an object to export data - the object can be converted to a json, yaml or XML message
├── export_type_list - a list of parameters to configure the export message
├── phrase_data - $phd - all data of one phrase in the import format with the database ids
├── xml_serializer - turning an array or object into XML using PHP
├── fig_ids - $ids - helper class for figure id lists
├── formula_cache - $frm_cac - what a value update job reads of the formulas once for all results of its chain
├── formula_db - the database const for formula tables
├── group_db - the database const for group tables
├── group_id_list - functions for a list of group ids
├── id
│   ├── group_id - e.g. to create a group_id based on a phrase list
│   └── result_id - e.g. to create a id based on a mix of source, result or both phrases and the formula id
├── config_tree - $cft - the read only tree of the system configuration in config.yaml
├── data_object - a header object for all data objects e.g. phrase_list, values, formulas
├── db_cache_db - the database const for the database cache tables
├── db_object_no_id
│   └── value_ts_data - for a single time series value data entry
├── id_list - a base object for a list of database IDs
├── object_mapper - $map - a library class to collect the backend object mappings
├── server_guard - enforce the tls, session and file based IP / user whitelist guards
├── startup_config - $cfg_sta - the configuration of the start page read directly from the database
├── system_object - $sys - a header object for the system data cache and execution time tracking
├── type_lists - helper class to combine all preloaded types in one class for the API
├── convert_csv - $fmt_conv - convert a csv to a zukunft.com import by the phrases of its format
├── convert_wikipedia_table - convert a wikipedia table to a
├── import - $imp - import data - take a object from a json, yaml or XML message and trigger the object saves
├── import_convert_xbrl - convert an XBRL fileset to a zukunft.com import
├── import_file
│   └── import_v002_file - $ivn - import a data json of zukunft.com 0.0.2 with the names of 0.0.3
├── import_v002_files - $ivf - the names of the json files of the one-time import of zukunft.com 0.0.2
├── import_wikidata - retrieve and capture wikidata entity data
├── import_wikidata_preview - what the wikidata import of a phrase would add to this pod
├── json_key_scan - $jks - find the keys that are used twice in one object of a raw json text
├── known_phrases - $knw - the words and triples of the main data that a converter uses as they are
├── update_put - $upd - save the changes of an update put message with the database ids
├── translation - $trl - the texts of a named object in one other language
├── translation_list - $trl_lst - the texts of a named object in the other languages
├── change_table_field - helper class to create the database view with the log table and field name
├── text_log - object to handle standard io logging
├── phr_ids - helper class for phrase id lists
├── trm_ids - helper class for term id lists
├── qlever - import of qlever nt and tsv files
├── ref_db - the database const for reference tables
├── ref_link_conceptnet - read the 'is a' concepts of a name from conceptnet
├── ref_link_wikidata - link for the reference type wikidata
├── ref_link_wikipedia - take over the description of a phrase from wikipedia
├── source_db - the database const for source tables
├── result_db - the database const for triple tables
├── sandbox_related - the related data of a sandbox object for its page tabs
├── sandbox_translation - the translations of a sandbox object
├── user_service
│   └── xml - to im- and export xml files
├── access_log - $acc_log - count the requests per hour in the access log of the web server
├── ip_range_db - the database const for ip_range tables
├── job_cache_refresh implements job_exe - $job_refresh - the proactive cache refresh sweep backend job
├── job_db - the database const for job tables
├── job_db_cleanup implements job_exe - $job_clean - the database cleanup backend job
├── job_runner - $job_run - execute the pending non-interactive backend jobs
├── log - the simple log interface object
├── pod_numbers - $pod_num - the numbers of the pod that the admin should know
├── sys_log_db - the database const for the system log table
├── system_time_list - $sys_tim_lst - a list of system error objects
├── user_list - a list of users
├── user_log_sum - $usr_log_sum - the summed user log sessions of one user e.g. of the last days
├── user_log_sum_list - $usr_log_sum_lst - the users that have used most server time in the last days
├── value_db - the database const for value tables
├── value_obj - $val - just to select the best fitting class for a value
├── verb_db - the database const for predicate/verb tables
├── view_db - the database const for view tables
├── view_relation_db - the database const for view relation tables
├── triple_db - the database const for triple tables
├── word_db - the database const for word tables
├── word_rdf - the mapping to the RDF format
├── apiShared - constants used for the backend to frontend api of zukunft.com
├── arithmeticShared - calculate a text with numbers, the four basic operations, the power, brackets and the math functions
├── expressionShared - common parts of the formula expressing handling used in front- and backend
├── phrase_kindsShared - the kinds of the phrases of a number for a list function
├── prior_operandShared - the operand of a formula that reads the number of the previous row
├── charsShared - const symbols used for the formula expressions
├── componentsShared - all component code id used in the code and some with name, id and comment used by the system
├── defShared - general system definitions used in frontend and backend
├── component_fieldsShared - the component fields used database, back and frontend
├── fieldsShared - general field names used for the database, back- and frontend
├── formula_fieldsShared - the formula fields used database, back and frontend
├── group_fieldsShared - the group fields used database, back and frontend
├── phrase_fieldsShared - the phrase fields used database, back and frontend
├── ref_fieldsShared - the reference fields used database, back and frontend
├── result_fieldsShared - the result fields used database, back and frontend
├── source_fieldsShared - the source fields used database, back and frontend
├── triple_fieldsShared - the triple fields used database, back and frontend
├── value_fieldsShared - the value fields used database, back and frontend
├── view_fieldsShared - the view fields used database, back and frontend
├── word_fieldsShared - the word fields used database, back and frontend
├── filesShared - resource file names used in backend and frontend
├── formulasShared - predefined formulas used in the backend and frontend as code id
├── groupsShared - phrase group or value names used by the system for testing
├── impactsShared - fixed impact values for system testing
├── ip_rangesShared - ip ranges used for system testing
├── refsShared - references used by the system for testing
├── rest_ctrlShared - constants used for the backend to frontend api of zukunft.com
├── resultsShared - results used by the system for testing only in the backend
├── sourcesShared - sources used by the system for testing
├── triplesShared - predefined triples used in the backend and frontend as code id
├── usersShared - users used by the system
├── valuesShared - values used by the system for testing
├── viewsShared - system views with name and id
├── wordsShared - predefined words used in the backend and frontend as code id
├── group_id_urlShared - the sign chars of a group id and its form in a url
├── CombineObjectShared
│   ├── combine_object
│   │   ├── figure - $fig - combine object for value and result
│   │   └── combine_named
│   │       ├── phrase - $phr - either a word or a triple
│   │       └── term - $trm - either a word, verb, triple or formula
│   └── combine_objectUi
│       └── combine_namedUi
│           ├── figureUi - $fig - to create the html code to display a value or result
│           ├── phraseUi - $phr - to create the html code to display a word or triple
│           └── termUi - $trm - to create the html code to display a word, triple, verb or formula
├── ConfigShared - const fallback configuration settings
├── IdObjectShared
│   └── db_object
│       └── db_object_seq_id
│           ├── group_link - only for fast selection of the phrase group assigned to one triple
│           ├── db_cache_page - the cached html pages of view-only requests keyed by the url
│           ├── db_id_object_non_sandbox
│           │   └── user - $usr - a person who uses zukunft.com
│           ├── db_object_seq_id_user
│           │   ├── element - $elm - either a word, triple, verb or formula with a link to a formula
│           │   ├── db_cache - the database based cached e.g. for faster system configuration loading
│           │   ├── change_log
│           │   │   ├── change
│           │   │   │   ├── changes_big - log group changes for values with more than 16 phrases
│           │   │   │   └── changes_norm - log group changes for values with up to 16 phrases
│           │   │   ├── change_link - object to save updates of references (links) by the user in the database in a format, so that it can fast be displayed to the user
│           │   │   └── change_value
│           │   │       ├── change_value_geo
│           │   │       │   ├── change_values_geo_big - log object for changes of values with a big group id
│           │   │       │   ├── change_values_geo_norm - log object for changes of values with a standard group id
│           │   │       │   └── change_values_geo_prime - log object for changes of values with a prime group id
│           │   │       ├── change_value_text
│           │   │       │   ├── change_values_text_big - log object for changes of values with a big group id
│           │   │       │   ├── change_values_text_norm - log object for changes of values with a standard group id
│           │   │       │   └── change_values_text_prime - log object for changes of values with a prime group id
│           │   │       ├── change_value_time
│           │   │       │   ├── change_values_time_big - log object for changes of values with a big group id
│           │   │       │   ├── change_values_time_norm - log object for changes of values with a standard group id
│           │   │       │   └── change_values_time_prime - log object for changes of values with a prime group id
│           │   │       ├── change_values_big - log object for changes of values with a big group id
│           │   │       ├── change_values_norm - log object for changes of values with a standard group id
│           │   │       └── change_values_prime - log object for changes of values with a prime group id
│           │   ├── sandbox
│           │   │   ├── sandbox_link
│           │   │   │   ├── component_link - link a single display component to a view
│           │   │   │   ├── formula_link - link a formula to a word
│           │   │   │   ├── ref - $ref - a link between a phrase and another system such as wikidata
│           │   │   │   ├── sandbox_link_named
│           │   │   │   │   └── triple - $trp - the object that links two words (an RDF triple)
│           │   │   │   ├── sandbox_predicated_link - adding the type field to the user sandbox link superclass
│           │   │   │   ├── term_view - to define the view for a word, triple, verb or formula
│           │   │   │   └── view_relation - $mrl - to define the relation between two views e.g. to have a parent view where the child view have additional components
│           │   │   └── sandbox_named
│           │   │       └── sandbox_typed
│           │   │           └── sandbox_code_id
│           │   │               ├── component - $cmp - a single display object like a headline or a table
│           │   │               ├── formula_map
│           │   │               │   └── formula - $frm - the main formula object for calculation
│           │   │               ├── source - $src - the source object to define a source for values
│           │   │               ├── view - $msk - the main display object
│           │   │               └── word - $wrd - the main word object
│           │   └── job - $job - object to combine all parameters for one calculation or cleanup request
│           ├── type_object
│           │   ├── component_link_type - db based ENUM of the component view link types
│           │   ├── component_type - db based ENUM of the component types
│           │   ├── position_type - db based ENUM of the view component position types
│           │   ├── view_style - db based ENUM of the view and component display styles e.g. the width
│           │   ├── element_type - to assign coded functionality to a formula element
│           │   ├── formula_link_type - the formula link type object with the ENUM values for hardcoded formulas
│           │   ├── formula_type - the formula type object with the ENUM values for hardcoded formulas
│           │   ├── db_cache_status - a predefined database cache status e.g. dirty, updating or outdated
│           │   ├── db_cache_type - a predefined database cache type e.g. system config or user config
│           │   ├── language - $lan - to define a language for the user interface
│           │   ├── language_form - to define a language form e.g. plural
│           │   ├── change_action - the change type done by a user
│           │   ├── change_field - the field where a user has done a change including deprecated field names
│           │   ├── change_table - $tbl - the table where a user has done a change including deprecated table names
│           │   ├── phrase_table_status - the status of a phrase table
│           │   ├── phrase_type - the phrase type object for the frontend API
│           │   ├── ref_type - the base object for links between a phrase and another system such as wikidata
│           │   ├── source_type - the base object for external source type such as pubmed
│           │   ├── protection_type - to define if and how an object can changed
│           │   ├── share_type - to define if an object can be shared between the users
│           │   ├── job_status - predefined status of batch task as a database table e.g. so that admin can change the description
│           │   ├── job_type - a predefined batch task that can be triggered by a user action or a scheduler
│           │   ├── pod - $pod - the technical details of the mash network pods
│           │   ├── pod_status - the status of a pod
│           │   ├── pod_type - to assign predefined code to a some pods
│           │   ├── sys_log_function - to group the system log entries by function
│           │   ├── sys_log_level - to link coded functionality to a system log status
│           │   ├── sys_log_status - to link coded functionality to a system log status
│           │   ├── user_official_type - the superclass for word, formula and view types
│           │   ├── user_profile - a database based enum for the user profiles
│           │   ├── user_status - to reduce short-term the internal permissions for a user without changing the profile
│           │   ├── user_type - the user thrust level base on external sources
│           │   ├── verb - $vrb - predicate object to link two words
│           │   ├── view_link_type - to define the behaviour of the link between a term and a view
│           │   ├── view_relation_type - to define the relation between two views
│           │   ├── view_type - db based ENUM of the view types
│           │   └── system_time_typeShared - the areas of execution times
│           ├── phrase_table - remember which phrases are stored in which table and pod
│           ├── ip_range - a base object for a list of database IDs
│           ├── job_time - to scheduled a job with predefined parameters
│           ├── session - $ses - to control the user frontend sessions
│           ├── sys_log - $slg - object to handle a system errors
│           ├── system_time - $sys_tim - object to log and optimize the execution times of the system
│           ├── user_db - a person who uses zukunft.com
│           └── user_log - $usr_log - one session of a user with the number and the time of the api requests
├── ListOfShared
│   ├── value_type_list - a list of value types e.g. to create the query extension
│   └── ListOfIdObjectsShared
│       ├── list_db_read
│       │   ├── change_log_link_list - a list of the link changes done by the users e.g. to show the link history of a word
│       │   ├── change_log_list - read the changes from the database and forward them to the API
│       │   ├── list_db_write
│       │   │   ├── element_group - a group of formula elements that, in combination, return a value or a list of values
│       │   │   ├── sandbox_list
│       │   │   │   ├── element_group_list - simply a list of formula element groups to place the name function
│       │   │   │   ├── element_list - a list of formula elements to place the name function
│       │   │   │   ├── figure_list - a list of figures, so either a value of a formula result object
│       │   │   │   ├── ref_list - al list of ref objects
│       │   │   │   ├── sandbox_link_list
│       │   │   │   │   ├── component_link_list - a list of links between a view and a component
│       │   │   │   │   ├── formula_link_list - a list of formula word links
│       │   │   │   │   ├── term_view_list - a list of assignments from terms to views
│       │   │   │   │   └── view_relation_list - a list of view to view relations
│       │   │   │   ├── sandbox_list_named
│       │   │   │   │   ├── component_list - list of predefined system components
│       │   │   │   │   ├── formula_list - a simple list of formulas
│       │   │   │   │   ├── group_list - a list of word and triple groups
│       │   │   │   │   ├── phrase_list - a list of phrase (word or triple) objects
│       │   │   │   │   ├── term_list - a list of word, triple, verb or formula objects
│       │   │   │   │   ├── source_list - al list of source objects
│       │   │   │   │   ├── view_list - list of predefined system views
│       │   │   │   │   ├── triple_list - a list of word links, mainly used to build a RDF graph
│       │   │   │   │   └── word_list - a list of word objects
│       │   │   │   └── sandbox_value_list
│       │   │   │       ├── result_list - a list of formula results
│       │   │   │       └── value_list
│       │   │   │           └── config_numbers - $cfg - additional behavior for the system and user config graph value tree
│       │   │   ├── ip_range_list - a list of internet protocol address ranges
│       │   │   └── job_list - a list of calculation request
│       │   ├── sys_log_list - a list of system error objects
│       │   └── system_time_slow_list - $slw_lst - the slow api requests of the last days for the admin dashboard
│       ├── ListOfIdNamedObjectsShared
│       │   └── ListOfIdNamedCodeObjectsShared
│       │       └── type_list
│       │           ├── component_link_type_list - to define the behaviour if a component is linked to a view
│       │           ├── component_type_list - to link coded functionality to a view component
│       │           ├── position_type_list - to link coded functionality to a view component position
│       │           ├── view_style_list - to define the view or component style e.g. the number of columns to use
│       │           ├── element_type_list - to link coded functionality to a formula element type
│       │           ├── formula_link_type_list - to link coded functionality to a formula link
│       │           ├── formula_type_list - list to link coded functionality to a formula
│       │           ├── db_cache_status_list - list of predefined system batch database cache statuum
│       │           ├── db_cache_type_list - list of predefined system batch database cache types
│       │           ├── language_form_list - a database based enum list of all languages
│       │           ├── language_list - a database based enum list of all languages
│       │           ├── change_action_list - $cng_act_lst - the const for the change log action table
│       │           ├── change_field_list - the const for the change log field table
│       │           ├── change_table_list - to link coded functionality to a log log table
│       │           ├── phrase_types - to link coded functionality to a word or a triple, which means to every phrase
│       │           ├── ref_type_list - to link coded functionality to a reference
│       │           ├── source_type_list - to link coded functionality to a source
│       │           ├── protection_type_list - $ptc_typ - a database based enum list for the data protection types
│       │           ├── share_type_list - a database based enum list for the data share types
│       │           ├── job_status_list - $job_sta_lst - list of predefined system batch jobs
│       │           ├── job_type_list - list of predefined system batch jobs
│       │           ├── sys_log_function_list - $log_fnc_lst - to group the system log entries by function
│       │           ├── sys_log_level_list - list of the system log types
│       │           ├── sys_log_status_list - list of the system log statuum
│       │           ├── system_time_type_list - $sys_tim_typ_lst - the areas of the execution times e.g. a slow api request or one step of it
│       │           ├── user_profile_list - $usr_pro_lst - a list of possible user profiles with the database id
│       │           ├── user_status_list - $usr_sta_lst - a list of possible user statuum with the database id
│       │           ├── user_type_list - $usr_typ_lst - a list of possible user types with the database id
│       │           ├── verb_list - al list of verb objects
│       │           ├── view_link_type_list - $msk_lnk_typ_lst - to defined how a term is linked to a view
│       │           ├── view_relation_type_list - to defined how a term is related to a view
│       │           ├── view_sys_list - list of predefined system views
│       │           └── view_type_list - $msk_typ_lst - to link coded functionality to a view
│       └── ListBaseUi
│           ├── element_groupUi - a group of formula elements that, in combination, return a value or a list of values
│           ├── element_listUi - a list of formula elements to place the name function
│           ├── figure_listUi - the display extension of the api figure list object
│           ├── formula_link_listUi - create the html code for a list of formula links
│           ├── formula_listUi - a list function to create the HTML code to display a formula list
│           ├── change_log_link_listUi - to create the HTML code to display a list of user link changes
│           ├── change_log_listUi - a list function to create the HTML code to display a list of user changes
│           ├── ref_listUi - create the HTML code to display a reference list
│           ├── source_listUi - create the HTML code to display a source list
│           ├── list_namedUi
│           │   └── word_listUi - a list function to create the HTML code to display a word list
│           ├── sandbox_listUi
│           │   ├── group_listUi - a list of word and triple groups
│           │   └── sandbox_list_namedUi
│           │       ├── component_listUi - a list function to create the HTML code to display a view component list
│           │       ├── phrase_listUi - create the html code to display a phrase list
│           │       ├── term_listUi - the display extension of the api phrase list object
│           │       └── sandbox_list_valueUi
│           │           └── result_listUi - the display extension of the api result list object
│           ├── job_listUi - the display extension of the system error log api object
│           ├── value_listUi
│           │   └── configUi - to cache and manage the user config in the frontend
│           ├── view_listUi - a list function to create the HTML code to display a view list
│           └── triple_listUi - a list function to create the HTML code to display a triple list
├── MapObjectShared - $map - temp helper object to map the frontend to backend objects until the api is fast enough
├── MessageShared
│   ├── sql_message - $sql_msg - sql parameters and execution status
│   ├── user_message - $msg - a complex object that functions can return
│   └── user_messageUi - $msg - messages created by the frontend for the user
├── TextIdObjectShared
│   ├── db_object_key
│   │   └── db_object_multi
│   │       └── db_object_multi_user
│   │           └── sandbox_multi
│   │               ├── group - $grp - a combination of a word list and a triple_list
│   │               └── sandbox_value
│   │                   ├── result
│   │                   │   └── result_two - overwrite the result functions for up to two assigned triples
│   │                   ├── value_base
│   │                   │   ├── value - $val - the main numeric value object using the prime, norm and big value keys
│   │                   │   ├── value_geo - the main geolocation value object using the prime, norm and big value keys
│   │                   │   ├── value_text - the main text value object using the prime, norm and big value keys
│   │                   │   └── value_time - the main text value object using the prime, norm and big value keys
│   │                   └── value_time_series - the header object for time series values
│   └── db_objectUi
│       ├── elementUi - $elm - either a word, triple, verb or formula with a link to a formula
│       ├── sandboxUi
│       │   ├── change_logUi
│       │   │   └── change_log_namedUi
│       │   │       └── change_log_linkUi - $cng_lnk - the frontend object to display one link change done by a user
│       │   ├── refUi - $ref - the extension of the reference API objects to create ref base html code
│       │   ├── sandbox_linkUi
│       │   │   ├── component_linkUi - create HTML code to display a n:m link between a view and a component
│       │   │   ├── formula_linkUi - create HTML code to display a formula link
│       │   │   ├── term_viewUi - create HTML code to display a n:m link between a term and a view
│       │   │   └── view_relationUi - $mrl - create HTML code to display a n:m link between two views
│       │   ├── sandbox_namedUi
│       │   │   ├── groupUi - $grp - the extension of the phrase group api object to create the HTML code to display a word or triple
│       │   │   ├── sandbox_typedUi
│       │   │   │   └── sandbox_code_idUi
│       │   │   │       ├── componentUi
│       │   │   │       │   ├── component_exeUi - call the functions to execute a view component
│       │   │   │       │   ├── system_formUi - function to execute a system form component
│       │   │   │       │   └── system_pageUi - create the html code for fixed system pages
│       │   │   │       ├── formulaUi - $frm - the display extension of the api formula object
│       │   │   │       ├── sourceUi - $src - the extension of the source API objects to create source base html code
│       │   │   │       ├── view_baseUi
│       │   │   │       │   └── view_exeUi
│       │   │   │       │       └── viewUi - $msk - the main frontend object to create the html code
│       │   │   │       ├── tripleUi - $trp - create the HTML code to display a triple (two linked words or triples)
│       │   │   │       └── wordUi - $wrd - create HTML code to display a words based on the api json message
│       │   │   └── verbUi - $vrb - the display extension of the api verb object
│       │   └── sandbox_valueUi
│       │       ├── resultUi - $res - the display extension of the api result object
│       │       └── valueUi - $val - create the html code to show a value to the user
│       ├── jobUi - $job - the extension of the batch task API objects to create job base html code
│       ├── system_timeUi - $sys_tim - one measured request time e.g. a slow url shown on the admin dashboard
│       └── userUi - $usr - functions to create the HTML code to display the user setup and log information
├── TranslatorShared - $mtr - translates a message for the user into the user language
├── WorkflowShared - $wrk - defines which view to show next
├── api_statusShared - $sts - the status lines of a slow api call or pdf before its answer
├── mail_senderShared - send the mails of the pod e.g. the signup confirmation or the daily status report
├── json_fieldsShared - list of json field names used for the api and im- and export
├── libraryShared - $lib - some useful function e.g. for string handling
├── api_type_listShared - a list of parameters to configure the api message
├── component_link_typesShared - db based ENUM of the component link types
├── component_typesShared - db based ENUM of the component types
├── db_cache_statuumShared - ENUM of the used db_cache statuum
├── db_cache_typesShared - ENUM of the used db_cache types
├── element_typesShared - db based ENUM of the formula link types
├── file_typesShared - ENUM of the used file types
├── formula_link_typesShared - db based ENUM of the formula link types
├── formula_typesShared - db based ENUM of the formula types
├── job_statuumShared - ENUM of the used job statuum
├── job_typesShared - ENUM of the used job types
├── phrase_typesShared - the phrase code_ids used in back- and frontend
├── position_typesShared - how view components can be placed for the user
├── protection_typesShared - to define if and how an object can changed
├── ref_typesShared - ENUM of the used reference types
├── share_typesShared - to define if an object can be shared between the users
├── verbsShared - to use the same verb code_id in frontend and backend
├── view_link_typesShared - db based ENUM of the view link types
├── view_relation_typesShared - db based ENUM of the view relation types
├── view_stylesShared - db based ENUM of the view and component styles
├── view_typesShared - db based ENUM of the view types
├── url_varShared - all names used for the url and the form field names
├── calculatorUi - read the calculator triples of a page phrase
├── calculator_definition_reportUi - $def_rpt - the pdf of the definition of a calculator
├── calculator_reportUi - $rpt - the pdf report of a calculator page
├── ui_baseUi
│   ├── ui_im_exportUi - html user interface components for im- and export
│   ├── ui_listUi - create the html for listed related to an object
│   └── ui_previewUi - the html user interface components to preview object changes
├── ui_foafUi - html user interface components to show related objects as a tree
├── ui_linkUi - html user interface components to link and unlink objects
├── ui_logUi - $log - html user interface components for change log
├── ui_rankUi - html user interface components for ranking objects
├── ui_selectUi - html interface components to select an object
├── position_listUi - a list of positions of a data object within a sheet
├── defUi - general frontend definitions
├── iconsUi - the css class strings of the icons used in the frontend
├── pathsUi - set the path const for the frontend php scripts
├── formula_calcUi - repeat the calculation of a result with the values of a page
├── frontendUi - $ui - the main html frontend application
├── config_nodeUi - $cfn - one key of the read only tree of the system configuration
├── config_treeUi - $cft - the tree of the system configuration in config.yaml
├── data_objectUi - frontend cache object
├── list_sizeUi - the configured number of entries of the short and the more version of a list
├── number_formatUi - the unit and the decimals that a group of numbers is shown with
├── url_mapperUi - create human-readable or pod exchangeable urls
├── user_requestUi - bundle the context of a frontend user request
├── hist_logUi - display the past changes of an object
├── buttonUi - $btn - create the html code to display a button to the user
├── html_baseUi
│   └── display_listUi - to display a list that can be sorted
├── html_namesUi - HTML language const used for the html zukunft.com frontend
├── html_selectorUi - $sel - to select a word (or formula or verb)
├── list_sortUi - deprecated placeholder of the fixed start page spreadsheet
├── markdownUi - show a markdown document of /docs/ as html
├── pdf_fontUi - $fnt - a TrueType font that a pdf embeds as a subset with the Identity-H encoding
├── pdf_writerUi - $pdf - a minimal writer for a pdf with text, tables and one jpeg image
├── pinned_pagesUi - $pin_pag - the static pages of the pinned views of the configuration in the docroot
├── rest_callUi - functions used by the frontend to call the backend api of zukunft.com
├── scopesUi - scope constants used for html frontend
├── sheetUi - create the html code to display a spreadsheet
├── stylesUi - css class constants used for html frontend
├── tableUi - $tbl - create the html code to display a spreadsheet
├── view_menuUi - $mnu - what the page knows for the edit menu of the navbar
├── user_log_displayUi - a combined object to display single value changes or changes of links by the user
├── phrase_dataUi - $phd - the data of one phrase as the phraseData api sends it
├── user_sandbox_displayUi - extends the user sandbox superclass for common display functions
├── sys_log_listUi - the display extension of the system error log api object
├── system_time_listUi - $sys_tim_lst - a list of measured request times e.g. the slow urls of the admin dashboard
├── wikidata_importUi - the preview and the confirm of the import of the values of wikidata
├── type_listUi
│   ├── change_action_listUi - the preloaded change log actions used for the html frontend
│   ├── change_field_listUi - the preloaded change log fields used for the html frontend
│   ├── change_table_listUi - the preloaded change log tables used for the html frontend
│   ├── component_link_type_listUi - the preloaded data component link types used for the html frontend
│   ├── component_type_listUi - the preloaded data component types used for the html frontend
│   ├── formula_link_type_listUi - the preloaded data formula link types used for the html frontend
│   ├── formula_type_listUi - the preloaded data formula types used for the html frontend
│   ├── job_status_listUi - the preloaded job statuum used for the html frontend
│   ├── job_type_listUi - the preloaded data job types used for the html frontend
│   ├── language_form_listUi - the preloaded data language_forms used for the html frontend
│   ├── language_listUi - the preloaded data languages used for the html frontend
│   ├── phrase_type_listUi - the preloaded data phrase types used for the html frontend
│   ├── position_type_listUi - the preloaded data component position types used for the html frontend
│   ├── protectionUi - the preloaded data protection types used for the html frontend
│   ├── ref_type_listUi - the preloaded data ref types used for the html frontend
│   ├── shareUi - the preloaded data share types used for the html frontend
│   ├── source_type_listUi - the preloaded data source types used for the html frontend
│   ├── sys_log_level_listUi - the preloaded system log levels used for the html frontend
│   ├── sys_log_status_listUi - the preloaded system log actions used for the html frontend
│   ├── user_profileUi - the preloaded user profiles used for the html frontend
│   ├── verbsUi - the preloaded data verbs used for the html frontend
│   ├── view_link_type_listUi - $msk_lnk_typ_lst - the preloaded data of view link types used for the html frontend
│   ├── view_relation_type_listUi - the preloaded data of view relation types used for the html frontend
│   ├── view_style_listUi - the preloaded view styles used for the html frontend
│   ├── view_type_listUi - $msk_typ_lst - the preloaded data view types used for the html frontend
│   ├── user_type_listUi - $usr_typ_lst - the display extension of the user-specific api type list object
│   └── verb_listUi - al list of verb objects
├── type_listsUi - parent object for all preloaded types used in the html frontend
├── type_objectUi
│   ├── languageUi - $lan - the extension of the language API objects to create language base html code
│   └── ref_typeUi - the child class for reference types which has additional the url
├── user_log_sumUi - $usr_log_sum - the summed user log sessions of one user for the admin dashboard
├── user_log_sum_listUi - $usr_log_sum_lst - the users with the most server time for the admin dashboard
├── table_chartUi - a value table drawn as an svg chart
└── table_modelUi - the rows and columns of a value table before they are rendered
```
