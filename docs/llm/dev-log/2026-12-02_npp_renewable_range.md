# the range of the renewable cost on the NPP vote page

## Request

"do the task 1 of the NPP renewable cost feedback" (`docs/llm/pending.md`, "NPP vote: the feedback of an energy
expert (2026-12-01)", point 3: the PV range spans everything from ground-mounted to the smallest roof, but the larger
plants deliver most of the production, so lower the maximum cost a bit or at least the default; task 1: the default
as the production weighted mean of the BAK ranges, the tag and the slider maximum lowered, the hint names the
weighting).

Found before the first edit: a production weighted mean of the BAK ranges cannot lower the default of 80 CHF/MWh,
because the midpoints are large rooftop PV 85, small rooftop PV 95 and wind 80, so every weighting gives 80 to 95; the
80 is that low because the German PV cost of Fraunhofer (41 to 50) is part of it. The tag "measured 60-130" is the
BAK range of small rooftop PV only.

Decisions of the developer (2026-12-02):
1. the default stays 80, which is already at the low end of every weighting of the BAK ranges
2. the tag shows the BAK range of large rooftop PV 50-120, which also covers wind 60-100, and the slider maximum goes
   from 200 to 150, still above the 130 of small rooftop PV; the hint lists large PV, small PV and wind and says that
   the larger plants give most of the production

So open decision 2 of `pending.md` (the weights of the mix) is no longer needed for this task.

Superseded before its test run (2026-12-02): the next task of the feedback, `docs/llm/dev-log/2026-12-02_npp_renewable_cost_model.md`,
replaces the input of the renewable cost by its calculation and so deletes the field with the tag, the hint and the
slider maximum of this change, so of its json and sample changes nothing stays.

### Expected changes

| file | old | new | reason |
|---|---|---|---|
| `src/main/resources/messages/use_cases/npp_ch_vote.json` (`new NPP input alternative cost hint`, `new NPP input alternative cost tag`, the value `renewable levelised cost` `field limit up`) | hint "rooftop PV 50-130, wind 60-100 CHF/MWh [BAK]; Fraunhofer ...", tag "measured 60-130", limit up 200 | hint "large rooftop PV 50-120, small rooftop PV 60-130, wind 60-100 CHF/MWh; the larger plants give most of the production, so the default leans to their range [BAK]; Fraunhofer ...", tag "measured 50-120", limit up 150 | point 3 of the feedback with the decisions |
| `src/test/resources/web/html/use_cases/npp_ch_vote_sample.html` (the field `n-alt`) | the same old texts, `max="200"` on the slider and the number | the same new texts, `max="150"` | the sample follows the json, so that the case reports stay at 0 |
| `docs/llm/pending.md` (the section of the feedback) | task 1 open | task 1 done with this log | the task done |

### Changes that the expected changes might cause

| file | old | new | why a change is expected |
|---|---|---|---|
| `npp_ch_vote.html`, `npp_ch_vote_js.html`, `npp_ch_vote_editor.html`, `npp_ch_vote_editor.pdf` | the old hint and tag, `max="200"` of the field | the new hint and tag, `max="150"` | the json change |
| `src/test/resources/unit/triple/list.csv`, `src/test/resources/unit/value/list.csv` | the old hint, tag and limit | the new ones, with the same ids | the texts and the number change in place, so no id moves and no re-pin is needed |
| the results, the verdict, `NPP_BREAK_EVEN_TEXT`, the sensitivity table and the case reports | — | unchanged, because the default 80 stays | only the texts and the maximum of the field change |

### Unexpected changes

| file | old | new | reason |
|---|---|---|---|
