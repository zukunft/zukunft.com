<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\shared\api;
use Zukunft\ZukunftCom\main\php\shared\const\triples;
use Zukunft\ZukunftCom\main\php\shared\const\views;
use Zukunft\ZukunftCom\main\php\shared\const\words;
use Zukunft\ZukunftCom\main\php\shared\enum\languages;
use Zukunft\ZukunftCom\main\php\shared\enum\messages as msg_id;
use Zukunft\ZukunftCom\main\php\web\html\pinned_pages;
use Zukunft\ZukunftCom\main\php\web\user\user_message;
use Zukunft\ZukunftCom\test\php\const\triple_names;

final class PinnedPagesTest extends TestCase
{
    // the url names of a pinned view with a url and of one without a target, like the unit test of pinned_pages
    private const string URL_NAME = 'system_test_pinned_page';
    private const string URL_NAME_INACTIVE = 'system_test_pinned_page_outdated';
    // the languages of the pinned view of the problems
    private const array LANGUAGES = [languages::DEFAULT, languages::TRANSLATE];
    // the separator of the languages as an admin may type it in config.yaml, with a space behind the comma
    private const string LANGUAGE_SEP_TYPED = pinned_pages::PIN_LANGUAGE_SEP . ' ';

    public function test_has_pinned_views(): void
    {
        $test_name = 'a configuration with pinned views has them';
        $msg = new user_message();
        $pin_pag = new pinned_pages($this->startup());
        $has_pin = $pin_pag->has_pinned_views($msg);
        $is_ok = $msg->is_ok();
        $this->assertTrue($has_pin, $test_name);
        $this->assertTrue($is_ok, $test_name);

        $test_name = 'a configuration without pinned views is reported';
        $msg = new user_message();
        $pin_pag = new pinned_pages([]);
        $has_pin = $pin_pag->has_pinned_views($msg);
        $has_msg = $msg->has_msg_id(msg_id::PINNED_VIEWS_NOT_FOUND);
        $this->assertFalse($has_pin, $test_name);
        $this->assertTrue($has_msg, $test_name);
    }

    public function test_pinned_views_active(): void
    {
        $test_name = 'the pinned views with a url or a view name are active';
        $pin_pag = new pinned_pages($this->startup());
        $pin_lst = $pin_pag->pinned_views_active();
        $url_names = array_keys($pin_lst);
        $this->assertSame([triples::PINNED_START_VIEW, self::URL_NAME], $url_names, $test_name);

        $test_name = 'a configuration with inactive pinned views only has no active one';
        $pin_pag = new pinned_pages($this->startup_inactive());
        $pin_lst = $pin_pag->pinned_views_active();
        $this->assertSame([], $pin_lst, $test_name);
    }

    public function test_pinned_views_inactive(): void
    {
        $test_name = 'the pinned views without url and view name are inactive';
        $pin_pag = new pinned_pages($this->startup());
        $pin_lst = $pin_pag->pinned_views_inactive();
        $url_names = array_keys($pin_lst);
        $this->assertSame([self::URL_NAME_INACTIVE], $url_names, $test_name);

        $test_name = 'a configuration without pinned views has no inactive one';
        $pin_pag = new pinned_pages([]);
        $pin_lst = $pin_pag->pinned_views_inactive();
        $this->assertSame([], $pin_lst, $test_name);
    }

    public function test_pinned_views_linked(): void
    {
        $test_name = 'the start page of a language links the pinned views of the language with their url';
        $pin_pag = new pinned_pages($this->startup());
        $pin_urls = [
            triples::PINNED_START_VIEW => [words::URL => api::MAIN_SCRIPT],
            self::URL_NAME => [words::URL => api::FIND_SCRIPT],
        ];
        $pin_lst = $pin_pag->pinned_views_linked($pin_urls, languages::TRANSLATE);
        $url_names = array_keys($pin_lst);
        $pin = $pin_lst[triples::PINNED_START_VIEW] ?? [];
        $url = $pin[words::URL] ?? '';
        $name = $pin[words::NAME] ?? '';
        $this->assertSame([triples::PINNED_START_VIEW], $url_names, $test_name);
        $this->assertSame(api::MAIN_SCRIPT, $url, $test_name);
        $this->assertSame(triple_names::GLOBAL_PROBLEM_PLURAL_DE, $name, $test_name);

        $test_name = 'the start page of a language that no pinned view lists links none';
        $pin_lst = $pin_pag->pinned_views_linked($pin_urls, languages::SWISS_GERMAN);
        $this->assertSame([], $pin_lst, $test_name);
    }

    public function test_pin_languages(): void
    {
        $test_name = 'the languages of a pinned view are listed without spaces';
        $pin_pag = new pinned_pages($this->startup());
        $pin = [words::LANGUAGES => implode(self::LANGUAGE_SEP_TYPED, self::LANGUAGES)];
        $lan_lst = $pin_pag->pin_languages($pin);
        $this->assertSame(self::LANGUAGES, $lan_lst, $test_name);

        $test_name = 'a pinned view without languages lists none';
        $lan_lst = $pin_pag->pin_languages([words::LANGUAGES => '']);
        $this->assertSame([], $lan_lst, $test_name);

        $test_name = 'a pinned view without the languages key lists none';
        $lan_lst = $pin_pag->pin_languages([words::URL => api::FIND_SCRIPT]);
        $this->assertSame([], $lan_lst, $test_name);
    }

    public function test_pin_text(): void
    {
        $test_name = 'the text of a pinned view in the default language';
        $pin_pag = new pinned_pages($this->startup());
        $txt = $pin_pag->pin_text($this->pin_problems(), words::NAME, languages::DEFAULT);
        $this->assertSame(triple_names::GLOBAL_PROBLEM_PLURAL, $txt, $test_name);

        $test_name = '... and in another language';
        $txt = $pin_pag->pin_text($this->pin_problems(), words::NAME, languages::TRANSLATE);
        $this->assertSame(triple_names::GLOBAL_PROBLEM_PLURAL_DE, $txt, $test_name);

        $test_name = 'no text in a language without a block';
        $txt = $pin_pag->pin_text($this->pin_problems(), words::NAME, languages::SWISS_GERMAN);
        $this->assertSame('', $txt, $test_name);

        $test_name = 'no text of a field that the pinned view does not have';
        $txt = $pin_pag->pin_text($this->pin_problems(), words::TOOLTIP, languages::DEFAULT);
        $this->assertSame('', $txt, $test_name);
    }

    /**
     * @return array the part startup of a configuration with the pinned view of the problems, one with a url
     *               and an inactive one
     */
    private function startup(): array
    {
        return [triples::PINNED_VIEWS => [
            words::TOOLTIP_COMMENT => words::TOOLTIP_COMMENT_COM,
            triples::PINNED_START_VIEW => $this->pin_problems(),
            self::URL_NAME => [words::URL => api::FIND_SCRIPT, words::LANGUAGES => languages::DEFAULT],
            self::URL_NAME_INACTIVE => [words::URL => '', words::LANGUAGES => languages::DEFAULT],
        ]];
    }

    /**
     * @return array the part startup of a configuration with an inactive pinned view only
     */
    private function startup_inactive(): array
    {
        return [triples::PINNED_VIEWS => [
            self::URL_NAME_INACTIVE => [words::URL => '', words::LANGUAGES => languages::DEFAULT],
        ]];
    }

    /**
     * @return array the pinned view of the start view in English and German without url
     */
    private function pin_problems(): array
    {
        return [
            triples::VIEW_NAME => views::START_NAME,
            words::LANGUAGES => implode(pinned_pages::PIN_LANGUAGE_SEP, self::LANGUAGES),
            words::NAME => triple_names::GLOBAL_PROBLEM_PLURAL,
            languages::TRANSLATE => [words::NAME => triple_names::GLOBAL_PROBLEM_PLURAL_DE],
        ];
    }
}
