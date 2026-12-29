<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\helper\CombineObject;
use Zukunft\ZukunftCom\main\php\shared\helper\IdObject;
use Zukunft\ZukunftCom\main\php\shared\helper\TextIdObject;

final class IdAndCombineObjectTest extends TestCase
{

    public function test_id_object_hooks_reset_and_clone(): void
    {
        $obj = new IdObject();
        $this->assertSame(0, $obj->id);
        $this->assertSame(0, $obj->id());

        $obj->id = 77;
        $this->assertSame(77, $obj->id);
        $this->assertSame(77, $obj->id());

        $copy = $obj->clone_all();
        $this->assertNotSame($obj, $copy);
        $this->assertSame(77, $copy->id());

        $reset_copy = $obj->clone_reset();
        $this->assertNotSame($obj, $reset_copy);
        $this->assertSame(0, $reset_copy->id());
        // original instance must stay unchanged
        $this->assertSame(77, $obj->id());

        $obj->reset();
        $this->assertSame(0, $obj->id());
    }

    public function test_combine_object_wrapping_id_and_text_id_objects(): void
    {
        $id_obj = new IdObject();
        $combined = new CombineObject($id_obj);
        $this->assertSame($id_obj, $combined->obj());
        $this->assertSame(0, $combined->id());
        $this->assertFalse($combined->has_id());

        $combined->set_id(15);
        $this->assertSame(15, $combined->id());
        $this->assertSame(15, $id_obj->id());
        $this->assertTrue($combined->has_id());

        $combined->reset();
        $this->assertSame(0, $combined->id());
        $this->assertFalse($combined->has_id());

        $text_obj = new TextIdObject();
        $text_obj->id = 'key-99';
        $combined->set_obj($text_obj);
        $this->assertSame($text_obj, $combined->obj());
        $this->assertSame('key-99', $combined->id());
        $this->assertTrue($combined->has_id());
    }

}
