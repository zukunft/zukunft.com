"use strict";

/* the input cases of the simple page of the Swiss NPP vote for use_case_cases.js, done on the hand made sample
   npp_ch_vote_simple_sample.html and on the page that the browser builds */
const CASES = {
    /* no input, to read both pages after their script has run */
    unchanged: {},
    /* the presets; the base case has the numbers that the page shows without a preset */
    base: {
        "press": ["economiesuisse"]
    },
    recent: {
        "press": ["Recent projects"]
    },
    pessimistic: {
        "press": ["Academies"]
    },
    /* the base case after another preset, which must reset also the numbers without a slider */
    pessimistic_then_base: {
        "press": ["Academies", "economiesuisse"]
    },
    /* one moved slider, so that no preset is active */
    moved: {
        "Capacity": "2.5"
    }
};
