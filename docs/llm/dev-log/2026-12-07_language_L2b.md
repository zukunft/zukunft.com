# German translations of the words of solution_prio.json (2026-12-07, agent L2b)

Wave 2 of the language plan of `docs/llm/pending.md` (section `## language`, "language agents"), agent L2b.

## Request

- task "language 4" for the 186 words of `src/main/resources/messages/solution_prio.json`: a `translations` object
  with `de` (`name`, `plural` only where the English word has one, `description`) as the last field of each word
- description from the lead of the German Wikipedia article where a `refs` Wikipedia link has a German article, else
  the English description translated; no English description, no German description
- no translations for the triples (wave 3, L3d) or any other list; no other change of the file

## Status: done

- changed files: `src/main/resources/messages/solution_prio.json` (only `translations` added, plus the comma on the
  line before each), this log
- 183 of 186 words translated, 3 skipped: `global`, `marginal`, `m` (German name equal to the English one and no
  description)
- no English word has a `plural`, so no German plural was added
- German Wikipedia leads fetched with the en langlinks and the de REST summary endpoint

## Decisions to review

- no English description, so no German description although a Wikipedia ref exists: `problem` (Problem),
  `human` (Mensch); `global` skipped for the same reason
- description based on the German Wikipedia lead: probability, return (article Rentabilität), climate, warm (article
  Wärme), gas, populism, decisions (article Entscheidungsverfahren), intelligence, health, research, poverty, taxes,
  education (article Ausbildung), pension (article Ruhegehalt, generalised), DALY (Krankheitsbereinigte Lebensjahre),
  population (article Population (Anthropologie), combined with the English meaning), disinformation, wealth
  (article Reichtum, combined with the English net worth meaning), market, information, citizen (article
  Staatsbürgerschaft), software, income, tax, democracy, cost
- ref without German article (English description translated): priority, deviation, potential, right, left,
  regulation; loss links to a German disambiguation page, so translated as well
- uniqueness clashes resolved: `trillion` -> `Billion (Skalierung)` (plain `Billion` equals the English word
  `billion` case-insensitively); `pre` -> `vorab` (`vor` is `before`); `trial` -> `Versuch` (`Studie` is `study`);
  `default` -> `Vorgabe` (not `Standard`, which is `standard`); `bn` keeps `bn` (`Mrd` is `b`)
- unsure names: `mayor` -> `wichtig` (probably meant major), `score` -> `Punktwert`, `power` -> `Leistung` (the
  description is the physical power, the file uses it for market power), `gain` -> `Gewinn`, `solution` -> `Lösung`
  (the English description is the chemical solution), `AI` -> `KI`, `GDP` -> `BIP`, `b` -> `Mrd`, `mio` -> `Mio`,
  `peer` -> `Fachkollege`, `preprint` -> `Vorabdruck`, `plot` -> `Plot`, `scatter` -> `Streuung`, `reward` ->
  `Ertrag`, `prime` -> `erstrangig`, `main` -> `hauptsächlich`, `fluid` -> `fließend`, `biased` -> `einseitig`,
  `wealth` -> `Vermögen`, `education` -> `Bildung`, `pension` -> `Rente`, `reason` -> `Ursache`

## Checks (read-only python, scripts in the scratchpad)

- json valid, no duplicate key, 186 words, `translations` the last key of each translated word, only `de` with
  `name`/`description`, every English description has a German one and vice versa
- the decoded json without the `translations` equals `git show HEAD:...solution_prio.json`
- the text diff removes no line except by adding a trailing comma; indentation 6/8/10 like the file
- no `translations` outside `words`
- German names unique (also case-insensitive); no German name equals the English name of a different word or
  triple (explicit or generated name) of the file, nor of a word, triple, verb or formula of another resource file

## Open points

- none for this task; the triples follow in wave 3 (L3d)
