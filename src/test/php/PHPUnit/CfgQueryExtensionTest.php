<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\db\sql;
use Zukunft\ZukunftCom\main\php\cfg\helper\value_type_list;
use Zukunft\ZukunftCom\main\php\shared\enum\value_types;

final class CfgQueryExtensionTest extends TestCase
{
    // the query name extension of the text values
    private const string QUERY_EXT_TEXT = sql::NAME_SEP . 't';

    public function test_query_extension_value_type_list(): void
    {
        $test_name = 'the query of the text values has the extension of the text values';
        $val_typ_lst = new value_type_list([value_types::TEXT]);
        $ext = $val_typ_lst->query_extension();
        $this->assertSame(self::QUERY_EXT_TEXT, $ext, $test_name);

        $test_name = 'the query of the numbers only has no extension, because it is the default';
        $val_typ_lst = new value_type_list([value_types::NUMBER]);
        $ext = $val_typ_lst->query_extension();
        $this->assertSame('', $ext, $test_name);
    }

}
