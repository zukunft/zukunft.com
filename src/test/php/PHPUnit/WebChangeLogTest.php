<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\enum\change_tables;
use Zukunft\ZukunftCom\main\php\web\log\change_log;
use Zukunft\ZukunftCom\main\php\web\types\type_lists;
use Zukunft\ZukunftCom\main\php\web\user\user_message;

final class WebChangeLogTest extends TestCase
{
    // the id of the changed description field in the field cache of this test
    private const int FIELD_DESCRIPTION_ID = 2;
    // the code id of a changed field is the table id followed by the field name
    private const string FIELD_DESCRIPTION_CODE_ID = change_tables::WORD_ID . fields::FLD_DESCRIPTION;

    private mixed $previousUiSys = null;
    private mixed $previousSys = null;

    protected function setUp(): void
    {
        global $ui_sys, $sys;
        $this->previousUiSys = $ui_sys ?? null;
        $this->previousSys = $sys ?? null;
        $ui_sys = (object)['typ_lst_cache' => $this->change_field_cache()];
    }

    protected function tearDown(): void
    {
        global $ui_sys, $sys;
        $ui_sys = $this->previousUiSys;
        $sys = $this->previousSys;
    }

    public function test_field_code_id(): void
    {
        $test_name = 'the code id of the changed field is taken from the field cache';
        $cng = new change_log();
        $cng->field_id = self::FIELD_DESCRIPTION_ID;
        $code_id = $cng->field_code_id();
        $this->assertSame(self::FIELD_DESCRIPTION_CODE_ID, $code_id, $test_name);

        $test_name = 'a change without field has no field code id';
        $cng = new change_log();
        $code_id = $cng->field_code_id();
        $this->assertSame('', $code_id, $test_name);
    }

    public function test_field_name(): void
    {
        $test_name = 'the field name is the field code id without the table id';
        $cng = new change_log();
        $cng->field_id = self::FIELD_DESCRIPTION_ID;
        $fld_name = $cng->field_name();
        $this->assertSame(fields::FLD_DESCRIPTION, $fld_name, $test_name);

        $test_name = 'a change of a field that is not in the cache has no field name and is logged';
        global $sys;
        // the miss is logged, which needs the db consts of env.php, so a busy log writer drops it
        $sys = (object)['log_writing' => true, 'log_dropped' => 0];
        $cng = new change_log();
        $cng->field_id = change_tables::WORD_ID;
        $fld_name = $cng->field_name();
        $dropped = $sys->log_dropped;
        $this->assertSame('', $fld_name, $test_name);
        $this->assertGreaterThan(0, $dropped, $test_name);
    }

    /**
     * @return type_lists the type cache with only the description field of a word
     */
    private function change_field_cache(): type_lists
    {
        $msg = new user_message(); // not reported: a fixture, whose code ids the asserts read
        $typ_lst = new type_lists();
        $typ_lst->set_change_field_list([
            WebSmallFixture::type_json(
                self::FIELD_DESCRIPTION_ID, self::FIELD_DESCRIPTION_CODE_ID, fields::FLD_DESCRIPTION),
        ], $msg);
        return $typ_lst;
    }
}
