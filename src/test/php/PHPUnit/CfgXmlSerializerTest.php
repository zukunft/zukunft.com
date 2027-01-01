<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use stdClass;
use Zukunft\ZukunftCom\main\php\cfg\export\xml_serializer;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class CfgXmlSerializerTest extends TestCase
{
    // the header and the default node names that the serializer writes
    private const string XML_HEAD = '<?xml version="1.0" encoding="UTF-8" ?>';
    private const string NODES_START = '<nodes>';
    private const string NODES_END = '</nodes>';
    // a list entry without key is written with the default node name
    private const string XML_LIST = self::XML_HEAD . self::NODES_START
        . '<node>' . word_names::PI . '</node>' . self::NODES_END;
    // the name of a word as an xml node of an object var
    private const string XML_NAME = self::XML_HEAD . self::NODES_START . '<' . json_fields::NAME . '>'
        . word_names::PI . '</' . json_fields::NAME . '>' . self::NODES_END;
    private const string XML_EMPTY = self::XML_HEAD . self::NODES_START . self::NODES_END;

    public function test_generate_valid_xml_from_array(): void
    {
        $test_name = 'a list entry without key is written as a node';
        $xml = xml_serializer::generate_valid_xml_from_array([word_names::PI]);
        $this->assertSame(self::XML_LIST, $xml, $test_name);

        $test_name = 'an empty array has only the nodes block';
        $xml = xml_serializer::generate_valid_xml_from_array([]);
        $this->assertSame(self::XML_EMPTY, $xml, $test_name);
    }

    public function test_generate_valid_xml_from_obj(): void
    {
        $test_name = 'each var of an object is written as a node of its name';
        $xml = xml_serializer::generate_valid_xml_from_obj((object)[json_fields::NAME => word_names::PI]);
        $this->assertSame(self::XML_NAME, $xml, $test_name);

        $test_name = 'an object without vars has only the nodes block';
        $xml = xml_serializer::generate_valid_xml_from_obj(new stdClass());
        $this->assertSame(self::XML_EMPTY, $xml, $test_name);
    }

}
