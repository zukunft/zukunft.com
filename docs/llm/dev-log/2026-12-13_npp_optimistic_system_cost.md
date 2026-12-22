# the system cost estimate of the group behind the optimistic preset of the NPP vote (2026-12-13)

the TODO of `docs/todo.md` for the calculator of `npp_ch_vote.json`

## Request

"can this be fixed: 'TODO apply ' estimates for system costs on top of the base prices are ~80 €/MWh for 99%
renewables and ~30 €/MWh for 99% nuclear. That assumes a German cost base in the coming decade. So you might be ~60%
more expensive? That's a system cost gap of ~75 CHF/MWh? Please apply your best estimates here. The renewable scenario
is mostly based on Fraunhofer ISE Technologieoffen with ~2/3 wind and ~1/3 PV (run-off-river is miniscule). The system
cost include overbuild, storage (batteries and synthgas), backup plants (mostly run with synthgas) and a very rough
grid cost estimate. ' to the new_ch_npp calculator configuration'"; then, after the answer that the quote has no
citable source, counts the seasonal shift twice and would turn the default verdict to yes: "the quote has been an input
from the group behind the "Optimistic" scenario, so use this change requests just for this scenario. rise the range of
the system costs up to 200. It should be possible to simulate also extrem scenarios, so in dought the sliders should
have a bigger range."

### What exists already

- the calculator adds to the renewable levelised cost the `system cost` (default 20 CHF per MWh, OECD NEA 2019, slider
  0 to 80) and to the levelised cost of the new plant the `reserve cost` (default 12.4 CHF per MWh, slider 0 to 40);
  the renewable side also pays the shifted winter trade (about 15 CHF per MWh) and is charged the security value
  (40, in the optimistic preset 120 CHF per MWh of the shifted energy)
- the optimistic preset (`ETH low scenario`, button "Optimistic (5'000 CHF/kW)") sets the construction cost, the WACC,
  the construction time, the capacity and the security value; the other three presets reset the security value to the
  default, because a preset sets only its own values (`calculator_json.js` `applyPreset`)
- the case script `src/test/js/npp_ch_vote_sensitivity_cases.js` presses the preset buttons by their label, and
  `system_views_read_tests::run_npp_ch_vote_cases` compares each case with the hand made sample
  (`npp_ch_vote_diff_<case>.md`); a preset sets the property of an input, not its attribute, so the page html of a
  case shows the rows that a preset changes, not the number of its field
- a value id is the key of its phrase group, so a new value moves no id; no new phrase is needed
- the wind share slider ends at 0.5, while the mix of the group is about 2/3 wind

### Decisions of the lead and the developer

- the developer: the estimate is the input of the group behind the optimistic preset and is used only there
- the preset gets the two numbers of the group, converted like the quote (80 and 30 EUR per MWh, times 1.6 for the
  Swiss cost level, times 0.94 CHF per EUR, which gives the 75 CHF per MWh gap of the quote): `system cost` 120 and
  `reserve cost` 45 CHF per MWh, both `assumed` without a source, because the estimate is the group's; the description
  names Fraunhofer ISE "Technologieoffen", on which it leans
- the preset keeps the winter trade and the security value of the group, although the storage and the backup plants of
  the estimate partly overlap them; the descriptions say so and the question goes to the developer
- the three other presets reset both numbers to the calculator defaults, like the security value
- the preset label stays, because the case script presses the button by it; its hint names the system cost
- the developer: the system cost slider ends at 200, and in doubt a slider gets the bigger range, so that extreme
  scenarios can be simulated: the reserve cost slider ends at 100 and the wind share at 1; the principle goes to
  `docs/json_structure.md`, the other sliders whose range a scenario might exceed go to `docs/llm/pending_data.md`
- tests first in `run_npp_ch_vote_cases`: the positive is the optimistic case report against the sample, which the
  developer updates with the numbers of the group (an LLM never changes an existing file of `src/test/resources`); the
  negative is a new case that presses the optimistic preset and then the base case, whose rows must be those of the
  page without a preset, because a missing reset would keep the system cost of the group

## Expected changes

| # | change | files | result |
| --- | --- | --- | --- |
| 1 | the system cost estimate of the group in the optimistic preset | `src/main/resources/messages/use_cases/npp_ch_vote.json` (the values of `ETH low scenario` and the resets of the other presets, `new NPP preset ETH low hint`, the description of the file) | the optimistic preset counts a system cost gap of 75 CHF per MWh, the other presets the defaults |
| 2 | the bigger ranges of the sliders | `npp_ch_vote.json` (`field limit up` of `system cost` 200, `reserve cost` 100, `wind share` 1), `docs/json_structure.md`, `docs/llm/pending_data.md` | extreme scenarios can be set; the principle is written down and the other candidates are named |
| 3 | the tests (written first) and the TODO | `src/test/js/npp_ch_vote_sensitivity_cases.js` (new case), `src/test/php/unit_read/system_views_read_tests.php` (`run_npp_ch_vote_cases`), `docs/todo.md` | a preset after the optimistic one resets the system cost; the TODO is done |

## Changes that the expected changes might cause

| file | old | new | reason |
| --- | --- | --- | --- |
| `src/test/resources/web/html/use_cases/npp_ch_vote_diff_optimistic.md` | no difference | the rows that the system cost and the reserve cost change, until the developer has given the sample the numbers of the group | the sample calculates the optimistic case with its own presets |
| `src/test/resources/web/html/use_cases/npp_ch_vote.html`, `npp_ch_vote_js.html`, `npp_ch_vote_editor.html` and the editor report | the old presets and limits | the new values in the json data of the page | regenerated by the next run |
| the calc-validation chain, the default page, the cases base, recent and pessimistic | — | unchanged | the defaults stay; the optimistic preset still says yes |

## Unexpected changes

| file | old | new | reason |
| --- | --- | --- | --- |

### Lessons learned
