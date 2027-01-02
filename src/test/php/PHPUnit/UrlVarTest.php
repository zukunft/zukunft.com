<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\const\paths;
use Zukunft\ZukunftCom\main\php\shared\const\refs;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;
use Zukunft\ZukunftCom\main\php\shared\url_var;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class UrlVarTest extends TestCase
{
    // a password or another secret value that must never be shown or logged
    private const string SECRET_VALUE = 'super-secret-value';
    // a url var name that url_var does not know
    private const string VAR_UNKNOWN = '__unknown__';
    // a url key that would end the html attribute and add a script
    private const string KEY_QUOTE = '"><script>';
    // the row number of a reference or triple row var that is split
    private const string ROW = '2';
    // the rows of the reference and triple row cases: a new row, a new row with an empty field,
    // an unchanged row, a changed row, a deleted row and a deleted row without reference
    private const int ROW_NEW = 1;
    private const int ROW_NEW_EMPTY = 2;
    private const int ROW_UNCHANGED = 3;
    private const int ROW_CHANGED = 4;
    private const int ROW_DELETED = 5;
    private const int ROW_DELETED_NO_REF = 6;
    // the system views of a pod whose views are loaded, here only the word edit view
    private const array LOADED_VIEWS = [views::WORD_EDIT_ID => views::WORD_EDIT];

    // the frontend cache and the system object of the request, which a test replaces by stubs with the loaded views
    private mixed $ui_sys_before = null;
    private mixed $sys_before = null;

    protected function setUp(): void
    {
        global $ui_sys;
        global $sys;
        $this->ui_sys_before = $ui_sys ?? null;
        $this->sys_before = $sys ?? null;
    }

    protected function tearDown(): void
    {
        global $ui_sys;
        global $sys;
        $ui_sys = $this->ui_sys_before;
        $sys = $this->sys_before;
    }

    public function test_without_secrets_masks_secret_keys_only(): void
    {
        $test_name = 'only the secret url vars are masked and the input is unchanged';
        $raw = [
            url_var::NAME => word_names::ZH,
            url_var::SECRET_VARS[0] => self::SECRET_VALUE,
        ];
        $masked = url_var::without_secrets($raw);
        $this->assertSame(word_names::ZH, $masked[url_var::NAME], $test_name);
        $this->assertSame(url_var::SECRET_MASK, $masked[url_var::SECRET_VARS[0]], $test_name);
        $this->assertSame(self::SECRET_VALUE, $raw[url_var::SECRET_VARS[0]], $test_name);
    }

    public function test_back_par_and_without_back(): void
    {
        $test_name = 'the back parameters are selected';
        $url = [
            url_var::MASK => views::RESULT_ID,
            url_var::ID => 1,
            url_var::BACK . url_var::MASK => views::TABLE_ID,
            url_var::BACK . url_var::ID => words::CHF_ID,
        ];
        $back = url_var::back_par($url);
        $this->assertSame([
            url_var::BACK . url_var::MASK => views::TABLE_ID,
            url_var::BACK . url_var::ID => words::CHF_ID,
        ], $back, $test_name);

        $test_name = 'the back parameters are removed';
        $rest = url_var::without_back($url);
        $this->assertSame([
            url_var::MASK => views::RESULT_ID,
            url_var::ID => 1,
        ], $rest, $test_name);
    }

    public function test_back_par_refused(): void
    {
        $test_name = 'a back var with a list or with a quote in the key is no hidden field';
        $url = [
            url_var::MASK => views::RESULT_ID,
            url_var::BACK . url_var::MASK => [views::TABLE_ID],
            url_var::BACK . self::KEY_QUOTE => '',
            url_var::BACK . url_var::CONFIG_PART => words::CHF_ID,
        ];
        $back = url_var::back_par($url);
        // the key has only digits, so php converts it to a number
        $this->assertSame([(int)(url_var::BACK . url_var::CONFIG_PART) => words::CHF_ID], $back, $test_name);

        $test_name = '... and does not stay in the url of the page';
        $rest = url_var::without_back($url);
        $this->assertSame([url_var::MASK => views::RESULT_ID], $rest, $test_name);
    }

    public function test_is_url_key(): void
    {
        $test_name = 'the key of an url var is accepted, also if php has converted it to a number';
        foreach ([url_var::MASK, (int)url_var::EXCLUDED, url_var::UNLINK_PHRASE] as $key) {
            $this->assertTrue(url_var::is_url_key($key), $test_name);
        }

        $test_name = '... but not a key that can end the html attribute';
        foreach ([self::KEY_QUOTE, '', url_var::MASK . "\n"] as $key) {
            $this->assertFalse(url_var::is_url_key($key), $test_name);
        }
    }

    public function test_name_of_formula_editor(): void
    {
        $test_name = 'the formula editor requests a phrase by the url var that the api reads';
        $script = file_get_contents(paths::SCRIPT_RES . 'formula_editor.js');
        $this->assertStringContainsString("API_PHRASE_DATA + '?" . url_var::NAME . "='", $script, $test_name);
    }

    public function test_split_prefix_and_split_ref_row(): void
    {
        $test_name = 'a prefixed var is split into prefix and name';
        $parts = url_var::split_prefix(url_var::BACK . url_var::MASK);
        $this->assertSame([url_var::BACK, url_var::MASK], $parts, $test_name);

        $test_name = 'a var without prefix gets an empty prefix';
        $parts = url_var::split_prefix(url_var::MASK);
        $this->assertSame(['', url_var::MASK], $parts, $test_name);

        $test_name = 'a reference row var is split into prefix, field and row';
        $parts = url_var::split_ref_row(url_var::REF_ROW . url_var::EXTERNAL_KEY . self::ROW);
        $this->assertSame([url_var::REF_ROW, url_var::EXTERNAL_KEY, self::ROW], $parts, $test_name);

        $test_name = 'a previous reference row var keeps the previous value prefix';
        $parts = url_var::split_ref_row(url_var::PRE . url_var::REF_ROW . url_var::EXTERNAL_KEY . self::ROW);
        $this->assertSame([url_var::PRE . url_var::REF_ROW, url_var::EXTERNAL_KEY, self::ROW], $parts, $test_name);

        $test_name = 'a triple row var is split into prefix, field and row';
        $parts = url_var::split_ref_row(url_var::TRIPLE_ROW . url_var::PHRASE_TO . self::ROW);
        $this->assertSame([url_var::TRIPLE_ROW, url_var::PHRASE_TO, self::ROW], $parts, $test_name);
    }

    public function test_ref_rows_filters_unchanged_and_incomplete_rows(): void
    {
        $test_name = 'unchanged and incomplete reference rows are filtered';
        $rows = [
            self::ROW_NEW => [
                url_var::ACTION => url_var::CRUD_CREATE,
                url_var::EXTERNAL_KEY => refs::HEALTH_WIKIDATA_KEY,
            ],
            self::ROW_NEW_EMPTY => [url_var::ACTION => url_var::CRUD_CREATE, url_var::EXTERNAL_KEY => ''],
            self::ROW_UNCHANGED => [
                url_var::ACTION => url_var::CRUD_UPDATE,
                url_var::REF => refs::GENEVA_ID,
                url_var::EXTERNAL_KEY => refs::GENEVA_KEY,
            ],
            self::ROW_CHANGED => [
                url_var::ACTION => url_var::CRUD_UPDATE,
                url_var::REF => refs::ZURICH_CANTON_WIKIDATA_ID,
                url_var::EXTERNAL_KEY => refs::CHANGE_NEW_KEY,
            ],
            self::ROW_DELETED => [
                url_var::ACTION => url_var::CRUD_DELETE,
                url_var::REF => refs::ZURICH_CANTON_WIKIPEDIA_ID,
            ],
            self::ROW_DELETED_NO_REF => [url_var::ACTION => url_var::CRUD_DELETE],
        ];
        $pre = [
            self::ROW_UNCHANGED => [url_var::EXTERNAL_KEY => refs::GENEVA_KEY],
            self::ROW_CHANGED => [url_var::EXTERNAL_KEY => refs::CHANGE_OLD_KEY],
        ];
        $url = url_var::ref_row_url_array($rows, $pre);
        $ref_rows = url_var::ref_rows($url);
        $this->assertSame([
            self::ROW_NEW => $rows[self::ROW_NEW],
            self::ROW_CHANGED => $rows[self::ROW_CHANGED],
            self::ROW_DELETED => $rows[self::ROW_DELETED],
        ], $ref_rows, $test_name);

        $test_name = 'a removed reference row and its previous values are gone';
        $removed = url_var::without_ref_row($url, self::ROW_CHANGED);
        $this->assertArrayNotHasKey(url_var::REF_ROW . url_var::EXTERNAL_KEY . self::ROW_CHANGED, $removed, $test_name);
        $this->assertArrayNotHasKey(
            url_var::PRE . url_var::REF_ROW . url_var::EXTERNAL_KEY . self::ROW_CHANGED,
            $removed,
            $test_name
        );
        $test_name = 'a removed reference row and its previous values are gone and the other rows are kept';
        $this->assertArrayHasKey(url_var::REF_ROW . url_var::EXTERNAL_KEY . self::ROW_NEW, $removed, $test_name);
    }

    public function test_triple_rows_and_prefixed_vars(): void
    {
        $test_name = 'only the complete triple rows are selected';
        $url = [
            url_var::TRIPLE_ROW . url_var::ACTION . self::ROW_NEW => url_var::CRUD_CREATE,
            url_var::TRIPLE_ROW . url_var::VERB . self::ROW_NEW => verbs::IS_ID,
            url_var::TRIPLE_ROW . url_var::PHRASE_TO . self::ROW_NEW => word_names::CITY,
            url_var::TRIPLE_ROW . url_var::ACTION . self::ROW_NEW_EMPTY => url_var::CRUD_CREATE,
            url_var::TRIPLE_ROW . url_var::PHRASE_TO . self::ROW_NEW_EMPTY => '',
            url_var::BACK . url_var::MASK => views::TABLE_ID,
            url_var::BACK . url_var::ID => words::CHF_ID,
        ];
        $triples = url_var::triple_rows($url);
        $this->assertSame([
            self::ROW_NEW => [
                url_var::ACTION => url_var::CRUD_CREATE,
                url_var::VERB => verbs::IS_ID,
                url_var::PHRASE_TO => word_names::CITY,
            ],
        ], $triples, $test_name);

        $test_name = 'the vars with the back prefix are selected without the prefix';
        $back = url_var::prefixed_vars($url, url_var::BACK);
        $this->assertSame([
            url_var::MASK => views::TABLE_ID,
            url_var::ID => words::CHF_ID,
        ], $back, $test_name);
    }

    public function test_action_step_std_to_human_and_export_flags(): void
    {
        $test_name = 'a save or fill action asks for a confirmation';
        $this->assertSame(url_var::STEP_CONFIRM, url_var::action_step(url_var::ACTION_SAVE), $test_name);
        $this->assertSame(url_var::STEP_CONFIRM, url_var::action_step(url_var::ACTION_FILL), $test_name);

        $test_name = 'a confirm action is confirmed';
        $this->assertSame(url_var::STEP_CONFIRMED, url_var::action_step(url_var::ACTION_CONFIRM), $test_name);

        $test_name = 'a cancel action is cancelled';
        $this->assertSame(url_var::STEP_CANCEL, url_var::action_step(url_var::ACTION_CANCEL), $test_name);

        $test_name = 'a show action stays at the base step';
        $this->assertSame(url_var::STEP_BASE, url_var::action_step(url_var::ACTION_SHOW), $test_name);

        $test_name = 'a standard var name has a human name';
        $this->assertSame(url_var::NAME_HUMAN, url_var::std_to_human(url_var::NAME), $test_name);

        $test_name = 'an unknown var name has no human name';
        $this->assertSame('', url_var::std_to_human(self::VAR_UNKNOWN), $test_name);

        $test_name = 'the csv export is requested by its flag';
        $this->assertTrue(url_var::is_csv_export([url_var::DISPLAY_LIST_CSV => url_var::TRUE]), $test_name);

        $test_name = 'no csv export without its flag';
        $this->assertFalse(url_var::is_csv_export([]), $test_name);

        $test_name = 'the file export is requested by its flag';
        $this->assertTrue(url_var::is_file_export([url_var::EXPORT_FILE => url_var::TRUE]), $test_name);

        $test_name = 'no file export without its flag';
        $this->assertFalse(url_var::is_file_export([]), $test_name);

        $test_name = 'the unmatched rows are shown by their flag';
        $this->assertTrue(url_var::show_unmatched([url_var::DISPLAY_LIST_UNMATCHED => url_var::TRUE]), $test_name);

        $test_name = 'the unmatched rows are hidden without their flag';
        $this->assertFalse(url_var::show_unmatched([]), $test_name);

        $test_name = 'the variance is shown by default without its flag';
        $this->assertTrue(url_var::show_variance([], true), $test_name);

        $test_name = 'the variance is hidden if its flag is switched off';
        $variance = url_var::show_variance([url_var::DISPLAY_LIST_VARIANCE => url_var::FALSE], true);
        $this->assertFalse($variance, $test_name);

        $test_name = 'the variance is shown by its flag if hidden by default';
        $variance = url_var::show_variance([url_var::DISPLAY_LIST_VARIANCE => url_var::TRUE], false);
        $this->assertTrue($variance, $test_name);
    }

    public function test_view_id(): void
    {
        $test_name = 'the id of a view that the frontend has loaded is found by its code id';
        global $ui_sys;
        global $sys;
        $sys = null;
        $ui_sys = (object)['typ_lst_cache' => $this->type_cache(self::LOADED_VIEWS)];
        $msk_id = url_var::view_id(views::WORD_EDIT);
        $this->assertSame(views::WORD_EDIT_ID, $msk_id, $test_name);

        $test_name = 'the id of a view that the backend has loaded is found by its code id';
        $ui_sys = null;
        $sys = (object)['typ_lst' => $this->type_cache(self::LOADED_VIEWS)];
        $msk_id = url_var::view_id(views::WORD_EDIT);
        $this->assertSame(views::WORD_EDIT_ID, $msk_id, $test_name);

        $test_name = 'a view that is not loaded has no id';
        $msk_id = url_var::view_id(views::WORD_DEL);
        $this->assertSame(0, $msk_id, $test_name);

        $test_name = 'no view has an id if the views are not loaded';
        $sys = null;
        $msk_id = url_var::view_id(views::WORD_EDIT);
        $this->assertSame(0, $msk_id, $test_name);
    }

    public function test_is_view_unknown(): void
    {
        // without the loaded views an id can be any view
        $test_name = 'a view id is unknown if the views are not loaded';
        global $ui_sys;
        global $sys;
        $ui_sys = null;
        $sys = null;
        $unknown = url_var::is_view_unknown(views::WORD_EDIT_ID);
        $this->assertTrue($unknown, $test_name);

        $test_name = 'a view id is known if the views are loaded';
        $ui_sys = (object)['typ_lst_cache' => $this->type_cache(self::LOADED_VIEWS)];
        $unknown = url_var::is_view_unknown(views::WORD_EDIT_ID);
        $this->assertFalse($unknown, $test_name);

        $test_name = 'a view code id is no unknown view id';
        $ui_sys = null;
        $unknown = url_var::is_view_unknown(views::WORD_EDIT);
        $this->assertFalse($unknown, $test_name);
    }

    /**
     * @param array $msk_code_ids the code id of each system view by its database id
     * @return object a stub of the type cache that has loaded these system views
     */
    private function type_cache(array $msk_code_ids): object
    {
        return new class ($msk_code_ids) {
            public function __construct(private readonly array $msk_code_ids)
            {
            }

            public function view_code_ids(): array
            {
                return $this->msk_code_ids;
            }
        };
    }
}
