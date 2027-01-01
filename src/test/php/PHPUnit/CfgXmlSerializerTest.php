<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use DOMDocument;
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
    // a text with each character that xml reserves and the same text as xml writes it
    private const string TEXT_RESERVED = 'd\'un <b> & "c"';
    private const string TEXT_ESCAPED = 'd&apos;un &lt;b&gt; &amp; &quot;c&quot;';
    // a key that would close the node and open another one
    private const string KEY_UNSAFE = 'name><script';
    // a text with an apostrophe, a quote and the signs that xml escapes, and how the serializer writes it: the
    // apostrophe as the xml entity &apos; (ENT_XML1) and not as the html entity &#039;
    private const string TEXT_SIGNS = 'rapport d\'un cercle & "pi" < 4';
    private const string XML_SIGNS = self::XML_HEAD . self::NODES_START . '<' . json_fields::DESCRIPTION . '>'
        . 'rapport d&apos;un cercle &amp; &quot;pi&quot; &lt; 4</' . json_fields::DESCRIPTION . '>' . self::NODES_END;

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

    public function test_reserved_characters(): void
    {
        $test_name = 'the characters that xml reserves are written with the names that xml defines';
        $xml = xml_serializer::generate_valid_xml_from_array([json_fields::NAME => self::TEXT_RESERVED]);
        $this->assertStringContainsString('>' . self::TEXT_ESCAPED . '<', $xml, $test_name);

        $test_name = 'an xml reader gets the original text';
        $text = (string)simplexml_load_string($xml)->{json_fields::NAME};
        $this->assertSame(self::TEXT_RESERVED, $text, $test_name);

        $test_name = 'a key that is no xml name is written with the default node name';
        $xml = xml_serializer::generate_valid_xml_from_array([self::KEY_UNSAFE => word_names::PI]);
        $this->assertSame(self::XML_LIST, $xml, $test_name);
    }

    public function test_generate_valid_xml_escapes_text(): void
    {
        // e.g. the french description of Pi in the xml export of the api test (export_pi.xml)
        $test_name = 'the apostrophe and the signs of a text are written as xml entities';
        $obj = (object)[json_fields::DESCRIPTION => self::TEXT_SIGNS];
        $xml = xml_serializer::generate_valid_xml_from_obj($obj);
        $this->assertSame(self::XML_SIGNS, $xml, $test_name);

        // negative: the entities are not escaped twice, so an xml parser reads the same text back
        $test_name = '... which an xml parser reads back as the same text';
        $dom = new DOMDocument();
        $dom->loadXML($xml);
        $text = $dom->documentElement->textContent;
        $this->assertSame(self::TEXT_SIGNS, $text, $test_name);
    }

}
