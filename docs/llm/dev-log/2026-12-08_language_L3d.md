# German translations of the triples of solution_prio.json (2026-12-08, agent L3d)

Wave 3 of the language plan of `docs/llm/pending.md` (section `## language`, "language agents"), agent L3d.

## Request

- task "language 4" for the triples of `src/main/resources/messages/solution_prio.json`: a `translations` object with
  `de` as the last field of each triple, a German `name` only for a triple with an explicit English `name` and a
  German `description` only where the English triple has one; no `translations` for a triple with neither
- never repeat `<from> <verb> <to>` as an explicit name: no German name where the importer generates it, and none
  where the German name would equal the generated German name of the triple (German from + German verb + German to)
- description from the lead of the German Wikipedia article where a `refs` Wikipedia link has a German article, else
  the English description translated; ß like L2b; the uniqueness rules of L2b; no other change of the file

## Status: done

- changed files: `src/main/resources/messages/solution_prio.json` (only `translations` added to the triples, plus the
  comma on the line before each), this log
- 194 triples (as planned): 115 with an explicit English name (as planned), 107 with an English description, 116 with
  one or both, 78 with neither
- 116 triples translated: 113 German names, 107 German descriptions; 78 triples without explicit name and without
  description get no `translations`, their German name is generated (e.g. `Populismus (globales Problem)`,
  `Bildung ist möglicherweise globales Problem`, `htp ist Symbol für zeitgewichtete Glückspunkte`)
- German name left out, because it equals the generated German name of the triple (description only):
  `EUR per person year` (`EUR pro Personenjahr`) and `potential gain and initial effort` (`potenzieller Gewinn und
  Anfangsaufwand`)
- description only, because the triple has no explicit name: `potential loss` `of` `reason`
- no German name equals its English name, so no triple is skipped for that reason (as `global` of L2b)
- the generated German name follows `triple::generate_name`: `<from> (<to>)` for `is a`, else `<from> <verb> <to>`
  with the German verb names of `translations/de.yaml` (L1d); both forms are checked
- German Wikipedia leads fetched with the en langlinks (`prop=langlinks&lllang=de`) and the de REST summary
  endpoint, with a generic user agent and no project data; four summaries hit the rate limit and were fetched again
  two minutes later

## Decisions to review

- description from the German Wikipedia lead: global warming potential (Treibhauspotential), climate gas
  (Treibhausgas), world population (Weltbevölkerung), artificial intelligence (Künstliche Intelligenz), market share
  (Marktanteil); least squares (Methode der kleinsten Quadrate) with the English residual clause added, because the
  lead says only "Standardverfahren zur Ausgleichungsrechnung"
- lead combined with the English meaning, because the English description is the problem or the solution of the
  concept paper and the article the general concept; the concept paper part first (as in English), then the lead:
  wealth concentration (Vermögensverteilung), market power (Marktmacht), citizen participation (Bürgerbeteiligung),
  proprietary software (Proprietäre Software), reduce climate gas emissions (Klimaschutz), basic income (via the
  redirect Universal basic income: Bedingungsloses Grundeinkommen), free software (Freie Software); Delphi method
  (Delphi-Methode) the other way round, because its lead matches the first part of the English text
- ref without German article, English description translated: ordinary least squares, expected return; climate gas
  emissions: the langlink `Treibhausgasemission` is only a redirect to `Treibhausgas` (the gas, not the emission), so
  translated as well
- ref with a German article but no English description, so no German description: global problem (Liste globaler
  Probleme), global warming (Klimawandel), standard deviation (Standardabweichung (Stochastik))
- `time points` -> `zeitgewichtete Punkte` and `happy time points` -> `zeitgewichtete Glückspunkte`, because
  "Zeitpunkte" means points in time; but the German description of the word `htp` (L2b) says "glückliche Zeitpunkte
  (happy time points)", so the file is not consistent there (only `translations` of triples were allowed to change)
- `peer-reviewed` -> `fachbegutachtet`, because `begutachtet` is the word `reviewed`
- trial: the triples use the usual German term "Studie" (`kontrollierte Studie`, `randomisierte kontrollierte
  Studie`, `doppelblinde randomisierte kontrollierte Studie`), while L2b named the word `trial` "Versuch"
- default: the triples use "Standard-" (`Standard-Diagrammtyp (System)`, `Standard-Sortierreihenfolge (System)`),
  while L2b named the word `default` "Vorgabe" (only to avoid the word `standard`)
- the column levels: `mayor column (system)` -> `wichtige Spalte (System)` (L2b: `mayor` -> wichtig, probably meant
  major), `main` -> `Hauptspalte (System)`, `minor` -> `Nebenspalte (System)`, `marginal` -> `Randspalte (System)`;
  the descriptions say "eine wichtige Spalte" for "a mayor column"
- name patterns kept from English: `column X` -> `Spalte X`, `chart X` -> `Diagramm X` (so `Diagramm
  Streudiagramm ...`), `sort X` -> `Sortierung X`, `(system)` -> `(System)`, `(high prio)` -> `(hohe Prio)`; the
  quoted column names in the descriptions keep the ASCII single quotes ('Problem'); "concept paper section N" ->
  "Konzeptpapier Abschnitt N", "value quality:" -> "Wertqualität:" (as L2b)
- unsure names: `range bars` -> `Bereichsbalken`, `global warming potential` -> `Treibhauspotenzial` (the article
  title spells "Treibhauspotential"; "Potenzial" as the word `potential`), `climate gas` -> `Klimagas` (the usual term
  is Treibhausgas; kept the wording of the file), `least squares` -> `kleinste Quadrate`, `ordinary least squares` ->
  `gewöhnliche kleinste Quadrate`, `5-year` / `15-year` -> `5-jährig` / `15-jährig`, `zukunft.com system` ->
  `zukunft.com-System`, `health can be a global problem` -> `Gesundheit kann ein globales Problem sein`,
  `black-box` -> `Blackbox`, `fluid democracy` -> `fließende Demokratie` (the German debate also says "Liquid
  Democracy" or "flüssige Demokratie"), `gross domestic usage` -> `Bruttoinlandsnutzung`, `loss reduction` ->
  `Verlustreduktion`, `initial effort` -> `Anfangsaufwand`, `reward ratio` -> `Ertragsverhältnis`, `probability range`
  -> `Wahrscheinlichkeitsbereich`, `self-reported` -> `selbstberichtet`, `quality journal` ->
  `Qualitätsfachzeitschrift`, `peer reviewed by quality journal` -> `fachbegutachtet durch
  Qualitätsfachzeitschrift`, `pre-registered` -> `präregistriert`, `numeric descending of potential loss` ->
  `numerisch absteigend nach potenziellem Verlust`, `artificial intelligence` and `free software` lower case
  (`künstliche Intelligenz`, `freie Software`) like the other adjective names of the file
- near the generated name, but kept: `range bars of potential loss` -> `Bereichsbalken des potenziellen Verlusts`
  (generated `Bereichsbalken von potenzieller Verlust`), `scatter plot of potential gain and initial effort` ->
  `Streudiagramm von potenziellem Gewinn und Anfangsaufwand` (generated `... von potenzieller Gewinn und ...`),
  `numeric descending of potential loss` (generated `numerisch absteigend von potenzieller Verlust`): the German
  differs by the case endings, which the generated name cannot build
- uniqueness clashes: none found, so no qualifier was needed

## Checks (read-only python, scripts in the scratchpad)

- json valid, no duplicate key, 194 triples, `translations` the last key of each of the 116 translated triples, only
  `de` with `name` and/or `description` (in this order), no German name without an English explicit name, every
  English description has a German one and vice versa
- the words unchanged against HEAD; the decoded json without all `translations` equals `git show
  HEAD:src/main/resources/messages/solution_prio.json` without all `translations`
- the text diff removes no line except by adding a trailing comma; indentation 6/8/10 like the words of L2b
- no `translations` outside `words` and `triples` (299 in all: 183 words, 116 triples)
- every German triple name differs (also case-insensitive) from its own generated German name (both forms), from the
  German names of the words and triples of the file (explicit or generated), from the English name of any other word
  or triple of the file (explicit or generated), from the generated German name of every other triple, and from the
  names of the words, triples (explicit and generated), verbs and formulas of every other json file in
  `src/main/resources` and the German verb names of `de.yaml`
- the texts use ß (Maßzahl, Maßnahmen, größte); "ss" only where German spells it so (dass, messen, Masse)

## Open points

- five English explicit names already repeat their generated English name, against the import rule: `EUR per person
  year`, `range bars of potential loss`, `potential gain and initial effort`, `scatter plot of potential gain and
  initial effort`, `numeric descending of potential loss`; not changed here (only `translations` allowed); removing
  the English `name` keeps the references, because the importer generates the same name
- the file is read correctly only with the triple translation import of L3b: the json field check
  (`json_validation::field_unknown_hits`) reads the allowed fields from the mapper chain of `triple`
  (`sandbox_link_named`, `sandbox_link`, `sandbox`), so `triples: "translations"` is reported until L3b moves the
  translation mapper from `sandbox_named` up into `sandbox`
- the generated German names follow the German verb texts of L1d, which the developer has still to decide (e.g.
  `can be` "ist möglicherweise", `is a` "ist ein", the Swiss "Masseinheit" of `measure_type`), and the
  ß or ss decision of wave 2 covers these texts as well
- the export baselines of `solution_prio.json` change at the next test run (`AUTO_UPDATE_TEST_FILES`, as gate 2)
