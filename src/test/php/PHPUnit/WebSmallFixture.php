<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use Zukunft\ZukunftCom\main\php\shared\json_fields;

/**
 * the api json of the type list entries for the db-free web tests of the small frontend classes, which cannot use
 * the factories of src/test/php/create, because they need the test environment
 */
final class WebSmallFixture
{

    /**
     * @param int $id the database id of the type
     * @param string $code_id the code id of the type
     * @param string $name the name of the type
     * @return array the api json of one entry of a type list
     */
    public static function type_json(int $id, string $code_id, string $name): array
    {
        return [json_fields::ID => $id, json_fields::CODE_ID => $code_id, json_fields::NAME => $name];
    }
}
