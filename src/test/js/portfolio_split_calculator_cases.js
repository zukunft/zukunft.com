"use strict";

/* the input cases of the portfolio split test for use_case_cases.js, typed into the hand made sample
   portfolio_split_calculator_sample.html and into the generated page portfolio_split_calculator_js.html */
const CASES = {
    /* no input, to read the sample after its script has filled the tables */
    unchanged: {},
    standard: {
        "Target weight first child": "35",
        "Target weight second child": "35",
        "Walk order": "Unit value × round lot, descending"
    },
    low: {
        "Target weight first child": "20",
        "Target weight second child": "20",
        "Walk order": "Unit value × round lot, descending"
    },
    high: {
        "Target weight first child": "45",
        "Target weight second child": "45",
        "Walk order": "Bank report order"
    },
    /* the weights of the children exceed 100 %, which shows the warning of the excess */
    over: {
        "Target weight first child": "60",
        "Target weight second child": "60"
    },
    /* different weights while mirroring is asked, which shows the warning of the difference */
    differ: {
        "Target weight first child": "30",
        "Target weight second child": "40"
    },
    /* a third child: the 70 % of the children split by three and rounded down, so 23 % each and 31 % for the parent */
    add_child: {
        "press": ["Add child"]
    },
    /* a third child and then the second one removed, so the first and the former third child remain */
    remove_child: {
        "press": ["Add child", "Remove the second child"]
    },
    /* the second child of the database removed, whose number of the page the save excludes; only for the save vars of the
       generated page (system_views_read_tests::assert_calculator_save_vars), so without a case report */
    remove_saved_child: {
        "press": ["Remove the second child"]
    },
    /* the second child of the database removed and added again, which gets its number of the database back; only for
       the save vars of the generated page (system_views_read_tests::assert_calculator_save_vars) */
    readd_saved_child: {
        "press": ["Remove the second child", "Add child"]
    },
    /* the save of the rates after "Add child", which would lose the added child and the split weights, so the page
       asks first; only for the generated page (system_views_read_tests::assert_unsaved_confirm), without a report */
    save_fx_after_add: {
        "press": ["Add child", "Save FX rates"]
    },
    /* the save of the rates without a change of the inputs, which the page sends without asking */
    save_fx_unchanged: {
        "press": ["Save FX rates"]
    },
    /* the rates of the page as a csv file, which the page builds without a request; only for the generated page
       (system_views_read_tests::assert_rates_download), without a report */
    download_fx: {
        "press": ["Download FX"]
    },
    /* the csv after a changed rate, which has the rate of the input and not the one of the database */
    download_fx_changed: {
        "EUR": "0.99",
        "submit": ["Download FX"]
    },
    /* the detail tables of the page as a csv file, which the page builds without a request; only for the generated
       page (system_views_read_tests::assert_tables_download), without a report */
    download_tables: {
        "press": ["Download"]
    },
    /* the csv after a changed price of a holding, which has the price of the input and the walk calculated with it */
    download_tables_changed: {
        "LISP Price": "120000",
        "submit": ["Download"]
    },
    /* a new case after "Add child", whose updatePut message has the added child with its is a triple and its weight;
       only for the generated page (system_views_read_tests::assert_case_message), without a report */
    save_case_after_add: {
        "press": ["Add child"],
        "Case name": "test case",
        "submit": ["Save"]
    },
    /* a new case without an added child, whose message has no third child */
    save_case: {
        "Case name": "test case",
        "submit": ["Save"]
    },
    /* a new case after the remove of the second child, whose message has no number of the second child */
    save_case_after_remove: {
        "press": ["Remove the second child"],
        "Case name": "test case",
        "submit": ["Save"]
    },
    /* a new price of the first holding, whose walk the page calculates again; only for the generated page
       (system_views_read_tests::assert_holding_input), without a report */
    holding_price: {
        "LISP Price": "120000"
    },
    /* the stored price of the first holding typed again, which changes nothing */
    holding_price_same: {
        "LISP Price": "117000"
    }
};
