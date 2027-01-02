<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;

final class TranslationYamlKeysTest extends TestCase
{

    private const array YAML11_BOOL_KEYS = [
        'y',
        'yes',
        'n',
        'no',
        'true',
        'false',
        'on',
        'off',
        'null',
        '~',
    ];

    private const array BASE_LANGUAGES = ['ar', 'de', 'en', 'es', 'fr', 'it', 'zh'];

    public function test_no_unquoted_yaml11_boolean_keys(): void
    {
        $files = glob(ROOT_PATH . 'src/main/resources/translations/*.yaml');
        $this->assertTrue(is_array($files) and count($files) >= 8);
        $offenders = [];
        foreach ($files as $file) {
            $lines = file($file, FILE_IGNORE_NEW_LINES);
            if (is_array($lines)) {
                foreach ($lines as $index => $line) {
                    if (preg_match('/^  ([A-Za-z0-9_~-]+)\s*:/', $line, $matches) === 1) {
                        if (in_array(strtolower($matches[1]), self::YAML11_BOOL_KEYS, true)) {
                            $offenders[] = basename($file) . ':' . ($index + 1) . ' ' . trim($line);
                        }
                    }
                }
            }
        }
        $this->assertSame([], $offenders, 'Unquoted YAML 1.1 boolean keys found: ' . implode(', ', $offenders));
    }

    public function test_yes_and_no_keys_parse_as_strings_when_yaml_available(): void
    {
        $dir = ROOT_PATH . 'src/main/resources/translations/';
        foreach (self::BASE_LANGUAGES as $lan) {
            $path = $dir . $lan . '.yaml';
            if (function_exists('yaml_parse_file')) {
                $data = yaml_parse_file($path);
                $this->assertTrue(is_array($data), 'Failed to parse ' . $path);
                $this->assertTrue(array_key_exists('yes', $data['messages']), $lan . ' missing string key yes');
                $this->assertTrue(array_key_exists('no', $data['messages']), $lan . ' missing string key no');
                $this->assertTrue(is_string($data['messages']['yes']) and $data['messages']['yes'] !== '', $lan . ' empty yes');
                $this->assertTrue(is_string($data['messages']['no']) and $data['messages']['no'] !== '', $lan . ' empty no');
            } else {
                $content = file_get_contents($path);
                $this->assertTrue(is_string($content));
                $this->assertTrue(preg_match('/^  "yes":\s+".+"/m', $content) === 1, $lan . ' missing quoted "yes"');
                $this->assertTrue(preg_match('/^  "no":\s+".+"/m', $content) === 1, $lan . ' missing quoted "no"');
            }
        }
    }

}
