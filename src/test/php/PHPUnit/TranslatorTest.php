<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\shared\helper\Translator;

final class TranslatorTest extends TestCase
{
    // a text with the sharp s of standard German and the same text as Swiss German writes it
    private const string TEXT_SHARP_S = 'Straße';
    private const string TEXT_SWISS = 'Strasse';

    public function test_base_language(): void
    {
        $test_name = 'the base language of a regional variant is the language of its texts';
        $lan = Translator::base_language(languages::SWISS_GERMAN);
        $this->assertSame(languages::TRANSLATE, $lan, $test_name);

        $test_name = 'a language that is no regional variant is its own base language';
        $lan = Translator::base_language(languages::TRANSLATE);
        $this->assertSame(languages::TRANSLATE, $lan, $test_name);
    }

    public function test_variant_text(): void
    {
        $test_name = 'a regional variant writes the letters of its base language as the variant does';
        $txt = Translator::variant_text(self::TEXT_SHARP_S, languages::SWISS_GERMAN);
        $this->assertSame(self::TEXT_SWISS, $txt, $test_name);

        $test_name = 'a language that is no regional variant keeps the text unchanged';
        $txt = Translator::variant_text(self::TEXT_SHARP_S, languages::TRANSLATE);
        $this->assertSame(self::TEXT_SHARP_S, $txt, $test_name);
    }

    public function test_has(): void
    {
        $test_name = 'the system language has the text of a message';
        $mtr = new Translator();
        $has_txt = $mtr->has(msg_id::RELOAD);
        $this->assertTrue($has_txt, $test_name);

        $test_name = 'the system language has no text for the empty message id';
        $has_txt = $mtr->has(msg_id::NONE);
        $this->assertFalse($has_txt, $test_name);
    }

    public function test_has_texts(): void
    {
        $test_name = 'a language with a translation file has texts';
        $has_txt = Translator::has_texts(languages::TRANSLATE);
        $this->assertTrue($has_txt, $test_name);

        $test_name = 'a language into which nothing is translated yet has no texts';
        $has_txt = Translator::has_texts(languages::EXTRA);
        $this->assertFalse($has_txt, $test_name);
    }

    public function test_has_language_file_valid_and_variant(): void
    {
        $this->assertTrue(Translator::has_language_file('en'));
        $this->assertTrue(Translator::has_language_file('de'));
        $this->assertFalse(Translator::has_language_file('de_ch'));
        $this->assertFalse(Translator::has_language_file('xx'));
    }

    public function test_has_language_file_rejects_path_traversal(): void
    {
        $this->assertFalse(Translator::has_language_file('../config'));
        $this->assertFalse(Translator::has_language_file('../../etc/passwd'));
        $this->assertFalse(Translator::has_language_file('en/../../de'));
        $this->assertFalse(Translator::has_language_file('DE'));
        $this->assertFalse(Translator::has_language_file('en.yaml'));
        $this->assertFalse(Translator::has_language_file(''));
    }

    public function test_has_texts_rejects_path_traversal(): void
    {
        $this->assertTrue(Translator::has_texts('en'));
        $this->assertTrue(Translator::has_texts('de_ch'));
        $this->assertFalse(Translator::has_texts('../config'));
    }

    public function test_read_translations_when_yaml_available(): void
    {
        if (function_exists('yaml_parse_file')) {
            $mtr = new Translator('en');
            $this->assertTrue($mtr->has(msg_id::YES));
            $this->assertNotSame('', $mtr->txt(msg_id::YES));
        } else {
            $this->assertTrue(Translator::has_language_file('en'));
        }
    }

}
