<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\helper\TextIdObject;
use Zukunft\ZukunftCom\main\php\shared\json_fields;

final class JsonFieldsAndTextIdTest extends TestCase
{

    public function test_json_field_to_db_field_mappings_and_passthrough(): void
    {
        $this->assertSame(json_fields::VERB, json_fields::json_field_to_db_field(json_fields::EX_VERB));
        $this->assertSame(json_fields::USER_ID, json_fields::json_field_to_db_field(json_fields::USR));
        $this->assertSame(json_fields::USER_ID, json_fields::json_field_to_db_field(json_fields::USER_NAME));
        $this->assertSame(json_fields::TYPE, json_fields::json_field_to_db_field(json_fields::TYPE_NAME));

        $this->assertSame(json_fields::NAME, json_fields::json_field_to_db_field(json_fields::NAME));
        $this->assertSame(json_fields::VALUES, json_fields::json_field_to_db_field(json_fields::VALUES));
        $this->assertSame('custom_field', json_fields::json_field_to_db_field('custom_field'));
    }

    public function test_text_id_object_hooks_reset_and_clone(): void
    {
        $obj = new TextIdObject();
        $this->assertSame(0, $obj->id);
        $this->assertTrue($obj->needs_backend_update());

        $obj->id = 42;
        $this->assertSame(42, $obj->id);

        $obj->id = 'abc-123';
        $this->assertSame('abc-123', $obj->id);

        $copy = $obj->clone_all();
        $this->assertNotSame($obj, $copy);
        $this->assertSame('abc-123', $copy->id);

        $reset_copy = $obj->clone_reset();
        $this->assertNotSame($obj, $reset_copy);
        $this->assertSame(0, $reset_copy->id);
        $this->assertTrue($reset_copy->needs_backend_update());
        // original instance must remain unchanged
        $this->assertSame('abc-123', $obj->id);

        $obj->reset();
        $this->assertSame(0, $obj->id);
        $this->assertTrue($obj->needs_backend_update());
    }

}
