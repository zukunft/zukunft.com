<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\url_var;

final class UrlVarTest extends TestCase
{
    public function test_without_secrets_masks_secret_keys_only(): void
    {
        $raw = [
            url_var::NAME => 'Zurich',
            url_var::SECRET_VARS[0] => 'super-secret-value',
        ];

        $masked = url_var::without_secrets($raw);

        $this->assertSame('Zurich', $masked[url_var::NAME]);
        $this->assertSame(url_var::SECRET_MASK, $masked[url_var::SECRET_VARS[0]]);
        $this->assertSame('super-secret-value', $raw[url_var::SECRET_VARS[0]]);
    }

    public function test_back_par_and_without_back(): void
    {
        $url = [
            url_var::MASK => 9,
            url_var::ID => 1,
            url_var::BACK . url_var::MASK => 2,
            url_var::BACK . url_var::ID => 42,
        ];

        $this->assertSame([
            url_var::BACK . url_var::MASK => 2,
            url_var::BACK . url_var::ID => 42,
        ], url_var::back_par($url));

        $this->assertSame([
            url_var::MASK => 9,
            url_var::ID => 1,
        ], url_var::without_back($url));
    }

    public function test_split_prefix_and_split_ref_row(): void
    {
        $this->assertSame([url_var::BACK, url_var::MASK], url_var::split_prefix(url_var::BACK . url_var::MASK));
        $this->assertSame(['', url_var::MASK], url_var::split_prefix(url_var::MASK));

        $this->assertSame(
            [url_var::REF_ROW, url_var::EXTERNAL_KEY, '2'],
            url_var::split_ref_row(url_var::REF_ROW . url_var::EXTERNAL_KEY . '2')
        );
        $this->assertSame(
            [url_var::PRE . url_var::REF_ROW, url_var::EXTERNAL_KEY, '2'],
            url_var::split_ref_row(url_var::PRE . url_var::REF_ROW . url_var::EXTERNAL_KEY . '2')
        );
        $this->assertSame(
            [url_var::TRIPLE_ROW, url_var::PHRASE_TO, '1'],
            url_var::split_ref_row(url_var::TRIPLE_ROW . url_var::PHRASE_TO . '1')
        );
    }

    public function test_ref_rows_filters_unchanged_and_incomplete_rows(): void
    {
        $rows = [
            1 => [url_var::ACTION => url_var::CRUD_CREATE, url_var::EXTERNAL_KEY => 'Q71'],
            2 => [url_var::ACTION => url_var::CRUD_CREATE, url_var::EXTERNAL_KEY => ''],
            3 => [url_var::ACTION => url_var::CRUD_UPDATE, url_var::REF => 10, url_var::EXTERNAL_KEY => 'Q72'],
            4 => [url_var::ACTION => url_var::CRUD_UPDATE, url_var::REF => 11, url_var::EXTERNAL_KEY => 'Q99'],
            5 => [url_var::ACTION => url_var::CRUD_DELETE, url_var::REF => 12],
            6 => [url_var::ACTION => url_var::CRUD_DELETE],
        ];
        $pre = [
            3 => [url_var::EXTERNAL_KEY => 'Q72'],
            4 => [url_var::EXTERNAL_KEY => 'Q98'],
        ];
        $url = url_var::ref_row_url_array($rows, $pre);

        $this->assertSame([
            1 => $rows[1],
            4 => $rows[4],
            5 => $rows[5],
        ], url_var::ref_rows($url));

        $removed = url_var::without_ref_row($url, 4);
        $this->assertArrayNotHasKey(url_var::REF_ROW . url_var::EXTERNAL_KEY . '4', $removed);
        $this->assertArrayNotHasKey(url_var::PRE . url_var::REF_ROW . url_var::EXTERNAL_KEY . '4', $removed);
        $this->assertArrayHasKey(url_var::REF_ROW . url_var::EXTERNAL_KEY . '1', $removed);
    }

    public function test_triple_rows_and_prefixed_vars(): void
    {
        $url = [
            url_var::TRIPLE_ROW . url_var::ACTION . '1' => url_var::CRUD_CREATE,
            url_var::TRIPLE_ROW . url_var::VERB . '1' => 2,
            url_var::TRIPLE_ROW . url_var::PHRASE_TO . '1' => 'city',
            url_var::TRIPLE_ROW . url_var::ACTION . '2' => url_var::CRUD_CREATE,
            url_var::TRIPLE_ROW . url_var::PHRASE_TO . '2' => '',
            url_var::BACK . url_var::MASK => 5,
            url_var::BACK . url_var::ID => 7,
        ];

        $this->assertSame([
            1 => [
                url_var::ACTION => url_var::CRUD_CREATE,
                url_var::VERB => 2,
                url_var::PHRASE_TO => 'city',
            ],
        ], url_var::triple_rows($url));

        $this->assertSame([
            url_var::MASK => 5,
            url_var::ID => 7,
        ], url_var::prefixed_vars($url, url_var::BACK));
    }

    public function test_action_step_std_to_human_and_export_flags(): void
    {
        $this->assertSame(url_var::STEP_CONFIRM, url_var::action_step(url_var::ACTION_SAVE));
        $this->assertSame(url_var::STEP_CONFIRM, url_var::action_step(url_var::ACTION_FILL));
        $this->assertSame(url_var::STEP_CONFIRMED, url_var::action_step(url_var::ACTION_CONFIRM));
        $this->assertSame(url_var::STEP_CANCEL, url_var::action_step(url_var::ACTION_CANCEL));
        $this->assertSame(url_var::STEP_BASE, url_var::action_step(url_var::ACTION_SHOW));

        $this->assertSame(url_var::NAME_HUMAN, url_var::std_to_human(url_var::NAME));
        $this->assertSame('', url_var::std_to_human('__unknown__'));

        $this->assertTrue(url_var::is_csv_export([url_var::DISPLAY_LIST_CSV => url_var::TRUE]));
        $this->assertFalse(url_var::is_csv_export([]));
        $this->assertTrue(url_var::is_file_export([url_var::EXPORT_FILE => url_var::TRUE]));
        $this->assertFalse(url_var::is_file_export([]));
        $this->assertTrue(url_var::show_unmatched([url_var::DISPLAY_LIST_UNMATCHED => url_var::TRUE]));
        $this->assertFalse(url_var::show_unmatched([]));
        $this->assertTrue(url_var::show_variance([], true));
        $this->assertFalse(url_var::show_variance([url_var::DISPLAY_LIST_VARIANCE => '0'], true));
        $this->assertTrue(url_var::show_variance([url_var::DISPLAY_LIST_VARIANCE => url_var::TRUE], false));
    }
}
