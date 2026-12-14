# pending data - findings of the review of src/main/resources/messages

The findings of a review of the import json files in `src/main/resources/messages/`, worked like `pending.md`: a `###`
task is one commit that ends with one error free `test/test.php`.
- **error**: wrong data or a broken rule of the "Domain & import rules" of `docs/llm/coding.md`
- **warning**: an inconsistency
- **info**: a suggestion

Each finding is confirmed against the file before it is fixed, and a fix that adds or removes an object names the id
shift (`docs/llm/json_structure.md`). A "home file" below follows the rule of `coding.md`, which is not the real import
order (see cross-file), so the home of a phrase is confirmed by the import order before its fix.

## system and base files

### units.json

- [warning] the 22 named derived units (hertz … katal) have no `is a` link to `named SI derived unit`, while every base
  unit has its `is a` `SI base unit` triple
- [warning] `scale km to metre` is assigned to `kilometre`, but its input is `km`; the conversions mix symbols and names
  (kWh / kilowatt hour, kg / kilogram, m3 / cubic metre), so the result `kilowatt hour` of `scale Wh to kWh` never feeds
  the input `kWh` of `scale kWh to joule` → one phrase per unit
- [warning] `s (unit symbol)`, `metre per second`, `second squared` / `cubed`, `cubic metre per second`, `radian per
  second`, `hertz per second` and `J⋅s` link the ambiguous `second` instead of `second (time)`, which the formulas use
- [warning] all 12 values carry `"share": "public"` → omit it
- [warning] `metre per second`, `speed of light`, `radian per second`, `hertz per second` and `year of definition` set a
  `name` equal to the generated name → drop the names
- [warning] home descriptions in another sense: `international` (Internationalism), `derived` (phylogenetic
  apomorphy), `frequency` (frequency standard), `luminous` (astronomical luminosity) → generic descriptions
- [warning] names not lower case: `Weber` (the unit is weber), `Caesium`, `Physical constant`; `celsius` → `degree
  Celsius`
- [warning] the word `2019` is described as "reference year for the emission baseline", but here it is the year of the
  SI redefinition → a neutral description
- [info] `π (unit symbol)` and `𝑒 (unit symbol)` are no unit symbols → `(math symbol)`
- [info] the source `The On-Line Encyclopedia of Integer Sequences` is used by no value; the source `mathematical
  constant` has the name of a triple → merge it into `by definition`
- [info] text copied from Wikipedia with citation marks `[1][2]` (steradian, henry, volumetric, Planck constant) and lost
  superscripts (`10−34 … kg⋅m2⋅s−1` of kilogram, `6.02214076×1023` of the Avogadro constant); `petawatt` has no `PW`

### time_definition.json

- [warning] the word `Now` is upper case and no proper noun → `now`, and the expressions of this / next / prior

### solution_prio.json

- [warning] the 36 results with notes like "2.2 * 0.04 / 15.0" may still use the old loss reductions → compare them with
  the calc-validation of the problem files
- [warning] the 36 results cover only 12 problems: `global warming` (rank 3 of the view-validation, reward ratio ≈ 0.53)
  has no reward ratio results → add its 3 rows
- [warning] the description of the component `table problem ranking by potential loss` is outdated: it says only the
  first five rows link to `global problem`, but all 13 problems do and the column triples exist
- [warning] `column potential loss` / `column potential gain` describe the loss as a share of the world GDP or of the
  global happy time points, but the losses are in trillion EUR per year
- [warning] the `view-validation` result holds a review memo (range factor rationale, "health and poverty are swapped"
  of replaced htp values, "populism at the top" while global warming has the highest ratio) → only the rendered output
- [warning] `expected return` has a climate only description ("Unit: Gt CO2-eq per year") on a general phrase
- [warning] the word `2024` has no `"type": "time"` like the years of `units.json`
- [warning] values use loose words where the file defines the triple: [global, human, population] instead of `world
  population` (and no 2030, although the description says "projected for 2030"), [GDP, decline] instead of `GDP
  decline`
- [warning] `taxes` and `tax` both carry the ref Tax → one word with a plural
- [warning] `mayor` is a typo for major (`mayor column (system)`, `mayor chart type (system)`; see cross-file)
- [info] typo "effizient" in the file description; `mio` has the type scaling, `m`, `b`, `bn` and `tn` none

### base_phrases.json

- [warning] `global` "here more a something that effects all people on earth (wikipedia does not really match)" (ref
  Globalization) and `global problem` "here more a personal issue" contradict each other → clean descriptions
- [warning] `colour mode` uses the placeholder verb `not set` → a real verb
- [info] typo "prefered" in `Zurich`, which names "City of Zurich / Canton of Zurich" while the triples are `Zurich
  (city)` / `Zurich (canton)`; `point` here, `points` in `solution_prio.json`

### system_views.json

- [warning] the views `System log`, `Phrase (default)` and `Term (default)` have no component → the title and `system
  body not yet available` like the other placeholder views
- [warning] wrong descriptions: `Change source` "Rename a triple…", `Change view relation` "between a component and a
  view", `Admin delete user` "a new user", `system body process list` "show all progress of one progress", `show field
  language symbol` / `admin form field language symbol` describe the language name
- [info] typos "prase names", "to be move to", "on on page", "Change a the details", "Change then link", "show to the
  view name" (components 331-334), "Show a overview"
- [info] `system form title paste table` has the type `system_title` and describes a "drop table to db page"; pairs of
  components with the same type: `triples that use a verb` / `verb triples`, `value list of triple` / `values by
  triple`, `value list of source` / `source values`; mixed view name casing: `about`, `User Settings`, `Error Log`,
  `Verb List` vs `Word list`

### base_views.json

- [info] the views Science, Historic, Biological, Education, Touristic, Graph and Simple have no component; garbled
  descriptions of `Ranking` ("where a better could be selected", "that are a this phrase", "most fastest"); the
  component `phrase` repeats `Word` (both phrase_name, no code_id)

### calculator_keywords.json, editor_views.json, process_catch_views.json

- [warning] 14 keywords are still marked "PROPOSED NEW ELEMENT" although the code reads them: repeat, file import,
  download, copy, page independent, preset, tag, more, argument, verdict, scale, difference, cell, sensitivity (only
  `calculator slider` is just mapped) → drop the marker; `pending_prio_2.md` l.774 says the same and is outdated
- [warning] `calculator colour` is the only keyword without a code_id; the code reads it by name
  (`triples::CALCULATOR_COLOUR`) → `system_calculator_colour`
- [warning] the component `geolocator place of user` of `process_catch_views.json` is linked to no view; only
  `import_tests.php` l.415 reads it → link it to a page or mark it as test only
- [info] the component `system title calculation editor` of `editor_views.json` is linked by no view (the `Calculator
  editor` view uses `calculator editor`); `title layout (system)` has the code_id `system_title`, the code id of a
  component type → `system_table_title`

### refs.json, ip_blacklist.json, start_page_charts.json, sources.json

- [warning] the refs of `refs.json` point to `Zurich (city)` / `Zurich (canton)`, which the file does not declare, and
  repeat the Q72 / Q11943 refs of `base_phrases.json` → re-declare the triples or drop the duplicates
- [warning] 66.249.64.95 of `ip_blacklist.json` is in the Googlebot range 66.249.64.64/27, so blocking it stops the
  Google indexing, and the reason "too much damage" is vague → remove it or rate limit it
- [info] the word `leverage` of `start_page_charts.json` has no description; `The International System of Units` of
  `sources.json` describes the BIPM, not the SI Brochure of its url

## domain knowledge files

### math.json

- [warning] 26 of the 28 `kind of` triples put the modifier first (`simple` kind of `interest`), against
  `{head kind of qualifier}` of `json_structure.md` (see cross-file)
- [warning] `fundamental theorem of calculus` = `fundamental` kind of `theorem` loses "of calculus" → `{fundamental
  theorem} of calculus`
- [warning] `point` (home `base_phrases.json`) carries the Point_(geometry) refs and is used as a geometric point →
  `must be one of` qualifiers
- [warning] the bare word `sector` (home `companies.json`: economic sector) gets the Circular_sector refs and `sector
  area` links to it, although `sector (geometry)` exists → link `sector (geometry)`, drop the refs of the bare word
- [warning] `compound` means compounding here and the chemical compound in `chemistry.json` → `must be one of`
  qualifiers, or build `continuous compounding` on `compound interest`
- [warning] `probability`, `score`, `statistics`, `ratio`, `double`, `standard deviation` and `percent change` are
  re-declared with description and refs, although their home is an earlier file → re-declare them name-only
- [warning] `definition of standard deviation` `"sigma" = sqrt("sigma"^2)` is circular → `sqrt("variance")`;
  `definition of variance` uses `"mean"`, `definition of z score` `"mu"` for the same mean
- [warning] `cube of sum` is assigned to `perfect square` → `binomial theorem` (or a `perfect cube`)
- [warning] `pyramid volume` and `prism volume` use `"area"` for the base area, all other shape formulas for the own
  area; `prism` has two volume formulas → a `base area` triple
- [info] `τ (unit symbol)`: tau is no unit → `τ (symbol)`; `financial mathematics` has its ref in the description;
  `golden ratio` has no ref (Q41690)
- [info] `intercept` is described as a regression intercept but `is part of` geometry; `arithmetic` `is part of`
  `algebra` is wrong; `definition of quadratic formula` gives only the + root

### physics.json

- [warning] 20 of 21 `kind of` triples put the modifier first (see cross-file)
- [warning] the home descriptions of `field` ("magnetic field strength of the MRI scanner", MRI ref) and `phase` ("one
  distinguishable segment of a procedure") come from the MRI data → physics descriptions here, qualifier triples for the
  MRI meanings
- [warning] `kB`, `NA`, `c` and `h` are typed `constant` but have no value and no `is symbol for` triple to the
  constants of `units.json`, so the formulas that use them have no input → add the symbol triples
- [warning] the 8 constant values have no unit phrase; `g` 9.80665 duplicates `standard gravity` of `engineering.json`
  with the same description and nothing links the two
- [warning] `ideal gas law` = `ideal` kind of `gas` adds "law" by its name → `{ideal gas} … law`
- [warning] formulas assigned to their own result: `speed of light from permittivity and permeability`, `reduced Planck
  constant`, both torque formulas, both pressure formulas, `resistance from resistivity`, `definition of capacitance`,
  `parallel plate capacitance` → assign the inputs
- [warning] 44 triples set a `name` equal to the generated name (e.g. "angular momentum is part of mechanics") → drop
  the names
- [warning] `definition of newton` / `pascal` / `watt` / `coulomb` use the ambiguous `"second"` → `second (time)`
- [warning] `Bohr radius energy levels` computes the energy levels, not the radius, and gives `E` in eV while every
  other `E` is in joule → rename it and name the eV unit; `Heisenberg uncertainty energy time` uses `"E"` for `"ΔE"`
- [info] CODATA 2022 changed ε0 = 8.8541878188e-12, μ0 = 1.25663706127e-6, ke = 8.9875517862e9; the source says
  "truncated to ten significant digits", but these have 11-12 digits
- [info] `deBroglie` joins two words by case → `de Broglie`; `Planck` has no refs; Wien's constant 2.898E-3 is a literal
  in the expression → a value (CODATA 2.897771955e-3 m·K)
- [info] the case twins `Newton` / `newton`, `Coulomb` / `coulomb`, `Ampère` / `ampere` rely on a case sensitive name
  lookup → confirm it

### chemistry.json

- [warning] `standard molar volume` 0.02241396954 is described as "at standard temperature and pressure, about 22.4 litre
  per mole", but IUPAC STP (100 kPa) gives 22.711 L/mol; the number is for 101.325 kPa and in m³/mol → name the
  conditions and the unit
- [warning] `molar mass`, `molarity` and `molality` use the unit `"mole"` as the amount of substance (`physics.json`
  uses `"n"`) → an `amount of substance` phrase
- [warning] `Faraday's law of electrolysis` is the name of the triple `Faraday's law` `is part of` `electrochemistry`, so
  the name does not describe its link → a triple of its own
- [warning] `cell` (home: biological cell) is used for `cell potential`, `group` (home `base_phrases.json`: "the social
  source of external information") for `functional group` → `must be one of` qualifiers
- [warning] the values `Faraday constant` and `standard molar volume` have no unit phrase (C/mol, m³/mol)

### engineering.json

- [warning] formulas assigned to their own result: `definition of mechanical stress`, `definition of Young's modulus`,
  `definition of the factor of safety`, `definition of the Reynolds number` → assign the inputs
- [warning] `tensile strength` and `ultimate strength` share the description and the ref (Q76005) → merge them or make
  `tensile strength` the yield strength
- [warning] the possessive words `Young's` and `Poisson's` → the words `Young` / `Poisson` with `name of` triples like
  `physics.json`
- [warning] `energy stored in a capacitor` repeats the physics formula `energy stored in capacitor`; the values
  `standard gravity` and `standard atmosphere` have no unit phrase
- [info] the refs of `materials engineering` point to Materials_science (Q228736)

### accounting.json

- [warning] `earnings before interest and taxes` = `earnings` kind of `interest and taxes` says the opposite of "before"
  → model "before" explicitly or a word `EBIT`
- [warning] `accrual` describes the accumulation of interest, `accumulated depreciation` the depreciation itself,
  `salvage value` and `petty cash` ("proxy.") are garbled → rewrite them
- [warning] about 60 triple descriptions end with "see Wikipedia: X (Qnnn)" instead of `refs` → move them into `refs`
- [warning] 90 triples set a `name` equal to the generated name → drop the names
- [warning] the value `commercial year` = 360 has no unit phrase (day)
- [info] typo "to to" in `overhead`; uninformative descriptions of `solvency` and `bookkeeping`

### biology.json

- [warning] `definition of body mass index` uses the physics words `mass` and `height`, although the file defines the
  triple `body mass` → use `body mass` and declare a height phrase
- [warning] `definition of net primary production` subtracts `cellular respiration`, the generic process; NPP = GPP
  minus the autotrophic respiration → add an `autotrophic respiration` triple as the operand
- [warning] the word `population` is described and referenced as human population, but biology uses it in the
  ecological sense (any species) → qualifier e.g. `population (biology)`
- [warning] the word `nucleus` has its home in `physics.json` (atomic nucleus), but `cell nucleus` is built on it →
  qualifier triples `nucleus (atom)` / `nucleus (cell)`
- [warning] `birth rate`, `death rate`, `population growth rate` and `magnification`, `image size`, `object size` are
  `is part of` `physiology` → move them to ecology resp. cell biology / microscopy
- [warning] `microorganism` "such as a bacterium or virus": viruses are usually not counted as microorganisms → "such as
  a bacterium, archaeon, fungus or protist"
- [info] the ref of `mitosis` (Q14763008) is the Wikidata item "mitotic cell cycle" → use the mitosis item
- [info] `Hardy-Weinberg genotype frequencies` is assigned to `genotype frequency`, which it yields → assign the allele
  frequencies
- [info] the source text of the Wunderlich body temperature says that later studies find about 36.6 °C → a second value
  with a reason phrase (e.g. Mackowiak et al. 1992, JAMA 268:1578, mean 36.8 °C oral, `json_values.md`)

### economics.json

- [warning] `equation of exchange` uses `price` (one good) as the P of MV = PY, which is the price level → a `price
  level` phrase, or `"money supply" * "velocity of money" = "gross domestic product"` (nominal)
- [warning] `definition of real interest rate` subtracts `inflation`, the phenomenon → an `inflation rate` phrase
  (decimal)
- [warning] `definition of GDP deflator` uses `* 100` → store the ratio or declare an index points unit
- [warning] `definition of money multiplier` divides by `reserve requirement`, whose description is a regulation, not a
  ratio → a `reserve ratio` phrase
- [warning] the description of `Pareto efficiency` is truncated and wrong → "no reallocation can make at least one
  individual better off without making any other worse off"
- [warning] the description of `profit margin` "ratio between turnover and profit" inverts the formula (profit /
  revenue) → "ratio of profit to revenue"
- [warning] `quantity` has its home here but carries the metrology description (Q309314), while the file uses it as the
  number of units sold → an economic description or a qualifier `quantity (goods)`
- [warning] the description of `market` contains a Wikidata editor note "(for physical venues, use Q132510 or
  Q330284)" → drop the note
- [info] the word `capita` is unused
- [info] uninformative Wikidata short descriptions: econometrics, marginal / average cost, absolute advantage,
  aggregate supply, marginal revenue → the Wikipedia lead sentence
- [info] the value `rule of 72` = 72 only repeats the literal of the formula
- [info] the `gross national product` text names Q6803767, which is "gross national income"

### geology.json

- [warning] values[2] `density of mantle` 3300 is the uppermost mantle only (whole mantle ≈ 4500 kg/m³) → qualify it as
  upper mantle
- [warning] the atoms `S` and `P` of `S wave` / `P wave`: `S` is the symbol for siemens of `units.json`, `P` the bare
  letter of math / physics → `primary` / `secondary` words with `P wave` / `S wave` as symbols, or qualifier triples
- [warning] the description of `unconformity` "distorted sediment deposition" is wrong → "a buried erosion or
  non-deposition surface separating strata of different ages"
- [info] the description of `Darcy's law` says "proportional to the permeability", but the formula uses the hydraulic
  conductivity
- [info] uninformative descriptions: gneiss, olivine, feldspar, cementation, lithification, fold
- [info] `continental drift` links the adjective atom with `of`, all other adjective atoms with `kind of`

### meteorology.json

- [warning] `definition of environmental lapse rate` gives a negative number where the temperature falls with height,
  but values[3] stores +0.0065 → `- "temperature difference" / "height difference"`, latex too
- [warning] the Magnus constant 6.112 of `definition of saturation vapor pressure` gives hPa, while pressures are
  stored in Pa, so `relative humidity` is off by 100 → state hPa or use 611.2 Pa
- [warning] the dry adiabatic lapse rate has the source `by definition`, but it is derived (g/c_p ≈ 9.76 K/km) → a
  textbook source or mark it calculated
- [warning] the word `insolation` has the description and ref of the triple `solar irradiance`, and Q7556707 is a
  Wikidata redirect → `is alias of`, or define it as energy per area over a period; fix the id
- [warning] `El Nino-Southern Oscillation` is written without the tilde next to `El Niño` / `La Niña`, and its ref is
  only description text → "El Niño–Southern Oscillation" and `refs`
- [warning] `standard atmospheric pressure` is described as the standard sea level conditions, but the value is the
  pressure → ref Standard_atmosphere_(unit); `engineering.json` has `standard atmosphere` = 101325 too (see
  cross-file)
- [warning] the ambiguous atoms `point` (home `base_phrases.json`, used for `dew point` and `break-even point`) and
  `effect` (described here as the effect of an experiment, so `greenhouse effect` reads as one) → `must be one of`
  qualifiers
- [info] typo "exterted" in `vapor pressure`; uninformative descriptions: ozone, fog, evapotranspiration, wind speed,
  stationary front

### psychology.json

- [warning] values[0] `intelligence quotient` 100 "by definition" is the mean of the norm group only → add `mean`
- [warning] the description of `sensory memory` "bodily experienced sensations from the past" is wrong → "the very
  brief retention of sensory impressions after the stimulus ends"
- [warning] the upper case atoms `Big` and `Five` (the XBRL fileset has `five`) → `big`, `five`, keeping the triple name
  "Big Five"
- [warning] `trait` has its home in `biology.json` (a variant of a characteristic of an organism), but `trait theory`
  means a personality trait; the plural words `traits` and `needs` duplicate `trait` and `need` → qualifier for trait,
  reuse the singular words
- [warning] `drive` is described as drive theory (Q11009445) and `counseling` as counseling psychology (Q12166572) →
  describe the word itself or make it the theory / branch triple
- [warning] `post` has its home here with "after the primary analysis", but is used in `post-traumatic` → "after, later
  in time"
- [info] `the magical number seven` 7 and `Dunbar's number` 150 cite the generic "psychology reference data" → Miller
  1956 (Psychological Review 63:81-97) and Dunbar 1992 (J Hum Evol 22:469); Cowan 2001 (≈ 4 chunks) could be a second
  value; the triple text calls Miller's paper a "thesis"
- [info] the words `emotion`, `motivation`, `drive`, `instinct`, `need`, `mood`, `affect` and `fear` have no `is part
  of` link to a branch
- [info] typo "conciousness" in `unconscious mind`; the `amnesia` description has an unrelated fragment about high blood
  pressure; `Fechner's law` has `log` in the expression and `\ln` in the latex; psychoanalysis "founded in 1890" → the
  1890s; Maslow's hierarchy is no developmental psychology → motivation / humanistic psychology

### sociology.json

- [warning] values[0] `replacement fertility rate` 2.1 has the source `by definition`, but it is derived from the
  mortality and the sex ratio at birth (≈ 2.1 only with low mortality) → a real source and the unit children per woman
- [warning] `definition of dependency ratio` and `definition of sex ratio` use `* 100` → store the ratio, result
  `percent`; the `* 1000` rates (`crude birth rate`, ...) need a per mille unit phrase
- [warning] the triple `social psychology` has its home here with the sociological meaning (Q3381154 = "psychological
  sociology"), which the branch of `psychology.json` with the same from / verb / to inherits → psychological meaning or a
  qualifier triple
- [warning] this file adds the ref Value_(ethics_and_social_sciences) to the word `value`, which about 27 other files
  use as an amount → qualifier e.g. `value (ethics)` via `must be one of`
- [warning] the ref Q112807602 of `reference group` is "type of social group" and the description "social groups" →
  correct both
- [warning] `modernization` is described as modernization theory; `solidarity` contains the Wikidata note "(for the
  social movement see Q1003)" → fix both
- [info] `kinship`, `marriage`, `monogamy`, `polygamy` and `divorce` have no branch (sociology of the family missing)
- [info] `extended family` describes a joint family; `conformity` is part of `criminology` (it is social psychology);
  typo "longterm" in `urbanization`; `resocialization` is narrowed to former prisoners

## base data and unit test data files

### base_data/education.json, health.json, population.json, populism.json, GDP.json

- [warning] `health.json`: `world, life expectancy, 2021, year` 71.3, WHO World Health Statistics 2024 says 71.4, so
  the health gap is 9.5
- [warning] `population.json`: `replacement fertility` 2.1 is used for the world, but it ranges from 2.1 to almost 3.5 by
  mortality (Espenshade et al. 2003, misstated in the source description) → qualify it or a world value; `fertility
  surplus` 0.15 is overstated
- [warning] `populism.json`: `brain rot, usage, 2024, percent` 2.3 is the rise 2023 → 2024, but reads as a usage of 230
  % → `increase`
- [warning] `GDP.json`: the populations 2023 (US 334'914'895, DE 84'482'267, CH 8'849'852) are credited to UN WPP 2024,
  but are the US Census / World Bank WDI numbers (WPP 2024: US about 343.5 M) → the right source

### base_data/global_warming.json, poverty.json

- [warning] `Earth, emission, 2023, tonne` 37.4e9 is the GCB 2024 projection for 2024 (GCB 2023: 36.8 Gt for 2023),
  and `emission` does not say of what → 36.8e9 and a `fossil CO2 emission` qualifier
- [warning] `European Union, median income, 2023, USD` 20000 is a round number in the wrong currency (Eurostat: EUR /
  PPS), and the shares 0.4 / 0.08 give S80/S20 = 5 against 4.7 of Eurostat → the published numbers
- [warning] `international poverty line, consumption, USD` 2.15 lacks "per person per day", "2017 PPP" and a year; the
  World Bank line is 3.00 USD (2021 PPP) since June 2025 (see poverty of the start page files)

### base_data/zurich.json, zh_canton.json, zh_city.json

- [error] triples whose link does not express their name, left after the rebuild of the triples used by a value: `AAA
  credit rating` (rating of Zurich (canton)), `median monthly salary`, `average household size`, `patent applications
  per 10 000` (a city triple used with `Zurich region`), `doctors per 1000 inhabitants`, `homicide rate per 100 000`,
  `infant mortality per 1000 live births`, `life expectancy at birth` (no `life`), `CO₂ emissions per capita`, `real
  GDP growth`, `debt to revenue ratio`, `gender pay gap`, `number of acute care beds`, `owner‑occupied dwellings share`,
  `tertiary education attainment 25–64`, `apartment price per m²`, `median rent per m²`, `annual tourist overnight
  stays`, `number of hotel beds`, `number of parking spaces`, `year of accession to Confederation` → rebuild them from
  atoms
- [warning] `zh_city.json`: `population growth per year, 2020-2024` 0.035 is the total growth (≈ 0.9 % a year); the city
  population mixes definitions (436'551 for 2024 BFS, 452'421 for 2025 Stadt Zürich); the area is 87.93 km² here and
  91.88 km² in `zurich.json` (without / with lake) → qualify the definitions
- [warning] the canton GDP 2022 is 164.5 bn CHF in `zh_canton.json` and 159.8 bn in `zurich.json` (both BFS), and 164.5
  at a share of 0.203 implies a Swiss GDP of 810 bn (BFS ≈ 780); `university` is 4 for the canton and 6 for the city;
  the HDI of the "Zurich region" is 0.993 in the canton file and 0.970 in the city file (0.970 is the national value,
  UNDP has no sub-national HDI)
- [warning] source names as value words: `VBZ`, `ZVV`, `RSF`, `GFCI 36`, `S&P`, `Fitch`; `Mercer` / `QS` inside phrase
  names → `value.source`
- [warning] non-ASCII chars in names: dates like `2024‑12‑31` with U+2011 in the canton file and a plain hyphen in the
  city file (two phrases for one date), `full‑time`, `owner‑occupied…`, `per 10 000` (U+202F), en dashes in `2023–2027`,
  `0–19` → plain ASCII
- [warning] `zurich.json`: `GDP per capita (formula)` divides the GDP of 2022 by the population of 2025 (98'152 CHF,
  without year; the canton file states 104'620 CHF for 2022) → the population of 2022; the result `Zurich (city) share of
  Zurich (canton)`, `percent` 0.278 names neither population nor 2025, and the triple named "share" is `is part of`

### base_data/abb-2013-xbrl_fileset-20131231.json (converter)

- [warning] 71 `kind of` triples have a function word as qualifier from truncated concept names (`net cash provided by`,
  `cash equivalents at`, `… from designated or`), 11 a bare digit (`fair value inputs level 1`, `curtailments 1`), 50
  names with a year are built one word per triple (`business acquisitions 2011` → … → `… baldor electric company`)
- [warning] proper nouns, months and codes lower case beyond the known africa / europe: switzerland, `swedish krona`,
  `us dollar`, abb, euro, asia, americas, june / march / may / november, ch / cn / at / be / se; acronyms and dates split
  or merged (`do j`, `cash settled wa rs`, `ltip 20132012`, `finitelived`)
- [warning] XBRL unit ids become upper case words: `Pure` (128 values, a ratio), `Instrument`, `Entity`, `Program`,
  `Plan`, `Number`, `Barrel`, `Ounce`, `Component` (`Tonne` is the `tonne` of `units.json` by
  `import_convert_xbrl::MEASURE_WORDS`); `days` / `months` / `years`
  as words although `units.json` has them as plurals; `us-gaap:CostOfGoodsSold` as the description of the seed triple
  `cost of goods sold` → map them to the existing unit and scaling phrases

### system_unit_test_data/companies.json, company.json

- [warning] `Profit before income taxes` adds `"Operating Profit" + "Operating expenses" + "Operating income" + …`,
  which counts the revenue twice, while the description says "minus the operating expenses"
- [warning] `Vestas SA` is a Danish A/S → `Vestas (company)`; the Migros source url contains a literal `jcr...9877...`;
  the two Nestlé sources share one url; `Target Price Earning Ratio` 15 cites "my estimates" → `assumed` and a company
  qualifier
- [warning] `company.json`: the word `p` has the p-value description but is used for `p is symbol for pence`; typo
  "main rations" in `company with ratios`; `Euro`, `Denomination`, `Equity`, `Share`, `Earnings` upper case

### system_unit_test_data/country.json, currencies.json, currency.json

- [warning] `country.json`: `ZU is an acronym for Zurich`, but the canton abbreviation is ZH
- [warning] `real` has the GDP meaning ("adjusted for inflation") but builds `Brazilian real` → `must be one of`
  qualifiers
- [warning] `currency.json`: `yearly average turnover by month sum` uses `&sum;`, and the sum of 12 monthly averages /
  12 is the average month (its description says "average daily turnover"); typos `bid-ask spread absolut`, `primary
  ranked by yearly turnover`

### system_unit_test_data/democracy_index_table.json, wind_investment.json, zurich_htp_impact.json

- [warning] the converted `currency-convert.json` has the words `Proportion of daily volume April 2019` / `… 2022`,
  because `currencies.json` no longer declares these triples → let the converter split a "<month> <year>" column name
  like it splits "(2019–2022)"
- [warning] `wind_investment.json`: case duplicates `Investment` / `investment`, `Production` / `production`, `Plant` /
  `plant`, `year` / `years`, unused Kilo … Tera; `cP, Betz` holds the power coefficient 0.476 of the turbine, not the
  Betz limit 0.593; typo "show is a investment"
- [warning] `city of Zurich` / `canton of Zurich` repeat `Zurich (city)` / `Zurich (canton)` with other populations
  2025 (443'037 / 1'620'020 vs 452'421 / 1'628'081 of `zurich.json`); the `value-list` repeats all 8 values

## start page files

### patterns of the problem files

- [warning] the twelve `_solutions.json` files use 10000 person years per billion USD (100000 USD per person year), but
  the climate solution efforts of `problem_global_warming.json` still rest on the CBAM derived 0.054545 and the whole
  solution efforts (`person year per trillion EUR`) are unchanged → derive them from the same labour cost
- [warning] the formula `initial effort of a solution` of every `problem_<x>.json` is assigned to `person year`, a
  phrase of its result, and `initial effort of a solution part` of every `_solutions.json` to `initial effort`, the
  operand and the result → `person year per trillion EUR` resp. `person year per billion USD`, in the home file of the
  formulas (the first imported problem file) and repeated verbatim, the global warming files included
- [warning] the triple `<x> solution` `is part of` `<start page solution>` of every `_solutions.json` makes e.g.
  antitrust enforcement, minimum wage and patent reform parts of the `market share tax`, economic growth and cash
  transfers parts of `poverty research`, vaccination and bed nets parts of `taxes`, inheritance tax a part of `basic
  income` → link the parts to the problem only, or name the whole by a neutral phrase
- [warning] no `_reasons.json` file except the global warming one has a `potential loss` value, so the column `potential
  loss in EUR` and the sort `numeric descending of potential loss in EUR` show nothing → the world level `potential
  loss`, `trillion`, `EUR` value per reason where a source gives one, or drop the column and the sort
- [warning] the gain bounds of `problem_health.json`, `problem_populism.json`, `problem_poverty.json` and
  `problem_education.json` use the structural factors 0.6667 / 1.5, while the gain rests on assumed inputs with 0.4 /
  2.5 (the health gain range 5.87 - 13.2 is narrower than its loss reduction 0.04 - 0.25); the other problems use 0.4 /
  2.5 → the estimate factor
- [warning] the problem files of health, market power, proprietary software, citizen participation, disinformation,
  education and GDP mismeasurement store the gain share with the solution phrase (e.g.
  `["citizen participation","fluid democracy","gain share","factor","assumed"]`), their `_solutions.json` without it, so
  one user has the same factor in two groups → drop the solution phrase like the other problems ("shared by the solution
  and its parts")
- [warning] gain share factors above 1: education 2.186364, disinformation 1.261363, biased information 1.00909; since
  G = -d_htp · HTP · r · k, a full loss reduction gains k times the whole welfare loss (the education parts sum to 218.7
  billion htp against a loss of 130.8, biased information 71.3 against 59.5) → cap k at 1 or fix the world htp and the
  horizon
- [warning] the own estimates of all six `_solutions.json` of biased information … GDP mismeasurement (33 / 33 / 10 / 13
  / 17 / 18 values) and `gross domestic usage` 0.0011 of `problem_gdp_mismeasurement.json` carry both `assumed` and a
  `source` (e.g. `independent judgment aggregation (biased information solution)` with `Lorenz et al. 2011`), but the
  study is only the rationale → keep `assumed` and name the study in the description
- [warning] the loss in trillion EUR of biased information, black-box AI, citizen participation and disinformation has
  the range factors 0.3333 / 3.0 (confidence below 15 %), the same estimate as `percent GDP` and `percent htp` 0.4 / 2.5
  → 0.3333 / 3.0 there too, or state why the range is narrower
- [warning] source types: `api` on plain web pages (Linstone & Turoff book page, HIIG blog index, bk.admin.ch, the
  Wikipedia article Referendum, OWID, `World Bank international poverty line`, `FSFE (2017)`, `Konrad, Mueller & Morath
  (2010)`), `PDF` on html pages (`World Bank / UNESCO (2022) learning poverty`, `Brynjolfsson et al. (2019) GDP-B`,
  `Walder, Fivaz & Schwarz (2026)`); the urls of Zueger & Asghari, Swiss Federal Chancellery and World Bank / UNESCO point
  to a home or topic page, not the cited document
- [info] the loss reductions of the parts of a `_solutions.json` against the whole start page solution: health 0.67 vs
  0.10, market power 0.55 vs 0.30, wealth 1.10 vs 0.28, proprietary 0.57 vs 0.50, populism 1.60 vs 1.00, disinformation
  0.734 vs 0.10, black-box AI 1.21 vs 0.50; the populism gains sum to 9.4 trillion EUR against a loss of 5.86 → name the relation in the file description or scale the potentials (pending.md documents
  it only for biased information and black-box AI)
- [info] `fulfillment probability` of all `_solutions.json` has no number type (no `percent`), so the page shows 0.6
  instead of 60 % (the populism and global warming templates too)
- [info] assumed core inputs without description: `["biased information","decisions","assumed","percent"]` 0.3,
  `["disinformation","public discourse","assumed","percent"]` 0.2, `["education spending","learning
  poverty","assumed","percent"]` -0.05, `argument position count` 20 of citizen participation

### global warming

- [warning] `problem_global_warming_solutions.json` defines the 46 solutions of `problem_global_warming.json` again
  under other names (building retrofit, heat pump, public transit, bicycle traffic, CO2 price, climate allowance, climate
  tariff, reforestation, wetland restoration, humus formation, CCS/CCU, air travel, CO2 standard, supply chain law,
  international agreement, subsidy reduction, climate research, climate education), linked by `is part of climate
  solution` instead of `is a`, with other numbers (coal 10.01 vs 3 - 8 Gt, nuclear 1.5 vs 0.1 - 0.9, climate tariff 2 vs
  carbon border tariff 5 - 9, efforts up to 3000 × apart, gains 263.7 trillion EUR / 10.5 billion htp vs 1.5 trillion EUR
  / 306 billion htp) → one phrase set and one model
- [warning] `CBAM calculation` (1 Gt, high 5.5 Gt → 0.12 / 0.65 billion htp) is the public calculation by its
  description, but a second `global warming solution` next to `public CBAM calculation` (320 billion htp) → one phrase
- [warning] 18 solutions of `problem_global_warming.json` keep their values on the bare phrase (building renovation,
  heat pumps, public transport, cycling, carbon price, climate dividend, carbon border tariff, afforestation, …), the
  other 28 on `<x> (climate solution)`; `carbon price` is both the measured 19 USD/t and a solution → the `(climate
  solution)` triple for all
- [warning] `carbon border tariff` has only the expected return min / max, no loss reduction, gain or effort, although
  the description says every one of the 46 solutions has them
- [warning] values[0] `carbon leakage rate, global warming, percent` names the problem, but means "without border
  adjustment"; values[2] / [3] (28 %, 19 USD/t) lack `world`, `2025`, `average` → a reason phrase and scope phrases
- [warning] `food waste` and `air travel` are listed as climate solutions, but are the problem → `food waste reduction`,
  `aviation emission reduction`
- [warning] values[217] of the solutions file cites `fermi_cbam_public_tool.json`, which does not exist
- [warning] the SCC bounds use the bare words `low` / `high` (9 values, 5 calc-validations), the reasons file and 41
  other files `variance low (system)` / `variance high (system)`; the Bressler descriptions say "below the 10th / above
  the 90th percentile" for the percentile values
- [warning] values[172] of the reasons file gives the public CBAM gain as 319.88 billion htp, calc-validation[5] of the
  problem file 320.01; values[172..179] are calculated numbers stored as plain assumed values without formula
- [warning] values[113] of the reasons file stores 216 million climate migrants as `world`, but the source covers six
  World Bank regions without the high income countries → a scope phrase
- [info] the description says the ranges span about one standard deviation, the range factor values say 80 %; the notes
  of calc-validation[23] and [28] still say "read from the database"
- [info] calc-validation[0] divides EUR costs (at 1.0813) by the world GDP in USD labelled EUR, and mixes the costs of
  2023 with the average 2000 - 2019 of Newman & Noy
- [info] values[580] `fossil subsidy removal, reduction potential` 2.3 (IMF 2025, CO2 only, 2035, explicit subsidies)
  sits next to the assumed min / max without a reason phrase → `explicit`, `2035`
- [info] 9 IPCC anchored potentials of the solutions file carry `assumed` and a source → the IPCC figure as a second
  value with `2030`; `welfare cost of carbon formula` uses a bare `"factor"` operand that matches any factor value
- [info] the reasons file tags the world value of Burke `2100`, the country values `2099`; the source `Lancet Countdown
  (2024) country data sheets` links a directory (403)
- [info] `use_cases/global_warming_gain.json` gives the leakage reduction of the tariff as 6 pp and the coverage as 29 %
  (2026), `problem_global_warming.json` "8 percent avoided" and 28 % (2025)

### biased information

- [warning] the word `information` has the description of the MRI conformity study (home `solution_prio.json`, see
  there)
- [warning] `meta-analysis` (`analysis` kind of `meta`) is re-declared in `problem_biased_information_solutions.json`
  without the `"type": "value_quality"` of its home `solution_prio.json` (system user), so a user import can change the
  type and a value quality becomes a solution row → repeat the type verbatim or use a separate solution phrase
- [info] the source `Linstone & Turoff (1975) Delphi method` is used by no value; `accuracy nudges` here and `accuracy
  prompts` in disinformation are the same intervention (Pennycook et al. 2021) → one name

### black-box AI

- [warning] `AI incident due to black-box AI` 233 / 362 counts "all reported incidents of deployed AI systems, not only
  of black box systems" (own description), the same for `mistake due to black-box AI` 0.56 (all AI use), and the
  incident values have no measure → drop the `due to` triple or state the black-box share, add a count unit
- [warning] the word `Black` (race) of `problem_black_box_ai_reasons.json` next to `black` (colour) of `black-box`
  differs only by case, like `White` → a `must be one of` qualifier per meaning or another name
- [warning] the triple `{"name": null, "from": "AI", "verb": "is symbol for", ...}` is the only explicit `"name": null`
  of the repo → drop the key
- [warning] `["initiative rejection","percent"]` 0.649 is not qualified → `99 percent initiative`, `Switzerland`,
  `2021`; the source `Zueger & Asghari (2025)` is used by no value

### citizen participation

- [warning] the triple `infant mortality per 1000 live births` has the key `mortality per birth`, so infant, 1000 and
  live are only in its name, and no `measure_unit` type → build it from atoms and type it
- [info] the file description says "a percentage point difference also as the decimal ratio", but `life satisfaction
  loss ... percentage point per index point` is 2.8 → align; `Walder, Fivaz & Schwarz (2026)` is used by no value

### disinformation

- [warning] the sources `Berns et al. (2005)` (MRI conformity study, a copy leftover) and `Our World in Data:
  Democracy` are used by no value, and the description cites "the reversal of the Flynn effect" without a value or
  source → add the values or remove the claim and the sources
- [warning] `["virality due to disinformation","false news","retweet","probability","percent"]` 0.7: the source says
  70 % more likely (a relative increase), the words read as a retweet probability of 70 % → add `increase`
- [warning] `loss reduction by platform regulation` is assigned to `regulation` (and `loss reduction by gross domestic
  usage` of GDP mismeasurement to `usage`), which is neither an operand nor in the input group → a phrase of the input
  value like biased information (`decisions`)

### education

- [warning] the description of the annual share 0.004998 calls it the World Bank present value of the earnings lost by
  the learning poor cohort over 40 years, but the 21 trillion USD are the COVID-19 school closure loss of the current
  generation, and 19.42 trillion EUR / 40 = 0.486 trillion EUR = 0.44 % of 110.05, not 0.4998 % → say "tuned" or fix
  the number
- [warning] `income loss due to lack of education ... 2021` (15.72 trillion EUR and 0.14) is replaced by the 2022 update
  of the series → tag the 2021 values `superseded`
- [info] `lower secondary education` is `secondary education` kind of `lower`, but `secondary education` is described as
  about 12 years, while lower secondary means ISCED 0-2 → rebuild the triple or fix the descriptions;
  `["learning poverty","child","reading","percent"]` 0.7 needs `low- and middle-income country` and `2022`

### GDP mismeasurement

- [warning] `["GDP growth","free good","annual","percent"]` 0.0005 / 0.0011 and `["willingness to accept","free
  good","USD per month"]` 42 are figures for one service (Facebook) in the US, the latter a median, and the world loss
  reduction divides by them → add `Facebook`, `United States`, `median` and the year
- [warning] nine studies have two source names in the solutions and the reasons file, e.g. `Brynjolfsson et al. 2019` /
  `Brynjolfsson et al. (2019) GDP-B`, `Kanal & Kornegay 2019` / `... (2019) BEA household production`, `World Bank WDI`
  / `World Bank WDI Adjusted savings natural resources depletion`, `World Bank 2021` / `... The Changing Wealth of
  Nations 2021`, also Muller et al., Brynjolfsson / Collis / Eggers, Kubiszewski, Medina & Schneider and World Bank 2012
  → the name of the reasons file
- [info] the WDI depletion values have 16 digits (`0.0152257977127271`, also the depletion share of
  `use_cases/gdp_mismeasurement_loss.json`) → the precision of the source

### health

- [warning] `health percent GDP annual` 0.04998 of `problem_health.json`, while the reasons file states 15 % of the
  world GDP per year (McKinsey 2020) → the McKinsey number as a second value with a reason phrase
- [warning] `health welfare weight factor` 0.7741935 is below 1, against the `welfare damage share` formula ("htp counts
  the healthy life years that the GDP does not"; poverty uses 2, wealth 1.5) → revisit it or state why
- [warning] `health taxes, economic capacity` 0.1, the share of the household income up to which contributions are
  linked, is used as the share of the health loss avoided → a separate assumed loss reduction with a description
- [warning] `["GDP loss due to ill health","cancer","China","2020-2050","percent"]` 0.241 (United States 0.208) reads as
  24 % of the GDP of China, but it is the share of China in the world cancer cost → a qualifier for the share
- [info] the source `Bloom, Canning & Sevilla (2004)` is unused; `SINUS/YouGov (2024) happiness survey` has no url

### market power

- [warning] `market power percent GDP annual` 0.014539 is 5 - 10 times below the sourced numbers of the reasons file
  (7.5 % consumption, Edmond, Midrigan & Xu; 15 % TFP, Baqaee & Farhi 2020) → the study value as a second value with the
  reason phrase `United States`
- [warning] the source `Konrad, Mueller & Morath (2010)` has the WZB homepage as url and the type `api`, and no value
  uses it → the paper, type PDF, or drop it
- [warning] `markup due to market power, United States, 2016` is stored twice: `percent` 0.61 (DLEU 2020) and `factor`
  1.84 (DLE 2020), without a reason phrase → the sample (e.g. `listed firms`) as reason phrase and one form
- [info] the word `rate` is unused and the file description promises the UBS rate moving from 11.9 to 13.4 %, which is
  not stored; missing space "page 190.The" in the source `Gutiérrez & Philippon (2017)`

### populism

- [warning] the loss reduction of one-click hide is 1.0 in `problem_populism.json` (0.0104, with the Kiel source) and
  0.16 × 0.6 = 0.096 in `problem_populism_solutions.json` → align them; the source does not support the 100 % offset
- [warning] the description of `populism percent GDP annual` derives "about -14 % in level" from -1.04 % over 15 years,
  while the paper says -10 % after 15 years and the reasons file stores -0.1 → derive it from the -10 %
- [info] `GDP decline` (triple) and `avoid` are unused, the value uses the flat `GDP`, `decline`, and a decline stored as
  -0.0104 is a double negative against the convention "a loss as a positive number" → the triple and +0.0104
- [info] the source `EU rule of law conditionality Hungary` cites the Council Implementing Decision of 15 Dec 2022, but
  the url is a news article → the decision on EUR-Lex
- [warning] the initial effort of one-click hide is 16.433 million person years in `problem_populism.json` (the potential
  loss times `person year per trillion EUR`) and 20'000 person years in `problem_populism_solutions.json` (2 billion USD
  times 10'000 person years per billion USD), so the two efforts of one solution differ by a factor of about 800 →
  derive the start page effort from the parts or describe the difference

### poverty

- [warning] `["poverty line","extreme poverty","USD per person per day"]` 2.15 (2017 PPP) was replaced by the World Bank
  in June 2025 with 3.00 USD (2021 PPP), about 125 million more extreme poor for 2022 → tag it `superseded`, add 3.00
  with a `2021 PPP` qualifier and update the loss description ("700 million below the 2.15 line"); `base_data/poverty.json`
  has the 2.15 line too
- [warning] the source `World Bank international poverty line` has the type `api` for an html page → HTML

### proprietary software

- [warning] `licence spending … public sector annual billion EUR assumed` 10 has no description and looks too low: the
  reasons file has 0.48 bn EUR for the Microsoft licences of the German federal government alone (2025), which scales to
  about 11 bn for one vendor and one government level → raise it or describe the scope
- [warning] `free software, licence spending` -0.5 (half of the licence spending) is used as half of the loss, which is
  about 10 times the licence spending → a separate loss reduction
- [warning] four sources have two names each with the same url: `Le Monde Informatique (2012) …` / `Elyan 2012`,
  `Schleswig-Holstein (2025) …` / `State government of Schleswig-Holstein 2025`, `Blind et al. (2021) …` / `Blind et al.
  2021`, `CSRB (2024) …` / `CSRB 2024` → one name each
- [info] the source `FSFE (2017) Public Money, Public Code` is unused and typed `api`; the word `share` of the reasons
  file is unused; the Microsoft 365 E3 change 0.0833 (36 → 39) is stored as 0.08 (E5 0.0526 as 0.05)

### wealth concentration

- [warning] `["wealth surcharge","wealth tax rate","assumed","percent"]` 0.1 has no description and exceeds `maximum
  wealth tax rate` 0.0228, "the cap of the progressive surcharge" → fix the number or describe it
- [warning] `["basic income","labour supply","percent"]` -0.05 is a result of the negative income tax experiments of the
  1970s (Robins 1985) → qualify it (`negative income tax`, `United States`)
- [warning] the conditional effects of `problem_wealth_concentration_reasons.json` (`growth loss … world annual
  percent` 0.005 for a Gini rise from 37 to 42, `growth spell duration change` -0.07 per Gini point, `growth loss … OECD
  cumulative` 0.085 for 3 Gini points over 25 years) read as measured world losses → a scenario qualifier
- [info] the source `Robins (1985)` has no url or doi (Journal of Human Resources 20(4), 567-582); `maximum wealth tax
  rate` 0.0228 is the calculation 1 - 0.5^(1/30), marked assumed without description → a description or a formula

### problem_main_reasons.json

- [warning] the main reason of 7 problems is the loss measure itself, not a cause: `GDP per capita change`, `GDP loss`,
  `income loss`, `growth loss`, `deadweight loss`, `GDP revision`, `licence cost`; `DALY (health reason)` lists a unit as
  a reason → causal reasons
- [info] the 12 values are copies of share × 110.047 stored as plain values, which go stale when a share changes (they
  match today) → a calc-validation with `annual damage in money`

### conformity_mri_berns.json

- [warning] refs of generic words point to file specific or wrong meanings: `independence` → Nonconformity_(quality),
  `field` → Magnetic_resonance_imaging, `reaction` → Mental_chronometry, `study` → Research
- [warning] the triple `social conformity study 2005 Berns` is "used as a per-value qualifier", but all 145 values use
  the loose words study, social conformity, fMRI, year, 2005 → the triple
- [warning] triples whose link does not carry their name: `mean disparity angle` (`disparity angle` kind of `same`),
  `group incorrect error rate` (`error rate` kind of `group`, although `group incorrect` exists), `minimum cluster size`
  (count of voxel), `intraparietal sulcus cluster size` (count of cluster), `run trial count` (trial count kind of
  stimulus)
- [info] `self accuracy regression formula` hard codes 0.17 / 0.69 (values[76], [77]), its operands `self` / `actual`
  are on no value, and it is assigned to phrases that are not in the expression
- [info] the RT differences 0.815 / 1.11 and the mean age 26.0 have no unit while their SEM / SD carry one; error rates
  appear with and without `percent`

### fermi and forum estimates, theses_complex_simple.json

- [warning] `fermi_internet_pro_contra.json`: `assumed` plus a source that does not state the number (model harm weight
  0.2 from a mouse study, runaway probability 0.05 from heise, 50000 CHF/DALY with the generic WHO GHO url); DNR [37]
  12 % "only social media" is tagged `main source` and collides with [36] 30 %, [39] 52 % is for 18-24 year olds without
  an age phrase; [7] CHF ÷ CHF per DALY gives DALY, but the result is stored as `HTP`
- [warning] `reader per post` 200 is not `assumed`, although its source (15'000 comments a day) says nothing about
  readers; `post rate` 12 and `substantive reply rate` 0.005 carry `assumed` and the observation source
- [warning] placeholder refs in the seed data (`…/example-thread/…`, `https://REPLACE-with-real-post-url#…`), the post
  `2026-06-20` is described as "made on 19 June 2026", footnote marks "[3][4]" in the `Die Zeit` description
- [warning] "zukunft.com Fermi assumption" is no source; the channel shares 0.32 / 0.27 / 0.20 / 0.15 cite studies
  that state no shares; the evidence variants (0.0658037, 0.263215) are the centre × 0.76; values[12..15] repeat
  values[16..19]; values[20] centre 0.0658 sits next to values[10] centre 0.0866; `world` has the refs of World
  population
- [info] the view-validation names the file `fermi_complexity_trust.json`, the selection `fermi` is no phrase of the
  file

## use case files

### ahv_vat_vote.json

- [warning] `Switzerland, household count, 2030, million` 4.1: the cited BFS numbers (4.0 m in 2025, almost 4.5 m in
  2035) give about 4.2 for 2030, and 4.1 feeds `federal cut share` 240 → 4.2 or explain
- [warning] "3.6 billion CHF lower after ten years, about 90 CHF per household and year" (`…assumption indirect cost
  hint` and the confidence of the indirect cost): 3.6 bn / 4.1 m households = 878 CHF; 90 CHF only follows if spread over
  ten years → state the derivation
- [warning] the tags `measured 1'900-7'600`, `measured` and `measured 0-3'780` are on `assumed` values → `assumed
  <confidence>`; these three, `decision threshold` and the pensioner couple presets have no confidence value
- [warning] `bottom line yes` / `bottom line no` (`13th AHV pension` kind of `yes scenario`) and `federal contribution to
  the 13th pension` (`13th AHV pension` kind of `federal`) say the pension is a kind of scenario → `bottom line` of `yes
  scenario`, `federal contribution` of `13th AHV pension`
- [warning] `Switzerland, AHV, pensioner, return, percent` 0.9 is the share of people who get more out than they pay in
  → e.g. `net beneficiary share`; `…assumption expenditure hint` "53 billion CHF including the surplus of 1.8 billion":
  53 is the income of 55 minus the surplus → reword
- [info] the sensitivity columns `payroll share 0/50/100` say "the federal share stays as set", but the 100 % cells cut
  it to 0; `extra VAT`, `payroll cost`, `break-even spending` and `payroll yield` need `/ 100` because `VAT increase` is
  stored in percentage points (0.4) next to the ratio `VAT, normal rate` 0.081 → the ratio form; `payroll yield` 4.4 is
  the formula result of the BSV inputs, not a BSV number → say so

### npp_ch_vote.json

- [warning] `existing NPP, Switzerland, electricity, share, percent` 0.36 "share of the Swiss electricity production
  today": the BFE balance of the file gives 27.2 % (2025), 36.2 % is the winter 2024/25 share → `winter` or 0.27
- [warning] `new NPP input system cost hint` and `new NPP assumption import price hint` name only BAK, while the values
  cite OECD NEA 2019 and the BFE energy perspectives 2021; a hint with a text placeholder gets no automatic ref → add the
  `{source:…}`
- [warning] 16 triples set a `name` equal to the generated name (e.g. `supply gap supports lifting the NPP ban`,
  `climate and land`, `winter net import with new NPP`) → drop the names
- [info] the presets `ETH low scenario` / `ETH high scenario` have construction times 8 / 12 (assumed, no description),
  the ETH table uses 10 for all; `Academies pessimistic scenario, overnight construction cost` 19500 has no description
  (19'500 CHF/kW × 1.63 GW = 31.8 bn plus interest ≈ 42.6 bn); `annual production formula` writes `"annual production"
  "TWh"` without the comma; the `household bill` formulas hard code 4500 kWh instead of the ElCom H4 value
- [info] slider ranges that an extreme scenario may exceed ("in doubt the range is the bigger one",
  `docs/json_structure.md`, log `2026-12-13_npp_optimistic_system_cost.md`, which has widened only the system cost,
  the reserve cost and the wind share): `overnight construction cost` ends at 20'000 and the Academies preset sets
  19'500, `construction time` ends at 20 and the same preset sets 17, `export price` starts at 0, while the summer
  price of a PV surplus can be negative, and `WACC` (up to 0.12), `capacity factor` (0.6 to 0.95), `operating cost`
  (20 to 70), `market price` (30 to 150) and the two winter shares are narrow → the developer decides each range
- [info] numbers stored twice under two groups: `renewable alternative, system cost` / `new NPP vote 2027, system cost`,
  `NPP vote 2027, threshold` / `new NPP vote 2027, threshold`, the import / export price and the security value
- [warning] values that do not follow "every number has an external source" (`docs/llm/json_values.md`), changing
  them changes the tags and the source numbers of `npp_ch_vote_sample.html`:
  - `system cost, assumed` 20 (both groups) cites `OECD NEA system costs 2019`, which gives 17.5 USD at 30 % and about
    30 USD per MWh at 50 % wind and PV, so 20 is a choice from the range → the OECD into the description
  - `import price, winter, 2050, assumed` 110 (both groups) cites `BFE energy perspectives winter electricity 2021`,
    whose 105 to 110 are read from figure 32 → the study into the description, or drop `assumed` if the reading
    counts as stated
  - `new NPP vote 2027, wind lifetime, assumed` 20 cites `PSI electricity generation costs 2017`, which states the 20
    years → drop `assumed`, which changes the phrase group
  - `Switzerland, H4, 2050, levies, assumed` 15.6 cites `ElCom tariffs 2026 media release`, but is the 27.7 minus 12.1
    of 2026 kept for 2050 → the ElCom into the description, or a formula of the two ElCom values
  - `ETH low scenario` / `ETH high scenario, WACC, percent, assumed` 0.05 cite `ETH PSI white paper 2026`, which states
    the de-risked 5 % → drop `assumed`
  - `new NPP vote 2027, reserve cost, assumed` 12.4 cites `Federal Council reserve plants dispatch 2026`, but is the
    700 MW span of the ElCom times its 215 CHF per kW → a formula of the sourced numbers or the sources into the
    description; the coding rule test "the assumed reserve cost names the source of its cost per kW"
    (`coding_rule_tests.php`) asserts the source and changes with it
  - `new NPP, EPR, reserve cost, assumed` 0 cites `BAK economiesuisse study 2026`, which counts no reserve → drop
    `assumed`

### share_buy_sell_abb.json

- [warning] `ABB share decision assumption dividend discount hint` "pays out only a third of its earnings": 0.94 CHF /
  (2.59 USD × 0.83) = 44 % → "about 40 %"
- [info] `buy verdict label` "trades {upside} % below its target": the upside is measured from the price (10 % upside =
  9.1 % below) → "the target is {upside} % above the price", the same for `sell verdict label`
- [info] `discounted cash flow target` subtracts the net debt per share from the levered free cash flow, which is
  already an equity value → unlevered free cash flow with the WACC, or no net debt (0.61 CHF)
- [info] the source names are full descriptions (e.g. `ABB Ltd, Q3 2026 results press release, Zurich, 20 October 2026
  (orders, revenues, …)`); `Trading Economics: USD/CHF 0.827 on 15 October 2026` is 13 days before the price date and
  links the Liechtenstein currency page; `margin of safety` and `holding period` have no confidence value

### pv_lifetime_balance.json

- [warning] `battery, battery lifetime, year (duration unit), assumed` 15: the cited `Swissolar storage fact sheet
  2022` gives about 10 years, which means 3 batteries instead of 2 → the study as a second value or justify the 15
- [info] August 12 % against the BFE mean of 14.0 % is at the limit of "within 2 points of the mean monthly shares", and
  the BFE data is the whole Swiss fleet, not an east-west roof; the source `KBOB energy systems 2022` is used by no value;
  "with 30 degree tilt at 30 degree tilt"; the shares use `share (ratio)` and `percent`
- [warning] values that do not follow "every number has an external source" (`docs/llm/json_values.md`), changing
  them changes the tags and the source numbers of `pv_lifetime_balance_sample.html`:
  - `battery, round-trip efficiency, share (ratio), assumed` 0.9 cites `Swissolar storage fact sheet 2022`, which gives
    90 to 95 %, so 0.9 is the chosen lower end → the fact sheet into the description
  - the 12 `PV production, monthly share, assumed` values cite `BFE electricity balance 2025`, but they are a typical
    profile within 2 points of the BFE means, not the BFE numbers → the BFE into the description, or the shares as a
    formula of the monthly BFE production
  - `example PV installation, household consumption, annual, kilowatthours per year, assumed` 4500 cites `ElCom
    consumption profiles 2027`, which states the 4500 kWh of H4 → drop `assumed`, which changes the phrase group and
    so also `phrase_data_pv_install.json` and the 50 calc-validation contexts that name it

### climate_change_costs.json

- [warning] `climate change cost note model limits` says the power operator `^` is not evaluated yet, but the
  calc-validation of the file reproduces the `^` formulas → drop the clause
- [warning] `climate change cost note period total` claims Simpson's rule stays within 1.4 % by 2100 and 5.7 % to 2150;
  against a year by year sum with discount 0 and start 2000 it is 2.7 % / 8.5 %, at 7 % discount 7 % / 18 % → state the
  conditions
- [info] `climate change cost preset global temperature hint` "1 °C of warming lowers world GDP by over 20 %", but the
  OECD coefficient (0.048/°C²) gives 4.8 % at 1 °C → explain; the triple `USD per year` repeats its generated name; no
  top level `description`; the `Bilal Känzig QJE 2026` url is the issue page

### cbam_calculator.json

- [warning] `example CBAM import, specific embedded emission` 2 rounds the total 2.07 of pig iron 7201, but the file
  counts indirect emission only for cement, fertilisers and electricity; the direct default is 1.90 → 1.9 and the worked
  example chain (embedded emission 1900, obligation ≈ 406.7)
- [warning] the assumed defaults `nitric acid` 0.4, `ammonia` 2.4 and `cement` 0.7 without source, while the cited
  default values give 2.60, 2.82 and 0.87 → the cited numbers as second values or explain (e.g. N2O abatement)
- [warning] `example tube, specific embedded emission` 2.4571125 includes 0.02 × 3 t of zinc, which is no CBAM good or
  precursor (the zinc description admits it) → move the 0.06 to the full chain (rules value 2.3971125)
- [info] hydrogen 10 rounds the cited 10.4; `Implementing Regulation (EU) 2025/2621`, `CBAM guidance 4…` and `CBAM
  certificate price Q3 2026` link secondary sites → EUR-Lex / Commission urls; `Implementing Regulation (EU) 2025/2548`
  and `CBAM guidance documents 2026` are used by no value

### portfolio_split_calculator.json

- [warning] `JPY cash, lot size, JPY, assumed` 0.01: the cited `SIX ISO 4217 currency list 2026` gives JPY 0 decimals →
  1, also in the holdings hint "Cash: … round lot 0.01"
- [info] the cash lot sizes cite ISO 4217 but keep `assumed`; a minor unit is a convention → drop `assumed`

### loss and gain calculators

- [warning] `populism_loss.json` gives 3.993 trillion EUR with its defaults against the 4 of the table, the only loss
  calculator that misses its table number at 2 decimals → governed share 0.2504 (4 / (110.047109 × 0.145139) =
  0.25044) or say so in the note
- [warning] the hint of `populism loss growth gap` and the value description say "60 countries since 1945", the `more`
  text and the note "since 1900" / "from 1900 to 2020" → one sample period
- [warning] the low scenario `one-click hide effect` = 0.16 of `populism_gain.json` takes an effect of 0.16 standard
  deviations as a 16 % share (the study compares it with the 0.38 SD rise of the polarization 1996-2018), the same in
  `problem_populism_solutions.json` → a share from that comparison or mark the conversion as arbitrary
- [warning] the capture share of `gdp_mismeasurement_gain.json` has `assumed`, the Brynjolfsson source and 1 (100 %),
  while the study gives 0.05 - 0.11 percentage points → drop the source or "anchored by" in the description
- [warning] stored defaults off their slider step: `GDP mismeasurement loss depletion share` 0.0152257977127271 (step
  0.0001), `health loss lost labour` 0.0562 (step 0.001), `proprietary software loss software spending` 0.952022 (step
  0.01) → round the value or a finer step
- [warning] `public AI gain for black-box AI unchecked share` says "66 % of the people in 47 countries", but the 66 %
  of the KPMG / Melbourne report are employees ("AI at work") → "66 % of the employees"
- [warning] `ILO (2024) World Employment and Social Outlook September 2024 Update` (PDF, `black_box_ai_loss.json`) and
  `ILO (2024) World Employment and Social Outlook: September 2024 Update` (landing page, `health_loss.json`) are one
  publication → one name and url
- [warning] `spending gain for education avoidable share` 0.5 is the World Bank target ("cut by at least half"), stored
  as measured → `assumed`, the source in the description
- [warning] the hint, `more` text and note of `health_gain.json` say "health taxes", the WHO term for excise taxes on
  tobacco, alcohol and sugar, but the solution is income linked insurance contributions → "the contributions linked to
  the economic capacity"
- [warning] `market_power_loss.json`, `proprietary_software_loss.json` and `wealth_concentration_loss.json` have no
  `calculator headline`, unlike the other 10 loss calculators → a headline, label and hint with `{result:…}`
- [warning] the source `Robins (1985) negative income tax experiments` of `wealth_concentration_gain.json` has no url /
  doi and takes the 5 % second hand → Journal of Human Resources 20(4), 567-582 and check the 5 % in the paper
- [info] `public CBAM calculation reach` "reproduces the loss reduction of 72.73 percent", the formula gives 72.74 % and
  the file description 72.7; the disinformation gain says "at most 8 %" of 5.5 billion, but 450 M / 5.5 bn = 8.2 %
- [info] all 16 values of `disinformation_loss.json` store the number as a json string ("0.2"), the other 22
  calculators as a number; the operands of `market_power_gain.json` carry unit phrases and its rows coverage, effect,
  reach and potential loss have no hint
- [info] no `calculator sources` order and no `more` text: biased_information_gain, citizen_participation_gain,
  disinformation_gain, global_warming_gain, market_power_gain, populism_gain, poverty_gain, wealth_concentration_gain;
  no `calculator sources` order: health_loss, market_power_loss, proprietary_software_loss, wealth_concentration_loss
- [info] the potential loss phrase is named `potential loss`, `<base> potential loss` or `<base> loss`, and `selection`
  is an object in some files and a string in others → one form
- [info] per value `confidence` without description: black_box_ai_gain (reach), education_gain (funding share,
  fulfillment probability), global_warming_gain (reach, carbon price effect), health_gain (cost barrier share,
  fulfillment probability), proprietary_software_gain (reach, effect, fulfillment probability)
- [info] calc-validation numbers built from the rounded intermediates of the notes differ after the 4th digit (e.g.
  black_box_ai_loss 0.221195 vs 0.221166, health_loss 5.501585 vs 5.501541) → the unrounded chain

### PV, FX and sample files

- [warning] the value 446 (`variance low (system)`) and the FfE source say "includes nuclear as must-run, so that they
  are part of the displaced generation", which contradicts itself → 446 is the case with nuclear counted as displaceable
- [warning] the triples `St. Gallen` (`Gallen` `is a` `Sankt`) and `St. Moritz` of `pv_yield_switzerland.json` say
  "Gallus / Maurice is a saint", but they are the cities → an own identity for the city
- [warning] `share` of `unique_keys.json` is an equity security (`Mercedes-Benz Group share`, `registered share`),
  elsewhere a ratio (`share (ratio)` of `pv_lifetime_balance.json`) → `must be one of` qualifier e.g. `share (security)`
- [info] `pv_switzerland_co2.json`: the values 79.2 and 939.2 (`calculated`, no source) repeat the calc-validation
  results, the source `Krebs & Frischknecht …` is not referenced
- [info] `pv_yield.json`: the sources `PVGIS 5.3` and `Eurostat electricity prices for household consumers` are unused;
  `self-consumption share, terraced house` 0.3 was measured in one house without battery → qualify it
- [info] `unique_keys.json`: `Mercedes-Benz Group share` is built on plain `share` but described as the registered
  share, while Nestlé uses `registered share`; the UPC description "an EAN with a leading zero" reads backwards
- [info] `bank_position_csv.json` is the only use case without a `"user"` key

## cross-file

### import order and lists

- [warning] `FULL_LOAD_FILES` of `src/main/php/cfg/const/files.php` is read by no script (`sql_db::setup_db` does not
  import it, `test_full_load.php` and `test_re_pin.php` import only `BASE_DATA_FILES` and `BASE_DATA_PATH_FILES`, only
  `json_validation` counts it), so `fermi_internet_pro_contra.json`, `forum_outreach_estimate.json`,
  `forum_reaction_estimate.json`, `theses_complex_simple.json` and `refs.json` are never imported → import the list or
  move the files into `BASE_DATA_PATH_FILES`
- [warning] the home file rule of `coding.md` (SYSTEM → BASE_DATA → BASE_DATA_PATH) is not the real order: `setup_db`
  imports SYSTEM_DATA → SAMPLE_VIEW_DATA → POD → USE_CASE → SYSTEM_DATA_APPENDED → USE_CASE_APPENDED → XBRL →
  USE_CASE_AFTER_XBRL and BASE_DATA* comes after that, so e.g. math, physics and accounting are not the home of `energy`,
  `power`, `mass`, `voltage`, `cost of goods sold` and `earnings per share` → fix the rule or the order

### phrase namespace and symbols

- [warning] 3 values of `problem_biased_information_reasons.json` carry the word `increase`, the formula_link word of
  the system formula `increase`, so they act as an overwritten formula result → a triple e.g. `effect size increase`
- [warning] words named like verbs: `with` (`npp_ch_vote.json`), `per` (`conformity_mri_berns.json`), `are`
  (`units.json`, the plural name of `is a`), `between` / `is` (XBRL), like the known in / on / limits → qualify or rename
- [warning] symbols with several meanings: `VAT is symbol for Holy See` (`country-ISO-3166.json`) vs `VAT` (value added
  tax, `ahv_vat_vote.json`), `GLP` Guadeloupe vs Grünliberale Partei; `p` (pence, p-value), `L` (leu), `k` (thousand),
  `a` (year) and `t` (tonne) as plain variables; `a` has two targets (`a (year)` → `year` and `a is symbol for year
  (duration unit)`) in `pv_lifetime_balance.json`, `npp_ch_vote.json` and `ahv_vat_vote.json`; `m` (metre / million),
  `kr` (three currencies) and `¥` have several `is symbol for` but no `can be symbol for`; `$ is alias of US dollar`
  merges the sign of 20+ dollars and pesos → named symbol triples plus `can be symbol for`

### re-declarations and types

- [warning] `i` is the summation index of `math_propagation_of_uncertainty.json` (home), `math.json` types it
  `constant` (imaginary unit) → `i (imaginary unit)`
- [warning] other descriptions than the home file: `CO2-eq` (`problem_global_warming_solutions.json` /
  `pv_lifetime_balance.json`), `earnings per share` (`share_buy_sell_abb.json` / `accounting.json`)
- [warning] 15 phrases get their type only from a later file: the years `2024`, `2022`, `2012`; `square metre`;
  `person`, `DALY`, `CHF`, `HTP`, `EUR per person year`, `degree Celsius`, `percentage point`; `c` and `h` → the type in
  the home file
- [warning] plurals that are own words: `inhabitants` (home `country.json`) is the plural of `inhabitant` in
  `zurich_htp_impact.json`, `points` (`solution_prio.json`), `years` (`wind_investment.json`) → drop the separate words
- [warning] the view `company sheet` has other components in `company.json` and `companies.json` (adds to the known
  component type item of `pending.md`)
- [info] `table column` and `table sort` are first created without code id by `problem_global_warming_reasons.json`,
  `editor_views.json` adds the code id later
- [info] 183 phrases get their first description from a later file (e.g. 16 XBRL phrases from `accounting.json`,
  `energy`, `heat`, `temperature` from `physics.json`), 27 refs exist only in a later file (`probability`, `market`,
  `tax`, `cost`, `education` of `solution_prio.json`, `Switzerland` of `base_phrases.json`), `admin_protection` is set
  only by `physics.json` (`power`, `energy`, `mass`, `voltage`), plurals only later (`cities`, `persons`, `points`) →
  into the home file
- [info] triple names equal to the generated name: `companies.json` 62, `zh_city.json` 9, `zh_canton.json` 8,
  `wind_investment.json` 7, `country.json` 4 (and the files listed above)

### the same value in several files

- [warning] the Rennert social cost of carbon in two encodings: `[…, world, 2020, EUR per tonne CO2]` 171.1 with
  `variance low/high (system)` (reasons) and `[…, USD per tonne, 2020, mean]` 185 with bare `low` / `high` 44 / 413
  (solutions) → one encoding
- [warning] calc-validation notes with `* 100` while the stored number is the decimal (education 2, global_warming 1,
  populism 2, poverty 1, zurich 1), and results that drop the year of their context (GDP per capita × 3 in `GDP.json`,
  excess CO2 share, internet / social media share, the density, GDP per capita, share and welfare of `zurich.json`)

### one concept under several names

- [warning] happy time points: `htp` (`solution_prio.json`, problem files) and `HTP` (`zurich.json`,
  `zurich_htp_impact.json`, `fermi_internet_pro_contra.json`, `theses_complex_simple.json`) are not linked; `happy time
  point` / `happy time points` and `time point` / `time points` split the same way → one unit phrase and one symbol
- [warning] British pound: `Sterling` / `sterling` (currencies), `Pound (sterling)` (company), `£` with two targets;
  `Yen` / `yen` → one phrase each
- [warning] `earth` (`units.json`, the planet with refs) vs `Earth` (`global_warming.json`, `meteorology.json`) →
  `Earth`
- [warning] country names without alias triples: `United States` / `United States of America` / `USA` / `US` / `U.S.`,
  `United Kingdom` vs the ISO long name, `Netherlands` vs `Netherlands, Kingdom of the`, `Vietnam` vs `Viet Nam` →
  `is alias of` triples in `country-ISO-3166.json` or the ISO names
- [warning] `city of Zurich` / `canton of Zurich` (`zurich_htp_impact.json`) vs `Zurich (city)` / `Zurich (canton)`;
  `ABB Ltd`, `Zurich Insurance Group AG`, `UBS Group AG` (`portfolio_split_calculator.json`) vs `ABB`, `Zurich
  Insurance`, `UBS`; `square kilometre` (zh files) vs `km2` (`zurich.json`); `democracy` + `index` + `Switzerland`
  (`zh_city.json`) vs `Democracy Index` + `CHE` → reuse the existing phrases or alias triples
- [warning] sentence case copies of `wind_investment.json` (`Wind`, `Watt`, `Power Plant`, `Power`, `Plant`,
  `Production`, `Investment`, `Equity`, `Share`, `Outstanding`, `Diameter`, `Sea`, `Top`, `Euro`) and `m²` next to `m2`
  of `units.json` → reuse the units and base phrases
- [warning] spelling variants: `polarisation` / `polarization`, `labor` / `labour`, `lifecycle` / `life cycle`,
  `mark-up` / `markup`, `center` / `centre`; one concept with two names: `climate gas` / `greenhouse gas`, `climate gas
  emissions` / `emission`, `death rate` / `mortality rate` / `mortality`, `PPP` / `purchasing power parity` → merge or
  alias / acronym triples
- [warning] wrong wikidata ids shared with unrelated phrases: `fraction` (theses, zurich) = Q159375 standard deviation,
  `complexity` (theses) = Q331769 (= `mood`), `gigatonne` = Q11570 kilogram, `world` (theses) = World_population, `ℏ`
  refs Planck_constant (and those of math and physics)
- [info] 85 singular / plural pairs are separate phrases, e.g. `heat pump(s)`, `international agreement(s)`, `supply
  chain law(s)`, `pump(s)` (problem file plural, solutions file singular), `emission(s)`, `income tax(es)`, `death(s)`,
  `decision(s)` → the singular word with the `plural` field

### sources and values

- [info] generic home page urls: `https://www.bfs.admin.ch` for 4 sources, `who.int/data/gho` for 3; near identical
  names `Statistik Stadt Zuerich 2025` / `Statistik Stadt Zürich 2025`, `Wikipedia canton of Zurich` / `Wikipedia Canton
  of Zurich` → deep links and one name
- [warning] about 25 publications have two or three names for one doi or url (mostly "Author (year)" in a
  `_reasons.json` and "Author year" in the `_solutions.json`), e.g. `Rennert 2022 Nature`, `IMF WP 2023/169` / `IMF fossil
  fuel subsidies 2023`, two names of the Nestlé report 2016 in `companies.json`, the ILO report with and without colon,
  and `Psacharopoulos & Patrinos (2018)` (education reasons) / `…
  2018` (poverty solutions), `Maertens et al. 2021` (biased information solutions) / `Maertens, Roozenbeek, Basol & van
  der Linden 2021` (populism solutions), `Berns et al. (2005)` / `Berns paper` (`conformity_mri_berns.json`), `Rennert
  et al. (2022)` / `Rennert et al. 2022`, `Vosoughi Roy Aral 2018 Science` (`populism.json`), `Feld & Matsusaka 2003` and
  `Gonçalves 2014` (citizen solutions) / `(2003)`, `(2014)` (citizen reasons and `citizen_participation_loss.json`),
  `State government of Schleswig-Holstein 2025`, `Elyan 2012`, `World Bank WDI` → one name per source
- [warning] the effect of Loomba et al. (2021) (-0.062 / -0.064) is stored twice for one user: `vaccination intent change
  due to biased information` (biased information reasons, `Loomba et al. (2021) COVID-19 vaccine misinformation`) and
  `vaccine hesitancy due to disinformation` (disinformation reasons, `Loomba et al. (2021)`)
- [warning] the wrong populism source description is repeated verbatim in `solution_prio.json`,
  `use_cases/populism_loss.json` and `use_cases/populism_gain.json`
- [info] `pv_lifetime_balance.json` declares `Krebs & Frischknecht (treeze): …` with the url but without the description
  of `pv_switzerland_co2.json` → check that the later import does not blank it

### data model, refs and descriptions

- [warning] `php bin/wikidata_ref_check.php`: `global warming` has Q7942 (enwiki "Global warming") with the wikipedia
  ref `Climate_change` (Q125928) in `solution_prio.json`, `problem_global_warming_solutions.json`,
  `climate_change_costs.json` and `global_warming_gain.json`, and `quality` of `theses_complex_simple.json` Q1207505
  (philosophy) with `Quality_(business)` → decide the pair and use it in every file
- [warning] the typo `mayor` (major) of `solution_prio.json` is also in `table_editor_sample.json`,
  `pv_switzerland_co2.json`, `portfolio_split_calculator.json`, `theses_complex_simple.json` and 41 php lines → the
  rename needs the code consts too
- [info] `assigned_views.json` gives the triple `mathematical constant` the view `Mathematical constant`, which only
  `base_views.json` defines
- [warning] `standard deviation` is `deviation` `can be` `standard` in `math.json` / `solution_prio.json` (home),
  `education.json`, `math_propagation_of_uncertainty.json` and `psychology.json`; `can be` is a possible state →
  `kind of`, in the home file and repeated verbatim
- [warning] `units.json` names the SI unit `Weber` upper case (SI unit names are lower case: weber) and uses `S` for
  siemens, which causes the collisions of `psychology.json` and `geology.json`
- [warning] the constants of `physics.json`, `chemistry.json`, `engineering.json` and `math.json` miss their units and
  carry `"share": "public"` like the files above
- [warning] `standard atmospheric pressure` (`meteorology.json`) and `standard atmosphere` (`engineering.json`) are two
  phrases for the same 101325 Pa
- [info] references as description text ("see Wikipedia: X (Qnnn)") instead of `refs`: `economics.json` (≈ 85
  triples), `meteorology.json` (≈ 50), `psychology.json` (≈ 40); the wikidata import cannot use them
- [info] the source `by definition` has no description in `economics.json` and one in `meteorology.json`,
  `psychology.json` and `sociology.json`
- [warning] `json_structure.md` contradicts itself on `kind of`: l.438-443 and l.881-887 prescribe `{head kind of
  qualifier}` (e.g. `life` kind of `half`), but l.765 builds `second law` as `second` kind of `law`, and the verb
  description in `verbs.json` is ambiguous; math and physics follow l.765, chemistry, engineering and accounting l.438
  → decide one direction in the doc and convert the files
- [warning] the descriptions of other files on home words of `solution_prio.json` and `base_phrases.json` (`reduction`,
  `concentration`, `column`, `information`, `left`, `main`, `source`, `group`; see these files) also need the qualifier
  triples of the specific senses in `chemistry.json`, `engineering.json` and `conformity_mri_berns.json`
- [warning] the `percent change` description of `currency.json` prescribes "× 100"; `Pi` (`units.json`) is upper case
  without being a proper noun; `cash flow` = `cash` `can` `flow` (`company.json`) is no behaviour
- [warning] `"share": "public"` (the default) is set on every value of math (2), physics (8), chemistry (2) and
  engineering (2) → omit it
