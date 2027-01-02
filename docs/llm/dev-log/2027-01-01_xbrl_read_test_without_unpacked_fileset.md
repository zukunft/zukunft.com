# the PHPUnit test of the XBRL folder read in the ci (2027-01-01)

On branch `667-review-testing-setup`; "Unexpected changes" stays empty until the developer has run the tests.

## Request

"see /docs/llm/coding.md and can you fix this '... vendor/bin/phpunit ... 1)
CfgImportConvertXbrlReadTest::test_read_instance_xml_from_folder the instance document is read out of the unpacked
fileset Failed asserting that '' [ASCII](length: 0) contains "<xbrl" ... CfgImportConvertXbrlReadTest.php:43'"

### Findings of the llm

- the test read `abb-20131231.xml` from the fileset folder of the test resources, but `.gitignore` excludes the
  `*.xml` and `*.xsd` files of this folder except `sample.xml`, because the convert tests unpack them from the
  committed zip; so the file exists only on a machine where such a test has run, and never in a new checkout of the ci
- reproduced in a clean `git archive HEAD` copy: the old test fails there with the same message, the new one passes
- `sample.xml` is no replacement, because it is a reduced facts snippet without the `<xbrl` root tag
- the negative test read `../abb-20131231.xml`, which also without the check of the folder part would be empty,
  because no such file exists

### Decisions of the llm

- the test unpacks the zip itself with `import_convert_xbrl::unzip` to `sys_get_temp_dir()` with a unique suffix,
  like the unpack test of `import_tests`, because the web user of an install cannot write to the test resources
- `tearDown` removes the unpacked folder, so also a failed assert leaves no folder behind
- the negative path leads back to the same instance document via the parent folder, so only the check of the folder
  part in `read_instance_xml_from_folder` makes the result empty

## Changes

| file | change | reason |
|---|---|---|
| `src/test/php/PHPUnit/CfgImportConvertXbrlReadTest.php` | `test_read_instance_xml_from_folder` reads from the folder that it unpacks; + `tearDown` and `$unpacked`; `FILE_OUTSIDE` → `PARENT_FOLDER` with a path to the existing instance document | the ci has no unpacked fileset |

## Unexpected changes

| file | change | reason |
|---|---|---|
