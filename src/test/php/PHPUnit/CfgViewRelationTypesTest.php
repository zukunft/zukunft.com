<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\helper\data_object;
use Zukunft\ZukunftCom\main\php\shared\types\view_relation_types;

/**
 * the view relation types of the type lists of a backend data object
 */
final class CfgViewRelationTypesTest extends TestCase
{

    private mixed $sys_keep = null;

    protected function setUp(): void
    {
        global $sys;
        $this->sys_keep = $sys ?? null;
        CfgSandboxFixture::set_system_cache();
    }

    protected function tearDown(): void
    {
        global $sys;
        $sys = $this->sys_keep;
    }

    public function test_view_relation_types_data_object(): void
    {
        $test_name = 'the view relation types of a data object are its preloaded list';
        $dto = new data_object(CfgSandboxFixture::user());
        $dto->typ_lst->mrl_typ->load_dummy();
        $mrl_lst = $dto->view_relation_types();
        $has_editor = $mrl_lst->has(view_relation_types::EDITOR_ID);
        $this->assertTrue($has_editor, $test_name);

        $test_name = 'a new data object has no view relation types';
        $dto = new data_object(CfgSandboxFixture::user());
        $mrl_lst = $dto->view_relation_types();
        $has_editor = $mrl_lst->has(view_relation_types::EDITOR_ID);
        $this->assertFalse($has_editor, $test_name);
    }

}
