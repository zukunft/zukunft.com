<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\view\view;
use Zukunft\ZukunftCom\main\php\cfg\view\view_relation;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\types\view_relation_types;

final class CfgViewRelationTest extends TestCase
{
    private mixed $previous_sys = null;

    protected function setUp(): void
    {
        global $sys;
        $this->previous_sys = $sys ?? null;
        $sys = CfgViewFixture::system_with_types();
    }

    protected function tearDown(): void
    {
        global $sys;
        $sys = $this->previous_sys;
    }

    public function test_relation_type(): void
    {
        $test_name = 'the relation type set by its code id gives the id of the type';
        $mrl = new view_relation(new user());
        $mrl->set_relation_type(view_relation_types::EDITOR);
        $rel_typ_id = $mrl->relation_type_id();
        $this->assertSame(view_relation_types::EDITOR_ID, $rel_typ_id, $test_name);

        $test_name = 'a reset relation has no relation type id';
        $mrl = new view_relation(new user());
        $mrl->reset(true);
        $rel_typ_id = $mrl->relation_type_id();
        $this->assertNull($rel_typ_id, $test_name);

        $test_name = 'the relation type of a new relation is named by the default type';
        $mrl = new view_relation(new user());
        $rel_typ_name = $mrl->predicate_name();
        $this->assertSame(view_relation_types::ADD_NAME, $rel_typ_name, $test_name);

        $test_name = 'a reset relation has no relation type name';
        $mrl = new view_relation(new user());
        $mrl->reset(true);
        $rel_typ_name = $mrl->predicate_name();
        $this->assertSame('', $rel_typ_name, $test_name);

        $test_name = 'the relation type code id of an editor relation';
        $mrl = new view_relation(new user());
        $mrl->set_relation_type(view_relation_types::EDITOR);
        $rel_code_id = $mrl->get_predicate_code_id();
        $this->assertSame(view_relation_types::EDITOR, $rel_code_id, $test_name);

        $test_name = 'a reset relation has no relation type code id';
        $mrl = new view_relation(new user());
        $mrl->reset(true);
        $rel_code_id = $mrl->get_predicate_code_id();
        $this->assertNull($rel_code_id, $test_name);
    }

    public function test_set_parent(): void
    {
        $test_name = 'the parent view of the relation gives its id';
        $usr = new user();
        $prt = new view($usr);
        $prt->set(views::START_ID, views::START_NAME);
        $mrl = new view_relation($usr);
        $mrl->set_parent($prt);
        $prt_id = $mrl->from_id();
        $this->assertSame(views::START_ID, $prt_id, $test_name);

        $test_name = 'a parent view without id leaves the parent id of the relation zero';
        $usr = new user();
        $prt = new view($usr);
        $prt->set_name(views::START_NAME);
        $mrl = new view_relation($usr);
        $mrl->set_parent($prt);
        $prt_id = $mrl->from_id();
        $this->assertSame(0, $prt_id, $test_name);
    }

    public function test_set_child(): void
    {
        $test_name = 'the child view of the relation gives its id';
        $usr = new user();
        $cld = new view($usr);
        $cld->set(views::WORD_ID, views::WORD_NAME);
        $mrl = new view_relation($usr);
        $mrl->set_child($cld);
        $cld_id = $mrl->to_id();
        $this->assertSame(views::WORD_ID, $cld_id, $test_name);

        $test_name = 'a child view without id leaves the child id of the relation zero';
        $usr = new user();
        $cld = new view($usr);
        $cld->set_name(views::WORD_NAME);
        $mrl = new view_relation($usr);
        $mrl->set_child($cld);
        $cld_id = $mrl->to_id();
        $this->assertSame(0, $cld_id, $test_name);
    }

}
