<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\const\triples;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\json_fields;
use Zukunft\ZukunftCom\main\php\web\helper\config_node;

final class ConfigNodeTest extends TestCase
{

    public function test_is_new(): void
    {
        $test_name = 'a text setting with the phrase ids of its first save is new';
        $cfn = new config_node([json_fields::NAME => words::FONT, json_fields::CONFIG_PHRASE_IDS => [words::POD_ID]]);
        $is_new = $cfn->is_new();
        $this->assertTrue($is_new, $test_name);

        $test_name = 'a setting without phrase ids has a database value and is not new';
        $cfn = new config_node([json_fields::NAME => words::FONT]);
        $is_new = $cfn->is_new();
        $this->assertFalse($is_new, $test_name);
    }

    public function test_is_leaf(): void
    {
        $test_name = 'a setting without keys below is a leaf';
        $cfn = new config_node([json_fields::NAME => triples::START_DELAY]);
        $is_leaf = $cfn->is_leaf();
        $this->assertTrue($is_leaf, $test_name);

        $test_name = 'a group with a key below is no leaf';
        $child_json = [json_fields::NAME => triples::START_DELAY];
        $cfn = new config_node([json_fields::NAME => words::DATABASE, json_fields::CONFIG_CHILDREN => [$child_json]]);
        $is_leaf = $cfn->is_leaf();
        $this->assertFalse($is_leaf, $test_name);
    }

    public function test_matches(): void
    {
        $test_name = 'the search matches a part of the name ignoring the case';
        $cfn = new config_node([json_fields::NAME => triples::START_DELAY]);
        $pattern = mb_strtoupper(words::DELAY);
        $is_match = $cfn->matches($pattern);
        $this->assertTrue($is_match, $test_name);

        $test_name = 'the search matches a part of the tooltip';
        $node_json = [json_fields::NAME => words::DATABASE, json_fields::DESCRIPTION => words::SYS_CONF_VALUE_COM];
        $cfn = new config_node($node_json);
        $is_match = $cfn->matches(words::VALUE);
        $this->assertTrue($is_match, $test_name);

        $test_name = 'a search that neither the name nor the tooltip contains does not match';
        $is_match = $cfn->matches(words::CACHE);
        $this->assertFalse($is_match, $test_name);

        $test_name = 'an empty search does not match';
        $is_match = $cfn->matches('');
        $this->assertFalse($is_match, $test_name);
    }
}
