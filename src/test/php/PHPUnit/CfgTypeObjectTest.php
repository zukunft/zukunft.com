<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\helper\type_object;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb_db;
use Zukunft\ZukunftCom\main\php\shared\enum\change_actions;

final class CfgTypeObjectTest extends TestCase
{

    public function test_all_fields(): void
    {
        $test_name = 'the fields of a type are the code id and the description';
        $typ = new type_object(change_actions::ADD, change_actions::ADD_NAME, null, change_actions::ADD_ID);
        $fld_names = $typ->all_fields();
        $this->assertSame(type_object::FLD_NAMES, $fld_names, $test_name);

        $test_name = 'a type has no reverse name field like a verb';
        $typ = new type_object(change_actions::ADD, change_actions::ADD_NAME, null, change_actions::ADD_ID);
        $fld_names = $typ->all_fields();
        $this->assertNotContains(verb_db::FLD_REVERSE, $fld_names, $test_name);
    }

}
