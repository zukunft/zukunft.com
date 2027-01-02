# Frontend (`web/`) conventions

Detail for the "Frontend" rules in `CLAUDE.md`.

## Pure HTML, no JavaScript

The `web/` frontend renders **plain HTML and CSS only — no JavaScript**. Anything
interactive must work without a script: use native form posts, links, and CSS
state selectors (`:target`, `:checked`, `:hover`, `:focus-within`) instead of a
client-side handler.

- Tab switching is CSS `:target` keyed on the url fragment (`html_base::tab_box`
  renders one `.css-tab` section per tab; the `.css-tab:target` rules in
  `style_html.css` show the matched content **and** highlight its label, first tab
  default): a link to `…#changes` opens the "Changes" tab — no script needed.
- A popup menu is the html `details` element, which keeps the open state itself:
  the header menus of `html_base::navbar` (edit, language and user) wrap the
  always shown icon in the `summary` and the entries in a list, and the
  `.<name>-menu` rules in `style_html.css` float the list below the icon. A page
  has no menu of its own: its entries e.g. the columns of a value table are part
  of the edit menu.
- Never emit a `<script>` tag or an inline event handler (`onclick=…`, `data-toggle`
  for a JS plugin, …) from a `web/` renderer, except the calculator scripts below.

### As few css entries as possible

Every css rule is code that each page carries and that each layout change has to
check, so the style files keep as few entries as possible. A new page or layout
first reuses an existing class, also by putting the class on another element,
before a rule is added; and a fix for one page never changes a rule that other
pages share. E.g. the calculator page that the browser builds gets the width of
the server page because its host element carries the existing `use-case` class
(`system_page::calculator_json`), not by a new rule: a flex child of
`.main-container` without a width of its own shrinks to its content.

The font and every colour are config.yaml entries below user > default > frontend >
layout: `font` and `colours` with the groups `page` (`--page-*` of `style_html.css`),
`editor` (`--bg`, `--ink`, `--accent`, … of the calculator and the formula editor) and
`chart` (`--chart-*` of the table charts, prefixed because the `:root` of a chart svg sets
them for the whole page), each with a `dark` group for the dark mode. The entry
`colour mode` (`triples::COLOUR_MODE`, a triple with its own code id, because the word
`mode` alone is too generic to select the setting) decides which colours a page gets (`html_base::theme_css`): 1 is always light,
which is the default (`def::FALLBACK_MODE`), so that a page looks the same for every user
until the user switches, 2 is always dark, which also switches the bootstrap components by
`data-bs-theme`, 3 is the color mode, and 0 follows the setting of the browser by a media query. The color mode is
the light mode with the colours of `def::COLOR_MODE_COLOURS`, which are not in config.yaml, and with the
rules of `style_color.css`, which only this mode loads; a value table shows each number with a bar that compares
it with the biggest shown number of the same unit (`value_list::bar_scales`). The user menu of a logged-in user offers the
switches to the other modes with a tooltip (`html_base::theme_switch`); they save the mode as
the own overwrite of the config value like the settings page, and if the user follows the
browser, the dark and the light entry are in the menu and the css shows only the one to the other mode
than the browser. The page head sets the colours as css variables
(`html_base::theme_style`), so the css files hold no font and no colour value; a value
that css could misread is reported and the fallback of `def::FALLBACK_FONT`,
`def::FALLBACK_PAGE_COLOURS`, `def::FALLBACK_EDITOR_COLOURS` or
`def::FALLBACK_CHART_COLOURS` is used, which has the value of config.yaml
(`coding_rule_tests::config_yaml_theme_fallback_tests`). Every page, its buttons and the
editors use the one font `--font-page`; the editors set only their font size, and their
rules for the page body and the form elements are nested in the editor host, so the
navbar keeps the font of the other pages.

The logo of every php page links to the home page of the entry `logo` > `url` below
layout (`html_base::logo_url`), which is `/index.html`, the static start page, so that
another home page needs no code change; without the entry the logo links to the docroot
(`api::START_PAGE`). The logo of the static start page `index.html` itself links to the
start view `/http/view.php`, so that the logo leads from the start page into the program;
this link is hand-written and not set by the entry.

The buttons use as few colour sets as possible, each named by a comment in the css:
the "main button" of `style_html.css` (grey, a grey blue when the mouse is over it,
the variables `--btn-main`, `--btn-main-hover` and `--btn-main-ink`) for every button
of the pages and for the main actions of the calculator and the formula editor e.g.
load and save, and the "editor", "ghost" and "danger button" of
`calculator_editor.css` for their other actions; `formula_editor.css` repeats the
"editor" and the "danger button" inside its hosts. An inactive button keeps the colours of its set with a lower
intensity. The generated `src/test/resources/web/html/object_pages/buttons.html`
(`base_ui_tests::buttons_page`) shows a sample button of each set with its name.

### Javascript only for the calculator

The one exception is a calculator page and its editor: if `config.yaml` allows it (user > default >
frontend > use javascript > for calculator; `use javascript` itself stays false for
every other page), the result panel (`system_page::calculation_result`) adds the
calculator script, so that the results change as soon as an input changes:

- The page gives the browser its calculation as **data**, never as code
  (`ui_list::calculator_script`, `html_base::script_data`): the numbers by their html
  id (`sandbox_value::html_id`), only those that a result, an input or a cell reads
  (`ui_list::calculator_used_ids`), so that a value of the request cache that the page
  does not use never changes the page, the calculation of each result as tokens
  (`formula_calc::tokens`: numbers, `+ - * /`, `^`, brackets, the math functions with their `;` and the html id of each
  operand, for a list function of each of its values, the same operands that the page calculation of PHP uses), the number that
  each input sets and the number and format of each cell. A formula text is never
  written into the page as script, so a formula cannot inject code.
- The data also names per input and assumption field the html id of its number, its
  decimals and, for a number field, its unit and the save vars of
  `ui_list::calculator_save_vars` (`ui_list::calculator_field_plan`); the page embeds the
  phraseData answer of its cache (`data_object::$page_data`) and the verbs and units of the type
  cache with the html ids of the editor (`system_page::calculator_page_data`), so that one
  script can build the editor preview and the calculator page from the same data.
- Only the results that a cell shows or that such a result uses are calculated
  (`ui_list::calculator_needed_results`), so that a result of another phrase in the
  request cache never changes the page.
- The script is one static file, `src/main/resources/script/calculator.js`
  (`files::CALCULATOR_SCRIPT`), loaded with `<script src>`; it has no inline handler
  and evaluates only the tokens with the grammar of `shared/calc/arithmetic.php`.
- The page stays complete without the script: the inputs are a normal form, the
  cells show the numbers of the page calculation, and a browser without javascript
  shows the same page as before. This includes the cells of the sensitivity table
  (`ui_list::calculator_sensitivity_filled`, one calculation of the page per cell), which
  `calculator.js` does not calculate again, so it empties them after an input
  (`styles::CALC_SENSITIVITY`); only the page built in the browser fills them, and only
  while the table is open.
- Every cell of a number has a unique html id (a repeated number gets its count
  behind the id), so the script can update each cell and the save can name it.

The calculator page built in the browser (`system_page::calculator_json`) is the calculator page
if the config allows javascript for the calculator and the phrase has calculator triples
(`system_page::is_javascript_calculator`); the url asks for the page of the server with `sc=0`
(`url_var::JAVASCRIPT`, human `javascript=0`, `view_exe::is_javascript_page`), which is never
cached. The database read test writes both: `use_cases/pv_lifetime_balance_js.html` by default
and `use_cases/pv_lifetime_balance_no_js.html` with `sc=0`. It has, like the
editor, no html of its own: it renders the empty host, the seed and the types of the editor
and the settings of the page (`system_page::calculator_page_settings`: the number format, the
translated texts, the save form of the server and the names of the calculator keywords and
of the verbs by their code id), and the static `src/main/resources/script/calculator_json.js`
(`files::CALCULATOR_JSON_SCRIPT`) builds the page with the html and the styles of the server
page from the seed only: the reader rules of `calculator.php`, a plain phrase match for each
number (the fewest other phrases; several different numbers leave the number empty and warn in
the console, because the data must name one number), the unit and the share by the phrase type
of the seed (the type names by their code id in the settings), the unit conversion of a column by
the system formulas (`number_format::unit_conversions`) and the operands of each result by
`formula_calc::value_of` on the context of the result; so the script shows the operand fields, the
formula notes and the sources of the server page, checks the stored results once like
`ui_list::check_results` and calculates every result again when an input changes.

The simple page (`views::SIMPLE_CALCULATOR`, one of `views::CALCULATOR_VIEWS`) shows the same page phrase with the
same data and calculation, but only the items with a triple to `calculator simple` (`calculator::simple_items`,
`docs/json_structure.md`): the arguments, the presets, the inputs as sliders with the number in the label, the results
with both scenarios in one cell, the verdict without its meter and the link "... more" to the full page. It has no save
and no api status. The setting `simple` with the url of the full page lets `calculator_json.js` build it with
`simplePage`; the server page (`system_page::simple_calculator_title`, `_input` and `simple_calculation_result`) shows
the presets as links with `sc=0` and their numbers in the url, which only the page of the server reads, and the sliders
in a get form (`ui_list::simple_form`), whose button "Calculate" shows the page again with their numbers in the url; an
input without a lowest and a highest number is shown as a number. A preset sets also the numbers without a slider e.g.
the construction time, which the form sends too, and it is marked while the page has all its numbers; else the source
says "your own numbers".
`system_views_read_tests::run_npp_ch_vote_simple_cases` compares its results per preset with the full page.

A phrase with a simple page has "Simple calculator" as its default view, so its links and the numbers of a table that it
explains (`phrase_list::calculator_url`) open the simple page. A user gets the full page with "Calculator" as the
config.yaml value user > default > frontend > for calculator > view name (`config::links_simple_calculator`) or for one
phrase with "Calculator" as its default view, which the edit menu offers (`sandbox::menu_views_ui`).

The formula editor view (`views::FORMULA_EDITOR` of `calculator_views.json`, e.g.
http://localhost/http/view.php?m=formula_editor&id=-2757, its symbol buttons show the basic arithmetic and
after one press on "... more" the other math functions of `docs/math.md`) has three components side by side: the
formula selector (`system_page::formula_editor_selector`, host `formulaSelector`), the formula editor
(`system_page::formula_editor`, host `formulaEditor`) and the result compare
(`system_page::formula_result_compare`, host `formulaCompare`). Only the formula editor component adds,
like the calculator editor below, the phraseData answer of the page phrase with its results as the
seed, the session token and the static `src/main/resources/script/formula_editor.js`, which fills
every host that is on the page, so that a view can leave out the selector or the compare; the styles
of `style/formula_editor.css` are nested in the hosts, so that the page keeps the standard css. The
database read test writes `use_cases/formula_editor.html` next to the hand made
`use_cases/formula_editor_sample.html`, which loads the same script and style with a fixed seed.

### The table editor

The table editor of a phrase (`views::TABLE_EDITOR`) is, like the calculator editor, a page built in the
browser by `src/main/resources/script/table_editor.js` with `style/table_editor.css`, whose rules are all nested
in the host `#tableEditor`. The pod page (`system_page::table_editor`) renders only the stylesheet, the empty host
`<div id="tableEditor">`, the session token and three json elements:

- `seed`: the `/api/phraseData` answer of the phrase, with the same id as the seed of the calculator editor
  (`system_page::CALC_EDITOR_SEED_ID`)
- `tableEditorTexts`: every `table_editor_` message and the `calc_editor_` texts of the top line, by their full
  message id
- `tableEditorSettings`: `verbs`, `column`, `words`, `keywords` (the keyword triple per parameter key) and `urls`
  (`put`, `table` and `no_js`), all from PHP consts

The script renders the table from the seed without an api call. `url_var::JAVASCRIPT` = 0 (`sc=0`), or a config that
allows no javascript for the calculator, shows the server page with the components of the view.

Like the calculator editor the page has the top line with the tools and two white cards: the settings on the left,
in collapsible groups of which only "Columns" and "Rows" are open at the start ("Column details" and "Row details"
hold their further fields), and on the right the tabs "Table preview", "All texts" (the text parameters to edit and
the column and row labels), "Changes" (the changed parameters and what the save sends) and "Definition (JSON)". The
Export button of the top line downloads the table as csv.

The definition of a table is data: a triple from the phrase of the table to each table keyword of
`editor_views.json`. A text parameter is the description of the triple, a number a value with the phrase and the
keyword, a flag the triple itself and a choice the triples from the parameter triple to the selected phrases (several
choices ordered by `is follower of`); a flag that is off and an empty parameter have no triple. The own columns are
the items of the `table column` triple of the phrase, ordered by `is follower of`, each with its tier as a choice
triple to `major`, `main`, `minor` or `marginal`. The rows are the phrases linked to the row phrase by the row verb
(subject or object side) and the sub-rows those linked by the hierarchy verb; a top row without sub-rows is an orphan.
The row of a triple of the owner (e.g. `ABB Electrification`) shows its to side, the acronym of a row is its
`is an acronym for` triple, and an `assumed` value with a `confidence` value gives the confidence of the row.
`ui_list::table_with_related_columns` and `value_list::row_orders` read the same definition of the page phrase, else
the column tiers and the sort orders of all tables, and the url wins over both.

The phraseData walk of a phrase with own columns adds the rows of its table with their values and results; the walk
of the built-from chain ends before a word, and the formulas are loaded only for the phrases of the data, not for the
sides that only name a triple (header of `cfg/export/phrase_data.php`).

Undo, redo, the change count and the save follow the calculator editor: the save posts one `updatePut` body to
`/api/updatePut/` with the session token, every problem of a save is shown to the user, and a removed parameter is
deleted with the logged `del()`.

`system_views_read_tests::assert_editor_view` writes `use_cases/table_editor.html`, which `html_page_diff` compares
with the hand made `use_cases/table_editor_sample.html` (the same script and style with the seed of the use case
`table_editor_sample.json`) into `use_cases/table_editor_diff.md`; both pages are compared as a headless browser shows
them after the script has built the editor (`src/test/js/table_editor_cases.js`). The global warming solutions of the
start page are the second case, `use_cases/table_editor_global_warming_solution.html`: own columns without table
parameters, so that the editor starts with its defaults, and more rows than one page. The scenarios in `src/test/js` cover each action
of the editor with a positive and a negative case, and each resulting `updatePut` body is a fixture in
`src/test/resources/web/table_editor/` with a write test that also reads the saved definition back.

An own column can name its unit, e.g. `potential gain in EUR`. The table then shows only the own columns in their
order and leaves out every other value, unless `url_var::DISPLAY_LIST_UNMATCHED` = 1 (an entry of the edit menu) adds
them behind the own columns. If no value fits an own column, all values stay visible. A value table uses the table
design that `url_var::DISPLAY_LIST_DESIGN` names, else `frontend.layout.table.design` of `config.yaml`; each design
of `frontend.layout.table.designs` names colours of `colours.page`, so that it also fits the dark mode. A new design
needs a row in `def::TABLE_DESIGNS` and `value_list::TABLE_DESIGN_NAMES`.

The "export as csv" entry of the edit menu calls the page with `url_var::DISPLAY_LIST_CSV` = 1: `http/view.php` then
sends `data_object::table_csv` as a download instead of the page, or the page with a message if it has no value table.
The csv has the selected columns and every row, also behind the limit of the page, and the numbers without rounding,
variance and confidence; a text that a spreadsheet would run as a formula starts with an apostrophe.

The calculator editor (`system_page::calculator_editor`) has no page without the
script: it renders the empty host, the answer of the phraseData api for the page
phrase as json data (`web/phrase/phrase_data.php`, `html_base::script_data`) and the
static files `src/main/resources/script/calculator_editor.js` and
`style/calculator_editor.css` (`files::CALCULATOR_EDITOR_SCRIPT`,
`files::CALCULATOR_EDITOR_STYLE`); the script builds the editor from that seed and
reads another phrase with one phraseData call. A formula selected in the page structure is changed in
the formula editor: the page also loads `formula_editor.js` and `formula_editor.css` before its own
script, which starts the formula editor (`startFormulaEditor`) with its own hosts in the settings
column and instead of the page preview and with the loaded data; the formula editor then has no
toolbar, no selector and no draft of its own, reports every changed expression to the change list of
the calculator editor and gets the changes back after an undo, so that one save stores all changes. The page also embeds the verbs and
the unit and scaling phrases of the frontend type cache with their id and name in
the format of the typeLists api (`system_page::calculator_editor_types`), so that
the script finds the id of a verb and knows a unit without an api call; only
these, because the whole typeLists answer is much larger than the page. The script has no text of its
own: the page embeds the translated texts by their message id as json data too, i.e. all messages
with the prefix `calc_editor_` and the texts of the calculator page that the preview shows
(`system_page::calculator_editor_texts`); the script names each message id once (`TXT` in
`calculator_editor.js`) and fills the variables of a message like the pod e.g. `z$VarPhraseName$z`.
The formula editor gets its texts the same way with the prefix `formula_editor_`
(`system_page::formula_editor_texts`), which the formula editor view and the calculator editor
embed, because both start the formula editor. The export button saves the loaded data with the
unsaved changes in the format of the seed as a json file on the device (`exportDoc` and `editedDoc`
in `calculator_editor.js`): the triples as a save would store them, the new words, the changed,
added and removed values and the changed expressions, of which a new object has no id yet; so the
file can be the seed of a test or of a page without a pod. The import button, shown on a pod
only, sends a json file to the standard json import of the pod (`PUT /api/json/`, `import::put_json`)
without the parts of the phraseData answer that are no import data (`IMPORT_SKIP_KEYS`), and then
loads the page phrase of the file with its new database id like the load button; it is grey with
the tooltip "Save or discard changes before import" while the editor has unsaved changes. The save posts one update put
message with the changes to `/api/updatePut/` (`cfg/import/update_put.php`, see
`docs/llm/json_structure.md` "Update put message"), with the session token of
the page (`html_base::form_session_token`) in the `X-CSRF-Token` header; an id
beyond the safe integer of javascript e.g. the group id of a value is read and
sent as text. A triple with another from, verb or to, e.g. a moved item, an argument moved to the other
side or another result of the verdict, is sent as removed and added (`relinkLinks` in
`calculator_editor.js`), because the link of a triple is never changed (`docs/llm/architecture.md`);
a triple that names it goes the same way, the added one gets the generated name if it would keep the
name of the removed one, and the added triples come parents first.

The page structure starts with the collapsed section Arguments, above the inputs like on the page: each argument is
its claim triple from the reason phrase to the claim argued about, e.g. `supply gap supports lifting the NPP ban`,
with the side as the verb (`supports` pro, `limits` contra), the text of the page as its description and its label;
the editor changes, adds and removes them, and a moved argument renames its claim if the claim is named by its
parts. A removed argument leaves its claim, like a removed input leaves its phrase, because other pages can name it.
The page settings change the title, the lead text and the hideable lead text, which the page shows collapsed below
the title behind "... more": the descriptions of the `calculator label`, `calculator hint` and `calculator more`
triples of the phrase that the page reads its lists from. The list Verdict holds the states of the verdict in the
order yes, no, undecided, each with its headline as label and its text as hint; the settings of a state also change
what all states share: the compared result and the threshold (the two `with` triples of the verdict, in their order),
the scale below the meter with the two ends of the meter (its `field limit down` and `field limit up` values) and the
note (`calculator scale` and `calculator note` of the verdict).
The list Sensitivity table holds the two axes of the table, the rows first and then the columns, each with its values
as sub-items with label and number (the value of the table and the axis value e.g. `construction cost 5000`; a new
axis value gets a new value with the unit and quality phrases of its siblings); the settings of an axis or a value
also change the hint below the table and the two results of a cell, the number in the cell and the one in brackets
(the items of the `calculator cell` triple of the table), and the title is a list heading of the page settings.
The list Presets holds the buttons that set several inputs at once, each a scenario phrase with the text of the
button as label and its tooltip as hint; its settings show per number field the number that the preset sets, the
value with the scenario and the field phrase and the fewest other phrases, as the page picks it: a changed number
changes that value, a cleared one deletes it and a number for a field without a value adds one with the unit phrases
of the field value. A removed preset leaves the numbers of its scenario, because studies use the same scenario phrase.
A click on a part of the preview selects where it is changed: `calculator_json.js` marks with `data-part` an argument,
a field, a preset button, the verdict, the sensitivity table with its row and column headings, the rows, row groups
and column headings of the result table, the detail tables with their columns and extra rows (a row of the table
phrase names its table, which defines the rows), the header and the hideable lead text with the name of the triple
that defines them, a note of the notes list (`calculator note`, the last list of the page structure, where the text
of a note is the description of its triple) with the name of its triple, a note of a formula with the name of the
formula, and a source with its name. The sources of the loaded data are the list "Sources" below the lists of the
page structure, without add or remove, because a source belongs to every page that shows one of its values: its
name, description, link and doi are saved in the `sources` section of the `updatePut` message, and a new name also
changes every text of the editor that names the source by `{source:…}`. The editor selects the item of that name without drawing the preview
again, so that a collapsed part still opens; a formula like the page structure does, with its formula editor and
compare instead of the preview; and any other name the page settings. A link in a part, e.g. of a source, selects
too instead of leaving the editor with its unsaved changes.

The page preview of the editor is the calculator page itself: the editor page also embeds the settings of the
calculator page without the save (`system_page::calculator_editor`, a save of the preview would store a case) and
`calculator_json.js`, whose `renderCalculatorPage` builds the preview after each change from the data with the unsaved
changes (`editedDoc`) and calculates every result again, so that a changed value or formula shows at once; the
collapsed blocks that the user has opened stay open. So every rule of the page holds in the preview without a second
implementation; only the parts that `calculator_json.js` marks with `data-part` can be clicked to select them (see above).
`system_views_read_tests::run_npp_ch_vote_editor` renders the editor of the Swiss NPP vote into
`use_cases/npp_ch_vote_editor.html`, reads the preview (`#pane`, `html_page_diff::element_page`) and the page
`npp_ch_vote_js.html` after both scripts have run in a headless browser with the sensitivity table opened, and writes
the differences to `use_cases/npp_ch_vote_editor_diff.md`, which names only the save.

The view `views::SIMPLE_CALCULATOR_EDITOR` is the same editor with the same data, but its preview is the simple page: the
page setting `simple` with the url of the full page (`system_page::calculator_editor`, `is_simple`) selects it. In both
editors the settings of an argument, a preset, an input, an assumption, a row or a verdict have the check box "Show on the
simple page" with the short label (the description of the `calculator simple` triple) and, where the simple page shows
one, the short text (its `calculator hint` triple); the page settings have the same for the page and its lists, and the
tree marks these items with "simple". Without the check both triples are deleted, never the item itself.
`system_views_read_tests::run_npp_ch_vote_simple_editor` compares the preview with `npp_ch_vote_simple_js.html`.

A phraseData answer fills the request cache of a page with `phrase_data::fill`:
each word, triple, formula, source, value and result of the answer becomes the
api json that the frontend object maps, with the phrases of a triple, value or
result found by their name within the answer (a triple without its own name by
its generated name) and the types and verbs by their code id or name in the type
cache; a name that the answer does not contain is reported and never loaded by
another api call. A result carries its group id like in the result api. The
calculator page loads one answer for its phrase (`view_exe::add_calculator_data`)
and, if the answer names nothing that it does not contain, marks the cache as
complete (`data_object::$page_data_complete`), so that the components load no
values, results, sources and field triples of their own: the answer is the prime
source of the page, and `phrase_data_ui_tests` renders the complete page from the
sample answer alone and checks its parts; the snapshots of the page,
`use_cases/pv_lifetime_balance_js.html` and `use_cases/pv_lifetime_balance_no_js.html`, are
written by the database read test (`system_views_read_tests::run_pv_lifetime_balance`).

A page without a complete phraseData answer loads the values that its results use
with one paged call: the missing operands of a table
(`ui_list::add_missing_operand_values`) and the context of a result for the
assumptions (`ui_list::add_context_values`) ask the value list api once for all
phrases. A page of the answer holds at most the row limit of the backend
(`sql_db::ROW_MAX`) sorted by the key of the rows, so the answer names a next page
(`json_fields::NEXT_PAGE`) if its page is full, counted before the filters of the api,
and the frontend asks for it (`api::JSON_LIST_PAGE`, `ListBase::load_pages`) until no
next page is named; so no operand is missing however many phrases are asked. A load
that is not paged still reports a full page (`msg_id::LIST_ROW_LIMIT_REACHED`). The
switch `api_types::LOAD_PER_PHRASE` in the last parameter `api_type_list $typ_lst` of
`ui_list::table_with_related_columns` and `ui_list::assumption_fields` loads each phrase
with a call of its own instead (`system_views_read_tests::run_populism_solutions_table`
and `run_context_values_per_phrase` test both). A missing operand of a table can be a
result too, e.g. the avoided emission of the potential gain, so the results of all missing
phrases are loaded with one paged call as well (`ui_list::load_results_of_phrases`), which
the formula tooltip of the result needs (`run_result_operands`). Only the results within the
contexts of the results that need the phrases are loaded (`api::JSON_LIST_CONTEXT_IDS`,
backend `result_list::filter_within_phrases`), because a result uses only a number
whose phrases are all part of its context (`formula_calc::value_of`); e.g. of the
results of the initial effort only the ones of the rows of the start page table
(`run_start_page_steps`). The request cache keeps such an answer by each phrase and
the union of the contexts (`data_object::has_results_within`).

The value and result list api answer names each phrase once (`api_types::PHRASES_ONCE`, set by `api/valueList`
and `api/resultList`): an object with the phrases sorted by id and the values resp. results, which name their
phrases and the context of a result only by the phrase ids; a triple names its from, its to and its verb only by
id, because the frontend has the verbs preloaded. The frontend reads this object and the plain list of items
with the phrases in each item to the same values resp. results (`ListBase::api_mapper_with_phrases`) and reports
an id that the phrase list of the answer does not contain (`msg_id::API_PHRASE_ID_MISSING`). Each phrase of the
object is mapped to one phrase object that every value resp. result of the answer uses, because a copy per item
does not fit in the memory of the pod for a large answer, e.g. the results of the initial effort.

The views that change data (`views::CHANGE_MASKS_CODE_IDS`, the add, change and delete
views, and e.g. the undo or the paste table view) have the view type `mask_default`
("edit"); the import views have the view type `import`; the editors
(`views::EDITOR_MASKS_CODE_IDS`, the calculator and the table editor) change other views
and have the view type `editor`. These and the `sub` views are system types
(`view_types::SYSTEM_TYPES`), so a user cannot assign them to a word or triple. A view
for a word or a triple, e.g. the calculator or the table, has the view type `phrase`,
so that a view without a fixed view id gets the word or triple of the url
(`frontend::dbo_ui_by_view_type`); if the url names no phrase, the search is shown with the hint to
select one (`frontend::is_phrase_missing`), and this page is not cached. The detail views of an object have the type of
the object, e.g. `word` or `value`; the view type `detail_view` says nothing about
the object, so a view of this type is not offered for a word or triple (`view_types::NON_PHRASE_TYPES`). The editors show the phrase of the
url like the page they edit (`views::PHRASE_MASKS_CODE_IDS`). A user
who may not change the database (`user::is_blocked`) is answered like on every
other change view (`views::IP_BLOCKED_MASKS_CODE_IDS`, `http/view.php`): the message
`CHANGE_BLOCKED_FOR_IP_USER` on the back page or, without one, on the page the
editor edits (`views::change_to_show`), e.g. the calculator of the phrase.

### The save of a calculator page

The save button of a calculator page is a post form with the session token
(`system_page::calculator_button_save`, `html_base::form_post`) that every number
field joins by its form attribute. Each number field sends its number
(`n<field>`), the group id of the value it shows (`g<field>`), the number it
has shown (`8n<field>`), its label (`k<field>`) and its unit (`p<field>`,
`ui_list::calculator_save_vars`); a phrase selector sends
neither the group id nor the shown number, so it is never saved as a number. `frontend::action_calculator_save`
writes only the numbers that differ from the shown one, as the change of the
requesting user (`frontend::calculator_changes`, `db_object::update`), without a
confirm view, and shows the page again: after a save with the saved numbers and
one confirmation per saved number e.g. "System size changed to 9 kWp (from 10 kWp)",
whose new number links to the default view of the value (`frontend::calculator_saved_text`,
shown as safe html via `user_message::add_info_html`), after a failed save (e.g. a user without login) with the entered
numbers and the message, so that no input is lost.

The page that the browser builds also has a field for the name of a case above the save button. A new
name does not submit the form: `saveCase` of `calculator_json.js` sends an update put message
with the word of the name, the triple `<name> <base phrase>` (`<base phrase>` · `of` · `<name>`) and the
values of the page phrase with this triple and the entered numbers, and then opens the page of
the new triple, which loads the new database ids, so that the next save is the normal form. The
results of a case are never sent, because the backend job calculates them.

A separate JavaScript frontend (likely Vue.js or React) is planned for later as
its own app consuming the same api; that is a future, additional client and does
not relax this rule for the current server-rendered HTML frontend.

## Public properties + PHP 8.4 property hooks

In classes under `src/main/php/web/` (the HTML frontend layer), object
properties are declared `public`. Frontend objects are thin view-models
populated from the backend api json and consumed by renderers; trivial private
fields with one-line `get_x()`/`set_x()` only add boilerplate. Direct property
access (`$wrd->plural`) is the intended style.

When a property genuinely needs non-trivial set/get behaviour (validation, lazy
computation, normalisation), express it with **PHP 8.4 property hooks declared
inline on the property**, not separate methods. The hook keeps the custom
behaviour at the declaration, and callers still use `$obj->prop` /
`$obj->prop = …` — no second API to keep in sync.

- **Right** — public property with inline hooks for the non-standard part:
```php
public ?string $plural = null {
    get => $this->plural;
    set => $this->plural = trim($value);
}
```
- **Right** — plain public property when no custom logic is needed:
```php
public ?float $weight = null;
```
- **Wrong** — `private` field with hand-written accessors that add nothing:
```php
private ?string $plural = null;
public function get_plural(): ?string { return $this->plural; }
public function set_plural(?string $v): void { $this->plural = $v; }
```

Backend (`cfg/`) classes are **not** covered: they keep `private` fields and
explicit accessors because they enforce user-sandbox, log, and DB-write
invariants on every change. Apply the public-property + inline-hook rule only to
`web/`.

## Frontend / UI functions end with `_ui`

Any function that builds, returns, or operates on a **frontend (UI) object** ends
with the `_ui` suffix, so a reader can tell at the call site whether they get a
backend (`cfg/`) or frontend (`web/`) object without checking the return type.
This matters most in test factories where a backend and frontend variant of the
same fixture sit side by side.

- **Right**: `test_words::word_swiss_franc()` returns the backend `word`;
  `test_words::swiss_franc_ui()` returns the frontend `word_ui`
- **Wrong**: `word_swiss_franc_dsp()` for a frontend factory — `_dsp` is reserved
  for the display *class* suffix (`word_dsp`), not "returns a UI object"; use
  `_ui`

When a backend and frontend factory of the same fixture both exist, pair them as
`<name>()` (backend) and `<name>_ui()` (frontend) — `word_chf()` / `chf_ui()`,
`word_swiss_franc()` / `swiss_franc_ui()`. Older `*_dsp` helpers (`word_dsp()`,
`word_chf_dsp()`, `word_zh_dsp()`) predate this rule and should be renamed to the
`_ui` ending when next touched.

## Config values come from `$ui_sys->cfg`

Frontend code reads user config values (formatting, list limits, ...) only from
the request cache `$ui_sys->cfg`, never via `new config()`:

```php
global $ui_sys;
$limit = $ui_sys->cfg->get_by([words::ROW, words::LIMIT], def::FALLBACK_DB_PAGE_ROWS);
```

`http/view.php` creates and loads the cache once at request start;
`test_lib::ui_test_cache()` sets an empty one for unit tests, so the getters
return the shared defaults. A `config` constructed anywhere else is an *empty*
value list: `get_by()` silently returns the fallback instead of the user setting,
and the per-request load from the backend is bypassed. The rule is enforced by
`coding_rule_tests::php_web_config_from_cache_tests`.
The steps from a new `config.yaml` key to the backend and frontend getter are
in *Using a config.yaml setting in a script* in `docs/llm/architecture.md`.

### The pinned views of the static start page are written by a script and compared by the test run

`/index.html` and the short urls in the docroot (`/pv`, `/nnp`, …) are static
files, so no request reads the config for them. The pinned views of
`config.yaml` (`system` → `view` → `startup` → `pinned views`) are keyed by
their url name, and each has a `url`, a `name`, a `tooltip` and optionally a
`description`, which the start page does not show: the description of the
pinned view `problems` (`triples::PINNED_START_VIEW`) is the explanation that
the start view shows above its table (`ui_list::start_intro`), read from the
config of the database (`ui_list::START_INTRO_NAMES`), so that an admin can
change it. The start page shows from the top the smaller logo, the
`welcome text` of `startup`, one paragraph per pinned view with its link and
its `tooltip` in the line below (e.g. "Global problems" above "the global
issues …"), the
`search text` of `startup` up to `{search}` (`html_base::SEARCH_PLACEHOLDER`),
the search field, the rest of the `search text` in a smaller font
(`html_base::CLASS_SEARCH_HINT_SECTION`; a `search text` without `{search}` is
shown above the field only) and the `login text` of `startup`
above the signup and the login button. Without the `welcome text`, the
`intro link` and the `search text` (`html_base::START_PINNED_LINE_TEXTS`) the
pinned views are linked in one row below the search field with the `tooltip`
only as the title of the link. In these texts `{version}`
(`html_base::VERSION_PLACEHOLDER`) is the version of `version.txt`
(`SYSTEM_MINOR_VERSION`), so neither `config.yaml` nor `index.html` names a
version, and `{intro}` (`html_base::INTRO_PLACEHOLDER`) is the link to
`docs/idea_and_intro.md` (`markdown::DOC_INTRO`) with the `intro link` of
`startup` as its text, on a line of its own. The footer has above About and Privacy Policy the icon
of the language menu, which opens the view "Language selection" (`views::LANGUAGE_SELECT`) in the language of the
page; its list of all languages of the database (`web/types/language_list::start_page_links`), also of a regional
variant, links each language by its local name to its start page (`html_base::start_page_url`). Behind the icon
follows a link per major language by its local name e.g.
"العربية", which opens the main script with the language; the major languages
are those of the database without a regional variant e.g. US English
(`language_list::major_languages`), and the page loads the icon font for the icon.
A pinned view
with an empty `url`, which the import does not save as a value, and with a
`view name` opens that view, with its `phrase name` if it has one,
e.g. the view `Calculator` with the triple `example PV installation`,
whose negative phrase id names the triple, because the ids differ by pod.
A pinned view with an empty `url` and an empty `view name` is inactive: it has
no link on the start page, no short url page and no entry in the `.htaccess`.
`pinned_pages` (`web/html/pinned_pages.php`) builds the pages with the
languages of the type lists of the database, never with the test files
`type_lists.json` or `ui_config.json` (`docs/llm/testing.md`); on a pod
`bin/pinned_pages.php` writes them, started as root by
`script/server_admin.sh update-pinned-pages` and at the end of its
`update-program` and `upgrade-database`, because the docroot belongs to root
and the pages of the repository have the ids of the developer pod. The script
reads the pinned views, the ids of their views and phrases and the English
texts with the backend class `startup_config`
(`cfg/helper/startup_config.php`) and passes them to `pinned_pages`; a caller
without a database e.g. a unit test passes nothing, so `pinned_pages` takes
`config.yaml` and the ids of the api. It writes only if every page could be
built, so no page links a view with the id 0, and reports a configuration
without pinned views (`PINNED_VIEWS_NOT_FOUND`), a view or phrase that a visitor cannot find
(`VIEW_NAME_NOT_FOUND`, `PHRASE_NAME_NOT_FOUND`), a missing template
(`FILE_READ_FAILED`) and a page that cannot be written or removed
(`FILE_WRITE_FAILED`, `FILE_REMOVE_FAILED`).
Decision of the developer (2026-12-11): the pinned views of the pages are taken
primarily from the configuration of the pod in the database, which the setup
imports from `config.yaml` and which an admin can change; `config.yaml` is only
the default, used for the initial setup only (2026-12-13). A change of a
standard value below `startup` is shown after the button "Update the pinned
pages" of the server admin page (`http/server_admin.php`) or the next
`update-program`. The script reads the database directly, without the api and
the config cache, because the update is rare and may take longer (2026-12-13);
the read is backend code, because `web/` never reads the database. The button
starts the script as root by the sudoers entry of `script/install.sh` and of
the ansible role, which allows exactly this sub-command.
`system_views_read_tests::run_pinned_views` compares the same pages with the
files of the repository, which `AUTO_UPDATE_TEST_FILES` writes;
`base_ui_tests` writes the other static pages like the forward pages of
`api::FORWARD_VIEWS`:

- `html_base::start_page` writes the links between the
  `PINNED_VIEWS_BEGIN` / `_END` comments of `index.html` or, without texts,
  between the `PINNED_LINKS_BEGIN` / `_END` comments below the search field,
  the welcome text
  between its `WELCOME_BEGIN` / `_END` comments, the search text between its
  `SEARCH_TEXT_BEGIN` / `_END` comments, the login text between its
  `LOGIN_TEXT_BEGIN` / `_END` comments (`html_base::START_TEXT_BLOCKS`), the
  languages between its `LANGUAGES_BEGIN` / `_END` comments and the
  font and the
  colours of `html_base::theme_style` between its `THEME_BEGIN` / `_END`
  comments; the rest of the page stays hand-written.
- `html_base::static_page` writes the font and the colours between the same
  comments of the other static pages of `test_files::STATIC_PAGES` e.g.
  `optional/ip_reject.html`.
- `html_base::forward_url_page` writes one forward page per active url name of
  `config.yaml` into `test_files::PINNED_PAGE_PATH`, a meta refresh without
  javascript; `pinned_pages::outdated_pages` lists the page of an inactive
  pinned view and the start page of a language without translation file,
  which `test_base::assert_no_file` reports and with `AUTO_UPDATE_TEST_FILES`
  removes.

A new pinned view therefore needs only its url name in the extensionless
allow-list of the `.htaccess`, and the test fails until it is there. The url
name is a name of the data, not a word, so it needs no const
(`triples::CONFIG_DATA_KEYS`, see `config_yaml_word_triple_tests`).

## The frontend never accesses the database — load via the API

Code under `src/main/php/web/**` must not open or query the database. It never
declares `global $db_con`, never builds SQL (`sql_db` / `sql_creator`), and never
calls a backend (`cfg/`) model load function. Everything a frontend object needs
is requested from the backend through the API and mapped from the returned JSON:

```php
$data = array($url_var => $id);
$rest = new rest_call();
$json_body = $rest->api_get($class, $data);
$this->api_mapper($json_body);
```

Why: the frontend must stay pod-independent (it can render against a *remote*
backend pod over the API, not just the local database) and fully unit-testable
without a database — tests feed the dummy cache or a stored api-json fixture
instead of a live connection. A direct DB read also bypasses the api-version and
permission handling that the API layer applies.

This overlaps the allowed-globals rule (`web/` may read only `$ui_sys` / `$mtr`,
never `$db_con`; see `state-and-messages.md`) and is enforced by
`coding_rule_tests::php_web_only_allowed_globals_tests`.

The single current exception is `web/frontend.php`, whose **deprecated**
direct-DB bootstrap (`start` / `open_db` / `load_cache`) still opens a connection
and is therefore the one file excluded from the coded check. It is being migrated
to the API (`TODO Prio 1` in that test); once done, the exception is removed and
no `web/` file touches the database at all.

### An api url always ends with a slash

Every api route is a directory with an `index.php` (e.g. `api/updatePut/index.php`),
so every client writes the api url with the trailing slash, e.g. `/api/updatePut/`
or `/api/phraseData/?id=-2757`: `html_base` and `rest_call` for the php frontend
and `apiUrl` of `calculator_editor.js`. Without the slash the web server answers
with a redirect to the directory (Apache `mod_dir`), and a browser repeats a
redirected post as a get without its body, so a change is lost without a
message. The slash makes the call independent of the web server, so no install
needs a rewrite rule.

### A slow api call tells what it is doing

An api call that has no result after the `behaviour > response time > target` seconds of
`config.yaml` (1 second) sends a status message with the step it is working on and the
seconds so far, e.g. "calculating the results: 120 of 480 (3 s)", and sends the next one
after each further target period until the result is ready; never more often than
`response time > min`, so that the shown status does not flicker. The client shows the
last status to the user: the html frontend like the report frame (`frontend::report_step`),
the calculator page and its editors below their buttons. So the user always sees that the
request is still running and where the time goes.

- The steps are the execution steps that the timing of a request already names, the same
  ones that a slow answer adds to its json (`behaviour > response time > api`), so the status
  needs no extra step names and a slow call shows the same steps in the status, in the
  answer and in the time log.
- A status message carries no data: the result is only in the final answer, so a client
  that does not read the status messages, e.g. a test or another pod, gets the same result.
- A call that is fast enough sends no status message, so a normal answer stays as it is.
- A client gets the status messages only if it asks for them with the header `api::STATUS_HEADER`;
  the php frontend asks only while its loading text is shown (`rest_call::api_call`), so a test
  or another client gets the answer alone.
- A status message is one line of json before the answer, e.g.
  `{"api_status":{"step":"db_read","sec":3}}`, sent by `api_status::send` on each switch of the
  time category (`system_time_list::on_switch`, set by `application::start_status`). The first
  status message also sends the headers of the answer (`api::ANSWER_HEADERS`), so a slow answer
  with status messages has the http code 200 also for an error, which its json names.
- The client shows each status message when it arrives and reads the answer after them
  (`rest_call::status_split`); a status message is shown also if its step is the same as before,
  so that the seconds count on.
- In the javascript pages `api_status.js` does the same (`apiStatus.headers`, `apiStatus.answerText`);
  `system_page::api_status_script` loads it with its translated seconds before the scripts of a
  page that call the api. It asks only the own pod, because to another pod the header would need a
  preflight that the api does not answer. The calculator editor shows the status in its notice,
  the table editor in its notice, the formula editor on its save button or as a toast and the
  calculator page behind the field of a new case.
- The pdf of the calculator editor (`http/calculator_pdf.php`) sends the same status lines before
  the pdf, one at the end of a step of the pdf (`data_object::on_step`, e.g. `pdf html conversion`)
  if the last line is one target period ago; the first sends the headers of the pdf. The editor
  reads the pdf as bytes after them (`apiStatus.answerBytes`) and shows the step behind
  "creating the pdf". `api_status` is shared, because the backend and the html frontend use it.
- A status message is never sent into a collected output (`ob_start`), and a single long call
  without a switch of the time category within it, e.g. one long database query, shows its
  status message only at the next switch.

The type preload of this bootstrap (and of `application::start_api`) uses the
**cached types json**: `type_lists::load_cached` fills all type lists with one
read of the `db_cache` `types` entry — the same api message that
`ui_config::write_db_cache` stores for the frontend — and only falls back to
one select per type list when the entry is missing or outdated
(`db_cache::is_outdated`). The fill goes through `api_mapper(..., trusted: true)`:
the `$trusted` flag marks json from the own database and also restores the
fields an api message of a frontend must never change (the `code_id`, the verb
usage/impact). The pod switch for the types cache is a config value and the
config loads *after* the types, so the bootstrap calls
`type_lists::reload_if_cache_denied` once the config is known. A caller that
needs guaranteed fresh types (e.g. `ui_config::reload`, the test bootstrap)
keeps using `load_type_lists` / `type_lists::load`.

## The frontend calculates, a save job verifies — the double calculation check

A page with inputs, e.g. the PV lifetime balance use case, calculates its
results **in the frontend** from the values and formulas it has loaded via the
api, so the user sees the effect of a changed input at once and without a
write. The frontend never stores a result.

When the user presses **save**, the inputs are written as values and a
**backend job** repeats the calculation on the complete database. The job may
use data the frontend did not have, e.g. a value of a phrase the page never
loaded, a user overwrite or a newer measured number, and may collect missing
data on the way. The results of the job are the ones stored.

The frontend then **compares** the job results with its own. Every difference
is shown to the user as a message that names the result and both numbers,
never swallowed: a silent difference would hide either a value the frontend
load missed or a formula the two sides evaluate differently, and both are
defects to fix, not to average out. The same comparison is what a test
asserts: the frontend numbers of a use case page and the stored results of
its import must agree.

The first half is in place: a value table loads the stored results of its
phrase with the formulas that made them (`ui_list::add_phrase_results`) and
repeats every calculation with the values and results of the page
(`ui_list::check_results`, `formula_calc`): the phrase names of the formula
are replaced by the numbers of the page the way the import validation does,
values before results, within the context phrases that the result carries
(`json_fields::CONTEXT`), and the text is calculated by the shared
`arithmetic`. A stored number that differs from the page calculation is
replaced on the page and reported with `msg_id::RESULT_DIFFERS_FROM_PAGE`; a
result whose formula or values the page does not have keeps its stored number.
An operand that no row of the table shows, e.g. the world GDP of the potential
loss of a problem, is loaded once for all results of the table by its context
phrases without the markers (`ui_list::add_missing_operand_values`,
`formula_calc::missing_operand_phrases`), and such a result is calculated with
all values of the page, so that its tooltip shows the numbers used.
The save with the backend job and its compare is the next step
(`docs/llm/pending.md` "PV lifetime balance page").

The report button loads `url_var::REPORT` into a small frame below the buttons, so
that the page stays and no script is needed. The frame shows only the last step with
the seconds so far (`calculator_report::pdf`, `frontend::report_step`, the css of
`html_base::frame_start`). At the end the pdf is kept in the session and the frame
refreshes to `url_var::REPORT_FILE`, which sends it once as a download
(`frontend::report_end_html`). The request has its own time limit
(`calculator_report::MAX_TIME_SEC`) and a fatal error shows the last step to the
user instead of a blank answer (`frontend::report_watch`). The session is not locked
while the report is created (`frontend::report_release_session`), so that the other
pages of the user do not wait, and any other request removes a report that was not fetched.

## `frontend.php` boots the html frontend, `application.php` the api backend

The target is a frontend and a backend that are complete and independent of each
other and talk only over the API (see `architecture.md`). The request bootstrap is
therefore split in two, and each side uses only its own:

- `web/frontend.php` — the **pure html php frontend**: `http/view.php`,
  `http/about.php`, `http/docs.php`, `http/setup.php` call `frontend::start()` / `frontend::end()`.
  `http/docs.php?doc=faq` shows a markdown file of `/docs/` as html (`web/html/markdown.php`,
  `html_base::docs_page`); only a file name of `/docs/` without a path is accepted and a link
  to another document of `/docs/` opens it with `http/docs.php` again; an image of `/docs/`
  without a path e.g. `server_structure.svg` is shown from `/docs/` of the own server
  (`markdown::DOC_IMAGE`). With a known language in the url e.g. `&q=de` the translation named in
  `docs.csv` is shown (`markdown::doc_in_language`), else the document itself, and the links to
  other documents keep the language; `http/about.php` reads the language the same way. The privacy
  policy is a document too (`markdown::DOC_PRIVACY`). Both pages have the standard navbar, whose
  language menu opens the same page (`html_base::navbar` with `$page_url`); for a user who is no admin its edit icon is grey, opens no menu and has the tooltip
  `msg_id::DOC_CHANGE_ADMIN_ONLY` (`html_base::navbar` with `$edit_lock_tip`).
- `cfg/application.php` — the **backend**, i.e. the api calls: the `api/**`
  scripts call `application::start_api()` / `start_api_core()` / `end_api()`.

Never call `application::start()` from a `web/` entry point, and never call
`frontend::start()` from an api script.

Because both bootstrap a request they **overlap today** — session start and
hardening, TLS enforcement, the session token, opening the database and the
timing switches exist in both files. That overlap is the cost of the unfinished
split (it disappears once the frontend stops opening a database), not a signal to
merge the two.

Watch out when changing the request lifecycle: the two classes have same-named
methods with **different signatures** —

```php
application::start(string $code_name, bool $echo_env = false, bool $restart = false)
frontend::start(string $code_name, Message $msg = new Message(), array $url_arr = [])
```

so a new guard, debug message or timing switch added to one silently misses the
other. Until the split is done, apply such a change to **both**.

## Paired HTML tags go through an `html_base` function that uses a tag const

Any element that has an opening **and** closing tag (`<form>…</form>`,
`<div>…</div>`, `<table>…</table>`, `<label>…</label>`, …) is emitted by a
function on `html_base`, never by writing the literal tags inline at the call
site. The function builds both tags from a **tag constant** (`self::FORM`,
`self::DIV`, …), so the open and close can never drift apart and a renamed tag
changes in one place.

```php
// right — the wrapper owns both tags and builds them from the const
function fr(string $row_text): string
{
    return '<' . self::DIV . ' ' . self::CLASS_HTML . '="' . rest_ctrl::CLASS_FORM_ROW . '">'
        . $row_text . '</' . self::DIV . '>';
}
// call site:
$html->fr($detail_fields);

// wrong — literal tags inline; the open/close can get separated and left unbalanced
$result .= '<form action="/http/view.php">' . $fields;   // … and a '</form>' somewhere far away
```

Why: emitting a lone `<form>`/`<div>` and its matching close from different
places (or different component arms) is exactly how a page ends up with an
unclosed element — the `all_component_types` catalog hit this because layout
components rendered a half tag each. A single wrapper that returns the complete
element (or a matched `*_start()` / `*_end()` pair when the body must stream in
between, like `form_start()` / `form_end()`) keeps every page balanced. Add the
tag const first if one does not exist yet; never inline a raw `<tag>` string.

This is the markup-level case of the always-on "no magic literals" /
"icons come from constants" rules — the tag name is the literal, the wrapper is
the single place it lives.

## Form field `name` is the url var, `id` is the human label

Every HTML input rendered by `html_base::input()` (and therefore by
`form_field()`, `form_hidden()`, `form_back()`, `form_confirm()`, …) carries two
distinct attributes with two distinct jobs — never mix them up:

- **`name`** is the **submitted key**, so it must be the **url var** (`url_var::*`
  passed as `$url_id`, e.g. `m`, `k`, `o`, `lp`, `9`, `z`). The browser posts
  `name=value` pairs; those keys are what `url_mapper::url_to_standard()` reads.
- **`id`** is **user-readable** and is derived from the translated label
  (`$mtr->txt($msg_id)`, lowercased, e.g. `mask`, `name`, `description`). It only
  identifies the element on the page and pairs with the `<label for>`.

```html
<!-- right -->
<input class="form-control" type="hidden" name="m" id="mask" value="3">
<!-- wrong: the label text became the submit key -> url mapper can't map "mask" -->
<input class="form-control" type="hidden" name="mask" id="m" value="3">
```

Using the translated label as `name` is the classic break: a label like `Name`
or `mask` is not a url var, so the submitted URL produces
`url mapper for "Name" is missing` / `url key "mask_id" is missing` and the save
action never reaches the right view. The label belongs in `id` (and the visible
`<label>`), never in `name`.

Keep the label/input pair consistent: `form_field()` calls `label($name)` with an
empty `for`, so `label()` derives `for=strtolower($name)`, which equals the input
`id` (`strtolower($mtr->txt($msg_id))`). If you build a label and input by hand,
use the same lowercased label text for both `for` and `id`.

The matching dropdowns/selectors (share `s`, protection `sp`, phrase type `py`,
view `d`) already emit the url var as `name` directly — follow that when adding a
new form element.

## The user never sees a database id if it can be avoided

A database id is an internal number: it differs from pod to pod, it moves with the
import order and it tells the user nothing. So a page, a message, a title, a label
or a tooltip names the object (its name, its phrases, its code id for a system
object) and never its id; a feature that only works if the user reads or types an
id is not built, but solved by a name, a selector or a link. The id stays where
the user does not read it: in the hidden fields and the urls of forms and links,
and a url that the user is meant to read, keep or share uses the human readable
form (`?words=Pi`, see `docs/llm/json_views.md`) wherever the view supports it.

## Behaviour shared by word and triple belongs on the phrase

`web/word/word.php` and `web/word/triple.php` are siblings — both extend
`sandbox_code_id` — so a method written on one is simply missing on the other.
That is fine for what is genuinely word-specific (a plural, a type selector), but
relations are not: "the parents of", "the children of", "the other phrases that
share an `is a` parent with this one" describe a **phrase**, and a triple is as
much a phrase as a word is.

So the logic lives once on `web/phrase/phrase.php`, and `word` and `triple` each
keep a thin delegate:

```php
// web/word/triple.php — same three lines in web/word/word.php
function similar(user_message $msg, ?phrase_list $phr_lst = null): phrase_list
{
    return $this->phrase()->similar($msg, $phr_lst);
}
```

The delegates matter: they keep every existing `$wrd->similar(…)` call site
working and let a caller stay typed on the concrete class. Do **not** push the
method up into `sandbox_code_id` instead — views, formulas, components and
sources extend it too and have no `phrase()`. Do **not** reach for a trait
either; the project uses none, and one file of shared methods would drift out of
the class it belongs to.

The practical trigger is a fixture that cannot change class: if a page-object
factory is stuck returning a `word` because "the frontend triple has no
`similar()`", the missing method is the bug, not the fixture. Renderers are
already prepared for this — `ui_list::parents_of_word()` and friends take
`word|db_object`, and `system_form::title_phrase()` dispatches on the class — so
the only thing to add is the delegate.

## Always sort lists before rendering them

Every list shown on a frontend page must be sorted by a **deterministic key**
before it is turned into HTML. The API and the database return rows in no
guaranteed order, so an unsorted list renders in whatever order the rows happen
to arrive — which differs between pods, query plans, and runs. That makes the
HTML snapshot tests (`object_pages/*.html`, `views_by_*/*.html`) volatile: they
pass on one run and fail on the next for no real change, and a genuine
regression hides in the noise.

Pick the key that matches the list's purpose and is reproducible:

- **impact** (system-calculated relevance) for "most relevant first" lists, e.g.
  the related phrases, values, and formulas on the default word page —
  `phrase_list::sort_by_impact()`, `value_list::sort_by_impact()`; ties must
  still resolve deterministically, so fall back to name or id when impacts are
  equal.
- **numbers** (values and results) unless the page names another order: the
  bigger impact first, then the bigger number if the unit is the same, then the
  name — `sandbox_value::sorted()`, used by `value_list::sort_by_impact()` and
  `result_list::sort_by_impact()`; a list of only the names e.g.
  `result_list::display_linked()` is a name list and sorted by name. Two numbers are compared only within
  the same unit (unit, scaling and percent phrases), so the unit is a sort key
  between the impact and the number, which keeps the order the same for every
  compare. The name is the phrase names in alphabetic order, never the group
  id, which is packed from the phrase database ids and changes with a new
  database.
- **name** for alphabetical pick lists and selectors.
- **id** (or another stable unique field) as the last-resort tie-breaker so the
  order is total, never partial; not the group id of a value or a result (see
  numbers above).

```php
// right: sort, then render
$val_lst->sort_by_impact();
return $val_lst->list($phr_lst);

// wrong: render whatever order the api returned
return $val_lst->list($phr_lst);
```

This applies to every renderer in `web/` that outputs more than one row
(tables, link lists, option lists, related-object lists). When you add a new
list-rendering function, sort inside it (or require the caller to pass an
already-sorted list and assert it) — do not rely on the upstream load order.
A new `object_pages/<name>.html` fragment that reorders between runs is the
signal that a sort is missing.

## A page never fills the screen — the messages below it must stay visible

The user messages are rendered **below the view** (`<!--usr_msg-->` in the page
skeleton), so a page that fills the whole screen hides them: the user acts, the
page reports the result, and the report is one scroll below the fold where
nobody looks. A page must therefore stay short enough that the message area is
visible without scrolling.

The consequence for every list renderer: **each list is limited on its own**, not
only the page as a whole.

- A limit applies **per group**, not just to the ungrouped rest. A grouped list
  (`value_list::list_most_relevant`: time groups, phrase groups, then the rest by
  impact) shortens every single group with its own `… and n more`, because one
  phrase with a hundred values would otherwise fill the screen even though the
  final section is limited. `group_block()` is the pattern to copy.
- The limit is the configured one (`config.yaml`, see the section above), never a
  literal, so an admin can tune how much a page shows.
- The same holds for a new list component: if it can grow with the data, it needs
  a limit and a tail, even when it sits next to lists that already have one.
- The one exception is the component style `all-rows` (`view_styles::ALL_ROWS`):
  the author of a view sets it on a component whose rows are the content of the
  page and cannot grow with the data, e.g. the result chain of a use case table,
  and takes the responsibility for the page length. The renderer passes the list
  size "all" to the component unless the url names a size (`component_exe`).

When you add or change a page renderer, ask what the page looks like for the
object with the *most* data, not for the test fixture.

## Short, more and all — the three versions of a list

Every list a page shows exists in three versions. Which one is rendered depends
on how often the user has asked for more:

| version | entries | tail |
|---|---|---|
| **short** (default) | 5 | `… and n more` → the more version |
| **more** (after one click) | 20 | `… and n more` → the all version |
| **all** (after the second click) | the whole list, paged | prev / next buttons |

- `n` is the number of **extra** items, not the total.
- Both counts are **configuration, never literals**: 5 is `select: initial:
  entries` and 20 is `select: more: entries` in `config.yaml`. In `web/` they are
  read through the request cache, `$ui_sys->cfg->get_by([...], $msg, <fallback
  const>)` — never `new config()` and never an inline `5` / `20`.
  `value_list::configured_limit()` is the pattern to copy: a named private helper
  that asks the cache and falls back to a const when the config is not loaded.
- The **all** version is paged (prev / next) and serves its rows from the screen
  cache. It is offered only while the list stays below the *max frontend list
  size* of 2'000; above that the user narrows the selection instead, because a
  page with more rows than that is neither readable nor worth caching.
  `change_log_list::tr_page_nav()` already builds that footer row from
  `icons::PAGE_BACK` / `icons::PAGE_FORWARD` — the icons are there, the
  navigation still has to be wired.
- Which version is shown is url state like every other frontend state — no
  JavaScript toggles it (see "Pure HTML, no JavaScript").
- The version does not change the order: the same deterministic key sorts all
  three, so the first 5 of the short list are the first 5 of the all list (see
  "Always sort lists before rendering them").

`config.yaml` carries `select: initial: entries` and `select: more: entries`
today; the *max frontend list size* key for the 2'000 bound is still missing and
has to be added together with the paged version.

The settings tree of the system configuration (`views::SYSTEM_CONFIG`, the
navbar "settings" link, `web/helper/config_tree`) is the one exception: it is
the read only `config.yaml` itself, which the backend sends in its key order
(`api/config?1=tree`, `cfg/helper/config_tree`) with the current database value
of each setting from the config part "all"; a value is found by exactly the keys
of its yaml path (`config_numbers::exact_lookup`), and the `config.yaml`
value is shown behind it only if the database differs or has no value. Every
level shows all its entries without "more" steps, because the whole config is
assumed to always fit on one page. The top level keys are cards in up to three
columns (`config_tree::COLUMN_KEYS`: select, user and system); the settings of
the pod below `system` can only be changed by an admin
(`value_base::is_pod_setting_denied`, `config_tree::ADMIN_KEY`), the `user` and
`select` settings by each logged-in user; the snapshot `config_page/system_config_read_only.html`
shows the layout. Its search (`url_var::PATTERN`) and scope
(`url_var::CONFIG_PART`) are no part of the page cache key, so a page with
either is rendered for each request. For a logged-in user a click on a number
or a text with a database value opens an input with a small save icon (a `<details>`,
because a double click needs javascript); the post form uses the value edit
mask with the confirmed step, so the value is saved as the user's own overwrite
without the confirm view, and the user's cached pages and config values are
dropped (`frontend::drop_cached_pages`). A text without a database value, e.g.
the empty `view name` of a pinned view, which the import does not save, shows
the edit icon; the backend sends the phrase ids of its yaml path
(`json_fields::CONFIG_PHRASE_IDS`), so its form uses the value add mask with
these phrases. An empty text is never saved (`value_base::save`), because its
api message would have no text and the config could not be read. The page after the save confirms in
green which setting has changed from what to what
(`frontend::setting_saved_text`, from `url_var::CONFIG_KEY` and the `'8'`
value of the form). An admin's form also sends `url_var::SET_DEFAULT`, so the
number becomes the default of all users without an own overwrite
(`value_base::save_as_default`: the standard row with its change log, the owner
stays, the admin's own overwrite is removed) and the cached pages and config
values of all users are dropped. An admin also has a "clear cache" button in the
toolbar (`config_tree::clear_cache_form`), whose post with
`url_var::ACTION_CLEAR_CACHE` removes all cached pages, api answers, types and
configurations of all users without a confirm view (`frontend::action_clear_cache`,
`db_cache_page::del_all`, `db_cache::del_all`); the next requests create them
again. The cache rows are derived data, so they are removed without a change log.

Each node names the code id of its word (`json_fields::CODE_ID`, from
`config_numbers::phrase_code_ids`), so the page finds a setting by the code id
and not by its name. The setting of the word with `words::FONT_CODE_ID` (set in
`base_phrases.json`) is a selection instead of a text input
(`config_tree::font_select`): the external libraries bring no text font,
because fontawesome has only icon fonts and bootstrap no font file, so the
selection offers the generic families sans-serif, serif and monospace and the
bootstrap lists of fonts installed on the device (`config_tree::FONT_OPTIONS`);
a font of `config.yaml` that is not in the list is offered too. The setting of the
triple with `triples::COLOUR_MODE_CODE_ID` is a selection of "light color", "dark
color" and "Color mode" (`config_tree::mode_select`, `config_tree::MODE_OPTIONS`), which saves 1, 2 or 3
(`def::MODE_LIGHT`, `def::MODE_DARK`, `def::MODE_COLOR`) as the number of the setting; a mode of
`config.yaml` that is not in the list is offered too.

## "… more" is always a link that shows more

When a list is truncated to its configured limit, the "… and n more" tail is a
**link to the next version of the list** (short → more → all) — never dead text.
A count that cannot be clicked tells the user something exists and gives no way
to see it.

- The values table tail calls the **same page** with the next list size
  (`value_list::more_url`): the url var `url_var::DISPLAY_LIST_SIZE` (`dls`,
  human `display_list_size`) names the rows shown, `url_var::DISPLAY_LIST_PAGE`
  (`dlp`, `display_list_page`) the page of a list longer than that size, and the
  tail raises the size to `select: more: entries` and then to all rows
  (`value_list::next_row_limit`). Both vars are `url_var::PAGE_VARS`, so a back
  link returns to the list as the user has expanded it. Only a table whose page is
  not known falls back to the `phrase_values` view of the page phrase
  (`value_list::more_tail`).
- The related-phrases "…" in a page title links to the `word_related` view
  (`phrase_list.php`, `views::WORD_RELATED`) — the same pattern.
- Build the tail text from the message ids (`msg_id::THREE_POINTS`,
  `msg_id::AND_MORE_BEFORE`, `msg_id::MORE`), never from an inline
  `' ... and ' . $n . ' more'` literal, so the text is translated.

Only when no target object is known that could select the full list (e.g. the
unit list, which does not know the page phrase) may the tail stay plain text —
and that is a gap to close by threading the context, not a licence to skip the
link. When adding a new truncated list, pick (or create) the "show all" view
first, then wire the tail to it.

## A table joins its two api answers by the phrase id

A value table is built from two api answers in different languages: `api/phraseList` sends the related phrases with
the column, chart and sort definitions in the language of the page ("potenzieller Verlust"), `api/valueList` and
`api/resultList` send the phrases of the numbers in the default language ("potential loss"). So every comparison of a
phrase of a number with a phrase of the related list uses the phrase id, never the name: the column order is a list of
phrase ids (`phrase_list::column_ids`, `calculator::table_column_ids`), `column_tier` takes the id of the column and
of its units, `column_phrases` is keyed by the id, the rows and the phrase columns are found by `child_ids` and
`row_ids`, and a chart or a sort order names its column by the phrase, whose id selects the column of the model
(`table_model::col_phr_ids`). A comparison within the related list (e.g. the column chain of `definition_order`) may
still use the name, because one answer names every phrase in one language.

A page in another language loads the phrases of the numbers and the sides of their triples once more with one
`api/phraseList` call by their ids, which the backend translates (`value_list::load_lan_phrases`,
`cfg/phrase/phrase_list::translate`); a side names a column whose other side the table header names for every value,
e.g. "loss" of "potential loss" (`value_list::phrase_list_with_sides`). Only the display
uses them: `table_model::shown` gives the phrase of the page language with the id of a phrase of a number for the row
labels, the phrase cells, the column headers and their units, the table header, the csv, the column menu and the
labels of the charts (`table_model::row_name` for a row key). The checks of a phrase of a number by its name in the
default language (the assumed mark, the confidence, the variance bounds, the scaling) keep the phrases of
`api/valueList`. A unit of a column header is named without its qualifier in brackets, e.g. "Billion" for the scaling
"Billion (Skalierung)", because the column names a number (`phrase::name_link_short`); the full name is the tooltip.
A header and a chart title use the `plural` of the word or triple in the language of the page; without one the plural
is guessed for the default language only (`db_object::plural_name`).

## The simple table and its versions in the edit menu

A value table has a simple and a full version, like a list has a short and a
more version. The simple version shows the columns of the major tier only, one
unit per column — the unit that a column definition per unit puts in the
highest tier, e.g. `potential gain in EUR can be major column (system)` and
`potential gain in HTP can be minor column (system)` (`phrase_list::column_tier`),
and among units of the same tier the unit that most numbers of the column have,
so that one bigger number in another unit cannot hide the unit of every other row
(`value_list::split_by_unit`) — and each cell the number without its variance; the
full version shows every tier, every unit and the variance behind each number. A
further unit of a column states the same measure a second way, so it is a minor
column at most (`value_list::column_tier`), and it is shown only if it has a
number in every row of its first unit, e.g. the potential loss of a problem in
trillion EUR, in percent of the GDP and in percent of the happy time points; a
unit that only some rows have, e.g. the potential loss in HTP of global warming
alone, is left to the full version (`value_list::unit_column_complete`).
A scaling is no unit of its own: the numbers of one measure share a column whatever
their scaling, and a number of another scaling is shown in the scaling of most
numbers of the column, e.g. 1'800 billion EUR as 1.8 in the column of the losses in
trillion EUR (`value_list::convert_to_column_scaling`), with the factor of the
preloaded scaling formula e.g. `"one" = "billion" * 1000000000`; a scaling without
such a formula keeps a column of its own, because its numbers cannot be converted.

A version that leaves out a tier shows exactly the columns of its tiers, never a
column of a lower tier, and at most the configured number of columns
(`select: columns: entries` in `config.yaml`, counting the row name column); if
the definitions put more columns into the shown tiers, the last columns of the
lowest tier are left to the full version. So which version shows a column is
decided by its tier in the definitions: e.g. on the start page the main version
shows the reason and its loss, the minor version adds the loss in percent, the
initial effort and the loss reduction, and the reward ratio, a marginal column,
is shown by the full version only. The start page opens with the simple version. The edit
menu of the navbar offers every version (`value_list::columns_menu_items`), so the
reader picks the version directly instead of stepping through them, also from
the full table back to the fewer columns.

The menu sets `url_var::DISPLAY_LIST_COLUMNS` (`dlc`, human
`display_list_columns`). That number says how many tiers of
`triples::SYSTEM_COLUMN_TIER_CODE_IDS` (major, main, minor, marginal) the table leaves
out from the bottom, so it names one entry per tier
(`value_list::COLUMN_TIER_NAMES`): `COLUMN_TIERS_EX_MAIN` (3, "major") →
`COLUMN_TIERS_EX_MINOR` (2, "main") → `COLUMN_TIERS_EX_MARGINAL` (1, "minor")
→ `COLUMN_TIERS_ALL` (0, "all"). The entry is named by the tier alone, because
the menu header says what is selected. Each entry exists twice, once with
`url_var::DISPLAY_LIST_VARIANCE` (`dlv`, `display_list_variance`) off and once on
(`msg_id::TABLE_COLUMNS_WITH_VARIANCE`), so every version of the table is one
click away. Both vars are `url_var::PAGE_VARS` and part of the page cache key,
so every selection is a cached page of its own like the more version of a list.
A page that is not known renders the "…" as plain text, the same gap as for the
list tail.

The value and result lists of the word, triple, value, result and source pages
(`value_list::list`, `list_most_relevant`, `columns_by_phrase`) follow the same
`dlv` switch (`url_var::show_variance`), but default to off: without `dlv=1` the values
tagged `variance low (system)` or `variance high (system)` are left out; with it
each bound is shown behind its centre value in the format of the table cell,
e.g. `-1.04% (-1.25% – -0.87%)`, and the "… and n more" link keeps `dlv=1`. A
bound without a centre value is shown like a value, so that nothing is lost.

A tier also says on which screen a column is shown: the css class of
`value_list::column_style` hides a main column on a small screen
(`styles::COL_MAIN`), a minor column below a wide screen (`COL_MINOR`) and a
marginal column below the widest one (`COL_MARGINAL`).

The reason of a problem is a phrase column like the solution: `column reason`
puts the word `reason` into the main tier and `<reason> is a reason` links a
reason to it, e.g. `climate gas emissions` for global warming. The loss that a
reason causes is a value column of its own, the triple `potential loss of
reason` in the main tier: its values carry the problem, the word `reason`, the
reason and `potential loss`, so `value_list::column_parts` takes them before the
`potential loss` column of the problem instead of merging both numbers into one
cell. The reason is the next main column after the problem and the solution
follows the reason, so both reason columns stand between the loss and the
solution of the problem. The main tier holds only these two columns; every
other defined column below the major tier of the start page is minor or marginal.

A phrase cell names one phrase: if the values of a row name more than one
phrase for the column, e.g. several reasons of global warming, the cell shows
the phrase of the value with the biggest number (`value_list::shown_phrases`),
followed by `, ...`. The `, ...` links to the table page (`views::TABLE`) of the triple
`<column phrase> of <row phrase>` if the definitions name one, e.g. `global
warming reason` with `<reason> is a global warming reason` for each reason,
else to the page of the row phrase (`value_list::phrase_cell`). The `, ...` is
shown too if that triple links more phrases than the one shown, e.g. `global
warming solution` with a second solution whose gain belongs to a reason and is
therefore no number of the row; to count every linked phrase, the start page
loads the children of all these list triples with one api call
(`ui_list::start_page_children`) and adds them only to a copy of the request
cache taken after the column and sort definitions are loaded, because the cache
also fills the phrase selectors of later pages. Every start page problem has such a
`<problem> reason` and `<problem> solution` triple (`problem_main_reasons.json`), each of
which is a `global problem reason` or a `global problem solution`; a problem whose solution
list has only the start page solution, e.g. proprietary software, shows no `, ...` in its
solution cell. The value cells
of the row show only the numbers of the phrase shown, e.g. the gain of the
solution shown and not also the gain of another one, so that no number of a
hidden phrase stands beside the phrase shown. A cell keeps only its most
specific values, the ones that name the most phrases shown: on the solutions
page the row of a solution shows its gain for the reason shown and not also its
gain for the whole problem, so a cell never shows two numbers of one thing.
A confidence value is no number of the cell, so it is exempt: it often names
less than the value it qualifies, e.g. no solution, and stays its tooltip. A
value that names the phrases of two phrase columns, e.g. the gain of the solution of a reason, is about the
first phrase and not about the row, so the row leaves it to the table of that
phrase, e.g. the reasons page, and it changes no column of the table
(`value_list::without_values_of_two_phrase_columns`). A linked phrase that is a
defined column itself, e.g. `potential gain` of the chart triple `potential
gain and potential loss`, names a column and not a row phrase, so it does not count.
A value that names a phrase linked to a column phrase, e.g. the gain of the
solution of the climate gas emissions, which carries `reason` as well, is no
value of the column of `reason` but a value of its own column, e.g. `potential
gain`, with the climate gas emissions in the phrase column `reason`; the column
phrase only says what kind of phrase that is, so it names no row either
(`value_list::without_values_of_children`, `value_list::table_cells`).

The table of such a triple has rows named by the linked phrases, e.g. the
reasons: its phrase has no value of its own, so the table component loads the
values of the linked phrases like the start page (`ui_list::child_values`), and
the phrase that names the rows, e.g. `reason`, heads the row column and is no
phrase column of that table. A defined column built from it, e.g. `potential
loss of reason`, is the column of its other part there, e.g. the major column
`potential loss`, because the row already names the reason
(`value_list::without_row_column`). The table page is a phrase page like the
calculator (`views::PHRASE_MASKS_CODE_IDS`), so it is called with the phrase id,
e.g. `-1631` for the triple `global warming reason`.

A row of the simple table whose numbers are all in a column of the full version
would be empty, e.g. the reward ratio row of a problem, so the ranking of the
start page is built with the `value_rows_only` option of
`value_list::table_by_related_columns`, which drops a row without a number in a
shown column before the row cut, so that such a row uses up none of the shown
rows. A phrase column names a phrase of the row and no number, so a row with
only phrase cells is dropped as well. Every other table keeps such a row, so
the option is a default of the component (`ui_list::start_list`) and not a rule
of the table.

## A table as a chart is another rendering of the same rows

`value_list::table_to_svg` draws the table of `table_by_related_columns` as an
inline svg. Both build the same `table_model` (`value_list::table_model`: the
rows, columns, units and variance before anything is rendered), so a chart never
shows a row or a number that the table does not have, and the parameters of the
chart are the ones of the table. `chart_types` says only how the rows are drawn
(`web/value/table_chart.php`):

- `RANGE_BARS` — one row per table row, the biggest number on top, with a dot
  for the number and a bar for its variance; a log scale is used when
  the numbers differ by more than `table_chart::LOG_RATIO`, so the small
  problems stay visible beside the big ones.
- `SCATTER` — one numbered point per table row placed by two numbers of the
  row, explained by a legend of the phrase column (e.g. the solution) and the
  row phrase.

The plotted columns are named by `$chart_cols` with the phrases that also select
a table column by their id (the column phrase, its header phrase or a part of a
triple column, `table_model::col_phr_ids`), the y axis first; without phrases the
first value columns are plotted. A phrase that selects no column is reported by
its name via `msg_id::CHART_COLUMN_NOT_FOUND` and nothing is drawn, never a chart
of another column. Every row carries the numbers of every value column as its tooltip in
the format of the table cell (`5.5a trillion EUR (2.2 – 13.75)`), so the chart
tells the reader the same as the full table.

Which charts a table offers is data, defined in `solution_prio.json` like the
column tiers: a chart type triple carries the `chart_types` value as its
`code_id` (`range bars` → `range_bars`, `scatter plot` → `scatter`), a chart is
the triple `<chart type> of <column>` (`range bars of potential loss`) or, for
two columns, `<chart type> of <column> and <column>` with the y column first
(`scatter plot of potential gain and initial effort`), and the chart is
assigned to a chart type tier with `<chart> can be <tier>`: the charts of
`triples::SYSTEM_CHART_TYPE_DEFAULT` are shown beside each other when the
reader asks to see the table as a chart, the charts of
`SYSTEM_CHART_TYPE_ALTERNATIVE` can be selected instead (not wired yet).
A table that shows the major columns only, e.g. the initial start page, shows
the charts of `SYSTEM_CHART_TYPE_MAJOR` instead of the default ones, because a
default chart may plot a column that this table does not show: the start page
shows the leverage plot (`leverage plot` → `leverage_plot`) of the potential
gain against the potential loss, one labelled point per problem with the
quadrants of the big and small numbers and the dashed lines of an equal gain
per loss, like `global-problems-top4_scatter.svg`; without a major chart the
default charts are shown. These definitions are in `start_page_charts.json`,
which `files::SYSTEM_DATA_APPENDED_FILES` imports as the last step of the db
setup, so that no pinned database id moves.
`phrase_list::chart_definitions` reads the default charts out of the cached
definitions (`load_chart_definitions`, `CHART_LEVELS` relation levels from the
tier keyword: the tiers and the chart assignments) and
`ui_list::table_with_related_columns` draws them with `table_to_svg` in a
`styles::CHART_ROW` below or instead of the table. The chart triple is the from
side of its assignment and not a list entry, so the frontend reads the chart
type word and the column pair nested in it; the api (`load_linked_sides`) loads
the sides of a nested triple completely, a nested triple with its own sides and
a nested word with its code id, because the triple read names a word without it.

The rows of a table follow the impact unless the url asks for another order:
`url_var::DISPLAY_LIST_ORDER` (`dlo`, human `display_list_order`) names the
phrase id of a column and the condition (`table_orders`), e.g.
`dlo=-128.numeric_desc` for the biggest potential loss first;
`DISPLAY_LIST_ORDER_SUB` (`dlo2`) sorts the rows that the prime order leaves
equal and `DISPLAY_LIST_ORDER_SUB_SUB` (`dlo3`) the rows that both leave equal;
the rows that every order leaves equal keep the impact order. A condition is
`numeric` (the number of the cell), `alpha` (the name of the phrase or the text
of a text value) or `alpha_parent` (the names of the parents within the related
phrases before the name, so the rows are grouped by their parent), each as
`_asc` or `_desc`; a row without a key in the column is last for both
directions. The row column is named by its head phrase, a phrase column by its
phrase and a value column by its phrase. `value_list::row_orders` reads the
url, `table_model::sort_rows` sorts before the rows are cut, so the charts draw
the same order, the three vars are page vars and part of the page cache key, and
an order that names no column of the table or an unknown condition is reported
as the warning `TABLE_ORDER_UNKNOWN`, because the table is still shown with the
impact order. Each column header ends with the `icons::SORT_UP` and
`SORT_DOWN` links (`styles::SORT_ICON`, the shown order `SORT_ACTIVE`) that
`value_list::sort_icons` builds: numeric for a value column, alpha for the row
and a phrase column, and `order_url` moves the orders shown one step down,
so a click on another column keeps the shown order as the sub order.

The default order of a table is data too, defined in `solution_prio.json` like
the charts: a condition word carries the `table_orders` value as its `code_id`
(`numeric descending` → `numeric_desc`), an order is the triple
`<condition> of <column>` (`numeric descending of potential loss`) and is
assigned to the default tier with `<order> can be <tier>`
(`triples::SYSTEM_SORT_ORDER_DEFAULT`); the first default order is the prime
order, the next ones the sub orders. `phrase_list::sort_definitions` reads them
out of the cached definitions (`load_sort_definitions`, `SORT_LEVELS`, added to
the request cache by `ui_list::add_sort_definitions` with the column
definitions) and `value_list::row_orders` uses them only if the url names no
order, so `view.php?m=1` shows the biggest potential loss on top and a url with
an order wins; an order names its column by the phrase, whose id selects the
column (`table_model::col_id_of_phrase`), because the definitions come in the
language of the page. The orders shown are kept in `table_model::orders`, which marks
the active sort icon and seeds the links of the other icons.

The edit menu of the navbar offers the column and form selection of the value
table of the page (`value_list::columns_menu_items`, for a view with a component
of `component_types::TABLE_MENU_TYPES`) with two sub headers
(`styles::MENU_HEADER`, not bold): "columns and values" above the column tier
entries and "as" above the entries `table`, `chart` and `table + chart`
(`table_forms`), which set `url_var::DISPLAY_LIST_AS` (`dla`, human
`display_list_as`), a page var and part of the page cache key like the other
list vars. The tooltip of each entry says what it shows, and the one of a
column entry names the columns of that selection, which the tables of the page
collect while they are created (`table_model::tier_names`,
`data_object::add_tier_names`), because the navbar is created after the views.
Below the sub header "alternative views" (`html_base::view_change_list`,
only if there is one) follow the editor of the view and the views of the shown
object (`sandbox::menu_view_items_ui`): its own view, the views assigned to it, the
views of its parents and then the four default views of its type (default,
detail, range and detail with range, `views::default_versions`). Each view has
the switch icon behind its name except the own view of the object, which already
shows it always; the view that shows the page is grey with the tooltip "this view
has been used to show …" (`view::used_link`). An object without an edit view of its
own e.g. a group sets `HAS_EDIT_VIEW` to false and gets no switch icon in the
edit menu, because the edit view it inherits from
`db_object` is the one of a word; `coding_rule_tests::php_web_switch_edit_view_tests`
reports a page class that forgets it. The edit menu is the only place that offers
the views of the shown object, so the tab box of the page (`ui_list::view_tab_box`)
has no views tab. The tooltip
of "... more" names some cached views that the menu does not offer
(`sandbox::menu_more_names_ui`), and below the sub header "customize" follow
"change this view" and "add view", whose tooltip names the shown object. The sub header
"im- and export" (`msg_id::NAVBAR_IM_EXPORT`) above "export as csv" (`value_list::export_menu_items`,
`view_menu::export_items`) follows, and for an admin "server admin" is the last entry. Shown as a chart only, the table is
replaced by its charts below a `styles::CHART_HEAD` line that keeps the header
of the table centred; the way back to the table is the edit menu.

## The value quality is a mark behind the number, never a phrase before it

A value quality phrase (phrase type `value_quality`, e.g. `assumed`) says how a
number has been found, not what it is about, so it is never named with the
phrases before the number: `sandbox_value::phrase_link_list`,
`value::links_and_measure` and the row names of `value_list` leave it out
(`phrase_list::value_quality_phrases`, `value_list::is_marker`). Instead
`sandbox_value::quality_mark` adds a grey superscript behind the number with a
translated tooltip:

| mark | when                                              | tooltip message                       |
|------|---------------------------------------------------|---------------------------------------|
| `a`  | the value carries `assumed`                       | `msg_id::QUALITY_MARK_ASSUMED`        |
| `-`  | a value names no source (a result never)          | `msg_id::QUALITY_MARK_NO_SOURCE`      |
| `+`  | the value carries `peer reviewed by quality journal` | `msg_id::QUALITY_MARK_PEER_REVIEWED` |

One number shows one mark, checked in this order: an assumed number has no source
on purpose, so its `a` says more than the `-`, and a missing source makes a peer
review claim unverifiable, so the `-` wins over the `+`. A result is calculated by
a formula and has no source to miss (`is_source_missing` is overwritten by the
value only). Every place that shows a number with its phrases calls the mark
right behind the number (`value_edit`, `name_link`, `links_and_measure`), so a
new display of a number reuses one of these instead of formatting the number
itself.

## The numbers of one unit in one column share the unit and the decimals

The numbers of a calculator table column with the same unit are formatted as one
group (`web\helper\number_format`), so that they can be compared at a glance. The
largest number decides, with the target digits of `config.yaml` number format >
digits (default 4; rough 3 for a detail table and for a number in a row label or
sub text, because those are only an indication):

- it has more integer digits than the target and a preloaded formula converts the
  unit to a larger one, e.g. `"kg" = "tonne" * 1000`: the group is shown in the
  larger unit, step by step to the nearest unit, e.g. 113'805 kg as 113.8 t
- it is below one and a formula converts it to a smaller unit in which it keeps
  the target digits: the group is shown in the smaller unit, e.g. 0.123456 t as
  123.5 kg
- the decimals of the group are the target digits minus the integer digits of its
  largest number, never below zero, so 10'482 kg next to 113'805 kg is 10.5 t and
  2'000 kg is 2.0 t

A detail table names the unit in its header, so its columns share the decimals
only. The formulas are the ones linked to the measure units and the scaling words of the system phrases
(`data_object::load_system_formulas`, `system_formulas` of the ui config api), and
the browser recalculation writes a cell with the factor and the decimals of its
group (`ui_list::calculator_cell_format`, `calculator.js`). A percent symbol is a
unit, so it follows the number after a blank, e.g. "49 %".
