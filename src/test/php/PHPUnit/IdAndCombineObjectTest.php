<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\helper\CombineObject;
use Zukunft\ZukunftCom\main\php\shared\helper\IdObject;
use Zukunft\ZukunftCom\main\php\shared\helper\TextIdObject;

final class IdAndCombineObjectTest extends TestCase
{

    // a text that is used as the unique key of a text id object
    private const string TEXT_ID = 'key-99';

    public function test_id_object_hooks_reset_and_clone(): void
    {
        $test_name = 'a new id object has the id zero';
        $obj = new IdObject();
        $this->assertSame(0, $obj->id, $test_name);
        $this->assertSame(0, $obj->id(), $test_name);

        $test_name = 'the id set via the property is returned';
        $obj->id = words::CHF_ID;
        $this->assertSame(words::CHF_ID, $obj->id, $test_name);
        $this->assertSame(words::CHF_ID, $obj->id(), $test_name);

        $test_name = 'a full clone is a new object with the same id';
        $copy = $obj->clone_all();
        $this->assertNotSame($obj, $copy, $test_name);
        $this->assertSame(words::CHF_ID, $copy->id(), $test_name);

        $test_name = 'a reset clone is a new object without id';
        $reset_copy = $obj->clone_reset();
        $this->assertNotSame($obj, $reset_copy, $test_name);
        $this->assertSame(0, $reset_copy->id(), $test_name);

        // original instance must stay unchanged
        $test_name = '... and the original object keeps its id';
        $this->assertSame(words::CHF_ID, $obj->id(), $test_name);

        $test_name = 'a reset removes the id';
        $obj->reset();
        $this->assertSame(0, $obj->id(), $test_name);
    }

    public function test_combine_object_wrapping_id_and_text_id_objects(): void
    {
        $test_name = 'a combine object of an id object without id has no id';
        $id_obj = new IdObject();
        $combined = new CombineObject($id_obj);
        $this->assertSame($id_obj, $combined->obj(), $test_name);
        $this->assertSame(0, $combined->id(), $test_name);
        $this->assertFalse($combined->has_id(), $test_name);

        $test_name = 'the id set via the combine object is set in the id object';
        $combined->set_id(words::CH_ID);
        $this->assertSame(words::CH_ID, $combined->id(), $test_name);
        $this->assertSame(words::CH_ID, $id_obj->id(), $test_name);
        $this->assertTrue($combined->has_id(), $test_name);

        $test_name = 'a reset combine object has no id';
        $combined->reset();
        $this->assertSame(0, $combined->id(), $test_name);
        $this->assertFalse($combined->has_id(), $test_name);

        $test_name = 'a combine object of a text id object has the text id';
        $text_obj = new TextIdObject();
        $text_obj->id = self::TEXT_ID;
        $combined->set_obj($text_obj);
        $this->assertSame($text_obj, $combined->obj(), $test_name);
        $this->assertSame(self::TEXT_ID, $combined->id(), $test_name);
        $this->assertTrue($combined->has_id(), $test_name);
    }

}
