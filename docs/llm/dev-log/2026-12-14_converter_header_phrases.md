# the words with a space that the wikipedia and the csv converter write (2026-12-14)

Started on branch `feature/267-add-sample-data-for-the-start-page` before the first edit, so the tables below are
the plan; "Unexpected changes" stays empty until the developer has run the tests.

## Request

"see /docs/llm/coding.md and try to fix '## word with a space'" of `docs/json_findings.md`, the eight words of the
test data that are left after the fix of the same day (the list kind test file and the check of a wikidata label and
a test word):

```
bank_positions_sample.json - "portfolio 040270501213"
country-ISO-3166.json - "English short name  (using title case)"
currency-convert.json - "Growth rate"
currency-convert.json - "Proportion of daily volume April 2019"
currency-convert.json - "Proportion of daily volume April 2022"
currency.json - "Growth rate"
currency.json - "Proportion of daily volume April 2019"
currency.json - "Proportion of daily volume April 2022"
```

The point "the words with a space that a converter writes", which the first fix of the day added to
`docs/llm/pending_prio_2.md`, is done by this change and removed there.

### What exists already

- `convert_wikipedia_table::convert_wiki_json` declares each column header as a word and names the values of a
  column by it; a header that the main data defines as a triple of exactly this name is that triple
  (`with_known_phrases`, e.g. "ISO 4217 code"), but a header with other capitals is not, because the values name the
  header as the table writes it (`known_triple`)
- `known_phrases::name_of` already finds the phrase of the main data for other capitals, e.g. "growth rate" for
  "Growth rate"
- the main data split the same headers on 2026-12-05 (`system_unit_test_data/currencies.json`): its values of the
  BIS table name "proportion of daily volume" and "April 2019" (both triples), and it defines "growth rate"
- the row name column of the ISO 3166 table, "English short name  (using title case)", is named "country" in the
  target json (`$row_name_out`), so its header word is declared but used by no triple and no value
- `convert_csv::convert` declares a context that the main data defines as a triple as that triple, and every other
  name of the context as a word; the context "portfolio 040270501213" is chosen by `import_tests` and by
  `phrase_data_read_tests`, which compares two conversions with the same context

### Decisions of the lead

1. a column header is the phrases of the main data that it consists of: the whole header with other capitals
   (`known_phrases::name_of`), else the split into the fewest known phrases e.g. "Proportion of daily volume April
   2019" to "proportion of daily volume" and "April 2019"; a header that cannot be split completely stays as it is,
   so that the check still lists it
2. a cell that is no number is "is a" of its column; a column whose header is several phrases has no single phrase
   for that, so these triples link to the header as it is, which is then declared as a word (and listed by the check)
3. the row name column is named by `$row_name_out` (e.g. "country"), as the parameter already says, and not by its
   wikipedia header
4. `convert` keeps its headers: they are the typed words of a value list e.g. the years of the democracy index,
   which keys each number by one phrase, so a code comment says why it differs
5. the context of the bank csv tests is the triple "parent portfolio" of `portfolio_split_calculator.json`, because
   the positions of a bank statement are the parent portfolio that the calculator splits; the account number stays in
   the name of the source; no converter change is needed, because `convert_csv` declares a context of the main data
   as its triple
6. found by the new test table, whose key is its first column: `convert_wiki_json` compared the position of the key
   column with null by `==`, which is also true for the position 0, so a table with the key in its first column took
   the next column as key; the three comparisons are strict now. No fixture changes by it, because the currency table
   excludes its first column (rank) and the ISO 3166 table reads its rows by the name of the column
7. the expected outputs are not written by hand: a probe without database (phrase and profile types from the csv
   resources) gives exactly the committed files with the committed converter, and the edited files are equal to its
   output with the changed converter, also in the order

## Expected changes

| # | file | old | new | reason |
| --- | --- | --- | --- | --- |
| 1 | `src/main/php/cfg/import/convert_wikipedia_table.php` | `convert_wiki_json` declares each header as a word | the header as the phrases of the main data (new `header_phrases`, `known_parts`, `column_type`), the row name column as `$row_name_out`, the key column compared strictly | a header with a space is a composition of phrases that the main data has |
| 2 | `src/test/resources/import/wikipedia/country-ISO-3166.json`, `currency-convert.json`, `currency.json` | the words of the headers | the output of the changed converter | the expected outputs of `import_tests` and the imported copy of the full load |
| 3 | `src/test/php/unit/import_tests.php`, `src/test/php/unit_read/phrase_data_read_tests.php` | the context "portfolio 040270501213" | the triple "parent portfolio" | the context of the bank csv is a triple of the main data |

## Changes that the expected changes might cause

| file | old | new | reason |
| --- | --- | --- | --- |
| `currency-convert.json`, `currency.json` | the words "Currency", "Growth rate" and the two proportion headers | "currency" (also as the "is a" of the 41 currencies), the triples "growth rate", "proportion of daily volume", "daily volume", "April 2019", "April 2022" with the words "proportion", "volume", "daily", "April", "rate" and "growth" | `with_known_phrases` declares the triples of the main data with the phrases that they link |
| `src/test/resources/import/portfolio_csv/bank_positions_sample.json` | the word "portfolio 040270501213" | the triple "parent portfolio" with the words "portfolio" and "parent", the "is part of" triples to it | regenerated by `assert_file` of `import_tests` |
| the database of the full load (`test_full_load.php`) | | other ids of the rows after `currency.json` | `TEST_DATA_FILES_NOT_REVIEWED` imports `currency.json`; no pinned id depends on it |
| `docs/json_findings.md` | the eight words of the request | no test data entry in "word with a space" | regenerated by the json validation |

## Unexpected changes

| file | old | new | reason |
| --- | --- | --- | --- |
