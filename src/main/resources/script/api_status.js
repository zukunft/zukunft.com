"use strict";

/* the status lines of a slow api call or pdf (shared/helper/api_status.php): a call that asks for them with the header
   STATUS_HEADER gets after each response time target of config.yaml one json line with the step that runs and the
   seconds so far before its answer; this script shows each of them by the function of the page when it arrives and
   gives the answer without them, so that the page reads it like the answer of a fast call, also a pdf; loaded before
   the scripts of a page that call the api (system_page::api_status_script), and kept if a second part of the page
   loads it again */
var apiStatus = apiStatus || (function () {
    /* the same names as the php code: api::STATUS_HEADER, api::STATUS_REQUESTED, rest_call::STATUS_START and
       json_fields::API_STATUS, API_STATUS_STEP and API_STATUS_SEC */
    const STATUS_HEADER = "X-Zukunft-Status";
    const STATUS_REQUESTED = "1";
    const STATUS_START = '{"api_status":';
    const STATUS_FIELD = "api_status";
    const STATUS_STEP = "step";
    const STATUS_SEC = "sec";
    /* the html id of the translated texts (system_page::API_STATUS_TEXTS_ID) and the text of the seconds */
    const TEXTS_ID = "apiStatusTexts";
    const SECONDS = "page_loading_seconds";
    /* the byte of the line end, which ends each status line */
    const LINE_END = 10;
    const START_BYTES = new TextEncoder().encode(STATUS_START);

    /* the headers of a call with the request of the status lines, but only to the own pod, because to another
       pod e.g. by the url var api of the calculator editor the header would need a preflight that the api does not
       answer */
    function headers(given, url) {
        const result = Object.assign({}, given || {});
        if (url === undefined || new URL(url, location.href).origin === location.origin) {
            result[STATUS_HEADER] = STATUS_REQUESTED;
        }
        return result;
    }

    /* true if the bytes are a status line or the start of one, also if no byte has arrived yet */
    function mayBeStatus(bytes) {
        let result = true;
        const n = Math.min(bytes.length, START_BYTES.length);
        for (let i = 0; i < n && result; i++) {
            result = bytes[i] === START_BYTES[i];
        }
        return result;
    }

    /* the status line as the text of the page e.g. "db_read (3 sec)" */
    function statusText(line) {
        const texts = JSON.parse(document.getElementById(TEXTS_ID)?.textContent || "{}");
        let parsed = {};
        try {
            parsed = JSON.parse(line);
        } catch (e) {
            parsed = {};
        }
        const status = parsed[STATUS_FIELD] || {};
        return String(status[STATUS_STEP] || "") + " (" + Number(status[STATUS_SEC] || 0) + " " + (texts[SECONDS] || "") + ")";
    }

    /* the texts of the complete status lines at the start of the bytes received so far and the rest, in which a
       status line that has not yet arrived completely stays */
    function split(bytes) {
        const steps = [];
        let rest = bytes;
        let end = rest.indexOf(LINE_END);
        while (rest.length >= START_BYTES.length && mayBeStatus(rest) && end >= 0) {
            steps.push(statusText(new TextDecoder().decode(rest.subarray(0, end))));
            rest = rest.subarray(end + 1);
            end = rest.indexOf(LINE_END);
        }
        return {steps: steps, rest: rest};
    }

    /* the bytes as one array */
    function joined(parts) {
        const result = new Uint8Array(parts.reduce(function (sum, part) {
            return sum + part.length;
        }, 0));
        let pos = 0;
        parts.forEach(function (part) {
            result.set(part, pos);
            pos += part.length;
        });
        return result;
    }

    /* the bytes of the answer without its status lines e.g. of a pdf; each status line is given to onStatus as
       text when it arrives; the parts of the answer itself are only collected */
    const MAX_STATUS_LINE = 4096;

    async function answerBytes(resp, onStatus) {
        let head = new Uint8Array(0);
        const parts = [];
        if (resp.body && resp.body.getReader) {
            const reader = resp.body.getReader();
            let part = await reader.read();
            while (!part.done) {
                if (parts.length > 0) {
                    parts.push(part.value);
                } else {
                    const found = split(joined([head, part.value]));
                    found.steps.forEach(onStatus);
                    head = found.rest;
                    if (!mayBeStatus(head) || head.length > MAX_STATUS_LINE) {
                        parts.push(head);
                    }
                }
                part = await reader.read();
            }
        } else {
            const found = split(new Uint8Array(await resp.arrayBuffer()));
            found.steps.forEach(onStatus);
            head = found.rest;
        }
        return parts.length > 0 ? joined(parts) : head;
    }

    /* the text of the answer without its status lines; each status line is given to onStatus as text when it
       arrives */
    async function answerText(resp, onStatus) {
        return new TextDecoder().decode(await answerBytes(resp, onStatus));
    }

    return {headers: headers, split: split, answerBytes: answerBytes, answerText: answerText};
})();
