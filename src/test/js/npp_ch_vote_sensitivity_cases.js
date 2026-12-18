"use strict";

/* the input cases of the Swiss NPP vote for use_case_cases.js with the sensitivity table opened, for the page that the
   browser builds and for the page preview of the calculator editor: both fill the cells only while the table is open,
   so the table is opened on the load before use_case_cases.js reads the page; the toggle event is sent at once,
   because the browser sends its own only after the page has been read; the hand made sample fills its table always */
const CASES = {
    /* no input, to read both pages with the cells of the sensitivity table */
    unchanged: {},
    /* the four presets of the page, which the sample and the page of the browser each set by their own script */
    optimistic: {
        "press": ["Optimistic (5'000 CHF/kW)"]
    },
    /* the numbers that the page shows without a preset, so no row changes */
    base: {
        "press": ["BAK base case"]
    },
    recent: {
        "press": ["Recent projects (12'000 CHF/kW)"]
    },
    pessimistic: {
        "press": ["Academies pessimistic"]
    },
    /* the base case after the optimistic preset, which must reset every number that only the optimistic preset sets */
    optimistic_then_base: {
        "press": ["Optimistic (5'000 CHF/kW)", "BAK base case"]
    }
};

window.addEventListener("load", function () {
    const table = document.querySelector("details.sensitivity");
    if (table !== null) {
        table.open = true;
        table.dispatchEvent(new Event("toggle"));
    }
});
