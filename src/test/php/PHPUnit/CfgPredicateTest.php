<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\component\component_link;
use Zukunft\ZukunftCom\main\php\cfg\helper\type_list;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_link;
use Zukunft\ZukunftCom\main\php\cfg\sandbox\sandbox_predicated_link;
use Zukunft\ZukunftCom\main\php\cfg\view\term_view;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\types\component_link_types;
use Zukunft\ZukunftCom\main\php\shared\types\view_relation_types;

/**
 * the link type functions of each backend class that declares them, tested on an object of that class
 * a plain link stands for its own functions, because each child overwrites them
 */
final class CfgPredicateTest extends TestCase
{

    private mixed $previous_sys = null;

    protected function setUp(): void
    {
        global $sys;
        $this->previous_sys = $sys ?? null;
        CfgSandboxFixture::set_system_cache();
    }

    protected function tearDown(): void
    {
        global $sys;
        $sys = $this->previous_sys;
    }

    public function test_predicate_name(): void
    {
        $test_name = 'a link without child has no link type name';
        $lnk_typ_name = $this->plain_link()->predicate_name();
        $this->assertNull($lnk_typ_name, $test_name);

        $test_name = 'a link without child has no link type name even with a link type id';
        $lnk = $this->plain_link();
        $lnk->set_predicate_id(view_relation_types::ADD_ID);
        $lnk_typ_name = $lnk->predicate_name();
        $this->assertNull($lnk_typ_name, $test_name);

        $test_name = 'a predicated link without child logs the missing overwrite';
        global $sys;
        $this->plain_predicated_link()->predicate_name();
        $err_cnt = $sys->errors;
        $this->assertSame(1, $err_cnt, $test_name);

        $test_name = 'a predicated link without child names its class instead of a link type';
        $lnk_typ_name = $this->plain_predicated_link()->predicate_name();
        $this->assertStringContainsString(sandbox_predicated_link::class, $lnk_typ_name, $test_name);
    }

    public function test_get_predicate_code_id(): void
    {
        $test_name = 'a link without child has no link type code id';
        $lnk_code_id = $this->plain_link()->get_predicate_code_id();
        $this->assertNull($lnk_code_id, $test_name);

        $test_name = 'a link without child has no link type code id even with a link type id';
        $lnk = $this->plain_link();
        $lnk->set_predicate_id(view_relation_types::ADD_ID);
        $lnk_code_id = $lnk->get_predicate_code_id();
        $this->assertNull($lnk_code_id, $test_name);
    }

    public function test_set_predicate(): void
    {
        $test_name = 'the link type of a component link is set by its code id';
        $usr = CfgSandboxFixture::user();
        $cmp_lnk = new component_link($usr);
        $cmp_lnk->set_predicate(component_link_types::EXPRESSION);
        $lnk_code_id = $cmp_lnk->get_predicate_code_id();
        $this->assertSame(component_link_types::EXPRESSION, $lnk_code_id, $test_name);

        $test_name = 'an unknown link type of a component link is marked as not found';
        $cmp_lnk = new component_link($usr);
        $cmp_lnk->set_predicate(words::MATH);
        $lnk_typ_id = $cmp_lnk->predicate_id();
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $lnk_typ_id, $test_name);

        $test_name = 'the relation type of a view relation is set by its code id';
        $mrl = CfgSandboxFixture::view_relation($usr);
        $mrl->set_predicate(view_relation_types::EDITOR);
        $lnk_code_id = $mrl->get_predicate_code_id();
        $this->assertSame(view_relation_types::EDITOR, $lnk_code_id, $test_name);

        $test_name = 'an unknown relation type of a view relation is marked as not found';
        $mrl = CfgSandboxFixture::view_relation($usr);
        $mrl->set_predicate(words::MATH);
        $lnk_typ_id = $mrl->predicate_id();
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $lnk_typ_id, $test_name);

        $test_name = 'an unknown link type of a term view is marked as not found';
        $trm_msk = new term_view($usr);
        $trm_msk->set_predicate(words::MATH);
        $lnk_typ_id = $trm_msk->predicate_id();
        $this->assertSame(type_list::CODE_ID_NOT_FOUND, $lnk_typ_id, $test_name);
    }

    /**
     * @return sandbox_link a link without child, which does not know its link types
     */
    private function plain_link(): sandbox_link
    {
        return new sandbox_link(CfgSandboxFixture::user());
    }

    /**
     * @return sandbox_predicated_link a predicated link without child, which does not know its link types
     */
    private function plain_predicated_link(): sandbox_predicated_link
    {
        return new sandbox_predicated_link(CfgSandboxFixture::user());
    }

}
