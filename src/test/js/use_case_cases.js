"use strict";

/* the input cases of a use case page (unit_read/system_views_read_tests.php): the test adds a script with the
   CASES of the use case and this script to a copy of the hand made sample and to one of the generated page, which
   a headless browser opens with the name of the case as the hash e.g. #high; the case types the same numbers into
   the fields of both pages like a user, so that both scripts calculate their results from the same inputs, and the
   test compares what the two pages show */

/* the element with the result of the case as json: the labels of the fields or options that the page does not
   have and the html of the page after the case; it gets its id only after the case has ended, so a failed case
   leaves no element */
const CASE_RESULT_ID = "caseResult";
const CASE_MISSING = "missing";
const CASE_PAGE = "page";
/* the key of a case with the buttons that the case presses before it types the numbers, e.g. "Add child", because a
   pressed button can add a field that the numbers fill */
const CASE_PRESS = "press";
/* the key of a case with the buttons that the case presses after it has typed, e.g. "Save" after the case name */
const CASE_SUBMIT = "submit";
/* the key of a case with the files that the case imports by the label of their import button after the presses and
   before it types, each with its name and text e.g. {"Import": {"name": "bank.csv", "text": "..."}}; the case sends the
   event with the file that the button sends after the file dialog (calculator_json.js IMPORT_EVENT), because the file
   dialog needs a user and reading a file is asynchronous */
const CASE_IMPORT = "import";
const IMPORT_EVENT = "calculator-import";
/* the bodies of the posts of the page e.g. the updatePut message of a new case, which the case keeps from the api */
const CASE_FETCHED = "fetched";
const caseFetched = [];
const pageFetch = window.fetch;

/* a post never gets an answer, so that no case writes to the database and the page stays as it is */
window.fetch = function (url, options) {
    if (options !== undefined && options.method === "POST") {
        caseFetched.push(JSON.parse(options.body));
        return new Promise(function () {
        });
    }
    return pageFetch.apply(window, arguments);
};

/* the files that the page has given to download e.g. the csv of "Download FX", each with its name and text, which
   the case keeps on the page */
const CASE_DOWNLOADS = "downloads";
const caseDownloads = [];
const pageClick = HTMLAnchorElement.prototype.click;

HTMLAnchorElement.prototype.click = function () {
    const data = "data:text/csv;charset=utf-8,";
    if (this.download && this.href.startsWith(data)) {
        caseDownloads.push({name: this.download, text: decodeURIComponent(this.href.slice(data.length))});
    } else {
        pageClick.apply(this, arguments);
    }
};

/* the texts of the dialogs that the case has answered with cancel, and the ids of the forms whose save the page has
   sent, which the case keeps on the page, so that no case writes to the database */
const CASE_DIALOGS = "dialogs";
const CASE_SENT = "sent";
const caseDialogs = [];
const caseSent = [];

window.confirm = function (text) {
    caseDialogs.push(text);
    return false;
};

/* after the listeners of the page, so only a save that the page has not stopped counts as sent */
window.addEventListener("submit", function (event) {
    if (!event.defaultPrevented) {
        // the attribute, because the property id of a form is its hidden input named id
        caseSent.push(event.target.getAttribute("id"));
    }
    event.preventDefault();
});

/* the button of the page with the text, the title or the aria label e.g. "Remove the second child" */
function buttonOf(label) {
    const btn = Array.from(document.querySelectorAll("main button")).find(function (b) {
        return b.textContent.trim() === label || b.title === label || b.getAttribute("aria-label") === label;
    });
    return btn === undefined ? null : btn;
}

/* press the button like a user; false if the page has no such button */
function press(label) {
    const btn = buttonOf(label);
    if (btn !== null) {
        btn.click();
    }
    return btn !== null;
}

/* the field of the page whose label starts with the text, because the tag of an assumption follows the text, else
   the field of a table cell with the text as its aria label e.g. "LISP Price" */
function fieldOf(label) {
    const lab = Array.from(document.querySelectorAll("main label")).find(function (l) {
        return l.firstChild !== null && l.firstChild.textContent.trim() === label;
    });
    const cell = Array.from(document.querySelectorAll("main td input")).find(function (i) {
        return i.getAttribute("aria-label") === label;
    });
    let result = cell === undefined ? null : cell;
    if (lab !== undefined) {
        result = document.getElementById(lab.htmlFor);
    }
    return result;
}

/* import the file by the button like the file dialog of the button; false if the page has no such button */
function importCaseFile(label, file) {
    const btn = buttonOf(label);
    if (btn !== null) {
        btn.dispatchEvent(new CustomEvent(IMPORT_EVENT, {bubbles: true, detail: {name: file.name, text: file.text}}));
    }
    return btn !== null;
}

/* select the option with the value or the text, because the value of an option without a number is page specific,
   also by its attribute, which the test reads from the page */
function selectOption(field, value) {
    const opt = Array.from(field.options).find(function (o) {
        return o.value === value || o.textContent.trim() === value;
    });
    if (opt !== undefined) {
        Array.from(field.options).forEach(function (o) {
            o.removeAttribute("selected");
        });
        opt.setAttribute("selected", "");
        // the value of the option, because an option found by its text has another value e.g. "lot",
        // and a value that no option has empties the select
        field.value = opt.value;
    }
    return opt !== undefined;
}

/* type the number into the field like a user, also into its attribute, which the test reads from the page */
function typeNumber(field, value) {
    let result = true;
    if (field.tagName === "SELECT") {
        result = selectOption(field, value);
    } else {
        field.value = value;
        field.setAttribute("value", value);
    }
    if (result) {
        field.dispatchEvent(new Event("input", {bubbles: true}));
        field.dispatchEvent(new Event("change", {bubbles: true}));
    }
    return result;
}

window.addEventListener("load", function () {
    const values = CASES[location.hash.slice(1)];
    const pressMissing = (values[CASE_PRESS] || []).filter(function (label) {
        return !press(label);
    });
    const imports = values[CASE_IMPORT] || {};
    const importMissing = Object.keys(imports).filter(function (label) {
        return !importCaseFile(label, imports[label]);
    });
    const typeMissing = Object.keys(values).filter(function (label) {
        return label !== CASE_PRESS && label !== CASE_SUBMIT && label !== CASE_IMPORT;
    }).filter(function (label) {
        const field = fieldOf(label);
        return field === null || !typeNumber(field, values[label]);
    });
    const submitMissing = (values[CASE_SUBMIT] || []).filter(function (label) {
        return !press(label);
    });
    const caseResult = {};
    caseResult[CASE_MISSING] = pressMissing.concat(importMissing, typeMissing, submitMissing);
    caseResult[CASE_FETCHED] = caseFetched;
    caseResult[CASE_DOWNLOADS] = caseDownloads;
    caseResult[CASE_DIALOGS] = caseDialogs;
    caseResult[CASE_SENT] = caseSent;
    caseResult[CASE_PAGE] = document.documentElement.outerHTML;
    const caseElement = document.createElement("pre");
    caseElement.textContent = JSON.stringify(caseResult);
    document.body.appendChild(caseElement);
    caseElement.id = CASE_RESULT_ID;
});
