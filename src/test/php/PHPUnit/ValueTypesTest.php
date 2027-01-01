<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_type;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\enum\value_types;

final class ValueTypesTest extends TestCase
{

    // the query extension of a text value, which a time value must not take
    private const string QUERY_EXT_TEXT = 't';
    // the selector list of a translator without texts, which shows the message id of each name
    private const array SELECTOR_LIST_MSG_IDS = [
        value_types::NUMBER->value => msg_id::VALUE_TYPE_NUMBER->value,
        value_types::TEXT->value => msg_id::VALUE_TYPE_TEXT->value,
        value_types::TIME->value => msg_id::VALUE_TYPE_TIME->value,
        value_types::GEO->value => msg_id::VALUE_TYPE_GEO->value,
    ];
    // the text of each message of a translator stub, which is shown but never posted as a key
    private const string TXT_TRANSLATED = 'translated';

    private mixed $previousMtr = null;

    protected function setUp(): void
    {
        global $mtr;
        $this->previousMtr = $mtr ?? null;
    }

    protected function tearDown(): void
    {
        global $mtr;
        $mtr = $this->previousMtr;
    }

    public function test_selector_list_positive_and_negative(): void
    {
        $test_name = 'the selector list shows the name of each value type keyed by its code';
        global $mtr;
        $mtr = self::translator('');
        $lst = value_types::selector_list();
        $this->assertSame(self::SELECTOR_LIST_MSG_IDS, $lst, $test_name);

        $test_name = 'the translated name is never the key that the selector posts';
        $mtr = self::translator(self::TXT_TRANSLATED);
        $lst = value_types::selector_list();
        $this->assertArrayNotHasKey(self::TXT_TRANSLATED, $lst, $test_name);
    }

    public function test_table_extension_positive_and_negative(): void
    {
        $test_name = 'a text value has the type as its table extension';
        $ext = value_types::TEXT->table_extension();
        $this->assertSame(value_types::TEXT->value, $ext, $test_name);

        $test_name = 'a number value has no table extension';
        $ext = value_types::NUMBER->table_extension();
        $this->assertSame('', $ext, $test_name);
    }

    public function test_query_extension_positive_and_negative(): void
    {
        $test_name = 'a text value has its query extension';
        $ext = value_types::TEXT->query_extension();
        $this->assertSame(self::QUERY_EXT_TEXT, $ext, $test_name);

        $test_name = 'a time value does not take the query extension of a text value';
        $ext = value_types::TIME->query_extension();
        $this->assertNotSame(self::QUERY_EXT_TEXT, $ext, $test_name);

        $test_name = 'no two value types share a query extension';
        $ext_lst = array_map(fn(value_types $typ) => $typ->query_extension(), value_types::cases());
        $uni_lst = array_unique($ext_lst);
        $this->assertSame($ext_lst, $uni_lst, $test_name);
    }

    public function test_sql_type_positive_and_negative(): void
    {
        $test_name = 'a number value is selected with the numeric sql type';
        $typ = value_types::NUMBER->sql_type();
        $this->assertSame(sql_type::NUMERIC, $typ, $test_name);

        $test_name = 'a time value is not selected with the numeric sql type';
        $typ = value_types::TIME->sql_type();
        $this->assertNotSame(sql_type::NUMERIC, $typ, $test_name);
        $this->assertSame(sql_type::TIME, $typ, $test_name);
    }

    /**
     * @param string $txt the text of each message or '' for the message id like a translator without texts
     * @return object a stub with the txt function of the Translator, because the real one reads the yaml files
     */
    private static function translator(string $txt): object
    {
        return new class ($txt) {
            public function __construct(private readonly string $txt)
            {
            }
            public function txt(msg_id $msg_id, string $lan = ''): string
            {
                $result = $this->txt;
                if ($result == '') {
                    $result = $msg_id->value;
                }
                return $result;
            }
        };
    }

}
