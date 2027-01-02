"use strict";

/* the calculator editor (system_page::calculator_editor): the view renders the empty host, the
   phraseData answer of the page phrase as the seed and this script, which builds the editor */

/* ------------------------------------------------------------------ */
/* the toolbar, the three columns and the toast of the editor           */
/* ------------------------------------------------------------------ */
const EDITOR_HOST_ID = "calcEditor";

/* ------------------------------------------------------------------ */
/* the translated texts, which the view embeds by their message id      */
/* (system_page::calculator_editor_texts), with the variables of the    */
/* messages of the pod e.g. z$VarObjName$z                              */
/* ------------------------------------------------------------------ */
const EDITOR_TEXTS_ID = "calcEditorTexts";
const VAR_START = "z$";
const VAR_END = "$z";
const VAR = {
    name: "VarObjName",
    phrase: "VarPhraseName",
    type: "VarObjType",
    id: "VarObjId",
    count: "VarValueCount",
    value: "VarValue",
    list: "VarValueList",
    source: "VarSource",
    time: "VarTime"
};
const TXT = {
    title: "system_title_calculation_editor",
    save: "calculator_save",
    inputs: "calculator_inputs",
    assumptions: "calculator_assumptions",
    result: "calculator_result",
    details: "calculator_details",
    sources: "calculator_sources",
    measured: "field_tag_measured",
    assumed: "field_tag_assumed",
    for: "calc_editor_for",
    phrasePlaceholder: "calc_editor_phrase_placeholder",
    load: "calc_editor_load",
    loading: "calc_editor_loading",
    noChanges: "calc_editor_no_changes",
    change: "calc_editor_change",
    changes: "calc_editor_changes",
    warning: "calc_editor_warning",
    warnings: "calc_editor_warnings",
    undo: "calc_editor_undo",
    undoTip: "calc_editor_undo_tip",
    redo: "calc_editor_redo",
    redoTip: "calc_editor_redo_tip",
    discardChanges: "calc_editor_discard_changes",
    discardTip: "calc_editor_discard_tip",
    viewPage: "calc_editor_view_page",
    export: "calc_editor_export",
    exportTip: "calc_editor_export_tip",
    exported: "calc_editor_exported",
    import: "calc_editor_import",
    importTip: "calc_editor_import_tip",
    importBlocked: "calc_editor_import_blocked",
    importing: "calc_editor_importing",
    imported: "calc_editor_imported",
    importFailed: "calc_editor_import_failed",
    importNoJson: "calc_editor_import_no_json",
    importInvalid: "calc_editor_import_invalid",
    importWordTriple: "calc_editor_import_word_triple",
    importDocs: "calc_editor_import_docs",
    importDocsTip: "calc_editor_import_docs_tip",
    saving: "calc_editor_saving",
    saveTip: "calc_editor_save_tip",
    chipDatabase: "calc_editor_chip_database",
    pageStructure: "calc_editor_page_structure",
    itemCount: "calc_editor_item_count",
    settings: "calc_editor_settings",
    tabPage: "calc_editor_tab_page",
    tabTexts: "calc_editor_tab_texts",
    tabChanges: "calc_editor_tab_changes",
    tabJson: "calc_editor_tab_json",
    jsonNote: "calc_editor_json_note",
    copy: "calc_editor_copy",
    copied: "calc_editor_copied",
    copyManual: "calc_editor_copy_manual",
    tabPdf: "calc_editor_tab_pdf",
    pdfNote: "calc_editor_pdf_note",
    pdfCreate: "calc_editor_pdf_create",
    pdfOffline: "calc_editor_pdf_offline",
    pdfCreating: "calc_editor_pdf_creating",
    pdfCreated: "calc_editor_pdf_created",
    pdfFailed: "calc_editor_pdf_failed",
    listColumns: "calc_editor_list_columns",
    listRowgroups: "calc_editor_list_rowgroups",
    listDetails: "calc_editor_list_details",
    listArguments: "calc_editor_list_arguments",
    listVerdict: "calc_editor_list_verdict",
    listSensitivity: "calc_editor_list_sensitivity",
    listPresets: "calc_editor_list_presets",
    listNotes: "calc_editor_list_notes",
    kindPage: "calc_editor_kind_page",
    kindInput: "calc_editor_kind_input",
    kindAssumption: "calc_editor_kind_assumption",
    kindColumn: "calc_editor_kind_column",
    kindRowgroup: "calc_editor_kind_rowgroup",
    kindRow: "calc_editor_kind_row",
    kindFilter: "calc_editor_kind_filter",
    kindDetail: "calc_editor_kind_detail",
    kindDcol: "calc_editor_kind_dcol",
    kindDextra: "calc_editor_kind_dextra",
    kindDfilter: "calc_editor_kind_dfilter",
    kindSub: "calc_editor_kind_sub",
    kindArgument: "calc_editor_kind_argument",
    kindVerdict: "calc_editor_kind_verdict",
    kindSaxis: "calc_editor_kind_saxis",
    kindSlevel: "calc_editor_kind_slevel",
    kindPreset: "calc_editor_kind_preset",
    kindNote: "calc_editor_kind_note",
    addInput: "calc_editor_add_input",
    addAssumption: "calc_editor_add_assumption",
    addColumn: "calc_editor_add_column",
    addRowgroup: "calc_editor_add_rowgroup",
    addRow: "calc_editor_add_row",
    addFilter: "calc_editor_add_filter",
    addDetail: "calc_editor_add_detail",
    addDcol: "calc_editor_add_dcol",
    addDextra: "calc_editor_add_dextra",
    addArgument: "calc_editor_add_argument",
    argumentReason: "calc_editor_argument_reason",
    argumentSide: "calc_editor_argument_side",
    argumentPro: "calc_editor_argument_pro",
    argumentContra: "calc_editor_argument_contra",
    argumentTarget: "calc_editor_argument_target",
    argumentText: "calc_editor_argument_text",
    argumentTextNote: "calc_editor_argument_text_note",
    addVerdict: "calc_editor_add_verdict",
    verdictBox: "calc_editor_verdict_box",
    verdictBoxNote: "calc_editor_verdict_box_note",
    verdictScale: "calc_editor_verdict_scale",
    verdictScaleNote: "calc_editor_verdict_scale_note",
    verdictNote: "calc_editor_verdict_note",
    verdictResult: "calc_editor_verdict_result",
    verdictResultNote: "calc_editor_verdict_result_note",
    verdictThreshold: "calc_editor_verdict_threshold",
    verdictThresholdNote: "calc_editor_verdict_threshold_note",
    verdictScaleMin: "calc_editor_verdict_scale_min",
    verdictScaleMax: "calc_editor_verdict_scale_max",
    verdictScaleLimitNote: "calc_editor_verdict_scale_limit_note",
    addSaxis: "calc_editor_add_saxis",
    addSlevel: "calc_editor_add_slevel",
    sensitivityBox: "calc_editor_sensitivity_box",
    sensitivityBoxNote: "calc_editor_sensitivity_box_note",
    sensitivityHint: "calc_editor_sensitivity_hint",
    sensitivityCellMain: "calc_editor_sensitivity_cell_main",
    sensitivityCellMainNote: "calc_editor_sensitivity_cell_main_note",
    sensitivityCellChange: "calc_editor_sensitivity_cell_change",
    sensitivityCellChangeNote: "calc_editor_sensitivity_cell_change_note",
    sensitivityNumber: "calc_editor_sensitivity_number",
    sensitivityNumberNote: "calc_editor_sensitivity_number_note",
    addPreset: "calc_editor_add_preset",
    presetValues: "calc_editor_preset_values",
    presetValuesNote: "calc_editor_preset_values_note",
    addNote: "calc_editor_add_note",
    noteText: "calc_editor_note_text",
    noteTextNote: "calc_editor_note_text_note",
    listSources: "calc_editor_list_sources",
    kindSource: "calc_editor_kind_source",
    sourceName: "calc_editor_source_name",
    sourceNameNote: "calc_editor_source_name_note",
    sourceDescription: "calc_editor_source_description",
    sourceDescriptionNote: "calc_editor_source_description_note",
    sourceUrl: "calc_editor_source_url",
    sourceDoi: "calc_editor_source_doi",
    fromItem: "calc_editor_from_item",
    fromNothing: "calc_editor_from_nothing",
    fromPhraseName: "calc_editor_from_phrase_name",
    fromPhraseLabel: "calc_editor_from_phrase_label",
    fromOtherLabel: "calc_editor_from_other_label",
    fromOtherName: "calc_editor_from_other_name",
    fromPhraseHint: "calc_editor_from_phrase_hint",
    fromPhrase: "calc_editor_from_phrase",
    fromFilterPhrase: "calc_editor_from_filter_phrase",
    noPhraseYet: "calc_editor_no_phrase_yet",
    warnTripleTwice: "calc_editor_warn_triple_twice",
    warnNameTwice: "calc_editor_warn_name_twice",
    warnNoPhrase: "calc_editor_warn_no_phrase",
    keyRowTip: "calc_editor_key_row_tip",
    chipKey: "calc_editor_chip_key",
    chipSimple: "calc_editor_chip_simple",
    signTip: "calc_editor_sign_tip",
    chipSelect: "calc_editor_chip_select",
    phraseSelector: "calc_editor_phrase_selector",
    chipNew: "calc_editor_chip_new",
    chipNoPhrase: "calc_editor_chip_no_phrase",
    chipChanged: "calc_editor_chip_changed",
    chipShared: "calc_editor_chip_shared",
    moveUp: "calc_editor_move_up",
    moveDown: "calc_editor_move_down",
    remove: "calc_editor_remove",
    pageNode: "calc_editor_page_node",
    listEmpty: "calc_editor_list_empty",
    pagePhrase: "calc_editor_page_phrase",
    readFrom: "calc_editor_read_from",
    pageTitle: "calc_editor_page_title",
    leadText: "calc_editor_lead_text",
    moreText: "calc_editor_more_text",
    moreTextNote: "calc_editor_more_text_note",
    listHeadings: "calc_editor_list_headings",
    noHeading: "calc_editor_no_heading",
    labelOf: "calc_editor_label_of",
    pageHelp: "calc_editor_page_help",
    phrase: "calc_editor_phrase",
    phraseShortPlaceholder: "calc_editor_phrase_short_placeholder",
    notInFile: "calc_editor_not_in_file",
    labelOwnNote: "calc_editor_label_own_note",
    emptyShows: "calc_editor_empty_shows",
    labelPage: "calc_editor_label_page",
    hintPage: "calc_editor_hint_page",
    alreadyKeyRow: "calc_editor_already_key_row",
    boldRow: "calc_editor_bold_row",
    keyRowPage: "calc_editor_key_row_page",
    showSign: "calc_editor_show_sign",
    signNote: "calc_editor_sign_note",
    simplePage: "calc_editor_simple_page",
    simpleShow: "calc_editor_simple_show",
    simpleNote: "calc_editor_simple_note",
    simpleLabel: "calc_editor_simple_label",
    simpleText: "calc_editor_simple_text",
    tripleName: "calc_editor_triple_name",
    followsPhrase: "calc_editor_follows_phrase",
    tripleNameNote: "calc_editor_triple_name_note",
    removeItem: "calc_editor_remove_item",
    shownNumber: "calc_editor_shown_number",
    valueNote: "calc_editor_value_note",
    phraseBox: "calc_editor_phrase_box",
    phraseBoxNote: "calc_editor_phrase_box_note",
    generalLabel: "calc_editor_general_label",
    generalHint: "calc_editor_general_hint",
    keyFigure: "calc_editor_key_figure",
    sideResults: "calc_editor_side_results",
    sideNote: "calc_editor_side_note",
    sidePhrase: "calc_editor_side_phrase",
    removeSide: "calc_editor_remove_side",
    addSide: "calc_editor_add_side",
    fieldType: "calc_editor_field_type",
    typeNumber: "calc_editor_type_number",
    typeLimits: "calc_editor_type_limits",
    minimum: "calc_editor_minimum",
    maximum: "calc_editor_maximum",
    step: "calc_editor_step",
    valuePhrases: "calc_editor_value_phrases",
    valuePhrasesNote: "calc_editor_value_phrases_note",
    valuePhrase: "calc_editor_value_phrase",
    removeValuePhrase: "calc_editor_remove_value_phrase",
    addValuePhrase: "calc_editor_add_value_phrase",
    options: "calc_editor_options",
    optionsNote: "calc_editor_options_note",
    optionPhrase: "calc_editor_option_phrase",
    optionLabel: "calc_editor_option_label",
    moveOptionUp: "calc_editor_move_option_up",
    removeOption: "calc_editor_remove_option",
    addOption: "calc_editor_add_option",
    optionsIsa: "calc_editor_options_isa",
    optionsIsaNote: "calc_editor_options_isa_note",
    isaOptionPhrase: "calc_editor_isa_option_phrase",
    addIsaOption: "calc_editor_add_isa_option",
    valueBased: "calc_editor_value_based",
    valueBasedNote: "calc_editor_value_based_note",
    selectedOn: "calc_editor_selected_on",
    firstOption: "calc_editor_first_option",
    usesNote: "calc_editor_uses_note",
    noOptions: "calc_editor_no_options",
    noValue: "calc_editor_no_value",
    legendClick: "calc_editor_legend_click",
    legendNumbers: "calc_editor_legend_numbers",
    noInputs: "calc_editor_no_inputs",
    noAssumptions: "calc_editor_no_assumptions",
    otherOperands: "calc_editor_other_operands",
    noRowGroups: "calc_editor_no_row_groups",
    noRows: "calc_editor_no_rows",
    rowsNote: "calc_editor_rows_note",
    formulasNote: "calc_editor_formulas_note",
    listHeading: "calc_editor_list_heading",
    kindHint: "calc_editor_kind_hint",
    phraseLabel: "calc_editor_phrase_label",
    phraseHint: "calc_editor_phrase_hint",
    optionOf: "calc_editor_option_of",
    textsIntro: "calc_editor_texts_intro",
    textsShared: "calc_editor_texts_shared",
    colTriple: "calc_editor_col_triple",
    colText: "calc_editor_col_text",
    checkBeforeSaving: "calc_editor_check_before_saving",
    noChangesSince: "calc_editor_no_changes_since",
    saveSends: "calc_editor_save_sends",
    addedTriples: "calc_editor_added_triples",
    changedTriples: "calc_editor_changed_triples",
    removedTriples: "calc_editor_removed_triples",
    values: "calc_editor_values",
    newWords: "calc_editor_new_words",
    changedFormulas: "calc_editor_changed_formulas",
    changedSources: "calc_editor_changed_sources",
    removed: "calc_editor_removed",
    discarded: "calc_editor_discarded",
    podAnswered: "calc_editor_pod_answered",
    podUnreachable: "calc_editor_pod_unreachable",
    savedChange: "calc_editor_saved_change",
    savedChanges: "calc_editor_saved_changes",
    saveRefused: "calc_editor_save_refused",
    relogin: "calc_editor_relogin",
    reloginLink: "calc_editor_relogin_link",
    noAnswer: "calc_editor_no_answer",
    ownVersion: "calc_editor_own_version",
    sharedVersion: "calc_editor_shared_version",
    notConfirmed: "calc_editor_not_confirmed",
    saveNotConfirmed: "calc_editor_save_not_confirmed",
    noLists: "calc_editor_no_lists",
    phraseNotFound: "calc_editor_phrase_not_found",
    verbUnknown: "calc_editor_verb_unknown",
    readFailed: "calc_editor_read_failed",
    enterName: "calc_editor_enter_name",
    unsavedLost: "calc_editor_unsaved_lost",
    loadAnyway: "calc_editor_load_anyway",
    cancel: "calc_editor_cancel",
    loaded: "calc_editor_loaded",
    offlineOnly: "calc_editor_offline_only",
    reading: "calc_editor_reading",
    notOnPod: "calc_editor_not_on_pod",
    readingId: "calc_editor_reading_id",
    unsavedFrom: "calc_editor_unsaved_from",
    restore: "calc_editor_restore",
    discard: "calc_editor_discard",
    restored: "calc_editor_restored"
};
const EDITOR_TEXTS = (function () {
    const el = document.getElementById(EDITOR_TEXTS_ID);
    const result = el ? JSON.parse(el.textContent) : {};
    return result;
})();

/* the translated text of the message id with its variables e.g. txt(TXT.loaded, {[VAR.phrase]: name}),
   or the message id itself, so that a missing text is seen */
function txt(txtId, vars) {
    let result = EDITOR_TEXTS[txtId] || txtId;
    Object.keys(vars || {}).forEach(function (key) {
        result = result.split(VAR_START + key + VAR_END).join(String(vars[key]));
    });
    return result;
}

/* the translated text of the message id as html */
function txtHtml(txtId, vars) {
    const result = esc(txt(txtId, vars));
    return result;
}

/* the translated text of a number e.g. "1 change" or "2 changes" */
function txtCount(oneId, manyId, count) {
    const result = txt(count === 1 ? oneId : manyId, {[VAR.count]: count});
    return result;
}

/* ------------------------------------------------------------------ */
/* the toolbar, the three columns and the toast of the editor           */
/* ------------------------------------------------------------------ */
document.getElementById(EDITOR_HOST_ID).innerHTML = [
    '<div class="bar">',
    '<div class="brand"><b>' + txtHtml(TXT.title) + '</b></div>',
    '<form class="phrasebar" id="phraseForm" autocomplete="off">',
    '<label for="phraseIn">' + txtHtml(TXT.for) + '</label>',
    '<input class="inp" id="phraseIn" list="phraseList" placeholder="' + txtHtml(TXT.phrasePlaceholder) + '" spellcheck="false">',
    '<button class="btn primary" type="submit" id="btnLoad">' + txtHtml(TXT.load) + '</button>',
    '</form>',
    '<div class="tools">',
    '<span class="chip" id="srcChip">' + txtHtml(TXT.loading) + '</span>',
    '<span class="chip count" id="changeCount">' + txtHtml(TXT.noChanges) + '</span>',
    '<span class="chip warn" id="warnCount" hidden></span>',
    '<button class="btn" id="btnUndo" title="' + txtHtml(TXT.undoTip) + '" disabled>' + txtHtml(TXT.undo) + '</button>',
    '<button class="btn" id="btnRedo" title="' + txtHtml(TXT.redoTip) + '" disabled>' + txtHtml(TXT.redo) + '</button>',
    '<button class="btn" id="btnReset" title="' + txtHtml(TXT.discardTip) + '">' + txtHtml(TXT.discardChanges) + '</button>',
    '<a class="btn" id="btnView" target="_blank" rel="noopener" hidden>' + txtHtml(TXT.viewPage) + '</a>',
    '<button class="btn" id="btnExport" title="' + txtHtml(TXT.exportTip) + '" disabled>' + txtHtml(TXT.export) + '</button>',
    '<button class="btn" id="btnImport" title="' + txtHtml(TXT.importTip) + '" hidden>' + txtHtml(TXT.import) + '</button>',
    '<input type="file" id="importFile" accept=".json,application/json" hidden>',
    '<a class="btn" id="btnImportDocs" target="_blank" rel="noopener" title="' + txtHtml(TXT.importDocsTip) + '" hidden>' + txtHtml(TXT.importDocs) + '</a>',
    '<button class="btn primary" id="btnSave" disabled>' + txtHtml(TXT.save) + '</button>',
    '</div>',
    '</div>',
    '<div id="noticeHost"></div>',
    '<div class="work">',
    '<div class="col tree-col">',
    '<div class="col-head"><h2>' + txtHtml(TXT.pageStructure) + '</h2><span class="chip" id="itemCount"></span></div>',
    '<div id="tree"></div>',
    '</div>',
    '<div class="col insp-col">',
    '<div class="col-head"><h2>' + txtHtml(TXT.settings) + '</h2></div>',
    '<div id="insp" class="insp"></div>',
    '<div class="formula-editor" id="calcFormulaEditor" hidden></div>',
    '</div>',
    '<div class="col preview-col">',
    '<div class="tabs" role="tablist">',
    '<button class="tab" role="tab" id="tab-page" aria-selected="true" data-tab="page">' + txtHtml(TXT.tabPage) + '</button>',
    '<button class="tab" role="tab" id="tab-texts" aria-selected="false" data-tab="texts">' + txtHtml(TXT.tabTexts) + '</button>',
    '<button class="tab" role="tab" id="tab-changes" aria-selected="false" data-tab="changes">' + txtHtml(TXT.tabChanges) + '</button>',
    '<button class="tab" role="tab" id="tab-json" aria-selected="false" data-tab="json">' + txtHtml(TXT.tabJson) + '</button>',
    '<button class="tab" role="tab" id="tab-pdf" aria-selected="false" data-tab="pdf">' + txtHtml(TXT.tabPdf) + '</button>',
    '</div>',
    '<div class="pane" id="pane"></div>',
    '<div class="formula-editor" id="calcFormulaCompare" hidden></div>',
    '</div>',
    '</div>',
    '<div class="toast" id="toast"></div>',
    '<datalist id="phraseList"></datalist>'
].join("");

/* ------------------------------------------------------------------ */
/* keywords of the calculator view and of the process catch fields      */
/* (calculator_keywords.json, process_catch_fields.json)                */
/* ------------------------------------------------------------------ */
const KW = {
    label: "calculator label",
    hint: "calculator hint",
    input: "calculator input",
    assumption: "calculator assumption",
    column: "calculator result column",
    rowgroup: "calculator row group",
    detail: "calculator detail table",
    argument: "calculator argument",
    verdict: "calculator verdict",
    sensitivity: "calculator sensitivity",
    cell: "calculator cell",
    preset: "calculator preset",
    scale: "calculator scale",
    note: "calculator note",
    more: "calculator more",
    highlight: "calculator highlight",
    signed: "calculator signed",
    simple: "calculator simple"
};
const KW_SET = new Set(Object.values(KW));
/* every keyword is a triple from this root, also a proposed one that the editor does not edit yet */
const KW_ROOT = "calculator (system)";
const FIELD = {
    number: "number with limits",
    selector: "phrase selector",
    valueBased: "field phrase selector value based",
    valuePhrases: "field value phrases",
    min: "field limit down",
    max: "field limit up",
    step: "field step"
};
const FIELD_VALUE_KW = new Set([FIELD.min, FIELD.max, FIELD.step]);
/* the phrase type names of the api that make a triple a unit of a number */
const UNIT_TYPES = new Set(["measure unit", "format percent"]);
const FOLLOW = "is follower of";
const HAS = "has a";
const WITH = "with";
/* the name of the verb "is", for which the pod creates the name of a triple as "from (to)" */
const IS_A = "is a";
/* the roles of the two phrases that the verdict compares, in their order, which also end the names of their triples */
const COMPARED_ROLES = ["result", "threshold"];
/* the roles of the results of a cell of the sensitivity table: the number in the cell and the one in brackets */
const CELL_ROLES = ["main", "change"];
/* the verbs from the reason to the claim of an argument, pro first like the page, the same as verbs SUPPORTS and LIMITS */
const ARGUMENT_SIDES = [{verb: "supports", txt: TXT.argumentPro}, {verb: "limits", txt: TXT.argumentContra}];
/* the settings of the calculator page, which the preview gets, the same as system_page CALC_PAGE_SETTINGS_ID */
const PAGE_SETTINGS_ID = "calcPageSettings";
/* the host of the preview has the style of the calculator page, the same as view_styles USE_CASE */
const PREVIEW_STYLE = "use-case";
/* ... and of the simple page, the same as view_styles USE_CASE_SIMPLE */
const PREVIEW_STYLE_SIMPLE = "use-case simple";
/* the attribute of a part of the preview with the name of the triple that defines it, the same as in calculator_json.js */
const PART_ATTR = "data-part";

/* the ten lists of a calculator page, in the order of the page: the arguments are below the title above the inputs,
   the presets in the panel of the inputs, the verdict on top of the results, the sensitivity table below them and the
   notes below the detail tables; a list without heading on the page has none in the page settings;
   simple: the simple page shows the short label of the list, simpleText: also its short text */
const LISTS = [
    {key: "argument", kw: KW.argument, title: txt(TXT.listArguments), suffix: "arguments", fallback: "", simple: true},
    {key: "input", kw: KW.input, title: txt(TXT.inputs), suffix: "inputs", fallback: txt(TXT.inputs), simple: true},
    {key: "preset", kw: KW.preset, title: txt(TXT.listPresets), suffix: "presets", fallback: "", noHeading: true},
    {key: "assumption", kw: KW.assumption, title: txt(TXT.assumptions), suffix: "assumptions", fallback: txt(TXT.assumptions), simple: true, simpleText: true},
    {key: "verdict", kw: KW.verdict, title: txt(TXT.listVerdict), suffix: "verdict", fallback: "", noHeading: true, simple: true},
    {key: "column", kw: KW.column, title: txt(TXT.listColumns), suffix: "result columns", fallback: "", simple: true},
    {key: "rowgroup", kw: KW.rowgroup, title: txt(TXT.listRowgroups), suffix: "row groups", fallback: ""},
    {key: "sensitivity", kw: KW.sensitivity, title: txt(TXT.listSensitivity), suffix: "sensitivity", fallback: ""},
    {key: "detail", kw: KW.detail, title: txt(TXT.listDetails), suffix: "detail tables", fallback: ""},
    {key: "note", kw: KW.note, title: txt(TXT.listNotes), suffix: "notes", fallback: ""}
];

/* what each kind of item is, which verb links it to its parent, which sub-items it can have and if the simple page
   can show it (simple) with a short text (simpleText) */
const KIND = {
    input: {name: txt(TXT.kindInput), verb: HAS, kids: [], prefix: "input", field: true, hint: true, simple: true},
    assumption: {name: txt(TXT.kindAssumption), verb: HAS, kids: [], prefix: "assumption", field: true, hint: true, simple: true},
    column: {name: txt(TXT.kindColumn), verb: HAS, kids: [], prefix: "column"},
    rowgroup: {name: txt(TXT.kindRowgroup), verb: HAS, kids: ["row"], prefix: "rows", signed: true},
    row: {name: txt(TXT.kindRow), verb: HAS, kids: ["filter"], prefix: "row", hint: true, highlight: true, side: true, simple: true},
    filter: {name: txt(TXT.kindFilter), verb: WITH, kids: [], prefix: null, highlight: false, side: true},
    detail: {name: txt(TXT.kindDetail), verb: HAS, kids: ["dcol", "dextra"], prefix: "detail"},
    dcol: {name: txt(TXT.kindDcol), verb: HAS, kids: ["dfilter"], prefix: "detail column"},
    dextra: {name: txt(TXT.kindDextra), verb: WITH, kids: [], prefix: null, highlight: true},
    dfilter: {name: txt(TXT.kindDfilter), verb: WITH, kids: [], prefix: null},
    sub: {name: txt(TXT.kindSub), verb: HAS, kids: [], prefix: null},
    argument: {name: txt(TXT.kindArgument), verb: HAS, kids: [], prefix: "argument", simple: true, simpleText: true},
    verdict: {name: txt(TXT.kindVerdict), verb: HAS, kids: [], prefix: "verdict", hint: true, simple: true},
    sensitivity: {name: txt(TXT.kindSaxis), verb: HAS, kids: ["slevel"], prefix: "sensitivity"},
    slevel: {name: txt(TXT.kindSlevel), verb: HAS, kids: [], prefix: null},
    preset: {name: txt(TXT.kindPreset), verb: HAS, kids: [], prefix: "preset", hint: true, simple: true, simpleText: true},
    // the text of a note is the description of its triple
    note: {name: txt(TXT.kindNote), verb: HAS, kids: [], prefix: "note", text: true}
};
const ADD_TEXT = {
    preset: txt(TXT.addPreset),
    note: txt(TXT.addNote),
    argument: txt(TXT.addArgument),
    verdict: txt(TXT.addVerdict),
    sensitivity: txt(TXT.addSaxis),
    slevel: txt(TXT.addSlevel),
    input: txt(TXT.addInput),
    assumption: txt(TXT.addAssumption),
    column: txt(TXT.addColumn),
    rowgroup: txt(TXT.addRowgroup),
    row: txt(TXT.addRow),
    filter: txt(TXT.addFilter),
    detail: txt(TXT.addDetail),
    dcol: txt(TXT.addDcol),
    dextra: txt(TXT.addDextra),
    dfilter: txt(TXT.addFilter)
};

/* ------------------------------------------------------------------ */
/* small helpers                                                        */
/* ------------------------------------------------------------------ */
let uidCounter = 0;

function uid() {
    uidCounter = uidCounter + 1;
    const result = "n" + uidCounter;
    return result;
}

function esc(s) {
    const text = String(s === undefined || s === null ? "" : s);
    const result = text.replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/"/g, "&quot;");
    return result;
}

function cap(s) {
    const text = String(s || "");
    const result = text.charAt(0).toUpperCase() + text.slice(1);
    return result;
}

function clone(o) {
    const result = JSON.parse(JSON.stringify(o));
    return result;
}

function newProp(src, name, text) {
    const result = {src: src, name: name, text: text || ""};
    return result;
}

function newFlag(src, name, on) {
    const result = {src: src, name: name, on: Boolean(on)};
    return result;
}

/* the simple page setting of an item, a list or the page: if it is shown there, its short label and its short text */
function newSimple(src, name, on, text) {
    const result = {src: src, name: name, on: on, label: text || "", hint: newProp(null, null, "")};
    return result;
}

/* a dependent triple keeps its name only if it differs from the mechanical name */
function customName(actual, expected) {
    let result = null;
    if (actual && actual !== expected) {
        result = actual;
    }
    return result;
}

function stableId(obj) {
    const text = JSON.stringify(obj);
    let h = 0;
    for (let i = 0; i < text.length; i = i + 1) {
        h = (h * 31 + text.charCodeAt(i)) | 0;
    }
    const result = (h >>> 0).toString(36);
    return result;
}

function bindAttr(obj) {
    const result = esc(JSON.stringify(obj));
    return result;
}

/* ------------------------------------------------------------------ */
/* the loaded file                                                      */
/* ------------------------------------------------------------------ */
let DOC = null;          /* the triples and values as loaded, never changed */
let DOC_NAME = "";
/* where the data comes from: the api of a zukunft.com pod or the embedded demo file */
const SOURCE = {
    mode: "demo",
    online: false,
    base: "",
    root: "",
    pageId: 0,
    seedUsed: false,
    phraseIds: new Map(),
    verbIds: new Map()
};
/* the walk of the phraseData api that sends the triples on the from side of a phrase (url_var::PHRASE_DATA_WALK_FROM) */
const PHRASE_DATA_WALK_FROM = "pwf";
/* the api that saves the changes of a message (cfg/import/update_put.php) */
const UPDATE_PUT_ROUTE = "updatePut";
/* the header of a change with the session token of the page (api::CSRF_TOKEN_HEADER, url_var::SESSION_TOKEN) */
const CSRF_HEADER = "X-CSRF-Token";
const SESSION_TOKEN_NAME = "token";
/* the status of a change that the pod has not accepted for the session e.g. without its token (controller::not_permitted) */
const HTTP_UNAUTHORIZED = 401;
/* the urls of the page by their key, e.g. the login with the editor as the way back (system_page::CALC_EDITOR_LINKS_ID) */
const EDITOR_LINKS_ID = "calcEditorLinks";
const LINK_LOGIN = "login";
/* the format of the json file, the same as system_page CALC_EDITOR_DOCS */
const LINK_DOCS = "docs";
let saving = false;
let IDX = null;          /* lookup indexes of the loaded file */
let MANAGED = null;      /* the triple and value indexes that the editor owns */
let state = null;        /* the editable model */
let selected = "page";
let activeTab = "page";
/* the lists of the page structure that the user has opened; on startup only the inputs are open, so the arguments
   above them are collapsed */
const openLists = new Set(["input"]);
const history = {undo: [], redo: [], lastKey: "", lastTime: 0};

function buildIndex(doc) {
    const T = doc.triples || [];
    const byFrom = new Map();
    const byName = new Map();
    const known = new Set();
    const symbolFor = new Map();
    const unitNames = typeUnits();
    T.forEach(function (t, i) {
        if (!byFrom.has(t.from)) {
            byFrom.set(t.from, []);
        }
        byFrom.get(t.from).push(i);
        if (t.name) {
            byName.set(t.name, i);
            known.add(t.name);
        }
        known.add(t.from);
        known.add(t.to);
        if (t.verb === "is symbol for") {
            symbolFor.set(t.to, t.from);
        }
        if (UNIT_TYPES.has(t.type)) {
            unitNames.add(t.name || (t.from + " " + t.verb + " " + t.to));
        }
    });
    (doc.words || []).forEach(function (w) {
        known.add(w.name);
    });
    (doc.values || []).forEach(function (v) {
        (v.words || []).forEach(function (w) {
            known.add(w);
        });
    });
    KW_SET.forEach(function (k) {
        known.delete(k);
    });
    const pool = [];
    (doc.values || []).forEach(function (v, i) {
        pool.push({words: v.words || [], number: v.number, source: v.source, vidx: i});
    });
    (doc.results || []).forEach(function (c) {
        pool.push({words: c.words || [], number: c.number, calc: true, formula: c.formula});
    });
    const result = {
        T: T,
        byFrom: byFrom,
        byName: byName,
        known: known,
        symbolFor: symbolFor,
        unitNames: unitNames,
        pool: pool
    };
    return result;
}

/* the name of the page phrase, which the api sends as the first phrase of the selection */
function selectionName(doc) {
    const sel = (doc.selection || [])[0] || {};
    const result = sel.name || "";
    return result;
}

/* the phrase id of the page phrase: the selection names a triple by its triple id, so the triples of the data say if it is one */
function selectionId(doc) {
    const sel = (doc.selection || [])[0] || {};
    const isTriple = (doc.triples || []).some(function (t) {
        return t.name === sel.name;
    });
    const result = isTriple ? -Math.abs(Number(sel.id)) : Number(sel.id);
    return result;
}

/* the field keyword of a limit value e.g. "field step" of "PV capacity, field step", in any order of the words */
function fieldKeyword(w) {
    let result = "";
    if (w.length === 2) {
        result = w.find(function (x) {
            return FIELD_VALUE_KW.has(x);
        }) || "";
    }
    return result;
}

function fromList(name) {
    const result = IDX.byFrom.get(name) || [];
    return result;
}

/* the phrase settings that are true wherever the phrase is shown (rule 6 and 9) */
function emptyPhrase() {
    const result = {
        label: newProp(null, null, ""),
        hint: newProp(null, null, ""),
        more: newProp(null, null, ""),
        simple: newSimple(null, null, false, ""),
        highlight: newFlag(null, null, false),
        side: [],
        field: {
            type: "", typeSrc: null, typeName: null,
            valueBased: false, vbSrc: null, vbName: null,
            limits: {min: {vsrc: null, num: ""}, max: {vsrc: null, num: ""}, step: {vsrc: null, num: ""}},
            valuePhrases: [],
            options: [],
            isa: [],
            uses: {src: null, name: null, to: ""}
        }
    };
    return result;
}

function phrase(name) {
    if (!state.phrases[name]) {
        state.phrases[name] = emptyPhrase();
    }
    const result = state.phrases[name];
    return result;
}

/* ------------------------------------------------------------------ */
/* parse: from the triples of the use case file to the editable model    */
/* ------------------------------------------------------------------ */
function sortChain(nodes, prevOf, nameOf) {
    const byName = new Map();
    nodes.forEach(function (n) {
        byName.set(nameOf(n), n);
    });
    const next = new Map();
    const heads = [];
    nodes.forEach(function (n) {
        const prev = prevOf(n);
        if (prev && byName.has(prev) && prev !== nameOf(n)) {
            if (!next.has(prev)) {
                next.set(prev, []);
            }
            next.get(prev).push(n);
        } else {
            heads.push(n);
        }
    });
    const out = [];
    const seen = new Set();

    function visit(n) {
        if (!seen.has(n)) {
            seen.add(n);
            out.push(n);
            (next.get(nameOf(n)) || []).forEach(visit);
        }
    }

    heads.forEach(visit);
    nodes.forEach(visit);
    return out;
}

function childKind(parentKind, verb) {
    const map = {
        rowgroup: {"has a": "row"},
        row: {"with": "filter"},
        sensitivity: {"has a": "slevel"},
        detail: {"has a": "dcol", "with": "dextra"},
        dcol: {"with": "dfilter"}
    };
    let result = "sub";
    if (map[parentKind] && map[parentKind][verb]) {
        result = map[parentKind][verb];
    }
    return result;
}

/* a triple to a keyword is a list or a property and never an item, like calculator::is_keyword */
function isKeyword(name) {
    const j = IDX.byName.get(name);
    const fromRoot = j !== undefined && IDX.T[j].from === KW_ROOT;
    const result = KW_SET.has(name) || fromRoot;
    return result;
}

/* the simple page setting of the triple i of the owner with the short label as its description and its short text */
function parseSimple(i, owner, used) {
    const t = IDX.T[i];
    const result = newSimple(i, customName(t.name, owner + " simple"), true, t.description);
    used.add(i);
    fromList(t.name).forEach(function (j) {
        const c = IDX.T[j];
        if (c.verb === HAS && c.to === KW.hint) {
            result.hint = newProp(j, customName(c.name, t.name + " hint"), c.description || "");
            used.add(j);
        }
    });
    return result;
}

function parseNode(i, kind, used) {
    const T = IDX.T;
    const t = T[i];
    used.add(i);
    const node = {
        uid: uid(), kind: kind, src: i, name: t.name || "", nameAuto: false, verb: t.verb, to: t.to,
        label: newProp(null, null, ""), hint: newProp(null, null, ""), simple: newSimple(null, null, false, ""),
        highlight: newFlag(null, null, false), signed: newFlag(null, null, false),
        orderSrc: null, orderName: null, orderPrev: null, children: []
    };
    const kidIdx = [];
    fromList(t.name).forEach(function (j) {
        const c = T[j];
        if (c.verb === FOLLOW) {
            node.orderSrc = j;
            node.orderName = customName(c.name, t.name + " order");
            node.orderPrev = c.to;
            used.add(j);
        } else if (c.verb === HAS && c.to === KW.label) {
            node.label = newProp(j, customName(c.name, t.name + " label"), c.description || "");
            used.add(j);
        } else if (c.verb === HAS && c.to === KW.hint) {
            node.hint = newProp(j, customName(c.name, t.name + " hint"), c.description || "");
            used.add(j);
        } else if (c.verb === HAS && c.to === KW.highlight) {
            node.highlight = newFlag(j, customName(c.name, t.name + " highlight"), true);
            used.add(j);
        } else if (c.verb === HAS && c.to === KW.signed) {
            node.signed = newFlag(j, customName(c.name, t.name + " signed"), true);
            used.add(j);
        } else if (c.verb === HAS && c.to === KW.simple) {
            node.simple = parseSimple(j, t.name, used);
        } else if ((c.verb === HAS || c.verb === WITH) && !isKeyword(c.to) && c.name) {
            kidIdx.push(j);
        }
    });
    if (kind === "argument") {
        node.claim = parseClaim(t.to, used);
    }
    if (KIND[kind].text) {
        node.text = t.description || "";
    }
    const kids = kidIdx.map(function (j) {
        return parseNode(j, childKind(kind, T[j].verb), used);
    });
    node.children = sortChain(kids, function (n) {
        return n.orderPrev;
    }, function (n) {
        return n.name;
    });
    return node;
}

/* the name of a claim triple that is named by its parts, like the backend triple::generate_name for every verb except is */
function claimAutoName(from, verb, to) {
    const result = from + " " + verb + " " + to;
    return result;
}

/* the claim of an argument e.g. "supply gap supports lifting the NPP ban" with its text and its label, which belong to the
   argument, so that a removed argument removes them too; null if the data has no triple of that name */
function parseClaim(name, used) {
    const j = IDX.byName.get(name);
    let result = null;
    if (j !== undefined) {
        const c = IDX.T[j];
        used.add(j);
        result = {
            src: j, name: c.name, nameAuto: c.name === claimAutoName(c.from, c.verb, c.to),
            from: c.from, verb: c.verb, to: c.to, text: c.description || "",
            label: newProp(null, null, ""), hint: newProp(null, null, "")
        };
        fromList(c.name).forEach(function (k) {
            const p = IDX.T[k];
            if (p.verb === HAS && p.to === KW.label) {
                result.label = newProp(k, customName(p.name, c.name + " label"), p.description || "");
                used.add(k);
            } else if (p.verb === HAS && p.to === KW.hint) {
                result.hint = newProp(k, customName(p.name, c.name + " hint"), p.description || "");
                used.add(k);
            }
        });
    }
    return result;
}

/* a new claim argues about the claim of the other arguments e.g. lifting the NPP ban, pro by default */
function newClaim() {
    let target = "";
    walkAll(function (n) {
        if (!target && n.claim) {
            target = n.claim.to;
        }
    });
    const result = {
        src: null, name: "", nameAuto: true, from: "", verb: ARGUMENT_SIDES[0].verb, to: target, text: "",
        label: newProp(null, null, ""), hint: newProp(null, null, "")
    };
    return result;
}

function parseDoc(doc) {
    IDX = buildIndex(doc);
    const T = IDX.T;
    const used = new Set();
    const usedValues = new Set();
    const page = selectionName(doc);
    let base = "";
    T.forEach(function (t) {
        // not by a note, because the verdict has a note of its own
        if (!base && t.verb === HAS && LISTS.some(function (L) {
            return L.kw === t.to && L.key !== "note";
        })) {
            base = t.from;
        }
    });
    if (!base) {
        const pageTriple = IDX.byName.has(page) ? T[IDX.byName.get(page)] : null;
        if (pageTriple) {
            base = pageTriple.from;
        } else {
            base = page;
        }
    }
    const model = {base: base, page: page, lists: {}, phrases: {}, valueEdits: {}, formulaEdits: {}, sourceEdits: {}};
    state = model;
    const itemNames = new Set();
    LISTS.forEach(function (L) {
        // the scale, the note and the compared result and threshold belong to the verdict box below its states,
        // the hint and the results of a cell to the sensitivity table
        const group = {
            src: null, name: null, label: newProp(null, null, ""), hint: newProp(null, null, ""),
            simple: newSimple(null, null, false, ""),
            scale: newProp(null, null, ""), note: newProp(null, null, ""), compared: [],
            cellSrc: null, cellName: null, cells: [], items: []
        };
        fromList(base).forEach(function (i) {
            const t = T[i];
            if (group.src === null && t.verb === HAS && t.to === L.kw) {
                group.src = i;
                group.name = customName(t.name, base + " " + L.suffix);
                used.add(i);
            }
        });
        if (group.src !== null) {
            const gname = T[group.src].name;
            itemNames.add(gname);
            const nodes = [];
            const compared = [];
            const cells = [];
            fromList(gname).forEach(function (j) {
                const c = T[j];
                if (c.verb === HAS && c.to === KW.label) {
                    group.label = newProp(j, customName(c.name, gname + " label"), c.description || "");
                    used.add(j);
                } else if (c.verb === HAS && c.to === KW.simple) {
                    group.simple = parseSimple(j, gname, used);
                } else if (c.verb === HAS && c.to === KW.scale) {
                    group.scale = newProp(j, customName(c.name, gname + " scale"), c.description || "");
                    used.add(j);
                } else if (c.verb === HAS && c.to === KW.note) {
                    group.note = newProp(j, customName(c.name, gname + " note"), c.description || "");
                    used.add(j);
                } else if (L.key === "verdict" && c.verb === WITH && !isKeyword(c.to) && c.name) {
                    compared.push(parseNode(j, "sub", used));
                } else if (c.verb === HAS && c.to === KW.hint) {
                    group.hint = newProp(j, customName(c.name, gname + " hint"), c.description || "");
                    used.add(j);
                } else if (c.verb === HAS && c.to === KW.cell) {
                    group.cellSrc = j;
                    group.cellName = customName(c.name, gname + " cells");
                    used.add(j);
                    fromList(c.name).forEach(function (k) {
                        if (T[k].verb === HAS && !isKeyword(T[k].to) && T[k].name) {
                            cells.push(parseNode(k, "sub", used));
                        }
                    });
                } else if (c.verb === HAS && !isKeyword(c.to) && c.name) {
                    nodes.push(parseNode(j, L.key, used));
                }
            });
            group.compared = sortChain(compared, function (n) {
                return n.orderPrev;
            }, function (n) {
                return n.name;
            });
            group.cells = sortChain(cells, function (n) {
                return n.orderPrev;
            }, function (n) {
                return n.name;
            });
            group.items = sortChain(nodes, function (n) {
                return n.orderPrev;
            }, function (n) {
                return n.name;
            });
        }
        model.lists[L.key] = group;
    });
    walkAll(function (n) {
        itemNames.add(n.name);
    });

    /* field type and value based selector */
    T.forEach(function (t, i) {
        if (!used.has(i) && t.verb === "can be" && (t.to === FIELD.number || t.to === FIELD.selector)) {
            const f = phrase(t.from).field;
            f.type = t.to;
            f.typeSrc = i;
            f.typeName = customName(t.name, "field " + t.from);
            used.add(i);
        }
        if (!used.has(i) && t.verb === "can be" && t.to === FIELD.valueBased) {
            const f = phrase(t.from).field;
            f.valueBased = true;
            f.vbSrc = i;
            f.vbName = customName(t.name, t.from + " options");
            used.add(i);
        }
    });
    /* field value phrases: X has a P (named), and that triple can be field value phrases */
    T.forEach(function (t, i) {
        if (!used.has(i) && t.verb === "can be" && t.to === FIELD.valuePhrases && IDX.byName.has(t.from)) {
            const j = IDX.byName.get(t.from);
            const p = T[j];
            phrase(p.from).field.valuePhrases.push({
                uid: uid(),
                src: j,
                name: p.name,
                to: p.to,
                fvpSrc: i,
                fvpName: t.name || null
            });
            used.add(i);
            used.add(j);
        }
    });
    /* selector options: X has a O, named "X option ..." */
    T.forEach(function (t, i) {
        if (!used.has(i) && t.verb === HAS && t.name && t.name.indexOf(t.from + " option ") === 0) {
            const opt = {
                uid: uid(),
                src: i,
                name: t.name,
                nameAuto: false,
                to: t.to,
                label: newProp(null, null, ""),
                orderSrc: null,
                orderName: null,
                orderPrev: null
            };
            used.add(i);
            fromList(t.name).forEach(function (j) {
                const c = T[j];
                if (c.verb === HAS && c.to === KW.label) {
                    opt.label = newProp(j, customName(c.name, t.name + " label"), c.description || "");
                    used.add(j);
                } else if (c.verb === FOLLOW) {
                    opt.orderSrc = j;
                    opt.orderName = customName(c.name, t.name + " order");
                    opt.orderPrev = c.to;
                    used.add(j);
                }
            });
            phrase(t.from).field.options.push(opt);
        }
    });
    Object.keys(model.phrases).forEach(function (x) {
        const f = model.phrases[x].field;
        f.options = sortChain(f.options, function (o) {
            return o.orderPrev;
        }, function (o) {
            return o.name;
        });
    });
    /* "is a" options of a phrase selector, e.g. residual mix is a replacement mix */
    Object.keys(model.phrases).forEach(function (x) {
        const f = model.phrases[x].field;
        if (f.type === FIELD.selector) {
            T.forEach(function (t, i) {
                if (!used.has(i) && t.verb === "is a" && t.to === x) {
                    f.isa.push({
                        uid: uid(),
                        src: i,
                        name: t.name || null,
                        from: t.from,
                        orderSrc: null,
                        orderName: null,
                        orderPrev: null
                    });
                    used.add(i);
                }
            });
            const fromSet = new Set(f.isa.map(function (o) {
                return o.from;
            }));
            f.isa.forEach(function (o) {
                fromList(o.from).forEach(function (j) {
                    const c = T[j];
                    if (!used.has(j) && c.verb === FOLLOW && fromSet.has(c.to)) {
                        o.orderSrc = j;
                        o.orderName = customName(c.name, o.from + " order");
                        o.orderPrev = c.to;
                        used.add(j);
                    }
                });
            });
            f.isa = sortChain(f.isa, function (o) {
                return o.orderPrev;
            }, function (o) {
                return o.from;
            });
        }
    });
    /* the option that the page phrase uses */
    fromList(page).forEach(function (i) {
        const t = T[i];
        if (t.verb === "uses") {
            Object.keys(model.phrases).forEach(function (x) {
                const f = model.phrases[x].field;
                const hit = f.options.some(function (o) {
                    return o.to === t.to;
                }) || f.isa.some(function (o) {
                    return o.from === t.to;
                });
                if (hit && f.uses.src === null) {
                    f.uses = {src: i, name: customName(t.name, x + " of the " + page), to: t.to};
                    used.add(i);
                }
            });
        }
    });
    /* side results, labels, hints and highlights of phrases */
    T.forEach(function (t, i) {
        if (!used.has(i) && t.verb === HAS && t.name && t.name.indexOf(t.from + " side result") === 0 && !itemNames.has(t.from)) {
            phrase(t.from).side.push({
                uid: uid(),
                src: i,
                name: customName(t.name, t.from + " side result"),
                to: t.to
            });
            used.add(i);
        }
    });
    /* the simple page settings first, because their short text is a hint triple too */
    T.forEach(function (t, i) {
        if (!used.has(i) && t.verb === HAS && t.to === KW.simple && !itemNames.has(t.from)) {
            phrase(t.from).simple = parseSimple(i, t.from, used);
        }
    });
    T.forEach(function (t, i) {
        if (!used.has(i) && t.verb === HAS && !itemNames.has(t.from)) {
            if (t.to === KW.label) {
                phrase(t.from).label = newProp(i, customName(t.name, t.from + " label"), t.description || "");
                used.add(i);
            } else if (t.to === KW.hint) {
                phrase(t.from).hint = newProp(i, customName(t.name, t.from + " hint"), t.description || "");
                used.add(i);
            } else if (t.to === KW.more) {
                phrase(t.from).more = newProp(i, customName(t.name, t.from + " more"), t.description || "");
                used.add(i);
            } else if (t.to === KW.highlight) {
                phrase(t.from).highlight = newFlag(i, customName(t.name, t.from + " highlight"), true);
                used.add(i);
            }
        }
    });
    /* limits and step of the fields */
    (doc.values || []).forEach(function (v, i) {
        const w = v.words || [];
        const kw = fieldKeyword(w);
        if (kw) {
            const f = phrase(w.find(function (x) {
                return x !== kw;
            })).field;
            const key = kw === FIELD.min ? "min" : (kw === FIELD.max ? "max" : "step");
            f.limits[key] = {vsrc: i, num: String(v.number)};
            usedValues.add(i);
        }
    });
    MANAGED = {triples: used, values: usedValues};
    return model;
}

/* ------------------------------------------------------------------ */
/* tree helpers                                                         */
/* ------------------------------------------------------------------ */
function walkAll(fn) {
    function walk(nodes, parent, listKey) {
        nodes.forEach(function (n, i) {
            fn(n, parent, listKey, nodes, i);
            walk(n.children, n, listKey);
        });
    }

    LISTS.forEach(function (L) {
        walk(state.lists[L.key].items, null, L.key);
    });
}

function findNode(id) {
    let result = null;
    walkAll(function (n, parent, listKey, arr, i) {
        if (n.uid === id) {
            result = {node: n, parent: parent, listKey: listKey, arr: arr, index: i};
        }
    });
    return result;
}

function groupName(listKey) {
    const L = LISTS.find(function (x) {
        return x.key === listKey;
    });
    const g = state.lists[listKey];
    let result = state.base + " " + L.suffix;
    if (g.src !== null) {
        result = IDX.T[g.src].name;
        if (g.name) {
            result = g.name;
        }
    }
    return result;
}

function allNames() {
    const names = new Set(IDX.known);
    walkAll(function (n) {
        names.add(n.name);
    });
    return names;
}

function conventionalName(node, parentName) {
    const prefix = KIND[node.kind].prefix;
    // an argument is named after its reason, because its claim already names the side and the claim argued about
    const to = (node.claim ? node.claim.from : node.to) || "…";
    let result = "";
    if (prefix) {
        result = state.base + " " + prefix + " " + to;
    } else if (node.kind === "dextra" || node.kind === "slevel") {
        result = parentName + " " + to;
    } else {
        result = parentName + " filter";
    }
    return result;
}

function uniqueName(wanted, self) {
    const names = allNames();
    if (self) {
        names.delete(self.name);
    }
    let result = wanted;
    let n = 2;
    while (names.has(result)) {
        result = wanted + " " + n;
        n = n + 1;
    }
    return result;
}

function parentNameOf(hit) {
    let result = groupName(hit.listKey);
    if (hit.parent) {
        result = hit.parent.name;
    }
    return result;
}

function refreshAutoName(hit) {
    if (hit.node.nameAuto) {
        const oldName = hit.node.name;
        hit.node.name = uniqueName(conventionalName(hit.node, parentNameOf(hit)), hit.node);
        renameRefs(oldName, hit.node.name);
    }
}

/* the order triples point to the item before by name, so a rename moves those pointers too */
function renameRefs(oldName, newName) {
    if (oldName !== newName) {
        walkAll(function (n) {
            if (n.orderPrev === oldName) {
                n.orderPrev = newName;
            }
        });
    }
}

/* ------------------------------------------------------------------ */
/* inherited texts and flags (rule 6 and 8)                             */
/* ------------------------------------------------------------------ */
function phraseText(name, key) {
    let result = "";
    const p = state.phrases[name];
    if (p && p[key] && p[key].text) {
        result = p[key].text;
    }
    return result;
}

function phraseFlag(name) {
    let result = false;
    const p = state.phrases[name];
    if (p && p.highlight.on) {
        result = true;
    }
    return result;
}

/* the source of a text or flag that the item sets itself, which is never shown as such (see fromText) */
const FROM_ITEM = "item";

/* where a text or flag comes from as shown e.g. "this item" or "the phrase “autarky”" */
function fromText(from) {
    const result = from === FROM_ITEM ? txt(TXT.fromItem) : from;
    return result;
}

function labelInfo(node, parent) {
    let result = {text: cap(node.claim ? node.claim.from : node.to), from: txt(TXT.fromPhraseName)};
    // the label of an argument belongs to its claim, which the page shows like the label of a phrase
    const ph = node.claim ? node.claim.label.text : phraseText(node.to, "label");
    const own = node.label.text;
    let other = "";
    if (parent && parent.kind === "rowgroup" && IDX.byName.has(node.to)) {
        const tr = IDX.T[IDX.byName.get(node.to)];
        if (tr.from === parent.to) {
            other = tr.to;
        }
    }
    if (own) {
        result = {text: own, from: FROM_ITEM};
    } else if (ph) {
        result = {text: ph, from: txt(TXT.fromPhraseLabel, {[VAR.phrase]: node.to})};
    } else if (other) {
        const otherLabel = phraseText(other, "label");
        if (otherLabel) {
            result = {
                text: otherLabel,
                from: txt(TXT.fromOtherLabel, {[VAR.phrase]: other})
            };
        } else {
            result = {
                text: cap(other),
                from: txt(TXT.fromOtherName, {[VAR.phrase]: other})
            };
        }
    }
    if (!node.to && !own) {
        result = {text: txt(TXT.noPhraseYet), from: txt(TXT.fromNothing)};
    }
    return result;
}

function hintInfo(node) {
    let result = {text: "", from: ""};
    const ph = phraseText(node.to, "hint");
    if (node.hint.text) {
        result = {text: node.hint.text, from: FROM_ITEM};
    } else if (ph) {
        result = {text: ph, from: txt(TXT.fromPhraseHint, {[VAR.phrase]: node.to})};
    }
    return result;
}

function filtersOf(node) {
    const result = node.children.filter(function (c) {
        return c.verb === WITH;
    }).map(function (c) {
        return c.to;
    }).filter(Boolean);
    return result;
}

function highlightInfo(node) {
    let result = {on: false, from: ""};
    const filterHit = filtersOf(node).find(function (f) {
        return phraseFlag(f);
    });
    if (node.highlight.on) {
        result = {on: true, from: FROM_ITEM};
    } else if (phraseFlag(node.to)) {
        result = {on: true, from: txt(TXT.fromPhrase, {[VAR.phrase]: node.to})};
    } else if (node.kind === "row" && filterHit) {
        result = {on: true, from: txt(TXT.fromFilterPhrase, {[VAR.phrase]: filterHit})};
    }
    return result;
}

/* ------------------------------------------------------------------ */
/* numbers for the settings: the values and the results                  */
/* ------------------------------------------------------------------ */
function poolNumber(entry) {
    let result = entry.number;
    if (entry.vidx !== undefined && state.valueEdits[entry.vidx] !== undefined) {
        result = state.valueEdits[entry.vidx];
    }
    return result;
}

function findEntry(required, opts) {
    const o = opts || {};
    const req = required.filter(Boolean);
    let best = null;
    let bestScore = Infinity;
    if (req.length > 0) {
        IDX.pool.forEach(function (e) {
            const w = e.words;
            const okWords = req.every(function (r) {
                return w.indexOf(r) >= 0;
            });
            const noConf = w.indexOf("confidence") < 0;
            const noField = !w.some(function (x) {
                return FIELD_VALUE_KW.has(x);
            });
            const okPage = !o.needPage || w.indexOf(state.page) >= 0;
            const okKind = !o.valuesOnly || e.vidx !== undefined;
            if (okWords && noConf && noField && okPage && okKind) {
                const pagePenalty = w.indexOf(state.page) >= 0 ? 0 : 50;
                const score = pagePenalty + (w.length - req.length);
                if (score < bestScore) {
                    best = e;
                    bestScore = score;
                }
            }
        });
    }
    return best;
}

function fieldValue(x) {
    const vp = state.phrases[x] ? state.phrases[x].field.valuePhrases.map(function (v) {
        return v.to;
    }) : [];
    const req = [x].concat(vp);
    const result = findEntry(req, {valuesOnly: true});
    return result;
}

/* ------------------------------------------------------------------ */
/* export: from the model back to the triples of the use case file       */
/* ------------------------------------------------------------------ */
function emitAll() {
    const out = [];
    const base = state.base;

    function triple(src, name, from, verb, to, description, textManaged, order) {
        const obj = {};
        const keys = order || ["name", "from", "verb", "to", "description"];
        keys.forEach(function (k) {
            if (k === "name" && name) {
                obj.name = name;
            }
            if (k === "from") {
                obj.from = from;
            }
            if (k === "verb") {
                obj.verb = verb;
            }
            if (k === "to") {
                obj.to = to;
            }
            if (k === "description" && textManaged) {
                obj.description = description;
            }
        });
        out.push({src: src, obj: obj, textManaged: Boolean(textManaged)});
    }

    const TXT_ORDER = ["name", "description", "from", "verb", "to"];

    function emitProp(prop, owner, kw, suffix) {
        if (prop.text) {
            triple(prop.src, prop.name || (owner + " " + suffix), owner, HAS, kw, prop.text, true, TXT_ORDER);
        }
    }

    function emitFlag(flag, owner, kw, suffix) {
        if (flag.on) {
            triple(flag.src, flag.name || (owner + " " + suffix), owner, HAS, kw, "", false);
        }
    }

    /* the triple with the short label, which an empty label leaves out unless the stored triple has one to clear */
    function emitSimple(s, owner) {
        if (s && s.on) {
            const name = s.name || (owner + " simple");
            const textManaged = s.label !== "" || (s.src !== null && IDX.T[s.src].description !== undefined);
            triple(s.src, name, owner, HAS, KW.simple, s.label, textManaged, TXT_ORDER);
            emitProp(s.hint, name, KW.hint, "hint");
        }
    }

    function emitClaim(c) {
        triple(c.src, c.name, c.from, c.verb, c.to, c.text, true, TXT_ORDER);
        emitProp(c.label, c.name, KW.label, "label");
        emitProp(c.hint, c.name, KW.hint, "hint");
    }

    function emitNodes(nodes, parentName) {
        const prevByVerb = {};
        nodes.forEach(function (n) {
            const prev = prevByVerb[n.verb] || null;
            if (n.to && n.name) {
                // the claim first, because the triple of the argument links to it by its name
                if (n.claim) {
                    emitClaim(n.claim);
                }
                // the text of a note, which an empty text leaves out unless the stored triple has one to clear
                const textManaged = n.text !== undefined && (n.text !== "" || (n.src !== null && IDX.T[n.src].description !== undefined));
                triple(n.src, n.name, parentName, n.verb, n.to, n.text, textManaged);
                emitProp(n.label, n.name, KW.label, "label");
                emitProp(n.hint, n.name, KW.hint, "hint");
                emitFlag(n.highlight, n.name, KW.highlight, "highlight");
                emitFlag(n.signed, n.name, KW.signed, "signed");
                emitSimple(n.simple, n.name);
                if (prev) {
                    triple(n.orderSrc, n.orderName || (n.name + " order"), n.name, FOLLOW, prev.name, "", false);
                }
                emitNodes(n.children, n.name);
                prevByVerb[n.verb] = n;
            }
        });
    }

    LISTS.forEach(function (L) {
        const g = state.lists[L.key];
        const hasContent = g.items.some(function (n) {
            return n.to;
        }) || g.label.text || g.simple.on;
        if (g.src !== null || hasContent) {
            const gname = groupName(L.key);
            triple(g.src, gname, base, HAS, L.kw, "", false);
            emitProp(g.label, gname, KW.label, "label");
            emitProp(g.scale, gname, KW.scale, "scale");
            emitProp(g.note, gname, KW.note, "note");
            emitProp(g.hint, gname, KW.hint, "hint");
            emitSimple(g.simple, gname);
            emitNodes(g.compared, gname);
            emitNodes(g.items, gname);
            const hasCells = g.cells.some(function (n) {
                return n.to;
            });
            if (g.cellSrc !== null || hasCells) {
                const cname = cellGroupName(g, gname);
                triple(g.cellSrc, cname, gname, HAS, KW.cell, "", false);
                emitNodes(g.cells, cname);
            }
        }
    });
    (state.keptClaims || []).forEach(emitClaim);
    Object.keys(state.phrases).forEach(function (x) {
        const p = state.phrases[x];
        const f = p.field;
        emitProp(p.label, x, KW.label, "label");
        emitProp(p.hint, x, KW.hint, "hint");
        emitProp(p.more, x, KW.more, "more");
        emitSimple(p.simple, x);
        emitFlag(p.highlight, x, KW.highlight, "highlight");
        p.side.forEach(function (s, i) {
            if (s.to) {
                const nm = s.name || (x + " side result" + (i > 0 ? " " + (i + 1) : ""));
                triple(s.src, nm, x, HAS, s.to, "", false);
            }
        });
        if (f.type) {
            triple(f.typeSrc, f.typeName || ("field " + x), x, "can be", f.type, "", false);
        }
        if (f.valueBased) {
            triple(f.vbSrc, f.vbName || (x + " options"), x, "can be", FIELD.valueBased, "", false);
        }
        f.valuePhrases.forEach(function (v) {
            if (v.to) {
                const n1 = v.name || (x + " input " + v.to);
                triple(v.src, n1, x, HAS, v.to, "", false);
                triple(v.fvpSrc, v.fvpName || (x + " field value phrase " + v.to), n1, "can be", FIELD.valuePhrases, "", false);
            }
        });
        let prevOpt = null;
        f.options.forEach(function (o) {
            if (o.to) {
                triple(o.src, o.name, x, HAS, o.to, "", false);
                emitProp(o.label, o.name, KW.label, "label");
                if (prevOpt) {
                    triple(o.orderSrc, o.orderName || (o.name + " order"), o.name, FOLLOW, prevOpt.name, "", false);
                }
                prevOpt = o;
            }
        });
        let prevIsa = null;
        f.isa.forEach(function (o) {
            if (o.from) {
                triple(o.src, o.name, o.from, "is a", x, "", false);
                if (prevIsa) {
                    triple(o.orderSrc, o.orderName || (o.from + " order"), o.from, FOLLOW, prevIsa.from, "", false);
                }
                prevIsa = o;
            }
        });
        if (f.uses.to) {
            triple(f.uses.src, f.uses.name || (x + " of the " + state.page), state.page, "uses", f.uses.to, "", false);
        }
    });
    return out;
}

/* the name of the triple of the sensitivity table to its cell keyword e.g. "new NPP sensitivity cells" */
function cellGroupName(g, gname) {
    const result = g.cellName || gname + " cells";
    return result;
}

/* the stored number of a value of an axis of the sensitivity table e.g. 5000 of construction cost 5000, null if none */
function levelValue(lv) {
    const result = lv.to ? findEntry([groupName("sensitivity"), lv.to], {valuesOnly: true}) : null;
    return result;
}

/* the phrases of a new number of an axis value: the table, the value and the unit and quality phrases of a value of
   the same axis e.g. CHF per kW and assumed, so that the cells calculate with the number like with the others */
function levelWords(axis, lv) {
    const gname = groupName("sensitivity");
    let others = [];
    axis.children.forEach(function (sib) {
        const entry = sib === lv ? null : levelValue(sib);
        if (others.length === 0 && entry !== null) {
            others = entry.words.filter(function (w) {
                return w !== gname && w !== sib.to;
            });
        }
    });
    const result = [gname, lv.to].concat(others);
    return result;
}

/* the items of the number fields that a preset can set, the inputs first like the page, without the phrase selectors */
function presetFields() {
    const result = state.lists.input.items.concat(state.lists.assumption.items).filter(function (n) {
        const p = state.phrases[n.to];
        return n.to && !(p && p.field.type === FIELD.selector);
    });
    return result;
}

/* the number that a preset sets for a field: the value with both phrases and the fewest others, null if there is none
   or if the values of the fewest phrases differ, like the cell lookup of calculator_json.js that the preset uses */
function presetEntry(preset, x) {
    let best = [];
    IDX.pool.forEach(function (e) {
        const hasBoth = e.vidx !== undefined && e.words.indexOf(preset) >= 0 && e.words.indexOf(x) >= 0;
        if (hasBoth && (best.length === 0 || e.words.length < best[0].words.length)) {
            best = [e];
        } else if (hasBoth && e.words.length === best[0].words.length) {
            best.push(e);
        }
    });
    const numbers = new Set(best.map(function (e) {
        return String(e.number);
    }));
    const result = best.length > 0 && numbers.size === 1 ? best[0] : null;
    return result;
}

/* the unit and quality phrases of the value of a field e.g. CHF per kW, which a new number of a preset gets too */
function fieldUnitWords(x) {
    const entry = fieldValue(x);
    const result = entry === null ? [] : entry.words.filter(function (w) {
        return w !== state.page && w !== x;
    });
    return result;
}

/* a number of a preset for a field: a change of the stored value, a cleared stored value is deleted and a number
   for a field without a value is a new value */
function setPresetValue(n, x, value) {
    const num = String(value).trim();
    const entry = n.to ? presetEntry(n.to, x) : null;
    state.valueDeletes = state.valueDeletes || {};
    n.newValues = n.newValues || {};
    if (entry !== null) {
        delete state.valueEdits[entry.vidx];
        delete state.valueDeletes[entry.vidx];
        if (num === "") {
            state.valueDeletes[entry.vidx] = true;
        } else if (String(DOC.values[entry.vidx].number) !== num) {
            state.valueEdits[entry.vidx] = num;
        }
    } else if (num === "") {
        delete n.newValues[x];
    } else {
        n.newValues[x] = num;
    }
}

function emitValues() {
    const out = [];
    state.lists.preset.items.forEach(function (n) {
        Object.keys(n.newValues || {}).forEach(function (x) {
            if (n.to && presetEntry(n.to, x) === null) {
                out.push({src: null, words: [n.to, x].concat(fieldUnitWords(x)), number: n.newValues[x]});
            }
        });
    });
    state.lists.sensitivity.items.forEach(function (axis) {
        axis.children.forEach(function (lv) {
            if (lv.to && lv.number && levelValue(lv) === null) {
                out.push({src: null, words: levelWords(axis, lv), number: lv.number});
            }
        });
    });
    Object.keys(state.phrases).forEach(function (x) {
        const lim = state.phrases[x].field.limits;
        [["min", FIELD.min], ["max", FIELD.max], ["step", FIELD.step]].forEach(function (pair) {
            const l = lim[pair[0]];
            if (l.num !== "" && l.num !== null) {
                out.push({src: l.vsrc, words: [x, pair[1]], number: String(l.num)});
            }
        });
    });
    return out;
}

function mergeObj(orig, gen, textManaged) {
    const result = {};
    Object.keys(orig).forEach(function (k) {
        const managed = k === "name" || k === "from" || k === "verb" || k === "to" || (k === "description" && textManaged);
        if (!managed) {
            result[k] = orig[k];
        } else if (gen[k] !== undefined) {
            result[k] = gen[k];
        }
    });
    Object.keys(gen).forEach(function (k) {
        if (result[k] === undefined) {
            result[k] = gen[k];
        }
    });
    return result;
}

/* the link of a triple is what the triple is and is never changed (docs/llm/architecture.md), so a triple with
   another from, verb or to, e.g. a moved item or an argument moved to the other side, is removed for the user
   and added with the new link; a triple that names a removed one goes the same way, because it would else still
   name the removed one; the added one gets the name that the pod creates from the link if it keeps the name of
   the removed one, because the removed one keeps its name for the other users; a link that only follows the
   rename of the linked item is no move; the added triples are sorted parents first, so that each names its
   parent by a name that the pod already knows */
function relinkLinks(changes, unchanged) {
    const renamed = new Map();
    changes.mod.forEach(function (m) {
        if (m.before.name !== m.after.name) {
            renamed.set(m.before.name, m.after.name);
        }
    });
    // the name of each removed triple and the name of the triple that is added instead
    const relinked = new Map();

    function linkChanged(m) {
        const from = renamed.get(m.before.from) || m.before.from;
        const to = renamed.get(m.before.to) || m.before.to;
        return m.after.verb !== m.before.verb || m.after.from !== from || m.after.to !== to;
    }

    function namesRelinked(m) {
        return relinked.has(m.before.from) || relinked.has(m.before.to);
    }

    const added = [];

    function relink(m) {
        const t = Object.assign({}, m.after);
        t.from = relinked.get(m.before.from) || t.from;
        t.to = relinked.get(m.before.to) || t.to;
        if (t.verb === FOLLOW || t.name === m.before.name) {
            delete t.name;
        }
        relinked.set(m.before.name, t.name || generatedName(t));
        changes.del.push({src: m.src, t: m.before});
        added.push(t);
    }

    let open = changes.mod.concat(unchanged);
    let found = true;
    while (found) {
        found = false;
        const kept = [];
        open.forEach(function (m) {
            if (linkChanged(m) || namesRelinked(m)) {
                relink(m);
                found = true;
            } else {
                kept.push(m);
            }
        });
        open = kept;
    }
    // an unchanged triple has the same object before and after and is no change
    changes.mod = open.filter(function (m) {
        return m.before !== m.after;
    });
    parentsFirst(added).forEach(function (t) {
        changes.add.push(t);
    });
}

/* the name that the pod creates for a triple without a given name (triple::generate_name) */
function generatedName(t) {
    if (t.verb === IS_A) {
        return t.from + " (" + t.to + ")";
    }
    return t.from + " " + t.verb + " " + t.to;
}

/* the triples in an order that adds a triple only after the triples of the list that it names */
function parentsFirst(trp) {
    const result = [];
    let open = trp.slice();
    let found = true;
    while (open.length > 0 && found) {
        found = false;
        const openNames = new Set(open.map(function (t) {
            return t.name || generatedName(t);
        }));
        const kept = [];
        open.forEach(function (t) {
            if (openNames.has(t.from) || openNames.has(t.to)) {
                kept.push(t);
            } else {
                result.push(t);
                found = true;
            }
        });
        open = kept;
    }
    // a cycle is not possible for triples, but would be reported by the pod instead of an endless loop
    return result.concat(open);
}

/* what has changed against the loaded data: the triples, values and words to add, change or remove */
function buildOutput() {
    const T = IDX.T;
    const emitted = emitAll();
    const bySrc = new Map();
    const fresh = [];
    const changes = {add: [], del: [], mod: [], words: [], values: [], formulas: [], sources: []};
    emitted.forEach(function (e) {
        if (e.src !== null && e.src !== undefined && !bySrc.has(e.src)) {
            bySrc.set(e.src, e);
        } else {
            fresh.push(e);
        }
    });
    const unmanagedTriples = [];
    // the unchanged triples, which are removed and added again if they name a triple with another link
    const unchanged = [];
    T.forEach(function (t, i) {
        if (!MANAGED.triples.has(i)) {
            unmanagedTriples.push(t);
        } else if (bySrc.has(i)) {
            const e = bySrc.get(i);
            const merged = mergeObj(t, e.obj, e.textManaged);
            if (JSON.stringify(merged) !== JSON.stringify(t)) {
                changes.mod.push({src: i, before: t, after: merged});
            } else {
                unchanged.push({src: i, before: t, after: t});
            }
        } else {
            changes.del.push({src: i, t: t});
        }
    });
    fresh.forEach(function (e) {
        changes.add.push(e.obj);
    });
    relinkLinks(changes, unchanged);
    const relinkedDelSrc = new Set(changes.del.map(function (d) {
        return d.src;
    }));
    const finalTriples = unmanagedTriples
        .concat(unchanged.filter(function (u) {
            return !relinkedDelSrc.has(u.src);
        }).map(function (u) {
            return u.after;
        }))
        .concat(changes.mod.map(function (m) {
            return m.after;
        }))
        .concat(changes.add);

    /* values: the limits of the fields and the edited shown numbers */
    const V = DOC.values || [];
    const genValues = emitValues();
    const vBySrc = new Map();
    const vFresh = [];
    genValues.forEach(function (g) {
        if (g.src !== null && g.src !== undefined) {
            vBySrc.set(g.src, g);
        } else {
            vFresh.push(g);
        }
    });
    V.forEach(function (v, i) {
        let number = v.number;
        let keep = true;
        if (MANAGED.values.has(i)) {
            keep = vBySrc.has(i);
            if (keep) {
                number = vBySrc.get(i).number;
            }
        }
        if (state.valueEdits[i] !== undefined) {
            number = String(state.valueEdits[i]);
        }
        // a number of a preset that the user has cleared (setPresetValue)
        if ((state.valueDeletes || {})[i]) {
            keep = false;
        }
        if (!keep) {
            changes.values.push({
                kind: "del",
                src: i,
                words: v.words,
                number: v.number,
                text: v.words.join(", ") + " = " + v.number
            });
        } else if (String(number) !== String(v.number)) {
            changes.values.push({
                kind: "mod",
                src: i,
                words: v.words,
                number: String(number),
                text: v.words.join(", ") + ": " + v.number + " → " + number
            });
        }
    });
    vFresh.forEach(function (g) {
        changes.values.push({
            kind: "add",
            src: null,
            words: g.words,
            number: g.number,
            text: g.words.join(", ") + " = " + g.number
        });
    });

    /* formulas: the changed expressions, which are saved as the own version of the user */
    (DOC.formulas || []).forEach(function (f) {
        const after = formulaExpression(f);
        if (after !== (f.expression || "")) {
            changes.formulas.push({id: f.id, name: f.name, before: f.expression || "", after: after});
        }
    });

    /* sources: the changed fields, which are saved as the own version of the user */
    (DOC.sources || []).forEach(function (s) {
        const fields = SOURCE_FIELDS.filter(function (f) {
            return sourceField(s, f) !== (s[f] || "");
        }).map(function (f) {
            return {field: f, before: s[f] || "", after: sourceField(s, f)};
        });
        if (fields.length > 0) {
            changes.sources.push({id: s.id, name: s.name, fields: fields});
        }
    });

    /* words: every phrase that is not in the database yet is added as a word */
    const knownNow = new Set(IDX.known);
    finalTriples.forEach(function (t) {
        const tripleName = t.name || generatedName(t);
        if (tripleName) {
            knownNow.add(tripleName);
        }
    });
    finalTriples.forEach(function (t) {
        [t.from, t.to].forEach(function (p) {
            if (p && !knownNow.has(p) && !KW_SET.has(p) && changes.words.indexOf(p) < 0) {
                changes.words.push(p);
            }
        });
    });

    const changed = changes.add.length + changes.del.length + changes.mod.length + changes.values.length + changes.words.length + changes.formulas.length + changes.sources.length;
    const warnings = validate(finalTriples);
    const result = {changes: changes, changed: changed, warnings: warnings, triples: finalTriples};
    return result;
}

function validate(finalTriples) {
    const warns = tripleWarnings(finalTriples);
    walkAll(function (n) {
        if (!n.to) {
            warns.push(txt(TXT.warnNoPhrase, {[VAR.type]: KIND[n.kind].name}));
        }
    });
    const result = warns;
    return result;
}

/* the triples that exist twice or share their name, of the editor and of a file to import */
function tripleWarnings(triples) {
    const warns = [];
    const keySeen = new Map();
    const nameSeen = new Map();
    triples.forEach(function (t) {
        const key = t.from + " | " + t.verb + " | " + t.to;
        keySeen.set(key, (keySeen.get(key) || 0) + 1);
        if (t.name) {
            nameSeen.set(t.name, (nameSeen.get(t.name) || 0) + 1);
        }
    });
    keySeen.forEach(function (n, k) {
        if (n > 1) {
            warns.push(txt(TXT.warnTripleTwice, {[VAR.name]: k, [VAR.count]: n}));
        }
    });
    nameSeen.forEach(function (n, k) {
        if (n > 1) {
            warns.push(txt(TXT.warnNameTwice, {[VAR.name]: k, [VAR.count]: n}));
        }
    });
    const result = warns;
    return result;
}

/* ------------------------------------------------------------------ */
/* history and changes                                                  */
/* ------------------------------------------------------------------ */
function snapshot() {
    const result = JSON.stringify({state: state, selected: selected});
    return result;
}

function restore(snap) {
    const s = JSON.parse(snap);
    state = s.state;
    selected = s.selected;
}

function pushHistory(key) {
    const now = Date.now();
    const coalesce = key && key === history.lastKey && now - history.lastTime < 1500;
    if (!coalesce) {
        history.undo.push(snapshot());
        if (history.undo.length > 200) {
            history.undo.shift();
        }
        history.redo = [];
    }
    history.lastKey = key || "";
    history.lastTime = now;
}

function mutate(fn, opts) {
    const o = opts || {};
    pushHistory(o.key || "");
    fn();
    afterChange(o);
}

function afterChange(o) {
    const opts = o || {};
    renderTree();
    if (!opts.keepInspector) {
        renderInspector();
    }
    renderPane();
    refreshStatus();
    autosave();
}

function undo() {
    if (history.undo.length > 0) {
        history.redo.push(snapshot());
        restore(history.undo.pop());
        history.lastKey = "";
        afterChange();
    }
}

function redo() {
    if (history.redo.length > 0) {
        history.undo.push(snapshot());
        restore(history.redo.pop());
        history.lastKey = "";
        afterChange();
    }
}

let lastOutput = null;

function refreshStatus() {
    lastOutput = buildOutput();
    const cc = document.getElementById("changeCount");
    const wc = document.getElementById("warnCount");
    cc.textContent = lastOutput.changed === 0 ? txt(TXT.noChanges) : txtCount(TXT.change, TXT.changes, lastOutput.changed);
    wc.hidden = lastOutput.warnings.length === 0;
    wc.textContent = txtCount(TXT.warning, TXT.warnings, lastOutput.warnings.length);
    const save = document.getElementById("btnSave");
    save.disabled = SOURCE.mode !== "api" || lastOutput.changed === 0 || saving;
    save.textContent = saving ? txt(TXT.saving) : txt(TXT.save);
    save.title = txt(TXT.saveTip);
    /* an import loads another phrase, so the changes are saved or discarded before */
    const imp = document.getElementById("btnImport");
    const unsaved = lastOutput.changed > 0 || saving;
    imp.hidden = !SOURCE.online;
    imp.disabled = unsaved;
    imp.title = unsaved ? txt(TXT.importBlocked) : txt(TXT.importTip);
    /* the format of the file to import, next to the import button */
    const docs = document.getElementById("btnImportDocs");
    docs.href = pageLink(LINK_DOCS);
    docs.hidden = imp.hidden || docs.getAttribute("href") === "";
    document.getElementById("btnUndo").disabled = history.undo.length === 0;
    document.getElementById("btnRedo").disabled = history.redo.length === 0;
    let count = 0;
    walkAll(function () {
        count = count + 1;
    });
    document.getElementById("itemCount").textContent = txt(TXT.itemCount, {[VAR.count]: count});
}

/* ------------------------------------------------------------------ */
/* draft in the browser, so a reload keeps the work                     */
/* ------------------------------------------------------------------ */
const DRAFT_KEY = "zukunft-calculator-editor-draft";
let autosaveTimer = null;

function autosave() {
    clearTimeout(autosaveTimer);
    autosaveTimer = setTimeout(function () {
        try {
            if (lastOutput && lastOutput.changed > 0) {
                localStorage.setItem(DRAFT_KEY, JSON.stringify({
                    at: Date.now(),
                    name: DOC_NAME,
                    mode: SOURCE.mode,
                    pageId: SOURCE.pageId,
                    sig: signature(DOC),
                    state: state
                }));
            } else {
                localStorage.removeItem(DRAFT_KEY);
            }
        } catch (e) {
            /* storage is a convenience only */
        }
    }, 400);
}

function readDraft() {
    let result = null;
    try {
        const raw = localStorage.getItem(DRAFT_KEY);
        if (raw) {
            result = JSON.parse(raw);
        }
    } catch (e) {
        result = null;
    }
    return result;
}

function clearDraft() {
    try {
        localStorage.removeItem(DRAFT_KEY);
    } catch (e) {
        /* nothing to clear */
    }
}

/* ------------------------------------------------------------------ */
/* rendering: the tree                                                  */
/* ------------------------------------------------------------------ */
function nodeRow(n, parent, listKey, arr, i) {
    const info = labelInfo(n, parent);
    const hl = highlightInfo(n);
    const chips = [];
    if (hl.on && (n.kind === "row" || n.kind === "dextra")) {
        chips.push('<span class="chip key" title="' + txtHtml(TXT.keyRowTip, {[VAR.source]: fromText(hl.from)}) + '">' + txtHtml(TXT.chipKey) + "</span>");
    }
    if (n.signed.on) {
        chips.push('<span class="chip" title="' + txtHtml(TXT.signTip) + '">±</span>');
    }
    if (n.simple.on) {
        chips.push('<span class="chip" title="' + txtHtml(TXT.simpleShow) + '">' + txtHtml(TXT.chipSimple) + "</span>");
    }
    const side = n.claim ? ARGUMENT_SIDES.find(function (s) {
        return s.verb === n.claim.verb;
    }) : undefined;
    if (side !== undefined) {
        chips.push('<span class="chip">' + txtHtml(side.txt) + "</span>");
    }
    const f = state.phrases[n.to] ? state.phrases[n.to].field : null;
    if (f && f.type === FIELD.selector && (n.kind === "input" || n.kind === "assumption")) {
        chips.push('<span class="chip" title="' + txtHtml(TXT.phraseSelector) + '">' + txtHtml(TXT.chipSelect) + "</span>");
    }
    if (n.src === null) {
        chips.push('<span class="chip new">' + txtHtml(TXT.chipNew) + "</span>");
    }
    if (!n.to) {
        chips.push('<span class="chip warn">' + txtHtml(TXT.chipNoPhrase) + "</span>");
    }
    const verbNote = n.verb === WITH ? "with " : "";
    const sel = selected === n.uid ? " sel" : "";
    const kidKinds = KIND[n.kind].kids;
    /* a result row lists the formulas that calculate its number, which may be more than one */
    const formulas = n.kind === "row" && n.to ? formulasUsed(n.to).map(formulaRow).join("") : "";
    let kids = "";
    if (n.children.length > 0 || kidKinds.length > 0 || formulas) {
        const inner = n.children.map(function (c, j) {
            return nodeRow(c, n, listKey, n.children, j);
        }).join("");
        const adds = kidKinds.map(function (k) {
            return '<button class="addlink" data-act="addChild" data-uid="' + n.uid + '" data-kind="' + k + '">' + esc(ADD_TEXT[k]) + "</button>";
        }).join("");
        kids = '<div class="kids">' + inner + formulas + (adds ? '<div class="addrow">' + adds + "</div>" : "") + "</div>";
    }
    const result =
        '<div class="node' + sel + '" data-uid="' + n.uid + '" data-kind="' + n.kind + '" draggable="true" tabindex="0" role="treeitem" aria-selected="' + (sel ? "true" : "false") + '">' +
        '<span class="grip" aria-hidden="true">⋮⋮</span>' +
        '<span class="txt"><span class="lbl' + (info.from === FROM_ITEM ? "" : " inh") + '">' + esc(info.text) + "</span>" +
        '<span class="ph">' + esc(verbNote + (n.to || "—")) + "</span></span>" +
        '<span class="side">' + chips.join("") +
        '<span class="acts">' +
        '<button class="ico" data-act="up" data-uid="' + n.uid + '" title="' + txtHtml(TXT.moveUp) + '" aria-label="' + txtHtml(TXT.moveUp) + '"' + (i === 0 ? " disabled" : "") + ">↑</button>" +
        '<button class="ico" data-act="down" data-uid="' + n.uid + '" title="' + txtHtml(TXT.moveDown) + '" aria-label="' + txtHtml(TXT.moveDown) + '"' + (i === arr.length - 1 ? " disabled" : "") + ">↓</button>" +
        '<button class="ico rm" data-act="remove" data-uid="' + n.uid + '" title="' + txtHtml(TXT.remove) + '" aria-label="' + txtHtml(TXT.remove) + '">✕</button>' +
        "</span></span>" +
        "</div>" + kids;
    return result;
}

function renderTree() {
    const host = document.getElementById("tree");
    const pageSel = selected === "page" ? " sel" : "";
    let html = '<div class="sect"><div class="node page-node' + pageSel + '" data-uid="page" tabindex="0" role="treeitem">' +
        '<span class="txt"><span class="lbl">' + esc(phraseText(state.base, "label") || cap(state.base)) + "</span>" +
        '<span class="ph">' + txtHtml(TXT.pageNode) + "</span></span><span></span></div></div>";
    LISTS.forEach(function (L) {
        const g = state.lists[L.key];
        const items = g.items.map(function (n, i) {
            return nodeRow(n, null, L.key, g.items, i);
        }).join("");
        /* like the assumptions of the calculator page, each list opens and closes by its heading */
        const open = openLists.has(L.key) ? " open" : "";
        html += '<details class="sect" data-list="' + L.key + '"' + open + '>' +
            '<summary class="sect-head"><h3>' + esc(L.title) + '</h3><span class="chip">' + g.items.length + '</span><span class="kw mono">' + esc(L.kw) + "</span></summary>" +
            '<div class="list" data-list="' + L.key + '">' + (items || '<div class="empty">' + txtHtml(TXT.listEmpty) + "</div>") + "</div>" +
            '<div class="addrow" style="padding-left:6px"><button class="addlink" data-act="addTop" data-list="' + L.key + '">' + esc(ADD_TEXT[L.key]) + "</button></div>" +
            "</details>";
    });
    /* the sources of the values of the page, which are changed but not added here */
    const sources = DOC ? DOC.sources || [] : [];
    if (sources.length > 0) {
        const open = openLists.has(SOURCE_LIST) ? " open" : "";
        html += '<details class="sect" data-list="' + SOURCE_LIST + '"' + open + '>' +
            '<summary class="sect-head"><h3>' + txtHtml(TXT.listSources) + '</h3><span class="chip">' + sources.length + "</span></summary>" +
            '<div class="list" data-list="' + SOURCE_LIST + '">' + sources.map(sourceRow).join("") + "</div>" +
            "</details>";
    }
    host.innerHTML = html;
}

/* ------------------------------------------------------------------ */
/* rendering: the inspector                                             */
/* ------------------------------------------------------------------ */
function inputHtml(bind, value, opts) {
    const o = opts || {};
    const id = "f_" + (o.id || stableId(bind));
    const cls = "inp" + (o.mono ? " mono" : "");
    const list = o.phrases ? ' list="phraseList"' : "";
    const ph = o.placeholder ? ' placeholder="' + esc(o.placeholder) + '"' : "";
    const type = o.type || "text";
    let control = "";
    if (o.area) {
        control = '<textarea id="' + id + '" class="' + cls + '" data-bind="' + bindAttr(bind) + '"' + ph + ' rows="2">' + esc(value) + "</textarea>";
    } else {
        control = '<input id="' + id + '" type="' + type + '" class="' + cls + '" data-bind="' + bindAttr(bind) + '" value="' + esc(value) + '"' + ph + list + (type === "number" ? ' step="any"' : "") + ">";
    }
    const label = o.label ? '<label for="' + id + '">' + o.label + "</label>" : "";
    const note = o.note ? '<div class="note">' + o.note + "</div>" : "";
    const result = '<div class="fg">' + label + control + note + "</div>";
    return result;
}

function checkHtml(bind, on, text, small) {
    const id = "c_" + stableId(bind);
    const result = '<label class="check" for="' + id + '"><input type="checkbox" id="' + id + '" data-bind="' + bindAttr(bind) + '"' + (on ? " checked" : "") + ">" +
        "<span>" + text + (small ? "<small>" + small + "</small>" : "") + "</span></label>";
    return result;
}

/* the check box "show on the simple page" and, if it is set, the short label and the short text
   @param owner the binding of the item, the list or the page phrase, which setBound changes
   @param heading the text of the check box e.g. the title of a list
   @param small the explanation below the text of the check box
   @param hasText true if the simple page shows the short text */
function simpleHtml(owner, s, heading, small, hasText) {
    const bind = function (f) {
        return Object.assign({t: "simple", f: f}, owner);
    };
    let html = checkHtml(bind("on"), s.on, heading, small);
    if (s.on) {
        html += inputHtml(bind("label"), s.label, {label: txtHtml(TXT.simpleLabel)});
    }
    if (s.on && (hasText || s.hint.text)) {
        html += inputHtml(bind("hint"), s.hint.text, {label: txtHtml(TXT.simpleText), area: true});
    }
    return html;
}

/* the simple page setting of an item with an explanation, empty for a kind that the simple page never shows */
function nodeSimpleHtml(n) {
    const K = KIND[n.kind];
    let html = "";
    if (K.simple || n.simple.on) {
        html = simpleHtml({uid: n.uid}, n.simple, txtHtml(TXT.simpleShow), txtHtml(TXT.simpleNote), K.simpleText);
    }
    return html;
}

/* the simple page settings of the page and of the lists that the simple page shows with a heading */
function pageSimpleHtml() {
    let html = '<div class="box"><div class="box-head"><h4>' + txtHtml(TXT.simplePage) + "</h4><p>" + txtHtml(TXT.simpleNote) + "</p></div>";
    const p = state.phrases[state.base] || emptyPhrase();
    html += simpleHtml({p: state.base}, p.simple, txtHtml(TXT.pageTitle), "", true);
    LISTS.filter(function (L) {
        return L.simple;
    }).forEach(function (L) {
        html += simpleHtml({l: L.key}, state.lists[L.key].simple, esc(L.title), "", L.simpleText);
    });
    html += "</div>";
    return html;
}

function renderInspector() {
    const host = document.getElementById("insp");
    let html = "";
    if (selected === "page") {
        html = pageInspector();
    } else if (findFormula(selected)) {
        /* the formula editor shows the formula in its own host */
        html = "";
    } else if (findSource(selected)) {
        html = sourceInspector(findSource(selected));
    } else {
        const hit = findNode(selected);
        if (hit && hit.node.claim) {
            html = argumentInspector(hit);
        } else if (hit) {
            html = nodeInspector(hit);
        } else {
            selected = "page";
            html = pageInspector();
        }
    }
    host.innerHTML = html;
    showFormulaEditor(findFormula(selected));
}

function pageInspector() {
    const base = state.base;
    let html = '<div class="insp-title"><span class="kind">' + txtHtml(TXT.kindPage) + '</span><span class="big">' + esc(phraseText(base, "label") || cap(base)) + "</span></div>";
    html += '<div class="triple">' + txtHtml(TXT.pagePhrase) + " <b>" + esc(state.page || "—") + "</b><br>" + txtHtml(TXT.readFrom) + " <b>" + esc(base) + "</b></div>";
    html += inputHtml({t: "ph", p: base, f: "label"}, phraseText(base, "label"), {
        label: txtHtml(TXT.pageTitle),
        placeholder: cap(base),
        note: "<span class=\"mono\">" + esc(base) + " label</span>"
    });
    html += inputHtml({t: "ph", p: base, f: "hint"}, phraseText(base, "hint"), {
        label: txtHtml(TXT.leadText),
        area: true,
        note: "<span class=\"mono\">" + esc(base) + " hint</span>"
    });
    html += inputHtml({t: "ph", p: base, f: "more"}, phraseText(base, "more"), {
        label: txtHtml(TXT.moreText),
        area: true,
        note: txtHtml(TXT.moreTextNote) + " <span class=\"mono\">" + esc(base) + " more</span>"
    });
    html += '<div class="box"><div class="box-head"><h4>' + txtHtml(TXT.listHeadings) + "</h4></div>";
    LISTS.filter(function (L) {
        return !L.noHeading;
    }).forEach(function (L) {
        const g = state.lists[L.key];
        const fb = L.fallback ? L.fallback : txt(TXT.noHeading);
        html += inputHtml({t: "grp", l: L.key}, g.label.text, {
            label: esc(L.title),
            placeholder: fb,
            note: txtHtml(TXT.labelOf) + " <span class=\"mono\">" + esc(groupName(L.key)) + "</span>"
        });
    });
    html += "</div>";
    html += pageSimpleHtml();
    html += '<div class="note" style="font-size:12px;color:var(--muted)">' + txtHtml(TXT.pageHelp) + "</div>";
    return html;
}

function nodeInspector(hit) {
    const n = hit.node;
    const K = KIND[n.kind];
    const info = labelInfo(n, hit.parent);
    const hint = hintInfo(n);
    const hl = highlightInfo(n);
    const parentName = parentNameOf(hit);
    let html = '<div class="insp-title"><span class="kind">' + esc(K.name) + '</span><span class="big">' + esc(info.text) + "</span></div>";
    html += inputHtml({t: "node", uid: n.uid, f: "to"}, n.to, {
        label: txtHtml(TXT.phrase), phrases: true, mono: true, id: "phrase_" + n.uid,
        placeholder: txt(TXT.phraseShortPlaceholder),
        note: n.to && !IDX.known.has(n.to) ? txtHtml(TXT.notInFile) : ""
    });
    const ownFrom = labelInfo(Object.assign({}, n, {label: newProp(null, null, "")}), hit.parent).from;
    const labelNote = n.label.text ? txtHtml(TXT.labelOwnNote, {[VAR.source]: ownFrom}) : txtHtml(TXT.emptyShows, {[VAR.source]: info.from});
    html += inputHtml({t: "node", uid: n.uid, f: "label"}, n.label.text, {
        label: txtHtml(TXT.labelPage),
        placeholder: n.label.text ? "" : info.text,
        note: labelNote
    });
    if (K.hint || n.hint.text) {
        const hintNote = hint.from && hint.from !== FROM_ITEM ? txtHtml(TXT.emptyShows, {[VAR.source]: hint.from}) : "";
        html += inputHtml({t: "node", uid: n.uid, f: "hint"}, n.hint.text, {
            label: txtHtml(TXT.hintPage),
            area: true,
            placeholder: n.hint.text ? "" : hint.text,
            note: hintNote
        });
    }
    if (K.text) {
        html += inputHtml({t: "node", uid: n.uid, f: "text"}, n.text, {
            label: txtHtml(TXT.noteText),
            area: true,
            note: txtHtml(TXT.noteTextNote)
        });
    }
    if (K.highlight || n.highlight.on) {
        const small = !n.highlight.on && hl.on ? txtHtml(TXT.alreadyKeyRow, {[VAR.source]: hl.from}) : txtHtml(TXT.boldRow);
        html += checkHtml({t: "node", uid: n.uid, f: "highlight"}, n.highlight.on, txtHtml(TXT.keyRowPage), small);
    }
    if (K.signed || n.signed.on) {
        html += checkHtml({
            t: "node",
            uid: n.uid,
            f: "signed"
        }, n.signed.on, txtHtml(TXT.showSign), txtHtml(TXT.signNote));
    }
    html += nodeSimpleHtml(n);
    html += '<div class="triple"><b>' + esc(n.name || "—") + "</b> = " + esc(parentName) + " <i>" + esc(n.verb) + "</i> " + esc(n.to || "…") + "</div>";
    html += inputHtml({t: "node", uid: n.uid, f: "name"}, n.name, {
        label: txtHtml(TXT.tripleName) + (n.nameAuto ? ' <span class="chip">' + txtHtml(TXT.followsPhrase) + "</span>" : ""), mono: true,
        note: txtHtml(TXT.tripleNameNote)
    });
    if (n.kind === "input" || n.kind === "assumption") {
        html += exampleValueHtml(n);
    }
    if (n.kind === "verdict") {
        html += verdictBoxHtml();
    }
    if (n.kind === "slevel") {
        html += levelNumberHtml(n);
    }
    if (n.kind === "sensitivity" || n.kind === "slevel") {
        html += sensitivityBoxHtml();
    }
    if (n.kind === "preset") {
        html += presetValuesHtml(n);
    }
    if (n.to) {
        html += phraseBox(n);
    }
    html += '<div class="danger-zone"><button class="btn danger" data-act="remove" data-uid="' + n.uid + '">' + txtHtml(TXT.removeItem) + "</button></div>";
    return html;
}

/* an argument is its claim triple from the reason to the claim argued about, with the side as its verb and the text of
   the page as its description */
function argumentInspector(hit) {
    const n = hit.node;
    const c = n.claim;
    const info = labelInfo(n, hit.parent);
    const bind = function (f) {
        return {t: "arg", uid: n.uid, f: f};
    };
    let html = '<div class="insp-title"><span class="kind">' + esc(KIND[n.kind].name) + '</span><span class="big">' + esc(info.text) + "</span></div>";
    html += inputHtml(bind("from"), c.from, {
        label: txtHtml(TXT.argumentReason), phrases: true, mono: true, id: "phrase_" + n.uid,
        placeholder: txt(TXT.phraseShortPlaceholder),
        note: c.from && !IDX.known.has(c.from) ? txtHtml(TXT.notInFile) : ""
    });
    const sides = ARGUMENT_SIDES.map(function (s) {
        return '<option value="' + esc(s.verb) + '"' + (s.verb === c.verb ? " selected" : "") + ">" + txtHtml(s.txt) + "</option>";
    }).join("");
    html += '<div class="fg"><label for="side_' + n.uid + '">' + txtHtml(TXT.argumentSide) + "</label>" +
        '<select class="inp" id="side_' + n.uid + '" data-bind="' + bindAttr(bind("verb")) + '">' + sides + "</select></div>";
    html += inputHtml(bind("to"), c.to, {label: txtHtml(TXT.argumentTarget), phrases: true, mono: true});
    html += inputHtml(bind("label"), c.label.text, {label: txtHtml(TXT.labelPage), placeholder: c.label.text ? "" : info.text});
    html += inputHtml(bind("text"), c.text, {label: txtHtml(TXT.argumentText), area: true, note: txtHtml(TXT.argumentTextNote)});
    html += nodeSimpleHtml(n);
    html += '<div class="triple"><b>' + esc(c.name || "—") + "</b> = " + esc(c.from || "…") + " <i>" + esc(c.verb) + "</i> " + esc(c.to || "…") + "</div>";
    html += '<div class="triple"><b>' + esc(n.name || "—") + "</b> = " + esc(parentNameOf(hit)) + " <i>" + esc(n.verb) + "</i> " + esc(n.to || "…") + "</div>";
    html += '<div class="danger-zone"><button class="btn danger" data-act="remove" data-uid="' + n.uid + '">' + txtHtml(TXT.removeItem) + "</button></div>";
    return html;
}

/* the parts of the verdict box that all its states share: the compared result and threshold, the scale below the meter
   with its ends and the note */
function verdictBoxHtml() {
    const g = state.lists.verdict;
    const gname = groupName("verdict");
    let html = '<div class="box shared"><div class="box-head"><h4>' + txtHtml(TXT.verdictBox) + "</h4><p>" + txtHtml(TXT.verdictBoxNote) + "</p></div>";
    [[TXT.verdictResult, TXT.verdictResultNote], [TXT.verdictThreshold, TXT.verdictThresholdNote]].forEach(function (t, i) {
        const n = g.compared[i];
        html += inputHtml({t: "cmp", i: i}, n ? n.to : "", {
            label: txtHtml(t[0]), phrases: true, mono: true,
            note: txtHtml(t[1]) + (n ? " <span class=\"mono\">" + esc(n.name) + "</span>" : "")
        });
    });
    html += inputHtml({t: "grp", l: "verdict", f: "scale"}, g.scale.text, {
        label: txtHtml(TXT.verdictScale),
        note: txtHtml(TXT.verdictScaleNote) + " <span class=\"mono\">" + esc(gname) + " scale</span>"
    });
    // the ends of the meter are the limits of the scale triple, which the parse reads like the limits of a field
    const scaleName = g.scale.name || gname + " scale";
    const limits = state.phrases[scaleName] ? state.phrases[scaleName].field.limits : null;
    [["min", TXT.verdictScaleMin], ["max", TXT.verdictScaleMax]].forEach(function (end) {
        html += inputHtml({t: "lim", p: scaleName, k: end[0]}, limits ? limits[end[0]].num : "", {
            label: txtHtml(end[1]), type: "number",
            note: txtHtml(TXT.verdictScaleLimitNote)
        });
    });
    html += inputHtml({t: "grp", l: "verdict", f: "note"}, g.note.text, {
        label: txtHtml(TXT.verdictNote),
        area: true,
        note: "<span class=\"mono\">" + esc(gname) + " note</span>"
    });
    html += "</div>";
    return html;
}

/* the number of a value of an axis of the sensitivity table: the stored value, else the number of a new value */
function levelNumberHtml(n) {
    const entry = levelValue(n);
    const opts = {label: txtHtml(TXT.sensitivityNumber), type: "number", note: txtHtml(TXT.sensitivityNumberNote)};
    const bind = entry === null ? {t: "node", uid: n.uid, f: "number"} : {t: "val", v: entry.vidx};
    const result = inputHtml(bind, entry === null ? (n.number || "") : poolNumber(entry), opts);
    return result;
}

/* the numbers that a preset sets, one per number field of the page: the stored number, a new one or empty */
function presetValuesHtml(n) {
    let html = '<div class="box shared"><div class="box-head"><h4>' + txtHtml(TXT.presetValues) + "</h4><p>" + txtHtml(TXT.presetValuesNote) + "</p></div>";
    presetFields().forEach(function (f) {
        const entry = n.to ? presetEntry(n.to, f.to) : null;
        let num = (n.newValues || {})[f.to] || "";
        if (entry !== null) {
            num = (state.valueDeletes || {})[entry.vidx] ? "" : poolNumber(entry);
        }
        html += inputHtml({t: "pval", uid: n.uid, x: f.to}, num, {
            label: esc(labelInfo(f, null).text), type: "number",
            note: "<span class=\"mono\">" + esc(f.to) + "</span>"
        });
    });
    html += "</div>";
    return html;
}

/* the parts of the sensitivity table that all its axes share: the hint below the table and the results of a cell */
function sensitivityBoxHtml() {
    const g = state.lists.sensitivity;
    const gname = groupName("sensitivity");
    let html = '<div class="box shared"><div class="box-head"><h4>' + txtHtml(TXT.sensitivityBox) + "</h4><p>" + txtHtml(TXT.sensitivityBoxNote) + "</p></div>";
    html += inputHtml({t: "grp", l: "sensitivity", f: "hint"}, g.hint.text, {
        label: txtHtml(TXT.sensitivityHint),
        area: true,
        note: "<span class=\"mono\">" + esc(gname) + " hint</span>"
    });
    [[TXT.sensitivityCellMain, TXT.sensitivityCellMainNote], [TXT.sensitivityCellChange, TXT.sensitivityCellChangeNote]].forEach(function (t, i) {
        const n = g.cells[i];
        html += inputHtml({t: "cell", i: i}, n ? n.to : "", {
            label: txtHtml(t[0]), phrases: true, mono: true,
            note: txtHtml(t[1]) + (n ? " <span class=\"mono\">" + esc(n.name) + "</span>" : "")
        });
    });
    html += "</div>";
    return html;
}

function exampleValueHtml(n) {
    let html = "";
    const f = state.phrases[n.to] ? state.phrases[n.to].field : null;
    const isSelector = f && f.type === FIELD.selector;
    const entry = n.to && !isSelector ? fieldValue(n.to) : null;
    if (entry) {
        html = inputHtml({t: "val", v: entry.vidx}, poolNumber(entry), {
            label: txtHtml(TXT.shownNumber), type: "number",
            note: txtHtml(TXT.valueNote, {[VAR.list]: entry.words.join(", ")})
        });
    }
    return html;
}

function phraseBox(n) {
    const x = n.to;
    const p = phrase(x);
    const K = KIND[n.kind];
    let html = '<div class="box shared"><div class="box-head"><h4>' + txtHtml(TXT.phraseBox, {[VAR.phrase]: x}) + '</h4><span class="chip shared">' + txtHtml(TXT.chipShared) + "</span>" +
        "<p>" + txtHtml(TXT.phraseBoxNote, {[VAR.phrase]: x}) + "</p></div>";
    html += inputHtml({t: "ph", p: x, f: "label"}, p.label.text, {label: txtHtml(TXT.generalLabel), placeholder: cap(x)});
    html += inputHtml({t: "ph", p: x, f: "hint"}, p.hint.text, {label: txtHtml(TXT.generalHint), area: true});
    if (n.kind === "row" || n.kind === "filter") {
        html += checkHtml({t: "ph", p: x, f: "highlight"}, p.highlight.on, txtHtml(TXT.keyFigure));
        html += sideHtml(x, p);
    }
    if (K.field) {
        html += fieldHtml(x, p);
    }
    html += "</div>";
    return html;
}

function sideHtml(x, p) {
    let html = '<div class="fg"><span class="lab">' + txtHtml(TXT.sideResults) + ' <span class="note">' + txtHtml(TXT.sideNote) + '</span></span><div class="mini">';
    p.side.forEach(function (s) {
        html += '<div class="mini-row two">' +
            '<input class="inp mono" list="phraseList" data-bind="' + bindAttr({
                t: "side",
                p: x,
                uid: s.uid
            }) + '" value="' + esc(s.to) + '" aria-label="' + txtHtml(TXT.sidePhrase) + '">' +
            '<button class="ico rm" data-act="rmSide" data-p="' + esc(x) + '" data-uid="' + s.uid + '" aria-label="' + txtHtml(TXT.removeSide) + '">✕</button></div>';
    });
    html += '</div><div><button class="addlink" data-act="addSide" data-p="' + esc(x) + '">' + txtHtml(TXT.addSide) + "</button></div></div>";
    return html;
}

function fieldHtml(x, p) {
    const f = p.field;
    let html = '<div class="fg"><label for="ftype_' + esc(x) + '">' + txtHtml(TXT.fieldType) + "</label>" +
        '<select class="inp" id="ftype_' + esc(x) + '" data-bind="' + bindAttr({t: "ph", p: x, f: "type"}) + '">' +
        '<option value=""' + (f.type === "" ? " selected" : "") + ">" + txtHtml(TXT.typeNumber) + "</option>" +
        '<option value="' + FIELD.number + '"' + (f.type === FIELD.number ? " selected" : "") + ">" + txtHtml(TXT.typeLimits) + "</option>" +
        '<option value="' + FIELD.selector + '"' + (f.type === FIELD.selector ? " selected" : "") + ">" + txtHtml(TXT.phraseSelector) + "</option>" +
        "</select></div>";
    if (f.type !== FIELD.selector) {
        html += '<div class="row2">' +
            inputHtml({t: "lim", p: x, k: "min"}, f.limits.min.num, {label: txtHtml(TXT.minimum), type: "number"}) +
            inputHtml({t: "lim", p: x, k: "max"}, f.limits.max.num, {label: txtHtml(TXT.maximum), type: "number"}) +
            inputHtml({t: "lim", p: x, k: "step"}, f.limits.step.num, {label: txtHtml(TXT.step), type: "number"}) +
            "</div>";
    }
    html += '<div class="fg"><span class="lab">' + txtHtml(TXT.valuePhrases) + ' <span class="note">' + txtHtml(TXT.valuePhrasesNote) + '</span></span><div class="mini">';
    f.valuePhrases.forEach(function (v) {
        html += '<div class="mini-row two"><input class="inp mono" list="phraseList" data-bind="' + bindAttr({
                t: "vp",
                p: x,
                uid: v.uid
            }) + '" value="' + esc(v.to) + '" aria-label="' + txtHtml(TXT.valuePhrase) + '">' +
            '<button class="ico rm" data-act="rmVp" data-p="' + esc(x) + '" data-uid="' + v.uid + '" aria-label="' + txtHtml(TXT.removeValuePhrase) + '">✕</button></div>';
    });
    html += '</div><div><button class="addlink" data-act="addVp" data-p="' + esc(x) + '">' + txtHtml(TXT.addValuePhrase) + "</button></div></div>";
    if (f.type === FIELD.selector) {
        html += optionsHtml(x, f);
    }
    return html;
}

function optionChoices(x, f) {
    const result = [];
    f.options.forEach(function (o) {
        if (o.to) {
            result.push({phrase: o.to, label: o.label.text || cap(o.to)});
        }
    });
    f.isa.forEach(function (o) {
        if (o.from) {
            result.push({phrase: o.from, label: phraseText(o.from, "label") || cap(o.from)});
        }
    });
    if (result.length === 0 && f.valueBased) {
        valueBasedOptions(x).forEach(function (op) {
            result.push(op);
        });
    }
    return result;
}

function valueBasedOptions(x) {
    const seen = new Set();
    const result = [];
    IDX.pool.forEach(function (e) {
        const ph = optionPhrase(e, x);
        if (ph && !seen.has(ph)) {
            seen.add(ph);
            result.push({phrase: ph, label: cap(ph)});
        }
    });
    result.sort(function (a, b) {
        return a.phrase.localeCompare(b.phrase);
    });
    return result;
}

/* the option phrase of a value of a value based selector e.g. east-west of "yield factor, east-west, percent"; */
/* the api sends the words in any order, so the option is the one word that is neither x nor a unit */
function optionPhrase(e, x) {
    let result = "";
    if (e.vidx !== undefined && e.words.length === 3 && e.words.indexOf(x) >= 0) {
        const rest = e.words.filter(function (w) {
            return w !== x && !isUnit(w);
        });
        if (rest.length === 1) {
            result = rest[0];
        }
    }
    return result;
}

function isUnit(w) {
    const result = IDX.unitNames.has(w) || IDX.symbolFor.has(w);
    return result;
}

function optionsHtml(x, f) {
    let html = '<div class="fg"><span class="lab">' + txtHtml(TXT.options) + ' <span class="note">' + txtHtml(TXT.optionsNote, {[VAR.phrase]: x}) + '</span></span><div class="mini">';
    f.options.forEach(function (o, i) {
        html += '<div class="mini-row">' +
            '<input class="inp mono" list="phraseList" data-bind="' + bindAttr({
                t: "opt",
                p: x,
                uid: o.uid,
                f: "to"
            }) + '" value="' + esc(o.to) + '" aria-label="' + txtHtml(TXT.optionPhrase) + '">' +
            '<input class="inp" data-bind="' + bindAttr({
                t: "opt",
                p: x,
                uid: o.uid,
                f: "label"
            }) + '" value="' + esc(o.label.text) + '" placeholder="' + esc(cap(o.to)) + '" aria-label="' + txtHtml(TXT.optionLabel) + '">' +
            '<span style="display:flex">' +
            '<button class="ico" data-act="optUp" data-p="' + esc(x) + '" data-uid="' + o.uid + '" aria-label="' + txtHtml(TXT.moveOptionUp) + '"' + (i === 0 ? " disabled" : "") + ">↑</button>" +
            '<button class="ico rm" data-act="rmOpt" data-p="' + esc(x) + '" data-uid="' + o.uid + '" aria-label="' + txtHtml(TXT.removeOption) + '">✕</button></span></div>';
    });
    html += '</div><div><button class="addlink" data-act="addOpt" data-p="' + esc(x) + '">' + txtHtml(TXT.addOption) + "</button></div></div>";
    html += '<div class="fg"><span class="lab">' + txtHtml(TXT.optionsIsa) + ' <span class="note">' + txtHtml(TXT.optionsIsaNote, {[VAR.phrase]: x}) + '</span></span><div class="mini">';
    f.isa.forEach(function (o, i) {
        html += '<div class="mini-row two">' +
            '<input class="inp mono" list="phraseList" data-bind="' + bindAttr({
                t: "isa",
                p: x,
                uid: o.uid
            }) + '" value="' + esc(o.from) + '" aria-label="' + txtHtml(TXT.isaOptionPhrase) + '">' +
            '<span style="display:flex">' +
            '<button class="ico" data-act="isaUp" data-p="' + esc(x) + '" data-uid="' + o.uid + '" aria-label="' + txtHtml(TXT.moveOptionUp) + '"' + (i === 0 ? " disabled" : "") + ">↑</button>" +
            '<button class="ico rm" data-act="rmIsa" data-p="' + esc(x) + '" data-uid="' + o.uid + '" aria-label="' + txtHtml(TXT.removeOption) + '">✕</button></span></div>';
    });
    html += '</div><div><button class="addlink" data-act="addIsa" data-p="' + esc(x) + '">' + txtHtml(TXT.addIsaOption) + "</button></div></div>";
    html += checkHtml({
        t: "ph",
        p: x,
        f: "valueBased"
    }, f.valueBased, txtHtml(TXT.valueBased), txtHtml(TXT.valueBasedNote, {[VAR.phrase]: x}));
    const choices = optionChoices(x, f);
    html += '<div class="fg"><label for="uses_' + esc(x) + '">' + txtHtml(TXT.selectedOn, {[VAR.phrase]: state.page}) + "</label>" +
        '<select class="inp" id="uses_' + esc(x) + '" data-bind="' + bindAttr({t: "ph", p: x, f: "uses"}) + '">' +
        '<option value="">' + txtHtml(TXT.firstOption) + "</option>" +
        choices.map(function (c) {
            return '<option value="' + esc(c.phrase) + '"' + (c.phrase === f.uses.to ? " selected" : "") + ">" + esc(c.label) + "</option>";
        }).join("") +
        '</select><div class="note">' + txtHtml(TXT.usesNote) + "</div></div>";
    return html;
}

/* ------------------------------------------------------------------ */
/* rendering: the preview of the calculator page                        */
/* ------------------------------------------------------------------ */
/* the settings of the calculator page without its save (system_page::calculator_editor), null on a page without them */
function pageSettings() {
    const el = document.getElementById(PAGE_SETTINGS_ID);
    const result = el === null ? null : parseJson(el.textContent);
    return result;
}

/* true for the editor of the simple page, whose settings have the url of the full page */
function isSimplePage() {
    const settings = pageSettings();
    const result = settings !== null && Boolean(settings.simple);
    return result;
}

/* the preview is the calculator page itself: the script of the page builds it from the data with the unsaved changes,
   so that it calculates its results again like the page; the blocks that the user has opened stay open after a change
   @param pageHost the element of the pane that gets the page
   @param open per collapsed block of the page before the change true if it was open */
function previewPage(pageHost, open) {
    const settings = pageSettings();
    pageHost.className = isSimplePage() ? PREVIEW_STYLE_SIMPLE : PREVIEW_STYLE;
    if (typeof renderCalculatorPage === "function" && settings !== null) {
        renderCalculatorPage(pageHost, editedDoc(), settings, true);
        pageHost.querySelectorAll("details").forEach(function (d, i) {
            d.open = open[i] === true;
        });
    }
}

/* ------------------------------------------------------------------ */
/* formulas                                                             */
/* ------------------------------------------------------------------ */
/* the selection key of a formula in the structure, so that it never matches the uid of an item */
const FORMULA_SEL = "formula:";
const FORMULA_PHRASE = /"([^"]+)"/g;

/* the expression of a formula with the change of this session e.g. "autarky" = ( "direct use" + ... ) / ... */
function formulaExpression(f) {
    const edits = state.formulaEdits || {};
    const result = edits[f.id] !== undefined ? edits[f.id] : (f.expression || "");
    return result;
}

/* the phrase names of an expression: the phrases left of the "=" get the result, the others are the operands */
function expressionPhrases(expression) {
    const text = String(expression);
    const pos = text.indexOf("=");
    const names = function (part) {
        return Array.from(part.matchAll(FORMULA_PHRASE), function (m) {
            return m[1];
        });
    };
    const result = {
        result: pos < 0 ? [] : names(text.slice(0, pos)),
        operands: names(pos < 0 ? text : text.slice(pos + 1))
    };
    return result;
}

/* the formulas that a number of the phrase depends on: every formula whose result is the phrase,
   because e.g. a result can be calculated by one formula per mix, and then the formulas of their
   operands, each formula once and in the order of the calculation chain */
function formulasUsed(name) {
    const result = [];
    const seen = new Set();

    function visit(phr) {
        (DOC.formulas || []).forEach(function (f) {
            if (!seen.has(f.id) && expressionPhrases(formulaExpression(f)).result[0] === phr) {
                seen.add(f.id);
                result.push(f);
                expressionPhrases(formulaExpression(f)).operands.forEach(visit);
            }
        });
    }

    visit(name);
    return result;
}

/* the formula of a selection key of the structure or null if the key selects no formula */
function findFormula(sel) {
    const key = String(sel);
    const id = key.indexOf(FORMULA_SEL) === 0 ? key.slice(FORMULA_SEL.length) : null;
    const result = id === null ? null : (DOC.formulas || []).find(function (f) {
        return String(f.id) === id;
    }) || null;
    return result;
}

function formulaRow(f) {
    const key = FORMULA_SEL + f.id;
    const sel = selected === key ? " sel" : "";
    const changed = formulaExpression(f) !== (f.expression || "") ? '<span class="chip new">' + txtHtml(TXT.chipChanged) + "</span>" : "";
    const result = '<div class="node formula' + sel + '" data-uid="' + esc(key) + '" tabindex="0" role="treeitem" aria-selected="' + (sel ? "true" : "false") + '">' +
        '<span class="txt"><span class="lbl">' + esc(f.name) + "</span>" +
        '<span class="ph mono">' + esc(formulaExpression(f)) + "</span></span>" +
        '<span class="side">' + changed + "</span></div>";
    return result;
}

/* the formula editor (script/formula_editor.js) changes a selected formula in the settings column and
   shows its results until now against the results after the save instead of the page preview; it
   reports every changed expression, which this editor keeps in its change list, undo and save */
const FORMULA_EDITOR_HOST_ID = "calcFormulaEditor";
const FORMULA_COMPARE_HOST_ID = "calcFormulaCompare";
let formulaEditor = null;
let formulaEditorDoc = null;

/* the formula editor of the loaded data, started once and loaded again if another phrase is loaded */
function formulaEditorOfDoc() {
    if (formulaEditor !== null && formulaEditorDoc !== DOC) {
        formulaEditorDoc = DOC;
        formulaEditor.load(DOC);
    } else if (formulaEditor === null) {
        formulaEditorDoc = DOC;
        formulaEditor = startFormulaEditor({
            editorHost: document.getElementById(FORMULA_EDITOR_HOST_ID),
            compareHost: document.getElementById(FORMULA_COMPARE_HOST_ID),
            doc: DOC,
            onChange: function (id, text) {
                mutate(function () {
                    setBound({t: "frm", id: id}, text);
                }, {key: "frm:" + id, keepInspector: true});
            },
            toast: toast
        });
    }
    return formulaEditor;
}

/* show the formula editor instead of the settings if a formula is selected, with the changes of this editor */
function showFormulaEditor(f) {
    const editor = f ? formulaEditorOfDoc() : null;
    document.getElementById("insp").hidden = editor !== null;
    document.getElementById(FORMULA_EDITOR_HOST_ID).hidden = editor === null;
    if (editor !== null) {
        editor.setTexts(state.formulaEdits || {});
        editor.select(f.id);
    }
}

/* ------------------------------------------------------------------ */
/* sources                                                              */
/* ------------------------------------------------------------------ */
/* the selection key of a source in the structure, so that it never matches the uid of an item or a formula */
const SOURCE_SEL = "source:";
/* the key of the list of the sources in the page structure, below the lists of the page */
const SOURCE_LIST = "source";
/* the fields of a source that the editor changes, in the order of the settings */
const SOURCE_FIELDS = ["name", "description", "url", "doi"];

/* a field of a source with the change of this session e.g. its url */
function sourceField(s, f) {
    const edit = (state.sourceEdits || {})[s.id] || {};
    const result = edit[f] !== undefined ? edit[f] : (s[f] || "");
    return result;
}

/* the source of a selection key of the structure or null if the key selects no source */
function findSource(sel) {
    const key = String(sel);
    const id = key.indexOf(SOURCE_SEL) === 0 ? key.slice(SOURCE_SEL.length) : null;
    const result = id === null ? null : (DOC.sources || []).find(function (s) {
        return String(s.id) === id;
    }) || null;
    return result;
}

/* the source of a name as the page preview shows it, so with the change of this session */
function sourceOfName(name) {
    const result = (DOC.sources || []).find(function (s) {
        return sourceField(s, "name") === name;
    }) || null;
    return result;
}

function sourceRow(s) {
    const key = SOURCE_SEL + s.id;
    const sel = selected === key ? " sel" : "";
    const changed = SOURCE_FIELDS.some(function (f) {
        return sourceField(s, f) !== (s[f] || "");
    }) ? '<span class="chip new">' + txtHtml(TXT.chipChanged) + "</span>" : "";
    const result = '<div class="node source' + sel + '" data-uid="' + esc(key) + '" tabindex="0" role="treeitem" aria-selected="' + (sel ? "true" : "false") + '">' +
        '<span class="txt"><span class="lbl">' + esc(sourceField(s, "name")) + "</span>" +
        '<span class="ph mono">' + esc(sourceField(s, "url") || "—") + "</span></span>" +
        '<span class="side">' + changed + "</span></div>";
    return result;
}

/* the settings of a source, which is not part of the page but of every page that shows a value of it */
function sourceInspector(s) {
    const bind = function (f) {
        return {t: "src", id: s.id, f: f};
    };
    let html = '<div class="insp-title"><span class="kind">' + txtHtml(TXT.kindSource) + '</span><span class="big">' + esc(sourceField(s, "name")) + "</span></div>";
    html += inputHtml(bind("name"), sourceField(s, "name"), {label: txtHtml(TXT.sourceName), note: txtHtml(TXT.sourceNameNote)});
    html += inputHtml(bind("description"), sourceField(s, "description"), {
        label: txtHtml(TXT.sourceDescription),
        area: true,
        note: txtHtml(TXT.sourceDescriptionNote)
    });
    html += inputHtml(bind("url"), sourceField(s, "url"), {label: txtHtml(TXT.sourceUrl), mono: true});
    html += inputHtml(bind("doi"), sourceField(s, "doi"), {label: txtHtml(TXT.sourceDoi), mono: true});
    return html;
}

/* a changed field of a source; a new name also changes the texts of the editor that name the source by
   {source:…}, but an empty name leaves them, because the pod refuses a source without a name */
function setSourceField(id, f, value) {
    state.sourceEdits = state.sourceEdits || {};
    const s = findSource(SOURCE_SEL + id);
    if (s) {
        const edit = state.sourceEdits[id] || {};
        const text = f === "name" ? value.trim() : value;
        if (f === "name" && text !== "") {
            renameSourceRefs(edit.ref !== undefined ? edit.ref : s.name, text);
            edit.ref = text;
        }
        if (text === (s[f] || "")) {
            delete edit[f];
        } else {
            edit[f] = text;
        }
        state.sourceEdits[id] = edit;
    }
}

/* the placeholders {source:…} of the old name in every text of the editor e.g. of an argument or a hint */
function renameSourceRefs(oldName, newName) {
    const from = "{source:" + oldName + "}";
    const to = "{source:" + newName + "}";
    const visit = function (obj) {
        Object.keys(obj).forEach(function (k) {
            const v = obj[k];
            if (k === "text" && typeof v === "string") {
                obj[k] = v.split(from).join(to);
            } else if (v !== null && typeof v === "object") {
                visit(v);
            }
        });
    };
    if (oldName !== newName) {
        visit({lists: state.lists, phrases: state.phrases, kept: state.keptClaims || []});
    }
}

/* ------------------------------------------------------------------ */
/* rendering: texts, changes and json                                   */
/* ------------------------------------------------------------------ */
function textsPane() {
    const rows = [];
    rows.push({
        own: state.base + " label",
        where: txt(TXT.pageTitle),
        bind: {t: "ph", p: state.base, f: "label"},
        text: phraseText(state.base, "label"),
        shared: false
    });
    rows.push({
        own: state.base + " hint",
        where: txt(TXT.leadText),
        bind: {t: "ph", p: state.base, f: "hint"},
        text: phraseText(state.base, "hint"),
        shared: false
    });

    /* the short label and the short text of an item, a list or the page that the simple page shows */
    function addSimple(s, owner, bind, hasText) {
        const name = s.name || (owner + " simple");
        if (s.on) {
            rows.push({
                own: name,
                where: txt(TXT.simpleLabel),
                bind: Object.assign({t: "simple", f: "label"}, bind),
                text: s.label,
                shared: false
            });
        }
        if (s.on && (hasText || s.hint.text)) {
            rows.push({
                own: name + " hint",
                where: txt(TXT.simpleText),
                bind: Object.assign({t: "simple", f: "hint"}, bind),
                text: s.hint.text,
                shared: false
            });
        }
    }

    addSimple((state.phrases[state.base] || emptyPhrase()).simple, state.base, {p: state.base}, true);
    LISTS.forEach(function (L) {
        rows.push({
            own: groupName(L.key) + " label",
            where: txt(TXT.listHeading, {[VAR.name]: L.title}),
            bind: {t: "grp", l: L.key},
            text: state.lists[L.key].label.text,
            shared: false,
            ph: L.fallback
        });
        addSimple(state.lists[L.key].simple, groupName(L.key), {l: L.key}, L.simpleText);
    });
    walkAll(function (n, parent) {
        const info = labelInfo(n, parent);
        rows.push({
            own: n.name + " label",
            where: KIND[n.kind].name,
            bind: {t: "node", uid: n.uid, f: "label"},
            text: n.label.text,
            shared: false,
            ph: info.from === FROM_ITEM ? "" : info.text
        });
        if (KIND[n.kind].hint || n.hint.text) {
            rows.push({
                own: n.name + " hint",
                where: txt(TXT.kindHint, {[VAR.type]: KIND[n.kind].name}),
                bind: {t: "node", uid: n.uid, f: "hint"},
                text: n.hint.text,
                shared: false,
                ph: hintInfo(n).from === FROM_ITEM ? "" : hintInfo(n).text
            });
        }
        addSimple(n.simple, n.name, {uid: n.uid}, KIND[n.kind].simpleText);
    });
    Object.keys(state.phrases).sort().forEach(function (x) {
        const p = state.phrases[x];
        if (x !== state.base && p.label.text) {
            rows.push({
                own: x + " label",
                where: txt(TXT.phraseLabel),
                bind: {t: "ph", p: x, f: "label"},
                text: p.label.text,
                shared: true
            });
        }
        if (x !== state.base && p.hint.text) {
            rows.push({
                own: x + " hint",
                where: txt(TXT.phraseHint),
                bind: {t: "ph", p: x, f: "hint"},
                text: p.hint.text,
                shared: true
            });
        }
        p.field.options.forEach(function (o) {
            if (o.label.text) {
                rows.push({
                    own: o.name + " label",
                    where: txt(TXT.optionOf, {[VAR.phrase]: x}),
                    bind: {t: "opt", p: x, uid: o.uid, f: "label"},
                    text: o.label.text,
                    shared: true
                });
            }
        });
    });
    const sharedChip = '<span class="chip shared">' + txtHtml(TXT.chipShared) + "</span>";
    let html = '<p style="margin:0 0 12px;color:var(--muted);font-size:12.5px">' + txtHtml(TXT.textsIntro) + " " + sharedChip + " " + txtHtml(TXT.textsShared) + "</p>";
    html += '<div class="scrollx"><table class="texts"><thead><tr><th>' + txtHtml(TXT.colTriple) + "</th><th>" + txtHtml(TXT.colText) + "</th></tr></thead><tbody>";
    rows.forEach(function (r) {
        html += '<tr><td><div class="own">' + esc(r.own) + '</div><div style="font-size:11.5px;color:var(--muted)">' + esc(r.where) + (r.shared ? " " + sharedChip : "") + "</div></td>" +
            '<td><input class="inp" data-bind="' + bindAttr(r.bind) + '" value="' + esc(r.text) + '" placeholder="' + esc(r.ph || "") + '" aria-label="' + esc(r.own) + '"></td></tr>';
    });
    html += "</tbody></table></div>";
    return html;
}

function tripleLine(t) {
    const hasText = t.description && [KW.label, KW.hint, KW.simple].indexOf(t.to) >= 0;
    const result = (t.name ? t.name + " = " : "") + t.from + " · " + t.verb + " · " + t.to + (hasText ? " → “" + t.description + "”" : "");
    return result;
}

function changesPane() {
    const o = lastOutput || buildOutput();
    const c = o.changes;
    let html = '<div class="chg">';
    if (o.warnings.length > 0) {
        html += "<div><h3>" + txtHtml(TXT.checkBeforeSaving) + "</h3><ul>" + o.warnings.map(function (w) {
            return '<li class="wrn">' + esc(w) + "</li>";
        }).join("") + "</ul></div>";
    }
    if (o.changed === 0) {
        html += '<p style="color:var(--muted);margin:0">' + txtHtml(TXT.noChangesSince) + "</p>";
    } else if (SOURCE.mode === "api") {
        html += '<p style="color:var(--muted);margin:0">' + txtHtml(TXT.saveSends) + "</p>";
    }
    if (c.add.length) {
        html += "<div><h3>" + txtHtml(TXT.addedTriples, {[VAR.count]: c.add.length}) + "</h3><ul>" + c.add.map(function (t) {
            return '<li class="add">+ ' + esc(tripleLine(t)) + "</li>";
        }).join("") + "</ul></div>";
    }
    if (c.mod.length) {
        html += "<div><h3>" + txtHtml(TXT.changedTriples, {[VAR.count]: c.mod.length}) + "</h3><ul>" + c.mod.map(function (m) {
            return '<li class="mod">' + esc(tripleLine(m.before)) + "<br>→ " + esc(tripleLine(m.after)) + "</li>";
        }).join("") + "</ul></div>";
    }
    if (c.del.length) {
        html += "<div><h3>" + txtHtml(TXT.removedTriples, {[VAR.count]: c.del.length}) + "</h3><ul>" + c.del.map(function (d) {
            return '<li class="del">− ' + esc(tripleLine(d.t)) + "</li>";
        }).join("") + "</ul></div>";
    }
    if (c.values.length) {
        html += "<div><h3>" + txtHtml(TXT.values, {[VAR.count]: c.values.length}) + "</h3><ul>" + c.values.map(function (v) {
            return '<li class="' + v.kind + '">' + esc(v.text) + "</li>";
        }).join("") + "</ul></div>";
    }
    if (c.words.length) {
        html += "<div><h3>" + txtHtml(TXT.newWords, {[VAR.count]: c.words.length}) + "</h3><ul>" + c.words.map(function (w) {
            return '<li class="add">+ ' + esc(w) + "</li>";
        }).join("") + "</ul></div>";
    }
    if (c.formulas.length) {
        html += "<div><h3>" + txtHtml(TXT.changedFormulas, {[VAR.count]: c.formulas.length}) + "</h3><ul>" + c.formulas.map(function (f) {
            return '<li class="mod">' + esc(f.name) + ": " + esc(f.before) + "<br>→ " + esc(f.after) + "</li>";
        }).join("") + "</ul></div>";
    }
    if (c.sources.length) {
        html += "<div><h3>" + txtHtml(TXT.changedSources, {[VAR.count]: c.sources.length}) + "</h3><ul>" + c.sources.map(function (s) {
            return '<li class="mod">' + esc(s.name) + ": " + s.fields.map(function (x) {
                return esc(x.field + " " + x.before) + "<br>→ " + esc(x.after);
            }).join("<br>") + "</li>";
        }).join("") + "</ul></div>";
    }
    html += "</div>";
    return html;
}

/* the html id of the json of the Definition tab, which the copy reads */
const JSON_TEXT_ID = "jsonText";

/* the Definition tab: the data of the page with the unsaved changes as the export saves it, read only,
   because a json loaded as the data would start the editor again without the unsaved changes */
function jsonPane() {
    const text = DOC && state.page ? exportJson(editedDoc()) : "";
    const html = '<div class="json-box">'
        + '<p class="note">' + txtHtml(TXT.jsonNote) + "</p>"
        + '<div class="controls"><button type="button" class="btn" data-act="copyJson">' + txtHtml(TXT.copy) + "</button></div>"
        + '<textarea id="' + JSON_TEXT_ID + '" readonly spellcheck="false">' + esc(text) + "</textarea>"
        + "</div>";
    return html;
}

/* copy the json of the Definition tab, or select it for the copy by the keyboard if the browser refuses */
function copyJson() {
    const ta = document.getElementById(JSON_TEXT_ID);
    const manual = function () {
        ta.focus();
        ta.select();
        toast(txt(TXT.copyManual));
    };
    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(ta.value).then(function () {
            toast(txt(TXT.copied));
        }).catch(manual);
    } else {
        manual();
    }
}

/* the entry point of the pod that creates the pdf of the posted data (http/calculator_pdf.php), below the root of the pod */
const PDF_ROUTE = "http/calculator_pdf.php";
const PDF_TYPE = "application/pdf";
const PDF_EXT = ".pdf";
let pdfCreating = false;

/* the PDF tab: what the pdf contains and the button that creates it, which only a pod can do */
function pdfPane() {
    const blocked = !SOURCE.online || !DOC || !state.page || pdfCreating;
    const html = '<div class="json-box">'
        + '<p class="note">' + txtHtml(TXT.pdfNote) + "</p>"
        + (SOURCE.online ? "" : '<p class="note">' + txtHtml(TXT.pdfOffline) + "</p>")
        + '<div class="controls"><button type="button" class="btn primary" data-act="createPdf"' + (blocked ? " disabled" : "") + ">"
        + txtHtml(TXT.pdfCreate) + "</button></div>"
        + "</div>";
    return html;
}

/* post the data of the page with the unsaved changes, i.e. the json of the export, to the pod and
   save the pdf of the answer as a file by the download of the browser */
async function createPdf() {
    if (SOURCE.online && DOC && state.page && !pdfCreating) {
        pdfCreating = true;
        renderPane();
        notice(txtHtml(TXT.pdfCreating), "");
        const pdfUrl = SOURCE.root + PDF_ROUTE;
        const headers = apiStatus.headers({"Content-Type": "application/json", Accept: PDF_TYPE}, pdfUrl);
        const token = document.querySelector('input[name="' + SESSION_TOKEN_NAME + '"]');
        if (token) {
            headers[CSRF_HEADER] = token.value;
        }
        let problem = "";
        try {
            const resp = await fetch(pdfUrl, {
                method: "POST", credentials: "same-origin", headers: headers, body: exportJson(editedDoc())
            });
            if (resp.ok) {
                /* the step of the pdf that takes the time behind the notice until the pdf has arrived */
                const bytes = await apiStatus.answerBytes(resp, function (status) {
                    notice(txtHtml(TXT.pdfCreating) + " " + esc(status), "");
                });
                const isPdf = bytes.length >= 5
                    && bytes[0] === 0x25 && bytes[1] === 0x50
                    && bytes[2] === 0x44 && bytes[3] === 0x46 && bytes[4] === 0x2D;
                if (isPdf) {
                    const name = selectionName(DOC).replace(EXPORT_NAME_CHAR, EXPORT_NAME_REPLACE) + PDF_EXT;
                    const url = URL.createObjectURL(new Blob([bytes], {type: PDF_TYPE}));
                    const link = document.createElement("a");
                    link.href = url;
                    link.download = name;
                    document.body.appendChild(link);
                    link.click();
                    link.remove();
                    URL.revokeObjectURL(url);
                    notice("", "");
                    toast(txt(TXT.pdfCreated, {[VAR.name]: name}));
                } else {
                    problem = new TextDecoder().decode(bytes).trim() || String(resp.status);
                }
            } else {
                problem = (await resp.text()) || String(resp.status);
            }
        } catch (e) {
            problem = e.message || txt(TXT.noAnswer);
        }
        if (problem) {
            notice(txtHtml(TXT.pdfFailed, {[VAR.value]: problem}), "err");
        }
        pdfCreating = false;
        renderPane();
    }
}

function renderPane() {
    const host = document.getElementById("pane");
    // the collapsed blocks of the preview before the change, which stay open in the preview drawn again
    const open = Array.from(host.querySelectorAll("." + PREVIEW_STYLE + " details")).map(function (d) {
        return d.open;
    });
    let html = "";
    if (activeTab === "page") {
        html = '<div class="' + PREVIEW_STYLE + '"></div>';
    } else if (activeTab === "texts") {
        html = textsPane();
    } else if (activeTab === "json") {
        html = jsonPane();
    } else if (activeTab === "pdf") {
        html = pdfPane();
    } else {
        html = changesPane();
    }
    host.innerHTML = html;
    if (activeTab === "page") {
        previewPage(host.firstChild, open);
    }
    host.querySelectorAll('[data-sel="' + CSS.escape(String(selected)) + '"]').forEach(function (el) {
        el.classList.add("is-sel");
    });
    document.querySelectorAll(".tab").forEach(function (t) {
        t.setAttribute("aria-selected", t.dataset.tab === activeTab ? "true" : "false");
    });
    /* a selected formula shows the results until now against the results after the save of the formula editor */
    const compare = activeTab === "page" && findFormula(selected) !== null;
    host.hidden = compare;
    document.getElementById(FORMULA_COMPARE_HOST_ID).hidden = !compare;
}

function renderPhraseList() {
    const dl = document.getElementById("phraseList");
    const names = Array.from(IDX.known).filter(Boolean).sort(function (a, b) {
        return a.localeCompare(b);
    });
    dl.innerHTML = names.map(function (n) {
        return '<option value="' + esc(n) + '"></option>';
    }).join("");
}

function renderAll() {
    renderPhraseList();
    renderTree();
    renderInspector();
    renderPane();
    refreshStatus();
    document.querySelector(".work").hidden = !state.page;
    const phraseIn = document.getElementById("phraseIn");
    if (document.activeElement !== phraseIn) {
        phraseIn.value = state.page;
    }
    const chip = document.getElementById("srcChip");
    chip.hidden = SOURCE.mode !== "api";
    chip.className = "chip live";
    chip.textContent = txt(TXT.chipDatabase);
    chip.title = DOC_NAME;
    const view = document.getElementById("btnView");
    view.hidden = SOURCE.mode !== "api" || !SOURCE.pageId;
    view.href = SOURCE.root + "http/view.php?m=" + (isSimplePage() ? "simple_calculator" : "calculator") + "&id=" + SOURCE.pageId;
    document.getElementById("btnExport").disabled = !state.page;
}

/* ------------------------------------------------------------------ */
/* actions                                                              */
/* ------------------------------------------------------------------ */
function newNode(kind) {
    const result = {
        uid: uid(), kind: kind, src: null, name: "", nameAuto: true, verb: KIND[kind].verb, to: "",
        label: newProp(null, null, ""), hint: newProp(null, null, ""), simple: newSimple(null, null, false, ""),
        highlight: newFlag(null, null, false), signed: newFlag(null, null, false),
        orderSrc: null, orderName: null, orderPrev: null, children: []
    };
    if (kind === "argument") {
        result.claim = newClaim();
    }
    if (KIND[kind].text) {
        result.text = "";
    }
    return result;
}

function focusPhrase(id) {
    setTimeout(function () {
        const el = document.getElementById("f_phrase_" + id);
        if (el) {
            el.focus();
        }
    }, 30);
}

function addTop(listKey) {
    const n = newNode(listKey);
    openLists.add(listKey);
    mutate(function () {
        state.lists[listKey].items.push(n);
        n.name = uniqueName(conventionalName(n, groupName(listKey)), n);
        selected = n.uid;
    });
    focusPhrase(n.uid);
}

function addChild(parentId, kind) {
    const hit = findNode(parentId);
    const n = newNode(kind);
    if (hit) {
        mutate(function () {
            hit.node.children.push(n);
            n.name = uniqueName(conventionalName(n, hit.node.name), n);
            selected = n.uid;
        });
        focusPhrase(n.uid);
    }
}

function removeNode(id) {
    const hit = findNode(id);
    if (hit) {
        mutate(function () {
            hit.arr.splice(hit.index, 1);
            // the claim of a removed argument stays like the phrase of a removed input, because other pages can name it
            if (hit.node.claim && hit.node.claim.src !== null) {
                state.keptClaims = (state.keptClaims || []).concat([hit.node.claim]);
            }
            if (selected === id) {
                selected = hit.parent ? hit.parent.uid : "page";
            }
        });
        toast(txt(TXT.removed));
    }
}

function moveNode(id, delta) {
    const hit = findNode(id);
    if (hit) {
        const j = hit.index + delta;
        if (j >= 0 && j < hit.arr.length) {
            mutate(function () {
                const item = hit.arr.splice(hit.index, 1)[0];
                hit.arr.splice(j, 0, item);
            });
        }
    }
}

/* drag and drop: an item can move within its list or to another list of the same kind */
function dropNode(dragId, targetId, after) {
    const src = findNode(dragId);
    const dst = findNode(targetId);
    const allowed = src && dst && src.node.kind === dst.node.kind && dragId !== targetId && !isInside(dst.node, src.node);
    if (allowed) {
        mutate(function () {
            src.arr.splice(src.index, 1);
            const again = findNode(targetId);
            const pos = again.index + (after ? 1 : 0);
            again.arr.splice(pos, 0, src.node);
        });
    }
}

function isInside(node, maybeAncestor) {
    let result = false;

    function walk(n) {
        n.children.forEach(function (c) {
            if (c === node) {
                result = true;
            }
            walk(c);
        });
    }

    walk(maybeAncestor);
    return result;
}

function phraseListAction(act, x, id) {
    const p = phrase(x);
    const f = p.field;
    mutate(function () {
        if (act === "addSide") {
            p.side.push({uid: uid(), src: null, name: null, to: ""});
        } else if (act === "rmSide") {
            p.side = p.side.filter(function (s) {
                return s.uid !== id;
            });
        } else if (act === "addVp") {
            f.valuePhrases.push({uid: uid(), src: null, name: null, to: "", fvpSrc: null, fvpName: null});
        } else if (act === "rmVp") {
            f.valuePhrases = f.valuePhrases.filter(function (v) {
                return v.uid !== id;
            });
        } else if (act === "addOpt") {
            f.options.push({
                uid: uid(),
                src: null,
                name: "",
                nameAuto: true,
                to: "",
                label: newProp(null, null, ""),
                orderSrc: null,
                orderName: null,
                orderPrev: null
            });
        } else if (act === "rmOpt") {
            f.options = f.options.filter(function (o) {
                return o.uid !== id;
            });
        } else if (act === "optUp") {
            moveInArray(f.options, id, -1);
        } else if (act === "addIsa") {
            f.isa.push({
                uid: uid(),
                src: null,
                name: null,
                from: "",
                orderSrc: null,
                orderName: null,
                orderPrev: null
            });
        } else if (act === "rmIsa") {
            f.isa = f.isa.filter(function (o) {
                return o.uid !== id;
            });
        } else if (act === "isaUp") {
            moveInArray(f.isa, id, -1);
        }
    });
}

function moveInArray(arr, id, delta) {
    const i = arr.findIndex(function (o) {
        return o.uid === id;
    });
    const j = i + delta;
    if (i >= 0 && j >= 0 && j < arr.length) {
        const item = arr.splice(i, 1)[0];
        arr.splice(j, 0, item);
    }
}

/* one setter for every bound input */
function readEl(el) {
    let result = el.value;
    if (el.type === "checkbox") {
        result = el.checked;
    }
    return result;
}

function setBound(b, value) {
    if (b.t === "node") {
        const hit = findNode(b.uid);
        if (hit) {
            setNodeField(hit, b.f, value);
        }
    } else if (b.t === "arg") {
        const hit = findNode(b.uid);
        if (hit && hit.node.claim) {
            setClaimField(hit, b.f, value);
        }
    } else if (b.t === "simple") {
        setSimpleField(b, value);
    } else if (b.t === "src") {
        setSourceField(b.id, b.f, value);
    } else if (b.t === "cmp") {
        setComparedPhrase(b.i, value);
    } else if (b.t === "cell") {
        setCellPhrase(b.i, value);
    } else if (b.t === "pval") {
        const hit = findNode(b.uid);
        if (hit) {
            setPresetValue(hit.node, b.x, value);
        }
    } else if (b.t === "grp") {
        // a text of a list: its heading by default, else e.g. the scale of the verdict
        state.lists[b.l][b.f || "label"].text = value;
    } else if (b.t === "ph") {
        setPhraseField(b.p, b.f, value);
    } else if (b.t === "lim") {
        phrase(b.p).field.limits[b.k].num = String(value).trim();
    } else if (b.t === "val") {
        const orig = (DOC.values || [])[b.v];
        if (orig && String(orig.number) === String(value)) {
            delete state.valueEdits[b.v];
        } else {
            state.valueEdits[b.v] = String(value).trim();
        }
    } else if (b.t === "frm") {
        /* a draft of an older editor has no formula edits yet */
        state.formulaEdits = state.formulaEdits || {};
        const f = findFormula(FORMULA_SEL + b.id);
        if (f && (f.expression || "") === value) {
            delete state.formulaEdits[b.id];
        } else {
            state.formulaEdits[b.id] = value;
        }
    } else if (b.t === "side") {
        const s = phrase(b.p).side.find(function (x) {
            return x.uid === b.uid;
        });
        if (s) {
            s.to = value.trim();
        }
    } else if (b.t === "vp") {
        const v = phrase(b.p).field.valuePhrases.find(function (x) {
            return x.uid === b.uid;
        });
        if (v) {
            v.to = value.trim();
        }
    } else if (b.t === "opt") {
        const o = phrase(b.p).field.options.find(function (x) {
            return x.uid === b.uid;
        });
        if (o && b.f === "to") {
            o.to = value.trim();
            if (o.nameAuto) {
                o.name = b.p + " option " + o.to;
            }
        } else if (o) {
            o.label.text = value;
        }
    } else if (b.t === "isa") {
        const o = phrase(b.p).field.isa.find(function (x) {
            return x.uid === b.uid;
        });
        if (o) {
            o.from = value.trim();
        }
    }
}

function setNodeField(hit, f, value) {
    const n = hit.node;
    if (f === "to") {
        n.to = value.trim();
        refreshAutoName(hit);
    } else if (f === "name") {
        const oldName = n.name;
        n.name = value.trim();
        n.nameAuto = false;
        renameRefs(oldName, n.name);
    } else if (f === "label") {
        n.label.text = value;
    } else if (f === "hint") {
        n.hint.text = value;
    } else if (f === "text") {
        n.text = value;
    } else if (f === "number") {
        // the number of a new value of an axis of the sensitivity table, which has no stored value yet
        n.number = value.trim();
    } else if (f === "highlight") {
        n.highlight.on = Boolean(value);
    } else if (f === "signed") {
        n.signed.on = Boolean(value);
    }
}

/* a field of the simple page setting of an item (b.uid), a list (b.l) or the page phrase (b.p); an item, a list or a
   page shown for the first time gets the label of the full page as its short label, because the simple page shows
   no other label */
function setSimpleField(b, value) {
    const hit = b.uid ? findNode(b.uid) : null;
    let s = null;
    let label = "";
    if (hit) {
        s = hit.node.simple;
        label = labelInfo(hit.node, hit.parent).text;
    } else if (b.l) {
        const L = LISTS.find(function (x) {
            return x.key === b.l;
        });
        s = state.lists[b.l].simple;
        // the simple page has a heading per side of the arguments
        label = b.l === "argument" ? txt(TXT.argumentPro) + " | " + txt(TXT.argumentContra) : state.lists[b.l].label.text || L.fallback;
    } else if (b.p) {
        s = phrase(b.p).simple;
        label = phraseText(b.p, "label") || cap(b.p);
    }
    if (s !== null && b.f === "on") {
        s.on = Boolean(value);
        s.label = s.label || label;
    } else if (s !== null && b.f === "label") {
        s.label = value;
    } else if (s !== null && b.f === "hint") {
        s.hint.text = value;
    }
}

/* the phrase of the result (0) or of the threshold (1) that the verdict compares; a verdict without them gets them
   with the name of their role e.g. "new NPP verdict threshold", the threshold after the result */
function setComparedPhrase(i, value) {
    const g = state.lists.verdict;
    for (let k = g.compared.length; k <= i; k++) {
        const n = newNode("sub");
        n.verb = WITH;
        n.name = groupName("verdict") + " " + COMPARED_ROLES[k];
        g.compared.push(n);
    }
    g.compared[i].to = value.trim();
}

/* the result of the number in a cell (0) or of the one in brackets (1) of the sensitivity table; a table without them
   gets them with the name of their role, the one in brackets after the one in the cell */
function setCellPhrase(i, value) {
    const g = state.lists.sensitivity;
    const cname = cellGroupName(g, groupName("sensitivity"));
    for (let k = g.cells.length; k <= i; k++) {
        const n = newNode("sub");
        n.name = cname + " " + CELL_ROLES[k];
        g.cells.push(n);
    }
    g.cells[i].to = value.trim();
}

/* a field of the claim of an argument; a claim named by its parts follows a changed part, and so does the argument
   that names the claim, because a moved argument changes the verb and so the name of its claim */
function setClaimField(hit, f, value) {
    const c = hit.node.claim;
    if (f === "text") {
        c.text = value;
    } else if (f === "label") {
        c.label.text = value;
    } else if (f === "from" || f === "verb" || f === "to") {
        c[f] = value.trim();
        if (c.nameAuto) {
            c.name = claimAutoName(c.from, c.verb, c.to);
        }
        // without a reason or a claim argued about there is no claim, so nothing of the argument is saved
        hit.node.to = c.from && c.to ? c.name : "";
        refreshAutoName(hit);
    }
}

function setPhraseField(x, f, value) {
    const p = phrase(x);
    if (f === "label") {
        p.label.text = value;
    } else if (f === "hint") {
        p.hint.text = value;
    } else if (f === "more") {
        p.more.text = value;
    } else if (f === "highlight") {
        p.highlight.on = Boolean(value);
    } else if (f === "type") {
        p.field.type = value;
    } else if (f === "valueBased") {
        p.field.valueBased = Boolean(value);
    } else if (f === "uses") {
        p.field.uses.to = value;
    }
}

/* ------------------------------------------------------------------ */
/* saving                                                               */
/* ------------------------------------------------------------------ */
function toast(msg) {
    const t = document.getElementById("toast");
    t.textContent = msg;
    t.classList.add("on");
    clearTimeout(toast.timer);
    toast.timer = setTimeout(function () {
        t.classList.remove("on");
    }, 2200);
}

/* ------------------------------------------------------------------ */
/* the api of the zukunft.com pod                                       */
/* ------------------------------------------------------------------ */
function apiUrl(route, params) {
    const p = params || {};
    const qs = Object.keys(p).filter(function (k) {
        return p[k] !== undefined && p[k] !== null && p[k] !== "";
    }).map(function (k) {
        return encodeURIComponent(k) + "=" + encodeURIComponent(p[k]);
    }).join("&");
    /* with the slash of the api directory, because the redirect of the server would turn a post into a get without the body */
    const result = SOURCE.base + route + "/" + (qs ? "?" + qs : "");
    return result;
}

/* the json of the pod, where an id beyond the safe integer of javascript e.g. the group id of a value
   is kept as text, so that a save sends the id unchanged; a shorter id stays a number */
function parseJson(text) {
    const result = JSON.parse(text.replace(/("id":\s*)(-?\d{16,})(?=\s*[,}\]])/g, '$1"$2"'));
    return result;
}

/* the body of an api answer; a message may come with or without the "body" header */
function unwrap(json) {
    let result = json;
    if (json && !Array.isArray(json) && json.body !== undefined) {
        result = json.body;
    }
    return result;
}

function asList(json, key) {
    const body = unwrap(json);
    let result = [];
    if (Array.isArray(body)) {
        result = body;
    } else if (body && Array.isArray(body[key])) {
        result = body[key];
    }
    return result;
}

/* the url of the page for the key e.g. LINK_LOGIN, empty if the page has none e.g. the demo file */
function pageLink(key) {
    const el = document.getElementById(EDITOR_LINKS_ID);
    const links = el ? JSON.parse(el.textContent) : {};
    const result = links[key] || "";
    return result;
}

/* below a refusal for the session, e.g. an expired session or a page of a user who has logged out since, the hint to
   log in again with a link, because the draft keeps the changes; empty for any other answer */
function reloginHtml(r) {
    let result = "";
    const url = pageLink(LINK_LOGIN);
    if (r.status === HTTP_UNAUTHORIZED && url) {
        result = "<br>" + txtHtml(TXT.relogin) + ' <a href="' + esc(url) + '">' + txtHtml(TXT.reloginLink) + "</a>";
    }
    return result;
}

/* one api call; never throws, the answer says if it worked */
async function apiCall(method, route, params, body) {
    const url = apiUrl(route, params);
    const opts = {method: method, credentials: "same-origin", headers: apiStatus.headers({Accept: "application/json"}, url)};
    if (body !== undefined) {
        opts.headers["Content-Type"] = "application/json";
        opts.body = JSON.stringify(body);
    }
    const token = document.querySelector('input[name="' + SESSION_TOKEN_NAME + '"]');
    if (method !== "GET" && token && new URL(url, location.href).origin === location.origin) {
        opts.headers[CSRF_HEADER] = token.value;
    }
    let result = {ok: false, status: 0, json: null, message: ""};
    try {
        const resp = await fetch(url, opts);
        /* the step of a slow call below the toolbar until its answer */
        let waited = false;
        const text = await apiStatus.answerText(resp, function (status) {
            waited = true;
            notice(esc(status), "");
        });
        if (waited) {
            notice("", "");
        }
        let json = null;
        try {
            json = text ? parseJson(text) : null;
        } catch (e) {
            json = null;
        }
        let message = "";
        /* the reason of a refusal, which the pod sends as json_fields::MSG */
        if (json && !Array.isArray(json) && json.message) {
            message = String(json.message);
        } else if (!resp.ok) {
            message = txt(TXT.podAnswered, {[VAR.value]: resp.status + " " + resp.statusText, [VAR.name]: method + " " + route});
        }
        result = {ok: resp.ok && !(json && json.message), status: resp.status, json: json, message: message};
    } catch (e) {
        result = {ok: false, status: 0, json: null, message: txt(TXT.podUnreachable, {[VAR.value]: e.message})};
    }
    return result;
}

/* a reference of the update put message by its database id, or by its name only if it has no id yet
   e.g. a word that the same message adds */
function addRef(json, idKey, nameKey, id, name) {
    if (id !== undefined) {
        json[idKey] = id;
    } else {
        json[nameKey] = name;
    }
}

/* a triple of the update put message with the phrases and the verb by their database id if known */
function tripleJson(t, id) {
    const json = {};
    if (id) {
        json.id = id;
    }
    if (t.name) {
        json.name = t.name;
    }
    if (t.description !== undefined && t.description !== null) {
        json.description = t.description;
    }
    addRef(json, "from_id", "from", SOURCE.phraseIds.get(t.from), t.from);
    addRef(json, "verb_id", "verb", SOURCE.verbIds.get(t.verb), t.verb);
    addRef(json, "to_id", "to", SOURCE.phraseIds.get(t.to), t.to);
    return json;
}

/* a new value of the update put message with its phrases by their database id if known, else by their name */
function valueJson(v) {
    const json = {};
    v.words.forEach(function (w) {
        const id = SOURCE.phraseIds.get(w);
        if (id !== undefined) {
            json.phrases = (json.phrases || []).concat([{id: id}]);
        } else {
            json.words = (json.words || []).concat([w]);
        }
    });
    json.number = Number(v.number);
    return json;
}

/* the message of a save for the updatePut api: the api header and the changes in the import format
   with the database ids; the sections are saved in the order new words, triples, values and deletes,
   so a triple can use a new word, and the removed triples are sorted children first */
function putMessage(changes) {
    const T = IDX.T;
    const V = DOC.values || [];
    const body = {words: [], triples: [], formulas: [], values: [], delete: []};
    changes.words.forEach(function (w) {
        body.words.push({name: w});
    });
    changes.add.forEach(function (t) {
        body.triples.push(tripleJson(t, 0));
    });
    changes.mod.forEach(function (m) {
        body.triples.push(tripleJson(m.after, T[m.src].id));
    });
    /* the expression in the user format, which the formula api names user_text */
    changes.formulas.forEach(function (f) {
        body.formulas.push({id: f.id, user_text: f.after});
    });
    /* only with a changed source, so that a message without one keeps the sections of before */
    if (changes.sources.length > 0) {
        body.sources = changes.sources.map(function (s) {
            const json = {id: s.id};
            s.fields.forEach(function (x) {
                json[x.field] = x.after;
            });
            return json;
        });
    }
    changes.values.forEach(function (v) {
        if (v.kind === "add") {
            body.values.push(valueJson(v));
        } else if (v.kind === "mod") {
            body.values.push({id: V[v.src].id, number: Number(v.number)});
        }
    });
    const delNames = new Set(changes.del.map(function (d) {
        return d.t.name;
    }).filter(Boolean));
    const byName = new Map(changes.del.map(function (d) {
        return [d.t.name, d];
    }));

    // the number of removed triples that a removed triple names by its from or its to, e.g. the order of an
    // argument names the argument by its to, so that a triple is removed before the ones that it names
    function depth(d, n = 0) {
        let result = 0;
        if (n < 20) {
            [d.t.from, d.t.to].forEach(function (name) {
                if (delNames.has(name) && name !== d.t.name) {
                    result = Math.max(result, 1 + depth(byName.get(name), n + 1));
                }
            });
        }
        return result;
    }

    changes.del.slice().sort(function (a, b) {
        return depth(b) - depth(a);
    }).forEach(function (d) {
        body.delete.push({class: "triple", id: T[d.src].id});
    });
    changes.values.forEach(function (v) {
        if (v.kind === "del") {
            body.delete.push({class: "value", id: V[v.src].id});
        }
    });
    const result = {
        pod: DOC.pod,
        type: UPDATE_PUT_ROUTE,
        user_id: DOC.user_id,
        user: DOC.user,
        version: DOC.version,
        timestamp: new Date().toISOString(),
        body: body
    };
    return result;
}

/* one call that saves all changes; the pod stops at the first problem, so after a refusal the edits
   stay for a fix and the notice tells that the changes before the problem may be saved */
async function save() {
    const out = buildOutput();
    if (SOURCE.mode === "api" && out.changed > 0 && !saving) {
        saving = true;
        refreshStatus();
        try {
            const r = await apiCall("POST", UPDATE_PUT_ROUTE, {}, putMessage(out.changes));
            if (r.ok) {
                clearDraft();
                const loaded = await reload();
                /* after the reload, which clears the notice, and with the reason of a failed reload */
                const report = savedReport(unwrap(r.json) || {});
                const failed = loaded ? "" : "<br>" + esc(document.getElementById("noticeHost").textContent);
                notice(report.html + failed, report.warn || !loaded ? "err" : "");
                if (!report.warn && loaded) {
                    toast(txtCount(TXT.savedChange, TXT.savedChanges, out.changed));
                }
            } else {
                notice(txtHtml(TXT.saveRefused, {[VAR.value]: r.message || txt(TXT.noAnswer)}) + reloginHtml(r), "err");
            }
        } finally {
            saving = false;
            refreshStatus();
        }
    }
}

/* what the pod has saved, confirmed by the reload of each saved row (update_put::confirmed): the
   action, the changed fields with the old and the new value and if the user has an own version of
   the object after the save; a missing confirmation, an unchanged object or a warning of the pod is a warning */
function savedReport(body) {
    const lines = [];
    let warn = Boolean(body.warnings);
    ["words", "triples", "formulas", "sources", "values"].forEach(function (section) {
        (body[section] || []).forEach(function (o) {
            const name = o.name || (section.slice(0, -1) + " " + o.id);
            const own = " " + (o.user_overwrite ? txt(TXT.ownVersion) : txt(TXT.sharedVersion));
            const fields = (o.changes || []).map(function (c) {
                const old = c.old_value === null ? "" : JSON.stringify(c.old_value) + " → ";
                return c.field + " " + old + JSON.stringify(c.new_value);
            });
            warn = warn || !o.action || o.action === "unchanged";
            lines.push(esc(name) + ": " + esc((o.action || txt(TXT.notConfirmed)) + own) + (fields.length ? ": " + esc(fields.join(", ")) : ""));
        });
    });
    (body.delete || []).forEach(function (d) {
        warn = warn || d.action !== "removed";
        lines.push(esc(d.class + " " + d.id) + ": " + esc(d.action || txt(TXT.notConfirmed)));
    });
    if (body.warnings) {
        lines.push(esc(body.warnings));
    }
    /* a save is only called with changes, so an answer without any confirmation is never a success */
    if (lines.length === 0) {
        warn = true;
        lines.push(txtHtml(TXT.saveNotConfirmed));
    }
    const result = {html: lines.join("<br>"), warn: warn};
    return result;
}

/* phrases that match the typed text, so a new item can use any phrase of the pod */
let searchTimer = null;

function searchPhrases(text) {
    clearTimeout(searchTimer);
    if (SOURCE.online && text && text.length >= 2) {
        searchTimer = setTimeout(async function () {
            const r = await apiCall("GET", "phraseList", {kp: text});
            if (r.ok) {
                let added = false;
                asList(r.json, "phrases").forEach(function (e) {
                    if (e && e.name && !IDX.known.has(e.name)) {
                        IDX.known.add(e.name);
                        SOURCE.phraseIds.set(e.name, phraseIdOf(e));
                        added = true;
                    }
                });
                if (added) {
                    renderPhraseList();
                }
            }
        }, 250);
    }
}

/* ------------------------------------------------------------------ */
/* loading                                                              */
/* ------------------------------------------------------------------ */
function notice(html, kind) {
    document.getElementById("noticeHost").innerHTML = html ? '<div class="notice' + (kind === "err" ? " err" : "") + '">' + html + "</div>" : "";
}

/* a fingerprint of the loaded triples, so a draft is only restored on the same data */
function signature(doc) {
    const rows = (doc.triples || []).map(function (t) {
        return [t.id || "", t.name || "", t.from, t.verb, t.to];
    });
    const result = stableId(rows) + "-" + rows.length;
    return result;
}

/* the phrase id of an api entry: a word keeps its id, a triple is negative */
function phraseIdOf(e) {
    let result = Number(e.id);
    if (e.class === "triple" || e.from_id !== undefined) {
        result = -Math.abs(Number(e.id));
    }
    return result;
}

/* show the given data in the editor */
function loadDoc(doc, name, savedState) {
    DOC = doc;
    DOC_NAME = name;
    uidCounter = 0;
    const parsed = parseDoc(doc);
    if (savedState) {
        state = savedState;
        // a draft of an older editor has no list of the arguments, of the verdict or of the sensitivity table, no parts
        // of the verdict box or of the table, no hideable lead text and no simple page, which would else be saved as removed
        LISTS.forEach(function (L) {
            if (state.lists[L.key] === undefined) {
                state.lists[L.key] = parsed.lists[L.key];
            }
            ["hint", "simple", "scale", "note", "compared", "cellSrc", "cellName", "cells"].forEach(function (k) {
                if (state.lists[L.key][k] === undefined) {
                    state.lists[L.key][k] = parsed.lists[L.key][k];
                }
            });
        });
        Object.keys(state.phrases).forEach(function (x) {
            ["more", "simple"].forEach(function (k) {
                if (state.phrases[x][k] === undefined) {
                    state.phrases[x][k] = (parsed.phrases[x] || emptyPhrase())[k];
                }
            });
        });
        walkAll(function (n) {
            // the draft is only offered for unchanged data, which had no simple item for an older editor
            n.simple = n.simple || newSimple(null, null, false, "");
            const k = Number(String(n.uid).slice(1));
            if (k > uidCounter) {
                uidCounter = k;
            }
        });
        uidCounter = uidCounter + 1000;
    }
    if (!findNode(selected)) {
        selected = "page";
    }
    history.undo = [];
    history.redo = [];
    const lists = LISTS.filter(function (L) {
        return state.lists[L.key].src !== null;
    }).length;
    if (lists === 0 && state.page) {
        notice(txtHtml(TXT.noLists, {[VAR.phrase]: state.page, [VAR.name]: state.base}), "");
    }
    renderAll();
}

/* the data of the page phrase as the phraseData api sends it (cfg/export/phrase_data.php): the
   triples on the from side of the phrase with their values and results in one call; the view
   embeds the answer of its phrase as the seed, so that the start needs no call, but a reload
   e.g. after a save reads the database */
async function loadFromApi() {
    const seed = seedDoc().doc;
    let doc = seed;
    let message = "";
    if (SOURCE.seedUsed || selectionId(seed) !== SOURCE.pageId) {
        /* the user of the seed, because DOC is not yet loaded on startup; apiUrl skips a missing id */
        const r = await apiCall("GET", "phraseData", {id: SOURCE.pageId, pw: PHRASE_DATA_WALK_FROM, is: 1, u: seed.user_id});
        doc = unwrap(r.json) || {};
        message = r.ok ? "" : r.message;
    }
    SOURCE.seedUsed = true;
    if (!message && !selectionName(doc)) {
        message = txt(TXT.phraseNotFound, {[VAR.id]: SOURCE.pageId});
    }
    if (!message) {
        message = readIds(doc);
    }
    const result = {ok: message === "", doc: doc, message: message};
    return result;
}

/* the database ids that a save needs: the phrases by their name, and the verbs, which the data names only */
function readIds(doc) {
    SOURCE.phraseIds = new Map();
    (doc.words || []).forEach(function (w) {
        SOURCE.phraseIds.set(w.name, Number(w.id));
    });
    (doc.triples || []).forEach(function (t) {
        if (t.name) {
            SOURCE.phraseIds.set(t.name, -Math.abs(Number(t.id)));
        }
    });
    SOURCE.verbIds = typeVerbs();
    let message = "";
    (doc.triples || []).forEach(function (t) {
        if (!message && t.verb && !SOURCE.verbIds.has(t.verb)) {
            message = txt(TXT.verbUnknown, {[VAR.name]: t.verb});
        }
    });
    return message;
}

/* the type lists that the view embeds in the format of the typeLists api
   (system_page::calculator_editor_types): the verbs and the unit and scaling phrases */
function embeddedTypes() {
    const el = document.getElementById("calcEditorTypes");
    const result = el ? parseJson(el.textContent) : {};
    return result;
}

/* the verb ids by the verb name, so that no verb is read from the api */
function typeVerbs() {
    const result = new Map();
    (embeddedTypes().verbs || []).forEach(function (v) {
        result.set(v.name, Number(v.id));
    });
    return result;
}

/* the names of the unit and scaling phrases of the pod e.g. kWh or million, so that a number is shown with its unit */
function typeUnits() {
    const result = new Set();
    (embeddedTypes().system_phrases || []).forEach(function (p) {
        result.add(p.name);
    });
    return result;
}

async function reload() {
    const r = await loadFromApi();
    if (r.ok) {
        notice("", "");
        loadDoc(r.doc, location.host, null);
    } else {
        notice(txtHtml(TXT.readFailed, {[VAR.value]: r.message}), "err");
    }
    return r.ok;
}

/* ------------------------------------------------------------------ */
/* events                                                               */
/* ------------------------------------------------------------------ */
/* the formula editor handles the events of its own hosts e.g. its data-act buttons and the delete key */
function inFormulaEditor(e) {
    const result = e.target.closest !== undefined && e.target.closest(".formula-editor") !== null;
    return result;
}

function onClick(e) {
    if (inFormulaEditor(e)) {
        return;
    }
    const btn = e.target.closest("[data-act]");
    const nodeEl = e.target.closest(".node");
    const part = e.target.closest("[" + PART_ATTR + "]");
    const tab = e.target.closest(".tab");
    if (btn) {
        const act = btn.dataset.act;
        e.stopPropagation();
        if (act === "addTop") {
            addTop(btn.dataset.list);
        } else if (act === "addChild") {
            addChild(btn.dataset.uid, btn.dataset.kind);
        } else if (act === "remove") {
            removeNode(btn.dataset.uid);
        } else if (act === "up") {
            moveNode(btn.dataset.uid, -1);
        } else if (act === "down") {
            moveNode(btn.dataset.uid, 1);
        } else if (act === "copyJson") {
            copyJson();
        } else if (act === "createPdf") {
            createPdf();
        } else {
            phraseListAction(act, btn.dataset.p, btn.dataset.uid);
        }
    } else if (nodeEl) {
        select(nodeEl.dataset.uid);
    } else if (part && document.getElementById("pane").contains(part)) {
        // the link of a source selects too instead of leaving the editor with its unsaved changes
        if (e.target.closest("a")) {
            e.preventDefault();
        }
        selectPart(part.getAttribute(PART_ATTR));
    } else if (tab) {
        activeTab = tab.dataset.tab;
        renderPane();
    }
}

function select(id) {
    if (selected !== id) {
        showSelected(id);
        if (activeTab === "page") {
            renderPane();
        }
    }
}

/* the selected item in the page structure and in the settings */
function showSelected(id) {
    selected = id;
    history.lastKey = "";
    /* an item selected e.g. in the page preview is shown in its list */
    const hit = findNode(id);
    if (hit) {
        openLists.add(hit.listKey);
    } else if (findSource(id)) {
        openLists.add(SOURCE_LIST);
    }
    renderTree();
    renderInspector();
}

/* a part of the page preview selects the item with the name of its triple e.g. an argument or a state of the verdict,
   any other part e.g. the hideable lead text the page; the preview is not drawn again, so that a click on a collapsed
   part also opens it; a note of a formula selects the formula like the page structure, which shows the formula editor
   and its compare instead of the preview, in the row groups, whose result rows list their formulas; a source by
   its name selects the source in the list of the sources */
function selectPart(name) {
    let id = "page";
    walkAll(function (n) {
        if (n.name === name) {
            id = n.uid;
        }
    });
    const formula = (DOC.formulas || []).find(function (f) {
        return f.name === name;
    });
    const source = sourceOfName(name);
    if (id === "page" && source !== null) {
        id = SOURCE_SEL + source.id;
    }
    if (id === "page" && formula !== undefined) {
        openLists.add("rowgroup");
        select(FORMULA_SEL + formula.id);
    } else if (selected !== id) {
        showSelected(id);
    }
}

function onInput(e) {
    if (inFormulaEditor(e)) {
        return;
    }
    const el = e.target;
    if (el.dataset && el.dataset.bind) {
        const b = JSON.parse(el.dataset.bind);
        const isText = el.tagName === "TEXTAREA" || (el.tagName === "INPUT" && el.type !== "checkbox");
        if (isText) {
            mutate(function () {
                setBound(b, readEl(el));
            }, {key: el.dataset.bind, keepInspector: true});
            if (el.getAttribute("list") === "phraseList") {
                searchPhrases(el.value);
            }
        }
    }
}

function onChange(e) {
    if (inFormulaEditor(e)) {
        return;
    }
    const el = e.target;
    if (el.dataset && el.dataset.bind) {
        const b = JSON.parse(el.dataset.bind);
        const isText = el.tagName === "TEXTAREA" || (el.tagName === "INPUT" && el.type !== "checkbox");
        if (isText) {
            /* the text was stored while typing; refresh the inspector for the new placeholders */
            const structural = (b.t === "node" && (b.f === "to" || b.f === "name")) || (b.t === "arg" && (b.f === "from" || b.f === "to"));
            if (structural && document.getElementById("insp").contains(el)) {
                setTimeout(function () {
                    const active = document.activeElement;
                    const activeId = active && active.id;
                    renderInspector();
                    if (activeId) {
                        const again = document.getElementById(activeId);
                        if (again) {
                            again.focus();
                        }
                    }
                }, 0);
            }
        } else {
            mutate(function () {
                setBound(b, readEl(el));
            });
        }
    }
}

/* the text tabs re-render on every keystroke only outside the edited field */
function paneKeepsFocus() {
    const result = activeTab === "texts";
    return result;
}

const originalRenderPane = renderPane;
renderPane = function () {
    const active = document.activeElement;
    const inPane = active && document.getElementById("pane").contains(active) && paneKeepsFocus();
    if (!inPane) {
        originalRenderPane();
    }
};

let dragId = null;

function onDragStart(e) {
    const el = e.target.closest(".node[data-kind]");
    if (el) {
        dragId = el.dataset.uid;
        el.classList.add("dragging");
        e.dataTransfer.effectAllowed = "move";
        e.dataTransfer.setData("text/plain", dragId);
    }
}

function clearDropMarks() {
    document.querySelectorAll(".drop-before, .drop-after, .dragging").forEach(function (x) {
        x.classList.remove("drop-before", "drop-after", "dragging");
    });
}

function onDragOver(e) {
    const el = e.target.closest(".node[data-kind]");
    const src = dragId ? findNode(dragId) : null;
    if (el && src && el.dataset.kind === src.node.kind && el.dataset.uid !== dragId) {
        e.preventDefault();
        const r = el.getBoundingClientRect();
        const after = e.clientY > r.top + r.height / 2;
        document.querySelectorAll(".drop-before, .drop-after").forEach(function (x) {
            x.classList.remove("drop-before", "drop-after");
        });
        el.classList.add(after ? "drop-after" : "drop-before");
    }
}

function onDrop(e) {
    const el = e.target.closest(".node[data-kind]");
    if (el && dragId) {
        e.preventDefault();
        const after = el.classList.contains("drop-after");
        const id = dragId;
        dragId = null;
        clearDropMarks();
        dropNode(id, el.dataset.uid, after);
    }
}

function onDragEnd() {
    dragId = null;
    clearDropMarks();
}

function onKey(e) {
    if (inFormulaEditor(e)) {
        return;
    }
    const mod = e.ctrlKey || e.metaKey;
    const inField = e.target.matches && e.target.matches("input, textarea, select");
    if (mod && !inField && e.key.toLowerCase() === "z") {
        e.preventDefault();
        if (e.shiftKey) {
            redo();
        } else {
            undo();
        }
    } else if (mod && !inField && e.key.toLowerCase() === "y") {
        e.preventDefault();
        redo();
    } else if (e.key === "Enter" && e.target.classList && e.target.classList.contains("node")) {
        select(e.target.dataset.uid);
    } else if (e.altKey && (e.key === "ArrowUp" || e.key === "ArrowDown") && selected !== "page" && !inField) {
        e.preventDefault();
        moveNode(selected, e.key === "ArrowUp" ? -1 : 1);
    }
}

document.addEventListener("click", onClick);
document.addEventListener("input", onInput);
document.addEventListener("change", onChange);
document.addEventListener("keydown", onKey);
/* the toggle event does not bubble, so it is caught on the way down to remember the open lists */
document.addEventListener("toggle", function (e) {
    const el = e.target;
    const key = el.matches && el.matches("details.sect") ? el.dataset.list : "";
    if (key && el.open) {
        openLists.add(key);
    } else if (key) {
        openLists.delete(key);
    }
}, true);
const treeEl = document.getElementById("tree");
treeEl.addEventListener("dragstart", onDragStart);
treeEl.addEventListener("dragover", onDragOver);
treeEl.addEventListener("drop", onDrop);
treeEl.addEventListener("dragend", onDragEnd);
document.getElementById("btnUndo").addEventListener("click", undo);
document.getElementById("btnRedo").addEventListener("click", redo);
document.getElementById("btnSave").addEventListener("click", save);
document.getElementById("btnReset").addEventListener("click", function () {
    if (lastOutput && lastOutput.changed > 0) {
        mutate(function () {
            const keep = selected;
            parseDoc(DOC);
            selected = findNode(keep) ? keep : "page";
        });
        toast(txt(TXT.discarded));
    }
});
document.getElementById("btnExport").addEventListener("click", exportDoc);
document.getElementById("btnImport").addEventListener("click", function () {
    document.getElementById("importFile").click();
});
document.getElementById("importFile").addEventListener("change", function (e) {
    const file = e.target.files[0];
    /* empty, so that the same file can be chosen again e.g. after a fix */
    e.target.value = "";
    if (file) {
        importFile(file);
    }
});

/* the import of a json file into the pod by the standard json import (api/json) */
const IMPORT_ROUTE = "json";
/* the parts of the phraseData answer e.g. of the export that are no import data; the pod calculates the results again */
const IMPORT_SKIP_KEYS = ["type", "user_id", "results"];

/* the json to import without the parts of the phraseData answer */
function importJson(doc) {
    const result = Object.assign({}, doc);
    IMPORT_SKIP_KEYS.forEach(function (key) {
        delete result[key];
    });
    return result;
}

/* the page phrase of an import file, which the selection names by its name or as an object e.g. of the export */
function importPageName(doc) {
    const sel = (doc.selection || [])[0];
    const result = typeof sel === "string" ? sel : selectionName(doc);
    return result;
}

/* the names of a file that are wrong in any import json (docs/json_structure.md "The critical parts"), all of them,
   so that one fix round is enough; a page without lists is no problem, because e.g. a table page has its own view */
function importProblems(doc) {
    const triples = doc.triples || [];
    const problems = tripleWarnings(triples);
    const tripleNames = new Set(triples.map(function (t) {
        return t.name || generatedName(t);
    }));
    (doc.words || []).forEach(function (w) {
        if (tripleNames.has(w.name)) {
            problems.push(txt(TXT.importWordTriple, {[VAR.name]: w.name}));
        }
    });
    return problems;
}

/* import the file into the pod and load the calculator of its page phrase with the database ids of the import */
async function importFile(file) {
    const blocked = !SOURCE.online || (lastOutput && lastOutput.changed > 0) || saving;
    if (!blocked) {
        let doc = null;
        try {
            doc = parseJson(await file.text());
        } catch (e) {
            doc = null;
        }
        const isJson = doc !== null && typeof doc === "object" && !Array.isArray(doc);
        const problems = isJson ? importProblems(doc) : [];
        if (!isJson) {
            notice(txtHtml(TXT.importNoJson, {[VAR.name]: file.name}), "err");
        } else if (problems.length > 0) {
            // the file is not sent, because the pod would import data that the editor cannot show
            notice([txtHtml(TXT.importInvalid, {[VAR.name]: file.name})].concat(problems.map(esc)).join("<br>"), "err");
        } else {
            const btn = document.getElementById("btnImport");
            btn.disabled = true;
            notice(txtHtml(TXT.importing, {[VAR.name]: file.name}), "");
            const r = await apiCall("PUT", IMPORT_ROUTE, {}, importJson(doc));
            btn.disabled = false;
            const name = importPageName(doc);
            if (!r.ok) {
                notice(txtHtml(TXT.importFailed, {[VAR.name]: file.name, [VAR.value]: r.message || txt(TXT.noAnswer)})
                    + reloginHtml(r), "err");
            } else if (name) {
                document.getElementById("phraseIn").value = name;
                await loadPhrase(true);
            } else {
                notice("", "");
                toast(txt(TXT.imported, {[VAR.name]: file.name}));
            }
        }
    }
}

/* the export of the loaded data with the unsaved changes in the format of the seed, i.e. of the
   phraseData answer, so that the file can be the seed of a test or of a page without a pod */
const EXPORT_TYPE = "application/json";
const EXPORT_EXT = ".json";
const EXPORT_INDENT = 2;
/* a char that a file name must not have e.g. on windows */
const EXPORT_NAME_CHAR = /[\\\/:*?"<>|]+/g;
const EXPORT_NAME_REPLACE = "_";

/* the json of the loaded data with each long id as a number again, which parseJson keeps as text,
   because a javascript number cannot hold it exactly */
function exportJson(doc) {
    const text = JSON.stringify(doc, null, EXPORT_INDENT);
    const result = text.replace(/("id":\s*)"(-?\d{16,})"/g, "$1$2");
    return result;
}

/* the file name of the export e.g. "example PV installation.json" */
function exportName(doc) {
    const result = selectionName(doc).replace(EXPORT_NAME_CHAR, EXPORT_NAME_REPLACE) + EXPORT_EXT;
    return result;
}

/* the loaded data with the unsaved changes: the triples as a save would store them, the new words,
   the changed, added and removed values and the changed expressions; a new object has no id yet */
function editedDoc() {
    const out = buildOutput();
    const removed = new Set();
    const numbers = new Map();
    const added = [];
    out.changes.values.forEach(function (v) {
        if (v.kind === "del") {
            removed.add(v.src);
        } else if (v.kind === "mod") {
            numbers.set(v.src, v.number);
        } else {
            added.push({words: v.words, number: v.number});
        }
    });
    // a value names its source, so a renamed source is named by its new name
    const renamed = new Map();
    out.changes.sources.forEach(function (s) {
        s.fields.forEach(function (x) {
            if (x.field === "name") {
                renamed.set(x.before, x.after);
            }
        });
    });
    const values = (DOC.values || []).map(function (v, i) {
        let result = numbers.has(i) ? Object.assign({}, v, {number: numbers.get(i)}) : v;
        if (renamed.has(v.source)) {
            result = Object.assign({}, result, {source: renamed.get(v.source)});
        }
        return result;
    }).filter(function (v, i) {
        return !removed.has(i);
    });
    const result = Object.assign({}, DOC, {
        words: (DOC.words || []).concat(out.changes.words.map(function (w) {
            return {name: w};
        })),
        triples: out.triples,
        formulas: (DOC.formulas || []).map(function (f) {
            return Object.assign({}, f, {expression: formulaExpression(f)});
        }),
        sources: (DOC.sources || []).map(function (s) {
            const result = Object.assign({}, s);
            SOURCE_FIELDS.forEach(function (f) {
                if (sourceField(s, f) !== (s[f] || "")) {
                    result[f] = sourceField(s, f);
                }
            });
            return result;
        }),
        values: values.concat(added)
    });
    return result;
}

/* save the loaded data with the unsaved changes as a file on the device by the download of the browser */
function exportDoc() {
    if (DOC && state.page) {
        const name = exportName(DOC);
        const url = URL.createObjectURL(new Blob([exportJson(editedDoc())], {type: EXPORT_TYPE}));
        const link = document.createElement("a");
        link.href = url;
        link.download = name;
        document.body.appendChild(link);
        link.click();
        link.remove();
        URL.revokeObjectURL(url);
        toast(txt(TXT.exported, {[VAR.name]: name}));
    }
}

/* start: with ?id=<phrase id> on a pod the calculator of that phrase is read from the database,
   anywhere else the embedded demo file is shown; a draft of unsaved edits is offered if one was left */
function seedDoc() {
    const seedText = document.getElementById("seed").textContent.replace(/<\\\//g, "</");
    const doc = parseJson(seedText);
    /* the seed of the view names no file, so the page phrase names it */
    const nameEl = document.getElementById("seedName");
    const name = nameEl ? JSON.parse(nameEl.textContent) : selectionName(doc);
    const result = {doc: doc, name: name};
    return result;
}

function emptyDoc() {
    const result = {selection: [], triples: [], values: [], results: [], sources: [], formulas: []};
    return result;
}

function setUrlId(id) {
    try {
        const url = new URL(location.href);
        url.searchParams.set("id", String(id));
        window.history.replaceState(null, "", url.toString());
    } catch (e) {
        /* the address only helps a reload */
    }
}

/* the phrase id of a name: known from the loaded data, else by a search of the pod */
async function resolvePhrase(name) {
    let result = SOURCE.phraseIds.has(name) ? SOURCE.phraseIds.get(name) : 0;
    if (!result) {
        const r = await apiCall("GET", "phraseList", {kp: name});
        if (r.ok) {
            asList(r.json, "phrases").forEach(function (e) {
                if (!result && e && e.name === name) {
                    result = phraseIdOf(e);
                }
            });
        }
    }
    return result;
}

/* fill the editor with the calculator of the phrase in the phrase field */
async function loadPhrase(force) {
    const name = document.getElementById("phraseIn").value.trim();
    const unsaved = lastOutput && lastOutput.changed > 0;
    if (!name) {
        notice(txtHtml(TXT.enterName), "err");
    } else if (unsaved && !force) {
        notice(txtHtml(TXT.unsavedLost, {[VAR.count]: lastOutput.changed, [VAR.phrase]: state.page}) + " " +
            '<button class="btn small" id="btnLoadAnyway">' + txtHtml(TXT.loadAnyway, {[VAR.phrase]: name}) + "</button> " +
            '<button class="btn small ghost" id="btnLoadCancel">' + txtHtml(TXT.cancel) + "</button>", "err");
        document.getElementById("btnLoadAnyway").addEventListener("click", function () {
            loadPhrase(true);
        });
        document.getElementById("btnLoadCancel").addEventListener("click", function () {
            notice("", "");
            document.getElementById("phraseIn").value = state.page;
        });
    } else if (!SOURCE.online) {
        const seed = seedDoc();
        if (name === selectionName(seed.doc)) {
            notice("", "");
            clearDraft();
            loadDoc(seed.doc, seed.name, null);
            toast(txt(TXT.loaded, {[VAR.phrase]: name}));
        } else {
            notice(txtHtml(TXT.offlineOnly, {[VAR.phrase]: selectionName(seed.doc)}), "err");
        }
    } else {
        const btn = document.getElementById("btnLoad");
        btn.disabled = true;
        notice(txtHtml(TXT.reading, {[VAR.phrase]: name}), "");
        const id = await resolvePhrase(name);
        if (!id) {
            notice(txtHtml(TXT.notOnPod, {[VAR.phrase]: name}), "err");
        } else {
            const before = SOURCE.pageId;
            SOURCE.mode = "api";
            SOURCE.pageId = id;
            const ok = await reload();
            if (ok) {
                clearDraft();
                setUrlId(id);
                toast(txt(TXT.loaded, {[VAR.phrase]: name}));
            } else {
                SOURCE.pageId = before;
            }
        }
        btn.disabled = false;
    }
}

/* start: on a pod the calculator of the phrase in ?id= is read from the database, or the user picks
   a phrase; anywhere else the embedded demo data is shown; unsaved edits are offered if any were left */
async function boot() {
    const params = new URLSearchParams(location.search);
    const id = Number(params.get("id") || 0);
    const path = location.pathname;
    const cut = path.indexOf("/http/");
    /* only a copy served by a pod below /http/ reads the database; a file or the preview of an IDE shows the demo data */
    SOURCE.online = (location.protocol === "http:" || location.protocol === "https:") && cut >= 0;
    SOURCE.root = cut >= 0 ? path.slice(0, cut + 1) : "/";
    const rawApi = params.get("api");
    let apiBase = SOURCE.root + "api/";
    if (rawApi) {
        if (!SOURCE.online) {
            apiBase = rawApi.replace(/\/?$/, "/");
        } else {
            try {
                const parsedApi = new URL(rawApi, location.href);
                if (parsedApi.origin === location.origin) {
                    apiBase = parsedApi.href.replace(/\/?$/, "/");
                }
            } catch (ignore) {
                // ignore malformed ?api= override and keep the default same-origin API base
            }
        }
    }
    SOURCE.base = apiBase;
    let loaded = false;
    if (SOURCE.online && id !== 0) {
        SOURCE.mode = "api";
        SOURCE.pageId = id;
        notice(txtHtml(TXT.readingId, {[VAR.id]: id}), "");
        loaded = await reload();
    }
    if (!loaded && SOURCE.online && id === 0) {
        SOURCE.mode = "api";
        SOURCE.pageId = 0;
        loadDoc(emptyDoc(), location.host, null);
        document.getElementById("phraseIn").focus();
    } else if (!loaded) {
        const seed = seedDoc();
        SOURCE.mode = "demo";
        SOURCE.pageId = 0;
        loadDoc(seed.doc, seed.name, null);
    }
    const draft = readDraft();
    const sameData = draft && draft.mode === SOURCE.mode && draft.pageId === SOURCE.pageId && draft.sig === signature(DOC);
    if (sameData) {
        const when = new Date(draft.at).toLocaleString();
        notice(txtHtml(TXT.unsavedFrom, {[VAR.time]: when}) + " " +
            '<button class="btn small" id="btnRestore">' + txtHtml(TXT.restore) + "</button> " +
            '<button class="btn small ghost" id="btnDiscard">' + txtHtml(TXT.discard) + "</button>", "");
        document.getElementById("btnRestore").addEventListener("click", function () {
            loadDoc(DOC, DOC_NAME, draft.state);
            notice("", "");
            toast(txt(TXT.restored));
        });
        document.getElementById("btnDiscard").addEventListener("click", function () {
            clearDraft();
            notice("", "");
        });
    } else if (draft) {
        clearDraft();
    }
    document.getElementById("phraseForm").addEventListener("submit", function (e) {
        e.preventDefault();
        loadPhrase(false);
    });
    document.getElementById("phraseIn").addEventListener("input", function (e) {
        searchPhrases(e.target.value);
    });
    window.__calcEditor = {
        buildOutput: buildOutput,
        getState: function () {
            return state;
        },
        addTop: addTop,
        removeNode: removeNode,
        moveNode: moveNode,
        findNode: findNode,
        putMessage: putMessage,
        source: SOURCE
    };
}

boot();
