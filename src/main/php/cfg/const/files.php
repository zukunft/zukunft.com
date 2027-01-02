<?php

/*

    model/const/files.php - resource file names used in the backend
    ---------------------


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

namespace Zukunft\ZukunftCom\main\php\cfg\const;

include_once paths::SHARED_CONST . 'files.php';

use Zukunft\ZukunftCom\main\php\shared\const\files as files_shared;
use Zukunft\ZukunftCom\test\php\const\paths as test_paths;

class files
{

    /*
     * types and extensions
     */

    const string JSON = '.json';
    const string YAML = '.yaml';
    const string XML = '.xml';
    const string ZIP = '.zip';
    const string CSV = '.csv';
    const string CODE_LINK_TYPE = self::CSV;
    const string SQL = '.sql';
    const string SEP = '_';


    /*
     * path
     */

    // the text file for fatal errors that must work even if the database is broken
    const string ERROR_LOG = ROOT_PATH . 'error.log';
    // the json state file of the sys_log insert throttle, a file because the throttle must work even if the database
    // is broken; in the cache folder, because the web user may write there and nowhere else in the docroot
    const string SYS_LOG_THROTTLE = paths::CACHE . 'sys_log_throttle' . self::JSON;
    // the state files of job_critical_check for the same reason: the time of the last mail per event
    // and the requests per hour counted in the access log of the web server
    const string CRITICAL_MAILS = paths::CACHE . 'critical_mails' . self::JSON;
    const string ACCESS_LOG_COUNTS = paths::CACHE . 'access_log_counts' . self::JSON;
    // the start of the name of an archived user log file, followed by the archive time and the first session id
    const string USER_LOG_ARCHIVE = 'user_log' . self::SEP;

    const string RESOURCE_PATH = paths::MAIN . 'resources' . DIRECTORY_SEPARATOR;
    const string MESSAGE_PATH = self::RESOURCE_PATH . 'messages' . DIRECTORY_SEPARATOR;
    const string SYSTEM_UNIT_TEST_DATA_PATH = self::MESSAGE_PATH . 'system_unit_test_data' . DIRECTORY_SEPARATOR;
    const string SYSTEM_UNIT_TEST_DATA_FOLDER = 'system_unit_test_data' . DIRECTORY_SEPARATOR;
    const string DATA_START_PAGE_PATH = self::MESSAGE_PATH . 'start_page' . DIRECTORY_SEPARATOR;
    const string BASE_DATA_PATH = self::MESSAGE_PATH . 'base_data' . DIRECTORY_SEPARATOR;
    const string USE_CASE_PATH = self::MESSAGE_PATH . 'use_cases' . DIRECTORY_SEPARATOR;
    const string DB_PATH = self::RESOURCE_PATH . 'db' . DIRECTORY_SEPARATOR;
    const string DB_UPGRADE_PATH = self::DB_PATH . 'upgrade' . DIRECTORY_SEPARATOR;
    const string DB_UPGRADE_V003_PATH = self::DB_UPGRADE_PATH . 'v0.0.3' . DIRECTORY_SEPARATOR;
    const string DB_SETUP_PATH = self::DB_PATH . 'setup' . DIRECTORY_SEPARATOR;
    const string DB_SETUP_PG_PATH = self::DB_SETUP_PATH . 'postgres' . DIRECTORY_SEPARATOR;
    const string DB_SETUP_MYSQL_PATH = self::DB_SETUP_PATH . 'mysql' . DIRECTORY_SEPARATOR;
    const string DB_SELECT_PATH = self::DB_PATH . 'select' . DIRECTORY_SEPARATOR;
    const string DB_SELECT_PG_PATH = self::DB_SELECT_PATH . 'postgres' . DIRECTORY_SEPARATOR;
    const string DB_SELECT_MYSQL_PATH = self::DB_SELECT_PATH . 'mysql' . DIRECTORY_SEPARATOR;

    // TODO Prio 2 make the csv file list based on the class name
    const string CODE_LINK_PATH = self::RESOURCE_PATH . 'db_code_links' . DIRECTORY_SEPARATOR;


    /*
     * system config
     */

    // the system users as a zukunft.com user import json
    const string SYSTEM_USERS = self::RESOURCE_PATH . 'users' . self::JSON;

    // the default system config as a yaml including the pod and the user frontend config
    const string SYSTEM_CONFIG = self::RESOURCE_PATH . 'config' . self::YAML;

    // initial loading of words and triples used for unit, ui and db read tests
    // so that they have a low database id that does hopefully neven change
    // including some often used words and triples that are used for the offline phrase selection
    const string BASE_PHRASES_FILE = 'base_phrases' . self::JSON;

    // initial configuration of some views that the user can change
    const string BASE_VIEWS_FILE = 'base_views' . self::JSON;
    // the default views of system phrases, imported after the views, because a phrase can only be
    // linked to a view that is already in the database e.g. "Mathematical constant" for "mathematical constant"
    const string ASSIGNED_VIEWS_FILE = 'assigned_views' . self::JSON;


    /*
     * cache
     */

    const string CACHE_CONFIG = 'cfg';
    // the words and triples of the main data that the converters use (known_phrases::main_data)
    const string CACHE_KNOWN_PHRASES = 'known_phrases' . self::JSON;

    /*
     * db config
     */

    const string DB_ROLE_FILE = 'db_create_user' . self::SQL;
    const string DB_CREATE_FILE = 'db_create_database' . self::SQL;
    const string DB_STRUCTURE_FILE = 'zukunft_structure' . self::SQL;
    const string DB_GRANTS_FILE = 'db_grants' . self::SQL;
    const string DB_GRANTS_CACHE_FILE = 'db_grants_cache' . self::SQL;
    const string DB_GRANTS_READ_FILE = 'db_grants_read' . self::SQL;
    const string DB_GRANTS_ADMIN_FILE = 'db_grants_admin' . self::SQL;
    const string DB_UPGRADE_POSTGRES = 'upgrade_postgres' . self::SQL;
    const string DB_UPGRADE_MYSQL = 'upgrade_mysql' . self::SQL;
    // the sql functions of the program, which the setup drops with the tables (sql_db::drop_functions)
    const string DB_FUNCTIONS_TO_DROP = 'functions_to_drop' . self::SQL;


    /*
     * initial pod data
     */

    // the initial verbs as a zukunft.com verb import json
    const string VERBS = self::RESOURCE_PATH . 'verbs' . self::JSON;


    // the initial list of blocked ip addresses
    const string IP_BLACKLIST_FILE = 'ip_blacklist' . self::JSON;

    // sources used for the initial pod setup and for system testing
    const string SOURCES_FILE = 'sources' . self::JSON;

    // some basic units including the SI units e.g. kilogram
    const string UNITS_FILE = 'units' . self::JSON;

    // some basic scaling formulas e.g. to scale millions to one
    const string SCALING_FILE = 'scaling' . self::JSON;

    // some basic time definition e.g. years
    const string TIME_FILE = 'time_definition' . self::JSON;

    // data for the default start page
    const string START_PAGE_DATA_FILE = 'solution_prio' . self::JSON;
    const string CONFORMITY_MRI_BERNS_FILE = self::DATA_START_PAGE_PATH . 'conformity_mri_berns' . self::JSON;

    // one file per use case that shows how a question is answered with the data, e.g. the
    // climate benefit of photovoltaic electricity in Switzerland with and without the
    // displacement mix concept (docs/llm/pending_prio_2.md "use case")
    const string PV_SWITZERLAND_CO2_FILE = self::USE_CASE_PATH . 'pv_switzerland_co2' . self::JSON;
    // the unique keys like ISBN or ISIN with some sample entries
    const string UNIQUE_KEYS_FILE = self::USE_CASE_PATH . 'unique_keys' . self::JSON;
    // the general phrases and formulas of the photovoltaic return, imported before the country files
    const string PV_YIELD_FILE = self::USE_CASE_PATH . 'pv_yield' . self::JSON;
    // the sun intensity, the photovoltaic yield per kWp and the electricity prices of Switzerland per municipality
    const string PV_YIELD_SWITZERLAND_FILE = self::USE_CASE_PATH . 'pv_yield_switzerland' . self::JSON;
    // the sun intensity, the photovoltaic yield per kWp and the national electricity prices of the other countries
    const string PV_YIELD_BY_COUNTRY_FILE = self::USE_CASE_PATH . 'pv_yield_by_country' . self::JSON;
    // the lifetime electricity and CO2-eq balance of a rooftop PV installation with battery in
    // Switzerland; the name is also the name of the generated page snapshot next to the hand made
    // sample page (src/test/resources/web/html/use_cases/)
    const string PV_LIFETIME_BALANCE = 'pv_lifetime_balance';
    const string PV_LIFETIME_BALANCE_FILE = self::USE_CASE_PATH . self::PV_LIFETIME_BALANCE . self::JSON;
    // the embedded emission, the CBAM certificates and the CBAM cost of an import into the EU
    const string CBAM_CALCULATOR_FILE = self::USE_CASE_PATH . 'cbam_calculator' . self::JSON;
    // the name of the generated page snapshot of the view of cbam_calculator.json next to the
    // hand made sample page (src/test/resources/web/html/use_cases/)
    const string CBAM_TREE_CALCULATOR = 'CBAM_tree_calculator';
    // the inheritance split of a securities depot into the parent portfolio and two child
    // portfolios; the name is also the name of the generated page snapshot next to the hand made
    // sample page (src/test/resources/web/html/use_cases/)
    const string PORTFOLIO_SPLIT_CALCULATOR = 'portfolio_split_calculator';
    const string PORTFOLIO_SPLIT_CALCULATOR_FILE = self::USE_CASE_PATH . self::PORTFOLIO_SPLIT_CALCULATOR . self::JSON;
    // the cost calculator for the Swiss vote on lifting the ban on new nuclear power plants
    const string NPP_CH_VOTE_FILE = self::USE_CASE_PATH . 'npp_ch_vote' . self::JSON;
    // the cost per household of the Swiss vote on the additional financing of the AHV by an increase of the value added tax
    const string AHV_VAT_VOTE_FILE = self::USE_CASE_PATH . 'ahv_vat_vote' . self::JSON;
    // the buy, sell or hold decision on the ABB share from a target price of several valuation methods
    const string SHARE_BUY_SELL_ABB_FILE = self::USE_CASE_PATH . 'share_buy_sell_abb' . self::JSON;
    // the revenue by sector of a fictional company with the definition of its table, the example
    // of the table editor (src/test/resources/web/html/use_cases/table_editor_sample.html)
    const string TABLE_EDITOR_SAMPLE_FILE = self::USE_CASE_PATH . 'table_editor_sample' . self::JSON;
    // the format of the csv of a bank statement of the positions as phrases, from which convert_csv writes the import
    // json of the holdings of the portfolio split page (docs/json_structure.md "csv format")
    const string BANK_POSITION_CSV_FILE = self::USE_CASE_PATH . 'bank_position_csv' . self::JSON;
    // the quotation conventions of the foreign exchange market: the pip, the quotation unit of 1 or 100 and the base
    // currency priority, the base of the conversion of the FX csv of the portfolio split page
    const string FX_RATE_CONVENTION_FILE = self::USE_CASE_PATH . 'fx_rate_convention' . self::JSON;
    // the cost of climate change over a period by a damage function, which the import tests send again through the json api
    const string CLIMATE_CHANGE_COSTS_FILE = self::USE_CASE_PATH . 'climate_change_costs' . self::JSON;
    // one calculator per number of the start page table: the potential loss of a problem or the potential gain of its
    // leading solution, whose page phrase refines the problem and the measure, so that the number opens it
    const string HEALTH_LOSS_FILE = self::USE_CASE_PATH . 'health_loss' . self::JSON;
    const string HEALTH_GAIN_FILE = self::USE_CASE_PATH . 'health_gain' . self::JSON;
    const string POPULISM_LOSS_FILE = self::USE_CASE_PATH . 'populism_loss' . self::JSON;
    const string POPULISM_GAIN_FILE = self::USE_CASE_PATH . 'populism_gain' . self::JSON;
    const string GLOBAL_WARMING_GAIN_FILE = self::USE_CASE_PATH . 'global_warming_gain' . self::JSON;
    const string POVERTY_LOSS_FILE = self::USE_CASE_PATH . 'poverty_loss' . self::JSON;
    const string POVERTY_GAIN_FILE = self::USE_CASE_PATH . 'poverty_gain' . self::JSON;
    const string MARKET_POWER_LOSS_FILE = self::USE_CASE_PATH . 'market_power_loss' . self::JSON;
    const string MARKET_POWER_GAIN_FILE = self::USE_CASE_PATH . 'market_power_gain' . self::JSON;
    const string WEALTH_CONCENTRATION_LOSS_FILE = self::USE_CASE_PATH . 'wealth_concentration_loss' . self::JSON;
    const string WEALTH_CONCENTRATION_GAIN_FILE = self::USE_CASE_PATH . 'wealth_concentration_gain' . self::JSON;
    const string EDUCATION_LOSS_FILE = self::USE_CASE_PATH . 'education_loss' . self::JSON;
    const string EDUCATION_GAIN_FILE = self::USE_CASE_PATH . 'education_gain' . self::JSON;
    const string BIASED_INFORMATION_LOSS_FILE = self::USE_CASE_PATH . 'biased_information_loss' . self::JSON;
    const string BIASED_INFORMATION_GAIN_FILE = self::USE_CASE_PATH . 'biased_information_gain' . self::JSON;
    const string DISINFORMATION_LOSS_FILE = self::USE_CASE_PATH . 'disinformation_loss' . self::JSON;
    const string DISINFORMATION_GAIN_FILE = self::USE_CASE_PATH . 'disinformation_gain' . self::JSON;
    const string GDP_MISMEASUREMENT_LOSS_FILE = self::USE_CASE_PATH . 'gdp_mismeasurement_loss' . self::JSON;
    const string GDP_MISMEASUREMENT_GAIN_FILE = self::USE_CASE_PATH . 'gdp_mismeasurement_gain' . self::JSON;
    const string BLACK_BOX_AI_LOSS_FILE = self::USE_CASE_PATH . 'black_box_ai_loss' . self::JSON;
    const string BLACK_BOX_AI_GAIN_FILE = self::USE_CASE_PATH . 'black_box_ai_gain' . self::JSON;
    const string CITIZEN_PARTICIPATION_LOSS_FILE = self::USE_CASE_PATH . 'citizen_participation_loss' . self::JSON;
    const string CITIZEN_PARTICIPATION_GAIN_FILE = self::USE_CASE_PATH . 'citizen_participation_gain' . self::JSON;
    const string PROPRIETARY_SOFTWARE_LOSS_FILE = self::USE_CASE_PATH . 'proprietary_software_loss' . self::JSON;
    const string PROPRIETARY_SOFTWARE_GAIN_FILE = self::USE_CASE_PATH . 'proprietary_software_gain' . self::JSON;
    // the change of the consumption-based footprint of tomatoes eaten in Switzerland if a carbon price difference moves
    // the production to Germany or Spain, the carbon leakage of one product
    const string CBAM_PRODUCT_LEAKAGE_TOMATO_FILE = self::USE_CASE_PATH . 'cbam_product_leakage_tomato_ch_de' . self::JSON;
    // the revenue of a CO2 price returned per person in Germany and Switzerland and the CO2 price that a target dividend needs
    const string CLIMATE_DIVIDEND_CALCULATOR_FILE = self::USE_CASE_PATH . 'climate_dividend_calculator' . self::JSON;
    // the annual cut of an emission cap that keeps the emissions within a remaining carbon budget and its growth by waiting
    const string EMISSION_CAP_REDUCTION_RATE_CALCULATOR_FILE = self::USE_CASE_PATH . 'emission_cap_reduction_rate_calculator' . self::JSON;
    // the tax revenue of a wealth cap at the value of a statistical life and the share of a basic income that it pays
    const string WEALTH_CAP_VSL_CALCULATOR_FILE = self::USE_CASE_PATH . 'wealth_cap_value_of_statistical_life_calculator' . self::JSON;
    // the expected yearly gain if a real-time Delphi improves a share of the decisions
    const string FEWER_WRONG_DECISIONS_CALCULATOR_FILE = self::USE_CASE_PATH . 'fermi_value_of_fewer_wrong_decisions' . self::JSON;
    // the deposit for the climate effect of the refrigerant of a heat pump
    const string REFRIGERANT_DEPOSIT_CALCULATOR_FILE = self::USE_CASE_PATH . 'heat_pump_refrigerant_deposit_calculator' . self::JSON;
    // the emission of a personal diet by the footprint of each food
    const string FOOD_FOOTPRINT_CALCULATOR_FILE = self::USE_CASE_PATH . 'food_footprint_by_product_and_metric' . self::JSON;
    // the usage of Wikipedia at the cost per usage of the printed Brockhaus, which the GDP does not count
    const string ENCYCLOPEDIA_USAGE_CALCULATOR_FILE = self::USE_CASE_PATH . 'gdp_vs_utility_wikipedia_brockhaus' . self::JSON;
    // the cost per really avoided tonne of CO2 of three offset types and the footprint of forum comments
    const string OFFSET_PRICE_CALCULATOR_FILE = self::USE_CASE_PATH . 'offset_price_and_comment_footprint_calculator' . self::JSON;
    // the tax of a company if its tax rate is at least its share of a micro market
    const string MARKET_SHARE_TAX_CALCULATOR_FILE = self::USE_CASE_PATH . 'micro_market_share_tax_calculator' . self::JSON;
    // the cases that a contact tracing app averts by the adoption of both contacts
    const string CONTACT_TRACING_CALCULATOR_FILE = self::USE_CASE_PATH . 'contact_tracing_app_effectiveness' . self::JSON;
    // the surcharge on goods by the freedom score and the CO2 price gap of the country of origin
    const string COUNTRY_SURCHARGE_CALCULATOR_FILE = self::USE_CASE_PATH . 'country_virtual_surcharge_calculator' . self::JSON;
    // the price of a flight or a yacht trip with its full climate cost
    const string FLIGHT_CLIMATE_COST_CALCULATOR_FILE = self::USE_CASE_PATH . 'flight_price_with_full_climate_cost_calculator' . self::JSON;
    // the expected emission that a climate petition to the German Bundestag avoids
    const string PETITION_IMPACT_CALCULATOR_FILE = self::USE_CASE_PATH . 'fermi_petition_impact' . self::JSON;

    // one file per problem of the start page ranking with the most relevant number of the problem
    // and the potential solutions, each value with the source it is taken from;
    // imported after solution_prio, because that file is the home of the problem and solution
    // keywords which these files only re-declare (see docs/llm/json_structure.md)
    const string PROBLEM_GLOBAL_WARMING_FILE = self::DATA_START_PAGE_PATH . 'problem_global_warming' . self::JSON;
    const string PROBLEM_POPULISM_FILE = self::DATA_START_PAGE_PATH . 'problem_populism' . self::JSON;
    const string PROBLEM_POVERTY_FILE = self::DATA_START_PAGE_PATH . 'problem_poverty' . self::JSON;
    const string PROBLEM_HEALTH_FILE = self::DATA_START_PAGE_PATH . 'problem_health' . self::JSON;
    const string PROBLEM_EDUCATION_FILE = self::DATA_START_PAGE_PATH . 'problem_education' . self::JSON;
    const string PROBLEM_WEALTH_CONCENTRATION_FILE = self::DATA_START_PAGE_PATH . 'problem_wealth_concentration' . self::JSON;
    const string PROBLEM_DISINFORMATION_FILE = self::DATA_START_PAGE_PATH . 'problem_disinformation' . self::JSON;
    const string PROBLEM_MARKET_POWER_FILE = self::DATA_START_PAGE_PATH . 'problem_market_power' . self::JSON;
    const string PROBLEM_BIASED_INFORMATION_FILE = self::DATA_START_PAGE_PATH . 'problem_biased_information' . self::JSON;
    const string PROBLEM_BLACK_BOX_AI_FILE = self::DATA_START_PAGE_PATH . 'problem_black_box_ai' . self::JSON;
    const string PROBLEM_CITIZEN_PARTICIPATION_FILE = self::DATA_START_PAGE_PATH . 'problem_citizen_participation' . self::JSON;
    const string PROBLEM_GDP_MISMEASUREMENT_FILE = self::DATA_START_PAGE_PATH . 'problem_gdp_mismeasurement' . self::JSON;
    const string PROBLEM_PROPRIETARY_SOFTWARE_FILE = self::DATA_START_PAGE_PATH . 'problem_proprietary_software' . self::JSON;
    // the reasons that cause costs due to global warming with the study numbers per country
    const string PROBLEM_GLOBAL_WARMING_REASONS_FILE = self::DATA_START_PAGE_PATH . 'problem_global_warming_reasons' . self::JSON;
    // the climate solutions ranked by their potential gain per initial effort
    const string PROBLEM_GLOBAL_WARMING_SOLUTIONS_FILE = self::DATA_START_PAGE_PATH . 'problem_global_warming_solutions' . self::JSON;
    // the reasons that cause costs due to populism with the study numbers per country
    const string PROBLEM_POPULISM_REASONS_FILE = self::DATA_START_PAGE_PATH . 'problem_populism_reasons' . self::JSON;
    // the populism solutions with their loss reduction, potential gain and initial effort
    const string PROBLEM_POPULISM_SOLUTIONS_FILE = self::DATA_START_PAGE_PATH . 'problem_populism_solutions' . self::JSON;
    // the reasons that cause costs due to poverty with the study numbers per country
    const string PROBLEM_POVERTY_REASONS_FILE = self::DATA_START_PAGE_PATH . 'problem_poverty_reasons' . self::JSON;
    // the reasons that cause costs due to the other start page problems with the study numbers per country
    const string PROBLEM_BIASED_INFORMATION_REASONS_FILE = self::DATA_START_PAGE_PATH . 'problem_biased_information_reasons' . self::JSON;
    const string PROBLEM_BLACK_BOX_AI_REASONS_FILE = self::DATA_START_PAGE_PATH . 'problem_black_box_ai_reasons' . self::JSON;
    const string PROBLEM_CITIZEN_PARTICIPATION_REASONS_FILE = self::DATA_START_PAGE_PATH . 'problem_citizen_participation_reasons' . self::JSON;
    const string PROBLEM_DISINFORMATION_REASONS_FILE = self::DATA_START_PAGE_PATH . 'problem_disinformation_reasons' . self::JSON;
    const string PROBLEM_EDUCATION_REASONS_FILE = self::DATA_START_PAGE_PATH . 'problem_education_reasons' . self::JSON;
    const string PROBLEM_GDP_MISMEASUREMENT_REASONS_FILE = self::DATA_START_PAGE_PATH . 'problem_gdp_mismeasurement_reasons' . self::JSON;
    const string PROBLEM_HEALTH_REASONS_FILE = self::DATA_START_PAGE_PATH . 'problem_health_reasons' . self::JSON;
    const string PROBLEM_MARKET_POWER_REASONS_FILE = self::DATA_START_PAGE_PATH . 'problem_market_power_reasons' . self::JSON;
    const string PROBLEM_PROPRIETARY_SOFTWARE_REASONS_FILE = self::DATA_START_PAGE_PATH . 'problem_proprietary_software_reasons' . self::JSON;
    const string PROBLEM_WEALTH_CONCENTRATION_REASONS_FILE = self::DATA_START_PAGE_PATH . 'problem_wealth_concentration_reasons' . self::JSON;
    // the compared solutions of the other start page problems with their loss reduction, potential gain and initial effort
    const string PROBLEM_POVERTY_SOLUTIONS_FILE = self::DATA_START_PAGE_PATH . 'problem_poverty_solutions' . self::JSON;
    const string PROBLEM_BIASED_INFORMATION_SOLUTIONS_FILE = self::DATA_START_PAGE_PATH . 'problem_biased_information_solutions' . self::JSON;
    const string PROBLEM_BLACK_BOX_AI_SOLUTIONS_FILE = self::DATA_START_PAGE_PATH . 'problem_black_box_ai_solutions' . self::JSON;
    const string PROBLEM_WEALTH_CONCENTRATION_SOLUTIONS_FILE = self::DATA_START_PAGE_PATH . 'problem_wealth_concentration_solutions' . self::JSON;
    const string PROBLEM_CITIZEN_PARTICIPATION_SOLUTIONS_FILE = self::DATA_START_PAGE_PATH . 'problem_citizen_participation_solutions' . self::JSON;
    const string PROBLEM_DISINFORMATION_SOLUTIONS_FILE = self::DATA_START_PAGE_PATH . 'problem_disinformation_solutions' . self::JSON;
    const string PROBLEM_EDUCATION_SOLUTIONS_FILE = self::DATA_START_PAGE_PATH . 'problem_education_solutions' . self::JSON;
    const string PROBLEM_GDP_MISMEASUREMENT_SOLUTIONS_FILE = self::DATA_START_PAGE_PATH . 'problem_gdp_mismeasurement_solutions' . self::JSON;
    const string PROBLEM_HEALTH_SOLUTIONS_FILE = self::DATA_START_PAGE_PATH . 'problem_health_solutions' . self::JSON;
    const string PROBLEM_MARKET_POWER_SOLUTIONS_FILE = self::DATA_START_PAGE_PATH . 'problem_market_power_solutions' . self::JSON;
    const string PROBLEM_PROPRIETARY_SOFTWARE_SOLUTIONS_FILE = self::DATA_START_PAGE_PATH . 'problem_proprietary_software_solutions' . self::JSON;
    // the main reason of each problem with the loss it causes for the reason column of the ranking
    const string PROBLEM_MAIN_REASONS_FILE = self::DATA_START_PAGE_PATH . 'problem_main_reasons' . self::JSON;
    // the chart types and the charts of the start page added after solution_prio.json, e.g. the
    // leverage plot of the table with the major columns only
    const string START_PAGE_CHARTS_FILE = self::MESSAGE_PATH . 'start_page_charts' . self::JSON;
    // the placeholder views of the table and the calculation editor (docs/table_creation.md)
    const string EDITOR_VIEWS_FILE = self::MESSAGE_PATH . 'editor_views' . self::JSON;
    // the keyword, the properties and the types of an input field of the process catch views,
    // so that the fields of a question phrase are defined by triples of a use case file
    const string PROCESS_CATCH_FIELDS_FILE = self::MESSAGE_PATH . 'process_catch_fields' . self::JSON;
    // the start, main, detail and result page of a process catch with the components of each page
    const string PROCESS_CATCH_VIEWS_FILE = self::MESSAGE_PATH . 'process_catch_views' . self::JSON;
    // the keywords of the calculator view: the lists, the texts and the flags of a calculator page,
    // so that the page of a phrase is defined by triples of a use case file (docs/llm/new_view_sample_pv_balance.md)
    const string CALCULATOR_KEYWORDS_FILE = self::MESSAGE_PATH . 'calculator_keywords' . self::JSON;
    // the calculator view with its title, input and result component and the editor relation
    const string CALCULATOR_VIEWS_FILE = self::MESSAGE_PATH . 'calculator_views' . self::JSON;
    // the keywords of a csv format, so that the import json of a csv is defined by phrases (docs/json_structure.md)
    const string CSV_KEYWORDS_FILE = self::MESSAGE_PATH . 'csv_keywords' . self::JSON;

    // the Fermi estimates and thesis chains of the start page, loaded by the full load
    const string FERMI_INTERNET_PRO_CONTRA_FILE = self::DATA_START_PAGE_PATH . 'fermi_internet_pro_contra' . self::JSON;
    const string FORUM_OUTREACH_ESTIMATE_FILE = self::DATA_START_PAGE_PATH . 'forum_outreach_estimate' . self::JSON;
    const string FORUM_REACTION_ESTIMATE_FILE = self::DATA_START_PAGE_PATH . 'forum_reaction_estimate' . self::JSON;
    const string THESES_COMPLEX_SIMPLE_FILE = self::DATA_START_PAGE_PATH . 'theses_complex_simple' . self::JSON;

    // sample references
    const string REFS_FILE = self::MESSAGE_PATH . 'refs' . self::JSON;

    // initial data just to add some sample data and for system testing
    const string ZURICH_HTP_IMPACT_FILE = self::SYSTEM_UNIT_TEST_DATA_FOLDER . 'zurich_htp_impact' . self::JSON;
    // the same file with the complete path for the lists that name the file without the message path
    const string ZURICH_HTP_IMPACT_PATH_FILE = self::SYSTEM_UNIT_TEST_DATA_PATH . 'zurich_htp_impact' . self::JSON;

    // temp setup files that are loaded at the end not to change the id of objects used by the system tests
    const string MATH_FILE = 'math' . self::JSON;
    const string PHYSICS_FILE = 'physics' . self::JSON;
    const string CHEMISTRY_FILE = 'chemistry' . self::JSON;
    const string BIOLOGY_FILE = 'biology' . self::JSON;
    const string ENGINEERING_FILE = 'engineering' . self::JSON;
    const string ECONOMICS_FILE = 'economics' . self::JSON;
    const string GEOLOGY_FILE = 'geology' . self::JSON;
    const string METEOROLOGY_FILE = 'meteorology' . self::JSON;
    const string SOCIOLOGY_FILE = 'sociology' . self::JSON;
    const string PSYCHOLOGY_FILE = 'psychology' . self::JSON;
    const string ACCOUNTING_FILE = 'accounting' . self::JSON;

    // initial data import
    const string COUNTRY = self::SYSTEM_UNIT_TEST_DATA_FOLDER . 'country' . self::JSON;
    CONST string COUNTRIES = self::SYSTEM_UNIT_TEST_DATA_FOLDER . 'countries' . self::JSON;
    const string CURRENCY = self::SYSTEM_UNIT_TEST_DATA_FOLDER . 'currency' . self::JSON;
    CONST string CURRENCIES = self::SYSTEM_UNIT_TEST_DATA_FOLDER . 'currencies' . self::JSON;
    const string COMPANY = self::SYSTEM_UNIT_TEST_DATA_FOLDER . 'company' . self::JSON;
    CONST string COMPANIES = self::SYSTEM_UNIT_TEST_DATA_FOLDER . 'companies' . self::JSON;
    CONST string IMPORT_COUNTRY_ISO = self::SYSTEM_UNIT_TEST_DATA_PATH . 'country-ISO-3166' . self::JSON;
    CONST string IMPORT_DEMOCRACY_INDEX = self::SYSTEM_UNIT_TEST_DATA_PATH . 'democracy_index_table' . self::JSON;
    CONST string IMPORT_WIND_INVESTMENT = self::SYSTEM_UNIT_TEST_DATA_PATH . 'wind_investment' . self::JSON;

    // key figures for the city and canton of Zurich used as a real-world demo and for system testing
    const string ZURICH_FILE = self::BASE_DATA_PATH . 'zurich' . self::JSON;
    const string ZH_CITY_FILE = self::BASE_DATA_PATH . 'zh_city' . self::JSON;
    const string ZH_CANTON_FILE = self::BASE_DATA_PATH . 'zh_canton' . self::JSON;

    // most relevant base data around the gross domestic product (GDP) used as a real-world demo and for system testing
    const string GDP_FILE = self::BASE_DATA_PATH . 'GDP' . self::JSON;

    // most relevant base data around global warming used as a real-world demo and for system testing
    const string GLOBAL_WARMING_FILE = self::BASE_DATA_PATH . 'global_warming' . self::JSON;

    // most relevant base data around populism, disinformation and the risks of social media used as a real-world demo and for system testing
    const string POPULISM_FILE = self::BASE_DATA_PATH . 'populism' . self::JSON;

    // most relevant base data around the world population, children per woman and DALY used as a real-world demo and for system testing
    const string POPULATION_FILE = self::BASE_DATA_PATH . 'population' . self::JSON;

    // most relevant base data around health, disease, mortality, life expectancy and prevalence used as a real-world demo and for system testing
    const string HEALTH_FILE = self::BASE_DATA_PATH . 'health' . self::JSON;

    // most relevant base data around poverty, inequality, the poverty line and the Gini coefficient used as a real-world demo and for system testing
    const string POVERTY_FILE = self::BASE_DATA_PATH . 'poverty' . self::JSON;

    // most relevant base data around learning, cognition, Bloom's taxonomy and the zone of proximal development used as a real-world demo and for system testing
    const string EDUCATION_FILE = self::BASE_DATA_PATH . 'education' . self::JSON;

    // the XBRL fileset of ABB for 2013 converted by import_convert_xbrl, used as a real-world demo of a company
    // report and for system testing; imported by every pod as the last step of the db setup
    // (import_file::import_xbrl_data), so that the workflow tests see the same data after any reset
    const string XBRL_ABB_2013_FILE = self::BASE_DATA_PATH . 'abb-2013-xbrl_fileset-20131231' . self::JSON;

    // the formulas of the propagation of uncertainty with assumed sample inputs, so that the variance formulas are calc-validated on import
    const string MATH_PROPAGATION_OF_UNCERTAINTY_FILE = self::BASE_DATA_PATH . 'math_propagation_of_uncertainty' . self::JSON;

    /*
     * file lists
     */

    // to load the data required for the system and the unit or db read tests
    const array SYSTEM_DATA_FILES = [
        files_shared::SYSTEM_VIEWS_FILE,
        self::SOURCES_FILE,
        self::UNITS_FILE,
        self::SCALING_FILE,
        self::TIME_FILE,
        self::BASE_PHRASES_FILE,
        self::BASE_VIEWS_FILE,
        self::START_PAGE_DATA_FILE,
        self::COUNTRY,
        self::COUNTRIES,
        self::CURRENCY,
        self::CURRENCIES,
        self::COMPANY,
        self::COMPANIES,
        // after the files that add its words, triples and components, because it adds none of them but only links
        // e.g. "mathematical constant" of units to its view and "problem size" of base_views to its row
        // "potential loss" of solution_prio, so it shifts no id of the files below
        self::ASSIGNED_VIEWS_FILE,
        self::ZURICH_HTP_IMPACT_FILE,
    ];

    // to load the default system data for a standard pod
    const array POD_CONFIG_FILES_DIRECT = [
        self::IP_BLACKLIST_FILE,
    ];

    // to load the default data for a pod
    const array BASE_DATA_FILES = [
        self::MATH_FILE,
        self::PHYSICS_FILE,
        self::CHEMISTRY_FILE,
        self::BIOLOGY_FILE,
        self::ENGINEERING_FILE,
        self::ECONOMICS_FILE,
        self::GEOLOGY_FILE,
        self::METEOROLOGY_FILE,
        self::SOCIOLOGY_FILE,
        self::PSYCHOLOGY_FILE,
        self::ACCOUNTING_FILE,
    ];

    // to load the default data for a pod
    const array BASE_DATA_PATH_FILES = [
        self::IMPORT_COUNTRY_ISO,
        self::IMPORT_DEMOCRACY_INDEX,
        self::IMPORT_WIND_INVESTMENT,
        self::CONFORMITY_MRI_BERNS_FILE,
    ];

    // sample data that only test/test_full_load.php imports, loaded after the data of a pod,
    // so that the id of the objects used by the system tests does not change
    // TODO Prio 1 group the files mainly into 2 groups: loaded during full test and loaded after test
    const array FULL_LOAD_FILES = [
        self::FERMI_INTERNET_PRO_CONTRA_FILE,
        self::FORUM_OUTREACH_ESTIMATE_FILE,
        self::FORUM_REACTION_ESTIMATE_FILE,
        self::THESES_COMPLEX_SIMPLE_FILE,
        self::REFS_FILE,
        self::ZURICH_HTP_IMPACT_PATH_FILE,
    ];

    // the use case files, imported as the last step of the standard db setup
    // (import_file::import_use_case_data), because a use case builds on the phrases of the
    // start page e.g. the column tiers of solution_prio.json; a use case file never carries a
    // code_id and must be importable by a normal user, because a use case is user data that
    // any user may add, so a borrowed system triple is repeated without its code_id
    // (docs/llm/json_structure.md "use case files")
    const array USE_CASE_FILES = [
        self::PV_SWITZERLAND_CO2_FILE,
        self::UNIQUE_KEYS_FILE,
        self::PV_YIELD_FILE,
        self::PV_YIELD_SWITZERLAND_FILE,
        self::PV_YIELD_BY_COUNTRY_FILE,
        // start page data and no use case, but appended after the use cases above, so
        // that it shifts the database id of no phrase that a test pins
        self::PROBLEM_MAIN_REASONS_FILE,
        self::CBAM_CALCULATOR_FILE,
    ];

    // system data with code ids added after the database ids of the tested phrases have been
    // pinned, imported as the very last step of the db setup (import_file::import_system_data_appended)
    // so that no pinned id moves; a file moves to SYSTEM_DATA_FILES with the next re-baseline
    const array SYSTEM_DATA_APPENDED_FILES = [
        self::START_PAGE_CHARTS_FILE,
        self::EDITOR_VIEWS_FILE,
        self::PROCESS_CATCH_FIELDS_FILE,
        self::PROCESS_CATCH_VIEWS_FILE,
        self::CALCULATOR_KEYWORDS_FILE,
        self::CALCULATOR_VIEWS_FILE,
        self::CSV_KEYWORDS_FILE,
    ];

    // the use case files that build on the appended system data e.g. the page of a phrase defined
    // by the calculator keywords, imported after it; a new use case file is always added at the
    // end of this list, because its phrases get the next free ids
    const array USE_CASE_FILES_APPENDED = [
        self::PV_LIFETIME_BALANCE_FILE,
        self::NPP_CH_VOTE_FILE,
        self::PORTFOLIO_SPLIT_CALCULATOR_FILE,
        self::AHV_VAT_VOTE_FILE,
        self::SHARE_BUY_SELL_ABB_FILE,
        self::TABLE_EDITOR_SAMPLE_FILE,
    ];

    // the use case files imported after the XBRL fileset, the last import of the db setup (sql_db), so that their
    // phrases get the next free ids and no id of the XBRL fileset moves; a new use case file is added at the end here
    const array USE_CASE_FILES_AFTER_XBRL = [
        self::BANK_POSITION_CSV_FILE,
        self::FX_RATE_CONVENTION_FILE,
        self::CLIMATE_CHANGE_COSTS_FILE,
        self::HEALTH_LOSS_FILE,
        self::HEALTH_GAIN_FILE,
        self::POPULISM_LOSS_FILE,
        self::POPULISM_GAIN_FILE,
        self::GLOBAL_WARMING_GAIN_FILE,
        self::POVERTY_LOSS_FILE,
        self::POVERTY_GAIN_FILE,
        self::MARKET_POWER_LOSS_FILE,
        self::MARKET_POWER_GAIN_FILE,
        self::WEALTH_CONCENTRATION_LOSS_FILE,
        self::WEALTH_CONCENTRATION_GAIN_FILE,
        self::EDUCATION_LOSS_FILE,
        self::EDUCATION_GAIN_FILE,
        self::BIASED_INFORMATION_LOSS_FILE,
        self::BIASED_INFORMATION_GAIN_FILE,
        self::DISINFORMATION_LOSS_FILE,
        self::DISINFORMATION_GAIN_FILE,
        self::GDP_MISMEASUREMENT_LOSS_FILE,
        self::GDP_MISMEASUREMENT_GAIN_FILE,
        self::BLACK_BOX_AI_LOSS_FILE,
        self::BLACK_BOX_AI_GAIN_FILE,
        self::CITIZEN_PARTICIPATION_LOSS_FILE,
        self::CITIZEN_PARTICIPATION_GAIN_FILE,
        self::PROPRIETARY_SOFTWARE_LOSS_FILE,
        self::PROPRIETARY_SOFTWARE_GAIN_FILE,
        self::CBAM_PRODUCT_LEAKAGE_TOMATO_FILE,
        self::CLIMATE_DIVIDEND_CALCULATOR_FILE,
        self::EMISSION_CAP_REDUCTION_RATE_CALCULATOR_FILE,
        self::WEALTH_CAP_VSL_CALCULATOR_FILE,
        self::FEWER_WRONG_DECISIONS_CALCULATOR_FILE,
        self::REFRIGERANT_DEPOSIT_CALCULATOR_FILE,
        self::FOOD_FOOTPRINT_CALCULATOR_FILE,
        self::ENCYCLOPEDIA_USAGE_CALCULATOR_FILE,
        self::OFFSET_PRICE_CALCULATOR_FILE,
        self::MARKET_SHARE_TAX_CALCULATOR_FILE,
        self::CONTACT_TRACING_CALCULATOR_FILE,
        self::COUNTRY_SURCHARGE_CALCULATOR_FILE,
        self::FLIGHT_CLIMATE_COST_CALCULATOR_FILE,
        self::PETITION_IMPACT_CALCULATOR_FILE,
    ];

    // sample data for the view unit tests, imported in the db setup right after the system config
    // so that the views can be tested by name without relying on database ids;
    // the problem files are part of it, because each of them owns the numbers of one row of the
    // start page ranking table, which the view tests render, and they are imported after
    // solution_prio.json, the home of the problem and solution keywords they re-declare
    const array SAMPLE_VIEW_DATA_FILES = [
        self::ZURICH_FILE,
        self::ZH_CITY_FILE,
        self::ZH_CANTON_FILE,
        self::GDP_FILE,
        self::GLOBAL_WARMING_FILE,
        self::POPULISM_FILE,
        self::POPULATION_FILE,
        self::HEALTH_FILE,
        self::POVERTY_FILE,
        self::EDUCATION_FILE,
        self::MATH_PROPAGATION_OF_UNCERTAINTY_FILE,
        // the problems of the start page ranking in the order of the ranking
        self::PROBLEM_GLOBAL_WARMING_FILE,
        self::PROBLEM_POPULISM_FILE,
        self::PROBLEM_POVERTY_FILE,
        self::PROBLEM_HEALTH_FILE,
        self::PROBLEM_EDUCATION_FILE,
        self::PROBLEM_WEALTH_CONCENTRATION_FILE,
        self::PROBLEM_DISINFORMATION_FILE,
        self::PROBLEM_MARKET_POWER_FILE,
        self::PROBLEM_BIASED_INFORMATION_FILE,
        self::PROBLEM_BLACK_BOX_AI_FILE,
        self::PROBLEM_CITIZEN_PARTICIPATION_FILE,
        self::PROBLEM_GDP_MISMEASUREMENT_FILE,
        self::PROBLEM_PROPRIETARY_SOFTWARE_FILE,
        // appended last, so that the ids of the files above stay stable
        self::PROBLEM_GLOBAL_WARMING_REASONS_FILE,
        self::PROBLEM_GLOBAL_WARMING_SOLUTIONS_FILE,
        self::PROBLEM_POPULISM_REASONS_FILE,
        self::PROBLEM_POPULISM_SOLUTIONS_FILE,
        self::PROBLEM_POVERTY_REASONS_FILE,
        self::PROBLEM_POVERTY_SOLUTIONS_FILE,
        self::PROBLEM_BIASED_INFORMATION_REASONS_FILE,
        self::PROBLEM_BIASED_INFORMATION_SOLUTIONS_FILE,
        self::PROBLEM_BLACK_BOX_AI_REASONS_FILE,
        self::PROBLEM_BLACK_BOX_AI_SOLUTIONS_FILE,
        self::PROBLEM_CITIZEN_PARTICIPATION_REASONS_FILE,
        self::PROBLEM_CITIZEN_PARTICIPATION_SOLUTIONS_FILE,
        self::PROBLEM_DISINFORMATION_REASONS_FILE,
        self::PROBLEM_DISINFORMATION_SOLUTIONS_FILE,
        self::PROBLEM_EDUCATION_REASONS_FILE,
        self::PROBLEM_EDUCATION_SOLUTIONS_FILE,
        self::PROBLEM_GDP_MISMEASUREMENT_REASONS_FILE,
        self::PROBLEM_GDP_MISMEASUREMENT_SOLUTIONS_FILE,
        self::PROBLEM_HEALTH_REASONS_FILE,
        self::PROBLEM_HEALTH_SOLUTIONS_FILE,
        self::PROBLEM_MARKET_POWER_REASONS_FILE,
        self::PROBLEM_MARKET_POWER_SOLUTIONS_FILE,
        self::PROBLEM_PROPRIETARY_SOFTWARE_REASONS_FILE,
        self::PROBLEM_PROPRIETARY_SOFTWARE_SOLUTIONS_FILE,
        self::PROBLEM_WEALTH_CONCENTRATION_REASONS_FILE,
        self::PROBLEM_WEALTH_CONCENTRATION_SOLUTIONS_FILE,
    ];

}
