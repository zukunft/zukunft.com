# the cost of the renewable alternative calculated with the BFE WACC on the NPP vote page

## Request

"do the next task of the NPP renewable cost feedback and remove the parts done from pending.md"
(`docs/llm/pending.md`, "NPP vote: the feedback of an energy expert (2026-12-01)", point 1: the WACC of the renewable
alternative fits the mix of the calculation, by the calculatory interest rate of the BFE; the task: per technology the
investment cost, the full-load hours, the lifetime and the operating cost as assumptions, the renewable WACC as the
production weighted BFE mix in real terms, and the formulas of the annuity, the levelised cost per technology and the
weighted mix). The second part of the request removes the parts done of the feedback from `pending.md`.

Decisions of the developer:
1. (2026-12-02, in `pending.md`) the WACC stays real; the nominal BFE rates are converted with an inflation assumption
   of their own
2. (2026-12-02) one step: the calculated cost replaces the input of 80 CHF/MWh, also if the verdict, the break-even and
   the case reports change
3. (2026-12-02) the weights of the mix: large vs small rooftop PV by the BFE solar statistics, PV vs wind by the
   midpoints of the ETH production 2050 that the json already has

The numbers, read in the sources before the first edit:
- PSI 2019 (Bauer C. (ed.) et al., Potenziale, Kosten und Umweltauswirkungen von Stromproduktionsanlagen, update of
  September 2019 for the BFE), data sheet PV, year 2050: system capital cost 30 kW 774-1'107 CHF/kW (midpoint 940),
  100 kW 534-814 (midpoint 674), lifetime of the modules 35 a, Swiss average yield 1'013 kWh/kW a year (capacity factor
  11.6 %); table 10.2: operation and maintenance 3 Rp/kWh up to 100 kW and 2 Rp/kWh above; section 9.3.1.2: wind parks
  from 2030 with 1'730 CHF/kW and 4 Rp/kWh operation and maintenance; data sheet wind: Swiss capacity factor 0.21;
  the study discounts with 5 % for all technologies
- BFE, Statistik Sonnenenergie, Referenzjahr 2025 (9 July 2026, T. Hostettler): of the 1'332.9 MW of grid-connected PV
  installed in 2025, 536.2 MW are plants of 100 to 1'000 kW and 136.4 MW above 1'000 kW, so 50 % (672.6 MW) are above
  100 kW
- BFE, WACC - Kalkulatorischer Zinssatz, and the UVEK media release of 2 March 2026: the nominal WACC 2026 of the
  investment contributions is 3.75 % for PV in general, 4.28 % for large PV (Art. 71a EnG, the alpine plants, so not
  used for rooftop PV) and 4.45 % for wind
- the ETH production 2050 already in the json: PV 36-43 TWh, wind 0.3-8.6 TWh, so the midpoints give wind a share of
  4.45 / 43.95 = 10 %
- no source of the lifetime of a Swiss wind turbine was found in these studies; 20 years is an assumption

The calculation with these numbers (scratchpad script, no db; the same script with the old 80 gives every stored result
of the calc-validation exactly):
- renewable WACC: 3.75 % nominal is 2.72 % real and 4.45 % is 3.42 % real with an inflation of 1 %; the mix 90 % PV and
  10 % wind gives 2.79 %, rounded to 2.8 %
- levelised cost: small rooftop PV 71.8, large rooftop PV 50.0, onshore wind 102.0, the mix 65.0 CHF/MWh instead of 80
- so with the defaults: alternative cost 85.0 instead of 100, average cost +0.43 instead of +0.19 Rp/kWh, verdict 1.71
  (no) instead of 0.76 (undecided), break-even 5'674 instead of 7'435 CHF/kW; of the presets the optimistic one moves
  from yes (-1.41) to undecided (-0.46), the others stay no

Found before the first edit:
1. no triple of the json refers to a triple that the file defines later, so the old field of the renewable cost is not
   renamed in place but deleted, and the new fields are added at the end of their blocks behind the reserve cost; this
   moves the ids of the later objects, so a re-pin run is needed
2. every input of a formula of the page is a field, so the 13 new inputs are fields of the assumptions
3. a triple e.g. `renewable winter share` next to the word `winter share` is a phrase of its own, so the new triples
   e.g. `PV lifetime` do not mix with the lifetime of the plant

### Expected changes

| file | old | new | reason |
|---|---|---|---|
| `src/main/resources/messages/use_cases/npp_ch_vote.json` | the input field `renewable levelised cost` of 80 CHF/MWh (input, label, hint, slider, order, tag, field, value and limits) | the field `renewable WACC` of 2.8 % and twelve fields of the technologies (construction cost, operating cost of small PV, large PV and wind; capacity factor and lifetime of PV and wind; share of large PV and of wind), the formulas of the levelised cost of the three technologies and of the mix `renewable levelised cost`, the sources PSI 2019, BFE solar statistics 2025 and BFE WACC 2026, and the new results of the calc-validation | point 1 of the feedback with the decisions |
| `src/test/resources/web/html/use_cases/npp_ch_vote_sample.html` (the field `n-alt`, the inputs of the script and its calculation, the source list) | the field of 80 CHF/MWh and `r.alt_cost = inp.alt + inp.sys` | the thirteen fields behind the reserve cost, the levelised cost of the technologies and their mix in the script, the three sources | the sample follows the json, so that the case reports stay at 0 |
| the expected texts of the NPP page in the tests: `src/test/php/unit_read/system_views_read_tests.php` (`NPP_BREAK_EVEN_TEXT`, `NPP_SENSITIVITY_INPUT_CELL`, `NPP_SENSITIVITY_OTHER_CELL`) and `src/test/php/unit_ui/use_case_ui_tests.php` (`SHOWN_VERDICT`) | 7'435 CHF/kW, '114 (+0.19)', '66 (-0.58)', the verdict "Undecided on cost - decide on the other arguments" | 5'674 CHF/kW, '114 (+0.43)', '66 (-0.34)', the verdict "No - under your assumptions a new plant raises the cost" | the lower alternative cost moves the break-even, the cost differences of the sensitivity table and the verdict of the defaults that the preview of the editor shows |

### Changes that the expected changes might cause

| file | old | new | why a change is expected |
|---|---|---|---|
| `npp_ch_vote.html`, `npp_ch_vote_js.html`, `npp_ch_vote_editor.html`, `npp_ch_vote_editor.pdf` and the four preset pages of the pdf | the field of 80, the verdict undecided, the alternative cost 100.0 | the thirteen fields, the verdict no, the alternative cost 85.0, the sensitivity table with the higher cost differences and more red cells, three more sources | the json change |
| the `list.csv` files of words, triples, values, formulas, formula links, results, groups, sources and refs, `type_lists.json`, `ui_config.json`, the api fixtures of the calculator editor and the snapshots with a source or phrase dropdown | — | the moved ids of all objects after the deleted and the added ones: a re-pin run (`test/reset_db.php`, `test/test_re_pin.php`) before `test/test_part.php` | the deleted field and the new objects |
| the number fields of a share e.g. the renewable WACC 0.028 shown as 2.8 % | — | if the field shows a rounding remainder of the multiplication by 100 e.g. 2.8000000000000003, the field needs a rounding of the shown number | the first percent field with a decimal |

### Unexpected changes

| file | old | new | reason |
|---|---|---|---|
| `src/test/php/unit_read/system_views_read_tests.php` (`NPP_BREAK_EVEN_TEXT`, `run_npp_sensitivity`) | the check of "The break-even construction cost is 5'674 CHF/kW." in the verdict before and after the cells | `NPP_VERDICT_TEXT` "The average electricity cost rises by 0.43 Rp/kWh" in the verdict before and after the cells | the first test run (2026-12-02, started 08:53) failed both checks: the break-even sentence is only part of the text of the undecided verdict, and the new default verdict is no, whose text fills the average cost change instead |
| `src/test/php/utils/test_base.php` (`assert_typed`, new `binary_compare_text`) and the call in `system_views_read_tests::run_npp_ch_vote_pdf` | a pdf compared by `assert_file` without a file type, so a mismatch runs the char diff of `library::str_diff` | the pdf passed with `test_files::PDF` and compared as a whole: the same bytes or the sizes and the first differing byte with a short excerpt of both | the same test run hung for more than an hour in the diff of the editor pdf: per char of the expected pdf that the new one lacks, the diff searches the rest of the about 950 KB (in the scratchpad 14 s for one changed cell, 321 s for 100 removed pieces), and the new fields change thousands of chars on all pages; the details of a changed pdf are shown by `git diff` as text |
| `src/main/resources/messages/use_cases/npp_ch_vote.json` (the `description` of the file) | "... which the BAK study does not count, so its default average cost difference is +0.19 Rp per kWh, still undecided." | the page also calculates the renewable cost from the PSI 2019 cost of small and large rooftop PV and onshore wind with the real BFE WACC and the BFE mix (65.0 instead of the 80 CHF per MWh of the BAK chain), so its default average cost difference is +0.43 Rp per kWh: no | nit 1 of the review after the run: the description of the file still named the default of the input of 80 CHF/MWh; it is not shown on a page or in the pdf, so no snapshot changes |
| `index.html`, `company_sheet`, `portfolio_split` (the links to the pinned views written by the test run) | the triple ids -4660 (portfolio split) and -5389 (company sheet) | -4747 and -5476 | the 87 triples more of this change (the 94 new ones minus the 7 of the deleted field) moved the ids of all triples of a later import; the second table named the `list.csv` files, the fixtures and the snapshots with a dropdown, but not the pinned links; the links of the PV and the NPP page (-3811, -4067) are before the change and stay |

The re-pin that the second table asked for was not needed again: no pinned const of the test code lies in the moved
ranges of the triples and of the words (the four new formula words), so the run changed only the generated files
(commit cdd90efa9).

Lessons (continued):
3. a moved triple id also shows in the links to the pinned views of `config.yaml` that the test run writes to the root
   files; the next log with new triples names them in the second table
4. like in `docs/llm/dev-log/2026-12-01_npp_wacc_options.md`: before asking for a re-pin, check whether a const pins an id
   of the moved range

Lessons:
1. a check of a text that a verdict shows must be checked against the verdict state of the new defaults: when a change flips the verdict, the texts of the old state disappear from the page
2. a test resource that is not text needs a compare that does not depend on the size of the change; the char diff is only fast for small changes
