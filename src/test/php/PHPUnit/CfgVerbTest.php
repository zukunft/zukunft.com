<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb;
use Zukunft\ZukunftCom\main\php\cfg\verb\verb_db;
use Zukunft\ZukunftCom\main\php\shared\types\verbs;

final class CfgVerbTest extends TestCase
{

    public function test_all_fields(): void
    {
        $test_name = 'the fields of a verb include the reverse name';
        $vrb = new verb(verbs::IS_ID, verbs::IS_NAME, verbs::IS);
        $fld_names = $vrb->all_fields();
        $this->assertSame(verb_db::FLD_NAMES, $fld_names, $test_name);

        $test_name = 'the id is not in the fields, because the select adds it';
        $vrb = new verb(verbs::IS_ID, verbs::IS_NAME, verbs::IS);
        $fld_names = $vrb->all_fields();
        $this->assertNotContains(verb_db::FLD_ID, $fld_names, $test_name);
    }

}
