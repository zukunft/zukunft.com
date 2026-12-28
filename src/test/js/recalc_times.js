"use strict";

/* the recalc times of a page (utils/recalc_times.php): the test adds this script before the first script of a copy of
   a hand made sample and of one of the page that the pod renders for it, which a headless browser with a precise timer
   opens three times: #load only reports the load of the page, #times gives each number field and each selection of the
   page the next step or option and then its number again, each with an input and a change event like a user who types
   and leaves the field, until the edits of the field take long enough for the timer, and reports the mean time of an
   edit per field, and #profile=<label> edits only this field and reports the most time consuming parts of the edits:
   the functions of the page scripts, the html that the page sets and the steps that the page measures itself
   (performance.measure e.g. of calculator_json.js); the profile is a call of its own with a copy whose scripts wrap
   their inner functions by recalcTimed, because the profiler makes each call of a function slower, which would add to
   the time of an edit */
(function () {

    /* the element with the result as json, which gets its id only after the measurement has ended, the url hashes and
       the keys of the result (recalc_times::RESULT_ID, CASE_* and the keys) */
    const RESULT_ID = "recalcTimes";
    const CASE_TIMES = "times";
    const CASE_PROFILE = "profile";
    const LOADED = "loaded";
    const SIZE = "size";
    const LOAD_STEPS = "load_steps";
    const RESOLUTION = "resolution";
    const FIELDS = "fields";
    const NOT_MEASURED = "not_measured";
    const FIELD = "field";
    const PARTS = "parts";
    const EDITS = "edits";
    const LABEL = "label";
    const NAME = "name";
    const KIND = "kind";
    const CALLS = "calls";
    const MS = "ms";
    /* the milliseconds that the edits of a field take at least and the most edits of a field, so that a short edit
       is still measured with the timer resolution and a long one is not repeated */
    const FIELD_MIN_MS = 20;
    const FIELD_MAX_EDITS = 40;
    /* the most fields and the milliseconds of all fields, which a next field does not start to exceed, so that the
       measurement ends before the script timeout of the browser (headless_browser::MARIONETTE_TIMEOUT); the first
       fields of a page are its main parameters, the later ones are often the rows of a table, which are alike */
    const FIELD_MAX = 10;
    const BUDGET_MS = 5000;
    /* the number of timer steps that give the resolution of the timer */
    const RESOLUTION_STEPS = 10;
    /* the kinds of a part of the page, which the report shows as they are */
    const KIND_FUNCTION = "function";
    const KIND_HTML = "html";
    const KIND_STEP = "step";
    const NATIVE_CODE = /\{\s*\[native code]\s*}\s*$/;

    /* the time of each part of the page by its kind and name, and the parts that run at the moment, so that the time
       of a part is its own time without the parts that it calls */
    const parts = new Map();
    const running = [];

    /* no edit leaves the page: a form is not sent and a question is answered with cancel like in use_case_cases.js;
       not enumerable, so that profilePage does not take them for functions of the page */
    window.addEventListener("submit", function (event) {
        event.preventDefault();
    });
    Object.defineProperty(window, "confirm", {
        configurable: true, enumerable: false, writable: true, value: function () {
            return false;
        }
    });
    Object.defineProperty(window, "alert", {
        configurable: true, enumerable: false, writable: true, value: function () {
        }
    });
    /* the wrapper of an inner function of a page script, which the copy of the profile calls at the start of the
       function that has the inner function (recalc_times::profiled_script) */
    Object.defineProperty(window, "recalcTimed", {
        configurable: true, enumerable: false, writable: false, value: function (name, fn) {
            return timed(name, KIND_FUNCTION, fn);
        }
    });

    function addPart(name, kind, calls, ms) {
        const key = kind + ":" + name;
        const part = parts.get(key) || {name: name, kind: kind, calls: 0, ms: 0};
        part.calls += calls;
        part.ms += ms;
        parts.set(key, part);
    }

    /* the function that runs the function of the page and adds its own time to its part */
    function timed(name, kind, fn) {
        const wrapper = function () {
            const call = {inner: 0};
            running.push(call);
            const start = performance.now();
            try {
                return new.target ? Reflect.construct(fn, arguments) : fn.apply(this, arguments);
            } finally {
                const ms = performance.now() - start;
                running.pop();
                if (running.length > 0) {
                    running[running.length - 1].inner += ms;
                }
                addPart(name, kind, 1, ms - call.inner);
            }
        };
        // the properties of the function e.g. the functions of a library stay readable through the wrapper
        Object.setPrototypeOf(wrapper, fn);
        wrapper.prototype = fn.prototype;
        return wrapper;
    }

    /* the global functions of the page scripts, which a function of the page calls by its name, and the setters of
       the html, whose time is the time that the browser needs to build the elements */
    function profilePage() {
        Object.keys(window).forEach(function (name) {
            try {
                const fn = window[name];
                if (typeof fn === "function" && !NATIVE_CODE.test(Function.prototype.toString.call(fn))) {
                    window[name] = timed(name, KIND_FUNCTION, fn);
                }
            } catch (e) {
                // a property that cannot be read or set is no function of the page
            }
        });
        ["innerHTML", "outerHTML"].forEach(function (prop) {
            const desc = Object.getOwnPropertyDescriptor(Element.prototype, prop);
            if (desc !== undefined && desc.set !== undefined) {
                Object.defineProperty(Element.prototype, prop, {
                    configurable: true, enumerable: desc.enumerable, get: desc.get,
                    set: timed("set " + prop, KIND_HTML, desc.set)
                });
            }
        });
        Element.prototype.insertAdjacentHTML = timed("insertAdjacentHTML", KIND_HTML, Element.prototype.insertAdjacentHTML);
    }

    /* the steps that the page has measured since the last call, summed up by their name */
    function pageSteps() {
        const steps = new Map();
        performance.getEntriesByType("measure").forEach(function (entry) {
            const step = steps.get(entry.name) || {name: entry.name, calls: 0, ms: 0};
            step.calls += 1;
            step.ms += entry.duration;
            steps.set(entry.name, step);
        });
        performance.clearMeasures();
        return Array.from(steps.values());
    }

    /* the smallest step of the timer, which the protection against fingerprinting of a browser may round */
    function timerResolution() {
        let result = Infinity;
        let last = performance.now();
        for (let i = 0; i < RESOLUTION_STEPS; i++) {
            let now = performance.now();
            while (now === last) {
                now = performance.now();
            }
            result = Math.min(result, now - last);
            last = now;
        }
        return result;
    }

    /* the label of the field like use_case_cases.js fieldOf: the text of its label before the tag of an assumption,
       else its aria label e.g. of a table cell, else its id */
    function labelOf(field) {
        const lab = field.id === "" ? null : document.querySelector('label[for="' + CSS.escape(field.id) + '"]');
        let result = field.getAttribute("aria-label") || field.id;
        if (lab !== null && lab.firstChild !== null && lab.firstChild.textContent.trim() !== "") {
            result = lab.firstChild.textContent.trim();
        }
        return result;
    }

    /* the number fields, the selections and the sliders without a number field of the page by their label, the first
       one of a label */
    function fieldsByLabel() {
        const result = new Map();
        const fields = "main input[type=number], main select, main input[type=range]:only-child";
        document.querySelectorAll(fields).forEach(function (field) {
            const label = labelOf(field);
            if (!field.disabled && !field.readOnly && label !== "" && !result.has(label)) {
                result.set(label, field);
            }
        });
        return result;
    }

    /* the number of the next step below the maximum or else of the step before, or the next option */
    function otherValue(field) {
        let result = null;
        if (field.tagName === "SELECT") {
            if (field.options.length > 1) {
                result = field.options[(field.selectedIndex + 1) % field.options.length].value;
            }
        } else {
            const num = parseFloat(field.value);
            if (!isNaN(num)) {
                const step = parseFloat(field.step) || 1;
                const max = parseFloat(field.max);
                const next = !isNaN(max) && num + step > max ? num - step : num + step;
                result = String(Math.round(next * 1e9) / 1e9);
            }
        }
        return result;
    }

    /* the milliseconds of one edit like a user who types the number and leaves the field, until the browser has laid
       out the page with the new results; the paint and a step that the page delays e.g. with setTimeout are not part */
    function editTime(field, value) {
        const start = performance.now();
        field.value = value;
        field.dispatchEvent(new Event("input", {bubbles: true}));
        field.dispatchEvent(new Event("change", {bubbles: true}));
        // reading the height makes the browser lay out the page now
        void document.documentElement.offsetHeight;
        return performance.now() - start;
    }

    /* the mean time of an edit of the field; the field is searched again after each edit, because the page may draw
       it again, and its number is typed again after each change, so that the next field starts from the page as
       loaded, unless it is the last edit of the page */
    function fieldTime(label, restore) {
        let field = fieldsByLabel().get(label) || null;
        const original = field === null ? null : field.value;
        const other = field === null ? null : otherValue(field);
        let ms = 0;
        let edits = 0;
        while (field !== null && other !== null && edits < FIELD_MAX_EDITS && (ms < FIELD_MIN_MS || edits === 0)) {
            ms += editTime(field, edits % 2 === 0 ? other : original);
            edits++;
            field = fieldsByLabel().get(label) || null;
        }
        if (restore && field !== null && edits % 2 === 1) {
            editTime(field, original);
        }
        const result = {};
        result[LABEL] = label;
        result[MS] = edits === 0 ? 0 : ms / edits;
        result[EDITS] = edits;
        return result;
    }

    function report(result) {
        const element = document.createElement("pre");
        element.textContent = JSON.stringify(result);
        document.body.appendChild(element);
        element.id = RESULT_ID;
    }

    /* the first fields of the page, each in its own task, so that the browser stays responsive between two fields;
       a next field starts only if it ends within the time of all fields, as long as the longest field so far */
    function measureFields(result) {
        result[RESOLUTION] = timerResolution();
        result[FIELDS] = [];
        const labels = Array.from(fieldsByLabel().keys());
        const start = performance.now();
        let longest = 0;
        const next = function (i) {
            if (i >= labels.length || result[FIELDS].length >= FIELD_MAX
                || performance.now() - start + longest > BUDGET_MS) {
                result[NOT_MEASURED] = labels.length - i;
                report(result);
            } else {
                const fieldStart = performance.now();
                const time = fieldTime(labels[i], true);
                longest = Math.max(longest, performance.now() - fieldStart);
                if (time[EDITS] > 0) {
                    result[FIELDS].push(time);
                }
                setTimeout(function () {
                    next(i + 1);
                }, 0);
            }
        };
        next(0);
    }

    /* the button of the page with the text e.g. Add child */
    function buttonByText(text) {
        return Array.from(document.querySelectorAll("main button")).find(function (button) {
            return button.textContent.trim() === text;
        }) || null;
    }

    /* the milliseconds of one press of the button like a user, until the browser has laid out the page again */
    function buttonTime(button) {
        const start = performance.now();
        button.click();
        void document.documentElement.offsetHeight;
        const result = {};
        result[MS] = performance.now() - start;
        result[EDITS] = 1;
        return result;
    }

    /* the parts of the edits of the field or of the press of the button with the label, summed up over the edits
       without the parts of the page load */
    function profileField(result, label) {
        profilePage();
        parts.clear();
        const button = fieldsByLabel().has(label) ? null : buttonByText(label);
        const time = button === null ? fieldTime(label, false) : buttonTime(button);
        pageSteps().forEach(function (step) {
            addPart(step.name, KIND_STEP, step.calls, step.ms);
        });
        result[FIELD] = label;
        result[EDITS] = time[EDITS];
        result[PARTS] = Array.from(parts.values()).map(function (part) {
            const item = {};
            item[NAME] = part.name;
            item[KIND] = part.kind;
            item[CALLS] = part.calls;
            item[MS] = part.ms;
            return item;
        });
        report(result);
    }

    window.addEventListener("load", function () {
        const hash = location.hash.slice(1);
        const pos = hash.indexOf("=");
        const name = pos < 0 ? hash : hash.slice(0, pos);
        // after the other listeners of the load, which may still build the page
        setTimeout(function () {
            const result = {};
            result[LOADED] = performance.now();
            result[SIZE] = document.documentElement.outerHTML.length;
            result[LOAD_STEPS] = pageSteps();
            if (name === CASE_TIMES) {
                measureFields(result);
            } else if (name === CASE_PROFILE) {
                profileField(result, decodeURIComponent(hash.slice(pos + 1)));
            } else {
                report(result);
            }
        }, 0);
    });

})();
