<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\helper\TextIdObject;
use Zukunft\ZukunftCom\main\php\shared\json_fields;

final class JsonFieldsAndTextIdTest extends TestCase
{

    // a json field that json_fields does not map to a db field
    private const string FIELD_UNKNOWN = 'custom_field';
    // a text that is used as the unique key of a text id object
    private const string TEXT_ID = 'abc-123';

    public function test_json_field_to_db_field_mappings_and_passthrough(): void
    {
        $test_name = 'the export verb field is the verb db field';
        $this->assertSame(json_fields::VERB, json_fields::json_field_to_db_field(json_fields::EX_VERB), $test_name);

        $test_name = 'the user and the user name field are the user id db field';
        $this->assertSame(json_fields::USER_ID, json_fields::json_field_to_db_field(json_fields::USR), $test_name);
        $db_field = json_fields::json_field_to_db_field(json_fields::USER_NAME);
        $this->assertSame(json_fields::USER_ID, $db_field, $test_name);

        $test_name = 'the type name field is the type db field';
        $this->assertSame(json_fields::TYPE, json_fields::json_field_to_db_field(json_fields::TYPE_NAME), $test_name);

        $test_name = 'the name and the values field are used unchanged as db field';
        $this->assertSame(json_fields::NAME, json_fields::json_field_to_db_field(json_fields::NAME), $test_name);
        $this->assertSame(json_fields::VALUES, json_fields::json_field_to_db_field(json_fields::VALUES), $test_name);

        $test_name = 'an unknown field is used unchanged as db field';
        $db_field = json_fields::json_field_to_db_field(self::FIELD_UNKNOWN);
        $this->assertSame(self::FIELD_UNKNOWN, $db_field, $test_name);
    }

    public function test_text_id_object_hooks_reset_and_clone(): void
    {
        $test_name = 'a new text id object has the id zero and needs a backend update';
        $obj = new TextIdObject();
        $this->assertSame(0, $obj->id, $test_name);
        $this->assertTrue($obj->needs_backend_update(), $test_name);

        $test_name = 'a number can be set as id';
        $obj->id = words::CHF_ID;
        $this->assertSame(words::CHF_ID, $obj->id, $test_name);

        $test_name = 'a text can be set as id';
        $obj->id = self::TEXT_ID;
        $this->assertSame(self::TEXT_ID, $obj->id, $test_name);

        $test_name = 'a full clone is a new object with the same text id';
        $copy = $obj->clone_all();
        $this->assertNotSame($obj, $copy, $test_name);
        $this->assertSame(self::TEXT_ID, $copy->id, $test_name);

        $test_name = 'a reset clone is a new object without id that needs a backend update';
        $reset_copy = $obj->clone_reset();
        $this->assertNotSame($obj, $reset_copy, $test_name);
        $this->assertSame(0, $reset_copy->id, $test_name);
        $this->assertTrue($reset_copy->needs_backend_update(), $test_name);

        // original instance must remain unchanged
        $test_name = '... and the original object keeps its text id';
        $this->assertSame(self::TEXT_ID, $obj->id, $test_name);

        $test_name = 'a reset removes the id and needs a backend update';
        $obj->reset();
        $this->assertSame(0, $obj->id, $test_name);
        $this->assertTrue($obj->needs_backend_update(), $test_name);
    }

    public function test_text_id_object_set_modified_and_reset_clone_id(): void
    {
        $test_name = 'a text id object set to modified needs a backend update';
        $obj = new TextIdObject();
        $obj->set_modified();
        $this->assertTrue($obj->needs_backend_update(), $test_name);

        $test_name = 'a text id object set to modified gets no id';
        $obj->set_modified();
        $this->assertSame(0, $obj->id, $test_name);

        $test_name = 'a reset clone gets its own id and the original keeps its text id';
        $obj->id = self::TEXT_ID;
        $copy = $obj->clone_reset();
        $copy->id = words::CHF_ID;
        $this->assertSame(words::CHF_ID, $copy->id, $test_name);
        $this->assertSame(self::TEXT_ID, $obj->id, $test_name);
    }

}
